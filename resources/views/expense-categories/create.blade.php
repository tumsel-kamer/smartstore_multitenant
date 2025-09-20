@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title mb-0"><i class="fas fa-tag me-2"></i>Créer une Catégorie de Dépense</h3>
                            <a href="{{ route('expense-categories.index') }}" class="btn btn-outline-light btn-sm">
                                <i class="fas fa-arrow-left me-1"></i>Retour
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- Display general error message -->
                        @if($errors->any())
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <strong>Veuillez corriger les erreurs suivantes:</strong>
                                <ul class="mb-0 mt-1">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('expense-categories.store') }}" method="POST" id="categoryForm">
                            @csrf
                            
                            <div class="mb-3">
                                <label for="name" class="form-label">Nom de la catégorie <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control @error('name') is-invalid @enderror" 
                                       id="name" 
                                       name="name" 
                                       value="{{ old('name') }}" 
                                       required
                                       placeholder="Ex: Nourriture, Transport, Loisirs...">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" 
                                          id="description" 
                                          name="description" 
                                          rows="2"
                                          placeholder="Description de la catégorie...">{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="color" class="form-label">Couleur</label>
                                        <input type="color" 
                                               class="form-control form-control-color @error('color') is-invalid @enderror" 
                                               id="color" 
                                               name="color" 
                                               value="{{ old('color', '#6c757d') }}"
                                               title="Choisir une couleur">
                                        @error('color')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="icon" class="form-label">Icône <span class="text-danger">*</span></label>
                                        <select class="form-select @error('icon') is-invalid @enderror" 
                                                id="icon" 
                                                name="icon"
                                                required>
                                            <option value="">Sélectionner une icône</option>
                                            <option value="fas fa-utensils" {{ old('icon') == 'fas fa-utensils' ? 'selected' : '' }}>🍴 Nourriture</option>
                                            <option value="fas fa-car" {{ old('icon') == 'fas fa-car' ? 'selected' : '' }}>🚗 Transport</option>
                                            <option value="fas fa-home" {{ old('icon') == 'fas fa-home' ? 'selected' : '' }}>🏠 Logement</option>
                                            <option value="fas fa-shopping-cart" {{ old('icon') == 'fas fa-shopping-cart' ? 'selected' : '' }}>🛒 Shopping</option>
                                            <option value="fas fa-heart" {{ old('icon') == 'fas fa-heart' ? 'selected' : '' }}>❤️ Santé</option>
                                            <option value="fas fa-graduation-cap" {{ old('icon') == 'fas fa-graduation-cap' ? 'selected' : '' }}>🎓 Éducation</option>
                                            <option value="fas fa-film" {{ old('icon') == 'fas fa-film' ? 'selected' : '' }}>🎬 Loisirs</option>
                                            <option value="fas fa-money-bill-wave" {{ old('icon') == 'fas fa-money-bill-wave' ? 'selected' : '' }}>💰 Divers</option>
                                        </select>
                                        @error('icon')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="budget_limit" class="form-label">Limite de budget (FCFA)</label>
                                        <div class="input-group">
                                            <input type="number" 
                                                   step="0.01" 
                                                   min="0" 
                                                   class="form-control @error('budget_limit') is-invalid @enderror" 
                                                   id="budget_limit" 
                                                   name="budget_limit" 
                                                   value="{{ old('budget_limit') }}"
                                                   placeholder="0.00">
                                            <span class="input-group-text">FCFA</span>
                                            @error('budget_limit')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <small class="text-muted">Laissez vide si pas de limite</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Statut</label>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input @error('is_active') is-invalid @enderror" 
                                                   type="checkbox" 
                                                   role="switch" 
                                                   id="is_active"
                                                   name="is_active"
                                                   value="1"
                                                   {{ old('is_active', true) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="is_active">
                                                Catégorie active
                                            </label>
                                            @error('is_active')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="{{ route('expense-categories.index') }}" class="btn btn-secondary me-md-2">
                                    <i class="fas fa-times me-1"></i>Annuler
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-1"></i>Créer la catégorie
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('categoryForm');
        
        form.addEventListener('submit', function(event) {
            let isValid = true;
            const iconSelect = document.getElementById('icon');
            
            // Validate icon selection
            if (!iconSelect.value) {
                isValid = false;
                iconSelect.classList.add('is-invalid');
                
                // Create error message if it doesn't exist
                if (!document.getElementById('iconError')) {
                    const errorDiv = document.createElement('div');
                    errorDiv.id = 'iconError';
                    errorDiv.className = 'invalid-feedback';
                    errorDiv.textContent = 'Veuillez sélectionner une icône.';
                    iconSelect.parentNode.appendChild(errorDiv);
                }
            } else {
                iconSelect.classList.remove('is-invalid');
                const errorDiv = document.getElementById('iconError');
                if (errorDiv) {
                    errorDiv.remove();
                }
            }
            
            if (!isValid) {
                event.preventDefault();
                
                // Scroll to the first error
                const firstInvalid = form.querySelector('.is-invalid');
                if (firstInvalid) {
                    firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
        });
    });
</script>
@endsection