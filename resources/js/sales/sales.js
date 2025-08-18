// resources/js/sales.js
// Interface de vente JavaScript améliorée

class SalesInterface {
    constructor() {
        this.cart = [];
        this.products = [];
        this.customers = [];
        this.currentCustomer = null;
        this.currentSale = null;
        this.paymentMethod = 'cash';
        this.searchTimeout = null;
        
        this.init();
    }

    init() {
        this.loadProducts();
        this.loadCustomers();
        this.setupEventListeners();
        this.updateDisplay();
        this.loadSalesHistory();
    }

    // ===== GESTION DES PRODUITS =====
    loadProducts() {
        // Simulation de données produits (remplacer par appel API)
        this.products = [
            { id: 1, name: 'Laptop Dell XPS 13', price: 1299.99, sku: 'DELL-XPS-13', stock: 15, category: 'Electronics' },
            { id: 2, name: 'iPhone 14 Pro', price: 999.99, sku: 'IPHONE-14-PRO', stock: 8, category: 'Electronics' },
            { id: 3, name: 'Samsung 55" Smart TV', price: 699.99, sku: 'SAMSUNG-TV-55', stock: 12, category: 'Electronics' },
            { id: 4, name: 'Nike Air Max 270', price: 149.99, sku: 'NIKE-AM-270', stock: 25, category: 'Footwear' },
            { id: 5, name: 'Adidas Ultraboost 22', price: 179.99, sku: 'ADIDAS-UB-22', stock: 18, category: 'Footwear' },
            { id: 6, name: 'Canon EOS R5', price: 2499.99, sku: 'CANON-R5', stock: 5, category: 'Photography' },
            { id: 7, name: 'MacBook Pro M2', price: 1999.99, sku: 'MBP-M2-14', stock: 10, category: 'Electronics' },
            { id: 8, name: 'Sony WH-1000XM4', price: 299.99, sku: 'SONY-WH1000XM4', stock: 20, category: 'Audio' }
        ];
    }

    loadCustomers() {
        // Simulation de données clients (remplacer par appel API)
        this.customers = [
            { id: 1, name: 'Jean Dupont', email: 'jean.dupont@email.com', phone: '0123456789' },
            { id: 2, name: 'Marie Martin', email: 'marie.martin@email.com', phone: '0987654321' },
            { id: 3, name: 'Pierre Durand', email: 'pierre.durand@email.com', phone: '0147258369' },
            { id: 4, name: 'Sophie Leclerc', email: 'sophie.leclerc@email.com', phone: '0369258147' }
        ];
    }

    // ===== RECHERCHE DE PRODUITS =====
    setupProductSearch() {
        const searchInput = document.getElementById('product-search');
        const resultsContainer = document.getElementById('product_results');

        if (!searchInput || !resultsContainer) return;

        searchInput.addEventListener('input', (e) => {
            const query = e.target.value.trim();
            
            if (this.searchTimeout) {
                clearTimeout(this.searchTimeout);
            }

            this.searchTimeout = setTimeout(() => {
                if (query.length >= 2) {
                    this.searchProducts(query);
                } else {
                    resultsContainer.style.display = 'none';
                }
            }, 300);
        });

        // Fermer les résultats quand on clique ailleurs
        document.addEventListener('click', (e) => {
            if (!searchInput.contains(e.target) && !resultsContainer.contains(e.target)) {
                resultsContainer.style.display = 'none';
            }
        });
    }

    searchProducts(query) {
        const resultsContainer = document.getElementById('product_results');
        if (!resultsContainer) return;

        const filteredProducts = this.products.filter(product => 
            product.name.toLowerCase().includes(query.toLowerCase()) ||
            product.sku.toLowerCase().includes(query.toLowerCase()) ||
            product.category.toLowerCase().includes(query.toLowerCase())
        );

        if (filteredProducts.length > 0) {
            resultsContainer.innerHTML = filteredProducts.map(product => `
                <div class="product-result-item" data-product-id="${product.id}">
                    <div>
                        <div class="product-name">${product.name}</div>
                        <div class="text-muted" style="font-size: 12px;">${product.sku} - Stock: ${product.stock}</div>
                    </div>
                    <div class="product-price">${this.formatPrice(product.price)}</div>
                </div>
            `).join('');

            // Ajouter les événements de clic
            resultsContainer.querySelectorAll('.product-result-item').forEach(item => {
                item.addEventListener('click', () => {
                    const productId = parseInt(item.dataset.productId);
                    this.addToCart(productId);
                    resultsContainer.style.display = 'none';
                    document.getElementById('product-search').value = '';
                });
            });

            resultsContainer.style.display = 'block';
        } else {
            resultsContainer.innerHTML = '<div class="product-result-item">Aucun produit trouvé</div>';
            resultsContainer.style.display = 'block';
        }
    }

    // ===== GESTION DU PANIER =====
    addToCart(productId, quantity = 1) {
        const product = this.products.find(p => p.id === productId);
        if (!product) return;

        const existingItem = this.cart.find(item => item.product.id === productId);
        
        if (existingItem) {
            existingItem.quantity += quantity;
            existingItem.totalPrice = existingItem.unitPrice * existingItem.quantity;
        } else {
            this.cart.push({
                product: product,
                quantity: quantity,
                unitPrice: product.price,
                totalPrice: product.price * quantity
            });
        }

        this.updateDisplay();
        this.showNotification(`${product.name} ajouté au panier`, 'success');
    }

