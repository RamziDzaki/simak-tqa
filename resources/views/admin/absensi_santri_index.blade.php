@extends('layouts.app')

@section('content')
<style>
    .absensi-santri-page {
        color: #182433;
        padding-bottom: calc(24 * var(--u-figma));
    }

    /* ==================== HEADER ==================== */
    .absensi-santri-page .admin-page-head .icon-box svg {
        position: relative;
        z-index: 1;
        display: block;
        width: calc(36 * var(--u-figma));
        height: calc(36 * var(--u-figma));
        color: #0c6b53;
    }

    .absensi-santri-page .admin-page-head .icon-box:hover::before {
        background: #d5eee8;
    }

    .absensi-santri-page .admin-page-head > div:last-child {
        width: auto;
        max-width: 100%;
    }

    .absensi-santri-page .admin-page-head p {
        margin-top: calc(6 * var(--u-figma));
        line-height: 1.3;
    }

    /* ==================== FILTER CARD ==================== */
    .absensi-santri-page .filter-card {
        display: grid;
        grid-template-columns: 1.25fr 1.1fr 0.95fr 0.95fr;
        gap: calc(24 * var(--u-figma));
        margin-bottom: calc(24 * var(--u-figma));
        padding: calc(22 * var(--u-figma)) calc(32 * var(--u-figma)) calc(24 * var(--u-figma));
        border: 1px solid #d5efdc;
        border-radius: calc(10 * var(--u-figma));
        background: #ffffff;
        box-shadow: 0 calc(4 * var(--u-figma)) calc(6 * var(--u-figma)) rgba(0, 92, 75, 0.22);
    }

    .absensi-santri-page .filter-field label {
        display: block;
        margin: 0 0 calc(8 * var(--u-figma));
        color: #182433;
        font-size: calc(16 * var(--u-figma));
        font-weight: 600;
        line-height: 1.3;
    }

    .absensi-santri-page .filter-field select {
        width: 100%;
        height: calc(48 * var(--u-figma));
        padding: 0 calc(40 * var(--u-figma)) 0 calc(16 * var(--u-figma));
        border: 1px solid #cbd5e1;
        border-radius: calc(10 * var(--u-figma));
        background-color: #ffffff;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23182433' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right calc(14 * var(--u-figma)) center;
        background-size: calc(20 * var(--u-figma)) calc(20 * var(--u-figma));
        color: #182433;
        font-family: inherit;
        font-size: calc(16 * var(--u-figma));
        font-weight: 500;
        appearance: none;
        -webkit-appearance: none;
        cursor: pointer;
        outline: none;
        transition: border-color .18s ease, box-shadow .18s ease;
    }

    .absensi-santri-page .filter-field select:focus {
        border-color: #0c6b53;
        box-shadow: 0 0 0 3px rgba(12, 107, 83, 0.12);
    }

    /* ==================== SEARCH + TAMPILKAN ==================== */
    .absensi-santri-page .filter-actions-row {
        display: flex;
        align-items: center;
        gap: calc(26 * var(--u-figma));
        margin-bottom: calc(26 * var(--u-figma));
    }

    .absensi-santri-page .search-box {
        position: relative;
        flex: 1 1 auto;
        min-width: 0;
    }

    .absensi-santri-page .search-box-icon {
        position: absolute;
        left: calc(20 * var(--u-figma));
        top: 50%;
        transform: translateY(-50%);
        display: flex;
        width: calc(24 * var(--u-figma));
        height: calc(24 * var(--u-figma));
        align-items: center;
        justify-content: center;
        color: #374151;
        pointer-events: none;
    }

    .absensi-santri-page .search-box-icon svg {
        width: 100%;
        height: 100%;
        display: block;
    }

    .absensi-santri-page .search-box input {
        width: 100%;
        height: calc(54 * var(--u-figma));
        padding: 0 calc(18 * var(--u-figma)) 0 calc(68 * var(--u-figma));
        border: 1px solid #d1d5db;
        border-radius: calc(10 * var(--u-figma));
        background: #ffffff;
        color: #182433;
        font-family: inherit;
        font-size: calc(16 * var(--u-figma));
        font-weight: 500;
        outline: none;
        transition: border-color .18s ease, box-shadow .18s ease;
    }

    .absensi-santri-page .search-box input::placeholder {
        color: #6b7280;
        font-weight: 400;
    }

    .absensi-santri-page .search-box input:focus {
        border-color: #0c6b53;
        box-shadow: 0 0 0 3px rgba(12, 107, 83, 0.12);
    }

    .absensi-santri-page .btn-tampilkan {
        display: inline-flex;
        flex: 0 0 calc(262 * var(--u-figma));
        height: calc(54 * var(--u-figma));
        align-items: center;
        justify-content: center;
        gap: calc(14 * var(--u-figma));
        padding: 0 calc(22 * var(--u-figma));
        border: 0;
        border-radius: calc(8 * var(--u-figma));
        background: #0c6b53;
        color: #ffffff;
        font-size: calc(17 * var(--u-figma));
        font-weight: 600;
        white-space: nowrap;
        cursor: pointer;
        transition: background-color .18s ease;
    }

    .absensi-santri-page .btn-tampilkan:hover {
        background: #095642;
        color: #ffffff;
    }

    .absensi-santri-page .btn-tampilkan-icon {
        display: inline-flex;
        width: calc(22 * var(--u-figma));
        height: calc(22 * var(--u-figma));
        flex: 0 0 calc(22 * var(--u-figma));
        align-items: center;
        justify-content: center;
    }

    .absensi-santri-page .btn-tampilkan-icon svg {
        width: 100%;
        height: 100%;
        display: block;
    }

    /* ==================== KARTU JADWAL ==================== */
    .absensi-santri-page .jadwal-list {
        display: flex;
        flex-direction: column;
        gap: calc(18 * var(--u-figma));
    }

    .absensi-santri-page .jadwal-card {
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

    .absensi-santri-page .jadwal-card:hover {
        border-color: #0c6b53;
        box-shadow: 0 calc(6 * var(--u-figma)) calc(12 * var(--u-figma)) rgba(0, 92, 75, 0.24);
    }

    .absensi-santri-page .jadwal-card[hidden] {
        display: none !important;
    }

    .absensi-santri-page .jadwal-info {
        display: flex;
        min-width: 0;
        align-items: center;
        gap: calc(38 * var(--u-figma));
    }

    .absensi-santri-page .jadwal-icon {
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

    .absensi-santri-page .jadwal-icon svg {
        width: calc(36 * var(--u-figma));
        height: calc(32 * var(--u-figma));
        display: block;
    }

    .absensi-santri-page .jadwal-info h3 {
        margin: 0 0 calc(6 * var(--u-figma));
        color: #182433;
        font-size: calc(19 * var(--u-figma));
        font-weight: 700;
        line-height: 1.25;
        text-transform: uppercase;
    }

    .absensi-santri-page .jadwal-meta {
        display: flex;
        flex-direction: column;
        gap: calc(3 * var(--u-figma));
    }

    .absensi-santri-page .jadwal-meta span {
        display: flex;
        align-items: center;
        gap: calc(16 * var(--u-figma));
        color: #182433;
        font-size: calc(15 * var(--u-figma));
        font-weight: 600;
        line-height: 1.4;
    }

    .absensi-santri-page .jadwal-meta-icon {
        display: inline-flex;
        width: calc(16 * var(--u-figma));
        height: calc(16 * var(--u-figma));
        flex: 0 0 calc(16 * var(--u-figma));
        align-items: center;
        justify-content: center;
        color: #111111;
    }

    .absensi-santri-page .jadwal-meta-icon svg {
        width: 100%;
        height: 100%;
        display: block;
    }

    .absensi-santri-page .jadwal-arrow {
        display: flex;
        width: calc(30 * var(--u-figma));
        height: calc(30 * var(--u-figma));
        flex: 0 0 calc(30 * var(--u-figma));
        align-items: center;
        justify-content: center;
        color: #374151;
    }

    .absensi-santri-page .jadwal-arrow svg {
        width: 100%;
        height: 100%;
        display: block;
    }

    .absensi-santri-page .empty-card {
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
        .absensi-santri-page { padding-bottom: 24px; }
        .absensi-santri-page .admin-page-head .icon-box svg { width: 22px; height: 22px; }
        .absensi-santri-page .admin-page-head p { margin-top: 3px; }
        .absensi-santri-page .filter-card {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 18px;
            padding: 18px;
            border-radius: 10px;
        }
        .absensi-santri-page .filter-field label { font-size: 13px; margin-bottom: 6px; }
        .absensi-santri-page .filter-field select {
            height: 42px;
            padding: 0 34px 0 12px;
            border-radius: 8px;
            background-position: right 10px center;
            background-size: 16px 16px;
            font-size: 13.5px;
        }
        .absensi-santri-page .filter-actions-row { gap: 12px; margin-bottom: 18px; }
        .absensi-santri-page .search-box-icon { left: 14px; width: 18px; height: 18px; }
        .absensi-santri-page .search-box input { height: 44px; padding: 0 14px 0 42px; border-radius: 8px; font-size: 14px; }
        .absensi-santri-page .btn-tampilkan { flex-basis: 170px; height: 44px; border-radius: 8px; font-size: 14px; gap: 8px; padding: 0 14px; }
        .absensi-santri-page .btn-tampilkan-icon { width: 16px; height: 16px; flex-basis: 16px; }
        .absensi-santri-page .jadwal-list { gap: 12px; }
        .absensi-santri-page .jadwal-card { padding: 16px 20px; border-radius: 14px; gap: 14px; }
        .absensi-santri-page .jadwal-info { gap: 16px; }
        .absensi-santri-page .jadwal-icon { width: 54px; height: 54px; flex-basis: 54px; }
        .absensi-santri-page .jadwal-icon svg { width: 26px; height: 24px; }
        .absensi-santri-page .jadwal-info h3 { font-size: 16px; margin-bottom: 4px; }
        .absensi-santri-page .jadwal-meta span { font-size: 13px; gap: 10px; }
        .absensi-santri-page .jadwal-meta-icon { width: 14px; height: 14px; flex-basis: 14px; }
        .absensi-santri-page .jadwal-arrow { width: 22px; height: 22px; flex-basis: 22px; }
        .absensi-santri-page .empty-card { padding: 20px 16px; border-radius: 12px; font-size: 14px; }
    }

    @media (max-width: 640px) {
        .absensi-santri-page .filter-card { grid-template-columns: 1fr; padding: 16px; }
        .absensi-santri-page .filter-actions-row { flex-direction: column; align-items: stretch; }
        .absensi-santri-page .btn-tampilkan { flex: 0 0 44px; width: 100%; }
        .absensi-santri-page .jadwal-card { padding: 14px 16px; }
        .absensi-santri-page .jadwal-info { gap: 12px; }
        .absensi-santri-page .jadwal-icon { width: 46px; height: 46px; flex-basis: 46px; }
        .absensi-santri-page .jadwal-icon svg { width: 22px; height: 20px; }
        .absensi-santri-page .jadwal-info h3 { font-size: 15px; }
        .absensi-santri-page .jadwal-meta span { font-size: 12px; }
    }
</style>

@php
    $kelasOptionsList = isset($kelasOptions)
        ? collect($kelasOptions)
        : \App\Models\Kelas::orderBy('nama_kelas')->pluck('nama_kelas');

    if ($kelasOptionsList->isEmpty() && isset($jadwals)) {
        $kelasOptionsList = $jadwals->pluck('kelas')->filter()->unique()->values();
    }

    if (isset($selectedKelas) && $selectedKelas !== 'Semua' && $selectedKelas !== '' && ! $kelasOptionsList->contains($selectedKelas)) {
        $kelasOptionsList = $kelasOptionsList->prepend($selectedKelas)->unique()->values();
    }
@endphp

<div class="absensi-santri-page">
    <div class="admin-page-head">
        <a href="{{ route('admin.laporan') }}" class="icon-box" aria-label="Kembali ke laporan">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M19 12H5"/>
                <path d="m12 19-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h2>Absensi Santri</h2>
            <p>Kelola dan Lihat Data Kehadiran Santri</p>
        </div>
    </div>

    <form method="GET" action="{{ route('absensi.santri.index') }}">
        <div class="filter-card">
            <div class="filter-field">
                <label for="attendanceClassFilter">Kelas</label>
                <select id="attendanceClassFilter" name="kelas">
                    <option value="Semua" @selected($selectedKelas === 'Semua')>Semua Kelas</option>
                    @foreach ($kelasOptionsList as $kelasOption)
                        <option value="{{ $kelasOption }}" @selected($selectedKelas === $kelasOption)>{{ $kelasOption }}</option>
                    @endforeach
                </select>
            </div>
            <div class="filter-field">
                <label for="attendanceSubject">Mata Pelajaran</label>
                <select id="attendanceSubject" name="mata_pelajaran">
                    <option value="Semua" @selected($selectedMapel === 'Semua')>Semua Mata Pelajaran</option>
                    @foreach ($mapelOptions as $mapelOption)
                        <option value="{{ $mapelOption }}" @selected($selectedMapel === $mapelOption)>{{ $mapelOption }}</option>
                    @endforeach
                </select>
            </div>
            <div class="filter-field">
                <label for="attendanceHari">Hari</label>
                <select id="attendanceHari" name="hari">
                    <option value="Semua" @selected($selectedHari === 'Semua')>Semua Hari</option>
                    @foreach ($hariOptions as $hariOption)
                        <option value="{{ $hariOption }}" @selected($selectedHari === $hariOption)>{{ $hariOption }}</option>
                    @endforeach
                </select>
            </div>
            <div class="filter-field">
                <label for="attendanceSemester">Semester</label>
                <select id="attendanceSemester" name="semester">
                    <option value="Semua" @selected($selectedSemester === 'Semua')>Semua</option>
                    <option value="Ganjil" @selected($selectedSemester === 'Ganjil')>Ganjil</option>
                    <option value="Genap" @selected($selectedSemester === 'Genap')>Genap</option>
                </select>
            </div>
        </div>

        <div class="filter-actions-row">
            <div class="search-box">
                <span class="search-box-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="7"/>
                        <path d="m20 20-3.5-3.5"/>
                    </svg>
                </span>
                <input type="search" id="attendanceClass" placeholder="Cari Kelas..." aria-label="Cari kelas">
            </div>
            <button type="submit" class="btn-tampilkan">
                <span class="btn-tampilkan-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="currentColor">
                        <path d="M3 5a1 1 0 0 1 1-1h16a1 1 0 0 1 .78 1.62L14 14.08V19a1 1 0 0 1-.55.89l-3 1.5A1 1 0 0 1 9 20.5v-6.42L3.22 5.62A1 1 0 0 1 3 5Z"/>
                    </svg>
                </span>
                Tampilkan
            </button>
        </div>
    </form>

    <div class="jadwal-list" id="attendanceCardList">
        @forelse ($jadwals as $jadwal)
            <a href="{{ route('absensi.santri.detail', $jadwal->id) }}" class="jadwal-card" data-absensi-card>
                <div class="jadwal-info">
                    <div class="jadwal-icon">
                        <svg viewBox="0 0 32 28" fill="currentColor" aria-hidden="true">
                            <path d="M11 4a2 2 0 0 1 2-2h15a2 2 0 0 1 2 2v12.5a2 2 0 0 1-2 2H14.5v-2.3h13.2V4.3H13.3v5.4H11V4Z"/>
                            <circle cx="7.5" cy="12" r="3.3"/>
                            <path d="M1.5 24.5c0-3.4 2.7-5.8 6-5.8s6 2.4 6 5.8v.5h-12v-.5Z"/>
                        </svg>
                    </div>
                    <div>
                        <h3>{{ strtoupper($jadwal->kelas) }} - {{ strtoupper($jadwal->mata_pelajaran) }}</h3>
                        <div class="jadwal-meta">
                            <span>
                                <span class="jadwal-meta-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="3" y="4" width="18" height="17" rx="2.5"/>
                                        <path d="M8 2.5v3M16 2.5v3M3 9h18"/>
                                        <circle cx="8" cy="13" r="0.9" fill="currentColor" stroke="none"/>
                                        <circle cx="12" cy="13" r="0.9" fill="currentColor" stroke="none"/>
                                        <circle cx="16" cy="13" r="0.9" fill="currentColor" stroke="none"/>
                                        <circle cx="8" cy="17" r="0.9" fill="currentColor" stroke="none"/>
                                        <circle cx="12" cy="17" r="0.9" fill="currentColor" stroke="none"/>
                                    </svg>
                                </span>
                                {{ $jadwal->hari }}
                            </span>
                            <span>
                                <span class="jadwal-meta-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="12" cy="12" r="9"/>
                                        <path d="M12 7v5l3 2"/>
                                    </svg>
                                </span>
                                {{ $jadwal->waktu_mulai ? \Carbon\Carbon::parse($jadwal->waktu_mulai)->format('H.i') : '-' }} - {{ $jadwal->waktu_selesai ? \Carbon\Carbon::parse($jadwal->waktu_selesai)->format('H.i') : '-' }}
                            </span>
                            <span>
                                <span class="jadwal-meta-icon">
                                    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                        <circle cx="12" cy="7.5" r="4"/>
                                        <path d="M4.5 20.5c0-3.6 3.35-6 7.5-6s7.5 2.4 7.5 6v.5h-15v-.5Z"/>
                                    </svg>
                                </span>
                                {{ $jadwal->guru }}
                            </span>
                        </div>
                    </div>
                </div>
                <span class="jadwal-arrow" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m9 5 7 7-7 7"/>
                    </svg>
                </span>
            </a>
        @empty
            <div class="empty-card">Tidak ada jadwal untuk filter ini.</div>
        @endforelse

        @if ($jadwals->isNotEmpty())
            <div class="empty-card" id="emptySearchCard" style="display: none;">
                Kelas yang kamu cari tidak ditemukan.
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
    (() => {
        const searchInput = document.getElementById('attendanceClass');
        if (!searchInput) return;

        const cards = Array.from(document.querySelectorAll('[data-absensi-card]'));
        const emptySearchCard = document.getElementById('emptySearchCard');

        const filterCards = () => {
            const query = searchInput.value.trim().toLocaleLowerCase('id');
            let visibleCount = 0;

            cards.forEach((card) => {
                const match = query === '' || card.textContent.toLocaleLowerCase('id').includes(query);
                card.hidden = !match;
                if (match) visibleCount++;
            });

            if (emptySearchCard) {
                emptySearchCard.style.display = (visibleCount === 0 && cards.length > 0) ? 'block' : 'none';
            }
        };

        searchInput.addEventListener('input', filterCards);
    })();
</script>
@endpush
@endsection