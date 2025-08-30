<?php

namespace App\Http\Controllers;

use App\Models\BankAccount;
use App\Models\BankReconciliation;
use App\Models\BankDeposit;
use App\Models\BankStatement;
use Illuminate\Http\Request;
use App\Services\BankStatementImportService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BankReconciliationController extends Controller
{
    /**
     * Display the reconciliation interface
     */
    public function index(Request $request)
    {
        $bankAccounts = BankAccount::where('is_active', true)->get();
        $selectedAccount = null;
        $unreconciledDeposits = collect();
        $bankStatements = collect();
        $reconciliationSummary = null;

        if ($request->has('account_id') && $request->account_id) {
            $selectedAccount = BankAccount::findOrFail($request->account_id);
            
            // Récupérer les versements non réconciliés
            $unreconciledDeposits = BankDeposit::where('bank_account_id', $selectedAccount->id)
                ->whereDoesntHave('reconciliationDeposits')
                ->with(['sale', 'customer'])
                ->orderBy('deposit_date', 'desc')
                ->get();

            // Récupérer les relevés bancaires non rapprochés
            $bankStatements = BankStatement::where('bank_account_id', $selectedAccount->id)
                ->where('transaction_type', 'deposit')
                ->orderBy('transaction_date', 'desc')
                ->get();

            // Calculer le résumé de réconciliation
            $reconciliationSummary = [
                'unreconciled_count' => $unreconciledDeposits->count(),
                'unreconciled_amount' => $unreconciledDeposits->sum('amount'),
                'discrepancies_count' => $this->detectDiscrepancies($unreconciledDeposits, $bankStatements)->count(),
                'last_reconciliation' => $selectedAccount->reconciliations()
                    ->latest('statement_date')
                    ->first()
            ];
        }

        return view('banking.reconciliation.index', compact(
            'bankAccounts',
            'selectedAccount',
            'unreconciledDeposits',
            'bankStatements',
            'reconciliationSummary'
        ));
    }

    /**
     * Store a new reconciliation
     */
    public function store(Request $request)
    {
        $request->validate([
            'bank_account_id' => 'required|exists:bank_accounts,id',
            'statement_date' => 'required|date',
            'ending_balance' => 'required|numeric|min:0',
            'selected_deposits' => 'required|array|min:1',
            'selected_deposits.*' => 'exists:banking_deposits,id',
        ]);

        DB::beginTransaction();

        try {
            // Récupérer les versements sélectionnés
            $selectedDeposits = BankDeposit::whereIn('id', $request->selected_deposits)->get();
            $reconciledAmount = $selectedDeposits->sum('amount');

            // Détecter les écarts
            $discrepancies = $this->detectDiscrepancies($selectedDeposits, collect());

            // Créer la réconciliation
            $reconciliation = BankReconciliation::create([
                'bank_account_id' => $request->bank_account_id,
                'statement_date' => $request->statement_date,
                'ending_balance' => $request->ending_balance,
                'reconciled_amount' => $reconciledAmount,
                'reconciled_deposits_count' => $selectedDeposits->count(),
                'discrepancies' => $discrepancies->toArray(),
                'status' => abs($request->ending_balance - $reconciledAmount) < 0.01 ? 'completed' : 'in_progress',
                'notes' => $request->notes,
                'reconciled_by' => Auth::id(),
                'reconciled_at' => now(),
            ]);

            // Associer les versements à la réconciliation
            foreach ($selectedDeposits as $deposit) {
                $reconciliation->reconciliationDeposits()->create([
                    'banking_deposit_id' => $deposit->id,
                    'reconciled_amount' => $deposit->amount,
                ]);
            }

            // Mettre à jour le solde du compte bancaire si réconciliation complète
            if ($reconciliation->status === 'completed') {
                $bankAccount = BankAccount::find($request->bank_account_id);
                $bankAccount->update(['current_balance' => $request->ending_balance]);
            }

            DB::commit();

            return redirect()
                ->route('banking.reconciliation.show', $reconciliation)
                ->with('success', 'Réconciliation créée avec succès.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withInput()
                ->with('error', 'Erreur lors de la création de la réconciliation : ' . $e->getMessage());
        }
    }

    /**
     * Display a specific reconciliation
     */
    public function show(BankReconciliation $reconciliation)
    {
        $reconciliation->load([
            'bankAccount',
            'reconciledBy',
            'reconciliationDeposits.deposit',
        ]);

        $statistics = $reconciliation->getStatistics();

        return view('banking.reconciliation.show', compact('reconciliation', 'statistics'));
    }

    /**
     * Show the reconciliation history
     */
    public function history(Request $request)
    {
        $bankAccounts = BankAccount::where('is_active', true)->get();
        $selectedAccount = null;

        $query = BankReconciliation::with(['bankAccount', 'reconciledBy'])
            ->orderBy('statement_date', 'desc');

        // Filtrage par compte
        if ($request->has('account_id') && $request->account_id) {
            $selectedAccount = BankAccount::find($request->account_id);
            $query->where('bank_account_id', $request->account_id);
        }

        // Filtrage par date
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('statement_date', '>=', $request->date_from);
        }

        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('statement_date', '<=', $request->date_to);
        }

        // Filtrage par montant minimum
        if ($request->has('min_amount') && $request->min_amount) {
            $query->where('reconciled_amount', '>=', $request->min_amount);
        }

        $reconciliations = $query->paginate(12);

        // Statistiques globales
        $stats = [
            'total_reconciliations' => BankReconciliation::completed()->count(),
            'total_amount' => BankReconciliation::completed()->sum('reconciled_amount'),
            'last_reconciliation_date' => BankReconciliation::completed()
                ->latest('statement_date')
                ->value('statement_date'),
            'average_match_rate' => $this->calculateAverageMatchRate(),
        ];

        return view('banking.reconciliation.history', compact(
            'reconciliations',
            'bankAccounts',
            'selectedAccount',
            'stats'
        ));
    }

    /**
     * Export reconciliation data
     */
    public function export(Request $request)
    {
        $reconciliations = BankReconciliation::with(['bankAccount', 'reconciledBy']);

        if ($request->account_id) {
            $reconciliations->where('bank_account_id', $request->account_id);
        }

        if ($request->date_from) {
            $reconciliations->whereDate('statement_date', '>=', $request->date_from);
        }

        if ($request->date_to) {
            $reconciliations->whereDate('statement_date', '<=', $request->date_to);
        }

        $data = $reconciliations->get();

        // Ici vous pouvez implémenter l'export Excel/PDF
        // Pour l'exemple, on retourne les données JSON
        return response()->json($data);
    }

    /**
     * Auto-match deposits with bank statements
     */
    public function autoMatch(Request $request)
    {
        $request->validate([
            'bank_account_id' => 'required|exists:bank_accounts,id',
        ]);

        $matches = [];
        $unreconciledDeposits = BankDeposit::where('bank_account_id', $request->bank_account_id)
            ->whereDoesntHave('reconciliationDeposits')
            ->get();

        $unmatchedStatements = BankStatement::where('bank_account_id', $request->bank_account_id)
            ->where('is_matched', false)
            ->where('transaction_type', 'deposit')
            ->get();

        foreach ($unreconciledDeposits as $deposit) {
            $potentialMatches = $unmatchedStatements->filter(function ($statement) use ($deposit) {
                // Correspondance exacte du montant
                $amountMatch = abs($statement->amount - $deposit->amount) < 0.01;
                
                // Correspondance de date (±3 jours)
                $dateMatch = abs($statement->transaction_date->diffInDays($deposit->deposit_date)) <= 3;
                
                return $amountMatch && $dateMatch;
            });

            if ($potentialMatches->count() === 1) {
                $statement = $potentialMatches->first();
                $matches[] = [
                    'deposit' => $deposit,
                    'statement' => $statement,
                    'confidence' => 'high'
                ];
            }
        }

        return response()->json([
            'matches' => $matches,
            'total_matches' => count($matches)
        ]);
    }

    /**
     * Import bank statement
     */
    public function importStatement(Request $request)
    {
        $request->validate([
            'bank_account_id' => 'required|exists:bank_accounts,id',
            'statement_file' => 'required|file|mimes:csv,xlsx,txt|max:10240',
            'date_format' => 'required|in:dd/mm/yyyy,mm/dd/yyyy,yyyy-mm-dd',
            'separator' => 'required|in:;,comma,tab',
            'has_header' => 'boolean',
        ]);

        try {
            $importService = new BankStatementImportService();
            $import = $importService->import(
                $request->file('statement_file'),
                $request->bank_account_id,
                $request->only(['date_format', 'separator', 'has_header'])
            );

            return redirect()
                ->route('banking.reconciliation.index', ['account_id' => $request->bank_account_id])
                ->with('success', "Import terminé : {$import->imported_records} transactions importées.");

        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Erreur lors de l\'import : ' . $e->getMessage());
        }
    }

    /**
     * Delete a reconciliation
     */
    public function destroy(BankReconciliation $reconciliation)
    {
        if (!$reconciliation->is_editable) {
            return back()->with('error', 'Cette réconciliation ne peut pas être supprimée.');
        }

        DB::beginTransaction();

        try {
            // Supprimer les associations avec les versements
            $reconciliation->reconciliationDeposits()->delete();
            
            // Supprimer la réconciliation
            $reconciliation->delete();

            DB::commit();

            return redirect()
                ->route('banking.reconciliation.history')
                ->with('success', 'Réconciliation supprimée avec succès.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erreur lors de la suppression : ' . $e->getMessage());
        }
    }

    /**
     * Detect discrepancies between deposits and statements
     */
    private function detectDiscrepancies($deposits, $statements)
    {
        $discrepancies = collect();

        foreach ($deposits as $deposit) {
            $matchingStatements = $statements->filter(function ($statement) use ($deposit) {
                return abs($statement->amount - $deposit->amount) < 0.01 &&
                       abs($statement->transaction_date->diffInDays($deposit->deposit_date)) <= 3;
            });

            if ($matchingStatements->isEmpty()) {
                $discrepancies->push([
                    'type' => 'missing_in_statement',
                    'deposit_id' => $deposit->id,
                    'amount' => $deposit->amount,
                    'date' => $deposit->deposit_date->format('Y-m-d'),
                    'description' => $deposit->description ?? 'Versement #' . $deposit->id,
                ]);
            } elseif ($matchingStatements->count() > 1) {
                $discrepancies->push([
                    'type' => 'multiple_matches',
                    'deposit_id' => $deposit->id,
                    'matches_count' => $matchingStatements->count(),
                ]);
            }
        }

        return $discrepancies;
    }

    /**
     * Calculate average match rate
     */
    private function calculateAverageMatchRate(): float
    {
        $reconciliations = BankReconciliation::completed()->get();
        
        if ($reconciliations->isEmpty()) {
            return 0;
        }

        $totalRate = $reconciliations->sum(function ($reconciliation) {
            return $reconciliation->reconciled_deposits_count > 0 
                ? ($reconciliation->reconciled_amount / $reconciliation->ending_balance) * 100 
                : 0;
        });

        return round($totalRate / $reconciliations->count(), 1);
    }
}