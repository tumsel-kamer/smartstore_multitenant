@extends('layouts.app')

@section('title', 'Historique des Réconciliations')

@section('content')
<div class="container-fluid">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>
                <i class="fas fa-history me-2"></i>
                Historique des Réconciliations
            </h1>
            <a href="{{ route('banking.reconciliation.index') }}" class="btn btn-primary">
                <i class="fas fa-arrow-left me-1"></i>
                Retour à la réconciliation
            </a>
        </div>

        <!-- Filtres -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-3">
                        <label for="account_id" class="form-label">Compte bancaire</label>
                        <select name="account_id" class="form-select">
                            <option value="">Tous les comptes</option>
                            @foreach($bankAccounts as $account)
                                <option value="{{ $account->id }}" {{ request('account_id') == $account->id ? 'selected' : '' }}>
                                    {{ $account->display_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="start_date" class="form-label">Date de début</label>
                        <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                    </div>
                    <div class="col-md-3">
                        <label for="end_date" class="form-label">Date de fin</label>
                        <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">&nbsp;</label>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-filter me-1"></i>
                            Filtrer
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tableau d'historique -->
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped mb-0">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Compte</th>
                                <th class="text-end">Versements rapprochés</th>
                                <th class="text-end">Montant total</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($reconciliations as $reconciliation)
                            <tr>
                                <td>{{ $reconciliation->reconciliation_date->format('d/m/Y') }}</td>
                                <td>{{ $reconciliation->bankAccount->display_name }}</td>
                                <td class="text-end">{{ $reconciliation->deposits_count }}</td>
                                <td class="text-end amount-positive">{{ number_format($reconciliation->total_amount, 2, ',', ' ') }} €</td>
                                <td>
                                    <span class="badge bg-{{ $reconciliation->status_color }}">
                                        {{ $reconciliation->status_label }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('banking.reconciliation.details', $reconciliation->id) }}" 
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                        Détails
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    Aucune réconciliation trouvée
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($reconciliations->hasPages())
            <div class="card-footer">
                {{ $reconciliations->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection