<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Devis #{{ $quote->id }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            margin: 0;
            padding: 20px;
            font-size: 12px;
            color: #333;
        }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 20px; }
        .company-name { font-size: 20px; font-weight: bold; margin-bottom: 5px; }
        .receipt-title { font-size: 18px; font-weight: bold; margin: 20px 0; text-transform: uppercase; }
        .receipt-info { display: flex; justify-content: space-between; margin-bottom: 20px; flex-wrap: wrap; }
        .info-block { margin-bottom: 10px; width: 48%; }
        .info-label { font-weight: bold; display: inline-block; width: 120px; }
        .items-table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        .items-table th, .items-table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .items-table th { background-color: #f5f5f5; font-weight: bold; }
        .items-table .text-right { text-align: right; }
        .items-table .text-center { text-align: center; }
        .totals { margin-top: 20px; float: right; width: 300px; }
        .total-row { display: flex; justify-content: space-between; margin-bottom: 5px; padding: 5px 0; }
        .total-row.grand-total { border-top: 2px solid #333; border-bottom: 2px solid #333; font-weight: bold; font-size: 14px; margin-top: 10px; padding: 10px 0; }
        .footer { clear: both; margin-top: 40px; text-align: center; border-top: 1px solid #ddd; padding-top: 20px; font-size: 10px; color: #666; }
        @media print {
            body { margin: 0; padding: 10px; }
            .no-print { display: none; }
        }
        .action-bar {
            padding: 10px 20px;
            background-color: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
            text-align: right;
        }
        .btn {
            padding: 8px 16px;
            background-color: #0d6efd;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="action-bar no-print">
        <button class="btn" onclick="convertToSale()">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-left-right" viewBox="0 0 16 16" style="vertical-align: -2px; margin-right: 5px;"><path fill-rule="evenodd" d="M1 11.5a.5.5 0 0 0 .5.5h11.793l-3.147 3.146a.5.5 0 0 0 .708.708l4-4a.5.5 0 0 0 0-.708l-4-4a.5.5 0 0 0-.708.708L13.293 11H1.5a.5.5 0 0 0-.5.5m14-7a.5.5 0 0 1-.5.5H2.707l3.147 3.146a.5.5 0 1 1-.708.708l-4-4a.5.5 0 0 1 0-.708l4-4a.5.5 0 1 1 .708.708L2.707 4H14.5a.5.5 0 0 1 .5.5"/></svg>
            Convertir en Vente
        </button>
    </div>

    <div class="header">
        <div class="company-name">{{ config('app.name', 'LENORVEGUEN LAPTOP') }}</div>
        <div>Votre adresse d'entreprise</div>
        <div>Téléphone: +XXX XX XX XX XX</div>
        <div>Email: contact@entreprise.com</div>
    </div>

    <div class="receipt-title">DEVIS</div>

    <div class="receipt-info">
        <div class="info-block">
            <div><span class="info-label">Numéro de Devis:</span> #{{ $quote->id }}</div>
            <div><span class="info-label">Date:</span> {{ $quote->quote_date->format('d/m/Y') }}</div>
            <div><span class="info-label">Émis par:</span> {{ $quote->user->name ?? 'N/A' }}</div>
        </div>
        
        <div class="info-block">
            @if($quote->customer)
                <div><span class="info-label">Client:</span> {{ $quote->customer->name }}</div>
                @if($quote->customer->email)
                    <div><span class="info-label">Email:</span> {{ $quote->customer->email }}</div>
                @endif
                @if($quote->customer->phone)
                    <div><span class="info-label">Téléphone:</span> {{ $quote->customer->phone }}</div>
                @endif
            @else
                <div><span class="info-label">Client:</span> Client au comptant</div>
            @endif
        </div>
    </div>

    <table class="items-table">
        <thead>
            <tr>
                <th>Article</th>
                <th class="text-center">Qté</th>
                <th class="text-right">Prix Unit. TTC</th>
                <th class="text-right">Total TTC</th>
            </tr>
        </thead>
        <tbody>
            @foreach($quote->items as $item)
            <tr>
                <td>
                    <strong>{{ $item->product->name }}</strong>
                    @if($item->product->code)
                        <br><small>Code: {{ $item->product->code }}</small>
                    @endif
                </td>
                <td class="text-center">{{ $item->quantity }}</td>
                <td class="text-right">{{ number_format($item->unit_price * (1 + (config('app.tax_rate', 19.25) / 100)), 2, ',', ' ') }} FCFA</td>
                <td class="text-right">{{ number_format($item->total_price * (1 + (config('app.tax_rate', 19.25) / 100)), 2, ',', ' ') }} FCFA</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals">
        <div class="total-row">
            <span>Sous-total HT:</span>
            <span>{{ number_format($quote->subtotal_amount, 2, ',', ' ') }} FCFA</span>
        </div>
        <div class="total-row">
            <span>TVA ({{ config('app.tax_rate', 19.25) }}%):</span>
            <span>{{ number_format($quote->tax_amount, 2, ',', ' ') }} FCFA</span>
        </div>
        
        <div class="total-row grand-total">
            <span>TOTAL TTC:</span>
            <span>{{ number_format($quote->total_amount, 2, ',', ' ') }} FCFA</span>
        </div>
    </div>

    <div class="footer">
        <p>{{ $quote->notes }}</p>
        <p>Devis généré le {{ now()->format('d/m/Y à H:i') }}</p>
        <p>{{ config('app.name') }} - Tous droits réservés</p>
    </div>

    <script>
        // Stocker les données du brouillon dans une variable globale
        window.quoteData = @json($draftData ?? null);

        window.onload = function() {
            window.print();
        }

        function convertToSale() {
            if (window.quoteData) {
                // Sauvegarder les données dans localStorage pour les récupérer sur la page POS
                localStorage.setItem('pendingSaleFromQuote', JSON.stringify(window.quoteData));
                
                // Rediriger vers la page de création de vente
                window.location.href = "{{ route('sales.create') }}";
            } else {
                alert("Erreur: Données du devis introuvables.");
            }
        }
    </script>
</body>
</html>
