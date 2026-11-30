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
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Poppins', sans-serif; height: 100vh; overflow: hidden; }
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
    padding-top: 40px;
}
        
        .login-left .logo { width: 150px; margin-bottom: 5px; }
        .login-left h1 { font-weight: 800; font-size: 2.5rem; color: #0b6b4f; margin: 0; line-height: 1.2; }
        .login-left h2 { font-weight: 600; font-size: 1.5rem; color: #333; margin: 0 0 10px 0; }
        .login-left p { font-weight: 500; color: #333; font-size: 1.1rem; }

        /* Sisi Kanan */
        .login-right {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 0 100px;
            background-color: #fff;
        }
        .login-right h1 { font-weight: 800; font-size: 2.5rem; color: #0b6b4f; margin-bottom: 10px; }
        .login-right p.subtitle { font-weight: 600; color: #333; margin-bottom: 30px; font-size: 1rem; }
        
        .form-label { font-weight: 600; color: #333; font-size: 0.95rem; }
        .input-group-text { background-color: #fff; border-right: none; color: #666; font-size: 1.1rem; padding: 12px 15px; }
        .form-control { border-left: none; padding-left: 0; padding: 12px 15px; }
        .form-control:focus { box-shadow: none; border-color: #ced4da; }
        .input-group { border-radius: 8px; overflow: hidden; }
        
        .btn-login { background-color: #0b6b4f; color: white; font-weight: 600; padding: 12px; border-radius: 8px; width: 100%; border: none; margin-top: 15px; font-size: 1rem; }
        .btn-login:hover { background-color: #0a5c43; color: white; }
        
        .divider { display: flex; align-items: center; text-align: center; margin: 20px 0; color: #888; font-size: 0.9rem; }
        .divider::before, .divider::after { content: ''; flex: 1; border-bottom: 1px solid #ddd; }
        .divider:not(:empty)::before { margin-right: 15px; }
        .divider:not(:empty)::after { margin-left: 15px; }
        
        .btn-google { border: 1px solid #ddd; background: white; padding: 12px; border-radius: 8px; width: 100%; font-weight: 600; display: flex; align-items: center; justify-content: center; gap: 10px; font-size: 0.95rem; }
        .btn-google img { width: 20px; }
        
        .footer-text { text-align: center; margin-top: 40px; font-size: 0.8rem; color: #888; }
        .footer-text i { color: #0b6b4f; }
    </style>
</head>
<body>

    <div class="login-container">
        <!-- Sisi Kiri -->
        <div class="login-left">
            <img src="{{ asset('images/logo-tqa.png') }}" alt="Logo TQA" class="logo">
            <p>Ilmu • Akhlak • Prestasi</p>
        </div>

        <!-- Sisi Kanan -->
        <div class="login-right">
            <h1>Selamat Datang</h1>
            <p class="subtitle">Silahkan Login untuk mengakses<br>Sistem Informasi Akademik TQA Darussalam</p>

            <form method="POST" action="{{ route('login') }}">
                @csrf
                @if($errors->any())
    <div class="alert alert-danger py-2">{{ $errors->first() }}</div>
@endif
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa-regular fa-envelope"></i></span>
                        <input type="email" name="email" class="form-control" id="email" placeholder="Masukkan Email..." required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa-solid fa-key"></i></span>
                        <input type="password" name="password" class="form-control" id="password" placeholder="Masukkan Password..." required>
                        <span class="input-group-text bg-white border-start-0" onclick="togglePassword()" style="cursor: pointer;"><i class="fa-regular fa-eye-slash" id="eyeIcon"></i></span>
                    </div>
                </div>

                <div class="text-end mb-2">
                    <a href="#" style="color: #2563eb; font-size: 0.85rem; text-decoration: none;">Lupa Password?</a>
                </div>

                <button type="submit" class="btn btn-login">Login</button>
            </form>

            <div class="divider">atau</div>

           <a href="{{ route('google.login') }}" class="btn-google" style="text-decoration: none; color: #333;">
    <img src="https://www.svgrepo.com/show/475656/google-color.svg" alt="Google">
    Login dengan Google
</a>
            <p class="text-center mt-4" style="font-size: 0.9rem;">Belum punya Akun? <a href="{{ route('register') }}" style="color: #2563eb; text-decoration: none;">Daftar sekarang</a></p>

            <div class="footer-text">
                <i class="fa-solid fa-shield-halved"></i> Akun Anda aman bersama Kami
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