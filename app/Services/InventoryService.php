<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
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
            // Re-fetch and lock the product row for update to prevent race conditions
            $product = Product::where('id', $product->id)->lockForUpdate()->firstOrFail();

            $quantityBefore = $product->quantity;
            $quantityAfter = $quantityBefore + $quantityChange;

            if ($quantityChange < 0 && $quantityAfter < 0) {
                // Or handle this based on business logic, e.g., allow backorders by checking a product setting.
                throw new \InvalidArgumentException('Insufficient stock for product: ' . $product->name);
            }

            // Update the product's quantity first
            $product->quantity = $quantityAfter;
            $product->save();

            // Then, create the immutable movement record
            $movement = InventoryMovement::create([
                'product_id'      => $product->id,
                'type'            => $type,
                'quantity_change' => $quantityChange,
                'quantity_before' => $quantityBefore,
                'quantity_after'  => $quantityAfter,
                'reason'          => $reason,
                'user_id'         => $userId ?? Auth::id(),
            ]);

            return $movement;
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

            $movementsToCreate = [];
            $now = now();
            $authUserId = $userId ?? Auth::id();

            foreach ($adjustments as $adjustment) {
                $product = $products->get($adjustment['product_id']);

                if (!$product) {
                    // This case should be caught by validation, but as a safeguard:
                    throw new \InvalidArgumentException("Product with ID {$adjustment['product_id']} not found during transaction.");
                }

                $quantityChange = (int) $adjustment['quantity_change'];
                $quantityBefore = $product->quantity;
                $quantityAfter = $quantityBefore + $quantityChange;

                if ($quantityChange < 0 && $quantityAfter < 0) {
                    throw new \InvalidArgumentException("Insufficient stock for product ID {$product->id} ({$product->name}).");
                }

                // This will run one update query per product, but it's safe within the transaction.
                $product->update(['quantity' => $quantityAfter]);

                // Prepare movement data for a single bulk insert.
                $movementsToCreate[] = [
                    'product_id'      => $product->id,
                    'type'            => $adjustment['type'],
                    'quantity_change' => $quantityChange,
                    'quantity_before' => $quantityBefore,
                    'quantity_after'  => $quantityAfter,
                    'reason'          => $adjustment['reason'] ?? null,
                    'user_id'         => $authUserId,
                    'created_at'      => $now,
                    'updated_at'      => $now,
                ];
            }

            // Perform a single bulk insert for all movements, which is much more efficient.
            if (!empty($movementsToCreate)) {
                InventoryMovement::insert($movementsToCreate);
            }
        });
    }

    /**
     * Restaurer le stock à partir d'une commande annulée
     */
    public function restoreStockFromOrder(Order $order): void
    {
        // This method should use the centralized recordMovement method to ensure
        // that stock restoration is logged correctly as an inventory movement.
        // The previous implementation also had a bug using `stock` instead of `quantity`.
        DB::transaction(function () use ($order) {
            foreach ($order->items as $item) {
                if ($item->product) {
                    $this->recordMovement(
                        $item->product,
                        $item->quantity, // Positive value to restore stock
                        'sale_cancellation',
                        "Stock restauré suite à l'annulation de la commande #{$order->id}",
                        Auth::id()
                    );
                }
            }
        });
    }

    /**
     * Restaurer le stock à partir de plusieurs commandes annulées
     */
    public function restoreStockFromOrders($orders): void
    {
        foreach ($orders as $order) {
            $this->restoreStockFromOrder($order);
        }
    }
}