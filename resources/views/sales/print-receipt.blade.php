<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reçu de Vente #{{ $sale->id }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            margin: 0;
            padding: 20px;
            font-size: 12px;
            color: #333;
            line-height: 1.4;
        }
        
        .receipt-container {
            max-width: 400px;
            margin: 0 auto;
            background: white;
        }
        
        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
        }
        
        .company-name {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 8px;
            text-transform: uppercase;
        }
        
        .company-info {
            font-size: 10px;
            color: #666;
            line-height: 1.3;
        }
        
        .receipt-title {
            font-size: 16px;
            font-weight: bold;
            text-align: center;
            margin: 20px 0 15px 0;
            text-transform: uppercase;
            border: 2px solid #333;
            padding: 8px;
            background-color: #f0f0f0;
        }
        
        .receipt-info {
            margin-bottom: 20px;
            font-size: 11px;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 4px;
            border-bottom: 1px dotted #ccc;
            padding-bottom: 2px;
        }
        
        .info-label {
            font-weight: bold;
            min-width: 120px;
        }
        
        .items-section {
            margin: 20px 0;
        }
        
        .items-header {
            font-weight: bold;
            border-bottom: 2px solid #333;
            padding-bottom: 5px;
            margin-bottom: 10px;
            text-transform: uppercase;
            font-size: 11px;
        }
        
        .item-row {
            margin-bottom: 8px;
            padding-bottom: 6px;
            border-bottom: 1px dotted #ddd;
        }
        
        .item-name {
            font-weight: bold;
            margin-bottom: 2px;
        }
        
        .item-details {
            display: flex;
            justify-content: space-between;
            font-size: 10px;
            color: #666;
        }
        
        .item-total {
            display: flex;
            justify-content: space-between;
            font-weight: bold;
            margin-top: 3px;
        }
        
        .totals-section {
            margin-top: 20px;
            padding-top: 15px;
            border-top: 2px solid #333;
        }
        
        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
            padding: 3px 0;
        }
        
        .total-row.subtotal {
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
            margin-bottom: 8px;
        }
        
        .total-row.final-total {
            border-top: 2px solid #333;
            border-bottom: 2px solid #333;
            padding: 8px 0;
            font-size: 14px;
            font-weight: bold;
            margin-top: 8px;
        }
        
        .payment-info {
            margin-top: 15px;
            padding: 10px;
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 4px;
            text-align: center;
        }
        
        .payment-method {
            font-weight: bold;
            text-transform: uppercase;
            color: #007bff;
        }
        
        .footer {
            margin-top: 25px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 15px;
        }
        
        .thank-you {
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
        }
        
        .barcode-placeholder {
            text-align: center;
            margin: 15px 0;
            font-family: monospace;
            letter-spacing: 2px;
            background: repeating-linear-gradient(90deg, #000 0px, #000 2px, transparent 2px, transparent 4px);
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }
        
        @media print {
            body { 
                margin: 0; 
                padding: 10px; 
                font-size: 11px;
            }
            .no-print { 
                display: none !important; 
            }
            .receipt-container {
                margin: 0;
                max-width: none;
            }
        }
        
        .action-bar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: rgba(0,0,0,0.9);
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
            margin-top: 70px;
        }

        .status-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-completed { 
            background-color: #d4edda; 
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .status-pending { 
            background-color: #fff3cd; 
            color: #856404;
            border: 1px solid #ffeaa7;
        }

        .notes-section {
            margin-top: 15px;
            padding: 8px;
            background-color: #f8f9fa;
            border-left: 3px solid #007bff;
            font-size: 10px;
        }
    </style>
</head>
<body>
    <!-- Barre d'actions (non imprimée) -->
    <div class="action-bar no-print">
        <div>
            <strong>Reçu #{{ $sale->id }}</strong>
            <span class="status-badge status-{{ $sale->status ?? 'completed' }}">
                {{ $sale->status === 'completed' ? 'Payé' : 'En attente' }}
            </span>
        </div>
        <div>
            <button onclick="window.print()">
                <i class="fas fa-print"></i> Imprimer
            </button>
            <button onclick="window.close()">
                <i class="fas fa-times"></i> Fermer
            </button>
        </div>
    </div>

    <div class="main-content">
        <div class="receipt-container">
            <!-- En-tête -->
            <div class="header">
                <div class="company-name">{{ config('app.name', 'Mon Entreprise') }}</div>
                <div class="company-info">
                    123 Rue Example, Yaoundé<br>
                    Tél: +237 123 456 789<br>
                    Email: contact@entreprise.com<br>
                    RCCM: CM-YAO-01-2023-B12-00123
                </div>
            </div>

            <!-- Titre -->
            <div class="receipt-title">Reçu de Vente</div>

            <!-- Code-barres simulé -->
            <div class="barcode-placeholder no-print">
                {{ str_pad($sale->id, 8, '0', STR_PAD_LEFT) }}
            </div>

            <!-- Informations de la vente -->
            <div class="receipt-info">
                <div class="info-row">
                    <span class="info-label">Numéro de vente:</span>
                    <span>#{{ $sale->id }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Date/Heure:</span>
                    <span>{{ ($sale->sale_date ?? $sale->created_at)->format('d/m/Y H:i') }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Vendeur:</span>
                    <span>{{ $sale->user->name ?? 'N/A' }}</span>
                </div>
                @if($sale->customer)
                <div class="info-row">
                    <span class="info-label">Client:</span>
                    <span>{{ $sale->customer->name }}</span>
                </div>
                @if($sale->customer->phone)
                <div class="info-row">
                    <span class="info-label">Téléphone:</span>
                    <span>{{ $sale->customer->phone }}</span>
                </div>
                @endif
                @else
                <div class="info-row">
                    <span class="info-label">Client:</span>
                    <span>Vente au comptant</span>
                </div>
                @endif
            </div>

            <!-- Articles -->
            <div class="items-section">
                <div class="items-header">Articles Vendus</div>
                @foreach($sale->items as $item)
                <div class="item-row">
                    <div class="item-name">{{ $item->product->name }}</div>
                    @if($item->product->code)
                    <div style="font-size: 9px; color: #666; margin-bottom: 3px;">
                        Code: {{ $item->product->code }}
                    </div>
                    @endif
                    <div class="item-details">
                        <span>{{ $item->quantity }} x {{ number_format($item->unit_price, 0, ',', ' ') }} FCFA</span>
                    </div>
                    <div class="item-total">
                        <span>Total:</span>
                        <span>{{ number_format($item->total_price, 0, ',', ' ') }} FCFA</span>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Totaux -->
            <div class="totals-section">
                @if($sale->subtotal_amount && $sale->tax_amount)
                <div class="total-row subtotal">
                    <span>Sous-total HT:</span>
                    <span>{{ number_format($sale->subtotal_amount, 0, ',', ' ') }} FCFA</span>
                </div>
                <div class="total-row">
                    <span>TVA ({{ config('app.tax_rate', 19.25) }}%):</span>
                    <span>{{ number_format($sale->tax_amount, 0, ',', ' ') }} FCFA</span>
                </div>
                @endif
                
                @if($sale->discount_amount && $sale->discount_amount > 0)
                <div class="total-row">
                    <span>Remise:</span>
                    <span>-{{ number_format($sale->discount_amount, 0, ',', ' ') }} FCFA</span>
                </div>
                @endif

                <div class="total-row final-total">
                    <span>TOTAL À PAYER:</span>
                    <span>{{ number_format($sale->total_amount, 0, ',', ' ') }} FCFA</span>
                </div>
            </div>

            <!-- Mode de paiement -->
            <div class="payment-info">
                <div>Mode de paiement:</div>
                <div class="payment-method">
                    @switch($sale->payment_method)
                        @case('cash')
                            Espèces
                            @break
                        @case('card')
                            Carte Bancaire
                            @break
                        @case('mobile_money')
                            Mobile Money
                            @break
                        @case('check')
                            Chèque
                            @break
                        @case('bank_transfer')
                            Virement Bancaire
                            @break
                        @default
                            {{ ucfirst($sale->payment_method) }}
                    @endswitch
                </div>
            </div>

            <!-- Notes -->
            @if($sale->notes)
            <div class="notes-section">
                <strong>Remarques:</strong><br>
                {{ $sale->notes }}
            </div>
            @endif

            <!-- Pied de page -->
            <div class="footer">
                <div class="thank-you">Merci pour votre achat !</div>
                <div>
                    Conservez ce reçu pour tout échange ou réclamation.<br>
                    Service client: +237 123 456 789<br>
                    <small>Reçu généré le {{ now()->format('d/m/Y à H:i') }}</small>
                </div>
                <div style="margin-top: 15px; font-size: 9px;">
                    {{ config('app.name') }} - Votre satisfaction, notre priorité
                </div>
            </div>
        </div>
    </div>

    <script>
        // Impression automatique à l'ouverture
        window.addEventListener('load', function() {
            // Délai pour permettre le chargement complet
            setTimeout(function() {
                window.print();
            }, 600);
        });

        // Raccourcis clavier
        document.addEventListener('keydown', function(e) {
            // Ctrl+P pour imprimer
            if (e.ctrlKey && e.key === 'p') {
                e.preventDefault();
                window.print();
            }
            
            // Échap pour fermer
            if (e.key === 'Escape') {
                window.close();
            }
        });

        // Fermer automatiquement après impression (optionnel)
        window.addEventListener('afterprint', function() {
            // Décommenter la ligne suivante pour fermer automatiquement après impression
            // setTimeout(() => window.close(), 1000);
        });
    </script>
</body>
</html>