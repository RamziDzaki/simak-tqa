@extends('layouts.app')

@section('content')
<div class="p-6">
    
    <!-- Judul Halaman -->
    <div class="flex items-center gap-4 mb-6">
        <div class="bg-[#E6F4EA] p-3 rounded-full text-[#2E5F4F]">
            <i class="fa-solid fa-users text-2xl"></i>
        </div>
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Kelola User</h1>
            <p class="text-sm text-gray-500 mt-1">Kelola data santri, guru dan Admin...</p>
        </div>
    </div>

    <!-- Tab & Tombol Tambah -->
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div class="flex bg-[#E6F4EA] p-1.5 rounded-lg">
            <!-- Tab Santri -->
            <a href="{{ url('/admin/user?tab=santri') }}" class="px-6 py-2 text-sm {{ $tab == 'santri' ? 'bg-[#2E5F4F] text-white font-bold shadow-sm' : 'text-gray-600 hover:text-[#2E5F4F] font-medium' }} rounded-md flex items-center gap-2 transition">
                <i class="fa-solid fa-user-group"></i> Santri
            </a>
            <!-- Tab Guru -->
            <a href="{{ url('/admin/user?tab=guru') }}" class="px-6 py-2 text-sm {{ $tab == 'guru' ? 'bg-[#2E5F4F] text-white font-bold shadow-sm' : 'text-gray-600 hover:text-[#2E5F4F] font-medium' }} rounded-md flex items-center gap-2 transition">
                <i class="fa-solid fa-chalkboard-user"></i> Guru
            </a>
            <!-- Tab Admin -->
            <a href="{{ url('/admin/user?tab=admin') }}" class="px-6 py-2 text-sm {{ $tab == 'admin' ? 'bg-[#2E5F4F] text-white font-bold shadow-sm' : 'text-gray-600 hover:text-[#2E5F4F] font-medium' }} rounded-md flex items-center gap-2 transition">
                <i class="fa-solid fa-user-gear"></i> Admin
            </a>
        </div>
        
        <button class="bg-[#2E5F4F] hover:bg-[#234a3e] text-white text-sm font-bold py-2.5 px-6 rounded-lg transition flex items-center gap-2" data-bs-toggle="modal" data-bs-target="#tambahUserModal">
            <i class="fa-solid fa-plus"></i> Tambah {{ ucfirst($tab) }}
        </button>
    </div>

    <!-- Filter Pencarian & Dropdown -->
    <div class="flex flex-wrap gap-4 mb-6">
        <div class="relative flex-1 min-w-[200px]">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i class="fa-solid fa-magnifying-glass text-gray-400"></i>
            </div>
            <input type="text" class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-lg focus:ring-[#2E5F4F] focus:border-[#2E5F4F] text-sm outline-none" placeholder="Cari {{ $tab }}...">
        </div>
        
        @if($tab == 'santri')
            <select class="border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-600 outline-none bg-white min-w-[150px]">
                <option>Semua Kelas</option>
            </select>
        @endif
        
        <select class="border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-600 outline-none bg-white min-w-[150px]">
            <option>Semua Status</option>
        </select>
    </div>

    <!-- Tabel Data -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#F2F9F5] text-gray-800 text-sm font-bold border-b border-gray-200">
                        <th class="px-6 py-4 text-center">NO</th>
                        <th class="px-6 py-4">Nama {{ ucfirst($tab) }}</th>
                        @if($tab == 'guru')
                            <th class="px-6 py-4">NIP/NIK</th>
                            <th class="px-6 py-4">Mata Pelajaran</th>
                            <th class="px-6 py-4">Jenis Kelamin</th>
                        @elseif($tab == 'admin')
                            <th class="px-6 py-4">Jenis Kelamin</th>
                            <th class="px-6 py-4">Role</th>
                        @elseif($tab == 'santri')
                            <th class="px-6 py-4">Kelas</th>
                        @endif

                        @if($tab != 'santri')
                            <th class="px-6 py-4">Email</th>
                        @endif

                        <th class="px-6 py-4 text-center">Status</th>

                        @if($tab == 'santri')
                            <th class="px-6 py-4 text-center">QR Barcode</th>
                        @endif
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($data as $index => $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm font-bold text-gray-800 text-center">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 text-sm text-gray-800">{{ $item->nama ?? $item->name }}</td>

                            @if($tab == 'guru')
                                <td class="px-6 py-4 text-sm text-gray-800">{{ $item->nip_nik ?? '-' }}</td>
                                <td class="px-6 py-4 text-sm text-gray-800">{{ $item->mata_pelajaran ?? '-' }}</td>
                                <td class="px-6 py-4 text-sm text-gray-800">{{ $item->jenis_kelamin ?? '-' }}</td>
                            @elseif($tab == 'admin')
                                <td class="px-6 py-4 text-sm text-gray-800">{{ $item->jenis_kelamin ?? '-' }}</td>
                                <td class="px-6 py-4 text-sm text-gray-800">{{ ucfirst($item->role) }}</td>
                            @elseif($tab == 'santri')
                                <td class="px-6 py-4 text-sm text-gray-800">{{ $item->kelas }}</td>
                            @endif

                            @if($tab != 'santri')
                                <td class="px-6 py-4 text-sm text-gray-800">{{ $item->email }}</td>
                            @endif

                            <td class="px-6 py-4 text-center">
                                <span class="inline-block px-4 py-1.5 text-xs font-bold rounded-md {{ ($item->status ?? 'Aktif') == 'Aktif' ? 'text-[#2E5F4F] bg-[#D1FAE5]' : 'text-red-700 bg-red-100' }}">{{ $item->status ?? 'Aktif' }}</span>
                            </td>

                            @if($tab == 'santri')
                                <td class="px-6 py-4">
                                    <div class="flex justify-center gap-2">
                                        <a href="{{ url('/admin/santri/'.$item->id.'/qr') }}" target="_blank" class="bg-gray-800 text-white p-1.5 rounded hover:bg-gray-700" title="Lihat QR">
                                            <i class="fa-solid fa-qrcode"></i>
                                        </a>
                                        <a href="{{ url('/admin/santri/'.$item->id.'/qr') }}" target="_blank" class="bg-gray-800 text-white p-1.5 rounded hover:bg-gray-700" title="Cetak QR">
                                            <i class="fa-solid fa-print"></i>
                                        </a>
                                    </div>
                                </td>
                            @endif

                            <td class="px-6 py-4">
                                <div class="flex justify-center gap-2">
                                    <a href="{{ url('/admin/user/'.$item->id.'/edit?tab='.$tab) }}" class="text-yellow-500 hover:text-yellow-600 bg-yellow-50 p-1.5 rounded">
                                        <i class="fa-solid fa-pencil"></i>
                                    </a>
                                    <form action="{{ url('/admin/user/'.$item->id) }}?tab={{ $tab }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-600 bg-red-50 p-1.5 rounded" onclick="return confirm('Yakin hapus data ini?')">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center text-gray-500 font-medium">Belum ada data {{ $tab }}.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Tambah Data (Tetap Bootstrap) -->
    <div class="modal fade" id="tambahUserModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Tambah {{ ucfirst($tab) }}</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form action="{{ url('/admin/user') }}" method="POST">
              @csrf
              <input type="hidden" name="tab" value="{{ $tab }}">
              <div class="modal-body">
                  @if($tab == 'santri')
                      <div class="mb-3">
                          <label class="form-label">Nama Santri</label>
                          <input type="text" name="nama" class="form-control" required>
                      </div>
                      <div class="mb-3">
                          <label class="form-label">Kelas</label>
                          <select name="kelas" class="form-select" required>
                              <option value="Mubtadi'">Mubtadi'</option>
                              <option value="Mutawassit A">Mutawassit A</option>
                              <option value="Mutawassit B">Mutawassit B</option>
                              <option value="Mutqin">Mutqin</option>
                          </select>
                      </div>
                  @else
                      <div class="mb-3">
                          <label class="form-label">Nama Lengkap</label>
                          <input type="text" name="name" class="form-control" required>
                      </div>
                      <div class="mb-3">
                          <label class="form-label">Email</label>
                          <input type="email" name="email" class="form-control" required>
                      </div>
                      <div class="mb-3">
                          <label class="form-label">Password</label>
                          <input type="password" name="password" class="form-control" required>
                      </div>
                      <div class="mb-3">
                          <label class="form-label">Jenis Kelamin</label>
                          <select name="jenis_kelamin" class="form-select">
                              <option value="laki-laki">Laki-laki</option>
                              <option value="perempuan">Perempuan</option>
                          </select>
                      </div>
                      @if($tab == 'guru')
                      <div class="mb-3">
                          <label class="form-label">NIP/NIK</label>
                          <input type="text" name="nip_nik" class="form-control">
                      </div>
                      <div class="mb-3">
                          <label class="form-label">Mata Pelajaran</label>
                          <select name="mata_pelajaran" class="form-select">
                              <option value="Tahsin">Tahsin</option>
                              <option value="Tafsir">Tafsir</option>
                              <option value="Tahfiz">Tahfiz</option>
                          </select>
                      </div>
                      @endif
                  @endif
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
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@endsection