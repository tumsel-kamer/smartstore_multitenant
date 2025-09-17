<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventoryAdjustmentItem extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'inventory_adjustment_items';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'adjustment_id',
        'product_id',
        'old_quantity',
        'new_quantity',
        'quantity_difference',
        'reason',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'old_quantity' => 'integer',
        'new_quantity' => 'integer',
        'quantity_difference' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the inventory adjustment that owns this item.
     */
    public function adjustment()
    {
        return $this->belongsTo(InventoryAdjustment::class, 'adjustment_id');
    }

    /**
     * Get the product associated with this adjustment item.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get the absolute value of the quantity difference.
     */
    public function getAbsoluteQuantityDifferenceAttribute()
    {
        return abs($this->quantity_difference);
    }

    /**
     * Check if this is a quantity increase.
     */
    public function isIncrease()
    {
        return $this->quantity_difference > 0;
    }

    /**
     * Check if this is a quantity decrease.
     */
    public function isDecrease()
    {
        return $this->quantity_difference < 0;
    }

    /**
     * Check if there's no change in quantity.
     */
    public function isNoChange()
    {
        return $this->quantity_difference === 0;
    }

    /**
     * Get the adjustment type (increase/decrease) for this item.
     */
    public function getAdjustmentTypeAttribute()
    {
        if ($this->quantity_difference > 0) {
            return 'increase';
        } elseif ($this->quantity_difference < 0) {
            return 'decrease';
        } else {
            return 'no_change';
        }
    }

    /**
     * Scope to filter items with quantity increases.
     */
    public function scopeIncreases($query)
    {
        return $query->where('quantity_difference', '>', 0);
    }

    /**
     * Scope to filter items with quantity decreases.
     */
    public function scopeDecreases($query)
    {
        return $query->where('quantity_difference', '<', 0);
    }

    /**
     * Scope to filter items with no quantity change.
     */
    public function scopeNoChanges($query)
    {
        return $query->where('quantity_difference', '=', 0);
    }

    /**
     * Get formatted quantity difference with sign.
     */
    public function getFormattedQuantityDifferenceAttribute()
    {
        if ($this->quantity_difference > 0) {
            return '+' . $this->quantity_difference;
        }
        return (string) $this->quantity_difference;
    }

    
}