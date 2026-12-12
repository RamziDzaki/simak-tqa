<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - TQA Darussalam</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 flex h-screen overflow-hidden text-gray-800">

    <!-- ========================================== -->
    <!-- SIDEBAR (Sesuai Figma)                     -->
    <!-- ========================================== -->
    <aside class="w-[250px] bg-[#2E5F4F] flex flex-col text-white flex-shrink-0 h-screen">
        
        <!-- Tombol Hamburger -->
        <div class="px-6 py-5 flex items-center justify-start">
            <svg class="w-7 h-7 text-white cursor-pointer" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
        </div>

        <!-- Logo & Nama TQA -->
        <div class="px-5 pb-5 flex items-center gap-4">
            <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6 text-[#2E5F4F]" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2L2 7v13h20V7L12 2zm0 2.5l7 3.5v11H5v-11l7-3.5zM12 7c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm0 5c-1.7 0-3 1.3-3 3v4h6v-4c0-1.7-1.3-3-3-3z"/>
                </svg>
            </div>
            <h2 class="font-bold text-[15px] tracking-wide text-white">TQA Darussalam</h2>
        </div>

        <!-- Profil Admin -->
        <div class="px-5 pb-6 flex items-center gap-4">
            <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-[#2E5F4F] flex-shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
            </div>
            <div class="flex flex-col overflow-hidden">
                <span class="font-bold text-sm text-white truncate">Admin</span>
                <span class="text-[11px] text-gray-300 truncate">wellyzahra@gmail.com</span>
            </div>
        </div>

        <!-- Navigasi Menu -->
        <nav class="flex-1 px-3 space-y-1 overflow-y-auto">
            
            <!-- Menu Aktif (Dashboard) -->
            <a href="/admin/dashboard" class="flex items-center gap-4 px-4 py-3 bg-[#8BC5B5] text-white font-medium rounded-md">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                </svg>
                Dashboard
            </a>

           <!-- Kelola User -->
<a href="/admin/user" class="flex items-center gap-4 px-4 py-3 text-gray-200 hover:text-white hover:bg-white/10 rounded-md transition duration-200">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
    </svg>
    Kelola User
</a>
            </a>

          <!-- Mata Pelajaran -->
<a href="/admin/mata-pelajaran" class="flex items-center gap-4 px-4 py-3 text-gray-200 hover:text-white hover:bg-white/10 rounded-md transition duration-200">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
    </svg>
    Mata Pelajaran
</a>
            </a>

          <!-- Kelola Kelas -->
<a href="/admin/kelas" class="flex items-center gap-4 px-4 py-3 {{ request()->is('admin/kelas*') ? 'bg-[#8BC5B5] text-white font-medium' : 'text-gray-200 hover:text-white hover:bg-white/10' }} rounded-md transition duration-200">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
    </svg>
    Kelola Kelas
</a>
            </a>

           <!-- Kelola Jadwal -->
<a href="/admin/jadwal" class="flex items-center gap-4 px-4 py-3 text-gray-200 hover:text-white hover:bg-white/10 rounded-md transition duration-200">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
    </svg>
    Kelola Jadwal
</a>
            </a>

           <!-- Laporan -->
<a href="/admin/laporan" class="flex items-center gap-4 px-4 py-3 text-gray-200 hover:text-white hover:bg-white/10 rounded-md transition duration-200">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
    </svg>
    Laporan
</a>
            </a>
        </nav>

      <!-- Logout -->
<div class="px-3 pb-6 mt-auto">
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="w-full flex items-center gap-4 px-4 py-3 text-gray-200 hover:text-white hover:bg-white/10 rounded-md transition duration-200">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
            </svg>
            Logout
        </button>
    </form>
</div>
            </a>
        </div>
    </aside>

    <!-- ========================================== -->
    <!-- MAIN CONTENT (Konten Utama)                -->
    <!-- ========================================== -->
    <main class="flex-1 flex flex-col overflow-y-auto">
        
        <!-- Topbar -->
        <header class="flex justify-between items-center px-8 py-4 bg-white border-b border-gray-200">
            <div class="font-semibold text-gray-800">Kamis, 15 Oktober 2026</div>
            <div class="flex items-center gap-6">
                <button class="text-gray-500 hover:text-gray-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                </button>
                <div class="flex items-center gap-3 cursor-pointer">
                    <div class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center text-gray-500 border border-gray-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-bold text-sm text-gray-800">Admin</span>
                        <span class="text-xs text-gray-500">wellyzahra@gmail.com</span>
                    </div>
                    <svg class="w-4 h-4 text-gray-500 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </div>
            </div>
        </header>

        <!-- Konten Utama -->
        <div class="p-8 space-y-8">
            
            <!-- Judul Halaman -->
            <div class="flex items-center gap-4">
                <div class="bg-[#E6F4EA] p-3 rounded-lg text-[#2E5F4F]">
                    <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24"><path d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Dashboard Admin</h1>
                    <p class="text-sm text-gray-500 mt-1">Selamat datang, Admin...</p>
                </div>
            </div>

            <!-- Kartu Statistik -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <!-- Kartu 1 -->
                <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 border-b-4 border-b-[#2E5F4F] flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="bg-[#E6F4EA] p-3 rounded-full text-[#2E5F4F]">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        </div>
                        <span class="text-sm font-semibold text-gray-600">Total Santri</span>
                    </div>
                    <span class="text-2xl font-bold text-gray-900">92</span>
                </div>

                <!-- Kartu 2 -->
                <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 border-b-4 border-b-[#2E5F4F] flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="bg-[#E6F4EA] p-3 rounded-full text-[#2E5F4F]">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                        <span class="text-sm font-semibold text-gray-600">Total Guru</span>
                    </div>
                    <span class="text-2xl font-bold text-gray-900">6</span>
                </div>

                <!-- Kartu 3 -->
                <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 border-b-4 border-b-[#2E5F4F] flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="bg-[#E6F4EA] p-3 rounded-full text-[#2E5F4F]">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                        </div>
                        <span class="text-sm font-semibold text-gray-600">Total Kelas</span>
                    </div>
                    <span class="text-2xl font-bold text-gray-900">4</span>
                </div>

                <!-- Kartu 4 -->
                <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 border-b-4 border-b-[#2E5F4F] flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="bg-[#E6F4EA] p-3 rounded-full text-[#2E5F4F]">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                        </div>
                        <span class="text-sm font-semibold text-gray-600">Mata Pelajaran</span>
                    </div>
                    <span class="text-2xl font-bold text-gray-900">3</span>
                </div>
            </div>

            <!-- Tabel Jadwal -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="flex justify-between items-center p-6 border-b border-gray-200">
                    <h2 class="text-xl font-bold text-gray-900">Jadwal Hari ini</h2>
                    <button class="flex items-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                        Lihat Semua 
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-[#F2F9F5] text-gray-800 text-sm font-bold border-b border-gray-200">
                                <th class="px-6 py-4">Waktu</th>
                                <th class="px-6 py-4">Kelas</th>
                                <th class="px-6 py-4">Mata Pelajaran</th>
                                <th class="px-6 py-4">Guru</th>
                                <th class="px-6 py-4 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <!-- Baris 1 -->
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm font-medium text-gray-800">14.00 - 16.00</td>
                                <td class="px-6 py-4 text-sm font-bold text-gray-800">MUBTADI'</td>
                                <td class="px-6 py-4 text-sm text-gray-800">Tafsir</td>
                                <td class="px-6 py-4 text-sm text-gray-800">Ust. Rilky</td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-block px-4 py-1.5 text-xs font-bold text-[#2E5F4F] bg-[#D1FAE5] rounded-md">Berlangsung</span>
                                </td>
                            </tr>
                            <!-- Baris 2 -->
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm font-medium text-gray-800">13.00 - 16.00</td>
                                <td class="px-6 py-4 text-sm font-bold text-gray-800">MUTAWASSIT A</td>
                                <td class="px-6 py-4 text-sm text-gray-800">Tahsin</td>
                                <td class="px-6 py-4 text-sm text-gray-800">Ust. Sultan</td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-block px-4 py-1.5 text-xs font-bold text-[#2E5F4F] bg-[#D1FAE5] rounded-md">Berlangsung</span>
                                </td>
                            </tr>
                            <!-- Baris 3 -->
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm font-medium text-gray-800">13.00 - 16.00</td>
                                <td class="px-6 py-4 text-sm font-bold text-gray-800">MUTQIN</td>
                                <td class="px-6 py-4 text-sm text-gray-800">Tahfiz</td>
                                <td class="px-6 py-4 text-sm text-gray-800">Ustzh. Rina</td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-block px-4 py-1.5 text-xs font-bold text-[#92400E] bg-[#FDE68A] rounded-md">Akan Datang</span>
                                </td>
                            </tr>
                            <!-- Baris 4 -->
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm font-medium text-gray-800">13.00 - 16.00</td>
                                <td class="px-6 py-4 text-sm font-bold text-gray-800">MUTAWASSIT B</td>
                                <td class="px-6 py-4 text-sm text-gray-800">Tahfiz</td>
                                <td class="px-6 py-4 text-sm text-gray-800">Ust. Keyin</td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-block px-4 py-1.5 text-xs font-bold text-gray-600 bg-gray-200 rounded-md">Selesai</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>
</body>
</html>