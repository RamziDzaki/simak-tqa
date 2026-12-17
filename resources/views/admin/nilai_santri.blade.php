@extends('layouts.app')

@section('content')
@php
    $scoreSubjects = ['Tahsin', 'Tahfiz', 'Tafsir'];
    $kelasId = $kelasId ?? $selectedKelas ?? '';
    $selectedKelas = $selectedKelas ?? $kelasId;
    $tahun = $tahun ?? 'Semua';
    $semester = $semester ?? 'Semua';
    $selectedMapel = $selectedMapel ?? 'Semua';
    $kelasOptions = $kelasOptions ?? [];
    $yearOptions = $yearOptions ?? [];
@endphp

<style>
    .nilai-santri-page {
        width: calc(100% - 10px);
        margin-left: 20px;
        color: #111;
    }
    .nilai-santri-page .page-header {
        display: flex;
        align-items: center;
        gap: 30px;
        margin: 0 0 20px -8px;
    }
    .nilai-santri-page .back-btn {
        display: flex;
        width: 62px;
        height: 58px;
        flex: 0 0 62px;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        background: #DCFCE7;
        color: #005C4B;
        font-size: 32px;
        text-decoration: none;
    }
    .nilai-santri-page .page-header h2 { margin: 0; font-size: 26px; font-weight: 700; line-height: 1.25; }
    .nilai-santri-page .page-header p { margin: 2px 0 0; font-size: 15px; font-weight: 600; }

    .nilai-santri-page .filter-card {
        display: grid;
        grid-template-columns: minmax(0, 1.35fr) minmax(0, .95fr) minmax(0, .8fr);
        gap: 26px;
        margin-bottom: 12px;
        padding: 20px 44px 22px;
        border: 1px solid #d5efdc;
        border-radius: 9px;
        background: #fff;
        box-shadow: 0 2px 4px rgba(0, 92, 75, .2);
    }
    .nilai-santri-page .filter-field { min-width: 0; }
    .nilai-santri-page .filter-field label {
        display: block;
        margin: 0 0 6px 3px;
        font-size: 14px;
        font-weight: 600;
    }
    .nilai-santri-page .filter-field select,
    .nilai-santri-page .filter-field input {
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
    .nilai-santri-page .filter-field select:focus,
    .nilai-santri-page .filter-field input:focus {
        border-color: #24B896;
        box-shadow: 0 0 0 3px rgba(36, 184, 150, .15);
        outline: none;
    }
    .nilai-santri-page .year-input-wrap { position: relative; }
    .nilai-santri-page .year-input-wrap select {
        padding-right: 40px;
        appearance: none;
    }
    .nilai-santri-page .year-input-wrap i {
        position: absolute;
        top: 50%;
        right: 12px;
        transform: translateY(-50%);
        color: #111;
        pointer-events: none;
    }
    .nilai-santri-page .filter-submit-row { display: flex; justify-content: center; margin: 0 0 14px; }
    .nilai-santri-page .btn-tampilkan {
        width: 240px;
        height: 46px;
        border: 0;
        border-radius: 7px;
        background: #005C4B;
        color: #fff;
        font: inherit;
        font-size: 14px;
        font-weight: 700;
    }
    .nilai-santri-page .btn-tampilkan:hover,
    .nilai-santri-page .btn-detail:hover { background: #004b3d; color: #fff; }

    .nilai-santri-page .table-card {
        overflow: hidden;
        border: 1px solid #d5efdc;
        border-radius: 9px;
        background: #fff;
        box-shadow: 0 2px 4px rgba(0, 92, 75, .2);
    }
    .nilai-santri-page .table-heading {
        min-height: 60px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 8px 22px;
    }
    .nilai-santri-page .table-heading h3 { margin: 0; font-size: 16px; font-weight: 700; }
    .nilai-santri-page .btn-export {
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
    .nilai-santri-page .btn-export i { color: #111; font-size: 20px; }
    .nilai-santri-page .table-responsive { overflow-x: auto; }
    .nilai-santri-page .nilai-table { min-width: 840px; margin: 0; }
    .nilai-santri-page .nilai-table thead th {
        padding: 20px 12px;
        border: 0;
        background: #E7EFEB;
        color: #111;
        font-size: 14px;
        font-weight: 700;
        text-align: center;
        white-space: nowrap;
    }
    .nilai-santri-page .nilai-table thead th:nth-child(2) { text-align: left; }
    .nilai-santri-page .nilai-table tbody td {
        padding: 16px 12px;
        border-top: 1px solid #d7d7d7;
        color: #111;
        font-size: 13px;
        font-weight: 600;
        text-align: center;
        vertical-align: middle;
        white-space: nowrap;
    }
    .nilai-santri-page .nilai-table tbody tr[hidden] { display: none; }
    .nilai-santri-page .nilai-table .student-name { text-align: left; }
    .nilai-santri-page .status-badge {
        min-width: 92px;
        display: inline-block;
        padding: 9px 12px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 700;
    }
    .nilai-santri-page .status-passed { background: #DCFCE7; color: #005C4B; }
    .nilai-santri-page .status-failed { background: #FEE2E2; color: #B91C1C; }
    .nilai-santri-page .status-incomplete { background: #FEEDCF; color: #8A4B08; }
    .nilai-santri-page .btn-detail {
        padding: 6px 14px;
        border: 0;
        border-radius: 6px;
        background: #005C4B;
        color: #fff;
        font-size: 12px;
        font-weight: 600;
    }
    .nilai-santri-page .pagination-row { display: flex; justify-content: center; padding: 8px 12px 10px; }
    .nilai-santri-page .pagination-controls { display: flex; align-items: center; gap: 4px; }
    .nilai-santri-page .pagination-controls button {
        min-width: 28px;
        height: 28px;
        padding: 0 6px;
        border: 1px solid #c9c9c9;
        border-radius: 2px;
        background: #fff;
        color: #555;
        font-size: 13px;
    }
    .nilai-santri-page .pagination-controls button[aria-current="page"] { color: #111; }
    .nilai-santri-page .pagination-controls button:disabled { color: #aaa; cursor: default; }
    .nilai-santri-page .nilai-detail-list { margin: 0; padding: 0; list-style: none; }
    .nilai-santri-page .nilai-detail-list li { display: flex; justify-content: space-between; gap: 20px; padding: 8px 0; border-bottom: 1px solid #eee; }

    @media (max-width: 900px) {
        .nilai-santri-page { width: auto; margin-left: 0; }
        .nilai-santri-page .page-header { margin-left: 0; }
        .nilai-santri-page .filter-card { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; padding: 20px; }
    }
    @media (max-width: 575.98px) {
        .nilai-santri-page .page-header { gap: 12px; }
        .nilai-santri-page .back-btn { width: 48px; height: 48px; flex-basis: 48px; font-size: 24px; }
        .nilai-santri-page .page-header h2 { font-size: 21px; }
        .nilai-santri-page .page-header p { font-size: 12px; }
        .nilai-santri-page .filter-card { grid-template-columns: 1fr; gap: 12px; padding: 16px; }
        .nilai-santri-page .btn-tampilkan { width: 100%; }
        .nilai-santri-page .table-heading { align-items: flex-start; flex-direction: column; padding: 14px; }
        .nilai-santri-page .btn-export { width: 100%; }
    }
</style>

<div class="nilai-santri-page">
    <div class="page-header">
        <a href="{{ route('admin.nilai') }}" class="back-btn" aria-label="Kembali ke pilihan kelas nilai">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <div>
            <h2>Nilai Santri</h2>
            <p>Kelola Nilai Santri TQA Darussalam</p>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.nilai.detail', ['kelas' => $selectedKelas ?: 'Semua']) }}">
        <div class="filter-card">
            <div class="filter-field">
                <label for="nilaiClass">Kelas</label>
                <select id="nilaiClass" name="kelas">
                    @forelse ($kelasOptions as $kelasOption)
                        <option value="{{ $kelasOption }}" @selected($selectedKelas === $kelasOption)>{{ $kelasOption }}</option>
                    @empty
                        <option value="">Belum ada kelas</option>
                    @endforelse
                </select>
            </div>
            <div class="filter-field">
                <label for="nilaiYear">Tahun</label>
                <div class="year-input-wrap">
                    <select id="nilaiYear" name="tahun" aria-label="Tahun">
                        <option value="Semua" @selected($tahun === 'Semua')>Semua</option>
                        @foreach ($yearOptions as $yearOption)
                            <option value="{{ $yearOption }}" @selected($tahun === (string) $yearOption)>{{ $yearOption }}</option>
                        @endforeach
                    </select>
                    <i class="fa-regular fa-calendar" aria-hidden="true"></i>
                </div>
            </div>
            <div class="filter-field">
                <label for="nilaiSemester">Semester</label>
                <select id="nilaiSemester" name="semester" aria-label="Semester">
                    @foreach (['Semua', 'Ganjil', 'Genap'] as $semesterOption)
                        <option value="{{ $semesterOption }}" @selected($semester === $semesterOption)>{{ $semesterOption }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="filter-submit-row">
            <button type="submit" class="btn-tampilkan">
                <i class="fa-solid fa-filter me-2" aria-hidden="true"></i>Tampilkan
            </button>
        </div>
    </form>

    <div class="table-card">
        <div class="table-heading">
            <h3>Daftar Nilai Santri</h3>
            <a href="{{ route('admin.nilai.export', [
                'kelas' => $selectedKelas ?: 'Semua',
                'mata_pelajaran' => $selectedMapel ?? 'Semua',
                'tahun' => $tahun ?? 'Semua',
                'semester' => $semester ?? 'Semua',
            ]) }}" class="btn-export">
                <i class="fa-solid fa-download" aria-hidden="true"></i> Export
            </a>
        </div>
        <div class="table-responsive">
            <table class="table nilai-table" id="nilaiTable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Santri</th>
                        @foreach ($scoreSubjects as $subject)
                            <th>{{ $subject }}</th>
                        @endforeach
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($santris ?? [] as $index => $santri)
                        @php
                            $scoresBySubject = [];
                            foreach ($scoreSubjects as $subject) {
                                $subjectScores = $santri->nilais
                                    ->filter(fn ($nilai) => strcasecmp(trim($nilai->jadwal->mata_pelajaran ?? ''), $subject) === 0)
                                    ->pluck('nilai')
                                    ->filter(fn ($score) => is_numeric($score));
                                $scoresBySubject[$subject] = $subjectScores->isEmpty() ? null : $subjectScores->avg();
                            }
                            $availableScores = collect($scoresBySubject)->filter(fn ($score) => $score !== null);
                            $averageScore = $availableScores->count() === count($scoreSubjects)
                                ? $availableScores->avg()
                                : null;
                            $statusKelulusan = $averageScore === null
                                ? 'Belum Lengkap'
                                : ($averageScore >= 75 ? 'Lulus' : 'Tidak Lulus');
                            $statusClass = match ($statusKelulusan) {
                                'Lulus' => 'status-passed',
                                'Tidak Lulus' => 'status-failed',
                                default => 'status-incomplete',
                            };
                        @endphp
                        <tr data-nilai-row>
                            <td>{{ $index + 1 }}</td>
                            <td class="student-name">{{ $santri->nama }}</td>
                            @foreach ($scoreSubjects as $subject)
                                @php($score = $scoresBySubject[$subject])
                                <td>{{ $score === null ? '-' : rtrim(rtrim(number_format($score, 1, ',', '.'), '0'), ',') }}</td>
                            @endforeach
                            <td><span class="status-badge {{ $statusClass }}">{{ $statusKelulusan }}</span></td>
                            <td>
                                <button
                                    type="button"
                                    class="btn-detail"
                                    data-bs-toggle="modal"
                                    data-bs-target="#nilaiDetailModal"
                                    data-student-name="{{ $santri->nama }}"
                                    data-scores="{{ json_encode($scoresBySubject) }}"
                                    data-status="{{ $statusKelulusan }}"
                                >Detail</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Belum ada data santri.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <nav class="pagination-row" aria-label="Pagination nilai santri">
            <div class="pagination-controls" id="nilaiPagination"></div>
        </nav>
    </div>
</div>

<div class="modal fade" id="nilaiDetailModal" tabindex="-1" aria-labelledby="nilaiDetailTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="nilaiDetailTitle">Detail Nilai Santri</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p class="mb-1"><strong>Nama:</strong> <span data-detail-name></span></p>
                <p class="mb-3"><strong>Status:</strong> <span data-detail-status></span></p>
                <ul class="nilai-detail-list">
                    @foreach ($scoreSubjects as $subject)
                        <li><span>{{ $subject }}</span><strong data-detail-score="{{ $subject }}"></strong></li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    (() => {
        const table = document.getElementById('nilaiTable');
        const pagination = document.getElementById('nilaiPagination');
        const rows = Array.from(table.querySelectorAll('[data-nilai-row]'));
        const pageSize = 5;
        let currentPage = 1;

        const addPageButton = (label, page, options = {}) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.textContent = label;
            button.disabled = Boolean(options.disabled);
            if (options.current) button.setAttribute('aria-current', 'page');
            button.addEventListener('click', () => {
                currentPage = page;
                renderPagination();
            });
            pagination.appendChild(button);
        };

        const renderPagination = () => {
            const pageCount = Math.max(1, Math.ceil(rows.length / pageSize));
            currentPage = Math.min(currentPage, pageCount);
            const firstRow = (currentPage - 1) * pageSize;
            rows.forEach((row, index) => {
                row.hidden = index < firstRow || index >= firstRow + pageSize;
            });
            pagination.replaceChildren();
            addPageButton('‹', currentPage - 1, { disabled: currentPage === 1 });
            const pages = pageCount <= 5
                ? Array.from({ length: pageCount }, (_, index) => index + 1)
                : [...new Set([1, currentPage, currentPage + 1, currentPage + 2, pageCount])].filter((page) => page <= pageCount).sort((a, b) => a - b);
            let previousPage = 0;
            pages.forEach((page) => {
                if (previousPage && page - previousPage > 1) {
                    const ellipsis = document.createElement('span');
                    ellipsis.textContent = '...';
                    ellipsis.className = 'px-1';
                    pagination.appendChild(ellipsis);
                }
                addPageButton(String(page), page, { current: page === currentPage });
                previousPage = page;
            });
            addPageButton('›', currentPage + 1, { disabled: currentPage === pageCount });
        };

        const modalEl = document.getElementById('nilaiDetailModal');
        if (modalEl) {
            modalEl.addEventListener('show.bs.modal', (event) => {
                const trigger = event.relatedTarget;
                const modal = event.currentTarget;
                const scores = JSON.parse(trigger.dataset.scores);
                modal.querySelector('[data-detail-name]').textContent = trigger.dataset.studentName;
                modal.querySelector('[data-detail-status]').textContent = trigger.dataset.status;
                Object.entries(scores).forEach(([subject, score]) => {
                    const formattedScore = score === null
                        ? '-'
                        : `${Number(score).toLocaleString('id-ID', { maximumFractionDigits: 1 })}`;
                    modal.querySelector(`[data-detail-score="${subject}"]`).textContent = formattedScore;
                });
            });
        }

        renderPagination();
    })();
</script>
@endpush
@endsection