<?php

namespace Tests\Feature\Security;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

/**
 * Batasi percobaan login yang gagal (5 kali per 60 detik per email + IP).
 */
class LoginThrottleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Pastikan limiter tidak membawa sisa hit dari tes lain.
        Cache::flush();
    }

    private function guru(): User
    {
        return User::factory()->create([
            'role' => 'guru',
            'status' => 'Aktif',
            'email' => 'guru@example.com',
        ]);
    }

    public function test_login_diblokir_setelah_lima_kegagalan(): void
    {
        $guru = $this->guru();

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'email' => 'guru@example.com',
                'password' => 'password-salah',
            ])->assertSessionHasErrors([
                'email' => 'Email atau password salah.',
            ]);
        }

        $this->assertGuest();

        // Percobaan ke-6 diblokir meskipun password benar.
        $this->post('/login', [
            'email' => 'guru@example.com',
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();

        // Setelah limiter dibersihkan, login benar kembali bisa.
        Cache::flush();

        $this->post('/login', [
            'email' => 'guru@example.com',
            'password' => 'password',
        ])->assertRedirect('/guru/dashboard');

        $this->assertAuthenticatedAs($guru);
    }

    public function test_kegagalan_akun_nonaktif_ikut_dihitung(): void
    {
        User::factory()->create([
            'role' => 'guru',
            'status' => 'Nonaktif',
            'email' => 'nonaktif@example.com',
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'email' => 'nonaktif@example.com',
                'password' => 'password',
            ])->assertSessionHasErrors([
                'email' => 'Akun Anda tidak aktif. Silakan hubungi admin.',
            ]);
        }

        $this->post('/login', [
            'email' => 'nonaktif@example.com',
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }
}
