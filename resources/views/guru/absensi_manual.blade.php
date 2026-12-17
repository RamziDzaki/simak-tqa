@extends('layouts.guru')

@section('content')

<style>
    .absensi {
        --hijau: #315f50;
        --hijau-muda: #dcfce7;
        --border: #d5e4d9;
        --bayangan: 0 2px 4px rgba(34, 80, 55, 0.15);
        width: 100%;
        color: #111;
        font-family: inherit;
    }

    .absensi * {
        box-sizing: border-box;
    }

    /* HEADER */
    .absensi .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: nowrap;
        gap: 15px;
        width: 100%;
        margin-bottom: 16px;
    }

    .absensi .header-left {
        display: flex;
        align-items: center;
        gap: 18px;
        min-width: 0;
    }

    .absensi .btn-back {
        width: 44px;
        height: 42px;
        flex-shrink: 0;
        border-radius: 10px;
        background: var(--hijau-muda);
        color: var(--hijau);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        text-decoration: none;
    }

    .absensi .title-area h2 {
        margin: 0;
        font-weight: 700;
        font-size: 1.35rem;
        color: #111;
    }

    .absensi .title-area p {
        margin: 2px 0 0;
        color: #111;
        font-weight: 500;
        font-size: 0.85rem;
    }

    /* TOMBOL EXPORT DI KANAN ATAS */
    .absensi .btn-export {
        flex: 0 0 170px;
        height: 40px;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 12px;
        background: #fff;
        border: 1.5px solid var(--hijau);
        border-radius: 6px;
        color: #111;
        font-weight: 700;
        font-size: 0.9rem;
        text-decoration: none;
        white-space: nowrap;
        transition: 0.2s;
    }

    .absensi .btn-export:hover {
        background: var(--hijau);
        color: #fff;
    }

    .absensi .btn-export i {
        font-size: 1.2rem;
    }

    /* INFO JADWAL */
    .absensi .info-card {
        width: 100%;
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 17px;
        padding: 8px 10px;
        display: flex;
        align-items: stretch;
        flex-wrap: nowrap;
        box-shadow: var(--bayangan);
        margin-bottom: 12px;
    }

    .absensi .info-item {
        flex: 1;
        min-width: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        padding: 12px 8px;
    }

    .absensi .info-item:first-child {
        flex: 1.1;
    }

    .absensi .info-item + .info-item {
        border-left: 1px solid #c9c9c9;
    }

    .absensi .info-text {
        text-align: center;
        min-width: 0;
    }

    .absensi .info-label {
        display: block;
        font-size: 0.85rem;
        font-weight: 600;
        color: #111;
    }

    .absensi .info-value {
        display: block;
        font-size: 0.85rem;
        font-weight: 700;
        color: #111;
        overflow-wrap: anywhere;
    }

    .absensi .icon-circle,
    .absensi .btn-back-circle {
        background: #e5f8eb;
        color: var(--hijau);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        text-decoration: none;
    }

    .absensi .icon-circle {
        width: 40px;
        height: 40px;
        font-size: 1rem;
    }

    .absensi .btn-back-circle {
        width: 45px;
        height: 45px;
        font-size: 1.4rem;
    }

    /* SEARCH DAN SIMPAN */
    .absensi form .search-wrapper {
        display: flex !important;
        flex-direction: row !important;
        flex-wrap: nowrap !important;
        align-items: stretch !important;
        justify-content: space-between;
        gap: 16px;
        width: 100%;
        margin-bottom: 10px;
    }

    .absensi form .search-input {
        flex: 1 1 auto;
        min-width: 0;
        position: relative;
    }

    .absensi form .search-input input {
        display: block;
        width: 100%;
        height: 40px;
        padding: 8px 12px 8px 42px;
        border: 1px solid #ccc;
        border-radius: 6px;
        background: #fff;
        outline: none;
        font-size: 0.8rem;
    }

    .absensi form .search-input input:focus {
        border-color: var(--hijau);
        box-shadow: 0 0 0 2px rgba(49, 95, 80, 0.1);
    }

    .absensi .search-input i {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #555;
        font-size: 1rem;
        pointer-events: none;
    }

    .absensi form .btn-simpan {
        flex: 0 0 170px;
        width: 170px;
        height: 40px;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 10px;
        padding: 8px 12px;
        background: var(--hijau);
        color: #fff;
        border: none;
        border-radius: 6px;
        font-weight: 700;
        font-size: 0.85rem;
        white-space: nowrap;
        margin: 0;
        cursor: pointer;
        transition: 0.2s;
    }

    .absensi .btn-simpan:hover {
        background: #234b3e;
    }

    .absensi .btn-simpan i {
        font-size: 1.15rem;
    }

    /* TABEL */
    .absensi .table-card {
        width: 100%;
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 8px;
        box-shadow: var(--bayangan);
        overflow: hidden;
        padding-bottom: 8px;
    }

    .absensi .table-title {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        padding: 14px 15px;
    }

    .absensi .table-title h5 {
        font-size: 0.9rem;
        font-weight: 700;
        margin: 0;
    }

    .absensi .table-title .form-check {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0;
        padding: 0;
    }

    .absensi .table-title .form-check-input {
        width: 16px;
        height: 16px;
        margin: 0;
        float: none;
        border: 1.5px solid #111;
        cursor: pointer;
    }

    .absensi .table-title .form-check-input:checked {
        background-color: var(--hijau);
        border-color: var(--hijau);
    }

    .absensi .table-title .form-check-label {
        font-size: 0.75rem;
        font-weight: 600;
        cursor: pointer;
    }

    .absensi .table {
        width: 100%;
        margin: 0;
        border-collapse: collapse;
    }

    .absensi .table thead th {
        background: #e6efea;
        border: none;
        font-weight: 700;
        font-size: 0.75rem;
        text-align: center;
        padding: 13px 10px;
        white-space: nowrap;
    }

    .absensi .table tbody td {
        text-align: center;
        vertical-align: middle;
        padding: 10px;
        font-size: 0.75rem;
        font-weight: 500;
        border-bottom: 1px solid #c9c9c9;
    }

    .absensi .table th.col-nama,
    .absensi .table td.col-nama {
        text-align: left;
    }

    .absensi .table tbody tr:last-child td {
        border-bottom: none;
    }

    .absensi .table tbody tr:hover {
        background: #fafcfb;
    }

    /* RADIO STATUS */
    .absensi .custom-radio {
        appearance: none;
        -webkit-appearance: none;
        width: 14px;
        height: 14px;
        border: 1.5px solid #111;
        border-radius: 50%;
        outline: none;
        cursor: pointer;
        vertical-align: middle;
        margin: 0;
        background: white;
    }

    .absensi .custom-radio:focus-visible {
        outline: 2px solid var(--hijau);
        outline-offset: 3px;
    }

    .absensi .custom-radio.hadir:checked {
        border-color: var(--hijau);
        background: var(--hijau);
    }

    .absensi .custom-radio.izin:checked {
        border-color: #e99b38;
        background: #e99b38;
    }

    .absensi .custom-radio.sakit:checked {
        border-color: #d63384;
        background: #d63384;
    }

    .absensi .custom-radio.alpha:checked {
        border-color: #dc3545;
        background: #dc3545;
    }

    /* TOMBOL DETAIL */
    .absensi .btn-detail {
        background: var(--hijau);
        color: #fff;
        border: none;
        padding: 4px 12px;
        border-radius: 5px;
        font-size: 0.7rem;
        font-weight: 600;
        cursor: pointer;
    }

    .absensi .btn-detail:hover {
        background: #234b3e;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .absensi .info-card {
            flex-wrap: wrap;
        }

        .absensi .info-item {
            min-width: 50%;
        }

        .absensi .info-item + .info-item {
            border-left: none;
        }

        .absensi .info-item:nth-child(2) {
            border-left: 1px solid #ddd;
        }

        .absensi .info-item:nth-child(3) {
            border-top: 1px solid #ddd;
            flex-basis: 100%;
        }
    }

    @media (max-width: 576px) {
        .absensi .page-header {
            flex-wrap: wrap;
        }

        .absensi .header-left {
            gap: 10px;
        }

        .absensi .title-area h2 {
            font-size: 1.1rem;
        }

        .absensi .btn-export {
            margin-left: auto;
        }

        .absensi form .search-wrapper {
            flex-wrap: wrap !important;
        }

        .absensi form .search-input {
            flex: 1 1 100%;
        }

        .absensi form .btn-simpan {
            flex: 1 1 100%;
            width: 100%;
        }
    }
