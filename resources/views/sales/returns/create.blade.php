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
            <i class="fas fa-arrow-left me-2"></i>Retour
        </a>
    </div>

    @if(!$sale)
        {{-- Sélection de la vente --}}
        <div class="card mb-4">
            <div class="card-body">
                <h5>Rechercher une vente</h5>
                <form method="GET" action="{{ route('sales.returns.create') }}" class="row g-3">
                    <div class="col-md-6">
                        <label for="sale_id" class="form-label">ID de la vente</label>
                        <input type="number" name="sale_id" id="sale_id" class="form-control" placeholder="Entrez l'ID de la vente" required>
                    </div>
                    <div class="col-md-6 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search me-2"></i>Rechercher
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @else
        {{-- Informations de la vente --}}
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Vente #{{ $sale->id }} - {{ $sale->created_at->format('d/m/Y H:i') }}</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Client:</strong> {{ $sale->customer->name ?? 'Client anonyme' }}</p>
                        <p><strong>Vendeur:</strong> {{ $sale->user->name ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Total de la vente:</strong> {{ number_format($sale->total_amount, 2) }} FCFA</p>
                        <p><strong>Nombre d'articles:</strong> {{ $sale->items->count() }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Formulaire de retour --}}
        <form action="{{ route('sales.returns.store') }}" method="POST">
            @csrf
            <input type="hidden" name="sale_id" value="{{ $sale->id }}">

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Sélectionner les articles à retourner</h5>
                </div>
                <div class="card-body">
                    @foreach($sale->items as $item)
                        @php
                            $alreadyReturned = $sale->returns->where('sale_item_id', $item->id)->sum('quantity_returned');
                            $canReturn = $item->quantity - $alreadyReturned;
                        @endphp
                        
                        @if($canReturn > 0)
                            <div class="card mb-3">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col-md-4">
                                            <h6 class="mb-1">{{ $item->product->name }}</h6>
                                            <small class="text-muted">
                                                Prix unitaire: {{ number_format($item->unit_price, 2) }} FCFA<br>
                                                Quantité vendue: {{ $item->quantity }}<br>
                                                Déjà retourné: {{ $alreadyReturned }}<br>
                                                <strong>Peut retourner: {{ $canReturn }}</strong>
                                            </small>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">Retourner</label>
                                            <input type="number" 
                                                   name="returns[{{ $item->id }}][quantity_returned]" 
                                                   class="form-control quantity-return" 
                                                   min="0" 
                                                   max="{{ $canReturn }}" 
                                                   data-unit-price="{{ $item->unit_price }}"
                                                   data-item-id="{{ $item->id }}">
                                            <input type="hidden" name="returns[{{ $item->id }}][sale_item_id]" value="{{ $item->id }}">
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Montant remboursé</label>
                                            <div class="form-control-plaintext fw-bold refund-amount" id="refund_{{ $item->id }}">0.00 FCFA</div>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Raison du retour</label>
                                            <select name="returns[{{ $item->id }}][reason]" class="form-select reason-select" disabled>
                                                <option value="">Sélectionner une raison</option>
                                                <option value="Produit défectueux">Produit défectueux</option>
                                                <option value="Erreur de commande">Erreur de commande</option>
                                                <option value="Client insatisfait">Client insatisfait</option>
                                                <option value="Autre">Autre</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="alert alert-info">
                                <strong>{{ $item->product->name }}</strong> - Toutes les unités ont déjà été retournées
                            </div>
                        @endif
                    @endforeach

                    <div class="text-end mt-4">
                        <div class="mb-3">
                            <strong>Total à rembourser: <span id="total_refund">0.00 FCFA</span></strong>
                        </div>
                        <button type="submit" class="btn btn-primary" id="submit_return" disabled>
                            <i class="fas fa-save me-2"></i>Traiter les retours
                        </button>
                    </div>
                </div>
            </div>
        </form>

        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const quantityInputs = document.querySelectorAll('.quantity-return');
            const reasonSelects = document.querySelectorAll('.reason-select');
            const submitBtn = document.getElementById('submit_return');
            
            quantityInputs.forEach(input => {
                input.addEventListener('input', function() {
                    const itemId = this.dataset.itemId;
                    const quantity = parseInt(this.value) || 0;
                    const unitPrice = parseFloat(this.dataset.unitPrice);
                    const refundAmount = quantity * unitPrice;
                    
                    // Mettre à jour le montant remboursé
                    document.getElementById('refund_' + itemId).textContent = refundAmount.toFixed(2) + ' FCFA';
                    
                    // Activer/désactiver la sélection de raison
                    const reasonSelect = document.querySelector(`select[name="returns[${itemId}][reason]"]`);
                    reasonSelect.disabled = quantity === 0;
                    if (quantity === 0) {
                        reasonSelect.value = '';
                    }
                    
                    updateTotalRefund();
                });
            });
            
            function updateTotalRefund() {
                let total = 0;
                let hasReturns = false;
                
                quantityInputs.forEach(input => {
                    const quantity = parseInt(input.value) || 0;
                    if (quantity > 0) {
                        hasReturns = true;
                        const unitPrice = parseFloat(input.dataset.unitPrice);
                        total += quantity * unitPrice;
                    }
                });
                
                document.getElementById('total_refund').textContent = total.toFixed(2) + ' FCFA';
                submitBtn.disabled = !hasReturns;
            }
        });
        </script>
    @endif
</div>
@endsection