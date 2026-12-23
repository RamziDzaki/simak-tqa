@extends('layouts.guru')

@section('content')
<style>
    /* ==================== JADWAL MENGAJAR - Figma Desktop - 21 (111:369) ==================== */
    .jadwal-mengajar-page {
        color: #182433;
        --ink: #182433;
        --green: #0c6b53;
        --green-light: #e5f4f1;
        --muted: #647182;
        --border: #dce2e7;
        --card-shadow: 0 calc(4 * var(--u-figma)) calc(4 * var(--u-figma)) rgba(97, 181, 92, 0.5);
        --status-running-bg: #e6f8ec;
        --status-running-fg: #096147;
        --status-running-dot: #0c6b53;
        --status-finished-bg: #eef1f4;
        --status-finished-fg: #465362;
        --status-finished-dot: #465362;
        --status-pending-bg: #fee2e2;
        --status-pending-fg: #ea4335;
        --status-pending-dot: #ea4335;
    }

    /* ---------- Page Header ---------- */
    .page-header {
        display: flex;
        align-items: flex-start;
        gap: calc(10 * var(--u-figma));
        margin-bottom: calc(23 * var(--u-figma));
    }
    .page-header .icon-box {
        position: relative;
        display: flex;
        width: calc(99 * var(--u-figma));
        height: calc(99 * var(--u-figma));
        flex: 0 0 calc(99 * var(--u-figma));
        align-items: center;
        justify-content: center;
    }
    .page-header .icon-box::before {
        content: '';
        position: absolute;
        inset: calc(8.25 * var(--u-figma));
        border-radius: 50%;
        background: var(--green-light);
    }
    .page-header .icon-box img {
        position: relative;
        z-index: 1;
        display: block;
        max-height: calc(53 * var(--u-figma));
        width: auto;
    }
    .page-header .title-block {
        width: calc(557 * var(--u-figma));
        padding-top: calc(7 * var(--u-figma));
    }
    .page-header h2 {
        margin: 0;
        color: var(--ink);
        font-size: calc(32 * var(--u-figma));
        font-weight: 700;
        line-height: 1.2;
    }
    .page-header p {
        margin: 0;
        color: var(--ink);
        font-size: calc(20 * var(--u-figma));
        font-weight: 600;
        line-height: 1.3;
    }

    /* ---------- Section Title ---------- */
    .section-title {
        margin: 0 0 calc(41 * var(--u-figma)) calc(-27 * var(--u-figma));
        color: var(--ink);
        font-size: calc(25 * var(--u-figma));
        font-weight: 600;
        line-height: 1.3;
        white-space: nowrap;
    }

    /* ---------- Search Bar ---------- */
    .search-row {
        display: flex;
        align-items: center;
        height: calc(57 * var(--u-figma));
        margin-bottom: calc(26 * var(--u-figma));
        padding: 0 calc(12 * var(--u-figma));
        background: #fff;
        border: 1px solid var(--border);
        border-radius: calc(10 * var(--u-figma));
    }
    .search-row .search-icon {
        display: flex;
        width: calc(41 * var(--u-figma));
        height: calc(41 * var(--u-figma));
        flex: 0 0 calc(41 * var(--u-figma));
        align-items: center;
        justify-content: center;
        color: var(--muted);
    }
    .search-row .search-icon svg {
        display: block;
        width: calc(24 * var(--u-figma));
        height: calc(24 * var(--u-figma));
    }
    .search-row input {
        flex: 1;
        height: 100%;
        padding: 0 calc(14 * var(--u-figma));
        border: 0;
        border-radius: calc(7 * var(--u-figma));
        background: transparent;
        color: var(--ink);
        font-family: inherit;
        font-size: calc(16 * var(--u-figma));
        font-weight: 500;
        line-height: 1;
        outline: none;
    }
    .search-row input::placeholder {
        color: var(--muted);
        opacity: 1;
    }

    /* ---------- Schedule Cards ---------- */
    .cards-list {
        display: flex;
        flex-direction: column;
        gap: calc(8 * var(--u-figma));
    }
    .schedule-card {
        display: flex;
        align-items: center;
        height: calc(130 * var(--u-figma));
        padding: 0 calc(12 * var(--u-figma));
        background: #fff;
        border: 1px solid var(--border);
        border-radius: calc(30 * var(--u-figma));
        box-shadow: var(--card-shadow);
        text-decoration: none;
        color: inherit;
        transition: box-shadow 0.2s;
    }
    .schedule-card:hover {
        box-shadow: 0 calc(6 * var(--u-figma)) calc(8 * var(--u-figma)) rgba(97, 181, 92, 0.6);
    }
    .card-icon {
        position: relative;
        display: flex;
        width: calc(85 * var(--u-figma));
        height: calc(85 * var(--u-figma));
        flex: 0 0 calc(85 * var(--u-figma));
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: var(--green-light);
        border: calc(2 * var(--u-figma)) solid var(--green-light);
    }
    .card-icon svg {
        display: block;
        width: calc(55 * var(--u-figma));
        height: calc(55 * var(--u-figma));
        color: var(--green);
    }
    .card-info {
        flex: 1;
        min-width: 0;
        padding: 0 calc(24 * var(--u-figma));
    }
    .card-class {
        margin: 0 0 calc(4 * var(--u-figma));
        color: var(--ink);
        font-size: calc(24 * var(--u-figma));
        font-weight: 700;
        line-height: 1.2;
        text-transform: uppercase;
    }
    .card-meta {
        display: flex;
        flex-direction: column;
        gap: calc(6 * var(--u-figma));
    }
    .meta-row {
        display: flex;
        align-items: center;
        gap: calc(6 * var(--u-figma));
        color: #222;
        font-size: calc(16 * var(--u-figma));
        font-weight: 600;
        line-height: 1.4;
    }
    .meta-row .meta-icon {
        display: flex;
        width: calc(18 * var(--u-figma));
        height: calc(18 * var(--u-figma));
        flex: 0 0 calc(18 * var(--u-figma));
        align-items: center;
        justify-content: center;
        color: var(--ink);
    }
    .meta-row .meta-icon svg {
        display: block;
        width: 100%;
        height: 100%;
    }

    /* ---------- Time & Status (Right Side) ---------- */
    .card-time-status {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: calc(6 * var(--u-figma));
        width: calc(278 * var(--u-figma));
        flex: 0 0 calc(278 * var(--u-figma));
    }
    .card-time {
        color: var(--ink);
        font-size: calc(16 * var(--u-figma));
        font-weight: 600;
        line-height: 1.2;
    }
    .card-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: calc(8 * var(--u-figma));
        height: calc(30 * var(--u-figma));
        min-width: calc(180 * var(--u-figma));
        padding: 0 calc(14 * var(--u-figma));
        border-radius: calc(15 * var(--u-figma));
        font-size: calc(11 * var(--u-figma));
        font-weight: 600;
        line-height: 1.2;
        white-space: nowrap;
    }
    .status-running {
        background: var(--status-running-bg);
        color: var(--status-running-fg);
    }
    .status-finished {
        background: var(--status-finished-bg);
        color: var(--status-finished-fg);
    }
    .status-pending {
        background: var(--status-pending-bg);
        color: var(--status-pending-fg);
    }
    .status-dot {
        width: calc(9 * var(--u-figma));
        height: calc(9 * var(--u-figma));
        border-radius: 50%;
        flex-shrink: 0;
    }
    .status-running .status-dot { background: var(--status-running-dot); }
    .status-finished .status-dot { background: var(--status-finished-dot); }
    .status-pending .status-dot { background: var(--status-pending-dot); }

    .card-arrow {
        display: flex;
        width: calc(23 * var(--u-figma));
        height: calc(46 * var(--u-figma));
        flex: 0 0 calc(23 * var(--u-figma));
        align-items: center;
        justify-content: center;
        color: var(--ink);
    }
    .card-arrow svg {
        display: block;
        width: calc(23 * var(--u-figma));
        height: calc(46 * var(--u-figma));
    }

    /* Empty state */
    .empty-state {
        padding: calc(24 * var(--u-figma));
        color: #666;
        text-align: center;
    }

    /* ==================== Figma 1440px Scale (Desktop) ==================== */
    @media (min-width: 992px) {
        /* Already using var(--u-figma) scaling */
    }
