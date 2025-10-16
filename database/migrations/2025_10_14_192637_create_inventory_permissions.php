<?php

use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

return new class extends Migration
{
    public function up()
    {
        $permissions = [
            'voir-ajustements-inventaire',
            'creer-ajustements-inventaire',
            'modifier-ajustements-inventaire',
            'supprimer-ajustements-inventaire',
            'approuver-ajustements-inventaire',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Attribuer au super-admin
        $superAdmin = Role::where('name', 'super-admin')->first();
        if ($superAdmin) {
            $superAdmin->givePermissionTo($permissions);
        }
    }

    public function down()
    {
        $permissions = [
            'voir-ajustements-inventaire',
            'creer-ajustements-inventaire',
            'modifier-ajustements-inventaire',
            'supprimer-ajustements-inventaire',
            'approuver-ajustements-inventaire',
        ];

        Permission::whereIn('name', $permissions)->delete();
    }
};