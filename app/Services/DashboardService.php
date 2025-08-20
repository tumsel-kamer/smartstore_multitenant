<?php

namespace App\Services;

use App\Enums\OrderStatusEnum;
use App\Models\Order;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Expense;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    /**
     * The cache duration in minutes.
     */
    private const CACHE_DURATION = 15;

    /**
     * Fetches all data required for the main dashboard.
     * Caches the result for performance.
     *
     * @return array
     */
    public function getDashboardData(bool $forceRefresh = false): array
    {
        $cacheKey = 'dashboard_data';

        if ($forceRefresh) {
            cache()->forget($cacheKey);
        }

        return cache()->remember($cacheKey, now()->addMinutes(self::CACHE_DURATION), function () {
             return [
                'recentOrders' => $this->getRecentOrders(),
                'financialStats' => $this->getFinancialStats(),
                'quickStats' => $this->getQuickStats(),
                'salesChartData' => $this->getSalesChartData(),
                'topSellingProducts' => $this->getTopSellingProducts(),
             ];
         });
    }

    /**
     * Fetches the 5 most recent orders with their associated customer.
     */
    private function getRecentOrders(int $limit = 5): Collection
    {
        return Order::with('customer') // Eager-loads the 'customer' to prevent N+1 query issues.
            ->latest()                 // Orders by the 'created_at' column in descending order.
            ->limit($limit)            // Limits the result for the widget.
            ->get();
    }

    /**
     * Calculates key financial metrics.
     */
    private function getFinancialStats(): array
    {
        $now = now();
        $startOfMonth = $now->copy()->startOfMonth();
        $startOfYear = $now->copy()->startOfYear();

        $monthlyRevenue = Order::where('status', OrderStatusEnum::COMPLETED)
            ->whereBetween('created_at', [$startOfMonth, $now])
            ->sum('total_amount');

        $annualRevenue = Order::where('status', OrderStatusEnum::COMPLETED)
            ->whereBetween('created_at', [$startOfYear, $now])
            ->sum('total_amount');

        $monthlyExpenses = Expense::whereBetween('expense_date', [$startOfMonth, $now])
            ->sum('amount');

        // Note: A robust profit calculation might be more complex.
        // This is a simplified example.
        $monthlyProfit = $monthlyRevenue - $monthlyExpenses;

        return [
            'monthly_revenue' => $monthlyRevenue,
            'annual_revenue' => $annualRevenue,
            'monthly_profit' => $monthlyProfit,
            'monthly_expenses' => $monthlyExpenses,
        ];
    }

    /**
     * Fetches quick statistics for the dashboard widget.
     */
    private function getQuickStats(): array
    {
        return [
            'total_products' => Product::count(),
            'total_customers' => Customer::count(),
            'pending_orders' => Order::where('status', OrderStatusEnum::PENDING)->count(),
            'low_stock_products' => Product::whereColumn('quantity', '<=', 'stock_alert')->count(),
        ];
    }

    /**
     * Prepares data for the main sales chart.
     */
    private function getSalesChartData(): array
    {
        $sales = Order::where('status', OrderStatusEnum::COMPLETED)
            ->where('created_at', '>=', now()->subDays(29)->startOfDay())
            ->selectRaw('DATE(created_at) as date, SUM(total_amount) as total')
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->pluck('total', 'date');

        $labels = [];
        $data = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $labels[] = now()->subDays($i)->format('M d');
            $data[] = $sales->get($date, 0);
        }

        return ['labels' => $labels, 'data' => $data];
    }

    /**
     * Fetches the top-selling products.
     */
    private function getTopSellingProducts(int $limit = 5): Collection
    {
        return Product::withCount(['orderItems as total_sold' => function ($query) {
                $query->select(DB::raw('sum(quantity)'));
            }])
            ->orderByDesc('total_sold')
            ->limit($limit)
            ->get();
    }
}
