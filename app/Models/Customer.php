<?php
// App\Models\Customer.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
         'customer_code',
        'type',
        'first_name',
        'last_name',
        'company_name',
        'email',
        'phone',
        'mobile',
        'address',
        'city',
        'postal_code',
        'country',
        'tax_number',
        'website',
        'status',
        'customer_group_id',
        'credit_limit',
        'current_balance',
        'payment_terms',
        'notes',
        'custom_fields',
        'last_contact_at',
        'assigned_to'
    ];

    protected $casts = [
        'credit_limit' => 'decimal:2',
        'current_balance' => 'decimal:2',
        'custom_fields' => 'array',
        'last_contact_at' => 'datetime',
        'is_active' => 'boolean',
        'payment_terms' => 'integer'
    ];

     /**
     * Relation avec le groupe de clients
     */
    public function group(): BelongsTo
    {
        return $this->belongsTo(CustomerGroup::class);
    }

    /**
     * Relation avec les contacts du client
     */
    public function contacts(): HasMany
    {
        return $this->hasMany(CustomerContact::class);
    }

    /**
     * Relation avec les interactions du client
     */
    public function interactions(): HasMany
    {
        return $this->hasMany(CustomerInteraction::class);
    }

    /**
     * Relation avec les documents du client
     */
    public function documents(): HasMany
    {
        return $this->hasMany(CustomerDocument::class);
    }

    /**
     * Relation avec les commandes du client
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Relation avec les ventes du client
     */
    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    /**
     * Obtient le contact principal du client
     */
    public function primaryContact()
    {
        return $this->contacts()->where('is_primary', true)->first();
    }

    /**
     * Obtient les interactions récentes
     */
    public function recentInteractions($limit = 5)
    {
        return $this->interactions()
                   ->with('user:id,name')
                   ->latest('interaction_date')
                   ->take($limit)
                   ->get();
    }

    /**
     * Obtient les documents récents
     */
    public function recentDocuments($limit = 5)
    {
        return $this->documents()
                   ->with('user:id,name')
                   ->latest()
                   ->take($limit)
                   ->get();
    }

    /**
     * Obtient les interactions en attente de suivi
     */
    public function pendingFollowUps()
    {
        return $this->interactions()
                   ->where('follow_up_date', '<=', now())
                   ->where('status', 'pending')
                   ->orderBy('follow_up_date')
                   ->get();
    }

    /**
     * Calcule le chiffre d'affaires total du client
     */
    public function getTotalRevenueAttribute()
    {
        return $this->sales()->sum('total_amount') ?? 0;
    }

    /**
     * Calcule le nombre total de commandes
     */
    public function getTotalOrdersAttribute()
    {
        return $this->orders()->count();
    }

    /**
     * Calcule le nombre total d'interactions
     */
    public function getTotalInteractionsAttribute()
    {
        return $this->interactions()->count();
    }

    /**
     * Calcule le nombre total de documents
     */
    public function getTotalDocumentsAttribute()
    {
        return $this->documents()->count();
    }

    /**
     * Vérifie si le client a des interactions récentes
     */
    public function hasRecentActivity($days = 30): bool
    {
        return $this->interactions()
                   ->where('interaction_date', '>=', now()->subDays($days))
                   ->exists();
    }

    /**
     * Obtient la dernière interaction
     */
    public function getLastInteractionAttribute()
    {
        return $this->interactions()
                   ->latest('interaction_date')
                   ->first();
    }

    /**
     * Obtient les statistiques du client
     */
    public function getStatsAttribute()
    {
        return [
            'total_orders' => $this->total_orders,
            'total_revenue' => $this->total_revenue,
            'total_interactions' => $this->total_interactions,
            'total_documents' => $this->total_documents,
            'last_interaction' => $this->last_interaction?->interaction_date,
            'pending_follow_ups' => $this->pendingFollowUps()->count(),
            'has_recent_activity' => $this->hasRecentActivity()
        ];
    }

    /**
     * Scope pour les clients actifs
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope pour rechercher des clients
     */
    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('company_name', 'like', "%{$search}%")
              ->orWhere('customer_code', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('phone', 'like', "%{$search}%");
        });
    }

    /**
     * Scope pour filtrer par groupe
     */
    public function scopeInGroup($query, $groupId)
    {
        return $query->where('group_id', $groupId);
    }

    /**
     * Scope pour les clients avec des suivis en attente
     */
    public function scopeWithPendingFollowUps($query)
    {
        return $query->whereHas('interactions', function ($q) {
            $q->where('follow_up_date', '<=', now())
              ->where('status', 'pending');
        });
    }

    /**
     * Formate l'adresse complète
     */
    public function getFullAddressAttribute()
    {
        $parts = array_filter([
            $this->address,
            $this->postal_code . ' ' . $this->city,
            $this->country
        ]);

        return implode(', ', $parts);
    }

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($customer) {
            if (empty($customer->customer_code)) {
                $customer->customer_code = static::generateCustomerCode();
            }
        });
    }

    // Relations
   public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

   // Accesseurs
    public function getFullNameAttribute()
    {
        if ($this->type === 'company') {
            return $this->company_name;
        }
        return trim($this->first_name . ' ' . $this->last_name);
    }

    public function getDisplayNameAttribute()
    {
        return $this->full_name ?: $this->email;
    }

    public function getStatusBadgeAttribute()
    {
        $badges = [
            'active' => 'bg-success',
            'inactive' => 'bg-warning',
            'blocked' => 'bg-danger'
        ];

        return $badges[$this->status] ?? 'bg-secondary';
    }

    public function getAvailableCreditAttribute()
    {
        return $this->credit_limit - $this->current_balance;
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeIndividuals($query)
    {
        return $query->where('type', 'individual');
    }

    public function scopeCompanies($query)
    {
        return $query->where('type', 'company');
    }

    public function scopeWithCredit($query)
    {
        return $query->where('credit_limit', '>', 0);
    }

    public function scopeSearch($query, $term)
    {
        return $query->where(function ($q) use ($term) {
            $q->where('first_name', 'like', "%{$term}%")
              ->orWhere('last_name', 'like', "%{$term}%")
              ->orWhere('company_name', 'like', "%{$term}%")
              ->orWhere('email', 'like', "%{$term}%")
              ->orWhere('phone', 'like', "%{$term}%")
              ->orWhere('customer_code', 'like', "%{$term}%");
        });
    }

    // Méthodes statiques
    public static function generateCustomerCode()
    {
        $prefix = 'CLI';
        $lastCustomer = static::withTrashed()
            ->where('customer_code', 'like', $prefix . '%')
            ->orderBy('customer_code', 'desc')
            ->first();

        if (!$lastCustomer) {
            return $prefix . '0001';
        }

        $lastNumber = (int) substr($lastCustomer->customer_code, strlen($prefix));
        $newNumber = $lastNumber + 1;

        return $prefix . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }

    // Méthodes d'instance
    public function addInteraction($type, $subject, $description, $userId)
    {
        return $this->interactions()->create([
            'type' => $type,
            'subject' => $subject,
            'description' => $description,
            'user_id' => $userId,
            'interaction_date' => now(),
            'status' => 'completed'
        ]);
    }

    public function updateBalance($amount)
    {
        $this->current_balance += $amount;
        $this->save();
    }

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }

    public function credits()
    {
        return $this->hasMany(Credit::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}