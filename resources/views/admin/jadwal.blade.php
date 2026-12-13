@extends('layouts.app')

@section('content')
<div class="p-8">

    <!-- Judul Halaman -->
    <div class="flex items-center gap-4 mb-8">
        <div class="bg-[#E6F4EA] p-3 rounded-full text-[#2E5F4F] flex-shrink-0">
            <i class="fa-solid fa-calendar-check text-2xl"></i>
        </div>
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Kelola Jadwal</h1>
            <p class="text-sm text-gray-500 mt-1">Kelola data Jadwal TQA Darussalam.</p>
        </div>
    </div>

<<<<<<< HEAD
    <!-- Sub Judul & Search -->
    <div class="mb-6">
        <h2 class="text-lg font-bold text-gray-800 mb-4">Daftar Kelas</h2>
        <div class="relative w-full md:w-1/2">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i class="fa-solid fa-magnifying-glass text-gray-400"></i>
=======
<h5 class="fw-bold mb-3">Daftar Kelas</h5>

@forelse ($kelas as $item)
    <div class="class-card">
        <div class="left">
            <div class="class-icon"><i class="fa-solid fa-door-open"></i></div>
            <div class="class-info">
                <h5>{{ strtoupper($item->nama_kelas) }}</h5>
                <p>
                    <span><i class="fa-solid fa-users"></i> Kapasitas: {{ $item->kapasitas }}</span>
                    <span><i class="fa-solid fa-user-group"></i> Jumlah Santri: {{ $item->jumlah_santri ?? 0 }}</span>
                    <span><i class="fa-solid fa-location-dot"></i> {{ $item->ruangan ?? 'Belum diatur' }}</span>
                </p>
>>>>>>> upstream/main
            </div>
            <input type="text" class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-lg focus:ring-[#2E5F4F] focus:border-[#2E5F4F] text-sm outline-none" placeholder="Cari Kelas...">
        </div>
    </div>

    <!-- Daftar Kartu Kelas -->
    <div class="flex flex-col gap-4">
        
        @forelse ($kelas as $item)
            <!-- Kartu Kelas -->
            <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm hover:shadow-md transition flex flex-col md:flex-row md:items-center justify-between gap-4">
                
                <!-- Kiri: Ikon & Info Kelas -->
                <div class="flex items-start md:items-center gap-4">
                    <div class="w-12 h-12 bg-[#E6F4EA] text-[#2E5F4F] rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-door-open text-xl"></i>
                    </div>
                    <div class="flex flex-col gap-1">
                        <h3 class="font-bold text-lg text-gray-900">{{ $item->nama_kelas }}</h3>
                        
                        <!-- Detail Info Kecil -->
                        <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-gray-500 font-medium">
                            <span class="flex items-center gap-1"><i class="fa-solid fa-users text-gray-400"></i> Kapasitas : {{ $item->kapasitas }}</span>
                            <span class="flex items-center gap-1"><i class="fa-solid fa-user-graduate text-gray-400"></i> Jumlah Santri : {{ $item->jumlah_santri ?? 0 }}</span>
                        </div>
                    </div>
                </div>

                <!-- Kanan: Status Pertemuan & Aksi -->
                <div class="flex items-center justify-between md:justify-end gap-4 w-full md:w-auto border-t md:border-t-0 pt-4 md:pt-0">
                    
                    <!-- Badge Pertemuan -->
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-[#2E5F4F] bg-[#D1FAE5] rounded-full">
                        <i class="fa-solid fa-clock text-[10px]"></i> {{ $item->jumlah_pertemuan ?? 16 }} Pertemuan
                    </span>
                    
                    <!-- Tombol Edit & Hapus Kelas -->
                    <div class="flex items-center gap-2">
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

                    <!-- Tombol Atur Jadwal -->
                    <a href="{{ url('/admin/jadwal/'.$item->id.'/atur') }}" class="bg-white border border-[#2E5F4F] text-[#2E5F4F] hover:bg-[#2E5F4F] hover:text-white font-bold text-sm py-2 px-4 rounded-lg transition flex items-center justify-center gap-2 whitespace-nowrap">
                        Atur Jadwal <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        @empty
            <!-- Tampilan Jika Data Kosong -->
            <div class="bg-white rounded-xl border border-gray-200 p-16 text-center shadow-sm">
                <div class="flex flex-col items-center justify-center text-gray-400">
                    <i class="fa-solid fa-folder-open text-7xl mb-4 text-gray-300"></i>
                    <h3 class="text-xl font-bold text-gray-600 mb-1">Belum ada data kelas</h3>
                    <p class="text-sm">Silakan tambahkan kelas terlebih dahulu di menu <a href="{{ url('/admin/kelas') }}" class="text-[#2E5F4F] font-bold underline">Kelola Kelas</a>.</p>
                </div>
            </div>
        @endforelse

    </div>
</div>
@endsection