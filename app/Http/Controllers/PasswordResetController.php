<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Throwable;

class PasswordResetController extends Controller
{
    /**
     * Pesan yang selalu sama, baik email terdaftar maupun tidak.
     */
    public const GENERIC_STATUS = 'Jika email terdaftar dan aktif, tautan reset password sudah dikirim.';

    /** Pesan untuk token yang tidak valid, kedaluwarsa, atau akun tidak berhak. */
    private const INVALID_TOKEN_MESSAGE = 'Tautan reset tidak valid atau sudah kedaluwarsa.';

    // Menampilkan halaman permintaan reset password
    public function showRequestForm()
    {
        return view('auth.forgot-password');
    }

    // Mengirim tautan reset password
    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $user = $this->findEligibleUser($request->string('email')->toString());

        if ($user) {
            try {
                Password::sendResetLink(['email' => $user->email]);
            } catch (Throwable $e) {
                // Jangan tampilkan kegagalan transport email ke pengguna.
                Log::error('Gagal mengirim email reset password.', [
                    'user_id' => $user->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return redirect()
            ->route('password.request')
            ->with('status', self::GENERIC_STATUS);
    }

    // Menampilkan halaman setel password baru
    public function showResetForm(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'request' => $request,
            'token' => $token,
        ]);
    }

    // Menyimpan password baru
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        // Tolak token bila akun sudah tidak aktif atau role-nya tidak berhak.
        if (! $this->findEligibleUser($request->string('email')->toString())) {
            return $this->invalidToken($request);
        }

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => $password,
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()
                ->route('login')
                ->with('status', 'Password berhasil diubah. Silakan login dengan password baru.');
        }

        return $this->invalidToken($request);
    }

    /**
     * Hanya akun Aktif dengan role admin/guru yang boleh memakai reset password.
     */
    private function findEligibleUser(string $email): ?User
    {
        return User::query()
            ->where('email', $email)
            ->where('status', 'Aktif')
            ->whereIn('role', ['admin', 'guru'])
            ->first();
    }

    private function invalidToken(Request $request)
    {
        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => self::INVALID_TOKEN_MESSAGE]);
    }
}
