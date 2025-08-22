<?php

namespace App\Http\Controllers;

use App\Enums\SaleStatus;
use App\Models\Sale;
use App\Models\Product;
use App\Models\Customer;
use App\Http\Requests\StoreSaleRequest;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

/**
 * Manages Point-of-Sale (POS) transactions.
 */
class SaleController extends Controller
{
    public function index(Request $request)
    {
        $query = Sale::with(['customer', 'user', 'items.product']);

        // Filtres
        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('sale_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('sale_date', '<=', $request->date_to);
        }

        $sales = $query->orderBy('sale_date', 'desc')->orderBy('created_at', 'desc')->paginate(20);
        $customers = Customer::all();
        $statuses = SaleStatus::cases();

        return view('sales.index', compact('sales', 'customers', 'statuses'));
    }

    public function create(Request $request)
    {
        $customers = Customer::all();
        $products = Product::where('quantity', '>', 0)->get();
        $statuses = SaleStatus::cases();
        $returns = collect(); // Initialize empty returns collection
        
        if ($request->filled('sale_id')) {
            $sale = Sale::with('returns')->find($request->sale_id);
            $returns = $sale->returns ?? collect();
        }

        return view('sales.create', compact('customers', 'products', 'returns', 'statuses'));
    }

    /**
     * Store a newly created sale in storage.
     * @param StoreSaleRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(StoreSaleRequest $request)
    {
        // Pré-validation du stock pour une meilleure expérience utilisateur
        $errors = $this->validateStock($request->items);
        if (!empty($errors)) {
            return back()->withErrors($errors)->withInput();
        }

        $sale = new Sale();

        try {
            $this->_processSale($request, $sale);

            return redirect()->route('sales.show', $sale)
                ->with('success', 'Vente créée avec succès!');

        } catch (\Exception $e) {
            Log::error('Erreur création vente: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return back()->withErrors(['error' => "Une erreur est survenue lors de la création de la vente : " . $e->getMessage()])
                ->withInput();
        }
    }

    public function show(Sale $sale)
    {
        $sale->load(['customer', 'user', 'items.product', 'returns']);
        return view('sales.show', compact('sale'));
    }

    public function edit(Sale $sale)
    {
        $sale->load('items.product');
        $customers = Customer::all();
        $products = Product::all();
        
        return view('sales.edit', compact('sale', 'customers', 'products'));
    }

    public function update(StoreSaleRequest $request, Sale $sale)
    {
        try {
            $this->_processSale($request, $sale);

            return redirect()->route('sales.show', $sale)
                ->with('success', 'Vente mise à jour avec succès!');

        } catch (\Exception $e) {
            Log::error('Erreur mise à jour vente: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function destroy(Sale $sale)
    {
        try {
            DB::beginTransaction();

            // Restaurer le stock
            foreach ($sale->items as $item) {
                $item->product->increment('quantity', $item->quantity);
            }

            // Supprimer les retours associés
            $sale->returns()->delete();
            
            // Supprimer les articles
            $sale->items()->delete();
            
            // Supprimer la vente
            $sale->delete();

            DB::commit();

            return redirect()->route('sales.index')
                ->with('success', 'Vente supprimée avec succès!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur suppression vente: ' . $e->getMessage());
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Valide la disponibilité du stock pour les articles demandés.
     * @param array $requestItems
     * @return array
     */
    private function validateStock(array $requestItems): array
    {
        $productIds = collect($requestItems)->pluck('product_id');
        $products = Product::whereIn('id', $productIds)->get()->keyBy('id');
        $errors = [];

        foreach ($requestItems as $index => $item) {
            $product = $products->get($item['product_id']);

            if (!$product) {
                $errors["items.{$index}.product_id"] = "Le produit avec l'ID {$item['product_id']} est invalide.";
                continue;
            }

            if ($product->quantity < $item['quantity']) {
                $errors["items.{$index}.quantity"] = "Stock insuffisant pour le produit '{$product->name}'. Disponible : {$product->quantity}.";
            }
        }
        return $errors;
    }

    /**
     * Traite la logique de sauvegarde d'une vente (création ou mise à jour) dans une transaction.
     * @param StoreSaleRequest $request
     * @param Sale $sale
     * @throws \Exception
     */
    private function _processSale(StoreSaleRequest $request, Sale $sale): void
    {
        DB::transaction(function () use ($request, $sale) {
            $isNewSale = !$sale->exists;

            // Pour les mises à jour, restaurer l'ancien stock et supprimer les anciens articles
            if (!$isNewSale) {
                foreach ($sale->items as $item) {
                    $item->product?->increment('quantity', $item->quantity);
                }
                $sale->items()->delete();
            }

            // Mettre à jour ou créer l'enregistrement principal de la vente
            $sale->fill([
                'customer_id' => $request->customer_id,
                'sale_date' => $request->sale_date,
                'status' => $request->status,
                'discount_percentage' => $request->discount_percentage ?? 0,
                'notes' => $request->notes
            ]);
            if ($isNewSale) {
                $sale->user_id = Auth::id();
            }
            $sale->save();

            // Traiter les nouveaux articles
            $productIds = collect($request->items)->pluck('product_id');
            $products = Product::whereIn('id', $productIds)->lockForUpdate()->get()->keyBy('id');

            foreach ($request->items as $itemData) {
                $product = $products->get($itemData['product_id']);

                if (!$product) {
                    throw new \Exception("Le produit avec l'ID {$itemData['product_id']} est invalide.");
                }
                if ($product->quantity < $itemData['quantity']) {
                    throw new \Exception("Stock insuffisant pour le produit '{$product->name}'.");
                }

                $sale->items()->create([
                    'product_id' => $itemData['product_id'],
                    'quantity' => $itemData['quantity'],
                    'unit_price' => $product->selling_price,
                ]);

                $product->decrement('quantity', $itemData['quantity']);
            }

            // Recalculer le total
            $sale->calculateTotal();
        });
    }

