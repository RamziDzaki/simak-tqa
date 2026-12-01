<?php

namespace Tests\Feature\Security;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Laravel\Socialite\Contracts\Provider;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    // ---------------------------------------------------------
    // A. Registrasi publik ditutup
    // ---------------------------------------------------------

    public function test_register_get_is_not_available(): void
    {
        $this->get('/register')->assertNotFound();
    }

    public function test_register_post_is_not_available(): void
    {
        $this->post('/register', [
            'name' => 'Penyusup',
            'email' => 'penyusup@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertNotFound();

        $this->assertDatabaseMissing('users', ['email' => 'penyusup@example.com']);
    }

    public function test_login_page_shows_admin_only_account_message(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Pembuatan akun hanya dapat dilakukan oleh Admin TQA. Silakan hubungi administrator.')
            ->assertDontSee('Daftar sekarang');
    }

    // ---------------------------------------------------------
    // B. Validasi login
    // ---------------------------------------------------------

    public function test_active_admin_can_login(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect('/admin/dashboard');

        $this->assertAuthenticatedAs($admin);
    }

    public function test_active_guru_can_login(): void
    {
        $guru = User::factory()->create(['role' => 'guru']);

        $this->post('/login', [
            'email' => $guru->email,
            'password' => 'password',
        ])->assertRedirect('/guru/dashboard');

        $this->assertAuthenticatedAs($guru);
    }

    public function test_inactive_account_cannot_login(): void
    {
        $guru = User::factory()->create([
            'role' => 'guru',
            'status' => 'Nonaktif',
        ]);

        $this->post('/login', [
            'email' => $guru->email,
            'password' => 'password',
        ])
            ->assertRedirect('/login')
            ->assertSessionHasErrors(['email' => 'Akun Anda tidak aktif. Silakan hubungi admin.']);

        $this->assertGuest();
    }

    public function test_unknown_role_cannot_login(): void
    {
        $user = User::factory()->create(['role' => 'guru']);
        $this->forceRole($user, 'santri');

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ])
            ->assertRedirect('/login')
            ->assertSessionHasErrors(['email' => 'Akun tidak memiliki hak akses. Silakan hubungi admin.']);

        $this->assertGuest();
    }

    public function test_wrong_email_or_password_is_rejected(): void
    {
        User::factory()->create([
            'role' => 'guru',
            'email' => 'guru@example.com',
        ]);

        $this->post('/login', [
            'email' => 'guru@example.com',
            'password' => 'password-salah',
        ])->assertSessionHasErrors(['email' => 'Email atau password salah.']);

        $this->post('/login', [
            'email' => 'tidak-ada@example.com',
            'password' => 'password',
        ])->assertSessionHasErrors(['email' => 'Email atau password salah.']);

        $this->assertGuest();
    }

    // ---------------------------------------------------------
    // C. Google OAuth tidak melewati pemeriksaan status & role
    // ---------------------------------------------------------

    public function test_google_callback_rejects_unregistered_email(): void
    {
        $this->fakeGoogleUser('tidak-terdaftar@example.com');

        $this->get('/auth/google/callback')
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_google_callback_rejects_inactive_account(): void
    {
        User::factory()->create([
            'role' => 'guru',
            'status' => 'Nonaktif',
            'email' => 'nonaktif@example.com',
        ]);

        $this->fakeGoogleUser('nonaktif@example.com');

        $this->get('/auth/google/callback')
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_google_callback_rejects_unknown_role(): void
    {
        $user = User::factory()->create([
            'role' => 'guru',
            'email' => 'rolenegatif@example.com',
        ]);
        $this->forceRole($user, 'santri');

        $this->fakeGoogleUser('rolenegatif@example.com');

        $this->get('/auth/google/callback')
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_google_callback_logs_in_active_admin(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'email' => 'admin.google@example.com',
        ]);

        $this->fakeGoogleUser('admin.google@example.com');

        $this->get('/auth/google/callback')->assertRedirect('/admin/dashboard');

        $this->assertAuthenticatedAs($admin);
    }

    public function test_google_callback_logs_in_active_guru(): void
    {
        $guru = User::factory()->create([
            'role' => 'guru',
            'email' => 'guru.google@example.com',
        ]);

        $this->fakeGoogleUser('guru.google@example.com');

        $this->get('/auth/google/callback')->assertRedirect('/guru/dashboard');

        $this->assertAuthenticatedAs($guru);
    }

    // ---------------------------------------------------------
    // Helper
    // ---------------------------------------------------------

    /**
     * Paksa role di luar enum DB (SQLite memiliki CHECK constraint pada kolom role).
     * Hanya dipakai untuk menguji penolakan role yang tidak dikenal.
     */
    private function forceRole(User $user, string $role): void
    {
        DB::statement('PRAGMA ignore_check_constraints = ON');

        try {
            DB::table('users')->where('id', $user->id)->update(['role' => $role]);
        } finally {
            DB::statement('PRAGMA ignore_check_constraints = OFF');
        }

        $user->refresh();
    }

    private function fakeGoogleUser(string $email): void
    {
        $googleUser = new SocialiteUser();
        $googleUser->email = $email;

        $provider = \Mockery::mock(Provider::class);
        $provider->shouldReceive('user')->once()->andReturn($googleUser);

        Socialite::shouldReceive('driver')->once()->with('google')->andReturn($provider);
    }
}
