{{-- =====================================================================
resources/views/components/sale-item-row.blade.php
Composant pour une ligne d'article de vente
===================================================================== --}}

@props([
    'item',
    'index' => 0,
    'editable' => true,
    'showActions' => true
])

<tr class="sale-item-row" data-product-id="{{ $item['id'] }}" data-index="{{ $index }}">
    <!-- Product Selection/Display -->
    <td class="align-middle">
        <div class="d-flex align-items-center">
            @if($editable)
                <select class="form-select product-select" name="items[{{ $index }}][product_id]" data-index="{{ $index }}">
                    <option value="">Sélectionner un produit</option>
                    @foreach($products ?? [] as $product)
                        <option value="{{ $product->id }}" 
                                data-price="{{ $product->price }}"
                                data-selling-price="{{ $product->selling_price }}"
                                data-unit-price="{{ $product->unit_price }}"
                                data-stock="{{ $product->stock_quantity }}"
                                data-code="{{ $product->code }}"
                                {{ ($item['product_id'] ?? '') == $product->id ? 'selected' : '' }}>
                            {{ $product->name }} ({{ $product->code }})
                        </option>
                    @endforeach
                </select>
            @else
                <div class="fw-medium">{{ $item['product_name'] ?? 'N/A' }}</div>
                <small class="text-muted d-block">Code: {{ $item['product_code'] ?? 'N/A' }}</small>
            @endif
        </div>
    </td>

    <!-- Unit Price (Base) -->
    <td class="align-middle">
        @if($editable)
            <div class="input-group input-group-sm">
                <span class="input-group-text">€</span>
                <input type="number" 
                       class="form-control unit-price" 
                       name="items[{{ $index }}][unit_price]" 
                       value="{{ $item['unit_price'] ?? 0 }}"
                       step="0.01" 
                       min="0"
                       data-index="{{ $index }}"
                       readonly>
            </div>
            <small class="text-muted">Prix de base</small>
        @else
            <div>
                <span class="fw-medium">{{ number_format($item['unit_price'] ?? 0, 2) }}€</span>
                <small class="text-muted d-block">Prix de base</small>
            </div>
        @endif
    </td>

    <!-- Sale Price (Modifiable) -->
    <td class="align-middle">
        @if($editable)
            <div class="input-group input-group-sm">
                <span class="input-group-text">€</span>
                <input type="number" 
                       class="form-control sale-price" 
                       name="items[{{ $index }}][sale_price]" 
                       value="{{ $item['sale_price'] ?? $item['unit_price'] ?? 0 }}"
                       step="0.01" 
                       min="0"
                       data-index="{{ $index }}">
            </div>
            <small class="text-muted">Prix de vente</small>
        @else
            <div>
                <span class="fw-medium text-primary">{{ number_format($item['sale_price'] ?? $item['unit_price'] ?? 0, 2) }}€</span>
                <small class="text-muted d-block">Prix de vente</small>
            </div>
        @endif
    </td>

    <!-- Quantity -->
    <td class="align-middle">
        @if($editable)
            <div class="input-group input-group-sm" style="width: 120px;">
                <button type="button" class="btn btn-outline-secondary qty-decrease" data-index="{{ $index }}">
                    <i class="bi bi-dash"></i>
                </button>
                <input type="number" 
                       class="form-control text-center quantity" 
                       name="items[{{ $index }}][quantity]" 
                       value="{{ $item['quantity'] ?? 1 }}"
                       min="1"
                       data-index="{{ $index }}">
                <button type="button" class="btn btn-outline-secondary qty-increase" data-index="{{ $index }}">
                    <i class="bi bi-plus"></i>
                </button>
            </div>
        @else
            <span class="badge bg-primary">{{ $item['quantity'] ?? 0 }}</span>
        @endif
    </td>

    <!-- Discount -->
    <td class="align-middle">
        @if($editable)
            <div class="input-group input-group-sm">
                <input type="number" 
                       class="form-control discount" 
                       name="items[{{ $index }}][discount]" 
                       value="{{ $item['discount'] ?? 0 }}"
                       step="0.01" 
                       min="0" 
                       max="100"
                       data-index="{{ $index }}">
                <span class="input-group-text">%</span>
            </div>
        @else
            @if(($item['discount'] ?? 0) > 0)
                <span class="text-success">-{{ number_format($item['discount'], 2) }}%</span>
            @else
                <span class="text-muted">-</span>
            @endif
        @endif
    </td>

    <!-- Stock Status -->
    <td class="align-middle">
        @php
            $stock = $item['stock_quantity'] ?? 0;
            $quantity = $item['quantity'] ?? 0;
            $isLowStock = $stock < $quantity;
        @endphp
        
        @if($isLowStock && $editable)
            <span class="badge bg-warning text-dark">
                <i class="bi bi-exclamation-triangle"></i> Stock faible ({{ $stock }})
            </span>
        @else
            <span class="badge {{ $stock > 10 ? 'bg-success' : ($stock > 0 ? 'bg-warning text-dark' : 'bg-danger') }}">
                {{ $stock }} en stock
            </span>
        @endif
    </td>

    <!-- Total -->
    <td class="align-middle">
        @php
            $salePrice = $item['sale_price'] ?? $item['unit_price'] ?? 0;
            $quantity = $item['quantity'] ?? 0;
            $discount = $item['discount'] ?? 0;
            $subtotal = $salePrice * $quantity;
            $discountAmount = $subtotal * ($discount / 100);
            $total = $subtotal - $discountAmount;
        @endphp
        
        <div class="text-end">
            @if($discount > 0)
                <small class="text-muted text-decoration-line-through d-block">{{ number_format($subtotal, 2) }}€</small>
            @endif
            <span class="fw-bold total-amount" data-total="{{ $total }}">{{ number_format($total, 2) }}€</span>
            
            @if($editable && isset($item['unit_price']) && $salePrice != $item['unit_price'])
                @php
                    $margin = (($salePrice - $item['unit_price']) / $salePrice) * 100;
                @endphp
                <small class="d-block {{ $margin >= 0 ? 'text-success' : 'text-danger' }}">
                    Marge: {{ number_format($margin, 1) }}%
                </small>
            @endif
        </div>
    </td>

    <!-- Actions -->
    @if($showActions && $editable)
    <td class="align-middle">
        <div class="btn-group btn-group-sm">
            <button type="button" 
                    class="btn btn-outline-success apply-margin" 
                    data-index="{{ $index }}"
                    title="Appliquer marge standard">
                <i class="bi bi-percent"></i>
            </button>
            <button type="button" 
                    class="btn btn-outline-primary duplicate-item" 
                    data-index="{{ $index }}"
                    title="Dupliquer">
                <i class="bi bi-copy"></i>
            </button>
            <button type="button" 
                    class="btn btn-outline-danger remove-item" 
                    data-index="{{ $index }}"
                    title="Supprimer">
                <i class="bi bi-trash"></i>
            </button>
        </div>
    </td>
    @endif
</tr>

@push('scripts')
<script src="{{ asset('js/sales/sale-item-row.js') }}"></script>
@endpush