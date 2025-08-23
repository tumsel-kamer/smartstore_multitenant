<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Historique des Ventes</title>
    <style>
        body {
            font-family: 'Helvetica', sans-serif;
            font-size: 9px;
            color: #333;
            margin: 10px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 20px;
            color: #2c3e50;
        }
        .header p {
            margin: 2px 0;
            font-size: 10px;
            color: #555;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 4px;
            text-align: left;
            vertical-align: top;
            font-size: 8px;
        }
        th {
            background-color: #f8f9fa;
            font-weight: bold;
            color: #2c3e50;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .footer {
            position: fixed;
            bottom: -30px;
            left: 0;
            right: 0;
            height: 50px;
            text-align: center;
            font-size: 8px;
            color: #777;
        }
        .page-number:before {
            content: "Page " counter(page);
        }
        .filter-summary {
            font-size: 9px;
            margin-bottom: 15px;
            padding: 6px;
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 3px;
        }
        .badge {
            padding: 2px 4px;
            border-radius: 2px;
            color: white;
            font-size: 7px;
        }
        .badge-info {
            background-color: #17a2b8;
        }
        .badge-success {
            background-color: #28a745;
        }
        .badge-secondary {
            background-color: #6c757d;
        }
        .total-row {
            font-weight: bold;
            background-color: #f8f9fa;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $storeName }}</h1>
        <p>Historique des Ventes</p>
        <p>Généré le : {{ now()->format('d/m/Y à H:i') }}</p>
    </div>

    @if($date_from || $date_to || $customer)
        <div class="filter-summary">
            <strong>Filtres appliqués :</strong>
            @if($date_from) Date de début : {{ \Carbon\Carbon::parse($date_from)->format('d/m/Y') }}. @endif
            @if($date_to) Date de fin : {{ \Carbon\Carbon::parse($date_to)->format('d/m/Y') }}. @endif
            @if($customer) Client : {{ $customer->name }}. @endif
        </div>
    @endif

    <table>
        <thead>
            <tr>
                <th style="width: 8%">ID</th>
                <th style="width: 10%">Date</th>
                <th style="width: 15%">Client</th>
                <th style="width: 20%">Désignation</th>
                <th style="width: 8%" class="text-center">Articles</th>
                <th style="width: 12%" class="text-right">Sous-total</th>
                <th style="width: 8%" class="text-center">Remise</th>
                <th style="width: 12%" class="text-right">Total</th>
                <th style="width: 7%">Vendeur</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totalSubtotal = 0;
                $totalAmount = 0;
                $totalItems = 0;
                $totalSales = $sales->count();
            @endphp
            
            @forelse($sales as $sale)
                @php
                    $totalSubtotal += $sale->subtotal;
                    $totalAmount += $sale->total_amount;
                    $totalItems += $sale->items->count();
                @endphp
                <tr>
                    <td><strong>#{{ $sale->id }}</strong></td>
                    <td>{{ ($sale->sale_date ?? $sale->created_at)->format('d/m/Y') }}</td>
                    <td>
                        @if($sale->customer)
                            {{ $sale->customer->name }}
                        @else
                            <em>Client anonyme</em>
                        @endif
                    </td>
                    <td>{{ \Illuminate\Support\Str::limit($sale->notes, 30) ?: '-' }}</td>
                    <td class="text-center">{{ $sale->items->count() }}</td>
                    <td class="text-right">{{ number_format($sale->subtotal, 0, ',', ' ') }} FCFA</td>
                    <td class="text-center">
                        @if($sale->discount_percentage > 0)
                            {{ $sale->discount_percentage }}%
                        @else
                            -
                        @endif
                    </td>
                    <td class="text-right"><strong>{{ number_format($sale->total_amount, 0, ',', ' ') }} FCFA</strong></td>
                    <td>{{ \Illuminate\Support\Str::limit($sale->user->name ?? 'N/A', 10) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center" style="padding: 20px;">
                        <em>Aucune vente à afficher pour la période sélectionnée.</em>
                    </td>
                </tr>
            @endforelse
            
            @if($totalSales > 0)
                <tr class="total-row">
                    <td colspan="4" class="text-right"><strong>TOTAUX ({{ $totalSales }} ventes)</strong></td>
                    <td class="text-center"><strong>{{ $totalItems }}</strong></td>
                    <td class="text-right"><strong>{{ number_format($totalSubtotal, 0, ',', ' ') }} FCFA</strong></td>
                    <td class="text-center">-</td>
                    <td class="text-right"><strong>{{ number_format($totalAmount, 0, ',', ' ') }} FCFA</strong></td>
                    <td>-</td>
                </tr>
            @endif
        </tbody>
    </table>

    @if($totalSales > 0)
        <div style="font-size: 9px; margin-top: 20px; padding: 10px; background-color: #f8f9fa; border-radius: 3px;">
            <strong>Résumé:</strong>
            Nombre total de ventes: {{ $totalSales }} | 
            Articles vendus: {{ $totalItems }} | 
            Chiffre d'affaires: {{ number_format($totalAmount, 0, ',', ' ') }} FCFA
            @if($totalSales > 0)
                | Panier moyen: {{ number_format($totalAmount / $totalSales, 0, ',', ' ') }} FCFA
            @endif
        </div>
    @endif

    <div class="footer">
        <span class="page-number"></span>
        <br>
        <small>Document généré automatiquement - {{ config('app.name') }}</small>
    </div>
</body>
</html>