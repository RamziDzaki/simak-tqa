@extends('layouts.app')

@section('content')
<style>
    .kelola-mapel-page { --u:var(--u-figma); width:calc(979 * var(--u)); margin:calc(13 * var(--u)) 0 0 calc(-14 * var(--u)); color:#182433; font-family:var(--font-family-base); }
    .kelola-mapel-page svg { display:block; flex:none; }
    .kelola-mapel-page .mapel-head { display:flex; align-items:flex-start; gap:calc(10 * var(--u)); height:calc(121 * var(--u)); }
    .kelola-mapel-page .mapel-head .icon-box { display:flex; flex:none; align-items:center; justify-content:center; width:calc(82 * var(--u)); height:calc(82 * var(--u)); border-radius:50%; background:#e5f4f1; color:#0c6b53; }
    .kelola-mapel-page .mapel-head .icon-box svg { width:calc(48 * var(--u)); height:calc(41 * var(--u)); }
    .kelola-mapel-page .mapel-head h2 { margin:calc(6 * var(--u)) 0 0; font-size:calc(36 * var(--u)); font-weight:700; line-height:1.15; }
    .kelola-mapel-page .mapel-head p { margin:0; font-size:calc(20 * var(--u)); font-weight:600; line-height:1.4; }
    .kelola-mapel-page .top-actions { display:flex; align-items:center; gap:calc(32 * var(--u)); margin:0 0 calc(50 * var(--u)) calc(21 * var(--u)); }
    .kelola-mapel-page .search-form { width:calc(573 * var(--u)); margin:0; }
    .kelola-mapel-page .search-wrap { position:relative; width:100%; height:calc(57 * var(--u)); border:1px solid #dce2e7; border-radius:calc(10 * var(--u)); background:#fff; }
    .kelola-mapel-page .search-wrap:focus-within { border-color:#0c6b53; }
    .kelola-mapel-page .search-submit { position:absolute; left:calc(6 * var(--u)); top:50%; display:flex; align-items:center; justify-content:center; width:calc(41 * var(--u)); height:calc(41 * var(--u)); padding:0; border:0; background:transparent; color:#465362; transform:translateY(-50%); cursor:pointer; }
    .kelola-mapel-page .search-submit svg { width:calc(31 * var(--u)); height:calc(31 * var(--u)); }
    .kelola-mapel-page .search-input { width:100%; height:100%; padding:0 calc(14 * var(--u)) 0 calc(64 * var(--u)); border:0; border-radius:calc(10 * var(--u)); outline:none; background:transparent; font-family:inherit; font-size:calc(16 * var(--u)); font-weight:500; color:#182433; }
    .kelola-mapel-page .btn-tambah { width:calc(343 * var(--u)); height:calc(57 * var(--u)); border:0; border-radius:calc(7 * var(--u)); background:#0c6b53; color:#fff; font-family:inherit; font-size:calc(19 * var(--u)); font-weight:600; white-space:nowrap; cursor:pointer; }
    .kelola-mapel-page .btn-tambah:hover { background:#0a5a46; }
    .kelola-mapel-page .table-container { width:calc(963 * var(--u)); min-height:calc(306 * var(--u)); margin-left:calc(16 * var(--u)); padding-bottom:calc(32 * var(--u)); overflow:hidden; border-radius:calc(10 * var(--u)); background:#fff; box-shadow:0 calc(4 * var(--u)) calc(4 * var(--u)) rgba(97,181,92,.5); }
    .kelola-mapel-page .table-responsive { overflow-x:auto; }
    .kelola-mapel-page .mapel-table { width:100%; margin:0; border-collapse:collapse; table-layout:fixed; }
    .kelola-mapel-page .mapel-table col.col-no { width:8.723%; }
    .kelola-mapel-page .mapel-table col.col-nama { width:22.638%; }
    .kelola-mapel-page .mapel-table col.col-desc { width:33.333%; }
    .kelola-mapel-page .mapel-table col.col-status { width:16.615%; }
    .kelola-mapel-page .mapel-table col.col-aksi { width:18.691%; }
    .kelola-mapel-page .mapel-table th { height:calc(75 * var(--u)); padding:0; border:0; background:#f1f7f5; color:#0c6b53; font-size:calc(19 * var(--u)); font-weight:700; line-height:calc(29 * var(--u)); text-align:center; vertical-align:middle; }
    .kelola-mapel-page .mapel-table td { height:calc(66 * var(--u)); padding:0 calc(4 * var(--u)); border:0; border-bottom:calc(2 * var(--u)) solid #e9edf0; background:#fff; color:#182433; font-size:calc(16 * var(--u)); font-weight:600; line-height:1.35; text-align:center; vertical-align:middle; overflow-wrap:anywhere; }
    .kelola-mapel-page .mapel-table th.col-desc, .kelola-mapel-page .mapel-table td.col-desc { padding-right:calc(64 * var(--u)); }
    .kelola-mapel-page .mapel-table th.col-aksi, .kelola-mapel-page .mapel-table td.col-aksi { padding:0; }
    .kelola-mapel-page .badge-aktif, .kelola-mapel-page .badge-nonaktif { display:inline-flex; align-items:center; justify-content:center; width:calc(115 * var(--u)); height:calc(42 * var(--u)); border-radius:calc(7 * var(--u)); font-size:calc(18 * var(--u)); font-weight:600; }
    .kelola-mapel-page .badge-aktif { background:#e6f8ec; color:#096147; }
    .kelola-mapel-page .badge-nonaktif { background:#fee2e2; color:#a51f23; }
    .kelola-mapel-page .action-group { display:flex; justify-content:center; align-items:center; gap:calc(6 * var(--u)); }
    .kelola-mapel-page .action-group form { display:inline-flex; margin:0; }
    .kelola-mapel-page .btn-icon { display:inline-flex; align-items:center; justify-content:center; width:calc(55 * var(--u)); height:calc(44 * var(--u)); padding:0; border:0; border-radius:calc(5 * var(--u)); line-height:1; cursor:pointer; text-decoration:none; }
    .kelola-mapel-page .btn-icon:hover { filter:brightness(.94); }
    .kelola-mapel-page .btn-edit { background:#fef3c7; color:#fbbc05; }
    .kelola-mapel-page .btn-delete { background:#fee2e2; color:#a51f23; }
    .kelola-mapel-page .btn-edit svg { width:calc(25 * var(--u)); height:calc(30 * var(--u)); }
    .kelola-mapel-page .btn-delete svg { width:calc(29 * var(--u)); height:calc(31 * var(--u)); }
    @media (max-width:1023.98px) {
        .kelola-mapel-page { --u:.85px; width:100%; margin:0; }
        .kelola-mapel-page .mapel-head { height:auto; margin-bottom:18px; }
        .kelola-mapel-page .top-actions { flex-direction:column; align-items:stretch; gap:10px; margin:0 0 16px; }
        .kelola-mapel-page .search-form, .kelola-mapel-page .btn-tambah { width:100%; }
        .kelola-mapel-page .table-container { width:100%; min-height:0; margin:0; }
        .kelola-mapel-page .mapel-table { min-width:640px; }
    }
</style>

<div class="kelola-mapel-page"><div class="user-shell">
<div class="mapel-head">
    <div class="icon-box"><svg viewBox="420.3 161.7 47.5 41.0" fill="none" aria-hidden="true"><path d="M464.667 162.667H421.333V171.333H464.667V162.667ZM430 169.167H425.667V164.833H430V169.167ZM461.633 186.067C461.22 185.539 460.694 185.11 460.095 184.81C459.495 184.511 458.837 184.348 458.167 184.333H442.996C442.423 184.334 441.873 184.563 441.468 184.968C441.063 185.373 440.835 185.923 440.833 186.496V199.504C440.835 200.077 441.063 200.627 441.468 201.032C441.873 201.437 442.423 201.666 442.996 201.667H458.167C458.845 201.701 459.52 201.559 460.128 201.255C460.735 200.952 461.254 200.496 461.633 199.933L466.833 193L461.633 186.067ZM442.996 180H458.167C459.4 180.021 460.616 180.299 461.736 180.818C462.855 181.337 463.854 182.084 464.667 183.012V175.667H421.333V184.333H436.899C437.342 183.069 438.167 181.974 439.259 181.198C440.351 180.422 441.656 180.003 442.996 180ZM425.667 182.167V177.833H430V182.167H425.667ZM436.5 188.667H421.333V197.333H436.5V188.667ZM425.667 195.167V190.833H430V195.167H425.667Z" fill="currentColor"/></svg></div>
    <div>
        <h2>Kelola Mata Pelajaran</h2>
        <p>Kelola data mata pelajaran TQA Darussalam.</p>
    </div>
</div>

@include('partials.alerts')

<div class="top-actions">
    <form method="GET" action="{{ url('/admin/mata-pelajaran') }}" class="search-form">
        <div class="search-wrap">
            <button type="submit" class="search-submit" aria-label="Cari"><svg viewBox="432.8 272.8 31.8 31.8" fill="none" aria-hidden="true"><path d="M452.574 294.387C450.272 296.227 447.352 297.115 444.415 296.869C441.478 296.624 438.747 295.263 436.782 293.066C434.817 290.869 433.768 288.003 433.85 285.057C433.932 282.111 435.139 279.308 437.223 277.224C439.307 275.14 442.11 273.933 445.056 273.851C448.002 273.769 450.868 274.819 453.064 276.783C455.261 278.748 456.622 281.48 456.868 284.417C457.113 287.354 456.225 290.274 454.385 292.576L463.193 301.383C463.319 301.5 463.42 301.641 463.49 301.798C463.56 301.956 463.598 302.125 463.601 302.297C463.604 302.469 463.572 302.64 463.508 302.8C463.444 302.959 463.348 303.104 463.226 303.226C463.104 303.348 462.959 303.443 462.8 303.508C462.64 303.572 462.469 303.604 462.297 303.601C462.125 303.598 461.956 303.56 461.799 303.49C461.641 303.42 461.5 303.319 461.383 303.193L452.574 294.387ZM439.034 291.718C437.78 290.465 436.926 288.867 436.58 287.128C436.234 285.389 436.411 283.586 437.089 281.947C437.767 280.309 438.916 278.908 440.39 277.922C441.864 276.936 443.597 276.409 445.37 276.408C447.144 276.407 448.878 276.932 450.353 277.915C451.828 278.899 452.979 280.299 453.659 281.936C454.339 283.574 454.519 285.376 454.175 287.116C453.831 288.856 452.979 290.454 451.727 291.71L451.719 291.718L451.71 291.725C450.027 293.404 447.747 294.346 445.371 294.345C442.994 294.344 440.715 293.399 439.034 291.718Z" fill-rule="evenodd" clip-rule="evenodd" fill="currentColor"/></svg></button>
            <input type="text" name="q" value="{{ request('q') }}" class="search-input" placeholder="Cari Mata Pelajaran...">
        </div>
    </form>
    <button class="btn-tambah" data-bs-toggle="modal" data-bs-target="#tambahMapelModal">
        + Tambah Mata Pelajaran
    </button>
</div>

<div class="table-container">
    <div class="table-responsive">
        <table class="mapel-table">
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
                    <th class="col-nama">Nama<br>Mata Pelajaran</th>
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
                                    <svg viewBox="1247.7 458.8 24.7 30.3" fill="none" aria-hidden="true"><path d="M1250.08 485.333H1269.92C1270.29 485.333 1270.65 485.483 1270.92 485.748C1271.18 486.014 1271.33 486.374 1271.33 486.75C1271.33 487.126 1271.18 487.486 1270.92 487.752C1270.65 488.017 1270.29 488.167 1269.92 488.167H1250.08C1249.71 488.167 1249.35 488.017 1249.08 487.752C1248.82 487.486 1248.67 487.126 1248.67 486.75C1248.67 486.374 1248.82 486.014 1249.08 485.748C1249.35 485.483 1249.71 485.333 1250.08 485.333ZM1248.67 478.25L1262.83 464.083L1267.08 468.333L1252.92 482.5H1248.67V478.25ZM1264.25 462.667L1267.08 459.833L1271.33 464.083L1268.5 466.918L1264.25 462.667Z" fill-rule="evenodd" clip-rule="evenodd" fill="currentColor"/></svg>
                                </a>

                                <form action="{{ url('/admin/mata-pelajaran/'.$item->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-icon btn-delete" onclick="return confirm('Yakin hapus data ini?')" title="Hapus" aria-label="Hapus">
                                        <svg viewBox="1306.1 459.1 28.8 30.9" fill="none" aria-hidden="true"><path d="M1317.92 464.703V465.219H1323.08V464.703C1323.08 464.019 1322.81 463.364 1322.32 462.88C1321.84 462.397 1321.18 462.125 1320.5 462.125C1319.82 462.125 1319.16 462.397 1318.68 462.88C1318.19 463.364 1317.92 464.019 1317.92 464.703ZM1315.86 465.219V464.703C1315.86 463.472 1316.35 462.292 1317.22 461.422C1318.09 460.551 1319.27 460.062 1320.5 460.062C1321.73 460.062 1322.91 460.551 1323.78 461.422C1324.65 462.292 1325.14 463.472 1325.14 464.703V465.219H1332.88C1333.15 465.219 1333.41 465.327 1333.6 465.521C1333.8 465.714 1333.91 465.976 1333.91 466.25C1333.91 466.524 1333.8 466.786 1333.6 466.979C1333.41 467.173 1333.15 467.281 1332.88 467.281H1331.32L1329.37 484.367C1329.22 485.625 1328.62 486.787 1327.68 487.63C1326.73 488.473 1325.51 488.938 1324.24 488.938H1316.76C1315.49 488.938 1314.27 488.473 1313.32 487.63C1312.38 486.787 1311.78 485.625 1311.63 484.367L1309.68 467.281H1308.12C1307.85 467.281 1307.59 467.173 1307.4 466.979C1307.2 466.786 1307.09 466.524 1307.09 466.25C1307.09 465.976 1307.2 465.714 1307.4 465.521C1307.59 465.327 1307.85 465.219 1308.12 465.219H1315.86ZM1318.44 471.922C1318.44 471.648 1318.33 471.386 1318.14 471.193C1317.94 470.999 1317.68 470.891 1317.41 470.891C1317.13 470.891 1316.87 470.999 1316.68 471.193C1316.48 471.386 1316.38 471.648 1316.38 471.922V482.234C1316.38 482.508 1316.48 482.77 1316.68 482.964C1316.87 483.157 1317.13 483.266 1317.41 483.266C1317.68 483.266 1317.94 483.157 1318.14 482.964C1318.33 482.77 1318.44 482.508 1318.44 482.234V471.922ZM1323.59 470.891C1323.32 470.891 1323.06 470.999 1322.86 471.193C1322.67 471.386 1322.56 471.648 1322.56 471.922V482.234C1322.56 482.508 1322.67 482.77 1322.86 482.964C1323.06 483.157 1323.32 483.266 1323.59 483.266C1323.87 483.266 1324.13 483.157 1324.32 482.964C1324.52 482.77 1324.62 482.508 1324.62 482.234V471.922C1324.62 471.648 1324.52 471.386 1324.32 471.193C1324.13 470.999 1323.87 470.891 1323.59 470.891Z" fill="currentColor"/></svg>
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

@endsection