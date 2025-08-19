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
        // Data shared with header, footer, and main layout.
        // These variable names now match what the Blade templates expect.
        $storeName = config('app.name', 'SmartStore');
        $storeLogo = asset('images/logo-Lenorvegien.png', null);
        $currentYear = date('Y');

        $view->with('storeName', $storeName)
             ->with('storeLogo', $storeLogo)
             ->with('currentYear', $currentYear);
    }
}

