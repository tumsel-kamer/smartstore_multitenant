@extends('layouts.app')

@section('title', 'Nouvelle Catégorie')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0">
                        <i class="fas fa-plus-circle text-primary me-2"></i>
                        Nouvelle Catégorie
                    </h1>
                    <p class="text-muted mb-0">Créez une catégorie et ajoutez plusieurs sous-catégories</p>
                </div>
                <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i>
                    Retour à la liste
                </a>
            </div>

            <!-- Formulaire principal -->
            <div class="card shadow mb-4">
                <div class="card-body">
                    <form action="{{ route('categories.store-multiple') }}" method="POST" id="categoryForm">
                        @csrf

                        <!-- Catégorie Principale -->
                        <div class="mb-4">
                            <h5 class="mb-3">
                                <i class="fas fa-folder text-primary me-2"></i>
                                Catégorie Principale
                            </h5>
                            
                            <div class="row">
                                <div class="col-md-8 mb-3">
                                    <label for="parent_name" class="form-label">
                                        <i class="fas fa-tag me-1"></i>
                                        Nom <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" 
                                           class="form-control @error('parent.name') is-invalid @enderror" 
                                           id="parent_name" 
                                           name="parent[name]"
                                           value="{{ old('parent.name') }}"
                                           placeholder="Ex: LAPTOP HP"
                                           required
                                           autofocus>
                                    @error('parent.name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="parent_status" class="form-label">
                                        <i class="fas fa-toggle-on me-1"></i>
                                        Statut
                                    </label>
                                    <select class="form-select @error('parent.status') is-invalid @enderror" 
                                            id="parent_status"
                                            name="parent[status]">
                                        <option value="active" {{ old('parent.status', 'active') == 'active' ? 'selected' : '' }}>Actif</option>
                                        <option value="inactive" {{ old('parent.status') == 'inactive' ? 'selected' : '' }}>Inactif</option>
                                    </select>
                                    @error('parent.status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label for="parent_description" class="form-label">
                                        <i class="fas fa-align-left me-1"></i>
                                        Description
                                    </label>
                                    <textarea class="form-control @error('parent.description') is-invalid @enderror" 
                                              id="parent_description" 
                                              name="parent[description]"
                                              rows="2"
                                              placeholder="Description de la catégorie (optionnel)">{{ old('parent.description') }}</textarea>
                                    @error('parent.description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <!-- Sous-catégories -->
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="mb-0">
                                    <i class="fas fa-folder-open text-success me-2"></i>
                                    Sous-catégories <span class="badge bg-info" id="subcategoryCount">0</span>
                                </h5>
                                <button type="button" class="btn btn-success btn-sm" id="addSubcategoryBtn">
                                    <i class="fas fa-plus me-1"></i>
                                    Ajouter une sous-catégorie
                                </button>
                            </div>

                            <div id="subcategoriesContainer">
                                <div class="text-center text-muted py-4" id="emptyState">
                                    <i class="fas fa-folder-open fa-3x mb-3 opacity-25"></i>
                                    <p>Aucune sous-catégorie ajoutée</p>
                                    <p class="small">Cliquez sur "Ajouter une sous-catégorie" pour commencer</p>
                                </div>
                            </div>
                        </div>

                        <!-- Boutons d'action -->
                        <div class="d-flex gap-2 justify-content-end">
                            <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-1"></i>
                                Annuler
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i>
                                Enregistrer tout
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Carte d'information -->
            <div class="card border-info">
                <div class="card-body">
                    <h6 class="card-title text-info">
                        <i class="fas fa-lightbulb me-2"></i>
                        Comment ça marche ?
                    </h6>
                    <ul class="mb-0 small">
                        <li>Créez d'abord votre <strong>catégorie principale</strong> (ex: LAPTOP HP)</li>
                        <li>Ajoutez autant de <strong>sous-catégories</strong> que vous voulez (ex: HP PROBOOK, HP ELITEBOOK, HP PAVILION)</li>
                        <li>Cliquez sur <strong>"Enregistrer tout"</strong> pour créer la catégorie et toutes ses sous-catégories en une seule fois</li>
                        <li>Vous pouvez retirer une sous-catégorie en cliquant sur l'icône de suppression</li>
                        <li>Si vous ne souhaitez pas ajouter de sous-catégories, laissez la section vide</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .subcategory-row {
        transition: all 0.3s ease;
        animation: slideIn 0.3s ease;
    }
    
    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .subcategory-row.removing {
        animation: slideOut 0.3s ease;
    }
    
    @keyframes slideOut {
        to {
            opacity: 0;
            transform: translateX(20px);
        }
    }
    
    .remove-btn {
        transition: all 0.2s ease;
    }
    
    .remove-btn:hover {
        transform: scale(1.1);
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    let subcategoryCounter = 0;

    // Fonction pour ajouter une nouvelle ligne de sous-catégorie
    function addSubcategoryRow() {
        subcategoryCounter++;
        
        const emptyState = document.getElementById('emptyState');
        if (emptyState) {
            emptyState.remove();
        }

        const container = document.getElementById('subcategoriesContainer');
        const row = document.createElement('div');
        row.className = 'subcategory-row card mb-3';
        row.id = `subcategory-${subcategoryCounter}`;
        
        row.innerHTML = `
            <div class="card-body">
                <div class="row align-items-start">
                    <div class="col-md-6 mb-2">
                        <label class="form-label small">
                            <i class="fas fa-tag me-1"></i>
                            Nom <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               class="form-control subcategory-name" 
                               name="subcategories[${subcategoryCounter}][name]"
                               placeholder="Ex: HP PROBOOK"
                               required>
                    </div>
                    <div class="col-md-3 mb-2">
                        <label class="form-label small">
                            <i class="fas fa-toggle-on me-1"></i>
                            Statut
                        </label>
                        <select class="form-select subcategory-status" name="subcategories[${subcategoryCounter}][status]">
                            <option value="active" selected>Actif</option>
                            <option value="inactive">Inactif</option>
                        </select>
                    </div>
                    <div class="col-md-2 mb-2">
                        <label class="form-label small opacity-0">Action</label>
                        <button type="button" 
                                class="btn btn-outline-danger w-100 remove-btn" 
                                onclick="removeSubcategory(${subcategoryCounter})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label small">
                            <i class="fas fa-align-left me-1"></i>
                            Description
                        </label>
                        <textarea class="form-control subcategory-description" 
                                  name="subcategories[${subcategoryCounter}][description]"
                                  rows="1"
                                  placeholder="Description (optionnel)"></textarea>
                    </div>
                </div>
            </div>
        `;
        
        container.appendChild(row);
        updateSubcategoryCount();
        
        // Focus sur le champ nom
        row.querySelector('.subcategory-name').focus();
    }

    // Fonction pour supprimer une sous-catégorie
    window.removeSubcategory = function(id) {
        const row = document.getElementById(`subcategory-${id}`);
        row.classList.add('removing');
        
        setTimeout(() => {
            row.remove();
            updateSubcategoryCount();
            
            // Si plus de sous-catégories, afficher l'état vide
            const container = document.getElementById('subcategoriesContainer');
            if (container.children.length === 0) {
                container.innerHTML = `
                    <div class="text-center text-muted py-4" id="emptyState">
                        <i class="fas fa-folder-open fa-3x mb-3 opacity-25"></i>
                        <p>Aucune sous-catégorie ajoutée</p>
                        <p class="small">Cliquez sur "Ajouter une sous-catégorie" pour commencer</p>
                    </div>
                `;
            }
        }, 300);
    };

    // Mettre à jour le compteur
    function updateSubcategoryCount() {
        const count = document.querySelectorAll('.subcategory-row').length;
        document.getElementById('subcategoryCount').textContent = count;
    }

    // Événement pour ajouter une sous-catégorie
    document.getElementById('addSubcategoryBtn').addEventListener('click', addSubcategoryRow);

    // Restaurer les anciennes valeurs en cas d'erreur de validation
    @if(old('subcategories'))
        @foreach(old('subcategories') as $index => $subcategory)
            addSubcategoryRow();
            const row = document.getElementById(`subcategory-${subcategoryCounter}`);
            row.querySelector('.subcategory-name').value = '{{ $subcategory['name'] ?? '' }}';
            row.querySelector('.subcategory-status').value = '{{ $subcategory['status'] ?? 'active' }}';
            row.querySelector('.subcategory-description').value = '{{ $subcategory['description'] ?? '' }}';
        @endforeach
    @endif
});
</script>
@endpush
@endsection