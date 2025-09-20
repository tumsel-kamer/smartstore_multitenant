<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Sale;
use App\Models\SaleReturn;
use App\Models\Order;
use App\Models\OrderReturn;
use App\Models\Expense;
use App\Models\BankDeposit;
use App\Models\Product;
use App\Models\Customer;
use Carbon\Carbon;

class ReportsController extends Controller
{
    /**
     * Display the main reports dashboard
     */
    public function index(Request $request)
    {
        // Get date range from request or default to the last 30 days
        $startDate = $request->get('start_date') ? Carbon::parse($request->get('start_date')) : Carbon::now()->subDays(29)->startOfDay();
        $endDate = $request->get('end_date') ? Carbon::parse($request->get('end_date')) : Carbon::now()->endOfDay();

        // Quick Stats for Dashboard Cards
        $stats = [
            'sales' => $this->getSalesStats($startDate, $endDate),
            'returns' => $this->getReturnsStats($startDate, $endDate),
            'expenses' => $this->getExpensesStats($startDate, $endDate),
            'banking' => $this->getBankingStats($startDate, $endDate),
        ];

        // Recent activity summary
        $recentActivity = [
            'latest_sales' => Sale::with('customer')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get(),
            'recent_returns' => SaleReturn::with(['sale.customer'])
                ->whereBetween('created_at', [$startDate, $endDate])
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get(),
            'top_expenses' => Expense::with('category')
                ->whereBetween('expense_date', [$startDate, $endDate])
                ->orderBy('amount', 'desc')
                ->limit(5)
                ->get(),
        ];

        // Available reports categorized
        $availableReports = [
            'sales' => [
                [
                    'title' => 'Ventes Quotidiennes',
                    'description' => 'Rapport détaillé des ventes par jour',
                    'route' => 'reports.sales.daily',
                    'icon' => 'fa-calendar-day',
                    'color' => 'primary',
                    'permission' => null
                ],
                [
                    'title' => 'Ventes Mensuelles',
                    'description' => 'Analyse des ventes par mois',
                    'route' => 'reports.sales.monthly',
                    'icon' => 'fa-calendar',
                    'color' => 'primary',
                    'permission' => null
                ],
                [
                    'title' => 'Retours de Ventes',
                    'description' => 'Analyse détaillée des retours de ventes avec motifs et tendances',
                    'route' => 'sales.returns.reports',
                    'icon' => 'fa-undo',
                    'color' => 'primary',
                    'permission' => null
                ],
                [
                    'title' => 'Retours de Commandes',
                    'description' => 'Suivi complet des retours de commandes clients',
                    'route' => 'order-returns.reports',
                    'icon' => 'fa-dolly',
                    'color' => 'info',
                    'permission' => null
                ]
            ],
            'products' => [
                [
                    'title' => 'Produits les Plus Vendus',
                    'description' => 'Top des produits par quantité vendue',
                    'route' => 'reports.products.bestsellers',
                    'icon' => 'fa-trophy',
                    'color' => 'success',
                    'permission' => null
                ]
            ],
            'customers' => [
                [
                    'title' => 'Meilleurs Clients',
                    'description' => 'Classement des clients par chiffre d\'affaires',
                    'route' => 'reports.customers.top',
                    'icon' => 'fa-star',
                    'color' => 'warning',
                    'permission' => null
                ]
            ],
            'financial' => [
                [
                    'title' => 'Flux de Trésorerie',
                    'description' => 'Analyse des entrées et sorties de fonds',
                    'route' => 'banking.reports.cashflow',
                    'icon' => 'fa-money-bill-wave',
                    'color' => 'success',
                    'permission' => 'voir-rapports-financiers'
                ],
                [
                    'title' => 'Rapport des Versements',
                    'description' => 'Historique et analyse des versements bancaires',
                    'route' => 'banking.reports.deposits',
                    'icon' => 'fa-file-invoice-dollar',
                    'color' => 'success',
                    'permission' => 'voir-rapports-financiers'
                ]
            ],
            'expenses' => [
                [
                    'title' => 'Rapport Mensuel',
                    'description' => 'Évolution mensuelle des dépenses',
                    'route' => 'expenses.reports.monthly',
                    'icon' => 'fa-calendar',
                    'color' => 'warning',
                    'permission' => null
                ],
                [
                    'title' => 'Analyse par Catégorie',
                    'description' => 'Répartition des dépenses par catégorie',
                    'route' => 'expenses.reports.category',
                    'icon' => 'fa-pie-chart',
                    'color' => 'warning',
                    'permission' => null
                ],
                [
                    'title' => 'Analyse Annuelle',
                    'description' => 'Tendances et comparaisons annuelles',
                    'route' => 'expenses.reports.yearly',
                    'icon' => 'fa-chart-line',
                    'color' => 'warning',
                    'permission' => null
                ]
            ]
        ];

        return view('reports.index', compact(
            'stats',
            'recentActivity',
            'availableReports',
            'startDate',
            'endDate'
        ));
    }

