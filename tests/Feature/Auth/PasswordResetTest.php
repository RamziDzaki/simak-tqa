<?php

namespace Tests\Feature\Auth;

use App\Http\Controllers\PasswordResetController;
use App\Models\User;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    // ---------------------------------------------------------
    // A. Halaman
    // ---------------------------------------------------------

    public function test_halaman_lupa_password_dapat_dibuka(): void
    {
        $this->get('/forgot-password')
            ->assertOk()
            ->assertSee('Lupa Password')
            ->assertSee('Email Terdaftar')
            ->assertSee('Kirim Link Reset')
            ->assertSee('Kembali Login');
    }

    public function test_halaman_setel_password_dapat_dibuka_dengan_token(): void
    {
        $user = $this->buatUser();
        $token = Password::createToken($user);

        $this->get(route('password.reset', ['token' => $token, 'email' => $user->email]))
            ->assertOk()
            ->assertSee('Setel Password Baru')
            ->assertSee($user->email)
            ->assertSee($token);
    }

    // ---------------------------------------------------------
    // B. Permintaan tautan reset
    // ---------------------------------------------------------

    public function test_email_aktif_mendapat_notifikasi_dan_pesan_generik(): void
    {
        Notification::fake();

        $user = $this->buatUser();

        $this->from('/forgot-password')
            ->post('/forgot-password', ['email' => $user->email])
            ->assertRedirect('/forgot-password')
            ->assertSessionHas('status', PasswordResetController::GENERIC_STATUS);

        Notification::assertSentTo($user, ResetPasswordNotification::class);
    }

    public function test_email_tidak_terdaftar_tidak_mengirim_dan_pesan_sama(): void
    {
        Notification::fake();

        $this->from('/forgot-password')
            ->post('/forgot-password', ['email' => 'tidak-ada@example.com'])
            ->assertRedirect('/forgot-password')
            ->assertSessionHas('status', PasswordResetController::GENERIC_STATUS);

        Notification::assertNothingSent();
    }

    public function test_akun_nonaktif_tidak_mengirim_dan_pesan_sama(): void
    {
        Notification::fake();

        $user = $this->buatUser(['status' => 'Nonaktif']);

        $this->from('/forgot-password')
            ->post('/forgot-password', ['email' => $user->email])
            ->assertRedirect('/forgot-password')
            ->assertSessionHas('status', PasswordResetController::GENERIC_STATUS);

        Notification::assertNothingSent();
    }

    public function test_role_di_luar_admin_guru_tidak_mengirim_notifikasi(): void
    {
        Notification::fake();

        $user = $this->buatUser();
        $this->paksaRole($user, 'santri');

        $this->from('/forgot-password')
            ->post('/forgot-password', ['email' => $user->email])
            ->assertSessionHas('status', PasswordResetController::GENERIC_STATUS);

        Notification::assertNothingSent();
    }

    public function test_tidak_membuat_akun_baru_saat_permintaan_reset(): void
    {
        Notification::fake();

        $sebelum = User::count();

        $this->post('/forgot-password', ['email' => 'baru@example.com']);

        $this->assertSame($sebelum, User::count());
    }

    public function test_notifikasi_berisi_tautan_token_dan_berlaku_60_menit(): void
    {
        Notification::fake();

        $user = $this->buatUser();

        $this->post('/forgot-password', ['email' => $user->email]);

        Notification::assertSentTo($user, ResetPasswordNotification::class, function ($notification) use ($user) {
            $mail = $notification->toMail($user);
            $isi = implode(' ', array_map('strval', array_merge($mail->introLines, $mail->outroLines)));

            return $mail->subject === 'Atur Ulang Password SIMAK TQA'
                && str_contains(urldecode($mail->actionUrl), 'reset-password/')
                && str_contains(urldecode($mail->actionUrl), $user->email)
                && str_contains($isi, '60 menit')
                && ! $notification instanceof ShouldQueue;
        });
    }

    public function test_kegagalan_kirim_email_tetap_pesan_generik(): void
    {
        Password::shouldReceive('sendResetLink')
            ->once()
            ->andThrow(new \RuntimeException('SMTP tidak tersedia'));

        $user = $this->buatUser();

        $this->from('/forgot-password')
            ->post('/forgot-password', ['email' => $user->email])
            ->assertRedirect('/forgot-password')
            ->assertSessionHas('status', PasswordResetController::GENERIC_STATUS);
    }

    public function test_permintaan_berulang_tidak_mengirim_notifikasi_ganda(): void
    {
        Notification::fake();

        $user = $this->buatUser();

        $this->post('/forgot-password', ['email' => $user->email]);
        $this->post('/forgot-password', ['email' => $user->email])
            ->assertSessionHas('status', PasswordResetController::GENERIC_STATUS);

        Notification::assertSentToTimes($user, ResetPasswordNotification::class, 1);
    }

    public function test_permintaan_reset_dibatasi_per_menit(): void
    {
        for ($i = 0; $i < 6; $i++) {
            $this->post('/forgot-password', ['email' => 'uji'.$i.'@example.com'])
                ->assertRedirect('/forgot-password');
        }

        $this->post('/forgot-password', ['email' => 'uji7@example.com'])
            ->assertStatus(429);
    }

    // ---------------------------------------------------------
    // C. Setel password baru
    // ---------------------------------------------------------

    public function test_password_berhasil_diubah_dan_token_terhapus(): void
    {
        $user = $this->buatUser();
        $token = Password::createToken($user);

        $this->post('/reset-password', [
            'token' => $token,
            'email' => $user->email,
            'password' => 'PasswordBaru123',
            'password_confirmation' => 'PasswordBaru123',
        ])
            ->assertRedirect('/login')
            ->assertSessionHas('status', 'Password berhasil diubah. Silakan login dengan password baru.');

        $this->assertTrue(Hash::check('PasswordBaru123', $user->fresh()->password));
        $this->assertDatabaseMissing('password_reset_tokens', ['email' => $user->email]);
    }

    public function test_password_baru_dapat_dipakai_login_dan_password_lama_ditolak(): void
    {
        $user = $this->buatUser();
        $token = Password::createToken($user);

        $this->post('/reset-password', [
            'token' => $token,
            'email' => $user->email,
            'password' => 'PasswordBaru123',
            'password_confirmation' => 'PasswordBaru123',
        ]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'PasswordLama123',
        ])->assertSessionHasErrors('email');

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'PasswordBaru123',
        ])->assertRedirect('/admin/dashboard');
    }

    public function test_token_tidak_dapat_dipakai_dua_kali(): void
    {
        $user = $this->buatUser();
        $token = Password::createToken($user);

        $payload = [
            'token' => $token,
            'email' => $user->email,
            'password' => 'PasswordBaru123',
            'password_confirmation' => 'PasswordBaru123',
        ];

        $this->post('/reset-password', $payload);

        $this->post('/reset-password', $payload)
            ->assertSessionHasErrors('email');

        $this->assertTrue(Hash::check('PasswordBaru123', $user->fresh()->password));
    }

    public function test_token_kedaluwarsa_setelah_60_menit_ditolak(): void
    {
        $user = $this->buatUser();
        $token = Password::createToken($user);

        $this->travel(61)->minutes();

        $this->post('/reset-password', [
            'token' => $token,
            'email' => $user->email,
            'password' => 'PasswordBaru123',
            'password_confirmation' => 'PasswordBaru123',
        ])->assertSessionHasErrors('email');

        $this->assertTrue(Hash::check('PasswordLama123', $user->fresh()->password));
    }

    public function test_token_milik_email_lain_ditolak(): void
    {
        $pemilik = $this->buatUser();
        $token = Password::createToken($pemilik);
        $lain = $this->buatUser();

        $this->post('/reset-password', [
            'token' => $token,
            'email' => $lain->email,
            'password' => 'PasswordBaru123',
            'password_confirmation' => 'PasswordBaru123',
        ])->assertSessionHasErrors('email');

        $this->assertTrue(Hash::check('PasswordLama123', $lain->fresh()->password));
    }

    public function test_akun_nonaktif_setelah_token_terbit_tidak_bisa_reset(): void
    {
        $user = $this->buatUser();
        $token = Password::createToken($user);

        $user->update(['status' => 'Nonaktif']);

        $this->post('/reset-password', [
            'token' => $token,
            'email' => $user->email,
            'password' => 'PasswordBaru123',
            'password_confirmation' => 'PasswordBaru123',
        ])->assertSessionHasErrors('email');

        $this->assertTrue(Hash::check('PasswordLama123', $user->fresh()->password));
    }

    public function test_password_harus_dikonfirmasi_dan_minimal_8_karakter(): void
    {
        $user = $this->buatUser();
        $token = Password::createToken($user);

        $this->post('/reset-password', [
            'token' => $token,
            'email' => $user->email,
            'password' => 'PasswordBaru123',
            'password_confirmation' => 'BedaPassword123',
        ])->assertSessionHasErrors('password');

        $this->post('/reset-password', [
            'token' => $token,
            'email' => $user->email,
            'password' => 'pendek',
            'password_confirmation' => 'pendek',
        ])->assertSessionHasErrors('password');
    }

    // ---------------------------------------------------------
    // Helper
    // ---------------------------------------------------------

    private function buatUser(array $attributes = []): User
    {
        return User::factory()->create(array_merge([
            'role' => 'admin',
            'status' => 'Aktif',
            'password' => 'PasswordLama123',
        ], $attributes));
    }

    /**
     * Paksa role di luar enum DB (SQLite memiliki CHECK constraint pada kolom role).
     */
    private function paksaRole(User $user, string $role): void
    {
        DB::statement('PRAGMA ignore_check_constraints = ON');

        try {
            DB::table('users')->where('id', $user->id)->update(['role' => $role]);
        } finally {
            DB::statement('PRAGMA ignore_check_constraints = OFF');
        }

        $user->refresh();
    }
}
