

<?php $__env->startSection('title', 'Retours de Commandes'); ?>
<?php $__env->startPush('styles'); ?>
<style>
    .stats-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: white;
        padding: 1.5rem;
        border-radius: 0.5rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        border-left: 4px solid #3B82F6;
    }

    .stat-card.warning { border-left-color: #F59E0B; }
    .stat-card.danger { border-left-color: #EF4444; }
    .stat-card.success { border-left-color: #10B981; }

    .stat-label {
        color: #6B7280;
        font-size: 0.875rem;
        margin-bottom: 0.5rem;
    }

    .stat-value {
        font-size: 2rem;
        font-weight: 700;
        color: #1F2937;
    }

    .status-badge {
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .status-pending { background-color: #FEF3C7; color: #92400E; }
    .status-approved { background-color: #D1FAE5; color: #065F46; }
    .status-rejected { background-color: #FEE2E2; color: #991B1B; }
</style>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('content'); ?>
<div class="container-fluid py-4">
    <!-- En-tête -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">📦 Retours de Commandes</h1>
            <p class="text-muted mb-0">Gestion des retours de produits commandés</p>
        </div>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('gerer-retours')): ?>
        <a href="<?php echo e(route('orders-returns.create-global')); ?>" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Nouveau Retour
        </a>
        <?php endif; ?>
    </div>
<!-- Messages Flash -->
<?php if(session('success')): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="fas fa-check-circle me-2"></i><?php echo e(session('success')); ?>

    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<?php if(session('error')): ?>
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i class="fas fa-exclamation-circle me-2"></i><?php echo e(session('error')); ?>

    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<!-- Statistiques -->
<div class="stats-container">
    <div class="stat-card warning">
        <div class="stat-label">Retours en Attente</div>
        <div class="stat-value"><?php echo e($stats['total_pending'] ?? 0); ?></div>
    </div>
    <div class="stat-card success">
        <div class="stat-label">Retours Approuvés</div>
        <div class="stat-value"><?php echo e($stats['total_approved'] ?? 0); ?></div>
    </div>
    <div class="stat-card danger">
        <div class="stat-label">Retours Rejetés</div>
        <div class="stat-value"><?php echo e($stats['total_rejected'] ?? 0); ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Quantité Totale</div>
        <div class="stat-value"><?php echo e($stats['total_quantity'] ?? 0); ?></div>
    </div>
</div>

<!-- Barre de filtres -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="<?php echo e(route('orders-returns.index')); ?>" class="row g-3">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                    <input type="text" name="search" class="form-control" 
                           placeholder="Rechercher par N° commande, client..." 
                           value="<?php echo e(request('search')); ?>">
                </div>
            </div>

            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">Tous les statuts</option>
                    <option value="pending" <?php echo e(request('status') == 'pending' ? 'selected' : ''); ?>>En Attente</option>
                    <option value="approved" <?php echo e(request('status') == 'approved' ? 'selected' : ''); ?>>Approuvé</option>
                    <option value="rejected" <?php echo e(request('status') == 'rejected' ? 'selected' : ''); ?>>Rejeté</option>
                </select>
            </div>

            <div class="col-md-2">
                <select name="reason" class="form-select">
                    <option value="">Toutes les raisons</option>
                    <option value="defective" <?php echo e(request('reason') == 'defective' ? 'selected' : ''); ?>>Défectueux</option>
                    <option value="wrong_item" <?php echo e(request('reason') == 'wrong_item' ? 'selected' : ''); ?>>Mauvais produit</option>
                    <option value="damaged" <?php echo e(request('reason') == 'damaged' ? 'selected' : ''); ?>>Endommagé</option>
                    <option value="customer_change_mind" <?php echo e(request('reason') == 'customer_change_mind' ? 'selected' : ''); ?>>Changement d'avis</option>
                </select>
            </div>

            <div class="col-md-2">
                <input type="date" name="date_from" class="form-control" 
                       value="<?php echo e(request('date_from')); ?>" placeholder="Date début">
            </div>

            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-filter me-2"></i>Filtrer
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Tableau des retours -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>N° Retour</th>
                        <th>N° Commande</th>
                        <th>Client</th>
                        <th>Produit</th>
                        <th>Quantité</th>
                        <th>Date</th>
                        <th>Raison</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $returns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $return): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><strong>#<?php echo e($return->id); ?></strong></td>
                        <td>
                            <a href="<?php echo e(route('orders.show', $return->order_id)); ?>" class="text-decoration-none">
                                CMD-<?php echo e(str_pad($return->order_id, 4, '0', STR_PAD_LEFT)); ?>

                            </a>
                        </td>
                        <td><?php echo e($return->order->customer->name ?? 'N/A'); ?></td>
                        <td><?php echo e($return->product->name ?? 'N/A'); ?></td>
                        <td><span class="badge bg-info"><?php echo e($return->quantity_returned); ?></span></td>
                        <td><?php echo e($return->created_at->format('d/m/Y H:i')); ?></td>
                        <td>
                            <span class="badge <?php echo e($return->reason_badge_class ?? 'bg-secondary'); ?>">
                                <?php echo e($return->formatted_reason ?? 'N/A'); ?>

                            </span>
                        </td>
                        <td>
                            <span class="status-badge status-<?php echo e($return->status); ?>">
                                <?php echo e(ucfirst($return->status)); ?>

                            </span>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('voir-commandes')): ?>
                                <a href="<?php echo e(route('orders-returns.show', $return->id)); ?>" 
                                   class="btn btn-info" title="Voir">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <?php endif; ?>

                                <?php if($return->status === 'pending'): ?>
                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('gerer-retours')): ?>
                                    <form method="POST" action="<?php echo e(route('orders-returns.update-status', $return->id)); ?>" class="d-inline">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('PATCH'); ?>
                                        <input type="hidden" name="status" value="approved">
                                        <button type="submit" class="btn btn-success" title="Approuver"
                                                onclick="return confirm('Approuver ce retour ? Le stock sera mis à jour.')">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>
                                    <form method="POST" action="<?php echo e(route('orders-returns.update-status', $return->id)); ?>" class="d-inline">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('PATCH'); ?>
                                        <input type="hidden" name="status" value="rejected">
                                        <button type="submit" class="btn btn-danger" title="Rejeter"
                                                onclick="return confirm('Rejeter ce retour ?')">
                                            <i class="fas fa-times"></i>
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
                            <i class="fas fa-inbox fa-3x text-muted mb-3 d-block"></i>
                            <p class="text-muted mb-0">Aucun retour de commande trouvé</p>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if($returns->hasPages()): ?>
        <div class="d-flex justify-content-center mt-4">
            <?php echo e($returns->links()); ?>

        </div>
        <?php endif; ?>
    </div>
</div>
</div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('scripts'); ?>
<script>
// Rafraîchir les stats via API toutes les 30 secondes
function refreshStats() {
    fetch('/api/v1/order-returns/statistics')
        .then(response => response.json())
        .then(data => {
            console.log('Stats rafraîchies:', data);
        })
        .catch(error => console.error('Erreur:', error));
}

setInterval(refreshStats, 30000);
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/orders-returns/index_all.blade.php ENDPATH**/ ?>