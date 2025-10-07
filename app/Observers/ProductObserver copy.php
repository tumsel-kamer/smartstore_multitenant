<?php
// App\Observers\ProductObserver.php
namespace App\Observers;

use App\Enums\ActivityType;
use App\Models\Product;
use App\Models\Activity;
use App\Models\InventoryMovement;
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
                'description' => $product->name . ' (Code: ' . $product->code . ')',
            ]);
        }
    }

    /**
     * Handle the Product "updated" event.
     */
    public function updated(Product $product): void
    {
        if (class_exists(Activity::class)) {
            // Check for low stock
            if ($product->quantity <= $product->min_stock_alert && 
                $product->wasChanged('quantity') &&
                $product->quantity > 0) {
                Activity::record(ActivityType::LowStockAlert, $product, [
                    'description' => $product->name . ' - Code: ' . $product->code . ' (Stock: ' . $product->quantity . ')',
                ]);
            }

            // Log stock updates
            if ($product->wasChanged('quantity')) {
                $oldStock = $product->getOriginal('quantity');
                $newStock = $product->quantity;
                $difference = $newStock - $oldStock;

                Activity::record(ActivityType::StockUpdate, $product, [
                    'description' => $product->name . ' - Code: ' . $product->code . ' - Stock: ' . $oldStock . ' → ' . $newStock,
                    'metadata' => [
                        'old_stock' => $oldStock,
                        'new_stock' => $newStock,
                        'difference' => $difference
                    ]
                ]);

                // Create inventory movement
                try {
                    InventoryMovement::create([
                        'product_id'      => $product->id,
                        'user_id'         => Auth::id(),
                        'order_id'        => null,
                        'type'            => $difference > 0 ? 'adjustment_in' : 'adjustment_out',
                        'quantity_change' => $difference,
                        'quantity_before' => $oldStock,
                        'quantity_after'  => $newStock,
                        'reason'          => 'Stock adjustment',
                        'notes'           => 'Stock changed via direct model update.',
                        'reference_number' => 'ADJ-' . now()->format('Ymd-His'),
                        'movement_date'   => now(),
                    ]);
                } catch (\Exception $e) {
                    \Log::error('Failed to create inventory movement: ' . $e->getMessage());
                }
            }

            // Log out of stock situation
            if ($product->wasChanged('quantity') && $product->quantity <= 0 && $product->getOriginal('quantity') > 0) {
                Activity::record(ActivityType::OutOfStock, $product, [
                    'description' => $product->name . ' - Code: ' . $product->code . ' (Rupture de stock)',
                ]);
            }

            // Log product information updates
            $this->logProductInfoUpdates($product);
        }
    }

    /**
     * Handle the Product "deleted" event.
     */
    public function deleted(Product $product): void
    {
        if (class_exists(Activity::class)) {
            Activity::record(ActivityType::ProductRemoved, $product, [
                'description' => $product->name . ' - Code: ' . $product->code . ' (Produit supprimé)',
            ]);
        }
    }

    /**
     * Handle the Product "restored" event.
     */
    public function restored(Product $product): void
    {
        if (class_exists(Activity::class)) {
            Activity::record(ActivityType::ProductRestore, $product, [
                'description' => $product->name . ' - Code: ' . $product->code . ' (Produit restauré)',
            ]);
        }
    }

    /**
     * Handle the Product "force deleted" event.
     */
    public function forceDeleted(Product $product): void
    {
        if (class_exists(Activity::class)) {
            Activity::record(ActivityType::ProductForceDelete, $product, [
                'description' => $product->name . ' - Code: ' . $product->code . ' (Produit supprimé définitivement)',
            ]);
        }
    }

    /**
     * Log updates to product information (name, code, price, etc.)
     */
    private function logProductInfoUpdates(Product $product): void
    {
        $changes = [];
        
        // Check for name changes
        if ($product->wasChanged('name')) {
            $oldName = $product->getOriginal('name');
            $newName = $product->name;
            $changes[] = "Nom: {$oldName} → {$newName}";
        }

        // Check for code changes
        if ($product->wasChanged('code')) {
            $oldCode = $product->getOriginal('code');
            $newCode = $product->code;
            $changes[] = "Code: {$oldCode} → {$newCode}";
        }

        // Check for price changes
        if ($product->wasChanged('price')) {
            $oldPrice = $product->getOriginal('price');
            $newPrice = $product->price;
            $changes[] = "Prix: {$oldPrice} → {$newPrice}";
        }

        // Check for selling price changes
        if ($product->wasChanged('selling_price')) {
            $oldSellingPrice = $product->getOriginal('selling_price');
            $newSellingPrice = $product->selling_price;
            $changes[] = "Prix de vente: {$oldSellingPrice} → {$newSellingPrice}";
        }

        // Check for status changes
        if ($product->wasChanged('status')) {
            $oldStatus = $product->getOriginal('status');
            $newStatus = $product->status;
            $changes[] = "Statut: {$oldStatus} → {$newStatus}";
        }

        // If there are any information changes, log them
        if (!empty($changes)) {
            Activity::record(ActivityType::ProductUpdate, $product, [
                'description' => $product->name . ' - Code: ' . $product->code . ' - Modifications: ' . implode(', ', $changes),
            ]);
        }
    }
}