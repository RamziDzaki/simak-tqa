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
            --green: #0c6b53;
            --green-hover: #095642;
            --card-border: #d5efdc;
            --card-glow: rgba(0, 92, 75, .20);
            --input-border: #d1d5db;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Poppins', sans-serif;
            background: #f9fafc;
            color: #182433;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
        }
        .card {
            width: 100%;
            max-width: 536px;
            background: #ffffff;
            border: 1px solid var(--card-border);
            border-radius: 24px;
            box-shadow: 0 4px 10px var(--card-glow);
            padding: 50px 52px 40px;
            text-align: center;
        }
        h1 {
            font-weight: 700;
            font-size: 26px;
            line-height: 1.25;
            color: var(--green);
        }
        .subtitle {
            margin-top: 8px;
            font-weight: 600;
            font-size: 15px;
            line-height: 23px;
            color: #182433;
        }
        form {
            margin-top: 34px;
            text-align: left;
        }
        label {
            display: block;
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 8px;
            color: var(--green);
        }
        input[type="email"] {
            width: 100%;
            height: 54px;
            padding: 0 16px;
            background: #ffffff;
            border: 1px solid var(--input-border);
            border-radius: 8px;
            font-family: inherit;
            font-weight: 500;
            font-size: 15px;
            color: #182433;
            outline: 0;
            transition: border-color .18s ease, box-shadow .18s ease;
        }
        input[type="email"]:focus {
            border-color: var(--green);
            box-shadow: 0 0 0 3px rgba(12, 107, 83, .14);
        }
        .btn {
            margin-top: 18px;
            width: 100%;
            height: 50px;
            border: 0;
            border-radius: 6px;
            background: var(--green);
            color: #ffffff;
            font-family: inherit;
            font-weight: 600;
            font-size: 15.5px;
            cursor: pointer;
            transition: background-color .18s ease;
        }
        .btn:hover {
            background: var(--green-hover);
        }
        .back {
            display: inline-block;
            margin-top: 22px;
            text-align: center;
            font-weight: 600;
            font-size: 15px;
            color: #1d4ed8;
            text-decoration: none;
        }
        .back:hover {
            color: #1e40af;
            text-decoration: underline;
        }
        .status {
            margin-top: 20px;
            padding: 10px 14px;
            border-radius: 8px;
            background: #e2f6e9;
            color: var(--green);
            font-weight: 500;
            font-size: 14px;
            text-align: left;
        }
        .error {
            margin-top: 6px;
            font-size: 13px;
            font-weight: 500;
            color: #dc2626;
        }
        @media (max-width: 560px) {
            .card { border-radius: 20px; padding: 38px 24px 30px; }
            h1 { font-size: 23px; }
            .subtitle, .back, .btn { font-size: 14.5px; }
            input[type="email"] { height: 48px; }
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