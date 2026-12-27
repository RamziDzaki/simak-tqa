@extends('layouts.app')

@section('content')
<style>
    /* ==================== Desktop - 14 (87:2407) ==================== */
    .laporan-page { padding-bottom: 30px; font-family: var(--font-family-base); color: #182433; }
    .laporan-page .page-header {
    display: flex;
    align-items: flex-start;
    gap: calc(10 * var(--u-figma));
    margin: calc(5 * var(--u-figma)) 0 calc(40 * var(--u-figma)) calc(-22 * var(--u-figma));
}
    .laporan-page .page-header .icon-box {
        position: relative;
        width: calc(99 * var(--u-figma));
        height: calc(99 * var(--u-figma));
        flex: 0 0 calc(99 * var(--u-figma));
        display: flex;
        align-items: center;
        justify-content: center;
        color: #0c6b53;
        font-size: calc(44 * var(--u-figma));
    }
    .laporan-page .page-header .icon-box::before {
        content: '';
        position: absolute;
        inset: calc(8.25 * var(--u-figma));
        border-radius: 50%;
        background: #e5f4f1;
    }
    .laporan-page .page-header .icon-box i { position: relative; z-index: 1; }
    .laporan-page .page-header > div:last-child { padding-top: calc(7 * var(--u-figma)); }
    .laporan-page .page-header h2 { margin: 0; color: #182433; font-size: calc(32 * var(--u-figma)); font-weight: 700; line-height: 1; }
    .laporan-page .page-header p { margin: calc(12 * var(--u-figma)) 0 0; color: #182433; font-size: calc(20 * var(--u-figma)); font-weight: 600; line-height: 1; }
    .laporan-page .report-list { width: 100%; max-width: calc(907 * var(--u-figma)); margin-left: calc(-14 * var(--u-figma)); }
    .laporan-page .report-card {
        min-height: calc(129 * var(--u-figma));
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0;
        margin-bottom: calc(16 * var(--u-figma));
        padding: 0;
        border: 1px solid #dce2e7;
        border-radius: calc(10 * var(--u-figma));
        background: #fff;
        box-shadow: 0 calc(4 * var(--u-figma)) calc(4 * var(--u-figma)) rgba(97, 181, 92, .5);
        color: inherit;
        text-decoration: none;
        transition: background-color .2s;
    }
    .laporan-page .report-card:hover { background: #fbfefc; }
    .laporan-page .report-card .left { display: flex; align-items: center; gap: 0; min-width: 0; }
    .laporan-page .report-icon {
        width: calc(87 * var(--u-figma));
        height: calc(79 * var(--u-figma));
        flex: 0 0 calc(87 * var(--u-figma));
        display: flex;
        align-items: center;
        justify-content: center;
        margin-left: calc(34 * var(--u-figma));
        border-radius: calc(20 * var(--u-figma));
        background: #e5f4f1;
        color: #0c6b53;
        font-size: calc(42 * var(--u-figma));
    }
    .laporan-page .report-info { padding-left: calc(33 * var(--u-figma)); }
    .laporan-page .report-icon-img { display: block; object-fit: contain; }
    .laporan-page .report-icon i {
        display: flex;
        width: calc(55 * var(--u-figma));
        height: calc(42 * var(--u-figma));
        align-items: center;
        justify-content: center;
        font-size: calc(30 * var(--u-figma));
    }
    .laporan-page .report-icon-img-1 { width: calc(55 * var(--u-figma)); height: calc(42 * var(--u-figma)); }
    .laporan-page .report-icon-img-2 { width: calc(57 * var(--u-figma)); height: calc(46 * var(--u-figma)); }
    .laporan-page .report-icon-img-3 { width: calc(56 * var(--u-figma)); height: calc(56 * var(--u-figma)); }
    .laporan-page .report-info h5 {
        margin: 0;
        color: #182433;
        font-size: calc(24 * var(--u-figma));
        font-weight: 700;
        text-transform: uppercase;
        line-height: 1.2;
    }
    .laporan-page .report-info p { margin: calc(6 * var(--u-figma)) 0 0; color: #182433; font-size: calc(14 * var(--u-figma)); font-weight: 600; }
    .laporan-page .arrow-btn {
        width: calc(85 * var(--u-figma));
        height: calc(85 * var(--u-figma));
        flex: 0 0 calc(85 * var(--u-figma));
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: calc(47 * var(--u-figma));
        border-radius: 50%;
        background: radial-gradient(circle, #e5f4f1 0 calc(35.42 * var(--u-figma)), #ffffff calc(35.42 * var(--u-figma)));
        color: #0c6b53;
        font-size: calc(41 * var(--u-figma));
    }

    @media (max-width: 767.98px) {
        .laporan-page .page-header { margin: 0 0 28px; gap: 12px; }
        .laporan-page .page-header .icon-box { width: 50px; height: 50px; flex-basis: 50px; font-size: 1.35rem; }
        .laporan-page .page-header h2 { font-size: 1.4rem; }
        .laporan-page .page-header p { font-size: .85rem; }
        .laporan-page .report-list { width: 100%; margin-left: 0; }
        .laporan-page .report-card { min-height: 88px; padding: 14px; gap: 12px; }
        .laporan-page .report-card .left { gap: 14px; }
        .laporan-page .report-icon { width: 52px; height: 52px; flex-basis: 52px; border-radius: 12px; font-size: 1.5rem; }
        .laporan-page .report-info h5 { font-size: .95rem; }
        .laporan-page .report-info p { font-size: .72rem; }
        .laporan-page .arrow-btn { width: 44px; height: 44px; flex-basis: 44px; font-size: 1rem; }
    }
</style>

<div class="laporan-page">
        <div class="page-header">
        <div class="icon-box"><svg viewBox="421 161 41.25 41.25" fill="#0C6B53" aria-hidden="true" style="position:relative;z-index:1;width:calc(41.25 * var(--u-figma));height:calc(41.25 * var(--u-figma));"><path d="M454 194H445.75V169.25H454V194ZM448.5 172V191.25H451.25V172H448.5ZM443 194H434.75V174.75H443V194ZM437.5 177.5V191.25H440.25V177.5H437.5ZM423.75 161H462.25V202.25H423.75V194H421V191.25H423.75V174.75H421V172H423.75V161ZM459.5 199.5V163.75H426.5V172H429.25V174.75H426.5V191.25H429.25V194H426.5V199.5H459.5Z"/></svg></div>
        <div>
            <h2>Kelola Laporan</h2>
            <p>Kelola Semua laporan TQA Darussalam</p>
        </div>
    </div>

    <div class="report-list">
        <a href="{{ url('/admin/absensi-santri') }}" class="report-card">
            <div class="left">
                <div class="report-icon"><img src="{{ asset('icons/figma/user-filled.svg') }}" alt="" aria-hidden="true" class="report-icon-img report-icon-img-1"></div>
                <div class="report-info">
                    <h5>Absensi Santri</h5>
                    <p>Kelola dan Lihat Data Kehadiran Santri</p>
                </div>
            </div>
            <div class="arrow-btn"><i class="fa-solid fa-arrow-right"></i></div>
        </a>

        <a href="{{ url('/admin/absensi-guru') }}" class="report-card">
            <div class="left">
                <div class="report-icon"><i class="fa-solid fa-chalkboard-user" style="width:auto;height:auto;font-size:calc(45 * var(--u-figma));"></i></div>
                <div class="report-info">    
                <h5>Absensi Guru</h5>
                    <p>Kelola dan Lihat Data Kehadiran Guru</p>
                </div>
            </div>
            <div class="arrow-btn"><i class="fa-solid fa-arrow-right"></i></div>
        </a>

        <a href="{{ route('admin.nilai') }}" class="report-card">
            <div class="left">
                <div class="report-icon"><img src="{{ asset('icons/figma/laporan-dokumen.svg') }}" alt="" aria-hidden="true" class="report-icon-img report-icon-img-3"></div>
                <div class="report-info">
                    <h5>Nilai</h5>
                    <p>Kelola dan Lihat Data Nilai</p>
                </div>
            </div>
            <div class="arrow-btn"><i class="fa-solid fa-arrow-right"></i></div>
        </a>
    </div>
</div>
@endsection
