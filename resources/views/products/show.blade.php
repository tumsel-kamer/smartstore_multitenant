@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Détails du Produit</h1>
        <div>
            <a href="{{ route('products.edit', $product) }}" class="btn btn-warning">
                <i class="fas fa-edit me-2"></i>Modifier
            </a>
            <a href="{{ route('products.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Retour à la liste
            </a>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h3 class="card-title">{{ $product->name }}</h3>
                    <p class="text-muted">SKU: {{ $product->sku }}</p>
                    <hr>
                    <p><strong>Description:</strong></p>
                    <p>{{ $product->description ?: 'N/A' }}</p>

                    <div class="mt-4">
                        <h5>Actions WhatsApp</h5>
                        <div class="d-flex gap-2">
                            <a href="{{ App\Helpers\WhatsAppHelper::contactLink(config('app.store_phone'), 'Bonjour, je suis intéressé par le produit : ' . $product->name . ' (SKU: ' . $product->sku . ')') }}" target="_blank" class="btn btn-success">
                                <i class="fab fa-whatsapp me-2"></i>Contacter via WhatsApp
                            </a>
                            <a href="{{ App\Helpers\WhatsAppHelper::shareLink('Découvrez ce produit sur SmartStore : ' . $product->name, route('products.show', $product)) }}" target="_blank" class="btn btn-info text-white">
                                <i class="fab fa-whatsapp me-2"></i>Partager sur WhatsApp
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <strong>Prix</strong>
                            <span class="badge bg-success rounded-pill fs-6">{{ format_currency($product->price) }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <strong>Quantité en stock</strong>
                            <span class="badge bg-info rounded-pill fs-6">{{ $product->quantity }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <strong>Catégorie</strong>
                            @if($product->category)
                                <a href="{{ route('categories.show', $product->category->id) }}" class="text-decoration-none">
                                    <span class="badge bg-primary">{{ $product->category?->name ?? 'N/A' }}</span>
                                </a>
                            @else
                                <span class="text-muted">Non classé</span>
                            @endif
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <strong>Date d'entrée en stock</strong>
                            <span>{{ $product->stock_entry_date ? \Carbon\Carbon::parse($product->stock_entry_date)->format('d/m/Y') : 'N/A' }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <strong>Créé le</strong>
                            <span>{{ $product->created_at->format('d/m/Y H:i') }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <strong>Mis à jour le</strong>
                            <span>{{ $product->updated_at->format('d/m/Y H:i') }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions Card -->
    <div class="card shadow-sm mt-4">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-bolt me-2"></i>Actions Rapides</h5>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form action="{{ route('products.sell', $product) }}" method="POST">
                @csrf
                <div class="row align-items-end g-3">
                    <div class="col-md-4">
                        <label for="quantity_sold" class="form-label fw-bold">Quantité à Vendre</label>
                        <input type="number" name="quantity_sold" id="quantity_sold" class="form-control @error('quantity_sold') is-invalid @enderror" value="1" min="1" max="{{ $product->quantity }}" required>
                        @error('quantity_sold') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-5">
                        <label for="sale_reason" class="form-label">Raison/Référence (Optionnel)</label>
                        <input type="text" name="sale_reason" id="sale_reason" class="form-control @error('sale_reason') is-invalid @enderror" placeholder="Ex: Vente client, Facture #123">
                        @error('sale_reason') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-success w-100" @if($product->quantity <= 0) disabled @endif>
                            <i class="fas fa-dollar-sign me-2"></i>Enregistrer la Vente
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm mt-4">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-history me-2"></i>Historique des Mouvements de Stock</h5>
        </div>
        <div class="card-body p-0">
            @if($product->inventoryMovements->isNotEmpty())
                <div class="table-responsive">
                    <table class="table table-striped table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Date</th>
                                <th>Type</th>
                                <th>Variation</th>
                                <th>Stock Avant</th>
                                <th>Stock Après</th>
                                <th>Raison</th>
                                <th>Utilisateur</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($product->inventoryMovements as $movement)
                                <tr>
                                    <td class="ps-4">{{ $movement->created_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <span class="badge bg-{{ $movement->quantity_change > 0 ? 'success' : 'danger' }}">
                                            {{ str_replace('_', ' ', $movement->type) }}
                                        </span>
                                    </td>
                                    <td class="fw-bold {{ $movement->quantity_change > 0 ? 'text-success' : 'text-danger' }}">
                                        {{ $movement->quantity_change > 0 ? '+' : '' }}{{ $movement->quantity_change }}
                                    </td>
                                    <td>{{ $movement->quantity_before }}</td>
                                    <td>{{ $movement->quantity_after }}</td>
                                    <td>{{ $movement->reason ?? 'N/A' }}</td>
                                    <td>{{ $movement->user?->name ?? 'Système' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center p-4 text-muted">Aucun mouvement de stock enregistré pour ce produit.</div>
            @endif
        </div>
    </div>
</div>
@endsection
