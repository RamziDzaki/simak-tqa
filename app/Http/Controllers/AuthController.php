<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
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

        if (! Auth::attempt($credentials)) {
            return back()
                ->withErrors([
                    'email' => 'Email atau password salah.'
                ])
                ->onlyInput('email');
        }

        $user = Auth::user();

        // Tolak akun yang tidak aktif, meskipun email & password benar.
        if (($user->status ?? 'Aktif') !== 'Aktif') {
            return $this->rejectLogin($request, 'Akun Anda tidak aktif. Silakan hubungi admin.');
        }

        // Hanya role admin dan guru yang boleh login.
        if (! in_array($user->role, ['admin', 'guru'], true)) {
            return $this->rejectLogin($request, 'Akun tidak memiliki hak akses. Silakan hubungi admin.');
        }

        $request->session()->regenerate();

        return redirect($user->role === 'admin' ? '/admin/dashboard' : '/guru/dashboard');
    }

    /**
     * Putus sesi login yang baru dibuat lalu kembalikan pesan kesalahan.
     */
    private function rejectLogin(Request $request, string $message)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')
            ->withErrors(['email' => $message])
            ->onlyInput('email');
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
