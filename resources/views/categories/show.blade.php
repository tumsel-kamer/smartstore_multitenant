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

    <!-- Sous-catégories Section -->
    @if($category->children->count() > 0)
        <div class="card shadow mb-4">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">
                    <i class="fas fa-folder-open me-2"></i>
                    Sous-catégories ({{ $category->children->count() }})
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($category->children as $child)
                        <div class="col-md-4 mb-3">
                            <div class="card h-100 border-info hover-shadow">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h6 class="card-title mb-0">
                                            <i class="fas fa-folder-open text-info me-1"></i>
                                            {{ $child->name }}
                                        </h6>
                                        @if($child->status === 'active')
                                            <span class="badge bg-success">Actif</span>
                                        @else
                                            <span class="badge bg-secondary">Inactif</span>
                                        @endif
                                    </div>
                                    <p class="card-text text-muted small mb-3">
                                        {{ Str::limit($child->description, 60) ?: 'Aucune description' }}
                                    </p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="badge bg-primary">
                                            {{ $child->products->count() }} 
                                            {{ Str::plural('produit', $child->products->count()) }}
                                        </span>
                                        <a href="{{ route('categories.show', $child) }}" class="btn btn-sm btn-outline-info">
                                            Voir <i class="fas fa-arrow-right ms-1"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <!-- Produits Section -->
    <div class="card shadow">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-box me-2"></i>
                Produits dans cette catégorie ({{ $category->products->count() }})
            </h5>
            @if($category->products->count() > 0)
                <div class="btn-group btn-group-sm">
                    <button class="btn btn-light" onclick="viewMode('grid')" id="gridViewBtn">
                        <i class="fas fa-th"></i>
                    </button>
                    <button class="btn btn-outline-light" onclick="viewMode('list')" id="listViewBtn">
                        <i class="fas fa-list"></i>
                    </button>
                </div>
            @endif
        </div>
        <div class="card-body">
            @if($category->products->count() > 0)
                <!-- Grid View -->
                <div id="gridView" class="row">
                    @foreach($category->products as $product)
                        <div class="col-md-4 col-lg-3 mb-4">
                            <div class="card h-100 product-card">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" 
                                         class="card-img-top" 
                                         alt="{{ $product->name }}"
                                         style="height: 200px; object-fit: cover;">
                                @else
                                    <div class="card-img-top bg-light d-flex align-items-center justify-content-center" 
                                         style="height: 200px;">
                                        <i class="fas fa-image text-muted" style="font-size: 3rem;"></i>
                                    </div>
                                @endif
                                <div class="card-body">
                                    <h6 class="card-title">{{ $product->name }}</h6>
                                    <p class="text-muted small mb-2">
                                        Réf: {{ $product->reference ?? 'N/A' }}
                                    </p>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="text-primary fw-bold">
                                            {{ number_format($product->selling_price, 0, ',', ' ') }} FCFA
                                        </span>
                                        <span class="badge bg-{{ $product->stock > 0 ? 'success' : 'danger' }}">
                                            Stock: {{ $product->stock }}
                                        </span>
                                    </div>
                                    <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-outline-primary w-100">
                                        <i class="fas fa-eye me-1"></i>Voir détails
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- List View -->
                <div id="listView" class="d-none">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Image</th>
                                    <th>Nom</th>
                                    <th>Référence</th>
                                    <th class="text-end">Prix d'achat</th>
                                    <th class="text-end">Prix de vente</th>
                                    <th class="text-center">Stock</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($category->products as $product)
                                    <tr>
                                        <td>
                                            @if($product->image)
                                                <img src="{{ asset('storage/' . $product->image) }}" 
                                                     alt="{{ $product->name }}"
                                                     class="rounded"
                                                     style="width: 50px; height: 50px; object-fit: cover;">
                                            @else
                                                <div class="bg-light rounded d-flex align-items-center justify-content-center" 
                                                     style="width: 50px; height: 50px;">
                                                    <i class="fas fa-image text-muted"></i>
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            <strong>{{ $product->name }}</strong>
                                            @if($product->description)
                                                <br><small class="text-muted">{{ Str::limit($product->description, 50) }}</small>
                                            @endif
                                        </td>
                                        <td>{{ $product->reference ?? 'N/A' }}</td>
                                        <td class="text-end">{{ number_format($product->purchase_price, 0, ',', ' ') }} FCFA</td>
                                        <td class="text-end">
                                            <strong class="text-primary">{{ number_format($product->selling_price, 0, ',', ' ') }} FCFA</strong>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-{{ $product->stock > 0 ? 'success' : 'danger' }}">
                                                {{ $product->stock }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('products.show', $product) }}" 
                                                   class="btn btn-outline-info"
                                                   title="Voir">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('products.edit', $product) }}" 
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
            @else
                <div class="text-center py-5">
                    <i class="fas fa-box-open text-muted" style="font-size: 4rem;"></i>
                    <p class="text-muted mt-3 mb-0">Aucun produit dans cette catégorie</p>
                    @if(auth()->user()->can('create', App\Models\Product::class))
                        <a href="{{ route('products.create', ['category' => $category->id]) }}" class="btn btn-primary mt-3">
                            <i class="fas fa-plus me-1"></i>
                            Ajouter un produit
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </div>

    <!-- Summary Section for Parent Categories -->
    @if($category->children->count() > 0 && $category->total_products_count > $category->products->count())
        <div class="card shadow mt-4 border-info">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">
                    <i class="fas fa-chart-pie me-2"></i>
                    Résumé par sous-catégorie
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Sous-catégorie</th>
                                <th class="text-center">Nombre de produits</th>
                                <th class="text-end">Valeur stock (achat)</th>
                                <th class="text-end">Valeur stock (vente)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($category->children as $child)
                                <tr>
                                    <td>
                                        <i class="fas fa-folder-open text-info me-1"></i>
                                        <a href="{{ route('categories.show', $child) }}">{{ $child->name }}</a>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-primary">{{ $child->products->count() }}</span>
                                    </td>
                                    <td class="text-end">
                                        {{ number_format($child->products->sum(function($p) { return $p->purchase_price * $p->stock; }), 0, ',', ' ') }} FCFA
                                    </td>
                                    <td class="text-end text-primary fw-bold">
                                        {{ number_format($child->products->sum(function($p) { return $p->selling_price * $p->stock; }), 0, ',', ' ') }} FCFA
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th>Total</th>
                                <th class="text-center">
                                    <span class="badge bg-dark">{{ $category->total_products_count }}</span>
                                </th>
                                <th class="text-end">
                                    {{ number_format($category->children->sum(function($c) { 
                                        return $c->products->sum(function($p) { 
                                            return $p->purchase_price * $p->stock; 
                                        }); 
                                    }), 0, ',', ' ') }} FCFA
                                </th>
                                <th class="text-end text-primary fw-bold">
                                    {{ number_format($category->children->sum(function($c) { 
                                        return $c->products->sum(function($p) { 
                                            return $p->selling_price * $p->stock; 
                                        }); 
                                    }), 0, ',', ' ') }} FCFA
                                </th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    @endif
