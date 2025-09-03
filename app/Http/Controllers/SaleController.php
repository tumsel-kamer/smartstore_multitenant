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
    /**
     * Display a listing of sales with filters and statistics.
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $query = Sale::with(['customer', 'user', 'items.product']);

        // Apply filters using helper method
        $this->applySaleFilters($query, $request);

        // Calculate statistics before pagination
        $salesStats = $this->calculateSalesStatistics($query);

        // Apply sorting
        $this->applySorting($query, $request);

        // Paginate results
        $sales = $query->paginate(20);

        // Get filter data
        $customers = Customer::all();
        $statuses = SaleStatus::cases();

        return view('sales.index', compact(
            'sales', 
            'customers', 
            'statuses', 
            'salesStats'
        ));
    }

    /**
     * Show the form for creating a new sale.
     * @param Request $request
     * @return \Illuminate\View\View
     */
    /**
 * Show the form for creating a new sale.
 * @param Request $request
 * @return \Illuminate\View\View
 */
public function create(Request $request)
{
    $customers = Customer::all();
    
    // Correction: Assurer la cohérence des noms de champs
    $products = Product::select(
        'id', 
        'name', 
        'code', 
        'barcode', 
        'selling_price', 
        'unit_price', 
        'quantity'
    )->orderBy('name')->get();

    // Transformation pour assurer la cohérence avec le JavaScript
    $products = $products->map(function($product) {
        return (object) [
            'id' => $product->id,
            'name' => $product->name,
            'code' => $product->code,
            'barcode' => $product->barcode,
            'selling_price' => $product->selling_price ?? $product->unit_price,
            'unit_price' => $product->unit_price ?? $product->selling_price,
            'stock_quantity' => $product->quantity,
            'quantity' => $product->quantity
        ];
    });
    
    $statuses = SaleStatus::cases();
    $returns = collect(); // Initialize empty returns collection
    
    if ($request->filled('sale_id')) {
        $sale = Sale::with('returns')->find($request->sale_id);
        $returns = $sale->returns ?? collect();
    }

    // Debug en développement
    if (config('app.debug')) {
        \Log::info('Produits dans create:', [
            'count' => $products->count(),
            'first_product' => $products->first()
        ]);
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
        try {
            // Validate stock before processing
            $stockErrors = $this->validateStock($request->items);
            if (!empty($stockErrors)) {
                return back()->withInput()->withErrors($stockErrors);
            }

            DB::beginTransaction();

            // Create the sale
            $sale = new Sale();
            $this->_processSale($request, $sale);

            DB::commit();

            return redirect()->route('sales.index')
                ->with('success', 'Vente enregistrée avec succès');

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Erreur création vente: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'request' => $request->all()
            ]);
            
            return back()
                ->withInput()
                ->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Display the specified sale.
     * @param Sale $sale
     * @return \Illuminate\View\View
     */
    public function show(Sale $sale)
    {
        $sale->load(['customer', 'user', 'items.product', 'returns']);
        return view('sales.show', compact('sale'));
    }

    /**
     * Show the form for editing the specified sale.
     * @param Sale $sale
     * @return \Illuminate\View\View
     */
    public function edit(Sale $sale)
    {
        $sale->load('items.product', 'returns');
        $customers = Customer::all();
        // Fixed: Use consistent field naming
        $products = Product::select('id', 'name', 'code', 'barcode', 'selling_price', 'unit_price', 'quantity as stock_quantity')
                        ->orderBy('name')
                        ->get();
        
        return view('sales.edit', compact('sale', 'customers', 'products'));
    }

    /**
     * Update the specified sale in storage.
     * @param Request $request
     * @param Sale $sale
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Sale $sale)
    {
        // Validation for update
        $request->validate([
            'customer_id' => 'nullable|exists:customers,id',
            'sale_date' => 'required|date',
            'discount_percentage' => 'nullable|numeric|min:0|max:100',
            'tax_percentage' => 'nullable|numeric|min:0|max:100',
            'notes' => 'nullable|string|max:1000',
            'status' => 'required|string',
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
            Log::error('Erreur mise à jour vente: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'sale_id' => $sale->id,
                'request' => $request->all()
            ]);
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Remove the specified sale from storage.
     * @param Sale $sale
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Sale $sale)
    {
        try {
            DB::beginTransaction();

            // Restore stock
            foreach ($sale->items as $item) {
                if ($item->product) {
                    $item->product->increment('quantity', $item->quantity);
                }
            }

            // Delete associated returns
            $sale->returns()->delete();
            
            // Delete sale items
            $sale->items()->delete();
            
            // Delete the sale
            $sale->delete();

            DB::commit();

            return redirect()->route('sales.index')
                ->with('success', 'Vente supprimée avec succès!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur suppression vente: ' . $e->getMessage(), [
                'sale_id' => $sale->id,
                'trace' => $e->getTraceAsString()
            ]);
            return back()->withErrors(['error' => 'Erreur lors de la suppression: ' . $e->getMessage()]);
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
            Log::error('Erreur génération PDF: ' . $e->getMessage(), [
                'sale_id' => $sale->id,
                'trace' => $e->getTraceAsString()
            ]);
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

            // Apply filters using helper method
            $this->applySaleFilters($query, $request);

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
                'exportDate' => now()->format('d/m/Y H:i'),
            ];

            // Generate PDF
            $pdf = PDF::loadView('sales.pdf', $data);
            
            // Set PDF options
            $pdf->setPaper('A4', 'landscape');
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
            'unit_price' => $product->unit_price ?? $product->selling_price,
            'quantity' => $product->quantity,
            'description' => $product->description,
            'formatted_price' => number_format($product->unit_price ?? $product->selling_price, 0, '.', ' ') . ' FCFA'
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
                ", ["$query%", "$query%", "$query%"])
                ->limit(15)
                ->get([
                    'id', 
                    'name', 
                    'code', 
                    'barcode', 
                    'selling_price',
                    'unit_price',
                    'quantity',
                    'description'
                ]);

            Log::info('Produits trouvés', ['count' => $products->count()]);
            
            $formattedProducts = $products->map(function($product) {
                $price = $product->selling_price ?? $product->unit_price ?? 0;
                $stock = $product->quantity ?? 0;

                return [
                    'id' => (int) $product->id,
                    'name' => trim($product->name),
                    'code' => $product->code,
                    'barcode' => $product->barcode,
                    'description' => $product->description,
                    'selling_price' => (float) $price,
                    'unit_price' => (float) $price,
                    'quantity' => (int) $stock,
                    'stock_quantity' => (int) $stock,
                    'formatted_price' => number_format($price, 0, '.', ' ') . ' FCFA',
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
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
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
        try {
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
        } catch (\Exception $e) {
            Log::error('Erreur récupération statistiques: ' . $e->getMessage());
            return response()->json(['error' => 'Erreur lors du calcul des statistiques'], 500);
        }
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

            // Create a new sale based on the existing one
            $newSale = $sale->replicate();
            $newSale->sale_date = now()->format('Y-m-d');
            $newSale->status = SaleStatus::Pending->value;
            $newSale->user_id = Auth::id();
            $newSale->save();

            // Duplicate items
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
            Log::error('Erreur duplication vente: ' . $e->getMessage(), [
                'sale_id' => $sale->id,
                'trace' => $e->getTraceAsString()
            ]);
            return back()->withErrors(['error' => 'Erreur lors de la duplication de la vente.']);
        }
    }

    /**
     * Validate stock availability for requested items.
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
     * Process sale creation or update logic within a transaction.
     * @param Request $request
     * @param Sale $sale
     * @throws \Exception
     */
    private function _processSale(Request $request, Sale $sale): void
    {
        DB::transaction(function () use ($request, $sale) {
            $isNewSale = !$sale->exists;

            // For updates, restore old stock and delete old items
            if (!$isNewSale) {
                foreach ($sale->items as $item) {
                    if ($item->product) {
                        $item->product->increment('quantity', $item->quantity);
                    }
                }
                $sale->items()->delete();
            }

            // Update or create main sale record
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

            // Process new items
            $productIds = collect($request->items)->pluck('product_id');
            $products = Product::whereIn('id', $productIds)->get()->keyBy('id');
            
            $subtotal = 0;
            
            foreach ($request->items as $item) {
                $product = $products->get($item['product_id']);
                
                if (!$product) {
                    throw new \Exception("Produit introuvable avec l'ID : {$item['product_id']}");
                }

                // Check available stock
                if ($product->quantity < $item['quantity']) {
                    throw new \Exception("Stock insuffisant pour le produit '{$product->name}'. Disponible : {$product->quantity}");
                }

                // Create sale item
                $unitPrice = $item['unit_price'] ?? $product->selling_price ?? $product->unit_price;
                $totalPrice = $unitPrice * $item['quantity'];
                
                $saleItem = new SaleItem([
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $unitPrice,
                    'total_price' => $totalPrice
                ]);
                
                $sale->items()->save($saleItem);
                
                // Decrement stock
                $product->decrement('quantity', $item['quantity']);
                
                $subtotal += $totalPrice;
            }

            // Calculate and update totals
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

    /**
     * Apply request filters to the sales query.
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param Request $request
     */
    private function applySaleFilters(\Illuminate\Database\Eloquent\Builder $query, Request $request): void
    {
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
    }

    /**
     * Calculate sales statistics from a query builder.
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return array
     */
    private function calculateSalesStatistics(\Illuminate\Database\Eloquent\Builder $query): array
    {
        // Clone the query to avoid affecting the main pagination query
        $statsQuery = clone $query;

        $aggregates = $statsQuery->selectRaw('
            COUNT(*) as total_sales,
            COALESCE(SUM(subtotal), 0) as total_subtotal,
            COALESCE(SUM(discount_amount), 0) as total_discount_amount,
            COALESCE(SUM(total_amount), 0) as total_amount
        ')->first();

        $totalSales = (int) $aggregates->total_sales;
        $totalAmount = (float) $aggregates->total_amount;
        $totalSubtotal = (float) $aggregates->total_subtotal;
        $totalDiscountAmount = (float) $aggregates->total_discount_amount;

        // Calculate total items sold from the filtered sales
        $totalItems = 0;
        if ($totalSales > 0) {
            $saleIds = $query->clone()->pluck('id');
            if ($saleIds->isNotEmpty()) {
                $totalItems = SaleItem::whereIn('sale_id', $saleIds)->sum('quantity');
            }
        }

        return [
            'total_sales' => $totalSales,
            'total_subtotal' => $totalSubtotal,
            'total_discount_amount' => $totalDiscountAmount,
            'total_amount' => $totalAmount,
            'total_items' => (int) $totalItems,
            'avg_order_value' => $totalSales > 0 ? $totalAmount / $totalSales : 0,
            'avg_discount_rate' => $totalSubtotal > 0 ? ($totalDiscountAmount / $totalSubtotal) * 100 : 0,
            'avg_items_per_sale' => $totalSales > 0 ? $totalItems / $totalSales : 0,
        ];
    }

    /**
     * Apply sorting to the sales query.
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param Request $request
     */
    private function applySorting(\Illuminate\Database\Eloquent\Builder $query, Request $request): void
    {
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
    }
}