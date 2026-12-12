@extends('layouts.app')

@section('content')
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