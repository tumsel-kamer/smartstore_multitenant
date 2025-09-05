/**
 * Gestionnaire spécialisé pour le Point de Vente (POS)
 * Hérite de BaseManager et ajoute les fonctionnalités spécifiques au POS :
 * - Gestion temps réel du stock
 * - Interface optimisée pour la rapidité
 * - Raccourcis clavier
 * - Validation stricte du stock
 */
class POSManager extends BaseManager {
    constructor() {
        super();
        
        this.saleItems = new Map(); // Articles dans le panier
        this.nextRowIndex = 0;
        this.isEditMode = false;
        this.currentCustomer = null;
        
        // Configuration POS spécifique
        this.enableBarcode = true;
        this.requireStrictStock = true; // Validation stricte du stock
        this.autoSaveInterval = 30000; // Sauvegarde auto toutes les 30s
        
        this.initPOS();
    }

    initPOS() {
        console.log('Initialisation du POS Manager');
        
        this.isEditMode = document.querySelector('input[name="_method"][value="PUT"]') !== null;
        
        if (this.isEditMode) {
            this.loadExistingItems();
        }
        
        this.bindPOSEvents();
        this.initKeyboardShortcuts();
        this.startAutoSave();
        this.updateDisplay();
        
        console.log('POS Manager initialisé', {
            mode: this.isEditMode ? 'edition' : 'creation',
            items: this.saleItems.size,
            strictStock: this.requireStrictStock
        });
    }

    bindPOSEvents() {
        // Recherche produits avec debounce
        const searchInput = document.getElementById('product-search');
        if (searchInput) {
            const debouncedSearch = this.debounce((query) => {
                if (query.length >= 2) {
                    this.searchProducts(query, '/sales/search-products');
                } else {
                    this.hideSearchResults();
                }
            }, 300);

            searchInput.addEventListener('input', (e) => {
                debouncedSearch(e.target.value.trim());
            });
        }

        // Délégation d'événements POS
        document.addEventListener('click', (e) => this.handlePOSClick(e));
        document.addEventListener('input', (e) => this.handlePOSInput(e));
        document.addEventListener('change', (e) => this.handlePOSChange(e));

        // Scanner code-barres (simulation)
        if (this.enableBarcode) {
            this.initBarcodeScanner();
        }

        // Validation formulaire
        const form = document.getElementById('sale-form');
        if (form) {
            form.addEventListener('submit', (e) => {
                if (!this.validatePOSForm()) {
                    e.preventDefault();
                }
            });
        }
    }

    handlePOSClick(e) {
        // Sélection produit depuis recherche
        if (e.target.closest('.product-search-result')) {
            const resultItem = e.target.closest('.product-search-result');
            this.addProductFromSearch(resultItem);
            return;
        }
        
        // Boutons quantité avec validation stock stricte
        if (e.target.closest('.qty-increase')) {
            const button = e.target.closest('.qty-increase');
            const productId = parseInt(button.dataset.productId);
            if (productId) {
                this.adjustQuantityPOS(productId, 1);
            }
            return;
        }
        
        if (e.target.closest('.qty-decrease')) {
            const button = e.target.closest('.qty-decrease');
            const productId = parseInt(button.dataset.productId);
            if (productId) {
                this.adjustQuantityPOS(productId, -1);
            }
            return;
        }
        
        // Suppression article
        if (e.target.closest('.remove-item')) {
            const button = e.target.closest('.remove-item');
            const productId = parseInt(button.dataset.productId);
            if (productId) {
                this.removeItemPOS(productId);
            }
            return;
        }
        
        // Nouvelle ligne
        if (e.target.closest('#add-sale-item')) {
            this.addNewRowPOS();
            return;
        }
        
        // Fermer recherche
        if (!e.target.closest('#product-search-container')) {
            this.hideSearchResults();
        }
    }

    handlePOSInput(e) {
        if (e.target.matches('.quantity-input, .quantity')) {
            const productId = parseInt(e.target.dataset.productId);
            const newQuantity = parseInt(e.target.value) || 1;
            
            if (productId && this.saleItems.has(productId)) {
                this.updateItemQuantityPOS(productId, newQuantity);
            }
            return;
        }
        
        if (e.target.matches('.price-input, .sale-price')) {
            const productId = parseInt(e.target.dataset.productId);
            const newPrice = parseFloat(e.target.value) || 0;
            
            if (productId && this.saleItems.has(productId)) {
                this.updateItemPricePOS(productId, newPrice);
            }
            return;
        }
    }

    handlePOSChange(e) {
        if (e.target.matches('.product-select')) {
            this.handleProductSelectPOS(e.target);
        }
    }

    // ===== GESTION PRODUITS POS =====

    addProductFromSearch(resultItem) {
        const productData = {
            id: parseInt(resultItem.dataset.id),
            name: resultItem.dataset.name,
            code: resultItem.dataset.code,
            price: parseFloat(resultItem.dataset.sellingPrice),
            stock_quantity: parseInt(resultItem.dataset.stockQuantity),
            quantity: 1
        };

        this.addOrUpdateProductPOS(productData);

        // Nettoyer recherche
        const searchInput = document.getElementById('product-search');
        if (searchInput) {
            searchInput.value = '';
        }
        this.hideSearchResults();
    }

    addOrUpdateProductPOS(productData) {
        // Validation stock stricte POS
        if (this.requireStrictStock && productData.stock_quantity <= 0) {
            this.showNotification('Produit en rupture de stock', 'error');
            return false;
        }

        if (this.saleItems.has(productData.id)) {
            // Produit existant
            const existingItem = this.saleItems.get(productData.id);
            const newQuantity = existingItem.quantity + productData.quantity;
            
            if (this.requireStrictStock && newQuantity > productData.stock_quantity) {
                this.showNotification('Stock insuffisant pour augmenter la quantité', 'error');
                return false;
            }

            this.updateItemQuantityPOS(productData.id, newQuantity);
            this.showNotification(`Quantité mise à jour pour ${productData.name}`, 'info');
        } else {
            // Nouveau produit
            const emptyRow = this.findEmptyRow();
            if (emptyRow) {
                this.fillEmptyRowPOS(emptyRow, productData);
            } else {
                this.createNewRowForProductPOS(productData);
            }

            this.saleItems.set(productData.id, productData);
            this.updateDisplay();
            this.showNotification(`${productData.name} ajouté`, 'success');
        }
        
        return true;
    }

    updateItemQuantityPOS(productId, newQuantity) {
        const item = this.saleItems.get(productId);
        if (!item) return false;

        // Validation stricte POS
        if (newQuantity < 1) {
            newQuantity = 1;
        } else if (this.requireStrictStock && newQuantity > item.stock_quantity) {
            newQuantity = item.stock_quantity;
            this.showNotification(`Quantité limitée au stock disponible (${item.stock_quantity})`, 'warning');
        }

        item.quantity = newQuantity;
        this.saleItems.set(productId, item);

        this.syncQuantityToDOM(productId, newQuantity);
        this.updateRowTotalByProductId(productId);
        this.updateTotals();
        
        return true;
    }

    adjustQuantityPOS(productId, change) {
        const item = this.saleItems.get(productId);
        if (!item) return;

        const newQuantity = Math.max(1, item.quantity + change);
        this.updateItemQuantityPOS(productId, newQuantity);
    }

    removeItemPOS(productId) {
        const item = this.saleItems.get(productId);
        if (!item) return;

        // Confirmation pour POS
        if (!confirm(`Supprimer ${item.name} du panier ?`)) {
            return;
        }

        this.saleItems.delete(productId);
        
        const row = this.findRowByProductId(productId);
        if (row) {
            this.clearRowData(row, item.rowIndex);
        }

        this.updateDisplay();
        this.showNotification('Article supprimé', 'info');
    }

    // ===== VALIDATION POS STRICTE =====

    validatePOSForm() {
        let hasValidItems = false;
        let stockErrors = [];
        
        document.querySelectorAll('.sale-item-row').forEach(row => {
            const productSelect = row.querySelector('.product-select');
            const quantityInput = row.querySelector('.quantity, .quantity-input');
            
            if (productSelect?.value && quantityInput?.value) {
                const productId = parseInt(productSelect.value);
                const quantity = parseInt(quantityInput.value);
                const item = this.saleItems.get(productId);
                
                if (item && quantity > 0) {
                    hasValidItems = true;
                    
                    // Vérification stricte du stock pour POS
                    if (this.requireStrictStock && quantity > item.stock_quantity) {
                        stockErrors.push(`${item.name}: stock insuffisant (${item.stock_quantity} disponible)`);
                    }
                }
            }
        });

        if (!hasValidItems) {
            this.showNotification('Veuillez ajouter au moins un produit', 'error');
            return false;
        }

        if (stockErrors.length > 0) {
            this.showNotification(`Erreurs de stock: ${stockErrors.join(', ')}`, 'error');
            return false;
        }

        return true;
    }

    // ===== RACCOURCIS CLAVIER POS =====

    initKeyboardShortcuts() {
        document.addEventListener('keydown', (e) => {
            // Ignorer si dans un champ de saisie
            if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA' || e.target.tagName === 'SELECT') {
                return;
            }

            if (e.ctrlKey || e.metaKey) {
                switch(e.key.toLowerCase()) {
                    case 'f': // Ctrl+F : Recherche
                        e.preventDefault();
                        this.focusSearch();
                        break;
                        
                    case 's': // Ctrl+S : Sauvegarder
                        e.preventDefault();
                        this.saveDraftPOS();
                        break;
                        
                    case 'n': // Ctrl+N : Nouvelle ligne
                        e.preventDefault();
                        this.addNewRowPOS();
                        break;
                        
                    case 'd': // Ctrl+D : Vider panier
                        e.preventDefault();
                        this.clearAllItemsPOS();
                        break;

                    case 'p': // Ctrl+P : Finaliser vente
                        e.preventDefault();
                        this.finalizeSale();
                        break;
                }
            }

            // Touches rapides sans Ctrl
            switch(e.key) {
                case 'F2': // F2 : Client
                    e.preventDefault();
                    this.focusCustomerField();
                    break;
                    
                case 'F3': // F3 : Nouveau produit
                    e.preventDefault();
                    this.addNewRowPOS();
                    break;
                    
                case 'F4': // F4 : Recherche
                    e.preventDefault();
                    this.focusSearch();
                    break;

                case 'F12': // F12 : Finaliser
                    e.preventDefault();
                    this.finalizeSale();
                    break;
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

    focusCustomerField() {
        const customerField = document.getElementById('customer_id');
        if (customerField) {
            customerField.focus();
        }
    }

    // ===== SCANNER CODE-BARRES (SIMULATION) =====

    initBarcodeScanner() {
        let barcodeBuffer = '';
        let barcodeTimeout = null;

        document.addEventListener('keypress', (e) => {
            // Détecter saisie rapide (potentiel code-barres)
            if (e.target.tagName !== 'INPUT' && e.target.tagName !== 'TEXTAREA') {
                barcodeBuffer += e.key;
                
                clearTimeout(barcodeTimeout);
                barcodeTimeout = setTimeout(() => {
                    if (barcodeBuffer.length >= 8) { // Code-barres minimum 8 caractères
                        this.processBarcodeInput(barcodeBuffer.trim());
                    }
                    barcodeBuffer = '';
                }, 100);
            }
        });
    }

    async processBarcodeInput(barcode) {
        console.log('Code-barres détecté:', barcode);
        
        try {
            // Rechercher produit par code-barres
            const response = await fetch(`/sales/search-products?barcode=${encodeURIComponent(barcode)}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });

            if (response.ok) {
                const products = await response.json();
                if (products.length > 0) {
                    const product = products[0];
                    this.addOrUpdateProductPOS({
                        id: product.id,
                        name: product.name,
                        code: product.code,
                        price: product.selling_price,
                        stock_quantity: product.stock_quantity,
                        quantity: 1
                    });
                } else {
                    this.showNotification('Produit non trouvé pour ce code-barres', 'warning');
                }
            }
        } catch (error) {
            this.handleError(error, 'Lecture code-barres');
        }
    }

    // ===== SAUVEGARDE AUTO POS =====

    startAutoSave() {
        if (this.autoSaveInterval > 0) {
            setInterval(() => {
                this.autoSaveDraft();
            }, this.autoSaveInterval);
        }
    }

    autoSaveDraft() {
        if (this.saleItems.size > 0) {
            try {
                const draftData = {
                    items: Array.from(this.saleItems.values()),
                    customer_id: document.querySelector('[name="customer_id"]')?.value,
                    notes: document.querySelector('[name="notes"]')?.value,
                    timestamp: new Date().toISOString()
                };

                sessionStorage.setItem('posDraft', JSON.stringify(draftData));
                console.log('Brouillon POS sauvegardé automatiquement');
            } catch (error) {
                console.error('Erreur sauvegarde auto:', error);
            }
        }
    }

    saveDraftPOS() {
        if (this.saleItems.size === 0) {
            this.showNotification('Aucun article à sauvegarder', 'warning');
            return;
        }

        try {
            this.autoSaveDraft();
            this.showNotification('Brouillon sauvegardé', 'success');
        } catch (error) {
            this.handleError(error, 'Sauvegarde brouillon');
        }
    }

    // ===== MÉTHODES UTILITAIRES POS =====

    clearAllItemsPOS() {
        if (this.saleItems.size === 0) {
            this.showNotification('Le panier est déjà vide', 'info');
            return;
        }

        if (confirm('Vider tout le panier ? Cette action est irréversible.')) {
            this.saleItems.clear();
            
            document.querySelectorAll('.sale-item-row').forEach((row, index) => {
                this.clearRowData(row, index);
            });
            
            this.updateDisplay();
            this.showNotification('Panier vidé', 'info');
            
            // Supprimer le brouillon
            sessionStorage.removeItem('posDraft');
        }
    }

    finalizeSale() {
        if (!this.validatePOSForm()) {
            return;
        }

        const form = document.getElementById('sale-form');
        if (form) {
            // Confirmation finale
            const totalItems = Array.from(this.saleItems.values()).reduce((sum, item) => sum + item.quantity, 0);
            const message = `Finaliser la vente avec ${totalItems} article(s) ?`;
            
            if (confirm(message)) {
                form.submit();
            }
        }
    }

    // ===== IMPLÉMENTATION DES MÉTHODES DE BASE =====

    updateTotals() {
        let subtotal = 0;
        let totalDiscount = 0;

        document.querySelectorAll('.sale-item-row').forEach(row => {
            const productSelect = row.querySelector('.product-select');
            const salePriceInput = row.querySelector('.sale-price, .price-input');
            const quantityInput = row.querySelector('.quantity, .quantity-input');
            const discountInput = row.querySelector('.discount');

            if (productSelect?.value && salePriceInput && quantityInput) {
                const salePrice = parseFloat(salePriceInput.value) || 0;
                const quantity = parseInt(quantityInput.value) || 0;
                const discount = parseFloat(discountInput?.value) || 0;
                
                const itemSubtotal = salePrice * quantity;
                const itemDiscountAmount = itemSubtotal * (discount / 100);
                
                subtotal += itemSubtotal;
                totalDiscount += itemDiscountAmount;
            }
        });

        const subtotalAfterDiscount = subtotal - totalDiscount;
        const taxAmount = this.calculateTax(subtotalAfterDiscount);
        const grandTotal = subtotalAfterDiscount + taxAmount;

        this.updateSummaryDisplay(subtotal, totalDiscount, taxAmount, grandTotal);
    }

    updateSummaryDisplay(subtotal, discount, tax, total) {
        const elements = {
            subtotal: document.getElementById('subtotal-display') || document.getElementById('grand-total'),
            discount: document.getElementById('discount-display'),
            tax: document.getElementById('tax-display'),
            total: document.getElementById('grand-total-display') || document.getElementById('grand-total')
        };

        if (elements.subtotal) {
            elements.subtotal.textContent = this.formatPrice(subtotal) + ' FCFA';
        }
        if (elements.discount) {
            elements.discount.textContent = this.formatPrice(discount) + ' FCFA';
        }
        if (elements.tax) {
            elements.tax.textContent = this.formatPrice(tax) + ' FCFA';
        }
        if (elements.total) {
            elements.total.textContent = this.formatPrice(total) + ' FCFA';
        }

        // Champs cachés
        const hiddenInputs = {
            subtotal: document.getElementById('subtotal-input'),
            discount: document.getElementById('discount-input'),
            tax: document.getElementById('tax-input'),
            total: document.getElementById('total-input')
        };

        if (hiddenInputs.subtotal) hiddenInputs.subtotal.value = subtotal.toFixed(2);
        if (hiddenInputs.discount) hiddenInputs.discount.value = discount.toFixed(2);
        if (hiddenInputs.tax) hiddenInputs.tax.value = tax.toFixed(2);
        if (hiddenInputs.total) hiddenInputs.total.value = total.toFixed(2);
    }

    // ===== MÉTHODES HÉRITÉES ET ADAPTÉES =====

    loadExistingItems() {
        document.querySelectorAll('.sale-item-row').forEach((row, index) => {
            const productSelect = row.querySelector('.product-select');
            const quantityInput = row.querySelector('.quantity, .quantity-input');
            const priceInput = row.querySelector('.sale-price, .price-input');
            
            if (productSelect && productSelect.value) {
                const productId = parseInt(productSelect.value);
                const selectedOption = productSelect.selectedOptions[0];
                
                const productData = {
                    id: productId,
                    name: selectedOption.textContent.split('(')[0].trim(),
                    code: selectedOption.textContent.match(/\(([^)]+)\)/)?.[1] || '',
                    price: parseFloat(priceInput?.value || selectedOption.dataset.price || 0),
                    stock_quantity: parseInt(selectedOption.dataset.stock || 0),
                    quantity: parseInt(quantityInput?.value || 1),
                    rowIndex: index
                };
                
                this.saleItems.set(productId, productData);
                this.syncRowAttributes(row, productId, index);
                this.nextRowIndex = Math.max(this.nextRowIndex, index + 1);
            }
        });
    }

    syncRowAttributes(row, productId, rowIndex) {
        const elementsToUpdate = [
            row.querySelector('.quantity, .quantity-input'),
            row.querySelector('.sale-price, .price-input'),
            row.querySelector('.remove-item'),
            ...row.querySelectorAll('.qty-increase, .qty-decrease')
        ];

        elementsToUpdate.forEach(element => {
            if (element) {
                element.dataset.productId = productId.toString();
                element.dataset.rowIndex = rowIndex.toString();
            }
        });
    }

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

    // ===== MÉTHODES UTILITAIRES SPÉCIFIQUES =====

    findEmptyRow() {
        const rows = document.querySelectorAll('.sale-item-row');
        for (const row of rows) {
            const productSelect = row.querySelector('.product-select');
            if (productSelect && !productSelect.value) {
                return row;
            }
        }
        return null;
    }

    findRowByProductId(productId) {
        return document.querySelector(`[data-product-id="${productId}"]`)?.closest('tr');
    }

    clearRowData(row, rowIndex) {
        const productSelect = row.querySelector('.product-select');
        if (productSelect) {
            productSelect.value = '';
        }

        const inputs = row.querySelectorAll('input[type="number"]');
        inputs.forEach(input => {
            if (input.classList.contains('quantity') || input.classList.contains('quantity-input')) {
                input.value = '1';
            } else {
                input.value = '0';
            }
        });

        this.syncRowAttributes(row, 0, rowIndex);

        const stockBadge = row.querySelector('.stock-badge');
        if (stockBadge) {
            stockBadge.textContent = '-';
            stockBadge.className = 'badge bg-info';
        }

        const totalSpan = row.querySelector('.total-amount, .row-total');
        if (totalSpan) {
            totalSpan.textContent = '0 FCFA';
            if (totalSpan.dataset) {
                totalSpan.dataset.total = '0';
            }
        }

        this.updateTotals();
    }

    syncQuantityToDOM(productId, quantity) {
        const quantityInput = document.querySelector(`[data-product-id="${productId}"].quantity-input, [data-product-id="${productId}"].quantity`);
        if (quantityInput) {
            quantityInput.value = quantity;
        }
    }

    updateRowTotalByProductId(productId) {
        const row = this.findRowByProductId(productId);
        if (row) {
            this.updateRowTotal(row);
        }
    }

    updateRowTotal(row) {
        const salePriceInput = row.querySelector('.sale-price, .price-input');
        const quantityInput = row.querySelector('.quantity, .quantity-input');
        const discountInput = row.querySelector('.discount');
        const totalSpan = row.querySelector('.total-amount, .row-total');

        if (!salePriceInput || !quantityInput || !totalSpan) return;

        const salePrice = parseFloat(salePriceInput.value) || 0;
        const quantity = parseInt(quantityInput.value) || 0;
        const discount = parseFloat(discountInput?.value) || 0;

        const subtotal = salePrice * quantity;
        const discountAmount = this.calculateDiscount(subtotal, discount);
        const total = subtotal - discountAmount;

        totalSpan.textContent = this.formatPrice(total) + ' FCFA';
        if (totalSpan.dataset) {
            totalSpan.dataset.total = total.toString();
        }

        this.updateTotals();
    }

    // ===== MÉTHODES PLACEHOLDER À IMPLÉMENTER =====

    addNewRowPOS() {
        // À implémenter selon le HTML spécifique
        console.log('addNewRowPOS - à implémenter');
    }

    fillEmptyRowPOS(row, productData) {
        // À implémenter selon le HTML spécifique
        console.log('fillEmptyRowPOS - à implémenter');
    }

    createNewRowForProductPOS(productData) {
        // À implémenter selon le HTML spécifique
        console.log('createNewRowForProductPOS - à implémenter');
    }

    handleProductSelectPOS(selectElement) {
        // À implémenter selon le HTML spécifique
        console.log('handleProductSelectPOS - à implémenter');
    }

    updateItemPricePOS(productId, newPrice) {
        const item = this.saleItems.get(productId);
        if (!item) return false;

        if (newPrice < 0) {
            newPrice = 0;
        }

        item.price = newPrice;
        this.saleItems.set(productId, item);

        this.updateRowTotalByProductId(productId);
        this.updateDisplay();
        
        return true;
    }
}

// ===== FONCTIONS GLOBALES POUR COMPATIBILITÉ =====

window.adjustQuantity = function(productId, change) {
    if (window.posManager) {
        window.posManager.adjustQuantityPOS(parseInt(productId), change);
    }
};

window.removeItem = function(productId) {
    if (window.posManager) {
        window.posManager.removeItemPOS(parseInt(productId));
    }
};

window.addNewRow = function() {
    if (window.posManager) {
        window.posManager.addNewRowPOS();
    }
};

// Initialisation automatique
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM chargé, initialisation du POS Manager...');
    
    if (!window.posManager && document.getElementById('sale-form')) {
        window.posManager = new POSManager();
        // Compatibilité avec l'ancien nom
        window.unifiedSalesManager = window.posManager;
        window.salesManager = window.posManager;
    }
});

// Export
if (typeof module !== 'undefined' && module.exports) {
    module.exports = POSManager;
}
window.POSManager = POSManager;