<?php
// app/Http/Requests/CustomerRequest.php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Enums\CustomerStatus;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class CustomerRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
{
    $customerId = $this->route('customer')?->id;

    return [
        // CORRECTION: Rendre email optionnel mais unique si fourni
        'email' => [
            'nullable',
            'email',
            'max:255',
            Rule::unique('customers')->ignore($customerId)
        ],
        
        // Garder le reste des règles...
        'type' => 'required|in:individual,company',
        'first_name' => 'required_if:type,individual|nullable|string|max:255',
        'last_name' => 'required_if:type,individual|nullable|string|max:255',
        'company_name' => 'required_if:type,company|nullable|string|max:255',
        // ... autres règles
    ];
}

    public function messages()
    {
        return [
            // Messages personnalisés en français
            'type.required' => 'Le type de client est obligatoire.',
            'type.in' => 'Le type de client doit être "Particulier" ou "Entreprise".',
            
            'first_name.required_if' => 'Le prénom est obligatoire pour un particulier.',
            'last_name.required_if' => 'Le nom de famille est obligatoire pour un particulier.',
            'company_name.required_if' => 'Le nom de l\'entreprise est obligatoire pour une entreprise.',
            
            'email.email' => 'L\'adresse email doit être valide.',
            'email.unique' => 'Cette adresse email est déjà utilisée.',
            'email.max' => 'L\'adresse email ne peut pas dépasser 255 caractères.',
            
            'phone.max' => 'Le numéro de téléphone ne peut pas dépasser 20 caractères.',
            'mobile.max' => 'Le numéro de portable ne peut pas dépasser 20 caractères.',
            
            'website.url' => 'L\'adresse du site web doit être une URL valide.',
            
            'status.required' => 'Le statut est obligatoire.',
            'status.in' => 'La valeur du statut est invalide.',
            
            'customer_group_id.exists' => 'Le groupe sélectionné n\'existe pas.',
            
            'credit_limit.numeric' => 'La limite de crédit doit être un nombre.',
            'credit_limit.min' => 'La limite de crédit ne peut pas être négative.',
            'credit_limit.max' => 'La limite de crédit est trop élevée.',
            
            'current_balance.numeric' => 'Le solde actuel doit être un nombre.',
            'current_balance.max' => 'Le solde actuel est trop élevé.',
            
            'payment_terms.integer' => 'Les conditions de paiement doivent être un nombre entier.',
            'payment_terms.min' => 'Les conditions de paiement ne peuvent pas être négatives.',
            'payment_terms.max' => 'Les conditions de paiement ne peuvent pas dépasser 365 jours.',
            
            'notes.max' => 'Les notes ne peuvent pas dépasser 2000 caractères.',
            
            'assigned_to.exists' => 'L\'utilisateur assigné n\'existe pas.',
            
            // Messages pour les contacts
            'contacts.*.first_name.required_with' => 'Le prénom du contact est obligatoire.',
            'contacts.*.last_name.required_with' => 'Le nom du contact est obligatoire.',
            'contacts.*.email.email' => 'L\'email du contact doit être valide.',
        ];
    }

    protected function prepareForValidation()
    {
        // Nettoyer les données avant validation
        if ($this->has('phone')) {
            $this->merge([
                'phone' => $this->cleanPhoneNumber($this->phone)
            ]);
        }

        if ($this->has('mobile')) {
            $this->merge([
                'mobile' => $this->cleanPhoneNumber($this->mobile)
            ]);
        }

        // Convertir les valeurs numériques
        if ($this->has('credit_limit') && $this->credit_limit === '') {
            $this->merge(['credit_limit' => 0]);
        }

        if ($this->has('current_balance') && $this->current_balance === '') {
            $this->merge(['current_balance' => 0]);
        }

        if ($this->has('payment_terms') && $this->payment_terms === '') {
            $this->merge(['payment_terms' => 30]);
        }
    }

    private function cleanPhoneNumber($phone)
    {
        if (!$phone) return null;
        
        // Supprimer tous les caractères non numériques sauf le +
        return preg_replace('/[^\d+]/', '', $phone);
    }

    public function validated($key = null, $default = null)
    {
        $validated = parent::validated($key, $default);
        
        // Post-traitement des données validées
        if (isset($validated['type']) && $validated['type'] === 'individual') {
            $validated['company_name'] = null;
        } elseif (isset($validated['type']) && $validated['type'] === 'company') {
            $validated['first_name'] = null;
            $validated['last_name'] = null;
        }

        return $validated;
    }
}