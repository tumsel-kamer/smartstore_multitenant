/**
 * Gestionnaire spécialisé pour le système de gestion de commandes (OMS)
 * Hérite de BaseManager et ajoute les fonctionnalités spécifiques aux commandes :
 * - Gestion flexible du stock (réservations)
 * - Calcul des frais de livraison
 * - Gestion des adresses et délais
 * - Workflow de validation
 */
class OMSManager extends BaseManager {
    constructor() {
        super();
        
        this.orderItems = new Map(); // Articles de la commande
        this.nextItemIndex = 0;
        this.isEditMode = false;
        
        // Configuration OMS spécifique
        this.allowBackorders = true; // Autoriser les commandes même si stock insuffisant
        this.requireShippingAddress = true;
        this.defaultShippingCost = 0;
        this.defaultTaxRate = 0.1925; // 19.25% par défaut
        
        this.initOMS();
    }

    initOMS() {
        console.log('Initialisation de l\'OMS Manager');
        
        this.isEditMode = document.querySelector('input[name="_method"][value="PUT"]') !== null;
        
        if (this.isEditMode) {
            this.loadExistingOrderItems();
        } else {
            // Initialiser avec un premier item vide
            this.nextItemIndex = 1;
        }
        
        this.bindOMSEvents();
        this.updateOrderTotals();
        
        console.log('OMS Manager initialisé', {
            mode: this.isEditMode ? 'edition' : 'creation',
            items: this.orderItems.size,
            allowBackorders: this.allowBackorders
        });
    }

    bindOMSEvents() {
        // Gestion des événements spécifiques OMS
        document.addEventListener('click', (e) => this.handleOMSClick(e));
        document.addEventListener('change', (e) => this.handleOMSChange(e));
        document.addEventListener('input', (e) => this.handleOMSInput(e));

        // Validation formulaire
        const form = document.getElementById('orderForm');
        if (form) {
            form.addEventListener('submit', (e) => {
                if (!this.validateOrderForm()) {
                    e.preventDefault();
                }
            });
        }
    }

    handleOMSClick(e) {
        // Ajouter un nouvel item
        if (e.target.matches('#addItem') || e.target.closest('#addItem')) {
            e.preventDefault();
            this.addOrderItem();
            return;
        }

        // Supprimer un item
        if (e.target.matches('.remove-item') || e.target.closest('.remove-item')) {
            e.preventDefault();
            const orderItem = e.target.closest('.order-item');
            this.removeOrderItem(orderItem);
            return;
        }
    }

    handleOMSChange(e) {
        // Sélection de produit
        if (e.target.matches('.product-select')) {
            this.handleProductSelection(e.target);
            return;
        }

        // Changement de client
        if (e.target.matches('#customer_id')) {
            this.handleCustomerChange(e.target);
            return;
        }

        // Application de la TVA
        if (e.target.matches('#apply_tax')) {
            this.toggleTaxField();
            return;
        }

        // Méthode de paiement
        if (e.target.matches('#payment_method')) {
            this.handlePaymentMethodChange(e.target);
            return;
        }
    }

    handleOMSInput(e) {
        // Quantité
        if (e.target.matches('.quantity-input')) {
            this.handleQuantityChange(e.target);
            return;
        }

        // Prix unitaire
        if (e.target.matches('.price-input')) {
            this.handlePriceChange(e.target);
            return;
        }

        // Frais de livraison
        if (e.target.matches('#shipping_cost')) {
            this.updateOrderTotals();
            return;
        }

        // Taux de TVA
        if (e.target.matches('#tax_rate')) {
            this.updateTaxRateDisplay();
            this.updateOrderTotals();
            return;
        }
    }

    // ===== GESTION DES ARTICLES DE COMMANDE =====

    addOrderItem() {
        const orderItemsContainer = document.getElementById('orderItems');
        if (!orderItemsContainer) return;

        const newItem = this.createOrderItemHTML(this.nextItemIndex);
        const itemElement = document.createElement('div');
        itemElement.innerHTML = newItem;
        
        orderItemsContainer.appendChild(itemElement.firstElementChild);
        
        // Ajouter les event listeners
        this.addItemEventListeners(orderItemsContainer.lastElementChild);
        
        this.nextItemIndex++;
        this.updateRemoveButtons();
    }

