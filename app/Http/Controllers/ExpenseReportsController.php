<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ExpenseReportsController extends Controller
{
    /**
     * Constructor to ensure proper authorization
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Monthly expense report
     */
    public function monthly(Request $request)
    {
        $year = $request->get('year', now()->year);
        $month = $request->get('month', now()->month);
        
        $startDate = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();
        
        // Get expenses for the specified period
        $expenses = Expense::with('expenseCategory')
            ->where('user_id', auth()->id())
            ->whereBetween('expense_date', [$startDate, $endDate])
            ->orderBy('expense_date', 'desc')
            ->get();
            
        // Calculate totals
        $totalAmount = $expenses->sum('amount');
        
        // Group expenses by category
        $expensesByCategory = $expenses->groupBy('expense_category_id')
            ->map(function ($categoryExpenses) use ($totalAmount) {
                $categoryTotal = $categoryExpenses->sum('amount');
                return [
                    'category' => $categoryExpenses->first()->expenseCategory,
                    'total' => $categoryTotal,
                    'count' => $categoryExpenses->count(),
                    'percentage' => $totalAmount > 0 ? round(($categoryTotal / $totalAmount) * 100, 2) : 0
                ];
            })->sortByDesc('total');
            
        // Daily breakdown for chart
        $dailyExpenses = $expenses->groupBy(function ($expense) {
            return $expense->expense_date->format('Y-m-d');
        })->map(function ($dayExpenses) {
            return $dayExpenses->sum('amount');
        });

        // Previous month comparison
        $previousStartDate = $startDate->copy()->subMonth();
        $previousEndDate = $previousStartDate->copy()->endOfMonth();
        $previousMonthTotal = Expense::where('user_id', auth()->id())
            ->whereBetween('expense_date', [$previousStartDate, $previousEndDate])
            ->sum('amount');

        $percentageChange = $previousMonthTotal > 0 ? 
            round((($totalAmount - $previousMonthTotal) / $previousMonthTotal) * 100, 2) : 0;
        
        return view('expenses.reports.monthly', compact(
            'expenses', 
            'totalAmount', 
            'expensesByCategory', 
            'dailyExpenses', 
            'year', 
            'month', 
            'startDate', 
            'endDate',
            'previousMonthTotal',
            'percentageChange'
        ));
    }

    /**
     * Category-based expense report
     */
    public function category(Request $request)
    {
        $year = $request->get('year', now()->year);
        $startDate = Carbon::create($year, 1, 1)->startOfYear();
        $endDate = Carbon::create($year, 12, 31)->endOfYear();
        
        // Get all categories with their expenses for the year
        $categories = ExpenseCategory::with(['expenses' => function ($query) use ($year) {
            $query->where('user_id', auth()->id())
                  ->whereYear('expense_date', $year);
        }])->get();
        
        $categoryStats = $categories->map(function ($category) {
            $totalExpenses = $category->expenses->sum('amount');
            $expenseCount = $category->expenses->count();
            
            return [
                'category' => $category,
                'total_amount' => $totalExpenses,
                'expense_count' => $expenseCount,
                'average_amount' => $expenseCount > 0 ? $totalExpenses / $expenseCount : 0,
                'budget_usage' => $category->budget_limit > 0 ? 
                    ($totalExpenses / $category->budget_limit) * 100 : 0,
            ];
        })->filter(function ($stat) {
            return $stat['total_amount'] > 0; // Only show categories with expenses
        })->sortByDesc('total_amount');

        // Total for all categories
        $grandTotal = $categoryStats->sum('total_amount');

        // Calculate percentages for each category
        $categoryStats = $categoryStats->map(function ($stat) use ($grandTotal) {
            $stat['percentage'] = $grandTotal > 0 ? 
                round(($stat['total_amount'] / $grandTotal) * 100, 2) : 0;
            return $stat;
        });

        // Top 5 categories for chart
        $topCategories = $categoryStats->take(5);
        
        return view('expenses.reports.category', compact(
            'categoryStats', 
            'year', 
            'grandTotal',
            'topCategories'
        ));
    }

    /**
     * Yearly expense report with monthly breakdown
     */
    public function yearly(Request $request)
    {
        $year = $request->get('year', now()->year);
        
        // Get monthly totals for the year
        $monthlyTotals = Expense::where('user_id', auth()->id())
            ->whereYear('expense_date', $year)
            ->select(
                DB::raw('MONTH(expense_date) as month'),
                DB::raw('SUM(amount) as total')
            )
            ->groupBy('month')
            ->pluck('total', 'month');

        // Convert to array for JavaScript consumption
        $monthlyData = collect(range(1, 12))->map(function ($month) use ($monthlyTotals, $year) {
            return [
                'month' => $month,
                'month_name' => Carbon::create($year, $month, 1)->monthName,
                'total' => (float) $monthlyTotals->get($month, 0)
            ];
        })->toArray(); // Convert Collection to array

        $yearTotal = array_sum(array_column($monthlyData, 'total'));
        $averageMonthly = $yearTotal / 12;
        
        // Get previous year for comparison
        $previousYear = $year - 1;
        $previousYearTotal = Expense::where('user_id', auth()->id())
            ->whereYear('expense_date', $previousYear)
            ->sum('amount');

        $yearOverYearChange = $previousYearTotal > 0 ? 
            round((($yearTotal - $previousYearTotal) / $previousYearTotal) * 100, 2) : 0;
        
        // Top categories for the year
        $topCategories = ExpenseCategory::select([
                'expense_categories.id',
                'expense_categories.name',
                'expense_categories.color',
                'expense_categories.icon',
                DB::raw('SUM(expenses.amount) as total_amount'),
                DB::raw('COUNT(expenses.id) as expense_count')
            ])
            ->join('expenses', 'expense_categories.id', '=', 'expenses.expense_category_id')
            ->where('expenses.user_id', auth()->id())
            ->whereYear('expenses.expense_date', $year)
            ->groupBy('expense_categories.id', 'expense_categories.name', 'expense_categories.color', 'expense_categories.icon')
            ->orderByDesc('total_amount')
            ->take(5)
            ->get();

        // Quarterly breakdown - convert to array for JavaScript
        $quarterlyData = [
            'Q1' => (float) array_sum(array_slice(array_column($monthlyData, 'total'), 0, 3)),
            'Q2' => (float) array_sum(array_slice(array_column($monthlyData, 'total'), 3, 3)),
            'Q3' => (float) array_sum(array_slice(array_column($monthlyData, 'total'), 6, 3)),
            'Q4' => (float) array_sum(array_slice(array_column($monthlyData, 'total'), 9, 3)),
        ];
        
        return view('expenses.reports.yearly', compact(
            'monthlyData', 
            'yearTotal', 
            'averageMonthly', 
            'topCategories', 
            'year',
            'previousYearTotal',
            'yearOverYearChange',
            'quarterlyData'
        ));
    }

    /**
     * Get expense trends for a specific period
     */
    public function getTrends(Request $request)
    {
        $period = $request->get('period', '12'); // months
        $startDate = now()->subMonths($period);
        
        $trends = Expense::where('user_id', auth()->id())
            ->where('expense_date', '>=', $startDate)
            ->select(
                DB::raw('DATE_FORMAT(expense_date, "%Y-%m") as period'),
                DB::raw('SUM(amount) as total'),
                DB::raw('COUNT(*) as count')
            )
            ->groupBy('period')
            ->orderBy('period')
            ->get();

        return response()->json($trends);
    }

    /**
     * Get expense breakdown by category for a specific period
     */
    public function getCategoryBreakdown(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth());
        $endDate = $request->get('end_date', now()->endOfMonth());

        $breakdown = ExpenseCategory::select([
                'expense_categories.name',
                'expense_categories.color',
                DB::raw('SUM(expenses.amount) as total'),
                DB::raw('COUNT(expenses.id) as count')
            ])
            ->join('expenses', 'expense_categories.id', '=', 'expenses.expense_category_id')
            ->where('expenses.user_id', auth()->id())
            ->whereBetween('expenses.expense_date', [$startDate, $endDate])
            ->groupBy('expense_categories.id', 'expense_categories.name', 'expense_categories.color')
            ->orderByDesc('total')
            ->get();

        return response()->json($breakdown);
    }
}