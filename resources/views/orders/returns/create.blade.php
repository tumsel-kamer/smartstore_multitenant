@extends('layouts.app')

@section('title', 'Créer un nouveau retour de commande')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">
                    <i class="fas fa-plus me-2"></i>Créer un nouveau retour de commande
                    @if(isset($order))
                        <small class="text-muted">pour Commande #{{ $order->id }}</small>
                    @endif
                </h1>
                <div>
                    @if(isset($order))
                        <a href="{{ route('orders.returns.index', $order) }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Retour aux retours
                        </a>
                        <a href="{{ route('orders.show', $order) }}" class="btn btn-outline-primary">
                            <i class="fas fa-eye me-1"></i>Voir la commande
                        </a>
                    @else
                        <a href="{{ route('returns.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Retour à la liste des retours
                        </a>
                    @endif
                </div>
            </div>

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Erreurs détectées :</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="row">
                <div class="col-12">
                    <!-- Order Selection Section -->
                    @if(!isset($order))
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="fas fa-search me-2"></i>Sélectionner une commande
                                </h5>
                            </div>
                            <div class="card-body">
                                <form id="order-search-form" method="GET" action="{{ route('returns.create') }}" class="row g-3">
                                    <div class="col-md-8">
                                        <label for="order_id" class="form-label">Numéro de commande</label>
                                        <input type="number" class="form-control" id="order_id" name="order_id" 
                                               placeholder="Entrez le numéro de commande" 
                                               value="{{ old('order_id', request('order_id')) }}">
                                        <div class="invalid-feedback"></div>
                                    </div>
                                    <div class="col-md-4 d-flex align-items-end">
                                        <button type="submit" class="btn btn-primary w-100">
                                            <i class="fas fa-search me-1"></i>Rechercher
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif

                    <!-- Order Details and Return Form -->
                    @if(isset($order))
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="fas fa-info-circle me-2"></i>Détails de la commande #{{ $order->id }}
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <table class="table table-borderless table-sm">
                                            <tr>
                                                <td><strong>Date de commande :</strong></td>
                                                <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Client :</strong></td>
                                                <td>
                                                    @if($order->customer)
                                                        <a href="{{ route('customers.show', $order->customer) }}">
                                                            {{ $order->customer->name }}
                                                        </a>
                                                    @else
                                                        <span class="text-muted">Client supprimé</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                    <div class="col-md-6">
                                        <table class="table table-borderless table-sm">
                                            <tr>
                                                <td><strong>Statut :</strong></td>
                                                <td>
                                                    @switch($order->status ?? 'pending')
                                                        @case('completed')
                                                            <span class="badge bg-success">Complétée</span>
                                                            @break
                                                        @case('pending')
                                                            <span class="badge bg-warning">En attente</span>
                                                            @break
                                                        @case('cancelled')
                                                            <span class="badge bg-danger">Annulée</span>
                                                            @break
                                                        @default
                                                            <span class="badge bg-secondary">{{ ucfirst($order->status ?? 'Unknown') }}</span>
                                                    @endswitch
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>Montant total :</strong></td>
                                                <td>{{ number_format($order->total_amount ?? 0, 2, ',', ' ') }} €</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Return Form -->
                        <form action="{{ route('orders.returns.store', $order) }}" method="POST" id="return-form">
                            @csrf
                            <input type="hidden" name="order_id" value="{{ $order->id }}">
                            
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">
                                        <i class="fas fa-undo me-2"></i>Articles à retourner
                                    </h5>
                                </div>
                                <div class="card-body">
                                    @if(isset($order->items) && $order->items->count() > 0)
                                        <div class="table-responsive">
                                            <table class="table table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>Produit</th>
                                                        <th>Quantité commandée</th>
                                                        <th>Déjà retourné</th>
                                                        <th>Disponible pour retour</th>
                                                        <th>Quantité à retourner</th>
                                                        <th>Raison du retour</th>
                                                        <th>Notes</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($order->items as $index => $item)
                                                        @php
                                                            $alreadyReturned = $returns->where('product_id', $item->product_id)
                                                                                     ->where('status', '!=', 'rejected')
                                                                                     ->sum('quantity_returned');
                                                            $availableForReturn = max(0, $item->quantity - $alreadyReturned);
                                                        @endphp
                                                        <tr>
                                                            <td>
                                                                @if($item->product)
                                                                    <strong>{{ $item->product->name }}</strong>
                                                                    @if($item->product->sku)
                                                                        <br><small class="text-muted">SKU: {{ $item->product->sku }}</small>
                                                                    @endif
                                                                @else
                                                                    <span class="text-muted">Produit supprimé</span>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                <span class="badge bg-primary">{{ $item->quantity }}</span>
                                                            </td>
                                                            <td>
                                                                <span class="badge bg-secondary">{{ $alreadyReturned }}</span>
                                                            </td>
                                                            <td>
                                                                <span class="badge bg-{{ $availableForReturn > 0 ? 'success' : 'danger' }}">
                                                                    {{ $availableForReturn }}
                                                                </span>
                                                            </td>
                                                            <td>
                                                                @if($availableForReturn > 0 && $item->product)
                                                                    <input type="hidden" name="returns[{{ $index }}][order_item_id]" value="{{ $item->id }}">
                                                                    <input type="hidden" name="returns[{{ $index }}][product_id]" value="{{ $item->product_id }}">
                                                                    <input type="number" 
                                                                           name="returns[{{ $index }}][quantity_returned]" 
                                                                           class="form-control" 
                                                                           min="0" 
                                                                           max="{{ $availableForReturn }}" 
                                                                           value="{{ old("returns.{$index}.quantity_returned", 0) }}"
                                                                           style="width: 80px;">
                                                                @else
                                                                    <span class="text-muted">Non disponible</span>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                @if($availableForReturn > 0 && $item->product)
                                                                    <select name="returns[{{ $index }}][reason]" class="form-select" style="min-width: 200px;">
                                                                        <option value="">Choisir une raison...</option>
                                                                        <option value="defective" {{ old("returns.{$index}.reason") === 'defective' ? 'selected' : '' }}>
                                                                            Produit défectueux
                                                                        </option>
                                                                        <option value="wrong_item" {{ old("returns.{$index}.reason") === 'wrong_item' ? 'selected' : '' }}>
                                                                            Mauvais article
                                                                        </option>
                                                                        <option value="damaged" {{ old("returns.{$index}.reason") === 'damaged' ? 'selected' : '' }}>
                                                                            Produit endommagé
                                                                        </option>
                                                                        <option value="customer_change_mind" {{ old("returns.{$index}.reason") === 'customer_change_mind' ? 'selected' : '' }}>
                                                                            Changement d'avis du client
                                                                        </option>
                                                                        <option value="other" {{ old("returns.{$index}.reason") === 'other' ? 'selected' : '' }}>
                                                                            Autre
                                                                        </option>
                                                                    </select>
                                                                    <div class="invalid-feedback"></div>
                                                                @else
                                                                    <span class="text-muted">-</span>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                @if($availableForReturn > 0 && $item->product)
                                                                    <textarea name="returns[{{ $index }}][notes]" 
                                                                              class="form-control" 
                                                                              rows="2" 
                                                                              placeholder="Notes optionnelles...">{{ old("returns.{$index}.notes") }}</textarea>
                                                                @else
                                                                    <span class="text-muted">-</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>

                                        <div class="d-flex justify-content-between align-items-center mt-4">
                                            <div class="text-muted">
                                                <i class="fas fa-info-circle me-1"></i>
                                                Seuls les articles avec une quantité > 0 seront traités.
                                            </div>
                                            <div>
                                                <button type="button" class="btn btn-outline-secondary me-2" onclick="window.history.back();">
                                                    <i class="fas fa-times me-1"></i>Annuler
                                                </button>
                                                <button type="submit" class="btn btn-primary" id="submit-btn">
                                                    <i class="fas fa-save me-1"></i>Créer les retours
                                                </button>
                                            </div>
                                        </div>

                                        <div id="form-errors" class="alert alert-danger mt-3 d-none"></div>
                                    @else
                                        <div class="text-center py-5">
                                            <div class="text-muted">
                                                <i class="fas fa-box-open" style="font-size: 4rem;"></i>
                                                <h4 class="mt-3">Aucun article dans cette commande</h4>
                                                <p>Cette commande ne contient aucun article pouvant être retourné.</p>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </form>
                    @else
                        <div class="text-center py-5">
                            <div class="text-muted">
                                <i class="fas fa-search" style="font-size: 4rem;"></i>
                                <h4 class="mt-3">Rechercher une commande</h4>
                                <p>Veuillez entrer un numéro de commande pour commencer à créer un retour.</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Confirmation Modal -->
