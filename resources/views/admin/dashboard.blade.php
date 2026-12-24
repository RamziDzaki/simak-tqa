@extends('layouts.app')

@section('content')
<style>
    .dashboard-admin-page { --u:var(--u-figma); width:calc(1011 * var(--u)); margin:calc(8 * var(--u)) 0 0 calc(-26 * var(--u)); color:#182433; }
    .dashboard-admin-page *, .dashboard-admin-page *::before, .dashboard-admin-page *::after { box-sizing:border-box; }
    .dashboard-admin-page svg { display:block; flex:none; }
    .dashboard-admin-page .dash-header { display:flex; align-items:center; gap:calc(19 * var(--u)); height:calc(83 * var(--u)); margin:0 0 calc(31 * var(--u)) calc(7 * var(--u)); }
    .dashboard-admin-page .dash-header .icon-box { display:flex; flex:none; align-items:center; justify-content:center; width:calc(82 * var(--u)); height:calc(82 * var(--u)); border-radius:50%; background:#e5f4f1; color:#0c6b53; }
    .dashboard-admin-page .dash-header .icon-box svg { width:calc(45 * var(--u)); height:calc(45 * var(--u)); }
    .dashboard-admin-page .dash-header h2 { margin:0; font-size:calc(32 * var(--u)); font-weight:700; line-height:1.3; }
    .dashboard-admin-page .dash-header p { margin:0; font-size:calc(20 * var(--u)); font-weight:600; line-height:1.35; }
    .dashboard-admin-page .stats-grid { display:grid; grid-template-columns:repeat(4,calc(243 * var(--u))); gap:calc(13 * var(--u)); margin-left:calc(9 * var(--u)); }
    .dashboard-admin-page .stat-card { display:flex; align-items:center; gap:calc(8 * var(--u)); height:calc(151 * var(--u)); padding:0 calc(12 * var(--u)) 0 calc(16 * var(--u)); border-radius:calc(10 * var(--u)); background:#fff; box-shadow:0 calc(4 * var(--u)) calc(4 * var(--u)) rgba(97,181,92,.5); }
    .dashboard-admin-page .stat-icon { display:flex; flex:none; align-items:center; justify-content:center; width:calc(83 * var(--u)); height:calc(83 * var(--u)); border-radius:50%; background:#e5f4f1; color:#0c6b53; }
    .dashboard-admin-page .stat-icon svg { width:calc(54 * var(--u)); height:calc(45 * var(--u)); }
    .dashboard-admin-page .stat-content { flex:1; min-width:0; text-align:center; }
    .dashboard-admin-page .stat-content h5 { margin:0; font-size:calc(18 * var(--u)); font-weight:600; line-height:calc(27 * var(--u)); }
    .dashboard-admin-page .stat-content h3 { margin:calc(6 * var(--u)) 0 0; font-size:calc(32 * var(--u)); font-weight:700; line-height:1.3; }
    .dashboard-admin-page .table-card { width:calc(1011 * var(--u)); min-height:calc(501 * var(--u)); margin-top:calc(60 * var(--u)); padding-bottom:calc(26 * var(--u)); overflow:hidden; border-radius:calc(10 * var(--u)); background:#fff; box-shadow:0 calc(4 * var(--u)) calc(4 * var(--u)) rgba(97,181,92,.5); }
    .dashboard-admin-page .header-table { display:flex; align-items:center; justify-content:space-between; height:calc(80 * var(--u)); padding:calc(8 * var(--u)) calc(39 * var(--u)) 0 calc(29 * var(--u)); }
    .dashboard-admin-page .header-table h4 { margin:0; font-size:calc(25 * var(--u)); font-weight:700; }
    .dashboard-admin-page .header-table a { display:flex; align-items:center; gap:calc(23 * var(--u)); color:#182433; font-size:calc(17 * var(--u)); font-weight:600; text-decoration:none; }
    .dashboard-admin-page .header-table a svg { width:calc(21 * var(--u)); height:calc(12 * var(--u)); color:#465362; transform:none; }
    .dashboard-admin-page .table-scroll { overflow-x:auto; }
    .dashboard-admin-page .schedule-table { width:100%; margin:0; border-collapse:collapse; table-layout:fixed; }
    .dashboard-admin-page .schedule-table th { height:calc(80 * var(--u)); padding:0; border-top:calc(2 * var(--u)) solid #e9edf0; border-bottom:calc(2 * var(--u)) solid #e9edf0; background:#f1f7f5; color:#0c6b53; font-size:calc(19 * var(--u)); font-weight:700; text-align:center; white-space:nowrap; }
    .dashboard-admin-page .schedule-table td { height:calc(79 * var(--u)); padding:0 calc(4 * var(--u)); border-bottom:calc(2 * var(--u)) solid #e9edf0; overflow:hidden; font-size:calc(18 * var(--u)); font-weight:600; text-align:center; text-overflow:ellipsis; white-space:nowrap; vertical-align:middle; }
    .dashboard-admin-page .schedule-table th:nth-child(1), .dashboard-admin-page .schedule-table td:nth-child(1) { width:calc(190 * var(--u)); padding-left:calc(29 * var(--u)); text-align:left; }
    .dashboard-admin-page .schedule-table th:nth-child(1) { padding-left:calc(37 * var(--u)); }
    .dashboard-admin-page .schedule-table th:nth-child(2), .dashboard-admin-page .schedule-table td:nth-child(2) { width:calc(172 * var(--u)); padding-left:calc(18 * var(--u)); text-align:left; }
    .dashboard-admin-page .schedule-table th:nth-child(2) { padding-left:calc(48 * var(--u)); }
    .dashboard-admin-page .schedule-table td:nth-child(2) { text-transform:uppercase; }
    .dashboard-admin-page .schedule-table th:nth-child(3), .dashboard-admin-page .schedule-table td:nth-child(3) { width:calc(190 * var(--u)); }
    .dashboard-admin-page .schedule-table th:nth-child(4), .dashboard-admin-page .schedule-table td:nth-child(4) { width:calc(190 * var(--u)); }
    .dashboard-admin-page .schedule-table th:nth-child(5), .dashboard-admin-page .schedule-table td:nth-child(5) { width:calc(269 * var(--u)); padding:0; }
    .dashboard-admin-page .schedule-table td:nth-child(5) { padding-left:calc(20 * var(--u)); }
    .dashboard-admin-page .schedule-table td.empty-cell { width:auto; padding:calc(24 * var(--u)); color:#6b7280; text-align:center; text-transform:none; }
    .dashboard-admin-page .schedule-status { display:inline-flex; align-items:center; justify-content:center; width:calc(221 * var(--u)); height:calc(58 * var(--u)); border-radius:calc(5 * var(--u)); font-size:calc(18 * var(--u)); font-weight:600; vertical-align:middle; }
    .dashboard-admin-page .badge-berlangsung { background:#e6f8ec; color:#096147; }
    .dashboard-admin-page .badge-akandatang { background:#fef3c7; color:#fbbc05; }
    .dashboard-admin-page .badge-selesai { background:#eef1f4; color:#465362; }
    @media (max-width:1023.98px) {
        .dashboard-admin-page { --u:.85px; width:100%; margin:0; }
        .dashboard-admin-page .dash-header { height:auto; margin:0 0 20px; }
        .dashboard-admin-page .stats-grid { grid-template-columns:repeat(2,minmax(0,1fr)); margin:0; }
        .dashboard-admin-page .table-card { width:100%; min-height:0; margin-top:20px; }
        .dashboard-admin-page .schedule-table { min-width:760px; }
    }
</style>

<div class="dashboard-admin-page">
    <div class="dash-header">
        <div class="icon-box"><svg viewBox="415.1 152.1 44.8 44.8" fill="none" aria-hidden="true"><path d="M456.5 153.125H442.25C440.938 153.125 439.875 154.188 439.875 155.5V174.5C439.875 175.812 440.938 176.875 442.25 176.875H456.5C457.812 176.875 458.875 175.812 458.875 174.5V155.5C458.875 154.188 457.812 153.125 456.5 153.125Z" fill="currentColor"/><path d="M432.75 153.125H418.5C417.188 153.125 416.125 154.188 416.125 155.5V165C416.125 166.312 417.188 167.375 418.5 167.375H432.75C434.062 167.375 435.125 166.312 435.125 165V155.5C435.125 154.188 434.062 153.125 432.75 153.125Z" fill="currentColor"/><path d="M456.5 181.625H442.25C440.938 181.625 439.875 182.688 439.875 184V193.5C439.875 194.812 440.938 195.875 442.25 195.875H456.5C457.812 195.875 458.875 194.812 458.875 193.5V184C458.875 182.688 457.812 181.625 456.5 181.625Z" fill="currentColor"/><path d="M432.75 172.125H418.5C417.188 172.125 416.125 173.188 416.125 174.5V193.5C416.125 194.812 417.188 195.875 418.5 195.875H432.75C434.062 195.875 435.125 194.812 435.125 193.5V174.5C435.125 173.188 434.062 172.125 432.75 172.125Z" fill="currentColor"/></svg></div>
        <div>
            <h2>Dashboard Admin</h2>
            <p>Selamat datang, Admin...</p>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon"><svg viewBox="427.0 300.5 55.5 45.9" fill="none" aria-hidden="true"><path d="M441.76 301.487C444.786 301.487 447.246 303.947 447.246 306.974C447.246 310 444.786 312.46 441.76 312.46C438.733 312.46 436.273 310 436.273 306.974C436.273 303.947 438.733 301.487 441.76 301.487ZM435.587 342.637V335.779H434.061C433.127 335.779 432.466 334.862 432.758 333.97L435.433 325.963L432.972 329.203C432.055 330.412 430.332 330.644 429.132 329.735C427.931 328.826 427.683 327.094 428.6 325.894L433.65 319.233C435.57 316.695 438.579 315.204 441.76 315.204C444.94 315.204 447.949 316.695 449.87 319.233L454.919 325.894C455.837 327.103 455.597 328.826 454.388 329.735C453.179 330.644 451.456 330.412 450.547 329.203L448.087 325.963L450.753 333.97C451.053 334.862 450.384 335.779 449.45 335.779H447.924V342.637C447.924 344.155 446.698 345.381 445.18 345.381C443.663 345.381 442.437 344.155 442.437 342.637V335.779H441.065V342.637C441.065 344.155 439.839 345.381 438.322 345.381C436.804 345.381 435.578 344.155 435.578 342.637H435.587ZM469.193 301.487C472.22 301.487 474.68 303.947 474.68 306.974C474.68 310 472.22 312.46 469.193 312.46C466.167 312.46 463.707 310 463.707 306.974C463.707 303.947 466.167 301.487 469.193 301.487ZM468.508 334.407V342.637C468.508 344.155 467.282 345.381 465.764 345.381C464.247 345.381 463.021 344.155 463.021 342.637V327.249L461.915 329.006C461.109 330.292 459.412 330.669 458.134 329.864C456.857 329.058 456.471 327.36 457.277 326.083L461.709 319.044C463.218 316.652 465.85 315.195 468.67 315.195H469.725C472.554 315.195 475.186 316.644 476.686 319.044L481.118 326.091C481.924 327.377 481.539 329.066 480.261 329.872C478.984 330.678 477.286 330.292 476.48 329.015L475.375 327.257V342.646C475.375 344.163 474.149 345.389 472.631 345.389C471.114 345.389 469.888 344.163 469.888 342.646V334.416H468.516L468.508 334.407Z" fill="currentColor"/></svg></div>
            <div class="stat-content"><h5>Total Santri</h5><h3>{{ $totalSantri }}</h3></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><svg viewBox="689.0 303.0 49.0 40.0" fill="none" aria-hidden="true"><path d="M705.275 330.125C705.1 330.125 704.924 330.151 704.757 330.206C703.805 330.518 702.804 330.719 701.75 330.719C700.696 330.719 699.695 330.518 698.743 330.206C698.575 330.151 698.401 330.125 698.225 330.125C693.668 330.125 689.976 333.872 690 338.484C690.01 340.432 691.596 342 693.525 342H709.975C711.904 342 713.49 340.432 713.5 338.484C713.524 333.872 709.833 330.125 705.275 330.125ZM701.75 327.75C705.644 327.75 708.8 324.56 708.8 320.625C708.8 316.69 705.644 313.5 701.75 313.5C697.856 313.5 694.7 316.69 694.7 320.625C694.7 324.56 697.856 327.75 701.75 327.75ZM733.475 304H705.275C703.331 304 701.75 305.651 701.75 307.681V311.125C703.47 311.125 705.062 311.628 706.45 312.446V308.75H732.3V330.125H727.6V325.375H718.2V330.125H712.601C714.004 331.364 715.033 332.999 715.516 334.875H733.475C735.419 334.875 737 333.224 737 331.194V307.681C737 305.651 735.419 304 733.475 304Z" fill="currentColor"/></svg></div>
            <div class="stat-content"><h5>Total Guru</h5><h3>{{ $totalGuru }}</h3></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><svg viewBox="957.0 301.0 41.0 44.0" fill="none" aria-hidden="true"><path d="M974.083 302.02L996.02 306.22C996.296 306.268 996.545 306.397 996.723 306.584C996.902 306.772 997 307.007 997 307.25V338.75C997 338.993 996.902 339.228 996.723 339.416C996.545 339.603 996.296 339.732 996.02 339.78L974.083 343.98C973.906 344.01 973.723 344.006 973.549 343.969C973.374 343.931 973.211 343.861 973.071 343.762C972.932 343.664 972.82 343.54 972.742 343.4C972.665 343.259 972.625 343.106 972.625 342.951V303.049C972.625 302.894 972.665 302.741 972.742 302.6C972.82 302.46 972.932 302.336 973.071 302.238C973.211 302.139 973.374 302.069 973.549 302.031C973.723 301.994 973.906 301.99 974.083 302.02ZM970.188 306.199V339.801H959.828C959.386 339.8 958.96 339.663 958.627 339.412C958.294 339.162 958.077 338.817 958.017 338.44L958 338.225V307.775C958 307.394 958.16 307.026 958.45 306.739C958.741 306.453 959.142 306.266 959.579 306.214L959.828 306.199H970.188ZM979.938 320.9C979.291 320.9 978.671 321.121 978.214 321.515C977.757 321.909 977.5 322.443 977.5 323C977.5 323.557 977.757 324.091 978.214 324.485C978.671 324.879 979.291 325.1 979.938 325.1C980.584 325.1 981.204 324.879 981.661 324.485C982.118 324.091 982.375 323.557 982.375 323C982.375 322.443 982.118 321.909 981.661 321.515C981.204 321.121 980.584 320.9 979.938 320.9Z" fill="currentColor"/></svg></div>
            <div class="stat-content"><h5>Total Kelas</h5><h3>{{ $totalKelas }}</h3></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><svg viewBox="1213.0 309.0 44.0 38.0" fill="none" aria-hidden="true"><path d="M1254 310H1214V318H1254V310ZM1222 316H1218V312H1222V316ZM1251.2 331.6C1250.82 331.113 1250.33 330.717 1249.78 330.44C1249.23 330.164 1248.62 330.013 1248 330H1234C1233.47 330.001 1232.96 330.212 1232.59 330.586C1232.21 330.96 1232 331.467 1232 331.996V344.004C1232 344.533 1232.21 345.04 1232.59 345.414C1232.96 345.788 1233.47 345.999 1234 346H1248C1248.63 346.031 1249.25 345.901 1249.81 345.62C1250.37 345.34 1250.85 344.92 1251.2 344.4L1256 338L1251.2 331.6ZM1234 326H1248C1249.14 326.019 1250.26 326.276 1251.29 326.755C1252.33 327.234 1253.25 327.924 1254 328.78V322H1214V330H1228.37C1228.78 328.833 1229.54 327.822 1230.55 327.106C1231.55 326.389 1232.76 326.003 1234 326ZM1218 328V324H1222V328H1218ZM1228 334H1214V342H1228V334ZM1218 340V336H1222V340H1218Z" fill="currentColor"/></svg></div>
            <div class="stat-content"><h5>Mata<br>pelajaran</h5><h3>{{ $totalMapel }}</h3></div>
        </div>
    </div>

    <div class="table-card">
        <div class="header-table">
            <h4>Jadwal Hari ini</h4>
            <a href="{{ url('/admin/jadwal') }}">Lihat Semua <svg viewBox="1341.0 493.5 20.9 12.1" fill="none" aria-hidden="true"><path d="M1359.4 494.474L1360.95 495.977L1352.53 504.164C1352.39 504.296 1352.23 504.4 1352.05 504.472C1351.88 504.543 1351.69 504.58 1351.49 504.58C1351.3 504.58 1351.11 504.543 1350.94 504.472C1350.76 504.4 1350.6 504.296 1350.46 504.164L1342.04 495.977L1343.58 494.475L1351.49 502.159L1359.4 494.474Z" fill="currentColor"/></svg></a>
        </div>
        <div class="table-scroll">
            <table class="schedule-table">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Kelas</th>
                        <th>Mata Pelajaran</th>
                        <th>Guru</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($jadwalHariIni as $jadwal)
                        <tr>
                            @php
                                $mulai = \Carbon\Carbon::parse($jadwal->waktu_mulai);
                                $selesai = \Carbon\Carbon::parse($jadwal->waktu_selesai);
                                $sekarang = \Carbon\Carbon::now();
                                $statusJadwal = $sekarang->lt($mulai)
                                    ? ['Akan Datang', 'badge-akandatang']
                                    : ($sekarang->lte($selesai)
                                        ? ['Berlangsung', 'badge-berlangsung']
                                        : ['Selesai', 'badge-selesai']);
                            @endphp
                            <td><span class="schedule-cell">{{ $mulai->format('H.i') }} - {{ $selesai->format('H.i') }}</span></td>
                            <td><span class="schedule-cell">{{ $jadwal->kelas }}</span></td>
                            <td><span class="schedule-cell">{{ $jadwal->mata_pelajaran }}</span></td>
                            <td><span class="schedule-cell">{{ $jadwal->guru }}</span></td>
                            <td><span class="schedule-status {{ $statusJadwal[1] }}">{{ $statusJadwal[0] }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-cell">Belum ada jadwal untuk hari ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection