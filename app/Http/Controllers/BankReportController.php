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
        $totalBalance = BankAccount::where('is_active', true)->sum('current_balance');
        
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
     * Affiche le rapport des dépôts
     */
    public function deposits(Request $request)
    {
        // Définir les dates par défaut
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));
        $accountId = $request->get('account_id');

        // Récupérer les comptes bancaires actifs
        $bankAccounts = BankAccount::where('is_active', true)->get();

        // Construire la requête pour les dépôts
        $query = BankDeposit::with('bankAccount')
            ->where('status', 'completed')
            ->whereBetween('deposit_date', [$startDate, $endDate]);

        // Appliquer le filtre de compte si spécifié
        if ($accountId) {
            $query->where('bank_account_id', $accountId);
        }

        // Récupérer les dépôts
        $deposits = $query->orderBy('deposit_date', 'desc')
                         ->orderBy('created_at', 'desc')
                         ->get();

        // Calculer le total des dépôts
        $totalDeposits = $deposits->sum('amount');

        // Vérifier si la table bank_statements existe et récupérer les dépôts des relevés
        $schema = DB::getSchemaBuilder();
        $hasBankStatementsTable = $schema->hasTable('bank_statements');
        $statementDeposits = collect([]);

        if ($hasBankStatementsTable) {
            $statementQuery = BankStatement::with('bankAccount')
                ->where('transaction_type', 'deposit')
                ->whereBetween('transaction_date', [$startDate, $endDate]);

            if ($accountId) {
                $statementQuery->where('bank_account_id', $accountId);
            }

            $statementDeposits = $statementQuery->orderBy('transaction_date', 'desc')
                                              ->orderBy('created_at', 'desc')
                                              ->get();

            // Ajouter les dépôts des relevés au total
            $totalDeposits += $statementDeposits->sum('amount');
        }

        return view('banking.reports.deposits', compact(
            'bankAccounts',
            'deposits',
            'statementDeposits',
            'totalDeposits',
            'startDate',
            'endDate',
            'accountId',
            'hasBankStatementsTable'
        ));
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
        // Vérifier si la table bank_statements existe
        $schema = DB::getSchemaBuilder();
        $hasBankStatementsTable = $schema->hasTable('bank_statements');

        // Requête pour les dépôts bancaires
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
        ->where('status', 'completed') // CORRIGÉ : 'completed' au lieu de 'verified'
        ->whereBetween('deposit_date', [$startDate, $endDate]);

        // Appliquer le filtre de compte si spécifié
        if ($accountId) {
            $depositsQuery->where('bank_account_id', $accountId);
        }

        // Si la table bank_statements existe, créer l'union
        if ($hasBankStatementsTable) {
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
                $statementsQuery->where('bank_account_id', $accountId);
            }

            // Union des deux requêtes
            $query = $depositsQuery->unionAll($statementsQuery);
        } else {
            // Utiliser seulement les dépôts si bank_statements n'existe pas
            $query = $depositsQuery;
        }

        // Créer une requête finale avec jointure pour récupérer les détails du compte
        // Utiliser les bons noms de colonnes : name au lieu de account_name
        return DB::table(DB::raw("({$query->toSql()}) as transactions"))
            ->mergeBindings($query->getQuery())
            ->join('bank_accounts', 'bank_accounts.id', '=', 'transactions.bank_account_id')
            ->select([
                'transactions.*',
                'bank_accounts.name as account_name', // Utiliser 'name' comme 'account_name'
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

        // Calculer les entrées (dépôts complétés)
        $inflowsQuery = BankDeposit::where('status', 'completed')
            ->whereBetween('deposit_date', [$startDate, $endDate]);
        
        if ($accountId) {
            $inflowsQuery->where('bank_account_id', $accountId);
        }
        
        $totals['total_inflows'] = $inflowsQuery->sum('amount');

        // Vérifier si la table bank_statements existe
        $schema = DB::getSchemaBuilder();
        $hasBankStatementsTable = $schema->hasTable('bank_statements');

        if ($hasBankStatementsTable) {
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
        }

        // Calculer le flux net
        $totals['net_flow'] = $totals['total_inflows'] - $totals['total_outflows'];

        // Calculer le solde total actuel - utiliser current_balance qui existe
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
    /**
 * Récupère les résumés par compte
 */
private function getAccountSummaries($startDate, $endDate)
{
    $summaries = [];
    $bankAccounts = BankAccount::where('is_active', true)->get();

    // Vérifier si la table bank_statements existe
    $schema = DB::getSchemaBuilder();
    $hasBankStatementsTable = $schema->hasTable('bank_statements');

    foreach ($bankAccounts as $account) {
        // Calculer les totaux pour ce compte
        $accountTotals = $this->calculateCashflowTotals($startDate, $endDate, $account->id);
        
        // Compter les transactions de dépôts
        $depositCountQuery = BankDeposit::where('bank_account_id', $account->id)
            ->where('status', 'completed')
            ->whereBetween('deposit_date', [$startDate, $endDate]);
        
        $depositCount = $depositCountQuery->count();

        // Compter les transactions des relevés bancaires
        $statementCount = 0;
        if ($hasBankStatementsTable) {
            $statementCount = BankStatement::where('bank_account_id', $account->id)
                ->whereBetween('transaction_date', [$startDate, $endDate])
                ->count();
        }

        // Construire le résumé
        $summary = [
            'account' => $account,
            'inflows' => $accountTotals['total_inflows'],
            'outflows' => $accountTotals['total_outflows'],
            'net_flow' => $accountTotals['net_flow'],
            'transaction_count' => $depositCount + $statementCount
        ];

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