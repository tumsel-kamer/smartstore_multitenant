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

<tr class="sale-item-row" data-product-id="{{ $item['id'] }}">
    <td>
        <div class="d-flex align-items-center">
            <img src="{{ $item['image_url'] }}" alt="{{ $item['name'] }}" class="img-thumbnail me-2" style="width: 50px; height: 50px;">
            <div>
                <h6 class="mb-1">{{ $item['name'] }}</h6>
                <small class="text-muted">{{ $item['code'] }}</small>
            </div>
        </div>
    </td>
    <td>
        <input type="number" class="form-control" value="{{ $item['quantity'] }}" min="1" {{ $editable ? '' : 'readonly' }}>
    </td>
    <td>
        <span class="text-muted">{{ $item['unit_price'] }}</span>
    </td>
    <td class="text-end">
        <span class="text-muted">{{ $item['total_price'] }}</span>
    </td>
    <td>
        @if($showActions)
            <button class="btn btn-sm btn-danger" type="button" title="Supprimer cet article">
                <i class="fas fa-trash"></i>
            </button>
        @endif
    </td>
</tr>

{{-- ===================================================================== --}}