    /**
     * API pour recherche de produits - VERSION CORRIGÉE
     */
    public function searchProducts(Request $request)
    {
        // Headers pour API JSON
        if (!$request->wantsJson() && !$request->ajax()) {
            return response()->json(['error' => 'Cette route ne supporte que les requêtes AJAX/JSON'], 400);
        }

        try {
            // Validation stricte
            $request->validate([
                'q' => 'required|string|min:1|max:255'
            ]);

            $query = trim($request->get('q', ''));
            
            if (strlen($query) < 1) {
                return response()->json([]);
            }

            // Log pour debugging
            Log::info('Recherche de produits API', [
                'query' => $query,
                'user_id' => Auth::id(),
                'ip' => $request->ip()
            ]);

            // Recherche optimisée dans la base de données
            $products = Product::where(function($q) use ($query) {
                    $q->where('name', 'LIKE', '%' . $query . '%')
                      ->orWhere('code', 'LIKE', '%' . $query . '%')
                      ->orWhere('barcode', 'LIKE', '%' . $query . '%')
                      ->orWhere('description', 'LIKE', '%' . $query . '%');
                })
                ->where('quantity', '>', 0) // Seulement les produits en stock
                ->whereNotNull('selling_price')
                ->where('selling_price', '>', 0)
                ->orderBy(DB::raw("
                    CASE 
                        WHEN name LIKE '{$query}%' THEN 1
                        WHEN code LIKE '{$query}%' THEN 2
                        WHEN barcode LIKE '{$query}%' THEN 3
                        ELSE 4
                    END
                "))
                ->limit(15)
                ->get([
                    'id', 
                    'name', 
                    'code', 
                    'barcode', 
                    'selling_price',
                    'price',
                    'unit_price', 
                    'quantity',
                    'stock_quantity',
                    'description'
                ]);

            Log::info('Produits trouvés dans DB', ['count' => $products->count()]);

            // Formatage des données pour l'API
            $formattedProducts = $products->map(function($product) {
                // Prioriser selling_price, puis price, puis unit_price
                $price = $product->selling_price ?? $product->price ?? $product->unit_price ?? 0;
                $stock = $product->quantity ?? $product->stock_quantity ?? 0;

                return [
                    'id' => (int) $product->id,
                    'name' => trim($product->name),
                    'code' => $product->code,
                    'barcode' => $product->barcode,
                    'description' => $product->description,
                    'selling_price' => (float) $price,
                    'price' => (float) $price, // Pour compatibilité
                    'unit_price' => (float) $price, // Pour compatibilité
                    'quantity' => (int) $stock,
                    'stock_quantity' => (int) $stock, // Pour compatibilité
                    'is_available' => $stock > 0 && $price > 0
                ];
            });

            Log::info('Produits formatés pour API', [
                'count' => $formattedProducts->count(),
                'first_product' => $formattedProducts->first()
            ]);

            return response()->json($formattedProducts->values()->all());

        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::warning('Validation échouée pour la recherche', [
                'errors' => $e->errors(),
                'input' => $request->all()
            ]);
            return response()->json([
                'error' => 'Paramètres de recherche invalides',
                'details' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            Log::error('Erreur lors de la recherche de produits', [
                'message' => $e->getMessage(),
                'query' => $request->get('q', ''),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'error' => 'Erreur interne du serveur',
                'message' => config('app.debug') ? $e->getMessage() : 'Une erreur est survenue'
            ], 500);
        }
    }

    /**
     * Test de connectivité API
     */
    public function testApi(Request $request)
    {
        return response()->json([
            'status' => 'success',
            'message' => 'API Sales fonctionne correctement',
            'timestamp' => now(),
            'user' => Auth::user()->name ?? 'Anonyme'
        ]);
    }

    /**
     * Exporte la liste des ventes en PDF.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    
    public function exportPdf(Request $request)
    {
        // On réutilise la même logique de filtrage que la page d'historique
        $query = Sale::with(['customer', 'user', 'items']);

        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('sale_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('sale_date', '<=', $request->date_to);
        }

        $query->orderBy('sale_date', 'desc');

        $sales = $query->get(); // On récupère toutes les ventes filtrées, sans pagination

        $data = [
            'sales' => $sales,
            'date_from' => $request->date_from,
            'date_to' => $request->date_to,
            'customer' => $request->filled('customer_id') ? Customer::find($request->customer_id) : null,
            'status' => $request->filled('status') ? SaleStatus::tryFrom($request->status)?->label() : 'Tous',
            'storeName' => config('settings.store_name', 'SmartStore'),
        ];

        // On charge la vue PDF avec les données
        $pdf = PDF::loadView('sales.pdf', $data);
        
        // On peut définir l'orientation en paysage pour avoir plus de place
        $pdf->setPaper('a4', 'landscape');

        // On génère le nom du fichier
        $filename = 'historique_ventes_' . now()->format('Y-m-d') . '.pdf';

        // On envoie le PDF au navigateur pour affichage ou téléchargement
        return $pdf->stream($filename);
    }
}