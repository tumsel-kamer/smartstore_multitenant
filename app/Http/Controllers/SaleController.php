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
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Throwable;

class SaleController extends Controller
{
    protected SaleService $saleService;

    public function __construct(SaleService $saleService)
    {
        $this->saleService = $saleService;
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
        $formData['stats'] = $this->getPOSStats();
        
        return view('sales.create', $formData);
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
            
            Log::info('Création de vente POS', [
                'user_id' => Auth::id(),
                'sale_date_received' => $validatedData['sale_date'] ?? 'non fournie',
                'data_keys' => array_keys($validatedData)
            ]);

            // Gérer la date de vente
            $saleDate = $validatedData['sale_date'] ?? now()->format('Y-m-d');
            // Vérifier que la date n'est pas dans le futur
            if (Carbon::parse($saleDate)->isAfter(now()->endOfDay())) {
                throw new \Exception("La date de vente ne peut pas être dans le futur.");
            }

            // Créer la vente avec tous les champs du modèle
            $sale = Sale::create([
                'customer_id' => $validatedData['customer_id'] ?? null,
                'user_id' => Auth::id(),
                'sale_date' => Carbon::parse($saleDate),
                'status' => SaleStatus::Completed,
                'subtotal' => $validatedData['subtotal_amount'] ?? 0,
                'discount_amount' => $validatedData['discount_amount'] ?? 0,
                'tax_amount' => $validatedData['tax_amount'] ?? 0,
                'total_amount' => $validatedData['total_amount'] ?? 0,
                'notes' => $validatedData['notes'] ?? null,
            ]);

            Log::info('Vente créée avec ID: ' . $sale->id);

            // Ajouter les articles
            if (isset($validatedData['items']) && is_array($validatedData['items'])) {
                foreach ($validatedData['items'] as $itemData) {
                    $product = Product::findOrFail($itemData['product_id']);
                    
                    // Vérifier le stock
                    if ($product->quantity < $itemData['quantity']) {
                        throw new \Exception("Stock insuffisant pour {$product->name}. Stock disponible: {$product->quantity}, demandé: {$itemData['quantity']}");
                    }
                    
                    // Créer l'article de vente
                    $saleItem = SaleItem::create([
                        'sale_id' => $sale->id,
                        'product_id' => $itemData['product_id'],
                        'quantity' => $itemData['quantity'],
                        'unit_price' => $itemData['unit_price'],
                        'total_price' => $itemData['total_price'] ?? ($itemData['unit_price'] * $itemData['quantity']),
                    ]);
                    
                    Log::info('Article de vente créé', [
                        'sale_item_id' => $saleItem->id,
                        'product_id' => $itemData['product_id'],
                        'quantity' => $itemData['quantity']
                    ]);
                    
                    // Mettre à jour le stock
                    $product->decrement('quantity', $itemData['quantity']);
                    
                    Log::info('Stock mis à jour', [
                        'product_id' => $product->id,
                        'old_quantity' => $product->quantity + $itemData['quantity'],
                        'new_quantity' => $product->quantity
                    ]);
                }
            }

            DB::commit();

            Log::info('Vente finalisée avec succès', ['sale_id' => $sale->id]);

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
                'request' => $request->all(),
                'user_id' => Auth::id()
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
        $sale->load('customer', 'user', 'items.product');
        return view('sales.show', compact('sale'));
    }
     
    public function edit(Sale $sale)
    {
        $sale->load('items.product');

        $formData = $this->getFormData();
        $formData['sale'] = $sale;

        return view('sales.edit', $formData);
    }

