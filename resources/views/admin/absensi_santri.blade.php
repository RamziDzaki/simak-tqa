@extends('layouts.app')

@section('content')
<style>
    .absensi-santri-page {
        --u: 1px;
        width: calc(100% - 34px);
        min-width: 0;
        margin: 0 0 0 16px;
        color: #111;
    }
    .absensi-santri-page .page-header {
        display: flex;
        align-items: center;
        gap: calc(14 * var(--u));
        margin: 0 0 calc(22 * var(--u));
    }
    .absensi-santri-page .back-button {
        display: inline-flex;
        width: calc(54 * var(--u));
        height: calc(54 * var(--u));
        flex: 0 0 calc(54 * var(--u));
        align-items: center;
        justify-content: center;
        border-radius: calc(15 * var(--u));
        background: #DCFCE7;
        color: #005C4B;
        font-size: calc(26 * var(--u));
        text-decoration: none;
    }
    .absensi-santri-page .page-header h1 {
        margin: 0;
        color: #111;
        font-size: calc(25 * var(--u));
        font-weight: 700;
        line-height: 1.2;
    }
    .absensi-santri-page .page-header p {
        margin: calc(3 * var(--u)) 0 0;
        color: #111;
        font-size: calc(14 * var(--u));
        font-weight: 600;
    }
    .absensi-santri-page .filter-card {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: calc(20 * var(--u));
        margin-bottom: calc(12 * var(--u));
        padding: calc(25 * var(--u)) calc(30 * var(--u));
        border: 1px solid #d5efdc;
        border-radius: calc(10 * var(--u));
        background: #fff;
        box-shadow: 0 2px 4px rgba(0, 92, 75, .2);
    }
    .absensi-santri-page .filter-field { min-width: 0; }
    .absensi-santri-page .filter-field label {
        display: block;
        margin: 0 0 calc(6 * var(--u)) calc(3 * var(--u));
        color: #111;
        font-size: calc(13 * var(--u));
        font-weight: 600;
    }
    .absensi-santri-page .filter-field select {
        width: 100%;
        height: calc(42 * var(--u));
        padding: 0 calc(11 * var(--u));
        border: 1px solid #c9c9c9;
        border-radius: calc(7 * var(--u));
        background: #fff;
        color: #111;
        font: inherit;
        font-size: calc(13 * var(--u));
        font-weight: 600;
    }
    .absensi-santri-page .filter-actions {
        display: grid;
        grid-template-columns: minmax(0, 1fr) calc(190 * var(--u));
        gap: calc(14 * var(--u));
        margin-bottom: calc(15 * var(--u));
    }
    .absensi-santri-page .search-wrap { position: relative; min-width: 0; }
    .absensi-santri-page .search-wrap i {
        position: absolute;
        top: 50%;
        left: calc(15 * var(--u));
        transform: translateY(-50%);
        color: #777;
        font-size: calc(19 * var(--u));
        pointer-events: none;
    }
    .absensi-santri-page .search-input {
        width: 100%;
        height: calc(42 * var(--u));
        padding: 0 calc(12 * var(--u)) 0 calc(44 * var(--u));
        border: 1px solid #ddd;
        border-radius: calc(7 * var(--u));
        background: #fff;
        color: #111;
        font: inherit;
        font-size: calc(12 * var(--u));
    }
    .absensi-santri-page .filter-button {
        height: calc(42 * var(--u));
        border: 0;
        border-radius: calc(7 * var(--u));
        background: #005C4B;
        color: #fff;
        font: inherit;
        font-size: calc(13 * var(--u));
        font-weight: 700;
    }
    .absensi-santri-page .filter-button:hover { background: #004b3d; }
    .absensi-santri-page .schedule-list {
        display: grid;
        gap: calc(16 * var(--u));
    }
    .absensi-santri-page .schedule-card {
        display: grid;
        grid-template-columns: calc(62 * var(--u)) minmax(0, 1fr) calc(30 * var(--u));
        align-items: center;
        gap: calc(17 * var(--u));
        min-height: calc(128 * var(--u));
        padding: calc(14 * var(--u)) calc(20 * var(--u));
        border: 1px solid #d5efdc;
        border-radius: calc(17 * var(--u));
        background: #fff;
        box-shadow: 0 2px 4px rgba(0, 92, 75, .2);
        color: #111;
        text-decoration: none;
        transition: box-shadow .15s ease, transform .15s ease;
    }
    .absensi-santri-page .schedule-card:hover {
        color: #111;
        box-shadow: 0 4px 10px rgba(0, 92, 75, .2);
        transform: translateY(-1px);
    }
    .absensi-santri-page .schedule-icon {
        display: flex;
        width: calc(62 * var(--u));
        height: calc(62 * var(--u));
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #DCFCE7;
        color: #005C4B;
        font-size: calc(22 * var(--u));
    }
    .absensi-santri-page .schedule-information {
        display: block;
        min-width: 0;
    }
    .absensi-santri-page .schedule-title {
        margin: 0 0 calc(3 * var(--u));
        font-size: calc(14 * var(--u));
        font-weight: 700;
        text-transform: uppercase;
    }
    .absensi-santri-page .schedule-facts {
        display: grid;
        gap: calc(2 * var(--u));
    }
    .absensi-santri-page .schedule-facts span {
        display: flex;
        align-items: center;
        gap: calc(7 * var(--u));
        color: #111;
        font-size: calc(11 * var(--u));
        font-weight: 600;
        line-height: 1.3;
    }
    .absensi-santri-page .schedule-facts i {
        width: calc(13 * var(--u));
        text-align: center;
    }
    .absensi-santri-page .schedule-arrow {
        color: #111;
        font-size: calc(24 * var(--u));
        text-align: center;
    }
    .absensi-santri-page .empty-state {
        padding: calc(28 * var(--u));
        border: 1px solid #d5efdc;
        border-radius: calc(12 * var(--u));
        background: #fff;
        color: #64716d;
        text-align: center;
    }
    @media (max-width: 900px) {
        .absensi-santri-page { width: 100%; margin: 0; }
        .absensi-santri-page .filter-card { gap: 14px; padding: 16px; }
    }
    @media (max-width: 575.98px) {
        .absensi-santri-page .page-header { gap: 12px; }
        .absensi-santri-page .page-header h1 { font-size: 20px; }
        .absensi-santri-page .page-header p { font-size: 12px; }
        .absensi-santri-page .filter-card { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
        .absensi-santri-page .filter-actions { grid-template-columns: 1fr; gap: 10px; }
        .absensi-santri-page .schedule-card { grid-template-columns: 44px minmax(0, 1fr) 22px; gap: 10px; padding: 12px; }
        .absensi-santri-page .schedule-icon { width: 42px; height: 42px; font-size: 18px; }
        .absensi-santri-page .schedule-title { font-size: 12px; }
        .absensi-santri-page .schedule-facts span { font-size: 10px; }
    }
</style>

<div class="absensi-santri-page">
    <header class="page-header">
        <a href="{{ url('/admin/laporan') }}" class="back-button" aria-label="Kembali ke Laporan">
            <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
        </a>
        <div>
            <h1>Absensi Santri</h1>
            <p>Kelola dan Lihat Data Kehadiran Santri</p>
        </div>
    </header>

    <form method="GET" action="{{ route('absensi.santri.index') }}">
        <div class="filter-card">
            <div class="filter-field">
                <label for="attendanceClass">Kelas</label>
                <select id="attendanceClass" name="kelas">
                    <option value="Semua" @selected($selectedKelas === 'Semua')>Semua Kelas</option>
                    @foreach ($kelasOptions as $kelasOption)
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
                <label for="attendanceDay">Hari</label>
                <select id="attendanceDay" name="hari">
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
        <div class="filter-actions">
            <div class="search-wrap">
                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                <input id="classSearch" class="search-input" type="search" placeholder="Cari Kelas..." aria-label="Cari Kelas">
            </div>
            <button type="submit" class="filter-button">
                <i class="fa-solid fa-filter me-2" aria-hidden="true"></i>Tampilkan
            </button>
        </div>
    </form>

    <div class="schedule-list" id="scheduleList">
        @forelse ($jadwals as $jadwal)
            <a
                href="{{ route('absensi.santri.detail', ['jadwal_id' => $jadwal->id]) }}"
                class="schedule-card"
                data-schedule-card
                data-class="{{ $jadwal->kelas }}"
            >
                <span class="schedule-icon"><i class="fa-solid fa-chalkboard-user" aria-hidden="true"></i></span>
                <span class="schedule-information">
                    <span class="schedule-title">{{ strtoupper($jadwal->kelas) }} - {{ strtoupper($jadwal->mata_pelajaran) }}</span>
                    <span class="schedule-facts">
                        <span><i class="fa-regular fa-calendar" aria-hidden="true"></i>{{ $jadwal->hari }}</span>
                        <span><i class="fa-regular fa-clock" aria-hidden="true"></i>{{ \Carbon\Carbon::parse($jadwal->waktu_mulai)->format('H.i') }} - {{ \Carbon\Carbon::parse($jadwal->waktu_selesai)->format('H.i') }}</span>
                        <span><i class="fa-solid fa-user" aria-hidden="true"></i>{{ $jadwal->guru }}</span>
                    </span>
                </span>
                <span class="schedule-arrow"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></span>
            </a>
        @empty
            <div class="empty-state">Tidak ada jadwal dengan pertemuan yang sesuai filter.</div>
        @endforelse
    </div>
</div>

@push('scripts')
<script>
    (() => {
        const page = document.querySelector('.absensi-santri-page');
        const cards = Array.from(page.querySelectorAll('[data-schedule-card]'));
        const search = document.getElementById('classSearch');
        const updateUnit = () => {
            const unit = Math.min(1, Math.max(.7, page.clientWidth / 802));
            page.style.setProperty('--u', `${unit}px`);
        };
        const resizeObserver = new ResizeObserver(updateUnit);
        resizeObserver.observe(page);
        updateUnit();

        search.addEventListener('input', () => {
            const value = search.value.trim().toLocaleLowerCase('id');
            cards.forEach((card) => {
                card.hidden = !card.dataset.class.toLocaleLowerCase('id').includes(value);
            });
        });
    })();
</script>
@endpush
@endsection
