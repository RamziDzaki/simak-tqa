<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - TQA Darussalam</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        /*
         * Desain acuan Figma: 1440 x 1024 px.
         * --u adalah "1 px desain" yang diskalakan dengan clamp() (1u = 0,8042 px desain).
         * Di 1158x823 nilainya tepat 1px; di layar lain seluruh ukuran
         * (font, jarak, lebar, tinggi) ikut membesar/mengecil secara proporsional
         * tanpa ada ukuran piksel tetap.
         */
        :root {
            --hijau: #0c6b53;
            --biru: #1d4ed8;
            --border-input: #dce2e7;
            --border-google: #dce2e7;
            --ikon: #505050;
            --teks-abu: #647182;
            --garis: rgba(233, 237, 240, 0.75);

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
            z-index: -1;
            background-image: url('{{ asset('images/masjid.png') }}');
            background-size: cover;
            background-position: right center;
            background-repeat: no-repeat;
        }

        .logo {
            display: block;
            width: calc(259.8 * var(--u));
            height: auto;
            margin: calc(-19.3 * var(--u)) auto 0;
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
            margin-top: calc(-22.5 * var(--u));
            font-size: calc(16.1 * var(--u));
            font-weight: 600;
            color: #ffffff;
            white-space: nowrap;
        }

        .tagline .dot {
            display: block;
            width: calc(4.8 * var(--u));
            height: calc(4.8 * var(--u));
            border-radius: 50%;
            background: currentColor;
        }

        /* =========================
           PANEL KANAN (FORM)
        ========================= */

        .login-right {
            flex: 1 1 50%;
            min-height: 100vh;
            background: #fff;
            display: flex;
            justify-content: flex-start;
            padding-left: calc(56.3 * var(--u));
        }

        .form-wrap {
            width: calc(449.6 * var(--u));
            max-width: 100%;
            display: flex;
            flex-direction: column;
            padding-top: calc(95 * var(--u));
            padding-bottom: calc(13 * var(--u));
        }

        .form-wrap h1 {
            font-size: calc(40.2 * var(--u));
            line-height: 1.15;
            font-weight: 700;
            letter-spacing: normal;
            color: var(--hijau);
        }

        .subtitle {
            margin-top: calc(32.6 * var(--u));
            font-size: calc(16.1 * var(--u));
            line-height: calc(25.7 * var(--u));
            font-weight: 600;
            color: var(--hijau);
        }

        form {
            margin-top: calc(34.5 * var(--u));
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
            margin-top: calc(22.55 * var(--u));
        }

        .form-label {
            display: block;
            font-size: calc(16.1 * var(--u));
            line-height: 1;
            font-weight: 500;
            color: var(--hijau);
            margin-bottom: calc(20.1 * var(--u));
        }

        .field {
            display: flex;
            align-items: center;
            gap: calc(21.7 * var(--u));
            height: calc(63.5 * var(--u));
            padding: 0 calc(15 * var(--u));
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
            display: flex;
            align-items: center;
            justify-content: center;
            width: calc(38.6 * var(--u));
            color: var(--ikon);
        }

        .field .icon svg {
            display: block;
            height: auto;
        }

        .field .icon-email svg {
            width: calc(38.6 * var(--u));
        }

        .field .icon-key svg {
            width: calc(34.6 * var(--u));
        }

        .field input {
            flex: 1;
            min-width: 0;
            border: none;
            outline: none;
            background: transparent;
            font-family: inherit;
            font-size: calc(12.9 * var(--u));
            font-weight: 500;
            color: #1a1a1a;
        }

        .field input::placeholder {
            color: var(--teks-abu);
            opacity: 1;
        }

        .field .toggle {
            flex: 0 0 auto;
            display: flex;
            align-items: center;
            justify-content: center;
            width: calc(33 * var(--u));
            height: calc(33 * var(--u));
            margin-left: calc(6 * var(--u));
            padding: 0;
            border: 0;
            background: transparent;
            color: var(--ikon);
            cursor: pointer;
        }

        .field .toggle:focus-visible {
            outline: 2px solid var(--hijau);
            outline-offset: 2px;
            border-radius: 50%;
        }

        .field .toggle svg {
            display: block;
            width: 100%;
            height: 100%;
        }

        .field .toggle .eye-open {
            display: none;
        }

        .field .toggle.is-visible .eye-closed {
            display: none;
        }

        .field .toggle.is-visible .eye-open {
            display: block;
        }

        .lupa {
            display: flex;
            justify-content: flex-end;
            margin-top: calc(16.1 * var(--u));
        }

        .lupa a {
            font-size: calc(12.9 * var(--u));
            font-weight: 500;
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
            margin: calc(32.8 * var(--u)) 0 0 calc(52.3 * var(--u));
            border: 0;
            border-radius: calc(4 * var(--u));
            background: var(--hijau);
            color: #fff;
            font-family: inherit;
            font-size: calc(20.1 * var(--u));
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
            gap: calc(19.3 * var(--u));
            width: calc(100% + 92 * var(--u));
            margin-left: calc(-37 * var(--u));
            margin-top: calc(19.4 * var(--u));
        }

        .divider::before,
        .divider::after {
            content: "";
            flex: 1;
            height: calc(1.6 * var(--u));
            background: var(--garis);
        }

        .divider em {
            font-style: normal;
            font-size: calc(11.3 * var(--u));
            line-height: 1;
            font-weight: 500;
            color: #182433;
        }

        .btn-google {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: calc(29 * var(--u));
            width: calc(371 * var(--u));
            max-width: 100%;
            height: calc(51.5 * var(--u));
            margin: calc(16.9 * var(--u)) 0 0 calc(52.3 * var(--u));
            border: 1px solid var(--border-google);
            border-radius: calc(4 * var(--u));
            background: #fff;
            color: #505050;
            font-size: calc(16.1 * var(--u));
            font-weight: 500;
            line-height: 1;
            text-decoration: none;
            transition: background-color 0.2s;
        }

        .btn-google:hover {
            background: #f7f7f7;
            color: #505050;
        }

        .btn-google svg {
            flex: 0 0 auto;
            width: calc(34.6 * var(--u));
            height: calc(34.6 * var(--u));
        }

        .daftar {
            margin-top: calc(16.8 * var(--u));
            font-size: calc(12.9 * var(--u));
            font-weight: 500;
            line-height: 1.3;
            text-align: center;
            color: #000;
        }

        .daftar a {
            color: var(--biru);
            font-weight: 500;
            text-decoration: none;
        }

        .daftar a:hover {
            text-decoration: underline;
        }

        .footer-text {
            margin-top: auto;
            padding-top: calc(30 * var(--u));
            display: flex;
            align-items: center;
            justify-content: center;
            gap: calc(11.3 * var(--u));
            font-size: calc(8 * var(--u));
            font-weight: 500;
            line-height: 1;
            color: #182433;
        }

        .footer-text svg {
            flex: 0 0 auto;
            display: block;
            width: calc(17.7 * var(--u));
            height: calc(17.7 * var(--u));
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
                <span class="dot" aria-hidden="true"></span>
                <span>Akhlak</span>
                <span class="dot" aria-hidden="true"></span>
                <span>Prestasi</span>
            </p>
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

                    @if(session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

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
                            <span class="icon icon-email" aria-hidden="true">
                                <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" focusable="false">
                                    <path d="M40 8H8C5.8 8 4.02 9.8 4.02 12L4 36C4 38.2 5.8 40 8 40H40C42.2 40 44 38.2 44 36V12C44 9.8 42.2 8 40 8ZM40 16L24 26L8 16V12L24 22L40 12V16Z" fill="currentColor"/>
                                </svg>
                            </span>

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
                            <span class="icon icon-key" aria-hidden="true">
                                <svg viewBox="0 0 43 43" fill="none" xmlns="http://www.w3.org/2000/svg" focusable="false">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M14.3333 16.125C14.3338 13.534 15.1368 11.0067 16.6318 8.89055C18.1269 6.77439 20.2407 5.17321 22.6826 4.3071C25.1246 3.44099 27.7749 3.35246 30.2692 4.05369C32.7635 4.75491 34.9795 6.21145 36.6124 8.22313C38.2454 10.2348 39.2152 12.7029 39.3886 15.2881C39.5619 17.8733 38.9304 20.4487 37.5807 22.6605C36.231 24.8722 34.2294 26.6116 31.8511 27.6396C29.4727 28.6676 26.8343 28.9338 24.2986 28.4015L21.5 31.2001C20.8282 31.8721 19.9169 32.2498 18.9666 32.25H17.9167C17.9167 33.2004 17.5391 34.1118 16.8671 34.7838C16.1951 35.4558 15.2837 35.8333 14.3333 35.8333C14.3333 36.7837 13.9558 37.6951 13.2838 38.3671C12.6118 39.0391 11.7004 39.4167 10.75 39.4167H7.16667C6.21631 39.4167 5.30487 39.0391 4.63287 38.3671C3.96086 37.6951 3.58333 36.7837 3.58333 35.8333V31.2001C3.58354 30.2498 3.9612 29.3385 4.63325 28.6667L14.5985 18.7014C14.4214 17.8541 14.3326 16.9907 14.3333 16.125ZM26.875 10.75C26.3998 10.75 25.9441 10.9388 25.6081 11.2748C25.2721 11.6108 25.0833 12.0665 25.0833 12.5417C25.0833 13.0168 25.2721 13.4726 25.6081 13.8086C25.9441 14.1446 26.3998 14.3333 26.875 14.3333C27.3502 14.3333 27.8059 14.5221 28.1419 14.8581C28.4779 15.1941 28.6667 15.6498 28.6667 16.125C28.6667 16.6002 28.8554 17.0559 29.1914 17.3919C29.5274 17.7279 29.9832 17.9167 30.4583 17.9167C30.9335 17.9167 31.3892 17.7279 31.7252 17.3919C32.0612 17.0559 32.25 16.6002 32.25 16.125C32.25 14.6995 31.6837 13.3323 30.6757 12.3243C29.6677 11.3163 28.3005 10.75 26.875 10.75Z" fill="currentColor"/>
                                </svg>
                            </span>

                            <input
                                type="password"
                                name="password"
                                id="password"
                                placeholder="Masukkan Password..."
                                autocomplete="current-password"
                                required
                            >

                            <button
                                type="button"
                                class="toggle"
                                id="eyeIcon"
                                onclick="togglePassword()"
                                title="Tampilkan password"
                                aria-label="Tampilkan password"
                            >
                                <svg class="eye-closed" viewBox="0 0 41 41" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M35.0721 7.73875C35.2984 7.49587 35.4216 7.17462 35.4158 6.84269C35.4099 6.51076 35.2754 6.19406 35.0407 5.95931C34.8059 5.72457 34.4892 5.5901 34.1573 5.58424C33.8254 5.57839 33.5041 5.7016 33.2613 5.92792L5.92792 33.2613C5.80203 33.3785 5.70107 33.52 5.63104 33.6772C5.56101 33.8343 5.52336 34.004 5.52032 34.176C5.51729 34.3481 5.54893 34.5189 5.61337 34.6785C5.67781 34.838 5.77373 34.9829 5.89539 35.1046C6.01706 35.2263 6.16198 35.3222 6.32152 35.3866C6.48106 35.4511 6.65194 35.4827 6.82398 35.4797C6.99601 35.4766 7.16567 35.439 7.32284 35.369C7.48 35.2989 7.62145 35.198 7.73875 35.0721L12.9235 29.8873C15.1751 30.926 17.753 31.6042 20.5 31.6042C24.9724 31.6042 28.9938 29.8087 31.8912 27.5845C33.3432 26.4706 34.534 25.2338 35.3676 24.0311C36.1876 22.849 36.7292 21.6087 36.7292 20.5C36.7292 19.3913 36.1876 18.151 35.3676 16.9706C34.534 15.7662 33.3432 14.5294 31.8912 13.4173C31.4288 13.0608 30.9391 12.7185 30.422 12.3905L35.0721 7.73875ZM25.8471 16.9672L23.9679 18.8429C24.3105 19.5602 24.4222 20.366 24.2878 21.1494C24.1534 21.9328 23.7794 22.6553 23.2174 23.2174C22.6553 23.7794 21.9328 24.1534 21.1494 24.2878C20.366 24.4222 19.5602 24.3105 18.8429 23.9679L16.9638 25.8471C18.1957 26.6628 19.6717 27.0275 21.1418 26.8796C22.6118 26.7317 23.9856 26.0802 25.0303 25.0355C26.0751 23.9907 26.7266 22.617 26.8745 21.1469C27.0224 19.6768 26.6576 18.2008 25.842 16.9689" fill="currentColor"/>
                                    <path d="M21.6446 14.1962C21.7149 14.2094 21.7873 14.2054 21.8557 14.1846C21.9241 14.1638 21.9865 14.1268 22.0375 14.0767L25.3687 10.7454C25.4205 10.6945 25.458 10.6309 25.4775 10.5609C25.497 10.4909 25.4978 10.4171 25.4799 10.3467C25.4619 10.2763 25.4257 10.2119 25.3751 10.1598C25.3244 10.1078 25.261 10.07 25.1911 10.0501C23.6645 9.61953 22.0862 9.3994 20.5 9.39583C16.0276 9.39583 12.0062 11.1913 9.10883 13.4155C7.65675 14.5294 6.46604 15.7662 5.63067 16.9689C4.81067 18.151 4.27083 19.3913 4.27083 20.5C4.27083 21.6087 4.81238 22.849 5.63067 24.0294C6.44379 25.1702 7.40423 26.1984 8.487 27.0873C8.56804 27.1543 8.67123 27.1885 8.77623 27.1831C8.88123 27.1777 8.9804 27.1332 9.05417 27.0583L14.0767 22.0358C14.1268 21.9848 14.1638 21.9224 14.1846 21.854C14.2054 21.7856 14.2094 21.7132 14.1963 21.6429C14.1279 21.2727 14.0937 20.8918 14.0937 20.5C14.0937 19.5617 14.2997 18.6349 14.6972 17.785C15.0948 16.9351 15.6742 16.183 16.3944 15.5817C17.1147 14.9803 17.9583 14.5446 18.8655 14.3052C19.7727 14.0658 20.7214 14.0286 21.6446 14.1962Z" fill="currentColor"/>
                                </svg>
                                <svg class="eye-open" viewBox="0 0 41 41" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M20.5 10.8C10.6 10.8 3.6 17.5 1.6 20.5C3.6 23.5 10.6 30.2 20.5 30.2C30.4 30.2 37.4 23.5 39.4 20.5C37.4 17.5 30.4 10.8 20.5 10.8ZM20.5 14.6A5.9 5.9 0 1 0 20.5 26.4A5.9 5.9 0 1 0 20.5 14.6Z" fill="currentColor"/>
                                    <path d="M20.5 17.5A3 3 0 1 0 20.5 23.5A3 3 0 1 0 20.5 17.5Z" fill="currentColor"/>
                                </svg>
                            </button>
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
                    <svg viewBox="0 0 43 43" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
                        <path d="M14.9795 1.4143C10.6831 2.90475 6.9779 5.73367 4.40814 9.48554C1.83838 13.2374 0.539487 17.7145 0.702252 22.2591C0.865017 26.8037 2.48086 31.1764 5.31244 34.7348C8.14402 38.2932 12.0421 40.8499 16.4341 42.0291C19.9947 42.9479 23.7253 42.9883 27.305 42.1467C30.5479 41.4183 33.546 39.8602 36.0058 37.625C38.5659 35.2276 40.4242 32.1777 41.3808 28.8033C42.4206 25.1337 42.6056 21.2747 41.9216 17.5225H21.9266V25.8168H33.5064C33.275 27.1397 32.779 28.4023 32.0483 29.529C31.3175 30.6558 30.3669 31.6235 29.2534 32.3743C27.8394 33.3096 26.2454 33.939 24.5738 34.222C22.8973 34.5337 21.1777 34.5337 19.5012 34.222C17.802 33.8706 16.1945 33.1693 14.7813 32.1627C12.5108 30.5555 10.806 28.2722 9.91016 25.6388C8.99914 22.9559 8.99914 20.0474 9.91016 17.3646C10.5479 15.4841 11.6021 13.7719 12.9941 12.3558C14.5871 10.7055 16.6038 9.52583 18.8231 8.94627C21.0424 8.36671 23.3784 8.40963 25.5749 9.07031C27.2908 9.59703 28.8599 10.5173 30.1571 11.7578C31.4628 10.4589 32.7662 9.15654 34.0674 7.85086C34.7393 7.14875 35.4716 6.48023 36.1334 5.76133C34.1533 3.91863 31.829 2.48479 29.2938 1.54195C24.677 -0.134409 19.6254 -0.17946 14.9795 1.4143Z" fill="#fff"/>
                        <path d="M14.9795 1.4143C19.625 -0.180543 24.6766 -0.136678 29.2937 1.53859C31.8295 2.48783 34.1527 3.92858 36.1301 5.77813C35.4582 6.49703 34.7494 7.16891 34.0641 7.86766C32.7606 9.16885 31.4583 10.4656 30.1571 11.7578C28.8599 10.5173 27.2908 9.59703 25.5749 9.07031C23.3791 8.40731 21.0432 8.36191 18.8233 8.9391C16.6034 9.51629 14.5854 10.6938 12.9907 12.3423C11.5987 13.7584 10.5445 15.4706 9.9068 17.3512L2.94281 11.9594C5.4355 7.01626 9.75142 3.23516 14.9795 1.4143Z" fill="#E33629"/>
                        <path d="M1.09516 17.3008C1.46946 15.4457 2.09089 13.6492 2.94281 11.9594L9.9068 17.3646C8.99578 20.0474 8.99578 22.9559 9.9068 25.6388C7.58659 27.4304 5.26526 29.231 2.94281 31.0406C0.810116 26.7954 0.15968 21.9586 1.09516 17.3008Z" fill="#F8BD00"/>
                        <path d="M21.9266 17.5191H41.9216C42.6056 21.2713 42.4206 25.1304 41.3808 28.7999C40.4242 32.1743 38.5659 35.2242 36.0058 37.6216C33.7584 35.868 31.5009 34.1279 29.2534 32.3743C30.3677 31.6227 31.3187 30.6539 32.0495 29.526C32.7803 28.398 33.2758 27.1342 33.5064 25.8101H21.9266C21.9233 23.0487 21.9266 20.2839 21.9266 17.5191Z" fill="#587DBD"/>
                        <path d="M2.93945 31.0406C5.2619 29.249 7.58323 27.4483 9.90344 25.6388C10.8011 28.2732 12.5083 30.5565 14.7812 32.1627C16.1989 33.1646 17.8098 33.8603 19.5113 34.2052C21.1878 34.5169 22.9074 34.5169 24.5839 34.2052C26.2555 33.9222 27.8495 33.2929 29.2635 32.3575C31.5109 34.1111 33.7684 35.8513 36.0159 37.6048C33.5564 39.8413 30.5583 41.4005 27.3151 42.1299C23.7354 42.9715 20.0048 42.9311 16.4441 42.0123C13.628 41.2604 10.9975 39.9349 8.71758 38.1188C6.30441 36.2029 4.33344 33.7885 2.93945 31.0406Z" fill="#319F43"/>
                    </svg>
                    Login dengan Google
                </a>

                <p class="daftar">
                    Belum punya Akun? <a href="{{ route('register') }}">Daftar sekarang</a>
                </p>
                <div class="footer-text">
                    <svg viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
                        <g transform="translate(3.6667 1.833)">
                            <path opacity="0.16" d="M1.47217 3.42915L7.33333 0.917482L13.1945 3.42915C13.3595 3.49988 13.5001 3.6175 13.5989 3.76742C13.6976 3.91734 13.7502 4.09296 13.75 4.27248V10.559C13.7501 11.5287 13.4938 12.4811 13.0072 13.3198C12.5205 14.1585 11.8208 14.8537 10.9789 15.3348L7.33333 17.4175L3.68775 15.3339C2.84612 14.8529 2.14656 14.1581 1.65993 13.3197C1.1733 12.4813 0.916887 11.5293 0.916667 10.5599V4.27248C0.916687 4.09312 0.969328 3.9177 1.06807 3.76796C1.16681 3.61822 1.30731 3.50074 1.47217 3.43007" fill="currentColor"/>
                            <path d="M7.33333 0.917482L7.6945 0.0741487C7.58038 0.0252264 7.4575 0 7.33333 0C7.20917 0 7.08629 0.0252264 6.97217 0.0741487L7.33333 0.917482ZM7.33333 17.4175L6.87867 18.2131C7.01714 18.2922 7.17386 18.3339 7.33333 18.3339C7.49281 18.3339 7.64952 18.2922 7.788 18.2131L7.33333 17.4175ZM6.97217 0.0750655L1.111 2.58582L1.83333 4.27248L7.6945 1.76082L6.97217 0.0750655ZM1.3915e-07 4.27157V10.5599H1.83333V4.27157H1.3915e-07ZM3.23308 16.1305L6.87867 18.2131L7.788 16.6218L4.14242 14.5382L3.23308 16.1305ZM7.788 18.2131L11.4336 16.1305L10.5243 14.5382L6.87867 16.6218L7.788 18.2131ZM14.6667 10.559V4.27248H12.8333V10.5608L14.6667 10.559ZM13.5557 2.58673L7.6945 0.0750655L6.97217 1.7599L12.8333 4.27248L13.5557 2.58673ZM14.6667 4.27248C14.6666 3.91375 14.5613 3.56291 14.3639 3.26343C14.1664 2.96395 13.8854 2.72807 13.5557 2.58673L12.8333 4.27248H14.6667ZM11.4336 16.1305C12.4159 15.5691 13.2324 14.759 13.8001 13.7803C14.3679 12.8017 14.6669 11.6904 14.6667 10.559H12.8333C12.8332 11.367 12.6195 12.1607 12.2138 12.8595C11.8082 13.5583 11.225 14.1374 10.5233 14.5382L11.4336 16.1305ZM1.3915e-07 10.559C-5.05531e-05 11.6902 0.298968 12.8014 0.866748 13.7798C1.43453 14.7583 2.25089 15.5692 3.23308 16.1305L4.14242 14.5382C3.44122 14.1375 2.85837 13.5586 2.45288 12.8601C2.04739 12.1617 1.83366 11.3684 1.83333 10.5608L1.3915e-07 10.559ZM1.111 2.58582C0.781144 2.72722 0.500043 2.96324 0.30255 3.2629C0.105058 3.56256 -0.000139657 3.9136 1.3915e-07 4.27248H1.83333L1.111 2.58582Z" fill="currentColor"/>
                            <path d="M10.0833 7.33415L6.41667 11.0008L4.58333 9.16748" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/>
                        </g>
                    </svg>
                    <span>Akun Anda aman bersama Kami</span>
                </div>

            </div>
        </div>

    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const eyeButton = document.getElementById('eyeIcon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';

                eyeButton.classList.add('is-visible');
                eyeButton.setAttribute('title', 'Sembunyikan password');
                eyeButton.setAttribute('aria-label', 'Sembunyikan password');
            } else {
                passwordInput.type = 'password';

                eyeButton.classList.remove('is-visible');
                eyeButton.setAttribute('title', 'Tampilkan password');
                eyeButton.setAttribute('aria-label', 'Tampilkan password');
            }
        }
    </script>

</body>
</html>
