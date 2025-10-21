<?php

namespace App\Http\View\Composers;

use Illuminate\View\View;

class HeaderComposer
{
    public function compose(View $view)
    {
        // ✅ SUPPRIMÉ: Les variables sont déjà partagées globalement via ViewServiceProvider
        // Ne rien faire ici ou ajouter uniquement des données spécifiques non globales
    }
}
