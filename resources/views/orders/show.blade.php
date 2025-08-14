@extends('layouts.app')

@section('title', 'Détails de la Commande')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            Détails de la Commande #{{ $order->id }}
        </h1>
        <div>
            <a href="{{ route('orders.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left me-2"></i>Retour à la liste
            </a>
            <button class="btn btn-info btn-sm" onclick="window.print()">
                <i class="fas fa-print me-2"></i>Imprimer
            </button>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Order Details Card -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Informations sur la Commande</h6>
                    @php
                        $status = $order->status ?? \App\Enums\OrderStatus::PENDING;
                        $statusClass = match($status) {
                            \App\Enums\OrderStatus::PENDING => 'badge-secondary',
                            \App\Enums\OrderStatus::PROCESSING => 'badge-info',
                            \App\Enums\OrderStatus::SHIPPED => 'badge-primary',
                            \App\Enums\OrderStatus::DELIVERED => 'badge-success',
                            \App\Enums\OrderStatus::CANCELLED => 'badge-danger',
                        };
                    @endphp
                    <span class="badge {{ $statusClass }} p-2">{{ $status->value }}</span>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Client:</strong> {{ $order->customer->name ?? 'N/A' }}</p>
                            <p><strong>Email:</strong> {{ $order->customer->email ?? 'N/A' }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Date Commande:</strong> {{ optional($order->created_at)->format('d/m/Y H:i') }}</p>
                            <p><strong>Total:</strong> <span class="h5 text-success">{{ number_format($order->total_amount, 2) }} FCFA</span></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Items in Order Card -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Articles Commandés</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>Produit</th>
                                    <th>Prix Unitaire</th>
                                    <th>Quantité</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($order->items as $item)
                                <tr>
                                    <td>{{ $item->product->name ?? 'Produit supprimé' }}</td>
                                    <td>{{ number_format($item->price, 2) }} FCFA</td>
                                    <td class="text-center">{{ $item->quantity }}</td>
                                    <td><strong>{{ number_format($item->price * $item->quantity, 2) }} FCFA</strong></td>
                                </tr>
                                @empty
                                <tr><td colspan="4" class="text-center">Aucun article dans cette commande.</td></tr>
                                @endforelse
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <th colspan="3" class="text-end">Total Général:</th>
                                    <th class="text-success fs-5">{{ number_format($order->total_amount, 2) }} FCFA</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar with Actions -->
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Gérer la Commande</h6>
                </div>
                <div class="card-body">
                    <p>Changer le statut de la commande :</p>
                    <div class="d-grid gap-2">
                        @if($order->status === \App\Enums\OrderStatus::PENDING)
                            <form action="{{ route('orders.updateStatus', $order) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="processing">
                                <button type="submit" class="btn btn-info w-100">
                                    <i class="fas fa-cogs me-2"></i>Marquer comme "En traitement"
                                </button>
                            </form>
                        @endif

                        @if($order->status === \App\Enums\OrderStatus::PROCESSING)
                            <form action="{{ route('orders.updateStatus', $order) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="shipped">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-truck me-2"></i>Marquer comme "Expédiée"
                                </button>
                            </form>
                        @endif

                        @if($order->status === \App\Enums\OrderStatus::SHIPPED)
                            <form action="{{ route('orders.updateStatus', $order) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="delivered">
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="fas fa-check-circle me-2"></i>Marquer comme "Livrée"
                                </button>
                            </form>
                        @endif

                        @if(!in_array($order->status, [\App\Enums\OrderStatus::DELIVERED, \App\Enums\OrderStatus::CANCELLED]))
                            <hr>
                            <form action="{{ route('orders.updateStatus', $order) }}" method="POST" onsubmit="return confirm('Voulez-vous vraiment annuler cette commande ?');">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="cancelled">
                                <button type="submit" class="btn btn-danger w-100">
                                    <i class="fas fa-times me-2"></i>Annuler la commande
                                </button>
                            </form>
                        @endif

                        @if($order->status === \App\Enums\OrderStatus::DELIVERED)
                            <div class="alert alert-success text-center">
                                <i class="fas fa-check-circle fa-2x mb-2"></i><br>
                                Cette commande est complétée.
                            </div>
                        @endif

                         @if($order->status === \App\Enums\OrderStatus::CANCELLED)
                            <div class="alert alert-danger text-center">
                                <i class="fas fa-times-circle fa-2x mb-2"></i><br>
                                Cette commande a été annulée.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection