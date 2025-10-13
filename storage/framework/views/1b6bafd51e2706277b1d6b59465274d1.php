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
                <a href="<?php echo e(route('receivables.index')); ?>" class="text-decoration-none text-muted me-2">
                    <i class="fas fa-arrow-left"></i>
                </a>
                Créance <?php echo e($receivable->reference); ?>

            </h2>
            <div>
                <?php if($receivable->status !== 'paid' && $receivable->status !== 'cancelled'): ?>
                    <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#paymentModal">
                        <i class="fas fa-money-bill-wave"></i> Enregistrer un paiement
                    </button>
                    <a href="<?php echo e(route('receivables.edit', $receivable)); ?>" class="btn btn-secondary btn-sm">
                        <i class="fas fa-edit"></i> Modifier
                    </a>
                <?php endif; ?>
            </div>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-4">
        <div class="container-fluid">
            <div class="row g-4">
                
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white border-bottom">
                            <h5 class="mb-0">Informations de la Créance</h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="text-muted small">Référence</label>
                                    <p class="fw-bold mb-0"><?php echo e($receivable->reference); ?></p>
                                </div>

                                <div class="col-md-6">
                                    <label class="text-muted small">Statut</label>
                                    <p class="mb-0">
                                        <?php switch($receivable->status):
                                            case ('pending'): ?>
                                                <span class="badge bg-warning">En attente</span>
                                                <?php break; ?>
                                            <?php case ('partial'): ?>
                                                <span class="badge bg-info">Partiellement payé</span>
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
                                    </p>
                                </div>

                                <div class="col-md-6">
                                    <label class="text-muted small">Client</label>
                                    <p class="fw-bold mb-0">
                                        <a href="<?php echo e(route('customers.show', $receivable->customer)); ?>" class="text-decoration-none">
                                            <?php echo e($receivable->customer->name); ?>

                                        </a>
                                    </p>
                                    <?php if($receivable->customer->email): ?>
                                        <small class="text-muted"><?php echo e($receivable->customer->email); ?></small>
                                    <?php endif; ?>
                                </div>

                                <?php if($receivable->sale): ?>
                                    <div class="col-md-6">
                                        <label class="text-muted small">Vente Liée</label>
                                        <p class="mb-0">
                                            <a href="<?php echo e(route('sales.show', $receivable->sale)); ?>" class="text-decoration-none">
                                                <?php echo e($receivable->sale->reference); ?>

                                            </a>
                                        </p>
                                    </div>
                                <?php endif; ?>

                                <div class="col-md-4">
                                    <label class="text-muted small">Date d'émission</label>
                                    <p class="fw-bold mb-0"><?php echo e($receivable->issue_date->format('d/m/Y')); ?></p>
                                </div>

                                <div class="col-md-4">
                                    <label class="text-muted small">Date d'échéance</label>
                                    <p class="fw-bold mb-0 <?php echo e($receivable->isOverdue() ? 'text-danger' : ''); ?>">
                                        <?php echo e($receivable->due_date->format('d/m/Y')); ?>

                                        <?php if($receivable->isOverdue()): ?>
                                            <br><small>(<?php echo e($receivable->days_overdue); ?> jours de retard)</small>
                                        <?php endif; ?>
                                    </p>
                                </div>

                                <?php if($receivable->paid_date): ?>
                                    <div class="col-md-4">
                                        <label class="text-muted small">Date de paiement</label>
                                        <p class="fw-bold mb-0 text-success"><?php echo e($receivable->paid_date->format('d/m/Y')); ?></p>
                                    </div>
                                <?php endif; ?>

                                <?php if($receivable->description): ?>
                                    <div class="col-12">
                                        <label class="text-muted small">Description</label>
                                        <p class="mb-0"><?php echo e($receivable->description); ?></p>
                                    </div>
                                <?php endif; ?>

                                <?php if($receivable->notes): ?>
                                    <div class="col-12">
                                        <label class="text-muted small">Notes</label>
                                        <p class="mb-0"><?php echo e($receivable->notes); ?></p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-bottom">
                            <h5 class="mb-0">Historique des Paiements</h5>
                        </div>
                        <div class="card-body p-0">
                            <?php if($receivable->payments->count() > 0): ?>
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0">
                                        <thead class="bg-light">
                                            <tr>
                                                <th class="px-4">Référence</th>
                                                <th>Date</th>
                                                <th>Montant</th>
                                                <th>Méthode</th>
                                                <th>Notes</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $__currentLoopData = $receivable->payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <tr>
                                                    <td class="px-4">
                                                        <strong><?php echo e($payment->payment_reference); ?></strong>
                                                    </td>
                                                    <td><?php echo e($payment->payment_date->format('d/m/Y')); ?></td>
                                                    <td>
                                                        <strong class="text-success">
                                                            <?php echo e(number_format($payment->amount, 0, ',', ' ')); ?> FCFA
                                                        </strong>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-secondary">
                                                            <?php echo e($payment->payment_method_label); ?>

                                                        </span>
                                                    </td>
                                                    <td>
                                                        <?php if($payment->notes): ?>
                                                            <?php echo e(Str::limit($payment->notes, 50)); ?>

                                                        <?php else: ?>
                                                            <span class="text-muted">-</span>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </tbody>
                                        <tfoot class="bg-light">
                                            <tr>
                                                <th colspan="2" class="px-4">Total Payé</th>
                                                <th colspan="3">
                                                    <strong class="text-success">
                                                        <?php echo e(number_format($receivable->paid_amount, 0, ',', ' ')); ?> FCFA
                                                    </strong>
                                                </th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            <?php else: ?>
                                <div class="text-center py-5">
                                    <i class="fas fa-wallet fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">Aucun paiement enregistré</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                
                <div class="col-lg-4">
                    
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-primary text-white">
                            <h6 class="mb-0">Résumé Financier</h6>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-3">
                                <span>Montant Total</span>
                                <strong><?php echo e(number_format($receivable->total_amount, 0, ',', ' ')); ?> FCFA</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-3">
                                <span>Montant Payé</span>
                                <strong class="text-success"><?php echo e(number_format($receivable->paid_amount, 0, ',', ' ')); ?> FCFA</strong>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between">
                                <span class="fw-bold">Reste à Payer</span>
                                <strong class="text-danger fs-5"><?php echo e(number_format($receivable->remaining_amount, 0, ',', ' ')); ?> FCFA</strong>
                            </div>

                            <?php if($receivable->payment_percentage > 0): ?>
                                <div class="mt-3">
                                    <label class="small text-muted">Progression du paiement</label>
                                    <div class="progress" style="height: 25px;">
                                        <div class="progress-bar bg-success" role="progressbar" 
                                             style="width: <?php echo e($receivable->payment_percentage); ?>%">
                                            <?php echo e($receivable->payment_percentage); ?>%
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    
                    <?php if($receivable->status !== 'paid' && $receivable->status !== 'cancelled'): ?>
                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-header bg-white border-bottom">
                                <h6 class="mb-0">Actions Rapides</h6>
                            </div>
                            <div class="card-body">
                                <div class="d-grid gap-2">
                                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#paymentModal">
                                        <i class="fas fa-money-bill-wave"></i> Enregistrer un paiement
                                    </button>

                                    <?php if($receivable->isOverdue()): ?>
                                        <form action="<?php echo e(route('receivables.sendReminder', $receivable)); ?>" method="POST">
                                            <?php echo csrf_field(); ?>
                                            <button type="submit" class="btn btn-warning w-100">
                                                <i class="fas fa-envelope"></i> Envoyer une relance
                                            </button>
                                        </form>
                                    <?php endif; ?>

                                    <?php if($receivable->paid_amount == 0): ?>
                                        <form action="<?php echo e(route('receivables.cancel', $receivable)); ?>" method="POST" 
                                              onsubmit="return confirm('Êtes-vous sûr de vouloir annuler cette créance ?')">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('PATCH'); ?>
                                            <button type="submit" class="btn btn-outline-danger w-100">
                                                <i class="fas fa-ban"></i> Annuler la créance
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    
                    <?php if($receivable->reminder_count > 0): ?>
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white border-bottom">
                                <h6 class="mb-0">Relances</h6>
                            </div>
                            <div class="card-body">
                                <p class="mb-2">
                                    <strong>Nombre de relances :</strong> <?php echo e($receivable->reminder_count); ?>

                                </p>
                                <?php if($receivable->last_reminder_date): ?>
                                    <p class="mb-0">
                                        <strong>Dernière relance :</strong><br>
                                        <?php echo e($receivable->last_reminder_date->format('d/m/Y')); ?>

                                        <small class="text-muted">(<?php echo e($receivable->last_reminder_date->diffForHumans()); ?>)</small>
                                    </p>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    
    <div class="modal fade" id="paymentModal" tabindex="-1">
        <div class="modal-dialog">
            <form action="<?php echo e(route('receivables.payments.store', $receivable)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="modal-content">
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title">Enregistrer un Paiement</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-info">
                            <strong>Montant restant :</strong> <?php echo e(number_format($receivable->remaining_amount, 0, ',', ' ')); ?> FCFA
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Montant du paiement <span class="text-danger">*</span></label>
                            <input type="number" name="amount" class="form-control" required 
                                   min="1" max="<?php echo e($receivable->remaining_amount); ?>" step="0.01">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Date de paiement <span class="text-danger">*</span></label>
                            <input type="date" name="payment_date" class="form-control" required 
                                   value="<?php echo e(date('Y-m-d')); ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Méthode de paiement <span class="text-danger">*</span></label>
                            <select name="payment_method" class="form-select" required>
                                <option value="">Sélectionner...</option>
                                <option value="cash">Espèces</option>
                                <option value="bank_transfer">Virement bancaire</option>
                                <option value="check">Chèque</option>
                                <option value="mobile_money">Mobile Money</option>
                                <option value="card">Carte bancaire</option>
                                <option value="other">Autre</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Référence de transaction</label>
                            <input type="text" name="transaction_reference" class="form-control" 
                                   placeholder="Ex: TRX123456">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Compte bancaire</label>
                            <select name="bank_account_id" class="form-select">
                                <option value="">Aucun</option>
                                <?php $__currentLoopData = \App\Models\BankAccount::where('status', 'active')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $account): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($account->id); ?>">
                                        <?php echo e($account->account_name); ?> - <?php echo e($account->account_number); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Notes</label>
                            <textarea name="notes" class="form-control" rows="3" placeholder="Notes supplémentaires..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-check"></i> Enregistrer le paiement
                        </button>
                    </div>
                </div>
            </form>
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
<?php endif; ?><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/receivables/show.blade.php ENDPATH**/ ?>