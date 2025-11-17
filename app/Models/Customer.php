<?php
// App\Models\Customer.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Enums\CustomerStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Events\CustomerCreated;
use App\Events\CustomerUpdated;
use Illuminate\Support\Facades\DB;
use App\Models\Scopes\StoreScope;
use App\Traits\BelongsToStore;

class Customer extends Model
{
    use HasFactory, SoftDeletes, Notifiable, BelongsToStore;

    protected $fillable = [
        'customer_id',
        'type',
        'store_id',
        'name',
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
        'payment_terms' => 'integer',
        'status' => CustomerStatus::class,
    ];

    // =====================================================
    // BOOT METHOD
    // =====================================================
    
    protected static function boot()
    {
        parent::boot();
    
        static::addGlobalScope(new StoreScope);
        
        static::creating(function ($customer) {
            // Auto-générer le customer_code
            if (empty($customer->customer_code)) {
                $customer->customer_code = static::generateCustomerCode();
            }
            
            // Auto-remplir le champ 'name'
            if (empty($customer->name)) {
                if ($customer->type === 'company') {
                    $customer->name = $customer->company_name;
                } else {
                    $customer->name = trim(($customer->first_name ?? '') . ' ' . ($customer->last_name ?? ''));
                }
            }
        });
        
        static::updating(function ($customer) {
            // Mettre à jour le champ 'name' lors des modifications
            if ($customer->isDirty(['first_name', 'last_name', 'company_name'])) {
                if ($customer->type === 'company') {
                    $customer->name = $customer->company_name;
                } else {
                    $customer->name = trim(($customer->first_name ?? '') . ' ' . ($customer->last_name ?? ''));
                }
            }
        });
    }

    // =====================================================
    // RELATIONS
    // =====================================================

    /**
     * Relation avec le groupe de clients
     */
    public function group(): BelongsTo
    {
        return $this->belongsTo(CustomerGroup::class, 'customer_group_id');
    }

    /**
     * Relation avec les contacts du client
     */
    public function contacts(): HasMany
    {
        return $this->hasMany(CustomerContact::class);
    }

    /**
     * Obtient le contact principal du client
     */
    public function primaryContact(): HasOne
    {
        return $this->hasOne(CustomerContact::class)->where('is_primary', true);
    }

    /**
     * Relation avec les interactions du client
     */
    public function interactions(): HasMany
    {
        return $this->hasMany(CustomerInteraction::class);
    }

    /**
     * Relation for the latest interaction.
     */
    public function lastInteraction(): HasOne
    {
        return $this->hasOne(CustomerInteraction::class)->latestOfMany('interaction_date');
    }

    /**
     * Relation for interactions that have a pending follow-up.
     */
    public function pendingFollowUpsRelation(): HasMany
    {
        return $this->hasMany(CustomerInteraction::class)
                   ->where('follow_up_date', '<=', now())
                   ->where('status', 'pending');
    }

