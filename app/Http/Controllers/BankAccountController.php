<?php

namespace App\Http\Controllers;

use App\Http\Requests\Banking\StoreBankAccountRequest;
use App\Http\Requests\Banking\UpdateBankAccountRequest;
use App\Models\BankAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BankAccountController extends Controller
{
    public function index(Request $request)
    {
        $query = BankAccount::query();

        // Apply filters based on request parameters
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('account_name', 'like', "%{$request->search}%")
                  ->orWhere('bank_name', 'like', "%{$request->search}%")
                  ->orWhere('account_number', 'like', "%{$request->search}%");
            });
        }

        if ($request->filled('account_type')) {
            $query->where('account_type', $request->account_type);
        }

        if ($request->has('status') && $request->status !== '') {
            $query->where('is_active', $request->status);
        }

        if ($request->filled('currency')) {
            $query->where('currency', $request->currency);
        }

        // Calculate total balance of active accounts based on the current filter
        $totalBalance = (clone $query)->where('is_active', true)->sum('current_balance');

        // Apply sorting
        $sort = $request->get('sort', 'is_active');
        $direction = $request->get('direction', 'desc');
        $query->orderBy($sort, $direction);

        if ($sort !== 'is_active') {
            $query->orderBy('is_active', 'desc');
        }
        $query->orderBy('bank_name', 'asc');

        $accounts = $query->withCount('deposits')->paginate(15)->withQueryString();

        return view('banking.accounts.index', compact('accounts', 'totalBalance'));
    }

    public function create()
    {
        return view('banking.accounts.create');
    }

    public function store(StoreBankAccountRequest $request)
    {
        try {
            DB::beginTransaction();

            $validated = $request->validated();
            $validated['current_balance'] = $validated['initial_balance'];
            $validated['is_active'] = true;

            BankAccount::create($validated);

            DB::commit();

            return redirect()->route('banking.accounts.index')
                ->with('success', 'Compte bancaire créé avec succès.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur lors de la création du compte bancaire: ' . $e->getMessage(), ['exception' => $e]);
            return back()->with('error', 'Erreur lors de la création du compte.')->withInput();
        }
    }

    public function show(BankAccount $bankAccount)
    {
        $bankAccount->load(['deposits' => function($query) {
            $query->orderBy('deposit_date', 'desc');
        }]);

        $recentDeposits = $bankAccount->deposits->take(10);
        $depositStats = $bankAccount->deposits()
            ->selectRaw('COUNT(*) as total_deposits, SUM(amount) as total_amount, AVG(amount) as average_amount')
            ->where('status', 'verified')
            ->first();

        return view('banking.accounts.show', compact('bankAccount', 'recentDeposits', 'depositStats'));
    }

    public function edit(BankAccount $bankAccount)
    {
        return view('banking.accounts.edit', compact('bankAccount'));
    }

    public function update(UpdateBankAccountRequest $request, BankAccount $bankAccount)
    {
        try {
            DB::beginTransaction();

            $bankAccount->update($request->validated());

            DB::commit();

            return redirect()->route('banking.accounts.index')
                ->with('success', 'Compte bancaire mis à jour avec succès.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Erreur lors de la mise à jour du compte #{$bankAccount->id}: " . $e->getMessage(), ['exception' => $e]);
            return back()->with('error', 'Erreur lors de la mise à jour.')->withInput();
        }
    }

    public function destroy(BankAccount $bankAccount)
    {
        // Vérifier s'il y a des versements associés
        if ($bankAccount->deposits()->exists()) {
            return redirect()->route('banking.accounts.index')
                ->with('error', 'Impossible de supprimer ce compte car il a des versements associés.');
        }

        try {
            DB::beginTransaction();

            $bankAccount->delete();

            DB::commit();

            return redirect()->route('banking.accounts.index')
                ->with('success', 'Compte bancaire supprimé avec succès.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Erreur lors de la suppression du compte #{$bankAccount->id}: " . $e->getMessage(), ['exception' => $e]);
            return back()->with('error', 'Erreur lors de la suppression.');
        }
    }

    public function toggleStatus(BankAccount $bankAccount)
    {
        try {
            DB::beginTransaction();

            $bankAccount->is_active = !$bankAccount->is_active;
            $bankAccount->save();

            DB::commit();

            return redirect()->route('banking.accounts.index')
                ->with('success', 'Statut du compte mis à jour avec succès.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Erreur lors du changement de statut du compte #{$bankAccount->id}: " . $e->getMessage(), ['exception' => $e]);
            return back()->with('error', 'Erreur lors du changement de statut.');
        }
    }
}