<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;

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
            return 0;
        }

        if (!$this->option('quiet')) {
            $this->info('🚀 Première configuration de l\'application SmartStore...');
        }

        $bar = $this->option('quiet') ? null : $this->output->createProgressBar(5);

        // --- Étape 1 : Création du fichier .env ---
        try {
            if (!File::exists(base_path('.env.desktop'))) {
                $this->error('   ❌ Fichier modèle .env.desktop introuvable.');
                return 1;
            }
            File::copy(base_path('.env.desktop'), $envPath);
            
            // Mettre à jour le chemin absolu de la base de données dans le .env
            $this->updateEnvVariable($envPath, 'DB_DATABASE', realpath($dbPath) ?: $dbPath);
            if ($bar) { $bar->advance(); $this->line(' Fichier .env créé à partir du modèle bureau.'); }
        } catch (\Exception $e) {
            $this->error('   ❌ Impossible de créer le fichier .env. Vérifiez les permissions.');
            return 1;
        }

        // --- Étape 2 : Nettoyage du cache de configuration (pour forcer la lecture du nouveau .env) ---
        Artisan::call('config:clear');
        if ($bar) { $bar->advance(); $this->line(' Cache de configuration nettoyé.'); }

        // --- Étape 3 : Génération de la clé d'application ---
        Artisan::call('key:generate', ['--force' => true]);
        if ($bar) { $bar->advance(); $this->line(' Clé d\'application générée.'); }

        // --- Étape 4 : Création du fichier de base de données SQLite ---
        $dbPath = database_path('database.sqlite'); // Redéfinir au cas où la config a changé
        if (!File::exists($dbPath)) {
            try {
                File::put($dbPath, '');
                if ($bar) { $this->line('   ✓ Fichier de base de données (database.sqlite) créé.'); }
            } catch (\Exception $e) {
                $this->error('   ❌ Impossible de créer le fichier de base de données. Vérifiez les permissions du dossier `database`.');
                return 1;
            }
        } else {
            if ($bar) { $this->line('   ✓ Fichier de base de données déjà existant.'); }
        }
        if ($bar) { $bar->advance(); $this->line(' Base de données prête.'); }

        // --- Étape 5 : Lancement des migrations et des seeders ---
        try {
            Artisan::call('migrate:fresh', [
                '--seed' => true, 
                '--force' => true
            ]);
            if ($bar) { $bar->advance(); $this->line(' Structure et données initiales créées.'); }
        } catch (\Exception $e) {
            $this->error('   ❌ Échec des migrations ou des seeders. Erreur : ' . $e->getMessage());
            // Nettoyage partiel pour permettre une nouvelle tentative
            File::delete($envPath);
            File::delete($dbPath);
            return 1;
        }

        // --- Étape 6 : Nettoyage des caches (APRÈS la création du .env) ---
        try {
            Artisan::call('cache:clear');
            Artisan::call('config:clear');
            Artisan::call('route:clear');
            Artisan::call('view:clear');
            if ($bar) { $bar->advance(); $this->line(' Caches nettoyés et configuration optimisée.'); }
        } catch (\Exception $e) {
            $this->warn('   ⚠️ Avertissement : Le nettoyage du cache a échoué. Erreur : ' . $e->getMessage());
        }

        if (!$this->option('quiet')) {
            $bar->finish();
            $this->info("\n✅ Installation terminée avec succès ! L'application est prête à être lancée.");
        }
        return 0;
    }

    protected function updateEnvVariable(string $path, string $key, string $value): void
    {
        $content = file_get_contents($path);
        $escapedValue = str_replace('\\', '\\\\', $value);
        $pattern = "/^{$key}=.*/m";
        $replacement = "{$key}={$escapedValue}";
        file_put_contents($path, preg_replace($pattern, $replacement, $content));
    }
}
