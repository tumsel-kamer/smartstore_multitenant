<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleReturn;
use App\Models\Customer;
use App\Models\Expense;
use App\Models\Credit;
use App\Models\Activity;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Collection;

class DashboardService
{
    private const CACHE_DURATION = 10;

    public function getDashboardData(): array
    {
        return Cache::remember('dashboard_data', self::CACHE_DURATION, function () {
            try {
                $today = Carbon::today();
                $startOfMonth = Carbon::now()->startOfMonth();
                $startOfLastMonth = Carbon::now()->subMonth()->startOfMonth();
                $endOfLastMonth = Carbon::now()->subMonth()->endOfMonth();

                return array_merge(
                    $this->getSalesStats($today, $startOfMonth, $startOfLastMonth, $endOfLastMonth),
                    $this->getCustomerStats($endOfLastMonth),
                    $this->getFinancialStats($startOfMonth, $startOfLastMonth, $endOfLastMonth),
                    $this->getProductStats($startOfMonth),
                    ['activities' => $this->getActivityLogs()],
                    ['systemStatus' => $this->getSystemStatus()],
                    $this->getMetaData()
                );
            } catch (\Throwable $e) {
                Log::error('Dashboard data fetch failed', ['error' => $e]);
                return $this->getFallbackData();
            }
        });
    }

    private function getSalesStats(Carbon $today, Carbon $startOfMonth, Carbon $startOfLastMonth, Carbon $endOfLastMonth): array
    {
        $salesData = Sale::toBase()
            ->where('created_at', '>=', $startOfMonth)
            ->selectRaw('
                count(id) as salesThisMonthCount,
                sum(total_amount) as salesThisMonthValue,
                count(case when created_at >= ? then 1 end) as salesTodayCount,
                sum(case when created_at >= ? then total_amount else 0 end) as salesTodayValue
            ', [$today, $today])
            ->first();

        return [
            'salesTodayCount'      => $salesData->salesTodayCount ?? 0,
            'salesTodayValue'      => $salesData->salesTodayValue ?? 0.0,
            'salesThisMonthCount'  => $salesData->salesThisMonthCount ?? 0,
            'salesThisMonthValue'  => $salesData->salesThisMonthValue ?? 0.0,
            'returnsTodayCount'    => SaleReturn::whereDate('created_at', $today)->count(),
            'returnsThisMonthCount'=> SaleReturn::where('created_at', '>=', $startOfMonth)->count(),
        ];
    }

    private function getCustomerStats(Carbon $endOfLastMonth): array
    {
        $customersCount = Customer::where('is_active', true)->count();
        $customersLastMonth = Customer::where('is_active', true)->where('created_at', '<=', $endOfLastMonth)->count();

        return [
            'stats' => [
                'customersCount'  => number_format($customersCount),
                'customersChange' => DashboardFormatter::percentageChange($customersCount, $customersLastMonth),
            ]
        ];
    }

    private function getFinancialStats(Carbon $startOfMonth, Carbon $startOfLastMonth, Carbon $endOfLastMonth): array
    {
        $revenueThisMonth = Sale::where('created_at', '>=', $startOfMonth)->sum('total_amount');
        $revenueLastMonth = Sale::whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])->sum('total_amount');

