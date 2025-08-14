<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sale extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'customer_id',
        'user_id',
        'subtotal',
        'discount_percentage',
        'total_amount',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * This is crucial for data integrity and preventing errors.
     *
     * @var array<string, string>
     */
    protected $casts = [
        // Ensures total_amount is always a float.
        'total_amount' => 'float',

        // This is the key to being able to call ->format() safely.
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the items associated with the sale.
     */
    public function items(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    /**
     * Get the user who processed the sale.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the customer associated with the sale.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}