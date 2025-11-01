@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('Rapport de Flux de Trésorerie') }}</h3>
                </div>
                
                <div class="card-body">
                    <!-- Filtres -->
                    <form method="GET" action="{{ route('banking.reports.cashflow') }}" class="mb-4">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="account_id">{{ __('Compte Bancaire') }}</label>
                                    <select name="account_id" id="account_id" class="form-control">
                                        <option value="">{{ __('Tous les comptes') }}</option>
                                        @foreach($bankAccounts as $account)
                                            <option value="{{ $account->id }}" 
                                                {{ request('account_id') == $account->id ? 'selected' : '' }}>
                                                {{ $account->account_name }} - {{ $account->account_number }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="start_date">{{ __('Date de début') }}</label>
                                    <input type="date" name="start_date" id="start_date" class="form-control" 
                                           value="{{ request('start_date', now()->startOfMonth()->format('Y-m-d')) }}">
                                </div>
                            </div>
                            
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="end_date">{{ __('Date de fin') }}</label>
                                    <input type="date" name="end_date" id="end_date" class="form-control" 
                                           value="{{ request('end_date', now()->format('Y-m-d')) }}">
                                </div>
                            </div>
                            
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <div>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-search"></i> {{ __('Filtrer') }}
                                        </button>
                                        <a href="{{ route('banking.reports.cashflow') }}" class="btn btn-secondary">
                                            <i class="fas fa-refresh"></i> {{ __('Réinitialiser') }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>

                    <!-- Résumé des comptes -->
                    @if(!$accountId && count($accountSummaries) > 0)
                    <div class="row mb-4">
                        @foreach($accountSummaries as $summary)
                        <div class="col-md-4 mb-3">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="card-title text-dark font-weight-bold">{{ $summary['account']->account_name }}</h6>
                                    <p class="card-text">
                                        <small class="text-muted">{{ $summary['account']->account_number }}</small><br>
                                        <strong class="text-dark">{{ __('Solde actuel') }}: </strong><br>
                                        @if($summary['account']->current_balance >= 0)
                                            <span class="badge badge-success" style="font-size: 1.1em; padding: 8px 12px; color: white !important; background-color: #28a745 !important;">
                                                {{ number_format($summary['account']->current_balance ?? 0, 2) }} {{ $summary['account']->currency ?? 'XAF' }}
                                            </span>
                                        @else
                                            <span class="badge badge-danger" style="font-size: 1.1em; padding: 8px 12px; color: white !important; background-color: #dc3545 !important;">
                                                {{ number_format($summary['account']->current_balance ?? 0, 2) }} {{ $summary['account']->currency ?? 'XAF' }}
                                            </span>
                                        @endif
                                        <br><br>
                                        <small class="text-info">
                                            <i class="fas fa-chart-line"></i> {{ $summary['transaction_count'] }} {{ __('transactions') }}<br>
                                            <i class="fas fa-arrow-right"></i> Flux: <span class="font-weight-bold {{ $summary['net_flow'] >= 0 ? 'text-success' : 'text-danger' }}">{{ number_format($summary['net_flow'], 2) }} {{ $summary['account']->currency ?? 'XAF' }}</span>
                                        </small>
                                    </p>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="row mb-4">
                        @foreach($bankAccounts as $account)
                        <div class="col-md-4 mb-3">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="card-title text-dark font-weight-bold">{{ $account->account_name }}</h6>
                                    <p class="card-text">
                                        <small class="text-muted">{{ $account->account_number }}</small><br>
                                        <strong class="text-dark">{{ __('Solde actuel') }}: </strong><br>
                                        @if($account->current_balance >= 0)
                                            <span class="badge badge-success" style="font-size: 1.1em; padding: 8px 12px; color: white !important; background-color: #28a745 !important;">
                                                {{ number_format($account->current_balance ?? 0, 2) }} {{ $account->currency ?? 'XAF' }}
                                            </span>
                                        @else
                                            <span class="badge badge-danger" style="font-size: 1.1em; padding: 8px 12px; color: white !important; background-color: #dc3545 !important;">
                                                {{ number_format($account->current_balance ?? 0, 2) }} {{ $account->currency ?? 'XAF' }}
                                            </span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @endif

                    <!-- Tableau des mouvements -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="thead-dark">
                                <tr>
                                    <th>{{ __('Date') }}</th>
                                    <th>{{ __('Compte') }}</th>
                                    <th>{{ __('Description') }}</th>
                                    <th>{{ __('Référence') }}</th>
                                    <th class="text-right">{{ __('Entrées') }}</th>
                                    <th class="text-right">{{ __('Sorties') }}</th>
                                    <th class="text-right">{{ __('Solde') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($transactions as $transaction)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($transaction->transaction_date)->format('d/m/Y') }}</td>
                                    <td>
                                        <strong>{{ $transaction->account_name }}</strong><br>
                                        <small class="text-muted">{{ $transaction->account_number }}</small>
                                    </td>
                                    <td>{{ $transaction->description }}</td>
                                    <td>
                                        @if($transaction->reference)
                                            <code>{{ $transaction->reference }}</code>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="text-right">
                                        @if(in_array($transaction->transaction_type, ['deposit']) || ($transaction->transaction_type == 'deposit' && $transaction->amount > 0))
                                            <span class="text-success">
                                                +{{ number_format(abs($transaction->amount), 2) }} {{ $transaction->currency }}
                                            </span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="text-right">
                                        @if(in_array($transaction->transaction_type, ['withdrawal', 'fee']) || ($transaction->amount < 0))
                                            <span class="text-danger">
                                                -{{ number_format(abs($transaction->amount), 2) }} {{ $transaction->currency }}
                                            </span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="text-right">
                                        @if($transaction->amount >= 0)
                                            <span class="badge badge-contrast-success">
                                                {{ number_format($transaction->amount, 2) }} {{ $transaction->currency }}
                                            </span>
                                        @else
                                            <span class="badge badge-contrast-danger">
                                                {{ number_format($transaction->amount, 2) }} {{ $transaction->currency }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">
                                        <i class="fas fa-chart-line fa-3x mb-3"></i><br>
                                        {{ __('Aucune transaction trouvée pour la période sélectionnée') }}<br>
                                        <small>{{ __('Veuillez ajuster vos filtres ou vérifier que des transactions existent') }}</small>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Résumé financier -->
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <div class="card border-info">
                                <div class="card-body bg-light">
                                    <div class="row">
                                        <div class="col-md-3 text-center">
                                            <h5 class="text-dark">{{ __('Total Entrées') }}</h5>
                                            <h3 class="text-success font-weight-bold">+{{ number_format($totals['total_inflows'], 2) }} XAF</h3>
                                        </div>
                                        <div class="col-md-3 text-center">
                                            <h5 class="text-dark">{{ __('Total Sorties') }}</h5>
                                            <h3 class="text-danger font-weight-bold">-{{ number_format($totals['total_outflows'], 2) }} XAF</h3>
                                        </div>
                                        <div class="col-md-3 text-center">
                                            <h5 class="text-dark">{{ __('Flux Net') }}</h5>
                                            <h3 class="font-weight-bold {{ $totals['net_flow'] >= 0 ? 'text-success' : 'text-danger' }}">
                                                {{ $totals['net_flow'] >= 0 ? '+' : '' }}{{ number_format($totals['net_flow'], 2) }} XAF
                                            </h3>
                                        </div>
                                        <div class="col-md-3 text-center">
                                            <h5 class="text-dark">{{ __('Solde Total') }}</h5>
                                            <h3 class="text-primary font-weight-bold">{{ number_format($totals['closing_balance'], 2) }} XAF</h3>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="mt-4">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-success" onclick="exportToExcel()">
                                <i class="fas fa-file-excel"></i> {{ __('Exporter Excel') }}
                            </button>
                            <button type="button" class="btn btn-danger" onclick="exportToPDF()">
                                <i class="fas fa-file-pdf"></i> {{ __('Exporter PDF') }}
                            </button>
                            <button type="button" class="btn btn-info" onclick="window.print()">
                                <i class="fas fa-print"></i> {{ __('Imprimer') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function exportToExcel() {
    // Logique d'export Excel à implémenter
    alert('{{ __("Fonctionnalité d\'export Excel à implémenter") }}');
}

function exportToPDF() {
    // Logique d'export PDF à implémenter
    alert('{{ __("Fonctionnalité d\'export PDF à implémenter") }}');
}

// Auto-submit form when dates change
document.getElementById('start_date').addEventListener('change', function() {
    if (this.value && document.getElementById('end_date').value) {
        this.form.submit();
    }
});

document.getElementById('end_date').addEventListener('change', function() {
    if (this.value && document.getElementById('start_date').value) {
        this.form.submit();
    }
});
</script>
@endpush

@push('styles')
<style>
.card-title {
    font-weight: bold;
    margin-bottom: 10px;
}

.table th {
    font-weight: 600;
    font-size: 0.9em;
}

.badge {
    font-size: 0.85em;
    padding: 0.4em 0.8em;
}

.badge-contrast-success {
    color: white !important;
    background-color: #28a745 !important;
    font-size: 0.85em;
    padding: 0.4em 0.8em;
}

.badge-contrast-danger {
    color: white !important;
    background-color: #dc3545 !important;
    font-size: 0.85em;
    padding: 0.4em 0.8em;
}

@media print {
    .btn-group, .card-header .btn {
        display: none !important;
    }
    
    .card {
        border: none;
        box-shadow: none;
    }
}
</style>
@endpush
@endsection