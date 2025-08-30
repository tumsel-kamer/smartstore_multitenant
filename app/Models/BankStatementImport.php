<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BankStatementImport extends Model
{
    use HasFactory;

    protected $fillable = [
        'bank_account_id',
        'filename',
        'batch_id',
        'total_records',
        'imported_records',
        'matched_records',
        'import_config',
        'status',
        'error_message',
        'imported_by',
    ];

    protected $casts = [
        'import_config' => 'array',
    ];

    /**
     * The bank account this import belongs to
     */
    public function bankAccount(): BelongsTo
    {
        return $this->belongsTo(BankAccount::class);
    }

    /**
     * The user who imported the file
     */
    public function importedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'imported_by');
    }

    /**
     * Get status label for display
     */
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending' => 'En attente',
            'processing' => 'En cours',
            'completed' => 'Terminé',
            'failed' => 'Échoué',
            default => $this->status,
        };
    }

    /**
     * Get status color for badges
     */
    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'pending' => 'secondary',
            'processing' => 'warning',
            'completed' => 'success',
            'failed' => 'danger',
            default => 'secondary',
        };
    }

    /**
     * Get import progress percentage
     */
    public function getProgressPercentageAttribute(): int
    {
        if ($this->total_records == 0) {
            return 0;
        }
        return round(($this->imported_records / $this->total_records) * 100);
    }

    /**
     * Get match rate percentage
     */
    public function getMatchRateAttribute(): int
    {
        if ($this->imported_records == 0) {
            return 0;
        }
        return round(($this->matched_records / $this->imported_records) * 100);
    }

    /**
     * Check if import is completed
     */
    public function getIsCompletedAttribute(): bool
    {
        return $this->status === 'completed';
    }

    /**
     * Check if import failed
     */
    public function getIsFailedAttribute(): bool
    {
        return $this->status === 'failed';
    }

    /**
     * Scope for completed imports
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Scope for failed imports
     */
    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    /**
     * Mark import as completed
     */
    public function markCompleted(): void
    {
        $this->update(['status' => 'completed']);
    }

    /**
     * Mark import as failed
     */
    public function markFailed(string $errorMessage): void
    {
        $this->update([
            'status' => 'failed',
            'error_message' => $errorMessage,
        ]);
    }

    /**
     * Update import progress
     */
    public function updateProgress(int $importedRecords, int $matchedRecords = null): void
    {
        $data = ['imported_records' => $importedRecords];
        
        if ($matchedRecords !== null) {
            $data['matched_records'] = $matchedRecords;
        }

        $this->update($data);
    }
}

class BankReconciliationDeposit extends Model
{
    use HasFactory;

    protected $fillable = [
        'bank_reconciliation_id',
        'banking_deposit_id',
        'reconciled_amount',
        'notes',
    ];

    protected $casts = [
        'reconciled_amount' => 'decimal:2',
    ];

    /**
     * The reconciliation this deposit belongs to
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
}