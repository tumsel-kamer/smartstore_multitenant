<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Log;
use Throwable;

class DashboardController extends Controller
{
    /**
     * The service responsible for fetching dashboard data.
     */
    private DashboardService $dashboardService;

    /**
     * Create a new controller instance.
     *
     * @param \App\Services\DashboardService $dashboardService
     */
    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    /**
     * Handle the incoming request to display the dashboard.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function __invoke(): View
    {
        $data = [];
        $usingFallbackData = false;

        try {
            // Attempt to get the fresh, cached data from the service.
            $data = $this->dashboardService->getDashboardData();
        } catch (Throwable $e) {
            // If any error occurs (e.g., database timeout), log it and set a flag.
            Log::error('DashboardService failed: ' . $e->getMessage());
            $usingFallbackData = true;
            
            // Get minimal data for fallback
            $data = $this->getFallbackData();
        }

        return view('dashboard.index', [
            ...$data, // Spread the fetched data into individual variables for the view
            'isCachedData' => $usingFallbackData, // Let the view know if data is missing
        ]);
    }

    /**
     * Get fallback data when main service fails
     */
    private function getFallbackData(): array
    {
        return [
            'financialStats' => [
                'monthly_revenue' => 0,
                'annual_revenue' => 0,
                'monthly_profit' => 0,
                'monthly_expenses' => 0,
            ],
            'quickStats' => [
                'total_products' => 0,
                'total_customers' => 0,
                'pending_orders' => 0,
                'low_stock_products' => 0,
                'today_sales' => 0,
                'new_customers' => 0,
            ],
            'salesChartData' => [
                'labels' => [],
                'data' => [],
            ],
            'recentOrders' => collect(),
            'topSellingProducts' => collect(),
        ];
    }
}