    /**
     * Update the specified sale in storage.
     * @param UpdateSaleRequest $request
     * @param Sale $sale
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(UpdateSaleRequest $request, Sale $sale)
    {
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
        try {
            $sale->load('customer', 'user', 'items.product');
            
            // Check if PDF generation is requested
            if (request('format') === 'pdf') {
                $pdf = PDF::loadView('sales.receipt', compact('sale'));
                $fileName = 'recu_vente_' . $sale->id . '_' . date('Y-m-d') . '.pdf';
                return $pdf->stream($fileName);
            }
            
            // Default: return HTML view (can be printed from browser)
            return view('sales.receipt', compact('sale'));
            
        } catch (\Exception $e) {
            Log::error('Erreur génération reçu: ' . $e->getMessage(), [
                'sale_id' => $sale->id,
                'trace' => $e->getTraceAsString()
            ]);
            return back()->with('error', 'Erreur lors de la génération du reçu: ' . $e->getMessage());
        }
    }
     
    /**
     * Generate a quote from draft data sent via POST request.
     * @param Request $request
     * @return \Illuminate\View\View|\Illuminate\Http\Response
     */
    public function generateQuote(Request $request)
    {
        try {
            $validated = $request->validate([
                'id' => 'required',
                'items' => 'required|array|min:1',
                'items.*.id' => 'required|integer',
                'items.*.name' => 'required|string',
                'items.*.code' => 'nullable|string',
                'items.*.quantity' => 'required|integer|min:1',
                'items.*.price' => 'required|numeric|min:0',
                'customer_id' => 'nullable|integer|exists:customers,id',
                'subtotal' => 'required|numeric',
                'timestamp' => 'required|string',
            ]);

            $customer = null;
            if (!empty($validated['customer_id'])) {
                $customer = Customer::find($validated['customer_id']);
            }

            // Create a temporary object that mimics a Sale model for the view
            $quote = (object) [
                'id' => 'DEVIS-' . date('Ymd-His', strtotime($validated['timestamp'])),
                'quote_date' => Carbon::parse($validated['timestamp']),
                'customer' => $customer,
                'user' => Auth::user(), // The user generating the quote
                'items' => collect($validated['items'])->map(function ($item) {
                    return (object) [
                        'product' => (object) [
                            'name' => $item['name'],
                            'code' => $item['code'] ?? 'N/A',
                        ],
                        'quantity' => $item['quantity'],
                        'unit_price' => $item['price'],
                        'total_price' => $item['price'] * $item['quantity'],
                    ];
                }),
                'subtotal_amount' => $validated['subtotal'],
                'tax_amount' => $validated['subtotal'] * (config('app.tax_rate', 19.25) / 100),
                'total_amount' => $validated['subtotal'] * (1 + (config('app.tax_rate', 19.25) / 100)),
                'notes' => 'Ce devis est valable 30 jours à compter de sa date d\'émission.',
            ];

            return view('sales.quote_template', ['quote' => $quote, 'draftData' => $validated]);

        } catch (\Exception $e) {
            Log::error('Erreur génération devis: ' . $e->getMessage(), ['request' => $request->all()]);
            return response('Erreur lors de la génération du devis: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Enhanced product search for POS with real-time stock
     */
    public function searchProducts(Request $request)
    {
        try {
            $validated = $request->validate([
                'q' => 'sometimes|string|min:1|max:255',
                'barcode' => 'sometimes|string|max:255',
                'product_id' => 'sometimes|integer|exists:products,id' // Nouveau: recherche par ID
            ]);

            $query = trim($validated['q'] ?? '');
            $barcode = trim($validated['barcode'] ?? '');
            $productId = $validated['product_id'] ?? null;

            Log::info('Recherche de produits POS', [
                'query' => $query,
                'barcode' => $barcode,
                'product_id' => $productId,
                'user_id' => Auth::id()
            ]);

            $productsQuery = Product::query();
            
            if ($productId) {
                // Recherche par ID spécifique (pour restaurer les brouillons)
                $productsQuery->where('id', $productId);
            } elseif ($barcode) {
                // Recherche exacte pour un scan de code-barres
                $productsQuery->where('barcode', $barcode)->orWhere('code', $barcode);
            } elseif ($query) {
                // Recherche plus large pour la saisie manuelle
                $productsQuery->where(function($q) use ($query) {
                    $q->where('name', 'LIKE', "%{$query}%")
                      ->orWhere('code', 'LIKE', "%{$query}%")
                      ->orWhere('barcode', 'LIKE', "%{$query}%")
                      ->orWhere('description', 'LIKE', "%{$query}%");
                });
            } else {
                // Aucun critère de recherche
                return response()->json([]);
            }

            $results = $productsQuery
                ->limit(20)
                ->get(['id', 'name', 'code', 'barcode', 'selling_price', 'unit_price', 'quantity', 'description'])
                ->map(function ($product) {
                    $price = $product->selling_price ?? $product->unit_price ?? 0;
                    $stock = $product->quantity ?? 0;
                    
                    return [
                        'id' => $product->id,
                        'name' => $product->name,
                        'code' => $product->code,
                        'barcode' => $product->barcode,
                        'selling_price' => (float) $price,
                        'unit_price' => (float) $price,
                        'price' => (float) $price, // Alias pour compatibilité
                        'stock_quantity' => (int) $stock,
                        'quantity' => (int) $stock, // Alias pour compatibilité  
                        'stock' => (int) $stock, // Alias pour compatibilité
                        'formatted_price' => number_format($price, 2, ',', ' ') . ' FCFA',
                        'is_available' => $stock > 0,
                        'low_stock' => $stock <= 5 // Alerte stock faible
                    ];
                });

            Log::info('Produits trouvés', ['count' => $results->count()]);
            
            return response()->json($results);

        } catch (\Exception $e) {
            Log::error('Erreur recherche produits POS: ' . $e->getMessage());
            return response()->json([], 500);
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
                DB::raw('SUM(sale_items.total_price) as total_revenue')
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
                $q->where('id', 'LIKE', "%{$search}%")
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

        // Cache products with POS-optimized structure
        $products = Cache::remember('sales.form.products.pos', 600, function () {
            return Product::select(
                'id', 'name', 'code', 'barcode', 'selling_price', 'unit_price', 'quantity'
            )
            ->where('quantity', '>', 0) // Seulement produits en stock
            ->orderBy('name')
            ->get()
            ->map(function ($product) {
                return (object) [
                    'id' => $product->id,
                    'name' => $product->name,
                    'code' => $product->code ?? '',
                    'barcode' => $product->barcode ?? '',
                    'selling_price' => (float) ($product->selling_price ?? $product->unit_price ?? 0),
                    'unit_price' => (float) ($product->unit_price ?? $product->selling_price ?? 0),
                    'stock_quantity' => (int) ($product->quantity ?? 0),
                    'quantity' => (int) ($product->quantity ?? 0), // Alias pour compatibilité
                    'is_available' => ($product->quantity ?? 0) > 0,
                    'low_stock' => ($product->quantity ?? 0) <= 5
                ];
            });
        });

        // Format products data for JavaScript
        $productsData = $products->map(function($product) {
            return [
                'id' => $product->id,
                'name' => $product->name,
                'code' => $product->code,
                'barcode' => $product->barcode,
                'selling_price' => $product->selling_price,
                'unit_price' => $product->unit_price,
                'stock_quantity' => $product->stock_quantity,
                'is_available' => $product->is_available,
                'low_stock' => $product->low_stock
            ];
        })->toArray();

        return [
            'customers' => $customers,
            'products' => $products,
            'productsData' => $productsData,
            'statuses' => SaleStatus::cases(),
            'payment_methods' => [
                'cash' => 'Espèces',
                'card' => 'Carte bancaire', 
                'check' => 'Chèque',
                'transfer' => 'Virement',
                'mobile_money' => 'Mobile Money',
                'crypto' => 'Crypto'
            ]
        ];
    }
}