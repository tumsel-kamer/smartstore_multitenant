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
        container.innerHTML = ''; // Vider les résultats précédents

        if (products.length === 0) {
            const noResultsDiv = document.createElement('div');
            noResultsDiv.className = 'alert alert-info';
            noResultsDiv.textContent = 'Aucun produit trouvé';
            container.appendChild(noResultsDiv);
            return;
        }

        const listGroup = document.createElement('div');
        listGroup.className = 'list-group';

        products.forEach(product => {
            const itemElement = this.createSearchResultItem(product);
            listGroup.appendChild(itemElement);
        });

        container.appendChild(listGroup);
    }

    /**
     * Crée un élément DOM pour un résultat de recherche de produit.
     * @param {object} product - L'objet produit.
     * @returns {HTMLElement} L'élément de résultat de recherche.
     */
    createSearchResultItem(product) {
        const stockStatus = this.getStockStatus(product);
        const stockBadge = this.getStockBadge(product);
        const isAvailable = product.available_stock > 0 || product.backorder_allowed;
        const isDisabled = !isAvailable;

        const itemElement = document.createElement('div');
        itemElement.className = `list-group-item list-group-item-action ${isDisabled ? 'list-group-item-light' : ''}`;
        itemElement.dataset.productId = product.id;

        const mainDiv = document.createElement('div');
        mainDiv.className = 'd-flex w-100 justify-content-between align-items-center';

        const infoDiv = document.createElement('div');
        infoDiv.className = 'flex-grow-1';
        infoDiv.innerHTML = `
            <h6 class="mb-1">${product.name}</h6>
            <p class="mb-1 text-muted small">
                Réf: ${product.reference || 'N/A'} | 
                Prix: ${this.formatCurrency(product.price)}
            </p>
            <small class="text-muted">${stockStatus}</small>
            ${product.lead_time_days > 0 ? `<br><small class="text-info">Délai de livraison: ${product.lead_time_days} jours</small>` : ''}
        `;

        const actionsDiv = document.createElement('div');
        actionsDiv.className = 'text-end';
        actionsDiv.innerHTML = stockBadge; // Ajoute le badge de stock

        const addButton = document.createElement('button');
        addButton.type = 'button';
        addButton.className = `btn ${isDisabled ? 'btn-secondary' : 'btn-primary'} btn-sm ms-2`;
        addButton.disabled = isDisabled;
        addButton.innerHTML = `<i class="fas fa-plus"></i> ${isDisabled ? 'Indisponible' : 'Ajouter'}`;
        addButton.addEventListener('click', (e) => {
            e.stopPropagation(); // Empêche d'autres clics sur l'élément parent
            this.addProductToOrder(product.id);
        });

        actionsDiv.appendChild(addButton);
        mainDiv.appendChild(infoDiv);
        mainDiv.appendChild(actionsDiv);
        itemElement.appendChild(mainDiv);

        return itemElement;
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
        
        const existingItem = this.orderItems.find(item => item.product_id === productId);
        if (existingItem) {
            // CORRECTION: Use available_stock for the check, not current_stock
            if (existingItem.quantity < product.available_stock || product.backorder_allowed) {
                existingItem.quantity += 1;
                this.showNotification(`Quantité augmentée pour ${product.name}`, 'info');
            } else {
                this.showNotification(`Stock disponible maximum atteint pour ${product.name}`, 'warning');
            }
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
     * Affiche les articles de la commande en utilisant la manipulation du DOM.
     */
    renderOrderItems() {
        const container = document.getElementById('order-items-container');
        if (!container) return;

        // Vider le conteneur
        container.innerHTML = '';

        if (this.orderItems.length === 0) {
            const emptyMessageDiv = document.createElement('div');
            emptyMessageDiv.className = 'alert alert-info';
            emptyMessageDiv.innerHTML = `
                <i class="fas fa-info-circle"></i> Utilisez la recherche ci-dessus pour ajouter des produits à votre commande.
                <br><small class="text-muted">Les produits en rupture de stock peuvent être commandés en backorder si autorisé.</small>
            `;
            container.appendChild(emptyMessageDiv);
            return;
        }

        // Créer la structure de la table
        const tableWrapper = document.createElement('div');
        tableWrapper.className = 'table-responsive';

        const table = document.createElement('table');
        table.className = 'table table-bordered';

        const thead = document.createElement('thead');
        thead.className = 'table-light';
        thead.innerHTML = `
            <tr>
                <th>Produit</th>
                <th class="text-center">Prix unitaire</th>
                <th class="text-center">Quantité</th>
                <th class="text-center">Sous-total</th>
                <th class="text-center">Stock</th>
                <th class="text-center">Actions</th>
            </tr>
        `;

        const tbody = document.createElement('tbody');

        this.orderItems.forEach((item, index) => {
            const subtotal = item.quantity * item.price;
            const stockBadge = this.getStockBadge(item.product);
            const stockWarning = this.getStockWarning(item);

            const row = tbody.insertRow();
            if (stockWarning) {
                row.className = 'table-warning';
            }

            // Cellule Produit
            row.insertCell().innerHTML = `
                <strong>${item.product.name}</strong><br>
                <small class="text-muted">Réf: ${item.product.reference || 'N/A'}</small>
                ${stockWarning ? `<br><small class="text-warning">${stockWarning}</small>` : ''}
            `;

            // Cellule Prix Unitaire
            row.insertCell().outerHTML = `<td class="text-center">${this.formatCurrency(item.price)}</td>`;

            // Cellule Quantité
            const cellQuantity = row.insertCell();
            cellQuantity.className = 'text-center';
            const quantityGroup = this.createQuantityControl(item, index);
            cellQuantity.appendChild(quantityGroup);

            // Cellule Sous-total
            row.insertCell().outerHTML = `<td class="text-center fw-bold">${this.formatCurrency(subtotal)}</td>`;

            // Cellule Stock
            row.insertCell().outerHTML = `<td class="text-center">${stockBadge}</td>`;

            // Cellule Actions
            const cellActions = row.insertCell();
            cellActions.className = 'text-center';
            const btnDelete = this.createDeleteButton(index);
            cellActions.appendChild(btnDelete);
        });

        table.appendChild(thead);
        table.appendChild(tbody);
        tableWrapper.appendChild(table);
        container.appendChild(tableWrapper);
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
     * Crée les contrôles de quantité pour une ligne d'article.
     * @param {object} item - L'article de commande.
     * @param {number} index - L'index de l'article.
     * @returns {HTMLElement} Le groupe d'éléments de contrôle.
     */
    createQuantityControl(item, index) {
        const quantityGroup = document.createElement('div');
        quantityGroup.className = 'input-group input-group-sm';
        quantityGroup.style.width = '130px';
        quantityGroup.style.margin = '0 auto';

        const btnMinus = document.createElement('button');
        btnMinus.type = 'button';
        btnMinus.className = 'btn btn-outline-secondary';
        btnMinus.textContent = '-';
        btnMinus.disabled = item.quantity <= 1;
        btnMinus.addEventListener('click', () => this.updateQuantity(index, item.quantity - 1));

        const inputQty = document.createElement('input');
        inputQty.type = 'number';
        inputQty.className = 'form-control text-center';
        inputQty.value = item.quantity;
        inputQty.min = '1';
        inputQty.addEventListener('change', (e) => this.updateQuantity(index, e.target.value));

        const btnPlus = document.createElement('button');
        btnPlus.type = 'button';
        btnPlus.className = 'btn btn-outline-secondary';
        btnPlus.textContent = '+';
        btnPlus.addEventListener('click', () => this.updateQuantity(index, item.quantity + 1));

        quantityGroup.append(btnMinus, inputQty, btnPlus);
        return quantityGroup;
    }

    /**
     * Crée le bouton de suppression pour une ligne d'article.
     * @param {number} index - L'index de l'article.
     * @returns {HTMLElement} Le bouton de suppression.
     */
    createDeleteButton(index) {
        const btnDelete = document.createElement('button');
        btnDelete.type = 'button';
        btnDelete.className = 'btn btn-danger btn-sm';
        btnDelete.title = 'Supprimer cet article';
        btnDelete.innerHTML = '<i class="fas fa-trash"></i>';
        btnDelete.addEventListener('click', () => this.removeOrderItem(index));
        return btnDelete;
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
    saveOrderDraft(showNotification = true) {
        if (this.orderItems.length === 0) {
            if (showNotification) {
                this.showNotification('Aucun article à sauvegarder en brouillon.', 'warning');
            }
            return;
        }

        try {
            const draftData = {
                id: Date.now(), // Unique ID for the draft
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

            let drafts = this.loadFromStorage('oms_order_drafts') || [];
            drafts.push(draftData);

            // Keep only the last 10 drafts
            if (drafts.length > 10) drafts.shift();

            this.saveToStorage('oms_order_drafts', drafts);
            if (showNotification) this.showNotification('Brouillon sauvegardé avec succès', 'success');
        } catch (error) {
            if (showNotification) this.showNotification('Erreur lors de la sauvegarde du brouillon.', 'error');
            this.debug('Draft save error:', error);
        }
    }

    /**
     * Charge le brouillon de commande
     */
    loadDraftOrder() {
        // This method is now intended to be called when the page loads to check for an auto-saved draft.
        // The main loading is handled by loadDraftById from the modal.
        const drafts = this.loadFromStorage('oms_order_drafts');
        if (drafts && drafts.length > 0) {
            this.debug(`Found ${drafts.length} drafts in localStorage.`);
        }
    }

    /**
     * Loads a specific draft by its ID.
     * @param {number} draftId The ID of the draft to load.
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

            // Restore form fields
            this.setInputValue('customer_id', draftToLoad.customer_id);
            this.setInputValue('delivery_address', draftToLoad.delivery_address);
            this.setInputValue('billing_address', draftToLoad.billing_address);
            this.setInputValue('delivery_date', draftToLoad.delivery_date);
            this.setInputValue('notes', draftToLoad.notes);
            this.setInputValue('customer_notes', draftToLoad.customer_notes);
            this.setInputValue('urgent', draftToLoad.urgent, 'checked');

            // Restore order items
            this.orderItems = draftToLoad.order_items || [];
            this.renderOrderItems();
            this.updateOrderSummary();
            this.checkStockAlerts();

            this.showNotification('Brouillon restauré avec succès.', 'success');
        } catch (error) {
            this.showNotification('Erreur lors de la restauration du brouillon.', 'error');
            this.debug('Draft load error:', error);
        }
    }

    /**
     * Helper to set input values.
     * @param {string} id The element ID.
     * @param {*} value The value to set.
     * @param {string} property The property to set (e.g., 'value', 'checked').
     */
    setInputValue(id, value, property = 'value') {
        const element = document.getElementById(id);
        if (element && value !== undefined && value !== null) {
            element[property] = value;
        }
    }

    /**
     * Deletes a specific draft by its ID.
     * @param {number} draftId The ID of the draft to delete.
     */
    deleteDraftById(draftId) {
        try {
            let drafts = this.loadFromStorage('oms_order_drafts') || [];
            const updatedDrafts = drafts.filter(d => d.id !== draftId);
            this.saveToStorage('oms_order_drafts', updatedDrafts);
            this.showNotification('Brouillon supprimé.', 'info');
        } catch (error) {
            this.showNotification('Erreur lors de la suppression du brouillon.', 'error');
            this.debug('Draft delete error:', error);
        }
    }

    /**
     * Gets all saved drafts.
     * @returns {Array} An array of draft objects.
     */
    getDrafts() {
        return this.loadFromStorage('oms_order_drafts') || [];
    }

    /**
     * Gets customer name by ID from the select options.
     * @param {string|number} customerId
     * @returns {string}
     */
    getCustomerNameById(customerId) {
        if (!customerId) return 'Client non spécifié';
        const customerSelect = document.getElementById('customer_id');
        const option = customerSelect?.querySelector(`option[value="${customerId}"]`);
        return option ? option.textContent.trim() : 'Client inconnu';
    }

    /**
     * Aperçu de la commande
     */
    async previewOrder() {
        if (this.orderItems.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Commande vide',
                text: 'Veuillez ajouter au moins un produit pour générer un aperçu.',
            });
            return;
        }

        const previewHtml = this.generatePreviewHtml();

        const result = await Swal.fire({
            title: '<i class="fas fa-eye"></i> Aperçu de la commande',
            html: previewHtml,
            width: '80%',
            showCancelButton: true,
            confirmButtonText: '<i class="fas fa-print"></i> Imprimer',
            cancelButtonText: '<i class="fas fa-times"></i> Fermer',
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#6c757d',
        });

        if (result.isConfirmed) {
            this.printPreview(previewHtml);
        }
    }

    /**
     * Génère le HTML pour l'aperçu
     */
    generatePreviewHtml() {
        const subtotal = this.orderItems.reduce((sum, item) => sum + (item.quantity * item.price), 0);
        const shippingCost = this.calculateShippingCost(subtotal);
        const taxAmount = this.calculateTaxAmount(subtotal);
        const total = subtotal + shippingCost + taxAmount;

        const customerInfo = this.selectedCustomer ? `
            <div class="mb-3 text-start">
                <strong>Client:</strong> ${this.selectedCustomer.name}<br>
                <strong>Email:</strong> ${this.selectedCustomer.email || 'N/A'}<br>
                <strong>Téléphone:</strong> ${this.selectedCustomer.phone || 'N/A'}
            </div>
        ` : '<div class="alert alert-warning text-start">Aucun client sélectionné</div>';

        const deliveryDate = document.getElementById('delivery_date')?.value;
        const deliveryAddress = document.getElementById('delivery_address')?.value;
        const notes = document.getElementById('customer_notes')?.value;

        const itemsHtml = this.orderItems.map(item => {
            const itemTotal = item.quantity * item.price;
            const stockWarning = this.getStockWarning(item);
            
            return `
                <tr ${stockWarning ? 'class="table-warning"' : ''}>
                    <td class="text-start">
                        ${item.product.name}
                        <br><small class="text-muted">Réf: ${item.product.reference || 'N/A'}</small>
                        ${stockWarning ? `<br><small class="text-warning"><i class="fas fa-exclamation-triangle"></i> ${stockWarning}</small>` : ''}
                    </td>
                    <td class="text-center">${item.quantity}</td>
                    <td class="text-end" style="white-space: nowrap;">${this.formatCurrency(item.price)}</td>
                    <td class="text-end" style="white-space: nowrap;">${this.formatCurrency(itemTotal)}</td>
                </tr>
            `;
        }).join('');

        return `
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-start">Informations client</h6>
                        ${customerInfo}
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-start">Informations de livraison</h6>
                        <div class="mb-3 text-start">
                            <strong>Date souhaitée:</strong> ${deliveryDate ? new Date(deliveryDate).toLocaleDateString('fr-FR') : 'Non spécifiée'}<br>
                            <strong>Adresse:</strong> ${deliveryAddress || 'Non spécifiée'}
                        </div>
                    </div>
                </div>
                
                ${notes ? `<div class="alert alert-info text-start"><strong>Instructions client:</strong> ${notes}</div>` : ''}
                
                <h6 class="text-start mt-3">Articles commandés</h6>
                <table class="table table-bordered table-sm">
                    <thead class="table-light">
                        <tr>
                            <th>Produit</th>
                            <th class="text-center">Qté</th>
                            <th class="text-end">Prix Unit.</th>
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
        `;
    }

    /**
     * Ouvre une nouvelle fenêtre pour l'impression de l'aperçu.
     * @param {string} previewHtml - Le contenu HTML de l'aperçu.
     */
    printPreview(previewHtml) {
        const printWindow = window.open('', '_blank', 'width=800,height=600');
        printWindow.document.write(`
            <html>
                <head>
                    <title>Aperçu de la commande</title>
                    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
                    <style>
                        body { padding: 20px; }
                        @media print {
                            .no-print { display: none; }
                        }
                    </style>
                </head>
                <body>
                    <button class="btn btn-primary no-print" onclick="window.print()">Imprimer</button>
                    <hr>
                    ${previewHtml}
                    <script>
                        setTimeout(() => window.print(), 500);
                    </script>
                </body>
            </html>
        `);
        printWindow.document.close();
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
    
        const submitBtn = form.querySelector('button[type="submit"]');
    
        // 1. Validation personnalisée
        const validationErrors = this.validateOrder();
        if (validationErrors.length > 0) {
            Swal.fire({
                icon: 'error',
                title: 'Erreurs de validation',
                html: validationErrors.join('<br>'),
            });
            return;
        }
    
        // 2. Validation du formulaire HTML5
        if (!this.validateForm(form)) {
            this.showNotification('Veuillez corriger les erreurs dans le formulaire.', 'warning');
            return;
        }
    
        // 3. Confirmation pour les commandes avec backorder
        const backorderItems = this.orderItems.filter(item => 
            item.quantity > item.product.available_stock && item.product.backorder_allowed
        );
    
        if (backorderItems.length > 0) {
            const backorderMessage = backorderItems.map(item => 
                `${item.product.name}: ${item.quantity - item.product.available_stock} en backorder`
            ).join('\n');
    
            const confirmation = await Swal.fire({
                title: 'Articles en Backorder',
                html: `
                    <p>Cette commande contient des articles qui seront en backorder :</p>
                    <ul class="text-start">${backorderMessage}</ul>
                    <p class="mt-3">Voulez-vous confirmer la commande ?</p>
                `,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Oui, confirmer',
                cancelButtonText: 'Annuler',
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
            });
    
            if (!confirmation.isConfirmed) {
                return;
            }
        }
    
        // 4. Désactiver le bouton et afficher l'état de chargement
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Création en cours...';
        }
    
        try {
            // 5. Construire le payload et envoyer la requête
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
                // 6. Succès : Nettoyer les brouillons et afficher un message avant la redirection
                this.removeFromStorage('oms_order_drafts'); // Nettoie tous les brouillons
                await Swal.fire({
                    icon: 'success',
                    title: 'Succès!',
                    text: responseData.message || 'Commande créée avec succès!',
                    timer: 2000,
                    showConfirmButton: false,
                });
                window.location.href = responseData.redirect_url;
            } else {
                // 7. Erreur : Afficher un message d'erreur détaillé
                let errorMessage = responseData.message || 'Une erreur est survenue.';
                if (responseData.errors) {
                    errorMessage += '<ul class="text-start mt-2">' + Object.values(responseData.errors).flat().map(e => `<li>${e}</li>`).join('') + '</ul>';
                }
                Swal.fire({ icon: 'error', title: 'Erreur de soumission', html: errorMessage });
            }
        } catch (error) {
            this.debug('Order submission failed', error);
            Swal.fire({ icon: 'error', title: 'Erreur de communication', text: 'Impossible de contacter le serveur. Veuillez vérifier votre connexion.' });
        } finally {
            // 8. Toujours réactiver le bouton à la fin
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
     * Placeholder for a potentially deprecated or old method call.
     * The error "can't access property 'debugProductAvailability'" suggests this might be called somewhere.
     */
    debugProductAvailability() {
        console.warn('The method `debugProductAvailability` was called, but it is deprecated or unknown. Please check your custom scripts. Use `debugOrderState()` for debugging.');
        this.debugOrderState(); // Call the existing debug method as a fallback.
    }

    /**
     * Réinitialise la commande
     */
    async resetOrder() {
        if (this.orderItems.length > 0) {
            const result = await Swal.fire({
                title: 'Réinitialiser la commande ?',
                text: "Toutes les informations et les articles ajoutés seront perdus. Cette action est irréversible.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Oui, réinitialiser !',
                cancelButtonText: 'Annuler'
            });

            if (!result.isConfirmed) {
                return;
            }
        }

        // Logique de réinitialisation
        this.orderItems = [];
        this.selectedCustomer = null;
        
        const form = document.getElementById('orderForm');
        if (form) {
            form.reset();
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
        
        this.removeFromStorage('oms_order_drafts');
        
        this.showNotification('Commande réinitialisée', 'info');
    }
}

function initializeOmsManager() {
    // Only initialize on the order creation page, which has the orderForm
    if (!document.getElementById('orderForm')) {
        return;
    }

    if (typeof OMSManager === 'undefined') {
        console.error('OMSManager class is not defined. Check if oms/OMSManager.js is loaded.');
        return;
    }

    if (typeof window.omsManager === 'undefined') {
        try {
            window.omsManager = new OMSManager();
            window.omsManager.debugMode = true;
            window.omsManager.init();
            console.log('OMSManager initialized successfully.');
        } catch (error) {
            console.error('Failed to initialize OMSManager:', error);
        }
    }
}

// Initialisation automatique quand le DOM est prêt ou déjà prêt
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeOmsManager);
} else {
    initializeOmsManager();
}