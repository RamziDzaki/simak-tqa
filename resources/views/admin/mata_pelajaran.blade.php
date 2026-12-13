@extends('layouts.app')

@section('content')
<style>
    .page-header {
        display: flex;
        align-items: center;
        gap: 14px;
        margin: 2px 0 36px 4px;
    }
    .page-header .icon-box {
        width: 66px;
        height: 66px;
        flex: 0 0 66px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background-color: #DCFCE7;
        color: #005C4B;
        font-size: 1.8rem;
    }
    .page-header h2 { margin: 0; color: #111; font-size: 30px; font-weight: 700; line-height: 1.2; }
    .page-header p { margin: 2px 0 0; color: #111; font-size: 16px; font-weight: 600; }

    .top-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        margin: 0 24px 40px 20px;
    }
    .btn-tambah {
        flex: 0 0 276px;
        height: 45px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 0 20px;
        border: 0;
        border-radius: 6px;
        background-color: #005C4B;
        color: #fff;
        font-size: 15px;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
    }
    .btn-tambah:hover { background-color: #004B3D; color: #fff; }

    .table-container {
        margin: 0 18px 0 16px;
        padding: 0;
        overflow: hidden;
        border-radius: 10px;
        background: #fff;
        box-shadow: 0 3px 5px rgba(0, 100, 60, .32);
    }
    .table-responsive { overflow-x: auto; }
    .mapel-table {
        width: 100%;
        min-width: 700px;
        margin: 0;
        table-layout: fixed;
        border-collapse: collapse;
    }
    .mapel-table th {
        padding: 10px 12px;
        border: 0;
        background-color: #E7EFEB;
        color: #111;
        font-size: 14px;
        font-weight: 700;
        line-height: 1.4;
        text-align: center;
        vertical-align: middle;
    }
    .mapel-table th:nth-child(1) { width: 10%; }
    .mapel-table th:nth-child(2) { width: 24%; }
    .mapel-table th:nth-child(3) { width: 28%; }
    .mapel-table th:nth-child(4) { width: 18%; }
    .mapel-table th:nth-child(5) { width: 20%; }
    .mapel-table td {
        height: 53px;
        padding: 8px 12px;
        border-bottom: 1px solid #bcbcbc;
        color: #111;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.3;
        text-align: center;
        vertical-align: middle;
    }
    .mapel-table td:nth-child(3) { text-align: left; font-weight: 500; }
    .mapel-table tbody tr:last-child td { border-bottom-color: #bcbcbc; }
    .badge-aktif,
    .badge-nonaktif {
        min-width: 92px;
        display: inline-block;
        padding: 7px 12px;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 600;
    }
    .badge-aktif { background-color: #DCFCE7; color: #005C4B; }
    .badge-nonaktif { background-color: #FEE2E2; color: #B91C1C; }
    .btn-icon {
        width: 44px;
        height: 35px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 0;
        border-radius: 4px;
        cursor: pointer;
        text-decoration: none;
        font-size: 18px;
    }
    .btn-edit { background-color: #FEEDCF; color: #E98800; }
    .btn-delete { background-color: #FEE2E2; color: #B91C1C; }

    @media (max-width: 767.98px) {
        .page-header { margin: 0 0 28px; gap: 12px; }
        .page-header .icon-box { width: 50px; height: 50px; flex-basis: 50px; font-size: 1.35rem; }
        .page-header h2 { font-size: 1.35rem; }
        .page-header p { font-size: .85rem; }
        .top-actions { flex-direction: column; align-items: stretch; gap: 12px; margin: 0 0 22px; }
        .btn-tambah { flex: 0 0 44px; width: 100%; }
        .table-container { margin: 0; }
        .mapel-table { min-width: 700px; }
        .mapel-table th { padding: 12px 8px; font-size: .8rem; }
        .mapel-table td { padding: 8px; font-size: .8rem; }
        .badge-aktif, .badge-nonaktif { min-width: 78px; padding: 6px 8px; font-size: .8rem; }
        .btn-icon { width: 38px; }
    }
</style>

<div class="page-header">
    <div class="icon-box"><i class="fa-solid fa-book"></i></div>
    <div>
        <h2>Kelola Mata Pelajaran</h2>
        <p>Kelola data mata pelajaran TQA Darussalam.</p>
    </div>
</div>

@include('partials.alerts')

<div class="top-actions">
    <button class="btn-tambah" data-bs-toggle="modal" data-bs-target="#tambahMapelModal">
        <i class="fa-solid fa-plus"></i> Tambah Mata Pelajaran
    </button>
</div>

<div class="table-container">
    <div class="table-responsive">
        <table class="table mapel-table">
            <thead>
                <tr>
                    <th>NO</th>
                    <th>Nama Mata Pelajaran</th>
                    <th>Deskripsi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($mapels as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->nama }}</td>
                        <td>{{ $item->deskripsi ?? '-' }}</td>
                        <td>
                            <span class="{{ $item->status == 'Aktif' ? 'badge-aktif' : 'badge-nonaktif' }}">{{ $item->status }}</span>
                        </td>
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ url('/admin/mata-pelajaran/'.$item->id.'/edit') }}" class="btn-icon btn-edit" title="Edit" aria-label="Edit">
                                    <i class="fa-solid fa-pencil"></i>
                                </a>

                                <form action="{{ url('/admin/mata-pelajaran/'.$item->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-icon btn-delete" onclick="return confirm('Yakin hapus data ini?')" title="Hapus" aria-label="Hapus">
                                        <i class="fa-solid fa-trash"></i>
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