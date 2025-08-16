<?php

namespace App\Services;

use App\Models\Customer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CustomerService
{
    public function createCustomer(array $data): Customer
    {
        return DB::transaction(function () use ($data) {
            $customer = Customer::create($data);

            // CORRECTION: Commenté temporairement jusqu'à création du modèle
            /*
            if (isset($data['contacts'])) {
                foreach ($data['contacts'] as $contactData) {
                    if (!empty($contactData['first_name']) || !empty($contactData['last_name'])) {
                        $customer->contacts()->create($contactData);
                    }
                }
            }

            $customer->addInteraction(
                'other',
                'Client créé',
                'Nouveau client ajouté au système',
                Auth::id()
            );
            */

            return $customer;
        });
    }

    public function updateCustomer(Customer $customer, array $data): Customer
    {
        return DB::transaction(function () use ($customer, $data) {
            $customer->update($data);
            
            // CORRECTION: Commenté temporairement
            /*
            if (isset($data['contacts'])) {
                $customer->contacts()->delete();
                foreach ($data['contacts'] as $contactData) {
                    if (!empty($contactData['first_name']) || !empty($contactData['last_name'])) {
                        $customer->contacts()->create($contactData);
                    }
                }
            }
            */

            return $customer;
        });
    }
}