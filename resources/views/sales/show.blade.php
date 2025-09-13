{{-- resources/views/sales/returns/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Modifier le retour')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-edit me-2"></i>Modifier le retour #{{ $return->id }}
        </h1>
        <div>
            <a href="{{ route('sales.returns.show', $return) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Retour aux détails
            </a>
            <a href="{{ route('sales.returns.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-list me-2"></i>Liste des retours
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <strong>Erreurs de validation :</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <!-- Formulaire de modification -->
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-primary text-white">
                    <h6 class="m-0 font-weight-bold">
                        <i class="fas fa-edit me-2"></i>Modifier les informations du retour
                    </h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('sales.returns.update', $return) }}">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="quantity_returned" class="form-label fw-bold">
                                        <i class="fas fa-sort-numeric-up me-2"></i>Quantité retournée *
                                    </label>
                                    <input type="number" 
                                           class="form-control @error('quantity_returned') is-invalid @enderror" 
                                           id="quantity_returned" 
                                           name="quantity_returned" 
                                           value="{{ old('quantity_returned', $return->quantity_returned) }}"
                                           min="1" 
                                           max="{{ $return->saleItem?->quantity ?? 1 }}"
                                           required>
                                    <div class="form-text">
                                        Maximum: {{ $return->saleItem?->quantity ?? 'N/A' }} (quantité vendue)
                                    </div>
                                    @error('quantity_returned')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="refund_amount" class="form-label fw-bold">
                                        <i class="fas fa-money-bill-wave me-2"></i>Montant remboursé ({{ currency_symbol() }}) *
                                    </label>
                                    <input type="number" 
                                           class="form-control @error('refund_amount') is-invalid @enderror" 
                                           id="refund_amount" 
                                           name="refund_amount" 
                                           value="{{ old('refund_amount', $return->refund_amount) }}"
                                           min="0" 
                                           step="0.01"
                                           required>
                                    <div class="form-text">
                                        Prix unitaire: {{ format_currency($return->saleItem?->unit_price ?? 0) }}
                                    </div>
                                    @error('refund_amount')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="status" class="form-label fw-bold">
                                        <i class="fas fa-flag me-2"></i>Statut *
                                    </label>
                                    <select class="form-select @error('status') is-invalid @enderror" 
                                            id="status" 
                                            name="status" 
                                            required>
                                        <option value="">Sélectionner un statut</option>
                                        <option value="pending" {{ old('status', $return->status->value) == 'pending' ? 'selected' : '' }}>
                                            En attente
                                        </option>
                                        <option value="completed" {{ old('status', $return->status->value) == 'completed' ? 'selected' : '' }}>
                                            Terminé
                                        </option>
                                        <option value="rejected" {{ old('status', $return->status->value) == 'rejected' ? 'selected' : '' }}>
                                            Rejeté
                                        </option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="processed_by" class="form-label fw-bold">
                                        <i class="fas fa-user me-2"></i>Traité par
                                    </label>
                                    <select class="form-select @error('processed_by') is-invalid @enderror" 
                                            id="processed_by" 
                                            name="processed_by">
                                        <option value="">Non assigné</option>
                                        @foreach($users as $user)
                                            <option value="{{ $user->id }}" 
                                                {{ old('processed_by', $return->processed_by) == $user->id ? 'selected' : '' }}>
                                                {{ $user->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('processed_by')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="reason" class="form-label fw-bold">
                                <i class="fas fa-comment me-2"></i>Raison du retour
                            </label>
                            <textarea class="form-control @error('reason') is-invalid @enderror" 
                                      id="reason" 
                                      name="reason" 
                                      rows="4" 
                                      placeholder="Expliquez la raison du retour...">{{ old('reason', $return->reason) }}</textarea>
                            @error('reason')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label fw-bold">
                                <i class="fas fa-sticky-note me-2"></i>Notes internes
                            </label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                      id="notes" 
                                      name="notes" 
                                      rows="3" 
                                      placeholder="Notes internes pour l'équipe...">{{ old('notes', $return->notes) }}</textarea>
                            <div class="form-text">Ces notes ne sont visibles que par l'équipe interne.</div>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <div class="form-check">
                                <input class="form-check-input" 
                                       type="checkbox" 
                                       id="notify_customer" 
                                       name="notify_customer" 
                                       value="1"
                                       {{ old('notify_customer') ? 'checked' : '' }}>
                                <label class="form-check-label" for="notify_customer">
                                    <i class="fas fa-bell me-1"></i>Notifier le client des modifications
                                </label>
                            </div>
                            
                            <div>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Enregistrer les modifications
                                </button>
                                <button type="button" class="btn btn-secondary ms-2" onclick="calculateRefund()">
                                    <i class="fas fa-calculator me-2"></i>Calculer remboursement
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Informations de référence -->
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-info text-white">
                    <h6 class="m-0 font-weight-bold">
                        <i class="fas fa-info-circle me-2"></i>Informations de référence
                    </h6>
                </div>
                <div class="card-body">
                    <h6 class="text-muted mb-3">Produit concerné</h6>
                    <div class="d-flex align-items-center mb-3 p-2 bg-light rounded">
                        <i class="fas fa-box text-primary me-3"></i>
                        <div>
                            <div class="fw-bold">{{ $return->product?->name ?? 'Produit supprimé' }}</div>
                            @if($return->product?->sku)
                                <small class="text-muted">SKU: {{ $return->product->sku }}</small>
                            @endif
                        </div>
                    </div>

                    <h6 class="text-muted mb-3">Vente originale</h6>
                    <table class="table table-sm table-borderless">
                        <tr>
                            <td class="text-muted">Vente #</td>
                            <td class="fw-bold">{{ $return->sale?->id ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Date</td>
                            <td>{{ ($return->sale?->sale_date ?? $return->sale?->created_at)?->format('d/m/Y') ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Prix unitaire</td>
                            <td class="fw-bold">{{ number_format($return->saleItem?->unit_price ?? 0, 2) }} FCFA</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Quantité vendue</td>
                            <td><span class="badge bg-primary">{{ $return->saleItem?->quantity ?? 'N/A' }}</span></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Total ligne</td>
                            <td class="fw-bold">{{ number_format($return->saleItem?->total_price ?? 0, 2) }} FCFA</td>
                        </tr>
                    </table>

                    <div class="mt-3">
                        <a href="{{ $return->sale ? route('sales.show', $return->sale) : '#' }}" 
                           class="btn btn-outline-primary btn-sm w-100">
                            <i class="fas fa-external-link-alt me-2"></i>Voir la vente complète
                        </a>
                    </div>
                </div>
            </div>

            <!-- Historique des modifications -->
            @if($return->updated_at != $return->created_at)
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-warning text-dark">
                    <h6 class="m-0 font-weight-bold">
                        <i class="fas fa-history me-2"></i>Historique
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-plus-circle text-success me-3"></i>
                        <div>
                            <div class="fw-bold">Création</div>
                            <small class="text-muted">{{ $return->created_at->format('d/m/Y H:i') }}</small>
                        </div>
                    </div>
                    
                    @if($return->updated_at != $return->created_at)
                    <hr>
                    <div class="d-flex align-items-center">
                        <i class="fas fa-edit text-primary me-3"></i>
                        <div>
                            <div class="fw-bold">Dernière modification</div>
                            <small class="text-muted">{{ $return->updated_at->format('d/m/Y H:i') }}</small>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const quantityInput = document.getElementById('quantity_returned');
    const refundAmountInput = document.getElementById('refund_amount');
    const returnData = document.getElementById('return-data');
    const unitPrice = parseFloat(returnData.dataset.unitPrice) || 0;
    
    // Auto-calcul du remboursement
    quantityInput.addEventListener('input', function() {
        const quantity = parseInt(this.value) || 0;
        const suggestedRefund = quantity * unitPrice;
        
        // Suggestion visuelle mais n'override pas la valeur utilisateur
        if (refundAmountInput.value === '' || confirm('Voulez-vous calculer automatiquement le montant du remboursement ?')) {
            refundAmountInput.value = suggestedRefund.toFixed(2);
        }
    });
});

function calculateRefund() {
    const quantity = parseInt(document.getElementById('quantity_returned').value) || 0;
    const returnData = document.getElementById('return-data');
    const unitPrice = parseFloat(returnData.dataset.unitPrice) || 0;
    const refundAmount = quantity * unitPrice;
    
    document.getElementById('refund_amount').value = refundAmount.toFixed(2);
    
    // Animation pour montrer le calcul
    const refundInput = document.getElementById('refund_amount');
    refundInput.classList.add('border-success');
    setTimeout(() => {
        refundInput.classList.remove('border-success');
    }, 2000);
}
</script>
@endsection