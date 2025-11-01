<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\BankAccount;
use App\Models\BankDeposit;
use App\Models\User;
use Carbon\Carbon;

class BankDataSeeder extends Seeder
{
    public function run()
    {
        // Utiliser l'utilisateur Super Admin existant
        $user = User::where('email', 'superadmin@smartstore.com')->first();
        
        if (!$user) {
            $user = User::first();
        }

        $this->command->info("Utilisation de l'utilisateur: " . $user->name);

        // Créer des comptes bancaires
        $accounts = [
            [
                'name' => 'Compte Principal BICEC',
                'bank_name' => 'BICEC',
                'account_number' => '00123456789',
                'account_type' => 'checking',
                'currency' => 'XAF',
                'current_balance' => 5000000,
                'initial_balance' => 5000000,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Compte Épargne SGBC',
                'bank_name' => 'SGBC',
                'account_number' => '00987654321',
                'account_type' => 'savings',
                'currency' => 'XAF',
                'current_balance' => 2500000,
                'initial_balance' => 2500000,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Compte Professionnel Afriland',
                'bank_name' => 'Afriland First Bank',
                'account_number' => '00555123456',
                'account_type' => 'business',
                'currency' => 'XAF',
                'current_balance' => 7500000,
                'initial_balance' => 7500000,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ];

        foreach ($accounts as $accountData) {
            BankAccount::create($accountData);
        }

        // Créer des dépôts bancaires avec le bon statut "completed"
        $deposits = [
            // Dépôts pour le compte principal
            [
                'user_id' => $user->id,
                'bank_account_id' => 1,
                'sale_id' => null,
                'reference' => 'VTE-001',
                'amount' => 500000,
                'deposit_date' => Carbon::now()->subDays(5),
                'deposit_method' => 'transfer',
                'check_number' => null,
                'description' => 'Vente produits électroniques',
                'status' => 'completed', // CORRIGÉ : 'completed' au lieu de 'verified'
                'notes' => 'Client: Tech Solutions SARL',
                'attachment' => null,
                'created_at' => now(),
                'updated_at' => now(),
                'deleted_at' => null,
            ],
            [
                'user_id' => $user->id,
                'bank_account_id' => 1,
                'sale_id' => null,
                'reference' => 'VTE-002',
                'amount' => 750000,
                'deposit_date' => Carbon::now()->subDays(3),
                'deposit_method' => 'check',
                'check_number' => 'CHK-456789',
                'description' => 'Paiement client Entreprise XYZ',
                'status' => 'completed', // CORRIGÉ
                'notes' => 'Chèque numéro 456789',
                'attachment' => null,
                'created_at' => now(),
                'updated_at' => now(),
                'deleted_at' => null,
            ],
            [
                'user_id' => $user->id,
                'bank_account_id' => 1,
                'sale_id' => null,
                'reference' => 'VTE-003',
                'amount' => 300000,
                'deposit_date' => Carbon::now()->subDays(1),
                'deposit_method' => 'cash',
                'check_number' => null,
                'description' => 'Vente en ligne',
                'status' => 'pending', // Garder pending pour montrer les différents statuts
                'notes' => 'Paiement en espèces',
                'attachment' => null,
                'created_at' => now(),
                'updated_at' => now(),
                'deleted_at' => null,
            ],

            // Dépôts pour le compte épargne
            [
                'user_id' => $user->id,
                'bank_account_id' => 2,
                'sale_id' => null,
                'reference' => 'TRF-001',
                'amount' => 200000,
                'deposit_date' => Carbon::now()->subDays(10),
                'deposit_method' => 'transfer',
                'check_number' => null,
                'description' => 'Transfert épargne mensuel',
                'status' => 'completed', // CORRIGÉ
                'notes' => 'Transfert automatique mensuel',
                'attachment' => null,
                'created_at' => now(),
                'updated_at' => now(),
                'deleted_at' => null,
            ],
            [
                'user_id' => $user->id,
                'bank_account_id' => 2,
                'sale_id' => null,
                'reference' => 'INT-001',
                'amount' => 150000,
                'deposit_date' => Carbon::now()->subDays(2),
                'deposit_method' => 'interest',
                'check_number' => null,
                'description' => 'Intérêts épargne',
                'status' => 'completed', // CORRIGÉ
                'notes' => 'Intérêts trimestriels',
                'attachment' => null,
                'created_at' => now(),
                'updated_at' => now(),
                'deleted_at' => null,
            ],

            // Dépôts pour le compte professionnel
            [
                'user_id' => $user->id,
                'bank_account_id' => 3,
                'sale_id' => null,
                'reference' => 'PROJ-001',
                'amount' => 1200000,
                'deposit_date' => Carbon::now()->subDays(7),
                'deposit_method' => 'transfer',
                'check_number' => null,
                'description' => 'Paiement projet client ABC',
                'status' => 'completed', // CORRIGÉ
                'notes' => 'Projet: Développement application mobile',
                'attachment' => null,
                'created_at' => now(),
                'updated_at' => now(),
                'deleted_at' => null,
            ],
            [
                'user_id' => $user->id,
                'bank_account_id' => 3,
                'sale_id' => null,
                'reference' => 'ACT-001',
                'amount' => 800000,
                'deposit_date' => Carbon::now()->subDays(4),
                'deposit_method' => 'check',
                'check_number' => 'CHK-123456',
                'description' => 'Acompte contrat',
                'status' => 'completed', // CORRIGÉ
                'notes' => 'Acompte pour contrat de maintenance',
                'attachment' => null,
                'created_at' => now(),
                'updated_at' => now(),
                'deleted_at' => null,
            ]
        ];

        foreach ($deposits as $depositData) {
            DB::table('bank_deposits')->insert($depositData);
        }

        // Vérifier si la table bank_statements existe et créer des données de test
        if (DB::getSchemaBuilder()->hasTable('bank_statements')) {
            $statements = [
                [
                    'bank_account_id' => 1,
                    'transaction_date' => Carbon::now()->subDays(6),
                    'amount' => -150000, // Retrait
                    'description' => 'Retrait guichet',
                    'reference' => 'RET-001',
                    'transaction_type' => 'withdrawal',
                    'created_at' => now(),
                    'updated_at' => now(),
                    'deleted_at' => null,
                ],
                [
                    'bank_account_id' => 1,
                    'transaction_date' => Carbon::now()->subDays(4),
                    'amount' => -50000, // Frais
                    'description' => 'Frais de tenue de compte',
                    'reference' => 'FRAIS-001',
                    'transaction_type' => 'fee',
                    'created_at' => now(),
                    'updated_at' => now(),
                    'deleted_at' => null,
                ],
                [
                    'bank_account_id' => 1,
                    'transaction_date' => Carbon::now()->subDays(2),
                    'amount' => -200000, // Transfert
                    'description' => 'Transfert vers épargne',
                    'reference' => 'VIR-001',
                    'transaction_type' => 'transfer',
                    'created_at' => now(),
                    'updated_at' => now(),
                    'deleted_at' => null,
                ],
                [
                    'bank_account_id' => 2,
                    'transaction_date' => Carbon::now()->subDays(2),
                    'amount' => 200000, // Dépôt (le transfert reçu)
                    'description' => 'Transfert reçu',
                    'reference' => 'VIR-001',
                    'transaction_type' => 'deposit',
                    'created_at' => now(),
                    'updated_at' => now(),
                    'deleted_at' => null,
                ]
            ];

            foreach ($statements as $statementData) {
                DB::table('bank_statements')->insert($statementData);
            }
        }

        $this->command->info('Données bancaires de test créées avec succès!');
        $this->command->info('- ' . BankAccount::count() . ' comptes bancaires');
        $this->command->info('- ' . DB::table('bank_deposits')->count() . ' dépôts bancaires');
        
        if (DB::getSchemaBuilder()->hasTable('bank_statements')) {
            $statementCount = DB::table('bank_statements')->count();
            $this->command->info('- ' . $statementCount . ' relevés bancaires');
        }
    }
}