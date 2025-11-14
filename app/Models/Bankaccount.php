<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany; // This line is already present, no change needed here.
use App\Models\BankDeposit;
use App\Models\BankWithdrawal;

class BankAccount extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'bank_name',
        'account_number',
        'account_type',
        'currency',
        'current_balance',
        'initial_balance',
        'notes',
        'is_active',
    ];

    protected $casts = [
        'current_balance' => 'decimal:2',
        'initial_balance' => 'decimal:2',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get all deposits for this bank account
     */
    public function deposits(): HasMany
    {
        return $this->hasMany(BankDeposit::class);
    }

    /**
     * Get all withdrawals for this bank account
     */
    public function withdrawals(): HasMany
    {
        return $this->hasMany(BankWithdrawal::class);
    }

    /**
     * Get all transactions (deposits + withdrawals) for this bank account
     */
    public function transactions()
    {
        return $this->deposits()->union($this->withdrawals()->getQuery());
    }

    /**
     * Scope to get only active accounts
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Get total deposits amount
     */
    public function getTotalDepositsAttribute()
    {
        return $this->deposits()->sum('amount');
    }

    /**
     * Get total withdrawals amount
     */
    public function getTotalWithdrawalsAttribute()
    {
        return $this->withdrawals()->sum('amount');
    }

    /**
     * Calculate current balance based on initial balance and transactions
     */
    public function calculateBalance()
    {
        $totalDeposits = $this->deposits()->where('status', 'completed')->sum('amount');
        $totalWithdrawals = $this->withdrawals()->where('status', 'completed')->sum('amount');
        
        return $this->initial_balance + $totalDeposits - $totalWithdrawals;
    }

    /**
     * Update current balance
     */
    public function updateBalance()
    {
        $this->current_balance = $this->calculateBalance();
        $this->save();
    }
}