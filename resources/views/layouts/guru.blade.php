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
        body { font-family: 'Poppins', sans-serif; background-color: #f5f7f6; margin: 0; overflow-x: hidden; }
        .sidebar { width: 260px; height: 100vh; background-color: #005C4B; color: white; position: fixed; top: 0; left: 0; display: flex; flex-direction: column; z-index: 1000; }
        .sidebar .brand { padding: 20px; display: flex; align-items: center; gap: 15px; font-weight: 600; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar .brand img { width: 32px; height: 32px; object-fit: contain; }
        .sidebar .menu { list-style: none; padding: 0; margin-top: 10px; }
        .sidebar .menu li a, .sidebar .menu li button { display: flex; align-items: center; gap: 15px; padding: 15px 20px; color: white; text-decoration: none; font-weight: 500; transition: 0.3s; background: none; border: none; width: 100%; text-align: left; }
        .sidebar .menu li a:hover, .sidebar .menu li a.active { background-color: #129b74; border-left: 4px solid #fff; }
        .main-content { margin-left: 260px; min-height: 100vh; display: flex; flex-direction: column; }
        .topbar { background-color: #f5f7f6; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e5e7eb; }
        .content-area { padding: 30px; flex: 1; }

        .guru-shell-page { min-height: 100vh; background: #f5f7f6; }
        .guru-shell-page .sidebar { width: 268px; background: #005C4B; }
        .guru-shell-page .sidebar-toggle {
            position: fixed; z-index: 1101; top: 16px; left: 16px; display: flex;
            width: 38px; height: 38px; align-items: center; justify-content: center;
            padding: 0; border: 0; background: transparent; color: #fff; font-size: 25px;
        }
        .guru-shell-page .sidebar .brand {
            gap: 14px; margin-top: 86px; padding: 0 21px; border: 0;
            font-size: 16px; white-space: nowrap;
        }
        .guru-shell-page .sidebar .brand img {
            width: 45px; height: 45px; padding: 4px; border-radius: 50%; background: #fff;
        }
        .guru-shell-page .brand-icon {
            display: flex; width: 45px; height: 45px; flex: 0 0 45px; align-items: center;
            justify-content: center; border-radius: 50%; background: #fff; color: #005C4B; font-size: 24px;
        }
        .guru-shell-page .sidebar-profile {
            display: flex; align-items: center; gap: 10px; margin: 24px 20px 0; padding: 0; color: #fff;
        }
        .guru-shell-page .sidebar-avatar {
            display: flex; width: 46px; height: 46px; flex: 0 0 46px; align-items: center;
            justify-content: center; border: 2px solid #fff; border-radius: 50%; font-size: 23px;
        }
        .guru-shell-page .sidebar-user { min-width: 0; }
        .guru-shell-page .sidebar-name,
        .guru-shell-page .sidebar-email { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .guru-shell-page .sidebar-name { font-size: 16px; font-weight: 700; }
        .guru-shell-page .sidebar-email { font-size: 12px; font-weight: 600; }

        .guru-shell-page .sidebar .menu {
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
        .sidebar .brand-logo img {
            position: relative;
            z-index: 1;
            display: block;
            width: auto;
            height: calc(63 * var(--u-layout));
            max-width: 100%;
            object-fit: contain;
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
            color: #182433;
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
        .guru-shell-page .topbar-avatar {
            display: flex; width: 40px; height: 40px; align-items: center; justify-content: center;
            border: 2px solid #005C4B; border-radius: 50%; color: #005C4B; font-size: 21px;
        }
        .guru-shell-page .topbar-user { display: flex; flex-direction: column; line-height: 1.2; }
        .guru-shell-page .topbar-name { font-size: 16px; font-weight: 700; }
        .guru-shell-page .topbar-email { margin-top: 3px; font-size: 11px; font-weight: 600; }
        .guru-shell-page .topbar-chevron { margin-left: 3px; font-size: 17px; }
        .guru-shell-page .content-area { padding: 30px; }
        .guru-shell-page.sidebar-collapsed .sidebar { transform: translateX(-100%); }
        .guru-shell-page.sidebar-collapsed .main-content { margin-left: 0; }
        .guru-shell-page.sidebar-collapsed .sidebar-toggle { border-radius: 7px; background: #005C4B; }

        @media (max-width: 767.98px) {
            .guru-shell-page .sidebar { transform: translateX(-100%); }
            .guru-shell-page.sidebar-collapsed .sidebar { transform: translateX(0); }
            .guru-shell-page .main-content { margin-left: 0; }
            .guru-shell-page .sidebar-toggle {
                top: 12px; left: 12px; width: 40px; height: 40px;
                border-radius: 7px; background: #005C4B;
            }
            .guru-shell-page .topbar { height: 68px; min-height: 68px; padding: 0 14px 0 64px; }
            .guru-shell-page .topbar .date { font-size: 13px; }
            .guru-shell-page .topbar-actions { gap: 8px; }
            .guru-shell-page .topbar-avatar { width: 34px; height: 34px; font-size: 17px; }
            .guru-shell-page .topbar-name { font-size: 13px; }
            .guru-shell-page .topbar-email,
            .guru-shell-page .topbar-chevron { display: none; }
            .guru-shell-page .content-area { padding: 18px 16px; }
        }
        .guru-jadwal-page .content-area { padding-top: 16px; }

        .modal-content { border-radius: 15px; border: 2px solid #0b6b4f; }
        .modal-header { border-bottom: none; justify-content: center; }
        .modal-footer { border-top: none; justify-content: center; gap: 10px; }
        .btn-tidak { background-color: #fce4c4; color: #333; font-weight: 600; padding: 8px 30px; border-radius: 8px; border: none; }
        .btn-ya { background-color: #2563eb; color: white; font-weight: 600; padding: 8px 30px; border-radius: 8px; border: none; }

        #logoutModal { backdrop-filter: blur(6px); background: rgba(255,255,255,.35); }
        body:has(#logoutModal.show) .modal-backdrop.show { opacity: 0; }
        #logoutModal .modal-content { border: 3px solid #005C4B; border-radius: 18px; box-shadow: 0 4px 0 rgba(34,139,74,.3); }
        #logoutModal .modal-body { padding: 40px 24px 36px !important; }
        #logoutModal h5 { font-size: 1.1rem; margin-bottom: 42px !important; }
        #logoutModal .d-flex { gap: 38px !important; }
        #logoutModal form { margin: 0; }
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

        .guru-notif-btn {
            position: relative; display: flex; width: 38px; height: 38px; align-items: center;
            justify-content: center; padding: 0; border: 0; border-radius: 50%;
            background: transparent; color: #111; font-size: 21px; cursor: pointer;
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
.user-actions .bell-icon {
    width: 24px;
    height: 24px;
    object-fit: contain;
    vertical-align: middle;
}    
</style>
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
                    <img src="{{ asset('icons/figma/calendar-agenda-clock.svg') }}" alt="" class="menu-icon" aria-hidden="true">
                    Jadwal Mengajar
                </a>
            </li>
            <li>
                <a href="{{ url('/guru/absensi') }}" class="{{ $activeGuruMenu === 'absensi' ? 'active' : '' }}">
                    <img src="{{ asset('icons/figma/absensi-icon.svg') }}" alt="" class="menu-icon" aria-hidden="true">
                    Absensi Guru
                </a>
            </li>
            <li>
                <a href="{{ url('/guru/nilai') }}" class="{{ $activeGuruMenu === 'nilai' ? 'active' : '' }}">
                    <img src="{{ asset('icons/figma/laporan.svg') }}" alt="" class="menu-icon" aria-hidden="true">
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
                    <div class="user-actions"><img src="{{ asset('icons/figma/bell.svg') }}" alt="" aria-hidden="true" class="bell-icon"> <span class="fw-bold ms-2">{{ Auth::user()->name }}</span></div>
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