@extends('layouts.app')

@section('content')
@php
    $daftarMapel = $jadwals->pluck('mata_pelajaran')->filter()->unique()->values()->implode(', ') ?: '-';
    $daftarGuru = $jadwals->pluck('guru')->filter()->unique()->values()->implode(', ') ?: '-';
@endphp

<style>
    .daftar-pertemuan-page {
        width: calc(100% - 34px);
        min-width: 0;
        margin: -8px 0 0 16px;
        color: #111;
    }
    .daftar-pertemuan-page .page-header {
        display: flex;
        align-items: center;
        gap: 20px;
        margin: 0 0 40px -5px;
    }
    .daftar-pertemuan-page .back-button {
        display: flex;
        width: 63px;
        height: 57px;
        flex: 0 0 63px;
        align-items: center;
        justify-content: center;
        border-radius: 15px;
        background: #DCFCE7;
        color: #005C4B;
        font-size: 30px;
        text-decoration: none;
    }
    .daftar-pertemuan-page .back-button:hover { background: #c9f5d6; color: #005C4B; }
    .daftar-pertemuan-page .page-title { margin: 0; font-size: 24px; font-weight: 700; line-height: 1.2; }
    .daftar-pertemuan-page .page-subtitle { margin: 3px 0 0; color: #111; font-size: 15px; font-weight: 600; }
    .daftar-pertemuan-page .tabs {
        display: flex;
        flex-wrap: nowrap;
        gap: 0;
        margin-bottom: 12px;
    }
    .daftar-pertemuan-page .tab-item {
        display: inline-flex;
        width: 213px;
        height: 46px;
        flex: 0 0 213px;
        align-items: center;
        justify-content: center;
        padding: 0 10px;
        border-radius: 0;
        background: #CDF0EA;
        color: #005C4B;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
    }
    .daftar-pertemuan-page .tab-item:first-child { border-radius: 7px 0 0 7px; }
    .daftar-pertemuan-page .tab-item:last-child { border-radius: 0 7px 7px 0; }
    .daftar-pertemuan-page .tab-item.active { background: #005C4B; color: #fff; }
    .daftar-pertemuan-page .card {
        margin-bottom: 12px;
        border: 1px solid #DCFCE7;
        border-radius: 10px;
        background: #fff;
        box-shadow: 0 2px 4px rgba(0, 92, 75, .17);
    }
    .daftar-pertemuan-page .class-card {
        display: grid;
        grid-template-columns: 63px minmax(0, 1fr);
        align-items: center;
        gap: 7px;
        height: 92px;
        padding: 10px 12px;
    }
    .daftar-pertemuan-page .class-icon,
    .daftar-pertemuan-page .period-icon {
        display: flex;
        width: 57px;
        height: 57px;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        background: #DCFCE7;
        color: #005C4B;
        font-size: 25px;
    }
    .daftar-pertemuan-page .class-name { margin: 0 0 3px; font-size: 14px; font-weight: 700; }
    .daftar-pertemuan-page .class-facts {
        display: grid;
        grid-template-columns: 1fr;
        gap: 1px;
    }
    .daftar-pertemuan-page .class-facts span {
        display: flex;
        align-items: center;
        gap: 6px;
        color: #111;
        font-size: 10px;
        font-weight: 600;
        line-height: 1.25;
    }
    .daftar-pertemuan-page .class-facts i { width: 14px; color: #111; text-align: center; }
    .daftar-pertemuan-page .period-card {
        display: grid;
        grid-template-columns: 60px minmax(0, 1fr) 354px;
        align-items: center;
        gap: 16px;
        height: 82px;
        padding: 10px 25px;
    }
    .daftar-pertemuan-page .period-icon { width: 60px; height: 57px; font-size: 25px; }
    .daftar-pertemuan-page .period-label { margin: 0 0 4px; font-size: 14px; font-weight: 700; }
    .daftar-pertemuan-page .period-dates { margin: 0; font-size: 12px; font-weight: 600; }
    .daftar-pertemuan-page .period-stats {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        align-self: stretch;
        border-left: 1px solid #b8c2bd;
    }
    .daftar-pertemuan-page .period-stat {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 3px;
        text-align: center;
    }
    .daftar-pertemuan-page .period-stat + .period-stat { border-left: 1px solid #b8c2bd; }
    .daftar-pertemuan-page .period-stat span { color: #111; font-size: 12px; font-weight: 600; }
    .daftar-pertemuan-page .period-stat strong { font-size: 17px; font-weight: 700; }
    .daftar-pertemuan-page .table-card { min-height: 336px; overflow: hidden; padding-bottom: 12px; }
    .daftar-pertemuan-page .table-title {
        display: flex;
        height: 61px;
        align-items: center;
        margin: 0;
        padding: 0 20px;
        font-size: 16px;
        font-weight: 700;
    }
    .daftar-pertemuan-page .table-scroll { width: 100%; overflow-x: auto; }
    .daftar-pertemuan-page .meeting-table { width: 100%; min-width: 760px; table-layout: fixed; border-collapse: collapse; }
    .daftar-pertemuan-page .meeting-table thead th {
        height: 62px;
        padding: 8px 6px;
        background: #E6EFEA;
        color: #111;
        font-size: 14px;
        font-weight: 700;
        text-align: center;
        vertical-align: middle;
    }
    .daftar-pertemuan-page .meeting-table tbody td {
        height: 53px;
        padding: 5px 6px;
        border-bottom: 1px solid #c8c8c8;
        color: #222;
        font-size: 12px;
        font-weight: 500;
        text-align: center;
        vertical-align: middle;
        white-space: nowrap;
    }
    .daftar-pertemuan-page .meeting-table tbody tr:last-child td { border-bottom: 0; }
    .daftar-pertemuan-page .meeting-table th:nth-child(1),
    .daftar-pertemuan-page .meeting-table td:nth-child(1) { width: 5%; }
    .daftar-pertemuan-page .meeting-table th:nth-child(2),
    .daftar-pertemuan-page .meeting-table td:nth-child(2) { width: 12%; }
    .daftar-pertemuan-page .meeting-table th:nth-child(3),
    .daftar-pertemuan-page .meeting-table td:nth-child(3) { width: 8%; }
    .daftar-pertemuan-page .meeting-table th:nth-child(4),
    .daftar-pertemuan-page .meeting-table td:nth-child(4) { width: 15%; }
    .daftar-pertemuan-page .meeting-table th:nth-child(5),
    .daftar-pertemuan-page .meeting-table td:nth-child(5) { width: 13%; }
    .daftar-pertemuan-page .meeting-table th:nth-child(6),
    .daftar-pertemuan-page .meeting-table td:nth-child(6) { width: 14%; }
    .daftar-pertemuan-page .meeting-table th:nth-child(7),
    .daftar-pertemuan-page .meeting-table td:nth-child(7) { width: 24%; }
    .daftar-pertemuan-page .meeting-table th:nth-child(8),
    .daftar-pertemuan-page .meeting-table td:nth-child(8) { width: 9%; }
    .daftar-pertemuan-page .meeting-table .sub-materi {
        overflow-wrap: anywhere;
        text-align: left;
        white-space: normal;
        line-height: 1.25;
    }
    .daftar-pertemuan-page .empty-row { padding: 24px !important; color: #6b7280 !important; text-align: center; }
    .daftar-pertemuan-page .detail-disabled {
        width: 60px;
        height: 28px;
        padding: 0 8px;
        border: 0;
        border-radius: 6px;
        background: #005C4B;
        color: #fff;
        cursor: not-allowed;
        font-size: 12px;
        font-weight: 700;
    }
    .daftar-pertemuan-page .alert { margin-bottom: 14px; }
    .daftar-pertemuan-page .pagination {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
        margin: 10px 0 0;
    }
    .daftar-pertemuan-page .pagination button {
        display: inline-flex;
        width: 29px;
        height: 28px;
        align-items: center;
        justify-content: center;
        padding: 0;
        border: 1px solid #c8c8c8;
        border-radius: 2px;
        background: #fff;
        color: #555;
        font-size: 13px;
        line-height: 1;
    }
    .daftar-pertemuan-page .pagination button[aria-current="page"] {
        border-color: #005C4B;
        background: #DCFCE7;
        color: #005C4B;
        font-weight: 700;
    }
    .daftar-pertemuan-page .pagination button:disabled { color: #aaa; cursor: default; }
    .daftar-pertemuan-page .pagination .pagination-ellipsis {
        display: inline-flex;
        width: 29px;
        height: 28px;
        align-items: center;
        justify-content: center;
        border: 1px solid #c8c8c8;
        background: #fff;
        color: #555;
        font-size: 13px;
    }
    @media (max-width: 900px) {
        .daftar-pertemuan-page { width: 100%; margin: 0; }
        .daftar-pertemuan-page .page-header { margin: 0 0 24px; }
        .daftar-pertemuan-page .class-card { height: auto; min-height: 92px; }
        .daftar-pertemuan-page .period-card { height: auto; grid-template-columns: 60px minmax(0, 1fr); }
        .daftar-pertemuan-page .period-stats {
            grid-column: 1 / -1;
            min-height: 58px;
            border-top: 1px solid #b8c2bd;
            border-left: 0;
        }
        .daftar-pertemuan-page .period-stat + .period-stat { border-left: 1px solid #b8c2bd; }
        .daftar-pertemuan-page .period-stat:first-child { border-left: 0; }
    }
    @media (max-width: 575.98px) {
        .daftar-pertemuan-page .page-header { gap: 12px; }
        .daftar-pertemuan-page .back-button { width: 48px; height: 48px; flex-basis: 48px; border-radius: 12px; font-size: 22px; }
        .daftar-pertemuan-page .page-title { font-size: 20px; }
        .daftar-pertemuan-page .page-subtitle { font-size: 12px; }
        .daftar-pertemuan-page .tabs { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .daftar-pertemuan-page .tab-item { width: auto; height: 42px; flex: 1 1 50%; padding: 0 8px; font-size: 12px; text-align: center; }
        .daftar-pertemuan-page .class-card { grid-template-columns: 46px minmax(0, 1fr); gap: 12px; padding: 14px; }
        .daftar-pertemuan-page .class-icon { width: 44px; height: 44px; font-size: 20px; }
        .daftar-pertemuan-page .class-facts { gap: 4px; }
        .daftar-pertemuan-page .period-card { grid-template-columns: 46px minmax(0, 1fr); gap: 12px; padding: 14px; }
        .daftar-pertemuan-page .period-icon { width: 44px; height: 44px; font-size: 20px; }
        .daftar-pertemuan-page .period-stats { grid-column: 1 / -1; }
        .daftar-pertemuan-page .table-title { padding: 0 14px; }
    }
</style>

<div class="daftar-pertemuan-page">
    <header class="page-header">
        <a href="{{ url('/admin/jadwal') }}" class="back-button" aria-label="Kembali ke Kelola Jadwal">
            <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
        </a>
        <div>
            <h1 class="page-title">Jadwal Kelas {{ $kelas->nama_kelas }}</h1>
            <p class="page-subtitle">Kelola data Jadwal TQA Darussalam</p>
        </div>
    </header>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    <nav class="tabs" aria-label="Menu jadwal kelas">
        <a class="tab-item" href="{{ url('/admin/jadwal/'.$kelas->id.'/atur') }}">Pengaturan Jadwal</a>
        <span class="tab-item active" aria-current="page">Daftar Pertemuan ({{ $jumlahPertemuan }})</span>
    </nav>

    <section class="card class-card" aria-label="Informasi Kelas">
        <div class="class-icon"><i class="fa-solid fa-door-open" aria-hidden="true"></i></div>
        <div class="class-information">
            <h2 class="class-name">{{ strtoupper($kelas->nama_kelas) }}</h2>
            <div class="class-facts">
                <span><i class="fa-solid fa-door-open" aria-hidden="true"></i>Ruangan: {{ $kelas->ruangan ?: '-' }}</span>
                <span><i class="fa-solid fa-book-open" aria-hidden="true"></i>Mapel: {{ $daftarMapel }}</span>
                <span><i class="fa-solid fa-user" aria-hidden="true"></i>Guru: {{ $daftarGuru }}</span>
            </div>
        </div>
    </section>

    <section class="card period-card" aria-label="Ringkasan Periode">
        <div class="period-icon"><i class="fa-solid fa-calendar-days" aria-hidden="true"></i></div>
        <div>
            <h2 class="period-label">Periode</h2>
            <p class="period-dates">
                @if ($periodeMulai && $periodeSelesai)
                    {{ \Carbon\Carbon::parse($periodeMulai)->locale('id')->isoFormat('dddd, D MMM YYYY') }}
                    - {{ \Carbon\Carbon::parse($periodeSelesai)->locale('id')->isoFormat('dddd, D MMM YYYY') }}
                @else
                    -
                @endif
            </p>
        </div>
        <div class="period-stats">
            <div class="period-stat">
                <span>Jumlah Pertemuan</span>
                <strong>{{ $jumlahPertemuan }}</strong>
            </div>
            <div class="period-stat">
                <span>Sisa Pertemuan</span>
                <strong>{{ $sisaPertemuan }}</strong>
            </div>
        </div>
    </section>

    <section class="card table-card" aria-label="Semua Jadwal">
        <h2 class="table-title">Semua Jadwal</h2>
        <div class="table-scroll">
            <table class="meeting-table" id="meetingTable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Hari</th>
                        <th>Waktu</th>
                        <th>Mata Pelajaran</th>
                        <th>Guru Pengajar</th>
                        <th>Sub Materi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="meetingTableBody">
                    @forelse ($pertemuans as $index => $pertemuan)
                        <tr class="meeting-row">
                            <td>{{ $pertemuan->pertemuan_ke ?? $index + 1 }}</td>
                            <td>{{ \Carbon\Carbon::parse($pertemuan->tanggal)->locale('id')->isoFormat('D MMM YYYY') }}</td>
                            <td>{{ \Carbon\Carbon::parse($pertemuan->tanggal)->locale('id')->isoFormat('dddd') }}</td>
                            <td>
                                {{ \Carbon\Carbon::parse($pertemuan->jadwal->waktu_mulai)->format('H.i') }}
                                - {{ \Carbon\Carbon::parse($pertemuan->jadwal->waktu_selesai)->format('H.i') }}
                            </td>
                            <td>{{ $pertemuan->jadwal->mata_pelajaran }}</td>
                            <td>{{ $pertemuan->jadwal->guru }}</td>
                            <td class="sub-materi">{{ $pertemuan->sub_materi ?? '-' }}</td>
                            <td>
                                <button type="button" class="detail-disabled" style="cursor:pointer;">Detail</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty-row">
                                Belum ada pertemuan. Silakan kembali ke Pengaturan Jadwal dan klik "Generate Jadwal".
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($pertemuans->isNotEmpty())
            <nav class="pagination" id="meetingPagination" aria-label="Pagination daftar pertemuan"></nav>
        @endif
    </section>
</div>

@if ($pertemuans->isNotEmpty())
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const rows = Array.from(document.querySelectorAll('#meetingTableBody .meeting-row'));
            const pagination = document.getElementById('meetingPagination');
            const pageSize = 10;
            const totalPages = Math.ceil(rows.length / pageSize);
            let currentPage = 1;

            function pagesToShow() {
                if (totalPages <= 3) {
                    return Array.from({ length: totalPages }, function (_, index) {
                        return index + 1;
                    });
                }

                if (currentPage <= 2) {
                    return [1, 2, 'ellipsis', totalPages];
                }

                if (currentPage >= totalPages - 1) {
                    return [1, 'ellipsis', totalPages - 1, totalPages];
                }

                return [1, 'ellipsis', currentPage - 1, currentPage, currentPage + 1, 'ellipsis', totalPages];
            }

            function createButton(label, page, ariaLabel, isCurrent) {
                const button = document.createElement('button');
                button.type = 'button';
                button.setAttribute('aria-label', ariaLabel);

                if (isCurrent) {
                    button.setAttribute('aria-current', 'page');
                }

                if (page === null) {
                    button.disabled = true;
                } else {
                    button.addEventListener('click', function () {
                        currentPage = page;
                        renderPage();
                    });
                }

                button.textContent = label;
                return button;
            }

            function renderPage() {
                rows.forEach(function (row, index) {
                    const firstVisibleIndex = (currentPage - 1) * pageSize;
                    row.style.display = index >= firstVisibleIndex && index < firstVisibleIndex + pageSize
                        ? ''
                        : 'none';
                });

                pagination.replaceChildren();
                pagination.appendChild(createButton('‹', currentPage > 1 ? currentPage - 1 : null, 'Halaman sebelumnya', false));

                pagesToShow().forEach(function (page) {
                    if (page === 'ellipsis') {
                        const ellipsis = document.createElement('span');
                        ellipsis.className = 'pagination-ellipsis';
                        ellipsis.textContent = '…';
                        pagination.appendChild(ellipsis);
                        return;
                    }

                    pagination.appendChild(createButton(
                        String(page),
                        page,
                        'Halaman ' + page,
                        page === currentPage
                    ));
                });

                pagination.appendChild(createButton('›', currentPage < totalPages ? currentPage + 1 : null, 'Halaman berikutnya', false));
            }

            renderPage();
        });
    </script>
@endif

<dialog id="detailJadwal" style="border:3px solid #005C4B; border-radius:18px; padding:24px; width:min(420px, 90vw);">
    <h5 style="font-weight:700; margin-bottom:16px;">Detail Jadwal</h5>
    <div id="isiDetail"></div>
    <form method="dialog" style="text-align:right; margin:16px 0 0;">
        <button style="background:#005C4B; color:#fff; border:none; border-radius:8px; padding:8px 24px;">Tutup</button>
    </form>
</dialog>

<script>
    document.addEventListener('click', function (e) {
        const tombol = e.target.closest('td button, td a');
        if (!tombol || tombol.textContent.trim() !== 'Detail') return;
        e.preventDefault();

        const judul = tombol.closest('table').querySelectorAll('thead th');
        const isi = document.getElementById('isiDetail');
        isi.innerHTML = '';

        tombol.closest('tr').querySelectorAll('td').forEach(function (td, i) {
            const nama = judul[i] ? judul[i].textContent.trim() : '';
            if (nama === 'Aksi' || nama === 'No') return;

            const baris = document.createElement('p');
            baris.style.marginBottom = '8px';
            const label = document.createElement('strong');
            label.textContent = nama + ': ';
            baris.append(label, td.textContent.trim());
            isi.appendChild(baris);
        });

        document.getElementById('detailJadwal').showModal();
    });
</script>
@endsection
