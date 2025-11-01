

<?php $__env->startSection('title', 'Créer un Retour de Commande'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">
                    <i class="fas fa-plus me-2"></i>Créer un Retour de Commande
                </h1>
                <a href="<?php echo e(route('order-returns.index')); ?>" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i>Retour à la liste
                </a>
            </div>

            <?php if($errors->any()): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Erreurs de validation :</strong>
                    <ul class="mb-0 mt-2">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="row">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-body">
                            <form method="POST" action="<?php echo e(route('orders-returns.store')); ?>" id="returnForm">
                                <?php echo csrf_field(); ?>
                                
                                <!-- Order Selection -->
                                <div class="mb-4">
                                    <label for="order_id" class="form-label">Sélectionner une commande *</label>
                                    <div class="input-group">
                                        <select name="order_id" id="order_id" class="form-select" required>
                                            <option value="">-- Choisir une commande --</option>
                                            <?php if(isset($order) && $order): ?>
                                                <option value="<?php echo e($order->id); ?>" selected>
                                                    Commande #<?php echo e($order->id); ?> - <?php echo e($order->created_at->format('d/m/Y')); ?>

                                                </option>
                                            <?php elseif(isset($orders) && $orders->count() > 0): ?>
                                                <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <option value="<?php echo e($order->id); ?>">
                                                        Commande #<?php echo e($order->id); ?> - <?php echo e($order->created_at->format('d/m/Y')); ?> 
                                                        (<?php echo e($order->customer->name ?? 'N/A'); ?>)
                                                    </option>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            <?php endif; ?>
                                        </select>
                                        <button type="button" class="btn btn-outline-secondary" id="loadOrderBtn">
                                            <i class="fas fa-search"></i> Charger
                                        </button>
                                    </div>
                                    <small class="form-text text-muted">
                                        Sélectionnez la commande pour laquelle vous souhaitez créer un retour.
                                    </small>
                                </div>

                                <!-- Order Details (Hidden initially) -->
                                <div id="orderDetails" style="display: none;">
                                    <div class="card bg-light mb-4">
                                        <div class="card-header">
                                            <h5 class="mb-0">Détails de la commande</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <p><strong>Numéro de commande :</strong> <span id="orderNumber"></span></p>
                                                    <p><strong>Date :</strong> <span id="orderDate"></span></p>
                                                </div>
                                                <div class="col-md-6">
                                                    <p><strong>Total :</strong> <span id="orderTotal"></span></p>
                                                    <p><strong>Statut :</strong> <span id="orderStatus"></span></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Items to Return -->
                                    <div class="mb-4">
                                        <label class="form-label">Articles à retourner *</label>
                                        <div id="orderItems">
                                            <!-- Items will be loaded here via AJAX -->
                                        </div>
                                    </div>

                                    <!-- Notes -->
                                    <div class="mb-4">
                                        <label for="notes" class="form-label">Notes additionnelles</label>
                                        <textarea name="notes" id="notes" class="form-control" rows="3" 
                                                  placeholder="Ajoutez des notes ou commentaires sur ce retour..."><?php echo e(old('notes')); ?></textarea>
                                    </div>

                                    <div class="d-flex justify-content-end">
                                        <button type="button" class="btn btn-secondary me-2" onclick="window.history.back()">
                                            Annuler
                                        </button>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save me-1"></i>Créer le retour
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-info-circle me-2"></i>Informations
                            </h5>
                        </div>
                        <div class="card-body">
                            <h6 class="text-muted">Processus de retour :</h6>
                            <ol class="small">
                                <li>Sélectionnez une commande</li>
                                <li>Choisissez les articles à retourner</li>
                                <li>Spécifiez les quantités et raisons</li>
                                <li>Le retour sera en attente d'approbation</li>
                                <li>Une fois approuvé, le stock sera automatiquement restauré</li>
                            </ol>

                            <hr>

                            <h6 class="text-muted">Notes importantes :</h6>
                            <ul class="small">
                                <li>Vous ne pouvez retourner plus que la quantité achetée</li>
                                <li>Les retours nécessitent une approbation</li>
                                <li>Le stock est restauré uniquement après approbation</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const orderSelect = document.getElementById('order_id');
    const loadOrderBtn = document.getElementById('loadOrderBtn');
    const orderDetails = document.getElementById('orderDetails');
    const orderItems = document.getElementById('orderItems');

    // Load order details when order is selected
    function loadOrderDetails() {
        const orderId = orderSelect.value;
        if (!orderId) {
            orderDetails.style.display = 'none';
            return;
        }

        // Show loading state
        loadOrderBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Chargement...';
        loadOrderBtn.disabled = true;

        fetch(`<?php echo e(url('api/orders')); ?>/${orderId}/details`)
            .then(response => response.json())
            .then(data => {
                // Populate order details
                document.getElementById('orderNumber').textContent = '#' + data.id;
                document.getElementById('orderDate').textContent = new Date(data.created_at).toLocaleDateString('fr-FR');
                document.getElementById('orderTotal').textContent = data.total_price + ' €';
                document.getElementById('orderStatus').textContent = data.status;

                // Populate items
                orderItems.innerHTML = '';
                data.items.forEach((item, index) => {
                    const itemHtml = `
                        <div class="card mb-3">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-md-4">
                                        <strong>${item.product.name}</strong>
                                        <br><small class="text-muted">Prix: ${item.price}€</small>
                                    </div>
                                    <div class="col-md-2">
                                        <span class="badge bg-info">Acheté: ${item.quantity}</span>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small">Quantité à retourner</label>
                                        <input type="number" name="items[${index}][quantity_returned]" 
                                               class="form-control form-control-sm" 
                                               min="1" max="${item.quantity}" placeholder="0">
                                        <input type="hidden" name="items[${index}][product_id]" value="${item.product_id}">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small">Raison</label>
                                        <select name="items[${index}][reason]" class="form-select form-select-sm">
                                            <option value="">-- Choisir --</option>
                                            <option value="defective">Défectueux</option>
                                            <option value="wrong_item">Mauvais article</option>
                                            <option value="customer_change_mind">Changement d'avis</option>
                                            <option value="damaged">Endommagé</option>
                                            <option value="other">Autre</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                    orderItems.innerHTML += itemHtml;
                });

                orderDetails.style.display = 'block';
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Erreur lors du chargement des détails de la commande.');
            })
            .finally(() => {
                loadOrderBtn.innerHTML = '<i class="fas fa-search"></i> Charger';
                loadOrderBtn.disabled = false;
            });
    }

    // Event listeners
    loadOrderBtn.addEventListener('click', loadOrderDetails);
    orderSelect.addEventListener('change', function() {
        if (this.value) {
            loadOrderDetails();
        } else {
            orderDetails.style.display = 'none';
        }
    });

    // Load order details if order is pre-selected
    if (orderSelect.value) {
        loadOrderDetails();
    }
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/orders-returns/create-global.blade.php ENDPATH**/ ?>