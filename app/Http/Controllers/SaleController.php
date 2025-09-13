<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Customer;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Enums\SaleStatus;
use App\Http\Requests\StoreSaleRequest;
use App\Http\Requests\UpdateSaleRequest;
use App\Services\SaleService;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Throwable;

class SaleController extends Controller
{
    protected SaleService $saleService;

    public function __construct(SaleService $saleService)
    {
        $this->saleService = $saleService;
        $this->middleware('auth');

        // Appliquer les permissions granulaires par action
        // Les permissions générales sont vérifiées ici.
        // La logique de possession sera gérée par la Policy dans chaque méthode.
        $this->middleware('can:voir-ventes')->only(['index']);
        $this->middleware('can:creer-ventes')->only(['create', 'store']);
        // Les permissions pour show, edit, update, destroy, generateReceipt seront vérifiées avec $this->authorize()
        // sur l'instance de la vente.
    }

    /**
     * Obtenir la permission nécessaire selon l'action
     */
    private function getPermissionForAction($action)
    {
        // Cette méthode n'est plus nécessaire
    }

    /**
     * Display a listing of sales with filters and statistics.
     * @param Request $request
     */
    public function index(Request $request)
    {
        $query = Sale::with(['customer', 'user', 'items:id,sale_id']); // Optimize items loading

        // Apply filters using helper method
        $this->applySaleFilters($query, $request);
        $sales = $query->paginate(20);

        // Get filter data
        $customers = Customer::orderBy('name')->get(['id', 'name']);
        $statuses = collect(SaleStatus::cases())->pluck('value', 'name');

        return view('sales.index', [
            'sales' => $sales,
            'customers' => $customers,
            'statuses' => $statuses,
        ]);
    }

    /**
     * Show the form for creating a new sale.
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function create(Request $request)
    {
        $formData = $this->getFormData();
        
        // Ajouter des statistiques rapides pour le POS
        $stats = $this->getPOSStats();
        
        // Extract variables so they're directly accessible in the view
        $customers = $formData['customers'];
        $productsData = $formData['products']; // Renamed for clarity in POS context
        $payment_methods = $formData['payment_methods'];
        $statuses = $formData['statuses'];
        
        return view('sales.create', compact(
            'customers', 
            'productsData', 
            'payment_methods', 
            'statuses', 
            'stats'
        ));
    }

    /**
     * Store a newly created sale in storage.
     * @param StoreSaleRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(StoreSaleRequest $request)
    {
        try {
            DB::beginTransaction();
            
            $validatedData = $request->validated();
            
            // Créer la vente
            $sale = Sale::create([
                'customer_id' => $validatedData['customer_id'] ?? null,
                'user_id' => Auth::id(),
                'sale_date' => now(),
                'status' => SaleStatus::Completed,
                'payment_method' => $validatedData['payment_method'] ?? 'cash',
                'subtotal_amount' => $validatedData['subtotal_amount'] ?? 0,
                'tax_amount' => $validatedData['tax_amount'] ?? 0,
                'total_amount' => $validatedData['total_amount'] ?? 0,
                'notes' => $validatedData['notes'] ?? null,
            ]);

            // Ajouter les articles
            if (isset($validatedData['items']) && is_array($validatedData['items'])) {
                foreach ($validatedData['items'] as $itemData) {
                    $product = Product::findOrFail($itemData['product_id']);
                    
                    // Vérifier le stock
                    if ($product->quantity < $itemData['quantity']) {
                        throw new \Exception("Stock insuffisant pour {$product->name}");
                    }
                    
                    // Créer l'article de vente
                    SaleItem::create([
                        'sale_id' => $sale->id,
                        'product_id' => $itemData['product_id'],
                        'quantity' => $itemData['quantity'],
                        'unit_price' => $itemData['unit_price'],
                        'total_price' => $itemData['total_price'],
                    ]);
                    
                    // Mettre à jour le stock
                    $product->decrement('quantity', $itemData['quantity']);
                }
            }

            DB::commit();

            // Imprimer le reçu si demandé
            if ($request->get('print_receipt')) {
                $receiptUrl = route('sales.receipt', $sale);
                return redirect()->route('sales.index')
                    ->with('success', 'Vente enregistrée avec succès!')
                    ->with('print_receipt', $receiptUrl);
            }

            return redirect()->route('sales.index')
                ->with('success', 'Vente enregistrée avec succès!');

        } catch (Throwable $e) {
            DB::rollBack();
            
            Log::error('Erreur création vente POS: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'request' => $request->all()
            ]);
            
            return back()
                ->withInput()
                ->with('error', 'Erreur lors de la création de la vente: ' . $e->getMessage());
        }
    }

    /**
     * Get POS statistics for dashboard
    */
    private function getPOSStats()
    {
        $today = now()->startOfDay();
        $thisMonth = now()->startOfMonth();
        
        return [
            'today_sales' => Sale::whereDate('created_at', $today)
                ->where('status', SaleStatus::Completed)
                ->sum('total_amount'),
                
            'today_transactions' => Sale::whereDate('created_at', $today)
                ->where('status', SaleStatus::Completed)
                ->count(),
                
            'monthly_sales' => Sale::where('created_at', '>=', $thisMonth)
                ->where('status', SaleStatus::Completed)
                ->sum('total_amount'),
                
            'average_basket' => Sale::whereDate('created_at', $today)
                ->where('status', SaleStatus::Completed)
                ->avg('total_amount') ?? 0,
                
            'low_stock_products' => Product::where('quantity', '<=', 5)
                ->where('quantity', '>', 0)
                ->count(),
                
            'out_of_stock_products' => Product::where('quantity', 0)->count()
        ];
    }

