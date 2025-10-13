<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'quantity',
        'unit_price',
        'total_price',
    ];

    protected $attributes = [
        'unit_price' => 0,
        'total_price' => 0,
        'quantity' => 1,
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'total_price' => 'decimal:2',
        'quantity' => 'integer',
    ];

    /**
     * Relation avec la commande
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Relation avec le produit
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Boot method pour calculs automatiques
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($orderItem) {
            self::calculatePrices($orderItem);
        });

        static::updating(function ($orderItem) {
            self::calculatePrices($orderItem);
        });
    }

    /**
     * Calculer les prix automatiquement
     */
    private static function calculatePrices($orderItem): void
    {
        // Si unit_price n'est pas défini mais qu'on a un produit, utiliser son prix
        if (empty($orderItem->unit_price) && $orderItem->product_id) {
            $product = Product::find($orderItem->product_id);
            if ($product) {
                $orderItem->unit_price = $product->price;
            }
        }

        // S'assurer que unit_price a une valeur
        if (empty($orderItem->unit_price)) {
            $orderItem->unit_price = 0;
        }

        // S'assurer que quantity a une valeur
        if (empty($orderItem->quantity)) {
            $orderItem->quantity = 1;
        }

        // Calculer le total_price
        $orderItem->total_price = $orderItem->quantity * $orderItem->unit_price;
    }

    /**
     * Accessor pour unit_price - garantir qu'il n'est jamais null
     */
    public function getUnitPriceAttribute($value): float
    {
        return (float) ($value ?? 0);
    }

    /**
     * Accessor pour total_price - garantir qu'il n'est jamais null
     */
    public function getTotalPriceAttribute($value): float
    {
        return (float) ($value ?? 0);
    }
}