<?php

namespace App\Models;

use App\Enums\ActivityType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;

class Sale extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'customer_id', // Added customer relationship
        'total_amount',
        'tax_amount', // Added tax tracking
        'discount_amount', // Added discount tracking
        'payment_method', // Added payment method
        'payment_status', // Added payment status
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'total_amount' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
    ];

    /**
     * Boot method for model events
     */
    protected static function boot()
    {
        parent::boot();
        
        // Create activity when sale is created
        static::created(function ($sale) {
            // Only create activity if the Activity model exists
            if (class_exists(Activity::class)) {
                Activity::record(ActivityType::Sale, $sale, [
                    'title' => 'Nouvelle vente #' . $sale->id,
                    'description' => 'Vente de ' . $sale->items->count() . ' produit(s)',
                    'amount' => $sale->total_amount,
                    'amount_color' => 'text-success',
                ]);
            }
        });

        // Update activity when sale is updated
        static::updated(function ($sale) {
            if (class_exists(Activity::class) && $sale->wasChanged('total_amount')) {
                Activity::record(ActivityType::Sale, $sale, [
                    'title' => 'Vente modifiée #' . $sale->id,
                    'description' => 'Montant mis à jour: ' . number_format($sale->total_amount, 2) . ' €',
                    'icon' => 'fas fa-edit',
                    'icon_color' => '#17a2b8',
                    'amount' => $sale->total_amount,
                    'amount_color' => 'text-info',
                ]);
            }
        });
    }

    /**
     * Get the user who recorded the sale.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the customer for this sale.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Get the items included in the sale.
     */
    public function items(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    /**
     * Get the returns for this sale.
     */
    public function returns(): HasMany
    {
        return $this->hasMany(SaleReturn::class);
    }

    /**
     * Get the activities related to this sale.
     */
    public function activities()
    {
        return $this->morphMany(Activity::class, 'related');
    }

    /**
     * Scope for sales within a date range
     */
    public function scopeBetweenDates($query, $startDate, $endDate)
    {
        return $query->whereBetween('created_at', [$startDate, $endDate]);
    }

    /**
     * Scope for sales by payment status
     */
    public function scopeByPaymentStatus($query, $status)
    {
        return $query->where('payment_status', $status);
    }

    /**
     * Get total items count
     */
    public function getTotalItemsAttribute()
    {
        return $this->items->sum('quantity');
    }

    /**
     * Get net amount (after discount and tax)
     */
    public function getNetAmountAttribute()
    {
        return $this->total_amount - $this->discount_amount;
    }

    /**
     * Check if sale has returns
     */
    public function hasReturns()
    {
        return $this->returns()->count() > 0;
    }

    /**
     * Get formatted total amount
     */
    public function getFormattedTotalAttribute()
    {
        return number_format($this->total_amount, 2, ',', ' ') . ' €';
    }

    /**
     * Get sale status based on returns
     */
    public function getStatusAttribute()
    {
        if ($this->returns()->where('status', 'pending')->exists()) {
            return 'has_pending_returns';
        }
        
        if ($this->returns()->where('status', 'approved')->exists()) {
            return 'has_returns';
        }

        return 'completed';
    }

    /**
     * Get status badge class
     */
    public function getStatusBadgeClassAttribute()
    {
        return match($this->status) {
            'has_pending_returns' => 'badge-warning',
            'has_returns' => 'badge-info',
            'completed' => 'badge-success',
            default => 'badge-secondary'
        };
    }
}