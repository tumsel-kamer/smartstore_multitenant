//import '../../css/sales/create.css';

/**
 * Sales Create Page JavaScript
 * Handles product search, adding/removing items, and form validation
 */

class SalesManager {
    constructor() {
        this.saleItems = {};
        this.searchTimeout = null;
        this.currencySymbol = $('#sale-form').data('currency-symbol') || 'FCFA';
        this.init();
    }

    init() {
        this.bindEvents();
        this.updateNoItemsRow();
    }

    bindEvents() {
        // Product search with debouncing
        $('#product-search').on('input', (e) => {
            clearTimeout(this.searchTimeout);
            const query = e.target.value.trim();
            
            if (query.length >= 2) {
                this.searchTimeout = setTimeout(() => {
                    this.searchProducts(query);
                }, 300);
            } else {
                $('#product-search-results').empty();
            }
        });

        // Handle clicking on search results
        $(document).on('click', '#product-search-results .list-group-item', (e) => {
            e.preventDefault();
            const productData = $(e.currentTarget).data();
            this.addProductToSale(productData);
            $('#product-search').val('');
            $('#product-search-results').empty();
        });

        // Handle quantity changes
        $(document).on('input', '.quantity-input', (e) => {
            const productId = $(e.target).data('product-id');
            const newQuantity = parseInt(e.target.value) || 1;
            this.updateItemQuantity(productId, newQuantity);
        });

        // Handle price changes
        $(document).on('input', '.price-input', (e) => {
            const productId = $(e.target).data('product-id');
            const newPrice = parseFloat(e.target.value) || 0;
            this.updateItemPrice(productId, newPrice);
        });

        // Handle removing items
        $(document).on('click', '.remove-item', (e) => {
            e.preventDefault();
            const productId = $(e.target).closest('button').data('product-id');
            this.removeItem(productId);
        });

        // Form submission validation
        $('#sale-form').on('submit', (e) => {
            if (Object.keys(this.saleItems).length === 0) {
                e.preventDefault();
                alert('Veuillez ajouter au moins un produit à la vente.');
            }
        });

        // Hide search results when clicking outside
        $(document).on('click', (e) => {
            if (!$(e.target).closest('#product-search-container').length) {
                $('#product-search-results').empty();
            }
        });
    }

    async searchProducts(query) {
        const $results = $('#product-search-results');
        // Display a loading spinner while the request is in progress
        $results.html(`
            <div class="list-group">
                <div class="list-group-item text-center p-3">
                    <div class="spinner-border spinner-border-sm text-primary" role="status">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                    <span class="ms-2 text-muted">Recherche en cours...</span>
                </div>
            </div>
        `);

        try {
            const searchUrl = $('#sale-form').data('search-url');
            const response = await $.get(searchUrl, { q: query });
            this.displaySearchResults(response);
        } catch (error) {
            console.error('Error searching products:', error);
            $results.html(
                '<div class="list-group-item text-danger">Erreur lors de la recherche</div>'
            );
        }
    }

    displaySearchResults(products) {
        const $results = $('#product-search-results');
        
        if (products.length === 0) {
            $results.html('<div class="list-group-item">Aucun produit trouvé</div>');
            return;
        }

        const resultsHtml = products.map(product => {
            const stockStatus = product.stock_quantity > 0 ? 
                `<span class="badge bg-success">Stock: ${product.stock_quantity}</span>` :
                '<span class="badge bg-danger">Stock épuisé</span>';
            
            return `
                <div class="list-group-item d-flex justify-content-between align-items-center" 
                     data-id="${product.id}"
                     data-name="${product.name}"
                     data-sku="${product.sku}"
                     data-selling-price="${product.selling_price}"
                     data-stock-quantity="${product.stock_quantity}">
                    <div>
                        <strong>${product.name}</strong>
                        <small class="d-block text-muted">
                            Catégorie: ${product.category_name || 'N/A'}
                        </small>
                        <small class="text-muted">SKU: ${product.sku} | Prix: ${this.formatPrice(product.selling_price)} ${this.currencySymbol}</small>
                    </div>
                    ${stockStatus}
                </div>
            `;
        }).join('');

        $results.html(`<div class="list-group">${resultsHtml}</div>`);
    }

    addProductToSale(productData) {
        const productId = productData.id;
        
        // Check if product is already in the sale
        if (this.saleItems[productId]) {
            this.updateItemQuantity(productId, this.saleItems[productId].sale_quantity + 1);
            return;
        }

        // Check stock availability
        if (productData.stockQuantity <= 0) {
            alert('Ce produit n\'est pas disponible en stock.');
            return;
        }

        // Add new item
        this.saleItems[productId] = {
            id: productId,
            name: productData.name,
            sku: productData.sku,
            price: parseFloat(productData.sellingPrice),
            stock_quantity: parseInt(productData.stockQuantity),
            sale_quantity: 1
        };

        this.renderSaleItems();
        this.updateNoItemsRow();
        this.updateGrandTotal();
        this.updateHiddenInputs();
    }

