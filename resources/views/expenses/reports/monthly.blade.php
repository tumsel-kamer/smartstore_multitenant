@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <!-- En-tête -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="mb-0">
                        <i class="fas fa-chart-line me-2"></i>Rapport Mensuel - {{ $startDate->translatedFormat('F Y') }}
                    </h1>
                    <div>
                        <a href="{{ route('expenses.reports.yearly', ['year' => $year]) }}" class="btn btn-outline-info me-2">
                            <i class="fas fa-calendar-alt me-1"></i>Vue Annuelle
                        </a>
                        <a href="{{ route('expenses.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Retour
                        </a>
                    </div>
                </div>

                <!-- Sélecteur de période -->
                <div class="card mb-4">
                    <div class="card-body">
                        <form method="GET" class="row g-3 align-items-end">
                            <div class="col-md-4">
                                <label for="month" class="form-label">Mois</label>
                                <select class="form-select" name="month" id="month">
                                    @for($i = 1; $i <= 12; $i++)
                                        <option value="{{ $i }}" {{ $month == $i ? 'selected' : '' }}>
                                            {{ \Carbon\Carbon::create(null, $i, 1)->translatedFormat('F') }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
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

                <!-- Statistiques générales -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card bg-primary text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h3 class="mb-0">{{ number_format($totalAmount, 2) }} FCFA</h3>
                                        <small>Total du mois</small>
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
                                        <h3 class="mb-0">{{ $expenses->count() }}</h3>
                                        <small>Nombre de dépenses</small>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-receipt fa-2x"></i>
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
                                        <h3 class="mb-0">{{ $expenses->count() > 0 ? number_format($totalAmount / $expenses->count(), 2) : '0.00' }} FCFA</h3>
                                        <small>Dépense moyenne</small>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-calculator fa-2x"></i>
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
                                        <h3 class="mb-0">{{ number_format($totalAmount / $startDate->daysInMonth, 2) }} FCFA</h3>
                                        <small>Moyenne par jour</small>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-calendar-day fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Graphique des dépenses par jour -->
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="fas fa-chart-area me-2"></i>Évolution quotidienne
                                </h5>
                            </div>
                            <div class="card-body">
                                <canvas id="dailyExpensesChart" height="100"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- Répartition par catégorie -->
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="fas fa-chart-pie me-2"></i>Par catégorie
                                </h5>
                            </div>
                            <div class="card-body">
                                @if($expensesByCategory->isNotEmpty())
                                    @foreach($expensesByCategory as $categoryData)
                                        @php
                                            $percentage = $totalAmount > 0 ? ($categoryData['total'] / $totalAmount) * 100 : 0;
                                        @endphp
                                        <div class="mb-3">
                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                <span class="badge" style="background-color: {{ $categoryData['category']->color }}">
                                                    <i class="{{ $categoryData['category']->icon }} me-1"></i>
                                                    {{ $categoryData['category']->name }}
                                                </span>
                                                <span class="fw-bold">{{ number_format($categoryData['total'], 2) }} FCFA</span>
                                            </div>
                                            <div class="progress" style="height: 8px;">
                                                <div class="progress-bar" 
                                                     style="width: {{ $percentage }}%; background-color: {{ $categoryData['category']->color }}">
                                                </div>
                                            </div>
                                            <small class="text-muted">{{ round($percentage, 1) }}% - {{ $categoryData['count'] }} dépenses</small>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="text-center text-muted">
                                        <i class="fas fa-chart-pie fa-3x mb-3"></i>
                                        <p>Aucune donnée pour cette période</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Liste détaillée des dépenses -->
                @if($expenses->isNotEmpty())
                <div class="card mt-4">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-list me-2"></i>Détail des dépenses - {{ $startDate->translatedFormat('F Y') }}
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Date</th>
                                        <th>Catégorie</th>
                                        <th>Description</th>
                                        <th>Fournisseur</th>
                                        <th class="text-end">Montant</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($expenses as $expense)
                                        <tr>
                                            <td>
                                                <strong>{{ $expense->expense_date->format('d/m') }}</strong>
                                                <br><small class="text-muted">{{ $expense->expense_date->translatedFormat('l') }}</small>
                                            </td>
                                            <td>
                                                @if($expense->expenseCategory)
                                                    <span class="badge" style="background-color: {{ $expense->expenseCategory->color }}">
                                                        <i class="{{ $expense->expenseCategory->icon }} me-1"></i>
                                                        {{ $expense->expenseCategory->name }}
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary">Sans catégorie</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="text-truncate" style="max-width: 200px;">
                                                    {{ $expense->description }}
                                                </div>
                                            </td>
                                            <td>
                                                {{ $expense->vendor_name ?? '-' }}
                                            </td>
                                            <td class="text-end">
                                                <strong class="text-primary">{{ number_format($expense->amount, 2) }} FCFA</strong>
                                            </td>
                                            <td>
                                                <a href="{{ route('expenses.show', $expense) }}" 
                                                   class="btn btn-sm btn-outline-info" title="Voir">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="table-dark">
                                    <tr>
                                        <th colspan="4" class="text-end">Total:</th>
                                        <th class="text-end">{{ number_format($totalAmount, 2) }} FCFA</th>
                                        <th></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Graphique des dépenses quotidiennes
            const dailyData = @json($dailyExpenses);
            const ctx = document.getElementById('dailyExpensesChart').getContext('2d');
            
            const labels = [];
            const data = [];
            
            // Générer tous les jours du mois
            const daysInMonth = {{ $startDate->daysInMonth }};
            for (let day = 1; day <= daysInMonth; day++) {
                const dateKey = '{{ $year }}-{{ sprintf("%02d", $month) }}-' + String(day).padStart(2, '0');
                labels.push(day);
                data.push(dailyData[dateKey] || 0);
            }
            
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Dépenses quotidiennes (FCFA)',
                        data: data,
                        borderColor: 'rgb(54, 162, 235)',
                        backgroundColor: 'rgba(54, 162, 235, 0.1)',
                        fill: true,
                        tension: 0.1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        title: {
                            display: true,
                            text: 'Évolution des dépenses par jour'
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return value.toLocaleString() + ' FCFA';
                                }
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: 'Jour du mois'
                            }
                        }
                    }
                }
            });
        });
    </script>
    @endpush
@endsection