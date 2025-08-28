@extends('layouts.app')

@section('title', 'Gestion des Comptes Bancaires')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2><i class="fas fa-university me-2"></i>Gestion des Comptes Bancaires</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Comptes Bancaires</li>
                </ol>
            </nav>
        </div>
        <div>
            <a href="{{ route('banking.accounts.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i>Ajouter un Compte
            </a>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card bg-primary text-white mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-white-75 small">Total Comptes</div>
                            <div class="text-lg font-weight-bold">{{ $accounts->count() }}</div>
                        </div>
                        <i class="fas fa-university fa-2x text-white-25"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card bg-success text-white mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-white-75 small">Comptes Actifs</div>
                            <div class="text-lg font-weight-bold">{{ $accounts->where('is_active', true)->count() }}</div>
                        </div>
                        <i class="fas fa-check-circle fa-2x text-white-25"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card bg-warning text-white mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-white-75 small">Solde Total (XAF)</div>
                            <div class="text-lg font-weight-bold">{{ number_format($accounts->where('currency', 'XAF')->sum('balance'), 0) }}</div>
                        </div>
                        <i class="fas fa-coins fa-2x text-white-25"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card bg-info text-white mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-white-75 small">Dernière Activité</div>
                            <div class="text-sm font-weight-bold">
                                {{ $accounts->max('updated_at')?->diffForHumans() ?? 'Aucune' }}
                            </div>
                        </div>
                        <i class="fas fa-clock fa-2x text-white-25"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Search and Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('banking.accounts.index') }}">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="search" class="form-label">Rechercher</label>
                        <input type="text" class="form-control" id="search" name="search" 
                               value="{{ request('search') }}" placeholder="Nom du compte, banque, numéro...">
                    </div>
                    <div class="col-md-3">
                        <label for="account_type" class="form-label">Type de Compte</label>
                        <select class="form-select" id="account_type" name="account_type">
                            <option value="">Tous les types</option>
                            <option value="checking" {{ request('account_type') == 'checking' ? 'selected' : '' }}>Compte Courant</option>
                            <option value="savings" {{ request('account_type') == 'savings' ? 'selected' : '' }}>Compte Épargne</option>
                            <option value="mobile_money" {{ request('account_type') == 'mobile_money' ? 'selected' : '' }}>Mobile Money</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="status" class="form-label">Statut</label>
                        <select class="form-select" id="status" name="status">
                            <option value="">Tous</option>
                            <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Actif</option>
                            <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Inactif</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="currency" class="form-label">Devise</label>
                        <select class="form-select" id="currency" name="currency">
                            <option value="">Toutes les devises</option>
                            @foreach($accounts->pluck('currency')->unique() as $currency)
                                <option value="{{ $currency }}" {{ request('currency') == $currency ? 'selected' : '' }}>
                                    {{ $currency }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search me-1"></i>Rechercher
                        </button>
                        <a href="{{ route('banking.accounts.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-redo me-1"></i>Réinitialiser
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Accounts Table -->
    <div class="card shadow-sm">
        <div class="card-header bg-light">
            <h5 class="mb-0"><i class="fas fa-list me-2"></i>Liste des Comptes Bancaires</h5>
        </div>
        <div class="card-body p-0">
            @if($accounts->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">
                                    <a href="{{ route('banking.accounts.index', array_merge(request()->all(), ['sort' => 'account_name', 'direction' => request('direction') === 'asc' ? 'desc' : 'asc'])) }}" class="text-decoration-none text-dark">
                                        Nom du Compte
                                        @if(request('sort') === 'account_name')
                                            <i class="fas fa-sort-{{ request('direction') === 'asc' ? 'up' : 'down' }} ms-1"></i>
                                        @endif
                                    </a>
                                </th>
                                <th scope="col">Banque</th>
                                <th scope="col">Numéro de Compte</th>
                                <th scope="col">Type</th>
                                <th scope="col">Devise</th>
                                <th scope="col" class="text-end">
                                    <a href="{{ route('banking.accounts.index', array_merge(request()->all(), ['sort' => 'balance', 'direction' => request('direction') === 'asc' ? 'desc' : 'asc'])) }}" class="text-decoration-none text-dark">
                                        Solde
                                        @if(request('sort') === 'balance')
                                            <i class="fas fa-sort-{{ request('direction') === 'asc' ? 'up' : 'down' }} ms-1"></i>
                                        @endif
                                    </a>
                                </th>
                                <th scope="col">Statut</th>
                                <th scope="col" class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($accounts as $account)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar me-2">
                                            <div class="avatar-initial bg-label-primary rounded-circle">
                                                <i class="fas fa-university"></i>
                                            </div>
                                        </div>
                                        <div>
                                            <h6 class="mb-0">{{ $account->account_name }}</h6>
                                            <small class="text-muted">Créé le {{ $account->created_at->format('d/m/Y') }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $account->bank_name }}</td>
                                <td>
                                    <span class="font-monospace small">{{ $account->account_number }}</span>
                                </td>
                                <td>
                                    @switch($account->account_type)
                                        @case('checking')
                                            <span class="badge bg-primary">Courant</span>
                                            @break
                                        @case('savings')
                                            <span class="badge bg-success">Épargne</span>
                                            @break
                                        @case('mobile_money')
                                            <span class="badge bg-warning text-dark">Mobile Money</span>
                                            @break
                                        @default
                                            <span class="badge bg-secondary">{{ $account->account_type }}</span>
                                    @endswitch
                                </td>
                                <td>{{ $account->currency }}</td>
                                <td class="text-end">
                                    <span class="fw-bold {{ $account->balance >= 0 ? 'text-success' : 'text-danger' }}">
                                        {{ number_format($account->balance, 2) }}
                                    </span>
                                </td>
                                <td>
                                    @if($account->is_active)
                                        <span class="badge bg-success">
                                            <i class="fas fa-check-circle me-1"></i>Actif
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            <i class="fas fa-times-circle me-1"></i>Inactif
                                        </span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li>
                                                <a class="dropdown-item" href="{{ route('banking.accounts.show', $account) }}">
                                                    <i class="fas fa-eye me-2"></i>Voir
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item" href="{{ route('banking.accounts.edit', $account) }}">
                                                    <i class="fas fa-edit me-2"></i>Modifier
                                                </a>
                                            </li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <button class="dropdown-item text-danger" onclick="deleteAccount({{ $account->id }}, '{{ $account->account_name }}')">
                                                    <i class="fas fa-trash me-2"></i>Supprimer
                                                </button>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if(method_exists($accounts, 'links'))
                <div class="card-footer">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="text-muted small">
                            Affichage de {{ $accounts->firstItem() }} à {{ $accounts->lastItem() }} 
                            sur {{ $accounts->total() }} résultats
                        </div>
                        {{ $accounts->withQueryString()->links() }}
                    </div>
                </div>
                @endif
            @else
                <div class="text-center py-5">
                    <i class="fas fa-university fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Aucun compte bancaire trouvé</h5>
                    <p class="text-muted">
                        @if(request()->hasAny(['search', 'account_type', 'status', 'currency']))
                            Aucun compte ne correspond à vos critères de recherche.
                        @else
                            Commencez par créer votre premier compte bancaire.
                        @endif
                    </p>
                    <a href="{{ route('banking.accounts.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i>Créer un Compte
                    </a>
                </div>
            @endif
        </div>
    </div>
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
                <p>Êtes-vous sûr de vouloir supprimer le compte <strong id="accountName"></strong> ?</p>
                <p class="text-danger"><strong>Cette action supprimera également toutes les transactions associées et est irréversible !</strong></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Supprimer définitivement</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function deleteAccount(accountId, accountName) {
    document.getElementById('accountName').textContent = accountName;
    const form = document.getElementById('deleteForm');
    form.action = `/banking/accounts/${accountId}`;
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
}

// Auto-submit search form on filter change
document.addEventListener('DOMContentLoaded', function() {
    const filterSelects = document.querySelectorAll('#account_type, #status, #currency');
    filterSelects.forEach(select => {
        select.addEventListener('change', function() {
            this.closest('form').submit();
        });
    });
});
</script>
@endsection