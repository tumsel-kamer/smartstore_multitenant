<?php

namespace App\Http\Controllers;

use App\Models\ExpenseCategory;
use App\Traits\SqliteCompatible;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ExpenseCategoryController extends Controller
{
    use SqliteCompatible;
    /**
     * Add authorization middleware for expense categories.
     */
    public function __construct()
    {
        // Use policy-based authorization for the resource.
        // The parameter 'expense_category' must match the route parameter name.
        $this->authorizeResource(ExpenseCategory::class, 'expense_category');
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = ExpenseCategory::withCount('expenses')
            ->withSum('expenses', 'amount')
            ->orderBy('name')
            ->paginate(10);

        return view('expense-categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('expense-categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:expense_categories',
            'description' => 'nullable|string|max:500',
            'color' => 'nullable|string|max:7',
            'icon' => 'nullable|string|max:50',
            'budget_limit' => 'nullable|numeric|min:0',
            'is_active' => 'boolean',
        ]);

        ExpenseCategory::create($request->all());

        return redirect()->route('expense-categories.index')
            ->with('success', 'Catégorie de dépense créée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(ExpenseCategory $expenseCategory)
    {
        $expenseCategory->load(['expenses' => function ($query) {
            $query->latest()->take(10);
        }]);

        $monthlyStats = $expenseCategory->expenses()
            ->selectRaw('YEAR(expense_date) as year, MONTH(expense_date) as month, SUM(amount) as total')
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->take(12)
            ->get();

        return view('expense-categories.show', compact('expenseCategory', 'monthlyStats'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ExpenseCategory $expenseCategory)
    {
        return view('expense-categories.edit', compact('expenseCategory'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ExpenseCategory $expenseCategory)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('expense_categories')->ignore($expenseCategory->id)
            ],
            'description' => 'nullable|string|max:500',
            'color' => 'nullable|string|max:7',
            'icon' => 'nullable|string|max:50',
            'budget_limit' => 'nullable|numeric|min:0',
            'is_active' => 'boolean',
        ]);

        $expenseCategory->update($request->all());

        return redirect()->route('expense-categories.index')
            ->with('success', 'Catégorie de dépense mise à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ExpenseCategory $expenseCategory)
    {
        if ($expenseCategory->expenses()->count() > 0) {
            return redirect()->route('expense-categories.index')
                ->with('error', 'Impossible de supprimer cette catégorie car elle contient des dépenses.');
        }

        $expenseCategory->delete();

        return redirect()->route('expense-categories.index')
            ->with('success', 'Catégorie de dépense supprimée avec succès.');
    }

    /**
     * Toggle the active status of a category
     */
    public function toggleStatus(ExpenseCategory $expenseCategory)
    {
        $expenseCategory->update([
            'is_active' => !$expenseCategory->is_active
        ]);

        $status = $expenseCategory->is_active ? 'activée' : 'désactivée';

        return redirect()->back()
            ->with('success', "Catégorie {$status} avec succès.");
    }

    /**
     * Get categories for API/AJAX requests
     */
    public function apiIndex()
    {
        $categories = ExpenseCategory::active()
            ->orderBy('name')
            ->get(['id', 'name', 'color', 'icon']);

        return response()->json($categories);
    }

    /**
     * Get category statistics
     */
    public function getStats(ExpenseCategory $expenseCategory)
    {
        $currentMonth = now()->startOfMonth();
        $previousMonth = now()->subMonth()->startOfMonth();

        $currentMonthTotal = $expenseCategory->expenses()
            ->inMonth($currentMonth->month, $currentMonth->year)
            ->sum('amount');

        $previousMonthTotal = $expenseCategory->expenses()
            ->inMonth($previousMonth->month, $previousMonth->year)
            ->sum('amount');

        $yearToDateTotal = $expenseCategory->expenses()
            ->inYear(now()->year)
            ->sum('amount');

        return response()->json([
            'current_month_total' => $currentMonthTotal,
            'previous_month_total' => $previousMonthTotal,
            'year_to_date_total' => $yearToDateTotal,
            'budget_limit' => $expenseCategory->budget_limit,
            'budget_usage_percentage' => $expenseCategory->budget_usage_percentage,
            'is_budget_exceeded' => $expenseCategory->isBudgetExceeded(),
        ]);
    }
}