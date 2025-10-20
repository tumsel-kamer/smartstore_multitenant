

<?php $__env->startSection('title', 'Importer des produits'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <!-- En-tête -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-2">
                        <i class="fas fa-file-import text-primary me-2"></i>
                        Importer des produits
                    </h1>
                    <p class="text-muted">Importez vos produits en masse depuis un fichier CSV</p>
                </div>
                <div>
                    <a href="<?php echo e(route('products.index')); ?>" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Retour
                    </a>
                </div>
            </div>

            <!-- Alertes -->
            <?php if(session('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    <?php echo e(session('success')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if(session('warning')): ?>
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <?php echo e(session('warning')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if(session('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-times-circle me-2"></i>
                    <?php echo e(session('error')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if(session('import_errors')): ?>
                <div class="alert alert-danger">
                    <h5 class="alert-heading">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        Erreurs d'importation
                    </h5>
                    <hr>
                    <ul class="mb-0">
                        <?php $__currentLoopData = session('import_errors'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php if($errors->any()): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <strong>Erreur(s) de validation:</strong>
                    <ul class="mb-0 mt-2">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="row">
                <!-- Formulaire d'importation -->
                <div class="col-lg-8">
                    <div class="card shadow-sm">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-upload me-2"></i>
                                Formulaire d'importation
                            </h5>
                        </div>
                        <div class="card-body">
                            <form action="<?php echo e(route('products.import')); ?>" method="POST" enctype="multipart/form-data" id="importForm">
                                <?php echo csrf_field(); ?>

                                <!-- Sélection du fichier -->
                                <div class="mb-4">
                                    <label for="import_file" class="form-label fw-bold">
                                        <i class="fas fa-file-csv me-2"></i>
                                        Fichier CSV <span class="text-danger">*</span>
                                    </label>
                                    <input type="file" 
                                           class="form-control <?php $__errorArgs = ['import_file'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                           id="import_file" 
                                           name="import_file" 
                                           accept=".csv,.txt"
                                           required>
                                    <div class="form-text">
                                        Formats acceptés: CSV, TXT (Max: 10 MB)
                                    </div>
                                    <?php $__errorArgs = ['import_file'];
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

                                <!-- Délimiteur CSV -->
                                <div class="mb-4">
                                    <label for="delimiter" class="form-label fw-bold">
                                        <i class="fas fa-grip-lines-vertical me-2"></i>
                                        Délimiteur CSV
                                    </label>
                                    <select class="form-select" id="delimiter" name="delimiter">
                                        <option value=",">, (Virgule)</option>
                                        <option value=";">; (Point-virgule)</option>
                                        <option value="|">| (Pipe)</option>
                                        <option value="	">	 (Tabulation)</option>
                                    </select>
                                    <div class="form-text">
                                        Sélectionnez le caractère utilisé pour séparer les colonnes
                                    </div>
                                </div>

                                <!-- Catégorie par défaut -->
                                <div class="mb-4">
                                    <label for="default_category_id" class="form-label fw-bold">
                                        <i class="fas fa-tags me-2"></i>
                                        Catégorie par défaut (optionnel)
                                    </label>
                                    <select class="form-select" id="default_category_id" name="default_category_id">
                                        <option value="">-- Aucune catégorie par défaut --</option>
                                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($category->id); ?>"><?php echo e($category->name); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                    <div class="form-text">
                                        Cette catégorie sera appliquée aux produits sans catégorie spécifiée
                                    </div>
                                </div>

                                <!-- Aperçu du fichier -->
                                <div class="mb-4" id="filePreview" style="display: none;">
                                    <div class="alert alert-info">
                                        <h6 class="alert-heading">
                                            <i class="fas fa-info-circle me-2"></i>
                                            Aperçu du fichier
                                        </h6>
                                        <div id="previewContent"></div>
                                    </div>
                                </div>

                                <!-- Boutons -->
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="<?php echo e(route('products.index')); ?>" class="btn btn-secondary">
                                        <i class="fas fa-times me-2"></i>Annuler
                                    </a>
                                    <button type="submit" class="btn btn-primary" id="submitBtn">
                                        <i class="fas fa-upload me-2"></i>
                                        Importer les produits
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Instructions et modèle CSV -->
                <div class="col-lg-4">
                    <!-- Instructions -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-info-circle me-2"></i>
                                Instructions
                            </h5>
                        </div>
                        <div class="card-body">
                            <ol class="ps-3">
                                <li class="mb-2">Préparez votre fichier CSV avec les colonnes requises</li>
                                <li class="mb-2">La première ligne doit contenir les en-têtes</li>
                                <li class="mb-2">Les colonnes <strong>name</strong> et <strong>price</strong> sont obligatoires</li>
                                <li class="mb-2">Si un code existe déjà, le produit sera mis à jour</li>
                                <li class="mb-2">Les catégories inexistantes seront créées automatiquement</li>
                            </ol>
                        </div>
                    </div>

                    <!-- Colonnes disponibles -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-columns me-2"></i>
                                Colonnes disponibles
                            </h5>
                        </div>
                        <div class="card-body">
                            <ul class="list-unstyled mb-0">
                                <li class="mb-2">
                                    <strong>name</strong> <span class="badge bg-danger">Obligatoire</span>
                                    <div class="text-muted small">Nom du produit</div>
                                </li>
                                <li class="mb-2">
                                    <strong>price</strong> <span class="badge bg-danger">Obligatoire</span>
                                    <div class="text-muted small">Prix unitaire</div>
                                </li>
                                <li class="mb-2">
                                    <strong>code</strong> <span class="badge bg-info">Optionnel</span>
                                    <div class="text-muted small">Code produit (auto-généré si vide)</div>
                                </li>
                                <li class="mb-2">
                                    <strong>description</strong> <span class="badge bg-info">Optionnel</span>
                                    <div class="text-muted small">Description</div>
                                </li>
                                <li class="mb-2">
                                    <strong>category</strong> <span class="badge bg-info">Optionnel</span>
                                    <div class="text-muted small">Nom de la catégorie</div>
                                </li>
                                <li class="mb-2">
                                    <strong>quantity</strong> <span class="badge bg-info">Optionnel</span>
                                    <div class="text-muted small">Quantité en stock</div>
                                </li>
                                <li class="mb-2">
                                    <strong>min_stock_level</strong> <span class="badge bg-info">Optionnel</span>
                                    <div class="text-muted small">Stock minimum</div>
                                </li>
                                <li class="mb-2">
                                    <strong>unit</strong> <span class="badge bg-info">Optionnel</span>
                                    <div class="text-muted small">Unité (pièce, kg, etc.)</div>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Télécharger le modèle -->
                    <div class="card shadow-sm">
                        <div class="card-header bg-warning text-dark">
                            <h5 class="mb-0">
                                <i class="fas fa-download me-2"></i>
                                Modèle CSV
                            </h5>
                        </div>
                        <div class="card-body">
                            <p class="mb-3">Téléchargez un fichier modèle pour vous aider:</p>
                            <a href="#" class="btn btn-warning w-100" id="downloadTemplate">
                                <i class="fas fa-file-download me-2"></i>
                                Télécharger le modèle
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.getElementById('import_file');
    const form = document.getElementById('importForm');
    const submitBtn = document.getElementById('submitBtn');
    const filePreview = document.getElementById('filePreview');
    const previewContent = document.getElementById('previewContent');

    // Aperçu du fichier sélectionné
    fileInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        
        if (file) {
            const fileName = file.name;
            const fileSize = (file.size / 1024).toFixed(2); // en KB
            const fileType = file.type || 'text/csv';
            
            previewContent.innerHTML = `
                <p class="mb-1"><strong>Fichier:</strong> ${fileName}</p>
                <p class="mb-1"><strong>Taille:</strong> ${fileSize} KB</p>
                <p class="mb-0"><strong>Type:</strong> ${fileType}</p>
            `;
            
            filePreview.style.display = 'block';
            
            // Lire les premières lignes pour aperçu
            const reader = new FileReader();
            reader.onload = function(event) {
                const text = event.target.result;
                const lines = text.split('\n').slice(0, 3); // 3 premières lignes
                
                if (lines.length > 0) {
                    previewContent.innerHTML += `
                        <hr>
                        <p class="mb-1"><strong>Aperçu des premières lignes:</strong></p>
                        <pre class="bg-light p-2 rounded small mb-0">${lines.join('\n')}</pre>
                    `;
                }
            };
            reader.readAsText(file);
        } else {
            filePreview.style.display = 'none';
        }
    });

    // Validation avant soumission
    form.addEventListener('submit', function(e) {
        const file = fileInput.files[0];
        
        if (!file) {
            e.preventDefault();
            alert('Veuillez sélectionner un fichier CSV à importer.');
            return false;
        }
        
        // Vérifier la taille du fichier (max 10MB)
        const maxSize = 10 * 1024 * 1024; // 10MB en bytes
        if (file.size > maxSize) {
            e.preventDefault();
            alert('Le fichier est trop volumineux. Taille maximale: 10 MB');
            return false;
        }
        
        // Désactiver le bouton et afficher un loader
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Importation en cours...';
        
        // Afficher une alerte d'information
        const alertDiv = document.createElement('div');
        alertDiv.className = 'alert alert-info mt-3';
        alertDiv.innerHTML = `
            <i class="fas fa-info-circle me-2"></i>
            <strong>Importation en cours...</strong> Veuillez patienter, cela peut prendre quelques instants.
        `;
        form.appendChild(alertDiv);
        
        return true;
    });

    // Télécharger le modèle CSV
    document.getElementById('downloadTemplate').addEventListener('click', function(e) {
        e.preventDefault();
        
        // Créer le contenu du fichier CSV modèle
        const csvContent = [
            ['code', 'name', 'description', 'category', 'price', 'quantity', 'min_stock_level', 'unit'],
            ['PRD-001', 'Ordinateur portable HP', 'HP Pavilion 15.6" Core i5', 'Ordinateurs', '450000', '10', '5', 'pièce'],
            ['PRD-002', 'Souris sans fil Logitech', 'Souris optique 2.4GHz', 'Accessoires', '15000', '50', '10', 'pièce'],
            ['PRD-003', 'Clavier mécanique', 'Clavier gaming RGB', 'Accessoires', '35000', '20', '5', 'pièce']
        ].map(row => row.join(',')).join('\n');
        
        // Créer un blob et télécharger
        const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement('a');
        const url = URL.createObjectURL(blob);
        
        link.setAttribute('href', url);
        link.setAttribute('download', 'modele_import_produits.csv');
        link.style.visibility = 'hidden';
        
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        
        // Afficher un message de succès
        const toast = document.createElement('div');
        toast.className = 'position-fixed top-0 end-0 p-3';
        toast.style.zIndex = '9999';
        toast.innerHTML = `
            <div class="toast show" role="alert">
                <div class="toast-header bg-success text-white">
                    <i class="fas fa-check-circle me-2"></i>
                    <strong class="me-auto">Succès</strong>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
                </div>
                <div class="toast-body">
                    Fichier modèle téléchargé avec succès!
                </div>
            </div>
        `;
        
        document.body.appendChild(toast);
        
        setTimeout(() => {
            toast.remove();
        }, 3000);
    });

    // Animation de drag & drop pour le fichier
    const dropZone = document.querySelector('.card-body');
    
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, preventDefaults, false);
    });

    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }

    ['dragenter', 'dragover'].forEach(eventName => {
        dropZone.addEventListener(eventName, highlight, false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, unhighlight, false);
    });

    function highlight(e) {
        dropZone.classList.add('border-primary', 'border-3');
    }

    function unhighlight(e) {
        dropZone.classList.remove('border-primary', 'border-3');
    }

    dropZone.addEventListener('drop', handleDrop, false);

    function handleDrop(e) {
        const dt = e.dataTransfer;
        const files = dt.files;

        if (files.length > 0) {
            fileInput.files = files;
            // Déclencher l'événement change
            const event = new Event('change', { bubbles: true });
            fileInput.dispatchEvent(event);
        }
    }
});
</script>
<?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/products/import.blade.php ENDPATH**/ ?>