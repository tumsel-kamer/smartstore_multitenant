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
            Activity::createProductActivity($product);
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
                
                Activity::createLowStockActivity($product);
            }

            // Log stock updates
            if ($product->wasChanged('quantity')) {
                $oldStock = $product->getOriginal('quantity');
                $newStock = $product->quantity;
                $difference = $newStock - $oldStock;
                
                Activity::create([
                    'title' => 'Stock mis à jour',
                    'description' => $product->name . ' - Stock: ' . $oldStock . ' → ' . $newStock,
                    'icon' => $difference > 0 ? 'fas fa-plus-circle' : 'fas fa-minus-circle',
                    'icon_color' => $difference > 0 ? '#28a745' : '#dc3545',
                    'type' => ActivityType::StockUpdate,
                    'related_id' => $product->id,
                    'related_type' => Product::class,
                    'user_id' => Auth::id(),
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
