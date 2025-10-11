<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReceivablePayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'receivable_id',
        'amount',
        'payment_method',
        'payment_date',
        'transaction_reference',
        'bank_account_id',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'payment_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Méthodes de paiement disponibles
     */
    public const PAYMENT_METHODS = [
        'cash' => 'Espèces',
        'bank_transfer' => 'Virement bancaire',
        'check' => 'Chèque',
        'mobile_money' => 'Mobile Money',
        'card' => 'Carte bancaire',
        'other' => 'Autre',
    ];

    /**
     * Relations
     */
    public function receivable(): BelongsTo
    {
        return $this->belongsTo(Receivable::class);
    }

    public function bankAccount(): BelongsTo
    {
        return $this->belongsTo(BankAccount::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Accesseurs
     */
    public function getPaymentMethodLabelAttribute(): string
    {
        return self::PAYMENT_METHODS[$this->payment_method] ?? $this->payment_method;
    }

    /**
     * Boot
     */
    protected static function boot()
    {
        parent::boot();

        // Après création d'un paiement, mettre à jour la créance
        static::created(function ($payment) {
            $payment->receivable->refresh();
            $payment->receivable->updateStatus();
            $payment->receivable->save();
        });

        // Si un paiement est supprimé, recalculer la créance
        static::deleted(function ($payment) {
            $receivable = $payment->receivable;
            $receivable->paid_amount -= $payment->amount;
            $receivable->updateStatus();
            $receivable->save();
        });
    }
}