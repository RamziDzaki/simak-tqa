@extends('layouts.app')

@section('content')
<style>
    .jadwal-admin-page { padding-bottom: 30px; font-family: var(--font-family-base); }

    /* Desktop - 9: ikon header di x=393, judul di x=493 */
    .jadwal-admin-page .admin-page-head {
        gap: calc(1 * var(--u-figma));
        margin-left: calc(-22 * var(--u-figma));
    }

    .jadwal-admin-page .section-heading {
        margin: 0 0 27px 5px;
    }
    .jadwal-admin-page .section-heading h3 {
        margin: 0;
        color: #182433;
        font-family: 'Poppins', var(--font-family-base);
        font-size: 25px;
        font-weight: 600;
        line-height: 1;
    }

    /* Baris filter: semua dalam satu baris, search & select boleh menyusut */
    .jadwal-admin-page .filter-row {
        display: flex;
        align-items: center;
        gap: 9px;
        margin: 0 0 33px;
        flex-wrap: nowrap;
    }
    .jadwal-admin-page .search-wrap {
        position: relative;
        display: inline-flex;
        align-items: center;
        flex: 1 1 200px;
        min-width: 0;
        max-width: 383px;
        box-sizing: border-box;
    }
    .jadwal-admin-page .search-submit {
        position: absolute;
        left: 19px;
        top: 50%;
        transform: translateY(-50%);
        width: 41px;
        height: 41px;
        padding: 0;
        border: none;
        border-radius: 6px;
        background: transparent;
        color: #465362;
        font-size: 20px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }
    .jadwal-admin-page .search-submit img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: contain;
    }
    .jadwal-admin-page .search-submit:hover {
        color: #0c6b53;
        background-color: #f1f5f3;
    }
    .jadwal-admin-page .search-input {
        width: 100%;
        height: 100%;
        padding: 0 14px 0 63px;
        border: none;
        border-radius: 10px;
        background: transparent;
        color: #111;
        font-family: 'Poppins', var(--font-family-base);
        font-size: 16px;
        font-weight: 500;
        line-height: 1;
        box-shadow: none;
    }
    .jadwal-admin-page .search-input::placeholder {
        color: #647182;
        opacity: 1;
        font-weight: 500;
        font-size: 16px;
        line-height: 1;
    }
    .jadwal-admin-page .search-input:focus {
        outline: none;
        box-shadow: none;
    }

    .jadwal-admin-page .filter-select {
        flex: 0 1 191px;
        min-width: 0;
        max-width: 191px;
        padding: 0 36px 0 12px;
        color: #647182;
        font-weight: 500;
        appearance: none;
        -webkit-appearance: none;
        background-image: url("{{ asset('icons/figma/chevron-topbar.svg') }}");
        background-repeat: no-repeat;
        background-position: right 12px center;
        background-size: 24px 12px;
        box-shadow: none;
    }
    .jadwal-admin-page .filter-select:focus {
        outline: none;
        box-shadow: none;
    }

    .jadwal-admin-page .btn-cari {
        flex: 0 0 62px;
        width: 62px;
    }

    .jadwal-admin-page .btn-tambah {
        flex: 0 0 228px;
        width: 228px;
        margin-left: auto;
    }

    .jadwal-admin-page .class-list { margin: 0 0 0 5px; }

    .jadwal-admin-page .class-card {
        min-height: 181px;
        margin-bottom: 16px;
        padding: 24px 48px 24px 8px;
        display: flex;
        align-items: center;
        gap: 18px;
        border: 1px solid #dce2e7;
    }
    .jadwal-admin-page .class-card .left {
        display: flex;
        align-items: center;
        gap: 9px;
        flex: 1 1 auto;
        min-width: 0;
    }
    .jadwal-admin-page .class-icon {
        width: 85px;
        height: 85px;
        flex: 0 0 85px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #e5f4f1;
        color: #0c6b53;
        font-size: 2.2rem;
    }
    .jadwal-admin-page .class-icon img {
        display: block;
        width: 55px;
        height: 55px;
        object-fit: contain;
    }
    .jadwal-admin-page .class-info { min-width: 0; }
    .jadwal-admin-page .class-info h5 {
        margin: 0 0 5px;
        color: #182433;
        font-size: 20px;
        font-weight: 700;
    }
    .jadwal-admin-page .class-details {
        display: grid;
        gap: 2px;
        padding-left: 27px;
        color: #182433;
        font-size: 11px;
        font-weight: 600;
        line-height: 1.3;
    }
    .jadwal-admin-page .class-detail {
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .jadwal-admin-page .class-detail i {
        width: 14px;
        flex: 0 0 14px;
        text-align: center;
        font-size: 11px;
    }
    .jadwal-admin-page .class-details-top {
        display: flex;
        flex-wrap: wrap;
        column-gap: 18px;
        row-gap: 3px;
    }
    .jadwal-admin-page .room-detail { font-style: italic; }

    .jadwal-admin-page .class-actions { flex: 0 0 276px; }
    .jadwal-admin-page .badge-pertemuan {
        width: 122px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        margin: 0 16px 5px auto;
        padding: 0;
        border-radius: 20px;
        background: #e5f4f1;
        color: #0c6b53;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }
    .jadwal-admin-page .action-row {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 5px;
    }
    .jadwal-admin-page .btn-icon {
        width: 55px;
        height: 44px;
        flex: 0 0 55px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 0;
        border-radius: 5px;
        text-decoration: none;
        font-size: 20px;
        cursor: pointer;
    }
    .jadwal-admin-page .btn-edit { background: #fef3c7; color: #fbbc05; }
    .jadwal-admin-page .btn-delete { background: #fee2e2; color: #a51f23; }
    .jadwal-admin-page .btn-atur {
        width: 156px;
        min-height: 40px;
        padding: 0 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border: 2px solid #0c6b53;
        border-radius: 10px;
        background: #e5f4f1;
        color: #0c6b53;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
        transition: background-color .2s, color .2s;
    }
    .jadwal-admin-page .btn-atur:hover { background: #0c6b53; color: #fff; }

    @media (max-width: 767.98px) {
        .jadwal-admin-page .section-heading { margin: 0 0 10px; }
        .jadwal-admin-page .section-heading h3 { font-size: 20px; }
        .jadwal-admin-page .filter-row { flex-wrap: wrap; margin: 0 0 20px; width: 100%; }
        .jadwal-admin-page .search-wrap,
        .jadwal-admin-page .filter-select,
        .jadwal-admin-page .btn-cari,
        .jadwal-admin-page .btn-tambah { flex: 1 1 100%; width: 100%; max-width: none; margin-left: 0; }
        .jadwal-admin-page .class-list { margin: 0; }
        .jadwal-admin-page .class-card { align-items: flex-start; flex-direction: column; min-height: 0; padding: 16px; }
        .jadwal-admin-page .class-card .left { width: 100%; align-items: flex-start; }
        .jadwal-admin-page .class-icon { width: 48px; height: 48px; flex-basis: 48px; font-size: 1.4rem; }
        .jadwal-admin-page .class-details-top { flex-direction: column; gap: 3px; }
        .jadwal-admin-page .class-actions { width: 100%; flex-basis: auto; }
        .jadwal-admin-page .badge-pertemuan { margin-left: 0; }
        .jadwal-admin-page .action-row { justify-content: flex-start; flex-wrap: wrap; }
    }
</style>

<div class="jadwal-admin-page">
    @if(session('error'))
        <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
    @endif
    @if(session('success'))
        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
    @endif

    <div class="admin-page-head">
        <div class="icon-box"><i class="fa-regular fa-calendar-check"></i></div>
        <div>
            <h2>Kelola Jadwal</h2>
            <p>Kelola data Jadwal TQA Darussalam</p>
        </div>
    </div>

    <div class="section-heading">
        <h3>Daftar Kelas</h3>
    </div>

    <form method="GET" action="{{ url('/admin/jadwal') }}" class="filter-row">
        <div class="search-wrap admin-field">
            <button type="submit" class="search-submit" aria-label="Cari">
                <img src="{{ asset('icons/figma/search.svg') }}" alt="" aria-hidden="true">
            </button>
            <input type="text" name="q" value="{{ request('q') }}" class="search-input" placeholder="Cari Kelas...">
        </div>

        <select name="mapel" class="filter-select admin-field" onchange="this.form.submit()">
            <option value="">Semua Mapel</option>
            @foreach($mapelList ?? [] as $m)
                <option value="{{ $m }}" {{ request('mapel') == $m ? 'selected' : '' }}>{{ $m }}</option>
            @endforeach
        </select>

        <button type="submit" class="btn-cari admin-btn">Cari</button>

        <button type="button" class="btn-tambah admin-btn" data-bs-toggle="modal" data-bs-target="#tambahJadwalModal">
            + Tambah Jadwal baru
        </button>
    </form>

    <div class="class-list">
        @forelse ($kelas as $item)
            <article class="class-card admin-card">
                <div class="left">
                    <div class="class-icon"><img src="{{ asset('icons/figma/conference-room.svg') }}" alt="" aria-hidden="true"></div>
                    <div class="class-info">
                        <h5>{{ strtoupper($item->nama_kelas) }}</h5>
                        <div class="class-details">
                            <div class="class-details-top">
                                <span class="class-detail"><i class="fa-solid fa-users"></i> Kapasitas: {{ $item->kapasitas }}</span>
                                <span class="class-detail"><i class="fa-solid fa-user-group"></i> Jumlah Santri: {{ $item->jumlah_santri ?? 0 }}</span>
                            </div>
                            <div class="class-detail">
                                <i class="fa-solid fa-location-dot"></i>
                                <em class="room-detail">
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
                        <i class="fa-solid fa-calendar-day" aria-hidden="true"></i>
                        {{ $item->jumlah_pertemuan ?? 0 }} Pertemuan
                    </div>
                    <div class="action-row">
                        <a href="{{ url('/admin/kelas/'.$item->id.'/edit') }}" class="btn-icon btn-edit" title="Edit kelas" aria-label="Edit kelas">
                            <img src="{{ asset('icons/figma/edit.svg') }}" alt="" aria-hidden="true" style="width: 34px; height: auto; display: block;">
                        </a>
                        <form action="{{ url('/admin/kelas/'.$item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kelas ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-icon btn-delete" title="Hapus kelas" aria-label="Hapus kelas">
                                <img src="{{ asset('icons/figma/hapus.svg') }}" alt="" aria-hidden="true" style="width: 27px; height: auto; display: block;">
                            </button>
                        </form>
                        <a href="{{ url('/admin/jadwal/'.$item->id.'/atur') }}" class="btn-atur">
                            Atur Jadwal <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            </article>
        @empty
            <div class="alert alert-info">Belum ada data kelas. Silakan tambah kelas terlebih dahulu di menu Kelola Kelas.</div>
        @endforelse
    </div>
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
                  <select name="kelas" class="form-select" required>
                      @foreach($kelas as $item)
                          <option value="{{ $item->nama_kelas }}">{{ $item->nama_kelas }}</option>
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