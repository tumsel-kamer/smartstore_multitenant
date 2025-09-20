<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BankDeposit extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'bank_deposits'; // Make sure this matches your actual table name

    protected $fillable = [
        'reference',
        'bank_account_id',
        'amount',
        'deposit_date',
        'method',
        'status',
        'description',
        'deposited_by',
        'verified_by',
        'verified_at',
        'proof_document'
    ];

    protected $casts = [
        'deposit_date' => 'datetime',
        'verified_at' => 'datetime',
        'amount' => 'decimal:2'
    ];

    /**
     * Get the bank account that owns this deposit
     */
    public function bankAccount(): BelongsTo
    {
        return $this->belongsTo(BankAccount::class);
    }

    /**
     * Get the user who made this deposit
     */
    public function depositor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'deposited_by');
    }

    /**
     * Get the user who verified this deposit
     */
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    /**
     * Get the reconciliation deposits associated with this deposit
     * This handles the many-to-many relationship through the pivot table
     */
    public function reconciliationDeposits(): HasMany
    {
        return $this->hasMany(BankReconciliationDeposit::class, 'banking_deposit_id');
    }

    /**
     * Get the reconciliations this deposit is associated with
     * This provides direct access to reconciliations through the pivot
     */
    public function reconciliations()
    {
        return $this->belongsToMany(BankReconciliation::class, 'bank_reconciliation_deposits', 'banking_deposit_id', 'bank_reconciliation_id')
            ->withPivot(['reconciled_amount', 'notes'])
            ->withTimestamps();
    }

    /**
     * Get the sale associated with this deposit (if applicable)
     */
    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    /**
     * Get the customer associated with this deposit (if applicable)
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Check if this deposit has been reconciled
     */
    public function getIsReconciledAttribute(): bool
    {
        return $this->reconciliationDeposits()->exists();
    }

    /**
     * Get the reconciled amount (may differ from original amount)
     */
    public function getReconciledAmountAttribute(): float
    {
        return $this->reconciliationDeposits()->sum('reconciled_amount') ?: 0;
    }

    /**
     * Get formatted amount for display
     */
    public function getFormattedAmountAttribute(): string
    {
        return number_format($this->amount, 2, ',', ' ') . ' €';
    }

    /**
     * Get status color for badges
     */
    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'pending' => 'warning',
            'verified' => 'success',
            'cancelled' => 'danger',
            'reconciled' => 'info',
            default => 'secondary',
        };
    }

    /**
     * Get status label for display
     */
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending' => 'En attente',
            'verified' => 'Vérifié',
            'cancelled' => 'Annulé',
            'reconciled' => 'Réconcilié',
            default => $this->status,
        };
    }

    /**
     * Scope for unreconciled deposits
     */
    public function scopeUnreconciled($query)
    {
        return $query->whereDoesntHave('reconciliationDeposits');
    }

    /**
     * Scope for reconciled deposits
     */
    public function scopeReconciled($query)
    {
        return $query->whereHas('reconciliationDeposits');
    }

    /**
     * Scope for verified deposits
     */
    public function scopeVerified($query)
    {
        return $query->where('status', 'verified');
    }

    /**
     * Scope for pending deposits
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

/**
 * Check if this deposit has been reconciled.
 */
public function isReconciled(): bool
{
    return $this->reconciliationDeposits()->exists();
}

/**
 * Get the latest reconciliation for this deposit.
 */
public function latestReconciliation(): ?BankReconciliation
{
    $reconciliationDeposit = $this->reconciliationDeposits()
        ->with('bankReconciliation')
        ->latest()
        ->first();
    
    return $reconciliationDeposit ? $reconciliationDeposit->bankReconciliation : null;
}
}