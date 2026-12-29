@php
    $isScanAbsensi = request()->is('guru/jadwal/*/absensi/*/scan');
    $isGuruDashboard = request()->is('guru/dashboard');
    $isGuruJadwal = request()->is('guru/jadwal');
    $isGuruShell = true;
    $iconDashboard = $isScanAbsensi ? 'fa-table-cells-large' : 'fa-border-all';
    $iconAbsensiGuru = $isScanAbsensi ? 'fa-clipboard-check' : 'fa-user-check';
    $activeGuruMenu = match (true) {
        $isGuruDashboard => 'dashboard',
        request()->is('guru/jadwal*') => 'jadwal',
        request()->is('guru/absensi*') => 'absensi',
        request()->is('guru/nilai*') => 'nilai',
        default => '',
    };

    // Data Notifikasi Guru
    $notifList = [];
    $namaGuru = Auth::user()->name ?? 'Guru';

    try {
        $hariIni = \Carbon\Carbon::now()->locale('id')->translatedFormat('l');
        $jadwalQuery = \App\Models\Jadwal::whereRaw('LOWER(hari) = ?', [strtolower($hariIni)]);

        if (\Illuminate\Support\Facades\Schema::hasColumn('jadwals', 'guru_id')) {
            $jadwalQuery->where(function ($q) use ($namaGuru) {
                $q->where('guru_id', Auth::id())->orWhere('guru', $namaGuru);
            });
        } elseif (\Illuminate\Support\Facades\Schema::hasColumn('jadwals', 'guru')) {
            $jadwalQuery->where('guru', $namaGuru);
        }

        $jadwalGuru = $jadwalQuery->get();

        if ($jadwalGuru->count() > 0) {
            $notifList[] = [
                'id' => 'guru-jadwal-'.$namaGuru.'-'.date('Y-m-d'),
                'icon' => 'fa-calendar-day',
                'color' => '#005C4B',
                'title' => 'Jadwal Mengajar Hari Ini ('.$hariIni.')',
                'desc' => 'Anda memiliki '.$jadwalGuru->count().' jadwal mengajar hari ini.',
                'url' => url('/guru/jadwal'),
                'time' => 'Hari ini',
            ];
        } else {
            $notifList[] = [
                'id' => 'guru-jadwal-kosong-'.$namaGuru.'-'.date('Y-m-d'),
                'icon' => 'fa-calendar-xmark',
                'color' => '#6b7280',
                'title' => 'Tidak ada jadwal mengajar hari ini',
                'desc' => 'Belum ada jadwal untuk Anda pada hari '.$hariIni.'.',
                'url' => url('/guru/jadwal'),
                'time' => 'Hari ini',
            ];
        }
    } catch (\Throwable $e) {}

    if (session('success')) {
        $notifList[] = [
            'id' => 'guru-flash-success-'.md5(session('success')),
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
            'id' => 'guru-flash-error-'.md5($msgErr),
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
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMAK TQA - Guru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --font-family-base: 'Poppins', sans-serif;
            --u-figma: max(0.65px, calc(100vw / 1440));
            --u-layout: 1px;
        }
        @media (min-width: 1024px) {
            :root { --u-layout: var(--u-figma); }
        }
        * { box-sizing: border-box; }
        html, body { width: 100%; min-height: 100%; margin: 0; }
        body {
            font-family: var(--font-family-base);
            background: #f9fafc;
        }

        /* ==================== SIDEBAR ==================== */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            width: calc(358 * var(--u-layout));
            height: 100vh;
            min-height: 100vh;
            flex: 0 0 calc(358 * var(--u-layout));
            background-color: #0c6b53;
            color: #FFFFFF;
            overflow-y: auto;
            overflow-x: hidden;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }
        .sidebar::-webkit-scrollbar { display: none; }

        .sidebar-toggle-button {
            position: absolute;
            top: calc(26 * var(--u-layout));
            left: calc(20 * var(--u-layout));
            display: flex;
            width: calc(54 * var(--u-layout));
            height: calc(54 * var(--u-layout));
            align-items: center;
            justify-content: center;
            padding: 0;
            border: 0;
            border-radius: calc(8 * var(--u-layout));
            background: transparent;
            color: #FFFFFF;
            cursor: pointer;
        }
        .sidebar-toggle-button:hover { background: rgba(255, 255, 255, .12); }
        .sidebar-toggle-button img {
            display: block;
            width: calc(54 * var(--u-layout));
            height: calc(54 * var(--u-layout));
            object-fit: contain;
        }

        .sidebar .brand {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: calc(2 * var(--u-layout));
            padding: calc(106 * var(--u-layout)) calc(20 * var(--u-layout)) 0;
            color: #FFFFFF;
            text-align: center;
        }
        .sidebar .brand-logo {
            position: relative;
            display: flex;
            width: calc(69 * var(--u-layout));
            height: calc(69 * var(--u-layout));
            flex: 0 0 calc(69 * var(--u-layout));
            align-items: center;
            justify-content: center;
        }
        .sidebar .brand-logo::before {
            content: '';
            position: absolute;
            inset: calc(5.75 * var(--u-layout));
            border-radius: 50%;
            background: #FFFFFF;
        }
        /* Figma: hanya lambang (tanpa teks) di dalam lingkaran putih */
        .sidebar .brand-logo { clip-path: circle(calc(29.75 * var(--u-layout)) at 50% 50%); }
        .sidebar .brand-logo img {
            position: absolute;
            z-index: 1;
            display: block;
            left: calc(-11.5 * var(--u-layout));
            top: calc(-2.2 * var(--u-layout));
            width: calc(92 * var(--u-layout));
            height: calc(92 * var(--u-layout));
            max-width: none;
            clip-path: inset(0 0 35% 0);
        }
        .sidebar .brand-name {
            color: #FFFFFF;
            font-size: calc(25 * var(--u-layout));
            font-weight: 600;
            line-height: 1.3;
            white-space: nowrap;
        }

        .sidebar-account {
            display: flex;
            align-items: center;
            gap: calc(17 * var(--u-layout));
            margin-top: calc(38 * var(--u-layout));
            padding: 0 calc(20 * var(--u-layout));
            color: #FFFFFF;
            min-width: 0;
            flex-shrink: 0;
        }
        .sidebar-account .account-avatar {
            display: flex;
            width: calc(60 * var(--u-layout));
            height: calc(60 * var(--u-layout));
            flex: 0 0 calc(60 * var(--u-layout));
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
            font-size: calc(24 * var(--u-layout));
            font-weight: 600;
            line-height: 1.3;
        }
        .sidebar-account small {
            margin-top: calc(4 * var(--u-layout));
            color: #FFFFFF;
            font-size: calc(18 * var(--u-layout));
            font-weight: 500;
            line-height: 1.35;
        }

        .sidebar .menu {
            display: flex;
            flex-direction: column;
            gap: calc(4 * var(--u-layout));
            margin: calc(22 * var(--u-layout)) 0 0;
            padding: 0 0 calc(24 * var(--u-layout));
            list-style: none;
        }
        .sidebar .menu li { width: 100%; }
        .sidebar .menu li a,
        .sidebar .menu li button {
            display: grid;
            grid-template-columns: calc(40 * var(--u-layout)) minmax(0, 1fr);
            column-gap: calc(29 * var(--u-layout));
            align-items: center;
            width: calc(100% - 13 * var(--u-layout));
            height: calc(70 * var(--u-layout));
            padding: 0 calc(14 * var(--u-layout)) 0 calc(40 * var(--u-layout));
            border: 0;
            border-radius: 0 calc(5 * var(--u-layout)) calc(5 * var(--u-layout)) 0;
            background: transparent;
            color: #FFFFFF;
            cursor: pointer;
            font-family: inherit;
            font-size: calc(21 * var(--u-layout));
            font-weight: 600;
            line-height: 1.2;
            text-align: left;
            text-decoration: none;
            transition: background-color .2s;
        }
        .sidebar .menu li a:hover,
        .sidebar .menu li button:hover {
            background-color: #22b494;
            color: #FFFFFF;
        }
        .sidebar .menu li a.active {
            background-color: #2dd4c0;
            color: #FFFFFF;
        }
        .sidebar .menu li button.is-active {
            background-color: #2dd4c0;
            color: #FFFFFF;
        }
        .sidebar .menu li a.active .menu-icon,
        .sidebar .menu li button.is-active .menu-icon {
            filter: brightness(0) invert(1);
        }
        .sidebar .menu .menu-icon {
            display: block;
            width: calc(40 * var(--u-layout));
            height: calc(40 * var(--u-layout));
            max-width: calc(40 * var(--u-layout));
            max-height: calc(40 * var(--u-layout));
            flex: 0 0 calc(40 * var(--u-layout));
            object-fit: contain;
            justify-self: center;
        }

        /* ==================== MAIN CONTENT & TOPBAR ==================== */
        .main-content {
            display: flex;
            min-width: 0;
            height: 100vh;
            flex: 1;
            flex-direction: column;
            overflow: hidden;
            margin-left: calc(358 * var(--u-layout));
            background-color: #f9fafc;
        }
        .topbar {
            display: flex;
            height: calc(117 * var(--u-layout));
            min-height: calc(117 * var(--u-layout));
            flex: 0 0 calc(117 * var(--u-layout));
            align-items: center;
            justify-content: space-between;
            gap: calc(24 * var(--u-layout));
            padding: 0 calc(34 * var(--u-layout));
            border-bottom: calc(2 * var(--u-layout)) solid #dce2e7;
            background-color: #f9fafc;
        }
        .topbar-left {
            display: flex;
            align-items: center;
            gap: calc(16 * var(--u-layout));
            min-width: 0;
        }
        .topbar .date {
            color: #182433;
            font-size: calc(24 * var(--u-layout));
            font-weight: 600;
            line-height: 1.3;
            white-space: nowrap;
        }
        .topbar-actions {
            display: flex;
            align-items: center;
            gap: calc(24 * var(--u-layout));
            min-width: 0;
        }
        .notif-btn {
            position: relative;
            display: flex;
            width: calc(40 * var(--u-layout));
            height: calc(40 * var(--u-layout));
            align-items: center;
            justify-content: center;
            padding: 0;
            border: 0;
            border-radius: 50%;
            background: transparent;
            color: #111;
            font-size: calc(22 * var(--u-layout));
            cursor: pointer;
            transition: background .15s;
        }
        .notif-btn:hover { background: rgba(0,0,0,.06); }
        .notif-btn img {
            display: block;
            width: calc(40 * var(--u-layout));
            height: calc(40 * var(--u-layout));
            object-fit: contain;
        }
        .notif-badge {
            position: absolute;
            top: calc(2 * var(--u-layout));
            right: calc(2 * var(--u-layout));
            min-width: calc(18 * var(--u-layout));
            height: calc(18 * var(--u-layout));
            padding: 0 calc(5 * var(--u-layout));
            border-radius: 999px;
            background: #dc2626;
            color: #fff;
            font-size: calc(11 * var(--u-layout));
            font-weight: 700;
            line-height: calc(18 * var(--u-layout));
            text-align: center;
        }
        .topbar-profile-avatar {
            display: flex;
            width: calc(51 * var(--u-layout));
            height: calc(51 * var(--u-layout));
            flex: 0 0 calc(51 * var(--u-layout));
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
            max-width: calc(260 * var(--u-layout));
            flex-direction: column;
            justify-content: center;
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
            color: #182433;
            font-size: calc(20 * var(--u-layout));
            font-weight: 700;
            line-height: 1.3;
        }
        .topbar-account small {
            margin-top: calc(2 * var(--u-layout));
            color: #182433;
            font-size: calc(16 * var(--u-layout));
            font-weight: 500;
            line-height: 1.3;
        }
        .topbar-account-button {
            display: flex;
            align-items: center;
            gap: calc(24 * var(--u-layout));
            min-width: 0;
            padding: 0;
            border: 0;
            background: transparent;
            text-align: left;
            cursor: pointer;
        }
        img.topbar-chevron {
            display: block;
            width: calc(46 * var(--u-layout));
            height: calc(23 * var(--u-layout));
            flex: 0 0 auto;
            margin-left: 0;
            align-self: center;
            object-fit: contain;
        }

        .content-area {
            width: 100%;
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            overflow-x: hidden;
            padding: calc(8 * var(--u-layout)) calc(57 * var(--u-layout)) calc(30 * var(--u-layout));
            background-color: #f9fafc;
        }

        /* ==================== NOTIFICATION DROPDOWN ==================== */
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

        /* ==================== PROFILE DROPDOWN ==================== */
        .profile-dropdown-menu {
            min-width: 180px;
            padding: 8px 0;
            border: 1.5px solid #005C4B;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0,0,0,.15);
        }
        .profile-dropdown-menu .dropdown-item {
            padding: 10px 16px;
            color: #182433;
            font-weight: 500;
        }
        .profile-dropdown-menu .dropdown-item:hover {
            background: #f4faf8;
            color: #0c6b53;
        }

        /* ==================== LOGOUT MODAL ==================== */
        .modal-content { border: 2px solid #005C4B; border-radius: 15px; }
        .modal-header { justify-content: center; border-bottom: none; }
        .modal-footer { justify-content: center; gap: 10px; border-top: none; }
        .btn-tidak { padding: 8px 30px; border: none; border-radius: 8px; background-color: #fce4c4; color: #333; font-weight: 600; }
        .btn-ya { padding: 8px 30px; border: none; border-radius: 8px; background-color: #2563eb; color: white; font-weight: 600; }
        #logoutModal .modal-dialog { width: calc(100% - 32px); max-width: 454px; }
        #logoutModal .modal-content {
            overflow: hidden;
            min-height: 214px;
            border: 2px solid #0c6b53;
            border-radius: 20px;
            background: #ffffff;
            box-shadow: 0 8px 24px rgba(0, 0, 0, .18);
        }
        #logoutModal .modal-body { padding: 34px 28px; }
        #logoutModal .modal-body h5 {
            margin-bottom: 28px !important;
            color: #182433;
            font-size: 18px;
            font-weight: 700;
        }
        #logoutModal .logout-actions { display: flex; justify-content: center; gap: 36px; }
        #logoutModal .logout-actions form { margin: 0; }
        #logoutModal .btn-tidak,
        #logoutModal .btn-ya {
            width: 102px;
            height: 52px;
            padding: 0;
            border: 0;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 700;
        }
        #logoutModal .btn-tidak { background: #facc16; color: #182433; }
        #logoutModal .btn-ya { background: #1d4ed7; color: #fff; }
        #logoutModal .btn-tidak:hover { background: #f2ca2f; }
        #logoutModal .btn-ya:hover { background: #0758c9; }
        .modal-backdrop.logout-modal-backdrop { opacity: .4; backdrop-filter: blur(4px); }

        /* ==================== RESPONSIVE ==================== */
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
                width: min(358px, 86vw);
                height: 100vh;
                flex-basis: min(358px, 86vw);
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
            .main-content { width: 100%; height: 100vh; margin-left: 0; }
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

        /* ==================== SCAN ABSENSI PAGE OVERRIDES ==================== */
        .scan-absensi-page .sidebar { width: calc(358 * var(--u-layout)); flex-basis: calc(358 * var(--u-layout)); }
        .scan-absensi-page .main-content { margin-left: calc(358 * var(--u-layout)); }
        @media (max-width: 1023.98px) {
            .scan-absensi-page .sidebar { transform: translateX(0); }
            .scan-absensi-page .main-content { margin-left: 0; }
        }
    </style>

    <script>
    (function () {
        function aturUkuran() {
            var lebar = window.outerWidth;
            var root = document.documentElement;
            if (window.innerWidth >= 1024 && lebar >= 1024) {
                root.style.setProperty('--u-figma', (lebar / 1440) + 'px');
            } else {
                root.style.removeProperty('--u-figma');
            }
        }
        aturUkuran();
        window.addEventListener('resize', aturUkuran);
    })();
    </script>
