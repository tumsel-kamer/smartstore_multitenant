@extends('layouts.app')

@section('title', 'Gestion des Commandes - SmartStore')

@section('styles')
<!-- Bootstrap CSS local -->
<link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
<!-- Font Awesome local -->
<link href="{{ asset('css/font-awesome.min.css') }}" rel="stylesheet">
<!-- Animate.css local -->
<link href="{{ asset('css/animate.min.css') }}" rel="stylesheet">
<!-- SweetAlert2 CSS local -->
<link href="{{ asset('css/sweetalert2.min.css') }}" rel="stylesheet">

<style>
    .status-badge {
        font-size: 0.75rem;
        padding: 0.375rem 0.75rem;
        border-radius: 50px;
    }
    
    .card-hover {
        transition: all 0.3s ease;
        border: 1px solid #e9ecef;
    }
    
    .card-hover:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        border-color: #007bff;
    }
    
    /* Cartes statistiques avec le même style que index.blade.php */
    .border-left-primary {
        border-left: 0.25rem solid #4e73df !important;
    }
    
    .border-left-success {
        border-left: 0.25rem solid #1cc88a !important;
    }
    
    .border-left-warning {
        border-left: 0.25rem solid #f6c23e !important;
    }
    
    .border-left-danger {
        border-left: 0.25rem solid #e74a3b !important;
    }
    
    .text-primary {
        color: #4e73df !important;
    }
    
    .text-success {
        color: #1cc88a !important;
    }
    
    .text-warning {
        color: #f6c23e !important;
    }
    
    .text-danger {
        color: #e74a3b !important;
    }
    
    .text-xs {
        font-size: 0.7rem;
    }
    
    .font-weight-bold {
        font-weight: 700 !important;
    }
    
    .text-uppercase {
        text-transform: uppercase !important;
    }
    
    .text-gray-800 {
        color: #5a5c69 !important;
    }
    
    .text-gray-300 {
        color: #dddfeb !important;
    }
    
    .shadow {
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15) !important;
    }
    
    .h-100 {
        height: 100% !important;
    }
    
    .py-2 {
        padding-top: 0.5rem !important;
        padding-bottom: 0.5rem !important;
    }
    
    .no-gutters {
        margin-right: 0;
        margin-left: 0;
    }
    
    .no-gutters > .col,
    .no-gutters > [class*="col-"] {
        padding-right: 0;
        padding-left: 0;
    }
    
    .mr-2 {
        margin-right: 0.5rem !important;
    }
    
    .mb-1 {
        margin-bottom: 0.25rem !important;
    }
    
    .mb-0 {
        margin-bottom: 0 !important;
    }
    
    .h5 {
        font-size: 1.25rem;
    }
    
    .quick-actions {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 1rem;
        margin-bottom: 2rem;
    }
    
    .filter-card {
        background: white;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        padding: 1.5rem;
        margin-bottom: 2rem;
    }
    
    .table-actions {
        display: flex;
        gap: 0.5rem;
    }
    
    .table-actions .btn {
        padding: 0.375rem 0.75rem;
        font-size: 0.875rem;
    }
    
    .overdue-badge {
        animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
        0% { opacity: 1; }
        50% { opacity: 0.5; }
        100% { opacity: 1; }
    }
    
    .order-timeline {
        position: relative;
        padding-left: 2rem;
    }
    
    .order-timeline::before {
        content: '';
        position: absolute;
        left: 0.5rem;
        top: 0;
        bottom: 0;
        width: 2px;
        background: #dee2e6;
    }
    
    .timeline-item {
        position: relative;
        margin-bottom: 1rem;
    }
    
    .timeline-item::before {
        content: '';
        position: absolute;
        left: -0.75rem;
        top: 0.5rem;
        width: 1rem;
        height: 1rem;
        border-radius: 50%;
        background: #007bff;
        border: 2px solid white;
        box-shadow: 0 0 0 2px #007bff;
    }
    
    .search-container {
        position: relative;
    }
    
    .search-container .fas {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: #6c757d;
    }
    
    .search-container input {
        padding-left: 2.5rem;
    }
</style>
@endsection

