@extends('layouts.cetak')

@section('title', 'Rekap Absensi Pertemuan')
@section('page-size', 'A4 portrait')
@section('kembali', $kembaliUrl ?? url('/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuan->id.'/manual'))

@section('content')
    <div class="sheet-head">
        <div>
            <h1 class="brand-name">TQA Darussalam</h1>
            <p class="brand-sub">Rekap Absensi Santri</p>
        </div>
        <div>
            <p class="doc-title">Pertemuan ke-{{ $pertemuan->pertemuan_ke }}</p>
            <p class="doc-date">{{ \Carbon\Carbon::parse($pertemuan->tanggal)->locale('id')->isoFormat('dddd, D MMMM YYYY') }}</p>
        </div>
    </div>

    <div class="meta-grid">
        <div class="meta-item">
            <span class="meta-label">Kelas</span>
            <span class="meta-value">{{ $jadwal->kelas }}</span>
        </div>
        <div class="meta-item">
            <span class="meta-label">Mata Pelajaran</span>
            <span class="meta-value">{{ $jadwal->mata_pelajaran }}</span>
        </div>
        <div class="meta-item">
            <span class="meta-label">Tanggal</span>
            <span class="meta-value">{{ \Carbon\Carbon::parse($pertemuan->tanggal)->locale('id')->isoFormat('D MMMM YYYY') }}</span>
        </div>
        <div class="meta-item">
            <span class="meta-label">Guru</span>
            <span class="meta-value">{{ $guru->name }}</span>
        </div>
    </div>

    <table class="rekap">
        <thead>
            <tr>
                <th class="col-no">No</th>
                <th>Nama Santri</th>
                <th class="col-status">Status Santri</th>
                <th class="col-status">Kehadiran</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rekap as $baris)
                <tr>
                    <td class="col-no">{{ $loop->iteration }}</td>
                    <td>{{ $baris['nama'] }}</td>
                    <td class="col-status">
                        @php $statusSantri = $baris['status_santri'] ?? 'Aktif'; @endphp
                        <span class="badge {{ $statusSantri === 'Nonaktif' ? 'badge-nonaktif' : 'badge-aktif' }}">
                            {{ $statusSantri }}
                        </span>
                    </td>
                    <td class="col-status">
                        @php
                            $kelasBadge = match ($baris['status']) {
                                'Hadir' => 'badge-hadir',
                                'Izin' => 'badge-izin',
                                'Sakit' => 'badge-sakit',
                                'Alfa' => 'badge-alfa',
                                default => 'badge-belum',
                            };
                        @endphp
                        <span class="badge {{ $kelasBadge }}">{{ $baris['status'] }}</span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center text-muted" style="padding: 24px;">Belum ada santri di kelas ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="summary">
        <span>Total: {{ $rekap->count() }}</span>
        <span>Hadir: {{ $ringkasan['Hadir'] }}</span>
        <span>Izin: {{ $ringkasan['Izin'] }}</span>
        <span>Sakit: {{ $ringkasan['Sakit'] }}</span>
        <span>Alfa: {{ $ringkasan['Alfa'] }}</span>
        <span>Belum Absen: {{ $ringkasan['Belum Absen'] }}</span>
    </div>
@endsection
