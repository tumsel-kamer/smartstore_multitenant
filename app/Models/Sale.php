<?php

namespace App\Models;

use App\Traits\HasOwnershipPermissions;
use App\Traits\HasLimitedPermissions;
use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToStore;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Scopes\StoreScope;

class Sale extends Model
{
    use SoftDeletes, HasOwnershipPermissions, HasLimitedPermissions, BelongsToStore;

    protected $fillable = [
        'reference',
        'customer_id',
        'user_id',
        'store_id', 
        'quote_id',
        'sale_date',
        'subtotal',
        'discount_percent',
        'discount_amount',
        'tax_amount',
        'total_amount',
        'payment_method',
        'payment_status',
        'status',
        'notes',
    ];

    protected $casts = [
        'sale_date' => 'datetime',
        'subtotal' => 'decimal:2',
        'discount_percent' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // === RELATIONS ===

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function quote(): BelongsTo
    {
        return $this->belongsTo(Quote::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    public function returns(): HasMany
    {
        return $this->hasMany(SaleReturn::class);
    }

    /**
     * Relation avec les créances
     */
    public function receivable(): HasOne
    {
        return $this->hasOne(Receivable::class);
    }

    /**
     * Vérifier si la vente a une créance
     */
    public function hasReceivable(): bool
    {
        return $this->receivable()->exists();
    }

    // === MÉTHODES D'AUTORISATION PERSONNALISÉES ===

    /**
     * Vérifie si l'utilisateur peut voir les bénéfices de cette vente
     */
    public function canViewProfitsBy($user = null): bool
    {
        $user = $user ?: auth()->user();
        
        if (!$user) {
            return false;
        }

        // Super admin peut tout voir
        if ($user->hasRole('super-admin')) {
            return true;
        }

        // Permission de voir les bénéfices
        return $user->can('voir-benefices-ventes');
    }

    /**
     * Vérifie si l'utilisateur peut appliquer une remise à cette vente
     */
    public function canApplyDiscountBy($user = null, float $discountPercent = 0): bool
    {
        $user = $user ?: auth()->user();
        
        if (!$user) {
            return false;
        }

        // Doit pouvoir modifier la vente d'abord
        if (!$this->canBeModifiedBy($user)) {
            return false;
        }

        // Super admin peut tout
        if ($user->hasRole('super-admin')) {
            return true;
        }

        // Permission de remise illimitée
        if ($user->can('appliquer-remises-ventes')) {
            return true;
        }

        // Permission de remise limitée (max 10%)
        if ($user->can('appliquer-remises-limitees-ventes')) {
            return $discountPercent <= 10;
        }

        return false;
    }

    /**
     * Vérifie si l'utilisateur peut générer des factures pour cette vente
     */
    public function canGenerateReceiptBy($user = null): bool
    {
        $user = $user ?: auth()->user();
        
        if (!$user) {
            return false;
        }

        // Doit pouvoir accéder à la vente
        $canAccess = $user->hasRole('super-admin') || 
                    $user->can('voir-ventes') || 
                    ($user->can('voir-propres-ventes') && $this->isOwnedBy($user));

        if (!$canAccess) {
            return false;
        }

        // Permission de générer des factures
        return $user->can('generer-factures-ventes');
    }

    // === MÉTHODES MÉTIER ===

    /**
     * Calcule le total avec remise
     */
    public function calculateTotalWithDiscount(): float
    {
        $subtotal = $this->subtotal;
        $discountAmount = ($subtotal * $this->discount_percent) / 100;
        $afterDiscount = $subtotal - $discountAmount;
        $taxAmount = ($afterDiscount * config('app.tax_rate', 0)) / 100;
        
        return $afterDiscount + $taxAmount;
    }

    /**
     * Calcule le profit de la vente
     */
    public function calculateProfit(): float
    {
        $totalCost = $this->items->sum(function ($item) {
            return $item->quantity * $item->product->cost_price;
        });

        return $this->total_amount - $totalCost;
    }

    /**
     * Vérifie si la vente peut encore être retournée
     */
    public function canBeReturned(): bool
    {
        // Vérifier le statut
        if ($this->status !== 'completed') {
            return false;
        }

        // Politique de retour de 30 jours
        $returnPeriod = 30; // jours
        $isWithinReturnPeriod = $this->created_at->diffInDays(now()) <= $returnPeriod;
        
        // Vérifier s'il reste des articles à retourner
        $hasReturnableItems = $this->items->some(function ($item) {
            return $item->available_for_return > 0;
        });

        return $isWithinReturnPeriod && $hasReturnableItems;
    }

    /**
     * Génère automatiquement une référence unique
     */
    public static function generateReference(): string
    {
        $prefix = 'VTE';
        $year = date('Y');
        $month = date('m');
        
        $lastSale = static::whereYear('created_at', $year)
                         ->whereMonth('created_at', $month)
                         ->orderBy('id', 'desc')
                         ->first();

        $number = $lastSale ? (int)substr($lastSale->reference, -4) + 1 : 1;

        return $prefix . $year . $month . str_pad($number, 4, '0', STR_PAD_LEFT);
    }

    // === SCOPES PERSONNALISÉS ===

    /**
     * Scope pour les ventes complétées
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Scope pour les ventes d'une période
     */
    public function scopeInPeriod($query, $startDate, $endDate)
    {
        return $query->whereBetween('created_at', [$startDate, $endDate]);
    }

    /**
     * Scope pour les ventes avec bénéfices (seulement si l'utilisateur peut les voir)
     */
    public function scopeWithProfits($query, $user = null)
    {
        $user = $user ?: auth()->user();
        
        if ($user && $user->can('voir-benefices-ventes')) {
            return $query->with(['items.product' => function($q) {
                $q->select('id', 'cost_price');
            }]);
        }

        return $query;
    }

    // === ÉVÉNEMENTS DU MODÈLE ===

    protected static function boot()
    {
        parent::boot();
        
        static::addGlobalScope(new StoreScope);

        // Générer automatiquement la référence
        static::creating(function ($sale) {
            if (!$sale->reference) {
                $sale->reference = static::generateReference();
            }
        });

        // Logger les modifications importantes
        static::updated(function ($sale) {
            if ($sale->isDirty('total_amount')) {
                activity()
                    ->performedOn($sale)
                    ->causedBy(auth()->user())
                    ->withProperties([
                        'old_total' => $sale->getOriginal('total_amount'),
                        'new_total' => $sale->total_amount,
                    ])
                    ->log('Montant de vente modifié');
            }
        });
    }

    // === ACCESSEURS ===

    /**
     * Retourne le profit seulement si l'utilisateur a la permission
     */
    public function getProfitAttribute(): ?float
    {
        if (!$this->canViewProfitsBy()) {
            return null;
        }

        return $this->calculateProfit();
    }

    /**
     * Masque les coûts si l'utilisateur n'a pas la permission
     */
    public function getHiddenCostDataAttribute(): bool
    {
        return !auth()->user() || !auth()->user()->can('voir-benefices-ventes');
    }

    // === CONFIGURATION DU TRAIT ===

    /**
     * Champ de propriété (override du trait)
     */
    protected function getOwnershipField(): string
    {
        return 'user_id';
    }
}