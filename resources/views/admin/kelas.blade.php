@extends('layouts.app')

@section('content')
<style>
    .kelas-page {
        color: #182433;
        padding-bottom: calc(24 * var(--u-figma));
    }

    /* ==================== HEADER (selaras .admin-page-head) ==================== */
    .kelas-page .admin-page-head .icon-box svg {
        position: relative;
        z-index: 1;
        display: block;
        width: calc(44 * var(--u-figma));
        height: calc(44 * var(--u-figma));
        color: #0c6b53;
    }

    .kelas-page .admin-page-head > div:last-child {
        width: auto;
        max-width: 100%;
    }

    .kelas-page .admin-page-head p {
        margin-top: calc(6 * var(--u-figma));
        line-height: 1.3;
    }

    /* ==================== TABS ==================== */
    .kelas-page .tabs {
        display: inline-flex;
        align-items: center;
        margin: 0 0 calc(24 * var(--u-figma));
        border-radius: calc(8 * var(--u-figma));
        background: #ffffff;
        box-shadow: 0 calc(1 * var(--u-figma)) calc(3 * var(--u-figma)) rgba(0, 0, 0, 0.06);
        overflow: hidden;
    }

    .kelas-page .tab-btn {
        display: inline-flex;
        width: calc(154 * var(--u-figma));
        height: calc(50 * var(--u-figma));
        padding: 0 calc(18 * var(--u-figma));
        align-items: center;
        justify-content: center;
        border: 0;
        border-radius: calc(8 * var(--u-figma));
        font-size: calc(16 * var(--u-figma));
        font-weight: 600;
        text-decoration: none;
        transition: background-color .18s ease, color .18s ease;
    }

    .kelas-page .tab-btn.active {
        background: #0c6b53;
        color: #ffffff;
    }

    .kelas-page .tab-btn.inactive {
        background: #ffffff;
        color: #374151;
    }

    .kelas-page .tab-btn.inactive:hover {
        background: #f3f7f5;
        color: #0c6b53;
    }

    /* ==================== SEARCH & TAMBAH ==================== */
    .kelas-page .top-actions {
        display: flex;
        align-items: center;
        gap: calc(30 * var(--u-figma));
        margin: 0 0 calc(26 * var(--u-figma));
    }

    .kelas-page .search-box {
        position: relative;
        flex: 1 1 auto;
        min-width: 0;
    }

    .kelas-page .search-box-icon {
        position: absolute;
        left: calc(20 * var(--u-figma));
        top: 50%;
        transform: translateY(-50%);
        display: flex;
        width: calc(24 * var(--u-figma));
        height: calc(24 * var(--u-figma));
        align-items: center;
        justify-content: center;
        color: #374151;
        pointer-events: none;
    }

    .kelas-page .search-box-icon svg {
        width: 100%;
        height: 100%;
        display: block;
    }

    .kelas-page .search-box input {
        width: 100%;
        padding: 0 calc(18 * var(--u-figma)) 0 calc(64 * var(--u-figma));
        border: 1px solid #d1d5db;
        background: #ffffff;
        color: #182433;
        font-weight: 500;
        outline: none;
        transition: border-color .18s ease, box-shadow .18s ease;
    }

    .kelas-page .search-box input::placeholder {
        color: #6b7280;
        font-weight: 400;
    }

    .kelas-page .search-box input:focus {
        border-color: #0c6b53;
        box-shadow: 0 0 0 3px rgba(12, 107, 83, 0.12);
    }

    .kelas-page .btn-tambah {
        flex: 0 0 calc(324 * var(--u-figma));
        padding: 0 calc(22 * var(--u-figma));
    }

    /* ==================== TABEL ==================== */
    .kelas-page .table-container {
        overflow: hidden;
        padding-bottom: calc(18 * var(--u-figma));
        border: 1px solid #e5ece9;
    }

    .kelas-page .table {
        width: 100%;
        min-width: calc(760 * var(--u-figma));
        margin-bottom: 0;
        table-layout: fixed;
        border-collapse: collapse;
    }

    .kelas-page .table > :not(caption) > * > * {
        background-color: transparent;
        box-shadow: none;
    }

    .kelas-page .table thead > tr > th {
        padding: calc(20 * var(--u-figma)) calc(14 * var(--u-figma));
        border: 0;
        border-bottom: 1px solid #e5ece9;
        background-color: #f1f7f5;
        color: #0c6b53;
        font-weight: 700;
        line-height: 1.3;
        text-align: center;
        white-space: nowrap;
    }

    .kelas-page .table tbody > tr > td {
        padding: calc(12 * var(--u-figma)) calc(14 * var(--u-figma));
        border: 0;
        border-top: 1px solid #eceff2;
        background-color: #ffffff;
        color: #182433;
        font-weight: 600;
        line-height: 1.3;
        text-align: center;
        vertical-align: middle;
    }

    .kelas-page .table tbody tr:first-child td {
        border-top: 0;
    }

    .kelas-page .table tbody tr:hover > td {
        background-color: #f8fcfa;
    }

    /* Kolom Tab Kelas */
    .kelas-page .table th:nth-child(1) { width: 8%; }
    .kelas-page .table th:nth-child(2) { width: 20%; }
    .kelas-page .table th:nth-child(3) { width: 16%; }
    .kelas-page .table th:nth-child(4) { width: 11%; }
    .kelas-page .table th:nth-child(5) { width: 15%; }
    .kelas-page .table th:nth-child(6) { width: 14%; }
    .kelas-page .table th:nth-child(7) { width: 16%; }

    /* Kolom Tab Ruangan */
    .kelas-page .table.ruangan-table th:nth-child(1) { width: 9%; }
    .kelas-page .table.ruangan-table th:nth-child(2) { width: 25%; }
    .kelas-page .table.ruangan-table th:nth-child(3),
    .kelas-page .table.ruangan-table td:nth-child(3) {
        width: 28%;
        text-align: left;
        padding-left: calc(20 * var(--u-figma));
    }
    .kelas-page .table.ruangan-table th:nth-child(4) { width: 20%; }
    .kelas-page .table.ruangan-table th:nth-child(5) { width: 18%; }

    .room-name {
        display: block;
        color: #182433;
        font-weight: 600;
    }

    .room-type {
        display: block;
        margin-top: calc(2 * var(--u-figma));
        color: #6b7280;
        font-size: calc(12 * var(--u-figma));
        font-style: italic;
        font-weight: 500;
    }

    /* ==================== BADGE STATUS ==================== */
    .badge-tersedia,
    .badge-tidak {
        display: inline-flex;
        width: calc(114 * var(--u-figma));
        min-height: calc(36 * var(--u-figma));
        align-items: center;
        justify-content: center;
        padding: calc(5 * var(--u-figma)) calc(8 * var(--u-figma));
        border-radius: calc(6 * var(--u-figma));
        font-size: calc(14.5 * var(--u-figma));
        font-weight: 600;
        line-height: 1.15;
        text-align: center;
    }

    .badge-tersedia {
        background: #E2F6E9;
        color: #16803C;
    }

    .badge-tidak {
        background: #FDE2E1;
        color: #DC2626;
    }

    /* ==================== AKSI BUTTONS ==================== */
    .aksi-group {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: calc(10 * var(--u-figma));
    }

    .aksi-group form {
        margin: 0;
        display: inline-flex;
    }

    .btn-icon {
        display: inline-flex;
        width: calc(50 * var(--u-figma));
        height: calc(40 * var(--u-figma));
        align-items: center;
        justify-content: center;
        border: 0;
        border-radius: calc(6 * var(--u-figma));
        text-decoration: none;
        cursor: pointer;
        transition: filter .15s ease;
    }

    .btn-icon:hover {
        filter: brightness(.95);
    }

    .btn-icon svg {
        width: calc(22 * var(--u-figma));
        height: calc(22 * var(--u-figma));
        display: block;
    }

    .btn-edit {
        background: #FEF3C7;
        color: #EAB308;
    }

    .btn-delete {
        background: #FDE2E1;
        color: #B91C1C;
    }

    .empty-state {
        padding: calc(36 * var(--u-figma)) calc(16 * var(--u-figma)) !important;
        color: #94a3b8 !important;
    }

    .empty-state i {
        display: block;
        font-size: calc(30 * var(--u-figma));
        margin-bottom: calc(10 * var(--u-figma));
        color: #b8c9c1;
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

    /* ==================== RESPONSIVE ==================== */
    @media (max-width: 991.98px) {
        .kelas-page { padding-bottom: 24px; }
        .kelas-page .admin-page-head .icon-box svg { width: 24px; height: 24px; }
        .kelas-page .admin-page-head p { margin-top: 3px; }
        .kelas-page .tabs { margin-bottom: 18px; border-radius: 8px; }
        .kelas-page .tab-btn { width: 130px; height: 42px; font-size: 14px; border-radius: 8px; }
        .kelas-page .top-actions { gap: 14px; margin-bottom: 18px; }
        .kelas-page .search-box-icon { left: 14px; width: 18px; height: 18px; }
        .kelas-page .search-box input { height: 44px; padding: 10px 14px 10px 42px; border-radius: 8px; font-size: 14px; }
        .kelas-page .btn-tambah { flex-basis: 210px; height: 44px; font-size: 14px; border-radius: 8px; padding: 0 16px; }
        .kelas-page .table-container { padding-bottom: 12px; border-radius: 8px; }
        .kelas-page .table { min-width: 680px; }
        .kelas-page .table thead > tr > th { padding: 14px 10px; font-size: 14px; }
        .kelas-page .table tbody > tr > td { padding: 10px; font-size: 13px; }
        .kelas-page .table.ruangan-table th:nth-child(3),
        .kelas-page .table.ruangan-table td:nth-child(3) { padding-left: 14px; }
        .badge-tersedia, .badge-tidak { width: 96px; min-height: 30px; font-size: 12px; border-radius: 5px; }
        .aksi-group { gap: 8px; }
        .btn-icon { width: 40px; height: 34px; border-radius: 5px; }
        .btn-icon svg { width: 18px; height: 18px; }
    }

    @media (max-width: 650px) {
        .kelas-page .tabs { display: flex; width: 100%; }
        .kelas-page .tab-btn { flex: 1; width: auto; }
        .kelas-page .top-actions { flex-direction: column; align-items: stretch; gap: 12px; }
        .kelas-page .btn-tambah { flex: 0 0 44px; width: 100%; }
    }
</style>

@php
    $activeTab = request()->query('tab') === 'ruangan' ? 'ruangan' : 'kelas';
@endphp

<div class="kelas-page">
    <!-- Header -->
    <div class="admin-page-head">
        <div class="icon-box">
            <svg viewBox="0 0 28 28" fill="currentColor" aria-hidden="true">
                <path d="M5 4.2A1.2 1.2 0 0 1 6.2 3h8.8v22H6.2A1.2 1.2 0 0 1 5 23.8V4.2Zm12-1.2 5.4 1.5a1 1 0 0 1 .6.95v17.1a1 1 0 0 1-.6.95L17 25V3Z"/>
                <circle cx="12" cy="14" r="1.2" fill="#e5f4f1"/>
            </svg>
        </div>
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
            <span class="search-box-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="7"/>
                    <path d="m20 20-3.5-3.5"/>
                </svg>
            </span>
            <input
                type="text"
                id="searchKelas"
                class="admin-field"
                placeholder="Cari Kelas..."
            >
        </div>

        <button
            class="admin-btn btn-tambah"
            type="button"
            data-bs-toggle="modal"
            data-bs-target="{{ $activeTab === 'ruangan' ? '#tambahRuanganModal' : '#tambahKelasModal' }}"
        >
            + Tambah {{ $activeTab === 'ruangan' ? 'Ruangan' : 'Kelas' }}
        </button>
    </div>

    <!-- Tabel Kelas atau Ruangan -->
    <div class="admin-card table-container">
        <div class="table-responsive">
            <table class="table admin-table table-hover {{ $activeTab === 'ruangan' ? 'ruangan-table' : '' }}" id="tabel{{ ucfirst($activeTab) }}">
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
                            <th>Nama Kelas</th>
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
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M12 20h9"/>
                                                <path d="M16.5 3.5a2.12 2.12 0 1 1 3 3L7 19l-4 1 1-4 12.5-12.5Z"/>
                                            </svg>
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
                                                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                                    <path d="M9 3h6l1 2h4v2H4V5h4l1-2Zm-3 6h12l-1 11a2 2 0 0 1-2 2H9a2 2 0 0 1-2-2L6 9Zm3.5 2.5v7h1.5v-7H9.5Zm4 0v7H15v-7h-1.5Z"/>
                                                </svg>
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
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M12 20h9"/>
                                                <path d="M16.5 3.5a2.12 2.12 0 1 1 3 3L7 19l-4 1 1-4 12.5-12.5Z"/>
                                            </svg>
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
                                                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                                    <path d="M9 3h6l1 2h4v2H4V5h4l1-2Zm-3 6h12l-1 11a2 2 0 0 1-2 2H9a2 2 0 0 1-2-2L6 9Zm3.5 2.5v7h1.5v-7H9.5Zm4 0v7H15v-7h-1.5Z"/>
                                                </svg>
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