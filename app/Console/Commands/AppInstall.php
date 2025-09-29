<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;

class AppInstall extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:install';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Finalise l\'installation de l\'application en environnement de bureau (création du .env, de la base de données SQLite, migrations).';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $envPath = base_path('.env');
        $dbPath = database_path(env('DB_DATABASE', 'database.sqlite'));

        // Si le .env existe, on considère que l'installation est déjà faite.
        if (File::exists($envPath)) {
            $this->info('L\'application semble déjà configurée. Aucune action requise.');
            return 0;
        }

        // Utiliser l'option --quiet pour supprimer les sorties lors de l'installation
        if (!$this->option('quiet')) {
            $this->info('🚀 Première configuration de l\'application SmartStore...');
        }

        $bar = $this->option('quiet') ? null : $this->output->createProgressBar(6);

        // --- Étape 1 : Nettoyage des caches ---
        try {
            Artisan::call('cache:clear');
            Artisan::call('config:clear');
            Artisan::call('route:clear');
            Artisan::call('view:clear');
            if ($bar) { $bar->advance(); $this->line(' Caches précédents nettoyés.'); }
        } catch (\Exception $e) {
            $this->warn('   ⚠️ Avertissement : Le nettoyage du cache a échoué, mais l\'installation continue. Erreur : ' . $e->getMessage());
        }

        // --- Étape 2 : Création du fichier .env ---
        try {
            File::copy(base_path('.env.example'), $envPath);
            // Remplacer les valeurs par défaut pour SQLite
            $dbAbsolutePath = realpath($dbPath);
            file_put_contents($envPath, preg_replace(
                '/^DB_DATABASE=.*$/m',
                'DB_DATABASE=' . $dbAbsolutePath,
                file_get_contents($envPath)
            ));
            if ($bar) { $bar->advance(); $this->line(' Fichier .env créé.'); }
        } catch (\Exception $e) {
            $this->error('   ❌ Impossible de créer le fichier .env. Vérifiez les permissions.');
            return 1;
        }

        // --- Étape 3 : Génération de la clé d'application ---
        Artisan::call('key:generate', ['--force' => true]);
        if ($bar) { $bar->advance(); $this->line(' Clé d\'application générée.'); }

        // --- Étape 4 : Création du fichier de base de données SQLite ---
        if (!File::exists($dbPath)) {
            try {
                File::put($dbPath, ''); // Crée un fichier vide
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
            // L'option --quiet est propagée automatiquement aux sous-commandes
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

        // --- Étape 6 : Optimisation de l'application ---
        // Les commandes de cache peuvent causer des problèmes dans un environnement hybride.
        // Elles ne sont pas critiques pour une application de bureau et peuvent être désactivées.
        // Artisan::call('config:cache');
        // Artisan::call('route:cache');
        if ($bar) { $bar->advance(); $this->line(' Optimisation ignorée (recommandé pour bureau).'); }

        if (!$this->option('quiet')) {
            $bar->finish();
            $this->info("\n✅ Installation terminée avec succès ! L'application est prête à être lancée.");
        }
        return 0;
    }
}
