<?php

namespace Tests\Unit\Policies;

use App\Models\Sale;
use App\Models\User;
use App\Policies\SalePolicy;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SalePolicyTest extends TestCase
{
    use RefreshDatabase;

    protected User $superAdmin;
    protected User $manager;
    protected User $vendeur;
    protected User $basicUser;
    protected SalePolicy $policy;

    /**
     * Cette méthode est exécutée avant chaque test.
     * Elle prépare un environnement de test propre avec les utilisateurs nécessaires.
     */
    public function setUp(): void
    {
        parent::setUp();

        // 1. Exécuter le seeder pour créer les rôles et permissions
        $this->seed(RolesAndPermissionsSeeder::class);

        // 2. Créer différents types d'utilisateurs via les factories
        $this->superAdmin = User::factory()->create()->assignRole('super-admin');
        $this->manager = User::factory()->create()->assignRole('gerant');
        $this->vendeur = User::factory()->create()->assignRole('vendeur');
        $this->basicUser = User::factory()->create(); // Un utilisateur sans rôle spécifique

        // 3. Instancier la policy que nous allons tester
        $this->policy = new SalePolicy();
    }

    /** @test */
    public function super_admin_bypasses_all_checks()
    {
        // La méthode `before` de la policy doit toujours autoriser un super-admin.
        $this->assertTrue($this->policy->before($this->superAdmin, 'any-ability'));
    }

    /** @test */
    public function user_with_permission_can_view_any_sale()
    {
        // Le manager et le vendeur ont la permission 'voir-ventes'
        $this->assertTrue($this->policy->viewAny($this->manager));
        $this->assertTrue($this->policy->viewAny($this->vendeur));
    }

    /** @test */
    public function user_without_permission_cannot_view_any_sale()
    {
        // L'utilisateur de base n'a pas la permission
        $this->assertFalse($this->policy->viewAny($this->basicUser));
    }

    /** @test */
    public function user_with_permission_can_create_sales()
    {
        // Le manager et le vendeur ont la permission 'creer-ventes'
        $this->assertTrue($this->policy->create($this->manager));
        $this->assertTrue($this->policy->create($this->vendeur));
    }

    /** @test */
    public function user_without_permission_cannot_create_sales()
    {
        // L'utilisateur de base n'a pas la permission
        $this->assertFalse($this->policy->create($this->basicUser));
    }

    /** @test */
    public function user_can_view_their_own_sale()
    {
        // Le vendeur a 'voir-ventes' mais pas 'voir-toutes-les-ventes'
        // Il ne peut donc voir que ses propres ventes.
        $sale = Sale::factory()->create(['user_id' => $this->vendeur->id]);

        $this->assertTrue($this->policy->view($this->vendeur, $sale));
    }

    /** @test */
    public function user_cannot_view_another_users_sale()
    {
        // On crée une vente appartenant à un autre utilisateur
        $otherUser = User::factory()->create();
        $sale = Sale::factory()->create(['user_id' => $otherUser->id]);

        // Le vendeur ne doit pas pouvoir voir la vente d'un autre
        $this->assertFalse($this->policy->view($this->vendeur, $sale));
    }

    /** @test */
    public function manager_with_view_all_permission_can_view_any_sale()
    {
        // Le manager a la permission 'voir-toutes-les-ventes'
        $otherUser = User::factory()->create();
        $sale = Sale::factory()->create(['user_id' => $otherUser->id]);

        // Il doit pouvoir voir la vente de n'importe qui
        $this->assertTrue($this->policy->view($this->manager, $sale));
    }

    /** @test */
    public function user_can_update_their_own_sale()
    {
        // Le manager a la permission 'modifier-ventes'
        $sale = Sale::factory()->create(['user_id' => $this->manager->id]);

        $this->assertTrue($this->policy->update($this->manager, $sale));
    }

    /** @test */
    public function user_cannot_update_another_users_sale()
    {
        $otherUser = User::factory()->create();
        $sale = Sale::factory()->create(['user_id' => $otherUser->id]);

        $this->assertFalse($this->policy->update($this->manager, $sale));
    }

    /** @test */
    public function user_can_delete_their_own_sale()
    {
        $sale = Sale::factory()->create(['user_id' => $this->manager->id]);
        $this->assertTrue($this->policy->delete($this->manager, $sale));
    }

    /** @test */
    public function user_cannot_delete_another_users_sale()
    {
        $sale = Sale::factory()->create(['user_id' => User::factory()->create()->id]);
        $this->assertFalse($this->policy->delete($this->manager, $sale));
    }
}
