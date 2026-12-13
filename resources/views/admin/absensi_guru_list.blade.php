@extends('layouts.app')

@section('content')
@php
    $jadwalFilterOptions = \App\Models\Jadwal::query()
        ->whereNotNull('kelas')
        ->whereNotNull('mata_pelajaran')
        ->get(['kelas', 'mata_pelajaran']);
    $kelasOptions = $jadwalFilterOptions->pluck('kelas')->filter()->unique()->sort()->values();
    $mapelOptions = $jadwalFilterOptions->pluck('mata_pelajaran')->filter()->unique()->sort()->values();
@endphp

<style>
    .absensi-guru-page { color: #111; }
    .absensi-guru-page .page-header {
        display: flex;
        align-items: center;
        gap: 18px;
        margin: 0 0 24px;
    }
    .absensi-guru-page .back-btn {
        display: flex;
        width: 66px;
        height: 66px;
        flex: 0 0 66px;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #DCFCE7;
        color: #005C4B;
        font-size: 32px;
        text-decoration: none;
    }
    .absensi-guru-page .page-header h2 { margin: 0; font-size: 28px; font-weight: 700; line-height: 1.2; }
    .absensi-guru-page .page-header p { margin: 3px 0 0; font-size: 15px; font-weight: 600; }

    .absensi-guru-page .filter-card {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 26px;
        margin-bottom: 16px;
        padding: 20px 34px 22px;
        border: 1px solid #d5efdc;
        border-radius: 9px;
        background: #fff;
        box-shadow: 0 2px 4px rgba(0, 92, 75, .2);
    }
    .absensi-guru-page .filter-field { min-width: 0; }
    .absensi-guru-page .filter-field label {
        display: block;
        margin: 0 0 6px 3px;
        font-size: 14px;
        font-weight: 600;
    }
    .absensi-guru-page .filter-field select {
        width: 100%;
        height: 42px;
        padding: 0 12px;
        border: 1px solid #c9c9c9;
        border-radius: 8px;
        background: #fff;
        color: #111;
        font: inherit;
        font-size: 14px;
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
        grid-template-columns: minmax(0, 1fr) 228px;
        gap: 16px;
        margin-bottom: 16px;
    }
    .absensi-guru-page .search-wrap { position: relative; min-width: 0; }
    .absensi-guru-page .search-wrap i {
        position: absolute;
        top: 50%;
        left: 16px;
        transform: translateY(-50%);
        color: #777;
        font-size: 21px;
        pointer-events: none;
    }
    .absensi-guru-page .search-input {
        width: 100%;
        height: 44px;
        padding: 0 14px 0 60px;
        border: 1px solid #ddd;
        border-radius: 8px;
        background: #fff;
        font: inherit;
        font-size: 13px;
    }
    .absensi-guru-page .btn-tampilkan {
        height: 44px;
        border: 0;
        border-radius: 7px;
        background: #005C4B;
        color: #fff;
        font: inherit;
        font-size: 14px;
        font-weight: 700;
    }
    .absensi-guru-page .btn-tampilkan:hover { background: #004b3d; }

    .absensi-guru-page .guru-list { display: grid; gap: 13px; }
    .absensi-guru-page .guru-card {
        min-height: 145px;
        display: flex;
        align-items: center;
        gap: 25px;
        padding: 20px 28px;
        border: 1px solid #d5efdc;
        border-radius: 22px;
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
        width: 68px;
        height: 68px;
        flex: 0 0 68px;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #DCFCE7;
        color: #005C4B;
        font-size: 27px;
    }
    .absensi-guru-page .guru-details { min-width: 0; flex: 1; }
    .absensi-guru-page .guru-details h3 { margin: 0 0 3px; font-size: 16px; font-weight: 700; }
    .absensi-guru-page .guru-meta {
        display: grid;
        gap: 2px;
        color: #111;
        font-size: 12px;
        font-weight: 600;
    }
    .absensi-guru-page .guru-meta span { display: flex; align-items: center; gap: 8px; }
    .absensi-guru-page .guru-meta i { width: 14px; color: #111; text-align: center; }
    .absensi-guru-page .card-arrow { margin-left: auto; color: #111; font-size: 26px; }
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
        .absensi-guru-page .filter-card { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; padding: 20px; }
    }
    @media (max-width: 575.98px) {
        .absensi-guru-page .page-header { gap: 12px; }
        .absensi-guru-page .back-btn { width: 50px; height: 50px; flex-basis: 50px; font-size: 24px; }
        .absensi-guru-page .page-header h2 { font-size: 22px; }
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
                <option value="">Semua Kelas</option>
                @foreach ($kelasOptions as $kelasOption)
                    <option value="{{ $kelasOption }}">{{ $kelasOption }}</option>
                @endforeach
            </select>
        </div>
        <div class="filter-field">
            <label for="guruSubjectFilter">Mata Pelajaran</label>
            <select id="guruSubjectFilter">
                <option value="">Semua Mata Pelajaran</option>
                @foreach ($mapelOptions as $mapelOption)
                    <option value="{{ $mapelOption }}">{{ $mapelOption }}</option>
                @endforeach
            </select>
        </div>
        <div class="filter-field">
            <label for="guruDayFilter">Hari</label>
            <select id="guruDayFilter" aria-label="Hari (tampilan saja)">
                <option>Senin</option>
                <option>Selasa</option>
                <option>Rabu</option>
                <option>Kamis</option>
                <option>Jumat</option>
                <option>Sabtu</option>
                <option>Minggu</option>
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
                $jadwalGuru = \App\Models\Jadwal::where('guru', $guru->name)->first();
            @endphp
            <a
                href="{{ url('/admin/absensi-guru/'.$guru->id.'/detail') }}"
                class="guru-card"
                data-guru-card
                data-kelas="{{ $jadwalGuru->kelas ?? '' }}"
                data-mapel="{{ $jadwalGuru->mata_pelajaran ?? '' }}"
            >
                <div class="avatar-circle"><i class="fa-solid fa-chalkboard-user" aria-hidden="true"></i></div>
                <div class="guru-details">
                    <h3 class="guru-name">{{ $guru->name }}</h3>
                    <div class="guru-meta">
                        @if ($jadwalGuru)
                            <span><i class="fa-regular fa-calendar" aria-hidden="true"></i>{{ $jadwalGuru->hari }}</span>
                            <span><i class="fa-solid fa-door-open" aria-hidden="true"></i>{{ $jadwalGuru->kelas }}</span>
                            <span><i class="fa-solid fa-book" aria-hidden="true"></i>{{ $jadwalGuru->mata_pelajaran }}</span>
                            <span><i class="fa-regular fa-clock" aria-hidden="true"></i>{{ $jadwalGuru->waktu_mulai }} - {{ $jadwalGuru->waktu_selesai }}</span>
                        @else
                            <span><i class="fa-regular fa-calendar" aria-hidden="true"></i>Belum ada jadwal</span>
                        @endif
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
        const emptySearch = document.getElementById('emptyGuruSearch');

        document.getElementById('applyGuruFilters').addEventListener('click', () => {
            const query = search.value.trim().toLocaleLowerCase('id');
            let visibleCount = 0;

            cards.forEach((card) => {
                const nameMatches = card.querySelector('.guru-name').textContent.toLocaleLowerCase('id').includes(query);
                const classMatches = !classFilter.value || card.dataset.kelas === classFilter.value;
                const subjectMatches = !subjectFilter.value || card.dataset.mapel === subjectFilter.value;
                const visible = nameMatches && classMatches && subjectMatches;

                card.hidden = !visible;
                if (visible) visibleCount++;
            });

            emptySearch.style.display = cards.length > 0 && visibleCount === 0 ? 'block' : 'none';
        });
    })();
</script>
@endpush
@endsection
