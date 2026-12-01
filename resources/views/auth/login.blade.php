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
        :root { --hijau: #00614a; --hijau-hover: #004f3c; --biru-link: #0057d9; }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Poppins', sans-serif; height: 100vh; overflow: hidden; background: #fff; }
        .login-container { display: flex; height: 100vh; }

        /* Sisi Kiri */
        .login-left {
            flex: 1;
            background-image: url('/images/masjid.png');
            background-size: cover;
            background-position: center bottom;
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding-top: 30px;
        }
        .login-left .logo { width: 150px; margin-bottom: 8px; }
        .login-left .tagline { font-weight: 600; color: var(--hijau); font-size: 1.05rem; letter-spacing: 0.3px; }
        .login-left .tagline .dot { margin: 0 8px; }

        /* Sisi Kanan */
        .login-right {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 0 55px;
            background-color: #fff;
        }
        .form-wrap { width: 100%; max-width: 460px; margin-left: 2px; }

        .login-right h1 { font-weight: 700; font-size: 2.6rem; color: var(--hijau); margin-bottom: 22px; }
        .login-right p.subtitle { font-weight: 600; color: var(--hijau); margin-bottom: 30px; font-size: 1rem; line-height: 1.6; }

        .form-label { font-weight: 600; color: var(--hijau); font-size: 1rem; margin-bottom: 8px; }

        /* Kolom input dengan ikon */
        .field {
            display: flex;
            align-items: center;
            gap: 14px;
            border: 1px solid #c9ced3;
            border-radius: 12px;
            padding: 0 18px;
            height: 62px;
            background: #fff;
        }
        .field:focus-within { border-color: var(--hijau); }
        .field .icon { font-size: 1.5rem; color: #444; width: 30px; text-align: center; }
        .field input { flex: 1; border: none; outline: none; background: transparent; font-size: 0.85rem; color: #222; height: 100%; }
        .field input::placeholder { color: #777; }
        .field .toggle { cursor: pointer; font-size: 1.4rem; color: #444; }

        .lupa { text-align: right; margin: 12px 4px 20px 0; }
        .lupa a { color: var(--biru-link); font-size: 0.85rem; text-decoration: none; font-weight: 500; }

        .aksi { width: 82%; margin: 0 auto; }
        .btn-login {
            background-color: var(--hijau);
            color: white;
            font-weight: 500;
            padding: 12px;
            border-radius: 4px;
            width: 100%;
            border: none;
            font-size: 1.2rem;
        }
        .btn-login:hover { background-color: var(--hijau-hover); color: white; }

        .divider { display: flex; align-items: center; text-align: center; margin: 16px -40px; color: #777; font-size: 0.7rem; }
        .divider::before, .divider::after { content: ''; flex: 1; border-bottom: 1px solid #bbb; }
        .divider:not(:empty)::before { margin-right: 18px; }
        .divider:not(:empty)::after { margin-left: 18px; }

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
        }
        .btn-google img { width: 34px; }

        .daftar { text-align: center; margin-top: 26px; font-size: 0.9rem; color: #000; font-weight: 500; }
        .daftar a { color: var(--biru-link); text-decoration: none; }

        .footer-text { text-align: center; margin-top: 55px; font-size: 0.65rem; color: #777; display: flex; align-items: center; justify-content: center; gap: 8px; }
        .footer-text i { color: #666; font-size: 0.9rem; }

        /* Layar kecil: sembunyikan sisi kiri */
        @media (max-width: 900px) {
            .login-left { display: none; }
            .login-right { padding: 0 24px; }
            .divider { margin: 16px 0; }
            .aksi { width: 100%; }
        }
    </style>
</head>
<body>

    <div class="login-container">
        <!-- Sisi Kiri -->
        <div class="login-left">
            <img src="{{ asset('images/logo-tqa.png') }}" alt="Logo TQA" class="logo">
            <p class="tagline">Ilmu <span class="dot">&bull;</span> Akhlak <span class="dot">&bull;</span> Prestasi</p>
        </div>

        <!-- Sisi Kanan -->
        <div class="login-right">
            <div class="form-wrap">
                <h1>Selamat Datang</h1>
                <p class="subtitle">Silahkan Login unuk mengakses<br>Sistem Informasi Akademik TQA Darussalam</p>

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    @if($errors->any())
                        <div class="alert alert-danger py-2">{{ $errors->first() }}</div>
                    @endif

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <div class="field">
                            <i class="fa-solid fa-envelope icon"></i>
                            <input type="email" name="email" id="email" placeholder="Masukkan Email..." value="{{ old('email') }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <div class="field">
                            <i class="fa-solid fa-key icon"></i>
                            <input type="password" name="password" id="password" placeholder="Masukkan Password..." required>
                            <i class="fa-solid fa-eye-slash toggle" id="eyeIcon" onclick="togglePassword()"></i>
                        </div>
                    </div>

                    <div class="lupa">
                        <a href="#">Lupa Password?</a>
                    </div>

                    <div class="aksi">
                        <button type="submit" class="btn btn-login">Login</button>
                    </div>
                </form>

                <div class="divider">atau</div>

                <div class="aksi">
                    <a href="{{ route('google.login') }}" class="btn-google">
                        <img src="https://www.svgrepo.com/show/475656/google-color.svg" alt="Google">
                        Login dengan Google
                    </a>
                </div>

                <p class="daftar">Belum punya Akun? <a href="{{ route('register') }}">Daftar sekarang</a></p>

                <div class="footer-text">
                    <i class="fa-solid fa-shield-halved"></i> Akun Anda aman bersama Kami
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