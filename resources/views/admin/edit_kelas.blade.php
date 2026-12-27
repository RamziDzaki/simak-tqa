@extends('layouts.app')

@section('content')
<style>
    /* Edit Kelas - gaya disamakan dengan halaman Kelola Kelas. */
    .edit-kelas-page { --u: var(--u-figma); --ink:#182433; --green:#0c6b53; --soft:#e5f4f1;
        width: calc(720 * var(--u)); max-width:100%; margin: calc(13 * var(--u)) 0 0 calc(-4 * var(--u)); color: var(--ink); }
    .edit-kelas-page .page-head { display:flex; align-items:center; gap: calc(14 * var(--u)); margin-bottom: calc(26 * var(--u)); }
    .edit-kelas-page .back-btn { display:flex; flex:none; align-items:center; justify-content:center; width: calc(82 * var(--u)); height: calc(82 * var(--u)); border-radius:50%; background: var(--soft); color: var(--green); text-decoration:none; }
    .edit-kelas-page .back-btn:hover { background:#d5eee8; color: var(--green); }
    .edit-kelas-page .back-btn svg { width: calc(40 * var(--u)); height: calc(40 * var(--u)); }
    .edit-kelas-page h2 { margin:0; font-size: calc(35 * var(--u)); font-weight:700; line-height:1.25; color: var(--ink); }
    .edit-kelas-page .page-head p { margin:0; font-size: calc(18 * var(--u)); font-weight:600; }
    .edit-kelas-page .form-card { padding: calc(32 * var(--u)) calc(36 * var(--u)); background:#fff; border:1px solid #e3e8ea; border-radius: calc(24 * var(--u)); box-shadow: 0 calc(4 * var(--u)) calc(5 * var(--u)) rgba(97,181,92,.4); }
    .edit-kelas-page .field { margin-bottom: calc(18 * var(--u)); }
    .edit-kelas-page .field label { display:block; margin-bottom: calc(6 * var(--u)); font-size: calc(17 * var(--u)); font-weight:600; }
    .edit-kelas-page .form-control, .edit-kelas-page .form-select { height: calc(51 * var(--u)); border-color:#dde2e6; border-radius: calc(10 * var(--u)); color: var(--ink); font-size: calc(17 * var(--u)); box-shadow:none; }
    .edit-kelas-page .form-control:focus, .edit-kelas-page .form-select:focus { border-color: var(--green); }
    .edit-kelas-page .form-actions { display:flex; justify-content:flex-end; gap: calc(14 * var(--u)); margin-top: calc(28 * var(--u)); }
    .edit-kelas-page .btn-batal, .edit-kelas-page .btn-simpan { display:inline-flex; align-items:center; justify-content:center; min-width: calc(160 * var(--u)); height: calc(52 * var(--u)); border:0; border-radius: calc(8 * var(--u)); color:#fff; font-size: calc(17 * var(--u)); font-weight:600; text-decoration:none; cursor:pointer; }
    .edit-kelas-page .btn-batal { background:#6c757d; }
    .edit-kelas-page .btn-batal:hover { background:#5c636a; color:#fff; }
    .edit-kelas-page .btn-simpan { background: var(--green); }
    .edit-kelas-page .btn-simpan:hover { background:#0a5a46; }

    @media (max-width: 1023.98px) {
        .edit-kelas-page { --u:.75px; width:100%; margin:0; }
        .edit-kelas-page .form-card { padding:20px; }
    }
</style>

<div class="edit-kelas-page">
    <div class="page-head">
        <a href="{{ url('/admin/kelas') }}" class="back-btn" aria-label="Kembali ke Kelola Kelas">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M20 12H4M11 5l-7 7 7 7"/></svg>
        </a>
        <div>
            <h2>Edit Kelas</h2>
            <p>Perbarui data kelas TQA Darussalam.</p>
        </div>
    </div>

    @include('partials.alerts')

    <div class="form-card">
        <form action="{{ url('/admin/kelas/'.$kelas->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="field">
                <label>Nama Kelas</label>
                <input type="text" name="nama_kelas" class="form-control" value="{{ $kelas->nama_kelas }}" required>
            </div>
            <div class="field">
                <label>Ruangan</label>
                <select name="ruangan" class="form-select">
                    <option value="">-- Pilih Ruangan --</option>
                    @foreach($ruangans as $ruangan)
                        <option value="{{ $ruangan->nama_ruangan }}" {{ $kelas->ruangan == $ruangan->nama_ruangan ? 'selected' : '' }}>{{ $ruangan->nama_ruangan }}</option>
                    @endforeach
                    @if($kelas->ruangan && !$ruangans->pluck('nama_ruangan')->contains($kelas->ruangan))
                        <option value="{{ $kelas->ruangan }}" selected>{{ $kelas->ruangan }} (legacy)</option>
                    @endif
                </select>
            </div>
            <div class="field">
                <label>Kapasitas</label>
                <input type="number" name="kapasitas" class="form-control" value="{{ $kelas->kapasitas }}" required>
            </div>
            <div class="field">
                <label>Status</label>
                <select name="status" class="form-select" required>
                    <option value="Tersedia" {{ $kelas->status == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="Tidak Tersedia" {{ $kelas->status == 'Tidak Tersedia' ? 'selected' : '' }}>Tidak Tersedia</option>
                </select>
            </div>

            <div class="form-actions">
                <a href="{{ url('/admin/kelas') }}" class="btn-batal">Batal</a>
                <button type="submit" class="btn-simpan">Update Data</button>
            </div>
        </form>
    </div>
</div>
@endsection