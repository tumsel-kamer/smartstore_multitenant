<?php

namespace App\Observers;

use App\Models\Customer;
use Illuminate\Support\Facades\Cache;

class CustomerObserver
{
    /**
     * Handle events after a Customer has been saved.
     */
    public function saved(Customer $customer): void
    {
        $this->clearCustomerCache();
    }

    /**
     * Handle the Customer "deleted" event.
     */
    public function deleted(Customer $customer): void
    {
        $this->clearCustomerCache();
    }

    /**
     * Clear the relevant customer cache.
     */
    protected function clearCustomerCache(): void
    {
        Cache::forget('sales.form.customers');
    }
}
