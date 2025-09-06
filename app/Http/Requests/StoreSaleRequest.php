<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Product;

class StoreSaleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'customer_id' => 'nullable|exists:customers,id',
            'payment_method' => 'required|string|in:cash,card,check,transfer,mobile_money,crypto',
            'notes' => 'nullable|string|max:1000',
            
            // Montants calculés
            'subtotal_amount' => 'required|numeric|min:0',
            'tax_amount' => 'required|numeric|min:0',
            'total_amount' => 'required|numeric|min:0',
            'discount_amount' => 'nullable|numeric|min:0',
            
            // Articles de vente
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.total_price' => 'required|numeric|min:0',
        ];
    }

    /**
     * Get custom messages for validation errors.
     */
    public function messages(): array
    {
        return [
            'customer_id.exists' => 'Le client sélectionné n\'existe pas.',
            'payment_method.required' => 'Le mode de paiement est obligatoire.',
            'payment_method.in' => 'Le mode de paiement sélectionné n\'est pas valide.',
            
            'subtotal_amount.required' => 'Le sous-total est obligatoire.',
            'subtotal_amount.numeric' => 'Le sous-total doit être un nombre.',
            'subtotal_amount.min' => 'Le sous-total doit être positif.',
            
            'tax_amount.required' => 'Le montant de la TVA est obligatoire.',
            'tax_amount.numeric' => 'Le montant de la TVA doit être un nombre.',
            'tax_amount.min' => 'Le montant de la TVA doit être positif ou nul.',
            
            'total_amount.required' => 'Le montant total est obligatoire.',
            'total_amount.numeric' => 'Le montant total doit être un nombre.',
            'total_amount.min' => 'Le montant total doit être positif.',
            
            'discount_amount.numeric' => 'Le montant de la remise doit être un nombre.',
            'discount_amount.min' => 'Le montant de la remise doit être positif ou nul.',
            
            'items.required' => 'Au moins un article est requis.',
            'items.array' => 'Les articles doivent être sous forme de tableau.',
            'items.min' => 'Au moins un article est requis.',
            
            'items.*.product_id.required' => 'L\'identifiant du produit est obligatoire.',
            'items.*.product_id.exists' => 'Le produit sélectionné n\'existe pas.',
            
            'items.*.quantity.required' => 'La quantité est obligatoire.',
            'items.*.quantity.integer' => 'La quantité doit être un nombre entier.',
            'items.*.quantity.min' => 'La quantité doit être d\'au moins 1.',
            
            'items.*.unit_price.required' => 'Le prix unitaire est obligatoire.',
            'items.*.unit_price.numeric' => 'Le prix unitaire doit être un nombre.',
            'items.*.unit_price.min' => 'Le prix unitaire doit être positif ou nul.',
            
            'items.*.total_price.required' => 'Le prix total de l\'article est obligatoire.',
            'items.*.total_price.numeric' => 'Le prix total de l\'article doit être un nombre.',
            'items.*.total_price.min' => 'Le prix total de l\'article doit être positif ou nul.',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // Vérifier la cohérence des montants
            $this->validateAmounts($validator);
            
            // Vérifier les stocks
            $this->validateStock($validator);
            
            // Vérifier la cohérence des totaux d'articles
            $this->validateItemTotals($validator);
        });
    }

    /**
     * Valider la cohérence des montants.
     */
    private function validateAmounts($validator)
    {
        $subtotal = floatval($this->input('subtotal_amount', 0));
        $taxAmount = floatval($this->input('tax_amount', 0));
        $discountAmount = floatval($this->input('discount_amount', 0));
        $total = floatval($this->input('total_amount', 0));
        
        // Calcul attendu : (sous-total - remise) + TVA = total
        $expectedTotal = ($subtotal - $discountAmount) + $taxAmount;
        $tolerance = 0.01; // Tolérance de 1 centime pour les erreurs d'arrondi
        
        if (abs($total - $expectedTotal) > $tolerance) {
            $validator->errors()->add('total_amount', 
                'Le montant total ne correspond pas au calcul (sous-total - remise + TVA). ' .
                'Attendu: ' . number_format($expectedTotal, 2) . ', reçu: ' . number_format($total, 2)
            );
        }
        
        // Vérifier que la remise ne dépasse pas le sous-total
        if ($discountAmount > $subtotal) {
            $validator->errors()->add('discount_amount', 
                'La remise ne peut pas dépasser le sous-total.'
            );
        }
    }

    /**
     * Valider les stocks disponibles.
     */
    private function validateStock($validator)
    {
        $items = $this->input('items', []);
        
        foreach ($items as $index => $item) {
            if (!isset($item['product_id']) || !isset($item['quantity'])) {
                continue;
            }
            
            $product = Product::find($item['product_id']);
            if (!$product) {
                continue; // Déjà géré par la validation exists
            }
            
            $requestedQuantity = intval($item['quantity']);
            $availableStock = intval($product->quantity);
            
            if ($requestedQuantity > $availableStock) {
                $validator->errors()->add(
                    "items.{$index}.quantity",
                    "Stock insuffisant pour {$product->name}. Stock disponible: {$availableStock}, demandé: {$requestedQuantity}."
                );
            }
        }
    }

    /**
     * Valider la cohérence des totaux d'articles.
     */
    private function validateItemTotals($validator)
    {
        $items = $this->input('items', []);
        $calculatedSubtotal = 0;
        
        foreach ($items as $index => $item) {
            if (!isset($item['unit_price']) || !isset($item['quantity']) || !isset($item['total_price'])) {
                continue;
            }
            
            $unitPrice = floatval($item['unit_price']);
            $quantity = intval($item['quantity']);
            $totalPrice = floatval($item['total_price']);
            
            $expectedTotal = $unitPrice * $quantity;
            $tolerance = 0.01; // Tolérance de 1 centime
            
            if (abs($totalPrice - $expectedTotal) > $tolerance) {
                $validator->errors()->add(
                    "items.{$index}.total_price",
                    "Le prix total de l'article ne correspond pas au calcul (prix unitaire × quantité). " .
                    "Attendu: " . number_format($expectedTotal, 2) . ", reçu: " . number_format($totalPrice, 2)
                );
            }
            
            $calculatedSubtotal += $totalPrice;
        }
        
        // Vérifier que le sous-total correspond à la somme des articles
        $requestedSubtotal = floatval($this->input('subtotal_amount', 0));
        $tolerance = 0.01;
        
        if (abs($requestedSubtotal - $calculatedSubtotal) > $tolerance) {
            $validator->errors()->add('subtotal_amount',
                "Le sous-total ne correspond pas à la somme des articles. " .
                "Calculé: " . number_format($calculatedSubtotal, 2) . ", reçu: " . number_format($requestedSubtotal, 2)
            );
        }
    }

    /**
     * Préparer les données pour la validation.
     */
    protected function prepareForValidation()
    {
        // S'assurer que les valeurs numériques sont bien formatées
        $data = $this->all();
        
        // Nettoyer les montants principaux
        foreach (['subtotal_amount', 'tax_amount', 'total_amount', 'discount_amount'] as $field) {
            if (isset($data[$field])) {
                $data[$field] = $this->cleanNumericValue($data[$field]);
            }
        }
        
        // Nettoyer les montants des articles
        if (isset($data['items']) && is_array($data['items'])) {
            foreach ($data['items'] as $index => $item) {
                if (isset($item['unit_price'])) {
                    $data['items'][$index]['unit_price'] = $this->cleanNumericValue($item['unit_price']);
                }
                if (isset($item['total_price'])) {
                    $data['items'][$index]['total_price'] = $this->cleanNumericValue($item['total_price']);
                }
                if (isset($item['quantity'])) {
                    $data['items'][$index]['quantity'] = intval($item['quantity']);
                }
            }
        }
        
        $this->replace($data);
    }

    /**
     * Nettoyer une valeur numérique.
     */
    private function cleanNumericValue($value)
    {
        if (is_string($value)) {
            // Supprimer les espaces et remplacer les virgules par des points
            $value = str_replace([' ', ','], ['', '.'], $value);
        }
        
        return floatval($value);
    }
}