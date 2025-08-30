<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BankAccount extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'account_name',
        'bank_name',
        'account_number',
        'account_type',
        'currency',
        'opening_balance',
        'current_balance',
        'contact_number',
        'bank_address',
        'is_active'
    ];

    protected $casts = [
        'opening_balance' => 'decimal:2',
        'current_balance' => 'decimal:2',
        'is_active' => 'boolean'
    ];

    // Add this scope method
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
}