

<?php $__env->startSection('title', 'Devis ' . $quote->quote_number); ?>

<?php $__env->startSection('content'); ?>
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h2 mb-0">
                        <i class="fas fa-file-alt"></i> <?php echo e($quote->quote_number); ?>

                    </h1>
                    <small class="text-muted">Créé le <?php echo e($quote->created_at->format('d/m/Y à H:i')); ?></small>
                </div>
                <div class="btn-group">
                    <a href="<?php echo e(route('quotes.print', $quote)); ?>" class="btn btn-outline-secondary" target="_blank">
                        <i class="fas fa-print"></i> Imprimer
                    </a>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update', $quote)): ?>
                    <?php if($quote->status === 'pending'): ?>
                        <a href="<?php echo e(route('quotes.edit', $quote)); ?>" class="btn btn-outline-warning">
                            <i class="fas fa-edit"></i> Modifier
                        </a>
                    <?php endif; ?>
                    <?php endif; ?>
                    <?php if($quote->status === 'pending'): ?>
                        <button type="button" class="btn btn-success" onclick="showConvertModal()">
                            <i class="fas fa-exchange-alt"></i> Convertir en vente
                        </button>
                    <?php endif; ?>
                    <a href="<?php echo e(route('quotes.index')); ?>" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Retour
                    </a>
                </div>
            </div>

            <!-- Informations principales du devis -->
            <div class="row mb-4">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-info-circle"></i> Informations du devis
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Numéro:</strong> <?php echo e($quote->quote_number); ?></p>
                                    <p><strong>Date:</strong> <?php echo e($quote->quote_date->format('d/m/Y')); ?></p>
                                    <p><strong>Valide jusqu'au:</strong> 
                                        <?php if($quote->valid_until): ?>
                                            <?php echo e($quote->valid_until->format('d/m/Y')); ?>

                                            <?php if($quote->isExpired()): ?>
                                                <span class="badge bg-danger ms-2">Expiré</span>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="text-muted">Non définie</span>
                                        <?php endif; ?>
                                    </p>
                                    <p><strong>Commercial:</strong> <?php echo e($quote->user->name ?? 'N/A'); ?></p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong>Client:</strong> 
                                        <?php if($quote->customer): ?>
                                            <?php echo e($quote->customer->name); ?>

                                        <?php else: ?>
                                            <span class="text-muted">Client anonyme</span>
                                        <?php endif; ?>
                                    </p>
                                    <?php if($quote->customer && $quote->customer->email): ?>
                                    <p><strong>Email:</strong> <?php echo e($quote->customer->email); ?></p>
                                    <?php endif; ?>
                                    <?php if($quote->customer && $quote->customer->phone): ?>
                                    <p><strong>Téléphone:</strong> <?php echo e($quote->customer->phone); ?></p>
                                    <?php endif; ?>
                                    <p><strong>Statut:</strong> 
                                        <?php switch($quote->status):
                                            case ('pending'): ?>
                                                <span class="badge bg-warning">En attente</span>
                                                <?php break; ?>
                                            <?php case ('approved'): ?>
                                                <span class="badge bg-success">Approuvé</span>
                                                <?php break; ?>
                                            <?php case ('rejected'): ?>
                                                <span class="badge bg-danger">Rejeté</span>
                                                <?php break; ?>
                                            <?php case ('expired'): ?>
                                                <span class="badge bg-secondary">Expiré</span>
                                                <?php break; ?>
                                            <?php case ('converted'): ?>
                                                <span class="badge bg-info">Converti</span>
                                                <?php break; ?>
                                        <?php endswitch; ?>
                                    </p>
                                </div>
                            </div>

                            <?php if($quote->notes): ?>
                            <div class="mt-3">
                                <p><strong>Notes:</strong></p>
                                <p class="text-muted"><?php echo e($quote->notes); ?></p>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Résumé financier -->
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-calculator"></i> Résumé financier
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Sous-total:</span>
                                <span><?php echo e(number_format($quote->subtotal_amount, 0, ',', ' ')); ?> FCFA</span>
                            </div>
                            <?php if($quote->discount_amount > 0): ?>
                            <div class="d-flex justify-content-between mb-2 text-danger">
                                <span>Remise:</span>
                                <span>-<?php echo e(number_format($quote->discount_amount, 0, ',', ' ')); ?> FCFA</span>
                            </div>
                            <?php endif; ?>
                            <div class="d-flex justify-content-between mb-2">
                                <span>TVA (<?php echo e(config('app.tax_rate', 19.25)); ?>%):</span>
                                <span><?php echo e(number_format($quote->tax_amount, 0, ',', ' ')); ?> FCFA</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between">
                                <strong>Total:</strong>
                                <strong class="text-primary"><?php echo e(number_format($quote->total_amount, 0, ',', ' ')); ?> FCFA</strong>
                            </div>
                        </div>
                    </div>

                    <!-- Actions rapides -->
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('approve', $quote)): ?>
                    <?php if($quote->status === 'pending'): ?>
                    <div class="card mt-3">
                        <div class="card-header">
                            <h6 class="card-title mb-0">Actions rapides</h6>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <button type="button" class="btn btn-success btn-sm" onclick="updateStatus('approved')">
                                    <i class="fas fa-check"></i> Approuver
                                </button>
                                <button type="button" class="btn btn-danger btn-sm" onclick="updateStatus('rejected')">
                                    <i class="fas fa-times"></i> Rejeter
                                </button>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Articles du devis -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-list"></i> Articles (<?php echo e($quote->items->count()); ?>)
                    </h5>
                </div>
                <div class="card-body">
                    <?php if($quote->items->count() > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>Article</th>
                                        <th class="text-center">Quantité</th>
                                        <th class="text-end">Prix Unit.</th>
                                        <th class="text-end">Remise</th>
                                        <th class="text-end">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $quote->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td>
                                            <strong><?php echo e($item->product->name); ?></strong>
                                            <?php if($item->product->code): ?>
                                                <br><small class="text-muted">Code: <?php echo e($item->product->code); ?></small>
                                            <?php endif; ?>
                                            <?php if($item->description): ?>
                                                <br><small class="text-muted"><?php echo e($item->description); ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center"><?php echo e(number_format($item->quantity, 0, ',', ' ')); ?></td>
                                        <td class="text-end"><?php echo e(number_format($item->unit_price, 0, ',', ' ')); ?> FCFA</td>
                                        <td class="text-end">
                                            <?php if($item->discount_amount > 0): ?>
                                                <?php echo e(number_format($item->discount_amount, 0, ',', ' ')); ?> FCFA
                                            <?php elseif($item->discount_percentage > 0): ?>
                                                <?php echo e($item->discount_percentage); ?>%
                                            <?php else: ?>
                                                -
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end">
                                            <strong><?php echo e(number_format($item->total_price, 0, ',', ' ')); ?> FCFA</strong>
                                        </td>
                                    </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                            <h5>Aucun article</h5>
                            <p class="text-muted">Ce devis ne contient aucun article.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Conditions et termes -->
            <?php if($quote->terms || $quote->payment_terms): ?>
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-file-contract"></i> Conditions
                    </h5>
                </div>
                <div class="card-body">
                    <?php if($quote->terms): ?>
                    <div class="mb-3">
                        <h6>Conditions générales:</h6>
                        <p class="text-muted"><?php echo nl2br(e($quote->terms)); ?></p>
                    </div>
                    <?php endif; ?>
                    
                    <?php if($quote->payment_terms): ?>
                    <div>
                        <h6>Conditions de paiement:</h6>
                        <p class="text-muted"><?php echo e($quote->payment_terms); ?></p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Historique des ventes liées (si le devis a été converti) -->
            <?php if($quote->status === 'converted' && $quote->sales->count() > 0): ?>
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-shopping-cart"></i> Ventes associées
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Vente #</th>
                                    <th>Date</th>
                                    <th>Montant</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $quote->sales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sale): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td>#<?php echo e($sale->id); ?></td>
                                    <td><?php echo e($sale->created_at->format('d/m/Y H:i')); ?></td>
                                    <td><?php echo e(number_format($sale->total_amount, 0, ',', ' ')); ?> FCFA</td>
                                    <td>
                                        <a href="<?php echo e(route('sales.show', $sale)); ?>" class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-eye"></i> Voir
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal de conversion en vente -->
<div class="modal fade" id="convertModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Convertir en vente</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Êtes-vous sûr de vouloir convertir ce devis en vente ?</p>
                <p class="text-muted small">Cette action créera une nouvelle vente et marquera le devis comme converti.</p>
                
                <div class="mb-3">
                    <label for="payment_method" class="form-label">Mode de paiement *</label>
                    <select id="payment_method" class="form-select" required>
                        <option value="">Choisir un mode de paiement</option>
                        <option value="cash">Espèces</option>
                        <option value="card">Carte bancaire</option>
                        <option value="mobile_money">Mobile Money</option>
                        <option value="check">Chèque</option>
                        <option value="bank_transfer">Virement bancaire</option>
                    </select>
                </div>
                
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i>
                    <strong>Attention:</strong> Les stocks des produits seront automatiquement mis à jour lors de la conversion.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-success" id="confirmConvert" disabled>
                    <i class="fas fa-exchange-alt"></i> Convertir
                </button>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
