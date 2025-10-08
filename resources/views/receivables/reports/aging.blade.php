<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 mb-0">
                <a href="{{ route('receivables.reports.index') }}" class="text-decoration-none text-muted me-2">
                    <i class="fas fa-arrow-left"></i>
                </a>
                Rapport d'Âge des Créances
            </h2>
            <div>
                <button class="btn btn-outline-success btn-sm" onclick="window.print()">
                    <i class="fas fa-print"></i> Imprimer
                </button>
                <a href="{{ route('receivables.reports.exportPdf', ['type' => 'aging']) }}" class="btn btn-outline-danger btn-sm">
                    <i class="fas fa-file-pdf"></i> Export PDF
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-4">
        <div class="container-fluid">
            {{-- Résumé par tranche d'âge --}}
            <div class="row g-3 mb-4">
                @foreach($summary as $key => $data)
                    <div class="col-lg col-md-6">
                        <div class="card border-0 shadow-sm h-100 {{ $key === '90+' ? 'border-danger border-2' : '' }}">
                            <div class="card-body">
                                <h6 class="text-muted mb-2">{{ $data['label'] }}</h6>
                                <h4 class="mb-1 {{ $key === '90+' ? 'text-danger' : '' }}">
                                    {{ number_format($data['amount'], 0, ',', ' ') }} FCFA
                                </h4>
                                <small class="text-muted">{{ $data['count'] }} créance(s)</small>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Graphique --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">Répartition par Âge</h5>
                </div>
                <div class="card-body">
                    <canvas id="agingChart" height="100"></canvas>
                </div>
            </div>

            {{-- Tableau détaillé --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">Détail des Créances</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="px-4">Référence</th>
                                    <th>Client</th>
                                    <th>Date Échéance</th>
                                    <th>Jours de Retard</th>
                                    <th>Catégorie</th>
                                    <th class="text-end px-4">Montant Dû</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($agingData->sortBy('days_overdue') as $item)
                                    <tr class="{{ $item['category'] === '90+' ? 'table-danger' : '' }}">
                                        <td class="px-4">
                                            <a href="{{ route('receivables.show', $item['receivable']) }}" class="text-decoration-none">
                                                {{ $item['receivable']->reference }}
                                            </a>
                                        </td>
                                        <td>
                                            <strong>{{ $item['receivable']->customer->name }}</strong>
                                            @if($item['receivable']->customer->phone)
                                                <br><small class="text-muted">{{ $item['receivable']->customer->phone }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            {{ $item['receivable']->due_date->format('d/m/Y') }}
                                        </td>
                                        <td>
                                            @if($item['days_overdue'] > 0)
                                                <span class="badge bg-danger">{{ $item['days_overdue'] }} jours</span>
                                            @else
                                                <span class="badge bg-success">En cours</span>
                                            @endif
                                        </td>
                                        <td>
                                            @php
                                                $badges = [
                                                    'current' => 'success',
                                                    '0-30' => 'warning',
                                                    '31-60' => 'orange',
                                                    '61-90' => 'danger',
                                                    '90+' => 'dark'
                                                ];
                                            @endphp
                                            <span class="badge bg-{{ $badges[$item['category']] ?? 'secondary' }}">
                                                {{ $summary[$item['category']]['label'] }}
                                            </span>
                                        </td>
                                        <td class="text-end px-4">
                                            <strong class="{{ $item['days_overdue'] > 0 ? 'text-danger' : '' }}">
                                                {{ number_format($item['receivable']->remaining_amount, 0, ',', ' ') }} FCFA
                                            </strong>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="bg-light">
                                <tr>
                                    <th colspan="5" class="px-4">Total</th>
                                    <th class="text-end px-4">
                                        <strong class="text-danger">
                                            {{ number_format($agingData->sum('receivable.remaining_amount'), 0, ',', ' ') }} FCFA
                                        </strong>
                                    </th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        const ctx = document.getElementById('agingChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: [
                    @foreach($summary as $key => $data)
                        '{{ $data['label'] }}',
                    @endforeach
                ],
                datasets: [{
                    label: 'Montant (FCFA)',
                    data: [
                        @foreach($summary as $data)
                            {{ $data['amount'] }},
                        @endforeach
                    ],
                    backgroundColor: [
                        '#198754', // Vert - En cours
                        '#ffc107', // Jaune - 0-30
                        '#fd7e14', // Orange - 31-60
                        '#dc3545', // Rouge - 61-90
                        '#000000', // Noir - 90+
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return new Intl.NumberFormat('fr-FR').format(value) + ' FCFA';
                            }
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return new Intl.NumberFormat('fr-FR').format(context.parsed.y) + ' FCFA';
                            }
                        }
                    }
                }
            }
        });
    </script>
    @endpush

    <style>
        @media print {
            .btn { display: none !important; }
            nav { display: none !important; }
        }
    </style>
</x-app-layout>