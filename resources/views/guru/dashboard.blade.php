@extends('layouts.guru')

@section('content')
<style>
    /* ==================== DASHBOARD GURU - Figma Desktop - 19 (107:71) ==================== */
    .dashboard-guru-page {
        color: #182433;
        --ink: #182433;
        --green: #0c6b53;
        --green-light: #e5f4f1;
        --card-shadow: 0 calc(4 * var(--u-figma)) calc(4 * var(--u-figma)) rgba(97, 181, 92, .5);
        --table-head-bg: #f1f7f5;
        --table-line: #e9edf0;
        --status-running-bg: #ecfff2;
        --status-running-fg: #0c6b53;
        --status-pending-bg: #fee2e2;
        --status-pending-fg: #ea4335;
        --status-finished-bg: #eef1f4;
        --status-finished-fg: #465362;
    }

    /* ---------- Page Header ---------- */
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
        background: var(--green-light);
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
        color: var(--ink);
        font-size: 1.4rem;
        font-weight: 700;
        line-height: 1.2;
    }
    .dash-header p {
        margin: 2px 0 0;
        color: var(--ink);
        font-size: .85rem;
        font-weight: 600;
    }

    /* ---------- Stat Cards Grid ---------- */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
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
        background-color: var(--green-light);
        color: var(--green);
    }
    .stat-icon img { display: block; max-height: 28px; width: auto; }
    .stat-icon::before {
        content: '';
        position: absolute;
        inset: 4px;
        border-radius: 50%;
        background: var(--green-light);
        z-index: -1;
    }
    .stat-content { flex: 1; min-width: 0; text-align: center; }
    .stat-card h5 { margin: 0; color: var(--ink); font-size: .85rem; font-weight: 600; line-height: 1.35; }
    .stat-card h3 { margin: 4px 0 0; color: var(--ink); font-size: 1.5rem; font-weight: 700; line-height: 1.1; }

    /* ---------- Table Card ---------- */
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
    .table-card h4 { margin: 0; color: var(--ink); font-size: 1rem; font-weight: 700; }
    .table-card .header-table .date {
        color: var(--ink);
        font-size: .85rem;
        font-weight: 600;
        white-space: nowrap;
    }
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
        background-color: var(--table-head-bg);
        color: var(--green);
        font-size: .8rem;
        font-weight: 700;
        text-align: center;
        white-space: nowrap;
    }
    .schedule-table td {
        height: 56px;
        padding: 8px;
        border: 0;
        border-bottom: 2px solid var(--table-line);
        color: var(--ink);
        font-size: .8rem;
        font-weight: 600;
        text-align: center;
        vertical-align: middle;
        white-space: nowrap;
    }
    .schedule-cell { display: inline-block; overflow: hidden; text-overflow: ellipsis; vertical-align: middle; }
    .room-cell { display: flex; flex-direction: column; align-items: center; gap: 2px; }
    .room-cell .room-name { font-weight: 600; }
    .room-cell .room-detail { font-size: .7rem; color: #666; font-style: italic; }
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
    .badge-running { background-color: var(--status-running-bg); color: var(--status-running-fg); }
    .badge-pending { background-color: var(--status-pending-bg); color: var(--status-pending-fg); }
    .badge-finished { background-color: var(--status-finished-bg); color: var(--status-finished-fg); }

    /* ==================== Figma 1440px Scale (Desktop) ==================== */
    @media (min-width: 992px) {
        /* Header: icon 99x99 at x=388, text 487 wide at x=497 */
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
            margin-top: calc(8 * var(--u-figma));
            font-size: calc(20 * var(--u-figma));
            line-height: 1.2;
        }

        /* 3 stat cards: 313x151, gap 20, start x=398 (content at 415 -> margin -17) */
        .stats-grid {
            grid-template-columns: repeat(3, calc(313 * var(--u-figma)));
            gap: calc(20 * var(--u-figma));
            margin: 0 0 0 calc(-17 * var(--u-figma));
        }
        .stat-card {
            display: flex;
            flex-direction: row;
            height: calc(151 * var(--u-figma));
            min-height: calc(151 * var(--u-figma));
            padding: 0;
            border-radius: calc(10 * var(--u-figma));
            background: #FFFFFF;
            box-shadow: var(--card-shadow);
        }
        .stat-icon {
            position: relative;
            top: auto;
            left: auto;
            width: calc(99 * var(--u-figma));
            height: calc(99 * var(--u-figma));
            flex: 0 0 calc(99 * var(--u-figma));
            margin: calc(26 * var(--u-figma)) 0 calc(26 * var(--u-figma)) calc(7 * var(--u-figma));
            background-color: transparent;
            color: var(--green);
        }
        .stat-icon::before {
            content: '';
            position: absolute;
            inset: calc(8.25 * var(--u-figma));
            border-radius: 50%;
            background-color: var(--green-light);
        }
        .stat-icon img { max-height: calc(55 * var(--u-figma)); }
        
        /* Content area: flex column, centered vertically, with right padding */
        .stat-content {
            position: static;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: flex-start;
            gap: calc(6 * var(--u-figma));
            padding-right: calc(24 * var(--u-figma));
            min-width: 0;
            text-align: left;
        }
        .stat-card h5 {
            position: static;
            top: auto;
            left: auto;
            width: auto;
            margin: 0;
            font-size: calc(18 * var(--u-figma));
            font-weight: 600;
            line-height: 1.3;
            white-space: nowrap;
        }
        .stat-card h3 {
            position: static;
            top: auto;
            left: auto;
            margin: 0;
            font-size: calc(32 * var(--u-figma));
            font-weight: 700;
            line-height: 1;
        }

        /* Card 3: two-line title */
        .stats-grid .stat-card:nth-child(3) .stat-content {
            align-items: flex-start;
        }
        .stats-grid .stat-card:nth-child(3) h5 {
            white-space: normal;
            line-height: 1.3;
        }

        /* Table card: 1011x501 at x=389 (content at 415 -> margin -26) */
        .table-card {
            width: calc(1011 * var(--u-figma));
            margin: calc(60 * var(--u-figma)) 0 0 calc(-26 * var(--u-figma));
            padding: 0 0 calc(26 * var(--u-figma));
            border-radius: calc(10 * var(--u-figma));
            background: #FFFFFF;
            box-shadow: var(--card-shadow);
        }
        .table-card .header-table {
            position: static;
            display: flex;
            height: calc(79 * var(--u-figma));
            min-height: 0;
            padding: 0 calc(24 * var(--u-figma)) 0 calc(29 * var(--u-figma));
            align-items: center;
            justify-content: space-between;
        }
        .table-card h4 {
            position: static;
            top: auto;
            left: auto;
            font-size: calc(25 * var(--u-figma));
            font-weight: 700;
            line-height: normal;
            white-space: nowrap;
            min-width: 0;
        }
        .table-card .header-table .date {
            position: static;
            top: auto;
            right: auto;
            width: auto;
            text-align: right;
            font-size: calc(20 * var(--u-figma));
            font-weight: 600;
            line-height: normal;
            white-space: nowrap;
            flex-shrink: 0;
            margin-left: calc(24 * var(--u-figma));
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
            border-top: calc(2 * var(--u-figma)) solid var(--table-line);
            background-color: var(--table-head-bg);
            color: var(--green);
            font-size: calc(19 * var(--u-figma));
            font-weight: 700;
            text-align: left;
            vertical-align: middle;
            white-space: nowrap;
        }
        /* Figma-derived column widths (sum=1011): No=84, Waktu=119, Kelas=164, Ruangan=174, Mapel=194, Status=278 */
        .schedule-table th:nth-child(1) { width: calc(84 * var(--u-figma)); padding-left: calc(12 * var(--u-figma)); }
        .schedule-table th:nth-child(2) { width: calc(119 * var(--u-figma)); }
        .schedule-table th:nth-child(3) { width: calc(164 * var(--u-figma)); }
        .schedule-table th:nth-child(4) { width: calc(174 * var(--u-figma)); }
        .schedule-table th:nth-child(5) { width: calc(194 * var(--u-figma)); }
        .schedule-table th:nth-child(6) { width: calc(278 * var(--u-figma)); }
        .schedule-table td {
            box-sizing: border-box;
            height: calc(66 * var(--u-figma));
            padding: 0;
            border: 0;
            border-bottom: calc(2 * var(--u-figma)) solid var(--table-line);
            font-size: calc(16 * var(--u-figma));
            font-weight: 600;
            text-align: left;
            vertical-align: middle;
            white-space: nowrap;
        }
        .schedule-table tr:last-child td { height: calc(66 * var(--u-figma)); }
        .schedule-table td:nth-child(1) .schedule-cell { margin-left: calc(4 * var(--u-figma)); max-width: calc(80 * var(--u-figma)); text-align: center; }
        .schedule-table td:nth-child(2) .schedule-cell { margin-left: calc(4 * var(--u-figma)); max-width: calc(110 * var(--u-figma)); }
        .schedule-table td:nth-child(3) .schedule-cell { margin-left: calc(4 * var(--u-figma)); max-width: calc(156 * var(--u-figma)); }
        .schedule-table td:nth-child(4) .room-cell { margin-left: calc(4 * var(--u-figma)); max-width: calc(166 * var(--u-figma)); }
        .schedule-table td:nth-child(5) .schedule-cell { margin-left: calc(4 * var(--u-figma)); max-width: calc(186 * var(--u-figma)); }
        .schedule-table td:nth-child(6) .schedule-status {
            width: calc(221 * var(--u-figma));
            height: calc(58 * var(--u-figma));
            min-height: 0;
            margin-left: calc(28 * var(--u-figma));
            padding: 0;
            border-radius: calc(5 * var(--u-figma));
            font-size: calc(18 * var(--u-figma));
        }
    }

    /* Empty state */
    .empty-schedule { padding: 24px; color: #666; text-align: center !important; }
</style>

<div class="dashboard-guru-page">
    <!-- Header -->
    <div class="dash-header">
        <div class="icon-box">
            <img src="{{ asset('icons/figma/dashboard-header.svg') }}" alt="" aria-hidden="true">
        </div>
        <div>
            <h2>Dashboard Guru</h2>
            <p>Selamat datang, Guru...</p>
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="stats-grid">
        <!-- Card 1: Jadwal Hari Ini -->
        <div class="stat-card">
            <div class="stat-icon">
                <img src="{{ asset('icons/figma/calendar-clock.svg') }}" alt="" aria-hidden="true" style="width: 100%; height: 100%;">
            </div>
            <div class="stat-content">
                <h5>Jadwal Hari ini</h5>
                <h3>{{ $jadwalHariIni->count() }}</h3>
            </div>
        </div>

        <!-- Card 2: Total Mata Pelajaran -->
        <div class="stat-card">
            <div class="stat-icon">
                <img src="{{ asset('icons/figma/mata-pelajaran.svg') }}" alt="" aria-hidden="true" style="width: 100%; height: 100%;">
            </div>
            <div class="stat-content">
                <h5>Total Mata Pelajaran</h5>
                <h3>{{ $totalMapel }}</h3>
            </div>
        </div>

        <!-- Card 3: Jadwal yang sudah selesai -->
        <div class="stat-card">
            <div class="stat-icon">
                <img src="{{ asset('icons/figma/calendar-check.svg') }}" alt="" aria-hidden="true" style="width: 100%; height: 100%;">
            </div>
            <div class="stat-content">
                <h5>Jadwal yang sudah<br>selesai</h5>
                <h3>{{ $jadwalSelesai }}</h3>
            </div>
        </div>
    </div>

    <!-- Table Card -->
    <div class="table-card">
        <div class="header-table">
            <h4>Jadwal Hari ini</h4>
            <span class="date">{{ $hariIni }}, {{ \Carbon\Carbon::now()->locale('id')->isoFormat('D MMMM Y') }}</span>
        </div>
        <div class="table-scroll">
            <table class="schedule-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Waktu</th>
                        <th>Kelas</th>
                        <th>Ruangan</th>
                        <th>Mata Pelajaran</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jadwalHariIni as $index => $j)
                        @php
                            $mulai = \Carbon\Carbon::parse($j->waktu_mulai);
                            $selesai = \Carbon\Carbon::parse($j->waktu_selesai);
                            $sekarang = \Carbon\Carbon::now();
                            $statusJadwal = $sekarang->lt($mulai)
                                ? ['Belum', 'badge-pending']
                                : ($sekarang->lte($selesai)
                                    ? ['Berlangsung', 'badge-running']
                                    : ['Selesai', 'badge-finished']);
                            $roomParts = explode(' - ', (string) ($j->ruangan ?? 'R1 - Dalam Masjid'), 2);
                        @endphp
                        <tr>
                            <td><span class="schedule-cell">{{ $index + 1 }}</span></td>
                            <td><span class="schedule-cell">{{ $mulai->format('H.i') }} - {{ $selesai->format('H.i') }}</span></td>
                            <td><span class="schedule-cell">{{ mb_strtoupper($j->kelas) }}</span></td>
                            <td>
                                <div class="room-cell">
                                    <span class="room-name">{{ $roomParts[0] }}</span>
                                    @if (isset($roomParts[1]))
                                        <span class="room-detail">({{ $roomParts[1] }})</span>
                                    @endif
                                </div>
                            </td>
                            <td><span class="schedule-cell">{{ $j->mata_pelajaran }}</span></td>
                            <td><span class="schedule-status {{ $statusJadwal[1] }}">{{ $statusJadwal[0] }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-schedule">Tidak ada jadwal mengajar hari ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection