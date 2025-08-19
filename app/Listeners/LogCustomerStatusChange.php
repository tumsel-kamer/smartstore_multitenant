<?php

namespace App\Listeners;

use Illuminate\Support\Facades\Auth;
use Spatie\Activitylog\Facades\Activity;

class LogCustomerStatusChange
{
    /**
     * Handle the event.
     */
    public function handle($event): void
    {
        $customer = $event->customer;
        $status = $event->status;

        activity()
            ->performedOn($customer)
            ->causedBy(Auth::user())
            ->withProperties(['status' => $status])
            ->log("Changement de statut du client : {$status}");
    }
}
