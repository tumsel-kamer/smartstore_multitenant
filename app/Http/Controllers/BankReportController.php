<?php

namespace App\Http\Controllers;

use App\Models\BankReconciliation;
use App\Models\BankAccount;
use App\Models\BankDeposit;
use App\Models\BankStatement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BankReportController extends Controller
{

    /**
     * Dashboard financier général
     */
    public function dashboard()
    {
        $totalBalance = BankAccount::where('is_active', true)->sum('balance');
        
        $recentDeposits = BankDeposit::with(['bankAccount', 'sale'])
            ->latest()
            ->take(10)
            ->get();
        
        $monthlyStats = BankDeposit::selectRaw('
                DATE_FORMAT(deposit_date, "%Y-%m") as month,
                SUM(amount) as total_amount,
                COUNT(*) as total_deposits
            ')
            ->where('deposit_date', '>=', now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month')
            ->get();
        
        $accountsOverview = BankAccount::withCount('deposits')
            ->withSum('deposits', 'amount')
            ->get();
        
        return view('banking.dashboard', compact(
            'totalBalance',
            'recentDeposits',
            'monthlyStats',
            'accountsOverview'
        ));
    }
    
    /**
     * Affiche la liste des réconciliations
     */
    public function index(Request $request)
    {
        $query = BankReconciliation::with('account');

        // Filtres
        if ($request->filled('account_id')) {
            $query->where('account_id', $request->account_id);
        }
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $reconciliations = $query->latest()->paginate(10);
        $bankAccounts = BankAccount::all();

        return view('banking.bank_report', compact('reconciliations', 'bankAccounts'));
    }

    /**
     * Affiche une réconciliation spécifique
     */
    public function show(BankReconciliation $report)
    {
        return view('banking.show_report', compact('report'));
    }

    /**
     * Affiche le formulaire d'édition
     */
    public function edit(BankReconciliation $report)
    {
        $bankAccounts = BankAccount::all();
        return view('banking.edit_report', compact('report', 'bankAccounts'));
    }

    /**
     * Met à jour une réconciliation
     */
    public function update(Request $request, BankReconciliation $report)
    {
        $data = $request->validate([
            'account_id' => 'required|exists:bank_accounts,id',
            'period' => 'required|string',
            'initial_balance' => 'required|numeric',
            'final_balance' => 'required|numeric',
        ]);

        $data['difference'] = $data['final_balance'] - $data['initial_balance'];

        $report->update($data);

        return redirect()->route('banking.reports.index')->with('success', __('Rapport mis à jour avec succès.'));
    }

    /**
     * Affiche le rapport de flux de trésorerie
     */
    public function cashflow(Request $request)
    {
        // Définir les dates par défaut
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));
        $accountId = $request->get('account_id');

        // Récupérer les comptes bancaires actifs
        $bankAccounts = BankAccount::where('is_active', true)->get();

        // Construire la requête pour les transactions
        $transactionsQuery = $this->buildCashflowQuery($startDate, $endDate, $accountId);
        
        // Récupérer les transactions
        $transactions = $transactionsQuery->get();

        // Calculer les totaux
        $totals = $this->calculateCashflowTotals($startDate, $endDate, $accountId);

        // Récupérer les données détaillées par compte si aucun compte spécifique n'est sélectionné
        $accountSummaries = [];
        if (!$accountId) {
            $accountSummaries = $this->getAccountSummaries($startDate, $endDate);
        }

        return view('banking.reports.cashflow', compact(
            'bankAccounts', 
            'transactions', 
            'totals', 
            'accountSummaries',
            'startDate',
            'endDate',
            'accountId'
        ));
    }

    /**
     * Construit la requête pour les données de cashflow
     */
    private function buildCashflowQuery($startDate, $endDate, $accountId = null)
    {
        // Union des dépôts et des relevés bancaires
        $depositsQuery = BankDeposit::select([
            'deposit_date as transaction_date',
            'bank_account_id',
            'description',
            'reference',
            'amount',
            DB::raw("'deposit' as transaction_type"),
            DB::raw("'Dépôt' as type_label"),
            'status',
            'created_at'
        ])
        ->where('status', 'verified')
        ->whereBetween('deposit_date', [$startDate, $endDate]);

        $statementsQuery = BankStatement::select([
            'transaction_date',
            'bank_account_id',
            'description',
            'reference',
            'amount',
            'transaction_type',
            DB::raw("CASE 
                WHEN transaction_type = 'deposit' THEN 'Dépôt'
                WHEN transaction_type = 'withdrawal' THEN 'Retrait'
                WHEN transaction_type = 'transfer' THEN 'Transfert'
                WHEN transaction_type = 'fee' THEN 'Frais'
                ELSE 'Autre'
            END as type_label"),
            DB::raw("'confirmed' as status"),
            'created_at'
        ])
        ->whereBetween('transaction_date', [$startDate, $endDate]);

        // Appliquer le filtre de compte si spécifié
        if ($accountId) {
            $depositsQuery->where('bank_account_id', $accountId);
            $statementsQuery->where('bank_account_id', $accountId);
        }

        // Union des deux requêtes
        $query = $depositsQuery->unionAll($statementsQuery);

        // Créer une requête finale avec jointure pour récupérer les détails du compte
        return DB::table(DB::raw("({$query->toSql()}) as transactions"))
            ->mergeBindings($query->getQuery())
            ->join('bank_accounts', 'bank_accounts.id', '=', 'transactions.bank_account_id')
            ->select([
                'transactions.*',
                'bank_accounts.account_name',
                'bank_accounts.account_number',
                'bank_accounts.currency'
            ])
            ->orderBy('transaction_date', 'desc')
            ->orderBy('created_at', 'desc');
    }

    /**
     * Calcule les totaux du cashflow
     */
    private function calculateCashflowTotals($startDate, $endDate, $accountId = null)
    {
        $totals = [
            'total_inflows' => 0,
            'total_outflows' => 0,
            'net_flow' => 0,
            'opening_balance' => 0,
            'closing_balance' => 0
        ];

        // Calculer les entrées (dépôts vérifiés)
        $inflowsQuery = BankDeposit::where('status', 'verified')
            ->whereBetween('deposit_date', [$startDate, $endDate]);
        
        if ($accountId) {
            $inflowsQuery->where('bank_account_id', $accountId);
        }
        
        $totals['total_inflows'] = $inflowsQuery->sum('amount');

        // Calculer les sorties (retraits et frais des relevés)
        $outflowsQuery = BankStatement::whereIn('transaction_type', ['withdrawal', 'fee'])
            ->whereBetween('transaction_date', [$startDate, $endDate]);
        
        if ($accountId) {
            $outflowsQuery->where('bank_account_id', $accountId);
        }
        
        $totals['total_outflows'] = abs($outflowsQuery->sum('amount'));

        // Ajouter les dépôts des relevés aux entrées
        $statementDepositsQuery = BankStatement::where('transaction_type', 'deposit')
            ->whereBetween('transaction_date', [$startDate, $endDate]);
        
        if ($accountId) {
            $statementDepositsQuery->where('bank_account_id', $accountId);
        }
        
        $totals['total_inflows'] += $statementDepositsQuery->sum('amount');

        // Calculer le flux net
        $totals['net_flow'] = $totals['total_inflows'] - $totals['total_outflows'];

        // Calculer le solde total actuel
        $accountsQuery = BankAccount::where('is_active', true);
        if ($accountId) {
            $accountsQuery->where('id', $accountId);
        }
        
        $totals['closing_balance'] = $accountsQuery->sum('current_balance');

        return $totals;
    }

    /**
     * Récupère les résumés par compte
     */
    private function getAccountSummaries($startDate, $endDate)
    {
        $summaries = [];
        $bankAccounts = BankAccount::where('is_active', true)->get();

        foreach ($bankAccounts as $account) {
            $summary = [
                'account' => $account,
                'inflows' => 0,
                'outflows' => 0,
                'net_flow' => 0,
                'transaction_count' => 0
            ];

            // Calculs pour ce compte spécifique
            $accountTotals = $this->calculateCashflowTotals($startDate, $endDate, $account->id);
            
            $summary['inflows'] = $accountTotals['total_inflows'];
            $summary['outflows'] = $accountTotals['total_outflows'];
            $summary['net_flow'] = $accountTotals['net_flow'];

            // Compter les transactions
            $depositCount = BankDeposit::where('bank_account_id', $account->id)
                ->where('status', 'verified')
                ->whereBetween('deposit_date', [$startDate, $endDate])
                ->count();

            $statementCount = BankStatement::where('bank_account_id', $account->id)
                ->whereBetween('transaction_date', [$startDate, $endDate])
                ->count();

            $summary['transaction_count'] = $depositCount + $statementCount;

            $summaries[] = $summary;
        }

        return $summaries;
    }

    /**
     * Supprime une réconciliation
     */
    public function destroy(BankReconciliation $report)
    {
        $report->delete();

        return redirect()->route('banking.reports.index')->with('success', __('Rapport supprimé avec succès.'));
    }
}