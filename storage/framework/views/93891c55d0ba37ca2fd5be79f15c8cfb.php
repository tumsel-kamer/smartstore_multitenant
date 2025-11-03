<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Export Dépenses</title>
    <style>
        @page {
            margin: 60px 50px 80px 50px;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            line-height: 1.4;
            color: #333333;
        }
        
        /* Header Section - Simple et épuré */
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 2px solid #e0e0e0;
        }
        
        .header h1 {
            color: #2c3e50;
            font-size: 22px;
            margin-bottom: 8px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .header .subtitle {
            color: #888888;
            font-size: 9px;
            margin-top: 3px;
            font-style: italic;
        }
        
        .header .period {
            color: #666666;
            font-size: 10px;
            margin-top: 5px;
        }
        
        /* Statistics Cards - Style minimaliste */
        .stats-container {
            width: 100%;
            margin-bottom: 30px;
        }
        
        .stats-row {
            width: 100%;
            display: table;
            table-layout: fixed;
            border-collapse: separate;
            border-spacing: 10px 0;
        }
        
        .stat-card {
            display: table-cell;
            width: 25%;
            padding: 15px;
            text-align: center;
            background: #f8f9fa;
            border-radius: 6px;
            border: 1px solid #e0e0e0;
            vertical-align: middle;
        }
        
        .stat-value {
            font-size: 18px;
            font-weight: bold;
            color: #2c3e50;
            display: block;
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 9px;
            color: #666666;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        
        /* Tables - Style simple et lisible */
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            margin-left: 15px;
            margin-right: 15px;
            width: calc(100% - 30px);
        }
        
        table.data-table thead {
            background: transparent;
            border-bottom: 2px solid #e0e0e0;
        }
        
        table.data-table th {
            padding: 12px 10px;
            text-align: left;
            font-size: 9px;
            font-weight: bold;
            color: #666666;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            border: none;
        }
        
        table.data-table td {
            padding: 10px;
            border-bottom: 1px solid #f0f0f0;
            font-size: 10px;
            vertical-align: middle;
        }
        
        table.data-table tbody tr {
            background: #ffffff;
        }
        
        table.data-table tbody tr:hover {
            background: #fafafa;
        }
        
        /* Category Badge - Style pilule moderne */
        .category-badge {
            display: inline-block;
            padding: 5px 12px;
            background: #8BC34A;
            color: white;
            border-radius: 15px;
            font-size: 8px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        
        /* Amount Styling */
        .amount {
            font-weight: bold;
            color: #2c3e50;
            font-size: 11px;
        }
        
        /* Text Utilities */
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        
        /* Date Badge */
        .date-badge {
            display: inline-block;
            padding: 3px 8px;
            background: transparent;
            border-radius: 4px;
            font-size: 9px;
            color: #666666;
        }
        
        /* Footer - Professionnel avec infos magasin */
        .footer {
            position: fixed;
            bottom: 0;
            left: 50px;
            right: 50px;
            text-align: center;
            font-size: 8px;
            color: #666666;
            border-top: 2px solid #e0e0e0;
            padding-top: 10px;
            padding-bottom: 10px;
            background: white;
        }
        
        .footer .company-name {
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 5px;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .footer .company-details {
            font-size: 8px;
            color: #888888;
            margin-bottom: 5px;
            line-height: 1.6;
        }
        
        .footer .page-number {
            margin-top: 8px;
            color: #999999;
            font-size: 8px;
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #999999;
            font-style: italic;
            font-size: 11px;
        }
        
        /* Description text */
        .description-text {
            color: #666666;
            line-height: 1.5;
        }
        
        /* Total footer */
        .total-row {
            background: #f5f5f5 !important;
            border-top: 2px solid #e0e0e0 !important;
            font-weight: bold;
        }
        
        .total-row td {
            padding: 15px 10px !important;
            border-bottom: none !important;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>Rapport des Dépenses</h1>
        <p class="subtitle">Généré le <?php echo e(now()->format('d/m/Y à H:i')); ?></p>
        <?php if($stats['date_from'] || $stats['date_to']): ?>
            <p class="period">
                Période: 
                <?php echo e($stats['date_from'] ? \Carbon\Carbon::parse($stats['date_from'])->format('d/m/Y') : 'Début'); ?>

                - 
                <?php echo e($stats['date_to'] ? \Carbon\Carbon::parse($stats['date_to'])->format('d/m/Y') : "Aujourd'hui"); ?>

            </p>
        <?php endif; ?>
    </div>

    <!-- Statistics Cards -->
    <div class="stats-container">
        <div class="stats-row">
            <div class="stat-card">
                <span class="stat-value"><?php echo e(number_format($stats['total'], 0, ',', ' ')); ?></span>
                <span class="stat-label">Total (FCFA)</span>
            </div>
            <div class="stat-card">
                <span class="stat-value"><?php echo e($stats['count']); ?></span>
                <span class="stat-label">Dépenses</span>
            </div>
            <div class="stat-card">
                <span class="stat-value"><?php echo e(number_format($stats['average'], 0, ',', ' ')); ?></span>
                <span class="stat-label">Moyenne (FCFA)</span>
            </div>
            <div class="stat-card">
                <span class="stat-value"><?php echo e($byCategory->count()); ?></span>
                <span class="stat-label">Catégories</span>
            </div>
        </div>
    </div>

    <!-- Detailed Expenses List -->
    <table class="data-table">
        <thead>
            <tr>
                <th width="12%">Date</th>
                <th width="22%">Catégorie</th>
                <th width="15%" class="text-right">Montant</th>
                <th width="51%">Description</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $expenses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $expense): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td>
                        <span class="date-badge"><?php echo e($expense->expense_date->format('d/m/Y')); ?></span>
                    </td>
                    <td>
                        <span class="category-badge">
                            <?php echo e(strtoupper($expense->expenseCategory->name ?? 'Sans catégorie')); ?>

                        </span>
                    </td>
                    <td class="text-right">
                        <span class="amount"><?php echo e(number_format($expense->amount, 2, ',', ' ')); ?> FCFA</span>
                    </td>
                    <td>
                        <span class="description-text"><?php echo e($expense->description); ?></span>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="4" class="empty-state">
                        Aucune dépense trouvée pour cette période.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
        <?php if($expenses->isNotEmpty()): ?>
            <tfoot>
                <tr class="total-row">
                    <td colspan="2" style="text-align: left;">
                        TOTAL GÉNÉRAL
                    </td>
                    <td class="text-right">
                        <span style="font-size: 12px; color: #2c3e50;"><?php echo e(number_format($stats['total'], 2, ',', ' ')); ?> FCFA</span>
                    </td>
                    <td></td>
                </tr>
            </tfoot>
        <?php endif; ?>
    </table>

    <!-- Footer -->
    <div class="footer">
        <div class="company-name"><?php echo e(env('ACTIVE_STORE_NAME', env('STORE_NAME', 'BESTCOMPUTER & SERVICES'))); ?></div>
        <div class="company-details">
            <?php echo e(env('ACTIVE_STORE_ADDRESS', env('STORE_ADDRESS', 'B15 MARCHE CENTRAL, YAOUNDE, CAMEROUN'))); ?>

            <?php if(env('STORE_PHONE')): ?>
                • <?php echo e(env('STORE_PHONE')); ?>

            <?php endif; ?>
            <?php if(env('STORE_EMAIL')): ?>
                • <?php echo e(env('STORE_EMAIL')); ?>

            <?php endif; ?>
        </div>
        <div class="page-number">
            <script type="text/php">
                if (isset($pdf)) {
                    $text = "Page {PAGE_NUM} sur {PAGE_COUNT}";
                    $font = $fontMetrics->get_font("DejaVu Sans", "normal");
                    $size = 8;
                    $pageWidth = $pdf->get_width();
                    $textWidth = $fontMetrics->get_text_width($text, $font, $size);
                    $x = ($pageWidth - $textWidth) / 2;
                    $y = $pdf->get_height() - 25;
                    $pdf->text($x, $y, $text, $font, $size);
                }
            </script>
        </div>
    </div>
</body>
</html><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/expenses/export/pdf.blade.php ENDPATH**/ ?>