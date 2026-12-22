@extends('layouts.app')

@section('content')
<style>
    /* ==================== DASHBOARD ADMIN - mengikuti Figma "Desktop - 2" (13:110) ==================== */
    .dashboard-admin-page {
        color: #182433;
        --dash-ink: #182433;
        --dash-green: #0c6b53;
        --dash-head-bg: #f1f7f5;
        --dash-line: #e9edf0;
        --dash-card-shadow: 0 calc(4 * var(--u-figma)) calc(4 * var(--u-figma)) rgba(97, 181, 92, .5);
        --dash-chip-berlangsung-bg: #e6f8ec;
        --dash-chip-berlangsung-fg: #096147;
        --dash-chip-akan-bg: #fef3c7;
        --dash-chip-akan-fg: #fbbc05;
        --dash-chip-selesai-bg: #eef1f4;
        --dash-chip-selesai-fg: #465362;
    }

    /* ---------- Header halaman ---------- */
    .dash-header {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 22px;
    }
    .dash-header .icon-box {
        position: relative;
        display: flex;
        width: 52px;
        height: 52px;
        flex: 0 0 52px;
        align-items: center;
        justify-content: center;
    }
    .dash-header .icon-box::before {
        content: '';
        position: absolute;
        inset: 5px;
        border-radius: 50%;
        background: #DCFCE7;
    }
    .dash-header .icon-box img {
        position: relative;
        z-index: 1;
        display: block;
        max-height: 30px;
        width: auto;
    }
    .dash-header h2 {
        margin: 0;
        color: var(--dash-ink);
        font-size: 1.4rem;
        font-weight: 700;
        line-height: 1.2;
    }
    .dash-header p {
        margin: 2px 0 0;
        color: var(--dash-ink);
        font-size: .85rem;
        font-weight: 600;
    }

    /* ---------- Kartu statistik ---------- */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 24px;
    }
    .stat-card {
        position: relative;
        min-height: 100px;
        padding: 12px;
        display: flex;
        align-items: center;
        gap: 12px;
        overflow: hidden;
        border-radius: 8px;
        background: #fff;
        box-shadow: 0 3px 4px rgba(0, 100, 60, .35);
    }
    .stat-icon {
        position: relative;
        display: flex;
        width: 54px;
        height: 54px;
        flex: 0 0 54px;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background-color: #DCFCE7;
    }
    .stat-icon img { display: block; max-height: 28px; width: auto; }
    .stat-content { flex: 1; min-width: 0; }
    .stat-card h5 { margin: 0; color: var(--dash-ink); font-size: .85rem; font-weight: 600; line-height: 1.35; }
    .stat-card h3 { margin: 4px 0 0; color: var(--dash-ink); font-size: 1.5rem; font-weight: 700; line-height: 1.1; }

    /* ---------- Kartu tabel jadwal ---------- */
    .table-card {
        overflow: hidden;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 3px 5px rgba(0, 100, 60, .35);
    }
    .table-card .header-table {
        display: flex;
        min-height: 56px;
        align-items: center;
        justify-content: space-between;
        padding: 0 16px;
    }
    .table-card h4 { margin: 0; color: var(--dash-ink); font-size: 1rem; font-weight: 700; }
    .table-card .header-table a {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: var(--dash-ink);
        font-size: .8rem;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
    }
    .table-card .header-table a img { display: block; width: 12px; height: auto; }
    .table-scroll { overflow-x: auto; }
    .schedule-table {
        width: 100%;
        min-width: 700px;
        margin: 0;
        border-collapse: collapse;
        table-layout: fixed;
    }
    .schedule-table th {
        padding: 14px 8px;
        border: 0;
        background-color: var(--dash-head-bg);
        color: var(--dash-green);
        font-size: .8rem;
        font-weight: 700;
        text-align: left;
        white-space: nowrap;
    }
    .schedule-table th:nth-child(1) { width: 20%; }
    .schedule-table th:nth-child(2) { width: 16%; }
    .schedule-table th:nth-child(3) { width: 22%; }
    .schedule-table th:nth-child(4) { width: 17%; }
    .schedule-table th:nth-child(5) { width: 25%; }
    .schedule-table td {
        height: 56px;
        padding: 8px;
        border: 0;
        border-bottom: 2px solid var(--dash-line);
        color: var(--dash-ink);
        font-size: .8rem;
        font-weight: 600;
        text-align: left;
        vertical-align: middle;
        white-space: nowrap;
    }
    .schedule-cell { display: inline-block; overflow: hidden; text-overflow: ellipsis; vertical-align: middle; }
    .schedule-status {
        display: inline-flex;
        min-height: 40px;
        align-items: center;
        justify-content: center;
        padding: 6px 10px;
        border-radius: 5px;
        font-size: .78rem;
        font-weight: 600;
        white-space: nowrap;
    }
    .badge-berlangsung { background-color: var(--dash-chip-berlangsung-bg); color: var(--dash-chip-berlangsung-fg); }
    .badge-akandatang { background-color: var(--dash-chip-akan-bg); color: var(--dash-chip-akan-fg); }
    .badge-selesai { background-color: var(--dash-chip-selesai-bg); color: var(--dash-chip-selesai-fg); }

    /* ==================== Skala 1440 px (nilai dari Figma Desktop - 2) ==================== */
    @media (min-width: 992px) {
        /* Header: ikon 99x99 di x=388, teks 487 lebar di x=497 */
        .dash-header {
            height: calc(99 * var(--u-figma));
            align-items: flex-start;
            gap: calc(10 * var(--u-figma));
            margin: 0 0 calc(23 * var(--u-figma)) calc(-27 * var(--u-figma));
        }
        .dash-header .icon-box {
            width: calc(99 * var(--u-figma));
            height: calc(99 * var(--u-figma));
            flex: 0 0 calc(99 * var(--u-figma));
        }
        .dash-header .icon-box::before { inset: calc(8.25 * var(--u-figma)); }
        .dash-header .icon-box img { max-height: calc(57 * var(--u-figma)); }
        .dash-header > div:last-child {
            width: calc(487 * var(--u-figma));
            padding-top: calc(10 * var(--u-figma));
        }
        .dash-header h2 {
            font-size: calc(32 * var(--u-figma));
            line-height: 1;
        }
        .dash-header p {
            margin: 0;
            font-size: calc(20 * var(--u-figma));
            line-height: 1;
        }

        /* 4 kartu 243x151, gap 13, mulai x=398 (konten mulai 415 -> -17) */
        .stats-grid {
            grid-template-columns: repeat(4, calc(243 * var(--u-figma)));
            gap: calc(13 * var(--u-figma));
            margin: 0 0 0 calc(-17 * var(--u-figma));
        }
        .stat-card {
            display: block;
            height: calc(151 * var(--u-figma));
            min-height: calc(151 * var(--u-figma));
            padding: 0;
            border-radius: calc(10 * var(--u-figma));
            background: #FFFFFF;
            box-shadow: var(--dash-card-shadow);
        }
        .stat-icon {
            position: absolute;
            top: calc(26 * var(--u-figma));
            left: calc(7 * var(--u-figma));
            width: calc(99 * var(--u-figma));
            height: calc(99 * var(--u-figma));
            flex: none;
            background-color: transparent;
        }
        .stat-icon::before {
            content: '';
            position: absolute;
            inset: calc(8.25 * var(--u-figma));
            border-radius: 50%;
            background-color: #DCFCE7;
        }
        .stat-icon img { position: relative; z-index: 1; max-height: calc(54.87 * var(--u-figma)); }
        .stat-content { position: static; }
        .stat-card h5 {
            position: absolute;
            top: calc(31 * var(--u-figma));
            left: calc(106 * var(--u-figma));
            width: calc(246 * var(--u-figma));
            margin: 0;
            font-size: calc(18 * var(--u-figma));
            font-weight: 600;
            line-height: normal;
            text-align: left;
            white-space: nowrap;
        }
        .stat-card h3 {
            position: absolute;
            top: calc(64 * var(--u-figma));
            left: calc(139 * var(--u-figma));
            margin: 0;
            font-size: calc(32 * var(--u-figma));
            font-weight: 700;
            line-height: normal;
        }
        .stats-grid .stat-card:nth-child(2) .stat-icon { left: calc(10 * var(--u-figma)); }
        .stats-grid .stat-card:nth-child(2) h5 { left: calc(122 * var(--u-figma)); }
        .stats-grid .stat-card:nth-child(2) h3 { top: calc(63 * var(--u-figma)); left: calc(148 * var(--u-figma)); }
        .stats-grid .stat-card:nth-child(3) .stat-icon { left: calc(18 * var(--u-figma)); }
        .stats-grid .stat-card:nth-child(3) h5 { top: calc(29 * var(--u-figma)); left: calc(123 * var(--u-figma)); }
        .stats-grid .stat-card:nth-child(3) h3 { left: calc(154 * var(--u-figma)); }
        .stats-grid .stat-card:nth-child(4) .stat-icon { top: calc(29 * var(--u-figma)); left: calc(18 * var(--u-figma)); }
        .stats-grid .stat-card:nth-child(4) h5 {
            top: calc(12 * var(--u-figma));
            left: calc(45 * var(--u-figma));
            text-align: center;
            white-space: normal;
        }
        .stats-grid .stat-card:nth-child(4) h3 { top: calc(69 * var(--u-figma)); left: calc(154 * var(--u-figma)); }

        /* Kartu tabel 1011x501 di x=389 (konten 415 -> -26) */
        .table-card {
            width: calc(1011 * var(--u-figma));
            margin: calc(60 * var(--u-figma)) 0 0 calc(-26 * var(--u-figma));
            padding: 0 0 calc(26 * var(--u-figma));
            border-radius: calc(10 * var(--u-figma));
            background: #FFFFFF;
            box-shadow: var(--dash-card-shadow);
        }
        .table-card .header-table {
            position: relative;
            display: block;
            height: calc(79 * var(--u-figma));
            min-height: 0;
            padding: 0;
        }
        .table-card h4 {
            position: absolute;
            top: calc(27 * var(--u-figma));
            left: calc(29 * var(--u-figma));
            font-size: calc(25 * var(--u-figma));
            font-weight: 700;
            line-height: normal;
            white-space: nowrap;
        }
        .table-card .header-table a {
            position: absolute;
            top: calc(31 * var(--u-figma));
            right: calc(16 * var(--u-figma));
            width: calc(173 * var(--u-figma));
            justify-content: space-between;
            gap: 0;
            font-size: calc(17 * var(--u-figma));
            font-weight: 600;
        }
        .table-card .header-table a img {
            width: calc(17 * var(--u-figma));
            height: calc(35 * var(--u-figma));
        }
        .table-scroll { overflow: visible; }
        .schedule-table {
            width: calc(1011 * var(--u-figma));
            min-width: 0;
            table-layout: fixed;
            border-collapse: collapse;
        }
        .schedule-table th {
            box-sizing: border-box;
            height: calc(77 * var(--u-figma));
            padding: 0;
            border: 0;
            border-top: calc(2 * var(--u-figma)) solid var(--dash-line);
            background-color: var(--dash-head-bg);
            color: var(--dash-green);
            font-size: calc(19 * var(--u-figma));
            font-weight: 700;
            text-align: left;
            vertical-align: middle;
            white-space: nowrap;
        }
        .schedule-table th:nth-child(1) { width: calc(238 * var(--u-figma)); padding-left: calc(37 * var(--u-figma)); }
        .schedule-table th:nth-child(2) { width: calc(156 * var(--u-figma)); }
        .schedule-table th:nth-child(3) { width: calc(228 * var(--u-figma)); }
        .schedule-table th:nth-child(4) { width: calc(223 * var(--u-figma)); }
        .schedule-table th:nth-child(5) { width: calc(166 * var(--u-figma)); }
        .schedule-table td {
            box-sizing: border-box;
            height: calc(79 * var(--u-figma));
            padding: 0;
            border: 0;
            border-bottom: calc(2 * var(--u-figma)) solid var(--dash-line);
            font-size: calc(18 * var(--u-figma));
            font-weight: 600;
            text-align: left;
            vertical-align: middle;
            white-space: nowrap;
        }
        .schedule-table tr:last-child td { height: calc(78 * var(--u-figma)); }
        .schedule-table td:nth-child(1) .schedule-cell { margin-left: calc(29 * var(--u-figma)); max-width: calc(179 * var(--u-figma)); }
        .schedule-table td:nth-child(2) .schedule-cell { margin-left: calc(-30 * var(--u-figma)); max-width: calc(212 * var(--u-figma)); }
        .schedule-table td:nth-child(3) .schedule-cell { margin-left: calc(26 * var(--u-figma)); max-width: calc(180 * var(--u-figma)); }
        .schedule-table td:nth-child(4) .schedule-cell { margin-left: calc(-22 * var(--u-figma)); max-width: calc(174 * var(--u-figma)); }
        .schedule-status {
            width: calc(221 * var(--u-figma));
            height: calc(58 * var(--u-figma));
            min-height: 0;
            margin-left: calc(-71 * var(--u-figma));
            padding: 0;
            border-radius: calc(5 * var(--u-figma));
            font-size: calc(18 * var(--u-figma));
        }
    }
