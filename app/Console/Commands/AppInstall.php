<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Artisan;
use Throwable;

class AppInstall extends Command
{
    protected $signature = 'app:install';
    protected $description = 'Finalise l\'installation de l\'application en environnement de bureau (création du .env, de la base de données SQLite, migrations).';

    public function handle()
    {
        $envPath = base_path('.env');
        $dbPath = database_path('database.sqlite');

        // Si le .env existe, on considère que l'installation est déjà faite.
        if (File::exists($envPath)) {
            $this->info('L\'application semble déjà configurée. Aucune action requise.');
            return Command::SUCCESS;
        }

        if (!$this->option('quiet')) {
            $this->info('🚀 Première configuration de l\'application SmartStore...');
        }

        $bar = $this->option('quiet') ? null : $this->output->createProgressBar(6);

        try {
            // --- Étape 1 : Création du fichier .env ---
            if (!File::exists(base_path('.env.desktop'))) {
                $this->error('   ❌ Fichier modèle .env.desktop introuvable.');
                return Command::FAILURE;
            }
            File::copy(base_path('.env.desktop'), $envPath);
            if ($bar) { $bar->advance(); $this->line(' Fichier .env créé à partir du modèle bureau.'); }

            // --- Étape 2 : Création du fichier de base de données SQLite ---
            if (!File::exists($dbPath)) {
                File::put($dbPath, '');
                if ($bar) { $this->line('   ✓ Fichier de base de données (database.sqlite) créé.'); }
            } else {
                if ($bar) { $this->line('   ✓ Fichier de base de données déjà existant.'); }
            }
            if ($bar) { $bar->advance(); $this->line(' Base de données prête.'); }

            // --- Étape 3 : Mise à jour du .env avec le chemin absolu ---
            $this->updateEnvVariable($envPath, 'DB_DATABASE', realpath($dbPath) ?: $dbPath);
            if ($bar) { $bar->advance(); $this->line(' Chemin de la base de données mis à jour dans .env.'); }

            // --- Étape 4 : Nettoyage du cache de configuration (pour forcer la lecture du nouveau .env) ---
            Artisan::call('config:clear');
            if ($bar) { $bar->advance(); $this->line(' Cache de configuration nettoyé.'); }

            // --- Étape 5 : Génération de la clé d'application ---
            $this->call('key:generate', ['--force' => true]);
            if ($bar) { $bar->advance(); $this->line(' Clé d\'application générée.'); }

            // --- Étape 6 : Lancement des migrations et des seeders ---
            $this->call('migrate:fresh', ['--seed' => true, '--force' => true]);
            if ($bar) { $bar->advance(); $this->line(' Structure et données initiales créées.'); }

            if (!$this->option('quiet')) {
                $bar->finish();
                $this->info("\n✅ Installation terminée avec succès ! L'application est prête à être lancée.");
            }
            return Command::SUCCESS;

        } catch (Throwable $e) {
            $this->error('❌ Erreur : ' . $e->getMessage());

            // Rollback des fichiers créés
            if (File::exists($envPath)) {
                File::delete($envPath);
                $this->warn("↩️ Rollback : suppression de .env");
            }
            // On ne supprime pas la DB pour ne pas perdre de données si elle existait déjà

            return Command::FAILURE;
        }
    }

    /**
     * Met à jour une variable dans le fichier .env.
     */
    protected function updateEnvVariable(string $path, string $key, string $value): void
    {
        $content = file_get_contents($path);

        // Échapper les backslashes pour Windows, puis les doubler pour la regex
        $escapedValue = str_replace('\\', '\\\\', $value);

        $pattern = "/^{$key}=.*/m";
        $replacement = "{$key}={$escapedValue}";

        if (preg_match($pattern, $content)) {
            $content = preg_replace($pattern, $replacement, $content);
        } else {
            $content .= "\n" . $replacement;
        }

        file_put_contents($path, $content);
    }
}