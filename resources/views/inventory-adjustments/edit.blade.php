@extends('layouts.app')

@section('title', 'Modifier Ajustement ' . $adjustment->reference)

@section('content')
<div class="container-fluid py-4">
    <!-- En-tête -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">
                <i class="fas fa-edit text-warning"></i>
                Modifier l'Ajustement {{ $adjustment->formatted_reference }}
            </h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Tableau de bord</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('inventory-adjustments.index') }}">Ajustements</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('inventory-adjustments.show', $adjustment) }}">{{ $adjustment->reference }}</a></li>
                    <li class="breadcrumb-item active">Modifier</li>
                </ol>
            </nav>
        </div>
        <a href="{{ route('inventory-adjustments.show', $adjustment) }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
    </div>

    @if($adjustment->status !== 'pending')
        <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle"></i>
            <strong>Attention !</strong> Seuls les ajustements en attente peuvent être modifiés.
        </div>
    @endif

    <!-- Formulaire -->
    <form action="{{ route('inventory-adjustments.update', $adjustment) }}" method="POST" id="adjustmentForm">
        @csrf
        @method('PUT')
        
        <div class="row">
            <!-- Colonne principale -->
            <div class="col-lg-8">
                <!-- Informations générales -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-info-circle"></i>
                            Informations Générales
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <!-- Type d'ajustement -->
                            <div class="col-md-6 mb-3">
                                <label for="type" class="form-label required">Type d'ajustement</label>
                                <select name="type" id="type" class="form-select @error('type') is-invalid @enderror" required>
                                    <option value="">-- Sélectionnez --</option>
                                    @foreach(App\Models\InventoryAdjustment::getAdjustmentTypes() as $key => $label)
                                        <option value="{{ $key }}" {{ old('type', $adjustment->type) == $key ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Raison -->
                            <div class="col-md-6 mb-3">
                                <label for="reason" class="form-label required">Raison</label>
                                <input type="text" 
                                       name="reason" 
                                       id="reason" 
                                       class="form-control @error('reason') is-invalid @enderror" 
                                       value="{{ old('reason', $adjustment->reason) }}"
                                       required>
                                @error('reason')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Notes -->
                            <div class="col-12 mb-3">
                                <label for="notes" class="form-label">Notes (optionnel)</label>
                                <textarea name="notes" 
                                          id="notes" 
                                          rows="3" 
                                          class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $adjustment->notes) }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Produits à ajuster -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-boxes"></i>
                            Produits à Ajuster
                            <span class="badge bg-light text-dark ms-2" id="itemsCount">{{ $adjustment->items->count() }}</span>
                        </h5>
                        <button type="button" class="btn btn-light btn-sm" id="addProductBtn">
                            <i class="fas fa-plus"></i> Ajouter un produit
                        </button>
                    </div>
                    <div class="card-body">
                        @error('items')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror

                        <!-- Container des produits -->
                        <div id="productsContainer">
                            @foreach($adjustment->items as $index => $item)
                                <div class="product-row card mb-3 border-start border-4 border-primary" data-product-id="{{ $item->product_id }}">
                                    <div class="card-body">
                                        <div class="row align-items-center">
                                            <!-- Sélection produit -->
                                            <div class="col-md-4 mb-3 mb-md-0">
                                                <label class="form-label required">Produit</label>
                                                <select name="items[{{ $index }}][product_id]" 
                                                        class="form-select form-select-sm product-select" 
                                                        required>
                                                    <option value="{{ $item->product_id }}" selected>
                                                        {{ $item->product->name }} ({{ $item->product->code }})
                                                    </option>
                                                </select>
                                                <small class="text-muted">Stock actuel : <span class="current-stock">{{ $item->product->stock_quantity }}</span></small>
                                            </div>

                                            <!-- Ancienne quantité -->
                                            <div class="col-md-2 mb-3 mb-md-0">
                                                <label class="form-label required">Stock actuel</label>
                                                <input type="number" 
                                                       name="items[{{ $index }}][old_quantity]" 
                                                       class="form-control form-control-sm old-quantity" 
                                                       value="{{ $item->old_quantity }}"
                                                       min="0"
                                                       readonly
                                                       required>
                                            </div>

                                            <!-- Nouvelle quantité -->
                                            <div class="col-md-2 mb-3 mb-md-0">
                                                <label class="form-label required">Nouveau stock</label>
                                                <input type="number" 
                                                       name="items[{{ $index }}][new_quantity]" 
                                                       class="form-control form-control-sm new-quantity" 
                                                       value="{{ $item->new_quantity }}"
                                                       min="0"
                                                       required>
                                            </div>

                                            <!-- Différence -->
                                            <div class="col-md-2 mb-3 mb-md-0">
                                                <label class="form-label">Différence</label>
                                                <input type="text" 
                                                       class="form-control form-control-sm difference {{ $item->quantity_difference > 0 ? 'positive' : ($item->quantity_difference < 0 ? 'negative' : '') }}" 
                                                       value="{{ $item->formatted_quantity_difference }}"
                                                       readonly>
                                            </div>

                                            <!-- Bouton supprimer -->
                                            <div class="col-md-2 text-end">
                                                <label class="form-label d-none d-md-block">&nbsp;</label>
                                                <button type="button" class="btn btn-danger btn-sm remove-product">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>

                                            <!-- Raison (optionnelle) -->
                                            <div class="col-12 mt-2">
                                                <label class="form-label">Raison spécifique (optionnel)</label>
                                                <input type="text" 
                                                       name="items[{{ $index }}][reason]" 
                                                       class="form-control form-control-sm"
                                                       value="{{ $item->reason }}"
                                                       placeholder="Raison spécifique pour ce produit">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Message si vide -->
                        <div id="emptyMessage" class="text-center py-5 text-muted" style="display: none;">
                            <i class="fas fa-box-open fa-3x mb-3 opacity-50"></i>
                            <p class="mb-0">Aucun produit ajouté. Cliquez sur "Ajouter un produit" pour commencer.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Colonne latérale (résumé) -->
            <div class="col-lg-4">
                <!-- Résumé -->
                <div class="card shadow-sm mb-4 sticky-top" style="top: 20px;">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-calculator"></i>
                            Résumé
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Produits :</span>
                            <strong id="summaryItemsCount">{{ $adjustment->items->count() }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Augmentations :</span>
                            <strong class="text-success" id="summaryIncreases">0</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Diminutions :</span>
                            <strong class="text-danger" id="summaryDecreases">0</strong>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <span><strong>Différence totale :</strong></span>
                            <strong id="summaryTotal" class="text-primary">0</strong>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent">
                        <button type="submit" class="btn btn-primary w-100" id="submitBtn">
                            <i class="fas fa-save"></i> Enregistrer les modifications
                        </button>
                        <a href="{{ route('inventory-adjustments.show', $adjustment) }}" class="btn btn-outline-secondary w-100 mt-2">
                            <i class="fas fa-times"></i> Annuler
                        </a>
                    </div>
                </div>

                <!-- Informations ajustement -->
                <div class="card shadow-sm mb-4 border-info">
                    <div class="card-header bg-info text-white">
                        <h6 class="mb-0">
                            <i class="fas fa-info-circle"></i>
                            Informations
                        </h6>
                    </div>
                    <div class="card-body">
                        <small>
                            <p class="mb-2">
                                <strong>Référence :</strong><br>
                                {{ $adjustment->formatted_reference }}
                            </p>
                            <p class="mb-2">
                                <strong>Créé le :</strong><br>
                                {{ $adjustment->created_at->format('d/m/Y à H:i') }}
                            </p>
                            <p class="mb-2">
                                <strong>Créé par :</strong><br>
                                <i class="fas fa-user"></i> {{ $adjustment->user->name }}
                            </p>
                            <p class="mb-0">
                                <strong>Statut :</strong><br>
                                <span class="badge bg-{{ $adjustment->status_with_color['color'] }}">
                                    {{ $adjustment->status_with_color['label'] }}
                                </span>
                            </p>
                        </small>
                    </div>
                </div>

                <!-- Aide -->
                <div class="card shadow-sm border-warning">
                    <div class="card-header bg-warning text-dark">
                        <h6 class="mb-0">
                            <i class="fas fa-lightbulb"></i>
                            Aide
                        </h6>
                    </div>
                    <div class="card-body">
                        <small>
                            <p class="mb-2"><strong>Modification :</strong></p>
                            <ul class="ps-3 mb-2">
                                <li>Vous pouvez modifier les quantités</li>
                                <li>Ajouter ou retirer des produits</li>
                                <li>Changer le type et la raison</li>
                            </ul>
                            <p class="text-muted mb-0">
                                <i class="fas fa-info-circle"></i>
                                L'ajustement restera en attente d'approbation après modification.
                            </p>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Template pour ligne de produit (caché) -->
<template id="productRowTemplate">
    <div class="product-row card mb-3 border-start border-4 border-primary">
        <div class="card-body">
            <div class="row align-items-center">
                <!-- Sélection produit -->
                <div class="col-md-4 mb-3 mb-md-0">
                    <label class="form-label required">Produit</label>
                    <select name="items[INDEX][product_id]" 
                            class="form-select form-select-sm product-select" 
                            required>
                        <option value="">-- Rechercher un produit --</option>
                    </select>
                    <small class="text-muted">Stock actuel : <span class="current-stock">-</span></small>
                </div>

                <!-- Ancienne quantité -->
                <div class="col-md-2 mb-3 mb-md-0">
                    <label class="form-label required">Stock actuel</label>
                    <input type="number" 
                           name="items[INDEX][old_quantity]" 
                           class="form-control form-control-sm old-quantity" 
                           min="0"
                           readonly
                           required>
                </div>

                <!-- Nouvelle quantité -->
                <div class="col-md-2 mb-3 mb-md-0">
                    <label class="form-label required">Nouveau stock</label>
                    <input type="number" 
                           name="items[INDEX][new_quantity]" 
                           class="form-control form-control-sm new-quantity" 
                           min="0"
                           required>
                </div>

                <!-- Différence -->
                <div class="col-md-2 mb-3 mb-md-0">
                    <label class="form-label">Différence</label>
                    <input type="text" 
                           class="form-control form-control-sm difference" 
                           readonly>
                </div>

                <!-- Bouton supprimer -->
                <div class="col-md-2 text-end">
                    <label class="form-label d-none d-md-block">&nbsp;</label>
                    <button type="button" class="btn btn-danger btn-sm remove-product">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>

                <!-- Raison (optionnelle) -->
                <div class="col-12 mt-2">
                    <label class="form-label">Raison spécifique (optionnel)</label>
                    <input type="text" 
                           name="items[INDEX][reason]" 
                           class="form-control form-control-sm"
                           placeholder="Raison spécifique pour ce produit">
                </div>
            </div>
        </div>
    </div>
</template>

@endsection

@push('styles')
<style>
    .required::after {
        content: ' *';
        color: red;
    }

    .product-row {
        transition: all 0.3s ease;
    }

    .product-row:hover {
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        transform: translateY(-2px);
    }

    .sticky-top {
        z-index: 100;
    }

    .product-select {
        max-width: 100%;
    }

    .difference {
        font-weight: bold;
        text-align: center;
    }

    .difference.positive {
        color: #28a745;
        background-color: #d4edda;
    }

    .difference.negative {
        color: #dc3545;
        background-color: #f8d7da;
    }

    .current-stock {
        font-weight: bold;
        color: #0d6efd;
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    let productIndex = {{ $adjustment->items->count() }};
    const productsContainer = document.getElementById('productsContainer');
    const emptyMessage = document.getElementById('emptyMessage');
    const addProductBtn = document.getElementById('addProductBtn');
    const submitBtn = document.getElementById('submitBtn');
    const template = document.getElementById('productRowTemplate');

    // Liste des produits (à charger via AJAX ou passer depuis le contrôleur)
    let products = @json($products->map(function($p) {
        return [
            'id' => $p->id,
            'name' => $p->name,
            'code' => $p->code,
            'stock_quantity' => $p->stock_quantity
        ];
    }));

    // Ajouter un produit
    addProductBtn.addEventListener('click', function() {
        addProductRow();
    });

    function addProductRow() {
        const clone = template.content.cloneNode(true);
        const row = clone.querySelector('.product-row');
        
        // Remplacer INDEX par l'index actuel
        row.innerHTML = row.innerHTML.replace(/INDEX/g, productIndex);
        
        // Remplir le select avec les produits
        const select = row.querySelector('.product-select');
        products.forEach(product => {
            const option = document.createElement('option');
            option.value = product.id;
            option.textContent = `${product.name} (${product.code}) - Stock: ${product.stock_quantity}`;
            option.dataset.stock = product.stock_quantity;
            select.appendChild(option);
        });

        // Événements
        setupRowEvents(row);

        productsContainer.appendChild(row);
        productIndex++;

        // Cacher le message vide
        emptyMessage.style.display = 'none';
        
        updateSummary();
    }

    function setupRowEvents(row) {
        const select = row.querySelector('.product-select');
        const oldQty = row.querySelector('.old-quantity');
        const newQty = row.querySelector('.new-quantity');
        const difference = row.querySelector('.difference');
        const currentStock = row.querySelector('.current-stock');
        const removeBtn = row.querySelector('.remove-product');

        // Changement de produit
        select.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const stock = selectedOption.dataset.stock || 0;
            
            oldQty.value = stock;
            currentStock.textContent = stock;
            newQty.value = stock;
            
            calculateDifference();
        });

        // Changement de nouvelle quantité
        newQty.addEventListener('input', calculateDifference);

        // Calcul de la différence
        function calculateDifference() {
            const old = parseInt(oldQty.value) || 0;
            const newVal = parseInt(newQty.value) || 0;
            const diff = newVal - old;

            difference.value = diff > 0 ? `+${diff}` : diff;
            
            // Couleur selon la différence
            difference.classList.remove('positive', 'negative');
            if (diff > 0) {
                difference.classList.add('positive');
            } else if (diff < 0) {
                difference.classList.add('negative');
            }

            updateSummary();
        }

        // Supprimer la ligne
        removeBtn.addEventListener('click', function() {
            row.remove();
            updateSummary();
            
            // Afficher le message si plus de produits
            if (productsContainer.children.length === 0) {
                emptyMessage.style.display = 'block';
            }
        });
    }

    function updateSummary() {
        const rows = productsContainer.querySelectorAll('.product-row');
        let itemsCount = rows.length;
        let increases = 0;
        let decreases = 0;
        let totalDiff = 0;

        rows.forEach(row => {
            const oldQty = parseInt(row.querySelector('.old-quantity').value) || 0;
            const newQty = parseInt(row.querySelector('.new-quantity').value) || 0;
            const diff = newQty - oldQty;

            if (diff > 0) increases++;
            if (diff < 0) decreases++;
            totalDiff += diff;
        });

        // Mettre à jour le résumé
        document.getElementById('itemsCount').textContent = itemsCount;
        document.getElementById('summaryItemsCount').textContent = itemsCount;
        document.getElementById('summaryIncreases').textContent = increases;
        document.getElementById('summaryDecreases').textContent = decreases;
        
        const totalElement = document.getElementById('summaryTotal');
        totalElement.textContent = totalDiff > 0 ? `+${totalDiff}` : totalDiff;
        totalElement.className = totalDiff > 0 ? 'text-success' : (totalDiff < 0 ? 'text-danger' : 'text-muted');

        // Activer/désactiver le bouton submit
        submitBtn.disabled = itemsCount === 0;
    }

    // Initialiser les événements sur les lignes existantes
    document.querySelectorAll('.product-row').forEach(row => {
        setupRowEvents(row);
    });

    // Calculer le résumé initial
    updateSummary();

    // Validation du formulaire
    document.getElementById('adjustmentForm').addEventListener('submit', function(e) {
        const rows = productsContainer.querySelectorAll('.product-row');
        
        if (rows.length === 0) {
            e.preventDefault();
            alert('Veuillez ajouter au moins un produit.');
            return false;
        }

        // Vérifier que tous les produits ont une différence non nulle
        let hasChanges = false;
        rows.forEach(row => {
            const oldQty = parseInt(row.querySelector('.old-quantity').value) || 0;
            const newQty = parseInt(row.querySelector('.new-quantity').value) || 0;
            if (oldQty !== newQty) {
                hasChanges = true;
            }
        });

        if (!hasChanges) {
            e.preventDefault();
            alert('Aucun changement de stock détecté. Veuillez modifier au moins une quantité.');
            return false;
        }
    });
});
</script>
@endpush