    /**
     * Show the specified sale.
     * @param Sale $sale
     * @return \Illuminate\View\View
     */
    public function show(Sale $sale)
    {
        // Utilise la méthode 'view' de SalePolicy
        $this->authorize('view', $sale);

        $sale->load('customer', 'user', 'items.product');
        return view('sales.show', compact('sale'));
    }
     
    public function edit(Sale $sale)
    {
        $sale->load('items.product');

        // Utilise la méthode 'update' de SalePolicy
        $this->authorize('update', $sale);

        $formData = $this->getFormData();
        
        // Extract variables for consistency with create method
        $customers = $formData['customers'];
        $products = $formData['products'];
        $payment_methods = $formData['payment_methods'];
        $statuses = $formData['statuses'];

        return view('sales.edit', compact(
            'sale',
            'customers', 
            'products', 
            'payment_methods', 
            'statuses'
        ));
    }

    /**
     * Update the specified sale in storage.
     * @param UpdateSaleRequest $request
     * @param Sale $sale
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(UpdateSaleRequest $request, Sale $sale)
    {
        // Utilise la méthode 'update' de SalePolicy
        $this->authorize('update', $sale);

        try {
            $this->saleService->updateSale($sale, $request->validated());

            return redirect()->route('sales.show', $sale)
                ->with('success', 'Vente mise à jour avec succès!');

        } catch (Throwable $e) {
            Log::error('Erreur mise à jour vente: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'sale_id' => $sale->id,
                'request' => $request->all()
            ]);
            return back()->withInput()->with('error', 'Erreur lors de la mise à jour: ' . $e->getMessage());
        }
    }

    public function destroy(Sale $sale)
    {
        // Utilise la méthode 'delete' de SalePolicy
        $this->authorize('delete', $sale);

        try {
            $this->saleService->deleteSale($sale);

            return redirect()->route('sales.index')
                ->with('success', 'Vente supprimée avec succès!');

        } catch (Throwable $e) {
            Log::error('Erreur suppression vente: ' . $e->getMessage(), [
                'sale_id' => $sale->id,
                'trace' => $e->getTraceAsString()
            ]);
            return back()->with('error', 'Erreur lors de la suppression: ' . $e->getMessage());
        }
    }

    /**
     * Generate PDF receipt for a sale.
     * @param Sale $sale
     * @return \Illuminate\Http\Response
     */
    public function generateReceipt(Sale $sale)
    {
        // Utilise la méthode 'view' de SalePolicy pour le reçu
        $this->authorize('view', $sale);

        try {
            $sale->load('customer', 'items.product');
            $pdf = PDF::loadView('sales.receipt', compact('sale'));
            $fileName = 'recu_vente_' . $sale->id . '_' . date('Y-m-d') . '.pdf';
            
            return $pdf->stream($fileName); // Use stream() for previewing in browser
        } catch (\Exception $e) {
            Log::error('Erreur génération PDF: ' . $e->getMessage(), [
                'sale_id' => $sale->id,
            ]);
            return back()->with('error', 'Erreur lors de la génération du PDF: ' . $e->getMessage());
        }
    }
     
