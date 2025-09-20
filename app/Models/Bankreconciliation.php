<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class BankReconciliation extends Model
{
    use HasFactory;

    protected $fillable = [
        'bank_account_id', 
        'statement_date',
        'ending_balance',
        'reconciled_by'
    ];

    public function bankAccount()
    {
        return $this->belongsTo(BankAccount::class);
    }

    public function reconciledBy()
    {
        return $this->belongsTo(User::class, 'reconciled_by');
    }

    /**
    * Get the reconciliation deposits for this reconciliation.
    */
    public function reconciliationDeposits(): HasMany
    {
        return $this->hasMany(BankReconciliationDeposit::class);
    }

    /**
     * Get the deposits through the reconciliation deposits pivot table.
     */
    public function deposits(): HasManyThrough
    {
        return $this->hasManyThrough(
            BankDeposit::class,
            BankReconciliationDeposit::class,
            'bank_reconciliation_id', // Foreign key on reconciliation_deposits table
            'id', // Foreign key on deposits table
            'id', // Local key on reconciliations table
            'banking_deposit_id' // Local key on reconciliation_deposits table
        );
    }

    /**
     * Get statistics for this reconciliation.
     */
    public function getStatistics(): array
    {
        return [
            'total_deposits' => $this->reconciliationDeposits()->count(),
            'total_amount' => $this->reconciliationDeposits()->sum('reconciled_amount'),
            'average_deposit_amount' => $this->reconciliationDeposits()->avg('reconciled_amount'),
            'discrepancies_count' => count($this->discrepancies ?? []),
            'match_rate' => $this->ending_balance > 0 
                ? round(($this->reconciled_amount / $this->ending_balance) * 100, 2) 
                : 0,
        ];
    }
}