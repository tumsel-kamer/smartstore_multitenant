<?php

namespace App\Policies;

use App\Models\Quote;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class QuotePolicy
{
    /**
     * Determine whether the user can view any quotes.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('voir-devis');
    }

    /**
     * Determine whether the user can view the quote.
     */
    public function view(User $user, Quote $quote): bool
    {
        // Super admin peut tout voir
        if ($user->hasRole('super-admin')) {
            return true;
        }

        // Permission générale de voir les devis
        if ($user->can('voir-devis')) {
            return true;
        }

        // Permission de voir seulement ses propres devis
        if ($user->can('voir-propres-devis')) {
            return $quote->user_id === $user->id;
        }

        return false;
    }

    /**
     * Determine whether the user can create quotes.
     */
    public function create(User $user): bool
    {
        return $user->can('creer-devis');
    }

    /**
     * Determine whether the user can update the quote.
     */
    public function update(User $user, Quote $quote): bool
    {
        // Super admin peut tout modifier
        if ($user->hasRole('super-admin')) {
            return true;
        }

        // Ne peut pas modifier un devis converti ou expiré
        if (in_array($quote->status, ['converted', 'expired'])) {
            return false;
        }

        // Permission générale de modifier les devis
        if ($user->can('modifier-devis')) {
            return true;
        }

        // Permission de modifier seulement ses propres devis
        if ($user->can('modifier-propres-devis')) {
            return $quote->user_id === $user->id;
        }

        return false;
    }

    /**
     * Determine whether the user can delete the quote.
     */
    public function delete(User $user, Quote $quote): bool
    {
        // Super admin peut tout supprimer
        if ($user->hasRole('super-admin')) {
            return true;
        }

        // Ne peut pas supprimer un devis converti
        if ($quote->status === 'converted') {
            return false;
        }

        // Permission générale de supprimer les devis
        if ($user->can('supprimer-devis')) {
            return true;
        }

        // Permission de supprimer seulement ses propres devis
        if ($user->can('supprimer-propres-devis')) {
            return $quote->user_id === $user->id;
        }

        return false;
    }

    /**
     * Determine whether the user can restore the quote.
     */
    public function restore(User $user, Quote $quote): bool
    {
        return $user->hasRole('super-admin') || $user->can('restaurer-devis');
    }

    /**
     * Determine whether the user can permanently delete the quote.
     */
    public function forceDelete(User $user, Quote $quote): bool
    {
        return $user->hasRole('super-admin');
    }

    /**
     * Determine whether the user can convert the quote to sale.
     */
    public function convertToSale(User $user, Quote $quote): bool
    {
        // Seuls les devis en attente peuvent être convertis
        if ($quote->status !== 'pending') {
            return false;
        }

        // Super admin peut tout convertir
        if ($user->hasRole('super-admin')) {
            return true;
        }

        // Permission générale de convertir les devis
        if ($user->can('convertir-devis-ventes')) {
            return true;
        }

        // Permission de convertir ses propres devis
        if ($user->can('convertir-propres-devis-ventes')) {
            return $quote->user_id === $user->id;
        }

        return false;
    }

    /**
     * Determine whether the user can approve/reject quotes.
     */
    public function approve(User $user, Quote $quote): bool
    {
        // Seuls les devis en attente peuvent être approuvés/rejetés
        if ($quote->status !== 'pending') {
            return false;
        }

        return $user->can('approuver-devis') || $user->hasRole('super-admin');
    }
}