<?php $__env->startSection('title', 'Create Sale Return'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">
                    <i class="fas fa-plus me-2"></i>Create Sale Return
                </h1>
                <a href="<?php echo e(route('sales.returns.index')); ?>" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i>Back to List
                </a>
            </div>

            <?php echo $__env->make('partials.validation-errors', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('partials.session-alerts', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <div class="row">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-body">
                            <form method="POST" action="<?php echo e(route('sales.returns.store')); ?>" id="returnForm">
                                <?php echo csrf_field(); ?>
                                
                                <!-- Sale Selection -->
                                <div class="mb-4">
                                    <label for="sale_id" class="form-label">Select Sale *</label>
                                    <div class="input-group">
                                        <input type="number" name="sale_id" id="sale_id" class="form-control" 
                                               placeholder="Enter Sale ID" 
                                               value="<?php echo e(request('sale_id') ?? (isset($sale) ? $sale->id : '')); ?>" required>
                                        <button type="button" class="btn btn-outline-secondary" id="loadSaleBtn">
                                            <i class="fas fa-search"></i> Load Sale
                                        </button>
                                    </div>
                                    <small class="form-text text-muted">
                                        Enter the sale ID for which you want to create a return.
                                    </small>
                                </div>

                                <!-- Sale Details (Hidden initially) -->
                                <div id="saleDetails" class="d-none">
                                    <div class="card bg-light mb-4">
                                        <div class="card-header">
                                            <h5 class="mb-0">Sale Details</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <p><strong>Sale Number:</strong> <span id="saleNumber"></span></p>
                                                    <p><strong>Date:</strong> <span id="saleDate"></span></p>
                                                </div>
                                                <div class="col-md-6">
                                                    <p><strong>Total:</strong> <span id="saleTotal"></span></p>
                                                    <p><strong>Customer:</strong> <span id="customerName"></span></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Items to Return -->
                                    <div class="mb-4">
                                        <label class="form-label">Items to Return *</label>
                                        <div id="saleItems">
                                            <!-- Items will be loaded here via AJAX -->
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-end gap-2">
                                        <button type="button" class="btn btn-secondary" onclick="window.history.back()">
                                            Cancel
                                        </button>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save me-1"></i>Create Return
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <?php echo $__env->make('sales.returns.partials.info-sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
class SaleReturnForm {
    constructor() {
        this.saleIdInput = document.getElementById('sale_id');
        this.loadSaleBtn = document.getElementById('loadSaleBtn');
        this.saleDetails = document.getElementById('saleDetails');
        this.saleItems = document.getElementById('saleItems');
        
        this.initEventListeners();
        this.loadPreselectedSale();
    }

    initEventListeners() {
        this.loadSaleBtn?.addEventListener('click', () => this.loadSaleDetails());
        this.saleIdInput?.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                this.loadSaleDetails();
            }
        });
        this.saleIdInput?.addEventListener('change', () => this.handleSaleIdChange());
    }

    handleSaleIdChange() {
        if (this.saleIdInput.value) {
            this.loadSaleDetails();
        } else {
            this.hideSaleDetails();
        }
    }

    hideSaleDetails() {
        this.saleDetails?.classList.add('d-none');
    }

    showSaleDetails() {
        this.saleDetails?.classList.remove('d-none');
    }

    async loadSaleDetails() {
        const saleId = this.saleIdInput?.value;
        if (!saleId) {
            this.hideSaleDetails();
            return;
        }

        this.setLoadingState(true);

        try {
            // Use the correct API endpoint that matches your routes
            const response = await fetch(`<?php echo e(url('/api/sales')); ?>/${saleId}/details`, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    <?php if(auth()->guard()->check()): ?>
                    'Authorization': 'Bearer <?php echo e(auth()->user()->createToken("api-token")->plainTextToken ?? ""); ?>'
                    <?php endif; ?>
                }
            });
            
            if (!response.ok) {
                if (response.status === 404) {
                    throw new Error('Sale not found. Please check the sale ID.');
                }
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            const result = await response.json();
            
            if (!result.success) {
                throw new Error(result.message || 'Failed to load sale details');
            }

            this.populateSaleDetails(result.sale);
            this.populateSaleItems(result.items);
            this.showSaleDetails();

        } catch (error) {
            console.error('Error loading sale details:', error);
            this.showError(error.message || 'Error loading sale details. Please try again.');
        } finally {
            this.setLoadingState(false);
        }
    }

    populateSaleDetails(saleData) {
        const elements = {
            saleNumber: document.getElementById('saleNumber'),
            saleDate: document.getElementById('saleDate'),
            saleTotal: document.getElementById('saleTotal'),
            customerName: document.getElementById('customerName')
        };

        if (elements.saleNumber) elements.saleNumber.textContent = `#${saleData.id}`;
        if (elements.saleDate) elements.saleDate.textContent = new Date(saleData.created_at).toLocaleDateString('fr-FR');
        if (elements.saleTotal) elements.saleTotal.textContent = `${this.formatCurrency(saleData.total_amount)}`;
        if (elements.customerName) elements.customerName.textContent = saleData.customer_name || 'Anonymous Customer';
    }

    populateSaleItems(items) {
        if (!this.saleItems) return;

        this.saleItems.innerHTML = '';
        
        if (!items || items.length === 0) {
            this.saleItems.innerHTML = `
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    No items found in this sale.
                </div>
            `;
            return;
        }

        items.forEach((item, index) => {
            const itemCard = this.createItemCard(item, index);
            this.saleItems.appendChild(itemCard);
        });
    }

    createItemCard(item, index) {
        const cardDiv = document.createElement('div');
        cardDiv.className = 'card mb-3';
        
        const availableQuantity = item.available_for_return || 0;
        const isReturnable = availableQuantity > 0;
        
        cardDiv.innerHTML = `
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-4">
                        <strong>${this.escapeHtml(item.product_name)}</strong>
                        <br><small class="text-muted">SKU: ${this.escapeHtml(item.product_sku || 'N/A')}</small>
                        <br><small class="text-muted">Price: ${this.formatCurrency(item.unit_price)}</small>
                    </div>
                    <div class="col-md-2">
                        <div class="text-center">
                            <span class="badge bg-info">Sold: ${item.quantity}</span>
                            ${item.already_returned > 0 ? `<br><span class="badge bg-warning mt-1">Returned: ${item.already_returned}</span>` : ''}
                            <br><span class="badge ${isReturnable ? 'bg-success' : 'bg-secondary'} mt-1">Available: ${availableQuantity}</span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Quantity to Return</label>
                        <input type="number" 
                               name="returns[${index}][quantity_returned]" 
                               class="form-control form-control-sm quantity-return-input" 
                               min="0" 
                               max="${availableQuantity}" 
                               value="0"
                               ${!isReturnable ? 'disabled' : ''}>
                        <input type="hidden" name="returns[${index}][sale_item_id]" value="${item.id}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Reason</label>
                        <select name="returns[${index}][reason]" 
                                class="form-select form-select-sm reason-select" 
                                ${!isReturnable ? 'disabled' : ''}>
                            <option value="">-- Choose reason --</option>
                            <option value="Produit défectueux">Defective Product</option>
                            <option value="Erreur de commande">Order Error</option>
                            <option value="Changement d'avis client">Customer Changed Mind</option>
                            <option value="Produit endommagé">Damaged Product</option>
                            <option value="Autre">Other</option>
                        </select>
                    </div>
                </div>
                ${!isReturnable ? '<div class="alert alert-warning alert-sm mt-2 mb-0"><small>No quantity available for return</small></div>' : ''}
            </div>
        `;

        // Add event listener for quantity validation
        const quantityInput = cardDiv.querySelector('.quantity-return-input');
        const reasonSelect = cardDiv.querySelector('.reason-select');
        
        if (quantityInput && isReturnable) {
            quantityInput.addEventListener('input', () => {
                const qty = parseInt(quantityInput.value) || 0;
                if (qty > 0 && !reasonSelect.value) {
                    reasonSelect.setAttribute('required', 'required');
                    reasonSelect.classList.add('is-invalid');
                } else if (qty === 0) {
                    reasonSelect.removeAttribute('required');
                    reasonSelect.classList.remove('is-invalid');
                }
                
                // Validate against available quantity
                if (qty > availableQuantity) {
                    quantityInput.value = availableQuantity;
                    this.showNotification(`Maximum quantity is ${availableQuantity}`, 'warning');
                }
            });
        }

        if (reasonSelect && isReturnable) {
            reasonSelect.addEventListener('change', () => {
                if (reasonSelect.value) {
                    reasonSelect.classList.remove('is-invalid');
                }
            });
        }

        return cardDiv;
    }

    setLoadingState(isLoading) {
        if (!this.loadSaleBtn) return;

        if (isLoading) {
            this.loadSaleBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Loading...';
            this.loadSaleBtn.disabled = true;
        } else {
            this.loadSaleBtn.innerHTML = '<i class="fas fa-search"></i> Load Sale';
            this.loadSaleBtn.disabled = false;
        }
    }

    showError(message) {
        // Remove existing error alerts
        document.querySelectorAll('.alert-danger.dynamic-alert').forEach(el => el.remove());

        const alertDiv = document.createElement('div');
        alertDiv.className = 'alert alert-danger alert-dismissible fade show dynamic-alert';
        alertDiv.innerHTML = `
            <i class="fas fa-exclamation-triangle me-2"></i>${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;

        // Insert at the top of the container
        const container = document.querySelector('.container-fluid .row .col-12');
        if (container) {
            container.insertBefore(alertDiv, container.children[1]);
        }
    }

    showNotification(message, type = 'info') {
        const alertClass = {
            'success': 'alert-success',
            'error': 'alert-danger',
            'warning': 'alert-warning',
            'info': 'alert-info'
        }[type] || 'alert-info';

        const alertDiv = document.createElement('div');
        alertDiv.className = `alert ${alertClass} alert-dismissible fade show position-fixed`;
        alertDiv.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;

        document.body.appendChild(alertDiv);

        // Auto remove after 4 seconds
        setTimeout(() => {
            if (alertDiv.parentNode) {
                alertDiv.remove();
            }
        }, 4000);
    }

    escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text || '';
        return div.innerHTML;
    }

    formatCurrency(amount) {
        return new Intl.NumberFormat('fr-FR', {
            minimumFractionDigits: 0,
            maximumFractionDigits: 0
        }).format(parseFloat(amount) || 0) + ' FCFA';
    }

    loadPreselectedSale() {
        if (this.saleIdInput?.value) {
            this.loadSaleDetails();
        }
    }

    validateForm() {
        const quantityInputs = document.querySelectorAll('.quantity-return-input');
        const reasonSelects = document.querySelectorAll('.reason-select');
        
        let hasValidReturns = false;
        let isValid = true;

        // Check each item
        for (let i = 0; i < quantityInputs.length; i++) {
            const quantityInput = quantityInputs[i];
            const reasonSelect = reasonSelects[i];
            const quantity = parseInt(quantityInput.value) || 0;

            if (quantity > 0) {
                hasValidReturns = true;
                
                // Check if reason is provided
                if (!reasonSelect.value) {
                    reasonSelect.classList.add('is-invalid');
                    isValid = false;
                } else {
                    reasonSelect.classList.remove('is-invalid');
                }
            }
        }

        if (!hasValidReturns) {
            this.showError('Please specify at least one item to return with a quantity greater than 0.');
            isValid = false;
        }

        return isValid;
    }
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    window.saleReturnForm = new SaleReturnForm();
    
    // Form validation before submit
    document.getElementById('returnForm')?.addEventListener('submit', (e) => {
        if (!window.saleReturnForm.validateForm()) {
            e.preventDefault();
            return false;
        }
    });
});
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/sales/returns/create.blade.php ENDPATH**/ ?>