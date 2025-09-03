{{-- resources/views/sales/partials/sale-item-row.blade.php --}}
<tr class="sale-item-row" data-index="{{ $index }}">
    <td>
        <select name="items[{{ $index }}][product_id]" class="form-select product-select" data-index="{{ $index }}" {{ $editable ? '' : 'disabled' }}>
            <option value="">Sélectionner un produit</option>
            @foreach($products as $product)
                <option value="{{ $product->id }}" 
                        data-price="{{ $product->selling_price ?? $product->unit_price }}" 
                        data-stock="{{ $product->stock_quantity ?? $product->quantity }}"
                        {{ isset($item['product_id']) && $item['product_id'] == $product->id ? 'selected' : '' }}>
                    {{ $product->name }} ({{ $product->code ?? '' }})
                </option>
            @endforeach
        </select>
        @if(isset($item['product_name']))
            <small class="text-muted">{{ $item['product_name'] }}</small>
        @endif
    </td>
    <td>
        <input type="number" 
               name="items[{{ $index }}][unit_price]" 
               class="form-control unit-price" 
               step="0.01" 
               min="0" 
               readonly 
               value="{{ $item['unit_price'] ?? 0 }}" 
               data-index="{{ $index }}">
    </td>
    <td>
        <input type="number" 
               name="items[{{ $index }}][sale_price]" 
               class="form-control sale-price" 
               step="0.01" 
               min="0" 
               value="{{ $item['sale_price'] ?? $item['unit_price'] ?? 0 }}" 
               data-index="{{ $index }}"
               {{ $editable ? '' : 'readonly' }}>
    </td>
    <td>
        @if($editable)
            <div class="input-group">
                <button type="button" class="btn btn-outline-secondary btn-sm qty-decrease" data-index="{{ $index }}">
                    <i class="bi bi-dash"></i>
                </button>
                <input type="number" 
                       name="items[{{ $index }}][quantity]" 
                       class="form-control quantity text-center" 
                       min="1" 
                       value="{{ $item['quantity'] ?? 1 }}" 
                       data-index="{{ $index }}">
                <button type="button" class="btn btn-outline-secondary btn-sm qty-increase" data-index="{{ $index }}">
                    <i class="bi bi-plus"></i>
                </button>
            </div>
        @else
            <input type="number" 
                   name="items[{{ $index }}][quantity]" 
                   class="form-control quantity text-center" 
                   value="{{ $item['quantity'] ?? 1 }}" 
                   readonly>
        @endif
    </td>
    <td>
        <input type="number" 
               name="items[{{ $index }}][discount]" 
               class="form-control discount" 
               step="0.01" 
               min="0" 
               max="100" 
               value="{{ $item['discount'] ?? 0 }}" 
               data-index="{{ $index }}"
               {{ $editable ? '' : 'readonly' }}>
    </td>
    <td>
        @if(isset($item['stock_quantity']))
            <span class="badge {{ $item['stock_quantity'] > 10 ? 'bg-success' : ($item['stock_quantity'] > 0 ? 'bg-warning' : 'bg-danger') }}">
                {{ $item['stock_quantity'] }}
            </span>
        @else
            <span class="badge bg-info">-</span>
        @endif
    </td>
    <td>
        @php
            $quantity = (int) ($item['quantity'] ?? 1);
            $salePrice = (float) ($item['sale_price'] ?? $item['unit_price'] ?? 0);
            $discount = (float) ($item['discount'] ?? 0);
            $subtotal = $salePrice * $quantity;
            $discountAmount = $subtotal * ($discount / 100);
            $total = $subtotal - $discountAmount;
        @endphp
        <span class="total-amount fw-bold" data-total="{{ number_format($total, 2, '.', '') }}">
            {{ number_format($total, 0) }} FCFA
        </span>
        @if($discount > 0)
            <small class="text-muted d-block">
                <del>{{ number_format($subtotal, 0) }} FCFA</del>
            </small>
        @endif
    </td>
    <td>
        @if($showActions ?? true)
            <div class="btn-group btn-group-sm">
                @if($editable)
                    <button type="button" class="btn btn-outline-success apply-margin" data-index="{{ $index }}" title="Appliquer marge standard">
                        <i class="bi bi-percent"></i>
                    </button>
                    <button type="button" class="btn btn-outline-info duplicate-item" data-index="{{ $index }}" title="Dupliquer">
                        <i class="bi bi-files"></i>
                    </button>
                    <button type="button" class="btn btn-outline-danger remove-item" data-index="{{ $index }}" title="Supprimer">
                        <i class="bi bi-trash"></i>
                    </button>
                @endif
            </div>
        @endif
    </td>
</tr>