@extends('layouts.app')

@section('content')
<div class="p-8">

<<<<<<< HEAD
    <!-- PENAMPIL PESAN ERROR & SUKSES -->
    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
=======
    $totalPertemuan = \App\Models\Pertemuan::whereIn('jadwal_id', $jadwals->pluck('id'))->count();
    $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
    $jam = fn($t) => str_replace(':', '.', substr($t, 0, 5));
@endphp

<style>
    :root { --hijau: #0b6b4f; --hijau-muda: #d1f0e5; --abu: #64748b; }

    .atur-header { display: flex; align-items: center; gap: 16px; margin-bottom: 22px; }
    .btn-kembali { width: 48px; height: 48px; border-radius: 12px; background: var(--hijau-muda); color: var(--hijau); display: flex; align-items: center; justify-content: center; text-decoration: none; font-size: 1.2rem; }
    .atur-header h2 { margin: 0; font-size: 1.5rem; font-weight: 700; color: #111; }
    .atur-header p { margin: 2px 0 0; font-size: .85rem; color: #333; font-weight: 500; }

    .tab-bar { display: flex; align-items: center; gap: 0; margin-bottom: 16px; flex-wrap: wrap; }
    .tab-bar .tabs { display: flex; }
    .tab-item { padding: 10px 26px; font-size: .85rem; font-weight: 600; text-decoration: none; border-radius: 8px 8px 0 0; }
    .tab-item.aktif { background: var(--hijau); color: #fff; }
    .tab-item.pasif { background: var(--hijau-muda); color: var(--hijau); }
    .tab-bar .btn-simpan { margin-left: auto; background: var(--hijau); color: #fff; border: 0; padding: 10px 20px; border-radius: 8px; font-weight: 600; font-size: .85rem; text-decoration: none; }

    .kartu { background: #fff; border-radius: 12px; padding: 18px 22px; margin-bottom: 16px; box-shadow: 0 2px 6px rgba(0,0,0,.06); }

    .info-kelas { display: flex; align-items: center; gap: 28px; flex-wrap: wrap; }
    .info-kelas .ikon { width: 52px; height: 52px; border-radius: 12px; background: var(--hijau-muda); color: var(--hijau); display: flex; align-items: center; justify-content: center; font-size: 1.4rem; }
    .info-kelas .nama strong { display: block; font-size: .95rem; }
    .info-kelas .nama small { color: var(--abu); }
    .info-kelas .guru { flex: 1; min-width: 200px; border-right: 1px solid #e5e7eb; padding-right: 24px; }
    .info-kelas label { font-size: .72rem; color: var(--abu); display: block; margin-bottom: 4px; }
    .info-kelas select { width: 100%; border: 1px solid #d1d5db; border-radius: 8px; padding: 8px 10px; font-size: .85rem; }
    .statistik { display: flex; align-items: center; gap: 12px; }
    .statistik i { color: #111; font-size: 1.1rem; }
    .statistik small { display: block; font-size: .72rem; color: var(--abu); }
    .statistik b { font-size: 1.15rem; }

    .periode h6, .tabel-jadwal h6 { font-weight: 700; margin: 0 0 12px; font-size: 1rem; }
    .periode-grid { display: flex; align-items: flex-end; gap: 18px; flex-wrap: wrap; }
    .periode-grid .field { flex: 1; min-width: 180px; }
    .periode-grid .field.kecil { flex: 0 0 120px; min-width: 100px; }
    .periode-grid label { font-size: .75rem; color: var(--abu); display: block; margin-bottom: 4px; }
    .periode-grid input { width: 100%; border: 1px solid #d1d5db; border-radius: 8px; padding: 9px 10px; font-size: .85rem; }
    .periode-grid .catatan { font-size: .68rem; color: var(--abu); margin-top: 4px; }
    .btn-generate { background: var(--hijau); color: #fff; border: 0; padding: 10px 22px; border-radius: 8px; font-weight: 600; font-size: .85rem; white-space: nowrap; }

    .tabel-jadwal .judul { display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px; }
    .btn-tambah { background: var(--hijau); color: #fff; border: 0; padding: 9px 20px; border-radius: 8px; font-weight: 600; font-size: .85rem; }
    .tabel-jadwal table { width: 100%; border-collapse: collapse; text-align: center; }
    .tabel-jadwal th { background: #e6f3ee; padding: 12px 8px; font-size: .85rem; font-weight: 700; }
    .tabel-jadwal td { padding: 12px 8px; font-size: .85rem; border-bottom: 1px solid #eef0f2; }
    .pill-hari { display: inline-block; padding: 4px 18px; border-radius: 20px; font-size: .72rem; font-weight: 700; background: #fbe4f3; color: #9d2b73; text-transform: uppercase; }
    .pill-hari.h-selasa { background: #e0e7ff; color: #3b4ba8; }
    .pill-hari.h-rabu { background: #dcfce7; color: #166534; }
    .pill-hari.h-kamis { background: #fef3c7; color: #92400e; }
    .pill-hari.h-jumat { background: #cffafe; color: #155e75; }
    .pill-hari.h-sabtu { background: #ffedd5; color: #9a3412; }
    .pill-hari.h-minggu { background: #fee2e2; color: #991b1b; }
    .aksi { display: inline-flex; gap: 8px; }
    .aksi button { width: 34px; height: 34px; border: 0; border-radius: 8px; font-size: .9rem; }
    .btn-edit { background: #fef3c7; color: #d97706; }
    .btn-hapus { background: #fee2e2; color: #dc2626; }
    .kosong { padding: 28px 0; color: var(--abu); font-size: .9rem; }

    .modal-jadwal .modal-content { border-radius: 14px; border: 0; }
    .modal-jadwal .modal-header { background: var(--hijau); color: #fff; border-radius: 14px 14px 0 0; }
    .modal-jadwal .btn-close { filter: invert(1); }
    .modal-jadwal label { font-size: .8rem; font-weight: 600; margin-bottom: 4px; }
    .modal-jadwal .btn-simpan-modal { background: var(--hijau); color: #fff; font-weight: 600; border: 0; }

    @media (max-width: 768px) {
        .info-kelas .guru { border-right: 0; padding-right: 0; }
        .tabel-jadwal { overflow-x: auto; }
    }
</style>

{{-- Header --}}
<div class="atur-header">
    <a href="{{ $urlBack }}" class="btn-kembali" aria-label="Kembali"><i class="fa-solid fa-arrow-left"></i></a>
    <div>
        <h2>Jadwal Kelas {{ ucwords(strtolower($kelas->nama_kelas)) }}</h2>
        <p>Kelola data Jadwal TQA Darussalam</p>
    </div>
</div>

{{-- Notifikasi --}}
@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif
@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
        </ul>
    </div>
@endif

{{-- Tab --}}
<div class="tab-bar">
    <div class="tabs">
        <a class="tab-item aktif" aria-current="page">Pengaturan Jadwal</a>
        <a href="{{ $urlPertemuan }}" class="tab-item pasif">Daftar Pertemuan ({{ $totalPertemuan }})</a>
    </div>
    <button type="submit" form="formPeriode" class="btn-simpan"><i class="fa-solid fa-rotate"></i> Generate Jadwal</button>
</div>

{{-- Info kelas --}}
<div class="kartu info-kelas">
    <div class="ikon"><i class="fa-solid fa-door-open"></i></div>
    <div class="nama">
        <strong>{{ strtoupper($kelas->nama_kelas) }}</strong>
        <small>{{ $kelas->ruangan ?? 'Ruangan belum diatur' }}</small>
    </div>
    <div class="guru">
        <label for="guruDefault">Guru</label>
        <select id="guruDefault">
            @foreach ($gurus as $guru)
                <option value="{{ $guru->name ?? $guru->nama }}">{{ $guru->name ?? $guru->nama }}</option>
            @endforeach
        </select>
    </div>
    <div class="statistik">
        <i class="fa-solid fa-users"></i>
        <div><small>Kapasitas</small><b>{{ $kelas->kapasitas ?? 0 }}</b></div>
    </div>
    <div class="statistik">
        <i class="fa-solid fa-user"></i>
        <div><small>Jumlah Santri</small><b>{{ $kelas->jumlah_santri ?? 0 }}</b></div>
    </div>
</div>

{{-- Periode pembelajaran + generate --}}
<form id="formPeriode" action="{{ $urlGenerate }}" method="POST" class="kartu periode">
    @csrf
    <h6>Periode Pembelajaran</h6>
    <div class="periode-grid">
        <div class="field">
            <label for="tgl_mulai">*Tanggal Mulai</label>
            <input type="date" id="tgl_mulai" name="tgl_mulai" value="{{ old('tgl_mulai') }}" required>
>>>>>>> upstream/main
        </div>
    @endif

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
            {{ session('error') }}
        </div>
<<<<<<< HEAD
    @endif

    <!-- Header: Tombol Back & Judul -->
    <div class="flex items-center gap-4 mb-6">
        <a href="{{ url('/admin/jadwal') }}" class="w-12 h-12 bg-[#E6F4EA] text-[#2E5F4F] rounded-lg flex items-center justify-center hover:bg-[#d1f0e5] transition">
            <i class="fa-solid fa-arrow-left text-xl"></i>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Jadwal Kelas {{ $kelas->nama_kelas }}</h1>
            <p class="text-sm text-gray-500 mt-1">Kelola data Jadwal TQA Darussalam</p>
        </div>
    </div>

    <!-- Tab & Tombol Simpan Jadwal -->
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div class="flex bg-[#E6F4EA] p-1.5 rounded-lg w-fit">
            <a href="{{ url('/admin/jadwal/'.$kelas->id.'/atur') }}" class="px-6 py-2 text-sm bg-[#2E5F4F] text-white font-bold shadow-sm rounded-md flex items-center gap-2 transition">
                Pengaturan Jadwal
            </a>
            <a href="{{ url('/admin/jadwal/'.$kelas->id.'/daftar-pertemuan') }}" class="px-6 py-2 text-sm text-gray-600 hover:text-[#2E5F4F] font-medium rounded-md flex items-center gap-2 transition">
                Daftar Pertemuan
            </a>
        </div>
        
        <button class="bg-[#2E5F4F] hover:bg-[#234a3e] text-white text-sm font-bold py-2.5 px-6 rounded-lg transition flex items-center gap-2">
            <i class="fa-solid fa-floppy-disk"></i> Simpan Jadwal
=======
        <button type="submit" class="btn-generate"
                onclick="return confirm('Generate ulang akan menyelaraskan tanggal pertemuan dan menambah pertemuan baru. Pertemuan yang sudah memiliki absensi atau subbab tidak akan diubah; bila perubahan menyentuh data itu, seluruh proses dibatalkan. Pertemuan berlebih yang masih kosong akan dihapus. Lanjutkan?')">
            <i class="fa-solid fa-rotate"></i> Generate Jadwal
>>>>>>> upstream/main
        </button>
    </div>

    <!-- Kartu Info Kelas -->
    <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-[#E6F4EA] text-[#2E5F4F] rounded-full flex items-center justify-center flex-shrink-0">
                <i class="fa-solid fa-door-open text-xl"></i>
            </div>
            <div>
                <h3 class="font-bold text-lg text-gray-900">{{ $kelas->nama_kelas }}</h3>
                <p class="text-sm text-gray-500">{{ $kelas->ruangan }}</p>
            </div>
        </div>
        <div class="flex items-center gap-8 border-t md:border-t-0 md:border-l border-gray-200 pt-4 md:pt-0 md:pl-8">
            <div>
                <p class="text-xs text-gray-500 mb-1 flex items-center gap-1"><i class="fa-solid fa-users text-gray-400"></i> Kapasitas</p>
                <p class="font-bold text-lg text-gray-900 text-center">{{ $kelas->kapasitas }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 mb-1 flex items-center gap-1"><i class="fa-solid fa-user text-gray-400"></i> Jumlah Santri</p>
                <p class="font-bold text-lg text-gray-900 text-center">{{ $kelas->jumlah_santri ?? 20 }}</p>
            </div>
        </div>
    </div>

<<<<<<< HEAD
    <!-- Form Periode & Generate -->
    <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm mb-6 flex flex-col lg:flex-row gap-6 lg:divide-x lg:divide-gray-200">
        
        <!-- Kiri: Form Tanggal & Jam -->
        <div class="flex-1">
            <h4 class="font-bold text-gray-800 mb-4 text-md">Periode Pembelajaran</h4>
            <form id="formGenerate" action="{{ url('/admin/jadwal/'.$kelas->id.'/generate-pertemuan') }}" method="POST">
                @csrf
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Tanggal Mulai</label>
                        <input type="date" name="tgl_mulai" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-[#2E5F4F] focus:border-[#2E5F4F] outline-none text-gray-600" required>
=======
    <table>
        <thead>
            <tr>
                <th>Hari</th>
                <th>Waktu</th>
                <th>Mata Pelajaran</th>
                <th>Guru Pengajar</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($jadwals as $j)
                <tr>
                    <td><span class="pill-hari h-{{ strtolower($j->hari) }}">{{ $j->hari }}</span></td>
                    <td>{{ $jam($j->waktu_mulai) }} - {{ $jam($j->waktu_selesai) }}</td>
                    <td>{{ $j->mata_pelajaran }}</td>
                    <td>{{ $j->guru }}</td>
                    <td>
                        <div class="aksi">
                            <button type="button" class="btn-edit" title="Ubah"
                                data-id="{{ $j->id }}"
                                data-hari="{{ $j->hari }}"
                                data-mulai="{{ substr($j->waktu_mulai, 0, 5) }}"
                                data-selesai="{{ substr($j->waktu_selesai, 0, 5) }}"
                                data-mapel="{{ $j->mata_pelajaran }}"
                                data-guru="{{ $j->guru }}">
                                <i class="fa-solid fa-pen"></i>
                            </button>
                            <form action="{{ $urlDestroy }}/{{ $j->id }}" method="POST"
                                  onsubmit="return confirm('Hapus jadwal ini? Penghapusan akan ditolak jika jadwal sudah memiliki absensi, nilai, atau subbab.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-hapus" title="Hapus"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="kosong">Belum ada jadwal. Klik "Tambah Jadwal" untuk mulai.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Modal tambah / ubah --}}
<div class="modal fade modal-jadwal" id="modalJadwal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="formJadwal" method="POST" action="{{ $urlStore }}" class="modal-content">
            @csrf
            <span id="methodSpoof"></span>
            <input type="hidden" name="kelas" value="{{ $kelas->nama_kelas }}">

            <div class="modal-header">
                <h5 class="modal-title" id="judulModal">Tambah Jadwal</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <div class="modal-body">
                <div class="mb-3">
                    <label for="fHari">Hari</label>
                    <select class="form-select" id="fHari" name="hari" required>
                        @foreach ($hariList as $h) <option value="{{ $h }}">{{ $h }}</option> @endforeach
                    </select>
                </div>
                <div class="row mb-3">
                    <div class="col">
                        <label for="fMulai">Waktu mulai</label>
                        <input type="time" class="form-control" id="fMulai" name="waktu_mulai" required>
>>>>>>> upstream/main
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Tanggal Selesai</label>
                        <input type="date" name="tgl_selesai" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-[#2E5F4F] focus:border-[#2E5F4F] outline-none text-gray-600" required>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Jam Mulai</label>
                        <input type="time" name="jam_mulai" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-[#2E5F4F] focus:border-[#2E5F4F] outline-none text-gray-600" required>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Jam Selesai</label>
                        <input type="time" name="jam_selesai" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-[#2E5F4F] focus:border-[#2E5F4F] outline-none text-gray-600" required>
                    </div>
                </div>
        </div>

        <!-- Kanan: Jumlah Pertemuan & Generate -->
        <div class="lg:w-64 lg:pl-6 flex flex-col justify-between">
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Jumlah Pertemuan</label>
                <input type="number" name="jumlah_pertemuan" value="16" class="w-full md:w-24 border border-gray-300 rounded-lg px-3 py-2 text-sm text-center font-bold focus:ring-[#2E5F4F] focus:border-[#2E5F4F] outline-none mb-3" required>
            </div>
            <div>
                <button type="submit" class="w-full bg-[#2E5F4F] hover:bg-[#234a3e] text-white font-bold py-2 px-4 rounded-lg transition flex items-center justify-center gap-2 whitespace-nowrap text-sm">
                    <i class="fa-solid fa-rotate"></i> Generate Jadwal
                </button>
                <p class="text-[10px] text-gray-500 mt-1 text-center">*Sistem akan membuat pertemuan otomatis.</p>
            </div>
        </div>
            </form>
    </div>

    <!-- Tabel Jadwal Pembelajaran -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="flex justify-between items-center p-6 border-b border-gray-200">
            <h4 class="font-bold text-gray-800 text-md">Jadwal Pembelajaran</h4>
            <button class="bg-[#2E5F4F] hover:bg-[#234a3e] text-white text-sm font-bold py-2 px-4 rounded-lg transition flex items-center gap-2" data-bs-toggle="modal" data-bs-target="#tambahJadwalModal">
                <i class="fa-solid fa-plus"></i> Tambah Jadwal
            </button>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#F2F9F5] text-gray-800 text-sm font-bold border-b border-gray-200">
                        <th class="px-6 py-4 text-center">Hari</th>
                        <th class="px-6 py-4 text-center">Waktu</th>
                        <th class="px-6 py-4 text-center">Mata Pelajaran</th>
                        <th class="px-6 py-4 text-center">Guru Pengajar</th>
                        <th class="px-6 py-4 text-center w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($jadwals as $jadwal)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-center">
                                <span class="inline-block px-4 py-1.5 text-xs font-bold text-purple-700 bg-purple-100 rounded-md uppercase">{{ $jadwal->hari }}</span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-800 text-center font-medium">{{ $jadwal->waktu_mulai }} - {{ $jadwal->waktu_selesai }}</td>
                            <td class="px-6 py-4 text-sm text-gray-800 text-center font-medium">{{ $jadwal->mata_pelajaran }}</td>
                            <td class="px-6 py-4 text-sm text-gray-800 text-center font-medium">{{ $jadwal->guru }}</td>
                            <td class="px-6 py-4">
                                <div class="flex justify-center gap-2">
                                    <button class="edit-jadwal-btn text-yellow-500 hover:text-yellow-600 bg-yellow-50 p-2 rounded-lg transition" 
                                            data-id="{{ $jadwal->id }}"
                                            data-mapel="{{ $jadwal->mata_pelajaran }}"
                                            data-guru="{{ $jadwal->guru }}"
                                            data-hari="{{ $jadwal->hari }}"
                                            data-mulai="{{ $jadwal->waktu_mulai }}"
                                            data-selesai="{{ $jadwal->waktu_selesai }}"
                                            data-bs-toggle="modal" 
                                            data-bs-target="#editJadwalModal">
                                        <i class="fa-solid fa-pencil"></i>
                                    </button>
                                    <form action="{{ url('/admin/jadwal/'.$jadwal->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-600 bg-red-50 p-2 rounded-lg transition" onclick="return confirm('Yakin hapus jadwal ini?')">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-500 font-medium">Belum ada jadwal untuk kelas ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH JADWAL -->
<div class="modal fade" id="tambahJadwalModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Tambah Jadwal</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="{{ url('/admin/jadwal') }}" method="POST">
          @csrf
          <input type="hidden" name="kelas" value="{{ $kelas->nama_kelas }}">
          <div class="modal-body">
              <div class="mb-3">
                  <label class="form-label">Mata Pelajaran</label>
                  <select name="mata_pelajaran" class="form-select" required>
                      @foreach($mapels as $mapel)
                        <option value="{{ $mapel->nama }}">{{ ucfirst($mapel->nama) }}</option>
                      @endforeach
                  </select>
              </div>
              
              <div class="mb-3">
                  <label class="form-label">Guru Pengajar</label>
                  <input type="text" name="guru" class="form-control" placeholder="Ketik nama guru..." required>
              </div>

              <div class="mb-3">
                  <label class="form-label">Hari</label>
                  <select name="hari" class="form-select" required>
                      <option value="Senin">Senin</option>
                      <option value="Selasa">Selasa</option>
                      <option value="Rabu">Rabu</option>
                      <option value="Kamis">Kamis</option>
                      <option value="Jumat">Jumat</option>
                      <option value="Sabtu">Sabtu</option>
                  </select>
              </div>
              <div class="grid grid-cols-2 gap-3">
                  <div class="mb-3">
                      <label class="form-label">Jam Mulai</label>
                      <input type="time" name="waktu_mulai" class="form-control" required>
                  </div>
                  <div class="mb-3">
                      <label class="form-label">Jam Selesai</label>
                      <input type="time" name="waktu_selesai" class="form-control" required>
                  </div>
              </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-success" style="background-color: #0b6b4f;">Simpan Jadwal</button>
          </div>
      </form>
    </div>
  </div>
</div>

<!-- MODAL EDIT JADWAL -->
<div class="modal fade" id="editJadwalModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Jadwal</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="formEditJadwal" method="POST">
          @csrf
          @method('PUT')
          <div class="modal-body">
              <div class="mb-3">
                  <label class="form-label">Mata Pelajaran</label>
                  <select name="mata_pelajaran" id="edit_mata_pelajaran" class="form-select" required>
                      @foreach($mapels as $mapel)
                          <option value="{{ $mapel->nama }}">{{ $mapel->nama }}</option>
                      @endforeach
                  </select>
              </div>

              <div class="mb-3">
                  <label class="form-label">Guru Pengajar</label>
                  <input type="text" name="guru" id="edit_guru" class="form-control" required>
              </div>

              <div class="mb-3">
                  <label class="form-label">Hari</label>
                  <select name="hari" id="edit_hari" class="form-select" required>
                      <option value="Senin">Senin</option>
                      <option value="Selasa">Selasa</option>
                      <option value="Rabu">Rabu</option>
                      <option value="Kamis">Kamis</option>
                      <option value="Jumat">Jumat</option>
                      <option value="Sabtu">Sabtu</option>
                  </select>
              </div>
              <div class="grid grid-cols-2 gap-3">
                  <div class="mb-3">
                      <label class="form-label">Jam Mulai</label>
                      <input type="time" name="waktu_mulai" id="edit_waktu_mulai" class="form-control" required>
                  </div>
                  <div class="mb-3">
                      <label class="form-label">Jam Selesai</label>
                      <input type="time" name="waktu_selesai" id="edit_waktu_selesai" class="form-control" required>
                  </div>
              </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-success" style="background-color: #0b6b4f;">Update Jadwal</button>
          </div>
      </form>
    </div>
  </div>
</div>

<!-- Script JavaScript untuk Mengisi Modal Edit -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    const editButtons = document.querySelectorAll('.edit-jadwal-btn');
    
    editButtons.forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const mapel = this.getAttribute('data-mapel');
            const guru = this.getAttribute('data-guru');
            const hari = this.getAttribute('data-hari');
            const mulai = this.getAttribute('data-mulai');
            const selesai = this.getAttribute('data-selesai');

            document.getElementById('formEditJadwal').action = '/admin/jadwal/' + id;
            document.getElementById('edit_mata_pelajaran').value = mapel;
            document.getElementById('edit_guru').value = guru;
            document.getElementById('edit_hari').value = hari;
            document.getElementById('edit_waktu_mulai').value = mulai;
            document.getElementById('edit_waktu_selesai').value = selesai;
        });
    });
});
</script>
@endsection