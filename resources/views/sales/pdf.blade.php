<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Historique des Ventes</title>
    <style>
        body {
            font-family: 'Helvetica', sans-serif;
            font-size: 10px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 25px;
        }
        .header h1 {
            margin: 0;
            font-size: 22px;
        }
        .header p {
            margin: 2px 0;
            font-size: 11px;
            color: #555;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 6px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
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
            font-size: 9px;
            color: #777;
        }
        .page-number:before {
            content: "Page " counter(page);
        }
        .filter-summary {
            font-size: 11px;
            margin-bottom: 15px;
            padding: 8px;
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $storeName }}</h1>
        <p>Historique des Ventes</p>
        <p>Généré le : {{ now()->format('d/m/Y H:i') }}</p>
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
                <th>ID</th>
                <th>Date</th>
                <th>Client</th>
                <th>Désignation</th>
                <th class="text-center">Articles</th>
                <th class="text-right">Total</th>
                <th>Vendeur</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sales as $sale)
                <tr>
                    <td>#{{ $sale->id }}</td>
                    <td>{{ $sale->created_at->format('d/m/Y') }}</td>
                    <td>{{ $sale->customer->name ?? 'Client anonyme' }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($sale->notes, 45) }}</td>
                    <td class="text-center">{{ $sale->items->count() }}</td>
                    <td class="text-right"><strong>{{ number_format($sale->total_amount, 0, ',', ' ') }} FCFA</strong></td>
                    <td>{{ $sale->user->name ?? 'N/A' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Aucune vente à afficher pour la période sélectionnée.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <span class="page-number"></span>
    </div>
</body>
</html>