    createOrderItemHTML(index) {
        const productsOptions = this.generateProductOptions();
        
        return `
            <div class="order-item border rounded p-3 mb-3" data-item-index="${index}">
                <div class="row align-items-center">
                    <div class="col-md-4">
                        <label class="form-label">Produit</label>
                        <select class="form-select product-select" name="items[${index}][product_id]" required>
                            <option value="">Sélectionnez un produit</option>
                            ${productsOptions}
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Quantité</label>
                        <input type="number" class="form-control quantity-input" 
                               name="items[${index}][quantity]" min="1" value="1" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Prix unitaire (XAF)</label>
                        <input type="number" class="form-control price-input" 
                               name="items[${index}][unit_price]" min="0" step="0.01" required readonly>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Total</label>
                        <input type="text" class="form-control total-display" readonly value="0 XAF">
                    </div>
                    <div class="col-md-1">
                        <label class="form-label">&nbsp;</label>
                        <button type="button" class="btn btn-danger btn-sm remove-item d-block">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-12">
                        <div class="stock-info text-muted small" style="display: none;">
                            <i class="fas fa-info-circle"></i>
                            <span class="stock-message"></span>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }

    generateProductOptions() {
        const productsData = window.productsData || [];
        
        if (!Array.isArray(productsData) || productsData.length === 0) {
            console.warn('Aucun produit disponible dans window.productsData');
            return '';
        }

        return productsData.map(product => {
            const price = product.price || product.selling_price || product.unit_price || 0;
            const stock = product.quantity || product.stock_quantity || 0;
            
            return `<option value="${product.id}" 
                            data-price="${price}" 
                            data-stock="${stock}"
                            data-name="${this.escapeHtml(product.name)}">
                        ${this.escapeHtml(product.name)} (Stock: ${stock})
                    </option>`;
        }).join('');
    }

    removeOrderItem(itemElement) {
        const items = document.querySelectorAll('.order-item');
        
        if (items.length > 1) {
            itemElement.remove();
            this.updateRemoveButtons();
            this.updateOrderTotals();
        } else {
            this.showNotification('Au moins un article est requis', 'warning');
        }
    }

    addItemEventListeners(itemElement) {
        const productSelect = itemElement.querySelector('.product-select');
        const quantityInput = itemElement.querySelector('.quantity-input');
        const priceInput = itemElement.querySelector('.price-input');
        const removeBtn = itemElement.querySelector('.remove-item');

        if (productSelect) {
            productSelect.addEventListener('change', () => this.handleProductSelection(productSelect));
        }

        if (quantityInput) {
            quantityInput.addEventListener('input', () => this.handleQuantityChange(quantityInput));
        }

        if (priceInput) {
            priceInput.addEventListener('input', () => this.handlePriceChange(priceInput));
        }

        if (removeBtn) {
            removeBtn.addEventListener('click', (e) => {
                e.preventDefault();
                this.removeOrderItem(itemElement);
            });
        }
    }

    updateRemoveButtons() {
        const items = document.querySelectorAll('.order-item');
        items.forEach(item => {
            const removeBtn = item.querySelector('.remove-item');
            if (removeBtn) {
                removeBtn.style.display = items.length > 1 ? 'block' : 'none';
            }
        });
    }

    // ===== GESTION DES SÉLECTIONS ET CALCULS =====

    handleProductSelection(selectElement) {
        const itemElement = selectElement.closest('.order-item');
        const selectedOption = selectElement.options[selectElement.selectedIndex];
        
        if (selectedOption.value) {
            const price = parseFloat(selectedOption.dataset.price) || 0;
            const stock = parseInt(selectedOption.dataset.stock) || 0;
            
            // Mettre à jour le prix
            const priceInput = itemElement.querySelector('.price-input');
            if (priceInput) {
                priceInput.value = price.toFixed(2);
            }

            // Afficher les informations de stock
            this.updateStockInfo(itemElement, selectedOption.dataset.name, stock);
            
            this.calculateItemTotal(itemElement);
        } else {
            // Réinitialiser si aucun produit sélectionné
            this.resetItemFields(itemElement);
        }
        
        this.updateOrderTotals();
    }

    updateStockInfo(itemElement, productName, stock) {
        const stockInfo = itemElement.querySelector('.stock-info');
        const stockMessage = itemElement.querySelector('.stock-message');
        
        if (stockInfo && stockMessage) {
            if (stock <= 0) {
                stockMessage.textContent = `${productName} - Rupture de stock. Livraison différée possible.`;
                stockInfo.className = 'stock-info text-warning small';
                stockInfo.style.display = 'block';
            } else if (stock <= 5) {
                stockMessage.textContent = `${productName} - Stock faible (${stock} unités).`;
                stockInfo.className = 'stock-info text-warning small';
                stockInfo.style.display = 'block';
            } else {
                stockMessage.textContent = `${productName} - Stock disponible (${stock} unités).`;
                stockInfo.className = 'stock-info text-success small';
                stockInfo.style.display = 'block';
            }
        }
    }

    resetItemFields(itemElement) {
        const priceInput = itemElement.querySelector('.price-input');
        const totalDisplay = itemElement.querySelector('.total-display');
        const stockInfo = itemElement.querySelector('.stock-info');

        if (priceInput) priceInput.value = '';
        if (totalDisplay) totalDisplay.value = '0 XAF';
        if (stockInfo) stockInfo.style.display = 'none';

        this.updateOrderTotals();
    }

    handleQuantityChange(quantityInput) {
        const itemElement = quantityInput.closest('.order-item');
        this.calculateItemTotal(itemElement);
        this.updateOrderTotals();
    }

    handlePriceChange(priceInput) {
        const itemElement = priceInput.closest('.order-item');
        this.calculateItemTotal(itemElement);
        this.updateOrderTotals();
    }

    calculateItemTotal(itemElement) {
        const quantityInput = itemElement.querySelector('.quantity-input');
        const priceInput = itemElement.querySelector('.price-input');
        const totalDisplay = itemElement.querySelector('.total-display');

        if (quantityInput && priceInput && totalDisplay) {
            const quantity = parseFloat(quantityInput.value) || 0;
            const price = parseFloat(priceInput.value) || 0;
            const total = quantity * price;
            
            totalDisplay.value = this.formatPrice(total) + ' XAF';
        }
    }

    // ===== GESTION DE LA TVA ET DES TOTAUX =====

    toggleTaxField() {
        const applyTax = document.getElementById('apply_tax');
        const taxRateField = document.getElementById('tax_rate');
        const taxRow = document.getElementById('taxRow');
        
        if (applyTax && taxRateField && taxRow) {
            if (applyTax.checked) {
                taxRateField.disabled = false;
                taxRow.style.display = 'table-row';
            } else {
                taxRateField.disabled = true;
                taxRow.style.display = 'none';
            }
        }
        
        this.updateOrderTotals();
    }

    updateTaxRateDisplay() {
        const taxRate = document.getElementById('tax_rate');
        const taxRateDisplay = document.getElementById('taxRateDisplay');
        
        if (taxRate && taxRateDisplay) {
            taxRateDisplay.textContent = taxRate.value;
        }
    }

    updateTotals() {
        this.updateOrderTotals();
    }

    updateOrderTotals() {
        let subtotal = 0;
        
        // Calculer le sous-total
        document.querySelectorAll('.order-item').forEach(item => {
            const quantityInput = item.querySelector('.quantity-input');
            const priceInput = item.querySelector('.price-input');
            
            if (quantityInput && priceInput && quantityInput.value && priceInput.value) {
                const quantity = parseFloat(quantityInput.value) || 0;
                const price = parseFloat(priceInput.value) || 0;
                subtotal += quantity * price;
            }
        });

        // Frais de livraison
        const shippingCostInput = document.getElementById('shipping_cost');
        const shippingCost = shippingCostInput ? (parseFloat(shippingCostInput.value) || 0) : 0;
        
        // TVA
        let taxAmount = 0;
        const applyTax = document.getElementById('apply_tax');
        if (applyTax && applyTax.checked) {
            const taxRateInput = document.getElementById('tax_rate');
            const taxRate = taxRateInput ? (parseFloat(taxRateInput.value) || 0) : 0;
            taxAmount = (subtotal * taxRate) / 100;
        }
        
        const total = subtotal + taxAmount + shippingCost;

        // Mettre à jour l'affichage
        this.updateOrderSummaryDisplay(subtotal, taxAmount, shippingCost, total);
    }

    updateOrderSummaryDisplay(subtotal, tax, shipping, total) {
        const elements = {
            subtotal: document.getElementById('subtotalDisplay'),
            tax: document.getElementById('taxDisplay'),
            shipping: document.getElementById('shippingDisplay'),
            total: document.getElementById('totalDisplay')
        };

        if (elements.subtotal) {
            elements.subtotal.textContent = this.formatPrice(subtotal) + ' XAF';
        }
        if (elements.tax) {
            elements.tax.textContent = this.formatPrice(tax) + ' XAF';
        }
        if (elements.shipping) {
            elements.shipping.textContent = this.formatPrice(shipping) + ' XAF';
        }
        if (elements.total) {
            elements.total.textContent = this.formatPrice(total) + ' XAF';
        }
    }

    // ===== GESTION DES CLIENTS ET ADRESSES =====

    handleCustomerChange(customerSelect) {
        const selectedOption = customerSelect.options[customerSelect.selectedIndex];
        
        if (selectedOption.value) {
            const email = selectedOption.dataset.email;
            const phone = selectedOption.dataset.phone;
            
            // Pré-remplir l'adresse si disponible
            this.prefillCustomerData(email, phone);
            
            console.log('Client sélectionné:', {
                id: selectedOption.value,
                name: selectedOption.textContent,
                email: email,
                phone: phone
            });
        }
    }

    prefillCustomerData(email, phone) {
        // Cette méthode peut être étendue pour récupérer
        // l'adresse par défaut du client via AJAX
        console.log('Données client:', { email, phone });
    }

    handlePaymentMethodChange(paymentSelect) {
        const method = paymentSelect.value;
        
        // Logique spécifique selon la méthode de paiement
        switch(method) {
            case 'mobile_money':
                this.showNotification('N\'oubliez pas de confirmer le paiement Mobile Money', 'info');
                break;
            case 'transfer':
                this.showNotification('Virement bancaire - Confirmation requise', 'info');
                break;
            case 'card':
                this.showNotification('Paiement par carte - Terminal requis', 'info');
                break;
        }
    }

    // ===== VALIDATION SPÉCIFIQUE OMS =====

    validateOrderForm() {
        let isValid = true;
        const errors = [];

        // Vérifier le client
        const customerSelect = document.getElementById('customer_id');
        if (!customerSelect || !customerSelect.value) {
            errors.push('Veuillez sélectionner un client');
            isValid = false;
        }

        // Vérifier la méthode de paiement
        const paymentMethod = document.getElementById('payment_method');
        if (!paymentMethod || !paymentMethod.value) {
            errors.push('Veuillez sélectionner une méthode de paiement');
            isValid = false;
        }

        // Vérifier l'adresse de livraison
        if (this.requireShippingAddress) {
            const shippingAddress = document.getElementById('shipping_address');
            if (!shippingAddress || !shippingAddress.value.trim()) {
                errors.push('Veuillez saisir l\'adresse de livraison');
                isValid = false;
            }
        }

        // Vérifier les articles
        const validItems = this.validateOrderItems();
        if (!validItems.isValid) {
            errors.push(...validItems.errors);
            isValid = false;
        }

        // Afficher les erreurs
        if (!isValid) {
            this.showNotification(errors.join(', '), 'error', 6000);
        }

        return isValid;
    }

    validateOrderItems() {
        const items = document.querySelectorAll('.order-item');
        const errors = [];
        let hasValidItems = false;

        items.forEach((item, index) => {
            const productSelect = item.querySelector('.product-select');
            const quantityInput = item.querySelector('.quantity-input');
            const priceInput = item.querySelector('.price-input');

            if (productSelect && productSelect.value) {
                hasValidItems = true;

                // Vérifier la quantité
                const quantity = parseInt(quantityInput?.value) || 0;
                if (quantity <= 0) {
                    errors.push(`Article ${index + 1}: quantité invalide`);
                }

                // Vérifier le prix
                const price = parseFloat(priceInput?.value) || 0;
                if (price < 0) {
                    errors.push(`Article ${index + 1}: prix invalide`);
                }

                // Vérification stock (avertissement seulement si backorders non autorisés)
                if (!this.allowBackorders) {
                    const selectedOption = productSelect.options[productSelect.selectedIndex];
                    const stock = parseInt(selectedOption.dataset.stock) || 0;
                    
                    if (quantity > stock) {
                        errors.push(`Article ${index + 1}: quantité supérieure au stock (${stock})`);
                    }
                }
            }
        });

        if (!hasValidItems) {
            errors.push('Veuillez ajouter au moins un article à la commande');
        }

        return {
            isValid: errors.length === 0,
            errors: errors
        };
    }

    // ===== CALCULS AVANCÉS OMS =====

    calculateShippingCost(address, totalWeight = 0) {
        // Logique de calcul des frais de port selon l'adresse
        // Cette méthode peut être étendue avec une API de calcul
        
        let shippingCost = this.defaultShippingCost;
        
        if (address && address.toLowerCase().includes('douala')) {
            shippingCost = 1000; // 1000 XAF pour Douala
        } else if (address && address.toLowerCase().includes('yaoundé')) {
            shippingCost = 1500; // 1500 XAF pour Yaoundé
        } else {
            shippingCost = 2500; // 2500 XAF autres villes
        }

        return shippingCost;
    }

    estimateDeliveryDate(shippingAddress, shippingMethod = 'standard') {
        // Estimation des délais de livraison
        const now = new Date();
        let deliveryDays = 3; // Délai par défaut

        if (shippingAddress) {
            if (shippingAddress.toLowerCase().includes('douala') || 
                shippingAddress.toLowerCase().includes('yaoundé')) {
                deliveryDays = 2; // Villes principales
            } else {
                deliveryDays = 5; // Autres localités
            }
        }

        if (shippingMethod === 'express') {
            deliveryDays = Math.max(1, deliveryDays - 1);
        }

        const deliveryDate = new Date(now);
        deliveryDate.setDate(now.getDate() + deliveryDays);

        return {
            estimatedDays: deliveryDays,
            estimatedDate: deliveryDate.toLocaleDateString('fr-FR'),
            method: shippingMethod
        };
    }

    // ===== GESTION DES DONNÉES EXISTANTES =====

    loadExistingOrderItems() {
        document.querySelectorAll('.order-item').forEach((item, index) => {
            const productSelect = item.querySelector('.product-select');
            const quantityInput = item.querySelector('.quantity-input');
            const priceInput = item.querySelector('.price-input');
            
            if (productSelect && productSelect.value) {
                const productId = parseInt(productSelect.value);
                const selectedOption = productSelect.selectedOptions[0];
                
                const itemData = {
                    id: productId,
                    name: selectedOption.textContent.split('(')[0].trim(),
                    price: parseFloat(priceInput?.value || selectedOption.dataset.price || 0),
                    stock_quantity: parseInt(selectedOption.dataset.stock || 0),
                    quantity: parseInt(quantityInput?.value || 1),
                    itemIndex: index
                };
                
                this.orderItems.set(productId, itemData);
                this.nextItemIndex = Math.max(this.nextItemIndex, index + 1);
                
                // Calculer le total de l'item
                this.calculateItemTotal(item);
            }
        });

        // Initialiser l'affichage de la TVA
        this.toggleTaxField();
    }

    // ===== FONCTIONNALITÉS AVANCÉES OMS =====

    generateOrderSummary() {
        const items = Array.from(this.orderItems.values());
        const customer = this.getCurrentCustomer();
        const totals = this.calculateOrderTotals();

        return {
            customer: customer,
            items: items,
            totals: totals,
            shipping: {
                address: document.getElementById('shipping_address')?.value,
                cost: parseFloat(document.getElementById('shipping_cost')?.value) || 0
            },
            payment: {
                method: document.getElementById('payment_method')?.value
            },
            notes: document.getElementById('notes')?.value,
            createdAt: new Date().toISOString()
        };
    }

    getCurrentCustomer() {
        const customerSelect = document.getElementById('customer_id');
        if (customerSelect && customerSelect.value) {
            const selectedOption = customerSelect.options[customerSelect.selectedIndex];
            return {
                id: selectedOption.value,
                name: selectedOption.textContent,
                email: selectedOption.dataset.email,
                phone: selectedOption.dataset.phone
            };
        }
        return null;
    }

    calculateOrderTotals() {
        let subtotal = 0;
        
        document.querySelectorAll('.order-item').forEach(item => {
            const quantityInput = item.querySelector('.quantity-input');
            const priceInput = item.querySelector('.price-input');
            
            if (quantityInput && priceInput && quantityInput.value && priceInput.value) {
                const quantity = parseFloat(quantityInput.value) || 0;
                const price = parseFloat(priceInput.value) || 0;
                subtotal += quantity * price;
            }
        });

        const shippingCost = parseFloat(document.getElementById('shipping_cost')?.value) || 0;
        
        let taxAmount = 0;
        const applyTax = document.getElementById('apply_tax');
        if (applyTax && applyTax.checked) {
            const taxRate = parseFloat(document.getElementById('tax_rate')?.value) || 0;
            taxAmount = (subtotal * taxRate) / 100;
        }
        
        const total = subtotal + taxAmount + shippingCost;

        return {
            subtotal,
            tax: taxAmount,
            shipping: shippingCost,
            total
        };
    }

    // ===== FONCTIONNALITÉS D'EXPORT ET SAUVEGARDE =====

    saveOrderDraft() {
        try {
            const orderData = this.generateOrderSummary();
            const drafts = JSON.parse(localStorage.getItem('orderDrafts') || '[]');
            
            drafts.push({
                id: Date.now(),
                data: orderData,
                timestamp: new Date().toISOString()
            });
            
            localStorage.setItem('orderDrafts', JSON.stringify(drafts));
            this.showNotification('Brouillon de commande sauvegardé', 'success');
            
            return true;
        } catch (error) {
            this.handleError(error, 'Sauvegarde brouillon');
            return false;
        }
    }

    exportOrderData() {
        try {
            const orderData = this.generateOrderSummary();
            
            const blob = new Blob([JSON.stringify(orderData, null, 2)], { 
                type: 'application/json' 
            });
            
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `commande_${new Date().toISOString().split('T')[0]}.json`;
            
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            URL.revokeObjectURL(url);
            
            this.showNotification('Commande exportée en JSON', 'success');
        } catch (error) {
            this.handleError(error, 'Export commande');
        }
    }

    // ===== UTILITAIRES SPÉCIFIQUES OMS =====

    formatCurrency(amount) {
        return this.formatPrice(amount) + ' XAF';
    }

    getOrderStats() {
        const items = document.querySelectorAll('.order-item');
        let totalItems = 0;
        let totalQuantity = 0;
        let uniqueProducts = 0;

        items.forEach(item => {
            const productSelect = item.querySelector('.product-select');
            const quantityInput = item.querySelector('.quantity-input');

            if (productSelect && productSelect.value) {
                uniqueProducts++;
                totalQuantity += parseInt(quantityInput?.value) || 0;
            }
        });

        return {
            uniqueProducts,
            totalQuantity,
            averageQuantityPerProduct: uniqueProducts > 0 ? totalQuantity / uniqueProducts : 0
        };
    }

    // ===== DEBUG ET DIAGNOSTIC =====

    debugOrderState() {
        const orderSummary = this.generateOrderSummary();
        const stats = this.getOrderStats();
        
        console.group('État de la commande OMS');
        console.log('Résumé:', orderSummary);
        console.log('Statistiques:', stats);
        console.log('Articles:', this.orderItems);
        console.log('Validation:', this.validateOrderItems());
        console.groupEnd();
    }
}

// ===== INITIALISATION AUTOMATIQUE =====

document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM chargé, initialisation de l\'OMS Manager...');
    
    if (!window.omsManager && document.getElementById('orderForm')) {
        window.omsManager = new OMSManager();
        console.log('OMS Manager initialisé');
    }
});

// Export
if (typeof module !== 'undefined' && module.exports) {
    module.exports = OMSManager;
}
window.OMSManager = OMSManager;