    removeFromCart(productId) {
        const index = this.cart.findIndex(item => item.product.id === productId);
        if (index > -1) {
            const removedItem = this.cart[index];
            this.cart.splice(index, 1);
            this.updateDisplay();
            this.showNotification(`${removedItem.product.name} supprimé du panier`, 'info');
        }
    }

    updateQuantity(productId, newQuantity) {
        const item = this.cart.find(item => item.product.id === productId);
        if (item && newQuantity > 0) {
            item.quantity = newQuantity;
            item.totalPrice = item.unitPrice * newQuantity;
            this.updateDisplay();
        }
    }

    clearCart() {
        this.cart = [];
        this.updateDisplay();
        this.showNotification('Panier vidé', 'info');
    }

    // ===== MISE À JOUR DE L'AFFICHAGE =====
    updateDisplay() {
        this.updateCartItems();
        this.updateCartSummary();
        this.updateItemsCount();
    }

    updateCartItems() {
        const container = document.querySelector('.sale-items-list');
        if (!container) return;

        if (this.cart.length === 0) {
            container.innerHTML = `
                <div class="text-center text-muted" style="padding: 40px;">
                    <div style="font-size: 48px; margin-bottom: 10px;">🛒</div>
                    <div>Votre panier est vide</div>
                    <div style="font-size: 14px; margin-top: 5px;">Recherchez un produit pour commencer</div>
                </div>
            `;
            return;
        }

        container.innerHTML = this.cart.map(item => `
            <div class="sale-item" data-product-id="${item.product.id}">
                <div class="item-info">
                    <div class="item-name">${item.product.name}</div>
                    <div class="item-sku">SKU: ${item.product.sku}</div>
                </div>
                <div class="item-controls">
                    <div class="quantity-control">
                        <button class="qty-btn" onclick="salesInterface.updateQuantity(${item.product.id}, ${item.quantity - 1})">−</button>
                        <input type="number" class="qty-input" value="${item.quantity}" 
                               onchange="salesInterface.updateQuantity(${item.product.id}, parseInt(this.value))" min="1">
                        <button class="qty-btn" onclick="salesInterface.updateQuantity(${item.product.id}, ${item.quantity + 1})">+</button>
                    </div>
                    <div class="item-price">${this.formatPrice(item.totalPrice)}</div>
                    <button class="remove-item" onclick="salesInterface.removeFromCart(${item.product.id})">
                        ✕
                    </button>
                </div>
            </div>
        `).join('');
    }

    updateCartSummary() {
        const subtotal = this.calculateSubtotal();
        const tax = this.calculateTax(subtotal);
        const total = subtotal + tax;

        const summaryContainer = document.querySelector('.cart-summary');
        if (!summaryContainer) return;

        const summaryHTML = `
            <h3 class="summary-title">Résumé de la vente</h3>
            <div class="summary-row">
                <span class="summary-label">Sous-total:</span>
                <span class="summary-value">${this.formatPrice(subtotal)}</span>
            </div>
            <div class="summary-row">
                <span class="summary-label">TVA (20%):</span>
                <span class="summary-value">${this.formatPrice(tax)}</span>
            </div>
            <div class="summary-row summary-total">
                <span class="summary-label">Total:</span>
                <span class="summary-value">${this.formatPrice(total)}</span>
            </div>
            
            <div class="payment-section">
                <div class="payment-methods">
                    <button class="payment-method ${this.paymentMethod === 'cash' ? 'active' : ''}" 
                            onclick="salesInterface.setPaymentMethod('cash')">
                        💵 Espèces
                    </button>
                    <button class="payment-method ${this.paymentMethod === 'card' ? 'active' : ''}" 
                            onclick="salesInterface.setPaymentMethod('card')">
                        💳 Carte
                    </button>
                </div>
                
                ${this.paymentMethod === 'cash' ? this.renderCashPayment(total) : this.renderCardPayment()}
                
                <div class="action-buttons">
                    <button class="btn btn-secondary" onclick="salesInterface.saveDraft()">
                        Brouillon
                    </button>
                    <button class="btn btn-success" onclick="salesInterface.completeSale()" 
                            ${this.cart.length === 0 ? 'disabled' : ''}>
                        Finaliser
                    </button>
                </div>
            </div>
        `;

        summaryContainer.innerHTML = summaryHTML;
    }

    updateItemsCount() {
        const countElement = document.querySelector('.items-count');
        if (countElement) {
            const totalItems = this.cart.reduce((sum, item) => sum + item.quantity, 0);
            countElement.textContent = totalItems;
        }
    }

    // ===== CALCULS =====
    calculateSubtotal() {
        return this.cart.reduce((sum, item) => sum + item.totalPrice, 0);
    }

    calculateTax(subtotal) {
        return subtotal * 0.20; // TVA 20%
    }

    // ===== MÉTHODES DE PAIEMENT =====
    setPaymentMethod(method) {
        this.paymentMethod = method;
        this.updateCartSummary();
    }

    renderCashPayment(total) {
        return `
            <div style="margin-top: 15px;">
                <input type="number" class="payment-input" id="cash-received" 
                       placeholder="Montant reçu" step="0.01" min="${total.toFixed(2)}"
                       onchange="salesInterface.calculateChange()">
                <div id="change-display" style="margin-top: 10px; font-weight: 600;"></div>
            </div>
        `;
    }

