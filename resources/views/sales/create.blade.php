@extends('layouts.app')

@section('title', 'Nouvelle vente - POS')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <!-- En-tête avec indicateur POS -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h2 mb-0">
                        <i class="bi bi-shop"></i> Point de Vente (POS)
                    </h1>
                    <small class="text-muted">Vente directe - Validation stock stricte</small>
                </div>
                <div>
                    <span class="badge bg-success me-2">
                        <i class="bi bi-wifi"></i> En ligne
                    </span>
                    <a href="{{ route('sales.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Retour
                    </a>
                </div>
            </div>

            <!-- Zone de raccourcis POS -->
            <div class="alert alert-info mb-3">
                <div class="row">
                    <div class="col-md-6">
                        <strong><i class="bi bi-keyboard"></i> Raccourcis rapides :</strong>
                    </div>
                    <div class="col-md-6">
                        <small>
                            <span class="keyboard-shortcut">F4</span> Recherche | 
                            <span class="keyboard-shortcut">F3</span> Nouveau | 
                            <span class="keyboard-shortcut">F12</span> Finaliser
                        </small>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <form id="sale-form" method="POST" action="{{ route('sales.store') }}" 
                          data-search-url="{{ route('sales.search-products') }}">
                        @csrf
                        
                        <!-- Zone de recherche de produits optimisée POS -->
                        <div id="product-search-container" class="mb-4" style="position: relative;">
                            <div class="row">
                                <div class="col-md-8">
                                    <label for="product-search" class="form-label">
                                        <i class="bi bi-search"></i> Recherche rapide produit
                                    </label>
                                    <input type="text" id="product-search" class="form-control form-control-lg" 
                                           placeholder="Scannez un code-barres ou tapez un nom..." 
                                           autocomplete="off">
                                    
                                    <!-- Conteneur pour les résultats de recherche -->
                                    <div id="product-search-results" class="product-search-results d-none"></div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Actions rapides</label>
                                    <div class="btn-group w-100">
                                        <button type="button" class="btn btn-outline-primary" 
                                                onclick="if(window.posManager) window.posManager.saveDraftPOS()"
                                                title="Sauvegarder le brouillon">
                                            <i class="bi bi-save"></i>
                                        </button>
                                        <button type="button" class="btn btn-outline-secondary" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#draftsModal"
                                                title="Voir les brouillons">
                                            <i class="bi bi-archive"></i>
                                        </button>
                                        <button type="button" class="btn btn-outline-danger" 
                                                onclick="if(window.posManager) window.posManager.clearAllItemsPOS()"
                                                title="Vider le panier">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                        <button type="button" class="btn btn-success" 
                                                onclick="if(window.posManager) window.posManager.finalizeSale()"
                                                title="Finaliser la vente">
                                            <i class="bi bi-check-circle"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @include('sales.partials.pos-form')
                        
                        <!-- Boutons d'action POS -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <button type="button" class="btn btn-outline-info" 
                                                onclick="if(window.posManager) window.posManager.saveDraftPOS()">
                                            <i class="bi bi-save"></i> Brouillon
                                        </button>
                                    </div>
                                    <div>
                                        <a href="{{ route('sales.index') }}" class="btn btn-outline-secondary me-2">
                                            Annuler
                                        </a>
                                        <button type="submit" class="btn btn-primary btn-lg">
                                            <i class="bi bi-cash-coin"></i> Finaliser vente
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal pour les brouillons -->
<div class="modal fade" id="draftsModal" tabindex="-1" aria-labelledby="draftsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="draftsModalLabel">
                    <i class="bi bi-archive"></i> Brouillons Sauvegardés
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted small">Voici les 5 derniers brouillons. Restaurer un brouillon remplacera le panier actuel.</p>
                <ul class="list-group" id="drafts-list">
                    <!-- Les brouillons seront insérés ici par JavaScript -->
                    <li class="list-group-item text-center text-muted" id="no-drafts-message">Aucun brouillon trouvé.</li>
                </ul>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Fermer
                </button>
            </div>
        </div>
    </div>
</div>
<!-- Container pour les notifications -->
<div id="notifications-container"></div>

@endsection

@push('styles')
<style>
/* Styles pour les notifications POS */
#notifications-container {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 9999;
    max-width: 400px;
}

/* Animation pour les nouvelles notifications */
@keyframes slideInRight {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

#notifications-container .alert {
    animation: slideInRight 0.3s ease-out;
    margin-bottom: 10px;
}

/* Styles pour les raccourcis clavier */
.keyboard-shortcut {
    background: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 3px;
    padding: 2px 6px;
    font-family: monospace;
    font-size: 0.85em;
    color: #495057;
}

/* Style pour la zone de recherche active */
#product-search:focus + #product-search-results {
    border-color: #86b7fe;
}

/* Indicateur de loading pour la recherche */
.search-loading {
    padding: 10px 15px;
    text-align: center;
    color: #6c757d;
}

.search-loading i {
    animation: spin 1s linear infinite;
}

@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}
</style>
@endpush

@push('scripts')
<!-- Configuration JavaScript pour le POS -->
<script>
// Configuration des produits pour le POS - formatage correct des données
window.productsData = @json($formData['productsData'] ?? []);

// Configuration POS
window.posConfig = {
    searchUrl: '{{ route("sales.search-products") }}',
    taxRate: {{ config('app.tax_rate', 19.25) / 100 }},
    currency: 'FCFA',
    locale: 'fr-FR',
    strictStock: true,
    enableBarcode: true,
    autoSaveInterval: 30000, // 30 secondes
    maxSearchResults: 20
};

