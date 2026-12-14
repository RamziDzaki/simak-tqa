@extends('layouts.app')

@section('content')
<div class="p-6 md:p-8 bg-gray-200 min-h-screen font-sans">
    <!-- Header Section -->
    <div class="flex items-center gap-4 mb-8">
        <div class="bg-green-100 p-4 rounded-full flex items-center justify-center">
            <svg class="w-7 h-7 text-green-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
            </svg>
        </div>
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Kelola Jadwal</h1>
            <p class="text-gray-600 font-medium">Kelola data Jadwal TQA Darussalam</p>
        </div>
    </div>

    <!-- Daftar Kelas Section -->
    <div class="mb-6">
        <h2 class="text-xl font-bold text-gray-800 mb-4">Daftar Kelas</h2>
        <div class="relative w-full mb-6">
            <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>
            <input type="text" class="bg-white border-none text-gray-900 text-sm rounded-xl focus:ring-2 focus:ring-green-500 block w-full pl-12 p-4 shadow-sm" placeholder="Cari Kelas...">
        </div>
    </div>

    <!-- List Card Kelas -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-300 p-6 flex flex-col md:flex-row items-start md:items-center justify-between gap-6 transition hover:shadow-md">
        <!-- Sisi Kiri: Icon & Info Detail -->
        <div class="flex items-center gap-5">
            <div class="bg-green-100 p-5 rounded-full flex items-center justify-center shrink-0">
                <svg class="w-8 h-8 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.51 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
            </div>
            <div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">MUTAWASSIT A</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-1.5 text-sm text-gray-700 font-medium">
                    <div class="flex items-center gap-2"><svg class="w-4 h-4 text-gray-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"></path></svg><span>Kapasitas : 23</span></div>
                    <div class="flex items-center gap-2"><svg class="w-4 h-4 text-gray-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path></svg><span>Jumlah Santri : 20</span></div>
                    <div class="flex items-center gap-2"><svg class="w-4 h-4 text-gray-500" fill="currentColor" viewBox="0 0 20 20"><path d="M10.394 2.831a.75.75 0 01.413.272l7.5 9.75a.75.75 0 01-.585 1.22H2.278a.75.75 0 01-.585-1.22l7.5-9.75a.75.75 0 011.201 0zM10 13a1 1 0 100-2 1 1 0 000 2z"></path></svg><span>R1 (Dalam Masjid)</span></div>
                    <div class="flex items-center gap-2"><svg class="w-4 h-4 text-gray-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0114.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z"></path></svg><span>Mapel : Tafsir</span></div>
                    <div class="flex items-center gap-2"><svg class="w-4 h-4 text-gray-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path></svg><span>Guru : Welly</span></div>
                </div>
            </div>
        </div>
        <!-- Sisi Kanan: Badge & Tombol Aksi -->
        <div class="flex flex-col items-end gap-3 w-full md:w-auto mt-4 md:mt-0">
            <div class="bg-green-100 text-green-800 text-xs font-bold px-3 py-1.5 rounded-full flex items-center gap-1.5 border border-green-200">
                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                16 Pertemuan
            </div>
            <div class="flex items-center gap-2">
                <button class="bg-orange-100 text-orange-500 hover:bg-orange-200 p-2.5 rounded-lg transition" title="Edit Kelas">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                </button>
                <button class="bg-red-100 text-red-500 hover:bg-red-200 p-2.5 rounded-lg transition" title="Hapus Jadwal">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                </button>
                <a href="#" class="border border-green-800 text-green-900 hover:bg-green-50 font-bold rounded-lg text-sm px-5 py-2.5 flex items-center gap-2 transition">
                    Atur Jadwal
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
