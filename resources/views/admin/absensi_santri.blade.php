@extends('layouts.app')

@section('content')
<style>
    .page-header { display: flex; align-items: center; gap: 15px; margin-bottom: 30px; }
    .back-btn { background-color: #d1f0e5; color: #0b6b4f; width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; text-decoration: none; }
    .page-header h2 { font-weight: 700; margin: 0; font-size: 1.8rem; color: #111; }
    .page-header p { margin: 0; color: #333; font-weight: 500; }

    .filter-card { background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); margin-bottom: 20px; }
    .filter-card label { font-weight: 600; font-size: 0.9rem; margin-bottom: 5px; display: block; }
    .filter-card select, .filter-card input { border-radius: 8px; }
    
    .table-card { background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
    .table th { background-color: #e6f4f0; color: #111; font-weight: 600; border-bottom: 2px solid #d1f0e5; text-align: center; }
    .table td { text-align: center; vertical-align: middle; font-weight: 500; }
    
    .btn-tampilkan { background-color: #0b6b4f; color: white; font-weight: 600; border-radius: 8px; padding: 10px 20px; }
    .btn-detail { background-color: #0b6b4f; color: white; padding: 5px 15px; border-radius: 6px; font-size: 0.8rem; text-decoration: none; }
</style>

<div class="page-header">
    <a href="{{ url('/admin/laporan') }}" class="back-btn"><i class="fa-solid fa-arrow-left"></i></a>
    <div>
        <h2>Absensi Santri</h2>
        <p>Kelola Absensi Santri TQA Darussalam</p>
    </div>
</div>

<!-- Filter -->
<form method="GET" action="{{ url('/admin/absensi-santri') }}">
    <div class="filter-card">
        <div class="row g-3 align-items-end">
            <div class="col-md-3">
                <label>Kelas</label>
                <select name="kelas" class="form-select">
                    <option value="">-- Pilih Kelas --</option>
                    @foreach(\App\Models\Kelas::all() as $k)
                        <option value="{{ $k->nama_kelas }}" {{ request('kelas') == $k->nama_kelas ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label>Mata Pelajaran</label>
                <select name="mata_pelajaran" class="form-select">
                    <option value="">-- Pilih Mapel --</option>
                    @foreach(\App\Models\MataPelajaran::all() as $m)
                        <option value="{{ $m->nama ?? $m->nama_mapel }}" {{ request('mata_pelajaran') == ($m->nama ?? $m->nama_mapel) ? 'selected' : '' }}>{{ $m->nama ?? $m->nama_mapel }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label>Tahun</label>
                <input type="number" name="tahun" class="form-control" value="{{ request('tahun', date('Y')) }}">
            </div>
            <div class="col-md-2">
                <label>Semester</label>
                <select name="semester" class="form-select">
                    <option value="Ganjil" {{ request('semester') == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                    <option value="Genap" {{ request('semester') == 'Genap' ? 'selected' : '' }}>Genap</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-tampilkan w-100"><i class="fa-solid fa-filter"></i> Tampilkan</button>
            </div>
        </div>
    </div>
</form>

<!-- Tabel Absensi -->
<div class="table-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold m-0">Daftar Absensi Santri</h5>
        <a href="{{ url('/admin/absensi-santri/export') }}?{{ http_build_query(request()->only('kelas', 'mata_pelajaran', 'tahun', 'semester')) }}" class="btn btn-outline-dark"><i class="fa-solid fa-download"></i> Export</a>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Santri</th>
                    <th>Kelas</th>
                    <th>Hadir</th>
                    <th>Izin</th>
                    <th>Sakit</th>
                    <th>Alpha</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
    @forelse($santris as $index => $s)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $s->nama }}</td>
            <td>{{ $s->kelas }}</td>
            <td>{{ $s->absensiSantri->where('status', 'Hadir')->count() }}</td>
            <td>{{ $s->absensiSantri->where('status', 'Izin')->count() }}</td>
            <td>{{ $s->absensiSantri->where('status', 'Sakit')->count() }}</td>
            <td>{{ $s->absensiSantri->where('status', 'Alfa')->count() }}</td>
            <td>-</td>
        </tr>
    @empty
        <tr><td colspan="8" class="text-center text-muted">Belum ada data santri.</td></tr>
    @endforelse
</tbody>
        </table>
    </div>
</div>
@endsection