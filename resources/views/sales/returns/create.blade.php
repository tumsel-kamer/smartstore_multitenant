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
        <div class="alert alert-danger alert-dismissible fade show">
            <h6><i class="fas fa-exclamation-triangle me-2"></i>Erreurs de validation :</h6>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-md-12">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-search me-2"></i>Sélectionner une vente</h5>
                </div>
                <div class="card-body">
                    @if (!$sale)
                        <form method="GET" action="{{ route('sales.returns.create') }}" class="mb-0">
                            <div class="row align-items-end">
                                <div class="col-md-6">
                                    <label for="sale_id" class="form-label fw-bold">ID de la vente</label>
                                    <input type="number" class="form-control form-control-lg" id="sale_id" name="sale_id" 
                                           placeholder="Entrez l'ID de la vente" value="{{ request('sale_id') }}" required>
                                    <div class="form-text">Saisissez le numéro de la vente pour charger les détails</div>
                                </div>
                                <div class="col-md-6">
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="fas fa-search me-2"></i>Rechercher la vente
                                    </button>
                                </div>
                            </div>
                        </form>
                    @else
                        <div class="alert alert-info border-left-info">
                            <div class="row">
                                <div class="col-md-8">
                                    <h6 class="mb-1"><strong>Vente #{{ $sale->id }}</strong></h6>
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <small class="text-muted">Date :</small> {{ $sale->created_at->format('d/m/Y H:i') }}
                                        </div>
                                        <div class="col-sm-6">
                                            <small class="text-muted">Total :</small> <strong>{{ number_format($sale->total_amount, 2) }} FCFA</strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 text-end">
                                    <a href="{{ route('sales.returns.create') }}" class="btn btn-outline-secondary">
                                        <i class="fas fa-sync me-2"></i>Changer de vente
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if ($sale)
        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card shadow">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="fas fa-box-open me-2"></i>Articles de la vente</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('sales.returns.store') }}" id="returnForm">
                            @csrf
                            <input type="hidden" name="sale_id" value="{{ $sale->id }}">
                            
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th width="25%">Produit</th>
                                            <th width="12%">Prix unitaire</th>
                                            <th width="12%">Qté vendue</th>
                                            <th width="12%">Déjà retourné</th>
                                            <th width="15%">Qté à retourner</th>
                                            <th width="24%">Raison du retour</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($sale->items as $index => $item)
                                            @php
                                                $alreadyReturned = $returns->where('sale_item_id', $item->id)->sum('quantity_returned');
                                                $availableForReturn = $item->quantity - $alreadyReturned;
                                            @endphp
                                            <tr class="{{ $availableForReturn <= 0 ? 'table-secondary' : '' }}">
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="me-2">
                                                            <i class="fas fa-box text-primary"></i>
                                                        </div>
                                                        <div>
                                                            <div class="fw-bold">{{ $item->product?->name ?? 'Produit supprimé' }}</div>
                                                            @if($item->product?->sku)
                                                                <small class="text-muted">SKU: {{ $item->product->sku }}</small>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="badge bg-info">{{ number_format($item->unit_price, 2) }} FCFA</span>
                                                </td>
                                                <td>
                                                    <span class="badge bg-primary">{{ $item->quantity }}</span>
                                                </td>
                                                <td>
                                                    <span class="badge bg-warning">{{ $alreadyReturned }}</span>
                                                </td>
                                                <td>
                                                    @if($availableForReturn > 0)
                                                        <input type="hidden" name="returns[{{ $index }}][sale_item_id]" value="{{ $item->id }}">
                                                        <input type="number" 
                                                               class="form-control form-control-sm quantity-input" 
                                                               name="returns[{{ $index }}][quantity_returned]" 
                                                               min="0" 
                                                               max="{{ $availableForReturn }}"
                                                               placeholder="0"
                                                               data-max="{{ $availableForReturn }}"
                                                               data-price="{{ $item->unit_price }}">
                                                        <small class="text-muted">Max: {{ $availableForReturn }}</small>
                                                    @else
                                                        <span class="text-muted fst-italic">
                                                            <i class="fas fa-ban text-danger me-1"></i>Aucun retour possible
                                                        </span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($availableForReturn > 0)
                                                        <select class="form-select form-select-sm" name="returns[{{ $index }}][reason]">
                                                            <option value="">Sélectionnez une raison</option>
                                                            <option value="Produit défectueux">Produit défectueux</option>
                                                            <option value="Erreur de commande">Erreur de commande</option>
                                                            <option value="Client insatisfait">Client insatisfait</option>
                                                            <option value="Produit endommagé">Produit endommagé</option>
                                                            <option value="Autre">Autre</option>
                                                        </select>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            
                            <!-- Résumé des retours -->
                            <div class="row mt-4" id="returnSummary" style="display: none;">
                                <div class="col-md-12">
                                    <div class="alert alert-warning">
                                        <h6><i class="fas fa-calculator me-2"></i>Résumé des retours</h6>
                                        <div id="summaryContent"></div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <button type="submit" class="btn btn-success btn-lg" id="submitBtn" disabled>
                                                <i class="fas fa-save me-2"></i>Traiter les retours
                                            </button>
                                            <button type="button" class="btn btn-outline-danger" id="clearBtn">
                                                <i class="fas fa-eraser me-2"></i>Effacer
                                            </button>
                                        </div>
                                        <a href="{{ route('sales.returns.create') }}" class="btn btn-secondary">
                                            <i class="fas fa-sync me-2"></i>Changer de vente
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const quantityInputs = document.querySelectorAll('.quantity-input');
    const submitBtn = document.getElementById('submitBtn');
    const clearBtn = document.getElementById('clearBtn');
    const returnSummary = document.getElementById('returnSummary');
    const summaryContent = document.getElementById('summaryContent');

    function updateSummary() {
        let totalItems = 0;
        let totalAmount = 0;
        let hasValidReturns = false;

        quantityInputs.forEach(input => {
            const quantity = parseInt(input.value) || 0;
            const price = parseFloat(input.dataset.price) || 0;
            
            if (quantity > 0) {
                totalItems += quantity;
                totalAmount += (quantity * price);
                hasValidReturns = true;
            }
        });

        if (hasValidReturns) {
            returnSummary.style.display = 'block';
            summaryContent.innerHTML = `
                <div class="row">
                    <div class="col-sm-6">
                        <strong>Articles à retourner :</strong> ${totalItems}
                    </div>
                    <div class="col-sm-6">
                        <strong>Montant total du remboursement :</strong> ${totalAmount.toLocaleString('fr-FR', {minimumFractionDigits: 2})} FCFA
                    </div>
                </div>
            `;
            submitBtn.disabled = false;
        } else {
            returnSummary.style.display = 'none';
            submitBtn.disabled = true;
        }
    }

    // Écouter les changements sur les inputs de quantité
    quantityInputs.forEach(input => {
        input.addEventListener('input', function() {
            const max = parseInt(this.dataset.max);
            const value = parseInt(this.value);
            
            if (value > max) {
                this.value = max;
                alert(`La quantité maximale pour ce produit est ${max}`);
            }
            
            updateSummary();
        });
    });

    // Bouton effacer
    clearBtn.addEventListener('click', function() {
        if (confirm('Êtes-vous sûr de vouloir effacer toutes les quantités saisies ?')) {
            quantityInputs.forEach(input => {
                input.value = '';
            });
            updateSummary();
        }
    });

    // Validation du formulaire
    document.getElementById('returnForm').addEventListener('submit', function(e) {
        let hasReturns = false;
        let hasValidReasons = true;

        quantityInputs.forEach((input, index) => {
            const quantity = parseInt(input.value) || 0;
            if (quantity > 0) {
                hasReturns = true;
                const reasonSelect = document.querySelector(`select[name="returns[${index}][reason]"]`);
                if (reasonSelect && !reasonSelect.value) {
                    hasValidReasons = false;
                }
            }
        });

        if (!hasReturns) {
            e.preventDefault();
            alert('Veuillez saisir au moins une quantité à retourner.');
            return;
        }

        if (!hasValidReasons) {
            e.preventDefault();
            alert('Veuillez sélectionner une raison pour tous les retours.');
            return;
        }

        if (!confirm('Confirmer le traitement de ces retours ? Cette action ne peut pas être annulée.')) {
            e.preventDefault();
        }
    });
});
</script>
@endpush

@push('styles')
<style>
.border-left-info {
    border-left: 4px solid #36b9cc !important;
}
.quantity-input:focus {
    box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
    border-color: #28a745;
}
.table-hover tbody tr:hover {
    background-color: rgba(0, 123, 255, 0.05);
}
</style>
@endpush
@endsection