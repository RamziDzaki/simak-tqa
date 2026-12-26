@extends('layouts.guru')

@section('content')
<style>
    /* Detail Absensi Guru - Figma Desktop - 29. Ukuran = unit frame 1440px. */
    .absensi-detail-page { --u: var(--u-figma); --ink:#182433; --green:#0c6b53; --line:#e9edf0;
        --shadow: 0 calc(4 * var(--u)) calc(5 * var(--u)) rgba(97,181,92,.4);
        width: calc(963 * var(--u)); max-width:100%; margin: calc(19 * var(--u)) 0 0 calc(-4 * var(--u)); color: var(--ink); }
    .absensi-detail-page a, .absensi-detail-page a:hover { text-decoration:none; }
    .absensi-detail-page svg.fig { flex:none; max-width:none; }

    .pertemuan-header-card { display:grid; grid-template-columns:minmax(0,1fr) auto; min-height: calc(271 * var(--u));
        padding: calc(27 * var(--u)) calc(31 * var(--u)) calc(27 * var(--u)) calc(148 * var(--u)); background:#fff;
        border:1px solid #e3e8ea; border-radius: calc(32 * var(--u)); box-shadow: var(--shadow); }
    .pertemuan-info { min-width:0; align-self:center; }
    .pertemuan-info h1 { margin:0; font-size: calc(28 * var(--u)); font-weight:700; line-height: calc(38 * var(--u)); color: var(--ink); }
    .pertemuan-info-list p { display:flex; align-items:center; gap: calc(14 * var(--u)); margin:0; font-size: calc(20 * var(--u)); font-weight:600; line-height: calc(35 * var(--u)); }
    .pertemuan-info-icon { display:flex; align-items:center; justify-content:center; width: calc(33 * var(--u)); height: calc(24 * var(--u)); margin:0 calc(-4.5 * var(--u)); flex:none; color:#000; }
    .pertemuan-header-actions { display:flex; flex-direction:column; align-items:flex-end; }
    .header-action-block { display:flex; flex-direction:column; align-items:flex-end; margin: auto 0 calc(24 * var(--u)); }
    .header-action-block form { margin:0; }

    .meeting-status { display:inline-flex; align-items:center; justify-content:center; border-radius: calc(20 * var(--u)); font-weight:600; text-align:center; white-space:nowrap; }
    .header-status { gap: calc(14 * var(--u)); min-width: calc(180 * var(--u)); min-height: calc(30 * var(--u)); margin-right: calc(14 * var(--u)); padding:0 calc(16 * var(--u)); font-size: calc(12 * var(--u)); }
    .header-status::before { content:""; width: calc(8 * var(--u)); height: calc(8 * var(--u)); border-radius:50%; background:currentColor; }
    .header-status.status-running { background:#e3efff; color:#1d4ed8; }
    .header-status.status-finished { background:#fee2e2; color:#b91c1c; }
    .header-status.status-pending { background:#eef1f4; color:#465362; }

    .btn-absensi { display:inline-flex; align-items:center; justify-content:center; gap: calc(20 * var(--u)); width: calc(307 * var(--u));
        min-height: calc(61 * var(--u)); border:0; border-radius: calc(12 * var(--u)); background: var(--green); color:#fff;
        font-size: calc(20 * var(--u)); font-weight:700; box-shadow: 0 calc(4 * var(--u)) calc(6 * var(--u)) rgba(0,0,0,.18); cursor:pointer; }
    .btn-absensi:hover { background:#0a5a46; color:#fff; }
    .btn-absensi.disabled, .btn-absensi.disabled:hover { background:#e2e8f0; color:#64748b; box-shadow:none; cursor:not-allowed; }
    .keterangan-absensi { margin-top: calc(6 * var(--u)); color:#647182; font-size: calc(12 * var(--u)); }

    .pertemuan-table-card { margin-top: calc(23 * var(--u)); background:#fff; border-radius: calc(14 * var(--u)); box-shadow: var(--shadow); overflow:hidden; }
    .pertemuan-table-wrap { overflow-x:auto; }
    .pertemuan-table { width:100%; margin:0; table-layout:fixed; border-collapse:collapse; }
    .pertemuan-table > :not(caption) > * > * { background-color:transparent; box-shadow:none; }
    .pertemuan-table th, .pertemuan-table td { padding: calc(4 * var(--u)) calc(6 * var(--u)); text-align:center; vertical-align:middle; color: var(--ink); }
    .pertemuan-table thead th { height: calc(76 * var(--u)); border:0; background:#f0f7f5; color: var(--green); font-size: calc(19 * var(--u)); font-weight:700; }
    .pertemuan-table tbody td { height: calc(63 * var(--u)); border-bottom: calc(2 * var(--u)) solid var(--line); font-size: calc(16 * var(--u)); font-weight:600; }
    .pertemuan-table th:nth-child(1) { width:15%; }
    .pertemuan-table th:nth-child(2) { width:15.6%; }
    .pertemuan-table th:nth-child(3) { width:29.3%; }
    .pertemuan-table th:nth-child(4) { width:15.2%; }
    .pertemuan-table th:nth-child(5) { width:24.9%; }
    .pertemuan-table th:nth-child(5), .pertemuan-table td:nth-child(5) { padding-left: calc(40 * var(--u)); }
    .pertemuan-table .meeting-status { min-width: calc(144 * var(--u)); min-height: calc(39 * var(--u)); padding:0 calc(10 * var(--u)); font-size: calc(16 * var(--u)); }
    .pertemuan-table .status-running { background:#e6f8ec; color: var(--green); }
    .pertemuan-table .status-finished { background:#fee2e2; color:#b91c1c; }
    .pertemuan-table .status-pending { background:#eef1f4; color:#465362; }
    .pertemuan-table tbody tr[hidden] { display:none; }
    .pertemuan-row-actions { display:flex; justify-content:center; align-items:center; gap: calc(12 * var(--u)); }
    .pertemuan-row-actions form { margin:0; }
    .pertemuan-action { display:inline-flex; align-items:center; justify-content:center; width: calc(55 * var(--u)); height: calc(44 * var(--u)); border:0; border-radius: calc(6 * var(--u)); }
    .pertemuan-action-view { width: calc(42 * var(--u)); }
    .pertemuan-action-edit { background:#fff1c2; }
    .pertemuan-action-start { background: var(--green); color:#fff; cursor:pointer; font-size: calc(18 * var(--u)); }
    .pertemuan-table td.empty-meetings { padding: calc(24 * var(--u)); color:#666; }

    .pagination-row { display:flex; justify-content:center; padding: calc(14 * var(--u)) 0; }
    .pagination-controls { display:flex; align-items:center; gap: calc(7 * var(--u)); }
    .pagination-controls button, .pagination-controls .pagination-ellipsis { display:inline-flex; align-items:center; justify-content:center; min-width: calc(35 * var(--u)); height: calc(33 * var(--u)); padding:0; border:1px solid var(--ink); border-radius:2px; background:#fff; color: var(--ink); font-size: calc(16 * var(--u)); }
    .pagination-controls button { cursor:pointer; }
    .pagination-controls button[aria-current="page"] { background:#e5f4f1; border-color: var(--green); }
    .pagination-controls button:disabled { opacity:.4; cursor:default; }

    @media (max-width: 1023.98px) {
        .absensi-detail-page { --u:.75px; width:100%; margin:0; }
        .pertemuan-header-card { grid-template-columns:1fr; gap:14px; padding:20px; }
        .pertemuan-header-actions, .header-action-block { align-items:flex-start; margin:0; gap:8px; }
        .pertemuan-table { min-width:640px; }
    }
</style>

<div class="absensi-detail-page">
    @php
        $roomParts = explode(' - ', (string) ($jadwal->ruangan ?? ''), 2);
        $jumlahPertemuan = $pertemuans->count();
        $pertemuanHariIni = $pertemuans->first(
            fn ($pertemuan) => \Carbon\Carbon::parse($pertemuan->tanggal)->isToday()
        );

        $nomorPertemuan = $pertemuanHariIni?->pertemuan_ke;

        if (! $nomorPertemuan && $bisaMulaiHariIni) {
            $nomorPertemuan = ($pertemuans->last()?->pertemuan_ke ?? 0) + 1;
        }

        $nomorPertemuan ??= $pertemuans->last()?->pertemuan_ke ?? 0;
        $totalPertemuan = $jumlahPertemuan + ($bisaMulaiHariIni ? 1 : 0);
        $pertemuanLain = $pertemuanHariIni
            ? $pertemuans->reject(fn ($pertemuan) => $pertemuan->id === $pertemuanHariIni->id)->values()
            : $pertemuans;

        $statusClass = match ($jadwal->status) {
            'Sedang Berlangsung' => 'status-running',
            'Selesai' => 'status-finished',
            default => 'status-pending',
        };
    @endphp

    <div class="pertemuan-header-card">
        <div class="pertemuan-info">
            <h1>{{ $jadwal->kelas }}</h1>
            <div class="pertemuan-info-list">
                <p>
                    <span class="pertemuan-info-icon">
                        <svg class="fig" viewBox="562.50 191.50 24.00 21.00" style="width:calc(24.0 * var(--u));height:calc(21.0 * var(--u))" fill="none" aria-hidden="true"><path d="M584 193H564V197H584V193ZM568 196H566V194H568V196ZM582.6 203.8C582.409 203.557 582.167 203.359 581.89 203.22C581.613 203.082 581.309 203.007 581 203H573.998C573.733 203.001 573.48 203.106 573.293 203.293C573.106 203.48 573.001 203.733 573 203.998V210.002C573.001 210.267 573.106 210.52 573.293 210.707C573.48 210.894 573.733 210.999 573.998 211H581C581.313 211.016 581.625 210.95 581.905 210.81C582.185 210.67 582.425 210.46 582.6 210.2L585 207L582.6 203.8ZM573.998 201H581C581.569 201.01 582.13 201.138 582.647 201.377C583.164 201.617 583.625 201.962 584 202.39V199H564V203H571.184C571.389 202.417 571.769 201.911 572.273 201.553C572.777 201.195 573.38 201.002 573.998 201ZM566 202V200H568V202H566ZM571 205H564V209H571V205ZM566 208V206H568V208H566Z" fill="black"/></svg>
                    </span>
                    <span>{{ $jadwal->mata_pelajaran }}</span>
                </p>
                <p>
                    <span class="pertemuan-info-icon">
                        <svg class="fig" viewBox="562.51 226.26 20.98 22.68" style="width:calc(21.0 * var(--u));height:calc(22.7 * var(--u))" fill="none" aria-hidden="true"><path opacity="0.2" d="M580.99 229.46H565.01C564.457 229.46 564.01 229.908 564.01 230.46V233.71C564.01 234.262 564.457 234.71 565.01 234.71H580.99C581.542 234.71 581.99 234.262 581.99 233.71V230.46C581.99 229.908 581.542 229.46 580.99 229.46Z" fill="#465362"/><path d="M567.01 229.46H578.99C580.647 229.46 581.99 230.803 581.99 232.46V244.44C581.99 246.097 580.647 247.44 578.99 247.44H567.01C565.353 247.44 564.01 246.097 564.01 244.44V232.46C564.01 230.803 565.353 229.46 567.01 229.46Z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="#465362"/><path d="M568.69 227.76V231.16M577.37 227.76V231.16M581.57 234.7H564.83" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="#465362"/><path d="M568.63 238.76C568.63 238.892 568.577 239.02 568.483 239.113C568.39 239.207 568.262 239.26 568.13 239.26C567.997 239.26 567.87 239.207 567.776 239.113C567.683 239.02 567.63 238.892 567.63 238.76C567.63 238.627 567.683 238.5 567.776 238.406C567.87 238.312 567.997 238.26 568.13 238.26C568.262 238.26 568.39 238.312 568.483 238.406C568.577 238.5 568.63 238.627 568.63 238.76ZM568.63 243C568.63 243.132 568.577 243.26 568.483 243.353C568.39 243.447 568.262 243.5 568.13 243.5C567.997 243.5 567.87 243.447 567.776 243.353C567.683 243.26 567.63 243.132 567.63 243C567.63 242.867 567.683 242.74 567.776 242.646C567.87 242.552 567.997 242.5 568.13 242.5C568.262 242.5 568.39 242.552 568.483 242.646C568.577 242.74 568.63 242.867 568.63 243ZM573.5 238.76C573.5 238.892 573.447 239.02 573.353 239.113C573.26 239.207 573.132 239.26 573 239.26C572.867 239.26 572.74 239.207 572.646 239.113C572.553 239.02 572.5 238.892 572.5 238.76C572.5 238.627 572.553 238.5 572.646 238.406C572.74 238.312 572.867 238.26 573 238.26C573.132 238.26 573.26 238.312 573.353 238.406C573.447 238.5 573.5 238.627 573.5 238.76ZM573.5 243C573.5 243.132 573.447 243.26 573.353 243.353C573.26 243.447 573.132 243.5 573 243.5C572.867 243.5 572.74 243.447 572.646 243.353C572.553 243.26 572.5 243.132 572.5 243C572.5 242.867 572.553 242.74 572.646 242.646C572.74 242.552 572.867 242.5 573 242.5C573.132 242.5 573.26 242.552 573.353 242.646C573.447 242.74 573.5 242.867 573.5 243ZM578.38 238.76C578.38 238.892 578.327 239.02 578.233 239.113C578.14 239.207 578.012 239.26 577.88 239.26C577.747 239.26 577.62 239.207 577.526 239.113C577.433 239.02 577.38 238.892 577.38 238.76C577.38 238.627 577.433 238.5 577.526 238.406C577.62 238.312 577.747 238.26 577.88 238.26C578.012 238.26 578.14 238.312 578.233 238.406C578.327 238.5 578.38 238.627 578.38 238.76Z" fill="#465362" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="#465362"/></svg>
                    </span>
                    <span>{{ \Carbon\Carbon::parse($jadwal->waktu_mulai)->format('H.i') }} - {{ \Carbon\Carbon::parse($jadwal->waktu_selesai)->format('H.i') }}</span>
                </p>
                <p>
                    <span class="pertemuan-info-icon">
                        <svg class="fig" viewBox="567.00 266.00 18.00 18.00" style="width:calc(18.0 * var(--u));height:calc(18.0 * var(--u))" fill="none" aria-hidden="true"><path d="M576 273.333C576.383 273.333 576.762 273.258 577.116 273.111C577.47 272.965 577.792 272.75 578.062 272.479C578.333 272.208 578.548 271.887 578.695 271.533C578.841 271.179 578.917 270.8 578.917 270.417C578.917 270.034 578.841 269.654 578.695 269.301C578.548 268.947 578.333 268.625 578.062 268.354C577.792 268.083 577.47 267.869 577.116 267.722C576.762 267.575 576.383 267.5 576 267.5C575.226 267.5 574.485 267.807 573.938 268.354C573.391 268.901 573.083 269.643 573.083 270.417C573.083 271.19 573.391 271.932 573.938 272.479C574.485 273.026 575.226 273.333 576 273.333ZM568.5 282V282.5H583.5V282C583.5 280.133 583.5 279.2 583.137 278.487C582.817 277.859 582.307 277.35 581.68 277.03C580.967 276.667 580.033 276.667 578.167 276.667H573.833C571.967 276.667 571.033 276.667 570.32 277.03C569.693 277.35 569.183 277.859 568.863 278.487C568.5 279.2 568.5 280.133 568.5 282Z" fill="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="black"/></svg>
                    </span>
                    <span>{{ $jadwal->guru }}</span>
                </p>
                <p>
                    <span class="pertemuan-info-icon">
                        <svg class="fig" viewBox="557.50 299.50 33.00 15.00" style="width:calc(33.0 * var(--u));height:calc(15.0 * var(--u))" fill="none" aria-hidden="true"><path d="M560.5 304C560.5 304.796 560.816 305.559 561.379 306.121C561.941 306.684 562.704 307 563.5 307C564.296 307 565.059 306.684 565.621 306.121C566.184 305.559 566.5 304.796 566.5 304C566.5 303.204 566.184 302.441 565.621 301.879C565.059 301.316 564.296 301 563.5 301C562.704 301 561.941 301.316 561.379 301.879C560.816 302.441 560.5 303.204 560.5 304Z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="black"/><path d="M559 313C559 311.807 559.474 310.662 560.318 309.818C561.162 308.974 562.307 308.5 563.5 308.5C564.693 308.5 565.838 308.974 566.682 309.818C567.526 310.662 568 311.807 568 313" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="black"/><path d="M581.5 304C581.5 304.796 581.816 305.559 582.379 306.121C582.941 306.684 583.704 307 584.5 307C585.296 307 586.059 306.684 586.621 306.121C587.184 305.559 587.5 304.796 587.5 304C587.5 303.204 587.184 302.441 586.621 301.879C586.059 301.316 585.296 301 584.5 301C583.704 301 582.941 301.316 582.379 301.879C581.816 302.441 581.5 303.204 581.5 304Z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="black"/><path d="M580 313C580 311.807 580.474 310.662 581.318 309.818C582.162 308.974 583.307 308.5 584.5 308.5C585.693 308.5 586.838 308.974 587.682 309.818C588.526 310.662 589 311.807 589 313" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="black"/><path d="M569.5 307L574 311.5L578.5 307" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="black"/></svg>
                    </span>
                    <span>Pertemuan {{ $nomorPertemuan }}/{{ $totalPertemuan }}</span>
                </p>
                <p>
                    <span class="pertemuan-info-icon">
                        <svg class="fig" viewBox="563.94 365.13 21.12 24.74" style="width:calc(21.1 * var(--u));height:calc(24.7 * var(--u))" fill="none" aria-hidden="true"><path d="M573.019 366.83C573.123 366.745 573.244 366.684 573.374 366.652C573.504 366.62 573.64 366.617 573.771 366.643L582.834 368.456C583.039 368.497 583.224 368.608 583.357 368.77C583.49 368.932 583.562 369.134 583.562 369.344V385.651C583.562 385.86 583.49 386.063 583.357 386.225C583.224 386.387 583.039 386.498 582.834 386.539L573.771 388.352C573.64 388.378 573.504 388.375 573.374 388.342C573.244 388.31 573.123 388.249 573.019 388.164C572.916 388.079 572.832 387.972 572.775 387.851C572.717 387.73 572.688 387.598 572.688 387.463V367.531M578.125 377.497C578.125 377.256 578.03 377.026 577.86 376.856C577.69 376.686 577.459 376.59 577.219 376.59C576.978 376.59 576.748 376.686 576.578 376.856C576.408 377.026 576.312 377.256 576.312 377.497C576.312 377.737 576.408 377.967 576.578 378.137C576.748 378.307 576.978 378.403 577.219 378.403C577.459 378.403 577.69 378.307 577.86 378.137C578.03 377.967 578.125 377.737 578.125 377.497ZM570.875 368.438H566.344C566.103 368.438 565.873 368.533 565.703 368.703C565.533 368.873 565.438 369.104 565.438 369.344V385.651C565.438 385.891 565.533 386.122 565.703 386.292C565.873 386.462 566.103 386.557 566.344 386.557H570.875V368.438ZM573.019 366.83C572.915 366.915 572.832 367.022 572.774 367.143C572.717 367.265 572.687 367.397 572.688 367.531L573.019 366.83Z" fill="black"/></svg>
                    </span>
                    <span>{{ $roomParts[0] ?: 'R1 (Dalam Masjid)' }}@if (isset($roomParts[1]) && $roomParts[1] !== '') ({{ $roomParts[1] }})@endif</span>
                </p>
            </div>
        </div>

        <div class="pertemuan-header-actions">
            <span class="meeting-status header-status {{ $statusClass }}">{{ $jadwal->status }}</span>
            <div class="header-action-block">
                @if ($sudah_absen)
                    <button class="btn-absensi disabled" disabled data-absensi-guru="sudah">
                        <i class="fa-solid fa-circle-check"></i> Sudah Absen
                    </button>
                @elseif ($jadwal->status === 'Sedang Berlangsung')
                    <form action="{{ url('/guru/absensi/'.$jadwal->id.'/absen') }}" method="POST" onsubmit="return confirm('Yakin ingin absen untuk jadwal ini?')">
                        @csrf
                        <button type="submit" class="btn-absensi" data-absensi-guru="aktif">
                            <svg class="fig" viewBox="1100.00 320.25 32.00 35.50" style="width:calc(32.0 * var(--u));height:calc(35.5 * var(--u))" fill="none" aria-hidden="true"><path d="M1102 325.75C1102 324.822 1102.37 323.932 1103.03 323.275C1103.68 322.619 1104.57 322.25 1105.5 322.25H1126.5C1127.43 322.25 1128.32 322.619 1128.97 323.275C1129.63 323.932 1130 324.822 1130 325.75V350.25C1130 351.178 1129.63 352.068 1128.97 352.725C1128.32 353.381 1127.43 353.75 1126.5 353.75H1105.5C1104.57 353.75 1103.68 353.381 1103.03 352.725C1102.37 352.068 1102 351.178 1102 350.25V325.75Z" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/><path d="M1110.75 322.25V353.75" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/><path d="M1114.25 329.25L1117.75 332.75L1124.75 325.75" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/><path d="M1114.25 339.75L1117.75 343.25L1124.75 336.25" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/><path d="M1114.25 350.25L1117.75 353.75L1124.75 346.75" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/></svg>
                            Lakukan Absensi
                        </button>
                    </form>
                @else
                    <button class="btn-absensi disabled" disabled data-absensi-guru="kosong">
                        <i class="fa-solid fa-clock"></i> Belum Waktunya
                    </button>
                @endif
                @if ($bisaMulaiHariIni)
                    <div class="keterangan-absensi">Belum ada pertemuan untuk hari ini.</div>
                @endif
            </div>
        </div>
    </div>

    <div class="pertemuan-table-card">
        <div class="pertemuan-table-wrap">
            <table class="table pertemuan-table" id="absensiDetailTable">
                <thead>
                    <tr>
                        <th>Pertemuan</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($pertemuanHariIni)
                        @php
                            $statusHariIniClass = match ($pertemuanHariIni->status) {
                                'Hadir', 'Sedang Berlangsung' => 'status-running',
                                'Tidak Hadir', 'Selesai' => 'status-finished',
                                default => 'status-pending',
                            };
                        @endphp
                        <tr class="today-meeting-row">
                            <td class="today-meeting-label">{{ $pertemuanHariIni->pertemuan_ke }}</td>
                            <td class="today-meeting-label">{{ \Carbon\Carbon::parse($pertemuanHariIni->tanggal)->locale('id')->isoFormat('D MMM YYYY') }}</td>
                            <td class="today-meeting-label">{{ \Carbon\Carbon::parse($jadwal->waktu_mulai)->format('H.i') }} - {{ \Carbon\Carbon::parse($jadwal->waktu_selesai)->format('H.i') }}</td>
                            <td><span class="meeting-status {{ $statusHariIniClass }}">{{ $pertemuanHariIni->status }}</span></td>
                            <td>
                                <div class="pertemuan-row-actions">
                                    <a href="{{ url('/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuanHariIni->id) }}" class="pertemuan-action pertemuan-action-view" aria-label="Lihat absensi pertemuan {{ $pertemuanHariIni->pertemuan_ke }}">
                                        <svg class="fig" viewBox="1254.06 532.22 41.88 31.56" style="width:calc(41.9 * var(--u));height:calc(31.6 * var(--u))" fill="none" aria-hidden="true"><path d="M1269.56 548C1269.56 549.392 1270.12 550.728 1271.1 551.712C1272.08 552.697 1273.42 553.25 1274.81 553.25C1276.2 553.25 1277.54 552.697 1278.52 551.712C1279.51 550.728 1280.06 549.392 1280.06 548C1280.06 546.608 1279.51 545.272 1278.52 544.288C1277.54 543.303 1276.2 542.75 1274.81 542.75C1273.42 542.75 1272.08 543.303 1271.1 544.288C1270.12 545.272 1269.56 546.608 1269.56 548ZM1295.17 546.791C1290.72 537.43 1284 532.719 1275 532.719C1265.99 532.719 1259.28 537.43 1254.83 546.795C1254.66 547.173 1254.56 547.585 1254.56 548.002C1254.56 548.42 1254.66 548.832 1254.83 549.209C1259.28 558.57 1266 563.281 1275 563.281C1284.01 563.281 1290.72 558.57 1295.17 549.205C1295.53 548.445 1295.53 547.564 1295.17 546.791ZM1274.81 556.25C1270.26 556.25 1266.56 552.556 1266.56 548C1266.56 543.444 1270.26 539.75 1274.81 539.75C1279.37 539.75 1283.06 543.444 1283.06 548C1283.06 552.556 1279.37 556.25 1274.81 556.25Z" fill="black"/></svg>
                                    </a>
                                    <a href="{{ url('/guru/jadwal/'.$jadwal->id.'/pertemuan/'.$pertemuanHariIni->id.'/subbab/edit') }}" class="pertemuan-action pertemuan-action-edit" aria-label="Edit sub materi pertemuan {{ $pertemuanHariIni->pertemuan_ke }}">
                                        <svg class="fig" viewBox="1326.17 532.33 23.66 29.33" style="width:calc(23.7 * var(--u));height:calc(29.3 * var(--u))" fill="none" aria-hidden="true"><path d="M1328.08 558.333H1347.92C1348.29 558.333 1348.65 558.483 1348.92 558.748C1349.18 559.014 1349.33 559.374 1349.33 559.75C1349.33 560.126 1349.18 560.486 1348.92 560.752C1348.65 561.018 1348.29 561.167 1347.92 561.167H1328.08C1327.71 561.167 1327.35 561.018 1327.08 560.752C1326.82 560.486 1326.67 560.126 1326.67 559.75C1326.67 559.374 1326.82 559.014 1327.08 558.748C1327.35 558.483 1327.71 558.333 1328.08 558.333ZM1326.67 551.25L1340.83 537.083L1345.08 541.333L1330.92 555.5H1326.67V551.25ZM1342.25 535.667L1345.08 532.833L1349.33 537.083L1346.5 539.918L1342.25 535.667Z" fill-rule="evenodd" clip-rule="evenodd" fill="#FBBC05"/></svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @elseif ($bisaMulaiHariIni)
                        <tr class="today-meeting-row">
                            <td class="today-meeting-label">{{ $nomorPertemuan }}</td>
                            <td class="today-meeting-label">{{ \Carbon\Carbon::now()->locale('id')->isoFormat('D MMM YYYY') }}</td>
                            <td class="today-meeting-label">{{ \Carbon\Carbon::parse($jadwal->waktu_mulai)->format('H.i') }} - {{ \Carbon\Carbon::parse($jadwal->waktu_selesai)->format('H.i') }}</td>
                            <td><span class="meeting-status status-running">{{ $jadwal->status }}</span></td>
                            <td>
                                <div class="pertemuan-row-actions">
                                    <form method="POST" action="{{ route('guru.pertemuan.mulai', $jadwal->id) }}" data-mulai-pertemuan="aktif">
                                        @csrf
                                        <button type="submit" class="pertemuan-action pertemuan-action-start" aria-label="Mulai pertemuan hari ini" title="Mulai pertemuan hari ini">
                                            <i class="fa-solid fa-play"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endif
                    @foreach ($pertemuanLain as $p)
                        @php
                            $statusPertemuanClass = match ($p->status) {
                                'Hadir', 'Sedang Berlangsung' => 'status-running',
                                'Tidak Hadir', 'Selesai' => 'status-finished',
                                default => 'status-pending',
                            };
                        @endphp
                        <tr data-absensi-row>
                            <td>{{ $p->pertemuan_ke }}</td>
                            <td>{{ \Carbon\Carbon::parse($p->tanggal)->locale('id')->isoFormat('D MMM YYYY') }}</td>
                            <td>{{ \Carbon\Carbon::parse($jadwal->waktu_mulai)->format('H.i') }} - {{ \Carbon\Carbon::parse($jadwal->waktu_selesai)->format('H.i') }}</td>
                            <td>
                                <span class="meeting-status {{ $statusPertemuanClass }}">{{ $p->status }}</span>
                            </td>
                            <td>
                                <div class="pertemuan-row-actions">
                                    <a href="{{ url('/guru/jadwal/'.$jadwal->id.'/absensi/'.$p->id) }}" class="pertemuan-action pertemuan-action-view" aria-label="Lihat absensi pertemuan {{ $p->pertemuan_ke }}">
                                        <svg class="fig" viewBox="1254.06 532.22 41.88 31.56" style="width:calc(41.9 * var(--u));height:calc(31.6 * var(--u))" fill="none" aria-hidden="true"><path d="M1269.56 548C1269.56 549.392 1270.12 550.728 1271.1 551.712C1272.08 552.697 1273.42 553.25 1274.81 553.25C1276.2 553.25 1277.54 552.697 1278.52 551.712C1279.51 550.728 1280.06 549.392 1280.06 548C1280.06 546.608 1279.51 545.272 1278.52 544.288C1277.54 543.303 1276.2 542.75 1274.81 542.75C1273.42 542.75 1272.08 543.303 1271.1 544.288C1270.12 545.272 1269.56 546.608 1269.56 548ZM1295.17 546.791C1290.72 537.43 1284 532.719 1275 532.719C1265.99 532.719 1259.28 537.43 1254.83 546.795C1254.66 547.173 1254.56 547.585 1254.56 548.002C1254.56 548.42 1254.66 548.832 1254.83 549.209C1259.28 558.57 1266 563.281 1275 563.281C1284.01 563.281 1290.72 558.57 1295.17 549.205C1295.53 548.445 1295.53 547.564 1295.17 546.791ZM1274.81 556.25C1270.26 556.25 1266.56 552.556 1266.56 548C1266.56 543.444 1270.26 539.75 1274.81 539.75C1279.37 539.75 1283.06 543.444 1283.06 548C1283.06 552.556 1279.37 556.25 1274.81 556.25Z" fill="black"/></svg>
                                    </a>
                                    <a href="{{ url('/guru/jadwal/'.$jadwal->id.'/pertemuan/'.$p->id.'/subbab/edit') }}" class="pertemuan-action pertemuan-action-edit" aria-label="Edit sub materi pertemuan {{ $p->pertemuan_ke }}">
                                        <svg class="fig" viewBox="1326.17 532.33 23.66 29.33" style="width:calc(23.7 * var(--u));height:calc(29.3 * var(--u))" fill="none" aria-hidden="true"><path d="M1328.08 558.333H1347.92C1348.29 558.333 1348.65 558.483 1348.92 558.748C1349.18 559.014 1349.33 559.374 1349.33 559.75C1349.33 560.126 1349.18 560.486 1348.92 560.752C1348.65 561.018 1348.29 561.167 1347.92 561.167H1328.08C1327.71 561.167 1327.35 561.018 1327.08 560.752C1326.82 560.486 1326.67 560.126 1326.67 559.75C1326.67 559.374 1326.82 559.014 1327.08 558.748C1327.35 558.483 1327.71 558.333 1328.08 558.333ZM1326.67 551.25L1340.83 537.083L1345.08 541.333L1330.92 555.5H1326.67V551.25ZM1342.25 535.667L1345.08 532.833L1349.33 537.083L1346.5 539.918L1342.25 535.667Z" fill-rule="evenodd" clip-rule="evenodd" fill="#FBBC05"/></svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    @if ($pertemuans->isEmpty() && ! $bisaMulaiHariIni)
                        <tr><td colspan="5" class="empty-meetings">Belum ada pertemuan. Silakan Generate Jadwal di admin.</td></tr>
                    @endif
                </tbody>
            </table>
        </div>
        @if ($pertemuanLain->isNotEmpty())
            <nav class="pagination-row" aria-label="Pagination pertemuan">
                <div class="pagination-controls" id="absensiDetailPagination"></div>
            </nav>
        @endif
    </div>
</div>

@push('scripts')
<script>
    (() => {
        const table = document.getElementById('absensiDetailTable');
        const pagination = document.getElementById('absensiDetailPagination');
        if (!pagination) return;

        const rows = Array.from(table.querySelectorAll('[data-absensi-row]'));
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