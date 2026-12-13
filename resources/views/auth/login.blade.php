<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - TQA Darussalam</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        /*
         * Desain acuan: 1158 x 823 px.
         * --u adalah "1 px desain" yang diskalakan dengan clamp().
         * Di 1158x823 nilainya tepat 1px; di layar lain seluruh ukuran
         * (font, jarak, lebar, tinggi) ikut membesar/mengecil secara proporsional
         * tanpa ada ukuran piksel tetap.
         */
        :root {
            --hijau: #005C4B;
            --hijau-gelap: #0F6B53;
            --biru: #005CE6;
            --border-input: #C5C5C5;
            --border-google: #7C7C7C;
            --ikon: #505050;
            --teks-abu: #777171;

            --u: clamp(0.6px, min(0.08636vw, 0.1215vh), 1.75px);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #fff;
            color: #000;
            -webkit-font-smoothing: antialiased;
        }

        .login-container {
            display: flex;
            width: 100%;
            min-height: 100vh;
        }

        /* =========================
           PANEL KIRI (FOTO)
        ========================= */

        .login-left {
            position: relative;
            flex: 0 0 50%;
            max-width: 50%;
            min-height: 100vh;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            align-items: center;
            isolation: isolate;
        }

        .login-left::before {
            content: "";
            position: absolute;
            inset: 0;
            z-index: -2;
            background-image: url('{{ asset('images/masjid.png') }}');
            background-size: cover;
            background-position: right center;
            background-repeat: no-repeat;
        }

        .login-left::after {
            content: "";
            position: absolute;
            inset: 0;
            z-index: -1;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.10), rgba(0, 60, 45, 0.05));
        }

        .logo {
            display: block;
            width: calc(259 * var(--u));
            height: auto;
            margin: calc(-20 * var(--u)) auto 0;
            position: relative;
            z-index: 1;
        }

        .tagline {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: calc(12.5 * var(--u));
            margin-top: calc(-22 * var(--u));
            font-size: calc(15.2 * var(--u));
            font-weight: 600;
            letter-spacing: 0.01em;
            color: var(--hijau);
            white-space: nowrap;
        }

        .tagline .dot {
            font-size: calc(12 * var(--u));
            line-height: 1;
        }

        .arch {
            position: absolute;
            right: 0;
            bottom: 0;
            width: calc(196 * var(--u));
            height: calc(196 * var(--u));
            z-index: 1;
            pointer-events: none;
        }

        /* =========================
           PANEL KANAN (FORM)
        ========================= */

        .login-right {
            flex: 1 1 50%;
            min-height: 100vh;
            background: #fff;
            display: flex;
            justify-content: center;
        }

        .form-wrap {
            width: calc(451 * var(--u));
            max-width: 100%;
            display: flex;
            flex-direction: column;
            padding-top: calc(102 * var(--u));
            padding-bottom: calc(13 * var(--u));
        }

        .form-wrap h1 {
            font-size: calc(40.4 * var(--u));
            line-height: 1.15;
            font-weight: 800;
            letter-spacing: calc(-0.4 * var(--u));
            color: var(--hijau);
        }

        .subtitle {
            margin-top: calc(26 * var(--u));
            font-size: calc(16.2 * var(--u));
            line-height: calc(24 * var(--u));
            font-weight: 600;
            color: var(--hijau);
        }

        form {
            margin-top: calc(42 * var(--u));
        }

        .alert-danger {
            margin-top: calc(14 * var(--u));
            padding: calc(8 * var(--u)) calc(12 * var(--u));
            border: 1px solid #f1b2b2;
            border-radius: calc(6 * var(--u));
            background: #fdf2f2;
            color: #a32323;
            font-size: calc(13 * var(--u));
            font-weight: 500;
            line-height: 1.4;
        }

        .form-group {
            margin: 0;
        }

        .form-group + .form-group {
            margin-top: calc(27 * var(--u));
        }

        .form-label {
            display: block;
            font-size: calc(16 * var(--u));
            line-height: 1;
            font-weight: 600;
            color: var(--hijau);
            margin-bottom: calc(15 * var(--u));
        }

        .field {
            display: flex;
            align-items: center;
            gap: calc(18 * var(--u));
            height: calc(64 * var(--u));
            padding: 0 calc(18 * var(--u));
            background: #fff;
            border: 1px solid var(--border-input);
            border-radius: calc(8 * var(--u));
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .field:focus-within {
            border-color: var(--hijau);
            box-shadow: 0 0 0 calc(3 * var(--u)) rgba(0, 92, 75, 0.08);
        }

        .field .icon {
            flex: 0 0 auto;
            width: calc(28 * var(--u));
            text-align: center;
            font-size: calc(25 * var(--u));
            color: var(--ikon);
        }

        .field input {
            flex: 1;
            min-width: 0;
            border: none;
            outline: none;
            background: transparent;
            font-family: inherit;
            font-size: calc(15 * var(--u));
            font-weight: 500;
            color: #1a1a1a;
        }

        .field input::placeholder {
            color: var(--teks-abu);
            opacity: 1;
        }

        .field .toggle {
            flex: 0 0 auto;
            margin-left: calc(6 * var(--u));
            font-size: calc(20 * var(--u));
            line-height: 1;
            color: var(--ikon);
            cursor: pointer;
        }

        .lupa {
            display: flex;
            justify-content: flex-end;
            margin-top: calc(21 * var(--u));
        }

        .lupa a {
            font-size: calc(12.8 * var(--u));
            font-weight: 600;
            line-height: 1;
            color: var(--biru);
            text-decoration: none;
        }

        .lupa a:hover {
            text-decoration: underline;
        }

        .btn-login {
            display: block;
            width: calc(371 * var(--u));
            max-width: 100%;
            height: calc(53 * var(--u));
            margin: calc(29 * var(--u)) auto 0;
            border: 0;
            border-radius: calc(3 * var(--u));
            background: var(--hijau);
            color: #fff;
            font-family: inherit;
            font-size: calc(18 * var(--u));
            font-weight: 500;
            line-height: 1;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .btn-login:hover {
            background: #004b3d;
        }

        .divider {
            display: flex;
            align-items: center;
            gap: calc(14 * var(--u));
            width: calc(100% + 92 * var(--u));
            margin-left: calc(-46 * var(--u));
            margin-top: calc(18 * var(--u));
        }

        .divider::before,
        .divider::after {
            content: "";
            flex: 1;
            height: 1px;
            background: var(--border-input);
        }

        .divider em {
            font-style: normal;
            font-size: calc(12.5 * var(--u));
            line-height: 1;
            font-weight: 500;
            color: var(--teks-abu);
        }

        .btn-google {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: calc(14 * var(--u));
            width: calc(371 * var(--u));
            max-width: 100%;
            height: calc(52 * var(--u));
            margin: calc(16 * var(--u)) auto 0;
            border: 1px solid var(--border-google);
            border-radius: calc(4 * var(--u));
            background: #fff;
            color: #3f3f3f;
            font-size: calc(17 * var(--u));
            font-weight: 500;
            line-height: 1;
            text-decoration: none;
            transition: background-color 0.2s;
        }

        .btn-google:hover {
            background: #f7f7f7;
            color: #3f3f3f;
        }

        .btn-google svg {
            flex: 0 0 auto;
            width: calc(26 * var(--u));
            height: calc(26 * var(--u));
        }

        .daftar {
            margin-top: calc(17 * var(--u));
            font-size: calc(13 * var(--u));
            font-weight: 400;
            line-height: 1.3;
            text-align: center;
            color: #000;
        }

        .daftar a {
            color: var(--biru);
            font-weight: 600;
            text-decoration: none;
        }

        .daftar a:hover {
            text-decoration: underline;
        }

        .registration-notice {
            margin-top: calc(7 * var(--u));
            color: var(--teks-abu);
            font-size: calc(10.5 * var(--u));
            line-height: 1.35;
            text-align: center;
        }

        .footer-text {
            margin-top: auto;
            padding-top: calc(30 * var(--u));
            display: flex;
            align-items: center;
            justify-content: center;
            gap: calc(8 * var(--u));
            font-size: calc(10 * var(--u));
            font-weight: 500;
            line-height: 1;
            color: var(--teks-abu);
        }

        .footer-text i {
            font-size: calc(13 * var(--u));
        }

        /* =========================
           TAMPILAN HP
        ========================= */

        @media (max-width: 900px) {
            :root {
                --u: clamp(0.55px, 0.21vw, 0.95px);
            }

            .login-container {
                display: block;
            }

            .login-left {
                display: none;
            }

            .login-right {
                min-height: 100vh;
                padding: calc(46 * var(--u)) 6vw calc(34 * var(--u));
            }

            .form-wrap {
                width: 100%;
                padding: 0;
            }

            .form-wrap h1 {
                font-size: clamp(1.7rem, 8.6vw, 2.4rem);
            }

            .subtitle {
                font-size: clamp(0.85rem, 4.4vw, 1.05rem);
                line-height: 1.45;
            }

            .daftar {
                font-size: 0.85rem;
                margin-top: 1rem;
            }

            .registration-notice {
                margin-top: 0.4rem;
                font-size: 0.72rem;
            }

            .footer-text {
                margin-top: calc(46 * var(--u));
            }
        }
    </style>
</head>
<body>

    <div class="login-container">

        <!-- PANEL KIRI -->
        <div class="login-left">
            <img
                src="{{ asset('images/logo-tqa.png') }}"
                alt="Logo TQA Darussalam"
                class="logo"
            >

            <p class="tagline">
                <span>Ilmu</span>
                <span class="dot">&bull;</span>
                <span>Akhlak</span>
                <span class="dot">&bull;</span>
                <span>Prestasi</span>
            </p>

            <!-- Ornamen lengkung hijau di pojok kanan bawah -->
            <svg class="arch" viewBox="0 0 196 196" aria-hidden="true" focusable="false">
                <path
                    d="M -4 200 C 0 156 20 124 52 107 C 75 95 96 91 106 91 C 110 91 112 88 112 84 C 112 75 114 63 122 51 C 136 29 152 10 164 0 C 178 12 190 28 196 46 L 200 50"
                    fill="none"
                    stroke="#ffffff"
                    stroke-width="16"
                    stroke-linecap="butt"
                    stroke-linejoin="round"
                />
                <path
                    d="M 0 196 C 0 156 20 124 52 107 C 75 95 96 91 106 91 C 110 91 112 88 112 84 C 112 75 114 63 122 51 C 136 29 152 10 164 0 C 178 12 190 28 196 46 L 196 196 Z"
                    fill="#0F6B53"
                />
                <path
                    d="M -4 200 C 0 156 20 124 52 107 C 75 95 96 91 106 91 C 110 91 112 88 112 84 C 112 75 114 63 122 51 C 136 29 152 10 164 0 C 178 12 190 28 196 46 L 200 50"
                    fill="none"
                    stroke="rgba(255, 255, 255, 0.55)"
                    stroke-width="1.6"
                    stroke-linecap="butt"
                    transform="translate(196 196) scale(0.93) translate(-196 -196)"
                />
            </svg>
        </div>

        <!-- PANEL KANAN -->
        <div class="login-right">
            <div class="form-wrap">

                <h1>Selamat Datang</h1>

                <p class="subtitle">
                    Silahkan Login unuk mengakses<br>
                    Sistem Informasi Akademik TQA Darussalam
                </p>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    @if($errors->any())
                        <div class="alert alert-danger" role="alert">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <div class="form-group">
                        <label for="email" class="form-label">
                            Email
                        </label>

                        <div class="field">
                            <i class="fa-solid fa-envelope icon" aria-hidden="true"></i>

                            <input
                                type="email"
                                name="email"
                                id="email"
                                placeholder="Masukkan Email..."
                                value="{{ old('email') }}"
                                autocomplete="email"
                                required
                            >
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">
                            Password
                        </label>

                        <div class="field">
                            <i class="fa-solid fa-key icon" aria-hidden="true"></i>

                            <input
                                type="password"
                                name="password"
                                id="password"
                                placeholder="Masukkan Password..."
                                autocomplete="current-password"
                                required
                            >

                            <i
                                class="fa-solid fa-eye-slash toggle"
                                id="eyeIcon"
                                onclick="togglePassword()"
                                title="Tampilkan password"
                            ></i>
                        </div>
                    </div>

                    <div class="lupa">
                        <a href="{{ route('password.request') }}">Lupa Password?</a>
                    </div>

                    <button type="submit" class="btn-login">
                        Login
                    </button>

                </form>

                <div class="divider"><em>atau</em></div>

                <a href="{{ route('google.login') }}" class="btn-google">
                    <svg viewBox="0 0 48 48" aria-hidden="true" focusable="false">
                        <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
                        <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
                        <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
                        <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
                    </svg>
                    Login dengan Google
                </a>

                <p class="daftar">
                    Belum punya Akun? <a href="{{ route('register') }}">Daftar sekarang</a>
                </p>
                <p class="registration-notice">
                    Pembuatan akun hanya dapat dilakukan oleh Admin TQA. Silakan hubungi administrator.
                </p>

                <div class="footer-text">
                    <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
                    Akun Anda aman bersama Kami
                </div>

            </div>
        </div>

    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';

                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            } else {
                passwordInput.type = 'password';

                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            }
        }
    </script>

</body>
</html>
