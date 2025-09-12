/**
 * OMSManager - Version étendue avec recherche avancée et gestion complète
 */
class OMSManager extends BaseManager {
    constructor() {
        super();
        this.products = [];
        this.orderItems = [];
        this.selectedCustomer = null;
        this.shippingConfig = {};
        this.searchTimeout = null;
        this.advancedSearchModal = null;
    }

    /**
     * Initialise le gestionnaire OMS
     */
    init(config = {}) {
        super.init(config);
        
        // Chargement des données depuis les variables globales
        this.products = window.productsDataOMS || [];
        this.shippingConfig = window.shippingConfig || {};
        
        this.setupOrderForm();
        this.setupProductSearch();
        this.setupCustomerSelection();
        this.setupAdvancedSearch();
        this.loadDraftOrder();
        
        this.debug('OMS Manager initialized with products:', this.products.length);
    }

    /**
     * Configure le formulaire de commande
     */
    setupOrderForm() {
        const form = document.getElementById('orderForm');
        if (!form) return;

        form.addEventListener('submit', (e) => {
            e.preventDefault();
            this.submitOrder();
        });

        // Mise à jour automatique du résumé
        this.updateOrderSummary();
    }

    /**
     * Configure la recherche de produits
     */
    setupProductSearch() {
        const searchInput = document.getElementById('product-search-oms');
        if (!searchInput) return;

        searchInput.addEventListener('input', (e) => {
            clearTimeout(this.searchTimeout);
            this.searchTimeout = setTimeout(() => {
                this.searchProducts(e.target.value);
            }, 300);
        });

        searchInput.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                this.searchProducts(e.target.value);
            }
        });
    }

    /**
     * Configure la sélection de client
     */
    setupCustomerSelection() {
        const customerSelect = document.getElementById('customer_id');
        if (!customerSelect) return;

        customerSelect.addEventListener('change', (e) => {
            this.handleCustomerChange(e.target.value);
        });
    }

    /**
     * Configure la recherche avancée
     */
    setupAdvancedSearch() {
        const modalElement = document.getElementById('advancedSearchModal');
        if (modalElement && typeof bootstrap !== 'undefined') {
            this.advancedSearchModal = new bootstrap.Modal(modalElement);
        }
    }

    /**
     * Recherche de produits
     */
    async searchProducts(query) {
        if (!query || query.length < 2) {
            this.clearSearchResults();
            return;
        }

        const resultsContainer = document.getElementById('product-search-results-oms');
        if (!resultsContainer) return;

        try {
            resultsContainer.innerHTML = '<div class="text-center p-3"><i class="fas fa-spinner fa-spin"></i> Recherche...</div>';

            const filteredProducts = this.products.filter(product => 
                product.name.toLowerCase().includes(query.toLowerCase()) ||
                (product.reference && product.reference.toLowerCase().includes(query.toLowerCase()))
            );

            this.displaySearchResults(filteredProducts, resultsContainer);

        } catch (error) {
            this.debug('Search failed', error);
            resultsContainer.innerHTML = '<div class="alert alert-danger">Erreur lors de la recherche</div>';
        }
    }

    /**
     * Affiche les résultats de recherche
     */
    displaySearchResults(products, container) {
        if (products.length === 0) {
            container.innerHTML = '<div class="alert alert-info">Aucun produit trouvé</div>';
            return;
        }

        const htmlParts = ['<div class="list-group">'];
        products.forEach(product => {
            const stockStatus = this.getStockStatus(product);
            const stockBadge = this.getStockBadge(product);
            
            // CORRECTION: La logique de disponibilité
            // Un produit est disponible si :
            // 1. Il a du stock disponible OU
            // 2. Il n'a pas de stock mais le backorder est autorisé
            const isAvailable = product.available_stock > 0 || product.backorder_allowed;
            const isDisabled = !isAvailable;
            
            htmlParts.push(`
                <div class="list-group-item list-group-item-action ${isDisabled ? 'list-group-item-light' : ''}" 
                    data-product-id="${product.id}">
                    <div class="d-flex w-100 justify-content-between align-items-center">
                        <div class="flex-grow-1">
                            <h6 class="mb-1">${product.name}</h6>
                            <p class="mb-1 text-muted small">
                                Réf: ${product.reference || 'N/A'} | 
                                Prix: ${this.formatCurrency(product.price)}
                            </p>
                            <small class="text-muted">${stockStatus}</small>
                            ${product.lead_time_days > 0 ? `<br><small class="text-info">Délai de livraison: ${product.lead_time_days} jours</small>` : ''}
                        </div>
                        <div class="text-end">
                            ${stockBadge}
                            <button type="button" 
                                    class="btn ${isDisabled ? 'btn-secondary' : 'btn-primary'} btn-sm ms-2" 
                                    ${isDisabled ? 'disabled' : ''}
                                    onclick="window.omsManager.addProductToOrder(${product.id})">
                                <i class="fas fa-plus"></i> ${isDisabled ? 'Indisponible' : 'Ajouter'}
                            </button>
                        </div>
                    </div>
                </div>
            `);
        });
        htmlParts.push('</div>');

        container.innerHTML = htmlParts.join('');
    }

    /**
     * Obtient le statut de stock d'un produit
     */
    getStockStatus(product) {
        if (product.available_stock > 0) {
            return `Stock disponible: ${product.available_stock}`;
        } else if (product.backorder_allowed) {
            return `Rupture de stock - Backorder autorisé`;
        } else {
            return 'Rupture de stock - Indisponible';
        }
    }

    /**
     * Obtient le badge de stock pour un produit
     */
    getStockBadge(product) {
        if (product.available_stock > 0) {
            return '<span class="badge bg-success">En stock</span>';
        } else if (product.backorder_allowed) {
            return '<span class="badge bg-warning text-dark">Backorder</span>';
        } else {
            return '<span class="badge bg-danger">Indisponible</span>';
        }
    }

    /**
     * Ajoute un produit à la commande
     */
    addProductToOrder(productId) {
    const product = this.products.find(p => p.id === productId);
    if (!product) {
        this.showNotification('Produit introuvable', 'error');
        return;
    }

    // CORRECTION: Vérifier la disponibilité de manière cohérente
    const isAvailable = product.available_stock > 0 || product.backorder_allowed;
    if (!isAvailable) {
        this.showNotification('Ce produit n\'est pas disponible', 'error');
        return;
    }

    // Vérifier si le produit est déjà dans la commande
    const existingItem = this.orderItems.find(item => item.product_id === productId);
    if (existingItem) {
        existingItem.quantity += 1;
        this.showNotification(`Quantité augmentée pour ${product.name}`, 'info');
    } else {
        this.orderItems.push({
            product_id: productId,
            product: product,
            quantity: 1,
            price: product.price
        });
        this.showNotification(`${product.name} ajouté à la commande`, 'success');
    }

    this.renderOrderItems();
    this.updateOrderSummary();
    this.clearSearchResults();
    this.checkStockAlerts();
}

    /**
     * Affiche les articles de la commande
     */
    renderOrderItems() {
        const container = document.getElementById('order-items-container');
        if (!container) return;

        if (this.orderItems.length === 0) {
            container.innerHTML = `
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> Utilisez la recherche ci-dessus pour ajouter des produits à votre commande.
                    <br><small class="text-muted">Les produits en rupture de stock peuvent être commandés en backorder si autorisé.</small>
                </div>
            `;
            return;
        }

        let html = '<div class="table-responsive"><table class="table table-bordered">';
        html += `
            <thead class="table-light">
                <tr>
                    <th>Produit</th>
                    <th class="text-center">Prix unitaire</th>
                    <th class="text-center">Quantité</th>
                    <th class="text-center">Sous-total</th>
                    <th class="text-center">Stock</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
        `);

        this.orderItems.forEach((item, index) => {
            const subtotal = item.quantity * item.price;
            const stockBadge = this.getStockBadge(item.product);
            const stockWarning = this.getStockWarning(item);

            html += `
                <tr ${stockWarning ? 'class="table-warning"' : ''}>
                    <td>
                        <strong>${item.product.name}</strong><br>
                        <small class="text-muted">Réf: ${item.product.reference || 'N/A'}</small>
                        ${stockWarning ? `<br><small class="text-warning">${stockWarning}</small>` : ''}
                    </td>
                    <td class="text-center">${this.formatCurrency(item.price)}</td>
                    <td class="text-center">
                        <div class="input-group input-group-sm" style="width: 130px; margin: 0 auto;">
                            <button type="button" class="btn btn-outline-secondary" 
                                    onclick="window.omsManager.updateQuantity(${index}, ${item.quantity - 1})"
                                    ${item.quantity <= 1 ? 'disabled' : ''}>-</button>
                            <input type="number" class="form-control text-center" 
                                   value="${item.quantity}" min="1"
                                   onchange="window.omsManager.updateQuantity(${index}, this.value)">
                            <button type="button" class="btn btn-outline-secondary" 
                                    onclick="window.omsManager.updateQuantity(${index}, ${item.quantity + 1})">+</button>
                        </div>
                    </td>
                    <td class="text-center fw-bold">${this.formatCurrency(subtotal)}</td>
                    <td class="text-center">${stockBadge}</td>
                    <td class="text-center">
                        <button type="button" class="btn btn-danger btn-sm" 
                                onclick="window.omsManager.removeOrderItem(${index})"
                                title="Supprimer cet article">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `);
        });

        html += '</tbody></table></div>';
        container.innerHTML = html;
    }

    /**
     * Vérifie et retourne un message d'avertissement de stock
     */
    getStockWarning(item) {
        if (item.quantity > item.product.available_stock) {
            const backorderQty = item.quantity - item.product.available_stock;
            if (item.product.backorder_allowed) {
                return `${backorderQty} en backorder (délai: ${item.product.lead_time_days || 0} jours)`;
            } else {
                return `Stock insuffisant (disponible: ${item.product.available_stock})`;
            }
        }
        return null;
    }

    /**
     * Met à jour la quantité d'un article
     */
    updateQuantity(index, newQuantity) {
        newQuantity = parseInt(newQuantity);
        if (newQuantity < 1) return;

        if (this.orderItems[index]) {
            const item = this.orderItems[index];
            const oldQuantity = item.quantity;
            
            // Vérifier les limites de stock si nécessaire
            if (newQuantity > item.product.available_stock && !item.product.backorder_allowed) {
                this.showNotification(`Quantité limitée au stock disponible (${item.product.available_stock})`, 'warning');
                newQuantity = item.product.available_stock;
            }

            item.quantity = newQuantity;
            this.renderOrderItems();
            this.updateOrderSummary();
            this.checkStockAlerts();

            if (newQuantity !== oldQuantity) {
                this.showNotification(`Quantité mise à jour: ${item.product.name}`, 'info');
            }
        }
    }

    /**
     * Supprime un article de la commande
     */
    removeOrderItem(index) {
        if (this.orderItems[index]) {
            const productName = this.orderItems[index].product.name;
            this.orderItems.splice(index, 1);
            this.renderOrderItems();
            this.updateOrderSummary();
            this.checkStockAlerts();
            this.showNotification(`${productName} retiré de la commande`, 'info');
        }
    }

    /**
     * Vérifie et affiche les alertes de stock
     */
    checkStockAlerts() {
        const alertsContainer = document.getElementById('stock-alerts');
        if (!alertsContainer) return;

        const alerts = [];
        
        this.orderItems.forEach(item => {
            if (item.quantity > item.product.available_stock) {
                if (item.product.backorder_allowed) {
                    const backorderQty = item.quantity - item.product.available_stock;
                    alerts.push({
                        type: 'warning',
                        message: `<strong>${item.product.name}:</strong> ${backorderQty} article(s) en backorder (délai estimé: ${item.product.lead_time_days || 0} jours)`
                    });
                } else {
                    alerts.push({
                        type: 'danger',
                        message: `<strong>${item.product.name}:</strong> Stock insuffisant (${item.product.available_stock} disponible)`
                    });
                }
            }
        });

        if (alerts.length > 0) {
            const htmlParts = ['<div class="alert alert-warning"><h6><i class="fas fa-exclamation-triangle"></i> Alertes de stock</h6><ul class="mb-0">'];
            alerts.forEach(alert => {
                htmlParts.push(`<li class="text-${alert.type}">${alert.message}</li>`);
            });
            htmlParts.push('</ul></div>');
            alertsContainer.innerHTML = htmlParts.join('');
        } else {
            alertsContainer.innerHTML = '';
        }
    }

    /**
     * Met à jour le résumé de la commande
     */
    updateOrderSummary() {
        const subtotal = this.orderItems.reduce((sum, item) => sum + (item.quantity * item.price), 0);
        const shippingCost = this.calculateShippingCost(subtotal);
        const taxAmount = this.calculateTaxAmount(subtotal);
        const total = subtotal + shippingCost + taxAmount;

        // Mise à jour des éléments du DOM
        this.updateElement('subtotal-oms', this.formatCurrency(subtotal));
        this.updateElement('shipping-cost-oms', this.formatCurrency(shippingCost));
        this.updateElement('tax-amount-oms', this.formatCurrency(taxAmount));
        this.updateElement('total-amount-oms', this.formatCurrency(total));
    }

    /**
     * Calcule les frais de livraison
     */
    calculateShippingCost(subtotal) {
        if (!this.shippingConfig || subtotal === 0) return 0;

        const config = this.shippingConfig;
        
        // Livraison gratuite si le seuil est atteint
        if (config.free_shipping_threshold && subtotal >= config.free_shipping_threshold) {
            return 0;
        }

        return config.standard_rate || 0;
    }

    /**
     * Calcule le montant de la TVA
     */
    calculateTaxAmount(subtotal) {
        const taxRate = this.shippingConfig.tax_rate || 0;
        return subtotal * (taxRate / 100);
    }

    /**
     * Met à jour un élément du DOM
     */
    updateElement(id, value) {
        const element = document.getElementById(id);
        if (element) {
            element.textContent = value;
        }
    }

    /**
     * Gestion du changement de client
     */
    handleCustomerChange(customerId) {
        const customerSelect = document.getElementById('customer_id');
        const selectedOption = customerSelect.querySelector(`option[value="${customerId}"]`);
        
        if (selectedOption) {
            this.selectedCustomer = {
                id: customerId,
                name: selectedOption.textContent,
                email: selectedOption.getAttribute('data-email'),
                phone: selectedOption.getAttribute('data-phone')
            };
        } else {
            this.selectedCustomer = null;
        }
    }

    /**
     * Efface les résultats de recherche
     */
    clearSearchResults() {
        const resultsContainer = document.getElementById('product-search-results-oms');
        if (resultsContainer) {
            resultsContainer.innerHTML = '';
        }

        const searchInput = document.getElementById('product-search-oms');
        if (searchInput) {
            searchInput.value = '';
        }
    }

    /**
     * Affiche la recherche avancée
     */
    showAdvancedSearch() {
        if (this.advancedSearchModal) {
            this.advancedSearchModal.show();
        } else {
            this.showNotification('Modal de recherche avancée non disponible', 'error');
        }
    }

    /**
     * Effectue la recherche avancée
     */
    performAdvancedSearch() {
        const form = document.getElementById('advancedSearchForm');
        if (!form) return;

        const criteria = {
            name: document.getElementById('search_name')?.value?.trim() || '',
            reference: document.getElementById('search_reference')?.value?.trim() || '',
            priceMin: parseFloat(document.getElementById('search_price_min')?.value) || 0,
            priceMax: parseFloat(document.getElementById('search_price_max')?.value) || Infinity,
            stockStatus: document.getElementById('search_stock_status')?.value || '',
            backorderOnly: document.getElementById('search_backorder_only')?.checked || false
        };

        let filteredProducts = this.products.filter(product => {
            // Filtre par nom
            if (criteria.name && !product.name.toLowerCase().includes(criteria.name.toLowerCase())) {
                return false;
            }

            // Filtre par référence
            if (criteria.reference && (!product.reference || !product.reference.toLowerCase().includes(criteria.reference.toLowerCase()))) {
                return false;
            }

            // Filtre par prix
            if (product.price < criteria.priceMin || product.price > criteria.priceMax) {
                return false;
            }

            // Filtre par statut de stock
            if (criteria.stockStatus) {
                switch (criteria.stockStatus) {
                    case 'in_stock':
                        if (product.available_stock <= 0) return false;
                        break;
                    case 'backorder':
                        if (!product.backorder_allowed) return false;
                        break;
                    case 'out_of_stock':
                        if (product.available_stock > 0) return false;
                        break;
                }
            }

            // Filtre backorder seulement
            if (criteria.backorderOnly && !product.backorder_allowed) {
                return false;
            }

            return true;
        });

        const resultsContainer = document.getElementById('advanced-search-results');
        if (resultsContainer) {
            if (filteredProducts.length === 0) {
                resultsContainer.innerHTML = '<div class="alert alert-info">Aucun produit ne correspond aux critères de recherche</div>';
            } else {
                resultsContainer.innerHTML = `<h6>Résultats (${filteredProducts.length} produit(s))</h6>`;
                this.displaySearchResults(filteredProducts, resultsContainer);
            }
        }
    }

    /**
     * Efface la recherche avancée
     */
    clearAdvancedSearch() {
        const form = document.getElementById('advancedSearchForm');
        if (form) {
            form.reset();
        }

        const resultsContainer = document.getElementById('advanced-search-results');
        if (resultsContainer) {
            resultsContainer.innerHTML = '';
        }
    }

    /**
     * Sauvegarde le brouillon de commande
     */
    saveOrderDraft() {
        const draftData = {
            customer_id: document.getElementById('customer_id')?.value,
            delivery_address: document.getElementById('delivery_address')?.value,
            billing_address: document.getElementById('billing_address')?.value,
            delivery_date: document.getElementById('delivery_date')?.value,
            notes: document.getElementById('notes')?.value,
            customer_notes: document.getElementById('customer_notes')?.value,
            urgent: document.getElementById('urgent')?.checked,
            order_items: this.orderItems,
            timestamp: new Date().toISOString()
        };

        if (this.saveToStorage('oms_order_draft', draftData)) {
            this.showNotification('Brouillon sauvegardé avec succès', 'success');
        } else {
            this.showNotification('Erreur lors de la sauvegarde', 'error');
        }
    }

    /**
     * Charge le brouillon de commande
     */
    loadDraftOrder() {
        const draftData = this.loadFromStorage('oms_order_draft');
        if (!draftData) return;

        // Confirmation avant restauration
        if (!confirm('Un brouillon de commande a été trouvé. Voulez-vous le restaurer ?')) {
            return;
        }

        // Restaurer les champs du formulaire
        if (draftData.customer_id) {
            const customerSelect = document.getElementById('customer_id');
            if (customerSelect) {
                customerSelect.value = draftData.customer_id;
                this.handleCustomerChange(draftData.customer_id);
            }
        }

        // Restaurer les autres champs
        const fields = ['delivery_address', 'billing_address', 'delivery_date', 'notes', 'customer_notes'];
        fields.forEach(field => {
            const element = document.getElementById(field);
            if (element && draftData[field]) {
                element.value = draftData[field];
            }
        });

        if (draftData.urgent) {
            const urgentCheckbox = document.getElementById('urgent');
            if (urgentCheckbox) urgentCheckbox.checked = true;
        }

        // Restaurer les articles de la commande
        if (draftData.order_items && Array.isArray(draftData.order_items)) {
            this.orderItems = draftData.order_items;
            this.renderOrderItems();
            this.updateOrderSummary();
            this.checkStockAlerts();
        }

        this.showNotification('Brouillon restauré avec succès', 'success');
    }

    /**
     * Aperçu de la commande
     */
    previewOrder() {
        if (this.orderItems.length === 0) {
            this.showNotification('Aucun produit dans la commande', 'warning');
            return;
        }

        // Créer une fenêtre d'aperçu (modal)
        const modalHtml = this.generatePreviewModal();
        document.body.insertAdjacentHTML('beforeend', modalHtml);
        
        const modal = new bootstrap.Modal(document.getElementById('orderPreviewModal'));
        modal.show();

        // Supprimer le modal après fermeture
        document.getElementById('orderPreviewModal').addEventListener('hidden.bs.modal', (e) => {
            e.target.remove();
        });
    }

    /**
     * Génère le HTML pour l'aperçu
     */
    generatePreviewModal() {
        const subtotal = this.orderItems.reduce((sum, item) => sum + (item.quantity * item.price), 0);
        const shippingCost = this.calculateShippingCost(subtotal);
        const taxAmount = this.calculateTaxAmount(subtotal);
        const total = subtotal + shippingCost + taxAmount;

        const customerInfo = this.selectedCustomer ? `
            <div class="mb-3">
                <strong>Client:</strong> ${this.selectedCustomer.name}<br>
                <strong>Email:</strong> ${this.selectedCustomer.email || 'N/A'}<br>
                <strong>Téléphone:</strong> ${this.selectedCustomer.phone || 'N/A'}
            </div>
        ` : '<div class="alert alert-warning">Aucun client sélectionné</div>';

        const deliveryDate = document.getElementById('delivery_date')?.value;
        const deliveryAddress = document.getElementById('delivery_address')?.value;
        const notes = document.getElementById('customer_notes')?.value;

        let itemsHtml = '';
        this.orderItems.forEach(item => {
            const itemTotal = item.quantity * item.price;
            const stockWarning = this.getStockWarning(item);
            
            itemsHtml += `
                <tr ${stockWarning ? 'class="table-warning"' : ''}>
                    <td>
                        ${item.product.name}
                        <br><small class="text-muted">Réf: ${item.product.reference || 'N/A'}</small>
                        ${stockWarning ? `<br><small class="text-warning"><i class="fas fa-exclamation-triangle"></i> ${stockWarning}</small>` : ''}
                    </td>
                    <td class="text-center">${item.quantity}</td>
                    <td class="text-end">${this.formatCurrency(item.price)}</td>
                    <td class="text-end">${this.formatCurrency(itemTotal)}</td>
                </tr>
            `;
        });

        return `
            <div class="modal fade" id="orderPreviewModal" tabindex="-1">
                <div class="modal-dialog modal-xl">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">
                                <i class="fas fa-eye"></i> Aperçu de la commande
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6>Informations client</h6>
                                    ${customerInfo}
                                </div>
                                <div class="col-md-6">
                                    <h6>Informations de livraison</h6>
                                    <div class="mb-3">
                                        <strong>Date souhaitée:</strong> ${deliveryDate ? new Date(deliveryDate).toLocaleDateString('fr-FR') : 'Non spécifiée'}<br>
                                        <strong>Adresse:</strong> ${deliveryAddress || 'Non spécifiée'}
                                    </div>
                                </div>
                            </div>
                            
                            ${notes ? `<div class="alert alert-info"><strong>Instructions client:</strong> ${notes}</div>` : ''}
                            
                            <h6>Articles commandés</h6>
                            <table class="table table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>Produit</th>
                                        <th class="text-center">Quantité</th>
                                        <th class="text-end">Prix unitaire</th>
                                        <th class="text-end">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${itemsHtml}
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="3" class="text-end"><strong>Sous-total:</strong></td>
                                        <td class="text-end"><strong>${this.formatCurrency(subtotal)}</strong></td>
                                    </tr>
                                    <tr>
                                        <td colspan="3" class="text-end">Frais de livraison:</td>
                                        <td class="text-end">${this.formatCurrency(shippingCost)}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="3" class="text-end">TVA:</td>
                                        <td class="text-end">${this.formatCurrency(taxAmount)}</td>
                                    </tr>
                                    <tr class="table-primary">
                                        <td colspan="3" class="text-end"><strong>Total général:</strong></td>
                                        <td class="text-end"><strong>${this.formatCurrency(total)}</strong></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                <i class="fas fa-times"></i> Fermer
                            </button>
                            <button type="button" class="btn btn-primary" onclick="window.print()">
                                <i class="fas fa-print"></i> Imprimer
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }

    /**
     * Debug de l'état de la commande
     */
    debugOrderState() {
        console.log('=== OMS Order State Debug ===');
        console.log('Order Items:', this.orderItems);
        console.log('Selected Customer:', this.selectedCustomer);
        console.log('Products Data:', this.products.length, 'products loaded');
        console.log('Shipping Config:', this.shippingConfig);
        
        const subtotal = this.orderItems.reduce((sum, item) => sum + (item.quantity * item.price), 0);
        console.log('Calculated Subtotal:', subtotal);
        console.log('Calculated Shipping:', this.calculateShippingCost(subtotal));
        console.log('Calculated Tax:', this.calculateTaxAmount(subtotal));
        
        // Vérifications de stock
        const stockIssues = this.orderItems.filter(item => 
            item.quantity > item.product.available_stock && !item.product.backorder_allowed
        );
        console.log('Stock Issues:', stockIssues);
        
        // État du DOM
        console.log('DOM Elements Check:');
        console.log('- Order form:', !!document.getElementById('orderForm'));
        console.log('- Customer select:', !!document.getElementById('customer_id'));
        console.log('- Product search:', !!document.getElementById('product-search-oms'));
        console.log('- Order items container:', !!document.getElementById('order-items-container'));
        console.log('- Order summary:', !!document.getElementById('order-summary-oms'));
    }

    /**
     * Validation de la commande avant soumission
     */
    validateOrder() {
        const errors = [];

        // Vérifier le client
        if (!document.getElementById('customer_id')?.value) {
            errors.push('Veuillez sélectionner un client');
        }

        // Vérifier les produits
        if (this.orderItems.length === 0) {
            errors.push('Veuillez ajouter au moins un produit à la commande');
        }

        // Vérifier les stocks
        const stockIssues = this.orderItems.filter(item => 
            item.quantity > item.product.available_stock && !item.product.backorder_allowed
        );

        if (stockIssues.length > 0) {
            errors.push(`Stock insuffisant pour: ${stockIssues.map(item => item.product.name).join(', ')}`);
        }

        // Vérifier les quantités
        const invalidQuantities = this.orderItems.filter(item => item.quantity < 1);
        if (invalidQuantities.length > 0) {
            errors.push('Toutes les quantités doivent être supérieures à 0');
        }

        return errors;
    }

    /**
     * Soumission de la commande
     */
    async submitOrder() {
        const form = document.getElementById('orderForm');
        if (!form) return;

        // Validation personnalisée
        const validationErrors = this.validateOrder();
        if (validationErrors.length > 0) {
            this.showNotification(validationErrors.join('<br>'), 'error');
            return;
        }

        // Validation du formulaire HTML5
        if (!this.validateForm(form)) {
            this.showNotification('Veuillez corriger les erreurs du formulaire', 'error');
            return;
        }

        // Confirmation pour les commandes avec backorder
        const backorderItems = this.orderItems.filter(item => 
            item.quantity > item.product.available_stock && item.product.backorder_allowed
        );

        if (backorderItems.length > 0) {
            const backorderMessage = backorderItems.map(item => 
                `${item.product.name}: ${item.quantity - item.product.available_stock} en backorder`
            ).join('\n');

            if (!confirm(`Cette commande contient des articles en backorder:\n\n${backorderMessage}\n\nConfirmer la commande ?`)) {
                return;
            }
        }

        // Construire le payload JSON au lieu de manipuler le formulaire
        const formData = new FormData(form);
        const payload = {
            customer_id: formData.get('customer_id'),
            delivery_date: formData.get('delivery_date'),
            billing_address: formData.get('billing_address'),
            delivery_address: formData.get('delivery_address'),
            notes: formData.get('notes'),
            customer_notes: formData.get('customer_notes'),
            urgent: formData.get('urgent') ? 1 : 0,
            order_items: this.orderItems.map(item => ({
                product_id: item.product_id,
                quantity: item.quantity,
                price: item.price
            })),
            _token: form.querySelector('input[name="_token"]').value
        };

        const submitBtn = form.querySelector('button[type="submit"]');
        try {
            // Désactiver le bouton de soumission
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Création...';
            }

            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': payload._token
                },
                body: JSON.stringify(payload)
            });

            const responseData = await response.json();

            if (response.ok) {
                this.showNotification(responseData.message || 'Commande créée avec succès!', 'success');
                this.removeFromStorage('oms_order_draft');
                if (responseData.redirect_url) {
                    window.location.href = responseData.redirect_url;
                }
            } else {
                let errorMessage = responseData.message || 'Une erreur est survenue.';
                if (responseData.errors) {
                    errorMessage += '<br>' + Object.values(responseData.errors).flat().join('<br>');
                }
                this.showNotification(errorMessage, 'error');
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Créer la commande';
                }
            }
        } catch (error) {
            this.debug('Order submission failed', error);
            this.showNotification('Erreur de communication avec le serveur.', 'error');
            
            // Réactiver le bouton
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Créer la commande';
            }
        }
    }

    /**
     * Exporte la commande en JSON
     */
    exportOrderData() {
        const orderData = {
            customer: this.selectedCustomer,
            delivery_date: document.getElementById('delivery_date')?.value,
            delivery_address: document.getElementById('delivery_address')?.value,
            billing_address: document.getElementById('billing_address')?.value,
            notes: document.getElementById('notes')?.value,
            customer_notes: document.getElementById('customer_notes')?.value,
            urgent: document.getElementById('urgent')?.checked,
            items: this.orderItems,
            summary: {
                subtotal: this.orderItems.reduce((sum, item) => sum + (item.quantity * item.price), 0),
                shipping: this.calculateShippingCost(this.orderItems.reduce((sum, item) => sum + (item.quantity * item.price), 0)),
                tax: this.calculateTaxAmount(this.orderItems.reduce((sum, item) => sum + (item.quantity * item.price), 0)),
                total: 0 // Sera calculé
            },
            created_at: new Date().toISOString()
        };

        orderData.summary.total = orderData.summary.subtotal + orderData.summary.shipping + orderData.summary.tax;

        // Créer et télécharger le fichier
        const blob = new Blob([JSON.stringify(orderData, null, 2)], { type: 'application/json' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = `commande-${new Date().toISOString().split('T')[0]}.json`;
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        URL.revokeObjectURL(url);

        this.showNotification('Commande exportée avec succès', 'success');
    }

    /**
     * Réinitialise la commande
     */
    resetOrder() {
        if (this.orderItems.length > 0 && !confirm('Êtes-vous sûr de vouloir effacer tous les articles de la commande ?')) {
            return;
        }

        this.orderItems = [];
        this.selectedCustomer = null;
        
        // Réinitialiser le formulaire
        const form = document.getElementById('orderForm');
        if (form) {
            form.reset();
            // Remettre la date de livraison par défaut
            const deliveryDate = document.getElementById('delivery_date');
            if (deliveryDate) {
                const defaultDate = new Date();
                defaultDate.setDate(defaultDate.getDate() + 3);
                deliveryDate.value = defaultDate.toISOString().split('T')[0];
            }
        }

        this.renderOrderItems();
        this.updateOrderSummary();
        this.clearSearchResults();
        this.checkStockAlerts();
        
        // Supprimer le brouillon
        this.removeFromStorage('oms_order_draft');
        
        this.showNotification('Commande réinitialisée', 'info');
    }
}

// Initialisation automatique quand le DOM est prêt
document.addEventListener('DOMContentLoaded', function() {
    if (typeof window.omsManager === 'undefined') {
        window.omsManager = new OMSManager();
        window.omsManager.debugMode = true; // Activer le debug en développement
        window.omsManager.init();
    }
});