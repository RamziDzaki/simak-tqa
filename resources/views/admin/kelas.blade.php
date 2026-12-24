@extends('layouts.app')

@section('content')
<style>
    .kelas-page { --u:var(--u-figma); width:calc(983 * var(--u)); margin:calc(13 * var(--u)) 0 0 calc(-14 * var(--u)); padding-bottom:calc(24 * var(--u)); color:#182433; }
    .kelas-page svg { display:block; flex:none; }
    .kelas-page .kelas-head { display:flex; align-items:flex-start; gap:calc(10 * var(--u)); height:calc(121 * var(--u)); }
    .kelas-page .kelas-head .icon-box { display:flex; flex:none; align-items:center; justify-content:center; width:calc(82 * var(--u)); height:calc(82 * var(--u)); border-radius:50%; background:#e5f4f1; color:#0c6b53; }
    .kelas-page .kelas-head .icon-box svg { width:calc(41 * var(--u)); height:calc(49 * var(--u)); }
    .kelas-page .kelas-head h2 { margin:calc(6 * var(--u)) 0 0; font-size:calc(36 * var(--u)); font-weight:700; line-height:1.15; }
    .kelas-page .kelas-head p { margin:0; font-size:calc(20 * var(--u)); font-weight:600; line-height:1.4; }
    .kelas-page .alert { margin:0 0 calc(14 * var(--u)) calc(20 * var(--u)); width:calc(963 * var(--u)); border-radius:9px; }
    .kelas-page .tabs { display:flex; margin:0 0 calc(30 * var(--u)) calc(20 * var(--u)); }
    .kelas-page .tab-btn { display:flex; align-items:center; justify-content:center; width:calc(162 * var(--u)); height:calc(57 * var(--u)); border:1px solid #dce2e7; border-radius:calc(7 * var(--u)); font-size:calc(18 * var(--u)); font-weight:600; text-decoration:none; }
    .kelas-page .tab-btn.active { border-color:#0c6b53; background:#0c6b53; color:#fff; }
    .kelas-page .tab-btn.inactive { background:#eef0f2; color:#465362; }
    .kelas-page .tab-btn.inactive:hover { background:#e5f4f1; color:#0c6b53; }
    .kelas-page .top-actions { display:flex; gap:calc(32 * var(--u)); margin:0 0 calc(23 * var(--u)) calc(18 * var(--u)); }
    .kelas-page .search-box { position:relative; width:calc(573 * var(--u)); }
    .kelas-page .search-box-icon { position:absolute; left:calc(11 * var(--u)); top:50%; transform:translateY(-50%); color:#465362; pointer-events:none; }
    .kelas-page .search-box-icon svg { width:calc(31 * var(--u)); height:calc(31 * var(--u)); }
    .kelas-page .search-box input { display:block; width:100%; height:calc(57 * var(--u)); padding:0 calc(14 * var(--u)) 0 calc(64 * var(--u)); border:1px solid #dce2e7; border-radius:calc(10 * var(--u)); outline:none; background:#fff; color:#182433; font-family:inherit; font-size:calc(16 * var(--u)); font-weight:500; }
    .kelas-page .search-box input:focus { border-color:#0c6b53; }
    .kelas-page .btn-tambah { width:calc(343 * var(--u)); height:calc(57 * var(--u)); border:0; border-radius:calc(7 * var(--u)); background:#0c6b53; color:#fff; font-family:inherit; font-size:calc(19 * var(--u)); font-weight:600; cursor:pointer; }
    .kelas-page .btn-tambah:hover { background:#0a5a46; }
    .kelas-page .table-container { width:calc(963 * var(--u)); margin-left:calc(16 * var(--u)); padding-bottom:calc(33 * var(--u)); overflow:hidden; border-radius:calc(10 * var(--u)); background:#fff; box-shadow:0 calc(4 * var(--u)) calc(4 * var(--u)) rgba(97,181,92,.5); }
    .kelas-page .table-responsive { overflow-x:auto; }
    .kelas-page .kelas-table { width:100%; margin:0; border-collapse:collapse; table-layout:fixed; }
    .kelas-page .kelas-table th { height:calc(75 * var(--u)); padding:0; background:#f1f7f5; color:#0c6b53; font-size:calc(17 * var(--u)); font-weight:700; text-align:center; white-space:nowrap; }
    .kelas-page .kelas-table td { height:calc(66 * var(--u)); padding:0 calc(4 * var(--u)); border-bottom:calc(2 * var(--u)) solid #e9edf0; font-size:calc(16 * var(--u)); font-weight:600; line-height:calc(24 * var(--u)); text-align:center; vertical-align:middle; overflow-wrap:anywhere; }
    .kelas-page .kelas-table th:nth-child(1), .kelas-page .kelas-table td:nth-child(1) { width:9.346%; }
    .kelas-page .kelas-table th:nth-child(2), .kelas-page .kelas-table td:nth-child(2) { width:17.134%; padding-left:calc(23 * var(--u)); text-align:left; }
    .kelas-page .kelas-table th:nth-child(3), .kelas-page .kelas-table td:nth-child(3) { width:15.576%; }
    .kelas-page .kelas-table th:nth-child(4), .kelas-page .kelas-table td:nth-child(4) { width:12.253%; }
    .kelas-page .kelas-table th:nth-child(5), .kelas-page .kelas-table td:nth-child(5) { width:14.538%; }
    .kelas-page .kelas-table th:nth-child(6), .kelas-page .kelas-table td:nth-child(6) { width:15.784%; }
    .kelas-page .kelas-table th:nth-child(7), .kelas-page .kelas-table td:nth-child(7) { width:15.369%; padding:0 calc(33 * var(--u)) 0 0; }
    .kelas-page .ruangan-table th:nth-child(2), .kelas-page .ruangan-table td:nth-child(2) { width:24.922%; }
    .kelas-page .ruangan-table th:nth-child(3), .kelas-page .ruangan-table td:nth-child(3) { width:34.579%; padding:0 calc(4 * var(--u)); text-align:center; }
    .kelas-page .ruangan-table th:nth-child(4), .kelas-page .ruangan-table td:nth-child(4) { width:15.784%; padding:0; }
    .kelas-page .ruangan-table th:nth-child(5), .kelas-page .ruangan-table td:nth-child(5) { width:15.369%; padding:0 calc(33 * var(--u)) 0 0; }
    .kelas-page .kelas-table td[colspan] { width:auto; padding:calc(24 * var(--u)); text-align:center; color:#6b7280; }
    .kelas-page .room-name { display:block; }
    .kelas-page .room-type { display:block; font-size:calc(16 * var(--u)); font-weight:600; }
    .kelas-page .badge-tersedia, .kelas-page .badge-tidak { display:inline-flex; align-items:center; justify-content:center; width:calc(115 * var(--u)); height:calc(42 * var(--u)); border-radius:calc(7 * var(--u)); font-size:calc(18 * var(--u)); font-weight:600; vertical-align:middle; }
    .kelas-page .badge-tersedia { background:#e6f8ec; color:#096147; }
    .kelas-page .badge-tidak { background:#fee2e2; color:#a51f23; font-size:calc(14 * var(--u)); line-height:calc(15 * var(--u)); text-align:center; padding:0 calc(20 * var(--u)); }
    .kelas-page .aksi-group { display:flex; align-items:center; justify-content:center; gap:calc(6 * var(--u)); }
    .kelas-page .aksi-group form { display:flex; margin:0; }
    .kelas-page .btn-icon { display:flex; align-items:center; justify-content:center; width:calc(55 * var(--u)); height:calc(44 * var(--u)); padding:0; border:0; border-radius:calc(5 * var(--u)); cursor:pointer; }
    .kelas-page .btn-icon:hover { filter:brightness(.95); }
    .kelas-page .btn-edit { background:#fef3c7; color:#fbbc05; }
    .kelas-page .btn-delete { background:#fee2e2; color:#a51f23; }
    .kelas-page .btn-edit svg { width:calc(25 * var(--u)); height:calc(30 * var(--u)); }
    .kelas-page .btn-delete svg { width:calc(29 * var(--u)); height:calc(31 * var(--u)); }
    @media (max-width:1023.98px) {
        .kelas-page { --u:.85px; width:100%; margin:0; }
        .kelas-page .kelas-head { height:auto; margin-bottom:16px; }
        .kelas-page .alert, .kelas-page .tabs { margin-left:0; }
        .kelas-page .top-actions { flex-direction:column; gap:10px; margin:0 0 16px; }
        .kelas-page .search-box, .kelas-page .btn-tambah, .kelas-page .table-container { width:100%; margin-left:0; }
        .kelas-page .kelas-table { min-width:720px; }
    }
    /* ==================== MODAL ==================== */
    .modal-content {
        border: 0;
        border-radius: 14px;
        overflow: hidden;
    }

    .modal-header {
        background: #EFF6F3;
        border-bottom: 1px solid #d9ebe3;
        padding: 18px 22px;
    }

    .modal-title {
        font-weight: 700;
        color: #0c6b53;
    }

    .modal-body {
        padding: 22px;
    }

    .modal-footer {
        padding: 15px 22px;
        background: #fafcfb;
    }

    .form-label {
        font-weight: 600;
        color: #334155;
        font-size: .9rem;
    }

    .form-control,
    .form-select {
        padding: 10px 12px;
        border-radius: 8px;
        border-color: #dce5e0;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #0c6b53;
        box-shadow: 0 0 0 3px rgba(12, 107, 83, .12);
    }

    .btn-simpan {
        background: #0c6b53;
        color: #ffffff;
        border: 0;
        border-radius: 8px;
        padding: 9px 18px;
        font-weight: 600;
    }

    .btn-simpan:hover {
        background: #095642;
        color: #ffffff;
    }

    .alert {
        border-radius: 9px;
    }
</style>

@php
    $activeTab = request()->query('tab') === 'ruangan' ? 'ruangan' : 'kelas';
@endphp

<div class="kelas-page">
    <!-- Header -->
    <div class="kelas-head">
        <div class="icon-box"><svg viewBox="452.3 459.9 36.4 43.2" fill="none" aria-hidden="true"><path d="M467.692 461.263C467.888 461.103 468.118 460.987 468.365 460.926C468.612 460.865 468.869 460.859 469.118 460.909L486.306 464.347C486.695 464.425 487.046 464.635 487.298 464.942C487.549 465.249 487.687 465.634 487.688 466.031V496.958C487.687 497.356 487.549 497.74 487.298 498.048C487.046 498.355 486.695 498.565 486.306 498.643L469.118 502.08C468.869 502.13 468.612 502.124 468.365 502.062C468.118 502.001 467.889 501.885 467.692 501.724C467.495 501.563 467.337 501.361 467.228 501.131C467.119 500.901 467.063 500.65 467.062 500.396V462.594M477.375 481.493C477.375 481.037 477.194 480.6 476.872 480.278C476.549 479.955 476.112 479.774 475.656 479.774C475.2 479.774 474.763 479.955 474.441 480.278C474.119 480.6 473.938 481.037 473.938 481.493C473.938 481.949 474.119 482.386 474.441 482.708C474.763 483.031 475.2 483.212 475.656 483.212C476.112 483.212 476.549 483.031 476.872 482.708C477.194 482.386 477.375 481.949 477.375 481.493ZM463.625 464.313H455.031C454.575 464.313 454.138 464.494 453.816 464.816C453.494 465.138 453.312 465.575 453.312 466.031V496.958C453.312 497.414 453.494 497.851 453.816 498.174C454.138 498.496 454.575 498.677 455.031 498.677H463.625V464.313ZM467.692 461.263C467.495 461.425 467.336 461.628 467.227 461.858C467.119 462.088 467.062 462.339 467.062 462.594L467.692 461.263Z" fill="currentColor"/></svg></div>
        <div>
            <h2>Kelola Kelas</h2>
            <p>Kelola kelas pelajaran TQA Darussalam.</p>
        </div>
    </div>

    <!-- Notifikasi -->
    @include('partials.alerts')

    <!-- Tabs -->
    <div class="tabs">
        <a href="{{ url('/admin/kelas') }}" class="tab-btn {{ $activeTab === 'kelas' ? 'active' : 'inactive' }}">
            Kelas
        </a>

        <a href="{{ url('/admin/kelas?tab=ruangan') }}" class="tab-btn {{ $activeTab === 'ruangan' ? 'active' : 'inactive' }}">
            Ruangan
        </a>
    </div>

    <!-- Search dan Tambah -->
    <div class="top-actions">
        <div class="search-box">
            <span class="search-box-icon" aria-hidden="true"><svg viewBox="439.8 309.8 31.8 31.8" fill="none" aria-hidden="true"><path d="M459.574 331.387C457.271 333.227 454.352 334.115 451.415 333.869C448.478 333.624 445.746 332.263 443.781 330.066C441.816 327.869 440.767 325.003 440.849 322.057C440.931 319.111 442.138 316.308 444.222 314.224C446.306 312.14 449.109 310.933 452.055 310.851C455.001 310.769 457.867 311.819 460.064 313.783C462.26 315.748 463.621 318.48 463.867 321.417C464.113 324.354 463.225 327.274 461.385 329.576L470.193 338.383C470.319 338.5 470.42 338.641 470.49 338.798C470.56 338.956 470.598 339.125 470.601 339.297C470.604 339.469 470.572 339.64 470.508 339.8C470.443 339.959 470.347 340.104 470.225 340.226C470.104 340.348 469.959 340.443 469.799 340.508C469.64 340.572 469.469 340.604 469.297 340.601C469.125 340.598 468.955 340.56 468.798 340.49C468.641 340.42 468.499 340.319 468.382 340.193L459.574 331.387ZM446.034 328.718C444.78 327.465 443.926 325.867 443.58 324.128C443.234 322.389 443.411 320.586 444.089 318.947C444.767 317.309 445.916 315.908 447.389 314.922C448.863 313.936 450.597 313.409 452.37 313.408C454.143 313.407 455.877 313.932 457.352 314.915C458.828 315.899 459.978 317.299 460.658 318.936C461.339 320.574 461.518 322.376 461.174 324.116C460.831 325.856 459.979 327.454 458.727 328.71L458.718 328.718L458.71 328.725C457.027 330.404 454.747 331.346 452.37 331.345C449.993 331.344 447.714 330.399 446.034 328.718Z" fill-rule="evenodd" clip-rule="evenodd" fill="currentColor"/></svg></span>
            <input
                type="text"
                id="searchKelas"
                placeholder="Cari Kelas..."
            >
        </div>

        <button
            class="btn-tambah"
            type="button"
            data-bs-toggle="modal"
            data-bs-target="{{ $activeTab === 'ruangan' ? '#tambahRuanganModal' : '#tambahKelasModal' }}"
        >
            + Tambah {{ $activeTab === 'ruangan' ? 'Ruangan' : 'kelas' }}
        </button>
    </div>

    <!-- Tabel Kelas atau Ruangan -->
    <div class="table-container">
        <div class="table-responsive">
            <table class="kelas-table {{ $activeTab === 'ruangan' ? 'ruangan-table' : '' }}" id="tabel{{ ucfirst($activeTab) }}">
                <thead>
                    @if($activeTab === 'ruangan')
                        <tr>
                            <th>NO</th>
                            <th>Nama Ruangan</th>
                            <th>Keterangan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    @else
                        <tr>
                            <th>NO</th>
                            <th>Nama kelas</th>
                            <th>Ruangan</th>
                            <th>Kapasitas</th>
                            <th>Jumlah Santri</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    @endif
                </thead>

                <tbody>
                    @if($activeTab === 'ruangan')
                        @forelse($ruangans as $index => $item)
                            <tr class="baris-ruangan">
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->nama_ruangan }}</td>
                                <td>{{ $item->keterangan ?: '-' }}</td>
                                <td>
                                    <span class="{{ $item->status === 'Tersedia' ? 'badge-tersedia' : 'badge-tidak' }}">
                                        {{ $item->status }}
                                    </span>
                                </td>
                                <td>
                                    <div class="aksi-group">
                                        <a
                                            href="{{ url('/admin/ruangan/'.$item->id.'/edit') }}"
                                            class="btn-icon btn-edit"
                                            title="Edit ruangan"
                                            aria-label="Edit ruangan"
                                        >
                                            <svg viewBox="1073.7 479.8 24.7 30.3" fill="none" aria-hidden="true"><path d="M1076.08 506.333H1095.92C1096.29 506.333 1096.65 506.483 1096.92 506.748C1097.18 507.014 1097.33 507.374 1097.33 507.75C1097.33 508.126 1097.18 508.486 1096.92 508.752C1096.65 509.017 1096.29 509.167 1095.92 509.167H1076.08C1075.71 509.167 1075.35 509.017 1075.08 508.752C1074.82 508.486 1074.67 508.126 1074.67 507.75C1074.67 507.374 1074.82 507.014 1075.08 506.748C1075.35 506.483 1075.71 506.333 1076.08 506.333ZM1074.67 499.25L1088.83 485.083L1093.08 489.333L1078.92 503.5H1074.67V499.25ZM1090.25 483.667L1093.08 480.833L1097.33 485.083L1094.5 487.918L1090.25 483.667Z" fill-rule="evenodd" clip-rule="evenodd" fill="currentColor"/></svg>
                                        </a>

                                        <form
                                            action="{{ url('/admin/ruangan/'.$item->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus ruangan ini?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="btn-icon btn-delete"
                                                title="Hapus ruangan"
                                                aria-label="Hapus ruangan"
                                            >
                                                <svg viewBox="1132.1 479.1 28.8 30.9" fill="none" aria-hidden="true"><path d="M1143.92 484.703V485.219H1149.08V484.703C1149.08 484.019 1148.81 483.364 1148.32 482.88C1147.84 482.397 1147.18 482.125 1146.5 482.125C1145.82 482.125 1145.16 482.397 1144.68 482.88C1144.19 483.364 1143.92 484.019 1143.92 484.703ZM1141.86 485.219V484.703C1141.86 483.472 1142.35 482.292 1143.22 481.422C1144.09 480.551 1145.27 480.062 1146.5 480.062C1147.73 480.062 1148.91 480.551 1149.78 481.422C1150.65 482.292 1151.14 483.472 1151.14 484.703V485.219H1158.88C1159.15 485.219 1159.41 485.327 1159.6 485.521C1159.8 485.714 1159.91 485.976 1159.91 486.25C1159.91 486.524 1159.8 486.786 1159.6 486.979C1159.41 487.173 1159.15 487.281 1158.88 487.281H1157.32L1155.37 504.367C1155.22 505.625 1154.62 506.787 1153.68 507.63C1152.73 508.473 1151.51 508.938 1150.24 508.938H1142.76C1141.49 508.938 1140.27 508.473 1139.32 507.63C1138.38 506.787 1137.78 505.625 1137.63 504.367L1135.68 487.281H1134.12C1133.85 487.281 1133.59 487.173 1133.4 486.979C1133.2 486.786 1133.09 486.524 1133.09 486.25C1133.09 485.976 1133.2 485.714 1133.4 485.521C1133.59 485.327 1133.85 485.219 1134.12 485.219H1141.86ZM1144.44 491.922C1144.44 491.648 1144.33 491.386 1144.14 491.193C1143.94 490.999 1143.68 490.891 1143.41 490.891C1143.13 490.891 1142.87 490.999 1142.68 491.193C1142.48 491.386 1142.38 491.648 1142.38 491.922V502.234C1142.38 502.508 1142.48 502.77 1142.68 502.964C1142.87 503.157 1143.13 503.266 1143.41 503.266C1143.68 503.266 1143.94 503.157 1144.14 502.964C1144.33 502.77 1144.44 502.508 1144.44 502.234V491.922ZM1149.59 490.891C1149.32 490.891 1149.06 490.999 1148.86 491.193C1148.67 491.386 1148.56 491.648 1148.56 491.922V502.234C1148.56 502.508 1148.67 502.77 1148.86 502.964C1149.06 503.157 1149.32 503.266 1149.59 503.266C1149.87 503.266 1150.13 503.157 1150.32 502.964C1150.52 502.77 1150.62 502.508 1150.62 502.234V491.922C1150.62 491.648 1150.52 491.386 1150.32 491.193C1150.13 490.999 1149.87 490.891 1149.59 490.891Z" fill="currentColor"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="empty-state text-center">
                                    <i class="fa-solid fa-folder-open"></i>
                                    <strong>Belum ada data ruangan</strong>
                                </td>
                            </tr>
                        @endforelse

                        <tr id="hasilPencarianKosong" style="display:none;">
                            <td colspan="5" class="text-center text-muted py-4">
                                <i class="fa-solid fa-magnifying-glass me-2"></i>
                                Ruangan yang kamu cari tidak ditemukan.
                            </td>
                        </tr>
                    @else
                        @forelse($kelas as $index => $item)
                            <tr class="baris-kelas">
                                <td>{{ $index + 1 }}</td>

                                <td>
                                    {{ $item->nama_kelas }}
                                </td>

                                <td>
                                    <span class="room-name">{{ $item->ruangan ?: '-' }}</span>
                                    <small class="room-type">(Dalam Masjid)</small>
                                </td>

                                <td>{{ $item->kapasitas }}</td>

                                <td>{{ $item->jumlah_santri ?? 0 }}</td>

                                <td>
                                    @if($item->status == 'Tersedia')
                                        <span class="badge-tersedia">
                                            {{ $item->status }}
                                        </span>
                                    @else
                                        <span class="badge-tidak">
                                            {{ $item->status }}
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="aksi-group">
                                        <a
                                            href="{{ url('/admin/kelas/'.$item->id.'/edit') }}"
                                            class="btn-icon btn-edit"
                                            title="Edit kelas"
                                            aria-label="Edit kelas"
                                        >
                                            <svg viewBox="1073.7 479.8 24.7 30.3" fill="none" aria-hidden="true"><path d="M1076.08 506.333H1095.92C1096.29 506.333 1096.65 506.483 1096.92 506.748C1097.18 507.014 1097.33 507.374 1097.33 507.75C1097.33 508.126 1097.18 508.486 1096.92 508.752C1096.65 509.017 1096.29 509.167 1095.92 509.167H1076.08C1075.71 509.167 1075.35 509.017 1075.08 508.752C1074.82 508.486 1074.67 508.126 1074.67 507.75C1074.67 507.374 1074.82 507.014 1075.08 506.748C1075.35 506.483 1075.71 506.333 1076.08 506.333ZM1074.67 499.25L1088.83 485.083L1093.08 489.333L1078.92 503.5H1074.67V499.25ZM1090.25 483.667L1093.08 480.833L1097.33 485.083L1094.5 487.918L1090.25 483.667Z" fill-rule="evenodd" clip-rule="evenodd" fill="currentColor"/></svg>
                                        </a>

                                        <form
                                            action="{{ url('/admin/kelas/'.$item->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus kelas ini?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="btn-icon btn-delete"
                                                title="Hapus kelas"
                                                aria-label="Hapus kelas"
                                            >
                                                <svg viewBox="1132.1 479.1 28.8 30.9" fill="none" aria-hidden="true"><path d="M1143.92 484.703V485.219H1149.08V484.703C1149.08 484.019 1148.81 483.364 1148.32 482.88C1147.84 482.397 1147.18 482.125 1146.5 482.125C1145.82 482.125 1145.16 482.397 1144.68 482.88C1144.19 483.364 1143.92 484.019 1143.92 484.703ZM1141.86 485.219V484.703C1141.86 483.472 1142.35 482.292 1143.22 481.422C1144.09 480.551 1145.27 480.062 1146.5 480.062C1147.73 480.062 1148.91 480.551 1149.78 481.422C1150.65 482.292 1151.14 483.472 1151.14 484.703V485.219H1158.88C1159.15 485.219 1159.41 485.327 1159.6 485.521C1159.8 485.714 1159.91 485.976 1159.91 486.25C1159.91 486.524 1159.8 486.786 1159.6 486.979C1159.41 487.173 1159.15 487.281 1158.88 487.281H1157.32L1155.37 504.367C1155.22 505.625 1154.62 506.787 1153.68 507.63C1152.73 508.473 1151.51 508.938 1150.24 508.938H1142.76C1141.49 508.938 1140.27 508.473 1139.32 507.63C1138.38 506.787 1137.78 505.625 1137.63 504.367L1135.68 487.281H1134.12C1133.85 487.281 1133.59 487.173 1133.4 486.979C1133.2 486.786 1133.09 486.524 1133.09 486.25C1133.09 485.976 1133.2 485.714 1133.4 485.521C1133.59 485.327 1133.85 485.219 1134.12 485.219H1141.86ZM1144.44 491.922C1144.44 491.648 1144.33 491.386 1144.14 491.193C1143.94 490.999 1143.68 490.891 1143.41 490.891C1143.13 490.891 1142.87 490.999 1142.68 491.193C1142.48 491.386 1142.38 491.648 1142.38 491.922V502.234C1142.38 502.508 1142.48 502.77 1142.68 502.964C1142.87 503.157 1143.13 503.266 1143.41 503.266C1143.68 503.266 1143.94 503.157 1144.14 502.964C1144.33 502.77 1144.44 502.508 1144.44 502.234V491.922ZM1149.59 490.891C1149.32 490.891 1149.06 490.999 1148.86 491.193C1148.67 491.386 1148.56 491.648 1148.56 491.922V502.234C1148.56 502.508 1148.67 502.77 1148.86 502.964C1149.06 503.157 1149.32 503.266 1149.59 503.266C1149.87 503.266 1150.13 503.157 1150.32 502.964C1150.52 502.77 1150.62 502.508 1150.62 502.234V491.922C1150.62 491.648 1150.52 491.386 1150.32 491.193C1150.13 490.999 1149.87 490.891 1149.59 490.891Z" fill="currentColor"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="empty-state text-center">
                                    <i class="fa-solid fa-folder-open"></i>
                                    <strong>Belum ada data kelas</strong>
                                    <div class="mt-1">
                                        Silakan tambahkan kelas terlebih dahulu.
                                    </div>
                                </td>
                            </tr>
                        @endforelse

                        <tr id="hasilPencarianKosong" style="display:none;">
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="fa-solid fa-magnifying-glass me-2"></i>
                                Kelas yang kamu cari tidak ditemukan.
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Modal Tambah Kelas -->
<div
    class="modal fade"
    id="tambahKelasModal"
    tabindex="-1"
    aria-labelledby="judulTambahKelas"
    aria-hidden="true"
>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="judulTambahKelas">
                    <i class="fa-solid fa-circle-plus me-2"></i>
                    Tambah Kelas
                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Tutup"
                ></button>
            </div>

            <form action="{{ url('/admin/kelas') }}" method="POST">
                @csrf

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Nama Kelas</label>
                        <input
                            type="text"
                            name="nama_kelas"
                            class="form-control"
                            placeholder="Contoh: Kelas A"
                            value="{{ old('nama_kelas') }}"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Ruangan</label>
                        <select name="ruangan" class="form-select">
                            <option value="">-- Pilih Ruangan --</option>

                            @foreach($ruangans as $ruangan)
                                <option
                                    value="{{ $ruangan->nama_ruangan }}"
                                    {{ old('ruangan') == $ruangan->nama_ruangan ? 'selected' : '' }}
                                >
                                    {{ $ruangan->nama_ruangan }}
                                    ({{ $ruangan->status }})
                                </option>
                            @endforeach
                        </select>

                        @if($ruangans->isEmpty())
                            <small class="text-danger d-block mt-2">
                                Belum ada data ruangan. Tambahkan ruangan terlebih dahulu.
                            </small>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kapasitas Santri</label>
                        <input
                            type="number"
                            name="kapasitas"
                            class="form-control"
                            placeholder="Contoh: 20"
                            min="1"
                            value="{{ old('kapasitas') }}"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status Ketersediaan</label>
                        <select name="status" class="form-select" required>
                            <option value="Tersedia"
                                {{ old('status', 'Tersedia') == 'Tersedia' ? 'selected' : '' }}>
                                Tersedia
                            </option>

                            <option value="Tidak Tersedia"
                                {{ old('status') == 'Tidak Tersedia' ? 'selected' : '' }}>
                                Tidak Tersedia
                            </option>
                        </select>
                    </div>

                </div>

                <div class="modal-footer">
                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal"
                    >
                        Batal
                    </button>

                    <button type="submit" class="btn-simpan">
                        <i class="fa-solid fa-floppy-disk me-1"></i>
                        Simpan Kelas
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

<!-- Modal Tambah Ruangan -->
@if($activeTab === 'ruangan')
    <div
        class="modal fade"
        id="tambahRuanganModal"
        tabindex="-1"
        aria-labelledby="judulTambahRuangan"
        aria-hidden="true"
    >
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="judulTambahRuangan">
                        <i class="fa-solid fa-circle-plus me-2"></i>
                        Tambah Ruangan
                    </h5>
                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Tutup"
                    ></button>
                </div>

                <form action="{{ url('/admin/ruangan') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label" for="nama_ruangan">Nama Ruangan</label>
                            <input
                                type="text"
                                id="nama_ruangan"
                                name="nama_ruangan"
                                class="form-control"
                                required
                            >
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="keterangan">Keterangan</label>
                            <input
                                type="text"
                                id="keterangan"
                                name="keterangan"
                                class="form-control"
                            >
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="status_ruangan">Status</label>
                            <select
                                id="status_ruangan"
                                name="status"
                                class="form-select"
                                required
                            >
                                <option value="Tersedia">Tersedia</option>
                                <option value="Tidak Tersedia">Tidak Tersedia</option>
                            </select>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button
                            type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal"
                        >
                            Batal
                        </button>
                        <button type="submit" class="btn-simpan">
                            <i class="fa-solid fa-floppy-disk me-1"></i>
                            Simpan Ruangan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif

<script>
document.addEventListener('DOMContentLoaded', function () {

    // Pencarian kelas atau ruangan
    const searchInput = document.getElementById('searchKelas');
    const rows = document.querySelectorAll('.baris-{{ $activeTab }}');
    const emptySearch = document.getElementById('hasilPencarianKosong');

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const keyword = this.value.toLowerCase().trim();
            let visibleCount = 0;

            rows.forEach(function (row) {
                const text = row.textContent.toLowerCase();
                const match = text.includes(keyword);

                row.style.display = match ? '' : 'none';

                if (match) {
                    visibleCount++;
                }
            });

            if (emptySearch) {
                emptySearch.style.display =
                    (visibleCount === 0 && rows.length > 0) ? '' : 'none';
            }
        });
    }

    // Buka kembali modal jika validasi gagal
    @if($errors->any())
        const modalElement = document.getElementById('{{ $activeTab === 'ruangan' ? 'tambahRuanganModal' : 'tambahKelasModal' }}');

        if (modalElement && window.bootstrap) {
            const modal = new bootstrap.Modal(modalElement);
            modal.show();
        }
    @endif

});
</script>

@endsection