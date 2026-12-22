@extends('layouts.app')

@section('content')
<style>
    .kelola-mapel-page {
        font-family: var(--font-family-base);
    }

    .kelola-mapel-page .user-shell {
        width: 100%;
        max-width: 100%;
        margin-inline: auto;
    }

    /* ---------- Header halaman (gaya bersama admin-page-head) ---------- */
    /* Nilai eksak Desktop - 4: ikon di x=393, judul x=493, jarak ke toolbar 30 */
    .kelola-mapel-page .admin-page-head {
        gap: calc(1 * var(--u-figma));
        margin: calc(5 * var(--u-figma)) 0 calc(30 * var(--u-figma)) calc(-22 * var(--u-figma));
    }
    .kelola-mapel-page .admin-page-head .icon-box img {
        width: calc(52 * var(--u-figma));
        max-height: calc(52 * var(--u-figma));
    }

    .kelola-mapel-page .admin-page-head > div:last-child {
        padding-top: calc(7 * var(--u-figma));
    }

    .kelola-mapel-page .top-actions {
        display: flex;
        align-items: center;
        gap: calc(20 * var(--u-figma));
        margin-bottom: calc(49 * var(--u-figma));
        max-width: calc(963 * var(--u-figma));
    }
    .kelola-mapel-page .search-form {
        flex: 1 1 auto;
        min-width: 0;
        max-width: calc(573 * var(--u-figma));
        margin-left: calc(7 * var(--u-figma));
    }
    .kelola-mapel-page .search-wrap {
        position: relative;
        display: inline-flex;
        align-items: center;
        width: 100%;
    }
    .kelola-mapel-page .search-submit {
        position: absolute;
        left: calc(6 * var(--u-figma));
        top: 50%;
        transform: translateY(-50%);
        width: calc(41 * var(--u-figma));
        height: calc(41 * var(--u-figma));
        border: none;
        border-radius: calc(6 * var(--u-figma));
        background: transparent;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        cursor: pointer;
    }
    .kelola-mapel-page .search-submit img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: contain;
    }
    .kelola-mapel-page .search-submit:hover {
        background-color: #f1f5f3;
    }
    .kelola-mapel-page .search-input {
        height: 100%;
        padding: 0 calc(14 * var(--u-figma)) 0 calc(65 * var(--u-figma));
        border: none;
        border-radius: calc(10 * var(--u-figma));
        background-color: #fff;
        color: #111;
        font-size: calc(16 * var(--u-figma));
        font-weight: 500;
        box-shadow: none;
    }
    .kelola-mapel-page .search-input::placeholder {
        color: #647182;
        opacity: 1;
        font-weight: 500;
    }
    .kelola-mapel-page .search-input:focus {
        outline: none;
        box-shadow: none;
    }
    .kelola-mapel-page .btn-tambah {
        flex: 0 0 auto;
        width: calc(343 * var(--u-figma));
        margin-left: auto;
        margin-right: calc(8 * var(--u-figma));
        font-size: calc(19 * var(--u-figma));
    }

    .kelola-mapel-page .table-container {
        width: 100%;
        max-width: calc(963 * var(--u-figma));
        margin-left: calc(2 * var(--u-figma));
        overflow: hidden;
        padding-bottom: calc(33 * var(--u-figma));
    }
    .kelola-mapel-page .table-responsive { overflow-x: auto; }
    .kelola-mapel-page .mapel-table { table-layout: fixed; }
    .kelola-mapel-page .mapel-table thead > tr > th {
        text-align: left;
        height: calc(77 * var(--u-figma));
        line-height: calc(77 * var(--u-figma));
        padding: 0;
        vertical-align: middle;
        white-space: nowrap;
        border-top: none;
        border-bottom: none;
    }
    .kelola-mapel-page .mapel-table tbody > tr > td {
        padding: 0 calc(12 * var(--u-figma));
        text-align: left;
        vertical-align: middle;
        background-color: #fff;
        height: calc(66 * var(--u-figma));
        line-height: calc(66 * var(--u-figma));
        border-bottom: calc(2 * var(--u-figma)) solid #e9edf0;
    }
    /* Kolom eksak 1440: 84 + 296 + 291 + 182 + 110 = 963 (Desktop - 4) */
    .kelola-mapel-page .mapel-table .col-no { width: 8.72%; }
    .kelola-mapel-page .mapel-table .col-nama { width: 30.74%; }
    .kelola-mapel-page .mapel-table .col-desc { width: 30.22%; white-space: normal; overflow-wrap: anywhere; line-height: 1.3; }
    .kelola-mapel-page .mapel-table .col-status { width: 18.90%; white-space: nowrap; }
    .kelola-mapel-page .mapel-table .col-aksi { width: 11.42%; }
    .kelola-mapel-page .mapel-table .col-center { text-align: center; }
    /* Teks kolom pertama eksak: header NO x=449 (32 dari kiri), baris x=458 (41 dari kiri) */
    .kelola-mapel-page .mapel-table thead > tr > th:first-child { padding-left: calc(32 * var(--u-figma)); text-align: left; }
    .kelola-mapel-page .mapel-table tbody > tr > td:first-child { padding-left: calc(41 * var(--u-figma)); text-align: left; }

    .kelola-mapel-page .badge-aktif,
    .kelola-mapel-page .badge-nonaktif {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: calc(115 * var(--u-figma));
        height: calc(42 * var(--u-figma));
        border-radius: calc(7 * var(--u-figma));
        font-weight: 600;
        font-size: calc(18 * var(--u-figma));
        text-align: center;
        padding: 0;
    }
    .kelola-mapel-page .badge-aktif { background-color: #e6f8ec; color: #096147; }
    .kelola-mapel-page .badge-nonaktif { background-color: #fee2e2; color: #a51f23; }

    .kelola-mapel-page .btn-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 auto;
        border: none;
        border-radius: 0;
        cursor: pointer;
        text-decoration: none;
        background: transparent;
        font-size: calc(16 * var(--u-figma));
        padding: 0;
        line-height: 1;
    }
    .kelola-mapel-page .btn-icon:hover { filter: brightness(.94); }
    .kelola-mapel-page .btn-edit {
        width: calc(55 * var(--u-figma));
        height: calc(44 * var(--u-figma));
        border-radius: calc(5 * var(--u-figma));
        background-color: #fef3c7;
        color: #fbbc05;
        font-size: calc(34 * var(--u-figma));
    }
    .kelola-mapel-page .btn-delete {
        width: calc(55 * var(--u-figma));
        height: calc(44 * var(--u-figma));
        border-radius: calc(5 * var(--u-figma));
        background-color: #fee2e2;
        color: #a51f23;
        font-size: calc(33 * var(--u-figma));
    }
    .kelola-mapel-page .action-group {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: calc(6 * var(--u-figma));
    }
    .kelola-mapel-page .action-group form {
        margin: 0;
        display: inline-flex;
    }

    @media (max-width: 767.98px) {
        .kelola-mapel-page .page-header { margin: 0 0 28px; gap: 12px; }
        .kelola-mapel-page .page-header .icon-box { width: 50px; height: 50px; flex-basis: 50px; font-size: 1.35rem; }
        .kelola-mapel-page .page-header h2 { font-size: 1.35rem; }
        .kelola-mapel-page .page-header p { font-size: .85rem; }
        .kelola-mapel-page .top-actions { flex-direction: column; align-items: stretch; gap: 12px; margin: 0 0 22px; }
        .kelola-mapel-page .btn-tambah { width: 100%; margin-left: 0; }
        .kelola-mapel-page .table-container { width: 100%; max-width: 100%; }
        .kelola-mapel-page .mapel-table th { padding: 12px 8px; font-size: .8rem; }
        .kelola-mapel-page .mapel-table td { padding: 8px; font-size: .8rem; }
        .kelola-mapel-page .badge-aktif, .kelola-mapel-page .badge-nonaktif { min-width: 78px; padding: 6px 8px; font-size: .8rem; }
        .kelola-mapel-page .btn-icon { width: 38px; }
    }
</style>

<div class="kelola-mapel-page"><div class="user-shell">
<div class="admin-page-head">
    <div class="icon-box"><img src="{{ asset('icons/figma/mapel.svg') }}" alt="" aria-hidden="true"></div>
    <div>
        <h2>Kelola Mata Pelajaran</h2>
        <p>Kelola data mata pelajaran TQA Darussalam.</p>
    </div>
</div>

@include('partials.alerts')

<div class="top-actions">
    <form method="GET" action="{{ url('/admin/mata-pelajaran') }}" class="search-form">
        <div class="search-wrap admin-field">
            <button type="submit" class="search-submit" aria-label="Cari"><img src="{{ asset('icons/figma/search.svg') }}" alt="" aria-hidden="true"></button>
            <input type="text" name="q" value="{{ request('q') }}" class="search-input" placeholder="Cari Mata Pelajaran...">
        </div>
    </form>
    <button class="btn-tambah admin-btn" data-bs-toggle="modal" data-bs-target="#tambahMapelModal">
        + Tambah Mata Pelajaran
    </button>
</div>

<div class="table-container admin-card">
    <div class="table-responsive">
        <table class="table mapel-table admin-table">
            <colgroup>
                <col class="col-no">
                <col class="col-nama">
                <col class="col-desc">
                <col class="col-status">
                <col class="col-aksi">
            </colgroup>
            <thead>
                <tr>
                    <th class="col-no">NO</th>
                    <th class="col-nama">Nama Mata Pelajaran</th>
                    <th class="col-desc">Deskripsi</th>
                    <th class="col-status">Status</th>
                    <th class="col-aksi">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($mapels as $index => $item)
                    <tr>
                        <td class="col-center col-no">{{ $index + 1 }}</td>
                        <td class="col-nama">{{ $item->nama }}</td>
                        <td class="col-desc">{{ $item->deskripsi ?? '-' }}</td>
                        <td class="col-center col-status">
                            <span class="{{ $item->status == 'Aktif' ? 'badge-aktif' : 'badge-nonaktif' }}">{{ $item->status }}</span>
                        </td>
                        <td class="col-center col-aksi">
                            <div class="action-group">
                                <a href="{{ url('/admin/mata-pelajaran/'.$item->id.'/edit') }}" class="btn-icon btn-edit" title="Edit" aria-label="Edit">
                                    <img src="{{ asset('icons/figma/edit.svg') }}" alt="" aria-hidden="true" style="width: calc(34 * var(--u-figma)); height: auto; display:block;">
                                </a>

                                <form action="{{ url('/admin/mata-pelajaran/'.$item->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-icon btn-delete" onclick="return confirm('Yakin hapus data ini?')" title="Hapus" aria-label="Hapus">
                                        <img src="{{ asset('icons/figma/hapus.svg') }}" alt="" aria-hidden="true" style="width: calc(33 * var(--u-figma)); height: auto; display:block;">
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center">Belum ada data mata pelajaran.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
</div></div>

<!-- Modal Tambah Mata Pelajaran -->
<div class="modal fade" id="tambahMapelModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Tambah Mata Pelajaran</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="{{ url('/admin/mata-pelajaran') }}" method="POST">
          @csrf
          <div class="modal-body">
              <div class="mb-3">
                  <label class="form-label">Nama Mata Pelajaran</label>
                  <input type="text" name="nama" class="form-control" required>
              </div>
              <div class="mb-3">
                  <label class="form-label">Deskripsi</label>
                  <textarea name="deskripsi" class="form-control" rows="3"></textarea>
              </div>
              <div class="mb-3">
                  <label class="form-label">Status</label>
                  <select name="status" class="form-select" required>
                      <option value="Aktif">Aktif</option>
                      <option value="Nonaktif">Nonaktif</option>
                  </select>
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@endsection