console.log('Configuration POS chargée:', {
    products: window.productsData?.length || 0,
    config: window.posConfig
});
</script>

<!-- Chargement des scripts POS dans le bon ordre -->
<script src="{{ asset('js/pos/POSManager.js') }}"></script>

<!-- Script d'initialisation -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM chargé, vérification initialisation POS...');
    
    // Vérifier si POSManager est disponible
    if (typeof POSManager === 'undefined') {
        console.error('POSManager non trouvé! Vérifiez le chargement du script.');
        return;
    }
    
    // Initialiser le POS si pas déjà fait
    if (!window.posManager) {
        try {
            window.posManager = new POSManager();
            console.log('POSManager initialisé avec succès');
        } catch (error) {
            console.error('Erreur initialisation POSManager:', error);
        }
    }
    
    // Fonctions utilitaires globales pour compatibilité avec l'HTML
    window.saveDraft = function() {
        if (window.posManager) window.posManager.saveDraftPOS();
    };
    
    window.clearCart = function() {
        if (window.posManager) window.posManager.clearAllItemsPOS();
    };
    
    window.finalizeSale = function() {
        if (window.posManager) window.posManager.finalizeSale();
    };
    
    // Gestionnaire de soumission du formulaire
    const form = document.getElementById('sale-form');
    if (form) {
        form.addEventListener('submit', function(e) {
            if (window.posManager && !window.posManager.validateSale()) {
                e.preventDefault();
                return false;
            }
            
            // Préparer les données avant soumission
            if (window.posManager) {
                window.posManager.prepareSaleData();
                // Nettoyer TOUS les brouillons après une soumission réussie
                localStorage.removeItem('posDrafts');
                // Retirer le listener pour éviter la sauvegarde auto au rechargement
                window.removeEventListener('beforeunload', window.autoSaveDraft);
            }
        });
    }
    
    // Gestion de la modale des brouillons
    const draftsModal = document.getElementById('draftsModal');
    if (draftsModal) {
        draftsModal.addEventListener('show.bs.modal', loadAndShowDrafts);

        // Délégation d'événements pour les boutons dans la modale
        document.getElementById('drafts-list').addEventListener('click', function(e) {
            const target = e.target.closest('button');
            if (!target) return;

            const draftId = parseInt(target.dataset.draftId);
            if (target.classList.contains('btn-restore-draft')) {
                if (window.posManager) {
                    window.posManager.loadDraftById(draftId);
                    const modal = bootstrap.Modal.getInstance(draftsModal);
                    modal.hide();
                }
            } else if (target.classList.contains('btn-delete-draft')) {
                if (window.posManager) {
                    window.posManager.deleteDraftById(draftId);
                    // Mettre à jour l'affichage de la modale sans la fermer
                    loadAndShowDrafts();
                }
            }
        });
    }

    function loadAndShowDrafts() {
        const draftsList = document.getElementById('drafts-list');
        const noDraftsMessage = document.getElementById('no-drafts-message');
        
        try {
            const drafts = JSON.parse(localStorage.getItem('posDrafts') || '[]');
            draftsList.innerHTML = ''; // Vider la liste

            if (drafts.length > 0) {
                noDraftsMessage.style.display = 'none';
                drafts.reverse().forEach(draft => { // Afficher le plus récent en premier
                    const date = new Date(draft.timestamp).toLocaleString('fr-FR');
                    const itemCount = draft.items.reduce((sum, item) => sum + item.quantity, 0);
                    const customerName = window.posManager.customers.get(parseInt(draft.customer_id))?.name || 'Vente anonyme';

                    const li = document.createElement('li');
                    li.className = 'list-group-item d-flex justify-content-between align-items-center';
                    li.innerHTML = `
                        <div>
                            <strong>${date}</strong><br>
                            <small class="text-muted">${itemCount} article(s) - ${customerName}</small>
                        </div>
                        <div class="btn-group btn-group-sm">
                            <button class="btn btn-outline-primary btn-restore-draft" data-draft-id="${draft.id}">Restaurer</button>
                            <button class="btn btn-outline-danger btn-delete-draft" data-draft-id="${draft.id}">Supprimer</button>
                        </div>
                    `;
                    draftsList.appendChild(li);
                });
            } else {
                draftsList.appendChild(noDraftsMessage);
                noDraftsMessage.style.display = 'block';
            }
        } catch (error) {
            console.error('Erreur chargement brouillons:', error);
            noDraftsMessage.textContent = 'Erreur lors du chargement des brouillons.';
            noDraftsMessage.style.display = 'block';
        }
    }
});


// Nettoyage au déchargement de la page
window.autoSaveDraft = function() {
    // Sauvegarder automatiquement si des items sont présents
    if (window.posManager && window.posManager.saleItems.size > 0) {
        window.posManager.saveDraftPOS();
    }
};
window.addEventListener('beforeunload', window.autoSaveDraft);

// Gestion des erreurs JavaScript globales
window.addEventListener('error', function(e) {
    console.error('Erreur JavaScript POS:', e.error);
    
    // Notification utilisateur pour les erreurs critiques
    if (window.posManager) {
        window.posManager.showNotification('Une erreur est survenue. Rechargez la page si nécessaire.', 'error');
    }
});
</script>
@endpush