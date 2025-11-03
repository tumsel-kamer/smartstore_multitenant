

<?php $__env->startSection('title', 'Tableau de Bord des Rapports'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 mb-0"><i class="fas fa-chart-bar me-2"></i>Tableau de Bord des Rapports</h1>
            <p class="text-muted mb-0">Analyse globale de votre activité pour la période sélectionnée.</p>
        </div>
        <div>
            <div class="btn-group">
                <button type="button" class="btn btn-outline-success dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="fas fa-download me-1"></i>Exporter
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="<?php echo e(route('reports.export.pdf', ['start_date' => $startDate->format('Y-m-d'), 'end_date' => $endDate->format('Y-m-d')])); ?>">
                        <i class="fas fa-file-pdf me-2 text-danger"></i>PDF
                    </a></li>
                    <li><a class="dropdown-item" href="<?php echo e(route('reports.export.excel', ['start_date' => $startDate->format('Y-m-d'), 'end_date' => $endDate->format('Y-m-d')])); ?>">
                        <i class="fas fa-file-excel me-2 text-success"></i>Excel
                    </a></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Date Range Filter -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-filter me-2"></i>Filtrer par Période
            </h5>
        </div>
        <div class="card-body">
            <form method="GET" action="<?php echo e(route('reports.index')); ?>" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="start_date" class="form-label">Date de début</label>
                    <input type="date" class="form-control" id="start_date" name="start_date" value="<?php echo e($startDate->format('Y-m-d')); ?>">
                </div>
                <div class="col-md-4">
                    <label for="end_date" class="form-label">Date de fin</label>
                    <input type="date" class="form-control" id="end_date" name="end_date" value="<?php echo e($endDate->format('Y-m-d')); ?>">
                </div>
                <div class="col-md-4 d-flex flex-column">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search me-1"></i>Appliquer la sélection
                    </button>
                    <div class="btn-group w-100 mt-2">
                        <a href="<?php echo e(route('reports.index', ['start_date' => now()->subDays(6)->format('Y-m-d'), 'end_date' => now()->format('Y-m-d')])); ?>" class="btn btn-outline-secondary btn-sm">
                            7 jours
                        </a>
                        <a href="<?php echo e(route('reports.index')); ?>" class="btn btn-secondary btn-sm">
                            30 jours
                        </a>
                        <a href="<?php echo e(route('reports.index', ['start_date' => now()->startOfMonth()->format('Y-m-d'), 'end_date' => now()->endOfMonth()->format('Y-m-d')])); ?>" class="btn btn-outline-secondary btn-sm">
                            Mois
                        </a>
                        <a href="<?php echo e(route('reports.index', ['start_date' => now()->startOfYear()->format('Y-m-d'), 'end_date' => now()->endOfYear()->format('Y-m-d')])); ?>" class="btn btn-outline-secondary btn-sm">
                            Année
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <?php if (isset($component)) { $__componentOriginal3972620f8d1da845bd9346adbd8242d8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3972620f8d1da845bd9346adbd8242d8 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.report-stat-card','data' => ['title' => 'Ventes','color' => 'primary','icon' => 'fa-shopping-cart','amount' => $stats['sales']['total_amount'] ?? 0,'count' => $stats['sales']['total_transactions'] ?? 0,'countLabel' => 'transactions']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('report-stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Ventes','color' => 'primary','icon' => 'fa-shopping-cart','amount' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($stats['sales']['total_amount'] ?? 0),'count' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($stats['sales']['total_transactions'] ?? 0),'countLabel' => 'transactions']); ?>
            <small class="text-muted d-block mt-1">
                Moyenne: <?php echo e(number_format($stats['sales']['average_sale'] ?? 0, 2)); ?> FCFA/vente
            </small>
            <small class="text-info d-block">
                Aujourd'hui: <?php echo e(number_format($stats['sales']['today_amount'] ?? 0, 2)); ?> FCFA 
                (<?php echo e($stats['sales']['today_transactions']); ?> ventes)
            </small>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3972620f8d1da845bd9346adbd8242d8)): ?>
