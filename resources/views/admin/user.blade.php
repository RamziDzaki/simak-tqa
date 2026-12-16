@extends('layouts.app')

@section('content')
<style>
    .kelola-user-page {
        font-family: var(--font-family-base);
    }

    /* Satu wadah: tab, filter, dan tabel berbagi lebar yang sama. */
    .kelola-user-page .user-shell {
        width: 100%;
        max-width: 100%;
        margin-inline: auto;
        padding-left: calc(27 * var(--u-figma));
    }

    .kelola-user-page .page-header {
        display: flex;
        align-items: center;
        gap: calc(20 * var(--u-figma));
        margin-bottom: calc(28 * var(--u-figma));
    }
    .kelola-user-page .page-header .icon-box {
        width: calc(82.5 * var(--u-figma));
        height: calc(82.5 * var(--u-figma));
        flex: 0 0 auto;
        background-color: #dcfce7;
        color: #111;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .kelola-user-page .page-header .icon-box i {
        width: calc(54 * var(--u-figma));
        height: calc(42 * var(--u-figma));
        font-size: calc(40 * var(--u-figma));
        color: #000;
    }
    .kelola-user-page .page-header h2 {
        font-weight: 700;
        margin: 0;
        font-size: calc(32 * var(--u-figma));
        line-height: 1.2;
        color: #000;
        text-decoration: none;
    }
    .kelola-user-page .page-header p {
        margin: calc(4 * var(--u-figma)) 0 0;
        color: #000;
        font-weight: 600;
        font-size: calc(20 * var(--u-figma));
    }

    .kelola-user-page .tab-row {
        display: flex;
        align-items: center;
        gap: calc(42 * var(--u-figma));
        margin-bottom: calc(38 * var(--u-figma));
    }
    .kelola-user-page .tabs {
        display: flex;
        gap: 0;
        flex: 0 0 auto;
        min-width:  0;
    }
    .kelola-user-page .tab-btn {
        width: calc(228 * var(--u-figma));
        flex: 0 0 auto;
        height: calc(57 * var(--u-figma));
        border-radius: calc(7 * var(--u-figma));
        font-weight: 600;
        font-size: calc(19 * var(--u-figma));
        border: none;
        text-decoration: none;
        text-align: center;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: calc(10 * var(--u-figma));
        transition: background-color .2s, color .2s;
    }
    .kelola-user-page .tab-btn i {
        font-size: .95em;
    }
    .kelola-user-page .tab-btn img.tab-icon {
        display: block;
    }
    .kelola-user-page .tab-btn.active {
        background-color: #005c4b;
        color: #fff;
    }
    .kelola-user-page .tab-btn.active .tab-icon-santri {
        filter: brightness(0) invert(1);
    }
    .kelola-user-page .tab-btn.inactive {
        background-color: #cef0ea;
        color: #000;
    }
    .kelola-user-page .tab-btn.inactive:hover {
        background-color: #b9e9e0;
        color: #000;
    }
    .kelola-user-page .tab-icon-santri {
        width: calc(33 * var(--u-figma));
        height: auto;
    }
    .kelola-user-page .tab-icon-guru {
        width: calc(32 * var(--u-figma));
        height: calc(27 * var(--u-figma));
    }
    .kelola-user-page .tab-icon-admin {
        font-size: calc(33 * var(--u-figma));
        color: #000;
    }
    .kelola-user-page .btn-tambah {
        flex: 0 0 auto;
        width: calc(228 * var(--u-figma));
        height: calc(57 * var(--u-figma));
        padding: 0 calc(12 * var(--u-figma));
        border-radius: calc(7 * var(--u-figma));
        background-color: #005c4b;
        color: #fff;
        font-weight: 600;
        font-size: calc(19 * var(--u-figma));
        border: none;
        white-space: nowrap;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: calc(10 * var(--u-figma));
        text-decoration: none;
        transition: background-color .2s;
        cursor: pointer;
    }
    .kelola-user-page .btn-tambah:hover {
        background-color: #004a3d;
        color: #fff;
    }
    .kelola-user-page .btn-tambah i {
        font-size: calc(19 * var(--u-figma));
        color: #fff;
    }

    .kelola-user-page .filter-bar {
        display: flex;
        align-items: center;
        gap: calc(20 * var(--u-figma));
        flex-wrap: nowrap;
        margin-bottom: calc(26 * var(--u-figma));
    }
    .kelola-user-page .search-wrap {
        position: relative;
        display: inline-flex;
        align-items: center;
        width: calc(471 * var(--u-figma));
        height: calc(51 * var(--u-figma));
        border-radius: calc(10 * var(--u-figma));
        background-color: #fff;
    }
    .kelola-user-page .search-submit {
        position: absolute;
        left: calc(12 * var(--u-figma));
        top: 50%;
        transform: translateY(-50%);
        width: calc(41 * var(--u-figma));
        height: calc(41 * var(--u-figma));
        border: none;
        border-radius: calc(6 * var(--u-figma));
        background: transparent;
        color: #777171;
        font-size: calc(22 * var(--u-figma));
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }
    .kelola-user-page .search-submit:hover {
        color: #005c4b;
        background-color: #f1f5f3;
    }
    .kelola-user-page .search-input {
        height: calc(51 * var(--u-figma));
        padding: 0 calc(14 * var(--u-figma)) 0 calc(65 * var(--u-figma));
        border: none;
        border-radius: calc(10 * var(--u-figma));
        background-color: #fff;
        color: #111;
        font-size: calc(16 * var(--u-figma));
        font-weight: 500;
        box-shadow: none;
    }
    .kelola-user-page .search-input::placeholder {
        color: #777171;
        opacity: 1;
        font-weight: 500;
    }
    .kelola-user-page .search-input:focus {
        outline: none;
        box-shadow: none;
    }
    .kelola-user-page .filter-select {
        flex: 0 0 calc(226 * var(--u-figma));
        width: calc(226 * var(--u-figma));
        height: calc(51 * var(--u-figma));
        min-width: 0;
        max-width: none;
        padding: 0 calc(48 * var(--u-figma)) 0 calc(14 * var(--u-figma));
        border: none;
        border-radius: calc(10 * var(--u-figma));
        background-color: #fff;
        color: #777171;
        font-size: calc(16 * var(--u-figma));
        font-weight: 500;
        font-family: var(--font-family-base);
        box-shadow: none;
        appearance: none;
        -webkit-appearance: none;
        background-image: url("{{ asset('icons/figma/chevron-topbar.svg') }}");
        background-repeat: no-repeat;
        background-position: right calc(14 * var(--u-figma)) center;
        background-size: calc(46 * var(--u-figma)) calc(23 * var(--u-figma));
    }
    .kelola-user-page .filter-select:focus {
        outline: none;
        box-shadow: none;
    }
    .kelola-user-page .filter-select:disabled {
        opacity: 1;
        cursor: default;
    }
    .kelola-user-page .filter-reset {
        font-size: calc(14 * var(--u-figma));
        font-weight: 600;
        color: #005c4b;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 2px;
    }
    .kelola-user-page .filter-reset:hover {
        text-decoration: underline;
    }

    .kelola-user-page .table-container {
        width: calc(963 * var(--u-figma));
        max-width: calc(963 * var(--u-figma));
        background: #fff;
        border-radius: calc(10 * var(--u-figma));
        overflow: hidden;
        box-shadow: 0 calc(4 * var(--u-figma)) calc(4 * var(--u-figma)) rgba(97, 181, 92, .5);
    }
    .kelola-user-page .table-responsive { overflow-x: auto; }
    .kelola-user-page .table.user-table { width: 100%; margin: 0; border-collapse: collapse; }
    .kelola-user-page .user-table > thead > tr > th {
        background-color: #e7efea;
        color: #000;
        font-family: var(--font-family-base);
        font-weight: 700;
        font-size: calc(19 * var(--u-figma));
        text-align: left;
        height: calc(77 * var(--u-figma));
        line-height: calc(77 * var(--u-figma));
        padding: 0 calc(12 * var(--u-figma));
        vertical-align: middle;
        white-space: nowrap;
        border-top: none;
        border-bottom: none;
    }
    .kelola-user-page .user-table > tbody > tr > td {
        padding: 0 calc(12 * var(--u-figma));
        font-size: calc(16 * var(--u-figma));
        font-weight: 600;
        color: #000;
        text-align: left;
        vertical-align: middle;
        background-color: #fff;
        height: calc(63 * var(--u-figma));
        line-height: calc(63 * var(--u-figma));
        border-bottom: calc(2 * var(--u-figma)) solid #b2b2b2;
    }
    .kelola-user-page .user-table .col-center { text-align: center; }
    .kelola-user-page .user-table .cell-nama { min-width: clamp(130px, 12vw, 210px); }
    .kelola-user-page .user-table .cell-email { min-width: clamp(140px, 13vw, 230px); white-space: normal; overflow-wrap: anywhere; }

    /* Kolom NO, Status, QR, dan Aksi dibuat rapat; sisa lebar untuk Nama/Email. */
    .kelola-user-page .user-table .col-no,
    .kelola-user-page .user-table .cell-no { width: 1%; }
    .kelola-user-page .user-table .col-status,
    .kelola-user-page .user-table .cell-status { width: 1%; padding-right: calc(6 * var(--u-figma)); }
    .kelola-user-page .user-table .col-qr,
    .kelola-user-page .user-table .cell-qr { width: 1%; padding-inline: calc(6 * var(--u-figma)); }
    .kelola-user-page .user-table .col-aksi,
    .kelola-user-page .user-table .cell-aksi { width: 1%; padding-left: calc(6 * var(--u-figma)); }

    .kelola-user-page .empty-state { padding: calc(24 * var(--u-figma)) calc(20 * var(--u-figma)) !important; text-align: center; color: #6b7280; font-weight: 500; }

    .kelola-user-page .badge-aktif,
    .kelola-user-page .badge-nonaktif {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: calc(115 * var(--u-figma));
        height: calc(42 * var(--u-figma));
        border-radius: calc(7 * var(--u-figma));
        font-weight: 600;
        font-size: calc(18 * var(--u-figma));
        text-align: center;
        padding: 0;
    }
    .kelola-user-page .badge-aktif { background-color: #dcfce7; color: #005c4b; }
    .kelola-user-page .badge-nonaktif { background-color: #ffdada; color: #ff0000; }

    .kelola-user-page .btn-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        border-radius: 0;
        cursor: pointer;
        text-decoration: none;
        background: transparent;
        font-size: calc(16 * var(--u-figma));
        padding: 0;
        line-height: 1;
    }
    .kelola-user-page .btn-icon:hover { filter: brightness(.94); }
    .kelola-user-page .btn-qr {
        width: calc(40 * var(--u-figma));
        height: calc(40 * var(--u-figma));
        color: #000;
        font-size: calc(40 * var(--u-figma));
    }
    .kelola-user-page .btn-print {
        width: calc(44 * var(--u-figma));
        height: calc(44 * var(--u-figma));
        color: #000;
        font-size: calc(44 * var(--u-figma));
    }
    .kelola-user-page .btn-edit {
        width: calc(55 * var(--u-figma));
        height: calc(44 * var(--u-figma));
        border-radius: calc(5 * var(--u-figma));
        background-color: #FEEDCF;
        color: #FF8E00;
        font-size: calc(34 * var(--u-figma));
    }
    .kelola-user-page .btn-delete {
        width: calc(55 * var(--u-figma));
        height: calc(44 * var(--u-figma));
        border-radius: calc(5 * var(--u-figma));
        background-color: #FFDADA;
        color: #FF0000;
        font-size: calc(33 * var(--u-figma));
    }
    .kelola-user-page .action-group {
        display: flex;
        justify-content: center;
        gap: calc(10 * var(--u-figma));
    }

    .kelola-user-page.tab-santri .user-table { table-layout: fixed; }
    .kelola-user-page.tab-santri .user-table .col-no { width: 8%; }
    .kelola-user-page.tab-santri .user-table .cell-nama { width: 25%; min-width: 0; white-space: nowrap; }
    .kelola-user-page.tab-santri .user-table th:nth-child(3),
    .kelola-user-page.tab-santri .user-table td:nth-child(3) { width: 17%; text-align: center; }
    .kelola-user-page.tab-santri .user-table .col-status { width: 16%; text-align: center; }
    .kelola-user-page.tab-santri .user-table .col-qr { width: 17%; text-align: center; }
    .kelola-user-page.tab-santri .user-table .col-aksi { width: 17%; text-align: center; }
    .kelola-user-page.tab-santri .user-table th,
    .kelola-user-page.tab-santri .user-table td { text-align: center; }

    .kelola-user-page .visual-pagination {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: calc(6 * var(--u-figma));
    }
    .kelola-user-page .visual-pagination span {
        width: calc(35 * var(--u-figma));
        height: calc(33 * var(--u-figma));
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: calc(2 * var(--u-figma));
        background: #fff;
        color: #777171;
        font-size: calc(18 * var(--u-figma));
        font-weight: 500;
        font-family: var(--font-family-base);
        line-height: 1;
    }
    .kelola-user-page .visual-pagination .current { background: #fff; }
    .kelola-user-page .visual-pagination .ellipsis { width: calc(35 * var(--u-figma)); }
    .kelola-user-page .visual-pagination .fa-chevron-left,
    .kelola-user-page .visual-pagination .fa-chevron-right {
        width: calc(18 * var(--u-figma));
        height: calc(36 * var(--u-figma));
        color: #777171;
        font-size: calc(18 * var(--u-figma));
    }

    @media (max-width: 767.98px) {
        .kelola-user-page .user-shell { width: 100%; }
        .kelola-user-page .page-header { margin-bottom: 28px; }
        .kelola-user-page .page-header .icon-box { width: 48px; height: 48px; flex-basis: 48px; font-size: 1.25rem; }
        .kelola-user-page .page-header h2 { font-size: 1.5rem; }
        .kelola-user-page .page-header p { font-size: .9rem; }
        .kelola-user-page .tab-row { flex-wrap: wrap; gap: 8px; margin-bottom: 24px; }
        .kelola-user-page .tabs { flex: 1 1 100%; gap: 8px; }
        .kelola-user-page .tab-btn { padding: 0 8px; font-size: .85rem; gap: 5px; }
        .kelola-user-page .btn-tambah { flex: 1 1 100%; margin-left: 0; }
        .kelola-user-page .filter-bar { flex-wrap: wrap; gap: 12px; }
        .kelola-user-page .search-wrap { max-width: none; flex: 1 1 100%; }
        .kelola-user-page .filter-select { flex: 1 1 100%; width: 100%; min-width: 0; max-width: none; }
        .kelola-user-page .filter-reset { flex: 1 1 100%; }
        .kelola-user-page .user-table > thead > tr > th,
        .kelola-user-page .user-table > tbody > tr > td { padding: 12px 14px; font-size: .85rem; }
    }


</style>

@php
    $colspan = match ($tab) {
        'guru' => 8,
        'admin' => 7,
        'santri' => 6,
        default => 5,
    };
@endphp

<div class="kelola-user-page tab-{{ $tab }}">
    <div class="user-shell">
    <!-- Header, baris tab, filter, dan tabel memakai lebar shell yang sama. -->
    <div class="page-header">
        <div class="icon-box"><img src="{{ asset('icons/figma/kelola-user-header.svg') }}" alt="" aria-hidden="true" style="width: calc(54 * var(--u-figma)); max-width: 70%; height: auto; display:block;"></div>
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
            <i class="fa-solid fa-plus"></i> + Tambah {{ $tab == 'admin' ? 'Guru' : ucfirst($tab) }}
        </button>
    </div>

    <form method="GET" action="{{ url('/admin/user') }}" class="filter-bar">
        <input type="hidden" name="tab" value="{{ $tab }}">
        <div class="search-wrap">
            <button type="submit" class="search-submit" aria-label="Cari"><i class="fa-solid fa-magnifying-glass"></i></button>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control search-input" placeholder="{{ $tab == 'guru' ? 'Cari Santri...' : 'Cari '.$tab.'...' }}">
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
                            <th>Mata Pelajaran</th>
                            <th>Jenis Kelamin</th>
                        @elseif($tab == 'admin')
                            <th>Jenis Kelamin</th>
                            <th>Role</th>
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
                                <td>{{ $item->mata_pelajaran ?? '-' }}</td>
                                <td>{{ $item->jenis_kelamin ?? '-' }}</td>
                            @elseif($tab == 'admin')
                                <td>{{ $item->jenis_kelamin ?? '-' }}</td>
                                <td>{{ ucfirst($item->role) }}</td>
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
                                            <i class="fa-solid fa-eye"></i>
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
                                        <img src="{{ asset('icons/figma/edit.svg') }}" alt="" aria-hidden="true" style="width: calc(34 * var(--u-figma)); height: auto; display:block;">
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
        @if($tab == 'santri' || $tab == 'guru')
            <div class="visual-pagination" aria-hidden="true">
                <span><i class="fa-solid fa-chevron-left"></i></span>
                <span class="current">1</span>
                <span>2</span>
                <span class="ellipsis">...</span>
                <span>7</span>
                <span><i class="fa-solid fa-chevron-right"></i></span>
            </div>
        @endif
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@endsection