    renderCardPayment() {
        return `
            <div style="margin-top: 15px;">
                <input type="text" class="payment-input" placeholder="Numéro de carte" maxlength="19">
                <div style="display: flex; gap: 10px; margin-top: 10px;">
                    <input type="text" class="payment-input" placeholder="MM/AA" maxlength="5" style="width: 100px;">
                    <input type="text" class="payment-input" placeholder="CVV" maxlength="3" style="width: 80px;">
                </div>
            </div>
        `;
    }

    calculateChange() {
        const cashReceived = parseFloat(document.getElementById('cash-received').value) || 0;
        const total = this.calculateSubtotal() + this.calculateTax(this.calculateSubtotal());
        const change = cashReceived - total;
        
        const changeDisplay = document.getElementById('change-display');
        if (changeDisplay) {
            if (change >= 0) {
                changeDisplay.innerHTML = `<span style="color: var(--success-color);">Monnaie à rendre: ${this.formatPrice(change)}</span>`;
            } else {
                changeDisplay.innerHTML = `<span style="color: var(--danger-color);">Montant insuffisant: ${this.formatPrice(Math.abs(change))}</span>`;
            }
        }
    }

    // ===== GESTION DES CLIENTS =====
    setupCustomerSearch() {
        const customerSearch = document.getElementById('customer-search');
        const customerResults = document.getElementById('customer-results');
        
        if (!customerSearch) return;

        customerSearch.addEventListener('input', (e) => {
            const query = e.target.value.trim();
            if (query.length >= 2) {
                this.searchCustomers(query);
            } else {
                if (customerResults) customerResults.style.display = 'none';
            }
        });

        // Fermer les résultats quand on clique ailleurs
        document.addEventListener('click', (e) => {
            if (customerResults && !customerSearch.contains(e.target) && !customerResults.contains(e.target)) {
                customerResults.style.display = 'none';
            }
        });
    }

    searchCustomers(query) {
        const customerResults = document.getElementById('customer-results');
        
        const filteredCustomers = this.customers.filter(customer => 
            customer.name.toLowerCase().includes(query.toLowerCase()) ||
            customer.email.toLowerCase().includes(query.toLowerCase()) ||
            customer.phone.includes(query)
        );

        if (customerResults) {
            if (filteredCustomers.length > 0) {
                customerResults.innerHTML = filteredCustomers.map(customer => `
                    <div class="customer-result-item" data-customer-id="${customer.id}">
                        <div>
                            <div class="customer-name">${customer.name}</div>
                            <div class="customer-contact">${customer.email} - ${customer.phone}</div>
                        </div>
                    </div>
                `).join('');

                // Ajouter les événements de clic
                customerResults.querySelectorAll('.customer-result-item').forEach(item => {
                    item.addEventListener('click', () => {
                        const customerId = parseInt(item.dataset.customerId);
                        this.selectCustomer(customerId);
                        customerResults.style.display = 'none';
                    });
                });

                customerResults.style.display = 'block';
            } else {
                customerResults.innerHTML = '<div class="customer-result-item">Aucun client trouvé</div>';
                customerResults.style.display = 'block';
            }
        }

        console.log('Clients trouvés:', filteredCustomers);
    }

    selectCustomer(customerId) {
        this.currentCustomer = this.customers.find(c => c.id === customerId);
        this.updateCustomerDisplay();
        this.showNotification(`Client sélectionné: ${this.currentCustomer.name}`, 'success');
    }

    updateCustomerDisplay() {
        const customerInfo = document.querySelector('.customer-info');
        if (customerInfo && this.currentCustomer) {
            const nameInput = customerInfo.querySelector('[name="customer-name"]');
            const emailInput = customerInfo.querySelector('[name="customer-email"]');
            const phoneInput = customerInfo.querySelector('[name="customer-phone"]');
            
            if (nameInput) nameInput.value = this.currentCustomer.name;
            if (emailInput) emailInput.value = this.currentCustomer.email;
            if (phoneInput) phoneInput.value = this.currentCustomer.phone;
        }

        // Mettre à jour l'affichage du client sélectionné
        const customerDisplay = document.querySelector('.selected-customer');
        if (customerDisplay) {
            if (this.currentCustomer) {
                customerDisplay.innerHTML = `
                    <div class="customer-selected">
                        <strong>${this.currentCustomer.name}</strong>
                        <button class="btn-clear-customer" onclick="salesInterface.clearCustomer()">✕</button>
                    </div>
                `;
            } else {
                customerDisplay.innerHTML = '<div class="no-customer">Aucun client sélectionné</div>';
            }
        }
    }

    clearCustomer() {
        this.currentCustomer = null;
        this.updateCustomerDisplay();
        document.getElementById('customer-search').value = '';
        this.showNotification('Client déselectionné', 'info');
    }

    // ===== FINALISATION DE VENTE =====
    saveDraft() {
        if (this.cart.length === 0) {
            this.showNotification('Aucun article dans le panier', 'warning');
            return;
        }

        const draft = {
            id: Date.now(),
            items: [...this.cart],
            customer: this.currentCustomer,
            subtotal: this.calculateSubtotal(),
            tax: this.calculateTax(this.calculateSubtotal()),
            total: this.calculateSubtotal() + this.calculateTax(this.calculateSubtotal()),
            paymentMethod: this.paymentMethod,
            status: 'draft',
            createdAt: new Date()
        };

        // Sauvegarder en localStorage ou envoyer à l'API
        try {
            const drafts = JSON.parse(localStorage.getItem('salesDrafts') || '[]');
            drafts.push(draft);
            localStorage.setItem('salesDrafts', JSON.stringify(drafts));
            this.showNotification('Brouillon sauvegardé', 'success');
        } catch (error) {
            console.error('Erreur lors de la sauvegarde du brouillon:', error);
            this.showNotification('Erreur lors de la sauvegarde', 'error');
        }
    }

