@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Gestion des retours de commande 
        @if(isset($order))
            - Commande #{{ $order->id }}
        @endif
    </h1>
    
    <div class="mb-4">
        <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Retour aux commandes
        </a>
        @if(isset($order))
            <a href="{{ route('orders.show', $order) }}" class="btn btn-outline-info">
                <i class="bi bi-eye"></i> Voir la commande
            </a>
        @endif
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>N° Retour</th>
                        <th>Commande</th>
                        <th>Produit</th>
                        <th>Quantité</th>
                        <th>Statut</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($returns as $return)
                    <tr>
                        <td>#{{ $return->id }}</td>
                        <td>Commande #{{ $return->order->id }}</td>
                        <td>{{ $return->product->name }}</td>
                        <td>{{ $return->quantity_returned }}</td>
                        <td><span class="badge bg-{{ $return->status_color }}">{{ $return->status }}</span></td>
                        <td>{{ $return->processed_at->format('d/m/Y H:i') }}</td>
                        <td>
                            @if(isset($order))
                                {{-- Specific order context --}}
                                <a href="{{ route('orders.returns.show', ['order' => $order->id, 'return' => $return->id]) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i>
                                </a>
                            @else
                                {{-- Global returns context --}}
                                <a href="{{ route('orders.returns.show', ['order' => $return->order_id, 'return' => $return->id]) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('orders.show', $return->order_id) }}" class="btn btn-sm btn-outline-info">
                                    <i class="bi bi-box"></i>
                                </a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4">
                            <div class="text-muted">
                                <i class="bi bi-box-seam fa-3x mb-3"></i>
                                <p class="h5">Aucun retour trouvé</p>
                                <p>Il n'y a actuellement aucun retour de commande.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            
            @if(isset($returns) && method_exists($returns, 'links'))
                <div class="d-flex justify-content-center mt-4">
                    {{ $returns->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection