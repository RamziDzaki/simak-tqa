@extends('layouts.app')

@section('content')
<style>
    .dashboard-admin-page { color: #111; }

    .dash-header {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 24px;
    }
    .dash-header .icon-box {
        width: 68px;
        height: 68px;
        flex: 0 0 68px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background-color: #dcfce7;
        color: #111;
        font-size: 1.8rem;
    }
    .dash-header h2 {
        margin: 0;
        color: #111;
        font-size: clamp(26px, calc(.7vw + 20px), 34px);
        font-weight: 700;
        line-height: 1.2;
    }
    .dash-header p { margin: 2px 0 0; color: #111; font-size: 16px; font-weight: 600; }

    .dashboard-admin-page .stats-grid {
        --bs-gutter-x: 8px;
        --bs-gutter-y: 0;
        margin-bottom: 0 !important;
    }
    .stat-card {
        min-height: 123px;
        height: 123px;
        padding: 14px 8px;
        display: flex;
        align-items: center;
        gap: 8px;
        border-radius: 8px;
        background: #fff;
        box-shadow: 0 3px 4px rgba(0, 100, 60, .35);
    }
    .stat-icon {
        width: 67px;
        height: 67px;
        flex: 0 0 67px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background-color: #dcfce7;
        color: #005c4b;
        font-size: 1.8rem;
    }
    .stat-content { flex: 1; min-width: 0; text-align: center; }
    .stat-card h5 { margin: 0; color: #111; font-size: 15px; font-weight: 600; line-height: 1.35; }
    .stat-card h3 { margin: 4px 0 0; color: #111; font-size: 28px; font-weight: 700; line-height: 1.1; }

    .table-card {
        margin: 47px -6px 0;
        padding: 0;
        overflow: hidden;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 3px 5px rgba(0, 100, 60, .35);
    }
    .table-card .header-table {
        min-height: 64px;
        margin: 0;
        padding: 0 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .table-card h4 { margin: 0; font-size: 20px; font-weight: 700; }
    .table-card .header-table a { font-size: 14px; font-weight: 600 !important; }
    .dashboard-admin-page .table-responsive { overflow-x: auto; }
    .dashboard-admin-page .schedule-table {
        width: 100%;
        min-width: 700px;
        margin: 0;
        table-layout: fixed;
    }
    .schedule-table th {
        padding: 22px 10px;
        border: 0;
        background-color: #e7efea;
        color: #111;
        font-size: 15px;
        font-weight: 700;
        text-align: center;
        white-space: nowrap;
    }
    .schedule-table th:nth-child(1) { width: 20%; }
    .schedule-table th:nth-child(2) { width: 16%; }
    .schedule-table th:nth-child(3) { width: 22%; }
    .schedule-table th:nth-child(4) { width: 17%; }
    .schedule-table th:nth-child(5) { width: 25%; }
    .schedule-table td {
        height: 63px;
        padding: 10px;
        border-bottom: 1px solid #bcbcbc;
        color: #111;
        font-size: 14px;
        font-weight: 600;
        text-align: center;
        vertical-align: middle;
        white-space: nowrap;
    }
    .schedule-table tr:last-child td { border-bottom-color: #bcbcbc; }
    .schedule-status {
        width: 100%;
        min-height: 47px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 8px 10px;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 600;
    }
    .badge-berlangsung { background-color: #DCFCE7; color: #005C4B; }
    .badge-akandatang { background-color: #FEEDCF; color: #E98800; }
    .badge-selesai { background-color: #CED2CF; color: #777171; }

    @media (min-width: 768px) and (max-width: 991.98px) {
        .dashboard-admin-page .stats-grid > .col-md-3 { flex: 0 0 50%; max-width: 50%; }
        .table-card { margin-right: 0; margin-left: 0; }
    }

    @media (max-width: 767.98px) {
        .dash-header { gap: 12px; margin-bottom: 22px; }
        .dash-header .icon-box { width: 52px; height: 52px; flex-basis: 52px; font-size: 1.4rem; }
        .dash-header h2 { font-size: 1.4rem; }
        .dash-header p { font-size: .85rem; }
        .dashboard-admin-page .stats-grid { --bs-gutter-x: 12px; --bs-gutter-y: 12px; }
        .stat-card { height: 100px; min-height: 100px; padding: 12px; }
        .stat-icon { width: 54px; height: 54px; flex-basis: 54px; font-size: 1.4rem; }
        .stat-card h5 { font-size: .85rem; }
        .stat-card h3 { font-size: 1.5rem; }
        .table-card { margin: 24px 0 0; }
        .table-card .header-table { min-height: 56px; padding: 0 16px; }
        .table-card h4 { font-size: 1rem; }
        .table-card .header-table a { font-size: .8rem; }
        .schedule-table th { padding: 14px 8px; font-size: .8rem; }
        .schedule-table td { height: 56px; padding: 8px; font-size: .8rem; }
        .schedule-status { min-height: 40px; padding: 6px; font-size: .78rem; }
    }

    @media (min-width: 576px) and (max-width: 767.98px) {
        .dashboard-admin-page .stats-grid > .col-md-3 { flex: 0 0 50%; max-width: 50%; }
    }
</style>

<div class="dashboard-admin-page">
    <div class="dash-header">
        <div class="icon-box"><i class="fa-solid fa-border-all"></i></div>
        <div>
            <h2>Dashboard Admin</h2>
            <p>Selamat datang, {{ Auth::user()->name }}...</p>
        </div>
    </div>

<div class="row g-4 mb-4 stats-grid">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon"><i class="fa-solid fa-user-group"></i></div>
            <div class="stat-content"><h5>Total Santri</h5><h3>{{ $totalSantri }}</h3></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon"><i class="fa-solid fa-chalkboard-user"></i></div>
            <div class="stat-content"><h5>Total Guru</h5><h3>{{ $totalGuru }}</h3></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon"><i class="fa-solid fa-door-open"></i></div>
            <div class="stat-content"><h5>Total Kelas</h5><h3>{{ $totalKelas }}</h3></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon"><i class="fa-solid fa-server"></i></div>
            <div class="stat-content"><h5>Mata Pelajaran</h5><h3>{{ $totalMapel }}</h3></div>
        </div>
    </div>
</div>

<div class="table-card">
    <div class="header-table">
        <h4>Jadwal Hari ini</h4>
        <a href="{{ url('/admin/jadwal') }}" class="text-dark text-decoration-none" style="font-weight: 500;">Lihat Semua <i class="fa-solid fa-chevron-down ms-1"></i></a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover schedule-table">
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
                        <td>{{ $mulai->format('H.i') }} - {{ $selesai->format('H.i') }}</td>
                        <td>{{ $jadwal->kelas }}</td>
                        <td>{{ $jadwal->mata_pelajaran }}</td>
                        <td>{{ $jadwal->guru }}</td>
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