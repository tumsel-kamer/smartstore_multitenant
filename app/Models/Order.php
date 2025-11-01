<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Enums\OrderStatusEnum; // Corrected: Use the correct enum for OrderReturnStatus
use App\Enums\OrderReturnStatusEnum;

class Order extends Model
{
    use HasFactory;
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'order_number',
        'customer_id',
        'user_id',
        'status',
        'payment_status',
        'payment_method',
        'order_date',
        'shipping_address',
        'billing_address',
        'total_amount',
        'tax_amount',
        'discount_amount',
        'shipping_amount',
        'grand_total',
        'notes',
    ];

    protected $casts = [
        'status' => OrderStatusEnum::class,
        'order_date' => 'datetime',
        'total_amount' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'shipping_amount' => 'decimal:2',
        'grand_total' => 'decimal:2',
    ];

    /**
     * Relation avec le client
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Relation avec l'utilisateur (vendeur)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation avec les articles de commande
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Alias pour orderItems (pour compatibilité)
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Relation avec les retours de commande
     */
    public function returns(): HasMany
    {
        return $this->hasMany(OrderReturn::class);
    }

    /**
     * Relation avec les produits via les orderItems
     */
    public function products(): HasManyThrough
    {
        return $this->hasManyThrough(
            Product::class,
            OrderItem::class,
            'order_id', // Clé étrangère dans OrderItem
            'id', // Clé primaire dans Product
            'id', // Clé primaire dans Order
            'product_id' // Clé étrangère dans OrderItem
        );
    }

    /**
     * Accessor pour le statut formaté
     */
    public function getStatusLabelAttribute(): string
    {
        return $this->status->label();
    }

    /**
     * Accessor pour la classe CSS du badge de statut
     */
    public function getStatusBadgeClassAttribute(): string
    {
        return $this->status->badgeClass();
    }

    /**
     * Vérifie si la commande peut être retournée
     */
    public function canBeReturned(): bool
    { 
        return $this->status === OrderStatusEnum::DELIVERED
            || $this->status === OrderStatusEnum::SHIPPED; 
    }

    /**
     * Vérifie si la commande a des retours en attente
     */
    public function hasPendingReturns(): bool
    {
        return $this->returns()
            ->where('status', OrderReturnStatusEnum::PENDING)
            ->exists();
    }

    /**
     * Scope pour les commandes actives
     */
    public function scopeActive($query)
    {
        return $query->whereIn('status', OrderStatusEnum::activeStatuses());
    }

    /**
     * Scope pour les commandes terminées
     */
    public function scopeCompleted($query)
    {
        return $query->whereIn('status', OrderStatusEnum::completedStatuses());
    }

    /**
     * Scope pour les commandes par statut
     */
    public function scopeByStatus($query, OrderStatusEnum $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope pour les commandes éligibles aux retours
     */
    public function scopeRetournable($query)
    {
        return $query->whereIn('status', [
            OrderStatusEnum::DELIVERED,
            OrderStatusEnum::SHIPPED
        ]);
    }
}