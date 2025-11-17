@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Enregistrer un nouveau versement</h3>
                    </div>
                    <div class="card-body">
                        {{-- Afficher les erreurs globales --}}
                        @if($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <strong><i class="fas fa-exclamation-triangle"></i> Erreur(s) de validation :</strong>
                                <ul class="mb-0 mt-2">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        {{-- Message d'erreur générique --}}
                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <strong><i class="fas fa-times-circle"></i> Erreur :</strong> {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <form action="{{ route('banking.deposits.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="mb-3">
                                <label for="bank_account_id" class="form-label">
                                    Compte bancaire <span class="text-danger">*</span>
                                </label>
                                @if($bankAccounts->isEmpty())
                                    <div class="alert alert-warning">
                                        <i class="fas fa-exclamation-triangle"></i> 
                                        <strong>Attention :</strong> Aucun compte bancaire actif n'est disponible. 
                                        <a href="{{ route('banking.accounts.create') }}" class="alert-link">Créer un compte bancaire</a> avant de continuer.
                                    </div>
                                    <select class="form-control" id="bank_account_id" name="bank_account_id" disabled>
                                        <option value="">Aucun compte disponible</option>
                                    </select>
                                @else
                                    <select class="form-control @error('bank_account_id') is-invalid @enderror" 
                                            id="bank_account_id" 
                                            name="bank_account_id" 
                                            required>
                                        <option value="" disabled selected>-- Sélectionner un compte bancaire --</option>
                                        @foreach($bankAccounts as $account)
                                            <option value="{{ $account->id }}" 
                                                    data-balance="{{ $account->current_balance }}"
                                                    {{ old('bank_account_id') == $account->id ? 'selected' : '' }}>
                                                {{ $account->name }} - {{ $account->bank_name }} ({{ $account->account_number }}) - Solde: {{ number_format($account->current_balance, 0, ',', ' ') }} FCFA
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="form-text">
                                        <i class="fas fa-info-circle"></i> Sélectionnez le compte bancaire sur lequel sera effectué le versement
                                    </div>
                                    @error('bank_account_id')
                                        <div class="invalid-feedback">
                                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                        </div>
                                    @enderror
                                @endif
                            </div>

                            <div class="mb-3">
                                <label for="deposit_date" class="form-label">Date du versement <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('deposit_date') is-invalid @enderror" id="deposit_date" name="deposit_date" value="{{ old('deposit_date', date('Y-m-d')) }}" required>
                                @error('deposit_date')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="amount" class="form-label">Montant <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" class="form-control @error('amount') is-invalid @enderror" id="amount" name="amount" value="{{ old('amount') }}" required>
                                @error('amount')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            
                            <div class="mb-3">
                                <label for="payment_method" class="form-label">Nature du Versement/Dépôt <span class="text-danger">*</span></label>
                                <select class="form-control @error('payment_method') is-invalid @enderror" id="payment_method" name="payment_method" required>
                                    <option value="">Sélectionner une nature</option>
                                    <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Espèces</option>
                                    <option value="check" {{ old('payment_method') == 'check' ? 'selected' : '' }}>Chèque</option>
                                    <option value="transfer" {{ old('payment_method') == 'transfer' ? 'selected' : '' }}>Virement</option>
                                    <option value="card" {{ old('payment_method') == 'card' ? 'selected' : '' }}>Carte</option>
                                </select>
                                @error('payment_method')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Nouveau champ pour le document de preuve -->
                            <div class="mb-3">
                                <label for="proof_document" class="form-label">Preuve de versement</label>
                                <input type="file" class="form-control @error('proof_document') is-invalid @enderror" id="proof_document" name="proof_document" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                                <div class="form-text">Formats acceptés: PDF, JPG, JPEG, PNG, DOC, DOCX. Taille max: 5MB</div>
                                @error('proof_document')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Enregistrer le versement
                            </button>
                            <a href="{{ route('banking.deposits.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Annuler
                            </a>
                        </form> 
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Validation côté client
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            const amountInput = document.getElementById('amount');
            const fileInput = document.getElementById('proof_document');
            
            form.addEventListener('submit', function(e) {
                const amount = parseFloat(amountInput.value);
                if (amount <= 0) {
                    e.preventDefault();
                    showError('Le montant doit être supérieur à 0');
                    amountInput.focus();
                    return false;
                }
                
                // Validation optionnelle du fichier
                if (fileInput.files.length > 0) {
                    const file = fileInput.files[0];
                    const validTypes = ['application/pdf', 'image/jpeg', 'image/jpg', 'image/png', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
                    const maxSize = 5 * 1024 * 1024; // 5MB
                    
                    if (!validTypes.includes(file.type)) {
                        e.preventDefault();
                        showError('Type de fichier non supporté. Veuillez choisir un fichier PDF, JPG, PNG, DOC ou DOCX.');
                        fileInput.focus();
                        return false;
                    }
                    
                    if (file.size > maxSize) {
                        e.preventDefault();
                        showError('Le fichier est trop volumineux. La taille maximale est de 5MB.');
                        fileInput.focus();
                        return false;
                    }
                }
            });
            
            function showError(message) {
                // Créer une alerte Bootstrap
                const alertDiv = document.createElement('div');
                alertDiv.className = 'alert alert-danger alert-dismissible fade show';
                alertDiv.innerHTML = `
                    <strong><i class="fas fa-exclamation-triangle"></i> Erreur :</strong> ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                `;
                
                // Insérer l'alerte au début du formulaire
                const cardBody = document.querySelector('.card-body');
                cardBody.insertBefore(alertDiv, cardBody.firstChild);
                
                // Scroll vers le haut
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        });
    </script>
@endsection