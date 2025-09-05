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
        return view('sales.create', $this->getFormData());
    }

    /**
     * Store a newly created sale in storage.
     * @param StoreSaleRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(StoreSaleRequest $request)
    {
        try {
            $this->saleService->createSale($request->validated());

            return redirect()->route('sales.index')
                ->with('success', 'Vente enregistrée avec succès');

        } catch (Throwable $e) {
            Log::error('Erreur création vente: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'request' => $request->all()
            ]);
            
            return back()
                ->withInput()
                ->with('error', 'Erreur lors de la création de la vente: ' . $e->getMessage());
        }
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
     
    public function searchProducts(Request $request)
    {
        try {
            $request->validate([
                'q' => 'required|string|min:1|max:255'
            ]);

            $query = trim($request->get('q', ''));

            Log::info('Recherche de produits API', [
                'query' => $query,
                'user_id' => Auth::id()
            ]);

            $products = Product::where('name', 'LIKE', "%{$query}%")
                ->orWhere('code', 'LIKE', "%{$query}%")
                ->orWhere('barcode', 'LIKE', "%{$query}%")
                ->where('quantity', '>', 0)
                ->limit(20)
                ->get(['id', 'name', 'code', 'barcode', 'selling_price', 'unit_price', 'quantity']);

            Log::info('Produits trouvés', ['count' => $products->count()]);
            
            return response()->json($products->map(function ($product) {
                $price = $product->selling_price ?? $product->unit_price;
                $stock = $product->quantity;
                
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'code' => $product->code,
                    'barcode' => $product->barcode,
                    'selling_price' => (float) $price,
                    'unit_price' => (float) $price,
                    'stock_quantity' => (int) $stock,
                    'formatted_price' => number_format($price, 0, '.', ' ') . ' FCFA',
                    'is_available' => $stock > 0
                ];
            }));
        } catch (\Exception $e) {
            Log::error('Erreur recherche produits: ' . $e->getMessage());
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
     * Gathers common data needed for the sale creation and editing forms.
     *
     * @return array
     */
    private function getFormData(): array
    {
        // Cache customers for 10 minutes (600 seconds) to reduce database queries
        $customers = Cache::remember('sales.form.customers', 600, function () {
            return Customer::orderBy('name')->get(['id', 'name']);
        });

        // Cache products for 10 minutes
        $products = Cache::remember('sales.form.products', 600, function () {
            // Fetch products with a consistent structure for the frontend
            return Product::select(
                'id', 'name', 'code', 'barcode', 'selling_price', 'unit_price', 'quantity'
            )->orderBy('name')->get()->map(function ($product) {
                return (object) [
                    'id' => $product->id,
                    'name' => $product->name,
                    'code' => $product->code,
                    'barcode' => $product->barcode,
                    'selling_price' => $product->selling_price ?? $product->unit_price,
                    'unit_price' => $product->unit_price ?? $product->selling_price,
                    'stock_quantity' => $product->quantity,
                ];
            });
        });

        return [
            'customers' => $customers,
            'products' => $products,
            'statuses' => SaleStatus::cases(),
        ];
    }
}