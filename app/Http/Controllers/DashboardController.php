<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    private DashboardService $dashboardService;

    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
        $this->middleware('auth');
    }

    /**
     * Affiche le tableau de bord
     */
    public function index(): View
    {
        // Récupère toutes les données du dashboard dans un tableau
        $dashboardData = $this->dashboardService->getDashboardData();

        // Prépare les variables individuelles pour la vue
        // Attention, certaines données sont dans des sous-tableaux 'stats' par exemple
        return view('dashboard', [
            'salesTodayCount'      => $dashboardData['salesTodayCount'] ?? 0,
            'salesTodayValue'      => $dashboardData['salesTodayValue'] ?? 0.0,
            'salesThisMonthCount'  => $dashboardData['salesThisMonthCount'] ?? 0,
            'salesThisMonthValue'  => $dashboardData['salesThisMonthValue'] ?? 0.0,
            'returnsTodayCount'    => $dashboardData['returnsTodayCount'] ?? 0,
            'returnsThisMonthCount'=> $dashboardData['returnsThisMonthCount'] ?? 0,
            'recentSales'          => $dashboardData['recentSales'] ?? collect(),
            'topSellingProducts'   => $dashboardData['topSellingProducts'] ?? collect(),
            // ajoute les autres variables nécessaires ici
        ]);
    }
}
