<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 mb-0">
                <i class="fas fa-file-invoice-dollar text-primary"></i>
                Gestion des Créances
            </h2>
            <div>
                <a href="{{ route('receivables.reports.index') }}" class="btn btn-info btn-sm me-2">
                    <i class="fas fa-chart-line"></i> Rapports
                </a>
                <a href="{{ route('receivables.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Nouvelle Créance
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-4">
        <div class="container-fluid">
            {{-- Statistiques --}}
            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="bg-primary bg-opacity-10 rounded-3 p-3">
                                        <i class="fas fa-coins fa-2x text-primary"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="text-muted mb-1">Total Créances</h6>
                                    <h3 class="mb-0">{{ number_format($stats['total'], 0, ',', ' ') }} FCFA</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="bg-success bg-opacity-10 rounded-3 p-3">
                                        <i class="fas fa-check-circle fa-2x text-success"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="text-muted mb-1">Montant Payé</h6>
                                    <h3 class="mb-0">{{ number_format($stats['paid'], 0, ',', ' ') }} FCFA</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="bg-warning bg-opacity-10 rounded-3 p-3">
                                        <i class="fas fa-hourglass-half fa-2x text-warning"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="text-muted mb-1">Reste à Payer</h6>
                                    <h3 class="mb-0">{{ number_format($stats['remaining'], 0, ',', ' ') }} FCFA</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="bg-danger bg-opacity-10 rounded-3 p-3">
                                        <i class="fas fa-exclamation-triangle fa-2x text-danger"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="text-muted mb-1">En Retard</h6>
                                    <h3 class="mb-0">{{ $stats['overdue_count'] }}</h3>
                                    <small class="text-danger">{{ number_format($stats['overdue_amount'], 0, ',', ' ') }} FCFA</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Filtres --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <form method="GET" action="{{ route('receivables.index') }}" class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Statut</label>
                            <select name="status" class="form-select">
                                <option value="">Tous</option>
                                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>En attente</option>
                                <option value="partial" {{ request('status') === 'partial' ? 'selected' : '' }}>Partiel</option>
                                <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Payé</option>
                                <option value="overdue" {{ request('status') === 'overdue' ? 'selected' : '' }}>En retard</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Échéance</label>
                            <select name="due_filter" class="form-select">
                                <option value="">Toutes</option>
                                <option value="due_this_week" {{ request('due_filter') === 'due_this_week' ? 'selected' : '' }}>Cette semaine</option>
                                <option value="due_this_month" {{ request('due_filter') === 'due_this_month' ? 'selected' : '' }}>Ce mois</option>
                                <option value="overdue" {{ request('due_filter') === 'overdue' ? 'selected' : '' }}>En retard</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Client</label>
                            <select name="customer_id" class="form-select">
                                <option value="">Tous les clients</option>
                                @foreach(\App\Models\Customer::orderBy('name')->get() as $customer)
                                    <option value="{{ $customer->id }}" {{ request('customer_id') == $customer->id ? 'selected' : '' }}>
                                        {{ $customer->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-filter"></i> Filtrer
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Table des créances --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Liste des Créances</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="px-4">Référence</th>
                                    <th>Client</th>
                                    <th>Montant Total</th>
                                    <th>Payé</th>
                                    <th>Reste</th>
                                    <th>Échéance</th>
                                    <th>Statut</th>
                                    <th class="text-end px-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($receivables as $receivable)
                                    <tr>
                                        <td class="px-4">
                                            <strong>{{ $receivable->reference }}</strong>
                                        </td>
                                        <td>
                                            <div>
                                                <strong>{{ $receivable->customer->name }}</strong>
                                                @if($receivable->sale)
                                                    <br><small class="text-muted">Vente: {{ $receivable->sale->reference }}</small>
                                                @endif
                                            </div>
                                        </td>
                                        <td>{{ number_format($receivable->total_amount, 0, ',', ' ') }} FCFA</td>
                                        <td>
                                            <span class="text-success">{{ number_format($receivable->paid_amount, 0, ',', ' ') }} FCFA</span>
                                            @if($receivable->payment_percentage > 0)
                                                <br><small class="text-muted">({{ $receivable->payment_percentage }}%)</small>
                                            @endif
                                        </td>
                                        <td>
                                            <strong>{{ number_format($receivable->remaining_amount, 0, ',', ' ') }} FCFA</strong>
                                        </td>
                                        <td>
                                            {{ $receivable->due_date->format('d/m/Y') }}
                                            @if($receivable->isOverdue())
                                                <br><small class="text-danger">
                                                    <i class="fas fa-exclamation-circle"></i> 
                                                    {{ $receivable->days_overdue }} jours de retard
                                                </small>
                                            @endif
                                        </td>
                                        <td>
                                            @switch($receivable->status)
                                                @case('pending')
                                                    <span class="badge bg-warning">En attente</span>
                                                    @break
                                                @case('partial')
                                                    <span class="badge bg-info">Partiel</span>
                                                    @break
                                                @case('paid')
                                                    <span class="badge bg-success">Payé</span>
                                                    @break
                                                @case('overdue')
                                                    <span class="badge bg-danger">En retard</span>
                                                    @break
                                                @case('cancelled')
                                                    <span class="badge bg-secondary">Annulé</span>
                                                    @break
                                            @endswitch
                                        </td>
                                        <td class="text-end px-4">
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('receivables.show', $receivable) }}" 
                                                   class="btn btn-outline-primary" 
                                                   title="Voir détails">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                @if($receivable->status !== 'paid' && $receivable->status !== 'cancelled')
                                                    <a href="{{ route('receivables.edit', $receivable) }}" 
                                                       class="btn btn-outline-secondary"
                                                       title="Modifier">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-5">
                                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                            <p class="text-muted">Aucune créance trouvée</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if($receivables->hasPages())
                    <div class="card-footer bg-white">
                        {{ $receivables->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>