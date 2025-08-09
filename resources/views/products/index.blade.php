@extends('layouts.app')

@push('styles')
<style>
    .table th a .fa-sort-up,
    .table th a .fa-sort-down {
        color: #6c757d;
        opacity: 0.5;
    }
</style>
@endpush

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Liste des Produits</h1>
        <div class="btn-group">
            <a href="{{ route('inventory-adjustments.create') }}" class="btn btn-outline-secondary">
                <i class="fas fa-exchange-alt me-2"></i>Ajustement de Stock
            </a>
            <a href="{{ route('products.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Ajouter un Produit
            </a>
        </div>
    </div>

    @if ($message = Session::get('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ $message }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('products.index') }}" method="GET" class="row g-3 align-items-center">
                <div class="col-md-5">
                    <label for="search" class="visually-hidden">Rechercher</label>
                    <input type="text" name="search" id="search" class="form-control" placeholder="Rechercher par nom, SKU..." value="{{ $search ?? '' }}">
                </div>
                <div class="col-md-4">
                    <label for="category_id" class="visually-hidden">Catégorie</label>
                    <select name="category_id" id="category_id" class="form-select">
                        <option value="">Toutes les catégories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ (isset($categoryId) && $categoryId == $category->id) ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex">
                    <button type="submit" class="btn btn-primary me-2"><i class="fas fa-filter me-1"></i>Filtrer</button>
                    @if(request('search') || request('category_id'))
                        <a href="{{ route('products.index') }}" class="btn btn-secondary"><i class="fas fa-times me-1"></i>Annuler</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">
                                <a href="{{ route('products.index', array_merge(request()->query(), ['sort_by' => 'name', 'sort_direction' => ($sortBy == 'name' && $sortDirection == 'asc') ? 'desc' : 'asc'])) }}" class="text-decoration-none text-dark">
                                    Nom
                                    @if ($sortBy == 'name')<i class="fas fa-sort-{{ $sortDirection == 'asc' ? 'up' : 'down' }} ms-1"></i>@endif
                                </a>
                            </th>
                            <th scope="col">
                                <a href="{{ route('products.index', array_merge(request()->query(), ['sort_by' => 'sku', 'sort_direction' => ($sortBy == 'sku' && $sortDirection == 'asc') ? 'desc' : 'asc'])) }}" class="text-decoration-none text-dark">
                                    SKU
                                    @if ($sortBy == 'sku')<i class="fas fa-sort-{{ $sortDirection == 'asc' ? 'up' : 'down' }} ms-1"></i>@endif
                                </a>
                            </th>
                            <th scope="col">
                                <a href="{{ route('products.index', array_merge(request()->query(), ['sort_by' => 'category_name', 'sort_direction' => ($sortBy == 'category_name' && $sortDirection == 'asc') ? 'desc' : 'asc'])) }}" class="text-decoration-none text-dark">
                                    Catégorie
                                    @if ($sortBy == 'category_name')<i class="fas fa-sort-{{ $sortDirection == 'asc' ? 'up' : 'down' }} ms-1"></i>@endif
                                </a>
                            </th>
                            <th scope="col">
                                <a href="{{ route('products.index', array_merge(request()->query(), ['sort_by' => 'price', 'sort_direction' => ($sortBy == 'price' && $sortDirection == 'asc') ? 'desc' : 'asc'])) }}" class="text-decoration-none text-dark">
                                    Prix
                                    @if ($sortBy == 'price')<i class="fas fa-sort-{{ $sortDirection == 'asc' ? 'up' : 'down' }} ms-1"></i>@endif
                                </a>
                            </th>
                            <th scope="col">
                                <a href="{{ route('products.index', array_merge(request()->query(), ['sort_by' => 'quantity', 'sort_direction' => ($sortBy == 'quantity' && $sortDirection == 'asc') ? 'desc' : 'asc'])) }}" class="text-decoration-none text-dark">
                                    Quantité
                                    @if ($sortBy == 'quantity')<i class="fas fa-sort-{{ $sortDirection == 'asc' ? 'up' : 'down' }} ms-1"></i>@endif
                                </a>
                            </th>
                            <th scope="col">
                                <a href="{{ route('products.index', array_merge(request()->query(), ['sort_by' => 'stock_entry_date', 'sort_direction' => ($sortBy == 'stock_entry_date' && $sortDirection == 'asc') ? 'desc' : 'asc'])) }}" class="text-decoration-none text-dark">
                                    Date d'entrée
                                    @if ($sortBy == 'stock_entry_date')<i class="fas fa-sort-{{ $sortDirection == 'asc' ? 'up' : 'down' }} ms-1"></i>@endif
                                </a>
                            </th>
                            <th scope="col" class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $product)
                            <tr>
                                <th scope="row">{{ $product->id }}</th>
                                <td>
                                    <a href="{{ route('products.show', $product) }}" class="text-decoration-none fw-bold">{{ $product->name }}</a>
                                </td>
                                <td>{{ $product->sku }}</td>
                                <td>
                                    @if ($product->category)
                                        <a href="{{ route('categories.show', $product->category) }}" class="text-decoration-none">
                                            <span class="badge bg-info text-dark">{{ $product->category->name }}</span>
                                        </a>
                                    @else
                                        <span class="text-muted">Non classé</span>
                                    @endif
                                </td>
                                <td>{{ number_format($product->price, 2, ',', ' ') }} FCFA</td>
                                <td>{{ $product->quantity }}</td>
                                <td>{{ $product->stock_entry_date ? \Carbon\Carbon::parse($product->stock_entry_date)->format('d/m/Y') : 'N/A' }}</td>
                                <td class="text-end">
                                    <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?');">
                                        <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-info" title="Voir"><i class="fas fa-eye"></i></a>
                                        <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-warning" title="Modifier"><i class="fas fa-edit"></i></a>
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Supprimer"><i class="fas fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted">Aucun produit trouvé.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($products->hasPages())
        <div class="card-footer">
            {{ $products->links() }}
        </div>
        @endif
    </div>
</div>
@endsection