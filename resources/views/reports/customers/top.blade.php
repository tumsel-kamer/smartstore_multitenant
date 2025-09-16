@extends('layouts.app')

@section('title', 'Meilleurs Clients')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 mb-0">
                <i class="fas fa-star me-2"></i>Meilleurs Clients
            </h1>
            <p class="text-muted mb-0">Classement des clients par chiffre d'affaires sur les {{ $period }} derniers jours</p>
        </div>
        <div>
            <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary me-2">
                <i class="fas fa-arrow-left me-1"></i>Retour
            </a>
            <button onclick="window.print()" class="btn btn-outline-primary">
                <i class="fas fa-print me-1"></i>Imprimer
            </button>
        </div>
    </div>

    <!-- Period Selector -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-calendar me-2"></i>Période d'Analyse</h5>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('reports.customers.top') }}" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="period" class="form-label">Période (jours)</label>
                    <select class="form-select" id="period" name="period">
                        @foreach([7, 30, 90, 180, 365] as $days)
                            <option value="{{ $days }}" {{ $days == $period ? 'selected' : '' }}>{{ $days }} jours</option>
                        @endforeach
                    </select>
                </div>      
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-filter me-1"></i>Filtrer
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Table -->  
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-table me-2"></i>Classement des Clients</h5>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Client</th>
                        <th scope="col">Email</th>
                        <th scope="col">Téléphone</th>
                        <th scope="col" class="text-end">Total Dépensé</th>
                        <th scope="col" class="text-end">Commandes Passées</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($topCustomers as $index => $customer)
                    <tr>
                        <th scope="row">{{ $index + 1 }}</th>
                        <td>{{ $customer->name }}</td>
                        <td>{{ $customer->email }}</td>
                        <td>{{ $customer->phone ?? 'N/A' }}</td>
                        <td class="text-end">{{ format_currency($customer->total_spent) }}</td>
                        <td class="text-end">{{ $customer->orders_count }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">Aucun client trouvé pour la période sélectionnée.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
    