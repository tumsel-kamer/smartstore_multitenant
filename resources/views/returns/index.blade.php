// Créez le fichier: resources/views/returns/index.blade.php
// (Vue globale pour TOUS les retours, sans paramètre order)

@extends('layouts.app')

@section('title', 'Tous les retours')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Tous les retours de commandes</h3>
                    <a href="{{ route('order-returns.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Nouveau retour
                    </a>
                </div>
                
                <div class="card-body">
                    @if($returns->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>ID Retour</th>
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
                                        <td>
                                            <a href="{{ route('orders.show', $return->order) }}">
                                                Commande #{{ $return->order_id }}
                                            </a>
                                        </td>
                                        <td>{{ $return->product->name ?? 'N/A' }}</td>
                                        <td>{{ $return->quantity_returned }}</td>
                                        <td>
                                            <span class="badge badge-{{ $return->status === 'pending' ? 'warning' : ($return->status === 'approved' ? 'success' : 'danger') }}">
                                                {{ ucfirst($return->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $return->created_at->format('d/m/Y H:i') }}</td>
                                        <td>
                                            <a href="{{ route('orders.returns.show', [$return->order, $return]) }}" 
                                               class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        {{ $returns->links() }}
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Aucun retour trouvé</h5>
                            <p class="text-muted">Il n'y a actuellement aucun retour de commande.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection