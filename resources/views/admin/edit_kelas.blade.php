@extends('layouts.app')

@section('content')
<div class="p-8">
    
    <!-- Judul Halaman -->
    <div class="flex items-center gap-4 mb-8">
        <a href="{{ url('/admin/kelas') }}" class="w-12 h-12 bg-[#E6F4EA] text-[#2E5F4F] rounded-lg flex items-center justify-center hover:bg-[#d1f0e5] transition">
            <i class="fa-solid fa-arrow-left text-xl"></i>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Edit Kelas</h1>
            <p class="text-sm text-gray-500 mt-1">Perbarui data kelas TQA Darussalam.</p>
        </div>
    </div>
<div class="page-header" style="margin-bottom: 30px;">
    <h2>Edit Kelas</h2>
</div>

@include('partials.alerts')

    <!-- Form Edit -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 max-w-3xl">
        <form action="{{ url('/admin/kelas/'.$kelas->id) }}" method="POST">
            @csrf
            @method('PUT')

        <div class="mb-3">
            <label class="form-label fw-bold">Nama Kelas</label>
            <input type="text" name="nama_kelas" class="form-control" value="{{ $kelas->nama_kelas }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold">Ruangan</label>
            <select name="ruangan" class="form-select">
                <option value="">-- Pilih Ruangan --</option>
                @foreach($ruangans as $ruangan)
                    <option value="{{ $ruangan->nama_ruangan }}" {{ $kelas->ruangan == $ruangan->nama_ruangan ? 'selected' : '' }}>{{ $ruangan->nama_ruangan }}</option>
                @endforeach
                @if($kelas->ruangan && !$ruangans->pluck('nama_ruangan')->contains($kelas->ruangan))
                    <option value="{{ $kelas->ruangan }}" selected>{{ $kelas->ruangan }} (legacy)</option>
                @endif
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold">Kapasitas</label>
            <input type="number" name="kapasitas" class="form-control" value="{{ $kelas->kapasitas }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold">Status</label>
            <select name="status" class="form-select" required>
                <option value="Tersedia" {{ $kelas->status == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                <option value="Tidak Tersedia" {{ $kelas->status == 'Tidak Tersedia' ? 'selected' : '' }}>Tidak Tersedia</option>
            </select>
        </div>

            <!-- Tombol Aksi -->
            <div class="flex items-center gap-3">
                <button type="submit" class="bg-[#2E5F4F] hover:bg-[#234a3e] text-white text-sm font-bold py-2.5 px-6 rounded-lg transition">
                    Update Data
                </button>
                <a href="{{ url('/admin/kelas') }}" class="bg-gray-500 hover:bg-gray-600 text-white text-sm font-bold py-2.5 px-6 rounded-lg transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection