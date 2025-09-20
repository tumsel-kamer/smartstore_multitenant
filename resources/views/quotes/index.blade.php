@extends('layouts.app')

@section('title', 'Liste des devis')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h2 mb-0">
            <i class="fas fa-file-alt"></i> Devis
        </h1>
        <div>
            @can('creer-devis')
            <a href="{{ route('quotes.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Nouveau devis
            </a>
            @endcan
        </div>
    </div>

    <!-- Filtres -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title mb-0">
                <i class="fas fa-filter"></i> Filtres
            </h5>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('quotes.index') }}">
                <div class="row">
                    <div class="col-md-3">
                        <label for="status" class="form-label">Statut</label>
                        <select name="status" id="status" class="form-select">
                            <option value="">Tous les statuts</option>
                            @foreach($statuses as $key => $value)
                                <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>
                                    {{ $value }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="customer_id" class="form-label">Client</label>
                        <select name="customer_id" id="customer_id" class="form-select">
                            <option value="">Tous les clients</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}" {{ request('customer_id') == $customer->id ? 'selected' : '' }}>
                                    {{ $customer->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="date_from" class="form-label">Du</label>
                        <input type="date" name="date_from" id="date_from" class="form-control" value="{{ request('date_from') }}">
                    </div>
                    <div class="col-md-2">
                        <label for="date_to" class="form-label">Au</label>
                        <input type="date" name="date_to" id="date_to" class="form-control" value="{{ request('date_to') }}">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <div class="btn-group w-100">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i> Filtrer
                            </button>
                            <a href="{{ route('quotes.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times"></i>
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="row mt-3">
                    <div class="col-md-12">
                        <input type="text" name="search" class="form-control" placeholder="Rechercher par numéro de devis ou nom du client..." value="{{ request('search') }}">
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Statistiques rapides -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body text-center">
                    <h3>{{ $quotes->where('status', 'pending')->count() }}</h3>
                    <p class="mb-0">En attente</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <h3>{{ $quotes->where('status', 'approved')->count() }}</h3>
                    <p class="mb-0">Approuvés</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body text-center">
                    <h3>{{ $quotes->where('status', 'converted')->count() }}</h3>
                    <p class="mb-0">Convertis</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white">
                <div class="card-body text-center">
                    <h3>{{ $quotes->where('status', 'expired')->count() }}</h3>
                    <p class="mb-0">Expirés</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des devis -->
    <div class="card">
        <div class="card-body">
            @if($quotes->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Numéro</th>
                                <th>Client</th>
                                <th>Date</th>
                                <th>Validité</th>
                                <th>Statut</th>
                                <th>Montant</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($quotes as $quote)
                            <tr>
                                <td>
                                    <strong>{{ $quote->quote_number }}</strong>
                                </td>
                                <td>
                                    @if($quote->customer)
                                        {{ $quote->customer->name }}
                                    @else
                                        <span class="text-muted">Client anonyme</span>
                                    @endif
                                </td>
                                <td>{{ $quote->quote_date->format('d/m/Y') }}</td>
                                <td>
                                    @if($quote->valid_until)
                                        {{ $quote->valid_until->format('d/m/Y') }}
                                        @if($quote->isExpired())
                                            <small class="text-danger d-block">(Expiré)</small>
                                        @endif
                                    @else
                                        <span class="text-muted">Non définie</span>
                                    @endif
                                </td>
                                <td>
                                    @switch($quote->status)
                                        @case('pending')
                                            <span class="badge bg-warning">En attente</span>
                                            @break
                                        @case('approved')
                                            <span class="badge bg-success">Approuvé</span>
                                            @break
                                        @case('rejected')
                                            <span class="badge bg-danger">Rejeté</span>
                                            @break
                                        @case('expired')
                                            <span class="badge bg-secondary">Expiré</span>
                                            @break
                                        @case('converted')
                                            <span class="badge bg-info">Converti</span>
                                            @break
                                    @endswitch
                                </td>
                                <td>
                                    <strong>{{ number_format($quote->total_amount, 0, ',', ' ') }} FCFA</strong>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('quotes.show', $quote) }}" class="btn btn-outline-info" title="Voir">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('quotes.print', $quote) }}" class="btn btn-outline-secondary" title="Imprimer" target="_blank">
                                            <i class="fas fa-print"></i>
                                        </a>
                                        @can('update', $quote)
                                        @if($quote->status === 'pending')
                                            <a href="{{ route('quotes.edit', $quote) }}" class="btn btn-outline-warning" title="Modifier">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        @endif
                                        @endcan
                                        @if($quote->status === 'pending')
                                            <button type="button" class="btn btn-outline-success" onclick="convertToSale({{ $quote->id }})" title="Convertir en vente">
                                                <i class="fas fa-exchange-alt"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $quotes->links() }}
                </div>
            @else
                <div class="text-center py-4">
                    <i class="fas fa-file-alt fa-3x text-muted mb-3"></i>
                    <h5>Aucun devis trouvé</h5>
                    <p class="text-muted">
                        @if(request()->anyFilled(['status', 'customer_id', 'date_from', 'date_to', 'search']))
                            Aucun devis ne correspond aux critères de recherche.
                        @else
                            Vous n'avez encore créé aucun devis.
                        @endif
                    </p>
                    @can('creer-devis')
                    <a href="{{ route('quotes.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Créer votre premier devis
                    </a>
                    @endcan
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal de confirmation de conversion -->
<div class="modal fade" id="convertModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Convertir en vente</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Êtes-vous sûr de vouloir convertir ce devis en vente ?</p>
                <div class="mb-3">
                    <label for="payment_method" class="form-label">Mode de paiement</label>
                    <select id="payment_method" class="form-select">
                        <option value="cash">Espèces</option>
                        <option value="card">Carte bancaire</option>
                        <option value="mobile_money">Mobile Money</option>
                        <option value="check">Chèque</option>
                        <option value="bank_transfer">Virement bancaire</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-primary" id="confirmConvert">Convertir</button>
            </div>
        </div>
        <x-pagination-links :paginator="$quotes" />
    </div>
</div>
@endsection

@push('scripts')
<script>
let currentQuoteId = null;

function convertToSale(quoteId) {
    currentQuoteId = quoteId;
    const modal = new bootstrap.Modal(document.getElementById('convertModal'));
    modal.show();
}

document.getElementById('confirmConvert').addEventListener('click', function() {
    if (!currentQuoteId) return;
    
    const paymentMethod = document.getElementById('payment_method').value;
    
    fetch(`/quotes/${currentQuoteId}/convert-to-sale`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
        },
        body: JSON.stringify({
            payment_method: paymentMethod
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Devis converti en vente avec succès!');
            window.location.reload();
        } else {
            alert('Erreur: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('Une erreur est survenue lors de la conversion.');
    });
    
    bootstrap.Modal.getInstance(document.getElementById('convertModal')).hide();
});
</script>
@endpush