<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Throwable;

class AppInstall extends Command
{
    protected $signature = 'app:install 
                            {--force : Forcer l\'installation même si le .env existe}
                            {--driver=sqlite : Le driver de la base de données (sqlite, mysql)}
                            {--host=127.0.0.1 : L\'hôte de la base de données}
                            {--port=3306 : Le port de la base de données}
                            {--database=smartstore : Le nom de la base de données}
                            {--username=root : L\'utilisateur de la base de données}
                            {--password= : Le mot de passe de la base de données}';
    protected $description = 'Installation de l\'application pour l\'environnement de bureau (SQLite ou MySQL)';

    public function handle()
    {
        $envPath = base_path('.env');
        $dbPath = database_path('database.sqlite');

        if (File::exists($envPath) && !$this->option('force')) {
            $this->info('Application déjà configurée.');
            return Command::SUCCESS;
        }

        $this->info('🚀 Configuration de SmartStore...');
        $bar = $this->output->createProgressBar(5);
        $bar->start();

        try {
            // Étape 1 : .env
            $bar->advance();
            $this->newLine();
            $this->info('   [1/6] Création du .env...');
            
            if (!File::exists(base_path('.env.example'))) {
                throw new \Exception('.env.example introuvable. Ce fichier est nécessaire pour la configuration.');
            }
            File::copy(base_path('.env.example'), $envPath);
            $this->info('   ✓ .env créé');
            
            // Étape 2 : Dossiers
            $bar->advance();
            $this->newLine();
            $this->info('   [2/6] Création des dossiers...');
            
            $directories = [
                storage_path('framework/cache/data'),
                storage_path('framework/sessions'),
                storage_path('framework/views'),
                storage_path('logs'),
                storage_path('app/public'),
                database_path(),
                base_path('bootstrap/cache')
            ];

            foreach ($directories as $dir) {
                if (!File::isDirectory($dir)) {
                    File::makeDirectory($dir, 0755, true, true);
                }
            }
            $this->info('   ✓ Dossiers créés');

            // Étape 3 : Base de données
            $bar->advance();
            $this->newLine();
            $this->info('   [3/6] Configuration de la base de données...');
            $this->setupDatabaseAndEnv($envPath);
            Artisan::call('config:clear');
            $this->info('   ✓ Base configurée');
            // Étape 4 : Clé
            $bar->advance();
            $this->newLine();
            $this->info('   [4/6] Génération de la clé...');
            
            Artisan::call('key:generate', ['--force' => true]);
            Artisan::call('config:clear');
            $this->info('   ✓ Clé générée');

            // Étape 5 : Migrations
            $bar->advance();
            $this->newLine();
            $this->info('   [5/6] Création des tables...');
            
            Artisan::call('migrate:fresh', ['--seed' => true, '--force' => true]);
            $this->info('   ✓ Tables créées');

            // Étape 6 : Seeders
            $bar->advance();
            $this->newLine();
            $this->info('   [6/6] Données initiales...');
            
            try {
                Artisan::call('db:seed', ['--force' => true]);
                $this->info('   ✓ Données créées');
            } catch (\Exception $e) {
                $this->warn('   ⚠ Seeders ignorés: ' . $e->getMessage());
            }

            $bar->finish();
            $this->newLine(2);
            $this->info('✅ Installation terminée !');
            
            return Command::SUCCESS;

        } catch (Throwable $e) {
            $this->newLine();
            $this->error('❌ Erreur: ' . $e->getMessage());

            if (File::exists($envPath)) {
                File::delete($envPath);
                $this->warn('↩️ Rollback : .env supprimé');
            }

            return Command::FAILURE;
        }
    }

    /**
     * Configure la base de données et met à jour le fichier .env en fonction des options.
     */
    protected function setupDatabaseAndEnv(string $envPath): void
    {
        $driver = $this->option('driver');
        $this->info("      -> Driver sélectionné : {$driver}");

        $this->updateEnvVariable($envPath, 'DB_CONNECTION', $driver);

        if ($driver === 'sqlite') {
            $dbPath = database_path('database.sqlite');
            if (!File::exists($dbPath)) {
                File::put($dbPath, '');
                $this->info('      -> Fichier database.sqlite créé.');
            }
            $this->updateEnvVariable($envPath, 'DB_DATABASE', realpath($dbPath) ?: $dbPath);
            $this->updateEnvVariable($envPath, 'DB_HOST', '');
            $this->updateEnvVariable($envPath, 'DB_PORT', '');
            $this->updateEnvVariable($envPath, 'DB_USERNAME', '');
            $this->updateEnvVariable($envPath, 'DB_PASSWORD', '');
        } elseif ($driver === 'mysql') {
            $dbHost = $this->option('host');
            $dbPort = $this->option('port');
            $dbName = $this->option('database');
            $dbUser = $this->option('username');
            $dbPass = $this->option('password');

            $this->updateEnvVariable($envPath, 'DB_HOST', $dbHost);
            $this->updateEnvVariable($envPath, 'DB_PORT', $dbPort);
            $this->updateEnvVariable($envPath, 'DB_DATABASE', $dbName);
            $this->updateEnvVariable($envPath, 'DB_USERNAME', $dbUser);
            $this->updateEnvVariable($envPath, 'DB_PASSWORD', '"' . $dbPass . '"');

            // Tentative de création de la base de données si elle n'existe pas
            try {
                $pdo = new \PDO("mysql:host=$dbHost;port=$dbPort", $dbUser, $dbPass);
                $pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
                $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbName` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                $this->info("      -> Base de données '$dbName' assurée.");
            } catch (Throwable $e) {
                throw new \Exception("Impossible de se connecter ou de créer la base de données MySQL. Vérifiez les informations. Erreur: " . $e->getMessage());
            }
        }
    }

    /**
     * Met à jour une variable dans le fichier .env.
     */
    protected function updateEnvVariable(string $path, string $key, string $value): void
    {
        $content = file_get_contents($path);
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