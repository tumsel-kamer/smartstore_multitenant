@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <!-- En-tête -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="mb-0">
                        <span class="badge me-3" style="background-color: {{ $expenseCategory->color }}; width: 40px; height: 40px; display: inline-flex; align-items: center; justify-content: center;">
                            <i class="{{ $expenseCategory->icon }}" style="font-size: 20px;"></i>
                        </span>
                        Détails de la Catégorie: {{ $expenseCategory->name }}
                    </h1>
                    <div>
                        <a href="{{ route('expense-categories.edit', $expenseCategory) }}" class="btn btn-warning me-2">
                            <i class="fas fa-edit me-1"></i>Modifier
                        </a>
                        <a href="{{ route('expense-categories.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Retour
                        </a>
                    </div>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <!-- Statistiques de la catégorie -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card bg-primary text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h3 class="mb-0">{{ $expenseCategory->expenses->count() }}</h3>
                                        <small>Dépenses totales</small>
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
                                        <h3 class="mb-0">{{ number_format($expenseCategory->total_expenses, 2) }}</h3>
                                        <small>Montant total (FCFA)</small>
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
                                        <h3 class="mb-0">{{ $expenseCategory->budget_limit ? number_format($expenseCategory->budget_limit, 2) : '∞' }}</h3>
                                        <small>Budget (FCFA)</small>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-wallet fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card {{ $expenseCategory->isBudgetExceeded() ? 'bg-danger' : 'bg-secondary' }} text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h3 class="mb-0">{{ round($expenseCategory->budget_usage_percentage, 1) }}%</h3>
                                        <small>Utilisation budget</small>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-chart-pie fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Informations de la catégorie -->
                <div class="card mb-4">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Informations de la Catégorie</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="150">Nom:</th>
                                        <td>{{ $expenseCategory->name }}</td>
                                    </tr>
                                    <tr>
                                        <th>Description:</th>
                                        <td>{{ $expenseCategory->description ?? 'Aucune description' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Statut:</th>
                                        <td>
                                            @if($expenseCategory->is_active)
                                                <span class="badge bg-success">Actif</span>
                                            @else
                                                <span class="badge bg-secondary">Inactif</span>
                                            @endif
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="150">Couleur:</th>
                                        <td>
                                            <span class="badge" style="background-color: {{ $expenseCategory->color }}; width: 20px; height: 20px; display: inline-block;"></span>
                                            {{ $expenseCategory->color }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Icône:</th>
                                        <td>
                                            <i class="{{ $expenseCategory->icon }} me-2"></i>
                                            {{ $expenseCategory->icon }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Budget:</th>
                                        <td>
                                            @if($expenseCategory->budget_limit)
                                                {{ number_format($expenseCategory->budget_limit, 2) }} FCFA
                                                @if($expenseCategory->isBudgetExceeded())
                                                    <span class="badge bg-danger ms-2">Dépassé</span>
                                                @endif
                                            @else
                                                <span class="text-muted">Aucune limite</span>
                                            @endif
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Dernières dépenses -->
                <div class="card mb-4">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0"><i class="fas fa-history me-2"></i>10 Dernières Dépenses</h5>
                    </div>
                    <div class="card-body">
                        @if($expenseCategory->expenses->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Description</th>
                                            <th class="text-end">Montant</th>
                                            <th>Méthode</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($expenseCategory->expenses as $expense)
                                            <tr>
                                                <td>{{ $expense->expense_date->format('d/m/Y') }}</td>
                                                <td>{{ $expense->description }}</td>
                                                <td class="text-end text-primary fw-bold">{{ number_format($expense->amount, 2) }} FCFA</td>
                                                <td>
                                                    @switch($expense->payment_method)
                                                        @case('cash') Espèces @break
                                                        @case('card') Carte @break
                                                        @case('bank_transfer') Virement @break
                                                        @case('check') Chèque @break
                                                        @default Non spécifié
                                                    @endswitch
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center text-muted py-4">
                                <i class="fas fa-receipt fa-3x mb-3"></i>
                                <p>Aucune dépense enregistrée pour cette catégorie.</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Statistiques mensuelles -->
                <div class="card">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i>Statistiques Mensuelles (12 derniers mois)</h5>
                    </div>
                    <div class="card-body">
                        @if($monthlyStats->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Mois/Année</th>
                                            <th class="text-end">Montant total</th>
                                            <th class="text-center">Pourcentage du budget</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($monthlyStats as $stat)
                                            @php
                                                $monthName = \Carbon\Carbon::create($stat->year, $stat->month)->locale('fr')->monthName;
                                                $budgetUsage = $expenseCategory->budget_limit > 0 ? ($stat->total / $expenseCategory->budget_limit) * 100 : 0;
                                            @endphp
                                            <tr>
                                                <td>{{ ucfirst($monthName) }} {{ $stat->year }}</td>
                                                <td class="text-end text-primary fw-bold">{{ number_format($stat->total, 2) }} FCFA</td>
                                                <td class="text-center">
                                                    @if($expenseCategory->budget_limit)
                                                        <span class="badge bg-{{ $budgetUsage > 100 ? 'danger' : ($budgetUsage > 80 ? 'warning' : 'success') }}">
                                                            {{ round($budgetUsage, 1) }}%
                                                        </span>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center text-muted py-4">
                                <i class="fas fa-chart-bar fa-3x mb-3"></i>
                                <p>Aucune donnée statistique disponible.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection