@extends('layouts.app')

@section('content')
<style>
    /* ==================== Desktop - 18 (96:512) ==================== */
    .absensi-guru-page {
        display: flow-root;
        width: 100%;
        min-width: 0;
        margin: 0;
        padding: 0;
        background: #f9fafc;
        color: #182433;
        font-family: var(--font-family-base);
    }

    /* Header: pil 78x71 @410/144 #e5f4f1, panah 99x99 @393/127, judul @524/144 */
    .absensi-guru-page .page-header {
        display: flex;
        align-items: flex-start;
        gap: calc(36 * var(--u-figma));
        margin: calc(19 * var(--u-figma)) 0 0 calc(-5 * var(--u-figma));
    }
    .absensi-guru-page .page-header .icon-box {
        position: relative;
        display: flex;
        width: calc(78 * var(--u-figma));
        height: calc(71 * var(--u-figma));
        flex: 0 0 calc(78 * var(--u-figma));
        align-items: center;
        justify-content: center;
        padding: 0;
        border: 0;
        border-radius: calc(99 * var(--u-figma));
        background: #e5f4f1;
        color: #0c6b53;
        text-decoration: none;
        transition: background-color .2s;
    }
    .absensi-guru-page .page-header .icon-box:hover { background: #d9eeea; }
    .absensi-guru-page .page-header .icon-box svg {
        position: absolute;
        top: calc(-17 * var(--u-figma));
        left: calc(-17 * var(--u-figma));
        display: block;
        width: calc(99 * var(--u-figma));
        height: calc(99 * var(--u-figma));
        pointer-events: none;
    }
    .absensi-guru-page .page-header .page-title {
        min-width: 0;
        padding-top: calc(6 * var(--u-figma));
    }
    .absensi-guru-page .page-header h1 {
        margin: 0;
        color: #182433;
        font-size: calc(30 * var(--u-figma));
        font-weight: 600;
        line-height: 1.1;
    }
    .absensi-guru-page .page-header p {
        margin: calc(5 * var(--u-figma)) 0 0;
        color: #182433;
        font-size: calc(20 * var(--u-figma));
        font-weight: 600;
        line-height: 1.25;
    }

    .absensi-guru-page .alert {
        margin: calc(14 * var(--u-figma)) calc(10 * var(--u-figma)) 0;
        padding: calc(10 * var(--u-figma)) calc(14 * var(--u-figma));
        border-radius: calc(10 * var(--u-figma));
        font-size: calc(14 * var(--u-figma));
    }

    /* Kartu profil 963x206 @425/245, radius 30, border #dce2e7, shadow hijau */
    .absensi-guru-page .profile-card {
        position: relative;
        width: calc(963 * var(--u-figma));
        height: calc(206 * var(--u-figma));
        margin: calc(30 * var(--u-figma)) 0 0 calc(10 * var(--u-figma));
        border: 0;
        border-radius: calc(30 * var(--u-figma));
        background: #fff;
        box-shadow: inset 0 0 0 calc(1 * var(--u-figma)) #dce2e7, 0 calc(4 * var(--u-figma)) calc(4 * var(--u-figma)) rgba(97, 181, 92, .5);
    }
    .absensi-guru-page .profile-avatar {
        position: absolute;
        top: calc(51.76 * var(--u-figma));
        left: calc(23.55 * var(--u-figma));
        width: calc(105.91 * var(--u-figma));
        height: calc(105.91 * var(--u-figma));
        pointer-events: none;
    }
    .absensi-guru-page .profile-avatar svg {
        display: block;
        width: 100%;
        height: 100%;
    }
    .absensi-guru-page .profile-info {
        position: absolute;
        top: calc(25 * var(--u-figma));
        left: calc(166 * var(--u-figma));
        width: calc(340 * var(--u-figma));
        min-width: 0;
    }
    .absensi-guru-page .profile-name {
        position: relative;
        top: calc(3 * var(--u-figma));
        margin: 0;
        overflow: hidden;
        color: #182433;
        font-size: calc(20 * var(--u-figma));
        font-weight: 700;
        line-height: calc(27 * var(--u-figma));
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .absensi-guru-page .profile-meta {
        margin: calc(5 * var(--u-figma)) 0 0;
        padding: 0;
        list-style: none;
    }
    .absensi-guru-page .profile-meta li {
        position: relative;
        display: flex;
        height: calc(27 * var(--u-figma));
        align-items: center;
        margin: 0;
        padding: 0 0 0 calc(34 * var(--u-figma));
        color: #182433;
        font-size: calc(16 * var(--u-figma));
        font-weight: 600;
        line-height: calc(27 * var(--u-figma));
        white-space: nowrap;
    }
    .absensi-guru-page .meta-icon {
        position: absolute;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .absensi-guru-page .meta-icon svg {
        display: block;
        width: 100%;
        height: 100%;
    }
    .absensi-guru-page .meta-icon-id-card {
        top: calc(4 * var(--u-figma));
        left: calc(1 * var(--u-figma));
        width: calc(23.6 * var(--u-figma));
        height: calc(23.6 * var(--u-figma));
    }
    .absensi-guru-page .meta-icon-calendar {
        top: calc(6 * var(--u-figma));
        left: calc(3 * var(--u-figma));
        width: calc(19.26 * var(--u-figma));
        height: calc(19.26 * var(--u-figma));
    }
    .absensi-guru-page .meta-icon-room {
        top: calc(7 * var(--u-figma));
        left: 0;
        width: calc(21.4 * var(--u-figma));
        height: calc(21.4 * var(--u-figma));
    }
    .absensi-guru-page .meta-icon-storage {
        top: calc(5 * var(--u-figma));
        left: calc(2 * var(--u-figma));
        width: calc(17.12 * var(--u-figma));
        height: calc(17.12 * var(--u-figma));
    }
    .absensi-guru-page .meta-icon-clock {
        top: calc(3 * var(--u-figma));
        left: calc(2 * var(--u-figma));
        width: calc(18.19 * var(--u-figma));
        height: calc(18.19 * var(--u-figma));
    }

    /* Tombol Export 245x54 @1109/377 (relatif kartu: kanan 34, atas 132) */
    .absensi-guru-page .profile-actions {
        position: absolute;
        top: calc(132 * var(--u-figma));
        right: calc(34 * var(--u-figma));
        display: flex;
        align-items: center;
    }
    .absensi-guru-page .profile-export {
        display: inline-flex;
        width: calc(245 * var(--u-figma));
        height: calc(54 * var(--u-figma));
        flex: 0 0 calc(245 * var(--u-figma));
        align-items: center;
        justify-content: flex-start;
        gap: calc(23 * var(--u-figma));
        margin: 0;
        padding: 0 0 0 calc(53 * var(--u-figma));
        border-style: solid;
        border-width: max(2px, calc(2 * var(--u-figma)));
        border-color: #0c6b53;
        border-radius: calc(7 * var(--u-figma));
        background: #e5f4f1;
        color: #0c6b53;
        font-family: var(--font-family-base);
        font-size: calc(20 * var(--u-figma));
        font-weight: 600;
        line-height: calc(28 * var(--u-figma));
        text-decoration: none;
        transition: background-color .2s;
    }
    .absensi-guru-page .profile-export:hover { background: #d9eeea; color: #0c6b53; }
    .absensi-guru-page .profile-export-icon {
        display: flex;
        width: calc(45 * var(--u-figma));
        height: calc(45 * var(--u-figma));
        flex: 0 0 calc(45 * var(--u-figma));
        align-items: center;
        justify-content: center;
    }
    .absensi-guru-page .profile-export-icon svg {
        position: relative;
        top: calc(1 * var(--u-figma));
        display: block;
        width: calc(45 * var(--u-figma));
        height: calc(45 * var(--u-figma));
    }
    /* Kartu tabel 963 @425/474, radius 10, shadow hijau */
    .absensi-guru-page .table-card {
        width: calc(963 * var(--u-figma));
        margin: calc(23 * var(--u-figma)) 0 0 calc(10 * var(--u-figma));
        overflow: hidden;
        border: 0;
        border-radius: calc(10 * var(--u-figma));
        background: #fff;
        box-shadow: 0 calc(4 * var(--u-figma)) calc(4 * var(--u-figma)) rgba(97, 181, 92, .5);
    }
    .absensi-guru-page .table-responsive {
        overflow-x: auto;
        overflow-y: visible;
    }
    .absensi-guru-page .attendance-table {
        width: calc(963 * var(--u-figma));
        margin: 0;
        border-collapse: collapse;
        border-spacing: 0;
        table-layout: fixed;
        background: #fff;
    }
    .absensi-guru-page .attendance-table.is-empty { width: 100%; }
    .absensi-guru-page .attendance-table thead tr { height: calc(77 * var(--u-figma)); }
    .absensi-guru-page .attendance-table thead th {
        height: calc(77 * var(--u-figma));
        margin: 0;
        padding: 0;
        border: 0;
        background: #f1f7f5;
        box-shadow: none;
        color: #0c6b53;
        font-family: var(--font-family-base);
        font-size: calc(19 * var(--u-figma));
        font-weight: 700;
        line-height: 1.2;
        text-align: left;
        vertical-align: middle;
        white-space: nowrap;
    }
    .absensi-guru-page .attendance-table thead th .th-label {
        position: relative;
        top: calc(5 * var(--u-figma));
        display: inline-block;
    }
    .absensi-guru-page .attendance-table thead th:nth-child(3) .th-label,
    .absensi-guru-page .attendance-table thead th:nth-child(4) .th-label { top: calc(3 * var(--u-figma)); }
    .absensi-guru-page .attendance-table thead th:nth-child(5) .th-label { top: calc(2 * var(--u-figma)); }
    .absensi-guru-page .attendance-table th:nth-child(1) { width: calc(177 * var(--u-figma)); padding-left: calc(19 * var(--u-figma)); }
    .absensi-guru-page .attendance-table th:nth-child(2) { width: calc(205 * var(--u-figma)); padding-left: calc(1 * var(--u-figma)); }
    .absensi-guru-page .attendance-table th:nth-child(3) { width: calc(205 * var(--u-figma)); padding-left: calc(31 * var(--u-figma)); }
    .absensi-guru-page .attendance-table th:nth-child(4) { width: calc(220 * var(--u-figma)); padding-left: calc(30 * var(--u-figma)); }
    .absensi-guru-page .attendance-table th:nth-child(5) { width: calc(156 * var(--u-figma)); padding-left: calc(14 * var(--u-figma)); }
    .absensi-guru-page .attendance-table td:nth-child(1) { width: calc(177 * var(--u-figma)); padding-left: calc(61 * var(--u-figma)); }
    .absensi-guru-page .attendance-table td:nth-child(2) { width: calc(205 * var(--u-figma)); }
    .absensi-guru-page .attendance-table td:nth-child(3) { width: calc(205 * var(--u-figma)); }
    .absensi-guru-page .attendance-table td:nth-child(4) { width: calc(220 * var(--u-figma)); }
    .absensi-guru-page .attendance-table td:nth-child(5) { width: calc(156 * var(--u-figma)); }

    .absensi-guru-page .attendance-table tbody tr { height: calc(63 * var(--u-figma)); }
    .absensi-guru-page .attendance-table tbody tr:first-child { height: calc(66 * var(--u-figma)); }
    .absensi-guru-page .attendance-table tbody td {
        height: calc(63 * var(--u-figma));
        margin: 0;
        padding: 0;
        border: 0;
        background-color: #fff;
        background-image: linear-gradient(#e9edf0, #e9edf0);
        background-repeat: no-repeat;
        background-position: left bottom;
        background-size: 100% max(2px, calc(2 * var(--u-figma)));
        box-shadow: none;
        color: #182433;
        font-family: var(--font-family-base);
        font-size: calc(16 * var(--u-figma));
        font-weight: 600;
        line-height: 1.2;
        text-align: left;
        vertical-align: middle;
        white-space: nowrap;
    }
    .absensi-guru-page .attendance-table tbody tr:first-child td { height: calc(66 * var(--u-figma)); }
    .absensi-guru-page .attendance-table tbody td:first-child {
        background-position-x: calc(5 * var(--u-figma));
        background-size: calc(100% - 5 * var(--u-figma)) max(2px, calc(2 * var(--u-figma)));
    }
    .absensi-guru-page .attendance-table tbody td:last-child {
        background-size: calc(100% - 5 * var(--u-figma)) max(2px, calc(2 * var(--u-figma)));
    }
    .absensi-guru-page .attendance-table tbody td.empty-row {
        height: auto;
        padding: calc(24 * var(--u-figma));
        background-image: none;
        color: #64716d;
        text-align: center;
    }
    .absensi-guru-page .attendance-table tbody tr:first-child td.empty-row { height: auto; }
    .absensi-guru-page .badge-hadir,
    .absensi-guru-page .badge-tidak,
    .absensi-guru-page .badge-belum {
        display: inline-flex;
        width: calc(144 * var(--u-figma));
        height: calc(39 * var(--u-figma));
        align-items: center;
        justify-content: center;
        border-radius: calc(25 * var(--u-figma));
        font-size: calc(16 * var(--u-figma));
        font-weight: 600;
        line-height: 1;
    }
    .absensi-guru-page .badge-hadir { background: #e6f8ec; color: #096147; }
    .absensi-guru-page .badge-tidak { background: #fee2e2; color: #a51f23; }
    .absensi-guru-page .badge-belum { background: #eef2f6; color: #465362; }
    .absensi-guru-page .btn-detail {
        display: inline-flex;
        width: calc(74 * var(--u-figma));
        height: calc(34 * var(--u-figma));
        align-items: center;
        justify-content: center;
        margin: 0;
        padding: 0;
        border: 0;
        border-radius: calc(7 * var(--u-figma));
        background: #e5f4f1;
        color: #0c6b53;
        font-family: var(--font-family-base);
        font-size: calc(15 * var(--u-figma));
        font-weight: 600;
        line-height: 1;
        cursor: pointer;
        transition: background-color .2s;
    }
    .absensi-guru-page .btn-detail:hover { background: #d4ede7; }

    /* Pagination: kotak 35x33 border #000 radius 2, gap 7, grup 10px kiri dari tengah kartu (Figma) */
    .absensi-guru-page .pagination-row {
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0;
        padding: calc(14 * var(--u-figma)) calc(20 * var(--u-figma)) calc(20 * var(--u-figma)) 0;
        background: #fff;
    }
    .absensi-guru-page .pagination-controls {
        display: flex;
        align-items: center;
        gap: calc(7 * var(--u-figma));
    }
    .absensi-guru-page .page-box {
        display: inline-flex;
        width: calc(35 * var(--u-figma));
        min-width: calc(35 * var(--u-figma));
        height: calc(33 * var(--u-figma));
        flex: 0 0 calc(35 * var(--u-figma));
        align-items: center;
        justify-content: center;
        padding: 0;
        border: max(1px, calc(1 * var(--u-figma))) solid #000;
        border-radius: calc(2 * var(--u-figma));
        background: #fff;
        color: #182433;
        font-family: var(--font-family-base);
        font-size: calc(18 * var(--u-figma));
        font-weight: 500;
        line-height: 1;
        text-decoration: none;
    }
    .absensi-guru-page a.page-box:hover { background: #f1f7f5; color: #182433; }
    .absensi-guru-page .page-arrow::before {
        content: '';
        display: block;
        width: calc(11 * var(--u-figma));
        height: calc(20 * var(--u-figma));
        background-color: #465362;
        -webkit-mask-position: center;
        -webkit-mask-repeat: no-repeat;
        -webkit-mask-size: contain;
        mask-position: center;
        mask-repeat: no-repeat;
        mask-size: contain;
    }
    .absensi-guru-page .page-arrow.arrow-prev::before {
        -webkit-mask-image: url("{{ asset('icons/figma/chevron-left.svg') }}");
        mask-image: url("{{ asset('icons/figma/chevron-left.svg') }}");
    }
    .absensi-guru-page .page-arrow.arrow-next::before {
        -webkit-mask-image: url("{{ asset('icons/figma/chevron-right.svg') }}");
        mask-image: url("{{ asset('icons/figma/chevron-right.svg') }}");
    }
    .absensi-guru-page .page-arrow.is-disabled { cursor: default; }
    .absensi-guru-page .page-arrow.is-disabled::before { opacity: .45; }

    /* Sembunyikan scrollbar konten pada desktop agar lebar efektif tidak berkurang */
    @media (min-width: 1024px) {
        .content-area:has(.absensi-guru-page) {
            padding-bottom: calc(17 * var(--u-figma));
            scrollbar-width: none;
            -ms-overflow-style: none;
        }
        .content-area:has(.absensi-guru-page)::-webkit-scrollbar { display: none; }
    }

    @media (max-width: 1023.98px) {
        .absensi-guru-page .page-header { gap: 14px; margin: 0 0 24px; }
        .absensi-guru-page .page-header .icon-box { width: 52px; height: 52px; flex-basis: 52px; }
        .absensi-guru-page .page-header .icon-box svg {
            top: 50%;
            left: 50%;
            width: 74px;
            height: 74px;
            transform: translate(calc(-50% - 4.9px), calc(-50% - 0.4px));
        }
        .absensi-guru-page .page-header .page-title { padding-top: 2px; }
        .absensi-guru-page .page-header h1 { font-size: 24px; }
        .absensi-guru-page .page-header p { margin-top: 2px; font-size: 13px; }
        .absensi-guru-page .alert { margin: 0 0 16px; padding: 10px 14px; font-size: 14px; }

        .absensi-guru-page .profile-card {
            display: flex;
            width: 100%;
            height: auto;
            flex-direction: column;
            gap: 16px;
            margin: 0 0 16px;
            padding: 18px 16px;
            border-radius: 20px;
        }
        .absensi-guru-page .profile-avatar { position: static; width: 74px; height: 74px; }
        .absensi-guru-page .profile-info { position: static; width: 100%; }
        .absensi-guru-page .profile-name { position: static; font-size: 18px; line-height: 1.3; }
        .absensi-guru-page .profile-meta { margin-top: 8px; }
        .absensi-guru-page .profile-meta li { height: 26px; padding-left: 30px; font-size: 13px; line-height: 26px; }
        .absensi-guru-page .profile-meta .meta-icon {
            top: 50%;
            left: 0;
            width: 20px;
            height: 20px;
            transform: translateY(-50%);
        }
        .absensi-guru-page .profile-actions {
            position: static;
            width: 100%;
        }
        .absensi-guru-page .profile-export {
            width: 100%;
            height: 48px;
            flex: 0 0 auto;
            justify-content: center;
            gap: 8px;
            padding: 0 14px;
            font-size: 16px;
            line-height: 1.2;
        }
        .absensi-guru-page .profile-export-icon { width: 26px; height: 26px; flex-basis: 26px; }
        .absensi-guru-page .profile-export-icon svg { top: 0; width: 26px; height: 26px; }

        .absensi-guru-page .table-card { width: 100%; margin: 0; border-radius: 14px; }
        .absensi-guru-page .attendance-table { width: 700px; }
        .absensi-guru-page .attendance-table.is-empty { width: 100%; }
        .absensi-guru-page .attendance-table.is-empty thead { display: none; }
        .absensi-guru-page .attendance-table thead tr { height: 56px; }
        .absensi-guru-page .attendance-table thead th { height: 56px; font-size: 14px; }
        .absensi-guru-page .attendance-table thead th:nth-child(1) .th-label,
        .absensi-guru-page .attendance-table thead th:nth-child(2) .th-label,
        .absensi-guru-page .attendance-table thead th:nth-child(3) .th-label,
        .absensi-guru-page .attendance-table thead th:nth-child(4) .th-label,
        .absensi-guru-page .attendance-table thead th:nth-child(5) .th-label { top: 0; }
        .absensi-guru-page .attendance-table th:nth-child(1),
        .absensi-guru-page .attendance-table td:nth-child(1) { width: 110px; }
        .absensi-guru-page .attendance-table th:nth-child(2),
        .absensi-guru-page .attendance-table td:nth-child(2) { width: 140px; }
        .absensi-guru-page .attendance-table th:nth-child(3),
        .absensi-guru-page .attendance-table td:nth-child(3) { width: 130px; }
        .absensi-guru-page .attendance-table th:nth-child(4),
        .absensi-guru-page .attendance-table td:nth-child(4) { width: 190px; }
        .absensi-guru-page .attendance-table th:nth-child(5),
        .absensi-guru-page .attendance-table td:nth-child(5) { width: 130px; }
        .absensi-guru-page .attendance-table th:nth-child(1) { padding-left: 14px; }
        .absensi-guru-page .attendance-table th:nth-child(2) { padding-left: 6px; }
        .absensi-guru-page .attendance-table th:nth-child(3) { padding-left: 14px; }
        .absensi-guru-page .attendance-table th:nth-child(4) { padding-left: 16px; }
        .absensi-guru-page .attendance-table th:nth-child(5) { padding-left: 12px; }
        .absensi-guru-page .attendance-table td:nth-child(1) { padding-left: 0; text-align: center; }
        .absensi-guru-page .attendance-table td:nth-child(2) { padding-left: 6px; }
        .absensi-guru-page .attendance-table td:nth-child(3) { padding-left: 14px; }
        .absensi-guru-page .attendance-table td:nth-child(4) { padding-left: 16px; }
        .absensi-guru-page .attendance-table td:nth-child(5) { padding-left: 12px; }
        .absensi-guru-page .attendance-table tbody tr,
        .absensi-guru-page .attendance-table tbody tr:first-child { height: 54px; }
        .absensi-guru-page .attendance-table tbody td,
        .absensi-guru-page .attendance-table tbody tr:first-child td { height: 54px; font-size: 14px; }
        .absensi-guru-page .badge-hadir,
        .absensi-guru-page .badge-tidak,
        .absensi-guru-page .badge-belum { width: 120px; height: 32px; border-radius: 20px; font-size: 13px; }
        .absensi-guru-page .btn-detail { width: 64px; height: 30px; border-radius: 6px; font-size: 13px; }
        .absensi-guru-page .pagination-row { padding: 12px 0 16px; }
        .absensi-guru-page .pagination-controls { gap: 6px; }
        .absensi-guru-page .page-box {
            width: 32px;
            min-width: 32px;
            height: 32px;
            flex-basis: 32px;
            font-size: 14px;
        }
        .absensi-guru-page .page-arrow::before { width: 9px; height: 17px; }
    }
</style>

<div class="absensi-guru-page">
    <header class="page-header">
        <a href="{{ url('/admin/absensi-guru') }}" class="icon-box" aria-label="Kembali ke daftar guru">
            <svg viewBox="0 0 99 99" fill="none" aria-hidden="true">
                <path d="M72 50H40M54 64L40 50L54 36" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
        </a>
        <div class="page-title">
            <h1>Absensi Guru</h1>
            <p>Kelola Absensi Guru TQA Darussalam</p>
        </div>
    </header>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    <section class="profile-card" aria-label="Informasi guru">
        <div class="profile-avatar" aria-hidden="true">
            <svg viewBox="0 0 106 106" fill="none" aria-hidden="true">
                <path d="M53.0003 97.1664C77.3928 97.1664 97.1669 77.3923 97.1669 52.9998C97.1669 28.6073 77.3928 8.83325 53.0003 8.83325C28.6078 8.83325 8.83374 28.6073 8.83374 52.9998C8.83374 77.3923 28.6078 97.1664 53.0003 97.1664Z" fill="#E5F4F1"></path>
                <g clip-path="url(#clipGuruAvatar)">
                    <path d="M44.1934 58.7043C44.0055 58.7043 43.8176 58.7318 43.6383 58.79C42.6193 59.121 41.5475 59.3333 40.4192 59.3333C39.2909 59.3333 38.2191 59.121 37.1993 58.79C37.02 58.7318 36.8329 58.7043 36.645 58.7043C31.7652 58.7043 27.8125 62.6735 27.8384 67.5596C27.8494 69.6244 29.5471 71.2851 31.6127 71.2851H49.2258C51.2914 71.2851 52.989 69.6244 53 67.5596C53.0259 62.6735 49.0732 58.7043 44.1934 58.7043ZM40.4192 56.1881C44.5882 56.1881 47.9677 52.8086 47.9677 48.6397C47.9677 44.4707 44.5882 41.0912 40.4192 41.0912C36.2503 41.0912 32.8707 44.4707 32.8707 48.6397C32.8707 52.8086 36.2503 56.1881 40.4192 56.1881ZM74.3873 31.0266H44.1934C42.1121 31.0266 40.4192 32.7761 40.4192 34.9258V38.575C42.2607 38.575 43.9654 39.1082 45.4515 39.9747V36.0589H73.1292V58.7043H68.0969V53.672H58.0323V58.7043H52.0376C53.5394 60.0166 54.6418 61.7496 55.1584 63.7366H74.3873C76.4686 63.7366 78.1615 61.9871 78.1615 59.8374V34.9258C78.1615 32.7761 76.4686 31.0266 74.3873 31.0266Z" fill="#0C6B53"></path>
                </g>
                <defs>
                    <clipPath id="clipGuruAvatar">
                        <rect width="50.28" height="40.224" fill="white" transform="translate(27.8383 31.0266) scale(1.00086)"></rect>
                    </clipPath>
                </defs>
            </svg>
        </div>

        <div class="profile-info">
            <h2 class="profile-name">{{ $guru->name }}</h2>
            <ul class="profile-meta">
                <li>
                    <span class="meta-icon meta-icon-id-card" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M13 9H18V11H13V9ZM14 13H18V15H14V13Z" fill="black"></path>
                            <path d="M20.0002 4.00004H4.0002C2.9002 4.00004 2.00021 4.90004 2.00021 6.00004V18C2.00021 19.1 2.9002 20 4.0002 20H20.0002C21.1002 20 22.0002 19.1 22.0002 18V6.00004C22.0002 4.90004 21.1002 4.00004 20.0002 4.00004ZM4.0002 18V6.00004H20.0002V18H4.0002Z" fill="black"></path>
                            <path d="M8.99962 7.99996C8.46919 7.99996 7.96048 8.21067 7.58541 8.58574C7.21034 8.96082 6.99963 9.46952 6.99963 9.99995C6.99963 10.5304 7.21034 11.0391 7.58541 11.4142C7.96048 11.7892 8.46919 11.9999 8.99962 11.9999C9.53005 11.9999 10.0388 11.7892 10.4138 11.4142C10.7889 11.0391 10.9996 10.5304 10.9996 9.99995C10.9996 9.46952 10.7889 8.96082 10.4138 8.58574C10.0388 8.21067 9.53005 7.99996 8.99962 7.99996ZM8.99962 12.9999C7.33962 12.9999 5.99963 14.3399 5.99963 15.9999H11.9996C11.9996 14.3399 10.6596 12.9999 8.99962 12.9999Z" fill="black"></path>
                        </svg>
                    </span>
                    <span>{{ $guru->nip_nik ?: '-' }}</span>
                </li>
                @if ($jadwal)
                    <li>
                        <span class="meta-icon meta-icon-calendar" aria-hidden="true">
                            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                <path opacity="0.2" d="M16.6583 2.88335H3.34165C2.88142 2.88335 2.50832 3.25645 2.50832 3.71668V6.42501C2.50832 6.88524 2.88142 7.25834 3.34165 7.25834H16.6583C17.1185 7.25834 17.4916 6.88524 17.4916 6.42501V3.71668C17.4916 3.25645 17.1185 2.88335 16.6583 2.88335Z" fill="#465362"></path>
                                <path d="M5.00831 2.88335H14.9916C16.3723 2.88335 17.4916 4.00264 17.4916 5.38334V15.3666C17.4916 16.7474 16.3723 17.8666 14.9916 17.8666H5.00831C3.62761 17.8666 2.50832 16.7474 2.50832 15.3666V5.38334C2.50832 4.00264 3.62761 2.88335 5.00831 2.88335Z" stroke-width="1.55794" stroke-linecap="round" stroke-linejoin="round" stroke="#465362"></path>
                                <path d="M6.4086 1.46665V4.29998M13.6419 1.46665V4.29998M17.1419 7.24997H3.19195" stroke-width="1.55794" stroke-linecap="round" stroke-linejoin="round" stroke="#465362"></path>
                                <path d="M6.35813 10.6333C6.35813 10.7438 6.31423 10.8498 6.23609 10.9279C6.15795 11.006 6.05197 11.0499 5.94146 11.0499C5.83095 11.0499 5.72497 11.006 5.64683 10.9279C5.56869 10.8498 5.5248 10.7438 5.5248 10.6333C5.5248 10.5228 5.56869 10.4168 5.64683 10.3387C5.72497 10.2605 5.83095 10.2166 5.94146 10.2166C6.05197 10.2166 6.15795 10.2605 6.23609 10.3387C6.31423 10.4168 6.35813 10.5228 6.35813 10.6333ZM6.35813 14.1666C6.35813 14.2771 6.31423 14.3831 6.23609 14.4612C6.15795 14.5394 6.05197 14.5833 5.94146 14.5833C5.83095 14.5833 5.72497 14.5394 5.64683 14.4612C5.56869 14.3831 5.5248 14.2771 5.5248 14.1666C5.5248 14.0561 5.56869 13.9501 5.64683 13.872C5.72497 13.7938 5.83095 13.7499 5.94146 13.7499C6.05197 13.7499 6.15795 13.7938 6.23609 13.872C6.31423 13.9501 6.35813 14.0561 6.35813 14.1666ZM10.4164 10.6333C10.4164 10.7438 10.3725 10.8498 10.2944 10.9279C10.2163 11.006 10.1103 11.0499 9.99978 11.0499C9.88928 11.0499 9.78329 11.006 9.70515 10.9279C9.62701 10.8498 9.58312 10.7438 9.58312 10.6333C9.58312 10.5228 9.62701 10.4168 9.70515 10.3387C9.78329 10.2605 9.88928 10.2166 9.99978 10.2166C10.1103 10.2166 10.2163 10.2605 10.2944 10.3387C10.3725 10.4168 10.4164 10.5228 10.4164 10.6333ZM10.4164 14.1666C10.4164 14.2771 10.3725 14.3831 10.2944 14.4612C10.2163 14.5394 10.1103 14.5833 9.99978 14.5833C9.88928 14.5833 9.78329 14.5394 9.70515 14.4612C9.62701 14.3831 9.58312 14.2771 9.58312 14.1666C9.58312 14.0561 9.62701 13.9501 9.70515 13.872C9.78329 13.7938 9.88928 13.7499 9.99978 13.7499C10.1103 13.7499 10.2163 13.7938 10.2944 13.872C10.3725 13.9501 10.4164 14.0561 10.4164 14.1666ZM14.4831 10.6333C14.4831 10.7438 14.4392 10.8498 14.3611 10.9279C14.2829 11.006 14.1769 11.0499 14.0664 11.0499C13.9559 11.0499 13.85 11.006 13.7718 10.9279C13.6937 10.8498 13.6498 10.7438 13.6498 10.6333C13.6498 10.5228 13.6937 10.4168 13.7718 10.3387C13.85 10.2605 13.9559 10.2166 14.0664 10.2166C14.1769 10.2166 14.2829 10.2605 14.3611 10.3387C14.4392 10.4168 14.4831 10.5228 14.4831 10.6333Z" fill="#465362" stroke-width="1.55794" stroke-linecap="round" stroke-linejoin="round" stroke="#465362"></path>
                            </svg>
                        </span>
                        <span>{{ $jadwal->hari }}</span>
                    </li>
                    <li>
                        <span class="meta-icon meta-icon-room" aria-hidden="true">
                            <svg viewBox="0 0 22 22" fill="none" aria-hidden="true">
                                <path d="M9.87664 2.90535C9.95536 2.84102 10.0474 2.79495 10.146 2.77046C10.2447 2.74597 10.3476 2.74367 10.4473 2.76373L17.3223 4.13873C17.4781 4.16987 17.6183 4.254 17.719 4.37683C17.8198 4.49966 17.8749 4.6536 17.875 4.81248V17.1833C17.8749 17.3422 17.8198 17.4962 17.719 17.619C17.6183 17.7418 17.4781 17.826 17.3223 17.8571L10.4473 19.2321C10.3476 19.252 10.2447 19.2496 10.146 19.225C10.0474 19.2003 9.95542 19.1541 9.87677 19.0897C9.79813 19.0253 9.73476 18.9442 9.69122 18.8523C9.64769 18.7604 9.62507 18.66 9.62501 18.5583V3.43748M13.75 10.9972C13.75 10.8149 13.6776 10.64 13.5486 10.5111C13.4197 10.3822 13.2448 10.3097 13.0625 10.3097C12.8802 10.3097 12.7053 10.3822 12.5764 10.5111C12.4474 10.64 12.375 10.8149 12.375 10.9972C12.375 11.1796 12.4474 11.3544 12.5764 11.4834C12.7053 11.6123 12.8802 11.6847 13.0625 11.6847C13.2448 11.6847 13.4197 11.6123 13.5486 11.4834C13.6776 11.3544 13.75 11.1796 13.75 10.9972ZM8.25001 4.12498H4.81252C4.63018 4.12498 4.45531 4.19741 4.32638 4.32634C4.19745 4.45527 4.12502 4.63014 4.12502 4.81248V17.1833C4.12502 17.3657 4.19745 17.5405 4.32638 17.6695C4.45531 17.7984 4.63018 17.8708 4.81252 17.8708H8.25001V4.12498ZM9.87664 2.90535C9.79792 2.96989 9.73451 3.0511 9.691 3.14312C9.64748 3.23515 9.62495 3.33568 9.62501 3.43748L9.87664 2.90535Z" fill="black"></path>
                            </svg>
                        </span>
                        <span>{{ $jadwal->kelas }}</span>
                    </li>
                    <li>
                        <span class="meta-icon meta-icon-storage" aria-hidden="true">
                            <svg viewBox="0 0 18 18" fill="none" aria-hidden="true">
                                <path d="M16.5004 3.00002H1.5004V6.00002H16.5004V3.00002ZM4.5004 5.25002H3.0004V3.75002H4.5004V5.25002ZM15.4504 11.1C15.3073 10.9174 15.1254 10.7689 14.9178 10.6652C14.7103 10.5614 14.4824 10.505 14.2504 10.5H8.9989C8.80051 10.5004 8.61036 10.5794 8.47007 10.7197C8.32979 10.86 8.2508 11.0501 8.2504 11.2485V15.7515C8.2508 15.9499 8.32979 16.1401 8.47007 16.2804C8.61036 16.4207 8.80051 16.4996 8.9989 16.5H14.2504C14.4852 16.5118 14.719 16.4628 14.9292 16.3576C15.1394 16.2525 15.319 16.0949 15.4504 15.9L17.2504 13.5L15.4504 11.1ZM8.9989 9.00003H14.2504C14.6774 9.00716 15.0982 9.1036 15.4857 9.28315C15.8733 9.46269 16.2189 9.72137 16.5004 10.0425V7.50003H1.5004V10.5H6.8884C7.04193 10.0625 7.32733 9.68329 7.70529 9.41466C8.08326 9.14603 8.5352 9.00117 8.9989 9.00003ZM3.0004 9.75003V8.25003H4.5004V9.75003H3.0004ZM6.7504 12H1.5004V15H6.7504V12ZM3.0004 14.25V12.75H4.5004V14.25H3.0004Z" fill="black"></path>
                            </svg>
                        </span>
                        <span>{{ $jadwal->mata_pelajaran }}</span>
                    </li>
                    <li>
                        <span class="meta-icon meta-icon-clock" aria-hidden="true">
                            <svg viewBox="0 0 19 19" fill="none" aria-hidden="true">
                                <path d="M17.4166 9.49989C17.4166 13.8721 13.8722 17.4165 9.50002 17.4165C5.1278 17.4165 1.58342 13.8721 1.58342 9.49989C1.58342 5.12767 5.1278 1.58329 9.50002 1.58329C13.8722 1.58329 17.4166 5.12767 17.4166 9.49989Z" stroke-width="2.08946" stroke-linecap="round" stroke-linejoin="round" stroke="#465362"></path>
                                <path d="M11.8755 12.6665L9.96442 10.7554C9.66747 10.4585 9.5006 10.0559 9.50051 9.636V4.74987" stroke-width="2.08946" stroke-linecap="round" stroke-linejoin="round" stroke="#465362"></path>
                            </svg>
                        </span>
                        <span>{{ \Carbon\Carbon::parse($jadwal->waktu_mulai)->format('H.i') }} - {{ \Carbon\Carbon::parse($jadwal->waktu_selesai)->format('H.i') }}</span>
                    </li>
                @else
                    <li>
                        <span class="meta-icon meta-icon-calendar" aria-hidden="true">
                            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                <path opacity="0.2" d="M16.6583 2.88335H3.34165C2.88142 2.88335 2.50832 3.25645 2.50832 3.71668V6.42501C2.50832 6.88524 2.88142 7.25834 3.34165 7.25834H16.6583C17.1185 7.25834 17.4916 6.88524 17.4916 6.42501V3.71668C17.4916 3.25645 17.1185 2.88335 16.6583 2.88335Z" fill="#465362"></path>
                                <path d="M5.00831 2.88335H14.9916C16.3723 2.88335 17.4916 4.00264 17.4916 5.38334V15.3666C17.4916 16.7474 16.3723 17.8666 14.9916 17.8666H5.00831C3.62761 17.8666 2.50832 16.7474 2.50832 15.3666V5.38334C2.50832 4.00264 3.62761 2.88335 5.00831 2.88335Z" stroke-width="1.55794" stroke-linecap="round" stroke-linejoin="round" stroke="#465362"></path>
                                <path d="M6.4086 1.46665V4.29998M13.6419 1.46665V4.29998M17.1419 7.24997H3.19195" stroke-width="1.55794" stroke-linecap="round" stroke-linejoin="round" stroke="#465362"></path>
                            </svg>
                        </span>
                        <span class="text-muted">Belum ada jadwal.</span>
                    </li>
                @endif
            </ul>
        </div>

        <div class="profile-actions">
            <a href="{{ url('/admin/absensi-guru/'.$guru->id.'/export') }}" class="profile-export">
                <span class="profile-export-icon" aria-hidden="true">
                    <svg viewBox="0 0 45 45" fill="none" aria-hidden="true">
                        <path d="M9.375 30.4688C9.74796 30.4688 10.1056 30.6169 10.3694 30.8806C10.6331 31.1444 10.7812 31.502 10.7812 31.875V35.625C10.7812 35.8837 10.9913 36.0938 11.25 36.0938H33.75C33.8743 36.0938 33.9935 36.0444 34.0815 35.9565C34.1694 35.8685 34.2188 35.7493 34.2188 35.625V31.875C34.2188 31.502 34.3669 31.1444 34.6306 30.8806C34.8944 30.6169 35.252 30.4688 35.625 30.4688C35.998 30.4688 36.3556 30.6169 36.6194 30.8806C36.8831 31.1444 37.0312 31.502 37.0312 31.875V35.625C37.0312 36.4952 36.6855 37.3298 36.0702 37.9452C35.4548 38.5605 34.6202 38.9062 33.75 38.9062H11.25C10.3798 38.9062 9.54516 38.5605 8.92981 37.9452C8.31445 37.3298 7.96875 36.4952 7.96875 35.625V31.875C7.96875 31.502 8.11691 31.1444 8.38063 30.8806C8.64435 30.6169 9.00204 30.4688 9.375 30.4688Z" fill="currentColor" fill-rule="evenodd" clip-rule="evenodd"></path>
                        <path d="M20.1334 7.03126C19.6678 7.03052 19.219 7.20474 18.8759 7.51939C18.5327 7.83404 18.3204 8.26613 18.2809 8.73001C17.9948 12.0159 17.9434 15.318 18.1271 18.6113C17.6646 18.6363 17.2021 18.6656 16.7396 18.6994L13.9459 18.9038C13.6998 18.9218 13.4627 19.0034 13.2576 19.1406C13.0526 19.2777 12.8867 19.4658 12.7761 19.6864C12.6655 19.9069 12.6141 20.1524 12.6269 20.3987C12.6397 20.6451 12.7162 20.884 12.849 21.0919C14.8416 24.2071 17.407 26.9162 20.409 29.0756L21.5284 29.88C21.8116 30.0828 22.1513 30.1918 22.4996 30.1918C22.848 30.1918 23.1876 30.0828 23.4709 29.88L24.5902 29.0756C27.5923 26.9162 30.1576 24.2071 32.1502 21.0919C32.283 20.884 32.3595 20.6451 32.3723 20.3987C32.3851 20.1524 32.3337 19.9069 32.2231 19.6864C32.1126 19.4658 31.9467 19.2777 31.7416 19.1406C31.5366 19.0034 31.2994 18.9218 31.0534 18.9038L28.2596 18.6994C27.7974 18.6659 27.3349 18.6365 26.8721 18.6113C27.0564 15.3181 27.0057 12.016 26.7202 8.73001C26.6807 8.26581 26.4681 7.83345 26.1246 7.51876C25.781 7.20406 25.3317 7.03005 24.8659 7.03126H20.1334Z" fill="currentColor"></path>
                    </svg>
                </span>
                Export
            </a>
        </div>
    </section>

    <section class="table-card" aria-label="Riwayat Absensi Guru">
        <div class="table-responsive">
            <table class="attendance-table{{ $pertemuans->isEmpty() ? ' is-empty' : '' }}">
                <thead>
                    <tr>
                        <th scope="col"><span class="th-label">Pertemuan</span></th>
                        <th scope="col"><span class="th-label">Tanggal</span></th>
                        <th scope="col"><span class="th-label">Jam</span></th>
                        <th scope="col"><span class="th-label">Status</span></th>
                        <th scope="col"><span class="th-label">Aksi</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pertemuans as $pertemuan)
                        <tr>
                            <td>{{ $pertemuan->pertemuan_ke }}</td>
                            <td>{{ \Carbon\Carbon::parse($pertemuan->tanggal)->locale('id')->isoFormat('D MMM YYYY') }}</td>
                            <td>
                                @if ($pertemuan->jadwal)
                                    {{ \Carbon\Carbon::parse($pertemuan->jadwal->waktu_mulai)->format('H.i') }} - {{ \Carbon\Carbon::parse($pertemuan->jadwal->waktu_selesai)->format('H.i') }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if ($pertemuan->status_kehadiran === 'Hadir')
                                    <span class="badge-hadir">Hadir</span>
                                @elseif ($pertemuan->status_kehadiran === 'Tidak Hadir')
                                    <span class="badge-tidak">Tidak Hadir</span>
                                @else
                                    <span class="badge-belum">Belum Absen</span>
                                @endif
                            </td>
                            <td>
                                <button
                                    type="button"
                                    class="btn-detail"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalDetail"
                                    data-nama="{{ $guru->name }}"
                                    data-tanggal="{{ \Carbon\Carbon::parse($pertemuan->tanggal)->locale('id')->isoFormat('D MMM YYYY') }}"
                                    data-status="{{ $pertemuan->status_kehadiran }}"
                                >Detail</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-row text-center">
                                <i class="fa-regular fa-folder-open d-block mb-2" aria-hidden="true"></i>
                                Belum ada riwayat absensi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($pertemuans->hasPages())
            @php
                $lastPage = $pertemuans->lastPage();
                $currentPage = $pertemuans->currentPage();

                if ($lastPage <= 4) {
                    $pagesToShow = range(1, $lastPage);
                } elseif ($currentPage <= 2) {
                    $pagesToShow = [1, 2, 'ellipsis', $lastPage];
                } elseif ($currentPage >= $lastPage - 1) {
                    $pagesToShow = [1, 'ellipsis', $lastPage - 1, $lastPage];
                } else {
                    $pagesToShow = [1, 'ellipsis', $currentPage - 1, $currentPage, $currentPage + 1, 'ellipsis', $lastPage];
                }
            @endphp
            <nav class="pagination-row" aria-label="Pagination absensi guru">
                <div class="pagination-controls">
                    @if ($pertemuans->onFirstPage())
                        <span class="page-box page-arrow arrow-prev is-disabled" aria-disabled="true" aria-label="Halaman sebelumnya"></span>
                    @else
                        <a href="{{ $pertemuans->previousPageUrl() }}" class="page-box page-arrow arrow-prev" aria-label="Halaman sebelumnya"></a>
                    @endif

                    @foreach ($pagesToShow as $page)
                        @if ($page === 'ellipsis')
                            <span class="page-box page-ellipsis" aria-hidden="true">…</span>
                        @elseif ($page === $currentPage)
                            <span class="page-box is-current" aria-current="page">{{ $page }}</span>
                        @else
                            <a href="{{ $pertemuans->url($page) }}" class="page-box">{{ $page }}</a>
                        @endif
                    @endforeach

                    @if ($pertemuans->hasMorePages())
                        <a href="{{ $pertemuans->nextPageUrl() }}" class="page-box page-arrow arrow-next" aria-label="Halaman berikutnya"></a>
                    @else
                        <span class="page-box page-arrow arrow-next is-disabled" aria-disabled="true" aria-label="Halaman berikutnya"></span>
                    @endif
                </div>
            </nav>
        @endif
    </section>
</div>

<div class="modal fade" id="modalDetail" tabindex="-1" aria-labelledby="modalDetailTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title fs-5 fw-bold" id="modalDetailTitle">Detail Absensi</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p><strong>Nama Guru:</strong> <span id="detail-nama"></span></p>
                <p><strong>Tanggal:</strong> <span id="detail-tanggal"></span></p>
                <p><strong>Status:</strong> <span id="detail-status"></span></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.btn-detail').forEach((button) => {
            button.addEventListener('click', function () {
                document.getElementById('detail-nama').textContent = this.dataset.nama;
                document.getElementById('detail-tanggal').textContent = this.dataset.tanggal;
                document.getElementById('detail-status').textContent = this.dataset.status;
            });
        });
    });
</script>
@endpush
@endsection
