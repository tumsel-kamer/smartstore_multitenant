@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Gestion des retours de commande</h1>
    
    <div class="mb-4">
        <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Retour aux commandes
        </a>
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
                    @foreach($returns as $return)
                    <tr>
                        <td>#{{ $return->id }}</td>
                        <td>Commande #{{ $return->order->id }}</td>
                        <td>{{ $return->product->name }}</td>
                        <td>{{ $return->quantity_returned }}</td>
                        <td><span class="badge bg-{{ $return->status_color }}">{{ $return->status }}</span></td>
                        <td>{{ $return->processed_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <a href="{{ route('orders.returns.show', ['order' => $return->order_id, 'return' => $return->id]) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            
            {{ $returns->links() }}
        </div>
    </div>
</div>
@endsection