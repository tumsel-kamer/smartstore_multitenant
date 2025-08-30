@extends('layouts.app')

@section('title', 'Nouvelle Commande - SmartStore')

@section('content')
<div class="container-fluid py-4">
    <!-- En-tête -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-plus me-2"></i>
            Nouvelle Commande
        </h1>
        <div>
            <a href="{{ route('orders.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i>
                Retour des commandes
            </a>
        </div>
    </div>

    <!-- Formulaire de création -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-file-plus me-2"></i>Informations de la commande
            </h6>
        </div>
        <div class="card-body">
            <form action="{{ route('orders.store') }}" method="POST" id="orderForm">
                @csrf
                
                <div class="row">
                    <!-- Client -->
                    <div class="col-md-6 mb-3">
                        <label for="customer_id" class="form-label">Client *</label>
                        <select class="form-select @error('customer_id') is-invalid @enderror" 
                                name="customer_id" id="customer_id" required>
                            <option value="">Sélectionnez un client</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}" 
                                        data-email="{{ $customer->email }}"
                                        data-phone="{{ $customer->phone }}"
                                        {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                    {{ $customer->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('customer_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Méthode de paiement -->
                    <div class="col-md-6 mb-3">
                        <label for="payment_method" class="form-label">Méthode de paiement *</label>
                        <select class="form-select @error('payment_method') is-invalid @enderror" 
                                name="payment_method" id="payment_method" required>
                            <option value="">Sélectionnez une méthode</option>
                            <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Espèces</option>
                            <option value="card" {{ old('payment_method') == 'card' ? 'selected' : '' }}>Carte bancaire</option>
                            <option value="transfer" {{ old('payment_method') == 'transfer' ? 'selected' : '' }}>Virement</option>
                            <option value="mobile_money" {{ old('payment_method') == 'mobile_money' ? 'selected' : '' }}>Mobile Money</option>
                        </select>
                        @error('payment_method')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Adresse de livraison -->
                <div class="mb-3">
                    <label for="shipping_address" class="form-label">Adresse de livraison *</label>
                    <textarea class="form-control @error('shipping_address') is-invalid @enderror" 
                              name="shipping_address" id="shipping_address" rows="3" required>{{ old('shipping_address') }}</textarea>
                    @error('shipping_address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Frais de livraison et TVA -->
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="shipping_cost" class="form-label">Frais de livraison (XAF)</label>
                        <input type="number" class="form-control" name="shipping_cost" id="shipping_cost" 
                               value="{{ old('shipping_cost', 0) }}" min="0" step="0.01">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">TVA</label>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="1" id="apply_tax" name="apply_tax" 
                                   {{ old('apply_tax', true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="apply_tax">
                                Appliquer la TVA
                            </label>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="tax_rate" class="form-label">Taux TVA (%)</label>
                        <input type="number" class="form-control" name="tax_rate" id="tax_rate" 
                               value="{{ old('tax_rate', 19.25) }}" min="0" max="100" step="0.01">
                    </div>
                </div>

                <!-- Produits -->
                <div class="card border-primary mb-3">
                    <div class="card-header bg-primary text-white">
                        <h6 class="mb-0">
                            <i class="fas fa-shopping-bag me-2"></i>Produits commandés
                        </h6>
                    </div>
                    <div class="card-body">
                        <div id="orderItems">
                            <div class="order-item border rounded p-3 mb-3">
                                <div class="row align-items-center">
                                    <div class="col-md-4">
                                        <label class="form-label">Produit</label>
                                        <select class="form-select product-select" name="items[0][product_id]" required>
                                            <option value="">Sélectionnez un produit</option>
                                            @foreach($products as $product)
                                                <option value="{{ $product->id }}" 
                                                        data-price="{{ $product->price }}"
                                                        data-stock="{{ $product->quantity }}">
                                                    {{ $product->name }} (Stock: {{ $product->quantity }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Quantité</label>
                                        <input type="number" class="form-control quantity-input" 
                                               name="items[0][quantity]" min="1" value="1" required>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Prix unitaire (XAF)</label>
                                        <input type="number" class="form-control price-input" 
                                               name="items[0][unit_price]" min="0" step="0.01" required readonly>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Total</label>
                                        <input type="text" class="form-control total-display" readonly>
                                    </div>
                                    <div class="col-md-1">
                                        <label class="form-label">&nbsp;</label>
                                        <button type="button" class="btn btn-danger btn-sm remove-item d-block" style="display: none;">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <button type="button" class="btn btn-outline-primary" id="addItem">
                            <i class="fas fa-plus me-1"></i>Ajouter un produit
                        </button>
                    </div>
                </div>

                <!-- Récapitulatif -->
                <div class="card border-success">
                    <div class="card-header bg-success text-white">
                        <h6 class="mb-0">
                            <i class="fas fa-calculator me-2"></i>Récapitulatif
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="notes" class="form-label">Notes (optionnel)</label>
                                    <textarea class="form-control" name="notes" id="notes" rows="3">{{ old('notes') }}</textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-sm">
                                    <tr>
                                        <td>Sous-total:</td>
                                        <td class="text-end" id="subtotalDisplay">0 XAF</td>
                                    </tr>
                                    <tr id="taxRow">
                                        <td>TVA (<span id="taxRateDisplay">19.25</span>%):</td>
                                        <td class="text-end" id="taxDisplay">0 XAF</td>
                                    </tr>
                                    <tr>
                                        <td>Livraison:</td>
                                        <td class="text-end" id="shippingDisplay">0 XAF</td>
                                    </tr>
                                    <tr class="fw-bold border-top">
                                        <td>Total:</td>
                                        <td class="text-end text-primary" id="totalDisplay">0 XAF</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Boutons d'action -->
                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('orders.index') }}" class="btn btn-secondary">Annuler</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i>Créer la commande
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let itemCount = 1;

    // Gestion de l'affichage du champ TVA
    function toggleTaxField() {
        const applyTax = document.getElementById('apply_tax');
        const taxRateField = document.getElementById('tax_rate');
        const taxRow = document.getElementById('taxRow');
        
        if (applyTax.checked) {
            taxRateField.disabled = false;
            taxRow.style.display = 'table-row';
        } else {
            taxRateField.disabled = true;
            taxRow.style.display = 'none';
        }
        calculateTotals();
    }

    // Event listeners pour la TVA
    document.getElementById('apply_tax').addEventListener('change', toggleTaxField);
    document.getElementById('tax_rate').addEventListener('input', function() {
        document.getElementById('taxRateDisplay').textContent = this.value;
        calculateTotals();
    });

    // Initialiser l'état de la TVA
    toggleTaxField();

    // Ajouter un nouvel item
    document.getElementById('addItem').addEventListener('click', function() {
        const orderItems = document.getElementById('orderItems');
        const newItem = document.querySelector('.order-item').cloneNode(true);
        
        // Réinitialiser les valeurs
        newItem.querySelectorAll('input, select').forEach(input => {
            if (input.type === 'number') {
                input.value = input.name.includes('quantity') ? '1' : '';
            } else {
                input.value = '';
            }
        });
        
        // Mettre à jour les noms des champs
        newItem.querySelectorAll('[name^="items[0]"]').forEach(input => {
            input.name = input.name.replace('items[0]', `items[${itemCount}]`);
        });
        
        // Afficher le bouton supprimer
        newItem.querySelector('.remove-item').style.display = 'block';
        
        orderItems.appendChild(newItem);
        itemCount++;
        
        // Ajouter les event listeners
        addEventListeners(newItem);
        updateRemoveButtons();
    });

    // Supprimer un item
    function removeItem(button) {
        button.closest('.order-item').remove();
        updateRemoveButtons();
        calculateTotals();
    }

    // Mettre à jour l'affichage des boutons supprimer
    function updateRemoveButtons() {
        const items = document.querySelectorAll('.order-item');
        items.forEach((item, index) => {
            const removeBtn = item.querySelector('.remove-item');
            if (items.length > 1) {
                removeBtn.style.display = 'block';
            } else {
                removeBtn.style.display = 'none';
            }
        });
    }

    // Ajouter les event listeners à un item
    function addEventListeners(item) {
        const productSelect = item.querySelector('.product-select');
        const quantityInput = item.querySelector('.quantity-input');
        const priceInput = item.querySelector('.price-input');
        const removeBtn = item.querySelector('.remove-item');

        productSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const price = selectedOption.dataset.price || 0;
            priceInput.value = price;
            calculateItemTotal(item);
            calculateTotals();
        });

        quantityInput.addEventListener('input', function() {
            calculateItemTotal(item);
            calculateTotals();
        });

        priceInput.addEventListener('input', function() {
            calculateItemTotal(item);
            calculateTotals();
        });

        if (removeBtn) {
            removeBtn.addEventListener('click', function() {
                removeItem(this);
            });
        }
    }

    // Calculer le total d'un item
    function calculateItemTotal(item) {
        const quantity = parseFloat(item.querySelector('.quantity-input').value) || 0;
        const price = parseFloat(item.querySelector('.price-input').value) || 0;
        const total = quantity * price;
        
        item.querySelector('.total-display').value = formatCurrency(total);
    }

    // Calculer les totaux généraux
    function calculateTotals() {
        let subtotal = 0;
        
        document.querySelectorAll('.order-item').forEach(item => {
            const quantity = parseFloat(item.querySelector('.quantity-input').value) || 0;
            const price = parseFloat(item.querySelector('.price-input').value) || 0;
            subtotal += quantity * price;
        });

        const shippingCost = parseFloat(document.getElementById('shipping_cost').value) || 0;
        
        // Calculer la TVA seulement si elle est activée
        let taxAmount = 0;
        const applyTax = document.getElementById('apply_tax').checked;
        if (applyTax) {
            const taxRate = parseFloat(document.getElementById('tax_rate').value) || 0;
            taxAmount = (subtotal * taxRate) / 100;
        }
        
        const total = subtotal + taxAmount + shippingCost;

        document.getElementById('subtotalDisplay').textContent = formatCurrency(subtotal);
        document.getElementById('taxDisplay').textContent = formatCurrency(taxAmount);
        document.getElementById('shippingDisplay').textContent = formatCurrency(shippingCost);
        document.getElementById('totalDisplay').textContent = formatCurrency(total);
    }

    // Formater la devise
    function formatCurrency(amount) {
        return new Intl.NumberFormat('fr-FR', {
            minimumFractionDigits: 0,
            maximumFractionDigits: 0
        }).format(amount) + ' XAF';
    }

    // Event listener pour les frais de livraison
    document.getElementById('shipping_cost').addEventListener('input', calculateTotals);

    // Initialiser les event listeners pour le premier item
    addEventListeners(document.querySelector('.order-item'));
});
</script>
@endsection