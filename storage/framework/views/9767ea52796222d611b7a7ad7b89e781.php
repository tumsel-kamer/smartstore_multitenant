<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Rapport Consolidé</title>
    <style>
        body { font-family: Arial, sans-serif; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h1>Rapport Consolidé</h1>
    <p>Généré le : <?php echo e(now()->format('d/m/Y H:i')); ?></p>
    
    <?php if(isset($data) && count($data) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Référence</th>
                    <th>Montant</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($item->reference ?? 'N/A'); ?></td>
                        <td><?php echo e(number_format($item->total_amount ?? 0, 2)); ?></td>
                        <td><?php echo e($item->created_at->format('d/m/Y') ?? 'N/A'); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Aucune donnée disponible.</p>
    <?php endif; ?>
</body>
</html><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/reports/consolidated-pdf.blade.php ENDPATH**/ ?>