@extends('layouts.guru')

@section('content')
<style>
    /* Input Nilai Guru - Figma Desktop - 31. Ukuran = unit frame 1440px. */
    .nilai-input-page { --u: var(--u-figma); --ink:#182433; --green:#0c6b53; --line:#e9edf0;
        --shadow: 0 calc(4 * var(--u)) calc(5 * var(--u)) rgba(97,181,92,.4);
        width: calc(970 * var(--u)); max-width:100%; margin: calc(19 * var(--u)) 0 0 calc(-4 * var(--u)); color: var(--ink); }
    .nilai-input-page svg.fig { flex:none; max-width:none; }

    .header-card { display:flex; align-items:center; width: calc(963 * var(--u)); max-width:100%; min-height: calc(202 * var(--u));
        padding: calc(26 * var(--u)) calc(41 * var(--u)) calc(26 * var(--u)) calc(26 * var(--u)); background:#fff;
        border:1px solid #e3e8ea; border-radius: calc(32 * var(--u)); box-shadow: var(--shadow); }
    .btn-back { display:flex; align-items:center; justify-content:center; width: calc(82 * var(--u)); height: calc(82 * var(--u)); margin: 0 calc(40 * var(--u)) calc(6 * var(--u)) 0; flex:none; border-radius:50%; background:#e5f4f1; color: var(--green); }
    .btn-back:hover { background:#d1f0ec; color: var(--green); }
    .btn-back svg { width: calc(40 * var(--u)); height: calc(40 * var(--u)); }
    .header-info { min-width:0; }
    .header-info h3 { margin:0; font-size: calc(28 * var(--u)); font-weight:700; line-height: calc(38 * var(--u)); color: var(--ink); }
    .header-info p { display:flex; align-items:center; gap: calc(14 * var(--u)); margin:0; font-size: calc(20 * var(--u)); font-weight:600; line-height: calc(35 * var(--u)); }
    .header-info-icon { display:flex; align-items:center; justify-content:center; width: calc(33 * var(--u)); height: calc(24 * var(--u)); margin:0 calc(-4.5 * var(--u)); flex:none; color:#000; }
    .header-actions { margin-left:auto; align-self:flex-end; margin-bottom: calc(5 * var(--u)); }
    .btn-simpan-semua { display:inline-flex; align-items:center; justify-content:center; gap: calc(14 * var(--u)); width: calc(239 * var(--u)); min-height: calc(52 * var(--u));
        border:0; border-radius: calc(5 * var(--u)); background: var(--green); color:#fff; font-size: calc(14 * var(--u)); font-weight:600; cursor:pointer; }
    .btn-simpan-semua:hover { background:#0a5a46; }
    .nilai-input-page .alert { margin: calc(16 * var(--u)) 0 0; }

    .table-card { margin: calc(27 * var(--u)) 0 0 calc(5 * var(--u)); background:#fff; border-radius: calc(10 * var(--u)); box-shadow: var(--shadow); overflow:hidden; }
    .table-wrap { overflow-x:auto; }
    .nilai-table { width:100%; margin:0; table-layout:fixed; border-collapse:collapse; }
    .nilai-table > :not(caption) > * > * { background-color:transparent; box-shadow:none; }
    .nilai-table th, .nilai-table td { vertical-align:middle; padding: calc(6 * var(--u)) calc(8 * var(--u)); color: var(--ink); text-align:left; }
    .nilai-table th:nth-child(1), .nilai-table td:nth-child(1) { width:11.6%; text-align:center; }
    .nilai-table th:nth-child(2) { width:40.7%; }
    .nilai-table th:nth-child(3) { width:47.7%; }
    .nilai-table th:nth-child(3), .nilai-table td:nth-child(3) { text-align:center; }
    .nilai-table thead th { height: calc(77 * var(--u)); border:0; background:#f0f7f5; color: var(--green); font-size: calc(19 * var(--u)); font-weight:700; }
    .nilai-table thead th:nth-child(3) { padding-right: calc(64 * var(--u)); padding-bottom: calc(12 * var(--u)); }
    .nilai-table tbody td { height: calc(63 * var(--u)); border-bottom: calc(2 * var(--u)) solid var(--line); font-size: calc(16 * var(--u)); font-weight:600; }
    .nilai-table tbody tr[hidden] { display:none; }
    .nilai-table td.empty-santri { padding: calc(24 * var(--u)); color:#666; text-align:center; }

    .nilai-wrapper { display:inline-flex; align-items:center; width: calc(224 * var(--u)); height: calc(48 * var(--u)); padding: 0 calc(12 * var(--u)) 0 calc(24 * var(--u)); border:1px solid #dde2e6; border-radius: calc(10 * var(--u)); background:#fff; vertical-align:middle; }
    .nilai-wrapper:focus-within { border-color: var(--green); }
    .nilai-input { flex:1; min-width:0; width:100%; padding:0; border:0; outline:none; background:transparent; color: var(--ink); font-size: calc(16 * var(--u)); font-weight:600; -moz-appearance:textfield; appearance:textfield; }
    .nilai-input::-webkit-outer-spin-button, .nilai-input::-webkit-inner-spin-button { -webkit-appearance:none; margin:0; }
    .nilai-steppers { display:flex; gap: calc(3 * var(--u)); flex:none; }
    .btn-nilai-prev, .btn-nilai-next { display:flex; align-items:center; justify-content:center; width: calc(23 * var(--u)); height: calc(30 * var(--u)); padding:0; border:0; background:transparent; color:#465362; cursor:pointer; }
    .btn-nilai-prev:hover, .btn-nilai-next:hover { color: var(--green); }
    .btn-nilai-prev svg, .btn-nilai-next svg { width: calc(30 * var(--u)); height: calc(30 * var(--u)); flex:none; }

    .pagination-row { display:flex; justify-content:center; padding: calc(23 * var(--u)) 0 calc(18 * var(--u)); }
    .pagination-controls { display:flex; align-items:center; gap: calc(7 * var(--u)); }
    .pagination-controls button, .pagination-controls .pagination-ellipsis { display:inline-flex; align-items:center; justify-content:center; min-width: calc(35 * var(--u)); height: calc(33 * var(--u)); padding:0; border:1px solid var(--ink); border-radius:2px; background:#fff; color: var(--ink); font-size: calc(16 * var(--u)); }
    .pagination-controls button { cursor:pointer; }
    .pagination-controls button[aria-current="page"] { background:#e5f4f1; border-color: var(--green); }
    .pagination-controls button:disabled { opacity:.4; cursor:default; }

    @media (max-width: 1023.98px) {
        .nilai-input-page { --u:.75px; width:100%; margin:0; }
        .header-card { flex-wrap:wrap; gap:14px; padding:20px; }
        .btn-back { margin:0; }
        .header-actions { margin-left:0; }
        .table-card { margin-left:0; }
        .nilai-table { min-width:520px; }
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
                        <svg class="fig" viewBox="562.50 191.50 24.00 21.00" style="width:calc(24.0 * var(--u));height:calc(21.0 * var(--u))" fill="none" aria-hidden="true"><path d="M584 193H564V197H584V193ZM568 196H566V194H568V196ZM582.6 203.8C582.409 203.557 582.167 203.359 581.89 203.22C581.613 203.082 581.309 203.007 581 203H573.998C573.733 203.001 573.48 203.106 573.293 203.293C573.106 203.48 573.001 203.733 573 203.998V210.002C573.001 210.267 573.106 210.52 573.293 210.707C573.48 210.894 573.733 210.999 573.998 211H581C581.313 211.016 581.625 210.95 581.905 210.81C582.185 210.67 582.425 210.46 582.6 210.2L585 207L582.6 203.8ZM573.998 201H581C581.569 201.01 582.13 201.138 582.647 201.377C583.164 201.617 583.625 201.962 584 202.39V199H564V203H571.184C571.389 202.417 571.769 201.911 572.273 201.553C572.777 201.195 573.38 201.002 573.998 201ZM566 202V200H568V202H566ZM571 205H564V209H571V205ZM566 208V206H568V208H566Z" fill="black"/></svg>
                    </span>
                    <span>{{ $jadwal->mata_pelajaran }}</span>
                </p>
                <p>
                    <span class="header-info-icon">
                        <svg class="fig" viewBox="562.51 226.26 20.98 22.68" style="width:calc(21.0 * var(--u));height:calc(22.7 * var(--u))" fill="none" aria-hidden="true"><path opacity="0.2" d="M580.99 229.46H565.01C564.457 229.46 564.01 229.908 564.01 230.46V233.71C564.01 234.262 564.457 234.71 565.01 234.71H580.99C581.542 234.71 581.99 234.262 581.99 233.71V230.46C581.99 229.908 581.542 229.46 580.99 229.46Z" fill="#465362"/><path d="M567.01 229.46H578.99C580.647 229.46 581.99 230.803 581.99 232.46V244.44C581.99 246.097 580.647 247.44 578.99 247.44H567.01C565.353 247.44 564.01 246.097 564.01 244.44V232.46C564.01 230.803 565.353 229.46 567.01 229.46Z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="#465362"/><path d="M568.69 227.76V231.16M577.37 227.76V231.16M581.57 234.7H564.83" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="#465362"/><path d="M568.63 238.76C568.63 238.892 568.577 239.02 568.483 239.113C568.39 239.207 568.262 239.26 568.13 239.26C567.997 239.26 567.87 239.207 567.776 239.113C567.683 239.02 567.63 238.892 567.63 238.76C567.63 238.627 567.683 238.5 567.776 238.406C567.87 238.312 567.997 238.26 568.13 238.26C568.262 238.26 568.39 238.312 568.483 238.406C568.577 238.5 568.63 238.627 568.63 238.76ZM568.63 243C568.63 243.132 568.577 243.26 568.483 243.353C568.39 243.447 568.262 243.5 568.13 243.5C567.997 243.5 567.87 243.447 567.776 243.353C567.683 243.26 567.63 243.132 567.63 243C567.63 242.867 567.683 242.74 567.776 242.646C567.87 242.552 567.997 242.5 568.13 242.5C568.262 242.5 568.39 242.552 568.483 242.646C568.577 242.74 568.63 242.867 568.63 243ZM573.5 238.76C573.5 238.892 573.447 239.02 573.353 239.113C573.26 239.207 573.132 239.26 573 239.26C572.867 239.26 572.74 239.207 572.646 239.113C572.553 239.02 572.5 238.892 572.5 238.76C572.5 238.627 572.553 238.5 572.646 238.406C572.74 238.312 572.867 238.26 573 238.26C573.132 238.26 573.26 238.312 573.353 238.406C573.447 238.5 573.5 238.627 573.5 238.76ZM573.5 243C573.5 243.132 573.447 243.26 573.353 243.353C573.26 243.447 573.132 243.5 573 243.5C572.867 243.5 572.74 243.447 572.646 243.353C572.553 243.26 572.5 243.132 572.5 243C572.5 242.867 572.553 242.74 572.646 242.646C572.74 242.552 572.867 242.5 573 242.5C573.132 242.5 573.26 242.552 573.353 242.646C573.447 242.74 573.5 242.867 573.5 243ZM578.38 238.76C578.38 238.892 578.327 239.02 578.233 239.113C578.14 239.207 578.012 239.26 577.88 239.26C577.747 239.26 577.62 239.207 577.526 239.113C577.433 239.02 577.38 238.892 577.38 238.76C577.38 238.627 577.433 238.5 577.526 238.406C577.62 238.312 577.747 238.26 577.88 238.26C578.012 238.26 578.14 238.312 578.233 238.406C578.327 238.5 578.38 238.627 578.38 238.76Z" fill="#465362" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="#465362"/></svg>
                    </span>
                    <span>{{ $jadwal->waktu_mulai ? \Carbon\Carbon::parse($jadwal->waktu_mulai)->format('H.i') : '-' }} - {{ $jadwal->waktu_selesai ? \Carbon\Carbon::parse($jadwal->waktu_selesai)->format('H.i') : '-' }}</span>
                </p>
                <p>
                    <span class="header-info-icon">
                        <svg class="fig" viewBox="567.00 266.00 18.00 18.00" style="width:calc(18.0 * var(--u));height:calc(18.0 * var(--u))" fill="none" aria-hidden="true"><path d="M576 273.333C576.383 273.333 576.762 273.258 577.116 273.111C577.47 272.965 577.792 272.75 578.062 272.479C578.333 272.208 578.548 271.887 578.695 271.533C578.841 271.179 578.917 270.8 578.917 270.417C578.917 270.034 578.841 269.654 578.695 269.301C578.548 268.947 578.333 268.625 578.062 268.354C577.792 268.083 577.47 267.869 577.116 267.722C576.762 267.575 576.383 267.5 576 267.5C575.226 267.5 574.485 267.807 573.938 268.354C573.391 268.901 573.083 269.643 573.083 270.417C573.083 271.19 573.391 271.932 573.938 272.479C574.485 273.026 575.226 273.333 576 273.333ZM568.5 282V282.5H583.5V282C583.5 280.133 583.5 279.2 583.137 278.487C582.817 277.859 582.307 277.35 581.68 277.03C580.967 276.667 580.033 276.667 578.167 276.667H573.833C571.967 276.667 571.033 276.667 570.32 277.03C569.693 277.35 569.183 277.859 568.863 278.487C568.5 279.2 568.5 280.133 568.5 282Z" fill="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="black"/></svg>
                    </span>
                    <span>{{ $jadwal->guru }}</span>
                </p>
            </div>
        </div>
        <div class="header-actions">
            <button type="button" class="btn-simpan-semua" onclick="document.getElementById('formNilai').submit()">
                <svg class="fig" viewBox="1109.62 276.62 27.76 27.75" style="width:calc(27.8 * var(--u));height:calc(27.8 * var(--u))" fill="none" aria-hidden="true"><path d="M1116.62 302.875H1130.38C1131.83 302.875 1133.23 302.296 1134.26 301.264C1135.3 300.233 1135.88 298.834 1135.88 297.375V284.194C1135.87 283.83 1135.73 283.48 1135.47 283.222L1130.78 278.528C1130.52 278.27 1130.17 278.125 1129.81 278.125H1116.62C1115.17 278.125 1113.77 278.704 1112.74 279.736C1111.7 280.767 1111.12 282.166 1111.12 283.625V297.375C1111.12 298.834 1111.7 300.233 1112.74 301.264C1113.77 302.296 1115.17 302.875 1116.62 302.875Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="white"/><path d="M1130.38 302.875V293.25C1130.38 292.885 1130.23 292.536 1129.97 292.278C1129.71 292.02 1129.36 291.875 1129 291.875H1118C1117.64 291.875 1117.29 292.02 1117.03 292.278C1116.77 292.536 1116.62 292.885 1116.62 293.25V302.875M1119.38 278.125H1127.62V282.25C1127.62 282.615 1127.48 282.964 1127.22 283.222C1126.96 283.48 1126.61 283.625 1126.25 283.625H1120.75C1120.39 283.625 1120.04 283.48 1119.78 283.222C1119.52 282.964 1119.38 282.615 1119.38 282.25V278.125Z" stroke-width="2" stroke="white"/><path d="M1122.12 297.375H1124.88" stroke-width="2" stroke-linecap="round" stroke="white"/></svg>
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