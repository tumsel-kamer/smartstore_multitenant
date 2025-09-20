<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BankStatement extends Model
{
    use HasFactory;

    protected $fillable = [
        'bank_account_id',
        'transaction_date',
        'description',
        'amount',
        'transaction_type',
        'reference',
        'is_matched',
        'matched_deposit_id',
        'import_batch',
    ];

    protected $casts = [
        'transaction_date' => 'date',
        'amount' => 'decimal:2',
        'is_matched' => 'boolean',
    ];

    /**
     * The bank account this statement belongs to
     */
    public function bankAccount(): BelongsTo
    {
        return $this->belongsTo(BankAccount::class);
    }

    /**
     * The matched deposit if any
     */
    public function matchedDeposit(): BelongsTo
    {
        return $this->belongsTo(BankDeposit::class, 'matched_deposit_id');
    }

    /**
     * Get formatted amount with color
     */
    public function getFormattedAmountAttribute(): string
    {
        $formatted = number_format(abs($this->amount), 2, ',', ' ') . ' €';
        return $this->amount >= 0 ? $formatted : '-' . $formatted;
    }

    /**
     * Get amount color class
     */
    public function getAmountColorAttribute(): string
    {
        return $this->amount >= 0 ? 'amount-positive' : 'amount-negative';
    }

    /**
     * Get transaction type label
     */
    public function getTransactionTypeLabelAttribute(): string
    {
        return match($this->transaction_type) {
            'deposit' => 'Dépôt',
            'withdrawal' => 'Retrait',
            default => ucfirst($this->transaction_type),
        };
    }

    /**
     * Get match status badge
     */
    public function getMatchStatusBadgeAttribute(): string
    {
        if ($this->is_matched) {
            return '<span class="badge badge-matched">Rapproché</span>';
        } else {
            return '<span class="badge badge-discrepancy">Non rapproché</span>';
        }
    }

    /**
     * Scope for unmatched statements
     */
    public function scopeUnmatched($query)
    {
        return $query->where('is_matched', false);
    }

    /**
     * Scope for matched statements
     */
    public function scopeMatched($query)
    {
        return $query->where('is_matched', true);
    }

    /**
     * Scope for deposits only
     */
    public function scopeDeposits($query)
    {
        return $query->where('transaction_type', 'deposit');
    }

    /**
     * Scope for withdrawals only
     */
    public function scopeWithdrawals($query)
    {
        return $query->where('transaction_type', 'withdrawal');
    }

    /**
     * Mark as matched with a deposit
     */
    public function markMatched(int $depositId): void
    {
        $this->update([
            'is_matched' => true,
            'matched_deposit_id' => $depositId,
        ]);
    }

    /**
     * Mark as unmatched
     */
    public function markUnmatched(): void
    {
        $this->update([
            'is_matched' => false,
            'matched_deposit_id' => null,
        ]);
    }
}