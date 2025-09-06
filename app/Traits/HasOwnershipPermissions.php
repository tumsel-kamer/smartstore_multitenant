<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

trait HasOwnershipPermissions
{
    /**
     * Scope pour filtrer selon les permissions de l'utilisateur
     */
    public function scopeVisibleBy(Builder $query, $user = null)
    {
        $user = $user ?: Auth::user();
        
        if (!$user) {
            return $query->where('id', null); // Retourne rien si pas authentifié
        }

        // Super admin voit tout
        if ($user->hasRole('super-admin')) {
            return $query;
        }

        $modelName = strtolower(class_basename($this));
        
        // Si l'utilisateur peut voir toutes les ressources
        if ($user->can("voir-{$modelName}s")) {
            return $query;
        }
        
        // Sinon, ne montrer que ses propres ressources
        if ($user->can("voir-propres-{$modelName}s")) {
            return $query->where($this->getOwnershipField(), $user->id);
        }
        
        // Aucune permission = rien
        return $query->where('id', null);
    }

    /**
     * Vérifie si l'utilisateur peut modifier cette ressource
     */
    public function canBeModifiedBy($user = null): bool
    {
        $user = $user ?: Auth::user();
        
        if (!$user) {
            return false;
        }

        // Super admin peut tout
        if ($user->hasRole('super-admin')) {
            return true;
        }

        $modelName = strtolower(class_basename($this));
        
        // Permission globale de modification
        if ($user->can("modifier-{$modelName}s")) {
            return true;
        }
        
        // Permission de modifier ses propres ressources ET être propriétaire
        if ($user->can("modifier-propres-{$modelName}s") && $this->isOwnedBy($user)) {
            return true;
        }
        
        // Permission de modification dans le temps (ex: 24h pour les ventes)
        if ($user->can("modifier-24h-{$modelName}s") && $this->isOwnedBy($user) && $this->isModifiableInTimeLimit()) {
            return true;
        }
        
        return false;
    }

    /**
     * Vérifie si l'utilisateur peut supprimer cette ressource
     */
    public function canBeDeletedBy($user = null): bool
    {
        $user = $user ?: Auth::user();
        
        if (!$user) {
            return false;
        }

        // Super admin peut tout
        if ($user->hasRole('super-admin')) {
            return true;
        }

        $modelName = strtolower(class_basename($this));
        
        // Permission globale de suppression
        if ($user->can("supprimer-{$modelName}s")) {
            return true;
        }
        
        // Permission de supprimer ses propres ressources ET être propriétaire
        if ($user->can("supprimer-propres-{$modelName}s") && $this->isOwnedBy($user)) {
            return true;
        }
        
        return false;
    }

    /**
     * Vérifie si la ressource appartient à l'utilisateur
     */
    public function isOwnedBy($user): bool
    {
        return $this->{$this->getOwnershipField()} === $user->id;
    }

    /**
     * Vérifie si la ressource peut encore être modifiée dans le délai imparti
     */
    public function isModifiableInTimeLimit(int $hours = 24): bool
    {
        if (!$this->created_at) {
            return false;
        }
        
        return $this->created_at->diffInHours(now()) <= $hours;
    }

    /**
     * Retourne le champ qui définit la propriété (à override dans le modèle si nécessaire)
     */
    protected function getOwnershipField(): string
    {
        return 'user_id';
    }

    /**
     * Applique automatiquement les permissions sur les requêtes
     */
    protected static function bootHasOwnershipPermissions()
    {
        // Filtre automatique sur les requêtes de lecture (optionnel)
        // Décommentez si vous voulez un filtrage automatique
        /*
        static::addGlobalScope('ownership', function (Builder $builder) {
            if (Auth::check()) {
                $builder->visibleBy(Auth::user());
            }
        });
        */
    }
}