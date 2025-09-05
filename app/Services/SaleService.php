<?php

namespace App\Services;

use App\Enums\SaleStatus;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class SaleService
{
    protected InventoryService $inventoryService;

    public function __construct(InventoryService $inventoryService)
    {
        $this->inventoryService = $inventoryService;
    }

    /**
     * Create a new sale from validated request data.
     *
     * @param array $data
     * @return Sale
     * @throws Throwable
     */
    public function createSale(array $data): Sale
    {
        return DB::transaction(function () use ($data) {
            $this->validateStock($data['items']);

            $sale = Sale::create([
                'customer_id'         => $data['customer_id'] ?? null,
                'user_id'             => Auth::id(),
                'sale_date'           => $data['sale_date'] ?? now(),
                'status'              => $data['status'] ?? SaleStatus::Completed,
                'discount_percentage' => $data['discount_percentage'] ?? 0,
                'tax_percentage'      => $data['tax_percentage'] ?? 0,
                'notes'               => $data['notes'] ?? null,
            ]);

            $this->processSaleItems($sale, $data['items']);
            $sale->calculateTotal(); // Recalculate and save totals

            Log::info("Sale #{$sale->id} created successfully by user " . Auth::id());

            return $sale;
        });
    }

    /**
     * Update an existing sale.
     *
     * @param Sale $sale
     * @param array $data
     * @return Sale
     * @throws Throwable
     */
    public function updateSale(Sale $sale, array $data): Sale
    {
        return DB::transaction(function () use ($sale, $data) {
            // 1. Restore stock from old items
            foreach ($sale->items as $item) {
                if ($item->product) {
                    $this->inventoryService->recordMovement(
                        $item->product,
                        $item->quantity,
                        'sale_update',
                        "Restock for updating sale #{$sale->id}"
                    );
                }
            }
            $sale->items()->delete();

            // 2. Validate stock for new/updated items
            $this->validateStock($data['items']);

            // 3. Update sale details
            $sale->update([
                'customer_id'         => $data['customer_id'] ?? null,
                'sale_date'           => $data['sale_date'],
                'status'              => $data['status'],
                'discount_percentage' => $data['discount_percentage'] ?? 0,
                'tax_percentage'      => $data['tax_percentage'] ?? 0,
                'notes'               => $data['notes'] ?? null,
            ]);

            // 4. Process new items and decrement stock
            $this->processSaleItems($sale, $data['items']);
            $sale->calculateTotal(); // Recalculate and save totals

            Log::info("Sale #{$sale->id} updated successfully by user " . Auth::id());

            return $sale;
        });
    }

    /**
     * Delete a sale and restore product stock.
     *
     * @param Sale $sale
     * @throws Throwable
     */
    public function deleteSale(Sale $sale): void
    {
        DB::transaction(function () use ($sale) {
            // Restore stock for each item in the sale
            foreach ($sale->items as $item) {
                if ($item->product) {
                     $this->inventoryService->recordMovement(
                        $item->product,
                        $item->quantity,
                        'sale_deleted',
                        "Stock restored from deleted sale #{$sale->id}"
                    );
                }
            }

            // Delete associated returns, items, and then the sale itself
            $sale->returns()->delete();
            $sale->items()->delete();
            $sale->delete();

            Log::info("Sale #{$sale->id} deleted successfully by user " . Auth::id());
        });
    }

    /**
     * Process and save sale items, and update stock.
     *
     * @param Sale $sale
     * @param array $itemsData
     */
    protected function processSaleItems(Sale $sale, array $itemsData): void
    {
        foreach ($itemsData as $itemData) {
            $product = Product::findOrFail($itemData['product_id']);

            $sale->items()->create([
                'product_id'  => $product->id,
                'quantity'    => $itemData['quantity'],
                'unit_price'  => $itemData['unit_price'],
                'total_price' => $itemData['unit_price'] * $itemData['quantity'],
            ]);

            // Decrement stock using the inventory service
            $this->inventoryService->recordMovement(
                $product,
                - (int) $itemData['quantity'],
                'sale',
                "Sale #{$sale->id}"
            );
        }
    }

    /**
     * Validate stock availability for a list of items.
     *
     * @param array $items
     * @throws \InvalidArgumentException
     */
    protected function validateStock(array $items): void
    {
        $productIds = array_column($items, 'product_id');
        $products = Product::whereIn('id', $productIds)->pluck('quantity', 'id');

        foreach ($items as $item) {
            $productId = $item['product_id'];
            $requestedQty = $item['quantity'];

            if (!isset($products[$productId])) {
                throw new \InvalidArgumentException("Product with ID {$productId} not found.");
            }

            if ($products[$productId] < $requestedQty) {
                throw new \InvalidArgumentException("Insufficient stock for product ID {$productId}. Requested: {$requestedQty}, Available: {$products[$productId]}.");
            }
        }
    }
}
