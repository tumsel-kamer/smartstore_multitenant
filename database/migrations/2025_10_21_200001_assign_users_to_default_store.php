<?php

use Illuminate\Database\Migrations\Migration;
use App\Models\Store;
use App\Models\User;

return new class extends Migration
{
    public function up(): void
    {
        $defaultStore = Store::first();
        
        if ($defaultStore) {
            User::whereNull('store_id')->update(['store_id' => $defaultStore->id]);
        }
    }

    public function down(): void
    {
        // Pas de rollback nécessaire
    }
};