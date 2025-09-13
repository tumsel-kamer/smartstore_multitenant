<?php

namespace App\Policies;

use App\Models\Sale;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class SalePolicy
{
    use HandlesAuthorization;

    /**
     * Règle globale : un super-admin peut tout faire.
     * Laravel exécute cette méthode avant toutes les autres.
     * Note: Cette logique est déjà dans votre AuthServiceProvider, mais c'est une bonne pratique de l'avoir ici aussi.
     */
    public function before(User $user, string $ability): bool|null
    {
        if ($user->hasRole('super-admin')) {
            return true;
        }
        return null; // Laisse les autres méthodes de la policy décider
    }

    /**
     * Détermine si l'utilisateur peut voir la liste des ventes.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('voir-ventes');
    }

    /**
     * Détermine si l'utilisateur peut voir une vente spécifique.
     * C'est ici que nous vérifions la possession.
     */
    public function view(User $user, Sale $sale): bool
    {
        // Un utilisateur peut voir une vente s'il a la permission 'voir-toutes-les-ventes' (à créer si besoin)
        // OU si il a la permission 'voir-ventes' ET que la vente lui appartient.
        if ($user->can('voir-toutes-les-ventes')) {
            return true;
        }

        return $user->can('voir-ventes') && $user->id === $sale->user_id;
    }

    /**
     * Détermine si l'utilisateur peut créer une vente.
     */
    public function create(User $user): bool
    {
        return $user->can('creer-ventes');
    }

    /**
     * Détermine si l'utilisateur peut modifier une vente.
     */
    public function update(User $user, Sale $sale): bool
    {
        // Un utilisateur peut modifier une vente s'il a la permission 'modifier-ventes' ET que la vente lui appartient.
        return $user->can('modifier-ventes') && $user->id === $sale->user_id;
    }

    /**
     * Détermine si l'utilisateur peut supprimer une vente.
     */
    public function delete(User $user, Sale $sale): bool
    {
        return $user->can('supprimer-ventes') && $user->id === $sale->user_id;
    }

    // ... autres méthodes comme restore() et forceDelete() si vous utilisez les Soft Deletes.
}
