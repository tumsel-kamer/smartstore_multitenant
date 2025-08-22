{{-- resources/views/customers/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Modifier Client')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2><i class="fas fa-user-edit me-2"></i>Modifier Client</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('customers.index') }}">Clients</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('customers.show', $customer) }}">{{ $customer->display_name }}</a></li>
                    <li class="breadcrumb-item active">Modifier</li>
                </ol>
            </nav>
        </div>
        <div>
            <a href="{{ route('customers.show', $customer) }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>Retour
            </a>
        </div>
    </div>

    <form
        action="{{ route('customers.update', $customer->id) }}"
        method="POST"
        id="customerForm"
        data-contact-count="{{ count($customer->contacts ?? []) }}">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-lg-8">
                <!-- Informations générales -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Informations générales</h5>
                    </div>
                    <div class="card-body">
                        <!-- Code client (en lecture seule) -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Code client</label>
                                <input type="text" class="form-control" value="{{ $customer->customer_code }}" disabled>
                                <small class="text-muted">Le code client ne peut pas être modifié</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Type de client <span class="text-danger">*</span></label>
                                <select name="type" class="form-select @error('type') is-invalid @enderror" id="customerType" required>
                                    <option value="">Choisir...</option>
                                    <option value="individual" {{ old('type', $customer->type) === 'individual' ? 'selected' : '' }}>
                                        Particulier
                                    </option>
                                    <option value="company" {{ old('type', $customer->type) === 'company' ? 'selected' : '' }}>
                                        Entreprise
                                    </option>
                                </select>
                                @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Statut -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Statut</label>
                                <select name="status" class="form-select @error('status') is-invalid @enderror">
                                    <option value="active" {{ old('status', $customer->status) === 'active' ? 'selected' : '' }}>
                                        Actif
                                    </option>
                                    <option value="inactive" {{ old('status', $customer->status) === 'inactive' ? 'selected' : '' }}>
                                        Inactif
                                    </option>
                                    <option value="blocked" {{ old('status', $customer->status) === 'blocked' ? 'selected' : '' }}>
                                        Bloqué
                                    </option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Champs pour particulier -->
                        <div id="individualFields" style="display: none;">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Prénom <span class="text-danger">*</span></label>
                                    <input type="text" name="first_name" class="form-control @error('first_name') is-invalid @enderror"
                                           value="{{ old('first_name', $customer->first_name) }}" placeholder="Prénom">
                                    @error('first_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Nom de famille <span class="text-danger">*</span></label>
                                    <input type="text" name="last_name" class="form-control @error('last_name') is-invalid @enderror"
                                           value="{{ old('last_name', $customer->last_name) }}" placeholder="Nom de famille">
                                    @error('last_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Champs pour entreprise -->
                        <div id="companyFields" style="display: none;">
                            <div class="row mb-3">
                                <div class="col-md-8">
                                    <label class="form-label">Nom de l'entreprise <span class="text-danger">*</span></label>
                                    <input type="text" name="company_name" class="form-control @error('company_name') is-invalid @enderror"
                                           value="{{ old('company_name', $customer->company_name) }}" placeholder="Nom de l'entreprise">
                                    @error('company_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">N° Fiscal</label>
                                    <input type="text" name="tax_number" class="form-control @error('tax_number') is-invalid @enderror"
                                           value="{{ old('tax_number', $customer->tax_number) }}" placeholder="Numéro fiscal">
                                    @error('tax_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Contact -->
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email', $customer->email) }}" placeholder="email@example.com">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Téléphone</label>
                                <input type="tel" name="phone" class="form-control @error('phone') is-invalid @enderror"
                                       value="{{ old('phone', $customer->phone) }}" placeholder="+237 6XX XXX XXX">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Mobile</label>
                                <input type="tel" name="mobile" class="form-control @error('mobile') is-invalid @enderror"
                                       value="{{ old('mobile', $customer->mobile) }}" placeholder="+237 6XX XXX XXX">
                                @error('mobile')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Site web (pour entreprises) -->
                        <div id="websiteField" style="display: none;">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Site web</label>
                                    <input type="url" name="website" class="form-control @error('website') is-invalid @enderror"
                                           value="{{ old('website', $customer->website) }}" placeholder="https://example.com">
                                    @error('website')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Adresse -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-map-marker-alt me-2"></i>Adresse</h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-12">
                                <label class="form-label">Adresse complète</label>
                                <textarea name="address" class="form-control @error('address') is-invalid @enderror"
                                          rows="3" placeholder="Adresse complète...">{{ old('address', $customer->address) }}</textarea>
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label">Ville</label>
                                <input type="text" name="city" class="form-control @error('city') is-invalid @enderror"
                                       value="{{ old('city', $customer->city) }}" placeholder="Ville">
                                @error('city')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Code postal</label>
                                <input type="text" name="postal_code" class="form-control @error('postal_code') is-invalid @enderror"
                                       value="{{ old('postal_code', $customer->postal_code) }}" placeholder="Code postal">
                                @error('postal_code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Pays</label>
                                <input type="text" name="country" class="form-control @error('country') is-invalid @enderror"
                                       value="{{ old('country', $customer->country) }}" placeholder="Pays">
                                @error('country')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contacts additionnels -->
                <div class="card mb-4" id="additionalContacts" style="display: none;">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-users me-2"></i>Contacts</h5>
                        <button type="button" class="btn btn-sm btn-primary" id="addContact">
                            <i class="fas fa-plus"></i> Ajouter
                        </button>
                    </div>
                    <div class="card-body" id="contactsContainer">
                        <!-- Contacts existants -->
                        @if($customer->contacts && $customer->contacts->count() > 0)
                            @foreach($customer->contacts as $index => $contact)
                                <div class="contact-form mb-3 p-3 border rounded" data-index="{{ $index }}">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <h6 class="mb-0">Contact {{ $index + 1 }}</h6>
                                        <button type="button" class="btn btn-sm btn-outline-danger remove-contact">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                    <input type="hidden" name="contacts[{{ $index }}][id]" value="{{ $contact->id }}">
                                    <div class="row">
                                        <div class="col-md-6 mb-2">
                                            <input type="text" name="contacts[{{ $index }}][first_name]" 
                                                   class="form-control form-control-sm" placeholder="Prénom"
                                                   value="{{ old('contacts.' . $index . '.first_name', $contact->first_name) }}">
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <input type="text" name="contacts[{{ $index }}][last_name]" 
                                                   class="form-control form-control-sm" placeholder="Nom"
                                                   value="{{ old('contacts.' . $index . '.last_name', $contact->last_name) }}">
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <input type="text" name="contacts[{{ $index }}][position]" 
                                                   class="form-control form-control-sm" placeholder="Poste"
                                                   value="{{ old('contacts.' . $index . '.position', $contact->position) }}">
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <input type="email" name="contacts[{{ $index }}][email]" 
                                                   class="form-control form-control-sm" placeholder="Email"
                                                   value="{{ old('contacts.' . $index . '.email', $contact->email) }}">
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <input type="tel" name="contacts[{{ $index }}][phone]" 
                                                   class="form-control form-control-sm" placeholder="Téléphone"
                                                   value="{{ old('contacts.' . $index . '.phone', $contact->phone) }}">
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <input type="tel" name="contacts[{{ $index }}][mobile]" 
                                                   class="form-control form-control-sm" placeholder="Mobile"
                                                   value="{{ old('contacts.' . $index . '.mobile', $contact->mobile) }}">
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <div class="form-check">
                                                <input type="checkbox" name="contacts[{{ $index }}][is_primary]" 
                                                       class="form-check-input" value="1"
                                                       {{ old('contacts.' . $index . '.is_primary', $contact->is_primary) ? 'checked' : '' }}>
                                                <label class="form-check-label">Contact principal</label>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <div class="form-check">
                                                <input type="checkbox" name="contacts[{{ $index }}][is_active]" 
                                                       class="form-check-input" value="1"
                                                       {{ old('contacts.' . $index . '.is_active', $contact->is_active) ? 'checked' : '' }}>
                                                <label class="form-check-label">Actif</label>
                                            </div>
                                        </div>
                                        <div class="col-12 mb-2">
                                            <textarea name="contacts[{{ $index }}][notes]" 
                                                      class="form-control form-control-sm" rows="2" 
                                                      placeholder="Notes...">{{ old('contacts.' . $index . '.notes', $contact->notes) }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <!-- Paramètres avancés -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-cogs me-2"></i>Paramètres</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Groupe</label>
                            <select name="customer_group_id" class="form-select @error('customer_group_id') is-invalid @enderror">
                                <option value="">Aucun groupe</option>
                                @foreach($groups as $group)
                                    <option value="{{ $group->id }}" {{ old('customer_group_id', $customer->customer_group_id) == $group->id ? 'selected' : '' }}>
                                        {{ $group->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('customer_group_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Assigné à</label>
                            <select name="assigned_to" class="form-select @error('assigned_to') is-invalid @enderror">
                                <option value="">Non assigné</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ old('assigned_to', $customer->assigned_to) == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('assigned_to')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Informations financières -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-credit-card me-2"></i>Finances</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Limite de crédit (FCFA)</label>
                            <input type="number" name="credit_limit" class="form-control @error('credit_limit') is-invalid @enderror"
                                   value="{{ old('credit_limit', $customer->credit_limit) }}" min="0" step="0.01">
                            @error('credit_limit')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Solde actuel (FCFA)</label>
                            <input type="number" name="current_balance" class="form-control @error('current_balance') is-invalid @enderror"
                                   value="{{ old('current_balance', $customer->current_balance) }}" step="0.01">
                            @error('current_balance')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Conditions de paiement (jours)</label>
                            <input type="number" name="payment_terms" class="form-control @error('payment_terms') is-invalid @enderror"
                                   value="{{ old('payment_terms', $customer->payment_terms) }}" min="0" max="365">
                            @error('payment_terms')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Notes -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-sticky-note me-2"></i>Notes</h5>
                    </div>
                    <div class="card-body">
                        <textarea name="notes" class="form-control @error('notes') is-invalid @enderror"
                                  rows="4" placeholder="Notes internes...">{{ old('notes', $customer->notes) }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('customers.show', $customer) }}" class="btn btn-outline-secondary">
                        Annuler
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i>Enregistrer les modifications
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const customerType = document.getElementById('customerType');
    const individualFields = document.getElementById('individualFields');
    const companyFields = document.getElementById('companyFields');
    const websiteField = document.getElementById('websiteField');
    const additionalContacts = document.getElementById('additionalContacts');
    
    // Gestion du changement de type
    customerType.addEventListener('change', function() {
        toggleFieldsByType(this.value);
    });
    
    function toggleFieldsByType(type) {
        if (type === 'individual') {
            individualFields.style.display = 'block';
            companyFields.style.display = 'none';
            websiteField.style.display = 'none';
            additionalContacts.style.display = 'none';
        } else if (type === 'company') {
            individualFields.style.display = 'none';
            companyFields.style.display = 'block';
            websiteField.style.display = 'block';
            additionalContacts.style.display = 'block';
        } else {
            individualFields.style.display = 'none';
            companyFields.style.display = 'none';
            websiteField.style.display = 'none';
            additionalContacts.style.display = 'none';
        }
    }
    
    // Initialiser l'affichage selon le type actuel
    if (customerType.value) {
        toggleFieldsByType(customerType.value);
    }
    
    // Gestion des contacts additionnels
    const customerForm = document.getElementById('customerForm');
    let contactIndex = parseInt(customerForm.dataset.contactCount, 10) || 0;

    document.getElementById('addContact').addEventListener('click', function() {
        addContactForm();
    });
    
    function addContactForm() {
        const container = document.getElementById('contactsContainer');
        const contactHtml = `
            <div class="contact-form mb-3 p-3 border rounded" data-index="${contactIndex}">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="mb-0">Contact ${contactIndex + 1}</h6>
                    <button type="button" class="btn btn-sm btn-outline-danger remove-contact">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-2">
                        <input type="text" name="contacts[${contactIndex}][first_name]" 
                               class="form-control form-control-sm" placeholder="Prénom">
                    </div>
                    <div class="col-md-6 mb-2">
                        <input type="text" name="contacts[${contactIndex}][last_name]" 
                               class="form-control form-control-sm" placeholder="Nom">
                    </div>
                    <div class="col-md-6 mb-2">
                        <input type="text" name="contacts[${contactIndex}][position]" 
                               class="form-control form-control-sm" placeholder="Poste">
                    </div>
                    <div class="col-md-6 mb-2">
                        <input type="email" name="contacts[${contactIndex}][email]" 
                               class="form-control form-control-sm" placeholder="Email">
                    </div>
                    <div class="col-md-6 mb-2">
                        <input type="tel" name="contacts[${contactIndex}][phone]" 
                               class="form-control form-control-sm" placeholder="Téléphone">
                    </div>
                    <div class="col-md-6 mb-2">
                        <input type="tel" name="contacts[${contactIndex}][mobile]" 
                               class="form-control form-control-sm" placeholder="Mobile">
                    </div>
                    <div class="col-md-6 mb-2">
                        <div class="form-check">
                            <input type="checkbox" name="contacts[${contactIndex}][is_primary]" 
                                   class="form-check-input" value="1">
                            <label class="form-check-label">Contact principal</label>
                        </div>
                    </div>
                    <div class="col-md-6 mb-2">
                        <div class="form-check">
                            <input type="checkbox" name="contacts[${contactIndex}][is_active]" 
                                   class="form-check-input" value="1" checked>
                            <label class="form-check-label">Actif</label>
                        </div>
                    </div>
                    <div class="col-12 mb-2">
                        <textarea name="contacts[${contactIndex}][notes]" 
                                  class="form-control form-control-sm" rows="2" 
                                  placeholder="Notes..."></textarea>
                    </div>
                </div>
            </div>
        `;
        
        container.insertAdjacentHTML('beforeend', contactHtml);
        contactIndex++;
        
        // Ajouter l'événement de suppression
        container.lastElementChild.querySelector('.remove-contact').addEventListener('click', function() {
            this.closest('.contact-form').remove();
        });
    }
    
    // Événements de suppression pour les contacts existants
    document.querySelectorAll('.remove-contact').forEach(button => {
        button.addEventListener('click', function() {
            this.closest('.contact-form').remove();
        });
    });
    
    // Validation du formulaire
    const form = document.getElementById('customerForm');
    form.addEventListener('submit', function(e) {
        const type = customerType.value;
        
        if (type === 'individual') {
            const firstName = document.querySelector('input[name="first_name"]').value.trim();
            const lastName = document.querySelector('input[name="last_name"]').value.trim();
            
            if (!firstName || !lastName) {
                e.preventDefault();
                alert('Le prénom et le nom de famille sont obligatoires pour un particulier.');
                return false;
            }
        } else if (type === 'company') {
            const companyName = document.querySelector('input[name="company_name"]').value.trim();
            
            if (!companyName) {
                e.preventDefault();
                alert('Le nom de l\'entreprise est obligatoire.');
                return false;
            }
        }
    });
});
</script>
@endpush
@endsection