    async completeSale() {
        if (this.cart.length === 0) {
            this.showNotification('Aucun article dans le panier', 'warning');
            return;
        }

        // Validation du paiement
        if (this.paymentMethod === 'cash') {
            const cashReceived = parseFloat(document.getElementById('cash-received')?.value || 0);
            const total = this.calculateSubtotal() + this.calculateTax(this.calculateSubtotal());
            
            if (cashReceived < total) {
                this.showNotification('Montant insuffisant', 'error');
                return;
            }
        }

        const sale = {
            id: Date.now(),
            items: [...this.cart],
            customer: this.currentCustomer,
            subtotal: this.calculateSubtotal(),
            tax: this.calculateTax(this.calculateSubtotal()),
            total: this.calculateSubtotal() + this.calculateTax(this.calculateSubtotal()),
            paymentMethod: this.paymentMethod,
            status: 'completed',
            createdAt: new Date()
        };

        try {
            // Simuler l'envoi à l'API
            await this.processSale(sale);
            
            // Sauvegarder localement
            const sales = JSON.parse(localStorage.getItem('sales') || '[]');
            sales.unshift(sale);
            localStorage.setItem('sales', JSON.stringify(sales));

            // Réinitialiser
            this.cart = [];
            this.currentCustomer = null;
            this.paymentMethod = 'cash';
            
            this.updateDisplay();
            this.updateSalesHistory();
            this.showNotification('Vente finalisée avec succès !', 'success');
            
            // Optionnel: Imprimer le reçu
            if (confirm('Voulez-vous imprimer le reçu ?')) {
                this.printReceipt(sale);
            }

        } catch (error) {
            console.error('Erreur lors de la finalisation:', error);
            this.showNotification('Erreur lors de la finalisation de la vente', 'error');
        }
    }

    async processSale(sale) {
        // Simuler un appel API
        return new Promise((resolve, reject) => {
            setTimeout(() => {
                // Simuler une chance d'erreur de 5%
                if (Math.random() < 0.05) {
                    reject(new Error('Erreur de connexion au serveur'));
                } else {
                    console.log('Vente traitée:', sale);
                    resolve(sale);
                }
            }, 1000);
        });
    }

    // ===== HISTORIQUE DES VENTES =====
    loadSalesHistory() {
        try {
            const sales = JSON.parse(localStorage.getItem('sales') || '[]');
            this.updateSalesHistory(sales);
        } catch (error) {
            console.error('Erreur lors du chargement de l\'historique:', error);
        }
    }

    updateSalesHistory(sales = null) {
        if (!sales) {
            try {
                sales = JSON.parse(localStorage.getItem('sales') || '[]');
            } catch (error) {
                sales = [];
            }
        }

        const historyContainer = document.querySelector('.sales-history tbody');
        if (!historyContainer) return;

        if (sales.length === 0) {
            historyContainer.innerHTML = `
                <tr>
                    <td colspan="6" class="text-center text-muted">Aucune vente enregistrée</td>
                </tr>
            `;
            return;
        }

        historyContainer.innerHTML = sales.slice(0, 10).map(sale => `
            <tr onclick="salesInterface.viewSaleDetails(${sale.id})" style="cursor: pointer;">
                <td>#${sale.id}</td>
                <td>${sale.customer ? sale.customer.name : 'Client anonyme'}</td>
                <td>${sale.items.reduce((sum, item) => sum + item.quantity, 0)} articles</td>
                <td>${this.formatPrice(sale.total)}</td>
                <td><span class="status-indicator status-${sale.status}">${this.getStatusLabel(sale.status)}</span></td>
                <td>${this.formatDate(sale.createdAt)}</td>
            </tr>
        `).join('');
    }

    viewSaleDetails(saleId) {
        try {
            const sales = JSON.parse(localStorage.getItem('sales') || '[]');
            const sale = sales.find(s => s.id === saleId);
            
            if (sale) {
                console.log('Détails de la vente:', sale);
                this.showSaleModal(sale);
            } else {
                this.showNotification('Vente non trouvée', 'error');
            }
        } catch (error) {
            console.error('Erreur lors de la récupération de la vente:', error);
            this.showNotification('Erreur lors de la récupération des détails', 'error');
        }
    }

