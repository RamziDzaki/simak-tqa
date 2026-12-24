@extends('layouts.guru')

@section('content')
<style>
    @media (min-width: 1024px) {
        .content-area {
            padding: calc(34 * var(--u-figma)) calc(57 * var(--u-figma)) calc(30 * var(--u-figma));
        }
    }

    .nilai-page {
        color: #182433;
    }

    /* ==================== HEADER ==================== */
    .nilai-page .page-header {
        display: flex;
        align-items: center;
        gap: calc(22 * var(--u-figma));
        margin: 0 0 calc(32 * var(--u-figma));
    }

    .nilai-page .page-header .icon-box {
        display: flex;
        width: calc(76 * var(--u-figma));
        height: calc(76 * var(--u-figma));
        flex: 0 0 calc(76 * var(--u-figma));
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #E2F6E9;
        color: #0c6b53;
    }

    .nilai-page .page-header .icon-box svg {
        width: calc(38 * var(--u-figma));
        height: calc(34 * var(--u-figma));
        display: block;
    }

    .nilai-page .page-header h2 {
        margin: 0;
        color: #182433;
        font-size: calc(34 * var(--u-figma));
        font-weight: 700;
        line-height: 1.2;
    }

    .nilai-page .page-header p {
        margin: calc(4 * var(--u-figma)) 0 0;
        color: #182433;
        font-size: calc(18 * var(--u-figma));
        font-weight: 500;
        line-height: 1.35;
    }

    /* ==================== SECTION & SEARCH ==================== */
    .nilai-page .section-title {
        margin: 0 0 calc(16 * var(--u-figma));
        color: #182433;
        font-size: calc(24 * var(--u-figma));
        font-weight: 600;
        line-height: 1.3;
    }

    .nilai-page .search-box {
        position: relative;
        margin: 0 0 calc(24 * var(--u-figma));
    }

    .nilai-page .search-box-icon {
        position: absolute;
        left: calc(22 * var(--u-figma));
        top: 50%;
        transform: translateY(-50%);
        display: flex;
        width: calc(26 * var(--u-figma));
        height: calc(26 * var(--u-figma));
        align-items: center;
        justify-content: center;
        color: #374151;
        pointer-events: none;
    }

    .nilai-page .search-box-icon svg {
        width: 100%;
        height: 100%;
        display: block;
    }

    .nilai-page .search-box input {
        width: 100%;
        height: calc(54 * var(--u-figma));
        padding: calc(12 * var(--u-figma)) calc(20 * var(--u-figma)) calc(12 * var(--u-figma)) calc(76 * var(--u-figma));
        border: 1px solid #d1d5db;
        border-radius: calc(10 * var(--u-figma));
        outline: none;
        background: #ffffff;
        color: #182433;
        font-size: calc(17 * var(--u-figma));
        font-weight: 500;
        transition: border-color .18s ease, box-shadow .18s ease;
    }

    .nilai-page .search-box input::placeholder {
        color: #6b7280;
        font-weight: 400;
    }

    .nilai-page .search-box input:focus {
        border-color: #0c6b53;
        box-shadow: 0 0 0 3px rgba(12, 107, 83, 0.12);
    }

    /* ==================== KARTU KELAS ==================== */
    .nilai-page .jadwal-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: calc(20 * var(--u-figma));
        margin-bottom: calc(14 * var(--u-figma));
        padding: calc(18 * var(--u-figma)) calc(42 * var(--u-figma)) calc(18 * var(--u-figma)) calc(28 * var(--u-figma));
        border: 1.5px solid #BFEAD0;
        border-radius: calc(18 * var(--u-figma));
        background: #ffffff;
        box-shadow: 0 calc(4 * var(--u-figma)) calc(6 * var(--u-figma)) rgba(0, 92, 75, 0.22);
        color: inherit;
        text-decoration: none;
        transition: border-color .18s ease, box-shadow .18s ease, transform .15s ease;
    }

    .nilai-page .jadwal-card:hover {
        border-color: #0c6b53;
        box-shadow: 0 calc(6 * var(--u-figma)) calc(12 * var(--u-figma)) rgba(0, 92, 75, 0.24);
    }

    .nilai-page .jadwal-card[hidden] {
        display: none !important;
    }

    .nilai-page .jadwal-info {
        display: flex;
        min-width: 0;
        align-items: center;
        gap: calc(28 * var(--u-figma));
    }

    .nilai-page .jadwal-icon {
        display: flex;
        width: calc(64 * var(--u-figma));
        height: calc(64 * var(--u-figma));
        flex: 0 0 calc(64 * var(--u-figma));
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #E2F6E9;
        color: #0c6b53;
    }

    .nilai-page .jadwal-icon svg {
        width: calc(32 * var(--u-figma));
        height: calc(32 * var(--u-figma));
        display: block;
    }

    .nilai-page .jadwal-info h5 {
        margin: 0 0 calc(6 * var(--u-figma));
        color: #182433;
        font-size: calc(19 * var(--u-figma));
        font-weight: 700;
        line-height: 1.25;
        text-transform: uppercase;
    }

    .nilai-page .jadwal-meta {
        display: flex;
        flex-direction: column;
        gap: calc(3 * var(--u-figma));
    }

    .nilai-page .jadwal-meta span {
        display: flex;
        align-items: center;
        gap: calc(14 * var(--u-figma));
        color: #182433;
        font-size: calc(15 * var(--u-figma));
        font-weight: 600;
        line-height: 1.4;
    }

    .nilai-page .jadwal-meta-icon {
        display: inline-flex;
        width: calc(16 * var(--u-figma));
        height: calc(16 * var(--u-figma));
        flex: 0 0 calc(16 * var(--u-figma));
        align-items: center;
        justify-content: center;
        color: #111111;
    }

    .nilai-page .jadwal-meta-icon svg {
        width: 100%;
        height: 100%;
        display: block;
    }

    .nilai-page .jadwal-arrow {
        display: flex;
        width: calc(32 * var(--u-figma));
        height: calc(32 * var(--u-figma));
        flex: 0 0 calc(32 * var(--u-figma));
        align-items: center;
        justify-content: center;
        color: #374151;
    }

    .nilai-page .jadwal-arrow svg {
        width: 100%;
        height: 100%;
        display: block;
    }

    /* ==================== RESPONSIVE ==================== */
    @media (max-width: 1023.98px) {
        .nilai-page .page-header { gap: 16px; margin-bottom: 22px; }
        .nilai-page .page-header .icon-box { width: 58px; height: 58px; flex-basis: 58px; }
        .nilai-page .page-header .icon-box svg { width: 28px; height: 26px; }
        .nilai-page .page-header h2 { font-size: 24px; }
        .nilai-page .page-header p { font-size: 14px; margin-top: 2px; }
        .nilai-page .section-title { font-size: 18px; margin-bottom: 12px; }
        .nilai-page .search-box { margin-bottom: 18px; }
        .nilai-page .search-box-icon { left: 16px; width: 20px; height: 20px; }
        .nilai-page .search-box input { height: 46px; padding: 10px 16px 10px 46px; border-radius: 10px; font-size: 14px; }
        .nilai-page .jadwal-card { padding: 16px 20px; border-radius: 14px; gap: 14px; margin-bottom: 12px; }
        .nilai-page .jadwal-info { gap: 16px; }
        .nilai-page .jadwal-icon { width: 52px; height: 52px; flex-basis: 52px; }
        .nilai-page .jadwal-icon svg { width: 26px; height: 26px; }
        .nilai-page .jadwal-info h5 { font-size: 16px; margin-bottom: 4px; }
        .nilai-page .jadwal-meta span { font-size: 13px; gap: 10px; }
        .nilai-page .jadwal-meta-icon { width: 14px; height: 14px; flex-basis: 14px; }
        .nilai-page .jadwal-arrow { width: 24px; height: 24px; flex-basis: 24px; }
    }

    @media (max-width: 640px) {
        .nilai-page .page-header h2 { font-size: 21px; }
        .nilai-page .page-header p { font-size: 13px; }
        .nilai-page .jadwal-card { padding: 14px 16px; gap: 10px; }
        .nilai-page .jadwal-info { gap: 12px; }
        .nilai-page .jadwal-icon { width: 46px; height: 46px; flex-basis: 46px; }
        .nilai-page .jadwal-icon svg { width: 22px; height: 22px; }
        .nilai-page .jadwal-info h5 { font-size: 15px; }
        .nilai-page .jadwal-meta span { font-size: 12px; }
        .nilai-page .jadwal-arrow { width: 20px; height: 20px; flex-basis: 20px; }
    }
