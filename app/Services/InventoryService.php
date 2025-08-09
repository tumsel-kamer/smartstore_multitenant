<?php

namespace App\Services;

use App\Models\Product;
use App\Models\InventoryMovement;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Throwable;

class InventoryService
{
    /**
     * Records an inventory movement and updates the product's quantity.
     *
     * This method ensures that the product's stock level and the movement log
     * are always in sync by using a database transaction.
     *
     * @throws Throwable
     */
    public function recordMovement(Product $product, int $quantityChange, string $type, ?string $reason = null, ?int $userId = null): InventoryMovement
    {
        return DB::transaction(function () use ($product, $quantityChange, $type, $reason, $userId) {
            $quantityBefore = $product->quantity;
            $quantityAfter = $quantityBefore + $quantityChange;

            // Update the product's quantity first
            $product->quantity = $quantityAfter;
            $product->save();

            // Then, create the immutable movement record
            return InventoryMovement::create([
                'product_id'      => $product->id,
                'type'            => $type,
                'quantity_change' => $quantityChange,
                'quantity_before' => $quantityBefore,
                'quantity_after'  => $quantityAfter,
                'reason'          => $reason,
                'user_id'         => $userId ?? Auth::id(),
            ]);
        });
    }

    /**
     * Records multiple inventory movements and updates product quantities within a single transaction.
     *
     * @param array $adjustments Array of adjustment data.
     * Each item should contain 'product_id', 'quantity_change', 'type', and optionally 'reason'.
     * @param int|null $userId The ID of the user performing the action.
     * @throws Throwable
     */
    public function recordBulkMovements(array $adjustments, ?int $userId = null): void
    {
        DB::transaction(function () use ($adjustments, $userId) {
            $productIds = array_column($adjustments, 'product_id');
            // Lock the products to prevent race conditions during the update
            $products = Product::whereIn('id', $productIds)->lockForUpdate()->get()->keyBy('id');

            foreach ($adjustments as $adjustment) {
                $product = $products->get($adjustment['product_id']);

                if (!$product) {
                    // This case should be caught by validation, but as a safeguard:
                    throw new \RuntimeException("Product with ID {$adjustment['product_id']} not found during transaction.");
                }

                $quantityChange = (int) $adjustment['quantity_change'];
                $quantityBefore = $product->quantity;
                $quantityAfter = $quantityBefore + $quantityChange;

                // Update product quantity and save
                $product->quantity = $quantityAfter;
                $product->save();

                // Create the immutable movement record using the existing single-movement logic
                $this->recordMovement($product, $quantityChange, $adjustment['type'], $adjustment['reason'] ?? null, $userId);
            }
        });
    }
}