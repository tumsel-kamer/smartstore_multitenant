@extends('layouts.app')

@section('title', 'Create Order Return')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">
                    <i class="fas fa-plus me-2"></i>Create Order Return
                </h1>
                <a href="{{ route('order-returns.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i>Back to List
                </a>
            </div>

            @include('partials.validation-errors')
            @include('partials.session-alerts')

            <div class="row">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-body">
                            <form method="POST" action="{{ route('order-returns.store') }}" id="returnForm">
                                @csrf
                                
                                <!-- Order Selection -->
                                <div class="mb-4">
                                    <label for="order_id" class="form-label">Select Order *</label>
                                    <div class="input-group">
                                        <select name="order_id" id="order_id" class="form-select" required>
                                            <option value="">-- Choose an order --</option>
                                            @if(isset($order))
                                                <option value="{{ $order->id }}" selected>
                                                    Order #{{ $order->id }} - {{ $order->created_at->format('d/m/Y') }}
                                                </option>
                                            @endif
                                        </select>
                                        <button type="button" class="btn btn-outline-secondary" id="loadOrderBtn">
                                            <i class="fas fa-search"></i> Load
                                        </button>
                                    </div>
                                    <small class="form-text text-muted">
                                        Select the order for which you want to create a return.
                                    </small>
                                </div>

                                <!-- Order Details (Hidden initially) -->
                                <div id="orderDetails" class="d-none">
                                    <div class="card bg-light mb-4">
                                        <div class="card-header">
                                            <h5 class="mb-0">Order Details</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <p><strong>Order Number:</strong> <span id="orderNumber"></span></p>
                                                    <p><strong>Date:</strong> <span id="orderDate"></span></p>
                                                </div>
                                                <div class="col-md-6">
                                                    <p><strong>Total:</strong> <span id="orderTotal"></span></p>
                                                    <p><strong>Status:</strong> <span id="orderStatus"></span></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Items to Return -->
                                    <div class="mb-4">
                                        <label class="form-label">Items to Return *</label>
                                        <div id="orderItems">
                                            <!-- Items will be loaded here via AJAX -->
                                        </div>
                                    </div>

                                    <!-- Notes -->
                                    <div class="mb-4">
                                        <label for="notes" class="form-label">Additional Notes</label>
                                        <textarea name="notes" id="notes" class="form-control" rows="3" 
                                                  placeholder="Add notes or comments about this return...">{{ old('notes') }}</textarea>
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
                    @include('orders-returns.partials.info-sidebar')
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
class OrderReturnForm {
    constructor() {
        this.orderSelect = document.getElementById('order_id');
        this.loadOrderBtn = document.getElementById('loadOrderBtn');
        this.orderDetails = document.getElementById('orderDetails');
        this.orderItems = document.getElementById('orderItems');
        
        this.initEventListeners();
        this.loadPreselectedOrder();
    }

    initEventListeners() {
        this.loadOrderBtn?.addEventListener('click', () => this.loadOrderDetails());
        this.orderSelect?.addEventListener('change', () => this.handleOrderChange());
    }

    handleOrderChange() {
        if (this.orderSelect.value) {
            this.loadOrderDetails();
        } else {
            this.hideOrderDetails();
        }
    }

    hideOrderDetails() {
        this.orderDetails?.classList.add('d-none');
    }

    showOrderDetails() {
        this.orderDetails?.classList.remove('d-none');
    }

    async loadOrderDetails() {
        const orderId = this.orderSelect?.value;
        if (!orderId) {
            this.hideOrderDetails();
            return;
        }

        this.setLoadingState(true);

        try {
            const response = await fetch(`{{ url('api/orders') }}/${orderId}/details`);
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            const result = await response.json();
            
            if (!result.success) {
                throw new Error(result.message || 'Failed to load order details');
            }

            this.populateOrderDetails(result.data);
            this.populateOrderItems(result.data.items);
            this.showOrderDetails();

        } catch (error) {
            console.error('Error loading order details:', error);
            this.showError('Error loading order details. Please try again.');
        } finally {
            this.setLoadingState(false);
        }
    }

    populateOrderDetails(orderData) {
        const elements = {
            orderNumber: document.getElementById('orderNumber'),
            orderDate: document.getElementById('orderDate'),
            orderTotal: document.getElementById('orderTotal'),
            orderStatus: document.getElementById('orderStatus')
        };

        if (elements.orderNumber) elements.orderNumber.textContent = `#${orderData.id}`;
        if (elements.orderDate) elements.orderDate.textContent = new Date(orderData.created_at).toLocaleDateString('en-GB');
        if (elements.orderTotal) elements.orderTotal.textContent = `${orderData.total_price} €`;
        if (elements.orderStatus) elements.orderStatus.textContent = orderData.status;
    }

    populateOrderItems(items) {
        if (!this.orderItems) return;

        this.orderItems.innerHTML = '';
        
        items.forEach((item, index) => {
            const itemCard = this.createItemCard(item, index);
            this.orderItems.appendChild(itemCard);
        });
    }

    createItemCard(item, index) {
        const cardDiv = document.createElement('div');
        cardDiv.className = 'card mb-3';
        cardDiv.innerHTML = `
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-4">
                        <strong>${this.escapeHtml(item.product.name)}</strong>
                        <br><small class="text-muted">Price: ${item.price}€</small>
                    </div>
                    <div class="col-md-2">
                        <span class="badge bg-info">Purchased: ${item.quantity}</span>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Quantity to Return</label>
                        <input type="number" name="items[${index}][quantity_returned]" 
                               class="form-control form-control-sm" 
                               min="1" max="${item.quantity}" placeholder="0" required>
                        <input type="hidden" name="items[${index}][product_id]" value="${item.product_id}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Reason</label>
                        <select name="items[${index}][reason]" class="form-select form-select-sm" required>
                            <option value="">-- Choose --</option>
                            <option value="defective">Defective</option>
                            <option value="wrong_item">Wrong Item</option>
                            <option value="customer_change_mind">Customer Changed Mind</option>
                            <option value="damaged">Damaged</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                </div>
            </div>
        `;
        return cardDiv;
    }

    setLoadingState(isLoading) {
        if (!this.loadOrderBtn) return;

        if (isLoading) {
            this.loadOrderBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Loading...';
            this.loadOrderBtn.disabled = true;
        } else {
            this.loadOrderBtn.innerHTML = '<i class="fas fa-search"></i> Load';
            this.loadOrderBtn.disabled = false;
        }
    }

    showError(message) {
        // Create or update error alert
        const existingAlert = document.querySelector('.alert-danger');
        if (existingAlert) {
            existingAlert.remove();
        }

        const alertDiv = document.createElement('div');
        alertDiv.className = 'alert alert-danger alert-dismissible fade show';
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

    escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    loadPreselectedOrder() {
        if (this.orderSelect?.value) {
            this.loadOrderDetails();
        }
    }
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    new OrderReturnForm();
});
</script>
@endpush
@endsection