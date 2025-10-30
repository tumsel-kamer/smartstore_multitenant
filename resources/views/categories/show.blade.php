@extends('layouts.app')

@section('title', 'Détails de la Catégorie')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0">
                        <i class="fas fa-tag text-primary me-2"></i>
                        {{ $category->name }}
                    </h1>
                    <p class="text-muted mb-0">
                        @if($category->parent)
                            <i class="fas fa-level-up-alt fa-rotate-90"></i>
                            {{ $category->parent->name }} > {{ $category->name }}
                        @else
                            Catégorie principale
                        @endif
                    </p>
                </div>
                <div class="btn-group">
                    <a href="{{ route('categories.edit', $category) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-1"></i>
                        Modifier
                    </a>
                    <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i>
                        Retour à la liste
                    </a>
                </div>
            </div>

            <div class="row">
                <!-- Category Information Card -->
                <div class="col-md-6 mb-4">
                    <div class="card shadow h-100">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-info-circle me-2"></i>
                                Informations Générales
                            </h5>
                        </div>
                        <div class="card-body">
                            <dl class="row mb-0">
                                <dt class="col-sm-5">Nom</dt>
                                <dd class="col-sm-7 fw-bold">{{ $category->name }}</dd>

                                <dt class="col-sm-5">Type</dt>
                                <dd class="col-sm-7">
                                    @if($category->isParent())
                                        <span class="badge bg-primary">
                                            <i class="fas fa-folder me-1"></i>
                                            Catégorie Principale
                                        </span>
                                    @else
                                        <span class="badge bg-info">
                                            <i class="fas fa-folder-open me-1"></i>
                                            Sous-catégorie
                                        </span>
                                    @endif
                                </dd>

                                @if($category->parent)
                                    <dt class="col-sm-5">Catégorie Parente</dt>
                                    <dd class="col-sm-7">
                                        <a href="{{ route('categories.show', $category->parent) }}" class="text-decoration-none">
                                            <i class="fas fa-link me-1"></i>
                                            {{ $category->parent->name }}
                                        </a>
                                    </dd>
                                @endif

                                <dt class="col-sm-5">Description</dt>
                                <dd class="col-sm-7">{{ $category->description ?? 'Aucune description' }}</dd>

                                <dt class="col-sm-5">Statut</dt>
                                <dd class="col-sm-7">
                                    @if($category->status === 'active')
                                        <span class="badge bg-success">Actif</span>
                                    @else
                                        <span class="badge bg-secondary">Inactif</span>
                                    @endif
                                </dd>

                                <dt class="col-sm-5">Créé le</dt>
                                <dd class="col-sm-7">{{ $category->created_at->format('d/m/Y à H:i') }}</dd>

                                <dt class="col-sm-5">Modifié le</dt>
                                <dd class="col-sm-7">{{ $category->updated_at->format('d/m/Y à H:i') }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>

                <!-- Statistics Card -->
                <div class="col-md-6 mb-4">
                    <div class="card shadow h-100">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-chart-bar me-2"></i>
                                Statistiques
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-md-6 mb-3">
                                    <div class="border rounded p-3">
                                        <i class="fas fa-box fa-2x text-primary mb-2"></i>
                                        <h3 class="mb-0">{{ $category->products->count() }}</h3>
                                        <small class="text-muted">Produits Directs</small>
                                    </div>
                                </div>

                                @if($category->isParent())
                                    <div class="col-md-6 mb-3">
                                        <div class="border rounded p-3">
                                            <i class="fas fa-layer-group fa-2x text-info mb-2"></i>
                                            <h3 class="mb-0">{{ $category->children->count() }}</h3>
                                            <small class="text-muted">Sous-catégories</small>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="border rounded p-3 bg-light">
                                            <i class="fas fa-boxes fa-2x text-success mb-2"></i>
                                            <h3 class="mb-0">{{ $category->total_products_count }}</h3>
                                            <small class="text-muted">Total Produits (avec sous-catégories)</small>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Subcategories Section (if parent) -->
            @if($category->isParent() && $category->children->count() > 0)
                <div class="card shadow mb-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-folder-open me-2"></i>
                            Sous-catégories ({{ $category->children->count() }})
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Nom</th>
                                        <th>Description</th>
                                        <th class="text-center">Statut</th>
                                        <th class="text-center">Produits</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($category->children as $subcategory)
                                        <tr>
                                            <td>
                                                <i class="fas fa-level-up-alt fa-rotate-90 text-muted me-2"></i>
                                                <strong>{{ $subcategory->name }}</strong>
                                            </td>
                                            <td>
                                                <span class="text-muted">
                                                    {{ Str::limit($subcategory->description, 50) ?: 'Aucune description' }}
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                @if($subcategory->status === 'active')
                                                    <span class="badge bg-success">Actif</span>
                                                @else
                                                    <span class="badge bg-secondary">Inactif</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-primary">{{ $subcategory->products->count() }}</span>
                                            </td>
                                            <td class="text-center">
                                                <div class="btn-group btn-group-sm">
                                                    <a href="{{ route('categories.show', $subcategory) }}" 
                                                       class="btn btn-outline-primary"
                                                       title="Voir">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('categories.edit', $subcategory) }}" 
                                                       class="btn btn-outline-warning"
                                                       title="Modifier">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Products List -->
            @if($category->products->count() > 0)
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-boxes me-2"></i>
                            Produits de cette catégorie ({{ $category->products->count() }})
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Nom</th>
                                        <th>Code</th>
                                        <th class="text-end">Prix</th>
                                        <th class="text-center">Stock</th>
                                        <th class="text-center">Statut</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($category->products as $product)
                                        <tr>
                                            <td>{{ $product->name }}</td>
                                            <td><code>{{ $product->code }}</code></td>
                                            <td class="text-end">{{ number_format($product->price, 0, ',', ' ') }} FCFA</td>
                                            <td class="text-center">
                                                <span class="badge {{ $product->quantity > 0 ? 'bg-success' : 'bg-danger' }}">
                                                    {{ $product->quantity }}
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                @if($product->status->value === 'active')
                                                    <span class="badge bg-success">Actif</span>
                                                @else
                                                    <span class="badge bg-secondary">Inactif</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @else
                <div class="card shadow">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Aucun produit dans cette catégorie</h5>
                        <p class="text-muted">Commencez par ajouter des produits à cette catégorie.</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection