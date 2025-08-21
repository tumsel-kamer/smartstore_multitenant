<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Enums\OrderStatusEnum;
use App\Enums\PaymentStatusEnum;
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
        'status' => OrderStatusEnum::class, // Cast status to enum
        'payment_status' => PaymentStatusEnum::class, // Cast payment status to enum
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

    // Check if order is overdue (older than 7 days and not shipped/cancelled)
    public function getIsOverdueAttribute()
    {
        return $this->created_at->lt(now()->subDays(7)) && 
               !in_array($this->status, [OrderStatusEnum::SHIPPED, OrderStatusEnum::CANCELLED]);
    }

    /**
     * Scopes
     */
    
    // Scope for pending orders
    public function scopePending($query)
    {
        return $query->where('status', OrderStatusEnum::PENDING);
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
                    ->whereNotIn('status', [OrderStatusEnum::SHIPPED, OrderStatusEnum::CANCELLED]);
    }

    /**
     * Helper methods
     */
    
    // Calculate totals when items are updated
    public function calculateTotals()
    {
        // Use bcmath for precision to avoid float inaccuracies and satisfy static analysis.
        // '2' is the scale (number of decimal places).
        $subtotal = $this->items->reduce(function (string $carry, OrderItem $item) {
            $itemTotal = bcmul($item->quantity ?? '0', $item->unit_price ?? '0', 2);
            return bcadd($carry, $itemTotal, 2);
        }, '0.00');

        $taxRate = $this->tax_rate ?? '0';
        $shippingCost = $this->shipping_cost ?? '0';

        // Calculate tax amount using bcmath
        $taxMultiplier = bcdiv($taxRate, '100', 4); // Use higher precision for the multiplier
        $taxAmount = bcmul($subtotal, $taxMultiplier, 2);

        $this->subtotal = $subtotal;
        $this->tax_amount = $taxAmount;
        $this->total = bcadd(bcadd($subtotal, $taxAmount, 2), $shippingCost, 2);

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