@extends('layouts.app')

@section('content')

<div class="nilai-santri-page">
    <div class="page-header">
        <a href="{{ route('admin.laporan') }}" class="back-btn" aria-label="Kembali ke laporan">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <div>
            <h2>Absensi Santri</h2>
            <p>Rekap Absensi Santri TQA Darussalam</p>
        </div>
    </div>

    <form method="GET" action="{{ route('absensi.santri.index') }}">
        <div class="filter-card">
            <div class="filter-field">
                <label for="attendanceClass" class="sr-only">Cari Kelas</label>
                <input type="search" id="attendanceClass" name="kelas" placeholder="Cari Kelas..." value="{{ $selectedKelas !== 'Semua' ? $selectedKelas : '' }}">
            </div>
            <div class="filter-field">
                <label for="attendanceSubject">Mata Pelajaran</label>
                <select id="attendanceSubject" name="mata_pelajaran">
                    <option value="Semua" @selected($selectedMapel === 'Semua')>Semua Mata Pelajaran</option>
                    @foreach ($mapelOptions as $mapelOption)
                        <option value="{{ $mapelOption }}" @selected($selectedMapel === $mapelOption)>{{ $mapelOption }}</option>
                    @endforeach
                </select>
            </div>
            <div class="filter-field">
                <label for="attendanceHari">Hari</label>
                <select id="attendanceHari" name="hari">
                    <option value="Semua" @selected($selectedHari === 'Semua')>Semua Hari</option>
                    @foreach ($hariOptions as $hariOption)
                        <option value="{{ $hariOption }}" @selected($selectedHari === $hariOption)>{{ $hariOption }}</option>
                    @endforeach
                </select>
            </div>
            <div class="filter-field">
                <label for="attendanceSemester">Semester</label>
                <select id="attendanceSemester" name="semester">
                    <option value="Semua" @selected($selectedSemester === 'Semua')>Semua</option>
                    <option value="Ganjil" @selected($selectedSemester === 'Ganjil')>Ganjil</option>
                    <option value="Genap" @selected($selectedSemester === 'Genap')>Genap</option>
                </select>
            </div>
        </div>
        <div class="filter-submit-row">
            <button type="submit" class="btn-tampilkan">
                <i class="fa-solid fa-filter me-2" aria-hidden="true"></i>Tampilkan
            </button>
        </div>
    </form>

    <div class="table-card">
        <div class="table-heading">
            <h3>Daftar Jadwal Absensi</h3>
        </div>
        <div class="table-responsive">
            <table class="table attendance-table" id="attendanceTable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kelas</th>
                        <th>Mata Pelajaran</th>
                        <th>Guru</th>
                        <th>Hari</th>
                        <th>Waktu</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($jadwals as $index => $jadwal)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ strtoupper($jadwal->kelas) }}</td>
                            <td>{{ strtoupper($jadwal->mata_pelajaran) }}</td>
                            <td>{{ $jadwal->guru }}</td>
                            <td>{{ $jadwal->hari }}</td>
                            <td>{{ $jadwal->waktu_mulai }} - {{ $jadwal->waktu_selesai }}</td>
                            <td>
                                <a href="{{ route('absensi.santri.detail', $jadwal->id) }}" class="btn-detail">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-row">Tidak ada jadwal untuk filter ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection