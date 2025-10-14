

<?php $__env->startSection('title', 'Créer un Devis/Proforma'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="fas fa-file-invoice me-2"></i>
                        <span id="form-title"><?php echo e(isset($documentType) && $documentType === 'proforma' ? 'Créer une Facture Proforma' : 'Créer un Devis'); ?></span>
                    </h4>
                    
                    <!-- TOGGLE DEVIS/PROFORMA -->
                    <div class="d-flex align-items-center gap-3">
                        <div class="form-check form-switch m-0">
                            <input class="form-check-input" type="checkbox" id="documentTypeToggle" role="switch" style="cursor: pointer;" <?php echo e(isset($documentType) && $documentType === 'proforma' ? 'checked' : ''); ?>>
                            <label class="form-check-label ms-2" for="documentTypeToggle" id="toggle-label" style="cursor: pointer; user-select: none; color: white; font-size: 0.95rem; margin-bottom: 0;">
                                <?php echo e(isset($documentType) && $documentType === 'proforma' ? 'Passer en Devis' : 'Passer en Proforma'); ?>

                            </label>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <form method="POST" action="<?php echo e(route('quotes.store')); ?>" id="quote-form">
                        <?php echo csrf_field(); ?>

                        <!-- Champ caché pour le type de document -->
                        <input type="hidden" name="document_type" id="document_type" value="devis">

                        <!-- Informations du document -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h5 class="card-title">
                                            <i class="fas fa-info-circle text-primary me-2"></i>
                                            Informations du document
                                        </h5>
                                        
                                        <div class="mb-3">
                                            <label for="reference" class="form-label">
                                                Référence <span id="ref-type">Devis</span>
                                                <span class="text-danger">*</span>
                                            </label>
                                            <input type="text" class="form-control <?php $__errorArgs = ['reference'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                                   id="reference" name="reference" 
                                                   value="<?php echo e(old('reference', 'DEV-' . date('YmdHis'))); ?>" required>
                                            <?php $__errorArgs = ['reference'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div>

                                        <div class="mb-3">
                                            <label for="quote_date" class="form-label">
                                                Date <span class="text-danger">*</span>
                                            </label>
                                            <input type="date" class="form-control <?php $__errorArgs = ['quote_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                                   id="quote_date" name="quote_date" 
                                                   value="<?php echo e(old('quote_date', date('Y-m-d'))); ?>" required>
                                            <?php $__errorArgs = ['quote_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div>

                                        <div class="mb-3">
                                            <label for="valid_until" class="form-label">
                                                Valide jusqu'au <span class="text-danger">*</span>
                                            </label>
                                            <input type="date" class="form-control <?php $__errorArgs = ['valid_until'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                                   id="valid_until" name="valid_until" 
                                                   value="<?php echo e(old('valid_until', date('Y-m-d', strtotime('+30 days')))); ?>" required>
                                            <?php $__errorArgs = ['valid_until'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h5 class="card-title">
                                            <i class="fas fa-user text-success me-2"></i>
                                            Informations Client
                                        </h5>
                                        
                                        <div class="mb-3">
                                            <label for="customer_search" class="form-label">
                                                Client <span class="text-danger">*</span>
                                            </label>
                                            <div class="position-relative">
                                                <input type="text" class="form-control customer-search <?php $__errorArgs = ['customer_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                                       id="customer_search" 
                                                       placeholder="Rechercher un client..." 
                                                       autocomplete="off">
                                                <input type="hidden" id="customer_id" name="customer_id" value="<?php echo e(old('customer_id')); ?>">
                                                <div class="customer-dropdown position-absolute w-100 bg-white border rounded mt-1" 
                                                     style="display:none; max-height:250px; overflow-y:auto; z-index:1000;">
                                                </div>
                                            </div>
                                            <?php $__errorArgs = ['customer_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                            <small class="form-text text-muted">
                                                Tapez pour rechercher un client existant ou créez-en un nouveau
                                            </small>
                                        </div>

                                        <div class="mb-3">
                                            <label for="notes" class="form-label">Notes</label>
                                            <textarea class="form-control <?php $__errorArgs = ['notes'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                                      id="notes" name="notes" rows="4" 
                                                      placeholder="Notes additionnelles..."><?php echo e(old('notes')); ?></textarea>
                                            <?php $__errorArgs = ['notes'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Produits/Services -->
                        <div class="card mb-4">
                            <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">
                                    <i class="fas fa-boxes me-2"></i>
                                    Produits / Services
                                </h5>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="apply_tax" name="apply_tax" 
                                           value="1" <?php echo e(old('apply_tax', true) ? 'checked' : ''); ?>>
                                    <label class="form-check-label" for="apply_tax" style="color: white;">
                                        Appliquer TVA 19.25%
                                    </label>
                                </div>
                            </div>
                            <div class="card-body">
                                <div id="items-container">
                                    <!-- Les lignes de produits seront ajoutées ici par JavaScript -->
                                </div>
                                <button type="button" class="btn btn-outline-primary" id="add-item-btn">
                                    <i class="fas fa-plus me-2"></i>Ajouter un produit
                                </button>
                            </div>
                        </div>

                        <!-- Totaux -->
                        <div class="row">
                            <div class="col-md-6 offset-md-6">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <table class="table table-borderless mb-0">
                                            <tr>
                                                <td class="text-end"><strong>Sous-total:</strong></td>
                                                <td class="text-end" id="subtotal">0 FCFA</td>
                                            </tr>
                                            <tr id="tax-row">
                                                <td class="text-end"><strong>TVA (19.25%):</strong></td>
                                                <td class="text-end" id="tax">0 FCFA</td>
                                            </tr>
                                            <tr class="border-top">
                                                <td class="text-end"><h5><strong>Total:</strong></h5></td>
                                                <td class="text-end"><h5 class="text-primary" id="total">0 FCFA</h5></td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Boutons d'action -->
                        <div class="row mt-4">
                            <div class="col-md-12 text-end">
                                <a href="<?php echo e(route('quotes.index')); ?>" class="btn btn-secondary">
                                    <i class="fas fa-times me-2"></i>Annuler
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>
                                    <span id="submit-text">Créer le Devis</span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal pour création rapide de client -->
<div class="modal fade" id="quickCustomerModal" tabindex="-1" aria-labelledby="quickCustomerModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="quickCustomerModalLabel">Créer un nouveau client</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="quickCustomerForm">
                    <?php echo csrf_field(); ?>
                    <div class="mb-3">
                        <label for="quick_customer_name" class="form-label">Nom du client <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="quick_customer_name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="quick_customer_email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="quick_customer_email" name="email" placeholder="email@exemple.com">
                    </div>
                    <div class="mb-3">
                        <label for="quick_customer_phone" class="form-label">Téléphone</label>
                        <input type="text" class="form-control" id="quick_customer_phone" name="phone" placeholder="+225 XX XX XX XX">
                    </div>
                    <div class="mb-3">
                        <label for="quick_customer_company" class="form-label">Entreprise</label>
                        <input type="text" class="form-control" id="quick_customer_company" name="company" placeholder="Nom de l'entreprise">
                    </div>
                    <div class="mb-3">
                        <label for="quick_customer_address" class="form-label">Adresse</label>
                        <textarea class="form-control" id="quick_customer_address" name="address" rows="2" placeholder="Adresse complète..."></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-primary" id="saveQuickCustomer">
                    <i class="fas fa-save me-2"></i>Créer le client
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal pour création rapide de produit -->
<div class="modal fade" id="quickProductModal" tabindex="-1" aria-labelledby="quickProductModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="quickProductModalLabel">Créer un nouveau produit</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="quickProductForm">
                    <?php echo csrf_field(); ?>
                    <div class="mb-3">
                        <label for="quick_name" class="form-label">Nom du produit <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="quick_name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="quick_code" class="form-label">Code produit</label>
                        <input type="text" class="form-control" id="quick_code" name="code" placeholder="Laissé vide pour génération automatique">
                    </div>
                    <div class="mb-3">
                        <label for="quick_category_id" class="form-label">Catégorie</label>
                        <select class="form-select" id="quick_category_id" name="category_id">
                            <option value="">-- Sans catégorie --</option>
                            <?php $__currentLoopData = $categories ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($category->id); ?>"><?php echo e($category->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="quick_selling_price" class="form-label">Prix de vente (FCFA) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="quick_selling_price" name="selling_price" step="0.01" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label for="quick_quantity" class="form-label">Stock initial</label>
                        <input type="number" class="form-control" id="quick_quantity" name="quantity" value="0" min="0">
                    </div>
                    <div class="mb-3">
                        <label for="quick_description" class="form-label">Description</label>
                        <textarea class="form-control" id="quick_description" name="description" rows="2" placeholder="Description optionnelle..."></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-primary" id="saveQuickProduct">
                    <i class="fas fa-save me-2"></i>Créer le produit
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Données des produits et clients en JSON -->
<script type="application/json" id="products-data">
<?php echo json_encode($products ?? []); ?>

</script>

<script type="application/json" id="customers-data">
<?php echo json_encode($customers ?? []); ?>

</script>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const productsJSON = document.getElementById('products-data').textContent;
    const allProducts = JSON.parse(productsJSON);
    
    const customersJSON = document.getElementById('customers-data').textContent;
    const allCustomers = JSON.parse(customersJSON);

    const toggle = document.getElementById('documentTypeToggle');
    const formTitle = document.getElementById('form-title');
    const toggleLabel = document.getElementById('toggle-label');
    const documentTypeInput = document.getElementById('document_type');
    const referenceInput = document.getElementById('reference');
    const refType = document.getElementById('ref-type');
    const submitText = document.getElementById('submit-text');
    const applyTaxCheckbox = document.getElementById('apply_tax');
    const taxRow = document.getElementById('tax-row');

    // Gestion du toggle Devis/Proforma
    toggle.addEventListener('change', function() {
        if (this.checked) {
            formTitle.textContent = 'Créer une Facture Proforma';
            toggleLabel.textContent = 'Passer en Devis';
            documentTypeInput.value = 'proforma';
            refType.textContent = 'Proforma';
            submitText.textContent = 'Créer la Proforma';
            
            const currentRef = referenceInput.value;
            if (currentRef.startsWith('DEV-')) {
                referenceInput.value = currentRef.replace('DEV-', 'PRO-');
            }
        } else {
            formTitle.textContent = 'Créer un Devis';
            toggleLabel.textContent = 'Passer en Proforma';
            documentTypeInput.value = 'devis';
            refType.textContent = 'Devis';
            submitText.textContent = 'Créer le Devis';
            
            const currentRef = referenceInput.value;
            if (currentRef.startsWith('PRO-')) {
                referenceInput.value = currentRef.replace('PRO-', 'DEV-');
            }
        }
    });

    // Gestion de la TVA optionnelle
    applyTaxCheckbox.addEventListener('change', function() {
        taxRow.style.display = this.checked ? '' : 'none';
        calculateGrandTotal();
    });

    if (!applyTaxCheckbox.checked) {
        taxRow.style.display = 'none';
    }

    // ==================== GESTION DES CLIENTS ====================
    const customerSearch = document.getElementById('customer_search');
    const customerIdField = document.getElementById('customer_id');
    const customerDropdown = document.querySelector('.customer-dropdown');

    customerSearch.addEventListener('input', function(e) {
        const query = e.target.value.toLowerCase().trim();
        customerDropdown.innerHTML = '';
        
        if (query.length < 1) {
            customerDropdown.style.display = 'none';
            return;
        }

        const filtered = allCustomers.filter(c => 
            c.name.toLowerCase().includes(query) || 
            (c.email && c.email.toLowerCase().includes(query)) ||
            (c.company && c.company.toLowerCase().includes(query)) ||
            (c.phone && c.phone.includes(query))
        );

        if (filtered.length === 0) {
            // Aucun client trouvé - proposer de créer un nouveau client
            const createOption = document.createElement('div');
            createOption.className = 'p-2 border-bottom cursor-pointer bg-warning text-dark';
            createOption.style.cursor = 'pointer';
            createOption.innerHTML = `
                <div class="d-flex align-items-center">
                    <i class="fas fa-user-plus me-2"></i>
                    <div>
                        <strong>Créer un nouveau client: "${query}"</strong><br>
                        <small>Cliquez ici pour créer ce client</small>
                    </div>
                </div>
            `;
            createOption.addEventListener('click', function() {
                openQuickCustomerModal(query);
            });
            customerDropdown.appendChild(createOption);
        } else {
            // Afficher les clients existants
            filtered.slice(0, 10).forEach(customer => {
                const option = document.createElement('div');
                option.className = 'p-2 border-bottom cursor-pointer hover-bg-light';
                option.style.cursor = 'pointer';
                let customerInfo = `<strong>${customer.name}</strong>`;
                if (customer.company) customerInfo += ` - ${customer.company}`;
                if (customer.phone) customerInfo += `<br><small class="text-muted">📞 ${customer.phone}</small>`;
                if (customer.email) customerInfo += `<br><small class="text-muted">📧 ${customer.email}</small>`;
                
                option.innerHTML = customerInfo;
                option.addEventListener('click', function() {
                    customerSearch.value = customer.name;
                    customerIdField.value = customer.id;
                    customerDropdown.style.display = 'none';
                });
                customerDropdown.appendChild(option);
            });
        }
        
        customerDropdown.style.display = 'block';
    });

    customerSearch.addEventListener('blur', function() {
        setTimeout(() => {
            customerDropdown.style.display = 'none';
        }, 200);
    });

    // Fonction pour ouvrir le modal de création rapide de client
    function openQuickCustomerModal(customerName) {
        // Pré-remplir le formulaire
        document.getElementById('quick_customer_name').value = customerName;
        document.getElementById('quick_customer_email').value = '';
        document.getElementById('quick_customer_phone').value = '';
        document.getElementById('quick_customer_company').value = '';
        document.getElementById('quick_customer_address').value = '';
        
        // Afficher le modal
        const modal = new bootstrap.Modal(document.getElementById('quickCustomerModal'));
        modal.show();
    }

    // Gestion de la sauvegarde rapide du client
    document.getElementById('saveQuickCustomer').addEventListener('click', function() {
        const saveBtn = this;
        const formData = new FormData(document.getElementById('quickCustomerForm'));
        
        // Désactiver le bouton pendant la requête
        saveBtn.disabled = true;
        saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Création...';
        
        fetch('<?php echo e(route("customers.quick-store")); ?>', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Mettre à jour l'interface avec le nouveau client
                const newCustomer = data.customer;
                
                customerSearch.value = newCustomer.name;
                customerIdField.value = newCustomer.id;
                
                // Ajouter le nouveau client à la liste locale
                allCustomers.push(newCustomer);
                
                // Fermer le modal
                const modal = bootstrap.Modal.getInstance(document.getElementById('quickCustomerModal'));
                modal.hide();
                
                // Réinitialiser le formulaire
                document.getElementById('quickCustomerForm').reset();
                
                // Afficher message de succès
                showAlert('Client créé avec succès !', 'success');
            } else {
                throw new Error(data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('Erreur lors de la création du client: ' + error.message, 'error');
        })
        .finally(() => {
            // Réactiver le bouton
            saveBtn.disabled = false;
            saveBtn.innerHTML = '<i class="fas fa-save me-2"></i>Créer le client';
        });
    });

    // ==================== GESTION DES PRODUITS ====================
    // ... [Le code existant pour la gestion des produits reste inchangé] ...
    // Gestion des produits avec recherche locale et création rapide
    let itemCount = 0;
    let currentSearchInput = null;
    
    document.getElementById('add-item-btn').addEventListener('click', function() {
        itemCount++;
        const container = document.getElementById('items-container');
        
        const itemRow = document.createElement('div');
        itemRow.className = 'row mb-3 item-row';
        itemRow.innerHTML = `
            <div class="col-md-4">
                <div class="position-relative">
                    <input type="text" class="form-control product-search" 
                           placeholder="Rechercher un produit..." 
                           data-item="${itemCount}" autocomplete="off">
                    <input type="hidden" class="product-id" name="items[${itemCount}][product_id]" value="">
                    <div class="product-dropdown position-absolute w-100 bg-white border rounded mt-1" 
                         style="display:none; max-height:250px; overflow-y:auto; z-index:1000;">
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <input type="number" class="form-control item-quantity" 
                       name="items[${itemCount}][quantity]" 
                       placeholder="Quantité" value="1" min="0.01" step="0.01" required>
            </div>
            <div class="col-md-2">
                <input type="number" class="form-control item-price" 
                       name="items[${itemCount}][unit_price]" 
                       placeholder="Prix unitaire" step="0.01" min="0" required>
            </div>
            <div class="col-md-2">
                <input type="text" class="form-control item-total" 
                       placeholder="Total" readonly>
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-danger remove-item-btn w-100">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
            <!-- Champ description caché -->
            <input type="hidden" class="product-description" name="items[${itemCount}][description]" value="">
        `;
        
        container.appendChild(itemRow);
        
        // Événements de recherche produit
        const searchInput = itemRow.querySelector('.product-search');
        const dropdown = itemRow.querySelector('.product-dropdown');
        const productIdField = itemRow.querySelector('.product-id');
        const descriptionField = itemRow.querySelector('.product-description');
        const priceInput = itemRow.querySelector('.item-price');
        const quantityInput = itemRow.querySelector('.item-quantity');
        const removeBtn = itemRow.querySelector('.remove-item-btn');

        searchInput.addEventListener('input', function(e) {
            currentSearchInput = searchInput;
            const query = e.target.value.toLowerCase().trim();
            dropdown.innerHTML = '';
            
            if (query.length < 1) {
                dropdown.style.display = 'none';
                return;
            }

            const filtered = allProducts.filter(p => 
                p.name.toLowerCase().includes(query) || 
                (p.code && p.code.toLowerCase().includes(query))
            );

            if (filtered.length === 0) {
                // Aucun produit trouvé - proposer de créer un nouveau produit
                const createOption = document.createElement('div');
                createOption.className = 'p-2 border-bottom cursor-pointer bg-warning text-dark';
                createOption.style.cursor = 'pointer';
                createOption.innerHTML = `
                    <div class="d-flex align-items-center">
                        <i class="fas fa-plus-circle me-2"></i>
                        <div>
                            <strong>Créer un nouveau produit: "${query}"</strong><br>
                            <small>Cliquez ici pour créer ce produit</small>
                        </div>
                    </div>
                `;
                createOption.addEventListener('click', function() {
                    openQuickProductModal(query, searchInput, productIdField, descriptionField, priceInput);
                });
                dropdown.appendChild(createOption);
            } else {
                // Afficher les produits existants
                filtered.slice(0, 10).forEach(product => {
                    const option = document.createElement('div');
                    option.className = 'p-2 border-bottom cursor-pointer hover-bg-light';
                    option.style.cursor = 'pointer';
                    option.innerHTML = `
                        <strong>${product.name}</strong><br>
                        <small class="text-muted">Code: ${product.code} | Stock: ${product.quantity} | Prix: ${product.selling_price} FCFA</small>
                    `;
                    option.addEventListener('click', function() {
                        searchInput.value = product.name;
                        productIdField.value = product.id;
                        descriptionField.value = product.name;
                        priceInput.value = product.selling_price;
                        dropdown.style.display = 'none';
                        calculateItemTotal();
                    });
                    dropdown.appendChild(option);
                });
            }
            
            dropdown.style.display = 'block';
        });

        searchInput.addEventListener('blur', function() {
            setTimeout(() => {
                dropdown.style.display = 'none';
            }, 200);
        });

        function calculateItemTotal() {
            const quantity = parseFloat(quantityInput.value) || 0;
            const price = parseFloat(priceInput.value) || 0;
            const total = quantity * price;
            itemRow.querySelector('.item-total').value = total.toFixed(0) + ' FCFA';
            calculateGrandTotal();
        }
        
        quantityInput.addEventListener('input', calculateItemTotal);
        priceInput.addEventListener('input', calculateItemTotal);
        
        removeBtn.addEventListener('click', function() {
            itemRow.remove();
            calculateGrandTotal();
        });
    });

    // Fonction pour ouvrir le modal de création rapide de produit
    function openQuickProductModal(productName, searchInput, productIdField, descriptionField, priceInput) {
        // Stocker les références pour plus tard
        window.pendingProductCreation = {
            searchInput: searchInput,
            productIdField: productIdField,
            descriptionField: descriptionField,
            priceInput: priceInput
        };
        
        // Pré-remplir le formulaire
        document.getElementById('quick_name').value = productName;
        document.getElementById('quick_selling_price').value = '';
        
        // Afficher le modal
        const modal = new bootstrap.Modal(document.getElementById('quickProductModal'));
        modal.show();
    }

    // Gestion de la sauvegarde rapide du produit
    document.getElementById('saveQuickProduct').addEventListener('click', function() {
        const saveBtn = this;
        const formData = new FormData(document.getElementById('quickProductForm'));
        
        // Désactiver le bouton pendant la requête
        saveBtn.disabled = true;
        saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Création...';
        
        fetch('<?php echo e(route("products.quick-store")); ?>', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Mettre à jour l'interface avec le nouveau produit
                const newProduct = data.product;
                const pending = window.pendingProductCreation;
                
                if (pending && pending.searchInput) {
                    pending.searchInput.value = newProduct.name;
                    pending.productIdField.value = newProduct.id;
                    pending.descriptionField.value = newProduct.name;
                    pending.priceInput.value = newProduct.selling_price;
                    
                    // Recalculer les totaux
                    calculateItemTotal();
                }
                
                // Ajouter le nouveau produit à la liste locale
                allProducts.push(newProduct);
                
                // Fermer le modal
                const modal = bootstrap.Modal.getInstance(document.getElementById('quickProductModal'));
                modal.hide();
                
                // Réinitialiser le formulaire
                document.getElementById('quickProductForm').reset();
                
                // Afficher message de succès
                showAlert('Produit créé avec succès !', 'success');
            } else {
                throw new Error(data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('Erreur lors de la création du produit: ' + error.message, 'error');
        })
        .finally(() => {
            // Réactiver le bouton
            saveBtn.disabled = false;
            saveBtn.innerHTML = '<i class="fas fa-save me-2"></i>Créer le produit';
        });
    });

    // Fonction utilitaire pour afficher des alertes
    function showAlert(message, type) {
        const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
        const alertHtml = `
            <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
        
        // Insérer l'alerte en haut du formulaire
        const cardBody = document.querySelector('.card-body');
        cardBody.insertAdjacentHTML('afterbegin', alertHtml);
        
        // Auto-dismiss après 5 secondes
        setTimeout(() => {
            const alert = document.querySelector('.alert');
            if (alert) {
                bootstrap.Alert.getInstance(alert)?.close();
            }
        }, 5000);
    }
    
    function calculateGrandTotal() {
        let subtotal = 0;
        
        document.querySelectorAll('.item-row').forEach(row => {
            const quantity = parseFloat(row.querySelector('.item-quantity').value) || 0;
            const price = parseFloat(row.querySelector('.item-price').value) || 0;
            subtotal += quantity * price;
        });
        
        const applyTax = applyTaxCheckbox.checked;
        const taxRate = 0.1925;
        const tax = applyTax ? subtotal * taxRate : 0;
        const total = subtotal + tax;
        
        document.getElementById('subtotal').textContent = subtotal.toFixed(0) + ' FCFA';
        document.getElementById('tax').textContent = tax.toFixed(0) + ' FCFA';
        document.getElementById('total').textContent = total.toFixed(0) + ' FCFA';
    }
    
    // Ajouter une ligne vide au chargement
    document.getElementById('add-item-btn').click();
});
</script>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('styles'); ?>
<style>
#documentTypeToggle {
    width: 50px;
    height: 24px;
    cursor: pointer;
    margin-right: 8px;
}

#documentTypeToggle:checked {
    background-color: #28a745 !important;
    border-color: #28a745 !important;
}

#toggle-label {
    cursor: pointer;
    user-select: none;
    white-space: nowrap;
}

.item-row {
    padding: 10px;
    background-color: #f8f9fa;
    border-radius: 5px;
    margin-bottom: 10px;
    border-left: 4px solid #007bff;
}

.item-row:hover {
    background-color: #e9ecef;
}

.product-dropdown, .customer-dropdown {
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.product-dropdown > div:hover, .customer-dropdown > div:hover {
    background-color: #f8f9fa;
}

#apply_tax {
    cursor: pointer;
}

.form-switch .form-check-input {
    width: 50px;
    height: 24px;
}

.hover-bg-light:hover {
    background-color: #f8f9fa !important;
}
</style>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/quotes/create.blade.php ENDPATH**/ ?>