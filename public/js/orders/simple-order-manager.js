// Simple Order Management JavaScript (Fallback)
// Place this in public/js/orders/simple-order-manager.js

class SimpleOrderManager {
    constructor() {
        this.orderItems = [];
        this.customers = [];
        this.products = window.productsDataOMS || [];
        this.shippingConfig = window.shippingConfig || {
            standard_rate: 2500,
            free_shipping_threshold: 50000,
            tax_rate: 19.25
        };
        
        this.init();
    }

    init() {
        this.setupProductSearch();
        this.setupFormSubmission();
        console.log('Simple Order Manager initialized');
    }

    setupProductSearch() {
        const searchInput = document.getElementById('product-search-oms');
        const resultsContainer = document.getElementById('product-search-results-oms');
        
        if (!searchInput || !resultsContainer) return;

        searchInput.addEventListener('input', (e) => {
            const query = e.target.value.trim().toLowerCase();
            
            if (query.length < 2) {
                resultsContainer.innerHTML = '';
                return;
            }

            const results = this.products.filter(product => 
                product.name.toLowerCase().includes(query) ||
                (product.reference && product.reference.toLowerCase().includes(query))
            ).slice(0, 10);

            this.displaySearchResults(results, resultsContainer);
        });
    }

    displaySearchResults(products, container) {
        if (products.length === 0) {
            container.innerHTML = '<div class="alert alert-info">Aucun produit trouvé</div>';
            return;
        }

        const html = products.map(product => `
            <div class="card mb-2">
                <div class="card-body py-2">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h6 class="mb-1">${product.name}</h6>
                            <small class="text-muted">Réf: ${product.reference || 'N/A'}</small>
                        </div>
                        <div class="col-md-3 text-center">
                            <span class="badge ${product.available_stock > 0 ? 'bg-success' : 'bg-warning'}">
                                Stock: ${product.available_stock}
                            </span>
                            <br><small>${product.price.toLocaleString('fr-FR')} FCFA</small>
                        </div>
                        <div class="col-md-3">
                            <div class="input-group input-group-sm">
                                <input type="number" class="form-control" id="qty-${product.id}" 
                                       min="1" value="1" max="999">
                                <button class="btn btn-primary" type="button" 
                                        onclick="window.simpleOrderManager.addProduct(${product.id})">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `).join('');

        container.innerHTML = html;
    }

    addProduct(productId) {
        const product = this.products.find(p => p.id === productId);
        const qtyInput = document.getElementById(`qty-${productId}`);
        
        if (!product || !qtyInput) return;

        const quantity = parseInt(qtyInput.value) || 1;
        
        // Check if product already exists in order
        const existingIndex = this.orderItems.findIndex(item => item.product_id === productId);
        
        if (existingIndex >= 0) {
            this.orderItems[existingIndex].quantity += quantity;
        } else {
            this.orderItems.push({
                product_id: productId,
                product_name: product.name,
                quantity: quantity,
                price: product.price,
                total: product.price * quantity
            });
        }

        this.updateOrderDisplay();
        this.clearSearchResults();
    }

    removeProduct(productId) {
        this.orderItems = this.orderItems.filter(item => item.product_id !== productId);
        this.updateOrderDisplay();
    }

    updateQuantity(productId, quantity) {
        const item = this.orderItems.find(item => item.product_id === productId);
        if (item && quantity > 0) {
            item.quantity = quantity;
            item.total = item.price * quantity;
            this.updateOrderDisplay();
        }
    }

