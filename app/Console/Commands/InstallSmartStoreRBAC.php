<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Artisan;

class InstallSmartStoreRBAC extends Command
{
    protected $signature = 'smartstore:install-rbac {--force}';
    protected $description = 'Installe le système RBAC avancé pour SmartStore';

    public function handle()
    {
        $this->info('🏪 Installation RBAC SmartStore');
        $this->line('');
        
        if (!$this->option('force')) {
            if (!$this->confirm('Voulez-vous installer le système RBAC avancé pour SmartStore ?')) {
                $this->info('Installation annulée.');
                return 0;
            }
        }
        
        // Vérifications préalables
        $this->checkPrerequisites();
        
        // Sauvegarde préventive
        $this->createBackup();
        
        // Installation des migrations
        $this->installMigrations();
        
        // Configuration des données
        $this->seedData();
        
        // Tests de validation
        $this->validateInstallation();
        
        $this->info('');
        $this->info('✅ Installation RBAC SmartStore terminée avec succès !');
        $this->showPostInstallationInfo();
        
        return 0;
    }
    
    private function checkPrerequisites()
    {
        $this->info('📋 Vérification des prérequis...');
        
        // Vérifier que la base smartstore existe
        $dbName = config('database.connections.mysql.database');
        if ($dbName !== 'smartstore') {
            $this->warn("⚠️ Base de données détectée: {$dbName} (attendu: smartstore)");
        }
        
        // Vérifier les tables existantes
        $requiredTables = ['users', 'roles', 'permissions', 'products'];
        foreach ($requiredTables as $table) {
            if (!Schema::hasTable($table)) {
                $this->error("❌ Table manquante: {$table}");
                exit(1);
            }
        }
        
        // Vérifier l'espace disque (minimum 100MB)
        $freeSpace = disk_free_space(database_path());
        if ($freeSpace && $freeSpace < 100 * 1024 * 1024) {
            $this->warn('⚠️ Espace disque faible (< 100MB)');
        }
        
        $this->info('✅ Prérequis validés');
    }
    
    private function createBackup()
    {
        $this->info('💾 Création de la sauvegarde...');
        
        $backupPath = storage_path('backups');
        if (!file_exists($backupPath)) {
            mkdir($backupPath, 0755, true);
        }
        
        $filename = 'smartstore_rbac_backup_' . date('Y-m-d_H-i-s') . '.sql';
        $fullPath = $backupPath . DIRECTORY_SEPARATOR . $filename;
        
        $dbName = config('database.connections.mysql.database');
        $dbUser = config('database.connections.mysql.username');
        $dbPass = config('database.connections.mysql.password');
        $dbHost = config('database.connections.mysql.host');
        
        $command = sprintf(
            'mysqldump -h%s -u%s %s %s > %s',
            $dbHost,
            $dbUser,
            $dbPass ? '-p' . $dbPass : '',
            $dbName,
            $fullPath
        );
        
        exec($command, $output, $returnCode);
        
        if ($returnCode === 0 && file_exists($fullPath)) {
            $this->info("✅ Sauvegarde créée: {$filename}");
        } else {
            $this->warn('⚠️ Impossible de créer la sauvegarde automatique');
        }
    }
    
    private function installMigrations()
    {
        $this->info('🔧 Création des tables RBAC...');
        
        // Créer la table temporal_permissions
        if (!Schema::hasTable('temporal_permissions')) {
            Schema::create('temporal_permissions', function ($table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->string('permission');
                $table->foreignId('granted_by')->nullable()->constrained('users')->onDelete('set null');
                $table->timestamp('expires_at');
                $table->text('reason')->nullable();
                $table->json('metadata')->nullable();
                $table->timestamps();

                $table->index(['user_id', 'expires_at']);
                $table->index(['permission', 'expires_at']);
            });
            $this->line('  ✓ Table temporal_permissions créée');
        }
        
        // Créer la table system_notifications
        if (!Schema::hasTable('system_notifications')) {
            Schema::create('system_notifications', function ($table) {
                $table->id();
                $table->string('type');
                $table->json('data');
                $table->boolean('read')->default(false);
                $table->timestamp('read_at')->nullable();
                $table->timestamps();

                $table->index(['type', 'read']);
                $table->index('created_at');
            });
            $this->line('  ✓ Table system_notifications créée');
        }
        
        // Créer la table role_limits
        if (!Schema::hasTable('role_limits')) {
            Schema::create('role_limits', function ($table) {
                $table->id();
                $table->foreignId('role_id')->constrained('roles')->onDelete('cascade');
                $table->string('limit_type');
                $table->decimal('limit_value', 15, 2);
                $table->string('currency', 3)->default('XAF');
                $table->json('conditions')->nullable();
                $table->boolean('active')->default(true);
                $table->timestamps();

                $table->unique(['role_id', 'limit_type']);
                $table->index(['limit_type', 'active']);
            });
            $this->line('  ✓ Table role_limits créée');
        }
        
        // Créer la table audit_sessions
        if (!Schema::hasTable('audit_sessions')) {
            Schema::create('audit_sessions', function ($table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->string('session_id');
                $table->timestamp('login_time')->default(DB::raw('CURRENT_TIMESTAMP'));
                $table->timestamp('last_activity')->default(DB::raw('CURRENT_TIMESTAMP'));
                $table->timestamp('logout_time')->nullable();
                $table->string('ip_address')->nullable();
                $table->text('user_agent')->nullable();
                $table->json('permissions_used')->nullable();
                $table->integer('actions_count')->default(0);
                $table->json('suspicious_activities')->nullable();
                $table->timestamps();

                $table->index(['user_id', 'login_time']);
                $table->index('session_id');
                $table->index(['last_activity']);
            });
            $this->line('  ✓ Table audit_sessions créée');
        }
        
        // Ajouter des colonnes aux produits
        Schema::table('products', function ($table) {
            if (!Schema::hasColumn('products', 'restricted')) {
                $table->boolean('restricted')->default(false)->comment('Produit à accès restreint');
                $this->line('  ✓ Colonne products.restricted ajoutée');
            }
            if (!Schema::hasColumn('products', 'min_stock_alert')) {
                $table->integer('min_stock_alert')->default(10)->comment('Seuil d\'alerte stock');
                $this->line('  ✓ Colonne products.min_stock_alert ajoutée');
            }
        });
        
        $this->info('✅ Tables créées/mises à jour');
    }
    
