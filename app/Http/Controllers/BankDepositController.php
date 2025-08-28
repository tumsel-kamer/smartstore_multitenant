<?php

namespace App\Http\Controllers;

use App\Models\BankDeposit;
use App\Models\BankAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BankDepositController extends Controller
{
    public function index()
    {
        $deposits = BankDeposit::with(['bankAccount', 'depositor'])
            ->orderBy('deposit_date', 'desc')
            ->paginate(20);
            
        return view('banking.deposits.index', compact('deposits'));
    }

    public function create()
    {
        $bankAccounts = BankAccount::where('is_active', true)->get();
        return view('banking.deposits.create', compact('bankAccounts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'bank_account_id' => 'required|exists:bank_accounts,id',
            'amount' => 'required|numeric|min:0.01',
            'deposit_date' => 'required|date',
            'method' => 'required|string|max:50',
            'description' => 'nullable|string|max:500'
        ]);

        try {
            DB::beginTransaction();
            
            $validated['reference'] = 'DEP' . date('YmdHis');
            $validated['deposited_by'] = auth()->id();
            $validated['status'] = 'pending';
            
            $deposit = BankDeposit::create($validated);
            
            // Mettre à jour le solde du compte bancaire
            $bankAccount = BankAccount::find($validated['bank_account_id']);
            $bankAccount->updateBalance($validated['amount'], 'deposit');
            
            DB::commit();
            
            return redirect()->route('banking.deposits.index')
                ->with('success', 'Versement créé avec succès.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erreur lors de la création du versement: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $deposit = BankDeposit::with(['bankAccount', 'depositor', 'verifier'])->findOrFail($id);
        return view('banking.deposits.show', compact('deposit'));
    }

    public function edit($id)
    {
        $deposit = BankDeposit::findOrFail($id);
        $bankAccounts = BankAccount::where('is_active', true)->get();
        
        return view('banking.deposits.edit', compact('deposit', 'bankAccounts'));
    }

    public function update(Request $request, $id)
    {
        $deposit = BankDeposit::findOrFail($id);
        
        $validated = $request->validate([
            'bank_account_id' => 'required|exists:bank_accounts,id',
            'amount' => 'required|numeric|min:0.01',
            'deposit_date' => 'required|date',
            'method' => 'required|string|max:50',
            'description' => 'nullable|string|max:500',
            'status' => 'required|in:pending,verified,rejected'
        ]);

        try {
            DB::beginTransaction();
            
            // Si le montant ou le compte a changé, ajuster les soldes
            if ($deposit->bank_account_id != $validated['bank_account_id'] || 
                $deposit->amount != $validated['amount']) {
                
                // Retirer l'ancien montant de l'ancien compte
                $oldAccount = BankAccount::find($deposit->bank_account_id);
                $oldAccount->updateBalance($deposit->amount, 'withdrawal');
                
                // Ajouter le nouveau montant au nouveau compte
                $newAccount = BankAccount::find($validated['bank_account_id']);
                $newAccount->updateBalance($validated['amount'], 'deposit');
            } elseif ($deposit->amount != $validated['amount']) {
                // Seul le montant a changé
                $difference = $validated['amount'] - $deposit->amount;
                $account = BankAccount::find($validated['bank_account_id']);
                $account->updateBalance($difference, 'deposit');
            }
            
            $deposit->update($validated);
            
            DB::commit();
            
            return redirect()->route('banking.deposits.index')
                ->with('success', 'Versement mis à jour avec succès.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erreur lors de la mise à jour: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $deposit = BankDeposit::findOrFail($id);
        
        try {
            DB::beginTransaction();
            
            // Restaurer le solde du compte
            $bankAccount = BankAccount::find($deposit->bank_account_id);
            $bankAccount->updateBalance($deposit->amount, 'withdrawal');
            
            $deposit->delete();
            
            DB::commit();
            
            return redirect()->route('banking.deposits.index')
                ->with('success', 'Versement supprimé avec succès.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erreur lors de la suppression: ' . $e->getMessage());
        }
    }
}