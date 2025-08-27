@extends('layouts.app')

@push('styles')
<!-- SweetAlert2 CSS local -->
<link href="{{ asset('css/sweetalert2.min.css') }}" rel="stylesheet">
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
            <a href="{{ route('products.trashed') }}" class="btn btn-outline-secondary">
                <i class="fas fa-trash-alt me-2"></i>Corbeille
                @if($trashedCount > 0)
                    <span class="badge bg-secondary ms-1">{{ $trashedCount }}</span>
                @endif
            </a>
            <a href="{{ route('inventory-adjustments.create') }}" class="btn btn-outline-secondary">
                <i class="fas fa-exchange-alt me-2"></i>Ajustement de Stock
            </a>
            <a href="{{ route('products.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Ajouter un Produit
            </a>
        </div>
    </div>

    @if (session('success'))
        <x-alert type="success" :dismissible="true">
            <h4 class="alert-heading">Opération réussie !</h4>
            <p>{{ session('success') }}</p>
            <hr>
            <p class="mb-0">Vous pouvez continuer à gérer vos produits ou retourner au <a href="{{ route('dashboard') }}" class="alert-link">tableau de bord</a>.</p>
        </x-alert>
    @endif

    @if (session('error'))
        <x-alert type="danger" :message="session('error')" :dismissible="true" />
    @endif

    <x-filter-bar :action="route('products.index')" :categories="$categories" />

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">
                                <x-sortable-link column="name" title="Nom" />
                            </th>
                            <th scope="col">
                                <x-sortable-link column="code" title="code" />
                            </th>
                            <th scope="col">
                                <x-sortable-link column="category_name" title="Catégorie" />
                            </th>
                            <th scope="col">
                                <x-sortable-link column="price" title="Prix" />
                            </th>
                            <th scope="col">
                                <x-sortable-link column="quantity" title="Quantité" />
                            </th>
                            <th scope="col">
                                <x-sortable-link column="stock_entry_date" title="Date d'entrée" />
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
                                <td>{{ $product->code }}</td>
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
                                    <div class="btn-group">
                                        <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-info" title="Voir"><i class="fas fa-eye"></i></a>
                                        <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-warning" title="Modifier"><i class="fas fa-edit"></i></a>
                                        <button type="button" class="btn btn-sm btn-danger delete-product-btn"
                                                data-product-name="{{ e($product->name) }}"
                                                data-delete-url="{{ route('products.destroy', $product) }}"
                                                title="Supprimer">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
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
        <x-pagination-links :paginator="$products" />
    </div>
</div>
@endsection

@push('scripts')
<!-- SweetAlert2 JS local -->
<script src="{{ asset('js/sweetalert2.min.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const productTable = document.querySelector('.table');
    if (productTable) {
        // Utilisation de la délégation d'événements pour une meilleure performance
        productTable.addEventListener('click', function(event) {
            const deleteButton = event.target.closest('.delete-product-btn');
            if (!deleteButton) {
                return;
            }
            
            event.preventDefault();

            const productName = deleteButton.getAttribute('data-product-name');
            const deleteUrl = deleteButton.getAttribute('data-delete-url');

            Swal.fire({
                title: 'Êtes-vous sûr ?',
                html: `Vous êtes sur le point de supprimer le produit <strong>"${productName}"</strong>.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Oui, supprimer !',
                cancelButtonText: 'Annuler'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(deleteUrl, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => response.ok ? response.json() : response.json().then(err => Promise.reject(err)))
                    .then(data => {
                        // Supprimer la ligne du tableau de l'interface
                        deleteButton.closest('tr').remove();
                        // Afficher une notification de succès
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: data.message || 'Produit supprimé.',
                            showConfirmButton: false,
                            timer: 3000,
                            timerProgressBar: true
                        });
                    })
                    .catch(error => {
                        Swal.fire('Erreur !', error.message || 'Une erreur est survenue lors de la suppression.', 'error');
                    });
                }
            });
        });
    }
});
</script>
@endpush