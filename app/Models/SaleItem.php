<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SaleItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'sale_id',
        'product_id',
        'quantity',
        'unit_price',
        'total_price',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'unit_price' => 'decimal:2',
        'total_price' => 'decimal:2',
    ];

    /**
     * Get the quantity of this item that is still available to be returned.
     * 
     * This accessor calculates the quantity available for return by subtracting
     * non-rejected returns from the original quantity sold.
     * 
     * @return \Illuminate\Database\Eloquent\Casts\Attribute
     */
    protected function availableForReturn(): Attribute
    {
        return Attribute::make(
            get: function($value, $attributes) {
                $alreadyReturned = $this->returns()
                    ->where('status', '!=', 'rejected')
                    ->sum('quantity_returned');
                return max(0, $attributes['quantity'] - $alreadyReturned);
            }
        );
    }

    /**
     * Relation avec la vente
     */
    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    /**
     * Relation avec le produit
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Calculer le prix total automatiquement
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($saleItem) {
            $saleItem->total_price = $saleItem->quantity * $saleItem->unit_price;
        });
    }

    // App/Models/SaleItem.php - Ajout de la relation
    // Ajoutez cette méthode dans votre modèle SaleItem existant
    public function returns()
    {
        return $this->hasMany(SaleReturn::class);
    }
}