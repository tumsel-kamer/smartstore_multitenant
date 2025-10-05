@extends('layouts.app')

@section('title', 'Modifier le Compte Bancaire')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2><i class="fas fa-edit me-2"></i>Modifier le Compte Bancaire</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('banking.accounts.index') }}">Comptes Bancaires</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('banking.accounts.show', $bankAccount) }}">{{ $bankAccount->account_name }}</a></li>
                    <li class="breadcrumb-item active">Modifier</li>
                </ol>
            </nav>
        </div>
        <div>
            <a href="{{ route('banking.accounts.show', $bankAccount) }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>Retour
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="fas fa-edit me-2"></i>Informations du Compte: {{ $bankAccount->account_name }}</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('banking.accounts.update', $bankAccount->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="account_name" class="form-label">Nom du Compte <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('account_name') is-invalid @enderror" id="account_name" name="account_name" value="{{ old('account_name', $bankAccount->account_name) }}" required>
                            @error('account_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="account_number" class="form-label">Numéro de Compte / IBAN <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('account_number') is-invalid @enderror" id="account_number" name="account_number" value="{{ old('account_number', $bankAccount->account_number) }}" required>
                            @error('account_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="bank_name" class="form-label">Nom de la Banque <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('bank_name') is-invalid @enderror" id="bank_name" name="bank_name" value="{{ old('bank_name', $bankAccount->bank_name) }}" required>
                            @error('bank_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="account_type" class="form-label">Type de Compte <span class="text-danger">*</span></label>
                                <select class="form-select @error('account_type') is-invalid @enderror" id="account_type" name="account_type" required>
                                    <option value="">Sélectionner un type</option>
                                    <option value="checking" {{ old('account_type', $bankAccount->account_type) == 'checking' ? 'selected' : '' }}>Compte Courant</option>
                                    <option value="savings" {{ old('account_type', $bankAccount->account_type) == 'savings' ? 'selected' : '' }}>Compte Épargne</option>
                                    <option value="mobile_money" {{ old('account_type', $bankAccount->account_type) == 'mobile_money' ? 'selected' : '' }}>Mobile Money</option>
                                </select>
                                @error('account_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="currency" class="form-label">Devise <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('currency') is-invalid @enderror" id="currency" name="currency" value="{{ old('currency', $bankAccount->currency) }}" required>
                                @error('currency')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="balance" class="form-label">Solde Actuel</label>
                                <input type="number" class="form-control @error('balance') is-invalid @enderror" id="balance" name="balance" value="{{ old('balance', $bankAccount->balance) }}" step="0.01">
                                @error('balance')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">Le solde est généralement mis à jour par les transactions.</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="is_active" class="form-label">Statut</label>
                                <select class="form-select" id="is_active" name="is_active">
                                    <option value="1" {{ old('is_active', $bankAccount->is_active) ? 'selected' : '' }}>Actif</option>
                                    <option value="0" {{ !old('is_active', $bankAccount->is_active) ? 'selected' : '' }}>Inactif</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea class="form-control" id="notes" name="notes" rows="3">{{ old('notes', $bankAccount->notes) }}</textarea>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('banking.accounts.show', $bankAccount->id) }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-1"></i> Annuler
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i> Mettre à jour le Compte
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection