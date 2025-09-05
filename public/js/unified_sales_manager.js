/**
 * Gestionnaire unifié pour les ventes (ajout et édition)
 * Gère l'état des articles, la recherche de produits, 
 * la validation et le calcul des totaux
 * Utilise une approche basée sur l'état pour éviter les incohérences DOM
 * Améliore la maintenabilité et la lisibilité du code
 */
class UnifiedSalesManager {
    constructor() {
        this.saleItems = new Map();
        this.searchTimeout = null;
        this.nextRowIndex = 0; // Index pour les nouveaux éléments DOM
        this.taxRate = 0.20;
        this.isEditMode = false;
        
        this.init();
    }

    init() {
        console.log('Initialisation du gestionnaire de vente unifié');
        
        this.isEditMode = document.querySelector('input[name="_method"][value="PUT"]') !== null;
        
        if (this.isEditMode) {
            this.loadExistingItems();
        }
        
        this.bindEvents();
        this.updateDisplay();
        
        console.log('Gestionnaire initialisé', {
            mode: this.isEditMode ? 'edition' : 'creation',
            items: this.saleItems.size
        });
    }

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
                    rowIndex: index // Associer l'index DOM
                };
                
                this.saleItems.set(productId, productData);
                
                // Assurer la cohérence des attributs data-product-id
                this.syncRowAttributes(row, productId, index);
                
                // Mettre à jour le prochain index
                this.nextRowIndex = Math.max(this.nextRowIndex, index + 1);
            }
        });
    }

    /**
     * Synchronise tous les attributs data-product-id d'une ligne
     */
    syncRowAttributes(row, productId, rowIndex) {
        // Mettre à jour tous les éléments avec data-product-id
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

    bindEvents() {
        // Recherche de produits
        const searchInput = document.getElementById('product-search');
        if (searchInput) {
            searchInput.addEventListener('input', (e) => {
                clearTimeout(this.searchTimeout);
                const query = e.target.value.trim();
                
                if (query.length >= 2) {
                    this.searchTimeout = setTimeout(() => {
                        this.searchProducts(query);
                    }, 300);
                } else {
                    this.hideSearchResults();
                }
            });
        }

        // Délégation d'événements consolidée
        document.addEventListener('click', (e) => {
            this.handleClick(e);
        });

        document.addEventListener('input', (e) => {
            this.handleInput(e);
        });

        document.addEventListener('change', (e) => {
            this.handleChange(e);
        });

        // Validation avant soumission
        const form = document.getElementById('sale-form');
        if (form) {
            form.addEventListener('submit', (e) => {
                if (!this.validateForm()) {
                    e.preventDefault();
                }
            });
        }
    }

    handleClick(e) {
        // Sélection d'un produit dans les résultats de recherche
        if (e.target.closest('.product-search-result')) {
            const resultItem = e.target.closest('.product-search-result');
            this.addProductFromSearch(resultItem);
            return;
        }
        
        // Boutons d'ajustement de quantité
        if (e.target.closest('.qty-increase')) {
            const button = e.target.closest('.qty-increase');
            const productId = parseInt(button.dataset.productId);
            if (productId) {
                this.adjustQuantity(productId, 1);
            }
            return;
        }
        
        if (e.target.closest('.qty-decrease')) {
            const button = e.target.closest('.qty-decrease');
            const productId = parseInt(button.dataset.productId);
            if (productId) {
                this.adjustQuantity(productId, -1);
            }
            return;
        }
        
        // Suppression d'item
        if (e.target.closest('.remove-item')) {
            const button = e.target.closest('.remove-item');
            const productId = parseInt(button.dataset.productId);
            if (productId) {
                this.removeItem(productId);
            }
            return;
        }
        
        // Ajout d'une nouvelle ligne
        if (e.target.closest('#add-sale-item')) {
            this.addNewRow();
            return;
        }
        
        // Cacher les résultats de recherche
        if (!e.target.closest('#product-search-container')) {
            this.hideSearchResults();
        }
    }

    handleInput(e) {
        if (e.target.matches('.quantity-input, .quantity')) {
            const productId = parseInt(e.target.dataset.productId);
            const newQuantity = parseInt(e.target.value) || 1;
            
            if (productId && this.saleItems.has(productId)) {
                this.updateItemQuantity(productId, newQuantity);
            }
            return;
        }
        
        if (e.target.matches('.price-input, .sale-price')) {
            const productId = parseInt(e.target.dataset.productId);
            const newPrice = parseFloat(e.target.value) || 0;
            
            if (productId && this.saleItems.has(productId)) {
                this.updateItemPrice(productId, newPrice);
            }
            return;
        }

        if (e.target.matches('.discount')) {
            // Recalculer les totaux lors du changement de remise
            this.updateGrandTotal();
            return;
        }
    }

    handleChange(e) {
        if (e.target.matches('.product-select')) {
            this.handleProductSelect(e.target);
        }
    }

    async searchProducts(query) {
        const resultsContainer = document.getElementById('product-search-results');
        if (!resultsContainer) return;

        resultsContainer.innerHTML = `
            <div class="list-group">
                <div class="list-group-item text-center p-3">
                    <div class="spinner-border spinner-border-sm text-primary" role="status"></div>
                    <span class="ms-2 text-muted">Recherche...</span>
                </div>
            </div>
        `;

        try {
            const searchUrl = document.getElementById('sale-form')?.dataset.searchUrl || '/sales/search-products';
            const response = await fetch(`${searchUrl}?q=${encodeURIComponent(query)}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            }

            const products = await response.json();
            this.displaySearchResults(products);
        } catch (error) {
            console.error('Erreur recherche produits:', error);
            resultsContainer.innerHTML = `
                <div class="list-group">
                    <div class="list-group-item text-danger">
                        Erreur lors de la recherche: ${error.message}
                    </div>
                </div>
            `;
        }
    }

    displaySearchResults(products) {
        const resultsContainer = document.getElementById('product-search-results');
        if (!resultsContainer) return;

        if (products.length === 0) {
            resultsContainer.innerHTML = `
                <div class="list-group">
                    <div class="list-group-item">Aucun produit trouvé</div>
                </div>
            `;
            return;
        }

        const resultsHtml = products.map(product => {
            const stockClass = product.stock_quantity > 0 ? 'bg-success' : 'bg-danger';
            const stockText = product.stock_quantity > 0 ? 
                `Stock: ${product.stock_quantity}` : 'Rupture de stock';
            
            return `
                <div class="list-group-item product-search-result d-flex justify-content-between align-items-center" 
                     data-id="${product.id}"
                     data-name="${this.escapeHtml(product.name)}"
                     data-code="${this.escapeHtml(product.code || '')}"
                     data-selling-price="${product.selling_price}"
                     data-stock-quantity="${product.stock_quantity}"
                     style="cursor: pointer;">
                    <div>
                        <strong>${this.escapeHtml(product.name)}</strong>
                        <small class="d-block text-muted">
                            Code: ${this.escapeHtml(product.code || 'N/A')} | Prix: ${this.formatPrice(product.selling_price)} FCFA
                        </small>
                    </div>
                    <span class="badge ${stockClass}">${stockText}</span>
                </div>
            `;
        }).join('');

        resultsContainer.innerHTML = `<div class="list-group">${resultsHtml}</div>`;
    }

    addProductFromSearch(resultItem) {
        const productData = {
            id: parseInt(resultItem.dataset.id),
            name: resultItem.dataset.name,
            code: resultItem.dataset.code,
            price: parseFloat(resultItem.dataset.sellingPrice),
            stock_quantity: parseInt(resultItem.dataset.stockQuantity),
            quantity: 1
        };

        this.addOrUpdateProduct(productData);

        // Nettoyer la recherche
        const searchInput = document.getElementById('product-search');
        if (searchInput) {
            searchInput.value = '';
        }
        this.hideSearchResults();
    }

    /**
     * Ajoute un produit ou met à jour la quantité s'il existe déjà 
     */
    addOrUpdateProduct(productData) {
        if (this.saleItems.has(productData.id)) {
            // Produit déjà présent, augmenter la quantité
            const existingItem = this.saleItems.get(productData.id);
            const newQuantity = existingItem.quantity + productData.quantity;
            
            if (newQuantity <= productData.stock_quantity) {
                this.updateItemQuantity(productData.id, newQuantity);
                this.showNotification(`Quantité mise à jour pour ${productData.name}`, 'info');
            } else {
                this.showNotification('Stock insuffisant pour augmenter la quantité', 'error');
            }
        } else {
            // Nouveau produit
            if (productData.stock_quantity <= 0) {
                this.showNotification('Produit en rupture de stock', 'error');
                return;
            }

            // Créer une nouvelle ligne ou utiliser une ligne vide
            const emptyRow = this.findEmptyRow();
            if (emptyRow) {
                this.fillEmptyRow(emptyRow, productData);
            } else {
                this.createNewRowForProduct(productData);
            }

            this.saleItems.set(productData.id, productData);
            this.updateDisplay();
            this.showNotification(`${productData.name} ajouté à la vente`, 'success');
        }
    }

    /**
     * Trouve une ligne vide (sans produit sélectionné)
     */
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

    /**
     * Remplit une ligne vide avec un produit
     */
    fillEmptyRow(row, productData) {
        const productSelect = row.querySelector('.product-select');
        const unitPriceInput = row.querySelector('.unit-price');
        const salePriceInput = row.querySelector('.sale-price, .price-input');
        const quantityInput = row.querySelector('.quantity, .quantity-input');
        const stockBadge = row.querySelector('.stock-badge');

        if (productSelect) {
            productSelect.value = productData.id;
        }
        if (unitPriceInput) {
            unitPriceInput.value = productData.price.toFixed(2);
        }
        if (salePriceInput) {
            salePriceInput.value = productData.price.toFixed(2);
        }
        if (quantityInput) {
            quantityInput.value = productData.quantity;
        }
        if (stockBadge) {
            stockBadge.textContent = productData.stock_quantity;
            stockBadge.className = `badge ${this.getStockBadgeClass(productData.stock_quantity)}`;
        }

        // Synchroniser les attributs
        const rowIndex = Array.from(row.parentElement.children).indexOf(row);
        productData.rowIndex = rowIndex;
        this.syncRowAttributes(row, productData.id, rowIndex);

        this.updateRowTotal(row);
    }

    /**
     * Crée une nouvelle ligne pour un produit spécifique
     */
    createNewRowForProduct(productData) {
        const tbody = document.querySelector('.sale-items-tbody, #sale-items-table tbody');
        if (!tbody) return;

        const newRow = document.createElement('tr');
        newRow.className = 'sale-item-row';
        
        const rowIndex = this.nextRowIndex;
        productData.rowIndex = rowIndex;
        
        newRow.innerHTML = this.generateRowHTML(rowIndex, productData);
        
        // Insérer avant la ligne "no-items" si elle existe
        const noItemsRow = document.getElementById('no-items-row');
        if (noItemsRow) {
            tbody.insertBefore(newRow, noItemsRow);
        } else {
            tbody.appendChild(newRow);
        }

        this.nextRowIndex++;
    }

    handleProductSelect(selectElement) {
        const row = selectElement.closest('tr');
        const productId = parseInt(selectElement.value);
        const rowIndex = parseInt(selectElement.dataset.index);
        
        if (!productId) {
            this.clearRowData(row, rowIndex);
            return;
        }

        const selectedOption = selectElement.selectedOptions[0];
        const productData = {
            id: productId,
            name: selectedOption.textContent.split('(')[0].trim(),
            code: selectedOption.textContent.match(/\(([^)]+)\)/)?.[1] || '',
            price: parseFloat(selectedOption.dataset.price || 0),
            stock_quantity: parseInt(selectedOption.dataset.stock || 0),
            quantity: 1,
            rowIndex: rowIndex
        };

        // Vérifier si le produit est déjà présent dans une autre ligne
        if (this.saleItems.has(productId)) {
            const existingItem = this.saleItems.get(productId);
            this.showNotification(`Ce produit est déjà dans la ligne ${existingItem.rowIndex + 1}`, 'warning');
            selectElement.value = '';
            return;
        }

        // Mettre à jour les champs de la ligne
        this.updateRowFields(row, productData);
        
        // Synchroniser les attributs
        this.syncRowAttributes(row, productId, rowIndex);

        // Ajouter aux items de vente
        this.saleItems.set(productId, productData);
        this.updateRowTotal(row);
        this.updateDisplay();
    }

    updateRowFields(row, productData) {
        const unitPriceInput = row.querySelector('.unit-price');
        const salePriceInput = row.querySelector('.sale-price, .price-input');
        const stockBadge = row.querySelector('.stock-badge');

        if (unitPriceInput) {
            unitPriceInput.value = productData.price.toFixed(2);
        }
        if (salePriceInput) {
            salePriceInput.value = productData.price.toFixed(2);
        }
        if (stockBadge) {
            stockBadge.textContent = productData.stock_quantity;
            stockBadge.className = `badge ${this.getStockBadgeClass(productData.stock_quantity)}`;
        }
    }

    updateItemQuantity(productId, newQuantity) {
        const item = this.saleItems.get(productId);
        if (!item) return;

        // Validation de la quantité
        if (newQuantity < 1) {
            newQuantity = 1;
        } else if (newQuantity > item.stock_quantity) {
            newQuantity = item.stock_quantity;
            this.showNotification(`Quantité limitée au stock disponible (${item.stock_quantity})`, 'warning');
        }

        item.quantity = newQuantity;
        this.saleItems.set(productId, item);

        // Mettre à jour l'affichage DOM
        this.syncQuantityToDOM(productId, newQuantity);
        this.updateRowTotalByProductId(productId);
        this.updateDisplay();
    }

    syncQuantityToDOM(productId, quantity) {
        const quantityInput = document.querySelector(`[data-product-id="${productId}"].quantity-input, [data-product-id="${productId}"].quantity`);
        if (quantityInput) {
            quantityInput.value = quantity;
        }
    }

    updateItemPrice(productId, newPrice) {
        const item = this.saleItems.get(productId);
        if (!item) return;

        if (newPrice < 0) {
            newPrice = 0;
        }

        item.price = newPrice;
        this.saleItems.set(productId, item);

        this.updateRowTotalByProductId(productId);
        this.updateDisplay();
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

        // Supprimer de l'état
        this.saleItems.delete(productId);
        
        // Réinitialiser la ligne DOM au lieu de la supprimer
        const row = this.findRowByProductId(productId);
        if (row) {
            this.clearRowData(row, item.rowIndex);
        }

        this.updateDisplay();
        this.showNotification('Article supprimé', 'info');
    }

    findRowByProductId(productId) {
        return document.querySelector(`[data-product-id="${productId}"]`)?.closest('tr');
    }

    clearRowData(row, rowIndex) {
        // Réinitialiser le select
        const productSelect = row.querySelector('.product-select');
        if (productSelect) {
            productSelect.value = '';
        }

        // Réinitialiser les inputs
        const inputs = row.querySelectorAll('input[type="number"]');
        inputs.forEach(input => {
            if (input.classList.contains('quantity') || input.classList.contains('quantity-input')) {
                input.value = '1';
            } else {
                input.value = '0';
            }
        });

        // Réinitialiser les attributs data-product-id
        this.syncRowAttributes(row, 0, rowIndex);

        // Réinitialiser le badge de stock
        const stockBadge = row.querySelector('.stock-badge');
        if (stockBadge) {
            stockBadge.textContent = '-';
            stockBadge.className = 'badge bg-info';
        }

        // Réinitialiser le total
        const totalSpan = row.querySelector('.total-amount, .row-total');
        if (totalSpan) {
            totalSpan.textContent = '0 FCFA';
            if (totalSpan.dataset) {
                totalSpan.dataset.total = '0';
            }
        }

        this.updateGrandTotal();
    }

    addNewRow() {
        const tbody = document.querySelector('.sale-items-tbody, #sale-items-table tbody');
        if (!tbody) {
            console.error('Tbody non trouvé');
            return;
        }

        const newRow = document.createElement('tr');
        newRow.className = 'sale-item-row';
        newRow.innerHTML = this.generateRowHTML(this.nextRowIndex);
        
        // Insérer avant la ligne "no-items" si elle existe
        const noItemsRow = document.getElementById('no-items-row');
        if (noItemsRow) {
            tbody.insertBefore(newRow, noItemsRow);
        } else {
            tbody.appendChild(newRow);
        }

        this.nextRowIndex++;
        this.updateNoItemsDisplay();
    }

    generateRowHTML(index, productData = null) {
        const productsOptions = this.generateProductOptions();
        const selectedValue = productData ? productData.id : '';
        const unitPrice = productData ? productData.price.toFixed(2) : '0';
        const salePrice = productData ? productData.price.toFixed(2) : '0';
        const quantity = productData ? productData.quantity : '1';
        const stock = productData ? productData.stock_quantity : 0;
        const stockBadgeClass = productData ? this.getStockBadgeClass(productData.stock_quantity) : 'bg-info';
        const stockText = productData ? productData.stock_quantity : '-';
        const productIdAttr = productData ? productData.id : '0';
        
        return `
            <td>
                <select name="items[${index}][product_id]" class="form-select product-select" data-index="${index}">
                    <option value="">Sélectionner un produit</option>
                    ${productsOptions}
                </select>
                <script>document.currentScript.parentElement.querySelector('select').value = '${selectedValue}';</script>
            </td>
            <td>
                <input type="number" name="items[${index}][unit_price]" class="form-control unit-price" 
                       step="0.01" min="0" readonly value="${unitPrice}" data-index="${index}" data-product-id="${productIdAttr}">
            </td>
            <td>
                <input type="number" name="items[${index}][sale_price]" class="form-control sale-price price-input" 
                       step="0.01" min="0" value="${salePrice}" data-index="${index}" data-product-id="${productIdAttr}">
            </td>
            <td>
                <div class="input-group">
                    <button type="button" class="btn btn-outline-secondary btn-sm qty-decrease" data-product-id="${productIdAttr}" data-row-index="${index}">
                        <i class="bi bi-dash"></i>
                    </button>
                    <input type="number" name="items[${index}][quantity]" class="form-control quantity quantity-input text-center" 
                           min="1" value="${quantity}" data-index="${index}" data-product-id="${productIdAttr}">
                    <button type="button" class="btn btn-outline-secondary btn-sm qty-increase" data-product-id="${productIdAttr}" data-row-index="${index}">
                        <i class="bi bi-plus"></i>
                    </button>
                </div>
            </td>
            <td>
                <input type="number" name="items[${index}][discount]" class="form-control discount" 
                       step="0.01" min="0" max="100" value="0" data-index="${index}">
            </td>
            <td>
                <span class="badge ${stockBadgeClass} stock-badge">${stockText}</span>
            </td>
            <td>
                <span class="total-amount fw-bold" data-total="0">0 FCFA</span>
            </td>
            <td>
                <button type="button" class="btn btn-outline-danger btn-sm remove-item" data-product-id="${productIdAttr}" data-row-index="${index}" title="Supprimer">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        `;
    }

    generateProductOptions() {
        const productsData = window.productsData || [];
        
        if (!Array.isArray(productsData) || productsData.length === 0) {
            console.warn('Aucun produit disponible dans window.productsData');
            return '';
        }

        return productsData.map(product => {
            const price = product.selling_price || product.unit_price || 0;
            const stock = product.stock_quantity || product.quantity || 0;
            
            return `<option value="${product.id}" 
                            data-price="${price}" 
                            data-stock="${stock}">
                        ${this.escapeHtml(product.name)} (${this.escapeHtml(product.code || product.sku || '')})
                    </option>`;
        }).join('');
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
        const discountAmount = subtotal * (discount / 100);
        const total = subtotal - discountAmount;

        totalSpan.textContent = this.formatPrice(total) + ' FCFA';
        if (totalSpan.dataset) {
            totalSpan.dataset.total = total.toString();
        }

        this.updateGrandTotal();
    }

    updateRowTotalByProductId(productId) {
        const row = this.findRowByProductId(productId);
        if (row) {
            this.updateRowTotal(row);
        }
    }

    updateGrandTotal() {
        let subtotal = 0;
        let totalDiscount = 0;

        // Calcul unifié depuis l'état JavaScript ET le DOM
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
        const taxAmount = subtotalAfterDiscount * this.taxRate;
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

        // Mettre à jour les champs cachés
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

    updateDisplay() {
        this.updateNoItemsDisplay();
        this.updateGrandTotal();
    }

    updateNoItemsDisplay() {
        const noItemsRow = document.getElementById('no-items-row');
        if (noItemsRow) {
            noItemsRow.style.display = this.saleItems.size === 0 ? '' : 'none';
        }
    }

    getStockBadgeClass(stock) {
        if (stock > 10) return 'bg-success';
        if (stock > 0) return 'bg-warning';
        return 'bg-danger';
    }

    hideSearchResults() {
        const resultsContainer = document.getElementById('product-search-results');
        if (resultsContainer) {
            resultsContainer.innerHTML = '';
        }
    }

    validateForm() {
        // Valider depuis l'état JS et le DOM
        let hasValidItems = false;
        
        document.querySelectorAll('.sale-item-row').forEach(row => {
            const productSelect = row.querySelector('.product-select');
            const quantityInput = row.querySelector('.quantity, .quantity-input');
            
            if (productSelect?.value && quantityInput?.value) {
                const productId = parseInt(productSelect.value);
                const quantity = parseInt(quantityInput.value);
                const item = this.saleItems.get(productId);
                
                if (item && quantity > 0) {
                    hasValidItems = true;
                    
                    // Vérifier le stock
                    if (quantity > item.stock_quantity) {
                        this.showNotification(`Stock insuffisant pour ${item.name}`, 'error');
                        return false;
                    }
                }
            }
        });

        if (!hasValidItems) {
            this.showNotification('Veuillez ajouter au moins un produit à la vente', 'error');
            return false;
        }

        return true;
    }

    formatPrice(value) {
        const num = parseFloat(value) || 0;
        return new Intl.NumberFormat('fr-FR', {
            minimumFractionDigits: 0,
            maximumFractionDigits: 0
        }).format(num);
    }

    escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `alert alert-${this.getBootstrapAlertClass(type)} position-fixed`;
        notification.style.cssText = `
            top: 20px; 
            right: 20px; 
            z-index: 9999; 
            min-width: 300px;
            opacity: 0;
            transition: opacity 0.3s ease;
        `;
        notification.innerHTML = `
            <div class="d-flex justify-content-between align-items-center">
                <span>${this.escapeHtml(message)}</span>
                <button type="button" class="btn-close" onclick="this.parentElement.parentElement.remove()"></button>
            </div>
        `;

        document.body.appendChild(notification);

        setTimeout(() => {
            notification.style.opacity = '1';
        }, 10);

        setTimeout(() => {
            if (notification.parentNode) {
                notification.style.opacity = '0';
                setTimeout(() => {
                    if (notification.parentNode) {
                        notification.parentNode.removeChild(notification);
                    }
                }, 300);
            }
        }, 4000);
    }

    getBootstrapAlertClass(type) {
        const mapping = {
            'success': 'success',
            'error': 'danger',
            'warning': 'warning',
            'info': 'info'
        };
        return mapping[type] || 'info';
    }

    // ===== MÉTHODES UTILITAIRES =====
    
    clearAllItems() {
        if (this.saleItems.size === 0) {
            this.showNotification('Le panier est déjà vide', 'info');
            return;
        }

        if (confirm('Êtes-vous sûr de vouloir vider le panier ?')) {
            this.saleItems.clear();
            
            // Réinitialiser toutes les lignes au lieu de les supprimer
            document.querySelectorAll('.sale-item-row').forEach((row, index) => {
                this.clearRowData(row, index);
            });
            
            this.updateDisplay();
            this.showNotification('Panier vidé', 'info');
        }
    }

    saveDraft() {
        if (this.saleItems.size === 0) {
            this.showNotification('Aucun article à sauvegarder', 'warning');
            return;
        }

        const draftData = {
            items: Array.from(this.saleItems.values()),
            customer_id: document.querySelector('[name="customer_id"]')?.value,
            notes: document.querySelector('[name="notes"]')?.value,
            discount_percentage: document.querySelector('[name="discount_percentage"]')?.value,
            created_at: new Date().toISOString()
        };

        try {
            const drafts = JSON.parse(sessionStorage.getItem('salesDrafts') || '[]');
            drafts.push({
                id: Date.now(),
                data: draftData,
                timestamp: new Date().toISOString()
            });
            sessionStorage.setItem('salesDrafts', JSON.stringify(drafts));
            
            this.showNotification('Brouillon sauvegardé localement', 'success');
        } catch (error) {
            console.error('Erreur sauvegarde brouillon:', error);
            this.showNotification('Erreur lors de la sauvegarde', 'error');
        }
    }

    exportCurrentSale() {
        const saleData = {
            items: Array.from(this.saleItems.values()),
            customer_id: document.querySelector('[name="customer_id"]')?.value,
            notes: document.querySelector('[name="notes"]')?.value,
            stats: this.getCartStats(),
            exported_at: new Date().toISOString()
        };

        const blob = new Blob([JSON.stringify(saleData, null, 2)], { type: 'application/json' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = `vente_${new Date().toISOString().split('T')[0]}.json`;
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        URL.revokeObjectURL(url);

        this.showNotification('Vente exportée en JSON', 'success');
    }

    getCartStats() {
        const totalItems = Array.from(this.saleItems.values()).reduce((sum, item) => sum + item.quantity, 0);
        const totalValue = Array.from(this.saleItems.values()).reduce((sum, item) => sum + (item.price * item.quantity), 0);
        const averagePrice = totalItems > 0 ? totalValue / totalItems : 0;

        return {
            itemCount: this.saleItems.size,
            totalQuantity: totalItems,
            totalValue: totalValue,
            averagePrice: averagePrice
        };
    }

    debug() {
        console.group('État du gestionnaire de vente');
        console.log('Mode:', this.isEditMode ? 'Édition' : 'Création');
        console.log('Nombre d\'items:', this.saleItems.size);
        console.log('Items:', Array.from(this.saleItems.values()));
        console.log('Statistiques:', this.getCartStats());
        console.log('Prochaine ligne index:', this.nextRowIndex);
        console.groupEnd();
    }

    reset() {
        this.saleItems.clear();
        this.nextRowIndex = 0;
        
        document.querySelectorAll('.sale-item-row').forEach((row, index) => {
            this.clearRowData(row, index);
        });
        
        const form = document.getElementById('sale-form');
        if (form) {
            form.reset();
        }

        this.updateDisplay();
        this.showNotification('Gestionnaire réinitialisé', 'info');
    }
}

// ===== FONCTIONS GLOBALES POUR COMPATIBILITÉ =====

window.adjustQuantity = function(productId, change) {
    if (window.unifiedSalesManager) {
        window.unifiedSalesManager.adjustQuantity(parseInt(productId), change);
    }
};

window.removeItem = function(productId) {
    if (window.unifiedSalesManager) {
        window.unifiedSalesManager.removeItem(parseInt(productId));
    }
};

window.addNewRow = function() {
    if (window.unifiedSalesManager) {
        window.unifiedSalesManager.addNewRow();
    }
};

// Raccourcis clavier
document.addEventListener('keydown', function(e) {
    if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA' || e.target.tagName === 'SELECT') {
        return;
    }

    if (e.ctrlKey || e.metaKey) {
        switch(e.key.toLowerCase()) {
            case 'f':
                e.preventDefault();
                const searchInput = document.getElementById('product-search');
                if (searchInput) {
                    searchInput.focus();
                    searchInput.select();
                }
                break;
                
            case 's':
                e.preventDefault();
                if (window.unifiedSalesManager) {
                    window.unifiedSalesManager.saveDraft();
                }
                break;
                
            case 'd':
                e.preventDefault();
                if (window.unifiedSalesManager && confirm('Vider le panier ?')) {
                    window.unifiedSalesManager.clearAllItems();
                }
                break;
        }
    }
});

// Initialisation automatique
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM chargé, initialisation du gestionnaire de vente...');
    
    if (!window.unifiedSalesManager) {
        window.unifiedSalesManager = new UnifiedSalesManager();
        window.salesManager = window.unifiedSalesManager;
        window.saleItemManager = window.unifiedSalesManager;
    }
});

// Export pour compatibilité
if (typeof module !== 'undefined' && module.exports) {
    module.exports = UnifiedSalesManager;
}