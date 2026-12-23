@extends('layouts.guru')

@section('content')
<style>
    /* Pilih Metode Absensi - Figma Desktop - 23 (119:686). u = 1 unit frame 1440px */
    .pilih-page { --u: var(--u-figma); width: calc(963 * var(--u)); margin: calc(20 * var(--u)) 0 0 calc(-4 * var(--u)); color:#182433; }
    .pilih-page a, .pilih-page a:hover { text-decoration:none; }
    .header-info, .pilih-card { background:#fff; border:1px solid #e3e8ea; box-shadow: 0 calc(4 * var(--u)) calc(4 * var(--u)) rgba(97,181,92,.45); }
    .header-info { display:grid; grid-template-columns: calc(370 * var(--u)) calc(318 * var(--u)) minmax(0,1fr); align-items:center; height:calc(158 * var(--u)); border-radius:calc(28 * var(--u)); }
    .info-col { display:flex; align-items:center; height:calc(130 * var(--u)); min-width:0; }
    .info-col + .info-col { border-left:1px solid #dce2e7; padding-left:calc(36 * var(--u)); }
    .btn-back { display:flex; flex:none; align-items:center; justify-content:center; width:calc(82 * var(--u)); height:calc(82 * var(--u)); margin-left:calc(19 * var(--u)); margin-right:calc(34 * var(--u)); border-radius:50%; background:#e5f4f1; color:#0c6b53; }
    .btn-back:hover { background:#d1f0ec; color:#0c6b53; }
    .btn-back svg { width:calc(40 * var(--u)); height:calc(40 * var(--u)); }
    .info-icon { display:flex; flex:none; align-items:center; justify-content:center; width:calc(54 * var(--u)); height:calc(54 * var(--u)); border-radius:50%; background:#e5f4f1; color:#0c6b53; }
    .info-icon i { width:calc(30 * var(--u)); height:calc(30 * var(--u)); background:currentColor; -webkit-mask: var(--icon) center / contain no-repeat; mask: var(--icon) center / contain no-repeat; }
    .info-icon svg { width:calc(30 * var(--u)); height:calc(30 * var(--u)); }
    .info-text { flex:1; min-width:0; text-align:center; padding:0 calc(10 * var(--u)); font-weight:700; overflow-wrap:anywhere; }
    .info-text .label { font-size:calc(20 * var(--u)); line-height:calc(30 * var(--u)); }
    .info-text .value { font-size:calc(20 * var(--u)); line-height:calc(30 * var(--u)); }

    .pilih-grid { display:grid; grid-template-columns: calc(447 * var(--u)) calc(447 * var(--u)); gap:calc(32 * var(--u)); margin:calc(43 * var(--u)) 0 0 calc(19 * var(--u)); }
    .pilih-card { display:flex; flex-direction:column; align-items:center; min-height:calc(550 * var(--u)); padding:calc(23 * var(--u)) calc(16 * var(--u)) calc(20 * var(--u)); border-radius:calc(30 * var(--u)); text-align:center; }
    .pilih-circle { display:flex; align-items:center; justify-content:center; width:calc(324 * var(--u)); height:calc(324 * var(--u)); border-radius:50%; background:#e5f4f1; color:#0c6b53; }
    .pilih-circle svg { width:calc(200 * var(--u)); height:calc(200 * var(--u)); }
    .pilih-title { margin:calc(26 * var(--u)) 0 calc(8 * var(--u)); font-size:calc(19 * var(--u)); line-height:calc(28 * var(--u)); font-weight:800; }
    .pilih-desc { margin:0 0 calc(20 * var(--u)); font-size:calc(14 * var(--u)); line-height:calc(20 * var(--u)); font-weight:600; }
    .btn-pilih { display:flex; align-items:center; justify-content:center; width:calc(228 * var(--u)); height:calc(57 * var(--u)); margin-top:auto; border-radius:calc(7 * var(--u)); background:#0c6b53; color:#fff; font-size:calc(19 * var(--u)); font-weight:600; }
    .btn-pilih:hover { background:#0a5a46; color:#fff; }

    @media (max-width: 1023.98px) {
        .pilih-page { --u:.75px; width:100%; margin:0; }
        .header-info { grid-template-columns:1fr; height:auto; padding:16px 0; }
        .info-col { height:auto; padding:8px 16px; }
        .info-col + .info-col { border-left:0; padding-left:16px; }
        .btn-back { margin:0 16px 0 0; }
        .pilih-grid { grid-template-columns:minmax(0,447px); justify-content:center; margin:24px 0 0; }
        .pilih-circle { width:240px; height:240px; }
    }
</style>

<div class="pilih-page">
<div class="header-info">
    <div class="info-col">
        <a href="{{ url('/guru/jadwal/'.$jadwal->id.'/pertemuan') }}" class="btn-back" aria-label="Kembali"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 12H4M11 5l-7 7 7 7"/></svg></a>
        <span class="info-icon" aria-hidden="true"><i style="--icon: url('{{ asset('icons/figma/conference-room.svg') }}')"></i></span>
        <div class="info-text"><div class="label">Kelas</div><div class="value">{{ $jadwal->kelas }}</div></div>
    </div>
    <div class="info-col">
        <span class="info-icon" aria-hidden="true"><i style="--icon: url('{{ asset('icons/figma/mata-pelajaran.svg') }}')"></i></span>
        <div class="info-text"><div class="label">Mata Pelajaran</div><div class="value">{{ $jadwal->mata_pelajaran }}</div></div>
    </div>
    <div class="info-col">
        <span class="info-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M6 2h2v2h8V2h2v2h3v18H3V4h3zm-1 7v11h14V9zm2 2h2v2H7zm4 0h2v2h-2zm4 0h2v2h-2zm-8 4h2v2H7zm4 0h2v2h-2zm4 0h2v2h-2z"/></svg></span>
        <div class="info-text"><div class="label">Tanggal</div><div class="value">{{ \Carbon\Carbon::parse($pertemuan->tanggal)->locale('id')->isoFormat('D MMM YYYY') }}</div></div>
    </div>
</div>

<div class="pilih-grid">
    <div class="pilih-card">
        <div class="pilih-circle" aria-hidden="true"><svg viewBox="0 0 29 29" fill="currentColor"><path d="M0 0h11v11H0zm3 3v5h5V3zM18 0h11v11H18zm3 3v5h5V3zM0 18h11v11H0zm3 3v5h5v-5zM13 0h2v5h-2zM13 7h3v4h-3zM0 13h5v2H0zm7 0h6v3H7zm8 0h3v5h-5v-2h2zm5 0h4v3h-4zm6 0h3v5h-3zM13 20h3v3h3v3h-4v3h-2zm5-3h4v3h-4zm5 2h3v4h-6v-2h3zm4 3h2v3h-2zm-9 5h3v2h-3zm6-2h5v4h-2v-2h-3z" fill-rule="evenodd"/></svg></div>
        <h2 class="pilih-title">Absensi QR CODE</h2>
        <p class="pilih-desc">scan QR Code Santri<br>untuk melakukan Absensi</p>
        <a href="{{ url('/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuan->id.'/scan') }}" class="btn-pilih">Mulai Scan</a>
    </div>
    <div class="pilih-card">
        <div class="pilih-circle" aria-hidden="true"><svg viewBox="0 0 30 30" fill="currentColor"><circle cx="9" cy="6" r="5"/><circle cx="20" cy="7" r="4"/><path d="M0 22c0-12 17-12 17-6v7C10 26 0 25 0 22z"/><circle cx="20" cy="20" r="9" stroke="#e5f4f1" stroke-width="1.5"/><path d="M19 15h2v4h4v2h-4v4h-2v-4h-4v-2h4z" fill="#fff"/></svg></div>
        <h2 class="pilih-title">Absensi Manual</h2>
        <p class="pilih-desc">Input kehadiran santri<br>secara manual</p>
        <a href="{{ url('/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuan->id.'/manual') }}" class="btn-pilih">Input Manual</a>
    </div>
</div>
</div>
@endsection