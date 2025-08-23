<?php

namespace App\Http\Controllers;

use App\Enums\SaleStatus;
use App\Models\Sale;
use App\Models\Product;
use App\Models\Customer;
use App\Models\SaleItem;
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
    // public function index(Request $request)
    // {
    //     $query = Sale::with(['customer', 'user', 'items.product']);

    //     // Filtres
    //     if ($request->filled('customer_id')) {
    //         $query->where('customer_id', $request->customer_id);
    //     }

    //     if ($request->filled('status')) {
    //         $query->where('status', $request->status);
    //     }

    //     if ($request->filled('date_from')) {
    //         $query->whereDate('sale_date', '>=', $request->date_from);
    //     }

    //     if ($request->filled('date_to')) {
    //         $query->whereDate('sale_date', '<=', $request->date_to);
    //     }

    //     // Calculer les totaux AVANT la pagination (pour avoir les vrais totaux)
    //     $totalsQuery = clone $query;
    //     $salesStats = $totalsQuery->selectRaw('
    //         COUNT(*) as total_sales,
    //         COALESCE(SUM(subtotal), 0) as total_subtotal,
    //         COALESCE(SUM(discount_amount), 0) as total_discount_amount,
    //         COALESCE(SUM(total_amount), 0) as total_amount
    //     ')->first();

    //     // Calculer le total des articles vendus
    //     $totalItemsQuery = clone $query;
    //     $totalItems = $totalItemsQuery->join('sale_items', 'sales.id', '=', 'sale_items.sale_id')
    //                                 ->sum('sale_items.quantity');

    //     // Gestion du tri
    //     $sortField = $request->get('sort', 'id');
    //     $sortDirection = $request->get('direction', 'desc');
        
    //     // Colonnes autorisées pour le tri (sécurité)
    //     $allowedSortFields = [
    //         'id', 
    //         'sale_date', 
    //         'customer_id', 
    //         'notes', 
    //         'subtotal', 
    //         'status', 
    //         'discount_percentage', 
    //         'total_amount', 
    //         'user_id',
    //         'created_at'
    //     ];
        
    //     if (!in_array($sortField, $allowedSortFields)) {
    //         $sortField = 'id';
    //     }
        
    //     if (!in_array($sortDirection, ['asc', 'desc'])) {
    //         $sortDirection = 'desc';
    //     }
        
    //     // Tri spécial pour les relations
    //     switch ($sortField) {
    //         case 'customer_id':
    //             // Trier par nom du client, les clients anonymes à la fin
    //             $query->leftJoin('customers', 'sales.customer_id', '=', 'customers.id')
    //                 ->orderByRaw("CASE WHEN customers.name IS NULL THEN 1 ELSE 0 END")
    //                 ->orderBy('customers.name', $sortDirection)
    //                 ->select('sales.*');
    //             break;
                
    //         case 'user_id':
    //             // Trier par nom de l'utilisateur
    //             $query->leftJoin('users', 'sales.user_id', '=', 'users.id')
    //                 ->orderBy('users.name', $sortDirection)
    //                 ->select('sales.*');
    //             break;
                
    //         default:
    //             // Tri normal sur les colonnes de la table sales
    //             $query->orderBy($sortField, $sortDirection);
    //             break;
    //     }
        
    //     // Tri secondaire par ID décroissant si ce n'est pas le champ de tri principal
    //     if ($sortField !== 'id') {
    //         $query->orderBy('id', 'desc');
    //     }

    //     $sales = $query->paginate(20);

    //     $customers = Customer::all();
    //     $statuses = SaleStatus::cases();

    //     return view('sales.index', compact('sales', 'customers', 'statuses', 'salesStats', 'totalItems'));
    // }

    // Si la méthode principale ne fonctionne pas, utilisez cette approche alternative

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

    // SOLUTION ALTERNATIVE : Récupérer toutes les ventes d'abord puis calculer
    $allSalesForStats = Sale::query();
    
    // Réappliquer les mêmes filtres
    if ($request->filled('customer_id')) {
        $allSalesForStats->where('customer_id', $request->customer_id);
    }

    if ($request->filled('status')) {
        $allSalesForStats->where('status', $request->status);
    }

    if ($request->filled('date_from')) {
        $allSalesForStats->whereDate('sale_date', '>=', $request->date_from);
    }

    if ($request->filled('date_to')) {
        $allSalesForStats->whereDate('sale_date', '<=', $request->date_to);
    }

    // Récupérer toutes les ventes pour les stats
    $salesForStats = $allSalesForStats->get();
    
    // Calculer les totaux manuellement
    $salesStats = (object) [
        'total_sales' => $salesForStats->count(),
        'total_subtotal' => $salesForStats->sum('subtotal'),
        'total_discount_amount' => $salesForStats->sum('discount_amount'), 
        'total_amount' => $salesForStats->sum('total_amount')
    ];

    // Calculer le total des articles vendus
    $totalItems = \DB::table('sale_items')
        ->whereIn('sale_id', $salesForStats->pluck('id'))
        ->sum('quantity');

    // Gestion du tri (comme avant)
    $sortField = $request->get('sort', 'id');
    $sortDirection = $request->get('direction', 'desc');
    
    $allowedSortFields = [
        'id', 'sale_date', 'customer_id', 'notes', 'subtotal', 
        'status', 'discount_percentage', 'total_amount', 'user_id', 'created_at'
    ];
    
    if (!in_array($sortField, $allowedSortFields)) {
        $sortField = 'id';
    }
    
    if (!in_array($sortDirection, ['asc', 'desc'])) {
        $sortDirection = 'desc';
    }
    
    // Tri selon le champ
    switch ($sortField) {
        case 'customer_id':
            $query->leftJoin('customers', 'sales.customer_id', '=', 'customers.id')
                  ->orderByRaw("CASE WHEN customers.name IS NULL THEN 1 ELSE 0 END")
                  ->orderBy('customers.name', $sortDirection)
                  ->select('sales.*');
            break;
            
        case 'user_id':
            $query->leftJoin('users', 'sales.user_id', '=', 'users.id')
                  ->orderBy('users.name', $sortDirection)
                  ->select('sales.*');
            break;
            
        default:
            $query->orderBy($sortField, $sortDirection);
            break;
    }
    
    if ($sortField !== 'id') {
        $query->orderBy('id', 'desc');
    }

    $sales = $query->paginate(20);
    
    // Attacher les statistiques
    $sales->salesStats = $salesStats;
    $sales->totalItems = $totalItems;
    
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
        $sale->load('items.product', 'returns');
        $customers = Customer::all();
        $products = Product::all();
        
        return view('sales.edit', compact('sale', 'customers', 'products'));
    }

    public function update(Request $request, Sale $sale)
    {
        // Validation pour la mise à jour
        $request->validate([
            'customer_id' => 'nullable|exists:customers,id',
            'sale_date' => 'required|date',
            'discount_percentage' => 'nullable|numeric|min:0|max:100',
            'notes' => 'nullable|string|max:1000',
            'items' => 'required|array|min:1',
            'items.*' => 'required|array',
            'items.*.product_id' => 'required|integer|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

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
     * Generate and download PDF receipt for a sale.
     * @param Sale $sale
     * @return \Illuminate\Http\Response
     */
    public function generateReceipt(Sale $sale)
    {
        try {
            $sale->load(['customer', 'user', 'items.product']);
            
            $pdf = PDF::loadView('sales.receipt', compact('sale'));
            $fileName = 'recu_vente_' . $sale->id . '_' . date('Y-m-d') . '.pdf';
            
            return $pdf->download($fileName);
        } catch (\Exception $e) {
            Log::error('Erreur génération PDF: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Erreur lors de la génération du reçu PDF.']);
        }
    }

    /**
     * Export sales to PDF
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function exportPdf(Request $request)
    {
        try {
            // Build the query with the same filters as index method
            $query = Sale::with(['customer', 'user', 'items.product']);

            // Apply filters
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

            // Get sales data (ordered by most recent first)
            $sales = $query->orderBy('id', 'desc')->get();

            // Get customer info if filtered by customer
            $customer = null;
            if ($request->filled('customer_id')) {
                $customer = Customer::find($request->customer_id);
            }

            // Prepare data for PDF
            $data = [
                'sales' => $sales,
                'storeName' => config('app.name', 'Mon Magasin'),
                'date_from' => $request->date_from,
                'date_to' => $request->date_to,
                'customer' => $customer,
            ];

            // Generate PDF
            $pdf = PDF::loadView('sales.pdf', $data);
            
            // Set PDF options
            $pdf->setPaper('A4', 'landscape'); // Landscape for better table display
            $pdf->setOptions([
                'defaultFont' => 'sans-serif',
                'isRemoteEnabled' => true,
                'isHtml5ParserEnabled' => true,
                'chroot' => public_path(),
            ]);

            // Generate filename
            $filename = 'historique_ventes_' . date('Y-m-d_H-i-s');
            if ($request->filled('date_from') || $request->filled('date_to')) {
                $filename .= '_periode';
                if ($request->filled('date_from')) {
                    $filename .= '_du_' . \Carbon\Carbon::parse($request->date_from)->format('Y-m-d');
                }
                if ($request->filled('date_to')) {
                    $filename .= '_au_' . \Carbon\Carbon::parse($request->date_to)->format('Y-m-d');
                }
            }
            if ($customer) {
                $filename .= '_' . \Illuminate\Support\Str::slug($customer->name);
            }
            $filename .= '.pdf';

            // Return PDF for download
            return $pdf->download($filename);

        } catch (\Exception $e) {
            Log::error('Erreur génération PDF historique ventes: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'request' => $request->all()
            ]);
            
            return back()->withErrors(['error' => 'Erreur lors de la génération du PDF: ' . $e->getMessage()]);
        }
    }

    /**
     * Get product details for AJAX requests.
     * @param Product $product
     * @return \Illuminate\Http\JsonResponse
     */
    public function getProductDetails(Product $product)
    {
        return response()->json([
            'id' => $product->id,
            'name' => $product->name,
            'price' => $product->price,
            'quantity' => $product->quantity,
            'description' => $product->description
        ]);
    }

    /**
     * Search products for autocomplete.
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
        public function searchProducts(Request $request)
        {
            if (!$request->wantsJson() && !$request->ajax()) {
                return response()->json(['error' => 'Cette route ne supporte que les requêtes AJAX/JSON'], 400);
            }

            try {
                $request->validate([
                    'q' => 'required|string|min:1|max:255'
                ]);

                $query = trim($request->get('q', ''));
                
                if (strlen($query) < 1) {
                    return response()->json([]);
                }

                Log::info('Recherche de produits API', [
                    'query' => $query,
                    'user_id' => Auth::id()
                ]);

                // VERSION CORRIGÉE - Requête moins restrictive
                $products = Product::where(function($q) use ($query) {
                        $q->where('name', 'LIKE', '%' . $query . '%')
                        ->orWhere('code', 'LIKE', '%' . $query . '%')
                        ->orWhere('barcode', 'LIKE', '%' . $query . '%')
                        ->orWhere('description', 'LIKE', '%' . $query . '%');
                    })
                    ->orderByRaw("
                        CASE 
                            WHEN name LIKE ? THEN 1
                            WHEN code LIKE ? THEN 2
                            WHEN barcode LIKE ? THEN 3
                            ELSE 4
                        END
                    ", ["{$query}%", "{$query}%", "{$query}%"])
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

                Log::info('Produits trouvés', ['count' => $products->count()]);

                $formattedProducts = $products->map(function($product) {
                    $price = $product->selling_price ?? $product->price ?? $product->unit_price ?? 0;
                    $stock = $product->quantity ?? $product->stock_quantity ?? 0;

                    return [
                        'id' => (int) $product->id,
                        'name' => trim($product->name),
                        'code' => $product->code,
                        'barcode' => $product->barcode,
                        'description' => $product->description,
                        'selling_price' => (float) $price,
                        'price' => (float) $price,
                        'unit_price' => (float) $price,
                        'quantity' => (int) $stock,
                        'stock_quantity' => (int) $stock,
                        'is_available' => $stock > 0 && $price > 0
                    ];
                });

                return response()->json($formattedProducts->values()->all());

            } catch (\Exception $e) {
                Log::error('Erreur recherche produits', [
                    'message' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
                
                return response()->json([
                    'error' => 'Erreur serveur',
                    'message' => config('app.debug') ? $e->getMessage() : 'Erreur interne'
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
     * Get sales statistics.
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getStatistics(Request $request)
    {
        $dateFrom = $request->get('date_from', now()->startOfMonth()->toDateString());
        $dateTo = $request->get('date_to', now()->toDateString());

        $query = Sale::whereBetween('sale_date', [$dateFrom, $dateTo]);

        $stats = [
            'total_sales' => $query->count(),
            'total_amount' => $query->sum('total_amount'),
            'average_amount' => $query->avg('total_amount'),
            'top_products' => $this->getTopProducts($dateFrom, $dateTo),
            'sales_by_status' => $this->getSalesByStatus($dateFrom, $dateTo),
            'daily_sales' => $this->getDailySales($dateFrom, $dateTo)
        ];

        return response()->json($stats);
    }

    /**
     * Duplicate an existing sale.
     * @param Sale $sale
     * @return \Illuminate\Http\RedirectResponse
     */
    public function duplicate(Sale $sale)
    {
        try {
            DB::beginTransaction();

            // Créer une nouvelle vente basée sur l'existante
            $newSale = $sale->replicate();
            $newSale->sale_date = now()->format('Y-m-d');
            $newSale->status = SaleStatus::Pending->value;
            $newSale->user_id = Auth::id();
            $newSale->save();

            // Dupliquer les articles
            foreach ($sale->items as $item) {
                $newItem = $item->replicate();
                $newItem->sale_id = $newSale->id;
                $newItem->save();
            }

            DB::commit();

            return redirect()->route('sales.edit', $newSale)
                ->with('success', 'Vente dupliquée avec succès! Vous pouvez maintenant la modifier.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur duplication vente: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Erreur lors de la duplication de la vente.']);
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
     * @param Request $request
     * @param Sale $sale
     * @throws \Exception
     */
    private function _processSale(Request $request, Sale $sale): void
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
                'sale_date' => $request->sale_date ?? now()->format('Y-m-d'),
                'status' => $request->status ?? SaleStatus::Completed->value,
                'discount_percentage' => $request->discount_percentage ?? 0,
                'tax_percentage' => $request->tax_percentage ?? 0,
                'notes' => $request->notes
            ]);
            
            if ($isNewSale) {
                $sale->user_id = Auth::id();
            }
            $sale->save();

            // Traiter les nouveaux articles
            $productIds = collect($request->items)->pluck('product_id');
            $products = Product::whereIn('id', $productIds)->get()->keyBy('id');
            
            $subtotal = 0;
            
            foreach ($request->items as $item) {
                $product = $products->get($item['product_id']);
                
                if (!$product) {
                    throw new \Exception("Produit introuvable avec l'ID : {$item['product_id']}");
                }

                // Vérifier le stock disponible
                if ($product->quantity < $item['quantity']) {
                    throw new \Exception("Stock insuffisant pour le produit '{$product->name}'. Disponible : {$product->quantity}");
                }

                // Créer l'article de vente
                $saleItem = new SaleItem([
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'] ?? $product->price,
                    'total_price' => ($item['unit_price'] ?? $product->price) * $item['quantity']
                ]);
                
                $sale->items()->save($saleItem);
                
                // Décrémenter le stock
                $product->decrement('quantity', $item['quantity']);
                
                $subtotal += $saleItem->total_price;
            }

            // Calculer et mettre à jour les totaux
            $discountAmount = ($subtotal * $sale->discount_percentage) / 100;
            $subtotalAfterDiscount = $subtotal - $discountAmount;
            $taxAmount = ($subtotalAfterDiscount * $sale->tax_percentage) / 100;
            $totalAmount = $subtotalAfterDiscount + $taxAmount;

            $sale->update([
                'subtotal' => $subtotal,
                'discount_amount' => $discountAmount,
                'tax_amount' => $taxAmount,
                'total_amount' => $totalAmount
            ]);
        });
    }

    /**
     * Get top selling products for statistics.
     * @param string $dateFrom
     * @param string $dateTo
     * @return \Illuminate\Support\Collection
     */
    private function getTopProducts(string $dateFrom, string $dateTo)
    {
        return DB::table('sale_items')
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->whereBetween('sales.sale_date', [$dateFrom, $dateTo])
            ->select('products.name', DB::raw('SUM(sale_items.quantity) as total_quantity'))
            ->groupBy('products.id', 'products.name')
            ->orderBy('total_quantity', 'desc')
            ->take(5)
            ->get();
    }

    /**
     * Get sales grouped by status.
     * @param string $dateFrom
     * @param string $dateTo
     * @return \Illuminate\Support\Collection
     */
    private function getSalesByStatus(string $dateFrom, string $dateTo)
    {
        return Sale::whereBetween('sale_date', [$dateFrom, $dateTo])
            ->select('status', DB::raw('COUNT(*) as count'), DB::raw('SUM(total_amount) as total'))
            ->groupBy('status')
            ->get();
    }

    /**
     * Get daily sales for the period.
     * @param string $dateFrom
     * @param string $dateTo
     * @return \Illuminate\Support\Collection
     */
    private function getDailySales(string $dateFrom, string $dateTo)
    {
        return Sale::whereBetween('sale_date', [$dateFrom, $dateTo])
            ->select(
                DB::raw('DATE(sale_date) as date'),
                DB::raw('COUNT(*) as sales_count'),
                DB::raw('SUM(total_amount) as total_amount')
            )
            ->groupBy(DB::raw('DATE(sale_date)'))
            ->orderBy('date')
            ->get();
    }
}