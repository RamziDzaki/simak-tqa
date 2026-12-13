<?php

namespace Tests\Feature\Security;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

/**
 * OUT04: halaman yang membutuhkan login tidak boleh disimpan browser,
 * dan halaman yang dipulihkan dari bfcache harus dimuat ulang.
 */
class NoStoreCacheTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role): User
    {
        return User::factory()->create([
            'role' => $role,
            'status' => 'Aktif',
        ]);
    }

    private function assertNoStore(TestResponse $response): void
    {
        $cacheControl = (string) $response->headers->get('Cache-Control');

        $this->assertStringContainsString('no-store', $cacheControl);
        $this->assertStringContainsString('no-cache', $cacheControl);
        $this->assertStringContainsString('max-age=0', $cacheControl);

        $response->assertHeader('Pragma', 'no-cache')
            ->assertHeader('Expires', '0');
    }

    public function test_halaman_admin_mengirim_header_no_store(): void
    {
        $response = $this->actingAs($this->user('admin'))->get('/admin/dashboard');

        $response->assertOk();
        $this->assertNoStore($response);
    }

    public function test_halaman_guru_mengirim_header_no_store(): void
    {
        $response = $this->actingAs($this->user('guru'))->get('/guru/dashboard');

        $response->assertOk();
        $this->assertNoStore($response);
    }

    public function test_redirect_dari_halaman_terlindungi_juga_mengirim_header_no_store(): void
    {
        $response = $this->get('/admin/dashboard');

        $response->assertRedirect('/login');
        $this->assertNoStore($response);
    }

    public function test_layout_admin_memuat_ulang_halaman_dari_bfcache(): void
    {
        $this->actingAs($this->user('admin'))
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('pageshow', false)
            ->assertSee('event.persisted', false)
            ->assertSee('window.location.reload', false);
    }

    public function test_layout_guru_memuat_ulang_halaman_dari_bfcache(): void
    {
        $this->actingAs($this->user('guru'))
            ->get('/guru/dashboard')
            ->assertOk()
            ->assertSee('pageshow', false)
            ->assertSee('event.persisted', false)
            ->assertSee('window.location.reload', false);
    }
}