    /**
     * Relation for recent interactions (used for exists check).
     */
    public function recentActivityRelation($days = 30): HasMany
    {
        return $this->hasMany(CustomerInteraction::class)
                   ->where('interaction_date', '>=', now()->subDays($days));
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
     * Relation avec les ventes
     */
    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    /**
     * Relation avec les crédits
     */
    public function credits(): HasMany
    {
        return $this->hasMany(Credit::class);
    }

    /**
     * Relation avec l'utilisateur assigné
     */
    public function assignedTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /**
     * Route notifications for the WhatsApp channel.
     *
     * @param  \Illuminate\Notifications\Notification  $notification
     * @return string|null
     */
    public function routeNotificationForWhatsApp(): ?string
    {
        return $this->phone; // Ou $this->mobile, selon le champ que vous utilisez pour WhatsApp
    }

    // =====================================================
    // RELATIONS CRÉANCES
    // =====================================================

    /**
     * Relation avec les créances
     */
    public function receivables(): HasMany
    {
        return $this->hasMany(Receivable::class);
    }

    /**
     * Créances en attente
     */
    public function pendingReceivables(): HasMany
    {
        return $this->hasMany(Receivable::class)->where('status', 'pending');
    }

    /**
     * Créances en retard
     */
    public function overdueReceivables(): HasMany
    {
        return $this->hasMany(Receivable::class)->where('status', 'overdue');
    }

    // =====================================================
    // ACCESSEURS (GETTERS)
    // =====================================================

    /**
     * Nom complet du client
     */
    public function getFullNameAttribute(): string
    {
        if ($this->type === 'company') {
            return $this->company_name ?? '';
        }
        return trim(($this->first_name ?? '') . ' ' . ($this->last_name ?? ''));
    }

    /**
     * Nom d'affichage
     */
    public function getDisplayNameAttribute(): string
    {
        return $this->full_name ?: $this->email;
    }

    /**
     * Badge de statut
     */
    public function getStatusBadgeAttribute(): string
    {
        $badges = [
            'active' => 'bg-success',
            'inactive' => 'bg-warning', 
            'blocked' => 'bg-danger'
        ];

        return $badges[(string) $this->status->value] ?? 'bg-secondary';
    }

    /**
     * Adresse complète formatée
     */
    public function getFullAddressAttribute(): string
    {
        $parts = array_filter([
            $this->address,
            $this->postal_code . ' ' . $this->city,
            $this->country
        ]);

        return implode(', ', $parts);
    }

    /**
     * Crédit disponible
     */
    public function getAvailableCreditAttribute(): float
    {
        if (!$this->credit_limit) {
            return PHP_FLOAT_MAX;
        }

        return max(0, $this->credit_limit - $this->total_outstanding_receivables);
    }

    /**
     * Total des créances impayées
     */
    public function getTotalOutstandingReceivablesAttribute(): float
    {
        return $this->receivables()
            ->whereIn('status', ['pending', 'partial', 'overdue'])
            ->sum('remaining_amount');
    }

    /**
     * Montant total des créances non payées (alias)
     */
    public function getTotalReceivablesAttribute(): float
    {
        return $this->total_outstanding_receivables;
    }

    /**
     * Pourcentage de crédit utilisé
     */
    public function getCreditUsagePercentageAttribute(): float
    {
        if (!$this->credit_limit || $this->credit_limit == 0) {
            return 0;
        }

        return round(($this->total_outstanding_receivables / $this->credit_limit) * 100, 2);
    }

    /**
     * Chiffre d'affaires total du client
     */
    public function getTotalRevenueAttribute()
    {
        // Use the eager-loaded value if it exists, otherwise query it.
        if (array_key_exists('total_revenue', $this->attributes)) {
            return $this->attributes['total_revenue'] ?? 0;
        }
        return $this->sales()->sum('total_amount') ?? 0;
    }

    /**
     * Nombre total de commandes
     */
    public function getTotalOrdersAttribute()
    {
        if (array_key_exists('orders_count', $this->attributes)) {
            return $this->attributes['orders_count'];
        }
        return $this->orders()->count();
    }

    /**
     * Nombre total d'interactions
     */
    public function getTotalInteractionsAttribute()
    {
        if (array_key_exists('interactions_count', $this->attributes)) {
            return $this->attributes['interactions_count'];
        }
        return $this->interactions()->count();
    }

    /**
     * Nombre total de documents
     */
    public function getTotalDocumentsAttribute()
    {
        if (array_key_exists('documents_count', $this->attributes)) {
            return $this->attributes['documents_count'];
        }
        return $this->documents()->count();
    }

    /**
     * Statistiques du client
     */
    public function getStatsAttribute(): array
    {
        return [
            'total_orders' => $this->total_orders,
        'total_revenue' => $this->total_revenue,
        'total_interactions' => $this->total_interactions,
        'total_documents' => $this->total_documents,
        'last_interaction' => $this->lastInteraction?->interaction_date ?? null,
        'last_contact' => $this->last_contact_at ?? null,
        'pending_follow_ups' => $this->pendingFollowUps()->count(),
        'planned_interactions' => $this->interactions()->where('status', 'planned')->count(),
        'has_recent_activity' => $this->hasRecentActivity(),
        ];
    }

    // =====================================================
    // MÉTHODES MÉTIER
    // =====================================================

    /**
     * Vérifie si le client a des créances en retard
     */
    public function hasOverdueReceivables(): bool
    {
        return $this->overdueReceivables()->exists();
    }

    /**
     * Vérifie si le client peut effectuer de nouveaux achats à crédit
     */
    public function canBuyOnCredit(): bool
    {
        // Si pas de limite de crédit définie, autoriser
        if (!$this->credit_limit) {
            return true;
        }

        // Calculer le crédit utilisé
        $creditUsed = $this->total_outstanding_receivables;

        // Vérifier si sous la limite
        return $creditUsed < $this->credit_limit;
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
     * Vérifie l'activité récente
     */
    public function hasRecentActivity($days = 30): bool
    {
        return $this->interactions()
            ->where('interaction_date', '>=', now()->subDays($days))
            ->exists();
    }

    /**
     * Ajouter une interaction
     */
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

    /**
     * Mettre à jour le solde
     */
    public function updateBalance($amount)
    {
        $this->current_balance += $amount;
        $this->save();
    }

    /**
     * Synchronise les contacts du client
     */
    public function syncContacts(array $contactsData): void
    {
        $existingContacts = $this->contacts()->get()->keyBy('id');
        $newContactIds = collect($contactsData)->pluck('id')->filter()->all();

        // Supprimer les contacts qui ne sont plus présents
        $idsToDelete = $existingContacts->keys()->diff($newContactIds);
        if ($idsToDelete->isNotEmpty()) {
            $this->contacts()->whereIn('id', $idsToDelete->all())->delete();
        }

        // Mettre à jour ou créer les contacts
        foreach ($contactsData as $contactData) {
            $contactId = $contactData['id'] ?? null;

            if ($contactId && ($contact = $existingContacts->get($contactId))) {
                $contact->update($contactData);
            } else {
                $this->contacts()->create($contactData);
            }
        }
    }

    // =====================================================
    // SCOPES
    // =====================================================

    /**
     * Scope pour les clients actifs
     */
    public function scopeActive($query)
    {
        return $query->where('status', CustomerStatus::ACTIVE);
    }

    /**
     * Scope pour filtrer par statut
     */
    public function scopeWithStatus($query, $status)
    {
        if (is_string($status)) {
            $status = CustomerStatus::from($status);
        }
        return $query->where('status', $status);
    }

    /**
     * Scope pour filtrer par type
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope pour les particuliers
     */
    public function scopeIndividuals($query)
    {
        return $query->where('type', 'individual');
    }

    /**
     * Scope pour les entreprises
     */
    public function scopeCompanies($query)
    {
        return $query->where('type', 'company');
    }

    /**
     * Scope pour les clients avec crédit
     */
    public function scopeWithCredit($query)
    {
        return $query->where('credit_limit', '>', 0);
    }

    /**
     * Scope pour les clients avec solde
     */
    public function scopeWithBalance($query, $minBalance = 0)
    {
        return $query->where('current_balance', '>', $minBalance);
    }

    /**
     * Scope pour filtrer par groupe
     */
    public function scopeInGroup($query, $groupId)
    {
        return $query->where('customer_group_id', $groupId);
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
     * Scope pour les clients avec créances
     */
    public function scopeWithReceivables($query)
    {
        return $query->whereHas('receivables');
    }

    /**
     * Scope pour les clients avec créances en retard
     */
    public function scopeWithOverdueReceivables($query)
    {
        return $query->whereHas('receivables', function($q) {
            $q->where('status', 'overdue');
        });
    }

    /**
     * Scope pour rechercher
     */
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

    // =====================================================
    // MÉTHODES STATIQUES
    // =====================================================

    /**
     * Générer un code client unique
     */
    public static function generateCustomerCode(): string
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

    /**
     * Créer un nouveau client avec ses relations
     */
    public static function createWithRelations(array $data): self
    {
        return DB::transaction(function () use ($data) {
            $contacts = $data['contacts'] ?? [];
            unset($data['contacts']);

            $customer = static::create($data);

            if (!empty($contacts)) {
                $customer->syncContacts($contacts);
            }

            event(new CustomerCreated($customer));

            return $customer;
        });
    }

    /**
     * Mettre à jour le client avec ses relations
     */
    public function updateWithRelations(array $data): self
    {
        return DB::transaction(function () use ($data): self {
            $contacts = $data['contacts'] ?? null;
            unset($data['contacts']);

            $this->update($data);

            if (is_array($contacts)) {
                $this->syncContacts($contacts);
            }

            event(new CustomerUpdated($this));

            return $this;
        });
    }
}
