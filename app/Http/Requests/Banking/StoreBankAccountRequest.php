<?php

namespace App\Http\Requests\Banking;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreBankAccountRequest extends FormRequest
{
    /**
     * Détermine si l'utilisateur est autorisé à effectuer cette requête.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        // Mettez ici votre logique d'autorisation si nécessaire (ex: vérifier un rôle ou une permission)
        return true;
    }

    /**
     * Obtient les règles de validation qui s'appliquent à la requête.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'bank_name' => 'required|string|max:255',
            'account_name' => 'required|string|max:255',
            'account_number' => 'required|string|max:255|unique:bank_accounts,account_number',
            'initial_balance' => 'nullable|numeric|min:0',
            'currency' => 'required|string|max:3',
            'notes' => 'nullable|string',
        ];
    }

    /**
     * Obtient les messages d'erreur personnalisés pour les règles de validation.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'bank_name.required' => 'Le nom de la banque est requis.',
            'account_name.required' => 'Le nom du compte est requis.',
            'account_number.required' => 'Le numéro de compte est requis.',
            'account_number.unique' => 'Ce numéro de compte est déjà utilisé.',
            'currency.required' => 'La devise est requise.',
            'currency.max' => 'La devise ne doit pas dépasser 3 caractères.',
            'initial_balance.numeric' => 'Le solde initial doit être un nombre.',
        ];
    }

    /**
     * Gère une tentative de validation échouée pour les requêtes API.
     */
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'errors' => $validator->errors()
        ], Response::HTTP_UNPROCESSABLE_ENTITY));
    }
}