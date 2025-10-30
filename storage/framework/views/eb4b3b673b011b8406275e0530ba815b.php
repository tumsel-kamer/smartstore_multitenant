

<?php $__env->startSection('title', 'Gestion des Créances'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="bi bi-wallet2"></i> Gestion des Créances
            </h1>
            <small class="text-muted">Suivi des créances clients</small>
        </div>
        <div>
            <a href="<?php echo e(route('receivables.create')); ?>" class="btn btn-success">
                <i class="bi bi-plus-circle"></i> Nouvelle créance
            </a>
        </div>
    </div>

    <!-- Statistiques rapides -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Créances en attente
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?php echo e(format_currency($pendingAmount ?? 0)); ?>

                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-hourglass-split fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Créances en retard
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?php echo e(format_currency($overdueAmount ?? 0)); ?>

                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-exclamation-triangle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Créances payées
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?php echo e(format_currency($paidAmount ?? 0)); ?>

                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-check-circle fa-2x text-gray-300"></i>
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
                                Total créances
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?php echo e($totalReceivables ?? 0); ?>

                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-receipt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtres rapides -->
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
                    <label class="form-label">Statut</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">Tous</option>
                        <option value="pending" <?php echo e(request('status') == 'pending' ? 'selected' : ''); ?>>En attente</option>
                        <option value="partial" <?php echo e(request('status') == 'partial' ? 'selected' : ''); ?>>Partiellement payé</option>
                        <option value="paid" <?php echo e(request('status') == 'paid' ? 'selected' : ''); ?>>Payé</option>
                        <option value="overdue" <?php echo e(request('status') == 'overdue' ? 'selected' : ''); ?>>En retard</option>
                        <option value="cancelled" <?php echo e(request('status') == 'cancelled' ? 'selected' : ''); ?>>Annulé</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Client</label>
                    <select name="customer_id" class="form-select form-select-sm">
                        <option value="">Tous</option>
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
                    <label class="form-label">Montant max.</label>
                    <input type="number" name="max_amount" class="form-control form-control-sm" 
                           value="<?php echo e(request('max_amount')); ?>" step="0.01">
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

    <!-- Table des créances -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="bi bi-list"></i> Liste des créances
                    <?php if(request()->hasAny(['status', 'customer_id', 'min_amount', 'max_amount'])): ?>
                        <span class="badge bg-info"><?php echo e($filteredCount ?? $receivables->total()); ?> résultats filtrés</span>
                    <?php else: ?>
                        <span class="text-muted">(<?php echo e($receivables->total()); ?> résultats)</span>
                    <?php endif; ?>
                </h6>
                <?php if(request()->hasAny(['status', 'customer_id', 'min_amount', 'max_amount'])): ?>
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
                            <th>Référence</th>
                            <th>Date émission</th>
                            <th>Client</th>
                            <th class="text-end">Montant total</th>
                            <th class="text-end">Payé</th>
                            <th class="text-end">Reste</th>
                            <th>Échéance</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $receivables; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $receivable): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td>
                                    <strong><?php echo e($receivable->reference); ?></strong>
                                </td>
                                <td>
                                    <?php echo e($receivable->issue_date->format('d/m/Y')); ?>

                                    <br>
                                    <small class="text-muted"><?php echo e($receivable->issue_date->diffForHumans()); ?></small>
                                </td>
                                <td>
                                    <strong><?php echo e($receivable->customer->name); ?></strong>
                                    <?php if($receivable->customer->email): ?>
                                        <br>
                                        <small class="text-muted"><?php echo e($receivable->customer->email); ?></small>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end">
                                    <strong><?php echo e(format_currency($receivable->total_amount)); ?></strong>
                                </td>
                                <td class="text-end">
                                    <span class="text-success"><?php echo e(format_currency($receivable->paid_amount)); ?></span>
                                </td>
                                <td class="text-end">
                                    <strong class="text-danger"><?php echo e(format_currency($receivable->remaining_amount)); ?></strong>
                                </td>
                                <td>
                                    <?php echo e($receivable->due_date->format('d/m/Y')); ?>

                                    <?php if($receivable->isOverdue()): ?>
                                        <br>
                                        <small class="text-danger"><?php echo e($receivable->days_overdue); ?> jours de retard</small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php switch($receivable->status):
                                        case ('pending'): ?>
                                            <span class="badge bg-warning">
                                                <i class="bi bi-hourglass-split"></i> En attente
                                            </span>
                                            <?php break; ?>
                                        <?php case ('partial'): ?>
                                            <span class="badge bg-info">
                                                <i class="bi bi-pie-chart"></i> Partiel
                                            </span>
                                            <?php break; ?>
                                        <?php case ('paid'): ?>
                                            <span class="badge bg-success">
                                                <i class="bi bi-check-circle"></i> Payé
                                            </span>
                                            <?php break; ?>
                                        <?php case ('overdue'): ?>
                                            <span class="badge bg-danger">
                                                <i class="bi bi-exclamation-triangle"></i> En retard
                                            </span>
                                            <?php break; ?>
                                        <?php case ('cancelled'): ?>
                                            <span class="badge bg-secondary">
                                                <i class="bi bi-x-circle"></i> Annulé
                                            </span>
                                            <?php break; ?>
                                        <?php default: ?>
                                            <span class="badge bg-secondary"><?php echo e($receivable->status); ?></span>
                                    <?php endswitch; ?>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="<?php echo e(route('receivables.show', $receivable)); ?>" class="btn btn-outline-info" title="Détails">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <?php if($receivable->status !== 'paid' && $receivable->status !== 'cancelled'): ?>
                                            <a href="<?php echo e(route('receivables.edit', $receivable)); ?>" class="btn btn-outline-primary" title="Modifier">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <?php if($receivable->isOverdue()): ?>
                                                <form action="<?php echo e(route('receivables.sendReminder', $receivable)); ?>" 
                                                      method="POST" class="d-inline">
                                                    <?php echo csrf_field(); ?>
                                                    <button type="submit" class="btn btn-outline-warning" 
                                                            title="Envoyer une relance"
                                                            onclick="return confirm('Envoyer une relance à <?php echo e($receivable->customer->name); ?> ?')">
                                                        <i class="bi bi-envelope"></i>
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="9" class="text-center py-4">
                                    <i class="bi bi-inbox text-muted" style="font-size: 2rem;"></i>
                                    <p class="text-muted mt-2">Aucune créance trouvée</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                    
                    <!-- Ligne de total (seulement si des filtres sont appliqués et qu'il y a des résultats) -->
                    <?php if($receivables->count() > 0 && request()->hasAny(['status', 'customer_id', 'min_amount', 'max_amount'])): ?>
                        <tfoot class="table-secondary">
                            <tr class="fw-bold">
                                <td colspan="3" class="text-end">
                                    <strong>Total des créances filtrées (<?php echo e($filteredCount); ?> créances) :</strong>
                                </td>
                                <td class="text-end">
                                    <strong class="text-primary fs-5"><?php echo e(format_currency($filteredTotal ?? 0)); ?></strong>
                                </td>
                                <td class="text-end">
                                    <strong class="text-success fs-5"><?php echo e(format_currency($filteredPaid ?? 0)); ?></strong>
                                </td>
                                <td class="text-end">
                                    <strong class="text-danger fs-5"><?php echo e(format_currency($filteredRemaining ?? 0)); ?></strong>
                                </td>
                                <td colspan="3"></td>
                            </tr>
                        </tfoot>
                    <?php endif; ?>
                </table>
            </div>

            <!-- Pagination avec informations améliorées -->
            <?php if($receivables->hasPages() || $receivables->total() > 0): ?>
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div>
                        <small class="text-muted">
                            Affichage de <?php echo e($receivables->firstItem() ?? 0); ?> à <?php echo e($receivables->lastItem() ?? 0); ?> sur <?php echo e($receivables->total()); ?> résultats
                            <?php if(request()->hasAny(['status', 'customer_id', 'min_amount', 'max_amount'])): ?>
                                <br>
                                <span class="badge bg-light text-dark">
                                    Total filtré: <?php echo e(format_currency($filteredTotal ?? 0)); ?> 
                                    (<?php echo e($filteredCount ?? 0); ?> créances)
                                </span>
                            <?php endif; ?>
                        </small>
                    </div>
                    <div>
                        <?php echo e($receivables->links()); ?>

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
    window.location.href = "<?php echo e(route('receivables.index')); ?>";
}
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/receivables/index.blade.php ENDPATH**/ ?>