</style>

<div class="jadwal-mengajar-page">
    <!-- Page Header -->
    <div class="page-header">
        <div class="icon-box">
            <img src="{{ asset('icons/figma/calendar-agenda-clock.svg') }}" alt="" aria-hidden="true">
        </div>
        <div class="title-block">
            <h2>Jadwal Mengajar</h2>
            <p>Kelola Jadwal mengajar anda di TQA Darussalam....</p>
        </div>
    </div>

    <!-- Section Title -->
    <h3 class="section-title">Kelas dan Jadwal Mengajar</h3>

    <!-- Search Bar -->
    <div class="search-row">
        <span class="search-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <circle cx="11" cy="11" r="7"></circle>
                <path d="M21 21l-4.35-4.35"></path>
            </svg>
        </span>
        <input type="search" id="jadwalSearch" placeholder="Cari Kelas..." aria-label="Cari kelas">
    </div>

    <!-- Schedule Cards -->
    <div class="cards-list" id="jadwalCards">
        @forelse($jadwals as $j)
            @php
                $roomParts = explode(' - ', (string) ($j->ruangan ?? 'R1 - Dalam Masjid'), 2);
                $tanggalJadwal = $j->tanggal_jadwal instanceof \Carbon\Carbon
                    ? $j->tanggal_jadwal->copy()->startOfDay()
                    : \Carbon\Carbon::parse($j->tanggal_jadwal)->startOfDay();
                $mulai = $tanggalJadwal->copy()->setTimeFromTimeString($j->waktu_mulai);
                $selesai = $tanggalJadwal->copy()->setTimeFromTimeString($j->waktu_selesai);
                $sekarang = \Carbon\Carbon::now();
                $statusJadwal = $sekarang->lt($mulai)
                    ? ['Belum Dimulai', 'status-pending']
                    : ($sekarang->lte($selesai)
                        ? ['Sedang Berlangsung', 'status-running']
                        : ['Selesai', 'status-finished']);
            @endphp
            <a href="{{ url('/guru/jadwal/'.$j->id.'/pertemuan') }}" class="schedule-card">
                <!-- Left Icon -->
                <div class="card-icon">
                    <svg viewBox="0 0 22 22" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path d="M21 10l-2-2H5a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-2"></path>
                    </svg>
                </div>

                <!-- Class Info -->
                <div class="card-info">
                    <div class="card-class">{{ mb_strtoupper($j->kelas) }}</div>
                    <div class="card-meta">
                        <!-- Row 1: Date -->
                        <div class="meta-row">
                            <span class="meta-icon" aria-hidden="true">
                                <img src="{{ asset('icons/figma/calendar-days.svg') }}" alt="" style="width: 100%; height: 100%;">
                            </span>
                            <span>{{ $j->tanggal_jadwal->locale('id')->isoFormat('dddd, D MMM Y') }}</span>
                        </div>
                        <!-- Row 2: Mata Pelajaran -->
                        <div class="meta-row">
                            <span class="meta-icon" aria-hidden="true" style="width: calc(16 * var(--u-figma)); height: calc(16 * var(--u-figma)); flex: 0 0 calc(16 * var(--u-figma));">
                                <img src="{{ asset('icons/figma/storage-class.svg') }}" alt="" style="width: 100%; height: 100%;">
                            </span>
                            <span>{{ $j->mata_pelajaran }}</span>
                        </div>
                        <!-- Row 3: Room -->
                        <div class="meta-row">
                            <span class="meta-icon" aria-hidden="true">
                                <svg viewBox="0 0 22 22" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                    <path d="M21 10l-2-2H5a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-2"></path>
                                </svg>
                            </span>
                            <span>{{ $roomParts[0] }}@if (isset($roomParts[1])) ({{ $roomParts[1] }})@endif</span>
                        </div>
                    </div>
                </div>

                <!-- Time & Status (Right) -->
                <div class="card-time-status">
                    <div class="card-time">{{ $mulai->format('H.i') }} - {{ $selesai->format('H.i') }}</div>
                    <span class="card-status {{ $statusJadwal[1] }}">
                        <span class="status-dot" aria-hidden="true"></span>
                        {{ $statusJadwal[0] }}
                    </span>
                </div>

                <!-- Arrow -->
                <div class="card-arrow" aria-hidden="true">
                    <img src="{{ asset('icons/figma/arrow-right.svg') }}" alt="" style="width: 100%; height: 100%;">
                </div>
            </a>
        @empty
            <div class="empty-state">Belum ada jadwal mengajar.</div>
        @endforelse
    </div>
</div>

<script>
    // Client-side search filter
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('jadwalSearch');
        const cards = document.querySelectorAll('#jadwalCards .schedule-card');

        if (searchInput && cards.length) {
            searchInput.addEventListener('input', function() {
                const query = this.value.toLowerCase().trim();
                cards.forEach(card => {
                    const className = card.querySelector('.card-class')?.textContent?.toLowerCase() || '';
                    const mataPelajaran = card.querySelector('.card-meta .meta-row:nth-child(2) span:last-child')?.textContent?.toLowerCase() || '';
                    const room = card.querySelector('.card-meta .meta-row:nth-child(3) span:last-child')?.textContent?.toLowerCase() || '';
                    const match = className.includes(query) || mataPelajaran.includes(query) || room.includes(query);
                    card.style.display = match ? 'flex' : 'none';
                });
            });
        }
    });
</script>
@endsection