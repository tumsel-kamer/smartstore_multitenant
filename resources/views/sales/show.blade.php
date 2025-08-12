@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Détails de la Vente #{{ $sale->id }}</h1>
        <div>
            <a href="{{ route('sales.index') }}" class="btn btn-secondary">Retour aux Ventes</a>
            <a href="{{ route('sales.edit', $sale->id) }}" class="btn btn-primary">Modifier les Notes</a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4>Articles Vendus</h4>
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Produit</th>
                                <th class="text-center">Quantité</th>
                                <th class="text-end">Prix de Vente</th>
                                <th class="text-end">Total Ligne</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sale->items as $item)
                            <tr>
                                <td>{{ $item->product->name ?? 'Produit non trouvé' }}</td>
                                <td class="text-center">{{ $item->quantity }}</td>
                                <td class="text-end">{{ number_format($item->price_at_sale, 2) }} €</td>
                                <td class="text-end">{{ number_format($item->total, 2) }} €</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-end border-0"><strong>Total Général :</strong></td>
                                <td class="text-end border-0"><strong>{{ number_format($sale->total_amount, 2) }} €</strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card mb-3">
                <div class="card-header">
                    <h4>Informations sur la Vente</h4>
                </div>
                <div class="card-body">
                    <p><strong>Date :</strong> {{ $sale->created_at->format('d M Y, H:i') }}</p>
                    <p><strong>Client :</strong> {{ $sale->customer->name ?? 'N/A' }}</p>
                    <p><strong>Vendu par :</strong> {{ $sale->user->name ?? 'N/A' }}</p>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h4>Notes</h4>
                </div>
                <div class="card-body">
                    <p class="text-muted">{{ $sale->notes ?? 'Aucune note pour cette vente.' }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection