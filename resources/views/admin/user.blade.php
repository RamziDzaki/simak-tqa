@extends('layouts.app')

@section('content')
<<<<<<< HEAD
<div class="p-6">
    
    <!-- Judul Halaman -->
    <div class="flex items-center gap-4 mb-6">
        <div class="bg-[#E6F4EA] p-3 rounded-full text-[#2E5F4F]">
            <i class="fa-solid fa-users text-2xl"></i>
        </div>
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Kelola User</h1>
            <p class="text-sm text-gray-500 mt-1">Kelola data santri, guru dan Admin...</p>
        </div>
    </div>

    <!-- Tab & Tombol Tambah -->
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div class="flex bg-[#E6F4EA] p-1.5 rounded-lg">
            <!-- Tab Santri -->
            <a href="{{ url('/admin/user?tab=santri') }}" class="px-6 py-2 text-sm {{ $tab == 'santri' ? 'bg-[#2E5F4F] text-white font-bold shadow-sm' : 'text-gray-600 hover:text-[#2E5F4F] font-medium' }} rounded-md flex items-center gap-2 transition">
                <i class="fa-solid fa-user-group"></i> Santri
            </a>
            <!-- Tab Guru -->
            <a href="{{ url('/admin/user?tab=guru') }}" class="px-6 py-2 text-sm {{ $tab == 'guru' ? 'bg-[#2E5F4F] text-white font-bold shadow-sm' : 'text-gray-600 hover:text-[#2E5F4F] font-medium' }} rounded-md flex items-center gap-2 transition">
                <i class="fa-solid fa-chalkboard-user"></i> Guru
            </a>
            <!-- Tab Admin -->
            <a href="{{ url('/admin/user?tab=admin') }}" class="px-6 py-2 text-sm {{ $tab == 'admin' ? 'bg-[#2E5F4F] text-white font-bold shadow-sm' : 'text-gray-600 hover:text-[#2E5F4F] font-medium' }} rounded-md flex items-center gap-2 transition">
                <i class="fa-solid fa-user-gear"></i> Admin
            </a>
        </div>
        
        <button class="bg-[#2E5F4F] hover:bg-[#234a3e] text-white text-sm font-bold py-2.5 px-6 rounded-lg transition flex items-center gap-2" data-bs-toggle="modal" data-bs-target="#tambahUserModal">
=======
<style>
    /* ===== Halaman Kelola User — gaya khusus halaman ini ===== */
    body { background-color: #b7b7b7; }
    .topbar { background-color: #b7b7b7; border-bottom-color: rgba(0, 0, 0, .06); }
    .sidebar { background-color: #005c4b; }
    .sidebar .menu li a,
    .sidebar .menu li button { font-weight: 600; }
    .sidebar .menu li a:hover,
    .sidebar .menu li button:hover { background-color: #24b896; }
    .sidebar .menu li a[href$="/admin/user"] {
        background-color: #24b896;
        border-left: 0;
        border-radius: 0 10px 10px 0;
        margin-right: 14px;
    }

    /* Margin konten proporsional 48-96 px dari tepi area kanan sidebar. */
    .content-area { padding-inline: clamp(48px, 5vw, 96px); }

    /* Tanggal topbar digeser agar sejajar wadah konten (khusus halaman ini). */
    .topbar .date { padding-left: clamp(24px, 2.5vw, 32px); }

    /* Skala tipografi, ikon, dan kontrol mengikuti lebar layar; acuan desain 1159 px. */
    .kelola-user-page {
        --ku-fs: clamp(13px, calc(0.33vw + 10.4px), 17px);
        --ku-fs-sm: clamp(12px, calc(0.3vw + 10.6px), 15.5px);
        --ku-title: clamp(22px, calc(0.9vw + 20px), 34px);
        --ku-ctrl-h: clamp(34px, calc(1.6vw + 17.5px), 44px);
        --ku-tab-h: clamp(36px, calc(1.7vw + 20px), 46px);
        --ku-icon: clamp(30px, calc(1.2vw + 22px), 42px);
        --ku-cell-y: clamp(10px, calc(0.9vw + 5.6px), 20px);
        --ku-cell-x: clamp(8px, calc(0.4vw + 7.4px), 16px);
        --ku-gap: clamp(6px, calc(0.35vw + 2.2px), 10px);
    }

    /* Satu wadah: tab, filter, dan tabel berbagi lebar yang sama. */
    .kelola-user-page .user-shell {
        width: 100%;
        max-width: 100%;
        margin-inline: auto;
    }

    .kelola-user-page .page-header { display: flex; align-items: center; gap: clamp(10px, 1.2vw, 18px); margin-bottom: clamp(24px, calc(1.2vw + 26px), 44px); }
    .kelola-user-page .page-header .icon-box {
        width: clamp(44px, calc(1.2vw + 40px), 64px);
        height: clamp(44px, calc(1.2vw + 40px), 64px);
        flex: 0 0 auto;
        background-color: #dcfce7; color: #111;
        display: flex; align-items: center; justify-content: center;
        border-radius: 50%; font-size: clamp(1.1rem, calc(.45vw + .55rem), 1.65rem);
    }
    .kelola-user-page .page-header h2 { font-weight: 700; margin: 0; font-size: var(--ku-title); line-height: 1.2; color: #111; }
    .kelola-user-page .page-header p { margin: 2px 0 0; color: #1f2937; font-weight: 500; font-size: var(--ku-fs); }

    .kelola-user-page .tab-row { display: flex; align-items: stretch; gap: clamp(6px, .5vw, 9px); margin-bottom: clamp(20px, calc(1vw + 20px), 36px); }
    .kelola-user-page .tabs { display: flex; gap: clamp(6px, .5vw, 9px); flex: 1 1 0; min-width: 0; }
    .kelola-user-page .tab-btn {
        flex: 1 1 0; min-width: 0; height: var(--ku-tab-h); padding: 0 clamp(8px, .8vw, 16px);
        border-radius: 8px; font-weight: 600; font-size: var(--ku-fs);
        border: none; text-decoration: none; text-align: center;
        display: inline-flex; align-items: center; justify-content: center; gap: clamp(5px, calc(.4vw + 1px), 8px);
        transition: background-color .2s, color .2s;
    }
    .kelola-user-page .tab-btn i { font-size: .95em; }
    .kelola-user-page .tab-btn.active { background-color: #005c4b; color: #fff; }
    .kelola-user-page .tab-btn.inactive { background-color: #cef0ea; color: #005c4b; }
    .kelola-user-page .tab-btn.inactive:hover { background-color: #b9e9e0; color: #005c4b; }
    .kelola-user-page .btn-tambah {
        flex: 0 0 24%; margin-left: clamp(6px, .8vw, 12px); height: var(--ku-tab-h);
        padding: 0 clamp(12px, 1.1vw, 24px); border-radius: 8px;
        background-color: #005c4b; color: #fff;
        font-weight: 600; font-size: var(--ku-fs); border: none; white-space: nowrap;
        display: inline-flex; align-items: center; justify-content: center; gap: clamp(5px, calc(.4vw + 1px), 8px);
        text-decoration: none; transition: background-color .2s;
    }
    .kelola-user-page .btn-tambah:hover { background-color: #004a3d; color: #fff; }

    .kelola-user-page .filter-bar { display: flex; align-items: center; gap: clamp(12px, 1.4vw, 22px); flex-wrap: nowrap; margin-bottom: clamp(16px, calc(1.2vw + 6px), 28px); }
    .kelola-user-page .search-wrap { position: relative; flex: 1 1 auto; min-width: 0; max-width: none; }
    .kelola-user-page .search-submit {
        position: absolute; left: 5px; top: 50%; transform: translateY(-50%);
        width: calc(var(--ku-ctrl-h) - 4px); height: calc(var(--ku-ctrl-h) - 4px); border: none; border-radius: 6px;
        background: transparent; color: #6b7280; font-size: var(--ku-fs);
        display: flex; align-items: center; justify-content: center; cursor: pointer;
    }
    .kelola-user-page .search-submit:hover { color: #005c4b; background-color: #f1f5f3; }
    .kelola-user-page .search-input {
        height: var(--ku-ctrl-h); padding: 0 14px 0 calc(var(--ku-ctrl-h) + 10px);
        border: 1px solid #e3e3e3; border-radius: 8px;
        background-color: #fff; color: #111; font-size: var(--ku-fs); box-shadow: none;
    }
    .kelola-user-page .search-input::placeholder { color: #777171; opacity: 1; }
    .kelola-user-page .search-input:focus { border-color: #9fd8c8; box-shadow: 0 0 0 3px rgba(36, 184, 150, .15); }
    .kelola-user-page .filter-select {
        flex: 0 0 22.5%; width: 22.5%; height: var(--ku-ctrl-h); min-width: 0; max-width: none;
        padding: 0 clamp(32px, 3vw, 42px) 0 clamp(10px, 1vw, 16px);
        border: 1px solid #e3e3e3; border-radius: 8px;
        background-color: #fff; color: #4b5563; font-size: var(--ku-fs); font-weight: 500; box-shadow: none;
        appearance: none; -webkit-appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%236b7280' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
        background-repeat: no-repeat; background-position: right clamp(10px, 1vw, 14px) center;
    }
    .kelola-user-page .filter-select:focus { border-color: #9fd8c8; box-shadow: 0 0 0 3px rgba(36, 184, 150, .15); }
    .kelola-user-page .filter-reset {
        font-size: var(--ku-fs-sm); font-weight: 600; color: #005c4b; text-decoration: none;
        display: inline-flex; align-items: center; gap: 6px; padding: 6px 2px;
    }
    .kelola-user-page .filter-reset:hover { text-decoration: underline; }

    .kelola-user-page .table-container { background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 14px rgba(0, 0, 0, .06); }
    .kelola-user-page .table-responsive { overflow-x: auto; }
    .kelola-user-page .table.user-table { width: 100%; margin: 0; border-collapse: collapse; }
    .kelola-user-page .user-table > thead > tr > th {
        background-color: #e7efea; color: #111;
        font-weight: 700; font-size: var(--ku-fs); text-align: left;
        padding: var(--ku-cell-y) var(--ku-cell-x); vertical-align: middle; white-space: nowrap;
        border-top: none; border-bottom: 1px solid #b2b2b2;
    }
    .kelola-user-page .user-table > tbody > tr > td {
        padding: var(--ku-cell-y) var(--ku-cell-x); font-size: var(--ku-fs); font-weight: 600; color: #111;
        text-align: left; vertical-align: middle; background-color: #fff;
        border-bottom: 1px solid #cfcfcf;
    }
    .kelola-user-page .user-table > tbody > tr:last-child > td { border-bottom: none; }
    .kelola-user-page .user-table > tbody > tr:hover > td { background-color: #fafafa; }
    .kelola-user-page .user-table .col-center { text-align: center; }
    .kelola-user-page .user-table .cell-nama { min-width: clamp(130px, 12vw, 210px); }
    .kelola-user-page .user-table .cell-email { min-width: clamp(140px, 13vw, 230px); white-space: normal; overflow-wrap: anywhere; }

    /* Kolom NO, Status, QR, dan Aksi dibuat rapat; sisa lebar untuk Nama/Email. */
    .kelola-user-page .user-table .col-no,
    .kelola-user-page .user-table .cell-no { width: 1%; }
    .kelola-user-page .user-table .col-status,
    .kelola-user-page .user-table .cell-status { width: 1%; padding-right: clamp(3px, calc(.3vw + 1px), 6px); }
    .kelola-user-page .user-table .col-qr,
    .kelola-user-page .user-table .cell-qr { width: 1%; padding-inline: clamp(3px, calc(.3vw + 1px), 6px); }
    .kelola-user-page .user-table .col-aksi,
    .kelola-user-page .user-table .cell-aksi { width: 1%; padding-left: clamp(3px, calc(.3vw + 1px), 6px); }

    .kelola-user-page .empty-state { padding: clamp(24px, 3.8vw, 44px) 20px !important; text-align: center; color: #6b7280; font-weight: 500; }

    .kelola-user-page .badge-aktif,
    .kelola-user-page .badge-nonaktif {
        display: inline-block; min-width: clamp(66px, 6.5vw, 86px);
        padding: clamp(4px, calc(.35vw + 1px), 7px) clamp(10px, .9vw, 16px);
        border-radius: 7px; font-weight: 600; font-size: var(--ku-fs-sm); text-align: center;
    }
    .kelola-user-page .badge-aktif { background-color: #dcfce7; color: #005c4b; }
    .kelola-user-page .badge-nonaktif { background-color: #ffdada; color: #ff0000; }

    .kelola-user-page .btn-icon {
        width: var(--ku-icon); height: var(--ku-icon); border-radius: 8px;
        display: inline-flex; align-items: center; justify-content: center;
        border: none; cursor: pointer; text-decoration: none; font-size: calc(var(--ku-fs) * .95);
        transition: filter .2s;
    }
    .kelola-user-page .btn-icon:hover { filter: brightness(.94); }
    .kelola-user-page .btn-qr,
    .kelola-user-page .btn-print { background-color: #e2e8f0; color: #333; }
    .kelola-user-page .btn-edit { background-color: #fec981; color: #ff8e00; }
    .kelola-user-page .btn-delete { background-color: #ffa3a3; color: #e00000; }
    .kelola-user-page .action-group { display: flex; justify-content: center; gap: var(--ku-gap); }

    .kelola-user-page .nav-toggle { position: absolute; width: 1px; height: 1px; opacity: 0; pointer-events: none; }
    .kelola-user-page .nav-toggle-btn { display: none; }

    @media (max-width: 767.98px) {
        .content-area { padding: 18px; }
        .kelola-user-page .user-shell { width: 100%; }
        .topbar { padding: 10px 14px 10px 64px; font-size: .8rem; }
        .topbar .date { font-size: .8rem; line-height: 1.3; padding-left: 0; }
        .topbar .user-actions { white-space: nowrap; font-size: .8rem; }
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
        .kelola-user-page .nav-toggle-btn {
            display: flex; position: fixed; top: 14px; left: 14px; z-index: 1100;
            width: 42px; height: 42px; border-radius: 8px;
            align-items: center; justify-content: center;
            background-color: #005c4b; color: #fff; font-size: 1.1rem; cursor: pointer;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .2);
        }
    }

    /* Menu mobile: sidebar jadi laci geser. Hanya aktif bila browser mendukung :has(). */
    @supports selector(body:has(*)) {
        @media (max-width: 767.98px) {
            .main-content { margin-left: 0; }
            .topbar { padding-left: 64px; }
            .sidebar { transform: translateX(-100%); transition: transform .25s ease; }
            body:has(.kelola-user-page .nav-toggle:checked) .sidebar { transform: translateX(0); }
            body:has(.kelola-user-page .nav-toggle:checked)::after {
                content: ""; position: fixed; inset: 0; z-index: 999;
                background-color: rgba(0, 0, 0, .35);
            }
        }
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

<div class="kelola-user-page">
    <input type="checkbox" id="kelolaUserNav" class="nav-toggle">
    <label for="kelolaUserNav" class="nav-toggle-btn" aria-label="Buka menu"><i class="fa-solid fa-bars"></i></label>

    <div class="user-shell">
    <!-- Header, baris tab, filter, dan tabel memakai lebar shell yang sama. -->
    <div class="page-header">
        <div class="icon-box"><i class="fa-solid fa-users"></i></div>
        <div>
            <h2>Kelola User</h2>
            <p>Kelola data santri, guru dan Admin...</p>
        </div>
    </div>

    @include('partials.alerts')

    <div class="tab-row">
        <div class="tabs">
            <a href="{{ url('/admin/user?tab=santri') }}" class="tab-btn {{ $tab == 'santri' ? 'active' : 'inactive' }}"><i class="fa-solid fa-user-group"></i> Santri</a>
            <a href="{{ url('/admin/user?tab=guru') }}" class="tab-btn {{ $tab == 'guru' ? 'active' : 'inactive' }}"><i class="fa-solid fa-chalkboard-user"></i> Guru</a>
            <a href="{{ url('/admin/user?tab=admin') }}" class="tab-btn {{ $tab == 'admin' ? 'active' : 'inactive' }}"><i class="fa-solid fa-user-gear"></i> Admin</a>
        </div>
        <button class="btn-tambah" data-bs-toggle="modal" data-bs-target="#tambahUserModal">
>>>>>>> upstream/main
            <i class="fa-solid fa-plus"></i> Tambah {{ ucfirst($tab) }}
        </button>
    </div>

<<<<<<< HEAD
    <!-- Filter Pencarian & Dropdown -->
    <div class="flex flex-wrap gap-4 mb-6">
        <div class="relative flex-1 min-w-[200px]">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i class="fa-solid fa-magnifying-glass text-gray-400"></i>
            </div>
            <input type="text" class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-lg focus:ring-[#2E5F4F] focus:border-[#2E5F4F] text-sm outline-none" placeholder="Cari {{ $tab }}...">
        </div>
        
        @if($tab == 'santri')
            <select class="border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-600 outline-none bg-white min-w-[150px]">
                <option>Semua Kelas</option>
            </select>
        @endif
        
        <select class="border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-600 outline-none bg-white min-w-[150px]">
            <option>Semua Status</option>
        </select>
    </div>

    <!-- Tabel Data -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#F2F9F5] text-gray-800 text-sm font-bold border-b border-gray-200">
                        <th class="px-6 py-4 text-center">NO</th>
                        <th class="px-6 py-4">Nama {{ ucfirst($tab) }}</th>
                        @if($tab == 'guru')
                            <th class="px-6 py-4">NIP/NIK</th>
                            <th class="px-6 py-4">Mata Pelajaran</th>
                            <th class="px-6 py-4">Jenis Kelamin</th>
                        @elseif($tab == 'admin')
                            <th class="px-6 py-4">Jenis Kelamin</th>
                            <th class="px-6 py-4">Role</th>
                        @elseif($tab == 'santri')
                            <th class="px-6 py-4">Kelas</th>
                        @endif

                        @if($tab != 'santri')
                            <th class="px-6 py-4">Email</th>
                        @endif

                        <th class="px-6 py-4 text-center">Status</th>

                        @if($tab == 'santri')
                            <th class="px-6 py-4 text-center">QR Barcode</th>
                        @endif
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($data as $index => $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm font-bold text-gray-800 text-center">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 text-sm text-gray-800">{{ $item->nama ?? $item->name }}</td>

                            @if($tab == 'guru')
                                <td class="px-6 py-4 text-sm text-gray-800">{{ $item->nip_nik ?? '-' }}</td>
                                <td class="px-6 py-4 text-sm text-gray-800">{{ $item->mata_pelajaran ?? '-' }}</td>
                                <td class="px-6 py-4 text-sm text-gray-800">{{ $item->jenis_kelamin ?? '-' }}</td>
                            @elseif($tab == 'admin')
                                <td class="px-6 py-4 text-sm text-gray-800">{{ $item->jenis_kelamin ?? '-' }}</td>
                                <td class="px-6 py-4 text-sm text-gray-800">{{ ucfirst($item->role) }}</td>
                            @elseif($tab == 'santri')
                                <td class="px-6 py-4 text-sm text-gray-800">{{ $item->kelas }}</td>
                            @endif

                            @if($tab != 'santri')
                                <td class="px-6 py-4 text-sm text-gray-800">{{ $item->email }}</td>
                            @endif

                            <td class="px-6 py-4 text-center">
                                <span class="inline-block px-4 py-1.5 text-xs font-bold rounded-md {{ ($item->status ?? 'Aktif') == 'Aktif' ? 'text-[#2E5F4F] bg-[#D1FAE5]' : 'text-red-700 bg-red-100' }}">{{ $item->status ?? 'Aktif' }}</span>
                            </td>

                            @if($tab == 'santri')
                                <td class="px-6 py-4">
                                    <div class="flex justify-center gap-2">
                                        <a href="{{ url('/admin/santri/'.$item->id.'/qr') }}" target="_blank" class="bg-gray-800 text-white p-1.5 rounded hover:bg-gray-700" title="Lihat QR">
                                            <i class="fa-solid fa-qrcode"></i>
                                        </a>
                                        <a href="{{ url('/admin/santri/'.$item->id.'/qr') }}" target="_blank" class="bg-gray-800 text-white p-1.5 rounded hover:bg-gray-700" title="Cetak QR">
                                            <i class="fa-solid fa-print"></i>
                                        </a>
                                    </div>
                                </td>
                            @endif

                            <td class="px-6 py-4">
                                <div class="flex justify-center gap-2">
                                    <a href="{{ url('/admin/user/'.$item->id.'/edit?tab='.$tab) }}" class="text-yellow-500 hover:text-yellow-600 bg-yellow-50 p-1.5 rounded">
                                        <i class="fa-solid fa-pencil"></i>
                                    </a>
                                    <form action="{{ url('/admin/user/'.$item->id) }}?tab={{ $tab }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-600 bg-red-50 p-1.5 rounded" onclick="return confirm('Yakin hapus data ini?')">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center text-gray-500 font-medium">Belum ada data {{ $tab }}.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Tambah Data (Tetap Bootstrap) -->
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
                              <option value="Mubtadi'">Mubtadi'</option>
                              <option value="Mutawassit A">Mutawassit A</option>
                              <option value="Mutawassit B">Mutawassit B</option>
                              <option value="Mutqin">Mutqin</option>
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
                              <option value="laki-laki">Laki-laki</option>
                              <option value="perempuan">Perempuan</option>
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
                              <option value="Tahsin">Tahsin</option>
                              <option value="Tafsir">Tafsir</option>
                              <option value="Tahfiz">Tahfiz</option>
                          </select>
                      </div>
                      @endif
                  @endif
                  <div class="mb-3">
                      <label class="form-label">Status</label>
                      <select name="status" class="form-select">
                          <option value="Aktif">Aktif</option>
                          <option value="Nonaktif">Nonaktif</option>
                      </select>
                  </div>
=======
    <form method="GET" action="{{ url('/admin/user') }}" class="filter-bar">
        <input type="hidden" name="tab" value="{{ $tab }}">
        <div class="search-wrap">
            <button type="submit" class="search-submit" aria-label="Cari"><i class="fa-solid fa-magnifying-glass"></i></button>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control search-input" placeholder="Cari {{ $tab }}...">
        </div>
        @if($tab == 'santri')
            <select name="kelas" class="form-select filter-select" onchange="this.form.submit()">
                <option value="">Semua Kelas</option>
                @foreach ($kelasList as $kelas)
                    <option value="{{ $kelas->nama_kelas }}" {{ request('kelas') == $kelas->nama_kelas ? 'selected' : '' }}>{{ $kelas->nama_kelas }}</option>
                @endforeach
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
                                        <i class="fa-solid fa-pencil"></i>
                                    </a>

                                    <form action="{{ url('/admin/user/'.$item->id) }}?tab={{ $tab }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-icon btn-delete" onclick="return confirm('Yakin hapus data ini?')" title="Hapus" aria-label="Hapus"><i class="fa-solid fa-trash"></i></button>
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
>>>>>>> upstream/main
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-success" style="background-color: #0b6b4f;">Simpan</button>
              </div>
          </form>
        </div>
      </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@endsection
