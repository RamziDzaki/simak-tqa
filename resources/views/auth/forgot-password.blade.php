<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - TQA Darussalam</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --green: #005c4b;
            --card-border: #b7e3b3;
            --card-glow: rgba(143, 206, 140, .55);
            --input-border: #b2b2b2;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Poppins', sans-serif;
            background: #fff;
            color: #000;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
        }
        .card {
            width: 100%;
            max-width: 536px;
            background: #fff;
            border: 2px solid var(--card-border);
            border-radius: 40px;
            box-shadow: 0 6px 14px var(--card-glow);
            padding: 56px 55px 42px;
            text-align: center;
        }
        h1 { font-weight: 700; font-size: 28px; line-height: normal; color: var(--green); }
        .subtitle { margin-top: 8px; font-weight: 600; font-size: 16px; line-height: 24px; color: #000; }
        form { margin-top: 36px; text-align: left; }
        label { display: block; font-weight: 600; font-size: 16px; margin-bottom: 8px; color: #000; }
        input[type="email"] {
            width: 100%;
            height: 64px;
            padding: 0 18px;
            background: #fff;
            border: 1px solid var(--input-border);
            border-radius: 10px;
            font-family: inherit;
            font-weight: 500;
            font-size: 16px;
            color: #222;
            outline: 0;
        }
        input[type="email"]:focus { border-color: var(--green); box-shadow: 0 0 0 3px rgba(0, 92, 75, .15); }
        .btn {
            margin-top: 14px;
            width: 100%;
            height: 50px;
            border: 0;
            border-radius: 5px;
            background: var(--green);
            color: #fff;
            font-family: inherit;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: filter .15s;
        }
        .btn:hover { filter: brightness(1.12); }
        .back {
            display: block;
            margin-top: 26px;
            text-align: center;
            font-weight: 600;
            font-size: 16px;
            color: #000;
            text-decoration: none;
        }
        .back:hover { color: var(--green); text-decoration: underline; }
        .status {
            margin-top: 20px;
            padding: 10px 14px;
            border-radius: 8px;
            background: #e8f5f1;
            color: var(--green);
            font-weight: 500;
            font-size: 14px;
            text-align: left;
        }
        .error { margin-top: 6px; font-size: 13px; font-weight: 500; color: #c62828; }
        @media (max-width: 560px) {
            .card { border-radius: 28px; padding: 40px 24px 32px; }
            h1 { font-size: 24px; }
            .subtitle, label, .back, .btn { font-size: 15px; }
            input[type="email"] { height: 56px; }
        }
    </style>
</head>
<body>
    <main class="card">
        <h1>Lupa Password</h1>
        <p class="subtitle">
            Masukkan email Anda untuk menerima<br>
            tautan reset password
        </p>

        @if (session('status'))
            <p class="status">{{ session('status') }}</p>
        @endif

        <form method="POST" action="{{ route('password.email') }}" novalidate>
            @csrf

            <label for="email">Email Terdaftar</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
            @error('email') <p class="error">{{ $message }}</p> @enderror

            <button type="submit" class="btn">Kirim Link Reset</button>
        </form>

        <a class="back" href="{{ route('login') }}">Kembali Login</a>
    </main>
</body>
</html>