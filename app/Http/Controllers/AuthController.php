<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /** Jumlah maksimal kegagalan login sebelum diblokir sementara. */
    private const MAX_LOGIN_ATTEMPTS = 5;

    /** Lama blokir (detik) setelah batas kegagalan tercapai. */
    private const LOGIN_DECAY_SECONDS = 60;

    // Menampilkan halaman login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Proses login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $throttleKey = $this->throttleKey($request);

        if (RateLimiter::tooManyAttempts($throttleKey, self::MAX_LOGIN_ATTEMPTS)) {
            $detik = RateLimiter::availableIn($throttleKey);

            throw ValidationException::withMessages([
                'email' => 'Terlalu banyak percobaan login. Coba lagi dalam '.$detik.' detik.',
            ]);
        }

        if (! Auth::attempt($credentials)) {
            $this->catatPercobaanGagal($throttleKey);

            return back()
                ->withErrors([
                    'email' => 'Email atau password salah.'
                ])
                ->onlyInput('email');
        }

        $user = Auth::user();

        // Tolak akun yang tidak aktif, meskipun email & password benar.
        if (($user->status ?? 'Aktif') !== 'Aktif') {
            return $this->rejectLogin($request, $throttleKey, 'Akun Anda tidak aktif. Silakan hubungi admin.');
        }

        // Hanya role admin dan guru yang boleh login.
        if (! in_array($user->role, ['admin', 'guru'], true)) {
            return $this->rejectLogin($request, $throttleKey, 'Akun tidak memiliki hak akses. Silakan hubungi admin.');
        }

        RateLimiter::clear($throttleKey);

        $request->session()->regenerate();

        return redirect($user->role === 'admin' ? '/admin/dashboard' : '/guru/dashboard');
    }

    /**
     * Putus sesi login yang baru dibuat lalu kembalikan pesan kesalahan.
     * Percobaan yang ditolak tetap dihitung sebagai kegagalan.
     */
    private function rejectLogin(Request $request, string $throttleKey, string $message)
    {
        $this->catatPercobaanGagal($throttleKey);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')
            ->withErrors(['email' => $message])
            ->onlyInput('email');
    }

    private function catatPercobaanGagal(string $throttleKey): void
    {
        RateLimiter::hit($throttleKey, self::LOGIN_DECAY_SECONDS);
    }

    /**
     * Kunci throttle per email + IP agar satu akun tidak memblokir akun lain.
     */
    private function throttleKey(Request $request): string
    {
        return Str::transliterate(
            Str::lower((string) $request->input('email')).'|'.$request->ip()
        );
    }

    // Proses logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
