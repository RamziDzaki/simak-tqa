@extends('layouts.guru')

@section('content')
@php
    $manualUrl = '/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuan->id.'/manual';
    $backUrl = '/guru/jadwal/'.$jadwal->id.'/pertemuan';
    $absensiBySantri = $absensi->keyBy('santri_id');
    $santriHadirIds = $absensi->where('status', 'Hadir')->pluck('santri_id')->all();
    $santriHadir = $santris->whereIn('id', $santriHadirIds);
    $santriBelumHadir = $santris->whereNotIn('id', $santriHadirIds);
    $scanUrl = route('guru.absensi.scan.simpan', [$jadwal->id, $pertemuan->id], false);
    $csrfToken = csrf_token();
@endphp
<style>
    /* Scan Absensi - Figma Desktop - 24. u = 1 unit frame 1440px */
    .scan-page { --u: calc(var(--u-figma) * .996); width:calc(1058 * var(--u)); margin:calc(19 * var(--u)) 0 0 calc(-42 * var(--u)); color:#182433; }
    .scan-page a, .scan-page a:hover { text-decoration:none; }
    .scan-page h2, .scan-page h3, .scan-page p { margin:0; }

    .info-bar { display:grid; grid-template-columns:calc(370 * var(--u)) calc(318 * var(--u)) minmax(0,1fr); align-items:center; width:calc(963 * var(--u)); height:calc(158 * var(--u)); margin-left:calc(38 * var(--u)); background:#fff; border:1px solid #dce2e7; border-radius:calc(30 * var(--u)); box-shadow:0 calc(4 * var(--u)) calc(4 * var(--u)) rgba(97,181,92,.45); }
    .info-item { display:flex; align-items:center; height:calc(130 * var(--u)); min-width:0; }
    .info-item:nth-child(3) { border-left:2px solid #dce2e7; padding-left:calc(23 * var(--u)); }
    .info-item:nth-child(2) { padding-left:calc(36 * var(--u)); }
    .back-circle { display:flex; flex:none; align-items:center; justify-content:center; width:calc(83 * var(--u)); height:calc(83 * var(--u)); margin:0 calc(33 * var(--u)) 0 calc(19 * var(--u)); border-radius:50%; background:#e5f4f1; color:#0c6b53; }
    .back-circle:hover { background:#d1f0ec; color:#0c6b53; }
    .back-circle svg { width:calc(40 * var(--u)); height:calc(36 * var(--u)); }
    .info-icon { display:flex; flex:none; align-items:center; justify-content:center; width:calc(56 * var(--u)); height:calc(54 * var(--u)); border-radius:50%; background:#e5f4f1; color:#0c6b53; }
    .info-icon svg { width:calc(25 * var(--u)); height:calc(29 * var(--u)); }
    .info-icon i { width:calc(30 * var(--u)); height:calc(30 * var(--u)); background:currentColor; -webkit-mask:var(--icon) center/contain no-repeat; mask:var(--icon) center/contain no-repeat; }
    .info-icon .cal { width:calc(30 * var(--u)); height:calc(30 * var(--u)); }
    .info-text { flex:1; min-width:0; padding:0 calc(10 * var(--u)); text-align:center; font-size:calc(20 * var(--u)); font-weight:700; line-height:calc(30 * var(--u)); overflow-wrap:anywhere; }

    .scan-flash { margin:calc(14 * var(--u)) 0 0 calc(38 * var(--u)); width:calc(963 * var(--u)); padding:calc(10 * var(--u)) calc(16 * var(--u)); border-radius:calc(10 * var(--u)); font-size:calc(15 * var(--u)); font-weight:600; }
    .scan-flash-success { background:#e6f8ec; color:#096147; }
    .scan-flash-error { background:#fee2e2; color:#a51f23; }

    .scan-layout { display:grid; grid-template-columns:calc(362 * var(--u)) calc(347 * var(--u)) calc(349 * var(--u)); grid-template-areas:"scan hadir tidak" ". aksi aksi"; margin-top:calc(31 * var(--u)); }
    .panel { min-width:0; background:#fff; box-shadow:0 calc(4 * var(--u)) calc(4 * var(--u)) rgba(97,181,92,.45); }
    .scan-panel { grid-area:scan; display:flex; flex-direction:column; align-items:center; min-height:calc(569 * var(--u)); padding:calc(48 * var(--u)) 0 calc(24 * var(--u)); border:1px solid #dce2e7; border-radius:calc(30 * var(--u)); text-align:center; }
    .scan-trigger { display:flex; flex-direction:column; align-items:center; width:100%; cursor:pointer; }
    .scan-trigger:focus-visible { outline:3px solid #2dd4c0; outline-offset:4px; }
    .camera-stage { position:relative; width:calc(291 * var(--u)); height:calc(291 * var(--u)); overflow:hidden; }
    .camera-stage video { display:none; width:100%; height:100%; object-fit:cover; }
    .camera-stage.is-active video { display:block; }
    .camera-stage.is-active .camera-placeholder { display:none; }
    .qr-live, .qr-live svg { display:block; width:calc(291 * var(--u)); height:calc(291 * var(--u)); color:#0c6b53; }
    .scan-frame { display:none; position:absolute; inset:14%; border:3px solid #34d399; border-radius:calc(18 * var(--u)); box-shadow:0 0 0 999px rgba(15,23,42,.28); pointer-events:none; }
    .camera-stage.is-active .scan-frame { display:block; }
    .camera-outline { margin-top:calc(52 * var(--u)); width:calc(43 * var(--u)); height:calc(43 * var(--u)); color:#000; }
    .camera-outline svg { display:block; width:100%; height:100%; }
    .camera-stage.is-active + .camera-outline { visibility:hidden; }
    .scan-heading { margin-top:calc(20 * var(--u)) !important; font-size:calc(17 * var(--u)); line-height:calc(24 * var(--u)); font-weight:800; }
    .scan-copy { width:calc(260 * var(--u)); font-size:calc(13 * var(--u)); line-height:calc(20 * var(--u)); font-weight:600; }
    .btn-stop { margin-top:calc(12 * var(--u)); padding:calc(8 * var(--u)) calc(20 * var(--u)); border:0; border-radius:calc(8 * var(--u)); background:#dc2626; color:#fff; font-size:calc(14 * var(--u)); font-weight:600; }
    .scan-alert, .camera-fallback { width:calc(320 * var(--u)); margin-top:calc(12 * var(--u)); padding:calc(10 * var(--u)) calc(12 * var(--u)); border-radius:calc(10 * var(--u)); font-size:calc(13 * var(--u)); text-align:left; }
    .scan-alert-success { background:#e6f8ec; color:#096147; }
    .scan-alert-info { background:#e4efff; color:#1d4ed8; }
    .scan-alert-warning, .camera-fallback { background:#fef3c7; color:#875006; }
    .scan-alert-danger { background:#fee2e2; color:#a51f23; }
    .btn-manual-small { display:inline-block; margin-top:calc(8 * var(--u)); padding:calc(7 * var(--u)) calc(12 * var(--u)); border-radius:calc(7 * var(--u)); background:#0c6b53; color:#fff; font-weight:600; }

    .table-panel { display:flex; flex-direction:column; min-height:calc(566 * var(--u)); margin-left:calc(15 * var(--u)); border-radius:calc(10 * var(--u)); overflow:hidden; }
    .table-panel.hadir { grid-area:hadir; } .table-panel.tidak { grid-area:tidak; margin-left:calc(17 * var(--u)); }
    .table-panel + .table-panel { margin-right:0; }
    .panel-title { padding:calc(26 * var(--u)) calc(16 * var(--u)) 0 calc(22 * var(--u)); height:calc(69 * var(--u)); font-size:calc(14 * var(--u)); font-weight:700; }
    .scan-table { width:100%; table-layout:fixed; border-collapse:collapse; }
    .scan-table th { height:calc(77 * var(--u)); background:#f1f7f5; color:#0c6b53; font-size:calc(16 * var(--u)); font-weight:700; text-align:left; }
    .scan-table td { height:calc(66 * var(--u)); border-bottom:2px solid #e9edf0; font-size:calc(14 * var(--u)); font-weight:600; vertical-align:middle; }
    .scan-table .col-no { width:calc(64 * var(--u)); padding-left:calc(22 * var(--u)); }
    .scan-table .col-status { width:calc(112 * var(--u)); padding-right:calc(8 * var(--u)); }
    .scan-table .col-nama { padding-right:calc(8 * var(--u)); overflow-wrap:anywhere; }
    .scan-table .empty-cell { padding:calc(12 * var(--u)); text-align:center; color:#465362; }
    .table-fill { flex:1; min-height:0; background-image:repeating-linear-gradient(to bottom, transparent 0 calc(calc(66 * var(--u)) - 2px), #e9edf0 calc(calc(66 * var(--u)) - 2px) calc(66 * var(--u))); margin:0 calc(12 * var(--u)) calc(24 * var(--u)); }
    .status-pill { display:inline-flex; align-items:center; justify-content:center; gap:calc(4 * var(--u)); min-width:calc(83 * var(--u)); height:calc(34 * var(--u)); padding:0 calc(8 * var(--u)); border-radius:calc(17 * var(--u)); font-size:calc(14 * var(--u)); font-weight:700; white-space:nowrap; }
    .status-hadir { background:#e6f8ec; color:#096147; }
    .status-izin { background:#e4efff; color:#1d4ed8; }
    .status-sakit { background:#fef3c7; color:#875006; }
    .status-alfa { background:#fee2e2; color:#a51f23; }
    .status-belum { background:#eef1f4; color:#465362; font-size:calc(12 * var(--u)); }

    .bottom-actions { grid-area:aksi; display:flex; align-items:flex-start; gap:calc(18 * var(--u)); margin:calc(31 * var(--u)) 0 0 calc(119 * var(--u)); }
    .bottom-form { margin:0; }
    .btn-save-main, .btn-export-outline { font-family:inherit; display:flex; align-items:center; justify-content:center; gap:calc(14 * var(--u)); border-radius:calc(7 * var(--u)); font-weight:700; }
    .btn-save-main { width:calc(228 * var(--u)); height:calc(57 * var(--u)); border:0; background:#0c6b53; color:#fff; font-size:calc(16 * var(--u)); }
    .btn-save-main:hover { background:#0a5a46; color:#fff; }
    .btn-export-outline { width:calc(245 * var(--u)); height:calc(54 * var(--u)); margin-top:calc(2 * var(--u)); background:#e5f4f1; border:2px solid #0c6b53; color:#0c6b53; font-size:calc(19 * var(--u)); gap:calc(30 * var(--u)); }
    .btn-export-outline:hover { background:#d1f0ec; color:#0c6b53; }
    .btn-save-main svg, .btn-export-outline svg { width:calc(31 * var(--u)); height:calc(31 * var(--u)); }

    @media (max-width:1023.98px) {
        .scan-page { --u:.85px; width:100%; margin:0; }
        .info-bar { grid-template-columns:1fr; width:100%; height:auto; margin:0; padding:10px 0; }
        .info-item { height:auto; padding:8px 14px !important; border:0 !important; }
        .back-circle { margin:0 14px 0 0; }
        .scan-flash { width:100%; margin-left:0; }
        .scan-layout { grid-template-columns:minmax(0,1fr); grid-template-areas:"scan" "hadir" "tidak" "aksi"; gap:16px; margin-top:16px; }
        .table-panel, .table-panel.tidak { margin:0; min-height:360px; }
        .bottom-actions { flex-wrap:wrap; justify-content:center; margin:0; }
    }
</style>

<div class="scan-page">
    <div class="info-bar">
        <div class="info-item">
            <a href="{{ $backUrl }}" class="back-circle" aria-label="Kembali ke pertemuan"><svg viewBox="0 0 40 36" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"><path d="M36 18H4M18 4L4 18l14 14"/></svg></a>
            <span class="info-icon"><svg viewBox="0 0 25 29" fill="currentColor"><path fill-rule="evenodd" d="M10 1L23 4V25L10 28ZM17 13a1.5 1.5 0 1 0 0 3 1.5 1.5 0 1 0 0-3ZM3 4H8V25H3Z"/></svg></span>
            <div class="info-text"><div>Kelas</div><div>{{ $jadwal->kelas }}</div></div>
        </div>
        <div class="info-item">
            <span class="info-icon"><svg viewBox="0 0 25 29" fill="currentColor"><path fill-rule="evenodd" d="M10 1L23 4V25L10 28ZM17 13a1.5 1.5 0 1 0 0 3 1.5 1.5 0 1 0 0-3ZM3 4H8V25H3Z"/></svg></span>
            <div class="info-text"><div>Mata Pelajaran</div><div>{{ $jadwal->mata_pelajaran }}</div></div>
        </div>
        <div class="info-item">
            <span class="info-icon"><svg viewBox="0 0 25 29" fill="currentColor"><path fill-rule="evenodd" d="M10 1L23 4V25L10 28ZM17 13a1.5 1.5 0 1 0 0 3 1.5 1.5 0 1 0 0-3ZM3 4H8V25H3Z"/></svg></span>
            <div class="info-text"><div>Tanggal</div><div>{{ \Carbon\Carbon::parse($pertemuan->tanggal)->locale('id')->isoFormat('D MMM YYYY') }}</div></div>
        </div>
    </div>

    @if(session('success'))
        <div class="scan-flash scan-flash-success" role="status">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="scan-flash scan-flash-error" role="alert">{{ session('error') }}</div>
    @endif

    <div class="scan-layout">
        <section class="panel scan-panel">
            <div class="scan-trigger" id="btn-start" role="button" tabindex="0" aria-label="Mulai kamera untuk memindai QR Code santri">
                <div class="camera-stage" id="camera-stage">
                    <video id="qr-video" playsinline muted></video>
                    <div class="camera-placeholder" id="camera-placeholder"><div class="qr-live"><svg viewBox="402 382 291 291" fill="none" aria-hidden="true"><path d="M511.125 382H402V491.125H511.125V382ZM492.938 472.938H420.188V400.188H492.938V472.938Z" fill="currentColor"></path><path d="M438.375 418.375H474.75V454.75H438.375V418.375ZM402 673H511.125V563.875H402V673ZM420.188 582.062H492.938V654.812H420.188V582.062Z" fill="currentColor"></path><path d="M438.375 600.25H474.75V636.625H438.375V600.25ZM583.875 382V491.125H693V382H583.875ZM674.812 472.938H602.062V400.188H674.812V472.938Z" fill="currentColor"></path><path d="M620.25 418.375H656.625V454.75H620.25V418.375ZM438.375 509.312H402V545.688H456.562V527.5H438.375V509.312ZM529.312 545.688H565.688V582.062H529.312V545.688ZM456.562 509.312H492.938V527.5H456.562V509.312ZM565.688 600.25H529.312V618.438H547.5V636.625H565.688V618.438V600.25ZM511.125 509.312V527.5H492.938V545.688H529.312V509.312H511.125ZM547.5 454.75H565.688V491.125H547.5V454.75ZM565.688 527.5V545.688H602.062V509.312H547.5V527.5H565.688ZM529.312 491.125H547.5V509.312H529.312V491.125ZM565.688 636.625H602.062V673H565.688V636.625ZM529.312 636.625H547.5V673H529.312V636.625ZM565.688 582.062H583.875V600.25H565.688V582.062ZM565.688 436.562V400.188H547.5V382H529.312V454.75H547.5V436.562H565.688ZM620.25 636.625H638.438V673H620.25V636.625ZM620.25 600.25H656.625V618.438H620.25V600.25ZM602.062 618.438H620.25V636.625H602.062V618.438ZM583.875 600.25H602.062V618.438H583.875V600.25ZM656.625 563.875V582.062H674.812V600.25H693V563.875H674.812H656.625ZM674.812 618.438H656.625V673H693V636.625H674.812V618.438ZM583.875 563.875V582.062H638.438V545.688H602.062V563.875H583.875ZM620.25 509.312V527.5H656.625V545.688H693V509.312H656.625H620.25Z" fill="currentColor"></path></svg></div></div>
                    <div class="scan-frame"></div>
                </div>
                <div class="camera-outline"><svg viewBox="537 727 38 38" fill="none" aria-hidden="true"><path d="M544.946 734.182L545.799 729.915C545.973 729.046 546.443 728.264 547.128 727.702C547.814 727.14 548.673 726.833 549.56 726.833H562.44C563.326 726.833 564.185 727.14 564.871 727.702C565.557 728.264 566.026 729.046 566.2 729.915L567.053 734.182C567.187 734.85 567.508 735.467 567.979 735.96C568.449 736.454 569.05 736.803 569.712 736.969C571.269 737.359 572.652 738.259 573.641 739.525C574.629 740.791 575.166 742.351 575.166 743.957V757.5C575.166 759.533 574.359 761.484 572.921 762.921C571.483 764.359 569.533 765.167 567.5 765.167H544.5C542.466 765.167 540.516 764.359 539.079 762.921C537.641 761.484 536.833 759.533 536.833 757.5V743.957C536.834 742.351 537.371 740.791 538.359 739.525C539.347 738.259 540.73 737.359 542.288 736.969C542.949 736.803 543.55 736.454 544.021 735.96C544.491 735.467 544.812 734.85 544.946 734.182Z" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"></path><path d="M563.666 749.834C563.666 754.068 560.234 757.5 556 757.5C551.765 757.5 548.333 754.068 548.333 749.834C548.333 745.599 551.765 742.167 556 742.167C560.234 742.167 563.666 745.599 563.666 749.834Z" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"></path><path d="M554.083 734.5H557.916" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"></path></svg></div>
                <h2 class="scan-heading">Scan QR Code</h2>
            </div>
            <p class="scan-copy">Arahkan kamera ke Barcode Santri untuk melakukan Absensi</p>
            <button type="button" id="btn-stop" class="btn-stop d-none"><i class="fa-solid fa-stop"></i> Hentikan Kamera</button>
            <div id="scan-alert" class="scan-alert d-none" role="alert"></div>
            <div id="camera-fallback" class="camera-fallback d-none" role="alert">
                <div id="camera-fallback-message"></div>
                <a href="{{ $manualUrl }}" class="btn-manual-small"><i class="fa-solid fa-keyboard"></i> Gunakan Absensi Manual</a>
            </div>
        </section>

        <section class="panel table-panel hadir">
            <h3 class="panel-title">Teridentifikasi Hadir</h3>
            <table class="scan-table">
                <thead><tr><th class="col-no">No</th><th class="col-nama">Nama</th><th class="col-status">Status</th></tr></thead>
                <tbody id="table-hadir-body">
                    @forelse($santriHadir as $s)
                        <tr data-santri-id="{{ $s->id }}">
                            <td class="col-no nomor">{{ $loop->iteration }}</td>
                            <td class="col-nama">{{ $s->nama }}</td>
                            <td class="col-status"><span class="status-pill status-hadir"><i class="fa-solid fa-check"></i> Hadir</span></td>
                        </tr>
                    @empty
                        <tr class="empty-row"><td colspan="3" class="empty-cell">Belum ada santri hadir.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="table-fill" aria-hidden="true"></div>
        </section>

        <section class="panel table-panel tidak">
            <h3 class="panel-title">Tidak Hadir Hari ini</h3>
            <table class="scan-table">
                <thead><tr><th class="col-no">No</th><th class="col-nama">Nama</th><th class="col-status">Status</th></tr></thead>
                <tbody id="table-tidak-hadir-body">
                    @forelse($santriBelumHadir as $s)
                        @php $statusSantri = $absensiBySantri[$s->id]->status ?? null; @endphp
                        <tr data-santri-id="{{ $s->id }}">
                            <td class="col-no nomor">{{ $loop->iteration }}</td>
                            <td class="col-nama">{{ $s->nama }}</td>
                            <td class="col-status">
                                @if(in_array($statusSantri, ['Izin', 'Sakit', 'Alfa']))
                                    <span class="status-pill status-{{ strtolower($statusSantri) }}">{{ $statusSantri }}</span>
                                @else
                                    <span class="status-pill status-belum">Belum Absen</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr class="empty-row"><td colspan="3" class="empty-cell">Semua santri sudah hadir.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="table-fill" aria-hidden="true"></div>
        </section>

        <div class="bottom-actions">
            <form method="POST" action="{{ route('guru.absensi.simpan', [$jadwal->id, $pertemuan->id]) }}" class="bottom-form" id="form-simpan-absensi">
                @csrf
                <button type="submit" class="btn-save-main" id="btn-simpan-absensi"><svg viewBox="880 944 28 28" fill="none" aria-hidden="true"><path d="M885.792 971.375H901.208C902.844 971.375 904.412 970.725 905.569 969.569C906.725 968.412 907.375 966.844 907.375 965.208V950.43C907.375 950.021 907.212 949.629 906.923 949.34L901.66 944.077C901.371 943.788 900.979 943.625 900.57 943.625H885.792C884.156 943.625 882.588 944.275 881.431 945.431C880.275 946.588 879.625 948.156 879.625 949.792V965.208C879.625 966.844 880.275 968.412 881.431 969.569C882.588 970.725 884.156 971.375 885.792 971.375Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"></path><path d="M901.209 971.375V960.583C901.209 960.174 901.046 959.782 900.757 959.493C900.468 959.204 900.076 959.042 899.667 959.042H887.334C886.925 959.042 886.533 959.204 886.244 959.493C885.954 959.782 885.792 960.174 885.792 960.583V971.375M888.875 943.625H898.125V948.25C898.125 948.659 897.963 949.051 897.674 949.34C897.385 949.629 896.993 949.792 896.584 949.792H890.417C890.008 949.792 889.616 949.629 889.327 949.34C889.038 949.051 888.875 948.659 888.875 948.25V943.625Z" stroke-width="2" stroke="currentColor"></path><path d="M891.958 965.208H895.041" stroke-width="2" stroke-linecap="round" stroke="currentColor"></path></svg> Simpan Absensi</button>
            </form>
            <a href="{{ route('guru.absensi.export', [$jadwal->id, $pertemuan->id]) }}" target="_blank" rel="noopener" class="btn-export-outline"><svg viewBox="1140 942 29 31" fill="none" aria-hidden="true"><path d="M1141.38 965.469C1141.75 965.469 1142.11 965.617 1142.37 965.881C1142.63 966.144 1142.78 966.502 1142.78 966.875V970.625C1142.78 970.884 1142.99 971.094 1143.25 971.094H1165.75C1165.87 971.094 1165.99 971.044 1166.08 970.956C1166.17 970.869 1166.22 970.749 1166.22 970.625V966.875C1166.22 966.502 1166.37 966.144 1166.63 965.881C1166.89 965.617 1167.25 965.469 1167.62 965.469C1168 965.469 1168.36 965.617 1168.62 965.881C1168.88 966.144 1169.03 966.502 1169.03 966.875V970.625C1169.03 971.495 1168.69 972.33 1168.07 972.945C1167.45 973.561 1166.62 973.906 1165.75 973.906H1143.25C1142.38 973.906 1141.55 973.561 1140.93 972.945C1140.31 972.33 1139.97 971.495 1139.97 970.625V966.875C1139.97 966.502 1140.12 966.144 1140.38 965.881C1140.64 965.617 1141 965.469 1141.38 965.469Z" fill-rule="evenodd" clip-rule="evenodd" fill="currentColor"></path><path d="M1152.13 942.031C1151.67 942.031 1151.22 942.205 1150.88 942.519C1150.53 942.834 1150.32 943.266 1150.28 943.73C1149.99 947.016 1149.94 950.318 1150.13 953.611C1149.66 953.636 1149.2 953.666 1148.74 953.699L1145.95 953.904C1145.7 953.922 1145.46 954.003 1145.26 954.141C1145.05 954.278 1144.89 954.466 1144.78 954.686C1144.67 954.907 1144.61 955.152 1144.63 955.399C1144.64 955.645 1144.72 955.884 1144.85 956.092C1146.84 959.207 1149.41 961.916 1152.41 964.076L1153.53 964.88C1153.81 965.083 1154.15 965.192 1154.5 965.192C1154.85 965.192 1155.19 965.083 1155.47 964.88L1156.59 964.076C1159.59 961.916 1162.16 959.207 1164.15 956.092C1164.28 955.884 1164.36 955.645 1164.37 955.399C1164.39 955.152 1164.33 954.907 1164.22 954.686C1164.11 954.466 1163.95 954.278 1163.74 954.141C1163.54 954.003 1163.3 953.922 1163.05 953.904L1160.26 953.699C1159.8 953.666 1159.33 953.637 1158.87 953.611C1159.06 950.318 1159.01 947.016 1158.72 943.73C1158.68 943.266 1158.47 942.833 1158.12 942.519C1157.78 942.204 1157.33 942.03 1156.87 942.031H1152.13Z" fill="currentColor"></path></svg> Export</a>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script src="/vendor/qr-scanner/qr-scanner.legacy.min.js"></script>
<script>
(function () {
    const scanUrl = @json($scanUrl);
    const csrfToken = @json($csrfToken);
    const video = document.getElementById('qr-video');
    const cameraStage = document.getElementById('camera-stage');
    const btnStart = document.getElementById('btn-start');
    const btnStop = document.getElementById('btn-stop');
    const alertBox = document.getElementById('scan-alert');
    const fallbackBox = document.getElementById('camera-fallback');
    const fallbackMessage = document.getElementById('camera-fallback-message');

    let scanner = null;
    let processing = false;
    let lastCode = '';
    let lastScanAt = 0;

    function showAlert(type, message) {
        alertBox.className = 'scan-alert scan-alert-' + type;
        alertBox.textContent = message;
        alertBox.classList.remove('d-none');
    }

    function showFallback(message) {
        fallbackMessage.textContent = message;
        fallbackBox.classList.remove('d-none');
        cameraStage.classList.remove('is-active');
        btnStop.classList.add('d-none');
        btnStart.setAttribute('aria-label', 'Coba nyalakan kamera lagi untuk memindai QR Code santri');
    }

    function renumber(tableBodyId) {
        const rows = document.querySelectorAll('#' + tableBodyId + ' tr[data-santri-id]');
        rows.forEach(function (row, index) {
            const nomor = row.querySelector('.nomor');
            if (nomor) {
                nomor.textContent = index + 1;
            }
        });
    }

    function removeEmptyRow(tableBodyId) {
        const empty = document.querySelector('#' + tableBodyId + ' .empty-row');
        if (empty) {
            empty.remove();
        }
    }

    function markHadir(santri) {
        if (!santri || !santri.id) {
            return;
        }

        const rowBelum = document.querySelector('#table-tidak-hadir-body tr[data-santri-id="' + santri.id + '"]');
        if (rowBelum) {
            rowBelum.remove();
        }

        if (document.querySelector('#table-hadir-body tr[data-santri-id="' + santri.id + '"]')) {
            return;
        }

        removeEmptyRow('table-hadir-body');

        const row = document.createElement('tr');
        row.dataset.santriId = santri.id;

        const nomor = document.createElement('td');
        nomor.className = 'col-no nomor';

        const nama = document.createElement('td');
        nama.className = 'col-nama';
        nama.textContent = santri.nama || '-';

        const status = document.createElement('td');
        status.className = 'col-status';
        const badge = document.createElement('span');
        badge.className = 'status-pill status-hadir';
        badge.innerHTML = '<i class="fa-solid fa-check"></i> Hadir';
        status.appendChild(badge);

        row.appendChild(nomor);
        row.appendChild(nama);
        row.appendChild(status);
        document.getElementById('table-hadir-body').appendChild(row);

        renumber('table-hadir-body');
        renumber('table-tidak-hadir-body');

        if (!document.querySelector('#table-tidak-hadir-body tr[data-santri-id]')) {
            const body = document.getElementById('table-tidak-hadir-body');
            const empty = document.createElement('tr');
            empty.className = 'empty-row';
            const cell = document.createElement('td');
            cell.colSpan = 3;
            cell.className = 'empty-cell';
            cell.textContent = 'Semua santri sudah hadir.';
            empty.appendChild(cell);
            body.appendChild(empty);
        }
    }

    async function submitScan(qr) {
        try {
            const response = await fetch(scanUrl, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ qr: qr })
            });

            const text = await response.text();
            let data = null;

            try {
                data = JSON.parse(text);
            } catch (error) {
                data = null;
            }

            if (!data) {
                showAlert('danger', 'Sesi berakhir atau respons server tidak valid. Muat ulang halaman.');
                return;
            }

            if (data.status === 'success') {
                showAlert('success', data.message || 'Absensi berhasil.');
                markHadir(data.santri);
            } else if (data.status === 'info') {
                showAlert('warning', data.message || 'Santri sudah absen.');
            } else {
                showAlert('danger', data.message || 'Absensi gagal.');
            }
        } catch (error) {
            showAlert('danger', 'Tidak dapat menghubungi server. Periksa koneksi lalu coba lagi.');
        } finally {
            setTimeout(function () {
                processing = false;
            }, 800);
        }
    }

    function onScan(result) {
        const code = typeof result === 'string' ? result : (result && result.data ? result.data : '');
        if (!code || processing) {
            return;
        }

        const now = Date.now();
        if (code === lastCode && (now - lastScanAt) < 3000) {
            return;
        }

        lastCode = code;
        lastScanAt = now;
        processing = true;
        submitScan(code);
    }

    function handleCameraError(error) {
        const name = error && error.name ? error.name : '';
        let message = 'Kamera tidak dapat diakses. Gunakan Absensi Manual.';

        if (name === 'NotAllowedError' || name === 'PermissionDeniedError') {
            message = 'Akses kamera ditolak. Izinkan kamera di pengaturan browser, atau gunakan Absensi Manual.';
        } else if (name === 'NotFoundError' || name === 'DevicesNotFoundError') {
            message = 'Kamera tidak ditemukan. Gunakan Absensi Manual.';
        } else if (name === 'NotReadableError' || name === 'TrackStartError') {
            message = 'Kamera sedang dipakai aplikasi lain. Tutup aplikasi tersebut atau gunakan Absensi Manual.';
        } else if (name === 'SecurityError') {
            message = 'Kamera hanya dapat dipakai melalui HTTPS. Buka halaman ini lewat HTTPS atau gunakan Absensi Manual.';
        }

        showFallback(message);
    }

    async function startCamera() {
        if (cameraStage.classList.contains('is-active')) {
            return;
        }

        if (!window.isSecureContext || !navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            showFallback('Kamera hanya dapat dipakai melalui HTTPS. Buka halaman ini lewat HTTPS atau gunakan Absensi Manual.');
            return;
        }

        if (typeof QrScanner === 'undefined') {
            showFallback('Library scanner tidak termuat. Muat ulang halaman atau gunakan Absensi Manual.');
            return;
        }

        fallbackBox.classList.add('d-none');

        try {
            if (!scanner) {
                scanner = new QrScanner(video, onScan, {
                    preferredCamera: 'environment',
                    maxScansPerSecond: 10,
                    returnDetailedScanResult: true
                });
            }

            await scanner.start();
            cameraStage.classList.add('is-active');
            btnStop.classList.remove('d-none');
            btnStart.setAttribute('aria-label', 'Kamera aktif. Arahkan ke QR Code santri.');
            showAlert('info', 'Kamera aktif. Arahkan ke QR Code santri.');
        } catch (error) {
            handleCameraError(error);
        }
    }

    function stopCamera() {
        if (scanner) {
            scanner.stop();
        }
        cameraStage.classList.remove('is-active');
        btnStop.classList.add('d-none');
        btnStart.setAttribute('aria-label', 'Mulai kamera untuk memindai QR Code santri');
        showAlert('info', 'Kamera dihentikan.');
    }

    btnStart.addEventListener('click', startCamera);
    btnStart.addEventListener('keydown', function (event) {
        if (event.key === 'Enter' || event.key === ' ' || event.key === 'Spacebar') {
            event.preventDefault();
            startCamera();
        }
    });
    btnStop.addEventListener('click', stopCamera);

    const formSimpan = document.getElementById('form-simpan-absensi');
    if (formSimpan) {
        formSimpan.addEventListener('submit', function (event) {
            const belumAbsen = document.querySelectorAll(
                '#table-tidak-hadir-body tr[data-santri-id] .status-belum'
            ).length;

            const pesan = belumAbsen > 0
                ? 'Ada ' + belumAbsen + ' santri yang belum absen. Simpan dan tandai mereka sebagai Alfa?'
                : 'Semua santri sudah tercatat. Tidak ada data yang perlu ditambahkan. Tetap simpan?';

            if (!window.confirm(pesan)) {
                event.preventDefault();
            }
        });
    }

    window.addEventListener('pagehide', function () {
        if (scanner) {
            scanner.destroy();
        }
    });
})();
</script>
@endpush
