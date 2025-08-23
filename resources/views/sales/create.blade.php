@extends('layouts.app')

@section('title', 'Créer une vente')
@section('styles')
<style>
    /* Styles pour l'autocomplétion des produits */
#product_results {
    position: absolute !important;
    top: 100% !important;
    left: 0 !important;
    right: 0 !important;
    z-index: 1050 !important;
    background: white;
    border: 1px solid #dee2e6;
    border-top: none;
    border-radius: 0 0 0.375rem 0.375rem;
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    max-height: 400px;
    overflow-y: auto;
    margin-top: 0;
}

.position-relative {
    position: relative !important;
}

#product_results .list-group-item {
    border: none;
    border-bottom: 1px solid #f8f9fa;
    padding: 0.75rem 1rem;
    transition: all 0.15s ease-in-out;
    cursor: pointer;
}

#product_results .list-group-item:last-child {
    border-bottom: none;
    border-radius: 0 0 0.375rem 0.375rem;
}

#product_results .list-group-item:hover,
#product_results .list-group-item.active {
    background-color: #f8f9fa;
    border-left: 3px solid #0d6efd;
}

.loading-spinner {
    display: none;
}

.loading-spinner.show {
    display: inline-block;
}

.error-message {
    color: #dc3545;
    font-size: 0.875rem;
    margin-top: 0.25rem;
}

.sale-item {
    transition: all 0.2s ease-in-out;
    border-left: 3px solid transparent;
}

