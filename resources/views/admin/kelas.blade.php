
@extends('layouts.app')

@section('content')

<style>
    :root {
        --simak-green: #005C4B;
        --simak-light: #E7EFEB;
        --simak-soft: #DCFCE7;
        --simak-dark: #004B3D;
    }

    .kelas-page {
        padding-bottom: 30px;
    }

    /* Header halaman: nilai eksak Desktop - 10 (ikon di x=393, judul di x=493) */
    .kelas-page .admin-page-head {
        gap: calc(1 * var(--u-figma));
        margin: calc(5 * var(--u-figma)) 0 calc(30 * var(--u-figma)) calc(-22 * var(--u-figma));
    }
    .kelas-page .admin-page-head .icon-box {
        background: transparent;
        color: #0c6b53;
    }
    .kelas-page .admin-page-head .icon-box img {
        display: block;
        width: calc(59 * var(--u-figma));
        height: calc(59 * var(--u-figma));
        max-height: calc(59 * var(--u-figma));
        object-fit: contain;
    }
    .kelas-page .admin-page-head > div:last-child {
        padding-top: calc(7 * var(--u-figma));
    }
    .kelas-page .admin-page-head h2,
    .kelas-page .admin-page-head p {
        text-decoration: none;
    }
    .kelas-page .admin-page-head p {
        margin-top: calc(12 * var(--u-figma));
    }

    .tabs {
        display: flex;
        gap: 0;
        margin: 0 0 calc(30 * var(--u-figma)) calc(6 * var(--u-figma));
    }

    .tab-btn {
        width: calc(162 * var(--u-figma));
        height: calc(57 * var(--u-figma));
        padding: 0;
        border-radius: calc(7 * var(--u-figma));
        font-weight: 600;
        font-size: calc(17 * var(--u-figma));
        border: none;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: .2s;
    }

    .tab-btn.active {
        background: #0c6b53;
        color: #ffffff;
    }

    .tab-btn.inactive {
        background: #747480;
        color: #465362;
        border: 1px solid #dce2e7;
    }

    .tab-btn.inactive:hover {
        background: #747480;
        color: #465362;
    }

    .top-actions {
        display: flex;
        align-items: center;
        gap: calc(32 * var(--u-figma));
        margin: 0 0 calc(22 * var(--u-figma)) calc(4 * var(--u-figma));
        max-width: calc(948 * var(--u-figma));
    }

    .search-box {
        position: relative;
        flex: 1 1 auto;
        min-width: 0;
        max-width: calc(573 * var(--u-figma));
    }

    .search-box img {
        position: absolute;
        left: calc(6 * var(--u-figma));
        top: 50%;
        transform: translateY(-50%);
        width: calc(41 * var(--u-figma));
        height: calc(41 * var(--u-figma));
        pointer-events: none;
    }

    .search-box input {
        width: 100%;
        padding: 0 calc(14 * var(--u-figma)) 0 calc(65 * var(--u-figma));
        color: #111;
        font: inherit;
        font-size: calc(16 * var(--u-figma));
        outline: none;
        transition: .2s;
    }

    .btn-tambah {
        flex: 0 0 calc(343 * var(--u-figma));
        width: calc(343 * var(--u-figma));
        font-size: calc(19 * var(--u-figma));
        margin-left: auto;
    }

    .table-container {
        margin: 0 0 0 calc(2 * var(--u-figma));
        max-width: calc(963 * var(--u-figma));
        padding: 0 0 calc(33 * var(--u-figma));
        overflow: hidden;
    }

    .table {
        min-width: 800px;
        table-layout: fixed;
    }

    .kelas-page .table thead th {
        height: calc(77 * var(--u-figma));
        text-align: left;
        padding: 0;
        border: 0;
        font-size: calc(17 * var(--u-figma));
        line-height: 1.2;
        white-space: nowrap;
    }

    .table thead th:first-child {
        padding-left: calc(32 * var(--u-figma));
    }

    .table tbody td {
        text-align: center;
        vertical-align: middle;
        padding: 0;
        height: calc(66 * var(--u-figma));
        border-bottom: calc(2 * var(--u-figma)) solid #e9edf0;
        line-height: 1.2;
    }

    .table tbody tr:hover {
        background: #f8fcfa;
    }

    .table th:nth-child(1) { width: 5.82%; }
    .table th:nth-child(2) { width: 24.09%; }
    .table th:nth-child(3) { width: 13.50%; }
    .table th:nth-child(4) { width: 11.42%; }
    .table th:nth-child(5) { width: 19.42%; }
    .table th:nth-child(6) { width: 14.33%; }
    .table th:nth-child(7) { width: 11.42%; }
    .table.ruangan-table th:nth-child(1) { width: 10%; }
    .table.ruangan-table th:nth-child(2) { width: 27%; }
    .table.ruangan-table th:nth-child(3) { width: 28%; }
    .table.ruangan-table th:nth-child(4) { width: 20%; }
    .table.ruangan-table th:nth-child(5) { width: 15%; }
    .room-name { display: block; color: #182433; font-weight: 600; white-space: nowrap; }
    .room-type { display: inline; margin-top: 0; color: #182433; font-size: 11px; font-style: italic; white-space: nowrap; }

    .badge-tersedia,
    .badge-tidak {
        width: calc(115 * var(--u-figma));
        height: calc(42 * var(--u-figma));
        min-height: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        border-radius: calc(7 * var(--u-figma));
        font-size: calc(18 * var(--u-figma));
        font-weight: 600;
        line-height: 1.15;
    }

    .badge-tersedia {
        background: #e6f8ec;
        color: #096147;
    }

    .badge-tidak {
        background: #fee2e2;
        color: #a51f23;
    }

    .btn-icon {
        width: calc(55 * var(--u-figma));
        height: calc(44 * var(--u-figma));
        border-radius: calc(5 * var(--u-figma));
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        cursor: pointer;
        text-decoration: none;
        font-size: calc(20 * var(--u-figma));
        transition: filter .2s;
    }

    .btn-icon:hover {
        filter: brightness(.95);
    }

    .btn-edit {
        background: #fef3c7;
        color: #fbbc05;
    }

    .btn-delete {
        background: #fee2e2;
        color: #a51f23;
    }

    .action-group {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: calc(6 * var(--u-figma));
    }

    .empty-state {
        padding: 40px 15px !important;
        color: #94a3b8 !important;
    }

    .empty-state i {
        display: block;
        font-size: 2rem;
        margin-bottom: 10px;
        color: #b8c9c1;
    }

    .modal-content {
        border: none;
        border-radius: 14px;
        overflow: hidden;
    }

    .modal-header {
        background: var(--simak-light);
        border-bottom: 1px solid #d9ebe3;
        padding: 18px 22px;
    }

    .modal-title {
        font-weight: 700;
        color: var(--simak-dark);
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
        border-color: var(--simak-green);
        box-shadow: 0 0 0 3px rgba(11, 107, 79, .09);
    }

    .btn-simpan {
        background: var(--simak-green);
        color: white;
        border: none;
        border-radius: 8px;
        padding: 9px 18px;
        font-weight: 600;
    }

    .btn-simpan:hover {
        background: var(--simak-dark);
        color: white;
    }

    .alert {
        border-radius: 9px;
    }

    @media (max-width: 767.98px) {
        .top-actions {
            flex-direction: column;
            align-items: stretch;
            gap: 12px;
            margin: 0 0 22px;
        }

        .tabs { margin: 0 0 18px; }
        .tab-btn { flex: 1; width: auto; }
        .search-box { width: 100%; }

        .btn-tambah {
            flex: 0 0 44px;
            width: 100%;
        }

        .table-container { margin: 0; }
        .table { min-width: 800px; }
        .table thead th { padding: 14px 8px; font-size: .8rem; }
        .table tbody td { padding: 8px; font-size: .8rem; }
        .badge-tersedia, .badge-tidak { width: 82px; font-size: .75rem; }
        .btn-icon { width: 38px; }
    }
</style>

@php
    $activeTab = request()->query('tab') === 'ruangan' ? 'ruangan' : 'kelas';
@endphp

<div class="kelas-page">
    <!-- Header -->
    <div class="admin-page-head">
        <div class="icon-box">
            <img src="{{ asset('icons/figma/conference-room.svg') }}" alt="" aria-hidden="true">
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
            <i class="fa-solid fa-users"></i> Kelas
        </a>

        <a href="{{ url('/admin/kelas?tab=ruangan') }}" class="tab-btn {{ $activeTab === 'ruangan' ? 'active' : 'inactive' }}">
            <i class="fa-solid fa-building"></i> Ruangan
        </a>
    </div>

    <!-- Search dan Tambah -->
    <div class="top-actions">
        <div class="search-box">
            <img src="{{ asset('icons/figma/search.svg') }}" alt="" aria-hidden="true">
            <input
                type="text"
                id="searchKelas"
                class="admin-field"
                placeholder="Cari Kelas..."
            >
        </div>

        <button
            class="btn-tambah admin-btn"
            type="button"
            data-bs-toggle="modal"
            data-bs-target="{{ $activeTab === 'ruangan' ? '#tambahRuanganModal' : '#tambahKelasModal' }}"
        >
            + Tambah {{ $activeTab === 'ruangan' ? 'Ruangan' : 'kelas' }}
        </button>
    </div>

    <!-- Tabel Kelas atau Ruangan -->
    <div class="table-container admin-card">
        <div class="table-responsive">
            <table class="table table-hover admin-table {{ $activeTab === 'ruangan' ? 'ruangan-table' : '' }}" id="tabel{{ ucfirst($activeTab) }}">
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
                                <td class="fw-semibold">{{ $item->nama_ruangan }}</td>
                                <td>{{ $item->keterangan ?: '-' }}</td>
                                <td>
                                    <span class="{{ $item->status === 'Tersedia' ? 'badge-tersedia' : 'badge-tidak' }}">
                                        {{ $item->status }}
                                    </span>
                                </td>
                                <td>
                                    <div class="action-group">
                                        <a
                                            href="{{ url('/admin/ruangan/'.$item->id.'/edit') }}"
                                            class="btn-icon btn-edit"
                                            title="Edit ruangan"
                                            aria-label="Edit ruangan"
                                        >
                                            <img src="{{ asset('icons/figma/edit.svg') }}" alt="" aria-hidden="true" style="width: calc(34 * var(--u-figma)); height: auto; display: block;">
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
                                                <img src="{{ asset('icons/figma/hapus.svg') }}" alt="" aria-hidden="true" style="width: calc(27 * var(--u-figma)); height: auto; display: block;">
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

                                <td class="fw-semibold">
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
                                    <div class="action-group">
                                        <a
                                            href="{{ url('/admin/kelas/'.$item->id.'/edit') }}"
                                            class="btn-icon btn-edit"
                                            title="Edit kelas"
                                        >
                                            <img src="{{ asset('icons/figma/edit.svg') }}" alt="" aria-hidden="true" style="width: calc(34 * var(--u-figma)); height: auto; display: block;">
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
                                            >
                                                <img src="{{ asset('icons/figma/hapus.svg') }}" alt="" aria-hidden="true" style="width: calc(27 * var(--u-figma)); height: auto; display: block;">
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
