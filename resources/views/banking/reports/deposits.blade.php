@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('Rapport des Dépôts') }}</h3>
                </div>
                
                <div class="card-body">
                    <!-- Filtres -->
                    <form method="GET" action="{{ route('banking.reports.deposits') }}" class="mb-4">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="account_id">{{ __('Compte Bancaire') }}</label>
                                    <select name="account_id" id="account_id" class="form-control">
                                        <option value="">{{ __('Tous les comptes') }}</option>
                                        @foreach($bankAccounts as $account)
                                            <option value="{{ $account->id }}" 
                                                {{ request('account_id') == $account->id ? 'selected' : '' }}>
                                                {{ $account->name }} - {{ $account->account_number }}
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
                                        <a href="{{ route('banking.reports.deposits') }}" class="btn btn-secondary">
                                            <i class="fas fa-refresh"></i> {{ __('Réinitialiser') }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>

                    <!-- Dépôts bancaires -->
                    @if($deposits->count() > 0)
                    <div class="mb-4">
                        <h5 class="text-success">
                            <i class="fas fa-piggy-bank"></i> 
                            {{ __('Dépôts Bancaires') }} ({{ $deposits->count() }})
                        </h5>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="thead-light">
                                    <tr>
                                        <th>{{ __('Date') }}</th>
                                        <th>{{ __('Compte') }}</th>
                                        <th>{{ __('Description') }}</th>
                                        <th>{{ __('Référence') }}</th>
                                        <th class="text-right">{{ __('Montant') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($deposits as $deposit)
                                    <tr>
                                        <td>{{ \Carbon\Carbon::parse($deposit->deposit_date)->format('d/m/Y') }}</td>
                                        <td>
                                            <strong>{{ $deposit->bankAccount->name }}</strong><br>
                                            <small class="text-muted">{{ $deposit->bankAccount->account_number }}</small>
                                        </td>
                                        <td>{{ $deposit->description }}</td>
                                        <td>
                                            @if($deposit->reference)
                                                <code>{{ $deposit->reference }}</code>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="text-right">
                                            <span class="badge badge-success" style="color: white !important; background-color: #28a745 !important;">
                                                +{{ number_format($deposit->amount, 2) }} {{ $deposit->bankAccount->currency }}
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @endif

                    <!-- Dépôts des relevés bancaires -->
                    @if($hasBankStatementsTable && $statementDeposits->count() > 0)
                    <div class="mb-4">
                        <h5 class="text-info">
                            <i class="fas fa-file-invoice-dollar"></i> 
                            {{ __('Dépôts des Relevés Bancaires') }} ({{ $statementDeposits->count() }})
                        </h5>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="thead-light">
                                    <tr>
                                        <th>{{ __('Date') }}</th>
                                        <th>{{ __('Compte') }}</th>
                                        <th>{{ __('Description') }}</th>
                                        <th>{{ __('Référence') }}</th>
                                        <th class="text-right">{{ __('Montant') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($statementDeposits as $deposit)
                                    <tr>
                                        <td>{{ \Carbon\Carbon::parse($deposit->transaction_date)->format('d/m/Y') }}</td>
                                        <td>
                                            <strong>{{ $deposit->bankAccount->name }}</strong><br>
                                            <small class="text-muted">{{ $deposit->bankAccount->account_number }}</small>
                                        </td>
                                        <td>{{ $deposit->description }}</td>
                                        <td>
                                            @if($deposit->reference)
                                                <code>{{ $deposit->reference }}</code>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="text-right">
                                            <span class="badge badge-info" style="color: white !important; background-color: #17a2b8 !important;">
                                                +{{ number_format($deposit->amount, 2) }} {{ $deposit->bankAccount->currency }}
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @endif

                    <!-- Message si aucun dépôt -->
                    @if($deposits->count() == 0 && (!$hasBankStatementsTable || $statementDeposits->count() == 0))
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-money-bill-wave fa-3x mb-3"></i><br>
                        {{ __('Aucun dépôt trouvé pour la période sélectionnée') }}<br>
                        <small>{{ __('Veuillez ajuster vos filtres ou vérifier que des dépôts existent') }}</small>
                    </div>
                    @endif

                    <!-- Résumé -->
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <div class="card border-success">
                                <div class="card-body bg-light">
                                    <div class="row">
                                        <div class="col-md-12 text-center">
                                            <h5 class="text-dark">{{ __('Total des Dépôts') }}</h5>
                                            <h3 class="text-success font-weight-bold">+{{ number_format($totalDeposits, 2) }} XAF</h3>
                                            <small class="text-muted">
                                                {{ __('Période du') }} 
                                                {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} 
                                                {{ __('au') }} 
                                                {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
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