    showSaleModal(sale) {
        // Créer et afficher une modal avec les détails de la vente
        const modal = document.createElement('div');
        modal.className = 'modal-overlay';
        modal.innerHTML = `
            <div class="modal-content" style="max-width: 600px; margin: 50px auto; background: white; border-radius: 8px; padding: 30px; position: relative; z-index: 1000; max-height: 80vh; overflow-y: auto;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <h3>Détails de la vente #${sale.id}</h3>
                    <button onclick="this.closest('.modal-overlay').remove()" style="background: none; border: none; font-size: 24px; cursor: pointer;">&times;</button>
                </div>
                
                <div style="margin: 20px 0; padding: 15px; background: #f8f9fa; border-radius: 5px;">
                    <strong>Client:</strong> ${sale.customer ? sale.customer.name : 'Client anonyme'}<br>
                    <strong>Date:</strong> ${this.formatDate(sale.createdAt)}<br>
                    <strong>Méthode de paiement:</strong> ${sale.paymentMethod === 'cash' ? 'Espèces' : 'Carte'}<br>
                    <strong>Statut:</strong> <span class="status-indicator status-${sale.status}">${this.getStatusLabel(sale.status)}</span>
                </div>
                
                <h4>Articles:</h4>
                <div style="max-height: 300px; overflow-y: auto; border: 1px solid #dee2e6; border-radius: 5px;">
                    ${sale.items.map(item => `
                        <div style="display: flex; justify-content: space-between; padding: 10px; border-bottom: 1px solid #eee;">
                            <div>
                                <strong>${item.product.name}</strong><br>
                                <small style="color: #6c757d;">${item.product.sku}</small>
                            </div>
                            <div style="text-align: right;">
                                ${item.quantity} × ${this.formatPrice(item.unitPrice)}<br>
                                <strong>${this.formatPrice(item.totalPrice)}</strong>
                            </div>
                        </div>
                    `).join('')}
                </div>
                
                <div style="margin-top: 20px; padding-top: 20px; border-top: 2px solid #eee;">
                    <div style="display: flex; justify-content: space-between; margin: 5px 0;">
                        <span>Sous-total:</span>
                        <span>${this.formatPrice(sale.subtotal)}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin: 5px 0;">
                        <span>TVA (20%):</span>
                        <span>${this.formatPrice(sale.tax)}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; font-size: 18px; font-weight: bold; margin-top: 10px; padding-top: 10px; border-top: 1px solid #dee2e6;">
                        <span>Total:</span>
                        <span>${this.formatPrice(sale.total)}</span>
                    </div>
                </div>
                
                <div style="text-align: center; margin-top: 30px; display: flex; gap: 10px; justify-content: center;">
                    <button class="btn btn-primary" onclick="salesInterface.printReceipt(${JSON.stringify(sale).replace(/"/g, '&quot;').replace(/'/g, '&#39;')})">
                        📄 Imprimer le reçu
                    </button>
                    <button class="btn btn-secondary" onclick="this.closest('.modal-overlay').remove()">
                        Fermer
                    </button>
                </div>
            </div>
        `;

        modal.style.cssText = 'position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 999; display: flex; align-items: center; justify-content: center;';
        modal.addEventListener('click', (e) => {
            if (e.target === modal) modal.remove();
        });

        document.body.appendChild(modal);
    }

    // ===== IMPRESSION DE REÇU =====
    printReceipt(sale) {
        const receiptWindow = window.open('', '_blank', 'width=400,height=600');
        if (!receiptWindow) {
            this.showNotification('Impossible d\'ouvrir la fenêtre d\'impression', 'error');
            return;
        }

        receiptWindow.document.write(`
            <html>
                <head>
                    <title>Reçu #${sale.id}</title>
                    <style>
                        body { 
                            font-family: 'Courier New', monospace; 
                            font-size: 12px; 
                            margin: 0; 
                            padding: 15px; 
                            line-height: 1.4;
                        }
                        .header { 
                            text-align: center; 
                            border-bottom: 2px dashed #000; 
                            padding-bottom: 15px; 
                            margin-bottom: 15px; 
                        }
                        .company-name {
                            font-size: 16px;
                            font-weight: bold;
                            margin-bottom: 5px;
                        }
                        .item { 
                            display: flex; 
                            justify-content: space-between; 
                            margin: 3px 0; 
                            padding: 2px 0;
                        }
                        .item-details {
                            font-size: 10px;
                            color: #666;
                            margin-left: 10px;
                        }
                        .total-section { 
                            border-top: 2px dashed #000; 
                            padding-top: 10px; 
                            margin-top: 15px; 
                        }
                        .total-line {
                            display: flex;
                            justify-content: space-between;
                            margin: 5px 0;
                        }
                        .grand-total {
                            font-weight: bold; 
                            font-size: 14px;
                            border-top: 1px solid #000;
                            padding-top: 5px;
                            margin-top: 10px;
                        }
                        .footer {
                            text-align: center;
                            margin-top: 20px;
                            font-size: 10px;
                            border-top: 1px dashed #000;
                            padding-top: 10px;
                        }
                        @media print {
                            body { margin: 0; }
                        }
                    </style>
                </head>
                <body>
                    <div class="header">
                        <div class="company-name">VOTRE ENTREPRISE</div>
                        <div>123 Rue de Commerce</div>
                        <div>75001 Paris, France</div>
                        <div>Tél: 01.23.45.67.89</div>
                        <div style="margin-top: 15px;">
                            <strong>REÇU DE VENTE</strong><br>
                            #${sale.id}<br>
                            ${this.formatDate(sale.createdAt)}
                        </div>
                    </div>
                    
                    ${sale.customer ? `
                        <div style="margin-bottom: 15px; padding: 10px; background: #f5f5f5;">
                            <strong>CLIENT:</strong><br>
                            ${sale.customer.name}<br>
                            ${sale.customer.email}<br>
                            ${sale.customer.phone}
                        </div>
                    ` : ''}
                    
                    <div style="margin-bottom: 15px;">
                        <strong>ARTICLES:</strong>
                    </div>
                    
                    <div>
                        ${sale.items.map(item => `
                            <div class="item">
                                <span>${item.product.name}</span>
                            </div>
                            <div class="item-details">
                                SKU: ${item.product.sku}
                            </div>
                            <div class="item">
                                <span>${item.quantity} × ${this.formatPrice(item.unitPrice)}</span>
                                <span><strong>${this.formatPrice(item.totalPrice)}</strong></span>
                            </div>
                        `).join('')}
                    </div>
                    
                    <div class="total-section">
                        <div class="total-line">
                            <span>Sous-total:</span>
                            <span>${this.formatPrice(sale.subtotal)}</span>
                        </div>
                        <div class="total-line">
                            <span>TVA (20%):</span>
                            <span>${this.formatPrice(sale.tax)}</span>
                        </div>
                        <div class="total-line grand-total">
                            <span>TOTAL:</span>
                            <span>${this.formatPrice(sale.total)}</span>
                        </div>
                    </div>
                    
                    <div style="margin-top: 15px;">
                        <strong>Paiement:</strong> ${sale.paymentMethod === 'cash' ? 'Espèces' : 'Carte bancaire'}
                    </div>
                    
                    <div class="footer">
                        <div>Merci de votre visite !</div>
                        <div>Conservez ce reçu</div>
                        <div style="margin-top: 10px;">
                            TVA FR 12345678901<br>
                            SIRET: 12345678901234
                        </div>
                    </div>
                    
                    <script>
                        window.onload = function() {
                            setTimeout(() => {
                                window.print();
                                window.onafterprint = function() {
                                    window.close();
                                }
                            }, 500);
                        }
                    </script>
                </body>
            </html>
        `);
        
        receiptWindow.document.close();
    }

