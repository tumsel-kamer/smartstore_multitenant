<?php

namespace App\Services;

use App\Models\Customer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CustomerService
{
    /**
     * Create a new customer with associated contacts and initial interaction.
     *
     * @param array $data The validated request data.
     * @return Customer
     * @throws \Exception
     */
    public function createCustomer(array $data): Customer
    {
        return DB::transaction(function () use ($data) {
            $customer = Customer::create($data);

            // Add contacts if provided
            if (isset($data['contacts'])) {
                foreach ($data['contacts'] as $contactData) {
                    if (!empty($contactData['first_name']) || !empty($contactData['last_name'])) {
                        $customer->contacts()->create($contactData);
                    }
                }
            }

            // Initial interaction
            $customer->addInteraction(
                'other',
                'Client créé',
                'Nouveau client ajouté au système',
                Auth::id()
            );

            return $customer;
        });
    }

    /**
     * Update an existing customer and its contacts.
     *
     * @param Customer $customer The customer to update.
     * @param array $data The validated request data.
     * @return Customer
     * @throws \Exception
     */
    public function updateCustomer(Customer $customer, array $data): Customer
    {
        return DB::transaction(function () use ($customer, $data) {
            $oldData = $customer->toArray();
            $customer->update($data);

            // Handle contacts
            if (isset($data['contacts'])) {
                // Delete existing contacts
                $customer->contacts()->delete();
                
                // Add new contacts
                foreach ($data['contacts'] as $contactData) {
                    if (!empty($contactData['first_name']) || !empty($contactData['last_name'])) {
                        $customer->contacts()->create($contactData);
                    }
                }
            }

            // Log important changes
            $changes = array_diff_assoc($customer->getAttributes(), $oldData);
            if (!empty($changes)) {
                $customer->addInteraction(
                    'other',
                    'Informations modifiées',
                    'Modifications: ' . implode(', ', array_keys($changes)),
                    Auth::id()
                );
            }

            return $customer;
        });
    }
}
