/**
 * OMSManager - Gestionnaire pour le système de commandes (Order Management System)
 */
class OMSManager extends BaseManager {
    constructor() {
        super();
        this.products = [];
        this.orderItems = [];
        this.selectedCustomer = null;
        this.shippingConfig = {};
        this.searchTimeout = null;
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

            if (filteredProducts.length === 0) {
                resultsContainer.innerHTML = '<div class="alert alert-info">Aucun produit trouvé</div>';
                return;
            }

            let html = '<div class="list-group">';
            filteredProducts.forEach(product => {
                const stockStatus = this.getStockStatus(product);
                const stockBadge = this.getStockBadge(product);
                
                html += `
                    <div class="list-group-item list-group-item-action" data-product-id="${product.id}">
                        <div class="d-flex w-100 justify-content-between align-items-center">
                            <div class="flex-grow-1">
                                <h6 class="mb-1">${product.name}</h6>
                                <p class="mb-1 text-muted small">
                                    Réf: ${product.reference || 'N/A'} | 
                                    Prix: ${this.formatCurrency(product.price)}
                                </p>
                                <small class="text-muted">${stockStatus}</small>
                            </div>
                            <div class="text-end">
                                ${stockBadge}
                                <button type="button" class="btn btn-primary btn-sm ms-2" 
                                        onclick="window.omsManager.addProductToOrder(${product.id})">
                                    <i class="fas fa-plus"></i> Ajouter
                                </button>
                            </div>
                        </div>
                    </div>
                `;
            });
            html += '</div>';

            resultsContainer.innerHTML = html;

        } catch (error) {
            this.debug('Search failed', error);
            resultsContainer.innerHTML = '<div class="alert alert-danger">Erreur lors de la recherche</div>';
        }
    }

    /**
     * Obtient le statut de stock d'un produit
     */
    getStockStatus(product) {
        if (product.available_stock > 0) {
            return `Stock disponible: ${product.available_stock}`;
        } else if (product.backorder_allowed) {
            return `Rupture de stock - Backorder possible (Délai: ${product.lead_time_days} jours)`;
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
            return '<span class="badge bg-warning">Backorder</span>';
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

        // Vérifier si le produit est déjà dans la commande
        const existingItem = this.orderItems.find(item => item.product_id === productId);
        if (existingItem) {
            existingItem.quantity += 1;
        } else {
            this.orderItems.push({
                product_id: productId,
                product: product,
                quantity: 1,
                price: product.price
            });
        }

        this.renderOrderItems();
        this.updateOrderSummary();
        this.clearSearchResults();
        this.showNotification(`${product.name} ajouté à la commande`, 'success');
    }

    /**
     * Affiche les articles de la commande
     */
    renderOrderItems() {
        const container = document.getElementById('order-items-container');
        if (!container) return;

        if (this.orderItems.length === 0) {
            container.innerHTML = '<div class="alert alert-info">Aucun produit ajouté à la commande</div>';
            return;
        }

        let html = '<div class="table-responsive"><table class="table table-bordered">';
        html += `
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Prix unitaire</th>
                    <th>Quantité</th>
                    <th>Sous-total</th>
                    <th>Stock</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
        `;

        this.orderItems.forEach((item, index) => {
            const subtotal = item.quantity * item.price;
            const stockBadge = this.getStockBadge(item.product);

            html += `
                <tr>
                    <td>
                        <strong>${item.product.name}</strong><br>
                        <small class="text-muted">Réf: ${item.product.reference || 'N/A'}</small>
                    </td>
                    <td>${this.formatCurrency(item.price)}</td>
                    <td>
                        <div class="input-group" style="width: 120px;">
                            <button type="button" class="btn btn-outline-secondary btn-sm" 
                                    onclick="window.omsManager.updateQuantity(${index}, ${item.quantity - 1})">-</button>
                            <input type="number" class="form-control form-control-sm text-center" 
                                   value="${item.quantity}" min="1"
                                   onchange="window.omsManager.updateQuantity(${index}, this.value)">
                            <button type="button" class="btn btn-outline-secondary btn-sm" 
                                    onclick="window.omsManager.updateQuantity(${index}, ${item.quantity + 1})">+</button>
                        </div>
                    </td>
                    <td class="fw-bold">${this.formatCurrency(subtotal)}</td>
                    <td>${stockBadge}</td>
                    <td>
                        <button type="button" class="btn btn-danger btn-sm" 
                                onclick="window.omsManager.removeOrderItem(${index})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
        });

        html += '</tbody></table></div>';
        container.innerHTML = html;
    }

    /**
     * Met à jour la quantité d'un article
     */
    updateQuantity(index, newQuantity) {
        newQuantity = parseInt(newQuantity);
        if (newQuantity < 1) return;

        if (this.orderItems[index]) {
            this.orderItems[index].quantity = newQuantity;
            this.renderOrderItems();
            this.updateOrderSummary();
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
            this.showNotification(`${productName} retiré de la commande`, 'info');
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

        // Restaurer les champs du formulaire
        if (draftData.customer_id) {
            const customerSelect = document.getElementById('customer_id');
            if (customerSelect) customerSelect.value = draftData.customer_id;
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
        }

        this.showNotification('Brouillon restauré', 'info');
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

        let itemsHtml = '';
        this.orderItems.forEach(item => {
            const itemTotal = item.quantity * item.price;
            itemsHtml += `
                <tr>
                    <td>${item.product.name}</td>
                    <td class="text-center">${item.quantity}</td>
                    <td class="text-end">${this.formatCurrency(item.price)}</td>
                    <td class="text-end">${this.formatCurrency(itemTotal)}</td>
                </tr>
            `;
        });

        return `
            <div class="modal fade" id="orderPreviewModal" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Aperçu de la commande</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <table class="table">
                                <thead>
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
                                        <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                        <td class="text-end"><strong>${this.formatCurrency(total)}</strong></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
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
        console.log('Products Data:', this.products);
        console.log('Shipping Config:', this.shippingConfig);
        
        const subtotal = this.orderItems.reduce((sum, item) => sum + (item.quantity * item.price), 0);
        console.log('Calculated Subtotal:', subtotal);
        console.log('Calculated Shipping:', this.calculateShippingCost(subtotal));
        console.log('Calculated Tax:', this.calculateTaxAmount(subtotal));
    }

    /**
     * Soumission de la commande
     */
    async submitOrder() {
        const form = document.getElementById('orderForm');
        if (!form) return;

        if (!this.validateForm(form)) {
            this.showNotification('Veuillez corriger les erreurs du formulaire', 'error');
            return;
        }

        if (this.orderItems.length === 0) {
            this.showNotification('Veuillez ajouter des produits à la commande', 'warning');
            return;
        }

        // Ajouter les données des articles au formulaire
        this.addOrderItemsToForm(form);

        try {
            this.showNotification('Création de la commande en cours...', 'info');
            form.submit();
        } catch (error) {
            this.debug('Order submission failed', error);
            this.showNotification('Erreur lors de la création de la commande', 'error');
        }
    }

    /**
     * Ajoute les articles de commande au formulaire
     */
    addOrderItemsToForm(form) {
        // Supprimer les anciens champs s'ils existent
        form.querySelectorAll('[name^="order_items"]').forEach(input => input.remove());

        // Ajouter les nouveaux champs
        this.orderItems.forEach((item, index) => {
            const fields = [
                ['product_id', item.product_id],
                ['quantity', item.quantity],
                ['price', item.price]
            ];

            fields.forEach(([field, value]) => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = `order_items[${index}][${field}]`;
                input.value = value;
                form.appendChild(input);
            });
        });
    }

    /**
     * Affiche la recherche avancée
     */
    showAdvancedSearch() {
        // Implémentation de la recherche avancée (modal avec filtres)
        this.showNotification('Fonctionnalité de recherche avancée à implémenter', 'info');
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