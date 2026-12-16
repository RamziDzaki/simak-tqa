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
    .atur-jadwal-page {
        width: calc(100% - 5px);
        min-width: 0;
        margin: -8px 0 0 16px;
        color: #111;
    }
    .atur-jadwal-page .page-header {
        display: flex;
        align-items: center;
        gap: 20px;
        margin: 0 0 40px -5px;
    }
    .atur-jadwal-page .back-button {
        display: flex;
        width: 63px;
        height: 57px;
        flex: 0 0 63px;
        align-items: center;
        justify-content: center;
        border-radius: 15px;
        background: #DCFCE7;
        color: #005C4B;
        font-size: 30px;
        text-decoration: none;
    }
    .atur-jadwal-page .back-button:hover { background: #c9f5d6; color: #005C4B; }
    .atur-jadwal-page .page-title { margin: 0; font-size: 24px; font-weight: 700; line-height: 1.2; }
    .atur-jadwal-page .page-subtitle { margin: 3px 0 0; color: #111; font-size: 15px; font-weight: 600; }
    .atur-jadwal-page .tab-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 12px;
    }
    .atur-jadwal-page .tabs { display: flex; flex-wrap: wrap; gap: 0; }
    .atur-jadwal-page .tab-item {
        display: inline-flex;
        width: 213px;
        height: 46px;
        flex: 0 0 213px;
        align-items: center;
        justify-content: center;
        padding: 0 10px;
        border-radius: 0;
        background: #CDF0EA;
        color: #005C4B;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
    }
    .atur-jadwal-page .tab-item:first-child { border-radius: 7px 0 0 7px; }
    .atur-jadwal-page .tab-item:last-child { border-radius: 0 7px 7px 0; }
    .atur-jadwal-page .tab-item.aktif { background: #005C4B; color: #fff; }
    .atur-jadwal-page .kartu {
        margin-bottom: 15px;
        border: 1px solid #DCFCE7;
        border-radius: 10px;
        background: #fff;
        box-shadow: 0 2px 4px rgba(0, 92, 75, .17);
    }
    .atur-jadwal-page .info-kelas {
        display: grid;
        grid-template-columns: 63px minmax(0, 1fr) 160px 141px;
        height: 94px;
        min-height: 94px;
        align-items: center;
        gap: 0;
        padding: 13px 26px;
    }
    .atur-jadwal-page .info-kelas .ikon {
        display: flex;
        width: 63px;
        height: 57px;
        flex: 0 0 63px;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        background: #DCFCE7;
        color: #005C4B;
        font-size: 27px;
    }
    .atur-jadwal-page .info-kelas .nama { display: grid; gap: 5px; padding-left: 16px; }
    .atur-jadwal-page .info-kelas .nama strong { font-size: 14px; font-weight: 700; }
    .atur-jadwal-page .info-kelas .nama small { color: #111; font-size: 12px; font-weight: 600; }
    .atur-jadwal-page .info-stat {
        display: flex;
        height: 63px;
        align-items: center;
        justify-content: center;
        gap: 16px;
        border-left: 1px solid #aeb5b2;
        color: #111;
    }
    .atur-jadwal-page .info-stat > i { color: #111; font-size: 21px; }
    .atur-jadwal-page .info-stat div { display: grid; gap: 3px; text-align: center; }
    .atur-jadwal-page .info-stat small { font-size: 11px; font-weight: 600; }
    .atur-jadwal-page .info-stat strong { font-size: 16px; font-weight: 700; }

    .atur-jadwal-page .period-card {
        position: relative;
        height: auto;
        padding: 15px 19px 18px;
    }
    .atur-jadwal-page .period-card::after {
        position: absolute;
        top: 8px;
        bottom: 8px;
        right: 348px;
        border-left: 1px solid #b8c2bd;
        content: "";
    }
    .atur-jadwal-page .period-title { margin: 0 0 16px; font-size: 15px; font-weight: 700; }
    .atur-jadwal-page .period-form { width: 100%; }

    .atur-jadwal-page .period-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 340px;
        gap: 0;
        align-items: end;
    }
    .atur-jadwal-page .period-fields {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 8px;
        padding-right: 16px;
    }

    .atur-jadwal-page .generate-controls {
        display: grid;
        grid-template-columns: 62px 96px minmax(0, 1fr);
        align-items: end;
        gap: 8px;
        padding-left: 16px;
    }
    .atur-jadwal-page .generate-controls .form-field label { white-space: nowrap; }
    .atur-jadwal-page .generate-note {
        grid-column: 1 / -1;
        margin: 4px 0 0;
        color: #111;
        font-size: 10px;
        line-height: 1.3;
    }
    .atur-jadwal-page .btn-simpan,
    .atur-jadwal-page .btn-generate {
        width: 100%;
        min-width: 0;
        height: 41px;
        padding: 0 6px;
        border: 0;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        white-space: nowrap;
        overflow: hidden;
    }
    .atur-jadwal-page .btn-simpan { background: #A5ACA7; color: #fff; }
    .atur-jadwal-page .btn-simpan:hover { background: #8f9691; }
    .atur-jadwal-page .btn-generate { background: #005C4B; color: #fff; }
    .atur-jadwal-page .btn-generate:hover { background: #004b3d; }

    .atur-jadwal-page .form-field { min-width: 0; }
    .atur-jadwal-page .form-field label {
        display: block;
        margin: 0 0 4px;
        color: #111;
        font-size: 11px;
        font-weight: 600;
    }
    .atur-jadwal-page .form-field .form-control {
        height: 41px;
        min-height: 41px;
        border-color: #cbd5d1;
        border-radius: 7px;
        font-size: 13px;
    }
    .atur-jadwal-page .form-field .form-control:disabled { background: #fff; color: #6b7280; cursor: not-allowed; }

    .atur-jadwal-page .modal-time-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
    .atur-jadwal-page .table-jadwal { min-height: 264px; overflow: hidden; }
    .atur-jadwal-page .judul {
        display: flex;
        height: 62px;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 8px 16px 8px 8px;
    }
    .atur-jadwal-page .judul h6 { margin: 0; font-size: 16px; font-weight: 700; }
    .atur-jadwal-page .btn-tambah {
        width: 184px;
        height: 46px;
        padding: 0 12px;
        border: 0;
        border-radius: 7px;
        background: #005C4B;
        color: #fff;
        font-size: 14px;
        font-weight: 600;
        white-space: nowrap;
    }
    .atur-jadwal-page .btn-tambah:hover { background: #004b3d; }
    .atur-jadwal-page .table-scroll { width: 100%; overflow-x: auto; }
    .atur-jadwal-page .table-jadwal table { width: 100%; min-width: 680px; border-collapse: collapse; }
    .atur-jadwal-page .table-jadwal thead th {
        height: 60px;
        padding: 10px 12px;
        background: #E6EFEA;
        color: #111;
        font-size: 16px;
        font-weight: 700;
        text-align: center;
        white-space: nowrap;
    }
    .atur-jadwal-page .table-jadwal tbody td {
        height: 54px;
        padding: 7px 12px;
        border-bottom: 1px solid #c8c8c8;
        color: #222;
        font-size: 13px;
        font-weight: 500;
        text-align: center;
        vertical-align: middle;
    }
    .atur-jadwal-page .table-jadwal tbody tr:last-child td { border-bottom: 0; }
    .atur-jadwal-page .pill-hari {
        display: inline-flex;
        min-width: 99px;
        height: 28px;
        align-items: center;
        justify-content: center;
        padding: 0 10px;
        border-radius: 20px;
        background: #F9DDFC;
        color: #111;
        font-size: 12px;
        font-weight: 700;
    }
    .atur-jadwal-page .pill-hari.h-selasa { background: #DBE4FF; }
    .atur-jadwal-page .pill-hari.h-rabu { background: #FEF3C7; }
    .atur-jadwal-page .pill-hari.h-kamis { background: #DDF7E7; }
    .atur-jadwal-page .pill-hari.h-jumat { background: #FFE6D5; }
    .atur-jadwal-page .pill-hari.h-sabtu { background: #E9DDFC; }
    .atur-jadwal-page .pill-hari.h-minggu { background: #DDEFFC; }
    .atur-jadwal-page .aksi { display: flex; align-items: center; justify-content: center; gap: 7px; }
    .atur-jadwal-page .aksi form { margin: 0; }
    .atur-jadwal-page .btn-edit,
    .atur-jadwal-page .btn-hapus {
        display: inline-flex;
        width: 44px;
        height: 34px;
        align-items: center;
        justify-content: center;
        border: 0;
        border-radius: 4px;
        font-size: 19px;
    }
    .atur-jadwal-page .btn-edit { background: #FFF0D0; color: #FF9800; }
    .atur-jadwal-page .btn-hapus { background: #FFE1E1; color: #FF2020; }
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
        <div class="ikon"><i class="fa-solid fa-door-open" aria-hidden="true"></i></div>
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
                    <button type="button" class="btn-simpan" id="<button type="button" class="btn-simpan" id="btnSimpanPeriode" disabled title="Fitur belum tersedia">">
                        <i class="fa-regular fa-floppy-disk" aria-hidden="true"></i> Simpan
                    </button>
                    <button type="submit" class="btn-generate"><i class="fa-solid fa-rotate" aria-hidden="true"></i> Generate Jadwal</button>
                    <p class="generate-note" id="generate-note">*Sistem akan membuat pertemuan otomatis.</p>
                </div>
            </div>
        </form>
    </div>

    <div class="kartu table-jadwal">
        <div class="judul">
            <h6>Jadwal Pembelajaran</h6>
            <button type="button" class="btn-tambah" id="btnTambah" data-bs-toggle="modal" data-bs-target="#tambahJadwalModal"><i class="fa-solid fa-plus" aria-hidden="true"></i> Tambah Jadwal</button>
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
                                        <i class="fa-solid fa-pen"></i>
                                    </button>
                                    <form action="{{ $urlDestroy }}/{{ $j->id }}" method="POST"
                                          onsubmit="return confirm('Hapus jadwal ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-hapus" title="Hapus"><i class="fa-solid fa-trash"></i></button>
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