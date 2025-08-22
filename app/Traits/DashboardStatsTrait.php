<?php

namespace App\Traits;

use App\Models\Sale;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Order;
use App\Models\SaleReturn;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

trait DashboardStatsTrait
{
    /**
     * Get revenue statistics for different periods
     */
    public function getRevenueStats(): array
    {
        return [
            'today' => $this->getTodayRevenue(),
            'yesterday' => $this->getYesterdayRevenue(),
            'this_week' => $this->getThisWeekRevenue(),
            'last_week' => $this->getLastWeekRevenue(),
            'this_month' => $this->getThisMonthRevenue(),
            'last_month' => $this->getLastMonthRevenue(),
            'this_year' => $this->getThisYearRevenue(),
            'last_year' => $this->getLastYearRevenue(),
        ];
    }

    /**
     * Get today's revenue
     */
    private function getTodayRevenue(): float
    {
        return Sale::whereDate('created_at', Carbon::today())->sum('total_amount') ?? 0;
    }

    /**
     * Get yesterday's revenue
     */
    private function getYesterdayRevenue(): float
    {
        return Sale::whereDate('created_at', Carbon::yesterday())->sum('total_amount') ?? 0;
    }

    /**
     * Get this week's revenue
     */
    private function getThisWeekRevenue(): float
    {
        return Sale::whereBetween('created_at', [
            Carbon::now()->startOfWeek(),
            Carbon::now()->endOfWeek()
        ])->sum('total_amount') ?? 0;
    }

    /**
     * Get last week's revenue
     */
    private function getLastWeekRevenue(): float
    {
        return Sale::whereBetween('created_at', [
            Carbon::now()->subWeek()->startOfWeek(),
            Carbon::now()->subWeek()->endOfWeek()
        ])->sum('total_amount') ?? 0;
    }

    /**
     * Get this month's revenue
     */
    private function getThisMonthRevenue(): float
    {
        return Sale::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->sum('total_amount') ?? 0;
    }

    /**
     * Get last month's revenue
     */
    private function getLastMonthRevenue(): float
    {
        $lastMonth = Carbon::now()->subMonth();
        return Sale::whereMonth('created_at', $lastMonth->month)
            ->whereYear('created_at', $lastMonth->year)
            ->sum('total_amount') ?? 0;
    }

    /**
     * Get this year's revenue
     */
    private function getThisYearRevenue(): float
    {
        return Sale::whereYear('created_at', Carbon::now()->year)
            ->sum('total_amount') ?? 0;
    }

    /**
     * Get last year's revenue
     */
    private function getLastYearRevenue(): float
    {
        return Sale::whereYear('created_at', Carbon::now()->subYear()->year)
            ->sum('total_amount') ?? 0;
    }

    /**
     * Get sales count statistics
     */
    public function getSalesCountStats(): array
    {
        return [
            'today' => Sale::whereDate('created_at', Carbon::today())->count(),
            'yesterday' => Sale::whereDate('created_at', Carbon::yesterday())->count(),
            'this_week' => Sale::whereBetween('created_at', [
                Carbon::now()->startOfWeek(),
                Carbon::now()->endOfWeek()
            ])->count(),
            'last_week' => Sale::whereBetween('created_at', [
                Carbon::now()->subWeek()->startOfWeek(),
                Carbon::now()->subWeek()->endOfWeek()
            ])->count(),
            'this_month' => Sale::whereMonth('created_at', Carbon::now()->month)
                ->whereYear('created_at', Carbon::now()->year)
                ->count(),
            'last_month' => Sale::whereMonth('created_at', Carbon::now()->subMonth()->month)
                ->whereYear('created_at', Carbon::now()->subMonth()->year)
                ->count(),
            'total' => Sale::count(),
        ];
    }

    /**
     * Get customer statistics
     */
    public function getCustomerStats(): array
    {
        return [
            'total' => Customer::count(),
            'active' => Customer::where('status', 'active')->count(),
            'inactive' => Customer::where('status', 'inactive')->count(),
            'new_today' => Customer::whereDate('created_at', Carbon::today())->count(),
            'new_yesterday' => Customer::whereDate('created_at', Carbon::yesterday())->count(),
            'new_this_week' => Customer::whereBetween('created_at', [
                Carbon::now()->startOfWeek(),
                Carbon::now()->endOfWeek()
            ])->count(),
            'new_this_month' => Customer::whereMonth('created_at', Carbon::now()->month)
                ->whereYear('created_at', Carbon::now()->year)
                ->count(),
            'companies' => Customer::where('type', 'company')->count(),
            'individuals' => Customer::where('type', 'individual')->count(),
            'with_balance' => Customer::where('current_balance', '>', 0)->count(),
            'with_credit_limit' => Customer::where('credit_limit', '>', 0)->count(),
        ];
    }

