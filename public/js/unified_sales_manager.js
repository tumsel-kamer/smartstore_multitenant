/**
 * Gestionnaire unifié pour les ventes - Remplace tous les autres gestionnaires
 * À utiliser dans create.blade.php et edit.blade.php
 */
class UnifiedSalesManager {
    constructor() {
        this.saleItems = new Map();
        this.searchTimeout = null;
        this.itemIndex = 0;
        this.taxRate = 0.20; // 20% TVA par défaut
        this.isEditMode = false;
        
        this.init();
    }

    init() {
        console.log('Initialisation du gestionnaire de vente unifié');
        
        // Détecter le mode (création ou édition)
        this.isEditMode = document.querySelector('input[name="_method"][value="PUT"]') !== null;
        
        // Charger les éléments existants en mode édition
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
        // Charger les items existants depuis le DOM en mode édition
        document.querySelectorAll('.sale-item-row').forEach(row => {
            const productSelect = row.querySelector('.product-select');
            const quantityInput = row.querySelector('.quantity');
            const priceInput = row.querySelector('.sale-price, .price-input');
            
            if (productSelect && productSelect.value) {
                const selectedOption = productSelect.selectedOptions[0];
                const productData = {
                    id: parseInt(productSelect.value),
                    name: selectedOption.textContent.trim(),
                    price: parseFloat(priceInput?.value || selectedOption.dataset.price || 0),
                    stock_quantity: parseInt(selectedOption.dataset.stock || 0),
                    quantity: parseInt(quantityInput?.value || 1)
                };
                
                this.saleItems.set(productData.id, productData);
                this.itemIndex = Math.max(this.itemIndex, productData.id + 1);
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

        // Délégation d'événements pour les éléments dynamiques
        document.addEventListener('click', (e) => {
            // Sélection d'un produit dans les résultats de recherche
            if (e.target.closest('.product-search-result')) {
                const resultItem = e.target.closest('.product-search-result');
                this.addProductFromSearch(resultItem);
            }
            
            // Boutons d'ajustement de quantité
            if (e.target.closest('.qty-increase')) {
                const button = e.target.closest('.qty-increase');
                this.adjustQuantity(button.dataset.productId, 1);
            }
            
            if (e.target.closest('.qty-decrease')) {
                const button = e.target.closest('.qty-decrease');
                this.adjustQuantity(button.dataset.productId, -1);
            }
            
            // Suppression d'item
            if (e.target.closest('.remove-item')) {
                const button = e.target.closest('.remove-item');
                this.removeItem(parseInt(button.dataset.productId));
            }
            
            // Ajout d'une nouvelle ligne
            if (e.target.closest('#add-sale-item')) {
                this.addNewRow();
            }
            
            // Cacher les résultats de recherche
            if (!e.target.closest('#product-search-container')) {
                this.hideSearchResults();
            }
        });

        // Changements dans les champs
        document.addEventListener('input', (e) => {
            if (e.target.matches('.quantity-input, .quantity')) {
                const productId = parseInt(e.target.dataset.productId);
                const newQuantity = parseInt(e.target.value) || 1;
                this.updateItemQuantity(productId, newQuantity);
            }
            
            if (e.target.matches('.price-input, .sale-price')) {
                const productId = parseInt(e.target.dataset.productId);
                const newPrice = parseFloat(e.target.value) || 0;
                this.updateItemPrice(productId, newPrice);
            }
        });

        // Changement de sélection de produit
        document.addEventListener('change', (e) => {
            if (e.target.matches('.product-select')) {
                this.handleProductSelect(e.target);
            }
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

    async searchProducts(query) {
        const resultsContainer = document.getElementById('product-search-results');
        if (!resultsContainer) return;

        // Afficher le chargement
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

        // Vérifier si le produit est déjà dans la vente
        if (this.saleItems.has(productData.id)) {
            const existingItem = this.saleItems.get(productData.id);
            this.updateItemQuantity(productData.id, existingItem.quantity + 1);
            this.showNotification(`Quantité mise à jour pour ${productData.name}`, 'info');
        } else {
            // Vérifier le stock
            if (productData.stock_quantity <= 0) {
                this.showNotification('Produit en rupture de stock', 'error');
                return;
            }

            this.saleItems.set(productData.id, productData);
            this.renderSaleItems();
            this.showNotification(`${productData.name} ajouté à la vente`, 'success');
        }

        // Nettoyer la recherche
        const searchInput = document.getElementById('product-search');
        if (searchInput) {
            searchInput.value = '';
        }
        this.hideSearchResults();
        this.updateDisplay();
    }

    handleProductSelect(selectElement) {
        const row = selectElement.closest('tr');
        const productId = parseInt(selectElement.value);
        
        if (!productId) {
            this.clearRowData(row);
            return;
        }

        const selectedOption = selectElement.selectedOptions[0];
        const productData = {
            id: productId,
            name: selectedOption.textContent.split('(')[0].trim(),
            code: selectedOption.textContent.match(/\(([^)]+)\)/)?.[1] || '',
            price: parseFloat(selectedOption.dataset.price || 0),
            stock_quantity: parseInt(selectedOption.dataset.stock || 0),
            quantity: 1
        };

        // Mettre à jour les champs de la ligne
        const unitPriceInput = row.querySelector('.unit-price');
        const salePriceInput = row.querySelector('.sale-price');
        const stockBadge = row.querySelector('.stock-badge');

        if (unitPriceInput) {
            unitPriceInput.value = productData.price.toFixed(2);
        }
        if (salePriceInput) {
            salePriceInput.value = productData.price.toFixed(2);
            salePriceInput.dataset.productId = productId;
        }
        if (stockBadge) {
            stockBadge.textContent = productData.stock_quantity;
            stockBadge.className = `badge ${this.getStockBadgeClass(productData.stock_quantity)}`;
        }

        // Mettre à jour les attributs data-product-id
        const quantityInput = row.querySelector('.quantity, .quantity-input');
        if (quantityInput) {
            quantityInput.dataset.productId = productId;
        }

        const removeButton = row.querySelector('.remove-item');
        if (removeButton) {
            removeButton.dataset.productId = productId;
        }

        const qtyButtons = row.querySelectorAll('.qty-increase, .qty-decrease');
        qtyButtons.forEach(btn => {
            btn.dataset.productId = productId;
        });

        // Ajouter aux items de vente
        this.saleItems.set(productId, productData);
        this.updateRowTotal(row);
        this.updateDisplay();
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

        // Mettre à jour l'affichage
        const quantityInput = document.querySelector(`[data-product-id="${productId}"].quantity-input, [data-product-id="${productId}"].quantity`);
        if (quantityInput) {
            quantityInput.value = newQuantity;
        }

        this.updateRowTotalByProductId(productId);
        this.updateDisplay();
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

    adjustQuantity(productIdStr, change) {
        const productId = parseInt(productIdStr);
        const item = this.saleItems.get(productId);
        if (!item) return;

        const newQuantity = Math.max(1, item.quantity + change);
        this.updateItemQuantity(productId, newQuantity);
    }

    removeItem(productId) {
        this.saleItems.delete(productId);
        
        // Supprimer la ligne du DOM
        const row = document.getElementById(`item-row-${productId}`) || 
                   document.querySelector(`[data-product-id="${productId}"]`)?.closest('tr');
        if (row) {
            row.remove();
        }

        this.updateDisplay();
        this.showNotification('Article supprimé', 'info');
    }

    addNewRow() {
        const tbody = document.querySelector('.sale-items-tbody, #sale-items-table tbody');
        if (!tbody) {
            console.error('Tbody non trouvé');
            return;
        }

        const newRow = document.createElement('tr');
        newRow.className = 'sale-item-row';
        newRow.innerHTML = this.generateRowHTML(this.itemIndex);
        
        // Insérer avant la ligne "no-items" si elle existe
        const noItemsRow = document.getElementById('no-items-row');
        if (noItemsRow) {
            tbody.insertBefore(newRow, noItemsRow);
        } else {
            tbody.appendChild(newRow);
        }

        this.itemIndex++;
        this.updateNoItemsDisplay();
    }

    generateRowHTML(index) {
        const productsOptions = this.generateProductOptions();
        
        return `
            <td>
                <select name="items[${index}][product_id]" class="form-select product-select" data-index="${index}">
                    <option value="">Sélectionner un produit</option>
                    ${productsOptions}
                </select>
            </td>
            <td>
                <input type="number" name="items[${index}][unit_price]" class="form-control unit-price" 
                       step="0.01" min="0" readonly value="0" data-index="${index}" data-product-id="0">
            </td>
            <td>
                <input type="number" name="items[${index}][sale_price]" class="form-control sale-price price-input" 
                       step="0.01" min="0" value="0" data-index="${index}" data-product-id="0">
            </td>
            <td>
                <div class="input-group">
                    <button type="button" class="btn btn-outline-secondary btn-sm qty-decrease" data-product-id="0">
                        <i class="bi bi-dash"></i>
                    </button>
                    <input type="number" name="items[${index}][quantity]" class="form-control quantity quantity-input text-center" 
                           min="1" value="1" data-index="${index}" data-product-id="0">
                    <button type="button" class="btn btn-outline-secondary btn-sm qty-increase" data-product-id="0">
                        <i class="bi bi-plus"></i>
                    </button>
                </div>
            </td>
            <td>
                <input type="number" name="items[${index}][discount]" class="form-control discount" 
                       step="0.01" min="0" max="100" value="0" data-index="${index}">
            </td>
            <td>
                <span class="badge bg-info stock-badge">-</span>
            </td>
            <td>
                <span class="total-amount fw-bold" data-total="0">0 FCFA</span>
            </td>
            <td>
                <button type="button" class="btn btn-outline-danger btn-sm remove-item" data-product-id="0" title="Supprimer">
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

    renderSaleItems() {
        const tbody = document.querySelector('#sale-items-table tbody');
        if (!tbody) return;

        // Supprimer les lignes existantes sauf no-items-row
        tbody.querySelectorAll('tr:not(#no-items-row)').forEach(row => row.remove());

        this.saleItems.forEach(item => {
            const row = document.createElement('tr');
            row.id = `item-row-${item.id}`;
            row.className = 'sale-item-row';
            
            const total = this.formatPrice(item.price * item.quantity);
            
            row.innerHTML = `
                <td>
                    <strong>${this.escapeHtml(item.name)}</strong>
                    <br><small class="text-muted">Code: ${this.escapeHtml(item.code)}</small>
                    <br><small class="text-muted">Stock: ${item.stock_quantity}</small>
                </td>
                <td>${this.escapeHtml(item.code)}</td>
                <td>
                    <input type="number" class="form-control price-input"
                           data-product-id="${item.id}"
                           value="${item.price.toFixed(2)}"
                           min="0" step="0.01" style="width: 100px;">
                </td>
                <td>
                    <div class="input-group">
                        <button type="button" class="btn btn-outline-secondary btn-sm qty-decrease" 
                                data-product-id="${item.id}">
                            <i class="bi bi-dash"></i>
                        </button>
                        <input type="number" class="form-control quantity-input text-center"
                               data-product-id="${item.id}"
                               value="${item.quantity}"
                               min="1" max="${item.stock_quantity}"
                               style="width: 80px;">
                        <button type="button" class="btn btn-outline-secondary btn-sm qty-increase" 
                                data-product-id="${item.id}">
                            <i class="bi bi-plus"></i>
                        </button>
                    </div>
                    <small class="text-danger d-block mt-1 quantity-feedback"></small>
                </td>
                <td class="row-total">${total}</td>
                <td>
                    <button type="button" class="btn btn-danger btn-sm remove-item" 
                            data-product-id="${item.id}">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            `;
            
            tbody.appendChild(row);
        });

        this.updateNoItemsDisplay();
        this.updateHiddenInputs();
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
        const row = document.getElementById(`item-row-${productId}`) || 
                   document.querySelector(`[data-product-id="${productId}"]`)?.closest('tr');
        if (row) {
            this.updateRowTotal(row);
        }
    }

    updateGrandTotal() {
        let subtotal = 0;
        let totalDiscount = 0;

        // Calculer à partir des items en mémoire
        this.saleItems.forEach(item => {
            const itemSubtotal = item.price * item.quantity;
            subtotal += itemSubtotal;
        });

        // Calculer à partir du DOM pour les remises
        document.querySelectorAll('.sale-item-row').forEach(row => {
            const salePriceInput = row.querySelector('.sale-price, .price-input');
            const quantityInput = row.querySelector('.quantity, .quantity-input');
            const discountInput = row.querySelector('.discount');

            if (salePriceInput && quantityInput && discountInput) {
                const salePrice = parseFloat(salePriceInput.value) || 0;
                const quantity = parseInt(quantityInput.value) || 0;
                const discount = parseFloat(discountInput.value) || 0;
                
                const itemSubtotal = salePrice * quantity;
                const itemDiscountAmount = itemSubtotal * (discount / 100);
                totalDiscount += itemDiscountAmount;
            }
        });

        const subtotalAfterDiscount = subtotal - totalDiscount;
        const taxAmount = subtotalAfterDiscount * this.taxRate;
        const grandTotal = subtotalAfterDiscount + taxAmount;

        this.updateSummaryDisplay(subtotal, totalDiscount, taxAmount, grandTotal);
    }

    updateSummaryDisplay(subtotal, discount, tax, total) {
        // Mettre à jour l'affichage des totaux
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

    updateHiddenInputs() {
        const container = document.getElementById('sale-items-inputs');
        if (!container) return;

        container.innerHTML = '';
        
        Array.from(this.saleItems.values()).forEach((item, index) => {
            container.innerHTML += `
                <input type="hidden" name="items[${index}][product_id]" value="${item.id}">
                <input type="hidden" name="items[${index}][quantity]" value="${item.quantity}">
                <input type="hidden" name="items[${index}][unit_price]" value="${item.price}">
            `;
        });
    }

    updateDisplay() {
        this.updateNoItemsDisplay();
        this.updateGrandTotal();
        this.updateHiddenInputs();
    }

    updateNoItemsDisplay() {
        const noItemsRow = document.getElementById('no-items-row');
        if (noItemsRow) {
            noItemsRow.style.display = this.saleItems.size === 0 ? '' : 'none';
        }
    }

    clearRowData(row) {
        const inputs = row.querySelectorAll('input[type="number"]');
        inputs.forEach(input => {
            if (!input.classList.contains('quantity')) {
                input.value = 0;
            }
        });

        const stockBadge = row.querySelector('.stock-badge');
        if (stockBadge) {
            stockBadge.textContent = '-';
            stockBadge.className = 'badge bg-info';
        }

        const totalSpan = row.querySelector('.total-amount');
        if (totalSpan) {
            totalSpan.textContent = '0 FCFA';
            if (totalSpan.dataset) {
                totalSpan.dataset.total = '0';
            }
        }

        this.updateGrandTotal();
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
        if (this.saleItems.size === 0) {
            this.showNotification('Veuillez ajouter au moins un produit à la vente', 'error');
            return false;
        }

        // Vérifier que tous les items ont des quantités valides
        for (const item of this.saleItems.values()) {
            if (item.quantity <= 0) {
                this.showNotification(`Quantité invalide pour ${item.name}`, 'error');
                return false;
            }
            if (item.quantity > item.stock_quantity) {
                this.showNotification(`Stock insuffisant pour ${item.name}`, 'error');
                return false;
            }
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
        // Créer une notification toast simple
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

        // Animation d'apparition
        setTimeout(() => {
            notification.style.opacity = '1';
        }, 10);

        // Suppression automatique après 4 secondes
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

    // ===== MÉTHODES UTILITAIRES SUPPLÉMENTAIRES =====
    
    /**
     * Appliquer une marge standard à un produit
     */
    applyStandardMargin(productId, marginPercent = 20) {
        const item = this.saleItems.get(productId);
        if (!item) return;

        const newPrice = item.price * (1 + marginPercent / 100);
        this.updateItemPrice(productId, newPrice);
        
        // Mettre à jour l'input correspondant
        const priceInput = document.querySelector(`[data-product-id="${productId}"].price-input, [data-product-id="${productId}"].sale-price`);
        if (priceInput) {
            priceInput.value = newPrice.toFixed(2);
        }
        
        this.showNotification(`Marge de ${marginPercent}% appliquée`, 'success');
    }

    /**
     * Dupliquer un item
     */
    duplicateItem(productId) {
        const item = this.saleItems.get(productId);
        if (!item) return;

        // Créer un nouvel ID temporaire pour éviter les conflits
        const newId = Date.now();
        const duplicatedItem = {
            ...item,
            id: newId,
            name: item.name + ' (copie)'
        };

        this.saleItems.set(newId, duplicatedItem);
        this.renderSaleItems();
        this.showNotification(`Article ${item.name} dupliqué`, 'success');
    }

    /**
     * Vider le panier
     */
    clearAllItems() {
        if (this.saleItems.size === 0) {
            this.showNotification('Le panier est déjà vide', 'info');
            return;
        }

        if (confirm('Êtes-vous sûr de vouloir vider le panier ?')) {
            this.saleItems.clear();
            
            // Supprimer toutes les lignes sauf la ligne "aucun item"
            document.querySelectorAll('.sale-item-row').forEach(row => row.remove());
            
            this.updateDisplay();
            this.showNotification('Panier vidé', 'info');
        }
    }

    /**
     * Sauvegarder en tant que brouillon
     */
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

        // Utiliser sessionStorage pour les brouillons temporaires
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

    /**
     * Charger un brouillon
     */
    loadDraft(draftId) {
        try {
            const drafts = JSON.parse(sessionStorage.getItem('salesDrafts') || '[]');
            const draft = drafts.find(d => d.id === draftId);
            
            if (!draft) {
                this.showNotification('Brouillon non trouvé', 'error');
                return;
            }

            // Vider le panier actuel
            this.saleItems.clear();

            // Charger les items du brouillon
            draft.data.items.forEach(item => {
                this.saleItems.set(item.id, item);
            });

            // Charger les autres données
            if (draft.data.customer_id) {
                const customerSelect = document.querySelector('[name="customer_id"]');
                if (customerSelect) customerSelect.value = draft.data.customer_id;
            }

            if (draft.data.notes) {
                const notesInput = document.querySelector('[name="notes"]');
                if (notesInput) notesInput.value = draft.data.notes;
            }

            this.renderSaleItems();
            this.updateDisplay();
            this.showNotification('Brouillon chargé', 'success');

        } catch (error) {
            console.error('Erreur chargement brouillon:', error);
            this.showNotification('Erreur lors du chargement', 'error');
        }
    }

    /**
     * Obtenir les statistiques du panier actuel
     */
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

    /**
     * Rechercher un produit par code-barres
     */
    async searchByBarcode(barcode) {
        try {
            const searchUrl = document.getElementById('sale-form')?.dataset.searchUrl || '/sales/search-products';
            const response = await fetch(`${searchUrl}?q=${encodeURIComponent(barcode)}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }

            const products = await response.json();
            
            // Chercher une correspondance exacte sur le code-barres
            const exactMatch = products.find(p => p.barcode === barcode);
            
            if (exactMatch) {
                this.addProductFromData(exactMatch);
                this.showNotification(`Produit ${exactMatch.name} ajouté par code-barres`, 'success');
            } else {
                this.showNotification('Aucun produit trouvé pour ce code-barres', 'warning');
            }

        } catch (error) {
            console.error('Erreur recherche code-barres:', error);
            this.showNotification('Erreur lors de la recherche', 'error');
        }
    }

    addProductFromData(productData) {
        const item = {
            id: productData.id,
            name: productData.name,
            code: productData.code || productData.sku,
            price: productData.selling_price || productData.unit_price,
            stock_quantity: productData.stock_quantity || productData.quantity,
            quantity: 1
        };

        if (this.saleItems.has(item.id)) {
            this.updateItemQuantity(item.id, this.saleItems.get(item.id).quantity + 1);
        } else {
            this.saleItems.set(item.id, item);
            this.renderSaleItems();
            this.updateDisplay();
        }
    }

    /**
     * Exporter la vente actuelle en JSON
     */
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

    /**
     * Méthodes de debug pour le développement
     */
    debug() {
        console.group('État du gestionnaire de vente');
        console.log('Mode:', this.isEditMode ? 'Édition' : 'Création');
        console.log('Nombre d\'items:', this.saleItems.size);
        console.log('Items:', Array.from(this.saleItems.values()));
        console.log('Statistiques:', this.getCartStats());
        console.groupEnd();
    }

    /**
     * Réinitialiser complètement le gestionnaire
     */
    reset() {
        this.saleItems.clear();
        this.itemIndex = 0;
        
        // Nettoyer le DOM
        document.querySelectorAll('.sale-item-row').forEach(row => row.remove());
        
        const form = document.getElementById('sale-form');
        if (form) {
            form.reset();
        }

        this.updateDisplay();
        this.showNotification('Gestionnaire réinitialisé', 'info');
    }
}

// ===== FONCTIONS GLOBALES POUR COMPATIBILITÉ =====

// Pour les événements onclick dans le HTML
window.adjustQuantity = function(productId, change) {
    if (window.unifiedSalesManager) {
        window.unifiedSalesManager.adjustQuantity(productId, change);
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

// Raccourcis clavier utiles
document.addEventListener('keydown', function(e) {
    // Éviter les conflits avec les champs de saisie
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
    
    // S'assurer qu'il n'y a qu'une seule instance
    if (!window.unifiedSalesManager) {
        window.unifiedSalesManager = new UnifiedSalesManager();
        
        // Exposer les méthodes pour compatibilité
        window.salesManager = window.unifiedSalesManager;
        window.saleItemManager = window.unifiedSalesManager;
    }
});

// Export pour compatibilité
if (typeof module !== 'undefined' && module.exports) {
    module.exports = UnifiedSalesManager;
}