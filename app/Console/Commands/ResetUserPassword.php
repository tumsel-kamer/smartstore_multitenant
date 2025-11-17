<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class ResetUserPassword extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users:reset-password {email} {password?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Réinitialiser le mot de passe d\'un utilisateur';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        $password = $this->argument('password');

        // Trouver l'utilisateur
        $user = User::where('email', $email)->first();

        if (!$user) {
            $this->error("❌ Utilisateur avec l'email '{$email}' introuvable.");
            return 1;
        }

        // Demander le mot de passe si non fourni
        if (!$password) {
            $password = $this->secret('Nouveau mot de passe');
            $passwordConfirm = $this->secret('Confirmez le mot de passe');

            if ($password !== $passwordConfirm) {
                $this->error('❌ Les mots de passe ne correspondent pas.');
                return 1;
            }
        }

        // Validation du mot de passe
        if (strlen($password) < 8) {
            $this->error('❌ Le mot de passe doit contenir au moins 8 caractères.');
            return 1;
        }

        // Réinitialiser le mot de passe
        $user->password = Hash::make($password);
        $user->save();

        $this->newLine();
        $this->info('═══════════════════════════════════════════════════════════════');
        $this->info('✅ MOT DE PASSE RÉINITIALISÉ AVEC SUCCÈS');
        $this->info('═══════════════════════════════════════════════════════════════');
        $this->newLine();
        $this->line("Utilisateur : {$user->name}");
        $this->line("Email       : {$user->email}");
        $this->line("Nouveau mot de passe : {$password}");
        $this->newLine();
        $this->comment('💡 Conservez ce mot de passe en lieu sûr.');
        $this->newLine();

        return 0;
    }
}