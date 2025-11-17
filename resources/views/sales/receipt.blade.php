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
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }
        
        .company-name {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .receipt-title {
            font-size: 16px;
            font-weight: bold;
            margin: 20px 0;
        }
        
        .receipt-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        
        .info-block {
            margin-bottom: 10px;
        }
        
        .info-label {
            font-weight: bold;
            display: inline-block;
            width: 120px;
        }
        
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        
        .items-table th,
        .items-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        
        .items-table th {
            background-color: #f5f5f5;
            font-weight: bold;
        }
        
        .items-table .text-right {
            text-align: right;
        }
        
        .items-table .text-center {
            text-align: center;
        }
        
        .totals {
            margin-top: 20px;
            float: right;
            width: 300px;
        }
        
        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
            padding: 5px 0;
        }
        
        .total-row.grand-total {
            border-top: 2px solid #333;
            border-bottom: 2px solid #333;
            font-weight: bold;
            font-size: 14px;
            margin-top: 10px;
            padding: 10px 0;
        }
        
        .footer {
            clear: both;
            margin-top: 40px;
            text-align: center;
            border-top: 1px solid #ddd;
            padding-top: 20px;
            font-size: 10px;
            color: #666;
        }
        
        .payment-info {
            margin-top: 20px;
            padding: 10px;
            background-color: #f9f9f9;
            border: 1px solid #ddd;
        }
        
        @media print {
            body {
                margin: 0;
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        @php
            // Récupérer les informations du magasin de l'utilisateur connecté
            $store = $sale->user->store ?? null;
            $storeName = $store ? $store->name : env('STORE_NAME', config('app.name', 'SmartStore'));
            $storeAddress = $store ? $store->address : env('STORE_ADDRESS', 'Votre adresse d\'entreprise');
            $storePhone = $store ? $store->phone : env('STORE_PHONE', '+XXX XX XX XX XX');
            $storeEmail = $store ? $store->email : env('STORE_EMAIL', 'contact@entreprise.com');
        @endphp
        
        <div class="company-name">{{ $storeName }}</div>
        <div>{{ $storeAddress }}</div>
        <div>Téléphone: {{ $storePhone }}</div>
        <div>Email: {{ $storeEmail }}</div>
    </div>

    <div class="receipt-title">REÇU DE VENTE</div>

    <div class="receipt-info">
        <div class="info-block">
            <div><span class="info-label">Numéro:</span> #{{ $sale->id }}</div>
            <div><span class="info-label">Date:</span> {{ $sale->sale_date ? $sale->sale_date->format('d/m/Y H:i') : $sale->created_at->format('d/m/Y H:i') }}</div>
            <div><span class="info-label">Vendeur:</span> {{ $sale->user->name ?? 'N/A' }}</div>
        </div>
        
        <div class="info-block">
            @if($sale->customer)
                <div><span class="info-label">Client:</span> {{ $sale->customer->name }}</div>
                @if($sale->customer->email)
                    <div><span class="info-label">Email:</span> {{ $sale->customer->email }}</div>
                @endif
                @if($sale->customer->phone)
                    <div><span class="info-label">Téléphone:</span> {{ $sale->customer->phone }}</div>
                @endif
            @else
                <div><span class="info-label">Client:</span> Vente directe</div>
            @endif
        </div>
    </div>

    <table class="items-table">
        <thead>
            <tr>
                <th>Article</th>
                <th class="text-center">Qté</th>
                <th class="text-right">Prix Unit.</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sale->items as $item)
            <tr>
                <td>
                    <strong>{{ $item->product->name }}</strong>
                    @if($item->product->code)
                        <br><small>Code: {{ $item->product->code }}</small>
                    @endif
                </td>
                <td class="text-center">{{ $item->quantity }}</td>
                <td class="text-right">{{ format_currency($item->unit_price) }}</td>
                <td class="text-right">{{ format_currency($item->total_price) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals">
        @if($sale->subtotal && $sale->tax_amount)
            <div class="total-row">
                <span>Sous-total:</span>
                <span>{{ format_currency($sale->subtotal) }}</span>
            </div>
            @if($sale->discount_amount > 0)
                <div class="total-row">
                    <span>Remise:</span>
                    <span>- {{ format_currency($sale->discount_amount) }}</span>
                </div>
            @endif
            <div class="total-row">
                <span>TVA ({{ $sale->user->store->tax_rate ?? 19.25 }}%):</span>
                <span>{{ format_currency($sale->tax_amount) }}</span>
            </div>
        @endif
        
        <div class="total-row grand-total">
            <span>TOTAL:</span>
            <span>{{ format_currency($sale->total_amount) }}</span>
        </div>
    </div>

    <div class="payment-info">
        <strong>Mode de paiement:</strong> 
        @switch($sale->payment_method)
            @case('cash')
                Espèces
                @break
            @case('card')
                Carte bancaire
                @break
            @case('check')
                Chèque
                @break
            @case('transfer')
                Virement
                @break
            @default
                {{ ucfirst($sale->payment_method) }}
        @endswitch
        
        @if($sale->notes)
            <br><strong>Notes:</strong> {{ $sale->notes }}
        @endif
    </div>

    <div class="footer">
        <p>Merci de votre visite !</p>
        <p>Reçu généré le {{ now()->format('d/m/Y à H:i') }}</p>
        <p>{{ $storeName }} - Tous droits réservés</p>
    </div>

    <script>
        // Auto-print when opened in new window
        window.onload = function() {
            if (window.location.search.includes('print=1')) {
                window.print();
            }
        }
    </script>
</body>
</html>