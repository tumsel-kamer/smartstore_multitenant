<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InventoryAdjustment extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'inventory_adjustments';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'reference',
        'type',
        'reason',
        'notes',
        'status',
        'user_id',
        'approved_by',
        'approved_at',
        'total_items',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'approved_at' => 'datetime',
        'total_items' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [];

    /**
     * Constants for adjustment types.
     */
    const TYPE_INCREASE = 'increase';
    const TYPE_DECREASE = 'decrease';
    const TYPE_CORRECTION = 'correction';

    /**
     * Constants for adjustment statuses.
     */
    const STATUS_PENDING = 'pending';
    const STATUS_APPROVED = 'approved';
    const STATUS_CANCELLED = 'cancelled';

    /**
     * Get the user who created the adjustment.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the user who approved the adjustment.
     */
    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Get the adjustment items.
     */
    public function items()
    {
        return $this->hasMany(InventoryAdjustmentItem::class, 'adjustment_id');
    }

    /**
     * Scope for pending adjustments.
     */
    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    /**
     * Scope for approved adjustments.
     */
    public function scopeApproved($query)
    {
        return $query->where('status', self::STATUS_APPROVED);
    }

    /**
     * Scope for cancelled adjustments.
     */
    public function scopeCancelled($query)
    {
        return $query->where('status', self::STATUS_CANCELLED);
    }

    /**
     * Scope for adjustments by type.
     */
    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope for adjustments within date range.
     */
    public function scopeDateRange($query, $from, $to)
    {
        return $query->whereBetween('created_at', [$from, $to]);
    }

    /**
     * Check if adjustment is pending.
     */
    public function isPending()
    {
        return $this->status === self::STATUS_PENDING;
    }

    /**
     * Check if adjustment is approved.
     */
    public function isApproved()
    {
        return $this->status === self::STATUS_APPROVED;
    }

    /**
     * Check if adjustment is cancelled.
     */
    public function isCancelled()
    {
        return $this->status === self::STATUS_CANCELLED;
    }

    /**
     * Check if adjustment can be edited.
     */
    public function canBeEdited()
    {
        return $this->status === self::STATUS_PENDING;
    }

    /**
     * Check if adjustment can be approved.
     */
    public function canBeApproved()
    {
        return $this->status === self::STATUS_PENDING;
    }

    /**
     * Check if adjustment can be cancelled.
     */
    public function canBeCancelled()
    {
        return $this->status === self::STATUS_PENDING;
    }

    /**
     * Get the total quantity difference for all items.
     */
    public function getTotalQuantityDifferenceAttribute()
    {
        return $this->items->sum('quantity_difference');
    }

    /**
     * Get the absolute total quantity difference.
     */
    public function getAbsoluteTotalQuantityDifferenceAttribute()
    {
        return abs($this->total_quantity_difference);
    }

    /**
     * Get formatted status with color class.
     */
    public function getStatusWithColorAttribute()
    {
        $colors = [
            self::STATUS_PENDING => 'warning',
            self::STATUS_APPROVED => 'success',
            self::STATUS_CANCELLED => 'danger',
        ];

        return [
            'status' => $this->status,
            'label' => $this->getStatusLabelAttribute(),
            'color' => $colors[$this->status] ?? 'secondary'
        ];
    }

    /**
     * Get status label in French.
     */
    public function getStatusLabelAttribute()
    {
        $labels = [
            self::STATUS_PENDING => 'En attente',
            self::STATUS_APPROVED => 'Approuvé',
            self::STATUS_CANCELLED => 'Annulé',
        ];

        return $labels[$this->status] ?? 'Inconnu';
    }

    /**
     * Get type label in French.
     */
    public function getTypeLabelAttribute()
    {
        $labels = [
            self::TYPE_INCREASE => 'Augmentation',
            self::TYPE_DECREASE => 'Diminution',
            self::TYPE_CORRECTION => 'Correction',
        ];

        return $labels[$this->type] ?? 'Inconnu';
    }

    /**
     * Get type with icon.
     */
    public function getTypeWithIconAttribute()
    {
        $types = [
            self::TYPE_INCREASE => [
                'label' => 'Augmentation',
                'icon' => 'fas fa-arrow-up',
                'color' => 'success'
            ],
            self::TYPE_DECREASE => [
                'label' => 'Diminution',
                'icon' => 'fas fa-arrow-down',
                'color' => 'danger'
            ],
            self::TYPE_CORRECTION => [
                'label' => 'Correction',
                'icon' => 'fas fa-edit',
                'color' => 'warning'
            ],
        ];

        return $types[$this->type] ?? [
            'label' => 'Inconnu',
            'icon' => 'fas fa-question',
            'color' => 'secondary'
        ];
    }

    /**
     * Get all available adjustment types.
     */
    public static function getAdjustmentTypes()
    {
        return [
            self::TYPE_INCREASE => 'Augmentation',
            self::TYPE_DECREASE => 'Diminution',
            self::TYPE_CORRECTION => 'Correction',
        ];
    }

    /**
     * Get all available adjustment statuses.
     */
    public static function getAdjustmentStatuses()
    {
        return [
            self::STATUS_PENDING => 'En attente',
            self::STATUS_APPROVED => 'Approuvé',
            self::STATUS_CANCELLED => 'Annulé',
        ];
    }

    /**
     * Get the number of products affected by this adjustment.
     */
    public function getProductCountAttribute()
    {
        return $this->items->count();
    }

    /**
     * Get the number of items with increases.
     */
    public function getIncreaseCountAttribute()
    {
        return $this->items->where('quantity_difference', '>', 0)->count();
    }

    /**
     * Get the number of items with decreases.
     */
    public function getDecreaseCountAttribute()
    {
        return $this->items->where('quantity_difference', '<', 0)->count();
    }

    /**
     * Get the number of items with no change.
     */
    public function getNoChangeCountAttribute()
    {
        return $this->items->where('quantity_difference', '=', 0)->count();
    }

    /**
     * Format the reference for display.
     */
    public function getFormattedReferenceAttribute()
    {
        return strtoupper($this->reference);
    }

    /**
     * Get human readable created date.
     */
    public function getCreatedAtForHumansAttribute()
    {
        return $this->created_at->diffForHumans();
    }

    /**
     * Get human readable approved date.
     */
    public function getApprovedAtForHumansAttribute()
    {
        return $this->approved_at ? $this->approved_at->diffForHumans() : null;
    }

    /**
     * Boot method to add model events.
     */
    protected static function boot()
    {
        parent::boot();

        // Auto-generate reference when creating
        static::creating(function ($adjustment) {
            if (empty($adjustment->reference)) {
                $adjustment->reference = static::generateReference();
            }
        });

        // Delete related items when adjustment is deleted
        static::deleting(function ($adjustment) {
            $adjustment->items()->delete();
        });
    }

    /**
     * Generate a unique reference.
     */
    public static function generateReference()
    {
        $lastAdjustment = static::orderBy('id', 'desc')->first();
        $nextNumber = $lastAdjustment ? intval(substr($lastAdjustment->reference, 3)) + 1 : 1;
        
        return 'ADJ' . str_pad($nextNumber, 6, '0', STR_PAD_LEFT);
    }
}