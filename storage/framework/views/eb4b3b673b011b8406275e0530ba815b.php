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
                <i class="fas fa-file-invoice-dollar text-primary"></i>
                Gestion des Créances
            </h2>
            <div>
                <a href="<?php echo e(route('receivables.reports.index')); ?>" class="btn btn-info btn-sm me-2">
                    <i class="fas fa-chart-line"></i> Rapports
                </a>
                <a href="<?php echo e(route('receivables.create')); ?>" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Nouvelle Créance
                </a>
            </div>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-4">
        <div class="container-fluid">
            
            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="bg-primary bg-opacity-10 rounded-3 p-3">
                                        <i class="fas fa-coins fa-2x text-primary"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="text-muted mb-1">Total Créances</h6>
                                    <h3 class="mb-0"><?php echo e(number_format($stats['total'], 0, ',', ' ')); ?> FCFA</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="bg-success bg-opacity-10 rounded-3 p-3">
                                        <i class="fas fa-check-circle fa-2x text-success"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="text-muted mb-1">Montant Payé</h6>
                                    <h3 class="mb-0"><?php echo e(number_format($stats['paid'], 0, ',', ' ')); ?> FCFA</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="bg-warning bg-opacity-10 rounded-3 p-3">
                                        <i class="fas fa-hourglass-half fa-2x text-warning"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="text-muted mb-1">Reste à Payer</h6>
                                    <h3 class="mb-0"><?php echo e(number_format($stats['remaining'], 0, ',', ' ')); ?> FCFA</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="bg-danger bg-opacity-10 rounded-3 p-3">
                                        <i class="fas fa-exclamation-triangle fa-2x text-danger"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="text-muted mb-1">En Retard</h6>
                                    <h3 class="mb-0"><?php echo e($stats['overdue_count']); ?></h3>
                                    <small class="text-danger"><?php echo e(number_format($stats['overdue_amount'], 0, ',', ' ')); ?> FCFA</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <form method="GET" action="<?php echo e(route('receivables.index')); ?>" class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Statut</label>
                            <select name="status" class="form-select">
                                <option value="">Tous</option>
                                <option value="pending" <?php echo e(request('status') === 'pending' ? 'selected' : ''); ?>>En attente</option>
                                <option value="partial" <?php echo e(request('status') === 'partial' ? 'selected' : ''); ?>>Partiel</option>
                                <option value="paid" <?php echo e(request('status') === 'paid' ? 'selected' : ''); ?>>Payé</option>
                                <option value="overdue" <?php echo e(request('status') === 'overdue' ? 'selected' : ''); ?>>En retard</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Échéance</label>
                            <select name="due_filter" class="form-select">
                                <option value="">Toutes</option>
                                <option value="due_this_week" <?php echo e(request('due_filter') === 'due_this_week' ? 'selected' : ''); ?>>Cette semaine</option>
                                <option value="due_this_month" <?php echo e(request('due_filter') === 'due_this_month' ? 'selected' : ''); ?>>Ce mois</option>
                                <option value="overdue" <?php echo e(request('due_filter') === 'overdue' ? 'selected' : ''); ?>>En retard</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Client</label>
                            <select name="customer_id" class="form-select">
                                <option value="">Tous les clients</option>
                                <?php $__currentLoopData = \App\Models\Customer::orderBy('name')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($customer->id); ?>" <?php echo e(request('customer_id') == $customer->id ? 'selected' : ''); ?>>
                                        <?php echo e($customer->name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-filter"></i> Filtrer
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Liste des Créances</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="px-4">Référence</th>
                                    <th>Client</th>
                                    <th>Montant Total</th>
                                    <th>Payé</th>
                                    <th>Reste</th>
                                    <th>Échéance</th>
                                    <th>Statut</th>
                                    <th class="text-end px-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $receivables; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $receivable): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td class="px-4">
                                            <strong><?php echo e($receivable->reference); ?></strong>
                                        </td>
                                        <td>
                                            <div>
                                                <strong><?php echo e($receivable->customer->name); ?></strong>
                                                <?php if($receivable->sale): ?>
                                                    <br><small class="text-muted">Vente: <?php echo e($receivable->sale->reference); ?></small>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td><?php echo e(number_format($receivable->total_amount, 0, ',', ' ')); ?> FCFA</td>
                                        <td>
                                            <span class="text-success"><?php echo e(number_format($receivable->paid_amount, 0, ',', ' ')); ?> FCFA</span>
                                            <?php if($receivable->payment_percentage > 0): ?>
                                                <br><small class="text-muted">(<?php echo e($receivable->payment_percentage); ?>%)</small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <strong><?php echo e(number_format($receivable->remaining_amount, 0, ',', ' ')); ?> FCFA</strong>
                                        </td>
                                        <td>
                                            <?php echo e($receivable->due_date->format('d/m/Y')); ?>

                                            <?php if($receivable->isOverdue()): ?>
                                                <br><small class="text-danger">
                                                    <i class="fas fa-exclamation-circle"></i> 
                                                    <?php echo e($receivable->days_overdue); ?> jours de retard
                                                </small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php switch($receivable->status):
                                                case ('pending'): ?>
                                                    <span class="badge bg-warning">En attente</span>
                                                    <?php break; ?>
                                                <?php case ('partial'): ?>
                                                    <span class="badge bg-info">Partiel</span>
                                                    <?php break; ?>
                                                <?php case ('paid'): ?>
                                                    <span class="badge bg-success">Payé</span>
                                                    <?php break; ?>
                                                <?php case ('overdue'): ?>
                                                    <span class="badge bg-danger">En retard</span>
                                                    <?php break; ?>
                                                <?php case ('cancelled'): ?>
                                                    <span class="badge bg-secondary">Annulé</span>
                                                    <?php break; ?>
                                            <?php endswitch; ?>
                                        </td>
                                        <td class="text-end px-4">
                                            <div class="btn-group btn-group-sm">
                                                <a href="<?php echo e(route('receivables.show', $receivable)); ?>" 
                                                   class="btn btn-outline-primary" 
                                                   title="Voir détails">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <?php if($receivable->status !== 'paid' && $receivable->status !== 'cancelled'): ?>
                                                    <a href="<?php echo e(route('receivables.edit', $receivable)); ?>" 
                                                       class="btn btn-outline-secondary"
                                                       title="Modifier">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="8" class="text-center py-5">
                                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                            <p class="text-muted">Aucune créance trouvée</p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php if($receivables->hasPages()): ?>
                    <div class="card-footer bg-white">
                        <?php echo e($receivables->links()); ?>

                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4619374cef299e94fd7263111d0abc69)): ?>
<?php $attributes = $__attributesOriginal4619374cef299e94fd7263111d0abc69; ?>
<?php unset($__attributesOriginal4619374cef299e94fd7263111d0abc69); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4619374cef299e94fd7263111d0abc69)): ?>
<?php $component = $__componentOriginal4619374cef299e94fd7263111d0abc69; ?>
<?php unset($__componentOriginal4619374cef299e94fd7263111d0abc69); ?>
<?php endif; ?><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/receivables/index.blade.php ENDPATH**/ ?>