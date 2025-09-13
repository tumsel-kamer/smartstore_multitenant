@extends('layouts.app')

@section('title', 'Nouvelle commande - OMS')

@section('content')
<div class="container-fluid py-4">
    <!-- En-tête OMS -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-shopping-cart"></i> Système de Commandes (OMS)
            </h1>
            <small class="text-muted">Commandes avec livraison - Backorders autorisés</small>
        </div>
        <div>
            <a href="{{ route('orders.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour commandes
            </a>
        </div>
    </div>

    <!-- Informations système OMS -->
    <div class="alert alert-primary mb-4">
        <div class="row">
            <div class="col-md-8">
                <h6 class="alert-heading">
                    <i class="fas fa-info-circle"></i> Gestion avancée des commandes
                </h6>
                <p class="mb-0">
                    Ce système permet les réservations de produits, même en rupture de stock, 
                    avec calcul automatique des frais de livraison.
                </p>
            </div>
            <div class="col-md-4 text-end align-self-center">
                <div class="btn-group">
                <button type="button" class="btn btn-outline-primary btn-sm" 
                        onclick="window.omsManager?.saveOrderDraft()" title="Sauvegarder le brouillon">
                    <i class="fas fa-save"></i> Sauvegarder brouillon
                </button>
                <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" 
                        data-bs-target="#omsDraftsModal" title="Charger un brouillon">
                    <i class="fas fa-folder-open"></i> Brouillons
                </button>
                </div>
                <div class="btn-group ms-2">
                <button type="button" class="btn btn-outline-info btn-sm" 
                        onclick="window.omsManager?.debugOrderState()" title="Debug State">
                    <i class="fas fa-bug"></i> Debug
                </button>
                <button type="button" class="btn btn-outline-danger btn-sm" 
                        onclick="window.omsManager?.resetOrder()" title="Réinitialiser la commande">
                    <i class="fas fa-trash"></i> Reset
                </button>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-file-plus"></i> Informations de la commande
            </h6>
        </div>
        <div class="card-body">
            <form action="{{ route('orders.store') }}" method="POST" id="orderForm">
                @csrf
                
                <!-- Informations client et livraison -->
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="customer_id" class="form-label">Client *</label>
                        <select class="form-select @error('customer_id') is-invalid @enderror" 
                                name="customer_id" id="customer_id" required>
                            <option value="">Sélectionnez un client</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}" 
                                        data-email="{{ $customer->email }}"
                                        data-phone="{{ $customer->phone }}"
                                        {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                    {{ $customer->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('customer_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="delivery_date" class="form-label">Date de livraison souhaitée</label>
                        <input type="date" class="form-control @error('delivery_date') is-invalid @enderror" 
                               name="delivery_date" id="delivery_date" 
                               value="{{ old('delivery_date', date('Y-m-d', strtotime('+3 days'))) }}"
                               min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                        @error('delivery_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="billing_address" class="form-label">Adresse de facturation</label>
                        <textarea class="form-control @error('billing_address') is-invalid @enderror" 
                                  name="billing_address" id="billing_address" rows="3"
                                  placeholder="Adresse complète de facturation">{{ old('billing_address') }}</textarea>
                        @error('billing_address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="delivery_address" class="form-label">Adresse de livraison</label>
                        <textarea class="form-control @error('delivery_address') is-invalid @enderror" 
                                  name="delivery_address" id="delivery_address" rows="3"
                                  placeholder="Adresse complète de livraison">{{ old('delivery_address') }}</textarea>
                        @error('delivery_address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Zone de produits avec recherche OMS -->
                <div class="mb-4">
                    <h6 class="mb-3">
                        <i class="fas fa-boxes"></i> Produits de la commande
                    </h6>
                    
                    <div class="row mb-3">
                        <div class="col-md-8">
                            <input type="text" id="product-search-oms" class="form-control" 
                                   placeholder="Rechercher un produit (nom, référence, code-barres)...">
                        </div>
                        <div class="col-md-4">
                            <button type="button" class="btn btn-info me-2" 
                                    onclick="window.omsManager?.showAdvancedSearch()">
                                <i class="fas fa-filter"></i> Recherche avancée
                            </button>
                            <button type="button" class="btn btn-outline-secondary" 
                                    onclick="window.omsManager?.clearSearchResults()">
                                <i class="fas fa-eraser"></i> Effacer
                            </button>
                        </div>
                    </div>
                    
                    <div id="product-search-results-oms" class="mb-3"></div>
                    
                    @include('orders.partials.oms-form')
                </div>

                <!-- Résumé et options de commande -->
                <div class="row">
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0">
                                    <i class="fas fa-clipboard-list"></i> Notes et instructions
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="notes" class="form-label">Notes internes</label>
                                    <textarea class="form-control" name="notes" id="notes" rows="3"
                                              placeholder="Notes pour l'équipe...">{{ old('notes') }}</textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="customer_notes" class="form-label">Instructions client</label>
                                    <textarea class="form-control" name="customer_notes" id="customer_notes" rows="2"
                                              placeholder="Instructions spéciales du client...">{{ old('customer_notes') }}</textarea>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="urgent" id="urgent" 
                                           value="1" {{ old('urgent') ? 'checked' : '' }}>
                                    <label class="form-check-label text-danger" for="urgent">
                                        <i class="fas fa-exclamation-triangle"></i> Commande urgente
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header bg-primary text-white">
                                <h6 class="mb-0">
                                    <i class="fas fa-calculator"></i> Résumé commande
                                </h6>
                            </div>
                            <div class="card-body">
                                <div id="order-summary-oms">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Sous-total :</span>
                                        <span id="subtotal-oms">0,00 FCFA</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Frais de livraison :</span>
                                        <span id="shipping-cost-oms">0,00 FCFA</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>TVA :</span>
                                        <span id="tax-amount-oms">0,00 FCFA</span>
                                    </div>
                                    <hr>
                                    <div class="d-flex justify-content-between fw-bold">
                                        <span>Total :</span>
                                        <span id="total-amount-oms" class="text-primary">0,00 FCFA</span>
                                    </div>
                                </div>
                                
                                <div class="mt-3">
                                    <small class="text-muted">
                                        <i class="fas fa-info-circle"></i>
                                        Les produits en rupture seront livrés dès réception
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions de la commande -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="d-flex justify-content-between">
                            <div>
                                <button type="button" class="btn btn-outline-info me-2" 
                                        onclick="window.omsManager?.previewOrder()">
                                    <i class="fas fa-eye"></i> Aperçu
                                </button>
                                <button type="button" class="btn btn-outline-secondary" 
                                        onclick="window.omsManager?.exportOrderData()">
                                    <i class="fas fa-download"></i> Exporter
                                </button>
                            </div>
                            <div>
                                <button type="button" class="btn btn-outline-warning me-2" 
                                        onclick="window.omsManager?.resetOrder()">
                                    <i class="fas fa-undo"></i> Réinitialiser
                                </button>
                                <a href="{{ route('orders.index') }}" class="btn btn-secondary me-2">
                                    <i class="fas fa-times"></i> Annuler
                                </a>
                                <button type="submit" class="btn btn-success btn-lg">
                                    <i class="fas fa-paper-plane"></i> Créer la commande
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal pour les brouillons OMS -->
<div class="modal fade" id="omsDraftsModal" tabindex="-1" aria-labelledby="omsDraftsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="omsDraftsModalLabel"><i class="fas fa-archive"></i> Brouillons de Commande</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted small">Restaurer un brouillon remplacera la commande actuelle.</p>
                <ul class="list-group" id="oms-drafts-list">
                    <!-- Les brouillons seront injectés ici par JavaScript -->
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Scripts OMS -->
<script>
// Configuration des produits pour OMS avec informations étendues
window.productsDataOMS = {!! json_encode($products->map(function($product) {
    return [
        'id' => $product->id,
        'name' => $product->name,
        'reference' => $product->reference ?? '',
        'price' => floatval($product->price ?? 0),
        'current_stock' => intval($product->current_stock ?? 0),
        'reserved_stock' => intval($product->reserved_stock ?? 0),
        'available_stock' => intval($product->available_stock ?? 0),
        'backorder_allowed' => boolval($product->backorder_allowed ?? false),
        'lead_time_days' => intval($product->lead_time_days ?? 0),
        'supplier_id' => $product->supplier_id ?? null,
    ];
})) !!};

// Configuration des frais de livraison
window.shippingConfig = @json($shippingConfig ?? [
    'standard_rate' => 2500,
    'free_shipping_threshold' => 50000,
    'tax_rate' => 19.25
]);
</script>
@endsection

@push('scripts')
<!-- Chargement des scripts OMS -->
<script src="{{ asset('js/core/BaseManager.js') }}"></script>
<script src="{{ asset('js/oms/OMSManager.js') }}?v={{ time() }}"></script>

<!-- Script pour la gestion des brouillons OMS -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const draftsModal = document.getElementById('omsDraftsModal');
    if (draftsModal) {
        draftsModal.addEventListener('show.bs.modal', loadAndDisplayOmsDrafts);

        document.getElementById('oms-drafts-list').addEventListener('click', function(e) {
            const target = e.target.closest('button');
            if (!target || !window.omsManager) return;

            const draftId = parseInt(target.dataset.draftId);
            if (target.classList.contains('btn-restore-draft')) {
                window.omsManager.loadDraftById(draftId);
                bootstrap.Modal.getInstance(draftsModal).hide();
            } else if (target.classList.contains('btn-delete-draft')) {
                if (confirm('Supprimer ce brouillon ? Cette action est irréversible.')) {
                    window.omsManager.deleteDraftById(draftId);
                    loadAndDisplayOmsDrafts(); // Rafraîchir la liste
                }
            }
        });
    }

    function loadAndDisplayOmsDrafts() {
        if (!window.omsManager) return;

        const draftsList = document.getElementById('oms-drafts-list');
        const drafts = window.omsManager.getDrafts();

        draftsList.innerHTML = ''; // Vider la liste

        if (drafts.length > 0) {
            drafts.reverse().forEach(draft => { // Afficher les plus récents en premier
                const date = new Date(draft.timestamp).toLocaleString('fr-FR', { dateStyle: 'short', timeStyle: 'short' });
                const itemCount = draft.order_items.length;
                const customerName = window.omsManager.getCustomerNameById(draft.customer_id);

                const li = document.createElement('li');
                li.className = 'list-group-item d-flex justify-content-between align-items-center';
                li.innerHTML = `
                    <div>
                        <h6 class="mb-1">Brouillon du ${date}</h6>
                        <small class="text-muted">Client: ${customerName} | ${itemCount} article(s)</small>
                    </div>
                    <div class="btn-group btn-group-sm">
                        <button class="btn btn-outline-primary btn-restore-draft" data-draft-id="${draft.id}" title="Restaurer"><i class="fas fa-arrow-clockwise"></i></button>
                        <button class="btn btn-outline-danger btn-delete-draft" data-draft-id="${draft.id}" title="Supprimer"><i class="fas fa-trash"></i></button>
                    </div>
                `;
                draftsList.appendChild(li);
            });
        } else {
            draftsList.innerHTML = '<li class="list-group-item text-center text-muted">Aucun brouillon trouvé.</li>';
        }
    }

    // Optionnel: Sauvegarde automatique toutes les 60 secondes
    setInterval(function() {
        if (window.omsManager && window.omsManager.orderItems.length > 0) {
            console.log('Auto-saving OMS draft...');
            window.omsManager.saveOrderDraft(false); // Sauvegarde silencieuse
        }
    }, 60000);
});
</script>
@endpush