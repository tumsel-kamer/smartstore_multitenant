@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Gestion des retours de commande 
        @if(isset($order))
            - Commande #{{ $order->id }}
        @endif
    </h1>
    
    {{-- Display any errors --}}
    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <p class="mb-0">{{ $error }}</p>
            @endforeach
        </div>
    @endif
    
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
            @if(isset($returns) && $returns->count() > 0)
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
                        @foreach($returns as $return)
                        <tr>
                            <td>#{{ $return->id }}</td>
                            <td>Commande #{{ $return->order->id ?? 'N/A' }}</td>
                            <td>{{ $return->product->name ?? 'Produit supprimé' }}</td>
                            <td>{{ $return->quantity_returned }}</td>
                            <td>
                                @php
                                    $statusColor = match($return->status ?? 'pending') {
                                        'approved' => 'success',
                                        'rejected' => 'danger',
                                        'pending' => 'warning',
                                        default => 'secondary'
                                    };
                                @endphp
                                <span class="badge bg-{{ $statusColor }}">{{ ucfirst($return->status ?? 'Pending') }}</span>
                            </td>
                            <td>{{ $return->processed_at ? $return->processed_at->format('d/m/Y H:i') : ($return->created_at ? $return->created_at->format('d/m/Y H:i') : 'N/A') }}</td>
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
                        @endforeach
                    </tbody>
                </table>
                
                @if(isset($returns) && method_exists($returns, 'links'))
                    <div class="d-flex justify-content-center mt-4">
                        {{ $returns->links() }}
                    </div>
                @endif
            @else
                <div class="text-center py-5">
                    <div class="text-muted">
                        <i class="bi bi-box-seam" style="font-size: 4rem;"></i>
                        <h4 class="mt-3">Aucun retour trouvé</h4>
                        <p>Il n'y a actuellement aucun retour de commande dans le système.</p>
                        @if(!isset($order))
                            <a href="{{ route('orders.index') }}" class="btn btn-primary mt-3">
                                <i class="bi bi-plus"></i> Voir les commandes
                            </a>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

{{-- Debug information (remove in production) --}}
@if(config('app.debug'))
    <div class="mt-4">
        <details>
            <summary>Debug Information</summary>
            <pre>
Route: {{ Route::currentRouteName() }}
Returns variable isset: {{ isset($returns) ? 'true' : 'false' }}
@if(isset($returns))
Returns type: {{ get_class($returns) }}
Returns count: {{ $returns->count() }}
@endif
Order variable isset: {{ isset($order) ? 'true' : 'false' }}
            </pre>
        </details>
    </div>
@endif
@endsection