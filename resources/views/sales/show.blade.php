{{-- resources/views/sales/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Détails de la vente')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-receipt me-2"></i>Détails de la vente {{ $sale->reference ?? '#'.$sale->id }}
        </h1>
        <div>
            <a href="{{ route('sales.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Retour à la liste
            </a>
            @if(method_exists(\App\Http\Controllers\SaleController::class, 'generateReceipt'))
                <a href="{{ route('sales.receipt', $sale) }}" class="btn btn-primary" target="_blank">
                    <i class="fas fa-print me-2"></i>Imprimer reçu
                </a>
            @endif
        </div>
    </div>

    <div class="row">
        <!-- Informations de la vente -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Informations de la vente</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">Date de vente:</th>
                                    <td>{{ $sale->created_at->format('d/m/Y H:i:s') }}</td>
                                </tr>
                                <tr>
                                    <th>Client:</th>
                                    <td>{{ $sale->customer?->name ?? 'Client anonyme' }}</td>
                                </tr>
                                <tr>
                                    <th>Statut:</th>
                                    <td>
                                        @if($sale->status ?? false)
                                            <span class="badge bg-success">{{ ucfirst($sale->status) }}</span>
                                        @else
                                            <span class="badge bg-success">Terminée</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Mode de paiement:</th>
                                    <td>{{ $sale->payment_method ?? 'Non spécifié' }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">Sous-total:</th>
                                    <td>{{ number_format($sale->subtotal ?? $sale->subtotal_amount ?? 0, 2) }} FCFA</td>
                                </tr>
                                <tr>
                                    <th>Remise ({{ $sale->discount_percent ?? 0 }}%):</th>
                                    <td>{{ number_format($sale->discount_amount ?? 0, 2) }} FCFA</td>
                                </tr>
                                <tr>
                                    <th>TVA:</th>
                                    <td>{{ number_format($sale->tax_amount ?? 0, 2) }} FCFA</td>
                                </tr>
                                <tr>
                                    <th><strong>Total:</strong></th>
                                    <td><strong class="text-success fs-5">{{ number_format($sale->total_amount, 2) }} FCFA</strong></td>
                                </tr>
                                @if(!$sale->hidden_cost_data && $sale->profit !== null)
                                    <tr>
                                        <th>Bénéfice:</th>
                                        <td class="text-info"><strong>{{ number_format($sale->profit, 2) }} FCFA</strong></td>
                                    </tr>
                                @endif
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Articles vendus -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">Articles vendus</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th>Produit</th>
                                    <th>Code</th>
                                    <th>Quantité</th>
                                    <th>Prix unitaire</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($sale->items as $item)
                                    <tr>
                                        <td>{{ $item->product?->name ?? 'Produit supprimé' }}</td>
                                        <td>{{ $item->product?->sku ?? 'N/A' }}</td>
                                        <td><span class="badge bg-info">{{ $item->quantity }}</span></td>
                                        <td>{{ number_format($item->unit_price, 2) }} FCFA</td>
                                        <td><strong>{{ number_format($item->total_price, 2) }} FCFA</strong></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">Aucun article trouvé</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Informations du client -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Informations client</h5>
                </div>
                <div class="card-body">
                    @if($sale->customer)
                        <table class="table table-borderless table-sm">
                            <tr>
                                <th>Nom:</th>
                                <td>{{ $sale->customer->name }}</td>
                            </tr>
                            <tr>
                                <th>Email:</th>
                                <td>{{ $sale->customer->email ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Téléphone:</th>
                                <td>{{ $sale->customer->phone ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Adresse:</th>
                                <td>{{ $sale->customer->address ?? 'N/A' }}</td>
                            </tr>
                        </table>
                        
                        <div class="mt-3">
                            <a href="{{ route('customers.show', $sale->customer) }}" class="btn btn-outline-primary btn-sm w-100">
                                <i class="fas fa-user me-2"></i>Voir le profil client
                            </a>
                        </div>
                    @else
                        <p class="text-muted">Vente sans client enregistré</p>
                    @endif
                </div>
            </div>

            @if($sale->notes)
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">Notes</h5>
                </div>
                <div class="card-body">
                    <p class="mb-0">{{ $sale->notes }}</p>
                </div>
            </div>
            @endif

            <!-- Actions rapides -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('sales.returns.create') }}?sale_id={{ $sale->id }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-undo me-2"></i>Créer un retour
                        </a>
                        
                        @if($sale->returns->count() > 0)
                            <div class="btn-group w-100">
                                <button type="button" class="btn btn-info btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                                    <i class="fas fa-list me-2"></i>Voir les retours ({{ $sale->returns->count() }})
                                </button>
                                <ul class="dropdown-menu w-100">
                                    @foreach($sale->returns as $return)
                                        <li>
                                            <a class="dropdown-item" href="{{ route('sales.returns.show', $return) }}">
                                                Retour #{{ $return->id }} 
                                                <span class="badge bg-{{ $return->status->value === 'completed' ? 'success' : ($return->status->value === 'pending' ? 'warning' : 'danger') }} ms-2">
                                                    {{ $return->status->label() }}
                                                </span>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        
                        <a href="{{ route('sales.receipt', $sale) }}" class="btn btn-outline-secondary btn-sm" target="_blank">
                            <i class="fas fa-file-pdf me-2"></i>Télécharger PDF
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Retours liés à cette vente -->
    @if($sale->returns->count() > 0)
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Retours associés à cette vente</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-sm">
                                <thead class="table-dark">
                                    <tr>
                                        <th>#</th>
                                        <th>Date</th>
                                        <th>Produit</th>
                                        <th>Quantité</th>
                                        <th>Montant</th>
                                        <th>Statut</th>
                                        <th>Raison</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($sale->returns as $return)
                                        <tr>
                                            <td>#{{ $return->id }}</td>
                                            <td>{{ $return->created_at->format('d/m/Y') }}</td>
                                            <td>{{ $return->product?->name ?? 'Produit supprimé' }}</td>
                                            <td><span class="badge bg-info">{{ $return->quantity_returned }}</span></td>
                                            <td>{{ number_format($return->refund_amount, 2) }} FCFA</td>
                                            <td>
                                                <span class="badge bg-{{ $return->status->value === 'completed' ? 'success' : ($return->status->value === 'pending' ? 'warning text-dark' : 'danger') }}">
                                                    {{ $return->status->label() }}
                                                </span>
                                            </td>
                                            <td>{{ $return->reason ?? 'N/A' }}</td>
                                            <td>
                                                <a href="{{ route('sales.returns.show', $return) }}" class="btn btn-outline-info btn-sm">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection