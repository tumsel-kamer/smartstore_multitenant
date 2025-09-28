@props(['orders'])

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-list-alt me-2"></i>Commandes Récentes
        </h6>
        @if(Route::has('orders.index'))
            <a href="{{ route('orders.index') }}" class="btn btn-sm btn-primary">Voir toutes</a>
        @endif
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-3">N° Commande</th>
                        <th>Client</th>
                        <th>Montant</th>
                        <th>Statut</th>
                        <th class="pe-3">Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        @if(is_object($order))
                            <tr>
                                <td class="ps-3">#{{ $order->order_number ?? $order->id }}</td>
                                <td>{{ $order->customer?->name ?? 'Client inconnu' }}</td>
                                <td>{{ format_currency($order->total_amount) }}</td>
                                <td>
                                    @if(isset($order->status) && method_exists($order->status, 'badgeClass') && method_exists($order->status, 'label'))
                                        <span class="badge {{ $order->status->badgeClass() }}">{{ $order->status->label() }}</span>
                                    @endif
                                </td>
                                <td class="pe-3">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        @endif
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Aucune commande récente</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>