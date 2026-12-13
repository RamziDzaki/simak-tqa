
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<<<<<<< HEAD
    <title>Login - SIMAK TQA Darussalam</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-white min-h-screen flex">

    <!-- ========================================== -->
    <!-- KOLOM KIRI: GAMBAR MASJID (Sesuai Screenshot Anda) -->
    <!-- ========================================== -->
    <div class="hidden md:block md:w-1/2 relative bg-[#2E5F4F] overflow-hidden">
        
        <!-- GAMBAR DARI INTERNET DULU UNTUK TES -->
        <img src="{{ asset('masjid.png') }}" 
     alt="Masjid TQA Darussalam" 
     class="absolute inset-0 w-full h-full object-cover opacity-60">
        <!-- Teks TQA di atas gambar -->
        <div class="relative z-10 flex flex-col items-center justify-center h-full text-center px-10">
            <div class="w-24 h-24 mb-4 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center p-4 border border-white/30">
                <svg class="w-16 h-16 text-white" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2L2 7v13h20V7L12 2zm0 2.5l7 3.5v11H5v-11l7-3.5zM12 7c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm0 5c-1.7 0-3 1.3-3 3v4h6v-4c0-1.7-1.3-3-3-3z"/>
                </svg>
=======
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

>>>>>>> upstream/main
            </div>
            <h1 class="text-4xl font-bold text-white tracking-wide mb-2">TQA</h1>
            <h2 class="text-2xl font-semibold text-white mb-4">Darussalam</h2>
            <p class="text-white font-medium tracking-widest text-sm uppercase">Ilmu &bull; Akhlak &bull; Prestasi</p>
        </div>
    </div>

    <!-- ========================================== -->
    <!-- KOLOM KANAN: FORM LOGIN (Sesuai Screenshot Anda) -->
    <!-- ========================================== -->
    <div class="w-full md:w-1/2 flex items-center justify-center p-8 sm:p-12 lg:p-16 bg-white">
        <div class="w-full max-w-md">
            
            <h2 class="text-4xl font-extrabold text-[#2E5F4F] mb-2 tracking-tight">Selamat Datang</h2>
            <p class="text-gray-600 text-sm mb-8 leading-relaxed">Silahkan Login untuk mengakses<br>Sistem Informasi Akademik TQA Darussalam</p>

            <form method="POST" action="{{ route('login') }}">
                @csrf
                
                <div class="mb-5">
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </div>
                        <input type="email" name="email" id="email" class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:ring-[#2E5F4F] focus:border-[#2E5F4F] text-sm outline-none transition" placeholder="Masukkan Email..." required autofocus>
                    </div>
                </div>

                <div class="mb-5">
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path></svg>
                        </div>
                        <input type="password" name="password" id="password" class="block w-full pl-10 pr-10 py-3 border border-gray-300 rounded-lg focus:ring-[#2E5F4F] focus:border-[#2E5F4F] text-sm outline-none transition" placeholder="Masukkan Password..." required>
                    </div>
                </div>

                <div class="flex justify-end mb-6">
                    <a href="#" class="text-sm font-medium text-gray-600 hover:text-[#2E5F4F] transition">Lupa Password?</a>
                </div>

                <button type="submit" class="w-full bg-[#2E5F4F] text-white font-bold py-3 rounded-lg hover:bg-[#234a3e] transition duration-200">
                    Login
                </button>
            </form>

            <div class="mt-8 flex items-center">
                <div class="flex-grow border-t border-gray-300"></div>
                <span class="px-4 text-sm text-gray-400">atau</span>
                <div class="flex-grow border-t border-gray-300"></div>
            </div>

            <button type="button" class="mt-6 w-full flex items-center justify-center gap-3 bg-white border border-gray-300 text-gray-700 font-medium py-3 rounded-lg hover:bg-gray-50 transition duration-200">
                <svg class="w-5 h-5" viewBox="0 0 24 24">
                    <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                    <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                    <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                    <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                </svg>
                Login dengan Google
            </button>

            <p class="mt-8 text-center text-sm text-gray-600">
                Belum punya Akun? <a href="#" class="font-bold text-[#2E5F4F] hover:underline">Daftar sekarang</a>
            </p>

        </div>

    </div>

<<<<<<< HEAD
=======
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

>>>>>>> upstream/main
</body>
</html>
