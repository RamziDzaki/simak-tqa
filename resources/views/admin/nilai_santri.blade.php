@extends('layouts.app')

@section('content')
<!-- Wrapper utama background abu-abu -->
<div class="p-6 md:p-8 bg-gray-300 min-h-screen font-sans">
    
    <!-- Header Section -->
    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('admin.nilai') }}" class="bg-green-100 p-3 rounded-xl flex items-center justify-center hover:bg-green-200 transition">
            <svg class="w-6 h-6 text-teal-900" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
        </a>
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Nilai Santri</h1>
            <p class="text-gray-600 font-medium">Kelola Nilai Santri TQA Darussalam</p>
        </div>
    </div>

    <!-- Filter Bar Section -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-300 p-5 mb-6 flex flex-col md:flex-row items-end gap-4 w-full">
        <div class="w-full md:flex-1">
            <label class="block text-sm font-bold text-gray-800 mb-2">Kelas</label>
            <select class="bg-white border border-gray-300 text-gray-800 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5 font-bold outline-none">
                <option>Mutawassit A</option>
            </select>
        </div>
        <div class="w-full md:flex-1">
            <label class="block text-sm font-bold text-gray-800 mb-2">Mata Pelajaran</label>
            <select class="bg-white border border-gray-300 text-gray-800 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5 font-bold outline-none">
                <option>Tahsin</option>
            </select>
        </div>
        <div class="w-full md:flex-1">
            <label class="block text-sm font-bold text-gray-800 mb-2">Tahun</label>
            <div class="relative">
                <input type="text" class="bg-white border border-gray-300 text-gray-800 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5 font-bold outline-none" value="2026">
                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                    <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
            </div>
        </div>
        <div class="w-full md:flex-1">
            <label class="block text-sm font-bold text-gray-800 mb-2">Semester</label>
            <select class="bg-white border border-gray-300 text-gray-800 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5 font-bold outline-none">
                <option>Ganjil</option>
            </select>
        </div>
    </div>

    <!-- Tombol Tampilkan di Tengah -->
    <div class="flex justify-center mb-6">
        <button class="bg-teal-800 hover:bg-teal-900 text-white font-bold rounded-lg text-sm px-12 py-3 flex items-center justify-center gap-2 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
            Tampilkan
        </button>
    </div>

    <!-- Tabel Nilai Section -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-300 overflow-hidden">
        
        <!-- Header Tabel -->
        <div class="flex items-center justify-between p-5 border-b border-gray-200">
            <h2 class="text-xl font-bold text-gray-800">Daftar Nilai Santri</h2>
            <button class="border border-teal-800 text-teal-900 hover:bg-green-50 font-bold rounded-lg text-sm px-4 py-2 flex items-center gap-2 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                Export
            </button>
        </div>

        <!-- Isi Tabel -->
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-700">
                <thead class="text-sm text-gray-800 bg-gray-100 uppercase font-bold">
                    <tr>
                        <th scope="col" class="px-6 py-4">No</th>
                        <th scope="col" class="px-6 py-4">Nama Santri</th>
                        <th scope="col" class="px-6 py-4">Tahsin</th>
                        <th scope="col" class="px-6 py-4">Tahfiz</th>
                        <th scope="col" class="px-6 py-4">Tafsir</th>
                        <th scope="col" class="px-6 py-4 text-center">Status</th>
                        <th scope="col" class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Baris 1 -->
                    <tr class="bg-white border-b border-gray-200 hover:bg-gray-50">
                        <td class="px-6 py-4 font-medium">1</td>
                        <td class="px-6 py-4 font-bold">Welly Zahra</td>
                        <td class="px-6 py-4 font-bold">100</td>
                        <td class="px-6 py-4 font-bold">100</td>
                        <td class="px-6 py-4 font-bold">100</td>
                        <td class="px-6 py-4 text-center"><span class="bg-green-100 text-green-800 font-bold text-xs px-4 py-1.5 rounded-md">Lulus</span></td>
                        <td class="px-6 py-4 text-center"><button class="bg-teal-800 hover:bg-teal-900 text-white font-bold text-xs px-4 py-1.5 rounded-md transition">Detail</button></td>
                    </tr>
                    <!-- Baris 2 -->
                    <tr class="bg-white border-b border-gray-200 hover:bg-gray-50">
                        <td class="px-6 py-4 font-medium">2</td>
                        <td class="px-6 py-4 font-bold">Welly Cantik</td>
                        <td class="px-6 py-4 font-bold">0</td>
                        <td class="px-6 py-4 font-bold">30</td>
                        <td class="px-6 py-4 font-bold">50</td>
                        <td class="px-6 py-4 text-center"><span class="bg-red-100 text-red-800 font-bold text-xs px-4 py-1.5 rounded-md">Tidak Lulus</span></td>
                        <td class="px-6 py-4 text-center"><button class="bg-teal-800 hover:bg-teal-900 text-white font-bold text-xs px-4 py-1.5 rounded-md transition">Detail</button></td>
                    </tr>
                    <!-- Baris 3 -->
                    <tr class="bg-white border-b border-gray-200 hover:bg-gray-50">
                        <td class="px-6 py-4 font-medium">3</td>
                        <td class="px-6 py-4 font-bold">Welly Imoet</td>
                        <td class="px-6 py-4 font-bold">100</td>
                        <td class="px-6 py-4 font-bold">85</td>
                        <td class="px-6 py-4 font-bold">90</td>
                        <td class="px-6 py-4 text-center"><span class="bg-green-100 text-green-800 font-bold text-xs px-4 py-1.5 rounded-md">Lulus</span></td>
                        <td class="px-6 py-4 text-center"><button class="bg-teal-800 hover:bg-teal-900 text-white font-bold text-xs px-4 py-1.5 rounded-md transition">Detail</button></td>
                    </tr>
                    <!-- Baris 4 -->
                    <tr class="bg-white border-b border-gray-200 hover:bg-gray-50">
                        <td class="px-6 py-4 font-medium">4</td>
                        <td class="px-6 py-4 font-bold">Welly Zahra</td>
                        <td class="px-6 py-4 font-bold">100</td>
                        <td class="px-6 py-4 font-bold">90</td>
                        <td class="px-6 py-4 font-bold">80</td>
                        <td class="px-6 py-4 text-center"><span class="bg-green-100 text-green-800 font-bold text-xs px-4 py-1.5 rounded-md">Lulus</span></td>
                        <td class="px-6 py-4 text-center"><button class="bg-teal-800 hover:bg-teal-900 text-white font-bold text-xs px-4 py-1.5 rounded-md transition">Detail</button></td>
                    </tr>
                    <!-- Baris 5 -->
                    <tr class="bg-white border-b border-gray-200 hover:bg-gray-50">
                        <td class="px-6 py-4 font-medium">5</td>
                        <td class="px-6 py-4 font-bold">Welly Zahra</td>
                        <td class="px-6 py-4 font-bold">85</td>
                        <td class="px-6 py-4 font-bold">90</td>
                        <td class="px-6 py-4 font-bold">80</td>
                        <td class="px-6 py-4 text-center"><span class="bg-green-100 text-green-800 font-bold text-xs px-4 py-1.5 rounded-md">Lulus</span></td>
                        <td class="px-6 py-4 text-center"><button class="bg-teal-800 hover:bg-teal-900 text-white font-bold text-xs px-4 py-1.5 rounded-md transition">Detail</button></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="flex items-center justify-center p-4 bg-white border-t border-gray-200">
            <nav aria-label="Page navigation">
                <ul class="inline-flex -space-x-px text-sm">
                    <li>
                        <a href="#" class="flex items-center justify-center px-3 h-8 ms-0 leading-tight text-gray-500 bg-white border border-gray-300 rounded-s-lg hover:bg-gray-100 hover:text-gray-700">Previous</a>
                    </li>
                    <li>
                        <a href="#" class="flex items-center justify-center px-3 h-8 leading-tight text-gray-500 bg-white border border-gray-300 hover:bg-gray-100 hover:text-gray-700">1</a>
                    </li>
                    <li>
                        <a href="#" aria-current="page" class="flex items-center justify-center px-3 h-8 text-teal-900 border border-gray-300 bg-teal-50 hover:bg-teal-100 hover:text-teal-900 font-bold">2</a>
                    </li>
                    <li>
                        <a href="#" class="flex items-center justify-center px-3 h-8 leading-tight text-gray-500 bg-white border border-gray-300 hover:bg-gray-100 hover:text-gray-700">3</a>
                    </li>
                    <li>
                        <a href="#" class="flex items-center justify-center px-3 h-8 leading-tight text-gray-500 bg-white border border-gray-300 hover:bg-gray-100 hover:text-gray-700">...</a>
                    </li>
                    <li>
                        <a href="#" class="flex items-center justify-center px-3 h-8 leading-tight text-gray-500 bg-white border border-gray-300 rounded-e-lg hover:bg-gray-100 hover:text-gray-700">10</a>
                    </li>
                    <li>
                        <a href="#" class="flex items-center justify-center px-3 h-8 leading-tight text-gray-500 bg-white border border-gray-300 rounded-e-lg hover:bg-gray-100 hover:text-gray-700">Next</a>
                    </li>
                </ul>
            </nav>
        </div>

    </div>

</div>
@endsection
