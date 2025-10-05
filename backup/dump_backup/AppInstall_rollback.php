<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class AppInstall extends Command
{
    protected $signature = 'app:install';
    protected $description = 'Première configuration de l\'application SmartStore (clé, .env, base SQLite, migrations, seeders)';

    public function handle()
    {
        $this->info('🚀 Première configuration de l\'application SmartStore...');

        $rollback = []; // Liste des fichiers créés à rollbacker en cas d'échec

        try {
            // 1. Créer .env si inexistant
            if (!File::exists(base_path('.env'))) {
                if (File::exists(base_path('.env.example'))) {
                    File::copy(base_path('.env.example'), base_path('.env'));
                    $rollback[] = base_path('.env');
                    $this->info('1/5 ✅ Fichier .env créé à partir du modèle.');
                } else {
                    $this->error('❌ Impossible de trouver .env.example.');
                    return Command::FAILURE;
                }
            }

            // 2. Générer la clé
            $this->call('key:generate', ['--force' => true]);
            $this->info('2/5 ✅ Clé d\'application générée.');

            // 3. Créer la base sqlite si non existante
            $dbPath = database_path('database.sqlite');
            if (!File::exists($dbPath)) {
                File::put($dbPath, '');
                $rollback[] = $dbPath;
                $this->info('3/5 ✅ Fichier de base de données (database.sqlite) créé.');
            }

            // 4. Forcer SQLite dans .env
            $this->setEnv([
                'DB_CONNECTION' => 'sqlite',
                'DB_DATABASE'   => $dbPath,
            ]);
            $this->info('4/5 ✅ Connexion forcée en SQLite.');

            // 5. Lancer les migrations + seed
            $this->call('migrate:fresh', ['--seed' => true, '--force' => true]);
            $this->info('5/5 ✅ Base de données prête avec migrations et seeders.');

            return Command::SUCCESS;
        } catch (\Throwable $e) {
            $this->error('❌ Erreur : ' . $e->getMessage());

            // Rollback des fichiers créés
            foreach ($rollback as $file) {
                if (File::exists($file)) {
                    File::delete($file);
                    $this->warn("↩️ Rollback : suppression de $file");
                }
            }

            return Command::FAILURE;
        }
    }

    /**
     * Réécrire les variables .env
     */
    protected function setEnv(array $values)
    {
        $envPath = base_path('.env');
        $content = File::get($envPath);

        foreach ($values as $key => $value) {
            $pattern = "/^{$key}=.*$/m";
            $replacement = "{$key}=\"{$value}\"";

            if (preg_match($pattern, $content)) {
                $content = preg_replace($pattern, $replacement, $content);
            } else {
                $content .= "\n{$replacement}";
            }
        }

        File::put($envPath, $content);
    }
}