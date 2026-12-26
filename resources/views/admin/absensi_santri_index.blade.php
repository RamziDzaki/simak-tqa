@extends('layouts.app')

@section('content')
<style>
    /* Laporan Absensi Santri - Figma Desktop - 34. Ukuran = unit frame 1440px. */
    .absensi-santri-page { --u: var(--u-figma); --ink:#182433; --green:#0c6b53; --soft:#e5f4f1;
        --shadow: 0 calc(4 * var(--u)) calc(5 * var(--u)) rgba(97,181,92,.45);
        width: calc(998 * var(--u)); max-width: calc(100% + 40 * var(--u)); margin: calc(13 * var(--u)) 0 0 calc(-11 * var(--u)); color: var(--ink); }
    .absensi-santri-page svg { display:block; flex:none; max-width:none; }

    .absensi-santri-page .page-header { display:flex; align-items:center; gap: calc(10 * var(--u)); height: calc(82 * var(--u)); margin:0 0 calc(31 * var(--u)) calc(-3 * var(--u)); }
    .absensi-santri-page .back-btn { display:flex; flex:none; align-items:center; justify-content:center; width: calc(82 * var(--u)); height: calc(82 * var(--u)); border-radius:50%; background: var(--soft); }
    .absensi-santri-page .back-btn:hover { background:#d5eee8; }
    .absensi-santri-page .page-header h2 { margin:0; font-size: calc(35 * var(--u)); font-weight:700; line-height: calc(44 * var(--u)); color: var(--ink); }
    .absensi-santri-page .page-header p { margin:0; font-size: calc(20 * var(--u)); font-weight:600; line-height: calc(27 * var(--u)); }

    .absensi-santri-page .filter-card { display:flex; height: calc(140 * var(--u)); margin-bottom: calc(20 * var(--u)); padding: calc(24 * var(--u)) 0 0 calc(54 * var(--u));
        border:1px solid #dce2e7; border-radius: calc(10 * var(--u)); background:#fff; box-shadow: var(--shadow); }
    .absensi-santri-page .filter-field { width: calc(262 * var(--u)); margin-right: calc(34 * var(--u)); min-width:0; }
    .absensi-santri-page .filter-field:nth-child(2) { width: calc(186 * var(--u)); }
    .absensi-santri-page .filter-field:nth-child(3) { width: calc(194 * var(--u)); margin-right: calc(29 * var(--u)); }
    .absensi-santri-page .filter-field:nth-child(4) { width: calc(179 * var(--u)); margin:0; }
    .absensi-santri-page .filter-field label { display:block; margin:0 0 calc(6 * var(--u)) calc(4 * var(--u)); font-size: calc(18 * var(--u)); font-weight:600; line-height: calc(28 * var(--u)); white-space:nowrap; }
    .absensi-santri-page .filter-field select { width:100%; height: calc(51 * var(--u)); padding:0 calc(42 * var(--u)) 0 calc(14 * var(--u)); border:1px solid #dde2e6; border-radius: calc(10 * var(--u));
        background:#fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 14' fill='none' stroke='%23182433' stroke-width='2.4' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m2 2 10 10L22 2'/%3E%3C/svg%3E") no-repeat right calc(15 * var(--u)) center / calc(24 * var(--u)) calc(14 * var(--u));
        color: var(--ink); font-size: calc(20 * var(--u)); font-weight:600; text-overflow:ellipsis; appearance:none; -webkit-appearance:none; cursor:pointer; outline:none; }
    .absensi-santri-page .filter-field select:focus { border-color: var(--green); }

    .absensi-santri-page .filter-actions-row { display:flex; gap: calc(19 * var(--u)); margin-bottom: calc(21 * var(--u)); }
    .absensi-santri-page .search-box { position:relative; flex:1; min-width:0; }
    .absensi-santri-page .search-box-icon { position:absolute; left: calc(22 * var(--u)); top:50%; transform:translateY(-50%); display:flex; pointer-events:none; }
    .absensi-santri-page .search-box input { width:100%; height: calc(57 * var(--u)); padding:0 calc(18 * var(--u)) 0 calc(93 * var(--u)); border:1px solid #dde2e6; border-radius: calc(10 * var(--u)); background:#fff; color: var(--ink); font-size: calc(16 * var(--u)); outline:none; }
    .absensi-santri-page .search-box input::placeholder { color:#647182; }
    .absensi-santri-page .search-box input:focus { border-color: var(--green); }
    .absensi-santri-page .btn-tampilkan { display:flex; align-items:center; justify-content:center; gap: calc(25 * var(--u)); width: calc(282 * var(--u)); height: calc(57 * var(--u)); border:0; border-radius: calc(6 * var(--u)); background: var(--green); color:#fff; font-size: calc(18 * var(--u)); font-weight:600; cursor:pointer; }
    .absensi-santri-page .btn-tampilkan:hover { background:#0a5a46; }

    .absensi-santri-page .jadwal-list { display:flex; flex-direction:column; gap: calc(22 * var(--u)); margin-left: calc(-3 * var(--u)); width: calc(996 * var(--u)); max-width:100%; }
    .absensi-santri-page .jadwal-card { display:flex; align-items:center; justify-content:space-between; gap: calc(20 * var(--u)); min-height: calc(159 * var(--u)); padding: calc(16 * var(--u)) calc(69 * var(--u)) calc(16 * var(--u)) calc(39 * var(--u));
        border:1px solid #e3e8ea; border-radius: calc(30 * var(--u)); background:#fff; box-shadow: var(--shadow); color: var(--ink); text-decoration:none; }
    .absensi-santri-page .jadwal-card:hover { border-color: var(--green); color: var(--ink); }
    .absensi-santri-page .jadwal-card[hidden] { display:none !important; }
    .absensi-santri-page .jadwal-info { display:flex; align-items:center; gap: calc(52 * var(--u)); min-width:0; }
    .absensi-santri-page .jadwal-icon { display:flex; align-items:center; justify-content:center; width: calc(79 * var(--u)); height: calc(79 * var(--u)); flex:none; border-radius:50%; background: var(--soft); }
    .absensi-santri-page .jadwal-info h3 { margin:0 0 0 calc(28 * var(--u)); font-size: calc(20 * var(--u)); font-weight:700; line-height: calc(27 * var(--u)); text-transform:uppercase; color: var(--ink); }
    .absensi-santri-page .jadwal-meta { display:flex; flex-direction:column; }
    .absensi-santri-page .jadwal-meta > span { display:flex; align-items:center; gap: calc(11 * var(--u)); font-size: calc(16 * var(--u)); font-weight:600; line-height: calc(24 * var(--u)); }
    .absensi-santri-page .jadwal-meta-icon { display:flex; align-items:center; justify-content:center; width: calc(17 * var(--u)); flex:none; }
    .absensi-santri-page .jadwal-arrow { display:flex; flex:none; }
    .absensi-santri-page .empty-card { padding: calc(28 * var(--u)) calc(20 * var(--u)); border:1px solid #e3e8ea; border-radius: calc(14 * var(--u)); background:#fff; color:#647182; font-size: calc(16 * var(--u)); text-align:center; }

    @media (max-width: 1023.98px) {
        .absensi-santri-page { --u:.75px; width:100%; margin:0; }
        .absensi-santri-page .page-header { height:auto; margin:0 0 16px; }
        .absensi-santri-page .filter-card { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:12px; height:auto; padding:16px; }
        .absensi-santri-page .filter-field.filter-field { width:100%; margin:0; }
        .absensi-santri-page .filter-actions-row { flex-wrap:wrap; }
        .absensi-santri-page .btn-tampilkan { width:100%; }
        .absensi-santri-page .search-box { flex-basis:100%; }
        .absensi-santri-page .jadwal-list { width:100%; margin:0; }
        .absensi-santri-page .jadwal-card { padding:14px 18px; }
        .absensi-santri-page .jadwal-info { gap:16px; }
        .absensi-santri-page .jadwal-info h3 { margin:0; }
    }
</style>

@php
    $kelasOptionsList = isset($kelasOptions)
        ? collect($kelasOptions)
        : \App\Models\Kelas::orderBy('nama_kelas')->pluck('nama_kelas');

    if ($kelasOptionsList->isEmpty() && isset($jadwals)) {
        $kelasOptionsList = $jadwals->pluck('kelas')->filter()->unique()->values();
    }

    if (isset($selectedKelas) && $selectedKelas !== 'Semua' && $selectedKelas !== '' && ! $kelasOptionsList->contains($selectedKelas)) {
        $kelasOptionsList = $kelasOptionsList->prepend($selectedKelas)->unique()->values();
    }
@endphp

<div class="absensi-santri-page">
    <div class="page-header">
        <a href="{{ route('admin.laporan') }}" class="back-btn" aria-label="Kembali ke laporan">
            <svg viewBox="425.50 164.50 35.00 31.00" style="width:calc(35.0 * var(--u));height:calc(31.0 * var(--u))" fill="none" aria-hidden="true"><path d="M459 180H427M441 194L427 180L441 166" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" stroke="#0C6B53"/><path d="M459 180H427M441 194L427 180L441 166" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" stroke="#0C6B53"/></svg>
        </a>
        <div>
            <h2>Absensi Santri</h2>
            <p>Kelola dan Lihat Data Kehadiran Santri</p>
        </div>
    </div>

    <form method="GET" action="{{ route('absensi.santri.index') }}">
        <div class="filter-card">
            <div class="filter-field">
                <label for="attendanceClassFilter">Kelas</label>
                <select id="attendanceClassFilter" name="kelas">
                    <option value="Semua" @selected($selectedKelas === 'Semua')>Semua Kelas</option>
                    @foreach ($kelasOptionsList as $kelasOption)
                        <option value="{{ $kelasOption }}" @selected($selectedKelas === $kelasOption)>{{ $kelasOption }}</option>
                    @endforeach
                </select>
            </div>
            <div class="filter-field">
                <label for="attendanceSubject">Mata Pelajaran</label>
                <select id="attendanceSubject" name="mata_pelajaran">
                    <option value="Semua" @selected($selectedMapel === 'Semua')>Semua Mata Pelajaran</option>
                    @foreach ($mapelOptions as $mapelOption)
                        <option value="{{ $mapelOption }}" @selected($selectedMapel === $mapelOption)>{{ $mapelOption }}</option>
                    @endforeach
                </select>
            </div>
            <div class="filter-field">
                <label for="attendanceHari">Hari</label>
                <select id="attendanceHari" name="hari">
                    <option value="Semua" @selected($selectedHari === 'Semua')>Semua Hari</option>
                    @foreach ($hariOptions as $hariOption)
                        <option value="{{ $hariOption }}" @selected($selectedHari === $hariOption)>{{ $hariOption }}</option>
                    @endforeach
                </select>
            </div>
            <div class="filter-field">
                <label for="attendanceSemester">Semester</label>
                <select id="attendanceSemester" name="semester">
                    <option value="Semua" @selected($selectedSemester === 'Semua')>Semua</option>
                    <option value="Ganjil" @selected($selectedSemester === 'Ganjil')>Ganjil</option>
                    <option value="Genap" @selected($selectedSemester === 'Genap')>Genap</option>
                </select>
            </div>
        </div>

        <div class="filter-actions-row">
            <div class="search-box">
                <span class="search-box-icon" aria-hidden="true">
                    <svg viewBox="426.34 423.35 32.76 32.75" style="width:calc(32.8 * var(--u));height:calc(32.8 * var(--u))" fill="none" aria-hidden="true"><path d="M446.574 445.387C444.271 447.227 441.352 448.115 438.415 447.869C435.478 447.624 432.746 446.263 430.781 444.066C428.816 441.869 427.767 439.003 427.849 436.057C427.931 433.111 429.138 430.308 431.222 428.224C433.306 426.14 436.109 424.933 439.055 424.851C442.001 424.769 444.867 425.819 447.064 427.783C449.26 429.748 450.621 432.48 450.867 435.417C451.113 438.354 450.225 441.273 448.385 443.576L457.193 452.382C457.319 452.5 457.42 452.641 457.49 452.798C457.56 452.956 457.598 453.125 457.601 453.297C457.604 453.469 457.572 453.64 457.508 453.8C457.443 453.959 457.347 454.104 457.225 454.226C457.104 454.348 456.959 454.443 456.799 454.508C456.64 454.572 456.469 454.604 456.297 454.601C456.125 454.598 455.955 454.56 455.798 454.49C455.641 454.42 455.499 454.319 455.382 454.193L446.574 445.387ZM433.034 442.718C431.78 441.464 430.926 439.867 430.58 438.128C430.234 436.389 430.411 434.586 431.089 432.947C431.767 431.309 432.916 429.908 434.389 428.922C435.863 427.936 437.597 427.409 439.37 427.408C441.143 427.407 442.877 427.931 444.352 428.915C445.828 429.899 446.978 431.299 447.658 432.936C448.339 434.574 448.518 436.376 448.174 438.116C447.831 439.856 446.979 441.454 445.727 442.71L445.718 442.718L445.71 442.725C444.027 444.404 441.747 445.346 439.37 445.345C436.993 445.344 434.714 444.399 433.034 442.718Z" fill-rule="evenodd" clip-rule="evenodd" fill="#465362"/></svg>
                </span>
                <input type="search" id="attendanceClass" placeholder="Cari Kelas..." aria-label="Cari kelas">
            </div>
            <button type="submit" class="btn-tampilkan">
                <svg viewBox="1176.50 421.50 33.00 37.00" style="width:calc(33.0 * var(--u));height:calc(37.0 * var(--u))" fill="none" aria-hidden="true"><path d="M1205.64 423.692C1197.24 422.769 1188.76 422.769 1180.37 423.692C1179.89 423.744 1179.44 423.92 1179.06 424.203C1178.68 424.485 1178.38 424.863 1178.2 425.297C1178.02 425.731 1177.96 426.205 1178.03 426.67C1178.1 427.134 1178.29 427.571 1178.59 427.936L1185.89 436.806C1187.99 439.347 1189.13 442.516 1189.13 445.784V451.766C1189.13 451.99 1189.18 452.211 1189.28 452.411C1189.39 452.611 1189.54 452.785 1189.72 452.918L1195.09 456.786C1195.25 456.907 1195.45 456.98 1195.66 456.996C1195.87 457.013 1196.07 456.973 1196.26 456.881C1196.44 456.788 1196.6 456.647 1196.71 456.473C1196.82 456.299 1196.87 456.099 1196.87 455.895V445.784C1196.88 442.515 1198.02 439.345 1200.11 436.804L1207.41 427.932C1207.71 427.567 1207.9 427.13 1207.97 426.666C1208.04 426.202 1207.98 425.729 1207.8 425.295C1207.62 424.861 1207.32 424.483 1206.94 424.201C1206.56 423.919 1206.11 423.744 1205.64 423.692Z" fill="white"/></svg>
                Tampilkan
            </button>
        </div>
    </form>

    <div class="jadwal-list" id="attendanceCardList">
        @forelse ($jadwals as $jadwal)
            <a href="{{ route('absensi.santri.detail', $jadwal->id) }}" class="jadwal-card" data-absensi-card>
                <div class="jadwal-info">
                    <div class="jadwal-icon">
                        <svg viewBox="456.16 552.01 47.92 38.94" style="width:calc(47.9 * var(--u));height:calc(38.9 * var(--u))" fill="none" aria-hidden="true"><path d="M472.26 578.22C472.092 578.22 471.924 578.244 471.764 578.296C470.854 578.592 469.898 578.781 468.89 578.781C467.883 578.781 466.926 578.592 466.016 578.296C465.856 578.244 465.689 578.22 465.521 578.22C461.165 578.22 457.636 581.763 457.659 586.125C457.669 587.968 459.185 589.451 461.029 589.451H476.752C478.596 589.451 480.111 587.968 480.121 586.125C480.144 581.763 476.616 578.22 472.26 578.22ZM468.89 575.974C472.612 575.974 475.629 572.957 475.629 569.235C475.629 565.513 472.612 562.496 468.89 562.496C465.169 562.496 462.152 565.513 462.152 569.235C462.152 572.957 465.169 575.974 468.89 575.974ZM499.214 553.512H472.26C470.402 553.512 468.89 555.073 468.89 556.992V560.25C470.534 560.25 472.056 560.726 473.383 561.5V558.004H498.091V578.22H493.598V573.727H484.614V578.22H479.262C480.603 579.391 481.587 580.938 482.048 582.712H499.214C501.072 582.712 502.583 581.15 502.583 579.231V556.992C502.583 555.073 501.072 553.512 499.214 553.512Z" fill="#0C6B53"/></svg>
                    </div>
                    <div>
                        <h3>{{ strtoupper($jadwal->kelas) }} - {{ strtoupper($jadwal->mata_pelajaran) }}</h3>
                        <div class="jadwal-meta">
                            <span>
                                <span class="jadwal-meta-icon">
                                    <svg viewBox="573.02 541.11 15.89 17.11" style="width:calc(15.9 * var(--u));height:calc(17.1 * var(--u))" fill="none" aria-hidden="true"><path opacity="0.2" d="M586.691 543.828H575.235C574.84 543.828 574.519 544.149 574.519 544.545V546.875C574.519 547.27 574.84 547.591 575.235 547.591H586.691C587.087 547.591 587.408 547.27 587.408 546.875V544.545C587.408 544.149 587.087 543.828 586.691 543.828Z" fill="#465362"/><path d="M576.669 543.828H585.257C586.445 543.828 587.408 544.791 587.408 545.978V554.567C587.408 555.754 586.445 556.717 585.257 556.717H576.669C575.481 556.717 574.519 555.754 574.519 554.567V545.978C574.519 544.791 575.481 543.828 576.669 543.828Z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="#465362"/><path d="M577.874 542.609V545.047M584.096 542.609V545.047M587.107 547.584H575.106" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="#465362"/><path d="M577.83 550.495C577.83 550.59 577.792 550.681 577.725 550.748C577.658 550.815 577.567 550.853 577.472 550.853C577.377 550.853 577.285 550.815 577.218 550.748C577.151 550.681 577.113 550.59 577.113 550.495C577.113 550.4 577.151 550.309 577.218 550.241C577.285 550.174 577.377 550.136 577.472 550.136C577.567 550.136 577.658 550.174 577.725 550.241C577.792 550.309 577.83 550.4 577.83 550.495ZM577.83 553.534C577.83 553.629 577.792 553.721 577.725 553.788C577.658 553.855 577.567 553.893 577.472 553.893C577.377 553.893 577.285 553.855 577.218 553.788C577.151 553.721 577.113 553.629 577.113 553.534C577.113 553.439 577.151 553.348 577.218 553.281C577.285 553.214 577.377 553.176 577.472 553.176C577.567 553.176 577.658 553.214 577.725 553.281C577.792 553.348 577.83 553.439 577.83 553.534ZM581.321 550.495C581.321 550.59 581.284 550.681 581.216 550.748C581.149 550.815 581.058 550.853 580.963 550.853C580.868 550.853 580.777 550.815 580.709 550.748C580.642 550.681 580.604 550.59 580.604 550.495C580.604 550.4 580.642 550.309 580.709 550.241C580.777 550.174 580.868 550.136 580.963 550.136C581.058 550.136 581.149 550.174 581.216 550.241C581.284 550.309 581.321 550.4 581.321 550.495ZM581.321 553.534C581.321 553.629 581.284 553.721 581.216 553.788C581.149 553.855 581.058 553.893 580.963 553.893C580.868 553.893 580.777 553.855 580.709 553.788C580.642 553.721 580.604 553.629 580.604 553.534C580.604 553.439 580.642 553.348 580.709 553.281C580.777 553.214 580.868 553.176 580.963 553.176C581.058 553.176 581.149 553.214 581.216 553.281C581.284 553.348 581.321 553.439 581.321 553.534ZM584.82 550.495C584.82 550.59 584.782 550.681 584.715 550.748C584.647 550.815 584.556 550.853 584.461 550.853C584.366 550.853 584.275 550.815 584.208 550.748C584.141 550.681 584.103 550.59 584.103 550.495C584.103 550.4 584.141 550.309 584.208 550.241C584.275 550.174 584.366 550.136 584.461 550.136C584.556 550.136 584.647 550.174 584.715 550.241C584.782 550.309 584.82 550.4 584.82 550.495Z" fill="#465362" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="#465362"/></svg>
                                </span>
                                {{ $jadwal->hari }}
                            </span>
                            <span>
                                <span class="jadwal-meta-icon">
                                    <svg viewBox="570.85 570.85 16.54 16.54" style="width:calc(16.5 * var(--u));height:calc(16.5 * var(--u))" fill="none" aria-hidden="true"><path d="M585.895 579.125C585.895 582.864 582.864 585.895 579.125 585.895C575.386 585.895 572.354 582.864 572.354 579.125C572.354 575.385 575.386 572.354 579.125 572.354C582.864 572.354 585.895 575.385 585.895 579.125Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="#465362"/><path d="M581.156 581.833L579.522 580.198C579.268 579.944 579.125 579.6 579.125 579.241V575.062" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="#465362"/></svg>
                                </span>
                                {{ $jadwal->waktu_mulai ? \Carbon\Carbon::parse($jadwal->waktu_mulai)->format('H.i') : '-' }} - {{ $jadwal->waktu_selesai ? \Carbon\Carbon::parse($jadwal->waktu_selesai)->format('H.i') : '-' }}
                            </span>
                            <span>
                                <span class="jadwal-meta-icon">
                                    <svg viewBox="572.75 595.00 16.50 18.00" style="width:calc(16.5 * var(--u));height:calc(18.0 * var(--u))" fill="none" aria-hidden="true"><path d="M581 596.5C580.005 596.5 579.052 596.895 578.348 597.598C577.645 598.302 577.25 599.255 577.25 600.25C577.25 601.245 577.645 602.198 578.348 602.902C579.052 603.605 580.005 604 581 604C581.995 604 582.948 603.605 583.652 602.902C584.355 602.198 584.75 601.245 584.75 600.25C584.75 599.255 584.355 598.302 583.652 597.598C582.948 596.895 581.995 596.5 581 596.5ZM575 611.5H587C587.413 611.5 587.75 611.163 587.75 610.75V610C587.75 607.105 585.395 604.75 582.5 604.75H579.5C576.605 604.75 574.25 607.105 574.25 610V610.75C574.25 611.163 574.587 611.5 575 611.5Z" fill="black"/></svg>
                                </span>
                                {{ $jadwal->guru }}
                            </span>
                        </div>
                    </div>
                </div>
                <span class="jadwal-arrow" aria-hidden="true">
                    <svg viewBox="1305.95 550.46 21.76 37.09" style="width:calc(21.8 * var(--u));height:calc(37.1 * var(--u))" fill="none" aria-hidden="true"><path d="M1307.45 554.749L1310.24 551.962L1325.43 567.147C1325.68 567.391 1325.87 567.68 1326.01 567.999C1326.14 568.317 1326.21 568.659 1326.21 569.004C1326.21 569.35 1326.14 569.691 1326.01 570.01C1325.87 570.329 1325.68 570.618 1325.43 570.861L1310.24 586.054L1307.46 583.268L1321.71 569.008L1307.45 554.749Z" fill="#465362"/></svg>
                </span>
            </a>
        @empty
            <div class="empty-card">Tidak ada jadwal untuk filter ini.</div>
        @endforelse

        @if ($jadwals->isNotEmpty())
            <div class="empty-card" id="emptySearchCard" style="display: none;">
                Kelas yang kamu cari tidak ditemukan.
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
    (() => {
        const searchInput = document.getElementById('attendanceClass');
        if (!searchInput) return;

        const cards = Array.from(document.querySelectorAll('[data-absensi-card]'));
        const emptySearchCard = document.getElementById('emptySearchCard');

        const filterCards = () => {
            const query = searchInput.value.trim().toLocaleLowerCase('id');
            let visibleCount = 0;

            cards.forEach((card) => {
                const match = query === '' || card.textContent.toLocaleLowerCase('id').includes(query);
                card.hidden = !match;
                if (match) visibleCount++;
            });

            if (emptySearchCard) {
                emptySearchCard.style.display = (visibleCount === 0 && cards.length > 0) ? 'block' : 'none';
            }
        };

        searchInput.addEventListener('input', filterCards);
    })();
</script>
@endpush
@endsection