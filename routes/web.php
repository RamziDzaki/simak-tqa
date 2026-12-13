<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MataPelajaranController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\RuanganController;
use App\Http\Controllers\AbsensiGuruController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\PasswordResetController;
use App\Models\Jadwal;
use Carbon\Carbon;

Route::get('/', function () {
    return redirect('/login');
});

// RUTE LOGIN
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// RUTE LOGIN GOOGLE
Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('google.login');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback']);

// Registrasi publik untuk guru.
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);
});

// RUTE RESET PASSWORD (TANPA LOGIN)
Route::get('/forgot-password', [PasswordResetController::class, 'showRequestForm'])->name('password.request');
Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])
    ->middleware('throttle:6,1')
    ->name('password.email');
Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])
    ->middleware('throttle:6,1')
    ->name('password.store');

// RUTE ABSENSI SANTRI LAMA (TANPA LOGIN) DINONAKTIFKAN.
// Absensi QR santri kini hanya lewat area guru yang terautentikasi dan
// memiliki jadwal. Controller AbsensiSantriController dipertahankan agar
// kode lama tidak hilang, tetapi tidak ada endpoint yang didaftarkan.

// ============================================================
// AREA ADMIN — hanya untuk role admin
// ============================================================
Route::middleware(['auth', 'role:admin'])->group(function () {
    // RUTE DASHBOARD ADMIN
    Route::get('/admin/dashboard', function () {
        $hariIni = Carbon::now()->locale('id')->isoFormat('dddd');

        return view('admin.dashboard', [
            'totalSantri' => \App\Models\Santri::count(),
            'totalGuru' => \App\Models\User::where('role', 'guru')->count(),
            'totalKelas' => \App\Models\Kelas::count(),
            'totalMapel' => \App\Models\MataPelajaran::count(),
            'jadwalHariIni' => Jadwal::where('hari', $hariIni)->get(),
        ]);
    });

    // RUTE KELOLA USER
    Route::get('/admin/user', [UserController::class, 'index']);
    Route::post('/admin/user', [UserController::class, 'store']);
    Route::delete('/admin/user/{id}', [UserController::class, 'destroy']);
    Route::get('/admin/user/{id}/edit', [UserController::class, 'edit']);
    Route::put('/admin/user/{id}', [UserController::class, 'update']);

    // RUTE MATA PELAJARAN
    Route::get('/admin/mata-pelajaran', [MataPelajaranController::class, 'index']);
    Route::post('/admin/mata-pelajaran', [MataPelajaranController::class, 'store']);
    Route::delete('/admin/mata-pelajaran/{id}', [MataPelajaranController::class, 'destroy']);
    Route::get('/admin/mata-pelajaran/{id}/edit', [MataPelajaranController::class, 'edit']);
    Route::put('/admin/mata-pelajaran/{id}', [MataPelajaranController::class, 'update']);

    // RUTE KELOLA KELAS
    Route::get('/admin/kelas', [KelasController::class, 'index']);
    Route::post('/admin/kelas', [KelasController::class, 'store']);
    Route::delete('/admin/kelas/{id}', [KelasController::class, 'destroy']);
    Route::get('/admin/kelas/{id}/edit', [KelasController::class, 'edit']);
    Route::put('/admin/kelas/{id}', [KelasController::class, 'update']);

    // RUTE KELOLA RUANGAN (TAMBAHAN BARU)
    Route::get('/admin/ruangan', [RuanganController::class, 'index']);
    Route::post('/admin/ruangan', [RuanganController::class, 'store']);
    Route::get('/admin/ruangan/{id}/edit', [RuanganController::class, 'edit']);
    Route::put('/admin/ruangan/{id}', [RuanganController::class, 'update']);
    Route::delete('/admin/ruangan/{id}', [RuanganController::class, 'destroy']);

    // RUTE KELOLA JADWAL
    Route::get('/admin/jadwal', [JadwalController::class, 'index']);
    Route::get('/admin/jadwal/{id}/atur', [JadwalController::class, 'create']);
    Route::post('/admin/jadwal', [JadwalController::class, 'store']);
    Route::get('/admin/jadwal/{id}/edit', [JadwalController::class, 'edit']);
    Route::put('/admin/jadwal/{id}', [JadwalController::class, 'update']);
    Route::delete('/admin/jadwal/{id}', [JadwalController::class, 'destroy']);
    Route::post('/admin/jadwal/{id}/generate-pertemuan', [JadwalController::class, 'generatePertemuan']); // <-- TAMBAH INI
    Route::get('/admin/jadwal/{id}/daftar-pertemuan', [JadwalController::class, 'daftarPertemuan']);    // <-- TAMBAH INI

    // RUTE LAPORAN
    Route::get('/admin/laporan', function () {
        return view('admin.laporan');
    });

    // RUTE ABSENSI SANTRI (ADMIN)
    Route::get('/admin/absensi-santri', [App\Http\Controllers\LaporanController::class, 'absensiSantri']);
    Route::get('/admin/absensi-santri/export', [App\Http\Controllers\LaporanController::class, 'exportAbsensiSantri']);
    Route::get('/admin/absensi-santri/cetak', [App\Http\Controllers\LaporanController::class, 'cetakAbsensiSantri']);

    // RUTE ABSENSI GURU (VERSI BARU: Daftar Guru & Detail)
    Route::get('/admin/absensi-guru', [AbsensiGuruController::class, 'daftarGuru']);
    Route::get('/admin/absensi-guru/{id}/detail', [AbsensiGuruController::class, 'index']);
    Route::get('/admin/absensi-guru/{id}/export', [AbsensiGuruController::class, 'export']);
    Route::get('/admin/absensi-guru/{id}/absen', [AbsensiGuruController::class, 'absenHariIni']);
    Route::post('/admin/absensi-guru', [AbsensiGuruController::class, 'store']);

    // RUTE NILAI (ADMIN)
    Route::get('/admin/nilai', [App\Http\Controllers\LaporanController::class, 'nilai']);
    Route::get('/admin/nilai/export', [App\Http\Controllers\LaporanController::class, 'exportNilai']);
    Route::get('/admin/nilai/cetak', [App\Http\Controllers\LaporanController::class, 'cetakNilai']);

    // RUTE QR CODE SANTRI
    Route::get('/admin/santri/{id}/qr', [App\Http\Controllers\UserController::class, 'showQr']);
});

// ============================================================
// AREA GURU — hanya untuk role guru
// ============================================================
Route::middleware(['auth', 'role:guru'])->group(function () {
    // RUTE DASHBOARD GURU
    Route::get('/guru/dashboard', [App\Http\Controllers\GuruController::class, 'dashboard']);

    // RUTE JADWAL MENGAJAR GURU
    Route::get('/guru/jadwal', [App\Http\Controllers\GuruController::class, 'jadwalIndex']);
    Route::get('/guru/jadwal/{id}/pertemuan', [App\Http\Controllers\GuruController::class, 'pertemuanIndex']);
    Route::get('/guru/jadwal/{id}/pertemuan/{pertemuan_id}/subbab/edit', [App\Http\Controllers\GuruController::class, 'editSubbab']);
    Route::put('/guru/jadwal/{id}/pertemuan/{pertemuan_id}/subbab', [App\Http\Controllers\GuruController::class, 'updateSubbab']);
    Route::get('/guru/jadwal/{id}/absensi/{pertemuan_id}', [App\Http\Controllers\GuruController::class, 'pilihMetodeAbsensi']);
    Route::get('/guru/jadwal/{id}/absensi/{pertemuan_id}/scan', [App\Http\Controllers\GuruController::class, 'scanAbsensi']);
    Route::post('/guru/jadwal/{id}/absensi/{pertemuan_id}/scan', [App\Http\Controllers\GuruController::class, 'simpanScanSantri'])
        ->middleware('throttle:60,1')
        ->name('guru.absensi.scan.simpan');
    Route::post('/guru/jadwal/{id}/absensi/{pertemuan_id}/simpan', [App\Http\Controllers\GuruController::class, 'simpanAbsensiPertemuan'])
        ->name('guru.absensi.simpan');
    Route::get('/guru/jadwal/{id}/absensi/{pertemuan_id}/export', [App\Http\Controllers\GuruController::class, 'exportAbsensiPertemuan'])
        ->name('guru.absensi.export');

    // RUTE ABSENSI MANUAL
    Route::get('/guru/jadwal/{id}/absensi/{pertemuan_id}/manual', [App\Http\Controllers\GuruController::class, 'absensiManual']);
    Route::post('/guru/jadwal/{id}/absensi/{pertemuan_id}/manual', [App\Http\Controllers\GuruController::class, 'simpanAbsensiManual']);

    // CETAK REKAP ABSENSI SANTRI PER PERTEMUAN
    Route::get('/guru/jadwal/{id}/absensi/{pertemuan_id}/cetak', [App\Http\Controllers\GuruController::class, 'cetakAbsensiPertemuan']);

    // RUTE ABSENSI GURU (VERSI GURU)
    Route::get('/guru/absensi', [App\Http\Controllers\GuruController::class, 'absensiIndex']);
    Route::get('/guru/absensi/{id}/absen', [App\Http\Controllers\GuruController::class, 'absenGuru']);

    Route::get('/guru/absensi/{id}/detail', [App\Http\Controllers\GuruController::class, 'absensiDetail']);

    // RUTE KELOLA NILAI (GURU)
    Route::get('/guru/nilai', [App\Http\Controllers\GuruController::class, 'nilaiIndex']);
    Route::get('/guru/nilai/{id}/input', [App\Http\Controllers\GuruController::class, 'nilaiInput']);
    Route::post('/guru/nilai/{id}/input', [App\Http\Controllers\GuruController::class, 'nilaiSimpan']);

    Route::get('/guru/nilai/{jadwal_id}/edit/{santri_id}', [App\Http\Controllers\GuruController::class, 'nilaiEdit']);
    Route::post('/guru/nilai/{jadwal_id}/edit/{santri_id}', [App\Http\Controllers\GuruController::class, 'nilaiUpdate']);
});
