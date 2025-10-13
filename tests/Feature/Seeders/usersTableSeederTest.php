<?php

namespace Tests\Feature\Database;

use App\Models\User;
use Database\Seeders\RolesTableSeeder;
use Database\Seeders\UsersTableSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UsersTableSeederTest extends TestCase
{
    // Ce trait réinitialise la base de données avant chaque test.
    // C'est crucial pour s'assurer que les tests sont isolés et reproductibles.
    use RefreshDatabase;

    /**
     * Teste si le seeder crée les utilisateurs et leur assigne les bons rôles.
     *
     * @return void
     */
    public function test_users_are_seeded_with_correct_roles(): void
    {
        // 1. Pré-requis : Exécuter le seeder des rôles et permissions
        // Le UsersTableSeeder dépend de l'existence des rôles.
        $this->seed(RolesTableSeeder::class);

        // 2. Action : Exécuter le seeder que nous voulons tester.
        $this->seed(UsersTableSeeder::class);

        // 3. Assertions : Vérifier que le résultat est celui attendu.

        // Vérifier que le nombre total d'utilisateurs créés est correct (5 dans votre cas).
        $this->assertDatabaseCount('users', 5);

        // Sélectionner un utilisateur spécifique pour des vérifications plus détaillées.
        $superAdmin = User::where('email', 'superadmin@smartstore.com')->first();

        // Vérifier que l'utilisateur "super-admin" existe bien.
        $this->assertNotNull($superAdmin, 'Le super-admin n\'a pas été trouvé dans la base de données.');

        // Vérifier que le nom est correct.
        $this->assertEquals('Super Admin', $superAdmin->name);

        // Vérifier que le mot de passe est bien haché et non en texte clair.
        $this->assertTrue(Hash::check('password', $superAdmin->password));

        // La vérification la plus importante : l'assignation du rôle.
        $this->assertTrue($superAdmin->hasRole('super-admin'), 'Le super-admin n\'a pas le bon rôle.');

        // On peut faire une vérification similaire pour un autre utilisateur.
        $vendeur = User::where('email', 'vendeur@smartstore.com')->first();
        $this->assertNotNull($vendeur);
        $this->assertTrue($vendeur->hasRole('vendeur'));

        // On peut aussi vérifier qu'un utilisateur n'a PAS un rôle qu'il ne devrait pas avoir.
        $this->assertFalse($vendeur->hasRole('super-admin'), 'Le vendeur ne devrait pas avoir le rôle de super-admin.');
    }
}
