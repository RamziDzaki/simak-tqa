@extends('layouts.app')

@section('content')
@php
    $urlPertemuan = url('/admin/jadwal/'.$kelas->id.'/daftar-pertemuan');
    $urlDestroy = url('/admin/jadwal');
    $totalPertemuan = \App\Models\Pertemuan::whereIn('jadwal_id', $jadwals->pluck('id'))->count();
    $jam = fn ($waktu) => \Carbon\Carbon::parse($waktu)->format('H:i');
@endphp

<div class="p-8">

    <!-- PENAMPIL PESAN ERROR & SUKSES -->
    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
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
{{-- Tab --}}
<div class="tab-bar">
    <div class="tabs">
        <a class="tab-item aktif" aria-current="page">Pengaturan Jadwal</a>
        <a href="{{ $urlPertemuan }}" class="tab-item pasif">Daftar Pertemuan ({{ $totalPertemuan }})</a>
    </div>
    <button type="submit" form="formGenerate" class="btn-simpan"><i class="fa-solid fa-rotate"></i> Generate Jadwal</button>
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
    </div>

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
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Tanggal Selesai</label>
                        <input type="date" name="tgl_selesai" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-[#2E5F4F] focus:border-[#2E5F4F] outline-none text-gray-600" required>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1" for="jumlah_pertemuan">Jumlah Pertemuan</label>
                        <input type="number" id="jumlah_pertemuan" name="jumlah_pertemuan" min="1" value="{{ old('jumlah_pertemuan', 16) }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-[#2E5F4F] focus:border-[#2E5F4F] outline-none text-gray-600" required>
                    </div>
                </div>
            </form>
        </div>
    </div>

{{-- Jadwal pembelajaran --}}
<div class="kartu tabel-jadwal">
    <div class="judul">
        <h6>Jadwal Pembelajaran</h6>
        <button type="button" class="btn-tambah" id="btnTambah" data-bs-toggle="modal" data-bs-target="#tambahJadwalModal"><i class="fa-solid fa-plus"></i> Tambah Jadwal</button>
    </div>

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
                            <button type="button" class="btn-edit edit-jadwal-btn" title="Ubah"
                                data-bs-toggle="modal"
                                data-bs-target="#editJadwalModal"
                                data-id="{{ $j->id }}"
                                data-hari="{{ $j->hari }}"
                                data-mulai="{{ substr($j->waktu_mulai, 0, 5) }}"
                                data-selesai="{{ substr($j->waktu_selesai, 0, 5) }}"
                                data-mapel="{{ $j->mata_pelajaran }}"
                                data-guru="{{ $j->guru }}">
                                <i class="fa-solid fa-pen"></i>
                            </button>
                            <form action="{{ $urlDestroy }}/{{ $j->id }}" method="POST"
                                  onsubmit="return confirm('Hapus jadwal ini?')">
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
            <button type="submit" class="btn btn-success" style="background-color: #0b6b4f;">Simpan</button>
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