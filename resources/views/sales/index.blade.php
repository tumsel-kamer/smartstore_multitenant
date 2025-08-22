{{-- resources/views/sales/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Historique des ventes')

@push('styles')
<style>
    .clickable-row {
        cursor: pointer;
    }
    .clickable-row .actions-cell a, .clickable-row .actions-cell button {
        cursor: pointer; /* Garder le curseur normal pour les boutons */
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-shopping-cart me-2"></i>Historique des ventes
        </h1>
        <div>
            <a href="{{ route('sales.export.pdf', request()->query()) }}" class="btn btn-danger" target="_blank">
                <i class="fas fa-file-pdf me-2"></i>Exporter en PDF
            </a>
            <a href="{{ route('sales.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Nouvelle vente
            </a>
        </div>
    </div>

    {{-- Filtres --}}
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('sales.index') }}" class="row g-3">
                <div class="col-lg-3 col-md-6">
                    <label for="customer_id" class="form-label">Client</label>
                    <select name="customer_id" id="customer_id" class="form-select">
                        <option value="">Tous les clients</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}" {{ request('customer_id') == $customer->id ? 'selected' : '' }}>
                                {{ $customer->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-2 col-md-6">
                    <label for="status" class="form-label">Statut</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">Tous les statuts</option>
                        @foreach($statuses as $status)
                            <option value="{{ $status->value }}" {{ request('status') == $status->value ? 'selected' : '' }}>
                                {{ $status->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-2 col-md-4">
                    <label for="date_from" class="form-label">Date de début</label>
                    <input type="date" name="date_from" id="date_from" class="form-control" value="{{ request('date_from') }}">
                </div>
                <div class="col-lg-2 col-md-4">
                    <label for="date_to" class="form-label">Date de fin</label>
                    <input type="date" name="date_to" id="date_to" class="form-control" value="{{ request('date_to') }}">
                </div>
                <div class="col-lg-3 col-md-4">
                    <button type="submit" class="btn btn-outline-primary me-2">
                        <i class="fas fa-search me-1"></i>Filtrer
                    </button>
                    <a href="{{ route('sales.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times me-1"></i>Effacer
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Tableau des ventes --}}
    <div class="card">
        <div class="card-body">
            @if($sales->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Date de Vente</th>
                                <th>Client</th>
                                <th>Désignation</th>
                                <th>Articles</th>
                                <th>Sous-total</th>
                                <th>Statut</th>
                                <th>Remise</th>
                                <th>Total</th>
                                <th>Vendeur</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sales as $sale)
                                <tr class="clickable-row" data-href="{{ route('sales.show', $sale) }}">
                                    <td><strong>#{{ $sale->id }}</strong></td>
                                    <td>{{ ($sale->sale_date ?? $sale->created_at)->format('d/m/Y') }}</td>
                                    <td>
                                        @if($sale->customer)
                                            <span class="badge bg-info">{{ $sale->customer->name }}</span>
                                        @else
                                            <span class="text-muted">Client anonyme</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($sale->notes)
                                            <span title="{{ $sale->notes }}">{{ \Illuminate\Support\Str::limit($sale->notes, 30) }}</span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $sale->items->count() }} article(s)</span>
                                    </td>
                                    <td>{{ number_format($sale->subtotal, 2) }} FCFA</td>
                                    <td>
                                        <span class="badge {{ $sale->status->badgeClass() }}">{{ $sale->status->label() }}</span>
                                    </td>
                                    <td>
                                        @if($sale->discount_percentage > 0)
                                            <span class="badge bg-success">{{ $sale->discount_percentage }}%</span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td><strong>{{ number_format($sale->total_amount, 2) }} FCFA</strong></td>
                                    <td>{{ $sale->user->name ?? 'N/A' }}</td>
                                    <td class="actions-cell">
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="{{ route('sales.show', $sale) }}" class="btn btn-outline-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('sales.edit', $sale) }}" class="btn btn-outline-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="{{ route('sales.returns.create', ['sale_id' => $sale->id]) }}" class="btn btn-outline-secondary">
                                                <i class="fas fa-undo"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <div class="d-flex justify-content-center mt-4">
                    {{ $sales->withQueryString()->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Aucune vente trouvée</h5>
                    <p class="text-muted">Commencez par créer votre première vente.</p>
                    <a href="{{ route('sales.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Créer une vente
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.clickable-row').forEach(row => {
        row.addEventListener('click', function(event) {
            // Ne pas rediriger si le clic est sur la cellule d'actions ou un de ses enfants (boutons, liens)
            if (event.target.closest('.actions-cell')) {
                return;
            }
            window.location.href = this.dataset.href;
        });
    });
});
</script>
@endpush
