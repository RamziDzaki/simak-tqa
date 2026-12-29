<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Rules\NamaGuruUnik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegisteredUserController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', new NamaGuruUnik],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'confirmed', 'min:8'],
            'terms' => ['required', 'accepted'],
        ], [
            'terms.required' => 'Anda harus menyetujui Syarat dan Ketentuan.',
            'terms.accepted' => 'Anda harus menyetujui Syarat dan Ketentuan.',
        ]);

        $user = User::create([
            'name' => NamaGuruUnik::rapikan($validated['name']),
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => 'guru',
            'status' => 'Nonaktif',
        ]);

        return redirect()->route('login')->with('status', 'Registrasi berhasil. Akun Anda menunggu persetujuan admin.');
    }
}
