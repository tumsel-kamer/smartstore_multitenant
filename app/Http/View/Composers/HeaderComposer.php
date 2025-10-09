<?php

namespace App\Http\View\Composers;

use Illuminate\View\View;

class HeaderComposer
{
    public function compose(View $view)
    {
        $view->with([
            'storeName' => config('app.store_name', 'BestComputer'),
            'storeLogo' => config('app.store_logo', null),
        ]);
    }
}