</div>

<style>
    .product-card {
        transition: transform 0.2s, box-shadow 0.2s;
        border: 1px solid #dee2e6;
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .hover-shadow {
        transition: box-shadow 0.3s;
    }

    .hover-shadow:hover {
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .breadcrumb {
        background: transparent;
        padding: 0;
    }
</style>

<script>
    function viewMode(mode) {
        const gridView = document.getElementById('gridView');
        const listView = document.getElementById('listView');
        const gridBtn = document.getElementById('gridViewBtn');
        const listBtn = document.getElementById('listViewBtn');

        if (mode === 'grid') {
            gridView.classList.remove('d-none');
            listView.classList.add('d-none');
            gridBtn.classList.remove('btn-outline-light');
            gridBtn.classList.add('btn-light');
            listBtn.classList.remove('btn-light');
            listBtn.classList.add('btn-outline-light');
        } else {
            gridView.classList.add('d-none');
            listView.classList.remove('d-none');
            listBtn.classList.remove('btn-outline-light');
            listBtn.classList.add('btn-light');
            gridBtn.classList.remove('btn-light');
            gridBtn.classList.add('btn-outline-light');
        }

        // Sauvegarder la préférence dans localStorage
        localStorage.setItem('categoryViewMode', mode);
    }

    // Restaurer la préférence au chargement
    document.addEventListener('DOMContentLoaded', function() {
        const savedMode = localStorage.getItem('categoryViewMode') || 'grid';
        viewMode(savedMode);
    });
</script>
@endsection