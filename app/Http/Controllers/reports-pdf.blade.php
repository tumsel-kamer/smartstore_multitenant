<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Rapport des retours de vente</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; font-size: 10px; color: #333; }
        .container { width: 100%; margin: 0 auto; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 20px; }
        .header p { margin: 5px 0; font-size: 12px; color: #666; }
        .table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .table th, .table td { border: 1px solid #ddd; padding: 6px; text-align: left; }
        .table th { background-color: #f2f2f2; font-weight: bold; }
        .text-center { text-align: center; }
        .text-end { text-align: right; }
        .badge { display: inline-block; padding: .25em .4em; font-size: 75%; font-weight: 700; line-height: 1; text-align: center; white-space: nowrap; vertical-align: baseline; border-radius: .25rem; }
        .bg-info { background-color: #17a2b8; color: #fff; }
        .bg-secondary { background-color: #6c757d; color: #fff; }
        .text-danger { color: #dc3545; }
        .section-title { font-size: 16px; font-weight: bold; margin-top: 20px; margin-bottom: 10px; border-bottom: 1px solid #ccc; padding-bottom: 5px; }
        .stats-grid {
            display: -webkit-box;
            display: -ms-flexbox;
            display: flex;
            -ms-flex-wrap: wrap;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }
        .stat-card {
            -webkit-box-flex: 0;
            -ms-flex: 0 0 25%;
            flex: 0 0 25%;
            max-width: 25%;
            padding: 5px;
            box-sizing: border-box;
        }
        .stat-card-inner {
            border: 1px solid #eee;
            padding: 10px;
            border-radius: 4px;
            text-align: center;
        }
        .stat-card-title { font-size: 10px; text-transform: uppercase; color: #666; margin-bottom: 5px; }
        .stat-card-value { font-size: 16px; font-weight: bold; }
        .footer { position: fixed; bottom: 0; left: 0; right: 0; text-align: center; font-size: 9px; color: #999; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Rapport des retours de vente</h1>
            <p>Période du {{ $startDate->format('d/m/Y') }} au {{ $endDate->format('d/m/Y') }}</p>
        </div>

        <div class="section-title">Statistiques générales</div>
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-card-inner">
                    <div class="stat-card-title">Total des retours</div>
                    <div class="stat-card-value">{{ number_format($stats['total_returns']) }}</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-card-inner">
                    <div class="stat-card-title">Montant remboursé</div>
                    <div class="stat-card-value">{{ number_format($stats['total_refund_amount'], 0, ',', ' ') }} FCFA</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-card-inner">
                    <div class="stat-card-title">Articles retournés</div>
                    <div class="stat-card-value">{{ number_format($stats['total_items_returned']) }}</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-card-inner">
                    <div class="stat-card-title">En attente</div>
                    <div class="stat-card-value">{{ number_format($stats['pending_returns']) }}</div>
                </div>
            </div>
        </div>

        <div class="section-title">Top 10 des produits retournés</div>
        @if($topReturnedProducts->count() > 0)
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Produit</th>
                        <th class="text-center">Qté retournée</th>
                        <th class="text-end">Montant remboursé</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($topReturnedProducts as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <strong>{{ $item->product->name }}</strong>
                                @if($item->product->sku)<br><small>SKU: {{ $item->product->sku }}</small>@endif
                            </td>
                            <td class="text-center">{{ $item->total_returned }}</td>
                            <td class="text-end text-danger">{{ number_format($item->total_refund, 0, ',', ' ') }} FCFA</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p>Aucun produit retourné dans cette période.</p>
        @endif

        <div class="section-title">Analyse des motifs de retour</div>
        @if($returnReasons->count() > 0)
            <table class="table">
                <thead>
                    <tr>
                        <th>Motif</th>
                        <th class="text-center">Occurrences</th>
                        <th class="text-end">Montant total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($returnReasons as $reason)
                        <tr>
                            <td>{{ $reason->reason }}</td>
                            <td class="text-center">{{ $reason->count }}</td>
                            <td class="text-end text-danger">{{ number_format($reason->total_amount, 0, ',', ' ') }} FCFA</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p>Aucun motif de retour enregistré dans cette période.</p>
        @endif
    </div>

    <div class="footer">
        Rapport généré le {{ now()->format('d/m/Y à H:i') }}
    </div>
</body>
</html>

```

And that's it! After applying these changes, your reports page will have a new "Exporter en PDF" button that generates a clean, printable PDF of the current report.

<!--
[PROMPT_SUGGESTION]How can I add my company logo and address to the PDF header?[/PROMPT_SUGGESTION]
[PROMPT_SUGGESTION]Can you help me add a new chart to the main report page?[/PROMPT_SUGGESTION]
-->
