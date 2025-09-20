@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="card shadow-sm">
                    <div class="card-header bg-warning text-dark">
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title mb-0">Modifier la dépense</h3>
                            <div>
                                <a href="{{ route('expenses.show', $expense) }}" class="btn btn-outline-dark btn-sm me-2">
                                    <i class="fas fa-eye me-1"></i>Voir
                                </a>
                                <a href="{{ route('expenses.index') }}" class="btn btn-outline-dark btn-sm">
                                    <i class="fas fa-arrow-left me-1"></i>Retour
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- CORRECTION: Ajout de enctype pour l'upload de fichier -->
                        <form action="{{ route('expenses.update', $expense) }}" method="POST" id="expenseForm" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="expense_date" class="form-label">Date <span class="text-danger">*</span></label>
                                        <input type="date" 
                                               class="form-control @error('expense_date') is-invalid @enderror" 
                                               id="expense_date" 
                                               name="expense_date" 
                                               value="{{ old('expense_date', $expense->expense_date->format('Y-m-d')) }}" 
                                               required>
                                        @error('expense_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="expense_category_id" class="form-label">Catégorie <span class="text-danger">*</span></label>
                                        <select class="form-select @error('expense_category_id') is-invalid @enderror" 
                                                id="expense_category_id" 
                                                name="expense_category_id" 
                                                required>
                                            <option value="">Sélectionner une catégorie</option>
                                            @foreach($categories as $category)
                                                <option value="{{ $category->id }}" 
                                                        {{ old('expense_category_id', $expense->expense_category_id) == $category->id ? 'selected' : '' }}
                                                        data-color="{{ $category->color }}"
                                                        data-icon="{{ $category->icon }}">
                                                    {{ $category->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('expense_category_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="amount" class="form-label">Montant (FCFA) <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <input type="number" 
                                                   step="0.01" 
                                                   min="0" 
                                                   class="form-control @error('amount') is-invalid @enderror" 
                                                   id="amount" 
                                                   name="amount" 
                                                   value="{{ old('amount', $expense->amount) }}" 
                                                   required>
                                            <span class="input-group-text">FCFA</span>
                                            @error('amount')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="payment_method" class="form-label">Mode de paiement</label>
                                        <select class="form-select @error('payment_method') is-invalid @enderror" 
                                                id="payment_method" 
                                                name="payment_method">
                                            <option value="">Sélectionner</option>
                                            <option value="cash" {{ old('payment_method', $expense->payment_method) == 'cash' ? 'selected' : '' }}>Espèces</option>
                                            <option value="card" {{ old('payment_method', $expense->payment_method) == 'card' ? 'selected' : '' }}>Carte</option>
                                            <option value="bank_transfer" {{ old('payment_method', $expense->payment_method) == 'bank_transfer' ? 'selected' : '' }}>Virement</option>
                                            <option value="check" {{ old('payment_method', $expense->payment_method) == 'check' ? 'selected' : '' }}>Chèque</option>
                                        </select>
                                        @error('payment_method')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="receipt_number" class="form-label">Numéro de reçu</label>
                                        <input type="text" 
                                               class="form-control @error('receipt_number') is-invalid @enderror" 
                                               id="receipt_number" 
                                               name="receipt_number" 
                                               value="{{ old('receipt_number', $expense->receipt_number) }}"
                                               placeholder="Ex: REC-2024-001">
                                        @error('receipt_number')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="vendor_name" class="form-label">Fournisseur</label>
                                        <input type="text" 
                                               class="form-control @error('vendor_name') is-invalid @enderror" 
                                               id="vendor_name" 
                                               name="vendor_name" 
                                               value="{{ old('vendor_name', $expense->vendor_name) }}"
                                               placeholder="Nom du fournisseur">
                                        @error('vendor_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- NOUVEAU: Ajout du champ pour l'upload de document -->
                            <div class="mb-3">
                                <label for="proof_document" class="form-label">Preuve de la dépense</label>
                                
                                <!-- Affichage du document existant s'il y en a un -->
                                @if(isset($expense->proof_document) && $expense->proof_document)
                                <div class="mb-2">
                                    <div class="alert alert-info d-flex justify-content-between align-items-center">
                                        <span>
                                            <i class="fas fa-paperclip me-1"></i>
                                            Document actuel: <strong>{{ basename($expense->proof_document) }}</strong>
                                        </span>
                                        <div>
                                            <a href="{{ asset('storage/' . $expense->proof_document) }}" 
                                               target="_blank" 
                                               class="btn btn-sm btn-outline-primary me-2">
                                                <i class="fas fa-eye me-1"></i>Voir
                                            </a>
                                            <a href="{{ asset('storage/' . $expense->proof_document) }}" 
                                               download 
                                               class="btn btn-sm btn-outline-secondary">
                                                <i class="fas fa-download me-1"></i>Télécharger
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                @endif
                                
                                <input type="file" 
                                       class="form-control @error('proof_document') is-invalid @enderror" 
                                       id="proof_document" 
                                       name="proof_document" 
                                       accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                                <div class="form-text">
                                    Formats acceptés: PDF, JPG, JPEG, PNG, DOC, DOCX. Taille max: 5MB
                                    @if(isset($expense->proof_document) && $expense->proof_document)
                                        <br><small class="text-muted">Laisser vide pour conserver le document actuel</small>
                                    @endif
                                </div>
                                @error('proof_document')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                                <textarea class="form-control @error('description') is-invalid @enderror" 
                                          id="description" 
                                          name="description" 
                                          rows="3" 
                                          required
                                          placeholder="Décrivez la dépense...">{{ old('description', $expense->description) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="notes" class="form-label">Notes additionnelles</label>
                                <textarea class="form-control @error('notes') is-invalid @enderror" 
                                          id="notes" 
                                          name="notes" 
                                          rows="2"
                                          placeholder="Notes supplémentaires (optionnel)">{{ old('notes', $expense->notes) }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input @error('is_recurring') is-invalid @enderror" 
                                           type="checkbox" 
                                           value="1" 
                                           id="is_recurring"
                                           name="is_recurring"
                                           {{ old('is_recurring', $expense->is_recurring) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_recurring">
                                        Dépense récurrente
                                    </label>
                                    @error('is_recurring')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-3" id="recurring_frequency_group" style="display: {{ old('is_recurring', $expense->is_recurring) ? 'block' : 'none' }};">
                                <label for="recurring_frequency" class="form-label">Fréquence de récurrence</label>
                                <select class="form-select @error('recurring_frequency') is-invalid @enderror" 
                                        id="recurring_frequency" 
                                        name="recurring_frequency">
                                    <option value="">Sélectionner</option>
                                    <option value="daily" {{ old('recurring_frequency', $expense->recurring_frequency) == 'daily' ? 'selected' : '' }}>Quotidienne</option>
                                    <option value="weekly" {{ old('recurring_frequency', $expense->recurring_frequency) == 'weekly' ? 'selected' : '' }}>Hebdomadaire</option>
                                    <option value="monthly" {{ old('recurring_frequency', $expense->recurring_frequency) == 'monthly' ? 'selected' : '' }}>Mensuelle</option>
                                    <option value="yearly" {{ old('recurring_frequency', $expense->recurring_frequency) == 'yearly' ? 'selected' : '' }}>Annuelle</option>
                                </select>
                                @error('recurring_frequency')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="alert alert-info">
                                <small>
                                    <i class="fas fa-info-circle me-1"></i>
                                    <strong>Créée le:</strong> {{ $expense->created_at->format('d/m/Y à H:i') }}
                                    @if($expense->updated_at != $expense->created_at)
                                        | <strong>Modifiée le:</strong> {{ $expense->updated_at->format('d/m/Y à H:i') }}
                                    @endif
                                </small>
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="{{ route('expenses.index') }}" class="btn btn-secondary me-md-2">
                                    <i class="fas fa-times me-1"></i>Annuler
                                </a>
                                <button type="submit" class="btn btn-warning">
                                    <i class="fas fa-save me-1"></i>Mettre à jour
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const isRecurringCheckbox = document.getElementById('is_recurring');
            const recurringFrequencyGroup = document.getElementById('recurring_frequency_group');
            const form = document.querySelector('form');
            const amountInput = document.getElementById('amount');
            const fileInput = document.getElementById('proof_document');
            
            function toggleRecurringFrequency() {
                if (isRecurringCheckbox.checked) {
                    recurringFrequencyGroup.style.display = 'block';
                } else {
                    recurringFrequencyGroup.style.display = 'none';
                    document.getElementById('recurring_frequency').value = '';
                }
            }
            
            isRecurringCheckbox.addEventListener('change', toggleRecurringFrequency);
            
            // Validation côté client
            form.addEventListener('submit', function(e) {
                const amount = parseFloat(amountInput.value);
                if (amount <= 0) {
                    e.preventDefault();
                    alert('Le montant doit être supérieur à 0');
                    amountInput.focus();
                    return;
                }
                
                // Validation du fichier si un nouveau fichier est sélectionné
                if (fileInput.files.length > 0) {
                    const file = fileInput.files[0];
                    const validTypes = [
                        'application/pdf', 
                        'image/jpeg', 
                        'image/jpg', 
                        'image/png', 
                        'application/msword', 
                        'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
                    ];
                    const maxSize = 5 * 1024 * 1024; // 5MB
                    
                    if (!validTypes.includes(file.type)) {
                        e.preventDefault();
                        alert('Type de fichier non supporté. Veuillez choisir un fichier PDF, JPG, PNG, DOC ou DOCX.');
                        fileInput.focus();
                        return;
                    }
                    
                    if (file.size > maxSize) {
                        e.preventDefault();
                        alert('Le fichier est trop volumineux. La taille maximale est de 5MB.');
                        fileInput.focus();
                        return;
                    }
                }
            });
            
            // Prévisualisation du fichier (optionnel)
            fileInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    console.log('Nouveau fichier sélectionné:', file.name, 'Taille:', file.size, 'Type:', file.type);
                }
            });
        });
    </script>
    @endpush
@endsection