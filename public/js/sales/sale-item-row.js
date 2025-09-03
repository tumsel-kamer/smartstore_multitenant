/**
 * Sale Item Row Interactive Functionality
 * 
 * Handles dynamic interactions for sale item rows including:
 * - Quantity controls (increase/decrease)
 * - Product selection and price updates
 * - Real-time total calculations
 * - Item actions (duplicate/remove)
 * 
 * File: public/js/sales/sale-item-row.js
 */

class SaleItemRowManager {
    constructor() {
        this.init();
    }

    init() {
        this.bindQuantityControls();
        this.bindProductSelection();
        this.bindPriceAndDiscountInputs();
        this.bindItemActions();
        this.bindMarginActions();
    }

    /**
     * Initialize quantity increase/decrease button functionality
     */
    bindQuantityControls() {
        // Quantity increase buttons
        document.querySelectorAll('.qty-increase').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const index = e.target.closest('button').dataset.index;
                const qtyInput = document.querySelector(`input[name="items[${index}][quantity]"]`);
                
                if (qtyInput) {
                    const currentValue = parseInt(qtyInput.value || 0);
                    qtyInput.value = currentValue + 1;
                    this.updateRowTotal(index);
                    this.validateStock(index);
                }
            });
        });

        // Quantity decrease buttons
        document.querySelectorAll('.qty-decrease').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const index = e.target.closest('button').dataset.index;
                const qtyInput = document.querySelector(`input[name="items[${index}][quantity]"]`);
                
                if (qtyInput) {
                    const currentValue = parseInt(qtyInput.value || 0);
                    if (currentValue > 1) {
                        qtyInput.value = currentValue - 1;
                        this.updateRowTotal(index);
                        this.validateStock(index);
                    }
                }
            });
        });
    }

    /**
     * Handle product selection changes and auto-populate price
     */
    bindProductSelection() {
        document.querySelectorAll('.product-select').forEach(select => {
            select.addEventListener('change', (e) => {
                const index = e.target.dataset.index;
                const selectedOption = e.target.options[e.target.selectedIndex];
                
                if (selectedOption.value) {
                    const price = selectedOption.dataset.price || 0;
                    const stock = selectedOption.dataset.stock || 0;
                    
                    // Update unit price (readonly - base price)
                    const priceInput = document.querySelector(`input[name="items[${index}][unit_price]"]`);
                    if (priceInput) {
                        priceInput.value = parseFloat(price).toFixed(2);
                    }
                    
                    // Update sale price (editable - can be modified)
                    const salePriceInput = document.querySelector(`input[name="items[${index}][sale_price]"]`);
                    if (salePriceInput) {
                        salePriceInput.value = parseFloat(price).toFixed(2);
                    }
                    
                    // Reset discount when changing product
                    const discountInput = document.querySelector(`input[name="items[${index}][discount]"]`);
                    if (discountInput) {
                        discountInput.value = 0;
                    }
                    
                    // Update calculations
                    this.updateRowTotal(index);
                    this.validateStock(index);
                } else {
                    // Clear fields when no product selected
                    this.clearRowFields(index);
                }
            });
        });
    }

    /**
     * Handle real-time price and discount input changes
     */
    bindPriceAndDiscountInputs() {
        document.querySelectorAll('.sale-price, .quantity, .discount').forEach(input => {
            input.addEventListener('input', (e) => {
                const index = e.target.dataset.index;
                this.updateRowTotal(index);
                
                if (e.target.classList.contains('quantity')) {
                    this.validateStock(index);
                }
                
                if (e.target.classList.contains('sale-price')) {
                    this.updateMarginDisplay(index);
                }
            });

            // Validate numeric inputs
            input.addEventListener('blur', (e) => {
                if (e.target.classList.contains('discount')) {
                    let value = parseFloat(e.target.value || 0);
                    if (value > 100) e.target.value = 100;
                    if (value < 0) e.target.value = 0;
                }
                
                if (e.target.classList.contains('sale-price') || e.target.classList.contains('quantity')) {
                    let value = parseFloat(e.target.value || 0);
                    if (value < 0) e.target.value = 0;
                }
            });
        });
    }

    /**
     * Handle item actions (duplicate, remove) and margin application
     */
    bindItemActions() {
        // Apply standard margin
        document.querySelectorAll('.apply-margin').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const index = e.target.closest('button').dataset.index;
                this.applyStandardMargin(index);
            });
        });

        // Remove item
        document.querySelectorAll('.remove-item').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const index = e.target.closest('button').dataset.index;
                const row = e.target.closest('.sale-item-row');
                
                if (confirm('Êtes-vous sûr de vouloir supprimer cet article ?')) {
                    row.remove();
                    this.updateGrandTotal();
                    this.reindexRows();
                }
            });
        });

        // Duplicate item
        document.querySelectorAll('.duplicate-item').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const index = e.target.closest('button').dataset.index;
                const row = e.target.closest('.sale-item-row');
                
                // Dispatch custom event for parent component to handle
                const event = new CustomEvent('duplicateItem', {
                    detail: { 
                        index: index, 
                        row: row,
                        data: this.extractRowData(row)
                    }
                });
                document.dispatchEvent(event);
            });
        });
    }

    /**
     * Handle margin-related actions
     */
    bindMarginActions() {
        // You can add specific margin presets here
        this.standardMarginPercent = 30; // Default 30% margin
    }

    /**
     * Update the total for a specific row
     * @param {string|number} index - Row index
     */
    updateRowTotal(index) {
        const salePriceInput = document.querySelector(`input[name="items[${index}][sale_price]"]`);
        const qtyInput = document.querySelector(`input[name="items[${index}][quantity]"]`);
        const discountInput = document.querySelector(`input[name="items[${index}][discount]"]`);
        const totalSpan = document.querySelector(`.sale-item-row[data-index="${index}"] .total-amount`);

        if (!salePriceInput || !qtyInput || !totalSpan) return;

        const salePrice = parseFloat(salePriceInput.value || 0);
        const quantity = parseInt(qtyInput.value || 0);
        const discount = parseFloat(discountInput?.value || 0);

        const subtotal = salePrice * quantity;
        const discountAmount = subtotal * (discount / 100);
        const total = Math.max(0, subtotal - discountAmount);

        // Update display
        totalSpan.textContent = total.toFixed(2) + '€';
        totalSpan.dataset.total = total.toFixed(2);

        // Update discount display if exists
        if (discount > 0) {
            const subtotalDisplay = totalSpan.parentElement.querySelector('.text-muted');
            if (subtotalDisplay) {
                subtotalDisplay.textContent = subtotal.toFixed(2) + '€';
            }
        }

        // Update margin display
        this.updateMarginDisplay(index);

        // Update grand total
        this.updateGrandTotal();
    }

    /**
     * Validate stock levels and show warnings
     * @param {string|number} index - Row index
     */
    validateStock(index) {
        const qtyInput = document.querySelector(`input[name="items[${index}][quantity]"]`);
        const productSelect = document.querySelector(`select[name="items[${index}][product_id]"]`);
        const stockBadge = document.querySelector(`.sale-item-row[data-index="${index}"] .badge`);
        
        if (!qtyInput || !productSelect || !stockBadge) return;

        const quantity = parseInt(qtyInput.value || 0);
        const selectedOption = productSelect.options[productSelect.selectedIndex];
        const stock = parseInt(selectedOption?.dataset.stock || 0);

        // Update row styling based on stock validation
        const row = document.querySelector(`.sale-item-row[data-index="${index}"]`);
        
        if (quantity > stock) {
            row.classList.add('table-warning');
            this.showStockWarning(index, stock, quantity);
        } else {
            row.classList.remove('table-warning');
            this.hideStockWarning(index);
        }
    }

    /**
     * Show stock warning for insufficient inventory
     */
    showStockWarning(index, available, requested) {
        const existingWarning = document.querySelector(`.stock-warning-${index}`);
        if (existingWarning) return;

        const row = document.querySelector(`.sale-item-row[data-index="${index}"]`);
        const warningRow = document.createElement('tr');
        warningRow.className = `stock-warning-${index} table-warning`;
        warningRow.innerHTML = `
            <td colspan="7" class="py-2">
                <small class="text-warning">
                    <i class="bi bi-exclamation-triangle"></i>
                    Attention: Stock insuffisant (${available} disponible${available > 1 ? 's' : ''}, ${requested} demandé${requested > 1 ? 's' : ''})
                </small>
            </td>
        `;
        
        row.insertAdjacentElement('afterend', warningRow);
    }

    /**
     * Hide stock warning
     */
    hideStockWarning(index) {
        const warning = document.querySelector(`.stock-warning-${index}`);
        if (warning) {
            warning.remove();
        }
    }

    /**
     * Calculate and update grand total for all items
     */
    updateGrandTotal() {
        const totalElements = document.querySelectorAll('.total-amount');
        let grandTotal = 0;

        totalElements.forEach(element => {
            const total = parseFloat(element.dataset.total || 0);
            if (!isNaN(total)) {
                grandTotal += total;
            }
        });

        // Dispatch custom event for parent component
        const event = new CustomEvent('updateGrandTotal', {
            detail: { 
                total: grandTotal,
                formattedTotal: grandTotal.toFixed(2) + '€'
            }
        });
        document.dispatchEvent(event);
    }

    /**
     * Clear all fields in a row when product is deselected
     */
    clearRowFields(index) {
        const priceInput = document.querySelector(`input[name="items[${index}][unit_price]"]`);
        const salePriceInput = document.querySelector(`input[name="items[${index}][sale_price]"]`);
        const qtyInput = document.querySelector(`input[name="items[${index}][quantity]"]`);
        const discountInput = document.querySelector(`input[name="items[${index}][discount]"]`);

        if (priceInput) priceInput.value = 0;
        if (salePriceInput) salePriceInput.value = 0;
        if (qtyInput) qtyInput.value = 1;
        if (discountInput) discountInput.value = 0;

        this.updateRowTotal(index);
    }

    /**
     * Update margin display for a row
     */
    updateMarginDisplay(index) {
        const unitPriceInput = document.querySelector(`input[name="items[${index}][unit_price]"]`);
        const salePriceInput = document.querySelector(`input[name="items[${index}][sale_price]"]`);
        
        if (!unitPriceInput || !salePriceInput) return;

        const unitPrice = parseFloat(unitPriceInput.value || 0);
        const salePrice = parseFloat(salePriceInput.value || 0);

        // Find or create margin display
        const totalCell = document.querySelector(`.sale-item-row[data-index="${index}"] .total-amount`).parentElement;
        let marginDisplay = totalCell.querySelector('.margin-display');
        
        if (unitPrice > 0 && salePrice !== unitPrice) {
            const margin = ((salePrice - unitPrice) / salePrice) * 100;
            
            if (!marginDisplay) {
                marginDisplay = document.createElement('small');
                marginDisplay.className = 'margin-display d-block';
                totalCell.appendChild(marginDisplay);
            }
            
            marginDisplay.className = `margin-display d-block ${margin >= 0 ? 'text-success' : 'text-danger'}`;
            marginDisplay.textContent = `Marge: ${margin.toFixed(1)}%`;
        } else if (marginDisplay) {
            marginDisplay.remove();
        }
    }

    /**
     * Apply standard margin to sale price
     */
    applyStandardMargin(index) {
        const unitPriceInput = document.querySelector(`input[name="items[${index}][unit_price]"]`);
        const salePriceInput = document.querySelector(`input[name="items[${index}][sale_price]"]`);
        
        if (!unitPriceInput || !salePriceInput) return;

        const unitPrice = parseFloat(unitPriceInput.value || 0);
        if (unitPrice > 0) {
            // Apply standard margin (default 30%)
            const salePrice = unitPrice / (1 - (this.standardMarginPercent / 100));
            salePriceInput.value = salePrice.toFixed(2);
            
            // Update calculations
            this.updateRowTotal(index);
            
            // Visual feedback
            salePriceInput.classList.add('border-success');
            setTimeout(() => {
                salePriceInput.classList.remove('border-success');
            }, 1000);
        }
    }

    /**
     * Extract data from a row for duplication
     */
    extractRowData(row) {
        const index = row.dataset.index;
        const productSelect = row.querySelector('.product-select');
        const priceInput = row.querySelector('.unit-price');
        const qtyInput = row.querySelector('.quantity');
        const discountInput = row.querySelector('.discount');

        return {
            product_id: productSelect?.value || '',
            unit_price: row.querySelector('.unit-price')?.value || 0,
            sale_price: row.querySelector('.sale-price')?.value || 0,
            quantity: row.querySelector('.quantity')?.value || 1,
            discount: row.querySelector('.discount')?.value || 0
        };
    }

    /**
     * Reindex all rows after removal to maintain sequential indexing
     */
    reindexRows() {
        document.querySelectorAll('.sale-item-row').forEach((row, newIndex) => {
            row.dataset.index = newIndex;
            
            // Update all form field names
            row.querySelectorAll('select, input').forEach(field => {
                if (field.name) {
                    field.name = field.name.replace(/\[\d+\]/, `[${newIndex}]`);
                }
            });

            // Update all data-index attributes
            row.querySelectorAll('[data-index]').forEach(element => {
                element.dataset.index = newIndex;
            });
        });
    }

    /**
     * Add new row functionality (to be called externally)
     */
    static addNewRow(rowHtml) {
        const tbody = document.querySelector('.sale-items-tbody');
        if (tbody) {
            tbody.insertAdjacentHTML('beforeend', rowHtml);
            
            // Reinitialize for new row
            const manager = new SaleItemRowManager();
        }
    }

    /**
     * Get current total for all items
     */
    static getCurrentTotal() {
        const totalElements = document.querySelectorAll('.total-amount');
        let total = 0;

        totalElements.forEach(element => {
            total += parseFloat(element.dataset.total || 0);
        });

        return total;
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    window.saleItemManager = new SaleItemRowManager();
});

// Export for use in other scripts
window.SaleItemRowManager = SaleItemRowManager;