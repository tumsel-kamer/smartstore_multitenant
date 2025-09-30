<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use ZipArchive;

class RestoreDatabaseCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'smartstore:restore-db {backupFile : Le chemin vers le fichier de sauvegarde ZIP.} {--force}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Restaure la base de données SQLite depuis une sauvegarde compressée (ZIP).';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        // 1. Vérifier que la connexion est bien SQLite
        if (config('database.default') !== 'sqlite') {
            $this->error('Cette commande ne fonctionne qu\'avec une base de données SQLite.');
            return Command::FAILURE;
        }

        $backupFilePath = $this->argument('backupFile');

        // 2. Vérifier que le fichier de sauvegarde existe
        if (!File::exists($backupFilePath)) {
            $this->error("Le fichier de sauvegarde n'a pas été trouvé à l'emplacement : {$backupFilePath}");
            return Command::FAILURE;
        }

        // 3. Demander une confirmation claire et explicite
        if (!$this->option('force') && !$this->confirm('ÊTES-VOUS SÛR ? Toutes les données actuelles seront écrasées par cette sauvegarde. Cette action est irréversible.')) {
            $this->info('Restauration annulée.');
            return Command::SUCCESS;
        }

        // 3.1. Créer une sauvegarde de la base de données actuelle avant de l'écraser
        $this->info('🛡️  Création d\'une sauvegarde de sécurité de la base de données actuelle...');
        $safetyBackupName = 'backup-before-restore-' . now()->format('Y-m-d_H-i-s');
        
        try {
            Artisan::call('smartstore:backup-db', ['--filename' => $safetyBackupName]);
            $output = Artisan::output();
            $this->info("   Sauvegarde de sécurité créée. Vous pouvez la trouver dans le dossier storage/app/backups/");
        } catch (\Exception $e) {
            $this->error("❌ Impossible de créer la sauvegarde de sécurité. La restauration est annulée.");
            Log::error("Échec de la sauvegarde de sécurité avant restauration: " . $e->getMessage());
            return Command::FAILURE;
        }
        
        $this->info('🔄 Restauration de la base de données en cours...');

        $dbPath = config('database.connections.sqlite.database');
        $tempExtractPath = storage_path('app/temp_restore_' . time());

        try {
            // 4. Créer l'archive ZIP et vérifier son contenu
            $zip = new ZipArchive();
            if ($zip->open($backupFilePath) !== true) {
                throw new \Exception("Impossible d'ouvrir l'archive ZIP.");
            }

            if ($zip->locateName('database.sqlite') === false) {
                throw new \Exception("L'archive ne contient pas de fichier 'database.sqlite'.");
            }

            // 5. Extraire la base de données dans un dossier temporaire
            File::makeDirectory($tempExtractPath, 0755, true, true);
            $zip->extractTo($tempExtractPath);
            $zip->close();

            $restoredDbPath = $tempExtractPath . '/database.sqlite';

            // 6. Remplacer l'ancienne base de données par la nouvelle
            if (!File::move($restoredDbPath, $dbPath)) {
                throw new \Exception("Impossible de remplacer le fichier de base de données. Vérifiez les permissions.");
            }

            $this->info("✅ Restauration terminée avec succès !");
            $this->line("   La base de données a été restaurée depuis : <comment>{$backupFilePath}</comment>");

            return Command::SUCCESS;
        } catch (\Exception $e) {
            Log::error('Erreur lors de la restauration de la base de données : ' . $e->getMessage());
            $this->error('❌ Une erreur est survenue lors de la restauration.');
            $this->error($e->getMessage());
            return Command::FAILURE;
        } finally {
            // 7. Nettoyer le dossier temporaire
            if (File::isDirectory($tempExtractPath)) {
                File::deleteDirectory($tempExtractPath);
            }
        }
    }
}
