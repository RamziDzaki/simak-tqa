@extends('layouts.guru')

@section('content')
<style>
    .absensi { --hijau: #005c4b; --hijau-muda: #dcfce7; --bayangan: 0 3px 0 rgba(34, 139, 74, 0.3); }

    .absensi .page-header { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; margin-bottom: 18px; }
    .absensi .header-left { display: flex; align-items: center; gap: 28px; }
    .absensi .btn-back { background: var(--hijau-muda); color: var(--hijau); width: 62px; height: 58px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.8rem; text-decoration: none; }
    .absensi .title-area h2 { margin: 0; font-weight: 700; font-size: 1.6rem; color: #111; }
    .absensi .title-area p { margin: 0; color: #111; font-weight: 600; font-size: 0.95rem; }
    .absensi .btn-export { min-width: 196px; justify-content: center; border: 2px solid var(--hijau); color: #111; background: #fff; padding: 8px 20px; border-radius: 6px; font-weight: 700; text-decoration: none; display: flex; align-items: center; gap: 22px; }
    .absensi .btn-export i { font-size: 1.3rem; }

    .absensi .info-card { background: #fff; border: 1px solid #cfe8d6; border-radius: 26px; padding: 10px 15px; display: flex; align-items: stretch; flex-wrap: wrap; box-shadow: var(--bayangan); margin-bottom: 14px; }
    .absensi .info-item { flex: 1; min-width: 220px; display: flex; align-items: center; justify-content: center; gap: 15px; padding: 16px 10px; }
    .absensi .info-item:first-child { flex: 1.25; }
    .absensi .info-item + .info-item { border-left: 2px solid #bbb; }
    .absensi .info-text { text-align: center; }
    .absensi .info-label { display: block; font-weight: 600; color: #111; }
    .absensi .info-value { display: block; font-weight: 700; color: #111; }
    .absensi .icon-circle, .absensi .btn-back-circle { background: var(--hijau-muda); color: var(--hijau); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; text-decoration: none; }
    .absensi .icon-circle { width: 46px; height: 46px; font-size: 1.2rem; }
    .absensi .btn-back-circle { width: 66px; height: 66px; font-size: 1.8rem; margin-right: 15px; }

    .absensi .search-wrapper { display: flex; flex-wrap: wrap; gap: 25px; margin-bottom: 12px; }
    .absensi .search-input { flex: 1; min-width: 220px; position: relative; }
    .absensi .search-input input { width: 100%; height: 100%; padding: 10px 12px 10px 60px; border-radius: 6px; border: 1px solid #ddd; background: #fff; outline: none; }
    .absensi .search-input i { position: absolute; left: 18px; top: 50%; transform: translateY(-50%); color: #555; font-size: 1.3rem; }
    .absensi .btn-simpan { min-width: 240px; justify-content: center; background: var(--hijau); color: #fff; border: none; padding: 10px 25px; border-radius: 6px; font-weight: 700; display: flex; align-items: center; gap: 14px; }
    .absensi .btn-simpan i { font-size: 1.5rem; }

    .absensi .table-card { background: #fff; border: 1px solid #cfe8d6; border-radius: 10px; padding-bottom: 18px; box-shadow: var(--bayangan); overflow: hidden; }
    .absensi .table-title { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; padding: 18px; }
    .absensi .table-title .form-check { display: flex; align-items: center; gap: 14px; margin: 0; padding: 0; }
    .absensi .table-title .form-check-input { width: 19px; height: 19px; margin: 0; float: none; border: 2px solid #111; }
    .absensi .table-title .form-check-input:checked { background-color: var(--hijau); border-color: var(--hijau); }
    .absensi .table { margin: 0; }
    .absensi .table thead th { background: #e6efea; border: none; font-weight: 700; text-align: center; padding: 20px 12px; }
    .absensi .table tbody td { text-align: center; vertical-align: middle; padding: 14px 12px; font-weight: 500; border-bottom: 2px solid #c4c4c4; }
    .absensi .table th.col-nama, .absensi .table td.col-nama { text-align: left; }

    .absensi .custom-radio { appearance: none; width: 19px; height: 19px; border: 2px solid #111; border-radius: 50%; outline: none; cursor: pointer; vertical-align: middle; }
    .absensi .custom-radio:focus-visible { outline: 2px solid var(--hijau); outline-offset: 2px; }
    .absensi .custom-radio.hadir:checked { border-color: var(--hijau); background: var(--hijau); }
    .absensi .custom-radio.izin:checked { border-color: #ff8c00; background: #ff8c00; }
    .absensi .custom-radio.sakit:checked { border-color: #ff007f; background: #ff007f; }
    .absensi .custom-radio.alpha:checked { border-color: #f00; background: #f00; }

    .absensi .btn-detail { background: var(--hijau); color: #fff; border: none; padding: 5px 13px; border-radius: 6px; font-size: 0.8rem; font-weight: 600; }

    @media (max-width: 768px) {
        .absensi .info-item + .info-item { border-left: none; border-top: 1px solid #ddd; }
        .absensi .btn-simpan { width: 100%; }
    }
</style>

<div class="absensi">
    <!-- Header -->
    <div class="page-header">
        <div class="header-left">
            <a href="{{ url('/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuan->id) }}" class="btn-back"><i class="fa-solid fa-arrow-left"></i></a>
            <div class="title-area">
                <h2>Absensi Manual</h2>
                <p>Kelola Absensi Santri TQA Darussalam</p>
            </div>
        </div>
        <a href="{{ url('/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuan->id.'/cetak') }}" target="_blank" class="btn-export">
            <i class="fa-solid fa-download"></i> Export
        </a>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Info Jadwal -->
    <div class="info-card">
        <div class="info-item">
            <a href="{{ url('/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuan->id) }}" class="btn-back-circle"><i class="fa-solid fa-arrow-left"></i></a>
            <div class="icon-circle"><i class="fa-solid fa-door-open"></i></div>
            <div class="info-text">
                <span class="info-label">Kelas</span>
                <span class="info-value">{{ $jadwal->kelas }}</span>
            </div>
        </div>
        <div class="info-item">
            <div class="icon-circle"><i class="fa-solid fa-table-list"></i></div>
            <div class="info-text">
                <span class="info-label">Mata Pelajaran</span>
                <span class="info-value">{{ $jadwal->mata_pelajaran }}</span>
            </div>
        </div>
        <div class="info-item">
            <div class="icon-circle"><i class="fa-regular fa-calendar-days"></i></div>
            <div class="info-text">
                <span class="info-label">Tanggal</span>
                <span class="info-value">{{ \Carbon\Carbon::parse($pertemuan->tanggal)->locale('id')->isoFormat('D MMM YYYY') }}</span>
            </div>
        </div>
    </div>

    <form action="{{ url('/guru/jadwal/'.$jadwal->id.'/absensi/'.$pertemuan->id.'/manual') }}" method="POST">
        @csrf
        <!-- Search & Simpan -->
        <div class="search-wrapper">
            <div class="search-input">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" id="searchInput" placeholder="Cari Nama Santri..." onkeyup="filterTable()" onkeydown="if (event.key === 'Enter') event.preventDefault()">
            </div>
            <button type="submit" class="btn-simpan">
                <i class="fa-regular fa-floppy-disk"></i> Simpan Absensi
            </button>
        </div>

        <!-- Tabel Absensi -->
        <div class="table-card">
            <div class="table-title">
                <h5 class="fw-bold m-0">Daftar Absensi Santri</h5>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="hadirSemua" onclick="tandaiHadirSemua()">
                    <label class="form-check-label fw-bold" for="hadirSemua">Tandai Hadir Semua</label>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table" id="absensiTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th class="col-nama">Nama Santri</th>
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
                                <td class="col-nama fw-bold">{{ $s->nama }}</td>
                                <td>
                                    <input type="radio" name="status[{{ $s->id }}]" value="Hadir" class="custom-radio hadir" {{ (isset($absensi[$s->id]) && $absensi[$s->id]->status == 'Hadir') ? 'checked' : '' }}>
                                </td>
                                <td>
                                    <input type="radio" name="status[{{ $s->id }}]" value="Izin" class="custom-radio izin" {{ (isset($absensi[$s->id]) && $absensi[$s->id]->status == 'Izin') ? 'checked' : '' }}>
                                </td>
                                <td>
                                    <input type="radio" name="status[{{ $s->id }}]" value="Sakit" class="custom-radio sakit" {{ (isset($absensi[$s->id]) && $absensi[$s->id]->status == 'Sakit') ? 'checked' : '' }}>
                                </td>
                                <td>
                                    <input type="radio" name="status[{{ $s->id }}]" value="Alfa" class="custom-radio alpha" {{ (isset($absensi[$s->id]) && $absensi[$s->id]->status == 'Alfa') ? 'checked' : '' }}>
                                </td>
                                <td>
                                    <button type="button" class="btn-detail">Detail</button>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center text-muted">Belum ada data santri di kelas ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
    // Fitur Tandai Hadir Semua
    function tandaiHadirSemua() {
        const checked = document.getElementById('hadirSemua').checked;
        const radios = document.querySelectorAll('.custom-radio.hadir');
        radios.forEach(radio => {
            radio.checked = checked;
        });
    }

    // Fitur Pencarian Nama Santri
    function filterTable() {
        const input = document.getElementById('searchInput');
        const filter = input.value.toLowerCase();
        const table = document.getElementById('absensiTable');
        const rows = table.getElementsByTagName('tr');

        for (let i = 1; i < rows.length; i++) {
            const nama = rows[i].getElementsByTagName('td')[1];
            if (nama) {
                const textValue = nama.textContent || nama.innerText;
                rows[i].style.display = textValue.toLowerCase().indexOf(filter) > -1 ? '' : 'none';
            }
        }
    }
</script>
@endpush

@endsection