@extends('layouts.app')

@section('title', 'Rapport des Relances')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="bi bi-bell"></i> Rapport des Relances
            </h1>
            <small class="text-muted">Historique des relances envoyées aux clients</small>
        </div>
        <div>
            <a href="{{ route('receivables.reports.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Retour aux rapports
            </a>
        </div>
    </div>

    {{-- Statistiques --}}
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Total Relances
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $stats['total_reminders'] }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-bell fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Clients Relancés
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $stats['customers_reminded'] }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-people fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Cette Semaine
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $stats['last_week'] }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-calendar-week fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Table des relances --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="bi bi-list"></i> Historique des Relances
            </h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Créance</th>
                            <th>Client</th>
                            <th class="text-end">Montant Dû</th>
                            <th>Nb Relances</th>
                            <th>Dernière Relance</th>
                            <th>Jours de Retard</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($receivables as $receivable)
                            <tr>
                                <td>
                                    <a href="{{ route('receivables.show', $receivable) }}" class="text-decoration-none">
                                        <strong>{{ $receivable->reference }}</strong>
                                    </a>
                                    <br>
                                    <small class="text-muted">Échéance: {{ $receivable->due_date->format('d/m/Y') }}</small>
                                </td>
                                <td>
                                    <strong>{{ $receivable->customer->name }}</strong>
                                    @if($receivable->customer->email)
                                        <br><small class="text-muted"><i class="bi bi-envelope"></i> {{ $receivable->customer->email }}</small>
                                    @endif
                                    @if($receivable->customer->phone)
                                        <br><small class="text-muted"><i class="bi bi-phone"></i> {{ $receivable->customer->phone }}</small>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <strong class="text-danger">
                                        {{ format_currency($receivable->remaining_amount) }}
                                    </strong>
                                </td>
                                <td>
                                    <span class="badge bg-warning">
                                        {{ $receivable->reminder_count }} relance(s)
                                    </span>
                                </td>
                                <td>
                                    @if($receivable->last_reminder_date)
                                        {{ $receivable->last_reminder_date->format('d/m/Y') }}
                                        <br><small class="text-muted">{{ $receivable->last_reminder_date->diffForHumans() }}</small>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($receivable->isOverdue())
                                        <span class="badge bg-danger">
                                            {{ $receivable->days_overdue }} jours
                                        </span>
                                    @else
                                        <span class="badge bg-success">À jour</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('receivables.show', $receivable) }}" 
                                           class="btn btn-outline-info" 
                                           title="Voir détails">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @if($receivable->status !== 'paid' && $receivable->isOverdue())
                                            @can('envoyer-relances')
                                            <form action="{{ route('receivables.sendReminder', $receivable) }}" 
                                                  method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-outline-warning" 
                                                        title="Envoyer une relance"
                                                        onclick="return confirm('Envoyer une relance à {{ $receivable->customer->name }} ?')">
                                                    <i class="bi bi-envelope"></i>
                                                </button>
                                            </form>
                                            @endcan
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="bi bi-check-circle text-success" style="font-size: 3rem;"></i>
                                    <p class="text-muted mt-3">Aucune relance n'a été envoyée</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($receivables->hasPages())
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div>
                        <small class="text-muted">
                            Affichage de {{ $receivables->firstItem() ?? 0 }} à {{ $receivables->lastItem() ?? 0 }} 
                            sur {{ $receivables->total() }} résultats
                        </small>
                    </div>
                    <div>
                        {{ $receivables->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- Info box --}}
    @if($receivables->count() > 0)
        <div class="alert alert-info">
            <div class="d-flex align-items-start">
                <i class="bi bi-info-circle fa-2x me-3"></i>
                <div>
                    <h6 class="mb-2">À propos des relances</h6>
                    <p class="mb-2">Les relances sont automatiquement enregistrées dans le système. Pour chaque créance en retard, vous pouvez :</p>
                    <ul class="mb-0">
                        <li>Voir l'historique complet des relances</li>
                        <li>Envoyer une nouvelle relance par email (si le client a une adresse email)</li>
                        <li>Suivre le nombre de relances envoyées</li>
                    </ul>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection