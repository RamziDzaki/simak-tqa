# Rencana Perbaikan P1 — Alur Live Rusak

Scope disepakati: **P1 saja**. P2/P3/model/route-param ditunda (out of scope).

## Task terurut

1. Edit Jadwal gagal validasi
   - File: `resources/views/admin/atur_jadwal.blade.php`, `app/Http/Controllers/JadwalController.php`
   - Tambah hidden `kelas` pada modal edit, atau merge `$jadwal->kelas` ke request sebelum `validateJadwal()`.
   - Validasi: edit jadwal dari UI berhasil disimpan.

2. Edit Kelas ruangan invalid
   - File: `resources/views/admin/edit_kelas.blade.php`, `app/Http/Controllers/KelasController.php`
   - Render `<select>` ruangan dari `$ruangans`, pertahankan nilai legacy jika tidak ada di list.
   - Validasi: edit kelas dengan ruangan legacy tetap valid.

3. Registrasi publik bypass uniqueness guru
   - File: `app/Http/Controllers/Auth/RegisteredUserController.php`, `routes/web.php`
   - Terapkan `NamaGuruUnik` + `rapikan()`, atau set status `Nonaktif` pending admin.
   - Validasi: nama guru duplikat ditolak; jadwal tidak dibagi antar akun.

4. GET state-changing absensi guru (admin)
   - File: `routes/web.php:125`, `app/Http/Controllers/AbsensiGuruController.php`, `resources/views/admin/absensi_guru.blade.php`
   - Ubah ke POST + form `@csrf`, pertahankan konfirmasi JS.
   - Validasi: endpoint tidak bisa dipicu via GET/prefetch.

5. GET state-changing absen guru (guru)
   - File: `routes/web.php:174`, `app/Http/Controllers/GuruController.php`, `resources/views/guru/absensi_detail.blade.php`
   - Ubah ke POST + form `@csrf`.
   - Validasi: sama seperti #4.

## Out of scope (ditunda)
P2, P3, model relations, rename route params.

## Validasi akhir
- `php artisan test`
- `vendor/bin/pint --dirty --format agent`
