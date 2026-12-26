@extends('layouts.guru')

@section('content')
<style>
    /* ==================== Desktop - 21 Jadwal Mengajar ==================== */
    .jadwal-mengajar-page { --u:var(--u-figma); width:calc(963 * var(--u)); margin:calc(13 * var(--u)) 0 0 calc(1 * var(--u)); color:#182433; }
    .jadwal-mengajar-page *, .jadwal-mengajar-page *::before, .jadwal-mengajar-page *::after { box-sizing:border-box; }
    .jadwal-mengajar-page h2, .jadwal-mengajar-page h3, .jadwal-mengajar-page p { margin:0; }
    .jadwal-mengajar-page svg { display:block; flex:none; }
    .jadwal-mengajar-page .page-header { display:flex; gap:calc(9 * var(--u)); height:calc(110 * var(--u)); margin-left:calc(-14 * var(--u)); }
    .jadwal-mengajar-page .icon-box { display:flex; flex:none; align-items:center; justify-content:center; width:calc(83 * var(--u)); height:calc(83 * var(--u)); border-radius:50%; background:#e5f4f1; color:#0c6b53; }
    .jadwal-mengajar-page .page-header h2 { margin-top:calc(2 * var(--u)); font-size:calc(35 * var(--u)); font-weight:700; line-height:1.2; }
    .jadwal-mengajar-page .page-header p { font-size:calc(20 * var(--u)); font-weight:600; line-height:1.3; }
    .jadwal-mengajar-page .section-title { margin:0 0 calc(18 * var(--u)) calc(3 * var(--u)); font-size:calc(25 * var(--u)); font-weight:600; line-height:1.3; }
    .jadwal-mengajar-page .search-row { display:flex; align-items:center; height:calc(57 * var(--u)); margin-bottom:calc(29 * var(--u)); padding-left:calc(23 * var(--u)); border:1px solid #dce2e7; border-radius:calc(10 * var(--u)); background:#fff; color:#465362; }
    .jadwal-mengajar-page .search-row:focus-within { border-color:#0c6b53; }
    .jadwal-mengajar-page .search-row input { flex:1; min-width:0; height:100%; padding:0 calc(14 * var(--u)) 0 calc(37 * var(--u)); border:0; outline:none; background:transparent; color:#182433; font-family:inherit; font-size:calc(16 * var(--u)); font-weight:500; }
    .jadwal-mengajar-page .search-row input::placeholder { color:#647182; opacity:1; }
    .jadwal-mengajar-page .cards-list { display:flex; flex-direction:column; gap:calc(8 * var(--u)); }
    .jadwal-mengajar-page .schedule-card { display:flex; align-items:center; min-height:calc(130 * var(--u)); padding:calc(8 * var(--u)) calc(27 * var(--u)) calc(8 * var(--u)) calc(32 * var(--u)); border:1px solid #dce2e7; border-radius:calc(30 * var(--u)); background:#fff; box-shadow:0 calc(4 * var(--u)) calc(4 * var(--u)) rgba(97,181,92,.5); color:inherit; text-decoration:none; }
    .jadwal-mengajar-page .schedule-card:hover { color:inherit; box-shadow:0 calc(6 * var(--u)) calc(8 * var(--u)) rgba(97,181,92,.6); }
    .jadwal-mengajar-page .card-icon { display:flex; flex:none; align-items:center; justify-content:center; width:calc(71 * var(--u)); height:calc(71 * var(--u)); border-radius:50%; background:#e5f4f1; color:#0c6b53; }
    .jadwal-mengajar-page .card-info { flex:1; min-width:0; padding:0 calc(24 * var(--u)) 0 calc(25 * var(--u)); }
    .jadwal-mengajar-page .card-class { font-size:calc(20 * var(--u)); font-weight:700; line-height:calc(27 * var(--u)); text-transform:uppercase; overflow-wrap:anywhere; }
    .jadwal-mengajar-page .card-meta { display:flex; flex-direction:column; }
    .jadwal-mengajar-page .meta-row { display:flex; align-items:center; gap:calc(12 * var(--u)); font-size:calc(16 * var(--u)); font-weight:600; line-height:calc(24 * var(--u)); }
    .jadwal-mengajar-page .meta-icon { display:flex; flex:none; align-items:center; justify-content:center; width:calc(19 * var(--u)); height:calc(19 * var(--u)); color:#182433; }
    .jadwal-mengajar-page .card-time-status { display:flex; flex:none; flex-direction:column; align-items:center; gap:calc(8 * var(--u)); width:calc(180 * var(--u)); margin-top:calc(-3 * var(--u)); }
    .jadwal-mengajar-page .card-time { font-size:calc(16 * var(--u)); font-weight:600; line-height:calc(22 * var(--u)); }
    .jadwal-mengajar-page .card-status { display:flex; align-items:center; justify-content:center; gap:calc(12 * var(--u)); width:calc(180 * var(--u)); height:calc(30 * var(--u)); border-radius:calc(15 * var(--u)); font-size:calc(11 * var(--u)); font-weight:600; white-space:nowrap; }
    .jadwal-mengajar-page .status-dot { width:calc(7 * var(--u)); height:calc(7 * var(--u)); border-radius:50%; background:currentColor; }
    .jadwal-mengajar-page .status-running { background:#e6f8ec; color:#096147; }
    .jadwal-mengajar-page .status-finished { background:#eef1f4; color:#465362; }
    .jadwal-mengajar-page .status-pending { background:#fee2e2; color:#ea4335; }
    .jadwal-mengajar-page .card-arrow { display:flex; flex:none; justify-content:flex-end; width:calc(48 * var(--u)); margin-top:calc(-14 * var(--u)); color:#465362; }
    .jadwal-mengajar-page .empty-state { padding:calc(24 * var(--u)); color:#666; text-align:center; }
    @media (max-width:1023.98px) {
        .jadwal-mengajar-page { --u:.85px; width:100%; margin:0; }
        .jadwal-mengajar-page .page-header { height:auto; margin:0 0 16px; }
        .jadwal-mengajar-page .schedule-card { flex-wrap:wrap; gap:8px; padding:14px; border-radius:18px; }
        .jadwal-mengajar-page .card-info { flex:1 1 60%; padding:0 0 0 12px; }
        .jadwal-mengajar-page .card-arrow { display:none; }
        .jadwal-mengajar-page .card-time-status { margin:0 auto; }
    }
</style>

<div class="jadwal-mengajar-page">
    <!-- Page Header -->
    <div class="page-header">
        <div class="icon-box">
            <svg class="head-ic" viewBox="422.63 159.63 46.38 46.38" fill="none" aria-hidden="true" style="width:calc(46.4 * var(--u));height:calc(46.4 * var(--u))"><path d="M454.094 176.188C458.047 176.188 461.839 177.758 464.634 180.553C467.43 183.349 469 187.14 469 191.094C469 195.047 467.43 198.839 464.634 201.634C461.839 204.43 458.047 206 454.094 206C450.14 206 446.349 204.43 443.553 201.634C440.758 198.839 439.188 195.047 439.188 191.094C439.188 187.14 440.758 183.349 443.553 180.553C446.349 177.758 450.14 176.188 454.094 176.188ZM454.094 159.625C456.29 159.625 458.396 160.497 459.949 162.051C461.503 163.604 462.375 165.71 462.375 167.906V174.862C461.316 174.323 460.206 173.888 459.062 173.564V167.906C459.062 166.588 458.539 165.325 457.607 164.393C456.675 163.461 455.412 162.938 454.094 162.938H430.906C429.588 162.938 428.325 163.461 427.393 164.393C426.461 165.325 425.938 166.588 425.938 167.906V191.094C425.938 192.412 426.461 193.675 427.393 194.607C428.325 195.539 429.588 196.062 430.906 196.062H436.564C436.893 197.22 437.328 198.324 437.869 199.375H430.906C428.71 199.375 426.604 198.503 425.051 196.949C423.497 195.396 422.625 193.29 422.625 191.094V167.906C422.625 165.71 423.497 163.604 425.051 162.051C426.604 160.497 428.71 159.625 430.906 159.625H454.094ZM454.094 182.812C453.654 182.812 453.233 182.987 452.923 183.298C452.612 183.608 452.438 184.029 452.438 184.469V191.094C452.438 191.533 452.612 191.954 452.923 192.265C453.233 192.576 453.654 192.75 454.094 192.75H459.062C459.502 192.75 459.923 192.576 460.234 192.265C460.544 191.954 460.719 191.533 460.719 191.094C460.719 190.654 460.544 190.233 460.234 189.923C459.923 189.612 459.502 189.438 459.062 189.438H455.75V184.469C455.75 184.029 455.576 183.608 455.265 183.298C454.954 182.987 454.533 182.812 454.094 182.812ZM436.564 186.125C436.258 187.208 436.053 188.317 435.951 189.438H434.219C433.779 189.438 433.358 189.263 433.048 188.952C432.737 188.642 432.562 188.221 432.562 187.781C432.562 187.342 432.737 186.921 433.048 186.61C433.358 186.299 433.779 186.125 434.219 186.125H436.564ZM441.599 177.844C440.548 178.834 439.618 179.946 438.83 181.156H434.219C433.779 181.156 433.358 180.982 433.048 180.671C432.737 180.361 432.562 179.939 432.562 179.5C432.562 179.061 432.737 178.639 433.048 178.329C433.358 178.018 433.779 177.844 434.219 177.844H441.599ZM450.781 169.562C451.221 169.562 451.642 169.737 451.952 170.048C452.263 170.358 452.438 170.779 452.438 171.219C452.438 171.658 452.263 172.079 451.952 172.39C451.642 172.701 451.221 172.875 450.781 172.875H434.219C433.779 172.875 433.358 172.701 433.048 172.39C432.737 172.079 432.562 171.658 432.562 171.219C432.562 170.779 432.737 170.358 433.048 170.048C433.358 169.737 433.779 169.562 434.219 169.562H450.781Z" fill="#0C6B53"/></svg>
        </div>
        <div class="title-block">
            <h2>Jadwal Mengajar</h2>
            <p>Kelola Jadwal mengajar anda di TQA Darussalam....</p>
        </div>
    </div>

    <!-- Section Title -->
    <h3 class="section-title">Kelas dan Jadwal Mengajar</h3>

    <!-- Search Bar -->
    <div class="search-row">
        <svg class="search-ic" viewBox="440.85 310.85 29.76 29.75" fill="none" aria-hidden="true" style="width:calc(29.8 * var(--u));height:calc(29.8 * var(--u))"><path d="M459.574 331.387C457.272 333.226 454.352 334.115 451.415 333.869C448.478 333.623 445.747 332.262 443.782 330.066C441.817 327.869 440.768 325.003 440.85 322.057C440.932 319.111 442.139 316.308 444.223 314.224C446.307 312.14 449.11 310.933 452.056 310.851C455.002 310.769 457.868 311.818 460.064 313.783C462.261 315.748 463.622 318.48 463.868 321.417C464.113 324.354 463.225 327.273 461.385 329.576L470.193 338.382C470.319 338.5 470.42 338.641 470.49 338.798C470.56 338.955 470.598 339.125 470.601 339.297C470.604 339.469 470.572 339.64 470.508 339.8C470.444 339.959 470.348 340.104 470.226 340.226C470.104 340.347 469.959 340.443 469.8 340.508C469.64 340.572 469.469 340.604 469.297 340.601C469.125 340.598 468.956 340.56 468.799 340.49C468.641 340.42 468.5 340.319 468.383 340.193L459.574 331.387ZM446.034 328.718C444.78 327.464 443.926 325.867 443.58 324.128C443.234 322.388 443.411 320.586 444.089 318.947C444.767 317.309 445.916 315.908 447.39 314.922C448.864 313.936 450.597 313.409 452.37 313.408C454.144 313.407 455.878 313.931 457.353 314.915C458.828 315.899 459.979 317.298 460.659 318.936C461.339 320.574 461.519 322.376 461.175 324.116C460.831 325.855 459.979 327.454 458.727 328.71L458.719 328.718L458.71 328.725C457.027 330.404 454.747 331.346 452.371 331.345C449.994 331.343 447.715 330.399 446.034 328.718Z" fill-rule="evenodd" clip-rule="evenodd" fill="#465362"/></svg>
        <input type="search" id="jadwalSearch" placeholder="Cari Kelas..." aria-label="Cari kelas">
    </div>

    <!-- Schedule Cards -->
    <div class="cards-list" id="jadwalCards">
        @forelse($jadwals as $j)
            @php
                $roomParts = explode(' - ', (string) ($j->ruangan ?? 'R1 - Dalam Masjid'), 2);
                $tanggalJadwal = $j->tanggal_jadwal instanceof \Carbon\Carbon
                    ? $j->tanggal_jadwal->copy()->startOfDay()
                    : \Carbon\Carbon::parse($j->tanggal_jadwal)->startOfDay();
                $mulai = $tanggalJadwal->copy()->setTimeFromTimeString($j->waktu_mulai);
                $selesai = $tanggalJadwal->copy()->setTimeFromTimeString($j->waktu_selesai);
                $sekarang = \Carbon\Carbon::now();
                $statusJadwal = $sekarang->lt($mulai)
                    ? ['Belum Dimulai', 'status-pending']
                    : ($sekarang->lte($selesai)
                        ? ['Sedang Berlangsung', 'status-running']
                        : ['Selesai', 'status-finished']);
            @endphp
            <a href="{{ url('/guru/jadwal/'.$j->id.'/pertemuan') }}" class="schedule-card">
                <!-- Left Icon -->
                <div class="card-icon"><svg class="door-ic" viewBox="468.31 429.88 34.38 41.24" fill="none" aria-hidden="true" style="width:calc(34.4 * var(--u));height:calc(41.2 * var(--u))"><path d="M482.692 430.263C482.888 430.102 483.118 429.987 483.365 429.926C483.612 429.865 483.869 429.859 484.118 429.909L501.306 433.347C501.695 433.425 502.046 433.635 502.298 433.942C502.549 434.249 502.687 434.634 502.688 435.031V465.958C502.687 466.356 502.549 466.74 502.298 467.047C502.046 467.355 501.695 467.565 501.306 467.643L484.118 471.08C483.869 471.13 483.612 471.124 483.365 471.062C483.118 471.001 482.889 470.885 482.692 470.724C482.495 470.563 482.337 470.36 482.228 470.131C482.119 469.901 482.063 469.65 482.062 469.396V431.594M492.375 450.493C492.375 450.037 492.194 449.6 491.872 449.278C491.549 448.955 491.112 448.774 490.656 448.774C490.2 448.774 489.763 448.955 489.441 449.278C489.119 449.6 488.938 450.037 488.938 450.493C488.938 450.949 489.119 451.386 489.441 451.708C489.763 452.031 490.2 452.212 490.656 452.212C491.112 452.212 491.549 452.031 491.872 451.708C492.194 451.386 492.375 450.949 492.375 450.493ZM478.625 433.312H470.031C469.575 433.312 469.138 433.493 468.816 433.816C468.494 434.138 468.312 434.575 468.312 435.031V465.958C468.312 466.414 468.494 466.851 468.816 467.174C469.138 467.496 469.575 467.677 470.031 467.677H478.625V433.312ZM482.692 430.263C482.495 430.425 482.336 430.628 482.227 430.858C482.119 431.088 482.062 431.339 482.062 431.594L482.692 430.263Z" fill="#0C6B53"/></svg></div>

                <!-- Class Info -->
                <div class="card-info">
                    <div class="card-class">{{ mb_strtoupper($j->kelas) }}</div>
                    <div class="card-meta">
                        <!-- Row 1: Date -->
                        <div class="meta-row">
                            <span class="meta-icon" aria-hidden="true">
                                <svg class="meta-ic" viewBox="544.51 432.57 14.98 16.26" fill="none" aria-hidden="true" style="width:calc(15.0 * var(--u));height:calc(16.3 * var(--u))"><path opacity="0.2" d="M557.993 434.595H546.008C545.593 434.595 545.258 434.931 545.258 435.345V437.782C545.258 438.196 545.593 438.532 546.008 438.532H557.993C558.407 438.532 558.743 438.196 558.743 437.782V435.345C558.743 434.931 558.407 434.595 557.993 434.595Z" fill="#465362"/><path d="M547.508 434.595H556.493C557.735 434.595 558.743 435.602 558.743 436.845V445.83C558.743 447.072 557.735 448.08 556.493 448.08H547.508C546.265 448.08 545.258 447.072 545.258 445.83V436.845C545.258 435.602 546.265 434.595 547.508 434.595Z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="#465362"/><path d="M548.768 433.32V435.87M555.278 433.32V435.87M558.428 438.525H545.873" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="#465362"/><path d="M548.723 441.57C548.723 441.669 548.683 441.765 548.613 441.835C548.542 441.905 548.447 441.945 548.348 441.945C548.248 441.945 548.153 441.905 548.082 441.835C548.012 441.765 547.973 441.669 547.973 441.57C547.973 441.47 548.012 441.375 548.082 441.305C548.153 441.234 548.248 441.195 548.348 441.195C548.447 441.195 548.542 441.234 548.613 441.305C548.683 441.375 548.723 441.47 548.723 441.57ZM548.723 444.75C548.723 444.849 548.683 444.945 548.613 445.015C548.542 445.085 548.447 445.125 548.348 445.125C548.248 445.125 548.153 445.085 548.082 445.015C548.012 444.945 547.973 444.849 547.973 444.75C547.973 444.65 548.012 444.555 548.082 444.485C548.153 444.414 548.248 444.375 548.348 444.375C548.447 444.375 548.542 444.414 548.613 444.485C548.683 444.555 548.723 444.65 548.723 444.75ZM552.375 441.57C552.375 441.669 552.336 441.765 552.265 441.835C552.195 441.905 552.1 441.945 552 441.945C551.901 441.945 551.805 441.905 551.735 441.835C551.665 441.765 551.625 441.669 551.625 441.57C551.625 441.47 551.665 441.375 551.735 441.305C551.805 441.234 551.901 441.195 552 441.195C552.1 441.195 552.195 441.234 552.265 441.305C552.336 441.375 552.375 441.47 552.375 441.57ZM552.375 444.75C552.375 444.849 552.336 444.945 552.265 445.015C552.195 445.085 552.1 445.125 552 445.125C551.901 445.125 551.805 445.085 551.735 445.015C551.665 444.945 551.625 444.849 551.625 444.75C551.625 444.65 551.665 444.555 551.735 444.485C551.805 444.414 551.901 444.375 552 444.375C552.1 444.375 552.195 444.414 552.265 444.485C552.336 444.555 552.375 444.65 552.375 444.75ZM556.035 441.57C556.035 441.669 555.996 441.765 555.925 441.835C555.855 441.905 555.76 441.945 555.66 441.945C555.561 441.945 555.465 441.905 555.395 441.835C555.325 441.765 555.285 441.669 555.285 441.57C555.285 441.47 555.325 441.375 555.395 441.305C555.465 441.234 555.561 441.195 555.66 441.195C555.76 441.195 555.855 441.234 555.925 441.305C555.996 441.375 556.035 441.47 556.035 441.57Z" fill="#465362" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="#465362"/></svg>
                            </span>
                            <span>{{ $j->tanggal_jadwal->locale('id')->isoFormat('dddd, D MMM Y') }}</span>
                        </div>
                        <!-- Row 2: Mata Pelajaran -->
                        <div class="meta-row">
                            <span class="meta-icon" aria-hidden="true"><svg class="meta-ic" viewBox="546.33 458.67 14 12" fill="none" aria-hidden="true" style="width:calc(14.0 * var(--u));height:calc(12.0 * var(--u))"><path d="M559.667 458.667H546.333V461.333H559.667V458.667ZM549 460.667H547.667V459.333H549V460.667ZM558.733 465.867C558.606 465.704 558.444 465.572 558.26 465.48C558.075 465.388 557.873 465.338 557.667 465.333H552.999C552.822 465.334 552.653 465.404 552.529 465.528C552.404 465.653 552.334 465.822 552.333 465.999V470.001C552.334 470.178 552.404 470.347 552.529 470.471C552.653 470.596 552.822 470.666 552.999 470.667H557.667C557.875 470.677 558.083 470.633 558.27 470.54C558.457 470.446 558.616 470.306 558.733 470.133L560.333 468L558.733 465.867ZM552.999 464H557.667C558.046 464.006 558.42 464.092 558.765 464.251C559.109 464.411 559.416 464.641 559.667 464.927V462.667H546.333V465.333H551.123C551.259 464.944 551.513 464.607 551.849 464.368C552.185 464.13 552.586 464.001 552.999 464ZM547.667 464.667V463.333H549V464.667H547.667ZM551 466.667H546.333V469.333H551V466.667ZM547.667 468.667V467.333H549V468.667H547.667Z" fill="black"/></svg></span>
                            <span>{{ $j->mata_pelajaran }}</span>
                        </div>
                        <!-- Row 3: Room -->
                        <div class="meta-row">
                            <span class="meta-icon" aria-hidden="true">
                                <svg class="meta-ic" viewBox="548.38 480.25 11.25 13.5" fill="none" aria-hidden="true" style="width:calc(11.2 * var(--u));height:calc(13.5 * var(--u))"><path d="M553.081 480.377C553.145 480.324 553.221 480.287 553.301 480.267C553.382 480.247 553.466 480.245 553.548 480.261L559.173 481.386C559.3 481.412 559.415 481.48 559.497 481.581C559.58 481.681 559.625 481.807 559.625 481.937V492.059C559.625 492.189 559.58 492.315 559.497 492.415C559.415 492.516 559.3 492.585 559.173 492.61L553.548 493.735C553.466 493.751 553.382 493.749 553.301 493.729C553.221 493.709 553.145 493.671 553.081 493.619C553.017 493.566 552.965 493.5 552.929 493.424C552.894 493.349 552.875 493.267 552.875 493.184V480.812M556.25 486.998C556.25 486.848 556.191 486.705 556.085 486.6C555.98 486.494 555.837 486.435 555.688 486.435C555.538 486.435 555.395 486.494 555.29 486.6C555.184 486.705 555.125 486.848 555.125 486.998C555.125 487.147 555.184 487.29 555.29 487.395C555.395 487.501 555.538 487.56 555.688 487.56C555.837 487.56 555.98 487.501 556.085 487.395C556.191 487.29 556.25 487.147 556.25 486.998ZM551.75 481.375H548.938C548.788 481.375 548.645 481.434 548.54 481.54C548.434 481.645 548.375 481.788 548.375 481.937V492.059C548.375 492.208 548.434 492.351 548.54 492.457C548.645 492.562 548.788 492.621 548.938 492.621H551.75V481.375ZM553.081 480.377C553.016 480.43 552.965 480.496 552.929 480.571C552.893 480.647 552.875 480.729 552.875 480.812L553.081 480.377Z" fill="black"/></svg>
                            </span>
                            <span>{{ $roomParts[0] }}@if (isset($roomParts[1])) ({{ $roomParts[1] }})@endif</span>
                        </div>
                    </div>
                </div>

                <!-- Time & Status (Right) -->
                <div class="card-time-status">
                    <div class="card-time">{{ $mulai->format('H.i') }} - {{ $selesai->format('H.i') }}</div>
                    <span class="card-status {{ $statusJadwal[1] }}">
                        <span class="status-dot" aria-hidden="true"></span>
                        {{ $statusJadwal[0] }}
                    </span>
                </div>

                <!-- Arrow -->
                <div class="card-arrow" aria-hidden="true">
                    <svg class="arrow-ic" viewBox="1332.7 431.58 13.67 24.86" fill="none" aria-hidden="true" style="width:calc(13.7 * var(--u));height:calc(24.9 * var(--u))"><path d="M1332.7 433.611L1334.73 431.58L1345.81 442.652C1345.99 442.83 1346.13 443.041 1346.23 443.273C1346.32 443.506 1346.37 443.755 1346.37 444.007C1346.37 444.258 1346.32 444.507 1346.23 444.74C1346.13 444.972 1345.99 445.183 1345.81 445.361L1334.73 456.439L1332.7 454.407L1343.1 444.009L1332.7 433.611Z" fill="#465362"/></svg>
                </div>
            </a>
        @empty
            <div class="empty-state">Belum ada jadwal mengajar.</div>
        @endforelse
    </div>
</div>

<script>
    // Client-side search filter
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('jadwalSearch');
        const cards = document.querySelectorAll('#jadwalCards .schedule-card');

        if (searchInput && cards.length) {
            searchInput.addEventListener('input', function() {
                const query = this.value.toLowerCase().trim();
                cards.forEach(card => {
                    const className = card.querySelector('.card-class')?.textContent?.toLowerCase() || '';
                    const mataPelajaran = card.querySelector('.card-meta .meta-row:nth-child(2) span:last-child')?.textContent?.toLowerCase() || '';
                    const room = card.querySelector('.card-meta .meta-row:nth-child(3) span:last-child')?.textContent?.toLowerCase() || '';
                    const match = className.includes(query) || mataPelajaran.includes(query) || room.includes(query);
                    card.style.display = match ? 'flex' : 'none';
                });
            });
        }
    });
</script>
@endsection