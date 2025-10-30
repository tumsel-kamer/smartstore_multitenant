@extends('layouts.app')

@section('title', 'Gestion des Créances')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="bi bi-wallet2"></i> Gestion des Créances
            </h1>
            <small class="text-muted">Suivi des créances clients</small>
        </div>
        <div>
            <a href="{{ route('receivables.create') }}" class="btn btn-success">
                <i class="bi bi-plus-circle"></i> Nouvelle créance
            </a>
        </div>
    </div>

    <!-- Statistiques rapides -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Créances en attente
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ format_currency($pendingAmount ?? 0) }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-hourglass-split fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Créances en retard
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ format_currency($overdueAmount ?? 0) }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-exclamation-triangle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Créances payées
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ format_currency($paidAmount ?? 0) }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Total créances
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $totalReceivables ?? 0 }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-receipt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtres rapides -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <div class="row align-items-center">
                <div class="col">
                    <h6 class="m-0 font-weight-bold text-primary">Filtres rapides</h6>
                </div>
                <div class="col-auto">
                    <button class="btn btn-sm btn-outline-primary" onclick="resetFilters()">
                        <i class="bi bi-arrow-clockwise"></i> Reset
                    </button>
                </div>
            </div>
        </div>
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Statut</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">Tous</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>En attente</option>
                        <option value="partial" {{ request('status') == 'partial' ? 'selected' : '' }}>Partiellement payé</option>
                        <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Payé</option>
                        <option value="overdue" {{ request('status') == 'overdue' ? 'selected' : '' }}>En retard</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Annulé</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Client</label>
                    <select name="customer_id" class="form-select form-select-sm">
                        <option value="">Tous</option>
                        @foreach($customers ?? [] as $customer)
                            <option value="{{ $customer->id }}" {{ request('customer_id') == $customer->id ? 'selected' : '' }}>
                                {{ $customer->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Montant min.</label>
                    <input type="number" name="min_amount" class="form-control form-control-sm" 
                           value="{{ request('min_amount') }}" step="0.01">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Montant max.</label>
                    <input type="number" name="max_amount" class="form-control form-control-sm" 
                           value="{{ request('max_amount') }}" step="0.01">
                </div>
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-primary btn-sm d-block w-100">
                        <i class="bi bi-funnel"></i> Filtrer
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Table des créances -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="bi bi-list"></i> Liste des créances
                    @if(request()->hasAny(['status', 'customer_id', 'min_amount', 'max_amount']))
                        <span class="badge bg-info">{{ $filteredCount ?? $receivables->total() }} résultats filtrés</span>
                    @else
                        <span class="text-muted">({{ $receivables->total() }} résultats)</span>
                    @endif
                </h6>
                @if(request()->hasAny(['status', 'customer_id', 'min_amount', 'max_amount']))
                    <div class="text-end">
                        <small class="text-muted">Total filtré:</small><br>
                        <strong class="text-success h5">{{ format_currency($filteredTotal ?? 0) }}</strong>
                    </div>
                @endif
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="dataTable" width="100%">
                    <thead class="table-dark">
                        <tr>
                            <th>Référence</th>
                            <th>Date émission</th>
                            <th>Client</th>
                            <th class="text-end">Montant total</th>
                            <th class="text-end">Payé</th>
                            <th class="text-end">Reste</th>
                            <th>Échéance</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($receivables as $receivable)
                            <tr>
                                <td>
                                    <strong>{{ $receivable->reference }}</strong>
                                </td>
                                <td>
                                    {{ $receivable->issue_date->format('d/m/Y') }}
                                    <br>
                                    <small class="text-muted">{{ $receivable->issue_date->diffForHumans() }}</small>
                                </td>
                                <td>
                                    <strong>{{ $receivable->customer->name }}</strong>
                                    @if($receivable->customer->email)
                                        <br>
                                        <small class="text-muted">{{ $receivable->customer->email }}</small>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <strong>{{ format_currency($receivable->total_amount) }}</strong>
                                </td>
                                <td class="text-end">
                                    <span class="text-success">{{ format_currency($receivable->paid_amount) }}</span>
                                </td>
                                <td class="text-end">
                                    <strong class="text-danger">{{ format_currency($receivable->remaining_amount) }}</strong>
                                </td>
                                <td>
                                    {{ $receivable->due_date->format('d/m/Y') }}
                                    @if($receivable->isOverdue())
                                        <br>
                                        <small class="text-danger">{{ $receivable->days_overdue }} jours de retard</small>
                                    @endif
                                </td>
                                <td>
                                    @switch($receivable->status)
                                        @case('pending')
                                            <span class="badge bg-warning">
                                                <i class="bi bi-hourglass-split"></i> En attente
                                            </span>
                                            @break
                                        @case('partial')
                                            <span class="badge bg-info">
                                                <i class="bi bi-pie-chart"></i> Partiel
                                            </span>
                                            @break
                                        @case('paid')
                                            <span class="badge bg-success">
                                                <i class="bi bi-check-circle"></i> Payé
                                            </span>
                                            @break
                                        @case('overdue')
                                            <span class="badge bg-danger">
                                                <i class="bi bi-exclamation-triangle"></i> En retard
                                            </span>
                                            @break
                                        @case('cancelled')
                                            <span class="badge bg-secondary">
                                                <i class="bi bi-x-circle"></i> Annulé
                                            </span>
                                            @break
                                        @default
                                            <span class="badge bg-secondary">{{ $receivable->status }}</span>
                                    @endswitch
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('receivables.show', $receivable) }}" class="btn btn-outline-info" title="Détails">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @if($receivable->status !== 'paid' && $receivable->status !== 'cancelled')
                                            <a href="{{ route('receivables.edit', $receivable) }}" class="btn btn-outline-primary" title="Modifier">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            @if($receivable->isOverdue())
                                                <form action="{{ route('receivables.sendReminder', $receivable) }}" 
                                                      method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-outline-warning" 
                                                            title="Envoyer une relance"
                                                            onclick="return confirm('Envoyer une relance à {{ $receivable->customer->name }} ?')">
                                                        <i class="bi bi-envelope"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-4">
                                    <i class="bi bi-inbox text-muted" style="font-size: 2rem;"></i>
                                    <p class="text-muted mt-2">Aucune créance trouvée</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    
                    <!-- Ligne de total (seulement si des filtres sont appliqués et qu'il y a des résultats) -->
                    @if($receivables->count() > 0 && request()->hasAny(['status', 'customer_id', 'min_amount', 'max_amount']))
                        <tfoot class="table-secondary">
                            <tr class="fw-bold">
                                <td colspan="3" class="text-end">
                                    <strong>Total des créances filtrées ({{ $filteredCount }} créances) :</strong>
                                </td>
                                <td class="text-end">
                                    <strong class="text-primary fs-5">{{ format_currency($filteredTotal ?? 0) }}</strong>
                                </td>
                                <td class="text-end">
                                    <strong class="text-success fs-5">{{ format_currency($filteredPaid ?? 0) }}</strong>
                                </td>
                                <td class="text-end">
                                    <strong class="text-danger fs-5">{{ format_currency($filteredRemaining ?? 0) }}</strong>
                                </td>
                                <td colspan="3"></td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>

            <!-- Pagination avec informations améliorées -->
            @if($receivables->hasPages() || $receivables->total() > 0)
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div>
                        <small class="text-muted">
                            Affichage de {{ $receivables->firstItem() ?? 0 }} à {{ $receivables->lastItem() ?? 0 }} sur {{ $receivables->total() }} résultats
                            @if(request()->hasAny(['status', 'customer_id', 'min_amount', 'max_amount']))
                                <br>
                                <span class="badge bg-light text-dark">
                                    Total filtré: {{ format_currency($filteredTotal ?? 0) }} 
                                    ({{ $filteredCount ?? 0 }} créances)
                                </span>
                            @endif
                        </small>
                    </div>
                    <div>
                        {{ $receivables->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function resetFilters() {
    window.location.href = "{{ route('receivables.index') }}";
}
</script>
@endpush