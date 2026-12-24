<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - TQA Darussalam</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --u: calc(100vh / 1024);
            --green: #0c6b53;
            --border: #dce2e7;
            --muted: #647182;
            --link: #1d4ed8;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Poppins', sans-serif;
            background: #fff;
            color: var(--green);
            min-height: 100vh;
        }
        .page { display: flex; min-height: 100vh; }

        /* ===== Panel kiri (gambar masjid + logo) ===== */
        .hero {
            position: relative;
            flex: 0 0 min(50%, calc(100vh * 0.703));
            background: url('{{ asset('icons/figma/background.png') }}') center bottom / cover no-repeat;
            overflow: hidden;
        }
        .hero-brand {
            position: absolute;
            top: calc(-24 * var(--u));
            left: 50%;
            transform: translateX(-50%);
            width: calc(323 * var(--u));
            max-width: 70%;
            text-align: center;
        }
        .hero-brand img { display: block; width: 100%; height: auto; }
        .hero-tagline {
            margin-top: calc(-4 * var(--u));
            font-weight: 600;
            font-size: 20px;
            color: #ffffff;
            display: flex;
            justify-content: center;
            gap: 16px;
            align-items: center;
        }
        .hero-tagline .dot { font-weight: 800; font-size: 24px; line-height: 1; }

        /* ===== Panel kanan (form) ===== */
        .panel {
            flex: 1;
            display: flex;
            justify-content: flex-start;
            align-items: flex-start;
            padding-top: calc(89 * var(--u));
            padding-left: calc(70 * var(--u));
            padding-right: calc(40 * var(--u));
            padding-bottom: calc(40 * var(--u));
        }
        .form-wrap { width: calc(568 * var(--u)); max-width: 100%; }
        h1 {
            font-weight: 700;
            font-size: max(30px, calc(50 * var(--u)));
            line-height: max(45px, calc(75 * var(--u)));
        }
        .subtitle {
            margin-top: max(6px, calc(9 * var(--u)));
            font-weight: 600;
            font-size: max(14px, calc(20 * var(--u)));
            line-height: max(21px, calc(30 * var(--u)));
        }

        .field { margin-top: 0; }
        .field:nth-of-type(1) { margin-top: calc(59 * var(--u)); }
        .field:nth-of-type(2) { margin-top: calc(21 * var(--u)); }
        .field:nth-of-type(3) { margin-top: calc(31 * var(--u)); }
        .field:nth-of-type(4) { margin-top: calc(14 * var(--u)); }
        label {
            display: block;
            font-weight: 500;
            font-size: max(14px, calc(20 * var(--u)));
            line-height: max(21px, calc(30 * var(--u)));
            margin-bottom: calc(8 * var(--u));
        }
        .field:nth-of-type(1) label { margin-bottom: calc(11 * var(--u)); }
        .field:nth-of-type(2) label { margin-bottom: calc(6 * var(--u)); }
        .field:nth-of-type(3) label { margin-bottom: calc(4 * var(--u)); }
        .field:nth-of-type(4) label { margin-bottom: calc(11 * var(--u)); }

        .input-box {
            position: relative;
            width: calc(559 * var(--u));
            max-width: 100%;
            height: max(54px, calc(79 * var(--u)));
            background: #fff;
            border: 1px solid var(--border);
            border-radius: max(8px, calc(10 * var(--u)));
            display: flex;
            align-items: center;
        }
        .input-box:focus-within {
            border-color: var(--green);
            box-shadow: 0 0 0 max(2px, calc(3 * var(--u))) rgba(0, 92, 75, .15);
        }
        .input-box .icon { position: absolute; top: 50%; transform: translateY(-50%); display: block; pointer-events: none; }
        .input-box .icon-person {
            left: calc(19 * var(--u));
            width: max(24px, calc(34 * var(--u)));
            height: max(24px, calc(34 * var(--u)));
        }
        .input-box .icon-email {
            left: calc(20 * var(--u));
            width: max(28px, calc(40 * var(--u)));
            height: max(22px, calc(32 * var(--u)));
        }
        .input-box .icon-key {
            left: calc(23 * var(--u));
            width: max(26px, calc(36 * var(--u)));
            height: max(26px, calc(36 * var(--u)));
        }
        .input-box input {
            width: 100%;
            height: 100%;
            border: 0;
            outline: 0;
            background: transparent;
            padding: 0 max(52px, calc(70 * var(--u))) 0 max(70px, calc(98 * var(--u)));
            font-family: inherit;
            font-weight: 500;
            font-size: max(12px, calc(16 * var(--u)));
            line-height: 1.5;
            color: #222;
        }
        .input-box input::placeholder { color: var(--muted); }
        .toggle {
            position: absolute;
            right: calc(21 * var(--u));
            top: 50%;
            transform: translateY(-50%);
            width: max(28px, calc(41 * var(--u)));
            height: max(28px, calc(41 * var(--u)));
            display: flex;
            align-items: center;
            justify-content: center;
            border: 0;
            background: none;
            cursor: pointer;
            padding: 0;
        }
        .toggle img {
            width: max(22px, calc(32 * var(--u)));
            height: max(20px, calc(30 * var(--u)));
            display: block;
        }
        .toggle[aria-pressed="true"] { opacity: .45; }

        .error {
            margin-top: max(4px, calc(6 * var(--u)));
            font-size: max(11px, calc(13 * var(--u)));
            font-weight: 500;
            color: #c62828;
        }

        .terms {
            margin-top: calc(7 * var(--u));
            margin-bottom: 0;
            padding-left: calc(17 * var(--u));
            display: flex;
            align-items: center;
            gap: max(4px, calc(6 * var(--u)));
            color: #182433;
            font-size: max(9px, calc(11 * var(--u)));
            line-height: max(14px, calc(17 * var(--u)));
            font-weight: 500;
        }
        .terms input[type="checkbox"] {
            appearance: none;
            -webkit-appearance: none;
            width: max(16px, calc(23 * var(--u)));
            height: max(15px, calc(21 * var(--u)));
            flex: none;
            background: #fff;
            border: 1px solid #000000;
            border-radius: 2px;
            cursor: pointer;
            position: relative;
        }
        .terms input[type="checkbox"]:checked { background: var(--green); border-color: var(--green); }
        .terms input[type="checkbox"]:checked::after {
            content: '';
            position: absolute;
            left: calc(7 * var(--u));
            top: calc(2 * var(--u));
            width: max(4px, calc(6 * var(--u)));
            height: max(8px, calc(11 * var(--u)));
            border: solid #fff;
            border-width: 0 2px 2px 0;
            transform: rotate(45deg);
        }
        a { color: var(--link); text-decoration: none; }
        a:hover { text-decoration: underline; }
        .terms a { color: inherit; }

        .btn {
            margin-top: calc(28 * var(--u));
            width: calc(568 * var(--u));
            max-width: 100%;
            height: max(48px, calc(65 * var(--u)));
            display: flex;
            align-items: center;
            justify-content: center;
            border: 0;
            border-radius: max(3px, calc(5 * var(--u)));
            background: var(--green);
            color: #fff;
            font-family: inherit;
            font-weight: 500;
            font-size: max(16px, calc(25 * var(--u)));
            line-height: 1.2;
            cursor: pointer;
            transition: filter .15s;
        }
        .btn:hover { filter: brightness(1.12); }
        .login-link {
            margin-top: max(7px, calc(10 * var(--u)));
            text-align: center;
            font-weight: 500;
            font-size: max(12px, calc(15 * var(--u)));
            line-height: max(18px, calc(23 * var(--u)));
            color: #000;
        }

        /* ===== Responsif ===== */
        @media (max-width: 860px) {
            .hero { display: none; }
            .panel {
                justify-content: center;
                padding: 48px 20px 40px;
            }
            .form-wrap { width: 100%; max-width: 568px; }
            h1 { font-size: 34px; line-height: 1.2; }
            .subtitle { margin-top: 12px; font-size: 16px; line-height: 1.5; }
            .field:nth-of-type(1) { margin-top: 32px; }
            .field:nth-of-type(2),
            .field:nth-of-type(3),
            .field:nth-of-type(4) { margin-top: 20px; }
            label { font-size: 16px; line-height: 24px; margin-bottom: 8px; }
            .field:nth-of-type(1) label,
            .field:nth-of-type(2) label,
            .field:nth-of-type(3) label,
            .field:nth-of-type(4) label { margin-bottom: 8px; }
            .input-box { width: 100%; height: 60px; border-radius: 8px; }
            .input-box .icon-person { left: 16px; width: 26px; height: 26px; }
            .input-box .icon-email { left: 16px; width: 30px; height: 24px; }
            .input-box .icon-key { left: 18px; width: 27px; height: 27px; }
            .input-box input { padding: 0 52px 0 60px; font-size: 16px; }
            .toggle { right: 12px; width: 36px; height: 36px; }
            .toggle img { width: 28px; height: 26px; }
            .error { margin-top: 6px; font-size: 12px; }
            .terms { margin-top: 14px; font-size: 12px; line-height: 18px; gap: 6px; }
            .terms input[type="checkbox"] { width: 20px; height: 18px; }
            .terms input[type="checkbox"]:checked::after { left: 6px; top: 2px; width: 5px; height: 9px; }
            .btn { margin-top: 20px; width: 100%; height: 56px; border-radius: 5px; font-size: 20px; line-height: 1.2; }
            .login-link { margin-top: 16px; font-size: 14px; line-height: 20px; }
        }
    </style>
</head>
<body>
<div class="page">

    {{-- Panel kiri --}}
    <aside class="hero">
        <div class="hero-brand">
            <img src="{{ asset('icons/figma/logo.png') }}" alt="TQA Darussalam">
            <div class="hero-tagline">
                <span>Ilmu</span><span class="dot">.</span>
                <span>Akhlak</span><span class="dot">.</span>
                <span>Prestasi</span>
            </div>
        </div>
    </aside>

    {{-- Panel kanan --}}
    <main class="panel">
        <div class="form-wrap">
            <h1>Selamat Datang</h1>
            <p class="subtitle">
                Silahkan Daftar untuk mengakses<br>
                Sistem Informasi Akademik TQA Darussalam
            </p>

            <form method="POST" action="{{ route('register') }}" novalidate>
                @csrf

                <div class="field">
                    <label for="name">Nama Lengkap</label>
                    <div class="input-box">
                        <img class="icon icon-person" src="{{ asset('icons/figma/person.svg') }}" alt="">
                        <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Masukkan Nama Lengkap..." autocomplete="name" required autofocus>
                    </div>
                    @error('name') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div class="field">
                    <label for="email">Email</label>
                    <div class="input-box">
                        <img class="icon icon-email" src="{{ asset('icons/figma/email.svg') }}" alt="">
                        <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="Masukkan Email..." autocomplete="email" required>
                    </div>
                    @error('email') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <div class="input-box">
                        <img class="icon icon-key" src="{{ asset('icons/figma/key.svg') }}" alt="">
                        <input id="password" type="password" name="password" placeholder="Masukkan Password..." autocomplete="new-password" required>
                        <button type="button" class="toggle" data-target="password" aria-label="Tampilkan password" aria-pressed="false">
                            <img src="{{ asset('icons/figma/eye-closed.svg') }}" alt="">
                        </button>
                    </div>
                    @error('password') <p class="error">{{ $message }}</p> @enderror
                </div>

                <div class="field">
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <div class="input-box">
                        <img class="icon icon-key" src="{{ asset('icons/figma/key.svg') }}" alt="">
                        <input id="password_confirmation" type="password" name="password_confirmation" placeholder="Masukkan Password..." autocomplete="new-password" required>
                        <button type="button" class="toggle" data-target="password_confirmation" aria-label="Tampilkan password" aria-pressed="false">
                            <img src="{{ asset('icons/figma/eye-closed.svg') }}" alt="">
                        </button>
                    </div>
                </div>

                <label class="terms" for="terms">
                    <input id="terms" type="checkbox" name="terms" required>
                    <span>Saya setuju dengan <a href="#">Syarat &amp; Ketentuan</a> dan <a href="#">Kebijakan Privasi</a></span>
                </label>

                <button type="submit" class="btn">Daftar</button>

                <p class="login-link">Sudah punya Akun? <a href="{{ route('login') }}">Login disini</a></p>
            </form>
        </div>
    </main>
</div>

<script>
    document.querySelectorAll('.toggle').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.getElementById(btn.dataset.target);
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.setAttribute('aria-pressed', show ? 'true' : 'false');
        });
    });
</script>
</body>
</html>