    /**
     * Get product statistics
     */
    public function getProductStats(): array
    {
        $lowStockThreshold = 10; // Vous pouvez le configurer
        
        return [
            'total' => Product::count(),
            'active' => Product::where('status', 'active')->count(),
            'inactive' => Product::where('status', 'inactive')->count(),
            'in_stock' => Product::where('quantity', '>', 0)->count(),
            'low_stock' => Product::where('quantity', '>', 0)
                ->where('quantity', '<=', $lowStockThreshold)->count(),
            'out_of_stock' => Product::where('quantity', '<=', 0)->count(),
            'categories' => Product::distinct('category_id')->count('category_id'),
        ];
    }

    /**
     * Get order statistics
     */
    public function getOrderStats(): array
    {
        return [
            'total' => Order::count(),
            'pending' => Order::where('status', 'pending')->count(),
            'processing' => Order::where('status', 'processing')->count(),
            'shipped' => Order::where('status', 'shipped')->count(),
            'delivered' => Order::where('status', 'delivered')->count(),
            'cancelled' => Order::where('status', 'cancelled')->count(),
            'today' => Order::whereDate('created_at', Carbon::today())->count(),
            'this_week' => Order::whereBetween('created_at', [
                Carbon::now()->startOfWeek(),
                Carbon::now()->endOfWeek()
            ])->count(),
            'this_month' => Order::whereMonth('created_at', Carbon::now()->month)
                ->whereYear('created_at', Carbon::now()->year)
                ->count(),
            'overdue' => Order::whereNotIn('status', ['delivered', 'cancelled'])
                ->where('created_at', '<', Carbon::now()->subDays(7))
                ->count(),
            'payment_pending' => Order::where('payment_status', 'pending')->count(),
            'payment_paid' => Order::where('payment_status', 'paid')->count(),
        ];
    }

    /**
     * Get top selling products with quantities
     */
    public function getTopSellingProducts(int $limit = 10, string $period = null)
    {
        $query = Product::select('products.*')
            ->selectRaw('COALESCE(SUM(sale_items.quantity), 0) as total_sold')
            ->selectRaw('COALESCE(SUM(sale_items.total_price), 0) as total_revenue')
            ->leftJoin('sale_items', 'products.id', '=', 'sale_items.product_id');

        // Filtrer par période si spécifiée
        if ($period) {
            $query->leftJoin('sales', 'sale_items.sale_id', '=', 'sales.id');
            
            switch ($period) {
                case 'today':
                    $query->whereDate('sales.created_at', Carbon::today());
                    break;
                case 'week':
                    $query->whereBetween('sales.created_at', [
                        Carbon::now()->startOfWeek(),
                        Carbon::now()->endOfWeek()
                    ]);
                    break;
                case 'month':
                    $query->whereMonth('sales.created_at', Carbon::now()->month)
                          ->whereYear('sales.created_at', Carbon::now()->year);
                    break;
            }
        }

        return $query->groupBy('products.id')
            ->orderByDesc('total_sold')
            ->having('total_sold', '>', 0)
            ->limit($limit)
            ->get();
    }

    /**
     * Get top customers by revenue
     */
    public function getTopCustomers(int $limit = 10, string $period = null)
    {
        $query = Customer::select('customers.*')
            ->selectRaw('COALESCE(SUM(sales.total_amount), 0) as total_spent')
            ->selectRaw('COUNT(sales.id) as total_orders')
            ->leftJoin('sales', 'customers.id', '=', 'sales.customer_id');

        if ($period) {
            switch ($period) {
                case 'today':
                    $query->whereDate('sales.created_at', Carbon::today());
                    break;
                case 'week':
                    $query->whereBetween('sales.created_at', [
                        Carbon::now()->startOfWeek(),
                        Carbon::now()->endOfWeek()
                    ]);
                    break;
                case 'month':
                    $query->whereMonth('sales.created_at', Carbon::now()->month)
                          ->whereYear('sales.created_at', Carbon::now()->year);
                    break;
            }
        }

        return $query->groupBy('customers.id')
            ->orderByDesc('total_spent')
            ->having('total_spent', '>', 0)
            ->limit($limit)
            ->get();
    }

