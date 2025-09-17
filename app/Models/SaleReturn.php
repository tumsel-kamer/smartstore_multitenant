<?php

// App/Models/SaleReturn.php
namespace App\Models;

use App\Enums\SaleReturnReason;
use App\Enums\SaleReturnStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class SaleReturn extends Model
{
    use HasFactory;

    protected $fillable = [
        'sale_id',
        'sale_item_id', 
        'product_id',
        'processed_by_user_id',
        'processed_at',
        'quantity_returned',
        'refund_amount',
        'reason',
        'status'
    ];

    protected $casts = [
        'status' => SaleReturnStatus::class,
        'reason' => SaleReturnReason::class,
        'refund_amount' => 'decimal:2',
        'quantity_returned' => 'integer',
        'processed_at' => 'datetime',
    ];

    // Relations
    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function saleItem()
    {
        return $this->belongsTo(SaleItem::class);
    }

    public function processedBy()
    {
        return $this->belongsTo(User::class, 'processed_by_user_id');
    }

    // Scopes
    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', SaleReturnStatus::PENDING);
    }

    public function scopeCompleted(Builder $query): Builder
    {
        return $query->where('status', SaleReturnStatus::COMPLETED);
    }

    public function scopeRejected(Builder $query): Builder
    {
        return $query->where('status', SaleReturnStatus::REJECTED);
    }

    // Accessors
    public function getFormattedStatusAttribute(): string
    {
        return $this->status?->label() ?? 'N/A';
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return $this->status?->badgeClass() ?? 'bg-secondary text-white';
    }

    public function getFormattedReasonAttribute(): string
    {
        return $this->reason?->label() ?? 'N/A';
    }

    public function getReasonBadgeClassAttribute(): string
    {
        return $this->reason?->badgeClass() ?? 'bg-secondary text-white';
    }

    public function getAgeInDaysAttribute(): int
    {
        return $this->created_at ? $this->created_at->diffInDays(now()) : 0;
    }

    public function getAgeBadgeClassAttribute(): string
    {
        $days = $this->age_in_days;

        if ($days >= 7) {
            return 'bg-danger';
        }

        if ($days >= 3) {
            return 'bg-warning';
        }

        return 'bg-success';
    }
}