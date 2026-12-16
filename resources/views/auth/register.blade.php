<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - TQA Darussalam</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        /*
         * Desain acuan: 1158 x 823 px (sama seperti halaman login).
         * --u adalah "1 px desain" yang diskalakan dengan clamp().
         */
        :root {
            --hijau: #005C4B;
            --hijau-gelap: #0F6B53;
            --biru: #005CE6;
            --border-input: #C5C5C5;
            --ikon: #505050;
            --teks-abu: #777171;
            --merah: #C0392B;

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
            padding-top: calc(74 * var(--u));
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
            margin-top: calc(14 * var(--u));
            font-size: calc(16.2 * var(--u));
            line-height: calc(24 * var(--u));
            font-weight: 600;
            color: var(--hijau);
        }

        form {
            margin-top: calc(54 * var(--u));
        }

        .form-group {
            margin: 0;
        }

        .form-group + .form-group {
            margin-top: calc(21 * var(--u));
        }

        .form-label {
            display: block;
            font-size: calc(16 * var(--u));
            line-height: 1;
            font-weight: 600;
            color: var(--hijau);
            margin-bottom: calc(10 * var(--u));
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

        .error-text {
            margin-top: calc(6 * var(--u));
            font-size: calc(11.5 * var(--u));
            font-weight: 500;
            line-height: 1.35;
            color: var(--merah);
        }

        .terms {
            display: flex;
            align-items: flex-start;
            gap: calc(5 * var(--u));
            margin-top: calc(6 * var(--u));
            color: var(--teks-abu);
            font-size: calc(9 * var(--u));
            font-weight: 400;
            line-height: 1.4;
        }

        .terms input {
            flex: 0 0 auto;
            width: calc(18 * var(--u));
            height: calc(18 * var(--u));
            margin: 0;
            accent-color: var(--hijau);
        }

        .terms label {
            cursor: pointer;
        }

        .terms-link {
            color: var(--biru);
        }

        .btn-daftar {
            display: block;
            width: 100%;
            max-width: 100%;
            height: calc(52 * var(--u));
            margin: calc(25 * var(--u)) auto 0;
            border: 0;
            border-radius: calc(3 * var(--u));
            background: var(--hijau);
            color: #fff;
            font-family: inherit;
            font-size: calc(17 * var(--u));
            font-weight: 500;
            line-height: 1;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .btn-daftar:hover {
            background: #004b3d;
        }

        .login-link {
            margin-top: calc(12 * var(--u));
            font-size: calc(13.5 * var(--u));
            font-weight: 400;
            line-height: 1.3;
            text-align: center;
            color: #000;
        }

        .login-link a {
            color: var(--biru);
            font-weight: 600;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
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
                font-size: clamp(1.6rem, 8vw, 2.2rem);
            }

            .subtitle {
                font-size: clamp(0.85rem, 4.2vw, 1rem);
                line-height: 1.45;
            }

            .form-label {
                font-size: 0.875rem;
                margin-bottom: 0.4rem;
            }

            .field {
                height: 3rem;
                gap: 0.75rem;
                padding: 0 0.9rem;
                border-radius: 0.5rem;
            }

            .field .icon {
                width: 1.25rem;
                font-size: 1.05rem;
            }

            .field input {
                font-size: 0.9rem;
            }

            .field .toggle {
                font-size: 1rem;
            }

            .error-text {
                font-size: 0.75rem;
            }

            .terms {
                gap: 0.3rem;
                margin-top: 0.4rem;
                font-size: 0.62rem;
            }

            .terms input {
                width: 1rem;
                height: 1rem;
            }

            .btn-daftar {
                width: 100%;
                height: 2.9rem;
                margin-top: 1rem;
                font-size: 1rem;
            }

            .login-link {
                font-size: 0.85rem;
                margin-top: 0.9rem;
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
                    Silahkan Daftar untuk mengakses<br>
                    Sistem Informasi Akademik TQA Darussalam
                </p>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="form-group">
                        <label for="name" class="form-label">
                            Nama Lengkap
                        </label>

                        <div class="field">
                            <i class="fa-solid fa-user icon" aria-hidden="true"></i>

                            <input
                                type="text"
                                name="name"
                                id="name"
                                placeholder="Masukkan Nama Lengkap..."
                                value="{{ old('name') }}"
                                autocomplete="name"
                                required
                            >
                        </div>

                        @error('name')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
                    </div>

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

                        @error('email')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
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
                                autocomplete="new-password"
                                required
                            >

                            <i
                                class="fa-solid fa-eye-slash toggle"
                                id="eyeIcon"
                                onclick="togglePassword('password', 'eyeIcon')"
                                title="Tampilkan password"
                            ></i>
                        </div>

                        @error('password')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation" class="form-label">
                            Konfirmasi Password
                        </label>

                        <div class="field">
                            <i class="fa-solid fa-key icon" aria-hidden="true"></i>

                            <input
                                type="password"
                                name="password_confirmation"
                                id="password_confirmation"
                                placeholder="Masukkan Password..."
                                autocomplete="new-password"
                                required
                            >

                            <i
                                class="fa-solid fa-eye-slash toggle"
                                id="eyeIconConfirm"
                                onclick="togglePassword('password_confirmation', 'eyeIconConfirm')"
                                title="Tampilkan password"
                            ></i>
                        </div>

                        @error('password_confirmation')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="terms">
                        <input type="checkbox" id="terms" name="terms" required>
                        <label for="terms">
                            Saya setuju dengan <span class="terms-link">Syarat &amp; Ketentuan</span> dan
                            <span class="terms-link">Kebijakan Privasi</span>
                        </label>
                    </div>

                    <button type="submit" class="btn-daftar">
                        Daftar
                    </button>
                </form>

                <p class="login-link">
                    Sudah punya Akun? <a href="{{ route('login') }}">Login</a>
                </p>

            </div>
        </div>

    </div>

    <script>
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);

            if (input.type === 'password') {
                input.type = 'text';

                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            } else {
                input.type = 'password';

                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            }
        }
    </script>

</body>
</html>
