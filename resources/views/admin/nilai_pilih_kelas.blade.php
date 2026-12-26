@extends('layouts.app')

@section('content')
<style>
    /* Laporan Nilai Santri - Figma Desktop - 35. Ukuran = unit frame 1440px. */
    .nilai-picker-page { --u: var(--u-figma); --ink:#182433; --green:#0c6b53; --soft:#e5f4f1;
        --shadow: 0 calc(4 * var(--u)) calc(5 * var(--u)) rgba(97,181,92,.45);
        width: calc(999 * var(--u)); max-width: calc(100% + 40 * var(--u)); margin: calc(13 * var(--u)) 0 0 calc(-11 * var(--u)); color: var(--ink); }
    .nilai-picker-page *, .nilai-picker-page *::before, .nilai-picker-page *::after { box-sizing:border-box; }
    .nilai-picker-page svg { display:block; flex:none; max-width:none; }

    .nilai-picker-page .page-header { display:flex; align-items:center; gap: calc(10 * var(--u)); height: calc(82 * var(--u)); margin:0 0 calc(31 * var(--u)) calc(-3 * var(--u)); }
    .nilai-picker-page .back-btn { display:flex; flex:none; align-items:center; justify-content:center; width: calc(82 * var(--u)); height: calc(82 * var(--u)); border-radius:50%; background: var(--soft); }
    .nilai-picker-page .back-btn:hover { background:#d5eee8; }
    .nilai-picker-page .page-header h2 { margin:0; font-size: calc(35 * var(--u)); font-weight:700; line-height: calc(44 * var(--u)); color: var(--ink); }
    .nilai-picker-page .page-header p { margin:0; font-size: calc(20 * var(--u)); font-weight:600; line-height: calc(27 * var(--u)); }

    .nilai-picker-page .filter-card { display:flex; align-items:flex-start; height: calc(140 * var(--u)); margin:0 0 calc(26 * var(--u)); padding: calc(24 * var(--u)) 0 0 calc(22 * var(--u));
        border:1px solid #dce2e7; border-radius: calc(10 * var(--u)); background:#fff; box-shadow: var(--shadow); }
    .nilai-picker-page .filter-field { flex:none; min-width:0; width: calc(210 * var(--u)); margin-right: calc(8 * var(--u)); }
    .nilai-picker-page .filter-field:nth-child(2) { width: calc(126 * var(--u)); margin-right: calc(11 * var(--u)); }
    .nilai-picker-page .filter-field:nth-child(3) { width: calc(124 * var(--u)); margin-right: calc(14 * var(--u)); }
    .nilai-picker-page .search-field { width: calc(296 * var(--u)); margin: calc(34 * var(--u)) calc(21 * var(--u)) 0 0; }
    .nilai-picker-page .filter-field label { display:block; margin:0 0 calc(6 * var(--u)) calc(2 * var(--u)); font-size: calc(18 * var(--u)); font-weight:600; line-height: calc(28 * var(--u)); white-space:nowrap; }
    .nilai-picker-page .search-field label.visually-hidden { margin:-1px; }
    .nilai-picker-page .filter-field select { display:block; width:100%; height: calc(51 * var(--u)); padding:0 calc(32 * var(--u)) 0 calc(10 * var(--u)); border:1px solid #dde2e6; border-radius: calc(10 * var(--u));
        background:#fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 14' fill='none' stroke='%23182433' stroke-width='2.4' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m2 2 10 10L22 2'/%3E%3C/svg%3E") no-repeat right calc(10 * var(--u)) center / calc(20 * var(--u)) calc(12 * var(--u));
        color: var(--ink); font-size: calc(18 * var(--u)); font-weight:600; text-overflow:ellipsis; appearance:none; -webkit-appearance:none; cursor:pointer; outline:none; }
    .nilai-picker-page .search-input-wrap { position:relative; }
    .nilai-picker-page .search-input-wrap .search-icon { position:absolute; left: calc(14 * var(--u)); top:50%; transform:translateY(-50%); display:flex; pointer-events:none; }
    .nilai-picker-page .search-input-wrap input { display:block; width:100%; height: calc(51 * var(--u)); padding:0 calc(10 * var(--u)) 0 calc(80 * var(--u)); border:1px solid #dde2e6; border-radius: calc(10 * var(--u)); background:#fff; color: var(--ink); font-size: calc(16 * var(--u)); outline:none; }
    .nilai-picker-page .search-input-wrap input::placeholder { color:#647182; }
    .nilai-picker-page .filter-field select:focus, .nilai-picker-page .search-input-wrap input:focus { border-color: var(--green); }
    .nilai-picker-page .filter-submit-row { margin-top: calc(31 * var(--u)); flex:none; }
    .nilai-picker-page .filter-submit { display:flex; align-items:center; justify-content:center; gap: calc(16 * var(--u)); width: calc(159 * var(--u)); height: calc(57 * var(--u)); border:0; border-radius: calc(6 * var(--u)); background: var(--green); color:#fff; font-size: calc(17 * var(--u)); font-weight:600; cursor:pointer; }
    .nilai-picker-page .filter-submit:hover { background:#0a5a46; }

    .nilai-picker-page .class-list { display:flex; flex-direction:column; gap: calc(22 * var(--u)); width: calc(995 * var(--u)); max-width:100%; margin-left: calc(4 * var(--u)); }
    .nilai-picker-page .class-card { display:flex; align-items:center; justify-content:space-between; gap: calc(20 * var(--u)); min-height: calc(131 * var(--u)); padding: calc(14 * var(--u)) calc(68 * var(--u)) calc(14 * var(--u)) calc(36 * var(--u));
        border:1px solid #e3e8ea; border-radius: calc(30 * var(--u)); background:#fff; box-shadow: var(--shadow); color: var(--ink); text-decoration:none; }
    .nilai-picker-page .class-card:hover { border-color: var(--green); color: var(--ink); }
    .nilai-picker-page .class-card-main { display:flex; align-items:center; gap: calc(55 * var(--u)); min-width:0; }
    .nilai-picker-page .class-icon-wrap { display:flex; align-items:center; justify-content:center; width: calc(79 * var(--u)); height: calc(79 * var(--u)); flex:none; border-radius:50%; background: var(--soft); }
    .nilai-picker-page .class-card h2 { margin:0 0 0 calc(28 * var(--u)); font-size: calc(20 * var(--u)); font-weight:700; line-height: calc(27 * var(--u)); text-transform:uppercase; color: var(--ink); }
    .nilai-picker-page .class-meta { display:flex; flex-direction:column; font-size: calc(16 * var(--u)); font-weight:600; line-height: calc(24 * var(--u)); }
    .nilai-picker-page .class-meta span { display:flex; align-items:center; gap: calc(11 * var(--u)); }
    .nilai-picker-page .empty-state { padding: calc(28 * var(--u)) calc(20 * var(--u)); border:1px solid #e3e8ea; border-radius: calc(14 * var(--u)); background:#fff; color:#647182; font-size: calc(16 * var(--u)); text-align:center; }

    @media (max-width: 1023.98px) {
        .nilai-picker-page { --u:.75px; width:100%; max-width:100%; margin:0; }
        .nilai-picker-page .page-header { height:auto; margin:0 0 16px; }
        .nilai-picker-page .filter-card { flex-wrap:wrap; gap:12px; height:auto; padding:16px; }
        .nilai-picker-page .filter-field.filter-field { width:100%; margin:0; }
        .nilai-picker-page .filter-submit-row, .nilai-picker-page .filter-submit { width:100%; margin:0; }
        .nilai-picker-page .class-list { width:100%; margin:0; }
        .nilai-picker-page .class-card { padding:14px 18px; }
        .nilai-picker-page .class-card-main { gap:16px; }
        .nilai-picker-page .class-card h2 { margin:0; }
    }
</style>

<div class="nilai-picker-page">
    <div class="page-header">
        <a href="{{ route('admin.laporan') }}" class="back-btn" aria-label="Kembali ke laporan">
            <svg viewBox="425.50 164.50 35.00 31.00" style="width:calc(35.0 * var(--u));height:calc(31.0 * var(--u))" fill="none" aria-hidden="true"><path d="M459 180H427M441 194L427 180L441 166" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" stroke="#0C6B53"/><path d="M459 180H427M441 194L427 180L441 166" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" stroke="#0C6B53"/></svg>
        </a>
        <div>
            <h2>Nilai Santri</h2>
            <p>Kelola dan Lihat Data Nilai Santri</p>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.nilai') }}" class="filter-card">
        <div class="filter-field">
            <label for="nilaiKelas">Kelas</label>
            <select id="nilaiKelas" name="kelas">
                <option value="Semua" @selected($selectedKelas === 'Semua')>Semua Kelas</option>
                @foreach ($kelasOptions as $kelasOption)
                    <option value="{{ $kelasOption }}" @selected($selectedKelas === $kelasOption)>{{ $kelasOption }}</option>
                @endforeach
            </select>
        </div>
        <div class="filter-field">
            <label for="nilaiTahun">Tahun</label>
            <select id="nilaiTahun" name="tahun">
                <option value="Semua" @selected($tahun === 'Semua')>Semua</option>
                @foreach ($yearOptions as $yearOption)
                    <option value="{{ $yearOption }}" @selected($tahun === (string) $yearOption)>{{ $yearOption }}</option>
                @endforeach
            </select>
        </div>
        <div class="filter-field">
            <label for="nilaiSemester">Semester</label>
            <select id="nilaiSemester" name="semester">
                @foreach (['Semua', 'Ganjil', 'Genap'] as $semesterOption)
                    <option value="{{ $semesterOption }}" @selected($semester === $semesterOption)>{{ $semesterOption }}</option>
                @endforeach
            </select>
        </div>
        <div class="filter-field search-field">
            <label for="nilaiCariKelas" class="visually-hidden">Pencarian Kelas</label>
            <div class="search-input-wrap">
                <span class="search-icon" aria-hidden="true"><svg viewBox="935.34 319.35 32.76 32.75" style="width:calc(32.8 * var(--u));height:calc(32.8 * var(--u))" fill="none" aria-hidden="true"><path d="M955.574 341.387C953.271 343.227 950.352 344.115 947.415 343.869C944.478 343.624 941.746 342.263 939.781 340.066C937.816 337.869 936.767 335.003 936.849 332.057C936.931 329.111 938.138 326.308 940.222 324.224C942.306 322.14 945.109 320.933 948.055 320.851C951.001 320.769 953.867 321.819 956.064 323.783C958.26 325.748 959.621 328.48 959.867 331.417C960.113 334.354 959.225 337.273 957.385 339.576L966.193 348.382C966.319 348.5 966.42 348.641 966.49 348.798C966.56 348.956 966.598 349.125 966.601 349.297C966.604 349.469 966.572 349.64 966.508 349.8C966.443 349.959 966.347 350.104 966.225 350.226C966.104 350.348 965.959 350.443 965.799 350.508C965.64 350.572 965.469 350.604 965.297 350.601C965.125 350.598 964.955 350.56 964.798 350.49C964.641 350.42 964.499 350.319 964.382 350.193L955.574 341.387ZM942.034 338.718C940.78 337.464 939.926 335.867 939.58 334.128C939.234 332.389 939.411 330.586 940.089 328.947C940.767 327.309 941.916 325.908 943.389 324.922C944.863 323.936 946.597 323.409 948.37 323.408C950.143 323.407 951.877 323.931 953.352 324.915C954.828 325.899 955.978 327.299 956.658 328.936C957.339 330.574 957.518 332.376 957.174 334.116C956.831 335.856 955.979 337.454 954.727 338.71L954.718 338.718L954.71 338.725C953.027 340.404 950.747 341.346 948.37 341.345C945.993 341.344 943.714 340.399 942.034 338.718Z" fill-rule="evenodd" clip-rule="evenodd" fill="#465362"/></svg></span>
                <input id="nilaiCariKelas" type="search" name="cari" value="{{ $cari }}" placeholder="Cari Kelas...">
            </div>
        </div>
        <div class="filter-submit-row">
            <button type="submit" class="filter-submit">
                <svg viewBox="1250.50 321.50 25.00 28.00" style="width:calc(25.0 * var(--u));height:calc(28.0 * var(--u))" fill="none" aria-hidden="true"><path d="M1272.27 323.509C1266.11 322.83 1259.89 322.83 1253.73 323.509C1253.39 323.547 1253.06 323.677 1252.78 323.884C1252.5 324.092 1252.28 324.37 1252.15 324.689C1252.01 325.008 1251.97 325.357 1252.02 325.698C1252.07 326.04 1252.21 326.361 1252.44 326.629L1257.79 333.151C1259.32 335.02 1260.16 337.35 1260.16 339.753V344.151C1260.16 344.316 1260.2 344.479 1260.27 344.626C1260.35 344.773 1260.46 344.901 1260.59 344.998L1264.53 347.843C1264.65 347.932 1264.8 347.985 1264.95 347.997C1265.1 348.01 1265.25 347.98 1265.39 347.912C1265.53 347.844 1265.64 347.741 1265.72 347.613C1265.8 347.485 1265.84 347.338 1265.84 347.188V339.753C1265.84 337.349 1266.68 335.018 1268.21 333.15L1273.57 326.626C1273.79 326.358 1273.93 326.037 1273.98 325.696C1274.03 325.355 1273.99 325.006 1273.85 324.687C1273.72 324.369 1273.5 324.091 1273.22 323.883C1272.94 323.676 1272.61 323.547 1272.27 323.509Z" fill="white"/></svg>
                Tampilkan
            </button>
        </div>
    </form>

    <div class="class-list">
        @forelse ($kelasList as $kelasItem)
            <a href="{{ route('admin.nilai.detail', ['kelas' => $kelasItem->id, 'tahun' => $tahun, 'semester' => $semester]) }}" class="class-card">
                <div class="class-card-main">
                    <div class="class-icon-wrap">
                        <svg viewBox="460.35 468.50 47.92 38.94" style="width:calc(47.9 * var(--u));height:calc(38.9 * var(--u))" fill="none" aria-hidden="true"><path d="M476.452 494.708C476.284 494.708 476.116 494.733 475.956 494.785C475.047 495.08 474.09 495.27 473.083 495.27C472.075 495.27 471.119 495.08 470.208 494.785C470.048 494.733 469.881 494.708 469.713 494.708C465.357 494.708 461.829 498.251 461.852 502.613C461.862 504.457 463.377 505.939 465.221 505.939H480.944C482.788 505.939 484.304 504.457 484.314 502.613C484.337 498.251 480.808 494.708 476.452 494.708ZM473.083 492.462C476.804 492.462 479.821 489.445 479.821 485.723C479.821 482.002 476.804 478.985 473.083 478.985C469.361 478.985 466.344 482.002 466.344 485.723C466.344 489.445 469.361 492.462 473.083 492.462ZM503.406 470H476.452C474.594 470 473.083 471.562 473.083 473.481V476.739C474.727 476.739 476.248 477.214 477.575 477.988V474.492H502.283V494.708H497.791V490.216H488.806V494.708H483.454C484.795 495.88 485.779 497.427 486.24 499.2H503.406C505.264 499.2 506.775 497.639 506.775 495.72V473.481C506.775 471.562 505.264 470 503.406 470Z" fill="#0C6B53"/></svg>
                    </div>
                    <div>
                        <h2>{{ mb_strtoupper($kelasItem->nama_kelas) }}</h2>
                        <div class="class-meta">
                            <span>
                                <svg viewBox="578.66 475.76 15.89 17.11" style="width:calc(15.9 * var(--u));height:calc(17.1 * var(--u))" fill="none" aria-hidden="true"><path opacity="0.2" d="M592.331 478.48H580.875C580.479 478.48 580.158 478.801 580.158 479.197V481.527C580.158 481.923 580.479 482.244 580.875 482.244H592.331C592.727 482.244 593.048 481.923 593.048 481.527V479.197C593.048 478.801 592.727 478.48 592.331 478.48Z" fill="#465362"/><path d="M582.309 478.48H590.897C592.085 478.48 593.048 479.443 593.048 480.631V489.219C593.048 490.407 592.085 491.37 590.897 491.37H582.309C581.121 491.37 580.158 490.407 580.158 489.219V480.631C580.158 479.443 581.121 478.48 582.309 478.48Z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="#465362"/><path d="M583.513 477.262V479.699M589.736 477.262V479.699M592.746 482.237H580.746" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="#465362"/><path d="M583.47 485.147C583.47 485.242 583.432 485.333 583.365 485.401C583.298 485.468 583.206 485.506 583.111 485.506C583.016 485.506 582.925 485.468 582.858 485.401C582.791 485.333 582.753 485.242 582.753 485.147C582.753 485.052 582.791 484.961 582.858 484.894C582.925 484.827 583.016 484.789 583.111 484.789C583.206 484.789 583.298 484.827 583.365 484.894C583.432 484.961 583.47 485.052 583.47 485.147ZM583.47 488.187C583.47 488.282 583.432 488.373 583.365 488.44C583.298 488.507 583.206 488.545 583.111 488.545C583.016 488.545 582.925 488.507 582.858 488.44C582.791 488.373 582.753 488.282 582.753 488.187C582.753 488.092 582.791 488.001 582.858 487.933C582.925 487.866 583.016 487.828 583.111 487.828C583.206 487.828 583.298 487.866 583.365 487.933C583.432 488.001 583.47 488.092 583.47 488.187ZM586.961 485.147C586.961 485.242 586.923 485.333 586.856 485.401C586.789 485.468 586.698 485.506 586.603 485.506C586.507 485.506 586.416 485.468 586.349 485.401C586.282 485.333 586.244 485.242 586.244 485.147C586.244 485.052 586.282 484.961 586.349 484.894C586.416 484.827 586.507 484.789 586.603 484.789C586.698 484.789 586.789 484.827 586.856 484.894C586.923 484.961 586.961 485.052 586.961 485.147ZM586.961 488.187C586.961 488.282 586.923 488.373 586.856 488.44C586.789 488.507 586.698 488.545 586.603 488.545C586.507 488.545 586.416 488.507 586.349 488.44C586.282 488.373 586.244 488.282 586.244 488.187C586.244 488.092 586.282 488.001 586.349 487.933C586.416 487.866 586.507 487.828 586.603 487.828C586.698 487.828 586.789 487.866 586.856 487.933C586.923 488.001 586.961 488.092 586.961 488.187ZM590.459 485.147C590.459 485.242 590.422 485.333 590.354 485.401C590.287 485.468 590.196 485.506 590.101 485.506C590.006 485.506 589.915 485.468 589.847 485.401C589.78 485.333 589.742 485.242 589.742 485.147C589.742 485.052 589.78 484.961 589.847 484.894C589.915 484.827 590.006 484.789 590.101 484.789C590.196 484.789 590.287 484.827 590.354 484.894C590.422 484.961 590.459 485.052 590.459 485.147Z" fill="#465362" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="#465362"/></svg>
                                {{ $tahun }}
                            </span>
                            <span>
                                <svg viewBox="579.85 500.85 16.54 16.54" style="width:calc(16.5 * var(--u));height:calc(16.5 * var(--u))" fill="none" aria-hidden="true"><path d="M594.895 509.125C594.895 512.864 591.864 515.895 588.125 515.895C584.386 515.895 581.354 512.864 581.354 509.125C581.354 505.385 584.386 502.354 588.125 502.354C591.864 502.354 594.895 505.385 594.895 509.125Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="#465362"/><path d="M590.156 511.833L588.522 510.198C588.268 509.944 588.125 509.6 588.125 509.241V505.062" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="#465362"/></svg>
                                {{ $semester }}
                            </span>
                        </div>
                    </div>
                </div>
                <svg viewBox="1313.95 468.01 21.75 37.09" style="width:calc(21.8 * var(--u));height:calc(37.1 * var(--u))" fill="none" aria-hidden="true"><path d="M1315.45 472.296L1318.23 469.509L1333.42 484.694C1333.67 484.938 1333.86 485.227 1334 485.546C1334.13 485.864 1334.2 486.206 1334.2 486.551C1334.2 486.897 1334.13 487.238 1334 487.557C1333.86 487.876 1333.67 488.165 1333.42 488.408L1318.23 503.601L1315.45 500.815L1329.71 486.555L1315.45 472.296Z" fill="#465362"/></svg>
            </a>
        @empty
            <div class="empty-state">Tidak ada kelas dengan nilai untuk filter yang dipilih.</div>
        @endforelse
    </div>
</div>
@endsection