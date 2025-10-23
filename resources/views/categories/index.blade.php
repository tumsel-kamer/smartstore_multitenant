@extends('layouts.app')

@section('title', 'Gestion des Catégories')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">
                <i class="fas fa-tags text-primary me-2"></i>
                Gestion des Catégories
            </h1>
            <p class="text-muted mb-0">Gérez les catégories et sous-catégories de vos produits</p>
        </div>
        <a href="{{ route('categories.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i>
            Nouvelle Catégorie
        </a>
    </div>

    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Categories Card -->
    <div class="card shadow">
        <div class="card-body">
            @if($categories->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Nom</th>
                                <th>Description</th>
                                <th class="text-center">Statut</th>
                                <th class="text-center">Sous-catégories</th>
                                <th class="text-center">Produits directs</th>
                                <th class="text-center">Total produits</th>
                                <th class="text-center">Date de Création</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($categories as $category)
                                <!-- Catégorie Parente -->
                                <tr class="category-parent">
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-folder text-warning me-2 fs-5"></i>
                                            <strong>{{ $category->name }}</strong>
                                        </div>
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            {{ Str::limit($category->description, 50) ?: '-' }}
                                        </small>
                                    </td>
                                    <td class="text-center">
                                        @if($category->status === 'active')
                                            <span class="badge bg-success">
                                                <i class="fas fa-check-circle me-1"></i>Actif
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                <i class="fas fa-times-circle me-1"></i>Inactif
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-info">{{ $category->children->count() }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-primary">{{ $category->products_count }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-dark">{{ $category->total_products_count }}</span>
                                    </td>
                                    <td class="text-center">
                                        <small class="text-muted">
                                            {{ $category->created_at->format('d/m/Y') }}
                                        </small>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="{{ route('categories.show', $category) }}" 
                                               class="btn btn-outline-info"
                                               title="Voir">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('categories.edit', $category) }}" 
                                               class="btn btn-outline-warning"
                                               title="Modifier">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" 
                                                    class="btn btn-outline-danger"
                                                    onclick="deleteCategory({{ $category->id }})"
                                                    title="Supprimer">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Sous-catégories -->
                                @if($category->children->count() > 0)
                                    @foreach($category->children as $child)
                                        <tr class="category-child">
                                            <td>
                                                <div class="d-flex align-items-center ps-4">
                                                    <i class="fas fa-level-up-alt fa-rotate-90 text-muted me-2"></i>
                                                    <i class="fas fa-folder-open text-info me-2"></i>
                                                    {{ $child->name }}
                                                </div>
                                            </td>
                                            <td>
                                                <small class="text-muted">
                                                    {{ Str::limit($child->description, 40) ?: '-' }}
                                                </small>
                                            </td>
                                            <td class="text-center">
                                                @if($child->status === 'active')
                                                    <span class="badge bg-success">Actif</span>
                                                @else
                                                    <span class="badge bg-secondary">Inactif</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <span class="text-muted">-</span>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-primary">{{ $child->products->count() }}</span>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-dark">{{ $child->products->count() }}</span>
                                            </td>
                                            <td class="text-center">
                                                <small class="text-muted">
                                                    {{ $child->created_at->format('d/m/Y') }}
                                                </small>
                                            </td>
                                            <td class="text-center">
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <a href="{{ route('categories.show', $child) }}" 
                                                       class="btn btn-outline-info"
                                                       title="Voir">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('categories.edit', $child) }}" 
                                                       class="btn btn-outline-warning"
                                                       title="Modifier">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <button type="button" 
                                                            class="btn btn-outline-danger"
                                                            onclick="deleteCategory({{ $child->id }})"
                                                            title="Supprimer">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Légende -->
                <div class="card bg-light mt-3">
                    <div class="card-body">
                        <h6 class="card-title mb-3">
                            <i class="fas fa-info-circle me-2"></i>Légende
                        </h6>
                        <div class="row">
                            <div class="col-md-6">
                                <ul class="list-unstyled mb-0">
                                    <li class="mb-2">
                                        <i class="fas fa-folder text-warning me-2"></i>
                                        <strong>Catégorie principale</strong> - Catégorie parente (ex: LAPTOP HP)
                                    </li>
                                    <li class="mb-2">
                                        <i class="fas fa-folder-open text-info me-2"></i>
                                        <strong>Sous-catégorie</strong> - Catégorie enfant (ex: HP ProBook50)
                                    </li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <ul class="list-unstyled mb-0">
                                    <li class="mb-2">
                                        <span class="badge bg-primary">N</span>
                                        <strong class="ms-2">Produits directs</strong> - Produits directement dans cette catégorie
                                    </li>
                                    <li class="mb-2">
                                        <span class="badge bg-dark">N</span>
                                        <strong class="ms-2">Total produits</strong> - Inclut les produits des sous-catégories
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-tags text-muted" style="font-size: 4rem;"></i>
                    <p class="text-muted mt-3 mb-4">Aucune catégorie trouvée</p>
                    <a href="{{ route('categories.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i>
                        Créer votre première catégorie
                    </a>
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
                <p class="mb-0">Êtes-vous sûr de vouloir supprimer cette catégorie ?</p>
                <p class="text-danger mb-0">
                    <small>
                        <i class="fas fa-info-circle me-1"></i>
                        Cette action est irréversible. Les catégories contenant des produits ou des sous-catégories ne peuvent pas être supprimées.
                    </small>
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>Annuler
                </button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-1"></i>Supprimer
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .category-parent {
        background-color: #f8f9fa;
        font-weight: 500;
    }

    .category-child {
        background-color: #ffffff;
    }

    .category-child:hover {
        background-color: #f1f3f5;
    }

    .table > :not(caption) > * > * {
        padding: 1rem 0.75rem;
    }
</style>

<script>
    function deleteCategory(categoryId) {
        const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
        const form = document.getElementById('deleteForm');
        form.action = `/categories/${categoryId}`;
        modal.show();
    }
</script>
@endsection