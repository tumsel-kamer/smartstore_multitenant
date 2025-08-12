<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderService
{
    protected $inventoryService;

    public function __construct(InventoryService $inventoryService)
    {
        $this->inventoryService = $inventoryService;
    }

    public function createOrder(array $validatedData): Order
    {
        return DB::transaction(function () use ($validatedData) {
            // Get all product IDs from the request
            $productIds = array_column($validatedData['items'], 'product_id');
            // Fetch all products at once and key by ID for easy access.
            // lockForUpdate() is crucial to prevent race conditions on stock levels during the transaction.
            Product::whereIn('id', $productIds)->lockForUpdate()->get();

            // Stock availability is already checked in StoreOrderRequest.
            // We can now safely calculate the total amount.
            $totalPrice = 0;
            foreach ($validatedData['items'] as $item) {
                $totalPrice += $item['quantity'] * $item['price'];
            }

            // Create the order
            $order = Order::create([
                'user_id'      => Auth::id(),
                'total_price'  => $totalPrice,
                'status'       => $validatedData['status'] ?? 'completed', // Default status, can be overridden
                'notes'        => $validatedData['notes'] ?? null,
            ]);

            // Prepare data for creating order items and inventory adjustments
            $inventoryAdjustments = [];
            $orderItemsToCreate = [];
            
            foreach ($validatedData['items'] as $itemData) {
                // Prepare order item data for bulk insert
                $orderItemsToCreate[] = [
                    'order_id'   => $order->id,
                    'product_id' => $itemData['product_id'],
                    'quantity'   => $itemData['quantity'],
                    'price'      => $itemData['price'],
                    'total'      => $itemData['quantity'] * $itemData['price'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                // Prepare inventory adjustment for bulk processing
                $inventoryAdjustments[] = [
                    'product_id'      => $itemData['product_id'],
                    'quantity_change' => -$itemData['quantity'], // Negative for sale
                    'type'            => 'order_placed',
                    'reason'          => "Commande #{$order->id} - {$itemData['quantity']} unité(s) vendue(s)"
                ];
            }

            // Bulk insert order items for better performance
            DB::table('order_items')->insert($orderItemsToCreate);

            // Process all inventory adjustments in bulk
            $this->inventoryService->recordBulkMovements($inventoryAdjustments);

            return $order;
        });
    }
}