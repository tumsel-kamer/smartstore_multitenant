<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 mb-0">
                <a href="{{ route('receivables.reports.index') }}" class="text-decoration-none text-muted me-2">
                    <i class="fas fa-arrow-left"></i>
                </a>
                Rapport des Paiements Reçus
            </h2>
            <div>
                <a href="{{ route('receivables.reports.exportExcel', ['type' => 'payments']) }}" class="btn btn-outline-success btn-sm">
                    <i class="fas fa-file-excel"></i> Export Excel
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-4">
        <div class="container-fluid">
            {{-- Statistiques --}}
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <h6 class="text-muted mb-2">Total des Paiements</h6>
                            <h3 class="mb-0 text-success">{{ number_format($stats['total_amount'], 0, ',', ' ') }} FCFA</h3>
                            <small class="text-muted">{{ $stats['count'] }} paiement(s)</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <h6 class="text-muted mb-3">Répartition par Méthode de Paiement</h6>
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

            {{-- Filtres --}}
            <div class="card border-0 shadow-sm mb-4">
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
                                <i class="fas fa-filter"></i> Filtrer
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Table des paiements --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">Liste des Paiements</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="px-4">Référence</th>
                                    <th>Date</th>
                                    <th>Créance</th>
                                    <th>Client</th>
                                    <th>Montant</th>
                                    <th>Méthode</th>
                                    <th>Transaction</th>
                                    <th class="text-center px-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($payments as $payment)
                                    <tr>
                                        <td class="px-4">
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
                                                <br><small class="text-muted">{{ $payment->receivable->customer->phone }}</small>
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
                                        <td class="text-center px-4">
                                            <a href="{{ route('receivables.show', $payment->receivable) }}" 
                                               class="btn btn-outline-primary btn-sm" 
                                               title="Voir la créance">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-5">
                                            <i class="fas fa-wallet fa-3x text-muted mb-3"></i>
                                            <p class="text-muted">Aucun paiement trouvé pour cette période</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                            @if($payments->count() > 0)
                                <tfoot class="bg-light">
                                    <tr>
                                        <th colspan="4" class="px-4">Total</th>
                                        <th colspan="4">
                                            <strong class="text-success">
                                                {{ number_format($payments->sum('amount'), 0, ',', ' ') }} FCFA
                                            </strong>
                                        </th>
                                    </tr>
                                </tfoot>
                            @endif
                        </table>
                    </div>
                </div>
                @if($payments->hasPages())
                    <div class="card-footer bg-white">
                        {{ $payments->appends(request()->query())->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>