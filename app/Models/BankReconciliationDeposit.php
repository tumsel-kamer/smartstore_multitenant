<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BankReconciliationDeposit extends Model
{
    use HasFactory;

    protected $table = 'bank_reconciliation_deposits';

    protected $fillable = [
        'bank_reconciliation_id',
        'banking_deposit_id',
        'reconciled_amount',
        'notes',
    ];

    protected $casts = [
        'reconciled_amount' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * The reconciliation this deposit belongs to
     */
    public function bankReconciliation(): BelongsTo
    {
        return $this->belongsTo(BankReconciliation::class);
    }

    /**
     * Alternative method name for backward compatibility
     */
    public function reconciliation(): BelongsTo
    {
        return $this->belongsTo(BankReconciliation::class, 'bank_reconciliation_id');
    }

    /**
     * The deposit being reconciled
     */
    public function deposit(): BelongsTo
    {
        return $this->belongsTo(BankDeposit::class, 'banking_deposit_id');
    }

    /**
     * Get formatted reconciled amount
     */
    public function getFormattedReconciledAmountAttribute(): string
    {
        return number_format($this->reconciled_amount, 2, ',', ' ') . ' €';
    }

    /**
     * Alternative formatted amount method
     */
    public function getFormattedAmountAttribute(): string
    {
        return number_format($this->reconciled_amount, 2);
    }

    /**
     * Check if amount differs from original deposit
     */
    public function getHasDifferenceAttribute(): bool
    {
        return abs($this->reconciled_amount - $this->deposit->amount) > 0.01;
    }

    /**
     * Get the difference amount
     */
    public function getDifferenceAmountAttribute(): float
    {
        return $this->reconciled_amount - $this->deposit->amount;
    }

    /**
     * Check if this reconciliation deposit has any discrepancies
     */
    public function hasDiscrepancy(): bool
    {
        if (!$this->deposit) {
            return false;
        }
        
        return abs($this->reconciled_amount - $this->deposit->amount) > 0.01;
    }

    /**
     * Get the discrepancy amount if any
     */
    public function getDiscrepancyAmount(): float
    {
        if (!$this->deposit) {
            return 0.0;
        }
        
        return $this->reconciled_amount - $this->deposit->amount;
    }

    /**
     * Scope to get reconciliation deposits for a specific reconciliation
     */
    public function scopeForReconciliation($query, $reconciliationId)
    {
        return $query->where('bank_reconciliation_id', $reconciliationId);
    }

    /**
     * Scope to get reconciliation deposits for a specific deposit
     */
    public function scopeForDeposit($query, $depositId)
    {
        return $query->where('banking_deposit_id', $depositId);
    }
}