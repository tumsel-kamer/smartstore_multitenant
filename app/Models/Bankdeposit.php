<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BankDeposit extends Model
{
    use HasFactory, SoftDeletes;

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

    public function bankAccount()
    {
        return $this->belongsTo(BankAccount::class);
    }

    public function depositor()
    {
        return $this->belongsTo(User::class, 'deposited_by');
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}