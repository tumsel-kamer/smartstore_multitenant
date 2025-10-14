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
        'user_id',
        'quote_date',
        'valid_until',
        'subtotal',
        'apply_tax',        // ← NOUVEAU
        'tax_amount',
        'total_amount',
        'notes',
        'status',
    ];

    protected $casts = [
        'quote_date' => 'date',
        'valid_until' => 'date',
        'subtotal' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'apply_tax' => 'boolean',  // ← NOUVEAU
    ];

    // Status constants
    const STATUS_DRAFT = 'draft';
    const STATUS_SENT = 'sent';
    const STATUS_ACCEPTED = 'accepted';
    const STATUS_REJECTED = 'rejected';
    const STATUS_EXPIRED = 'expired';
    const STATUS_CONVERTED = 'converted';
    
    public static function getStatuses(): array
    {
        return [
            self::STATUS_DRAFT => 'Brouillon',
            self::STATUS_SENT => 'Envoyé',
            self::STATUS_ACCEPTED => 'Accepté',
            self::STATUS_REJECTED => 'Rejeté',
            self::STATUS_EXPIRED => 'Expiré',
            self::STATUS_CONVERTED => 'Converti',
        ];
    }

    // Relations
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(QuoteItem::class);
    }

    public function isExpired(): bool
    {
        if (!$this->valid_until) {
            return false;
        }
        
        if (in_array($this->status, [self::STATUS_EXPIRED, self::STATUS_CONVERTED])) {
            return $this->status === self::STATUS_EXPIRED;
        }
        
        return $this->valid_until->isPast();
    }
    
    public function checkAndMarkAsExpired(): bool
    {
        if ($this->isExpired() && $this->status !== self::STATUS_EXPIRED) {
            $this->update(['status' => self::STATUS_EXPIRED]);
            return true;
        }
        
        return false;
    }

    // ← NOUVEAU : Méthode helper pour le calcul de TVA
    public function calculateTotals(float $subtotal, bool $applyTax = true): array
    {
        $taxRate = 0.1925; // 19.25%
        $taxAmount = $applyTax ? $subtotal * $taxRate : 0;
        $totalAmount = $subtotal + $taxAmount;

        return [
            'subtotal' => $subtotal,
            'tax_amount' => $taxAmount,
            'total_amount' => $totalAmount,
        ];
    }
}