    /**
     * Enhanced product search for POS with real-time stock
     */
    public function searchProducts(Request $request)
    {
        // Add detailed logging
        \Log::info('Product search API called', [
            'user_id' => \Auth::id(),
            'is_authenticated' => \Auth::check(),
            'request_params' => $request->all(),
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent()
        ]);

        try {
            $request->validate([
                'q' => 'nullable|string|max:255',
                'barcode' => 'nullable|string|max:255',
                'product_id' => 'nullable|integer|exists:products,id'
            ]);

            $query = trim($request->get('q', ''));
            $barcode = trim($request->get('barcode', ''));
            $productId = $request->get('product_id');

            // If no search parameters provided, return empty result
            if (empty($query) && empty($barcode) && empty($productId)) {
                return response()->json([]);
            }

            // Build query step by step with error checking
            $productsQuery = \App\Models\Product::query();
            
            // Test if Product model exists and table is accessible
            try {
                $testCount = $productsQuery->count();
                \Log::info("Products table accessible, total count: {$testCount}");
            } catch (\Exception $e) {
                \Log::error('Products table not accessible: ' . $e->getMessage());
                throw new \Exception('Database access error: ' . $e->getMessage());
            }

            // Add search conditions
            if ($productId) {
                $productsQuery->where('id', $productId);
            } elseif ($barcode) {
                $productsQuery->where('barcode', $barcode);
            } else {
                $productsQuery->where(function($q) use ($query) {
                    $q->where('name', 'LIKE', "%{$query}%")
                      ->orWhere('code', 'LIKE', "%{$query}%")
                      ->orWhere('barcode', 'LIKE', "%{$query}%");
                });
            }

            // Add filters
            $productsQuery->where('status', 'active')
                         ->where(function($q) {
                             $q->where('quantity', '>', 0)
                               ->orWhere('stock_quantity', '>', 0);
                         });

            // Execute query
            $products = $productsQuery
                ->select([
                    'id', 'name', 'code', 'barcode', 
                    'price', 'selling_price', 'unit_price',
                    'quantity', 'stock_quantity', 'status'
                ])
                ->limit(20)
                ->get();

            // Transform results
            $results = $products->map(function ($product) {
                $availableStock = max($product->quantity ?? 0, $product->stock_quantity ?? 0);
                $sellingPrice = $product->selling_price ?? $product->unit_price ?? $product->price ?? 0;
                
                return [
                    'id' => $product->id,
                    'name' => $product->name ?? 'Produit sans nom',
                    'code' => $product->code ?? '',
                    'barcode' => $product->barcode ?? '',
                    'selling_price' => (float) $sellingPrice,
                    'unit_price' => (float) ($product->unit_price ?? $sellingPrice),
                    'price' => (float) ($product->price ?? $sellingPrice),
                    'stock_quantity' => $availableStock,
                    'quantity' => $availableStock,
                    'stock' => $availableStock,
                    'is_available' => $availableStock > 0,
                    'low_stock' => $availableStock > 0 && $availableStock <= 5,
                    'formatted_price' => number_format($sellingPrice, 0, ',', ' ') . ' FCFA',
                ];
            });

            \Log::info('Product search completed', [
                'results_count' => $results->count(),
                'query' => $query,
                'barcode' => $barcode
            ]);
            
            return response()->json($results->values()->toArray());

        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::warning('Product search validation failed', ['errors' => $e->errors()]);
            return response()->json([
                'error' => 'Paramètres de recherche invalides',
                'details' => $e->errors()
            ], 422);
            
        } catch (\Exception $e) {
            \Log::error('Product search failed', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'error' => 'Erreur lors de la recherche de produits',
                'message' => config('app.debug') ? $e->getMessage() : 'Erreur interne du serveur'
            ], 500);
        }
    }

    /**
     * Get top selling products for statistics.
     * @param string $dateFrom
     * @param string $dateTo
     * @return array
     */
    private function getTopSellingProducts($dateFrom, $dateTo): array
    {
        return DB::table('sale_items')
            ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->whereBetween('sales.sale_date', [$dateFrom, $dateTo])
            ->where('sales.status', SaleStatus::Completed->value)
            ->select(
                'products.id',
                'products.name',
                DB::raw('SUM(sale_items.quantity) as total_sold'),
                DB::raw('SUM(sale_items.total_amount) as total_revenue')
            )
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('total_sold')
            ->limit(10)
            ->get()
            ->toArray();
    }

    /**
     * Apply filters to sales query.
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param Request $request
     */
    private function applySaleFilters($query, Request $request)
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

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'LIKE', "%{$search}%")
                  ->orWhereHas('customer', function ($q) use ($search) {
                      $q->where('name', 'LIKE', "%{$search}%");
                  });
            });
        }

        $query->orderBy('id', 'desc');
    }

    /**
     * Updated form data with better product formatting
     */
    private function getFormData(): array
    {
        // Cache customers for 10 minutes
        $customers = Cache::remember('sales.form.customers', 600, function () {
            return Customer::orderBy('name')->get(['id', 'name', 'email']);
        });

        // PERFORMANCE: Cache a smaller, representative set of products for initial page load.
        // The full product search is handled by the async search endpoint.
        // We'll load the 50 most recently updated products that are in stock.
        $products = Cache::remember('sales.form.products.pos_initial', 600, function () {
            return Product::select(
                'id', 'name', 'code', 'barcode', 'selling_price', 'unit_price', 'quantity'
            )
            ->where('quantity', '>', 0) // Seulement produits en stock
            ->orderByDesc('updated_at') // Prioritize recently updated items
            ->limit(50) // Limit the initial payload
            ->get()
            ->map(function ($product) {
                $sellingPrice = $product->selling_price ?? $product->unit_price ?? 0;
                $quantity = $product->quantity ?? 0;

                return (object) [
                    'id' => $product->id,
                    'name' => $product->name,
                    'code' => $product->code ?? '',
                    'barcode' => $product->barcode ?? '',
                    'selling_price' => (float) $sellingPrice,
                    'unit_price' => (float) ($product->unit_price ?? $sellingPrice),
                    'stock_quantity' => (int) $quantity,
                    'quantity' => (int) $quantity, // Alias for compatibility
                    'is_available' => $quantity > 0,
                    'low_stock' => $quantity > 0 && $quantity <= 5
                ];
            });
        });

        return [
            'customers' => $customers,
            'products' => $products,
            'statuses' => SaleStatus::cases(),
            'payment_methods' => [
                'cash' => 'Espèces',
                'card' => 'Carte bancaire', 
                'mobile_money' => 'Mobile Money',
                'check' => 'Chèque',
                'bank_transfer' => 'Virement bancaire'
            ]
        ];
    }
}