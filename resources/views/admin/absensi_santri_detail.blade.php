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
    .attendance-detail-page {
        --u: 1px;
        width: calc(100% - 34px);
        min-width: 0;
        margin: 0 0 0 16px;
        color: #111;
    }
    .attendance-detail-page .page-header {
        display: flex;
        align-items: center;
        gap: calc(14 * var(--u));
        margin: 0 0 calc(18 * var(--u));
    }
    .attendance-detail-page .back-link {
        display: inline-flex;
        width: calc(52 * var(--u));
        height: calc(52 * var(--u));
        flex: 0 0 calc(52 * var(--u));
        align-items: center;
        justify-content: center;
        border-radius: calc(14 * var(--u));
        background: #DCFCE7;
        color: #005C4B;
        font-size: calc(24 * var(--u));
        text-decoration: none;
    }
    .attendance-detail-page h1 {
        margin: 0;
        color: #111;
        font-size: calc(24 * var(--u));
        font-weight: 700;
        line-height: 1.2;
    }
    .attendance-detail-page .subtitle {
        margin: calc(3 * var(--u)) 0 0;
        color: #111;
        font-size: calc(13 * var(--u));
        font-weight: 600;
    }
    .attendance-detail-page .filter-card,
    .attendance-detail-page .table-card {
        border: 1px solid #d5efdc;
        border-radius: calc(9 * var(--u));
        background: #fff;
        box-shadow: 0 2px 4px rgba(0, 92, 75, .2);
    }
    .attendance-detail-page .filter-card {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: calc(20 * var(--u));
        margin-bottom: calc(12 * var(--u));
        padding: calc(25 * var(--u)) calc(30 * var(--u));
    }
    .attendance-detail-page .filter-field { min-width: 0; }
    .attendance-detail-page .filter-field label {
        display: block;
        margin: 0 0 calc(6 * var(--u)) calc(3 * var(--u));
        color: #111;
        font-size: calc(13 * var(--u));
        font-weight: 600;
    }
    .attendance-detail-page .filter-field select,
    .attendance-detail-page .filter-field input {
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
    .attendance-detail-page .filter-actions {
        display: grid;
        grid-template-columns: minmax(0, 1fr) calc(190 * var(--u));
        gap: calc(14 * var(--u));
        margin-bottom: calc(10 * var(--u));
    }
    .attendance-detail-page .search-wrap { position: relative; min-width: 0; }
    .attendance-detail-page .search-wrap i {
        position: absolute;
        top: 50%;
        left: calc(15 * var(--u));
        transform: translateY(-50%);
        color: #777;
        font-size: calc(19 * var(--u));
        pointer-events: none;
    }
    .attendance-detail-page .search-input {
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
    .attendance-detail-page .filter-button {
        height: calc(42 * var(--u));
        border: 0;
        border-radius: calc(7 * var(--u));
        background: #005C4B;
        color: #fff;
        font: inherit;
        font-size: calc(13 * var(--u));
        font-weight: 700;
    }
    .attendance-detail-page .filter-button:hover { background: #004b3d; }
    .attendance-detail-page .table-card { overflow: hidden; }
    .attendance-detail-page .table-heading {
        display: flex;
        min-height: calc(58 * var(--u));
        align-items: center;
        justify-content: space-between;
        gap: calc(14 * var(--u));
        padding: calc(8 * var(--u)) calc(16 * var(--u));
    }
    .attendance-detail-page .table-heading h2 {
        margin: 0;
        font-size: calc(15 * var(--u));
        font-weight: 700;
    }
    .attendance-detail-page .export-button {
        display: inline-flex;
        min-width: calc(150 * var(--u));
        height: calc(40 * var(--u));
        align-items: center;
        justify-content: center;
        gap: calc(10 * var(--u));
        border: 1px solid #005C4B;
        border-radius: calc(6 * var(--u));
        background: #fff;
        color: #111;
        font-size: calc(13 * var(--u));
        font-weight: 600;
        text-decoration: none;
    }
    .attendance-detail-page .export-button:hover { background: #f0fbf6; color: #111; }
    .attendance-detail-page .table-responsive { overflow-x: auto; }
    .attendance-detail-page .attendance-table { min-width: 760px; margin: 0; }
    .attendance-detail-page .attendance-table thead th {
        height: calc(62 * var(--u));
        padding: calc(15 * var(--u)) calc(10 * var(--u));
        border: 0;
        background: #E7EFEB;
        color: #111;
        font-size: calc(12 * var(--u));
        font-weight: 700;
        text-align: center;
        white-space: nowrap;
    }
    .attendance-detail-page .attendance-table tbody td {
        height: calc(53 * var(--u));
        padding: calc(8 * var(--u)) calc(10 * var(--u));
        border-top: 1px solid #d7d7d7;
        color: #111;
        font-size: calc(12 * var(--u));
        font-weight: 600;
        text-align: center;
        vertical-align: middle;
        white-space: nowrap;
    }
    .attendance-detail-page .attendance-table .student-name { text-align: left; }
    .attendance-detail-page .attendance-table tbody tr[hidden] { display: none; }
    .attendance-detail-page .detail-disabled {
        padding: calc(6 * var(--u)) calc(13 * var(--u));
        border: 0;
        border-radius: calc(5 * var(--u));
        background: #005C4B;
        color: #fff;
        cursor: not-allowed;
        font-size: calc(11 * var(--u));
        font-weight: 600;
        opacity: .6;
    }
    .attendance-detail-page .empty-row {
        padding: calc(24 * var(--u));
        color: #64716d;
        text-align: center;
    }
    .attendance-detail-page .pagination-row {
        display: flex;
        justify-content: center;
        gap: 4px;
        padding: calc(10 * var(--u));
    }
    .attendance-detail-page .pagination-row button,
    .attendance-detail-page .pagination-row span {
        display: inline-flex;
        min-width: calc(28 * var(--u));
        height: calc(28 * var(--u));
        align-items: center;
        justify-content: center;
        padding: 0 calc(5 * var(--u));
        border: 1px solid #c9c9c9;
        border-radius: 2px;
        background: #fff;
        color: #555;
        font-size: calc(12 * var(--u));
    }
    .attendance-detail-page .pagination-row button[aria-current="page"] {
        background: #DCFCE7;
        color: #005C4B;
        font-weight: 700;
    }
    .attendance-detail-page .pagination-row button:disabled { color: #aaa; cursor: default; }
    @media (max-width: 900px) {
        .attendance-detail-page { width: 100%; margin: 0; }
        .attendance-detail-page .filter-card { gap: 14px; padding: 16px; }
    }
    @media (max-width: 575.98px) {
        .attendance-detail-page .page-header { gap: 12px; }
        .attendance-detail-page h1 { font-size: 20px; }
        .attendance-detail-page .subtitle { font-size: 12px; }
        .attendance-detail-page .filter-card { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
        .attendance-detail-page .filter-actions { grid-template-columns: 1fr; gap: 10px; }
        .attendance-detail-page .table-heading { align-items: flex-start; flex-direction: column; padding: 14px; }
        .attendance-detail-page .export-button { width: 100%; }
    }
</style>

<div class="attendance-detail-page">
    <header class="page-header">
        <a class="back-link" href="{{ $backUrl }}" aria-label="Kembali ke daftar jadwal absensi">
            <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
        </a>
        <div>
            <h1>Absensi Santri</h1>
            <p class="subtitle">Kelola Absensi Santri TQA Darussalam</p>
        </div>
    </header>

    <form method="GET" action="{{ route('absensi.santri.detail', ['jadwal_id' => $jadwal->id]) }}">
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
                <label for="attendanceYear">Tahun</label>
                <input id="attendanceYear" type="number" name="tahun" min="2000" max="2100" value="{{ $tahun }}">
            </div>
            <div class="filter-field">
                <label for="attendanceSemester">Semester</label>
                <select id="attendanceSemester" name="semester">
                    <option value="Semua" @selected($semester === 'Semua')>Semua</option>
                    <option value="Ganjil" @selected($semester === 'Ganjil')>Ganjil</option>
                    <option value="Genap" @selected($semester === 'Genap')>Genap</option>
                </select>
            </div>
        </div>
        <div class="filter-actions">
            <div class="search-wrap">
                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                <input id="studentSearch" class="search-input" type="search" placeholder="Cari Nama Santri..." aria-label="Cari Nama Santri">
            </div>
            <button type="submit" class="filter-button">
                <i class="fa-solid fa-filter me-2" aria-hidden="true"></i>Tampilkan
            </button>
        </div>
    </form>

    <section class="table-card" aria-labelledby="attendance-table-title">
        <div class="table-heading">
            <h2 id="attendance-table-title">Daftar Absensi Santri</h2>
            <a
                class="export-button"
                href="{{ route('absensi.santri.export', [
                    'kelas' => $selectedKelas,
                    'mata_pelajaran' => $selectedMapel,
                    'tahun' => $tahun,
                    'semester' => $semester,
                ]) }}"
            >
                <i class="fa-solid fa-download" aria-hidden="true"></i> Export
            </a>
        </div>
        <div class="table-responsive">
            <table class="table attendance-table" id="attendanceTable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Santri</th>
                        <th>Kelas</th>
                        <th>Hadir</th>
                        <th>Izin</th>
                        <th>Sakit</th>
                        <th>Alpha</th>
                        <th>Aksi</th>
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
                            <td><button type="button" class="detail-disabled" style="opacity:1; cursor:pointer;">Detail</button></td>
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
    </section>
</div>

@push('scripts')
<script>
    (() => {
        const page = document.querySelector('.attendance-detail-page');
        const table = document.getElementById('attendanceTable');
        const searchInput = document.getElementById('studentSearch');
        const pagination = document.getElementById('studentPagination');
        const rows = Array.from(table.querySelectorAll('[data-student-row]'));
        const pageSize = 10;
        let currentPage = 1;
        let filteredRows = rows;

        const updateUnit = () => {
            const unit = Math.min(1, Math.max(.7, page.clientWidth / 802));
            page.style.setProperty('--u', `${unit}px`);
        };
        const resizeObserver = new ResizeObserver(updateUnit);
        resizeObserver.observe(page);
        updateUnit();

        const renderPage = () => {
            const pageCount = Math.max(1, Math.ceil(filteredRows.length / pageSize));
            currentPage = Math.min(currentPage, pageCount);
            const start = (currentPage - 1) * pageSize;
            const visibleRows = new Set(filteredRows.slice(start, start + pageSize));
            rows.forEach((row) => {
                row.hidden = !visibleRows.has(row);
            });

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
                ? Array.from({ length: pageCount }, (_, index) => index + 1)
                : [...new Set([1, currentPage, currentPage + 1, pageCount])].filter((pageNumber) => pageNumber <= pageCount).sort((a, b) => a - b);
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

        searchInput.addEventListener('input', () => {
            const query = searchInput.value.trim().toLocaleLowerCase('id');
            filteredRows = rows.filter((row) => row.querySelector('.student-name').textContent.toLocaleLowerCase('id').includes(query));
            currentPage = 1;
            renderPage();
        });

        renderPage();
    })();
</script>
@endpush
@endsection
@push('scripts')
<dialog id="detailSantri" style="border:3px solid #005C4B; border-radius:18px; padding:24px; width:min(380px, 90vw);">
    <h5 style="font-weight:700; margin-bottom:16px;">Detail Absensi</h5>
    <div id="isiSantri"></div>
    <form method="dialog" style="text-align:right; margin:16px 0 0;">
        <button style="background:#005C4B; color:#fff; border:none; border-radius:8px; padding:8px 24px;">Tutup</button>
    </form>
</dialog>

<script>
    document.getElementById('attendanceTable').addEventListener('click', function (e) {
        const tombol = e.target.closest('td button');
        if (!tombol) return;

        const judul = this.querySelectorAll('thead th');
        const isi = document.getElementById('isiSantri');
        isi.replaceChildren();

        tombol.closest('tr').querySelectorAll('td').forEach(function (td, i) {
            const nama = judul[i].textContent.trim();
            if (nama === 'No' || nama === 'Aksi') return;

            const baris = document.createElement('p');
            baris.style.marginBottom = '8px';
            const label = document.createElement('strong');
            label.textContent = nama + ': ';
            baris.append(label, td.textContent.trim());
            isi.appendChild(baris);
        });

        document.getElementById('detailSantri').showModal();
    });
</script>
@endpush
