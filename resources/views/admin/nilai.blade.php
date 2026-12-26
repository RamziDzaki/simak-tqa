@extends('layouts.app')

@section('content')
@php
    $scoreSubjects = ['Tahsin', 'Tahfiz', 'Tafsir'];
@endphp

<style>
    /* ==================== Desktop - 16 ==================== */
    .nilai-santri-page { --u:var(--u-figma); width:calc(998 * var(--u)); margin:calc(11 * var(--u)) 0 0 calc(3 * var(--u)); color:#182433; }
    .nilai-santri-page *, .nilai-santri-page *::before, .nilai-santri-page *::after { box-sizing:border-box; }
    .nilai-santri-page svg { display:block; flex:none; }
    .nilai-santri-page .page-header { display:flex; align-items:flex-start; gap:calc(36 * var(--u)); height:calc(105 * var(--u)); margin-left:calc(-8 * var(--u)); }
    .nilai-santri-page .back-btn { display:flex; flex:none; align-items:center; justify-content:center; width:calc(78 * var(--u)); height:calc(71 * var(--u)); margin-top:calc(8 * var(--u)); border-radius:50%; background:#e5f4f1; }
    .nilai-santri-page .back-btn svg { width:calc(38 * var(--u)); height:calc(34 * var(--u)); }
    .nilai-santri-page .page-header h2 { margin:calc(12 * var(--u)) 0 0; color:#182433; font-size:calc(31 * var(--u)); font-weight:700; line-height:1.2; }
    .nilai-santri-page .page-header p { margin:0; font-size:calc(20 * var(--u)); font-weight:600; line-height:1.4; }
    .nilai-santri-page .filter-card { display:flex; gap:calc(34 * var(--u)); width:calc(998 * var(--u)); height:calc(140 * var(--u)); margin:0 0 calc(16 * var(--u)) calc(1 * var(--u)); padding:calc(24 * var(--u)) 0 0 calc(53 * var(--u)); border:1px solid #dce2e7; border-radius:calc(10 * var(--u)); background:#fff; box-shadow:0 calc(4 * var(--u)) calc(4 * var(--u)) rgba(97,181,92,.5); }
    .nilai-santri-page .filter-field { width:calc(262 * var(--u)); min-width:0; }
    .nilai-santri-page .filter-field:nth-child(2) { width:calc(186 * var(--u)); }
    .nilai-santri-page .filter-field:nth-child(3) { width:calc(155 * var(--u)); margin-right:0; }
    .nilai-santri-page .filter-field:nth-child(4) { width:calc(180 * var(--u)); }
    .nilai-santri-page .filter-field label { display:block; margin:0 0 calc(6 * var(--u)); padding-left:calc(4 * var(--u)); font-size:calc(18 * var(--u)); font-weight:600; line-height:calc(28 * var(--u)); white-space:nowrap; }
    .nilai-santri-page .filter-field select { display:block; width:100%; height:calc(51 * var(--u)); padding:0 calc(40 * var(--u)) 0 calc(15 * var(--u)); border:1px solid #dce2e7; border-radius:calc(10 * var(--u)); outline:none; -webkit-appearance:none; appearance:none; background:#fff url("data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A//www.w3.org/2000/svg%22%20viewBox%3D%22693.56%20320.7%2026.86%2015.67%22%20fill%3D%22none%22%3E%3Cpath%20d%3D%22M717.388%20321.7L719.42%20323.733L708.347%20334.81C708.17%20334.988%20707.959%20335.13%20707.726%20335.227C707.494%20335.323%20707.245%20335.373%20706.993%20335.373C706.741%20335.373%20706.492%20335.323%20706.26%20335.227C706.027%20335.13%20705.816%20334.988%20705.639%20334.81L694.561%20323.733L696.592%20321.702L706.99%20332.098L717.388%20321.7Z%22%20fill%3D%22%23465362%22/%3E%3C/svg%3E") no-repeat right calc(14 * var(--u)) center / calc(25 * var(--u)) calc(14 * var(--u)); color:#182433; font-family:inherit; font-size:calc(19 * var(--u)); font-weight:600; text-overflow:ellipsis; }
    .nilai-santri-page .filter-field select:focus { border-color:#0c6b53; }
    .nilai-santri-page .year-input-wrap { position:relative; }
    .nilai-santri-page .filter-field .year-input-wrap select { background-image:none; }
    .nilai-santri-page .year-input-wrap svg { position:absolute; right:calc(9 * var(--u)); top:calc(12 * var(--u)); width:calc(24 * var(--u)); height:calc(26 * var(--u)); pointer-events:none; }
    .nilai-santri-page .filter-submit-row { display:flex; margin:0 0 calc(19 * var(--u)) calc(335 * var(--u)); }
    .nilai-santri-page .btn-tampilkan { display:flex; align-items:center; justify-content:center; gap:calc(25 * var(--u)); width:calc(297 * var(--u)); height:calc(57 * var(--u)); padding:0; border:0; border-radius:calc(7 * var(--u)); background:#0c6b53; color:#fff; font-family:inherit; font-size:calc(17 * var(--u)); font-weight:600; cursor:pointer; }
    .nilai-santri-page .btn-tampilkan:hover { background:#0a5a46; }
    .nilai-santri-page .btn-tampilkan svg { width:calc(30 * var(--u)); height:calc(34 * var(--u)); }
    .nilai-santri-page .table-card { min-height:calc(535 * var(--u)); overflow:hidden; border:1px solid #dce2e7; border-radius:calc(10 * var(--u)); background:#fff; box-shadow:0 calc(4 * var(--u)) calc(4 * var(--u)) rgba(97,181,92,.5); }
    .nilai-santri-page .table-heading { display:flex; align-items:center; justify-content:space-between; height:calc(75 * var(--u)); padding:0 calc(22 * var(--u)) calc(3 * var(--u)) calc(25 * var(--u)); }
    .nilai-santri-page .table-heading h3 { margin:0; font-size:calc(20 * var(--u)); font-weight:700; }
    .nilai-santri-page .btn-export { display:flex; align-items:center; justify-content:center; gap:calc(30 * var(--u)); width:calc(245 * var(--u)); height:calc(54 * var(--u)); border:calc(2 * var(--u)) solid #0c6b53; border-radius:calc(7 * var(--u)); background:#e5f4f1; color:#0c6b53; font-size:calc(20 * var(--u)); font-weight:600; text-decoration:none; }
    .nilai-santri-page .btn-export:hover { background:#d5ede8; }
    .nilai-santri-page .btn-export svg { width:calc(29 * var(--u)); height:calc(32 * var(--u)); }
    .nilai-santri-page .table-responsive { overflow-x:auto; }
    .nilai-santri-page .nilai-table { width:100%; margin:0; border-collapse:collapse; table-layout:fixed; }
    .nilai-santri-page .nilai-table th { height:calc(77 * var(--u)); padding:0; border:0; background:#f1f7f5; color:#0c6b53; font-size:calc(18 * var(--u)); font-weight:700; text-align:center; white-space:nowrap; }
    .nilai-santri-page .nilai-table td { height:calc(66 * var(--u)); padding:0; border-bottom:calc(2 * var(--u)) solid #e9edf0; font-size:calc(16 * var(--u)); font-weight:600; text-align:center; vertical-align:middle; }
    .nilai-santri-page .nilai-table tr[hidden] { display:none; }
    .nilai-santri-page .nilai-table th:nth-child(1) { width:calc(60 * var(--u)); }
    .nilai-santri-page .nilai-table th:nth-child(2) { width:calc(222 * var(--u)); }
    .nilai-santri-page .nilai-table th:nth-child(3), .nilai-santri-page .nilai-table th:nth-child(4) { width:calc(146 * var(--u)); }
    .nilai-santri-page .nilai-table th:nth-child(5) { width:calc(154 * var(--u)); }
    .nilai-santri-page .nilai-table th:nth-child(6) { width:calc(140 * var(--u)); }
    .nilai-santri-page .nilai-table th:nth-child(2), .nilai-santri-page .nilai-table td.student-name { padding-left:calc(9 * var(--u)); text-align:left; overflow-wrap:anywhere; }
    .nilai-santri-page .nilai-table td.kosong { padding:calc(24 * var(--u)); color:#6b7280; }
    .nilai-santri-page .status-badge { display:inline-flex; align-items:center; justify-content:center; width:calc(115 * var(--u)); height:calc(42 * var(--u)); border-radius:calc(7 * var(--u)); font-size:calc(15 * var(--u)); font-weight:600; white-space:nowrap; }
    .nilai-santri-page .status-passed { background:#e6f8ec; color:#096147; }
    .nilai-santri-page .status-failed { background:#fee2e2; color:#a51f23; }
    .nilai-santri-page .status-incomplete { background:#fdebc8; color:#92400e; font-size:calc(13 * var(--u)); }
    .nilai-santri-page .btn-detail { width:calc(74 * var(--u)); height:calc(34 * var(--u)); padding:0; border:0; border-radius:calc(7 * var(--u)); background:#e5f4f1; color:#0c6b53; font-family:inherit; font-size:calc(15 * var(--u)); font-weight:600; cursor:pointer; }
    .nilai-santri-page .btn-detail:hover { background:#d5ede8; }
    .nilai-santri-page .pagination-row { display:flex; justify-content:center; padding:calc(8 * var(--u)) 0 calc(9 * var(--u)); }
    .nilai-santri-page .pagination-controls { display:flex; align-items:center; gap:calc(4 * var(--u)); padding-right:calc(36 * var(--u)); padding-left:0; }
    .nilai-santri-page .pagination-controls button, .nilai-santri-page .pagination-controls span { display:flex; align-items:center; justify-content:center; width:calc(35 * var(--u)); height:calc(33 * var(--u)); padding:0; border:1px solid #000; border-radius:calc(2 * var(--u)); background:#fff; color:#182433; font-family:inherit; font-size:calc(18 * var(--u)); font-weight:500; line-height:1; }
    .nilai-santri-page .pagination-controls button { cursor:pointer; }
    .nilai-santri-page .pagination-controls button[aria-current="page"] { background:#f1f7f5; color:#0c6b53; font-weight:700; }
    .nilai-santri-page .pagination-controls button:first-child, .nilai-santri-page .pagination-controls button:last-child { font-size:0; background:#fff url("data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A//www.w3.org/2000/svg%22%20viewBox%3D%22776.62%20970.27%2012.7%2021.45%22%20fill%3D%22none%22%3E%3Cpath%20d%3D%22M788.322%20989.13L786.731%20990.72L778.062%20982.055C777.922%20981.916%20777.811%20981.751%20777.736%20981.569C777.66%20981.387%20777.621%20981.192%20777.621%20980.995C777.621%20980.798%20777.66%20980.603%20777.736%20980.421C777.811%20980.239%20777.922%20980.074%20778.062%20979.935L786.731%20971.265L788.321%20972.855L780.185%20980.993L788.322%20989.13Z%22%20fill%3D%22%23465362%22/%3E%3C/svg%3E") no-repeat center / calc(11 * var(--u)) calc(19 * var(--u)); }
    .nilai-santri-page .pagination-controls button:last-child { background-image:url("data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A//www.w3.org/2000/svg%22%20viewBox%3D%221012.68%20970.27%2012.7%2021.45%22%20fill%3D%22none%22%3E%3Cpath%20d%3D%22M1013.68%20989.13L1015.27%20990.72L1023.94%20982.055C1024.08%20981.916%201024.19%20981.751%201024.26%20981.569C1024.34%20981.387%201024.38%20981.192%201024.38%20980.995C1024.38%20980.798%201024.34%20980.603%201024.26%20980.421C1024.19%20980.239%201024.08%20980.074%201023.94%20979.935L1015.27%20971.265L1013.68%20972.855L1021.82%20980.993L1013.68%20989.13Z%22%20fill%3D%22%23465362%22/%3E%3C/svg%3E"); }
    .nilai-santri-page .pagination-controls button:disabled { cursor:default; opacity:.45; }
    .nilai-detail-list { margin:0; padding:0; list-style:none; }
    .nilai-detail-list li { display:flex; justify-content:space-between; gap:20px; padding:8px 0; border-bottom:1px solid #eee; }
    @media (max-width:1023.98px) {
        .nilai-santri-page { --u:.85px; width:100%; margin:0; }
        .nilai-santri-page .page-header { height:auto; margin:0 0 16px; gap:14px; }
        .nilai-santri-page .filter-card { flex-wrap:wrap; gap:12px; width:100%; height:auto; margin-left:0; padding:14px; }
        .nilai-santri-page .filter-field, .nilai-santri-page .filter-field:nth-child(n) { width:calc(50% - 6px); }
        .nilai-santri-page .filter-submit-row { justify-content:center; margin-left:0; }
        .nilai-santri-page .nilai-table { min-width:760px; }
        .nilai-santri-page .pagination-controls { padding-right:0; }
    }
</style>

<div class="nilai-santri-page">
    <div class="page-header">
        <a href="{{ route('admin.nilai') }}" class="back-btn" aria-label="Kembali ke pilihan kelas nilai">
            <svg viewBox="430 163 38 34" fill="none" aria-hidden="true"><path d="M465 180H433M447 194L433 180L447 166" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" stroke="#0C6B53"/></svg>
        </a>
        <div>
            <h2>Nilai Santri</h2>
            <p>Kelola Nilai Santri TQA Darussalam</p>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.nilai.detail', $kelasId) }}">
        <div class="filter-card">
            <div class="filter-field">
                <label for="nilaiClass">Kelas</label>
                <select id="nilaiClass" name="kelas">
                    @foreach ($kelasOptions as $kelasOption)
                        <option value="{{ $kelasOption }}" @selected($selectedKelas === $kelasOption)>{{ $kelasOption }}</option>
                    @endforeach
                </select>
            </div>
            <div class="filter-field">
                <label for="nilaiSubject">Mata Pelajaran</label>
                <select id="nilaiSubject" name="mata_pelajaran">
                    <option value="Semua" @selected($selectedMapel === 'Semua')>Semua Mata Pelajaran</option>
                    @foreach ($mapelOptions as $mapelOption)
                        <option value="{{ $mapelOption }}" @selected($selectedMapel === $mapelOption)>{{ $mapelOption }}</option>
                    @endforeach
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
                    <svg viewBox="1109.01 310.45 25.98 28.1" fill="none" aria-hidden="true"><path opacity="0.2" d="M1131.99 314.325H1112.01C1111.32 314.325 1110.76 314.885 1110.76 315.575V319.638C1110.76 320.328 1111.32 320.888 1112.01 320.888H1131.99C1132.68 320.888 1133.24 320.328 1133.24 319.638V315.575C1133.24 314.885 1132.68 314.325 1131.99 314.325Z" fill="#465362"/><path d="M1114.51 314.325H1129.49C1131.56 314.325 1133.24 316.004 1133.24 318.075V333.05C1133.24 335.121 1131.56 336.8 1129.49 336.8H1114.51C1112.44 336.8 1110.76 335.121 1110.76 333.05V318.075C1110.76 316.004 1112.44 314.325 1114.51 314.325Z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="#465362"/><path d="M1116.61 312.2V316.45M1127.46 312.2V316.45M1132.71 320.875H1111.79" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="#465362"/><path d="M1116.54 325.95C1116.54 326.116 1116.47 326.275 1116.36 326.392C1116.24 326.509 1116.08 326.575 1115.91 326.575C1115.75 326.575 1115.59 326.509 1115.47 326.392C1115.35 326.275 1115.29 326.116 1115.29 325.95C1115.29 325.784 1115.35 325.625 1115.47 325.508C1115.59 325.391 1115.75 325.325 1115.91 325.325C1116.08 325.325 1116.24 325.391 1116.36 325.508C1116.47 325.625 1116.54 325.784 1116.54 325.95ZM1116.54 331.25C1116.54 331.416 1116.47 331.575 1116.36 331.692C1116.24 331.809 1116.08 331.875 1115.91 331.875C1115.75 331.875 1115.59 331.809 1115.47 331.692C1115.35 331.575 1115.29 331.416 1115.29 331.25C1115.29 331.084 1115.35 330.925 1115.47 330.808C1115.59 330.691 1115.75 330.625 1115.91 330.625C1116.08 330.625 1116.24 330.691 1116.36 330.808C1116.47 330.925 1116.54 331.084 1116.54 331.25ZM1122.63 325.95C1122.63 326.116 1122.56 326.275 1122.44 326.392C1122.33 326.509 1122.17 326.575 1122 326.575C1121.83 326.575 1121.68 326.509 1121.56 326.392C1121.44 326.275 1121.38 326.116 1121.38 325.95C1121.38 325.784 1121.44 325.625 1121.56 325.508C1121.68 325.391 1121.83 325.325 1122 325.325C1122.17 325.325 1122.33 325.391 1122.44 325.508C1122.56 325.625 1122.63 325.784 1122.63 325.95ZM1122.63 331.25C1122.63 331.416 1122.56 331.575 1122.44 331.692C1122.33 331.809 1122.17 331.875 1122 331.875C1121.83 331.875 1121.68 331.809 1121.56 331.692C1121.44 331.575 1121.38 331.416 1121.38 331.25C1121.38 331.084 1121.44 330.925 1121.56 330.808C1121.68 330.691 1121.83 330.625 1122 330.625C1122.17 330.625 1122.33 330.691 1122.44 330.808C1122.56 330.925 1122.63 331.084 1122.63 331.25ZM1128.73 325.95C1128.73 326.116 1128.66 326.275 1128.54 326.392C1128.43 326.509 1128.27 326.575 1128.1 326.575C1127.93 326.575 1127.78 326.509 1127.66 326.392C1127.54 326.275 1127.48 326.116 1127.48 325.95C1127.48 325.784 1127.54 325.625 1127.66 325.508C1127.78 325.391 1127.93 325.325 1128.1 325.325C1128.27 325.325 1128.43 325.391 1128.54 325.508C1128.66 325.625 1128.73 325.784 1128.73 325.95Z" fill="#465362" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="#465362"/></svg>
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
                <svg viewBox="816 408 32 36" fill="none" aria-hidden="true"><path d="M844.636 409.692C836.239 408.769 827.763 408.769 819.366 409.692C818.891 409.744 818.44 409.92 818.058 410.203C817.677 410.485 817.381 410.863 817.199 411.297C817.018 411.731 816.959 412.205 817.028 412.67C817.098 413.134 817.293 413.571 817.593 413.936L824.894 422.806C826.985 425.347 828.126 428.516 828.127 431.784V437.766C828.127 437.99 828.18 438.211 828.283 438.411C828.386 438.611 828.536 438.785 828.719 438.918L834.087 442.786C834.254 442.907 834.453 442.98 834.66 442.996C834.867 443.013 835.074 442.973 835.259 442.881C835.445 442.788 835.6 442.647 835.709 442.473C835.817 442.299 835.875 442.099 835.875 441.895V431.784C835.875 428.515 837.017 425.345 839.11 422.804L846.408 413.932C846.708 413.567 846.903 413.13 846.972 412.666C847.041 412.202 846.982 411.729 846.801 411.295C846.619 410.861 846.323 410.483 845.942 410.201C845.561 409.919 845.11 409.744 844.636 409.692Z" fill="white"/></svg>Tampilkan
            </button>
        </div>
    </form>

    <div class="table-card">
        <div class="table-heading">
            <h3>Daftar Nilai Santri</h3>
            <a href="{{ route('admin.nilai.export', [
                'kelas' => $selectedKelas,
                'mata_pelajaran' => $selectedMapel,
                'tahun' => $tahun,
                'semester' => $semester,
            ]) }}" class="btn-export">
                <svg viewBox="1191.97 492.03 31.06 33.88" fill="none" aria-hidden="true"><path d="M1194.38 516.469C1194.75 516.469 1195.11 516.617 1195.37 516.881C1195.63 517.144 1195.78 517.502 1195.78 517.875V521.625C1195.78 521.884 1195.99 522.094 1196.25 522.094H1218.75C1218.87 522.094 1218.99 522.044 1219.08 521.956C1219.17 521.869 1219.22 521.749 1219.22 521.625V517.875C1219.22 517.502 1219.37 517.144 1219.63 516.881C1219.89 516.617 1220.25 516.469 1220.62 516.469C1221 516.469 1221.36 516.617 1221.62 516.881C1221.88 517.144 1222.03 517.502 1222.03 517.875V521.625C1222.03 522.495 1221.69 523.33 1221.07 523.945C1220.45 524.561 1219.62 524.906 1218.75 524.906H1196.25C1195.38 524.906 1194.55 524.561 1193.93 523.945C1193.31 523.33 1192.97 522.495 1192.97 521.625V517.875C1192.97 517.502 1193.12 517.144 1193.38 516.881C1193.64 516.617 1194 516.469 1194.38 516.469Z" fill-rule="evenodd" clip-rule="evenodd" fill="#0C6B53"/><path d="M1205.13 493.031C1204.67 493.031 1204.22 493.205 1203.88 493.519C1203.53 493.834 1203.32 494.266 1203.28 494.73C1202.99 498.016 1202.94 501.318 1203.13 504.611C1202.66 504.636 1202.2 504.666 1201.74 504.699L1198.95 504.904C1198.7 504.922 1198.46 505.003 1198.26 505.141C1198.05 505.278 1197.89 505.466 1197.78 505.686C1197.67 505.907 1197.61 506.152 1197.63 506.399C1197.64 506.645 1197.72 506.884 1197.85 507.092C1199.84 510.207 1202.41 512.916 1205.41 515.076L1206.53 515.88C1206.81 516.083 1207.15 516.192 1207.5 516.192C1207.85 516.192 1208.19 516.083 1208.47 515.88L1209.59 515.076C1212.59 512.916 1215.16 510.207 1217.15 507.092C1217.28 506.884 1217.36 506.645 1217.37 506.399C1217.39 506.152 1217.33 505.907 1217.22 505.686C1217.11 505.466 1216.95 505.278 1216.74 505.141C1216.54 505.003 1216.3 504.922 1216.05 504.904L1213.26 504.699C1212.8 504.666 1212.33 504.637 1211.87 504.611C1212.06 501.318 1212.01 498.016 1211.72 494.73C1211.68 494.266 1211.47 493.833 1211.12 493.519C1210.78 493.204 1210.33 493.03 1209.87 493.031H1205.13Z" fill="#0C6B53"/></svg> Export
            </a>
        </div>
        <div class="table-responsive">
            <table class="nilai-table" id="nilaiTable">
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
                    @forelse ($santris as $index => $santri)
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
                            <td colspan="7" class="kosong">Belum ada data santri.</td>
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

        document.getElementById('nilaiDetailModal').addEventListener('show.bs.modal', (event) => {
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

        renderPagination();
    })();
</script>
@endpush
@endsection