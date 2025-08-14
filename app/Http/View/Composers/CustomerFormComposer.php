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
     * @param  \Illuminate\View\View  $view
     * @return void
     */
    public function compose(View $view)
    {
        // You might want to cache these queries if they are called very frequently.
        $groups = CustomerGroup::active()->orderBy('name')->get(['id', 'name']);
        
        // Assuming an 'active' scope exists on the User model
        $users = User::active()->orderBy('name')->get(['id', 'name']);

        $view->with('groups', $groups)
             ->with('users', $users);
    }
}