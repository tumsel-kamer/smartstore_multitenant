/**
 * POSManager.js - Version corrigée
 * Corrige les problèmes d'affichage et de calculs du panier POS
 */

class POSManager {
    constructor() {
        this.saleItems = new Map(); // Articles dans le panier
        this.products = new Map(); // Cache des produits disponibles
        this.customers = new Map(); // Cache des clients
        this.nextItemId = 1;
        this.taxRate = 0.20; // TVA 20%
        this.searchTimeout = null;
        
        // Configuration POS
        this.requireStrictStock = true;
        this.enableBarcode = true;
        
        this.init();
    }

    init() {
        console.log('Initialisation du POS Manager...');
        
        // Charger les produits et clients depuis les données Laravel
        this.loadProducts();
        this.loadCustomers();
        
        // Initialiser les événements
        this.bindEvents();
        
        // Initialiser l'affichage
        this.updateDisplay();
        
        console.log('POS Manager initialisé avec succès');
    }

    // Charger les produits depuis les données Laravel
    loadProducts() {
        // Précharger les produits disponibles si ils sont fournis
        if (window.productsData && Array.isArray(window.productsData)) {
            window.productsData.forEach(product => {
                this.products.set(product.id, product);
            });
            console.log(`${this.products.size} produits préchargés.`);
        } else {
            console.log('Aucun produit préchargé. Utilisation de la recherche AJAX uniquement.');
        }
    }

    loadCustomers() {
        // Charger depuis window.posCustomers ou depuis les données de la page
        if (window.posCustomers) {
            for (const id in window.posCustomers) {
                this.customers.set(parseInt(id, 10), window.posCustomers[id]);
            }
            console.log(`${this.customers.size} clients chargés depuis window.posCustomers.`);
        } else if (window.customersData && Array.isArray(window.customersData)) {
            // Alternative: charger depuis customersData si disponible
            window.customersData.forEach(customer => {
                this.customers.set(customer.id, customer);
            });
            console.log(`${this.customers.size} clients chargés depuis window.customersData.`);
        } else {
            console.log('Aucun client préchargé.');
        }
    }

    
    bindEvents() {
        // Recherche de produits
        const searchInput = document.getElementById('product-search');
        if (searchInput) {
            searchInput.addEventListener('input', (e) => {
                this.debounceSearch(e.target.value);
            });
            
            searchInput.addEventListener('keydown', (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    const searchTerm = e.target.value.trim();
                    if (searchTerm) {
                        this.handleBarcodeScan(searchTerm);
                    } else {
                        this.selectFirstSearchResult();
                    }
                }
                if (e.key === 'Escape') {
                    this.hideSearchResults();
                }
            });
        }

        // Délégation d'événements pour les interactions du tableau
        document.addEventListener('click', (e) => this.handleClick(e));
        document.addEventListener('input', (e) => this.handleInput(e));
        document.addEventListener('change', (e) => this.handleChange(e));

        // Cacher les résultats de recherche quand on clique ailleurs
        document.addEventListener('click', (e) => {
            if (!e.target.closest('#product-search-container')) {
                this.hideSearchResults();
            }
        });

