<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBulkInventoryAdjustmentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Adjust authorization logic as needed
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'adjustments' => 'required|array|min:1',
            'adjustments.*.product_id' => 'required|integer|exists:products,id',
            'adjustments.*.quantity_change' => 'required|integer|not_in:0',
            'adjustments.*.type' => 'required|string|max:50',
            'adjustments.*.reason' => 'nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'adjustments.required' => 'Vous devez ajouter au moins un produit pour l\'ajustement.',
            'adjustments.*.product_id.required' => 'Une erreur est survenue (ID produit manquant).',
            'adjustments.*.quantity_change.required' => 'La variation de quantité est requise pour chaque produit.',
            'adjustments.*.quantity_change.not_in' => 'La variation de quantité ne peut pas être zéro.',
            'adjustments.*.type.required' => 'Le type d\'ajustement est requis pour chaque produit.',
        ];
    }
}