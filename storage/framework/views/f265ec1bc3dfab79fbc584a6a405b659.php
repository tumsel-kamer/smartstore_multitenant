

<?php $__env->startSection('title', 'Liste des devis'); ?>

<?php $__env->startSection('content'); ?>
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h2 mb-0">
            <i class="fas fa-file-alt"></i> 
            <span id="page-title">Devis</span>
        </h1>
        <div class="d-flex gap-3 align-items-center">
            <!-- Toggle Devis/Proforma -->
            <div class="form-check form-switch m-0">
                <input class="form-check-input" type="checkbox" id="documentTypeFilter" role="switch" style="cursor: pointer; width: 50px; height: 24px;">
                <label class="form-check-label ms-2" for="documentTypeFilter" id="filter-label" style="cursor: pointer; user-select: none; font-size: 0.95rem;">
                    Afficher les Proformas
                </label>
            </div>
            
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('creer-devis')): ?>
            <!-- Bouton avec menu déroulant -->
            <div class="btn-group">
                <a href="<?php echo e(route('quotes.create')); ?>" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Nouveau devis
                </a>
                <button type="button" class="btn btn-primary dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="visually-hidden">Toggle Dropdown</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <a class="dropdown-item" href="<?php echo e(route('quotes.create')); ?>">
                            <i class="fas fa-file-invoice me-2"></i> Créer un Devis
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="<?php echo e(route('quotes.create')); ?>?type=proforma">
                            <i class="fas fa-file-alt me-2"></i> Créer une Proforma
                        </a>
                    </li>
                </ul>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Filtres -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title mb-0">
                <i class="fas fa-filter"></i> Filtres
            </h5>
        </div>
        <div class="card-body">
            <form method="GET" action="<?php echo e(route('quotes.index')); ?>" id="filter-form">
                <!-- Champ caché pour le type de document -->
                <input type="hidden" name="document_type" id="document_type_input" value="<?php echo e(request('document_type', 'devis')); ?>">
                
                <div class="row">
                    <div class="col-md-3">
                        <label for="status" class="form-label">Statut</label>
                        <select name="status" id="status" class="form-select">
                            <option value="">Tous les statuts</option>
                            <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($key); ?>" <?php echo e(request('status') === $key ? 'selected' : ''); ?>>
                                    <?php echo e($value); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="customer_id" class="form-label">Client</label>
                        <select name="customer_id" id="customer_id" class="form-select">
                            <option value="">Tous les clients</option>
                            <?php $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($customer->id); ?>" <?php echo e(request('customer_id') == $customer->id ? 'selected' : ''); ?>>
                                    <?php echo e($customer->name); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="date_from" class="form-label">Du</label>
                        <input type="date" name="date_from" id="date_from" class="form-control" value="<?php echo e(request('date_from')); ?>">
                    </div>
                    <div class="col-md-2">
                        <label for="date_to" class="form-label">Au</label>
                        <input type="date" name="date_to" id="date_to" class="form-control" value="<?php echo e(request('date_to')); ?>">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <div class="btn-group w-100">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i> Filtrer
                            </button>
                            <a href="<?php echo e(route('quotes.index')); ?>" class="btn btn-outline-secondary">
                                <i class="fas fa-times"></i>
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="row mt-3">
                    <div class="col-md-12">
                        <input type="text" name="search" class="form-control" placeholder="Rechercher par numéro de devis ou nom du client..." value="<?php echo e(request('search')); ?>">
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Statistiques rapides -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body text-center">
                    <h3><?php echo e($quotes->where('status', 'pending')->count()); ?></h3>
                    <p class="mb-0">En attente</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <h3><?php echo e($quotes->where('status', 'approved')->count()); ?></h3>
                    <p class="mb-0">Approuvés</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body text-center">
                    <h3><?php echo e($quotes->where('status', 'converted')->count()); ?></h3>
                    <p class="mb-0">Convertis</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white">
                <div class="card-body text-center">
                    <h3><?php echo e($quotes->where('status', 'expired')->count()); ?></h3>
                    <p class="mb-0">Expirés</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des devis -->
    <div class="card">
        <div class="card-body">
            <?php if($quotes->count() > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Numéro</th>
                                <th>Type</th>
                                <th>Client</th>
                                <th>Date</th>
                                <th>Validité</th>
                                <th>Statut</th>
                                <th>Montant</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $quotes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $quote): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="quote-row" data-document-type="<?php echo e($quote->document_type ?? 'devis'); ?>">
                                <td>
                                    <strong><?php echo e($quote->quote_number); ?></strong>
                                </td>
                                <td>
                                    <?php if(isset($quote->document_type) && $quote->document_type === 'proforma'): ?>
                                        <span class="badge bg-info">Proforma</span>
                                    <?php else: ?>
                                        <span class="badge bg-primary">Devis</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($quote->customer): ?>
                                        <?php echo e($quote->customer->name); ?>

                                    <?php else: ?>
                                        <span class="text-muted">Client anonyme</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo e($quote->quote_date->format('d/m/Y')); ?></td>
                                <td>
                                    <?php if($quote->valid_until): ?>
                                        <?php echo e($quote->valid_until->format('d/m/Y')); ?>

                                        <?php if($quote->isExpired()): ?>
                                            <small class="text-danger d-block">(Expiré)</small>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="text-muted">Non définie</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php switch($quote->status):
                                        case ('pending'): ?>
                                            <span class="badge bg-warning">En attente</span>
                                            <?php break; ?>
                                        <?php case ('approved'): ?>
                                            <span class="badge bg-success">Approuvé</span>
                                            <?php break; ?>
                                        <?php case ('rejected'): ?>
                                            <span class="badge bg-danger">Rejeté</span>
                                            <?php break; ?>
                                        <?php case ('expired'): ?>
                                            <span class="badge bg-secondary">Expiré</span>
                                            <?php break; ?>
                                        <?php case ('converted'): ?>
                                            <span class="badge bg-info">Converti</span>
                                            <?php break; ?>
                                    <?php endswitch; ?>
                                </td>
                                <td>
                                    <strong><?php echo e(number_format($quote->total_amount, 0, ',', ' ')); ?> FCFA</strong>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?php echo e(route('quotes.show', $quote)); ?>" class="btn btn-outline-info" title="Voir">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="<?php echo e(route('quotes.print', $quote)); ?>" class="btn btn-outline-secondary" title="Imprimer" target="_blank">
                                            <i class="fas fa-print"></i>
                                        </a>
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update', $quote)): ?>
                                        <?php if($quote->status === 'pending'): ?>
                                            <a href="<?php echo e(route('quotes.edit', $quote)); ?>" class="btn btn-outline-warning" title="Modifier">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        <?php endif; ?>
                                        <?php endif; ?>
                                        <?php if($quote->status === 'pending'): ?>
                                            <button type="button" class="btn btn-outline-success" onclick="convertToSale(<?php echo e($quote->id); ?>)" title="Convertir en vente">
                                                <i class="fas fa-exchange-alt"></i>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    <?php echo e($quotes->links()); ?>

                </div>
            <?php else: ?>
                <div class="text-center py-4">
                    <i class="fas fa-file-alt fa-3x text-muted mb-3"></i>
                    <h5>Aucun devis trouvé</h5>
                    <p class="text-muted">
                        <?php if(request()->anyFilled(['status', 'customer_id', 'date_from', 'date_to', 'search'])): ?>
                            Aucun devis ne correspond aux critères de recherche.
                        <?php else: ?>
                            Vous n'avez encore créé aucun devis.
                        <?php endif; ?>
                    </p>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('creer-devis')): ?>
                    <a href="<?php echo e(route('quotes.create')); ?>" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Créer votre premier devis
                    </a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal de confirmation de conversion -->
