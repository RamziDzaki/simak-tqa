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
    // A. Registrasi publik untuk guru
    // ---------------------------------------------------------

    public function test_register_page_offers_public_teacher_registration(): void
    {
        $this->get('/register')
            ->assertOk()
            ->assertSee('Nama Lengkap')
            ->assertSee(route('register'));

        $this->get('/login')
            ->assertOk()
            ->assertSee('Belum punya Akun?')
            ->assertSee('Daftar sekarang')
            ->assertSee(route('register'))
            ->assertDontSee('Pembuatan akun hanya dapat dilakukan oleh Admin TQA.');
    }

    public function test_public_registration_creates_active_teacher_and_redirects_to_login(): void
    {
        $this->post('/register', [
            'name' => 'Guru Baru',
            'email' => 'guru.baru@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'terms' => '1',
        ])->assertRedirect('/login')
            ->assertSessionHas('status', 'Registrasi berhasil, silakan login');

        $guru = User::where('email', 'guru.baru@example.com')->firstOrFail();

        $this->assertSame('guru', $guru->role);
        $this->assertSame('Aktif', $guru->status);
        $this->assertGuest();
    }

    public function test_registration_requires_terms_accepted(): void
    {
        $this->from('/register')->post('/register', [
            'name' => 'Guru Baru',
            'email' => 'guru.baru@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            // terms tidak dikirim
        ])->assertRedirect('/register')
            ->assertSessionHasErrors('terms');

        $this->assertDatabaseMissing('users', ['email' => 'guru.baru@example.com']);
    }

    public function test_registration_with_terms_rejected_when_not_accepted(): void
    {
        $this->from('/register')->post('/register', [
            'name' => 'Guru Baru',
            'email' => 'guru.baru@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'terms' => '0', // tidak accepted
        ])->assertRedirect('/register')
            ->assertSessionHasErrors('terms');

        $this->assertDatabaseMissing('users', ['email' => 'guru.baru@example.com']);
    }

    public function test_registration_validates_email_and_password_and_ignores_role_input(): void
    {
        User::factory()->create(['email' => 'sudah-ada@example.com']);

        $this->from('/register')->post('/register', [
            'name' => 'Guru Duplikat',
            'email' => 'sudah-ada@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'terms' => '1',
        ])->assertRedirect('/register')->assertSessionHasErrors('email');

        $this->from('/register')->post('/register', [
            'name' => 'Guru Konfirmasi Salah',
            'email' => 'konfirmasi@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password-tidak-sama',
            'terms' => '1',
        ])->assertRedirect('/register')->assertSessionHasErrors('password');

        $this->assertDatabaseMissing('users', ['email' => 'konfirmasi@example.com']);

        $this->from('/register')->post('/register', [
            'name' => 'Guru Tidak Bisa Admin',
            'email' => 'role-injection@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin',
            'terms' => '1',
        ])->assertRedirect('/login');

        $this->assertDatabaseHas('users', [
            'email' => 'role-injection@example.com',
            'role' => 'guru',
        ]);
        $this->assertGuest();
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
        $googleUser = new SocialiteUser;
        $googleUser->email = $email;

        $provider = \Mockery::mock(Provider::class);
        $provider->shouldReceive('user')->once()->andReturn($googleUser);

        Socialite::shouldReceive('driver')->once()->with('google')->andReturn($provider);
    }
}
