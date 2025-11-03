<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreExpenseRequest;
use App\Http\Requests\UpdateExpenseRequest;
use Illuminate\Http\Request;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ExpensesExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExpenseController extends Controller
{
    /**
     * Add authorization policies for expense management.
     */
    public function __construct() {
        $this->authorizeResource(Expense::class, 'expense');
    }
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

        // IMPROVEMENT: Clone the query before running aggregates to avoid modifying the original query instance.
        $statsQuery = clone $query;
        $totalAmount = $statsQuery->sum('amount');
        $totalCount = $statsQuery->count();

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
    public function store(StoreExpenseRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();

        // IMPROVEMENT: Let Laravel handle unique filename generation for better security.
        if ($request->hasFile('proof_document')) {
            $file = $request->file('proof_document');
            // The store method automatically generates a unique ID for the file name.
            // This prevents filename conflicts and potential directory traversal vulnerabilities.
            $data['proof_document'] = $file->store('expenses/proofs', 'public');
        } else {
            $data['proof_document'] = null;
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
        $expense->load('expenseCategory');
        return view('expenses.show', compact('expense'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Expense $expense)
    {
        $categories = ExpenseCategory::active()->orderBy('name')->get();
        return view('expenses.edit', compact('expense', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateExpenseRequest $request, Expense $expense)
    {
        $data = $request->validated();

        // IMPROVEMENT: More robust file handling on update.
        if ($request->hasFile('proof_document')) {
            // Supprimer l'ancien fichier s'il existe
            if ($expense->proof_document && Storage::disk('public')->exists($expense->proof_document)) {
                Storage::disk('public')->delete($expense->proof_document);
            }
            
            // Store the new file with a unique name.
            $data['proof_document'] = $request->file('proof_document')->store('expenses/proofs', 'public');
        } else if ($request->has('remove_proof_document') && $request->remove_proof_document) {
             if ($expense->proof_document && Storage::disk('public')->exists($expense->proof_document)) {
                Storage::disk('public')->delete($expense->proof_document);
            }
            $data['proof_document'] = null;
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
        
        // Vérifier le type de base de données
        $isSqlite = config('database.default') === 'sqlite';
        
        if ($isSqlite) {
            // Version SQLite
            $monthlyTotals = Expense::where('user_id', auth()->id())
                ->whereRaw('strftime("%Y", expense_date) = ?', [(string)$year])
                ->select(
                    DB::raw('CAST(strftime("%m", expense_date) AS INTEGER) as month'),
                    DB::raw('SUM(amount) as total')
                )
                ->groupBy('month')
                ->pluck('total', 'month');
        } else {
            // Version MySQL/PostgreSQL
            $monthlyTotals = Expense::where('user_id', auth()->id())
                ->whereYear('expense_date', $year)
                ->select(
                    DB::raw('MONTH(expense_date) as month'),
                    DB::raw('SUM(amount) as total')
                )
                ->groupBy('month')
                ->pluck('total', 'month');
        }

        $monthlyData = collect(range(1, 12))->map(fn ($month) => [
            'month_name' => Carbon::create($year, $month, 1)->monthName,
            'total' => $monthlyTotals->get($month, 0)
        ]);

        $yearTotal = $monthlyData->sum('total');
        $averageMonthly = $yearTotal / 12;
        
        // Top catégories pour l'année - CORRECTION SQLite
        $topCategories = ExpenseCategory::select([
                'expense_categories.id',
                'expense_categories.name',
                'expense_categories.color',
                'expense_categories.icon',
                DB::raw('SUM(expenses.amount) as total_amount')
            ])
            ->join('expenses', 'expense_categories.id', '=', 'expenses.expense_category_id')
            ->where('expenses.user_id', auth()->id())
            ->when($isSqlite, function ($query) use ($year) {
                return $query->whereRaw('strftime("%Y", expenses.expense_date) = ?', [(string)$year]);
            }, function ($query) use ($year) {
                return $query->whereYear('expenses.expense_date', $year);
            })
            ->groupBy('expense_categories.id', 'expense_categories.name', 'expense_categories.color', 'expense_categories.icon')
            ->orderByDesc('total_amount')
            ->take(5)
            ->get();
        
        return view('expenses.reports.yearly', compact(
            'monthlyData', 'yearTotal', 'averageMonthly', 'topCategories', 'year'
        ));
    }

    /**
     * Export PDF - Fixed version
     */
    public function exportPdf(Request $request): mixed
    {
        // Get filters
        $query = Expense::with('expenseCategory')
            ->where('user_id', auth()->id());

        // Apply date filters
        if ($request->filled('date_from')) {
            $query->whereDate('expense_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('expense_date', '<=', $request->date_to);
        }

        // Apply category filter
        if ($request->filled('category')) {
            $query->where('expense_category_id', $request->category);
        }

        // Apply search filter
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('description', 'like', '%' . $request->search . '%')
                ->orWhere('vendor_name', 'like', '%' . $request->search . '%')
                ->orWhere('receipt_number', 'like', '%' . $request->search . '%');
            });
        }

        $expenses = $query->orderBy('expense_date', 'desc')->get();

        // Calculate statistics
        $totalAmount = $expenses->sum('amount');
        $totalCount = $expenses->count();
        $averageAmount = $totalCount > 0 ? $totalAmount / $totalCount : 0;

        // Group by category for summary
        $byCategory = $expenses->groupBy('expense_category_id')
            ->map(function ($categoryExpenses) {
                return [
                    'category' => $categoryExpenses->first()->expenseCategory->name ?? 'N/A',
                    'total' => $categoryExpenses->sum('amount'),
                    'count' => $categoryExpenses->count(),
                ];
            })
            ->sortByDesc('total')
            ->values();

        // Prepare statistics array for the view
        $stats = [
            'total' => $totalAmount,
            'count' => $totalCount,
            'average' => $averageAmount,
            'date_from' => $request->date_from,
            'date_to' => $request->date_to,
        ];

        // Generate filename
        $filename = 'depenses_' . now()->format('Y-m-d_His') . '.pdf';

        // Prepare data for view
        $data = compact('expenses', 'stats', 'byCategory');

        // Load view and generate PDF
        $pdf = Pdf::loadView('expenses.export.pdf', $data);

        // Optional: Set paper size and orientation
        $pdf->setPaper('a4', 'portrait');

        // Options DomPDF pour améliorer le rendu
        $pdf->setOptions([
            'defaultFont' => 'DejaVu Sans',
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => false,
            'chroot' => public_path(),
        ]);

        return $pdf->download($filename);
    }

    /**
     * Export Excel - Version complète avec filtres
     * 
     * @param Request $request
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function exportExcel(Request $request)
    {
        try {
            \Log::info('🚀 Début export Excel dépenses', [
                'user' => auth()->id(),
                'filters' => $request->all()
            ]);
            
            // Construire la requête avec les mêmes filtres que index()
            $query = Expense::with(['expenseCategory'])
                ->where('user_id', auth()->id());

            // Appliquer les filtres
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

            // Récupérer toutes les dépenses (sans pagination)
            $expenses = $query->orderBy('expense_date', 'desc')->get();
            
            \Log::info('📊 Dépenses récupérées', [
                'count' => $expenses->count(),
                'total' => $expenses->sum('amount')
            ]);
            
            // Préparer les données pour l'export
            $data = [
                'expenses' => $expenses,
                'total' => $expenses->sum('amount'),
                'count' => $expenses->count(),
                'filters' => $request->all(),
            ];
            
            // Générer le nom du fichier avec timestamp
            $filename = 'depenses_' . now()->format('Y-m-d_His') . '.xls';
            
            \Log::info('✅ Export Excel en cours', ['filename' => $filename]);
            
            // Télécharger au format XLS (Excel 97-2003)
            return Excel::download(
                new ExpensesExport($data), 
                $filename, 
                \Maatwebsite\Excel\Excel::XLS
            );
            
        } catch (\Exception $e) {
            \Log::error('❌ Erreur export Excel dépenses', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            
            // Retourner une redirection avec message d'erreur
            return redirect()->back()->with('error', 'Erreur lors de l\'export Excel: ' . $e->getMessage());
        }
    }
    /**
     * API pour obtenir les statistiques
     */
    public function getStats(Request $request)
    {
        $currentMonthStart = now()->startOfMonth();
        $previousMonthStart = now()->subMonth()->startOfMonth();
        
        // UTILISATION DES NOUVELLES MÉTHODES DU TRAIT
        $yearExpression = $this->getYearExpression('expense_date');
        $currentTimestamp = $this->getCurrentTimestampExpression();

        $stats = Expense::where('user_id', auth()->id())
            ->select(
                DB::raw('SUM(CASE WHEN expense_date >= ? THEN amount ELSE 0 END) as current_month_total'),
                DB::raw('SUM(CASE WHEN expense_date >= ? AND expense_date < ? THEN amount ELSE 0 END) as previous_month_total'),
                DB::raw('SUM(CASE WHEN ' . $yearExpression . ' = ? THEN amount ELSE 0 END) as year_to_date_total')
            )
            ->setBindings([
                $currentMonthStart,
                $previousMonthStart,
                now()->startOfMonth(),
                (string)now()->year,
            ])
            ->first();

        $currentMonthTotal = $stats->current_month_total ?? 0;
        $previousMonthTotal = $stats->previous_month_total ?? 0;

        $percentageChange = $previousMonthTotal > 0 ? 
            (($currentMonthTotal - $previousMonthTotal) / $previousMonthTotal) * 100 : 0;
        
        return response()->json([
            'current_month_total' => $currentMonthTotal,
            'previous_month_total' => $previousMonthTotal,
            'year_to_date_total' => $stats->year_to_date_total ?? 0,
            'percentage_change' => round($percentageChange, 2),
            'recent_expenses' => Expense::with('expenseCategory')
                ->where('user_id', auth()->id())
                ->latest()
                ->take(5)
                ->get()
        ]);
    }
}