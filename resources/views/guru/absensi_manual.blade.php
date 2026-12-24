@extends('layouts.guru')

@section('content')
<style>
    .absensi { --u: var(--u-figma); --hijau:#0c6b53; --muda:#e5f4f1; width:calc(997 * var(--u)); margin:calc(3 * var(--u)) 0 0 calc(2 * var(--u)); color:#182433; }
    .absensi *, .absensi *::before, .absensi *::after { box-sizing:border-box; }
    .absensi svg { display:block; flex:none; }
    .absensi .page-header { display:flex; align-items:flex-start; justify-content:space-between; height:calc(105 * var(--u)); padding:0 calc(29 * var(--u)) 0 calc(2 * var(--u)); }
    .absensi .header-left { display:flex; align-items:center; gap:calc(22 * var(--u)); }
    .absensi .btn-back, .absensi .btn-back-circle { display:flex; flex:none; align-items:center; justify-content:center; width:calc(83 * var(--u)); height:calc(83 * var(--u)); border-radius:50%; background:var(--muda); color:var(--hijau); }
    .absensi .btn-back svg, .absensi .btn-back-circle svg { width:calc(40 * var(--u)); height:calc(36 * var(--u)); }
    .absensi .title-area h2 { margin:0; font-size:calc(30 * var(--u)); font-weight:700; line-height:1.2; }
    .absensi .title-area p { margin:0; font-size:calc(20 * var(--u)); font-weight:600; }
    .absensi .btn-export { display:flex; align-items:center; justify-content:center; gap:calc(30 * var(--u)); width:calc(245 * var(--u)); height:calc(54 * var(--u)); margin-top:calc(33 * var(--u)); border:2px solid var(--hijau); border-radius:calc(6 * var(--u)); background:var(--muda); color:var(--hijau); font-size:calc(20 * var(--u)); font-weight:700; text-decoration:none; }
    .absensi .btn-export svg { width:calc(32 * var(--u)); height:calc(34 * var(--u)); }
    .absensi .info-card { display:grid; grid-template-columns:calc(381 * var(--u)) calc(327 * var(--u)) minmax(0,1fr); align-items:center; width:calc(989 * var(--u)); height:calc(158 * var(--u)); margin-bottom:calc(14 * var(--u)); background:#fff; border:1px solid #dce2e7; border-radius:calc(30 * var(--u)); box-shadow:0 calc(4 * var(--u)) calc(4 * var(--u)) rgba(97,181,92,.45); }
    .absensi .info-item { display:flex; align-items:center; justify-content:center; gap:calc(16 * var(--u)); height:calc(130 * var(--u)); }
    .absensi .info-item:first-child { justify-content:flex-start; padding-left:calc(19 * var(--u)); }
    .absensi .info-item + .info-item { border-left:2px solid #111; }
    .absensi .btn-back-circle { margin-right:calc(21 * var(--u)); }
    .absensi .icon-circle { display:flex; flex:none; align-items:center; justify-content:center; width:calc(56 * var(--u)); height:calc(54 * var(--u)); border-radius:50%; background:var(--muda); color:var(--hijau); }
    .absensi .icon-circle svg { width:calc(32 * var(--u)); height:calc(30 * var(--u)); }
    .absensi .info-text { text-align:center; font-size:calc(20 * var(--u)); line-height:1.75; }
    .absensi .info-label { display:block; font-weight:600; }
    .absensi .info-value { display:block; font-weight:700; }
    .absensi .search-wrapper { display:flex; align-items:center; gap:calc(32 * var(--u)); margin-bottom:calc(13 * var(--u)); }
    .absensi .search-input { position:relative; width:calc(667 * var(--u)); height:calc(51 * var(--u)); }
    .absensi .search-input input { width:100%; height:100%; padding:0 calc(12 * var(--u)) 0 calc(77 * var(--u)); border:1px solid #dce2e7; border-radius:calc(10 * var(--u)); background:#fff; font:inherit; font-size:calc(16 * var(--u)); outline:none; }
    .absensi .search-input input:focus { border-color:var(--hijau); }
    .absensi .search-input svg { position:absolute; left:calc(20 * var(--u)); top:50%; width:calc(32 * var(--u)); height:calc(32 * var(--u)); transform:translateY(-50%); color:#475467; }
    .absensi .btn-simpan { display:flex; align-items:center; justify-content:center; gap:calc(17 * var(--u)); width:calc(297 * var(--u)); height:calc(57 * var(--u)); border:0; border-radius:calc(7 * var(--u)); background:var(--hijau); color:#fff; font-family:inherit; font-size:calc(18 * var(--u)); font-weight:700; }
    .absensi .btn-simpan svg { width:calc(31 * var(--u)); height:calc(31 * var(--u)); }
    .absensi .table-card { min-height:calc(513 * var(--u)); padding-bottom:calc(28 * var(--u)); background:#fff; border:1px solid #dce2e7; border-radius:calc(10 * var(--u)); box-shadow:0 calc(4 * var(--u)) calc(4 * var(--u)) rgba(97,181,92,.45); overflow:hidden; }
    .absensi .table-title { display:flex; justify-content:space-between; align-items:flex-start; height:calc(76 * var(--u)); padding:calc(24 * var(--u)) calc(58 * var(--u)) 0 calc(23 * var(--u)); }
    .absensi .table-title h5 { margin:calc(6 * var(--u)) 0 0; font-size:calc(20 * var(--u)); font-weight:700; }
    .absensi .form-check { display:flex; align-items:center; gap:calc(21 * var(--u)); margin:0; padding:0; font-size:calc(16 * var(--u)); }
    .absensi .form-check-input { width:calc(22 * var(--u)); height:calc(22 * var(--u)); margin:0; float:none; border:2px solid #111; border-radius:2px; }
    .absensi .form-check-input:checked { background-color:var(--hijau); border-color:var(--hijau); }
    .absensi table { width:100%; table-layout:fixed; border-collapse:collapse; }
    .absensi th { height:calc(76 * var(--u)); padding:0; background:#f1f7f5; color:var(--hijau); font-size:calc(18 * var(--u)); font-weight:700; text-align:center; }
    .absensi td { position:relative; height:calc(66 * var(--u)); padding:0; text-align:center; vertical-align:middle; font-size:calc(16 * var(--u)); font-weight:600; }
    .absensi tbody tr td { border-bottom:2px solid #e9edf0; }
    .absensi th:first-child, .absensi td:first-child:not([colspan]) { padding-left:calc(4 * var(--u)); }
    .absensi th.col-nama, .absensi td.col-nama { text-align:left; }
    .absensi .custom-radio { appearance:none; width:calc(22 * var(--u)); height:calc(22 * var(--u)); margin:0; border:2px solid #000; border-radius:50%; background:#fff; cursor:pointer; vertical-align:middle; }
    .absensi .custom-radio:checked { border-color:var(--hijau); background:var(--hijau); }
    .absensi .custom-radio:focus-visible { outline:2px solid var(--hijau); outline-offset:2px; }
    .absensi .btn-detail { width:calc(74 * var(--u)); height:calc(34 * var(--u)); border:0; border-radius:calc(6 * var(--u)); background:var(--muda); color:var(--hijau); font-family:inherit; font-size:calc(14 * var(--u)); font-weight:600; }
    @media (max-width:1023px) {
        .absensi { --u:.85px; width:100%; margin:0; }
        .absensi .page-header { height:auto; flex-wrap:wrap; gap:10px; padding:0; margin-bottom:12px; }
        .absensi .btn-export { margin:0; width:100%; }
        .absensi .info-card { grid-template-columns:1fr; width:100%; height:auto; }
        .absensi .info-item { height:auto; padding:10px; }
        .absensi .info-item + .info-item { border-left:0; border-top:1px solid #dce2e7; }
        .absensi .search-wrapper { flex-wrap:wrap; gap:10px; }
        .absensi .search-input, .absensi .btn-simpan { width:100%; height:44px; }
        .absensi .table-title { height:auto; flex-wrap:wrap; gap:8px; padding:16px; }
        .absensi table { min-width:640px; }
    }
</style>

<div class="absensi">
    <!-- Header -->
    <div class="page-header">
        <div class="header-left">
            <a href="{{ url('/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuan->id) }}" class="btn-back"><svg viewBox="444 152 34 30" fill="none" aria-hidden="true"><path d="M477 167H445M459 181L445 167L459 153" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/></svg></a>
            <div class="title-area">
                <h2>Absensi Manual</h2>
                <p>Kelola Absensi Santri TQA Darussalam</p>
            </div>
        </div>
        <a href="{{ url('/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuan->id.'/cetak') }}" target="_blank" class="btn-export">
            <svg viewBox="1185 171 31 34" fill="none" aria-hidden="true"><path d="M1187.38 195.469C1187.75 195.469 1188.11 195.617 1188.37 195.881C1188.63 196.144 1188.78 196.502 1188.78 196.875V200.625C1188.78 200.884 1188.99 201.094 1189.25 201.094H1211.75C1211.87 201.094 1211.99 201.044 1212.08 200.956C1212.17 200.869 1212.22 200.749 1212.22 200.625V196.875C1212.22 196.502 1212.37 196.144 1212.63 195.881C1212.89 195.617 1213.25 195.469 1213.62 195.469C1214 195.469 1214.36 195.617 1214.62 195.881C1214.88 196.144 1215.03 196.502 1215.03 196.875V200.625C1215.03 201.495 1214.69 202.33 1214.07 202.945C1213.45 203.561 1212.62 203.906 1211.75 203.906H1189.25C1188.38 203.906 1187.55 203.561 1186.93 202.945C1186.31 202.33 1185.97 201.495 1185.97 200.625V196.875C1185.97 196.502 1186.12 196.144 1186.38 195.881C1186.64 195.617 1187 195.469 1187.38 195.469Z" fill-rule="evenodd" clip-rule="evenodd" fill="currentColor"/><path d="M1198.13 172.031C1197.67 172.031 1197.22 172.205 1196.88 172.519C1196.53 172.834 1196.32 173.266 1196.28 173.73C1195.99 177.016 1195.94 180.318 1196.13 183.611C1195.66 183.636 1195.2 183.666 1194.74 183.699L1191.95 183.904C1191.7 183.922 1191.46 184.003 1191.26 184.141C1191.05 184.278 1190.89 184.466 1190.78 184.686C1190.67 184.907 1190.61 185.152 1190.63 185.399C1190.64 185.645 1190.72 185.884 1190.85 186.092C1192.84 189.207 1195.41 191.916 1198.41 194.076L1199.53 194.88C1199.81 195.083 1200.15 195.192 1200.5 195.192C1200.85 195.192 1201.19 195.083 1201.47 194.88L1202.59 194.076C1205.59 191.916 1208.16 189.207 1210.15 186.092C1210.28 185.884 1210.36 185.645 1210.37 185.399C1210.39 185.152 1210.33 184.907 1210.22 184.686C1210.11 184.466 1209.95 184.278 1209.74 184.141C1209.54 184.003 1209.3 183.922 1209.05 183.904L1206.26 183.699C1205.8 183.666 1205.33 183.637 1204.87 183.611C1205.06 180.318 1205.01 177.016 1204.72 173.73C1204.68 173.266 1204.47 172.833 1204.12 172.519C1203.78 172.204 1203.33 172.03 1202.87 172.031H1198.13Z" fill="currentColor"/></svg> Export
        </a>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Info Jadwal -->
    <div class="info-card">
        <div class="info-item">
            <a href="{{ url('/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuan->id) }}" class="btn-back-circle"><svg viewBox="444 152 34 30" fill="none" aria-hidden="true"><path d="M477 167H445M459 181L445 167L459 153" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/></svg></a>
            <div class="icon-circle"><svg viewBox="572 298 25 29" fill="none" aria-hidden="true"><path d="M582.858 299.136C582.989 299.03 583.141 298.953 583.305 298.912C583.469 298.872 583.639 298.868 583.805 298.901L595.21 301.182C595.469 301.234 595.701 301.374 595.868 301.577C596.035 301.781 596.127 302.037 596.127 302.3V322.823C596.127 323.086 596.035 323.342 595.868 323.546C595.701 323.749 595.469 323.889 595.21 323.941L583.805 326.222C583.639 326.255 583.469 326.251 583.305 326.21C583.141 326.169 582.989 326.092 582.858 325.985C582.728 325.879 582.623 325.744 582.551 325.592C582.478 325.439 582.441 325.273 582.441 325.104V300.019M589.284 312.56C589.284 312.258 589.164 311.968 588.95 311.754C588.736 311.54 588.446 311.42 588.143 311.42C587.841 311.42 587.551 311.54 587.337 311.754C587.123 311.968 587.003 312.258 587.003 312.56C587.003 312.863 587.123 313.153 587.337 313.367C587.551 313.581 587.841 313.701 588.143 313.701C588.446 313.701 588.736 313.581 588.95 313.367C589.164 313.153 589.284 312.863 589.284 312.56ZM580.16 301.16H574.457C574.154 301.16 573.864 301.28 573.65 301.494C573.437 301.708 573.316 301.998 573.316 302.3V322.823C573.316 323.125 573.437 323.415 573.65 323.629C573.864 323.843 574.154 323.963 574.457 323.963H580.16V301.16ZM582.858 299.136C582.728 299.243 582.622 299.378 582.55 299.531C582.478 299.683 582.441 299.85 582.441 300.019L582.858 299.136Z" fill="currentColor"/></svg></div>
            <div class="info-text">
                <span class="info-label">Kelas</span>
                <span class="info-value">{{ $jadwal->kelas }}</span>
            </div>
        </div>
        <div class="info-item">
            <div class="icon-circle"><svg viewBox="849 300 32 28" fill="none" aria-hidden="true"><path d="M878.647 301.062H849.923V306.806H878.647V301.062ZM855.668 305.37H852.795V302.498H855.668V305.37ZM876.637 316.573C876.363 316.223 876.014 315.939 875.617 315.74C875.219 315.541 874.783 315.433 874.339 315.424H864.282C863.902 315.425 863.538 315.576 863.27 315.844C863.001 316.113 862.85 316.477 862.849 316.857V325.48C862.85 325.86 863.001 326.224 863.27 326.493C863.538 326.762 863.902 326.913 864.282 326.914H874.339C874.788 326.936 875.236 326.842 875.639 326.641C876.041 326.44 876.385 326.138 876.637 325.765L880.084 321.169L876.637 316.573ZM864.282 312.551H874.339C875.156 312.565 875.962 312.75 876.704 313.094C877.446 313.437 878.108 313.933 878.647 314.548V309.679H849.923V315.424H860.241C860.535 314.586 861.081 313.86 861.805 313.345C862.529 312.831 863.394 312.554 864.282 312.551ZM852.795 313.988V311.115H855.668V313.988H852.795ZM859.976 318.296H849.923V324.041H859.976V318.296ZM852.795 322.605V319.732H855.668V322.605H852.795Z" fill="currentColor"/></svg></div>
            <div class="info-text">
                <span class="info-label">Mata Pelajaran</span>
                <span class="info-value">{{ $jadwal->mata_pelajaran }}</span>
            </div>
        </div>
        <div class="info-item">
            <div class="icon-circle"><svg viewBox="1166 298 26 29" fill="none" aria-hidden="true"><path opacity="0.2" d="M1189.59 300.993H1167.99C1167.25 300.993 1166.64 301.598 1166.64 302.345V306.738C1166.64 307.485 1167.25 308.09 1167.99 308.09H1189.59C1190.34 308.09 1190.95 307.485 1190.95 306.738V302.345C1190.95 301.598 1190.34 300.993 1189.59 300.993Z" fill="currentColor"/><path d="M1170.7 300.993H1186.89C1189.13 300.993 1190.95 302.809 1190.95 305.048V321.242C1190.95 323.482 1189.13 325.298 1186.89 325.298H1170.7C1168.46 325.298 1166.64 323.482 1166.64 321.242V305.048C1166.64 302.809 1168.46 300.993 1170.7 300.993Z" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/><path d="M1172.97 298.695V303.291M1184.7 298.695V303.291M1190.38 308.076H1167.75" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/><path d="M1172.89 313.565C1172.89 313.744 1172.82 313.916 1172.69 314.042C1172.56 314.169 1172.39 314.24 1172.21 314.24C1172.03 314.24 1171.86 314.169 1171.73 314.042C1171.61 313.916 1171.54 313.744 1171.54 313.565C1171.54 313.385 1171.61 313.213 1171.73 313.087C1171.86 312.96 1172.03 312.889 1172.21 312.889C1172.39 312.889 1172.56 312.96 1172.69 313.087C1172.82 313.213 1172.89 313.385 1172.89 313.565ZM1172.89 319.296C1172.89 319.475 1172.82 319.647 1172.69 319.774C1172.56 319.901 1172.39 319.972 1172.21 319.972C1172.03 319.972 1171.86 319.901 1171.73 319.774C1171.61 319.647 1171.54 319.475 1171.54 319.296C1171.54 319.117 1171.61 318.945 1171.73 318.818C1171.86 318.691 1172.03 318.62 1172.21 318.62C1172.39 318.62 1172.56 318.691 1172.69 318.818C1172.82 318.945 1172.89 319.117 1172.89 319.296ZM1179.47 313.565C1179.47 313.744 1179.4 313.916 1179.27 314.042C1179.15 314.169 1178.97 314.24 1178.79 314.24C1178.61 314.24 1178.44 314.169 1178.32 314.042C1178.19 313.916 1178.12 313.744 1178.12 313.565C1178.12 313.385 1178.19 313.213 1178.32 313.087C1178.44 312.96 1178.61 312.889 1178.79 312.889C1178.97 312.889 1179.15 312.96 1179.27 313.087C1179.4 313.213 1179.47 313.385 1179.47 313.565ZM1179.47 319.296C1179.47 319.475 1179.4 319.647 1179.27 319.774C1179.15 319.901 1178.97 319.972 1178.79 319.972C1178.61 319.972 1178.44 319.901 1178.32 319.774C1178.19 319.647 1178.12 319.475 1178.12 319.296C1178.12 319.117 1178.19 318.945 1178.32 318.818C1178.44 318.691 1178.61 318.62 1178.79 318.62C1178.97 318.62 1179.15 318.691 1179.27 318.818C1179.4 318.945 1179.47 319.117 1179.47 319.296ZM1186.07 313.565C1186.07 313.744 1186 313.916 1185.87 314.042C1185.74 314.169 1185.57 314.24 1185.39 314.24C1185.21 314.24 1185.04 314.169 1184.91 314.042C1184.79 313.916 1184.71 313.744 1184.71 313.565C1184.71 313.385 1184.79 313.213 1184.91 313.087C1185.04 312.96 1185.21 312.889 1185.39 312.889C1185.57 312.889 1185.74 312.96 1185.87 313.087C1186 313.213 1186.07 313.385 1186.07 313.565Z" fill="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/></svg></div>
            <div class="info-text">
                <span class="info-label">Tanggal</span>
                <span class="info-value">{{ \Carbon\Carbon::parse($pertemuan->tanggal)->locale('id')->isoFormat('D MMM YYYY') }}</span>
            </div>
        </div>
    </div>

    <form action="{{ url('/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuan->id.'/manual') }}" method="POST">
        @csrf
        <!-- Search & Simpan -->
        <div class="search-wrapper">
            <div class="search-input">
                <svg viewBox="438 415 32 32" fill="none" aria-hidden="true"><path d="M457.574 436.387C455.271 438.226 452.352 439.115 449.415 438.869C446.478 438.623 443.746 437.262 441.781 435.066C439.816 432.869 438.767 430.003 438.849 427.057C438.931 424.111 440.138 421.308 442.222 419.224C444.306 417.14 447.109 415.933 450.055 415.851C453.001 415.769 455.867 416.818 458.064 418.783C460.26 420.748 461.621 423.48 461.867 426.417C462.113 429.354 461.225 432.273 459.385 434.576L468.193 443.382C468.319 443.5 468.42 443.641 468.49 443.798C468.56 443.955 468.598 444.125 468.601 444.297C468.604 444.469 468.572 444.64 468.508 444.8C468.443 444.959 468.347 445.104 468.225 445.226C468.104 445.347 467.959 445.443 467.799 445.508C467.64 445.572 467.469 445.604 467.297 445.601C467.125 445.598 466.955 445.56 466.798 445.49C466.641 445.42 466.499 445.319 466.382 445.193L457.574 436.387ZM444.034 433.718C442.78 432.464 441.926 430.867 441.58 429.128C441.234 427.388 441.411 425.586 442.089 423.947C442.767 422.309 443.916 420.908 445.389 419.922C446.863 418.936 448.597 418.409 450.37 418.408C452.143 418.407 453.877 418.931 455.352 419.915C456.828 420.899 457.978 422.298 458.658 423.936C459.339 425.574 459.518 427.376 459.174 429.116C458.831 430.855 457.979 432.454 456.727 433.71L456.718 433.718L456.71 433.725C455.027 435.404 452.747 436.346 450.37 436.345C447.993 436.343 445.714 435.399 444.034 433.718Z" fill-rule="evenodd" clip-rule="evenodd" fill="#465362"/></svg>
                <input type="text" id="searchInput" placeholder="Cari Nama Santri..." onkeyup="filterTable()" onkeydown="if (event.key === 'Enter') event.preventDefault()">
            </div>
            <button type="submit" class="btn-simpan">
                <svg viewBox="1171 417 30 30" fill="none" aria-hidden="true"><path d="M1177.79 445.375H1193.21C1194.84 445.375 1196.41 444.725 1197.57 443.569C1198.73 442.412 1199.37 440.844 1199.37 439.208V424.43C1199.37 424.021 1199.21 423.629 1198.92 423.34L1193.66 418.077C1193.37 417.788 1192.98 417.625 1192.57 417.625H1177.79C1176.16 417.625 1174.59 418.275 1173.43 419.431C1172.27 420.588 1171.62 422.156 1171.62 423.792V439.208C1171.62 440.844 1172.27 442.412 1173.43 443.569C1174.59 444.725 1176.16 445.375 1177.79 445.375Z" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" stroke="white"/><path d="M1193.21 445.375V434.583C1193.21 434.174 1193.05 433.782 1192.76 433.493C1192.47 433.204 1192.08 433.042 1191.67 433.042H1179.33C1178.92 433.042 1178.53 433.204 1178.24 433.493C1177.95 433.782 1177.79 434.174 1177.79 434.583V445.375M1180.88 417.625H1190.13V422.25C1190.13 422.659 1189.96 423.051 1189.67 423.34C1189.38 423.629 1188.99 423.792 1188.58 423.792H1182.42C1182.01 423.792 1181.62 423.629 1181.33 423.34C1181.04 423.051 1180.88 422.659 1180.88 422.25V417.625Z" stroke-width="4" stroke="white"/><path d="M1183.96 439.208H1187.04" stroke-width="4" stroke-linecap="round" stroke="white"/></svg> Simpan Absensi
            </button>
        </div>

        <!-- Tabel Absensi -->
        <div class="table-card">
            <div class="table-title">
                <h5 class="fw-bold m-0">Daftar Absensi Santri</h5>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="hadirSemua" onclick="tandaiHadirSemua()">
                    <label class="form-check-label fw-bold" for="hadirSemua">Tandai Hadir Semua</label>
                </div>
            </div>
            <div class="table-responsive">
                <table id="absensiTable">
                    <colgroup><col style="width:7.021%"><col style="width:24.072%"><col style="width:14.042%"><col style="width:13.641%"><col style="width:17.452%"><col style="width:11.434%"><col style="width:12.337%"></colgroup>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th class="col-nama">Nama Santri</th>
                            <th>Hadir</th>
                            <th>Izin</th>
                            <th>Sakit</th>
                            <th>Alpha</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($santris as $index => $s)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="col-nama fw-bold">{{ $s->nama }}</td>
                                <td>
                                    <input type="radio" name="status[{{ $s->id }}]" value="Hadir" class="custom-radio hadir" {{ (isset($absensi[$s->id]) && $absensi[$s->id]->status == 'Hadir') ? 'checked' : '' }}>
                                </td>
                                <td>
                                    <input type="radio" name="status[{{ $s->id }}]" value="Izin" class="custom-radio izin" {{ (isset($absensi[$s->id]) && $absensi[$s->id]->status == 'Izin') ? 'checked' : '' }}>
                                </td>
                                <td>
                                    <input type="radio" name="status[{{ $s->id }}]" value="Sakit" class="custom-radio sakit" {{ (isset($absensi[$s->id]) && $absensi[$s->id]->status == 'Sakit') ? 'checked' : '' }}>
                                </td>
                                <td>
                                    <input type="radio" name="status[{{ $s->id }}]" value="Alfa" class="custom-radio alpha" {{ (isset($absensi[$s->id]) && $absensi[$s->id]->status == 'Alfa') ? 'checked' : '' }}>
                                </td>
                                <td>
                                    <button type="button" class="btn-detail">Detail</button>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center text-muted">Belum ada data santri di kelas ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
    // Fitur Tandai Hadir Semua
    function tandaiHadirSemua() {
        const checked = document.getElementById('hadirSemua').checked;
        const radios = document.querySelectorAll('.custom-radio.hadir');
        radios.forEach(radio => {
            radio.checked = checked;
        });
    }

    // Fitur Pencarian Nama Santri
    function filterTable() {
        const input = document.getElementById('searchInput');
        const filter = input.value.toLowerCase();
        const table = document.getElementById('absensiTable');
        const rows = table.getElementsByTagName('tr');

        for (let i = 1; i < rows.length; i++) {
            const nama = rows[i].getElementsByTagName('td')[1];
            if (nama) {
                const textValue = nama.textContent || nama.innerText;
                rows[i].style.display = textValue.toLowerCase().indexOf(filter) > -1 ? '' : 'none';
            }
        }
    }
</script>
@endpush

@endsection