@extends('layouts.guru')

@section('content')
<style>
    @media (min-width: 1024px) {
        .content-area {
            padding: calc(28 * var(--u-figma)) calc(57 * var(--u-figma)) calc(30 * var(--u-figma));
        }
    }

    .nilai-input-page {
        color: #182433;
    }

    /* ==================== HEADER INFO CARD ==================== */
    .header-card {
        display: flex;
        align-items: center;
        gap: calc(40 * var(--u-figma));
        min-height: calc(210 * var(--u-figma));
        margin-bottom: calc(26 * var(--u-figma));
        padding: calc(28 * var(--u-figma)) calc(42 * var(--u-figma)) calc(28 * var(--u-figma)) calc(36 * var(--u-figma));
        border: 1px solid #d5efdc;
        border-radius: calc(24 * var(--u-figma));
        background: #ffffff;
        box-shadow: 0 calc(4 * var(--u-figma)) calc(6 * var(--u-figma)) rgba(0, 92, 75, 0.25);
    }

    .btn-back {
        display: flex;
        width: calc(66 * var(--u-figma));
        height: calc(66 * var(--u-figma));
        flex: 0 0 calc(66 * var(--u-figma));
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #E2F6E9;
        color: #0c6b53;
        text-decoration: none;
        transition: background-color .18s ease;
    }

    .btn-back:hover {
        background: #cfeede;
        color: #095642;
    }

    .btn-back svg {
        width: calc(32 * var(--u-figma));
        height: calc(32 * var(--u-figma));
        display: block;
    }

    .header-info {
        min-width: 0;
    }

    .header-info h3 {
        margin: 0 0 calc(10 * var(--u-figma));
        color: #182433;
        font-size: calc(28 * var(--u-figma));
        font-weight: 700;
        line-height: 1.25;
    }

    .header-info-list {
        display: grid;
        gap: calc(6 * var(--u-figma));
    }

    .header-info p {
        display: flex;
        align-items: center;
        gap: calc(18 * var(--u-figma));
        margin: 0;
        color: #182433;
        font-size: calc(20 * var(--u-figma));
        font-weight: 600;
        line-height: 1.45;
    }

    .header-info-icon {
        display: inline-flex;
        width: calc(22 * var(--u-figma));
        height: calc(22 * var(--u-figma));
        flex: 0 0 calc(22 * var(--u-figma));
        align-items: center;
        justify-content: center;
        color: #111111;
    }

    .header-info-icon svg {
        width: 100%;
        height: 100%;
        display: block;
    }

    .header-actions {
        margin-left: auto;
        align-self: flex-end;
        margin-bottom: calc(8 * var(--u-figma));
    }

    .btn-simpan-semua {
        display: inline-flex;
        min-width: calc(242 * var(--u-figma));
        min-height: calc(54 * var(--u-figma));
        align-items: center;
        justify-content: center;
        gap: calc(12 * var(--u-figma));
        padding: calc(10 * var(--u-figma)) calc(22 * var(--u-figma));
        border: 0;
        border-radius: calc(8 * var(--u-figma));
        background: #0c6b53;
        box-shadow: 0 calc(4 * var(--u-figma)) calc(6 * var(--u-figma)) rgba(0, 0, 0, 0.22);
        color: #ffffff;
        font-size: calc(16 * var(--u-figma));
        font-weight: 600;
        line-height: 1.2;
        white-space: nowrap;
        cursor: pointer;
        transition: background-color .18s ease, transform .15s ease;
    }

    .btn-simpan-semua:hover {
        background: #095642;
        color: #ffffff;
    }

    .btn-simpan-semua:active {
        transform: translateY(1px);
    }

    .btn-simpan-icon {
        display: inline-flex;
        width: calc(24 * var(--u-figma));
        height: calc(24 * var(--u-figma));
        flex: 0 0 calc(24 * var(--u-figma));
        align-items: center;
        justify-content: center;
    }

    .btn-simpan-icon svg {
        width: 100%;
        height: 100%;
        display: block;
    }

    /* ==================== TABEL NILAI SANTRI ==================== */
    .table-card {
        overflow: hidden;
        border: 1px solid #d5efdc;
        border-radius: calc(10 * var(--u-figma));
        background: #ffffff;
        box-shadow: 0 calc(4 * var(--u-figma)) calc(6 * var(--u-figma)) rgba(0, 92, 75, 0.25);
    }

    .table-wrap {
        overflow-x: auto;
    }

    .nilai-table {
        width: 100%;
        min-width: calc(640 * var(--u-figma));
        margin: 0;
        border-collapse: collapse;
    }

    .nilai-table > :not(caption) > * > * {
        background-color: transparent;
        box-shadow: none;
    }

    .nilai-table thead {
        background: #EFF6F3;
    }

    .nilai-table thead th {
        padding: calc(20 * var(--u-figma)) calc(18 * var(--u-figma));
        border: 0;
        border-bottom: 1px solid #e5ece9;
        background: #EFF6F3;
        color: #0c6b53;
        font-size: calc(20 * var(--u-figma));
        font-weight: 700;
        line-height: 1.25;
        white-space: nowrap;
    }

    .nilai-table thead th:nth-child(1),
    .nilai-table tbody td:nth-child(1) {
        width: 12%;
        text-align: center;
    }

    .nilai-table thead th:nth-child(2),
    .nilai-table tbody td:nth-child(2) {
        width: 50%;
        text-align: left;
    }

    .nilai-table thead th:nth-child(3),
    .nilai-table tbody td:nth-child(3) {
        width: 38%;
        text-align: center;
    }

    .nilai-table tbody td {
        padding: calc(12 * var(--u-figma)) calc(18 * var(--u-figma));
        border: 0;
        border-top: 1px solid #eceff2;
        background: #ffffff;
        color: #182433;
        font-size: calc(16 * var(--u-figma));
        font-weight: 600;
        vertical-align: middle;
    }

    .nilai-table tbody tr:first-child td {
        border-top: 0;
    }

    .nilai-table tbody tr[hidden] {
        display: none !important;
    }

    /* ==================== INPUT NILAI + STEPPER ==================== */
    .nilai-wrapper {
        display: inline-flex;
        align-items: center;
        justify-content: space-between;
        gap: calc(12 * var(--u-figma));
        width: calc(226 * var(--u-figma));
        height: calc(44 * var(--u-figma));
        padding: 0 calc(14 * var(--u-figma)) 0 calc(20 * var(--u-figma));
        border: 1px solid #d1d5db;
        border-radius: calc(8 * var(--u-figma));
        background: #ffffff;
        transition: border-color .15s ease, box-shadow .15s ease;
    }

    .nilai-wrapper:focus-within {
        border-color: #0c6b53;
        box-shadow: 0 0 0 2px rgba(12, 107, 83, 0.14);
    }

    .nilai-input {
        width: 100%;
        min-width: 0;
        flex: 1;
        padding: 0;
        border: 0;
        outline: none;
        background: transparent;
        color: #182433;
        font-size: calc(16 * var(--u-figma));
        font-weight: 600;
        text-align: left;
        -moz-appearance: textfield;
    }

    .nilai-input::-webkit-outer-spin-button,
    .nilai-input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    .nilai-steppers {
        display: inline-flex;
        align-items: center;
        gap: calc(8 * var(--u-figma));
        flex: 0 0 auto;
    }

    .btn-nilai-prev,
    .btn-nilai-next {
        display: inline-flex;
        width: calc(22 * var(--u-figma));
        height: calc(26 * var(--u-figma));
        align-items: center;
        justify-content: center;
        padding: 0;
        border: 0;
        border-radius: calc(4 * var(--u-figma));
        background: transparent;
        color: #182433;
        cursor: pointer;
        transition: color .15s ease, background-color .15s ease;
    }

    .btn-nilai-prev:hover,
    .btn-nilai-next:hover {
        background: #f3f4f6;
        color: #0c6b53;
    }

    .btn-nilai-prev svg,
    .btn-nilai-next svg {
        width: calc(14 * var(--u-figma));
        height: calc(14 * var(--u-figma));
        display: block;
    }

    .empty-santri {
        padding: calc(24 * var(--u-figma)) !important;
        color: #6b7280 !important;
        text-align: center !important;
    }

    /* ==================== PAGINATION ==================== */
    .pagination-row {
        display: flex;
        justify-content: center;
        padding: calc(16 * var(--u-figma)) calc(12 * var(--u-figma)) calc(22 * var(--u-figma));
        border-top: 1px solid #eceff2;
        background: #ffffff;
    }

    .pagination-controls {
        display: flex;
        align-items: center;
        gap: calc(8 * var(--u-figma));
    }

    .pagination-controls button,
    .pagination-controls .pagination-ellipsis {
        display: inline-flex;
        min-width: calc(34 * var(--u-figma));
        height: calc(34 * var(--u-figma));
        align-items: center;
        justify-content: center;
        padding: 0 calc(8 * var(--u-figma));
        border: 1px solid #374151;
        border-radius: calc(4 * var(--u-figma));
        background: #ffffff;
        color: #182433;
        font-size: calc(15 * var(--u-figma));
        font-weight: 500;
        line-height: 1;
    }

    .pagination-controls button {
        cursor: pointer;
    }

    .pagination-controls button:hover:not(:disabled) {
        background: #f3f4f6;
    }

    .pagination-controls button[aria-current="page"] {
        border-color: #111111;
        color: #111111;
        font-weight: 700;
    }

    .pagination-controls button:disabled {
        border-color: #9ca3af;
        color: #9ca3af;
        cursor: default;
    }

    /* ==================== RESPONSIVE ==================== */
    @media (max-width: 1023.98px) {
        .header-card {
            gap: 20px;
            min-height: 0;
            margin-bottom: 20px;
            padding: 20px 22px;
            border-radius: 18px;
        }
        .btn-back { width: 50px; height: 50px; flex-basis: 50px; }
        .btn-back svg { width: 24px; height: 24px; }
        .header-info h3 { font-size: 20px; margin-bottom: 8px; }
        .header-info-list { gap: 4px; }
        .header-info p { font-size: 14px; gap: 10px; }
        .header-info-icon { width: 16px; height: 16px; flex-basis: 16px; }
        .header-actions { margin-bottom: 0; }
        .btn-simpan-semua {
            min-width: 180px;
            min-height: 44px;
            padding: 10px 16px;
            border-radius: 8px;
            font-size: 13.5px;
            gap: 8px;
        }
        .btn-simpan-icon { width: 18px; height: 18px; flex-basis: 18px; }
        .table-card { border-radius: 8px; }
        .nilai-table thead th { padding: 14px 12px; font-size: 14px; }
        .nilai-table tbody td { padding: 10px 12px; font-size: 13px; }
        .nilai-wrapper { width: 148px; height: 36px; padding: 0 10px 0 14px; border-radius: 6px; gap: 6px; }
        .nilai-input { font-size: 13.5px; }
        .nilai-steppers { gap: 4px; }
        .btn-nilai-prev, .btn-nilai-next { width: 20px; height: 22px; }
        .btn-nilai-prev svg, .btn-nilai-next svg { width: 12px; height: 12px; }
        .pagination-row { padding: 12px; }
        .pagination-controls { gap: 6px; }
        .pagination-controls button,
        .pagination-controls .pagination-ellipsis { min-width: 28px; height: 28px; font-size: 12px; border-radius: 4px; }
    }

    @media (max-width: 650px) {
        .header-card {
            flex-wrap: wrap;
            padding: 18px 16px;
            gap: 14px;
        }
        .header-actions {
            width: 100%;
            margin-left: 0;
        }
        .btn-simpan-semua {
            width: 100%;
        }
    }
