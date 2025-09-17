@extends('layouts.app')

@section('title', 'Nouvelle commande')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-shopping-cart"></i> Nouvelle Commande
            </h1>
            <small class="text-muted">Système de gestion des commandes</small>
        </div>
        <div>
            <a href="{{ route('orders.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour aux commandes
            </a>
        </div>
    </div>

    <!-- Main Form -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-file-plus"></i> Informations de la commande
            </h6>
        </div>
        <div class="card-body">
            <form action="{{ route('orders.store') }}" method="POST" id="orderForm"
                  data-search-url="{{ route('sales.searchProducts') }}">
                @csrf
                
                <!-- Customer and Delivery Information -->
                <div class="row">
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

                    <div class="col-md-6 mb-3">
                        <label for="delivery_date" class="form-label">Date de livraison souhaitée</label>
                        <input type="date" class="form-control @error('delivery_date') is-invalid @enderror" 
                               name="delivery_date" id="delivery_date" 
                               value="{{ old('delivery_date') }}" min="{{ date('Y-m-d') }}">
                        @error('delivery_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="billing_address" class="form-label">Adresse de facturation</label>
                        <textarea class="form-control @error('billing_address') is-invalid @enderror" 
                                  name="billing_address" id="billing_address" rows="3" 
                                  placeholder="Adresse de facturation">{{ old('billing_address') }}</textarea>
                        @error('billing_address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="delivery_address" class="form-label">Adresse de livraison</label>
                        <textarea class="form-control @error('delivery_address') is-invalid @enderror" 
                                  name="delivery_address" id="delivery_address" rows="3" 
                                  placeholder="Adresse complète de livraison">{{ old('delivery_address') }}</textarea>
                        @error('delivery_address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="notes" class="form-label">Notes internes</label>
                        <textarea class="form-control @error('notes') is-invalid @enderror" 
                                  name="notes" id="notes" rows="3" 
                                  placeholder="Notes internes (non visibles par le client)">{{ old('notes') }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="customer_notes" class="form-label">Instructions client</label>
                        <textarea class="form-control @error('customer_notes') is-invalid @enderror" 
                                  name="customer_notes" id="customer_notes" rows="3" 
                                  placeholder="Instructions spéciales du client">{{ old('customer_notes') }}</textarea>
                        @error('customer_notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="urgent" id="urgent" value="1" 
                                   {{ old('urgent') ? 'checked' : '' }}>
                            <label class="form-check-label" for="urgent">
                                <i class="fas fa-exclamation-triangle text-warning"></i> Commande urgente
                            </label>
                        </div>
                    </div>
                    
                    <!-- Option TVA facultative -->
                    <div class="col-md-6 mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="include_tax" id="include_tax" value="1" 
                                   {{ old('include_tax', true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="include_tax">
                                <i class="fas fa-percent text-info"></i> Inclure la TVA ({{ $shippingConfig['tax_rate'] ?? 19.25 }}%)
                            </label>
                            <small class="form-text text-muted d-block">
                                Décochez pour une commande hors taxe
                            </small>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Product Search Section - Version améliorée avec recherche automatique -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-search"></i> Recherche de produits
            </h6>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-8">
                    <!-- Zone de recherche automatique -->
                    <div id="product-search-container" style="position: relative;">
                        <label for="product-search-oms" class="form-label">
                            <i class="fas fa-search"></i> Recherche automatique
                        </label>
                        <div class="input-group">
                            <input type="text" class="form-control form-control-lg" id="product-search-oms" 
                                   placeholder="Tapez pour rechercher un produit (nom, référence, code-barres)..." 
                                   autocomplete="off">
                            <button class="btn btn-outline-secondary" type="button" onclick="window.omsManager?.showAdvancedSearch()">
                                <i class="fas fa-cog"></i> Avancée
                            </button>
                        </div>
                        
                        <!-- Conteneur pour les résultats de recherche automatique -->
                        <div id="product-search-results-oms" class="product-search-results"></div>
                    </div>
                </div>
                <div class="col-md-4 text-end">
                    <label class="form-label d-block">&nbsp;</label> <!-- Espaceur pour aligner avec le label -->
                    <button type="button" class="btn btn-info btn-sm me-2" onclick="window.omsManager?.previewOrder()">
                        <i class="fas fa-eye"></i> Aperçu
                    </button>
                    <button type="button" class="btn btn-warning btn-sm" onclick="window.omsManager?.resetOrder()">
                        <i class="fas fa-refresh"></i> Réinitialiser
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Order Items Section -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-list"></i> Articles de la commande
            </h6>
        </div>
        <div class="card-body">
            <!-- Stock Alerts -->
            <div id="stock-alerts"></div>
            
            <!-- Order Items Container -->
            <div id="order-items-container">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> Utilisez la recherche ci-dessus pour ajouter des produits à votre commande.
                    <br><small class="text-muted">La recherche commence automatiquement dès que vous tapez au moins 2 caractères.</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Order Summary -->
    <div class="card shadow mb-4" id="order-summary-oms">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-calculator"></i> Résumé de la commande
            </h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 offset-md-6">
                    <table class="table table-sm">
                        <tbody>
                            <tr>
                                <td>Sous-total :</td>
                                <td class="text-end"><strong id="subtotal-oms">0,00 FCFA</strong></td>
                            </tr>
                            <tr>
                                <td>Frais de livraison :</td>
                                <td class="text-end" id="shipping-cost-oms">0,00 FCFA</td>
                            </tr>
                            <tr id="tax-row-oms">
                                <td>TVA (<span id="tax-rate-display">{{ $shippingConfig['tax_rate'] ?? 19.25 }}</span>%) :</td>
                                <td class="text-end" id="tax-amount-oms">0,00 FCFA</td>
                            </tr>
                            <tr class="table-primary">
                                <td><strong>Total :</strong></td>
                                <td class="text-end"><strong id="total-amount-oms">0,00 FCFA</strong></td>
                            </tr>
                        </tbody>
                    </table>
                    <small class="text-muted">
                        Livraison gratuite à partir de {{ number_format($shippingConfig['free_shipping_threshold'] ?? 50000, 0, ',', ' ') }} FCFA
                    </small>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="d-flex justify-content-between">
                        <div>
                            <a href="{{ route('orders.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Annuler
                            </a>
                        </div>
                        <div>
                            <button type="button" class="btn btn-info me-2" onclick="window.omsManager?.saveOrderDraft()">
                                <i class="fas fa-save"></i> Sauvegarder brouillon
                            </button>
                            <button type="button" class="btn btn-success" onclick="window.omsManager?.submitOrder()">
                                <i class="fas fa-paper-plane"></i> Créer la commande
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
/* Styles pour la recherche automatique */
.product-search-results {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: white;
    border: 1px solid #ddd;
    border-top: none;
    border-radius: 0 0 4px 4px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    z-index: 1000;
    max-height: 400px;
    overflow-y: auto;
    display: none;
}

.product-search-results.show {
    display: block;
}

.product-result-item {
    padding: 12px 15px;
    border-bottom: 1px solid #eee;
    cursor: pointer;
    transition: background-color 0.2s;
}

.product-result-item:hover {
    background-color: #f8f9fa;
}

.product-result-item:last-child {
    border-bottom: none;
}

.product-result-item .product-name {
    font-weight: 500;
    color: #2c3e50;
}

.product-result-item .product-reference {
    color: #6c757d;
    font-size: 0.9em;
}

.product-result-item .product-price {
    color: #28a745;
    font-weight: 600;
}

.product-result-item .product-stock {
    font-size: 0.85em;
}

.product-result-item .stock-available {
    color: #28a745;
}

.product-result-item .stock-low {
    color: #ffc107;
}

.product-result-item .stock-out {
    color: #dc3545;
}

.search-loading {
    padding: 15px;
    text-align: center;
    color: #6c757d;
}

.search-loading i {
    animation: spin 1s linear infinite;
}

@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

.search-no-results {
    padding: 15px;
    text-align: center;
    color: #6c757d;
    font-style: italic;
}

/* Style pour la ligne de TVA conditionnelle */
#tax-row-oms.hidden {
    display: none;
}

/* Amélioration visuelle du champ de recherche */
#product-search-oms:focus {
    border-color: #86b7fe;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
}

#product-search-container {
    margin-bottom: 0;
}

/* Animation pour l'apparition des résultats */
.product-search-results {
    animation: slideDown 0.2s ease-out;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
@endpush

@section('scripts')
<!-- Load products data for JavaScript -->
<script>
window.productsDataOMS = @json($products ?? []);
window.customersData = @json($customers ?? []);
window.shippingConfig = @json($shippingConfig ?? []);

// Configuration pour la recherche automatique
window.orderConfig = {
    searchUrl: '{{ route("sales.searchProducts") }}',
    taxRate: {{ ($shippingConfig['tax_rate'] ?? 19.25) / 100 }},
    currency: 'FCFA',
    locale: 'fr-FR',
    enableAutoSearch: true,
    minSearchLength: 2,
    searchDelay: 300, // ms
    maxSearchResults: 15
};

console.log('Configuration commandes chargée:', {
    products: window.productsDataOMS?.length || 0,
    customers: window.customersData?.length || 0,
    config: window.orderConfig
});
</script>

<!-- Load Order Management Scripts avec recherche automatique -->
@if(file_exists(public_path('js/oms/BaseManager.js')) && file_exists(public_path('js/oms/OMSManager.js')))
    <script src="{{ asset('js/oms/BaseManager.js') }}"></script>
    <script src="{{ asset('js/oms/OMSManagerEnhanced.js') }}"></script>
@elseif(file_exists(public_path('js/orders/enhanced-order-manager.js')))
    <script src="{{ asset('js/orders/enhanced-order-manager.js') }}"></script>
@else
    @include('orders.partials.enhanced-order-script')
@endif

<!-- SweetAlert2 for better UX -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Script d'initialisation amélioré -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('Initialisation du système de commandes amélioré...');
    
    // Initialiser le gestionnaire de commandes amélioré
    if (typeof OMSManagerEnhanced !== 'undefined') {
        window.omsManager = new OMSManagerEnhanced();
        console.log('OMSManagerEnhanced initialisé avec succès');
    } else if (typeof OMSManager !== 'undefined') {
        window.omsManager = new OMSManager();
        console.log('OMSManager standard initialisé');
    } else {
        console.error('Aucun gestionnaire de commandes disponible');
        return;
    }

    // Configuration de la recherche automatique
    const searchInput = document.getElementById('product-search-oms');
    const searchResults = document.getElementById('product-search-results-oms');
    const taxCheckbox = document.getElementById('include_tax');
    const taxRow = document.getElementById('tax-row-oms');
    
    let searchTimeout;
    let currentSearchQuery = '';

    // Gestionnaire de recherche automatique
    if (searchInput && window.omsManager) {
        searchInput.addEventListener('input', function(e) {
            const query = e.target.value.trim();
            currentSearchQuery = query;

            clearTimeout(searchTimeout);

            if (query.length < window.orderConfig.minSearchLength) {
                hideSearchResults();
                return;
            }

            // Afficher le loading
            showSearchLoading();

            searchTimeout = setTimeout(() => {
                performAutoSearch(query);
            }, window.orderConfig.searchDelay);
        });

        // Masquer les résultats quand on clique ailleurs
        document.addEventListener('click', function(e) {
            if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
                hideSearchResults();
            }
        });

        // Remontrer les résultats quand on refocus le champ
        searchInput.addEventListener('focus', function() {
            if (currentSearchQuery.length >= window.orderConfig.minSearchLength && searchResults.children.length > 0) {
                searchResults.classList.add('show');
            }
        });
    }

    // Gestionnaire de la TVA facultative
    if (taxCheckbox && window.omsManager) {
        taxCheckbox.addEventListener('change', function() {
            const includeTax = this.checked;
            
            // Mettre à jour l'affichage de la ligne TVA
            if (taxRow) {
                if (includeTax) {
                    taxRow.classList.remove('hidden');
                } else {
                    taxRow.classList.add('hidden');
                }
            }
            
            // Recalculer les totaux
            if (window.omsManager.recalculateOrderTotals) {
                window.omsManager.recalculateOrderTotals();
            }
        });

        // Initialiser l'état au chargement
        const includeTax = taxCheckbox.checked;
        if (taxRow && !includeTax) {
            taxRow.classList.add('hidden');
        }
    }

    // Fonctions de recherche automatique
    async function performAutoSearch(query) {
        if (!window.orderConfig.searchUrl) {
            console.error('URL de recherche non configurée');
            return;
        }

        try {
            const response = await fetch(`${window.orderConfig.searchUrl}?q=${encodeURIComponent(query)}&limit=${window.orderConfig.maxSearchResults}`, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (!response.ok) {
                throw new Error(`Erreur HTTP: ${response.status}`);
            }

            const data = await response.json();
            
            // Vérifier si la requête est toujours actuelle
            if (currentSearchQuery === query) {
                displaySearchResults(data.products || data || []);
            }
        } catch (error) {
            console.error('Erreur lors de la recherche:', error);
            showSearchError();
        }
    }

    function showSearchLoading() {
        searchResults.innerHTML = '<div class="search-loading"><i class="fas fa-spinner fa-spin"></i> Recherche en cours...</div>';
        searchResults.classList.add('show');
    }

    function showSearchError() {
        searchResults.innerHTML = '<div class="search-no-results"><i class="fas fa-exclamation-triangle text-warning"></i> Erreur lors de la recherche</div>';
        searchResults.classList.add('show');
    }

    function displaySearchResults(products) {
        if (!products || products.length === 0) {
            searchResults.innerHTML = '<div class="search-no-results"><i class="fas fa-info-circle"></i> Aucun produit trouvé</div>';
            searchResults.classList.add('show');
            return;
        }

        const resultsHtml = products.map(product => {
            const stockClass = product.stock_quantity > 10 ? 'stock-available' : 
                              product.stock_quantity > 0 ? 'stock-low' : 'stock-out';
            const stockText = product.stock_quantity > 0 ? 
                             `${product.stock_quantity} en stock` : 'Rupture de stock';

            return `
                <div class="product-result-item" data-product-id="${product.id}" onclick="addProductFromSearch(${product.id})">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <div class="product-name">${product.name}</div>
                            <div class="product-reference">Réf: ${product.reference || 'N/A'}</div>
                        </div>
                        <div class="text-end">
                            <div class="product-price">${parseFloat(product.price || 0).toLocaleString('fr-FR', {minimumFractionDigits: 2})} FCFA</div>
                            <div class="product-stock ${stockClass}">${stockText}</div>
                        </div>
                    </div>
                </div>
            `;
        }).join('');

        searchResults.innerHTML = resultsHtml;
        searchResults.classList.add('show');
    }

    function hideSearchResults() {
        searchResults.classList.remove('show');
    }

    // Fonction globale pour ajouter un produit depuis la recherche
    window.addProductFromSearch = function(productId) {
        if (!window.omsManager) {
            console.error('Gestionnaire de commandes non disponible');
            return;
        }

        // Trouver le produit dans les données
        const product = window.productsDataOMS.find(p => p.id == productId);
        if (!product) {
            console.error('Produit non trouvé:', productId);
            return;
        }

        // Ajouter le produit à la commande
        if (window.omsManager.addProductToOrder) {
            window.omsManager.addProductToOrder(product);
        }

        // Masquer les résultats et vider le champ de recherche
        hideSearchResults();
        searchInput.value = '';
        currentSearchQuery = '';
    };

    console.log('Système de commandes amélioré initialisé avec succès');
});
</script>
@endsection

