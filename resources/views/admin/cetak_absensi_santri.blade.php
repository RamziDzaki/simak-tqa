@extends('layouts.cetak')

@section('title', 'Rekap Kehadiran Santri')
@section('page-size', 'A4 portrait')
@section('kembali', $kembaliUrl)

@section('content')
    <div class="sheet-head">
        <div>
            <h1 class="brand-name">TQA Darussalam</h1>
            <p class="brand-sub">Rekap Kehadiran Santri</p>
        </div>
        <div>
            <p class="doc-title">Laporan Absensi Santri</p>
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
            <span class="meta-label">Santri Nonaktif</span>
            <span class="meta-value">{{ $ringkasan['Nonaktif'] }}</span>
        </div>
    </div>

    <table class="rekap">
        <thead>
            <tr>
                <th class="col-no">No</th>
                <th>Nama Santri</th>
                <th>Kelas</th>
                <th class="col-status">Status</th>
                <th class="col-count">Hadir</th>
                <th class="col-count">Izin</th>
                <th class="col-count">Sakit</th>
                <th class="col-count">Alfa</th>
                <th class="col-count">Total</th>
                <th class="col-grade">% Kehadiran</th>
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
                    <td class="col-count">{{ $baris['hadir'] }}</td>
                    <td class="col-count">{{ $baris['izin'] }}</td>
                    <td class="col-count">{{ $baris['sakit'] }}</td>
                    <td class="col-count">{{ $baris['alfa'] }}</td>
                    <td class="col-count">{{ $baris['total'] }}</td>
                    <td class="col-grade">{{ $baris['total'] > 0 ? number_format($baris['persen'], 1).'%' : '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-center text-muted" style="padding: 24px;">Belum ada data santri.</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4">Total</td>
                <td class="col-count">{{ $ringkasan['Hadir'] }}</td>
                <td class="col-count">{{ $ringkasan['Izin'] }}</td>
                <td class="col-count">{{ $ringkasan['Sakit'] }}</td>
                <td class="col-count">{{ $ringkasan['Alfa'] }}</td>
                <td class="col-count">{{ $ringkasan['Total'] }}</td>
                <td class="col-grade">{{ $ringkasan['Total'] > 0 ? number_format($ringkasan['Persen'], 1).'%' : '-' }}</td>
            </tr>
        </tfoot>
    </table>
@endsection
