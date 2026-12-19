@extends('layouts.app')

@section('content')
@php
    $jadwalFilterOptions = \App\Models\Jadwal::query()
        ->whereNotNull('kelas')
        ->whereNotNull('mata_pelajaran')
        ->get(['kelas', 'mata_pelajaran', 'hari']);
    $kelasOptions = $jadwalFilterOptions->pluck('kelas')->filter()->unique()->sort()->values();
    $mapelOptions = $jadwalFilterOptions->pluck('mata_pelajaran')->filter()->unique()->sort()->values();
    $hariOptions = $jadwalFilterOptions->pluck('hari')->filter()->unique()->sort()->values();
    $selectedKelas = request()->query('kelas', $kelasOptions->first() ?? '');
    $selectedMapel = request()->query('mata_pelajaran', $mapelOptions->first() ?? '');
    $selectedHari = request()->query('hari', $hariOptions->first() ?? '');
@endphp

<style>
    .absensi-guru-page {
        --u: 1px;
        width: calc(100% - 34px);
        min-width: 0;
        margin: 0 0 0 16px;
        color: #111;
    }
    .absensi-guru-page .page-header {
        display: flex;
        align-items: center;
        gap: calc(14 * var(--u));
        margin: 0 0 calc(20 * var(--u));
    }
    .absensi-guru-page .back-btn {
        display: inline-flex;
        width: calc(54 * var(--u));
        height: calc(54 * var(--u));
        flex: 0 0 calc(54 * var(--u));
        align-items: center;
        justify-content: center;
        border-radius: calc(14 * var(--u));
        background: #DCFCE7;
        color: #005C4B;
        font-size: calc(24 * var(--u));
        text-decoration: none;
    }
    .absensi-guru-page .page-header h2 { margin: 0; font-size: calc(25 * var(--u)); font-weight: 700; line-height: 1.2; }
    .absensi-guru-page .page-header p { margin: calc(3 * var(--u)) 0 0; font-size: calc(13 * var(--u)); font-weight: 600; }

    .absensi-guru-page .filter-card {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: calc(20 * var(--u));
        margin-bottom: calc(12 * var(--u));
        padding: calc(25 * var(--u)) calc(30 * var(--u));
        border: 1px solid #d5efdc;
        border-radius: calc(9 * var(--u));
        background: #fff;
        box-shadow: 0 2px 4px rgba(0, 92, 75, .2);
    }
    .absensi-guru-page .filter-field { min-width: 0; }
    .absensi-guru-page .filter-field label {
        display: block;
        margin: 0 0 calc(6 * var(--u)) calc(3 * var(--u));
        font-size: calc(13 * var(--u));
        font-weight: 600;
    }
    .absensi-guru-page .filter-field select {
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
    .absensi-guru-page .filter-field select:focus,
    .absensi-guru-page .search-input:focus {
        border-color: #24B896;
        box-shadow: 0 0 0 3px rgba(36, 184, 150, .15);
        outline: none;
    }
    .absensi-guru-page .filter-actions {
        display: grid;
        grid-template-columns: minmax(0, 1fr) calc(190 * var(--u));
        gap: calc(14 * var(--u));
        margin-bottom: calc(15 * var(--u));
    }
    .absensi-guru-page .search-wrap { position: relative; min-width: 0; }
    .absensi-guru-page .search-wrap i {
        position: absolute;
        top: 50%;
        left: calc(15 * var(--u));
        transform: translateY(-50%);
        color: #777;
        font-size: calc(19 * var(--u));
        pointer-events: none;
    }
    .absensi-guru-page .search-input {
        width: 100%;
        height: calc(42 * var(--u));
        padding: 0 calc(12 * var(--u)) 0 calc(44 * var(--u));
        border: 1px solid #ddd;
        border-radius: calc(7 * var(--u));
        background: #fff;
        font: inherit;
        font-size: calc(12 * var(--u));
    }
    .absensi-guru-page .btn-tampilkan {
        height: calc(42 * var(--u));
        border: 0;
        border-radius: calc(7 * var(--u));
        background: #005C4B;
        color: #fff;
        font: inherit;
        font-size: calc(13 * var(--u));
        font-weight: 700;
    }
    .absensi-guru-page .btn-tampilkan:hover { background: #004b3d; }

    .absensi-guru-page .guru-list { display: grid; gap: calc(13 * var(--u)); }
    .absensi-guru-page .guru-card {
        min-height: calc(151 * var(--u));
        display: flex;
        align-items: center;
        gap: calc(18 * var(--u));
        padding: calc(14 * var(--u)) calc(22 * var(--u));
        border: 1px solid #d5efdc;
        border-radius: calc(17 * var(--u));
        background: #fff;
        box-shadow: 0 2px 4px rgba(0, 92, 75, .25);
        color: inherit;
        text-decoration: none;
        transition: transform .18s ease, box-shadow .18s ease;
    }
    .absensi-guru-page .guru-card:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(0, 92, 75, .22);
    }
    .absensi-guru-page .guru-card[hidden] { display: none; }
    .absensi-guru-page .avatar-circle {
        display: flex;
        width: calc(62 * var(--u));
        height: calc(62 * var(--u));
        flex: 0 0 calc(62 * var(--u));
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #DCFCE7;
        color: #005C4B;
        font-size: calc(22 * var(--u));
    }
    .absensi-guru-page .guru-details { min-width: 0; flex: 1; }
    .absensi-guru-page .guru-details h3 { margin: 0 0 calc(3 * var(--u)); font-size: calc(14 * var(--u)); font-weight: 700; }
    .absensi-guru-page .guru-meta {
        display: grid;
        gap: calc(2 * var(--u));
        color: #111;
        font-size: calc(11 * var(--u));
        font-weight: 600;
    }
    .absensi-guru-page .guru-meta span { display: flex; align-items: center; gap: calc(7 * var(--u)); }
    .absensi-guru-page .guru-meta i { width: calc(13 * var(--u)); color: #111; text-align: center; }
    .absensi-guru-page .card-arrow { margin-left: auto; color: #111; font-size: calc(24 * var(--u)); }
    .absensi-guru-page .empty-list {
        padding: 24px;
        border: 1px solid #d5efdc;
        border-radius: 12px;
        background: #fff;
        color: #6b7280;
        text-align: center;
    }
    .absensi-guru-page .empty-search { display: none; }

    @media (max-width: 900px) {
        .absensi-guru-page { width: 100%; margin: 0; }
        .absensi-guru-page .filter-card { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; padding: 16px; }
    }
    @media (max-width: 575.98px) {
        .absensi-guru-page .page-header { gap: 12px; }
        .absensi-guru-page .back-btn { width: 46px; height: 46px; flex-basis: 46px; font-size: 21px; }
        .absensi-guru-page .page-header h2 { font-size: 20px; }
        .absensi-guru-page .page-header p { font-size: 12px; }
        .absensi-guru-page .filter-card { grid-template-columns: 1fr; gap: 12px; padding: 16px; }
        .absensi-guru-page .filter-actions { grid-template-columns: 1fr; gap: 10px; }
        .absensi-guru-page .guru-card { min-height: 120px; gap: 14px; padding: 16px; border-radius: 16px; }
        .absensi-guru-page .avatar-circle { width: 54px; height: 54px; flex-basis: 54px; font-size: 22px; }
        .absensi-guru-page .guru-details h3 { font-size: 14px; }
        .absensi-guru-page .guru-meta { font-size: 11px; }
        .absensi-guru-page .card-arrow { font-size: 22px; }
    }
</style>

<div class="absensi-guru-page">
    <div class="page-header">
        <a href="{{ url('/admin/laporan') }}" class="back-btn" aria-label="Kembali ke Laporan">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <div>
            <h2>Absensi Guru</h2>
            <p>Kelola dan Lihat Data Kehadiran Guru</p>
        </div>
    </div>

    <div class="filter-card">
        <div class="filter-field">
            <label for="guruClassFilter">Kelas</label>
            <select id="guruClassFilter">
                <option value="" @selected($selectedKelas === '')>Semua Kelas</option>
                @foreach ($kelasOptions as $kelasOption)
                    <option value="{{ $kelasOption }}" @selected($selectedKelas === $kelasOption)>{{ $kelasOption }}</option>
                @endforeach
            </select>
        </div>
        <div class="filter-field">
            <label for="guruSubjectFilter">Mata Pelajaran</label>
            <select id="guruSubjectFilter">
                <option value="" @selected($selectedMapel === '')>Semua Mata Pelajaran</option>
                @foreach ($mapelOptions as $mapelOption)
                    <option value="{{ $mapelOption }}" @selected($selectedMapel === $mapelOption)>{{ $mapelOption }}</option>
                @endforeach
            </select>
        </div>
        <div class="filter-field">
            <label for="guruDayFilter">Hari</label>
            <select id="guruDayFilter" aria-label="Hari (tampilan saja)">
                <option value="" @selected($selectedHari === '')>Semua Hari</option>
                @foreach ($hariOptions as $hariOption)
                    <option value="{{ $hariOption }}" @selected($selectedHari === $hariOption)>{{ $hariOption }}</option>
                @endforeach
            </select>
        </div>
        <div class="filter-field">
            <label for="guruSemesterFilter">Semester</label>
            <select id="guruSemesterFilter" aria-label="Semester (tampilan saja)">
                <option>Ganjil</option>
                <option>Genap</option>
            </select>
        </div>
    </div>

    <div class="filter-actions">
        <div class="search-wrap">
            <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
            <input id="guruSearch" class="search-input" type="search" placeholder="Cari Nama Guru..." aria-label="Cari Nama Guru">
        </div>
        <button id="applyGuruFilters" type="button" class="btn-tampilkan">
            <i class="fa-solid fa-filter me-2" aria-hidden="true"></i>Tampilkan
        </button>
    </div>

    <div class="guru-list" id="guruList">
        @forelse ($gurus as $guru)
            @php
                $jadwalsGuru = $jadwalsByGuru->get($guru->name, collect());
                $kelasGuru = $jadwalsGuru->pluck('kelas')->filter()->unique()->values();
                $mapelGuru = $jadwalsGuru->pluck('mata_pelajaran')->filter()->unique()->values();
                $hariGuru = $jadwalsGuru->pluck('hari')->filter()->unique()->values();
            @endphp
            <a
                href="{{ url('/admin/absensi-guru/'.$guru->id.'/detail') }}"
                class="guru-card"
                data-guru-card
                data-kelas="{{ $kelasGuru->toJson() }}"
                data-mapel="{{ $mapelGuru->toJson() }}"
                data-hari="{{ $hariGuru->toJson() }}"
            >
                <div class="avatar-circle"><i class="fa-solid fa-chalkboard-user" aria-hidden="true"></i></div>
                <div class="guru-details">
                    <h3 class="guru-name">{{ $guru->name }}</h3>
                    <div class="guru-meta">
                        @forelse ($jadwalsGuru as $jadwalGuru)
                            <span><i class="fa-regular fa-calendar" aria-hidden="true"></i>{{ $jadwalGuru->hari }}</span>
                            <span><i class="fa-solid fa-door-open" aria-hidden="true"></i>{{ $jadwalGuru->kelas }}</span>
                            <span><i class="fa-solid fa-book" aria-hidden="true"></i>{{ $jadwalGuru->mata_pelajaran }}</span>
                            <span><i class="fa-regular fa-clock" aria-hidden="true"></i>{{ \Carbon\Carbon::parse($jadwalGuru->waktu_mulai)->format('H.i') }} - {{ \Carbon\Carbon::parse($jadwalGuru->waktu_selesai)->format('H.i') }}</span>
                        @empty
                            <span><i class="fa-regular fa-calendar" aria-hidden="true"></i>Belum ada jadwal</span>
                        @endforelse
                    </div>
                </div>
                <i class="fa-solid fa-chevron-right card-arrow" aria-hidden="true"></i>
            </a>
        @empty
            <div class="empty-list">Belum ada data guru.</div>
        @endforelse
        <div class="empty-list empty-search" id="emptyGuruSearch">Tidak ada guru yang cocok dengan pencarian.</div>
    </div>
</div>

@push('scripts')
<script>
    (() => {
        const cards = Array.from(document.querySelectorAll('[data-guru-card]'));
        const search = document.getElementById('guruSearch');
        const classFilter = document.getElementById('guruClassFilter');
        const subjectFilter = document.getElementById('guruSubjectFilter');
        const dayFilter = document.getElementById('guruDayFilter');
        const emptySearch = document.getElementById('emptyGuruSearch');
        const page = document.querySelector('.absensi-guru-page');
        const parseList = (value) => {
            try {
                const parsed = JSON.parse(value || '[]');
                return Array.isArray(parsed) ? parsed : [];
            } catch {
                return [];
            }
        };

        const updateUnit = () => {
            const unit = Math.min(1.5, Math.max(.9, page.clientWidth / 802));
            page.style.setProperty('--u', `${unit}px`);
        };
        const resizeObserver = new ResizeObserver(updateUnit);
        resizeObserver.observe(page);
        updateUnit();

        document.getElementById('applyGuruFilters').addEventListener('click', () => {
            const query = search.value.trim().toLocaleLowerCase('id');
            let visibleCount = 0;

            cards.forEach((card) => {
                const nameMatches = card.querySelector('.guru-name').textContent.toLocaleLowerCase('id').includes(query);
                const classMatches = !classFilter.value || parseList(card.dataset.kelas).includes(classFilter.value);
                const subjectMatches = !subjectFilter.value || parseList(card.dataset.mapel).includes(subjectFilter.value);
                const dayMatches = !dayFilter.value || parseList(card.dataset.hari).includes(dayFilter.value);
                const visible = nameMatches && classMatches && subjectMatches && dayMatches;

                card.hidden = !visible;
                if (visible) visibleCount++;
            });

            emptySearch.style.display = cards.length > 0 && visibleCount === 0 ? 'block' : 'none';
        });
    })();
</script>
@endpush
@endsection
