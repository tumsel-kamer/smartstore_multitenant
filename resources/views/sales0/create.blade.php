@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Créer une Nouvelle Vente</h1>

    {{-- Display any validation errors --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('sales.store') }}" method="POST">
        @csrf

        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="customer_id" class="form-label">Client</label>
                        <select class="form-control" id="customer_id" name="customer_id" required>
                            <option value="">Sélectionner un client</option>
                            @isset($customers)
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                                @endforeach
                            @endisset
                        </select>
                    </div>
                </div>

                <hr>

                <h4>Produits</h4>
                <div id="sale-items">
                    {{-- Sale Item Row --}}
                    <div class="row sale-item mb-3 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label">Produit</label>
                            <select name="items[0][product_id]" class="form-control product-select">
                                <option value="" data-price="0">Sélectionner un produit</option>
                                {{-- Assuming $products is passed from the controller --}}
                                @isset($products)
                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}" data-price="{{ $product->price }}">{{ $product->name }} ({{ number_format($product->price, 2) }} FCFA)</option>
                                    @endforeach
                                @endisset
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Quantité</label>
                            <input type="number" name="items[0][quantity]" class="form-control quantity-input" value="1" min="1" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Prix Unitaire (FCFA)</label>
                            <input type="number" name="items[0][price]" class="form-control price-input" step="0.01" min="0" placeholder="Rempli auto." required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Total Ligne</label>
                            <input type="text" class="form-control line-total" readonly>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">&nbsp;</label>
                            <button type="button" class="btn btn-danger w-100 remove-item-btn">Retirer</button>
                        </div>
                    </div>
                </div>

                <button type="button" id="add-item-btn" class="btn btn-success mt-2">Ajouter un autre produit</button>

                <hr>

                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label for="notes" class="form-label">Notes</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Notes optionnelles sur la vente...">{{ old('notes') }}</textarea>
                    </div>
                </div>

                <div class="row justify-content-end mt-3">
                    <div class="col-md-4 text-end">
                        <h4 class="mb-0">Total Général : <span id="grand-total">0.00 FCFA</span></h4>
                    </div>
                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">Créer la Vente</button>
                    <a href="{{ route('sales.index') }}" class="btn btn-secondary">Annuler</a>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const saleItemsContainer = document.getElementById('sale-items');
    const addItemBtn = document.getElementById('add-item-btn');
    const grandTotalSpan = document.getElementById('grand-total');
    let itemIndex = 1; // Start with 1 since row 0 already exists.

    // --- Helper Functions ---

    // Initializes a Select2 dropdown on a given jQuery element
    function initializeSelect2(element) {
        $(element).select2({
            placeholder: 'Sélectionner un produit',
            width: '100%' // Ensures it fits the container
        });
    }
    // --- Core Functions ---

    // Calculates the total for a single product row
    function calculateLineTotal(saleItemRow) {
        const quantityInput = saleItemRow.querySelector('.quantity-input');
        const priceInput = saleItemRow.querySelector('.price-input');
        const lineTotalInput = saleItemRow.querySelector('.line-total');

        const quantity = parseFloat(quantityInput.value) || 0;
        const price = parseFloat(priceInput.value) || 0;

        if (lineTotalInput) {
            lineTotalInput.value = (quantity * price).toFixed(2) + ' FCFA';
        }
        updateGrandTotal();
    }

    // Calculates the grand total for the entire sale
    function updateGrandTotal() {
        let total = 0;
        document.querySelectorAll('.sale-item').forEach(row => {
            const price = parseFloat(row.querySelector('.price-input').value) || 0;
            const quantity = parseFloat(row.querySelector('.quantity-input').value) || 0;
            total += price * quantity;
        });
        grandTotalSpan.textContent = total.toFixed(2) + ' FCFA';
    }

    // Manages the state of the "Remove" buttons (disables the last one)
    function updateRemoveButtons() {
        const rows = document.querySelectorAll('.sale-item');
        rows.forEach(row => {
            const removeBtn = row.querySelector('.remove-item-btn');
            if (removeBtn) {
                removeBtn.disabled = (rows.length === 1);
            }
        });
    }

    // --- Event Listeners ---

    // Handles clicking the "Add Another Product" button
    addItemBtn.addEventListener('click', function() {
        const template = saleItemsContainer.querySelector('.sale-item');
        const newItem = template.cloneNode(true);

        // Find and remove the Select2 container from the cloned row.
        // This is crucial for re-initializing Select2 on the new row.
        const select2Container = newItem.querySelector('.select2-container');
        if (select2Container) {
            select2Container.remove();
        }

        // Clear input values in the new row
        newItem.querySelector('.product-select').value = '';
        newItem.querySelector('.quantity-input').value = '1';
        newItem.querySelector('.price-input').value = '';
        newItem.querySelector('.line-total').value = '';

        // Update name attributes for unique submission data
        newItem.querySelectorAll('select, input').forEach(input => {
            const name = input.getAttribute('name');
            if (name) {
                input.setAttribute('name', name.replace(/items\[\d+\]/, `items[${itemIndex}]`));
            }
        });

        saleItemsContainer.appendChild(newItem);
        
        // Initialize Select2 on the new dropdown
        initializeSelect2(newItem.querySelector('.product-select'));
        itemIndex++;
        updateRemoveButtons();
        updateGrandTotal();
    });

    // Use event delegation for all actions within the items container
    saleItemsContainer.addEventListener('click', function(event) {
        if (event.target.classList.contains('remove-item-btn')) {
            event.target.closest('.sale-item').remove();
            updateRemoveButtons();
            updateGrandTotal();
        }
    });

    // Use jQuery event delegation for Select2 events, as it's more reliable.
    $(saleItemsContainer).on('select2:select', '.product-select', function (e) {
        const selectedOption = e.params.data.element;
        const price = $(selectedOption).data('price');
        const saleItemRow = this.closest('.sale-item');
        const priceInput = saleItemRow.querySelector('.price-input');

        priceInput.value = price ? parseFloat(price).toFixed(2) : '';
        calculateLineTotal(saleItemRow);
    });
    saleItemsContainer.addEventListener('input', function(event) {
        if (event.target.classList.contains('quantity-input') || event.target.classList.contains('price-input')) {
            const saleItemRow = event.target.closest('.sale-item');
            calculateLineTotal(saleItemRow);
        }
    });

    // --- Initial State Setup ---
    // Initialize Select2 on all existing product dropdowns on page load.
    document.querySelectorAll('.product-select').forEach(select => {
        initializeSelect2(select);
    });
    updateRemoveButtons();
    const initialRow = saleItemsContainer.querySelector('.sale-item');
    if (initialRow) {
        calculateLineTotal(initialRow);
    }
});
</script>
@endpush