        $expensesThisMonth = Expense::where('created_at', '>=', $startOfMonth)->sum('amount');
        $expensesLastMonth = Expense::whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])->sum('amount');

        $creditsActive = Credit::where('status', 'active')->sum('remaining_amount');
        $creditsLastMonth = Credit::where('status', 'active')->where('created_at', '<=', $endOfLastMonth)->sum('remaining_amount');

        return [
            'stats' => array_merge(
                $this->getExistingStats(),
                [
                    'revenue'           => DashboardFormatter::currency($revenueThisMonth),
                    'revenueChange'     => DashboardFormatter::percentageChange($revenueThisMonth, $revenueLastMonth),
                    'expenses'          => DashboardFormatter::currency($expensesThisMonth),
                    'expensesChange'    => DashboardFormatter::percentageChange($expensesThisMonth, $expensesLastMonth),
                    'credits'           => DashboardFormatter::currency($creditsActive),
                    'creditsChange'     => DashboardFormatter::percentageChange($creditsActive, $creditsLastMonth),
                    'creditsChangeType' => $creditsActive > $creditsLastMonth ? 'negative' : 'positive'
                ]
            )
        ];
    }

    private function getProductStats(Carbon $startOfMonth): array
    {
        return [
            // Note: Assumes 'low_stock_threshold' is a column on the products table.
            'lowStockProducts' => Product::whereColumn('quantity', '<=', 'low_stock_threshold')
                ->orderBy('quantity', 'asc')
                ->limit(config('dashboard.low_stock_limit', 5))
                ->get(),
            'topSellingProducts' => Product::select('products.name', 'products.id', DB::raw('SUM(sale_items.quantity) as total_sold'))
                ->join('sale_items', 'products.id', '=', 'sale_items.product_id')
                ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
                ->where('sales.created_at', '>=', $startOfMonth)
                ->groupBy('products.id', 'products.name')
                ->orderByDesc('total_sold')
                ->limit(config('dashboard.top_selling_limit', 5))
                ->get()
        ];
    }

    private function getActivityLogs(): Collection
    {
        return Activity::latest()->limit(config('dashboard.activities_limit', 10))->get();
    }

    private function getSystemStatus(): array
    {
        $dbStatus = 'offline';
        try {
            DB::connection()->getPdo();
            $dbStatus = 'online';
        } catch (\Exception $e) {}

        $queueJobsCount = 0;
        try {
            $queueJobsCount = DB::table('jobs')->count();
        } catch (\Exception $e) {}

        return [
            'api_status'      => 'online',
            'database_status' => $dbStatus,
            'queue_jobs_count'=> $queueJobsCount,
        ];
    }

    private function getMetaData(): array
    {
        return [
            'last_updated'     => now()->toISOString(),
            'cache_expires_at' => now()->addMinutes(self::CACHE_DURATION)->toISOString(),
        ];
    }

    /**
     * Get dashboard performance and health metrics.
     *
     * @return array
     */
    public function getDashboardMetrics(): array
    {
        $startTime = microtime(true);
        $cacheHit = Cache::has('dashboard_data');

        try {
            $data = $this->getDashboardData();
            $endTime = microtime(true);

            if (isset($data['error'])) {
                return [
                    'error' => $data['message'] ?? 'Failed to retrieve dashboard data.'
                ];
            }

            return [
                'load_time_ms' => round(($endTime - $startTime) * 1000, 2),
                'cache_hit' => $cacheHit,
                'data_points' => [
                    'sales_today' => $data['salesTodayCount'] ?? 'N/A',
                    'low_stock_items' => isset($data['lowStockProducts']) ? $data['lowStockProducts']->count() : 'N/A',
                    'recent_activities' => isset($data['activities']) ? $data['activities']->count() : 'N/A',
                ],
                'system_health' => $data['systemStatus'] ?? $this->getSystemStatus(),
            ];
        } catch (\Throwable $e) {
            Log::error('Dashboard metrics fetch failed', ['error' => $e]);
            return [
                'error' => 'An exception occurred while fetching metrics: ' . $e->getMessage(),
                'load_time_ms' => round((microtime(true) - $startTime) * 1000, 2),
                'cache_hit' => $cacheHit,
                'data_points' => [],
                'system_health' => [],
            ];
        }
    }

    public function getSalesChartData(): array
    {
        $days = collect();
        $startDate = Carbon::now()->subDays(30);

        for ($i = 0; $i < 30; $i++) {
            $date = $startDate->copy()->addDays($i);
            $sales = Sale::whereDate('created_at', $date)->sum('total_amount');

            $days->push([
                'date'            => $date->format('M d'),
                'sales'           => $sales,
                'formatted_sales' => DashboardFormatter::currency($sales)
            ]);
        }

        return $days->toArray();
    }

    public function getQuickStats(): array
    {
        $today = Carbon::today();

        return [
            'total_products'  => Product::count(),
            'active_customers'=> Customer::where('is_active', true)->count(),
            'sales_today'     => Sale::whereDate('created_at', $today)->count(),
            'revenue_today'   => Sale::whereDate('created_at', $today)->sum('total_amount'),
            'low_stock_count' => Product::whereColumn('stock_quantity', '<=', 'low_stock_threshold')->count(),
        ];
    }

    public function clearCache(): void
    {
        Cache::forget('dashboard_data');
    }

    private function getFallbackData(): array
    {
        return [
            'salesTodayCount' => 0,
            'salesTodayValue' => 0.0,
            'stats' => []
        ];
    }

    private function getExistingStats(): array
    {
        return []; // placeholder for merging other stats if needed
    }
}
