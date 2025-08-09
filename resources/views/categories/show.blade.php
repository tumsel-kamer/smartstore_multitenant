@extends('layouts.app')

@section('title', 'Détails de la Catégorie')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0">
                        <i class="fas fa-tag text-primary me-2"></i>
                        {{ $category->name }}
                    </h1>
                    <p class="text-muted mb-0">Détails de la catégorie et produits associés</p>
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
                <!-- Category Details Card -->
                <div class="col-md-4 mb-4">
                    <div class="card shadow h-100">
                        <div class="card-header bg-primary text-white">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-info-circle me-2"></i>
                                Informations Générales
                            </h5>
                        </div>
                        <div class="card-body">
                            <dl class="row mb-0">
                                <dt class="col-sm-5">Nom:</dt>
                                <dd class="col-sm-7">{{ $category->name }}</dd>

                                <dt class="col-sm-5">Statut:</dt>
                                <dd class="col-sm-7">
                                    @if($category->status === 'active')
                                        <span class="badge bg-success">Actif</span>
                                    @else
                                        <span class="badge bg-secondary">Inactif</span>
                                    @endif
                                </dd>

                                <dt class="col-sm-5">Produits:</dt>
                                <dd class="col-sm-7">
                                    <span class="badge bg-primary">{{ $category->products->count() }}</span>
                                </dd>

                                <dt class="col-sm-5">Créée le:</dt>
                                <dd class="col-sm-7">{{ $category->created_at->format('d/m/Y') }}</dd>

                                <dt class="col-sm-5">Modifiée le:</dt>
                                <dd class="col-sm-7">{{ $category->updated_at->format('d/m/Y') }}</dd>
                            </dl>

                            @if($category->description)
                                <hr>
                                <h6 class="text-muted">Description:</h6>
                                <p class="text-muted">{{ $category->description }}</p>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Products List -->
                <div class="col-md-8">
                    <div class="card shadow">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-box-open me-2"></i>
                                Produits de cette catégorie ({{ $category->products->count() }})
                            </h5>
                            @if($category->status === 'active')
                                <a href="{{ route('products.create', ['category' => $category->id]) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-plus me-1"></i>
                                    Ajouter un produit
                                </a>
                            @endif
                        </div>
                        <div class="card-body p-0">
                            @if($category->products->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th class="border-0 ps-4">Nom du Produit</th>
                                                <th class="border-0">Prix</th>
                                                <th class="border-0">Stock</th>
                                                <th class="border-0">Statut</th>
                                                <th class="border-0 text-center">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($category->products as $product)
                                                <tr>
                                                    <td class="ps-4">
                                                        <div class="d-flex align-items-center">
                                                            @if($product->image)
                                                                <img src="{{ asset('storage/' . $product->image) }}" 
                                                                     alt="{{ $product->name }}" 
                                                                     class="rounded me-3"
                                                                     style="width: 40px; height: 40px; object-fit: cover;">
                                                            @else
                                                                <div class="bg-light rounded me-3 d-flex align-items-center justify-content-center"
                                                                     style="width: 40px; height: 40px;">
                                                                    <i class="fas fa-image text-muted"></i>
                                                                </div>
                                                            @endif
                                                            <div>
                                                                <div class="fw-semibold">{{ $product->name }}</div>
                                                                @if($product->description)
                                                                    <small class="text-muted">{{ Str::limit($product->description, 30) }}</small>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="fw-semibold">{{ number_format($product->price, 0, ',', ' ') }} FCFA</span>
                                                    </td>
                                                    <td>
                                                        @if($product->stock > 0)
                                                            <span class="badge bg-success">{{ $product->stock }}</span>
                                                        @else
                                                            <span class="badge bg-danger">Rupture</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($product->status === 'active')
                                                            <span class="badge bg-success">Actif</span>
                                                        @else
                                                            <span class="badge bg-secondary">Inactif</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-center">
                                                        <div class="btn-group" role="group">
                                                            <a href="{{ route('products.show', $product) }}" 
                                                               class="btn btn-sm btn-outline-primary"
                                                               title="Voir le produit">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                            <a href="{{ route('products.edit', $product) }}" 
                                                               class="btn btn-sm btn-outline-warning"
                                                               title="Modifier le produit">
                                                                <i class="fas fa-edit"></i>
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-5">
                                    <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                                    <h5 class="text-muted">Aucun produit dans cette catégorie</h5>
                                    <p class="text-muted mb-3">Cette catégorie ne contient encore aucun produit.</p>
                                    @if($category->status === 'active')
                                        <a href="{{ route('products.create', ['category' => $category->id]) }}" class="btn btn-primary">
                                            <i class="fas fa-plus me-1"></i>
                                            Ajouter le premier produit
                                        </a>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Statistics Card -->
                    @if($category->products->count() > 0)
                        <div class="card mt-4 border-info">
                            <div class="card-body">
                                <h6 class="card-title text-info mb-3">
                                    <i class="fas fa-chart-bar me-2"></i>
                                    Statistiques de la catégorie
                                </h6>
                                <div class="row text-center">
                                    <div class="col-md-3">
                                        <div class="border-end">
                                            <h4 class="text-primary mb-0">{{ $category->products->count() }}</h4>
                                            <small class="text-muted">Produits totaux</small>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="border-end">
                                            <h4 class="text-success mb-0">{{ $category->products->where('status', 'active')->count() }}</h4>
                                            <small class="text-muted">Produits actifs</small>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="border-end">
                                            <h4 class="text-warning mb-0">{{ $category->products->where('stock', '>', 0)->count() }}</h4>
                                            <small class="text-muted">En stock</small>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <h4 class="text-danger mb-0">{{ $category->products->where('stock', '<=', 0)->count() }}</h4>
                                        <small class="text-muted">Rupture stock</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="d-flex gap-2 justify-content-center">
                        <a href="{{ route('categories.edit', $category) }}" class="btn btn-warning">
                            <i class="fas fa-edit me-1"></i>
                            Modifier cette catégorie
                        </a>
                        @if($category->products->count() == 0)
                            <form action="{{ route('categories.destroy', $category) }}" 
                                  method="POST" 
                                  class="d-inline"
                                  onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette catégorie ? Cette action est irréversible.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">
                                    <i class="fas fa-trash me-1"></i>
                                    Supprimer cette catégorie
                                </button>
                            </form>
                        @endif
                        <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-list me-1"></i>
                            Retour à la liste des catégories
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection