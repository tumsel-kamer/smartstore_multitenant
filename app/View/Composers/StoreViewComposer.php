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
        $view->with([
            'storeName' => config('app.store_name', 'SmartStore'),
            'storeLogo' => config('app.store_logo'),
            'storeAddress' => config('app.store_address'),
            'storePhone' => config('app.store_phone'),
            'storeEmail' => config('app.store_email'),
        ]);
    }
}