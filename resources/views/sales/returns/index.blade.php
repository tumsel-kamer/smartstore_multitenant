{{-- resources/views/sales/returns/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Retours de vente')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-undo me-2"></i>Retours de vente
        </h1>
        <a href="{{ route('sales.returns.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Nouveau retour
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            @if($returns->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Date</th>
                                <th>Vente #</th>
                                <th>Produit</th>
                                <th>Quantité retournée</th>
                                <th>Montant remboursé</th>
                                <th>Raison</th>
                                <th>Statut</th>
                                <th>Traité par</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($returns as $return)
                                <tr>
                                    <td>{{ $return->created_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <a href="{{ route('sales.show', $return->sale) }}" class="text-decoration-none">
                                            #{{ $return->order_id }}
                                        </a>
                                    </td>
                                    <td>{{ $return->product->name }}</td>
                                    <td>{{ $return->quantity_returned }}</td>
                                    <td><strong>{{ number_format($return->refund_amount, 2) }} FCFA</strong></td>
                                    <td>{{ $return->reason }}</td>
                                    <td>
                                        @switch($return->status)
                                            @case('completed')
                                                <span class="badge bg-success">Terminé</span>
                                                @break
                                            @case('pending')
                                                <span class="badge bg-warning">En attente</span>
                                                @break
                                            @case('rejected')
                                                <span class="badge bg-danger">Rejeté</span>
                                                @break
                                            @default
                                                <span class="badge bg-secondary">{{ $return->status }}</span>
                                        @endswitch
                                    </td>
                                    <td>{{ $return->processedBy->name ?? 'N/A' }}</td>
                                    <td>
                                        <a href="{{ route('sales.returns.show', $return) }}" class="btn btn-outline-info btn-sm">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <div class="d-flex justify-content-center mt-4">
                    <!-- {{ $returns->links() }} -->
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-undo fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Aucun retour trouvé</h5>
                    <p class="text-muted">Les retours de vente apparaîtront ici.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection