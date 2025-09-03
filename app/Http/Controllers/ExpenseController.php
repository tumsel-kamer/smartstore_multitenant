<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ExpenseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Expense::with(['expenseCategory'])
            ->where('user_id', auth()->id()); // Filtrer par utilisateur connecté

        // Filtres
        if ($request->filled('category')) {
            $query->where('expense_category_id', $request->category);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('expense_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('expense_date', '<=', $request->date_to);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('description', 'like', '%' . $request->search . '%')
                  ->orWhere('vendor_name', 'like', '%' . $request->search . '%')
                  ->orWhere('receipt_number', 'like', '%' . $request->search . '%');
            });
        }

        $expenses = $query->latest('expense_date')->paginate(15);
        $categories = ExpenseCategory::active()->orderBy('name')->get();

        // Statistiques pour la période affichée
        $totalAmount = $query->sum('amount');
        $totalCount = $query->count();

        return view('expenses.index', compact('expenses', 'categories', 'totalAmount', 'totalCount'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = ExpenseCategory::active()->orderBy('name')->get();
        return view('expenses.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'expense_date' => 'required|date',
            'expense_category_id' => 'required|exists:expense_categories,id',
            'amount' => 'required|numeric|min:0.01', // CORRECTION: montant minimum 0.01
            'description' => 'required|string|max:500',
            'payment_method' => 'nullable|string|in:cash,card,bank_transfer,check',
            'receipt_number' => 'nullable|string|max:100',
            'vendor_name' => 'nullable|string|max:255',
            'is_recurring' => 'boolean',
            'recurring_frequency' => 'nullable|string|in:daily,weekly,monthly,yearly',
            'tags' => 'nullable|array',
            'notes' => 'nullable|string|max:1000',
            // NOUVEAU: Validation pour le document de preuve
            'proof_document' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:5120', // 5MB max
        ]);

        $data = $request->all();
        $data['user_id'] = auth()->id();

        // NOUVEAU: Gestion de l'upload du fichier
        if ($request->hasFile('proof_document')) {
            $file = $request->file('proof_document');
            $filename = time() . '_' . $file->getClientOriginalName();
            $data['proof_document'] = $file->storeAs('expenses/proofs', $filename, 'public');
        }

        Expense::create($data);

        // Rediriger avec un flag pour afficher le message de confirmation
        return redirect()->route('expenses.create')
            ->with('success', 'Dépense ajoutée avec succès.')
            ->with('show_confirmation', true);
    }

    /**
     * Display the specified resource.
     */
    public function show(Expense $expense)
    {
        // Vérifier que l'expense appartient à l'utilisateur connecté
        if ($expense->user_id !== auth()->id()) {
            abort(403, 'Accès non autorisé.');
        }
        
        $expense->load('expenseCategory');
        return view('expenses.show', compact('expense'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Expense $expense)
    {
        // Vérifier que la dépense appartient à l'utilisateur connecté
        if ($expense->user_id !== auth()->id()) {
            abort(403, 'Accès non autorisé.');
        }
        
        $categories = ExpenseCategory::active()->orderBy('name')->get();
        return view('expenses.edit', compact('expense', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Expense $expense)
    {
        // Vérifier que la dépense appartient à l'utilisateur connecté
        if ($expense->user_id !== auth()->id()) {
            abort(403, 'Accès non autorisé.');
        }

        $request->validate([
            'expense_date' => 'required|date',
            'expense_category_id' => 'required|exists:expense_categories,id',
            'amount' => 'required|numeric|min:0.01', // CORRECTION: montant minimum 0.01
            'description' => 'required|string|max:500',
            'payment_method' => 'nullable|string|in:cash,card,bank_transfer,check',
            'receipt_number' => 'nullable|string|max:100',
            'vendor_name' => 'nullable|string|max:255',
            'is_recurring' => 'boolean',
            'recurring_frequency' => 'nullable|string|in:daily,weekly,monthly,yearly',
            'tags' => 'nullable|array',
            'notes' => 'nullable|string|max:1000',
            // NOUVEAU: Validation pour le document de preuve
            'proof_document' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:5120', // 5MB max
        ]);

        $data = $request->all();

        // NOUVEAU: Gestion de l'upload du nouveau fichier
        if ($request->hasFile('proof_document')) {
            // Supprimer l'ancien fichier s'il existe
            if ($expense->proof_document && Storage::disk('public')->exists($expense->proof_document)) {
                Storage::disk('public')->delete($expense->proof_document);
            }
            
            // Sauvegarder le nouveau fichier
            $file = $request->file('proof_document');
            $filename = time() . '_' . $file->getClientOriginalName();
            $data['proof_document'] = $file->storeAs('expenses/proofs', $filename, 'public');
        } else {
            // Ne pas mettre à jour le champ proof_document s'il n'y a pas de nouveau fichier
            unset($data['proof_document']);
        }

        // Mettre à jour sans changer le user_id
        unset($data['user_id']); // S'assurer qu'on ne modifie pas le user_id
        $expense->update($data);

        return redirect()->route('expenses.index')
            ->with('success', 'Dépense mise à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Expense $expense)
    {
        // Vérifier que l'expense appartient à l'utilisateur connecté
        if ($expense->user_id !== auth()->id()) {
            abort(403, 'Accès non autorisé.');
        }
        
        // NOUVEAU: Supprimer le fichier de preuve s'il existe
        if ($expense->proof_document && Storage::disk('public')->exists($expense->proof_document)) {
            Storage::disk('public')->delete($expense->proof_document);
        }
        
        $expense->delete();
        
        return redirect()->route('expenses.index')
            ->with('success', 'Dépense supprimée avec succès.');
    }

    /**
     * NOUVEAU: Télécharger le document de preuve
     */
    public function downloadProof(Expense $expense)
    {
        // Vérifier que l'expense appartient à l'utilisateur connecté
        if ($expense->user_id !== auth()->id()) {
            abort(403, 'Accès non autorisé.');
        }

        if (!$expense->proof_document || !Storage::disk('public')->exists($expense->proof_document)) {
            abort(404, 'Document non trouvé.');
        }

        return Storage::disk('public')->download($expense->proof_document);
    }

    /**
     * Rapport mensuel des dépenses
     */
    public function monthlyReport(Request $request)
    {
        $year = $request->get('year', now()->year);
        $month = $request->get('month', now()->month);
        
        $startDate = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();
        
        $expenses = Expense::with('expenseCategory')
            ->where('user_id', auth()->id()) // CORRECTION: Filtrer par utilisateur
            ->whereBetween('expense_date', [$startDate, $endDate])
            ->orderBy('expense_date', 'desc')
            ->get();
            
        $totalAmount = $expenses->sum('amount');
        $expensesByCategory = $expenses->groupBy('expense_category_id')
            ->map(function ($categoryExpenses) {
                return [
                    'category' => $categoryExpenses->first()->expenseCategory,
                    'total' => $categoryExpenses->sum('amount'),
                    'count' => $categoryExpenses->count(),
                    'percentage' => 0 // Calculé dans la vue
                ];
            });
            
        // Données pour le graphique
        $dailyExpenses = $expenses->groupBy(function ($expense) {
            return $expense->expense_date->format('Y-m-d');
        })->map(function ($dayExpenses) {
            return $dayExpenses->sum('amount');
        });
        
        return view('expenses.reports.monthly', compact(
            'expenses', 'totalAmount', 'expensesByCategory', 'dailyExpenses', 
            'year', 'month', 'startDate', 'endDate'
        ));
    }

    /**
     * Rapport par catégorie
     */
    public function categoryReport(Request $request)
    {
        $year = $request->get('year', now()->year);
        
        $categories = ExpenseCategory::with(['expenses' => function ($query) use ($year) {
            $query->where('user_id', auth()->id()) // CORRECTION: Filtrer par utilisateur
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
        })->sortByDesc('total_amount');
        
        return view('expenses.reports.category', compact('categoryStats', 'year'));
    }

    /**
     * Rapport annuel
     */
    public function yearlyReport(Request $request)
    {
        $year = $request->get('year', now()->year);
        
        $monthlyData = [];
        for ($month = 1; $month <= 12; $month++) {
            $monthTotal = Expense::where('user_id', auth()->id()) // CORRECTION: Filtrer par utilisateur
                ->whereYear('expense_date', $year)
                ->whereMonth('expense_date', $month)
                ->sum('amount');
            
            $monthlyData[] = [
                'month' => $month,
                'month_name' => Carbon::create($year, $month, 1)->translatedFormat('F'),
                'total' => $monthTotal
            ];
        }
        
        $yearTotal = array_sum(array_column($monthlyData, 'total'));
        $averageMonthly = $yearTotal / 12;
        
        // Top catégories pour l'année - FIXED QUERY
        $topCategories = ExpenseCategory::select([
                'expense_categories.id',
                'expense_categories.name',
                'expense_categories.color',
                'expense_categories.icon',
                DB::raw('SUM(expenses.amount) as total_amount')
            ])
            ->join('expenses', 'expense_categories.id', '=', 'expenses.expense_category_id')
            ->where('expenses.user_id', auth()->id()) // CORRECTION: Filtrer par utilisateur
            ->whereYear('expenses.expense_date', $year)
            ->groupBy('expense_categories.id', 'expense_categories.name', 'expense_categories.color', 'expense_categories.icon')
            ->orderByDesc('total_amount')
            ->take(5)
            ->get();
        
        return view('expenses.reports.yearly', compact(
            'monthlyData', 'yearTotal', 'averageMonthly', 'topCategories', 'year'
        ));
    }

    /**
     * Export PDF
     */
    public function exportPdf(Request $request)
    {
        // Implementation pour l'export PDF
        return response()->json(['message' => 'Export PDF en cours de développement']);
    }

    /**
     * Export Excel
     */
    public function exportExcel(Request $request)
    {
        // Implementation pour l'export Excel
        return response()->json(['message' => 'Export Excel en cours de développement']);
    }

    /**
     * API pour obtenir les statistiques
     */
    public function getStats(Request $request)
    {
        $currentMonth = now()->startOfMonth();
        $previousMonth = now()->subMonth()->startOfMonth();
        
        $currentMonthTotal = Expense::where('user_id', auth()->id()) // CORRECTION: Filtrer par utilisateur
            ->inMonth($currentMonth->month, $currentMonth->year)
            ->sum('amount');
        $previousMonthTotal = Expense::where('user_id', auth()->id()) // CORRECTION: Filtrer par utilisateur
            ->inMonth($previousMonth->month, $previousMonth->year)
            ->sum('amount');
        $yearToDateTotal = Expense::where('user_id', auth()->id()) // CORRECTION: Filtrer par utilisateur
            ->inYear(now()->year)
            ->sum('amount');
        
        $percentageChange = $previousMonthTotal > 0 ? 
            (($currentMonthTotal - $previousMonthTotal) / $previousMonthTotal) * 100 : 0;
        
        return response()->json([
            'current_month_total' => $currentMonthTotal,
            'previous_month_total' => $previousMonthTotal,
            'year_to_date_total' => $yearToDateTotal,
            'percentage_change' => round($percentageChange, 2),
            'recent_expenses' => Expense::with('expenseCategory')
                ->where('user_id', auth()->id()) // CORRECTION: Filtrer par utilisateur
                ->latest('expense_date')
                ->take(5)
                ->get()
        ]);
    }
}