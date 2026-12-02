<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    /**
     * Batasi akses route hanya untuk role yang diizinkan.
     *
     * Pemakaian: ->middleware('role:admin') atau ->middleware('role:admin,guru')
     *
     * Aturan khusus:
     * - Admin adalah superuser dan boleh melewati pemeriksaan `role:guru`
     *   (area guru), tetapi guru tetap tidak boleh masuk area admin.
     * - Admin tetap harus eksplisit memiliki role `admin` untuk route `role:admin`.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        // Belum login -> arahkan ke halaman login.
        if (! $user) {
            return $request->expectsJson()
                ? response()->json(['message' => 'Unauthenticated.'], 401)
                : redirect()->guest(route('login'));
        }

        // Akun nonaktif -> putus sesi (pertahanan berlapis).
        if (($user->status ?? 'Aktif') !== 'Aktif') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return $request->expectsJson()
                ? response()->json(['message' => 'Akun tidak aktif.'], 403)
                : redirect('/login')->withErrors([
                    'email' => 'Akun Anda tidak aktif. Hubungi admin.',
                ]);
        }

        // Admin boleh mengakses area guru tanpa perlu didaftarkan sebagai guru.
        // Pemeriksaan ini sengaja hanya untuk `role:guru`; akses guru ke route
        // `role:admin` tetap ditolak oleh pemeriksaan role di bawah.
        if ($user->role === 'admin' && in_array('guru', $roles, true)) {
            return $next($request);
        }

        // Role tidak sesuai -> kembalikan ke dashboard miliknya.
        if (! in_array($user->role, $roles, true)) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Forbidden.'], 403);
            }

            $dashboard = match ($user->role) {
                'admin' => '/admin/dashboard',
                'guru' => '/guru/dashboard',
                default => null,
            };

            // Role tidak dikenali: jangan redirect ke dashboard mana pun
            // agar tidak terjadi loop middleware. Putus sesi saja.
            if ($dashboard === null) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect('/login')->withErrors([
                    'email' => 'Role akun tidak dikenali. Hubungi admin.',
                ]);
            }

            return redirect($dashboard)->with(
                'akses_ditolak',
                'Anda tidak memiliki akses ke halaman tersebut.'
            );
        }

        return $next($request);
    }
}
