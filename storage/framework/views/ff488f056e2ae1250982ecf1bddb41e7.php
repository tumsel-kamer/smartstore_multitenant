<?php $__env->startPush('styles'); ?>
<!-- SweetAlert2 CSS local -->
<link href="<?php echo e(asset('css/sweetalert2.min.css')); ?>" rel="stylesheet">
<style>
    .table th a .fa-sort-up,
    .table th a .fa-sort-down {
        color: #6c757d;
        opacity: 0.5;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Liste des Produits</h1>
        <div class="btn-group">
            <a href="<?php echo e(route('products.trashed')); ?>" class="btn btn-outline-secondary">
                <i class="fas fa-trash-alt me-2"></i>Corbeille
                <?php if($trashedCount > 0): ?>
                    <span class="badge bg-secondary ms-1"><?php echo e($trashedCount); ?></span>
                <?php endif; ?>
            </a>
            <a href="<?php echo e(route('inventory-adjustments.create')); ?>" class="btn btn-outline-secondary">
                <i class="fas fa-exchange-alt me-2"></i>Ajustement de Stock
            </a>
            <a href="<?php echo e(route('products.create')); ?>" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Ajouter un Produit
            </a>
        </div>
    </div>

    <?php if(session('success')): ?>
        <?php if (isset($component)) { $__componentOriginalb5e767ad160784309dfcad41e788743b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb5e767ad160784309dfcad41e788743b = $attributes; } ?>
<?php $component = App\View\Components\Alert::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('alert'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Alert::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'success','dismissible' => true]); ?>
            <h4 class="alert-heading">Opération réussie !</h4>
            <p><?php echo e(session('success')); ?></p>
            <hr>
            <p class="mb-0">Vous pouvez continuer à gérer vos produits ou retourner au <a href="<?php echo e(route('dashboard')); ?>" class="alert-link">tableau de bord</a>.</p>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb5e767ad160784309dfcad41e788743b)): ?>
<?php $attributes = $__attributesOriginalb5e767ad160784309dfcad41e788743b; ?>
<?php unset($__attributesOriginalb5e767ad160784309dfcad41e788743b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb5e767ad160784309dfcad41e788743b)): ?>
<?php $component = $__componentOriginalb5e767ad160784309dfcad41e788743b; ?>
<?php unset($__componentOriginalb5e767ad160784309dfcad41e788743b); ?>
<?php endif; ?>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <?php if (isset($component)) { $__componentOriginalb5e767ad160784309dfcad41e788743b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb5e767ad160784309dfcad41e788743b = $attributes; } ?>
<?php $component = App\View\Components\Alert::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('alert'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Alert::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'danger','message' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(session('error')),'dismissible' => true]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb5e767ad160784309dfcad41e788743b)): ?>
<?php $attributes = $__attributesOriginalb5e767ad160784309dfcad41e788743b; ?>
<?php unset($__attributesOriginalb5e767ad160784309dfcad41e788743b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb5e767ad160784309dfcad41e788743b)): ?>
<?php $component = $__componentOriginalb5e767ad160784309dfcad41e788743b; ?>
<?php unset($__componentOriginalb5e767ad160784309dfcad41e788743b); ?>
<?php endif; ?>
    <?php endif; ?>

    <?php if (isset($component)) { $__componentOriginale57d6b15f7c15995643c18d7cbda559d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale57d6b15f7c15995643c18d7cbda559d = $attributes; } ?>
<?php $component = App\View\Components\FilterBar::resolve(['action' => route('products.index'),'categories' => $categories] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filter-bar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\FilterBar::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale57d6b15f7c15995643c18d7cbda559d)): ?>
<?php $attributes = $__attributesOriginale57d6b15f7c15995643c18d7cbda559d; ?>
<?php unset($__attributesOriginale57d6b15f7c15995643c18d7cbda559d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale57d6b15f7c15995643c18d7cbda559d)): ?>
<?php $component = $__componentOriginale57d6b15f7c15995643c18d7cbda559d; ?>
<?php unset($__componentOriginale57d6b15f7c15995643c18d7cbda559d); ?>
<?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">
                                <?php if (isset($component)) { $__componentOriginal20fda2a611a56cd3ee8bf451bb66e404 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal20fda2a611a56cd3ee8bf451bb66e404 = $attributes; } ?>
