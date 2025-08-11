<?php

namespace App\Http\Requests;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreSaleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Allow any authenticated user to create a sale.
        // You can add more specific authorization logic here if needed.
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
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.price' => ['required', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Get the custom validation messages.
     */
    public function messages(): array
    {
        return [
            'items.required' => 'Vous devez ajouter au moins un produit à la vente.',
            'items.*.product_id.required' => 'Un produit est manquant dans la liste.',
            'items.*.quantity.min' => 'La quantité pour chaque produit doit être d\'au moins 1.',
        ];
    }

    /**
     * Configure the validator instance with additional checks after initial validation.
     */
    public function after(Validator $validator): void
    {
        $validator->after(function ($validator) {
            // If initial validation fails, don't proceed with stock checks.
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $items = $this->input('items', []);
            $productIds = array_column($items, 'product_id');

            // Fetch all products at once to check stock efficiently.
            $products = Product::find($productIds)->keyBy('id');

            foreach ($items as $index => $item) {
                $product = $products->get($item['product_id']);

                if ($product && $product->quantity < $item['quantity']) {
                    $validator->errors()->add(
                        "items.{$index}.quantity",
                        "Stock insuffisant pour {$product->name}. Disponible: {$product->quantity}."
                    );
                }
            }
        });
    }
}