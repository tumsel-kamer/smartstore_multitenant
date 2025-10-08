<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 mb-0">
                <i class="fas fa-chart-bar text-primary"></i>
                Rapports des Créances
            </h2>
            <div>
                <a href="{{ route('receivables.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-list"></i> Liste des créances
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-4">
        <div class="container-fluid">
            {{-- Vue d'ensemble --}}
            <div class="row g-3 mb-4">
                <div class="col-lg-3 col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="bg-primary bg-opacity-10 rounded-circle p-3">
                                        <i class="fas fa-coins fa-2x text-primary"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="text-muted small mb-1">Total Créances</h6>
                                    <h4 class="mb-0">{{ number_format($overview['total_receivables'], 0, ',', ' ') }}</h4>
                                    <small class="text-muted">FCFA</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="bg-success bg-opacity-10 rounded-circle p-3">
                                        <i class="fas fa-check-circle fa-2x text-success"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="text-muted small mb-1">Total Payé</h6>
                                    <h4 class="mb-0">{{ number_format($overview['total_paid'], 0, ',', ' ') }}</h4>
                                    <small class="text-muted">FCFA</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="bg-warning bg-opacity-10 rounded-circle p-3">
                                        <i class="fas fa-hourglass-half fa-2x text-warning"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="text-muted small mb-1">Reste à Recouvrer</h6>
                                    <h4 class="mb-0">{{ number_format($overview['total_remaining'], 0, ',', ' ') }}</h4>
                                    <small class="text-muted">FCFA</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="bg-danger bg-opacity-10 rounded-circle p-3">
                                        <i class="fas fa-exclamation-triangle fa-2x text-danger"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="text-muted small mb-1">En Retard</h6>
                                    <h4 class="mb-0">{{ $overview['overdue_count'] }}</h4>
                                    <small class="text-danger">{{ number_format($overview['overdue_amount'], 0, ',', ' ') }} FCFA</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4 mb-4">
                {{-- Créances par statut --}}
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white border-bottom">
                            <h5 class="mb-0">Créances par Statut</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="statusChart" height="250"></canvas>
                        </div>
                    </div>
                </div>

                {{-- Évolution des paiements --}}
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white border-bottom">
                            <h5 class="mb-0">Évolution des Paiements (30 derniers jours)</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="paymentsChart" height="250"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4 mb-4">
                {{-- Top 10 clients --}}
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-bottom">
                            <h5 class="mb-0">Top 10 Clients avec Créances</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="bg-light">
                                        <tr>
                                            <th class="px-4">Client</th>
                                            <th class="text-end px-4">Montant Dû</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($topCustomers as $item)
                                            <tr>
                                                <td class="px-4">
                                                    <a href="{{ route('customers.show', $item->customer) }}" class="text-decoration-none">
                                                        {{ $item->customer->name }}
                                                    </a>
                                                </td>
                                                <td class="text-end px-4">
                                                    <strong class="text-danger">
                                                        {{ number_format($item->total, 0, ',', ' ') }} FCFA
                                                    </strong>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="2" class="text-center py-4 text-muted">
                                                    Aucune donnée disponible
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Créances anciennes --}}
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-bottom">
                            <h5 class="mb-0">Créances Anciennes (>90 jours)</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="bg-light">
                                        <tr>
                                            <th class="px-4">Référence</th>
                                            <th>Client</th>
                                            <th class="text-end px-4">Montant</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($oldReceivables->take(10) as $receivable)
                                            <tr>
                                                <td class="px-4">
                                                    <a href="{{ route('receivables.show', $receivable) }}" class="text-decoration-none">
                                                        {{ $receivable->reference }}
                                                    </a>
                                                    <br><small class="text-muted">{{ $receivable->due_date->diffForHumans() }}</small>
                                                </td>
                                                <td>{{ $receivable->customer->name }}</td>
                                                <td class="text-end px-4">
                                                    <strong class="text-danger">
                                                        {{ number_format($receivable->remaining_amount, 0, ',', ' ') }} FCFA
                                                    </strong>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="3" class="text-center py-4 text-success">
                                                    <i class="fas fa-check-circle fa-2x mb-2"></i>
                                                    <p class="mb-0">Aucune créance ancienne</p>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        @if($oldReceivables->count() > 10)
                            <div class="card-footer bg-white text-center">
                                <small class="text-muted">Et {{ $oldReceivables->count() - 10 }} autre(s)...</small>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Liens rapides vers les rapports détaillés --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">Rapports Détaillés</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <a href="{{ route('receivables.reports.aging') }}" class="btn btn-outline-primary w-100 py-3">
                                <i class="fas fa-clock fa-2x mb-2"></i>
                                <br>Âge des Créances
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('receivables.reports.byCustomer') }}" class="btn btn-outline-success w-100 py-3">
                                <i class="fas fa-users fa-2x mb-2"></i>
                                <br>Par Client
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('receivables.reports.payments') }}" class="btn btn-outline-info w-100 py-3">
                                <i class="fas fa-money-bill-wave fa-2x mb-2"></i>
                                <br>Paiements Reçus
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('receivables.reports.reminders') }}" class="btn btn-outline-warning w-100 py-3">
                                <i class="fas fa-bell fa-2x mb-2"></i>
                                <br>Relances
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        // Graphique par statut
        const statusCtx = document.getElementById('statusChart').getContext('2d');
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: [
                    @foreach($byStatus as $item)
                        '{{ ucfirst($item->status) }}',
                    @endforeach
                ],
                datasets: [{
                    data: [
                        @foreach($byStatus as $item)
                            {{ $item->total }},
                        @endforeach
                    ],
                    backgroundColor: [
                        '#ffc107', // warning - pending
                        '#0dcaf0', // info - partial
                        '#198754', // success - paid
                        '#dc3545', // danger - overdue
                        '#6c757d', // secondary - cancelled
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.label + ': ' + 
                                       new Intl.NumberFormat('fr-FR').format(context.parsed) + ' FCFA';
                            }
                        }
                    }
                }
            }
        });

        // Graphique d'évolution des paiements
        const paymentsCtx = document.getElementById('paymentsChart').getContext('2d');
        new Chart(paymentsCtx, {
            type: 'line',
            data: {
                labels: [
                    @foreach($paymentsEvolution as $item)
                        '{{ \Carbon\Carbon::parse($item->date)->format('d/m') }}',
                    @endforeach
                ],
                datasets: [{
                    label: 'Paiements reçus',
                    data: [
                        @foreach($paymentsEvolution as $item)
                            {{ $item->total }},
                        @endforeach
                    ],
                    borderColor: '#198754',
                    backgroundColor: 'rgba(25, 135, 84, 0.1)',
                    tension: 0.4,
                    fill: true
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
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Montant: ' + 
                                       new Intl.NumberFormat('fr-FR').format(context.parsed.y) + ' FCFA';
                            }
                        }
                    }
                }
            }
        });
    </script>
    @endpush
</x-app-layout>