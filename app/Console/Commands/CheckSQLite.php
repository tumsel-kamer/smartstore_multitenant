<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;

class CheckSQLite extends Command
{
    protected $signature = 'db:check-sqlite 
                            {path? : Chemin vers le fichier SQLite, par défaut celui du .env} 
                            {--create : Crée la base si elle n\'existe pas et lance les migrations}';

    protected $description = 'Vérifie si la base SQLite existe, la crée si demandé, et liste ses tables.';

    public function handle()
    {
        // Déterminer le chemin
        $path = $this->argument('path') ?: database_path(basename(env('DB_DATABASE')));

        // Vérification existence du fichier
        if (!file_exists($path)) {
            $this->warn("⚠ La base SQLite n'existe pas : $path");

            if ($this->option('create')) {
                $this->info("📦 Création du fichier SQLite...");
                // Création d'un fichier vide
                touch($path);

                $this->info("✅ Base SQLite créée !");
                $this->info("🚀 Lancement des migrations...");
                
                Artisan::call('migrate', ['--force' => true]);
                $this->line(Artisan::output());
            } else {
                $this->line("💡 Utilise l'option --create pour la créer automatiquement.");
                return Command::FAILURE;
            }
        } else {
            $this->info("✅ La base SQLite existe : $path");
        }

        // Affichage des tables
        try {
            $tables = DB::select("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'");
            $count = count($tables);

            $this->line("Nombre de tables utilisateur : $count");

            if ($count > 0) {
                foreach ($tables as $t) {
                    $this->line("- {$t->name}");
                }
            } else {
                $this->warn("⚠ Aucune table trouvée dans cette base.");
            }
        } catch (\Exception $e) {
            $this->error("Erreur lors de la lecture de la base : " . $e->getMessage());
            return Command::FAILURE;
        }

        return Command::SUCCESS;
    }
}