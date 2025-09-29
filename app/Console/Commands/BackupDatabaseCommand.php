<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use ZipArchive;
use Carbon\Carbon;

class BackupDatabaseCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'smartstore:backup-db {--filename=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Crée une sauvegarde compressée (ZIP) de la base de données SQLite.';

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

        $dbPath = config('database.connections.sqlite.database');

        // 2. Vérifier que le fichier de base de données existe
        if (!File::exists($dbPath)) {
            $this->error("Le fichier de base de données n'a pas été trouvé à l'emplacement : {$dbPath}");
            return Command::FAILURE;
        }

        $this->info('📦 Création de la sauvegarde de la base de données...');

        // 3. Définir le chemin et le nom du fichier de sauvegarde
        $backupPath = storage_path('app/backups');
        $filename = $this->option('filename') 
            ? $this->option('filename') . '.zip'
            : 'backup-smartstore-' . Carbon::now()->format('Y-m-d_H-i-s') . '.zip';
        
        $zipFilePath = $backupPath . DIRECTORY_SEPARATOR . $filename;

        try {
            // Créer le dossier de sauvegarde s'il n'existe pas
            if (!File::isDirectory($backupPath)) {
                File::makeDirectory($backupPath, 0755, true, true);
            }

            // 4. Créer l'archive ZIP
            $zip = new ZipArchive();
            if ($zip->open($zipFilePath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== TRUE) {
                throw new \Exception("Impossible de créer l'archive ZIP à l'emplacement : {$zipFilePath}");
            }

            // 5. Ajouter le fichier de la base de données à l'archive
            $zip->addFile($dbPath, 'database.sqlite');
            $zip->close();

            $this->info("✅ Sauvegarde créée avec succès !");
            $this->line("   Fichier : <comment>{$zipFilePath}</comment>");

            return Command::SUCCESS;

        } catch (\Exception $e) {
            Log::error('Erreur lors de la création de la sauvegarde SQLite : ' . $e->getMessage());
            $this->error('❌ Une erreur est survenue lors de la création de la sauvegarde.');
            $this->error($e->getMessage());
            return Command::FAILURE;
        }
    }
}