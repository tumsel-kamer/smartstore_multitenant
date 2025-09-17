/**
 * OMSManagerEnhanced - Version améliorée avec recherche automatique et TVA facultative
 * Étend le OMSManager existant
 */
class OMSManagerEnhanced extends OMSManager {
    constructor() {
        super();
        this.searchTimeout = null;
        this.currentSearchQuery = '';
        this.includeTax = true; // Par défaut, inclure la TVA
        this.isSearching = false;
    }

    /**
     * Initialise le gestionnaire amélioré
     */
    init(config = {}) {
        super.init(config);
        this.setupAutoSearch();
        this.setupTaxToggle();
        this.debug('OMSManagerEnhanced initialized with auto-search and optional tax');
    }

    /**
     * Configure la recherche automatique
     */
    setupAutoSearch() {
        const searchInput = document.getElementById('product-search-oms');
        const searchResults = document.getElementById('product-search-results-oms');
        
        if (!searchInput || !searchResults) {
            this.debug('Auto-search elements not found');
            return;
        }

        // Gestionnaire d'entrée avec débounce
        searchInput.addEventListener('input', (e) => {
            const query = e.target.value.trim();
            this.currentSearchQuery = query;

            clearTimeout(this.searchTimeout);

            if (query.length < (this.getConfig('minSearchLength', 2))) {
                this.hideSearchResults();
                return;
            }

            this.showSearchLoading();

            this.searchTimeout = setTimeout(() => {
                this.performAutoSearch(query);
            }, this.getConfig('searchDelay', 300));
        });

        // Masquer les résultats lors du clic à l'extérieur
        document.addEventListener('click', (e) => {
            if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
                this.hideSearchResults();
            }
        });

        // Remontrer les résultats au focus
        searchInput.addEventListener('focus', () => {
            if (this.currentSearchQuery.length >= 2 && searchResults.children.length > 0) {
                searchResults.classList.add('show');
            }
        });

        // Navigation au clavier
        searchInput.addEventListener('keydown', (e) => {
            this.handleSearchKeyNavigation(e);
        });
    }

    /**
     * Configure le toggle de TVA
     */
    setupTaxToggle() {
        const taxCheckbox = document.getElementById('include_tax');
        const taxRow = document.getElementById('tax-row-oms');

        if (!taxCheckbox) return;

        // État initial
        this.includeTax = taxCheckbox.checked;
        this.updateTaxDisplay();

        taxCheckbox.addEventListener('change', (e) => {
            this.includeTax = e.target.checked;
            this.updateTaxDisplay();
            this.recalculateOrderTotals();
            
            const message = this.includeTax ? 
                'TVA incluse dans les calculs' : 
                'TVA exclue des calculs';
            this.showNotification(message, 'info', 1500);
        });
    }

    /**
     * Met à jour l'affichage de la ligne TVA
     */
    updateTaxDisplay() {
        const taxRow = document.getElementById('tax-row-oms');
        const taxRateDisplay = document.getElementById('tax-rate-display');
        
        if (taxRow) {
            if (this.includeTax) {
                taxRow.classList.remove('hidden');
            } else {
                taxRow.classList.add('hidden');
            }
        }
    }

    /**
     * Recherche automatique via API
     */
    async performAutoSearch(query) {
        if (this.isSearching) return;
        
        this.isSearching = true;
        const searchUrl = this.getConfig('searchUrl') || window.orderConfig?.searchUrl;
        
        if (!searchUrl) {
            this.showSearchError('URL de recherche non configurée');
            this.isSearching = false;
            return;
        }

        try {
            // Utiliser la route existante du POS : sales/search/products
            const url = `${searchUrl}?q=${encodeURIComponent(query)}&limit=${this.getConfig('maxSearchResults', 15)}`;
            
            const response = await this.makeRequest(url);
            
            // Vérifier si la requête est toujours actuelle
            if (this.currentSearchQuery === query) {
                // La route sales.searchProducts retourne directement un array de produits
                const products = Array.isArray(response) ? response : [];
                this.displayAutoSearchResults(products);
            }
        } catch (error) {
            this.debug('Auto search failed:', error);
            if (this.currentSearchQuery === query) {
                this.showSearchError('Erreur lors de la recherche');
            }
        } finally {
            this.isSearching = false;
        }
    }

    /**
     * Affiche les résultats de recherche automatique
     */
    displayAutoSearchResults(products) {
        const container = document.getElementById('product-search-results-oms');
        if (!container) return;

        if (!products || products.length === 0) {
            container.innerHTML = '<div class="search-no-results"><i class="fas fa-info-circle"></i> Aucun produit trouvé</div>';
            container.classList.add('show');
            return;
        }

        const resultsHtml = products.map(product => {
            const stockClass = (product.quantity || product.stock_quantity || 0) > 10 ? 'stock-available' : 
                              (product.quantity || product.stock_quantity || 0) > 0 ? 'stock-low' : 'stock-out';
            const stockText = (product.quantity || product.stock_quantity || 0) > 0 ? 
                             `${product.quantity || product.stock_quantity} en stock` : 'Rupture de stock';

            return `
                <div class="product-result-item" data-product-id="${product.id}" onclick="window.addProductFromSearch(${product.id})">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <div class="product-name">${this.escapeHtml(product.name)}</div>
                            <div class="product-reference">Réf: ${this.escapeHtml(product.reference || product.sku || product.code || 'N/A')}</div>
                        </div>
                        <div class="text-end">
                            <div class="product-price">${this.formatCurrency(parseFloat(product.price || 0))}</div>
                            <div class="product-stock ${stockClass}">${stockText}</div>
                        </div>
                    </div>
                </div>
            `;
        }).join('');

        container.innerHTML = resultsHtml;
        container.classList.add('show');
    }

    /**
     * Affiche le loading de recherche
     */
    showSearchLoading() {
        const container = document.getElementById('product-search-results-oms');
        if (container) {
            container.innerHTML = '<div class="search-loading"><i class="fas fa-spinner fa-spin"></i> Recherche en cours...</div>';
            container.classList.add('show');
        }
    }

    /**
     * Affiche une erreur de recherche
     */
    showSearchError(message = 'Erreur lors de la recherche') {
        const container = document.getElementById('product-search-results-oms');
        if (container) {
            container.innerHTML = `<div class="search-no-results"><i class="fas fa-exclamation-triangle text-warning"></i> ${message}</div>`;
            container.classList.add('show');
        }
    }

    /**
     * Masque les résultats de recherche
     */
    hideSearchResults() {
        const container = document.getElementById('product-search-results-oms');
        if (container) {
            container.classList.remove('show');
        }
    }

    /**
     * Gestion de la navigation clavier dans les résultats
     */
    handleSearchKeyNavigation(e) {
        const container = document.getElementById('product-search-results-oms');
        if (!container || !container.classList.contains('show')) return;

        const items = container.querySelectorAll('.product-result-item');
        if (items.length === 0) return;

        let currentIndex = -1;
        items.forEach((item, index) => {
            if (item.classList.contains('active')) {
                currentIndex = index;
            }
        });

        switch (e.key) {
            case 'ArrowDown':
                e.preventDefault();
                currentIndex = currentIndex < items.length - 1 ? currentIndex + 1 : 0;
                this.highlightSearchResult(items, currentIndex);
                break;
            case 'ArrowUp':
                e.preventDefault();
                currentIndex = currentIndex > 0 ? currentIndex - 1 : items.length - 1;
                this.highlightSearchResult(items, currentIndex);
                break;
            case 'Enter':
                e.preventDefault();
                if (currentIndex >= 0) {
                    const productId = items[currentIndex].dataset.productId;
                    window.addProductFromSearch(parseInt(productId));
                }
                break;
            case 'Escape':
                e.preventDefault();
                this.hideSearchResults();
                break;
        }
    }

    /**
     * Surligne un résultat de recherche
     */
    highlightSearchResult(items, index) {
        items.forEach(item => item.classList.remove('active'));
        if (items[index]) {
            items[index].classList.add('active');
        }
    }

    /**
     * Ajoute un produit depuis la recherche automatique
     */
    addProductFromSearch(productId) {
        const product = this.findProductById(productId);
        if (!product) {
            // Si le produit n'est pas dans les données locales, le rechercher
            this.addProductByIdFromAPI(productId);
            return;
        }

        this.addProductToOrder(productId);
        this.clearAutoSearch();
    }

    /**
     * Trouve un produit par ID dans les données locales
     */
    findProductById(productId) {
        return this.products.find(p => p.id == productId) ||
               (window.productsDataOMS && window.productsDataOMS.find(p => p.id == productId));
    }

    /**
     * Ajoute un produit par ID via l'API si non trouvé localement
     */
    async addProductByIdFromAPI(productId) {
        try {
            const apiUrl = this.getConfig('searchUrl') || window.orderConfig?.searchUrl;
            if (!apiUrl) {
                this.showNotification('Configuration API manquante', 'error');
                return;
            }

            // Utiliser la route sales/search/products avec le paramètre q pour rechercher par ID
            const response = await this.makeRequest(`${apiUrl}?q=id:${productId}`);
            
            // La route retourne directement un array
            const products = Array.isArray(response) ? response : [];
            const product = products.find(p => p.id == productId) || products[0];

            if (product && product.id) {
                // Normaliser les données du produit
                const normalizedProduct = this.normalizeProductData(product);
                
                // L'ajouter aux données locales pour éviter les futurs appels API
                if (!this.products.find(p => p.id == productId)) {
                    this.products.push(normalizedProduct);
                }

                this.addProductToOrder(productId);
                this.clearAutoSearch();
            } else {
                this.showNotification('Produit non trouvé', 'error');
            }
        } catch (error) {
            this.debug('Failed to fetch product by ID:', error);
            this.showNotification('Erreur lors du chargement du produit', 'error');
        }
    }

    /**
     * Normalise les données de produit reçues de l'API
     */
    normalizeProductData(product) {
        return {
            id: product.id,
            name: product.name || '',
            reference: product.reference || product.sku || product.code || '',
            price: parseFloat(product.price || 0),
            current_stock: parseInt(product.quantity || product.stock_quantity || 0),
            available_stock: parseInt(product.quantity || product.stock_quantity || 0),
            backorder_allowed: Boolean(product.backorder_allowed || false),
            lead_time_days: parseInt(product.lead_time_days || 3),
        };
    }

    /**
     * Vide le champ de recherche automatique
     */
    clearAutoSearch() {
        const searchInput = document.getElementById('product-search-oms');
        if (searchInput) {
            searchInput.value = '';
        }
        this.currentSearchQuery = '';
        this.hideSearchResults();
    }

    /**
     * Recalcule les totaux avec gestion de la TVA facultative
     */
    recalculateOrderTotals() {
        if (!this.orderItems || this.orderItems.length === 0) {
            this.updateOrderSummary();
            return;
        }

        const subtotal = this.orderItems.reduce((sum, item) => sum + (item.quantity * item.price), 0);
        const shippingCost = this.calculateShippingCost(subtotal);
        const taxAmount = this.includeTax ? this.calculateTaxAmount(subtotal) : 0;
        const total = subtotal + shippingCost + taxAmount;

        // Mise à jour des éléments du DOM
        this.updateElement('subtotal-oms', this.formatCurrency(subtotal));
        this.updateElement('shipping-cost-oms', this.formatCurrency(shippingCost));
        this.updateElement('tax-amount-oms', this.formatCurrency(taxAmount));
        this.updateElement('total-amount-oms', this.formatCurrency(total));

        // Mettre à jour l'affichage du taux de TVA
        const taxRateDisplay = document.getElementById('tax-rate-display');
        if (taxRateDisplay) {
            const rate = this.shippingConfig?.tax_rate || window.orderConfig?.taxRate * 100 || 19.25;
            taxRateDisplay.textContent = rate;
        }
    }

    /**
     * Override de la méthode updateOrderSummary pour utiliser recalculateOrderTotals
     */
    updateOrderSummary() {
        this.recalculateOrderTotals();
    }

    /**
     * Prepare les données pour la soumission avec TVA facultative
     */
    prepareSaleData() {
        const form = document.getElementById('orderForm');
        if (!form) return;

        // Ajouter le statut de la TVA au formulaire
        let taxField = form.querySelector('input[name="include_tax"]');
        if (!taxField) {
            taxField = document.createElement('input');
            taxField.type = 'hidden';
            taxField.name = 'include_tax';
            form.appendChild(taxField);
        }
        taxField.value = this.includeTax ? '1' : '0';

        // Ajouter les données des articles
        const existingItemInputs = form.querySelectorAll('input[name^="order_items"]');
        existingItemInputs.forEach(input => input.remove());

        this.orderItems.forEach((item, index) => {
            const fields = {
                [`order_items[${index}][product_id]`]: item.product_id,
                [`order_items[${index}][quantity]`]: item.quantity,
                [`order_items[${index}][price]`]: item.price
            };

            Object.entries(fields).forEach(([name, value]) => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = name;
                input.value = value;
                form.appendChild(input);
            });
        });
    }

    /**
     * Override de submitOrder pour inclure prepareSaleData
     */
    async submitOrder() {
        this.prepareSaleData();
        return super.submitOrder();
    }

    /**
     * Sauvegarde un brouillon avec les paramètres de TVA
     */
    saveOrderDraft(showNotification = true) {
        if (this.orderItems.length === 0) {
            if (showNotification) {
                this.showNotification('Aucun article à sauvegarder en brouillon.', 'warning');
            }
            return;
        }

        try {
            const draftData = {
                id: Date.now(),
                customer_id: document.getElementById('customer_id')?.value,
                delivery_address: document.getElementById('delivery_address')?.value,
                billing_address: document.getElementById('billing_address')?.value,
                delivery_date: document.getElementById('delivery_date')?.value,
                notes: document.getElementById('notes')?.value,
                customer_notes: document.getElementById('customer_notes')?.value,
                urgent: document.getElementById('urgent')?.checked,
                include_tax: this.includeTax, // Sauvegarder le paramètre de TVA
                order_items: this.orderItems,
                timestamp: new Date().toISOString()
            };

            let drafts = this.loadFromStorage('oms_order_drafts') || [];
            drafts.push(draftData);

            if (drafts.length > 10) drafts.shift();

            this.saveToStorage('oms_order_drafts', drafts);
            if (showNotification) this.showNotification('Brouillon sauvegardé avec succès', 'success');
        } catch (error) {
            if (showNotification) this.showNotification('Erreur lors de la sauvegarde du brouillon.', 'error');
            this.debug('Draft save error:', error);
        }
    }

    /**
     * Charge un brouillon avec restauration des paramètres de TVA
     */
    loadDraftById(draftId) {
        try {
            const drafts = this.loadFromStorage('oms_order_drafts') || [];
            const draftToLoad = drafts.find(d => d.id === draftId);

            if (!draftToLoad) {
                this.showNotification('Brouillon introuvable.', 'error');
                return;
            }

            if (this.orderItems.length > 0 && !confirm('Restaurer ce brouillon remplacera la commande actuelle. Continuer ?')) {
                return;
            }

            // Restaurer les champs du formulaire
            this.setInputValue('customer_id', draftToLoad.customer_id);
            this.setInputValue('delivery_address', draftToLoad.delivery_address);
            this.setInputValue('billing_address', draftToLoad.billing_address);
            this.setInputValue('delivery_date', draftToLoad.delivery_date);
            this.setInputValue('notes', draftToLoad.notes);
            this.setInputValue('customer_notes', draftToLoad.customer_notes);
            this.setInputValue('urgent', draftToLoad.urgent, 'checked');

            // Restaurer les paramètres de TVA
            if (draftToLoad.include_tax !== undefined) {
                this.includeTax = draftToLoad.include_tax;
                this.setInputValue('include_tax', this.includeTax, 'checked');
                this.updateTaxDisplay();
            }

            // Restaurer les articles de commande
            this.orderItems = draftToLoad.order_items || [];
            this.renderOrderItems();
            this.recalculateOrderTotals();
            this.checkStockAlerts();

            this.showNotification('Brouillon restauré avec succès.', 'success');
        } catch (error) {
            this.showNotification('Erreur lors de la restauration du brouillon.', 'error');
            this.debug('Draft load error:', error);
        }
    }
}

// Fonction d'initialisation globale
function initializeOMSManagerEnhanced() {
    if (!document.getElementById('orderForm')) return;

    if (typeof OMSManagerEnhanced === 'undefined') {
        console.error('OMSManagerEnhanced class not defined. Check script loading order.');
        return;
    }

    if (!window.omsManager) {
        try {
            window.omsManager = new OMSManagerEnhanced();
            window.omsManager.debugMode = true;
            
            const config = window.orderConfig || {};
            window.omsManager.init(config);
            
            console.log('OMSManagerEnhanced initialized successfully');
        } catch (error) {
            console.error('Failed to initialize OMSManagerEnhanced:', error);
        }
    }
}

// Fonction globale pour ajouter un produit depuis la recherche
window.addProductFromSearch = function(productId) {
    if (window.omsManager && window.omsManager.addProductFromSearch) {
        window.omsManager.addProductFromSearch(productId);
    } else {
        console.error('OMSManager not available or method not found');
    }
};

// Initialisation automatique
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeOMSManagerEnhanced);
} else {
    initializeOMSManagerEnhanced();
}