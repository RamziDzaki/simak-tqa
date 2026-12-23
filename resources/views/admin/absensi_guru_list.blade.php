@extends('layouts.app')

@section('content')
@php
    $jadwalFilterOptions = \App\Models\Jadwal::query()
        ->whereNotNull('kelas')
        ->whereNotNull('mata_pelajaran')
        ->get(['kelas', 'mata_pelajaran', 'hari']);
    $kelasOptions = $jadwalFilterOptions->pluck('kelas')->filter()->unique()->sort()->values();
    $mapelOptions = $jadwalFilterOptions->pluck('mata_pelajaran')->filter()->unique()->sort()->values();
    $hariOptions = $jadwalFilterOptions->pluck('hari')->filter()->unique()->sort()->values();
    $selectedKelas = request()->query('kelas', $kelasOptions->first() ?? '');
    $selectedMapel = request()->query('mata_pelajaran', $mapelOptions->first() ?? '');
    $selectedHari = request()->query('hari', $hariOptions->first() ?? '');
@endphp

<style>
    .absensi-guru-page { --u:var(--u-figma); width:calc(1001 * var(--u)); min-width:0; margin:calc(13 * var(--u)) 0 0 calc(-14 * var(--u)); color:#182433; }
    .absensi-guru-page *, .absensi-guru-page *::before, .absensi-guru-page *::after { box-sizing:border-box; }
    .absensi-guru-page svg { display:block; flex:none; }
    .absensi-guru-page .page-header { display:flex; align-items:flex-start; gap:calc(10 * var(--u)); height:calc(113 * var(--u)); }
    .absensi-guru-page .back-btn { display:flex; flex:none; align-items:center; justify-content:center; width:calc(82 * var(--u)); height:calc(82 * var(--u)); border-radius:50%; background:#e5f4f1; color:#0c6b53; }
    .absensi-guru-page .back-btn svg { width:calc(34 * var(--u)); height:calc(30 * var(--u)); }
    .absensi-guru-page .page-header h2 { margin:calc(6 * var(--u)) 0 0; font-size:calc(36 * var(--u)); font-weight:700; line-height:1.15; }
    .absensi-guru-page .page-header p { margin:0; font-size:calc(20 * var(--u)); font-weight:600; line-height:1.4; }
    .absensi-guru-page .filter-card { display:grid; grid-template-columns:calc(262 * var(--u)) calc(186 * var(--u)) calc(194 * var(--u)) calc(179 * var(--u)); justify-content:start; align-content:start; column-gap:calc(34 * var(--u)); width:calc(998 * var(--u)); height:calc(140 * var(--u)); margin:0 0 calc(20 * var(--u)) calc(3 * var(--u)); padding:calc(25 * var(--u)) 0 0 calc(54 * var(--u)); border:1px solid #dce2e7; border-radius:calc(10 * var(--u)); background:#fff; box-shadow:0 calc(4 * var(--u)) calc(4 * var(--u)) rgba(97,181,92,.45); }
    .absensi-guru-page .filter-field:nth-child(3) { margin-left:0; }
    .absensi-guru-page .filter-field label { display:block; margin:0 0 calc(6 * var(--u)) calc(4 * var(--u)); font-size:calc(18 * var(--u)); font-weight:600; line-height:1.4; }
    .absensi-guru-page .filter-field select { width:100%; height:calc(51 * var(--u)); padding:0 calc(44 * var(--u)) 0 calc(14 * var(--u)); border:1px solid #dce2e7; border-radius:calc(10 * var(--u)); background-color:#fff; background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 26 15'%3E%3Cpath d='M2 2l11 11L24 2' fill='none' stroke='%23182433' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E"); background-repeat:no-repeat; background-position:right calc(14 * var(--u)) center; background-size:calc(25 * var(--u)) calc(14 * var(--u)); appearance:none; color:#182433; font:inherit; font-size:calc(20 * var(--u)); font-weight:600; text-overflow:ellipsis; }
    .absensi-guru-page .filter-field select:focus, .absensi-guru-page .search-input:focus { border-color:#0c6b53; outline:none; }
    .absensi-guru-page .filter-actions { display:flex; gap:calc(19 * var(--u)); margin:0 0 calc(21 * var(--u)) calc(3 * var(--u)); }
    .absensi-guru-page .search-wrap { position:relative; width:calc(695 * var(--u)); }
    .absensi-guru-page .search-wrap svg { position:absolute; top:50%; left:calc(23 * var(--u)); width:calc(31 * var(--u)); height:calc(31 * var(--u)); transform:translateY(-50%); color:#465362; pointer-events:none; }
    .absensi-guru-page .search-input { width:100%; height:calc(57 * var(--u)); padding:0 calc(14 * var(--u)) 0 calc(93 * var(--u)); border:1px solid #dce2e7; border-radius:calc(10 * var(--u)); background:#fff; font:inherit; font-size:calc(16 * var(--u)); }
    .absensi-guru-page .btn-tampilkan { display:flex; align-items:center; justify-content:center; gap:calc(26 * var(--u)); width:calc(282 * var(--u)); height:calc(57 * var(--u)); border:0; border-radius:calc(7 * var(--u)); background:#0c6b53; color:#fff; font:inherit; font-size:calc(18 * var(--u)); font-weight:600; }
    .absensi-guru-page .btn-tampilkan svg { width:calc(32 * var(--u)); height:calc(36 * var(--u)); }
    .absensi-guru-page .btn-tampilkan:hover { background:#0a5a46; }
    .absensi-guru-page .guru-list { display:flex; flex-direction:column; gap:calc(16 * var(--u)); width:calc(996 * var(--u)); }
    .absensi-guru-page .guru-card { display:flex; align-items:center; min-height:calc(180 * var(--u)); padding:calc(20 * var(--u)) calc(70 * var(--u)) calc(20 * var(--u)) calc(36 * var(--u)); border:1px solid #dce2e7; border-radius:calc(30 * var(--u)); background:#fff; box-shadow:0 calc(4 * var(--u)) calc(4 * var(--u)) rgba(97,181,92,.45); color:inherit; text-decoration:none; }
    .absensi-guru-page .guru-card:hover { background:#fbfdfc; }
    .absensi-guru-page .guru-card[hidden] { display:none; }
    .absensi-guru-page .avatar-circle { display:flex; flex:none; align-items:center; justify-content:center; width:calc(84 * var(--u)); height:calc(84 * var(--u)); border-radius:50%; background:#e5f4f1; color:#0c6b53; }
    .absensi-guru-page .avatar-circle svg { width:calc(49 * var(--u)); height:calc(39 * var(--u)); }
    .absensi-guru-page .guru-details { flex:1; min-width:0; margin-left:calc(51 * var(--u)); }
    .absensi-guru-page .guru-details h3 { margin:0 0 0 calc(26 * var(--u)); font-size:calc(20 * var(--u)); font-weight:700; line-height:1.4; }
    .absensi-guru-page .guru-meta { display:flex; flex-direction:column; font-size:calc(16 * var(--u)); font-weight:600; }
    .absensi-guru-page .guru-meta span { display:flex; align-items:center; gap:calc(10 * var(--u)); min-height:calc(24 * var(--u)); }
    .absensi-guru-page .guru-meta svg { width:calc(16 * var(--u)); height:calc(16 * var(--u)); color:#182433; }
    .absensi-guru-page .card-arrow { width:calc(22 * var(--u)); height:calc(38 * var(--u)); margin-left:auto; color:#465362; }
    .absensi-guru-page .empty-list { padding:calc(24 * var(--u)); border:1px solid #dce2e7; border-radius:calc(20 * var(--u)); background:#fff; color:#6b7280; text-align:center; }
    .absensi-guru-page .empty-search { display:none; }
    @media (max-width:1023.98px) {
        .absensi-guru-page { --u:.85px; width:100%; margin:0; }
        .absensi-guru-page .page-header { height:auto; margin-bottom:16px; }
        .absensi-guru-page .filter-card { grid-template-columns:repeat(2,minmax(0,1fr)); gap:12px; width:100%; height:auto; margin:0 0 12px; padding:16px; }
        .absensi-guru-page .filter-actions { flex-direction:column; gap:10px; margin:0 0 12px; }
        .absensi-guru-page .search-wrap, .absensi-guru-page .btn-tampilkan, .absensi-guru-page .guru-list { width:100%; }
        .absensi-guru-page .guru-card { padding:16px; border-radius:18px; }
        .absensi-guru-page .guru-details { margin-left:12px; }
    }
    @media (max-width:575.98px) { .absensi-guru-page .filter-card { grid-template-columns:minmax(0,1fr); } }
</style>

<div class="absensi-guru-page">
    <div class="page-header">
        <a href="{{ url('/admin/laporan') }}" class="back-btn" aria-label="Kembali ke Laporan">
            <svg viewBox="426.0 165.0 34.0 30.0" fill="none" aria-hidden="true"><path d="M459 180H427M441 194L427 180L441 166" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/></svg>
        </a>
        <div>
            <h2>Absensi Guru</h2>
            <p>Kelola dan Lihat Data Kehadiran Guru</p>
        </div>
    </div>

    <div class="filter-card">
        <div class="filter-field">
            <label for="guruClassFilter">Kelas</label>
            <select id="guruClassFilter">
                <option value="" @selected($selectedKelas === '')>Semua Kelas</option>
                @foreach ($kelasOptions as $kelasOption)
                    <option value="{{ $kelasOption }}" @selected($selectedKelas === $kelasOption)>{{ $kelasOption }}</option>
                @endforeach
            </select>
        </div>
        <div class="filter-field">
            <label for="guruSubjectFilter">Mata Pelajaran</label>
            <select id="guruSubjectFilter">
                <option value="" @selected($selectedMapel === '')>Semua Mata Pelajaran</option>
                @foreach ($mapelOptions as $mapelOption)
                    <option value="{{ $mapelOption }}" @selected($selectedMapel === $mapelOption)>{{ $mapelOption }}</option>
                @endforeach
            </select>
        </div>
        <div class="filter-field">
            <label for="guruDayFilter">Hari</label>
            <select id="guruDayFilter" aria-label="Hari (tampilan saja)">
                <option value="" @selected($selectedHari === '')>Semua Hari</option>
                @foreach ($hariOptions as $hariOption)
                    <option value="{{ $hariOption }}" @selected($selectedHari === $hariOption)>{{ $hariOption }}</option>
                @endforeach
            </select>
        </div>
        <div class="filter-field">
            <label for="guruSemesterFilter">Semester</label>
            <select id="guruSemesterFilter" aria-label="Semester (tampilan saja)">
                <option>Ganjil</option>
                <option>Genap</option>
            </select>
        </div>
    </div>

    <div class="filter-actions">
        <div class="search-wrap">
            <svg viewBox="426.8 423.8 31.8 31.8" fill="none" aria-hidden="true"><path d="M446.574 445.387C444.271 447.227 441.352 448.115 438.415 447.869C435.478 447.624 432.746 446.263 430.781 444.066C428.816 441.869 427.767 439.004 427.849 436.057C427.931 433.111 429.138 430.308 431.222 428.224C433.306 426.14 436.109 424.933 439.055 424.851C442.001 424.769 444.867 425.819 447.064 427.783C449.26 429.748 450.621 432.48 450.867 435.417C451.113 438.354 450.225 441.274 448.385 443.576L457.193 452.383C457.319 452.5 457.42 452.641 457.49 452.798C457.56 452.956 457.598 453.125 457.601 453.297C457.604 453.469 457.572 453.64 457.508 453.8C457.443 453.959 457.347 454.104 457.225 454.226C457.104 454.348 456.959 454.443 456.799 454.508C456.64 454.572 456.469 454.604 456.297 454.601C456.125 454.598 455.955 454.56 455.798 454.49C455.641 454.42 455.499 454.319 455.382 454.193L446.574 445.387ZM433.034 442.719C431.78 441.465 430.926 439.867 430.58 438.128C430.234 436.389 430.411 434.586 431.089 432.947C431.767 431.309 432.916 429.908 434.389 428.922C435.863 427.936 437.597 427.409 439.37 427.408C441.143 427.407 442.877 427.932 444.352 428.915C445.828 429.899 446.978 431.299 447.658 432.936C448.339 434.574 448.518 436.376 448.174 438.116C447.831 439.856 446.979 441.454 445.727 442.71L445.718 442.719L445.71 442.725C444.027 444.404 441.747 445.346 439.37 445.345C436.993 445.344 434.714 444.399 433.034 442.719Z" fill-rule="evenodd" clip-rule="evenodd" fill="currentColor"/></svg>
            <input id="guruSearch" class="search-input" type="search" placeholder="Cari Nama Guru..." aria-label="Cari Nama Guru">
        </div>
        <button id="applyGuruFilters" type="button" class="btn-tampilkan">
            <svg viewBox="1177.0 422.0 32.0 36.0" fill="none" aria-hidden="true"><path d="M1205.64 423.692C1197.24 422.769 1188.76 422.769 1180.37 423.692C1179.89 423.744 1179.44 423.92 1179.06 424.203C1178.68 424.485 1178.38 424.863 1178.2 425.297C1178.02 425.731 1177.96 426.205 1178.03 426.67C1178.1 427.134 1178.29 427.571 1178.59 427.936L1185.89 436.806C1187.99 439.347 1189.13 442.516 1189.13 445.784V451.766C1189.13 451.99 1189.18 452.211 1189.28 452.411C1189.39 452.611 1189.54 452.785 1189.72 452.918L1195.09 456.786C1195.25 456.907 1195.45 456.98 1195.66 456.996C1195.87 457.013 1196.07 456.973 1196.26 456.881C1196.44 456.788 1196.6 456.647 1196.71 456.473C1196.82 456.299 1196.87 456.099 1196.87 455.895V445.784C1196.88 442.515 1198.02 439.345 1200.11 436.804L1207.41 427.932C1207.71 427.567 1207.9 427.13 1207.97 426.666C1208.04 426.202 1207.98 425.729 1207.8 425.295C1207.62 424.861 1207.32 424.483 1206.94 424.201C1206.56 423.919 1206.11 423.744 1205.64 423.692Z" fill="currentColor"/></svg>Tampilkan
        </button>
    </div>

    <div class="guru-list" id="guruList">
        @forelse ($gurus as $guru)
            @php
                $jadwalsGuru = $jadwalsByGuru->get($guru->name, collect());
                $kelasGuru = $jadwalsGuru->pluck('kelas')->filter()->unique()->values();
                $mapelGuru = $jadwalsGuru->pluck('mata_pelajaran')->filter()->unique()->values();
                $hariGuru = $jadwalsGuru->pluck('hari')->filter()->unique()->values();
            @endphp
            <a
                href="{{ url('/admin/absensi-guru/'.$guru->id.'/detail') }}"
                class="guru-card"
                data-guru-card
                data-kelas="{{ $kelasGuru->toJson() }}"
                data-mapel="{{ $mapelGuru->toJson() }}"
                data-hari="{{ $hariGuru->toJson() }}"
            >
                <div class="avatar-circle"><svg viewBox="455.2 560.2 49.8 40.2" fill="none" aria-hidden="true"><path d="M471.756 587.448C471.578 587.448 471.399 587.474 471.229 587.53C470.261 587.844 469.243 588.046 468.171 588.046C467.1 588.046 466.082 587.844 465.113 587.53C464.943 587.474 464.765 587.448 464.587 587.448C459.952 587.448 456.197 591.218 456.222 595.859C456.232 597.82 457.845 599.398 459.807 599.398H476.536C478.498 599.398 480.111 597.82 480.121 595.859C480.146 591.218 476.391 587.448 471.756 587.448ZM468.171 585.058C472.131 585.058 475.341 581.848 475.341 577.888C475.341 573.929 472.131 570.719 468.171 570.719C464.212 570.719 461.002 573.929 461.002 577.888C461.002 581.848 464.212 585.058 468.171 585.058ZM500.435 561.159H471.756C469.779 561.159 468.171 562.821 468.171 564.863V568.329C469.921 568.329 471.54 568.835 472.951 569.658V565.939H499.24V587.448H494.461V582.668H484.901V587.448H479.207C480.633 588.695 481.68 590.341 482.171 592.228H500.435C502.412 592.228 504.02 590.566 504.02 588.524V564.863C504.02 562.821 502.412 561.159 500.435 561.159Z" fill="currentColor"/></svg></div>
                <div class="guru-details">
                    <h3 class="guru-name">{{ $guru->name }}</h3>
                    <div class="guru-meta">
                        @forelse ($jadwalsGuru as $jadwalGuru)
                            <span><svg viewBox="573.1 549.2 15.7 17.0" fill="none" aria-hidden="true"><path opacity="0.2" d="M587.057 551.486H574.868C574.447 551.486 574.105 551.828 574.105 552.249V554.728C574.105 555.149 574.447 555.491 574.868 555.491H587.057C587.478 555.491 587.82 555.149 587.82 554.728V552.249C587.82 551.828 587.478 551.486 587.057 551.486Z" fill="currentColor"/><path d="M576.394 551.486H585.531C586.795 551.486 587.82 552.511 587.82 553.774V562.912C587.82 564.176 586.795 565.2 585.531 565.2H576.394C575.13 565.2 574.105 564.176 574.105 562.912V553.774C574.105 552.511 575.13 551.486 576.394 551.486Z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/><path d="M577.675 550.19V552.783M584.295 550.19V552.783M587.499 555.483H574.73" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/><path d="M577.629 558.58C577.629 558.681 577.589 558.778 577.517 558.849C577.446 558.921 577.349 558.961 577.248 558.961C577.146 558.961 577.049 558.921 576.978 558.849C576.906 558.778 576.866 558.681 576.866 558.58C576.866 558.479 576.906 558.382 576.978 558.31C577.049 558.238 577.146 558.198 577.248 558.198C577.349 558.198 577.446 558.238 577.517 558.31C577.589 558.382 577.629 558.479 577.629 558.58ZM577.629 561.814C577.629 561.915 577.589 562.012 577.517 562.083C577.446 562.155 577.349 562.195 577.248 562.195C577.146 562.195 577.049 562.155 576.978 562.083C576.906 562.012 576.866 561.915 576.866 561.814C576.866 561.713 576.906 561.616 576.978 561.544C577.049 561.473 577.146 561.432 577.248 561.432C577.349 561.432 577.446 561.473 577.517 561.544C577.589 561.616 577.629 561.713 577.629 561.814ZM581.344 558.58C581.344 558.681 581.303 558.778 581.232 558.849C581.16 558.921 581.063 558.961 580.962 558.961C580.861 558.961 580.764 558.921 580.692 558.849C580.621 558.778 580.581 558.681 580.581 558.58C580.581 558.479 580.621 558.382 580.692 558.31C580.764 558.238 580.861 558.198 580.962 558.198C581.063 558.198 581.16 558.238 581.232 558.31C581.303 558.382 581.344 558.479 581.344 558.58ZM581.344 561.814C581.344 561.915 581.303 562.012 581.232 562.083C581.16 562.155 581.063 562.195 580.962 562.195C580.861 562.195 580.764 562.155 580.692 562.083C580.621 562.012 580.581 561.915 580.581 561.814C580.581 561.713 580.621 561.616 580.692 561.544C580.764 561.473 580.861 561.432 580.962 561.432C581.063 561.432 581.16 561.473 581.232 561.544C581.303 561.616 581.344 561.713 581.344 561.814ZM585.066 558.58C585.066 558.681 585.026 558.778 584.954 558.849C584.882 558.921 584.785 558.961 584.684 558.961C584.583 558.961 584.486 558.921 584.415 558.849C584.343 558.778 584.303 558.681 584.303 558.58C584.303 558.479 584.343 558.382 584.415 558.31C584.486 558.238 584.583 558.198 584.684 558.198C584.785 558.198 584.882 558.238 584.954 558.31C585.026 558.382 585.066 558.479 585.066 558.58Z" fill="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/></svg>{{ $jadwalGuru->hari }}</span>
                            <span><svg viewBox="573.2 575.6 16.2 14.2" fill="none" aria-hidden="true"><path d="M587.743 576.576H574.184V579.288H587.743V576.576ZM576.896 578.61H575.54V577.254H576.896V578.61ZM586.794 583.898C586.665 583.733 586.5 583.599 586.313 583.505C586.125 583.411 585.919 583.36 585.709 583.356H580.962C580.783 583.356 580.611 583.428 580.484 583.555C580.357 583.681 580.286 583.853 580.286 584.033V588.103C580.286 588.283 580.357 588.455 580.484 588.581C580.611 588.708 580.783 588.78 580.962 588.78H585.709C585.922 588.791 586.133 588.746 586.323 588.651C586.513 588.556 586.675 588.414 586.794 588.238L588.421 586.068L586.794 583.898ZM580.962 582H585.709C586.096 582.006 586.476 582.094 586.826 582.256C587.177 582.418 587.489 582.652 587.743 582.942V580.644H574.184V583.356H579.054C579.193 582.96 579.451 582.618 579.793 582.375C580.134 582.132 580.543 582.001 580.962 582ZM575.54 582.678V581.322H576.896V582.678H575.54ZM578.93 584.712H574.184V587.424H578.93V584.712ZM575.54 586.746V585.39H576.896V586.746H575.54Z" fill="currentColor"/></svg>{{ $jadwalGuru->kelas }}</span>
                            <span><svg viewBox="572.6 597.4 14.7 17.3" fill="none" aria-hidden="true"><path d="M578.89 598.516C578.963 598.457 579.048 598.414 579.139 598.392C579.23 598.369 579.325 598.367 579.417 598.385L585.774 599.657C585.918 599.685 586.047 599.763 586.14 599.877C586.234 599.99 586.285 600.133 586.285 600.279V611.717C586.285 611.864 586.234 612.006 586.14 612.12C586.047 612.233 585.918 612.311 585.774 612.34L579.417 613.611C579.325 613.629 579.23 613.627 579.139 613.604C579.048 613.582 578.963 613.539 578.89 613.479C578.817 613.42 578.759 613.345 578.718 613.26C578.678 613.175 578.657 613.082 578.657 612.988V599.008M582.471 605.997C582.471 605.829 582.404 605.667 582.285 605.548C582.166 605.429 582.004 605.362 581.835 605.362C581.667 605.362 581.505 605.429 581.386 605.548C581.267 605.667 581.2 605.829 581.2 605.997C581.2 606.166 581.267 606.328 581.386 606.447C581.505 606.566 581.667 606.633 581.835 606.633C582.004 606.633 582.166 606.566 582.285 606.447C582.404 606.328 582.471 606.166 582.471 605.997ZM577.386 599.644H574.208C574.039 599.644 573.878 599.711 573.758 599.83C573.639 599.949 573.572 600.111 573.572 600.279V611.717C573.572 611.885 573.639 612.047 573.758 612.166C573.878 612.285 574.039 612.352 574.208 612.352H577.386V599.644ZM578.89 598.516C578.817 598.576 578.758 598.651 578.718 598.736C578.678 598.821 578.657 598.914 578.657 599.008L578.89 598.516Z" fill="currentColor"/></svg>{{ $jadwalGuru->mata_pelajaran }}</span>
                            <span><svg viewBox="573.3 621.3 16.4 16.4" fill="none" aria-hidden="true"><path d="M588.683 629.5C588.683 633.478 585.458 636.704 581.479 636.704C577.501 636.704 574.275 633.478 574.275 629.5C574.275 625.522 577.501 622.296 581.479 622.296C585.458 622.296 588.683 625.522 588.683 629.5Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/><path d="M583.641 632.381L581.902 630.643C581.631 630.372 581.48 630.006 581.479 629.624V625.178" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/></svg>{{ \Carbon\Carbon::parse($jadwalGuru->waktu_mulai)->format('H.i') }} - {{ \Carbon\Carbon::parse($jadwalGuru->waktu_selesai)->format('H.i') }}</span>
                        @empty
                            <span><svg viewBox="573.1 549.2 15.7 17.0" fill="none" aria-hidden="true"><path opacity="0.2" d="M587.057 551.486H574.868C574.447 551.486 574.105 551.828 574.105 552.249V554.728C574.105 555.149 574.447 555.491 574.868 555.491H587.057C587.478 555.491 587.82 555.149 587.82 554.728V552.249C587.82 551.828 587.478 551.486 587.057 551.486Z" fill="currentColor"/><path d="M576.394 551.486H585.531C586.795 551.486 587.82 552.511 587.82 553.774V562.912C587.82 564.176 586.795 565.2 585.531 565.2H576.394C575.13 565.2 574.105 564.176 574.105 562.912V553.774C574.105 552.511 575.13 551.486 576.394 551.486Z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/><path d="M577.675 550.19V552.783M584.295 550.19V552.783M587.499 555.483H574.73" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/><path d="M577.629 558.58C577.629 558.681 577.589 558.778 577.517 558.849C577.446 558.921 577.349 558.961 577.248 558.961C577.146 558.961 577.049 558.921 576.978 558.849C576.906 558.778 576.866 558.681 576.866 558.58C576.866 558.479 576.906 558.382 576.978 558.31C577.049 558.238 577.146 558.198 577.248 558.198C577.349 558.198 577.446 558.238 577.517 558.31C577.589 558.382 577.629 558.479 577.629 558.58ZM577.629 561.814C577.629 561.915 577.589 562.012 577.517 562.083C577.446 562.155 577.349 562.195 577.248 562.195C577.146 562.195 577.049 562.155 576.978 562.083C576.906 562.012 576.866 561.915 576.866 561.814C576.866 561.713 576.906 561.616 576.978 561.544C577.049 561.473 577.146 561.432 577.248 561.432C577.349 561.432 577.446 561.473 577.517 561.544C577.589 561.616 577.629 561.713 577.629 561.814ZM581.344 558.58C581.344 558.681 581.303 558.778 581.232 558.849C581.16 558.921 581.063 558.961 580.962 558.961C580.861 558.961 580.764 558.921 580.692 558.849C580.621 558.778 580.581 558.681 580.581 558.58C580.581 558.479 580.621 558.382 580.692 558.31C580.764 558.238 580.861 558.198 580.962 558.198C581.063 558.198 581.16 558.238 581.232 558.31C581.303 558.382 581.344 558.479 581.344 558.58ZM581.344 561.814C581.344 561.915 581.303 562.012 581.232 562.083C581.16 562.155 581.063 562.195 580.962 562.195C580.861 562.195 580.764 562.155 580.692 562.083C580.621 562.012 580.581 561.915 580.581 561.814C580.581 561.713 580.621 561.616 580.692 561.544C580.764 561.473 580.861 561.432 580.962 561.432C581.063 561.432 581.16 561.473 581.232 561.544C581.303 561.616 581.344 561.713 581.344 561.814ZM585.066 558.58C585.066 558.681 585.026 558.778 584.954 558.849C584.882 558.921 584.785 558.961 584.684 558.961C584.583 558.961 584.486 558.921 584.415 558.849C584.343 558.778 584.303 558.681 584.303 558.58C584.303 558.479 584.343 558.382 584.415 558.31C584.486 558.238 584.583 558.198 584.684 558.198C584.785 558.198 584.882 558.238 584.954 558.31C585.026 558.382 585.066 558.479 585.066 558.58Z" fill="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/></svg>Belum ada jadwal</span>
                        @endforelse
                    </div>
                </div>
                <svg class="card-arrow" viewBox="1305.9 560.4 22.0 38.3" fill="none" aria-hidden="true"><path d="M1306.86 564.402L1309.83 561.438L1325.99 577.595C1326.25 577.853 1326.45 578.161 1326.6 578.5C1326.74 578.839 1326.81 579.203 1326.81 579.57C1326.81 579.938 1326.74 580.301 1326.6 580.64C1326.45 580.98 1326.25 581.287 1325.99 581.546L1309.83 597.711L1306.86 594.747L1322.03 579.575L1306.86 564.402Z" fill="currentColor"/></svg>
            </a>
        @empty
            <div class="empty-list">Belum ada data guru.</div>
        @endforelse
        <div class="empty-list empty-search" id="emptyGuruSearch">Tidak ada guru yang cocok dengan pencarian.</div>
    </div>
</div>

@push('scripts')
<script>
    (() => {
        const cards = Array.from(document.querySelectorAll('[data-guru-card]'));
        const search = document.getElementById('guruSearch');
        const classFilter = document.getElementById('guruClassFilter');
        const subjectFilter = document.getElementById('guruSubjectFilter');
        const dayFilter = document.getElementById('guruDayFilter');
        const emptySearch = document.getElementById('emptyGuruSearch');
        const parseList = (value) => {
            try {
                const parsed = JSON.parse(value || '[]');
                return Array.isArray(parsed) ? parsed : [];
            } catch {
                return [];
            }
        };

        document.getElementById('applyGuruFilters').addEventListener('click', () => {
            const query = search.value.trim().toLocaleLowerCase('id');
            let visibleCount = 0;

            cards.forEach((card) => {
                const nameMatches = card.querySelector('.guru-name').textContent.toLocaleLowerCase('id').includes(query);
                const classMatches = !classFilter.value || parseList(card.dataset.kelas).includes(classFilter.value);
                const subjectMatches = !subjectFilter.value || parseList(card.dataset.mapel).includes(subjectFilter.value);
                const dayMatches = !dayFilter.value || parseList(card.dataset.hari).includes(dayFilter.value);
                const visible = nameMatches && classMatches && subjectMatches && dayMatches;

                card.hidden = !visible;
                if (visible) visibleCount++;
            });

            emptySearch.style.display = cards.length > 0 && visibleCount === 0 ? 'block' : 'none';
        });
    })();
</script>
@endpush
@endsection