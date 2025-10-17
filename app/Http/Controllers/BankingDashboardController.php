<?php

namespace App\Http\Controllers;

use App\Models\BankAccount;
use App\Models\BankDeposit;
use App\Models\BankStatement;
use App\Models\Expense;
use App\Models\Sale;
use App\Models\Purchase; // Assuming you have a Purchase model for outflows
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BankingDashboardController extends Controller
{
    public function index()
    {
        // Total Balance Across All Active Accounts
        $totalBalance = BankAccount::where('is_active', true)->sum('current_balance');

        // Recent Deposits (e.g., last 5)
        $recentDeposits = BankDeposit::with('bankAccount')
            ->latest('deposit_date')
            ->take(5)
            ->get();

        // Recent Bank Statements (e.g., last 5, showing both inflows and outflows)
        $recentStatements = BankStatement::with('bankAccount')
            ->latest('transaction_date')
            ->take(5)
            ->get();

        // Monthly Cash Flow (Deposits vs. Expenses/Withdrawals) for the last 6 months
        $monthlyCashFlow = $this->getMonthlyCashFlow(6);

        // Account Balances Overview
        $accountsOverview = BankAccount::where('is_active', true)
            ->orderBy('account_name')
            ->get();

        // Top 5 Accounts by Balance
        $topAccounts = BankAccount::where('is_active', true)
            ->orderByDesc('current_balance')
            ->take(5)
            ->get();

        // Upcoming Reconciliations (if you have a reconciliation due date)
        // For now, let's just get the last 5 reconciliations
        $recentReconciliations = \App\Models\BankReconciliation::with('account')
            ->latest('reconciliation_date')
            ->take(5)
            ->get();

        return view('banking.dashboard', compact(
            'totalBalance',
            'recentDeposits',
            'recentStatements',
            'monthlyCashFlow',
            'accountsOverview',
            'topAccounts',
            'recentReconciliations'
        ));
    }

    private function getMonthlyCashFlow($months)
    {
        $endDate = Carbon::now()->startOfMonth();
        $startDate = $endDate->copy()->subMonths($months);

        return DB::table('bank_statements')
            ->select(DB::raw('SUM(amount) as total, MONTH(transaction_date) as month'))
            ->whereBetween('transaction_date', [$startDate, $endDate])
            ->groupBy('month')
            ->orderBy('month')
            ->get();
    }
}



