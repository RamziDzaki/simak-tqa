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
            --u-figma: max(0.65px, calc(100vw / 1440));
            --u-layout: 1px;
        }
        @media (min-width: 1024px) {
            :root { --u-layout: var(--u-figma); }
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
            width: calc(358 * var(--u-layout));
            height: 100vh;
            min-height: 100vh;
            flex: 0 0 calc(358 * var(--u-layout));
            flex-direction: column;
            overflow-y: auto;
            overflow-x: hidden;
            scrollbar-width: none;
            -ms-overflow-style: none;
            background-color: #0c6b53;
            color: #FFFFFF;
        }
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
        .sidebar .menu li a.active,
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
            background: #0c6b53;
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

        /* ==================== GAYA BERSAMA HALAMAN ADMIN (patokan: Dashboard Admin) ==================== */
        .admin-page-head {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 22px;
        }
        .admin-page-head .icon-box {
            position: relative;
            display: flex;
            width: 52px;
            height: 52px;
            flex: 0 0 52px;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }
        .admin-page-head .icon-box::before {
            content: '';
            position: absolute;
            inset: 5px;
            border-radius: 50%;
            background: #e5f4f1;
        }
        .admin-page-head .icon-box img,
        .admin-page-head .icon-box i {
            position: relative;
            z-index: 1;
            display: block;
            width: auto;
            max-height: 30px;
            color: #0c6b53;
            font-size: 1.5rem;
        }
        .admin-page-head h2 {
            margin: 0;
            color: #182433;
            font-size: 1.4rem;
            font-weight: 700;
            line-height: 1.2;
        }
        .admin-page-head p {
            margin: 2px 0 0;
            color: #182433;
            font-size: .85rem;
            font-weight: 600;
        }

        .admin-field {
            height: 57px;
            border: 1px solid #dce2e7;
            border-radius: 10px;
            background: #fff;
            color: #182433;
            font-family: var(--font-family-base);
            font-size: 16px;
        }
        .admin-field:focus { outline: none; box-shadow: none; }
        .admin-btn {
            display: inline-flex;
            height: 57px;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 0 16px;
            border: none;
            border-radius: 7px;
            background-color: #0c6b53;
            color: #fff;
            font-family: var(--font-family-base);
            font-size: 17px;
            font-weight: 600;
            white-space: nowrap;
            text-decoration: none;
            cursor: pointer;
            transition: background-color .2s;
        }
        .admin-btn:hover { background-color: #0a5a46; color: #fff; }

        .admin-card {
            border-radius: 10px;
            background: #fff;
            box-shadow: 0 4px 4px rgba(97, 181, 92, .5);
        }
        .admin-table { width: 100%; margin: 0; border-collapse: collapse; }
        .admin-table thead > tr > th {
            background-color: #f1f7f5;
            color: #0c6b53;
            font-family: var(--font-family-base);
            font-size: 15px;
            font-weight: 700;
        }
        .admin-table tbody > tr > td {
            color: #182433;
            font-family: var(--font-family-base);
            font-size: 14px;
            font-weight: 600;
        }

        @media (min-width: 992px) {
            .admin-page-head {
                height: calc(99 * var(--u-figma));
                gap: calc(10 * var(--u-figma));
                margin: calc(5 * var(--u-figma)) 0 calc(40 * var(--u-figma)) calc(-22 * var(--u-figma));
            }
            .admin-page-head .icon-box {
                width: calc(99 * var(--u-figma));
                height: calc(99 * var(--u-figma));
                flex: 0 0 calc(99 * var(--u-figma));
            }
            .admin-page-head .icon-box::before { inset: calc(8.25 * var(--u-figma)); }
            .admin-page-head .icon-box img,
            .admin-page-head .icon-box i {
                max-height: calc(57 * var(--u-figma));
                font-size: calc(40 * var(--u-figma));
            }
            .admin-page-head > div:last-child {
                width: calc(487 * var(--u-figma));
                padding-top: calc(7 * var(--u-figma));
            }
            .admin-page-head h2 { font-size: calc(32 * var(--u-figma)); line-height: 1; }
            .admin-page-head p { margin: 0; font-size: calc(20 * var(--u-figma)); line-height: 1; }

            .admin-field {
                height: calc(57 * var(--u-figma));
                border-radius: calc(10 * var(--u-figma));
                font-size: calc(16 * var(--u-figma));
            }
            .admin-btn {
                height: calc(57 * var(--u-figma));
                border-radius: calc(7 * var(--u-figma));
                font-size: calc(17 * var(--u-figma));
            }
            .admin-card {
                border-radius: calc(10 * var(--u-figma));
                box-shadow: 0 calc(4 * var(--u-figma)) calc(4 * var(--u-figma)) rgba(97, 181, 92, .5);
            }
            .admin-table thead > tr > th { font-size: calc(19 * var(--u-figma)); }
            .admin-table tbody > tr > td { font-size: calc(16 * var(--u-figma)); }
        }

        /* ==================== MODAL LOGOUT ==================== */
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

        /* ==================== DROPDOWN NOTIFIKASI ==================== */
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
            .sidebar .brand-logo { clip-path: circle(calc(29.75 * var(--u-layout)) at 50% 50%); }
        .sidebar .brand-logo img { position:absolute; z-index:1; left:calc(-11.5 * var(--u-layout)); top:calc(-2.2 * var(--u-layout)); width:calc(92 * var(--u-layout)); height:calc(92 * var(--u-layout)); max-width:none; clip-path:inset(0 0 35% 0); }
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
                    <img src="{{ asset('images/logo-tqa.png') }}" alt="Logo TQA Darussalam">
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
            const logoutTrigger = document.querySelector('.sidebar .menu .menu-logout');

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