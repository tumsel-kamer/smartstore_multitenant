@extends('layouts.app')

@section('title', 'Point de Vente - Historique')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="bi bi-shop"></i> Point de Vente (POS)
            </h1>
            <small class="text-muted">Historique des ventes directes</small>
        </div>
        <div>
            <a href="{{ route('sales.create') }}" class="btn btn-success">
                <i class="bi bi-plus-circle"></i> Nouvelle vente
            </a>
        </div>
    </div>

    <!-- Statistiques rapides POS -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Ventes aujourd'hui
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($todaySales ?? 0, 2) }} €
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-cash-coin fa-2x text-gray-300"></i>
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
                                Transactions du jour
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $todayTransactions ?? 0 }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-receipt fa-2x text-gray-300"></i>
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
                                Panier moyen
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($averageBasket ?? 0, 2) }} €
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-basket fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Ventes du mois
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($monthlySales ?? 0, 2) }} €
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-calendar-month fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtres rapides POS -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <div class="row align-items-center">
                <div class="col">
                    <h6 class="m-0 font-weight-bold text-primary">Filtres rapides</h6>
                </div>
                <div class="col-auto">
                    <button class="btn btn-sm btn-outline-primary" onclick="resetFilters()">
                        <i class="bi bi-arrow-clockwise"></i> Reset
                    </button>
                </div>
            </div>
        </div>
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label for="filter-period" class="form-label">Période</label>
                    <select name="period" id="filter-period" class="form-select form-select-sm">
                        <option value="">Toutes</option>
                        <option value="today" {{ request('period') == 'today' ? 'selected' : '' }}>Aujourd'hui</option>
                        <option value="yesterday" {{ request('period') == 'yesterday' ? 'selected' : '' }}>Hier</option>
                        <option value="week" {{ request('period') == 'week' ? 'selected' : '' }}>Cette semaine</option>
                        <option value="month" {{ request('period') == 'month' ? 'selected' : '' }}>Ce mois</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="filter-payment-method" class="form-label">Paiement</label>
                    <select name="payment_method" id="filter-payment-method" class="form-select form-select-sm">
                        <option value="">Tous</option>
                        <option value="cash" {{ request('payment_method') == 'cash' ? 'selected' : '' }}>Espèces</option>
                        <option value="card" {{ request('payment_method') == 'card' ? 'selected' : '' }}>Carte</option>
                        <option value="check" {{ request('payment_method') == 'check' ? 'selected' : '' }}>Chèque</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="filter-customer" class="form-label">Client</label>
                    <select name="customer_id" id="filter-customer" class="form-select form-select-sm">
                        <option value="">Tous</option>
                        <option value="anonymous" {{ request('customer_id') == 'anonymous' ? 'selected' : '' }}>Ventes anonymes</option>
                        @foreach($customers ?? [] as $customer)
                            <option value="{{ $customer->id }}" {{ request('customer_id') == $customer->id ? 'selected' : '' }}>
                                {{ $customer->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="filter-min-amount" class="form-label">Montant min.</label>
                    <input type="number" name="min_amount" id="filter-min-amount" class="form-control form-control-sm" 
                           value="{{ request('min_amount') }}" step="0.01">
                </div>
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-primary btn-sm d-block w-100">
                        <i class="bi bi-funnel"></i> Filtrer
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Table des ventes POS -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="bi bi-list"></i> Historique des ventes ({{ $sales->total() }} résultats)
            </h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="dataTable" width="100%">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Date</th>
                            <th>Client</th>
                            <th>Articles</th>
                            <th>Montant</th>
                            <th>Paiement</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sales as $sale)
                            <tr>
                                <td>
                                    <strong>#{{ str_pad($sale->id, 6, '0', STR_PAD_LEFT) }}</strong>
                                </td>
                                <td>
                                    {{ $sale->created_at->format('d/m/Y H:i') }}
                                    <br>
                                    <small class="text-muted">{{ $sale->created_at->diffForHumans() }}</small>
                                </td>
                                <td>
                                    @if($sale->customer)
                                        <strong>{{ $sale->customer->name }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $sale->customer->email }}</small>
                                    @else
                                        <span class="badge bg-secondary">Vente anonyme</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $sale->items_count }} articles</span>
                                    <br>
                                    <small class="text-muted">{{ $sale->total_quantity }} unités</small>
                                </td>
                                <td class="text-end">
                                    <strong class="text-success">{{ number_format($sale->total_amount, 2) }} €</strong>
                                    @if($sale->tax_amount > 0)
                                        <br>
                                        <small class="text-muted">dont TVA: {{ number_format($sale->tax_amount, 2) }} €</small>
                                    @endif
                                </td>
                                <td>
                                    @switch($sale->payment_method)
                                        @case('cash')
                                            <span class="badge bg-success">
                                                <i class="bi bi-cash-coin"></i> Espèces
                                            </span>
                                            @break
                                        @case('card')
                                            <span class="badge bg-primary">
                                                <i class="bi bi-credit-card"></i> Carte
                                            </span>
                                            @break
                                        @case('check')
                                            <span class="badge bg-warning">
                                                <i class="bi bi-file-earmark-text"></i> Chèque
                                            </span>
                                            @break
                                        @default
                                            <span class="badge bg-secondary">{{ $sale->payment_method }}</span>
                                    @endswitch
                                </td>
                                <td>
                                    @switch($sale->status)
                                        @case('completed')
                                            <span class="badge bg-success">
                                                <i class="bi bi-check-circle"></i> Finalisée
                                            </span>
                                            @break
                                        @case('cancelled')
                                            <span class="badge bg-danger">
                                                <i class="bi bi-x-circle"></i> Annulée
                                            </span>
                                            @break
                                        @case('refunded')
                                            <span class="badge bg-warning">
                                                <i class="bi bi-arrow-return-left"></i> Remboursée
                                            </span>
                                            @break
                                        @default
                                            <span class="badge bg-secondary">{{ $sale->status }}</span>
                                    @endswitch
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                <button class="btn btn-outline-primary" onclick="checkAllAvailability()">
                                    <i class="fas fa-sync"></i> Vérifier stock
                                </button>
                                <button class="btn btn-outline-info" onclick="showBackorderInfo()">
                                    <i class="fas fa-info-circle"></i> Info backorders
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-primary">
                                <tr>
                                    <th>Produit</th>
                                    <th>Prix unitaire</th>
                                    <th>Quantité</th>
                                    <th>Disponibilité</th>
                                    <th>Délai</th>
                                    <th>Total ligne</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                    <tr class="{{ $item->availability_status == 'out_of_stock' ? 'table-warning' : '' }}">
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if($item->product && $item->product->image)
                                                    <img src="{{ $item->product->image_url }}" 
                                                         alt="{{ $item->product_name }}" 
                                                         class="me-2" style="width: 50px; height: 50px; object-fit: cover;">
                                                @else
                                                    <div class="bg-light me-2 d-flex align-items-center justify-content-center" 
                                                         style="width: 50px; height: 50px;">
                                                        <i class="fas fa-box text-muted"></i>
                                                    </div>
                                                @endif
                                                <div>
                                                    <strong>{{ $item->product_name }}</strong>
                                                    <br>
                                                    <small class="text-muted">
                                                        Réf: {{ $item->product->reference ?? 'N/A' }}
                                                    </small>
                                                    @if($item->product && $item->product->category)
                                                        <br>
                                                        <span class="badge bg-light text-dark">{{ $item->product->category->name }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-end">{{ number_format($item->unit_price, 2) }} €</td>
                                        <td class="text-center">
                                            <span class="badge bg-info">{{ $item->quantity }}</span>
                                        </td>
                                        <td>
                                            @if($item->product)
                                                @if($item->product->current_stock >= $item->quantity)
                                                    <span class="badge bg-success">
                                                        <i class="fas fa-check"></i> En stock ({{ $item->product->current_stock }})
                                                    </span>
                                                @elseif($item->product->current_stock > 0)
                                                    <span class="badge bg-warning">
                                                        <i class="fas fa-exclamation-triangle"></i> 
                                                        Partiel ({{ $item->product->current_stock }}/{{ $item->quantity }})
                                                    </span>
                                                @else
                                                    <span class="badge bg-danger">
                                                        <i class="fas fa-times"></i> Rupture
                                                    </span>
                                                    @if($item->product->backorder_allowed)
                                                        <br><small class="text-info">Backorder autorisé</small>
                                                    @endif
                                                @endif
                                            @else
                                                <span class="badge bg-secondary">Produit supprimé</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($item->product && $item->product->lead_time_days)
                                                <span class="badge bg-info">
                                                    {{ $item->product->lead_time_days }} jours
                                                </span>
                                            @else
                                                <span class="text-muted">Immédiat</span>
                                            @endif
                                        </td>
                                        <td class="text-end fw-bold">{{ number_format($item->total_price, 2) }} €</td>
                                        <td>
                                            @switch($item->status ?? 'pending')
                                                @case('available')
                                                    <span class="badge bg-success">Disponible</span>
                                                    @break
                                                @case('reserved')
                                                    <span class="badge bg-info">Réservé</span>
                                                    @break
                                                @case('backordered')
                                                    <span class="badge bg-warning">Backorder</span>
                                                    @break
                                                @case('shipped')
                                                    <span class="badge bg-primary">Expédié</span>
                                                    @break
                                                @default
                                                    <span class="badge bg-secondary">En attente</span>
                                            @endswitch
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <th colspan="5" class="text-end">Sous-total :</th>
                                    <th class="text-end">{{ number_format($order->subtotal_amount, 2) }} €</th>
                                    <th></th>
                                </tr>
                                @if($order->shipping_cost > 0)
                                    <tr>
                                        <th colspan="5" class="text-end">Frais de livraison :</th>
                                        <th class="text-end">{{ number_format($order->shipping_cost, 2) }} €</th>
                                        <th></th>
                                    </tr>
                                @endif
                                @if($order->tax_amount > 0)
                                    <tr>
                                        <th colspan="5" class="text-end">TVA :</th>
                                        <th class="text-end">{{ number_format($order->tax_amount, 2) }} €</th>
                                        <th></th>
                                    </tr>
                                @endif
                                <tr class="table-success">
                                    <th colspan="5" class="text-end h5">TOTAL :</th>
                                    <th class="text-end h5 text-success">{{ number_format($order->total_amount, 2) }} €</th>
                                    <th></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Notes et commentaires -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-comment"></i> Notes et commentaires
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        @if($order->notes)
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted">Notes internes</label>
                                <div class="p-3 bg-light rounded">{{ $order->notes }}</div>
                            </div>
                        @endif
                        @if($order->customer_notes)
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted">Instructions client</label>
                                <div class="p-3 bg-warning bg-opacity-10 rounded border border-warning">
                                    <i class="fas fa-user text-warning me-2"></i>{{ $order->customer_notes }}
                                </div>
                            </div>
                        @endif
                    </div>
                    
                    <!-- Formulaire d'ajout de commentaire -->
                    <form action="{{ route('orders.add-comment', $order) }}" method="POST" class="mt-3">
                        @csrf
                        <div class="mb-3">
                            <label for="comment" class="form-label">Ajouter un commentaire</label>
                            <textarea class="form-control" name="comment" id="comment" rows="3" 
                                      placeholder="Commentaire interne..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Ajouter commentaire
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Panneau latéral -->
        <div class="col-xl-4">
            <!-- Informations client -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-user"></i> Informations client
                    </h6>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <div class="avatar-circle bg-primary text-white mb-2">
                            {{ strtoupper(substr($order->customer->name, 0, 2)) }}
                        </div>
                        <h5>{{ $order->customer->name }}</h5>
                        <p class="text-muted">{{ $order->customer->email }}</p>
                        @if($order->customer->phone)
                            <p class="text-muted">
                                <i class="fas fa-phone"></i> {{ $order->customer->phone }}
                            </p>
                        @endif
                    </div>
                    
                    <div class="row text-center">
                        <div class="col-4">
                            <div class="text-muted small">Commandes</div>
                            <div class="h5 mb-0">{{ $order->customer->orders_count ?? 0 }}</div>
                        </div>
                        <div class="col-4">
                            <div class="text-muted small">Total dépensé</div>
                            <div class="h5 mb-0">{{ number_format($order->customer->total_spent ?? 0, 2) }} €</div>
                        </div>
                        <div class="col-4">
                            <div class="text-muted small">Depuis</div>
                            <div class="h5 mb-0">{{ $order->customer->created_at->format('Y') }}</div>
                        </div>
                    </div>

                    <hr>
                    
                    <div class="d-grid">
                        <a href="{{ route('customers.show', $order->customer) }}" class="btn btn-outline-primary">
                            <i class="fas fa-eye"></i> Voir profil client
                        </a>
                    </div>
                </div>
            </div>

            <!-- Actions de commande -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-cogs"></i> Actions disponibles
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        @if($order->can_be_confirmed)
                            <button class="btn btn-success" onclick="updateOrderStatus('confirmed')">
                                <i class="fas fa-check"></i> Confirmer commande
                            </button>
                        @endif
                        
                        @if($order->can_be_prepared)
                            <button class="btn btn-warning" onclick="updateOrderStatus('preparing')">
                                <i class="fas fa-boxes"></i> Mettre en préparation
                            </button>
                        @endif
                        
                        @if($order->can_be_shipped)
                            <button class="btn btn-info" onclick="updateOrderStatus('shipped')">
                                <i class="fas fa-truck"></i> Marquer expédiée
                            </button>
                        @endif
                        
                        @if($order->can_be_delivered)
                            <button class="btn btn-success" onclick="updateOrderStatus('delivered')">
                                <i class="fas fa-home"></i> Marquer livrée
                            </button>
                        @endif
                        
                        <hr>
                        
                        <a href="{{ route('orders.duplicate', $order) }}" class="btn btn-outline-info">
                            <i class="fas fa-copy"></i> Dupliquer commande
                        </a>
                        
                        @if($order->can_be_cancelled)
                            <button class="btn btn-outline-danger" onclick="cancelOrder()">
                                <i class="fas fa-times"></i> Annuler commande
                            </button>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Informations de livraison -->
            @if($order->tracking_number || $order->shipping_method)
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="fas fa-shipping-fast"></i> Livraison
                        </h6>
                    </div>
                    <div class="card-body">
                        @if($order->shipping_method)
                            <div class="mb-3">
                                <label class="form-label text-muted">Méthode de livraison</label>
                                <div class="fw-bold">{{ $order->shipping_method }}</div>
                            </div>
                        @endif
                        
                        @if($order->tracking_number)
                            <div class="mb-3">
                                <label class="form-label text-muted">Numéro de suivi</label>
                                <div class="fw-bold">{{ $order->tracking_number }}</div>
                                <a href="{{ $order->tracking_url }}" target="_blank" class="btn btn-sm btn-outline-primary mt-2">
                                    <i class="fas fa-external-link-alt"></i> Suivre le colis
                                </a>
                            </div>
                        @endif
                        
                        @if($order->estimated_delivery_date)
                            <div class="mb-3">
                                <label class="form-label text-muted">Livraison estimée</label>
                                <div class="fw-bold">{{ $order->estimated_delivery_date->format('d/m/Y') }}</div>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Historique des statuts -->
            @if($order->statusHistory && $order->statusHistory->count() > 0)
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="fas fa-history"></i> Historique
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="timeline">
                            @foreach($order->statusHistory as $history)
                                <div class="timeline-item">
                                    <div class="timeline-marker bg-{{ $history->status == 'delivered' ? 'success' : 'primary' }}"></div>
                                    <div class="timeline-content">
                                        <div class="fw-bold">{{ $history->status_label }}</div>
                                        <div class="text-muted small">
                                            {{ $history->created_at->format('d/m/Y H:i') }}
                                            - {{ $history->user->name ?? 'Système' }}
                                        </div>
                                        @if($history->comment)
                                            <div class="text-muted small mt-1">{{ $history->comment }}</div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.progress-timeline {
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: relative;
}

.progress-step {
    display: flex;
    flex-direction: column;
    align-items: center;
    position: relative;
    flex: 1;
}

.step-circle {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #e9ecef;
    color: #6c757d;
    font-size: 1.2rem;
    position: relative;
    z-index: 2;
}

.progress-step.active .step-circle {
    background: #007bff;
    color: white;
    animation: pulse 2s infinite;
}

.progress-step.completed .step-circle {
    background: #28a745;
    color: white;
}

.step-label {
    font-weight: bold;
    margin-top: 10px;
    text-align: center;
    font-size: 0.9rem;
}

.step-date {
    font-size: 0.8rem;
    color: #6c757d;
    margin-top: 5px;
}

.progress-timeline::before {
    content: '';
    position: absolute;
    top: 25px;
    left: 25px;
    right: 25px;
    height: 2px;
    background: #e9ecef;
    z-index: 1;
}

.avatar-circle {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    font-weight: bold;
    margin: 0 auto;
}

@keyframes pulse {
    0% { box-shadow: 0 0 0 0 rgba(0, 123, 255, 0.7); }
    70% { box-shadow: 0 0 0 10px rgba(0, 123, 255, 0); }
    100% { box-shadow: 0 0 0 0 rgba(0, 123, 255, 0); }
}
</style>
@endpush

@push('scripts')
<script>
function updateOrderStatus(status) {
    const confirmMessages = {
        'confirmed': 'Confirmer cette commande ?',
        'preparing': 'Mettre cette commande en préparation ?',
        'shipped': 'Marquer cette commande comme expédiée ?',
        'delivered': 'Marquer cette commande comme livrée ?'
    };

    if (confirm(confirmMessages[status] || 'Confirmer le changement de statut ?')) {
        fetch(`{{ route('orders.update-status', $order) }}`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ 
                status: status,
                comment: prompt('Commentaire optionnel :')
            })
        }).then(response => {
            if (response.ok) {
                location.reload();
            } else {
                alert('Erreur lors de la mise à jour du statut');
            }
        });
    }
}

function cancelOrder() {
    const reason = prompt('Raison de l\'annulation :');
    if (reason !== null) {
        updateOrderStatusWithReason('cancelled', reason);
    }
}

function updateOrderStatusWithReason(status, reason) {
    fetch(`{{ route('orders.update-status', $order) }}`, {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ 
            status: status,
            comment: reason
        })
    }).then(response => {
        if (response.ok) {
            location.reload();
        } else {
            alert('Erreur lors de la mise à jour du statut');
        }
    });
}

function checkAllAvailability() {
    // Vérifier la disponibilité de tous les produits
    fetch(`{{ route('orders.check-availability', $order) }}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    }).then(response => response.json())
      .then(data => {
          if (data.success) {
              location.reload();
          }
      });
}

function showBackorderInfo() {
    // Afficher les informations sur les backorders
    alert('Les backorders permettent de commander des produits en rupture de stock. Ils seront expédiés dès réception des marchandises.');
}
</script>
@endpush