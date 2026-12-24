@extends('layouts.guru')

@section('content')
<style>
    /* Detail Jadwal Guru - Figma Desktop - 22 (118:246). Ukuran = unit frame 1440px. */
    .pertemuan-page { --u: var(--u-figma); --ink:#182433; --green:#0c6b53; --line:#e9edf0;
        --shadow: 0 calc(4 * var(--u)) calc(5 * var(--u)) rgba(97,181,92,.4);
        width: calc(963 * var(--u)); max-width: 100%; margin: calc(10 * var(--u)) 0 0 calc(-4 * var(--u)); color: var(--ink); }
    .pertemuan-page a, .pertemuan-page a:hover { text-decoration: none; }

    .info-card { display:grid; grid-template-columns: calc(150 * var(--u)) minmax(0,1fr) auto; min-height: calc(288 * var(--u));
        padding: calc(20 * var(--u)) calc(46 * var(--u)) calc(20 * var(--u)) calc(36 * var(--u)); background:#fff;
        border:1px solid #e3e8ea; border-radius: calc(32 * var(--u)); box-shadow: var(--shadow); }
    .btn-back-round { align-self:center; display:flex; align-items:center; justify-content:center; width: calc(82 * var(--u)); height: calc(82 * var(--u));
        border-radius:50%; background:#e5f4f1; color: var(--green); }
    .btn-back-round:hover { background:#d1f0ec; color: var(--green); }
    .btn-back-round svg { width: calc(40 * var(--u)); height: calc(40 * var(--u)); }
    .info-card-middle { min-width:0; align-self:center; }
    .info-card-class { font-size: calc(28 * var(--u)); font-weight:700; line-height: calc(38 * var(--u)); }
    .info-meta-row { display:flex; align-items:center; gap: calc(14 * var(--u)); font-size: calc(20 * var(--u)); font-weight:600; line-height: calc(35 * var(--u)); }
    .meta-icon { display:flex; width: calc(24 * var(--u)); height: calc(24 * var(--u)); flex:none; }
    .meta-icon img { width:100%; height:100%; object-fit:contain; filter: brightness(0); }
    .info-card-right { display:flex; flex-direction:column; align-items:flex-end; }
    .info-card-action { display:flex; flex-direction:column; align-items:flex-end; margin: auto 0 calc(40 * var(--u)); }

    .info-status-badge, .meeting-status { display:inline-flex; align-items:center; justify-content:center; gap: calc(10 * var(--u));
        min-width: calc(144 * var(--u)); min-height: calc(32 * var(--u)); padding: 0 calc(14 * var(--u)); border-radius: calc(20 * var(--u));
        font-size: calc(12 * var(--u)); font-weight:600; text-align:center; }
    .status-running { background:#e3efff; color:#1d4ed8; }
    .status-finished { background:#eef1f4; color:#465362; }
    .status-pending { background:#fff1c2; color:#b98500; }
    .status-dot { width: calc(8 * var(--u)); height: calc(8 * var(--u)); border-radius:50%; background: currentColor; }

    .btn-absensi-main { display:inline-flex; align-items:center; justify-content:center; gap: calc(12 * var(--u)); width: calc(261 * var(--u));
        min-height: calc(61 * var(--u)); padding: calc(6 * var(--u)) calc(14 * var(--u)); border:0; border-radius: calc(12 * var(--u));
        background: var(--green); color:#fff; font-size: calc(20 * var(--u)); font-weight:700; line-height:1.25;
        box-shadow: 0 calc(4 * var(--u)) calc(6 * var(--u)) rgba(0,0,0,.18); cursor:pointer; }
    .btn-absensi-main:hover { background:#0a5a46; color:#fff; }
    .btn-absensi-main img { width: calc(32 * var(--u)); height: calc(32 * var(--u)); flex:none; filter: brightness(0) invert(1); }
    .btn-absensi-main.disabled { background:#e2e8f0; color:#64748b; box-shadow:none; cursor:not-allowed; }
    .btn-absensi-main.disabled img { filter: brightness(0); opacity:.45; }
    .start-meeting-form { margin:0; }
    .absensi-note { margin-top: calc(6 * var(--u)); color:#647182; font-size: calc(12 * var(--u)); }

    .table-card { margin-top: calc(16 * var(--u)); background:#fff; border-radius: calc(14 * var(--u)); box-shadow: var(--shadow); overflow:hidden; }
    .table-wrap { overflow-x:auto; }
    .schedule-table { width:100%; table-layout:fixed; border-collapse:collapse; }
    .schedule-table th, .schedule-table td { padding: calc(6 * var(--u)) calc(8 * var(--u)); text-align:center; vertical-align:middle; }
    .schedule-table th { height: calc(76 * var(--u)); background:#f0f7f5; color: var(--green); font-size: calc(19 * var(--u)); font-weight:700; }
    .schedule-table td { height: calc(63 * var(--u)); border-bottom: calc(2 * var(--u)) solid var(--line); font-size: calc(17 * var(--u)); font-weight:600; }
    .schedule-table th:nth-child(1) { width:14.5%; }
    .schedule-table th:nth-child(2) { width:17.7%; }
    .schedule-table th:nth-child(3) { width:35.3%; }
    .schedule-table th:nth-child(4) { width:18.7%; }
    .schedule-table th:nth-child(5) { width:13.8%; }
    .sub-materi-cell { line-height:1.4; overflow-wrap:anywhere; }
    .actions-cell { display:flex; justify-content:center; align-items:center; gap: calc(8 * var(--u)); }
    .actions-cell form { margin:0; }
    .action-btn, .start-meeting-btn { display:inline-flex; align-items:center; justify-content:center; width: calc(48 * var(--u)); height: calc(44 * var(--u)); border:0; border-radius: calc(6 * var(--u)); }
    .action-btn img { width: calc(34 * var(--u)); height: calc(34 * var(--u)); object-fit:contain; }
    .action-btn-view img { filter: brightness(0); }
    .action-btn-edit { background:#fff1c2; }
    .action-btn-edit img { filter: invert(72%) sepia(96%) saturate(1200%) hue-rotate(2deg) brightness(101%); }
    .start-meeting-btn { background: var(--green); color:#fff; cursor:pointer; font-size: calc(18 * var(--u)); }
    .today-meeting-row td { background:#f0fdf4; color: var(--green); }

    .pagination-row { display:flex; justify-content:center; padding: calc(14 * var(--u)) 0; }
    .pagination-controls { display:flex; align-items:center; gap: calc(7 * var(--u)); }
    .pagination-controls button { min-width: calc(35 * var(--u)); height: calc(33 * var(--u)); padding:0; border:1px solid var(--ink); border-radius:2px; background:#fff; color: var(--ink); font-size: calc(16 * var(--u)); cursor:pointer; }
    .pagination-controls button[aria-current="page"] { background:#e5f4f1; border-color: var(--green); }
    .pagination-controls button:disabled { opacity:.4; cursor:default; }
    .empty-meetings { padding: calc(24 * var(--u)) !important; color:#666; }

    @media (max-width: 1023.98px) {
        .pertemuan-page { --u: .75px; width:100%; margin:0; }
        .info-card { grid-template-columns:1fr; gap:14px; padding:20px; }
        .btn-back-round { justify-self:start; }
        .info-card-right, .info-card-action { align-items:flex-start; margin:0; gap:8px; }
        .schedule-table { min-width:640px; }
    }
</style>

<div class="pertemuan-page">
    @php
        $roomParts = explode(' - ', (string) ($ruangan ?? ''), 2);
        $nomorPertemuanRingkasan = $pertemuanHariIni?->pertemuan_ke;
        $totalPertemuanRingkasan = $pertemuans->count();

        if (! $pertemuanHariIni && $bisaMulaiHariIni) {
            $nomorPertemuanRingkasan = ($pertemuans->last()?->pertemuan_ke ?? 0) + 1;
            $totalPertemuanRingkasan++;
        }

        $nomorPertemuanRingkasan ??= $pertemuans->last()?->pertemuan_ke ?? 0;
        $statusClassHariIni = str_contains($statusHariIni, 'Berlangsung')
            ? 'status-running'
            : ($statusHariIni === 'Selesai' ? 'status-finished' : 'status-pending');
    @endphp

    <!-- Info Card (963 wide) -->
    <div class="info-card">
        <a href="{{ url('/guru/jadwal') }}" class="btn-back-round" aria-label="Kembali ke Jadwal Mengajar">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M20 12H4M11 5l-7 7 7 7"/></svg>
        </a>

        <!-- Middle: Class info -->
        <div class="info-card-middle">
            <div class="info-card-class">{{ $jadwal->kelas }}</div>
            <div class="info-meta-list">
                <!-- Mata Pelajaran - mata-pelajaran.svg (storage-class) -->
                <div class="info-meta-row">
                    <span class="meta-icon" aria-hidden="true">
                        <img src="{{ asset('icons/figma/mata-pelajaran.svg') }}" alt="">
                    </span>
                    <span>{{ $jadwal->mata_pelajaran }}</span>
                </div>
                <!-- Jam - calendar-clock.svg -->
                <div class="info-meta-row">
                    <span class="meta-icon" aria-hidden="true">
                        <img src="{{ asset('icons/figma/calendar-clock.svg') }}" alt="">
                    </span>
                    <span>{{ \Carbon\Carbon::parse($jadwal->waktu_mulai)->format('H.i') }} - {{ \Carbon\Carbon::parse($jadwal->waktu_selesai)->format('H.i') }}</span>
                </div>
                <!-- Guru - guru.svg -->
                <div class="info-meta-row">
                    <span class="meta-icon" aria-hidden="true">
                        <img src="{{ asset('icons/figma/guru.svg') }}" alt="">
                    </span>
                    <span>{{ $jadwal->guru }}</span>
                </div>
                <!-- Pertemuan - santri.svg (people icon) -->
                <div class="info-meta-row">
                    <span class="meta-icon" aria-hidden="true">
                        <img src="{{ asset('icons/figma/santri.svg') }}" alt="">
                    </span>
                    <span>Pertemuan {{ $nomorPertemuanRingkasan }}/{{ $totalPertemuanRingkasan }}</span>
                </div>
                <!-- Total Santri - people-icon.svg -->
                <div class="info-meta-row">
                    <span class="meta-icon" aria-hidden="true">
                        <img src="{{ asset('icons/figma/people-icon.svg') }}" alt="">
                    </span>
                    <span>Total Santri : {{ $jumlahSantri }}</span>
                </div>
                <!-- Ruangan - conference-room.svg -->
                <div class="info-meta-row">
                    <span class="meta-icon" aria-hidden="true">
                        <img src="{{ asset('icons/figma/conference-room.svg') }}" alt="">
                    </span>
                    <span>{{ $roomParts[0] ?: 'Ruangan belum diatur' }}@if (isset($roomParts[1])) ({{ $roomParts[1] }})@endif</span>
                </div>
            </div>
        </div>

        <!-- Right: Status badge + Absensi button -->
        <div class="info-card-right">
            <span class="info-status-badge {{ $statusClassHariIni }}">
                <span class="status-dot" aria-hidden="true"></span>
                {{ $statusHariIni }}
            </span>
            <div class="info-card-action">
            @if ($pertemuanHariIni)
                <a href="{{ url('/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuanHariIni->id) }}" class="btn-absensi-main" data-absensi-hari-ini="aktif">
                    <img src="{{ asset('icons/figma/absensi-icon.svg') }}" alt="" aria-hidden="true">
                    Lakukan Absensi
                </a>
            @elseif ($bisaMulaiHariIni)
                <form method="POST" action="{{ route('guru.pertemuan.mulai', $jadwal->id) }}">
                    @csrf
                    <button type="submit" class="btn-absensi-main" data-absensi-hari-ini="mulai">
                        <img src="{{ asset('icons/figma/absensi-icon.svg') }}" alt="" aria-hidden="true">
                        Mulai Pertemuan Hari Ini
                    </button>
                </form>
                <div class="absensi-note">Belum ada pertemuan untuk hari ini.</div>
            @else
                <button type="button" class="btn-absensi-main disabled" disabled data-absensi-hari-ini="kosong">
                    <img src="{{ asset('icons/figma/absensi-icon.svg') }}" alt="" aria-hidden="true">
                    Lakukan Absensi
                </button>
                <div class="absensi-note">Tidak ada pertemuan hari ini.</div>
            @endif
            </div>
        </div>
    </div>

    <!-- Table Card (963 wide, gap ~16 from info card) -->
    <div class="table-card">
        <div class="table-wrap">
            <table class="schedule-table" id="pertemuanTable">
                <thead>
                    <tr>
                        <th>Pertemuan</th>
                        <th>Tanggal</th>
                        <th>Sub Materi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($bisaMulaiHariIni)
                        <tr class="today-meeting-row">
                            <td>{{ $nomorPertemuanRingkasan }}</td>
                            <td>{{ \Carbon\Carbon::now()->locale('id')->isoFormat('D MMM YYYY') }}</td>
                            <td class="sub-materi-cell">Belum ada sub materi</td>
                            <td>
                                <span class="meeting-status status-running">{{ $statusHariIni }}</span>
                            </td>
                            <td>
                                <div class="actions-cell">
                                    <form method="POST" action="{{ route('guru.pertemuan.mulai', $jadwal->id) }}" data-mulai-pertemuan="aktif">
                                        @csrf
                                        <button type="submit" class="start-meeting-btn" aria-label="Mulai pertemuan hari ini" title="Mulai pertemuan hari ini">
                                            <i class="fa-solid fa-play"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endif
                    @forelse($pertemuans as $p)
                        @php
                            $statusClass = match ($p->status) {
                                'Sedang Berlangsung' => 'status-running',
                                'Selesai' => 'status-finished',
                                default => 'status-pending',
                            };
                        @endphp
                        <tr data-pertemuan-row>
                            <td>{{ $p->pertemuan_ke }}</td>
                            <td>{{ \Carbon\Carbon::parse($p->tanggal)->isoFormat('D MMM YYYY') }}</td>
                            <td class="sub-materi-cell">{{ $p->sub_materi ?? '-' }}</td>
                            <td>
                                <span class="meeting-status {{ $statusClass }}">{{ $p->status }}</span>
                            </td>
                            <td>
                                <div class="actions-cell">
                                    <!-- Mata (View) - eye-icon.svg -->
                                    <a href="{{ url('/guru/jadwal/'.$jadwal->id.'/absensi/'.$p->id) }}" class="action-btn action-btn-view" aria-label="Lihat absensi">
                                        <img src="{{ asset('icons/figma/eye-icon.svg') }}" alt="" aria-hidden="true">
                                    </a>
                                    <!-- Pensil (Edit) - edit-icon.svg -->
                                    <a href="{{ url('/guru/jadwal/'.$jadwal->id.'/pertemuan/'.$p->id.'/subbab/edit') }}" class="action-btn action-btn-edit" aria-label="Edit sub materi">
                                        <img src="{{ asset('icons/figma/edit-icon.svg') }}" alt="" aria-hidden="true">
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="empty-meetings">Belum ada pertemuan. Silakan Generate Jadwal di admin.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($pertemuans->count() > 6)
            <nav class="pagination-row" aria-label="Pagination pertemuan">
                <div class="pagination-controls" id="pertemuanPagination"></div>
            </nav>
        @endif
    </div>
</div>

@push('scripts')
<script>
    (() => {
        const table = document.getElementById('pertemuanTable');
        const pagination = document.getElementById('pertemuanPagination');
        if (!pagination) return;

        const rows = Array.from(table.querySelectorAll('[data-pertemuan-row]'));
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
                    ellipsis.className = 'ellipsis';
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