@extends('layouts.cetak')

@section('title', 'Rekap Nilai Santri')
@section('page-size', 'A4 landscape')
@section('sheet-width', '1120px')
@section('kembali', $kembaliUrl)

@section('content')
    <div class="sheet-head">
        <div>
            <h1 class="brand-name">TQA Darussalam</h1>
            <p class="brand-sub">Rekap Nilai Santri</p>
        </div>
        <div>
            <p class="doc-title">Laporan Nilai Santri</p>
            <p class="doc-date">{{ \Carbon\Carbon::now('Asia/Jakarta')->locale('id')->isoFormat('D MMMM YYYY') }}</p>
        </div>
    </div>

    <div class="meta-grid">
        <div class="meta-item">
            <span class="meta-label">Kelas</span>
            <span class="meta-value">{{ $kelas ?: 'Semua Kelas' }}</span>
        </div>
        <div class="meta-item">
            <span class="meta-label">Mata Pelajaran</span>
            <span class="meta-value">{{ $mapel ?: 'Semua Mata Pelajaran' }}</span>
        </div>
        <div class="meta-item">
            <span class="meta-label">Jumlah Santri</span>
            <span class="meta-value">{{ $rekap->count() }}</span>
        </div>
        <div class="meta-item">
            <span class="meta-label">Jumlah Mapel</span>
            <span class="meta-value">{{ $daftarMapel->count() }}</span>
        </div>
        <div class="meta-item">
            <span class="meta-label">Tahun</span>
            <span class="meta-value">{{ $tahun }}</span>
        </div>
        <div class="meta-item">
            <span class="meta-label">Semester</span>
            <span class="meta-value">{{ $semester }}</span>
        </div>
    </div>

    <table class="rekap">
        <thead>
            <tr>
                <th class="col-no">No</th>
                <th>Nama Santri</th>
                <th>Kelas</th>
                <th class="col-status">Status</th>
                @foreach($daftarMapel as $namaMapel)
                    <th class="col-mapel">{{ $namaMapel }}</th>
                @endforeach
                <th class="col-grade">Rata-rata</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rekap as $index => $baris)
                <tr>
                    <td class="col-no">{{ $index + 1 }}</td>
                    <td>{{ $baris['nama'] }}</td>
                    <td>{{ $baris['kelas'] }}</td>
                    <td class="col-status">
                        <span class="badge {{ $baris['status_santri'] === 'Nonaktif' ? 'badge-nonaktif' : 'badge-aktif' }}">
                            {{ $baris['status_santri'] }}
                        </span>
                    </td>
                    @foreach($daftarMapel as $namaMapel)
                        <td class="col-mapel">{{ $baris['nilai'][$namaMapel] ?? '-' }}</td>
                    @endforeach
                    <td class="col-grade">{{ $baris['rata'] === null ? '-' : number_format($baris['rata'], 1) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ 5 + $daftarMapel->count() }}" class="text-center text-muted" style="padding: 24px;">Belum ada data santri.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
