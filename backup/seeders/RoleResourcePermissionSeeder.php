<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleResourcePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissionMatrix = [
            'admin' => [
                'users' => ['create', 'read', 'update', 'delete', 'manage'],
                'products' => ['create', 'read', 'update', 'delete', 'manage'],
                'orders' => ['create', 'read', 'update', 'delete', 'manage'],
                'reports' => ['create', 'read', 'update', 'delete'],
                'settings' => ['read', 'update'],
            ],
            'manager' => [
                'users' => ['create', 'read', 'update'],
                'products' => ['create', 'read', 'update', 'delete'],
                'orders' => ['read', 'update', 'manage'],
                'reports' => ['read', 'create'],
                'settings' => ['read'],
            ],
            'employee' => [
                'products' => ['read', 'update'],
                'orders' => ['create', 'read', 'update'],
                'reports' => ['read'],
            ],
            'customer' => [
                'products' => ['read'],
                'orders' => ['create', 'read'],
            ],
        ];

        DB::table('role_resource_permissions')->truncate();

        $dataToInsert = [];
        foreach ($permissionMatrix as $roleName => $resources) {
            foreach ($resources as $resource => $actions) {
                $dataToInsert[] = [
                    'role_name' => $roleName,
                    'resource' => $resource,
                    'actions' => json_encode($actions),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        DB::table('role_resource_permissions')->insert($dataToInsert);
    }
}