.sale-item:hover {
    border-left-color: #0d6efd;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

#tax_section {
    transition: all 0.3s ease-in-out;
}
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-plus-circle me-2"></i>Créer une vente
        </h1>
        <a href="{{ route('sales.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Retour
        </a>
    </div>

    @if($errors->has('error'))
        <div class="alert alert-danger">{{ $errors->first('error') }}</div>
    @endif

    <!-- TEST DE CONNECTIVITÉ API -->
    <div class="alert alert-info d-none" id="api-test-result">
        <strong>Test API:</strong> <span id="api-test-message"></span>
    </div>

    <form action="{{ route('sales.store') }}" method="POST" id="saleForm">
        @csrf
        
        <div class="row">
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Sélection des produits</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3 position-relative">
                            <label for="product_search" class="form-label">Rechercher un produit</label>
                            <div class="input-group">
                                <input type="text" 
                                       id="product_search" 
                                       class="form-control" 
                                       placeholder="Tapez le nom, code ou code-barres du produit..." 
                                       autocomplete="off"
                                       data-search-url="{{ route('sales.searchProducts') }}">
                                <button type="button" class="btn btn-outline-secondary" id="test-api-btn">
                                    <i class="fas fa-vial"></i> Test API
                                </button>
                            </div>
                            <div class="loading-spinner position-absolute end-0 top-50 translate-middle-y me-3" id="loading_spinner">
                                <div class="spinner-border spinner-border-sm text-primary" role="status">
                                    <span class="visually-hidden">Chargement...</span>
                                </div>
                            </div>
                            <div id="search-error" class="error-message"></div>
                            <div id="product_results" class="list-group position-absolute" style="z-index: 1000; width: 100%; max-height: 300px; overflow-y: auto; display: none;"></div>
                        </div>

                        <div id="selected_items">
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                Aucun produit sélectionné. Utilisez la recherche ci-dessus pour ajouter des produits.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Informations de la vente</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="customer_id" class="form-label">Client</label>
                            <select name="customer_id" id="customer_id" class="form-select">
                                <option value="">Client anonyme</option>
                                @foreach($customers ?? [] as $customer)
                                    <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>{{ $customer->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="sale_date" class="form-label">Date de la vente</label>
                            <input type="date" name="sale_date" id="sale_date" class="form-control" value="{{ old('sale_date', now()->format('Y-m-d')) }}">
                        </div>

                        <div class="mb-3">
                            <label for="status" class="form-label">Statut</label>
                            <select name="status" id="status" class="form-select">
                                @foreach($statuses as $status)
                                    <option value="{{ $status->value }}" {{ old('status', \App\Enums\SaleStatus::Completed->value) == $status->value ? 'selected' : '' }}>
                                        {{ $status->label() }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="discount_percentage" class="form-label">Remise (%)</label>
                            <input type="number" name="discount_percentage" id="discount_percentage" class="form-control" min="0" max="100" step="0.01" value="{{ old('discount_percentage', 0) }}">
                        </div>

                        <!-- Section TVA -->
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="apply_tax" name="apply_tax" value="1" {{ old('apply_tax') ? 'checked' : '' }}>
                                <label class="form-check-label" for="apply_tax">
                                    Appliquer la TVA
                                </label>
                            </div>
                        </div>

                        <div class="mb-3" id="tax_section" style="display: none;">
                            <label for="tax_percentage" class="form-label">Taux de TVA (%)</label>
                            <input type="number" name="tax_percentage" id="tax_percentage" class="form-control" min="0" max="30" step="0.01" value="{{ old('tax_percentage', 19.25) }}" disabled>
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Désignation / Notes</label>
                            <textarea name="notes" id="notes" class="form-control" rows="3" placeholder="Décrivez brièvement cette vente ou ajoutez des notes...">{{ old('notes') }}</textarea>
                            <small class="text-muted">Ce champ apparaîtra comme "Désignation" dans l'historique des ventes</small>
                        </div>

                        <div class="border-top pt-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Sous-total:</span>
                                <span id="subtotal">0 FCFA</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Remise:</span>
                                <span id="discount_amount">0 FCFA</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2" id="subtotal_after_discount_row">
                                <span>Sous-total après remise:</span>
                                <span id="subtotal_after_discount">0 FCFA</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2" id="tax_row" style="display: none;">
                                <span>TVA (<span id="tax_rate">19.25</span>%):</span>
                                <span id="tax_amount">0 FCFA</span>
                            </div>
                            <div class="d-flex justify-content-between mb-3">
                                <strong id="total_label">Total:</strong>
                                <strong id="total">0 FCFA</strong>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100" id="submit_btn" disabled>
                                <i class="fas fa-save me-2"></i>Enregistrer la vente
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Initialisation de l\'interface de vente...');
    
    // Configuration
    const config = {
        searchUrl: '{{ route("sales.searchProducts") }}',
        testApiUrl: '{{ route("sales.testApi") }}',
        csrfToken: '{{ csrf_token() }}',
        minSearchLength: 1,
        searchDelay: 300,
        maxResults: 15
    };

    // Variables globales
    let selectedProducts = {};
    let searchTimeout;
    let selectedIndex = -1;

    // Éléments DOM
    const elements = {
        productSearch: document.getElementById('product_search'),
        productResults: document.getElementById('product_results'),
        selectedItemsContainer: document.getElementById('selected_items'),
        discountInput: document.getElementById('discount_percentage'),
        taxCheckbox: document.getElementById('apply_tax'),
        taxInput: document.getElementById('tax_percentage'),
        taxSection: document.getElementById('tax_section'),
        submitBtn: document.getElementById('submit_btn'),
        loadingSpinner: document.getElementById('loading_spinner'),
        searchError: document.getElementById('search-error'),
        testApiBtn: document.getElementById('test-api-btn'),
        apiTestResult: document.getElementById('api-test-result'),
        apiTestMessage: document.getElementById('api-test-message')
    };

    // Gestionnaire de notifications
    const NotificationManager = {
        show: function(message, type = 'info') {
            console.log(`[${type.toUpperCase()}] ${message}`);
            
            const alertClass = {
                'info': 'alert-info',
                'success': 'alert-success', 
                'warning': 'alert-warning',
                'danger': 'alert-danger'
            }[type] || 'alert-info';
            
            const alert = document.createElement('div');
            alert.className = `alert ${alertClass} alert-dismissible fade show position-fixed`;
            alert.style.cssText = 'top: 20px; right: 20px; z-index: 9999; max-width: 400px;';
            alert.innerHTML = `
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            document.body.appendChild(alert);
            
            setTimeout(() => {
                if (alert.parentNode) {
                    alert.remove();
                }
            }, 5000);
        }
    };

    // Test de connectivité API
    async function testApiConnection() {
        console.log('🧪 Test de connectivité API...');
        
        try {
            elements.testApiBtn.disabled = true;
            elements.testApiBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Test...';
            
            const response = await fetch(config.testApiUrl, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': config.csrfToken,
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            }

            const data = await response.json();
            console.log('✅ API Test réussi:', data);
            
            elements.apiTestResult.classList.remove('d-none');
            elements.apiTestResult.className = 'alert alert-success';
            elements.apiTestMessage.textContent = `✅ ${data.message} - ${data.user}`;
            
            NotificationManager.show('API connectée avec succès!', 'success');
            
        } catch (error) {
            console.error('❌ Erreur API Test:', error);
            
            elements.apiTestResult.classList.remove('d-none');
            elements.apiTestResult.className = 'alert alert-danger';
            elements.apiTestMessage.textContent = `❌ Erreur: ${error.message}`;
            
            NotificationManager.show('Erreur de connexion API!', 'danger');
            
        } finally {
            elements.testApiBtn.disabled = false;
            elements.testApiBtn.innerHTML = '<i class="fas fa-vial"></i> Test API';
        }
    }

    // Fonction de recherche de produits via API
    async function searchProducts(query) {
        console.log('🔍 Recherche de produits:', query);
        
        elements.loadingSpinner.classList.add('show');
        elements.searchError.textContent = '';

        try {
            const url = new URL(config.searchUrl);
            url.searchParams.append('q', query);

            const response = await fetch(url, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': config.csrfToken,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            });

            console.log('📡 Réponse API Status:', response.status);

            if (!response.ok) {
                const errorData = await response.json().catch(() => ({}));
                throw new Error(errorData.message || `HTTP ${response.status}: ${response.statusText}`);
            }

            const products = await response.json();
            console.log('📦 Produits reçus:', products);
            
            if (!Array.isArray(products)) {
                throw new Error('Réponse API invalide: format attendu = array');
            }

            return products;

        } catch (error) {
            console.error('❌ Erreur recherche produits:', error);
            elements.searchError.textContent = `Erreur: ${error.message}`;
            throw error;
            
        } finally {
            elements.loadingSpinner.classList.remove('show');
        }
    }

    // Fonction pour afficher les résultats de recherche
    function displaySearchResults(products) {
        console.log('📋 Affichage de', products.length, 'produits');

        if (!products || products.length === 0) {
            elements.productResults.innerHTML = '<div class="list-group-item text-muted">Aucun produit trouvé</div>';
            elements.productResults.style.display = 'block';
            selectedIndex = -1;
            return;
        }

        elements.productResults.style.display = 'block';
        elements.productResults.innerHTML = '';
        selectedIndex = -1;

        products.forEach((product, index) => {
            const item = document.createElement('div');
            item.className = 'list-group-item list-group-item-action product-search-item';
            item.dataset.index = index;
            item.dataset.productId = product.id;
            
            const isAvailable = product.is_available !== false && product.quantity > 0 && product.selling_price > 0;
            
            item.innerHTML = `
                <div class="d-flex justify-content-between align-items-center">
                    <div class="flex-grow-1">
                        <div class="fw-semibold">${product.name}</div>
                        <div class="text-muted small">
                            <span class="me-3">Prix: ${Math.round(product.selling_price)} FCFA</span>
                            <span class="me-3">Stock: ${product.quantity}</span>
                            ${product.code ? `<span>Code: ${product.code}</span>` : ''}
                        </div>
                    </div>
                    <span class="badge ${isAvailable ? 'bg-success' : 'bg-warning'} ms-2">
                        ${isAvailable ? 'Disponible' : 'Indisponible'}
                    </span>
                </div>
            `;
            
            if (isAvailable) {
                const selectProduct = (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    addProductToSale(product);
                    clearSearch();
                };

                item.addEventListener('mousedown', selectProduct);
                item.addEventListener('click', selectProduct);
                
                item.addEventListener('mouseenter', function() {
                    clearActiveStates();
                    this.classList.add('active');
                    selectedIndex = index;
                });
            } else {
                item.classList.add('disabled');
                item.style.opacity = '0.6';
                item.style.cursor = 'not-allowed';
            }
            
            elements.productResults.appendChild(item);
        });
    }

    // Fonction pour ajouter un produit à la vente
    function addProductToSale(product, quantity = 1) {
        console.log('➕ Ajout produit:', product.name);
        
        const productId = product.id;
        
        if (selectedProducts[productId]) {
            NotificationManager.show(`${product.name} est déjà dans la liste`, 'warning');
            return;
        }
        
        if (!product.selling_price || product.selling_price <= 0) {
            NotificationManager.show(`Prix manquant pour ${product.name}`, 'danger');
            return;
        }
        
        selectedProducts[productId] = {
            ...product,
            selected_quantity: quantity,
            unit_price: product.selling_price
        };
        
        renderSelectedItems();
        updateTotals();
        updateDesignation();
        NotificationManager.show(`${product.name} ajouté à la vente`, 'success');
    }

    // Nouvelle fonction pour mettre à jour automatiquement la désignation
    function updateDesignation() {
        const notesField = document.getElementById('notes');
        const productNames = Object.values(selectedProducts).map(product => product.name);
        
        if (productNames.length > 0) {
            // Limiter à 3 produits pour éviter un texte trop long
            if (productNames.length <= 3) {
                notesField.value = productNames.join(', ');
            } else {
                notesField.value = `${productNames.slice(0, 3).join(', ')} et ${productNames.length - 3} autre(s)`;
            }
        } else {
            notesField.value = '';
        }
    }

    // Fonction pour afficher les produits sélectionnés
    function renderSelectedItems() {
        console.log('🎨 Rendu des items sélectionnés');
        
        if (Object.keys(selectedProducts).length === 0) {
            elements.selectedItemsContainer.innerHTML = `
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    Aucun produit sélectionné. Utilisez la recherche ci-dessus pour ajouter des produits.
                </div>
            `;
            return;
        }
        
        elements.selectedItemsContainer.innerHTML = '';
        
        Object.values(selectedProducts).forEach(product => {
            const itemDiv = document.createElement('div');
            itemDiv.className = 'card mb-3 sale-item';
            itemDiv.dataset.productId = product.id;
            
            const maxQuantity = parseInt(product.quantity || 0);
            
            itemDiv.innerHTML = `
                <div class="card-body">
                    <div class="row align-items-end">
                        <div class="col-md-3">
                            <label class="form-label small text-muted">Produit</label>
                            <h6 class="mb-1 product-name">${product.name}</h6>
                            <small class="text-muted d-block">Stock: <span class="stock-quantity">${maxQuantity}</span></small>
                            <input type="hidden" name="items[${product.id}][product_id]" class="product-id" value="${product.id}">
                        </div>
                        <div class="col-md-2">
                            <label for="price-${product.id}" class="form-label small text-muted">P.U.</label>
                            <input type="number" id="price-${product.id}" name="items[${product.id}][unit_price]" 
                                   class="form-control unit-price-input" 
                                   min="0" step="0.01" value="${product.unit_price}">
                        </div>
                        <div class="col-md-2">
                            <label for="qty-${product.id}" class="form-label small text-muted">Quantité</label>
                            <input type="number" id="qty-${product.id}" name="items[${product.id}][quantity]" 
                                   class="form-control quantity-input" 
                                   min="1" max="${maxQuantity}" value="${product.selected_quantity}">
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small text-muted">Total</label>
                            <div class="form-control-plaintext fw-bold item-total">
                                ${Math.round(product.unit_price * product.selected_quantity)} FCFA
                            </div>
                        </div>
                        <div class="col-md-2 text-end">
                            <button type="button" class="btn btn-danger btn-sm remove-item">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            `;
            
            elements.selectedItemsContainer.appendChild(itemDiv);
            
            // Gestionnaires d'événements pour cet item
            const quantityInput = itemDiv.querySelector('.quantity-input');
            const unitPriceInput = itemDiv.querySelector('.unit-price-input');
            const removeBtn = itemDiv.querySelector('.remove-item');
            const itemTotalSpan = itemDiv.querySelector('.item-total');
            
            // Gestion des changements de prix unitaire
            unitPriceInput.addEventListener('input', function() {
                const newPrice = parseFloat(this.value) || 0;
                
                if (newPrice < 0) {
                    this.value = 0;
                    selectedProducts[product.id].unit_price = 0;
                } else {
                    selectedProducts[product.id].unit_price = newPrice;
                }
                
                const currentQuantity = selectedProducts[product.id].selected_quantity;
                const itemTotal = selectedProducts[product.id].unit_price * currentQuantity;
                itemTotalSpan.textContent = `${Math.round(itemTotal)} FCFA`;
                
                updateTotals();
            });
            
            // Gestion des changements de quantité
            quantityInput.addEventListener('input', function() {
                const newQuantity = parseInt(this.value) || 1;
                const maxQty = parseInt(this.getAttribute('max')) || 1;
                
                if (newQuantity < 1) {
                    this.value = 1;
                    selectedProducts[product.id].selected_quantity = 1;
                } else if (newQuantity > maxQty) {
                    this.value = maxQty;
                    selectedProducts[product.id].selected_quantity = maxQty;
                    NotificationManager.show(`Quantité limitée à ${maxQty} pour ${product.name}`, 'warning');
                } else {
                    selectedProducts[product.id].selected_quantity = newQuantity;
                }
                
                const itemTotal = selectedProducts[product.id].unit_price * selectedProducts[product.id].selected_quantity;
                itemTotalSpan.textContent = `${Math.round(itemTotal)} FCFA`;
                
                updateTotals();
            });
            
            // Gestion de la suppression
            // Fonction de suppression pour mettre à jour la désignation
            // Dans renderSelectedItems() :
            removeBtn.addEventListener('click', function() {
                delete selectedProducts[product.id];
                itemDiv.remove();
                updateTotals();
                updateDesignation();
                NotificationManager.show(`${product.name} retiré de la vente`, 'info');
                
                if (Object.keys(selectedProducts).length === 0) {
                    renderSelectedItems();
                }
            });
        });
    }

    // Fonction pour mettre à jour les totaux
    function updateTotals() {
        let subtotal = 0;
        
        // Calculer le sous-total
        Object.values(selectedProducts).forEach(product => {
            subtotal += product.unit_price * product.selected_quantity;
        });
        
        // Récupérer les pourcentages
        const discountPercentage = parseFloat(elements.discountInput.value) || 0;
        const applyTax = elements.taxCheckbox.checked;
        const taxPercentage = applyTax ? (parseFloat(elements.taxInput.value) || 0) : 0;
        
        // Calculer la remise
        const discountAmount = subtotal * (discountPercentage / 100);
        const subtotalAfterDiscount = subtotal - discountAmount;
        
        // Calculer la TVA seulement si activée
        const taxAmount = applyTax ? (subtotalAfterDiscount * (taxPercentage / 100)) : 0;
        
        // Calculer le total
        const total = subtotalAfterDiscount + taxAmount;
        
        // Mettre à jour l'affichage
        document.getElementById('subtotal').textContent = `${Math.round(subtotal)} FCFA`;
        document.getElementById('discount_amount').textContent = `${Math.round(discountAmount)} FCFA`;
        document.getElementById('subtotal_after_discount').textContent = `${Math.round(subtotalAfterDiscount)} FCFA`;
        
        // Afficher/masquer les lignes TVA selon l'état de la case
        const taxRow = document.getElementById('tax_row');
        const totalLabel = document.getElementById('total_label');
        
        if (applyTax && taxAmount > 0) {
            taxRow.style.display = 'flex';
            document.getElementById('tax_rate').textContent = taxPercentage.toFixed(2);
            document.getElementById('tax_amount').textContent = `${Math.round(taxAmount)} FCFA`;
            totalLabel.textContent = 'Total TTC:';
        } else {
            taxRow.style.display = 'none';
            totalLabel.textContent = 'Total:';
        }
        
        document.getElementById('total').textContent = `${Math.round(total)} FCFA`;
        
        // Activer/désactiver le bouton de soumission
        elements.submitBtn.disabled = Object.keys(selectedProducts).length === 0;
        
        console.log('💰 Totaux mis à jour:', {
            subtotal: Math.round(subtotal),
            discount: Math.round(discountAmount),
            subtotalAfterDiscount: Math.round(subtotalAfterDiscount),
            applyTax: applyTax,
            tax: Math.round(taxAmount),
            total: Math.round(total)
        });
    }

    // Fonctions utilitaires
    function clearActiveStates() {
        elements.productResults.querySelectorAll('.product-search-item').forEach(item => {
            item.classList.remove('active');
        });
    }

    function clearSearch() {
        elements.productSearch.value = '';
        elements.productResults.innerHTML = '';
        elements.productResults.style.display = 'none';
        selectedIndex = -1;
        setTimeout(() => elements.productSearch.focus(), 100);
    }

    // ÉVÉNEMENTS
    
    // Test API
    elements.testApiBtn.addEventListener('click', testApiConnection);

    // Recherche de produits
    elements.productSearch.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        const query = this.value.trim();
        
        if (query.length < config.minSearchLength) {
            elements.productResults.innerHTML = '';
            elements.productResults.style.display = 'none';
            selectedIndex = -1;
            return;
        }

        searchTimeout = setTimeout(() => {
            searchProducts(query)
                .then(products => displaySearchResults(products))
                .catch(error => {
                    console.error('Erreur lors de la recherche:', error);
                    elements.productResults.innerHTML = `
                        <div class="list-group-item text-danger">
                            <i class="fas fa-exclamation-triangle me-2"></i>Erreur de recherche: ${error.message}
                        </div>
                    `;
                    elements.productResults.style.display = 'block';
                });
        }, config.searchDelay);
    });

    // Navigation clavier
    elements.productSearch.addEventListener('keydown', function(e) {
        const availableItems = elements.productResults.querySelectorAll('.product-search-item:not(.disabled)');
        const totalItems = availableItems.length;
        
        switch(e.key) {
            case 'ArrowDown':
                e.preventDefault();
                if (totalItems > 0) {
                    selectedIndex = selectedIndex < totalItems - 1 ? selectedIndex + 1 : 0;
                    updateKeyboardSelection();
                }
                break;
                
            case 'ArrowUp':
                e.preventDefault();
                if (totalItems > 0) {
                    selectedIndex = selectedIndex > 0 ? selectedIndex - 1 : totalItems - 1;
                    updateKeyboardSelection();
                }
                break;
                
            case 'Enter':
                e.preventDefault();
                if (selectedIndex >= 0 && availableItems[selectedIndex]) {
                    availableItems[selectedIndex].click();
                }
                break;
                
            case 'Escape':
                clearSearch();
                break;
        }
    });

    function updateKeyboardSelection() {
        const items = elements.productResults.querySelectorAll('.product-search-item:not(.disabled)');
        clearActiveStates();
        
        if (selectedIndex >= 0 && selectedIndex < items.length) {
            const activeItem = items[selectedIndex];
            activeItem.classList.add('active');
            activeItem.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
        }
    }

    // Clics extérieurs
    document.addEventListener('click', function(e) {
        if (!elements.productSearch.contains(e.target) && !elements.productResults.contains(e.target)) {
            setTimeout(() => {
                elements.productResults.innerHTML = '';
                elements.productResults.style.display = 'none';
                selectedIndex = -1;
            }, 150);
        }
    });

    // Empêcher fermeture sur les résultats
    elements.productResults.addEventListener('mousedown', function(e) {
        e.preventDefault();
    });

    // Gestion des remises
    elements.discountInput.addEventListener('input', function() {
        const discount = parseFloat(this.value) || 0;
        if (discount < 0) this.value = 0;
        if (discount > 100) this.value = 100;
        updateTotals();
    });

    // Gestion de l'activation/désactivation de la TVA
    elements.taxCheckbox.addEventListener('change', function() {
        if (this.checked) {
            elements.taxSection.style.display = 'block';
            elements.taxInput.disabled = false;
            // Animation d'apparition
            elements.taxSection.style.opacity = '0';
            setTimeout(() => {
                elements.taxSection.style.opacity = '1';
            }, 10);
        } else {
            elements.taxSection.style.display = 'none';
            elements.taxInput.disabled = true;
        }
        updateTotals();
    });

    // Gestion des changements de taux de TVA
    elements.taxInput.addEventListener('input', function() {
        const tax = parseFloat(this.value) || 0;
        if (tax < 0) this.value = 0;
        if (tax > 30) this.value = 30;
        updateTotals();
    });

    // Validation avant soumission
    document.getElementById('saleForm').addEventListener('submit', function(e) {
        if (Object.keys(selectedProducts).length === 0) {
            e.preventDefault();
            NotificationManager.show('Veuillez ajouter au moins un produit à la vente', 'warning');
            return false;
        }

        elements.submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Enregistrement...';
        elements.submitBtn.disabled = true;
    });

    // INITIALISATION
    console.log('✅ Interface de vente initialisée');
    elements.productResults.style.display = 'none';
    updateTotals();

    // Initialiser l'état de la TVA au chargement
    if (elements.taxCheckbox.checked) {
        elements.taxSection.style.display = 'block';
        elements.taxInput.disabled = false;
    }
    
    // Test automatique de l'API au chargement
    setTimeout(() => {
        testApiConnection();
        elements.productSearch.focus();
    }, 500);

    // Debug pour développement
    if (window.location.hostname === 'localhost' || window.location.hostname === '127.0.0.1') {
        window.salesDebug = {
            config,
            elements,
            selectedProducts,
            searchProducts,
            testApi: testApiConnection,
            clearCart: () => {
                selectedProducts = {};
                renderSelectedItems();
                updateTotals();
            }
        };
        console.log('🛠️ Debug: window.salesDebug disponible');
    }
});
</script>

@endsection@extends('layouts.app')