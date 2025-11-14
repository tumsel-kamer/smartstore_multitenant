

<?php $__env->startSection('title', 'Ajustements d\'inventaire'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid py-4">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">
                <i class="fas fa-boxes text-primary"></i> 
                Ajustements d'inventaire
            </h2>
            <p class="text-muted mb-0">
                Gérez les ajustements de stock de vos produits
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?php echo e(route('inventory-adjustments.reports')); ?>" class="btn btn-outline-info">
                <i class="fas fa-chart-bar"></i> Rapports
            </a>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('creer-ajustements-inventaire')): ?>
            <a href="<?php echo e(route('inventory-adjustments.create')); ?>" class="btn btn-primary">
                <i class="fas fa-plus"></i> Nouvel ajustement
            </a>
            <?php endif; ?>
        </div>
    </div>

    
    <?php if(session('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle"></i> <?php echo e(session('success')); ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle"></i> <?php echo e(session('error')); ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form action="<?php echo e(route('inventory-adjustments.index')); ?>" method="GET" id="filterForm">
                <div class="row g-3">
                    
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">
                            <i class="fas fa-search text-muted"></i> Recherche
                        </label>
                        <input type="text" name="search" class="form-control" 
                               placeholder="Référence, raison, notes..." 
                               value="<?php echo e(request('search')); ?>">
                    </div>

                    
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">
                            <i class="fas fa-flag text-muted"></i> Statut
                        </label>
                        <select name="status" class="form-select">
                            <option value="">Tous</option>
                            <option value="pending" <?php echo e(request('status') == 'pending' ? 'selected' : ''); ?>>
                                En attente
                            </option>
                            <option value="approved" <?php echo e(request('status') == 'approved' ? 'selected' : ''); ?>>
                                Approuvé
                            </option>
                            <option value="cancelled" <?php echo e(request('status') == 'cancelled' ? 'selected' : ''); ?>>
                                Annulé
                            </option>
                        </select>
                    </div>

                    
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">
                            <i class="fas fa-tags text-muted"></i> Type
                        </label>
                        <select name="type" class="form-select">
                            <option value="">Tous</option>
                            <option value="increase" <?php echo e(request('type') == 'increase' ? 'selected' : ''); ?>>
                                Augmentation
                            </option>
                            <option value="decrease" <?php echo e(request('type') == 'decrease' ? 'selected' : ''); ?>>
                                Diminution
                            </option>
                            <option value="correction" <?php echo e(request('type') == 'correction' ? 'selected' : ''); ?>>
                                Correction
                            </option>
                            <option value="loss" <?php echo e(request('type') == 'loss' ? 'selected' : ''); ?>>
                                Perte
                            </option>
                            <option value="damage" <?php echo e(request('type') == 'damage' ? 'selected' : ''); ?>>
                                Dommage
                            </option>
                            <option value="theft" <?php echo e(request('type') == 'theft' ? 'selected' : ''); ?>>
                                Vol
                            </option>
                            <option value="return" <?php echo e(request('type') == 'return' ? 'selected' : ''); ?>>
                                Retour
                            </option>
                            <option value="transfer" <?php echo e(request('type') == 'transfer' ? 'selected' : ''); ?>>
                                Transfert
                            </option>
                        </select>
                    </div>

                    
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">
                            <i class="fas fa-calendar-alt text-muted"></i> Du
                        </label>
                        <input type="date" name="date_from" class="form-control" 
                               value="<?php echo e(request('date_from')); ?>">
                    </div>

                    
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">
                            <i class="fas fa-calendar-check text-muted"></i> Au
                        </label>
                        <input type="date" name="date_to" class="form-control" 
                               value="<?php echo e(request('date_to')); ?>">
                    </div>
                </div>

                
                <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                    <div class="text-muted small">
                        <i class="fas fa-info-circle"></i>
                        <?php echo e($adjustments->total()); ?> résultat(s) trouvé(s)
                    </div>
                    <div class="d-flex gap-2">
                        <a href="<?php echo e(route('inventory-adjustments.index')); ?>" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-redo"></i> Réinitialiser
                        </a>
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="fas fa-filter"></i> Filtrer
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    
    <div class="card shadow-sm">
        <div class="card-body">
            <?php if($adjustments->isEmpty()): ?>
                <div class="text-center py-5">
                    <i class="fas fa-box-open fa-4x text-muted mb-3"></i>
                    <h5 class="text-muted">Aucun ajustement d'inventaire trouvé</h5>
                    <p class="text-muted mb-4">
                        Créez votre premier ajustement pour commencer à gérer votre stock
                    </p>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('creer-ajustements-inventaire')): ?>
                    <a href="<?php echo e(route('inventory-adjustments.create')); ?>" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Créer un ajustement
                    </a>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>
                                    <a href="<?php echo e(route('inventory-adjustments.index', array_merge(request()->all(), ['sort_by' => 'reference', 'sort_order' => request('sort_order') == 'asc' ? 'desc' : 'asc']))); ?>" 
                                       class="text-decoration-none text-dark">
                                        Référence 
                                        <?php if(request('sort_by') == 'reference'): ?>
                                            <i class="fas fa-sort-<?php echo e(request('sort_order') == 'asc' ? 'up' : 'down'); ?>"></i>
                                        <?php endif; ?>
                                    </a>
                                </th>
                                <th>Type</th>
                                <th>Raison</th>
                                <th>Statut</th>
                                <th>
                                    <a href="<?php echo e(route('inventory-adjustments.index', array_merge(request()->all(), ['sort_by' => 'created_at', 'sort_order' => request('sort_order') == 'asc' ? 'desc' : 'asc']))); ?>" 
                                       class="text-decoration-none text-dark">
                                        Date 
                                        <?php if(request('sort_by') == 'created_at' || !request('sort_by')): ?>
                                            <i class="fas fa-sort-<?php echo e(request('sort_order') == 'desc' || !request('sort_order') ? 'down' : 'up'); ?>"></i>
                                        <?php endif; ?>
                                    </a>
                                </th>
                                <th>Créé par</th>
                                <th class="text-center">Produits</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $adjustments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $adjustment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td>
                                    <strong class="text-primary"><?php echo e($adjustment->reference); ?></strong>
                                </td>
                                <td>
                                    <?php
                                        $typeIcons = [
                                            'increase' => ['icon' => 'arrow-up', 'color' => 'success'],
                                            'decrease' => ['icon' => 'arrow-down', 'color' => 'danger'],
                                            'correction' => ['icon' => 'edit', 'color' => 'warning'],
                                            'loss' => ['icon' => 'minus-circle', 'color' => 'danger'],
                                            'damage' => ['icon' => 'exclamation-triangle', 'color' => 'warning'],
                                            'theft' => ['icon' => 'user-secret', 'color' => 'danger'],
                                            'return' => ['icon' => 'undo', 'color' => 'info'],
                                            'transfer' => ['icon' => 'exchange-alt', 'color' => 'primary'],
                                        ];
                                        $type = $typeIcons[$adjustment->type] ?? ['icon' => 'question', 'color' => 'secondary'];
                                    ?>
                                    <span class="badge bg-<?php echo e($type['color']); ?>">
                                        <i class="fas fa-<?php echo e($type['icon']); ?>"></i>
                                        <?php echo e($adjustment->type_label); ?>

                                    </span>
                                </td>
                                <td>
                                    <div class="text-truncate" style="max-width: 200px;" title="<?php echo e($adjustment->reason); ?>">
                                        <?php echo e($adjustment->reason); ?>

                                    </div>
                                </td>
                                <td>
                                    <?php
                                        $statusColors = [
                                            'pending' => 'warning',
                                            'approved' => 'success',
                                            'cancelled' => 'danger'
                                        ];
                                        $color = $statusColors[$adjustment->status] ?? 'secondary';
                                    ?>
                                    <span class="badge bg-<?php echo e($color); ?>">
                                        <?php echo e($adjustment->status_label); ?>

                                    </span>
                                </td>
                                <td>
                                    <small class="text-muted">
                                        <?php echo e($adjustment->created_at->format('d/m/Y')); ?>

                                        <br>
                                        <?php echo e($adjustment->created_at->format('H:i')); ?>

                                    </small>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-2">
                                            <i class="fas fa-user text-primary"></i>
                                        </div>
                                        <div>
                                            <small class="fw-semibold d-block">
                                                <?php echo e($adjustment->user->name ?? 'N/A'); ?>

                                            </small>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-info">
                                        <?php echo e($adjustment->items->count()); ?>

                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="btn-group" role="group">
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('voir-ajustements-inventaire')): ?>
                                        <a href="<?php echo e(route('inventory-adjustments.show', $adjustment)); ?>" 
                                           class="btn btn-sm btn-outline-primary" 
                                           title="Voir les détails">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <?php endif; ?>

                                        <?php if($adjustment->status === 'pending'): ?>
                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('modifier-ajustements-inventaire')): ?>
                                            <a href="<?php echo e(route('inventory-adjustments.edit', $adjustment)); ?>" 
                                               class="btn btn-sm btn-outline-warning" 
                                               title="Modifier">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <?php endif; ?>

                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('approuver-ajustements-inventaire')): ?>
                                            <form action="<?php echo e(route('inventory-adjustments.approve', $adjustment)); ?>" 
                                                  method="POST" 
                                                  class="d-inline"
                                                  onsubmit="return confirm('Confirmer l\'approbation de cet ajustement ?')">
                                                <?php echo csrf_field(); ?>
                                                <button type="submit" class="btn btn-sm btn-outline-success" title="Approuver">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                            <?php endif; ?>

                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('supprimer-ajustements-inventaire')): ?>
                                            <form action="<?php echo e(route('inventory-adjustments.destroy', $adjustment)); ?>" 
                                                  method="POST" 
                                                  class="d-inline"
                                                  onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet ajustement ?')">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>

                
                <div class="d-flex justify-content-between align-items-center mt-4">
                    <div class="text-muted small">
                        Affichage de <?php echo e($adjustments->firstItem()); ?> à <?php echo e($adjustments->lastItem()); ?> 
                        sur <?php echo e($adjustments->total()); ?> résultats
                    </div>
                    <div>
                        <?php echo e($adjustments->links()); ?>

                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.avatar-sm {
    width: 32px;
    height: 32px;
}

.table-hover tbody tr:hover {
    background-color: rgba(0, 123, 255, 0.05);
    cursor: pointer;
}

.badge {
    padding: 0.35rem 0.65rem;
    font-weight: 500;
}
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/inventory-adjustments/index.blade.php ENDPATH**/ ?>