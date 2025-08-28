<?php

namespace App\Http\Controllers;

use App\Models\BankAccount;
use App\Models\BankDeposit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BankReconciliationController extends Controller
{
    public function index()
    {
        $accounts = BankAccount::where('is_active', true)->get();
        $selectedAccount = request('account_id') ? BankAccount::find(request('account_id')) : null;
        
        $unreconciledDeposits = [];
        $statementRecords = [];
        $discrepancies = [];
        
        if ($selectedAccount) {
            // Récupérer les versements non reconciliés
            $unreconciledDeposits = BankDeposit::where('bank_account_id', $selectedAccount->id)
                ->where('status', 'verified')
                ->whereNull('reconciled_at')
                ->orderBy('deposit_date')
                ->get();
                
            // Simuler des relevés bancaires (dans un cas réel, cela viendrait d'un import ou d'une API)
            $statementRecords = $this->getMockStatementRecords($selectedAccount);
            
            // Identifier les écarts
            $discrepancies = $this->findDiscrepancies($unreconciledDeposits, $statementRecords);
        }
        
        return view('banking.reconciliation.index', compact(
            'accounts', 
            'selectedAccount', 
            'unreconciledDeposits',
            'statementRecords',
            'discrepancies'
        ));
    }

    public function process(Request $request)
    {
        $validated = $request->validate([
            'account_id' => 'required|exists:bank_accounts,id',
            'deposits' => 'required|array',
            'deposits.*' => 'exists:bank_deposits,id',
            'statement_date' => 'required|date',
            'ending_balance' => 'required|numeric|min:0'
        ]);

        try {
            DB::beginTransaction();
            
            $account = BankAccount::find($validated['account_id']);
            
            // Marquer les dépôts comme reconciliés
            BankDeposit::whereIn('id', $validated['deposits'])
                ->update([
                    'reconciled_at' => now(),
                    'reconciled_by' => auth()->id()
                ]);
            
            // Enregistrer le processus de réconciliation
            DB::table('bank_reconciliations')->insert([
                'bank_account_id' => $account->id,
                'statement_date' => $validated['statement_date'],
                'ending_balance' => $validated['ending_balance'],
                'reconciled_by' => auth()->id(),
                'created_at' => now(),
                'updated_at' => now()
            ]);
            
            DB::commit();
            
            return redirect()->route('banking.reconciliation', ['account_id' => $account->id])
                ->with('success', 'Réconciliation effectuée avec succès.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erreur lors de la réconciliation: ' . $e->getMessage());
        }
    }

    /**
     * Simule des relevés bancaires (à remplacer par une vraie source de données)
     */
    private function getMockStatementRecords($account)
    {
        // Dans une application réelle, cela viendrait d'un import CSV/Excel ou d'une API bancaire
        return [
            [
                'date' => Carbon::now()->subDays(5)->format('Y-m-d'),
                'description' => 'Dépôt - Vente du ' . Carbon::now()->subDays(6)->format('d/m/Y'),
                'amount' => 1250.00,
                'reference' => 'DEP' . Carbon::now()->subDays(5)->format('Ymd') . '001'
            ],
            [
                'date' => Carbon::now()->subDays(3)->format('Y-m-d'),
                'description' => 'Dépôt - Paiement client',
                'amount' => 850.50,
                'reference' => 'DEP' . Carbon::now()->subDays(3)->format('Ymd') . '002'
            ],
            [
                'date' => Carbon::now()->subDays(2)->format('Y-m-d'),
                'description' => 'Frais bancaires',
                'amount' => -15.00,
                'reference' => 'FRAIS' . Carbon::now()->subDays(2)->format('Ymd')
            ],
            [
                'date' => Carbon::now()->subDays(1)->format('Y-m-d'),
                'description' => 'Dépôt - Vente en ligne',
                'amount' => 420.75,
                'reference' => 'DEP' . Carbon::now()->subDays(1)->format('Ymd') . '003'
            ]
        ];
    }

    /**
     * Identifie les écarts entre les versements et le relevé bancaire
     */
    private function findDiscrepancies($deposits, $statementRecords)
    {
        $discrepancies = [];
        
        // Vérifier les versements manquants dans le relevé
        foreach ($deposits as $deposit) {
            $found = false;
            foreach ($statementRecords as $record) {
                if (abs($record['amount'] - $deposit->amount) < 0.01 && 
                    $record['date'] == $deposit->deposit_date->format('Y-m-d')) {
                    $found = true;
                    break;
                }
            }
            
            if (!$found) {
                $discrepancies[] = [
                    'type' => 'missing_in_statement',
                    'date' => $deposit->deposit_date,
                    'amount' => $deposit->amount,
                    'description' => $deposit->description,
                    'reference' => $deposit->reference
                ];
            }
        }
        
        // Vérifier les transactions du relevé sans versement correspondant
        foreach ($statementRecords as $record) {
            if ($record['amount'] > 0) { // On ne vérifie que les dépôts
                $found = false;
                foreach ($deposits as $deposit) {
                    if (abs($record['amount'] - $deposit->amount) < 0.01 && 
                        $record['date'] == $deposit->deposit_date->format('Y-m-d')) {
                        $found = true;
                        break;
                    }
                }
                
                if (!$found) {
                    $discrepancies[] = [
                        'type' => 'missing_in_deposits',
                        'date' => $record['date'],
                        'amount' => $record['amount'],
                        'description' => $record['description'],
                        'reference' => $record['reference']
                    ];
                }
            }
        }
        
        return $discrepancies;
    }

    public function history($accountId)
    {
        $account = BankAccount::findOrFail($accountId);
        $reconciliations = DB::table('bank_reconciliations')
            ->where('bank_account_id', $accountId)
            ->orderBy('statement_date', 'desc')
            ->paginate(10);
            
        return view('banking.reconciliation.history', compact('account', 'reconciliations'));
    }
}