    /**
     * Daily sales report
     */
    public function dailySales(Request $request)
    {
        $date = $request->get('date', now()->format('Y-m-d'));
        
        $dailySales = Sale::whereDate('created_at', $date)
            ->with(['items.product', 'customer'])
            ->get();
            
        $summary = [
            'total_sales' => $dailySales->sum('total_amount'),
            'total_transactions' => $dailySales->count(),
            'average_sale' => $dailySales->count() > 0 ? $dailySales->sum('total_amount') / $dailySales->count() : 0,
        ];
        
        return view('reports.sales.daily', compact('dailySales', 'summary', 'date'));
    }

    /**
     * Monthly sales report
     */
    public function monthlySales(Request $request)
    {
        $month = $request->get('month', now()->format('Y-m'));
        $startDate = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
        $endDate = Carbon::createFromFormat('Y-m', $month)->endOfMonth();
        
        $monthlySales = Sale::whereBetween('created_at', [$startDate, $endDate])
            ->with(['items.product', 'customer'])
            ->get();
            
        // Group by day for chart data
        $dailyBreakdown = Sale::whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('DATE(created_at) as date, SUM(total_amount) as total, COUNT(*) as transactions')
            ->groupBy('date')
            ->orderBy('date')
            ->get();
            
        $summary = [
            'total_sales' => $monthlySales->sum('total_amount'),
            'total_transactions' => $monthlySales->count(),
            'average_daily' => $dailyBreakdown->avg('total'),
            'best_day' => $dailyBreakdown->sortByDesc('total')->first(),
        ];
        
        return view('reports.sales.monthly', compact('monthlySales', 'dailyBreakdown', 'summary', 'month'));
    }

    /**
     * Best-selling products report
     */
    public function bestsellingProducts(Request $request)
    {
        $period = $request->get('period', '30'); // days
        $startDate = now()->subDays($period);
        
        $bestsellingProducts = DB::table('sale_items')
            ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->where('sales.created_at', '>=', $startDate)
            ->select(
                'products.id',
                'products.name',
                'products.sku',
                'products.price',
                DB::raw('SUM(sale_items.quantity) as total_sold'),
                DB::raw('SUM(sale_items.quantity * sale_items.unit_price) as total_revenue')
            )
            ->groupBy('products.id', 'products.name', 'products.sku', 'products.price')
            ->orderByDesc('total_sold')
            ->limit(50)
            ->get();
            
        return view('reports.products.bestsellers', compact('bestsellingProducts', 'period'));
    }

