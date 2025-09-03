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
                        <form action="{{ route('banking.deposits.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="mb-3">
                                <label for="bank_account_id" class="form-label">Compte bancaire <span class="text-danger">*</span></label>
                                <select class="form-control @error('bank_account_id') is-invalid @enderror" id="bank_account_id" name="bank_account_id" required>
                                    <option value="">Sélectionner un compte</option>
                                    @foreach($bankAccounts as $account)
                                        <option value="{{ $account->id }}" {{ old('bank_account_id') == $account->id ? 'selected' : '' }}>
                                            {{ $account->account_name }} ({{ $account->account_number }}) - {{ number_format($account->current_balance, 2, ',', ' ') }} FCFA
                                        </option>
                                    @endforeach
                                </select>
                                @error('bank_account_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="deposit_date" class="form-label">Date du versement <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('deposit_date') is-invalid @enderror" id="deposit_date" name="deposit_date" value="{{ old('deposit_date', date('Y-m-d')) }}" required>
                                @error('deposit_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="amount" class="form-label">Montant <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" class="form-control @error('amount') is-invalid @enderror" id="amount" name="amount" value="{{ old('amount') }}" required>
                                @error('amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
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
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Nouveau champ pour le document de preuve -->
                            <div class="mb-3">
                                <label for="proof_document" class="form-label">Preuve de versement</label>
                                <input type="file" class="form-control @error('proof_document') is-invalid @enderror" id="proof_document" name="proof_document" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                                <div class="form-text">Formats acceptés: PDF, JPG, JPEG, PNG, DOC, DOCX. Taille max: 5MB</div>
                                @error('proof_document')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-primary">Enregistrer le versement</button>
                            <a href="{{ route('banking.deposits.index') }}" class="btn btn-secondary">Annuler</a>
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
                    alert('Le montant doit être supérieur à 0');
                    amountInput.focus();
                }
                
                // Validation optionnelle du fichier
                if (fileInput.files.length > 0) {
                    const file = fileInput.files[0];
                    const validTypes = ['application/pdf', 'image/jpeg', 'image/jpg', 'image/png', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
                    const maxSize = 5 * 1024 * 1024; // 5MB
                    
                    if (!validTypes.includes(file.type)) {
                        e.preventDefault();
                        alert('Type de fichier non supporté. Veuillez choisir un fichier PDF, JPG, PNG, DOC ou DOCX.');
                        fileInput.focus();
                    }
                    
                    if (file.size > maxSize) {
                        e.preventDefault();
                        alert('Le fichier est trop volumineux. La taille maximale est de 5MB.');
                        fileInput.focus();
                    }
                }
            });
        });
    </script>
@endsection