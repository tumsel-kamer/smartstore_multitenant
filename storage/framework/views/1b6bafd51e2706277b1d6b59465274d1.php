

<?php $__env->startSection('title', 'Détails de la créance'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="bi bi-receipt"></i> Créance <?php echo e($receivable->reference); ?>

            </h1>
            <small class="text-muted">Détails et historique de paiement</small>
        </div>
        <div>
            <a href="<?php echo e(route('receivables.index')); ?>" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Retour
            </a>
            <?php if($receivable->status !== 'paid' && $receivable->status !== 'cancelled'): ?>
                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#paymentModal">
                    <i class="bi bi-cash-coin"></i> Enregistrer un paiement
                </button>
                <a href="<?php echo e(route('receivables.edit', $receivable)); ?>" class="btn btn-primary">
                    <i class="bi bi-pencil"></i> Modifier
                </a>
            <?php endif; ?>
        </div>
    </div>

    <div class="row">
        <!-- Informations principales -->
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informations de la créance</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">Référence:</th>
                                    <td><strong><?php echo e($receivable->reference); ?></strong></td>
                                </tr>
                                <tr>
                                    <th>Statut:</th>
                                    <td>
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
                                    </td>
                                </tr>
                                <tr>
                                    <th>Client:</th>
                                    <td>
                                        <strong>
                                            <a href="<?php echo e(route('customers.show', $receivable->customer)); ?>" class="text-decoration-none">
                                                <?php echo e($receivable->customer->name); ?>

                                            </a>
                                        </strong>
                                        <?php if($receivable->customer->email): ?>
                                            <br><small class="text-muted"><?php echo e($receivable->customer->email); ?></small>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php if($receivable->sale): ?>
                                    <tr>
                                        <th>Vente liée:</th>
                                        <td>
                                            <a href="<?php echo e(route('sales.show', $receivable->sale)); ?>" class="text-decoration-none">
                                                <?php echo e($receivable->sale->reference); ?>

                                            </a>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">Date d'émission:</th>
                                    <td><?php echo e($receivable->issue_date->format('d/m/Y')); ?></td>
                                </tr>
                                <tr>
                                    <th>Date d'échéance:</th>
                                    <td class="<?php echo e($receivable->isOverdue() ? 'text-danger fw-bold' : ''); ?>">
                                        <?php echo e($receivable->due_date->format('d/m/Y')); ?>

                                        <?php if($receivable->isOverdue()): ?>
                                            <br><small>(<?php echo e($receivable->days_overdue); ?> jours de retard)</small>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php if($receivable->paid_date): ?>
                                    <tr>
                                        <th>Date de paiement:</th>
                                        <td class="text-success fw-bold"><?php echo e($receivable->paid_date->format('d/m/Y')); ?></td>
                                    </tr>
                                <?php endif; ?>
                                <tr>
                                    <th>Créé le:</th>
                                    <td><?php echo e($receivable->created_at->format('d/m/Y H:i')); ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <?php if($receivable->description): ?>
                        <hr>
                        <div class="row">
                            <div class="col-12">
                                <h6 class="text-muted">Description</h6>
                                <p class="mb-0"><?php echo e($receivable->description); ?></p>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if($receivable->notes): ?>
                        <hr>
                        <div class="row">
                            <div class="col-12">
                                <h6 class="text-muted">Notes internes</h6>
                                <p class="mb-0"><?php echo e($receivable->notes); ?></p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Historique des paiements -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="bi bi-clock-history"></i> Historique des paiements
                    </h6>
                </div>
                <div class="card-body">
                    <?php if($receivable->payments->count() > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Référence</th>
                                        <th>Date</th>
                                        <th>Montant</th>
                                        <th>Méthode</th>
                                        <th>Notes</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $receivable->payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td><strong><?php echo e($payment->payment_reference); ?></strong></td>
                                            <td>
                                                <?php echo e($payment->payment_date->format('d/m/Y')); ?>

                                                <br><small class="text-muted"><?php echo e($payment->payment_date->diffForHumans()); ?></small>
                                            </td>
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
                                <tfoot class="table-light">
                                    <tr>
                                        <th colspan="2">Total payé</th>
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
                            <i class="bi bi-wallet text-muted" style="font-size: 3rem;"></i>
                            <p class="text-muted mt-3">Aucun paiement enregistré</p>
                            <?php if($receivable->status !== 'paid' && $receivable->status !== 'cancelled'): ?>
                                <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#paymentModal">
                                    <i class="bi bi-plus-circle"></i> Enregistrer le premier paiement
                                </button>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Résumé financier -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-primary text-white">
                    <h6 class="m-0 font-weight-bold">Résumé financier</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3">
                        <span>Montant total</span>
                        <strong><?php echo e(number_format($receivable->total_amount, 0, ',', ' ')); ?> FCFA</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span>Montant payé</span>
                        <strong class="text-success"><?php echo e(number_format($receivable->paid_amount, 0, ',', ' ')); ?> FCFA</strong>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <span class="fw-bold">Reste à payer</span>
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

            <!-- Informations client -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informations client</h6>
                </div>
                <div class="card-body">
                    <table class="table table-borderless table-sm">
                        <tr>
                            <th>Nom:</th>
                            <td><?php echo e($receivable->customer->name); ?></td>
                        </tr>
                        <tr>
                            <th>Email:</th>
                            <td><?php echo e($receivable->customer->email ?? 'N/A'); ?></td>
                        </tr>
                        <tr>
                            <th>Téléphone:</th>
                            <td><?php echo e($receivable->customer->phone ?? 'N/A'); ?></td>
                        </tr>
                        <tr>
                            <th>Adresse:</th>
                            <td><?php echo e($receivable->customer->address ?? 'N/A'); ?></td>
                        </tr>
                    </table>
                    
                    <div class="mt-3">
                        <a href="<?php echo e(route('customers.show', $receivable->customer)); ?>" class="btn btn-outline-primary btn-sm w-100">
                            <i class="bi bi-person"></i> Voir le profil client
                        </a>
                    </div>
                </div>
            </div>

            <!-- Actions rapides -->
            <?php if($receivable->status !== 'paid' && $receivable->status !== 'cancelled'): ?>
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Actions rapides</h6>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#paymentModal">
                                <i class="bi bi-cash-coin"></i> Enregistrer un paiement
                            </button>

                            <?php if($receivable->isOverdue()): ?>
                                <form action="<?php echo e(route('receivables.sendReminder', $receivable)); ?>" method="POST">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="btn btn-warning w-100">
                                        <i class="bi bi-envelope"></i> Envoyer une relance
                                    </button>
                                </form>
                            <?php endif; ?>

                            <?php if($receivable->paid_amount == 0): ?>
                                <form action="<?php echo e(route('receivables.cancel', $receivable)); ?>" method="POST" 
                                      onsubmit="return confirm('Êtes-vous sûr de vouloir annuler cette créance ?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PATCH'); ?>
                                    <button type="submit" class="btn btn-outline-danger w-100">
                                        <i class="bi bi-x-circle"></i> Annuler la créance
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Informations de relance -->
            <?php if($receivable->reminder_count > 0): ?>
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="bi bi-bell"></i> Relances
                        </h6>
                    </div>
                    <div class="card-body">
                        <p class="mb-2">
                            <strong>Nombre de relances:</strong> 
                            <span class="badge bg-warning"><?php echo e($receivable->reminder_count); ?></span>
                        </p>
                        <?php if($receivable->last_reminder_date): ?>
                            <p class="mb-0">
                                <strong>Dernière relance:</strong><br>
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

<!-- Modal de paiement -->
<div class="modal fade" id="paymentModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="<?php echo e(route('receivables.payments.store', $receivable)); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">
                        <i class="bi bi-cash-coin"></i> Enregistrer un paiement
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info">
                        <strong>Montant restant:</strong> <?php echo e(number_format($receivable->remaining_amount, 0, ',', ' ')); ?> FCFA
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Montant du paiement <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number" name="amount" class="form-control" required 
                                   min="1" max="<?php echo e($receivable->remaining_amount); ?>" step="0.01">
                            <span class="input-group-text">FCFA</span>
                        </div>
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
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Annuler
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle"></i> Enregistrer le paiement
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/receivables/show.blade.php ENDPATH**/ ?>