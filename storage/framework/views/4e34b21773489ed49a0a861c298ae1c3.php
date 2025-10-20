<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form action="<?php echo e($action); ?>" method="GET" class="row g-3 align-items-center">
            <div class="col-md-3">
                <label for="search" class="visually-hidden">Rechercher</label>
                <input type="text" name="search" id="search" class="form-control" placeholder="Rechercher par nom, SKU..." value="<?php echo e($search); ?>">
            </div>
            <div class="col-md-2">
                <label for="category_id" class="visually-hidden">Catégorie</label>
                <select name="category_id" id="category_id" class="form-select">
                    <option value="">Toutes les catégories</option>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($category->id); ?>" <?php if($categoryId == $category->id): echo 'selected'; endif; ?>>
                            <?php echo e($category->name); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-2">
                <label for="stock_status" class="visually-hidden">Statut du stock</label>
                <select name="stock_status" id="stock_status" class="form-select">
                    <option value="">Tous les statuts</option>
                    <option value="in_stock" <?php if($stockStatus == 'in_stock'): echo 'selected'; endif; ?>>En stock</option>
                    <option value="out_of_stock" <?php if($stockStatus == 'out_of_stock'): echo 'selected'; endif; ?>>Rupture de stock</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="date_from" class="visually-hidden">Date d'entrée</label>
                <div class="input-group">
                    <input type="date" name="date_from" id="date_from" class="form-control" value="<?php echo e($dateFrom); ?>" title="Date de début">
                    <input type="date" name="date_to" class="form-control" value="<?php echo e($dateTo); ?>" title="Date de fin">
                </div>
            </div>
            <div class="col-md-2 d-flex">
                <button type="submit" class="btn btn-primary me-2"><i class="fas fa-filter me-1"></i>Filtrer</button>
                <?php if($isFiltered): ?>
                    <a href="<?php echo e($action); ?>" class="btn btn-secondary"><i class="fas fa-times me-1"></i>Annuler</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/components/filter-bar.blade.php ENDPATH**/ ?>