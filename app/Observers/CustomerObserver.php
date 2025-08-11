<?php

namespace App\Observers;

use App\Enums\ActivityType;
use App\Models\Activity;
use App\Models\Customer;
use Illuminate\Support\Facades\Auth;

class CustomerObserver
{
    /**
     * Handle the Customer "created" event.
     */
    public function created(Customer $customer): void
    {
        if (class_exists(Activity::class)) {
            Activity::createCustomerActivity($customer);
        }
    }

    /**
     * Handle the Customer "updated" event.
     */
    public function updated(Customer $customer): void
    {
        if (class_exists(Activity::class) && $customer->wasChanged('is_active')) {
            $status = $customer->is_active ? 'activé' : 'désactivé';

            Activity::createCustomerActivity($customer, [
                'title' => 'Client ' . $status,
                'description' => $customer->name . ' a été ' . $status,
                'icon' => $customer->is_active ? 'fas fa-user-check' : 'fas fa-user-times',
                'icon_color' => $customer->is_active ? '#28a745' : '#dc3545',
            ]);
        }
    }
}