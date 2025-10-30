<?php $__env->startSection('title', 'Produits les Plus Vendus'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 mb-0">
                <i class="fas fa-trophy me-2"></i>Produits les Plus Vendus
            </h1>
            <p class="text-muted mb-0">Analyse des performances de vente par produit</p>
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

    <!-- Period Selector -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-filter me-2"></i>Période d'Analyse</h5>
        </div>
        <div class="card-body">
            <form method="GET" action="<?php echo e(route('reports.products.bestsellers')); ?>" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="period" class="form-label">Période</label>
                    <select name="period" class="form-control" id="period">
                        <option value="7" <?php echo e($period == '7' ? 'selected' : ''); ?>>7 derniers jours</option>
                        <option value="30" <?php echo e($period == '30' ? 'selected' : ''); ?>>30 derniers jours</option>
                        <option value="90" <?php echo e($period == '90' ? 'selected' : ''); ?>>90 derniers jours</option>
                        <option value="365" <?php echo e($period == '365' ? 'selected' : ''); ?>>1 an</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search me-1"></i>Analyser
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Statistics -->
    <?php if($bestsellingProducts->isNotEmpty()): ?>
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card h-100 border-left-success">
                    <div class="card-body">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Chiffre d'Affaires Total</div>
                        <div class="h4 mb-0 font-weight-bold text-gray-800">
                            <?php echo e(number_format($bestsellingProducts->sum('total_revenue'), 2)); ?> FCFA
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card h-100 border-left-info">
                    <div class="card-body">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Unités Vendues</div>
                        <div class="h4 mb-0 font-weight-bold text-gray-800">
                            <?php echo e(number_format($bestsellingProducts->sum('total_sold'))); ?>

                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card h-100 border-left-warning">
                    <div class="card-body">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Produits Actifs</div>
                        <div class="h4 mb-0 font-weight-bold text-gray-800">
                            <?php echo e($bestsellingProducts->count()); ?>

                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card h-100 border-left-primary">
                    <div class="card-body">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Prix Moyen</div>
                        <div class="h4 mb-0 font-weight-bold text-gray-800">
                            <?php echo e(number_format($bestsellingProducts->avg('avg_unit_price'), 2)); ?> FCFA
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Best Sellers List -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-list-ol me-2"></i>Classement des Produits</h5>
        </div>
        <div class="card-body">
            <?php if($bestsellingProducts->isNotEmpty()): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th width="50">#</th>
                                <th>Produit</th>
                                <th>Code</th>
                                <th class="text-center">Quantité Vendue</th>
                                <th class="text-center">Chiffre d'Affaires</th>
                                <th class="text-center">Prix Unitaire Moyen</th>
                                <th class="text-center">Commandes</th>
                                <th class="text-center">Performance</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $maxSold = $bestsellingProducts->max('total_sold');
                                $maxRevenue = $bestsellingProducts->max('total_revenue');
                            ?>
                            <?php $__currentLoopData = $bestsellingProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td>
                                        <?php if($index < 3): ?>
                                            <span class="badge bg-<?php echo e($index == 0 ? 'warning' : ($index == 1 ? 'secondary' : 'dark')); ?> rounded-pill">
                                                <?php echo e($index + 1); ?>

                                            </span>
                                        <?php else: ?>
                                            <span class="text-muted"><?php echo e($index + 1); ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div>
                                            <strong><?php echo e($product->name); ?></strong>
                                            <?php if($index < 3): ?>
                                                <?php if($index == 0): ?>
                                                    <i class="fas fa-crown text-warning ms-1" title="Best seller"></i>
                                                <?php elseif($index == 1): ?>
                                                    <i class="fas fa-medal text-secondary ms-1" title="2ème place"></i>
                                                <?php else: ?>
                                                    <i class="fas fa-award text-dark ms-1" title="3ème place"></i>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <code><?php echo e($product->code ?: 'N/A'); ?></code>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-success fs-6"><?php echo e(number_format($product->total_sold)); ?></span>
                                        <small class="d-block text-muted">unités</small>
                                    </td>
                                    <td class="text-center">
                                        <strong class="text-success"><?php echo e(number_format($product->total_revenue, 2)); ?> FCFA</strong>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-info"><?php echo e(number_format($product->avg_unit_price, 2)); ?></span>
                                        <small class="d-block text-muted">FCFA</small>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-primary"><?php echo e($product->total_orders); ?></span>
                                        <small class="d-block text-muted">commandes</small>
                                    </td>
                                    <td class="text-center">
                                        <?php
                                            $quantityPercentage = $maxSold > 0 ? ($product->total_sold / $maxSold) * 100 : 0;
                                            $revenuePercentage = $maxRevenue > 0 ? ($product->total_revenue / $maxRevenue) * 100 : 0;
                                        ?>
                                        <div class="mb-1">
                                            <small class="text-muted">Quantité</small>
                                            <div class="progress" style="height: 8px;">
                                                <div class="progress-bar bg-success" style="width: <?php echo e($quantityPercentage); ?>%"></div>
                                            </div>
                                        </div>
                                        <div>
                                            <small class="text-muted">CA</small>
                                            <div class="progress" style="height: 8px;">
                                                <div class="progress-bar bg-warning" style="width: <?php echo e($revenuePercentage); ?>%"></div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="3">Total</th>
                                <th class="text-center"><?php echo e(number_format($bestsellingProducts->sum('total_sold'))); ?></th>
                                <th class="text-center"><?php echo e(number_format($bestsellingProducts->sum('total_revenue'), 2)); ?> FCFA</th>
                                <th class="text-center"><?php echo e(number_format($bestsellingProducts->avg('avg_unit_price'), 2)); ?> FCFA</th>
                                <th class="text-center"><?php echo e(number_format($bestsellingProducts->sum('total_orders'))); ?></th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Performance Chart -->
                <div class="mt-4">
                    <h6><i class="fas fa-chart-bar me-2"></i>Top 10 - Visualisation</h6>
                    <div style="height: 50vh; position: relative;">
                        <canvas id="bestSellersChart"></canvas>
                    </div>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Aucun produit vendu</h5>
                    <p class="text-muted">Aucun produit n'a été vendu durant la période sélectionnée</p>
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
    .border-left-primary { border-left: .25rem solid #4e73df !important; }
    .card-body .text-xs { font-size: .7rem; }
    .font-weight-bold { font-weight: 700 !important; }
    .text-gray-800 { color: #5a5c69 !important; }
    
    @media print {
        .btn, .card-header form, #bestSellersChart { display: none !important; }
        .card { border: none !important; box-shadow: none !important; }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<?php if($bestsellingProducts->isNotEmpty()): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('Script de Chart.js chargé');
    console.log('Chart.js disponible:', typeof Chart !== 'undefined');
    
    const canvas = document.getElementById('bestSellersChart');
    if (!canvas) {
        console.error('Canvas bestSellersChart non trouvé');
        return;
    }
    console.log('Canvas trouvé:', canvas);
    
    const ctx = canvas.getContext('2d');
    if (!ctx) {
        console.error('Impossible d\'obtenir le contexte 2D');
        return;
    }
    console.log('Contexte 2D obtenu');
    
    const top10Products = <?php echo json_encode($bestsellingProducts->take(10), 15, 512) ?>;
    console.log('Données produits:', top10Products);
    
    // Vérifier si on a des données
    if (!top10Products || top10Products.length === 0) {
        console.log('Aucune donnée de produits disponible');
        return;
    }
    
    try {
        const chart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: top10Products.map(product => product.name.length > 20 ? 
                    product.name.substring(0, 20) + '...' : product.name),
                datasets: [{
                    label: 'Quantité Vendue',
                    data: top10Products.map(product => parseInt(product.total_sold) || 0),
                    backgroundColor: 'rgba(28, 200, 138, 0.8)',
                    borderColor: 'rgba(28, 200, 138, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top'
                    },
                    title: {
                        display: true,
                        text: 'Top 10 Produits les Plus Vendus'
                    }
                },
                scales: {
                    x: {
                        display: true,
                        title: {
                            display: true,
                            text: 'Produits'
                        }
                    },
                    y: {
                        display: true,
                        position: 'left',
                        title: {
                            display: true,
                            text: 'Quantité'
                        },
                        beginAtZero: true
                    }
                }
            }
        });
        console.log('Graphique créé avec succès:', chart);
    } catch (error) {
        console.error('Erreur lors de la création du graphique:', error);
    }
});
</script>
<?php endif; ?>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/reports/products/bestsellers.blade.php ENDPATH**/ ?>