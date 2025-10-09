<?php

namespace App\Models;

use App\Enums\PaymentStatusEnum;
use App\Enums\OrderStatusEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'customer_id',
        'status',
        'payment_status', // Will be cast to PaymentStatusEnum
        'payment_method',
        'subtotal_amount',
        'tax_rate',
        'tax_amount',
        'shipping_cost',
        'total_amount',
        'shipping_address',
        'tracking_number',
        'cancellation_reason',
        'cancelled_at',
        'notes'
    ];

    protected $casts = [
        'status' => OrderStatusEnum::class,
        'payment_status' => PaymentStatusEnum::class,
        'subtotal_amount' => 'decimal:2', // This cast is now redundant if using the accessor below, but harmless
        'tax_rate' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'shipping_cost' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'cancelled_at' => 'datetime',
    ];

    /**
     * Relationship with Customer
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Relationship with Order Items
     */
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Get the total number of items in the order.
     */
    public function getTotalItemsAttribute(): int
    {
        return $this->items->sum('quantity');
    }

    /**
     * Check if order is overdue
     */
    public function getIsOverdueAttribute()
    {
        if (in_array($this->status, [OrderStatusEnum::DELIVERED, OrderStatusEnum::CANCELLED])) {
            return false;
        }

        return $this->created_at->addDays(7)->isPast();
    }

    /**
     * Get formatted total amount
     */
    public function getFormattedTotalAttribute()
    {
        return number_format((float)$this->total_amount, 0, ',', ' ') . ' XAF';
    }

    /**
     * Get payment status badge color
     */
    public function getPaymentStatusBadgeColorAttribute()
    {
        return $this->payment_status->badgeColor();
    }

    /**
     * Get payment status icon
     */
    public function getPaymentStatusIconAttribute()
    {   
        return $this->payment_status->icon();
    }

    /**
     * Get payment status label
     */
    public function getPaymentStatusLabelAttribute()
    {   
        return $this->payment_status->label();
    }

    /**
     * Generate a unique, sequential order number.
     * This approach is more performant on large datasets than using LIKE.
     */
    public static function generateOrderNumber()
    {
        $date = now()->format('Ymd');
        $prefix = "ORD-{$date}-";

        // Find the highest order number for today's date.
        $latestOrderNumber = self::where('order_number', 'LIKE', "{$prefix}%")->max('order_number');

        if ($latestOrderNumber) {
            $lastNumber = (int) substr($latestOrderNumber, strlen($prefix));
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }

        return "ORD-{$date}-{$newNumber}";
    }

    /**
     * Boot method to auto-generate order number
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($order) {
            if (!$order->order_number) {
                $order->order_number = self::generateOrderNumber();
            }
        });
    }
}