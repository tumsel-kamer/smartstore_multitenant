<?php

namespace App\Observers;

use App\Models\Product;
use Illuminate\Support\Facades\Cache;

class ProductObserver
{
    /**
     * Handle events after a Product has been saved.
     */
    public function saved(Product $product): void
    {
        $this->clearProductCache();
    }

    /**
     * Handle the Product "deleted" event.
     */
    public function deleted(Product $product): void
    {
        $this->clearProductCache();
    }

    /**
     * Clear the relevant product cache.
     */
    protected function clearProductCache(): void
    {
        // This clears the cache used in the sales form.
        // You can add other product-related cache keys here in the future.
        Cache::forget('sales.form.products');
    }
}
