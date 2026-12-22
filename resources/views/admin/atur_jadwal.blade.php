@extends('layouts.app')

@section('content')
@php
    $tabAktif = request()->query('tab', 'pengaturan');
    $urlPertemuan = url('/admin/jadwal/'.$kelas->id.'/daftar-pertemuan');
    $urlDestroy = url('/admin/jadwal');
    $totalPertemuan = \App\Models\Pertemuan::whereIn('jadwal_id', $jadwals->pluck('id'))->count();
    $jumlahSantri = \App\Models\Santri::query()->where('kelas', $kelas->nama_kelas)->count();
    $jam = fn ($waktu) => \Carbon\Carbon::parse($waktu)->format('H:i');
@endphp

<style>
    /* ==================== Desktop - 11 (71:1606) ==================== */
    .atur-jadwal-page {
        width: 100%;
        min-width: 0;
        max-width: none;
        margin: 0;
        color: #182433;
        font-family: var(--font-family-base);
    }
    .atur-jadwal-page .page-header {
        display: flex;
        align-items: flex-start;
        gap: calc(22 * var(--u-figma));
        margin: calc(5 * var(--u-figma)) 0 calc(36 * var(--u-figma)) calc(-12 * var(--u-figma));
    }
    .atur-jadwal-page .back-button {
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
    .atur-jadwal-page .back-button:hover { background: #e5f4f1; color: #0c6b53; }
    .atur-jadwal-page .page-header > div:last-child { padding-top: calc(14 * var(--u-figma)); }
    .atur-jadwal-page .page-title { margin: 0; color: #182433; font-size: calc(32 * var(--u-figma)); font-weight: 700; line-height: 1; }
    .atur-jadwal-page .page-subtitle { margin: calc(12 * var(--u-figma)) 0 0; color: #182433; font-size: calc(20 * var(--u-figma)); font-weight: 600; line-height: 1; }
    .atur-jadwal-page .tab-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: calc(16 * var(--u-figma));
        margin-bottom: calc(13 * var(--u-figma));
    }
    .atur-jadwal-page .tabs { display: flex; flex-wrap: wrap; gap: 0; }
    .atur-jadwal-page .tab-item {
        display: inline-flex;
        width: calc(264 * var(--u-figma));
        height: calc(57 * var(--u-figma));
        flex: 0 0 calc(264 * var(--u-figma));
        align-items: center;
        justify-content: center;
        padding: 0;
        border-radius: calc(7 * var(--u-figma));
        background: #ffffff;
        color: #465362;
        font-size: calc(17 * var(--u-figma));
        font-weight: 600;
        text-decoration: none;
    }
    .atur-jadwal-page .tab-item:first-child { border-radius: calc(7 * var(--u-figma)); }
    .atur-jadwal-page .tab-item:last-child { border-radius: calc(7 * var(--u-figma)); }
    .atur-jadwal-page .tab-item.aktif { background: #0c6b53; color: #fff; }
    .atur-jadwal-page .kartu {
        margin-bottom: calc(19 * var(--u-figma));
        border: 1px solid #dce2e7;
        border-radius: calc(10 * var(--u-figma));
        background: #fff;
        box-shadow: 0 calc(4 * var(--u-figma)) calc(4 * var(--u-figma)) rgba(97, 181, 92, .5);
    }
    .atur-jadwal-page .info-kelas {
        position: relative;
        display: grid;
        grid-template-columns: calc(78 * var(--u-figma)) calc(512 * var(--u-figma)) calc(175 * var(--u-figma)) calc(20 * var(--u-figma)) calc(157 * var(--u-figma)) minmax(0, 1fr);
        height: calc(117 * var(--u-figma));
        min-height: calc(117 * var(--u-figma));
        align-items: center;
        gap: 0;
        padding: 0 calc(33 * var(--u-figma));
    }
    .atur-jadwal-page .info-kelas::before,
    .atur-jadwal-page .info-kelas::after {
        content: '';
        position: absolute;
        top: calc(19 * var(--u-figma));
        width: 2px;
        height: calc(78 * var(--u-figma));
        background: #000000;
    }
    .atur-jadwal-page .info-kelas::before { left: calc(593 * var(--u-figma)); }
    .atur-jadwal-page .info-kelas::after { left: calc(790 * var(--u-figma)); }
    .atur-jadwal-page .info-kelas .ikon {
        display: flex;
        width: calc(78 * var(--u-figma));
        height: calc(71 * var(--u-figma));
        align-items: center;
        justify-content: center;
        border-radius: calc(20 * var(--u-figma));
        background: #e5f4f1;
        color: #0c6b53;
        font-size: calc(30 * var(--u-figma));
    }
    .atur-jadwal-page .info-kelas .nama { display: grid; gap: calc(5 * var(--u-figma)); padding-left: calc(20 * var(--u-figma)); }
    .atur-jadwal-page .info-kelas .nama strong { color: #182433; font-size: calc(16 * var(--u-figma)); font-weight: 700; }
    .atur-jadwal-page .info-kelas .nama small { color: #182433; font-size: calc(16 * var(--u-figma)); font-weight: 600; }
    .atur-jadwal-page .info-stat {
        display: flex;
        align-items: center;
        height: 100%;
        color: #182433;
    }
    .atur-jadwal-page .info-stat:nth-of-type(3) { grid-column: 3; }
    .atur-jadwal-page .info-stat:nth-of-type(4) { grid-column: 5; }
    .atur-jadwal-page .info-stat > i { color: #182433; font-size: calc(24 * var(--u-figma)); text-align: center; }
    .atur-jadwal-page .info-stat:nth-of-type(3) > i { width: calc(30 * var(--u-figma)); }
    .atur-jadwal-page .info-stat:nth-of-type(4) > i { width: calc(29 * var(--u-figma)); }
    .atur-jadwal-page .info-stat div { display: grid; gap: calc(3 * var(--u-figma)); text-align: left; }
    .atur-jadwal-page .info-stat:nth-of-type(3) div { margin-left: calc(25 * var(--u-figma)); }
    .atur-jadwal-page .info-stat:nth-of-type(4) div { margin-left: calc(24 * var(--u-figma)); }
    .atur-jadwal-page .info-stat small { color: #182433; font-size: calc(14 * var(--u-figma)); font-weight: 600; white-space: nowrap; }
    .atur-jadwal-page .info-stat strong { color: #182433; font-size: calc(20 * var(--u-figma)); font-weight: 700; }

    .atur-jadwal-page .period-card {
        position: relative;
        height: calc(190 * var(--u-figma));
        padding: calc(14 * var(--u-figma)) calc(24 * var(--u-figma)) 0;
    }
    .atur-jadwal-page .period-card::after {
        content: '';
        position: absolute;
        top: calc(11 * var(--u-figma));
        left: calc(525 * var(--u-figma));
        width: 2px;
        height: calc(168 * var(--u-figma));
        background: #000000;
    }
    .atur-jadwal-page .period-title { margin: 0 0 calc(19 * var(--u-figma)); color: #182433; font-size: calc(18 * var(--u-figma)); font-weight: 700; }
    .atur-jadwal-page .period-form { width: 100%; }

    .atur-jadwal-page .period-layout {
        display: block;
    }
    .atur-jadwal-page .period-fields {
        display: grid;
        grid-template-columns: calc(123 * var(--u-figma)) calc(123 * var(--u-figma)) calc(113 * var(--u-figma)) calc(114 * var(--u-figma));
        gap: calc(6 * var(--u-figma));
        width: calc(490 * var(--u-figma));
    }
    .atur-jadwal-page input[type="date"] {
        background-image: url("{{ asset('icons/figma/schedule-clock.svg') }}");
        background-repeat: no-repeat;
        background-position: right 6px center;
        background-size: calc(37 * var(--u-figma)) calc(37 * var(--u-figma));
        padding-right: calc(48 * var(--u-figma));
        font-size: calc(14 * var(--u-figma));
    }
    .atur-jadwal-page .period-fields .form-field:nth-child(2) input[type="date"] {
        background-size: calc(42 * var(--u-figma)) calc(42 * var(--u-figma));
    }
    .atur-jadwal-page input[type="date"]::-webkit-calendar-picker-indicator { opacity: 0; }

    .atur-jadwal-page .generate-controls { position: static; display: block; }
    .atur-jadwal-page .generate-controls .form-field {
        position: absolute;
        top: calc(64 * var(--u-figma));
        left: calc(536 * var(--u-figma));
        width: calc(99 * var(--u-figma));
    }
    .atur-jadwal-page .generate-controls .form-field label { white-space: nowrap; }
    .atur-jadwal-page .generate-controls .form-field .form-control {
        width: calc(88 * var(--u-figma));
        margin-left: calc(11 * var(--u-figma));
        font-size: calc(20 * var(--u-figma));
    }
    .atur-jadwal-page .generate-note {
        position: absolute;
        top: calc(144 * var(--u-figma));
        left: calc(536 * var(--u-figma));
        margin: 0;
        color: #182433;
        font-size: calc(11 * var(--u-figma));
        line-height: 1.3;
    }
    .atur-jadwal-page .btn-simpan,
    .atur-jadwal-page .btn-generate {
        position: absolute;
        min-width: 0;
        padding: 0;
        border-radius: calc(7 * var(--u-figma));
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: calc(6 * var(--u-figma));
        white-space: nowrap;
        overflow: hidden;
    }
    .atur-jadwal-page .btn-simpan {
        top: calc(88 * var(--u-figma));
        left: calc(641 * var(--u-figma));
        width: calc(142 * var(--u-figma));
        height: calc(51 * var(--u-figma));
        border: 1px solid #dce2e7;
        background: #eef1f4;
        color: #465362;
        font-size: calc(16 * var(--u-figma));
        padding-left: calc(18 * var(--u-figma));
        justify-content: flex-start;
    }
    .atur-jadwal-page .btn-simpan:hover { background: #e2e6ea; }
    .atur-jadwal-page .btn-generate {
        top: calc(87 * var(--u-figma));
        left: calc(794 * var(--u-figma));
        width: calc(186 * var(--u-figma));
        height: calc(57 * var(--u-figma));
        border: 0;
        background: #0c6b53;
        color: #fff;
        font-size: calc(14 * var(--u-figma));
    }
    .atur-jadwal-page .btn-generate:hover { background: #0a5a46; }

    .atur-jadwal-page .form-field { min-width: 0; }
    .atur-jadwal-page .form-field label {
        display: block;
        margin: 0 0 calc(4 * var(--u-figma));
        color: #182433;
        font-size: calc(13 * var(--u-figma));
        font-weight: 600;
    }
    .atur-jadwal-page .form-field .form-control {
        height: calc(51 * var(--u-figma));
        min-height: calc(51 * var(--u-figma));
        border: 1px solid #dce2e7;
        border-radius: calc(10 * var(--u-figma));
        font-size: calc(16 * var(--u-figma));
    }
    .atur-jadwal-page .form-field .form-control:disabled { background: #fff; color: #6b7280; cursor: not-allowed; }

    .atur-jadwal-page .modal-time-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
    .atur-jadwal-page .table-jadwal { min-height: calc(327 * var(--u-figma)); overflow: hidden; box-shadow: none; }
    .atur-jadwal-page .judul {
        display: flex;
        height: calc(77 * var(--u-figma));
        align-items: center;
        justify-content: space-between;
        gap: calc(14 * var(--u-figma));
        padding: 0 calc(21 * var(--u-figma)) 0 0;
    }
    .atur-jadwal-page .judul h6 { margin: 0; color: #182433; font-size: calc(20 * var(--u-figma)); font-weight: 700; }
    .atur-jadwal-page .btn-tambah {
        width: calc(228 * var(--u-figma));
        height: calc(57 * var(--u-figma));
        padding: 0;
        border: 0;
        border-radius: calc(7 * var(--u-figma));
        background: #0c6b53;
        color: #fff;
        font-size: calc(17 * var(--u-figma));
        font-weight: 600;
        white-space: nowrap;
    }
    .atur-jadwal-page .btn-tambah:hover { background: #0a5a46; }
    .atur-jadwal-page .table-scroll { width: 100%; overflow-x: auto; }
    .atur-jadwal-page .table-jadwal table { width: 100%; min-width: 680px; border-collapse: collapse; table-layout: fixed; }
    .atur-jadwal-page .table-jadwal thead th {
        height: calc(77 * var(--u-figma));
        padding: 0;
        background: #f1f7f5;
        color: #0c6b53;
        font-size: calc(20 * var(--u-figma));
        font-weight: 700;
        text-align: left;
        white-space: nowrap;
    }
    .atur-jadwal-page .table-jadwal thead th:nth-child(1) { width: 13.33%; }
    .atur-jadwal-page .table-jadwal thead th:nth-child(2) { width: 20.34%; }
    .atur-jadwal-page .table-jadwal thead th:nth-child(3) { width: 22.95%; }
    .atur-jadwal-page .table-jadwal thead th:nth-child(4) { width: 22.55%; }
    .atur-jadwal-page .table-jadwal thead th:nth-child(5) { width: 20.84%; }
    .atur-jadwal-page .table-jadwal tbody td {
        height: calc(66 * var(--u-figma));
        padding: 0 calc(12 * var(--u-figma));
        border-bottom: calc(2 * var(--u-figma)) solid #e9edf0;
        color: #182433;
        font-size: calc(16 * var(--u-figma));
        font-weight: 500;
        text-align: center;
        vertical-align: middle;
    }
    .atur-jadwal-page .table-jadwal tbody tr:last-child td { border-bottom: 0; }
    .atur-jadwal-page .pill-hari {
        display: inline-flex;
        min-width: calc(122 * var(--u-figma));
        height: calc(35 * var(--u-figma));
        align-items: center;
        justify-content: center;
        padding: 0 calc(10 * var(--u-figma));
        border-radius: calc(20 * var(--u-figma));
        background: #fee2e2;
        color: #000000;
        font-size: calc(16 * var(--u-figma));
        font-weight: 700;
    }
    .atur-jadwal-page .pill-hari.h-selasa { background: #DBE4FF; }
    .atur-jadwal-page .pill-hari.h-rabu { background: #FEF3C7; }
    .atur-jadwal-page .pill-hari.h-kamis { background: #DDF7E7; }
    .atur-jadwal-page .pill-hari.h-jumat { background: #FFE6D5; }
    .atur-jadwal-page .pill-hari.h-sabtu { background: #E9DDFC; }
    .atur-jadwal-page .pill-hari.h-minggu { background: #DDEFFC; }
    .atur-jadwal-page .aksi { display: flex; align-items: center; justify-content: center; gap: calc(10 * var(--u-figma)); }
    .atur-jadwal-page .aksi form { margin: 0; }
    .atur-jadwal-page .btn-edit,
    .atur-jadwal-page .btn-hapus {
        display: inline-flex;
        width: calc(55 * var(--u-figma));
        height: calc(44 * var(--u-figma));
        align-items: center;
        justify-content: center;
        border: 0;
        border-radius: calc(5 * var(--u-figma));
        font-size: calc(19 * var(--u-figma));
    }
    .atur-jadwal-page .btn-edit { background: #fef3c7; color: #fbbc05; }
    .atur-jadwal-page .btn-hapus { background: #fee2e2; color: #a51f23; }
    .atur-jadwal-page .kosong { padding: 25px !important; color: #6b7280 !important; text-align: center; }
    .atur-jadwal-page .page-alert { margin-bottom: 14px; padding: 12px 16px; border-radius: 8px; }
    .atur-jadwal-page .validation-list { margin: 0; padding-left: 20px; }
    .atur-jadwal-page .alert-error { border: 1px solid #fca5a5; background: #fef2f2; color: #b91c1c; }
    .atur-jadwal-page .alert-success { border: 1px solid #86efac; background: #f0fdf4; color: #166534; }
    .atur-jadwal-page .alert-danger { border: 1px solid #fca5a5; background: #fef2f2; color: #b91c1c; }

    @media (max-width: 800px) {
        .atur-jadwal-page { width: 100%; margin: 0; }
        .atur-jadwal-page .page-header { margin: 0 0 24px; }
        .atur-jadwal-page .period-layout { grid-template-columns: 1fr; }
        .atur-jadwal-page .period-fields { grid-template-columns: repeat(2, minmax(0, 1fr)); padding-right: 0; }
        .atur-jadwal-page .info-kelas { height: auto; grid-template-columns: 63px minmax(0, 1fr); gap: 8px 0; }
        .atur-jadwal-page .info-stat { grid-column: 1 / -1; min-height: 58px; justify-content: flex-start; padding-left: 10px; border-top: 1px solid #b8c2bd; border-left: 0; }
        .atur-jadwal-page .period-card { height: auto; }
        .atur-jadwal-page .period-card::after { display: none; }
        .atur-jadwal-page .generate-controls {
            padding: 14px 0 0;
            border-top: 1px solid #b8c2bd;
            margin-top: 12px;
        }
    }
    @media (max-width: 575.98px) {
        .atur-jadwal-page .page-header { gap: 12px; }
        .atur-jadwal-page .back-button { width: 48px; height: 48px; flex-basis: 48px; border-radius: 12px; font-size: 22px; }
        .atur-jadwal-page .page-title { font-size: 20px; }
        .atur-jadwal-page .page-subtitle { font-size: 12px; }
        .atur-jadwal-page .tab-bar { align-items: stretch; flex-direction: column; }
        .atur-jadwal-page .tabs { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .atur-jadwal-page .tab-item { width: auto; height: 42px; min-height: 42px; flex: 1 1 50%; padding: 0 8px; font-size: 12px; text-align: center; }
        .atur-jadwal-page .info-kelas { align-items: center; grid-template-columns: 48px minmax(0, 1fr); padding: 14px; }
        .atur-jadwal-page .info-kelas .ikon { width: 48px; height: 48px; flex-basis: 48px; font-size: 21px; }
        .atur-jadwal-page .info-kelas .nama { padding-left: 12px; }
        .atur-jadwal-page .info-stat { gap: 12px; }
        .atur-jadwal-page .period-card { padding: 16px; }
        .atur-jadwal-page .period-fields { grid-template-columns: 1fr; gap: 12px; }
        .atur-jadwal-page .generate-controls { grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 10px; }
        .atur-jadwal-page .btn-generate, .atur-jadwal-page .btn-simpan { width: 100%; }
        .atur-jadwal-page .generate-note { grid-column: auto; }
        .atur-jadwal-page .judul { align-items: flex-start; flex-direction: column; }
        .atur-jadwal-page .judul { height: auto; padding: 12px; }
        .atur-jadwal-page .btn-tambah { width: 100%; }
    }
</style>

<div class="atur-jadwal-page">

    @if ($errors->any())
        <div class="page-alert alert-error">
            <ul class="validation-list">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('success'))
        <div class="page-alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="page-alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="page-header">
        <a href="{{ url('/admin/jadwal') }}" class="back-button" aria-label="Kembali ke Kelola Jadwal">
            <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
        </a>
        <div>
            <h1 class="page-title">Jadwal {{ ucwords($kelas->nama_kelas) }}</h1>
            <p class="page-subtitle">Kelola data Jadwal TQA Darussalam</p>
        </div>
    </div>

    <div class="tab-bar">
        <div class="tabs">
            <a href="{{ url('/admin/jadwal/'.$kelas->id.'/atur') }}" class="tab-item {{ $tabAktif === 'pengaturan' ? 'aktif' : 'pasif' }}" @if ($tabAktif === 'pengaturan') aria-current="page" @endif>Pengaturan Jadwal</a>
            <a href="{{ $urlPertemuan }}" class="tab-item {{ $tabAktif === 'pertemuan' ? 'aktif' : 'pasif' }}" @if ($tabAktif === 'pertemuan') aria-current="page" @endif>Daftar Pertemuan ({{ $totalPertemuan }})</a>
        </div>
    </div>

    <div class="kartu info-kelas">
        <div class="ikon"><img src="{{ asset('icons/figma/conference-room.svg') }}" alt="" aria-hidden="true" style="display:block; width: calc(55 * var(--u-figma)); height: calc(55 * var(--u-figma)); object-fit: contain;"></div>
        <div class="nama">
            <strong>{{ strtoupper($kelas->nama_kelas) }}</strong>
            <small>{{ $kelas->ruangan ?: '-' }}</small>
        </div>
        <div class="info-stat">
            <i class="fa-solid fa-users" aria-hidden="true"></i>
            <div><small>Kapasitas</small><strong>{{ $kelas->kapasitas ?: '-' }}</strong></div>
        </div>
        <div class="info-stat">
            <i class="fa-solid fa-user" aria-hidden="true"></i>
            <div><small>Jumlah Santri</small><strong>{{ $jumlahSantri }}</strong></div>
        </div>
    </div>

    <div class="kartu period-card">
        <h2 class="period-title">Periode Pembelajaran</h2>
        <form id="formGenerate" class="period-form" action="{{ url('/admin/jadwal/'.$kelas->id.'/generate-pertemuan') }}" method="POST" onsubmit="return confirm('Generate jadwal pertemuan?')">
            @csrf
            <div class="period-layout">
                <div class="period-fields">
                    <div class="form-field">
                        <label for="tgl_mulai"><span style="color:#dc2626">*</span>Tanggal Mulai</label>
                        <input type="date" id="tgl_mulai" name="tgl_mulai" class="form-control" required>
                    </div>
                    <div class="form-field">
                        <label for="tgl_selesai">Tanggal Selesai</label>
                        <input type="date" id="tgl_selesai" name="tgl_selesai" class="form-control" required>
                    </div>
                    <div class="form-field">
                        <label for="jam_mulai">Jam Mulai</label>
                        <input type="time" id="jam_mulai" class="form-control">
                    </div>
                    <div class="form-field">
                        <label for="jam_selesai">Jam Selesai</label>
                        <input type="time" id="jam_selesai" class="form-control">
                    </div>
                </div>
                <div class="generate-controls">
                    <div class="form-field">
                        <label for="jumlah_pertemuan">Jumlah Pertemuan</label>
                        <input type="number" id="jumlah_pertemuan" name="jumlah_pertemuan" min="1" value="{{ old('jumlah_pertemuan', 16) }}" class="form-control" required>
                    </div>
                    <button type="submit" class="btn-generate"><i class="fa-solid fa-rotate" aria-hidden="true"></i> Generate Jadwal</button>
                    <button type="button" class="btn-simpan"><img src="{{ asset('icons/figma/save.svg') }}" alt="" aria-hidden="true" style="width: calc(37 * var(--u-figma)); height: auto; display: block;"> Simpan</button>
                    <p class="generate-note" id="generate-note">*Sistem akan membuat pertemuan otomatis.</p>
                </div>
            </div>
        </form>
    </div>

    <div class="kartu table-jadwal">
        <div class="judul">
            <h6>Jadwal Pembelajaran</h6>
            <button type="button" class="btn-tambah" id="btnTambah" data-bs-toggle="modal" data-bs-target="#tambahJadwalModal">+ Tambah Jadwal</button>
        </div>

        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>Hari</th>
                        <th>Waktu</th>
                        <th>Mata Pelajaran</th>
                        <th>Guru Pengajar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($jadwals as $j)
                        <tr>
                            <td><span class="pill-hari h-{{ strtolower($j->hari) }}">{{ strtoupper($j->hari) }}</span></td>
                            <td>{{ $jam($j->waktu_mulai) }} - {{ $jam($j->waktu_selesai) }}</td>
                            <td>{{ $j->mata_pelajaran }}</td>
                            <td>{{ $j->guru }}</td>
                            <td>
                                <div class="aksi">
                                    <button type="button" class="btn-edit edit-jadwal-btn" title="Ubah"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editJadwalModal"
                                        data-id="{{ $j->id }}"
                                        data-hari="{{ $j->hari }}"
                                        data-mulai="{{ substr($j->waktu_mulai, 0, 5) }}"
                                        data-selesai="{{ substr($j->waktu_selesai, 0, 5) }}"
                                        data-mapel="{{ $j->mata_pelajaran }}"
                                        data-guru="{{ $j->guru }}">
                                        <img src="{{ asset('icons/figma/edit.svg') }}" alt="" aria-hidden="true" style="width: calc(34 * var(--u-figma)); height: auto; display: block;">
                                    </button>
                                    <form action="{{ $urlDestroy }}/{{ $j->id }}" method="POST"
                                          onsubmit="return confirm('Hapus jadwal ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-hapus" title="Hapus"><img src="{{ asset('icons/figma/hapus.svg') }}" alt="" aria-hidden="true" style="width: calc(27 * var(--u-figma)); height: auto; display: block;"></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="kosong">Belum ada jadwal. Klik "Tambah Jadwal" untuk mulai.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

<!-- MODAL TAMBAH JADWAL -->
<div class="modal fade" id="tambahJadwalModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Tambah Jadwal</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="{{ url('/admin/jadwal') }}" method="POST">
          @csrf
          <input type="hidden" name="kelas" value="{{ $kelas->nama_kelas }}">
          <div class="modal-body">
              <div class="mb-3">
                  <label class="form-label">Mata Pelajaran</label>
                  <select name="mata_pelajaran" class="form-select" required>
                      @foreach($mapels as $mapel)
                        <option value="{{ $mapel->nama }}">{{ ucfirst($mapel->nama) }}</option>
                      @endforeach
                  </select>
              </div>
              <div class="mb-3">
                  <label class="form-label">Guru Pengajar</label>
                  <select name="guru" class="form-select" required>
                      @foreach($gurus as $guru)
                          <option value="{{ $guru->name }}">{{ $guru->name }}</option>
                      @endforeach
                  </select>
              </div>
              <div class="mb-3">
                  <label class="form-label">Hari</label>
                  <select name="hari" class="form-select" required>
                      <option value="Senin">Senin</option>
                      <option value="Selasa">Selasa</option>
                      <option value="Rabu">Rabu</option>
                      <option value="Kamis">Kamis</option>
                      <option value="Jumat">Jumat</option>
                      <option value="Sabtu">Sabtu</option>
                      <option value="Minggu">Minggu</option>
                  </select>
              </div>
              <div class="modal-time-grid">
                  <div class="mb-3">
                      <label class="form-label">Jam Mulai</label>
                      <input type="time" name="waktu_mulai" class="form-control" required>
                  </div>
                  <div class="mb-3">
                      <label class="form-label">Jam Selesai</label>
                      <input type="time" name="waktu_selesai" class="form-control" required>
                  </div>
              </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-success" style="background-color: #0b6b4f;">Simpan</button>
          </div>
      </form>
    </div>
  </div>
</div>

<!-- MODAL EDIT JADWAL -->
<div class="modal fade" id="editJadwalModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Jadwal</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="formEditJadwal" method="POST">
          @csrf
          @method('PUT')
          <input type="hidden" name="kelas" id="edit_kelas" value="">
          <div class="modal-body">
              <div class="mb-3">
                  <label class="form-label">Mata Pelajaran</label>
                  <select name="mata_pelajaran" id="edit_mata_pelajaran" class="form-select" required>
                      @foreach($mapels as $mapel)
                          <option value="{{ $mapel->nama }}">{{ $mapel->nama }}</option>
                      @endforeach
                  </select>
              </div>
              <div class="mb-3">
                  <label class="form-label">Guru Pengajar</label>
                  <select name="guru" id="edit_guru" class="form-select" required>
                      @foreach($gurus as $guru)
                          <option value="{{ $guru->name }}">{{ $guru->name }}</option>
                      @endforeach
                  </select>
              </div>
              <div class="mb-3">
                  <label class="form-label">Hari</label>
                  <select name="hari" id="edit_hari" class="form-select" required>
                      <option value="Senin">Senin</option>
                      <option value="Selasa">Selasa</option>
                      <option value="Rabu">Rabu</option>
                      <option value="Kamis">Kamis</option>
                      <option value="Jumat">Jumat</option>
                      <option value="Sabtu">Sabtu</option>
                      <option value="Minggu">Minggu</option>
                  </select>
              </div>
              <div class="modal-time-grid">
                  <div class="mb-3">
                      <label class="form-label">Jam Mulai</label>
                      <input type="time" name="waktu_mulai" id="edit_waktu_mulai" class="form-control" required>
                  </div>
                  <div class="mb-3">
                      <label class="form-label">Jam Selesai</label>
                      <input type="time" name="waktu_selesai" id="edit_waktu_selesai" class="form-control" required>
                  </div>
              </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-success" style="background-color: #0b6b4f;">Update Jadwal</button>
          </div>
      </form>
    </div>
  </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const editButtons = document.querySelectorAll('.edit-jadwal-btn');
    editButtons.forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const mapel = this.getAttribute('data-mapel');
            const guru = this.getAttribute('data-guru');
            const hari = this.getAttribute('data-hari');
            const mulai = this.getAttribute('data-mulai');
            const selesai = this.getAttribute('data-selesai');

            document.getElementById('formEditJadwal').action = '/admin/jadwal/' + id;
            document.getElementById('edit_mata_pelajaran').value = mapel;
            document.getElementById('edit_guru').value = guru;
            document.getElementById('edit_hari').value = hari;
            document.getElementById('edit_waktu_mulai').value = mulai;
            document.getElementById('edit_waktu_selesai').value = selesai;
        });
    });

    document.getElementById('btnSimpanPeriode')?.addEventListener('click', function () {
        document.getElementById('formGenerate').submit();
    });
});

['mulai', 'selesai'].forEach(function (jenis) {
    const el = document.getElementById('jam_' + jenis);
    if (el) {
        el.addEventListener('input', function () {
            const tujuan = document.querySelector('input[name="waktu_' + jenis + '"]:not([id])');
            if (tujuan) tujuan.value = this.value;
        });
    }
});
</script>
</div>
@endsection