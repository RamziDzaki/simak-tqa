@extends('layouts.app')

@section('content')
<style>
    .nilai-picker-page {
        color: #182433;
        padding-bottom: calc(24 * var(--u-figma));
    }

    .nilai-picker-page *,
    .nilai-picker-page *::before,
    .nilai-picker-page *::after {
        box-sizing: border-box;
    }

    /* ==================== HEADER ==================== */
    .nilai-picker-page .admin-page-head .icon-box svg {
        position: relative;
        z-index: 1;
        display: block;
        width: calc(36 * var(--u-figma));
        height: calc(36 * var(--u-figma));
        color: #0c6b53;
    }

    .nilai-picker-page .admin-page-head .icon-box:hover::before {
        background: #d5eee8;
    }

    .nilai-picker-page .admin-page-head > div:last-child {
        width: auto;
        max-width: 100%;
    }

    .nilai-picker-page .admin-page-head p {
        margin-top: calc(6 * var(--u-figma));
        line-height: 1.3;
    }

    /* ==================== FILTER CARD ==================== */
    .nilai-picker-page .filter-card {
        display: grid;
        grid-template-columns: minmax(0, 1.25fr) minmax(0, .72fr) minmax(0, .78fr) minmax(0, 1.65fr) auto;
        align-items: end;
        gap: calc(16 * var(--u-figma));
        margin: 0 0 calc(26 * var(--u-figma));
        padding: calc(22 * var(--u-figma)) calc(24 * var(--u-figma)) calc(24 * var(--u-figma));
        border: 1px solid #d5efdc;
        border-radius: calc(10 * var(--u-figma));
        background: #ffffff;
        box-shadow: 0 calc(4 * var(--u-figma)) calc(6 * var(--u-figma)) rgba(0, 92, 75, 0.22);
    }

    .nilai-picker-page .filter-field {
        min-width: 0;
    }

    .nilai-picker-page .filter-field label {
        display: block;
        margin: 0 0 calc(8 * var(--u-figma));
        color: #182433;
        font-size: calc(16 * var(--u-figma));
        font-weight: 600;
        line-height: 1.3;
    }

    .nilai-picker-page .filter-field select {
        display: block;
        width: 100%;
        height: calc(46 * var(--u-figma));
        padding: 0 calc(34 * var(--u-figma)) 0 calc(14 * var(--u-figma));
        border: 1px solid #cbd5e1;
        border-radius: calc(8 * var(--u-figma));
        background-color: #ffffff;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23182433' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right calc(10 * var(--u-figma)) center;
        background-size: calc(18 * var(--u-figma)) calc(18 * var(--u-figma));
        color: #182433;
        font-family: inherit;
        font-size: calc(15.5 * var(--u-figma));
        font-weight: 500;
        appearance: none;
        -webkit-appearance: none;
        cursor: pointer;
        outline: none;
        transition: border-color .18s ease, box-shadow .18s ease;
    }

    .nilai-picker-page .search-field {
        min-width: 0;
    }

    .nilai-picker-page .search-input-wrap {
        position: relative;
        display: block;
    }

    .nilai-picker-page .search-input-wrap .search-icon {
        position: absolute;
        top: 50%;
        left: calc(16 * var(--u-figma));
        width: calc(22 * var(--u-figma));
        height: calc(22 * var(--u-figma));
        transform: translateY(-50%);
        color: #374151;
        pointer-events: none;
        z-index: 1;
    }

    .nilai-picker-page .search-input-wrap input {
        display: block;
        width: 100%;
        height: calc(46 * var(--u-figma));
        padding: 0 calc(14 * var(--u-figma)) 0 calc(58 * var(--u-figma));
        border: 1px solid #cbd5e1;
        border-radius: calc(8 * var(--u-figma));
        background: #ffffff;
        color: #182433;
        font-family: inherit;
        font-size: calc(15.5 * var(--u-figma));
        font-weight: 500;
        outline: none;
        transition: border-color .18s ease, box-shadow .18s ease;
    }

    .nilai-picker-page .search-input-wrap input::placeholder {
        color: #6b7280;
        font-weight: 400;
    }

    .nilai-picker-page .filter-field select:focus,
    .nilai-picker-page .search-input-wrap input:focus {
        border-color: #0c6b53;
        box-shadow: 0 0 0 3px rgba(12, 107, 83, 0.12);
    }

    .nilai-picker-page .filter-submit-row {
        display: flex;
        justify-content: flex-end;
    }

    .nilai-picker-page .filter-submit {
        display: inline-flex;
        min-width: calc(156 * var(--u-figma));
        height: calc(46 * var(--u-figma));
        align-items: center;
        justify-content: center;
        gap: calc(10 * var(--u-figma));
        padding: 0 calc(20 * var(--u-figma));
        border: 0;
        border-radius: calc(8 * var(--u-figma));
        background: #0c6b53;
        color: #ffffff;
        font-family: inherit;
        font-size: calc(16 * var(--u-figma));
        font-weight: 600;
        white-space: nowrap;
        cursor: pointer;
        transition: background-color .18s ease;
    }

    .nilai-picker-page .filter-submit:hover {
        background: #095642;
        color: #ffffff;
    }

    .nilai-picker-page .filter-icon {
        display: block;
        width: calc(20 * var(--u-figma));
        height: calc(20 * var(--u-figma));
        flex: 0 0 calc(20 * var(--u-figma));
    }

    /* ==================== KARTU KELAS ==================== */
    .nilai-picker-page .class-list {
        display: grid;
        gap: calc(18 * var(--u-figma));
    }

    .nilai-picker-page .class-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: calc(20 * var(--u-figma));
        padding: calc(22 * var(--u-figma)) calc(42 * var(--u-figma)) calc(22 * var(--u-figma)) calc(34 * var(--u-figma));
        border: 1.5px solid #BFEAD0;
        border-radius: calc(18 * var(--u-figma));
        background: #ffffff;
        box-shadow: 0 calc(4 * var(--u-figma)) calc(6 * var(--u-figma)) rgba(0, 92, 75, 0.22);
        color: inherit;
        text-decoration: none;
        transition: border-color .18s ease, box-shadow .18s ease;
    }

    .nilai-picker-page .class-card:hover {
        border-color: #0c6b53;
        box-shadow: 0 calc(6 * var(--u-figma)) calc(12 * var(--u-figma)) rgba(0, 92, 75, 0.24);
    }

    .nilai-picker-page .class-card-main {
        display: flex;
        min-width: 0;
        align-items: center;
        gap: calc(38 * var(--u-figma));
    }

    .nilai-picker-page .class-icon-wrap {
        display: flex;
        width: calc(74 * var(--u-figma));
        height: calc(74 * var(--u-figma));
        flex: 0 0 calc(74 * var(--u-figma));
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #E2F6E9;
        color: #0c6b53;
    }

    .nilai-picker-page .class-icon-wrap svg {
        display: block;
        width: calc(36 * var(--u-figma));
        height: calc(32 * var(--u-figma));
    }

    .nilai-picker-page .class-card h2 {
        margin: 0 0 calc(6 * var(--u-figma));
        color: #182433;
        font-size: calc(19 * var(--u-figma));
        font-weight: 700;
        line-height: 1.25;
        text-transform: uppercase;
    }

    .nilai-picker-page .class-meta {
        display: grid;
        gap: calc(3 * var(--u-figma));
        color: #182433;
        font-size: calc(15 * var(--u-figma));
        font-weight: 600;
        line-height: 1.4;
    }

    .nilai-picker-page .class-meta span {
        display: inline-flex;
        align-items: center;
        gap: calc(16 * var(--u-figma));
    }

    .nilai-picker-page .calendar-icon,
    .nilai-picker-page .clock-icon {
        display: block;
        width: calc(16 * var(--u-figma));
        height: calc(16 * var(--u-figma));
        flex: 0 0 calc(16 * var(--u-figma));
        color: #111111;
    }

    .nilai-picker-page .class-arrow {
        display: block;
        width: calc(30 * var(--u-figma));
        height: calc(30 * var(--u-figma));
        flex: 0 0 calc(30 * var(--u-figma));
        color: #374151;
    }

    .nilai-picker-page .empty-state {
        padding: calc(28 * var(--u-figma)) calc(20 * var(--u-figma));
        border: 1px solid #d5efdc;
        border-radius: calc(14 * var(--u-figma));
        background: #ffffff;
        color: #6b7280;
        font-size: calc(16 * var(--u-figma));
        font-weight: 500;
        text-align: center;
    }

    /* ==================== RESPONSIVE ==================== */
    @media (max-width: 991.98px) {
        .nilai-picker-page { padding-bottom: 24px; }
        .nilai-picker-page .admin-page-head .icon-box svg { width: 22px; height: 22px; }
        .nilai-picker-page .admin-page-head p { margin-top: 3px; }
        .nilai-picker-page .filter-card {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 18px;
            padding: 18px;
            border-radius: 10px;
        }
        .nilai-picker-page .filter-field label { font-size: 13px; margin-bottom: 6px; }
        .nilai-picker-page .filter-field select {
            height: 42px;
            padding: 0 32px 0 12px;
            border-radius: 8px;
            background-position: right 10px center;
            background-size: 16px 16px;
            font-size: 13.5px;
        }
        .nilai-picker-page .search-field { grid-column: 1 / -1; }
        .nilai-picker-page .search-input-wrap .search-icon { left: 14px; width: 18px; height: 18px; }
        .nilai-picker-page .search-input-wrap input { height: 42px; padding: 0 14px 0 42px; border-radius: 8px; font-size: 14px; }
        .nilai-picker-page .filter-submit-row { grid-column: 1 / -1; }
        .nilai-picker-page .filter-submit { width: 100%; min-width: 0; height: 44px; border-radius: 8px; font-size: 14px; gap: 8px; }
        .nilai-picker-page .filter-icon { width: 16px; height: 16px; flex-basis: 16px; }
        .nilai-picker-page .class-list { gap: 12px; }
        .nilai-picker-page .class-card { padding: 16px 20px; border-radius: 14px; gap: 14px; }
        .nilai-picker-page .class-card-main { gap: 16px; }
        .nilai-picker-page .class-icon-wrap { width: 54px; height: 54px; flex-basis: 54px; }
        .nilai-picker-page .class-icon-wrap svg { width: 26px; height: 24px; }
        .nilai-picker-page .class-card h2 { font-size: 16px; margin-bottom: 4px; }
        .nilai-picker-page .class-meta { font-size: 13px; }
        .nilai-picker-page .class-meta span { gap: 10px; }
        .nilai-picker-page .calendar-icon,
        .nilai-picker-page .clock-icon { width: 14px; height: 14px; flex-basis: 14px; }
        .nilai-picker-page .class-arrow { width: 22px; height: 22px; flex-basis: 22px; }
        .nilai-picker-page .empty-state { padding: 20px 16px; border-radius: 12px; font-size: 14px; }
    }

    @media (max-width: 640px) {
        .nilai-picker-page .filter-card { grid-template-columns: 1fr; padding: 16px; }
        .nilai-picker-page .class-card { padding: 14px 16px; }
        .nilai-picker-page .class-card-main { gap: 12px; }
        .nilai-picker-page .class-icon-wrap { width: 46px; height: 46px; flex-basis: 46px; }
        .nilai-picker-page .class-icon-wrap svg { width: 22px; height: 20px; }
        .nilai-picker-page .class-card h2 { font-size: 15px; }
        .nilai-picker-page .class-meta { font-size: 12px; }
    }
