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

        // --- Étape 1 : Création du fichier .env ---
        try {
            File::copy(base_path('.env.example'), $envPath);
            // Remplacer les valeurs par défaut pour SQLite
            $dbAbsolutePath = realpath($dbPath);
            file_put_contents($envPath, preg_replace(
                '/^DB_DATABASE=.*$/m',
                'DB_DATABASE=' . $dbAbsolutePath,
                file_get_contents($envPath)
            ));
            $this->line('   [1/5] Fichier .env créé avec succès.');
        } catch (\Exception $e) {
            $this->error('   ❌ Impossible de créer le fichier .env. Vérifiez les permissions.');
            return 1;
        }

        // --- Étape 2 : Génération de la clé d'application ---
        Artisan::call('key:generate');
        $this->line('   [2/5] Clé d\'application générée.');

        // --- Étape 3 : Création du fichier de base de données SQLite ---
        // C'est l'étape cruciale que vous demandiez.
        $this->line('   [3/5] Création de la base de données SQLite...');
        if (!File::exists($dbPath)) {
            try {
                File::put($dbPath, ''); // Crée un fichier vide
                $this->line('   ✓ Fichier de base de données (database.sqlite) créé.');
            } catch (\Exception $e) {
                $this->error('   ❌ Impossible de créer le fichier de base de données. Vérifiez les permissions du dossier `database`.');
                return 1;
            }
        } else {
            $this->line('   ✓ Fichier de base de données déjà existant.');
        }

        // --- Étape 4 : Lancement des migrations et des seeders ---
        $this->line('   [4/5] Création de la structure de la base de données et des données initiales...');
        try {
            Artisan::call('migrate:fresh', ['--seed' => true, '--force' => true]);
            $this->line('   ✓ Migrations et seeders exécutés.');
        } catch (\Exception $e) {
            $this->error('   ❌ Échec des migrations ou des seeders. Erreur : ' . $e->getMessage());
            // Nettoyage partiel pour permettre une nouvelle tentative
            File::delete($envPath);
            File::delete($dbPath);
            return 1;
        }

        // --- Étape 5 : Optimisation de l'application ---
        $this->info('   [5/5] Optimisation des caches...');
        Artisan::call('config:cache');
        Artisan::call('route:cache');
        $this->info('   ✓ Caches de configuration et de routes créés.');

        if (!$this->option('quiet')) {
            $this->info("\n✅ Installation terminée avec succès ! L'application est prête à être lancée.");
        }
        return 0;
    }
}
