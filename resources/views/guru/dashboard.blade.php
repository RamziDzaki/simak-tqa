@extends('layouts.guru')

@section('content')
<style>
    /* ==================== Desktop - 19 Dashboard Guru ==================== */
    .dashboard-guru-page { --u:var(--u-figma); width:calc(1011 * var(--u)); margin:calc(8 * var(--u)) 0 0 calc(-26 * var(--u)); color:#182433; }
    .dashboard-guru-page *, .dashboard-guru-page *::before, .dashboard-guru-page *::after { box-sizing:border-box; }
    .dashboard-guru-page h2, .dashboard-guru-page h3, .dashboard-guru-page h4, .dashboard-guru-page h5, .dashboard-guru-page p { margin:0; }
    .dashboard-guru-page svg { display:block; flex:none; }
    .dashboard-guru-page .dash-header { display:flex; gap:calc(18 * var(--u)); height:calc(111 * var(--u)); margin-left:calc(7 * var(--u)); }
    .dashboard-guru-page .icon-box, .dashboard-guru-page .stat-icon { display:flex; flex:none; align-items:center; justify-content:center; width:calc(83 * var(--u)); height:calc(83 * var(--u)); border-radius:50%; background:#e5f4f1; color:#0c6b53; }
    .dashboard-guru-page .dash-header h2 { margin-top:calc(9 * var(--u)); font-size:calc(32 * var(--u)); font-weight:700; line-height:1.15; }
    .dashboard-guru-page .dash-header p { font-size:calc(20 * var(--u)); font-weight:600; line-height:1.4; }
    .dashboard-guru-page .stats-grid { display:grid; grid-template-columns:repeat(3,calc(313 * var(--u))); gap:calc(20 * var(--u)); margin-left:calc(9 * var(--u)); }
    .dashboard-guru-page .stat-card { display:flex; align-items:center; height:calc(151 * var(--u)); padding-left:calc(10 * var(--u)); border-radius:calc(10 * var(--u)); background:#fff; box-shadow:0 calc(4 * var(--u)) calc(4 * var(--u)) rgba(97,181,92,.5); }
    .dashboard-guru-page .stat-card:nth-child(n+2) .stat-icon { margin-left:calc(10 * var(--u)); }
    .dashboard-guru-page .stat-card:nth-child(3) .stat-icon { margin-left:calc(22 * var(--u)); margin-top:calc(-8 * var(--u)); }
    .dashboard-guru-page .stat-content { flex:1; min-width:0; text-align:center; }
    .dashboard-guru-page .stat-card h5 { font-size:calc(18 * var(--u)); font-weight:600; line-height:calc(27 * var(--u)); }
    .dashboard-guru-page .stat-card h3 { margin-top:calc(10 * var(--u)); font-size:calc(32 * var(--u)); font-weight:700; line-height:1.1; }
    .dashboard-guru-page .table-card { min-height:calc(501 * var(--u)); margin-top:calc(63 * var(--u)); padding-bottom:calc(26 * var(--u)); overflow:hidden; border-radius:calc(10 * var(--u)); background:#fff; box-shadow:0 calc(4 * var(--u)) calc(4 * var(--u)) rgba(97,181,92,.5); }
    .dashboard-guru-page .header-table { display:flex; align-items:center; justify-content:space-between; height:calc(80 * var(--u)); padding:calc(6 * var(--u)) calc(24 * var(--u)) 0 calc(29 * var(--u)); border-bottom:calc(2 * var(--u)) solid #e9edf0; }
    .dashboard-guru-page .header-table h4 { font-size:calc(25 * var(--u)); font-weight:700; }
    .dashboard-guru-page .header-table .date { margin-top:calc(-9 * var(--u)); font-size:calc(20 * var(--u)); font-weight:600; white-space:nowrap; }
    .dashboard-guru-page .table-scroll { overflow-x:auto; }
    .dashboard-guru-page .schedule-table { width:100%; margin:0; border-collapse:collapse; table-layout:fixed; }
    .dashboard-guru-page .schedule-table th { height:calc(79 * var(--u)); padding:0 0 calc(10 * var(--u)); border:0; border-bottom:calc(2 * var(--u)) solid #e9edf0; background:#f1f7f5; color:#0c6b53; font-size:calc(19 * var(--u)); font-weight:700; text-align:center; white-space:nowrap; }
    .dashboard-guru-page .schedule-table td { height:calc(79 * var(--u)); padding:0 calc(4 * var(--u)); border:0; border-bottom:calc(2 * var(--u)) solid #e9edf0; font-size:calc(18 * var(--u)); font-weight:600; text-align:center; vertical-align:middle; overflow-wrap:anywhere; }
    .dashboard-guru-page .schedule-table th:nth-child(1) { width:calc(102 * var(--u)); }
    .dashboard-guru-page .schedule-table th:nth-child(2) { width:calc(130 * var(--u)); }
    .dashboard-guru-page .schedule-table th:nth-child(3) { width:calc(180 * var(--u)); padding-left:calc(43 * var(--u)); text-align:left; }
    .dashboard-guru-page .schedule-table th:nth-child(4) { width:calc(195 * var(--u)); }
    .dashboard-guru-page .schedule-table th:nth-child(5) { width:calc(169 * var(--u)); }
    .dashboard-guru-page .schedule-table th:nth-child(6) { width:calc(235 * var(--u)); padding-right:calc(36 * var(--u)); }
    .dashboard-guru-page .schedule-table td:nth-child(3) { padding-left:calc(30 * var(--u)); text-align:left; }
    .dashboard-guru-page .schedule-table td:nth-child(6) { padding:0; }
    .dashboard-guru-page .room-cell { display:flex; flex-direction:column; align-items:center; line-height:calc(19 * var(--u)); font-size:calc(16 * var(--u)); margin-top:calc(-6 * var(--u)); }
    .dashboard-guru-page .room-detail { font-size:calc(13 * var(--u)); font-style:italic; }
    .dashboard-guru-page .schedule-status { display:flex; align-items:center; justify-content:center; width:calc(221 * var(--u)); height:calc(58 * var(--u)); margin-top:calc(-4 * var(--u)); border-radius:calc(5 * var(--u)); font-size:calc(18 * var(--u)); font-weight:600; }
    .dashboard-guru-page .badge-running { background:#ecfff2; color:#0c6b53; }
    .dashboard-guru-page .badge-pending { background:#fee2e2; color:#ea4335; }
    .dashboard-guru-page .badge-finished { background:#eef1f4; color:#465362; }
    .dashboard-guru-page .schedule-table td.empty-schedule { padding:calc(24 * var(--u)); color:#666; text-align:center; }
    @media (max-width:1023.98px) {
        .dashboard-guru-page { --u:.8px; width:100%; margin:0; }
        .dashboard-guru-page .dash-header { height:auto; margin:0 0 16px; }
        .dashboard-guru-page .stats-grid { grid-template-columns:1fr; gap:12px; margin:0; }
        .dashboard-guru-page .table-card { min-height:0; margin-top:20px; }
        .dashboard-guru-page .header-table { flex-wrap:wrap; height:auto; padding:12px; }
        .dashboard-guru-page .schedule-table { min-width:720px; }
    }
</style>

<div class="dashboard-guru-page">
    <!-- Header -->
    <div class="dash-header">
        <div class="icon-box">
            <svg viewBox="416.13 153.13 42.75 42.75" fill="none" aria-hidden="true" style="width:calc(43 * var(--u));height:calc(43 * var(--u))"><path d="M456.5 153.125H442.25C440.938 153.125 439.875 154.188 439.875 155.5V174.5C439.875 175.812 440.938 176.875 442.25 176.875H456.5C457.812 176.875 458.875 175.812 458.875 174.5V155.5C458.875 154.188 457.812 153.125 456.5 153.125Z" fill="#0C6B53"/><path d="M432.75 153.125H418.5C417.188 153.125 416.125 154.188 416.125 155.5V165C416.125 166.312 417.188 167.375 418.5 167.375H432.75C434.062 167.375 435.125 166.312 435.125 165V155.5C435.125 154.188 434.062 153.125 432.75 153.125Z" fill="#0C6B53"/><path d="M456.5 181.625H442.25C440.938 181.625 439.875 182.688 439.875 184V193.5C439.875 194.812 440.938 195.875 442.25 195.875H456.5C457.812 195.875 458.875 194.812 458.875 193.5V184C458.875 182.688 457.812 181.625 456.5 181.625Z" fill="#0C6B53"/><path d="M432.75 172.125H418.5C417.188 172.125 416.125 173.188 416.125 174.5V193.5C416.125 194.812 417.188 195.875 418.5 195.875H432.75C434.062 195.875 435.125 194.812 435.125 193.5V174.5C435.125 173.188 434.062 172.125 432.75 172.125Z" fill="#0C6B53"/><path d="M456.5 153.125H442.25C440.938 153.125 439.875 154.188 439.875 155.5V174.5C439.875 175.812 440.938 176.875 442.25 176.875H456.5C457.812 176.875 458.875 175.812 458.875 174.5V155.5C458.875 154.188 457.812 153.125 456.5 153.125Z" fill="#0C6B53"/><path d="M432.75 153.125H418.5C417.188 153.125 416.125 154.188 416.125 155.5V165C416.125 166.312 417.188 167.375 418.5 167.375H432.75C434.062 167.375 435.125 166.312 435.125 165V155.5C435.125 154.188 434.062 153.125 432.75 153.125Z" fill="#0C6B53"/><path d="M456.5 181.625H442.25C440.938 181.625 439.875 182.688 439.875 184V193.5C439.875 194.812 440.938 195.875 442.25 195.875H456.5C457.812 195.875 458.875 194.812 458.875 193.5V184C458.875 182.688 457.812 181.625 456.5 181.625Z" fill="#0C6B53"/><path d="M432.75 172.125H418.5C417.188 172.125 416.125 173.188 416.125 174.5V193.5C416.125 194.812 417.188 195.875 418.5 195.875H432.75C434.062 195.875 435.125 194.812 435.125 193.5V174.5C435.125 173.188 434.062 172.125 432.75 172.125Z" fill="#0C6B53"/></svg>
        </div>
        <div>
            <h2>Dashboard Guru</h2>
            <p>Selamat datang, Guru...</p>
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="stats-grid">
        <!-- Card 1: Jadwal Hari Ini -->
        <div class="stat-card">
            <div class="stat-icon">
                <svg viewBox="424.63 299.99 42.45 45.04" fill="none" aria-hidden="true" style="width:calc(42 * var(--u));height:calc(45 * var(--u))"><path opacity="0.2" d="M457.866 344.282C462.537 344.282 466.324 340.495 466.324 335.824C466.324 331.153 462.537 327.367 457.866 327.367C453.195 327.367 449.409 331.153 449.409 335.824C449.409 340.495 453.195 344.282 457.866 344.282Z" fill="#0C6B53"/><path opacity="0.2" d="M425.375 313.278L425.396 312.513C425.48 310.375 426.367 308.348 427.879 306.836C429.392 305.323 431.419 304.436 433.556 304.353H455.401C456.527 304.393 457.634 304.658 458.656 305.13C459.679 305.602 460.598 306.273 461.359 307.103C462.12 307.934 462.709 308.907 463.091 309.967C463.472 311.027 463.64 312.152 463.583 313.278V313.469C463.562 314.003 463.34 314.51 462.962 314.888C462.584 315.266 462.077 315.488 461.542 315.509H427.415C426.884 315.483 426.383 315.259 426.009 314.881C425.636 314.503 425.417 314 425.396 313.469L425.375 313.278Z" fill="#0C6B53"/><path d="M466.324 335.824C466.324 340.495 462.537 344.282 457.866 344.282C453.195 344.282 449.409 340.495 449.409 335.824C449.409 331.153 453.195 327.367 457.866 327.367C462.537 327.367 466.324 331.153 466.324 335.824Z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="#0C6B53"/><path d="M457.696 332.934V334.974C457.696 335.548 457.696 335.824 457.824 336.036C457.951 336.291 458.185 336.461 458.652 336.759L460.055 337.694M463.625 322.181V321.31C463.604 313.32 463.582 309.325 461.096 306.839C458.61 304.353 454.615 304.353 446.625 304.353H442.375C434.385 304.353 430.369 304.353 427.882 306.839C425.396 309.325 425.375 313.363 425.375 321.353V325.539C425.375 333.55 425.375 337.566 427.861 340.053C430.348 342.539 434.364 342.539 442.375 342.539H443.82M435.32 300.74V307.965M453.765 300.74V307.965M462.69 315.488H427.139" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="#0C6B53"/></svg>
            </div>
            <div class="stat-content">
                <h5>Jadwal Hari ini</h5>
                <h3>{{ $jadwalHariIni->count() }}</h3>
            </div>
        </div>

        <!-- Card 2: Total Mata Pelajaran -->
        <div class="stat-card">
            <div class="stat-icon">
                <svg viewBox="772 312 42 36" fill="none" aria-hidden="true" style="width:calc(42 * var(--u));height:calc(36 * var(--u))"><path d="M812 312H772V320H812V312ZM780 318H776V314H780V318ZM809.2 333.6C808.818 333.113 808.333 332.717 807.78 332.44C807.226 332.164 806.619 332.013 806 332H791.996C791.467 332.001 790.96 332.212 790.586 332.586C790.212 332.96 790.001 333.467 790 333.996V346.004C790.001 346.533 790.212 347.04 790.586 347.414C790.96 347.788 791.467 347.999 791.996 348H806C806.626 348.031 807.25 347.901 807.81 347.62C808.371 347.34 808.85 346.92 809.2 346.4L814 340L809.2 333.6ZM791.996 328H806C807.139 328.019 808.261 328.276 809.294 328.755C810.328 329.234 811.249 329.924 812 330.78V324H772V332H786.368C786.777 330.833 787.538 329.822 788.546 329.106C789.554 328.389 790.759 328.003 791.996 328ZM776 330V326H780V330H776ZM786 336H772V344H786V336ZM776 342V338H780V342H776Z" fill="#0C6B53"/></svg>
            </div>
            <div class="stat-content">
                <h5>Total Mata Pelajaran</h5>
                <h3>{{ $totalMapel }}</h3>
            </div>
        </div>

        <!-- Card 3: Jadwal yang sudah selesai -->
        <div class="stat-card">
            <div class="stat-icon">
                <svg viewBox="1112 297 50.28 51.95" fill="none" aria-hidden="true" style="width:calc(50 * var(--u));height:calc(52 * var(--u))"><path opacity="0.2" d="M1114 313.205V312.315C1114.1 309.902 1115.1 307.615 1116.81 305.91C1118.52 304.204 1120.81 303.204 1123.22 303.11H1148.01C1150.43 303.198 1152.72 304.195 1154.43 305.902C1156.15 307.608 1157.15 309.898 1157.26 312.315V313.445C1157.23 314.045 1156.97 314.612 1156.55 315.035C1156.12 315.458 1155.55 315.705 1154.95 315.728H1116.28C1115.68 315.699 1115.11 315.445 1114.69 315.018C1114.27 314.591 1114.02 314.021 1114 313.421V313.205Z" fill="#0C6B53"/><path d="M1141.36 340.893L1143.69 343.777C1145.42 345.892 1146.29 346.95 1147.44 346.95C1148.57 346.95 1149.43 345.892 1151.16 343.777L1160.28 332.505M1157.23 323.924V322.314C1157.23 313.253 1157.23 308.734 1154.42 305.898C1151.61 303.062 1147.08 303.086 1138.03 303.086H1133.2C1124.15 303.086 1119.62 303.086 1116.81 305.898C1114 308.734 1114 313.253 1114 322.314V327.145C1114 336.206 1114 340.749 1116.81 343.561C1119.62 346.373 1124.15 346.373 1133.2 346.373H1135.56M1125.26 299V307.172M1146.12 299V307.172M1156.22 315.752H1115.97" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" stroke="#0C6B53"/></svg>
            </div>
            <div class="stat-content">
                <h5>Jadwal yang sudah<br>selesai</h5>
                <h3>{{ $jadwalSelesai }}</h3>
            </div>
        </div>
    </div>

    <!-- Table Card -->
    <div class="table-card">
        <div class="header-table">
            <h4>Jadwal Hari ini</h4>
            <span class="date">{{ $hariIni }}, {{ \Carbon\Carbon::now()->locale('id')->isoFormat('D MMMM Y') }}</span>
        </div>
        <div class="table-scroll">
            <table class="schedule-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Waktu</th>
                        <th>Kelas</th>
                        <th>Ruangan</th>
                        <th>Mata Pelajaran</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jadwalHariIni as $index => $j)
                        @php
                            $mulai = \Carbon\Carbon::parse($j->waktu_mulai);
                            $selesai = \Carbon\Carbon::parse($j->waktu_selesai);
                            $sekarang = \Carbon\Carbon::now();
                            $statusJadwal = $sekarang->lt($mulai)
                                ? ['Belum', 'badge-pending']
                                : ($sekarang->lte($selesai)
                                    ? ['Berlangsung', 'badge-running']
                                    : ['Selesai', 'badge-finished']);
                            $roomParts = explode(' - ', (string) ($j->ruangan ?? 'R1 - Dalam Masjid'), 2);
                        @endphp
                        <tr>
                            <td><span class="schedule-cell">{{ $index + 1 }}</span></td>
                            <td><span class="schedule-cell">{{ $mulai->format('H.i') }} - {{ $selesai->format('H.i') }}</span></td>
                            <td><span class="schedule-cell">{{ mb_strtoupper($j->kelas) }}</span></td>
                            <td>
                                <div class="room-cell">
                                    <span class="room-name">{{ $roomParts[0] }}</span>
                                    @if (isset($roomParts[1]))
                                        <span class="room-detail">({{ $roomParts[1] }})</span>
                                    @endif
                                </div>
                            </td>
                            <td><span class="schedule-cell">{{ $j->mata_pelajaran }}</span></td>
                            <td><span class="schedule-status {{ $statusJadwal[1] }}">{{ $statusJadwal[0] }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-schedule">Tidak ada jadwal mengajar hari ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection