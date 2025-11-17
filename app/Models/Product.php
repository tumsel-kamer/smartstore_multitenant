<?php

namespace App\Models;

use App\Enums\ProductStatusEnum;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\BelongsToStore;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Scopes\StoreScope;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory, SoftDeletes, BelongsToStore;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'store_id',
        'name',
        'code',
        'barcode',
        'description',
        'price',
        'selling_price',
        'quantity',
        'stock_quantity',
        'stock_entry_date',
        'image',
        'status',
        'category_id',
        'restricted',
        'min_stock_alert'
    ];
    
    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'price' => 'decimal:2',
        'selling_price' => 'decimal:2',
        'quantity' => 'integer',
        'stock_quantity' => 'integer',
        'status' => ProductStatusEnum::class,
        'stock_entry_date' => 'date',
        'restricted' => 'boolean',
        'min_stock_alert' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();
        static::addGlobalScope(new StoreScope);
    }
    /**
     * Get the category that owns the product.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Relationship with Sale Items
    public function saleItems(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    /**
     * Get the inventory movements for the product.
     */
    public function inventoryMovements(): HasMany
    {
        return $this->hasMany(InventoryMovement::class)->latest();
    }

    /**
     * Get the sale items for the product.
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Scope a query to only include active products.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', ProductStatusEnum::ACTIVE);
    }

    /**
     * Scope a query to only include inactive products.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeInactive(Builder $query): Builder
    {
        return $query->where('status', ProductStatusEnum::INACTIVE);
    }

    /**
     * Scope a query to only include products in stock.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeInStock(Builder $query): Builder
    {
        return $query->where('quantity', '>', 0)
            ->orWhere('stock_quantity', '>', 0);
    }

    /**
     * Scope a query to only include products out of stock.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeOutOfStock(Builder $query): Builder
    {
        return $query->where('quantity', '<=', 0)
            ->where('stock_quantity', 0);
    }

    // Accessors for computed values
    public function getAvailableStockAttribute()
    {
        return max($this->quantity ?? 0, $this->stock_quantity ?? 0);
    }

    public function getEffectivePriceAttribute()
    {
        return $this->selling_price ?? $this->unit_price ?? $this->price ?? 0;
    }

    public function getIsAvailableAttribute()
    {
        return $this->available_stock > 0 && $this->status === ProductStatusEnum::ACTIVE;
    }

    public function getIsLowStockAttribute()
    {
        return $this->available_stock > 0 && $this->available_stock <= $this->min_stock_alert;
    }

    // Search scope for full-text search
    public function scopeSearch($query, $term)
    {
        if (empty(trim($term))) {
            return $query;
        }

        return $query->where(function($q) use ($term) {
            $q->where('name', 'LIKE', "%{$term}%")
              ->orWhere('code', 'LIKE', "%{$term}%")
              ->orWhere('barcode', 'LIKE', "%{$term}%")
              ->orWhere('description', 'LIKE', "%{$term}%");
        });
    }

    // Priority search scope (exact matches first)
    public function scopePrioritySearch($query, $term)
    {
        if (empty(trim($term))) {
            return $query;
        }

        return $query->where(function($q) use ($term) {
                // Exact matches first
                $q->where('name', 'like', $term . '%')
                  ->orWhere('code', 'like', $term . '%')
                  ->orWhere('barcode', 'like', $term . '%');
            })
            ->orWhere(function($q) use ($term) {
                // Partial matches second
                $q->where('name', 'like', '%' . $term . '%')
                  ->orWhere('description', 'like', '%' . $term . '%');
            })
            ->orderByRaw("
                CASE 
                    WHEN name LIKE ? THEN 1
                    WHEN code LIKE ? THEN 2  
                    WHEN barcode LIKE ? THEN 3
                    WHEN name LIKE ? THEN 4
                    ELSE 5
                END, name ASC
            ", [$term . '%', $term . '%', $term . '%', '%' . $term . '%']);
    }
    
    public function returns(): HasMany
    {
        return $this->hasMany(OrderReturn::class);
    }
}
