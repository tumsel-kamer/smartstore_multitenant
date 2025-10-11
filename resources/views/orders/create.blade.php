@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-shopping-cart mr-2"></i>
                        Nouvelle Commande
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('orders.index') }}" class="btn btn-sm btn-secondary">
                            <i class="fas fa-arrow-left"></i> Retour
                        </a>
                    </div>
                </div>

                <form action="{{ route('orders.store') }}" method="POST">
                    @csrf
                    
                    <div class="card-body">
                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show">
                                <button type="button" class="close" data-dismiss="alert">&times;</button>
                                <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
                            </div>
                        @endif

                        <!-- Informations client -->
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
                                                    {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                                {{ $customer->name }}
                                                @if($customer->phone)
                                                    - {{ $customer->phone }}
                                                @endif
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('customer_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small class="form-text text-muted">
                                        <i class="fas fa-info-circle"></i> 
                                        Vous pourrez ajouter les produits après la création
                                    </small>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="payment_method">Mode de paiement</label>
                                    <select name="payment_method" id="payment_method" 
                                            class="form-control @error('payment_method') is-invalid @enderror">
                                        <option value="">-- Sélectionner --</option>
                                        <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>
                                            Espèces
                                        </option>
                                        <option value="card" {{ old('payment_method') == 'card' ? 'selected' : '' }}>
                                            Carte bancaire
                                        </option>
                                        <option value="transfer" {{ old('payment_method') == 'transfer' ? 'selected' : '' }}>
                                            Virement
                                        </option>
                                        <option value="mobile_money" {{ old('payment_method') == 'mobile_money' ? 'selected' : '' }}>
                                            Mobile Money
                                        </option>
                                    </select>
                                    @error('payment_method')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Adresse de livraison -->
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="shipping_address">Adresse de livraison</label>
                                    <textarea name="shipping_address" id="shipping_address" 
                                              rows="2" 
                                              class="form-control @error('shipping_address') is-invalid @enderror"
                                              placeholder="Entrez l'adresse complète de livraison">{{ old('shipping_address') }}
                                    </textarea>
                                    <div class="form-text">
                                        L'adresse de livraison affectera les frais de port.    
                                    </div>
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
                                    <label for="notes">Notes (optionnel)</label>
                                    <textarea name="notes" id="notes" 
                                              rows="3" 
                                              class="form-control @error('notes') is-invalid @enderror"
                                              placeholder="Instructions spéciales, remarques...">{{ old('notes') }}</textarea>
                                    @error('notes')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i>
                            <strong>Prochaine étape :</strong> Après avoir créé la commande, 
                            vous pourrez ajouter les produits et définir les quantités.
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Créer la commande
                        </button>
                        <a href="{{ route('orders.index') }}" class="btn btn-secondary">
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