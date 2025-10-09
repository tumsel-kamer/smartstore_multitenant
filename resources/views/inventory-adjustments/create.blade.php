@extends('layouts.app')

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
    <style>
        .ts-control .ts-input {
            border-radius: 0.375rem !important;
        }
        .adjustment-row .form-control, .adjustment-row .form-select {
            min-width: 120px;
        }
    </style>
@endpush

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Ajustement de Stock en Masse</h1>
        <a href="{{ route('products.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Retour à la liste
        </a>
    </div>

    <form action="{{ route('inventory-adjustments.store') }}" method="POST" id="adjustment-form">
        @csrf
        <div class="card shadow-sm">
            <div class="card-header">
                <h5 class="mb-0">1. Rechercher et Ajouter des Produits</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="product-search" class="form-label">Rechercher un produit par nom ou SKU</label>
                    <select id="product-search" placeholder="Saisir pour rechercher..."></select>
                </div>
            </div>
        </div>

        <div class="card shadow-sm mt-4">
            <div class="card-header">
                <h5 class="mb-0">2. Définir les Ajustements</h5>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <p><strong>Veuillez corriger les erreurs ci-dessous :</strong></p>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Produit</th>
                                <th>Stock Actuel</th>
                                <th>Variation (+/-)</th>
                                <th>Type d'ajustement</th>
                                <th>Raison (Optionnel)</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody id="adjustments-table-body">
                            <tr id="no-products-row">
                                <td colspan="6" class="text-center text-muted py-4">Aucun produit ajouté pour l'ajustement.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer text-end">
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="fas fa-save me-2"></i>Enregistrer les Ajustements
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    let rowIndex = 0;
    const tableBody = document.getElementById('adjustments-table-body');
    const noProductsRow = document.getElementById('no-products-row');

    const tomSelect = new TomSelect('#product-search', {
        valueField: 'id',
        labelField: 'name',
        searchField: ['name', 'sku'],
        load: function(query, callback) {
            if (!query.length) return callback();
            fetch(`{{ route('api.v1.inventory.products.search') }}?q=${encodeURIComponent(query)}`)
                .then(response => response.json())
                .then(json => callback(json))
                .catch(() => callback());
        },
        render: {
            option: function(item, escape) {
                return `<div>
                            <span class="fw-bold">${escape(item.name)}</span>
                            <small class="text-muted d-block">SKU: ${escape(item.sku)} | Stock: ${escape(item.quantity)}</small>
                        </div>`;
            },
            item: function(item, escape) {
                return `<div>${escape(item.name)}</div>`;
            }
        },
        onItemAdd: function(value, $item) {
            const product = this.options[value];
            addProductRow(product);
            this.clear();
            this.blur();
        }
    });

    function addProductRow(product) {
        if (document.querySelector(`input[name="adjustments[${product.id}][product_id]"]`)) {
            alert('Ce produit est déjà dans la liste.');
            return;
        }

        if (noProductsRow) {
            noProductsRow.style.display = 'none';
        }

        const newRow = document.createElement('tr');
        newRow.classList.add('adjustment-row');
        newRow.innerHTML = `
            <td>
                <input type="hidden" name="adjustments[${rowIndex}][product_id]" value="${product.id}">
                <strong>${product.name}</strong><br><small class="text-muted">SKU: ${product.sku}</small>
            </td>
            <td><span class="badge bg-info fs-6">${product.quantity}</span></td>
            <td><input type="number" name="adjustments[${rowIndex}][quantity_change]" class="form-control" required></td>
            <td>
                <select name="adjustments[${rowIndex}][type]" class="form-select" required>
                    @foreach($adjustmentTypes as $key => $label)
                        <option value="{{ $key }}">{{ $label }}</option>
                    @endforeach
                </select>
            </td>
            <td><input type="text" name="adjustments[${rowIndex}][reason]" class="form-control" placeholder="Ex: Correction inventaire"></td>
            <td><button type="button" class="btn btn-sm btn-danger remove-row-btn"><i class="fas fa-trash"></i></button></td>
        `;
        tableBody.appendChild(newRow);
        rowIndex++;

        newRow.querySelector('.remove-row-btn').addEventListener('click', () => {
            newRow.remove();
            if (tableBody.children.length === 1 && noProductsRow) { // Only noProductsRow left
                noProductsRow.style.display = 'table-row';
            }
        });
    }
});
</script>
@endpush