</style>

<div class="nilai-picker-page">
    <div class="admin-page-head">
        <a href="{{ route('admin.laporan') }}" class="icon-box" aria-label="Kembali ke laporan">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M19 12H5"/>
                <path d="m12 19-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h2>Nilai Santri</h2>
            <p>Kelola dan Lihat Data Nilai Santri</p>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.nilai') }}" class="filter-card">
        <div class="filter-field">
            <label for="nilaiKelas">Kelas</label>
            <select id="nilaiKelas" name="kelas">
                <option value="Semua" @selected($selectedKelas === 'Semua')>Semua Kelas</option>
                @foreach ($kelasOptions as $kelasOption)
                    <option value="{{ $kelasOption }}" @selected($selectedKelas === $kelasOption)>{{ $kelasOption }}</option>
                @endforeach
            </select>
        </div>
        <div class="filter-field">
            <label for="nilaiTahun">Tahun</label>
            <select id="nilaiTahun" name="tahun">
                <option value="Semua" @selected($tahun === 'Semua')>Semua</option>
                @foreach ($yearOptions as $yearOption)
                    <option value="{{ $yearOption }}" @selected($tahun === (string) $yearOption)>{{ $yearOption }}</option>
                @endforeach
            </select>
        </div>
        <div class="filter-field">
            <label for="nilaiSemester">Semester</label>
            <select id="nilaiSemester" name="semester">
                @foreach (['Semua', 'Ganjil', 'Genap'] as $semesterOption)
                    <option value="{{ $semesterOption }}" @selected($semester === $semesterOption)>{{ $semesterOption }}</option>
                @endforeach
            </select>
        </div>
        <div class="filter-field search-field">
            <label for="nilaiCariKelas" class="visually-hidden">Pencarian Kelas</label>
            <div class="search-input-wrap">
                <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="7"/>
                    <path d="m20 20-3.5-3.5"/>
                </svg>
                <input id="nilaiCariKelas" type="search" name="cari" value="{{ $cari }}" placeholder="Cari Kelas...">
            </div>
        </div>
        <div class="filter-submit-row">
            <button type="submit" class="filter-submit">
                <svg class="filter-icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M3 5a1 1 0 0 1 1-1h16a1 1 0 0 1 .78 1.62L14 14.08V19a1 1 0 0 1-.55.89l-3 1.5A1 1 0 0 1 9 20.5v-6.42L3.22 5.62A1 1 0 0 1 3 5Z"/>
                </svg>
                Tampilkan
            </button>
        </div>
    </form>

    <div class="class-list">
        @forelse ($kelasList as $kelasItem)
            <a href="{{ route('admin.nilai.detail', ['kelas' => $kelasItem->id, 'tahun' => $tahun, 'semester' => $semester]) }}" class="class-card">
                <div class="class-card-main">
                    <div class="class-icon-wrap">
                        <svg viewBox="0 0 32 28" fill="currentColor" aria-hidden="true">
                            <path d="M11 4a2 2 0 0 1 2-2h15a2 2 0 0 1 2 2v12.5a2 2 0 0 1-2 2H14.5v-2.3h13.2V4.3H13.3v5.4H11V4Z"/>
                            <circle cx="7.5" cy="12" r="3.3"/>
                            <path d="M1.5 24.5c0-3.4 2.7-5.8 6-5.8s6 2.4 6 5.8v.5h-12v-.5Z"/>
                        </svg>
                    </div>
                    <div>
                        <h2>{{ mb_strtoupper($kelasItem->nama_kelas) }}</h2>
                        <div class="class-meta">
                            <span>
                                <svg class="calendar-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="3" y="4" width="18" height="17" rx="2.5"/>
                                    <path d="M8 2.5v3M16 2.5v3M3 9h18"/>
                                    <circle cx="8" cy="13" r="0.9" fill="currentColor" stroke="none"/>
                                    <circle cx="12" cy="13" r="0.9" fill="currentColor" stroke="none"/>
                                    <circle cx="16" cy="13" r="0.9" fill="currentColor" stroke="none"/>
                                    <circle cx="8" cy="17" r="0.9" fill="currentColor" stroke="none"/>
                                    <circle cx="12" cy="17" r="0.9" fill="currentColor" stroke="none"/>
                                </svg>
                                {{ $tahun }}
                            </span>
                            <span>
                                <svg class="clock-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path d="M12 7v5l3 2"/>
                                </svg>
                                {{ $semester }}
                            </span>
                        </div>
                    </div>
                </div>
                <svg class="class-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m9 5 7 7-7 7"/>
                </svg>
            </a>
        @empty
            <div class="empty-state">Tidak ada kelas dengan nilai untuk filter yang dipilih.</div>
        @endforelse
    </div>
</div>
@endsection