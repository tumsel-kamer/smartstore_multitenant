<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuoteItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'quote_id',
        'product_id', // Rendre nullable si nécessaire
        'description',
        'quantity', 
        'unit_price',
        'total_price',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'unit_price' => 'decimal:2',
        'total_price' => 'decimal:2',
    ];

    public function quote(): BelongsTo
    {
        return $this->belongsTo(Quote::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function calculateTotal(): float
    {
        return $this->quantity * $this->unit_price;
    }

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($item) {
            $item->total_price = $item->calculateTotal();
            
            // Si product_id est vide mais description existe, on peut le laisser null
            if (empty($item->product_id) && !empty($item->description)) {
                // Optionnel: chercher un produit par nom
                $product = Product::where('name', $item->description)->first();
                if ($product) {
                    $item->product_id = $product->id;
                }
            }
        });
    }
}