@extends('layouts.app')

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
@endpush

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Historique des Mouvements de Stock</h1>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('inventory-movements.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="product-search" class="form-label">Filtrer par Produit</label>
                    <input type="hidden" name="product_id" id="product_id" value="{{ $filters['product_id'] ?? '' }}">
                    <select id="product-search" placeholder="Rechercher un produit..."></select>
                </div>
                <div class="col-md-2">
                    <label for="type" class="form-label">Type de Mouvement</label>
                    <select name="type" id="type" class="form-select">
                        <option value="">Tous</option>
                        @foreach($movementTypes as $key => $label)
                            <option value="{{ $key }}" {{ ($filters['type'] ?? '') == $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="date_from" class="form-label">Du</label>
                    <input type="date" name="date_from" id="date_from" class="form-control" value="{{ $filters['date_from'] ?? '' }}">
                </div>
                <div class="col-md-2">
                    <label for="date_to" class="form-label">Au</label>
                    <input type="date" name="date_to" id="date_to" class="form-control" value="{{ $filters['date_to'] ?? '' }}">
                </div>
                <div class="col-md-2 d-flex">
                    <button type="submit" class="btn btn-primary me-2"><i class="fas fa-filter me-1"></i>Filtrer</button>
                    <a href="{{ route('inventory-movements.index') }}" class="btn btn-secondary" title="Annuler les filtres"><i class="fas fa-times"></i></a>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th><a href="{{ route('inventory-movements.index', array_merge(request()->query(), ['sort_by' => 'created_at', 'sort_direction' => ($sortBy == 'created_at' && $sortDirection == 'asc') ? 'desc' : 'asc'])) }}" class="text-decoration-none text-dark">Date @if ($sortBy == 'created_at')<i class="fas fa-sort-{{ $sortDirection == 'asc' ? 'up' : 'down' }} ms-1"></i>@endif
