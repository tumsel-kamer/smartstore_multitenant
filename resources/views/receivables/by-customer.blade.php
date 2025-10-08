<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 mb-0">
                <a href="{{ route('receivables.reports.index') }}" class="text-decoration-none text-muted me-2">
                    <i class="fas fa-arrow-left"></i>
                </a>
                Créances par Client
            </h2>
            <div>
                <a href="{{ route('receivables.reports.exportExcel', ['type' => 'by-customer']) }}" class="btn btn-outline-success btn-sm">
                    <i class="fas fa-file-excel"></i> Export Excel
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-4">
        <div class="container-fluid">
            {{-- Filtres --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <form method="GET" action="{{ route('receivables.reports.byCustomer') }}" class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Filtrer</label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="has_overdue" value="1" 
                                       id="hasOverdue" {{ request('has_overdue') ? 'checked' : '' }}>
                                <label class="form-check-label" for="hasOverdue">
                                    Uniquement les clients avec créances en retard
                                </label>
                            </div>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-filter"></i> Filtrer
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Tableau des clients --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">Liste des Clients</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="px-4">Client</th>
                                    <th class="text-center">Nb Créances</th>
                                    <th class="text-end">Total Créances</th>
                                    <th class="text-end">Montant Payé</th>
                                    <th class="text-end">Reste à Payer</th>
                                    <th class="text-center px-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($customers as $customer)
                                    <tr>
                                        <td class="px-4">
                                            <div>
                                                <strong>{{ $customer->name }}</strong>
                                                @if($customer->email)
                                                    <br><small class="text-muted">{{ $customer->email }}</small>
                                                @endif
                                                @if($customer->phone)
                                                    <br><small class="text-muted">{{ $customer->phone }}</small>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-primary">{{ $customer->receivables_count }}</span>
                                        </td>
                                        <td class="text-end">
                                            {{ number_format($customer->receivables_sum_total_amount ?? 0, 0, ',', ' ') }} FCFA
                                        </td>
                                        <td class="text-end text-success">
                                            {{ number_format($customer->receivables_sum_paid_amount ?? 0, 0, ',', ' ') }} FCFA
                                        </td>
                                        <td class="text-end">
                                            <strong class="text-danger">
                                                {{ number_format($customer->receivables_sum_remaining_amount ?? 0, 0, ',', ' ') }} FCFA
                                            </strong>
                                        </td>
                                        <td class="text-center px-4">
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('customers.show', $customer) }}" 
                                                   class="btn btn-outline-primary" title="Voir client">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('receivables.index', ['customer_id' => $customer->id]) }}" 
                                                   class="btn btn-outline-secondary" title="Voir créances">
                                                    <i class="fas fa-list"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5">
                                            <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                            <p class="text-muted">Aucun client trouvé</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                            @if($customers->count() > 0)
                                <tfoot class="bg-light">
                                    <tr>
                                        <th class="px-4">Total</th>
                                        <th class="text-center">{{ $customers->sum('receivables_count') }}</th>
                                        <th class="text-end">
                                            {{ number_format($customers->sum('receivables_sum_total_amount'), 0, ',', ' ') }} FCFA
                                        </th>
                                        <th class="text-end text-success">
                                            {{ number_format($customers->sum('receivables_sum_paid_amount'), 0, ',', ' ') }} FCFA
                                        </th>
                                        <th class="text-end text-danger">
                                            <strong>{{ number_format($customers->sum('receivables_sum_remaining_amount'), 0, ',', ' ') }} FCFA</strong>
                                        </th>
                                        <th></th>
                                    </tr>
                                </tfoot>
                            @endif
                        </table>
                    </div>
                </div>
                @if($customers->hasPages())
                    <div class="card-footer bg-white">
                        {{ $customers->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>