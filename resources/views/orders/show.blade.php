@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- En-tête avec actions -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-shopping-cart mr-2"></i>
                        Commande #{{ $order->order_number }}
                    </h3>
                    <div class="card-tools">
                        @can('modifier-commandes')
                            @if($order->status->allowsEditing())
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
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show">
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                            <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
                        </div>
                    @endif

                    <!-- Informations principales -->
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Informations client</h5>
                            <table class="table table-sm">
                                <tr>
                                    <th width="40%">Client :</th>
                                    <td>
                                        <strong>{{ $order->customer->name }}</strong>
                                    </td>
                                </tr>
                                @if($order->customer->phone)
                                <tr>
                                    <th>Téléphone :</th>
                                    <td>{{ $order->customer->phone }}</td>
                                </tr>
                                @endif
                                @if($order->customer->email)
                                <tr>
                                    <th>Email :</th>
                                    <td>{{ $order->customer->email }}</td>
                                </tr>
                                @endif
                            </table>
                        </div>

                        <div class="col-md-6">
                            <h5>Informations commande</h5>
                            <table class="table table-sm">
                                <tr>
                                    <th width="40%">Date :</th>
                                    <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <th>Statut :</th>
                                    <td>
                                        <span class="badge {{ $order->status->badgeClass() }}">
                                            {{ $order->status->label() }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Paiement :</th>
                                    <td>
                                        <span class="badge badge-{{ $order->payment_status_badge_color }}">
                                            <i class="{{ $order->payment_status_icon }}"></i>
                                            {{ $order->payment_status_label }}
                                        </span>
                                    </td>
                                </tr>
                                @if($order->payment_method)
                                <tr>
                                    <th>Mode de paiement :</th>
                                    <td>
                                        @switch($order->payment_method)
                                            @case('cash')
                                                <i class="fas fa-money-bill-wave"></i> Espèces
                                                @break
                                            @case('card')
                                                <i class="fas fa-credit-card"></i> Carte bancaire
                                                @break
                                            @case('transfer')
                                                <i class="fas fa-exchange-alt"></i> Virement
                                                @break
                                            @case('mobile_money')
                                                <i class="fas fa-mobile-alt"></i> Mobile Money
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
                        <div class="row mt-3">
                            <div class="col-12">
                                <h5>Adresse de livraison</h5>
                                <p class="text-muted">
                                    <i class="fas fa-map-marker-alt"></i>
                                    {{ $order->shipping_address }}
                                </p>
                            </div>
                        </div>
                    @endif

                    <!-- Articles -->
                    <div class="row mt-3">
                        <div class="col-12">
                            <h5>Articles commandés</h5>
                            @if($order->items && $order->items->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Produit</th>
                                                <th>Référence</th>
                                                <th class="text-right">Quantité</th>
                                                <th class="text-right">Prix unitaire</th>
                                                <th class="text-right">Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($order->items as $item)
                                                <tr>
                                                    <td>{{ $item->product->name ?? 'Produit supprimé' }}</td>
                                                    <td>{{ $item->product->sku ?? '-' }}</td>
                                                    <td class="text-right">{{ $item->quantity }}</td>
                                                    <td class="text-right">{{ number_format($item->unit_price, 0, ',', ' ') }} FCFA</td>
                                                    <td class="text-right">
                                                        <strong>{{ number_format($item->total_price, 0, ',', ' ') }} FCFA</strong>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th colspan="4" class="text-right">Sous-total :</th>
                                                <th class="text-right">{{ number_format($order->subtotal, 0, ',', ' ') }} FCFA</th>
                                            </tr>
                                            @if($order->tax_amount > 0)
                                            <tr>
                                                <th colspan="4" class="text-right">
                                                    Taxes ({{ $order->tax_rate }}%) :
                                                </th>
                                                <th class="text-right">{{ number_format($order->tax_amount, 0, ',', ' ') }} FCFA</th>
                                            </tr>
                                            @endif
                                            @if($order->shipping_cost > 0)
                                            <tr>
                                                <th colspan="4" class="text-right">Frais de livraison :</th>
                                                <th class="text-right">{{ number_format($order->shipping_cost, 0, ',', ' ') }} FCFA</th>
                                            </tr>
                                            @endif
                                            <tr class="table-success">
                                                <th colspan="4" class="text-right">TOTAL :</th>
                                                <th class="text-right">
                                                    <h4>{{ number_format($order->total_amount, 0, ',', ' ') }} FCFA</h4>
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
                        <div class="row mt-3">
                            <div class="col-12">
                                <h5>Notes</h5>
                                <p class="text-muted">{{ $order->notes }}</p>
                            </div>
                        </div>
                    @endif

                    <!-- Actions -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="btn-group">
                                @can('modifier-commandes')
                                    <!-- Changer le statut -->
                                    @if($order->status !== App\Enums\OrderStatusEnum::DELIVERED && $order->status !== App\Enums\OrderStatusEnum::CANCELLED)
                                        <button type="button" class="btn btn-info" data-toggle="modal" data-target="#statusModal">
                                            <i class="fas fa-sync-alt"></i> Changer le statut
                                        </button>
                                    @endif

                                    <!-- Annuler -->
                                    @if($order->status->allowsCancellation())
                                        <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#cancelModal">
                                            <i class="fas fa-ban"></i> Annuler la commande
                                        </button>
                                    @endif
                                @endcan
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal : Changer le statut -->
<div class="modal fade" id="statusModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('orders.updateStatus', $order) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Changer le statut</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="status">Nouveau statut</label>
                        <select name="status" id="status" class="form-control" required>
                            @foreach(App\Enums\OrderStatusEnum::cases() as $status)
                                <option value="{{ $status->value }}" {{ $order->status === $status ? 'selected' : '' }}>
                                    {{ $status->label() }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Confirmer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal : Annuler -->
<div class="modal fade" id="cancelModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('orders.cancel', $order) }}" method="POST">
                @csrf
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Annuler la commande</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                        Êtes-vous sûr de vouloir annuler cette commande ?
                    </div>
                    <div class="form-group">
                        <label for="cancellation_reason">Raison de l'annulation <span class="text-danger">*</span></label>
                        <textarea name="cancellation_reason" 
                                  id="cancellation_reason" 
                                  rows="3" 
                                  class="form-control" 
                                  required
                                  placeholder="Expliquez pourquoi cette commande est annulée..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-danger">Confirmer l'annulation</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection