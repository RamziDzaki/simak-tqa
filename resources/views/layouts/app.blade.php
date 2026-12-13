<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMAK TQA Darussalam</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Flatpickr CSS & JS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>

    <!-- TAILWIND CSS (WAJIB UNTUK DESAIN BARU) -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f3f4f6; margin: 0; overflow-x: hidden; }
        
        /* Custom Modal Style dari kode Anda */
        .modal-content { border-radius: 15px; border: 2px solid #0b6b4f; }
        .modal-header { border-bottom: none; justify-content: center; }
        .modal-footer { border-top: none; justify-content: center; gap: 10px; }
        .btn-tidak { background-color: #fce4c4; color: #333; font-weight: 600; padding: 8px 30px; border-radius: 8px; border: none; }
        .btn-ya { background-color: #2563eb; color: white; font-weight: 600; padding: 8px 30px; border-radius: 8px; border: none; }
    </style>
</head>
<body class="flex h-screen overflow-hidden text-gray-800">

    <!-- ========================================== -->
    <!-- SIDEBAR (Desain Tailwind Sesuai Figma)     -->
    <!-- ========================================== -->
    <aside class="w-[250px] bg-[#2E5F4F] flex flex-col text-white flex-shrink-0 h-screen shadow-lg">
        
        <!-- Tombol Hamburger -->
        <div class="px-6 py-5 flex items-center justify-start">
            <svg class="w-7 h-7 text-white cursor-pointer" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
        </div>

        <!-- Logo & Nama TQA -->
        <div class="px-5 pb-5 flex items-center gap-4">
            <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center flex-shrink-0">
                <i class="fa-solid fa-mosque text-[#2E5F4F] text-lg"></i>
            </div>
            <h2 class="font-bold text-[15px] tracking-wide text-white">TQA Darussalam</h2>
        </div>

        <!-- Profil Admin -->
        <div class="px-5 pb-6 flex items-center gap-4">
            <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-[#2E5F4F] flex-shrink-0">
                <i class="fa-solid fa-user text-lg"></i>
            </div>
            <div class="flex flex-col overflow-hidden">
                <span class="font-bold text-sm text-white truncate">{{ Auth::user()->name }}</span>
                <span class="text-[11px] text-gray-300 truncate">{{ Auth::user()->email }}</span>
            </div>
        </div>

        <!-- Navigasi Menu -->
        <nav class="flex-1 px-3 space-y-1 overflow-y-auto">
            
            <!-- Dashboard -->
            <a href="{{ url('/admin/dashboard') }}" class="flex items-center gap-4 px-4 py-3 {{ request()->is('admin/dashboard') ? 'bg-[#8BC5B5] text-white font-medium' : 'text-gray-200 hover:text-white hover:bg-white/10' }} rounded-md transition duration-200">
                <i class="fa-solid fa-border-all w-5 text-center"></i>
                Dashboard
            </a>

            <!-- Kelola User -->
            <a href="{{ url('/admin/user') }}" class="flex items-center gap-4 px-4 py-3 {{ request()->is('admin/user*') ? 'bg-[#8BC5B5] text-white font-medium' : 'text-gray-200 hover:text-white hover:bg-white/10' }} rounded-md transition duration-200">
                <i class="fa-solid fa-users w-5 text-center"></i>
                Kelola User
            </a>

            <!-- Mata Pelajaran -->
            <a href="{{ url('/admin/mata-pelajaran') }}" class="flex items-center gap-4 px-4 py-3 {{ request()->is('admin/mata-pelajaran*') ? 'bg-[#8BC5B5] text-white font-medium' : 'text-gray-200 hover:text-white hover:bg-white/10' }} rounded-md transition duration-200">
                <i class="fa-solid fa-book w-5 text-center"></i>
                Mata Pelajaran
            </a>

            <!-- Kelola Kelas -->
            <a href="{{ url('/admin/kelas') }}" class="flex items-center gap-4 px-4 py-3 {{ request()->is('admin/kelas*') ? 'bg-[#8BC5B5] text-white font-medium' : 'text-gray-200 hover:text-white hover:bg-white/10' }} rounded-md transition duration-200">
                <i class="fa-solid fa-door-open w-5 text-center"></i>
                Kelola Kelas
            </a>

            <!-- Kelola Jadwal -->
            <a href="{{ url('/admin/jadwal') }}" class="flex items-center gap-4 px-4 py-3 {{ request()->is('admin/jadwal*') ? 'bg-[#8BC5B5] text-white font-medium' : 'text-gray-200 hover:text-white hover:bg-white/10' }} rounded-md transition duration-200">
                <i class="fa-regular fa-calendar-check w-5 text-center"></i>
                Kelola Jadwal
            </a>

            <!-- Laporan -->
            <a href="{{ url('/admin/laporan') }}" class="flex items-center gap-4 px-4 py-3 {{ request()->is('admin/laporan*') ? 'bg-[#8BC5B5] text-white font-medium' : 'text-gray-200 hover:text-white hover:bg-white/10' }} rounded-md transition duration-200">
                <i class="fa-solid fa-chart-simple w-5 text-center"></i>
                Laporan
            </a>
        </nav>

        <!-- Logout -->
        <div class="px-3 pb-6 mt-auto">
            <button type="button" data-bs-toggle="modal" data-bs-target="#logoutModal" class="w-full flex items-center gap-4 px-4 py-3 text-gray-200 hover:text-white hover:bg-white/10 rounded-md transition duration-200">
                <i class="fa-solid fa-arrow-right-from-bracket w-5 text-center"></i>
                Logout
            </button>
        </div>
    </aside>

    <!-- ========================================== -->
    <!-- KONTEN UTAMA                               -->
    <!-- ========================================== -->
    <div class="flex-1 flex flex-col overflow-hidden bg-gray-100">
        <!-- Topbar -->
        <header class="flex justify-between items-center px-8 py-4 bg-white border-b border-gray-200">
            <div class="font-semibold text-gray-800">{{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</div>
            <div class="flex items-center gap-6">
                <button class="text-gray-500 hover:text-gray-700">
                    <i class="fa-regular fa-bell text-xl"></i>
                </button>
                <div class="flex items-center gap-3 cursor-pointer">
                    <div class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center text-gray-500 border border-gray-200">
                        <i class="fa-solid fa-user"></i>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-bold text-sm text-gray-800">{{ Auth::user()->name }}</span>
                        <span class="text-xs text-gray-500">{{ Auth::user()->email }}</span>
                    </div>
                    <i class="fa-solid fa-chevron-down text-gray-500 ml-2 text-xs"></i>
                </div>
            </div>
        </header>

<<<<<<< HEAD
        <!-- Area Konten (Tempat file dashboard, user, dll dimuat) -->
        <main class="flex-1 overflow-y-auto">
=======
    <!-- KONTEN UTAMA -->
    <div class="main-content">
        <div class="topbar">
            <div class="date fw-bold">{{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</div>
            <div class="user-actions"><i class="fa-regular fa-bell"></i> <span class="fw-bold ms-2">{{ Auth::user()->name }}</span></div>
        </div>
        <div class="content-area">
            @if (session('akses_ditolak'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('akses_ditolak') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
>>>>>>> upstream/main
            @yield('content')
        </main>
    </div>

    <!-- MODAL KONFIRMASI LOGOUT (Tetap Bootstrap) -->
    <div class="modal fade" id="logoutModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body text-center py-4">
                    <h5 class="fw-bold mb-4">Apakah Anda Yakin ingin Keluar ?</h5>
                    <div class="d-flex justify-content-center gap-3">
                        <button type="button" class="btn-tidak" data-bs-dismiss="modal">Tidak</button>
                        
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn-ya">Ya</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS (PENTING) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    @include('partials.bfcache-reload')

    <!-- Stack untuk Script Tambahan per Halaman -->
    @stack('scripts')
</body>
</html>