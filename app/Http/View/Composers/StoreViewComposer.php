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
        // Les variables de base sont déjà partagées via View::share()
        // Ici, vous pouvez ajouter des données spécifiques supplémentaires si nécessaire
        
        // Exemple : récupérer des données dynamiques de la base de données
        // $view->with('activePromo', Promo::active()->first());
    }
}