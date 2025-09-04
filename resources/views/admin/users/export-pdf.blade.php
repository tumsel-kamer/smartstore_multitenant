<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Export des Utilisateurs</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            margin: 20px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #333;
        }
        .header h1 {
            color: #333;
            margin: 0;
            font-size: 24px;
            font-weight: bold;
        }
        .export-info {
            text-align: center;
            color: #666;
            margin-bottom: 20px;
            font-size: 11px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th {
            background-color: #f8f9fa;
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            font-weight: bold;
            font-size: 11px;
        }
        td {
            border: 1px solid #ddd;
            padding: 8px;
            font-size: 10px;
            vertical-align: top;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .status-active {
            color: #28a745;
            font-weight: bold;
        }
        .status-inactive {
            color: #dc3545;
            font-weight: bold;
        }
        .roles {
            font-style: italic;
            color: #6c757d;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        .total-count {
            margin: 20px 0;
            padding: 10px;
            background-color: #e9ecef;
            border-left: 4px solid #007bff;
            font-weight: bold;
            font-size: 12px;
        }
        .no-data {
            text-align: center;
            font-style: italic;
            color: #666;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Liste des Utilisateurs</h1>
    </div>
    
    <div class="export-info">
        Exporté le {{ now()->format('d/m/Y à H:i') }}
    </div>

    <div class="total-count">
        Total : {{ count($users) }} utilisateur{{ count($users) > 1 ? 's' : '' }}
    </div>

    @if(count($users) > 0)
        <table>
            <thead>
                <tr>
                    <th style="width: 20%">Nom</th>
                    <th style="width: 25%">Email</th>
                    <th style="width: 15%">Téléphone</th>
                    <th style="width: 10%">Statut</th>
                    <th style="width: 20%">Rôles</th>
                    <th style="width: 10%">Créé le</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->phone ?? '-' }}</td>
                        <td class="{{ $user->is_active ? 'status-active' : 'status-inactive' }}">
                            {{ $user->is_active ? 'Actif' : 'Inactif' }}
                        </td>
                        <td class="roles">
                            @if($user->roles && $user->roles->count() > 0)
                                {{ $user->roles->pluck('name')->join(', ') }}
                            @else
                                <em>Aucun rôle</em>
                            @endif
                        </td>
                        <td>{{ $user->created_at->format('d/m/Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="no-data">
            <p>Aucun utilisateur trouvé avec les critères de recherche spécifiés.</p>
        </div>
    @endif

    <div class="footer">
        <p>Document généré automatiquement le {{ now()->format('d/m/Y à H:i:s') }}</p>
        @if(auth()->user())
            <p>Exporté par : {{ auth()->user()->name }} ({{ auth()->user()->email }})</p>
        @endif
    </div>
</body>
</html>