@section('content')
<div class="container-fluid py-4">
    
    <!-- En-tête avec boutons d'action -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-dolly me-2"></i>
            Gestion des Commandes
        </h1>
        <div class="btn-group" role="group">
            <button type="button" class="btn btn-outline-primary" onclick="location.reload()">
                <i class="fas fa-sync-alt me-1"></i>Actualiser
            </button>
            <a href="{{ route('orders.create') }}" class="btn btn-primary me-2">
                <i class="fas fa-plus me-1"></i>
                Nouvelle commande
            </a>
            <div class="btn-group" role="group">
                <button class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="fas fa-download me-1"></i>
                    Exporter
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="#"><i class="fas fa-file-excel me-2"></i>Excel</a></li>
                    <li><a class="dropdown-item" href="#"><i class="fas fa-file-pdf me-2"></i>PDF</a></li>
                    <li><a class="dropdown-item" href="#"><i class="fas fa-file-csv me-2"></i>CSV</a></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Cartes statistiques avec le style de index.blade.php -->
    <div class="row">
        <!-- Commandes ce mois -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Commandes ce mois
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $stats['monthly_orders'] }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-shopping-cart fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Chiffre d'affaires -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Chiffre d'affaires (XAF)
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format((float)$stats['monthly_revenue'], 0, ',', ' ') }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-coins fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- En attente -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                En attente
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $stats['pending_orders'] }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- En retard -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                En retard
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $stats['overdue_orders'] }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtres avancés -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-filter me-2"></i>Filtres
            </h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('orders.index') }}">
                <div class="row">
                    <div class="col-md-3">
                        <div class="search-container mb-3">
                            <i class="fas fa-search"></i>
                            <input type="text" class="form-control" name="search" placeholder="Rechercher..." value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <select class="form-select mb-3" name="status">
                            <option value="">Tous les statuts</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>En attente</option>
                            <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmée</option>
                            <option value="preparing" {{ request('status') == 'preparing' ? 'selected' : '' }}>En préparation</option>
                            <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>Expédiée</option>
                            <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Livrée</option>
                            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Annulée</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select class="form-select mb-3" name="payment_status">
                            <option value="">Paiement</option>
                            <option value="pending" {{ request('payment_status') == 'pending' ? 'selected' : '' }}>En attente</option>
                            <option value="partial" {{ request('payment_status') == 'partial' ? 'selected' : '' }}>Partiel</option>
                            <option value="paid" {{ request('payment_status') == 'paid' ? 'selected' : '' }}>Payée</option>
                            <option value="refunded" {{ request('payment_status') == 'refunded' ? 'selected' : '' }}>Remboursée</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="date" class="form-control mb-3" name="date_from" value="{{ request('date_from') }}">
                    </div>
                    <div class="col-md-2">
                        <input type="date" class="form-control mb-3" name="date_to" value="{{ request('date_to') }}">
                    </div>
                    <div class="col-md-1">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-filter"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Table des commandes -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-list-alt me-2"></i>Liste des Commandes
            </h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">N° Commande</th>
                            <th>Client</th>
                            <th>Date</th>
                            <th>Statut</th>
                            <th>Paiement</th>
                            <th>Total</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                        <tr class="{{ $order->is_overdue ? 'table-warning' : '' }}">
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <strong>{{ $order->order_number }}</strong>
                                    @if($order->is_overdue)
                                    <span class="badge bg-danger ms-2 overdue-badge">
                                        <i class="fas fa-exclamation-triangle me-1"></i>
                                        En retard
                                    </span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div>
                                    <strong>{{ $order->customer?->name ?? 'Client Supprimé' }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $order->customer?->email }}</small>
                                </div>
                            </td>
                            <td>
                                <div>
                                    {{ $order->created_at->format('d/m/Y') }}
                                    <br>
                                    <small class="text-muted">{{ $order->created_at->format('H:i') }}</small>
                                </div>
                            </td>
                            <td>
                                <span class="badge {{ $order->status->badgeClass() }} status-badge">
                                    {{ $order->status->label() }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-{{ $order->payment_status_badge_color }} status-badge">
                                    <i class="{{ $order->payment_status_icon }} me-1"></i>
                                    {{ $order->payment_status_label }}
                                </span>
                            </td>
                            <td>
                                <strong>{{ $order->formatted_total }}</strong>
                            </td>
                            <td class="text-center">
                                <div class="table-actions">
                                    <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm btn-outline-primary" title="Voir">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('orders.edit', $order->id) }}" class="btn btn-sm btn-outline-secondary" title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button class="btn btn-sm btn-outline-danger" title="Supprimer" onclick="confirmDelete('{{ $order->id }}')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Pagination -->
        <div class="card-footer d-flex justify-content-between align-items-center">
            <div>
                <small class="text-muted">Affichage de {{ $orders->firstItem() }} à {{ $orders->lastItem() }} sur {{ $orders->total() }} résultats</small>
            </div>
            <nav>
                {{ $orders->links() }}
            </nav>
        </div>
    </div>
</div>

<!-- Modal de Détail de Commande -->
@if(isset($orderDetail))
<div class="modal fade" id="orderDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-file-invoice me-2"></i>
                    Détails de la Commande #{{ $orderDetail->order_number }}
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <!-- Informations client -->
                    <div class="col-md-6">
                        <div class="card card-hover mb-3">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">
                                    <i class="fas fa-user me-2"></i>
                                    Informations Client
                                </h6>
                            </div>
                            <div class="card-body">
                                <p><strong>Nom:</strong> {{ $orderDetail->customer->name }}</p>
                                <p><strong>Email:</strong> {{ $orderDetail->customer->email }}</p>
                                <p><strong>Téléphone:</strong> {{ $orderDetail->customer->phone }}</p>
                                <p class="mb-0"><strong>Adresse:</strong><br>
                                {{ $orderDetail->shipping_address }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Informations commande -->
                    <div class="col-md-6">
                        <div class="card card-hover mb-3">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Détails Commande
                                </h6>
                            </div>
                            <div class="card-body">
                                <p><strong>Date:</strong> {{ $orderDetail->created_at->format('d/m/Y H:i') }}</p>
                                <p><strong>Statut:</strong>
                                    <span class="badge {{ $orderDetail->status->badgeClass() }}">{{ $orderDetail->status->label() }}</span>
                                </p>
                                <p><strong>Paiement:</strong>
                                    <span class="badge bg-{{ $orderDetail->payment_status_badge_color }}">{{ $orderDetail->payment_status_label }}</span>
                                </p>
                                <p><strong>Méthode:</strong> {{ $orderDetail->payment_method }}</p>
                                <p class="mb-0"><strong>Suivi:</strong> {{ $orderDetail->tracking_number ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Articles de la commande -->
                <div class="card card-hover">
                    <div class="card-header bg-light">
                        <h6 class="mb-0">
                            <i class="fas fa-shopping-bag me-2"></i>
                            Articles Commandés
                        </h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-borderless mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Produit</th>
                                        <th class="text-center">Quantité</th>
                                        <th class="text-end">Prix unitaire</th>
                                        <th class="text-end">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($orderDetail->items as $item)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" class="rounded me-3" style="width: 60px; height: 60px;">
                                                <div>
                                                    <strong>{{ $item->product->name }}</strong>
                                                    <br>
                                                    <small class="text-muted">Réf: {{ $item->product->sku }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center">{{ $item->quantity }}</td>
                                        <td class="text-end">{{ number_format((float)$item->unit_price, 0, ',', ' ') }} XAF</td>
                                        <td class="text-end"><strong>{{ number_format((float)$item->total_price, 0, ',', ' ') }} XAF</strong></td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="bg-light">
                                    <tr>
                                        <th colspan="3" class="text-end">Sous-total:</th>
                                        <th class="text-end">{{ number_format((float)$orderDetail->subtotal, 0, ',', ' ') }} XAF</th>
                                    </tr>
                                    <tr>
                                        <th colspan="3" class="text-end">TVA ({{ $orderDetail->tax_rate }}%):</th>
                                        <th class="text-end">{{ number_format((float)$orderDetail->tax_amount, 0, ',', ' ') }} XAF</th>
                                    </tr>
                                    <tr>
                                        <th colspan="3" class="text-end">Livraison:</th>
                                        <th class="text-end">{{ number_format((float)$orderDetail->shipping_cost, 0, ',', ' ') }} XAF</th>
                                    </tr>
                                    <tr class="border-top">
                                        <th colspan="3" class="text-end">Total:</th>
                                        <th class="text-end text-primary">{{ $orderDetail->formatted_total }}</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                <a href="{{ route('orders.print', $orderDetail->id) }}" class="btn btn-primary">
                    <i class="fas fa-print me-1"></i>
                    Imprimer
                </a>
                <a href="{{ route('orders.email', $orderDetail->id) }}" class="btn btn-success">
                    <i class="fas fa-envelope me-1"></i>
                    Envoyer par email
                </a>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@section('scripts')
<!-- Bootstrap Bundle JS local -->
<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
<!-- SweetAlert2 JS local -->
<script src="{{ asset('js/sweetalert2.min.js') }}"></script>

<script>
    // Fonction pour mettre à jour le statut d'une commande
    function updateStatus(orderId, newStatus) {
        const statusLabels = {
            'confirmed': 'confirmer',
            'preparing': 'mettre en préparation',
            'shipped': 'expédier',
            'delivered': 'marquer comme livrée'
        };
        
        Swal.fire({
            title: `Voulez-vous ${statusLabels[newStatus]} cette commande ?`,
            text: "Cette action mettra à jour le statut de la commande.",
            icon: "info",
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Confirmer',
            cancelButtonText: 'Annuler'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`/orders/${orderId}/status`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        status: newStatus
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire("Succès!", "Le statut de la commande a été mis à jour.", "success")
                        .then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire("Erreur!", data.message || "Une erreur s'est produite.", "error");
                    }
                })
                .catch(error => {
                    Swal.fire("Erreur!", "Une erreur s'est produite lors de la mise à jour.", "error");
                });
            }
        });
    }

    // Fonction pour annuler une commande
    function cancelOrder(orderId) {
        Swal.fire({
            title: "Annuler cette commande ?",
            text: "Cette action est irréversible. La commande sera annulée et le stock libéré.",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Oui, annuler',
            cancelButtonText: 'Non, garder la commande'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: "Raison de l'annulation",
                    input: 'text',
                    inputPlaceholder: "Entrez la raison de l'annulation...",
                    showCancelButton: true,
                    confirmButtonText: "Confirmer l'annulation",
                    cancelButtonText: 'Annuler',
                    confirmButtonColor: '#d33',
                    inputValidator: (value) => {
                        if (!value) {
                            return 'Vous devez saisir une raison !';
                        }
                    }
                }).then((reasonResult) => {
                    if (reasonResult.isConfirmed) {
                        fetch(`/orders/${orderId}/cancel`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            },
                            body: JSON.stringify({
                                reason: reasonResult.value
                            })
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                Swal.fire("Commande annulée!", "La commande a été annulée avec succès.", "success")
                                .then(() => {
                                    location.reload();
                                });
                            } else {
                                Swal.fire("Erreur!", data.message || "Une erreur s'est produite.", "error");
                            }
                        })
                        .catch(error => {
                            Swal.fire("Erreur!", "Une erreur s'est produite lors de l'annulation.", "error");
                        });
                    }
                });
            }
        });
    }

    // Fonction pour confirmer la suppression
    function confirmDelete(orderId) {
        Swal.fire({
            title: "Supprimer cette commande ?",
            text: "Une fois supprimée, cette commande ne pourra plus être récupérée !",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Oui, supprimer',
            cancelButtonText: 'Annuler'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`/orders/${orderId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire("Supprimée!", "La commande a été supprimée.", "success")
                        .then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire("Erreur!", data.message || "Une erreur s'est produite.", "error");
                    }
                })
                .catch(error => {
                    Swal.fire("Erreur!", "Une erreur s'est produite lors de la suppression.", "error");
                });
            }
        });
    }

    // Initialisation des tooltips
    document.addEventListener('DOMContentLoaded', function() {
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
        tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });

        // Afficher le modal si on vient d'une page de détail
        const orderDetailModalEl = document.getElementById('orderDetailModal');
        if (orderDetailModalEl) {
            const orderModal = new bootstrap.Modal(orderDetailModalEl);
            orderModal.show();
        }
    });
</script>
@endsection