<div class="modal fade" id="confirmationModal" tabindex="-1" aria-labelledby="confirmationModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="confirmationModalLabel"><i class="fas fa-exclamation-triangle text-warning me-2"></i>Confirmer la création</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Voulez-vous vraiment créer ces retours ? Cette action mettra à jour le stock et ne peut pas être annulée.
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
        <button type="button" class="btn btn-primary" id="confirm-return-creation-btn">Confirmer et Créer</button>
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const orderSearchForm = document.getElementById('order-search-form');
    const returnForm = document.getElementById('return-form');

    // --- Order Search Logic ---
    if (orderSearchForm) {
        const orderIdInput = document.getElementById('order_id');
        orderSearchForm.addEventListener('submit', function(e) {
            if (!orderIdInput.value.trim()) {
                e.preventDefault(); // Prevent form submission if empty
                orderIdInput.classList.add('is-invalid');
                const feedback = orderIdInput.parentElement.querySelector('.invalid-feedback');
                if (feedback) {
                    feedback.textContent = 'Veuillez entrer un numéro de commande.';
                }
            }
        });

        // Clear validation on input
        orderIdInput.addEventListener('input', () => {
            orderIdInput.classList.remove('is-invalid');
        });
    }

    // --- Return Form Logic ---
    if (returnForm) {
        const submitBtn = document.getElementById('submit-btn');
        const formErrorsContainer = document.getElementById('form-errors');
        const confirmationModalElement = document.getElementById('confirmationModal');
        const confirmationModal = new bootstrap.Modal(confirmationModalElement);
        const confirmCreationBtn = document.getElementById('confirm-return-creation-btn');

        const validateRow = (row) => {
            const quantityInput = row.querySelector('input[name*="[quantity_returned]"]');
            const reasonSelect = row.querySelector('select[name*="[reason]"]');
            let isRowValid = true;

            if (!quantityInput || !reasonSelect) return true;

            const quantity = parseInt(quantityInput.value) || 0;
            const feedbackEl = reasonSelect.parentElement.querySelector('.invalid-feedback');

            if (quantity > 0) {
                if (!reasonSelect.value) {
                    reasonSelect.classList.add('is-invalid');
                    if (feedbackEl) feedbackEl.textContent = 'Requis.';
                    isRowValid = false;
                } else {
                    reasonSelect.classList.remove('is-invalid');
                }
            } else {
                reasonSelect.classList.remove('is-invalid');
            }
            return isRowValid;
        };

        const handleFormValidation = (e) => {
            e.preventDefault();

            let isFormValid = true;
            let hasItemsToReturn = false;
            
            if (formErrorsContainer) formErrorsContainer.classList.add('d-none');

            returnForm.querySelectorAll('tbody tr').forEach(row => {
                if (!validateRow(row)) isFormValid = false;
                
                const quantityInput = row.querySelector('input[name*="[quantity_returned]"]');
                if (quantityInput && (parseInt(quantityInput.value) || 0) > 0) {
                    hasItemsToReturn = true;
                }
            });

            if (!hasItemsToReturn) {
                if (formErrorsContainer) {
                    formErrorsContainer.textContent = 'Veuillez spécifier au moins une quantité à retourner.';
                    formErrorsContainer.classList.remove('d-none');
                } else {
                    alert('Veuillez spécifier au moins une quantité à retourner.');
                }
                isFormValid = false;
            }

            if (!isFormValid) return;

            // Instead of a native confirm, show the Bootstrap modal
            confirmationModal.show();
        };

        returnForm.addEventListener('submit', handleFormValidation);

        // Handle the actual submission when the modal's confirm button is clicked
        confirmCreationBtn.addEventListener('click', () => {
            submitBtn.disabled = true;
            submitBtn.innerHTML = `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Création...`;
            returnForm.submit(); // The form's default prevention was already handled
        });

        returnForm.querySelectorAll('tbody tr').forEach(row => {
            row.querySelector('input[name*="[quantity_returned]"]')?.addEventListener('input', () => validateRow(row));
            row.querySelector('select[name*="[reason]"]')?.addEventListener('change', () => validateRow(row));
        });
    }
});
</script>
@endpush
@endsection