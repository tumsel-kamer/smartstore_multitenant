<?php

namespace App\Services;

use App\Models\Customer;

class CustomerService
{
    public function createCustomer(array $data): Customer
    {
        return Customer::createWithRelations($data);
    }

    public function updateCustomer(Customer $customer, array $data): Customer
    {
        return $customer->updateWithRelations($data);
    }
}