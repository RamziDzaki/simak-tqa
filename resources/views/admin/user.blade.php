@extends('layouts.app')

@section('content')
<style>
    /* ==================== KELOLA USER - mengikuti Figma "Desktop - 3" (15:278) ==================== */
    .kelola-user-page { font-family: var(--font-family-base); color: #182433; }
    .kelola-user-page .user-shell { width: 100%; max-width: 100%; }

    /* ---------- Header halaman ---------- */
    .kelola-user-page .page-header {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 22px;
    }
    .kelola-user-page .page-header .icon-box {
        position: relative;
        display: inline-flex;
        width: 52px;
        height: 52px;
        flex: 0 0 52px;
        align-items: center;
        justify-content: center;
    }
    .kelola-user-page .page-header .icon-box::before {
        content: '';
        position: absolute;
        inset: 5px;
        border-radius: 50%;
        background-color: #DCFCE7;
    }
    .kelola-user-page .page-header .icon-box img {
        position: relative;
        z-index: 1;
        display: block;
        max-height: 30px;
        width: auto;
    }
    .kelola-user-page .page-header h2 {
        margin: 0;
        color: #182433;
        font-size: 1.4rem;
        font-weight: 700;
        line-height: 1.2;
    }
    .kelola-user-page .page-header p {
        margin: 2px 0 0;
        color: #182433;
        font-size: .85rem;
        font-weight: 600;
    }

    /* ---------- Tab role ---------- */
    .kelola-user-page .tab-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        margin-bottom: 24px;
    }
    .kelola-user-page .tabs { display: flex; flex-wrap: wrap; gap: 0; min-width: 0; }
    .kelola-user-page .tab-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        height: 44px;
        padding: 0 14px;
        border: 1px solid #dce2e7;
        border-radius: 7px;
        background: #fff;
        color: #465362;
        font-size: .85rem;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
        transition: background-color .2s, color .2s;
    }
    .kelola-user-page .tab-btn.active { background: #0c6b53; border-color: #0c6b53; color: #fff; }
    .kelola-user-page .tab-btn.inactive:hover { background: #f1f7f5; }
    .kelola-user-page .tab-btn.active .tab-icon-santri,
    .kelola-user-page .tab-btn.active .tab-icon-guru { filter: brightness(0) invert(1); }
    .kelola-user-page .tab-btn.active .tab-icon-admin { color: #fff; }
    .kelola-user-page .tab-icon-santri { width: 26px; height: auto; }
    .kelola-user-page .tab-icon-guru { width: 25px; height: 21px; object-fit: contain; }
    .kelola-user-page .tab-icon-admin {
        display: inline-flex;
        width: 26px;
        height: 26px;
        align-items: center;
        justify-content: center;
        color: #465362;
        font-size: 24px;
        line-height: 1;
    }
    .kelola-user-page .btn-tambah {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        height: 44px;
        margin-left: auto;
        padding: 0 14px;
        border: none;
        border-radius: 7px;
        background-color: #0c6b53;
        color: #fff;
        font-size: .85rem;
        font-weight: 600;
        white-space: nowrap;
        cursor: pointer;
        transition: background-color .2s;
    }
    .kelola-user-page .btn-tambah:hover { background-color: #095640; }
    .kelola-user-page .btn-tambah i { font-size: .85rem; color: #fff; }

    /* ---------- Filter bar ---------- */
    .kelola-user-page .filter-bar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 12px;
        margin-bottom: 24px;
    }
    .kelola-user-page .search-wrap {
        position: relative;
        display: inline-flex;
        align-items: center;
        flex: 1 1 240px;
        max-width: 471px;
        height: 44px;
        border: 1px solid #dce2e7;
        border-radius: 10px;
        background-color: #fff;
    }
    .kelola-user-page .search-submit {
        position: absolute;
        left: 6px;
        top: 50%;
        transform: translateY(-50%);
        display: inline-flex;
        width: 34px;
        height: 34px;
        align-items: center;
        justify-content: center;
        padding: 0;
        border: none;
        border-radius: 6px;
        background: transparent;
        color: #647182;
        font-size: 15px;
        cursor: pointer;
    }
    .kelola-user-page .search-submit:hover { color: #0c6b53; background-color: #f1f7f5; }
    .kelola-user-page .search-submit img { display: block; width: 30px; height: 30px; object-fit: contain; }
    .kelola-user-page .search-input {
        width: 100%;
        height: 42px;
        padding: 0 14px 0 44px;
        border: none;
        border-radius: 10px;
        background-color: transparent;
        color: #182433;
        font-size: 15px;
        font-weight: 500;
    }
    .kelola-user-page .search-input::placeholder { color: #647182; opacity: 1; }
    .kelola-user-page .search-input:focus { outline: none; box-shadow: none; }
    .kelola-user-page .filter-select {
        flex: 1 1 160px;
        max-width: 226px;
        height: 44px;
        min-width: 0;
        padding: 0 32px 0 14px;
        border: 1px solid #dce2e7;
        border-radius: 10px;
        background-color: #fff;
        color: #647182;
        font-family: var(--font-family-base);
        font-size: 15px;
        font-weight: 500;
        appearance: none;
        -webkit-appearance: none;
        background-image: url("{{ asset('icons/figma/chevron-topbar.svg') }}");
        background-repeat: no-repeat;
        background-position: right 10px center;
        background-size: 22px 12px;
    }
    .kelola-user-page .filter-select:focus { outline: none; box-shadow: none; }
    .kelola-user-page .filter-select:disabled { opacity: 1; cursor: default; }
    .kelola-user-page .filter-reset {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 2px;
        color: #0c6b53;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
    }
    .kelola-user-page .filter-reset:hover { text-decoration: underline; }

    /* ---------- Kartu tabel ---------- */
    .kelola-user-page .table-container {
        width: 100%;
        max-width: 963px;
        overflow: hidden;
        border-radius: 10px;
        background: #fff;
        box-shadow: 0 4px 4px rgba(97, 181, 92, .5);
    }
    .kelola-user-page .table-responsive { overflow-x: auto; }
    .kelola-user-page .user-table { width: 100%; margin: 0; border-collapse: collapse; }
    .kelola-user-page .user-table thead th {
        height: 60px;
        padding: 0 14px;
        border: 0;
        background-color: #f1f7f5;
        color: #0c6b53;
        font-family: var(--font-family-base);
        font-size: 15px;
        font-weight: 700;
        line-height: 1.2;
        text-align: left;
        vertical-align: middle;
        white-space: nowrap;
    }
    .kelola-user-page .user-table tbody td {
        height: 56px;
        padding: 0 14px;
        border: 0;
        border-bottom: 2px solid #e9edf0;
        background-color: #fff;
        color: #182433;
        font-family: var(--font-family-base);
        font-size: 14px;
        font-weight: 600;
        text-align: left;
        vertical-align: middle;
    }
    .kelola-user-page .user-table tbody tr:last-child td { border-bottom: 0; }
    .kelola-user-page .user-table .col-center { text-align: center; }
    .kelola-user-page .user-table .cell-email { white-space: normal; overflow-wrap: anywhere; }

    .kelola-user-page .empty-state { padding: 24px 20px !important; text-align: center; color: #6b7280; font-weight: 500; }

    .kelola-user-page .badge-aktif,
    .kelola-user-page .badge-nonaktif {
        display: inline-flex;
        width: 90px;
        height: 36px;
        align-items: center;
        justify-content: center;
        padding: 0;
        border-radius: 7px;
        font-size: 14px;
        font-weight: 600;
        text-align: center;
    }
    .kelola-user-page .badge-aktif { background-color: #e6f8ec; color: #096147; }
    .kelola-user-page .badge-nonaktif { background-color: #fee2e2; color: #a51f23; }

    .kelola-user-page .btn-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        border: none;
        background: transparent;
        cursor: pointer;
        text-decoration: none;
        line-height: 1;
    }
    .kelola-user-page .btn-icon:hover { filter: brightness(.94); }
    .kelola-user-page .btn-qr { width: 32px; height: 32px; color: #182433; font-size: 26px; }
    .kelola-user-page .btn-print { width: 32px; height: 32px; color: #182433; font-size: 24px; }
    .kelola-user-page .btn-edit {
        width: 44px;
        height: 36px;
        border-radius: 5px;
        background-color: #fef3c7;
        color: #875006;
        font-size: 18px;
    }
    .kelola-user-page .btn-delete {
        width: 44px;
        height: 36px;
        border-radius: 5px;
        background-color: #fee2e2;
        color: #a51f23;
        font-size: 18px;
    }
    .kelola-user-page .action-group { display: flex; align-items: center; gap: 8px; }

    /* ---------- Pagination ---------- */
    .kelola-user-page .visual-pagination {
        display: flex;
        align-items: center;
        justify-content: flex-start;
        gap: 7px;
        padding: 12px 14px 16px;
    }
    .kelola-user-page .visual-pagination span,
    .kelola-user-page .visual-pagination a,
    .kelola-user-page .visual-pagination button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 30px;
        height: 28px;
        padding: 0 4px;
        border: 0;
        border-radius: 2px;
        background: transparent;
        color: #182433;
        font-family: var(--font-family-base);
        font-size: 14px;
        font-weight: 500;
        line-height: 1;
        text-decoration: none;
    }
    .kelola-user-page .visual-pagination .page-box { border: 1px solid #000; background: #fff; }
    .kelola-user-page .visual-pagination i { font-size: 12px; color: #182433; }

    /* ==================== Skala 1440 px (nilai dari Figma Desktop - 3) ==================== */
    @media (min-width: 992px) {
        .kelola-user-page .user-shell { padding-left: calc(1 * var(--u-figma)); }

        .kelola-user-page .page-header {
            height: calc(99 * var(--u-figma));
            gap: calc(10 * var(--u-figma));
            margin: 0 0 calc(41 * var(--u-figma)) calc(-28 * var(--u-figma));
        }
        .kelola-user-page .page-header .icon-box {
            width: calc(99 * var(--u-figma));
            height: calc(99 * var(--u-figma));
            flex: 0 0 calc(99 * var(--u-figma));
        }
        .kelola-user-page .page-header .icon-box::before { inset: calc(8.25 * var(--u-figma)); }
        .kelola-user-page .page-header .icon-box img { max-height: calc(54 * var(--u-figma)); }
        .kelola-user-page .page-header > div:last-child { width: calc(487 * var(--u-figma)); padding-top: calc(10 * var(--u-figma)); }
        .kelola-user-page .page-header h2 { font-size: calc(32 * var(--u-figma)); line-height: 1; }
        .kelola-user-page .page-header p { margin: 0; font-size: calc(20 * var(--u-figma)); line-height: 1; }

        .kelola-user-page .tab-row { margin-bottom: calc(38 * var(--u-figma)); gap: 0; }
        .kelola-user-page .tabs { flex-wrap: nowrap; }
        .kelola-user-page .tab-btn {
            width: calc(228 * var(--u-figma));
            height: calc(57 * var(--u-figma));
            padding: 0;
            gap: calc(10 * var(--u-figma));
            border-radius: calc(7 * var(--u-figma));
            font-size: calc(19 * var(--u-figma));
        }
        .kelola-user-page .tab-icon-santri { width: calc(33 * var(--u-figma)); }
        .kelola-user-page .tab-icon-guru { width: calc(32 * var(--u-figma)); height: calc(27 * var(--u-figma)); }
        .kelola-user-page .tab-icon-admin { width: calc(33 * var(--u-figma)); height: calc(33 * var(--u-figma)); font-size: calc(30 * var(--u-figma)); }
        .kelola-user-page .btn-tambah {
            width: calc(228 * var(--u-figma));
            height: calc(57 * var(--u-figma));
            margin-left: calc(42 * var(--u-figma));
            border-radius: calc(7 * var(--u-figma));
            font-size: calc(19 * var(--u-figma));
        }

        .kelola-user-page .filter-bar {
            flex-wrap: nowrap;
            gap: calc(20 * var(--u-figma));
            margin-bottom: calc(26 * var(--u-figma));
        }
        .kelola-user-page .search-wrap {
            flex: 0 0 calc(471 * var(--u-figma));
            width: calc(471 * var(--u-figma));
            max-width: none;
            height: calc(51 * var(--u-figma));
            border-radius: calc(10 * var(--u-figma));
        }
        .kelola-user-page .search-submit { left: calc(12 * var(--u-figma)); width: calc(41 * var(--u-figma)); height: calc(41 * var(--u-figma)); }
        .kelola-user-page .search-submit img { width: calc(41 * var(--u-figma)); height: calc(41 * var(--u-figma)); }
        .kelola-user-page .search-input {
            height: calc(49 * var(--u-figma));
            padding: 0 calc(14 * var(--u-figma)) 0 calc(65 * var(--u-figma));
            font-size: calc(16 * var(--u-figma));
        }
        .kelola-user-page .filter-select {
            flex: 0 0 calc(226 * var(--u-figma));
            width: calc(226 * var(--u-figma));
            max-width: none;
            height: calc(51 * var(--u-figma));
            padding: 0 calc(48 * var(--u-figma)) 0 calc(14 * var(--u-figma));
            border-radius: calc(10 * var(--u-figma));
            font-size: calc(16 * var(--u-figma));
            background-position: right calc(14 * var(--u-figma)) center;
            background-size: calc(23 * var(--u-figma)) calc(12 * var(--u-figma));
        }

        .kelola-user-page .table-container {
            max-width: calc(963 * var(--u-figma));
            border-radius: calc(10 * var(--u-figma));
            box-shadow: 0 calc(4 * var(--u-figma)) calc(4 * var(--u-figma)) rgba(97, 181, 92, .5);
        }
        .kelola-user-page .user-table thead th {
            height: calc(77 * var(--u-figma));
            padding: 0 calc(12 * var(--u-figma));
            font-size: calc(19 * var(--u-figma));
        }
        /* Tab Admin mengikuti Figma "Desktop - 7": header tabel 17px */
        .kelola-user-page.tab-admin .user-table thead th { font-size: calc(17 * var(--u-figma)); }
        .kelola-user-page .user-table thead th:first-child { padding-left: calc(41 * var(--u-figma)); }
        .kelola-user-page .user-table tbody td {
            height: calc(63 * var(--u-figma));
            padding: 0 calc(12 * var(--u-figma));
            border-bottom-width: calc(2 * var(--u-figma));
            font-size: calc(16 * var(--u-figma));
        }
        .kelola-user-page .user-table tbody td:first-child { padding-left: calc(49 * var(--u-figma)); }

        .kelola-user-page .badge-aktif,
        .kelola-user-page .badge-nonaktif {
            width: calc(115 * var(--u-figma));
            height: calc(42 * var(--u-figma));
            border-radius: calc(7 * var(--u-figma));
            font-size: calc(18 * var(--u-figma));
        }
        .kelola-user-page .btn-edit,
        .kelola-user-page .btn-delete {
            width: calc(55 * var(--u-figma));
            height: calc(44 * var(--u-figma));
            border-radius: calc(5 * var(--u-figma));
        }
        .kelola-user-page .btn-qr { width: calc(40 * var(--u-figma)); height: calc(40 * var(--u-figma)); font-size: calc(34 * var(--u-figma)); }
        .kelola-user-page .btn-print { width: calc(44 * var(--u-figma)); height: calc(44 * var(--u-figma)); font-size: calc(34 * var(--u-figma)); }

        .kelola-user-page .visual-pagination {
            gap: calc(7 * var(--u-figma));
            padding: calc(15 * var(--u-figma)) 0 0 calc(349 * var(--u-figma));
        }
        .kelola-user-page .visual-pagination span,
        .kelola-user-page .visual-pagination a,
        .kelola-user-page .visual-pagination button {
            min-width: calc(35 * var(--u-figma));
            height: calc(33 * var(--u-figma));
            font-size: calc(18 * var(--u-figma));
        }
    }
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
    <div class="page-header">
        <div class="icon-box"><img src="{{ asset('icons/figma/kelola-user-header.svg') }}" alt="" aria-hidden="true"></div>
        <div>
            <h2>Kelola User</h2>
            <p>Kelola data santri, guru dan Admin...</p>
        </div>
    </div>

    @include('partials.alerts')

    <div class="tab-row">
        <div class="tabs">
            <a href="{{ url('/admin/user?tab=santri') }}" class="tab-btn {{ $tab == 'santri' ? 'active' : 'inactive' }}"><img src="{{ asset('icons/figma/santri.svg') }}" alt="" class="tab-icon tab-icon-santri" aria-hidden="true"> Santri</a>
            <a href="{{ url('/admin/user?tab=guru') }}" class="tab-btn {{ $tab == 'guru' ? 'active' : 'inactive' }}"><img src="{{ asset('icons/figma/guru.svg') }}" alt="" class="tab-icon tab-icon-guru" aria-hidden="true"> Guru</a>
            <a href="{{ url('/admin/user?tab=admin') }}" class="tab-btn {{ $tab == 'admin' ? 'active' : 'inactive' }}"><i class="fa-solid fa-user-gear tab-icon tab-icon-admin" aria-hidden="true"></i> Admin</a>
        </div>
        <button class="btn-tambah" data-bs-toggle="modal" data-bs-target="#tambahUserModal">
            + Tambah {{ ucfirst($tab) }}
        </button>
    </div>

    <form method="GET" action="{{ url('/admin/user') }}" class="filter-bar">
        <input type="hidden" name="tab" value="{{ $tab }}">
        <div class="search-wrap">
            <button type="submit" class="search-submit" aria-label="Cari"><img src="{{ asset('icons/figma/search.svg') }}" alt="" aria-hidden="true"></button>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control search-input" placeholder="Cari {{ ucfirst($tab) }}...">
        </div>
        @if($tab == 'santri')
            <select name="kelas" class="form-select filter-select" onchange="this.form.submit()">
                <option value="">Semua Kelas</option>
                @foreach ($kelasList as $kelas)
                    <option value="{{ $kelas->nama_kelas }}" {{ request('kelas') == $kelas->nama_kelas ? 'selected' : '' }}>{{ $kelas->nama_kelas }}</option>
                @endforeach
            </select>
        @elseif($tab == 'guru' || $tab == 'admin')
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
                            <th>Jenis Kelamin</th>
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
                            <td class="col-center cell-no">{{ $index + 1 }}</td>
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
                                            <i class="fa-solid fa-qrcode"></i>
                                        </a>
                                        <a href="{{ url('/admin/santri/'.$item->id.'/qr') }}" class="btn-icon btn-print" target="_blank" title="Cetak QR" aria-label="Cetak QR">
                                            <i class="fa-solid fa-print"></i>
                                        </a>
                                    </div>
                                </td>
                            @endif

                            <td class="col-center cell-aksi">
                                <div class="action-group">
                                    <a href="{{ url('/admin/user/'.$item->id.'/edit?tab='.$tab) }}" class="btn-icon btn-edit" title="Edit" aria-label="Edit">
                                        <img src="{{ asset('icons/figma/edit.svg') }}" alt="" aria-hidden="true" style="width: calc(23 * var(--u-figma)); height: auto; display:block;">
                                    </a>

                                    <form action="{{ url('/admin/user/'.$item->id) }}?tab={{ $tab }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-icon btn-delete" onclick="return confirm('Yakin hapus data ini?')" title="Hapus" aria-label="Hapus"><img src="{{ asset('icons/figma/hapus.svg') }}" alt="" aria-hidden="true" style="width: calc(27 * var(--u-figma)); height: auto; display:block;"></button>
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
        @if($tab == 'santri' || $tab == 'guru' || $tab == 'admin')
            <div class="visual-pagination" aria-hidden="true">
                <span><i class="fa-solid fa-chevron-left"></i></span>
                <span class="page-box"></span>
                <span class="page-box current">1</span>
                <span class="page-box">2</span>
                <span class="page-box ellipsis">...</span>
                <span class="page-box">7</span>
                <span><i class="fa-solid fa-chevron-right"></i></span>
            </div>
        @endif
    </div>
    </div>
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
