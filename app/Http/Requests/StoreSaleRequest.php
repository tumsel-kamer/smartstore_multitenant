<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Product;

class StoreSaleRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
{
    return [
        'items' => 'required|array|min:1',
        'items.*' => 'required|array',
        
        'items.*.product_id' => 'required|integer|exists:products,id',
        'items.*.quantity' => 'required|integer|min:1',
        'items.*.unit_price' => 'required|numeric|min:0.01',
        'customer_id' => 'nullable|exists:customers,id',
        'sale_date' => 'nullable|date',
        'status' => 'nullable|string',
        'discount_percentage' => 'nullable|numeric|min:0|max:100',
        'tax_percentage' => 'nullable|numeric|min:0|max:30',
        'apply_tax' => 'nullable|boolean',
        'notes' => 'nullable|string|max:1000',
        ];
    }

    public function messages()
    {
        return [
            'items.required' => 'Au moins un produit est requis.',
            'items.array' => 'Format de données invalide pour les produits.',
            'items.min' => 'Au moins un produit est requis.',
            
            'items.*.required' => 'Données de produit manquantes.',
            'items.*.array' => 'Format de données invalide pour un produit.',
            
            'items.*.product_id.required' => 'L\'ID du produit est requis.',
            'items.*.product_id.integer' => 'L\'ID du produit doit être un nombre entier.',
            'items.*.product_id.exists' => 'Le produit sélectionné n\'existe pas.',
            
            'items.*.quantity.required' => 'La quantité est requise.',
            'items.*.quantity.integer' => 'La quantité doit être un nombre entier.',
            'items.*.quantity.min' => 'La quantité doit être au moins 1.',
            
            'items.*.unit_price.required' => 'Le prix unitaire est requis.',
            'items.*.unit_price.numeric' => 'Le prix unitaire doit être un nombre.',
            'items.*.unit_price.min' => 'Le prix unitaire doit être supérieur à zéro.',

            'customer_id.exists' => 'Le client sélectionné n\'existe pas.',
            'discount_percentage.numeric' => 'La remise doit être un nombre.',
            'discount_percentage.min' => 'La remise ne peut pas être négative.',
            'discount_percentage.max' => 'La remise ne peut pas dépasser 100%.',
        ];
    }

    protected function prepareForValidation()
    {
        $items = $this->input('items', []);
        
        // S'assurer que $items est un tableau
        if (!is_array($items)) {
            $items = [];
        }
        
        // Nettoyer et normaliser les données
        $cleanedItems = [];
        
        foreach ($items as $item) {
            if (!is_array($item)) {
                continue;
            }
            
            // Vérifier que les champs essentiels sont présents
            if (!isset($item['product_id']) || !isset($item['quantity'])) {
                continue;
            }
                      
            // S'assurer que les valeurs numériques sont correctes
            $item['product_id'] = (int) $item['product_id'];
            $item['quantity'] = (int) $item['quantity'];
            
            if (isset($item['unit_price'])) {
                $item['unit_price'] = (float) $item['unit_price'];
            }
            
            $cleanedItems[] = $item;
        }
        
        // Réindexer le tableau
        $cleanedItems = array_values($cleanedItems);
        
        $this->merge([
            'items' => $cleanedItems
        ]);
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $items = $this->input('items', []);
            
            if (!is_array($items)) {
                $validator->errors()->add('items', 'Format de données invalide.');
                return;
            }
            
            foreach ($items as $index => $item) {
                if (!is_array($item)) {
                    continue;
                }
                
                if (!isset($item['product_id']) || !isset($item['quantity'])) {
                    $validator->errors()->add(
                        "items.{$index}",
                        'Données incomplètes pour ce produit.'
                    );
                    continue;
                }

                // Vérifier le stock
                try {
                    $product = Product::find($item['product_id']);
                    
                    if (!$product) {
                        $validator->errors()->add(
                            "items.{$index}.product_id",
                            "Le produit sélectionné n'existe pas."
                        );
                        continue;
                    }
                    
                    if ($product->quantity < $item['quantity']) {
                        $validator->errors()->add(
                            "items.{$index}.quantity",
                            "Stock insuffisant pour {$product->name}. Stock disponible: {$product->quantity}"
                        );
                    }
                    
                    // Vérifier que le produit est disponible
                    if (isset($product->is_available) && !$product->is_available) {
                        $validator->errors()->add(
                            "items.{$index}.product_id",
                            "Le produit {$product->name} n'est pas disponible à la vente."
                        );
                    }
                    
                } catch (\Exception $e) {
                    $validator->errors()->add(
                        "items.{$index}.product_id",
                        "Erreur lors de la vérification du produit."
                    );
                }

                // Vérifier que le prix unitaire n'est pas zéro
                $price = isset($item['unit_price']) ? (float) $item['unit_price'] : 0;
                if ($price <= 0) {
                    $validator->errors()->add(
                        "items.{$index}.unit_price",
                        "Le prix unitaire doit être supérieur à zéro."
                    );
                }
            }
        });
    }
}