</style>

<div class="absensi">

    <!-- HEADER -->
    <div class="page-header">

        <div class="header-left">

            <a href="{{ url('/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuan->id) }}"
               class="btn-back">
                <i class="fa-solid fa-arrow-left"></i>
            </a>

            <div class="title-area">
                <h2>Absensi Manual</h2>
                <p>Kelola Absensi Santri TQA Darussalam</p>
            </div>

        </div>

        <!-- EXPORT DI KANAN ATAS -->
        <a href="{{ url('/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuan->id.'/cetak') }}"
           target="_blank"
           class="btn-export">
            <i class="fa-solid fa-download"></i>
            Export
        </a>

    </div>

    <!-- NOTIFIKASI -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- INFORMASI JADWAL -->
    <div class="info-card">

        <div class="info-item">
            <a href="{{ url('/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuan->id) }}"
               class="btn-back-circle">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <div class="icon-circle">
                <i class="fa-solid fa-door-open"></i>
            </div>
            <div class="info-text">
                <span class="info-label">Kelas</span>
                <span class="info-value">{{ $jadwal->kelas }}</span>
            </div>
        </div>

        <div class="info-item">
            <div class="icon-circle">
                <i class="fa-solid fa-table-list"></i>
            </div>
            <div class="info-text">
                <span class="info-label">Mata Pelajaran</span>
                <span class="info-value">{{ $jadwal->mata_pelajaran }}</span>
            </div>
        </div>

        <div class="info-item">
            <div class="icon-circle">
                <i class="fa-regular fa-calendar-days"></i>
            </div>
            <div class="info-text">
                <span class="info-label">Tanggal</span>
                <span class="info-value">
                    {{ \Carbon\Carbon::parse($pertemuan->tanggal)->locale('id')->isoFormat('D MMM YYYY') }}
                </span>
            </div>
        </div>

    </div>

    <!-- FORM ABSENSI -->
    <form action="{{ url('/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuan->id.'/manual') }}"
          method="POST">

        @csrf

        <!-- PENCARIAN DAN SIMPAN -->
        <div class="search-wrapper">

            <div class="search-input">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text"
                       id="searchInput"
                       placeholder="Cari Nama Santri..."
                       onkeyup="filterTable()"
                       onkeydown="if (event.key === 'Enter') event.preventDefault()">
            </div>

            <button type="submit" class="btn-simpan">
                <i class="fa-regular fa-floppy-disk"></i>
                Simpan Absensi
            </button>

        </div>

        <!-- TABEL ABSENSI -->
        <div class="table-card">

            <div class="table-title">

                <h5>Daftar Absensi Santri</h5>

                <div class="form-check">
                    <input class="form-check-input"
                           type="checkbox"
                           id="hadirSemua"
                           onclick="tandaiHadirSemua()">
                    <label class="form-check-label" for="hadirSemua">
                        Tandai Hadir Semua
                    </label>
                </div>

            </div>

            <div class="table-responsive">

                <table class="table" id="absensiTable">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th class="col-nama">Nama Santri</th>
                            <th>Hadir</th>
                            <th>Izin</th>
                            <th>Sakit</th>
                            <th>Alpha</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($santris as $index => $s)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="col-nama fw-bold">{{ $s->nama }}</td>

                                <td>
                                    <input type="radio"
                                           name="status[{{ $s->id }}]"
                                           value="Hadir"
                                           class="custom-radio hadir"
                                           {{ (isset($absensi[$s->id]) && $absensi[$s->id]->status == 'Hadir') ? 'checked' : '' }}>
                                </td>

                                <td>
                                    <input type="radio"
                                           name="status[{{ $s->id }}]"
                                           value="Izin"
                                           class="custom-radio izin"
                                           {{ (isset($absensi[$s->id]) && $absensi[$s->id]->status == 'Izin') ? 'checked' : '' }}>
                                </td>

                                <td>
                                    <input type="radio"
                                           name="status[{{ $s->id }}]"
                                           value="Sakit"
                                           class="custom-radio sakit"
                                           {{ (isset($absensi[$s->id]) && $absensi[$s->id]->status == 'Sakit') ? 'checked' : '' }}>
                                </td>

                                <td>
                                    <input type="radio"
                                           name="status[{{ $s->id }}]"
                                           value="Alfa"
                                           class="custom-radio alpha"
                                           {{ (isset($absensi[$s->id]) && $absensi[$s->id]->status == 'Alfa') ? 'checked' : '' }}>
                                </td>

                                <td>
                                    <button type="button" class="btn-detail">
                                        Detail
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">
                                    Belum ada data santri di kelas ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>

            </div>

        </div>

    </form>

</div>

@push('scripts')
<script>
    // TANDAI HADIR SEMUA
    function tandaiHadirSemua() {
        const checked = document.getElementById('hadirSemua').checked;
        const radios = document.querySelectorAll('.custom-radio.hadir');
        radios.forEach(radio => {
            radio.checked = checked;
        });
    }

    // PENCARIAN NAMA SANTRI
    function filterTable() {
        const input = document.getElementById('searchInput');
        const filter = input.value.toLowerCase();
        const table = document.getElementById('absensiTable');
        const rows = table.getElementsByTagName('tr');

        for (let i = 1; i < rows.length; i++) {
            const nama = rows[i].getElementsByTagName('td')[1];
            if (nama) {
                const textValue = nama.textContent || nama.innerText;
                rows[i].style.display =
                    textValue.toLowerCase().indexOf(filter) > -1 ? '' : 'none';
            }
        }
    }
</script>
@endpush

@endsection