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

/* Styles pour les contrôles de prix rapide */
.price-quick-adjust {
    margin-top: 0.25rem;
}

.price-quick-adjust .btn-group-sm > .btn {
    padding: 0.2rem 0.4rem;
    font-size: 0.75rem;
    line-height: 1.2;
}

.unit-price-input {
    font-weight: 600;
    color: #0d6efd;
}

.unit-price-input:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
}

/* Animation pour les changements de prix */
.unit-price-input.price-changed {
    animation: priceFlash 0.5s ease-in-out;
}

@keyframes priceFlash {
    0% { background-color: #fff3cd; }
    50% { background-color: #ffeaa7; }
    100% { background-color: transparent; }
}

/* Tooltip pour les raccourcis clavier */
.price-input-wrapper {
    position: relative;
}

.keyboard-shortcuts {
    position: absolute;
    top: -35px;
    left: 0;
    background: rgba(0,0,0,0.8);
    color: white;
    padding: 5px 10px;
    border-radius: 4px;
    font-size: 11px;
    white-space: nowrap;
    opacity: 0;
    visibility: hidden;
    transition: all 0.2s;
    z-index: 1000;
}

.unit-price-input:focus + .keyboard-shortcuts {
    opacity: 1;
    visibility: visible;
}

/* Style pour les champs de prix en mode édition */
.edit-mode .unit-price-input {
    background-color: #f8f9fa;
    border-left: 3px solid #ffc107;
}

/* Responsive pour mobile */
@media (max-width: 768px) {
    .price-quick-adjust .btn-group {
        display: flex;
        flex-wrap: wrap;
        gap: 2px;
    }
    
    .price-quick-adjust .btn {
        flex: 1;
        min-width: 45px;
    }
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
    <!-- <div class="alert alert-info d-none" id="api-test-result">
        <strong>Test API:</strong> <span id="api-test-message"></span>
    </div> -->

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
(function() {
    'use strict';

    /**
     * Manages notifications for the user.
     */
    const NotificationManager = {
        show(message, type = 'info') {
            const alertClass = {
                'info': 'alert-info', 
                'success': 'alert-success',
                'warning': 'alert-warning', 
                'danger': 'alert-danger'
            }[type] || 'alert-info';

            const alert = document.createElement('div');
            alert.className = `alert ${alertClass} alert-dismissible fade show position-fixed`;
            alert.style.cssText = 'top: 20px; right: 20px; z-index: 9999; max-width: 400px;';
            alert.innerHTML = `${message}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>`;
            document.body.appendChild(alert);

            setTimeout(() => alert.remove(), 5000);
        }
    };

    /**
 * Gestionnaire intelligent pour les champs de prix
 */
const PriceStepController = {
    init() {
        this.setupPriceInputs();
    },

    setupPriceInputs() {
        // Sélectionner tous les champs de prix unitaire
        document.addEventListener('input', (e) => {
            if (e.target.matches('.unit-price-input')) {
                this.handlePriceInput(e.target);
            }
        });

        // Gestion des touches fléchées pour ajustement rapide
        document.addEventListener('keydown', (e) => {
            if (e.target.matches('.unit-price-input')) {
                this.handlePriceKeydown(e);
            }
        });
    },

    handlePriceInput(input) {
        // Permettre la saisie libre mais valider la valeur
        let value = parseFloat(input.value) || 0;
        
        // Arrondir à l'entier le plus proche pour éviter les décimales
        if (value !== Math.floor(value)) {
            value = Math.round(value);
            input.value = value;
        }

        // Mettre à jour l'interface si c'est un champ existant
        if (input.closest('.sale-item')) {
            const itemCard = input.closest('.sale-item');
            const productId = itemCard.dataset.productId;
            const product = SaleCreator.state.selectedProducts[productId];
            if (product) {
                product.unit_price = value;
                SaleCreator._updateTotals();
                SaleCreator._renderSelectedItems();
            }
        }
    },

    handlePriceKeydown(e) {
        const input = e.target;
        const currentValue = parseFloat(input.value) || 0;
        let stepValue = 100; // Par défaut, pas de 100

        // Modifier le pas selon les touches modificatrices
        if (e.shiftKey) {
            stepValue = 1000; // Shift = pas de 1000
        } else if (e.ctrlKey || e.metaKey) {
            stepValue = 10; // Ctrl/Cmd = pas de 10
        } else if (e.altKey) {
            stepValue = 50; // Alt = pas de 50
        }

        let newValue = currentValue;

        switch (e.key) {
            case 'ArrowUp':
                e.preventDefault();
                newValue = currentValue + stepValue;
                break;
            case 'ArrowDown':
                e.preventDefault();
                newValue = Math.max(0, currentValue - stepValue);
                break;
            case 'PageUp':
                e.preventDefault();
                newValue = currentValue + (stepValue * 10);
                break;
            case 'PageDown':
                e.preventDefault();
                newValue = Math.max(0, currentValue - (stepValue * 10));
                break;
            default:
                return; // Ne rien faire pour les autres touches
        }

        input.value = newValue;
        this.handlePriceInput(input);
        
        // Déclencher l'événement input pour mettre à jour l'interface
        input.dispatchEvent(new Event('input', { bubbles: true }));
    }
};

    // Ajouter des boutons de réglage rapide pour les prix
const PriceQuickAdjust = {
    addQuickAdjustButtons(priceInput) {
        const container = priceInput.parentElement;
        
        // Vérifier si les boutons existent déjà
        if (container.querySelector('.price-quick-adjust')) {
            return;
        }

        const adjustContainer = document.createElement('div');
        adjustContainer.className = 'price-quick-adjust mt-1';
        adjustContainer.innerHTML = `
            <div class="btn-group btn-group-sm" role="group">
                <button type="button" class="btn btn-outline-secondary" data-adjust="-1000" title="−1000">
                    −1k
                </button>
                <button type="button" class="btn btn-outline-secondary" data-adjust="-100" title="−100">
                    −100
                </button>
                <button type="button" class="btn btn-outline-secondary" data-adjust="+100" title="+100">
                    +100
                </button>
                <button type="button" class="btn btn-outline-secondary" data-adjust="+1000" title="+1000">
                    +1k
                </button>
            </div>
            <small class="text-muted d-block mt-1">
                Flèches: ±100 | Shift+Flèches: ±1000 | Ctrl+Flèches: ±10
            </small>
        `;

        container.appendChild(adjustContainer);

        // Gestionnaires pour les boutons de réglage
        adjustContainer.addEventListener('click', (e) => {
            if (e.target.hasAttribute('data-adjust')) {
                const adjustment = parseInt(e.target.dataset.adjust);
                const currentValue = parseFloat(priceInput.value) || 0;
                const newValue = Math.max(0, currentValue + adjustment);
                
                priceInput.value = newValue;
                priceInput.dispatchEvent(new Event('input', { bubbles: true }));
                priceInput.focus();
            }
        });
    }
};

// Modifier la méthode _renderSelectedItems de SaleCreator pour inclure les nouveaux contrôles
const originalRenderSelectedItems = SaleCreator._renderSelectedItems;
SaleCreator._renderSelectedItems = function() {
    originalRenderSelectedItems.call(this);
    
    // Ajouter les contrôles de prix rapide après le rendu
    document.querySelectorAll('.unit-price-input').forEach(input => {
        PriceQuickAdjust.addQuickAdjustButtons(input);
    });
};

// Initialiser le contrôleur de prix
document.addEventListener('DOMContentLoaded', () => {
    PriceStepController.init();
});

    /**
     * Main application object for creating a sale.
     */
    const SaleCreator = {
        config: {},
        state: {
            selectedProducts: {},
            searchTimeout: null,
            selectedIndex: -1,
            productsCache: {}
        },
        elements: {},

        /**
         * Initializes the application.
         */
        init(config) {
            console.log('🚀 Initialisation de l\'interface de vente...');
            this.config = config;
            this._cacheElements();
            this._bindEvents();
            this._updateTotals();
            this._initializeTaxSection();
            
            setTimeout(() => {
                this._testApiConnection();
                this.elements.productSearch.focus();
            }, 500);

            this._exposeDebugUtils();
            console.log('✅ Interface de vente initialisée');
        },

        /**
         * Caches frequently used DOM elements.
         */
        _cacheElements() {
            this.elements = {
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
                apiTestMessage: document.getElementById('api-test-message'),
                notesField: document.getElementById('notes'),
                saleForm: document.getElementById('saleForm'),
                subtotal: document.getElementById('subtotal'),
                discountAmount: document.getElementById('discount_amount'),
                subtotalAfterDiscount: document.getElementById('subtotal_after_discount'),
                taxRow: document.getElementById('tax_row'),
                taxRate: document.getElementById('tax_rate'),
                taxAmount: document.getElementById('tax_amount'),
                totalLabel: document.getElementById('total_label'),
                total: document.getElementById('total'),
            };
        },

        /**
         * Binds all necessary event listeners.
         */
        _bindEvents() {
            this.elements.testApiBtn.addEventListener('click', () => this._testApiConnection());
            this.elements.productSearch.addEventListener('input', (e) => this._handleProductSearch(e));
            this.elements.productSearch.addEventListener('keydown', (e) => this._handleSearchKeyDown(e));
            this.elements.productResults.addEventListener('mousedown', (e) => e.preventDefault());
            this.elements.productResults.addEventListener('click', (e) => this._handleSearchResultClick(e));
            this.elements.discountInput.addEventListener('input', () => this._updateTotals());
            this.elements.taxCheckbox.addEventListener('change', () => this._handleTaxToggle());
            this.elements.taxInput.addEventListener('input', () => this._updateTotals());
            this.elements.saleForm.addEventListener('submit', (e) => this._handleFormSubmit(e));

            // Event delegation for selected items
            this.elements.selectedItemsContainer.addEventListener('input', (e) => {
                if (e.target.matches('.quantity-input, .unit-price-input')) {
                    this._handleItemDetailChange(e.target);
                }
            });
            this.elements.selectedItemsContainer.addEventListener('click', (e) => {
                if (e.target.closest('.remove-item')) {
                    const itemCard = e.target.closest('.sale-item');
                    this._removeItem(itemCard.dataset.productId);
                }
            });

            document.addEventListener('click', (e) => {
                if (!this.elements.productSearch.contains(e.target) && !this.elements.productResults.contains(e.target)) {
                    this._clearSearch();
                }
            });
        },

        // --- API Methods ---

        async _fetch(url, options = {}) {
            const defaultHeaders = {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': this.config.csrfToken,
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            };
            const response = await fetch(url, { 
                ...options, 
                headers: { ...defaultHeaders, ...options.headers } 
            });
            
            if (!response.ok) {
                const errorData = await response.json().catch(() => ({}));
                throw new Error(errorData.message || `HTTP ${response.status}: ${response.statusText}`);
            }
            return response.json();
        },

        async _testApiConnection() {
            console.log('🧪 Test de connectivité API...');
            this.elements.testApiBtn.disabled = true;
            this.elements.testApiBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Test...';
            
            try {
                const data = await this._fetch(this.config.testApiUrl);
                
                if (this.elements.apiTestResult) {
                    this.elements.apiTestResult.classList.remove('d-none', 'alert-danger');
                    this.elements.apiTestResult.classList.add('alert-success');
                }
                
                if (this.elements.apiTestMessage) {
                    this.elements.apiTestMessage.textContent = `✅ ${data.message} - ${data.user}`;
                }
                
                NotificationManager.show('API connectée avec succès!', 'success');
            } catch (error) {
                if (this.elements.apiTestResult) {
                    this.elements.apiTestResult.classList.remove('d-none', 'alert-success');
                    this.elements.apiTestResult.classList.add('alert-danger');
                }
                
                if (this.elements.apiTestMessage) {
                    this.elements.apiTestMessage.textContent = `❌ Erreur: ${error.message}`;
                }
                
                NotificationManager.show('Erreur de connexion API!', 'danger');
            } finally {
                this.elements.testApiBtn.disabled = false;
                this.elements.testApiBtn.innerHTML = '<i class="fas fa-vial"></i> Test API';
            }
        },

        async _searchProducts(query) {
            console.log('🔍 Recherche de produits:', query);
            this.elements.loadingSpinner.classList.add('show');
            this.elements.searchError.textContent = '';
            
            try {
                const url = new URL(this.config.searchUrl, window.location.origin);
                url.searchParams.append('q', query);
                const products = await this._fetch(url.toString());
                
                if (!Array.isArray(products)) {
                    throw new Error('Réponse API invalide');
                }
                
                products.forEach(p => this.state.productsCache[p.id] = p);
                return products;
            } catch (error) {
                console.error('❌ Erreur recherche produits:', error);
                this.elements.searchError.textContent = `Erreur: ${error.message}`;
                throw error;
            } finally {
                this.elements.loadingSpinner.classList.remove('show');
            }
        },

        // --- Event Handlers ---

        _handleProductSearch(event) {
            clearTimeout(this.state.searchTimeout);
            const query = event.target.value.trim();

            if (query.length < this.config.minSearchLength) {
                this._clearSearchResults();
                return;
            }

            this.state.searchTimeout = setTimeout(() => {
                this._searchProducts(query)
                    .then(products => this._displaySearchResults(products))
                    .catch(error => {
                        this.elements.productResults.innerHTML = `
                            <div class="list-group-item text-danger">
                                <i class="fas fa-exclamation-triangle me-2"></i>Erreur: ${error.message}
                            </div>
                        `;
                        this.elements.productResults.style.display = 'block';
                    });
            }, this.config.searchDelay);
        },

        _handleSearchKeyDown(e) {
            const items = this.elements.productResults.querySelectorAll('.product-search-item:not(.disabled)');
            if (!items.length) return;

            const updateSelection = (newIndex) => {
                this.state.selectedIndex = newIndex;
                items.forEach((item, i) => item.classList.toggle('active', i === newIndex));
                items[newIndex]?.scrollIntoView({ block: 'nearest' });
            };

            switch (e.key) {
                case 'ArrowDown':
                    e.preventDefault();
                    updateSelection((this.state.selectedIndex + 1) % items.length);
                    break;
                case 'ArrowUp':
                    e.preventDefault();
                    updateSelection((this.state.selectedIndex - 1 + items.length) % items.length);
                    break;
                case 'Enter':
                    e.preventDefault();
                    if (this.state.selectedIndex >= 0) {
                        items[this.state.selectedIndex].click();
                    }
                    break;
                case 'Escape':
                    this._clearSearch();
                    break;
            }
        },

        _handleSearchResultClick(e) {
            const item = e.target.closest('.product-search-item');
            if (!item || item.classList.contains('disabled')) return;
            
            const productId = item.dataset.productId;
            const product = this.state.productsCache[productId];
            if (product) {
                this._addProductToSale(product);
                this._clearSearch();
            }
        },

        _handleItemDetailChange(input) {
            const itemCard = input.closest('.sale-item');
            const productId = itemCard.dataset.productId;
            const product = this.state.selectedProducts[productId];

            if (input.classList.contains('quantity-input')) {
                const newQuantity = parseInt(input.value) || 1;
                const maxQty = parseInt(input.getAttribute('max')) || 1;
                product.selected_quantity = Math.max(1, Math.min(newQuantity, maxQty));
                
                if (newQuantity > maxQty) {
                    NotificationManager.show(`Quantité limitée à ${maxQty} pour ${product.name}`, 'warning');
                }
                input.value = product.selected_quantity;
            } else if (input.classList.contains('unit-price-input')) {
                const newPrice = parseFloat(input.value) || 0;
                product.unit_price = Math.max(0, newPrice);
                input.value = product.unit_price;
            }

            this._updateTotals();
            this._updateItemTotal(itemCard, product);
        },

        _handleTaxToggle() {
            const isChecked = this.elements.taxCheckbox.checked;
            this.elements.taxSection.style.display = isChecked ? 'block' : 'none';
            this.elements.taxInput.disabled = !isChecked;
            
            if (isChecked) {
                this.elements.taxSection.style.opacity = '0';
                setTimeout(() => { this.elements.taxSection.style.opacity = '1'; }, 10);
            }
            this._updateTotals();
        },

        _handleFormSubmit(e) {
            if (Object.keys(this.state.selectedProducts).length === 0) {
                e.preventDefault();
                NotificationManager.show('Veuillez ajouter au moins un produit à la vente', 'warning');
                return;
            }
            this.elements.submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Enregistrement...';
            this.elements.submitBtn.disabled = true;
        },

        // --- Logic/State Methods ---

        _addProductToSale(product, quantity = 1) {
            const productId = product.id;
            if (this.state.selectedProducts[productId]) {
                NotificationManager.show(`${product.name} est déjà dans la liste`, 'warning');
                return;
            }
            if (!product.selling_price || product.selling_price <= 0) {
                NotificationManager.show(`Prix manquant pour ${product.name}`, 'danger');
                return;
            }
            
            this.state.selectedProducts[productId] = {
                ...product,
                selected_quantity: quantity,
                unit_price: product.selling_price
            };
            
            this._renderSelectedItems();
            this._updateTotals();
            this._updateDesignation();
            NotificationManager.show(`${product.name} ajouté à la vente`, 'success');
        },

        _removeItem(productId) {
            const product = this.state.selectedProducts[productId];
            if (product) {
                delete this.state.selectedProducts[productId];
                this._renderSelectedItems();
                this._updateTotals();
                this._updateDesignation();
                NotificationManager.show(`${product.name} retiré de la vente`, 'info');
            }
        },

        // --- UI Methods ---

        _displaySearchResults(products) {
            if (!products || products.length === 0) {
                this.elements.productResults.innerHTML = '<div class="list-group-item text-muted">Aucun produit trouvé</div>';
            } else {
                this.elements.productResults.innerHTML = products.map((product, index) => {
                    const isAvailable = product.is_available !== false && product.quantity > 0 && product.selling_price > 0;
                    return `
                        <div class="list-group-item list-group-item-action product-search-item ${isAvailable ? '' : 'disabled'}" 
                             data-index="${index}" data-product-id="${product.id}"
                             style="${isAvailable ? '' : 'opacity: 0.6; cursor: not-allowed;'}">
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
                        </div>
                    `;
                }).join('');
            }
            this.elements.productResults.style.display = 'block';
            this.state.selectedIndex = -1;
        },

        _renderSelectedItems() {
            const products = Object.values(this.state.selectedProducts);
            if (products.length === 0) {
                this.elements.selectedItemsContainer.innerHTML = `
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Aucun produit sélectionné. Utilisez la recherche ci-dessus pour ajouter des produits.
                    </div>`;
                return;
            }

            this.elements.selectedItemsContainer.innerHTML = products.map(product => {
                const maxQuantity = parseInt(product.quantity || 0);
                const itemTotal = Math.round(product.unit_price * product.selected_quantity);
                return `
                    <div class="card mb-3 sale-item" data-product-id="${product.id}">
                        <div class="card-body">
                            <div class="row align-items-end">
                                <div class="col-md-3">
                                    <label class="form-label small text-muted">Produit</label>
                                    <h6 class="mb-1 product-name">${product.name}</h6>
                                    <small class="text-muted d-block">Stock: <span class="stock-quantity">${maxQuantity}</span></small>
                                    <input type="hidden" name="items[${product.id}][product_id]" value="${product.id}">
                                </div>
                                <div class="col-md-2">
                                    <label for="unit_price-${product.id}" class="form-label small text-muted">P.U.</label>
                                    <input type="number" id="unit_price-${product.id}" name="items[${product.id}][unit_price]" class="form-control unit-price-input" min="0" step="0.01" value="${product.unit_price}">
                                </div>
                                <div class="col-md-2">
                                    <label for="qty-${product.id}" class="form-label small text-muted">Quantité</label>
                                    <input type="number" id="qty-${product.id}" name="items[${product.id}][quantity]" class="form-control quantity-input" min="1" max="${maxQuantity}" value="${product.selected_quantity}">
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small text-muted">Total</label>
                                    <div class="form-control-plaintext fw-bold item-total">${itemTotal} FCFA</div>
                                </div>
                                <div class="col-md-2 text-end">
                                    <button type="button" class="btn btn-danger btn-sm remove-item">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>`;
            }).join('');

            // Ajouter les contrôles de prix rapide après le rendu
            setTimeout(() => {
                document.querySelectorAll('.unit-price-input').forEach(input => {
                    PriceQuickAdjust.addQuickAdjustButtons(input);
                });
            }, 100);
        },

        _updateItemTotal(itemCard, product) {
            const totalElement = itemCard.querySelector('.item-total');
            if (totalElement) {
                const itemTotal = Math.round(product.unit_price * product.selected_quantity);
                totalElement.textContent = `${itemTotal} FCFA`;
            }
        },

        _updateTotals() {
            const subtotal = Object.values(this.state.selectedProducts).reduce((sum, p) => sum + (p.unit_price * p.selected_quantity), 0);
            const discountPercentage = parseFloat(this.elements.discountInput.value) || 0;
            const applyTax = this.elements.taxCheckbox.checked;
            const taxPercentage = applyTax ? (parseFloat(this.elements.taxInput.value) || 0) : 0;

            const discountAmount = subtotal * (discountPercentage / 100);
            const subtotalAfterDiscount = subtotal - discountAmount;
            const taxAmount = applyTax ? (subtotalAfterDiscount * (taxPercentage / 100)) : 0;
            const total = subtotalAfterDiscount + taxAmount;

            this.elements.subtotal.textContent = `${Math.round(subtotal)} FCFA`;
            this.elements.discountAmount.textContent = `${Math.round(discountAmount)} FCFA`;
            this.elements.subtotalAfterDiscount.textContent = `${Math.round(subtotalAfterDiscount)} FCFA`;

            if (applyTax && taxAmount > 0) {
                this.elements.taxRow.style.display = 'flex';
                this.elements.taxRate.textContent = taxPercentage.toFixed(2);
                this.elements.taxAmount.textContent = `${Math.round(taxAmount)} FCFA`;
                this.elements.totalLabel.textContent = 'Total TTC:';
            } else {
                this.elements.taxRow.style.display = 'none';
                this.elements.totalLabel.textContent = 'Total:';
            }

            this.elements.total.textContent = `${Math.round(total)} FCFA`;
            this.elements.submitBtn.disabled = Object.keys(this.state.selectedProducts).length === 0;
        },

        _updateDesignation() {
            const productNames = Object.values(this.state.selectedProducts).map(p => p.name);
            if (productNames.length === 0) {
                this.elements.notesField.value = '';
            } else if (productNames.length <= 3) {
                this.elements.notesField.value = productNames.join(', ');
            } else {
                this.elements.notesField.value = `${productNames.slice(0, 3).join(', ')} et ${productNames.length - 3} autre(s)`;
            }
        },

        _clearSearch() {
            this.elements.productSearch.value = '';
            this._clearSearchResults();
            setTimeout(() => this.elements.productSearch.focus(), 100);
        },

        _clearSearchResults() {
            this.elements.productResults.innerHTML = '';
            this.elements.productResults.style.display = 'none';
            this.state.selectedIndex = -1;
        },

        _initializeTaxSection() {
            if (this.elements.taxCheckbox.checked) {
                this.elements.taxSection.style.display = 'block';
                this.elements.taxInput.disabled = false;
            }
        },

        _exposeDebugUtils() {
            if (window.location.hostname === 'localhost' || window.location.hostname === '127.0.0.1') {
                window.salesDebug = {
                    config: this.config,
                    state: this.state,
                    elements: this.elements,
                    app: this
                };
                console.log('🛠️ Debug: window.salesDebug disponible');
            }
        }
    };

    // Initialisation au chargement du DOM
    document.addEventListener('DOMContentLoaded', () => {
        // Initialiser le contrôleur de prix
        PriceStepController.init();
        
        // Initialiser l'application principale
        SaleCreator.init({
            searchUrl: document.getElementById('product_search').dataset.searchUrl,
            testApiUrl: '/sales/test-api', // Ajustez selon votre route
            csrfToken: document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || 
                      document.querySelector('input[name="_token"]')?.value,
            minSearchLength: 1,
            searchDelay: 300,
            maxResults: 15
        });
    });

})();
</script>

@endsection