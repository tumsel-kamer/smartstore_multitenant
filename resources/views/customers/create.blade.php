{{-- resources/views/customers/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Nouveau Client')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2><i class="fas fa-user-plus me-2"></i>Nouveau Client</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('customers.index') }}">Clients</a></li>
                    <li class="breadcrumb-item active">Nouveau</li>
                </ol>
            </nav>
        </div>
        <div>
            <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>Retour
            </a>
        </div>
    </div>

    <form action="{{ route('customers.store') }}" method="POST" id="customerForm">
        @csrf
        
        <div class="row">
            <div class="col-lg-8">
                <!-- Informations générales -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Informations générales</h5>
                    </div>
                    <div class="card-body">
                        <!-- Type de client -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Type de client <span class="text-danger">*</span></label>
                                <select name="type" class="form-select @error('type') is-invalid @enderror" id="customerType" required>
                                    <option value="">Choisir...</option>
                                    <option value="individual" {{ old('type') === 'individual' ? 'selected' : '' }}>
                                        Particulier
                                    </option>
                                    <option value="company" {{ old('type') === 'company' ? 'selected' : '' }}>
                                        Entreprise
                                    </option>
                                </select>
                                @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Statut</label>
                                <select name="status" class="form-select @error('status') is-invalid @enderror">
                                    <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>
                                        Actif
                                    </option>
                                    <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>
                                        Inactif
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
                                           value="{{ old('first_name') }}" placeholder="Prénom">
                                    @error('first_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Nom de famille <span class="text-danger">*</span></label>
                                    <input type="text" name="last_name" class="form-control @error('last_name') is-invalid @enderror" 
                                           value="{{ old('last_name') }}" placeholder="Nom de famille">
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
                                           value="{{ old('company_name') }}" placeholder="Nom de l'entreprise">
                                    @error('company_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">N° Fiscal</label>
                                    <input type="text" name="tax_number" class="form-control @error('tax_number') is-invalid @enderror" 
                                           value="{{ old('tax_number') }}" placeholder="Numéro fiscal">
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
                                       value="{{ old('email') }}" placeholder="email@example.com">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Téléphone</label>
                                <input type="tel" name="phone" class="form-control @error('phone') is-invalid @enderror" 
                                       value="{{ old('phone') }}" placeholder="+237 6XX XXX XXX">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Mobile</label>
                                <input type="tel" name="mobile" class="form-control @error('mobile') is-invalid @enderror" 
                                       value="{{ old('mobile') }}" placeholder="+237 6XX XXX XXX">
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
                                           value="{{ old('website') }}" placeholder="https://example.com">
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
                                          rows="3" placeholder="Adresse complète...">{{ old('address') }}</textarea>
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label">Ville</label>
                                <input type="text" name="city" class="form-control @error('city') is-invalid @enderror" 
                                       value="{{ old('city') }}" placeholder="Ville">
                                @error('city')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Code postal</label>
                                <input type="text" name="postal_code" class="form-control @error('postal_code') is-invalid @enderror" 
                                       value="{{ old('postal_code') }}" placeholder="Code postal">
                                @error('postal_code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Pays</label>
                                <input type="text" name="country" class="form-control @error('country') is-invalid @enderror" 
                                       value="{{ old('country', 'Cameroun') }}" placeholder="Pays">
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
                        <!-- Les contacts seront ajoutés ici via JavaScript -->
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
                                    <option value="{{ $group->id }}" {{ old('customer_group_id') == $group->id ? 'selected' : '' }}>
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
                                    <option value="{{ $user->id }}" {{ old('assigned_to') == $user->id ? 'selected' : '' }}>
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
                                   value="{{ old('credit_limit', 0) }}" min="0" step="0.01">
                            @error('credit_limit')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Solde actuel (FCFA)</label>
                            <input type="number" name="current_balance" class="form-control @error('current_balance') is-invalid @enderror" 
                                   value="{{ old('current_balance', 0) }}" step="0.01">
                            @error('current_balance')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Conditions de paiement (jours)</label>
                            <input type="number" name="payment_terms" class="form-control @error('payment_terms') is-invalid @enderror" 
                                   value="{{ old('payment_terms', 30) }}" min="0" max="365">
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
                                  rows="4" placeholder="Notes internes...">{{ old('notes') }}</textarea>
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
                    <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary">
                        Annuler
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i>Enregistrer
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
        const type = this.value;
        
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
    });
    
    // Initialiser l'affichage si une valeur est déjà sélectionnée
    if (customerType.value) {
        customerType.dispatchEvent(new Event('change'));
    }
    
    // Gestion des contacts additionnels
    let contactIndex = 0;
    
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
                        <div class="form-check">
                            <input type="checkbox" name="contacts[${contactIndex}][is_primary]" 
                                   class="form-check-input" value="1">
                            <label class="form-check-label">Contact principal</label>
                        </div>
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
});
</script>
@endpush
@endsection