</style>

<div class="nilai-page">
    <div class="page-header">
        <div class="icon-box">
            <svg viewBox="0 0 32 28" fill="currentColor" aria-hidden="true">
                <path d="M11 4a2 2 0 0 1 2-2h15a2 2 0 0 1 2 2v12.5a2 2 0 0 1-2 2H14.5v-2.3h13.2V4.3H13.3v5.4H11V4Z"/>
                <circle cx="7.5" cy="12" r="3.3"/>
                <path d="M1.5 24.5c0-3.4 2.7-5.8 6-5.8s6 2.4 6 5.8v.5h-12v-.5Z"/>
            </svg>
        </div>
        <div>
            <h2>Kelola Nilai</h2>
            <p>Input Nilai Santri disini...</p>
        </div>
    </div>

    <h5 class="section-title">Kelas yang diampu</h5>

    <div class="search-box">
        <span class="search-box-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="7"/>
                <path d="m20 20-3.5-3.5"/>
            </svg>
        </span>
        <input type="search" id="nilaiKelasSearch" placeholder="Cari Kelas..." aria-label="Cari kelas">
    </div>

    @forelse ($jadwals as $j)
        <a href="{{ url('/guru/nilai/'.$j->id.'/input') }}" class="jadwal-card" data-nilai-card>
            <div class="jadwal-info">
                <div class="jadwal-icon">
                    <svg viewBox="0 0 28 28" fill="currentColor" aria-hidden="true">
                        <path d="M6 5.2A1.2 1.2 0 0 1 7.2 4h7.5v20H7.2A1.2 1.2 0 0 1 6 22.8V5.2Zm10.5-1.2 5.3 1.4A1 1 0 0 1 22.5 6.4v15.2a1 1 0 0 1-.7 1L16.5 24V4Z"/>
                        <circle cx="12.2" cy="14" r="1.2" fill="#E2F6E9"/>
                    </svg>
                </div>
                <div>
                    <h5>{{ $j->kelas }}</h5>
                    <div class="jadwal-meta">
                        <span>
                            <span class="jadwal-meta-icon">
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
                            {{ \Carbon\Carbon::parse($j->waktu_mulai)->format('H.i') }} - {{ \Carbon\Carbon::parse($j->waktu_selesai)->format('H.i') }}
                        </span>
                        <span>
                            <span class="jadwal-meta-icon">
                                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M4 5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V5Zm3 2v2h2V7H7Zm4 0v2h6V7h-6Zm-4 4v2h2v-2H7Zm4 0v2h6v-2h-6Zm-4 4v2h2v-2H7Zm4 0v2h6v-2h-6Z"/>
                                </svg>
                            </span>
                            {{ $j->mata_pelajaran }}
                        </span>
                        <span>
                            <span class="jadwal-meta-icon">
                                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path d="M4 20h16v1.5H4V20Zm2-1V4a1 1 0 0 1 1-1h6v16H6Zm8.5 0V3H17a1 1 0 0 1 1 1v15h-3.5Zm-3.8-7.5a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z"/>
                                </svg>
                            </span>
                            {{ $j->ruangan ?? 'R1 (Dalam Masjid)' }}
                        </span>
                    </div>
                </div>
            </div>
            <span class="jadwal-arrow" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m9 5 7 7-7 7"/>
                </svg>
            </span>
        </a>
    @empty
        <div class="alert alert-info">Belum ada jadwal mengajar.</div>
    @endforelse
</div>

@push('scripts')
<script>
    (() => {
        const search = document.getElementById('nilaiKelasSearch');
        if (!search) return;

        const cards = Array.from(document.querySelectorAll('[data-nilai-card]'));

        search.addEventListener('input', () => {
            const query = search.value.trim().toLocaleLowerCase('id');
            cards.forEach((card) => {
                card.hidden = query !== '' && !card.textContent.toLocaleLowerCase('id').includes(query);
            });
        });
    })();
</script>
@endpush
@endsection