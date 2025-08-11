<?php

namespace App\Models;

use App\Enums\ActivityType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Models\Customer;
use Illuminate\Support\Facades\Auth;

class Activity extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'description',
        'icon',
        'icon_color',
        'amount',
        'amount_color',
        'type',
        'related_id',
        'related_type',
        'user_id',
        'metadata'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'metadata' => 'array',
        'type' => ActivityType::class,
    ];

    /**
     * Get the user that performed this activity.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the related model (polymorphic relationship)
     */
    public function related()
    {
        return $this->morphTo();
    }

    /**
     * Scope to get recent activities
     */
    public function scopeRecent($query, $limit = 10)
    {
        return $query->latest()->limit($limit);
    }

    /**
     * Scope to filter by activity type
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Get formatted amount with color class
     */
    public function getFormattedAmountAttribute()
    {
        if (!$this->amount) {
            return null;
        }

        return [
            'value' => number_format($this->amount, 2, ',', ' ') . ' €',
            'color' => $this->amount_color ?? 'text-success'
        ];
    }

    /**
     * Get the icon with default fallback
     */
    public function getIconAttribute($value)
    {
        return $value ?? 'fas fa-info-circle';
    }

    /**
     * Get the icon color with default fallback
     */
    public function getIconColorAttribute($value)
    {
        return $value ?? '#6c757d';
    }

    /**
     * Create a new sale activity
     */
    public static function createSaleActivity($sale, $user = null)
    {
        return self::create([
            'title' => 'Nouvelle vente #' . $sale->id,
            'description' => 'Vente de ' . $sale->items->count() . ' produit(s)',
            'icon' => 'fas fa-shopping-cart',
            'icon_color' => '#28a745',
            'amount' => $sale->total_amount,
            'amount_color' => 'text-success',
            'type' => ActivityType::Sale,
            'related_id' => $sale->id,
            'related_type' => Sale::class,
            'user_id' => ($user && $user->id) ? $user->id : Auth::id(),
        ]);
    }

    /**
     * Create a new return activity
     */
    public static function createReturnActivity($return, $user = null)
    {
        return self::create([
            'title' => 'Retour de produit',
            'description' => 'Retour effectué pour la vente #' . $return->sale_id,
            'icon' => 'fas fa-undo',
            'icon_color' => '#dc3545',
            'amount' => -$return->refund_amount,
            'amount_color' => 'text-danger',
            'type' => ActivityType::Return,
            'related_id' => $return->id,
            'related_type' => SaleReturn::class,
            'user_id' => ($user && $user->id) ? $user->id : Auth::id(),
        ]);
    }

    /**
     * Create a new product activity
     */
    public static function createProductActivity($product, $user = null)
    {
        return self::create([
            'title' => 'Nouveau produit ajouté',
            'description' => $product->name,
            'icon' => 'fas fa-box',
            'icon_color' => '#007bff',
            'type' => ActivityType::ProductAdd,
            'related_id' => $product->id,
            'related_type' => Product::class,
            'user_id' => ($user && $user->id) ? $user->id : Auth::id(),
        ]);
    }

    /**
     * Create a low stock alert activity
     */
    public static function createLowStockActivity($product, $user = null)
    {
        return self::create([
            'title' => 'Alerte stock faible',
            'description' => $product->name . ' (Stock: ' . $product->quantity . ')',
            'icon' => 'fas fa-exclamation-triangle',
            'icon_color' => '#ffc107',
            'type' => ActivityType::LowStockAlert,
            'related_id' => $product->id,
            'related_type' => Product::class,
            'user_id' => ($user && $user->id) ? $user->id : Auth::id(),
        ]);
    }

    /**
     * Create a new customer activity
     */
    public static function createCustomerActivity(Customer $customer, array $overrides = [])
    {
        $metadata = ActivityType::CustomerAdd->getMetadata();

        return self::create(array_merge([
            'title'        => $metadata['title'],
            'description'  => $customer->name,
            'icon'         => $metadata['icon'],
            'icon_color'   => $metadata['color'],
            'type'         => ActivityType::CustomerAdd,
            'related_id'   => $customer->id,
            'related_type' => get_class($customer),
            'user_id'      => Auth::id(),
        ], $overrides));
    }
}