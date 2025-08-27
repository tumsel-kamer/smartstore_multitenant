<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ExpenseCategory;

class ExpenseCategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Frais de bureau',
                'description' => 'Fournitures de bureau, papeterie, équipements',
                'color' => '#007bff',
                'icon' => 'fa-building',
                'budget_limit' => 1000.00,
            ],
            [
                'name' => 'Marketing et publicité',
                'description' => 'Campagnes publicitaires, supports marketing',
                'color' => '#28a745',
                'icon' => 'fa-bullhorn',
                'budget_limit' => 2000.00,
            ],
            [
                'name' => 'Frais de déplacement',
                'description' => 'Transport, hébergement, restauration professionnelle',
                'color' => '#17a2b8',
                'icon' => 'fa-car',
                'budget_limit' => 1500.00,
            ],
            [
                'name' => 'Services professionnels',
                'description' => 'Consultants, avocats, comptables',
                'color' => '#6f42c1',
                'icon' => 'fa-user-tie',
                'budget_limit' => 3000.00,
            ],
            [
                'name' => 'Télécommunications',
                'description' => 'Internet, téléphone, services de communication',
                'color' => '#fd7e14',
                'icon' => 'fa-phone',
                'budget_limit' => 500.00,
            ],
            [
                'name' => 'Énergie et utilities',
                'description' => 'Électricité, eau, gaz, chauffage',
                'color' => '#ffc107',
                'icon' => 'fa-bolt',
                'budget_limit' => 800.00,
            ],
            [
                'name' => 'Maintenance et réparations',
                'description' => 'Entretien des équipements et locaux',
                'color' => '#20c997',
                'icon' => 'fa-tools',
                'budget_limit' => 1200.00,
            ],
            [
                'name' => 'Assurances',
                'description' => 'Assurances professionnelles, véhicules, locaux',
                'color' => '#e83e8c',
                'icon' => 'fa-shield-alt',
                'budget_limit' => 600.00,
            ],
            [
                'name' => 'Formation et développement',
                'description' => 'Formations du personnel, certifications',
                'color' => '#6610f2',
                'icon' => 'fa-graduation-cap',
                'budget_limit' => 1000.00,
            ],
            [
                'name' => 'Frais bancaires',
                'description' => 'Commissions, frais de tenue de compte',
                'color' => '#dc3545',
                'icon' => 'fa-university',
                'budget_limit' => 200.00,
            ],
            [
                'name' => 'Taxes et impôts',
                'description' => 'Taxes professionnelles, impôts divers',
                'color' => '#495057',
                'icon' => 'fa-file-invoice-dollar',
                'budget_limit' => null, // Pas de limite
            ],
            [
                'name' => 'Autres dépenses',
                'description' => 'Dépenses diverses non catégorisées',
                'color' => '#6c757d',
                'icon' => 'fa-ellipsis-h',
                'budget_limit' => 500.00,
            ],
        ];

        foreach ($categories as $category) {
            ExpenseCategory::create($category);
        }
    }
}