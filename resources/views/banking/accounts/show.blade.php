@extends('layouts.app')

@section('title', 'Détails du Compte Bancaire')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2><i class="fas fa-university me-2"></i>Détails du Compte Bancaire</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('banking.accounts.index') }}">Comptes Bancaires</a></li>
                    <li class="breadcrumb-item active">{{ $account->account_name }}</li>
                </ol>
            </nav>
        </div>
        <div>
            <a href="{{ route('banking.accounts.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>Retour à la liste
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Account Details Card -->
        <div class="col-md-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Informations du Compte</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted">Nom du Compte</label>
                                <p class="fs-5">{{ $account->account_name }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted">Numéro de Compte / IBAN</label>
                                <p class="fs-6 font-monospace">{{ $account->account_number }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted">Nom de la Banque</label>
                                <p class="fs-6">{{ $account->bank_name }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted">Type de Compte</label>
                                <p>
                                    @switch($account->account_type)
                                        @case('checking')
                                            <span class="badge bg-primary">Compte Courant</span>
                                            @break
                                        @case('savings')
                                            <span class="badge bg-success">Compte Épargne</span>
                                            @break
                                        @case('mobile_money')
                                            <span class="badge bg-warning text-dark">Mobile Money</span>
                                            @break
                                        @default
                                            <span class="badge bg-secondary">{{ $account->account_type }}</span>
                                    @endswitch
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted">Solde Actuel</label>
                                <p class="fs-4 fw-bold {{ $account->balance >= 0 ? 'text-success' : 'text-danger' }}">
                                    {{ number_format($account->balance, 2) }} {{ $account->currency }}
                                </p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted">Devise</label>
                                <p class="fs-6">{{ $account->currency }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted">Statut</label>
                                <p>
                                    @if($account->is_active)
                                        <span class="badge bg-success"><i class="fas fa-check-circle me-1"></i>Actif</span>
                                    @else
                                        <span class="badge bg-danger"><i class="fas fa-times-circle me-1"></i>Inactif</span>
                                    @endif
                                </p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted">Notes</label>
                                <p class="text-muted">{{ $account->notes ?? 'Aucune note' }}</p>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-6">
                            <small class="text-muted">
                                <i class="fas fa-calendar-plus me-1"></i>
                                Créé le: {{ $account->created_at->format('d/m/Y à H:i') }}
                            </small>
                        </div>
                        <div class="col-md-6">
                            <small class="text-muted">
                                <i class="fas fa-calendar-edit me-1"></i>
                                Dernière mise à jour: {{ $account->updated_at->format('d/m/Y à H:i') }}
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions Card -->
        <div class="col-md-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-secondary text-white">
                    <h6 class="mb-0"><i class="fas fa-cogs me-2"></i>Actions</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('banking.accounts.edit', $account->id) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit me-1"></i>Modifier le Compte
                        </a>
                        
                        @if($account->is_active)
                            <button class="btn btn-outline-secondary btn-sm" onclick="toggleAccountStatus({{ $account->id }}, false)">
                                <i class="fas fa-pause me-1"></i>Désactiver le Compte
                            </button>
                        @else
                            <button class="btn btn-outline-success btn-sm" onclick="toggleAccountStatus({{ $account->id }}, true)">
                                <i class="fas fa-play me-1"></i>Activer le Compte
                            </button>
                        @endif

                        <hr>

                        <button class="btn btn-danger btn-sm" onclick="deleteAccount({{ $account->id }})">
                            <i class="fas fa-trash me-1"></i>Supprimer le Compte
                        </button>
                    </div>
                </div>
            </div>

            <!-- Quick Stats Card -->
            <div class="card shadow-sm">
                <div class="card-header bg-light">
                    <h6 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Statistiques Rapides</h6>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-12 mb-2">
                            <div class="border-bottom pb-2">
                                <h6 class="text-muted mb-1">Nombre de Transactions</h6>
                                <span class="badge bg-primary fs-6">{{ $account->transactions_count ?? 0 }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Transactions Section (if available) -->
    @if(isset($recentTransactions) && count($recentTransactions) > 0)
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-exchange-alt me-2"></i>Transactions Récentes</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Description</th>
                                    <th>Type</th>
                                    <th class="text-end">Montant</th>
                                    <th class="text-end">Solde</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentTransactions as $transaction)
                                <tr>
                                    <td>{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                                    <td>{{ $transaction->description }}</td>
                                    <td>
                                        <span class="badge {{ $transaction->type === 'credit' ? 'bg-success' : 'bg-danger' }}">
                                            {{ $transaction->type === 'credit' ? 'Crédit' : 'Débit' }}
                                        </span>
                                    </td>
                                    <td class="text-end {{ $transaction->type === 'credit' ? 'text-success' : 'text-danger' }}">
                                        {{ $transaction->type === 'credit' ? '+' : '-' }}{{ number_format($transaction->amount, 2) }} {{ $account->currency }}
                                    </td>
                                    <td class="text-end">{{ number_format($transaction->balance_after, 2) }} {{ $account->currency }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="text-center mt-3">
                        <a href="{{ route('banking.transactions.index', ['account' => $account->id]) }}" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-list me-1"></i>Voir toutes les transactions
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmer la suppression</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Êtes-vous sûr de vouloir supprimer ce compte bancaire ?</p>
                <p class="text-danger"><strong>Cette action est irréversible !</strong></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Supprimer</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function deleteAccount(accountId) {
    const form = document.getElementById('deleteForm');
    form.action = `/banking/accounts/${accountId}`;
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
}

function toggleAccountStatus(accountId, activate) {
    if (confirm(`Êtes-vous sûr de vouloir ${activate ? 'activer' : 'désactiver'} ce compte ?`)) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/banking/accounts/${accountId}/toggle-status`;
        
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = '{{ csrf_token() }}';
        
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'PATCH';
        
        const statusInput = document.createElement('input');
        statusInput.type = 'hidden';
        statusInput.name = 'is_active';
        statusInput.value = activate ? '1' : '0';
        
        form.appendChild(csrfInput);
        form.appendChild(methodInput);
        form.appendChild(statusInput);
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endsection