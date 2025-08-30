@extends('layouts.app')

@section('title', 'Modifier un Versement Bancaire')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-edit me-2"></i>Modifier le Versement #{{ $deposit->id }}</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('banking.deposits.update', $deposit->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="bank_account_id" class="form-label">Compte Bancaire <span class="text-danger">*</span></label>
                            <select class="form-select @error('bank_account_id') is-invalid @enderror" id="bank_account_id" name="bank_account_id" required>
                                <option value="">Sélectionner un compte</option>
                                @foreach($bankAccounts as $account)
                                    <option value="{{ $account->id }}" {{ old('bank_account_id', $deposit->bank_account_id) == $account->id ? 'selected' : '' }}>
                                        {{ $account->account_name }} ({{ $account->account_number }})
                                    </option>
                                @endforeach
                            </select>
                            @error('bank_account_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="deposit_date" class="form-label">Date du Versement <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('deposit_date') is-invalid @enderror" id="deposit_date" name="deposit_date" value="{{ old('deposit_date', $deposit->deposit_date->format('Y-m-d')) }}" required>
                            @error('deposit_date')
                                <div class="invalid-feedback">{{ $message }}</div> 
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="amount" class="form-label">Montant <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" class="form-control @error('amount') is-invalid @enderror" id="amount" name="amount" value="{{ old('amount', $deposit->amount) }}" required>
                            @error('amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="payment_method" class="form-label">Méthode de Paiement <span class="text-danger">*</span></label>
                            <select class="form-select @error('payment_method') is-invalid @enderror" id="payment_method" name="payment_method" required>
                                <option value="">Sélectionner une méthode</option>
                                <option value="cash" {{ old('payment_method', $deposit->method) == 'cash' ? 'selected' : '' }}>Espèces</option>
                                <option value="check" {{ old('payment_method', $deposit->method) == 'check' ? 'selected' : '' }}>Chèque</option>
                                <option value="transfer" {{ old('payment_method', $deposit->method) == 'transfer' ? 'selected' : '' }}>Virement</option>
                                <option value="card" {{ old('payment_method', $deposit->method) == 'card' ? 'selected' : '' }}>Carte</option>
                            </select>
                            @error('payment_method')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="status" class="form-label">Statut <span class="text-danger">*</span></label>
                            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                <option value="pending" {{ old('status', $deposit->status) == 'pending' ? 'selected' : '' }}>En attente</option>
                                <option value="verified" {{ old('status', $deposit->status) == 'verified' ? 'selected' : '' }}>Vérifié</option>
                                <option value="rejected" {{ old('status', $deposit->status) == 'rejected' ? 'selected' : '' }}>Rejeté</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="proof_document" class="form-label">Preuve de Versement</label>
                            
                            @if($deposit->proof_document)
                                <div class="mb-2">
                                    <p class="mb-1">Document actuel :</p>
                                    @php
                                        $fileExists = Storage::disk('public')->exists($deposit->proof_document);
                                    @endphp
                                    @if($fileExists)
                                        <a href="{{ Storage::disk('public')->url($deposit->proof_document) }}" 
                                           target="_blank" class="btn btn-sm btn-info mb-2">
                                            <i class="fas fa-eye me-1"></i> Voir le document actuel
                                        </a>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="remove_document" name="remove_document" value="1">
                                            <label class="form-check-label text-danger" for="remove_document">
                                                Supprimer le document actuel
                                            </label>
                                        </div>
                                    @else
                                        <span class="text-danger">
                                            <i class="fas fa-exclamation-triangle me-1"></i> Fichier introuvable
                                        </span>
                                    @endif
                                </div>
                            @endif

                            <input type="file" class="form-control @error('proof_document') is-invalid @enderror" 
                                   id="proof_document" name="proof_document" 
                                   accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                            <div class="form-text">
                                Formats acceptés: PDF, JPG, JPEG, PNG, DOC, DOCX. Taille max: 5MB
                                @if($deposit->proof_document) Laissez vide pour conserver le document actuel. @endif
                            </div>
                            @error('proof_document')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description', $deposit->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror   
                        </div>

                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save me-1"></i>Mettre à jour le Versement
                        </button>
                        <a href="{{ route('banking.deposits.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times me-1"></i>Annuler
                        </a>
                    </form> 
                </div>
            </div>
        </div>  
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const fileInput = document.getElementById('proof_document');
        const removeCheckbox = document.getElementById('remove_document');
        
        // Désactiver la case à cocher si un nouveau fichier est sélectionné
        if (fileInput && removeCheckbox) {
            fileInput.addEventListener('change', function() {
                if (this.files.length > 0) {
                    removeCheckbox.checked = false;
                    removeCheckbox.disabled = true;
                } else {
                    removeCheckbox.disabled = false;
                }
            });
        }
    });
</script>
@endsection