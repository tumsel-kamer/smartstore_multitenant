<?php $__env->startSection('title', 'Point de Vente - Historique'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="bi bi-shop"></i> Point de Vente (POS)
            </h1>
            <small class="text-muted">Historique des ventes directes</small>
        </div>
        <div>
            <a href="<?php echo e(route('sales.create')); ?>" class="btn btn-success">
                <i class="bi bi-plus-circle"></i> Nouvelle vente
            </a>
        </div>
    </div>

    <!-- Statistiques rapides POS -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Ventes aujourd'hui
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?php echo e(format_currency($todaySales ?? 0)); ?>

                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-cash-coin fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Transactions du jour
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?php echo e($todayTransactions ?? 0); ?>

                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-receipt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Panier moyen
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?php echo e(format_currency($averageBasket ?? 0)); ?>

                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-basket fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Ventes du mois
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?php echo e(format_currency($monthlySales ?? 0)); ?>

                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-calendar-month fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtres rapides POS -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <div class="row align-items-center">
                <div class="col">
                    <h6 class="m-0 font-weight-bold text-primary">Filtres rapides</h6>
                </div>
                <div class="col-auto">
                    <button class="btn btn-sm btn-outline-primary" onclick="resetFilters()">
                        <i class="bi bi-arrow-clockwise"></i> Reset
                    </button>
                </div>
            </div>
        </div>
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Période</label>
                    <select name="period" class="form-select form-select-sm">
                        <option value="">Toutes</option>
                        <option value="today" <?php echo e(request('period') == 'today' ? 'selected' : ''); ?>>Aujourd'hui</option>
                        <option value="yesterday" <?php echo e(request('period') == 'yesterday' ? 'selected' : ''); ?>>Hier</option>
                        <option value="week" <?php echo e(request('period') == 'week' ? 'selected' : ''); ?>>Cette semaine</option>
                        <option value="month" <?php echo e(request('period') == 'month' ? 'selected' : ''); ?>>Ce mois</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Paiement</label>
                    <select name="payment_method" class="form-select form-select-sm">
                        <option value="">Tous</option>
                        <option value="cash" <?php echo e(request('payment_method') == 'cash' ? 'selected' : ''); ?>>Espèces</option>
                        <option value="card" <?php echo e(request('payment_method') == 'card' ? 'selected' : ''); ?>>Carte</option>
                        <option value="check" <?php echo e(request('payment_method') == 'check' ? 'selected' : ''); ?>>Chèque</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Client</label>
                    <select name="customer_id" class="form-select form-select-sm">
                        <option value="">Tous</option>
                        <option value="anonymous" <?php echo e(request('customer_id') == 'anonymous' ? 'selected' : ''); ?>>Ventes anonymes</option>
                        <?php $__currentLoopData = $customers ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($customer->id); ?>" <?php echo e(request('customer_id') == $customer->id ? 'selected' : ''); ?>>
                                <?php echo e($customer->name); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Montant min.</label>
                    <input type="number" name="min_amount" class="form-control form-control-sm" 
                           value="<?php echo e(request('min_amount')); ?>" step="0.01">
                </div>
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-primary btn-sm d-block w-100">
                        <i class="bi bi-funnel"></i> Filtrer
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Table des ventes POS -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="bi bi-list"></i> Historique des ventes 
                    <?php if(request()->hasAny(['period', 'payment_method', 'customer_id', 'min_amount'])): ?>
                        <span class="badge bg-info"><?php echo e($filteredCount ?? $sales->total()); ?> résultats filtrés</span>
                    <?php else: ?>
                        <span class="text-muted">(<?php echo e($sales->total()); ?> résultats)</span>
                    <?php endif; ?>
                </h6>
                <?php if(request()->hasAny(['period', 'payment_method', 'customer_id', 'min_amount'])): ?>
                    <div class="text-end">
                        <small class="text-muted">Total filtré:</small><br>
                        <strong class="text-success h5"><?php echo e(format_currency($filteredTotal ?? 0)); ?></strong>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="dataTable" width="100%">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Date</th>
                            <th>Client</th>
                            <th>Articles</th>
                            <th class="text-end">Montant</th>
                            <th>Paiement</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $sales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sale): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td>
                                    <strong>#<?php echo e(str_pad($sale->id, 6, '0', STR_PAD_LEFT)); ?></strong>
                                </td>
                                <td>
                                    <?php echo e($sale->created_at->format('d/m/Y H:i')); ?>

                                    <br>
                                    <small class="text-muted"><?php echo e($sale->created_at->diffForHumans()); ?></small>
                                </td>
                                <td>
                                    <?php if($sale->customer): ?>
                                        <strong><?php echo e($sale->customer->name); ?></strong>
                                        <br>
                                        <small class="text-muted"><?php echo e($sale->customer->email); ?></small>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Vente anonyme</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-info"><?php echo e($sale->items_count); ?> articles</span>
                                    <br>
                                    <small class="text-muted"><?php echo e($sale->total_quantity); ?> unités</small>
                                </td>
                                <td class="text-end">
                                    <strong class="text-success"><?php echo e(format_currency($sale->total_amount)); ?></strong>
                                    <?php if($sale->tax_amount > 0): ?>
                                        <br>
                                        <small class="text-muted">dont TVA: <?php echo e(format_currency($sale->tax_amount)); ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php switch($sale->payment_method):
                                        case ('cash'): ?>
                                            <span class="badge bg-success">
                                                <i class="bi bi-cash-coin"></i> Espèces
                                            </span>
                                            <?php break; ?>
                                        <?php case ('card'): ?>
                                            <span class="badge bg-primary">
                                                <i class="bi bi-credit-card"></i> Carte
                                            </span>
                                            <?php break; ?>
                                        <?php case ('check'): ?>
                                            <span class="badge bg-warning">
                                                <i class="bi bi-file-earmark-text"></i> Chèque
                                            </span>
                                            <?php break; ?>
                                        <?php default: ?>
                                            <span class="badge bg-secondary"><?php echo e($sale->payment_method); ?></span>
                                    <?php endswitch; ?>
                                </td>
                                <td>
                                    <?php switch($sale->status):
                                        case ('completed'): ?>
                                            <span class="badge bg-success">
                                                <i class="bi bi-check-circle"></i> Finalisée
                                            </span>
                                            <?php break; ?>
                                        <?php case ('cancelled'): ?>
                                            <span class="badge bg-danger">
                                                <i class="bi bi-x-circle"></i> Annulée
                                            </span>
                                            <?php break; ?>
                                        <?php case ('refunded'): ?>
                                            <span class="badge bg-warning">
                                                <i class="bi bi-arrow-return-left"></i> Remboursée
                                            </span>
                                            <?php break; ?>
                                        <?php default: ?>
                                            <span class="badge bg-secondary"><?php echo e($sale->status); ?></span>
                                    <?php endswitch; ?>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="<?php echo e(route('sales.show', $sale)); ?>" class="btn btn-outline-info" title="Détails">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="<?php echo e(route('sales.receipt', $sale)); ?>" class="btn btn-outline-primary" 
                                        title="Ticket" target="_blank">
                                            <i class="bi bi-printer"></i>
                                        </a>
                                        <?php if($sale->status == 'completed' && $sale->can_be_refunded): ?>
                                            <button class="btn btn-outline-warning" title="Rembourser"
                                                    onclick="confirmRefund(<?php echo e($sale->id); ?>)">
                                                <i class="bi bi-arrow-return-left"></i>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </td>   
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <i class="bi bi-basket text-muted" style="font-size: 2rem;"></i>
                                    <p class="text-muted mt-2">Aucune vente trouvée</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                    
                    <!-- Ligne de total (seulement si des filtres sont appliqués et qu'il y a des résultats) -->
                    <?php if($sales->count() > 0 && request()->hasAny(['period', 'payment_method', 'customer_id', 'min_amount'])): ?>
                        <tfoot class="table-secondary">
                            <tr class="fw-bold">
                                <td colspan="4" class="text-end">
                                    <strong>Total des ventes filtrées (<?php echo e($filteredCount); ?> ventes) :</strong>
                                </td>
                                <td class="text-end">
                                    <strong class="text-success fs-5"><?php echo e(format_currency($filteredTotal ?? 0)); ?></strong>
                                </td>
                                <td colspan="3"></td>
                            </tr>
                        </tfoot>
                    <?php endif; ?>
                </table>
            </div>

            <!-- Pagination avec informations améliorées -->
            <?php if($sales->hasPages() || $sales->total() > 0): ?>
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div>
                        <small class="text-muted">
                            Affichage de <?php echo e($sales->firstItem() ?? 0); ?> à <?php echo e($sales->lastItem() ?? 0); ?> sur <?php echo e($sales->total()); ?> résultats
                            <?php if(request()->hasAny(['period', 'payment_method', 'customer_id', 'min_amount'])): ?>
                                <br>
                                <span class="badge bg-light text-dark">
                                    Total filtré: <?php echo e(format_currency($filteredTotal ?? 0)); ?> 
                                    (<?php echo e($filteredCount ?? 0); ?> ventes)
                                </span>
                            <?php endif; ?>
                        </small>
                    </div>
                    <div>
                        <?php echo e($sales->links()); ?>

                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
function resetFilters() {
    window.location.href = "<?php echo e(route('sales.index')); ?>";
}

function confirmRefund(saleId) {
    if (confirm('Êtes-vous sûr de vouloir rembourser cette vente ?')) {
        // Action de remboursement
        fetch(`/sales/${saleId}/refund`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            }
        }).then(response => {
            if (response.ok) {
                location.reload();
            } else {
                alert('Erreur lors du remboursement');
            }
        });
    }
}
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/sales/index.blade.php ENDPATH**/ ?>