</head>
<body class="{{ $isScanAbsensi ? 'scan-absensi-page' : '' }}">

    @if($isGuruShell || $isScanAbsensi)
        <button type="button" class="sidebar-toggle-button" id="sidebarToggle" aria-label="Buka atau tutup menu">
            <img src="{{ asset('icons/figma/hamburger.svg') }}" alt="" aria-hidden="true">
        </button>
    @endif

    <!-- SIDEBAR GURU -->
    <div class="sidebar" id="guruSidebar">
        <div class="brand">
            <span class="brand-logo">
                <img src="{{ asset('images/logo-tqa.png') }}" alt="Logo TQA Darussalam">
            </span>
            <span class="brand-name">TQA Darussalam</span>
        </div>
        <div class="sidebar-account">
            <div class="account-avatar">
                <img src="{{ asset('icons/figma/avatar-sidebar.svg') }}" alt="" aria-hidden="true">
            </div>
            <div class="account-meta">
                <strong>Guru</strong>
                <small>{{ Auth::user()->email }}</small>
            </div>
        </div>
        <ul class="menu">
            <li>
                <a href="{{ url('/guru/dashboard') }}" class="{{ $activeGuruMenu === 'dashboard' ? 'active' : '' }}">
                    <img src="{{ asset('icons/figma/dashboard.svg') }}" alt="" class="menu-icon" aria-hidden="true">
                    Dashboard
                </a>
            </li>
            <li>
                <a href="{{ url('/guru/jadwal') }}" class="{{ $activeGuruMenu === 'jadwal' ? 'active' : '' }}">
                    <svg class="menu-icon" viewBox="38.88 415.88 41.12 41.12" fill="none" aria-hidden="true"><path d="M66.7812 430.562C70.2871 430.562 73.6493 431.955 76.1283 434.434C78.6073 436.913 80 440.275 80 443.781C80 447.287 78.6073 450.649 76.1283 453.128C73.6493 455.607 70.2871 457 66.7812 457C63.2754 457 59.9132 455.607 57.4342 453.128C54.9552 450.649 53.5625 447.287 53.5625 443.781C53.5625 440.275 54.9552 436.913 57.4342 434.434C59.9132 431.955 63.2754 430.562 66.7812 430.562ZM66.7812 415.875C68.7289 415.875 70.5968 416.649 71.9741 418.026C73.3513 419.403 74.125 421.271 74.125 423.219V429.387C73.1857 428.909 72.2019 428.523 71.1875 428.236V423.219C71.1875 422.05 70.7233 420.929 69.8969 420.103C69.0706 419.277 67.9499 418.812 66.7812 418.812H46.2188C45.0501 418.812 43.9294 419.277 43.1031 420.103C42.2767 420.929 41.8125 422.05 41.8125 423.219V443.781C41.8125 444.95 42.2767 446.071 43.1031 446.897C43.9294 447.723 45.0501 448.188 46.2188 448.188H51.236C51.5278 449.214 51.9136 450.193 52.3934 451.125H46.2188C44.2711 451.125 42.4032 450.351 41.0259 448.974C39.6487 447.597 38.875 445.729 38.875 443.781V423.219C38.875 421.271 39.6487 419.403 41.0259 418.026C42.4032 416.649 44.2711 415.875 46.2188 415.875H66.7812ZM66.7812 436.438C66.3917 436.438 66.0181 436.592 65.7427 436.868C65.4672 437.143 65.3125 437.517 65.3125 437.906V443.781C65.3125 444.171 65.4672 444.544 65.7427 444.82C66.0181 445.095 66.3917 445.25 66.7812 445.25H71.1875C71.577 445.25 71.9506 445.095 72.2261 444.82C72.5015 444.544 72.6562 444.171 72.6562 443.781C72.6562 443.392 72.5015 443.018 72.2261 442.743C71.9506 442.467 71.577 442.312 71.1875 442.312H68.25V437.906C68.25 437.517 68.0953 437.143 67.8198 436.868C67.5444 436.592 67.1708 436.438 66.7812 436.438ZM51.236 439.375C50.9645 440.335 50.7826 441.319 50.6926 442.312H49.1562C48.7667 442.312 48.3931 442.158 48.1177 441.882C47.8422 441.607 47.6875 441.233 47.6875 440.844C47.6875 440.454 47.8422 440.081 48.1177 439.805C48.3931 439.53 48.7667 439.375 49.1562 439.375H51.236ZM55.701 432.031C54.7689 432.91 53.9445 433.896 53.2453 434.969H49.1562C48.7667 434.969 48.3931 434.814 48.1177 434.539C47.8422 434.263 47.6875 433.89 47.6875 433.5C47.6875 433.11 47.8422 432.737 48.1177 432.461C48.3931 432.186 48.7667 432.031 49.1562 432.031H55.701ZM63.8438 424.688C64.2333 424.688 64.6069 424.842 64.8823 425.118C65.1578 425.393 65.3125 425.767 65.3125 426.156C65.3125 426.546 65.1578 426.919 64.8823 427.195C64.6069 427.47 64.2333 427.625 63.8438 427.625H49.1562C48.7667 427.625 48.3931 427.47 48.1177 427.195C47.8422 426.919 47.6875 426.546 47.6875 426.156C47.6875 425.767 47.8422 425.393 48.1177 425.118C48.3931 424.842 48.7667 424.688 49.1562 424.688H63.8438Z" fill="white"/></svg>
                    Jadwal Mengajar
                </a>
            </li>
            <li>
                <a href="{{ url('/guru/absensi') }}" class="{{ $activeGuruMenu === 'absensi' ? 'active' : '' }}">
                    <svg class="menu-icon" viewBox="41.00 485.00 40.00 40.00" fill="none" aria-hidden="true"><path d="M48.5 485C46.5109 485 44.6032 485.79 43.1967 487.197C41.7902 488.603 41 490.511 41 492.5V512.5C41 514.489 41.7902 516.397 43.1967 517.803C44.6032 519.21 46.5109 520 48.5 520H61.095C61.0285 519.587 60.9967 519.169 61 518.75C61 518.322 61.0417 517.905 61.125 517.5H48.5C47.1739 517.5 45.9021 516.973 44.9645 516.036C44.0268 515.098 43.5 513.826 43.5 512.5V492.5C43.5 491.174 44.0268 489.902 44.9645 488.964C45.9021 488.027 47.1739 487.5 48.5 487.5H68.5C69.8261 487.5 71.0979 488.027 72.0355 488.964C72.9732 489.902 73.5 491.174 73.5 492.5V500.103C74.3975 500.253 75.24 500.565 76 501.003V492.5C76 490.511 75.2098 488.603 73.8033 487.197C72.3968 485.79 70.4891 485 68.5 485H48.5ZM68.135 497.135C68.3697 496.9 68.5016 496.582 68.5016 496.25C68.5016 495.918 68.3697 495.6 68.135 495.365C67.9003 495.13 67.5819 494.998 67.25 494.998C66.9181 494.998 66.5997 495.13 66.365 495.365L54.75 506.983L50.635 502.865C50.4003 502.63 50.0819 502.498 49.75 502.498C49.4181 502.498 49.0997 502.63 48.865 502.865C48.6303 503.1 48.4984 503.418 48.4984 503.75C48.4984 504.082 48.6303 504.4 48.865 504.635L53.865 509.635C53.9811 509.751 54.1191 509.844 54.2709 509.907C54.4228 509.97 54.5856 510.002 54.75 510.002C54.9144 510.002 55.0772 509.97 55.2291 509.907C55.3809 509.844 55.5189 509.751 55.635 509.635L68.135 497.135ZM77.25 507.5C77.25 508.826 76.7232 510.098 75.7855 511.036C74.8479 511.973 73.5761 512.5 72.25 512.5C70.9239 512.5 69.6521 511.973 68.7145 511.036C67.7768 510.098 67.25 508.826 67.25 507.5C67.25 506.174 67.7768 504.902 68.7145 503.964C69.6521 503.027 70.9239 502.5 72.25 502.5C73.5761 502.5 74.8479 503.027 75.7855 503.964C76.7232 504.902 77.25 506.174 77.25 507.5ZM81 518.75C81 521.862 78.5 525 72.25 525C66 525 63.5 521.875 63.5 518.75C63.5 517.755 63.8951 516.802 64.5983 516.098C65.3016 515.395 66.2554 515 67.25 515H77.25C78.2446 515 79.1984 515.395 79.9016 516.098C80.6049 516.802 81 517.755 81 518.75Z" fill="white"/></svg>
                    Absensi Guru
                </a>
            </li>
            <li>
                <a href="{{ url('/guru/nilai') }}" class="{{ $activeGuruMenu === 'nilai' ? 'active' : '' }}">
                    <svg class="menu-icon" viewBox="38.50 560.50 40.00 40.00" fill="none" aria-hidden="true"><path d="M50.0625 583.312H61.3125V586.125H50.0625V583.312ZM50.0625 576.281H66.9375V579.094H50.0625V576.281ZM50.0625 590.344H57.0938V593.156H50.0625V590.344Z" fill="white"/><path d="M71.1562 565.031H66.9375V563.625C66.9375 562.879 66.6412 562.164 66.1137 561.636C65.5863 561.109 64.8709 560.812 64.125 560.812H52.875C52.1291 560.812 51.4137 561.109 50.8863 561.636C50.3588 562.164 50.0625 562.879 50.0625 563.625V565.031H45.8438C45.0978 565.031 44.3825 565.328 43.855 565.855C43.3276 566.382 43.0312 567.098 43.0312 567.844V597.375C43.0312 598.121 43.3276 598.836 43.855 599.364C44.3825 599.891 45.0978 600.188 45.8438 600.188H71.1562C71.9022 600.188 72.6175 599.891 73.145 599.364C73.6724 598.836 73.9688 598.121 73.9688 597.375V567.844C73.9688 567.098 73.6724 566.382 73.145 565.855C72.6175 565.328 71.9022 565.031 71.1562 565.031ZM52.875 563.625H64.125V569.25H52.875V563.625ZM71.1562 597.375H45.8438V567.844H50.0625V572.062H66.9375V567.844H71.1562V597.375Z" fill="white"/></svg>
                    Kelola Nilai
                </a>
            </li>
            <li>
                <button type="button" data-bs-toggle="modal" data-bs-target="#logoutModal">
                    <img src="{{ asset('icons/figma/logout.svg') }}" alt="" class="menu-icon" aria-hidden="true">
                    Logout
                </button>
            </li>
        </ul>
    </div>

    <!-- SIDEBAR BACKDROP (mobile) -->
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <!-- KONTEN UTAMA -->
    <div class="main-content">
        <div class="topbar">
            <div class="topbar-left">
                <div class="date fw-bold">{{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</div>
            </div>
            <div class="topbar-actions">
                @if($isGuruShell)
                    <div class="dropdown">
                        <button type="button" class="notif-btn" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" aria-label="Notifikasi">
                            <img src="{{ asset('icons/figma/bell.svg') }}" alt="" aria-hidden="true" style="filter: invert(27%) sepia(11%) saturate(477%) hue-rotate(158deg) brightness(95%) contrast(88%);">
                            <span id="guruNotifBadge" class="notif-badge" style="display:none;">0</span>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end notif-menu">
                            <div class="notif-header">
                                <span>Notifikasi Guru</span>
                                <button type="button" id="guruMarkAllRead" class="notif-clear-btn">Tandai dibaca</button>
                            </div>
                            <div class="notif-list">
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
                    <div class="dropdown">
                        <button class="topbar-account-button" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="topbar-profile-avatar">
                                <img src="{{ asset('icons/figma/avatar-topbar.svg') }}" alt="" aria-hidden="true">
                            </span>
                            <span class="topbar-account">
                                <strong>{{ Auth::user()->name }}</strong>
                                <small>{{ Auth::user()->email }}</small>
                            </span>
                            <img src="{{ asset('icons/figma/chevron-topbar.svg') }}" alt="" class="topbar-chevron" aria-hidden="true">
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end profile-dropdown-menu">
                            <li>
                                <button type="button" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#logoutModal">Logout</button>
                            </li>
                        </ul>
                    </div>
                @elseif($isScanAbsensi)
                    <div class="user-actions"><i class="fa-regular fa-bell"></i> <span class="fw-bold ms-2">{{ Auth::user()->name }}</span></div>
                @endif
            </div>
        </div>
        <div class="content-area">
            @if (session('akses_ditolak'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('akses_ditolak') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @yield('content')
        </div>
    </div>

    <!-- MODAL KONFIRMASI LOGOUT -->
    <div class="modal fade" id="logoutModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body text-center">
                    <h5 class="fw-bold mb-4">Apakah Anda Yakin ingin Keluar ?</h5>
                    <div class="logout-actions d-flex justify-content-center">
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
        (function () {
            const toggle = document.getElementById('sidebarToggle');
            const sidebar = document.getElementById('guruSidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            if (toggle && sidebar) {
                toggle.addEventListener('click', function () {
                    sidebar.classList.toggle('is-open');
                    if (backdrop) backdrop.classList.toggle('is-open');
                });
            }
            if (backdrop) {
                backdrop.addEventListener('click', function () {
                    sidebar.classList.remove('is-open');
                    backdrop.classList.remove('is-open');
                });
            }
        })();
    </script>

    <script>
        (() => {
            const logoutModal = document.getElementById('logoutModal');
            const logoutTrigger = document.querySelector('.sidebar .menu button[data-bs-target="#logoutModal"]');
            if (!logoutModal) return;

            logoutModal.addEventListener('show.bs.modal', () => {
                if (logoutTrigger) logoutTrigger.classList.add('is-active');
            });

            logoutModal.addEventListener('shown.bs.modal', () => {
                document.querySelectorAll('.modal-backdrop').forEach((backdrop) => {
                    backdrop.classList.add('logout-modal-backdrop');
                });
            });

            logoutModal.addEventListener('hidden.bs.modal', () => {
                document.querySelectorAll('.modal-backdrop.logout-modal-backdrop').forEach((backdrop) => {
                    backdrop.classList.remove('logout-modal-backdrop');
                });
                if (logoutTrigger) logoutTrigger.classList.remove('is-active');
            });
        })();
    </script>

    <script>
    (() => {
        const STORAGE_KEY = 'tqa_guru_read_notifs_v1';
        const badge = document.getElementById('guruNotifBadge');
        const items = document.querySelectorAll('.notif-item');
        const markAllBtn = document.getElementById('guruMarkAllRead');
        if (!badge) return;

        function getReadIds() {
            try { return JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]'); }
            catch (e) { return []; }
        }
        function saveReadIds(ids) {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(ids));
        }
        function refresh() {
            const readIds = getReadIds();
            let unread = 0;
            items.forEach((el) => {
                const id = el.getAttribute('data-notif-id');
                if (readIds.includes(id)) el.classList.add('is-read');
                else { el.classList.remove('is-read'); unread++; }
            });
            badge.textContent = unread > 9 ? '9+' : unread;
            badge.style.display = unread > 0 ? 'block' : 'none';
        }

        items.forEach((el) => el.addEventListener('click', () => {
            const id = el.getAttribute('data-notif-id');
            const readIds = getReadIds();
            if (!readIds.includes(id)) {
                readIds.push(id);
                saveReadIds(readIds);
                refresh();
            }
        }));

        if (markAllBtn) markAllBtn.addEventListener('click', () => {
            const readIds = getReadIds();
            items.forEach((el) => {
                const id = el.getAttribute('data-notif-id');
                if (id && !readIds.includes(id)) readIds.push(id);
            });
            saveReadIds(readIds);
            refresh();
        });

        refresh();
    })();
    </script>

    @include('partials.bfcache-reload')

    @stack('scripts')
</body>
</html>