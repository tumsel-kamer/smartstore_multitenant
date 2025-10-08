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

class Customer extends Model
{
    use HasFactory, SoftDeletes;
    use HasFactory, Notifiable;

    protected $fillable = [
        'customer_code',
        'type',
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

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($customer) {
            // Auto-générer le customer_code
            if (empty($customer->customer_code)) {
                $customer->customer_code = static::generateCustomerCode();
            }
            
            // CORRECTION CRITIQUE: Auto-remplir le champ 'name'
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
     * Relation avec les créances
     */
    public function receivables(): HasMany
    {
        return $this->hasMany(Receivable::class);
    }

    /**
     * Montant total des créances non payées
     */
    public function getTotalReceivablesAttribute(): float
    {
        return $this->receivables()
            ->where('status', '!=', 'paid')
            ->where('status', '!=', 'cancelled')
            ->sum('remaining_amount');
    }

   /**
     * Obtient le contact principal du client
     */
    public function primaryContact(): HasOne
    {
        return $this->hasOne(CustomerContact::class)->where('is_primary', true);
    }

    /**
     * Relation for the latest interaction.
     * Enables eager loading: ->with('lastInteraction')
     */
    public function lastInteraction(): HasOne
    {
        return $this->hasOne(CustomerInteraction::class)->latestOfMany('interaction_date');
    }

    /**
     * Relation for interactions that have a pending follow-up.
     * Enables eager loading counts: ->withCount('pendingFollowUpsRelation')
     */
    public function pendingFollowUpsRelation(): HasMany
    {
        return $this->hasMany(CustomerInteraction::class)
                   ->where('follow_up_date', '<=', now())
                   ->where('status', 'pending');
    }

    /**
     * Relation for recent interactions (used for exists check).
     * Enables eager loading checks: ->withExists('recentActivityRelation as has_recent_activity')
     */
    public function recentActivityRelation($days = 30): HasMany
    {
        return $this->hasMany(CustomerInteraction::class)
                   ->where('interaction_date', '>=', now()->subDays($days));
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
        // Use the eager-loaded value if it exists, otherwise query it.
        if (array_key_exists('total_revenue', $this->attributes)) {
            return $this->attributes['total_revenue'] ?? 0;
        }
        return $this->sales()->sum('total_amount') ?? 0;
    }

    /**
     * Calcule le nombre total de commandes
     */
    public function getTotalOrdersAttribute()
    {
        // Use the eager-loaded value if it exists, otherwise query it.
        if (array_key_exists('orders_count', $this->attributes)) {
            return $this->attributes['orders_count'];
        }
        return $this->orders()->count();
    }

    /**
     * Calcule le nombre total d'interactions
     */
    public function getTotalInteractionsAttribute()
    {
        // Use the eager-loaded value if it exists, otherwise query it.
        if (array_key_exists('interactions_count', $this->attributes)) {
            return $this->attributes['interactions_count'];
        }
        return $this->interactions()->count();
    }

    /**
     * Calcule le nombre total de documents
     */
    public function getTotalDocumentsAttribute()
    {
        // Use the eager-loaded value if it exists, otherwise query it.
        if (array_key_exists('documents_count', $this->attributes)) {
            return $this->attributes['documents_count'];
        }
        return $this->documents()->count();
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

        return $badges[(string) $this->status->value] ?? 'bg-secondary';
    }

    public function getAvailableCreditAttribute()
    {
        return $this->credit_limit - $this->current_balance;
    }

    // Scopes corrigés
    public function scopeActive($query)
    {
        return $query->where('status', CustomerStatus::ACTIVE);
    }

    /**
     * Scope a query to only include customers with a given status.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  string|CustomerStatus  $status
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeWithStatus($query, $status)
    {
        // Convertir en enum si c'est une string, sinon utiliser tel quel
        if (is_string($status)) {
            $status = CustomerStatus::from($status);
        }
        return $query->where('status', $status);
    }

    /**
     * Scope a query to only include customers of a given type.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  string  $type
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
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

    // AJOUT: Scope pour les clients avec solde
    public function scopeWithBalance($query, $minBalance = 0)
    {
        return $query->where('current_balance', '>', $minBalance);
    }

    // CORRECTION: Méthode pour vérifier l'activité récente
    public function hasRecentActivity($days = 30)
    {
        return $this->interactions()
            ->where('interaction_date', '>=', now()->subDays($days))
            ->exists();
    }
    public function credits()
    {
        return $this->hasMany(Credit::class);
    }

    /**
     * Synchronize contacts for the customer.
     *
     * @param array $contactsData
     * @return void
     */
    public function syncContacts(array $contactsData): void
    {
        $existingContacts = $this->contacts()->get()->keyBy('id');
        $newContactIds = collect($contactsData)->pluck('id')->filter()->all(); // Using ->all() to get a plain array

        // Delete contacts that are no longer present
        $idsToDelete = $existingContacts->keys()->diff($newContactIds);
        if ($idsToDelete->isNotEmpty()) {
            // Note: `delete()` will not trigger model events on the contacts.
            // If `deleting` events are needed, you must loop and delete.
            $this->contacts()->whereIn('id', $idsToDelete->all())->delete();
        }

        // Update or create contacts
        foreach ($contactsData as $contactData) {
            $contactId = $contactData['id'] ?? null;

            if ($contactId && ($contact = $existingContacts->get($contactId))) {
                // Update existing contact
                $contact->update($contactData);
            } else {
                // Create new contact
                $this->contacts()->create($contactData);
            }
        }
    }

    /**
     * Create a new customer with its relations.
     *
     * @param array $data
     * @return static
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
     * Met à jour le client avec ses relations.
     *
     * @param array $data
     * @return self
     */
    public function updateWithRelations(array $data): self
    {
        /** @var self $customer */
        $customer = DB::transaction(function () use ($data): self {
            $contacts = $data['contacts'] ?? null;
            unset($data['contacts']);

            $this->update($data);

            if (is_array($contacts)) {
                $this->syncContacts($contacts);
            }

            event(new CustomerUpdated($this));

            return $this; // ✅ Ici, $this est bien une instance de Customer
        });

        return $customer;
    }
}