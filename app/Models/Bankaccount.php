<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BankAccount extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
    'bank_name',
    'account_name', 
    'account_number',
    'account_type',
    'initial_balance',
    'current_balance',
    'currency',
    'contact_number',
    'bank_address',
    'notes',
    'is_active',
];

protected $casts = [
    'initial_balance' => 'decimal:2',
    'current_balance' => 'decimal:2', 
    'is_active' => 'boolean',
    'created_at' => 'datetime',
    'updated_at' => 'datetime',
];

    // Scope method
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function deposits()
    {
        return $this->hasMany(BankDeposit::class);
    }
    
    public function updateBalance($amount, $type = 'deposit')
    {
        if ($type === 'deposit') {
            $this->current_balance += $amount;
        } else {
            $this->current_balance -= $amount;
        }
        
        $this->save();
    }
    /**
 * Get the reconciliations for this bank account.
 */
public function reconciliations(): HasMany
{
    return $this->hasMany(BankReconciliation::class);
}

/**
 * Get the bank statements for this account.
 */
public function statements(): HasMany
{
    return $this->hasMany(BankStatement::class);
}

/**
 * Get the statement imports for this account.
 */
public function statementImports(): HasMany
{
    return $this->hasMany(BankStatementImport::class);
}

/**
 * Get the latest reconciliation for this account.
 */
public function latestReconciliation()
{
    return $this->reconciliations()->latest('statement_date')->first();
}

/**
 * Get completed reconciliations for this account.
 */
public function completedReconciliations(): HasMany
{
    return $this->reconciliations()->where('status', 'completed');
}

/**
 * Get unreconciled deposits for this account.
 */
public function unreconciledDeposits(): HasMany
{
    return $this->deposits()->whereDoesntHave('reconciliationDeposits');
}

/**
 * Get unmatched bank statements for this account.
 */
public function unmatchedStatements(): HasMany
{
    return $this->statements()->where('is_matched', false);
}
}