<?php $attributes = $__attributesOriginal3972620f8d1da845bd9346adbd8242d8; ?>
<?php unset($__attributesOriginal3972620f8d1da845bd9346adbd8242d8); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3972620f8d1da845bd9346adbd8242d8)): ?>
<?php $component = $__componentOriginal3972620f8d1da845bd9346adbd8242d8; ?>
<?php unset($__componentOriginal3972620f8d1da845bd9346adbd8242d8); ?>
<?php endif; ?>

        <?php if (isset($component)) { $__componentOriginal3972620f8d1da845bd9346adbd8242d8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3972620f8d1da845bd9346adbd8242d8 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.report-stat-card','data' => ['title' => 'Dépenses','color' => 'danger','icon' => 'fa-receipt','amount' => $stats['expenses']['total_amount'],'count' => $stats['expenses']['total_transactions'],'countLabel' => 'dépenses']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('report-stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Dépenses','color' => 'danger','icon' => 'fa-receipt','amount' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($stats['expenses']['total_amount']),'count' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($stats['expenses']['total_transactions']),'countLabel' => 'dépenses']); ?>
            <small class="text-muted d-block mt-1">
                Moyenne: <?php echo e(number_format($stats['expenses']['average_expense'] ?? 0, 2)); ?> FCFA/dépense
            </small>
            <small class="text-danger d-block">
                Aujourd'hui: <?php echo e(number_format($stats['expenses']['today_amount'] ?? 0, 2)); ?> FCFA
            </small>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3972620f8d1da845bd9346adbd8242d8)): ?>
<?php $attributes = $__attributesOriginal3972620f8d1da845bd9346adbd8242d8; ?>
<?php unset($__attributesOriginal3972620f8d1da845bd9346adbd8242d8); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3972620f8d1da845bd9346adbd8242d8)): ?>
<?php $component = $__componentOriginal3972620f8d1da845bd9346adbd8242d8; ?>
<?php unset($__componentOriginal3972620f8d1da845bd9346adbd8242d8); ?>
<?php endif; ?>

        <?php if (isset($component)) { $__componentOriginal3972620f8d1da845bd9346adbd8242d8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3972620f8d1da845bd9346adbd8242d8 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.report-stat-card','data' => ['title' => 'Retours','color' => 'warning','icon' => 'fa-undo','amount' => $stats['returns']['total_returns_amount'],'count' => $stats['returns']['sale_returns_count'] + $stats['returns']['order_returns_count'],'countLabel' => 'retours']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('report-stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Retours','color' => 'warning','icon' => 'fa-undo','amount' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($stats['returns']['total_returns_amount']),'count' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($stats['returns']['sale_returns_count'] + $stats['returns']['order_returns_count']),'countLabel' => 'retours']); ?>
            <small class="text-muted d-block mt-1">
                Ventes: <?php echo e($stats['returns']['sale_returns_count']); ?> retours
            </small>
            <small class="text-muted d-block">
                Commandes: <?php echo e($stats['returns']['order_returns_count']); ?> retours
            </small>
            <?php if($stats['sales']['total_amount'] > 0): ?>
                <?php
                    $returnRate = (($stats['returns']['total_returns_amount']) / $stats['sales']['total_amount']) * 100;
                ?>
                <small class="text-warning d-block">Taux: <?php echo e(number_format($returnRate, 1)); ?>%</small>
            <?php endif; ?>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3972620f8d1da845bd9346adbd8242d8)): ?>
