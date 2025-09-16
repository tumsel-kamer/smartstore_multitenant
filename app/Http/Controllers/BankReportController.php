<?php

namespace App\Http\Controllers;

use App\Models\BankReconciliation;
use App\Models\BankAccount;
use Illuminate\Http\Request;

class BankReportController extends Controller
{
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
     * Affiche le formulaire d’édition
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
        // Add your cashflow logic here
        $bankAccounts = BankAccount::where('is_active', true)->get();
        
        // You can add filtering logic based on request parameters
        // For now, return a simple view
        return view('banking.reports.cashflow', compact('bankAccounts'));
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
