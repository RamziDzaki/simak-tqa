@extends('layouts.guru')

@section('content')
@php
    $manualUrl = '/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuan->id.'/manual';
    $backUrl = '/guru/jadwal/'.$jadwal->id.'/pertemuan';
    $absensiBySantri = $absensi->keyBy('santri_id');
    $santriHadirIds = $absensi->where('status', 'Hadir')->pluck('santri_id')->all();
    $santriHadir = $santris->whereIn('id', $santriHadirIds);
    $santriBelumHadir = $santris->whereNotIn('id', $santriHadirIds);
    $scanUrl = route('guru.absensi.scan.simpan', [$jadwal->id, $pertemuan->id], false);
    $csrfToken = csrf_token();
@endphp

<style>
    /* ============================================================
       Shell khusus halaman scan (body.scan-absensi-page).
       Halaman guru lain tidak terpengaruh.
       ============================================================ */
    body.scan-absensi-page {
        --row-h: clamp(48px, 4.4vw, 64px);
        background-color: #B7B7B7;
    }

    .scan-absensi-page .sidebar {
        width: 288px;
        background-color: #005C4B;
        padding-top: 104px;
        transition: transform 0.25s ease;
    }
    .scan-absensi-page .main-content {
        margin-left: 288px;
    }
    .scan-absensi-page .topbar {
        background-color: #B7B7B7;
        border-bottom: none;
        min-height: clamp(92px, 8.6vw, 118px);
        padding: 0 clamp(18px, 2vw, 30px) 0 clamp(20px, 2.6vw, 38px);
    }
    .scan-absensi-page .topbar .date {
        color: #111;
        font-size: clamp(1.05rem, 0.68vw + 0.72rem, 1.45rem);
        font-weight: 700;
    }
    .scan-absensi-page .content-area {
        padding: clamp(12px, 1vw, 22px) clamp(10px, 1.2vw, 26px) 30px;
    }

    /* ---------- Sidebar ---------- */
    .scan-absensi-page .sidebar .brand {
        border-bottom: none;
        padding: 0 20px;
        font-size: clamp(1rem, 0.45vw + 0.75rem, 1.2rem);
        font-weight: 700;
        gap: 15px;
    }
    .scan-absensi-page .sidebar .brand i {
        width: clamp(46px, 4.2vw, 58px);
        height: clamp(46px, 4.2vw, 58px);
        border: 0;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #fff;
        color: #005C4B;
        font-size: clamp(1.1rem, 0.4vw + 0.85rem, 1.4rem) !important;
        flex-shrink: 0;
    }
    .sidebar-profile {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-top: clamp(24px, 2.4vw, 36px);
        padding: 0 18px 24px;
    }
    .sidebar-avatar {
        width: clamp(52px, 4.6vw, 62px);
        height: clamp(52px, 4.6vw, 62px);
        border: 3px solid #fff;
        border-radius: 50%;
        background: transparent;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        flex-shrink: 0;
    }
    .sidebar-name {
        color: #fff;
        font-weight: 700;
        font-size: clamp(1rem, 0.45vw + 0.75rem, 1.2rem);
        line-height: 1.25;
    }
    .sidebar-email {
        color: rgba(255, 255, 255, 0.78);
        font-size: clamp(0.68rem, 0.25vw + 0.56rem, 0.82rem);
        line-height: 1.3;
        white-space: nowrap;
    }
    .scan-absensi-page .sidebar .menu {
        margin-top: clamp(26px, 2.8vw, 42px);
    }
    .scan-absensi-page .sidebar .menu li {
        margin-bottom: 4px;
    }
    .scan-absensi-page .sidebar .menu li a,
    .scan-absensi-page .sidebar .menu li button {
        padding: clamp(14px, 1.3vw, 19px) 20px;
        font-size: clamp(0.94rem, 0.35vw + 0.72rem, 1.12rem);
        font-weight: 600;
        gap: 18px;
        border-left: none;
        border-radius: 0 12px 12px 0;
        margin-right: 20px;
    }
    .scan-absensi-page .sidebar .menu li i {
        width: 28px;
        font-size: clamp(1.15rem, 0.35vw + 0.95rem, 1.45rem);
        text-align: center;
        flex-shrink: 0;
    }
    .scan-absensi-page .sidebar .menu li a:hover,
    .scan-absensi-page .sidebar .menu li a.active,
    .scan-absensi-page .sidebar .menu li button:hover {
        background-color: #24B896;
        border-left: none;
    }

    .sidebar-toggle {
        position: fixed;
        top: 30px;
        left: 18px;
        z-index: 1200;
        background: transparent;
        border: 0;
        color: #fff;
        font-size: 1.55rem;
        line-height: 1;
        padding: 4px;
    }
    .scan-absensi-page.sidebar-collapsed .sidebar {
        transform: translateX(-100%);
    }
    .scan-absensi-page.sidebar-collapsed .main-content {
        margin-left: 0;
    }
    .scan-absensi-page.sidebar-collapsed .sidebar-toggle {
        color: #005C4B;
    }

    /* ---------- Topbar profil ---------- */
    .topbar-actions {
        display: flex;
        align-items: center;
        gap: clamp(14px, 1.5vw, 24px);
    }
    .topbar-bell {
        font-size: clamp(1.25rem, 0.5vw + 1rem, 1.7rem);
        color: #111;
    }
    .topbar-profile-btn {
        display: flex;
        align-items: center;
        gap: clamp(9px, 0.7vw, 14px);
        background: none;
        border: 0;
        padding: 0;
    }
    .topbar-avatar {
        width: clamp(38px, 3.2vw, 48px);
        height: clamp(38px, 3.2vw, 48px);
        border-radius: 50%;
        background: #24B896;
        color: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: clamp(0.95rem, 0.3vw + 0.75rem, 1.2rem);
        flex-shrink: 0;
    }
    .topbar-user {
        display: flex;
        flex-direction: column;
        text-align: left;
        line-height: 1.2;
        min-width: clamp(150px, 12vw, 190px);
    }
    .topbar-name {
        font-weight: 700;
        font-size: clamp(0.92rem, 0.4vw + 0.7rem, 1.12rem);
        color: #111;
    }
    .topbar-email {
        font-size: clamp(0.72rem, 0.25vw + 0.6rem, 0.85rem);
        color: #4a4a4a;
    }
    .topbar-chevron {
        font-size: 0.72rem;
        color: #111;
    }

    /* ---------- Kartu informasi ---------- */
    .info-bar {
        background: #fff;
        border: 1px solid #C4E3C2;
        border-radius: clamp(20px, 2vw, 30px);
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.04);
        display: grid;
        grid-template-columns: clamp(56px, 5vw, 76px) 1fr 1fr 1fr;
        align-items: center;
        gap: 0;
        width: calc(100% - clamp(48px, 5vw, 96px));
        max-width: none;
        min-height: clamp(108px, 10vw, 140px);
        padding: clamp(14px, 1.4vw, 24px);
        margin: 0 auto clamp(20px, 2vw, 32px);
    }
    .back-circle {
        width: clamp(54px, 5vw, 72px);
        height: clamp(54px, 5vw, 72px);
        border-radius: 50%;
        background: #DCFCE7;
        color: #005C4B;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: clamp(1.1rem, 0.4vw + 0.85rem, 1.45rem);
        text-decoration: none;
        transition: 0.2s;
    }
    .back-circle:hover { background: #005C4B; color: #fff; }
    .info-item {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: clamp(9px, 0.9vw, 16px);
        padding: 0 clamp(8px, 0.9vw, 16px);
        align-self: stretch;
        min-width: 0;
    }
    .info-item + .info-item {
        border-left: 1px solid #B6B6B6;
    }
    .info-icon {
        width: clamp(38px, 3.4vw, 50px);
        height: clamp(38px, 3.4vw, 50px);
        border-radius: 50%;
        background: #DCFCE7;
        color: #005C4B;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: clamp(0.9rem, 0.35vw + 0.7rem, 1.15rem);
    }
    .info-text {
        min-width: 0;
        text-align: center;
    }
    .info-label {
        font-size: clamp(0.82rem, 0.4vw + 0.64rem, 1rem);
        font-weight: 600;
        color: #111;
        line-height: 1.25;
    }
    .info-value {
        font-size: clamp(0.9rem, 0.5vw + 0.68rem, 1.14rem);
        font-weight: 700;
        color: #111;
        line-height: 1.3;
        overflow-wrap: anywhere;
    }

    /* ---------- Grid kartu ---------- */
    .scan-layout {
        display: grid;
        grid-template-columns: 292fr 267fr 267fr;
        column-gap: clamp(12px, 1.1vw, 22px);
        row-gap: clamp(16px, 1.4vw, 26px);
        align-items: stretch;
    }

    .panel {
        background: #fff;
        border-radius: clamp(18px, 1.7vw, 28px);
        box-shadow: 0 8px 22px rgba(0, 0, 0, 0.05);
        overflow: hidden;
        height: 100%;
    }

    /* ---------- Kartu scan ---------- */
    .scan-panel {
        border: 1px solid #D8EDD7;
        padding: clamp(20px, 1.9vw, 34px) 0 clamp(16px, 1.5vw, 28px);
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
    }
    .camera-stage {
        position: relative;
        width: 84%;
        max-width: none;
        aspect-ratio: 1 / 1;
        background: #fff;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .camera-stage video {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: none;
    }
    .camera-stage.is-active video { display: block; }
    .camera-placeholder {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 18px;
        width: 100%;
        padding: 0;
    }
    .camera-stage.is-active .camera-placeholder { display: none; }
    .qr-illustration {
        display: block;
        width: 100%;
        height: auto;
    }
    .camera-outline {
        display: block;
        width: clamp(44px, 4.3vw, 58px);
        height: auto;
        margin: clamp(12px, 1.4vw, 20px) auto 0;
        color: #111;
        flex-shrink: 0;
    }
    #camera-stage.is-active + .camera-outline { display: none; }
    .scan-frame {
        position: absolute;
        inset: 14%;
        border: 3px solid #34d399;
        border-radius: 18px;
        box-shadow: 0 0 0 9999px rgba(15, 23, 42, 0.28);
        pointer-events: none;
        display: none;
    }
    .camera-stage.is-active .scan-frame { display: block; }

    .scan-heading {
        font-size: clamp(1rem, 0.42vw + 0.75rem, 1.22rem);
        font-weight: 700;
        color: #111;
        margin: clamp(14px, 1.5vw, 22px) 0 5px;
        padding: 0 clamp(16px, 1.6vw, 28px);
    }
    .scan-copy {
        font-size: clamp(0.8rem, 0.34vw + 0.58rem, 0.96rem);
        font-weight: 600;
        color: #111;
        line-height: 1.5;
        margin: 0 auto clamp(12px, 1.2vw, 18px);
        max-width: min(90%, 340px);
    }
    .scan-trigger {
        display: flex;
        flex-direction: column;
        align-items: center;
        width: 100%;
        padding: 0;
        border: 0;
        background: none;
        cursor: pointer;
        border-radius: 18px;
        -webkit-tap-highlight-color: transparent;
    }
    .scan-trigger:focus-visible {
        outline: 3px solid #24B896;
        outline-offset: 4px;
    }
    .btn-stop {
        width: 86%;
        margin: 0 auto;
        max-width: clamp(220px, 20vw, 300px);
        min-height: clamp(38px, 3.4vw, 46px);
        border: none;
        border-radius: 8px;
        padding: 9px 18px;
        font-weight: 700;
        font-size: clamp(0.82rem, 0.3vw + 0.65rem, 0.98rem);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        background: #dc2626;
        color: #fff;
    }
    .btn-stop:hover { background: #b91c1c; color: #fff; }

    .scan-alert {
        width: calc(100% - clamp(32px, 3.2vw, 56px));
        margin: clamp(10px, 1.2vw, 16px) auto 0;
        padding: 11px 14px;
        border-radius: 10px;
        font-size: clamp(0.76rem, 0.25vw + 0.6rem, 0.9rem);
        text-align: left;
    }
    .scan-alert-success { background: #DCFCE7; color: #005C4B; border: 1px solid #b9e4cf; }
    .scan-alert-info { background: #e8f1ff; color: #1d4ed8; border: 1px solid #c7dcff; }
    .scan-alert-warning { background: #FEEDCF; color: #8a5a00; border: 1px solid #f3d790; }
    .scan-alert-danger { background: #FFDADA; color: #b42318; border: 1px solid #f5c2c0; }

    .camera-fallback {
        width: calc(100% - clamp(32px, 3.2vw, 56px));
        margin: clamp(10px, 1.2vw, 16px) auto 0;
        padding: 13px 14px;
        border-radius: 10px;
        background: #FEEDCF;
        border: 1px solid #f3d790;
        color: #8a5a00;
        font-size: clamp(0.76rem, 0.25vw + 0.6rem, 0.9rem);
        text-align: left;
    }
    .camera-fallback .btn-manual-small {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-top: 9px;
        padding: 8px 13px;
        border-radius: 8px;
        background: #005C4B;
        color: #fff;
        font-weight: 700;
        font-size: 0.78rem;
        text-decoration: none;
    }

    .scan-flash {
        width: calc(100% - clamp(48px, 5vw, 96px));
        margin: 0 auto clamp(14px, 1.4vw, 20px);
        padding: 12px 16px;
        border-radius: 10px;
        font-size: clamp(0.8rem, 0.3vw + 0.64rem, 0.95rem);
        font-weight: 600;
        text-align: left;
    }
    .scan-flash-success { background: #DCFCE7; color: #005C4B; border: 1px solid #b9e4cf; }
    .scan-flash-error { background: #FFDADA; color: #b42318; border: 1px solid #f5c2c0; }

    /* ---------- Tabel ---------- */
    .table-panel {
        display: flex;
        flex-direction: column;
        border: 1px solid #3B8173;
        border-radius: 10px;
        box-shadow: 0 3px 8px rgba(0, 0, 0, 0.04);
        height: 100%;
    }
    .panel-head {
        padding: clamp(16px, 1.4vw, 24px) 16px clamp(14px, 1.3vw, 22px) clamp(14px, 1.3vw, 22px);
    }
    .panel-title {
        font-size: clamp(0.95rem, 0.4vw + 0.72rem, 1.14rem);
        font-weight: 600;
        color: #111;
        margin: 0;
    }
    .table-wrap {
        display: flex;
        flex-direction: column;
        flex: 1 1 auto;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    .table-fill {
        flex: 1 1 auto;
        min-height: var(--row-h);
        background-image: repeating-linear-gradient(
            to bottom,
            #B2B2B2 0 1px,
            transparent 1px var(--row-h)
        );
    }
    .scan-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 240px;
        table-layout: fixed;
        flex: 0 0 auto;
    }
    .scan-table th {
        position: sticky;
        top: 0;
        z-index: 1;
        background: #E7EFEA;
        color: #111;
        font-size: clamp(0.85rem, 0.4vw + 0.62rem, 1.04rem);
        font-weight: 700;
        text-align: left;
        padding: clamp(16px, 1.5vw, 24px) 8px;
        white-space: nowrap;
    }
    .scan-table td {
        height: var(--row-h);
        padding: 6px 8px;
        border-top: 1px solid #B2B2B2;
        font-size: clamp(0.8rem, 0.35vw + 0.6rem, 0.98rem);
        line-height: 1.25;
        color: #111;
        vertical-align: middle;
    }
    .scan-table th.col-no,
    .scan-table td.col-no {
        padding-left: 18px;
        padding-right: 0;
        text-align: left;
    }
    .scan-table th.col-status,
    .scan-table td.col-status {
        padding-left: 4px;
        padding-right: 6px;
        white-space: nowrap;
    }
    .scan-table td.col-nama {
        font-weight: 600;
        color: #111;
        overflow-wrap: anywhere;
    }
    .scan-table td.col-no {
        font-weight: 600;
    }
    .empty-cell {
        text-align: center !important;
        color: #7b8b84 !important;
        font-weight: 500 !important;
        padding: 24px 16px !important;
    }
    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 9px;
        border-radius: 999px;
        font-size: clamp(0.7rem, 0.28vw + 0.54rem, 0.82rem);
        font-weight: 700;
        white-space: nowrap;
    }
    .status-pill i { font-size: 0.62rem; }
    .status-hadir { background: #DCFCE7; color: #005C4B; }
    .status-izin { background: #FEEDCF; color: #E08A00; }
    .status-sakit { background: #FBDDEA; color: #DB2777; }
    .status-alfa { background: #FFDADA; color: #EF2B2B; }
    .status-belum { background: #E7EFEA; color: #6B7280; }

    /* ---------- Tombol bawah ---------- */
    .bottom-actions {
        grid-column: 2 / 4;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: clamp(12px, 1.2vw, 20px);
        flex-wrap: wrap;
    }
    .btn-save-main,
    .btn-export-outline {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        min-width: clamp(150px, 16vw, 200px);
        min-height: clamp(42px, 3.8vw, 52px);
        padding: 10px clamp(20px, 2.2vw, 34px);
        border-radius: 8px;
        font-weight: 700;
        font-size: clamp(0.88rem, 0.32vw + 0.7rem, 1.04rem);
        text-decoration: none;
        cursor: pointer;
    }
    .btn-save-main { background: #005C4B; color: #fff; border: 2px solid #005C4B; }
    .btn-save-main:hover { background: #004a3c; color: #fff; border-color: #004a3c; }
    .btn-export-outline { background: #fff; color: #005C4B; border: 2px solid #005C4B; }
    .btn-export-outline:hover { background: #005C4B; color: #fff; }
    .bottom-form { margin: 0; display: flex; }
    .bottom-form .btn-save-main { width: 100%; }

    @media (max-width: 1024px) {
        .info-bar { width: 100%; }
        .scan-layout { grid-template-columns: 1fr 1fr; }
        .scan-panel { grid-column: 1 / -1; }
        .camera-stage { width: 84%; max-width: 420px; }
        .bottom-actions { grid-column: 1 / -1; }
    }

    @media (max-width: 767.98px) {
        .scan-layout { grid-template-columns: 1fr; }
        .scan-panel { grid-column: auto; }
        .btn-stop { max-width: 100%; }
        .bottom-actions {
            grid-column: 1 / -1;
            flex-direction: column;
        }
        .bottom-actions a,
        .bottom-actions .bottom-form { width: 100%; }
    }

    @media (max-width: 575.98px) {
        .info-bar {
            width: 100%;
            grid-template-columns: 50px 1fr 1fr;
            gap: 8px;
            padding: 12px;
            min-height: 0;
            border-radius: 20px;
            margin-bottom: 16px;
        }
        .back-circle { width: 46px; height: 46px; font-size: 1rem; }
        .info-item {
            padding: 0 2px;
            gap: 4px;
            flex-direction: column;
            text-align: center;
        }
        .info-item--tanggal {
            grid-column: 1 / -1;
            border-left: none !important;
            border-top: 1px solid #B6B6B6;
            padding-top: 9px;
            padding-left: 0;
        }
        .info-icon { width: 34px; height: 34px; border-radius: 50%; font-size: 0.8rem; }
        .info-label { font-size: 0.72rem; }
        .info-value { font-size: 0.82rem; }
        .scan-heading { font-size: 1rem; }
    }

    /* Tampilan HP: sidebar horizontal agar konten scan tidak tertutup. */
    @media (max-width: 991.98px) {
        .sidebar-toggle { display: none; }
        .scan-absensi-page .sidebar {
            position: static;
            width: 100%;
            height: auto;
            padding-top: 0;
            flex-direction: row;
            align-items: center;
            overflow-x: auto;
            transform: none;
        }
        .scan-absensi-page .sidebar .brand {
            padding: 12px 16px;
            white-space: nowrap;
            flex-shrink: 0;
            font-size: 0.95rem;
        }
        .scan-absensi-page .sidebar .brand i {
            width: 36px;
            height: 36px;
            font-size: 0.95rem !important;
        }
        .scan-absensi-page .sidebar-profile { display: none; }
        .scan-absensi-page .sidebar .menu {
            display: flex;
            flex-direction: row;
            align-items: center;
            margin: 0;
            padding: 0 8px;
        }
        .scan-absensi-page .sidebar .menu li { margin-bottom: 0; }
        .scan-absensi-page .sidebar .menu li a,
        .scan-absensi-page .sidebar .menu li button {
            padding: 12px 10px;
            white-space: nowrap;
            border-radius: 8px;
            margin-right: 0;
            font-size: 0.9rem;
            gap: 8px;
        }
        .scan-absensi-page .sidebar .menu li i { width: auto; font-size: 1rem; }
        .scan-absensi-page .main-content { margin-left: 0; }
        .scan-absensi-page .topbar {
            min-height: 70px;
            padding: 12px 16px;
        }
        .scan-absensi-page .topbar .date { font-size: 1rem; }
        .scan-absensi-page .content-area { padding: 14px; }
    }

    @media (max-width: 480px) {
        .topbar-email { display: none; }
        .topbar-actions { gap: 12px; }
        .topbar-user { min-width: 0; }
        .topbar-bell { font-size: 1.25rem; }
        .topbar-avatar { width: 36px; height: 36px; }
    }

    @media (max-width: 575.98px) {
        .scan-absensi-page .sidebar .brand-text { display: none; }
    }
</style>

<div class="scan-page">
    <div class="info-bar">
        <a href="{{ $backUrl }}" class="back-circle" aria-label="Kembali ke pertemuan">
            <i class="fa-solid fa-arrow-left"></i>
        </a>

        <div class="info-item">
            <span class="info-icon"><i class="fa-solid fa-door-open"></i></span>
            <div class="info-text">
                <div class="info-label">Kelas</div>
                <div class="info-value">{{ $jadwal->kelas }}</div>
            </div>
        </div>

        <div class="info-item">
            <span class="info-icon"><i class="fa-solid fa-door-open"></i></span>
            <div class="info-text">
                <div class="info-label">Mata Pelajaran</div>
                <div class="info-value">{{ $jadwal->mata_pelajaran }}</div>
            </div>
        </div>

        <div class="info-item info-item--tanggal">
            <span class="info-icon"><i class="fa-solid fa-door-open"></i></span>
            <div class="info-text">
                <div class="info-label">Tanggal</div>
                <div class="info-value">{{ \Carbon\Carbon::parse($pertemuan->tanggal)->locale('id')->isoFormat('D MMM YYYY') }}</div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="scan-flash scan-flash-success" role="status">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="scan-flash scan-flash-error" role="alert">{{ session('error') }}</div>
    @endif

    <div class="scan-layout">
        <section class="panel scan-panel">
            <div class="scan-trigger" id="btn-start" role="button" tabindex="0" aria-label="Mulai kamera untuk memindai QR Code santri">
            <div class="camera-stage" id="camera-stage">
                <video id="qr-video" playsinline muted></video>

                <div class="camera-placeholder" id="camera-placeholder">
                    <svg class="qr-illustration" viewBox="1 1 25 25" aria-hidden="true" focusable="false" shape-rendering="crispEdges">
                        <rect width="27" height="27" fill="#fff"/>
                        <g fill="#005C4B"><rect x="1" y="1" width="7" height="1"/><rect x="11" y="1" width="1" height="1"/><rect x="15" y="1" width="1" height="1"/><rect x="19" y="1" width="7" height="1"/><rect x="1" y="2" width="1" height="1"/><rect x="7" y="2" width="1" height="1"/><rect x="13" y="2" width="5" height="1"/><rect x="19" y="2" width="1" height="1"/><rect x="25" y="2" width="1" height="1"/><rect x="1" y="3" width="1" height="1"/><rect x="3" y="3" width="3" height="1"/><rect x="7" y="3" width="1" height="1"/><rect x="12" y="3" width="2" height="1"/><rect x="16" y="3" width="1" height="1"/><rect x="19" y="3" width="1" height="1"/><rect x="21" y="3" width="3" height="1"/><rect x="25" y="3" width="1" height="1"/><rect x="1" y="4" width="1" height="1"/><rect x="3" y="4" width="3" height="1"/><rect x="7" y="4" width="1" height="1"/><rect x="12" y="4" width="1" height="1"/><rect x="15" y="4" width="2" height="1"/><rect x="19" y="4" width="1" height="1"/><rect x="21" y="4" width="3" height="1"/><rect x="25" y="4" width="1" height="1"/><rect x="1" y="5" width="1" height="1"/><rect x="3" y="5" width="3" height="1"/><rect x="7" y="5" width="1" height="1"/><rect x="9" y="5" width="3" height="1"/><rect x="13" y="5" width="1" height="1"/><rect x="17" y="5" width="1" height="1"/><rect x="19" y="5" width="1" height="1"/><rect x="21" y="5" width="3" height="1"/><rect x="25" y="5" width="1" height="1"/><rect x="1" y="6" width="1" height="1"/><rect x="7" y="6" width="1" height="1"/><rect x="9" y="6" width="1" height="1"/><rect x="11" y="6" width="6" height="1"/><rect x="19" y="6" width="1" height="1"/><rect x="25" y="6" width="1" height="1"/><rect x="1" y="7" width="7" height="1"/><rect x="9" y="7" width="1" height="1"/><rect x="11" y="7" width="1" height="1"/><rect x="13" y="7" width="1" height="1"/><rect x="15" y="7" width="1" height="1"/><rect x="17" y="7" width="1" height="1"/><rect x="19" y="7" width="7" height="1"/><rect x="10" y="8" width="1" height="1"/><rect x="15" y="8" width="1" height="1"/><rect x="17" y="8" width="1" height="1"/><rect x="2" y="9" width="1" height="1"/><rect x="4" y="9" width="1" height="1"/><rect x="6" y="9" width="3" height="1"/><rect x="13" y="9" width="1" height="1"/><rect x="17" y="9" width="2" height="1"/><rect x="20" y="9" width="3" height="1"/><rect x="24" y="9" width="2" height="1"/><rect x="1" y="10" width="1" height="1"/><rect x="3" y="10" width="4" height="1"/><rect x="9" y="10" width="3" height="1"/><rect x="13" y="10" width="1" height="1"/><rect x="15" y="10" width="1" height="1"/><rect x="22" y="10" width="2" height="1"/><rect x="25" y="10" width="1" height="1"/><rect x="1" y="11" width="2" height="1"/><rect x="4" y="11" width="4" height="1"/><rect x="9" y="11" width="2" height="1"/><rect x="12" y="11" width="1" height="1"/><rect x="17" y="11" width="2" height="1"/><rect x="21" y="11" width="2" height="1"/><rect x="25" y="11" width="1" height="1"/><rect x="2" y="12" width="1" height="1"/><rect x="4" y="12" width="1" height="1"/><rect x="8" y="12" width="4" height="1"/><rect x="14" y="12" width="1" height="1"/><rect x="18" y="12" width="2" height="1"/><rect x="23" y="12" width="3" height="1"/><rect x="2" y="13" width="1" height="1"/><rect x="4" y="13" width="6" height="1"/><rect x="11" y="13" width="4" height="1"/><rect x="17" y="13" width="1" height="1"/><rect x="19" y="13" width="2" height="1"/><rect x="23" y="13" width="1" height="1"/><rect x="25" y="13" width="1" height="1"/><rect x="8" y="14" width="1" height="1"/><rect x="10" y="14" width="1" height="1"/><rect x="12" y="14" width="2" height="1"/><rect x="18" y="14" width="1" height="1"/><rect x="20" y="14" width="2" height="1"/><rect x="24" y="14" width="1" height="1"/><rect x="1" y="15" width="2" height="1"/><rect x="4" y="15" width="4" height="1"/><rect x="9" y="15" width="1" height="1"/><rect x="13" y="15" width="1" height="1"/><rect x="16" y="15" width="4" height="1"/><rect x="21" y="15" width="1" height="1"/><rect x="25" y="15" width="1" height="1"/><rect x="2" y="16" width="1" height="1"/><rect x="5" y="16" width="1" height="1"/><rect x="9" y="16" width="2" height="1"/><rect x="12" y="16" width="1" height="1"/><rect x="16" y="16" width="4" height="1"/><rect x="23" y="16" width="1" height="1"/><rect x="1" y="17" width="7" height="1"/><rect x="9" y="17" width="1" height="1"/><rect x="11" y="17" width="4" height="1"/><rect x="17" y="17" width="5" height="1"/><rect x="23" y="17" width="3" height="1"/><rect x="10" y="18" width="3" height="1"/><rect x="15" y="18" width="3" height="1"/><rect x="21" y="18" width="1" height="1"/><rect x="25" y="18" width="1" height="1"/><rect x="1" y="19" width="7" height="1"/><rect x="9" y="19" width="1" height="1"/><rect x="11" y="19" width="1" height="1"/><rect x="13" y="19" width="2" height="1"/><rect x="17" y="19" width="1" height="1"/><rect x="19" y="19" width="1" height="1"/><rect x="21" y="19" width="1" height="1"/><rect x="23" y="19" width="1" height="1"/><rect x="1" y="20" width="1" height="1"/><rect x="7" y="20" width="1" height="1"/><rect x="9" y="20" width="1" height="1"/><rect x="17" y="20" width="1" height="1"/><rect x="21" y="20" width="1" height="1"/><rect x="25" y="20" width="1" height="1"/><rect x="1" y="21" width="1" height="1"/><rect x="3" y="21" width="3" height="1"/><rect x="7" y="21" width="1" height="1"/><rect x="12" y="21" width="1" height="1"/><rect x="15" y="21" width="7" height="1"/><rect x="24" y="21" width="2" height="1"/><rect x="1" y="22" width="1" height="1"/><rect x="3" y="22" width="3" height="1"/><rect x="7" y="22" width="1" height="1"/><rect x="11" y="22" width="2" height="1"/><rect x="16" y="22" width="4" height="1"/><rect x="21" y="22" width="2" height="1"/><rect x="24" y="22" width="2" height="1"/><rect x="1" y="23" width="1" height="1"/><rect x="3" y="23" width="3" height="1"/><rect x="7" y="23" width="1" height="1"/><rect x="9" y="23" width="1" height="1"/><rect x="12" y="23" width="3" height="1"/><rect x="18" y="23" width="1" height="1"/><rect x="20" y="23" width="1" height="1"/><rect x="22" y="23" width="2" height="1"/><rect x="25" y="23" width="1" height="1"/><rect x="1" y="24" width="1" height="1"/><rect x="7" y="24" width="1" height="1"/><rect x="10" y="24" width="2" height="1"/><rect x="14" y="24" width="1" height="1"/><rect x="17" y="24" width="1" height="1"/><rect x="21" y="24" width="5" height="1"/><rect x="1" y="25" width="7" height="1"/><rect x="9" y="25" width="2" height="1"/><rect x="19" y="25" width="5" height="1"/></g>
                    </svg>
                </div>

                <div class="scan-frame"></div>
            </div>

            <svg class="camera-outline" viewBox="0 0 48 40" fill="none" aria-hidden="true" focusable="false">
                <rect x="4" y="10" width="40" height="27" rx="9" stroke="currentColor" stroke-width="3.2"/>
                <path d="M16 10l2.6-4.6A3 3 0 0 1 21.2 4h5.6a3 3 0 0 1 2.6 1.4L32 10" stroke="currentColor" stroke-width="3.2" stroke-linejoin="round"/>
                <circle cx="24" cy="23.5" r="7.2" stroke="currentColor" stroke-width="3.2"/>
            </svg>

            <h2 class="scan-heading">Scan QR Code</h2>
            </div>

            <p class="scan-copy">Arahkan kamera ke Barcode Santri untuk melakukan Absensi</p>

            <button type="button" id="btn-stop" class="btn-stop d-none">
                <i class="fa-solid fa-stop"></i> Hentikan Kamera
            </button>

            <div id="scan-alert" class="scan-alert d-none" role="alert"></div>

            <div id="camera-fallback" class="camera-fallback d-none" role="alert">
                <div id="camera-fallback-message"></div>
                <a href="{{ $manualUrl }}" class="btn-manual-small">
                    <i class="fa-solid fa-keyboard"></i> Gunakan Absensi Manual
                </a>
            </div>
        </section>

        <section class="panel table-panel">
            <div class="panel-head">
                <h3 class="panel-title">Teridentifikasi Hadir</h3>
            </div>

            <div class="table-wrap">
                <table class="scan-table">
                    <colgroup>
                        <col style="width: 52px">
                        <col>
                        <col style="width: 84px">
                    </colgroup>
                    <thead>
                        <tr>
                            <th class="col-no">No</th>
                            <th>Nama</th>
                            <th class="col-status">Status</th>
                        </tr>
                    </thead>
                    <tbody id="table-hadir-body">
                        @forelse($santriHadir as $s)
                            <tr data-santri-id="{{ $s->id }}">
                                <td class="col-no nomor">{{ $loop->iteration }}</td>
                                <td class="col-nama">{{ $s->nama }}</td>
                                <td class="col-status">
                                    <span class="status-pill status-hadir">
                                        <i class="fa-solid fa-check"></i> Hadir
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr class="empty-row">
                                <td colspan="3" class="empty-cell">Belum ada santri hadir.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="table-fill" aria-hidden="true"></div>
            </div>
        </section>

        <section class="panel table-panel">
            <div class="panel-head">
                <h3 class="panel-title">Tidak Hadir Hari Ini</h3>
            </div>

            <div class="table-wrap">
                <table class="scan-table">
                    <colgroup>
                        <col style="width: 44px">
                        <col>
                        <col style="width: 108px">
                    </colgroup>
                    <thead>
                        <tr>
                            <th class="col-no">No</th>
                            <th>Nama</th>
                            <th class="col-status">Status</th>
                        </tr>
                    </thead>
                    <tbody id="table-tidak-hadir-body">
                        @forelse($santriBelumHadir as $s)
                            @php $statusSantri = $absensiBySantri[$s->id]->status ?? null; @endphp
                            <tr data-santri-id="{{ $s->id }}">
                                <td class="col-no nomor">{{ $loop->iteration }}</td>
                                <td class="col-nama">{{ $s->nama }}</td>
                                <td class="col-status">
                                    @if($statusSantri === 'Izin')
                                        <span class="status-pill status-izin">Izin</span>
                                    @elseif($statusSantri === 'Sakit')
                                        <span class="status-pill status-sakit">Sakit</span>
                                    @elseif($statusSantri === 'Alfa')
                                        <span class="status-pill status-alfa">Alfa</span>
                                    @else
                                        <span class="status-pill status-belum">Belum Absen</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr class="empty-row">
                                <td colspan="3" class="empty-cell">Semua santri sudah hadir.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="table-fill" aria-hidden="true"></div>
            </div>
        </section>

        <div class="bottom-actions">
            <form method="POST" action="{{ route('guru.absensi.simpan', [$jadwal->id, $pertemuan->id]) }}" class="bottom-form" id="form-simpan-absensi">
                @csrf
                <button type="submit" class="btn-save-main" id="btn-simpan-absensi">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Absensi
                </button>
            </form>
            <a href="{{ route('guru.absensi.export', [$jadwal->id, $pertemuan->id]) }}" target="_blank" rel="noopener" class="btn-export-outline">
                <i class="fa-solid fa-download"></i> Export
            </a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="/vendor/qr-scanner/qr-scanner.legacy.min.js"></script>
<script>
(function () {
    const scanUrl = @json($scanUrl);
    const csrfToken = @json($csrfToken);
    const video = document.getElementById('qr-video');
    const cameraStage = document.getElementById('camera-stage');
    const btnStart = document.getElementById('btn-start');
    const btnStop = document.getElementById('btn-stop');
    const alertBox = document.getElementById('scan-alert');
    const fallbackBox = document.getElementById('camera-fallback');
    const fallbackMessage = document.getElementById('camera-fallback-message');

    let scanner = null;
    let processing = false;
    let lastCode = '';
    let lastScanAt = 0;

    function showAlert(type, message) {
        alertBox.className = 'scan-alert scan-alert-' + type;
        alertBox.textContent = message;
        alertBox.classList.remove('d-none');
    }

    function showFallback(message) {
        fallbackMessage.textContent = message;
        fallbackBox.classList.remove('d-none');
        cameraStage.classList.remove('is-active');
        btnStop.classList.add('d-none');
        btnStart.setAttribute('aria-label', 'Coba nyalakan kamera lagi untuk memindai QR Code santri');
    }

    function renumber(tableBodyId) {
        const rows = document.querySelectorAll('#' + tableBodyId + ' tr[data-santri-id]');
        rows.forEach(function (row, index) {
            const nomor = row.querySelector('.nomor');
            if (nomor) {
                nomor.textContent = index + 1;
            }
        });
    }

    function removeEmptyRow(tableBodyId) {
        const empty = document.querySelector('#' + tableBodyId + ' .empty-row');
        if (empty) {
            empty.remove();
        }
    }

    function markHadir(santri) {
        if (!santri || !santri.id) {
            return;
        }

        const rowBelum = document.querySelector('#table-tidak-hadir-body tr[data-santri-id="' + santri.id + '"]');
        if (rowBelum) {
            rowBelum.remove();
        }

        if (document.querySelector('#table-hadir-body tr[data-santri-id="' + santri.id + '"]')) {
            return;
        }

        removeEmptyRow('table-hadir-body');

        const row = document.createElement('tr');
        row.dataset.santriId = santri.id;

        const nomor = document.createElement('td');
        nomor.className = 'col-no nomor';

        const nama = document.createElement('td');
        nama.className = 'col-nama';
        nama.textContent = santri.nama || '-';

        const status = document.createElement('td');
        status.className = 'col-status';
        const badge = document.createElement('span');
        badge.className = 'status-pill status-hadir';
        badge.innerHTML = '<i class="fa-solid fa-check"></i> Hadir';
        status.appendChild(badge);

        row.appendChild(nomor);
        row.appendChild(nama);
        row.appendChild(status);
        document.getElementById('table-hadir-body').appendChild(row);

        renumber('table-hadir-body');
        renumber('table-tidak-hadir-body');

        if (!document.querySelector('#table-tidak-hadir-body tr[data-santri-id]')) {
            const body = document.getElementById('table-tidak-hadir-body');
            const empty = document.createElement('tr');
            empty.className = 'empty-row';
            const cell = document.createElement('td');
            cell.colSpan = 3;
            cell.className = 'empty-cell';
            cell.textContent = 'Semua santri sudah hadir.';
            empty.appendChild(cell);
            body.appendChild(empty);
        }
    }

    async function submitScan(qr) {
        try {
            const response = await fetch(scanUrl, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ qr: qr })
            });

            const text = await response.text();
            let data = null;

            try {
                data = JSON.parse(text);
            } catch (error) {
                data = null;
            }

            if (!data) {
                showAlert('danger', 'Sesi berakhir atau respons server tidak valid. Muat ulang halaman.');
                return;
            }

            if (data.status === 'success') {
                showAlert('success', data.message || 'Absensi berhasil.');
                markHadir(data.santri);
            } else if (data.status === 'info') {
                showAlert('warning', data.message || 'Santri sudah absen.');
            } else {
                showAlert('danger', data.message || 'Absensi gagal.');
            }
        } catch (error) {
            showAlert('danger', 'Tidak dapat menghubungi server. Periksa koneksi lalu coba lagi.');
        } finally {
            setTimeout(function () {
                processing = false;
            }, 800);
        }
    }

    function onScan(result) {
        const code = typeof result === 'string' ? result : (result && result.data ? result.data : '');
        if (!code || processing) {
            return;
        }

        const now = Date.now();
        if (code === lastCode && (now - lastScanAt) < 3000) {
            return;
        }

        lastCode = code;
        lastScanAt = now;
        processing = true;
        submitScan(code);
    }

    function handleCameraError(error) {
        const name = error && error.name ? error.name : '';
        let message = 'Kamera tidak dapat diakses. Gunakan Absensi Manual.';

        if (name === 'NotAllowedError' || name === 'PermissionDeniedError') {
            message = 'Akses kamera ditolak. Izinkan kamera di pengaturan browser, atau gunakan Absensi Manual.';
        } else if (name === 'NotFoundError' || name === 'DevicesNotFoundError') {
            message = 'Kamera tidak ditemukan. Gunakan Absensi Manual.';
        } else if (name === 'NotReadableError' || name === 'TrackStartError') {
            message = 'Kamera sedang dipakai aplikasi lain. Tutup aplikasi tersebut atau gunakan Absensi Manual.';
        } else if (name === 'SecurityError') {
            message = 'Kamera hanya dapat dipakai melalui HTTPS. Buka halaman ini lewat HTTPS atau gunakan Absensi Manual.';
        }

        showFallback(message);
    }

    async function startCamera() {
        if (cameraStage.classList.contains('is-active')) {
            return;
        }

        if (!window.isSecureContext || !navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            showFallback('Kamera hanya dapat dipakai melalui HTTPS. Buka halaman ini lewat HTTPS atau gunakan Absensi Manual.');
            return;
        }

        if (typeof QrScanner === 'undefined') {
            showFallback('Library scanner tidak termuat. Muat ulang halaman atau gunakan Absensi Manual.');
            return;
        }

        fallbackBox.classList.add('d-none');

        try {
            if (!scanner) {
                scanner = new QrScanner(video, onScan, {
                    preferredCamera: 'environment',
                    maxScansPerSecond: 10,
                    returnDetailedScanResult: true
                });
            }

            await scanner.start();
            cameraStage.classList.add('is-active');
            btnStop.classList.remove('d-none');
            btnStart.setAttribute('aria-label', 'Kamera aktif. Arahkan ke QR Code santri.');
            showAlert('info', 'Kamera aktif. Arahkan ke QR Code santri.');
        } catch (error) {
            handleCameraError(error);
        }
    }

    function stopCamera() {
        if (scanner) {
            scanner.stop();
        }
        cameraStage.classList.remove('is-active');
        btnStop.classList.add('d-none');
        btnStart.setAttribute('aria-label', 'Mulai kamera untuk memindai QR Code santri');
        showAlert('info', 'Kamera dihentikan.');
    }

    btnStart.addEventListener('click', startCamera);
    btnStart.addEventListener('keydown', function (event) {
        if (event.key === 'Enter' || event.key === ' ' || event.key === 'Spacebar') {
            event.preventDefault();
            startCamera();
        }
    });
    btnStop.addEventListener('click', stopCamera);

    const formSimpan = document.getElementById('form-simpan-absensi');
    if (formSimpan) {
        formSimpan.addEventListener('submit', function (event) {
            const belumAbsen = document.querySelectorAll(
                '#table-tidak-hadir-body tr[data-santri-id] .status-belum'
            ).length;

            const pesan = belumAbsen > 0
                ? 'Ada ' + belumAbsen + ' santri yang belum absen. Simpan dan tandai mereka sebagai Alfa?'
                : 'Semua santri sudah tercatat. Tidak ada data yang perlu ditambahkan. Tetap simpan?';

            if (!window.confirm(pesan)) {
                event.preventDefault();
            }
        });
    }

    window.addEventListener('pagehide', function () {
        if (scanner) {
            scanner.destroy();
        }
    });
})();
</script>
@endpush
