<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PurchaseOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference',
        'supplier_id',
        'user_id',
        'order_date',
        'expected_date',
        'status',
        'subtotal',
        'tax_amount',
        'total_amount',
        'notes',
        'shipping_address',
    ];

    protected $casts = [
        'order_date' => 'date',
        'expected_date' => 'date',
        'subtotal' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relation avec le fournisseur
     */
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    /**
     * Relation avec l'utilisateur
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation avec les articles de commande
     */
    public function items(): HasMany
    {
        return $this->hasMany(PurchaseOrderItem::class);
    }

    /**
     * Générer une référence automatique
     */
    public static function generateReference(): string
    {
        $prefix = 'CMD';
        $year = date('Y');
        $month = date('m');
        
        $lastOrder = static::whereYear('created_at', $year)
                         ->whereMonth('created_at', $month)
                         ->orderBy('id', 'desc')
                         ->first();

        $number = $lastOrder ? (int)substr($lastOrder->reference, -4) + 1 : 1;

        return $prefix . $year . $month . str_pad($number, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Calculer le total de la commande
     */
    public function calculateTotals(): void
    {
        $subtotal = $this->items->sum(function ($item) {
            return $item->quantity * $item->unit_price;
        });

        $taxAmount = $subtotal * 0.18; // 18% de taxe

        $this->update([
            'subtotal' => $subtotal,
            'tax_amount' => $taxAmount,
            'total_amount' => $subtotal + $taxAmount,
        ]);
    }

    /**
     * Vérifier si la commande peut être modifiée
     */
    public function canBeModified(): bool
    {
        return in_array($this->status, ['pending', 'draft']);
    }

    /**
     * Marquer comme reçue
     */
    public function markAsReceived(): bool
    {
        return $this->update(['status' => 'received']);
    }

    /**
     * Marquer comme annulée
     */
    public function markAsCancelled(): bool
    {
        return $this->update(['status' => 'cancelled']);
    }
}