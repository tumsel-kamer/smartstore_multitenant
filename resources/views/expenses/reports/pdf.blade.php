<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Export Dépenses</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 10px;
            line-height: 1.4;
            color: #333;
        }
        
        .header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #4472C4;
        }
        
        .header h1 {
            color: #4472C4;
            font-size: 20px;
            margin-bottom: 5px;
        }
        
        .header p {
            color: #666;
            font-size: 9px;
        }
        
        .stats {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }
        
        .stat-box {
            display: table-cell;
            width: 25%;
            padding: 10px;
            text-align: center;
            background: #f8f9fa;
            border: 1px solid #dee2e6;
        }
        
        .stat-box h3 {
            font-size: 16px;
            color: #4472C4;
            margin-bottom: 3px;
        }
        
        .stat-box p {
            font-size: 8px;
            color: #666;
        }
        
        .section-title {
            font-size: 14px;
            font-weight: bold;
            color: #4472C4;
            margin: 20px 0 10px 0;
            padding-bottom: 5px;
            border-bottom: 1px solid #dee2e6;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        table thead {
            background: #4472C4;
            color: white;
        }
        
        table th {
            padding: 8px 5px;
            text-align: left;
            font-size: 9px;
            font-weight: bold;
        }
        
        table td {
            padding: 6px 5px;
            border-bottom: 1px solid #dee2e6;
            font-size: 9px;
        }
        
        table tbody tr:nth-child(even) {
            background: #f8f9fa;
        }
        
        .badge {
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 8px;
            font-weight: bold;
        }
        
        .amount {
            font-weight: bold;
            color: #4472C4;
        }
        
        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            text-align: center;
            font-size: 8px;
            color: #666;
            padding-top: 10px;
            border-top: 1px solid #dee2e6;
        }
        
        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>RAPPORT DES DÉPENSES</h1>
        <p>Généré le {{ now()->format('d/m/Y à H:i') }}</p>
        @if($stats['date_from'] || $stats['date_to'])
            <p>
                Période: 
                {{ $stats['date_from'] ? \Carbon\Carbon::parse($stats['date_from'])->format('d/m/Y') : 'Début' }}
                - 
                {{ $stats['date_to'] ? \Carbon\Carbon::parse($stats['date_to'])->format('d/m/Y') : 'Aujourd\'hui' }}
            </p>
        @endif
    </div>

    <!-- Statistiques -->
    <div class="stats">
        <div class="stat-box">
            <h3>{{ number_format($stats['total'], 0, ',', ' ') }}</h3>
            <p>TOTAL (FCFA)</p>
        </div>
        <div class="stat-box">
            <h3>{{ $stats['count'] }}</h3>
            <p>DÉPENSES</p>
        </div>
        <div class="stat-box">
            <h3>{{ number_format($stats['average'], 0, ',', ' ') }}</h3>
            <p>MOYENNE (FCFA)</p>
        </div>
        <div class="stat-box">
            <h3>{{ $byCategory->count() }}</h3>
            <p>CATÉGORIES</p>
        </div>
    </div>

    <!-- Résumé par catégorie -->
    @if($byCategory->isNotEmpty())
        <h2 class="section-title">Résumé par Catégorie</h2>
        <table>
            <thead>
                <tr>
                    <th>Catégorie</th>
                    <th style="text-align: center;">Nombre</th>
                    <th style="text-align: right;">Total (FCFA)</th>
                    <th style="text-align: right;">% du Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($byCategory as $cat)
                    <tr>
                        <td>{{ $cat['category'] }}</td>
                        <td style="text-align: center;">{{ $cat['count'] }}</td>
                        <td style="text-align: right;" class="amount">
                            {{ number_format($cat['total'], 2, ',', ' ') }}
                        </td>
                        <td style="text-align: right;">
                            {{ $stats['total'] > 0 ? number_format(($cat['total'] / $stats['total']) * 100, 1) : 0 }}%
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <!-- Liste détaillée -->
    <h2 class="section-title">Détail des Dépenses</h2>
    <table>
        <thead>
            <tr>
                <th width="10%">Date</th>
                <th width="15%">Catégorie</th>
                <th width="35%">Description</th>
                <th width="20%">Fournisseur</th>
                <th width="20%" style="text-align: right;">Montant</th>
            </tr>
        </thead>
        <tbody>
            @foreach($expenses as $expense)
                <tr>
                    <td>{{ $expense->expense_date->format('d/m/Y') }}</td>
                    <td>
                        {{ $expense->expenseCategory->name ?? 'N/A' }}
                    </td>
                    <td>
                        {{ Str::limit($expense->description, 60) }}
                        @if($expense->receipt_number)
                            <br><small style="color: #666;">Reçu: {{ $expense->receipt_number }}</small>
                        @endif
                    </td>
                    <td>{{ $expense->vendor_name ?? '-' }}</td>
                    <td style="text-align: right;" class="amount">
                        {{ number_format($expense->amount, 2, ',', ' ') }}
                    </td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr style="background: #4472C4; color: white; font-weight: bold;">
                <td colspan="4" style="text-align: right; padding: 8px;">TOTAL GÉNÉRAL:</td>
                <td style="text-align: right; padding: 8px;">
                    {{ number_format($stats['total'], 2, ',', ' ') }} FCFA
                </td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <p>Document généré automatiquement - SmartStore Management System</p>
        <p>Page {PAGENO} sur {nb}</p>
    </div>
</body>
</html>