@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-edit mr-2"></i>
                        Modifier la commande #{{ $order->order_number }}
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-info">
                            <i class="fas fa-eye"></i> Voir
                        </a>
                        <a href="{{ route('orders.index') }}" class="btn btn-sm btn-secondary">
                            <i class="fas fa-arrow-left"></i> Retour
                        </a>
                    </div>
                </div>

                <form action="{{ route('orders.update', $order) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="card-body">
                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show">
                                <button type="button" class="close" data-dismiss="alert">&times;</button>
                                <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
                            </div>
                        @endif

                        <!-- Informations de base -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="customer_id">
                                        Client <span class="text-danger">*</span>
                                    </label>
                                    <select name="customer_id" id="customer_id" 
                                            class="form-control @error('customer_id') is-invalid @enderror" 
                                            required>
                                        <option value="">-- Sélectionner un client --</option>
                                        @foreach($customers as $customer)
                                            <option value="{{ $customer->id }}" 
                                                    {{ old('customer_id', $order->customer_id) == $customer->id ? 'selected' : '' }}>
                                                {{ $customer->name }}
                                                @if($customer->phone) - {{ $customer->phone }} @endif
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('customer_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="payment_method">Mode de paiement</label>
                                    <select name="payment_method" id="payment_method" 
                                            class="form-control @error('payment_method') is-invalid @enderror">
                                        <option value="">-- Sélectionner --</option>
                                        <option value="cash" {{ old('payment_method', $order->payment_method) == 'cash' ? 'selected' : '' }}>
                                            Espèces
                                        </option>
                                        <option value="card" {{ old('payment_method', $order->payment_method) == 'card' ? 'selected' : '' }}>
                                            Carte bancaire
                                        </option>
                                        <option value="transfer" {{ old('payment_method', $order->payment_method) == 'transfer' ? 'selected' : '' }}>
                                            Virement
                                        </option>
                                        <option value="mobile_money" {{ old('payment_method', $order->payment_method) == 'mobile_money' ? 'selected' : '' }}>
                                            Mobile Money
                                        </option>
                                    </select>
                                    @error('payment_method')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Statut de paiement -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="payment_status">
                                        Statut de paiement <span class="text-danger">*</span>
                                    </label>
                                    <select name="payment_status" id="payment_status" 
                                            class="form-control @error('payment_status') is-invalid @enderror" 
                                            required>
                                        <option value="pending" {{ old('payment_status', $order->payment_status) == 'pending' ? 'selected' : '' }}>
                                            En attente
                                        </option>
                                        <option value="partial" {{ old('payment_status', $order->payment_status) == 'partial' ? 'selected' : '' }}>
                                            Partiel
                                        </option>
                                        <option value="paid" {{ old('payment_status', $order->payment_status) == 'paid' ? 'selected' : '' }}>
                                            Payé
                                        </option>
                                        <option value="refunded" {{ old('payment_status', $order->payment_status) == 'refunded' ? 'selected' : '' }}>
                                            Remboursé
                                        </option>
                                    </select>
                                    @error('payment_status')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="shipping_cost">Frais de livraison</label>
                                    <div class="input-group">
                                        <input type="number" 
                                               name="shipping_cost" 
                                               id="shipping_cost" 
                                               class="form-control @error('shipping_cost') is-invalid @enderror"
                                               value="{{ old('shipping_cost', $order->shipping_cost ?? 0) }}"
                                               min="0"
                                               step="0.01">
                                        <div class="input-group-append">
                                            <span class="input-group-text">FCFA</span>
                                        </div>
                                        @error('shipping_cost')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Adresse de livraison -->
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="shipping_address">Adresse de livraison</label>
                                    <textarea name="shipping_address" 
                                              id="shipping_address" 
                                              rows="2" 
                                              class="form-control @error('shipping_address') is-invalid @enderror"
                                              placeholder="Entrez l'adresse complète de livraison">{{ old('shipping_address', $order->shipping_address) }}</textarea>
                                    @error('shipping_address')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Notes -->
                        <div class="row">
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="notes">Notes</label>
                                    <textarea name="notes" 
                                              id="notes" 
                                              rows="3" 
                                              class="form-control @error('notes') is-invalid @enderror"
                                              placeholder="Instructions spéciales, remarques...">{{ old('notes', $order->notes) }}</textarea>
                                    @error('notes')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Articles de la commande (lecture seule) -->
                        @if($order->items && $order->items->count() > 0)
                            <div class="row mt-3">
                                <div class="col-12">
                                    <h5>Articles de la commande</h5>
                                    <div class="table-responsive">
                                        <table class="table table-sm table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Produit</th>
                                                    <th class="text-right">Quantité</th>
                                                    <th class="text-right">Prix unitaire</th>
                                                    <th class="text-right">Total</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($order->items as $item)
                                                    <tr>
                                                        <td>{{ $item->product->name ?? 'Produit supprimé' }}</td>
                                                        <td class="text-right">{{ $item->quantity }}</td>
                                                        <td class="text-right">{{ number_format($item->unit_price, 0, ',', ' ') }} FCFA</td>
                                                        <td class="text-right">{{ number_format($item->total_price, 0, ',', ' ') }} FCFA</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <th colspan="3" class="text-right">Total</th>
                                                    <th class="text-right">{{ number_format($order->total_amount, 0, ',', ' ') }} FCFA</th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                    <p class="text-muted">
                                        <i class="fas fa-info-circle"></i> 
                                        Pour modifier les articles, veuillez contacter l'administrateur.
                                    </p>
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Enregistrer les modifications
                        </button>
                        <a href="{{ route('orders.show', $order) }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Initialiser Select2 si disponible
    if ($.fn.select2) {
        $('#customer_id').select2({
            theme: 'bootstrap4',
            placeholder: '-- Sélectionner un client --',
            allowClear: true
        });
    }
});
</script>
@endpush