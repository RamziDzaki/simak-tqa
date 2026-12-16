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

            --color-sidebar-bg: #005C4B;
            --color-sidebar-text: #FFFFFF;
            --color-sidebar-active: #24B896;
            --color-white-a12: rgba(255, 255, 255, .12);

            --font-size-brand: calc(25 * var(--u-figma));
            --font-size-sidebar-account-name: calc(23 * var(--u-figma));
            --font-size-sidebar-account-email: calc(17 * var(--u-figma));
            --font-size-menu: calc(21 * var(--u-figma));

            --sidebar-width: calc(358 * var(--u-figma));
            --sidebar-toggle-size: calc(54 * var(--u-figma));
            --brand-icon-size: calc(69 * var(--u-figma));
            --brand-image-width: calc(98 * var(--u-figma));
            --brand-image-height: calc(63 * var(--u-figma));
            --account-avatar-width: calc(61 * var(--u-figma));
            --account-avatar-height: calc(55 * var(--u-figma));
            --menu-item-height: calc(71 * var(--u-figma));
        }
        * { box-sizing: border-box; }
        html, body { width: 100%; min-height: 100%; margin: 0; }
        body {
            overflow: hidden;
            background: #FFFFFF;
            font-family: var(--font-family-base);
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
            width: var(--sidebar-width);
            height: 100vh;
            min-height: 100vh;
            flex: 0 0 var(--sidebar-width);
            flex-direction: column;
            overflow-y: auto;
            overflow-x: hidden;
            background-color: var(--color-sidebar-bg);
            color: var(--color-sidebar-text);
        }
        .sidebar-toggle-button {
            display: flex;
            width: var(--sidebar-toggle-size);
            height: var(--sidebar-toggle-size);
            flex: 0 0 var(--sidebar-toggle-size);
            align-items: center;
            justify-content: center;
            margin: calc(26 * var(--u-figma)) 0 0 calc(20 * var(--u-figma));
            border-radius: calc(8 * var(--u-figma));
            color: var(--color-sidebar-text);
            cursor: pointer;
        }
        .sidebar-toggle-button:hover { background: var(--color-white-a12); }
        .sidebar-toggle-button svg,
        .sidebar-toggle-button img {
            display: block;
            width: var(--sidebar-toggle-size);
            height: var(--sidebar-toggle-size);
        }
        .mobile-sidebar-toggle-button { display: none; }
        .sidebar .brand {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: calc(10 * var(--u-figma));
            padding: calc(26 * var(--u-figma)) calc(18 * var(--u-figma)) calc(18 * var(--u-figma));
            color: var(--color-sidebar-text);
            font-size: var(--font-size-brand);
            font-weight: var(--font-weight-semibold);
            text-align: center;
            white-space: nowrap;
        }
        .sidebar .brand-logo {
            position: relative;
            display: block;
            width: var(--brand-icon-size);
            height: var(--brand-icon-size);
            flex: 0 0 var(--brand-icon-size);
            border-radius: 50%;
            background: var(--color-sidebar-text);
        }
        .sidebar .brand-logo-crop {
            position: absolute;
            top: calc(-6 * var(--u-figma));
            left: calc(-14 * var(--u-figma));
            width: var(--brand-image-width);
            height: var(--brand-image-height);
            overflow: hidden;
            pointer-events: none;
        }
        .sidebar .brand-logo-crop img {
            display: block;
            width: 100%;
            height: auto;
        }
        .sidebar-account {
            display: flex;
            align-items: center;
            gap: calc(19 * var(--u-figma));
            margin: 0 calc(16 * var(--u-figma)) calc(10 * var(--u-figma));
            padding: calc(4 * var(--u-figma));
            color: var(--color-sidebar-text);
            overflow: visible;
            min-height: var(--account-avatar-height);
            flex-shrink: 0;
        }
        .sidebar-account .account-avatar {
            display: flex;
            width: var(--account-avatar-width);
            height: var(--account-avatar-height);
            flex: 0 0 var(--account-avatar-width);
            align-items: center;
            justify-content: center;
            overflow: visible;
        }
        .sidebar-account .account-avatar svg,
        .sidebar-account .account-avatar img {
            display: block;
            width: 100%;
            height: 100%;
        }
        .sidebar-account strong,
        .sidebar-account small {
            display: block;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .sidebar-account strong {
            font-size: var(--font-size-sidebar-account-name);
            font-weight: var(--font-weight-semibold);
            line-height: 1.3;
        }
        .sidebar-account small {
            margin-top: calc(4 * var(--u-figma));
            font-size: var(--font-size-sidebar-account-email);
            font-weight: var(--font-weight-semibold);
        }

        /* ==== MENU SIDEBAR: jarak antar item ==== */
        .sidebar .menu {
            display: flex;
            flex-direction: column;
            gap: calc(6 * var(--u-figma));
            margin: calc(13 * var(--u-figma)) 0 0;
            padding: 0 calc(22 * var(--u-figma)) calc(20 * var(--u-figma)) 0;
            list-style: none;
        }
        .sidebar .menu li { width: 100%; }
        .sidebar .menu li a,
        .sidebar .menu li button {
            display: flex;
            width: 100%;
            height: var(--menu-item-height);
            align-items: center;
            gap: calc(28 * var(--u-figma));
            padding: 0 calc(14 * var(--u-figma)) 0 calc(34 * var(--u-figma));
            border: 0;
            border-radius: 0 calc(5 * var(--u-figma)) calc(5 * var(--u-figma)) 0;
            background: none;
            color: var(--color-sidebar-text);
            cursor: pointer;
            font-family: inherit;
            font-size: var(--font-size-menu);
            font-weight: var(--font-weight-semibold);
            text-align: left;
            text-decoration: none;
            transition: background-color .2s;
        }
        .sidebar .menu .menu-dashboard { padding-left: calc(34 * var(--u-figma)); gap: calc(28 * var(--u-figma)); }
        .sidebar .menu .menu-user { padding-left: calc(37 * var(--u-figma)); gap: calc(27 * var(--u-figma)); }
        .sidebar .menu .menu-mapel { padding-left: calc(39 * var(--u-figma)); gap: calc(32 * var(--u-figma)); }
        .sidebar .menu .menu-kelas { padding-left: calc(42 * var(--u-figma)); gap: calc(30 * var(--u-figma)); }
        .sidebar .menu .menu-jadwal { padding-left: calc(43 * var(--u-figma)); gap: calc(29 * var(--u-figma)); }
        .sidebar .menu .menu-laporan { padding-left: calc(51 * var(--u-figma)); gap: calc(28 * var(--u-figma)); }
        .sidebar .menu .menu-logout { padding-left: calc(43 * var(--u-figma)); gap: calc(30 * var(--u-figma)); }
        .sidebar .menu .menu-icon {
            flex: 0 0 auto;
            color: var(--color-sidebar-text);
            line-height: 1;
            text-align: center;
        }
        .sidebar .menu svg.menu-icon,
        .sidebar .menu img.menu-icon { display: block; }
        .sidebar .menu .menu-icon-dashboard {
            width: calc(46 * var(--u-figma));
            height: calc(46 * var(--u-figma));
        }
        .sidebar .menu .menu-icon-user {
            width: calc(46 * var(--u-figma));
            height: calc(35 * var(--u-figma));
        }
        .sidebar .menu .menu-icon-book {
            width: calc(41 * var(--u-figma));
            height: calc(41 * var(--u-figma));
        }
        .sidebar .menu .menu-icon-kelas {
            width: calc(36 * var(--u-figma));
            height: calc(36 * var(--u-figma));
        }
        .sidebar .menu .menu-icon-jadwal {
            width: calc(36 * var(--u-figma));
            height: calc(36 * var(--u-figma));
        }
        .sidebar .menu .menu-icon-laporan {
            width: calc(29 * var(--u-figma));
            height: calc(29 * var(--u-figma));
        }
        .sidebar .menu .menu-icon-logout {
            width: calc(37 * var(--u-figma));
            height: calc(37 * var(--u-figma));
        }
        .sidebar .menu li a:hover,
        .sidebar .menu li button:hover,
        .sidebar .menu li a.active {
            background: var(--color-sidebar-active);
            color: var(--color-sidebar-text);
            border-radius: 0 calc(5 * var(--u-figma)) calc(5 * var(--u-figma)) 0;
        }
        .sidebar-backdrop { display: none; }
        .main-content {
            display: flex;
            min-width: 0;
            height: 100vh;
            flex: 1;
            flex-direction: column;
            overflow-y: auto;
            background-color: rgba(244, 244, 244, 0.58);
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
            background-color: transparent;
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
        .topbar-profile-avatar img {
            display: block;
            width: 100%;
            height: 100%;
        }
        .topbar-account { display: flex; min-width: 0; flex-direction: column; line-height: 1.2; }
        .topbar-account strong { color: #111; font-size: 17px; font-weight: 700; }
        .topbar-account small { margin-top: 3px; color: #111; font-size: 12px; font-weight: 600; }
        .topbar-chevron { margin-left: 5px; color: #111; font-size: 18px; }
        img.topbar-chevron {
            width: 1em;
            height: auto;
        }
        .topbar-account-button {
            display: flex;
            align-items: center;
            gap: 17px;
            padding: 0;
            border: 0;
            background: transparent;
            text-align: left;
            cursor: pointer;
        }
        .content-area { width: 100%; flex: 1; padding: 30px; }
        @media (min-width: 992px) {
            .topbar {
                position: relative;
                display: block;
                height: calc(117 * var(--u-figma));
                min-height: calc(117 * var(--u-figma));
                flex: 0 0 calc(117 * var(--u-figma));
                padding: 0;
                border-bottom: calc(2 * var(--u-figma)) solid #B2B2B2;
                background-color: transparent;
            }
            .topbar .date {
                position: absolute;
                left: calc(35 * var(--u-figma));
                top: calc(47 * var(--u-figma));
                display: flex;
                width: calc(297 * var(--u-figma));
                height: calc(38 * var(--u-figma));
                align-items: center;
                color: #000000;
                font-size: calc(24 * var(--u-figma));
                font-weight: 600;
                line-height: normal;
                white-space: nowrap;
            }
            .topbar-actions {
                position: absolute;
                left: calc(652 * var(--u-figma));
                top: 0;
                display: block;
                width: calc(415 * var(--u-figma));
                height: 100%;
            }
            .topbar .notif-dropdown {
                position: absolute;
                left: 0;
                top: calc(38 * var(--u-figma));
                width: calc(40 * var(--u-figma));
                height: calc(40 * var(--u-figma));
            }
            .topbar .notif-btn {
                width: calc(40 * var(--u-figma));
                height: calc(40 * var(--u-figma));
                color: #000000;
                font-size: calc(34 * var(--u-figma));
            }
            .topbar .notif-btn img {
                display: block;
                width: calc(40 * var(--u-figma));
                height: calc(40 * var(--u-figma));
            }
            .topbar-account-dropdown {
                position: absolute;
                left: calc(74 * var(--u-figma));
                top: 0;
                width: calc(341 * var(--u-figma));
                height: 100%;
            }
            .topbar-account-button {
                position: absolute;
                inset: 0;
                display: block;
                width: 100%;
                height: 100%;
                padding: 0;
                border: 0;
                background: transparent;
                text-align: left;
                cursor: pointer;
            }
            .topbar-profile-avatar {
                position: absolute;
                left: 0;
                top: calc(33 * var(--u-figma));
                display: flex;
                width: calc(49 * var(--u-figma));
                height: calc(48 * var(--u-figma));
                align-items: center;
                justify-content: center;
                border: 0;
                border-radius: 0;
                color: #005C4B;
                font-size: calc(48 * var(--u-figma));
                line-height: 1;
            }
            .topbar-account {
                position: absolute;
                left: calc(68 * var(--u-figma));
                top: calc(26 * var(--u-figma));
                display: flex;
                width: calc(218 * var(--u-figma));
                height: calc(79 * var(--u-figma));
                flex-direction: column;
                line-height: normal;
            }
            .topbar-account strong {
                color: #000000;
                font-size: calc(23 * var(--u-figma));
                font-weight: 600;
                line-height: normal;
            }
            .topbar-account small {
                margin-top: 0;
                color: #000000;
                font-size: calc(17 * var(--u-figma));
                font-weight: 600;
                line-height: normal;
            }
            .topbar-chevron {
                position: absolute;
                left: calc(295 * var(--u-figma));
                top: calc(48 * var(--u-figma));
                display: inline-flex;
                width: calc(46 * var(--u-figma));
                height: calc(23 * var(--u-figma));
                align-items: center;
                justify-content: center;
                margin-left: 0;
                color: #000000;
                font-size: calc(23 * var(--u-figma));
            }
            img.topbar-chevron {
                width: calc(46 * var(--u-figma));
                height: calc(23 * var(--u-figma));
            }
            .content-area {
                padding: calc(8 * var(--u-figma)) calc(30 * var(--u-figma)) calc(30 * var(--u-figma));
            }
        }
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
        /* Dropdown Notifikasi */
        .notif-btn {
            position: relative;
            display: flex;
            width: 38px;
            height: 38px;
            align-items: center;
            justify-content: center;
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
            width: 1em;
            height: 1em;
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
    </style>
</head>
<body>

    <?php
        $activeAdminMenu = match (true) {
            request()->is('admin/dashboard') => 'dashboard',
            request()->is('admin/user*') => 'user',
            request()->is('admin/mata-pelajaran*') => 'mata-pelajaran',
            request()->is('admin/kelas*', 'admin/ruangan*') => 'kelas',
            request()->is('admin/jadwal*') => 'jadwal',
            request()->is('admin/laporan*', 'admin/absensi-santri*', 'admin/absensi-guru*', 'admin/nilai*') => 'laporan',
            default => '',
        };
    ?>

    <input type="checkbox" id="adminSidebarToggle" class="sidebar-toggle" aria-label="Buka menu">
    <label for="adminSidebarToggle" class="mobile-sidebar-toggle-button" aria-label="Buka menu">
        <i class="fa-solid fa-bars"></i>
    </label>
    <div class="admin-layout">
        <aside class="sidebar">
            <label for="adminSidebarToggle" class="sidebar-toggle-button" aria-label="Buka menu">
                <img src="<?php echo e(asset('icons/figma/hamburger.svg')); ?>" alt="" aria-hidden="true">
            </label>
            <div class="brand">
                <span class="brand-logo">
                    <span class="brand-logo-crop">
                        <img src="<?php echo e(asset('images/logo-tqa.png')); ?>" alt="">
                    </span>
                </span>
                <span>TQA Darussalam</span>
            </div>
            <div class="sidebar-account">
                <span class="account-avatar">
                    <img src="<?php echo e(asset('icons/figma/avatar-sidebar.svg')); ?>" alt="" aria-hidden="true">
                </span>
                <span>
                    <strong><?php echo e(Auth::user()->name); ?></strong>
                    <small><?php echo e(Auth::user()->email); ?></small>
                </span>
            </div>
            <ul class="menu">
                <li><a href="<?php echo e(url('/admin/dashboard')); ?>" class="menu-dashboard <?php echo e($activeAdminMenu === 'dashboard' ? 'active' : ''); ?>"><img class="menu-icon menu-icon-dashboard" src="<?php echo e(asset('icons/figma/dashboard.svg')); ?>" alt="" aria-hidden="true"> Dashboard</a></li>
                <li><a href="<?php echo e(url('/admin/user')); ?>" class="menu-user <?php echo e($activeAdminMenu === 'user' ? 'active' : ''); ?>"><img class="menu-icon menu-icon-user" src="<?php echo e(asset('icons/figma/kelola-user.svg')); ?>" alt="" aria-hidden="true"> Kelola User</a></li>
                <li><a href="<?php echo e(url('/admin/mata-pelajaran')); ?>" class="menu-mapel <?php echo e($activeAdminMenu === 'mata-pelajaran' ? 'active' : ''); ?>"><img class="menu-icon menu-icon-book" src="<?php echo e(asset('icons/figma/mata-pelajaran.svg')); ?>" alt="" aria-hidden="true"> Mata Pelajaran</a></li>
                <li><a href="<?php echo e(url('/admin/kelas')); ?>" class="menu-kelas <?php echo e($activeAdminMenu === 'kelas' ? 'active' : ''); ?>"><img class="menu-icon menu-icon-kelas" src="<?php echo e(asset('icons/figma/kelola-kelas.svg')); ?>" alt="" aria-hidden="true"> Kelola Kelas</a></li>
                <li><a href="<?php echo e(url('/admin/jadwal')); ?>" class="menu-jadwal <?php echo e($activeAdminMenu === 'jadwal' ? 'active' : ''); ?>"><img class="menu-icon menu-icon-jadwal" src="<?php echo e(asset('icons/figma/kelola-jadwal.svg')); ?>" alt="" aria-hidden="true"> Kelola Jadwal</a></li>
                <li><a href="<?php echo e(url('/admin/laporan')); ?>" class="menu-laporan <?php echo e($activeAdminMenu === 'laporan' ? 'active' : ''); ?>"><img class="menu-icon menu-icon-laporan" src="<?php echo e(asset('icons/figma/laporan.svg')); ?>" alt="" aria-hidden="true"> Laporan</a></li>
                <li>
                    <button type="button" class="menu-logout" data-bs-toggle="modal" data-bs-target="#logoutModal">
                        <img class="menu-icon menu-icon-logout" src="<?php echo e(asset('icons/figma/logout.svg')); ?>" alt="" aria-hidden="true"> Logout
                    </button>
                </li>
            </ul>
        </aside>
        <label for="adminSidebarToggle" class="sidebar-backdrop" aria-hidden="true"></label>

        <main class="main-content">
            <header class="topbar">
                <div class="date"><?php echo e(\Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y')); ?></div>
                <div class="topbar-actions">
                    <?php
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
                    ?>

                    <div class="dropdown notif-dropdown">
                        <button type="button" class="notif-btn" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" aria-label="Notifikasi">
                            <img src="<?php echo e(asset('icons/figma/bell.svg')); ?>" alt="" aria-hidden="true">
                            <span id="notifBadge" class="notif-badge" style="display:none;">0</span>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end notif-menu">
                            <div class="notif-header">
                                <span>Notifikasi</span>
                                <button type="button" id="markAllRead" class="notif-clear-btn">Tandai dibaca</button>
                            </div>
                            <div class="notif-list" id="notifList">
                                <?php $__empty_1 = true; $__currentLoopData = $notifList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <a href="<?php echo e($n['url']); ?>" class="notif-item" data-notif-id="<?php echo e($n['id']); ?>">
                                        <span class="notif-icon" style="background: <?php echo e($n['color']); ?>18; color: <?php echo e($n['color']); ?>;">
                                            <i class="fa-solid <?php echo e($n['icon']); ?>"></i>
                                        </span>
                                        <span class="notif-content">
                                            <span class="notif-title"><?php echo e($n['title']); ?></span>
                                            <span class="notif-desc"><?php echo e($n['desc']); ?></span>
                                            <span class="notif-time"><?php echo e($n['time']); ?></span>
                                        </span>
                                    </a>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <div class="notif-empty">Belum ada notifikasi.</div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="dropdown topbar-account-dropdown">
                        <button type="button" class="topbar-account-button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Menu akun">
                            <span class="topbar-profile-avatar" aria-hidden="true"><img src="<?php echo e(asset('icons/figma/avatar-topbar.svg')); ?>" alt=""></span>
                            <span class="topbar-account">
                                <strong><?php echo e(Auth::user()->name); ?></strong>
                                <small><?php echo e(Auth::user()->email); ?></small>
                            </span>
                            <img src="<?php echo e(asset('icons/figma/chevron-topbar.svg')); ?>" class="topbar-chevron" alt="" aria-hidden="true">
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
                <?php if(session('akses_ditolak')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php echo e(session('akses_ditolak')); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                <?php echo $__env->yieldContent('content'); ?>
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

    <?php echo $__env->make('partials.bfcache-reload', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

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

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH C:\laragon\www\simak-tqa-mainff\resources\views/layouts/app.blade.php ENDPATH**/ ?>