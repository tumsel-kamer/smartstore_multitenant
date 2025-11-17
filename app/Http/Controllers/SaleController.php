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
     * Generate a quote from draft data using Eloquent models
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function generateQuote(Request $request)
    {
        try {
            // Get the draft data from the request
            $draftData = $request->all();
            
            // Validate required fields
            if (!isset($draftData['items']) || empty($draftData['items'])) {
                return response()->json(['error' => 'Aucun article dans le devis'], 400);
            }

            // Create a temporary quote object (not persisted to database)
            $quote = new \stdClass();
            $quote->quote_number = 'DEV-' . date('Y') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
            $quote->created_at = now();
            $quote->valid_until = now()->addDays(30);
            $quote->status = 'pending';
            $quote->subtotal_amount = $draftData['subtotal'] ?? 0;
            $quote->tax_amount = $draftData['tax_amount'] ?? 0;
            $quote->total_amount = $draftData['total_amount'] ?? 0;
            $quote->discount_amount = $draftData['discount_amount'] ?? 0;
            $quote->shipping_amount = $draftData['shipping_amount'] ?? 0;
            $quote->tax_rate = config('app.tax_rate', 19.25);
            $quote->notes = $draftData['notes'] ?? null;
            $quote->terms = 'Devis valable 30 jours. Prix en FCFA TTC.';
            $quote->payment_terms = 'Paiement à la commande';

            // Load customer if provided
            if (isset($draftData['customer_id']) && $draftData['customer_id']) {
                $quote->customer = Customer::find($draftData['customer_id']);
            } else {
                $quote->customer = null;
            }

            // Load user (current authenticated user)
            $quote->user = Auth::user();

            // Transform items to match expected format
            $quote->items = collect($draftData['items'])->map(function($item) {
                $quoteItem = new \stdClass();
                $quoteItem->quantity = $item['quantity'] ?? 1;
                $quoteItem->unit_price = $item['unit_price'] ?? 0;
                $quoteItem->total_price = $item['total_price'] ?? 0;
                $quoteItem->discount_amount = $item['discount_amount'] ?? 0;
                $quoteItem->discount_percentage = $item['discount_percentage'] ?? 0;
                $quoteItem->description = $item['description'] ?? null;
                $quoteItem->product_name = $item['name'] ?? 'Produit';

                // Try to load the actual product if product_id is provided
                if (isset($item['product_id']) && $item['product_id']) {
                    $quoteItem->product = Product::find($item['product_id']);
                    if (!$quoteItem->product) {
                        // Create a mock product object if not found
                        $quoteItem->product = new \stdClass();
                        $quoteItem->product->name = $item['name'] ?? 'Produit';
                        $quoteItem->product->code = $item['code'] ?? null;
                    }
                } else {
                    // Create a mock product object
                    $quoteItem->product = new \stdClass();
                    $quoteItem->product->name = $item['name'] ?? 'Produit';
                    $quoteItem->product->code = $item['code'] ?? null;
                }

                return $quoteItem;
            });

            // Get company information (optional)
            $company = $this->getCompanyInfo();

            // Generate HTML using the blade template
            $html = view('sales.quote', compact('quote', 'company'))->render();
            
            return response($html, 200, [
                'Content-Type' => 'text/html',
            ]);
            
        } catch (\Exception $e) {
            Log::error('Erreur génération devis: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);
            return response()->json([
                'error' => 'Erreur lors de la génération du devis',
                'message' => config('app.debug') ? $e->getMessage() : 'Erreur interne'
            ], 500);
        }
    }

    /**
     * Get company information for quotes
     * @return object|null
     */
    private function getCompanyInfo()
    {
        // You can either:
        // 1. Get from database if you have a companies table
        // 2. Get from config/settings
        // 3. Return hardcoded values
        
        // Option 1: From config (add these to your .env or config files)
        return (object) [
            'name' => config('app.company_name', 'Mon Entreprise'),
            'address' => config('app.company_address', ''),
            'phone' => config('app.company_phone', ''),
            'email' => config('app.company_email', ''),
        ];
        
        // Option 2: If you have a settings/companies table
        // return \App\Models\Company::first();
        
        // Option 3: Hardcoded (not recommended for production)
        // return (object) [
        //     'name' => 'Mon Entreprise',
        //     'address' => '123 Rue Example, Yaoundé',
        //     'phone' => '+237 123 456 789',
        //     'email' => 'contact@monentreprise.com',
        // ];
    }

    /**
     * Helper method to get customer name
     */
    private function getCustomerName($customerId)
    {
        if (!$customerId) {
            return 'Client anonyme';
        }
        
        $customer = Customer::find($customerId);
        return $customer ? $customer->name : 'Client introuvable';
    }

    /**
     * Display a listing of sales with filters and statistics.
     * @param Request $request
     */
    public function index(Request $request)
    {
        $query = Sale::with(['customer', 'user.store', 'items'])
            ->withCount(['items as items_count'])
            ->addSelect([
                'sales.*',
                DB::raw('(SELECT SUM(quantity) FROM sale_items WHERE sale_items.sale_id = sales.id) as total_quantity')
            ])
            ->orderBy('created_at', 'desc');

        // Créer une copie de la query pour calculer le total filtré
        $totalQuery = clone $query;

        // FILTRE PAR MAGASIN (si l'utilisateur a la permission)
        if ($request->filled('store_id') && auth()->user()->can('voir-tous-magasins')) {
            $query->whereHas('user', function($q) use ($request) {
                $q->where('store_id', $request->store_id);
            });
            $totalQuery->whereHas('user', function($q) use ($request) {
                $q->where('store_id', $request->store_id);
            });
        } elseif (!auth()->user()->can('voir-tous-magasins')) {
            // Sinon, filtrer par le magasin de l'utilisateur connecté
            $query->whereHas('user', function($q) {
                $q->where('store_id', auth()->user()->store_id);
            });
            $totalQuery->whereHas('user', function($q) {
                $q->where('store_id', auth()->user()->store_id);
            });
        }

        // Filtre par période
        if ($request->filled('period')) {
            switch ($request->period) {
                case 'today':
                    $query->whereDate('created_at', today());
                    $totalQuery->whereDate('created_at', today());
                    break;
                case 'yesterday':
                    $query->whereDate('created_at', now()->subDay());
                    $totalQuery->whereDate('created_at', now()->subDay());
                    break;
                case 'week':
                    $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
                    $totalQuery->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
                    break;
                case 'month':
                    $query->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()]);
                    $totalQuery->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()]);
                    break;
            }
        }

        // Filtre par méthode de paiement
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
            $totalQuery->where('payment_method', $request->payment_method);
        }

        // Filtre par client
        if ($request->filled('customer_id')) {
            if ($request->customer_id === 'anonymous') {
                $query->whereNull('customer_id');
                $totalQuery->whereNull('customer_id');
            } else {
                $query->where('customer_id', $request->customer_id);
                $totalQuery->where('customer_id', $request->customer_id);
            }
        }

        // Filtre par montant minimum
        if ($request->filled('min_amount')) {
            $query->where('total_amount', '>=', $request->min_amount);
            $totalQuery->where('total_amount', '>=', $request->min_amount);
        }

        // Calculer le total filtré AVANT la pagination
        $filteredTotal = $totalQuery->sum('total_amount');
        $filteredCount = $totalQuery->count();

        // Appliquer la pagination
        $sales = $query->paginate(20)->withQueryString();

        // Calcul des statistiques (filtrées par magasin si nécessaire)
        $statsQuery = Sale::query();
        
        if (!auth()->user()->can('voir-tous-magasins')) {
            $statsQuery->whereHas('user', function($q) {
                $q->where('store_id', auth()->user()->store_id);
            });
        }
        
        $todaySales = (clone $statsQuery)->whereDate('created_at', today())->sum('total_amount');
        $todayTransactions = (clone $statsQuery)->whereDate('created_at', today())->count();
        $monthlySales = (clone $statsQuery)->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])->sum('total_amount');
        $averageBasket = $todayTransactions > 0 ? $todaySales / $todayTransactions : 0;

        // Récupérer tous les clients pour le filtre
        $customers = Customer::orderBy('name')->get();

        return view('sales.index', compact(
            'sales', 
            'customers', 
            'todaySales', 
            'todayTransactions', 
            'monthlySales', 
            'averageBasket',
            'filteredTotal',
            'filteredCount'
        ));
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
            
            // Récupérer le taux de TVA du magasin de l'utilisateur ou par défaut
            $store = Auth::user()->store;
            $taxRate = $store ? $store->tax_rate : config('app.tax_rate', 19.25);
            
            // Calculer les montants
            $subtotal = $validatedData['subtotal'] ?? $validatedData['subtotal_amount'] ?? 0;
            $discountAmount = $validatedData['discount_amount'] ?? 0;
            $discountPercent = $validatedData['discount_percent'] ?? 0;
            
            // Appliquer la remise au sous-total
            $subtotalAfterDiscount = $subtotal - $discountAmount;
            
            // Calculer la TVA
            $taxAmount = $validatedData['tax_amount'] ?? round($subtotalAfterDiscount * ($taxRate / 100), 2);
            
            // Calculer le total
            $totalAmount = $validatedData['total_amount'] ?? ($subtotalAfterDiscount + $taxAmount);
            
            // Créer la vente
            $sale = Sale::create([
                'customer_id' => $validatedData['customer_id'] ?? null,
                'user_id' => Auth::id(),
                'sale_date' => now(),
                'status' => SaleStatus::Completed,
                'payment_method' => $validatedData['payment_method'] ?? 'cash',
                'payment_status' => 'paid',
                'subtotal' => $subtotal,                    // ← Nom correct
                'discount_amount' => $discountAmount,       // ← AJOUT
                'discount_percent' => $discountPercent,     // ← AJOUT
                'tax_amount' => $taxAmount,                 // ← AJOUT
                'total_amount' => $totalAmount,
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
     * Search sales for returns creation
     */
    public function searchSales(Request $request)
    {
        try {
            $request->validate([
                'search_term' => 'nullable|string|max:255',
                'sale_date' => 'nullable|date',
                'sale_id' => 'nullable|integer'
            ]);

            $query = Sale::with(['customer', 'saleItems.product'])
                ->where('status', 'completed') // Only completed sales can have returns
                ->latest();

            // Search by sale ID
            if ($request->filled('sale_id')) {
                $query->where('id', $request->sale_id);
            }

            // Search by date
            if ($request->filled('sale_date')) {
                $query->whereDate('created_at', $request->sale_date);
            }

            // Search by customer name, product name, or SKU
            if ($request->filled('search_term')) {
                $searchTerm = $request->search_term;
                
                $query->where(function($q) use ($searchTerm) {
                    // Search in customer name
                    $q->whereHas('customer', function($customerQuery) use ($searchTerm) {
                        $customerQuery->where('name', 'like', "%{$searchTerm}%")
                                    ->orWhere('email', 'like', "%{$searchTerm}%");
                    })
                    // Search in product names and SKUs
                    ->orWhereHas('saleItems.product', function($productQuery) use ($searchTerm) {
                        $productQuery->where('name', 'like', "%{$searchTerm}%")
                                    ->orWhere('sku', 'like', "%{$searchTerm}%");
                    })
                    // Search in sale reference
                    ->orWhere('reference', 'like', "%{$searchTerm}%");
                });
            }

            $sales = $query->limit(20)->get()->map(function($sale) {
                return [
                    'id' => $sale->id,
                    'reference' => $sale->reference,
                    'total_amount' => $sale->total_amount,
                    'created_at' => $sale->created_at,
                    'customer_name' => $sale->customer->name ?? 'Client anonyme',
                    'items_count' => $sale->saleItems->count(),
                ];
            });

            return response()->json([
                'success' => true,
                'sales' => $sales,
                'message' => 'Sales found successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error searching sales: ' . $e->getMessage()
            ], 500);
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
     * Display the specified sale.
     */
    public function show(Sale $sale)
    {
        // Load necessary relationships for the sale
        $sale->load([
            'customer',
            'user', // The seller
            'quote',
            'items.product',
            'returns.product',
            'returns.processedBy'
        ]);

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
        $this->authorize('view', $sale);

        try {
            // Charger les relations nécessaires, y compris le magasin de l'utilisateur
            $sale->load('customer', 'items.product', 'user.store');
            
            $pdf = PDF::loadView('sales.receipt', compact('sale'));
            $fileName = 'recu_vente_' . $sale->id . '_' . date('Y-m-d') . '.pdf';
            
            return $pdf->stream($fileName);
        } catch (\Exception $e) {
            Log::error('Erreur génération PDF: ' . $e->getMessage(), [
                'sale_id' => $sale->id,
            ]);
            return back()->with('error', 'Erreur lors de la génération du PDF: ' . $e->getMessage());
        }
    }

     /**
     * Print receipt for a sale (HTML version for direct printing)
     * @param Sale $sale
     * @return \Illuminate\View\View
     */
    public function printReceipt(Sale $sale)
    {
        $this->authorize('view', $sale);
        
        // Charger le magasin de l'utilisateur
        $sale->load(['customer', 'items.product', 'user.store']);
        
        return view('sales.print-receipt', compact('sale'));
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