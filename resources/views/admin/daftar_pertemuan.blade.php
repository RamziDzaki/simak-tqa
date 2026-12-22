@extends('layouts.app')

@section('content')
@php
    $daftarMapel = $jadwals->pluck('mata_pelajaran')->filter()->unique()->values()->implode(', ') ?: '-';
    $daftarGuru = $jadwals->pluck('guru')->filter()->unique()->values()->implode(', ') ?: '-';
@endphp

<style>
    .daftar-pertemuan-page {
        width: 100%;
        min-width: 0;
        margin: 0;
        color: #182433;
        font-family: var(--font-family-base);
    }
    .daftar-pertemuan-page .page-header {
        display: flex;
        align-items: flex-start;
        gap: calc(32 * var(--u-figma));
        margin: calc(5 * var(--u-figma)) 0 calc(36 * var(--u-figma)) calc(-22 * var(--u-figma));
    }
    .daftar-pertemuan-page .back-button {
        display: flex;
        width: calc(99 * var(--u-figma));
        height: calc(99 * var(--u-figma));
        flex: 0 0 calc(99 * var(--u-figma));
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #e5f4f1;
        color: #0c6b53;
        font-size: calc(48 * var(--u-figma));
        text-decoration: none;
    }
    .daftar-pertemuan-page .back-button:hover { background: #e5f4f1; color: #0c6b53; }
    .daftar-pertemuan-page .page-header > div:last-child { padding-top: calc(14 * var(--u-figma)); }
    .daftar-pertemuan-page .page-title { margin: 0; color: #182433; font-size: calc(32 * var(--u-figma)); font-weight: 700; line-height: 1; }
    .daftar-pertemuan-page .page-subtitle { margin: calc(12 * var(--u-figma)) 0 0; color: #182433; font-size: calc(20 * var(--u-figma)); font-weight: 600; line-height: 1; }
    .daftar-pertemuan-page .tabs {
        display: flex;
        flex-wrap: nowrap;
        gap: 0;
        margin-bottom: calc(11 * var(--u-figma));
    }
    .daftar-pertemuan-page .tab-item {
        display: inline-flex;
        width: calc(264 * var(--u-figma));
        height: calc(57 * var(--u-figma));
        flex: 0 0 calc(264 * var(--u-figma));
        align-items: center;
        justify-content: center;
        padding: 0;
        border-radius: calc(7 * var(--u-figma));
        border: 1px solid #dce2e7;
        background: #ffffff;
        color: #465362;
        font-size: calc(17 * var(--u-figma));
        font-weight: 600;
        text-decoration: none;
    }
    .daftar-pertemuan-page .tab-item:first-child { border-radius: calc(7 * var(--u-figma)); }
    .daftar-pertemuan-page .tab-item:last-child { border-radius: calc(7 * var(--u-figma)); }
    .daftar-pertemuan-page .tab-item.active { background: #0c6b53; border-color: #0c6b53; color: #fff; }
    .daftar-pertemuan-page .card {
        margin-bottom: calc(14 * var(--u-figma));
        border: 1px solid #dce2e7;
        border-radius: calc(10 * var(--u-figma));
        background: #fff;
        box-shadow: 0 calc(4 * var(--u-figma)) calc(4 * var(--u-figma)) rgba(97, 181, 92, .5);
    }
    .daftar-pertemuan-page .class-card {
        display: grid;
        grid-template-columns: calc(85 * var(--u-figma)) minmax(0, 1fr);
        align-items: center;
        gap: calc(9 * var(--u-figma));
        height: calc(115 * var(--u-figma));
        padding: 0 calc(12 * var(--u-figma)) 0 calc(8 * var(--u-figma));
    }
    .daftar-pertemuan-page .class-icon,
    .daftar-pertemuan-page .period-icon {
        display: flex;
        width: calc(85 * var(--u-figma));
        height: calc(85 * var(--u-figma));
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #e5f4f1;
        color: #0c6b53;
        font-size: calc(30 * var(--u-figma));
    }
    .daftar-pertemuan-page .class-icon img,
    .daftar-pertemuan-page .period-icon img {
        display: block;
        width: calc(55 * var(--u-figma));
        height: calc(55 * var(--u-figma));
        object-fit: contain;
    }
    .daftar-pertemuan-page .period-icon img {
        width: calc(54 * var(--u-figma));
        height: calc(54 * var(--u-figma));
    }
    .daftar-pertemuan-page .class-name { margin: 0 0 calc(6 * var(--u-figma)); color: #182433; font-size: calc(20 * var(--u-figma)); font-weight: 700; }
    .daftar-pertemuan-page .class-facts {
        display: grid;
        grid-template-columns: 1fr;
        gap: calc(5 * var(--u-figma));
    }
    .daftar-pertemuan-page .class-facts span {
        display: flex;
        align-items: center;
        gap: calc(6 * var(--u-figma));
        color: #182433;
        font-size: calc(11 * var(--u-figma));
        font-weight: 600;
        line-height: 1.45;
    }
    .daftar-pertemuan-page .class-facts i { color: #182433; text-align: center; }
    .daftar-pertemuan-page .class-facts span:nth-child(1) i { width: calc(14 * var(--u-figma)); font-size: calc(14 * var(--u-figma)); }
    .daftar-pertemuan-page .class-facts span:nth-child(2) i { width: calc(16 * var(--u-figma)); font-size: calc(16 * var(--u-figma)); }
    .daftar-pertemuan-page .class-facts span:nth-child(3) i { width: calc(17 * var(--u-figma)); font-size: calc(17 * var(--u-figma)); }
    .daftar-pertemuan-page .period-card {
        position: relative;
        display: grid;
        grid-template-columns: calc(75 * var(--u-figma)) calc(449 * var(--u-figma)) minmax(0, 1fr);
        align-items: center;
        gap: 0;
        height: calc(100 * var(--u-figma));
        padding: 0 calc(20 * var(--u-figma)) 0 calc(32 * var(--u-figma));
    }
    .daftar-pertemuan-page .period-icon {
        width: calc(75 * var(--u-figma));
        height: calc(71 * var(--u-figma));
        border-radius: calc(20 * var(--u-figma));
        font-size: calc(28 * var(--u-figma));
    }
    .daftar-pertemuan-page .period-label { margin: 0 0 calc(4 * var(--u-figma)); color: #182433; font-size: calc(16 * var(--u-figma)); font-weight: 400; }
    .daftar-pertemuan-page .period-dates { margin: 0; color: #182433; font-size: calc(16 * var(--u-figma)); font-weight: 700; }
    .daftar-pertemuan-page .period-stats {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        align-self: stretch;
    }
    .daftar-pertemuan-page .period-stat {
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        justify-content: center;
        gap: calc(6 * var(--u-figma));
        padding-left: calc(33 * var(--u-figma));
        text-align: left;
    }
    .daftar-pertemuan-page .period-stat + .period-stat { border-left: 0; }
    .daftar-pertemuan-page .period-stat::before {
        content: '';
        position: absolute;
        left: 0;
        top: calc(11 * var(--u-figma));
        width: calc(78 * var(--u-figma));
        height: calc(2 * var(--u-figma));
        background: #000000;
        transform: rotate(90deg);
        transform-origin: left center;
    }
    .daftar-pertemuan-page .period-stat span { color: #182433; font-size: calc(16 * var(--u-figma)); font-weight: 600; white-space: nowrap; }
    .daftar-pertemuan-page .period-stat strong { color: #182433; font-size: calc(20 * var(--u-figma)); font-weight: 700; }
    .daftar-pertemuan-page .table-card { min-height: calc(415 * var(--u-figma)); overflow: hidden; padding-bottom: 0; margin-top: calc(3 * var(--u-figma)); }
    .daftar-pertemuan-page .table-title {
        display: flex;
        height: calc(77 * var(--u-figma));
        align-items: center;
        margin: 0;
        padding: 0;
        color: #182433;
        font-size: calc(25 * var(--u-figma));
        font-weight: 700;
    }
    .daftar-pertemuan-page .table-scroll { width: 100%; overflow-x: auto; }
    .daftar-pertemuan-page .meeting-table { width: 100%; min-width: 760px; table-layout: fixed; border-collapse: collapse; }
    .daftar-pertemuan-page .meeting-table thead th {
        height: calc(77 * var(--u-figma));
        padding: 0;
        background: #f1f7f5;
        color: #0c6b53;
        font-size: calc(20 * var(--u-figma));
        font-weight: 700;
        text-align: left;
        vertical-align: middle;
    }
    .daftar-pertemuan-page .meeting-table tbody td {
        height: calc(66 * var(--u-figma));
        padding: 0;
        border-bottom: calc(2 * var(--u-figma)) solid #e9edf0;
        color: #182433;
        font-size: calc(16 * var(--u-figma));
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
        width: calc(74 * var(--u-figma));
        height: calc(34 * var(--u-figma));
        padding: 0;
        border: 0;
        border-radius: calc(7 * var(--u-figma));
        background: #e5f4f1;
        color: #182433;
        font-size: calc(14 * var(--u-figma));
        font-weight: 600;
    }
    .daftar-pertemuan-page .alert { margin-bottom: 14px; }
    .daftar-pertemuan-page .pagination {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: calc(7 * var(--u-figma));
        margin: calc(10 * var(--u-figma)) 0 0;
    }
    .daftar-pertemuan-page .pagination button {
        display: inline-flex;
        width: calc(35 * var(--u-figma));
        height: calc(33 * var(--u-figma));
        align-items: center;
        justify-content: center;
        padding: 0;
        border: 1px solid #000000;
        border-radius: calc(2 * var(--u-figma));
        background: #fff;
        color: #182433;
        font-size: calc(18 * var(--u-figma));
        line-height: 1;
    }
    .daftar-pertemuan-page .pagination button[aria-current="page"] {
        border-color: #647182;
        background: #fff;
        color: #647182;
        font-weight: 700;
    }
    .daftar-pertemuan-page .pagination button:disabled { color: #aaa; cursor: default; }
    .daftar-pertemuan-page .pagination .pagination-ellipsis {
        display: inline-flex;
        width: calc(35 * var(--u-figma));
        height: calc(33 * var(--u-figma));
        align-items: center;
        justify-content: center;
        border: 1px solid #000000;
        background: #fff;
        color: #182433;
        font-size: calc(18 * var(--u-figma));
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
        <div class="class-icon"><img src="{{ asset('icons/figma/conference-room.svg') }}" alt="" aria-hidden="true"></div>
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
        <div class="period-icon"><img src="{{ asset('icons/figma/daftar-pertemuan.svg') }}" alt="" aria-hidden="true"></div>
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
