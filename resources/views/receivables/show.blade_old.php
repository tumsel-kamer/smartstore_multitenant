<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 mb-0">
                <a href="{{ route('receivables.index') }}" class="text-decoration-none text-muted me-2">
                    <i class="fas fa-arrow-left"></i>
                </a>
                Créance {{ $receivable->reference }}
            </h2>
            <div>
                @if($receivable->status !== 'paid' && $receivable->status !== 'cancelled')
                    <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#paymentModal">
                        <i class="fas fa-money-bill-wave"></i> Enregistrer un paiement
                    </button>
                    <a href="{{ route('receivables.edit', $receivable) }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-edit"></i> Modifier
                    </a>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-4">
        <div class="container-fluid">
            <div class="row g-4">
                {{-- Informations principales --}}
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white border-bottom">
                            <h5 class="mb-0">Informations de la Créance</h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="text-muted small">Référence</label>
                                    <p class="fw-bold mb-0">{{ $receivable->reference }}</p>
                                </div>

                                <div class="col-md-6">
                                    <label class="text-muted small">Statut</label>
                                    <p class="mb-0">
                                        @switch($receivable->status)
                                            @case('pending')
                                                <span class="badge bg-warning">En attente</span>
                                                @break
                                            @case('partial')
                                                <span class="badge bg-info">Partiellement payé</span>
                                                @break
                                            @case('paid')
                                                <span class="badge bg-success">Payé</span>
                                                @break
                                            @case('overdue')
                                                <span class="badge bg-danger">En retard</span>
                                                @break
                                            @case('cancelled')
                                                <span class="badge bg-secondary">Annulé</span>
                                                @break
                                        @endswitch
                                    </p>
                                </div>

                                <div class="col-md-6">
                                    <label class="text-muted small">Client</label>
                                    <p class="fw-bold mb-0">
                                        <a href="{{ route('customers.show', $receivable->customer) }}" class="text-decoration-none">
                                            {{ $receivable->customer->name }}
                                        </a>
                                    </p>
                                    @if($receivable->customer->email)
                                        <small class="text-muted">{{ $receivable->customer->email }}</small>
                                    @endif
                                </div>

                                @if($receivable->sale)
                                    <div class="col-md-6">
                                        <label class="text-muted small">Vente Liée</label>
                                        <p class="mb-0">
                                            <a href="{{ route('sales.show', $receivable->sale) }}" class="text-decoration-none">
                                                {{ $receivable->sale->reference }}
                                            </a>
                                        </p>
                                    </div>
                                @endif

                                <div class="col-md-4">
                                    <label class="text-muted small">Date d'émission</label>
                                    <p class="fw-bold mb-0">{{ $receivable->issue_date->format('d/m/Y') }}</p>
                                </div>

                                <div class="col-md-4">
                                    <label class="text-muted small">Date d'échéance</label>
                                    <p class="fw-bold mb-0 {{ $receivable->isOverdue() ? 'text-danger' : '' }}">
                                        {{ $receivable->due_date->format('d/m/Y') }}
                                        @if($receivable->isOverdue())
                                            <br><small>({{ $receivable->days_overdue }} jours de retard)</small>
                                        @endif
                                    </p>
                                </div>

                                @if($receivable->paid_date)
                                    <div class="col-md-4">
                                        <label class="text-muted small">Date de paiement</label>
                                        <p class="fw-bold mb-0 text-success">{{ $receivable->paid_date->format('d/m/Y') }}</p>
                                    </div>
                                @endif

                                @if($receivable->description)
                                    <div class="col-12">
                                        <label class="text-muted small">Description</label>
                                        <p class="mb-0">{{ $receivable->description }}</p>
                                    </div>
                                @endif

                                @if($receivable->notes)
                                    <div class="col-12">
                                        <label class="text-muted small">Notes</label>
                                        <p class="mb-0">{{ $receivable->notes }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Historique des paiements --}}
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-bottom">
                            <h5 class="mb-0">Historique des Paiements</h5>
                        </div>
                        <div class="card-body p-0">
                            @if($receivable->payments->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0">
                                        <thead class="bg-light">
                                            <tr>
                                                <th class="px-4">Référence</th>
                                                <th>Date</th>
                                                <th>Montant</th>
                                                <th>Méthode</th>
                                                <th>Notes</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($receivable->payments as $payment)
                                                <tr>
                                                    <td class="px-4">
                                                        <strong>{{ $payment->payment_reference }}</strong>
                                                    </td>
                                                    <td>{{ $payment->payment_date->format('d/m/Y') }}</td>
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
                                                        @if($payment->notes)
                                                            {{ Str::limit($payment->notes, 50) }}
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot class="bg-light">
                                            <tr>
                                                <th colspan="2" class="px-4">Total Payé</th>
                                                <th colspan="3">
                                                    <strong class="text-success">
                                                        {{ number_format($receivable->paid_amount, 0, ',', ' ') }} FCFA
                                                    </strong>
                                                </th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-5">
                                    <i class="fas fa-wallet fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">Aucun paiement enregistré</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Sidebar --}}
                <div class="col-lg-4">
                    {{-- Résumé financier --}}
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-primary text-white">
                            <h6 class="mb-0">Résumé Financier</h6>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-3">
                                <span>Montant Total</span>
                                <strong>{{ number_format($receivable->total_amount, 0, ',', ' ') }} FCFA</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-3">
                                <span>Montant Payé</span>
                                <strong class="text-success">{{ number_format($receivable->paid_amount, 0, ',', ' ') }} FCFA</strong>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between">
                                <span class="fw-bold">Reste à Payer</span>
                                <strong class="text-danger fs-5">{{ number_format($receivable->remaining_amount, 0, ',', ' ') }} FCFA</strong>
                            </div>

                            @if($receivable->payment_percentage > 0)
                                <div class="mt-3">
                                    <label class="small text-muted">Progression du paiement</label>
                                    <div class="progress" style="height: 25px;">
                                        <div class="progress-bar bg-success" role="progressbar" 
                                             style="width: {{ $receivable->payment_percentage }}%">
                                            {{ $receivable->payment_percentage }}%
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Actions rapides --}}
                    @if($receivable->status !== 'paid' && $receivable->status !== 'cancelled')
                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-header bg-white border-bottom">
                                <h6 class="mb-0">Actions Rapides</h6>
                            </div>
                            <div class="card-body">
                                <div class="d-grid gap-2">
                                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#paymentModal">
                                        <i class="fas fa-money-bill-wave"></i> Enregistrer un paiement
                                    </button>

                                    @if($receivable->isOverdue())
                                        <form action="{{ route('receivables.sendReminder', $receivable) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-warning w-100">
                                                <i class="fas fa-envelope"></i> Envoyer une relance
                                            </button>
                                        </form>
                                    @endif

                                    @if($receivable->paid_amount == 0)
                                        <form action="{{ route('receivables.cancel', $receivable) }}" method="POST" 
                                              onsubmit="return confirm('Êtes-vous sûr de vouloir annuler cette créance ?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-outline-danger w-100">
                                                <i class="fas fa-ban"></i> Annuler la créance
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Informations de relance --}}
                    @if($receivable->reminder_count > 0)
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white border-bottom">
                                <h6 class="mb-0">Relances</h6>
                            </div>
                            <div class="card-body">
                                <p class="mb-2">
                                    <strong>Nombre de relances :</strong> {{ $receivable->reminder_count }}
                                </p>
                                @if($receivable->last_reminder_date)
                                    <p class="mb-0">
                                        <strong>Dernière relance :</strong><br>
                                        {{ $receivable->last_reminder_date->format('d/m/Y') }}
                                        <small class="text-muted">({{ $receivable->last_reminder_date->diffForHumans() }})</small>
                                    </p>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Modal de paiement --}}
    <div class="modal fade" id="paymentModal" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('receivables.payments.store', $receivable) }}" method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title">Enregistrer un Paiement</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-info">
                            <strong>Montant restant :</strong> {{ number_format($receivable->remaining_amount, 0, ',', ' ') }} FCFA
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Montant du paiement <span class="text-danger">*</span></label>
                            <input type="number" name="amount" class="form-control" required 
                                   min="1" max="{{ $receivable->remaining_amount }}" step="0.01">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Date de paiement <span class="text-danger">*</span></label>
                            <input type="date" name="payment_date" class="form-control" required 
                                   value="{{ date('Y-m-d') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Méthode de paiement <span class="text-danger">*</span></label>
                            <select name="payment_method" class="form-select" required>
                                <option value="">Sélectionner...</option>
                                <option value="cash">Espèces</option>
                                <option value="bank_transfer">Virement bancaire</option>
                                <option value="check">Chèque</option>
                                <option value="mobile_money">Mobile Money</option>
                                <option value="card">Carte bancaire</option>
                                <option value="other">Autre</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Référence de transaction</label>
                            <input type="text" name="transaction_reference" class="form-control" 
                                   placeholder="Ex: TRX123456">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Compte bancaire</label>
                            <select name="bank_account_id" class="form-select">
                                <option value="">Aucun</option>
                                @foreach(\App\Models\BankAccount::where('status', 'active')->get() as $account)
                                    <option value="{{ $account->id }}">
                                        {{ $account->account_name }} - {{ $account->account_number }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Notes</label>
                            <textarea name="notes" class="form-control" rows="3" placeholder="Notes supplémentaires..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-check"></i> Enregistrer le paiement
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>