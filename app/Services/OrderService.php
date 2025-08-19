<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Services\InventoryService;

class OrderService
{
    protected InventoryService $inventoryService;

    public function __construct(InventoryService $inventoryService)
    {
        $this->inventoryService = $inventoryService;
    }

    /**
     * Create a new order, its items, and update product stock within a transaction.
     *
     * This method ensures atomicity: either all operations succeed, or all are rolled back.
     * It also uses pessimistic locking to prevent race conditions on stock updates.
     *
     * @param array $validatedData Data from StoreOrderRequest
     * @return Order The created order instance
     * @throws \Exception if stock is insufficient or any other database error occurs.
     */
    public function createOrder(array $validatedData): Order
    {
        return DB::transaction(function () use ($validatedData) {
            $user = Auth::user();

            // This check is good practice and helps static analysis tools understand the type.
            if (!$user) {
                // This should not happen if routes are protected by 'auth' middleware.
                throw new \RuntimeException('User is not authenticated.');
            }
            // 1. Create the Order record, associated with the authenticated user.
            $order = $user->orders()->create([
                'customer_id'  => $validatedData['customer_id'],
                'total_amount' => $validatedData['total_amount'],
                'notes'        => $validatedData['notes'] ?? null,
                'status'       => $validatedData['status'] ?? 'pending',
            ]);

            // 2. Process each order item.
            foreach ($validatedData['items'] as $itemData) {
                // The product will be locked for update inside the inventory service.
                $product = Product::findOrFail($itemData['product_id']);

                // Create the associated OrderItem record.
                $order->items()->create([
                    'product_id' => $itemData['product_id'],
                    'quantity'   => $itemData['quantity'],
                    'price'      => $itemData['price'],
                    'discount'   => $itemData['discount'] ?? 0,
                ]);

                // REFACTOR: Use the centralized InventoryService to handle stock changes.
                // This handles stock checking, updating, and logging in one atomic, safe operation.
                $this->inventoryService->recordMovement(
                    $product,
                    -$itemData['quantity'], // Negative value for a sale/order
                    'order',
                    "Commande #{$order->id}",
                    Auth::id()
                );
            }

            Log::info("Order #{$order->id} created successfully by user " . Auth::id());

            return $order;
        });
    }
}
