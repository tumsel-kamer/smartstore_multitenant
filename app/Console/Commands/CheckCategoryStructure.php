<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CheckCategoryStructure extends Command
{
    protected $signature = 'category:check-structure {--fix : Corriger automatiquement les problèmes}';
    protected $description = 'Vérifier la structure de la table categories';

    public function handle()
    {
        $this->info('🔍 Vérification de la structure de la table categories...');
        $this->newLine();

        $columns = Schema::getColumnListing('categories');
        
        $this->info('Colonnes existantes :');
        foreach ($columns as $column) {
            $this->line("  ✓ {$column}");
        }
        
        $this->newLine();

        // Vérifier les colonnes requises
        $requiredColumns = [
            'id' => 'Identifiant',
            'name' => 'Nom',
            'description' => 'Description',
            'status' => 'Statut',
            'parent_id' => 'ID Parent (hiérarchie)',
            'level' => 'Niveau (hiérarchie)',
        ];

        $missing = [];
        $existing = [];

        foreach ($requiredColumns as $column => $label) {
            if (in_array($column, $columns)) {
                $existing[] = $column;
                $this->info("✓ {$label} ({$column})");
            } else {
                $missing[] = $column;
                $this->error("✗ {$label} ({$column}) - MANQUANT");
            }
        }

        $this->newLine();

        if (empty($missing)) {
            $this->info('✅ Toutes les colonnes requises sont présentes.');
            
            // Vérifier les données
            $this->checkData();
            
            return 0;
        }

        $this->warn(sprintf("⚠️  %d colonne(s) manquante(s) détectée(s).", count($missing)));

        if ($this->option('fix')) {
            $this->fixStructure($missing);
        } else {
            $this->info("\n💡 Pour corriger automatiquement, lancez :");
            $this->line("   php artisan category:check-structure --fix");
        }

        return 0;
    }

    protected function checkData()
    {
        $this->info('📊 Vérification des données...');
        
        $total = DB::table('categories')->count();
        $withParent = DB::table('categories')->whereNotNull('parent_id')->count();
        $withoutParent = DB::table('categories')->whereNull('parent_id')->count();
        
        $this->table(
            ['Métrique', 'Valeur'],
            [
                ['Total catégories', $total],
                ['Avec parent (enfants)', $withParent],
                ['Sans parent (racines)', $withoutParent],
            ]
        );

        // Vérifier les incohérences
        $levelIssues = DB::table('categories')
            ->where(function($q) {
                $q->whereNull('parent_id')->where('level', '!=', 0);
            })
            ->orWhere(function($q) {
                $q->whereNotNull('parent_id')->where('level', '!=', 1);
            })
            ->count();

        if ($levelIssues > 0) {
            $this->warn("⚠️  {$levelIssues} catégorie(s) avec niveau incorrect.");
            
            if ($this->option('fix')) {
                $this->info('Correction des niveaux...');
                DB::table('categories')->whereNull('parent_id')->update(['level' => 0]);
                DB::table('categories')->whereNotNull('parent_id')->update(['level' => 1]);
                $this->info("✓ Niveaux corrigés.");
            }
        } else {
            $this->info('✓ Tous les niveaux sont corrects.');
        }

        // Vérifier les références invalides
        $invalidRefs = DB::table('categories as c')
            ->leftJoin('categories as p', 'c.parent_id', '=', 'p.id')
            ->whereNotNull('c.parent_id')
            ->whereNull('p.id')
            ->count();

        if ($invalidRefs > 0) {
            $this->error("✗ {$invalidRefs} catégorie(s) avec parent_id invalide !");
        } else {
            $this->info('✓ Toutes les références parent sont valides.');
        }
    }

    protected function fixStructure($missing)
    {
        $this->info('🔧 Correction de la structure...');

        foreach ($missing as $column) {
            switch ($column) {
                case 'parent_id':
                    try {
                        DB::statement('ALTER TABLE categories ADD COLUMN parent_id INTEGER NULL');
                        $this->info("✓ Colonne parent_id ajoutée");
                    } catch (\Exception $e) {
                        $this->error("✗ Erreur lors de l'ajout de parent_id: " . $e->getMessage());
                    }
                    break;

                case 'level':
                    try {
                        DB::statement('ALTER TABLE categories ADD COLUMN level INTEGER DEFAULT 0');
                        $this->info("✓ Colonne level ajoutée");
                    } catch (\Exception $e) {
                        $this->error("✗ Erreur lors de l'ajout de level: " . $e->getMessage());
                    }
                    break;
            }
        }

        $this->newLine();
        $this->info('✅ Structure corrigée. Vérifiez à nouveau avec :');
        $this->line('  php artisan category:check-structure');
    }
}