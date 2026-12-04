<?php

namespace Tests\Feature\Security;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

/**
 * Fase 2D-7: REST API dinonaktifkan sesuai lingkup Project Charter.
 */
class ApiDisabledTest extends TestCase
{
    use RefreshDatabase;

    public function test_semua_endpoint_api_tidak_dapat_diakses(): void
    {
        $this->getJson('/api/user')->assertNotFound();
        $this->getJson('/api/users')->assertNotFound();
        $this->postJson('/api/users', [])->assertNotFound();
        $this->deleteJson('/api/users/1')->assertNotFound();
        $this->getJson('/api/dashboard')->assertNotFound();
        $this->postJson('/api/login', [])->assertNotFound();
    }

    public function test_token_sanctum_tidak_membuka_endpoint_api(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->getJson('/api/users')->assertNotFound();
        $this->getJson('/api/dashboard')->assertNotFound();
    }

    public function test_tidak_ada_route_berprefiks_api(): void
    {
        $apiRoutes = collect(app('router')->getRoutes()->getRoutes())
            ->filter(fn ($route) => str_starts_with($route->uri(), 'api/'));

        $this->assertCount(0, $apiRoutes);
    }
}
