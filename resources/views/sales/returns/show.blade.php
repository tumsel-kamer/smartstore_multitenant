{{-- resources/views/sales/returns/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Détails du retour')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-undo me-2"></i>Détails du retour #{{ $return->id }}
        </h1>
        <a href="{{ route('sales.returns.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Retour à la liste
        </a>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Informations du retour</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">Date du retour:</th>
                                    <td>{{ $return->created_at->format('d/m/Y H:i:s') }}</td>
                                </tr>
                                <tr>
                                    <th>Vente associée:</th>
                                    <td>
                                        <a href="{{ route('sales.show', $return->sale) }}" class="text-decoration-none">
                                            #{{ $return->sale->id }}
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Produit:</th>
                                    <td>{{ $return->product->name }}</td>
                                </tr>
                                <tr>
                                    <th>Quantité retournée:</th>
                                    <td><span class="badge bg-info">{{ $return->quantity_returned }}</span></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">Montant remboursé:</th>
                                    <td><strong class="text-success">{{ number_format($return->refund_amount, 2) }} FCFA</strong></td>
                                </tr>
                                <tr>
                                    <th>Statut:</th>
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
                                </tr>
                                <tr>
                                    <th>Traité par:</th>
                                    <td>{{ $return->processedBy->name ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Raison:</th>
                                    <td>{{ $return->reason }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Détails de la vente originale</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless table-sm">
                        <tr>
                            <th>Date de vente:</th>
                            <td>{{ ($return->sale->sale_date ?? $return->sale->created_at)->format('d/m/Y') }}</td>
                        </tr>
                        <tr>
                            <th>Total vente:</th>
                            <td>{{ number_format($return->sale->total_amount, 2) }} FCFA</td>
                        </tr>
                        <tr>
                            <th>Prix unitaire:</th>
                            <td>{{ number_format($return->saleItem->unit_price, 2) }} FCFA</td>
                        </tr>
                        <tr>
                            <th>Quantité vendue:</th>
                            <td>{{ $return->saleItem->quantity }}</td>
                        </tr>
                    </table>
                    
                    <div class="mt-3">
                        <a href="{{ route('sales.show', $return->sale) }}" class="btn btn-outline-primary btn-sm w-100">
                            <i class="fas fa-eye me-2"></i>Voir la vente complète
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($return->sale->returns->count() > 1)
        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Autres retours de cette vente</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-sm">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Date</th>
                                        <th>Produit</th>
                                        <th>Quantité</th>
                                        <th>Montant</th>
                                        <th>Raison</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($return->sale->returns->where('id', '!=', $return->id) as $otherReturn)
                                        <tr>
                                            <td>{{ $otherReturn->created_at->format('d/m/Y') }}</td>
                                            <td>{{ $otherReturn->product->name }}</td>
                                            <td>{{ $otherReturn->quantity_returned }}</td>
                                            <td>{{ number_format($otherReturn->refund_amount, 2) }} FCFA</td>
                                            <td>{{ $otherReturn->reason }}</td>
                                            <td>
                                                <a href="{{ route('sales.returns.show', $otherReturn) }}" class="btn btn-outline-info btn-sm">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection