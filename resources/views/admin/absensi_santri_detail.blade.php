@extends('layouts.app')

@section('content')
@php
    $backQuery = array_filter([
        'kelas' => $selectedKelas,
        'mata_pelajaran' => $selectedMapel,
        'semester' => $semester,
    ], fn ($value) => $value !== null && $value !== '' && $value !== 'Semua');
    $backUrl = route('absensi.santri.index').($backQuery ? '?'.http_build_query($backQuery) : '');
@endphp

<style>
    /* ==================== Desktop - 17 (95:140) ==================== */
    .attendance-detail-page {
        display: flow-root;
        width: 100%;
        min-width: 0;
        margin: 0;
        padding: 0;
        background: #f9fafc;
        color: #182433;
        font-family: var(--font-family-base);
    }

    /* Header: pil 78x71 @410/144 #e5f4f1, panah 36x32 #0c6b53, judul @524/144 */
    .attendance-detail-page .page-header {
        display: flex;
        align-items: flex-start;
        gap: calc(36 * var(--u-figma));
        margin: calc(19 * var(--u-figma)) 0 calc(26 * var(--u-figma)) calc(-5 * var(--u-figma));
    }
    .attendance-detail-page .page-header .icon-box {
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
    .attendance-detail-page .page-header .icon-box:hover { background: #d9eeea; }
    .attendance-detail-page .page-header .icon-box svg {
        display: block;
        width: calc(36 * var(--u-figma));
        height: calc(32 * var(--u-figma));
    }
    .attendance-detail-page .page-header .page-title {
        min-width: 0;
        padding-top: calc(6 * var(--u-figma));
    }
    .attendance-detail-page .page-header h1 {
        margin: 0;
        color: #182433;
        font-size: calc(30 * var(--u-figma));
        font-weight: 600;
        line-height: 1.1;
    }
    .attendance-detail-page .page-header p {
        margin: calc(5 * var(--u-figma)) 0 0;
        color: #182433;
        font-size: calc(20 * var(--u-figma));
        font-weight: 600;
        line-height: 1.25;
    }

    /* Kartu filter 998x140 @418/241 */
    .attendance-detail-page .filter-card {
        display: flex;
        width: calc(998 * var(--u-figma));
        height: calc(140 * var(--u-figma));
        align-items: flex-start;
        gap: calc(34 * var(--u-figma));
        margin: 0 0 0 calc(3 * var(--u-figma));
        padding: calc(24 * var(--u-figma)) 0 0 calc(54 * var(--u-figma));
        border: 1px solid #dce2e7;
        border-radius: calc(10 * var(--u-figma));
        background: #fff;
        box-shadow: 0 calc(4 * var(--u-figma)) calc(4 * var(--u-figma)) rgba(97, 181, 92, .5);
    }
    .attendance-detail-page .filter-field {
        flex: 0 0 auto;
        min-width: 0;
        margin: 0;
    }
    .attendance-detail-page .filter-field-kelas { width: calc(262 * var(--u-figma)); }
    .attendance-detail-page .filter-field-mapel { width: calc(186 * var(--u-figma)); }
    .attendance-detail-page .filter-field-tahun { width: calc(155 * var(--u-figma)); }
    .attendance-detail-page .filter-field-semester { width: calc(180 * var(--u-figma)); }
    .attendance-detail-page .filter-field label {
        display: block;
        margin: 0 0 calc(6 * var(--u-figma)) 0;
        padding-left: calc(4 * var(--u-figma));
        color: #182433;
        font-size: calc(18 * var(--u-figma));
        font-weight: 600;
        line-height: calc(28 * var(--u-figma));
    }
    .attendance-detail-page .filter-field-mapel label { padding-left: calc(1 * var(--u-figma)); }
    .attendance-detail-page .filter-field-semester label { padding-left: calc(9 * var(--u-figma)); }
    .attendance-detail-page .filter-field select,
    .attendance-detail-page .filter-field input {
        display: block;
        width: 100%;
        height: calc(51 * var(--u-figma));
        margin: 0;
        padding: 0 calc(42 * var(--u-figma)) 0 calc(14 * var(--u-figma));
        border: 1px solid #dce2e7;
        border-radius: calc(10 * var(--u-figma));
        background-color: #fff;
        color: #182433;
        font-family: var(--font-family-base);
        font-size: calc(20 * var(--u-figma));
        font-weight: 600;
        line-height: calc(28 * var(--u-figma));
        outline: none;
        box-shadow: none;
        -webkit-appearance: none;
        appearance: none;
    }
    .attendance-detail-page .filter-field-mapel select { padding-left: calc(13 * var(--u-figma)); }
    .attendance-detail-page .filter-field-tahun input { padding-left: calc(16 * var(--u-figma)); }
    .attendance-detail-page .filter-field-semester select { padding-left: calc(23 * var(--u-figma)); }
    .attendance-detail-page .filter-field select:focus,
    .attendance-detail-page .filter-field input:focus { border-color: #0c6b53; }
    .attendance-detail-page .filter-field input[type="number"] { -moz-appearance: textfield; appearance: textfield; }
    .attendance-detail-page .filter-field input[type="number"]::-webkit-outer-spin-button,
    .attendance-detail-page .filter-field input[type="number"]::-webkit-inner-spin-button {
        margin: 0;
        -webkit-appearance: none;
    }
    .attendance-detail-page .select-wrap,
    .attendance-detail-page .input-wrap { position: relative; }
    .attendance-detail-page .select-chevron {
        position: absolute;
        top: 50%;
        right: calc(14 * var(--u-figma));
        display: block;
        width: calc(25 * var(--u-figma));
        height: calc(14 * var(--u-figma));
        color: #465362;
        pointer-events: none;
        transform: translateY(-50%);
    }
    .attendance-detail-page .select-chevron path { fill: currentColor; }
    .attendance-detail-page .filter-field-kelas .select-chevron { right: calc(16 * var(--u-figma)); margin-top: calc(2.5 * var(--u-figma)); }
    .attendance-detail-page .filter-field-mapel .select-chevron { right: calc(11 * var(--u-figma)); margin-top: calc(1.5 * var(--u-figma)); }
    .attendance-detail-page .filter-field-semester .select-chevron { right: calc(18 * var(--u-figma)); margin-top: calc(-1.5 * var(--u-figma)); }
    .attendance-detail-page .calendar-icon {
        position: absolute;
        top: 50%;
        right: calc(7 * var(--u-figma));
        display: flex;
        width: calc(30 * var(--u-figma));
        height: calc(30 * var(--u-figma));
        align-items: center;
        justify-content: center;
        color: #465362;
        pointer-events: none;
        transform: translateY(-50%);
    }
    .attendance-detail-page .calendar-icon svg {
        display: block;
        width: calc(30 * var(--u-figma));
        height: calc(30 * var(--u-figma));
    }

    /* Baris aksi: pencarian 616x51 @417/405, Tampilkan 297x57 @1115/402 */
    .attendance-detail-page .filter-actions {
        display: flex;
        height: calc(57 * var(--u-figma));
        align-items: flex-start;
        margin: calc(21 * var(--u-figma)) 0 calc(13 * var(--u-figma)) calc(2 * var(--u-figma));
    }
    .attendance-detail-page .search-wrap {
        position: relative;
        width: calc(616 * var(--u-figma));
        height: calc(51 * var(--u-figma));
        flex: 0 0 calc(616 * var(--u-figma));
        margin-top: calc(3 * var(--u-figma));
    }
    .attendance-detail-page .search-icon {
        position: absolute;
        top: calc(5 * var(--u-figma));
        left: calc(16 * var(--u-figma));
        display: block;
        width: calc(41 * var(--u-figma));
        height: calc(41 * var(--u-figma));
        pointer-events: none;
    }
    .attendance-detail-page .search-input {
        display: block;
        width: 100%;
        height: calc(51 * var(--u-figma));
        margin: 0;
        padding: 0 calc(20 * var(--u-figma)) 0 calc(77 * var(--u-figma));
        border: 1px solid #dce2e7;
        border-radius: calc(10 * var(--u-figma));
        background: #fff;
        color: #182433;
        font-family: var(--font-family-base);
        font-size: calc(16 * var(--u-figma));
        font-weight: 500;
        line-height: 1.4;
        outline: none;
        box-shadow: none;
        -webkit-appearance: none;
        appearance: none;
    }
    .attendance-detail-page .search-input::placeholder { color: #647182; opacity: 1; }
    .attendance-detail-page .search-input:focus { border-color: #0c6b53; }
    .attendance-detail-page .filter-button {
        display: inline-flex;
        width: calc(297 * var(--u-figma));
        height: calc(57 * var(--u-figma));
        flex: 0 0 calc(297 * var(--u-figma));
        align-items: center;
        justify-content: flex-start;
        gap: calc(27 * var(--u-figma));
        margin: 0 0 0 calc(82 * var(--u-figma));
        padding: 0 0 0 calc(70 * var(--u-figma));
        border: 0;
        border-radius: calc(7 * var(--u-figma));
        background: #0c6b53;
        color: #fff;
        font-family: var(--font-family-base);
        font-size: calc(18 * var(--u-figma));
        font-weight: 600;
        line-height: calc(29 * var(--u-figma));
        cursor: pointer;
        transition: background-color .2s;
    }
    .attendance-detail-page .filter-button:hover { background: #0a5a46; }
    .attendance-detail-page .filter-button svg {
        display: block;
        width: calc(30 * var(--u-figma));
        height: calc(34 * var(--u-figma));
        flex: 0 0 auto;
        margin-top: calc(7 * var(--u-figma));
    }

    /* Kartu tabel 1045 @380/472 (Frame 3; rect putih Figma 998 @417) */
    .attendance-detail-page .table-frame {
        width: calc(1045 * var(--u-figma));
        margin-left: calc(-35 * var(--u-figma));
    }
    .attendance-detail-page .table-card {
        display: flex;
        width: calc(1045 * var(--u-figma));
        flex-direction: column;
        margin: 0;
        overflow: hidden;
        border: 1px solid #dce2e7;
        border-radius: calc(10 * var(--u-figma));
        background: #fff;
        box-shadow: 0 calc(4 * var(--u-figma)) calc(4 * var(--u-figma)) rgba(97, 181, 92, .5);
    }
    .attendance-detail-page .table-toolbar {
        display: flex;
        height: calc(76 * var(--u-figma));
        flex: 0 0 calc(76 * var(--u-figma));
        align-items: center;
        justify-content: space-between;
        margin: 0;
        padding: 0 calc(33 * var(--u-figma)) 0 calc(45 * var(--u-figma));
        border: 0;
        background: #fff;
    }
    .attendance-detail-page .table-title {
        display: flex;
        width: calc(248 * var(--u-figma));
        height: calc(52 * var(--u-figma));
        align-items: center;
        justify-content: center;
        margin: 0;
        color: #182433;
        font-size: calc(20 * var(--u-figma));
        font-weight: 700;
        line-height: 1.2;
        text-align: center;
    }
    .attendance-detail-page .export-button {
        display: inline-flex;
        width: calc(245 * var(--u-figma));
        height: calc(54 * var(--u-figma));
        flex: 0 0 calc(245 * var(--u-figma));
        align-items: center;
        justify-content: flex-start;
        align-self: flex-start;
        gap: calc(23 * var(--u-figma));
        margin: calc(9 * var(--u-figma)) 0 0;
        padding: 0 0 0 calc(37 * var(--u-figma));
        border-width: max(2px, calc(2 * var(--u-figma)));
        border-style: solid;
        border-color: #0c6b53;
        border-radius: calc(7 * var(--u-figma));
        background: #e5f4f1;
        color: #0c6b53;
        font-family: var(--font-family-base);
        font-size: calc(20 * var(--u-figma));
        font-weight: 600;
        line-height: calc(28 * var(--u-figma));
        text-decoration: none;
        cursor: pointer;
        transition: background-color .2s;
    }
    .attendance-detail-page .export-button:hover { background: #d9eeea; color: #0c6b53; }
    .attendance-detail-page .export-icon {
        display: flex;
        width: calc(45 * var(--u-figma));
        height: calc(45 * var(--u-figma));
        flex: 0 0 calc(45 * var(--u-figma));
        align-items: center;
        justify-content: center;
    }
    .attendance-detail-page .export-icon svg {
        display: block;
        width: calc(45 * var(--u-figma));
        height: calc(45 * var(--u-figma));
    }
    .attendance-detail-page .table-responsive {
        flex: 0 0 auto;
        overflow-x: auto;
        overflow-y: visible;
    }
    .attendance-detail-page .attendance-table {
        width: calc(1043 * var(--u-figma));
        margin: 0;
        border-collapse: collapse;
        border-spacing: 0;
        table-layout: fixed;
        background: #fff;
    }
    .attendance-detail-page .attendance-table thead tr { height: calc(77 * var(--u-figma)); }
    .attendance-detail-page .attendance-table thead th {
        height: calc(77 * var(--u-figma));
        margin: 0;
        padding: 0;
        border: 0;
        background-color: #f1f7f5;
        box-shadow: none;
        color: #0c6b53;
        font-family: var(--font-family-base);
        font-size: calc(18 * var(--u-figma));
        font-weight: 700;
        line-height: 1.2;
        text-align: center;
        text-transform: none;
        vertical-align: middle;
        white-space: nowrap;
    }
    .attendance-detail-page .attendance-table th:nth-child(1),
    .attendance-detail-page .attendance-table td:nth-child(1) { width: calc(100 * var(--u-figma)); padding-left: calc(38 * var(--u-figma)); }
    .attendance-detail-page .attendance-table th:nth-child(2),
    .attendance-detail-page .attendance-table td:nth-child(2) { width: calc(200 * var(--u-figma)); padding-left: calc(7 * var(--u-figma)); text-align: left; }
    .attendance-detail-page .attendance-table th:nth-child(3),
    .attendance-detail-page .attendance-table td:nth-child(3) { width: calc(160 * var(--u-figma)); padding-right: calc(30 * var(--u-figma)); }
    .attendance-detail-page .attendance-table th:nth-child(4),
    .attendance-detail-page .attendance-table td:nth-child(4) { width: calc(120 * var(--u-figma)); padding-right: calc(13 * var(--u-figma)); }
    .attendance-detail-page .attendance-table th:nth-child(5),
    .attendance-detail-page .attendance-table td:nth-child(5) { width: calc(110 * var(--u-figma)); padding-right: calc(2 * var(--u-figma)); }
    .attendance-detail-page .attendance-table th:nth-child(6),
    .attendance-detail-page .attendance-table td:nth-child(6) { width: calc(105 * var(--u-figma)); padding-left: calc(4 * var(--u-figma)); }
    .attendance-detail-page .attendance-table th:nth-child(7),
    .attendance-detail-page .attendance-table td:nth-child(7) { width: calc(115 * var(--u-figma)); padding-left: calc(25 * var(--u-figma)); }
    .attendance-detail-page .attendance-table th:nth-child(8),
    .attendance-detail-page .attendance-table td:nth-child(8) { width: calc(133 * var(--u-figma)); }
    .attendance-detail-page .attendance-table thead th:nth-child(8) { padding-right: calc(5 * var(--u-figma)); }

    .attendance-detail-page .attendance-table tbody tr { height: calc(66 * var(--u-figma)); }
    .attendance-detail-page .attendance-table tbody tr[hidden] { display: none; }
    .attendance-detail-page .attendance-table tbody td {
        height: calc(66 * var(--u-figma));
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
        text-align: center;
        vertical-align: middle;
        white-space: nowrap;
    }
    .attendance-detail-page .attendance-table tbody td:first-child {
        background-position-x: calc(4 * var(--u-figma));
        background-size: calc(100% - 4 * var(--u-figma)) max(2px, calc(2 * var(--u-figma)));
    }
    .attendance-detail-page .attendance-table tbody td:last-child {
        background-size: calc(100% - 7 * var(--u-figma)) max(2px, calc(2 * var(--u-figma)));
    }
    .attendance-detail-page .attendance-table tbody td.empty-row {
        height: auto;
        padding: calc(24 * var(--u-figma));
        background-image: none;
        color: #64716d;
        text-align: center;
    }
    .attendance-detail-page .detail-btn {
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
    .attendance-detail-page .detail-btn:hover { background: #d4ede7; }

    /* Pagination 35x33, border #000, radius 2 */
    .attendance-detail-page .pagination-row {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: calc(4 * var(--u-figma));
        margin: 0;
        padding: calc(8 * var(--u-figma)) calc(10 * var(--u-figma)) calc(9 * var(--u-figma));
        background: #fff;
    }
    .attendance-detail-page .pagination-row button,
    .attendance-detail-page .pagination-row span {
        display: inline-flex;
        width: calc(35 * var(--u-figma));
        min-width: calc(35 * var(--u-figma));
        height: calc(33 * var(--u-figma));
        flex: 0 0 auto;
        align-items: center;
        justify-content: center;
        padding: 0;
        border: 1px solid #000;
        border-radius: calc(2 * var(--u-figma));
        background: #fff;
        color: #182433;
        font-family: var(--font-family-base);
        font-size: calc(18 * var(--u-figma));
        font-weight: 500;
        line-height: 1;
        cursor: pointer;
    }
    .attendance-detail-page .pagination-row button:disabled { cursor: default; }
    .attendance-detail-page .pagination-row button[aria-current="page"] {
        background: #fff;
        color: #182433;
        font-weight: 500;
    }
    .attendance-detail-page .pagination-row button:first-child,
    .attendance-detail-page .pagination-row button:last-child {
        color: transparent;
        font-size: 0;
    }
    .attendance-detail-page .pagination-row button:first-child::before,
    .attendance-detail-page .pagination-row button:last-child::before {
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
    .attendance-detail-page .pagination-row button:first-child::before {
        -webkit-mask-image: url("{{ asset('icons/figma/chevron-left.svg') }}");
        mask-image: url("{{ asset('icons/figma/chevron-left.svg') }}");
    }
    .attendance-detail-page .pagination-row button:last-child::before {
        -webkit-mask-image: url("{{ asset('icons/figma/chevron-right.svg') }}");
        mask-image: url("{{ asset('icons/figma/chevron-right.svg') }}");
    }

    /* Hilangkan scrollbar konten pada kanvas desktop 1440x1024 agar lebar efektif tidak berkurang */
    @media (min-width: 1400px) and (min-height: 1000px) {
        .content-area:has(.attendance-detail-page) {
            padding-bottom: 17px;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }
        .content-area:has(.attendance-detail-page)::-webkit-scrollbar { display: none; }
    }

    @media (max-width: 1023.98px) {
        .attendance-detail-page .page-header { gap: 14px; margin: 0 0 24px; }
        .attendance-detail-page .page-header .icon-box { width: 52px; height: 52px; flex-basis: 52px; }
        .attendance-detail-page .page-header .icon-box svg { width: 24px; height: 24px; }
        .attendance-detail-page .page-header .page-title { padding-top: 2px; }
        .attendance-detail-page .page-header h1 { font-size: 24px; }
        .attendance-detail-page .page-header p { margin-top: 2px; font-size: 13px; }
        .attendance-detail-page .filter-card {
            width: 100%;
            height: auto;
            flex-wrap: wrap;
            gap: 14px 18px;
            margin: 0 0 16px;
            padding: 18px;
            border-radius: 10px;
        }
        .attendance-detail-page .filter-field-kelas,
        .attendance-detail-page .filter-field-mapel,
        .attendance-detail-page .filter-field-tahun,
        .attendance-detail-page .filter-field-semester {
            width: calc(50% - 9px);
            flex: 0 0 calc(50% - 9px);
        }
        .attendance-detail-page .filter-field label { margin-bottom: 4px; padding-left: 2px; font-size: 14px; line-height: 1.4; }
        .attendance-detail-page .filter-field-mapel label,
        .attendance-detail-page .filter-field-semester label { padding-left: 2px; }
        .attendance-detail-page .filter-field select,
        .attendance-detail-page .filter-field input { height: 44px; padding-left: 12px; border-radius: 8px; font-size: 14px; line-height: 1.4; }
        .attendance-detail-page .filter-field select { padding-right: 34px; }
        .attendance-detail-page .filter-field .select-chevron { right: 12px; width: 17px; height: 10px; margin-top: 0; }
        .attendance-detail-page .filter-field .calendar-icon { right: 8px; width: 24px; height: 24px; }
        .attendance-detail-page .filter-field .calendar-icon svg { width: 24px; height: 24px; }
        .attendance-detail-page .filter-actions { height: auto; flex-direction: column; gap: 12px; margin: 0 0 16px; }
        .attendance-detail-page .search-wrap { width: 100%; height: 48px; flex-basis: auto; margin-top: 0; }
        .attendance-detail-page .search-input { height: 48px; padding-left: 58px; font-size: 14px; }
        .attendance-detail-page .search-icon { top: 8px; left: 12px; width: 32px; height: 32px; }
        .attendance-detail-page .filter-button { width: 100%; height: 50px; flex-basis: auto; justify-content: center; gap: 10px; margin-left: 0; padding-left: 0; font-size: 16px; line-height: 1.2; }
        .attendance-detail-page .filter-button svg { width: 22px; height: 25px; margin-top: 0; }
        .attendance-detail-page .table-frame { width: 100%; margin-left: 0; }
        .attendance-detail-page .table-card { width: 100%; }
        .attendance-detail-page .table-toolbar { height: 64px; flex-basis: 64px; padding: 0 14px; }
        .attendance-detail-page .table-title { display: block; width: auto; height: auto; font-size: 16px; text-align: left; }
        .attendance-detail-page .export-button { align-self: center; width: auto; height: 42px; flex-basis: auto; gap: 8px; margin-top: 0; padding: 0 14px; font-size: 14px; line-height: 1.2; }
        .attendance-detail-page .export-icon { width: 26px; height: 26px; flex-basis: 26px; }
        .attendance-detail-page .export-icon svg { width: 26px; height: 26px; }
        .attendance-detail-page .attendance-table { width: 840px; }
        .attendance-detail-page .attendance-table thead th,
        .attendance-detail-page .attendance-table tbody td { font-size: 14px; }
        .attendance-detail-page .attendance-table thead th { height: 56px; }
        .attendance-detail-page .attendance-table thead tr { height: 56px; }
        .attendance-detail-page .attendance-table tbody tr { height: 54px; }
        .attendance-detail-page .attendance-table tbody td { height: 54px; }
        .attendance-detail-page .pagination-row button,
        .attendance-detail-page .pagination-row span { width: 32px; min-width: 32px; height: 32px; font-size: 15px; }
    }
</style>

<div class="attendance-detail-page">
    <header class="page-header">
        <a class="icon-box" href="{{ $backUrl }}" aria-label="Kembali ke daftar jadwal absensi">
            <svg viewBox="0 0 36 32" fill="none" aria-hidden="true">
                <path d="M34 16H2M16 30L2 16L16 2" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
        </a>
        <div class="page-title">
            <h1>Absensi Santri</h1>
            <p>Kelola Absensi Santri TQA Darussalam</p>
        </div>
    </header>

    <form method="GET" action="{{ route('absensi.santri.detail', ['jadwal_id' => $jadwal->id]) }}">
        <div class="filter-card">
            <div class="filter-field filter-field-kelas">
                <label for="attendanceClass">Kelas</label>
                <div class="select-wrap">
                    <select id="attendanceClass" name="kelas">
                        <option value="Semua" @selected($selectedKelas === 'Semua')>Semua Kelas</option>
                        @foreach ($kelasOptions as $kelasOption)
                            <option value="{{ $kelasOption }}" @selected($selectedKelas === $kelasOption)>{{ $kelasOption }}</option>
                        @endforeach
                    </select>
                    <svg class="select-chevron" viewBox="0 0 25 14" aria-hidden="true">
                        <path d="M22.9566 0L25 2.04508L13.8646 13.1842C13.6861 13.3637 13.474 13.5062 13.2403 13.6035C13.0066 13.7007 12.7559 13.7507 12.5028 13.7507C12.2497 13.7507 11.999 13.7007 11.7653 13.6035C11.5316 13.5062 11.3194 13.3637 11.141 13.1842L0 2.04508L2.04316 0.00192L12.4999 10.4567L22.9566 0Z"></path>
                    </svg>
                </div>
            </div>
            <div class="filter-field filter-field-mapel">
                <label for="attendanceSubject">Mata Pelajaran</label>
                <div class="select-wrap">
                    <select id="attendanceSubject" name="mata_pelajaran">
                        <option value="Semua" @selected($selectedMapel === 'Semua')>Semua Mata Pelajaran</option>
                        @foreach ($mapelOptions as $mapelOption)
                            <option value="{{ $mapelOption }}" @selected($selectedMapel === $mapelOption)>{{ $mapelOption }}</option>
                        @endforeach
                    </select>
                    <svg class="select-chevron" viewBox="0 0 25 14" aria-hidden="true">
                        <path d="M22.9566 0L25 2.04508L13.8646 13.1842C13.6861 13.3637 13.474 13.5062 13.2403 13.6035C13.0066 13.7007 12.7559 13.7507 12.5028 13.7507C12.2497 13.7507 11.999 13.7007 11.7653 13.6035C11.5316 13.5062 11.3194 13.3637 11.141 13.1842L0 2.04508L2.04316 0.00192L12.4999 10.4567L22.9566 0Z"></path>
                    </svg>
                </div>
            </div>
            <div class="filter-field filter-field-tahun">
                <label for="attendanceYear">Tahun</label>
                <div class="input-wrap">
                    <input id="attendanceYear" type="number" name="tahun" min="2000" max="2100" value="{{ $tahun }}">
                    <span class="calendar-icon" aria-hidden="true">
                        <svg viewBox="0 0 30 30" fill="none" aria-hidden="true">
                            <path opacity="0.2" d="M24.9877 4.32501H5.0127C4.32234 4.32501 3.7627 4.88466 3.7627 5.57501V9.63751C3.7627 10.3279 4.32234 10.8875 5.0127 10.8875H24.9877C25.6781 10.8875 26.2377 10.3279 26.2377 9.63751V5.57501C26.2377 4.88466 25.6781 4.32501 24.9877 4.32501Z" fill="#465362"></path>
                            <path d="M7.5127 4.32501H22.4877C24.5588 4.32501 26.2377 6.00394 26.2377 8.07501V23.05C26.2377 25.1211 24.5588 26.8 22.4877 26.8H7.5127C5.44163 26.8 3.7627 25.1211 3.7627 23.05V8.07501C3.7627 6.00394 5.44163 4.32501 7.5127 4.32501Z" stroke="#465362" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M9.61309 2.20001V6.45001M20.4631 2.20001V6.45001M25.7131 10.875H4.78809" stroke="#465362" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M9.53809 15.95C9.53809 16.1158 9.47224 16.2747 9.35503 16.392C9.23782 16.5092 9.07885 16.575 8.91309 16.575C8.74733 16.575 8.58835 16.5092 8.47114 16.392C8.35393 16.2747 8.28809 16.1158 8.28809 15.95C8.28809 15.7843 8.35393 15.6253 8.47114 15.5081C8.58835 15.3909 8.74733 15.325 8.91309 15.325C9.07885 15.325 9.23782 15.3909 9.35503 15.5081C9.47224 15.6253 9.53809 15.7843 9.53809 15.95ZM9.53809 21.25C9.53809 21.4158 9.47224 21.5747 9.35503 21.692C9.23782 21.8092 9.07885 21.875 8.91309 21.875C8.74733 21.875 8.58835 21.8092 8.47114 21.692C8.35393 21.5747 8.28809 21.4158 8.28809 21.25C8.28809 21.0843 8.35393 20.9253 8.47114 20.8081C8.58835 20.6909 8.74733 20.625 8.91309 20.625C9.07885 20.625 9.23782 20.6909 9.35503 20.8081C9.47224 20.9253 9.53809 21.0843 9.53809 21.25ZM15.6256 15.95C15.6256 16.1158 15.5597 16.2747 15.4425 16.392C15.3253 16.5092 15.1663 16.575 15.0006 16.575C14.8348 16.575 14.6759 16.5092 14.5586 16.392C14.4414 16.2747 14.3756 16.1158 14.3756 15.95C14.3756 15.7843 14.4414 15.6253 14.5586 15.5081C14.6759 15.3909 14.8348 15.325 15.0006 15.325C15.1663 15.325 15.3253 15.3909 15.4425 15.5081C15.5597 15.6253 15.6256 15.7843 15.6256 15.95ZM15.6256 21.25C15.6256 21.4158 15.5597 21.5747 15.4425 21.692C15.3253 21.8092 15.1663 21.875 15.0006 21.875C14.8348 21.875 14.6759 21.8092 14.5586 21.692C14.4414 21.5747 14.3756 21.4158 14.3756 21.25C14.3756 21.0843 14.4414 20.9253 14.5586 20.8081C14.6759 20.6909 14.8348 20.625 15.0006 20.625C15.1663 20.625 15.3253 20.6909 15.4425 20.8081C15.5597 20.9253 15.6256 21.0843 15.6256 21.25ZM21.7256 15.95C21.7256 16.1158 21.6597 16.2747 21.5425 16.392C21.4253 16.5092 21.2663 16.575 21.1006 16.575C20.9348 16.575 20.7759 16.5092 20.6586 16.392C20.5414 16.2747 20.4756 16.1158 20.4756 15.95C20.4756 15.7843 20.5414 15.6253 20.6586 15.5081C20.7759 15.3909 20.9348 15.325 21.1006 15.325C21.2663 15.325 21.4253 15.3909 21.5425 15.5081C21.6597 15.6253 21.7256 15.7843 21.7256 15.95ZM21.7256 21.25C21.7256 21.4158 21.6597 21.5747 21.5425 21.692C21.4253 21.8092 21.2663 21.875 21.1006 21.875C20.9348 21.875 20.7759 21.8092 20.6586 21.692C20.5414 21.5747 20.4756 21.4158 20.4756 21.25C20.4756 21.0843 20.5414 20.9253 20.6586 20.8081C20.7759 20.6909 20.9348 20.625 21.1006 20.625C21.2663 20.625 21.4253 20.6909 21.5425 20.8081C21.6597 20.9253 21.7256 21.0843 21.7256 21.25Z" fill="#465362" stroke="#465362" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </span>
                </div>
            </div>
            <div class="filter-field filter-field-semester">
                <label for="attendanceSemester">Semester</label>
                <div class="select-wrap">
                    <select id="attendanceSemester" name="semester">
                        <option value="Semua" @selected($semester === 'Semua')>Semua</option>
                        <option value="Ganjil" @selected($semester === 'Ganjil')>Ganjil</option>
                        <option value="Genap" @selected($semester === 'Genap')>Genap</option>
                    </select>
                    <svg class="select-chevron" viewBox="0 0 25 14" aria-hidden="true">
                        <path d="M22.9566 0L25 2.04508L13.8646 13.1842C13.6861 13.3637 13.474 13.5062 13.2403 13.6035C13.0066 13.7007 12.7559 13.7507 12.5028 13.7507C12.2497 13.7507 11.999 13.7007 11.7653 13.6035C11.5316 13.5062 11.3194 13.3637 11.141 13.1842L0 2.04508L2.04316 0.00192L12.4999 10.4567L22.9566 0Z"></path>
                    </svg>
                </div>
            </div>
        </div>
        <div class="filter-actions">
            <div class="search-wrap">
                <img class="search-icon" src="{{ asset('icons/figma/search.svg') }}" alt="" aria-hidden="true">
                <input id="studentSearch" name="q" value="{{ request('q') }}" class="search-input" type="search" placeholder="Cari Nama Santri..." aria-label="Cari Nama Santri">
            </div>
            <button type="submit" class="filter-button">
                <svg viewBox="0 0 30 34" fill="none" aria-hidden="true">
                    <path d="M27.6358 0.692148C19.2386 -0.230716 10.7628 -0.230716 2.3656 0.692148C1.89116 0.744 1.43966 0.920408 1.05848 1.20286C0.677305 1.48531 0.380505 1.8634 0.199225 2.29744C0.0179449 2.73148 -0.0411307 3.20548 0.0281965 3.6697C0.0975237 4.13391 0.292698 4.57123 0.593239 4.93576L7.89383 13.8056C9.98515 16.3466 11.1263 19.5158 11.1267 22.784V28.7658C11.1265 28.9901 11.1801 29.2112 11.2831 29.4113C11.3861 29.6114 11.5355 29.7849 11.7194 29.9177L17.0869 33.7862C17.2543 33.9069 17.4526 33.9796 17.6595 33.9963C17.8665 34.013 18.0741 33.9729 18.2593 33.8806C18.4446 33.7883 18.6001 33.6474 18.7088 33.4734C18.8174 33.2995 18.8748 33.0993 18.8747 32.8952V22.784C18.8753 19.5149 20.0171 16.3449 22.1095 13.8037L29.4082 4.93195C29.7082 4.56741 29.903 4.13026 29.972 3.66632C30.041 3.20238 29.9818 2.72872 29.8006 2.295C29.6194 1.86127 29.3228 1.48344 28.9419 1.2011C28.5611 0.918766 28.1099 0.744219 27.6358 0.692148Z" fill="currentColor"></path>
                </svg>
                Tampilkan
            </button>
        </div>
    </form>

    <section class="table-frame" aria-labelledby="attendance-table-title">
        <div class="table-card">
            <div class="table-toolbar">
                <h2 class="table-title" id="attendance-table-title">Daftar Absensi Santri</h2>
                <a
                    class="export-button"
                    href="{{ route('absensi.santri.export', [
                        'kelas' => $selectedKelas,
                        'mata_pelajaran' => $selectedMapel,
                        'tahun' => $tahun,
                        'semester' => $semester,
                    ]) }}"
                >
                    <span class="export-icon" aria-hidden="true">
                        <svg viewBox="0 0 45 45" fill="none" aria-hidden="true">
                            <g transform="translate(7.96875 30.46875) scale(0.96875)">
                                <path d="M1.45161 0C1.8366 0 2.20583 0.152936 2.47806 0.425166C2.75029 0.697397 2.90323 1.06662 2.90323 1.45161V5.32258C2.90323 5.58968 3.12 5.80645 3.3871 5.80645H26.6129C26.7412 5.80645 26.8643 5.75547 26.9551 5.66473C27.0458 5.57399 27.0968 5.45091 27.0968 5.32258V1.45161C27.0968 1.06662 27.2497 0.697397 27.5219 0.425166C27.7942 0.152936 28.1634 0 28.5484 0C28.9334 0 29.3026 0.152936 29.5748 0.425166C29.8471 0.697397 30 1.06662 30 1.45161V5.32258C30 6.22089 29.6431 7.08241 29.0079 7.71762C28.3727 8.35282 27.5112 8.70968 26.6129 8.70968H3.3871C2.48878 8.70968 1.62726 8.35282 0.992058 7.71762C0.356854 7.08241 0 6.22089 0 5.32258V1.45161C0 1.06662 0.152937 0.697397 0.425167 0.425166C0.697398 0.152936 1.06662 0 1.45161 0Z" fill="currentColor" fill-rule="evenodd" clip-rule="evenodd"></path>
                            </g>
                            <g transform="translate(12.62539 7.03124) scale(0.98745)">
                                <path d="M7.60378 6.34036e-06C7.13231 -0.000741326 6.67778 0.175699 6.33029 0.494345C5.9828 0.812991 5.76774 1.25058 5.72774 1.72034C5.43802 5.04801 5.38599 8.3921 5.57203 11.7272C5.10366 11.7525 4.63528 11.7822 4.1669 11.8164L1.33765 12.0234C1.08848 12.0416 0.848312 12.1243 0.640659 12.2632C0.433007 12.4021 0.264978 12.5926 0.153017 12.8159C0.041056 13.0393 -0.0110021 13.2879 0.00193688 13.5374C0.0148759 13.7869 0.0923689 14.0287 0.226833 14.2393C2.24482 17.3941 4.84273 20.1377 7.88291 22.3245L9.01651 23.1391C9.30338 23.3445 9.64732 23.4549 10.0001 23.4549C10.3529 23.4549 10.6968 23.3445 10.9837 23.1391L12.1173 22.3245C15.1575 20.1377 17.7554 17.3941 19.7734 14.2393C19.9078 14.0287 19.9853 13.7869 19.9983 13.5374C20.0112 13.2879 19.9591 13.0393 19.8472 12.8159C19.7352 12.5926 19.5672 12.4021 19.3595 12.2632C19.1519 12.1243 18.9117 12.0416 18.6626 12.0234L15.8333 11.8164C15.3652 11.7825 14.8968 11.7528 14.4282 11.7272C14.6148 8.39214 14.5634 5.04806 14.2744 1.72034C14.2343 1.25025 14.019 0.812394 13.6711 0.493701C13.3232 0.175008 12.8682 -0.00121832 12.3964 6.34036e-06H7.60378Z" fill="currentColor"></path>
                            </g>
                        </svg>
                    </span>
                    Export
                </a>
            </div>
            <div class="table-responsive">
                <table class="attendance-table" id="attendanceTable">
                    <thead>
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Nama Santri</th>
                            <th scope="col">Kelas</th>
                            <th scope="col">Hadir</th>
                            <th scope="col">Izin</th>
                            <th scope="col">Sakit</th>
                            <th scope="col">Alpha</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($santris as $index => $santri)
                            @php
                                $attendanceCounts = [
                                    'Hadir' => $santri->absensiSantri->where('status', 'Hadir')->count(),
                                    'Izin' => $santri->absensiSantri->where('status', 'Izin')->count(),
                                    'Sakit' => $santri->absensiSantri->where('status', 'Sakit')->count(),
                                    'Alpha' => $santri->absensiSantri->whereIn('status', ['Alfa', 'Alpha'])->count(),
                                ];
                            @endphp
                            <tr data-student-row>
                                <td>{{ $index + 1 }}</td>
                                <td class="student-name">{{ $santri->nama }}</td>
                                <td>{{ $santri->kelas }}</td>
                                <td>{{ $attendanceCounts['Hadir'] }}</td>
                                <td>{{ $attendanceCounts['Izin'] }}</td>
                                <td>{{ $attendanceCounts['Sakit'] }}</td>
                                <td>{{ $attendanceCounts['Alpha'] }}</td>
                                <td><button type="button" class="detail-btn">Detail</button></td>
                            </tr>
                        @empty
                            <tr>
                                <td class="empty-row" colspan="8">Belum ada data santri untuk filter ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <nav class="pagination-row" id="studentPagination" aria-label="Pagination absensi santri"></nav>
        </div>
    </section>
</div>

<dialog id="detailSantri" style="border:3px solid #005C4B; border-radius:18px; padding:24px; width:min(380px, 90vw);">
    <h5 style="font-weight:700; margin-bottom:16px;">Detail Absensi</h5>
    <div id="isiSantri"></div>
    <form method="dialog" style="text-align:right; margin:16px 0 0;">
        <button style="background:#005C4B; color:#fff; border:none; border-radius:8px; padding:8px 24px;">Tutup</button>
    </form>
</dialog>
@endsection

@push('scripts')
<script>
(() => {
    const table = document.getElementById('attendanceTable');
    const searchInput = document.getElementById('studentSearch');
    const pagination = document.getElementById('studentPagination');
    const rows = Array.from(table.querySelectorAll('[data-student-row]'));
    const pageSize = 10;
    let currentPage = 1;
    let filteredRows = rows;

    const renderPage = () => {
        const pageCount = Math.max(1, Math.ceil(filteredRows.length / pageSize));
        currentPage = Math.min(currentPage, pageCount);
        const start = (currentPage - 1) * pageSize;
        const visibleRows = new Set(filteredRows.slice(start, start + pageSize));
        rows.forEach((row) => { row.hidden = !visibleRows.has(row); });

        pagination.replaceChildren();
        const addButton = (label, pageNumber, disabled, current) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.textContent = label;
            button.disabled = disabled;
            if (current) button.setAttribute('aria-current', 'page');
            button.addEventListener('click', () => {
                currentPage = pageNumber;
                renderPage();
            });
            pagination.appendChild(button);
        };

        const pages = pageCount <= 5
            ? Array.from({ length: pageCount }, (_, i) => i + 1)
            : [...new Set([1, currentPage, currentPage + 1, pageCount])]
                .filter((p) => p <= pageCount)
                .sort((a, b) => a - b);

        let previous = 0;
        addButton('‹', currentPage - 1, currentPage === 1, false);
        pages.forEach((pageNumber) => {
            if (previous && pageNumber - previous > 1) {
                const ellipsis = document.createElement('span');
                ellipsis.textContent = '…';
                pagination.appendChild(ellipsis);
            }
            addButton(String(pageNumber), pageNumber, false, pageNumber === currentPage);
            previous = pageNumber;
        });
        addButton('›', currentPage + 1, currentPage === pageCount, false);
    };

    if (searchInput) {
        searchInput.addEventListener('input', () => {
            const query = searchInput.value.trim().toLocaleLowerCase('id');
            filteredRows = rows.filter((row) => {
                const nameEl = row.querySelector('.student-name');
                return !nameEl || nameEl.textContent.toLocaleLowerCase('id').includes(query);
            });
            currentPage = 1;
            renderPage();
        });
    }

    renderPage();

    // Dialog Detail
    const dialog = document.getElementById('detailSantri');
    const isi = document.getElementById('isiSantri');
    table.addEventListener('click', function (e) {
        const tombol = e.target.closest('td button');
        if (!tombol) return;
        const judul = table.querySelectorAll('thead th');
        isi.replaceChildren();
        tombol.closest('tr').querySelectorAll('td').forEach((td, i) => {
            const nama = judul[i].textContent.trim();
            if (nama === 'No' || nama === 'Aksi') return;
            const baris = document.createElement('p');
            baris.style.marginBottom = '8px';
            const label = document.createElement('strong');
            label.textContent = nama + ': ';
            baris.append(label, td.textContent.trim());
            isi.appendChild(baris);
        });
        dialog.showModal();
    });
})();
</script>
@endpush