<?php $attributes = $__attributesOriginal3972620f8d1da845bd9346adbd8242d8; ?>
<?php unset($__attributesOriginal3972620f8d1da845bd9346adbd8242d8); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3972620f8d1da845bd9346adbd8242d8)): ?>
<?php $component = $__componentOriginal3972620f8d1da845bd9346adbd8242d8; ?>
<?php unset($__componentOriginal3972620f8d1da845bd9346adbd8242d8); ?>
<?php endif; ?>

        <?php if (isset($component)) { $__componentOriginal3972620f8d1da845bd9346adbd8242d8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3972620f8d1da845bd9346adbd8242d8 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.report-stat-card','data' => ['title' => 'Versements Bancaires','color' => 'info','icon' => 'fa-university','amount' => $stats['banking']['total_deposits'],'count' => $stats['banking']['total_deposit_transactions'],'countLabel' => 'versements']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('report-stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Versements Bancaires','color' => 'info','icon' => 'fa-university','amount' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($stats['banking']['total_deposits']),'count' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($stats['banking']['total_deposit_transactions']),'countLabel' => 'versements']); ?>
            <small class="text-muted d-block mt-1">
                Confirmés: <?php echo e(number_format($stats['banking']['confirmed_deposits'] ?? 0, 2)); ?> FCFA
            </small>
            <small class="text-warning d-block">
                En attente: <?php echo e(number_format($stats['banking']['pending_deposits'] ?? 0, 2)); ?> FCFA
            </small>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3972620f8d1da845bd9346adbd8242d8)): ?>