</style>

<div class="nilai-input-page">
    <!-- Header Info -->
    <div class="header-card">
        <a href="{{ url('/guru/nilai') }}" class="btn-back" aria-label="Kembali ke daftar kelas">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M19 12H5"/>
                <path d="m12 19-7-7 7-7"/>
            </svg>
        </a>
        <div class="header-info">
            <h3>{{ $jadwal->kelas }}</h3>
            <div class="header-info-list">
                <p>
                    <span class="header-info-icon">
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M4 5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V5Zm3 2v2h2V7H7Zm4 0v2h6V7h-6Zm-4 4v2h2v-2H7Zm4 0v2h6v-2h-6Zm-4 4v2h2v-2H7Zm4 0v2h6v-2h-6Z"/>
                        </svg>
                    </span>
                    <span>{{ $jadwal->mata_pelajaran }}</span>
                </p>
                <p>
                    <span class="header-info-icon">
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
                    <span>{{ $jadwal->waktu_mulai ? \Carbon\Carbon::parse($jadwal->waktu_mulai)->format('H.i') : '-' }} - {{ $jadwal->waktu_selesai ? \Carbon\Carbon::parse($jadwal->waktu_selesai)->format('H.i') : '-' }}</span>
                </p>
                <p>
                    <span class="header-info-icon">
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <circle cx="12" cy="7.5" r="4"/>
                            <path d="M4.5 20.5c0-3.6 3.35-6 7.5-6s7.5 2.4 7.5 6v.5h-15v-.5Z"/>
                        </svg>
                    </span>
                    <span>{{ $jadwal->guru }}</span>
                </p>
            </div>
        </div>
        <div class="header-actions">
            <button type="button" class="btn-simpan-semua" onclick="document.getElementById('formNilai').submit()">
                <span class="btn-simpan-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z"/>
                        <path d="M17 21v-8H7v8"/>
                        <path d="M7 3v5h8"/>
                    </svg>
                </span>
                Simpan Semua Nilai
            </button>
        </div>
    </div>

    <!-- Notifikasi -->
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Tabel Input Nilai -->
    <div class="table-card">
        <form id="formNilai" action="{{ url('/guru/nilai/'.$jadwal->id.'/input') }}" method="POST">
            @csrf
            <div class="table-wrap">
                <table class="table nilai-table" id="nilaiInputTable">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>Nama Santri</th>
                            <th>Nilai</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($santris as $index => $s)
                            <tr data-nilai-row>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $s->nama }}</td>
                                <td>
                                    <div class="nilai-wrapper">
                                        <input type="number" name="nilai[{{ $s->id }}]" class="nilai-input" min="0" max="100" value="{{ $nilais[$s->id]->nilai ?? '' }}">
                                        <div class="nilai-steppers">
                                            <button type="button" class="btn-nilai-prev" onclick="adjustNilai(this, -1)" aria-label="Kurangi nilai">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="m15 18-6-6 6-6"/>
                                                </svg>
                                            </button>
                                            <button type="button" class="btn-nilai-next" onclick="adjustNilai(this, 1)" aria-label="Tambah nilai">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="m9 18 6-6-6-6"/>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="empty-santri">Belum ada data santri.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </form>

        @if($santris->isNotEmpty())
            <nav class="pagination-row" aria-label="Pagination santri">
                <div class="pagination-controls" id="nilaiInputPagination"></div>
            </nav>
        @endif
    </div>
</div>

@push('scripts')
<script>
    function adjustNilai(button, delta) {
        const wrapper = button.closest('.nilai-wrapper');
        const input = wrapper.querySelector('.nilai-input');
        let val = parseInt(input.value, 10) || 0;
        val = Math.max(0, Math.min(100, val + delta));
        input.value = val;
        input.dispatchEvent(new Event('input'));
    }

    (() => {
        const table = document.getElementById('nilaiInputTable');
        const pagination = document.getElementById('nilaiInputPagination');
        if (!table || !pagination) return;

        const rows = Array.from(table.querySelectorAll('[data-nilai-row]'));
        const pageSize = 6;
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
                    ellipsis.className = 'pagination-ellipsis';
                    pagination.appendChild(ellipsis);
                }
                addPageButton(String(page), page, { current: page === currentPage });
                previousPage = page;
            });
            addPageButton('›', currentPage + 1, { disabled: currentPage === pageCount });
        };

        renderPagination();
    })();
</script>
@endpush
@endsection