<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Enums\SaleStatus;

class Sale extends Model
{
    use SoftDeletes;
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'customer_id',
        'user_id',
        'sale_date',
        'subtotal',
        'discount_percentage',
        'discount_amount',
        'tax_percentage',
        'tax_amount',
        'total_amount',
        'notes',
        'status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'status' => SaleStatus::class,
        'sale_date' => 'date',
        'subtotal' => 'decimal:2',
        'discount_percentage' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'tax_percentage' => 'decimal:2',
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
        return $this->hasMany(SaleItem::class);
    }

    // Méthode pour recalculer les totaux de la vente
    public function calculateTotal(): void
    {
        // Eager load items to avoid N+1 queries if not already loaded.
        $this->loadMissing('items');

        // 1. Calculate Subtotal from the sale's actual items.
        $subtotal = $this->items->sum(function ($item) {
            return $item->unit_price * $item->quantity;
        });

        // 2. Calculate Discount Amount based on the new subtotal.
        $discountAmount = $subtotal * ($this->discount_percentage / 100);

        // 3. Calculate Tax Amount.
        $subtotalAfterDiscount = $subtotal - $discountAmount;
        $taxAmount = 0;
        // The 'apply_tax' field is implicitly handled by checking if tax_percentage > 0.
        if ($this->tax_percentage > 0) {
            $taxAmount = $subtotalAfterDiscount * ($this->tax_percentage / 100);
        }

        // 4. Calculate the final total amount.
        $totalAmount = $subtotalAfterDiscount + $taxAmount;

        // 5. Update the sale model instance with the authoritative server-side values.
        $this->subtotal = $subtotal;
        $this->discount_amount = $discountAmount;
        $this->tax_amount = $taxAmount;
        $this->total_amount = $totalAmount;

        // 6. Save the final, correct values to the database.
        $this->save();
    }

    // App/Models/Sale.php - Ajout de la relation
    // Ajoutez cette méthode dans votre modèle Sale existant
    public function returns()
        {
            return $this->hasMany(SaleReturn::class);
        }

    // App/Models/Product.php - Ajout de la relation
    // Ajoutez cette méthode dans votre modèle Product existant
    public function saleReturns()
    {
        return $this->hasMany(SaleReturn::class);
    }
}