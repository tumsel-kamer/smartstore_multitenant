<?php

namespace App\Http\View\Composers;

use App\Models\CustomerGroup;
use App\Models\User;
use Illuminate\View\View;

class CustomerFormComposer
{
    /**
     * Bind data to the view.
     *
     * This method fetches the necessary data (customer groups and users)
     * and makes it available to any view this composer is attached to.
     *
     * @param  \Illuminate\View\View  $view
     * @return void
     */
    public function compose(View $view)
    {
        $groups = CustomerGroup::active()->orderBy('name')->get();
        $users = User::orderBy('name')->get();

        $view->with(compact('groups', 'users'));
    }
}
