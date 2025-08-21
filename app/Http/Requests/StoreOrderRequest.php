<?php

namespace App\Http\Requests;

use App\Models\Product;
use App\Enums\OrderStatusEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;
use Illuminate\Support\Facades\Log;


class StoreOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        if (!$this->user()) {
            Log::warning('Tentative non autorisée d\'accès à StoreOrderRequest');
            return false;
        }
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'customer_id' => ['required', 'integer', 'exists:customers,id'],
            'total_amount' => ['required', 'numeric', 'min:0', 'decimal:0,2'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'status' => [
                'nullable', 
                'string', 
                Rule::in(array_column(OrderStatusEnum::cases(), 'value')) // Correction ici
            ],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => [
                'required', 
                'integer', 
                'exists:products,id',
                function ($attribute, $value, $fail) {
                    if (!Product::where('id', $value)->where('is_active', true)->exists()) {
                        $fail('Le produit sélectionné n\'est pas disponible.');
                    }
                }
            ],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:100'],
            'items.*.price' => ['required', 'numeric', 'min:0'],
            'items.*.discount' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ];
    }

    /**
     * Get the custom validation messages.
     */
    public function messages(): array
    {
        return [
            'customer_id.required' => 'La sélection d\'un client est obligatoire.',
            'total_amount.required' => 'Le montant total est requis.',
            'total_amount.min' => 'Le montant total ne peut pas être négatif.',
            'items.required' => 'Vous devez ajouter au moins un produit à la commande.',
            'items.*.product_id.required' => 'Un produit est manquant dans la liste.',
            'items.*.product_id.exists' => 'Un des produits sélectionnés n\'existe pas.',
            'items.*.quantity.min' => 'La quantité pour chaque produit doit être d\'au moins 1.',
            'items.*.quantity.max' => 'La quantité pour chaque produit ne peut pas dépasser 100.',
            'items.*.price.required' => 'Le prix est requis pour chaque produit.',
            'items.*.price.min' => 'Le prix ne peut pas être négatif.',
        ];
    }

    /**
     * Configure the validator instance with additional checks.
     */
    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                // Vérification du stock
                $items = $this->input('items', []);
                $products = Product::whereIn('id', array_column($items, 'product_id'))
                    ->get()
                    ->keyBy('id');

                foreach ($items as $index => $item) {
                    $product = $products->get($item['product_id']);

                    if (!$product) continue;

                    if ($product->quantity < $item['quantity']) {
                        $validator->errors()->add(
                            "items.{$index}.quantity",
                            "Stock insuffisant pour {$product->name}. Disponible: {$product->quantity}"
                        );
                    }

                    // BUG FIX: The 'min_price' attribute does not exist on the Product model.
                    // This check ensures the code doesn't fail silently. For this validation to work,
                    // you must add a 'min_price' column to the 'products' table and model.
                    if (isset($product->min_price) && $item['price'] < $product->min_price) {
                        $validator->errors()->add(
                            "items.{$index}.price",
                            "Le prix ne peut pas être inférieur au prix minimum (".number_format($product->min_price, 2, ',', ' ')." XAF)"
                        );
                    }
                }

                // Validation du montant total
                $calculatedTotal = collect($items)->sum(function ($item) {
                    return ($item['price'] * $item['quantity']) * (1 - ($item['discount'] ?? 0) / 100);
                });

                if (abs($calculatedTotal - $this->total_amount) > 0.01) {
                    $validator->errors()->add(
                        'total_amount',
                        "Le montant total ne correspond pas à la somme des articles. Montant calculé: ".number_format($calculatedTotal, 2, ',', ' ')." XAF"
                    );
                }
            }
        ];
    } 
}