    /**
     * Get sales performance by period
     */
    public function getSalesPerformance(string $period = 'month', int $periods = 6): array
    {
        $data = [];
        
        for ($i = $periods - 1; $i >= 0; $i--) {
            switch ($period) {
                case 'day':
                    $date = Carbon::now()->subDays($i);
                    $startDate = $date->copy()->startOfDay();
                    $endDate = $date->copy()->endOfDay();
                    $label = $date->format('d/m');
                    break;
                    
                case 'week':
                    $date = Carbon::now()->subWeeks($i);
                    $startDate = $date->copy()->startOfWeek();
                    $endDate = $date->copy()->endOfWeek();
                    $label = 'S' . $date->weekOfYear;
                    break;
                    
                case 'month':
                default:
                    $date = Carbon::now()->subMonths($i);
                    $startDate = $date->copy()->startOfMonth();
                    $endDate = $date->copy()->endOfMonth();
                    $label = $date->format('M Y');
                    break;
                    
                case 'year':
                    $date = Carbon::now()->subYears($i);
                    $startDate = $date->copy()->startOfYear();
                    $endDate = $date->copy()->endOfYear();
                    $label = $date->format('Y');
                    break;
            }

            $revenue = Sale::whereBetween('created_at', [$startDate, $endDate])
                          ->sum('total_amount') ?? 0;
            
            $orders_count = Sale::whereBetween('created_at', [$startDate, $endDate])
                               ->count();

            $data[] = [
                'period' => $label,
                'revenue' => $revenue,
                'orders' => $orders_count,
                'date' => $date->toDateString()
            ];
        }

        return $data;
    }

    /**
     * Get return statistics
     */
    public function getReturnStats(): array
    {
        return [
            'total_returns' => SaleReturn::count(),
            'today_returns' => SaleReturn::whereDate('created_at', Carbon::today())->count(),
            'this_week_returns' => SaleReturn::whereBetween('created_at', [
                Carbon::now()->startOfWeek(),
                Carbon::now()->endOfWeek()
            ])->count(),
            'this_month_returns' => SaleReturn::whereMonth('created_at', Carbon::now()->month)
                ->whereYear('created_at', Carbon::now()->year)
                ->count(),
            'pending_returns' => SaleReturn::where('status', 'pending')->count(),
            'completed_returns' => SaleReturn::where('status', 'completed')->count(),
            'rejected_returns' => SaleReturn::where('status', 'rejected')->count(),
            'total_refund_amount' => SaleReturn::where('status', 'completed')
                ->sum('refund_amount') ?? 0,
        ];
    }

    /**
     * Get comprehensive dashboard data
     */
    public function getDashboardData(): array
    {
        $revenueStats = $this->getRevenueStats();
        $salesStats = $this->getSalesCountStats();
        $customerStats = $this->getCustomerStats();
        $productStats = $this->getProductStats();
        $orderStats = $this->getOrderStats();
        $returnStats = $this->getReturnStats();

        // Calculer les pourcentages de croissance
        $growthStats = [
            'revenue_growth' => $this->calculateGrowthPercentage(
                $revenueStats['this_month'], 
                $revenueStats['last_month']
            ),
            'sales_growth' => $this->calculateGrowthPercentage(
                $salesStats['this_month'], 
                $salesStats['last_month']
            ),
            'customer_growth' => $this->calculateGrowthPercentage(
                $customerStats['new_this_month'], 
                Customer::whereMonth('created_at', Carbon::now()->subMonth()->month)
                    ->whereYear('created_at', Carbon::now()->subMonth()->year)
                    ->count()
            ),
        ];

        return [
            'revenue' => $revenueStats,
            'sales' => $salesStats,
            'customers' => $customerStats,
            'products' => $productStats,
            'orders' => $orderStats,
            'returns' => $returnStats,
            'growth' => $growthStats,
            'top_products' => $this->getTopSellingProducts(5),
            'top_customers' => $this->getTopCustomers(5),
            'sales_chart' => $this->getSalesPerformance('month', 12),
            'recent_activity' => $this->getRecentActivity(),
            'alerts' => $this->getAlerts(),
        ];
    }

    /**
     * Calculate growth percentage between two values
     */
    private function calculateGrowthPercentage($current, $previous): float
    {
        if ($previous == 0) {
            return $current > 0 ? 100 : 0;
        }
        
        return round((($current - $previous) / $previous) * 100, 2);
    }

    /**
     * Get recent activity for dashboard
     */
    public function getRecentActivity(): array
    {
        $recentSales = Sale::with('customer:id,name,email')
            ->latest()
            ->take(5)
            ->get()
            ->map(function($sale) {
                return [
                    'type' => 'sale',
                    'title' => 'Nouvelle vente',
                    'description' => "Vente de " . number_format($sale->total_amount, 0, ',', ' ') . " XAF",
                    'customer' => $sale->customer?->name ?? 'Client supprimé',
                    'date' => $sale->created_at,
                    'amount' => $sale->total_amount
                ];
            });

        $recentCustomers = Customer::latest()
            ->take(3)
            ->get()
            ->map(function($customer) {
                return [
                    'type' => 'customer',
                    'title' => 'Nouveau client',
                    'description' => $customer->name,
                    'customer' => $customer->name,
                    'date' => $customer->created_at,
                    'amount' => null
                ];
            });

        $recentOrders = Order::with('customer:id,name')
            ->latest()
            ->take(3)
            ->get()
            ->map(function($order) {
                return [
                    'type' => 'order',
                    'title' => 'Nouvelle commande',
                    'description' => "Commande #" . $order->order_number,
                    'customer' => $order->customer?->name ?? 'Client supprimé',
                    'date' => $order->created_at,
                    'amount' => $order->total_amount
                ];
            });

        return $recentSales->merge($recentCustomers)
            ->merge($recentOrders)
            ->sortByDesc('date')
            ->take(10)
            ->values()
            ->toArray();
    }

