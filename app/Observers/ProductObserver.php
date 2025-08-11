<?php
// App\Observers\ProductObserver.php
namespace App\Observers;

use App\Enums\ActivityType;
use App\Models\Product;
use App\Models\Activity;
use Illuminate\Support\Facades\Auth;

class ProductObserver
{
    /**
     * Handle the Product "created" event.
     */
    public function created(Product $product): void
    {
        if (class_exists(Activity::class)) {
            Activity::record(ActivityType::ProductAdd, $product, [
                'description' => $product->name,
            ]);
        }
    }

    /**
     * Handle the Product "updated" event.
     */
    public function updated(Product $product): void
    {
        if (class_exists(Activity::class)) {
            // Check for low stock (using 'quantity' as defined in the Product model)
            if ($product->quantity <= $product->low_stock_threshold && 
                $product->wasChanged('quantity')) {
                Activity::record(ActivityType::LowStockAlert, $product, [
                    'description' => $product->name . ' (Stock: ' . $product->quantity . ')',
                ]);
            }

            // Log stock updates
            if ($product->wasChanged('quantity')) {
                $oldStock = $product->getOriginal('quantity');
                $newStock = $product->quantity;
                $difference = $newStock - $oldStock;

                Activity::record(ActivityType::StockUpdate, $product, [
                    'description' => $product->name . ' - Stock: ' . $oldStock . ' → ' . $newStock,
                    'icon' => $difference > 0 ? 'fas fa-plus-circle' : 'fas fa-minus-circle',
                    'icon_color' => $difference > 0 ? '#28a745' : '#dc3545',
                    'metadata' => [
                        'old_stock' => $oldStock,
                        'new_stock' => $newStock,
                        'difference' => $difference
                    ]
                ]);
            }
        }
    }
}
