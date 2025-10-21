<?php

namespace App\View\Composers;

use Illuminate\View\View;

class StoreViewComposer
{
    /**
     * Bind data to the view.
     */
    public function compose(View $view): void
    {
        // ✅ SUPPRIMÉ: Les variables sont déjà partagées globalement via ViewServiceProvider
        // Ne rien faire ici ou ajouter uniquement des données spécifiques non globales
    }
}