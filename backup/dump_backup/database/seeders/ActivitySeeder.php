<?php

namespace Database\Seeders;

use App\Enums\ActivityType;
use App\Models\Activity;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ActivitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('activities')->truncate();

        Activity::create([
            'type' => ActivityType::Sample,
            'icon' => 'fas fa-cash-register',
            'icon_color' => '#28a745',
            'title' => 'Vente #10521',
            'amount' => 1250.00,
            'amount_color' => 'text-success',
            'created_at' => now()->subMinutes(5),
        ]);

        Activity::create([
            'type' => ActivityType::Sample,
            'icon' => 'fas fa-plus',
            'icon_color' => '#007bff',
            'title' => 'Nouveau produit ajouté: "Casque Audio Pro"',
            'created_at' => now()->subMinutes(30),
        ]);

        Activity::create([
            'type' => ActivityType::Sample,
            'icon' => 'fas fa-undo',
            'icon_color' => '#dc3545',
            'title' => 'Retour de produit',
            'amount' => -350.00,
            'amount_color' => 'text-danger',
            'created_at' => now()->subHour(),
        ]);

        Activity::create([
            'type' => ActivityType::Sample,
            'icon' => 'fas fa-money-check-alt',
            'icon_color' => '#ffc107',
            'title' => 'Paiement de crédit: Client "Dupont"',
            'created_at' => now()->subHours(2),
        ]);

        Activity::create([
            'type' => ActivityType::Sample,
            'icon' => 'fas fa-truck',
            'icon_color' => '#6f42c1',
            'title' => 'Livraison du fournisseur "TechCorp" reçue',
            'created_at' => now()->subHours(5),
        ]);
    }
}