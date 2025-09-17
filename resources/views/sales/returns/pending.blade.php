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
            <a href="{{ route('sales.returns.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i>New Return
            </a>
            <a href="{{ route('sales.returns.index') }}" class="btn btn-outline-secondary">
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
                                {{ $pendingReturns->total() }}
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
                                {{ number_format($estimatedValue ?? 0, 0, ',', ' ') }} FCFA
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
            <form method="GET" action="{{ route('sales.returns.pending') }}" class="row g-3">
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
                <form id="bulk-action-form" method="POST" action="{{ route('sales.returns.bulkUpdate') }}">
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
                                        <a href="{{ route('sales.show', $return->sale) }}" 
                                           class="text-decoration-none">
                                            <i class="fas fa-external-link-alt me-1"></i>
                                            Sale #{{ $return->sale->id }}
                                        </a>
                                    </td>
                                    <td>
                                        @if($return->sale->customer)
                                            <div>
                                                <strong>{{ $return->sale->customer->name }}</strong>
                                                @if($return->sale->customer->email)
                                                    <br><small class="text-muted">{{ Str::limit($return->sale->customer->email, 25) }}</small>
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
                                                @if($return->product->code)
                                                    <br><small class="text-muted">Code: {{ $return->product->code }}</small>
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
                                            <a href="{{ route('sales.returns.show', $return) }}" 
                                               class="btn btn-sm btn-outline-info" title="View details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            
                                            <!-- Approve Button -->
                                            <form action="{{ route('sales.returns.updateStatus', $return) }}" 
                                                method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="completed">
                                                <button type="submit" class="btn btn-sm btn-success" 
                                                        title="Approve"
                                                        onclick="return confirm('Are you sure you want to approve this return? Stock will be updated.')">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                            
                                            <!-- Reject Button -->
                                            <form action="{{ route('sales.returns.updateStatus', $return) }}" 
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
                    <a href="{{ route('sales.returns.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i>Create New Return
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

@push('styles')
@include('sales.returns.styles')
@endpush

@push('scripts')
<script src="{{ asset('js/pages/sales-returns-pending.js') }}"></script>
@endpush
@endsection