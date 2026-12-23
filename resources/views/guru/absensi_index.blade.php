@extends('layouts.guru')

@section('content')
<style>
    .absensi-guru-page { --u:var(--u-figma); width:calc(978 * var(--u)); margin:calc(13 * var(--u)) 0 0 calc(-14 * var(--u)); color:#182433; }
    .absensi-guru-page *, .absensi-guru-page *::before, .absensi-guru-page *::after { box-sizing:border-box; }
    .absensi-guru-page svg { display:block; flex:none; }
    .absensi-guru-page .page-header { display:flex; align-items:flex-start; gap:calc(10 * var(--u)); height:calc(113 * var(--u)); }
    .absensi-guru-page .icon-box { display:flex; flex:none; align-items:center; justify-content:center; width:calc(82 * var(--u)); height:calc(82 * var(--u)); border-radius:50%; background:#e5f4f1; color:#0c6b53; }
    .absensi-guru-page .icon-box svg { width:calc(44 * var(--u)); height:calc(36 * var(--u)); }
    .absensi-guru-page .page-header h2 { margin:calc(6 * var(--u)) 0 0; font-size:calc(36 * var(--u)); font-weight:700; line-height:1.15; }
    .absensi-guru-page .page-header p { margin:0; font-size:calc(20 * var(--u)); font-weight:600; line-height:1.4; }
    .absensi-guru-page .section-title { margin:0 0 calc(14 * var(--u)) calc(19 * var(--u)); font-size:calc(26 * var(--u)); font-weight:700; line-height:calc(36 * var(--u)); }
    .absensi-guru-page .alert { margin:0 0 calc(12 * var(--u)) calc(15 * var(--u)); width:calc(963 * var(--u)); }
    .absensi-guru-page .search-box { position:relative; width:calc(963 * var(--u)); margin:0 0 calc(21 * var(--u)) calc(15 * var(--u)); }
    .absensi-guru-page .search-box svg { position:absolute; left:calc(24 * var(--u)); top:50%; width:calc(31 * var(--u)); height:calc(31 * var(--u)); transform:translateY(-50%); color:#465362; pointer-events:none; }
    .absensi-guru-page .search-box input { display:block; width:100%; height:calc(57 * var(--u)); padding:0 calc(14 * var(--u)) 0 calc(91 * var(--u)); border:1px solid #dce2e7; border-radius:calc(10 * var(--u)); outline:none; background:#fff; font:inherit; font-size:calc(16 * var(--u)); color:#182433; }
    .absensi-guru-page .search-box input:focus { border-color:#0c6b53; }
    .absensi-guru-page .jadwal-card { display:flex; align-items:center; justify-content:space-between; gap:calc(18 * var(--u)); width:calc(962 * var(--u)); min-height:calc(128 * var(--u)); margin:0 0 calc(10 * var(--u)) calc(16 * var(--u)); padding:calc(12 * var(--u)) calc(32 * var(--u)); border:1px solid #dce2e7; border-radius:calc(30 * var(--u)); background:#fff; box-shadow:0 calc(4 * var(--u)) calc(4 * var(--u)) rgba(97,181,92,.45); color:inherit; text-decoration:none; }
    .absensi-guru-page .jadwal-card:hover { background:#fbfdfc; }
    .absensi-guru-page .jadwal-card[hidden] { display:none; }
    .absensi-guru-page .jadwal-info { display:flex; align-items:center; gap:calc(24 * var(--u)); min-width:0; }
    .absensi-guru-page .jadwal-icon { display:flex; flex:none; align-items:center; justify-content:center; width:calc(71 * var(--u)); height:calc(71 * var(--u)); border-radius:50%; background:#e5f4f1; color:#0c6b53; }
    .absensi-guru-page .jadwal-icon svg { width:calc(36 * var(--u)); height:calc(43 * var(--u)); }
    .absensi-guru-page .jadwal-info h5 { margin:0; font-size:calc(20 * var(--u)); font-weight:700; line-height:1.35; text-transform:uppercase; }
    .absensi-guru-page .jadwal-meta { display:flex; flex-direction:column; }
    .absensi-guru-page .jadwal-meta span { display:flex; align-items:center; gap:calc(16 * var(--u)); min-height:calc(24 * var(--u)); font-size:calc(16 * var(--u)); font-weight:600; }
    .absensi-guru-page .jadwal-meta svg { width:calc(15 * var(--u)); height:calc(15 * var(--u)); }
    .absensi-guru-page .jadwal-side { display:flex; flex:none; align-items:center; gap:calc(31 * var(--u)); }
    .absensi-guru-page .jadwal-side > div { display:flex; flex-direction:column; align-items:center; width:calc(181 * var(--u)); }
    .absensi-guru-page .jadwal-time { margin:0 0 calc(6 * var(--u)); font-size:calc(16 * var(--u)); font-weight:600; }
    .absensi-guru-page .badge-status { display:flex; align-items:center; justify-content:center; gap:calc(12 * var(--u)); width:calc(180 * var(--u)); min-height:calc(30 * var(--u)); border-radius:999px; font-size:calc(12 * var(--u)); font-weight:600; white-space:nowrap; }
    .absensi-guru-page .badge-status::before { content:''; width:calc(8 * var(--u)); height:calc(8 * var(--u)); border-radius:50%; background:currentColor; }
    .absensi-guru-page .status-running { background:#e4efff; color:#1d4ed8; }
    .absensi-guru-page .status-finished { background:#eef0f2; color:#465362; }
    .absensi-guru-page .status-pending { background:#fef3c7; color:#eab308; }
    .absensi-guru-page .jadwal-arrow { width:calc(15 * var(--u)); height:calc(26 * var(--u)); color:#465362; }
    @media (max-width:1023.98px) {
        .absensi-guru-page { --u:.85px; width:100%; margin:0; }
        .absensi-guru-page .page-header { height:auto; margin-bottom:16px; }
        .absensi-guru-page .section-title { margin-left:0; }
        .absensi-guru-page .alert, .absensi-guru-page .search-box, .absensi-guru-page .jadwal-card { width:100%; margin-left:0; }
        .absensi-guru-page .jadwal-card { padding:14px; border-radius:18px; }
    }
    @media (max-width:640px) {
        .absensi-guru-page .jadwal-card { flex-wrap:wrap; }
        .absensi-guru-page .jadwal-info { gap:12px; }
        .absensi-guru-page .jadwal-side { margin-left:auto; }
        .absensi-guru-page .jadwal-arrow { display:none; }
    }
</style>

<div class="absensi-guru-page">
    <div class="page-header">
        <div class="icon-box"><svg viewBox="421.0 162.0 44.0 36.0" fill="none" aria-hidden="true"><path d="M435.65 186.375C435.493 186.375 435.336 186.398 435.187 186.447C434.336 186.727 433.442 186.906 432.5 186.906C431.558 186.906 430.664 186.727 429.813 186.447C429.663 186.398 429.507 186.375 429.35 186.375C425.277 186.375 421.978 189.727 422 193.854C422.009 195.597 423.426 197 425.15 197H439.85C441.574 197 442.991 195.597 443 193.854C443.022 189.727 439.723 186.375 435.65 186.375ZM432.5 184.25C435.98 184.25 438.8 181.396 438.8 177.875C438.8 174.354 435.98 171.5 432.5 171.5C429.021 171.5 426.2 174.354 426.2 177.875C426.2 181.396 429.021 184.25 432.5 184.25ZM460.85 163H435.65C433.913 163 432.5 164.478 432.5 166.293V169.375C434.037 169.375 435.46 169.825 436.7 170.557V167.25H459.8V186.375H455.6V182.125H447.2V186.375H442.197C443.45 187.483 444.37 188.947 444.801 190.625H460.85C462.587 190.625 464 189.147 464 187.332V166.293C464 164.478 462.587 163 460.85 163Z" fill="currentColor"/></svg></div>
        <div>
            <h2>Absensi Guru</h2>
            <p>Isi Absensi anda disini...</p>
        </div>
    </div>

    <h5 class="section-title">Kelas yang diampu</h5>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="search-box">
        <svg viewBox="439.8 309.8 31.8 31.8" fill="none" aria-hidden="true"><path d="M459.574 331.387C457.271 333.226 454.352 334.115 451.415 333.869C448.478 333.623 445.746 332.262 443.781 330.066C441.816 327.869 440.767 325.003 440.849 322.057C440.931 319.111 442.138 316.308 444.222 314.224C446.306 312.14 449.109 310.933 452.055 310.851C455.001 310.769 457.867 311.818 460.064 313.783C462.26 315.748 463.621 318.48 463.867 321.417C464.113 324.354 463.225 327.273 461.385 329.576L470.193 338.382C470.319 338.5 470.42 338.641 470.49 338.798C470.56 338.955 470.598 339.125 470.601 339.297C470.604 339.469 470.572 339.64 470.508 339.8C470.443 339.959 470.347 340.104 470.225 340.226C470.104 340.347 469.959 340.443 469.799 340.508C469.64 340.572 469.469 340.604 469.297 340.601C469.125 340.598 468.955 340.56 468.798 340.49C468.641 340.42 468.499 340.319 468.382 340.193L459.574 331.387ZM446.034 328.718C444.78 327.464 443.926 325.867 443.58 324.128C443.234 322.388 443.411 320.586 444.089 318.947C444.767 317.309 445.916 315.908 447.389 314.922C448.863 313.936 450.597 313.409 452.37 313.408C454.143 313.407 455.877 313.931 457.352 314.915C458.828 315.899 459.978 317.298 460.658 318.936C461.339 320.574 461.518 322.376 461.174 324.116C460.831 325.855 459.979 327.454 458.727 328.71L458.718 328.718L458.71 328.725C457.027 330.404 454.747 331.346 452.37 331.345C449.993 331.343 447.714 330.399 446.034 328.718Z" fill-rule="evenodd" clip-rule="evenodd" fill="currentColor"/></svg>
        <input type="search" id="absensiKelasSearch" placeholder="Cari Kelas..." aria-label="Cari kelas">
    </div>

    @forelse ($jadwals as $j)
        @php
            $statusClass = match ($j->status) {
                'Sedang Berlangsung' => 'status-running',
                'Belum Dimulai' => 'status-pending',
                default => 'status-finished',
            };
        @endphp
        <a href="{{ url('/guru/absensi/'.$j->id.'/detail') }}" class="jadwal-card" data-kelas-card>
            <div class="jadwal-info">
                <div class="jadwal-icon"><svg viewBox="467.3 419.9 36.4 43.2" fill="none" aria-hidden="true"><path d="M482.692 421.263C482.888 421.102 483.118 420.987 483.365 420.926C483.612 420.865 483.869 420.859 484.118 420.909L501.306 424.347C501.695 424.425 502.046 424.635 502.298 424.942C502.549 425.249 502.687 425.634 502.688 426.031V456.958C502.687 457.356 502.549 457.74 502.298 458.047C502.046 458.355 501.695 458.565 501.306 458.643L484.118 462.08C483.869 462.13 483.612 462.124 483.365 462.062C483.118 462.001 482.889 461.885 482.692 461.724C482.495 461.563 482.337 461.36 482.228 461.131C482.119 460.901 482.063 460.65 482.062 460.396V422.594M492.375 441.493C492.375 441.037 492.194 440.6 491.872 440.278C491.549 439.955 491.112 439.774 490.656 439.774C490.2 439.774 489.763 439.955 489.441 440.278C489.119 440.6 488.938 441.037 488.938 441.493C488.938 441.949 489.119 442.386 489.441 442.708C489.763 443.031 490.2 443.212 490.656 443.212C491.112 443.212 491.549 443.031 491.872 442.708C492.194 442.386 492.375 441.949 492.375 441.493ZM478.625 424.312H470.031C469.575 424.312 469.138 424.493 468.816 424.816C468.494 425.138 468.312 425.575 468.312 426.031V456.958C468.312 457.414 468.494 457.851 468.816 458.174C469.138 458.496 469.575 458.677 470.031 458.677H478.625V424.312ZM482.692 421.263C482.495 421.425 482.336 421.628 482.227 421.858C482.119 422.088 482.062 422.339 482.062 422.594L482.692 421.263Z" fill="currentColor"/></svg></div>
                <div>
                    <h5>{{ $j->kelas }}</h5>
                    <div class="jadwal-meta">
                        <span><svg viewBox="544.3 423.3 15.5 16.8" fill="none" aria-hidden="true"><path opacity="0.2" d="M557.993 425.595H546.008C545.594 425.595 545.258 425.931 545.258 426.345V428.782C545.258 429.196 545.594 429.532 546.008 429.532H557.993C558.407 429.532 558.743 429.196 558.743 428.782V426.345C558.743 425.931 558.407 425.595 557.993 425.595Z" fill="currentColor"/><path d="M547.508 425.595H556.493C557.735 425.595 558.743 426.602 558.743 427.845V436.83C558.743 438.072 557.735 439.08 556.493 439.08H547.508C546.265 439.08 545.258 438.072 545.258 436.83V427.845C545.258 426.602 546.265 425.595 547.508 425.595Z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/><path d="M548.768 424.32V426.87M555.278 424.32V426.87M558.428 429.525H545.873" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/><path d="M548.723 432.57C548.723 432.669 548.683 432.765 548.613 432.835C548.542 432.905 548.447 432.945 548.348 432.945C548.248 432.945 548.153 432.905 548.082 432.835C548.012 432.765 547.973 432.669 547.973 432.57C547.973 432.47 548.012 432.375 548.082 432.305C548.153 432.234 548.248 432.195 548.348 432.195C548.447 432.195 548.542 432.234 548.613 432.305C548.683 432.375 548.723 432.47 548.723 432.57ZM548.723 435.75C548.723 435.849 548.683 435.945 548.613 436.015C548.542 436.085 548.447 436.125 548.348 436.125C548.248 436.125 548.153 436.085 548.082 436.015C548.012 435.945 547.973 435.849 547.973 435.75C547.973 435.65 548.012 435.555 548.082 435.485C548.153 435.414 548.248 435.375 548.348 435.375C548.447 435.375 548.542 435.414 548.613 435.485C548.683 435.555 548.723 435.65 548.723 435.75ZM552.375 432.57C552.375 432.669 552.336 432.765 552.265 432.835C552.195 432.905 552.1 432.945 552 432.945C551.901 432.945 551.805 432.905 551.735 432.835C551.665 432.765 551.625 432.669 551.625 432.57C551.625 432.47 551.665 432.375 551.735 432.305C551.805 432.234 551.901 432.195 552 432.195C552.1 432.195 552.195 432.234 552.265 432.305C552.336 432.375 552.375 432.47 552.375 432.57ZM552.375 435.75C552.375 435.849 552.336 435.945 552.265 436.015C552.195 436.085 552.1 436.125 552 436.125C551.901 436.125 551.805 436.085 551.735 436.015C551.665 435.945 551.625 435.849 551.625 435.75C551.625 435.65 551.665 435.555 551.735 435.485C551.805 435.414 551.901 435.375 552 435.375C552.1 435.375 552.195 435.414 552.265 435.485C552.336 435.555 552.375 435.65 552.375 435.75ZM556.035 432.57C556.035 432.669 555.996 432.765 555.925 432.835C555.855 432.905 555.76 432.945 555.66 432.945C555.561 432.945 555.465 432.905 555.395 432.835C555.325 432.765 555.285 432.669 555.285 432.57C555.285 432.47 555.325 432.375 555.395 432.305C555.465 432.234 555.561 432.195 555.66 432.195C555.76 432.195 555.855 432.234 555.925 432.305C555.996 432.375 556.035 432.47 556.035 432.57Z" fill="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/></svg>{{ $j->hari }}, {{ $j->tanggal_jadwal->locale('id')->isoFormat('D MMM Y') }}</span>
                        <span><svg viewBox="545.3 448.7 16.0 14.0" fill="none" aria-hidden="true"><path d="M559.666 449.667H546.333V452.333H559.666V449.667ZM549 451.667H547.666V450.333H549V451.667ZM558.733 456.867C558.606 456.704 558.444 456.572 558.26 456.48C558.075 456.388 557.873 456.338 557.666 456.333H552.998C552.822 456.334 552.653 456.404 552.528 456.528C552.404 456.653 552.333 456.822 552.333 456.999V461.001C552.333 461.178 552.404 461.347 552.528 461.471C552.653 461.596 552.822 461.666 552.998 461.667H557.666C557.875 461.677 558.083 461.633 558.27 461.54C558.457 461.446 558.616 461.306 558.733 461.133L560.333 459L558.733 456.867ZM552.998 455H557.666C558.046 455.006 558.42 455.092 558.764 455.251C559.109 455.411 559.416 455.641 559.666 455.927V453.667H546.333V456.333H551.122C551.259 455.944 551.512 455.607 551.848 455.368C552.184 455.13 552.586 455.001 552.998 455ZM547.666 455.667V454.333H549V455.667H547.666ZM551 457.667H546.333V460.333H551V457.667ZM547.666 459.667V458.333H549V459.667H547.666Z" fill="currentColor"/></svg>{{ $j->mata_pelajaran }}</span>
                        <span><svg viewBox="547.4 470.3 13.2 15.5" fill="none" aria-hidden="true"><path d="M553.081 471.377C553.145 471.324 553.221 471.287 553.301 471.267C553.382 471.247 553.466 471.245 553.548 471.261L559.173 472.386C559.3 472.412 559.415 472.48 559.497 472.581C559.58 472.681 559.625 472.807 559.625 472.937V483.059C559.625 483.189 559.58 483.315 559.497 483.415C559.415 483.516 559.3 483.585 559.173 483.61L553.548 484.735C553.466 484.751 553.382 484.749 553.301 484.729C553.221 484.709 553.145 484.671 553.081 484.619C553.017 484.566 552.965 484.5 552.929 484.424C552.894 484.349 552.875 484.267 552.875 484.184V471.812M556.25 477.998C556.25 477.848 556.191 477.705 556.085 477.6C555.98 477.494 555.837 477.435 555.688 477.435C555.538 477.435 555.395 477.494 555.29 477.6C555.184 477.705 555.125 477.848 555.125 477.998C555.125 478.147 555.184 478.29 555.29 478.395C555.395 478.501 555.538 478.56 555.688 478.56C555.837 478.56 555.98 478.501 556.085 478.395C556.191 478.29 556.25 478.147 556.25 477.998ZM551.75 472.375H548.938C548.788 472.375 548.645 472.434 548.54 472.54C548.434 472.645 548.375 472.788 548.375 472.937V483.059C548.375 483.208 548.434 483.351 548.54 483.457C548.645 483.562 548.788 483.621 548.938 483.621H551.75V472.375ZM553.081 471.377C553.016 471.43 552.965 471.496 552.929 471.571C552.893 471.647 552.875 471.729 552.875 471.812L553.081 471.377Z" fill="currentColor"/></svg>{{ $j->ruangan ?? 'R1 (Dalam Masjid)' }}</span>
                    </div>
                </div>
            </div>
            <div class="jadwal-side">
                <div>
                    <p class="jadwal-time">{{ \Carbon\Carbon::parse($j->waktu_mulai)->format('H.i') }} - {{ \Carbon\Carbon::parse($j->waktu_selesai)->format('H.i') }}</p>
                    <span class="badge-status {{ $statusClass }}">{{ $j->status }}</span>
                </div>
                <svg class="jadwal-arrow" viewBox="1331.7 421.6 15.7 26.9" fill="none" aria-hidden="true"><path d="M1332.7 424.611L1334.73 422.58L1345.81 433.652C1345.99 433.83 1346.13 434.041 1346.23 434.273C1346.32 434.506 1346.37 434.755 1346.37 435.007C1346.37 435.258 1346.32 435.507 1346.23 435.74C1346.13 435.972 1345.99 436.183 1345.81 436.361L1334.73 447.439L1332.7 445.407L1343.1 435.009L1332.7 424.611Z" fill="currentColor"/></svg>
            </div>
        </a>
    @empty
        <div class="alert alert-info">Belum ada jadwal mengajar.</div>
    @endforelse
</div>

@push('scripts')
<script>
    (() => {
        const search = document.getElementById('absensiKelasSearch');
        if (!search) return;

        const cards = Array.from(document.querySelectorAll('[data-kelas-card]'));

        search.addEventListener('input', () => {
            const query = search.value.trim().toLocaleLowerCase('id');
            cards.forEach((card) => {
                card.hidden = query !== '' && !card.textContent.toLocaleLowerCase('id').includes(query);
            });
        });
    })();
</script>
@endpush
@endsection