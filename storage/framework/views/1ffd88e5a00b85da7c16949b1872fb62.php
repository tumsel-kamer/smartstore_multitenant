<?php $__env->startSection('title', 'Nouvelle vente - POS'); ?>

<?php $__env->startSection('content'); ?>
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
                    <a href="<?php echo e(route('sales.index')); ?>" class="btn btn-secondary">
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
                    <form id="sale-form" method="POST" action="<?php echo e(route('sales.store')); ?>" 
                          data-search-url="<?php echo e(route('api.v1.sales.search-products')); ?>">
                        <?php echo csrf_field(); ?>
                        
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
                                        <button type="button" class="btn btn-outline-secondary" 
                                                id="backup-db-button"
                                                title="Sauvegarder la base de données">
                                            <i class="bi bi-database-down"></i>
                                        </button>
                                        <button type="button" class="btn btn-outline-secondary" 
                                                id="restore-db-button"
                                                title="Restaurer la base de données">
                                            <i class="bi bi-database-up"></i>
                                        </button>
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

                        <?php echo $__env->make('sales.partials.pos-form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        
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
                                        <a href="<?php echo e(route('sales.index')); ?>" class="btn btn-outline-secondary me-2">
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

<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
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
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<!-- Configuration JavaScript pour le POS -->
<script>
// Exposer les données des clients et produits pour JavaScript
window.customersData = <?php echo json_encode($customers ?? [], 15, 512) ?>;
window.productsData = <?php echo json_encode($productsData ?? [], 15, 512) ?>;

// Configuration POS
window.posConfig = {
    searchUrl: '<?php echo e(route("api.v1.sales.search-products")); ?>',
    taxRate: <?php echo e(config('app.tax_rate', 19.25) / 100); ?>,
    currency: 'FCFA',
    locale: 'fr-FR',
    strictStock: true,
    enableBarcode: true,
    autoSaveInterval: 30000, // 30 secondes
    maxSearchResults: 20
};

console.log('Configuration POS chargée:', {
    customers: window.customersData?.length || 0,
    products: window.productsData?.length || 0,
    config: window.posConfig
});
</script>

<!-- Chargement des scripts POS dans le bon ordre -->
<script src="<?php echo e(asset('js/pos/POSManager.js')); ?>"></script>

<!-- Script d'initialisation -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Indicateur pour éviter la sauvegarde auto lors de la soumission
    let isSubmitting = false;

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

    // Vérifier s'il y a un devis à charger depuis localStorage
    const pendingSaleData = localStorage.getItem('pendingSaleFromQuote');
    if (pendingSaleData) {
        try {
            const data = JSON.parse(pendingSaleData);
            if (window.posManager) {
                window.posManager.loadCartFromData(data);
            }
        } catch (e) {
            console.error("Erreur lors du parsing des données du devis:", e);
        } finally {
            localStorage.removeItem('pendingSaleFromQuote'); // Nettoyer après usage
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
            
            // Vérifier que la date de vente est bien présente
            const saleDateInput = document.getElementById('sale_date');
            if (!saleDateInput || !saleDateInput.value) {
                alert('Erreur : La date de vente est obligatoire.');
                e.preventDefault();
                return false;
            }
            
            console.log('Soumission du formulaire avec date de vente :', saleDateInput.value);
            
            // Préparer les données avant soumission
            if (window.posManager) {
                isSubmitting = true; // Empêcher la sauvegarde auto au déchargement
                window.posManager.prepareSaleData();
                
                // Vérification finale des données du formulaire
                const formData = new FormData(form);
                console.log('Données du formulaire avant soumission :');
                for (let [key, value] of formData.entries()) {
                    if (key.includes('sale_date') || key.includes('customer') || key.includes('payment')) {
                        console.log(`${key}: ${value}`);
                    }
                }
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
            } else if (target.classList.contains('btn-print-quote')) {
                if (window.posManager) {
                    printQuoteFromDraft(draftId);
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
                    const date = new Date(draft.timestamp).toLocaleString('fr-FR', { dateStyle: 'short', timeStyle: 'short' });
                    const itemCount = draft.items.reduce((sum, item) => sum + item.quantity, 0);
                    
                    // Utiliser la méthode du posManager pour obtenir le nom du client
                    const customerName = window.posManager ? 
                        window.posManager.getCustomerName(draft.customer_id) : 
                        'Vente anonyme';
                    
                    const totalAmount = draft.subtotal ? 
                        parseFloat(draft.subtotal).toLocaleString('fr-FR', { 
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        }) + ' FCFA' : 'N/A';

                    // Prévisualisation des articles (3 premiers)
                    const itemsPreview = draft.items.slice(0, 3).map(item => 
                        `<li><small>${item.quantity} x ${item.name}</small></li>`
                    ).join('');
                    const moreItemsCount = draft.items.length > 3 ? 
                        `<li><small>... et ${draft.items.length - 3} autre(s)</small></li>` : '';

                    const li = document.createElement('li');
                    li.className = 'list-group-item';
                    li.innerHTML = `
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="mb-1">Brouillon du ${date}</h6>
                                <p class="mb-1 text-muted">
                                    <strong>Client:</strong> ${customerName} | 
                                    <strong>Total:</strong> <span class="fw-bold text-success">${totalAmount}</span>
                                </p>
                                <ul class="list-unstyled mb-2" style="font-size: 0.85rem; color: #6c757d;">
                                    ${itemsPreview}
                                    ${moreItemsCount}
                                </ul>
                            </div>
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-outline-primary btn-restore-draft" data-draft-id="${draft.id}" title="Restaurer"><i class="bi bi-arrow-clockwise"></i></button>
                                <button class="btn btn-outline-secondary btn-print-quote" data-draft-id="${draft.id}" title="Imprimer Devis"><i class="bi bi-printer"></i></button>
                                <button class="btn btn-outline-danger btn-delete-draft" data-draft-id="${draft.id}" title="Supprimer"><i class="bi bi-trash"></i></button>
                            </div>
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

    async function printQuoteFromDraft(draftId) {
        try {
            const drafts = JSON.parse(localStorage.getItem('posDrafts') || '[]');
            const draftToPrint = drafts.find(d => d.id === draftId);

            if (!draftToPrint) {
                if (window.posManager) window.posManager.showNotification('Brouillon introuvable.', 'error');
                return;
            }

            const response = await fetch('<?php echo e(route("sales.generateQuote")); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                    'Accept': 'text/html'
                },
                body: JSON.stringify(draftToPrint)
            });

            if (response.ok) {
                const quoteHtml = await response.text();
                const printWindow = window.open('', '_blank');
                printWindow.document.write(quoteHtml);
                printWindow.document.close();
            } else {
                throw new Error('Erreur serveur lors de la génération du devis.');
            }
        } catch (error) {
            console.error('Erreur impression devis:', error);
            if (window.posManager) window.posManager.showNotification(error.message, 'error');
        }
    }

    // Sauvegarde automatique périodique (toutes les 30 secondes)
    setInterval(function() {
        if (!isSubmitting && window.posManager && window.posManager.saleItems.size > 0) {
            window.posManager.saveDraftPOS();
        }
    }, window.posConfig.autoSaveInterval);

    // Gestion de la sauvegarde de la base de données
    const backupButton = document.getElementById('backup-db-button');
    if (backupButton) {
        backupButton.addEventListener('click', async () => {
            if (window.electron && typeof window.electron.ipcRenderer !== 'undefined' && typeof window.electron.ipcRenderer.invoke === 'function') {
                try {
                    backupButton.disabled = true;
                    backupButton.innerHTML = '<i class="bi bi-hourglass-split"></i>';
                    
                    const result = await window.electron.ipcRenderer.invoke('backup-database');
                    
                    if (result.success) {
                        window.posManager.showNotification(result.message, 'success');
                    } else if (result.message !== 'Sauvegarde annulée par l\'utilisateur.') {
                        window.posManager.showNotification(result.message, 'error');
                    }
                } catch (error) {
                    window.posManager.showNotification(`Erreur de sauvegarde : ${error.message}`, 'error');
                } finally {
                    backupButton.disabled = false;
                    backupButton.innerHTML = '<i class="bi bi-database-down"></i>';
                }
            } else {
                alert("Cette fonctionnalité n'est disponible que dans l'application de bureau.");
            }
        });
    }

    // Gestion de la restauration de la base de données
    const restoreButton = document.getElementById('restore-db-button');
    if (restoreButton) {
        restoreButton.addEventListener('click', async () => {
            if (window.electron && typeof window.electron.ipcRenderer !== 'undefined' && typeof window.electron.ipcRenderer.invoke === 'function') {
                try {
                    restoreButton.disabled = true;
                    restoreButton.innerHTML = '<i class="bi bi-hourglass-split"></i>';
                    
                    const result = await window.electron.ipcRenderer.invoke('restore-database');

                    // Si la restauration est lancée, l'application va redémarrer.
                    // Si elle est annulée ou échoue, on réactive le bouton.
                    if (!result.success && result.message !== 'Restauration annulée.') {
                        window.posManager.showNotification(result.message, 'error');
                    }
                } catch (error) {
                    window.posManager.showNotification(`Erreur de restauration : ${error.message}`, 'error');
                } finally {
                    // On ne réactive le bouton que si l'opération a été annulée ou a échoué
                    restoreButton.disabled = false;
                    restoreButton.innerHTML = '<i class="bi bi-database-up"></i>';
                }
            } else {
                alert("Cette fonctionnalité n'est disponible que dans l'application de bureau.");
            }
        });
    }

    // Écouter les événements venant du menu principal
    if (window.electron && typeof window.electron.on === 'function') {
        window.electron.on('trigger-backup', () => {
            const backupBtn = document.getElementById('backup-db-button');
            if (backupBtn) backupBtn.click();
        });

        window.electron.on('trigger-restore', () => {
            const restoreBtn = document.getElementById('restore-db-button');
            if (restoreBtn) restoreBtn.click();
        });
    }

    // Nettoyage au déchargement de la page
    window.autoSaveDraft = function() {
        // Ne pas sauvegarder si le formulaire est en cours de soumission volontaire
        if (isSubmitting) {
            return;
        }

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
});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/sales/create.blade.php ENDPATH**/ ?>