    /**
     * Top customers report
     */
    public function topCustomers(Request $request)
    {
        $period = $request->get('period', '30'); // days
        $startDate = now()->subDays($period);
        
        $topCustomers = DB::table('sales')
            ->join('customers', 'sales.customer_id', '=', 'customers.id')
            ->where('sales.created_at', '>=', $startDate)
            ->select(
                'customers.id',
                'customers.name',
                'customers.email',
                'customers.phone',
                DB::raw('COUNT(sales.id) as total_orders'),
                DB::raw('SUM(sales.total_amount) as total_spent'),
                DB::raw('AVG(sales.total_amount) as average_order'),
                DB::raw('MAX(sales.created_at) as last_purchase')
            )
            ->groupBy('customers.id', 'customers.name', 'customers.email', 'customers.phone')
            ->orderByDesc('total_spent')
            ->limit(50)
            ->get();
            
        return view('reports.customers.top', compact('topCustomers', 'period'));
    }
/**
 * Get sales statistics for the given date range
 */
private function getSalesStats($startDate, $endDate)
{
    $sales = Sale::whereBetween('created_at', [$startDate, $endDate]);
    
    return [
        'total_amount' => $sales->sum('total_amount'),
        'total_transactions' => $sales->count(),
        'average_sale' => $sales->count() > 0 ? $sales->sum('total_amount') / $sales->count() : 0,
        'today_amount' => Sale::whereDate('created_at', today())->sum('total_amount'),
        'today_transactions' => Sale::whereDate('created_at', today())->count(),
    ];
}

/**
 * Get returns statistics for the given date range
 */
private function getReturnsStats($startDate, $endDate)
{
    $saleReturns = SaleReturn::whereBetween('created_at', [$startDate, $endDate]);
    
    // Check if OrderReturn model exists, if not, comment out or remove these lines
    try {
        $orderReturns = OrderReturn::whereBetween('created_at', [$startDate, $endDate]);
        $orderReturnsAmount = $orderReturns->sum('refund_amount'); // Use refund_amount column
        $orderReturnsCount = $orderReturns->count();
    } catch (\Exception $e) {
        $orderReturnsAmount = 0;
        $orderReturnsCount = 0;
    }
    
    return [
        'sale_returns_amount' => $saleReturns->sum('refund_amount'), // Use refund_amount column
        'sale_returns_count' => $saleReturns->count(),
        'order_returns_count' => $orderReturnsCount,
        'total_returns_amount' => $saleReturns->sum('refund_amount') + $orderReturnsAmount,
    ];
}

/**
 * Get expenses statistics for the given date range
 */
private function getExpensesStats($startDate, $endDate)
{
    $expenses = Expense::whereBetween('expense_date', [$startDate, $endDate]);
    
    return [
        'total_amount' => $expenses->sum('amount'),
        'total_transactions' => $expenses->count(),
        'average_expense' => $expenses->count() > 0 ? $expenses->sum('amount') / $expenses->count() : 0,
        'today_amount' => Expense::whereDate('expense_date', today())->sum('amount'),
        'by_category' => Expense::with('category')
            ->whereBetween('expense_date', [$startDate, $endDate])
            ->selectRaw('expense_category_id, SUM(amount) as total')
            ->groupBy('expense_category_id')
            ->get(),
    ];
}

/**
 * Get banking statistics for the given date range
 */
private function getBankingStats($startDate, $endDate)
{
    $deposits = BankDeposit::whereBetween('deposit_date', [$startDate, $endDate]);
    
    return [
        'total_deposits' => $deposits->sum('amount'),
        'total_deposit_transactions' => $deposits->count(),
        'average_deposit' => $deposits->count() > 0 ? $deposits->sum('amount') / $deposits->count() : 0,
        'pending_deposits' => BankDeposit::where('status', 'pending')->sum('amount'),
        'confirmed_deposits' => BankDeposit::where('status', 'confirmed')
            ->whereBetween('deposit_date', [$startDate, $endDate])
            ->sum('amount'),
    ];
}

    /**
     * Export reports to PDF
     */
    public function exportPdf(Request $request)
    {
        $startDate = $request->get('start_date') ? Carbon::parse($request->get('start_date')) : Carbon::now()->startOfMonth();
        $endDate = $request->get('end_date') ? Carbon::parse($request->get('end_date')) : Carbon::now()->endOfMonth();

        $data = [
            'startDate' => $startDate,
            'endDate' => $endDate,
            'stats' => [
                'sales' => $this->getSalesStats($startDate, $endDate),
                'returns' => $this->getReturnsStats($startDate, $endDate),
                'expenses' => $this->getExpensesStats($startDate, $endDate),
                'banking' => $this->getBankingStats($startDate, $endDate),
            ]
        ];

        $pdf = app('dompdf.wrapper');
        $pdf->loadView('reports.consolidated-pdf', $data);

        return $pdf->download('rapport-consolide-' . $startDate->format('Y-m-d') . '-au-' . $endDate->format('Y-m-d') . '.pdf');
    }

    /**
     * Export reports to Excel
     */
    public function exportExcel(Request $request)
    {
        // Implementation for Excel export
        // You can use libraries like Laravel Excel (Maatwebsite)
        return response()->json(['message' => 'Excel export functionality to be implemented']);
    }
}