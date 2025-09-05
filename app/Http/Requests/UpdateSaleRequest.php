<?php

namespace App\Http\Requests;

use App\Enums\SaleStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSaleRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Assuming the user must be authenticated to update a sale.
        // Add more specific authorization logic if needed (e.g., check ownership or permissions).
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'customer_id'         => 'nullable|exists:customers,id',
            'sale_date'           => 'required|date',
            'status'              => ['required', Rule::in(array_column(SaleStatus::cases(), 'value'))],
            'discount_percentage' => 'nullable|numeric|min:0|max:100',
            'tax_percentage'      => 'nullable|numeric|min:0|max:100',
            'notes'               => 'nullable|string|max:1000',
            'items'               => 'required|array|min:1',
            'items.*.product_id'  => 'required|integer|exists:products,id',
            'items.*.quantity'    => 'required|integer|min:1',
            'items.*.unit_price'  => 'required|numeric|min:0',
        ];
    }
}
