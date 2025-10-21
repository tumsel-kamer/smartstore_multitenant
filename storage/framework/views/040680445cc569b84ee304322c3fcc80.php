

<?php $__env->startSection('title', 'Rapport des Ventes Quotidiennes'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 mb-0">
                <i class="fas fa-calendar-day me-2"></i>Rapport des Ventes Quotidiennes
            </h1>
            <p class="text-muted mb-0">Analyse détaillée des ventes du <?php echo e(Carbon\Carbon::parse($date)->format('d/m/Y')); ?></p>
        </div>
        <div>
            <a href="<?php echo e(route('reports.index')); ?>" class="btn btn-outline-secondary me-2">
                <i class="fas fa-arrow-left me-1"></i>Retour
            </a>
            <button onclick="window.print()" class="btn btn-outline-primary">
                <i class="fas fa-print me-1"></i>Imprimer
            </button>
        </div>
    </div>

    <!-- Date Selector -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-calendar me-2"></i>Sélectionner une Date</h5>
        </div>
        <div class="card-body">
            <form method="GET" action="<?php echo e(route('reports.sales.daily')); ?>" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="date" class="form-label">Date</label>
                    <input type="date" class="form-control" id="date" name="date" value="<?php echo e($date); ?>" max="<?php echo e(now()->format('Y-m-d')); ?>">
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search me-1"></i>Afficher
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Statistics -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card h-100 border-left-success">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Chiffre d'Affaires</div>
                    <div class="h4 mb-0 font-weight-bold text-gray-800"><?php echo e(number_format($summary['total_sales'], 2)); ?> FCFA</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 border-left-info">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Nombre de Ventes</div>
                    <div class="h4 mb-0 font-weight-bold text-gray-800"><?php echo e($summary['total_transactions']); ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 border-left-warning">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Panier Moyen</div>
                    <div class="h4 mb-0 font-weight-bold text-gray-800"><?php echo e(number_format($summary['average_sale'], 2)); ?> FCFA</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sales Details -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-list me-2"></i>Détail des Ventes</h5>
        </div>
        <div class="card-body">
            <?php if($dailySales->isNotEmpty()): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Référence</th>
                                <th>Heure</th>
                                <th>Client</th>
                                <th>Articles</th>
                                <th>Montant</th>
                                <th>Mode de Paiement</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $dailySales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sale): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td>
                                        <a href="<?php echo e(route('sales.show', $sale)); ?>" class="text-decoration-none">
                                            <?php echo e($sale->reference); ?>

                                        </a>
                                    </td>
                                    <td><?php echo e($sale->created_at->format('H:i')); ?></td>
                                    <td><?php echo e($sale->customer->display_name ?? 'Client au comptant'); ?></td>
                                    <td>
                                        <span class="badge bg-secondary"><?php echo e($sale->items->count()); ?> articles</span>
                                        <small class="d-block text-muted"><?php echo e($sale->items->sum('quantity')); ?> unités</small>
                                    </td>
                                    <td>
                                        <strong class="text-success"><?php echo e(number_format($sale->total_amount, 2)); ?> FCFA</strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-info"><?php echo e(ucfirst($sale->payment_method)); ?></span>
                                    </td>
                                    <td>
                                        <a href="<?php echo e(route('sales.show', $sale)); ?>" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="4">Total</th>
                                <th><?php echo e(number_format($summary['total_sales'], 2)); ?> FCFA</th>
                                <th colspan="2"></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Aucune vente enregistrée</h5>
                    <p class="text-muted">Aucune vente n'a été effectuée le <?php echo e(Carbon\Carbon::parse($date)->format('d/m/Y')); ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php $__env->startPush('styles'); ?>
<style>
    .border-left-success { border-left: .25rem solid #1cc88a !important; }
    .border-left-info { border-left: .25rem solid #36b9cc !important; }
    .border-left-warning { border-left: .25rem solid #f6c23e !important; }
    .card-body .text-xs { font-size: .7rem; }
    .font-weight-bold { font-weight: 700 !important; }
    .text-gray-800 { color: #5a5c69 !important; }
    
    @media print {
        .btn, .card-header { display: none !important; }
        .card { border: none !important; box-shadow: none !important; }
    }
</style>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/reports/sales/daily.blade.php ENDPATH**/ ?>