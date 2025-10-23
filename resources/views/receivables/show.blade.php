@extends('layouts.app')

@section('title', 'Détails de la créance')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="bi bi-receipt"></i> Créance {{ $receivable->reference }}
            </h1>
            <small class="text-muted">Détails et historique de paiement</small>
        </div>
        <div>
            <a href="{{ route('receivables.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Retour
            </a>
            @if($receivable->status !== 'paid' && $receivable->status !== 'cancelled')
                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#paymentModal">
                    <i class="bi bi-cash-coin"></i> Enregistrer un paiement
                </button>
                <a href="{{ route('receivables.edit', $receivable) }}" class="btn btn-primary">
                    <i class="bi bi-pencil"></i> Modifier
                </a>
            @endif
        </div>
    </div>

    <div class="row">
        <!-- Informations principales -->
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informations de la créance</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">Référence:</th>
                                    <td><strong>{{ $receivable->reference }}</strong></td>
                                </tr>
                                <tr>
                                    <th>Statut:</th>
                                    <td>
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
                                    </td>
                                </tr>
                                <tr>
                                    <th>Client:</th>
                                    <td>
                                        <strong>
                                            <a href="{{ route('customers.show', $receivable->customer) }}" class="text-decoration-none">
                                                {{ $receivable->customer->name }}
                                            </a>
                                        </strong>
                                        @if($receivable->customer->email)
                                            <br><small class="text-muted">{{ $receivable->customer->email }}</small>
                                        @endif
                                    </td>
                                </tr>
                                @if($receivable->sale)
                                    <tr>
                                        <th>Vente liée:</th>
                                        <td>
                                            <a href="{{ route('sales.show', $receivable->sale) }}" class="text-decoration-none">
                                                {{ $receivable->sale->reference }}
                                            </a>
                                        </td>
                                    </tr>
                                @endif
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">Date d'émission:</th>
                                    <td>{{ $receivable->issue_date->format('d/m/Y') }}</td>
                                </tr>
                                <tr>
                                    <th>Date d'échéance:</th>
                                    <td class="{{ $receivable->isOverdue() ? 'text-danger fw-bold' : '' }}">
                                        {{ $receivable->due_date->format('d/m/Y') }}
                                        @if($receivable->isOverdue())
                                            <br><small>({{ $receivable->days_overdue }} jours de retard)</small>
                                        @endif
                                    </td>
                                </tr>
                                @if($receivable->paid_date)
                                    <tr>
                                        <th>Date de paiement:</th>
                                        <td class="text-success fw-bold">{{ $receivable->paid_date->format('d/m/Y') }}</td>
                                    </tr>
                                @endif
                                <tr>
                                    <th>Créé le:</th>
                                    <td>{{ $receivable->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    @if($receivable->description)
                        <hr>
                        <div class="row">
                            <div class="col-12">
                                <h6 class="text-muted">Description</h6>
                                <p class="mb-0">{{ $receivable->description }}</p>
                            </div>
                        </div>
                    @endif

                    @if($receivable->notes)
                        <hr>
                        <div class="row">
                            <div class="col-12">
                                <h6 class="text-muted">Notes internes</h6>
                                <p class="mb-0">{{ $receivable->notes }}</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Historique des paiements -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="bi bi-clock-history"></i> Historique des paiements
                    </h6>
                </div>
                <div class="card-body">
                    @if($receivable->payments->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Référence</th>
                                        <th>Date</th>
                                        <th>Montant</th>
                                        <th>Méthode</th>
                                        <th>Notes</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($receivable->payments as $payment)
                                        <tr>
                                            <td><strong>{{ $payment->payment_reference }}</strong></td>
                                            <td>
                                                {{ $payment->payment_date->format('d/m/Y') }}
                                                <br><small class="text-muted">{{ $payment->payment_date->diffForHumans() }}</small>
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
                                                @if($payment->notes)
                                                    {{ Str::limit($payment->notes, 50) }}
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="table-light">
                                    <tr>
                                        <th colspan="2">Total payé</th>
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
                            <i class="bi bi-wallet text-muted" style="font-size: 3rem;"></i>
                            <p class="text-muted mt-3">Aucun paiement enregistré</p>
                            @if($receivable->status !== 'paid' && $receivable->status !== 'cancelled')
                                <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#paymentModal">
                                    <i class="bi bi-plus-circle"></i> Enregistrer le premier paiement
                                </button>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Résumé financier -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-primary text-white">
                    <h6 class="m-0 font-weight-bold">Résumé financier</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3">
                        <span>Montant total</span>
                        <strong>{{ number_format($receivable->total_amount, 0, ',', ' ') }} FCFA</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span>Montant payé</span>
                        <strong class="text-success">{{ number_format($receivable->paid_amount, 0, ',', ' ') }} FCFA</strong>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <span class="fw-bold">Reste à payer</span>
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

            <!-- Informations client -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informations client</h6>
                </div>
                <div class="card-body">
                    <table class="table table-borderless table-sm">
                        <tr>
                            <th>Nom:</th>
                            <td>{{ $receivable->customer->name }}</td>
                        </tr>
                        <tr>
                            <th>Email:</th>
                            <td>{{ $receivable->customer->email ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Téléphone:</th>
                            <td>{{ $receivable->customer->phone ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th>Adresse:</th>
                            <td>{{ $receivable->customer->address ?? 'N/A' }}</td>
                        </tr>
                    </table>
                    
                    <div class="mt-3">
                        <a href="{{ route('customers.show', $receivable->customer) }}" class="btn btn-outline-primary btn-sm w-100">
                            <i class="bi bi-person"></i> Voir le profil client
                        </a>
                    </div>
                </div>
            </div>

            <!-- Actions rapides -->
            @if($receivable->status !== 'paid' && $receivable->status !== 'cancelled')
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Actions rapides</h6>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#paymentModal">
                                <i class="bi bi-cash-coin"></i> Enregistrer un paiement
                            </button>

                            @if($receivable->isOverdue())
                                <form action="{{ route('receivables.sendReminder', $receivable) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-warning w-100">
                                        <i class="bi bi-envelope"></i> Envoyer une relance
                                    </button>
                                </form>
                            @endif

                            @if($receivable->paid_amount == 0)
                                <form action="{{ route('receivables.cancel', $receivable) }}" method="POST" 
                                      onsubmit="return confirm('Êtes-vous sûr de vouloir annuler cette créance ?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-outline-danger w-100">
                                        <i class="bi bi-x-circle"></i> Annuler la créance
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            <!-- Informations de relance -->
            @if($receivable->reminder_count > 0)
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="bi bi-bell"></i> Relances
                        </h6>
                    </div>
                    <div class="card-body">
                        <p class="mb-2">
                            <strong>Nombre de relances:</strong> 
                            <span class="badge bg-warning">{{ $receivable->reminder_count }}</span>
                        </p>
                        @if($receivable->last_reminder_date)
                            <p class="mb-0">
                                <strong>Dernière relance:</strong><br>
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

<!-- Modal de paiement -->
<div class="modal fade" id="paymentModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('receivables.payments.store', $receivable) }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">
                        <i class="bi bi-cash-coin"></i> Enregistrer un paiement
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info">
                        <strong>Montant restant:</strong> {{ number_format($receivable->remaining_amount, 0, ',', ' ') }} FCFA
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Montant du paiement <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number" name="amount" class="form-control" required 
                                   min="1" max="{{ $receivable->remaining_amount }}" step="0.01">
                            <span class="input-group-text">FCFA</span>
                        </div>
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
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Annuler
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle"></i> Enregistrer le paiement
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection