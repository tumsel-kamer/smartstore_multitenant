{{-- resources/views/sales/partials/form.blade.php --}}
<div class="row">
    <div class="col-md-12">
        {{-- Client Selection --}}
        <div class="mb-4">
            <label for="customer_id" class="form-label">Client *</label>
            <select name="customer_id" id="customer_id" class="form-select" required>
                <option value="">Sélectionner un client</option>
                @foreach($customers as $customer)
                    <option value="{{ $customer->id }}"
                        {{ (isset($sale) && $sale->customer_id == $customer->id) ? 'selected' : '' }}>
                        {{ $customer->name }}
                    </option>
                @endforeach
            </select>
            @error('customer_id')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>

        {{-- Sale Date --}}
        <div class="mb-4">
            <label for="sale_date" class="form-label">Date de vente</label>
            <input type="date" 
                   name="sale_date" 
                   id="sale_date" 
                   class="form-control"
                   value="{{ isset($sale) ? $sale->sale_date->format('Y-m-d') : date('Y-m-d') }}">
        </div>

        {{-- Sale Items Section --}}
        <div class="mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Articles de vente</h5>
                <button type="button" class="btn btn-success btn-sm" id="add-sale-item">
                    <i class="bi bi-plus-circle"></i> Ajouter un article
                </button>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered" id="sale-items-table">
                    <thead class="table-light">
                        <tr>
                            <th>Produit</th>
                            <th width="120">Prix unitaire</th>
                            <th width="120">Prix de vente</th>
                            <th width="120">Quantité</th>
                            <th width="100">Remise (%)</th>
                            <th width="100">Stock</th>
                            <th width="120">Total</th>
                            <th width="120">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="sale-items-tbody">
                        @if(isset($sale) && $sale->items->count() > 0)
                            @foreach($sale->items as $index => $saleItem)
                                @include('sales.partials.sale-item-row', [
                                    'item' => [
                                        'id' => $saleItem->product_id,
                                        'product_id' => $saleItem->product_id,
                                        'product_name' => $saleItem->product->name,
                                        'product_code' => $saleItem->product->code,
                                        'unit_price' => $saleItem->product->selling_price ?? $saleItem->product->unit_price,
                                        'sale_price' => $saleItem->unit_price,
                                        'quantity' => $saleItem->quantity,
                                        'discount' => $saleItem->discount ?? 0,
                                        'stock_quantity' => $saleItem->product->stock_quantity ?? $saleItem->product->quantity
                                    ],
                                    'index' => $index,
                                    'editable' => true,
                                    'showActions' => true
                                ])
                            @endforeach
                        @else
                            {{-- Empty row for new sale --}}
                            @include('sales.partials.sale-item-row', [
                                'item' => [],
                                'index' => 0,
                                'editable' => true,
                                'showActions' => true
                            ])
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Notes --}}
        <div class="mb-4">
            <label for="notes" class="form-label">Notes</label>
            <textarea name="notes" 
                      id="notes" 
                      class="form-control" 
                      rows="3"
                      placeholder="Notes sur la vente...">{{ isset($sale) ? $sale->notes : '' }}</textarea>
        </div>

        {{-- Sale Summary --}}
        <div class="row">
            <div class="col-md-6 offset-md-6">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Sous-total:</span>
                            <span id="subtotal-display">0 FCFA</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Remise totale:</span>
                            <span id="discount-display">0 FCFA</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between fw-bold">
                            <span>Total:</span>
                            <span id="grand-total-display">0 FCFA</span>
                        </div>
                        <input type="hidden" name="total_amount" id="total-input">
                        <input type="hidden" name="subtotal" id="subtotal-input">
                        <input type="hidden" name="discount_amount" id="discount-input">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Pass products data to JavaScript --}}
@php
        $productsData = $products->map(function($product) {
            return [
                'id' => $product->id,
                'name' => $product->name,
                'code' => $product->code,
                'barcode' => $product->barcode,
                'selling_price' => $product->selling_price ?? $product->unit_price,
                'unit_price' => $product->unit_price ?? $product->selling_price,
                'stock_quantity' => $product->stock_quantity ?? $product->quantity,
                'quantity' => $product->quantity ?? $product->stock_quantity
            ];
        });
    @endphp
<script>
    window.productsData = @json($productsData);
</script>

@push('scripts')
<script src="{{ asset('js/sales/sale-item-manager.js') }}"></script>
@endpush