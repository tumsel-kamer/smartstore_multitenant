<?php

namespace App\Observers;

use App\Models\InventoryMovement;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class ProductObserver
{
    /**
     * Handle the Product "created" event.
     */
    public function created(Product $product): void
    {
        if ($product->quantity > 0) {
            InventoryMovement::create([
                'product_id'      => $product->id,
                'type'            => 'initial_stock',
                'quantity_change' => $product->quantity,
                'quantity_before' => 0,
                'quantity_after'  => $product->quantity,
                'reason'          => 'Création initiale du produit',
                'user_id'         => Auth::id(),
            ]);
        }
    }
}