<div class="modal fade" id="convertModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Convertir en vente</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Êtes-vous sûr de vouloir convertir ce devis en vente ?</p>
                <div class="mb-3">
                    <label for="payment_method" class="form-label">Mode de paiement</label>
                    <select id="payment_method" class="form-select">
                        <option value="cash">Espèces</option>
                        <option value="card">Carte bancaire</option>
                        <option value="mobile_money">Mobile Money</option>
                        <option value="check">Chèque</option>
                        <option value="bank_transfer">Virement bancaire</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-primary" id="confirmConvert">Convertir</button>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
let currentQuoteId = null;

// Gestion du toggle Devis/Proforma
document.addEventListener('DOMContentLoaded', function() {
    const toggle = document.getElementById('documentTypeFilter');
    const pageTitle = document.getElementById('page-title');
    const filterLabel = document.getElementById('filter-label');
    const documentTypeInput = document.getElementById('document_type_input');
    
    // Vérifier l'état initial depuis l'URL
    const urlParams = new URLSearchParams(window.location.search);
    const currentType = urlParams.get('document_type') || 'devis';
    
    if (currentType === 'proforma') {
        toggle.checked = true;
        pageTitle.textContent = 'Factures Proforma';
        filterLabel.textContent = 'Afficher les Devis';
    }
    
    // Gestionnaire de changement du toggle
    toggle.addEventListener('change', function() {
        if (this.checked) {
            pageTitle.textContent = 'Factures Proforma';
            filterLabel.textContent = 'Afficher les Devis';
            documentTypeInput.value = 'proforma';
        } else {
            pageTitle.textContent = 'Devis';
            filterLabel.textContent = 'Afficher les Proformas';
            documentTypeInput.value = 'devis';
        }
        
        // Soumettre automatiquement le formulaire de filtrage
        document.getElementById('filter-form').submit();
    });
});

function convertToSale(quoteId) {
    currentQuoteId = quoteId;
    const modal = new bootstrap.Modal(document.getElementById('convertModal'));
    modal.show();
}

document.getElementById('confirmConvert').addEventListener('click', function() {
    if (!currentQuoteId) return;
    
    const paymentMethod = document.getElementById('payment_method').value;
    
    fetch(`/quotes/${currentQuoteId}/convert-to-sale`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
        },
        body: JSON.stringify({
            payment_method: paymentMethod
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Devis converti en vente avec succès!');
            window.location.reload();
        } else {
            alert('Erreur: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('Une erreur est survenue lors de la conversion.');
    });
    
    bootstrap.Modal.getInstance(document.getElementById('convertModal')).hide();
});
</script>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('styles'); ?>
<style>
#documentTypeFilter {
    width: 50px;
    height: 24px;
    cursor: pointer;
}

#documentTypeFilter:checked {
    background-color: #0dcaf0 !important;
    border-color: #0dcaf0 !important;
}

#filter-label {
    cursor: pointer;
    user-select: none;
    white-space: nowrap;
    font-weight: 500;
}

.quote-row {
    transition: all 0.3s ease;
}
</style>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/quotes/index.blade.php ENDPATH**/ ?>