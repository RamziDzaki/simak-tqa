@extends('layouts.app')

@section('content')
<style>
    .jadwal-page {
        font-family: var(--font-family-base);
        padding: calc(24 * var(--u-figma));
        background: #f5f7f6;
        min-height: 100vh;
    }

    .jadwal-page .page-header {
        display: flex;
        align-items: center;
        gap: calc(20 * var(--u-figma));
        margin-bottom: calc(28 * var(--u-figma));
    }
    .jadwal-page .page-header .icon-box {
        width: calc(82.5 * var(--u-figma));
        height: calc(82.5 * var(--u-figma));
        flex: 0 0 auto;
        background: #dcfce7;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #005c4b;
        font-size: calc(40 * var(--u-figma));
    }
    .jadwal-page .page-header h2 {
        margin: 0;
        color: #000;
        font-size: calc(32 * var(--u-figma));
        font-weight: 700;
        line-height: 1.2;
    }
    .jadwal-page .page-header p {
        margin: calc(4 * var(--u-figma)) 0 0;
        color: #000;
        font-size: calc(20 * var(--u-figma));
        font-weight: 600;
    }

    .jadwal-page .section-title {
        margin: 0 0 calc(18 * var(--u-figma));
        color: #000;
        font-size: calc(25 * var(--u-figma));
        font-weight: 600;
        line-height: 1;
    }

    /* Baris filter: semua dalam 1 baris, search & select boleh menyusut */
    .jadwal-page .filter-row {
        display: flex;
        align-items: center;
        gap: calc(14 * var(--u-figma));
        flex-wrap: nowrap;
        margin-bottom: calc(24 * var(--u-figma));
        width: 100%;
    }
    .jadwal-page .search-wrap {
        position: relative;
        display: inline-flex;
        align-items: center;
        flex: 1 1 auto;
        min-width: 0;
        max-width: calc(383 * var(--u-figma));
        height: calc(57 * var(--u-figma));
        border-radius: calc(10 * var(--u-figma));
        background: #fff;
        border: 1px solid #B2B2B2;
        box-sizing: border-box;
    }
    .jadwal-page .search-submit {
        position: absolute;
        left: calc(10 * var(--u-figma));
        top: 50%;
        transform: translateY(-50%);
        width: calc(41 * var(--u-figma));
        height: calc(41 * var(--u-figma));
        padding: 0;
        border: 0;
        border-radius: calc(6 * var(--u-figma));
        background: transparent;
        color: #777171;
        font-size: calc(22 * var(--u-figma));
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }
    .jadwal-page .search-submit:hover {
        color: #005c4b;
        background: #f1f5f3;
    }
    .jadwal-page .search-input {
        width: 100%;
        height: 100%;
        padding: 0 calc(14 * var(--u-figma)) 0 calc(63 * var(--u-figma));
        border: none;
        border-radius: calc(10 * var(--u-figma));
        background: transparent;
        color: #111;
        font-size: calc(16 * var(--u-figma));
        font-weight: 500;
        font-family: var(--font-family-base);
        box-shadow: none;
    }
    .jadwal-page .search-input::placeholder {
        color: #777171;
        opacity: 1;
        font-weight: 500;
    }
    .jadwal-page .search-input:focus { outline: none; box-shadow: none; }

    .jadwal-page .filter-select {
        flex: 0 1 calc(196 * var(--u-figma));
        min-width: 0;
        width: calc(196 * var(--u-figma));
        height: calc(57 * var(--u-figma));
        padding: 0 calc(40 * var(--u-figma)) 0 calc(14 * var(--u-figma));
        border: 1px solid #B2B2B2;
        border-radius: calc(10 * var(--u-figma));
        background-color: #fff;
        color: #111;
        font-size: calc(16 * var(--u-figma));
        font-weight: 500;
        font-family: var(--font-family-base);
        appearance: none;
        -webkit-appearance: none;
        background-image: url("{{ asset('icons/figma/chevron-topbar.svg') }}");
        background-repeat: no-repeat;
        background-position: right calc(14 * var(--u-figma)) center;
        background-size: calc(24 * var(--u-figma)) calc(12 * var(--u-figma));
        box-shadow: none;
    }
    .jadwal-page .filter-select:focus { outline: none; box-shadow: none; }

    .jadwal-page .btn-cari {
        flex: 0 0 auto;
        height: calc(57 * var(--u-figma));
        padding: 0 calc(20 * var(--u-figma));
        border: none;
        border-radius: calc(7 * var(--u-figma));
        background: #005c4b;
        color: #fff;
        font-size: calc(16 * var(--u-figma));
        font-weight: 600;
        cursor: pointer;
        white-space: nowrap;
    }
    .jadwal-page .btn-cari:hover { background: #004a3d; }

    .jadwal-page .btn-tambah-jadwal {
        flex: 0 0 auto;
        margin-left: auto;
        height: calc(57 * var(--u-figma));
        padding: 0 calc(20 * var(--u-figma));
        border: none;
        border-radius: calc(7 * var(--u-figma));
        background: #005c4b;
        color: #fff;
        font-size: calc(16 * var(--u-figma));
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: calc(8 * var(--u-figma));
        white-space: nowrap;
        cursor: pointer;
    }
    .jadwal-page .btn-tambah-jadwal:hover { background: #004a3d; }

    /* Card kelas */
    .jadwal-page .class-card {
        margin-bottom: calc(16 * var(--u-figma));
        padding: calc(22 * var(--u-figma)) calc(18 * var(--u-figma));
        display: flex;
        align-items: center;
        gap: calc(18 * var(--u-figma));
        border: 1px solid #d5efdc;
        border-radius: calc(10 * var(--u-figma));
        background: #fff;
        box-shadow: 0 3px 5px rgba(0, 100, 60, .32);
    }
    .jadwal-page .class-card .left {
        display: flex;
        align-items: center;
        gap: calc(16 * var(--u-figma));
        flex: 1 1 auto;
        min-width: 0;
    }
    .jadwal-page .class-icon {
        width: calc(58 * var(--u-figma));
        height: calc(58 * var(--u-figma));
        flex: 0 0 calc(58 * var(--u-figma));
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #DCFCE7;
        color: #005C4B;
        font-size: calc(28 * var(--u-figma));
    }
    .jadwal-page .class-info h5 {
        margin: 0 0 calc(5 * var(--u-figma));
        color: #111;
        font-size: calc(16 * var(--u-figma));
        font-weight: 700;
    }
    .jadwal-page .class-details {
        display: grid;
        gap: calc(2 * var(--u-figma));
        color: #111;
        font-size: calc(11 * var(--u-figma));
        font-weight: 600;
        line-height: 1.3;
    }
    .jadwal-page .class-detail {
        display: flex;
        align-items: center;
        gap: calc(6 * var(--u-figma));
    }
    .jadwal-page .class-detail i {
        width: calc(14 * var(--u-figma));
        flex: 0 0 calc(14 * var(--u-figma));
        text-align: center;
        font-size: calc(11 * var(--u-figma));
    }
    .jadwal-page .class-details-top {
        display: flex;
        flex-wrap: wrap;
        column-gap: calc(18 * var(--u-figma));
        row-gap: calc(3 * var(--u-figma));
    }
    .jadwal-page .class-actions { flex: 0 0 calc(244 * var(--u-figma)); }
    .jadwal-page .badge-pertemuan {
        width: fit-content;
        display: flex;
        align-items: center;
        gap: calc(6 * var(--u-figma));
        margin: 0 0 calc(7 * var(--u-figma)) auto;
        padding: calc(5 * var(--u-figma)) calc(12 * var(--u-figma));
        border-radius: 20px;
        background: #DCFCE7;
        color: #005C4B;
        font-size: calc(11 * var(--u-figma));
        font-weight: 700;
        white-space: nowrap;
    }
    .jadwal-page .action-row {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: calc(6 * var(--u-figma));
    }
    .jadwal-page .btn-icon {
        width: calc(44 * var(--u-figma));
        height: calc(35 * var(--u-figma));
        flex: 0 0 calc(44 * var(--u-figma));
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 0;
        border-radius: calc(4 * var(--u-figma));
        font-size: calc(18 * var(--u-figma));
        cursor: pointer;
        text-decoration: none;
    }
    .jadwal-page .btn-edit { background: #FEEDCF; color: #E98800; }
    .jadwal-page .btn-delete { background: #FEE2E2; color: #B91C1C; }
    .jadwal-page .btn-atur {
        min-height: calc(35 * var(--u-figma));
        padding: calc(7 * var(--u-figma)) calc(12 * var(--u-figma));
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: calc(8 * var(--u-figma));
        border: 1px solid #005C4B;
        border-radius: calc(6 * var(--u-figma));
        background: #fff;
        color: #111;
        font-size: calc(12 * var(--u-figma));
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
    }
    .jadwal-page .btn-atur:hover { background: #005C4B; color: #fff; }

    @media (max-width: 767.98px) {
        .jadwal-page .filter-row { flex-wrap: wrap; }
        .jadwal-page .search-wrap,
        .jadwal-page .filter-select,
        .jadwal-page .btn-tambah-jadwal { flex: 1 1 100%; width: 100%; margin-left: 0; }
        .jadwal-page .class-card { flex-direction: column; align-items: flex-start; }
        .jadwal-page .class-actions { width: 100%; flex-basis: auto; }
    }
</style>

<div class="jadwal-page">

    @if(session('error'))
        <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
    @endif
    @if(session('success'))
        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
    @endif

    <div class="page-header">
        <div class="icon-box"><i class="fa-regular fa-calendar-check"></i></div>
        <div>
            <h2>Kelola Jadwal</h2>
            <p>Kelola data Jadwal TQA Darussalam</p>
        </div>
    </div>

    <h3 class="section-title">Daftar Kelas</h3>

    <form method="GET" action="{{ url('/admin/jadwal') }}" class="filter-row">
        <div class="search-wrap">
            <button type="submit" class="search-submit" aria-label="Cari">
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>
            <input type="text" name="q" value="{{ request('q') }}" class="search-input" placeholder="Cari Kelas...">
        </div>

        <select name="mapel" class="filter-select" onchange="this.form.submit()">
            <option value="">Semua Mapel</option>
            @foreach($mapelList ?? [] as $m)
                <option value="{{ $m }}" {{ request('mapel') == $m ? 'selected' : '' }}>{{ $m }}</option>
            @endforeach
        </select>

        <button type="submit" class="btn-cari">Cari</button>

        <button type="button" class="btn-tambah-jadwal" data-bs-toggle="modal" data-bs-target="#tambahJadwalModal">
            <i class="fa-solid fa-plus"></i> Tambah Jadwal baru
        </button>
    </form>

    @forelse ($kelas as $item)
        <article class="class-card">
            <div class="left">
                <div class="class-icon"><i class="fa-solid fa-door-open"></i></div>
                <div class="class-info">
                    <h5>{{ strtoupper($item->nama_kelas) }}</h5>
                    <div class="class-details">
                        <div class="class-details-top">
                            <span class="class-detail"><i class="fa-solid fa-users"></i> Kapasitas: {{ $item->kapasitas }}</span>
                            <span class="class-detail"><i class="fa-solid fa-user-group"></i> Jumlah Santri: {{ $item->jumlah_santri ?? 0 }}</span>
                        </div>
                        <div class="class-detail">
                            <i class="fa-solid fa-location-dot"></i>
                            <em>
                                @if($item->ruangan)
                                    {{ $item->ruangan }} (Dalam Masjid)
                                @else
                                    Belum diatur
                                @endif
                            </em>
                        </div>
                        <div class="class-detail"><i class="fa-solid fa-book"></i> Mapel: {{ $item->mata_pelajaran ?? '-' }}</div>
                        <div class="class-detail"><i class="fa-solid fa-user"></i> Guru: {{ $item->guru ?? '-' }}</div>
                    </div>
                </div>
            </div>

            <div class="class-actions">
                <div class="badge-pertemuan">
                    <i class="fa-solid fa-calendar-day"></i>
                    {{ $item->jumlah_pertemuan ?? 0 }} Pertemuan
                </div>
                <div class="action-row">
                    <a href="{{ url('/admin/kelas/'.$item->id.'/edit') }}" class="btn-icon btn-edit" title="Edit Kelas">
                        <i class="fa-solid fa-pencil"></i>
                    </a>
                    <form action="{{ url('/admin/kelas/'.$item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kelas ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-icon btn-delete" title="Hapus Kelas">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </form>
                    <a href="{{ url('/admin/jadwal/'.$item->id.'/atur') }}" class="btn-atur">
                        Atur Jadwal <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </article>
    @empty
        <div class="alert alert-info">Belum ada data kelas. Silakan tambah kelas terlebih dahulu di menu Kelola Kelas.</div>
    @endforelse

</div>

<!-- Modal Tambah Jadwal Baru -->
<div class="modal fade" id="tambahJadwalModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Tambah Jadwal Baru</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="{{ url('/admin/jadwal') }}" method="POST">
          @csrf
          <div class="modal-body">
              <div class="mb-3">
                  <label class="form-label">Kelas</label>
                  <select name="kelas_id" class="form-select" required>
                      @foreach($kelas as $item)
                          <option value="{{ $item->id }}">{{ $item->nama_kelas }}</option>
                      @endforeach
                  </select>
              </div>
              <div class="mb-3">
                  <label class="form-label">Mata Pelajaran</label>
                  <select name="mata_pelajaran" class="form-select" required>
                      @foreach($mapelList ?? [] as $m)
                          <option value="{{ $m }}">{{ $m }}</option>
                      @endforeach
                  </select>
              </div>
              <div class="mb-3">
                  <label class="form-label">Guru</label>
                  <input type="text" name="guru" class="form-control" required>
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
                  </select>
              </div>
              <div class="mb-3">
                  <label class="form-label">Waktu Mulai</label>
                  <input type="time" name="waktu_mulai" class="form-control" required>
              </div>
              <div class="mb-3">
                  <label class="form-label">Waktu Selesai</label>
                  <input type="time" name="waktu_selesai" class="form-control" required>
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

@endsection