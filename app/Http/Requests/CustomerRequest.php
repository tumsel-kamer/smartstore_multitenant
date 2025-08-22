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
            // Type de client (obligatoire)
            'type' => 'required|in:individual,company',
            
            // Champs pour particulier
            'first_name' => 'required_if:type,individual|nullable|string|max:255',
            'last_name' => 'required_if:type,individual|nullable|string|max:255',
            
            // Champs pour entreprise
            'company_name' => 'required_if:type,company|nullable|string|max:255',
            'tax_number' => 'nullable|string|max:50',
            
            // Contact (email optionnel mais unique si fourni)
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('customers')->ignore($customerId)
            ],

            // Validation des numéros de téléphone
            'phone' => [
                'nullable',
                'string',
                'max:20',
                'regex:/^(\+\d{1,3}[- ]?)?\d{9}$/'
            ], 
            'mobile' => [
                'nullable', 
                'string',
                'max:20',
                'regex:/^(\+\d{1,3}[- ]?)?\d{9}$/'
            ],

            // Validation pour les contacts
            'contacts.*.phone' => [
                'nullable',
                'string',
                'max:20',
                'regex:/^(\+\d{1,3}[- ]?)?\d{9}$/'
            ],

            'website' => 'nullable|url|max:255',
            
            // Adresse
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:255',
            'postal_code' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:255',
            
            // Statut et paramètres
            'status' => ['required', new Enum(CustomerStatus::class)],
            'customer_group_id' => 'nullable|exists:customer_groups,id',
            'assigned_to' => 'nullable|exists:users,id',
            
            // Finances
            'credit_limit' => 'nullable|numeric|min:0|max:99999999.99',
            'current_balance' => 'nullable|numeric|max:99999999.99',
            'payment_terms' => 'nullable|integer|min:0|max:365',
            
            // Notes
            'notes' => 'nullable|string|max:2000',
            
            // Contacts additionnels (pour les entreprises)
            'contacts' => 'nullable|array',
            'contacts.*.first_name' => 'required_with:contacts.*.last_name|nullable|string|max:255',
            'contacts.*.last_name' => 'required_with:contacts.*.first_name|nullable|string|max:255',
            'contacts.*.position' => 'nullable|string|max:255',
            'contacts.*.email' => 'nullable|email|max:255',
            'contacts.*.mobile' => 'nullable|string|max:20',
            'contacts.*.is_primary' => 'nullable|boolean',
            'contacts.*.is_active' => 'nullable|boolean',
            'contacts.*.notes' => 'nullable|string|max:1000',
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
            'contacts.*.position.max' => 'Le poste ne peut pas dépasser 255 caractères.',
            'contacts.*.phone.max' => 'Le téléphone du contact ne peut pas dépasser 20 caractères.',
            'contacts.*.mobile.max' => 'Le mobile du contact ne peut pas dépasser 20 caractères.',
            'contacts.*.notes.max' => 'Les notes du contact ne peuvent pas dépasser 1000 caractères.',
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

        // CORRECTION CRITIQUE: Gérer le champ email vide
        if ($this->has('email') && empty(trim($this->email))) {
            $this->merge(['email' => null]);
        }

        // Convertir les valeurs numériques vides en 0 ou null
        if ($this->has('credit_limit') && $this->credit_limit === '') {
            $this->merge(['credit_limit' => 0]);
        }

        if ($this->has('current_balance') && $this->current_balance === '') {
            $this->merge(['current_balance' => 0]);
        }

        if ($this->has('payment_terms') && $this->payment_terms === '') {
            $this->merge(['payment_terms' => 30]);
        }

        // Nettoyer les contacts
        if ($this->has('contacts') && is_array($this->contacts)) {
            $cleanedContacts = [];
            foreach ($this->contacts as $contact) {
                // Ne garder que les contacts qui ont au moins un prénom et nom
                if (!empty($contact['first_name']) || !empty($contact['last_name'])) {
                    $cleanedContact = $contact;
                    
                    // Nettoyer les téléphones
                    if (!empty($contact['phone'])) {
                        $cleanedContact['phone'] = $this->cleanPhoneNumber($contact['phone']);
                    }
                    if (!empty($contact['mobile'])) {
                        $cleanedContact['mobile'] = $this->cleanPhoneNumber($contact['mobile']);
                    }
                    
                    // Gérer l'email vide
                    if (isset($contact['email']) && empty(trim($contact['email']))) {
                        $cleanedContact['email'] = null;
                    }
                    
                    // Convertir les checkboxes
                    $cleanedContact['is_primary'] = isset($contact['is_primary']) ? 1 : 0;
                    $cleanedContact['is_active'] = isset($contact['is_active']) ? 1 : 0;
                    
                    $cleanedContacts[] = $cleanedContact;
                }
            }
            $this->merge(['contacts' => $cleanedContacts]);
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
            $validated['tax_number'] = null;
            // Générer le nom complet pour la base de données
            $validated['name'] = trim(($validated['first_name'] ?? '') . ' ' . ($validated['last_name'] ?? ''));
        } elseif (isset($validated['type']) && $validated['type'] === 'company') {
            $validated['first_name'] = null;
            $validated['last_name'] = null;
            // Utiliser le nom de l'entreprise comme nom principal
            $validated['name'] = $validated['company_name'] ?? '';
        }

        return $validated;
    }
}