<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Récupérer tous les IDs de permissions existants
        $permissionIds = DB::table('permissions')->pluck('id')->toArray();
        
        // IDs des rôles Administrateur et Gérant
        $adminRoleId = 4; // Administrateur
        $managerRoleId = 5; // Gérant
        
        // Supprimer les permissions existantes pour ces rôles pour éviter les doublons
        DB::table('role_has_permissions')
            ->whereIn('role_id', [$adminRoleId, $managerRoleId])
            ->delete();
        
        // Préparer les données à insérer
        $rolePermissions = [];
        
        // Attribuer toutes les permissions à l'Administrateur
        foreach ($permissionIds as $permissionId) {
            $rolePermissions[] = [
                'permission_id' => $permissionId,
                'role_id' => $adminRoleId
            ];
        }
        
        // Attribuer toutes les permissions au Gérant
        foreach ($permissionIds as $permissionId) {
            $rolePermissions[] = [
                'permission_id' => $permissionId,
                'role_id' => $managerRoleId
            ];
        }
        
        // Insérer toutes les permissions
        DB::table('role_has_permissions')->insert($rolePermissions);
        
        // Afficher un message de confirmation
        echo "✅ Tous les droits ont été attribués à l'Administrateur (ID: {$adminRoleId}) et au Gérant (ID: {$managerRoleId})\n";
        echo "📋 Permissions attribuées: " . count($permissionIds) . " permissions par rôle\n";
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Restaurer les permissions originales pour l'Administrateur et le Gérant
        // basées sur vos données actuelles
        
        // Supprimer toutes les permissions actuelles pour ces rôles
        DB::table('role_has_permissions')
            ->whereIn('role_id', [4, 5]) // Administrateur et Gérant
            ->delete();
        
        // Permissions originales pour l'Administrateur (role_id = 4)
        $adminPermissions = [
            ['permission_id' => 5, 'role_id' => 4],   // gerer-produits
            ['permission_id' => 6, 'role_id' => 4],   // gerer-ventes
            ['permission_id' => 7, 'role_id' => 4],   // gerer-depenses
            ['permission_id' => 8, 'role_id' => 4],   // gerer-clients
            ['permission_id' => 9, 'role_id' => 4],   // voir-rapports-financiers
            ['permission_id' => 10, 'role_id' => 4],  // gerer-utilisateurs
            ['permission_id' => 11, 'role_id' => 4],  // gerer-roles-permissions
            ['permission_id' => 12, 'role_id' => 4],  // acceder-dashboard
        ];
        
        // Permissions originales pour le Gérant (role_id = 5)
        $managerPermissions = [
            ['permission_id' => 5, 'role_id' => 5],   // gerer-produits
            ['permission_id' => 6, 'role_id' => 5],   // gerer-ventes
            ['permission_id' => 7, 'role_id' => 5],   // gerer-depenses
            ['permission_id' => 8, 'role_id' => 5],   // gerer-clients
            ['permission_id' => 9, 'role_id' => 5],   // voir-rapports-financiers
            ['permission_id' => 12, 'role_id' => 5],  // acceder-dashboard
        ];
        
        // Insérer les permissions originales
        DB::table('role_has_permissions')->insert(array_merge($adminPermissions, $managerPermissions));
        
        echo "↩️ Permissions restaurées à l'état original\n";
    }
};