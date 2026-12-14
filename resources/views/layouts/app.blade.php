<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMAK TQA Darussalam</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
        <!-- Flatpickr CSS & JS (TAMBAHAN) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>

    <style>
        * { box-sizing: border-box; }
        html, body { width: 100%; min-height: 100%; margin: 0; }
        body {
            overflow: hidden;
            background: #B7B7B7;
            font-family: 'Poppins', sans-serif;
        }
        .sidebar-toggle {
            position: absolute;
            width: 1px;
            height: 1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            clip-path: inset(50%);
        }
        .admin-layout { display: flex; width: 100%; height: 100vh; min-height: 100vh; }
        .sidebar {
            z-index: 1000;
            display: flex;
            width: 287px;
            height: 100vh;
            flex: 0 0 287px;
            flex-direction: column;
            overflow-y: auto;
            background-color: #005C4B;
            color: #fff;
        }
        .sidebar-toggle-button {
            display: flex;
            width: 48px;
            height: 48px;
            flex: 0 0 48px;
            align-items: center;
            justify-content: center;
            margin: 12px 0 0 16px;
            border-radius: 8px;
            color: #fff;
            cursor: pointer;
            font-size: 24px;
        }
        .sidebar-toggle-button:hover { background: rgba(255, 255, 255, .12); }
        .mobile-sidebar-toggle-button { display: none; }
        .sidebar .brand {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 32px 18px 18px;
            font-size: 20px;
            font-weight: 700;
            white-space: nowrap;
        }
        .sidebar .brand i {
            display: inline-flex;
            width: 50px;
            height: 50px;
            flex: 0 0 50px;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #fff;
            color: #005C4B;
            font-size: 24px;
        }
        .sidebar-account {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 0 16px 20px;
            padding: 10px 4px;
            color: #fff;
            overflow: hidden;
        }
        .sidebar-account .account-avatar {
            display: flex;
            width: 50px;
            height: 50px;
            flex: 0 0 50px;
            align-items: center;
            justify-content: center;
            border: 2px solid #fff;
            border-radius: 50%;
            font-size: 26px;
        }
        .sidebar-account strong,
        .sidebar-account small { display: block; overflow: hidden; text-overflow: ellipsis; }
        .sidebar-account strong { font-size: 17px; line-height: 1.3; }
        .sidebar-account small { margin-top: 3px; font-size: 12px; font-weight: 600; }
        .sidebar .menu { margin: 27px 0 0; padding: 0 18px 20px 0; list-style: none; }
        .sidebar .menu li a,
        .sidebar .menu li button {
            display: flex;
            width: 100%;
            height: 56px;
            align-items: center;
            gap: 16px;
            padding: 0 14px 0 30px;
            border: 0;
            border-radius: 0 7px 7px 0;
            background: none;
            color: #fff;
            cursor: pointer;
            font-family: inherit;
            font-size: 17px;
            font-weight: 700;
            text-align: left;
            text-decoration: none;
            transition: background-color .2s;
        }
        .sidebar .menu li a i,
        .sidebar .menu li button i { width: 32px; flex: 0 0 32px; font-size: 30px; text-align: center; }
        .sidebar .menu li a:hover,
        .sidebar .menu li button:hover,
        .sidebar .menu li a.active { background: #22B190; color: #fff; }
        .sidebar-backdrop { display: none; }
        .main-content {
            display: flex;
            min-width: 0;
            height: 100vh;
            flex: 1;
            flex-direction: column;
            overflow-y: auto;
            background-color: #B7B7B7;
        }
        .topbar {
            display: flex;
            height: 93px;
            min-height: 93px;
            flex: 0 0 93px;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            border-bottom: 1px solid #bcbcbc;
            background-color: #B7B7B7;
        }
        .topbar .date { color: #111; font-size: 20px; font-weight: 700; }
        .topbar-actions { display: flex; align-items: center; gap: 17px; }
        .topbar .notification-icon { color: #111; font-size: 22px; }
        .topbar-profile-avatar {
            display: flex;
            width: 42px;
            height: 42px;
            align-items: center;
            justify-content: center;
            border: 2px solid #005C4B;
            border-radius: 50%;
            color: #005C4B;
            font-size: 23px;
        }
        .topbar-account { display: flex; min-width: 0; flex-direction: column; line-height: 1.2; }
        .topbar-account strong { color: #111; font-size: 17px; font-weight: 700; }
        .topbar-account small { margin-top: 3px; color: #111; font-size: 12px; font-weight: 600; }
        .topbar-chevron { margin-left: 5px; color: #111; font-size: 18px; }
        .content-area { width: 100%; flex: 1; padding: 30px; }
        .modal-content { border: 2px solid #005C4B; border-radius: 15px; }
        .modal-header { justify-content: center; border-bottom: none; }
        .modal-footer { justify-content: center; gap: 10px; border-top: none; }
        .btn-tidak { padding: 8px 30px; border: none; border-radius: 8px; background-color: #fce4c4; color: #333; font-weight: 600; }
        .btn-ya { padding: 8px 30px; border: none; border-radius: 8px; background-color: #2563eb; color: white; font-weight: 600; }
        #logoutModal .modal-dialog { width: calc(100% - 32px); max-width: 404px; }
        #logoutModal .modal-content {
            overflow: hidden;
            border: 4px solid #005C4B;
            border-radius: 20px;
            box-shadow: 0 4px 8px rgba(0, 92, 75, .2);
        }
        #logoutModal .modal-body { padding: 36px 24px; }
        #logoutModal .modal-body h5 { margin-bottom: 30px !important; font-size: 17px; font-weight: 700; }
        #logoutModal .logout-actions { display: flex; justify-content: center; gap: 38px; }
        #logoutModal .logout-actions form { margin: 0; }
        #logoutModal .btn-tidak,
        #logoutModal .btn-ya {
            width: 90px;
            height: 50px;
            padding: 0;
            border: 0;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 700;
        }
        #logoutModal .btn-tidak { background: #FFD83D; color: #111; }
        #logoutModal .btn-ya { background: #0866E8; color: #fff; }
        #logoutModal .btn-tidak:hover { background: #f2ca2f; }
        #logoutModal .btn-ya:hover { background: #0758c9; }
        .modal-backdrop.logout-modal-backdrop { opacity: .35; backdrop-filter: blur(4px); }

        @media (max-width: 767.98px) {
            .sidebar {
                position: fixed;
                top: 0;
                bottom: 0;
                left: 0;
                width: min(287px, 82vw);
                flex-basis: min(287px, 82vw);
                transform: translateX(-100%);
                transition: transform .25s ease;
            }
            .sidebar-toggle:checked ~ .admin-layout .sidebar { transform: translateX(0); }
            .sidebar-backdrop {
                position: fixed;
                z-index: 999;
                inset: 0;
                background: rgba(0, 0, 0, .35);
            }
            .sidebar-toggle:checked ~ .admin-layout .sidebar-backdrop { display: block; }
            .mobile-sidebar-toggle-button {
                position: fixed;
                z-index: 900;
                top: 12px;
                left: 12px;
                display: flex;
                width: 40px;
                height: 40px;
                align-items: center;
                justify-content: center;
                border-radius: 8px;
                background: #005C4B;
                box-shadow: 0 2px 8px rgba(0, 0, 0, .2);
                color: #fff;
                cursor: pointer;
            }
            .topbar { height: 68px; min-height: 68px; flex-basis: 68px; padding: 0 18px 0 64px; }
            .topbar .date { font-size: 14px; line-height: 1.35; }
            .topbar .notification-icon { font-size: 19px; }
            .topbar-actions { gap: 10px; }
            .topbar-profile-avatar { width: 34px; height: 34px; font-size: 18px; }
            .topbar-account strong { font-size: 13px; }
            .topbar-account small,
            .topbar-chevron { display: none; }
            .content-area { padding: 20px 16px; }
        }
        @media (max-width: 380px) {
            .topbar-account { display: none; }
        }
    </style>
</head>
<body>

    @php
        $activeAdminMenu = match (true) {
            request()->is('admin/dashboard') => 'dashboard',
            request()->is('admin/user*') => 'user',
            request()->is('admin/mata-pelajaran*') => 'mata-pelajaran',
            request()->is('admin/kelas*', 'admin/ruangan*') => 'kelas',
            request()->is('admin/jadwal*') => 'jadwal',
            request()->is('admin/laporan*', 'admin/absensi-santri*', 'admin/absensi-guru*', 'admin/nilai*') => 'laporan',
            default => '',
        };
    @endphp

    <input type="checkbox" id="adminSidebarToggle" class="sidebar-toggle" aria-label="Buka menu">
    <label for="adminSidebarToggle" class="mobile-sidebar-toggle-button" aria-label="Buka menu">
        <i class="fa-solid fa-bars"></i>
    </label>
    <div class="admin-layout">
        <aside class="sidebar">
            <label for="adminSidebarToggle" class="sidebar-toggle-button" aria-label="Buka menu">
                <i class="fa-solid fa-bars"></i>
            </label>
            <div class="brand"><i class="fa-solid fa-mosque"></i> TQA Darussalam</div>
            <div class="sidebar-account">
                <span class="account-avatar"><i class="fa-regular fa-user"></i></span>
                <span>
                    <strong>{{ Auth::user()->name }}</strong>
                    <small>{{ Auth::user()->email }}</small>
                </span>
            </div>
            <ul class="menu">
                <li><a href="{{ url('/admin/dashboard') }}" class="{{ $activeAdminMenu === 'dashboard' ? 'active' : '' }}"><i class="fa-solid fa-border-all"></i> Dashboard</a></li>
                <li><a href="{{ url('/admin/user') }}" class="{{ $activeAdminMenu === 'user' ? 'active' : '' }}"><i class="fa-solid fa-users"></i> Kelola User</a></li>
                <li><a href="{{ url('/admin/mata-pelajaran') }}" class="{{ $activeAdminMenu === 'mata-pelajaran' ? 'active' : '' }}"><i class="fa-solid fa-book"></i> Mata Pelajaran</a></li>
                <li><a href="{{ url('/admin/kelas') }}" class="{{ $activeAdminMenu === 'kelas' ? 'active' : '' }}"><i class="fa-solid fa-door-open"></i> Kelola Kelas</a></li>
                <li><a href="{{ url('/admin/jadwal') }}" class="{{ $activeAdminMenu === 'jadwal' ? 'active' : '' }}"><i class="fa-regular fa-calendar-check"></i> Kelola Jadwal</a></li>
                <li><a href="{{ url('/admin/laporan') }}" class="{{ $activeAdminMenu === 'laporan' ? 'active' : '' }}"><i class="fa-solid fa-chart-simple"></i> Laporan</a></li>
                <li>
                    <button type="button" data-bs-toggle="modal" data-bs-target="#logoutModal">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i> Logout
                    </button>
                </li>
            </ul>
        </aside>
        <label for="adminSidebarToggle" class="sidebar-backdrop" aria-hidden="true"></label>

        <main class="main-content">
            <header class="topbar">
                <div class="date">{{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y') }}</div>
                <div class="topbar-actions">
                    <i class="fa-regular fa-bell notification-icon" aria-label="Notifikasi"></i>
                                        <div class="dropdown">
                        <button type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Menu akun" style="display:flex; align-items:center; gap:17px; padding:0; border:0; background:transparent; text-align:left; cursor:pointer;">
                            <span class="topbar-profile-avatar" aria-hidden="true"><i class="fa-solid fa-user"></i></span>
                            <span class="topbar-account">
                                <strong>{{ Auth::user()->name }}</strong>
                                <small>{{ Auth::user()->email }}</small>
                            </span>
                            <i class="fa-solid fa-chevron-down topbar-chevron" aria-hidden="true"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <button type="button" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#logoutModal">Logout</button>
                            </li>
                        </ul>
                    </div>
                </div>
            </header>
            <section class="content-area">
            @if (session('akses_ditolak'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('akses_ditolak') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @yield('content')
            </section>
        </main>
    </div>

    <!-- MODAL KONFIRMASI LOGOUT -->
    <div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body text-center">
                    <h5 id="logoutModalTitle" class="fw-bold mb-4">Apakah Anda Yakin ingin Keluar ?</h5>
                    <div class="logout-actions">
                        <button type="button" class="btn-tidak" data-bs-dismiss="modal">Tidak</button>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn-ya">Ya</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS (PENTING) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (() => {
            const logoutModal = document.getElementById('logoutModal');

            logoutModal.addEventListener('shown.bs.modal', () => {
                document.querySelectorAll('.modal-backdrop').forEach((backdrop) => {
                    backdrop.classList.add('logout-modal-backdrop');
                });
            });

            logoutModal.addEventListener('hidden.bs.modal', () => {
                document.querySelectorAll('.modal-backdrop.logout-modal-backdrop').forEach((backdrop) => {
                    backdrop.classList.remove('logout-modal-backdrop');
                });
            });
        })();
    </script>
    
    @include('partials.bfcache-reload')

    <!-- Stack untuk Script Tambahan per Halaman -->
    @stack('scripts')
</body>
</html>