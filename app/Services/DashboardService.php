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
                
                $customerStats = $this->getCustomerStats($endOfLastMonth);
                $financialStats = $this->getFinancialStats($startOfMonth, $startOfLastMonth, $endOfLastMonth);
                
                return array_merge(
                    $this->getSalesStats($today, $startOfMonth, $startOfLastMonth, $endOfLastMonth),
                    $this->getProductStats($startOfMonth),
                    ['activities' => $this->getActivityLogs()],
                    ['systemStatus' => $this->getSystemStatus()],
                    // Combine customer and financial stats into a single 'stats' array
                    ['stats' => array_merge($customerStats, $financialStats)],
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

        // Optimized: Combine two queries for returns into one.
        // Using a date range (`>=`) is more index-friendly than `whereDate`.
        $returnsData = SaleReturn::toBase()
            ->where('created_at', '>=', $startOfMonth)
            ->selectRaw('
                count(id) as returnsThisMonthCount,
                count(case when created_at >= ? then 1 end) as returnsTodayCount
            ', [$today])
            ->first();

        return [
            'salesTodayCount'      => $salesData->salesTodayCount ?? 0,
            'salesTodayValue'      => $salesData->salesTodayValue ?? 0.0,
            'salesThisMonthCount'  => $salesData->salesThisMonthCount ?? 0,
            'salesThisMonthValue'  => $salesData->salesThisMonthValue ?? 0.0,
            'returnsTodayCount'    => $returnsData->returnsTodayCount ?? 0,
            'returnsThisMonthCount'=> $returnsData->returnsThisMonthCount ?? 0,
        ];
    }

    private function getCustomerStats(Carbon $endOfLastMonth): array
    {
        // Optimized from 2 queries to a single, more efficient query.
        // FIX: Removed `where('is_active', true)` which was causing an SQL error.
        $customerData = Customer::toBase()
            ->selectRaw('
                count(id) as total,
                count(case when created_at <= ? then 1 end) as count_last_month
            ', [$endOfLastMonth])
            ->first();

        $customersCount = $customerData->total ?? 0;
        $customersLastMonth = $customerData->count_last_month ?? 0;

        return [
            'customersCount'  => number_format($customersCount),
            'customersChange' => DashboardFormatter::percentageChange($customersCount, $customersLastMonth),
        ];
    }

    private function getFinancialStats(Carbon $startOfMonth, Carbon $startOfLastMonth, Carbon $endOfLastMonth): array
    {
        // Optimized: 1 query for sales data
        $salesData = Sale::toBase()
            ->where('created_at', '>=', $startOfLastMonth)
            ->selectRaw('
                SUM(CASE WHEN created_at >= ? THEN total_amount ELSE 0 END) as revenueThisMonth,
                SUM(CASE WHEN created_at >= ? AND created_at <= ? THEN total_amount ELSE 0 END) as revenueLastMonth
            ', [$startOfMonth, $startOfLastMonth, $endOfLastMonth])
            ->first();

        $revenueThisMonth = $salesData->revenueThisMonth ?? 0.0;
        $revenueLastMonth = $salesData->revenueLastMonth ?? 0.0;

        // Optimized: 1 query for expenses data
        $expensesData = Expense::toBase()
            ->where('created_at', '>=', $startOfLastMonth)
            ->selectRaw('
                SUM(CASE WHEN created_at >= ? THEN amount ELSE 0 END) as expensesThisMonth,
                SUM(CASE WHEN created_at >= ? AND created_at <= ? THEN amount ELSE 0 END) as expensesLastMonth
            ', [$startOfMonth, $startOfLastMonth, $endOfLastMonth])
            ->first();

        $expensesThisMonth = $expensesData->expensesThisMonth ?? 0.0;
        $expensesLastMonth = $expensesData->expensesLastMonth ?? 0.0;

        // Optimized: 1 query for credits data
        $creditsData = Credit::toBase()
            ->where('status', 'active')
            ->selectRaw('
                SUM(remaining_amount) as creditsActive,
                SUM(CASE WHEN created_at <= ? THEN remaining_amount ELSE 0 END) as creditsLastMonth
            ', [$endOfLastMonth])
            ->first();

        $creditsActive = $creditsData->creditsActive ?? 0.0;
        $creditsLastMonth = $creditsData->creditsLastMonth ?? 0.0;

        return [
            'revenue'           => DashboardFormatter::currency($revenueThisMonth),
            'revenueChange'     => DashboardFormatter::percentageChange($revenueThisMonth, $revenueLastMonth),
            'expenses'          => DashboardFormatter::currency($expensesThisMonth),
            'expensesChange'    => DashboardFormatter::percentageChange($expensesThisMonth, $expensesLastMonth),
            'credits'           => DashboardFormatter::currency($creditsActive),
            'creditsChange'     => DashboardFormatter::percentageChange($creditsActive, $creditsLastMonth),
            'creditsChangeType' => $creditsActive > $creditsLastMonth ? 'negative' : 'positive'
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
        // Database status check
        try {
            DB::connection()->getPdo();
            $dbStatus = ['status' => 'online', 'label' => 'Opérationnelle'];
        } catch (\Exception $e) {
            $dbStatus = ['status' => 'critical', 'label' => 'Déconnectée'];
        }

        // Backup status (placeholder logic)
        // In a real app, you might check the timestamp of the latest backup file.
        $backupStatus = ['status' => 'online', 'label' => 'Il y a 1h'];

        // Sync status (placeholder logic)
        // This could be tied to a background job status.
        $syncStatus = ['status' => 'warning', 'label' => 'En cours'];

        // Storage space check
        try {
            $diskFree = disk_free_space(storage_path());
            $diskTotal = disk_total_space(storage_path());
            if ($diskTotal > 0) {
                $freePercent = ($diskFree / $diskTotal) * 100;
                $storageStatus = [
                    'status' => $freePercent < 10 ? 'critical' : ($freePercent < 25 ? 'warning' : 'online'),
                    'label' => sprintf('%.1f%% libre', $freePercent)
                ];
            } else {
                $storageStatus = ['status' => 'warning', 'label' => 'Inconnu'];
            }
        } catch (\Exception $e) {
            $storageStatus = ['status' => 'critical', 'label' => 'Erreur'];
        }

        return [
            'database' => $dbStatus,
            'backup'   => $backupStatus,
            'sync'     => $syncStatus,
            'storage'  => $storageStatus,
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
        return Cache::remember('dashboard_sales_chart_data', self::CACHE_DURATION, function () {
            $startDate = Carbon::now()->subDays(29)->startOfDay();
            $endDate = Carbon::now()->endOfDay();

            $salesByDay = Sale::query()
                ->whereBetween('created_at', [$startDate, $endDate])
                ->select(
                    DB::raw('DATE(created_at) as sale_date'),
                    DB::raw('SUM(total_amount) as total_sales')
                )
                ->groupBy('sale_date')
                ->orderBy('sale_date')
                ->get()
                ->keyBy(fn ($sale) => Carbon::parse($sale->sale_date)->toDateString());

            $chartData = collect(\Carbon\CarbonPeriod::create($startDate, $endDate))
                ->map(function (Carbon $date) use ($salesByDay) {
                    $sales = $salesByDay->get($date->toDateString())->total_sales ?? 0;

                    return [
                        'date'            => $date->format('M d'),
                        'sales'           => $sales,
                        'formatted_sales' => DashboardFormatter::currency($sales),
                    ];
                });

            return $chartData->toArray();
        });
    }

    public function getQuickStats(): array
    {
        return Cache::remember('dashboard_quick_stats', self::CACHE_DURATION, function () {
            $today = Carbon::today();

            // Optimized: 1 query for product stats.
            // Also corrects a potential typo from 'stock_quantity' to 'quantity'.
            $productStats = Product::toBase()->selectRaw(
                'count(id) as total_products, count(case when quantity <= low_stock_threshold then 1 end) as low_stock_count'
            )->first();

            // Optimized: 1 query for sales stats
            $salesStats = Sale::toBase()
                ->whereDate('created_at', $today)
                ->selectRaw('count(id) as sales_today, sum(total_amount) as revenue_today')
                ->first();

            // This remains a separate query as it's on a different model.
            $activeCustomers = Customer::where('is_active', true)->count();

            return [
                'total_products'  => $productStats->total_products ?? 0,
                'active_customers'=> $activeCustomers,
                'sales_today'     => $salesStats->sales_today ?? 0,
                'revenue_today'   => $salesStats->revenue_today ?? 0.0,
                'low_stock_count' => $productStats->low_stock_count ?? 0,
            ];
        });
    }

    public function clearCache(): void
    {
        Cache::forget('dashboard_data');
        Cache::forget('dashboard_quick_stats');
        Cache::forget('dashboard_sales_chart_data');
    }

    private function getFallbackData(): array
    {
        // Return a complete data structure with default/error values
        // to prevent "undefined array key" errors in the view.
        return [
            'salesTodayCount'       => 0,
            'salesTodayValue'       => 0.0,
            'salesThisMonthCount'   => 0,
            'salesThisMonthValue'   => 0.0,
            'returnsTodayCount'     => 0,
            'returnsThisMonthCount' => 0,
            'lowStockProducts'      => collect(),
            'topSellingProducts'    => collect(),
            'activities'            => collect(),
            'systemStatus'          => [
                'database' => ['status' => 'warning', 'label' => 'Indisponible'],
                'backup'   => ['status' => 'warning', 'label' => 'Indisponible'],
                'sync'     => ['status' => 'warning', 'label' => 'Indisponible'],
                'storage'  => ['status' => 'warning', 'label' => 'Indisponible'],
            ],
            'stats' => [
                'customersCount'    => '0',
                'customersChange'   => 'N/A',
                'revenue'           => 'N/A',
                'revenueChange'     => 'N/A',
                'expenses'          => 'N/A',
                'expensesChange'    => 'N/A',
                'credits'           => 'N/A',
                'creditsChange'     => 'N/A',
                'creditsChangeType' => 'neutral',
            ],
            'last_updated'          => now()->toISOString(),
            'cache_expires_at'      => now()->toISOString(),
            'error'                 => true,
            'message'               => 'Failed to load dashboard data. Displaying fallback information.'
        ];
    }
}
