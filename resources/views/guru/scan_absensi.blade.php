@extends('layouts.guru')

@section('content')
<style>
    .header-info { background: white; border-radius: 12px; padding: 15px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 10px rgba(0,0,0,0.05); margin-bottom: 20px; }
    .header-info .item { text-align: center; }
    .header-info .item .label { font-size: 0.75rem; color: #666; }
    .header-info .item .value { font-weight: 700; font-size: 1rem; }
    .btn-back { background-color: #d1f0e5; color: #0b6b4f; width: 45px; height: 45px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; text-decoration: none; }

    .scan-card { background: white; border-radius: 16px; padding: 20px; text-align: center; box-shadow: 0 4px 10px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; }
    .scan-title { font-weight: 700; font-size: 1.2rem; margin-top: 15px; }
    .scan-desc { font-size: 0.85rem; color: #555; }

    .table-card { background: white; border-radius: 16px; padding: 15px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; height: 100%; }
    .table thead th { background-color: #f8f9fa; border-bottom: none; font-weight: 700; text-align: center; padding: 10px; }
    .table tbody td { text-align: center; vertical-align: middle; padding: 10px; }
    .badge-status { padding: 5px 10px; border-radius: 20px; font-weight: 600; font-size: 0.75rem; }
</style>

<div class="header-info">
    <a href="{{ url('/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuan->id) }}" class="btn-back"><i class="fa-solid fa-arrow-left"></i></a>
    <div class="item"><div class="label">Kelas</div><div class="value">{{ $jadwal->kelas }}</div></div>
    <div class="item"><div class="label">Mata Pelajaran</div><div class="value">{{ $jadwal->mata_pelajaran }}</div></div>
    <div class="item"><div class="label">Tanggal</div><div class="value">{{ \Carbon\Carbon::parse($pertemuan->tanggal)->isoFormat('D MMM YYYY') }}</div></div>
</div>

<div class="row">
    <!-- Kolom QR Statis -->
    <div class="col-md-4 mb-4">
        <div class="scan-card">
            <!-- Gambar QR yang berisi link absensi untuk di-scan HP -->
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=250x250&data={{ url('/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuan->id.'/manual') }}" alt="QR Code Absensi" style="width: 100%; max-width: 250px; border-radius: 12px;">
            <h5 class="scan-title">Scan QR Code</h5>
            <p class="scan-desc">Scan QR Code ini menggunakan kamera HP untuk melakukan absensi</p>
        </div>
    </div>

    <!-- Kolom Hadir -->
    <div class="col-md-4 mb-4">
        <div class="table-card">
            <h6 class="fw-bold mb-3">Teridentifikasi Hadir</h6>
            <table class="table">
                <thead><tr><th>No</th><th>Nama</th><th>Status</th></tr></thead>
                <tbody id="table-hadir">
                    @foreach($absensi->where('status', 'Hadir') as $index => $a)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $a->santri->nama ?? '-' }}</td>
                            <td><span class="badge-status bg-success-subtle text-success">✓ Hadir</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Kolom Tidak Hadir -->
    <div class="col-md-4 mb-4">
        <div class="table-card">
            <h6 class="fw-bold mb-3">Tidak Hadir Hari ini</h6>
            <table class="table">
                <thead><tr><th>No</th><th>Nama</th><th>Status</th></tr></thead>
                <tbody>
                    @php
                        $santriHadir = $absensi->where('status', 'Hadir')->pluck('santri_id')->toArray();
                        $santriTidakHadir = $santris->whereNotIn('id', $santriHadir);
                    @endphp
                    @forelse($santriTidakHadir as $index => $s)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $s->nama }}</td>
                            <td><span class="badge-status bg-danger-subtle text-danger">Alfa</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted">Semua santri hadir.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection