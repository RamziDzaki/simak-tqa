@extends('layouts.guru')

@section('content')
<style>
    /* Kelola Nilai Guru - Figma Desktop - 30. Ukuran = unit frame 1440px. */
    .nilai-page { --u: var(--u-figma); --ink:#182433; --green:#0c6b53; --soft:#e5f4f1;
        --shadow: 0 calc(4 * var(--u)) calc(5 * var(--u)) rgba(97,181,92,.4);
        width: calc(963 * var(--u)); max-width:100%; margin: calc(13 * var(--u)) 0 0 calc(1 * var(--u)); color: var(--ink); }
    .nilai-page svg { display:block; flex:none; max-width:none; }

    .nilai-page .page-header { display:flex; align-items:center; gap: calc(10 * var(--u)); margin:0 0 calc(22 * var(--u)) calc(-15 * var(--u)); }
    .nilai-page .icon-box { display:flex; align-items:center; justify-content:center; width: calc(82 * var(--u)); height: calc(82 * var(--u)); flex:none; border-radius:50%; background: var(--soft); }
    .nilai-page .page-header h2 { margin:0; font-size: calc(35 * var(--u)); font-weight:700; line-height: calc(44 * var(--u)); color: var(--ink); }
    .nilai-page .page-header p { margin:0; font-size: calc(18 * var(--u)); font-weight:600; line-height: calc(27 * var(--u)); }

    .nilai-page .section-title { margin:0 0 calc(14 * var(--u)) calc(6 * var(--u)); font-size: calc(25 * var(--u)); font-weight:600; line-height: calc(34 * var(--u)); color: var(--ink); }
    .nilai-page .search-box { position:relative; margin:0 0 calc(23 * var(--u)); }
    .nilai-page .search-box-icon { position:absolute; left: calc(23 * var(--u)); top:50%; transform:translateY(-50%); display:flex; pointer-events:none; }
    .nilai-page .search-box input { width:100%; height: calc(57 * var(--u)); padding:0 calc(20 * var(--u)) 0 calc(91 * var(--u)); border:1px solid #dde2e6; border-radius: calc(10 * var(--u)); outline:none; background:#fff; color: var(--ink); font-size: calc(16 * var(--u)); }
    .nilai-page .search-box input::placeholder { color:#647182; }
    .nilai-page .search-box input:focus { border-color: var(--green); }

    .nilai-page .jadwal-card { display:flex; align-items:center; justify-content:space-between; gap: calc(20 * var(--u)); min-height: calc(130 * var(--u)); margin-bottom: calc(8 * var(--u));
        padding: calc(14 * var(--u)) calc(89 * var(--u)) calc(14 * var(--u)) calc(32 * var(--u)); border:1px solid #e3e8ea; border-radius: calc(30 * var(--u)); background:#fff; box-shadow: var(--shadow); color: var(--ink); text-decoration:none; }
    .nilai-page .jadwal-card:hover { border-color: var(--green); color: var(--ink); }
    .nilai-page .jadwal-card[hidden] { display:none !important; }
    .nilai-page .jadwal-info { display:flex; align-items:center; gap: calc(25 * var(--u)); min-width:0; }
    .nilai-page .jadwal-icon { display:flex; align-items:center; justify-content:center; width: calc(71 * var(--u)); height: calc(71 * var(--u)); flex:none; border-radius:50%; background: var(--soft); }
    .nilai-page .jadwal-info h5 { margin:0; font-size: calc(20 * var(--u)); font-weight:700; line-height: calc(27 * var(--u)); text-transform:uppercase; color: var(--ink); }
    .nilai-page .jadwal-meta { display:flex; flex-direction:column; }
    .nilai-page .jadwal-meta > span { display:flex; align-items:center; gap: calc(12 * var(--u)); font-size: calc(16 * var(--u)); font-weight:600; line-height: calc(24 * var(--u)); }
    .nilai-page .jadwal-meta-icon { display:flex; align-items:center; justify-content:center; width: calc(18 * var(--u)); flex:none; }
    .nilai-page .jadwal-arrow { display:flex; flex:none; }

    @media (max-width: 1023.98px) {
        .nilai-page { --u:.75px; width:100%; margin:0; }
        .nilai-page .page-header { margin-left:0; }
        .nilai-page .jadwal-card { padding:14px 18px; }
    }
</style>

<div class="nilai-page">
    <div class="page-header">
        <div class="icon-box">
            <svg viewBox="421.00 162.00 44.00 36.00" style="width:calc(44.0 * var(--u));height:calc(36.0 * var(--u))" fill="none" aria-hidden="true"><path d="M435.65 186.375C435.493 186.375 435.336 186.398 435.187 186.447C434.336 186.727 433.442 186.906 432.5 186.906C431.558 186.906 430.664 186.727 429.813 186.447C429.663 186.398 429.507 186.375 429.35 186.375C425.277 186.375 421.978 189.727 422 193.854C422.009 195.597 423.426 197 425.15 197H439.85C441.574 197 442.991 195.597 443 193.854C443.022 189.727 439.723 186.375 435.65 186.375ZM432.5 184.25C435.98 184.25 438.8 181.396 438.8 177.875C438.8 174.354 435.98 171.5 432.5 171.5C429.021 171.5 426.2 174.354 426.2 177.875C426.2 181.396 429.021 184.25 432.5 184.25ZM460.85 163H435.65C433.913 163 432.5 164.478 432.5 166.293V169.375C434.037 169.375 435.46 169.825 436.7 170.557V167.25H459.8V186.375H455.6V182.125H447.2V186.375H442.197C443.45 187.483 444.37 188.947 444.801 190.625H460.85C462.587 190.625 464 189.147 464 187.332V166.293C464 164.478 462.587 163 460.85 163Z" fill="#0C6B53"/></svg>
        </div>
        <div>
            <h2>Kelola Nilai</h2>
            <p>Input Nilai Santri disini...</p>
        </div>
    </div>

    <h5 class="section-title">Kelas yang diampu</h5>

    <div class="search-box">
        <span class="search-box-icon" aria-hidden="true">
            <svg viewBox="439.84 309.85 31.76 31.75" style="width:calc(31.8 * var(--u));height:calc(31.8 * var(--u))" fill="none" aria-hidden="true"><path d="M459.574 331.387C457.271 333.226 454.352 334.115 451.415 333.869C448.478 333.623 445.746 332.262 443.781 330.066C441.816 327.869 440.767 325.003 440.849 322.057C440.931 319.111 442.138 316.308 444.222 314.224C446.306 312.14 449.109 310.933 452.055 310.851C455.001 310.769 457.867 311.818 460.064 313.783C462.26 315.748 463.621 318.48 463.867 321.417C464.113 324.354 463.225 327.273 461.385 329.576L470.193 338.382C470.319 338.5 470.42 338.641 470.49 338.798C470.56 338.955 470.598 339.125 470.601 339.297C470.604 339.469 470.572 339.64 470.508 339.8C470.443 339.959 470.347 340.104 470.225 340.226C470.104 340.347 469.959 340.443 469.799 340.508C469.64 340.572 469.469 340.604 469.297 340.601C469.125 340.598 468.955 340.56 468.798 340.49C468.641 340.42 468.499 340.319 468.382 340.193L459.574 331.387ZM446.034 328.718C444.78 327.464 443.926 325.867 443.58 324.128C443.234 322.388 443.411 320.586 444.089 318.947C444.767 317.309 445.916 315.908 447.389 314.922C448.863 313.936 450.597 313.409 452.37 313.408C454.143 313.407 455.877 313.931 457.352 314.915C458.828 315.899 459.978 317.298 460.658 318.936C461.339 320.574 461.518 322.376 461.174 324.116C460.831 325.855 459.979 327.454 458.727 328.71L458.718 328.718L458.71 328.725C457.027 330.404 454.747 331.346 452.37 331.345C449.993 331.343 447.714 330.399 446.034 328.718Z" fill-rule="evenodd" clip-rule="evenodd" fill="#465362"/></svg>
        </span>
        <input type="search" id="nilaiKelasSearch" placeholder="Cari Kelas..." aria-label="Cari kelas">
    </div>

    @forelse ($jadwals as $j)
        <a href="{{ url('/guru/nilai/'.$j->id.'/input') }}" class="jadwal-card" data-nilai-card>
            <div class="jadwal-info">
                <div class="jadwal-icon">
                    <svg viewBox="467.31 422.88 36.38 43.24" style="width:calc(36.4 * var(--u));height:calc(43.2 * var(--u))" fill="none" aria-hidden="true"><path d="M482.692 424.263C482.888 424.102 483.118 423.987 483.365 423.926C483.612 423.865 483.869 423.859 484.118 423.909L501.306 427.347C501.695 427.425 502.046 427.635 502.298 427.942C502.549 428.249 502.687 428.634 502.688 429.031V459.958C502.687 460.356 502.549 460.74 502.298 461.047C502.046 461.355 501.695 461.565 501.306 461.643L484.118 465.08C483.869 465.13 483.612 465.124 483.365 465.062C483.118 465.001 482.889 464.885 482.692 464.724C482.495 464.563 482.337 464.36 482.228 464.131C482.119 463.901 482.063 463.65 482.062 463.396V425.594M492.375 444.493C492.375 444.037 492.194 443.6 491.872 443.278C491.549 442.955 491.112 442.774 490.656 442.774C490.2 442.774 489.763 442.955 489.441 443.278C489.119 443.6 488.938 444.037 488.938 444.493C488.938 444.949 489.119 445.386 489.441 445.708C489.763 446.031 490.2 446.212 490.656 446.212C491.112 446.212 491.549 446.031 491.872 445.708C492.194 445.386 492.375 444.949 492.375 444.493ZM478.625 427.312H470.031C469.575 427.312 469.138 427.493 468.816 427.816C468.494 428.138 468.312 428.575 468.312 429.031V459.958C468.312 460.414 468.494 460.851 468.816 461.174C469.138 461.496 469.575 461.677 470.031 461.677H478.625V427.312ZM482.692 424.263C482.495 424.425 482.336 424.628 482.227 424.858C482.119 425.088 482.062 425.339 482.062 425.594L482.692 424.263Z" fill="#0C6B53"/></svg>
                </div>
                <div>
                    <h5>{{ $j->kelas }}</h5>
                    <div class="jadwal-meta">
                        <span>
                            <span class="jadwal-meta-icon">
                                <svg viewBox="544.26 426.32 15.48 16.76" style="width:calc(15.5 * var(--u));height:calc(16.8 * var(--u))" fill="none" aria-hidden="true"><path opacity="0.2" d="M557.993 428.595H546.008C545.594 428.595 545.258 428.931 545.258 429.345V431.782C545.258 432.196 545.594 432.532 546.008 432.532H557.993C558.407 432.532 558.743 432.196 558.743 431.782V429.345C558.743 428.931 558.407 428.595 557.993 428.595Z" fill="#465362"/><path d="M547.508 428.595H556.493C557.735 428.595 558.743 429.602 558.743 430.845V439.83C558.743 441.072 557.735 442.08 556.493 442.08H547.508C546.265 442.08 545.258 441.072 545.258 439.83V430.845C545.258 429.602 546.265 428.595 547.508 428.595Z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="#465362"/><path d="M548.768 427.32V429.87M555.278 427.32V429.87M558.428 432.525H545.873" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="#465362"/><path d="M548.723 435.57C548.723 435.669 548.683 435.765 548.613 435.835C548.542 435.905 548.447 435.945 548.348 435.945C548.248 435.945 548.153 435.905 548.082 435.835C548.012 435.765 547.973 435.669 547.973 435.57C547.973 435.47 548.012 435.375 548.082 435.305C548.153 435.234 548.248 435.195 548.348 435.195C548.447 435.195 548.542 435.234 548.613 435.305C548.683 435.375 548.723 435.47 548.723 435.57ZM548.723 438.75C548.723 438.849 548.683 438.945 548.613 439.015C548.542 439.085 548.447 439.125 548.348 439.125C548.248 439.125 548.153 439.085 548.082 439.015C548.012 438.945 547.973 438.849 547.973 438.75C547.973 438.65 548.012 438.555 548.082 438.485C548.153 438.414 548.248 438.375 548.348 438.375C548.447 438.375 548.542 438.414 548.613 438.485C548.683 438.555 548.723 438.65 548.723 438.75ZM552.375 435.57C552.375 435.669 552.336 435.765 552.265 435.835C552.195 435.905 552.1 435.945 552 435.945C551.901 435.945 551.805 435.905 551.735 435.835C551.665 435.765 551.625 435.669 551.625 435.57C551.625 435.47 551.665 435.375 551.735 435.305C551.805 435.234 551.901 435.195 552 435.195C552.1 435.195 552.195 435.234 552.265 435.305C552.336 435.375 552.375 435.47 552.375 435.57ZM552.375 438.75C552.375 438.849 552.336 438.945 552.265 439.015C552.195 439.085 552.1 439.125 552 439.125C551.901 439.125 551.805 439.085 551.735 439.015C551.665 438.945 551.625 438.849 551.625 438.75C551.625 438.65 551.665 438.555 551.735 438.485C551.805 438.414 551.901 438.375 552 438.375C552.1 438.375 552.195 438.414 552.265 438.485C552.336 438.555 552.375 438.65 552.375 438.75ZM556.035 435.57C556.035 435.669 555.996 435.765 555.925 435.835C555.855 435.905 555.76 435.945 555.66 435.945C555.561 435.945 555.465 435.905 555.395 435.835C555.325 435.765 555.285 435.669 555.285 435.57C555.285 435.47 555.325 435.375 555.395 435.305C555.465 435.234 555.561 435.195 555.66 435.195C555.76 435.195 555.855 435.234 555.925 435.305C555.996 435.375 556.035 435.47 556.035 435.57Z" fill="#465362" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="#465362"/></svg>
                            </span>
                            {{ \Carbon\Carbon::parse($j->waktu_mulai)->format('H.i') }} - {{ \Carbon\Carbon::parse($j->waktu_selesai)->format('H.i') }}
                        </span>
                        <span>
                            <span class="jadwal-meta-icon">
                                <svg viewBox="545.33 451.67 16.00 14.00" style="width:calc(16.0 * var(--u));height:calc(14.0 * var(--u))" fill="none" aria-hidden="true"><path d="M559.666 452.667H546.333V455.333H559.666V452.667ZM549 454.667H547.666V453.333H549V454.667ZM558.733 459.867C558.606 459.704 558.444 459.572 558.26 459.48C558.075 459.388 557.873 459.338 557.666 459.333H552.998C552.822 459.334 552.653 459.404 552.528 459.528C552.404 459.653 552.333 459.822 552.333 459.999V464.001C552.333 464.178 552.404 464.347 552.528 464.471C552.653 464.596 552.822 464.666 552.998 464.667H557.666C557.875 464.677 558.083 464.633 558.27 464.54C558.457 464.446 558.616 464.306 558.733 464.133L560.333 462L558.733 459.867ZM552.998 458H557.666C558.046 458.006 558.42 458.092 558.764 458.251C559.109 458.411 559.416 458.641 559.666 458.927V456.667H546.333V459.333H551.122C551.259 458.944 551.512 458.607 551.848 458.368C552.184 458.13 552.586 458.001 552.998 458ZM547.666 458.667V457.333H549V458.667H547.666ZM551 460.667H546.333V463.333H551V460.667ZM547.666 462.667V461.333H549V462.667H547.666Z" fill="black"/></svg>
                            </span>
                            {{ $j->mata_pelajaran }}
                        </span>
                        <span>
                            <span class="jadwal-meta-icon">
                                <svg viewBox="547.38 473.25 13.25 15.50" style="width:calc(13.2 * var(--u));height:calc(15.5 * var(--u))" fill="none" aria-hidden="true"><path d="M553.081 474.377C553.145 474.324 553.221 474.287 553.301 474.267C553.382 474.247 553.466 474.245 553.548 474.261L559.173 475.386C559.3 475.412 559.415 475.48 559.497 475.581C559.58 475.681 559.625 475.807 559.625 475.937V486.059C559.625 486.189 559.58 486.315 559.497 486.415C559.415 486.516 559.3 486.585 559.173 486.61L553.548 487.735C553.466 487.751 553.382 487.749 553.301 487.729C553.221 487.709 553.145 487.671 553.081 487.619C553.017 487.566 552.965 487.5 552.929 487.424C552.894 487.349 552.875 487.267 552.875 487.184V474.812M556.25 480.998C556.25 480.848 556.191 480.705 556.085 480.6C555.98 480.494 555.837 480.435 555.688 480.435C555.538 480.435 555.395 480.494 555.29 480.6C555.184 480.705 555.125 480.848 555.125 480.998C555.125 481.147 555.184 481.29 555.29 481.395C555.395 481.501 555.538 481.56 555.688 481.56C555.837 481.56 555.98 481.501 556.085 481.395C556.191 481.29 556.25 481.147 556.25 480.998ZM551.75 475.375H548.938C548.788 475.375 548.645 475.434 548.54 475.54C548.434 475.645 548.375 475.788 548.375 475.937V486.059C548.375 486.208 548.434 486.351 548.54 486.457C548.645 486.562 548.788 486.621 548.938 486.621H551.75V475.375ZM553.081 474.377C553.016 474.43 552.965 474.496 552.929 474.571C552.893 474.647 552.875 474.729 552.875 474.812L553.081 474.377Z" fill="black"/></svg>
                            </span>
                            {{ $j->ruangan ?? 'R1 (Dalam Masjid)' }}
                        </span>
                    </div>
                </div>
            </div>
            <span class="jadwal-arrow" aria-hidden="true">
                <svg viewBox="1263.57 421.28 26.92 47.31" style="width:calc(26.9 * var(--u));height:calc(47.3 * var(--u))" fill="none" aria-hidden="true"><path d="M1264.57 425.987L1268.27 422.284L1288.46 442.466C1288.79 442.79 1289.05 443.174 1289.22 443.598C1289.4 444.021 1289.49 444.476 1289.49 444.935C1289.49 445.393 1289.4 445.848 1289.22 446.271C1289.05 446.695 1288.79 447.079 1288.46 447.403L1268.27 467.595L1264.57 463.892L1283.52 444.94L1264.57 425.987Z" fill="#465362"/></svg>
            </span>
        </a>
    @empty
        <div class="alert alert-info">Belum ada jadwal mengajar.</div>
    @endforelse
</div>

@push('scripts')
<script>
    (() => {
        const search = document.getElementById('nilaiKelasSearch');
        if (!search) return;

        const cards = Array.from(document.querySelectorAll('[data-nilai-card]'));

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