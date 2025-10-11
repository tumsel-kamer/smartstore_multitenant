<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Receivable;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ReceivableReminderTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Nettoyer la table avant de la remplir
        DB::table('receivable_reminders')->delete();

        // Récupérer les créances et les utilisateurs nécessaires
        $receivables = Receivable::whereIn('status', ['pending', 'partial', 'overdue'])->get();
        $users = User::all();

        if ($receivables->isEmpty() || $users->isEmpty()) {
            $this->command->warn('Impossible de créer des rappels. Veuillez vous assurer que les seeders pour les créances (Receivable) et les utilisateurs (User) ont été exécutés.');
            return;
        }

        $this->command->info('Création de rappels de créances...');

        $remindersCreated = 0;

        // Boucler sur un sous-ensemble de créances pour créer des rappels
        foreach ($receivables->take(10) as $receivable) {
            // Simuler l'authentification d'un utilisateur pour que `auth()->id()` fonctionne
            $sendingUser = $users->random();
            Auth::login($sendingUser);

            // Créer 1 à 3 rappels par créance
            $numberOfReminders = rand(1, 3);
            for ($i = 0; $i < $numberOfReminders; $i++) {
                $type = ['email', 'sms', 'call'][array_rand(['email', 'sms', 'call'])];
                
                // Utilise la méthode existante dans le modèle Receivable pour créer le rappel
                $reminder = $receivable->sendReminder($type);

                // Mettre à jour la date d'envoi pour simuler un historique
                $reminder->sent_date = fake()->dateTimeBetween($receivable->issue_date, 'now');
                $reminder->save();

                $remindersCreated++;
            }
        }

        // Se déconnecter après la simulation
        Auth::logout();

        $this->command->info("✅ {$remindersCreated} rappels de créances ont été créés avec succès.");
    }
}
