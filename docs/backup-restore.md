# Panduan Backup & Restore Database Lokal

Berlaku untuk database lokal Laragon (`simak_tqa`). Password tidak pernah
ditulis di skrip atau panduan ini; kredensial dibaca dari `.env`.

## 1. Backup

Jalankan dari root proyek:

```powershell
powershell -ExecutionPolicy Bypass -File scripts\backup-db.ps1
```

Hasil:
- File: `C:\laragon\backups\simak-tqa\simak_tqa_YYYYMMDD_HHMMSS.sql`
- Format nama: tanggal + jam (contoh `simak_tqa_20261206_103500.sql`)
- Retensi: **7 file terakhir** (bisa diubah dengan `-Keep`, mis.
  `-Keep 10`)
- Retensi hanya menghapus file dengan pola nama otomatis di atas, jadi
  backup manual seperti `simak_tqa_2026-12-06_before_scan_qr.sql` tidak
  tersentuh.

Skrip memakai `mysqldump` dengan `--single-transaction` dan
`--skip-lock-tables`, lalu memverifikasi file tidak kosong dan memiliki
penanda `-- Dump completed`.

## 2. Jadwal backup harian dan penanggung jawab

Backup dijalankan otomatis setiap hari. Isi kolom **Nama Penanggung
Jawab** dengan petugas yang ditunjuk; kolom sengaja dikosongkan agar diisi
kemudian.

| No | Waktu | Frekuensi | Tugas | Nama Penanggung Jawab |
|----|-------|-----------|-------|-----------------------|
| 1 | 23:00 | Setiap hari | Jalankan `scripts\backup-db.ps1` (otomatis) | |
| 2 | 23:05 | Setiap hari | Cek file terbaru & penanda `-- Dump completed` | |
| 3 | 23:10 | Setiap hari | Catat hasil backup bila gagal | |

Sesuaikan jam dengan jam tutup operasional dan pastikan komputer menyala
pada waktu tersebut.

## 3. Menjalankan otomatis dengan Windows Task Scheduler

1. Buka **Task Scheduler** → **Create Task** (bukan *Basic Task*).
2. Tab **General**: nama `SIMAK TQA - Backup Harian`, pilih **Run whether
   user is logged on or not** bila perlu, centang **Run with highest
   privileges**.
3. Tab **Triggers** → **New** → **Daily**, atur jam (mis. `23:00`),
   centang **Enabled**.
4. Tab **Actions** → **New**:
   - **Action**: Start a program
   - **Program/script**: `powershell.exe`
   - **Add arguments**:
     ```
     -ExecutionPolicy Bypass -File "C:\laragon\www\simak-tqa\scripts\backup-db.ps1"
     ```
   - **Start in**: `C:\laragon\www\simak-tqa`
5. Tab **Conditions**: hilangkan centang **Start the task only if the
   computer is on AC power** bila memakai laptop.
6. Tab **Settings**: centang **Run task as soon as possible after a
   scheduled start is missed**.
7. Simpan, lalu klik kanan task → **Run** untuk uji manual.
8. Verifikasi file baru muncul di `C:\laragon\backups\simak-tqa\`.

Alternatif cepat lewat PowerShell (jalankan sebagai Administrator):

```powershell
$action = New-ScheduledTaskAction -Execute 'powershell.exe' `
    -Argument '-ExecutionPolicy Bypass -File "C:\laragon\www\simak-tqa\scripts\backup-db.ps1"' `
    -WorkingDirectory 'C:\laragon\www\simak-tqa'
$trigger = New-ScheduledTaskTrigger -Daily -At '23:00'
Register-ScheduledTask -TaskName 'SIMAK TQA - Backup Harian' `
    -Action $action -Trigger $trigger -RunLevel Highest
```

Catatan: password database tidak perlu dimasukkan ke Task Scheduler karena
skrip membacanya dari `.env`.

## 4. Restore ke database sementara (disarankan)

Selalu uji restore ke database sementara, **bukan** ke `simak_tqa`.

```powershell
# 1. Baca kredensial dari .env (tidak dicetak)
$cfg = @{}
Get-Content .env | ForEach-Object {
    if ($_ -match '^([A-Za-z0-9_]+)=(.*)$') {
        $cfg[$Matches[1]] = $Matches[2].Trim().Trim('"')
    }
}
$env:MYSQL_PWD = $cfg['DB_PASSWORD']

$mysql = 'C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysql.exe'
$dump  = (Get-ChildItem 'C:\laragon\backups\simak-tqa\simak_tqa_*.sql' |
          Sort-Object LastWriteTime -Descending |
          Select-Object -First 1).FullName

# 2. Buat database sementara
& $mysql --host=$($cfg['DB_HOST']) --port=$($cfg['DB_PORT']) --user=$($cfg['DB_USERNAME']) `
    -e "DROP DATABASE IF EXISTS simak_tqa_restore_test; CREATE DATABASE simak_tqa_restore_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 3. Import dump ke database sementara
cmd /c "`"$mysql`" --host=$($cfg['DB_HOST']) --port=$($cfg['DB_PORT']) --user=$($cfg['DB_USERNAME']) simak_tqa_restore_test < `"$dump`""

# 4. Verifikasi
& $mysql --host=$($cfg['DB_HOST']) --port=$($cfg['DB_PORT']) --user=$($cfg['DB_USERNAME']) `
    -e "SELECT COUNT(*) AS tabel FROM information_schema.tables WHERE table_schema='simak_tqa_restore_test'; SELECT COUNT(*) AS pertemuan FROM simak_tqa_restore_test.pertemuans;"

# 5. Hapus database sementara setelah selesai
& $mysql --host=$($cfg['DB_HOST']) --port=$($cfg['DB_PORT']) --user=$($cfg['DB_USERNAME']) `
    -e "DROP DATABASE IF EXISTS simak_tqa_restore_test;"

Remove-Item Env:MYSQL_PWD -ErrorAction SilentlyContinue
```

## 5. Restore ke database utama (hati-hati)

Hanya lakukan jika benar-benar perlu:

1. Hentikan aplikasi/web server agar tidak ada koneksi aktif.
2. Backup database utama terlebih dahulu dengan skrip di atas.
3. Import dump ke `simak_tqa`.
4. Jalankan `php artisan migrate --force` bila versi skema berbeda.
5. Nyalakan kembali aplikasi dan cek halaman utama.

Jangan pernah menjalankan restore ke database utama saat aplikasi
sedang melayani pengguna.