        // Raccourcis clavier
        this.initKeyboardShortcuts();
    }

    handleClick(e) {
        // Résultat de recherche cliqué
        if (e.target.closest('.product-search-result')) {
            const result = e.target.closest('.product-search-result');
            const productId = parseInt(result.dataset.productId);
            if (productId) {
                this.addProductToCart(productId);
            }
            return;
        }

        // Boutons de quantité
        if (e.target.closest('.qty-increase')) {
            const button = e.target.closest('.qty-increase');
            const productId = parseInt(button.dataset.productId);
            if (productId) this.adjustQuantity(productId, 1);
            return;
        }

        if (e.target.closest('.qty-decrease')) {
            const button = e.target.closest('.qty-decrease');
            const productId = parseInt(button.dataset.productId);
            if (productId) this.adjustQuantity(productId, -1);
            return;
        }

        // Bouton supprimer
        if (e.target.closest('.remove-item')) {
            const button = e.target.closest('.remove-item');
            const productId = parseInt(button.dataset.productId);
            if (productId) this.removeItem(productId);
            return;
        }
    }

    handleInput(e) {
        // Modification de quantité
        if (e.target.matches('.product-quantity')) {
            const productId = parseInt(e.target.dataset.productId);
            const quantity = parseInt(e.target.value) || 1;
            if (productId) this.updateItemQuantity(productId, quantity);
            return;
        }

        // Modification de prix
        if (e.target.matches('.product-price')) {
            const productId = parseInt(e.target.dataset.productId);
            const price = parseFloat(e.target.value) || 0;
            if (productId) this.updateItemPrice(productId, price);
            return;
        }

        // Modification de la remise
        if (e.target.id === 'pos-discount') {
            this.updateTotals();
            return;
        }
    }

    handleChange(e) {
        // Gestion des changements de valeurs finalisés
        if (e.target.id === 'apply-tax' || e.target.id === 'pos-discount-type') {
            this.updateTotals();
            return;
        }
        this.handleInput(e);
    }

    // === RECHERCHE DE PRODUITS ===

    debounceSearch(query) {
        clearTimeout(this.searchTimeout);
        this.searchTimeout = setTimeout(() => {
            if (query.length >= 2) {
                this.searchProducts(query);
            } else {
                this.hideSearchResults();
            }
        }, 300);
    }

    async searchProducts(query) {
        try {
            const searchUrl = document.getElementById('sale-form')?.dataset.searchUrl;
            const resultsContainer = document.getElementById('product-search-results');

            if (!resultsContainer) return;

            // Afficher l'indicateur de chargement
            resultsContainer.innerHTML = `
                <div class="search-loading-spinner">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                    <span class="ms-2">Recherche en cours...</span>
                </div>`;
            resultsContainer.classList.remove('d-none');

            if (searchUrl) {
                const response = await fetch(`${searchUrl}?q=${encodeURIComponent(query)}`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });

                if (response.ok) {
                    const serverResults = await response.json();
                    // Mettre en cache les résultats pour une utilisation ultérieure
                    this.cacheProducts(serverResults);
                    this.showSearchResults(serverResults);
                } else {
                    this.showNotification('Erreur de recherche sur le serveur.', 'error');
                    this.hideSearchResults();
                }
            } else {
                this.showNotification('URL de recherche non configurée.', 'error');
            }

        } catch (error) {
            console.error('Erreur recherche:', error);
            this.showNotification('Une erreur est survenue lors de la recherche.', 'error');
            this.hideSearchResults();
        }
    }

    /**
     * Met en cache les produits reçus de l'API pour les rendre disponibles au panier.
     * @param {Array} products - Tableau de produits de l'API.
     */
    cacheProducts(products) {
        if (!Array.isArray(products)) return;
        products.forEach(product => {
            this.products.set(product.id, product);
        });
    }

    showSearchResults(products) {
        const container = document.getElementById('product-search-results');
        if (!container) return;

        if (products.length === 0) {
            container.innerHTML = '<div class="p-3 text-muted">Aucun produit trouvé</div>';
        } else {
            container.innerHTML = products.map(product => `
                <div class="product-search-result" data-product-id="${product.id}">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <strong>${product.name}</strong><br>
                            <small class="text-muted">Code: ${product.code || 'N/A'}</small>
                        </div>
                        <div class="text-end">
                            <div class="fw-bold">${this.formatPrice(product.selling_price || product.price || 0)}</div>
                            <small class="text-${(product.stock_quantity || product.stock || 0) > 0 ? 'success' : 'danger'}">
                                Stock: ${product.stock_quantity || product.stock || 0}
                            </small>
                        </div>
                    </div>
                </div>
            `).join('');
        }

        container.classList.remove('d-none');
    }

    hideSearchResults() {
        const container = document.getElementById('product-search-results');
        if (container) {
            container.classList.add('d-none');
        }
    }

    selectFirstSearchResult() {
        const firstResult = document.querySelector('.product-search-result');
        if (firstResult) {
            firstResult.click();
        }
    }

    /**
     * Gère un scan de code-barres ou une entrée rapide
     * @param {string} code - Le code-barres ou la référence scannée
     */
    async handleBarcodeScan(code) {
        console.log(`Recherche par code-barres : ${code}`);
        this.hideSearchResults();
        const searchInput = document.getElementById('product-search');
        if (searchInput) searchInput.value = '';

        try {
            const searchUrl = document.getElementById('sale-form')?.dataset.searchUrl;
            if (!searchUrl) return;

            // Appel API spécifique pour le code-barres
            const response = await fetch(`${searchUrl}?barcode=${encodeURIComponent(code)}`);
            if (!response.ok) {
                throw new Error('La réponse du serveur n\'est pas valide.');
            }
            
            const products = await response.json();

            if (products.length === 1) {
                // Mettre en cache le produit trouvé avant de l'ajouter
                this.cacheProducts(products);
                // Un seul produit trouvé, on l'ajoute directement
                this.addProductToCart(products[0].id);
            } else if (products.length > 1) {
                this.showNotification('Plusieurs produits correspondent à ce code.', 'warning');
                this.showSearchResults(products); // Affiche les options
            } else {
                this.showNotification('Aucun produit trouvé pour ce code-barres.', 'error');
            }
        } catch (error) {
            console.error('Erreur lors de la recherche par code-barres:', error);
            this.showNotification('Erreur de communication avec le serveur.', 'error');
        }
    }

    // === GESTION DU PANIER ===

    addProductToCart(productId, quantity = 1) {
        const product = this.products.get(productId);
        if (!product) {
            this.showNotification('Produit non trouvé', 'error');
            return false;
        }

        // Vérification du stock (utilise maintenant les données du cache)
        const stockQuantity = product.stock_quantity || product.quantity || product.stock || 0;
        if (this.requireStrictStock && stockQuantity <= 0) {
            this.showNotification('Produit en rupture de stock', 'error');
            return false;
        }

        // Si le produit est déjà dans le panier
        if (this.saleItems.has(productId)) {
            const currentItem = this.saleItems.get(productId);
            const newQuantity = currentItem.quantity + quantity;

            if (this.requireStrictStock && newQuantity > stockQuantity) {
                this.showNotification('Stock insuffisant', 'warning');
                return false;
            }
            
            this.updateItemQuantity(productId, newQuantity);
        } else {
            // Nouveau produit
            if (this.requireStrictStock && quantity > stockQuantity) {
                this.showNotification('Stock insuffisant', 'warning');
                return false;
            }

            const cartItem = {
                id: productId,
                name: product.name,
                code: product.code || product.barcode || '',
                price: parseFloat(product.selling_price || product.unit_price || product.price || 0),
                quantity: quantity,
                stock: parseInt(stockQuantity)
            };

            this.saleItems.set(productId, cartItem);
            this.addRowToTable(cartItem);
        }

        // Nettoyer la recherche
        const searchInput = document.getElementById('product-search');
        if (searchInput) searchInput.value = '';
        this.hideSearchResults();

        this.updateDisplay();
        this.showNotification(`${product.name} ajouté`, 'success');
        return true;
    }

    addRowToTable(item) {
        const tbody = document.getElementById('pos-items-tbody');
        const noItemsRow = document.getElementById('no-items-row');

        if (noItemsRow) {
            noItemsRow.style.display = 'none';
        }

        const row = document.createElement('tr');
        row.id = `item-row-${item.id}`;
        row.dataset.productId = item.id;
        row.className = 'sale-item-row';

        row.innerHTML = `
            <td>
                <strong class="product-name">${item.name}</strong><br>
                <small class="text-muted product-reference">Code: ${item.code || 'N/A'}</small>
            </td>
            <td>
                <input type="number" class="form-control product-price" 
                       value="${item.price}" min="0" step="0.01" 
                       data-product-id="${item.id}">
            </td>
            <td>
                <div class="input-group input-group-sm">
                    <button class="btn btn-outline-secondary btn-sm qty-decrease" 
                            type="button" data-product-id="${item.id}">
                        <i class="bi bi-dash"></i>
                    </button>
                    <input type="number" class="form-control form-control-sm text-center product-quantity" 
                           value="${item.quantity}" min="1" max="${item.stock}"
                           data-product-id="${item.id}">
                    <button class="btn btn-outline-secondary btn-sm qty-increase" 
                            type="button" data-product-id="${item.id}">
                        <i class="bi bi-plus"></i>
                    </button>
                </div>
            </td>
            <td class="stock-info">
                <span class="badge ${item.stock > 0 ? 'bg-success' : 'bg-danger'} stock-quantity">
                    ${item.stock}
                </span>
            </td>
            <td class="line-total font-weight-bold" id="total-${item.id}">
                ${this.formatPrice(item.price * item.quantity)}
            </td>
            <td>
                <button type="button" class="btn btn-sm btn-outline-danger remove-item" 
                        data-product-id="${item.id}">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        `;

        tbody.appendChild(row);
    }

    updateItemQuantity(productId, newQuantity) {
        newQuantity = parseInt(newQuantity) || 1;
        const item = this.saleItems.get(productId);
        
        if (!item) return false;

        if (newQuantity < 1) {
            newQuantity = 1;
        } else if (this.requireStrictStock && newQuantity > item.stock) {
            newQuantity = item.stock;
            this.showNotification('Quantité limitée au stock disponible', 'warning');
        }

        item.quantity = newQuantity;
        this.saleItems.set(productId, item);

        // Mettre à jour l'affichage DOM
        this.syncQuantityToDOM(productId, newQuantity);
        this.updateRowTotal(productId);
        this.updateTotals();
        
        return true;
    }

    updateItemPrice(productId, newPrice) {
        newPrice = parseFloat(newPrice) || 0;
        const item = this.saleItems.get(productId);
        
        if (!item) return false;

        if (newPrice < 0) newPrice = 0;

        item.price = newPrice;
        this.saleItems.set(productId, item);

        this.updateRowTotal(productId);
        this.updateTotals();
        
        return true;
    }

    adjustQuantity(productId, change) {
        const item = this.saleItems.get(productId);
        if (!item) return;

        const newQuantity = Math.max(1, item.quantity + change);
        this.updateItemQuantity(productId, newQuantity);
    }

    removeItem(productId) {
        const item = this.saleItems.get(productId);
        if (!item) return;

        if (confirm(`Supprimer ${item.name} du panier ?`)) {
            this.saleItems.delete(productId);
            
            const row = document.getElementById(`item-row-${productId}`);
            if (row) {
                row.remove();
            }

            this.updateDisplay();
            this.showNotification('Article supprimé', 'info');
        }
    }

    // === CALCULS ET AFFICHAGE ===

    updateDisplay() {
        this.updateNoItemsDisplay();
        this.updateTotals();
    }

    updateNoItemsDisplay() {
        const noItemsRow = document.getElementById('no-items-row');
        if (noItemsRow) {
            noItemsRow.style.display = this.saleItems.size === 0 ? '' : 'none';
        }
    }

    updateTotals() {
        let subtotal = 0;

        this.saleItems.forEach(item => {
            subtotal += item.price * item.quantity;
        });

        // Calcul de la remise
        const discountInput = document.getElementById('pos-discount');
        const discountTypeSelect = document.getElementById('pos-discount-type');
        const discountValue = discountInput ? parseFloat(discountInput.value) || 0 : 0;
        const discountType = discountTypeSelect ? discountTypeSelect.value : 'fixed';
        
        let discountAmount = 0;
        if (discountType === 'percentage') {
            discountAmount = subtotal * (discountValue / 100);
        } else { // fixed
            discountAmount = discountValue;
        }

        // S'assurer que la remise ne dépasse pas le sous-total et n'est pas négative
        if (discountAmount > subtotal) discountAmount = subtotal;
        if (discountAmount < 0) {
            discountAmount = 0;
            if(discountInput) discountInput.value = 0;
        }

        const subtotalAfterDiscount = subtotal - discountAmount;

        const applyTaxCheckbox = document.getElementById('apply-tax');
        const applyTax = applyTaxCheckbox ? applyTaxCheckbox.checked : true;

        const taxAmount = applyTax ? (subtotalAfterDiscount * this.taxRate) : 0;
        const total = subtotalAfterDiscount + taxAmount;

        // Mise à jour de l'affichage
        const subtotalEl = document.getElementById('pos-subtotal');
        const discountAmountEl = document.getElementById('pos-discount-amount');
        const discountDisplayRowEl = document.getElementById('pos-discount-display-row');
        const taxEl = document.getElementById('pos-tax');
        const taxRow = taxEl ? taxEl.closest('tr') : null;
        const totalEl = document.getElementById('pos-total');

        if (subtotalEl) subtotalEl.textContent = this.formatPrice(subtotal);
        if (discountAmountEl && discountDisplayRowEl) {
            discountAmountEl.textContent = `-${this.formatPrice(discountAmount)}`;
            discountDisplayRowEl.style.display = discountAmount > 0 ? '' : 'none';
        }
        if (taxEl && taxRow) {
            taxEl.textContent = this.formatPrice(taxAmount);
            taxRow.style.display = applyTax ? '' : 'none';
        }
        if (totalEl) totalEl.textContent = this.formatPrice(total);
    }

    updateRowTotal(productId) {
        const item = this.saleItems.get(productId);
        if (!item) return;

        const total = item.price * item.quantity;
        const totalCell = document.getElementById(`total-${productId}`);
        
        if (totalCell) {
            totalCell.textContent = this.formatPrice(total);
        }
    }

    syncQuantityToDOM(productId, quantity) {
        const quantityInput = document.querySelector(`[data-product-id="${productId}"].product-quantity`);
        if (quantityInput && quantityInput.value != quantity) {
            quantityInput.value = quantity;
        }
    }

    // === UTILITAIRES ===

    formatPrice(price) {
        return new Intl.NumberFormat('fr-FR', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        }).format(price) + ' FCFA';
    }

    initKeyboardShortcuts() {
        document.addEventListener('keydown', (e) => {
            if (e.target.tagName === 'INPUT' && e.target.id !== 'product-search') return;

            switch(e.key) {
                case 'F3':
                    e.preventDefault();
                    this.focusSearch();
                    break;
                case 'F4':
                    e.preventDefault();
                    this.focusSearch();
                    break;
                case 'F12':
                    e.preventDefault();
                    this.finalizeSale();
                    break;
            }

            if (e.ctrlKey) {
                switch(e.key.toLowerCase()) {
                    case 's':
                        e.preventDefault();
                        this.saveDraftPOS();
                        break;
                    case 'd':
                        e.preventDefault();
                        this.clearAllItemsPOS();
                        break;
                }
            }
        });
    }

    focusSearch() {
        const searchInput = document.getElementById('product-search');
        if (searchInput) {
            searchInput.focus();
            searchInput.select();
        }
    }

    // === ACTIONS POS ===

    saveDraftPOS() {
        if (this.saleItems.size === 0) {
            this.showNotification('Aucun article à sauvegarder', 'warning');
            return;
        }

        try {
            const subtotal = Array.from(this.saleItems.values()).reduce((sum, item) => sum + (item.price * item.quantity), 0);

            const draft = {
                items: Array.from(this.saleItems.values()),
                customer_id: document.querySelector('[name="customer_id"]')?.value,
                payment_method: document.querySelector('[name="payment_method"]:checked')?.value,
                timestamp: new Date().toISOString(),
                subtotal: subtotal
            };

            // Utiliser localStorage pour une liste de sauvegardes persistantes
            let drafts = JSON.parse(localStorage.getItem('posDrafts') || '[]');
            
            // Ajouter un identifiant unique basé sur le timestamp
            draft.id = Date.now();
            
            drafts.push(draft);
            
            // Limiter à 5 brouillons pour ne pas surcharger le localStorage
            if (drafts.length > 5) drafts.shift();
            
            localStorage.setItem('posDrafts', JSON.stringify(drafts));
            this.showNotification('Brouillon sauvegardé', 'success');
        } catch (error) {
            this.showNotification('Erreur lors de la sauvegarde', 'error');
        }
    }

    clearAllItemsPOS(force = false) {
        if (this.saleItems.size === 0) {
            this.showNotification('Le panier est déjà vide', 'info');
            return;
        }
        
        if (force || confirm('Vider tout le panier ? Cette action est irréversible.')) {
            this.saleItems.clear();
            
            const tbody = document.getElementById('pos-items-tbody');
            if (tbody) {
                tbody.innerHTML = `
                    <tr id="no-items-row" class="text-center text-muted">
                        <td colspan="6">
                            <i class="bi bi-basket"></i>
                            Aucun produit ajouté. Utilisez la recherche ci-dessus.
                        </td>
                    </tr>
                `;
            }

            this.updateDisplay();
            this.showNotification('Panier vidé', 'info');
        }
    }

    finalizeSale() {
        if (!this.validateSale()) {
            return false;
        }

        // Préparer les données pour soumission
        this.prepareSaleData();

        const form = document.getElementById('sale-form');
        if (form) {
            // Confirmation
            const itemCount = Array.from(this.saleItems.values())
                .reduce((sum, item) => sum + item.quantity, 0);
            
            if (confirm(`Finaliser la vente avec ${itemCount} article(s) ?`)) {
                form.submit();
            }
        } else {
            this.showNotification('Formulaire non trouvé', 'error');
        }
    }

    validateSale() {
        if (this.saleItems.size === 0) {
            this.showNotification('Veuillez ajouter au moins un produit', 'error');
            return false;
        }

        let errors = [];
        
        this.saleItems.forEach(item => {
            if (this.requireStrictStock && item.quantity > item.stock) {
                errors.push(`${item.name}: stock insuffisant`);
            }
            if (item.price <= 0) {
                errors.push(`${item.name}: prix invalide`);
            }
        });

        if (errors.length > 0) {
            this.showNotification('Erreurs: ' + errors.join(', '), 'error');
            return false;
        }

        return true;
    }

    prepareSaleData() {
        // Créer les champs cachés pour soumettre les données
        const form = document.getElementById('sale-form');
        if (!form) return;

        // Supprimer les anciens champs items et totaux générés dynamiquement
        form.querySelectorAll('input[name^="items["]').forEach(input => input.remove());
        form.querySelectorAll('input[name$="_amount"], input[name="discount_type"], input[name="tax_rate"]').forEach(input => input.remove());

        // Ajouter les nouveaux items
        let index = 0;
        this.saleItems.forEach(item => {
            this.addHiddenInput(form, `items[${index}][product_id]`, item.id);
            this.addHiddenInput(form, `items[${index}][quantity]`, item.quantity);
            this.addHiddenInput(form, `items[${index}][unit_price]`, item.price);
            this.addHiddenInput(form, `items[${index}][total_price]`, item.price * item.quantity);
            index++;
        });

        // Totaux
        let subtotal = 0;
        this.saleItems.forEach(item => subtotal += item.price * item.quantity);

        // Calcul de la remise
        const discountInput = document.getElementById('pos-discount');
        const discountTypeSelect = document.getElementById('pos-discount-type');
        const discountValue = discountInput ? parseFloat(discountInput.value) || 0 : 0;
        const discountType = discountTypeSelect ? discountTypeSelect.value : 'fixed';
        
        let discountAmount = 0;
        if (discountType === 'percentage') {
            discountAmount = subtotal * (discountValue / 100);
        } else { // fixed
            discountAmount = discountValue;
        }
        if (discountAmount > subtotal) discountAmount = subtotal;
        if (discountAmount < 0) discountAmount = 0;

        const subtotalAfterDiscount = subtotal - discountAmount;

        const applyTaxCheckbox = document.getElementById('apply-tax');
        const applyTax = applyTaxCheckbox ? applyTaxCheckbox.checked : true;
        const taxAmount = applyTax ? (subtotalAfterDiscount * this.taxRate) : 0;
        const total = subtotalAfterDiscount + taxAmount;

        // Ajouter les totaux calculés
        this.addHiddenInput(form, 'subtotal_amount', subtotal.toFixed(2));
        this.addHiddenInput(form, 'tax_amount', taxAmount.toFixed(2));
        this.addHiddenInput(form, 'total_amount', total.toFixed(2));
        this.addHiddenInput(form, 'discount_amount', discountAmount.toFixed(2));
        this.addHiddenInput(form, 'discount_type', discountType);
        this.addHiddenInput(form, 'tax_rate', (this.taxRate * 100).toFixed(2));

        // S'assurer que la date de vente est présente
        const saleDateInput = document.getElementById('sale_date');
        if (saleDateInput && saleDateInput.value) {
            // La date est déjà dans le formulaire avec le bon name, pas besoin de la dupliquer
            console.log('Date de vente incluse:', saleDateInput.value);
        } else {
            // Fallback: ajouter la date du jour si pas de date sélectionnée
            this.addHiddenInput(form, 'sale_date', new Date().toISOString().split('T')[0]);
        }
    }

    /**
     * Charge un brouillon spécifique par son ID
     * @param {number} draftId - L'ID du brouillon à charger
     */
    async loadDraftById(draftId) {
        try {
            let drafts = JSON.parse(localStorage.getItem('posDrafts') || '[]');
            const draftToLoad = drafts.find(d => d.id === draftId);

            if (!draftToLoad) {
                this.showNotification('Brouillon non trouvé.', 'error');
                return;
            }

            // Vider le panier actuel
            this.clearAllItemsPOS(true); // Vider sans confirmation

            // Charger les items du brouillon - avec récupération de produits si nécessaire
            for (const item of draftToLoad.items) {
                // Vérifier si le produit est en cache
                if (!this.products.has(item.id)) {
                    // Essayer de récupérer le produit via l'API
                    await this.fetchProductById(item.id);
                }
                
                // Si le produit est maintenant disponible, l'ajouter
                if (this.products.has(item.id)) {
                    this.addProductToCart(item.id, item.quantity);
                    // Mettre à jour le prix si différent
                    if (item.price !== this.saleItems.get(item.id)?.price) {
                        this.updateItemPrice(item.id, item.price);
                    }
                } else {
                    // Créer un produit temporaire à partir des données du brouillon
                    const tempProduct = {
                        id: item.id,
                        name: item.name,
                        code: item.code || '',
                        selling_price: item.price,
                        stock_quantity: item.stock || 0
                    };
                    this.products.set(item.id, tempProduct);
                    this.addProductToCart(item.id, item.quantity);
                }
            }

            // Restaurer les autres champs
            const customerSelect = document.querySelector('[name="customer_id"]');
            if (customerSelect) customerSelect.value = draftToLoad.customer_id || '';
            
            const paymentMethod = document.querySelector(`[name="payment_method"][value="${draftToLoad.payment_method || 'cash'}"]`);
            if (paymentMethod) paymentMethod.checked = true;

            this.updateDisplay();
            this.showNotification('Brouillon restauré.', 'success');

        } catch (error) {
            console.error('Erreur chargement brouillon:', error);
            this.showNotification('Erreur lors de la restauration du brouillon.', 'error');
        }
    }

    /**
     * Récupère un produit par son ID via l'API
     * @param {number} productId - L'ID du produit à récupérer
     */
    async fetchProductById(productId) {
        try {
            const searchUrl = document.getElementById('sale-form')?.dataset.searchUrl;
            if (!searchUrl) return false;

            const response = await fetch(`${searchUrl}?product_id=${productId}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });

            if (response.ok) {
                const products = await response.json();
                if (products.length > 0) {
                    this.cacheProducts(products);
                    return true;
                }
            }
        } catch (error) {
            console.error('Erreur récupération produit:', error);
        }
        return false;
    }

    /**
     * Charge un panier à partir d'un objet de données (ex: devis)
     * @param {object} data - Les données du panier à charger
     */
    async loadCartFromData(data) {
        if (!data || !Array.isArray(data.items)) {
            this.showNotification('Données invalides pour le chargement.', 'error');
            return;
        }

        try {
            // Vider le panier actuel
            this.clearAllItemsPOS(true); // true pour éviter la confirmation

            // Charger les items
            for (const item of data.items) {
                // Créer un objet produit temporaire si nécessaire
                if (!this.products.has(item.id)) {
                    const tempProduct = {
                        id: item.id,
                        name: item.name,
                        code: item.code || '',
                        selling_price: item.price,
                        stock_quantity: item.stock || item.quantity || 999 // Stock par défaut si non spécifié
                    };
                    this.products.set(item.id, tempProduct);
                }
                
                this.addProductToCart(item.id, item.quantity);
                this.updateItemPrice(item.id, item.price);
            }

            // Restaurer le client
            const customerSelect = document.querySelector('[name="customer_id"]');
            if (customerSelect) customerSelect.value = data.customer_id || '';

            this.updateDisplay();
            this.showNotification('Données chargées dans le panier.', 'success');
        } catch (error) {
            console.error('Erreur chargement depuis données:', error);
            this.showNotification('Erreur lors du chargement des données.', 'error');
        }
    }

    /**
     * Supprime un brouillon par son ID
     * @param {number} draftId - L'ID du brouillon à supprimer
     */
    deleteDraftById(draftId) {
        try {
            let drafts = JSON.parse(localStorage.getItem('posDrafts') || '[]');
            const updatedDrafts = drafts.filter(d => d.id !== draftId);
            localStorage.setItem('posDrafts', JSON.stringify(updatedDrafts));
            this.showNotification('Brouillon supprimé.', 'info');
            return true;
        } catch (error) {
            console.error('Erreur suppression brouillon:', error);
            this.showNotification('Erreur lors de la suppression.', 'error');
            return false;
        }
    }

    /**
     * Obtient le nom du client par ID
     * @param {number} customerId - L'ID du client
     * @returns {string} - Le nom du client ou 'Vente anonyme'
     */
    getCustomerName(customerId) {
        if (!customerId) return 'Vente anonyme';
        const customer = this.customers.get(parseInt(customerId));
        return customer ? customer.name : 'Client inconnu';
    }

    addHiddenInput(form, name, value) {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = name;
        input.value = value;
        form.appendChild(input);
    }

    showNotification(message, type = 'info') {
        // Créer le conteneur s'il n'existe pas
        let container = document.getElementById('notifications-container');
        if (!container) {
            container = document.createElement('div');
            container.id = 'notifications-container';
            container.style.cssText = 'position: fixed; top: 20px; right: 20px; z-index: 9999;';
            document.body.appendChild(container);
        }

        const alertClass = type === 'error' ? 'danger' : type;
        const notification = document.createElement('div');
        notification.className = `alert alert-${alertClass} alert-dismissible fade show`;
        notification.innerHTML = `
            ${message}
            <button type="button" class="btn-close" onclick="this.parentElement.remove()"></button>
        `;

        container.appendChild(notification);

        setTimeout(() => {
            if (notification.parentElement) {
                notification.remove();
            }
        }, 3000);
    }
}

// Fonctions globales pour compatibilité
window.adjustQuantity = function(productId, change) {
    if (window.posManager) {
        window.posManager.adjustQuantity(parseInt(productId), change);
    }
};

window.removeItem = function(productId) {
    if (window.posManager) {
        window.posManager.removeItem(parseInt(productId));
    }
};

// Initialisation automatique
document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById('sale-form') || document.getElementById('pos-items-table')) {
        window.posManager = new POSManager();
        console.log('POSManager initialisé');
    }
});

// Export
if (typeof module !== 'undefined' && module.exports) {
    module.exports = POSManager;
}
window.POSManager = POSManager;