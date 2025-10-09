<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Quote extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'document_type',
        'reference',
        'customer_id',
        'user_id', // ← CHANGÉ
        'quote_date', // ← CHANGÉ
        'valid_until',
        'subtotal',
        'tax_amount',
        'total_amount', // ← CHANGÉ
        'notes',
        'status',
    ];

    protected $casts = [
        'quote_date' => 'date',
        'valid_until' => 'date',
        'subtotal' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    // Relations
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class); // ← CHANGÉ
    }

    public function items()
    {
        return $this->hasMany(QuoteItem::class);
    }
};

