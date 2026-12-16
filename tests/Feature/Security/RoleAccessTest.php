<?php

namespace Tests\Feature\Security;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role, string $status = 'Aktif'): User
    {
        return User::factory()->create([
            'role' => $role,
            'status' => $status,
        ]);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->get('/guru/dashboard')->assertRedirect('/login');
    }

    public function test_guru_cannot_access_admin_area(): void
    {
        $guru = $this->user('guru');

        $this->actingAs($guru)
            ->get('/admin/dashboard')
            ->assertRedirect('/guru/dashboard')
            ->assertSessionHas('akses_ditolak');

        $this->actingAs($guru)->get('/admin/user')->assertRedirect('/guru/dashboard');
        $this->actingAs($guru)->get('/admin/kelas')->assertRedirect('/guru/dashboard');
        $this->actingAs($guru)->get('/admin/jadwal')->assertRedirect('/guru/dashboard');
    }

    public function test_admin_can_access_admin_dashboard(): void
    {
        $admin = $this->user('admin');

        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertOk();
    }

    public function test_admin_cannot_access_guru_dashboard(): void
    {
        $admin = $this->user('admin');

        $this->actingAs($admin)
            ->get('/guru/dashboard')
            ->assertRedirect('/admin/dashboard')
            ->assertSessionHas('akses_ditolak');
    }

    public function test_guru_can_access_guru_dashboard(): void
    {
        $guru = $this->user('guru');

        $this->actingAs($guru)
            ->get('/guru/dashboard')
            ->assertOk();
    }

    public function test_guru_is_denied_from_admin_dashboard(): void
    {
        $guru = $this->user('guru');

        $this->actingAs($guru)
            ->get('/admin/dashboard')
            ->assertRedirect('/guru/dashboard')
            ->assertSessionHas('akses_ditolak');
    }

    public function test_admin_cannot_access_guru_area(): void
    {
        $admin = $this->user('admin');

        foreach ([
            '/guru/dashboard',
            '/guru/nilai',
            '/guru/jadwal',
            '/guru/absensi',
        ] as $uri) {
            $this->actingAs($admin)
                ->get($uri)
                ->assertRedirect('/admin/dashboard')
                ->assertSessionHas('akses_ditolak');
        }
    }

    public function test_admin_cannot_write_to_guru_area(): void
    {
        $admin = $this->user('admin');

        $this->actingAs($admin)
            ->post('/guru/jadwal/1/absensi/1/manual', [
                'status' => [1 => 'Hadir'],
            ])
            ->assertRedirect('/admin/dashboard')
            ->assertSessionHas('akses_ditolak');
    }

    public function test_admin_can_access_admin_pages(): void
    {
        $admin = $this->user('admin');

        $this->actingAs($admin)->get('/admin/dashboard')->assertOk();
        $this->actingAs($admin)->get('/admin/user')->assertOk();
        $this->actingAs($admin)->get('/admin/kelas')->assertOk();
    }

    public function test_guru_can_access_own_area(): void
    {
        $guru = $this->user('guru');

        $this->actingAs($guru)->get('/guru/dashboard')->assertOk();
        $this->actingAs($guru)->get('/guru/jadwal')->assertOk();
        $this->actingAs($guru)->get('/guru/nilai')->assertOk();
    }

    public function test_inactive_guru_is_logged_out(): void
    {
        $guru = $this->user('guru', 'Nonaktif');

        $this->actingAs($guru)
            ->get('/guru/dashboard')
            ->assertRedirect('/login');

        $this->assertGuest();
    }

    public function test_admin_can_still_create_guru_account(): void
    {
        $admin = $this->user('admin');

        $this->actingAs($admin)
            ->post('/admin/user', [
                'tab' => 'guru',
                'name' => 'Guru Baru',
                'email' => 'guru.baru@example.com',
                'password' => 'password123',
                'status' => 'Aktif',
            ])
            ->assertRedirect('/admin/user?tab=guru');

        $this->assertDatabaseHas('users', [
            'email' => 'guru.baru@example.com',
            'role' => 'guru',
        ]);
    }

    public function test_guru_cannot_create_user_account(): void
    {
        $guru = $this->user('guru');

        $this->actingAs($guru)
            ->post('/admin/user', [
                'tab' => 'admin',
                'name' => 'Penyusup',
                'email' => 'penyusup@example.com',
                'password' => 'password123',
            ])
            ->assertRedirect('/guru/dashboard');

        $this->assertDatabaseMissing('users', [
            'email' => 'penyusup@example.com',
        ]);
    }
}
