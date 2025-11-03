

<?php $__env->startSection('content'); ?>
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <!-- En-tête -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="mb-0">
                        <i class="fas fa-chart-line me-2"></i>Rapport Mensuel - <?php echo e($startDate->translatedFormat('F Y')); ?>

                    </h1>
                    <div>
                        <a href="<?php echo e(route('expenses.reports.yearly', ['year' => $year])); ?>" class="btn btn-outline-info me-2">
                            <i class="fas fa-calendar-alt me-1"></i>Vue Annuelle
                        </a>
                        <a href="<?php echo e(route('expenses.index')); ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Retour
                        </a>
                    </div>
                </div>

                <!-- Sélecteur de période -->
                <div class="card mb-4">
                    <div class="card-body">
                        <form method="GET" class="row g-3 align-items-end">
                            <div class="col-md-4">
                                <label for="month" class="form-label">Mois</label>
                                <select class="form-select" name="month" id="month">
                                    <?php for($i = 1; $i <= 12; $i++): ?>
                                        <option value="<?php echo e($i); ?>" <?php echo e($month == $i ? 'selected' : ''); ?>>
                                            <?php echo e(\Carbon\Carbon::create(null, $i, 1)->translatedFormat('F')); ?>

                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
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

                <!-- Statistiques générales -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card bg-primary text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h3 class="mb-0"><?php echo e(number_format($totalAmount, 2)); ?> FCFA</h3>
                                        <small>Total du mois</small>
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
                                        <h3 class="mb-0"><?php echo e($expenses->count()); ?></h3>
                                        <small>Nombre de dépenses</small>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-receipt fa-2x"></i>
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
                                        <h3 class="mb-0"><?php echo e($expenses->count() > 0 ? number_format($totalAmount / $expenses->count(), 2) : '0.00'); ?> FCFA</h3>
                                        <small>Dépense moyenne</small>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-calculator fa-2x"></i>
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
                                        <h3 class="mb-0"><?php echo e(number_format($totalAmount / $startDate->daysInMonth, 2)); ?> FCFA</h3>
                                        <small>Moyenne par jour</small>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-calendar-day fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Graphique des dépenses par jour -->
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="fas fa-chart-area me-2"></i>Évolution quotidienne
                                </h5>
                            </div>
                            <div class="card-body">
                                <canvas id="dailyExpensesChart" height="100"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- Répartition par catégorie -->
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="fas fa-chart-pie me-2"></i>Par catégorie
                                </h5>
                            </div>
                            <div class="card-body">
                                <?php if($expensesByCategory->isNotEmpty()): ?>
                                    <?php $__currentLoopData = $expensesByCategory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $categoryData): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php
                                            $percentage = $totalAmount > 0 ? ($categoryData['total'] / $totalAmount) * 100 : 0;
                                        ?>
                                        <div class="mb-3">
                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                <span class="badge" style="background-color: <?php echo e($categoryData['category']->color); ?>">
                                                    <i class="<?php echo e($categoryData['category']->icon); ?> me-1"></i>
                                                    <?php echo e($categoryData['category']->name); ?>

                                                </span>
                                                <span class="fw-bold"><?php echo e(number_format($categoryData['total'], 2)); ?> FCFA</span>
                                            </div>
                                            <div class="progress" style="height: 8px;">
                                                <div class="progress-bar" 
                                                     style="width: <?php echo e($percentage); ?>%; background-color: <?php echo e($categoryData['category']->color); ?>">
                                                </div>
                                            </div>
                                            <small class="text-muted"><?php echo e(round($percentage, 1)); ?>% - <?php echo e($categoryData['count']); ?> dépenses</small>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php else: ?>
                                    <div class="text-center text-muted">
                                        <i class="fas fa-chart-pie fa-3x mb-3"></i>
                                        <p>Aucune donnée pour cette période</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Liste détaillée des dépenses -->
                <?php if($expenses->isNotEmpty()): ?>
                <div class="card mt-4">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-list me-2"></i>Détail des dépenses - <?php echo e($startDate->translatedFormat('F Y')); ?>

                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Date</th>
                                        <th>Catégorie</th>
                                        <th>Description</th>
                                        <th>Fournisseur</th>
                                        <th class="text-end">Montant</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $expenses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $expense): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td>
                                                <strong><?php echo e($expense->expense_date->format('d/m')); ?></strong>
                                                <br><small class="text-muted"><?php echo e($expense->expense_date->translatedFormat('l')); ?></small>
                                            </td>
                                            <td>
                                                <?php if($expense->expenseCategory): ?>
                                                    <span class="badge" style="background-color: <?php echo e($expense->expenseCategory->color); ?>">
                                                        <i class="<?php echo e($expense->expenseCategory->icon); ?> me-1"></i>
                                                        <?php echo e($expense->expenseCategory->name); ?>

                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary">Sans catégorie</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="text-truncate" style="max-width: 200px;">
                                                    <?php echo e($expense->description); ?>

                                                </div>
                                            </td>
                                            <td>
                                                <?php echo e($expense->vendor_name ?? '-'); ?>

                                            </td>
                                            <td class="text-end">
                                                <strong class="text-primary"><?php echo e(number_format($expense->amount, 2)); ?> FCFA</strong>
                                            </td>
                                            <td>
                                                <a href="<?php echo e(route('expenses.show', $expense)); ?>" 
                                                   class="btn btn-sm btn-outline-info" title="Voir">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                                <tfoot class="table-dark">
                                    <tr>
                                        <th colspan="4" class="text-end">Total:</th>
                                        <th class="text-end"><?php echo e(number_format($totalAmount, 2)); ?> FCFA</th>
                                        <th></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php $__env->startPush('scripts'); ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Graphique des dépenses quotidiennes
            const dailyData = <?php echo json_encode($dailyExpenses, 15, 512) ?>;
            const ctx = document.getElementById('dailyExpensesChart').getContext('2d');
            
            const labels = [];
            const data = [];
            
            // Générer tous les jours du mois
            const daysInMonth = <?php echo e($startDate->daysInMonth); ?>;
            for (let day = 1; day <= daysInMonth; day++) {
                const dateKey = '<?php echo e($year); ?>-<?php echo e(sprintf("%02d", $month)); ?>-' + String(day).padStart(2, '0');
                labels.push(day);
                data.push(dailyData[dateKey] || 0);
            }
            
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Dépenses quotidiennes (FCFA)',
                        data: data,
                        borderColor: 'rgb(54, 162, 235)',
                        backgroundColor: 'rgba(54, 162, 235, 0.1)',
                        fill: true,
                        tension: 0.1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        title: {
                            display: true,
                            text: 'Évolution des dépenses par jour'
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return value.toLocaleString() + ' FCFA';
                                }
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: 'Jour du mois'
                            }
                        }
                    }
                }
            });
        });
    </script>
    <?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/expenses/reports/monthly.blade.php ENDPATH**/ ?>