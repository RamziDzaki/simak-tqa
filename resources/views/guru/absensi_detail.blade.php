@extends('layouts.guru')

@section('content')
<style>
    @media (min-width: 1024px) {
        .content-area {
            padding: calc(28 * var(--u-figma)) calc(57 * var(--u-figma)) calc(30 * var(--u-figma));
        }
    }

    .absensi-detail-page {
        color: #182433;
    }

    /* ==================== KARTU INFO KELAS (ATAS) ==================== */
    .pertemuan-header-card {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto;
        align-items: stretch;
        gap: calc(24 * var(--u-figma));
        min-height: calc(268 * var(--u-figma));
        margin-bottom: calc(24 * var(--u-figma));
        padding: calc(28 * var(--u-figma)) calc(36 * var(--u-figma)) calc(28 * var(--u-figma)) calc(148 * var(--u-figma));
        border: 1px solid #d5efdc;
        border-radius: calc(24 * var(--u-figma));
        background: #ffffff;
        box-shadow: 0 calc(4 * var(--u-figma)) calc(6 * var(--u-figma)) rgba(0, 92, 75, 0.25);
    }

    .pertemuan-info {
        min-width: 0;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .pertemuan-info h1 {
        margin: 0 0 calc(10 * var(--u-figma));
        color: #182433;
        font-size: calc(28 * var(--u-figma));
        font-weight: 700;
        line-height: 1.25;
    }

    .pertemuan-info-list {
        display: grid;
        gap: calc(6 * var(--u-figma));
    }

    .pertemuan-info-list p {
        display: flex;
        align-items: center;
        gap: calc(18 * var(--u-figma));
        margin: 0;
        color: #182433;
        font-size: calc(20 * var(--u-figma));
        font-weight: 600;
        line-height: 1.45;
    }

    .pertemuan-info-icon {
        display: inline-flex;
        width: calc(22 * var(--u-figma));
        height: calc(22 * var(--u-figma));
        flex: 0 0 calc(22 * var(--u-figma));
        align-items: center;
        justify-content: center;
        color: #111111;
    }

    .pertemuan-info-icon svg {
        width: 100%;
        height: 100%;
        display: block;
    }

    .pertemuan-header-actions {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        justify-content: space-between;
        padding: calc(4 * var(--u-figma)) 0 calc(24 * var(--u-figma));
    }

    .header-action-block {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
    }

    .meeting-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 999px;
        font-weight: 600;
        line-height: 1.2;
        white-space: nowrap;
    }

    .header-status {
        min-height: calc(30 * var(--u-figma));
        padding: calc(5 * var(--u-figma)) calc(18 * var(--u-figma));
        font-size: calc(13 * var(--u-figma));
    }

    .header-status::before {
        width: calc(7 * var(--u-figma));
        height: calc(7 * var(--u-figma));
        margin-right: calc(9 * var(--u-figma));
        border-radius: 50%;
        background: currentColor;
        content: "";
    }

    .header-status.status-running {
        background: #E6EEFF;
        color: #1D4ED8;
    }

    .header-status.status-finished {
        background: #FEE2E2;
        color: #DC2626;
    }

    .header-status.status-pending {
        background: #E5E7EB;
        color: #6B7280;
    }

    .btn-absensi {
        display: inline-flex;
        min-width: calc(308 * var(--u-figma));
        min-height: calc(64 * var(--u-figma));
        align-items: center;
        justify-content: center;
        gap: calc(14 * var(--u-figma));
        padding: calc(12 * var(--u-figma)) calc(24 * var(--u-figma));
        border: 0;
        border-radius: calc(12 * var(--u-figma));
        background: #0c6b53;
        box-shadow: 0 calc(4 * var(--u-figma)) calc(6 * var(--u-figma)) rgba(0, 0, 0, 0.25);
        color: #ffffff;
        font-size: calc(20 * var(--u-figma));
        font-weight: 700;
        line-height: 1.2;
        text-decoration: none;
        white-space: nowrap;
        cursor: pointer;
        transition: background-color .18s ease, transform .15s ease;
    }

    .btn-absensi:hover {
        background: #095642;
        color: #ffffff;
    }

    .btn-absensi:active {
        transform: translateY(1px);
    }

    .btn-absensi-icon {
        display: inline-flex;
        width: calc(28 * var(--u-figma));
        height: calc(28 * var(--u-figma));
        flex: 0 0 calc(28 * var(--u-figma));
        align-items: center;
        justify-content: center;
    }

    .btn-absensi-icon svg {
        width: 100%;
        height: 100%;
        display: block;
    }

    .btn-absensi.disabled {
        background: #cbd5e1;
        box-shadow: none;
        color: #64748b;
        cursor: not-allowed;
    }

    .btn-absensi.disabled:hover {
        background: #cbd5e1;
        color: #64748b;
        transform: none;
    }

    .keterangan-absensi {
        margin-top: calc(8 * var(--u-figma));
        color: #64748b;
        font-size: calc(12 * var(--u-figma));
        text-align: right;
    }

    /* ==================== KARTU TABEL PERTEMUAN (BAWAH) ==================== */
    .pertemuan-table-card {
        overflow: hidden;
        border: 1px solid #d5efdc;
        border-radius: calc(10 * var(--u-figma));
        background: #ffffff;
        box-shadow: 0 calc(4 * var(--u-figma)) calc(6 * var(--u-figma)) rgba(0, 92, 75, 0.25);
    }

    .pertemuan-table-wrap {
        overflow-x: auto;
    }

    .pertemuan-table {
        width: 100%;
        min-width: calc(640 * var(--u-figma));
        margin: 0;
        border-collapse: collapse;
    }

    .pertemuan-table > :not(caption) > * > * {
        background-color: transparent;
        box-shadow: none;
    }

    .pertemuan-table thead th {
        padding: calc(22 * var(--u-figma)) calc(14 * var(--u-figma)) calc(18 * var(--u-figma));
        border: 0;
        border-bottom: 1px solid #eceff2;
        background: #ffffff;
        color: #0c6b53;
        font-size: calc(20 * var(--u-figma));
        font-weight: 700;
        text-align: center;
        white-space: nowrap;
    }

    .pertemuan-table tbody td {
        padding: calc(11 * var(--u-figma)) calc(14 * var(--u-figma));
        border: 0;
        border-top: 1px solid #eceff2;
        color: #182433;
        font-size: calc(16 * var(--u-figma));
        font-weight: 600;
        text-align: center;
        vertical-align: middle;
    }

    .pertemuan-table tbody tr:first-child td {
        border-top: 0;
    }

    .pertemuan-table .meeting-status {
        width: calc(152 * var(--u-figma));
        min-height: calc(36 * var(--u-figma));
        padding: calc(6 * var(--u-figma)) calc(16 * var(--u-figma));
        font-size: calc(15 * var(--u-figma));
        font-weight: 600;
    }

    .pertemuan-table .status-running {
        background: #E2F6E9;
        color: #16803C;
    }

    .pertemuan-table .status-finished {
        background: #FDE2E1;
        color: #DC2626;
    }

    .pertemuan-table .status-pending {
        background: #E5E7EB;
        color: #6B7280;
    }

    .pertemuan-row-actions {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: calc(14 * var(--u-figma));
    }

    .pertemuan-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: opacity .15s ease, transform .15s ease;
    }

    .pertemuan-action:hover {
        opacity: .85;
    }

    .pertemuan-action-view {
        width: calc(40 * var(--u-figma));
        height: calc(36 * var(--u-figma));
        color: #050505;
    }

    .pertemuan-action-view svg {
        width: calc(36 * var(--u-figma));
        height: calc(24 * var(--u-figma));
        display: block;
    }

    .pertemuan-action-edit {
        width: calc(48 * var(--u-figma));
        height: calc(40 * var(--u-figma));
        border-radius: calc(6 * var(--u-figma));
        background: #FEF3C7;
        color: #EAB308;
    }

    .pertemuan-action-edit:hover {
        background: #FDE68A;
        color: #D97706;
        opacity: 1;
    }

    .pertemuan-action-edit svg {
        width: calc(22 * var(--u-figma));
        height: calc(22 * var(--u-figma));
        display: block;
    }

    .pertemuan-action-start {
        width: calc(38 * var(--u-figma));
        height: calc(38 * var(--u-figma));
        border: 0;
        border-radius: 50%;
        background: #0c6b53;
        color: #ffffff;
        cursor: pointer;
    }

    .pertemuan-action-start:hover {
        background: #095642;
        color: #ffffff;
        opacity: 1;
    }

    .today-meeting-row > td {
        background-color: #F4FBF7 !important;
    }

    .today-meeting-row .today-meeting-label {
        color: #0c6b53;
        font-weight: 700;
    }

    .empty-meetings {
        padding: calc(24 * var(--u-figma)) !important;
        color: #6b7280 !important;
    }

    /* ==================== PAGINATION ==================== */
    .pagination-row {
        display: flex;
        justify-content: center;
        padding: calc(14 * var(--u-figma)) calc(12 * var(--u-figma)) calc(20 * var(--u-figma));
        border-top: 1px solid #eceff2;
    }

    .pagination-controls {
        display: flex;
        align-items: center;
        gap: calc(8 * var(--u-figma));
    }

    .pagination-controls button,
    .pagination-controls .pagination-ellipsis {
        display: inline-flex;
        min-width: calc(34 * var(--u-figma));
        height: calc(34 * var(--u-figma));
        align-items: center;
        justify-content: center;
        padding: 0 calc(8 * var(--u-figma));
        border: 1px solid #374151;
        border-radius: calc(4 * var(--u-figma));
        background: #ffffff;
        color: #182433;
        font-size: calc(15 * var(--u-figma));
        font-weight: 500;
        line-height: 1;
    }

    .pagination-controls button {
        cursor: pointer;
    }

    .pagination-controls button:hover:not(:disabled) {
        background: #f3f4f6;
    }

    .pagination-controls button[aria-current="page"] {
        border-color: #111111;
        color: #111111;
        font-weight: 700;
    }

    .pagination-controls button:disabled {
        border-color: #9ca3af;
        color: #9ca3af;
        cursor: default;
    }

    .pertemuan-table tbody tr[hidden] {
        display: none !important;
    }

    /* ==================== RESPONSIVE ==================== */
    @media (max-width: 1023.98px) {
        .pertemuan-header-card {
            padding: 20px 22px;
            min-height: 0;
            border-radius: 18px;
            gap: 16px;
        }
        .pertemuan-info h1 { font-size: 20px; margin-bottom: 8px; }
        .pertemuan-info-list { gap: 4px; }
        .pertemuan-info-list p { font-size: 14px; gap: 10px; }
        .pertemuan-info-icon { width: 16px; height: 16px; flex-basis: 16px; }
        .header-status { min-height: 24px; padding: 4px 12px; font-size: 11px; }
        .header-status::before { width: 6px; height: 6px; margin-right: 6px; }
        .btn-absensi {
            min-width: 200px;
            min-height: 46px;
            padding: 10px 16px;
            border-radius: 10px;
            font-size: 14px;
            gap: 8px;
        }
        .btn-absensi-icon { width: 20px; height: 20px; flex-basis: 20px; }
        .pertemuan-table-card { border-radius: 8px; }
        .pertemuan-table thead th { padding: 14px 10px; font-size: 14px; }
        .pertemuan-table tbody td { padding: 10px; font-size: 13px; }
        .pertemuan-table .meeting-status { width: 116px; min-height: 28px; font-size: 12px; }
        .pertemuan-action-view { width: 28px; height: 24px; }
        .pertemuan-action-view svg { width: 26px; height: 18px; }
        .pertemuan-action-edit { width: 34px; height: 28px; border-radius: 5px; }
        .pertemuan-action-edit svg { width: 16px; height: 16px; }
        .pagination-row { padding: 12px; }
        .pagination-controls { gap: 6px; }
        .pagination-controls button,
        .pagination-controls .pagination-ellipsis {
            min-width: 28px;
            height: 28px;
            font-size: 12px;
            border-radius: 4px;
        }
    }

    @media (max-width: 650px) {
        .pertemuan-header-card {
            grid-template-columns: 1fr;
            padding: 18px 16px;
        }
        .pertemuan-header-actions {
            align-items: flex-start;
            gap: 12px;
            padding: 4px 0 0;
        }
        .header-action-block {
            align-items: flex-start;
            width: 100%;
        }
        .btn-absensi {
            width: 100%;
            min-width: 0;
        }
        .keterangan-absensi {
            text-align: left;
            font-size: 11px;
        }
    }
