<?php if (isset($component)) { $__componentOriginal4619374cef299e94fd7263111d0abc69 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4619374cef299e94fd7263111d0abc69 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-layout','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> 
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 mb-0">
                <a href="<?php echo e(route('receivables.reports.index')); ?>" class="text-decoration-none text-muted me-2">
                    <i class="fas fa-arrow-left"></i>
                </a>
                Rapport d'Âge des Créances
            </h2>
            <div>
                <button class="btn btn-outline-success btn-sm" onclick="window.print()">
                    <i class="fas fa-print"></i> Imprimer
                </button>
                <a href="<?php echo e(route('receivables.reports.exportPdf', ['type' => 'aging'])); ?>" class="btn btn-outline-danger btn-sm">
                    <i class="fas fa-file-pdf"></i> Export PDF
                </a>
            </div>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-4">
        <div class="container-fluid">
            
            <div class="row g-3 mb-4">
                <?php $__currentLoopData = $summary; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-lg col-md-6">
                        <div class="card border-0 shadow-sm h-100 <?php echo e($key === '90+' ? 'border-danger border-2' : ''); ?>">
                            <div class="card-body">
                                <h6 class="text-muted mb-2"><?php echo e($data['label']); ?></h6>
                                <h4 class="mb-1 <?php echo e($key === '90+' ? 'text-danger' : ''); ?>">
                                    <?php echo e(number_format($data['amount'], 0, ',', ' ')); ?> FCFA
                                </h4>
                                <small class="text-muted"><?php echo e($data['count']); ?> créance(s)</small>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">Répartition par Âge</h5>
                </div>
                <div class="card-body">
                    <canvas id="agingChart" height="100"></canvas>
                </div>
            </div>

            
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">Détail des Créances</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="px-4">Référence</th>
                                    <th>Client</th>
                                    <th>Date Échéance</th>
                                    <th>Jours de Retard</th>
                                    <th>Catégorie</th>
                                    <th class="text-end px-4">Montant Dû</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $agingData->sortBy('days_overdue'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr class="<?php echo e($item['category'] === '90+' ? 'table-danger' : ''); ?>">
                                        <td class="px-4">
                                            <a href="<?php echo e(route('receivables.show', $item['receivable'])); ?>" class="text-decoration-none">
                                                <?php echo e($item['receivable']->reference); ?>

                                            </a>
                                        </td>
                                        <td>
                                            <strong><?php echo e($item['receivable']->customer->name); ?></strong>
                                            <?php if($item['receivable']->customer->phone): ?>
                                                <br><small class="text-muted"><?php echo e($item['receivable']->customer->phone); ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php echo e($item['receivable']->due_date->format('d/m/Y')); ?>

                                        </td>
                                        <td>
                                            <?php if($item['days_overdue'] > 0): ?>
                                                <span class="badge bg-danger"><?php echo e($item['days_overdue']); ?> jours</span>
                                            <?php else: ?>
                                                <span class="badge bg-success">En cours</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php
                                                $badges = [
                                                    'current' => 'success',
                                                    '0-30' => 'warning',
                                                    '31-60' => 'orange',
                                                    '61-90' => 'danger',
                                                    '90+' => 'dark'
                                                ];
                                            ?>
                                            <span class="badge bg-<?php echo e($badges[$item['category']] ?? 'secondary'); ?>">
                                                <?php echo e($summary[$item['category']]['label']); ?>

                                            </span>
                                        </td>
                                        <td class="text-end px-4">
                                            <strong class="<?php echo e($item['days_overdue'] > 0 ? 'text-danger' : ''); ?>">
                                                <?php echo e(number_format($item['receivable']->remaining_amount, 0, ',', ' ')); ?> FCFA
                                            </strong>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                            <tfoot class="bg-light">
                                <tr>
                                    <th colspan="5" class="px-4">Total</th>
                                    <th class="text-end px-4">
                                        <strong class="text-danger">
                                            <?php echo e(number_format($agingData->sum('receivable.remaining_amount'), 0, ',', ' ')); ?> FCFA
                                        </strong>
                                    </th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php $__env->startPush('scripts'); ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        const ctx = document.getElementById('agingChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: [
                    <?php $__currentLoopData = $summary; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        '<?php echo e($data['label']); ?>',
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                ],
                datasets: [{
                    label: 'Montant (FCFA)',
                    data: [
                        <?php $__currentLoopData = $summary; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php echo e($data['amount']); ?>,
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    ],
                    backgroundColor: [
                        '#198754', // Vert - En cours
                        '#ffc107', // Jaune - 0-30
                        '#fd7e14', // Orange - 31-60
                        '#dc3545', // Rouge - 61-90
                        '#000000', // Noir - 90+
                    ]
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
                                return new Intl.NumberFormat('fr-FR').format(value) + ' FCFA';
                            }
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return new Intl.NumberFormat('fr-FR').format(context.parsed.y) + ' FCFA';
                            }
                        }
                    }
                }
            }
        });
    </script>
    <?php $__env->stopPush(); ?>

    <style>
        @media print {
            .btn { display: none !important; }
            nav { display: none !important; }
        }
    </style>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4619374cef299e94fd7263111d0abc69)): ?>
<?php $attributes = $__attributesOriginal4619374cef299e94fd7263111d0abc69; ?>
<?php unset($__attributesOriginal4619374cef299e94fd7263111d0abc69); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4619374cef299e94fd7263111d0abc69)): ?>
<?php $component = $__componentOriginal4619374cef299e94fd7263111d0abc69; ?>
<?php unset($__componentOriginal4619374cef299e94fd7263111d0abc69); ?>
<?php endif; ?><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/receivables/reports/aging.blade.php ENDPATH**/ ?>