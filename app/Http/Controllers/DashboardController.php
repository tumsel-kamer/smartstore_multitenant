<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index(): View
    {
        // In a real application, you would fetch this data from your database.
        $stats = [
            'salesCount' => 156,
            'salesChange' => '+12.5%',
            'productsCount' => 847,
            'productsChange' => '+3.2%',
            'customersCount' => 342,
            'customersChange' => '+8.7%',
            'revenue' => '2.5M',
            'revenueChange' => '+15.3%',
            'expenses' => '890K',
            'expensesChange' => '-2.1%',
            'credits' => '125K',
            'creditsChange' => '42 en retard',
            'creditsChangeType' => 'warning'
        ];

        // Fetch the last 5 activities, ordered by the most recent
        $activities = Activity::latest()->take(5)->get();

        return view('dashboard.index', compact('stats', 'activities'));
    }
}