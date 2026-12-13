@extends('layouts.app')

@section('content')
@php
    $kelasOptions = \App\Models\Kelas::all();
    $mapelOptions = \App\Models\MataPelajaran::all()
        ->map(fn ($item) => $item->nama ?? $item->nama_mapel)
        ->filter()
        ->unique()
        ->values();
    $selectedKelas = request()->query('kelas', 'Mutawassit A');
    $selectedMapel = request()->query('mata_pelajaran', 'Tahsin');
    $selectedTahun = request()->query('tahun', '2026');
    $selectedSemester = request()->query('semester', 'Ganjil');
@endphp

<style>
    .absensi-santri-page { color: #111; }
    .absensi-santri-page .page-header {
        display: flex;
        align-items: center;
        gap: 20px;
        margin: 0 0 20px;
    }
    .absensi-santri-page .back-btn {
        display: flex;
        width: 62px;
        height: 58px;
        flex: 0 0 62px;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        background: #dcfce7;
        color: #005C4B;
        font-size: 32px;
        text-decoration: none;
    }
    .absensi-santri-page .page-header h2 { margin: 0; font-size: 26px; font-weight: 700; line-height: 1.25; }
    .absensi-santri-page .page-header p { margin: 2px 0 0; font-size: 15px; font-weight: 600; }

    .absensi-santri-page .filter-card {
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
    .absensi-santri-page .filter-field { min-width: 0; }
    .absensi-santri-page .filter-field label {
        display: block;
        margin: 0 0 6px 3px;
        font-size: 14px;
        font-weight: 600;
    }
    .absensi-santri-page .filter-field select,
    .absensi-santri-page .filter-field input {
        width: 100%;
        height: 42px;
        padding: 0 12px;
        border: 1px solid #c9c9c9;
        border-radius: 8px;
        background-color: #fff;
        color: #111;
        font: inherit;
        font-size: 14px;
        font-weight: 600;
    }
    .absensi-santri-page .filter-field select:focus,
    .absensi-santri-page .filter-field input:focus,
    .absensi-santri-page .search-input:focus {
        border-color: #24B896;
        box-shadow: 0 0 0 3px rgba(36, 184, 150, .15);
        outline: none;
    }
    .absensi-santri-page .year-input-wrap { position: relative; }
    .absensi-santri-page .year-input-wrap input { padding-right: 40px; }
    .absensi-santri-page .year-input-wrap i {
        position: absolute;
        top: 50%;
        right: 12px;
        transform: translateY(-50%);
        color: #111;
        pointer-events: none;
    }
    .absensi-santri-page .filter-actions {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 240px;
        gap: 66px;
        margin-bottom: 10px;
    }
    .absensi-santri-page .search-wrap { position: relative; min-width: 0; }
    .absensi-santri-page .search-wrap i {
        position: absolute;
        top: 50%;
        left: 16px;
        transform: translateY(-50%);
        color: #777;
        font-size: 21px;
        pointer-events: none;
    }
    .absensi-santri-page .search-input {
        width: 100%;
        height: 44px;
        padding: 0 14px 0 60px;
        border: 1px solid #ddd;
        border-radius: 8px;
        background: #fff;
        font: inherit;
        font-size: 13px;
    }
    .absensi-santri-page .btn-tampilkan {
        height: 44px;
        border: 0;
        border-radius: 7px;
        background: #005C4B;
        color: #fff;
        font: inherit;
        font-size: 14px;
        font-weight: 700;
    }
    .absensi-santri-page .btn-tampilkan:hover,
    .absensi-santri-page .btn-detail:hover { background: #004b3d; color: #fff; }

    .absensi-santri-page .table-card {
        overflow: hidden;
        border: 1px solid #d5efdc;
        border-radius: 9px;
        background: #fff;
        box-shadow: 0 2px 4px rgba(0, 92, 75, .2);
    }
    .absensi-santri-page .table-heading {
        min-height: 60px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 8px 18px;
    }
    .absensi-santri-page .table-heading h3 { margin: 0; font-size: 16px; font-weight: 700; }
    .absensi-santri-page .btn-export {
        min-width: 198px;
        height: 44px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        border: 1px solid #005C4B;
        border-radius: 6px;
        background: #fff;
        color: #111;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
    }
    .absensi-santri-page .btn-export i { color: #111; font-size: 20px; }
    .absensi-santri-page .table-responsive { overflow-x: auto; }
    .absensi-santri-page .attendance-table { min-width: 780px; margin: 0; }
    .absensi-santri-page .attendance-table thead th {
        padding: 18px 12px;
        border: 0;
        background: #E7EFEB;
        color: #111;
        font-size: 14px;
        font-weight: 700;
        text-align: center;
        white-space: nowrap;
    }
    .absensi-santri-page .attendance-table tbody td {
        padding: 12px;
        border-top: 1px solid #d7d7d7;
        color: #111;
        font-size: 13px;
        font-weight: 600;
        text-align: center;
        vertical-align: middle;
        white-space: nowrap;
    }
    .absensi-santri-page .attendance-table tbody tr[hidden] { display: none; }
    .absensi-santri-page .attendance-table .student-name { text-align: left; }
    .absensi-santri-page .btn-detail {
        padding: 6px 14px;
        border: 0;
        border-radius: 6px;
        background: #005C4B;
        color: #fff;
        font-size: 12px;
        font-weight: 600;
    }
    .absensi-santri-page .pagination-row {
        display: flex;
        justify-content: center;
        padding: 8px 12px 10px;
    }
    .absensi-santri-page .pagination-controls { display: flex; align-items: center; gap: 4px; }
    .absensi-santri-page .pagination-controls button {
        min-width: 28px;
        height: 28px;
        padding: 0 6px;
        border: 1px solid #c9c9c9;
        border-radius: 2px;
        background: #fff;
        color: #555;
        font-size: 13px;
    }
    .absensi-santri-page .pagination-controls button[aria-current="page"] { color: #111; }
    .absensi-santri-page .pagination-controls button:disabled { color: #aaa; cursor: default; }
    .absensi-santri-page .attendance-detail-list { margin: 0; padding: 0; list-style: none; }
    .absensi-santri-page .attendance-detail-list li { display: flex; justify-content: space-between; gap: 20px; padding: 8px 0; border-bottom: 1px solid #eee; }

    @media (max-width: 900px) {
        .absensi-santri-page .filter-card { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; padding: 20px; }
        .absensi-santri-page .filter-actions { grid-template-columns: minmax(0, 1fr) 210px; gap: 18px; }
    }
    @media (max-width: 575.98px) {
        .absensi-santri-page .page-header { gap: 12px; }
        .absensi-santri-page .back-btn { width: 48px; height: 48px; flex-basis: 48px; font-size: 24px; }
        .absensi-santri-page .page-header h2 { font-size: 21px; }
        .absensi-santri-page .page-header p { font-size: 12px; }
        .absensi-santri-page .filter-card { grid-template-columns: 1fr; gap: 12px; padding: 16px; }
        .absensi-santri-page .filter-actions { grid-template-columns: 1fr; gap: 10px; }
        .absensi-santri-page .table-heading { align-items: flex-start; flex-direction: column; padding: 14px; }
        .absensi-santri-page .btn-export { width: 100%; }
    }
</style>

<div class="absensi-santri-page">
    <div class="page-header">
        <a href="{{ url('/admin/laporan') }}" class="back-btn" aria-label="Kembali ke Laporan">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <div>
            <h2>Absensi Santri</h2>
            <p>Kelola Absensi Santri TQA Darussalam</p>
        </div>
    </div>

    <form method="GET" action="{{ url('/admin/absensi-santri') }}" class="attendance-filter-form">
        <div class="filter-card">
            <div class="filter-field">
                <label for="attendanceClass">Kelas</label>
                <select id="attendanceClass" name="kelas">
                    <option value="" @selected($selectedKelas === '')>Semua Kelas</option>
                    @if ($selectedKelas !== '' && ! $kelasOptions->contains('nama_kelas', $selectedKelas))
                        <option value="{{ $selectedKelas }}" selected>{{ $selectedKelas }}</option>
                    @endif
                    @foreach ($kelasOptions as $kelasOption)
                        <option value="{{ $kelasOption->nama_kelas }}" @selected($selectedKelas === $kelasOption->nama_kelas)>
                            {{ $kelasOption->nama_kelas }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="filter-field">
                <label for="attendanceSubject">Mata Pelajaran</label>
                <select id="attendanceSubject" name="mata_pelajaran">
                    <option value="" @selected($selectedMapel === '')>Semua Mata Pelajaran</option>
                    @if ($selectedMapel !== '' && ! $mapelOptions->contains($selectedMapel))
                        <option value="{{ $selectedMapel }}" selected>{{ $selectedMapel }}</option>
                    @endif
                    @foreach ($mapelOptions as $mapelOption)
                        <option value="{{ $mapelOption }}" @selected($selectedMapel === $mapelOption)>
                            {{ $mapelOption }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="filter-field">
                <label for="attendanceYear">Tahun</label>
                <div class="year-input-wrap">
                    <input id="attendanceYear" type="number" value="{{ $selectedTahun }}" aria-label="Tahun">
                    <i class="fa-regular fa-calendar" aria-hidden="true"></i>
                </div>
            </div>
            <div class="filter-field">
                <label for="attendanceSemester">Semester</label>
                <select id="attendanceSemester" aria-label="Semester">
                    <option value="Ganjil" @selected($selectedSemester === 'Ganjil')>Ganjil</option>
                    <option value="Genap" @selected($selectedSemester === 'Genap')>Genap</option>
                </select>
            </div>
        </div>
        <div class="filter-actions">
            <div class="search-wrap">
                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                <input id="studentSearch" class="search-input" type="search" placeholder="Cari Nama Santri..." aria-label="Cari Nama Santri">
            </div>
            <button type="submit" class="btn-tampilkan">
                <i class="fa-solid fa-filter me-2" aria-hidden="true"></i>Tampilkan
            </button>
        </div>
    </form>

    <div class="table-card">
        <div class="table-heading">
            <h3>Daftar Absensi Santri</h3>
            <a href="{{ url('/admin/absensi-santri/export') }}?{{ http_build_query(request()->only('kelas', 'mata_pelajaran')) }}" class="btn-export">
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
                                'Alfa' => $santri->absensiSantri->where('status', 'Alfa')->count(),
                            ];
                        @endphp
                        <tr data-student-row>
                            <td>{{ $index + 1 }}</td>
                            <td class="student-name">{{ $santri->nama }}</td>
                            <td>{{ $santri->kelas }}</td>
                            <td>{{ $attendanceCounts['Hadir'] }}</td>
                            <td>{{ $attendanceCounts['Izin'] }}</td>
                            <td>{{ $attendanceCounts['Sakit'] }}</td>
                            <td>{{ $attendanceCounts['Alfa'] }}</td>
                            <td>
                                <button
                                    type="button"
                                    class="btn-detail"
                                    data-bs-toggle="modal"
                                    data-bs-target="#attendanceDetailModal"
                                    data-student-name="{{ $santri->nama }}"
                                    data-student-class="{{ $santri->kelas }}"
                                    data-attendance-counts="{{ json_encode($attendanceCounts) }}"
                                >Detail</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Belum ada data santri.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <nav class="pagination-row" aria-label="Pagination absensi santri">
            <div class="pagination-controls" id="studentPagination"></div>
        </nav>
    </div>
</div>

<div class="modal fade" id="attendanceDetailModal" tabindex="-1" aria-labelledby="attendanceDetailTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="attendanceDetailTitle">Detail Absensi Santri</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p class="mb-1"><strong>Nama:</strong> <span data-detail-name></span></p>
                <p class="mb-3"><strong>Kelas:</strong> <span data-detail-class></span></p>
                <ul class="attendance-detail-list">
                    <li><span>Hadir</span><strong data-detail-count="Hadir"></strong></li>
                    <li><span>Izin</span><strong data-detail-count="Izin"></strong></li>
                    <li><span>Sakit</span><strong data-detail-count="Sakit"></strong></li>
                    <li><span>Alpha</span><strong data-detail-count="Alfa"></strong></li>
                </ul>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    (() => {
        const table = document.getElementById('attendanceTable');
        const searchInput = document.getElementById('studentSearch');
        const pagination = document.getElementById('studentPagination');
        const rows = Array.from(table.querySelectorAll('[data-student-row]'));
        const pageSize = 5;
        let currentPage = 1;
        let filteredRows = rows;

        const createPageButton = (label, page, options = {}) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.textContent = label;
            button.disabled = Boolean(options.disabled);
            if (options.current) button.setAttribute('aria-current', 'page');
            button.addEventListener('click', () => {
                currentPage = page;
                renderRows();
            });
            pagination.appendChild(button);
        };

        const renderRows = () => {
            const pageCount = Math.max(1, Math.ceil(filteredRows.length / pageSize));
            currentPage = Math.min(currentPage, pageCount);
            const start = (currentPage - 1) * pageSize;
            const visibleRows = new Set(filteredRows.slice(start, start + pageSize));

            rows.forEach((row) => {
                row.hidden = !visibleRows.has(row);
            });

            pagination.replaceChildren();
            createPageButton('‹', currentPage - 1, { disabled: currentPage === 1 });
            const pages = pageCount <= 5
                ? Array.from({ length: pageCount }, (_, index) => index + 1)
                : [...new Set([1, currentPage, currentPage + 1, pageCount])].filter((page) => page <= pageCount).sort((a, b) => a - b);
            let previousPage = 0;
            pages.forEach((page) => {
                if (previousPage && page - previousPage > 1) {
                    const ellipsis = document.createElement('span');
                    ellipsis.textContent = '...';
                    ellipsis.className = 'px-1';
                    pagination.appendChild(ellipsis);
                }
                createPageButton(String(page), page, { current: page === currentPage });
                previousPage = page;
            });
            createPageButton('›', currentPage + 1, { disabled: currentPage === pageCount });
        };

        searchInput.addEventListener('input', () => {
            const query = searchInput.value.trim().toLocaleLowerCase('id');
            filteredRows = rows.filter((row) => row.querySelector('.student-name').textContent.toLocaleLowerCase('id').includes(query));
            currentPage = 1;
            renderRows();
        });

        document.getElementById('attendanceDetailModal').addEventListener('show.bs.modal', (event) => {
            const trigger = event.relatedTarget;
            const counts = JSON.parse(trigger.dataset.attendanceCounts);
            const modal = event.currentTarget;
            modal.querySelector('[data-detail-name]').textContent = trigger.dataset.studentName;
            modal.querySelector('[data-detail-class]').textContent = trigger.dataset.studentClass;
            Object.entries(counts).forEach(([status, count]) => {
                modal.querySelector(`[data-detail-count="${status}"]`).textContent = count;
            });
        });

        renderRows();
    })();
</script>
@endpush
@endsection
