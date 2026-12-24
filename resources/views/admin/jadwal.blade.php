@extends('layouts.app')

@section('content')
<style>
    .jadwal-admin-page { --u:var(--u-figma); width:calc(983 * var(--u)); margin:calc(13 * var(--u)) 0 0 calc(-14 * var(--u)); padding-bottom:calc(30 * var(--u)); color:#182433; font-family:var(--font-family-base); }
    .jadwal-admin-page svg { display:block; flex:none; }
    .jadwal-admin-page .jadwal-head { display:flex; align-items:flex-start; gap:calc(10 * var(--u)); height:calc(117 * var(--u)); }
    .jadwal-admin-page .jadwal-head .icon-box { display:flex; flex:none; align-items:center; justify-content:center; width:calc(82 * var(--u)); height:calc(82 * var(--u)); border-radius:50%; background:#e5f4f1; color:#0c6b53; }
    .jadwal-admin-page .jadwal-head .icon-box svg { width:calc(48 * var(--u)); height:calc(38 * var(--u)); }
    .jadwal-admin-page .jadwal-head h2 { margin:calc(6 * var(--u)) 0 0; font-size:calc(36 * var(--u)); font-weight:700; line-height:1.15; }
    .jadwal-admin-page .jadwal-head p { margin:0; font-size:calc(20 * var(--u)); font-weight:600; line-height:1.4; }
    .jadwal-admin-page .section-heading { margin:0 0 calc(8 * var(--u)) calc(19 * var(--u)); }
    .jadwal-admin-page .section-heading h3 { margin:0; font-size:calc(25 * var(--u)); font-weight:600; line-height:calc(36 * var(--u)); }
    .jadwal-admin-page .filter-row { display:flex; align-items:flex-start; margin:0 0 calc(33 * var(--u)) calc(15 * var(--u)); }
    .jadwal-admin-page .search-wrap { position:relative; width:calc(383 * var(--u)); height:calc(57 * var(--u)); border:1px solid #dce2e7; border-radius:calc(10 * var(--u)); background:#fff; }
    .jadwal-admin-page .search-wrap:focus-within, .jadwal-admin-page .filter-select:focus { border-color:#0c6b53; outline:none; }
    .jadwal-admin-page .search-submit { position:absolute; left:calc(19 * var(--u)); top:50%; display:flex; align-items:center; justify-content:center; width:calc(41 * var(--u)); height:calc(41 * var(--u)); padding:0; border:0; background:transparent; color:#465362; transform:translateY(-50%); cursor:pointer; }
    .jadwal-admin-page .search-submit svg { width:calc(31 * var(--u)); height:calc(31 * var(--u)); }
    .jadwal-admin-page .search-input { width:100%; height:100%; padding:0 calc(14 * var(--u)) 0 calc(91 * var(--u)); border:0; border-radius:calc(10 * var(--u)); outline:none; background:transparent; font-family:inherit; font-size:calc(16 * var(--u)); font-weight:500; color:#182433; }
    .jadwal-admin-page .filter-select { width:calc(191 * var(--u)); height:calc(57 * var(--u)); margin-left:calc(9 * var(--u)); padding:0 calc(40 * var(--u)) 0 calc(19 * var(--u)); border:1px solid #dce2e7; border-radius:calc(10 * var(--u)); background-color:#fff; background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='961.6 321.3 26.7 16.5'%3E%3Cpath d='M984.485 323.291L986.34 325.148L976.23 335.261C976.068 335.424 975.876 335.553 975.664 335.642C975.451 335.73 975.224 335.775 974.994 335.775C974.764 335.775 974.537 335.73 974.324 335.642C974.112 335.553 973.92 335.424 973.758 335.261L963.643 325.148L965.498 323.293L974.991 332.785L984.485 323.291Z' fill='%23465362'/%3E%3C/svg%3E"); background-repeat:no-repeat; background-position:right calc(11 * var(--u)) center; background-size:calc(26 * var(--u)) calc(15 * var(--u)); appearance:none; -webkit-appearance:none; color:#647182; font-family:inherit; font-size:calc(16 * var(--u)); font-weight:500; }
    .jadwal-admin-page .btn-cari, .jadwal-admin-page .btn-tambah { height:calc(57 * var(--u)); border:0; border-radius:calc(7 * var(--u)); background:#0c6b53; color:#fff; font-family:inherit; font-size:calc(16 * var(--u)); font-weight:600; white-space:nowrap; cursor:pointer; }
    .jadwal-admin-page .btn-cari { width:calc(62 * var(--u)); margin:calc(-2 * var(--u)) 0 0 calc(8 * var(--u)); padding:0; }
    .jadwal-admin-page .btn-tambah { width:calc(228 * var(--u)); margin-left:auto; margin-right:calc(7 * var(--u)); }
    .jadwal-admin-page .btn-cari:hover, .jadwal-admin-page .btn-tambah:hover { background:#0a5a46; }
    .jadwal-admin-page .class-list { display:flex; flex-direction:column; gap:calc(16 * var(--u)); width:calc(963 * var(--u)); margin-left:calc(19 * var(--u)); }
    .jadwal-admin-page .class-card { display:flex; align-items:center; justify-content:space-between; gap:calc(18 * var(--u)); min-height:calc(181 * var(--u)); padding:calc(20 * var(--u)) calc(47 * var(--u)) calc(20 * var(--u)) calc(14 * var(--u)); border:1px solid #dce2e7; border-radius:calc(10 * var(--u)); background:#fff; box-shadow:0 calc(4 * var(--u)) calc(4 * var(--u)) rgba(97,181,92,.45); }
    .jadwal-admin-page .left { display:flex; align-items:center; gap:calc(16 * var(--u)); min-width:0; }
    .jadwal-admin-page .class-icon { display:flex; flex:none; align-items:center; justify-content:center; width:calc(71 * var(--u)); height:calc(71 * var(--u)); border-radius:50%; background:#e5f4f1; color:#0c6b53; }
    .jadwal-admin-page .class-icon svg { width:calc(36 * var(--u)); height:calc(43 * var(--u)); }
    .jadwal-admin-page .class-info { min-width:0; }
    .jadwal-admin-page .class-info h5 { margin:0 0 calc(4 * var(--u)); font-size:calc(20 * var(--u)); font-weight:700; line-height:1.35; }
    .jadwal-admin-page .class-details { display:flex; flex-direction:column; gap:calc(3 * var(--u)); font-size:calc(12 * var(--u)); font-weight:600; }
    .jadwal-admin-page .class-details-top { display:flex; flex-wrap:wrap; column-gap:calc(30 * var(--u)); }
    .jadwal-admin-page .class-detail { display:flex; align-items:center; gap:calc(11 * var(--u)); min-height:calc(20 * var(--u)); }
    .jadwal-admin-page .class-detail svg { width:calc(17 * var(--u)); height:calc(14 * var(--u)); color:#000; }
    .jadwal-admin-page .class-actions { flex:none; width:calc(276 * var(--u)); }
    .jadwal-admin-page .badge-pertemuan { display:flex; align-items:center; justify-content:center; gap:calc(8 * var(--u)); width:calc(122 * var(--u)); height:calc(30 * var(--u)); margin:0 calc(17 * var(--u)) calc(5 * var(--u)) auto; border-radius:999px; background:#e5f4f1; color:#0c6b53; font-size:calc(12 * var(--u)); font-weight:600; white-space:nowrap; }
    .jadwal-admin-page .badge-pertemuan svg { width:calc(12 * var(--u)); height:calc(14 * var(--u)); }
    .jadwal-admin-page .action-row { display:flex; align-items:center; justify-content:flex-end; gap:calc(5 * var(--u)); }
    .jadwal-admin-page .action-row form { margin:0; }
    .jadwal-admin-page .btn-icon { display:flex; flex:none; align-items:center; justify-content:center; width:calc(55 * var(--u)); height:calc(44 * var(--u)); padding:0; border:0; border-radius:calc(5 * var(--u)); cursor:pointer; }
    .jadwal-admin-page .btn-edit { background:#fef3c7; color:#fbbc05; }
    .jadwal-admin-page .btn-delete { background:#fee2e2; color:#a51f23; }
    .jadwal-admin-page .btn-edit svg { width:calc(25 * var(--u)); height:calc(30 * var(--u)); }
    .jadwal-admin-page .btn-delete svg { width:calc(29 * var(--u)); height:calc(31 * var(--u)); }
    .jadwal-admin-page .btn-atur { display:flex; align-items:center; justify-content:space-between; width:calc(156 * var(--u)); height:calc(40 * var(--u)); padding:0 calc(16 * var(--u)); border:2px solid #0c6b53; border-radius:calc(8 * var(--u)); background:#e5f4f1; color:#0c6b53; font-size:calc(13 * var(--u)); font-weight:600; text-decoration:none; white-space:nowrap; }
    .jadwal-admin-page .btn-atur svg { width:calc(26 * var(--u)); height:calc(15 * var(--u)); }
    .jadwal-admin-page .btn-atur:hover { background:#0c6b53; color:#fff; }
    @media (max-width:1023.98px) {
        .jadwal-admin-page { --u:.85px; width:100%; margin:0; }
        .jadwal-admin-page .jadwal-head { height:auto; margin-bottom:16px; }
        .jadwal-admin-page .section-heading { margin-left:0; }
        .jadwal-admin-page .filter-row { flex-wrap:wrap; gap:10px; margin:0 0 16px; }
        .jadwal-admin-page .search-wrap, .jadwal-admin-page .filter-select, .jadwal-admin-page .btn-cari, .jadwal-admin-page .btn-tambah { width:100%; margin:0; }
        .jadwal-admin-page .class-list { width:100%; margin:0; }
        .jadwal-admin-page .class-card { flex-wrap:wrap; padding:16px; }
        .jadwal-admin-page .class-actions { width:auto; margin-left:auto; }
    }
</style>

<div class="jadwal-admin-page">
    @if(session('error'))
        <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
    @endif
    @if(session('success'))
        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
    @endif

    <div class="jadwal-head">
        <div class="icon-box"><svg viewBox="419.2 161.1 47.5 37.8" fill="none" aria-hidden="true"><path d="M464.125 165.375H456V162.531C456 162.308 455.817 162.125 455.594 162.125H452.75C452.527 162.125 452.344 162.308 452.344 162.531V165.375H444.828V162.531C444.828 162.308 444.645 162.125 444.422 162.125H441.578C441.355 162.125 441.172 162.308 441.172 162.531V165.375H433.656V162.531C433.656 162.308 433.473 162.125 433.25 162.125H430.406C430.183 162.125 430 162.308 430 162.531V165.375H421.875C420.976 165.375 420.25 166.101 420.25 167V196.25C420.25 197.149 420.976 197.875 421.875 197.875H464.125C465.024 197.875 465.75 197.149 465.75 196.25V167C465.75 166.101 465.024 165.375 464.125 165.375ZM438.531 188.938C438.531 189.161 438.348 189.344 438.125 189.344H428.781C428.558 189.344 428.375 189.161 428.375 188.938V186.5C428.375 186.277 428.558 186.094 428.781 186.094H438.125C438.348 186.094 438.531 186.277 438.531 186.5V188.938ZM438.531 182.031C438.531 182.255 438.348 182.438 438.125 182.438H428.781C428.558 182.438 428.375 182.255 428.375 182.031V179.594C428.375 179.37 428.558 179.188 428.781 179.188H438.125C438.348 179.188 438.531 179.37 438.531 179.594V182.031ZM457.549 177.395L449.17 189.009C449.095 189.112 448.997 189.197 448.883 189.255C448.769 189.314 448.643 189.344 448.515 189.344C448.387 189.344 448.261 189.314 448.147 189.255C448.033 189.197 447.935 189.112 447.86 189.009L442.061 180.975C441.868 180.706 442.061 180.33 442.391 180.33H445.179C445.438 180.33 445.681 180.457 445.834 180.665L448.515 184.377L453.781 177.08C453.933 176.867 454.177 176.745 454.436 176.745H457.219C457.549 176.75 457.742 177.126 457.549 177.395Z" fill="currentColor"/></svg></div>
        <div>
            <h2>Kelola Jadwal</h2>
            <p>Kelola data Jadwal TQA Darussalam</p>
        </div>
    </div>

    <div class="section-heading">
        <h3>Daftar Kelas</h3>
    </div>

    <form method="GET" action="{{ url('/admin/jadwal') }}" class="filter-row">
        <div class="search-wrap">
            <button type="submit" class="search-submit" aria-label="Cari">
                <svg viewBox="439.8 309.8 31.8 31.8" fill="none" aria-hidden="true"><path d="M459.574 331.387C457.271 333.227 454.352 334.115 451.415 333.869C448.478 333.624 445.746 332.263 443.781 330.066C441.816 327.869 440.767 325.003 440.849 322.057C440.931 319.111 442.138 316.308 444.222 314.224C446.306 312.14 449.109 310.933 452.055 310.851C455.001 310.769 457.867 311.819 460.064 313.783C462.26 315.748 463.621 318.48 463.867 321.417C464.113 324.354 463.225 327.274 461.385 329.576L470.193 338.383C470.319 338.5 470.42 338.641 470.49 338.798C470.56 338.956 470.598 339.125 470.601 339.297C470.604 339.469 470.572 339.64 470.508 339.8C470.443 339.959 470.347 340.104 470.225 340.226C470.104 340.348 469.959 340.443 469.799 340.508C469.64 340.572 469.469 340.604 469.297 340.601C469.125 340.598 468.955 340.56 468.798 340.49C468.641 340.42 468.499 340.319 468.382 340.193L459.574 331.387ZM446.034 328.718C444.78 327.465 443.926 325.867 443.58 324.128C443.234 322.389 443.411 320.586 444.089 318.947C444.767 317.309 445.916 315.908 447.389 314.922C448.863 313.936 450.597 313.409 452.37 313.408C454.143 313.407 455.877 313.932 457.352 314.915C458.828 315.899 459.978 317.299 460.658 318.936C461.339 320.574 461.518 322.376 461.174 324.116C460.831 325.856 459.979 327.454 458.727 328.71L458.718 328.718L458.71 328.725C457.027 330.404 454.747 331.346 452.37 331.345C449.993 331.344 447.714 330.399 446.034 328.718Z" fill-rule="evenodd" clip-rule="evenodd" fill="currentColor"/></svg>
            </button>
            <input type="text" name="q" value="{{ request('q') }}" class="search-input" placeholder="Cari Kelas...">
        </div>

        <select name="mapel" class="filter-select" onchange="this.form.submit()">
            <option value="">Semua Mapel</option>
            @foreach($mapelList ?? [] as $m)
                <option value="{{ $m }}" {{ request('mapel') == $m ? 'selected' : '' }}>{{ $m }}</option>
            @endforeach
        </select>

        <button type="submit" class="btn-cari">Cari</button>

        <button type="button" class="btn-tambah" data-bs-toggle="modal" data-bs-target="#tambahJadwalModal">
            + Tambah Jadwal baru
        </button>
    </form>

    <div class="class-list">
        @forelse ($kelas as $item)
            <article class="class-card">
                <div class="left">
                    <div class="class-icon"><svg viewBox="452.3 459.9 36.4 43.2" fill="none" aria-hidden="true"><path d="M467.692 461.263C467.888 461.103 468.118 460.987 468.365 460.926C468.612 460.865 468.869 460.859 469.118 460.909L486.306 464.347C486.695 464.425 487.046 464.635 487.298 464.942C487.549 465.249 487.687 465.634 487.688 466.031V496.958C487.687 497.356 487.549 497.74 487.298 498.048C487.046 498.355 486.695 498.565 486.306 498.643L469.118 502.08C468.869 502.13 468.612 502.124 468.365 502.062C468.118 502.001 467.889 501.885 467.692 501.724C467.495 501.563 467.337 501.361 467.228 501.131C467.119 500.901 467.063 500.65 467.062 500.396V462.594M477.375 481.493C477.375 481.037 477.194 480.6 476.872 480.278C476.549 479.955 476.112 479.774 475.656 479.774C475.2 479.774 474.763 479.955 474.441 480.278C474.119 480.6 473.938 481.037 473.938 481.493C473.938 481.949 474.119 482.386 474.441 482.708C474.763 483.031 475.2 483.212 475.656 483.212C476.112 483.212 476.549 483.031 476.872 482.708C477.194 482.386 477.375 481.949 477.375 481.493ZM463.625 464.313H455.031C454.575 464.313 454.138 464.494 453.816 464.816C453.494 465.138 453.312 465.575 453.312 466.031V496.958C453.312 497.414 453.494 497.851 453.816 498.174C454.138 498.496 454.575 498.677 455.031 498.677H463.625V464.313ZM467.692 461.263C467.495 461.425 467.336 461.628 467.227 461.858C467.119 462.088 467.062 462.339 467.062 462.594L467.692 461.263Z" fill="currentColor"/></svg></div>
                    <div class="class-info">
                        <h5>{{ strtoupper($item->nama_kelas) }}</h5>
                        <div class="class-details">
                            <div class="class-details-top">
                                <span class="class-detail"><svg viewBox="521.0 451.0 19.0 14.0" fill="none" aria-hidden="true"><path d="M527.1 458C528.744 458 530.075 456.658 530.075 455C530.075 453.342 528.744 452 527.1 452C525.456 452 524.125 453.342 524.125 455C524.125 456.658 525.456 458 527.1 458ZM529.14 458.857H528.92C528.367 459.125 527.753 459.286 527.1 459.286C526.447 459.286 525.836 459.125 525.28 458.857H525.06C523.371 458.857 522 460.239 522 461.943V462.714C522 463.424 522.571 464 523.275 464H530.925C531.629 464 532.2 463.424 532.2 462.714V461.943C532.2 460.239 530.829 458.857 529.14 458.857ZM534.75 458C536.158 458 537.3 456.848 537.3 455.429C537.3 454.009 536.158 452.857 534.75 452.857C533.342 452.857 532.2 454.009 532.2 455.429C532.2 456.848 533.342 458 534.75 458ZM536.025 458.857H535.924C535.555 458.986 535.164 459.071 534.75 459.071C534.336 459.071 533.945 458.986 533.576 458.857H533.475C532.933 458.857 532.434 459.015 531.995 459.27C532.644 459.974 533.05 460.909 533.05 461.943V462.971C533.05 463.03 533.037 463.087 533.034 463.143H537.725C538.429 463.143 539 462.567 539 461.857C539 460.199 537.669 458.857 536.025 458.857Z" fill="currentColor"/></svg> Kapasitas : {{ $item->kapasitas }}</span>
                                <span class="class-detail"><svg viewBox="660.8 450.2 12.5 13.7" fill="none" aria-hidden="true"><path d="M667 451.167C666.226 451.167 665.485 451.474 664.938 452.021C664.391 452.568 664.083 453.31 664.083 454.083C664.083 454.857 664.391 455.599 664.938 456.146C665.485 456.693 666.226 457 667 457C667.774 457 668.515 456.693 669.062 456.146C669.609 455.599 669.917 454.857 669.917 454.083C669.917 453.31 669.609 452.568 669.062 452.021C668.515 451.474 667.774 451.167 667 451.167ZM662.333 462.833H671.667C671.987 462.833 672.25 462.571 672.25 462.25V461.667C672.25 459.415 670.418 457.583 668.167 457.583H665.833C663.582 457.583 661.75 459.415 661.75 461.667V462.25C661.75 462.571 662.012 462.833 662.333 462.833Z" fill="currentColor"/></svg> Jumlah Santri : {{ $item->jumlah_santri ?? 0 }}</span>
                            </div>
                            <div class="class-detail">
                                <svg viewBox="523.0 474.0 15.0 16.0" fill="none" aria-hidden="true"><path d="M529.438 475.132C529.512 475.077 529.599 475.038 529.693 475.017C529.786 474.996 529.883 474.994 529.977 475.011L536.477 476.178C536.625 476.205 536.757 476.276 536.853 476.381C536.948 476.485 537 476.615 537 476.75V487.25C537 487.385 536.948 487.515 536.853 487.62C536.757 487.724 536.625 487.795 536.477 487.822L529.977 488.989C529.883 489.006 529.786 489.004 529.693 488.983C529.599 488.962 529.512 488.923 529.438 488.868C529.364 488.813 529.304 488.744 529.263 488.666C529.221 488.588 529.2 488.503 529.2 488.417V475.583M533.1 481.999C533.1 481.845 533.032 481.696 532.91 481.587C532.788 481.477 532.622 481.416 532.45 481.416C532.278 481.416 532.112 481.477 531.99 481.587C531.868 481.696 531.8 481.845 531.8 481.999C531.8 482.154 531.868 482.303 531.99 482.412C532.112 482.522 532.278 482.583 532.45 482.583C532.622 482.583 532.788 482.522 532.91 482.412C533.032 482.303 533.1 482.154 533.1 481.999ZM527.9 476.167H524.65C524.478 476.167 524.312 476.228 524.19 476.338C524.068 476.447 524 476.596 524 476.75V487.25C524 487.405 524.068 487.553 524.19 487.662C524.312 487.772 524.478 487.833 524.65 487.833H527.9V476.167ZM529.438 475.132C529.363 475.186 529.304 475.255 529.262 475.333C529.221 475.412 529.2 475.497 529.2 475.583L529.438 475.132Z" fill="currentColor"/></svg>
                                <span>
                                    @if($item->ruangan)
                                        {{ $item->ruangan }} (Dalam Masjid)
                                    @else
                                        Belum diatur
                                    @endif
                                </span>
                            </div>
                            <div class="class-detail"><svg viewBox="522.0 498.1 16.0 11.9" fill="none" aria-hidden="true"><path d="M523 500C524.066 499.39 525.272 499.07 526.5 499.07C527.728 499.07 528.934 499.39 530 500V504H531V499.527C531.973 499.159 533.016 499.01 534.053 499.092C535.09 499.174 536.097 499.484 537 500V509C535.968 508.411 534.805 508.092 533.617 508.073C532.429 508.053 531.256 508.333 530.205 508.888L530 509C528.934 508.39 527.728 508.07 526.5 508.07C525.272 508.07 524.066 508.39 523 509V500Z" fill="currentColor"/></svg> {{ $item->mata_pelajaran ?? '-' }}</div>
                            <div class="class-detail"><svg viewBox="523.1 518.1 14.8 14.8" fill="none" aria-hidden="true"><path d="M527.667 521.958C527.667 521.207 527.965 520.486 528.497 519.955C529.028 519.424 529.749 519.125 530.5 519.125C531.251 519.125 531.972 519.424 532.503 519.955C533.035 520.486 533.333 521.207 533.333 521.958C533.333 522.71 533.035 523.43 532.503 523.962C531.972 524.493 531.251 524.792 530.5 524.792C529.749 524.792 529.028 524.493 528.497 523.962C527.965 523.43 527.667 522.71 527.667 521.958ZM527.667 526.208C526.727 526.208 525.827 526.581 525.162 527.246C524.498 527.91 524.125 528.811 524.125 529.75C524.125 530.314 524.349 530.854 524.747 531.253C525.146 531.651 525.686 531.875 526.25 531.875H534.75C535.314 531.875 535.854 531.651 536.253 531.253C536.651 530.854 536.875 530.314 536.875 529.75C536.875 528.811 536.502 527.91 535.838 527.246C535.173 526.581 534.273 526.208 533.333 526.208H527.667Z" fill-rule="evenodd" clip-rule="evenodd" fill="currentColor"/></svg> {{ $item->guru ?? '-' }}</div>
                        </div>
                    </div>
                </div>

                <div class="class-actions">
                    <div class="badge-pertemuan">
                        <svg viewBox="1205.7 446.3 13.1 14.5" fill="none" aria-hidden="true"><path d="M1211.25 448.236C1211.13 448.236 1211.01 448.187 1210.92 448.099C1210.83 448.011 1210.78 447.892 1210.78 447.768C1210.78 447.643 1210.83 447.524 1210.92 447.436C1211.01 447.348 1211.13 447.299 1211.25 447.299H1213.46C1213.58 447.299 1213.7 447.348 1213.79 447.436C1213.88 447.524 1213.93 447.643 1213.93 447.768C1213.93 447.892 1213.88 448.011 1213.79 448.099C1213.7 448.187 1213.58 448.236 1213.46 448.236H1211.25ZM1209.08 448.519C1209.17 448.607 1209.22 448.726 1209.22 448.85C1209.22 448.974 1209.17 449.093 1209.08 449.181L1207.52 450.744C1207.43 450.827 1207.31 450.872 1207.19 450.87C1207.07 450.867 1206.95 450.818 1206.87 450.732C1206.78 450.646 1206.73 450.531 1206.73 450.409C1206.73 450.288 1206.77 450.17 1206.86 450.081L1208.42 448.519C1208.51 448.431 1208.63 448.382 1208.75 448.382C1208.87 448.382 1208.99 448.431 1209.08 448.519Z" fill="currentColor"/><path d="M1212.5 449.162C1211.09 449.162 1209.74 449.722 1208.74 450.718C1207.75 451.715 1207.19 453.066 1207.19 454.475C1207.19 455.884 1207.75 457.235 1208.74 458.231C1209.74 459.228 1211.09 459.787 1212.5 459.787C1213.91 459.787 1215.26 459.228 1216.26 458.231C1217.25 457.235 1217.81 455.884 1217.81 454.475C1217.81 453.066 1217.25 451.715 1216.26 450.718C1215.26 449.722 1213.91 449.162 1212.5 449.162ZM1215.62 451.482C1215.66 451.422 1215.69 451.347 1215.68 451.272C1215.68 451.196 1215.64 451.126 1215.59 451.072C1215.54 451.019 1215.47 450.986 1215.39 450.981C1215.32 450.976 1215.24 450.998 1215.18 451.044L1213.2 452.586L1211.9 453.513C1211.79 453.589 1211.71 453.686 1211.64 453.8C1211.58 453.913 1211.54 454.039 1211.53 454.169C1211.52 454.298 1211.53 454.429 1211.58 454.551C1211.62 454.674 1211.69 454.785 1211.79 454.877C1211.88 454.969 1211.99 455.04 1212.11 455.085C1212.23 455.129 1212.36 455.147 1212.49 455.136C1212.62 455.125 1212.75 455.086 1212.86 455.022C1212.98 454.958 1213.07 454.869 1213.15 454.763L1214.08 453.466L1215.62 451.482Z" fill-rule="evenodd" clip-rule="evenodd" fill="currentColor"/></svg>
                        {{ $item->jumlah_pertemuan ?? 0 }} Pertemuan
                    </div>
                    <div class="action-row">
                        <a href="{{ url('/admin/kelas/'.$item->id.'/edit') }}" class="btn-icon btn-edit" title="Edit kelas" aria-label="Edit kelas">
                            <svg viewBox="1073.7 479.8 24.7 30.3" fill="none" aria-hidden="true"><path d="M1076.08 506.333H1095.92C1096.29 506.333 1096.65 506.483 1096.92 506.748C1097.18 507.014 1097.33 507.374 1097.33 507.75C1097.33 508.126 1097.18 508.486 1096.92 508.752C1096.65 509.017 1096.29 509.167 1095.92 509.167H1076.08C1075.71 509.167 1075.35 509.017 1075.08 508.752C1074.82 508.486 1074.67 508.126 1074.67 507.75C1074.67 507.374 1074.82 507.014 1075.08 506.748C1075.35 506.483 1075.71 506.333 1076.08 506.333ZM1074.67 499.25L1088.83 485.083L1093.08 489.333L1078.92 503.5H1074.67V499.25ZM1090.25 483.667L1093.08 480.833L1097.33 485.083L1094.5 487.918L1090.25 483.667Z" fill-rule="evenodd" clip-rule="evenodd" fill="currentColor"/></svg>
                        </a>
                        <form action="{{ url('/admin/kelas/'.$item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kelas ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-icon btn-delete" title="Hapus kelas" aria-label="Hapus kelas">
                                <svg viewBox="1132.1 479.1 28.8 30.9" fill="none" aria-hidden="true"><path d="M1143.92 484.703V485.219H1149.08V484.703C1149.08 484.019 1148.81 483.364 1148.32 482.88C1147.84 482.397 1147.18 482.125 1146.5 482.125C1145.82 482.125 1145.16 482.397 1144.68 482.88C1144.19 483.364 1143.92 484.019 1143.92 484.703ZM1141.86 485.219V484.703C1141.86 483.472 1142.35 482.292 1143.22 481.422C1144.09 480.551 1145.27 480.062 1146.5 480.062C1147.73 480.062 1148.91 480.551 1149.78 481.422C1150.65 482.292 1151.14 483.472 1151.14 484.703V485.219H1158.88C1159.15 485.219 1159.41 485.327 1159.6 485.521C1159.8 485.714 1159.91 485.976 1159.91 486.25C1159.91 486.524 1159.8 486.786 1159.6 486.979C1159.41 487.173 1159.15 487.281 1158.88 487.281H1157.32L1155.37 504.367C1155.22 505.625 1154.62 506.787 1153.68 507.63C1152.73 508.473 1151.51 508.938 1150.24 508.938H1142.76C1141.49 508.938 1140.27 508.473 1139.32 507.63C1138.38 506.787 1137.78 505.625 1137.63 504.367L1135.68 487.281H1134.12C1133.85 487.281 1133.59 487.173 1133.4 486.979C1133.2 486.786 1133.09 486.524 1133.09 486.25C1133.09 485.976 1133.2 485.714 1133.4 485.521C1133.59 485.327 1133.85 485.219 1134.12 485.219H1141.86ZM1144.44 491.922C1144.44 491.648 1144.33 491.386 1144.14 491.193C1143.94 490.999 1143.68 490.891 1143.41 490.891C1143.13 490.891 1142.87 490.999 1142.68 491.193C1142.48 491.386 1142.38 491.648 1142.38 491.922V502.234C1142.38 502.508 1142.48 502.77 1142.68 502.964C1142.87 503.157 1143.13 503.266 1143.41 503.266C1143.68 503.266 1143.94 503.157 1144.14 502.964C1144.33 502.77 1144.44 502.508 1144.44 502.234V491.922ZM1149.59 490.891C1149.32 490.891 1149.06 490.999 1148.86 491.193C1148.67 491.386 1148.56 491.648 1148.56 491.922V502.234C1148.56 502.508 1148.67 502.77 1148.86 502.964C1149.06 503.157 1149.32 503.266 1149.59 503.266C1149.87 503.266 1150.13 503.157 1150.32 502.964C1150.52 502.77 1150.62 502.508 1150.62 502.234V491.922C1150.62 491.648 1150.52 491.386 1150.32 491.193C1150.13 490.999 1149.87 490.891 1149.59 490.891Z" fill="currentColor"/></svg>
                            </button>
                        </form>
                        <a href="{{ url('/admin/jadwal/'.$item->id.'/atur') }}" class="btn-atur">
                            Atur Jadwal <svg viewBox="1291.6 484.7 26.8 16.2" fill="none" aria-hidden="true"><path d="M1317.18 493.083C1317.32 492.938 1317.39 492.744 1317.38 492.546C1317.38 492.347 1317.29 492.159 1317.15 492.023L1310.57 485.876C1310.42 485.741 1310.23 485.668 1310.03 485.675C1309.83 485.682 1309.64 485.767 1309.51 485.913C1309.37 486.058 1309.3 486.251 1309.3 486.45C1309.31 486.649 1309.4 486.837 1309.54 486.973L1314.8 491.883L1293.28 492.616C1293.18 492.619 1293.08 492.642 1292.99 492.683C1292.9 492.723 1292.82 492.782 1292.75 492.854C1292.69 492.926 1292.63 493.01 1292.6 493.103C1292.56 493.195 1292.55 493.294 1292.55 493.392C1292.56 493.491 1292.58 493.588 1292.62 493.678C1292.66 493.767 1292.72 493.848 1292.79 493.916C1292.86 493.983 1292.95 494.035 1293.04 494.07C1293.13 494.105 1293.23 494.121 1293.33 494.117L1314.85 493.383L1309.94 498.639C1309.8 498.785 1309.73 498.978 1309.74 499.177C1309.75 499.376 1309.83 499.564 1309.98 499.7C1310.12 499.836 1310.32 499.908 1310.51 499.901C1310.71 499.895 1310.9 499.809 1311.04 499.664L1317.18 493.083Z" fill-rule="evenodd" clip-rule="evenodd" fill="currentColor"/></svg>
                        </a>
                    </div>
                </div>
            </article>
        @empty
            <div class="alert alert-info">Belum ada data kelas. Silakan tambah kelas terlebih dahulu di menu Kelola Kelas.</div>
        @endforelse
    </div>
</div>

<!-- Modal Tambah Jadwal Baru -->
<div class="modal fade" id="tambahJadwalModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Tambah Jadwal Baru</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="{{ url('/admin/jadwal') }}" method="POST">
          @csrf
          <div class="modal-body">
              <div class="mb-3">
                  <label class="form-label">Kelas</label>
                  <select name="kelas" class="form-select" required>
                      @foreach($kelas as $item)
                          <option value="{{ $item->nama_kelas }}">{{ $item->nama_kelas }}</option>
                      @endforeach
                  </select>
              </div>
              <div class="mb-3">
                  <label class="form-label">Mata Pelajaran</label>
                  <select name="mata_pelajaran" class="form-select" required>
                      @foreach($mapelList ?? [] as $m)
                          <option value="{{ $m }}">{{ $m }}</option>
                      @endforeach
                  </select>
              </div>
              <div class="mb-3">
                  <label class="form-label">Guru</label>
                  <input type="text" name="guru" class="form-control" required>
              </div>
              <div class="mb-3">
                  <label class="form-label">Hari</label>
                  <select name="hari" class="form-select" required>
                      <option value="Senin">Senin</option>
                      <option value="Selasa">Selasa</option>
                      <option value="Rabu">Rabu</option>
                      <option value="Kamis">Kamis</option>
                      <option value="Jumat">Jumat</option>
                      <option value="Sabtu">Sabtu</option>
                  </select>
              </div>
              <div class="mb-3">
                  <label class="form-label">Waktu Mulai</label>
                  <input type="time" name="waktu_mulai" class="form-control" required>
              </div>
              <div class="mb-3">
                  <label class="form-label">Waktu Selesai</label>
                  <input type="time" name="waktu_selesai" class="form-control" required>
              </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-success" style="background-color: #0b6b4f;">Simpan</button>
          </div>
      </form>
    </div>
  </div>
</div>

@endsection