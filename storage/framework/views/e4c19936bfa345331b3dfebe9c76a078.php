

<?php $__env->startSection('content'); ?>
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <!-- En-tête -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="mb-0">
                        <i class="fas fa-chart-line me-2"></i>Rapport Annuel - <?php echo e($year); ?>

                    </h1>
                    <div>
                        <a href="<?php echo e(route('expenses.reports.monthly')); ?>" class="btn btn-outline-info me-2">
                            <i class="fas fa-calendar-alt me-1"></i>Vue Mensuelle
                        </a>
                        <a href="<?php echo e(route('expenses.reports.category')); ?>" class="btn btn-outline-warning me-2">
                            <i class="fas fa-tags me-1"></i>Vue par Catégorie
                        </a>
                        <a href="<?php echo e(route('expenses.index')); ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Retour
                        </a>
                    </div>
                </div>

                <!-- Sélecteur d'année -->
                <div class="card mb-4">
                    <div class="card-body">
                        <form method="GET" class="row g-3 align-items-end">
                            <div class="col-md-4">
                                <label for="year" class="form-label">Année</label>
                                <select class="form-select" name="year" id="year">
                                    <?php for($i = now()->year; $i >= now()->year - 5; $i--): ?>
                                        <option value="<?php echo e($i); ?>" <?php echo e($year == $i ? 'selected' : ''); ?>><?php echo e($i); ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search me-1"></i>Afficher
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Statistiques globales -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card bg-primary text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h3 class="mb-0"><?php echo e(number_format($yearTotal, 2)); ?> FCFA</h3>
                                        <small>Total <?php echo e($year); ?></small>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-money-bill-wave fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-success text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h3 class="mb-0"><?php echo e(number_format($averageMonthly, 2)); ?> FCFA</h3>
                                        <small>Moyenne mensuelle</small>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-calculator fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-info text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <?php
                                            $highestMonth = $monthlyData->sortByDesc('total')->first();
                                        ?>
                                        <h3 class="mb-0"><?php echo e(number_format($highestMonth['total'] ?? 0, 0)); ?> FCFA</h3>
                                        <small>Pic (<?php echo e($highestMonth['month_name'] ?? 'N/A'); ?>)</small>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-arrow-up fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-warning text-dark">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <?php
                                            $lowestMonth = $monthlyData->where('total', '>', 0)->sortBy('total')->first();
                                        ?>
                                        <h3 class="mb-0"><?php echo e($lowestMonth ? number_format($lowestMonth['total'], 0) : '0'); ?> FCFA</h3>
                                        <small>Minimum <?php echo e($lowestMonth ? '(' . $lowestMonth['month_name'] . ')' : ''); ?></small>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-arrow-down fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Graphique mensuel -->
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="fas fa-chart-bar me-2"></i>Évolution mensuelle <?php echo e($year); ?>

                                </h5>
                            </div>
                            <div class="card-body">
                                <canvas id="monthlyChart" height="80"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- Top catégories -->
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="fas fa-trophy me-2"></i>Top 5 Catégories <?php echo e($year); ?>

                                </h5>
                            </div>
                            <div class="card-body">
                                <?php if($topCategories->isNotEmpty()): ?>
                                    <?php $__currentLoopData = $topCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php
                                            $percentage = $yearTotal > 0 ? ($category->total_amount / $yearTotal) * 100 : 0;
                                        ?>
                                        <div class="d-flex align-items-center mb-3">
                                            <div class="me-3">
                                                <span class="badge bg-<?php echo e($index == 0 ? 'warning' : ($index == 1 ? 'secondary' : ($index == 2 ? 'success' : 'info'))); ?> rounded-pill">
                                                    #<?php echo e($index + 1); ?>

                                                </span>
                                            </div>
                                            <div class="flex-grow-1">
                                                <div class="d-flex justify-content-between align-items-center mb-1">
                                                    <span class="badge" style="background-color: <?php echo e($category->color); ?>">
                                                        <i class="<?php echo e($category->icon); ?> me-1"></i>
                                                        <?php echo e($category->name); ?>

                                                    </span>
                                                    <strong><?php echo e(number_format($category->total_amount, 2)); ?> FCFA</strong>
                                                </div>
                                                <div class="progress" style="height: 6px;">
                                                    <div class="progress-bar" 
                                                         style="width: <?php echo e($percentage); ?>%; background-color: <?php echo e($category->color); ?>">
                                                    </div>
                                                </div>
                                                <small class="text-muted"><?php echo e(round($percentage, 1)); ?>% du total</small>
                                            </div>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php else: ?>
                                    <div class="text-center text-muted">
                                        <i class="fas fa-chart-pie fa-3x mb-3"></i>
                                        <p>Aucune donnée pour cette année</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tableau récapitulatif mensuel -->
                <div class="card mt-4">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-table me-2"></i>Récapitulatif mensuel <?php echo e($year); ?>

                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Mois</th>
                                        <th class="text-end">Total</th>
                                        <th class="text-center">% de l'année</th>
                                        <th class="text-center">Évolution</th>
                                        <th class="text-center">Tendance</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $monthlyData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $monthData): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php
                                            // Assurer que toutes les clés nécessaires existent
                                            $monthNumber = $monthData['month'] ?? ($index + 1);
                                            $monthName = $monthData['month_name'] ?? \Carbon\Carbon::create($year, $index + 1, 1)->monthName;
                                            $monthTotal = $monthData['total'] ?? 0;
                                            
                                            $percentage = $yearTotal > 0 ? ($monthTotal / $yearTotal) * 100 : 0;
                                            $previousMonth = $index > 0 ? ($monthlyData[$index - 1]['total'] ?? 0) : 0;
                                            $evolution = $previousMonth > 0 ? (($monthTotal - $previousMonth) / $previousMonth) * 100 : 0;
                                        ?>
                                        <tr class="<?php echo e($monthTotal == 0 ? 'table-light' : ''); ?>">
                                            <td>
                                                <strong><?php echo e($monthName); ?></strong>
                                                <small class="text-muted d-block"><?php echo e($year); ?></small>
                                            </td>
                                            <td class="text-end">
                                                <?php if($monthTotal > 0): ?>
                                                    <strong class="text-primary"><?php echo e(number_format($monthTotal, 2)); ?> FCFA</strong>
                                                <?php else: ?>
                                                    <span class="text-muted">0,00 FCFA</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center">
                                                <?php if($percentage > 0): ?>
                                                    <span class="badge bg-secondary"><?php echo e(round($percentage, 1)); ?>%</span>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center">
                                                <?php if($index > 0 && $previousMonth > 0): ?>
                                                    <?php if($evolution > 0): ?>
                                                        <span class="text-danger">+<?php echo e(round($evolution, 1)); ?>%</span>
                                                    <?php elseif($evolution < 0): ?>
                                                        <span class="text-success"><?php echo e(round($evolution, 1)); ?>%</span>
                                                    <?php else: ?>
                                                        <span class="text-muted">0%</span>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center">
                                                <?php if($monthTotal > $averageMonthly): ?>
                                                    <i class="fas fa-arrow-up text-danger"></i>
                                                <?php elseif($monthTotal < $averageMonthly && $monthTotal > 0): ?>
                                                    <i class="fas fa-arrow-down text-success"></i>
                                                <?php else: ?>
                                                    <i class="fas fa-minus text-muted"></i>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center">
                                                <?php if($monthTotal > 0): ?>
                                                    <a href="<?php echo e(route('expenses.reports.monthly', ['month' => $monthNumber, 'year' => $year])); ?>" 
                                                       class="btn btn-outline-primary btn-sm">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                                <tfoot class="table-dark">
                                    <tr>
                                        <th>TOTAL <?php echo e($year); ?></th>
                                        <th class="text-end"><?php echo e(number_format($yearTotal, 2)); ?> FCFA</th>
                                        <th class="text-center">100%</th>
                                        <th class="text-center">-</th>
                                        <th class="text-center">-</th>
                                        <th class="text-center">-</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Actions d'export -->
                <div class="card mt-4">
                    <div class="card-body text-center">
                        <h6 class="mb-3">Exporter les données</h6>
                        <div class="btn-group">
                            <a href="<?php echo e(route('expenses.export.pdf', ['year' => $year])); ?>" class="btn btn-outline-danger">
                                <i class="fas fa-file-pdf me-1"></i>PDF
                            </a>
                            <a href="<?php echo e(route('expenses.export.excel', ['year' => $year])); ?>" class="btn btn-outline-success">
                                <i class="fas fa-file-excel me-1"></i>Excel
                            </a>
                            <button class="btn btn-outline-info" onclick="window.print()">
                                <i class="fas fa-print me-1"></i>Imprimer
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script>
        // Attendre que le DOM soit chargé
        document.addEventListener('DOMContentLoaded', function() {
            // Graphique mensuel
            const ctx = document.getElementById('monthlyChart');
            
            if (ctx) {
                // Préparer les données pour le graphique
                const monthlyLabels = <?php echo $monthlyData->pluck('month_name')->toJson(); ?>;
                const monthlyTotals = <?php echo $monthlyData->pluck('total')->toJson(); ?>;
                
                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: monthlyLabels,
                        datasets: [{
                            label: 'Dépenses mensuelles (FCFA)',
                            data: monthlyTotals,
                            backgroundColor: 'rgba(0, 123, 255, 0.5)',
                            borderColor: '#007bff',
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function(value) {
                                        return value.toLocaleString('fr-FR') + ' FCFA';
                                    }
                                }
                            }
                        },
                        plugins: {
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return context.parsed.y.toLocaleString('fr-FR') + ' FCFA';
                                    }
                                }
                            }
                        }
                    }
                });
            }
        });
    </script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/expenses/reports/yearly.blade.php ENDPATH**/ ?>