    private function seedData()
    {
        $this->info('🌱 Configuration des données...');
        
        // Configuration des limites par rôle
        $this->createRoleLimits();
        
        // Création des notifications système
        $this->createSystemNotifications();
        
        $this->info('✅ Données configurées');
    }
    
    private function createRoleLimits()
    {
        $this->line('Configuration des limites par rôle...');
        
        $roleLimits = [
            'Vendeur' => [
                'expense_amount' => 50000,
                'discount_percentage' => 10,
                'sale_amount' => 500000,
            ],
            'Comptable' => [
                'expense_amount' => 500000,
                'discount_percentage' => 15,
                'sale_amount' => 2000000,
            ],
            'Gérant' => [
                'expense_amount' => 2000000,
                'discount_percentage' => 25,
                'sale_amount' => 5000000,
            ],
            'Administrateur' => [
                'expense_amount' => 10000000,
                'discount_percentage' => 50,
                'sale_amount' => 50000000,
            ],
        ];
        
        foreach ($roleLimits as $roleName => $limits) {
            $role = DB::table('roles')->where('name', $roleName)->first();
            
            if ($role) {
                foreach ($limits as $limitType => $limitValue) {
                    DB::table('role_limits')->updateOrInsert(
                        ['role_id' => $role->id, 'limit_type' => $limitType],
                        [
                            'limit_value' => $limitValue,
                            'currency' => 'XAF',
                            'conditions' => json_encode(['store' => 'SmartStore']),
                            'active' => true,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]
                    );
                }
                $this->line("  ✓ Limites configurées pour '{$roleName}'");
            }
        }
    }
    
    private function createSystemNotifications()
    {
        $this->line('Configuration des notifications système...');
        
        $notifications = [
            [
                'type' => 'system_start',
                'data' => json_encode([
                    'message' => 'Système SmartStore RBAC initialisé',
                    'version' => '2.0',
                    'features' => ['permissions_temporelles', 'limites_roles', 'audit_sessions']
                ]),
                'read' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ];
        
        DB::table('system_notifications')->insert($notifications);
        $this->line('  ✓ Notifications système créées');
    }
    
    private function validateInstallation()
    {
        $this->info('🔍 Validation de l\'installation...');
        
        // Vérifier les nouvelles tables
        $newTables = ['temporal_permissions', 'role_limits', 'system_notifications', 'audit_sessions'];
        foreach ($newTables as $table) {
            if (Schema::hasTable($table)) {
                $this->line("  ✓ Table '{$table}' créée");
            } else {
                $this->error("  ❌ Table '{$table}' manquante");
            }
        }
        
        // Vérifier les données de base
        $roleCount = DB::table('roles')->count();
        $permissionCount = DB::table('permissions')->count();
        $limitCount = DB::table('role_limits')->count();
        
        $this->line("  ✓ Rôles: {$roleCount}");
        $this->line("  ✓ Permissions: {$permissionCount}");
        $this->line("  ✓ Limites configurées: {$limitCount}");
        
        $this->info('✅ Installation validée');
    }
    
    private function showPostInstallationInfo()
    {
        $this->line('');
        $this->line('📚 Prochaines étapes:');
        $this->line('');
        $this->line('1. Tester le système:');
        $this->line('   php artisan smartstore:diagnostic');
        $this->line('');
        $this->line('2. Voir les statistiques:');
        $this->line('   php artisan smartstore:stats');
        $this->line('');
        $this->line('3. Surveillance en temps réel:');
        $this->line('   php artisan smartstore:monitor');
        $this->line('');
        $this->line('4. Maintenance:');
        $this->line('   php artisan smartstore:maintenance --auto');
        $this->line('');
        $this->line('🔐 Système RBAC SmartStore installé et configuré !');
    }
}