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
                Créances par Client
            </h2>
            <div>
                <a href="<?php echo e(route('receivables.reports.exportExcel', ['type' => 'by-customer'])); ?>" class="btn btn-outline-success btn-sm">
                    <i class="fas fa-file-excel"></i> Export Excel
                </a>
            </div>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-4">
        <div class="container-fluid">
            
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <form method="GET" action="<?php echo e(route('receivables.reports.byCustomer')); ?>" class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Filtrer</label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="has_overdue" value="1" 
                                       id="hasOverdue" <?php echo e(request('has_overdue') ? 'checked' : ''); ?>>
                                <label class="form-check-label" for="hasOverdue">
                                    Uniquement les clients avec créances en retard
                                </label>
                            </div>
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
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">Liste des Clients</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="px-4">Client</th>
                                    <th class="text-center">Nb Créances</th>
                                    <th class="text-end">Total Créances</th>
                                    <th class="text-end">Montant Payé</th>
                                    <th class="text-end">Reste à Payer</th>
                                    <th class="text-center px-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td class="px-4">
                                            <div>
                                                <strong><?php echo e($customer->name); ?></strong>
                                                <?php if($customer->email): ?>
                                                    <br><small class="text-muted"><?php echo e($customer->email); ?></small>
                                                <?php endif; ?>
                                                <?php if($customer->phone): ?>
                                                    <br><small class="text-muted"><?php echo e($customer->phone); ?></small>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-primary"><?php echo e($customer->receivables_count); ?></span>
                                        </td>
                                        <td class="text-end">
                                            <?php echo e(number_format($customer->receivables_sum_total_amount ?? 0, 0, ',', ' ')); ?> FCFA
                                        </td>
                                        <td class="text-end text-success">
                                            <?php echo e(number_format($customer->receivables_sum_paid_amount ?? 0, 0, ',', ' ')); ?> FCFA
                                        </td>
                                        <td class="text-end">
                                            <strong class="text-danger">
                                                <?php echo e(number_format($customer->receivables_sum_remaining_amount ?? 0, 0, ',', ' ')); ?> FCFA
                                            </strong>
                                        </td>
                                        <td class="text-center px-4">
                                            <div class="btn-group btn-group-sm">
                                                <a href="<?php echo e(route('customers.show', $customer)); ?>" 
                                                   class="btn btn-outline-primary" title="Voir client">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="<?php echo e(route('receivables.index', ['customer_id' => $customer->id])); ?>" 
                                                   class="btn btn-outline-secondary" title="Voir créances">
                                                    <i class="fas fa-list"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-5">
                                            <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                            <p class="text-muted">Aucun client trouvé</p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                            <?php if($customers->count() > 0): ?>
                                <tfoot class="bg-light">
                                    <tr>
                                        <th class="px-4">Total</th>
                                        <th class="text-center"><?php echo e($customers->sum('receivables_count')); ?></th>
                                        <th class="text-end">
                                            <?php echo e(number_format($customers->sum('receivables_sum_total_amount'), 0, ',', ' ')); ?> FCFA
                                        </th>
                                        <th class="text-end text-success">
                                            <?php echo e(number_format($customers->sum('receivables_sum_paid_amount'), 0, ',', ' ')); ?> FCFA
                                        </th>
                                        <th class="text-end text-danger">
                                            <strong><?php echo e(number_format($customers->sum('receivables_sum_remaining_amount'), 0, ',', ' ')); ?> FCFA</strong>
                                        </th>
                                        <th></th>
                                    </tr>
                                </tfoot>
                            <?php endif; ?>
                        </table>
                    </div>
                </div>
                <?php if($customers->hasPages()): ?>
                    <div class="card-footer bg-white">
                        <?php echo e($customers->links()); ?>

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
<?php endif; ?><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/receivables/reports/by-customer.blade.php ENDPATH**/ ?>