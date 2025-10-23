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
                    <p class="text-muted mb-0">Modifiez les informations de la catégorie "{{ $category->name }}"</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('categories.show', $category) }}" class="btn btn-outline-secondary">
                        <i class="fas fa-eye me-1"></i>
                        Voir
                    </a>
                    <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i>
                        Retour à la liste
                    </a>
                </div>
            </div>

            <!-- Info Alert -->
            @if($category->children->count() > 0)
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Information :</strong> Cette catégorie contient {{ $category->children->count() }} sous-catégorie(s). 
                    Vous ne pouvez pas la définir comme sous-catégorie d'une autre.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Form Card -->
            <div class="card shadow">
                <div class="card-body">
                    <form action="{{ route('categories.update', $category) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <!-- Catégorie Parente -->
                            <div class="col-md-12 mb-3">
                                <label for="parent_id" class="form-label">
                                    <i class="fas fa-folder me-1"></i>
                                    Catégorie Parente (optionnel)
                                </label>
                                <select class="form-select @error('parent_id') is-invalid @enderror" 
                                        id="parent_id" 
                                        name="parent_id"
                                        {{ $category->children->count() > 0 ? 'disabled' : '' }}>
                                    <option value="">-- Aucune (Catégorie principale) --</option>
                                    @foreach($parentCategories as $parent)
                                        <option value="{{ $parent->id }}" 
                                                {{ old('parent_id', $category->parent_id) == $parent->id ? 'selected' : '' }}>
                                            {{ $parent->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('parent_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                @if($category->children->count() > 0)
                                    <div class="form-text text-warning">
                                        <i class="fas fa-exclamation-triangle me-1"></i>
                                        Cette catégorie a des sous-catégories et ne peut pas être déplacée.
                                    </div>
                                @else
                                    <div class="form-text">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Laissez vide pour une catégorie principale, ou sélectionnez pour en faire une sous-catégorie
                                    </div>
                                @endif
                            </div>

                            <!-- Nom de la catégorie -->
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">
                                    <i class="fas fa-tag me-1"></i>
                                    Nom de la catégorie <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control @error('name') is-invalid @enderror" 
                                       id="name" 
                                       name="name" 
                                       value="{{ old('name', $category->name) }}"
                                       placeholder="Ex: LAPTOP HP ou HP ProBook50"
                                       required
                                       autofocus>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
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
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Les catégories inactives n'apparaîtront pas dans les sélecteurs de produits
                                </div>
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
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                <i class="fas fa-info-circle me-1"></i>
                                Décrivez brièvement cette catégorie pour aider à l'organisation de vos produits.
                            </div>
                        </div>

                        <!-- Statistics Card -->
                        <div class="card bg-light mb-4">
                            <div class="card-body">
                                <h6 class="card-title">
                                    <i class="fas fa-chart-bar me-2"></i>
                                    Statistiques de la catégorie
                                </h6>
                                <div class="row text-center">
                                    <div class="col-md-4">
                                        <div class="border-end">
                                            <h4 class="mb-0 text-info">{{ $category->children->count() }}</h4>
                                            <small class="text-muted">Sous-catégories</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="border-end">
                                            <h4 class="mb-0 text-primary">{{ $category->products->count() }}</h4>
                                            <small class="text-muted">Produits directs</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <h4 class="mb-0 text-dark">{{ $category->total_products_count }}</h4>
                                        <small class="text-muted">Total produits</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex gap-2 justify-content-between">
                            <button type="button" 
                                    class="btn btn-outline-danger"
                                    onclick="deleteCategory()">
                                <i class="fas fa-trash me-1"></i>
                                Supprimer
                            </button>
                            <div class="d-flex gap-2">
                                <a href="{{ route('categories.show', $category) }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-times me-1"></i>
                                    Annuler
                                </a>
                                <button type="submit" class="btn btn-warning">
                                    <i class="fas fa-save me-1"></i>
                                    Enregistrer les modifications
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Related Information -->
            @if($category->children->count() > 0 || $category->products->count() > 0)
                <div class="card shadow mt-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-link me-2"></i>
                            Éléments liés
                        </h5>
                    </div>
                    <div class="card-body">
                        @if($category->children->count() > 0)
                            <div class="mb-3">
                                <h6 class="text-info">
                                    <i class="fas fa-folder-open me-1"></i>
                                    Sous-catégories ({{ $category->children->count() }})
                                </h6>
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach($category->children as $child)
                                        <a href="{{ route('categories.show', $child) }}" 
                                           class="badge bg-info text-decoration-none">
                                            {{ $child->name }} ({{ $child->products->count() }} produits)
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if($category->products->count() > 0)
                            <div>
                                <h6 class="text-primary">
                                    <i class="fas fa-box me-1"></i>
                                    Produits directs ({{ $category->products->count() }})
                                </h6>
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach($category->products->take(10) as $product)
                                        <a href="{{ route('products.show', $product) }}" 
                                           class="badge bg-primary text-decoration-none">
                                            {{ $product->name }}
                                        </a>
                                    @endforeach
                                    @if($category->products->count() > 10)
                                        <span class="badge bg-secondary">
                                            +{{ $category->products->count() - 10 }} autres...
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal de confirmation de suppression -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Confirmer la suppression
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="mb-2">Êtes-vous sûr de vouloir supprimer la catégorie <strong>"{{ $category->name }}"</strong> ?</p>
                @if($category->children->count() > 0)
                    <div class="alert alert-danger mb-2">
                        <i class="fas fa-exclamation-circle me-1"></i>
                        Cette catégorie contient <strong>{{ $category->children->count() }}</strong> sous-catégorie(s) et ne peut pas être supprimée.
                    </div>
                @endif
                @if($category->products->count() > 0)
                    <div class="alert alert-danger mb-2">
                        <i class="fas fa-exclamation-circle me-1"></i>
                        Cette catégorie contient <strong>{{ $category->products->count() }}</strong> produit(s) et ne peut pas être supprimée.
                    </div>
                @endif
                @if($category->children->count() == 0 && $category->products->count() == 0)
                    <p class="text-danger mb-0">
                        <small>
                            <i class="fas fa-info-circle me-1"></i>
                            Cette action est irréversible.
                        </small>
                    </p>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>Annuler
                </button>
                @if($category->children->count() == 0 && $category->products->count() == 0)
                    <form action="{{ route('categories.destroy', $category) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash me-1"></i>Supprimer définitivement
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
    function deleteCategory() {
        const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
        modal.show();
    }
</script>
@endsection