<?php
    $isScanAbsensi = request()->is('guru/jadwal/*/absensi/*/scan');
    $isGuruDashboard = request()->is('guru/dashboard');
    $isGuruJadwal = request()->is('guru/jadwal');
    $isGuruShell = ! $isScanAbsensi;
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
?>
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
            gap: 6px;
            margin: 45px 0 0;
            padding: 0 15px 20px 0;
        }
        .guru-shell-page .sidebar .menu li a,
        .guru-shell-page .sidebar .menu li button {
            min-height: 55px;
            gap: 25px;
            padding: 0 20px 0 29px;
            border: 0;
            border-radius: 0 5px 5px 0;
            font-size: 16px;
        }
        .guru-shell-page .sidebar .menu li a i,
        .guru-shell-page .sidebar .menu li button i {
            width: 23px; text-align: center; font-size: 22px;
        }
        .guru-shell-page .sidebar .menu li a.active {
            border-left: 0;
            background: #22b99a;
            color: #fff;
        }

        .guru-shell-page .main-content { margin-left: 268px; }
        .guru-shell-page .topbar {
            height: 88px; min-height: 88px; align-items: center;
            padding: 0 24px 0 26px; background: #fff; border-bottom-color: #e5e7eb;
        }
        .guru-shell-page .topbar .date { color: #111; font-size: 16px; font-weight: 700; }
        .guru-shell-page .topbar-actions { display: flex; align-items: center; gap: 16px; }
        .guru-shell-page .topbar-bell { color: #111; font-size: 21px; }
        .guru-shell-page .topbar-profile-btn {
            display: flex; align-items: center; gap: 12px; padding: 0; border: 0;
            background: transparent; color: #111; text-align: left;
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
        #logoutModal .btn-ya { min-width: 90px; height: 50px; padding: 0 20px; border-radius: 8px; font-weight: 700; }
        #logoutModal .btn-tidak { background: #fbd43f; color: #111; }
        #logoutModal .btn-ya { background: #005ce6; color: #fff; }
        body:has(#logoutModal.show) .sidebar .menu a.active { background: transparent; }
        body:has(#logoutModal.show) .sidebar .menu button[data-bs-target="#logoutModal"] { background: #22b99a; }

        .guru-notif-btn {
            position: relative; display: flex; width: 38px; height: 38px; align-items: center;
            justify-content: center; padding: 0; border: 0; border-radius: 50%;
            background: transparent; color: #111; font-size: 21px; cursor: pointer;
        }
        .guru-notif-btn:hover { background: rgba(0,0,0,.06); }
        .guru-notif-badge {
            position: absolute; top: 2px; right: 2px; min-width: 18px; height: 18px;
            padding: 0 5px; border-radius: 999px; background: #dc2626; color: #fff;
            font-size: 11px; font-weight: 700; line-height: 18px; text-align: center;
        }
        .guru-notif-menu {
            width: min(350px, 92vw); padding: 0; border: 1.5px solid #005C4B;
            border-radius: 14px; box-shadow: 0 8px 24px rgba(0,0,0,.15);
            overflow: hidden; background: #fff;
        }
        .guru-notif-header {
            display: flex; align-items: center; justify-content: space-between;
            padding: 12px 16px; background: #005C4B; color: #fff;
            font-size: 14px; font-weight: 700;
        }
        .guru-notif-clear {
            border: 0; background: rgba(255,255,255,.18); color: #fff;
            border-radius: 6px; padding: 4px 10px; font-size: 11px; font-weight: 600; cursor: pointer;
        }
        .guru-notif-list { max-height: 320px; overflow-y: auto; }
        .guru-notif-item {
            display: flex; gap: 12px; padding: 12px 14px; border-bottom: 1px solid #eee;
            color: #111; text-decoration: none;
        }
        .guru-notif-item:last-child { border-bottom: 0; }
        .guru-notif-item:hover { background: #f4faf8; }
        .guru-notif-item.is-read { opacity: .5; }
        .guru-notif-icon {
            display: flex; width: 36px; height: 36px; flex: 0 0 36px; align-items: center;
            justify-content: center; border-radius: 50%; font-size: 16px;
        }
        .guru-notif-content { display: flex; flex-direction: column; min-width: 0; }
        .guru-notif-title { font-size: 13px; font-weight: 700; }
        .guru-notif-desc { font-size: 12px; color: #444; margin-top: 2px; line-height: 1.35; }
        .guru-notif-time { font-size: 11px; color: #888; margin-top: 4px; }
    </style>
</head>
<body class="<?php echo e($isScanAbsensi ? 'scan-absensi-page' : 'guru-shell-page'.($isGuruDashboard ? ' guru-dashboard-page' : '').($isGuruJadwal ? ' guru-jadwal-page' : '')); ?>">

    <?php if($isGuruShell || $isScanAbsensi): ?>
        <button type="button" class="sidebar-toggle" id="sidebar-toggle" aria-label="Tampilkan atau sembunyikan menu">
            <i class="fa-solid fa-bars"></i>
        </button>
    <?php endif; ?>

    <!-- SIDEBAR GURU -->
    <div class="sidebar">
        <?php if($isGuruShell): ?>
            <div class="brand">
                <img src="<?php echo e(asset('images/logo-tqa.png')); ?>" alt="Logo TQA">
                <span class="brand-text">TQA Darussalam</span>
            </div>
        <?php else: ?>
            <div class="brand"><img src="<?php echo e(asset('images/logo-tqa.png')); ?>" alt="Logo TQA" style="width: 32px; height: 32px;"> <span class="brand-text">TQA Darussalam</span></div>
        <?php endif; ?>
        <?php if($isGuruShell): ?>
            <div class="sidebar-profile">
                <div class="sidebar-avatar"><i class="fa-regular fa-user"></i></div>
                <div class="sidebar-user">
                    <div class="sidebar-name">Guru</div>
                    <div class="sidebar-email"><?php echo e(Auth::user()->email); ?></div>
                </div>
            </div>
        <?php elseif($isScanAbsensi): ?>
            <div class="sidebar-profile">
                <div class="sidebar-avatar"><i class="fa-solid fa-user"></i></div>
                <div class="sidebar-user">
                    <div class="sidebar-name"><?php echo e(Auth::user()->name); ?></div>
                    <div class="sidebar-email"><?php echo e(Auth::user()->email); ?></div>
                </div>
            </div>
        <?php endif; ?>
        <ul class="menu">
            <li><a href="<?php echo e(url('/guru/dashboard')); ?>" class="<?php echo e($activeGuruMenu === 'dashboard' ? 'active' : ''); ?>"><i class="fa-solid <?php echo e($iconDashboard); ?>"></i> Dashboard</a></li>
            <li><a href="<?php echo e(url('/guru/jadwal')); ?>" class="<?php echo e($activeGuruMenu === 'jadwal' ? 'active' : ''); ?>"><i class="fa-solid fa-calendar-check"></i> Jadwal Mengajar</a></li>
            <li><a href="<?php echo e(url('/guru/absensi')); ?>" class="<?php echo e($activeGuruMenu === 'absensi' ? 'active' : ''); ?>"><i class="fa-solid <?php echo e($iconAbsensiGuru); ?>"></i> Absensi Guru</a></li>
            <li><a href="<?php echo e(url('/guru/nilai')); ?>" class="<?php echo e($activeGuruMenu === 'nilai' ? 'active' : ''); ?>"><i class="fa-solid fa-file-lines"></i> Kelola Nilai</a></li>
            <li>
                <button type="button" data-bs-toggle="modal" data-bs-target="#logoutModal">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i> Logout
                </button>
            </li>
        </ul>
    </div>

    <!-- KONTEN UTAMA -->
    <div class="main-content">
        <div class="topbar">
            <div class="date fw-bold"><?php echo e(\Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM Y')); ?></div>
            <?php if($isScanAbsensi): ?>
                <div class="topbar-actions">
                    <div class="dropdown">
                        <button type="button" class="guru-notif-btn" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" aria-label="Notifikasi">
                            <i class="fa-regular fa-bell"></i>
                            <span id="guruNotifBadge" class="guru-notif-badge" style="display:none;">0</span>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end guru-notif-menu">
                            <div class="guru-notif-header">
                                <span>Notifikasi Guru</span>
                                <button type="button" id="guruMarkAllRead" class="guru-notif-clear">Tandai dibaca</button>
                            </div>
                            <div class="guru-notif-list">
                                <?php $__empty_1 = true; $__currentLoopData = $notifList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <a href="<?php echo e($n['url']); ?>" class="guru-notif-item" data-notif-id="<?php echo e($n['id']); ?>">
                                        <span class="guru-notif-icon" style="background: <?php echo e($n['color']); ?>18; color: <?php echo e($n['color']); ?>;">
                                            <i class="fa-solid <?php echo e($n['icon']); ?>"></i>
                                        </span>
                                        <span class="guru-notif-content">
                                            <span class="guru-notif-title"><?php echo e($n['title']); ?></span>
                                            <span class="guru-notif-desc"><?php echo e($n['desc']); ?></span>
                                            <span class="guru-notif-time"><?php echo e($n['time']); ?></span>
                                        </span>
                                    </a>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <div style="padding:24px 16px;text-align:center;font-size:13px;color:#777;">Belum ada notifikasi.</div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="dropdown">
                        <button class="topbar-profile-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="topbar-avatar"><i class="fa-solid fa-user"></i></span>
                            <span class="topbar-user">
                                <span class="topbar-name"><?php echo e(Auth::user()->name); ?></span>
                                <span class="topbar-email"><?php echo e(Auth::user()->email); ?></span>
                            </span>
                            <i class="fa-solid fa-chevron-down topbar-chevron"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <button type="button" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#logoutModal">Logout</button>
                            </li>
                        </ul>
                    </div>
                </div>
            <?php elseif($isGuruShell): ?>
                <div class="topbar-actions">
                    <div class="dropdown">
                        <button type="button" class="guru-notif-btn" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" aria-label="Notifikasi">
                            <i class="fa-regular fa-bell"></i>
                            <span id="guruNotifBadge" class="guru-notif-badge" style="display:none;">0</span>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end guru-notif-menu">
                            <div class="guru-notif-header">
                                <span>Notifikasi Guru</span>
                                <button type="button" id="guruMarkAllRead" class="guru-notif-clear">Tandai dibaca</button>
                            </div>
                            <div class="guru-notif-list">
                                <?php $__empty_1 = true; $__currentLoopData = $notifList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <a href="<?php echo e($n['url']); ?>" class="guru-notif-item" data-notif-id="<?php echo e($n['id']); ?>">
                                        <span class="guru-notif-icon" style="background: <?php echo e($n['color']); ?>18; color: <?php echo e($n['color']); ?>;">
                                            <i class="fa-solid <?php echo e($n['icon']); ?>"></i>
                                        </span>
                                        <span class="guru-notif-content">
                                            <span class="guru-notif-title"><?php echo e($n['title']); ?></span>
                                            <span class="guru-notif-desc"><?php echo e($n['desc']); ?></span>
                                            <span class="guru-notif-time"><?php echo e($n['time']); ?></span>
                                        </span>
                                    </a>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <div style="padding:24px 16px;text-align:center;font-size:13px;color:#777;">Belum ada notifikasi.</div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="dropdown">
                        <button class="topbar-profile-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="topbar-avatar"><i class="fa-solid fa-user"></i></span>
                            <span class="topbar-user">
                                <span class="topbar-name">Guru</span>
                                <span class="topbar-email"><?php echo e(Auth::user()->email); ?></span>
                            </span>
                            <i class="fa-solid fa-chevron-down topbar-chevron"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <button type="button" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#logoutModal">Logout</button>
                            </li>
                        </ul>
                    </div>
                </div>
            <?php else: ?>
                <div class="user-actions"><i class="fa-regular fa-bell"></i> <span class="fw-bold ms-2"><?php echo e(Auth::user()->name); ?></span></div>
            <?php endif; ?>
        </div>
        <div class="content-area">
            <?php if(session('akses_ditolak')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo e(session('akses_ditolak')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </div>

    <div class="modal fade" id="logoutModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body text-center py-4">
                    <h5 class="fw-bold mb-4">Apakah Anda Yakin ingin Keluar ?</h5>
                    <div class="d-flex justify-content-center gap-3">
                        <button type="button" class="btn-tidak" data-bs-dismiss="modal">Tidak</button>
                        <form action="<?php echo e(route('logout')); ?>" method="POST">
                            <?php echo csrf_field(); ?>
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
            const toggle = document.getElementById('sidebar-toggle');
            if (toggle) {
                toggle.addEventListener('click', function () {
                    document.body.classList.toggle('sidebar-collapsed');
                });
            }
        })();
    </script>

    <script>
    (() => {
        const STORAGE_KEY = 'tqa_guru_read_notifs_v1';
        const badge = document.getElementById('guruNotifBadge');
        const items = document.querySelectorAll('.guru-notif-item');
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

    <?php echo $__env->make('partials.bfcache-reload', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH C:\laragon\www\simak-tqa-mainff\resources\views/layouts/guru.blade.php ENDPATH**/ ?>