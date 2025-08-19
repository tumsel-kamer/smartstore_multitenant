<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryMovement extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'product_id',
        'type',
        'quantity_change',
        'quantity_before',
        'quantity_after',
        'reason',
        'user_id',
    ];

    /**
     * Get the product associated with the inventory movement.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get the user who initiated the inventory movement.
     */
    public function user(): BelongsTo
    {
        // Assumes you have a User model at App\Models\User
        return $this->belongsTo(User::class);
    }
}