<?php $component = App\View\Components\SortableLink::resolve(['column' => 'name','title' => 'Nom'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('sortable-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\SortableLink::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal20fda2a611a56cd3ee8bf451bb66e404)): ?>
<?php $attributes = $__attributesOriginal20fda2a611a56cd3ee8bf451bb66e404; ?>
<?php unset($__attributesOriginal20fda2a611a56cd3ee8bf451bb66e404); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal20fda2a611a56cd3ee8bf451bb66e404)): ?>
<?php $component = $__componentOriginal20fda2a611a56cd3ee8bf451bb66e404; ?>
<?php unset($__componentOriginal20fda2a611a56cd3ee8bf451bb66e404); ?>
<?php endif; ?>
                            </th>
                            <th scope="col">
                                <?php if (isset($component)) { $__componentOriginal20fda2a611a56cd3ee8bf451bb66e404 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal20fda2a611a56cd3ee8bf451bb66e404 = $attributes; } ?>
<?php $component = App\View\Components\SortableLink::resolve(['column' => 'code','title' => 'code'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('sortable-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\SortableLink::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal20fda2a611a56cd3ee8bf451bb66e404)): ?>
<?php $attributes = $__attributesOriginal20fda2a611a56cd3ee8bf451bb66e404; ?>
<?php unset($__attributesOriginal20fda2a611a56cd3ee8bf451bb66e404); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal20fda2a611a56cd3ee8bf451bb66e404)): ?>
<?php $component = $__componentOriginal20fda2a611a56cd3ee8bf451bb66e404; ?>
<?php unset($__componentOriginal20fda2a611a56cd3ee8bf451bb66e404); ?>
<?php endif; ?>
                            </th>
                            <th scope="col">
                                <?php if (isset($component)) { $__componentOriginal20fda2a611a56cd3ee8bf451bb66e404 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal20fda2a611a56cd3ee8bf451bb66e404 = $attributes; } ?>
<?php $component = App\View\Components\SortableLink::resolve(['column' => 'category_name','title' => 'Catégorie'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('sortable-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\SortableLink::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal20fda2a611a56cd3ee8bf451bb66e404)): ?>
<?php $attributes = $__attributesOriginal20fda2a611a56cd3ee8bf451bb66e404; ?>
<?php unset($__attributesOriginal20fda2a611a56cd3ee8bf451bb66e404); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal20fda2a611a56cd3ee8bf451bb66e404)): ?>
<?php $component = $__componentOriginal20fda2a611a56cd3ee8bf451bb66e404; ?>
<?php unset($__componentOriginal20fda2a611a56cd3ee8bf451bb66e404); ?>
<?php endif; ?>
                            </th>
                            <th scope="col">
                                <?php if (isset($component)) { $__componentOriginal20fda2a611a56cd3ee8bf451bb66e404 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal20fda2a611a56cd3ee8bf451bb66e404 = $attributes; } ?>
<?php $component = App\View\Components\SortableLink::resolve(['column' => 'price','title' => 'Prix'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('sortable-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\SortableLink::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal20fda2a611a56cd3ee8bf451bb66e404)): ?>
<?php $attributes = $__attributesOriginal20fda2a611a56cd3ee8bf451bb66e404; ?>
<?php unset($__attributesOriginal20fda2a611a56cd3ee8bf451bb66e404); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal20fda2a611a56cd3ee8bf451bb66e404)): ?>
<?php $component = $__componentOriginal20fda2a611a56cd3ee8bf451bb66e404; ?>
<?php unset($__componentOriginal20fda2a611a56cd3ee8bf451bb66e404); ?>
<?php endif; ?>
                            </th>
                            <th scope="col">
                                <?php if (isset($component)) { $__componentOriginal20fda2a611a56cd3ee8bf451bb66e404 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal20fda2a611a56cd3ee8bf451bb66e404 = $attributes; } ?>
<?php $component = App\View\Components\SortableLink::resolve(['column' => 'quantity','title' => 'Quantité'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('sortable-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\SortableLink::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal20fda2a611a56cd3ee8bf451bb66e404)): ?>
<?php $attributes = $__attributesOriginal20fda2a611a56cd3ee8bf451bb66e404; ?>
<?php unset($__attributesOriginal20fda2a611a56cd3ee8bf451bb66e404); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal20fda2a611a56cd3ee8bf451bb66e404)): ?>
<?php $component = $__componentOriginal20fda2a611a56cd3ee8bf451bb66e404; ?>
<?php unset($__componentOriginal20fda2a611a56cd3ee8bf451bb66e404); ?>
<?php endif; ?>
                            </th>
                            <th scope="col">
                                <?php if (isset($component)) { $__componentOriginal20fda2a611a56cd3ee8bf451bb66e404 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal20fda2a611a56cd3ee8bf451bb66e404 = $attributes; } ?>
<?php $component = App\View\Components\SortableLink::resolve(['column' => 'stock_entry_date','title' => 'Date d\'entrée'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('sortable-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\SortableLink::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal20fda2a611a56cd3ee8bf451bb66e404)): ?>
<?php $attributes = $__attributesOriginal20fda2a611a56cd3ee8bf451bb66e404; ?>
<?php unset($__attributesOriginal20fda2a611a56cd3ee8bf451bb66e404); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal20fda2a611a56cd3ee8bf451bb66e404)): ?>
<?php $component = $__componentOriginal20fda2a611a56cd3ee8bf451bb66e404; ?>
<?php unset($__componentOriginal20fda2a611a56cd3ee8bf451bb66e404); ?>
<?php endif; ?>
                            </th>
                            <th scope="col" class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <th scope="row"><?php echo e($product->id); ?></th>
                                <td>
                                    <a href="<?php echo e(route('products.show', $product)); ?>" class="text-decoration-none fw-bold"><?php echo e($product->name); ?></a>
                                </td>
                                <td><?php echo e($product->code); ?></td>
                                <td>
                                    <?php if($product->category): ?>
                                        <a href="<?php echo e(route('categories.show', $product->category)); ?>" class="text-decoration-none">
                                            <span class="badge bg-info text-dark"><?php echo e($product->category->name); ?></span>
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted">Non classé</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo e(number_format($product->price, 2, ',', ' ')); ?> FCFA</td>
                                <td><?php echo e($product->quantity); ?></td>
                                <td><?php echo e($product->stock_entry_date ? \Carbon\Carbon::parse($product->stock_entry_date)->format('d/m/Y') : 'N/A'); ?></td>
                                <td class="text-end">
                                    <div class="btn-group">
                                        <a href="<?php echo e(route('products.show', $product)); ?>" class="btn btn-sm btn-info" title="Voir"><i class="fas fa-eye"></i></a>
                                        <a href="<?php echo e(route('products.edit', $product)); ?>" class="btn btn-sm btn-warning" title="Modifier"><i class="fas fa-edit"></i></a>
                                        <button type="button" class="btn btn-sm btn-danger delete-product-btn"
                                                data-product-name="<?php echo e(e($product->name)); ?>"
                                                data-delete-url="<?php echo e(route('products.destroy', $product)); ?>"
                                                title="Supprimer">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="8" class="text-center text-muted">Aucun produit trouvé.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php if (isset($component)) { $__componentOriginal70bfdcc8971a46d36360e141328e5df4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal70bfdcc8971a46d36360e141328e5df4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.pagination-links','data' => ['paginator' => $products]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('pagination-links'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['paginator' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($products)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal70bfdcc8971a46d36360e141328e5df4)): ?>
<?php $attributes = $__attributesOriginal70bfdcc8971a46d36360e141328e5df4; ?>
<?php unset($__attributesOriginal70bfdcc8971a46d36360e141328e5df4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal70bfdcc8971a46d36360e141328e5df4)): ?>
<?php $component = $__componentOriginal70bfdcc8971a46d36360e141328e5df4; ?>
<?php unset($__componentOriginal70bfdcc8971a46d36360e141328e5df4); ?>
<?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<!-- SweetAlert2 JS local -->
<script src="<?php echo e(asset('js/sweetalert2.min.js')); ?>"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const productTable = document.querySelector('.table');
    if (productTable) {
        // Utilisation de la délégation d'événements pour une meilleure performance
        productTable.addEventListener('click', function(event) {
            const deleteButton = event.target.closest('.delete-product-btn');
            if (!deleteButton) {
                return;
            }
            
            event.preventDefault();

            const productName = deleteButton.getAttribute('data-product-name');
            const deleteUrl = deleteButton.getAttribute('data-delete-url');

            Swal.fire({
                title: 'Êtes-vous sûr ?',
                html: `Vous êtes sur le point de supprimer le produit <strong>"${productName}"</strong>.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Oui, supprimer !',
                cancelButtonText: 'Annuler'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(deleteUrl, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => response.ok ? response.json() : response.json().then(err => Promise.reject(err)))
                    .then(data => {
                        // Supprimer la ligne du tableau de l'interface
                        deleteButton.closest('tr').remove();
                        // Afficher une notification de succès
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: data.message || 'Produit supprimé.',
                            showConfirmButton: false,
                            timer: 3000,
                            timerProgressBar: true
                        });
                    })
                    .catch(error => {
                        Swal.fire('Erreur !', error.message || 'Une erreur est survenue lors de la suppression.', 'error');
                    });
                }
            });
        });
    }
});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/products/index.blade.php ENDPATH**/ ?>