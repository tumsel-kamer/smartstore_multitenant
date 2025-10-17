<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_screen_can_be_rendered(): void
    {
        $this->actingAs(\App\Models\User::factory()->create()); // Cast to Authenticatable

        $response = $this->get('/dashboard');

        $response->assertStatus(200);
    }

    public function test_dashboard_screen_redirects_unauthenticated_user(): void
    {
        $response = $this->get('/dashboard');

        $response->assertRedirect('/login');
    }

    public function test_dashboard_contains_welcome_component(): void
    {
        $this->actingAs(\App\Models\User::factory()->create());

        $response = $this->get('/dashboard');

        $response->assertSee('<x-welcome />', false);
    }

    public function test_dashboard_has_header(): void
    {
        $this->actingAs(\App\Models\User::factory()->create());

        $response = $this->get('/dashboard');

        $response->assertSee('Dashboard');
    }
}