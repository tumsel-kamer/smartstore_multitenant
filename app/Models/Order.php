<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Enums\OrderStatus;
use Carbon\Carbon;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'customer_id',
        'status',
        'payment_status',
        'shipping_address',
        'payment_method',
        'total', // Using 'total' instead of 'total_amount'
        'subtotal',
        'tax_amount',
        'tax_rate',
        'shipping_cost',
        'tracking_number',
        'cancellation_reason',
        'notes',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'total' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'tax_rate' => 'decimal:2',
        'shipping_cost' => 'decimal:2',
        'status' => OrderStatus::class, // Cast status to enum
    ];

    /**
     * Relationships
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Accessors
     */
    
    // Get formatted total
    public function getFormattedTotalAttribute()
    {
        return number_format((float) $this->total, 0, ',', ' ') . ' XAF';
    }

    // Check if order is overdue (older than 7 days and not delivered/cancelled)
    public function getIsOverdueAttribute()
    {
        return $this->created_at->lt(now()->subDays(7)) && 
               !in_array($this->status, [OrderStatus::DELIVERED, OrderStatus::CANCELLED]);
    }

    // Get payment status badge color
    public function getPaymentStatusBadgeColorAttribute()
    {
        return match($this->payment_status) {
            'paid' => 'success',
            'partial' => 'warning',
            'pending' => 'secondary',
            'refunded' => 'info',
            default => 'secondary'
        };
    }

    // Get payment status label
    public function getPaymentStatusLabelAttribute()
    {
        return match($this->payment_status) {
            'paid' => 'Payée',
            'partial' => 'Partiel',
            'pending' => 'En attente',
            'refunded' => 'Remboursée',
            default => 'Inconnu'
        };
    }

    // Get payment status icon
    public function getPaymentStatusIconAttribute()
    {
        return match($this->payment_status) {
            'paid' => 'fas fa-check-circle',
            'partial' => 'fas fa-clock',
            'pending' => 'fas fa-hourglass-half',
            'refunded' => 'fas fa-undo',
            default => 'fas fa-question-circle'
        };
    }

    /**
     * Scopes
     */
    
    // Scope for pending orders
    public function scopePending($query)
    {
        return $query->where('status', OrderStatus::PENDING);
    }

    // Scope for this month's orders
    public function scopeThisMonth($query)
    {
        return $query->whereMonth('created_at', now()->month)
                    ->whereYear('created_at', now()->year);
    }

    // Scope for overdue orders
    public function scopeOverdue($query)
    {
        return $query->where('created_at', '<', now()->subDays(7))
                    ->whereNotIn('status', [OrderStatus::DELIVERED, OrderStatus::CANCELLED]);
    }

    /**
     * Helper methods
     */
    
    // Calculate totals when items are updated
    public function calculateTotals()
    {
        $subtotal = $this->items->sum(function ($item) {
            return $item->quantity * $item->unit_price;
        });

        $this->subtotal = $subtotal;
        $this->tax_amount = $subtotal * ($this->tax_rate / 100);
        $this->total = $subtotal + $this->tax_amount + $this->shipping_cost;
        
        return $this;
    }

    // Check if order can be cancelled
    public function canBeCancelled()
    {
        return $this->status->canBeCancelled();
    }

    // Check if order can be edited
    public function canBeEdited()
    {
        return $this->status->canBeEdited();
    }
}