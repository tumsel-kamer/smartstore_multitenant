{{-- resources/views/sales/returns/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Nouveau retour de vente')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-undo me-2"></i>Nouveau retour de vente
        </h1>
        <a href="{{ route('sales.returns.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Retour à la liste
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Sélectionner une vente</h5>
                </div>
                <div class="card-body">
                    @if (!$sale)
                        <form method="GET" action="{{ route('sales.returns.create') }}">
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="sale_id" class="form-label">ID de la vente</label>
                                    <input type="number" class="form-control" id="sale_id" name="sale_id" 
                                           placeholder="Entrez l'ID de la vente" required>
                                </div>
                                <div class="col-md-6 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-search me-2"></i>Rechercher
                                    </button>
                                </div>
                            </div>
                        </form>
                    @else
                        <div class="alert alert-info">
                            <strong>Vente #{{ $sale->id }}</strong> - Date: {{ $sale->created_at->format('d/m/Y H:i') }}
                            - Total: {{ number_format($sale->total_amount, 2) }} FCFA
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if ($sale)
        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Articles de la vente</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('sales.returns.store') }}">
                            @csrf
                            <input type="hidden" name="sale_id" value="{{ $sale->id }}">
                            
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Produit</th>
                                            <th>Prix unitaire</th>
                                            <th>Quantité vendue</th>
                                            <th>Déjà retourné</th>
                                            <th>Quantité à retourner</th>
                                            <th>Raison du retour</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($sale->items as $index => $item)
                                            @php
                                                $alreadyReturned = $returns->where('sale_item_id', $item->id)->sum('quantity_returned');
                                                $availableForReturn = $item->quantity - $alreadyReturned;
                                            @endphp
                                            <tr>
                                                <td>{{ $item->product->name }}</td>
                                                <td>{{ number_format($item->unit_price, 2) }} FCFA</td>
                                                <td>{{ $item->quantity }}</td>
                                                <td>{{ $alreadyReturned }}</td>
                                                <td>
                                                    @if($availableForReturn > 0)
                                                        <input type="hidden" name="returns[{{ $index }}][sale_item_id]" value="{{ $item->id }}">
                                                        <input type="number" 
                                                               class="form-control" 
                                                               name="returns[{{ $index }}][quantity_returned]" 
                                                               min="0" 
                                                               max="{{ $availableForReturn }}"
                                                               placeholder="0">
                                                    @else
                                                        <span class="text-muted">Aucun retour possible</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($availableForReturn > 0)
                                                        <input type="text" 
                                                               class="form-control" 
                                                               name="returns[{{ $index }}][reason]" 
                                                               placeholder="Raison du retour">
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-2"></i>Traiter les retours
                                    </button>
                                    <a href="{{ route('sales.returns.create') }}" class="btn btn-secondary">
                                        Changer de vente
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection