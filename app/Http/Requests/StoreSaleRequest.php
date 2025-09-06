<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;
use App\Models\Product;
use App\Models\User;

class StoreSaleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Vérifier que l'utilisateur est connecté et a le rôle approprié
        return auth()->check() && 
               (auth()->user()->hasRole(['admin', 'cashier', 'manager']) || 
                auth()->user()->can('create_sales'));
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            // Informations générales de vente
            'customer_id' => 'nullable|exists:customers,id',
            'payment_method' => 'required|string|in:cash,card,check,transfer,mobile_money,crypto',
            'notes' => 'nullable|string|max:1000',
            
            // Configuration de reçu
            'receipt_settings' => 'nullable|array',
            'receipt_settings.print' => 'sometimes|boolean',
            'receipt_settings.email' => 'sometimes|boolean',
            'receipt_settings.sms' => 'sometimes|boolean',
            'receipt_settings.email_address' => 'required_if:receipt_settings.email,true|email',
            'receipt_settings.phone_number' => 'required_if:receipt_settings.sms,true|regex:/^[0-9+\-\s()]+$/',
            
            // Totaux et taxes
            'subtotal_amount' => 'required|numeric|min:0|max:1000000',
            'tax_rate' => 'required|numeric|min:0|max:100',
            'tax_amount' => 'required|numeric|min:0',
            'discount_amount' => 'nullable|numeric|min:0',
            'discount_type' => 'nullable|string|in:fixed,percentage',
            'total_amount' => 'required|numeric|min:0.01|max:1000000',
            
            // Articles de vente
            'items' => 'required|array|min:1|max:100',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1|max:10000',
            'items.*.unit_price' => 'required|numeric|min:0|max:100000',
            'items.*.total_price' => 'required|numeric|min:0',
            'items.*.discount_amount' => 'nullable|numeric|min:0',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function ($validator) {
            $this->validateCalculatedTotals($validator);
            $this->validateProductAvailability($validator);
            $this->validateDiscounts($validator);
            $this->validateTaxCalculation($validator);
            $this->validateTransactionLimits($validator);
        });
    }

    /**
     * Valider que les totaux calculés correspondent
     */
    private function validateCalculatedTotals(Validator $validator): void
    {
        $items = $this->input('items', []);
        $calculatedSubtotal = collect($items)->sum('total_price');
        $inputSubtotal = (float) $this->input('subtotal_amount', 0);
        
        // Tolérance de 0.01 pour les erreurs d'arrondi
        if (abs($calculatedSubtotal - $inputSubtotal) > 0.01) {
            $validator->errors()->add(
                'subtotal_amount', 
                'Le sous-total calculé (' . number_format($calculatedSubtotal, 2) . ') ne correspond pas au sous-total fourni.'
            );
        }

        // Vérifier le total final
        $discountAmount = (float) $this->input('discount_amount', 0);
        $taxAmount = (float) $this->input('tax_amount', 0);
        $expectedTotal = $calculatedSubtotal - $discountAmount + $taxAmount;
        $inputTotal = (float) $this->input('total_amount', 0);

        if (abs($expectedTotal - $inputTotal) > 0.01) {
            $validator->errors()->add(
                'total_amount',
                'Le montant total calculé ne correspond pas au montant fourni.'
            );
        }
    }

    /**
     * Vérifier la disponibilité des produits en stock
     */
    private function validateProductAvailability(Validator $validator): void
    {
        $items = $this->input('items', []);
        
        foreach ($items as $index => $item) {
            $product = Product::find($item['product_id']);
            
            if ($product) {
                // Vérifier si le produit est actif
                if (!$product->is_active) {
                    $validator->errors()->add(
                        "items.{$index}.product_id",
                        "Le produit '{$product->name}' n'est plus disponible à la vente."
                    );
                    continue;
                }

                // Vérifier le stock si la gestion de stock est activée
                if ($product->track_stock && $product->stock < $item['quantity']) {
                    $validator->errors()->add(
                        "items.{$index}.quantity", 
                        "Stock insuffisant pour '{$product->name}'. Stock disponible: {$product->stock}, demandé: {$item['quantity']}"
                    );
                }

                // Vérifier que le prix unitaire correspond au prix du produit (avec tolérance)
                if (abs($product->selling_price - $item['unit_price']) > 0.01) {
                    $validator->errors()->add(
                        "items.{$index}.unit_price",
                        "Le prix unitaire pour '{$product->name}' ne correspond pas au prix catalogue."
                    );
                }
            }
        }
    }

    /**
     * Valider les remises appliquées
     */
    private function validateDiscounts(Validator $validator): void
    {
        $discountAmount = $this->input('discount_amount');
        $discountType = $this->input('discount_type');
        $subtotal = (float) $this->input('subtotal_amount', 0);

        if ($discountAmount && !$discountType) {
            $validator->errors()->add('discount_type', 'Le type de remise est requis si un montant de remise est spécifié.');
        }

        if ($discountAmount && $discountType) {
            if ($discountType === 'percentage') {
                if ($discountAmount > 100) {
                    $validator->errors()->add('discount_amount', 'La remise en pourcentage ne peut pas dépasser 100%.');
                }
                
                // Vérifier que le calcul de remise est correct
                $expectedDiscount = ($subtotal * $discountAmount) / 100;
                // Note: Cette validation pourrait être ajoutée si vous calculez aussi côté serveur
            } elseif ($discountType === 'fixed') {
                if ($discountAmount > $subtotal) {
                    $validator->errors()->add('discount_amount', 'La remise fixe ne peut pas être supérieure au sous-total.');
                }
            }
        }
    }

    /**
     * Valider le calcul des taxes
     */
    private function validateTaxCalculation(Validator $validator): void
    {
        $taxRate = (float) $this->input('tax_rate', 0);
        $taxAmount = (float) $this->input('tax_amount', 0);
        $subtotal = (float) $this->input('subtotal_amount', 0);
        $discountAmount = (float) $this->input('discount_amount', 0);
        
        $taxableAmount = $subtotal - $discountAmount;
        $expectedTaxAmount = ($taxableAmount * $taxRate) / 100;
        
        if (abs($expectedTaxAmount - $taxAmount) > 0.01) {
            $validator->errors()->add(
                'tax_amount',
                'Le montant de la taxe calculé ne correspond pas au taux de taxe appliqué.'
            );
        }
    }

    /**
     * Valider les limites de transaction
     */
    private function validateTransactionLimits(Validator $validator): void
    {
        $user = auth()->user();
        $totalAmount = (float) $this->input('total_amount', 0);
        
        // Limite quotidienne pour les caissiers
        if ($user && $user->hasRole('cashier')) {
            $dailyLimit = $user->daily_transaction_limit ?? 50000; // Limite par défaut
            
            // Calculer les ventes du jour pour cet utilisateur
            $todaySales = \DB::table('sales')
                ->where('user_id', $user->id)
                ->whereDate('created_at', today())
                ->sum('total_amount');
            
            if (($todaySales + $totalAmount) > $dailyLimit) {
                $validator->errors()->add(
                    'total_amount',
                    'Cette transaction dépasse votre limite quotidienne autorisée.'
                );
            }
        }
        
        // Limite par transaction
        $maxTransactionAmount = config('pos.max_transaction_amount', 100000);
        if ($totalAmount > $maxTransactionAmount) {
            $validator->errors()->add(
                'total_amount',
                'Le montant de la transaction dépasse la limite autorisée de ' . number_format($maxTransactionAmount, 2) . '.'
            );
        }
    }

    /**
     * Get custom validation messages.
     */
    public function messages(): array
    {
        return [
            // Messages généraux
            'customer_id.exists' => 'Le client sélectionné n\'existe pas.',
            'payment_method.required' => 'Le mode de paiement est requis.',
            'payment_method.in' => 'Le mode de paiement sélectionné n\'est pas valide. Modes acceptés: espèces, carte, chèque, virement, mobile money, crypto.',
            'notes.max' => 'Les notes ne peuvent pas dépasser 1000 caractères.',
            
            // Messages pour les paramètres de reçu
            'receipt_settings.email_address.required_if' => 'L\'adresse email est requise si l\'envoi par email est activé.',
            'receipt_settings.email_address.email' => 'L\'adresse email n\'est pas valide.',
            'receipt_settings.phone_number.required_if' => 'Le numéro de téléphone est requis si l\'envoi par SMS est activé.',
            'receipt_settings.phone_number.regex' => 'Le format du numéro de téléphone n\'est pas valide.',
            
            // Messages pour les montants
            'subtotal_amount.required' => 'Le sous-total est requis.',
            'subtotal_amount.numeric' => 'Le sous-total doit être un nombre.',
            'subtotal_amount.min' => 'Le sous-total ne peut pas être négatif.',
            'subtotal_amount.max' => 'Le sous-total ne peut pas dépasser 1,000,000.',
            
            'tax_rate.required' => 'Le taux de taxe est requis.',
            'tax_rate.numeric' => 'Le taux de taxe doit être un nombre.',
            'tax_rate.min' => 'Le taux de taxe ne peut pas être négatif.',
            'tax_rate.max' => 'Le taux de taxe ne peut pas dépasser 100%.',
            
            'tax_amount.required' => 'Le montant de TVA est requis.',
            'tax_amount.numeric' => 'Le montant de TVA doit être un nombre.',
            'tax_amount.min' => 'Le montant de TVA ne peut pas être négatif.',
            
            'discount_amount.numeric' => 'Le montant de remise doit être un nombre.',
            'discount_amount.min' => 'Le montant de remise ne peut pas être négatif.',
            'discount_type.in' => 'Le type de remise doit être "fixe" ou "pourcentage".',
            
            'total_amount.required' => 'Le montant total est requis.',
            'total_amount.numeric' => 'Le montant total doit être un nombre.',
            'total_amount.min' => 'Le montant total doit être d\'au moins 0.01.',
            'total_amount.max' => 'Le montant total ne peut pas dépasser 1,000,000.',
            
            // Messages pour les articles
            'items.required' => 'Au moins un article doit être ajouté à la vente.',
            'items.array' => 'Les articles doivent être dans un format valide.',
            'items.min' => 'Au moins un article doit être ajouté à la vente.',
            'items.max' => 'Vous ne pouvez pas ajouter plus de 100 articles par vente.',
            
            'items.*.product_id.required' => 'L\'ID du produit est requis.',
            'items.*.product_id.exists' => 'Un ou plusieurs produits sélectionnés n\'existent pas.',
            
            'items.*.quantity.required' => 'La quantité est requise pour chaque article.',
            'items.*.quantity.integer' => 'La quantité doit être un nombre entier.',
            'items.*.quantity.min' => 'La quantité doit être d\'au moins 1.',
            'items.*.quantity.max' => 'La quantité ne peut pas dépasser 10,000 par article.',
            
            'items.*.unit_price.required' => 'Le prix unitaire est requis.',
            'items.*.unit_price.numeric' => 'Le prix unitaire doit être un nombre.',
            'items.*.unit_price.min' => 'Le prix unitaire ne peut pas être négatif.',
            'items.*.unit_price.max' => 'Le prix unitaire ne peut pas dépasser 100,000.',
            
            'items.*.total_price.required' => 'Le prix total est requis.',
            'items.*.total_price.numeric' => 'Le prix total doit être un nombre.',
            'items.*.total_price.min' => 'Le prix total ne peut pas être négatif.',
            
            'items.*.discount_amount.numeric' => 'Le montant de remise par article doit être un nombre.',
            'items.*.discount_amount.min' => 'Le montant de remise par article ne peut pas être négatif.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'customer_id' => 'client',
            'payment_method' => 'mode de paiement',
            'subtotal_amount' => 'sous-total',
            'tax_amount' => 'montant TVA',
            'tax_rate' => 'taux de TVA',
            'total_amount' => 'montant total',
            'discount_amount' => 'montant de remise',
            'discount_type' => 'type de remise',
            'items' => 'articles',
            'items.*.product_id' => 'produit',
            'items.*.quantity' => 'quantité',
            'items.*.unit_price' => 'prix unitaire',
            'items.*.total_price' => 'prix total',
        ];
    }

    /**
     * Préparer les données pour validation
     */
    protected function prepareForValidation(): void
    {
        // Nettoyer et formater les données si nécessaire
        if ($this->has('total_amount')) {
            $this->merge([
                'total_amount' => round((float) $this->total_amount, 2),
            ]);
        }

        if ($this->has('subtotal_amount')) {
            $this->merge([
                'subtotal_amount' => round((float) $this->subtotal_amount, 2),
            ]);
        }

        if ($this->has('tax_amount')) {
            $this->merge([
                'tax_amount' => round((float) $this->tax_amount, 2),
            ]);
        }
    }
}