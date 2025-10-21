{{-- resources/views/stores/_form.blade.php --}}

<div class="row">
    <!-- Informations de base -->
    <div class="col-md-6">
        <div class="mb-3">
            <label for="name" class="form-label">Nom de la boutique <span class="text-danger">*</span></label>
            <input type="text" 
                   class="form-control @error('name') is-invalid @enderror" 
                   id="name" 
                   name="name" 
                   value="{{ old('name', $store->name ?? '') }}" 
                   required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-md-6">
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" 
                   class="form-control @error('email') is-invalid @enderror" 
                   id="email" 
                   name="email" 
                   value="{{ old('email', $store->email ?? '') }}">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="mb-3">
            <label for="phone" class="form-label">Téléphone</label>
            <input type="text" 
                   class="form-control @error('phone') is-invalid @enderror" 
                   id="phone" 
                   name="phone" 
                   value="{{ old('phone', $store->phone ?? '') }}">
            @error('phone')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-md-6">
        <div class="mb-3">
            <label for="logo" class="form-label">Logo</label>
            <input type="file" 
                   class="form-control @error('logo') is-invalid @enderror" 
                   id="logo" 
                   name="logo"
                   accept="image/jpeg,image/png,image/jpg,image/svg+xml">
            @error('logo')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            @if(isset($store) && $store->logo)
                <div class="mt-2">
                    <img src="{{ asset('storage/' . $store->logo) }}" 
                         alt="Logo actuel" 
                         class="img-thumbnail"
                         style="max-height: 100px;">
                </div>
            @endif
        </div>
    </div>
</div>

<div class="mb-3">
    <label for="address" class="form-label">Adresse</label>
    <textarea class="form-control @error('address') is-invalid @enderror" 
              id="address" 
              name="address" 
              rows="2">{{ old('address', $store->address ?? '') }}</textarea>
    @error('address')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<!-- Paramètres de devise et taxes -->
<div class="row">
    <div class="col-md-4">
        <div class="mb-3">
            <label for="currency" class="form-label">Devise <span class="text-danger">*</span></label>
            <input type="text" 
                   class="form-control @error('currency') is-invalid @enderror" 
                   id="currency" 
                   name="currency" 
                   value="{{ old('currency', $store->currency ?? 'XAF') }}" 
                   required>
            @error('currency')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-md-4">
        <div class="mb-3">
            <label for="currency_symbol" class="form-label">Symbole <span class="text-danger">*</span></label>
            <input type="text" 
                   class="form-control @error('currency_symbol') is-invalid @enderror" 
                   id="currency_symbol" 
                   name="currency_symbol" 
                   value="{{ old('currency_symbol', $store->currency_symbol ?? 'FCFA') }}" 
                   required>
            @error('currency_symbol')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-md-4">
        <div class="mb-3">
            <label for="tax_rate" class="form-label">Taux de TVA (%) <span class="text-danger">*</span></label>
            <input type="number" 
                   class="form-control @error('tax_rate') is-invalid @enderror" 
                   id="tax_rate" 
                   name="tax_rate" 
                   step="0.01"
                   min="0"
                   max="100"
                   value="{{ old('tax_rate', $store->tax_rate ?? 19.25) }}" 
                   required>
            @error('tax_rate')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

<!-- Paramètres avancés -->
<div class="row">
    <div class="col-md-6">
        <div class="mb-3">
            <label for="timezone" class="form-label">Fuseau horaire <span class="text-danger">*</span></label>
            <select class="form-select @error('timezone') is-invalid @enderror" 
                    id="timezone" 
                    name="timezone" 
                    required>
                <option value="Africa/Douala" {{ old('timezone', $store->timezone ?? 'Africa/Douala') == 'Africa/Douala' ? 'selected' : '' }}>Africa/Douala</option>
                <option value="Africa/Yaounde" {{ old('timezone', $store->timezone ?? '') == 'Africa/Yaounde' ? 'selected' : '' }}>Africa/Yaounde</option>
                <option value="UTC" {{ old('timezone', $store->timezone ?? '') == 'UTC' ? 'selected' : '' }}>UTC</option>
            </select>
            @error('timezone')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-md-6">
        <div class="mb-3">
            <label for="is_active" class="form-label">Statut</label>
            <div class="form-check form-switch">
                <input class="form-check-input" 
                       type="checkbox" 
                       id="is_active" 
                       name="is_active" 
                       value="1"
                       {{ old('is_active', $store->is_active ?? true) ? 'checked' : '' }