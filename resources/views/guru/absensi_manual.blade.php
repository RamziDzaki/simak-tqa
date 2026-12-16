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

    /* TOMBOL EXPORT (DI KANAN ATAS) */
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

    /* LAYOUT QR: 3 KOLOM */
    .absensi .qr-layout {
        display: grid;
        grid-template-columns: 360px 1fr 1fr;
        gap: 16px;
        align-items: start;
    }

    .absensi .qr-card,
    .absensi .table-card {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 10px;
        box-shadow: var(--bayangan);
        overflow: hidden;
    }

    /* KARTU QR */
    .absensi .qr-card {
        padding: 20px 16px;
        text-align: center;
    }

    .absensi .qr-card img {
        width: 230px;
        height: 230px;
        margin: 0 auto 18px;
        display: block;
    }

    .absensi .qr-camera-icon {
        font-size: 2.4rem;
        color: #111;
        margin-bottom: 10px;
    }

    .absensi .qr-card h4 {
        font-size: 1rem;
        font-weight: 700;
        margin: 0 0 6px;
    }

    .absensi .qr-card p {
        font-size: 0.75rem;
        font-weight: 500;
        margin: 0;
    }

    /* TABEL KANAN */
    .absensi .table-title {
        padding: 14px 15px 10px;
    }

    .absensi .table-title h5 {
        font-size: 0.95rem;
        font-weight: 700;
        margin: 0;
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
        padding: 12px 10px;
        font-size: 0.75rem;
        font-weight: 500;
        border-bottom: 1px solid #c9c9c9;
        min-height: 44px;
    }

    .absensi .table tbody td.col-nama {
        text-align: left;
    }

    .absensi .table tbody tr:last-child td {
        border-bottom: none;
    }

    .absensi .empty-row td {
        height: 52px;
        color: #444;
    }

    /* FOOTER TOMBOL SIMPAN */
    .absensi .footer-actions {
        display: flex;
        justify-content: center;
        margin-top: 16px;
    }

    .absensi .btn-simpan {
        min-width: 260px;
        height: 44px;
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 10px;
        padding: 8px 18px;
        background: var(--hijau);
        color: #fff;
        border: none;
        border-radius: 6px;
        font-weight: 700;
        font-size: 0.9rem;
        white-space: nowrap;
        cursor: pointer;
        transition: 0.2s;
    }

    .absensi .btn-simpan:hover {
        background: #234b3e;
    }

    .absensi .btn-simpan i {
        font-size: 1.15rem;
    }

    /* RESPONSIVE */
    @media (max-width: 992px) {
        .absensi .qr-layout {
            grid-template-columns: 1fr;
        }

        .absensi .qr-card img {
            width: 200px;
            height: 200px;
        }
    }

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
            flex: 0 0 auto;
            padding: 0 14px;
        }
    }
</style>


<div class="absensi">

    <!-- HEADER: JUDUL KIRI, EXPORT KANAN ATAS -->
    <div class="page-header">

        <div class="header-left">

            <a href="{{ url('/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuan->id) }}"
               class="btn-back">
                <i class="fa-solid fa-arrow-left"></i>
            </a>

            <div class="title-area">
                <h2>Absensi QR Code</h2>
                <p>Scan QR Code Santri TQA Darussalam</p>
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


    <!-- LAYOUT 3 KOLOM -->
    <div class="qr-layout">

        <!-- KOLOM 1: QR + SCAN -->
        <div class="qr-card">

            <img src="https://api.qrserver.com/v1/create-qr-code/?size=300x300&data={{ urlencode(url('/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuan->id.'/qr')) }}"
                 alt="QR Code Absensi">

            <div class="qr-camera-icon">
                <i class="fa-solid fa-camera"></i>
            </div>

            <h4>Scan QR Code</h4>
            <p>Arahkan kamera ke Barcode Santri untuk melakukan Absensi</p>

        </div>


        <!-- KOLOM 2: TERIDENTIFIKASI HADIR -->
        <div class="table-card">

            <div class="table-title">
                <h5>Teridentifikasi Hadir</h5>
            </div>

            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th class="col-nama">Nama</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($hadir as $index => $h)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="col-nama">{{ $h->nama }}</td>
                            <td>{{ $h->status }}</td>
                        </tr>
                    @empty
                        <tr class="empty-row">
                            <td colspan="3">Belum ada santri hadir.</td>
                        </tr>
                        @for($i = 0; $i < 7; $i++)
                            <tr class="empty-row"><td colspan="3"></td></tr>
                        @endfor
                    @endforelse
                </tbody>
            </table>

        </div>


        <!-- KOLOM 3: TIDAK HADIR HARI INI -->
        <div class="table-card">

            <div class="table-title">
                <h5>Tidak Hadir Hari Ini</h5>
            </div>

            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th class="col-nama">Nama</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tidakHadir as $index => $t)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="col-nama">{{ $t->nama }}</td>
                            <td>{{ $t->status }}</td>
                        </tr>
                    @empty
                        <tr class="empty-row">
                            <td colspan="3">Semua santri sudah hadir.</td>
                        </tr>
                        @for($i = 0; $i < 7; $i++)
                            <tr class="empty-row"><td colspan="3"></td></tr>
                        @endfor
                    @endforelse
                </tbody>
            </table>

        </div>

    </div>


    <!-- TOMBOL SIMPAN DI BAWAH (EXPORT SUDAH DI ATAS) -->
    <div class="footer-actions">

        <form action="{{ url('/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuan->id.'/qr/simpan') }}"
              method="POST">
            @csrf
            <button type="submit" class="btn-simpan">
                <i class="fa-regular fa-floppy-disk"></i>
                Simpan Absensi
            </button>
        </form>

    </div>

</div>

@endsection