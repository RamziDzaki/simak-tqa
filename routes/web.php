<?php

use App\Http\Controllers\AbsensiGuruController;
use App\Http\Controllers\AbsensiSantriController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\MataPelajaranController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\RuanganController;
use App\Http\Controllers\UserController;
use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Santri;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Route;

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

// RUTE ABSENSI MANDIRI SANTRI (TANPA LOGIN).
// Guru menampilkan QR pertemuan di halaman scan; santri memindainya lewat
// kamera HP, memilih namanya, lalu kehadiran tercatat tanpa perlu akun.
// Token QR acak 40 karakter dan kedaluwarsa di akhir tanggal pertemuan.
Route::get('/absensi/scan/{qr_code}', [AbsensiSantriController::class, 'scan'])
    ->middleware('throttle:60,1')
    ->name('absensi.scan');
Route::post('/absensi/scan/{qr_code}', [AbsensiSantriController::class, 'simpan'])
    ->middleware('throttle:60,1')
    ->name('absensi.simpan');

// ============================================================
// AREA ADMIN — hanya untuk role admin
// ============================================================
Route::middleware(['auth', 'role:admin'])->group(function () {
    // RUTE DASHBOARD ADMIN
    Route::get('/admin/dashboard', function () {
        $hariIni = Carbon::now()->locale('id')->isoFormat('dddd');

        return view('admin.dashboard', [
            'totalSantri' => Santri::count(),
            'totalGuru' => User::where('role', 'guru')->count(),
            'totalKelas' => Kelas::count(),
            'totalMapel' => MataPelajaran::count(),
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
    })->name('admin.laporan');

    // RUTE ABSENSI SANTRI (ADMIN)
    Route::get('/admin/absensi-santri', [LaporanController::class, 'absensiSantri'])
        ->name('absensi.santri.index');
    Route::get('/admin/absensi-santri/export', [LaporanController::class, 'exportAbsensiSantri'])
        ->name('absensi.santri.export');
    Route::get('/admin/absensi-santri/cetak', [LaporanController::class, 'cetakAbsensiSantri']);
    Route::get('/admin/absensi-santri/{jadwal_id}', [LaporanController::class, 'absensiSantriDetail'])
        ->whereNumber('jadwal_id')
        ->name('absensi.santri.detail');

    // RUTE ABSENSI GURU (VERSI BARU: Daftar Guru & Detail)
    Route::get('/admin/absensi-guru', [AbsensiGuruController::class, 'daftarGuru']);
    Route::get('/admin/absensi-guru/{id}/detail', [AbsensiGuruController::class, 'index']);
    Route::get('/admin/absensi-guru/{id}/export', [AbsensiGuruController::class, 'export']);
    Route::post('/admin/absensi-guru/{id}/absen', [AbsensiGuruController::class, 'absenHariIni']);
    Route::post('/admin/absensi-guru', [AbsensiGuruController::class, 'store']);

        // RUTE NILAI (ADMIN)
    Route::get('/admin/nilai', [LaporanController::class, 'nilai'])
        ->name('admin.nilai');
    Route::get('/admin/nilai/export', [LaporanController::class, 'exportNilai'])
        ->name('admin.nilai.export');
    Route::get('/admin/nilai/cetak', [LaporanController::class, 'cetakNilai'])
        ->name('admin.nilai.cetak');
    Route::get('/admin/nilai/{kelas}', [LaporanController::class, 'detailNilai'])
        ->whereNumber('kelas')
        ->name('admin.nilai.detail');

    // RUTE QR CODE SANTRI
    Route::get('/admin/santri/{id}/qr', [UserController::class, 'showQr']);
});

// ============================================================
// AREA GURU — hanya untuk role guru
// ============================================================
Route::middleware(['auth', 'role:guru'])->group(function () {
    // RUTE DASHBOARD GURU
    Route::get('/guru/dashboard', [GuruController::class, 'dashboard']);

    // RUTE JADWAL MENGAJAR GURU
    Route::get('/guru/jadwal', [GuruController::class, 'jadwalIndex']);
    Route::get('/guru/jadwal/{id}/pertemuan', [GuruController::class, 'pertemuanIndex']);
    Route::post('/guru/jadwal/{id}/pertemuan/mulai', [GuruController::class, 'mulaiPertemuanHariIni'])
        ->name('guru.pertemuan.mulai');
    Route::get('/guru/jadwal/{id}/pertemuan/{pertemuan_id}/subbab/edit', [GuruController::class, 'editSubbab']);
    Route::put('/guru/jadwal/{id}/pertemuan/{pertemuan_id}/subbab', [GuruController::class, 'updateSubbab']);
    Route::get('/guru/jadwal/{id}/absensi/{pertemuan_id}', [GuruController::class, 'pilihMetodeAbsensi']);
    Route::get('/guru/jadwal/{id}/absensi/{pertemuan_id}/scan', [GuruController::class, 'scanAbsensi']);
    Route::post('/guru/jadwal/{id}/absensi/{pertemuan_id}/scan', [GuruController::class, 'simpanScanSantri'])
        ->middleware('throttle:60,1')
        ->name('guru.absensi.scan.simpan');
    Route::post('/guru/jadwal/{id}/absensi/{pertemuan_id}/simpan', [GuruController::class, 'simpanAbsensiPertemuan'])
        ->name('guru.absensi.simpan');
    Route::get('/guru/jadwal/{id}/absensi/{pertemuan_id}/export', [GuruController::class, 'exportAbsensiPertemuan'])
        ->name('guru.absensi.export');

    // RUTE ABSENSI MANUAL
    Route::get('/guru/jadwal/{id}/absensi/{pertemuan_id}/manual', [GuruController::class, 'absensiManual']);
    Route::post('/guru/jadwal/{id}/absensi/{pertemuan_id}/manual', [GuruController::class, 'simpanAbsensiManual']);

    // CETAK REKAP ABSENSI SANTRI PER PERTEMUAN
    Route::get('/guru/jadwal/{id}/absensi/{pertemuan_id}/cetak', [GuruController::class, 'cetakAbsensiPertemuan']);

    // RUTE ABSENSI GURU (VERSI GURU)
    Route::get('/guru/absensi', [GuruController::class, 'absensiIndex']);
    Route::post('/guru/absensi/{id}/absen', [GuruController::class, 'absenGuru']);

    Route::get('/guru/absensi/{id}/detail', [GuruController::class, 'absensiDetail']);

    // RUTE KELOLA NILAI (GURU)
    Route::get('/guru/nilai', [GuruController::class, 'nilaiIndex']);
    Route::get('/guru/nilai/{id}/input', [GuruController::class, 'nilaiInput']);
    Route::post('/guru/nilai/{id}/input', [GuruController::class, 'nilaiSimpan']);

    Route::get('/guru/nilai/{jadwal_id}/edit/{santri_id}', [GuruController::class, 'nilaiEdit']);
    Route::post('/guru/nilai/{jadwal_id}/edit/{santri_id}', [GuruController::class, 'nilaiUpdate']);
});
