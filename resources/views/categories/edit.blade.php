@extends('layouts.app')

@section('title', 'Modifier la Catégorie')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0">
                        <i class="fas fa-edit text-warning me-2"></i>
                        Modifier la Catégorie
                    </h1>
                    <p class="text-muted mb-0">
                        Modifiez les informations de 
                        @if($category->isParent())
                            la catégorie principale
                        @else
                            la sous-catégorie
                        @endif
                        "{{ $category->name }}"
                    </p>
                </div>
                <div class="btn-group">
                    <a href="{{ route('categories.show', $category) }}" class="btn btn-outline-info">
                        <i class="fas fa-eye me-1"></i>
                        Voir
                    </a>
                    <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i>
                        Retour
                    </a>
                </div>
            </div>

            <!-- Form Card -->
            <div class="card shadow">
                <div class="card-body">
                    <form action="{{ route('categories.update', $category) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <!-- Type de catégorie (Read-only si a des enfants) -->
                            <div class="col-md-12 mb-4">
                                <label class="form-label">
                                    <i class="fas fa-layer-group me-1"></i>
                                    Type de catégorie
                                </label>
                                <div class="btn-group w-100" role="group" id="categoryTypeGroup">
                                    <input type="radio" 
                                           class="btn-check" 
                                           name="category_type" 
                                           id="type_parent" 
                                           value="parent" 
                                           {{ $category->isParent() ? 'checked' : '' }}
                                           {{ $category->hasChildren() ? 'disabled' : '' }}>
                                    <label class="btn btn-outline-primary" for="type_parent">
                                        <i class="fas fa-folder me-1"></i>
                                        Catégorie Principale
                                    </label>

                                    <input type="radio" 
                                           class="btn-check" 
                                           name="category_type" 
                                           id="type_child" 
                                           value="child" 
                                           {{ $category->isChild() ? 'checked' : '' }}
                                           {{ $category->hasChildren() ? 'disabled' : '' }}>
                                    <label class="btn btn-outline-primary" for="type_child">
                                        <i class="fas fa-folder-open me-1"></i>
                                        Sous-catégorie
                                    </label>
                                </div>
                                @if($category->hasChildren())
                                    <div class="form-text text-warning">
                                        <i class="fas fa-exclamation-triangle me-1"></i>
                                        Cette catégorie contient des sous-catégories, vous ne pouvez pas modifier son type.
                                    </div>
                                @endif
                            </div>

                            <!-- Catégorie parente (visible uniquement pour sous-catégorie) -->
                            <div class="col-md-12 mb-3 {{ $category->isParent() ? 'd-none' : '' }}" id="parentCategoryField">
                                <label for="parent_id" class="form-label">
                                    <i class="fas fa-folder me-1"></i>
                                    Catégorie Parente <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('parent_id') is-invalid @enderror" 
                                        id="parent_id" 
                                        name="parent_id"
                                        {{ $category->hasChildren() ? 'disabled' : '' }}>
                                    <option value="">-- Sélectionnez une catégorie parente --</option>
                                    @foreach($parentCategories as $parent)
                                        <option value="{{ $parent->id }}" 
                                                {{ old('parent_id', $category->parent_id) == $parent->id ? 'selected' : '' }}>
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
                                       value="{{ old('name', $category->name) }}"
                                       placeholder="Ex: LAPTOP HP ou HP PROBOOK"
                                       required>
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
                                    <option value="active" {{ old('status', $category->status) == 'active' ? 'selected' : '' }}>
                                        Actif
                                    </option>
                                    <option value="inactive" {{ old('status', $category->status) == 'inactive' ? 'selected' : '' }}>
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
                                      placeholder="Description de la catégorie (optionnel)">{{ old('description', $category->description) }}</textarea>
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

                        <!-- Action Buttons -->
                        <div class="d-flex gap-2 justify-content-end">
                            <a href="{{ route('categories.show', $category) }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-1"></i>
                                Annuler
                            </a>
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-save me-1"></i>
                                Mettre à jour
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Category Info Card -->
            <div class="card mt-4 border-info">
                <div class="card-body">
                    <h6 class="card-title text-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Informations sur la catégorie
                    </h6>
                    <div class="row text-sm">
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Type:</strong> 
                                @if($category->isParent())
                                    <span class="badge bg-primary">Catégorie Principale</span>
                                @else
                                    <span class="badge bg-info">Sous-catégorie</span>
                                @endif
                            </p>
                            @if($category->parent)
                                <p class="mb-1"><strong>Catégorie parente:</strong> {{ $category->parent->name }}</p>
                            @endif
                            @if($category->children->count() > 0)
                                <p class="mb-1"><strong>Sous-catégories:</strong> {{ $category->children->count() }}</p>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Date de création:</strong> {{ $category->created_at->format('d/m/Y à H:i') }}</p>
                            <p class="mb-1"><strong>Dernière modification:</strong> {{ $category->updated_at->format('d/m/Y à H:i') }}</p>
                            <p class="mb-1"><strong>Produits directs:</strong> {{ $category->products()->count() }}</p>
                            @if($category->isParent())
                                <p class="mb-1"><strong>Total produits (avec sous-cat.):</strong> {{ $category->total_products_count }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const typeParentRadio = document.getElementById('type_parent');
    const typeChildRadio = document.getElementById('type_child');
    const parentCategoryField = document.getElementById('parentCategoryField');
    const parentIdSelect = document.getElementById('parent_id');
    const hasChildren = {{ $category->hasChildren() ? 'true' : 'false' }};
    
    // Function to toggle parent category field
    function toggleParentField() {
        if (hasChildren) {
            // Don't allow changing type if has children
            return;
        }
        
        if (typeChildRadio.checked) {
            parentCategoryField.classList.remove('d-none');
            parentIdSelect.required = true;
        } else {
            parentCategoryField.classList.add('d-none');
            parentIdSelect.required = false;
            parentIdSelect.value = '';
        }
    }
    
    // Listen for radio button changes
    if (!hasChildren) {
        typeParentRadio.addEventListener('change', toggleParentField);
        typeChildRadio.addEventListener('change', toggleParentField);
    }
});
</script>
@endpush
@endsection