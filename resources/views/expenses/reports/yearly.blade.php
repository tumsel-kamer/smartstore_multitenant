@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <!-- En-tête -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="mb-0">
                        <i class="fas fa-chart-line me-2"></i>Rapport Annuel - {{ $year }}
                    </h1>
                    <div>
                        <a href="{{ route('expenses.reports.monthly') }}" class="btn btn-outline-info me-2">
                            <i class="fas fa-calendar-alt me-1"></i>Vue Mensuelle
                        </a>
                        <a href="{{ route('expenses.reports.category') }}" class="btn btn-outline-warning me-2">
                            <i class="fas fa-tags me-1"></i>Vue par Catégorie
                        </a>
                        <a href="{{ route('expenses.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Retour
                        </a>
                    </div>
                </div>

                <!-- Sélecteur d'année -->
                <div class="card mb-4">
                    <div class="card-body">
                        <form method="GET" class="row g-3 align-items-end">
                            <div class="col-md-4">
                                <label for="year" class="form-label">Année</label>
                                <select class="form-select" name="year" id="year">
                                    @for($i = now()->year; $i >= now()->year - 5; $i--)
                                        <option value="{{ $i }}" {{ $year == $i ? 'selected' : '' }}>{{ $i }}</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search me-1"></i>Afficher
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Statistiques globales -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card bg-primary text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h3 class="mb-0">{{ number_format($yearTotal, 2) }} FCFA</h3>
                                        <small>Total {{ $year }}</small>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-money-bill-wave fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-success text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h3 class="mb-0">{{ number_format($averageMonthly, 2) }} FCFA</h3>
                                        <small>Moyenne mensuelle</small>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-calculator fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-info text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        @php
                                            $highestMonth = $monthlyData->sortByDesc('total')->first();
                                        @endphp
                                        <h3 class="mb-0">{{ number_format($highestMonth['total'] ?? 0, 0) }} FCFA</h3>
                                        <small>Pic ({{ $highestMonth['month_name'] ?? 'N/A' }})</small>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-arrow-up fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-warning text-dark">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        @php
                                            $lowestMonth = $monthlyData->where('total', '>', 0)->sortBy('total')->first();
                                        @endphp
                                        <h3 class="mb-0">{{ $lowestMonth ? number_format($lowestMonth['total'], 0) : '0' }} FCFA</h3>
                                        <small>Minimum {{ $lowestMonth ? '(' . $lowestMonth['month_name'] . ')' : '' }}</small>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-arrow-down fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Graphique mensuel -->
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="fas fa-chart-bar me-2"></i>Évolution mensuelle {{ $year }}
                                </h5>
                            </div>
                            <div class="card-body">
                                <canvas id="monthlyChart" height="80"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- Top catégories -->
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="fas fa-trophy me-2"></i>Top 5 Catégories {{ $year }}
                                </h5>
                            </div>
                            <div class="card-body">
                                @if($topCategories->isNotEmpty())
                                    @foreach($topCategories as $index => $category)
                                        @php
                                            $percentage = $yearTotal > 0 ? ($category->total_amount / $yearTotal) * 100 : 0;
                                        @endphp
                                        <div class="d-flex align-items-center mb-3">
                                            <div class="me-3">
                                                <span class="badge bg-{{ $index == 0 ? 'warning' : ($index == 1 ? 'secondary' : ($index == 2 ? 'success' : 'info')) }} rounded-pill">
                                                    #{{ $index + 1 }}
                                                </span>
                                            </div>
                                            <div class="flex-grow-1">
                                                <div class="d-flex justify-content-between align-items-center mb-1">
                                                    <span class="badge" style="background-color: {{ $category->color }}">
                                                        <i class="{{ $category->icon }} me-1"></i>
                                                        {{ $category->name }}
                                                    </span>
                                                    <strong>{{ number_format($category->total_amount, 2) }} FCFA</strong>
                                                </div>
                                                <div class="progress" style="height: 6px;">
                                                    <div class="progress-bar" 
                                                         style="width: {{ $percentage }}%; background-color: {{ $category->color }}">
                                                    </div>
                                                </div>
                                                <small class="text-muted">{{ round($percentage, 1) }}% du total</small>
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="text-center text-muted">
                                        <i class="fas fa-chart-pie fa-3x mb-3"></i>
                                        <p>Aucune donnée pour cette année</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tableau récapitulatif mensuel -->
                <div class="card mt-4">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-table me-2"></i>Récapitulatif mensuel {{ $year }}
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Mois</th>
                                        <th class="text-end">Total</th>
                                        <th class="text-center">% de l'année</th>
                                        <th class="text-center">Évolution</th>
                                        <th class="text-center">Tendance</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($monthlyData as $index => $monthData)
                                        @php
                                            // Assurer que toutes les clés nécessaires existent
                                            $monthNumber = $monthData['month'] ?? ($index + 1);
                                            $monthName = $monthData['month_name'] ?? \Carbon\Carbon::create($year, $index + 1, 1)->monthName;
                                            $monthTotal = $monthData['total'] ?? 0;
                                            
                                            $percentage = $yearTotal > 0 ? ($monthTotal / $yearTotal) * 100 : 0;
                                            $previousMonth = $index > 0 ? ($monthlyData[$index - 1]['total'] ?? 0) : 0;
                                            $evolution = $previousMonth > 0 ? (($monthTotal - $previousMonth) / $previousMonth) * 100 : 0;
                                        @endphp
                                        <tr class="{{ $monthTotal == 0 ? 'table-light' : '' }}">
                                            <td>
                                                <strong>{{ $monthName }}</strong>
                                                <small class="text-muted d-block">{{ $year }}</small>
                                            </td>
                                            <td class="text-end">
                                                @if($monthTotal > 0)
                                                    <strong class="text-primary">{{ number_format($monthTotal, 2) }} FCFA</strong>
                                                @else
                                                    <span class="text-muted">0,00 FCFA</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if($percentage > 0)
                                                    <span class="badge bg-secondary">{{ round($percentage, 1) }}%</span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if($index > 0 && $previousMonth > 0)
                                                    @if($evolution > 0)
                                                        <span class="text-danger">+{{ round($evolution, 1) }}%</span>
                                                    @elseif($evolution < 0)
                                                        <span class="text-success">{{ round($evolution, 1) }}%</span>
                                                    @else
                                                        <span class="text-muted">0%</span>
                                                    @endif
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if($monthTotal > $averageMonthly)
                                                    <i class="fas fa-arrow-up text-danger"></i>
                                                @elseif($monthTotal < $averageMonthly && $monthTotal > 0)
                                                    <i class="fas fa-arrow-down text-success"></i>
                                                @else
                                                    <i class="fas fa-minus text-muted"></i>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if($monthTotal > 0)
                                                    <a href="{{ route('expenses.reports.monthly', ['month' => $monthNumber, 'year' => $year]) }}" 
                                                       class="btn btn-outline-primary btn-sm">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="table-dark">
                                    <tr>
                                        <th>TOTAL {{ $year }}</th>
                                        <th class="text-end">{{ number_format($yearTotal, 2) }} FCFA</th>
                                        <th class="text-center">100%</th>
                                        <th class="text-center">-</th>
                                        <th class="text-center">-</th>
                                        <th class="text-center">-</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Actions d'export -->
                <div class="card mt-4">
                    <div class="card-body text-center">
                        <h6 class="mb-3">Exporter les données</h6>
                        <div class="btn-group">
                            <a href="{{ route('expenses.export.pdf', ['year' => $year]) }}" class="btn btn-outline-danger">
                                <i class="fas fa-file-pdf me-1"></i>PDF
                            </a>
                            <a href="{{ route('expenses.export.excel', ['year' => $year]) }}" class="btn btn-outline-success">
                                <i class="fas fa-file-excel me-1"></i>Excel
                            </a>
                            <button class="btn btn-outline-info" onclick="window.print()">
                                <i class="fas fa-print me-1"></i>Imprimer
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Attendre que le DOM soit chargé
        document.addEventListener('DOMContentLoaded', function() {
            // Graphique mensuel
            const ctx = document.getElementById('monthlyChart');
            
            if (ctx) {
                // Préparer les données pour le graphique
                const monthlyLabels = {!! $monthlyData->pluck('month_name')->toJson() !!};
                const monthlyTotals = {!! $monthlyData->pluck('total')->toJson() !!};
                
                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: monthlyLabels,
                        datasets: [{
                            label: 'Dépenses mensuelles (FCFA)',
                            data: monthlyTotals,
                            backgroundColor: 'rgba(0, 123, 255, 0.5)',
                            borderColor: '#007bff',
                            borderWidth: 1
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
                                        return value.toLocaleString('fr-FR') + ' FCFA';
                                    }
                                }
                            }
                        },
                        plugins: {
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return context.parsed.y.toLocaleString('fr-FR') + ' FCFA';
                                    }
                                }
                            }
                        }
                    }
                });
            }
        });
    </script>
@endpush