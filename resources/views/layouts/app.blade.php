<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMAK TQA Darussalam</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Flatpickr CSS & JS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>

    <style>
        :root {
            --font-family-base: 'Poppins', sans-serif;
            --font-weight-semibold: 600;
            --u-figma: clamp(0.65px, 0.06944vw, 1.25px);
        }
        * { box-sizing: border-box; }
        html, body { width: 100%; min-height: 100%; margin: 0; }
        body {
            overflow: hidden;
            background: #FFFFFF;
            font-family: var(--font-family-base);
        }
        .admin-layout { display: flex; width: 100%; height: 100vh; min-height: 100vh; }

        /* ==================== SIDEBAR ==================== */
        .sidebar {
            position: sticky;
            top: 0;
            z-index: 1000;
            display: flex;
            width: 360px;
            height: 100vh;
            min-height: 100vh;
            flex: 0 0 360px;
            flex-direction: column;
            overflow-y: auto;
            overflow-x: hidden;
            background-color: #005c4b;
            color: #FFFFFF;
        }
        .sidebar-toggle-button {
            position: absolute;
            top: 35px;
            left: 25px;
            display: flex;
            width: 46px;
            height: 46px;
            align-items: center;
            justify-content: center;
            padding: 0;
            border: 0;
            border-radius: 8px;
            background: transparent;
            color: #FFFFFF;
            cursor: pointer;
        }
        .sidebar-toggle-button:hover { background: rgba(255, 255, 255, .12); }
        .sidebar-toggle-button img {
            display: block;
            width: 46px;
            height: 46px;
            object-fit: contain;
        }
        .sidebar .brand {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 85px 20px 0;
            color: #FFFFFF;
            text-align: center;
        }
        .sidebar .brand-logo {
            display: flex;
            width: 61px;
            height: 61px;
            flex: 0 0 61px;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            padding: 8px;
            border-radius: 50%;
            background: #FFFFFF;
        }
        .sidebar .brand-logo img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        .sidebar .brand-name {
            color: #FFFFFF;
            font-size: 24px;
            font-weight: 600;
            line-height: 1.3;
            white-space: nowrap;
        }
        .sidebar-account {
            display: flex;
            align-items: center;
            gap: 17px;
            margin-top: 30px;
            padding: 0 25px;
            color: #FFFFFF;
            min-width: 0;
            flex-shrink: 0;
        }
        .sidebar-account .account-avatar {
            display: flex;
            width: 60px;
            height: 60px;
            flex: 0 0 60px;
            align-items: center;
            justify-content: center;
        }
        .sidebar-account .account-avatar img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        .sidebar-account .account-meta {
            display: block;
            min-width: 0;
            overflow: hidden;
        }
        .sidebar-account strong,
        .sidebar-account small {
            display: block;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .sidebar-account strong {
            color: #FFFFFF;
            font-size: 24px;
            font-weight: 600;
            line-height: 1.3;
        }
        .sidebar-account small {
            margin-top: 4px;
            color: #FFFFFF;
            font-size: 18px;
            font-weight: 500;
            line-height: 1.35;
        }
        .sidebar .menu {
            display: flex;
            flex-direction: column;
            gap: 4px;
            margin: 28px 0 0;
            padding: 0 0 24px;
            list-style: none;
        }
        .sidebar .menu li { width: 100%; }
        .sidebar .menu li a,
        .sidebar .menu li button {
            display: grid;
            grid-template-columns: 40px minmax(0, 1fr);
            column-gap: 29px;
            align-items: center;
            width: calc(100% - 23px);
            height: 70px;
            padding: 0 14px 0 40px;
            border: 0;
            border-radius: 0 5px 5px 0;
            background: transparent;
            color: #FFFFFF;
            cursor: pointer;
            font-family: inherit;
            font-size: 20px;
            font-weight: 600;
            line-height: 1.2;
            text-align: left;
            text-decoration: none;
            transition: background-color .2s;
        }
        .sidebar .menu li a:hover,
        .sidebar .menu li button:hover,
        .sidebar .menu li a.active {
            background-color: #22b494;
            color: #FFFFFF;
        }
        .sidebar .menu .menu-icon {
            display: block;
            width: 40px;
            height: 40px;
            max-width: 40px;
            max-height: 40px;
            object-fit: contain;
            justify-self: center;
        }
        .sidebar-backdrop { display: none; }

        /* ==================== TOPBAR & KONTEN ==================== */
        .main-content {
            display: flex;
            min-width: 0;
            height: 100vh;
            flex: 1;
            flex-direction: column;
            overflow: hidden;
            background-color: #FFFFFF;
        }
        .topbar {
            display: flex;
            height: 115px;
            min-height: 115px;
            flex: 0 0 115px;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            padding: 0 34px;
            border-bottom: 2px solid #c8c8c8;
            background-color: rgba(244, 244, 244, .75);
        }
        .topbar-left {
            display: flex;
            align-items: center;
            gap: 16px;
            min-width: 0;
        }
        .topbar .date {
            color: #000000;
            font-size: 22px;
            font-weight: 600;
            line-height: 1.3;
            white-space: nowrap;
        }
        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 24px;
            min-width: 0;
        }
        .mobile-sidebar-toggle-button {
            display: none;
            width: 42px;
            height: 42px;
            flex: 0 0 42px;
            align-items: center;
            justify-content: center;
            padding: 0;
            border: 0;
            border-radius: 10px;
            background: #005c4b;
            cursor: pointer;
        }
        .mobile-sidebar-toggle-button img {
            display: block;
            width: 24px;
            height: 24px;
            object-fit: contain;
        }
        .topbar-profile-avatar {
            display: flex;
            width: 51px;
            height: 51px;
            flex: 0 0 51px;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border: 0;
            border-radius: 50%;
            background: transparent;
        }
        .topbar-profile-avatar img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        .topbar-account {
            display: flex;
            min-width: 0;
            max-width: 260px;
            flex-direction: column;
            line-height: 1.25;
        }
        .topbar-account strong,
        .topbar-account small {
            display: block;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .topbar-account strong {
            color: #000000;
            font-size: 20px;
            font-weight: 700;
            line-height: 1.3;
        }
        .topbar-account small {
            margin-top: 2px;
            color: #000000;
            font-size: 16px;
            font-weight: 500;
            line-height: 1.3;
        }
        .topbar-account-button {
            display: flex;
            align-items: center;
            gap: 24px;
            min-width: 0;
            padding: 0;
            border: 0;
            background: transparent;
            text-align: left;
            cursor: pointer;
        }
        img.topbar-chevron {
            display: block;
            width: 46px;
            height: 23px;
            flex: 0 0 auto;
            margin-left: 0;
            object-fit: contain;
        }
        .content-area {
            width: 100%;
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            overflow-x: hidden;
            padding: 8px 57px 30px;
            background-color: rgba(244, 244, 244, .75);
        }

        /* ==================== MODAL LOGOUT ==================== */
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

        /* ==================== DROPDOWN NOTIFIKASI ==================== */
        .notif-btn {
            position: relative;
            display: flex;
            width: 40px;
            height: 40px;
            align-items: center;
            justify-content: center;
            padding: 0;
            border: 0;
            border-radius: 50%;
            background: transparent;
            color: #111;
            font-size: 22px;
            cursor: pointer;
            transition: background .15s;
        }
        .notif-btn:hover { background: rgba(0,0,0,.06); }
        .notif-btn img {
            display: block;
            width: 40px;
            height: 40px;
            object-fit: contain;
        }
        .notif-badge {
            position: absolute;
            top: 2px;
            right: 2px;
            min-width: 18px;
            height: 18px;
            padding: 0 5px;
            border-radius: 999px;
            background: #dc2626;
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            line-height: 18px;
            text-align: center;
        }
        .notif-menu {
            width: min(360px, 92vw);
            padding: 0;
            border: 1.5px solid #005C4B;
            border-radius: 14px;
            box-shadow: 0 8px 24px rgba(0,0,0,.15);
            overflow: hidden;
        }
        .notif-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 16px;
            background: #005C4B;
            color: #fff;
            font-size: 14px;
            font-weight: 700;
        }
        .notif-clear-btn {
            border: 0;
            background: rgba(255,255,255,.18);
            color: #fff;
            border-radius: 6px;
            padding: 4px 10px;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
        }
        .notif-clear-btn:hover { background: rgba(255,255,255,.3); }
        .notif-list {
            max-height: 320px;
            overflow-y: auto;
            background: #fff;
        }
        .notif-item {
            display: flex;
            gap: 12px;
            padding: 12px 14px;
            border-bottom: 1px solid #eee;
            color: #111;
            text-decoration: none;
            transition: background .15s;
        }
        .notif-item:last-child { border-bottom: 0; }
        .notif-item:hover { background: #f4faf8; }
        .notif-item.is-read { opacity: .5; }
        .notif-icon {
            display: flex;
            width: 36px;
            height: 36px;
            flex: 0 0 36px;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-size: 16px;
        }
        .notif-content { display: flex; flex-direction: column; min-width: 0; }
        .notif-title { font-size: 13px; font-weight: 700; }
        .notif-desc { font-size: 12px; color: #444; margin-top: 2px; line-height: 1.35; }
        .notif-time { font-size: 11px; color: #888; margin-top: 4px; }
        .notif-empty { padding: 24px 16px; text-align: center; font-size: 13px; color: #777; }

        /* ==================== RESPONSIF ==================== */
        @media (max-width: 1279.98px) and (min-width: 1024px) {
            .topbar { padding: 0 20px; gap: 12px; }
            .topbar-left { gap: 10px; }
            .topbar .date { font-size: 16px; }
            .topbar-actions { gap: 12px; }
            .topbar-account-button { gap: 12px; }
            .topbar-profile-avatar { width: 40px; height: 40px; flex-basis: 40px; }
            .topbar-account strong { font-size: 15px; }
            .topbar-account small { font-size: 12px; }
            img.topbar-chevron { width: 26px; height: 13px; }
            .notif-btn,
            .notif-btn img { width: 32px; height: 32px; }
        }
        @media (max-width: 1023.98px) {
            .sidebar {
                position: fixed;
                top: 0;
                bottom: 0;
                left: 0;
                z-index: 1100;
                width: min(360px, 86vw);
                height: 100vh;
                flex-basis: min(360px, 86vw);
                transform: translateX(-100%);
                transition: transform .25s ease;
                box-shadow: 8px 0 24px rgba(0, 0, 0, .18);
            }
            .sidebar.is-open { transform: translateX(0); }
            .sidebar-backdrop {
                position: fixed;
                z-index: 1050;
                inset: 0;
                display: block;
                background: rgba(0, 0, 0, .35);
                opacity: 0;
                visibility: hidden;
                transition: opacity .25s ease, visibility .25s ease;
            }
            .sidebar-backdrop.is-open { opacity: 1; visibility: visible; }
            .mobile-sidebar-toggle-button { display: flex; }
            .main-content { width: 100%; height: 100vh; }
            .topbar {
                height: 80px;
                min-height: 80px;
                flex-basis: 80px;
                padding: 0 18px;
                gap: 12px;
            }
            .topbar .date { font-size: 15px; }
            .topbar-actions { gap: 12px; }
            .topbar-account-button { gap: 12px; }
            .topbar-profile-avatar { width: 42px; height: 42px; flex-basis: 42px; }
            .topbar-account strong { font-size: 14px; }
            .topbar-account small { font-size: 11px; }
            img.topbar-chevron { width: 26px; height: 13px; }
            .notif-btn,
            .notif-btn img { width: 32px; height: 32px; }
            .content-area { padding: 20px 18px 24px; }
        }
        @media (max-width: 640px) {
            .topbar {
                height: 68px;
                min-height: 68px;
                flex-basis: 68px;
                padding: 0 14px;
            }
            .topbar-left { gap: 10px; }
            .topbar .date { font-size: 12.5px; }
            .topbar-account small { display: none; }
            img.topbar-chevron { display: none; }
            .topbar-profile-avatar { width: 36px; height: 36px; flex-basis: 36px; }
            .topbar-account strong { font-size: 13px; }
            .mobile-sidebar-toggle-button { width: 36px; height: 36px; flex-basis: 36px; }
            .mobile-sidebar-toggle-button img { width: 20px; height: 20px; }
        }
        @media (max-width: 420px) {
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

    <div class="admin-layout">
        <aside class="sidebar" id="adminSidebar">
            <button type="button" class="sidebar-toggle-button" id="sidebarToggle" aria-label="Buka atau tutup menu">
                <img src="{{ asset('icons/figma/hamburger.svg') }}" alt="" aria-hidden="true">
            </button>
            <div class="brand">
                <span class="brand-logo">
                    <img src="{{ asset('icons/figma/logo-13-128.png') }}" alt="Logo TQA Darussalam">
                </span>
                <span class="brand-name">TQA Darussalam</span>
            </div>
            <div class="sidebar-account">
                <span class="account-avatar">
                    <img src="{{ asset('icons/figma/avatar-sidebar.svg') }}" alt="" aria-hidden="true">
                </span>
                <span class="account-meta">
                    <strong>{{ Auth::user()->name }}</strong>
                    <small>{{ Auth::user()->email }}</small>
                </span>
            </div>
            <ul class="menu">
                <li><a href="{{ url('/admin/dashboard') }}" class="menu-dashboard {{ $activeAdminMenu === 'dashboard' ? 'active' : '' }}"><img class="menu-icon menu-icon-dashboard" src="{{ asset('icons/figma/dashboard.svg') }}" alt="" aria-hidden="true"> Dashboard</a></li>
                <li><a href="{{ url('/admin/user') }}" class="menu-user {{ $activeAdminMenu === 'user' ? 'active' : '' }}"><img class="menu-icon menu-icon-user" src="{{ asset('icons/figma/kelola-user.svg') }}" alt="" aria-hidden="true"> Kelola User</a></li>
                <li><a href="{{ url('/admin/mata-pelajaran') }}" class="menu-mapel {{ $activeAdminMenu === 'mata-pelajaran' ? 'active' : '' }}"><img class="menu-icon menu-icon-book" src="{{ asset('icons/figma/mata-pelajaran.svg') }}" alt="" aria-hidden="true"> Mata Pelajaran</a></li>
                <li><a href="{{ url('/admin/kelas') }}" class="menu-kelas {{ $activeAdminMenu === 'kelas' ? 'active' : '' }}"><img class="menu-icon menu-icon-kelas" src="{{ asset('icons/figma/kelola-kelas.svg') }}" alt="" aria-hidden="true"> Kelola kelas</a></li>
                <li><a href="{{ url('/admin/jadwal') }}" class="menu-jadwal {{ $activeAdminMenu === 'jadwal' ? 'active' : '' }}"><img class="menu-icon menu-icon-jadwal" src="{{ asset('icons/figma/kelola-jadwal.svg') }}" alt="" aria-hidden="true"> Kelola Jadwal</a></li>
                <li><a href="{{ url('/admin/laporan') }}" class="menu-laporan {{ $activeAdminMenu === 'laporan' ? 'active' : '' }}"><img class="menu-icon menu-icon-laporan" src="{{ asset('icons/figma/laporan.svg') }}" alt="" aria-hidden="true"> Laporan</a></li>
                <li>
                    <button type="button" class="menu-logout" data-bs-toggle="modal" data-bs-target="#logoutModal">
                        <img class="menu-icon menu-icon-logout" src="{{ asset('icons/figma/logout.svg') }}" alt="" aria-hidden="true"> Logout
                    </button>
                </li>
            </ul>
        </aside>
        <div class="sidebar-backdrop" id="sidebarBackdrop" aria-hidden="true"></div>

        <main class="main-content">
            <header class="topbar">
                <div class="topbar-left">
                    <button type="button" class="mobile-sidebar-toggle-button" id="mobileSidebarToggle" aria-label="Buka menu" aria-controls="adminSidebar" aria-expanded="false">
                        <img src="{{ asset('icons/figma/hamburger.svg') }}" alt="" aria-hidden="true">
                    </button>
                    <div class="date">{{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y') }}</div>
                </div>
                <div class="topbar-actions">
                    @php
                        $notifList = [];

                        try {
                            $daftarKelas = \App\Models\Kelas::limit(5)->get();
                            foreach ($daftarKelas as $k) {
                                $jmlJadwal = \App\Models\Jadwal::where('kelas', $k->nama_kelas)->count();
                                $jmlSantri = \App\Models\Santri::where('kelas', $k->nama_kelas)->count();
                                if ($jmlJadwal === 0) {
                                    $notifList[] = [
                                        'id' => 'kelas-jadwal-'.$k->id,
                                        'icon' => 'fa-calendar-plus',
                                        'color' => '#d97706',
                                        'title' => 'Kelas '.$k->nama_kelas.' belum punya jadwal',
                                        'desc' => 'Jumlah santri: '.$jmlSantri.'. Segera atur jadwal kelas ini.',
                                        'url' => url('/admin/jadwal'),
                                        'time' => 'Perlu tindakan',
                                    ];
                                }
                            }
                        } catch (\Throwable $e) {}

                        try {
                            $hariIni = \Carbon\Carbon::now()->locale('id')->translatedFormat('l');
                            $jadwalHariIni = \App\Models\Jadwal::whereRaw('LOWER(hari) = ?', [strtolower($hariIni)])->count();
                            if ($jadwalHariIni > 0) {
                                $notifList[] = [
                                    'id' => 'jadwal-hari-ini-'.date('Y-m-d'),
                                    'icon' => 'fa-calendar-day',
                                    'color' => '#005C4B',
                                    'title' => 'Jadwal Hari Ini ('.$hariIni.')',
                                    'desc' => 'Ada '.$jadwalHariIni.' jadwal aktif hari ini.',
                                    'url' => url('/admin/jadwal'),
                                    'time' => 'Hari ini',
                                ];
                            } else {
                                $notifList[] = [
                                    'id' => 'jadwal-kosong-'.date('Y-m-d'),
                                    'icon' => 'fa-calendar-xmark',
                                    'color' => '#6b7280',
                                    'title' => 'Tidak ada jadwal hari ini',
                                    'desc' => 'Belum ada jadwal yang terdaftar untuk hari '.$hariIni.'.',
                                    'url' => url('/admin/jadwal'),
                                    'time' => 'Hari ini',
                                ];
                            }
                        } catch (\Throwable $e) {}

                        if (session('success')) {
                            $notifList[] = [
                                'id' => 'flash-success-'.md5(session('success')),
                                'icon' => 'fa-circle-check',
                                'color' => '#005C4B',
                                'title' => 'Berhasil',
                                'desc' => session('success'),
                                'url' => '#',
                                'time' => 'Baru saja',
                            ];
                        }
                        if (session('error') || session('akses_ditolak')) {
                            $msgErr = session('error') ?? session('akses_ditolak');
                            $notifList[] = [
                                'id' => 'flash-error-'.md5($msgErr),
                                'icon' => 'fa-circle-exclamation',
                                'color' => '#dc2626',
                                'title' => 'Peringatan',
                                'desc' => $msgErr,
                                'url' => '#',
                                'time' => 'Baru saja',
                            ];
                        }

                        $notifList = array_slice($notifList, 0, 6);
                    @endphp

                    <div class="dropdown notif-dropdown">
                        <button type="button" class="notif-btn" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" aria-label="Notifikasi">
                            <img src="{{ asset('icons/figma/bell.svg') }}" alt="" aria-hidden="true">
                            <span id="notifBadge" class="notif-badge" style="display:none;">0</span>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end notif-menu">
                            <div class="notif-header">
                                <span>Notifikasi</span>
                                <button type="button" id="markAllRead" class="notif-clear-btn">Tandai dibaca</button>
                            </div>
                            <div class="notif-list" id="notifList">
                                @forelse ($notifList as $n)
                                    <a href="{{ $n['url'] }}" class="notif-item" data-notif-id="{{ $n['id'] }}">
                                        <span class="notif-icon" style="background: {{ $n['color'] }}18; color: {{ $n['color'] }};">
                                            <i class="fa-solid {{ $n['icon'] }}"></i>
                                        </span>
                                        <span class="notif-content">
                                            <span class="notif-title">{{ $n['title'] }}</span>
                                            <span class="notif-desc">{{ $n['desc'] }}</span>
                                            <span class="notif-time">{{ $n['time'] }}</span>
                                        </span>
                                    </a>
                                @empty
                                    <div class="notif-empty">Belum ada notifikasi.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <div class="dropdown topbar-account-dropdown">
                        <button type="button" class="topbar-account-button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Menu akun">
                            <span class="topbar-profile-avatar" aria-hidden="true"><img src="{{ asset('icons/figma/avatar-topbar.svg') }}" alt=""></span>
                            <span class="topbar-account">
                                <strong>{{ Auth::user()->name }}</strong>
                                <small>{{ Auth::user()->email }}</small>
                            </span>
                            <img src="{{ asset('icons/figma/chevron-topbar.svg') }}" class="topbar-chevron" alt="" aria-hidden="true">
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (() => {
            const sidebar = document.getElementById('adminSidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            const mobileToggle = document.getElementById('mobileSidebarToggle');
            const sidebarToggle = document.getElementById('sidebarToggle');
            const mobileQuery = window.matchMedia('(max-width: 1023.98px)');

            if (!sidebar || !backdrop || !mobileToggle) {
                return;
            }

            const setSidebarOpen = (open) => {
                const shouldOpen = open && mobileQuery.matches;
                sidebar.classList.toggle('is-open', shouldOpen);
                backdrop.classList.toggle('is-open', shouldOpen);
                mobileToggle.setAttribute('aria-expanded', String(shouldOpen));
            };

            mobileToggle.addEventListener('click', () => {
                setSidebarOpen(!sidebar.classList.contains('is-open'));
            });

            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', () => {
                    setSidebarOpen(false);
                });
            }

            backdrop.addEventListener('click', () => {
                setSidebarOpen(false);
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    setSidebarOpen(false);
                }
            });

            mobileQuery.addEventListener('change', () => {
                setSidebarOpen(false);
            });
        })();
    </script>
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

    <script>
    (() => {
        const STORAGE_KEY = 'tqa_read_notifs_v1';
        const badge = document.getElementById('notifBadge');
        const items = document.querySelectorAll('.notif-item');
        const markAllBtn = document.getElementById('markAllRead');

        function getReadIds() {
            try {
                return JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]');
            } catch (e) {
                return [];
            }
        }

        function saveReadIds(ids) {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(ids));
        }

        function refresh() {
            const readIds = getReadIds();
            let unread = 0;

            items.forEach((el) => {
                const id = el.getAttribute('data-notif-id');
                if (readIds.includes(id)) {
                    el.classList.add('is-read');
                } else {
                    el.classList.remove('is-read');
                    unread++;
                }
            });

            if (unread > 0) {
                badge.textContent = unread > 9 ? '9+' : unread;
                badge.style.display = 'block';
            } else {
                badge.style.display = 'none';
            }
        }

        items.forEach((el) => {
            el.addEventListener('click', () => {
                const id = el.getAttribute('data-notif-id');
                const readIds = getReadIds();
                if (!readIds.includes(id)) {
                    readIds.push(id);
                    saveReadIds(readIds);
                    refresh();
                }
            });
        });

        if (markAllBtn) {
            markAllBtn.addEventListener('click', () => {
                const allIds = Array.from(items).map((el) => el.getAttribute('data-notif-id'));
                const readIds = getReadIds();
                allIds.forEach((id) => {
                    if (id && !readIds.includes(id)) readIds.push(id);
                });
                saveReadIds(readIds);
                refresh();
            });
        }

        refresh();
    })();
    </script>

    @stack('scripts')
</body>
</html>