    updateItemQuantity(productId, newQuantity) {
        if (!this.saleItems[productId]) return;
 
        const item = this.saleItems[productId];
        const $row = $(`#item-row-${productId}`);
        const $quantityInput = $row.find('.quantity-input');
        const $feedback = $row.find('.quantity-feedback');

        // Clear previous feedback before validation
        $feedback.text('');
        $quantityInput.removeClass('is-invalid');
        
        // Validate quantity
        if (newQuantity < 1) {
            newQuantity = 1;
        } else if (newQuantity > item.stock_quantity) {
            newQuantity = item.stock_quantity;
            
            // Provide non-blocking feedback instead of an alert
            $quantityInput.addClass('is-invalid');
            $feedback.text(`Max: ${item.stock_quantity}`);
            
            // Clear the feedback after a few seconds for a better UX
            setTimeout(() => {
                $quantityInput.removeClass('is-invalid');
                $feedback.text('');
            }, 2500);
        }
 
        item.sale_quantity = newQuantity;
        
        // Update the specific row
        $quantityInput.val(newQuantity);
        $row.find('.row-total').text((item.price * newQuantity).toFixed(2));
        
        this.updateGrandTotal();
        this.updateHiddenInputs();
    }

    updateItemPrice(productId, newPrice) {
        if (!this.saleItems[productId]) return;

        const item = this.saleItems[productId];
        item.price = newPrice;

        // Update the specific row's total
        const $row = $(`#item-row-${productId}`);
        $row.find('.row-total').text(this.formatPrice(newPrice * item.sale_quantity));

        this.updateGrandTotal();
        this.updateHiddenInputs(); // This is crucial to update the hidden input for price
    }

    removeItem(productId) {
        if (!this.saleItems[productId]) return;

        delete this.saleItems[productId];
        $(`#item-row-${productId}`).remove();

        this.updateNoItemsRow();
        this.updateGrandTotal();
        this.updateHiddenInputs();
    }

    renderSaleItems() {
        const $tbody = $('#sale-items-table tbody');
        
        // Remove existing rows except the no-items row
        $tbody.find('tr').not('#no-items-row').remove();

        Object.values(this.saleItems).forEach(item => {
            const total = this.formatPrice(item.price * item.sale_quantity);
            
            const row = `
                <tr id="item-row-${item.id}">
                    <td>
                        <strong>${item.name}</strong>
                        <br><small class="text-muted">Stock disponible: ${item.stock_quantity}</small>
                    </td>
                    <td>${item.sku}</td>
                    <td>
                        <input type="number" class="form-control price-input"
                               data-product-id="${item.id}"
                               value="${item.price.toFixed(2)}"
                               min="0" step="0.01" style="width: 100px;">
                    </td>
                    <td>
                        <input type="number" class="form-control quantity-input"
                               data-product-id="${item.id}"
                               value="${item.sale_quantity}"
                               min="1" max="${item.stock_quantity}"
                               style="width: 80px;">
                        <small class="text-danger d-block mt-1 quantity-feedback"></small>
                    </td>
                    <td class="row-total">${total}</td>
                    <td>
                        <button type="button" class="btn btn-danger btn-sm remove-item" 
                                data-product-id="${item.id}">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
            
            $tbody.append(row);
        });
    }

    updateNoItemsRow() {
        const $noItemsRow = $('#no-items-row');
        const hasItems = Object.keys(this.saleItems).length > 0;
        
        $noItemsRow.toggle(!hasItems);
    }

    updateGrandTotal() {
        let grandTotal = 0;
        
        Object.values(this.saleItems).forEach(item => {
            grandTotal += item.price * item.sale_quantity;
        });
        
        $('#grand-total').text(this.formatPrice(grandTotal) + ' ' + this.currencySymbol);
    }

    updateHiddenInputs() {
        const $inputsContainer = $('#sale-items-inputs');
        $inputsContainer.empty();
        
        Object.values(this.saleItems).forEach((item, index) => {
            $inputsContainer.append(`
                <input type="hidden" name="items[${index}][product_id]" value="${item.id}">
                <input type="hidden" name="items[${index}][quantity]" value="${item.sale_quantity}">
                <input type="hidden" name="items[${index}][price]" value="${item.price}">
            `);
        });
    }

    /**
     * Formats a number to match the PHP number_format(X, 2, ',', ' ') style.
     * @param {number|string} value The number to format.
     * @returns {string} The formatted price string.
     */
    formatPrice(value) {
        const fixedValue = parseFloat(value).toFixed(2);
        let [integerPart, decimalPart] = fixedValue.split('.');
        integerPart = integerPart.replace(/\B(?=(\d{3})+(?!\d))/g, ' ');
        return `${integerPart},${decimalPart}`;
    }
}

// Initialize when document is ready
$(document).ready(function() {
    new SalesManager();
});