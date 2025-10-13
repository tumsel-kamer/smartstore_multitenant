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
    <p>Généré le : {{ now()->format('d/m/Y H:i') }}</p>
    
    @if(isset($data) && count($data) > 0)
        <table>
            <thead>
                <tr>
                    <th>Référence</th>
                    <th>Montant</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $item)
                    <tr>
                        <td>{{ $item->reference ?? 'N/A' }}</td>
                        <td>{{ number_format($item->total_amount ?? 0, 2) }}</td>
                        <td>{{ $item->created_at->format('d/m/Y') ?? 'N/A' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>Aucune donnée disponible.</p>
    @endif
</body>
</html>