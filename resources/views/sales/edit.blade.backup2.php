{{-- resources/views/sales/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Modifier la vente #' . $sale->id)

@section('styles')
<style>
    .sale-item {
        transition: all 0.2s ease-in-out;
        border-left: 3px solid transparent;
    }

    .sale-item:hover {
        border-left-color: #0d6efd;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .readonly-item {
        background-color: #f8f9fa;
        opacity: 0.8;
    }

    /* Styles pour les contrôles de prix rapide */
.price-quick-adjust {
    margin-top: 0.25rem;
}

.price-quick-adjust .btn-group-sm > .btn {
    padding: 0.2rem 0.4rem;
    font-size: 0.75rem;
    line-height: 1.2;
}

.unit-price-input {
    font-weight: 600;
    color: #0d6efd;
}

.unit-price-input:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
}

/* Animation pour les changements de prix */
.unit-price-input.price-changed {
    animation: priceFlash 0.5s ease-in-out;
}

@keyframes priceFlash {
    0% { background-color: #fff3cd; }
    50% { background-color: #ffeaa7; }
    100% { background-color: transparent; }
}

/* Tooltip pour les raccourcis clavier */
.price-input-wrapper {
    position: relative;
}

.keyboard-shortcuts {
    position: absolute;
    top: -35px;
    left: 0;
    background: rgba(0,0,0,0.8);
    color: white;
    padding: 5px 10px;
    border-radius: 4px;
    font-size: 11px;
    white-space: nowrap;
    opacity: 0;
    visibility: hidden;
    transition: all 0.2s;
    z-index: 1000;
}

.unit-price-input:focus + .keyboard-shortcuts {
    opacity: 1;
    visibility: visible;
}

/* Style pour les champs de prix en mode édition */
.edit-mode .unit-price-input {
    background-color: #f8f9fa;
    border-left: 3px solid #ffc107;
}

/* Responsive pour mobile */
@media (max-width: 768px) {
    .price-quick-adjust .btn-group {
        display: flex;
        flex-wrap: wrap;
        gap: 2px;
    }
    
    .price-quick-adjust .btn {
        flex: 1;
        min-width: 45px;
    }
}

/* Styles pour les contrôles de prix rapide */
.price-quick-adjust {
    margin-top: 0.25rem;
}

.price-quick-adjust .btn-group-sm > .btn {
    padding: 0.2rem 0.4rem;
    font-size: 0.75rem;
    line-height: 1.2;
}

.unit-price-input {
    font-weight: 600;
    color: #0d6efd;
}

.unit-price-input:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
}

/* Animation pour les changements de prix */
.unit-price-input.price-changed {
    animation: priceFlash 0.5s ease-in-out;
}

@keyframes priceFlash {
    0% { background-color: #fff3cd; }
    50% { background-color: #ffeaa7; }
    100% { background-color: transparent; }
}

/* Tooltip pour les raccourcis clavier */
.price-input-wrapper {
    position: relative;
}

.keyboard-shortcuts {
    position: absolute;
    top: -35px;
    left: 0;
    background: rgba(0,0,0,0.8);
    color: white;
    padding: 5px 10px;
    border-radius: 4px;
    font-size: 11px;
    white-space: nowrap;
    opacity: 0;
    visibility: hidden;
    transition: all 0.2s;
    z-index: 1000;
}

.unit-price-input:focus + .keyboard-shortcuts {
    opacity: 1;
    visibility: visible;
}

/* Style pour les champs de prix en mode édition */
.edit-mode .unit-price-input {
    background-color: #f8f9fa;
    border-left: 3px solid #ffc107;
}

/* Responsive pour mobile */
@media (max-width: 768px) {
    .price-quick-adjust .btn-group {
        display: flex;
        flex-wrap: wrap;
        gap: 2px;
    }
    
    .price-quick-adjust .btn {
        flex: 1;
        min-width: 45px;
    }
}
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-edit me-2"></i>Modifier la vente #{{ $sale->id }}
        </h1>
        <div>
            <a href="{{ route('sales.show', $sale) }}" class="btn btn-info me-2">
                <i class="fas fa-eye me-2"></i>Voir la vente
            </a>
            <a href="{{ route('sales.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Retour
            </a>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('sales.update', $sale) }}" method="POST" id="editSaleForm">
        @csrf
        @method('PUT')
        
        <div class="row">
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Articles de la vente</h5>
                        <small class="text-muted">Note: Seuls les articles non retournés peuvent être modifiés</small>
                    </div>
                    <div class="card-body">
                        @foreach($sale->items as $index => $item)
                            @php
                                $returnedQty = $sale->returns->where('sale_item_id', $item->id)->sum('quantity_returned');
                                $availableQty = $item->quantity - $returnedQty;
                                $canModify = $returnedQty == 0;
                            @endphp
                            
                            <div class="card mb-3 sale-item {{ !$canModify ? 'readonly-item' : '' }}">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col-md-4">
                                            <h6 class="mb-1">{{ $item->product->name }}</h6>
                                            <small class="text-muted d-block">Code: {{ $item->product->code ?? 'N/A' }}</small>
                                            <small class="text-muted d-block">Stock disponible: {{ $item->product->quantity }}</small>
                                            @if($returnedQty > 0)
                                                <span class="badge bg-warning">{{ $returnedQty }} retourné(s)</span>
                                            @endif
                                            <input type="hidden" name="items[{{ $index }}][product_id]" value="{{ $item->product_id }}">
                                            <input type="hidden" name="items[{{ $index }}][sale_item_id]" value="{{ $item->id }}">
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label small">Prix unitaire</label>
                                            <input type="number" 
                                                   name="items[{{ $index }}][unit_price]" 
                                                   class="form-control unit-price-input" 
                                                   value="{{ $item->unit_price }}"
                                                   min="0" 
                                                   step="1"
                                                   {{ !$canModify ? 'readonly' : '' }}>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label small">Quantité</label>
                                            <input type="number" 
                                                   name="items[{{ $index }}][quantity]" 
                                                   class="form-control quantity-input" 
                                                   value="{{ $item->quantity }}"
                                                   min="{{ $returnedQty > 0 ? $returnedQty : 1 }}" 
                                                   max="{{ $item->product->quantity + $item->quantity }}"
                                                   {{ !$canModify ? 'readonly' : '' }}>
                                            @if($returnedQty > 0)
                                                <small class="text-warning">Min: {{ $returnedQty }} (déjà retourné)</small>
                                            @endif
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label small">Total</label>
                                            <div class="form-control-plaintext fw-bold item-total">
                                                {{ number_format($item->total_price, 2) }} FCFA
                                            </div>
                                        </div>
                                        <div class="col-md-1">
                                            @if($canModify)
                                                <button type="button" class="btn btn-danger btn-sm remove-item" data-index="{{ $index }}">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            @else
                                                <i class="fas fa-lock text-muted" title="Article partiellement/totalement retourné"></i>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        @if($sale->items->count() == 0)
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                Tous les articles ont été supprimés ou retournés.
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Informations de la vente</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Date de création</label>
                            <input type="text" class="form-control" value="{{ $sale->created_at->format('d/m/Y H:i') }}" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="sale_date" class="form-label">Date de la vente</label>
                            <input type="date" name="sale_date" id="sale_date" class="form-control" 
                                   value="{{ old('sale_date', $sale->sale_date ? $sale->sale_date->format('Y-m-d') : $sale->created_at->format('Y-m-d')) }}">
                        </div>

                        <div class="mb-3">
                            <label for="customer_id" class="form-label">Client</label>
                            <select name="customer_id" id="customer_id" class="form-select">
                                <option value="">Client anonyme</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}" {{ $sale->customer_id == $customer->id ? 'selected' : '' }}>
                                        {{ $customer->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="discount_percentage" class="form-label">Remise (%)</label>
                            <input type="number" name="discount_percentage" id="discount_percentage" 
                                   class="form-control" min="0" max="100" step="0.01" 
                                   value="{{ $sale->discount_percentage }}">
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Désignation / Notes</label>
                            <textarea name="notes" id="notes" class="form-control" rows="3" 
                                      placeholder="Décrivez brièvement cette vente ou ajoutez des notes...">{{ $sale->notes }}</textarea>
                            <small class="text-muted">Ce champ apparaîtra comme "Désignation" dans l'historique des ventes</small>
                        </div>

                        <div class="border-top pt-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Sous-total:</span>
                                <span id="subtotal">{{ number_format($sale->subtotal, 2) }} FCFA</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Remise:</span>
                                <span id="discount_amount">{{ number_format($sale->subtotal * ($sale->discount_percentage / 100), 2) }} FCFA</span>
                            </div>
                            <div class="d-flex justify-content-between mb-3">
                                <strong>Total:</strong>
                                <strong id="total">{{ number_format($sale->total_amount, 2) }} FCFA</strong>
                            </div>
                            
                            <button type="submit" class="btn btn-warning w-100">
                                <i class="fas fa-save me-2"></i>Mettre à jour la vente
                            </button>
                        </div>
                    </div>
                </div>

                @if($sale->returns->count() > 0)
                    <div class="card">
                        <div class="card-header">
                            <h6 class="mb-0">Retours effectués</h6>
                        </div>
                        <div class="card-body">
                            @foreach($sale->returns as $return)
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div>
                                        <small class="fw-bold">{{ $return->product->name }}</small>
                                        <br>
                                        <small class="text-muted">Qté: {{ $return->quantity_returned }}</small>
                                    </div>
                                    <span class="badge bg-warning">{{ number_format($return->refund_amount, 2) }} FCFA</span>
                                </div>
                            @endforeach
                            <hr>
                            <div class="d-flex justify-content-between">
                                <strong>Total remboursé:</strong>
                                <strong class="text-warning">{{ number_format($sale->returns->sum('refund_amount'), 2) }} FCFA</strong>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Initialisation de l\'édition de vente...');

    // Éléments DOM
    const form = document.getElementById('editSaleForm');
    const discountInput = document.getElementById('discount_percentage');
    const subtotalSpan = document.getElementById('subtotal');
    const discountAmountSpan = document.getElementById('discount_amount');
    const totalSpan = document.getElementById('total');

    // Fonction pour calculer les totaux
    function updateTotals() {
        let subtotal = 0;
        
        // Calculer le sous-total à partir des prix et quantités actuels
        document.querySelectorAll('.sale-item:not(.readonly-item)').forEach(item => {
            const unitPrice = parseFloat(item.querySelector('.unit-price-input').value) || 0;
            const quantity = parseFloat(item.querySelector('.quantity-input').value) || 0;
            const itemTotal = unitPrice * quantity;
            
            // Mettre à jour l'affichage du total de l'article
            const itemTotalSpan = item.querySelector('.item-total');
            itemTotalSpan.textContent = `${Math.round(itemTotal)} FCFA`;
            
            subtotal += itemTotal;
        });

        // Ajouter les articles en lecture seule (retournés)
        document.querySelectorAll('.sale-item.readonly-item').forEach(item => {
            const unitPrice = parseFloat(item.querySelector('.unit-price-input').value) || 0;
            const quantity = parseFloat(item.querySelector('.quantity-input').value) || 0;
            subtotal += unitPrice * quantity;
        });
        
        const discountPercentage = parseFloat(discountInput.value) || 0;
        const discountAmount = subtotal * (discountPercentage / 100);
        const total = subtotal - discountAmount;
        
        subtotalSpan.textContent = `${Math.round(subtotal)} FCFA`;
        discountAmountSpan.textContent = `${Math.round(discountAmount)} FCFA`;
        totalSpan.textContent = `${Math.round(total)} FCFA`;
    }

    // Gestionnaires d'événements pour les changements de prix et quantité
    document.querySelectorAll('.unit-price-input, .quantity-input').forEach(input => {
        if (!input.hasAttribute('readonly')) {
            input.addEventListener('input', updateTotals);
        }
    });

    // Gestionnaire pour la remise
    discountInput.addEventListener('input', function() {
        const discount = parseFloat(this.value) || 0;
        if (discount < 0) this.value = 0;
        if (discount > 100) this.value = 100;
        updateTotals();
    });

    // Gestionnaires pour suppression d'articles
    document.querySelectorAll('.remove-item').forEach(button => {
        button.addEventListener('click', function() {
            if (confirm('Êtes-vous sûr de vouloir supprimer cet article ?')) {
                const item = this.closest('.sale-item');
                item.style.opacity = '0.5';
                
                // Ajouter un champ caché pour marquer l'article comme supprimé
                const hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.name = item.querySelector('input[name*="[sale_item_id]"]').name.replace('sale_item_id', 'delete');
                hiddenInput.value = '1';
                item.appendChild(hiddenInput);
                
                // Désactiver les inputs
                item.querySelectorAll('input').forEach(input => {
                    if (!input.type === 'hidden') {
                        input.disabled = true;
                    }
                });
                
                this.style.display = 'none';
                updateTotals();
            }
        });
    });

    // Validation du formulaire
    form.addEventListener('submit', function(e) {
        const activeItems = document.querySelectorAll('.sale-item:not([style*="opacity: 0.5"])');
        
        if (activeItems.length === 0) {
            e.preventDefault();
            alert('Impossible de sauvegarder une vente sans articles.');
            return false;
        }

        // Confirmer les modifications
        if (!confirm('Êtes-vous sûr de vouloir mettre à jour cette vente ?')) {
            e.preventDefault();
            return false;
        }

        const submitBtn = form.querySelector('button[type="submit"]');
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Mise à jour...';
        submitBtn.disabled = true;
    });

    // Initialisation
    updateTotals();
    console.log('✅ Édition de vente initialisée');

    /**
 * Gestionnaire intelligent pour les champs de prix
 */
const PriceStepController = {
    init() {
        this.setupPriceInputs();
    },

    setupPriceInputs() {
        // Sélectionner tous les champs de prix unitaire
        document.addEventListener('input', (e) => {
            if (e.target.matches('.unit-price-input')) {
                this.handlePriceInput(e.target);
            }
        });

        // Gestion des touches fléchées pour ajustement rapide
        document.addEventListener('keydown', (e) => {
            if (e.target.matches('.unit-price-input')) {
                this.handlePriceKeydown(e);
            }
        });
    },

    handlePriceInput(input) {
        // Permettre la saisie libre mais valider la valeur
        let value = parseFloat(input.value) || 0;
        
        // Arrondir à l'entier le plus proche pour éviter les décimales
        if (value !== Math.floor(value)) {
            value = Math.round(value);
            input.value = value;
        }

        // Mettre à jour l'interface si c'est un champ existant
        if (input.closest('.sale-item')) {
            const itemCard = input.closest('.sale-item');
            const productId = itemCard.dataset.productId;
            const product = SaleCreator.state.selectedProducts[productId];
            if (product) {
                product.unit_price = value;
                SaleCreator._updateTotals();
                SaleCreator._renderSelectedItems();
            }
        }
    },

    handlePriceKeydown(e) {
        const input = e.target;
        const currentValue = parseFloat(input.value) || 0;
        let stepValue = 100; // Par défaut, pas de 100

        // Modifier le pas selon les touches modificatrices
        if (e.shiftKey) {
            stepValue = 1000; // Shift = pas de 1000
        } else if (e.ctrlKey || e.metaKey) {
            stepValue = 10; // Ctrl/Cmd = pas de 10
        } else if (e.altKey) {
            stepValue = 50; // Alt = pas de 50
        }

        let newValue = currentValue;

        switch (e.key) {
            case 'ArrowUp':
                e.preventDefault();
                newValue = currentValue + stepValue;
                break;
            case 'ArrowDown':
                e.preventDefault();
                newValue = Math.max(0, currentValue - stepValue);
                break;
            case 'PageUp':
                e.preventDefault();
                newValue = currentValue + (stepValue * 10);
                break;
            case 'PageDown':
                e.preventDefault();
                newValue = Math.max(0, currentValue - (stepValue * 10));
                break;
            default:
                return; // Ne rien faire pour les autres touches
        }

        input.value = newValue;
        this.handlePriceInput(input);
        
        // Déclencher l'événement input pour mettre à jour l'interface
        input.dispatchEvent(new Event('input', { bubbles: true }));
    }
};

// Ajouter des boutons de réglage rapide pour les prix
const PriceQuickAdjust = {
    addQuickAdjustButtons(priceInput) {
        const container = priceInput.parentElement;
        
        // Vérifier si les boutons existent déjà
        if (container.querySelector('.price-quick-adjust')) {
            return;
        }

        const adjustContainer = document.createElement('div');
        adjustContainer.className = 'price-quick-adjust mt-1';
        adjustContainer.innerHTML = `
            <div class="btn-group btn-group-sm" role="group">
                <button type="button" class="btn btn-outline-secondary" data-adjust="-1000" title="−1000">
                    −1k
                </button>
                <button type="button" class="btn btn-outline-secondary" data-adjust="-100" title="−100">
                    −100
                </button>
                <button type="button" class="btn btn-outline-secondary" data-adjust="+100" title="+100">
                    +100
                </button>
                <button type="button" class="btn btn-outline-secondary" data-adjust="+1000" title="+1000">
                    +1k
                </button>
            </div>
            <small class="text-muted d-block mt-1">
                Flèches: ±100 | Shift+Flèches: ±1000 | Ctrl+Flèches: ±10
            </small>
        `;

        container.appendChild(adjustContainer);

        // Gestionnaires pour les boutons de réglage
        adjustContainer.addEventListener('click', (e) => {
            if (e.target.hasAttribute('data-adjust')) {
                const adjustment = parseInt(e.target.dataset.adjust);
                const currentValue = parseFloat(priceInput.value) || 0;
                const newValue = Math.max(0, currentValue + adjustment);
                
                priceInput.value = newValue;
                priceInput.dispatchEvent(new Event('input', { bubbles: true }));
                priceInput.focus();
            }
        });
    }
};

// Modifier la méthode _renderSelectedItems de SaleCreator pour inclure les nouveaux contrôles
const originalRenderSelectedItems = SaleCreator._renderSelectedItems;
SaleCreator._renderSelectedItems = function() {
    originalRenderSelectedItems.call(this);
    
    // Ajouter les contrôles de prix rapide après le rendu
    document.querySelectorAll('.unit-price-input').forEach(input => {
        PriceQuickAdjust.addQuickAdjustButtons(input);
    });
};

// Initialiser le contrôleur de prix
document.addEventListener('DOMContentLoaded', () => {
    PriceStepController.init();
});
});
</script>

@endsection