    // ===== GESTION DES BROUILLONS =====
    loadDrafts() {
        try {
            const drafts = JSON.parse(localStorage.getItem('salesDrafts') || '[]');
            this.updateDraftsDisplay(drafts);
        } catch (error) {
            console.error('Erreur lors du chargement des brouillons:', error);
        }
    }

    updateDraftsDisplay(drafts = null) {
        if (!drafts) {
            try {
                drafts = JSON.parse(localStorage.getItem('salesDrafts') || '[]');
            } catch (error) {
                drafts = [];
            }
        }

        const draftsContainer = document.querySelector('.drafts-list');
        if (!draftsContainer) return;

        if (drafts.length === 0) {
            draftsContainer.innerHTML = `
                <div class="text-center text-muted" style="padding: 40px;">
                    <div style="font-size: 48px; margin-bottom: 10px;">📄</div>
                    <div>Aucun brouillon sauvegardé</div>
                </div>
            `;
            return;
        }

        draftsContainer.innerHTML = drafts.map(draft => `
            <div class="draft-item" onclick="salesInterface.loadDraft(${draft.id})">
                <div class="draft-info">
                    <div class="draft-date">${this.formatDate(draft.createdAt)}</div>
                    <div class="draft-details">
                        ${draft.items.length} articles - ${this.formatPrice(draft.total)}
                        ${draft.customer ? ` - ${draft.customer.name}` : ''}
                    </div>
                </div>
                <div class="draft-actions">
                    <button class="btn-small btn-danger" onclick="event.stopPropagation(); salesInterface.deleteDraft(${draft.id})">
                        🗑️
                    </button>
                </div>
            </div>
        `).join('');
    }

    loadDraft(draftId) {
        try {
            const drafts = JSON.parse(localStorage.getItem('salesDrafts') || '[]');
            const draft = drafts.find(d => d.id === draftId);
            
            if (draft) {
                // Charger les données du brouillon
                this.cart = [...draft.items];
                this.currentCustomer = draft.customer;
                this.paymentMethod = draft.paymentMethod;
                
                this.updateDisplay();
                this.showNotification('Brouillon chargé', 'success');
                
                // Supprimer le brouillon après chargement
                this.deleteDraft(draftId);
            }
        } catch (error) {
            console.error('Erreur lors du chargement du brouillon:', error);
            this.showNotification('Erreur lors du chargement du brouillon', 'error');
        }
    }

    deleteDraft(draftId) {
        try {
            const drafts = JSON.parse(localStorage.getItem('salesDrafts') || '[]');
            const updatedDrafts = drafts.filter(d => d.id !== draftId);
            localStorage.setItem('salesDrafts', JSON.stringify(updatedDrafts));
            
            this.updateDraftsDisplay(updatedDrafts);
            this.showNotification('Brouillon supprimé', 'info');
        } catch (error) {
            console.error('Erreur lors de la suppression du brouillon:', error);
            this.showNotification('Erreur lors de la suppression', 'error');
        }
    }

    // ===== STATISTIQUES =====
    generateStats() {
        try {
            const sales = JSON.parse(localStorage.getItem('sales') || '[]');
            const completedSales = sales.filter(sale => sale.status === 'completed');
            
            const today = new Date();
            const todayStart = new Date(today.getFullYear(), today.getMonth(), today.getDate());
            const weekStart = new Date(today);
            weekStart.setDate(today.getDate() - 7);
            const monthStart = new Date(today.getFullYear(), today.getMonth(), 1);
            
            const todaySales = completedSales.filter(sale => new Date(sale.createdAt) >= todayStart);
            const weekSales = completedSales.filter(sale => new Date(sale.createdAt) >= weekStart);
            const monthSales = completedSales.filter(sale => new Date(sale.createdAt) >= monthStart);
            
            const stats = {
                today: {
                    count: todaySales.length,
                    total: todaySales.reduce((sum, sale) => sum + sale.total, 0),
                    items: todaySales.reduce((sum, sale) => sum + sale.items.reduce((itemSum, item) => itemSum + item.quantity, 0), 0)
                },
                week: {
                    count: weekSales.length,
                    total: weekSales.reduce((sum, sale) => sum + sale.total, 0),
                    items: weekSales.reduce((sum, sale) => sum + sale.items.reduce((itemSum, item) => itemSum + item.quantity, 0), 0)
                },
                month: {
                    count: monthSales.length,
                    total: monthSales.reduce((sum, sale) => sum + sale.total, 0),
                    items: monthSales.reduce((sum, sale) => sum + sale.items.reduce((itemSum, item) => itemSum + item.quantity, 0), 0)
                },
                all: {
                    count: completedSales.length,
                    total: completedSales.reduce((sum, sale) => sum + sale.total, 0),
                    items: completedSales.reduce((sum, sale) => sum + sale.items.reduce((itemSum, item) => itemSum + item.quantity, 0), 0)
                }
            };
            
            this.updateStatsDisplay(stats);
            
        } catch (error) {
            console.error('Erreur lors de la génération des statistiques:', error);
        }
    }

