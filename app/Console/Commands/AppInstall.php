<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Artisan;
use Throwable;

class AppInstall extends Command
{
    protected $signature = 'app:install {--force : Force l\'installation}';
    protected $description = 'Installation de l\'application en environnement de bureau';

    public function handle()
    {
        $envPath = base_path('.env');
        $dbPath = database_path('database.sqlite');

        if (File::exists($envPath) && !$this->option('force')) {
            $this->info('Application déjà configurée.');
            return Command::SUCCESS;
        }

        $this->info('🚀 Configuration de SmartStore...');
        $bar = $this->output->createProgressBar(6);
        $bar->start();

        try {
            // Étape 1 : .env
            $bar->advance();
            $this->newLine();
            $this->info('   [1/6] Création du .env...');
            
            if (!File::exists(base_path('.env.desktop'))) {
                throw new \Exception('.env.desktop introuvable');
            }
            File::copy(base_path('.env.desktop'), $envPath);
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
            $this->info('   [3/6] Base de données...');
            
            if (!File::exists($dbPath)) {
                File::put($dbPath, '');
            }
            $this->updateEnvVariable($envPath, 'DB_DATABASE', realpath($dbPath) ?: $dbPath);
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
            
            try {
                \DB::connection()->getPdo();
            } catch (\Exception $e) {
                throw new \Exception('Connexion BD impossible: ' . $e->getMessage());
            }

            Artisan::call('migrate:fresh', ['--force' => true]);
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