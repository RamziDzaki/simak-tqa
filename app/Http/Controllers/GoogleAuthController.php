<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        try {
            $google = Socialite::driver('google')->user();
        } catch (\Exception $e) {
            logger()->error('Google login: ' . get_class($e) . ' - ' . $e->getMessage());   
            
            // BARIS INI KITA UBAH SEMENTARA UNTUK MELIHAT ERROR ASLINYA
            return response('ERROR ASLI: ' . get_class($e) . ' | PESAN: ' . $e->getMessage());
        }

        $user = User::where('email', $google->getEmail())->first();

        if (!$user) {
            return redirect('/login')->withErrors(['email' => 'Email Google ini belum terdaftar di SIMAK TQA.']);
        }

        if (($user->status ?? 'Aktif') !== 'Aktif') {
            return redirect('/login')->withErrors(['email' => 'Akun Anda tidak aktif.']);
        }

        // Hanya role admin dan guru yang boleh login lewat Google.
        if (! in_array($user->role, ['admin', 'guru'], true)) {
            return redirect('/login')->withErrors(['email' => 'Akun tidak memiliki hak akses. Silakan hubungi admin.']);
        }

        Auth::login($user, true);

        return redirect()->intended($user->role === 'admin' ? '/admin/dashboard' : '/guru/dashboard');
    }
}