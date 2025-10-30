@extends('layouts.app')

@section('title', 'Nouvelle Catégorie')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0">
                        <i class="fas fa-plus-circle text-primary me-2"></i>
                        Nouvelle Catégorie
                    </h1>
                    <p class="text-muted mb-0">Ajoutez une nouvelle catégorie ou sous-catégorie pour vos produits</p>
                </div>
                <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i>
                    Retour à la liste
                </a>
            </div>

            <!-- Form Card -->
            <div class="card shadow">
                <div class="card-body">
                    <form action="{{ route('categories.store') }}" method="POST">
                        @csrf

                        <div class="row">
                            <!-- Type de catégorie -->
                            <div class="col-md-12 mb-4">
                                <label class="form-label">
                                    <i class="fas fa-layer-group me-1"></i>
                                    Type de catégorie <span class="text-danger">*</span>
                                </label>
                                <div class="btn-group w-100" role="group" id="categoryTypeGroup">
                                    <input type="radio" class="btn-check" name="category_type" id="type_parent" value="parent" checked>
                                    <label class="btn btn-outline-primary" for="type_parent">
                                        <i class="fas fa-folder me-1"></i>
                                        Catégorie Principale
                                    </label>

                                    <input type="radio" class="btn-check" name="category_type" id="type_child" value="child">
                                    <label class="btn btn-outline-primary" for="type_child">
                                        <i class="fas fa-folder-open me-1"></i>
                                        Sous-catégorie
                                    </label>
                                </div>
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Choisissez "Catégorie Principale" pour le niveau 1 (ex: LAPTOP HP) ou "Sous-catégorie" pour le niveau 2 (ex: HP PROBOOK)
                                </div>
                            </div>

                            <!-- Catégorie parente (visible uniquement pour sous-catégorie) -->
                            <div class="col-md-12 mb-3 d-none" id="parentCategoryField">
                                <label for="parent_id" class="form-label">
                                    <i class="fas fa-folder me-1"></i>
                                    Catégorie Parente <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('parent_id') is-invalid @enderror" 
                                        id="parent_id" 
                                        name="parent_id">
                                    <option value="">-- Sélectionnez une catégorie parente --</option>
                                    @foreach($parentCategories as $parent)
                                        <option value="{{ $parent->id }}" {{ old('parent_id') == $parent->id ? 'selected' : '' }}>
                                            {{ $parent->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('parent_id')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Nom de la catégorie -->
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">
                                    <i class="fas fa-tag me-1"></i>
                                    Nom <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control @error('name') is-invalid @enderror" 
                                       id="name" 
                                       name="name" 
                                       value="{{ old('name') }}"
                                       placeholder="Ex: LAPTOP HP ou HP PROBOOK"
                                       required
                                       autofocus>
                                @error('name')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Statut -->
                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label">
                                    <i class="fas fa-toggle-on me-1"></i>
                                    Statut <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('status') is-invalid @enderror" 
                                        id="status" 
                                        name="status" 
                                        required>
                                    <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>
                                        Actif
                                    </option>
                                    <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>
                                        Inactif
                                    </option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="mb-4">
                            <label for="description" class="form-label">
                                <i class="fas fa-align-left me-1"></i>
                                Description
                            </label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" 
                                      name="description" 
                                      rows="4"
                                      placeholder="Description de la catégorie (optionnel)">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="form-text">
                                <i class="fas fa-info-circle me-1"></i>
                                Décrivez brièvement cette catégorie pour aider à l'organisation de vos produits.
                            </div>
                        </div>

                        <<!-- Action Buttons -->
                        <div class="d-flex gap-2 justify-content-end">
                            <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-1"></i>
                                Annuler
                            </a>
                            
                            <button type="submit" name="action" value="save_and_add_another" class="btn btn-info">
                                <i class="fas fa-plus me-1"></i>
                                Enregistrer et Ajouter une autre
                            </button>
                            
                            <button type="submit" name="action" value="save_and_add_subcategory" class="btn btn-success" id="btnAddSubcategory">
                                <i class="fas fa-folder-plus me-1"></i>
                                Enregistrer et Ajouter une Sous-catégorie
                            </button>
                            
                            <button type="submit" name="action" value="save" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i>
                                Enregistrer
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Info Card -->
            <div class="card mt-4 border-info">
                <div class="card-body">
                    <h6 class="card-title text-info">
                        <i class="fas fa-lightbulb me-2"></i>
                        Conseils d'organisation
                    </h6>
                    <ul class="mb-0 small">
                        <li><strong>Catégorie Principale (Niveau 1) :</strong> Utilisez pour les grandes familles de produits (ex: LAPTOP HP, LAPTOP DELL, SMARTPHONES)</li>
                        <li><strong>Sous-catégorie (Niveau 2) :</strong> Utilisez pour les subdivisions (ex: HP PROBOOK, HP ELITEBOOK, HP PAVILION)</li>
                        <li>Une bonne organisation facilite la recherche et la gestion de vos produits</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    /* Animation pour le champ de sous-catégorie */
    #child-category-group {
        transition: all 0.3s ease-in-out;
    }
    
    /* Style pour les selects */
    .form-select:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
    }
    
    /* Message d'aide animé */
    #category-help-message {
        transition: all 0.3s ease-in-out;
    }
    
    /* Loading state pour le select */
    select:disabled {
        background-color: #e9ecef;
        cursor: not-allowed;
    }
</style>
@endpush
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const typeParentRadio = document.getElementById('type_parent');
    const typeChildRadio = document.getElementById('type_child');
    const parentCategoryField = document.getElementById('parentCategoryField');
    const parentIdSelect = document.getElementById('parent_id');
    const btnAddSubcategory = document.getElementById('btnAddSubcategory');
    
    // Function to toggle parent category field
    function toggleParentField() {
        if (typeChildRadio.checked) {
            parentCategoryField.classList.remove('d-none');
            parentIdSelect.required = true;
            // Masquer le bouton "Ajouter sous-catégorie" si on crée une sous-catégorie
            if (btnAddSubcategory) {
                btnAddSubcategory.style.display = 'none';
            }
        } else {
            parentCategoryField.classList.add('d-none');
            parentIdSelect.required = false;
            parentIdSelect.value = '';
            // Afficher le bouton "Ajouter sous-catégorie" si on crée une catégorie principale
            if (btnAddSubcategory) {
                btnAddSubcategory.style.display = 'inline-block';
            }
        }
    }
    
    // Listen for radio button changes
    typeParentRadio.addEventListener('change', toggleParentField);
    typeChildRadio.addEventListener('change', toggleParentField);
    
    // Gérer la pré-sélection depuis la session
    @if(session('preselect_parent'))
        typeChildRadio.checked = true;
        toggleParentField();
        parentIdSelect.value = '{{ session('preselect_parent') }}';
        
        // Mettre en évidence le champ parent
        parentIdSelect.classList.add('border-success');
        setTimeout(() => {
            parentIdSelect.classList.remove('border-success');
        }, 3000);
    @endif
    
    @if(session('preselect_type') === 'child')
        typeChildRadio.checked = true;
        toggleParentField();
    @endif
    
    // Check on page load (for old input)
    @if(old('parent_id'))
        typeChildRadio.checked = true;
        toggleParentField();
    @endif
    
    // État initial
    toggleParentField();
});
</script>
@endpush
@endsection