@extends('layouts.app')

@section('title', 'Détails Commande #' . $order->order_number)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- En-tête avec actions -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h3 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-shopping-cart me-2"></i>
                        Commande #{{ $order->order_number }}
                    </h3>
                    <div>   
                        @can('modifier-commandes')
                            @if(!in_array($order->status->value, ['delivered', 'cancelled']))
                                <a href="{{ route('orders.edit', $order) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i> Modifier
                                </a>
                            @endif
                        @endcan
                        
                        <a href="{{ route('orders.index') }}" class="btn btn-sm btn-secondary">
                            <i class="fas fa-arrow-left"></i> Retour
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    {{-- Alerts --}}
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show">
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
                        </div>
                    @endif

                    <!-- Informations principales -->
                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="mb-3"><i class="fas fa-user text-primary"></i> Informations client</h5>
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <th width="40%" class="text-muted">Client :</th>
                                    <td>
                                        <strong>{{ $order->customer->display_name ?? $order->customer->name }}</strong>
                                        @if($order->customer->customer_code)
                                            <small class="text-muted">({{ $order->customer->customer_code }})</small>
                                        @endif
                                    </td>
                                </tr>
                                @if($order->customer->phone)
                                <tr>
                                    <th class="text-muted">Téléphone :</th>
                                    <td>
                                        <i class="fas fa-phone text-success"></i>
                                        <a href="tel:{{ $order->customer->phone }}">{{ $order->customer->phone }}</a>
                                    </td>
                                </tr>
                                @endif
                                @if($order->customer->email)
                                <tr>
                                    <th class="text-muted">Email :</th>
                                    <td>
                                        <i class="fas fa-envelope text-info"></i>
                                        <a href="mailto:{{ $order->customer->email }}">{{ $order->customer->email }}</a>
                                    </td>
                                </tr>
                                @endif
                            </table>
                        </div>

                        <div class="col-md-6">
                            <h5 class="mb-3"><i class="fas fa-file-invoice text-primary"></i> Informations commande</h5>
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <th width="40%" class="text-muted">Numéro :</th>
                                    <td><strong>{{ $order->order_number }}</strong></td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Date :</th>
                                    <td>
                                        <i class="fas fa-calendar text-primary"></i>
                                        {{ $order->order_date ? $order->order_date->format('d/m/Y H:i') : $order->created_at->format('d/m/Y H:i') }}
                                    </td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Statut :</th>
                                    <td>
                                        <span class="badge {{ $order->status_badge_class }}">
                                            {{ $order->status_label }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Paiement :</th>
                                    <td>
                                        @php
                                            $paymentBadge = match($order->payment_status) {
                                                'paid' => 'bg-success',
                                                'partial' => 'bg-warning',
                                                'refunded' => 'bg-info',
                                                default => 'bg-secondary'
                                            };
                                            $paymentIcon = match($order->payment_status) {
                                                'paid' => 'fa-check-circle',
                                                'partial' => 'fa-clock',
                                                'refunded' => 'fa-undo',
                                                default => 'fa-hourglass-half'
                                            };
                                            $paymentLabel = match($order->payment_status) {
                                                'paid' => 'Payée',
                                                'partial' => 'Paiement partiel',
                                                'refunded' => 'Remboursée',
                                                default => 'En attente'
                                            };
                                        @endphp
                                        <span class="badge {{ $paymentBadge }}">
                                            <i class="fas {{ $paymentIcon }}"></i>
                                            {{ $paymentLabel }}
                                        </span>
                                    </td>
                                </tr>
                                @if($order->payment_method)
                                <tr>
                                    <th class="text-muted">Mode de paiement :</th>
                                    <td>
                                        @switch($order->payment_method)
                                            @case('cash')
                                                <i class="fas fa-money-bill-wave text-success"></i> Espèces
                                                @break
                                            @case('card')
                                                <i class="fas fa-credit-card text-primary"></i> Carte bancaire
                                                @break
                                            @case('transfer')
                                                <i class="fas fa-exchange-alt text-info"></i> Virement
                                                @break
                                            @case('mobile_money')
                                                <i class="fas fa-mobile-alt text-warning"></i> Mobile Money
                                                @break
                                            @default
                                                {{ ucfirst($order->payment_method) }}
                                        @endswitch
                                    </td>
                                </tr>
                                @endif
                            </table>
                        </div>
                    </div>

                    <!-- Adresse de livraison -->
                    @if($order->shipping_address)
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="alert alert-light border">
                                    <h5 class="mb-2">
                                        <i class="fas fa-truck text-primary"></i> Adresse de livraison
                                    </h5>
                                    <p class="mb-0 text-muted">
                                        <i class="fas fa-map-marker-alt text-danger"></i>
                                        {{ $order->shipping_address }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Articles -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <h5 class="mb-3">
                                <i class="fas fa-box text-primary"></i> Articles commandés
                            </h5>
                            @if($order->items && $order->items->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Produit</th>
                                                <th>Référence</th>
                                                <th class="text-end">Quantité</th>
                                                <th class="text-end">Prix unitaire</th>
                                                <th class="text-end">Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($order->items as $item)
                                                <tr>
                                                    <td>
                                                        <strong>{{ $item->product->name ?? 'Produit supprimé' }}</strong>
                                                    </td>
                                                    <td>
                                                        <code>{{ $item->product->sku ?? '-' }}</code>
                                                    </td>
                                                    <td class="text-end">
                                                        <span class="badge bg-secondary">{{ $item->quantity }}</span>
                                                    </td>
                                                    <td class="text-end">{{ number_format($item->unit_price, 0, ',', ' ') }} FCFA</td>
                                                    <td class="text-end">
                                                        <strong>{{ number_format($item->total_price, 0, ',', ' ') }} FCFA</strong>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot class="table-light">
                                            <tr>
                                                <th colspan="4" class="text-end">Sous-total :</th>
                                                <th class="text-end">{{ number_format($order->total_amount, 0, ',', ' ') }} FCFA</th>
                                            </tr>
                                            @if($order->tax_amount > 0)
                                            <tr>
                                                <th colspan="4" class="text-end">
                                                    TVA ({{ config('app.tax_rate', 19.25) }}%) :
                                                </th>
                                                <th class="text-end">{{ number_format($order->tax_amount, 0, ',', ' ') }} FCFA</th>
                                            </tr>
                                            @endif
                                            @if($order->shipping_amount > 0)
                                            <tr>
                                                <th colspan="4" class="text-end">
                                                    <i class="fas fa-shipping-fast"></i> Frais de livraison :
                                                </th>
                                                <th class="text-end">{{ number_format($order->shipping_amount, 0, ',', ' ') }} FCFA</th>
                                            </tr>
                                            @endif
                                            @if($order->discount_amount > 0)
                                            <tr class="text-success">
                                                <th colspan="4" class="text-end">
                                                    <i class="fas fa-percentage"></i> Remise :
                                                </th>
                                                <th class="text-end">-{{ number_format($order->discount_amount, 0, ',', ' ') }} FCFA</th>
                                            </tr>
                                            @endif
                                            <tr class="table-success">
                                                <th colspan="4" class="text-end fs-5">TOTAL GÉNÉRAL :</th>
                                                <th class="text-end">
                                                    <h4 class="mb-0 text-success">{{ number_format($order->grand_total, 0, ',', ' ') }} FCFA</h4>
                                                </th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            @else
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle"></i>
                                    Aucun article dans cette commande.
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Notes -->
                    @if($order->notes)
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="alert alert-secondary">
                                    <h5 class="mb-2">
                                        <i class="fas fa-sticky-note"></i> Notes
                                    </h5>
                                    <p class="mb-0">{{ $order->notes }}</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Actions -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="btn-group" role="group">
                                @can('modifier-commandes')
                                    <!-- Changer le statut -->
                                    @if(!in_array($order->status->value, ['delivered', 'cancelled']))
                                        <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#statusModal">
                                            <i class="fas fa-sync-alt"></i> Changer le statut
                                        </button>
                                    @endif

                                    <!-- Annuler -->
                                    @if($order->status->value !== 'delivered' && $order->status->value !== 'cancelled')
                                        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#cancelModal">
                                            <i class="fas fa-ban"></i> Annuler la commande
                                        </button>
                                    @endif
                                @endcan

                                <!-- Imprimer -->
                                <button type="button" class="btn btn-secondary" onclick="window.print()">
                                    <i class="fas fa-print"></i> Imprimer
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

{{-- ============================================ --}}
{{-- MODALS - EN DEHORS DE @section('content')   --}}
{{-- ============================================ --}}

<!-- Modal : Changer le statut -->
<div class="modal fade" id="statusModal" tabindex="-1" aria-labelledby="statusModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('orders.updateStatus', $order) }}" method="POST">
                @csrf
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title" id="statusModalLabel">
                        <i class="fas fa-sync-alt"></i> Changer le statut
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="status" class="form-label">Nouveau statut <span class="text-danger">*</span></label>
                        <select name="status" id="status" class="form-select" required>
                            @foreach(\App\Enums\OrderStatusEnum::cases() as $statusOption)
                                <option value="{{ $statusOption->value }}" {{ $order->status->value === $statusOption->value ? 'selected' : '' }}>
                                    {{ $statusOption->label() }}
                                </option>
                            @endforeach
                        </select>
                        <small class="form-text text-muted">
                            Sélectionnez le nouveau statut de la commande
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i> Annuler
                    </button>
                    <button type="submit" class="btn btn-info">
                        <i class="fas fa-check"></i> Confirmer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal : Annuler -->
<div class="modal fade" id="cancelModal" tabindex="-1" aria-labelledby="cancelModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('orders.cancel', $order) }}" method="POST">
                @csrf
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="cancelModalLabel">
                        <i class="fas fa-ban"></i> Annuler la commande
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                        <strong>Attention !</strong> Êtes-vous sûr de vouloir annuler cette commande ? Cette action est irréversible.
                    </div>
                    <div class="mb-3">
                        <label for="cancellation_reason" class="form-label">
                            Raison de l'annulation <span class="text-danger">*</span>
                        </label>
                        <textarea name="cancellation_reason" 
                                  id="cancellation_reason" 
                                  rows="4" 
                                  class="form-control" 
                                  required
                                  minlength="10"
                                  placeholder="Expliquez pourquoi cette commande est annulée (minimum 10 caractères)..."></textarea>
                        <small class="form-text text-muted">
                            Cette raison sera enregistrée dans l'historique de la commande
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i> Non, garder la commande
                    </button>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-ban"></i> Oui, annuler la commande
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('styles')
<style>
    /* Force les modals à être au-dessus de tout */
    .modal-backdrop {
        z-index: 1040 !important;
    }
    
    .modal {
        z-index: 1055 !important;
    }
    
    /* Style pour l'impression */
    @media print {
        .btn, .modal, .card-header .btn-group, .modal-backdrop {
            display: none !important;
        }
        .card {
            border: none !important;
            box-shadow: none !important;
        }
    }
</style>
@endpush