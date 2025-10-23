@extends('layouts.app')

@section('title', 'Rapport des Paiements')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="bi bi-cash-coin"></i> Rapport des Paiements Reçus
            </h1>
            <small class="text-muted">Historique et analyse des paiements de créances</small>
        </div>
        <div>
            <a href="{{ route('receivables.reports.exportExcel', ['type' => 'payments']) }}" class="btn btn-success">
                <i class="bi bi-file-excel"></i> Export Excel
            </a>
            <a href="{{ route('receivables.reports.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Retour
            </a>
        </div>
    </div>

    <!-- Statistiques -->
    <div class="row mb-4">
        <div class="col-md-4 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Total des Paiements
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($stats['total_amount'], 0, ',', ' ') }} FCFA
                            </div>
                            <small class="text-muted">{{ $stats['count'] }} paiement(s)</small>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-wallet2 fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="bi bi-bar-chart"></i> Répartition par Méthode de Paiement
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($stats['by_method'] as $method)
                            <div class="col-md-4 mb-2">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="badge bg-secondary">
                                        {{ \App\Models\ReceivablePayment::make(['payment_method' => $method->payment_method])->payment_method_label }}
                                    </span>
                                    <strong>{{ number_format($method->total, 0, ',', ' ') }} FCFA</strong>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtres -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Filtres rapides</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('receivables.reports.payments') }}" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Date Début</label>
                    <input type="date" name="start_date" class="form-control" 
                           value="{{ request('start_date', $startDate instanceof \Carbon\Carbon ? $startDate->format('Y-m-d') : $startDate) }}">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Date Fin</label>
                    <input type="date" name="end_date" class="form-control" 
                           value="{{ request('end_date', $endDate instanceof \Carbon\Carbon ? $endDate->format('Y-m-d') : $endDate) }}">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Méthode de Paiement</label>
                    <select name="payment_method" class="form-select">
                        <option value="">Toutes</option>
                        <option value="cash" {{ request('payment_method') === 'cash' ? 'selected' : '' }}>Espèces</option>
                        <option value="bank_transfer" {{ request('payment_method') === 'bank_transfer' ? 'selected' : '' }}>Virement</option>
                        <option value="check" {{ request('payment_method') === 'check' ? 'selected' : '' }}>Chèque</option>
                        <option value="mobile_money" {{ request('payment_method') === 'mobile_money' ? 'selected' : '' }}>Mobile Money</option>
                        <option value="card" {{ request('payment_method') === 'card' ? 'selected' : '' }}>Carte</option>
                    </select>
                </div>

                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-funnel"></i> Filtrer
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Table des paiements -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="bi bi-list"></i> Liste des Paiements
            </h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Référence</th>
                            <th>Date</th>
                            <th>Créance</th>
                            <th>Client</th>
                            <th>Montant</th>
                            <th>Méthode</th>
                            <th>Transaction</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payments as $payment)
                            <tr>
                                <td>
                                    <strong>{{ $payment->payment_reference }}</strong>
                                </td>
                                <td>
                                    {{ $payment->payment_date->format('d/m/Y') }}
                                    <br><small class="text-muted">{{ $payment->payment_date->diffForHumans() }}</small>
                                </td>
                                <td>
                                    <a href="{{ route('receivables.show', $payment->receivable) }}" class="text-decoration-none">
                                        {{ $payment->receivable->reference }}
                                    </a>
                                </td>
                                <td>
                                    <strong>{{ $payment->receivable->customer->name }}</strong>
                                    @if($payment->receivable->customer->phone)
                                        <br><small class="text-muted"><i class="bi bi-telephone"></i> {{ $payment->receivable->customer->phone }}</small>
                                    @endif
                                </td>
                                <td>
                                    <strong class="text-success">
                                        {{ number_format($payment->amount, 0, ',', ' ') }} FCFA
                                    </strong>
                                </td>
                                <td>
                                    <span class="badge bg-secondary">
                                        {{ $payment->payment_method_label }}
                                    </span>
                                </td>
                                <td>
                                    @if($payment->transaction_reference)
                                        <code>{{ $payment->transaction_reference }}</code>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                    @if($payment->bankAccount)
                                        <br><small class="text-muted">{{ $payment->bankAccount->account_name }}</small>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('receivables.show', $payment->receivable) }}" 
                                       class="btn btn-outline-info btn-sm" 
                                       title="Voir la créance">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <i class="bi bi-wallet text-muted" style="font-size: 3rem;"></i>
                                    <p class="text-muted mt-3">Aucun paiement trouvé pour cette période</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if($payments->count() > 0)
                        <tfoot class="table-secondary">
                            <tr class="fw-bold">
                                <td colspan="4" class="text-end">Total</td>
                                <td colspan="4">
                                    <strong class="text-success">
                                        {{ number_format($payments->sum('amount'), 0, ',', ' ') }} FCFA
                                    </strong>
                                </td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>

            @if($payments->hasPages())
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div>
                        <small class="text-muted">
                            Affichage de {{ $payments->firstItem() ?? 0 }} à {{ $payments->lastItem() ?? 0 }} sur {{ $payments->total() }} résultats
                        </small>
                    </div>
                    <div>
                        {{ $payments->appends(request()->query())->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .border-left-success {
        border-left: 0.25rem solid #198754 !important;
    }
</style>
@endpush