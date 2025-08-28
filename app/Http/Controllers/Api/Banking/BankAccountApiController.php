<?php

namespace App\Http\Controllers\Api\Banking;

use App\Http\Controllers\Controller;
use App\Http\Requests\Banking\StoreBankAccountRequest;
use App\Http\Requests\Banking\UpdateBankAccountRequest;
use App\Models\BankAccount;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class BankAccountApiController extends Controller
{
    /**
     * Affiche une liste des comptes bancaires.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(): JsonResponse
    {
        // Pour de meilleures performances sur de grandes listes, la pagination est recommandée.
        $accounts = BankAccount::latest()->paginate();
        return response()->json($accounts);
    }

    /**
     * Enregistre un nouveau compte bancaire.
     *
     * @param  \App\Http\Requests\Banking\StoreBankAccountRequest  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreBankAccountRequest $request): JsonResponse
    {
        $account = BankAccount::create($request->validated());
        return response()->json($account, Response::HTTP_CREATED);
    }

    /**
     * Affiche le compte bancaire spécifié.
     *
     * @param  \App\Models\BankAccount  $bankAccount
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(BankAccount $bankAccount): JsonResponse
    {
        return response()->json($bankAccount);
    }

    /**
     * Met à jour le compte bancaire spécifié.
     *
     * @param  \App\Http\Requests\Banking\UpdateBankAccountRequest  $request
     * @param  \App\Models\BankAccount  $bankAccount
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateBankAccountRequest $request, BankAccount $bankAccount): JsonResponse
    {
        $bankAccount->update($request->validated());
        return response()->json($bankAccount);
    }

    /**
     * Supprime le compte bancaire spécifié.
     *
     * @param  \App\Models\BankAccount  $bankAccount
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(BankAccount $bankAccount): JsonResponse
    {
        $bankAccount->delete();
        return response()->json(['message' => 'Compte bancaire supprimé avec succès.']);
    }
}