</style>

<div class="absensi-detail-page">
    @php
        $roomParts = explode(' - ', (string) ($jadwal->ruangan ?? ''), 2);
        $jumlahPertemuan = $pertemuans->count();
        $pertemuanHariIni = $pertemuans->first(
            fn ($pertemuan) => \Carbon\Carbon::parse($pertemuan->tanggal)->isToday()
        );

        $nomorPertemuan = $pertemuanHariIni?->pertemuan_ke;

        if (! $nomorPertemuan && $bisaMulaiHariIni) {
            $nomorPertemuan = ($pertemuans->last()?->pertemuan_ke ?? 0) + 1;
        }

        $nomorPertemuan ??= $pertemuans->last()?->pertemuan_ke ?? 0;
        $totalPertemuan = $jumlahPertemuan + ($bisaMulaiHariIni ? 1 : 0);
        $pertemuanLain = $pertemuanHariIni
            ? $pertemuans->reject(fn ($pertemuan) => $pertemuan->id === $pertemuanHariIni->id)->values()
            : $pertemuans;

        $statusClass = match ($jadwal->status) {
            'Sedang Berlangsung' => 'status-running',
            'Selesai' => 'status-finished',
            default => 'status-pending',
        };
    @endphp

    <div class="pertemuan-header-card">
        <div class="pertemuan-info">
            <h1>{{ $jadwal->kelas }}</h1>
            <div class="pertemuan-info-list">
                <p>
                    <span class="pertemuan-info-icon">
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M4 5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V5Zm3 2v2h2V7H7Zm4 0v2h6V7h-6Zm-4 4v2h2v-2H7Zm4 0v2h6v-2h-6Zm-4 4v2h2v-2H7Zm4 0v2h6v-2h-6Z"/>
                        </svg>
                    </span>
                    <span>{{ $jadwal->mata_pelajaran }}</span>
                </p>
                <p>
                    <span class="pertemuan-info-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="4" width="18" height="17" rx="2.5"/>
                            <path d="M8 2.5v3M16 2.5v3M3 9h18"/>
                            <circle cx="8" cy="13" r="0.9" fill="currentColor" stroke="none"/>
                            <circle cx="12" cy="13" r="0.9" fill="currentColor" stroke="none"/>
                            <circle cx="16" cy="13" r="0.9" fill="currentColor" stroke="none"/>
                            <circle cx="8" cy="17" r="0.9" fill="currentColor" stroke="none"/>
                            <circle cx="12" cy="17" r="0.9" fill="currentColor" stroke="none"/>
                        </svg>
                    </span>
                    <span>{{ \Carbon\Carbon::parse($jadwal->waktu_mulai)->format('H.i') }} - {{ \Carbon\Carbon::parse($jadwal->waktu_selesai)->format('H.i') }}</span>
                </p>
                <p>
                    <span class="pertemuan-info-icon">
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <circle cx="12" cy="7.5" r="4"/>
                            <path d="M4.5 20.5c0-3.6 3.35-6 7.5-6s7.5 2.4 7.5 6v.5h-15v-.5Z"/>
                        </svg>
                    </span>
                    <span>{{ $jadwal->guru }}</span>
                </p>
                <p>
                    <span class="pertemuan-info-icon">
                        <svg viewBox="0 0 28 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="6.5" cy="7.5" r="2.6"/>
                            <path d="M2 18.5c0-2.6 2-4.5 4.5-4.5s4.5 1.9 4.5 4.5"/>
                            <circle cx="21.5" cy="7.5" r="2.6"/>
                            <path d="M17 18.5c0-2.6 2-4.5 4.5-4.5s4.5 1.9 4.5 4.5"/>
                            <path d="M10.8 9.2 14 13l3.2-3.8"/>
                        </svg>
                    </span>
                    <span>Pertemuan {{ $nomorPertemuan }}/{{ $totalPertemuan }}</span>
                </p>
                <p>
                    <span class="pertemuan-info-icon">
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M4 20h16v1.5H4V20Zm2-1V4a1 1 0 0 1 1-1h6v16H6Zm8.5 0V3H17a1 1 0 0 1 1 1v15h-3.5Zm-3.8-7.5a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z"/>
                        </svg>
                    </span>
                    <span>{{ $roomParts[0] ?: 'R1 (Dalam Masjid)' }}@if (isset($roomParts[1]) && $roomParts[1] !== '') ({{ $roomParts[1] }})@endif</span>
                </p>
            </div>
        </div>

        <div class="pertemuan-header-actions">
            <span class="meeting-status header-status {{ $statusClass }}">{{ $jadwal->status }}</span>
            <div class="header-action-block">
                @if ($sudah_absen)
                    <button class="btn-absensi disabled" disabled data-absensi-guru="sudah">
                        <i class="fa-solid fa-circle-check"></i> Sudah Absen
                    </button>
                @elseif ($jadwal->status === 'Sedang Berlangsung')
                    <form action="{{ url('/guru/absensi/'.$jadwal->id.'/absen') }}" method="POST" onsubmit="return confirm('Yakin ingin absen untuk jadwal ini?')">
                        @csrf
                        <button type="submit" class="btn-absensi" data-absensi-guru="aktif">
                            <span class="btn-absensi-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="4" y="3" width="16" height="18" rx="2.5"/>
                                    <path d="m7.5 8 1.2 1.2 2-2.2M12.5 8.5h4"/>
                                    <path d="m7.5 12.2 1.2 1.2 2-2.2M12.5 12.7h4"/>
                                    <path d="m7.5 16.4 1.2 1.2 2-2.2M12.5 16.9h4"/>
                                </svg>
                            </span>
                            Lakukan Absensi
                        </button>
                    </form>
                @else
                    <button class="btn-absensi disabled" disabled data-absensi-guru="kosong">
                        <i class="fa-solid fa-clock"></i> Belum Waktunya
                    </button>
                @endif
                @if ($bisaMulaiHariIni)
                    <div class="keterangan-absensi">Belum ada pertemuan untuk hari ini.</div>
                @endif
            </div>
        </div>
    </div>

    <div class="pertemuan-table-card">
        <div class="pertemuan-table-wrap">
            <table class="table pertemuan-table" id="absensiDetailTable">
                <thead>
                    <tr>
                        <th>Pertemuan</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($pertemuanHariIni)
                        @php
                            $statusHariIniClass = match ($pertemuanHariIni->status) {
                                'Hadir', 'Sedang Berlangsung' => 'status-running',
                                'Tidak Hadir', 'Selesai' => 'status-finished',
                                default => 'status-pending',
                            };
                        @endphp
                        <tr class="today-meeting-row">
                            <td class="today-meeting-label">{{ $pertemuanHariIni->pertemuan_ke }}</td>
                            <td class="today-meeting-label">{{ \Carbon\Carbon::parse($pertemuanHariIni->tanggal)->locale('id')->isoFormat('D MMM YYYY') }}</td>
                            <td class="today-meeting-label">{{ \Carbon\Carbon::parse($jadwal->waktu_mulai)->format('H.i') }} - {{ \Carbon\Carbon::parse($jadwal->waktu_selesai)->format('H.i') }}</td>
                            <td><span class="meeting-status {{ $statusHariIniClass }}">{{ $pertemuanHariIni->status }}</span></td>
                            <td>
                                <div class="pertemuan-row-actions">
                                    <a href="{{ url('/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuanHariIni->id) }}" class="pertemuan-action pertemuan-action-view" aria-label="Lihat absensi pertemuan {{ $pertemuanHariIni->pertemuan_ke }}">
                                        <svg viewBox="0 0 32 22" fill="none" aria-hidden="true">
                                            <path d="M16 1C8.8 1 2.7 5.4.5 11c2.2 5.6 8.3 10 15.5 10s13.3-4.4 15.5-10C29.3 5.4 23.2 1 16 1Zm0 15.5a5.5 5.5 0 1 1 0-11 5.5 5.5 0 0 1 0 11Z" fill="#050505"/>
                                            <circle cx="16" cy="11" r="2.7" fill="#050505"/>
                                        </svg>
                                    </a>
                                    <a href="{{ url('/guru/jadwal/'.$jadwal->id.'/pertemuan/'.$pertemuanHariIni->id.'/subbab/edit') }}" class="pertemuan-action pertemuan-action-edit" aria-label="Edit sub materi pertemuan {{ $pertemuanHariIni->pertemuan_ke }}">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M12 20h9"/>
                                            <path d="M16.5 3.5a2.12 2.12 0 1 1 3 3L7 19l-4 1 1-4 12.5-12.5Z"/>
                                        </svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @elseif ($bisaMulaiHariIni)
                        <tr class="today-meeting-row">
                            <td class="today-meeting-label">{{ $nomorPertemuan }}</td>
                            <td class="today-meeting-label">{{ \Carbon\Carbon::now()->locale('id')->isoFormat('D MMM YYYY') }}</td>
                            <td class="today-meeting-label">{{ \Carbon\Carbon::parse($jadwal->waktu_mulai)->format('H.i') }} - {{ \Carbon\Carbon::parse($jadwal->waktu_selesai)->format('H.i') }}</td>
                            <td><span class="meeting-status status-running">{{ $jadwal->status }}</span></td>
                            <td>
                                <div class="pertemuan-row-actions">
                                    <form method="POST" action="{{ route('guru.pertemuan.mulai', $jadwal->id) }}" data-mulai-pertemuan="aktif">
                                        @csrf
                                        <button type="submit" class="pertemuan-action pertemuan-action-start" aria-label="Mulai pertemuan hari ini" title="Mulai pertemuan hari ini">
                                            <i class="fa-solid fa-play"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endif
                    @foreach ($pertemuanLain as $p)
                        @php
                            $statusPertemuanClass = match ($p->status) {
                                'Hadir', 'Sedang Berlangsung' => 'status-running',
                                'Tidak Hadir', 'Selesai' => 'status-finished',
                                default => 'status-pending',
                            };
                        @endphp
                        <tr data-absensi-row>
                            <td>{{ $p->pertemuan_ke }}</td>
                            <td>{{ \Carbon\Carbon::parse($p->tanggal)->isoFormat('D MMM YYYY') }}</td>
                            <td>{{ \Carbon\Carbon::parse($jadwal->waktu_mulai)->format('H.i') }} - {{ \Carbon\Carbon::parse($jadwal->waktu_selesai)->format('H.i') }}</td>
                            <td>
                                <span class="meeting-status {{ $statusPertemuanClass }}">{{ $p->status }}</span>
                            </td>
                            <td>
                                <div class="pertemuan-row-actions">
                                    <a href="{{ url('/guru/jadwal/'.$jadwal->id.'/absensi/'.$p->id) }}" class="pertemuan-action pertemuan-action-view" aria-label="Lihat absensi pertemuan {{ $p->pertemuan_ke }}">
                                        <svg viewBox="0 0 32 22" fill="none" aria-hidden="true">
                                            <path d="M16 1C8.8 1 2.7 5.4.5 11c2.2 5.6 8.3 10 15.5 10s13.3-4.4 15.5-10C29.3 5.4 23.2 1 16 1Zm0 15.5a5.5 5.5 0 1 1 0-11 5.5 5.5 0 0 1 0 11Z" fill="#050505"/>
                                            <circle cx="16" cy="11" r="2.7" fill="#050505"/>
                                        </svg>
                                    </a>
                                    <a href="{{ url('/guru/jadwal/'.$jadwal->id.'/pertemuan/'.$p->id.'/subbab/edit') }}" class="pertemuan-action pertemuan-action-edit" aria-label="Edit sub materi pertemuan {{ $p->pertemuan_ke }}">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M12 20h9"/>
                                            <path d="M16.5 3.5a2.12 2.12 0 1 1 3 3L7 19l-4 1 1-4 12.5-12.5Z"/>
                                        </svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    @if ($pertemuans->isEmpty() && ! $bisaMulaiHariIni)
                        <tr><td colspan="5" class="empty-meetings">Belum ada pertemuan. Silakan Generate Jadwal di admin.</td></tr>
                    @endif
                </tbody>
            </table>
        </div>
        @if ($pertemuanLain->isNotEmpty())
            <nav class="pagination-row" aria-label="Pagination pertemuan">
                <div class="pagination-controls" id="absensiDetailPagination"></div>
            </nav>
        @endif
    </div>
