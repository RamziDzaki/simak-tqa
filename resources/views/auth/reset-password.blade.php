@extends('layouts.auth-card')

@section('title', 'Setel Password Baru - TQA Darussalam')

@section('card')
    <h1>Setel Password Baru</h1>

    <p class="desc">
        Masukkan password baru untuk akun Anda
    </p>

    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('password.store') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div class="form-group">
            <label for="email" class="form-label">Email Terdaftar</label>

            <div class="field">
                <input
                    type="email"
                    name="email"
                    id="email"
                    value="{{ old('email', $request->email) }}"
                    readonly
                >
            </div>
        </div>

        <div class="form-group">
            <label for="password" class="form-label">Password Baru</label>

            <div class="field">
                <input
                    type="password"
                    name="password"
                    id="password"
                    required
                >
            </div>
        </div>

        <div class="form-group">
            <label for="password_confirmation" class="form-label">Ulangi Password Baru</label>

            <div class="field">
                <input
                    type="password"
                    name="password_confirmation"
                    id="password_confirmation"
                    required
                >
            </div>
        </div>

        <button type="submit" class="btn-primary">Simpan Password</button>
    </form>

    <p class="back">
        <a href="{{ route('login') }}">Kembali Login</a>
    </p>
@endsection
