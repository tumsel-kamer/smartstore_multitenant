<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class SaleReturn extends Model
{
    use HasFactory, SoftDeletes;
     
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */

    protected $fillable = [
        'sale_id',
        'product_id',
        'quantity_returned',
        'reason',
        'refund_amount',
        'status',
        'processed_by',
        'processed_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'refund_amount' => 'decimal:2',
        'processed_at' => 'datetime',
    ];

    /**     
     * Get the sale associated with the return.
     */
    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    /**
     * Get the product that was returned.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class)->withTrashed(); // Allow linking to soft-deleted products
    }

    /**
     * Get the user who processed the return.
     */
    public function processor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    /**
     * Accessor for formatted status.
     */
    public function getFormattedStatusAttribute(): string
    {
        return match ($this->status) {
            'pending'  => 'En attente',
            'approved' => 'Approuvé',
            'rejected' => 'Rejeté',
            'refunded' => 'Remboursé',
            default    => ucfirst($this->status),
        };
    }

    /**
     * Accessor for status badge class.
     */
    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'pending'  => 'badge bg-warning text-dark',
            'approved' => 'badge bg-success',
            'rejected' => 'badge bg-danger',
            'refunded' => 'badge bg-info',
            default    => 'badge bg-secondary',
        };
    }
}
