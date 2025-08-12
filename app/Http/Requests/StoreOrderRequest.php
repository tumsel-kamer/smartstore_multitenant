<?php

namespace App\Http\Requests;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Assuming any authenticated user can create an order.
        // Adjust the logic here for specific roles if needed.
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'notes' => ['nullable', 'string', 'max:1000'],
            'status' => ['nullable', 'string', Rule::in(['pending', 'processing', 'completed', 'cancelled'])],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.price' => ['required', 'numeric', 'min:0'],
        ];
    }

    /**
     * Get the custom validation messages.
     */
    public function messages(): array
    {
        return [
            'items.required' => 'Vous devez ajouter au moins un produit à la commande.',
            'items.*.product_id.required' => 'Un produit est manquant dans la liste.',
            'items.*.quantity.min' => 'La quantité pour chaque produit doit être d\'au moins 1.',
            'items.*.price.required' => 'Le prix est requis pour chaque produit.',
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