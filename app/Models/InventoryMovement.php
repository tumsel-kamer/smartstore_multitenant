<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryMovement extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'user_id',
        'sale_id',
        'purchase_order_id',
        'type',
        'quantity',
        'stock_before',
        'stock_after',
        'reference',
        'reason',
        'notes',
        'movement_date',
        'source_location',
        'destination_location',
        'unit_cost',
        'total_cost',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'stock_before' => 'integer',
        'stock_after' => 'integer',
        'movement_date' => 'datetime',
        'unit_cost' => 'decimal:2',
        'total_cost' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relation avec le produit
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Relation avec l'utilisateur
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation avec la vente
     */
    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    /**
     * Relation avec la commande d'achat
     */
    public function purchaseOrder(): BelongsTo
    {
        return $this->belongsTo(PurchaseOrder::class);
    }

    /**
     * Scope pour les mouvements d'entrée
     */
    public function scopeIncoming($query)
    {
        return $query->where('type', 'in');
    }

    /**
     * Scope pour les mouvements de sortie
     */
    public function scopeOutgoing($query)
    {
        return $query->where('type', 'out');
    }

    /**
     * Scope pour une période donnée
     */
    public function scopeInPeriod($query, $startDate, $endDate)
    {
        return $query->whereBetween('movement_date', [$startDate, $endDate]);
    }

    /**
     * Scope pour un produit spécifique
     */
    public function scopeForProduct($query, $productId)
    {
        return $query->where('product_id', $productId);
    }

    /**
     * Vérifier si c'est un mouvement d'entrée
     */
    public function isIncoming(): bool
    {
        return $this->type === 'in';
    }

    /**
     * Vérifier si c'est un mouvement de sortie
     */
    public function isOutgoing(): bool
    {
        return $this->type === 'out';
    }

    /**
     * Obtenir l'icône selon le type de mouvement
     */
    public function getIconAttribute(): string
    {
        return match($this->type) {
            'in' => '📥',
            'out' => '📤',
            'adjustment' => '📊',
            'transfer' => '🔄',
            'return' => '↩️',
            default => '📦',
        };
    }

    /**
     * Obtenir la couleur selon le type de mouvement
     */
    public function getColorAttribute(): string
    {
        return match($this->type) {
            'in' => 'success',
            'out' => 'warning',
            'adjustment' => 'info',
            'transfer' => 'primary',
            'return' => 'secondary',
            default => 'dark',
        };
    }

    /**
     * Calculer le coût total automatiquement
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($movement) {
            if ($movement->unit_cost && $movement->quantity) {
                $movement->total_cost = $movement->unit_cost * abs($movement->quantity);
            }
        });
    }
}