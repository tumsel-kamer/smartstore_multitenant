@extends('layouts.app')

@section('title', 'Commande ' . $order->order_number)

@section('content')
<div class="container-fluid">
    <!-- En-tête avec statut -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-file-invoice"></i> {{ $order->order_number }}
                @if($order->is_urgent)
                    <span class="badge bg-danger ms-2">
                        <i class="fas fa-exclamation-triangle"></i> URGENT
                    </span>
                @endif
            </h1>
            <small class="text-muted">Système de commandes - Détails complets</small>
        </div>
        <div>
            <a href="{{ route('orders.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
            <a href="{{ route('orders.edit', $order) }}" class="btn btn-primary">
                <i class="fas fa-edit"></i> Modifier
            </a>
            <div class="btn-group" role="group">
                <button type="button" class="btn btn-info dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="fas fa-print"></i> Documents
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="{{ route('orders.invoice', $order) }}" target="_blank">
                        <i class="fas fa-file-invoice"></i> Facture
                    </a></li>
                    <li><a class="dropdown-item" href="{{ route('orders.packing-slip', $order) }}" target="_blank">
                        <i class="fas fa-clipboard-list"></i> Bon de livraison
                    </a></li>
                    <li><a class="dropdown-item" href="{{ route('orders.shipping-label', $order) }}" target="_blank">
                        <i class="fas fa-shipping-fast"></i> Étiquette d'expédition
                    </a></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Progression de la commande -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <div class="progress-timeline">
                        <div class="progress-step {{ $order->status == 'pending' ? 'active' : ($order->hasPassedStatus('pending') ? 'completed' : '') }}">
                            <div class="step-circle">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="step-label">En attente</div>
                            @if($order->created_at)
                                <div class="step-date">{{ $order->created_at->format('d/m H:i') }}</div>
                            @endif
                        </div>
                        <div class="progress-step {{ $order->status == 'confirmed' ? 'active' : ($order->hasPassedStatus('confirmed') ? 'completed' : '') }}">
                            <div class="step-circle">
                                <i class="fas fa-check"></i>
                            </div>
                            <div class="step-label">Confirmée</div>
                            @if($order->confirmed_at)
                                <div class="step-date">{{ $order->confirmed_at->format('d/m H:i') }}</div>
                            @endif
                        </div>
                        <div class="progress-step {{ $order->status == 'preparing' ? 'active' : ($order->hasPassedStatus('preparing') ? 'completed' : '') }}">
                            <div class="step-circle">
                                <i class="fas fa-boxes"></i>
                            </div>
                            <div class="step-label">Préparation</div>
                            @if($order->preparing_at)
                                <div class="step-date">{{ $order->preparing_at->format('d/m H:i') }}</div>
                            @endif
                        </div>
                        <div class="progress-step {{ $order->status == 'shipped' ? 'active' : ($order->hasPassedStatus('shipped') ? 'completed' : '') }}">
                            <div class="step-circle">
                                <i class="fas fa-truck"></i>
                            </div>
                            <div class="step-label">Expédiée</div>
                            @if($order->shipped_at)
                                <div class="step-date">{{ $order->shipped_at->format('d/m H:i') }}</div>
                            @endif
                        </div>
                        <div class="progress-step {{ $order->status == 'delivered' ? 'active completed' : '' }}">
                            <div class="step-circle">
                                <i class="fas fa-home"></i>
                            </div>
                            <div class="step-label">Livrée</div>
                            @if($order->delivered_at)
                                <div class="step-date">{{ $order->delivered_at->format('d/m H:i') }}</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Informations principales -->
        <div class="col-xl-8">
            <!-- Informations de commande -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-info-circle"></i> Informations de la commande
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Date de commande</label>
                            <div class="fw-bold">{{ $order->created_at->format('d/m/Y à H:i') }}</div>
                            <small class="text-muted">{{ $order->created_at->diffForHumans() }}</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Date de livraison souhaitée</label>
                            @if($order->delivery_date)
                                <div class="fw-bold">{{ $order->delivery_date->format('d/m/Y') }}</div>
                                <small class="text-muted">
                                    @if($order->delivery_date->isToday())
                                        <span class="text-warning">Aujourd'hui</span>
                                    @elseif($order->delivery_date->isTomorrow())
                                        <span class="text-info">Demain</span>
                                    @elseif($order->delivery_date->isPast())
                                        <span class="text-danger">En retard</span>
                                    @else
                                        {{ $order->delivery_date->diffForHumans() }}
                                    @endif
                                </small>
                            @else
                                <div class="text-muted">Non définie</div>
                            @endif
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label text-muted">Adresse de livraison</label>
                            @if($order->delivery_address)
                                <div class="fw-bold">{{ $order->delivery_address }}</div>
                            @else
                                <div class="text-muted">Adresse client par défaut</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Détail des articles -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <div class="row align-items-center">
                        <div class="col">
                            <h6 class="m-0 font-weight-bold text-primary">
                                <i class="fas fa-shopping-cart"></i> Articles commandés ({{ $order->items->count() }} produits)
                            </h6>
                        </div>
                        <div class="col-auto">
                            <div class="btn-group btn-group-sm" role="group">
                                <a href="{{ route('sales.show', $sale) }}" class="btn btn-outline-info" title="Détails">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('sales.receipt', $sale) }}" class="btn btn-outline-primary" 
                                   title="Ticket" target="_blank">
                                    <i class="bi bi-printer"></i>
                                </a>
                                @if($sale->status == 'completed' && $sale->can_be_refunded)
                                    <button class="btn btn-outline-warning" title="Rembourser"
                                            onclick="confirmRefund({{ $sale->id }})">
                                        <i class="bi bi-arrow-return-left"></i>
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Détail des articles -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <div class="row align-items-center">
                        <div class="col">
                            <h6 class="m-0 font-weight-bold text-primary">
                                <i class="fas fa-shopping-cart"></i> Articles commandés ({{ $order->items->count() }} produits)
                            </h6>
                        </div>
                        <div class="col-auto">
                            <div class="btn-group btn-group