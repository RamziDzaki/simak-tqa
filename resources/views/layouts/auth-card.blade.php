<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Lupa Password - TQA Darussalam')</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --hijau: #005c4b;
            --hijau-hover: #004a3c;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Poppins', Arial, sans-serif;
            background-color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
        }

        .card {
            width: 100%;
            max-width: 434px;
            background-color: #fff;
            border: 1px solid #cde8cc;
            border-radius: 23px;
            box-shadow: 2px 2px 4px rgba(76, 175, 80, .55);
            padding: 44px 42px 36px;
        }

        .card h1 {
            margin: 0 0 4px;
            color: var(--hijau);
            font-size: 22px;
            font-weight: 700;
            line-height: 1.2;
            letter-spacing: -0.3px;
            text-align: center;
        }

        .card .desc {
            max-width: 275px;
            margin: 0 auto 33px;
            color: #000;
            font-size: 13px;
            font-weight: 600;
            line-height: 19px;
            text-align: center;
        }

        .form-group { margin-bottom: 17px; }

        .form-label {
            display: block;
            margin-bottom: 7px;
            color: #000;
            font-size: 13px;
            font-weight: 600;
            line-height: 18px;
        }

        .field input {
            width: 100%;
            height: 45px;
            padding: 0 12px;
            border: 1px solid #c5c5c5;
            border-radius: 8px;
            background-color: #fff;
            font-family: inherit;
            font-size: 13px;
            color: #222;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }

        .field input:focus {
            border-color: var(--hijau);
            box-shadow: 0 0 0 3px rgba(0, 92, 75, .08);
        }

        .field input[readonly] { color: #000; cursor: default; }

        .btn-primary {
            width: 100%;
            height: 40px;
            margin-top: 2px;
            border: none;
            border-radius: 6px;
            background-color: var(--hijau);
            color: #fff;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color .2s;
        }

        .btn-primary:hover { background-color: var(--hijau-hover); }

        .alert {
            margin-bottom: 18px;
            padding: 10px 12px;
            border-radius: 8px;
            font-size: 12.5px;
            line-height: 1.45;
        }

        .alert-success { background-color: #e6f4ea; color: #005c4b; }
        .alert-danger { background-color: #fde8e8; color: #b00020; }

        .back {
            margin: 14px 0 0;
            color: #000;
            font-size: 13px;
            font-weight: 600;
            line-height: 18px;
            text-align: center;
        }

        .back a {
            color: inherit;
            text-decoration: none;
        }

        .back a:hover { text-decoration: underline; }

        @media (max-width: 520px) {
            body { padding: 20px 16px; }
            .card { padding: 34px 24px 26px; border-radius: 14px; }
        }
    </style>
</head>
<body>

    <div class="card">
        @yield('card')
    </div>

</body>
</html>
