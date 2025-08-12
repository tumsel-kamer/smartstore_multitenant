<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderReturn extends Model
{
    use HasFactory;

    protected $table = 'order_returns';

    protected $fillable = [
        'order_id',
        'product_id',
        'quantity_returned',
        'reason',
        'refund_amount',
        'status',
        'processed_by',
        'processed_at',
        'notes'
    ];

    protected $casts = [
        'processed_at' => 'datetime',
        'refund_amount' => 'decimal:2'
    ];

    /**
     * Get the order that this return belongs to
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Get the product being returned
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get the user who processed the return
     */
    public function processedBy()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    /**
     * Scope for pending returns
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope for approved returns
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * Get status badge class for display
     */
    public function getStatusBadgeClassAttribute()
    {
        return match($this->status) {
            'pending' => 'badge-warning',
            'approved' => 'badge-success',
            'rejected' => 'badge-danger',
            'refunded' => 'badge-info',
            default => 'badge-secondary'
        };
    }

    /**
     * Get formatted status for display
     */
    public function getFormattedStatusAttribute()
    {
        return match($this->status) {
            'pending' => 'En Attente',
            'approved' => 'Approuvé',
            'rejected' => 'Rejeté',
            'refunded' => 'Remboursé',
            default => 'Inconnu'
        };
    }
}