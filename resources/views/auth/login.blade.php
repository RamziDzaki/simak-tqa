
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - TQA Darussalam</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --hijau: #00614a;
            --hijau-hover: #004f3c;
            --biru-link: #0057d9;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            background: #fff;
        }

        .login-container {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

        /* =========================
           PANEL KIRI
        ========================= */

        .login-left {
            flex: 0 0 50%;
            min-height: 100vh;

            /* Tetap menggunakan gambar masjid yang lama */
            background-image: url('/images/masjid.png');
            background-size: cover;
            background-position: center center;
            background-repeat: no-repeat;

            display: flex;
            flex-direction: column;
            align-items: center;

            padding-top: 22px;
            position: relative;
            overflow: hidden;
        }

        .login-left .logo {
            width: 210px;
            max-width: 45%;
            height: auto;
            object-fit: contain;
            margin-bottom: 5px;
        }

        .login-left .tagline {
            font-weight: 600;
            color: var(--hijau);
            font-size: 1.05rem;
            letter-spacing: 0.3px;
            text-align: center;
        }

        .login-left .tagline .dot {
            margin: 0 8px;
        }

        /* =========================
           PANEL KANAN
        ========================= */

        .login-right {
            flex: 0 0 50%;
            min-height: 100vh;

            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;

            padding: 45px 55px;
            background-color: #fff;
        }

        .form-wrap {
            width: 100%;
            max-width: 460px;
        }

        .login-right h1 {
            font-weight: 700;
            font-size: 2.6rem;
            color: var(--hijau);
            margin-bottom: 22px;
        }

        .login-right p.subtitle {
            font-weight: 600;
            color: var(--hijau);
            margin-bottom: 34px;
            font-size: 1rem;
            line-height: 1.6;
        }

        .form-label {
            font-weight: 600;
            color: var(--hijau);
            font-size: 1rem;
            margin-bottom: 9px;
        }

        /* =========================
           INPUT EMAIL DAN PASSWORD
        ========================= */

        .field {
            display: flex;
            align-items: center;
            gap: 14px;

            border: 1px solid #c9ced3;
            border-radius: 11px;

            padding: 0 17px;
            height: 64px;

            background: #fff;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .field:focus-within {
            border-color: var(--hijau);
            box-shadow: 0 0 0 3px rgba(0, 97, 74, 0.08);
        }

        .field .icon {
            font-size: 1.5rem;
            color: #505050;
            width: 30px;
            text-align: center;
            flex-shrink: 0;
        }

        .field input {
            flex: 1;
            min-width: 0;
            border: none;
            outline: none;
            background: transparent;

            font-family: inherit;
            font-size: 0.85rem;
            color: #222;
            height: 100%;
        }

        .field input::placeholder {
            color: #777;
        }

        .field .toggle {
            cursor: pointer;
            font-size: 1.4rem;
            color: #505050;
            flex-shrink: 0;
        }

        /* =========================
           LUPA PASSWORD
        ========================= */

        .lupa {
            text-align: right;
            margin: 12px 4px 25px 0;
        }

        .lupa a {
            color: var(--biru-link);
            font-size: 0.85rem;
            text-decoration: none;
            font-weight: 500;
        }

        .lupa a:hover,
        .daftar a:hover {
            text-decoration: underline;
        }

        /* =========================
           TOMBOL LOGIN
        ========================= */

        .aksi {
            width: 82%;
            margin: 0 auto;
        }

        .btn-login {
            background-color: var(--hijau);
            color: white;

            font-weight: 500;
            padding: 13px;

            border-radius: 4px;
            width: 100%;
            border: none;

            font-family: inherit;
            font-size: 1.2rem;
            transition: background-color 0.2s;
        }

        .btn-login:hover {
            background-color: var(--hijau-hover);
            color: white;
        }

        /* =========================
           PEMISAH
        ========================= */

        .divider {
            display: flex;
            align-items: center;
            text-align: center;

            margin: 17px -40px;

            color: #777;
            font-size: 0.7rem;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #bbb;
        }

        .divider:not(:empty)::before {
            margin-right: 18px;
        }

        .divider:not(:empty)::after {
            margin-left: 18px;
        }

        /* =========================
           LOGIN GOOGLE
        ========================= */

        .btn-google {
            border: 1px solid #555;
            background: white;

            padding: 12px;
            border-radius: 4px;
            width: 100%;

            font-weight: 500;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;

            font-size: 1.05rem;
            text-decoration: none;
            color: #333;

            transition: background-color 0.2s;
        }

        .btn-google:hover {
            background-color: #f7f7f7;
            color: #333;
        }

        .btn-google img {
            width: 34px;
            height: 34px;
            object-fit: contain;
        }

        /* =========================
           DAFTAR AKUN
        ========================= */

        .daftar {
            text-align: center;
            margin-top: 26px;

            font-size: 0.9rem;
            color: #000;
            font-weight: 500;
        }

        .daftar a {
            color: var(--biru-link);
            text-decoration: none;
        }

        /* =========================
           FOOTER KEAMANAN
        ========================= */

        .footer-text {
            text-align: center;
            margin-top: 75px;

            font-size: 0.65rem;
            color: #777;

            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .footer-text i {
            color: #666;
            font-size: 0.9rem;
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 900px) {
            .login-left {
                display: none;
            }

            .login-right {
                flex: 1;
                padding: 40px 24px;
            }

            .form-wrap {
                max-width: 460px;
            }

            .login-right h1 {
                font-size: 2.2rem;
            }

            .divider {
                margin: 17px 0;
            }

            .aksi {
                width: 100%;
            }

            .footer-text {
                margin-top: 55px;
            }
        }

        @media (max-width: 480px) {
            .login-right {
                padding: 30px 20px;
            }

            .login-right h1 {
                font-size: 1.9rem;
            }

            .login-right p.subtitle {
                font-size: 0.9rem;
            }

            .field {
                height: 58px;
            }

            .btn-google {
                font-size: 0.95rem;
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
                alt="Logo TQA"
                class="logo"
            >

            <p class="tagline">
                Ilmu <span class="dot">&bull;</span>
                Akhlak <span class="dot">&bull;</span>
                Prestasi
            </p>
        </div>

        <!-- PANEL KANAN -->
        <div class="login-right">

            <div class="form-wrap">

                <h1>Selamat Datang</h1>

                <p class="subtitle">
                    Silahkan Login untuk mengakses<br>
                    Sistem Informasi Akademik TQA Darussalam
                </p>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    @if($errors->any())
                        <div class="alert alert-danger py-2">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <div class="mb-3">
                        <label for="email" class="form-label">
                            Email
                        </label>

                        <div class="field">
                            <i class="fa-solid fa-envelope icon"></i>

                            <input
                                type="email"
                                name="email"
                                id="email"
                                placeholder="Masukkan Email..."
                                value="{{ old('email') }}"
                                required
                            >
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">
                            Password
                        </label>

                        <div class="field">
                            <i class="fa-solid fa-key icon"></i>

                            <input
                                type="password"
                                name="password"
                                id="password"
                                placeholder="Masukkan Password..."
                                required
                            >

                            <i
                                class="fa-solid fa-eye-slash toggle"
                                id="eyeIcon"
                                onclick="togglePassword()"
                            ></i>
                        </div>
                    </div>

                    <div class="lupa">
                        <a href="{{ route('password.request') }}">Lupa Password?</a>
                    </div>

                    <div class="aksi">
                        <button type="submit" class="btn btn-login">
                            Login
                        </button>
                    </div>

                </form>

                <div class="divider">atau</div>

                <div class="aksi">
                    <a href="{{ route('google.login') }}" class="btn-google">
                        <img
                            src="https://www.svgrepo.com/show/475656/google-color.svg"
                            alt="Google"
                        >
                        Login dengan Google
                    </a>
                </div>

                <p class="daftar">
                    Pembuatan akun hanya dapat dilakukan oleh Admin TQA. Silakan hubungi administrator.
                </p>

                <div class="footer-text">
                    <i class="fa-solid fa-shield-halved"></i>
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