function showConvertModal() {
    const modal = new bootstrap.Modal(document.getElementById('convertModal'));
    modal.show();
}

// Activer le bouton de conversion seulement si un mode de paiement est sélectionné
document.getElementById('payment_method').addEventListener('change', function() {
    const confirmBtn = document.getElementById('confirmConvert');
    confirmBtn.disabled = !this.value;
});

// Conversion en vente
document.getElementById('confirmConvert').addEventListener('click', function() {
    const paymentMethod = document.getElementById('payment_method').value;
    
    if (!paymentMethod) {
        alert('Veuillez sélectionner un mode de paiement.');
        return;
    }
    
    this.disabled = true;
    this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Conversion...';
    
    fetch(`<?php echo e(route('quotes.convertToSale', $quote)); ?>`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
        },
        body: JSON.stringify({
            payment_method: paymentMethod
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Devis converti en vente avec succès!');
            if (data.sale_url) {
                window.location.href = data.sale_url;
            } else {
                window.location.reload();
            }
        } else {
            alert('Erreur: ' + data.message);
            this.disabled = false;
            this.innerHTML = '<i class="fas fa-exchange-alt"></i> Convertir';
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('Une erreur est survenue lors de la conversion.');
        this.disabled = false;
        this.innerHTML = '<i class="fas fa-exchange-alt"></i> Convertir';
    });
});

// Changer le statut du devis
function updateStatus(newStatus) {
    if (!confirm('Êtes-vous sûr de vouloir changer le statut de ce devis ?')) {
        return;
    }
    
    fetch(`<?php echo e(route('quotes.updateStatus', $quote)); ?>`, {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
        },
        body: JSON.stringify({
            status: newStatus
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            window.location.reload();
        } else {
            alert('Erreur: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('Une erreur est survenue.');
    });
}
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/quotes/show.blade.php ENDPATH**/ ?>