<?php $attributes = $__attributesOriginal3972620f8d1da845bd9346adbd8242d8; ?>
<?php unset($__attributesOriginal3972620f8d1da845bd9346adbd8242d8); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3972620f8d1da845bd9346adbd8242d8)): ?>
<?php $component = $__componentOriginal3972620f8d1da845bd9346adbd8242d8; ?>
<?php unset($__componentOriginal3972620f8d1da845bd9346adbd8242d8); ?>
<?php endif; ?>
    </div>

    <!-- Available Reports -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-folder-open me-2"></i>Rapports Détaillés Disponibles</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <?php $__currentLoopData = $availableReports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $categoryName => $reports): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="col-lg-4 col-md-6 mb-4">
                                <h6 class="text-uppercase text-muted mb-3">
                                    <?php switch($categoryName):
                                        case ('sales'): ?>
                                            <i class="fas fa-shopping-cart me-2"></i>Ventes
                                            <?php break; ?>
                                        <?php case ('products'): ?>
                                            <i class="fas fa-box me-2"></i>Produits
                                            <?php break; ?>
                                        <?php case ('customers'): ?>
                                            <i class="fas fa-users me-2"></i>Clients
                                            <?php break; ?>
                                        <?php case ('financial'): ?>
                                            <i class="fas fa-coins me-2"></i>Financier
                                            <?php break; ?>
                                        <?php case ('expenses'): ?>
                                            <i class="fas fa-receipt me-2"></i>Dépenses
                                            <?php break; ?>
                                        <?php default: ?>
                                            <?php echo e(ucfirst($categoryName)); ?>

                                    <?php endswitch; ?>
                                </h6>
                                <div class="list-group">
                                    <?php $__currentLoopData = $reports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php if(empty($report['permission']) || auth()->user()->can($report['permission'])): ?>
                                            <a href="<?php echo e(route($report['route'])); ?>" class="list-group-item list-group-item-action d-flex align-items-start border-0 rounded mb-2 shadow-sm">
                                                <div class="me-3">
                                                    <div class="rounded-circle bg-<?php echo e($report['color']); ?> text-white d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                        <i class="fas <?php echo e($report['icon']); ?>"></i>
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <div class="fw-bold text-<?php echo e($report['color']); ?>"><?php echo e($report['title']); ?></div>
                                                    <small class="text-muted"><?php echo e($report['description']); ?></small>
                                                </div>
                                                <div class="align-self-center">
                                                    <i class="fas fa-chevron-right text-muted"></i>
                                                </div>
                                            </a>
                                        <?php endif; ?>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="row mt-4">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-history me-2"></i>Activité Récente</h5>
                    <a href="<?php echo e(route('reports.sales.daily')); ?>" class="btn btn-sm btn-outline-primary">Voir tout</a>
                </div>
                <div class="card-body">
                    <h6>Dernières Ventes</h6>
                    <?php if($recentActivity['latest_sales']->isNotEmpty()): ?>
                        <div class="timeline">
                            <?php $__currentLoopData = $recentActivity['latest_sales']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sale): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="timeline-item d-flex align-items-center mb-3 pb-3 border-bottom">
                                    <div class="timeline-marker me-3">
                                        <div class="bg-success rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 30px; height: 30px;">
                                            <i class="fas fa-shopping-cart fa-xs"></i>
                                        </div>
                                    </div>
                                    <div class="timeline-content flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <div class="fw-bold">
                                                    Vente #<?php echo e($sale->id); ?>

                                                </div>
                                                <div class="text-muted small">
                                                    <?php echo e(optional($sale->customer)->name ?? 'Client au comptant'); ?>

                                                </div>
                                                <div class="text-muted small">
                                                    <?php echo e($sale->created_at->diffForHumans()); ?>

                                                </div>
                                            </div>
                                            <span class="badge bg-success"><?php echo e(number_format($sale->total_amount, 2)); ?> FCFA</span>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-3">
                            <i class="fas fa-shopping-cart fa-2x text-muted mb-2"></i>
                            <p class="text-muted mb-0">Aucune vente dans cette période.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-wallet me-2"></i>Dépenses Principales</h5>
                    <a href="<?php echo e(route('expenses.index')); ?>" class="btn btn-sm btn-outline-danger">Voir tout</a>
                </div>
                <div class="card-body">
                    <?php if($recentActivity['top_expenses']->isNotEmpty()): ?>
                        <div class="timeline">
                            <?php $__currentLoopData = $recentActivity['top_expenses']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $expense): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="timeline-item d-flex align-items-center mb-3 pb-3 border-bottom">
                                    <div class="timeline-marker me-3">
                                        <div class="bg-danger rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 30px; height: 30px;">
                                            <i class="fas fa-receipt fa-xs"></i>
                                        </div>
                                    </div>
                                    <div class="timeline-content flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <div class="fw-bold">
                                                    <?php echo e(Str::limit($expense->description ?? 'Dépense', 35)); ?>

                                                </div>
                                                <div class="text-muted small">
                                                    <?php echo e(optional($expense->category)->name ?? 'Non catégorisé'); ?>

                                                </div>
                                                <div class="text-muted small">
                                                    <?php echo e(\Carbon\Carbon::parse($expense->expense_date)->format('d/m/Y')); ?>

                                                </div>
                                            </div>
                                            <span class="badge bg-danger"><?php echo e(number_format($expense->amount, 2)); ?> FCFA</span>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-3">
                            <i class="fas fa-wallet fa-2x text-muted mb-2"></i>
                            <p class="text-muted mb-0">Aucune dépense dans cette période.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('styles'); ?>
<style>
    .border-left-primary { border-left: .25rem solid #4e73df !important; }
    .border-left-success { border-left: .25rem solid #1cc88a !important; }
    .border-left-info { border-left: .25rem solid #36b9cc !important; }
    .border-left-warning { border-left: .25rem solid #f6c23e !important; }
    .border-left-danger { border-left: .25rem solid #e74a3b !important; }
    .shadow-sm { box-shadow: 0 .125rem .25rem rgba(0,0,0,.075) !important; }

    .timeline .timeline-item:last-child {
        border-bottom: none !important;
        padding-bottom: 0 !important;
        margin-bottom: 0 !important;
    }

    .list-group-item-action {
        transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
    }
    .list-group-item-action:hover {
        transform: translateY(-2px);
        box-shadow: 0 0.5rem 1rem rgba(0,0,0,.15)!important;
    }

    .card-body .text-xs {
        font-size: .7rem;
    }
    .font-weight-bold {
        font-weight: 700 !important;
    }
    .text-gray-800 {
        color: #5a5c69 !important;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/reports/index.blade.php ENDPATH**/ ?>