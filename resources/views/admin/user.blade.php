@extends('layouts.app')

@section('content')
<style>
    .kelola-user-page { --u:var(--u-figma); width:calc(983 * var(--u)); margin:calc(8 * var(--u)) 0 0 calc(-19 * var(--u)); color:#182433; font-family:var(--font-family-base); }
    .kelola-user-page svg { display:block; flex:none; }
    .kelola-user-page .user-shell { width:100%; padding-left:calc(20 * var(--u)); }
    .kelola-user-page .page-header { display:flex; align-items:center; gap:calc(23 * var(--u)); height:calc(83 * var(--u)); margin:0 0 calc(49 * var(--u)) calc(-20 * var(--u)); }
    .kelola-user-page .page-header .icon-box { display:flex; flex:none; align-items:center; justify-content:center; width:calc(82 * var(--u)); height:calc(82 * var(--u)); border-radius:50%; background:#e5f4f1; color:#0c6b53; }
    .kelola-user-page .page-header .icon-box svg { width:calc(56 * var(--u)); height:calc(44 * var(--u)); }
    .kelola-user-page .page-header h2 { margin:0; font-size:calc(32 * var(--u)); font-weight:700; line-height:1.3; }
    .kelola-user-page .page-header p { margin:0; font-size:calc(20 * var(--u)); font-weight:600; line-height:1.4; }
    .kelola-user-page .tab-row { display:flex; align-items:center; gap:calc(42 * var(--u)); margin-bottom:calc(38 * var(--u)); }
    .kelola-user-page .tabs { display:flex; }
    .kelola-user-page .tab-btn { display:inline-flex; align-items:center; justify-content:center; gap:calc(17 * var(--u)); width:calc(228 * var(--u)); height:calc(57 * var(--u)); border:1px solid #dce2e7; border-radius:calc(7 * var(--u)); font-size:calc(19 * var(--u)); font-weight:600; text-decoration:none; }
    .kelola-user-page .tab-btn svg { width:calc(32 * var(--u)); height:calc(28 * var(--u)); }
    .kelola-user-page .tab-btn.active { border-color:#0c6b53; background:#0c6b53; color:#fff; }
    .kelola-user-page .tab-btn.inactive { background:#fff; color:#465362; }
    .kelola-user-page .tab-btn.inactive:hover { background:#f1f7f5; }
    .kelola-user-page .btn-tambah { display:inline-flex; align-items:center; justify-content:center; width:calc(228 * var(--u)); height:calc(57 * var(--u)); border:0; border-radius:calc(7 * var(--u)); background:#0c6b53; color:#fff; font-family:inherit; font-size:calc(19 * var(--u)); font-weight:600; white-space:nowrap; cursor:pointer; }
    .kelola-user-page .btn-tambah:hover { background:#0a5a46; }
    .kelola-user-page .filter-bar { display:flex; align-items:center; gap:calc(20 * var(--u)); margin-bottom:calc(27 * var(--u)); }
    .kelola-user-page .search-wrap { position:relative; width:calc(471 * var(--u)); height:calc(51 * var(--u)); }
    .kelola-user-page .search-submit { position:absolute; left:calc(12 * var(--u)); top:50%; display:flex; align-items:center; justify-content:center; width:calc(41 * var(--u)); height:calc(41 * var(--u)); padding:0; border:0; background:transparent; color:#465362; transform:translateY(-50%); cursor:pointer; }
    .kelola-user-page .search-submit svg { width:calc(31 * var(--u)); height:calc(31 * var(--u)); }
    .kelola-user-page .search-input, .kelola-user-page .filter-select { height:calc(51 * var(--u)); border:1px solid #dce2e7; border-radius:calc(10 * var(--u)); background-color:#fff; box-shadow:none; color:#182433; font-family:inherit; font-size:calc(16 * var(--u)); font-weight:500; }
    .kelola-user-page .search-input { width:100%; padding:0 calc(14 * var(--u)) 0 calc(74 * var(--u)); }
    .kelola-user-page .filter-select { flex:0 0 calc(226 * var(--u)); width:calc(226 * var(--u)); padding:0 calc(56 * var(--u)) 0 calc(28 * var(--u)); color:#647182; appearance:none; -webkit-appearance:none; background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='1080.6 377.7 26.9 15.7'%3E%3Cpath d='M1104.39 378.7L1106.42 380.733L1095.35 391.81C1095.17 391.988 1094.96 392.13 1094.73 392.227C1094.49 392.323 1094.25 392.373 1093.99 392.373C1093.74 392.373 1093.49 392.323 1093.26 392.227C1093.03 392.13 1092.82 391.988 1092.64 391.81L1081.56 380.733L1083.59 378.702L1093.99 389.098L1104.39 378.7Z' fill='%23465362'/%3E%3C/svg%3E"); background-repeat:no-repeat; background-position:right calc(26 * var(--u)) center; background-size:calc(25 * var(--u)) calc(14 * var(--u)); }
    .kelola-user-page .search-input:focus, .kelola-user-page .filter-select:focus { border-color:#0c6b53; outline:none; box-shadow:none; }
    .kelola-user-page .filter-select:disabled { opacity:1; }
    .kelola-user-page .filter-reset { font-size:calc(14 * var(--u)); font-weight:600; color:#0c6b53; text-decoration:none; white-space:nowrap; }
    .kelola-user-page .table-container { width:calc(963 * var(--u)); overflow:hidden; border-radius:calc(10 * var(--u)); background:#fff; box-shadow:0 calc(4 * var(--u)) calc(4 * var(--u)) rgba(97,181,92,.5); }
    .kelola-user-page .table-responsive { overflow-x:auto; }
    .kelola-user-page .user-table { width:100%; margin:0; border-collapse:collapse; }
    .kelola-user-page .user-table th { height:calc(77 * var(--u)); padding:0 calc(8 * var(--u)); border:0; background:#f1f7f5; color:#0c6b53; font-size:calc(19 * var(--u)); font-weight:700; vertical-align:middle; white-space:nowrap; }
    .kelola-user-page .user-table td { height:calc(63 * var(--u)); padding:0 calc(8 * var(--u)); border:0; border-bottom:calc(2 * var(--u)) solid #e9edf0; background:#fff; color:#182433; font-size:calc(16 * var(--u)); font-weight:600; vertical-align:middle; }
    .kelola-user-page .user-table .col-center { text-align:center; }
    .kelola-user-page .user-table .cell-email { overflow-wrap:anywhere; }
    .kelola-user-page.tab-santri .user-table { table-layout:fixed; }
    .kelola-user-page.tab-santri .user-table th, .kelola-user-page.tab-santri .user-table td { text-align:center; }
    .kelola-user-page.tab-santri .user-table .col-no { width:11.423%; }
    .kelola-user-page.tab-santri .user-table th:nth-child(2), .kelola-user-page.tab-santri .user-table td:nth-child(2) { width:20.145%; padding-left:calc(3 * var(--u)); text-align:left; }
    .kelola-user-page.tab-santri .user-table th:nth-child(3) { width:17.653%; }
    .kelola-user-page.tab-santri .user-table td:nth-child(3) { text-transform:uppercase; }
    .kelola-user-page.tab-santri .user-table .col-status { width:15.784%; }
    .kelola-user-page.tab-santri .user-table .col-qr { width:18.692%; }
    .kelola-user-page.tab-santri .user-table .col-aksi { width:16.303%; }
    .kelola-user-page .empty-state { padding:calc(24 * var(--u)) !important; text-align:center !important; color:#6b7280 !important; }
    .kelola-user-page .badge-aktif, .kelola-user-page .badge-nonaktif { display:inline-flex; align-items:center; justify-content:center; width:calc(115 * var(--u)); height:calc(42 * var(--u)); border-radius:calc(7 * var(--u)); font-size:calc(18 * var(--u)); font-weight:600; }
    .kelola-user-page .badge-aktif { background:#e6f8ec; color:#096147; }
    .kelola-user-page .badge-nonaktif { background:#fee2e2; color:#a51f23; }
    .kelola-user-page .action-group { display:flex; align-items:center; justify-content:center; gap:calc(13 * var(--u)); }
    .kelola-user-page .action-group form { margin:0; }
    .kelola-user-page .btn-icon { display:inline-flex; align-items:center; justify-content:center; padding:0; border:0; background:transparent; line-height:1; cursor:pointer; }
    .kelola-user-page .btn-icon:hover { filter:brightness(.94); }
    .kelola-user-page .btn-qr { width:calc(41 * var(--u)); height:calc(41 * var(--u)); color:#000; background:url("data:image/png;base64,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") center/contain no-repeat; }
    .kelola-user-page .btn-qr svg { width:calc(32 * var(--u)); height:calc(22 * var(--u)); }
    .kelola-user-page .btn-print { width:calc(38 * var(--u)); height:calc(35 * var(--u)); color:#000; }
    .kelola-user-page .btn-print svg { width:calc(38 * var(--u)); height:calc(35 * var(--u)); }
    .kelola-user-page .btn-edit, .kelola-user-page .btn-delete { width:calc(55 * var(--u)); height:calc(44 * var(--u)); border-radius:calc(5 * var(--u)); }
    .kelola-user-page .btn-edit { background:#fef3c7; color:#fbbc05; }
    .kelola-user-page .btn-delete { background:#fee2e2; color:#a51f23; }
    .kelola-user-page .btn-edit svg { width:calc(25 * var(--u)); height:calc(29 * var(--u)); }
    .kelola-user-page .btn-delete svg { width:calc(28 * var(--u)); height:calc(30 * var(--u)); }
    .kelola-user-page .visual-pagination { display:flex; align-items:center; justify-content:center; gap:calc(7 * var(--u)); height:calc(68 * var(--u)); }
    .kelola-user-page .visual-pagination span, .kelola-user-page .visual-pagination a { color:#182433; text-decoration:none; display:inline-flex; align-items:center; justify-content:center; width:calc(35 * var(--u)); height:calc(33 * var(--u)); border:1px solid #000; border-radius:calc(2 * var(--u)); font-size:calc(18 * var(--u)); font-weight:500; line-height:1; }
    .kelola-user-page .visual-pagination a:hover { background:#f1f7f5; }
    .kelola-user-page .visual-pagination .current { background:#e5f4f1; border-color:#0c6b53; color:#0c6b53; }
    .kelola-user-page .visual-pagination .disabled { opacity:.4; }
    .kelola-user-page .visual-pagination i { color:#465362; font-size:calc(16 * var(--u)); }

    /* Tab Guru - Desktop 5 */
    .kelola-user-page.tab-guru .user-table { table-layout:fixed; }
    .kelola-user-page.tab-guru .user-table th, .kelola-user-page.tab-guru .user-table td { padding:0 calc(3 * var(--u)); text-align:center; overflow-wrap:anywhere; }
    .kelola-user-page.tab-guru .user-table th { font-size:calc(17 * var(--u)); line-height:calc(26 * var(--u)); white-space:normal; overflow-wrap:normal; }
    .kelola-user-page.tab-guru .user-table th:nth-child(1), .kelola-user-page.tab-guru .user-table td:nth-child(1) { width:6.438%; }
    .kelola-user-page.tab-guru .user-table th:nth-child(2), .kelola-user-page.tab-guru .user-table td:nth-child(2) { width:12.669%; text-align:left; }
    .kelola-user-page.tab-guru .user-table th:nth-child(3), .kelola-user-page.tab-guru .user-table td:nth-child(3) { width:12.877%; }
    .kelola-user-page.tab-guru .user-table th:nth-child(4), .kelola-user-page.tab-guru .user-table td:nth-child(4) { width:14.953%; }
    .kelola-user-page.tab-guru .user-table th:nth-child(5), .kelola-user-page.tab-guru .user-table td:nth-child(5) { width:23.676%; }
    .kelola-user-page.tab-guru .user-table th:nth-child(6), .kelola-user-page.tab-guru .user-table td:nth-child(6) { width:13.499%; }
    .kelola-user-page.tab-guru .user-table th:nth-child(7), .kelola-user-page.tab-guru .user-table td:nth-child(7) { width:15.888%; padding:0; }
    .kelola-user-page.tab-guru .user-table td.cell-email { text-decoration:underline; }
    .kelola-user-page.tab-guru .user-table td.empty-state { width:auto; }

    /* Tab Admin - Desktop 7 */
    .kelola-user-page.tab-admin .user-table { table-layout:fixed; }
    .kelola-user-page.tab-admin .user-table th, .kelola-user-page.tab-admin .user-table td { padding:0 calc(3 * var(--u)); text-align:center; overflow-wrap:anywhere; }
    .kelola-user-page.tab-admin .user-table th { font-size:calc(17 * var(--u)); overflow-wrap:normal; }
    .kelola-user-page.tab-admin .user-table th:nth-child(1), .kelola-user-page.tab-admin .user-table td:nth-child(1) { width:6.438%; }
    .kelola-user-page.tab-admin .user-table th:nth-child(2), .kelola-user-page.tab-admin .user-table td:nth-child(2) { width:18.899%; text-align:left; }
    .kelola-user-page.tab-admin .user-table th:nth-child(3), .kelola-user-page.tab-admin .user-table td:nth-child(3) { width:16.407%; }
    .kelola-user-page.tab-admin .user-table th:nth-child(4), .kelola-user-page.tab-admin .user-table td:nth-child(4) { width:28.868%; }
    .kelola-user-page.tab-admin .user-table th:nth-child(5), .kelola-user-page.tab-admin .user-table td:nth-child(5) { width:13.499%; }
    .kelola-user-page.tab-admin .user-table th:nth-child(6), .kelola-user-page.tab-admin .user-table td:nth-child(6) { width:15.888%; padding:0; }
    .kelola-user-page.tab-admin .user-table td.cell-email { text-decoration:underline; }
    .kelola-user-page.tab-admin .user-table td.empty-state { width:auto; }
    @media (max-width:1023.98px) {
        .kelola-user-page { --u:.85px; width:100%; margin:0; }
        .kelola-user-page .user-shell { padding:0; }
        .kelola-user-page .page-header { height:auto; margin:0 0 20px; }
        .kelola-user-page .tab-row, .kelola-user-page .filter-bar { flex-wrap:wrap; gap:10px; margin-bottom:14px; }
        .kelola-user-page .tabs { width:100%; }
        .kelola-user-page .tab-btn { flex:1; width:auto; }
        .kelola-user-page .btn-tambah, .kelola-user-page .search-wrap { width:100%; }
        .kelola-user-page .filter-select { flex:1 1 40%; width:auto; }
        .kelola-user-page .table-container { width:100%; }
        .kelola-user-page .user-table { min-width:760px; }
    }
    .kelola-user-page .btn-qr { position:relative; width:calc(51 * var(--u)); height:calc(51 * var(--u)); margin:calc(-5 * var(--u)); }
    .kelola-user-page .btn-qr::before { content:''; position:absolute; inset:0; background:rgba(255,255,255,.2); backdrop-filter:blur(calc(1 * var(--u))); }
    .kelola-user-page .btn-qr svg { position:relative; }
</style>

@php
    $colspan = match ($tab) {
        'guru' => 7,
        'admin' => 6,
        'santri' => 6,
        default => 5,
    };
@endphp

<div class="kelola-user-page tab-{{ $tab }}">
    <div class="user-shell">
    <!-- Header, baris tab, filter, dan tabel memakai lebar shell yang sama. -->
    <div class="page-header">
        <div class="icon-box"><svg viewBox="410.0 151.0 56.0 44.0" fill="none" aria-hidden="true"><path d="M427.2 173C432.423 173 436.65 168.303 436.65 162.5C436.65 156.697 432.423 152 427.2 152C421.977 152 417.75 156.697 417.75 162.5C417.75 168.303 421.977 173 427.2 173ZM433.68 176H432.98C431.225 176.938 429.276 177.5 427.2 177.5C425.124 177.5 423.184 176.938 421.42 176H420.72C415.354 176 411 180.838 411 186.8V189.5C411 191.984 412.814 194 415.05 194H439.35C441.586 194 443.4 191.984 443.4 189.5V186.8C443.4 180.838 439.046 176 433.68 176ZM451.5 173C455.972 173 459.6 168.969 459.6 164C459.6 159.031 455.972 155 451.5 155C447.028 155 443.4 159.031 443.4 164C443.4 168.969 447.028 173 451.5 173ZM455.55 176H455.229C454.057 176.45 452.816 176.75 451.5 176.75C450.184 176.75 448.943 176.45 447.771 176H447.45C445.729 176 444.142 176.553 442.75 177.444C444.809 179.909 446.1 183.181 446.1 186.8V190.4C446.1 190.606 446.058 190.803 446.049 191H460.95C463.186 191 465 188.984 465 186.5C465 180.697 460.773 176 455.55 176Z" fill="currentColor"/></svg></div>
        <div>
            <h2>Kelola User</h2>
            <p>Kelola data santri, guru dan Admin...</p>
        </div>
    </div>

    @include('partials.alerts')

    <div class="tab-row">
        <div class="tabs">
            <a href="{{ url('/admin/user?tab=santri') }}" class="tab-btn {{ $tab == 'santri' ? 'active' : 'inactive' }}"><svg viewBox="469.0 277.3 34.2 28.4" fill="none" aria-hidden="true"><path d="M478.276 278.3C480.096 278.3 481.576 279.78 481.576 281.6C481.576 283.42 480.096 284.9 478.276 284.9C476.456 284.9 474.976 283.42 474.976 281.6C474.976 279.78 476.456 278.3 478.276 278.3ZM474.563 303.05V298.925H473.645C473.083 298.925 472.686 298.373 472.862 297.837L474.47 293.021L472.991 294.97C472.439 295.697 471.403 295.836 470.681 295.29C469.959 294.743 469.809 293.702 470.361 292.98L473.398 288.973C474.553 287.447 476.363 286.55 478.276 286.55C480.189 286.55 481.999 287.447 483.154 288.973L486.191 292.98C486.742 293.707 486.598 294.743 485.871 295.29C485.144 295.836 484.108 295.697 483.561 294.97L482.081 293.021L483.685 297.837C483.865 298.373 483.463 298.925 482.901 298.925H481.983V303.05C481.983 303.963 481.246 304.7 480.333 304.7C479.42 304.7 478.683 303.963 478.683 303.05V298.925H477.858V303.05C477.858 303.963 477.121 304.7 476.208 304.7C475.295 304.7 474.558 303.963 474.558 303.05H474.563ZM494.776 278.3C496.596 278.3 498.076 279.78 498.076 281.6C498.076 283.42 496.596 284.9 494.776 284.9C492.956 284.9 491.476 283.42 491.476 281.6C491.476 279.78 492.956 278.3 494.776 278.3ZM494.363 298.1V303.05C494.363 303.963 493.626 304.7 492.713 304.7C491.801 304.7 491.063 303.963 491.063 303.05V293.795L490.398 294.852C489.913 295.625 488.893 295.852 488.124 295.367C487.356 294.882 487.124 293.862 487.609 293.093L490.274 288.86C491.182 287.421 492.765 286.545 494.461 286.545H495.095C496.797 286.545 498.38 287.416 499.282 288.86L501.948 293.098C502.433 293.872 502.201 294.888 501.433 295.372C500.664 295.857 499.643 295.625 499.159 294.857L498.493 293.8V303.055C498.493 303.968 497.756 304.705 496.843 304.705C495.931 304.705 495.193 303.968 495.193 303.055V298.105H494.368L494.363 298.1Z" fill="currentColor"/></svg> Santri</a>
            <a href="{{ url('/admin/user?tab=guru') }}" class="tab-btn {{ $tab == 'guru' ? 'active' : 'inactive' }}"><svg viewBox="707.0 280.0 34.0 29.0" fill="none" aria-hidden="true"><path d="M718.4 299.562C718.281 299.562 718.161 299.581 718.047 299.62C717.399 299.842 716.718 299.984 716 299.984C715.283 299.984 714.601 299.842 713.953 299.62C713.839 299.581 713.72 299.562 713.6 299.562C710.497 299.562 707.984 302.225 708 305.501C708.007 306.886 709.087 308 710.4 308H721.6C722.914 308 723.993 306.886 724 305.501C724.017 302.225 721.503 299.562 718.4 299.562ZM716 297.875C718.651 297.875 720.8 295.608 720.8 292.812C720.8 290.017 718.651 287.75 716 287.75C713.349 287.75 711.2 290.017 711.2 292.812C711.2 295.608 713.349 297.875 716 297.875ZM737.6 281H718.4C717.077 281 716 282.173 716 283.615V286.062C717.171 286.062 718.255 286.42 719.2 287.001V284.375H736.8V299.562H733.6V296.188H727.2V299.562H723.388C724.343 300.443 725.044 301.605 725.373 302.938H737.6C738.924 302.938 740 301.764 740 300.322V283.615C740 282.173 738.924 281 737.6 281Z" fill="currentColor"/></svg> Guru</a>
            <a href="{{ url('/admin/user?tab=admin') }}" class="tab-btn {{ $tab == 'admin' ? 'active' : 'inactive' }}"><svg viewBox="928.8 276.1 31.2 31.0" fill="none" aria-hidden="true"><path d="M941.447 288.108C944.485 288.108 946.947 285.646 946.947 282.608C946.947 279.571 944.485 277.108 941.447 277.108C938.41 277.108 935.947 279.571 935.947 282.608C935.947 285.646 938.41 288.108 941.447 288.108Z" fill="currentColor"/><path d="M943.07 304.168C942.767 303.869 942.57 303.479 942.507 303.058C942.444 302.636 942.519 302.206 942.722 301.831L943.208 300.914L942.208 300.612C941.801 300.484 941.446 300.227 941.198 299.88C940.95 299.532 940.822 299.113 940.833 298.687V296.808C940.833 296.383 940.969 295.969 941.221 295.627C941.474 295.285 941.83 295.034 942.236 294.91L943.235 294.608L942.758 293.691C942.562 293.321 942.487 292.899 942.545 292.484C942.602 292.069 942.79 291.683 943.079 291.381C942.374 291.289 941.664 291.24 940.953 291.234C938.852 291.185 936.766 291.599 934.844 292.449C932.922 293.298 931.211 294.561 929.833 296.148V303.252C929.833 303.495 929.93 303.728 930.102 303.9C930.274 304.072 930.507 304.168 930.75 304.168H943.07Z" fill="currentColor"/><path d="M958.892 296.505L957.058 295.955C956.931 295.502 956.753 295.065 956.527 294.653L957.443 292.948C957.479 292.885 957.492 292.812 957.48 292.74C957.468 292.668 957.433 292.603 957.379 292.554L956.05 291.216C955.999 291.166 955.933 291.133 955.863 291.122C955.792 291.11 955.72 291.121 955.656 291.152L953.96 292.068C953.543 291.841 953.103 291.657 952.649 291.518L952.09 289.685C952.065 289.617 952.02 289.559 951.961 289.518C951.902 289.477 951.832 289.455 951.76 289.456H949.853C949.782 289.458 949.713 289.482 949.655 289.524C949.598 289.567 949.555 289.626 949.532 289.694L948.982 291.527C948.52 291.663 948.074 291.851 947.653 292.087L945.994 291.17C945.93 291.136 945.856 291.123 945.784 291.132C945.711 291.142 945.644 291.175 945.591 291.225L944.243 292.545C944.19 292.596 944.155 292.663 944.144 292.736C944.132 292.809 944.145 292.883 944.179 292.948L945.096 294.617C944.85 295.031 944.65 295.47 944.5 295.927L942.667 296.487C942.597 296.507 942.536 296.549 942.493 296.607C942.45 296.665 942.427 296.735 942.428 296.807V298.687C942.427 298.759 942.45 298.829 942.493 298.887C942.536 298.945 942.597 298.987 942.667 299.007L944.5 299.567C944.637 300.016 944.822 300.449 945.05 300.859L944.133 302.601C944.099 302.666 944.086 302.74 944.098 302.813C944.109 302.886 944.144 302.953 944.197 303.004L945.563 304.333C945.616 304.384 945.684 304.416 945.756 304.426C945.828 304.436 945.902 304.423 945.967 304.388L947.681 303.472C948.088 303.692 948.519 303.867 948.964 303.994L949.514 305.873C949.537 305.943 949.581 306.003 949.641 306.046C949.7 306.088 949.771 306.112 949.844 306.112H951.723C951.795 306.11 951.864 306.086 951.921 306.043C951.979 306 952.022 305.941 952.044 305.873L952.594 303.994C953.034 303.868 953.458 303.692 953.859 303.472L955.592 304.388C955.656 304.423 955.73 304.436 955.802 304.426C955.874 304.416 955.942 304.384 955.995 304.333L957.333 303.004C957.384 302.951 957.416 302.884 957.426 302.811C957.436 302.739 957.423 302.665 957.388 302.601L956.472 300.877C956.69 300.476 956.866 300.052 956.994 299.612L958.827 299.053C958.896 299.031 958.957 298.989 959.001 298.931C959.045 298.874 959.071 298.805 959.075 298.732V296.835C959.077 296.769 959.061 296.703 959.029 296.645C958.997 296.586 958.949 296.538 958.892 296.505ZM950.797 300.832C950.191 300.833 949.599 300.655 949.094 300.32C948.589 299.985 948.195 299.507 947.962 298.948C947.729 298.389 947.667 297.773 947.784 297.178C947.901 296.584 948.192 296.037 948.62 295.608C949.048 295.179 949.593 294.887 950.188 294.768C950.782 294.649 951.398 294.709 951.958 294.941C952.518 295.172 952.996 295.564 953.333 296.068C953.67 296.572 953.85 297.164 953.85 297.77C953.85 298.58 953.529 299.358 952.956 299.932C952.384 300.506 951.608 300.829 950.797 300.832Z" fill="currentColor"/></svg> Admin</a>
        </div>
        <button class="btn-tambah" data-bs-toggle="modal" data-bs-target="#tambahUserModal">
            + Tambah {{ ucfirst($tab) }}
        </button>
    </div>

    <form method="GET" action="{{ url('/admin/user') }}" class="filter-bar">
        <input type="hidden" name="tab" value="{{ $tab }}">
        <div class="search-wrap">
            <button type="submit" class="search-submit" aria-label="Cari"><svg viewBox="433.8 369.8 31.8 31.8" fill="none" aria-hidden="true"><path d="M453.574 391.387C451.272 393.227 448.352 394.115 445.415 393.869C442.478 393.624 439.747 392.263 437.782 390.066C435.817 387.869 434.768 385.004 434.85 382.057C434.932 379.111 436.139 376.308 438.223 374.224C440.307 372.14 443.11 370.933 446.056 370.851C449.002 370.769 451.868 371.819 454.064 373.783C456.261 375.748 457.622 378.48 457.868 381.417C458.113 384.354 457.225 387.274 455.385 389.576L464.193 398.383C464.319 398.5 464.42 398.641 464.49 398.798C464.56 398.956 464.598 399.125 464.601 399.297C464.604 399.469 464.572 399.64 464.508 399.8C464.444 399.959 464.348 400.104 464.226 400.226C464.104 400.348 463.959 400.443 463.8 400.508C463.64 400.572 463.469 400.604 463.297 400.601C463.125 400.598 462.956 400.56 462.799 400.49C462.641 400.42 462.5 400.319 462.383 400.193L453.574 391.387ZM440.034 388.719C438.78 387.465 437.926 385.867 437.58 384.128C437.234 382.389 437.411 380.586 438.089 378.947C438.767 377.309 439.916 375.908 441.39 374.922C442.864 373.936 444.597 373.409 446.37 373.408C448.144 373.407 449.878 373.932 451.353 374.915C452.828 375.899 453.979 377.299 454.659 378.936C455.339 380.574 455.519 382.376 455.175 384.116C454.831 385.856 453.979 387.454 452.727 388.71L452.719 388.719L452.71 388.725C451.027 390.404 448.747 391.346 446.371 391.345C443.994 391.344 441.715 390.399 440.034 388.719Z" fill-rule="evenodd" clip-rule="evenodd" fill="currentColor"/></svg></button>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control search-input" placeholder="{{ $tab == 'guru' ? 'Cari Santri...' : 'Cari '.ucfirst($tab).'...' }}">
        </div>
        @if($tab == 'santri')
            <select name="kelas" class="form-select filter-select" onchange="this.form.submit()">
                <option value="">Semua Kelas</option>
                @foreach ($kelasList as $kelas)
                    <option value="{{ $kelas->nama_kelas }}" {{ request('kelas') == $kelas->nama_kelas ? 'selected' : '' }}>{{ $kelas->nama_kelas }}</option>
                @endforeach
            </select>
        @elseif($tab == 'guru')
            <select class="form-select filter-select" aria-label="Filter kelas" disabled>
                <option>Semua Kelas</option>
            </select>
        @elseif($tab == 'admin')
            <select class="form-select filter-select" aria-label="Filter kelas" disabled>
                <option>Semua Kelas</option>
            </select>
        @endif
        <select name="status" class="form-select filter-select" onchange="this.form.submit()">
            <option value="">Semua Status</option>
            @foreach (config('simak.status') as $st)
                <option value="{{ $st }}" {{ request('status') == $st ? 'selected' : '' }}>{{ $st }}</option>
            @endforeach
        </select>
        @if(request('q') || request('kelas') || request('status'))
            <a href="{{ url('/admin/user?tab='.$tab) }}" class="filter-reset"><i class="fa-solid fa-xmark"></i> Reset</a>
        @endif
    </form>

    <div class="table-container">
        <div class="table-responsive">
            <table class="table user-table">
                <thead>
                    <tr>
                        <th class="col-center col-no">NO</th>
                        <th class="cell-nama">Nama {{ ucfirst($tab) }}</th>
                        @if($tab == 'guru')
                            <th>NIP/NIK</th>
                            <th>Jenis<br>Kelamin</th>
                        @elseif($tab == 'admin')
                            <th>Jenis Kelamin</th>
                        @elseif($tab == 'santri')
                            <th>Kelas</th>
                        @endif

                        @if($tab != 'santri')
                            <th class="cell-email">Email</th>
                        @endif

                        <th class="col-center col-status">Status</th>

                        @if($tab == 'santri')
                            <th class="col-center col-qr">QR Barcode</th>
                        @endif
                        <th class="col-center col-aksi">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data as $index => $item)
                        <tr>
                            <td class="col-center cell-no">{{ $data->firstItem() + $index }}</td>
                            <td class="cell-nama">{{ $item->nama ?? $item->name }}</td>

                            @if($tab == 'guru')
                                <td>{{ $item->nip_nik ?? '-' }}</td>
                                <td>{{ $item->jenis_kelamin ?? '-' }}</td>
                            @elseif($tab == 'admin')
                                <td>{{ $item->jenis_kelamin ?? '-' }}</td>
                            @elseif($tab == 'santri')
                                <td>{{ $item->kelas }}</td>
                            @endif

                            @if($tab != 'santri')
                                <td class="cell-email">{!! str_replace('@', '<wbr>@', e($item->email)) !!}</td>
                            @endif

                            <td class="col-center cell-status">
                                <span class="{{ ($item->status ?? 'Aktif') == 'Aktif' ? 'badge-aktif' : 'badge-nonaktif' }}">{{ $item->status ?? 'Aktif' }}</span>
                            </td>

                            @if($tab == 'santri')
                                <td class="col-center cell-qr">
                                    <div class="action-group">
                                        <a href="{{ url('/admin/santri/'.$item->id.'/qr') }}" class="btn-icon btn-qr" target="_blank" title="Lihat QR" aria-label="Lihat QR">
                                            <svg viewBox="1088.2 536.2 33.7 23.7" fill="none" aria-hidden="true"><path d="M1105 537.167C1100.64 537.167 1096.71 538.918 1093.89 541.088C1092.47 542.175 1091.31 543.382 1090.49 544.555C1089.69 545.708 1089.17 546.918 1089.17 548C1089.17 549.082 1089.69 550.292 1090.49 551.443C1091.31 552.618 1092.47 553.825 1093.89 554.91C1096.71 557.083 1100.64 558.833 1105 558.833C1109.36 558.833 1113.29 557.082 1116.11 554.912C1117.53 553.825 1118.69 552.618 1119.5 551.445C1120.3 550.292 1120.83 549.082 1120.83 548C1120.83 546.918 1120.3 545.708 1119.5 544.557C1118.69 543.382 1117.53 542.175 1116.11 541.09C1113.29 538.917 1109.36 537.167 1105 537.167ZM1098.75 548C1098.75 546.342 1099.41 544.753 1100.58 543.581C1101.75 542.409 1103.34 541.75 1105 541.75C1106.66 541.75 1108.25 542.409 1109.42 543.581C1110.59 544.753 1111.25 546.342 1111.25 548C1111.25 549.658 1110.59 551.247 1109.42 552.419C1108.25 553.592 1106.66 554.25 1105 554.25C1103.34 554.25 1101.75 553.592 1100.58 552.419C1099.41 551.247 1098.75 549.658 1098.75 548Z" fill-rule="evenodd" clip-rule="evenodd" fill="currentColor"/><path d="M1105 544.25C1104.01 544.25 1103.05 544.645 1102.35 545.348C1101.65 546.052 1101.25 547.005 1101.25 548C1101.25 548.995 1101.65 549.948 1102.35 550.652C1103.05 551.355 1104.01 551.75 1105 551.75C1105.99 551.75 1106.95 551.355 1107.65 550.652C1108.35 549.948 1108.75 548.995 1108.75 548C1108.75 547.005 1108.35 546.052 1107.65 545.348C1106.95 544.645 1105.99 544.25 1105 544.25Z" fill="currentColor"/></svg>
                                        </a>
                                        <a href="{{ url('/admin/santri/'.$item->id.'/qr') }}" class="btn-icon btn-print" target="_blank" title="Cetak QR" aria-label="Cetak QR">
                                            <svg viewBox="1138.7 527.5 38.7 35.0" fill="none" aria-hidden="true"><path d="M1169 534.917V532.625C1169 531.531 1168.57 530.482 1167.79 529.708C1167.02 528.935 1165.97 528.5 1164.87 528.5H1151.12C1150.03 528.5 1148.98 528.935 1148.21 529.708C1147.43 530.482 1147 531.531 1147 532.625V534.918L1143.79 534.917C1142.7 534.917 1141.65 535.351 1140.87 536.125C1140.1 536.898 1139.67 537.948 1139.67 539.042V550.034C1139.67 551.615 1140.29 553.13 1141.41 554.248C1142.53 555.365 1144.04 555.993 1145.62 555.993L1147 555.995L1147 557.375C1147 558.469 1147.43 559.518 1148.21 560.292C1148.98 561.065 1150.03 561.5 1151.12 561.5H1164.88C1165.97 561.5 1167.02 561.065 1167.8 560.292C1168.57 559.518 1169 558.469 1169 557.375V555.995H1170.38C1171.96 555.994 1173.47 555.366 1174.59 554.248C1175.71 553.131 1176.34 551.616 1176.34 550.036L1176.35 539.042C1176.35 537.948 1175.91 536.9 1175.14 536.126C1174.37 535.353 1173.32 534.918 1172.22 534.917H1169ZM1164.87 542.25H1151.12C1150.76 542.25 1150.41 542.105 1150.15 541.847C1149.89 541.589 1149.75 541.24 1149.75 540.875V532.625C1149.75 531.866 1150.37 531.25 1151.12 531.25H1164.87C1165.24 531.25 1165.59 531.395 1165.85 531.653C1166.1 531.911 1166.25 532.26 1166.25 532.625V540.875C1166.25 541.24 1166.1 541.589 1165.85 541.847C1165.59 542.105 1165.24 542.25 1164.87 542.25ZM1164.88 558.75H1151.12C1150.76 558.75 1150.41 558.605 1150.15 558.347C1149.89 558.089 1149.75 557.74 1149.75 557.375L1149.75 555.995H1166.25V557.375C1166.25 557.74 1166.11 558.089 1165.85 558.347C1165.59 558.605 1165.24 558.75 1164.88 558.75Z" fill="currentColor"/></svg>
                                        </a>
                                    </div>
                                </td>
                            @endif

                            <td class="col-center cell-aksi">
                                <div class="action-group">
                                    <a href="{{ url('/admin/user/'.$item->id.'/edit?tab='.$tab) }}" class="btn-icon btn-edit" title="Edit" aria-label="Edit">
                                        <svg viewBox="1249.7 529.8 24.7 30.3" fill="none" aria-hidden="true"><path d="M1252.08 556.333H1271.92C1272.29 556.333 1272.65 556.483 1272.92 556.748C1273.18 557.014 1273.33 557.374 1273.33 557.75C1273.33 558.126 1273.18 558.486 1272.92 558.752C1272.65 559.017 1272.29 559.167 1271.92 559.167H1252.08C1251.71 559.167 1251.35 559.017 1251.08 558.752C1250.82 558.486 1250.67 558.126 1250.67 557.75C1250.67 557.374 1250.82 557.014 1251.08 556.748C1251.35 556.483 1251.71 556.333 1252.08 556.333ZM1250.67 549.25L1264.83 535.083L1269.08 539.333L1254.92 553.5H1250.67V549.25ZM1266.25 533.667L1269.08 530.833L1273.33 535.083L1270.5 537.918L1266.25 533.667Z" fill-rule="evenodd" clip-rule="evenodd" fill="currentColor"/></svg>
                                    </a>

                                    <form action="{{ url('/admin/user/'.$item->id) }}?tab={{ $tab }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-icon btn-delete" onclick="return confirm('Yakin hapus data ini?')" title="Hapus" aria-label="Hapus"><svg viewBox="1315.1 531.1 28.8 30.9" fill="none" aria-hidden="true"><path d="M1326.92 536.703V537.219H1332.08V536.703C1332.08 536.019 1331.81 535.364 1331.32 534.88C1330.84 534.397 1330.18 534.125 1329.5 534.125C1328.82 534.125 1328.16 534.397 1327.68 534.88C1327.19 535.364 1326.92 536.019 1326.92 536.703ZM1324.86 537.219V536.703C1324.86 535.472 1325.35 534.292 1326.22 533.422C1327.09 532.551 1328.27 532.062 1329.5 532.062C1330.73 532.062 1331.91 532.551 1332.78 533.422C1333.65 534.292 1334.14 535.472 1334.14 536.703V537.219H1341.88C1342.15 537.219 1342.41 537.327 1342.6 537.521C1342.8 537.714 1342.91 537.976 1342.91 538.25C1342.91 538.524 1342.8 538.786 1342.6 538.979C1342.41 539.173 1342.15 539.281 1341.88 539.281H1340.32L1338.37 556.367C1338.22 557.625 1337.62 558.787 1336.68 559.63C1335.73 560.473 1334.51 560.938 1333.24 560.938H1325.76C1324.49 560.938 1323.27 560.473 1322.32 559.63C1321.38 558.787 1320.78 557.625 1320.63 556.367L1318.68 539.281H1317.12C1316.85 539.281 1316.59 539.173 1316.4 538.979C1316.2 538.786 1316.09 538.524 1316.09 538.25C1316.09 537.976 1316.2 537.714 1316.4 537.521C1316.59 537.327 1316.85 537.219 1317.12 537.219H1324.86ZM1327.44 543.922C1327.44 543.648 1327.33 543.386 1327.14 543.193C1326.94 542.999 1326.68 542.891 1326.41 542.891C1326.13 542.891 1325.87 542.999 1325.68 543.193C1325.48 543.386 1325.38 543.648 1325.38 543.922V554.234C1325.38 554.508 1325.48 554.77 1325.68 554.964C1325.87 555.157 1326.13 555.266 1326.41 555.266C1326.68 555.266 1326.94 555.157 1327.14 554.964C1327.33 554.77 1327.44 554.508 1327.44 554.234V543.922ZM1332.59 542.891C1332.32 542.891 1332.06 542.999 1331.86 543.193C1331.67 543.386 1331.56 543.648 1331.56 543.922V554.234C1331.56 554.508 1331.67 554.77 1331.86 554.964C1332.06 555.157 1332.32 555.266 1332.59 555.266C1332.87 555.266 1333.13 555.157 1333.32 554.964C1333.52 554.77 1333.62 554.508 1333.62 554.234V543.922C1333.62 543.648 1333.52 543.386 1333.32 543.193C1333.13 542.999 1332.87 542.891 1332.59 542.891Z" fill="currentColor"/></svg></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="{{ $colspan }}" class="empty-state">Belum ada data {{ $tab }}.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @php
            $terakhir = $data->lastPage();
            $sekarang = $data->currentPage();

            if ($terakhir <= 4) {
                $halaman = range(1, $terakhir);
            } elseif ($sekarang <= 2) {
                $halaman = [1, 2, '...', $terakhir];
            } elseif ($sekarang >= $terakhir - 1) {
                $halaman = [1, '...', $terakhir - 1, $terakhir];
            } else {
                $halaman = [1, '...', $sekarang, '...', $terakhir];
            }
        @endphp
        <nav class="visual-pagination" aria-label="Halaman">
            @if($data->onFirstPage())
                <span class="disabled"><i class="fa-solid fa-chevron-left"></i></span>
            @else
                <a href="{{ $data->previousPageUrl() }}" aria-label="Halaman sebelumnya"><i class="fa-solid fa-chevron-left"></i></a>
            @endif

            @foreach($halaman as $p)
                @if($p === '...')
                    <span>...</span>
                @elseif($p === $sekarang)
                    <span class="current" aria-current="page">{{ $p }}</span>
                @else
                    <a href="{{ $data->url($p) }}">{{ $p }}</a>
                @endif
            @endforeach

            @if($data->hasMorePages())
                <a href="{{ $data->nextPageUrl() }}" aria-label="Halaman berikutnya"><i class="fa-solid fa-chevron-right"></i></a>
            @else
                <span class="disabled"><i class="fa-solid fa-chevron-right"></i></span>
            @endif
        </nav>
    </div>
    </div><!-- /user-shell -->
</div>

<!-- Modal Tambah Data -->
<div class="modal fade" id="tambahUserModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Tambah {{ ucfirst($tab) }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="{{ url('/admin/user') }}" method="POST">
          @csrf
          <input type="hidden" name="tab" value="{{ $tab }}">
          <div class="modal-body">
              @if($tab == 'santri')
                  <div class="mb-3">
                      <label class="form-label">Nama Santri</label>
                      <input type="text" name="nama" class="form-control" required>
                  </div>
                  <div class="mb-3">
                      <label class="form-label">Kelas</label>
                      <select name="kelas" class="form-select" required>
                          @foreach ($kelasList as $kelas)
                              <option value="{{ $kelas->nama_kelas }}">{{ $kelas->nama_kelas }}</option>
                          @endforeach
                      </select>
                  </div>
              @else
                  <div class="mb-3">
                      <label class="form-label">Nama Lengkap</label>
                      <input type="text" name="name" class="form-control" required>
                  </div>
                  <div class="mb-3">
                      <label class="form-label">Email</label>
                      <input type="email" name="email" class="form-control" required>
                  </div>
                  <div class="mb-3">
                      <label class="form-label">Password</label>
                      <input type="password" name="password" class="form-control" required>
                  </div>
                  <div class="mb-3">
                      <label class="form-label">Jenis Kelamin</label>
                      <select name="jenis_kelamin" class="form-select">
                          @foreach (config('simak.jenis_kelamin') as $value => $label)
                              <option value="{{ $value }}">{{ $label }}</option>
                          @endforeach
                      </select>
                  </div>
                  @if($tab == 'guru')
                  <div class="mb-3">
                      <label class="form-label">NIP/NIK</label>
                      <input type="text" name="nip_nik" class="form-control">
                  </div>
                  <div class="mb-3">
                      <label class="form-label">Mata Pelajaran</label>
                      <select name="mata_pelajaran" class="form-select">
                          @foreach (config('simak.mata_pelajaran') as $mapel)
                              <option value="{{ $mapel }}">{{ $mapel }}</option>
                          @endforeach
                      </select>
                  </div>
                  @endif
              @endif
              <div class="mb-3">
                  <label class="form-label">Status</label>
                  <select name="status" class="form-select">
                      @foreach (config('simak.status') as $st)
                          <option value="{{ $st }}">{{ $st }}</option>
                      @endforeach
                  </select>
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