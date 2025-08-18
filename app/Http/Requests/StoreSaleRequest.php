<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Log;
use App\Models\Product;

class StoreSaleRequest extends FormRequest
{
    public function authorize()
    {
        return true; // ou votre logique d'autorisation
    }

    public function rules()
    {
        return [
            // Validation du tableau d'items
            'items' => 'required|array|min:1',
            'items.*' => 'required|array', // Chaque item doit être un tableau
            
            // Validation des champs de chaque item
            'items.*.product_id' => 'required|integer|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            
            // Autres champs
            'customer_id' => 'nullable|exists:customers,id',
            'discount_percentage' => 'nullable|numeric|min:0|max:100',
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
            
            'customer_id.exists' => 'Le client sélectionné n\'existe pas.',
            'discount_percentage.numeric' => 'La remise doit être un nombre.',
            'discount_percentage.min' => 'La remise ne peut pas être négative.',
            'discount_percentage.max' => 'La remise ne peut pas dépasser 100%.',
        ];
    }

    /**
     * Préparer les données pour la validation
     */
    protected function prepareForValidation()
    {
        // Debug: Voir les données brutes reçues
        Log::info('Données brutes reçues:', $this->all());
        
        // Nettoyer les données si nécessaire
        $items = $this->input('items', []);
        
        // Supprimer les items vides
        $items = array_filter($items, function($item) {
            return isset($item['product_id']) && isset($item['quantity']);
        });
        
        // Réindexer le tableau
        $items = array_values($items);
        
        Log::info('Items après nettoyage:', $items);
        
        $this->merge([
            'items' => $items
        ]);
    }

    /**
     * Validation personnalisée après les règles de base
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $items = $this->input('items', []);
            
            foreach ($items as $index => $item) {
                if (!isset($item['product_id']) || !isset($item['quantity'])) {
                    $validator->errors()->add(
                        "items.{$index}",
                        'Données incomplètes pour ce produit.'
                    );
                    continue;
                }

                // Vérifier le stock
                $product = Product::find($item['product_id']);
                if ($product && $product->quantity < $item['quantity']) {
                    $validator->errors()->add(
                        "items.{$index}.quantity",
                        "Stock insuffisant pour {$product->name}. Stock disponible: {$product->quantity}"
                    );
                }
            }
        });
    }
}