<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Customer;
use App\Models\CustomerGroup;
use App\Models\CustomerContact;
use App\Models\User;
use Illuminate\Support\Facades\Schema;

class CustomersTableSeeder extends Seeder
{
    public function run()
    {
        // Créer des groupes de clients - FIXED: use correct column names
        $groups = [
            [
                'name' => 'Premium',
                'description' => 'Clients premium avec avantages spéciaux',
                'discount_percentage' => 10.00,
                'is_active' => true  // Changed from 'status' => 'active'
            ],
            [
                'name' => 'Standard',
                'description' => 'Clients standards',
                'discount_percentage' => 5.00,
                'is_active' => true  // Changed from 'status' => 'active'
            ],
            [
                'name' => 'Grossiste',
                'description' => 'Clients grossistes',
                'discount_percentage' => 15.00,
                'is_active' => true  // Changed from 'status' => 'active'
            ],
            [
                'name' => 'VIP',
                'description' => 'Clients VIP avec service personnalisé',
                'discount_percentage' => 20.00,
                'is_active' => true  // Changed from 'status' => 'active'
            ]
        ];

        // Clear existing groups if any and insert new ones
        CustomerGroup::truncate();
        $createdGroups = [];
        foreach ($groups as $groupData) {
            $createdGroups[] = CustomerGroup::create($groupData);
        }

        // Créer des clients de test - FIXED: use correct column names
        $customers = [
            [
                'company_name' => 'TechCorp Solutions',
                'customer_code' => 'TC001',
                'type' => 'company',
                'name' => 'TechCorp Solutions',
                'email' => 'contact@techcorp.com',
                'phone' => '+33 1 23 45 67 89',
                'address' => '123 Rue de la Technologie',
                'city' => 'Paris',
                'postal_code' => '75001',
                'country' => 'France',
                'tax_number' => 'FR12345678901',
                'payment_terms' => 30,
                'credit_limit' => 50000.00,
                'status' => 'active',
                'notes' => 'Client important avec besoins techniques spécifiques',
                'customer_group_id' => $createdGroups[0]->id // Premium
            ],
            [
                'company_name' => 'Commerce Plus',
                'customer_code' => 'CP002',
                'type' => 'company',
                'name' => 'Commerce Plus',
                'email' => 'admin@commerceplus.fr',
                'phone' => '+33 2 34 56 78 90',
                'address' => '456 Avenue du Commerce',
                'city' => 'Lyon',
                'postal_code' => '69000',
                'country' => 'France',
                'tax_number' => 'FR09876543210',
                'payment_terms' => 45,
                'credit_limit' => 25000.00,
                'status' => 'active',
                'notes' => 'Client régulier avec commandes mensuelles',
                'customer_group_id' => $createdGroups[1]->id // Standard
            ],
            [
                'company_name' => 'MegaStore Distribution',
                'customer_code' => 'MS003',
                'type' => 'company',
                'name' => 'MegaStore Distribution',
                'email' => 'orders@megastore.com',
                'phone' => '+33 3 45 67 89 01',
                'address' => '789 Boulevard des Grossistes',
                'city' => 'Marseille',
                'postal_code' => '13000',
                'country' => 'France',
                'tax_number' => 'FR56789012345',
                'payment_terms' => 60,
                'credit_limit' => 100000.00,
                'status' => 'active',
                'notes' => 'Grossiste avec volumes importants',
                'customer_group_id' => $createdGroups[2]->id // Grossiste
            ],
            [
                'company_name' => 'Elite Enterprises',
                'customer_code' => 'EE004',
                'type' => 'company',
                'name' => 'Elite Enterprises',
                'email' => 'vip@elite-ent.com',
                'phone' => '+33 4 56 78 90 12',
                'address' => '321 Rue de l\'Excellence',
                'city' => 'Nice',
                'postal_code' => '06000',
                'country' => 'France',
                'tax_number' => 'FR34567890123',
                'payment_terms' => 15,
                'credit_limit' => 150000.00,
                'status' => 'active',
                'notes' => 'Client VIP avec service prioritaire',
                'customer_group_id' => $createdGroups[3]->id // VIP
            ],
            [
                'company_name' => 'StartupTech',
                'customer_code' => 'ST005',
                'type' => 'company',
                'name' => 'StartupTech',
                'email' => 'hello@startuptech.io',
                'phone' => '+33 5 67 89 01 23',
                'address' => '654 Rue de l\'Innovation',
                'city' => 'Toulouse',
                'postal_code' => '31000',
                'country' => 'France',
                'tax_number' => 'FR78901234567',
                'payment_terms' => 30,
                'credit_limit' => 15000.00,
                'status' => 'active',
                'notes' => 'Jeune entreprise en croissance',
                'customer_group_id' => $createdGroups[1]->id // Standard
            ]
        ];

        // Clear existing customers and create new ones
        Customer::truncate();
        $createdCustomers = [];
        foreach ($customers as $customerData) {
            $createdCustomers[] = Customer::create($customerData);
        }

        // Check if customer_contacts table exists before seeding contacts
        if (Schema::hasTable('customer_contacts')) {
            $contacts = [
                // Contacts pour TechCorp Solutions
                [
                    'customer_id' => $createdCustomers[0]->id,
                    'first_name' => 'Jean',
                    'last_name' => 'Dupont',
                    'email' => 'j.dupont@techcorp.com',
                    'phone' => '+33 1 23 45 67 89',
                    'position' => 'Directeur Achats',
                    'is_primary' => true,
                    'status' => 'active'
                ],
                [
                    'customer_id' => $createdCustomers[0]->id,
                    'first_name' => 'Marie',
                    'last_name' => 'Martin',
                    'email' => 'm.martin@techcorp.com',
                    'phone' => '+33 1 23 45 67 90',
                    'position' => 'Responsable Technique',
                    'is_primary' => false,
                    'status' => 'active'
                ],
                
                // Contacts pour Commerce Plus
                [
                    'customer_id' => $createdCustomers[1]->id,
                    'first_name' => 'Pierre',
                    'last_name' => 'Bernard',
                    'email' => 'p.bernard@commerceplus.fr',
                    'phone' => '+33 2 34 56 78 90',
                    'position' => 'Gérant',
                    'is_primary' => true,
                    'status' => 'active'
                ],
                
                // Contacts pour MegaStore Distribution
                [
                    'customer_id' => $createdCustomers[2]->id,
                    'first_name' => 'Sophie',
                    'last_name' => 'Leroy',
                    'email' => 's.leroy@megastore.com',
                    'phone' => '+33 3 45 67 89 01',
                    'position' => 'Directrice des Achats',
                    'is_primary' => true,
                    'status' => 'active'
                ],
                [
                    'customer_id' => $createdCustomers[2]->id,
                    'first_name' => 'Thomas',
                    'last_name' => 'Moreau',
                    'email' => 't.moreau@megastore.com',
                    'phone' => '+33 3 45 67 89 02',
                    'position' => 'Responsable Logistique',
                    'is_primary' => false,
                    'status' => 'active'
                ],
                
                // Contacts pour Elite Enterprises
                [
                    'customer_id' => $createdCustomers[3]->id,
                    'first_name' => 'Catherine',
                    'last_name' => 'Dubois',
                    'email' => 'c.dubois@elite-ent.com',
                    'phone' => '+33 4 56 78 90 12',
                    'position' => 'PDG',
                    'is_primary' => true,
                    'status' => 'active'
                ],
                
                // Contacts pour StartupTech
                [
                    'customer_id' => $createdCustomers[4]->id,
                    'first_name' => 'Julien',
                    'last_name' => 'Petit',
                    'email' => 'j.petit@startuptech.io',
                    'phone' => '+33 5 67 89 01 23',
                    'position' => 'CTO',
                    'is_primary' => true,
                    'status' => 'active'
                ]
            ];

            CustomerContact::truncate();
            foreach ($contacts as $contactData) {
                CustomerContact::create($contactData);
            }
            
            $this->command->info('Created ' . count($contacts) . ' customer contacts');
        } else {
            $this->command->warn('customer_contacts table does not exist. Skipping contacts creation.');
        }

        $this->command->info('CustomerSeeder completed successfully!');
        $this->command->info('Created ' . count($createdGroups) . ' customer groups');
        $this->command->info('Created ' . count($createdCustomers) . ' customers');
    }
}