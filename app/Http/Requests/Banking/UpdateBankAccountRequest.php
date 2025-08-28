<?php

namespace App\Http\Requests\Banking;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class UpdateBankAccountRequest extends FormRequest
{
    /**
     * Détermine si l'utilisateur est autorisé à effectuer cette requête.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        // Mettez ici votre logique d'autorisation, par exemple :
        // return auth()->user()->can('update', $this->route('bankAccount'));
        return true;
    }

    /**
     * Obtient les règles de validation qui s'appliquent à la requête.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        // On récupère l'ID du compte bancaire depuis la route
        $bankAccountId = $this->route('bank_account')->id;

        return [
            'bank_name' => ['required', 'string', 'max:255'],
            'account_name' => ['required', 'string', 'max:255'],
            'account_number' => [
                'required',
                'string',
                'max:255',
                Rule::unique('bank_accounts')->ignore($bankAccountId),
            ],
            'account_type' => ['required', 'string', 'in:checking,savings,business'],
            'initial_balance' => 'nullable|numeric|min:0',
            'currency' => ['required', 'string', 'max:3'],
            'contact_number' => ['nullable', 'string', 'max:20'],
            'bank_address' => ['nullable', 'string', 'max:500'],
            'notes' => ['nullable', 'string'],
            'is_active' => ['sometimes', 'boolean'],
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
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json(['errors' => $validator->errors()], Response::HTTP_UNPROCESSABLE_ENTITY));
    }
}