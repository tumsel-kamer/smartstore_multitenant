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
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        // Get date range from request or default to the last 30 days
        $startDate = $request->get('start_date') ? Carbon::parse($request->get('start_date')) : Carbon::now()->subDays(29)->startOfDay();
        $endDate = $request->get('end_date') ? Carbon::parse($request->get('end_date')) : Carbon::now()->endOfDay();

        // Quick Stats for Dashboard Cards - Consolidated for performance
        $salesStats = Sale::whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('SUM(total_amount) as total_amount, COUNT(*) as total_transactions')
            ->first();

        $returnsStats = SaleReturn::whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('SUM(refund_amount) as sale_returns_amount, COUNT(*) as sale_returns_count')
            ->first();

        $expensesStats = Expense::whereBetween('expense_date', [$startDate, $endDate])
            ->selectRaw('SUM(amount) as total_amount, COUNT(*) as total_transactions')
            ->first();

        $stats = [
            'sales' => [
                'total_amount' => $salesStats->total_amount ?? 0,
                'total_transactions' => $salesStats->total_transactions ?? 0,
                'average_sale' => ($salesStats->total_transactions > 0) ? ($salesStats->total_amount / $salesStats->total_transactions) : 0,
                'today_amount' => Sale::whereDate('created_at', today())->sum('total_amount'),
                'today_transactions' => Sale::whereDate('created_at', today())->count(),
            ],
            'returns' => [
                'order_returns_count' => OrderReturn::whereBetween('created_at', [$startDate, $endDate])->count(),
                'total_returns_amount' => ($returnsStats->sale_returns_amount ?? 0) + OrderReturn::whereBetween('created_at', [$startDate, $endDate])->sum('refund_amount'),
                'sale_returns_amount' => $returnsStats->sale_returns_amount ?? 0,
                'sale_returns_count' => $returnsStats->sale_returns_count ?? 0,
            ],
            'expenses' => [
                'total_amount' => $expensesStats->total_amount ?? 0,
                'total_transactions' => $expensesStats->total_transactions ?? 0,
                'average_expense' => ($expensesStats->total_transactions > 0) ? ($expensesStats->total_amount / $expensesStats->total_transactions) : 0,
                'today_amount' => Expense::whereDate('expense_date', today())->sum('amount'),
            ],
            'banking' => [
                'total_deposits' => BankDeposit::whereBetween('deposit_date', [$startDate, $endDate])->sum('amount'),
                'total_deposit_transactions' => BankDeposit::whereBetween('deposit_date', [$startDate, $endDate])->count(),
                'confirmed_deposits' => BankDeposit::where('status', 'completed')->whereBetween('deposit_date', [$startDate, $endDate])->sum('amount'),
                'pending_deposits' => BankDeposit::where('status', 'pending')->whereBetween('deposit_date', [$startDate, $endDate])->sum('amount'),
            ]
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
            'top_expenses' => Expense::with('expenseCategory')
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
                    'route' => 'reports.sales.monthly_report',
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
        $monthInput = $request->get('month', now()->format('Y-m'));
        
        try {
            $startDate = Carbon::createFromFormat('Y-m', $monthInput)->startOfMonth();
            $endDate = Carbon::createFromFormat('Y-m', $monthInput)->endOfMonth();
        } catch (\Exception $e) {
            // Fallback to current month if invalid format
            $startDate = now()->startOfMonth();
            $endDate = now()->endOfMonth();
            $monthInput = now()->format('Y-m');
        }

        // Get monthly sales data
        $monthlySales = Sale::whereBetween('created_at', [$startDate, $endDate])
            ->with(['items.product', 'customer'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Calculate monthly statistics
        $monthlyStats = [
            'total_sales' => $monthlySales->sum('total_amount'),
            'total_transactions' => $monthlySales->count(),
            'average_sale' => $monthlySales->count() > 0 ? $monthlySales->sum('total_amount') / $monthlySales->count() : 0,
        ];

        // Group sales by day for chart data (sorted by date)
        $dailyBreakdown = $monthlySales->groupBy(function($sale) {
            return Carbon::parse($sale->created_at)->format('Y-m-d');
        })->map(function($sales) {
            return [
                'total_amount' => $sales->sum('total_amount'),
                'count' => $sales->count()
            ];
        })->sortKeys();

        return view('reports.sales.monthly', compact(
            'monthlySales', 
            'monthlyStats', 
            'dailyBreakdown',
            'startDate',
            'endDate',
            'monthInput'
        ));
    }

    /**
     * Best-selling products report
     */
    public function bestsellingProducts(Request $request)
    {
        $period = $request->get('period', '30'); // days
        $startDate = now()->subDays($period)->startOfDay();
        
        $bestsellingProducts = DB::table('sale_items')
            ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->where('sales.created_at', '>=', $startDate)
            ->select(
                'products.id',
                'products.name',
                'products.code',
                'products.price',
                DB::raw('SUM(sale_items.quantity) as total_sold'),
                DB::raw('SUM(sale_items.quantity * sale_items.unit_price) as total_revenue'),
                DB::raw('AVG(sale_items.unit_price) as avg_unit_price'),
                DB::raw('COUNT(DISTINCT sales.id) as total_orders')
            )
            ->groupBy('products.id', 'products.name', 'products.code', 'products.price')
            ->orderByDesc('total_sold')
            ->limit(50)
            ->get();
            
        return view('reports.products.bestsellers', compact('bestsellingProducts', 'period'));
    }

    /**
     * Get top customers report
     */
    public function topCustomers(Request $request)
    {
        // Get filter parameters with defaults
        $period = $request->get('period', 30);
        $limit = $request->get('limit', 10);
        
        // Validate parameters
        $period = in_array($period, [7, 30, 90, 180, 365]) ? $period : 30;
        $limit = in_array($limit, [5, 10, 20, 50]) ? $limit : 10;
        
        // Calculate date range
        $startDate = now()->subDays($period);
        
        // First, let's get the basic customer data with sales statistics
        $query = DB::table('customers')
            ->leftJoin('customer_groups', 'customers.customer_group_id', '=', 'customer_groups.id')
            ->leftJoin('sales', function($join) use ($startDate) {
                $join->on('customers.id', '=', 'sales.customer_id')
                     ->where('sales.created_at', '>=', $startDate);
            })
            ->leftJoin('customer_interactions', function($join) use ($startDate) {
                $join->on('customers.id', '=', 'customer_interactions.customer_id')
                     ->where('customer_interactions.created_at', '>=', $startDate);
            })
            ->leftJoin('customer_documents', function($join) use ($startDate) {
                $join->on('customers.id', '=', 'customer_documents.customer_id')
                     ->where('customer_documents.created_at', '>=', $startDate);
            })
            ->select([
                'customers.id',
                'customers.customer_code',
                'customers.type',
                'customers.name',
                'customers.first_name',
                'customers.last_name',
                'customers.company_name',
                'customers.email',
                'customers.phone',
                'customers.mobile',
                'customers.status',
                'customers.created_at',
                'customers.updated_at',
                'customer_groups.name as group_name',
                DB::raw('COUNT(DISTINCT sales.id) as sales_count'),
                DB::raw('COALESCE(SUM(sales.total_amount), 0) as total_revenue'),
                DB::raw('CASE WHEN COUNT(DISTINCT sales.id) > 0 THEN AVG(sales.total_amount) ELSE 0 END as avg_sale_amount'),
                DB::raw('COUNT(DISTINCT customer_interactions.id) as interactions_count'),
                DB::raw('COUNT(DISTINCT customer_documents.id) as documents_count'),
                DB::raw('MAX(sales.created_at) as last_sale_date')
            ])
            ->groupBy([
                'customers.id',
                'customers.customer_code',
                'customers.type',
                'customers.name',
                'customers.first_name',
                'customers.last_name',
                'customers.company_name',
                'customers.email',
                'customers.phone',
                'customers.mobile',
                'customers.status',
                'customers.created_at',
                'customers.updated_at',
                'customer_groups.name'
            ])
            ->having('sales_count', '>', 0)
            ->orderBy('total_revenue', 'desc')
            ->limit($limit);

        $results = $query->get();

        // Transform the results into the format expected by the view
        $topCustomers = $results->map(function ($customer) {
            // Calculate display name
            if ($customer->type === 'company') {
                $displayName = $customer->company_name ?: $customer->name;
            } else {
                if ($customer->first_name && $customer->last_name) {
                    $displayName = $customer->first_name . ' ' . $customer->last_name;
                } else {
                    $displayName = $customer->name;
                }
            }
            
            return (object) [
                'id' => $customer->id,
                'customer_code' => $customer->customer_code,
                'display_name' => $displayName,
                'name' => $customer->name, // Add this property explicitly
                'first_name' => $customer->first_name,
                'last_name' => $customer->last_name,
                'company_name' => $customer->company_name,
                'email' => $customer->email,
                'phone' => $customer->phone ?: $customer->mobile,
                'type' => $customer->type,
                'status' => $customer->status,
                'group_name' => $customer->group_name ?: 'Aucun groupe',
                'sales_count' => (int) $customer->sales_count,
                'total_revenue' => (float) $customer->total_revenue,
                'avg_sale_amount' => (float) $customer->avg_sale_amount,
                'interactions_count' => (int) $customer->interactions_count,
                'documents_count' => (int) $customer->documents_count,
                'last_sale_date' => $customer->last_sale_date ? Carbon::parse($customer->last_sale_date) : null,
            ];
        });

        // Find the most active customer (with proper error handling)
        $mostActiveCustomer = null;
        if ($topCustomers->isNotEmpty()) {
            $mostActiveCustomer = $topCustomers->sortByDesc('interactions_count')->first();
            // Ensure it has interactions before setting it
            if ($mostActiveCustomer && $mostActiveCustomer->interactions_count == 0) {
                $mostActiveCustomer = null;
            }
        }

        // Calculate statistics
        $stats = [
            'total_customers' => DB::table('customers')->count(),
            'active_customers' => DB::table('customers')->where('status', 'active')->count(),
            'period_days' => $period,
            'total_revenue_period' => $topCustomers->sum('total_revenue'),
            'customers_with_sales' => $topCustomers->count(),
            'average_revenue_per_customer' => $topCustomers->count() > 0 
                ? $topCustomers->sum('total_revenue') / $topCustomers->count() 
                : 0,
            'most_active_customer' => $mostActiveCustomer
        ];

        if ($request->expectsJson()) {
            return response()->json([
                'customers' => $topCustomers,
                'stats' => $stats,
                'period' => $period,
                'limit' => $limit
            ]);
        }

        return view('reports.customers.top', compact('topCustomers', 'stats', 'period', 'limit'));
    }

    /**
     * Helper method to get customer display name
     */
    private function getCustomerDisplayName($customer)
    {
        if ($customer->type === 'company') {
            return $customer->company_name ?: $customer->name;
        }
        
        if ($customer->first_name && $customer->last_name) {
            return $customer->first_name . ' ' . $customer->last_name;
        }
        
        return $customer->name;
    }

    /**
     * Get sales statistics for the given date range
     */

    public function getSalesStats($startDate, $endDate)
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
                ->selectRaw('expense_category_id, SUM(amount) as total') // Corrected from category() to expenseCategory() if that's the relation
                ->groupBy('expense_category_id')
                ->get()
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
            'confirmed_deposits' => BankDeposit::where('status', 'completed')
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