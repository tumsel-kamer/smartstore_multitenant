@extends('layouts.app')

@section('title', 'Réconciliation Bancaire')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="reconciliation-header text-center">
        <div class="container">
            <h1 class="display-6 mb-0">
                <i class="fas fa-calculator me-3"></i>
                Réconciliation Bancaire
            </h1>
            <p class="lead mb-0">Rapprochez vos versements avec les relevés bancaires</p>
        </div>
    </div>

    <div class="container">
        <!-- Sélection du compte -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-university me-2"></i>
                    Sélection du compte bancaire
                </h5>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('banking.reconciliation.index') }}" class="row g-3">
                    <div class="col-md-8">
                        <select name="account_id" class="form-select" onchange="this.form.submit()">
                            <option value="">Choisir un compte bancaire...</option>
                            @foreach($bankAccounts as $account)
                                <option value="{{ $account->id }}" 
                                    {{ request('account_id') == $account->id ? 'selected' : '' }}>
                                    {{ $account->display_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <a href="{{ route('banking.reconciliation.history') }}" class="btn btn-outline-primary">
                            <i class="fas fa-history me-1"></i>
                            Historique des réconciliations
                        </a>
                    </div>
                </form>
            </div>
        </div>

        @if($selectedAccount)
            <!-- Résumé de la réconciliation -->
            @if($reconciliationSummary)
            <div class="reconciliation-summary">
                <div class="row">
                    <div class="col-md-3">
                        <h6 class="text-muted mb-1">Versements non réconciliés</h6>
                        <h4 class="mb-0">{{ $reconciliationSummary['unreconciled_count'] }} transactions</h4>
                    </div>
                    <div class="col-md-3">
                        <h6 class="text-muted mb-1">Montant total</h6>
                        <h4 class="mb-0 amount-positive">{{ number_format($reconciliationSummary['unreconciled_amount'], 2, ',', ' ') }} €</h4>
                    </div>
                    <div class="col-md-3">
                        <h6 class="text-muted mb-1">Écarts détectés</h6>
                        <h4 class="mb-0 text-warning">{{ $reconciliationSummary['discrepancies_count'] }} transactions</h4>
                    </div>
                    <div class="col-md-3">
                        <h6 class="text-muted mb-1">Dernière réconciliation</h6>
                        <h4 class="mb-0">
                            @if($reconciliationSummary['last_reconciliation'])
                                {{ $reconciliationSummary['last_reconciliation']->statement_date->format('d/m/Y') }}
                            @else
                                Aucune
                            @endif
                        </h4>
                    </div>
                </div>
            </div>
            @endif

            <div class="row">
                <!-- Versements non réconciliés -->
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h6 class="mb-0">
                                <i class="fas fa-money-check-alt me-2"></i>
                                Versements à réconcilier
                            </h6>
                            <span class="badge bg-primary">{{ $unreconciledDeposits->count() }} transactions</span>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-sm mb-0">
                                    <thead>
                                        <tr>
                                            <th width="50">
                                                <input type="checkbox" class="form-check-input" id="selectAll">
                                            </th>
                                            <th>Date</th>
                                            <th>Description</th>
                                            <th class="text-end">Montant</th>
                                            <th>Statut</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($unreconciledDeposits as $deposit)
                                        <tr>
                                            <td>
                                                <input type="checkbox" class="form-check-input deposit-checkbox" 
                                                       value="{{ $deposit->id }}" 
                                                       data-amount="{{ $deposit->amount }}">
                                            </td>
                                            <td>{{ $deposit->deposit_date->format('d/m/Y') }}</td>
                                            <td>{{ $deposit->description ?? 'Versement #' . $deposit->id }}</td>
                                            <td class="text-end amount-positive">{{ number_format($deposit->amount, 2, ',', ' ') }} €</td>
                                            <td>
                                                @php
                                                    $hasMatch = $bankStatements->where('amount', $deposit->amount)
                                                        ->where('transaction_date', '>=', $deposit->deposit_date->subDays(3))
                                                        ->where('transaction_date', '<=', $deposit->deposit_date->addDays(3))
                                                        ->isNotEmpty();
                                                @endphp
                                                @if($hasMatch)
                                                    <span class="badge badge-matched">Trouvé</span>
                                                @else
                                                    <span class="badge badge-discrepancy">Manquant</span>
                                                @endif
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-4 text-muted">
                                                Aucun versement à réconcilier
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Relevé bancaire -->
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h6 class="mb-0">
                                <i class="fas fa-file-invoice me-2"></i>
                                Relevé bancaire
                            </h6>
                            <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#importStatementModal">
                                <i class="fas fa-upload me-1"></i>Importer relevé
                            </button>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-sm mb-0">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Description</th>
                                            <th class="text-end">Montant</th>
                                            <th>Statut</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($bankStatements as $statement)
                                        <tr class="{{ $statement->is_matched ? '' : ($statement->amount < 0 ? 'table-danger' : 'table-warning') }}">
                                            <td>{{ $statement->transaction_date->format('d/m/Y') }}</td>
                                            <td>{{ $statement->description }}</td>
                                            <td class="text-end {{ $statement->amount_color }}">
                                                {{ $statement->formatted_amount }}
                                            </td>
                                            <td>
                                                @if($statement->is_matched)
                                                    <span class="badge badge-matched">Rapproché</span>
                                                @else
                                                    @if($statement->amount < 0)
                                                        <span class="badge badge-discrepancy">Débit</span>
                                                    @else
                                                        <span class="badge badge-discrepancy">Non rapproché</span>
                                                    @endif
                                                @endif
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="4" class="text-center py-4 text-muted">
                                                Aucun relevé bancaire disponible
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actions de réconciliation -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-0">Actions de réconciliation</h6>
                                    <small class="text-muted">Sélectionnez les versements à rapprocher</small>
                                </div>
                                <div>
                                    <button type="button" class="btn btn-success" id="reconcileBtn" disabled>
                                        <i class="fas fa-check-circle me-1"></i>
                                        Valider la réconciliation
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary">
                                        <i class="fas fa-download me-1"></i>
                                        Exporter le rapport
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-university fa-4x text-muted mb-3"></i>
                <h4 class="text-muted">Sélectionnez un compte bancaire pour commencer</h4>
                <p class="text-muted">Choisissez un compte dans la liste déroulante ci-dessus</p>
            </div>
        @endif
    </div>
</div>

<!-- Modal d'import de relevé -->
<div class="modal fade" id="importStatementModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Importer un relevé bancaire</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('banking.reconciliation.import') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="bank_account_id" value="{{ $selectedAccount->id ?? '' }}">
                    <div class="mb-3">
                       <label for="date_format" class="form-label">Format de date</label>
                       <select class="form-control" name="date_format" required>
                           <option value="dd/mm/yyyy">DD/MM/YYYY</option>
                           <option value="mm/dd/yyyy">MM/DD/YYYY</option>
                           <option value="yyyy-mm-dd">YYYY-MM-DD</option>
                       </select>
                    </div>
                    <div class="mb-3">
                       <label for="separator" class="form-label">Séparateur</label>
                       <select class="form-control" name="separator" required>
                           <option value=";">Point-virgule (;)</option>
                           <option value="comma">Virgule (,)</option>
                           <option value="tab">Tabulation</option>
                       </select>
                    </div>
                    <div class="form-check mb-3">
                        <input type="checkbox" class="form-check-input" name="has_header" value="1" checked>
                        <label class="form-check-label">Le fichier contient des en-têtes</label>
                    </div>
                    <div class="mb-3">
                        <label for="statementFile" class="form-label">Fichier de relevé (CSV, OFX, QIF)</label>
                        <input type="file" class="form-control" id="statementFile" name="statement_file" accept=".csv,.ofx,.qif" required>
                    </div>
                    <div class="mb-3">
                        <label for="statementDate" class="form-label">Date du relevé</label>
                        <input type="date" class="form-control" id="statementDate" name="statement_date" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Importer</button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@section('styles')
<style>
.reconciliation-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 2rem 0;
    margin-bottom: 2rem;
}

.reconciliation-summary {
    background: #f8f9fa;
    border-radius: 10px;
    padding: 1.5rem;
    margin-bottom: 2rem;
    border-left: 4px solid #667eea;
}

.amount-positive {
    color: #28a745;
    font-weight: 600;
}

.amount-negative {
    color: #dc3545;
    font-weight: 600;
}

.badge-matched {
    background-color: #28a745;
    color: white;
}

.badge-discrepancy {
    background-color: #ffc107;
    color: #212529;
}

.table-warning {
    background-color: rgba(255, 193, 7, 0.1);
}

.table-danger {
    background-color: rgba(220, 53, 69, 0.1);
}
</style>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Sélection/désélection de tous les checkboxes
    const selectAll = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.deposit-checkbox');
    const reconcileBtn = document.getElementById('reconcileBtn');

    selectAll.addEventListener('change', function() {
        checkboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
        toggleReconcileButton();
    });

    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', toggleReconcileButton);
    });

    function toggleReconcileButton() {
        const checkedCount = document.querySelectorAll('.deposit-checkbox:checked').length;
        reconcileBtn.disabled = checkedCount === 0;
    }

    // Action de réconciliation
    reconcileBtn.addEventListener('click', function() {
        const selectedDeposits = Array.from(document.querySelectorAll('.deposit-checkbox:checked'))
            .map(checkbox => checkbox.value);

        if (selectedDeposits.length > 0) {
            // Ici vous ajouterez la logique AJAX pour envoyer les données au serveur
            alert(`${selectedDeposits.length} versement(s) sélectionné(s) pour réconciliation.`);
            // Exemple: 
            // fetch('/banking/reconciliation/reconcile', {
            //     method: 'POST',
            //     headers: {
            //         'Content-Type': 'application/json',
            //         'X-CSRF-TOKEN': '{{ csrf_token() }}'
            //     },
            //     body: JSON.stringify({ deposits: selectedDeposits })
            // })
        }
    });
});
</script>
@endsection