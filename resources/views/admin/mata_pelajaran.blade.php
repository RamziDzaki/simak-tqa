@extends('layouts.app')

@section('content')
<div class="p-8">

    <!-- Judul Halaman -->
    <div class="flex items-center gap-4 mb-8">
        <div class="bg-[#E6F4EA] p-3 rounded-full text-[#2E5F4F] flex-shrink-0">
            <i class="fa-solid fa-book-open text-2xl"></i>
        </div>
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Kelola Mata Pelajaran</h1>
            <p class="text-sm text-gray-500 mt-1">Kelola data mata pelajaran TQA Darussalam.</p>
        </div>
    </div>

<<<<<<< HEAD
    <!-- Search & Tombol Tambah -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div class="relative w-full md:w-1/2 lg:w-1/3">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i class="fa-solid fa-magnifying-glass text-gray-400"></i>
            </div>
            <input type="text" class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-lg focus:ring-[#2E5F4F] focus:border-[#2E5F4F] text-sm outline-none" placeholder="Cari Mata Pelajaran...">
        </div>
        <button class="bg-[#2E5F4F] hover:bg-[#234a3e] text-white text-sm font-bold py-2.5 px-6 rounded-lg transition flex items-center justify-center gap-2 whitespace-nowrap" data-bs-toggle="modal" data-bs-target="#tambahMapelModal">
            <i class="fa-solid fa-plus"></i> Tambah Mata Pelajaran
        </button>
    </div>
=======
@include('partials.alerts')

<div class="top-actions">
    <button class="btn-tambah ms-auto" data-bs-toggle="modal" data-bs-target="#tambahMapelModal">
        <i class="fa-solid fa-plus"></i> Tambah Mata Pelajaran
    </button>
</div>
>>>>>>> upstream/main

    <!-- Notifikasi Sukses (Opsional) -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <!-- Tabel Data -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#F2F9F5] text-gray-800 text-sm font-bold border-b border-gray-200">
                        <th class="px-6 py-4 text-center w-16">NO</th>
                        <th class="px-6 py-4">Nama Mata Pelajaran</th>
                        <th class="px-6 py-4 text-center w-32">Status</th>
                        <th class="px-6 py-4 text-center w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    {{-- PERHATIKAN: Variabelnya adalah $mapels (sesuai Controller) --}}
                    @forelse ($mapels as $index => $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm font-bold text-gray-800 text-center">{{ $index + 1 }}</td>
                            
                            {{-- PERHATIKAN: Kolom database Anda adalah 'nama' --}}
                            <td class="px-6 py-4 text-sm font-semibold text-gray-800">{{ $item->nama }}</td>
                            
                            <td class="px-6 py-4 text-center">
                                <span class="inline-block px-4 py-1.5 text-xs font-bold rounded-md {{ ($item->status ?? 'Aktif') == 'Aktif' ? 'text-[#2E5F4F] bg-[#D1FAE5]' : 'text-red-700 bg-red-100' }}">
                                    {{ $item->status ?? 'Aktif' }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex justify-center gap-2">
                                    <a href="{{ url('/admin/mata-pelajaran/'.$item->id.'/edit') }}" class="text-yellow-500 hover:text-yellow-600 bg-yellow-50 p-2 rounded-lg transition">
                                        <i class="fa-solid fa-pencil"></i>
                                    </a>
                                    <form action="{{ url('/admin/mata-pelajaran/'.$item->id) }}" method="POST" style="display:inline;">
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
                            <td colspan="4" class="px-6 py-12 text-center text-gray-500 font-medium">Belum ada data mata pelajaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Data (Bootstrap) -->
<div class="modal fade" id="tambahMapelModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Tambah Mata Pelajaran</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="{{ url('/admin/mata-pelajaran') }}" method="POST">
          @csrf
          <div class="modal-body">
              <div class="mb-3">
                  <label class="form-label">Nama Mata Pelajaran</label>
                  <input type="text" name="nama" class="form-control" required>
              </div>
              <div class="mb-3">
                  <label class="form-label">Status</label>
                  <select name="status" class="form-select">
                      <option value="Aktif">Aktif</option>
                      <option value="Nonaktif">Nonaktif</option>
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