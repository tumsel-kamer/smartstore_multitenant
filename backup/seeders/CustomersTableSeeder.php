<?php
// database/seeders/CustomerSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Customer;
use App\Models\CustomerGroup;
use App\Models\CustomerContact;
use App\Models\User;

class CustomerTableSeeder extends Seeder
{
    public function run()
    {
        // Créer des groupes de clients
        $groups = [
            [
                'name' => 'Premium',
                'description' => 'Clients premium avec avantages spéciaux',
                'discount_percentage' => 10.00,
                'is_active' => true
            ],
            [
                'name' => 'Standard',
                'description' => 'Clients standards',
                'discount_percentage' => 5.00,
                'is_active' => true
            ],
            [
                'name' => 'Grossiste',
                'description' => 'Clients grossistes',
                'discount_percentage' => 15.00,
                'is_active' => true
            ],
            [
                'name' => 'VIP',
                'description' => 'Clients VIP avec service personnalisé',
                'discount_percentage' => 20.00,
                'is_active' => true
            ]
        ];

        // Insérer les groupes de clients
        $createdGroups = [];
        foreach ($groups as $groupData) {
            $createdGroups[] = CustomerGroup::create($groupData);
        }

        // Créer des clients de test
        $customers = [
            [
                'company_name' => 'TechCorp Solutions',
                'customer_code' => 'TC001',
                'email' => 'contact@techcorp.com',
                'phone' => '+33 1 23 45 67 89',
                'address' => '123 Rue de la Technologie',
                'city' => 'Paris',
                'postal_code' => '75001',
                'country' => 'France',
                'tax_number' => 'FR12345678901',
                'payment_terms' => 30,
                'credit_limit' => 50000.00,
                'is_active' => true,
                'notes' => 'Client important avec besoins techniques spécifiques',
                'group_id' => $createdGroups[0]->id // Premium
            ],
            [
                'company_name' => 'Commerce Plus',
                'customer_code' => 'CP002',
                'email' => 'admin@commerceplus.fr',
                'phone' => '+33 2 34 56 78 90',
                'address' => '456 Avenue du Commerce',
                'city' => 'Lyon',
                'postal_code' => '69000',
                'country' => 'France',
                'tax_number' => 'FR09876543210',
                'payment_terms' => 45,
                'credit_limit' => 25000.00,
                'is_active' => true,
                'notes' => 'Client régulier avec commandes mensuelles',
                'group_id' => $createdGroups[1]->id // Standard
            ],
            [
                'company_name' => 'MegaStore Distribution',
                'customer_code' => 'MS003',
                'email' => 'orders@megastore.com',
                'phone' => '+33 3 45 67 89 01',
                'address' => '789 Boulevard des Grossistes',
                'city' => 'Marseille',
                'postal_code' => '13000',
                'country' => 'France',
                'tax_number' => 'FR56789012345',
                'payment_terms' => 60,
                'credit_limit' => 100000.00,
                'is_active' => true,
                'notes' => 'Grossiste avec volumes importants',
                'group_id' => $createdGroups[2]->id // Grossiste
            ],
            [
                'company_name' => 'Elite Enterprises',
                'customer_code' => 'EE004',
                'email' => 'vip@elite-ent.com',
                'phone' => '+33 4 56 78 90 12',
                'address' => '321 Rue de l\'Excellence',
                'city' => 'Nice',
                'postal_code' => '06000',
                'country' => 'France',
                'tax_number' => 'FR34567890123',
                'payment_terms' => 15,
                'credit_limit' => 150000.00,
                'is_active' => true,
                'notes' => 'Client VIP avec service prioritaire',
                'group_id' => $createdGroups[3]->id // VIP
            ],
            [
                'company_name' => 'StartupTech',
                'customer_code' => 'ST005',
                'email' => 'hello@startuptech.io',
                'phone' => '+33 5 67 89 01 23',
                'address' => '654 Rue de l\'Innovation',
                'city' => 'Toulouse',
                'postal_code' => '31000',
                'country' => 'France',
                'tax_number' => 'FR78901234567',
                'payment_terms' => 30,
                'credit_limit' => 15000.00,
                'is_active' => true,
                'notes' => 'Jeune entreprise en croissance',
                'group_id' => $createdGroups[1]->id // Standard
            ]
        ];

        // Créer les clients
        $createdCustomers = [];
        foreach ($customers as $customerData) {
            $createdCustomers[] = Customer::create($customerData);
        }

        // Créer des contacts pour chaque client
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
                'is_active' => true
            ],
            [
                'customer_id' => $createdCustomers[0]->id,
                'first_name' => 'Marie',
                'last_name' => 'Martin',
                'email' => 'm.martin@techcorp.com',
                'phone' => '+33 1 23 45 67 90',
                'position' => 'Responsable Technique',
                'is_primary' => false,
                'is_active' => true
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
                'is_active' => true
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
                'is_active' => true
            ],
            [
                'customer_id' => $createdCustomers[2]->id,
                'first_name' => 'Thomas',
                'last_name' => 'Moreau',
                'email' => 't.moreau@megastore.com',
                'phone' => '+33 3 45 67 89 02',
                'position' => 'Responsable Logistique',
                'is_primary' => false,
                'is_active' => true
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
                'is_active' => true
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
                'is_active' => true
            ]
        ];

        // Créer les contacts
        foreach ($contacts as $contactData) {
            CustomerContact::create($contactData);
        }

        // Optionnel : Associer des utilisateurs existants à certains clients
        // (si vous avez un système d'utilisateurs liés aux clients)
        /*
        $users = User::limit(3)->get();
        if ($users->count() > 0) {
            $createdCustomers[0]->users()->attach($users[0]->id);
            if (isset($users[1])) {
                $createdCustomers[1]->users()->attach($users[1]->id);
            }
            if (isset($users[2])) {
                $createdCustomers[2]->users()->attach($users[2]->id);
            }
        }
        */

        $this->command->info('CustomerSeeder completed successfully!');
        $this->command->info('Created ' . count($createdGroups) . ' customer groups');
        $this->command->info('Created ' . count($createdCustomers) . ' customers');
        $this->command->info('Created ' . count($contacts) . ' customer contacts');
    }
}