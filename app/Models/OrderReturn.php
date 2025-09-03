<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrderReturn extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model.
     */
    protected $table = 'order_returns';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'order_id',
        'product_id',
        'quantity_returned',
        'reason',
        'status',
        'notes',
        'processed_by',
        'processed_at',
        'created_by',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'quantity_returned' => 'integer',
        'processed_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Valid status values.
     */
    const STATUS_PENDING = 'pending';
    const STATUS_APPROVED = 'approved';
    const STATUS_REJECTED = 'rejected';

    /**
     * Valid reason values.
     */
    const REASON_DEFECTIVE = 'defective';
    const REASON_WRONG_ITEM = 'wrong_item';
    const REASON_DAMAGED = 'damaged';
    const REASON_CUSTOMER_CHANGE_MIND = 'customer_change_mind';
    const REASON_OTHER = 'other';

    /**
     * Get the order that this return belongs to.
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Get the product that was returned.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get the user who created the return.
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who processed the return.
     */
    public function processedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    /**
     * Scope for pending returns.
     */
    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    /**
     * Scope for approved returns.
     */
    public function scopeApproved($query)
    {
        return $query->where('status', self::STATUS_APPROVED);
    }

    /**
     * Scope for rejected returns.
     */
    public function scopeRejected($query)
    {
        return $query->where('status', self::STATUS_REJECTED);
    }

    /**
     * Scope for returns by reason.
     */
    public function scopeByReason($query, string $reason)
    {
        return $query->where('reason', $reason);
    }

    /**
     * Check if the return is pending.
     */
    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    /**
     * Check if the return is approved.
     */
    public function isApproved(): bool
    {
        return $this->status === self::STATUS_APPROVED;
    }

    /**
     * Check if the return is rejected.
     */
    public function isRejected(): bool
    {
        return $this->status === self::STATUS_REJECTED;
    }

    /**
     * Get the total value of the return.
     */
    public function getTotalValueAttribute(): float
    {
        if (!$this->product) {
            return 0;
        }

        return $this->quantity_returned * $this->product->selling_price;
    }

    /**
     * Get the age of the return in days.
     */
    public function getAgeInDaysAttribute(): int
    {
        return $this->created_at->diffInDays(now());
    }

    /**
     * Get formatted reason for display.
     */
    public function getFormattedReasonAttribute(): string
    {
        return match($this->reason) {
            self::REASON_DEFECTIVE => 'Product Defective',
            self::REASON_WRONG_ITEM => 'Wrong Item',
            self::REASON_DAMAGED => 'Product Damaged',
            self::REASON_CUSTOMER_CHANGE_MIND => 'Customer Changed Mind',
            self::REASON_OTHER => 'Other',
            default => ucfirst($this->reason ?? 'Unknown'),
        };
    }

    /**
     * Get formatted status for display.
     */
    public function getFormattedStatusAttribute(): string
    {
        return match($this->status) {
            self::STATUS_PENDING => 'Pending',
            self::STATUS_APPROVED => 'Approved',
            self::STATUS_REJECTED => 'Rejected',
            default => ucfirst($this->status),
        };
    }

    /**
     * Get status badge class for UI.
     */
    public function getStatusBadgeClassAttribute(): string
    {
        return match($this->status) {
            self::STATUS_PENDING => 'bg-warning',
            self::STATUS_APPROVED => 'bg-success',
            self::STATUS_REJECTED => 'bg-danger',
            default => 'bg-secondary',
        };
    }

    /**
     * Get reason badge class for UI.
     */
    public function getReasonBadgeClassAttribute(): string
    {
        return match($this->reason) {
            self::REASON_DEFECTIVE => 'bg-warning text-dark',
            self::REASON_WRONG_ITEM => 'bg-info',
            self::REASON_DAMAGED => 'bg-danger',
            self::REASON_CUSTOMER_CHANGE_MIND => 'bg-primary',
            self::REASON_OTHER => 'bg-secondary',
            default => 'bg-secondary',
        };
    }

    /**
     * Get all valid statuses.
     */
    public static function getValidStatuses(): array
    {
        return [
            self::STATUS_PENDING,
            self::STATUS_APPROVED,
            self::STATUS_REJECTED,
        ];
    }

    /**
     * Get all valid reasons.
     */
    public static function getValidReasons(): array
    {
        return [
            self::REASON_DEFECTIVE,
            self::REASON_WRONG_ITEM,
            self::REASON_DAMAGED,
            self::REASON_CUSTOMER_CHANGE_MIND,
            self::REASON_OTHER,
        ];
    }

    /**
     * Boot method for model events.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($return) {
            if (!$return->created_by) {
                $return->created_by = auth()->id();
            }
        });
    }
}