    /**
     * Get system alerts for dashboard
     */
    public function getAlerts(): array
    {
        $alerts = [];

        // Produits en rupture de stock
        $outOfStock = Product::where('quantity', '<=', 0)->count();
        if ($outOfStock > 0) {
            $alerts[] = [
                'type' => 'danger',
                'icon' => 'fas fa-exclamation-triangle',
                'title' => 'Produits en rupture',
                'message' => "$outOfStock produit(s) en rupture de stock",
                'action_url' => route('products.index', ['filter' => 'out_of_stock']),
                'action_text' => 'Voir les produits'
            ];
        }

        // Produits en stock faible
        $lowStock = Product::where('quantity', '>', 0)
            ->where('quantity', '<=', 10)
            ->count();
        if ($lowStock > 0) {
            $alerts[] = [
                'type' => 'warning',
                'icon' => 'fas fa-exclamation-circle',
                'title' => 'Stock faible',
                'message' => "$lowStock produit(s) avec un stock faible",
                'action_url' => route('products.index', ['filter' => 'low_stock']),
                'action_text' => 'Réapprovisionner'
            ];
        }

        // Commandes en retard
        $overdueOrders = Order::whereNotIn('status', ['delivered', 'cancelled'])
            ->where('created_at', '<', Carbon::now()->subDays(7))
            ->count();
        if ($overdueOrders > 0) {
            $alerts[] = [
                'type' => 'warning',
                'icon' => 'fas fa-clock',
                'title' => 'Commandes en retard',
                'message' => "$overdueOrders commande(s) en retard de livraison",
                'action_url' => route('orders.index', ['filter' => 'overdue']),
                'action_text' => 'Traiter les commandes'
            ];
        }

        // Retours en attente
        $pendingReturns = SaleReturn::where('status', 'pending')->count();
        if ($pendingReturns > 0) {
            $alerts[] = [
                'type' => 'info',
                'icon' => 'fas fa-undo',
                'title' => 'Retours en attente',
                'message' => "$pendingReturns retour(s) en attente de traitement",
                'action_url' => route('returns.index', ['status' => 'pending']),
                'action_text' => 'Traiter les retours'
            ];
        }

        return $alerts;
    }

    /**
     * Get inventory alerts
     */
    public function getInventoryAlerts(): array
    {
        $lowStockProducts = Product::with('category:id,name')
            ->where('quantity', '>', 0)
            ->where('quantity', '<=', 10)
            ->orderBy('quantity', 'asc')
            ->take(10)
            ->get();

        $outOfStockProducts = Product::with('category:id,name')
            ->where('quantity', '<=', 0)
            ->take(10)
            ->get();

        return [
            'low_stock' => $lowStockProducts,
            'out_of_stock' => $outOfStockProducts,
        ];
    }

    /**
     * Get financial summary
     */
    public function getFinancialSummary(): array
    {
        $thisMonth = $this->getThisMonthRevenue();
        $lastMonth = $this->getLastMonthRevenue();
        $thisYear = $this->getThisYearRevenue();
        $lastYear = $this->getLastYearRevenue();

        return [
            'current_month' => [
                'revenue' => $thisMonth,
                'growth' => $this->calculateGrowthPercentage($thisMonth, $lastMonth)
            ],
            'current_year' => [
                'revenue' => $thisYear,
                'growth' => $this->calculateGrowthPercentage($thisYear, $lastYear)
            ],
            'average_order_value' => $this->getAverageOrderValue(),
            'total_customers_with_balance' => Customer::where('current_balance', '>', 0)->sum('current_balance'),
        ];
    }

    /**
     * Get average order value
     */
    public function getAverageOrderValue(string $period = 'all'): float
    {
        $query = Sale::query();

        switch ($period) {
            case 'today':
                $query->whereDate('created_at', Carbon::today());
                break;
            case 'week':
                $query->whereBetween('created_at', [
                    Carbon::now()->startOfWeek(),
                    Carbon::now()->endOfWeek()
                ]);
                break;
            case 'month':
                $query->whereMonth('created_at', Carbon::now()->month)
                      ->whereYear('created_at', Carbon::now()->year);
                break;
        }

        return $query->avg('total_amount') ?? 0;
    }
}