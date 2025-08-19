<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Product;
use App\Models\Customer;
use App\Http\Requests\StoreSaleRequest;
use Illuminate\Http\Request;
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

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $sales = $query->orderBy('created_at', 'desc')->paginate(20);
        $customers = Customer::all();

        return view('sales.index', compact('sales', 'customers'));
    }

    public function create(Request $request)
    {
        $customers = Customer::all();
        $products = Product::where('quantity', '>', 0)->get();
        $returns = collect(); // Initialize empty returns collection
        
        if ($request->filled('sale_id')) {
            $sale = Sale::with('returns')->find($request->sale_id);
            $returns = $sale->returns ?? collect();
        }

        return view('sales.create', compact('customers', 'products', 'returns'));
    }

    public function store(StoreSaleRequest $request)
    {
        // Validation du stock avant la transaction
        $productIds = collect($request->items)->pluck('product_id');
        $products = Product::whereIn('id', $productIds)->get()->keyBy('id');
        $errors = [];

        foreach ($request->items as $index => $item) {
            $product = $products->get($item['product_id']);

            if (!$product) {
                $errors["items.{$index}.product_id"] = "Le produit avec l'ID {$item['product_id']} est invalide.";
                continue;
            }

            if ($product->quantity < $item['quantity']) {
                $errors["items.{$index}.quantity"] = "Stock insuffisant pour le produit '{$product->name}'. Disponible : {$product->quantity}.";
            }
        }

        if (!empty($errors)) {
            return back()->withErrors($errors)->withInput();
        }

        try {
            DB::beginTransaction();

            // Créer la vente
            $sale = Sale::create([
                'customer_id' => $request->customer_id,
                'user_id' => Auth::id(),
                'discount_percentage' => $request->discount_percentage ?? 0,
                'notes' => $request->notes
            ]);

            // Ajouter les articles
            foreach ($request->items as $item) {
                $product = $products->get($item['product_id']);

                // Créer l'article de vente
                $sale->items()->create([
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->selling_price,
                ]);

                // Mettre à jour le stock
                $product->decrement('quantity', $item['quantity']);
            }

            // Calculer le total
            $sale->calculateTotal();

            DB::commit();

            return redirect()->route('sales.show', $sale)
                ->with('success', 'Vente créée avec succès!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur création vente: ' . $e->getMessage());
            return back()->withErrors(['error' => "Une erreur est survenue lors de la création de la vente : " . $e->getMessage()])->withInput();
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
            DB::beginTransaction();

            // Restaurer le stock des anciens articles
            foreach ($sale->items as $item) {
                $item->product->increment('quantity', $item->quantity);
            }

            // Supprimer les anciens articles
            $sale->items()->delete();

            // Mettre à jour la vente
            $sale->update([
                'customer_id' => $request->customer_id,
                'discount_percentage' => $request->discount_percentage ?? 0,
                'notes' => $request->notes
            ]);

            // Ajouter les nouveaux articles
            foreach ($request->items as $item) {
                $product = Product::findOrFail($item['product_id']);
                
                if ($product->quantity < $item['quantity']) {
                    throw new \Exception("Stock insuffisant pour {$product->name}");
                }

                $sale->items()->create([
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->selling_price,
                ]);

                $product->decrement('quantity', $item['quantity']);
            }

            $sale->calculateTotal();

            DB::commit();

            return redirect()->route('sales.show', $sale)
                ->with('success', 'Vente mise à jour avec succès!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur mise à jour vente: ' . $e->getMessage());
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
}