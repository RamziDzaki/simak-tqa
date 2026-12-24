@extends('layouts.guru')

@section('content')
<style>
    .guru-dashboard-page { min-height: 100vh; background: #f5f7f6; }
    .guru-dashboard-page .sidebar {
        width: 268px;
        background: #005C4B;
        transition: transform .25s ease;
    }

    /* ---------- Page Header ---------- */
    .dash-header {
        display: flex;
        width: 38px;
        height: 38px;
        align-items: center;
        justify-content: center;
        padding: 0;
        border: 0;
        background: transparent;
        color: #fff;
        font-size: 25px;
    }
    .guru-dashboard-page .sidebar .brand {
        gap: 14px;
        margin-top: 86px;
        padding: 0 21px;
        border: 0;
        font-size: 16px;
        white-space: nowrap;
    }
    .guru-dashboard-page .brand-icon {
        display: flex;
        width: 45px;
        height: 45px;
        flex: 0 0 45px;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #fff;
        color: #005C4B;
        font-size: 24px;
    }
    .guru-dashboard-page .sidebar-profile {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 24px 20px 0;
        padding: 0;
        color: #fff;
    }
    .guru-dashboard-page .sidebar-avatar {
        display: flex;
        width: 46px;
        height: 46px;
        flex: 0 0 46px;
        align-items: center;
        justify-content: center;
        border: 2px solid #fff;
        border-radius: 50%;
        font-size: 23px;
    }
    .guru-dashboard-page .sidebar-user { min-width: 0; }
    .guru-dashboard-page .sidebar-name,
    .guru-dashboard-page .sidebar-email { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .guru-dashboard-page .sidebar-name { font-size: 16px; font-weight: 700; }
    .guru-dashboard-page .sidebar-email { font-size: 12px; font-weight: 600; }
    .guru-dashboard-page .sidebar .menu { margin: 45px 0 0; padding: 0 15px 20px 0; }
    .guru-dashboard-page .sidebar .menu li a,
    .guru-dashboard-page .sidebar .menu li button {
        min-height: 55px;
        gap: 25px;
        padding: 0 20px 0 29px;
        border: 0;
        border-radius: 0 5px 5px 0;
        font-size: 16px;
    }
    .guru-dashboard-page .sidebar .menu li a i,
    .guru-dashboard-page .sidebar .menu li button i {
        width: 23px;
        text-align: center;
        font-size: 22px;
    }
    .guru-dashboard-page .sidebar .menu li a.active { border-left: 0; background: #22b99a; }
    .guru-dashboard-page .main-content { margin-left: 268px; }
    .guru-dashboard-page .topbar {
        height: 88px;
        min-height: 88px;
        align-items: center;
        padding: 0 24px 0 26px;
        background: #fff;
        border-bottom-color: #e5e7eb;
    }
    .guru-dashboard-page .topbar .date { color: #111; font-size: 16px; font-weight: 700; }
    .guru-dashboard-page .topbar-actions { display: flex; align-items: center; gap: 16px; }
    .guru-dashboard-page .topbar-bell { color: #111; font-size: 21px; }
    .guru-dashboard-page .topbar-profile-btn {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 22px;
    }
    .guru-dashboard-page .topbar-avatar {
        display: flex;
        width: 40px;
        height: 40px;
        align-items: center;
        justify-content: center;
        border: 2px solid #005C4B;
        border-radius: 50%;
        color: #005C4B;
        font-size: 21px;
    }
    .guru-dashboard-page .topbar-user { display: flex; flex-direction: column; line-height: 1.2; }
    .guru-dashboard-page .topbar-name { font-size: 16px; font-weight: 700; }
    .guru-dashboard-page .topbar-email { margin-top: 3px; font-size: 11px; font-weight: 600; }
    .guru-dashboard-page .topbar-chevron { margin-left: 3px; font-size: 17px; }
    .guru-dashboard-page .content-area { padding: 12px 30px 30px; background: #f5f7f6; }
    .guru-dashboard-page .page-header {
        display: flex;
        align-items: center;
        gap: 14px;
        margin: 0 0 20px;
    }
    .guru-dashboard-page .page-header .icon-box {
        display: flex;
        width: 62px;
        height: 62px;
        flex: 0 0 62px;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #DCFCE7;
        color: #000;
        font-size: 27px;
    }
    .guru-dashboard-page .page-header h2 {
        margin: 0;
        font-family: 'Poppins', sans-serif;
        font-size: 26px;
        font-weight: 700;
        line-height: 1.1;
        color: #000;
    }
    .guru-dashboard-page .page-header p {
        margin: 2px 0 0;
        color: #000;
        font-family: 'Poppins', sans-serif;
        font-size: 15px;
        font-weight: 600;
        line-height: 1.1;
    }
    .guru-dashboard-page .stat-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 15px;
        margin: 0 14px 45px 2px;
    }
    .guru-dashboard-page .stat-card {
        display: grid;
        min-height: 115px;
        grid-template-columns: 62px minmax(0, 1fr);
        align-items: center;
        gap: 10px;
        padding: 10px 8px;
        border: 1px solid #d5efdc;
        border-radius: 10px;
        background: #fff;
        box-shadow: 0 3px 6px rgba(0, 100, 60, .15);
    }
    .guru-dashboard-page .stat-icon {
        position: relative;
        display: flex;
        width: 52px;
        height: 52px;
        flex: 0 0 52px;
        align-items: center;
        justify-content: center;
    }
    .dash-header .icon-box::before {
        content: '';
        position: absolute;
        inset: 5px;
        border-radius: 50%;
        background: var(--green-light);
    }
    .dash-header .icon-box img {
        position: relative;
        z-index: 1;
        display: block;
        max-height: 30px;
        width: auto;
    }
    .dash-header h2 {
        margin: 0;
        color: var(--ink);
        font-size: 1.4rem;
        font-weight: 700;
        line-height: 1.2;
    }
    .dash-header p {
        margin: 2px 0 0;
        color: var(--ink);
        font-size: .85rem;
        font-weight: 600;
    }

    /* ---------- Stat Cards Grid ---------- */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 24px;
    }
    .stat-card {
        position: relative;
        min-height: 100px;
        padding: 12px;
        display: flex;
        align-items: center;
        gap: 12px;
        overflow: hidden;
        border-radius: 8px;
        background: #fff;
        box-shadow: 0 3px 4px rgba(0, 100, 60, .35);
    }
    .stat-icon {
        position: relative;
        display: flex;
        width: 54px;
        height: 54px;
        flex: 0 0 54px;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #DCFCE7;
        color: #000;
        font-size: 26px;
    }
    .guru-dashboard-page .stat-icon svg { display: block; }
    .guru-dashboard-page .stat-info { min-width: 0; text-align: center; }
    .guru-dashboard-page .stat-label {
        margin: 0 0 4px;
        color: #111;
        font-size: 14px;
        font-weight: 600;
        line-height: 1.3;
    }
    .guru-dashboard-page .stat-value {
        margin: 0;
        color: #111;
        font-size: 26px;
        font-weight: 700;
        line-height: 1.2;
    }
    .guru-dashboard-page .table-card {
        overflow: hidden;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 3px 6px rgba(0, 100, 60, .12);
    }
    .table-card .header-table {
        display: flex;
        min-height: 56px;
        align-items: center;
        justify-content: space-between;
        padding: 0 16px;
    }
    .guru-dashboard-page .table-heading h5 { margin: 0; color: #111; font-size: 18px; font-weight: 700; }
    .guru-dashboard-page .table-date { color: #111; font-size: 14px; font-weight: 700; }
    .guru-dashboard-page .table-responsive { overflow-x: auto; padding-bottom: 20px; }
    .guru-dashboard-page .dashboard-table { min-width: 740px; margin: 0; }
    .guru-dashboard-page .dashboard-table thead th {
        padding: 20px 12px;
        border: 0;
        background-color: var(--table-head-bg);
        color: var(--green);
        font-size: .8rem;
        font-weight: 700;
        text-align: center;
        white-space: nowrap;
    }
    .schedule-table td {
        height: 56px;
        padding: 8px;
        border: 0;
        border-bottom: 2px solid var(--table-line);
        color: var(--ink);
        font-size: .8rem;
        font-weight: 600;
        text-align: center;
        vertical-align: middle;
        white-space: nowrap;
    }
    .schedule-cell { display: inline-block; overflow: hidden; text-overflow: ellipsis; vertical-align: middle; }
    .room-cell { display: flex; flex-direction: column; align-items: center; gap: 2px; }
    .room-cell .room-name { font-weight: 600; }
    .room-cell .room-detail { font-size: .7rem; color: #666; font-style: italic; }
    .schedule-status {
        display: inline-flex;
        min-height: 40px;
        align-items: center;
        justify-content: center;
        padding: 6px 10px;
        border-radius: 5px;
        font-size: .78rem;
        font-weight: 600;
        white-space: nowrap;
    }
    .guru-dashboard-page .status-running { background: #DCFCE7; color: #005C4B; }
    .guru-dashboard-page .status-pending { background: #FEE2E2; color: #dc2626; }
    .guru-dashboard-page .status-finished { background: #d1d5d4; color: #777; }
    .guru-dashboard-page .empty-schedule { padding: 24px; color: #666; text-align: center !important; }

    /* ==================== Figma 1440px Scale (Desktop) ==================== */
    @media (min-width: 992px) {
        /* Header: icon 99x99 at x=388, text 487 wide at x=497 */
        .dash-header {
            height: calc(99 * var(--u-figma));
            align-items: flex-start;
            gap: calc(10 * var(--u-figma));
            margin: 0 0 calc(23 * var(--u-figma)) calc(-27 * var(--u-figma));
        }
        .dash-header .icon-box {
            width: calc(99 * var(--u-figma));
            height: calc(99 * var(--u-figma));
            flex: 0 0 calc(99 * var(--u-figma));
        }
        .dash-header .icon-box::before { inset: calc(8.25 * var(--u-figma)); }
        .dash-header .icon-box img { max-height: calc(57 * var(--u-figma)); }
        .dash-header > div:last-child {
            width: calc(487 * var(--u-figma));
            padding-top: calc(10 * var(--u-figma));
        }
        .dash-header h2 {
            font-size: calc(32 * var(--u-figma));
            line-height: 1;
        }
        .dash-header p {
            margin-top: calc(8 * var(--u-figma));
            font-size: calc(20 * var(--u-figma));
            line-height: 1.2;
        }

        /* 3 stat cards: 313x151, gap 20, start x=398 (content at 415 -> margin -17) */
        .stats-grid {
            grid-template-columns: repeat(3, calc(313 * var(--u-figma)));
            gap: calc(20 * var(--u-figma));
            margin: 0 0 0 calc(-17 * var(--u-figma));
        }
        .stat-card {
            display: flex;
            flex-direction: row;
            height: calc(151 * var(--u-figma));
            min-height: calc(151 * var(--u-figma));
            padding: 0;
            border-radius: calc(10 * var(--u-figma));
            background: #FFFFFF;
            box-shadow: var(--card-shadow);
        }
        .stat-icon {
            position: relative;
            top: auto;
            left: auto;
            width: calc(99 * var(--u-figma));
            height: calc(99 * var(--u-figma));
            flex: 0 0 calc(99 * var(--u-figma));
            margin: calc(26 * var(--u-figma)) 0 calc(26 * var(--u-figma)) calc(7 * var(--u-figma));
            background-color: transparent;
            color: var(--green);
        }
        .stat-icon::before {
            content: '';
            position: absolute;
            inset: calc(8.25 * var(--u-figma));
            border-radius: 50%;
            background-color: var(--green-light);
        }
        .stat-icon img { max-height: calc(55 * var(--u-figma)); }
        
        /* Content area: flex column, centered vertically, with right padding */
        .stat-content {
            position: static;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: flex-start;
            gap: calc(6 * var(--u-figma));
            padding-right: calc(24 * var(--u-figma));
            min-width: 0;
            text-align: left;
        }
        .stat-card h5 {
            position: static;
            top: auto;
            left: auto;
            width: auto;
            margin: 0;
            font-size: calc(18 * var(--u-figma));
            font-weight: 600;
            line-height: 1.3;
            white-space: nowrap;
        }
        .stat-card h3 {
            position: static;
            top: auto;
            left: auto;
            margin: 0;
            font-size: calc(32 * var(--u-figma));
            font-weight: 700;
            line-height: 1;
        }

        /* Card 3: two-line title */
        .stats-grid .stat-card:nth-child(3) .stat-content {
            align-items: flex-start;
        }
        .stats-grid .stat-card:nth-child(3) h5 {
            white-space: normal;
            line-height: 1.3;
        }

        /* Table card: 1011x501 at x=389 (content at 415 -> margin -26) */
        .table-card {
            width: calc(1011 * var(--u-figma));
            margin: calc(60 * var(--u-figma)) 0 0 calc(-26 * var(--u-figma));
            padding: 0 0 calc(26 * var(--u-figma));
            border-radius: calc(10 * var(--u-figma));
            background: #FFFFFF;
            box-shadow: var(--card-shadow);
        }
        .table-card .header-table {
            position: static;
            display: flex;
            height: calc(79 * var(--u-figma));
            min-height: 0;
            padding: 0 calc(24 * var(--u-figma)) 0 calc(29 * var(--u-figma));
            align-items: center;
            justify-content: space-between;
        }
        .table-card h4 {
            position: static;
            top: auto;
            left: auto;
            font-size: calc(25 * var(--u-figma));
            font-weight: 700;
            line-height: normal;
            white-space: nowrap;
            min-width: 0;
        }
        .table-card .header-table .date {
            position: static;
            top: auto;
            right: auto;
            width: auto;
            text-align: right;
            font-size: calc(20 * var(--u-figma));
            font-weight: 600;
            line-height: normal;
            white-space: nowrap;
            flex-shrink: 0;
            margin-left: calc(24 * var(--u-figma));
        }
        .table-scroll { overflow: visible; }
        .schedule-table {
            width: calc(1011 * var(--u-figma));
            min-width: 0;
            table-layout: fixed;
            border-collapse: collapse;
        }
        .schedule-table th {
            box-sizing: border-box;
            height: calc(77 * var(--u-figma));
            padding: 0;
            border: 0;
            border-top: calc(2 * var(--u-figma)) solid var(--table-line);
            background-color: var(--table-head-bg);
            color: var(--green);
            font-size: calc(19 * var(--u-figma));
            font-weight: 700;
            text-align: left;
            vertical-align: middle;
            white-space: nowrap;
        }
        /* Figma-derived column widths (sum=1011): No=84, Waktu=119, Kelas=164, Ruangan=174, Mapel=194, Status=278 */
        .schedule-table th:nth-child(1) { width: calc(84 * var(--u-figma)); padding-left: calc(12 * var(--u-figma)); }
        .schedule-table th:nth-child(2) { width: calc(119 * var(--u-figma)); }
        .schedule-table th:nth-child(3) { width: calc(164 * var(--u-figma)); }
        .schedule-table th:nth-child(4) { width: calc(174 * var(--u-figma)); }
        .schedule-table th:nth-child(5) { width: calc(194 * var(--u-figma)); }
        .schedule-table th:nth-child(6) { width: calc(278 * var(--u-figma)); }
        .schedule-table td {
            box-sizing: border-box;
            height: calc(66 * var(--u-figma));
            padding: 0;
            border: 0;
            border-bottom: calc(2 * var(--u-figma)) solid var(--table-line);
            font-size: calc(16 * var(--u-figma));
            font-weight: 600;
            text-align: left;
            vertical-align: middle;
            white-space: nowrap;
        }
        .schedule-table tr:last-child td { height: calc(66 * var(--u-figma)); }
        .schedule-table td:nth-child(1) .schedule-cell { margin-left: calc(4 * var(--u-figma)); max-width: calc(80 * var(--u-figma)); text-align: center; }
        .schedule-table td:nth-child(2) .schedule-cell { margin-left: calc(4 * var(--u-figma)); max-width: calc(110 * var(--u-figma)); }
        .schedule-table td:nth-child(3) .schedule-cell { margin-left: calc(4 * var(--u-figma)); max-width: calc(156 * var(--u-figma)); }
        .schedule-table td:nth-child(4) .room-cell { margin-left: calc(4 * var(--u-figma)); max-width: calc(166 * var(--u-figma)); }
        .schedule-table td:nth-child(5) .schedule-cell { margin-left: calc(4 * var(--u-figma)); max-width: calc(186 * var(--u-figma)); }
        .schedule-table td:nth-child(6) .schedule-status {
            width: calc(221 * var(--u-figma));
            height: calc(58 * var(--u-figma));
            min-height: 0;
            margin-left: calc(28 * var(--u-figma));
            padding: 0;
            border-radius: calc(5 * var(--u-figma));
            font-size: calc(18 * var(--u-figma));
        }
    }

    /* Empty state */
    .empty-schedule { padding: 24px; color: #666; text-align: center !important; }
</style>

<!-- Header -->
<div class="page-header">
    <div class="icon-box">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="#000" aria-hidden="true">
            <rect x="3" y="3" width="8" height="8" rx="1"/>
            <rect x="13" y="3" width="8" height="8" rx="1"/>
            <rect x="3" y="13" width="8" height="8" rx="1"/>
            <rect x="13" y="13" width="8" height="8" rx="1"/>
        </svg>
    </div>
    <div>
        <h2>Dashboard Guru</h2>
        <p>Selamat datang, Guru...</p>
    </div>

<!-- Statistik -->
<div class="stat-grid">
    <!-- Jadwal Hari Ini: kalender + jam -->
    <div class="stat-card">
        <div class="stat-icon">
            <svg width="38" height="40" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <g transform="translate(0 0) scale(0.88)">
                    <path d="M33.0712 32.9437V34.9838C33.0712 35.5575 33.0713 35.8338 33.1988 36.0463C33.3263 36.3013 33.56 36.4712 34.0275 36.7687L35.43 37.7037M39 22.1913V21.32C38.9788 13.33 38.9575 9.335 36.4712 6.84875C33.985 4.3625 29.99 4.3625 22 4.3625H17.75C9.76 4.3625 5.74375 4.3625 3.2575 6.84875C0.77125 9.335 0.75 13.3725 0.75 21.3625V25.5488C0.75 33.56 0.75 37.5763 3.23625 40.0625C5.7225 42.5487 9.73875 42.5488 17.75 42.5488H19.195M10.695 0.75V7.975M29.14 0.75V7.975M38.065 15.4975H2.51375"
                          stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                </g>
                <circle cx="37" cy="37" r="10.5" fill="#DCFCE7"/>
                <g transform="translate(26.5 26.5) scale(1.05)">
                    <path d="M17.665 9.2075C17.665 13.8784 13.8784 17.665 9.2075 17.665C4.53655 17.665 0.75 13.8784 0.75 9.2075C0.75 4.53655 4.53655 0.75 9.2075 0.75C13.8784 0.75 17.665 4.53655 17.665 9.2075Z"
                          stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </g>
            </svg>
        </div>
        <div class="stat-info">
            <p class="stat-label">Jadwal Hari Ini</p>
            <p class="stat-value">{{ $jadwalHariIni->count() }}</p>
        </div>
    </div>

    <!-- Total Mata Pelajaran: pakai SVG 55x55 yang baru -->
    <div class="stat-card">
        <div class="stat-icon">
            <svg width="38" height="38" viewBox="0 0 55 55" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path d="M47 11H7V19H47V11ZM15 17H11V13H15V17ZM44.2 32.6C43.8183 32.1131 43.3332 31.717 42.7798 31.4403C42.2265 31.1636 41.6186 31.0133 41 31H26.996C26.467 31.0011 25.9599 31.2117 25.5858 31.5858C25.2117 31.9599 25.0011 32.467 25 32.996V45.004C25.0011 45.5331 25.2117 46.0401 25.5858 46.4142C25.9599 46.7883 26.467 46.9989 26.996 47H41C41.626 47.0314 42.2495 46.9006 42.8101 46.6203C43.3708 46.34 43.8495 45.9196 44.2 45.4L49 39L44.2 32.6ZM26.996 27H41C42.1387 27.019 43.2609 27.2762 44.2942 27.755C45.3276 28.2338 46.2493 28.9236 47 29.78V23H7V31H21.368C21.7774 29.8332 22.5385 28.822 23.5464 28.1057C24.5543 27.3893 25.7595 27.003 26.996 27ZM11 29V25H15V29H11ZM21 35H7V43H21V35ZM11 41V37H15V41H11Z" fill="currentColor"/>
            </svg>
        </div>
        <div class="stat-info">
            <p class="stat-label">Total Mata Pelajaran</p>
            <p class="stat-value">{{ $totalMapel }}</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon">
            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#000" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="5" width="18" height="16" rx="2"/>
                <path d="M3 10h18M8 3v4M16 3v4"/>
                <path d="M9 15l2 2 4-4"/>
            </svg>
        </div>
        <div class="stat-info">
            <p class="stat-label">Jadwal yang sudah selesai</p>
            <p class="stat-value">{{ $jadwalSelesai }}</p>
        </div>
    </div>
</div>

        <!-- Card 2: Total Mata Pelajaran -->
        <div class="stat-card">
            <div class="stat-icon">
                <img src="{{ asset('icons/figma/mata-pelajaran.svg') }}" alt="" aria-hidden="true" style="width: 100%; height: 100%;">
            </div>
            <div class="stat-content">
                <h5>Total Mata Pelajaran</h5>
                <h3>{{ $totalMapel }}</h3>
            </div>
        </div>

        <!-- Card 3: Jadwal yang sudah selesai -->
        <div class="stat-card">
            <div class="stat-icon">
                <img src="{{ asset('icons/figma/calendar-check.svg') }}" alt="" aria-hidden="true" style="width: 100%; height: 100%;">
            </div>
            <div class="stat-content">
                <h5>Jadwal yang sudah<br>selesai</h5>
                <h3>{{ $jadwalSelesai }}</h3>
            </div>
        </div>
    </div>

    <!-- Table Card -->
    <div class="table-card">
        <div class="header-table">
            <h4>Jadwal Hari ini</h4>
            <span class="date">{{ $hariIni }}, {{ \Carbon\Carbon::now()->locale('id')->isoFormat('D MMMM Y') }}</span>
        </div>
        <div class="table-scroll">
            <table class="schedule-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Waktu</th>
                        <th>Kelas</th>
                        <th>Ruangan</th>
                        <th>Mata Pelajaran</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jadwalHariIni as $index => $j)
                        @php
                            $mulai = \Carbon\Carbon::parse($j->waktu_mulai);
                            $selesai = \Carbon\Carbon::parse($j->waktu_selesai);
                            $sekarang = \Carbon\Carbon::now();
                            $statusJadwal = $sekarang->lt($mulai)
                                ? ['Belum', 'badge-pending']
                                : ($sekarang->lte($selesai)
                                    ? ['Berlangsung', 'badge-running']
                                    : ['Selesai', 'badge-finished']);
                            $roomParts = explode(' - ', (string) ($j->ruangan ?? 'R1 - Dalam Masjid'), 2);
                        @endphp
                        <tr>
                            <td><span class="schedule-cell">{{ $index + 1 }}</span></td>
                            <td><span class="schedule-cell">{{ $mulai->format('H.i') }} - {{ $selesai->format('H.i') }}</span></td>
                            <td><span class="schedule-cell">{{ mb_strtoupper($j->kelas) }}</span></td>
                            <td>
                                <div class="room-cell">
                                    <span class="room-name">{{ $roomParts[0] }}</span>
                                    @if (isset($roomParts[1]))
                                        <span class="room-detail">({{ $roomParts[1] }})</span>
                                    @endif
                                </div>
                            </td>
                            <td><span class="schedule-cell">{{ $j->mata_pelajaran }}</span></td>
                            <td><span class="schedule-status {{ $statusJadwal[1] }}">{{ $statusJadwal[0] }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-schedule">Tidak ada jadwal mengajar hari ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection