<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 mb-0">
                <a href="{{ route('receivables.reports.index') }}" class="text-decoration-none text-muted me-2">
                    <i class="fas fa-arrow-left"></i>
                </a>
                Rapport des Relances
            </h2>
        </div>
    </x-slot>

    <div class="py-4">
        <div class="container-fluid">
            {{-- Statistiques --}}
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="bg-warning bg-opacity-10 rounded-circle p-3">
                                        <i class="fas fa-bell fa-2x text-warning"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="text-muted small mb-1">Total Relances</h6>
                                    <h3 class="mb-0">{{ $stats['total_reminders'] }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="bg-info bg-opacity-10 rounded-circle p-3">
                                        <i class="fas fa-users fa-2x text-info"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="text-muted small mb-1">Clients Relancés</h6>
                                    <h3 class="mb-0">{{ $stats['customers_reminded'] }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="bg-success bg-opacity-10 rounded-circle p-3">
                                        <i class="fas fa-calendar-week fa-2x text-success"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="text-muted small mb-1">Cette Semaine</h6>
                                    <h3 class="mb-0">{{ $stats['last_week'] }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Table des relances --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">Historique des Relances</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="px-4">Créance</th>
                                    <th>Client</th>
                                    <th>Montant Dû</th>
                                    <th>Nb Relances</th>
                                    <th>Dernière Relance</th>
                                    <th>Jours de Retard</th>
                                    <th class="text-center px-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($receivables as $receivable)
                                    <tr>
                                        <td class="px-4">
                                            <a href="{{ route('receivables.show', $receivable) }}" class="text-decoration-none">
                                                <strong>{{ $receivable->reference }}</strong>
                                            </a>
                                            <br><small class="text-muted">Échéance: {{ $receivable->due_date->format('d/m/Y') }}</small>
                                        </td>
                                        <td>
                                            <strong>{{ $receivable->customer->name }}</strong>
                                            @if($receivable->customer->email)
                                                <br><small class="text-muted"><i class="fas fa-envelope"></i> {{ $receivable->customer->email }}</small>
                                            @endif
                                            @if($receivable->customer->phone)
                                                <br><small class="text-muted"><i class="fas fa-phone"></i> {{ $receivable->customer->phone }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            <strong class="text-danger">
                                                {{ number_format($receivable->remaining_amount, 0, ',', ' ') }} FCFA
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
                                        <td class="text-center px-4">
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('receivables.show', $receivable) }}" 
                                                   class="btn btn-outline-primary" 
                                                   title="Voir détails">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                @if($receivable->status !== 'paid' && $receivable->isOverdue())
                                                    <form action="{{ route('receivables.sendReminder', $receivable) }}" 
                                                          method="POST" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-outline-warning" 
                                                                title="Envoyer une relance"
                                                                onclick="return confirm('Envoyer une relance à {{ $receivable->customer->name }} ?')">
                                                            <i class="fas fa-paper-plane"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-5">
                                            <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                                            <p class="text-muted">Aucune relance n'a été envoyée</p>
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

            {{-- Info box --}}
            @if($receivables->count() > 0)
                <div class="alert alert-info mt-4">
                    <div class="d-flex align-items-start">
                        <i class="fas fa-info-circle fa-2x me-3"></i>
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
    </div>
</x-app-layout>