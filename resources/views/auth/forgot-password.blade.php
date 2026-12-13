@extends('layouts.auth-card')

@section('title', 'Lupa Password - TQA Darussalam')

@section('card')
    <h1>Lupa Password</h1>

    <p class="desc">
        Masukkan email Anda untuk menerima tautan reset password
    </p>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="form-group">
            <label for="email" class="form-label">Email Terdaftar</label>

            <div class="field">
                <input
                    type="email"
                    name="email"
                    id="email"
                    value="{{ old('email') }}"
                    required
                >
            </div>
        </div>

        <button type="submit" class="btn-primary">Kirim Link Reset</button>
    </form>

    <p class="back">
        <a href="{{ route('login') }}">Kembali Login</a>
    </p>
@endsection
