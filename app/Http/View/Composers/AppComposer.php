<?php

namespace App\Http\View\Composers;

use Illuminate\View\View;

class AppComposer
{
    /**
     * Bind data to the view.
     */
    public function compose(View $view): void
    {
        // Data shared with header, footer, and main layout
        // Les variables sont déjà partagées globalement via ViewServiceProvider
        // Ne rien faire ici ou ajouter uniquement des données spécifiques non globales
        
    }
}
