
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

    .page-header {
        display: flex;
        align-items: center;
        gap: 14px;
        margin: 27px 0 30px 32px;
    }

    .page-header .icon-box {
        background: var(--simak-soft);
        color: var(--simak-green);
        width: 66px;
        height: 66px;
        flex: 0 0 66px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        font-size: 1.8rem;
        flex-shrink: 0;
    }

    .page-header h2 {
        font-weight: 700;
        margin: 0;
        font-size: 30px;
        line-height: 1.2;
        color: #111;
    }

    .page-header p {
        margin: 2px 0 0;
        color: #111;
        font-size: 16px;
        font-weight: 600;
    }

    .tabs {
        display: flex;
        gap: 0;
        margin: 0 0 24px 48px;
    }

    .tab-btn {
        width: 130px;
        height: 46px;
        padding: 0 16px;
        border-radius: 6px;
        font-weight: 600;
        border: none;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: .2s;
    }

    .tab-btn.active {
        background: #005C4B;
        color: white;
    }

    .tab-btn.inactive {
        background: #DCFCE7;
        color: #005C4B;
    }

    .tab-btn.inactive:hover {
        background: var(--simak-soft);
        color: var(--simak-green);
    }

    .top-actions {
        display: flex;
        align-items: center;
        gap: 26px;
        margin: 0 24px 17px 48px;
    }

    .search-box {
        position: relative;
        flex: 1 1 auto;
        min-width: 0;
    }

    .search-box i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #777171;
        font-size: 21px;
        pointer-events: none;
    }

    .search-box input {
        width: 100%;
        height: 46px;
        padding: 0 14px 0 50px;
        border-radius: 8px;
        border: 1px solid #ddd;
        background: #fff;
        color: #111;
        font: inherit;
        font-size: 14px;
        outline: none;
        transition: .2s;
    }

    .search-box input:focus {
        border-color: #9fd8c8;
        box-shadow: 0 0 0 3px rgba(36, 184, 150, .15);
    }

    .btn-tambah {
        flex: 0 0 276px;
        height: 46px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background: #005C4B;
        color: #fff;
        padding: 0 20px;
        border-radius: 6px;
        font-weight: 600;
        border: none;
        text-decoration: none;
        font-size: 15px;
        white-space: nowrap;
        transition: background-color .2s;
    }

    .btn-tambah:hover {
        background: var(--simak-dark);
        color: #fff;
    }

    .table-container {
        margin: 0 18px 0 45px;
        padding: 0;
        overflow: hidden;
        border-radius: 10px;
        background: #fff;
        box-shadow: 0 3px 5px rgba(0, 100, 60, .32);
    }

    .table {
        width: 100%;
        margin-bottom: 0;
        min-width: 800px;
        table-layout: fixed;
        border-collapse: collapse;
    }

    .table thead th {
        background: #E7EFEB;
        color: #111;
        font-weight: 700;
        text-align: center;
        padding: 20px 10px;
        border: 0;
        font-size: 14px;
        line-height: 1.4;
        white-space: nowrap;
    }

    .table tbody td {
        text-align: center;
        vertical-align: middle;
        padding: 8px 10px;
        height: 53px;
        border-bottom: 1px solid #bcbcbc;
        font-size: 13px;
        color: #334155;
        line-height: 1.2;
    }

    .table tbody tr:hover {
        background: #f8fcfa;
    }

    .table th:nth-child(1) { width: 9%; }
    .table th:nth-child(2) { width: 19%; }
    .table th:nth-child(3) { width: 14%; }
    .table th:nth-child(4) { width: 11%; }
    .table th:nth-child(5) { width: 17%; }
    .table th:nth-child(6) { width: 13%; }
    .table th:nth-child(7) { width: 17%; }
    .table.ruangan-table th:nth-child(1) { width: 10%; }
    .table.ruangan-table th:nth-child(2) { width: 27%; }
    .table.ruangan-table th:nth-child(3) { width: 28%; }
    .table.ruangan-table th:nth-child(4) { width: 20%; }
    .table.ruangan-table th:nth-child(5) { width: 15%; }
    .room-name { display: block; color: #111; font-weight: 600; }
    .room-type { display: block; margin-top: 2px; color: #111; font-size: 11px; font-style: italic; }

    .badge-tersedia,
    .badge-tidak {
        width: 92px;
        min-height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 6px 8px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.15;
    }

    .badge-tersedia {
        background: #DCFCE7;
        color: #005C4B;
    }

    .badge-tidak {
        background: #FEE2E2;
        color: #B91C1C;
    }

    .btn-icon {
        width: 44px;
        height: 35px;
        border-radius: 4px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        cursor: pointer;
        text-decoration: none;
        font-size: 18px;
        transition: filter .2s;
    }

    .btn-icon:hover {
        filter: brightness(.95);
    }

    .btn-edit {
        background: #FEEDCF;
        color: #E98800;
    }

    .btn-delete {
        background: #FEE2E2;
        color: #B91C1C;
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
        .page-header h2 {
            font-size: 1.4rem;
        }

        .page-header { margin: 8px 0 22px; }
        .page-header .icon-box {
            width: 50px;
            height: 50px;
            flex-basis: 50px;
            font-size: 1.35rem;
        }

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
    <div class="page-header">
        <div class="icon-box">
            <i class="fa-solid fa-door-open"></i>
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
            <i class="fa-solid fa-magnifying-glass"></i>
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
            <i class="fa-solid fa-plus me-1"></i> Tambah {{ $activeTab === 'ruangan' ? 'Ruangan' : 'kelas' }}
        </button>
    </div>

    <!-- Tabel Kelas atau Ruangan -->
    <div class="table-container">
        <div class="table-responsive">
            <table class="table table-hover {{ $activeTab === 'ruangan' ? 'ruangan-table' : '' }}" id="tabel{{ ucfirst($activeTab) }}">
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
                                    <div class="d-flex justify-content-center gap-2">
                                        <a
                                            href="{{ url('/admin/ruangan/'.$item->id.'/edit') }}"
                                            class="btn-icon btn-edit"
                                            title="Edit ruangan"
                                            aria-label="Edit ruangan"
                                        >
                                            <i class="fa-solid fa-pencil"></i>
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
                                                <i class="fa-solid fa-trash"></i>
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
                                    <div class="d-flex justify-content-center gap-2">
                                        <a
                                            href="{{ url('/admin/kelas/'.$item->id.'/edit') }}"
                                            class="btn-icon btn-edit"
                                            title="Edit kelas"
                                        >
                                            <i class="fa-solid fa-pencil"></i>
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
                                                <i class="fa-solid fa-trash"></i>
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