</style>

<div class="dashboard-admin-page">
    <div class="dash-header">
        <div class="icon-box"><img src="{{ asset('icons/figma/dashboard-header.svg') }}" alt="" aria-hidden="true"></div>
        <div>
            <h2>Dashboard Admin</h2>
            <p>Selamat datang, Admin...</p>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon"><img src="{{ asset('icons/figma/santri.svg') }}" alt="" aria-hidden="true"></div>
            <div class="stat-content"><h5>Total Santri</h5><h3>{{ $totalSantri }}</h3></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><img src="{{ asset('icons/figma/guru.svg') }}" alt="" aria-hidden="true"></div>
            <div class="stat-content"><h5>Total Guru</h5><h3>{{ $totalGuru }}</h3></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><img src="{{ asset('icons/figma/kelas.svg') }}" alt="" aria-hidden="true"></div>
            <div class="stat-content"><h5>Total Kelas</h5><h3>{{ $totalKelas }}</h3></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><img src="{{ asset('icons/figma/mapel.svg') }}" alt="" aria-hidden="true"></div>
            <div class="stat-content"><h5>Mata<br>pelajaran</h5><h3>{{ $totalMapel }}</h3></div>
        </div>
    </div>

    <div class="table-card">
        <div class="header-table">
            <h4>Jadwal Hari ini</h4>
            <a href="{{ url('/admin/jadwal') }}">Lihat Semua <img src="{{ asset('icons/figma/arrow-lihat-semua.svg') }}" alt="" aria-hidden="true"></a>
        </div>
        <div class="table-scroll">
            <table class="schedule-table">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Kelas</th>
                        <th>Mata Pelajaran</th>
                        <th>Guru</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($jadwalHariIni as $jadwal)
                        <tr>
                            @php
                                $mulai = \Carbon\Carbon::parse($jadwal->waktu_mulai);
                                $selesai = \Carbon\Carbon::parse($jadwal->waktu_selesai);
                                $sekarang = \Carbon\Carbon::now();
                                $statusJadwal = $sekarang->lt($mulai)
                                    ? ['Akan Datang', 'badge-akandatang']
                                    : ($sekarang->lte($selesai)
                                        ? ['Berlangsung', 'badge-berlangsung']
                                        : ['Selesai', 'badge-selesai']);
                            @endphp
                            <td><span class="schedule-cell">{{ $mulai->format('H.i') }} - {{ $selesai->format('H.i') }}</span></td>
                            <td><span class="schedule-cell">{{ $jadwal->kelas }}</span></td>
                            <td><span class="schedule-cell">{{ $jadwal->mata_pelajaran }}</span></td>
                            <td><span class="schedule-cell">{{ $jadwal->guru }}</span></td>
                            <td><span class="schedule-status {{ $statusJadwal[1] }}">{{ $statusJadwal[0] }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada jadwal untuk hari ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
