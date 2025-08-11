<?php

namespace App\Http\Requests;

use App\Models\Sale;
use App\Models\SaleReturn;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreSaleReturnRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // For now, allow any authenticated user. You could implement more
        // specific authorization logic here using policies if needed.
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'sale_id' => ['required', 'integer', 'exists:sales,id'],
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity_returned' => ['required', 'integer', 'min:1'],
            'reason' => ['required', 'string', 'max:500'],
            'refund_amount' => ['required', 'numeric', 'min:0'],
        ];
    }

    /**
     * Configure the validator instance with additional checks.
     */
    public function after(Validator $validator): void
    {
        $validator->after(function ($validator) {
            // If initial validation fails, don't proceed with these complex checks.
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $sale = Sale::with('items')->find($this->input('sale_id'));

            $saleItem = $sale->items->where('product_id', $this->input('product_id'))->first();

            if (!$saleItem) {
                $validator->errors()->add('product_id', 'Ce produit ne fait pas partie de cette vente.');
                return;
            }

            // Check if the return quantity exceeds the quantity sold, considering previous returns.
            $alreadyReturned = SaleReturn::where('sale_id', $this->input('sale_id'))
                ->where('product_id', $this->input('product_id'))
                ->where('status', '!=', 'rejected') // Don't count rejected returns
                ->sum('quantity_returned');

            $quantityReturned = (int) $this->input('quantity_returned');
            $quantitySold = $saleItem->quantity;

            if (($alreadyReturned + $quantityReturned) > $quantitySold) {
                $remaining = $quantitySold - $alreadyReturned;
                $validator->errors()->add(
                    'quantity_returned',
                    "La quantité retournée est trop élevée. Il ne reste que {$remaining} unité(s) retournable(s) pour ce produit."
                );
            }
        });
    }

    /**
     * Get the custom validation messages.
     */
    public function messages(): array
    {
        return [
            'sale_id.required' => 'Le numéro de vente est obligatoire.',
            'quantity_returned.min' => 'La quantité retournée doit être d\'au moins 1.',
            'reason.required' => 'Le motif du retour est obligatoire.',
        ];
    }
}