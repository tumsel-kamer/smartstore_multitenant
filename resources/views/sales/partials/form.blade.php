{{-- resources/views/sales/partials/form.blade.php --}}
<div class="space-y-6">
    {{-- Client --}}
    <div>
        <label for="customer_id" class="block text-sm font-medium">Client</label>
        <select name="customer_id" id="customer_id" class="form-select w-full">
            @foreach($customers as $customer)
                <option value="{{ $customer->id }}"
                    {{ (isset($sale) && $sale->customer_id == $customer->id) ? 'selected' : '' }}>
                    {{ $customer->name }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- Produits --}}
    <div id="sale-items">
        @if(isset($sale))
            @foreach($sale->items as $item)
                <div class="sale-item">
                    <input type="text" name="products[]" value="{{ $item->product->name }}" class="form-input w-full" />
                    <input type="number" name="quantities[]" value="{{ $item->quantity }}" class="form-input w-32" />
                </div>
            @endforeach
        @else
            <div class="sale-item">
                <input type="text" name="products[]" placeholder="Produit" class="form-input w-full" />
                <input type="number" name="quantities[]" placeholder="Qté" class="form-input w-32" />
            </div>
        @endif
    </div>

    {{-- Bouton ajouter produit --}}
    <button type="button" id="add-item" class="btn btn-outline">+ Ajouter produit</button>

    {{-- Total --}}
    <div>
        <label for="total" class="block text-sm font-medium">Total</label>
        <input type="text" name="total" id="total" value="{{ $sale->total ?? '' }}" class="form-input w-full" readonly>
    </div>
</div>
