<?php

namespace App\Models;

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
        'payment_status',
        'payment_method',
        'subtotal',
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
        'subtotal' => 'decimal:2',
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
        return match($this->payment_status) {
            'pending' => 'warning',
            'partial' => 'info',
            'paid' => 'success',
            'refunded' => 'secondary',
            default => 'secondary'
        };
    }

    /**
     * Get payment status icon
     */
    public function getPaymentStatusIconAttribute()
    {
        return match($this->payment_status) {
            'pending' => 'fas fa-clock',
            'partial' => 'fas fa-pie-chart',
            'paid' => 'fas fa-check-circle',
            'refunded' => 'fas fa-undo',
            default => 'fas fa-question-circle'
        };
    }

    /**
     * Get payment status label
     */
    public function getPaymentStatusLabelAttribute()
    {
        return match($this->payment_status) {
            'pending' => 'En attente',
            'partial' => 'Partiel',
            'paid' => 'Payée',
            'refunded' => 'Remboursée',
            default => 'Inconnu'
        };
    }

    /**
     * Generate unique order number
     */
    public static function generateOrderNumber()
    {
        $date = now()->format('Ymd');
        $lastOrder = self::where('order_number', 'like', "ORD-{$date}-%")->latest()->first();
        
        if ($lastOrder) {
            $lastNumber = intval(substr($lastOrder->order_number, -4));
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