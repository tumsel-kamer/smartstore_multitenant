<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Quote extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'quote_number',
        'customer_id',
        'user_id',
        'quote_date',
        'valid_until',
        'status',
        'subtotal_amount',
        'discount_amount',
        'tax_amount',
        'total_amount',
        'notes',
        'terms',
        'payment_terms',
    ];

    protected $casts = [
        'quote_date' => 'date',
        'valid_until' => 'date',
        'subtotal_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(QuoteItem::class);
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class, 'quote_id');
    }

    // Génération automatique du numéro de devis
    public static function generateQuoteNumber(): string
    {
        $prefix = 'DEV';
        $year = date('Y');
        $month = date('m');
        
        $lastQuote = static::whereYear('created_at', $year)
                          ->whereMonth('created_at', $month)
                          ->orderBy('id', 'desc')
                          ->first();

        $number = $lastQuote ? (int)substr($lastQuote->quote_number, -4) + 1 : 1;

        return $prefix . '-' . $year . $month . '-' . str_pad($number, 4, '0', STR_PAD_LEFT);
    }

    // Vérifier si le devis est expiré
    public function isExpired(): bool
    {
        return $this->valid_until && $this->valid_until->isPast() && $this->status === 'pending';
    }

    // Marquer comme expiré
    public function markAsExpired(): void
    {
        if ($this->isExpired()) {
            $this->update(['status' => 'expired']);
        }
    }

    // Convertir en vente
    public function convertToSale(array $saleData = []): Sale
    {
        $sale = Sale::create(array_merge([
            'customer_id' => $this->customer_id,
            'user_id' => auth()->id(),
            'quote_id' => $this->id,
            'sale_date' => now(),
            'subtotal' => $this->subtotal_amount,
            'discount_amount' => $this->discount_amount,
            'tax_amount' => $this->tax_amount,
            'total_amount' => $this->total_amount,
            'notes' => $this->notes,
            'status' => 'completed',
        ], $saleData));

        // Copier les items
        foreach ($this->items as $quoteItem) {
            $sale->items()->create([
                'product_id' => $quoteItem->product_id,
                'quantity' => $quoteItem->quantity,
                'unit_price' => $quoteItem->unit_price,
                'total_price' => $quoteItem->total_price,
            ]);
        }

        // Marquer le devis comme converti
        $this->update(['status' => 'converted']);

        return $sale;
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($quote) {
            if (!$quote->quote_number) {
                $quote->quote_number = static::generateQuoteNumber();
            }
            if (!$quote->quote_date) {
                $quote->quote_date = now();
            }
            if (!$quote->valid_until) {
                $quote->valid_until = now()->addDays(30);
            }
        });
    }
}