@extends('layouts.app')

@section('title', 'Pending Order Returns')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-clock text-warning me-2"></i>
                Pending Order Returns
            </h1>
            <p class="text-muted mb-0">Manage order returns awaiting approval</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('order-returns.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i>New Return
            </a>
            <a href="{{ route('order-returns.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-list me-1"></i>All Returns
            </a>
        </div>
    </div>

    @include('partials.session-alerts')

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Pending Returns
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ isset($pendingReturns) ? $pendingReturns->count() : 0 }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Items Affected
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $totalQuantity ?? 0 }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-boxes fa-2x text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Estimated Value
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($estimatedValue ?? 0, 0, ',', ' ') }} €
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-euro-sign fa-2x text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-secondary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">
                                Oldest (days)
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $oldestDays ?? 0 }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-alt fa-2x text-secondary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Form -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title mb-0">
                <i class="fas fa-filter me-2"></i>Filters
            </h5>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('order-returns.pending') }}" class="row g-3">
                <div class="col-md-3">
                    <label for="search" class="form-label">Search</label>
                    <input type="text" class="form-control" id="search" name="search" 
                           value="{{ request('search') }}" placeholder="Order #, product...">
                </div>
                <div class="col-md-3">
                    <label for="reason" class="form-label">Reason</label>
                    <select class="form-select" id="reason" name="reason">
                        <option value="">All reasons</option>
                        <option value="defective" {{ request('reason') === 'defective' ? 'selected' : '' }}>Defective Product</option>
                        <option value="wrong_item" {{ request('reason') === 'wrong_item' ? 'selected' : '' }}>Wrong Item</option>
                        <option value="damaged" {{ request('reason') === 'damaged' ? 'selected' : '' }}>Damaged Product</option>
                        <option value="customer_change_mind" {{ request('reason') === 'customer_change_mind' ? 'selected' : '' }}>Customer Changed Mind</option>
                        <option value="other" {{ request('reason') === 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="days" class="form-label">Age</label>
                    <select class="form-select" id="days" name="days">
                        <option value="">All</option>
                        <option value="1" {{ request('days') === '1' ? 'selected' : '' }}>Today</option>
                        <option value="7" {{ request('days') === '7' ? 'selected' : '' }}>Last 7 days</option>
                        <option value="30" {{ request('days') === '30' ? 'selected' : '' }}>Last 30 days</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="per_page" class="form-label">Per page</label>
                    <select class="form-select" id="per_page" name="per_page">
                        <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10</option>
                        <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search me-1"></i>Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Bulk Actions -->
    @if(isset($pendingReturns) && $pendingReturns->count() > 0)
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-bolt me-2"></i>Bulk Actions
                </h5>
            </div>
            <div class="card-body">
                <form id="bulk-action-form" method="POST" action="{{ route('order-returns.bulk-action') }}">
                    @csrf
                    <div class="row align-items-end g-3">
                        <div class="col-md-4">
                            <label class="form-label">Action</label>
                            <select class="form-select" name="action" id="bulk-action" required>
                                <option value="">Choose an action...</option>
                                <option value="approve">Approve selected returns</option>
                                <option value="reject">Reject selected returns</option>
                                <option value="export">Export selected returns</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">
                                Selected items: <span id="selected-count" class="badge bg-primary">0</span>
                            </label>
                            <div class="form-text">Select returns to process using checkboxes</div>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-warning w-100" id="bulk-submit" disabled>
                                <i class="fas fa-bolt me-1"></i>Execute
                            </button>
                        </div>
                    </div>
                    <input type="hidden" name="selected_returns" id="selected-returns-input">
                </form>
            </div>
        </div>
    @endif

    <!-- Returns Table -->
    <div class="card shadow">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Pending Returns List</h6>
        </div>
        <div class="card-body">
            @if(isset($pendingReturns) && $pendingReturns->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th width="40">
                                    <input type="checkbox" class="form-check-input" id="select-all">
                                </th>
                                <th>ID</th>
                                <th>Order</th>
                                <th>Customer</th>
                                <th>Product</th>
                                <th>Quantity</th>
                                <th>Reason</th>
                                <th>Date</th>
                                <th>Age</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pendingReturns as $return)
                                <tr>
                                    <td>
                                        <input type="checkbox" class="form-check-input return-checkbox" value="{{ $return->id }}">
                                    </td>
                                    <td>
                                        <span class="badge bg-primary">#{{ $return->id }}</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('orders.show', $return->order) }}" 
                                           class="text-decoration-none">
                                            <i class="fas fa-external-link-alt me-1"></i>
                                            Order #{{ $return->order->id }}
                                        </a>
                                    </td>
                                    <td>
                                        @if($return->order->customer)
                                            <div>
                                                <strong>{{ $return->order->customer->name }}</strong>
                                                @if($return->order->customer->email)
                                                    <br><small class="text-muted">{{ Str::limit($return->order->customer->email, 25) }}</small>
                                                @endif
                                            </div>
                                        @else
                                            <span class="text-muted">No customer</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($return->product)
                                            <div>
                                                <strong>{{ Str::limit($return->product->name, 25) }}</strong>
                                                @if($return->product->sku)
                                                    <br><small class="text-muted">SKU: {{ $return->product->sku }}</small>
                                                @endif
                                            </div>
                                        @else
                                            <span class="text-muted">Product deleted</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ $return->quantity_returned }}</span>
                                    </td>
                                    <td>
                                        <span class="badge {{ $return->reason_badge_class }}">
                                            {{ $return->formatted_reason }}
                                        </span>
                                    </td>
                                    <td>
                                        <div>
                                            {{ $return->created_at->format('d/m/Y') }}
                                            <br><small class="text-muted">{{ $return->created_at->format('H:i') }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        @php
                                            $days = $return->age_in_days;
                                            $class = $days >= 7 ? 'danger' : ($days >= 3 ? 'warning' : 'success');
                                        @endphp
                                        <span class="badge bg-{{ $class }}">
                                            {{ $days }} day{{ $days !== 1 ? 's' : '' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('order-returns.show', $return) }}" 
                                               class="btn btn-sm btn-outline-info" title="View details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            
                                            <!-- Approve Button -->
                                            <form action="{{ route('order-returns.updateStatus', $return) }}" 
                                                method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="approved">
                                                <button type="submit" class="btn btn-sm btn-success" 
                                                        title="Approve"
                                                        onclick="return confirm('Are you sure you want to approve this return? Stock will be updated.')">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                            
                                            <!-- Reject Button -->
                                            <form action="{{ route('order-returns.updateStatus', $return) }}" 
                                                method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="rejected">
                                                <button type="submit" class="btn btn-sm btn-danger" 
                                                        title="Reject"
                                                        onclick="return confirm('Are you sure you want to reject this return?')">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if(method_exists($pendingReturns, 'links'))
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <div class="text-muted">
                            Showing {{ $pendingReturns->firstItem() }} to {{ $pendingReturns->lastItem() }} 
                            of {{ $pendingReturns->total() }} returns
                        </div>
                        {{ $pendingReturns->appends(request()->query())->links() }}
                    </div>
                @endif
            @else
                <div class="text-center py-5">
                    <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                    <h5 class="text-muted">No Pending Returns</h5>
                    <p class="text-muted">All returns have been processed. Great work!</p>
                    <a href="{{ route('order-returns.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i>Create New Return
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

@push('styles')
@include('orders-returns.partials.styles')
@endpush

@push('scripts')
<script>
class BulkActionsManager {
    constructor() {
        this.selectAll = document.getElementById('select-all');
        this.checkboxes = document.querySelectorAll('.return-checkbox');
        this.selectedCount = document.getElementById('selected-count');
        this.bulkSubmit = document.getElementById('bulk-submit');
        this.selectedReturnsInput = document.getElementById('selected-returns-input');
        this.bulkAction = document.getElementById('bulk-action');
        this.bulkForm = document.getElementById('bulk-action-form');

        this.initEventListeners();
    }

    initEventListeners() {
        // Select all checkbox
        this.selectAll?.addEventListener('change', (e) => {
            this.checkboxes.forEach(checkbox => {
                checkbox.checked = e.target.checked;
            });
            this.updateSelection();
        });

        // Individual checkboxes
        this.checkboxes.forEach(checkbox => {
            checkbox.addEventListener('change', () => this.updateSelection());
        });

        // Action dropdown
        this.bulkAction?.addEventListener('change', () => this.updateSelection());

        // Form submission
        this.bulkForm?.addEventListener('submit', (e) => this.handleFormSubmit(e));
    }

    updateSelection() {
        const selected = Array.from(this.checkboxes).filter(cb => cb.checked);
        const selectedIds = selected.map(cb => cb.value);
        
        // Update counter
        if (this.selectedCount) {
            this.selectedCount.textContent = selected.length;
        }
        
        // Update hidden input
        if (this.selectedReturnsInput) {
            this.selectedReturnsInput.value = selectedIds.join(',');
        }
        
        // Enable/disable submit button
        if (this.bulkSubmit) {
            this.bulkSubmit.disabled = selected.length === 0 || !this.bulkAction?.value;
        }
        
        // Update select all checkbox
        if (this.selectAll) {
            this.selectAll.indeterminate = selected.length > 0 && selected.length < this.checkboxes.length;
            this.selectAll.checked = selected.length === this.checkboxes.length && this.checkboxes.length > 0;
        }
    }

    handleFormSubmit(e) {
        const action = this.bulkAction?.value;
        const count = this.selectedCount?.textContent || '0';
        
        if (!action) {
            e.preventDefault();
            alert('Please select an action.');
            return;
        }
        
        const messages = {
            approve: `Are you sure you want to approve ${count} return(s)? Stock will be updated.`,
            reject: `Are you sure you want to reject ${count} return(s)?`,
            export: null // No confirmation needed for export
        };
        
        const message = messages[action];
        if (message && !confirm(message)) {
            e.preventDefault();
        }
    }
}

// Auto-refresh functionality
class AutoRefresh {
    constructor(intervalMinutes = 2) {
        this.intervalMinutes = intervalMinutes;
        this.intervalId = null;
        this.init();
    }

    init() {
        // Only auto-refresh if page is visible and has pending returns
        if (document.querySelectorAll('.return-checkbox').length > 0) {
            this.start();
        }

        // Pause/resume based on page visibility
        document.addEventListener('visibilitychange', () => {
            if (document.visibilityState === 'visible') {
                this.start();
            } else {
                this.stop();
            }
        });
    }

    start() {
        this.stop(); // Clear any existing interval
        this.intervalId = setTimeout(() => {
            if (document.visibilityState === 'visible') {
                window.location.reload();
            }
        }, this.intervalMinutes * 60 * 1000);
    }

    stop() {
        if (this.intervalId) {
            clearTimeout(this.intervalId);
            this.intervalId = null;
        }
    }
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    new BulkActionsManager();
    new AutoRefresh(2); // Auto-refresh every 2 minutes
    
    // Initialize Bootstrap tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
    tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>
@endpush
@endsection