    updateStatsDisplay(stats) {
        const statsContainer = document.querySelector('.stats-container');
        if (!statsContainer) return;

        statsContainer.innerHTML = `
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-label">Aujourd'hui</div>
                    <div class="stat-value">${this.formatPrice(stats.today.total)}</div>
                    <div class="stat-details">${stats.today.count} ventes • ${stats.today.items} articles</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-label">Cette semaine</div>
                    <div class="stat-value">${this.formatPrice(stats.week.total)}</div>
                    <div class="stat-details">${stats.week.count} ventes • ${stats.week.items} articles</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-label">Ce mois</div>
                    <div class="stat-value">${this.formatPrice(stats.month.total)}</div>
                    <div class="stat-details">${stats.month.count} ventes • ${stats.month.items} articles</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-label">Total</div>
                    <div class="stat-value">${this.formatPrice(stats.all.total)}</div>
                    <div class="stat-details">${stats.all.count} ventes • ${stats.all.items} articles</div>
                </div>
            </div>
        `;
    }

    // ===== ÉVÉNEMENTS =====
    setupEventListeners() {
        // Recherche de produits
        this.setupProductSearch();
        
        // Recherche de clients
        this.setupCustomerSearch();

        // Navigation entre onglets
        document.querySelectorAll('.sales-nav-item').forEach(tab => {
            tab.addEventListener('click', () => {
                document.querySelectorAll('.sales-nav-item').forEach(t => t.classList.remove('active'));
                tab.classList.add('active');
                this.switchTab(tab.dataset.tab);
            });
        });

        // Raccourcis clavier
        document.addEventListener('keydown', (e) => {
            // Éviter les conflits avec les champs de saisie
            if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA') {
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
                    case 'enter':
                        e.preventDefault();
                        this.completeSale();
                        break;
                    case 's':
                        e.preventDefault();
                        this.saveDraft();
                        break;
                    case 'd':
                        e.preventDefault();
                        this.clearCart();
                        break;
                }
            }

            // Touche Escape pour fermer les modales
            if (e.key === 'Escape') {
                const modal = document.querySelector('.modal-overlay');
                if (modal) {
                    modal.remove();
                }
                
                // Fermer les résultats de recherche
                const productResults = document.getElementById('product_results');
                const customerResults = document.getElementById('customer-results');
                if (productResults) productResults.style.display = 'none';
                if (customerResults) customerResults.style.display = 'none';
            }
        });

        // Gestion du redimensionnement de fenêtre
        window.addEventListener('resize', () => {
            this.handleResize();
        });

        // Gestion de la visibilité de la page (pour actualiser les données)
        document.addEventListener('visibilitychange', () => {
            if (!document.hidden) {
                this.refreshData();
            }
        });
    }

    switchTab(tabName) {
        // Masquer toutes les sections
        document.querySelectorAll('.tab-content').forEach(section => {
            section.style.display = 'none';
        });

        // Afficher la section active
        const activeSection = document.getElementById(`tab-${tabName}`);
        if (activeSection) {
            activeSection.style.display = 'block';
        }

        // Actions spécifiques par onglet
        switch(tabName) {
            case 'sale':
                // Onglet vente principal - rien de spécial
                break;
            case 'history':
                this.loadSalesHistory();
                break;
            case 'drafts':
                this.loadDrafts();
                break;
            case 'stats':
                this.generateStats();
                break;
        }

        console.log('Changement vers l\'onglet:', tabName);
    }

    handleResize() {
        // Adapter l'interface selon la taille de l'écran
        const container = document.querySelector('.sales-container');
        if (!container) return;

        if (window.innerWidth < 1200) {
            container.style.gridTemplateColumns = '1fr';
            container.style.gridTemplateRows = 'auto 1fr';
        } else {
            container.style.gridTemplateColumns = '1fr 400px';
            container.style.gridTemplateRows = 'unset';
        }
    }

    refreshData() {
        // Actualiser les données (utile si plusieurs instances sont ouvertes)
        this.loadSalesHistory();
        this.loadDrafts();
        this.generateStats();
    }

    // ===== UTILITAIRES =====
    formatPrice(price) {
        return new Intl.NumberFormat('fr-FR', {
            style: 'currency',
            currency: 'EUR'
        }).format(price);
    }

    formatDate(date) {
        return new Intl.DateTimeFormat('fr-FR', {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        }).format(new Date(date));
    }

    getStatusLabel(status) {
        const labels = {
            'draft': 'Brouillon',
            'completed': 'Terminée',
            'cancelled': 'Annulée',
            'pending': 'En attente',
            'refunded': 'Remboursée'
        };
        return labels[status] || status;
    }

    showNotification(message, type = 'info') {
        // Créer une notification toast
        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        notification.textContent = message;
        
        const colors = {
            success: '#16a34a',
            error: '#dc2626',
            warning: '#d97706',
            info: '#0ea5e9'
        };
        
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            background: ${colors[type] || colors.info};
            color: white;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            z-index: 10000;
            font-weight: 500;
            max-width: 300px;
            word-wrap: break-word;
            transform: translateX(100%);
            transition: transform 0.3s ease;
        `;

        document.body.appendChild(notification);

        // Animation d'entrée
        setTimeout(() => {
            notification.style.transform = 'translateX(0)';
        }, 10);

        // Suppression automatique
        setTimeout(() => {
            notification.style.transform = 'translateX(100%)';
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.parentNode.removeChild(notification);
                }
            }, 300);
        }, 3000);

        // Suppression au clic
        notification.addEventListener('click', () => {
            notification.style.transform = 'translateX(100%)';
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.parentNode.removeChild(notification);
                }
            }, 300);
        });
    }

    // ===== MÉTHODES D'EXPORT =====
    exportSales(format = 'json') {
        try {
            const sales = JSON.parse(localStorage.getItem('sales') || '[]');
            
            if (sales.length === 0) {
                this.showNotification('Aucune vente à exporter', 'warning');
                return;
            }

            let content, filename, mimeType;

            switch(format) {
                case 'json':
                    content = JSON.stringify(sales, null, 2);
                    filename = `ventes-${new Date().toISOString().split('T')[0]}.json`;
                    mimeType = 'application/json';
                    break;
                    
                case 'csv':
                    const headers = ['ID', 'Date', 'Client', 'Articles', 'Sous-total', 'TVA', 'Total', 'Paiement', 'Statut'];
                    const rows = sales.map(sale => [
                        sale.id,
                        this.formatDate(sale.createdAt),
                        sale.customer ? sale.customer.name : 'Anonyme',
                        sale.items.reduce((sum, item) => sum + item.quantity, 0),
                        sale.subtotal.toFixed(2),
                        sale.tax.toFixed(2),
                        sale.total.toFixed(2),
                        sale.paymentMethod === 'cash' ? 'Espèces' : 'Carte',
                        this.getStatusLabel(sale.status)
                    ]);
                    
                    content = [headers, ...rows].map(row => 
                        row.map(cell => `"${cell}"`).join(',')
                    ).join('\n');
                    filename = `ventes-${new Date().toISOString().split('T')[0]}.csv`;
                    mimeType = 'text/csv';
                    break;
                    
                default:
                    this.showNotification('Format d\'export non supporté', 'error');
                    return;
            }

            // Créer et télécharger le fichier
            const blob = new Blob([content], { type: mimeType });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = filename;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            URL.revokeObjectURL(url);

            this.showNotification(`Export ${format.toUpperCase()} terminé`, 'success');

        } catch (error) {
            console.error('Erreur lors de l\'export:', error);
            this.showNotification('Erreur lors de l\'export', 'error');
        }
    }

    // ===== MÉTHODES DE BACKUP =====
    backupData() {
        try {
            const data = {
                sales: JSON.parse(localStorage.getItem('sales') || '[]'),
                drafts: JSON.parse(localStorage.getItem('salesDrafts') || '[]'),
                exportDate: new Date().toISOString(),
                version: '1.0'
            };

            const content = JSON.stringify(data, null, 2);
            const blob = new Blob([content], { type: 'application/json' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `backup-ventes-${new Date().toISOString().split('T')[0]}.json`;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            URL.revokeObjectURL(url);

            this.showNotification('Sauvegarde créée avec succès', 'success');

        } catch (error) {
            console.error('Erreur lors de la sauvegarde:', error);
            this.showNotification('Erreur lors de la sauvegarde', 'error');
        }
    }

    restoreData(file) {
        const reader = new FileReader();
        reader.onload = (e) => {
            try {
                const data = JSON.parse(e.target.result);
                
                if (data.sales) {
                    localStorage.setItem('sales', JSON.stringify(data.sales));
                }
                
                if (data.drafts) {
                    localStorage.setItem('salesDrafts', JSON.stringify(data.drafts));
                }

                this.refreshData();
                this.showNotification('Données restaurées avec succès', 'success');

            } catch (error) {
                console.error('Erreur lors de la restauration:', error);
                this.showNotification('Fichier de sauvegarde invalide', 'error');
            }
        };

        reader.readAsText(file);
    }

    // ===== MÉTHODES DE NETTOYAGE =====
    clearAllData() {
        if (confirm('Êtes-vous sûr de vouloir supprimer toutes les données ? Cette action est irréversible.')) {
            localStorage.removeItem('sales');
            localStorage.removeItem('salesDrafts');
            
            this.cart = [];
            this.currentCustomer = null;
            this.paymentMethod = 'cash';
            
            this.updateDisplay();
            this.refreshData();
            
            this.showNotification('Toutes les données ont été supprimées', 'info');
        }
    }
}

// Initialisation globale
let salesInterface;

// Attendre que le DOM soit chargé
document.addEventListener('DOMContentLoaded', () => {
    salesInterface = new SalesInterface();
    
    // Exposer l'interface globalement pour les événements onclick
    window.salesInterface = salesInterface;
    
    console.log('Interface de vente initialisée');
});

// Gestion des erreurs globales
window.addEventListener('error', (e) => {
    console.error('Erreur JavaScript:', e.error);
    if (window.salesInterface) {
        window.salesInterface.showNotification('Une erreur inattendue s\'est produite', 'error');
    }
});

// Export pour utilisation en module
if (typeof module !== 'undefined' && module.exports) {
    module.exports = SalesInterface;
}
                        