<?php
// app/Models/User.php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Permission\Traits\HasRoles;
use App\Models\Order;
use App\Models\OrderReturn;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'username', 
        'email',
        'phone',
        'password',
        'is_active',
        'last_login_at',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }
    
    /**
     * Vérifie si l'utilisateur est le propriétaire du compte
     */

    public function isOwnedBy(User $user): bool
    {
        return $this->id === $user->id;
    }

    /**
     * Vérifie si l'utilisateur peut modifier ce compte
     * (soit il est admin/super-admin, soit c'est son propre compte)
     */
    
    public function canBeModifiedBy(User $user): bool
    {
        return $user->hasRole('super-admin') || 
               $user->hasRole('admin') || 
               $this->id === $user->id;
    }

    /**
     * Relations avec le système de commandes
     */
    
    /**
     * Get all orders recorded by this user
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Get all returns processed by this user
     */
    public function processedReturns(): HasMany
    {
        return $this->hasMany(OrderReturn::class, 'processed_by');
    }

    /**
     * Accessor pour obtenir le nom d'affichage (username ou name)
     */
    public function getDisplayNameAttribute(): string
    {
        return $this->username ?? $this->name ?? $this->email;
    }

    /**
     * Scope a query to only include active users.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}