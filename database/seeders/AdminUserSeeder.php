<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer un utilisateur admin par défaut
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Administrateur',
                'username' => 'admin',
                'password' => Hash::make('password123'),
            ]
        );

        // Créer un utilisateur de test
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Utilisateur Test',
                'username' => 'testuser',
                'password' => Hash::make('password123'),
            ]
        );

        $this->command->info('Utilisateurs créés :');
        $this->command->info('- admin@example.com / admin (mot de passe: password123)');
        $this->command->info('- test@example.com / testuser (mot de passe: password123)');
    }
}