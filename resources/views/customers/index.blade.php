@extends('layouts.app')

@section('title', 'Customers')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3">Customers</h1>
        <a href="{{ route('customers.create') }}" class="btn btn-primary">Add Customer</a>
    </div>

    <!-- Search Form -->
    <form id="searchForm" method="GET" class="mb-3">
        <div class="input-group">
            <input type="text" name="search" id="searchInput" class="form-control" placeholder="Search customers...">
            <button class="btn btn-outline-secondary" type="submit">Search</button>
        </div>
    </form>

    <!-- Table Container (AJAX replaces this div) -->
    <div id="customersTable">
        @include('customers.partials.table', ['customers' => $customers])
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    function loadTable(url) {
        fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(res => res.text())
            .then(html => {
                document.querySelector('#customersTable').innerHTML = html;
            });
    }

    // Search submit
    document.querySelector('#searchForm').addEventListener('submit', function (e) {
        e.preventDefault();
        const query = new URLSearchParams(new FormData(this)).toString();
        loadTable(`{{ route('customers.index') }}?${query}`);
    });

    // Delegate click events for sorting/pagination
    document.addEventListener('click', function (e) {
        if (e.target.tagName === 'A' && e.target.closest('#customersTable')) {
            e.preventDefault();
            loadTable(e.target.href);
        }
    });
});
</script>
@endpush