</div>

@push('scripts')
<script>
    (() => {
        const table = document.getElementById('absensiDetailTable');
        const pagination = document.getElementById('absensiDetailPagination');
        if (!pagination) return;

        const rows = Array.from(table.querySelectorAll('[data-absensi-row]'));
        const pageSize = 6;
        let currentPage = 1;

        const addPageButton = (label, page, options = {}) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.textContent = label;
            button.disabled = Boolean(options.disabled);
            if (options.current) button.setAttribute('aria-current', 'page');
            button.addEventListener('click', () => {
                currentPage = page;
                renderPagination();
            });
            pagination.appendChild(button);
        };

        const renderPagination = () => {
            const pageCount = Math.max(1, Math.ceil(rows.length / pageSize));
            currentPage = Math.min(currentPage, pageCount);
            const firstRow = (currentPage - 1) * pageSize;
            rows.forEach((row, index) => {
                row.hidden = index < firstRow || index >= firstRow + pageSize;
            });
            pagination.replaceChildren();
            addPageButton('‹', currentPage - 1, { disabled: currentPage === 1 });
            const pages = pageCount <= 5
                ? Array.from({ length: pageCount }, (_, index) => index + 1)
                : [...new Set([1, currentPage, currentPage + 1, currentPage + 2, pageCount])].filter((page) => page <= pageCount).sort((a, b) => a - b);
            let previousPage = 0;
            pages.forEach((page) => {
                if (previousPage && page - previousPage > 1) {
                    const ellipsis = document.createElement('span');
                    ellipsis.textContent = '...';
                    ellipsis.className = 'pagination-ellipsis';
                    pagination.appendChild(ellipsis);
                }
                addPageButton(String(page), page, { current: page === currentPage });
                previousPage = page;
            });
            addPageButton('›', currentPage + 1, { disabled: currentPage === pageCount });
        };

        renderPagination();
    })();
</script>
@endpush
@endsection