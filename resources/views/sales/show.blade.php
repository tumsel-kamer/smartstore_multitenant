{{-- resources/views/sales/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Détails de la vente #' . $sale->id)

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-receipt me-2"></i>Vente #{{ $sale->id }}
        </h1>
        <div>
            <a href="{{ route('sales.edit', $sale) }}" class="btn btn-warning me-2">
                <i class="fas fa-edit me-2"></i>Modifier
            </a>
            <a href="{{ route('sales.returns.create', ['sale_id' => $sale->id]) }}" class="btn btn-secondary me-2">
                <i class="fas fa-undo me-2"></i>Gérer les retours
            </a>
            <a href="{{ route('sales.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Retour
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            {{-- Détails des articles --}}
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Articles vendus</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Produit</th>
                                    <th>Prix unitaire</th>
                                    <th>Quantité</th>
                                    <th>Total</th>
                                    <th>Retours</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($sale->items as $item)
                                    <tr>
                                        <td>
                                            <strong>{{ $item->product->name }}</strong>
                                            @if($item->product->code)
                                                <br><small class="text-muted">{{ $item->product->code }}</small>
                                            @endif
                                        </td>
                                        <td>{{ number_format((float)$item->unit_price, 2) }} FCFA</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td><strong>{{ number_format((float)$item->total_price, 2) }} FCFA</strong></td>
                                        <td>
                                            @php
                                                $returned = $sale->returns->where('sale_item_id', $item->id)->sum('quantity_returned');
                                            @endphp
                                            @if($returned > 0)
                                                <span class="badge bg-warning">{{ $returned }} retourné(s)</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Historique des retours --}}
            @if($sale->returns->count() > 0)
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Historique des retours</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Produit</th>
                                        <th>Quantité</th>
                                        <th>Montant remboursé</th>
                                        <th>Raison</th>
                                        <th>Traité par</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($sale->returns as $return)
                                        <tr>
                                            <td>{{ $return->created_at->format('d/m/Y H:i') }}</td>
                                            <td>{{ $return->product->name }}</td>
                                            <td>{{ (int)$return->quantity_returned }}</td>
                                            <td>{{ number_format((float)$return->refund_amount, 2) }} FCFA</td>
                                            <td>{{ $return->reason }}</td>
                                            <td>{{ $return->processedBy->name ?? 'N/A' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <div class="col-lg-4">
            {{-- Informations de la vente --}}
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Informations de la vente</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless table-sm">
                        <tr>
                            <td><strong>Date:</strong></td>
                            <td>{{ ($sale->sale_date ?? $sale->created_at)->format('d/m/Y') }} <small class="text-muted">{{ $sale->created_at->format('H:i') }}</small></td>
                        </tr>
                        <tr>
                            <td><strong>Statut:</strong></td>
                            <td><span class="badge {{ $sale->status->badgeClass() }}">{{ $sale->status->label() }}</span></td>
                        </tr>
                        <tr>
                            <td><strong>Client:</strong></td>
                            <td>
                                @if($sale->customer)
                                    {{ $sale->customer->name }}
                                    @if($sale->customer->phone)
                                        <br><small class="text-muted">{{ $sale->customer->phone }}</small>
                                    @endif
                                @else
                                    <em>Client anonyme</em>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Vendeur:</strong></td>
                            <td>{{ $sale->user->name ?? 'N/A' }}</td>
                        </tr>
                        @if($sale->notes)
                            <tr>
                                <td><strong>Notes:</strong></td>
                                <td>{{ $sale->notes }}</td>
                            </tr>
                        @endif
                    </table>
                </div>
            </div>

            {{-- Résumé financier --}}
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Résumé financier</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td>Sous-total:</td>
                            <td class="text-end">{{ number_format((float)$sale->subtotal, 2) }} FCFA</td>
                        </tr>
                        @if($sale->discount_percentage > 0)
                            <tr>
                                <td>Remise ({{ $sale->discount_percentage }}%):</td>
                                <td class="text-end text-success">
                                    -{{ number_format((float)($sale->subtotal * ($sale->discount_percentage / 100)), 2) }} FCFA
                                </td>
                            </tr>
                        @endif
                        <tr class="border-top">
                            <td><strong>Total:</strong></td>
                            <td class="text-end"><strong>{{ number_format((float)$sale->total_amount, 2) }} FCFA</strong></td>
                        </tr>
                        @php
                            $totalRefunded = $sale->returns->sum('refund_amount');
                        @endphp
                        @if($totalRefunded > 0)
                            <tr>
                                <td>Total remboursé:</td>
                                <td class="text-end text-warning">{{ number_format((float)$totalRefunded, 2) }} FCFA</td>
                            </tr>
                            <tr class="border-top">
                                <td><strong>Net encaissé:</strong></td>
                                <td class="text-end"><strong>{{ number_format((float)($sale->total_amount - $totalRefunded), 2) }} FCFA</strong></td>
                            </tr>
                        @endif
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection