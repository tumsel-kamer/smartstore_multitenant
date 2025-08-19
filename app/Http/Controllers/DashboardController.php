<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(protected DashboardService $dashboardService)
    {
    }

    /**
     * Display the main dashboard view.
     */
    public function index(): View
    {
        // Fetch all dashboard data from the service
        $dashboardData = $this->dashboardService->getDashboardData();
        return view('dashboard.index', $dashboardData);
    }

    /**
     * Provides the "Quick Stats" data as a JSON response for AJAX calls.
     */
    public function getQuickStats(): JsonResponse
    {
        $stats = $this->dashboardService->getQuickStats();
        return response()->json($stats);
    }

    /**
     * Provides the sales chart data as a JSON response for AJAX calls.
     */
    public function getSalesChart(): JsonResponse
    {
        $chartData = $this->dashboardService->getSalesChartData();
        return response()->json($chartData);
    }
}
