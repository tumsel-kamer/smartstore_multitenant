<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Devis <?php echo e($quote->quote_number); ?></title>
    <style>
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            margin: 0;
            padding: 20px;
            font-size: 12px;
            color: #333;
            line-height: 1.4;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #007bff;
            padding-bottom: 20px;
        }
        
        .company-name {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 5px;
            color: #007bff;
        }
        
        .company-info {
            color: #666;
            margin-bottom: 10px;
        }
        
        .document-title {
            font-size: 24px;
            font-weight: bold;
            margin: 20px 0;
            text-transform: uppercase;
            color: #007bff;
        }
        
        .quote-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }
        
        .info-block {
            width: 48%;
            margin-bottom: 15px;
        }
        
        .info-label {
            font-weight: bold;
            display: inline-block;
            width: 120px;
            color: #444;
        }
        
        .status-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        .status-pending { background-color: #fff3cd; color: #856404; }
        .status-approved { background-color: #d4edda; color: #155724; }
        .status-rejected { background-color: #f8d7da; color: #721c24; }
        .status-expired { background-color: #e2e3e5; color: #495057; }
        .status-converted { background-color: #d1ecf1; color: #0c5460; }
        
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        
        .items-table th,
        .items-table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        
        .items-table th {
            background-color: #f8f9fa;
            font-weight: bold;
            color: #495057;
        }
        
        .items-table .text-right {
            text-align: right;
        }
        
        .items-table .text-center {
            text-align: center;
        }
        
        .totals-section {
            margin-top: 30px;
            float: right;
            width: 350px;
        }
        
        .totals-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .totals-table td {
            padding: 8px 12px;
            border-bottom: 1px solid #eee;
        }
        
        .totals-table .label {
            text-align: left;
            width: 60%;
        }
        
        .totals-table .amount {
            text-align: right;
            width: 40%;
            font-weight: bold;
        }
        
        .total-final {
            background-color: #007bff;
            color: white;
            font-size: 14px;
            font-weight: bold;
        }
        
        .total-final td {
            border-bottom: none;
            padding: 12px;
        }
        
        .terms-section {
            clear: both;
            margin-top: 50px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
        }
        
        .terms-block {
            margin-bottom: 20px;
        }
        
        .terms-title {
            font-weight: bold;
            color: #007bff;
            margin-bottom: 8px;
        }
        
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }
        
        .validity-info {
            background-color: #e7f3ff;
            border: 1px solid #b3d9ff;
            border-radius: 4px;
            padding: 15px;
            margin: 20px 0;
        }
        
        .validity-info .validity-title {
            font-weight: bold;
            color: #0066cc;
            margin-bottom: 5px;
        }
        
        @media print {
            body { 
                margin: 0; 
                padding: 15px; 
                font-size: 11px;
            }
            .no-print { 
                display: none !important; 
            }
            .page-break {
                page-break-before: always;
            }
        }
        
        @media (max-width: 768px) {
            .quote-info {
                flex-direction: column;
            }
            .info-block {
                width: 100%;
            }
            .totals-section {
                float: none;
                width: 100%;
                margin-top: 20px;
            }
        }

        .action-bar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: rgba(0,0,0,0.8);
            color: white;
            padding: 10px 20px;
            z-index: 1000;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .action-bar button {
            background: #007bff;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 4px;
            cursor: pointer;
            margin-left: 10px;
        }
        
        .action-bar button:hover {
            background: #0056b3;
        }

        .main-content {
            margin-top: 60px;
        }
    </style>
</head>
<body>
    <!-- Barre d'actions (non imprimée) -->
    <div class="action-bar no-print">
        <div>
            <strong>Devis <?php echo e($quote->quote_number); ?></strong>
        </div>
        <div>
            <button onclick="window.print()">
                <i class="fas fa-print"></i> Imprimer
            </button>
            <?php if($quote->status === 'pending'): ?>
            <button onclick="convertToSale()">
                <i class="fas fa-exchange-alt"></i> Convertir en vente
            </button>
            <?php endif; ?>
            <button onclick="window.close()">
                <i class="fas fa-times"></i> Fermer
            </button>
        </div>
    </div>

    <div class="main-content">
        <!-- En-tête de l'entreprise -->
        <div class="header">
            <div class="company-name"><?php echo e(config('app.name', 'Mon Entreprise')); ?></div>
            <div class="company-info">
                123 Rue Example, Yaoundé, Cameroun<br>
                Téléphone: +237 123 456 789 | Email: contact@entreprise.com<br>
                RCCM: CM-YAO-01-2023-B12-00123 | NUI: M012023YAO0001
            </div>
        </div>

        <!-- Titre du document -->
        <div class="document-title">DEVIS</div>

        <!-- Informations du devis -->
        <div class="quote-info">
            <div class="info-block">
                <div><span class="info-label">Numéro:</span> <?php echo e($quote->quote_number); ?></div>
                <div><span class="info-label">Date d'émission:</span> <?php echo e($quote->quote_date->format('d/m/Y')); ?></div>
                <div><span class="info-label">Validité:</span> 
                    <?php if($quote->valid_until): ?>
                        <?php echo e($quote->valid_until->format('d/m/Y')); ?>

                        <?php if($quote->isExpired()): ?>
                            <span class="status-badge status-expired">Expiré</span>
                        <?php endif; ?>
                    <?php else: ?>
                        30 jours
                    <?php endif; ?>
                </div>
                <div><span class="info-label">Commercial:</span> <?php echo e($quote->user->name ?? 'N/A'); ?></div>
            </div>
            
            <div class="info-block">
                <?php if($quote->customer): ?>
                    <div><span class="info-label">Client:</span> <?php echo e($quote->customer->name); ?></div>
                    <?php if($quote->customer->email): ?>
                        <div><span class="info-label">Email:</span> <?php echo e($quote->customer->email); ?></div>
                    <?php endif; ?>
                    <?php if($quote->customer->phone): ?>
                        <div><span class="info-label">Téléphone:</span> <?php echo e($quote->customer->phone); ?></div>
                    <?php endif; ?>
                    <?php if($quote->customer->address): ?>
                        <div><span class="info-label">Adresse:</span> <?php echo e($quote->customer->address); ?></div>
                    <?php endif; ?>
                <?php else: ?>
                    <div><span class="info-label">Client:</span> Client anonyme</div>
                <?php endif; ?>
                
                <div style="margin-top: 10px;">
                    <span class="info-label">Statut:</span>
                    <span class="status-badge status-<?php echo e($quote->status); ?>">
                        <?php switch($quote->status):
                            case ('pending'): ?> En attente <?php break; ?>
                            <?php case ('approved'): ?> Approuvé <?php break; ?>
                            <?php case ('rejected'): ?> Rejeté <?php break; ?>
                            <?php case ('expired'): ?> Expiré <?php break; ?>
                            <?php case ('converted'): ?> Converti <?php break; ?>
                            <?php default: ?> <?php echo e(ucfirst($quote->status)); ?>

                        <?php endswitch; ?>
                    </span>
                </div>
            </div>
        </div>

        <!-- Tableau des articles -->
        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 45%">Article</th>
                    <th style="width: 10%" class="text-center">Qté</th>
                    <th style="width: 15%" class="text-right">Prix Unit.</th>
                    <th style="width: 10%" class="text-right">Remise</th>
                    <th style="width: 20%" class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $quote->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td>
                        <strong><?php echo e($item->product->name); ?></strong>
                        <?php if($item->product->code): ?>
                            <br><small style="color: #666;">Réf: <?php echo e($item->product->code); ?></small>
                        <?php endif; ?>
                        <?php if($item->description): ?>
                            <br><small style="color: #666;"><?php echo e($item->description); ?></small>
                        <?php endif; ?>
                    </td>
                    <td class="text-center"><?php echo e(number_format($item->quantity, 0, ',', ' ')); ?></td>
                    <td class="text-right"><?php echo e(number_format($item->unit_price, 0, ',', ' ')); ?> FCFA</td>
                    <td class="text-right">
                        <?php if($item->discount_amount > 0): ?>
                            <?php echo e(number_format($item->discount_amount, 0, ',', ' ')); ?> FCFA
                        <?php elseif($item->discount_percentage > 0): ?>
                            <?php echo e($item->discount_percentage); ?>%
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                    <td class="text-right"><strong><?php echo e(number_format($item->total_price, 0, ',', ' ')); ?> FCFA</strong></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="5" class="text-center" style="color: #999;">Aucun article dans ce devis</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Section des totaux -->
        <div class="totals-section">
            <table class="totals-table">
                <tr>
                    <td class="label">Sous-total:</td>
                    <td class="amount"><?php echo e(number_format($quote->subtotal_amount, 0, ',', ' ')); ?> FCFA</td>
                </tr>
                <?php if($quote->discount_amount > 0): ?>
                <tr>
                    <td class="label">Remise globale:</td>
                    <td class="amount">-<?php echo e(number_format($quote->discount_amount, 0, ',', ' ')); ?> FCFA</td>
                </tr>
                <?php endif; ?>
                <?php if($quote->tax_amount > 0): ?>
                <tr>
                    <td class="label">TVA (<?php echo e(config('app.tax_rate', 19.25)); ?>%):</td>
                    <td class="amount"><?php echo e(number_format($quote->tax_amount, 0, ',', ' ')); ?> FCFA</td>
                </tr>
                <?php endif; ?>
                <tr class="total-final">
                    <td class="label">TOTAL:</td>
                    <td class="amount"><?php echo e(number_format($quote->total_amount, 0, ',', ' ')); ?> FCFA</td>
                </tr>
            </table>
        </div>

        <!-- Informations de validité -->
        <div class="validity-info">
            <div class="validity-title">Validité de ce devis:</div>
            <?php if($quote->valid_until): ?>
                Ce devis est valable jusqu'au <strong><?php echo e($quote->valid_until->format('d/m/Y')); ?></strong>.
                <?php if($quote->isExpired()): ?>
                    <br><span style="color: #dc3545;">⚠️ Attention: Ce devis a expiré.</span>
                <?php endif; ?>
            <?php else: ?>
                Ce devis est valable 30 jours à compter de sa date d'émission.
            <?php endif; ?>
        </div>

        <!-- Notes et conditions -->
        <?php if($quote->notes || $quote->terms || $quote->payment_terms): ?>
        <div class="terms-section">
            <?php if($quote->notes): ?>
            <div class="terms-block">
                <div class="terms-title">Notes:</div>
                <div><?php echo e($quote->notes); ?></div>
            </div>
            <?php endif; ?>
            
            <?php if($quote->terms): ?>
            <div class="terms-block">
                <div class="terms-title">Conditions générales:</div>
                <div><?php echo nl2br(e($quote->terms)); ?></div>
            </div>
            <?php endif; ?>
            
            <?php if($quote->payment_terms): ?>
            <div class="terms-block">
                <div class="terms-title">Conditions de paiement:</div>
                <div><?php echo e($quote->payment_terms); ?></div>
            </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <!-- Pied de page -->
        <div class="footer">
            <p><strong>Merci pour votre confiance!</strong></p>
            <p>
                Pour accepter ce devis, veuillez nous contacter.<br>
                Devis généré le <?php echo e(now()->format('d/m/Y à H:i')); ?>

            </p>
            <p><?php echo e(config('app.name')); ?> - Tous droits réservés</p>
        </div>
    </div>

    <script>
        // Impression automatique lors de l'ouverture
        window.addEventListener('load', function() {
            // Petit délai pour laisser le CSS se charger
            setTimeout(function() {
                window.print();
            }, 500);
        });

        // Fonction de conversion en vente
        function convertToSale() {
            if (confirm('Êtes-vous sûr de vouloir convertir ce devis en vente?')) {
                // Rediriger vers la page de conversion ou faire un appel AJAX
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '/quotes/<?php echo e($quote->id); ?>/convert-to-sale';
                
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = '<?php echo e(csrf_token()); ?>';
                form.appendChild(csrfInput);
                
                document.body.appendChild(form);
                form.submit();
            }
        }
        
        // Raccourci clavier pour imprimer
        document.addEventListener('keydown', function(e) {
            if (e.ctrlKey && e.key === 'p') {
                e.preventDefault();
                window.print();
            }
            
            // Échap pour fermer
            if (e.key === 'Escape') {
                window.close();
            }
        });
    </script>
</body>
</html><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/quotes/print.blade.php ENDPATH**/ ?>