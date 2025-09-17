<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreQuoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_id' => 'nullable|exists:customers,id',
            'quote_date' => 'required|date',
            'valid_until' => 'nullable|date|after:quote_date',
            'notes' => 'nullable|string|max:1000',
            'terms' => 'nullable|string|max:2000',
            'payment_terms' => 'nullable|string|max:500',
            
            // Montants
            'subtotal_amount' => 'required|numeric|min:0',
            'discount_amount' => 'nullable|numeric|min:0',
            'tax_amount' => 'required|numeric|min:0',
            'total_amount' => 'required|numeric|min:0',
            
            // Articles
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.total_price' => 'required|numeric|min:0',
            'items.*.discount_amount' => 'nullable|numeric|min:0',
            'items.*.discount_percentage' => 'nullable|numeric|min:0|max:100',
            'items.*.description' => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'customer_id.exists' => 'Le client sélectionné n\'existe pas.',
            'quote_date.required' => 'La date du devis est obligatoire.',
            'valid_until.after' => 'La date de validité doit être postérieure à la date du devis.',
            
            'subtotal_amount.required' => 'Le sous-total est obligatoire.',
            'subtotal_amount.numeric' => 'Le sous-total doit être un nombre.',
            'subtotal_amount.min' => 'Le sous-total doit être positif.',
            
            'tax_amount.required' => 'Le montant de la TVA est obligatoire.',
            'total_amount.required' => 'Le montant total est obligatoire.',
            
            'items.required' => 'Au moins un article est requis.',
            'items.min' => 'Au moins un article est requis.',
            
            'items.*.product_id.required' => 'L\'identifiant du produit est obligatoire.',
            'items.*.product_id.exists' => 'Le produit sélectionné n\'existe pas.',
            
            'items.*.quantity.required' => 'La quantité est obligatoire.',
            'items.*.quantity.integer' => 'La quantité doit être un nombre entier.',
            'items.*.quantity.min' => 'La quantité doit être d\'au moins 1.',
            
            'items.*.unit_price.required' => 'Le prix unitaire est obligatoire.',
            'items.*.unit_price.numeric' => 'Le prix unitaire doit être un nombre.',
            
            'items.*.total_price.required' => 'Le prix total de l\'article est obligatoire.',
            'items.*.total_price.numeric' => 'Le prix total de l\'article doit être un nombre.',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $this->validateAmounts($validator);
            $this->validateItemTotals($validator);
        });
    }

    private function validateAmounts($validator)
    {
        $subtotal = floatval($this->input('subtotal_amount', 0));
        $taxAmount = floatval($this->input('tax_amount', 0));
        $discountAmount = floatval($this->input('discount_amount', 0));
        $total = floatval($this->input('total_amount', 0));
        
        $expectedTotal = ($subtotal - $discountAmount) + $taxAmount;
        $tolerance = 0.01;
        
        if (abs($total - $expectedTotal) > $tolerance) {
            $validator->errors()->add('total_amount', 
                'Le montant total ne correspond pas au calcul attendu.'
            );
        }
        
        if ($discountAmount > $subtotal) {
            $validator->errors()->add('discount_amount', 
                'La remise ne peut pas dépasser le sous-total.'
            );
        }
    }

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
            $discountAmount = floatval($item['discount_amount'] ?? 0);
            
            $expectedTotal = ($unitPrice * $quantity) - $discountAmount;
            
            if (abs($totalPrice - $expectedTotal) > 0.01) {
                $validator->errors()->add(
                    "items.{$index}.total_price",
                    "Le prix total de l'article ne correspond pas au calcul attendu."
                );
            }
            
            $calculatedSubtotal += $totalPrice;
        }
        
        $requestedSubtotal = floatval($this->input('subtotal_amount', 0));
        if (abs($requestedSubtotal - $calculatedSubtotal) > 0.01) {
            $validator->errors()->add('subtotal_amount',
                "Le sous-total ne correspond pas à la somme des articles."
            );
        }
    }

    protected function prepareForValidation()
    {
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
                if (isset($item['discount_amount'])) {
                    $data['items'][$index]['discount_amount'] = $this->cleanNumericValue($item['discount_amount']);
                }
                if (isset($item['quantity'])) {
                    $data['items'][$index]['quantity'] = intval($item['quantity']);
                }
            }
        }
        
        $this->replace($data);
    }

    private function cleanNumericValue($value)
    {
        if (is_string($value)) {
            $value = str_replace([' ', ','], ['', '.'], $value);
        }
        return floatval($value);
    }
};