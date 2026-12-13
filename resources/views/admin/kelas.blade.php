@extends('layouts.app')

@section('content')
<div class="p-8">

    <!-- Judul Halaman -->
    <div class="flex items-center gap-4 mb-8">
        <div class="bg-[#E6F4EA] p-3 rounded-full text-[#2E5F4F] flex-shrink-0">
            <i class="fa-solid fa-door-open text-2xl"></i>
        </div>
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Kelola Kelas</h1>
            <p class="text-sm text-gray-500 mt-1">Kelola data kelas dan ruangan pelajaran TQA Darussalam.</p>
        </div>
    </div>

<<<<<<< HEAD
    <!-- Tab Kelas & Ruangan -->
    <div class="flex bg-[#E6F4EA] p-1.5 rounded-lg w-fit mb-6">
        <a href="{{ url('/admin/kelas') }}" class="px-6 py-2 text-sm bg-[#2E5F4F] text-white font-bold shadow-sm rounded-md flex items-center gap-2 transition">
=======
    <!-- Notifikasi -->
    @include('partials.alerts')

    <!-- Tabs -->
    <div class="tabs">
        <a href="{{ url('/admin/kelas') }}" class="tab-btn active">
>>>>>>> upstream/main
            <i class="fa-solid fa-users"></i> Kelas
        </a>
        <a href="{{ url('/admin/ruangan') }}" class="px-6 py-2 text-sm text-gray-600 hover:text-[#2E5F4F] font-medium rounded-md flex items-center gap-2 transition">
            <i class="fa-solid fa-door-closed"></i> Ruangan
        </a>
    </div>

    <!-- Search Bar & Tombol Tambah -->
    <div class="flex flex-col sm:flex-row items-center justify-between gap-4 mb-6">
        <div class="relative w-full max-w-md">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i class="fa-solid fa-magnifying-glass text-gray-400"></i>
            </div>
            <input type="text" class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-lg focus:ring-[#2E5F4F] focus:border-[#2E5F4F] text-sm outline-none" placeholder="Cari Kelas...">
        </div>
        <button class="w-full sm:w-auto bg-[#2E5F4F] hover:bg-[#234a3e] text-white text-sm font-bold py-2.5 px-6 rounded-lg transition flex items-center justify-center gap-2 whitespace-nowrap" data-bs-toggle="modal" data-bs-target="#tambahKelasModal">
            <i class="fa-solid fa-plus"></i> Tambah Kelas
        </button>
    </div>

    <!-- Tabel Data -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#F2F9F5] text-gray-800 text-sm font-bold border-b border-gray-200">
                        <th class="px-6 py-4 text-center w-16">NO</th>
                        <th class="px-6 py-4">Nama Kelas</th>
                        <th class="px-6 py-4">Ruangan</th>
                        <th class="px-6 py-4 text-center">Kapasitas</th>
                        <th class="px-6 py-4 text-center">Jumlah Santri</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-center w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($kelas as $index => $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm font-bold text-gray-800 text-center">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 text-sm font-semibold text-gray-800">{{ $item->nama_kelas }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $item->ruangan }}</td>
                            <td class="px-6 py-4 text-sm text-gray-800 text-center">{{ $item->kapasitas }}</td>
                            <td class="px-6 py-4 text-sm text-gray-800 text-center">{{ $item->jumlah_santri ?? 0 }}</td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-block px-4 py-1.5 text-xs font-bold rounded-md {{ ($item->status ?? 'Tersedia') == 'Tersedia' ? 'text-[#2E5F4F] bg-[#D1FAE5]' : 'text-red-700 bg-red-100' }}">
                                    {{ $item->status ?? 'Tersedia' }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex justify-center gap-2">
                                    <a href="{{ url('/admin/kelas/'.$item->id.'/edit') }}" class="text-yellow-500 hover:text-yellow-600 bg-yellow-50 p-2 rounded-lg transition">
                                        <i class="fa-solid fa-pencil"></i>
                                    </a>
                                    <form action="{{ url('/admin/kelas/'.$item->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-600 bg-red-50 p-2 rounded-lg transition" onclick="return confirm('Yakin hapus data ini?')">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center text-gray-400">
                                    <i class="fa-solid fa-folder-open text-5xl mb-3 text-gray-300"></i>
                                    <p class="font-semibold text-gray-500">Belum ada data kelas</p>
                                    <p class="text-sm">Silahkan tambahkan kelas terlebih dahulu.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Data (SUDAH BERSIH) -->
<div class="modal fade" id="tambahKelasModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Tambah Kelas</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="{{ url('/admin/kelas') }}" method="POST">
          @csrf
          <div class="modal-body">
              
              <!-- Input Nama Kelas -->
              <div class="mb-3">
                  <label class="form-label fw-bold">Nama Kelas</label>
                  <input type="text" name="nama_kelas" class="form-control" placeholder="Contoh: MUTAWASSIT A" required>
              </div>

              <!-- Input Ruangan (Hanya Satu, Berupa Dropdown) -->
              <div class="mb-3">
                  <label class="form-label fw-bold">Ruangan</label>
                  <select name="ruangan" class="form-select" required>
                      <option value="">-- Pilih Ruangan --</option>
                      @foreach($ruangans as $ruangan)
                          <option value="{{ $ruangan->nama_ruangan }}">{{ $ruangan->nama_ruangan }}</option>
                      @endforeach
                  </select>
              </div>

              <!-- Input Kapasitas -->
              <div class="mb-3">
                  <label class="form-label fw-bold">Kapasitas</label>
                  <input type="number" name="kapasitas" class="form-control" placeholder="Contoh: 23" required>
              </div>

              <!-- Input Status -->
              <div class="mb-3">
                  <label class="form-label fw-bold">Status</label>
                  <select name="status" class="form-select" required>
                      <option value="Tersedia">Tersedia</option>
                      <option value="Tidak Tersedia">Tidak Tersedia</option>
                  </select>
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
@endsection