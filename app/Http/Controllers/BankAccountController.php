<?php

namespace App\Http\Controllers;

use App\Models\BankAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BankAccountController extends Controller
{
    public function index()
    {
        $accounts = BankAccount::withCount('deposits')
            ->orderBy('is_active', 'desc')
            ->orderBy('bank_name')
            ->paginate(15);
            
        $totalBalance = BankAccount::where('is_active', true)->sum('current_balance');
        
        return view('banking.accounts.index', compact('accounts', 'totalBalance'));
    }

    public function create()
    {
        return view('banking.accounts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'bank_name' => 'required|string|max:100',
            'account_number' => 'required|string|max:50|unique:bank_accounts',
            'account_type' => 'required|in:checking,savings,business',
            'currency' => 'required|string|size:3',
            'opening_balance' => 'required|numeric|min:0',
            'contact_number' => 'nullable|string|max:20',
            'bank_address' => 'nullable|string|max:500'
        ]);

        try {
            DB::beginTransaction();
            
            $validated['current_balance'] = $validated['opening_balance'];
            $validated['is_active'] = true;
            
            BankAccount::create($validated);
            
            DB::commit();
            
            return redirect()->route('banking.accounts.index')
                ->with('success', 'Compte bancaire créé avec succès.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erreur lors de la création du compte: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $account = BankAccount::with(['deposits' => function($query) {
            $query->orderBy('deposit_date', 'desc');
        }])->findOrFail($id);
        
        $recentDeposits = $account->deposits()->take(10)->get();
        $depositStats = $account->deposits()
            ->selectRaw('COUNT(*) as total_deposits, SUM(amount) as total_amount, AVG(amount) as average_amount')
            ->where('status', 'verified')
            ->first();
            
        return view('banking.accounts.show', compact('account', 'recentDeposits', 'depositStats'));
    }

    public function edit($id)
    {
        $account = BankAccount::findOrFail($id);
        return view('banking.accounts.edit', compact('account'));
    }

    public function update(Request $request, $id)
    {
        $account = BankAccount::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'bank_name' => 'required|string|max:100',
            'account_number' => 'required|string|max:50|unique:bank_accounts,account_number,' . $id,
            'account_type' => 'required|in:checking,savings,business',
            'currency' => 'required|string|size:3',
            'contact_number' => 'nullable|string|max:20',
            'bank_address' => 'nullable|string|max:500',
            'is_active' => 'boolean'
        ]);

        try {
            DB::beginTransaction();
            
            $account->update($validated);
            
            DB::commit();
            
            return redirect()->route('banking.accounts.index')
                ->with('success', 'Compte bancaire mis à jour avec succès.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erreur lors de la mise à jour: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $account = BankAccount::findOrFail($id);
        
        // Vérifier s'il y a des versements associés
        if ($account->deposits()->count() > 0) {
            return redirect()->route('banking.accounts.index')
                ->with('error', 'Impossible de supprimer ce compte car il a des versements associés.');
        }
        
        try {
            DB::beginTransaction();
            
            $account->delete();
            
            DB::commit();
            
            return redirect()->route('banking.accounts.index')
                ->with('success', 'Compte bancaire supprimé avec succès.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erreur lors de la suppression: ' . $e->getMessage());
        }
    }

    public function toggleStatus($id)
    {
        $account = BankAccount::findOrFail($id);
        
        try {
            DB::beginTransaction();
            
            $account->is_active = !$account->is_active;
            $account->save();
            
            DB::commit();
            
            return redirect()->route('banking.accounts.index')
                ->with('success', 'Statut du compte mis à jour avec succès.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erreur lors du changement de statut: ' . $e->getMessage());
        }
    }
}