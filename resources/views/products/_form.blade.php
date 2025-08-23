@csrf
<div class="row">
    <div class="col-md-6 mb-3">
        <label for="name" class="form-label">Nom du Produit</label>
        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $product->name ?? '') }}" required>
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label for="code" class="form-label">CODE (Unité de gestion de stock)</label>
        <input type="text" class="form-control @error('code') is-invalid @enderror" id="code" name="code" value="{{ old('code', $product->code ?? '') }}" required>
        @error('code')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
<div class="mb-3">
    <label for="description" class="form-label">Description</label>
    <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description', $product->description ?? '') }}</textarea>
    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<div class="row">
    <div class="col-md-6 mb-3">
        <label for="price" class="form-label">Prix (FCFA)</label>
        <input type="number" step="0.01" class="form-control @error('price') is-invalid @enderror" id="price" name="price" value="{{ old('price', $product->price ?? '') }}" required>
        @error('price')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-4 mb-3">
        <label for="selling_price" class="form-label">Prix de vente (FCFA) *</label>
        <input type="number" step="0.01" class="form-control @error('selling_price') is-invalid @enderror" id="selling_price" name="selling_price" value="{{ old('selling_price', $product->selling_price ?? '') }}" required>
        @error('selling_price')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <small class="form-text text-muted">Prix utilisé lors des ventes</small>
    </div>
    <div class="col-md-6 mb-3">
        <label for="quantity" class="form-label">Quantité en Stock</label>
        <input type="number" class="form-control @error('quantity') is-invalid @enderror" id="quantity" name="quantity" value="{{ old('quantity', $product->quantity ?? '') }}" required>
        @error('quantity')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
<!-- Calculateur automatique de marge -->
<div class="row">
    <div class="col-md-6 mb-3">
        <div class="card border-info">
            <div class="card-body py-2">
                <small class="text-info">
                    <i class="fas fa-calculator me-1"></i>
                    <strong>Marge bénéficiaire :</strong> <span id="profit_margin">-</span>
                </small>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-3">
        <button type="button" class="btn btn-outline-info btn-sm" onclick="calculateSuggestedPrice()">
            <i class="fas fa-magic me-1"></i>Prix suggéré (+30%)
        </button>
    </div>
</div>
<div class="row">
    <div class="col-md-6 mb-3">
        <label for="stock_entry_date" class="form-label">Date d'entrée en stock</label>
        <input type="date" class="form-control @error('stock_entry_date') is-invalid @enderror" id="stock_entry_date" name="stock_entry_date" value="{{ old('stock_entry_date', isset($product) && $product->stock_entry_date ? $product->stock_entry_date->format('Y-m-d') : '') }}">
        @error('stock_entry_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label for="category_id" class="form-label">Catégorie</label>
        <select class="form-select @error('category_id') is-invalid @enderror" id="category_id" name="category_id" required>
            <option value="" disabled {{ old('category_id', $product->category_id ?? request('category')) ? '' : 'selected' }}>Choisir une catégorie...</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ old('category_id', $product->category_id ?? request('category')) == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
<div class="row">
    <div class="col-md-6 mb-3">
        <label for="status" class="form-label">Statut</label>
        <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
            <option value="active" {{ old('status', $product->status ?? 'active') == 'active' ? 'selected' : '' }}>Actif</option>
            <option value="inactive" {{ old('status', $product->status ?? '') == 'inactive' ? 'selected' : '' }}>Inactif</option>
        </select>
        @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<!-- Champ caché pour l'action -->
<input type="hidden" name="action" id="action" value="">

<div class="d-flex justify-content-end">
    <a href="{{ route('products.index') }}" class="btn btn-secondary me-2">
        <i class="fas fa-times me-2"></i>Annuler
    </a>
    
    @if(isset($product))
        <!-- Mode édition -->
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save me-2"></i>Mettre à jour
        </button>
    @else
        <!-- Mode création - boutons avec choix d'action -->
        <button type="submit" class="btn btn-success me-2" onclick="setAction('add_another')">
            <i class="fas fa-plus me-2"></i>Enregistrer et Ajouter un autre
        </button>
        <button type="submit" class="btn btn-primary" onclick="setAction('save_and_list')">
            <i class="fas fa-save me-2"></i>Enregistrer et Terminer
        </button>
    @endif
</div>

@push('scripts')
<script>
function setAction(action) {
    document.getElementById('action').value = action;
}
</script>
@endpush