    updateOrderDisplay() {
        const container = document.getElementById('order-items-container');
        if (!container) return;

        if (this.orderItems.length === 0) {
            container.innerHTML = `
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> Utilisez la recherche ci-dessus pour ajouter des produits à votre commande.
                </div>
            `;
            this.updateOrderSummary();
            return;
        }

        const html = `
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Produit</th>
                            <th class="text-center">Quantité</th>
                            <th class="text-end">Prix unitaire</th>
                            <th class="text-end">Total</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${this.orderItems.map(item => `
                            <tr>
                                <td>
                                    <strong>${item.product_name}</strong>
                                    <input type="hidden" name="order_items[${item.product_id}][product_id]" value="${item.product_id}">
                                    <input type="hidden" name="order_items[${item.product_id}][price]" value="${item.price}">
                                </td>
                                <td class="text-center">
                                    <input type="number" class="form-control form-control-sm text-center" 
                                           name="order_items[${item.product_id}][quantity]"
                                           value="${item.quantity}" min="1" max="999"
                                           onchange="window.simpleOrderManager.updateQuantity(${item.product_id}, this.value)">
                                </td>
                                <td class="text-end">${item.price.toLocaleString('fr-FR')} FCFA</td>
                                <td class="text-end"><strong>${item.total.toLocaleString('fr-FR')} FCFA</strong></td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-danger btn-sm" 
                                            onclick="window.simpleOrderManager.removeProduct(${item.product_id})">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        `).join('')}
                    </tbody>
                </table>
            </div>
        `;

        container.innerHTML = html;
        this.updateOrderSummary();
    }

    updateOrderSummary() {
        const subtotal = this.orderItems.reduce((sum, item) => sum + item.total, 0);
        const shippingCost = subtotal >= this.shippingConfig.free_shipping_threshold ? 0 : this.shippingConfig.standard_rate;
        const taxAmount = subtotal * (this.shippingConfig.tax_rate / 100);
        const total = subtotal + shippingCost + taxAmount;

        // Update summary display
        const elements = {
            'subtotal-oms': subtotal,
            'shipping-cost-oms': shippingCost,
            'tax-amount-oms': taxAmount,
            'total-amount-oms': total
        };

        Object.entries(elements).forEach(([id, value]) => {
            const element = document.getElementById(id);
            if (element) {
                element.textContent = value.toLocaleString('fr-FR', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                }) + ' FCFA';
            }
        });
    }

    setupFormSubmission() {
        const form = document.getElementById('orderForm');
        if (!form) return;

        form.addEventListener('submit', (e) => {
            if (this.orderItems.length === 0) {
                e.preventDefault();
                alert('Veuillez ajouter au moins un produit à la commande.');
                return;
            }

            // Convert orderItems to the expected format
            this.prepareFormData();
        });
    }

    prepareFormData() {
        // The form data is already prepared by the hidden inputs in updateOrderDisplay()
        console.log('Order items prepared for submission:', this.orderItems);
    }

    clearSearchResults() {
        const container = document.getElementById('product-search-results-oms');
        const searchInput = document.getElementById('product-search-oms');
        
        if (container) container.innerHTML = '';
        if (searchInput) searchInput.value = '';
    }

    resetOrder() {
        if (confirm('Êtes-vous sûr de vouloir réinitialiser la commande ?')) {
            this.orderItems = [];
            this.updateOrderDisplay();
            this.clearSearchResults();
        }
    }

    // Placeholder methods for compatibility
    saveOrderDraft() {
        console.log('Draft saving not implemented in simple manager');
        alert('Fonctionnalité de brouillon non disponible');
    }

    debugOrderState() {
        console.log('Order State:', {
            items: this.orderItems,
            products: this.products.length,
            config: this.shippingConfig
        });
    }

    showAdvancedSearch() {
        alert('Recherche avancée non disponible dans cette version simplifiée');
    }

    clearAdvancedSearch() {
        console.log('Advanced search not implemented');
    }

    previewOrder() {
        console.log('Order preview:', this.orderItems);
        alert('Aperçu: ' + this.orderItems.length + ' article(s) dans la commande');
    }

    exportOrderData() {
        console.log('Export not implemented in simple manager');
        alert('Fonction d\'export non disponible');
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    window.simpleOrderManager = new SimpleOrderManager();
    
    // Also set as omsManager for compatibility
    window.omsManager = window.simpleOrderManager;
});