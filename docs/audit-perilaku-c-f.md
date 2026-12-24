# Audit Perilaku Charter Tabel c–f

Sumber acuan: `PROJECT_CHARTER.md` baris 1387–1450 (c. Kelola User, d. Mata Pelajaran, e. Kelas dan Ruangan, f. Kelola Jadwal).
Branch: `selaraskan-qr-charter`. Tanggal: 2026-12-20.
Status: **Sama** / **Beda** / **Tidak ada** dibanding kode saat ini. Fokus pada perbedaan perilaku.

## c. KELOLA USER (ADMIN)

| ID | Hasil yang Diharapkan | Perilaku di Kode Saat Ini | Status | File:baris |
|---|---|---|---|---|
| USR01 | Halaman Kelola User dengan tab Santri/Guru/Admin, tombol tambah, pencarian, filter kelas & status | Sesuai: tab, tombol tambah, form GET `q`/`kelas`/`status` tersedia | Sama | `resources/views/admin/user.blade.php:408-446`; `app/Http/Controllers/UserController.php:21-58` |
| USR02 | Tabel santri: NO, nama, kelas, **jenis kelamin**, status, Kartu QR | Tidak ada kolom jenis kelamin; tabel hanya NO, Nama, Kelas, Status, QR, Aksi. Tabel `santris` juga tidak punya kolom jenis kelamin | **Beda** | `resources/views/admin/user.blade.php:452-476`; `database/migrations/2026_11_09_153859_create_santris_table.php:11-16` |
| USR03 | Tambah santri → tersimpan, tampil, QR dibuat | Tersimpan dan tampil; `qr_code` tidak diisi saat create. QR baru dibuat saat halaman QR pertama kali dibuka | **Beda** | `app/Http/Controllers/UserController.php:78-86, 354-367` |
| USR04 | Field wajib kosong → tidak tersimpan + pesan | Sesuai: validasi server `required` + pesan; field modal `required` | Sama | `app/Http/Controllers/UserController.php:66-77`; `user.blade.php:562-574` |
| USR05 | Edit santri (nama/kelas) tersimpan | Sesuai: update nama/kelas/status; pindah kelas dicek kapasitas | Sama | `app/Http/Controllers/UserController.php:151-181`; `admin/edit_user.blade.php:18-36` |
| USR06 | Hapus santri → terhapus dari tabel | Hapus berhasil jika tidak ada riwayat; **ditolak** jika punya absensi/nilai | **Beda** | `app/Http/Controllers/UserController.php:303-324` |
| USR07 | Cari pengguna berdasarkan nama memfilter tabel | Sesuai: LIKE nama (santri) / nama+email (guru/admin) via `q` | Sama | `app/Http/Controllers/UserController.php:32-46`; `user.blade.php:419-424` |
| USR08 | Filter kelas & status memfilter tabel | Sesuai: filter `kelas` (santri) dan `status` via GET auto-submit | Sama | `app/Http/Controllers/UserController.php:35-51`; `user.blade.php:425-442` |
| USR09 | Tambah guru → tampil nama, jenis kelamin, email, status | Sesuai: simpan role `guru` + validasi email unik/password; kolom tabel lengkap | Sama | `app/Http/Controllers/UserController.php:87-123`; `user.blade.php:455-487` |
| USR10 | Ubah status akun guru jadi Nonaktif → tersimpan | Sesuai: edit user via PUT mengubah `status` | Sama | `app/Http/Controllers/UserController.php:192-252`; `edit_user.blade.php:70-76` |
| USR11 | Hapus data guru → terhapus dari tabel | Hapus berhasil jika bersih; **ditolak** jika guru masih punya jadwal atau absensi guru | **Beda** | `app/Http/Controllers/UserController.php:325-349` |
| USR12 | Tambah admin dengan pilihan role **Super Admin atau Admin** | Tidak ada pilihan role: tab `admin` selalu membuat `role=admin`; enum DB hanya `admin`/`guru`; tabel hanya menampilkan "Admin" | **Beda** | `app/Http/Controllers/UserController.php:117, 262-269`; `user.blade.php:575-609`; `database/migrations/2026_11_09_154818_add_detail_columns_to_users_table.php:12` |
| USR13 | Akun Nonaktif ditolak login + pesan | Sesuai: cek `status !== 'Aktif'` → logout + error | Sama | `app/Http/Controllers/AuthController.php:53-63` |
| USR14 | Klik ikon mata → QR tampil sesuai identitas | Halaman QR tampil (nama, kelas, QR, kode). Ikon yang dipakai ikon QR, bukan ikon mata | Sama | `resources/views/admin/user.blade.php:504-508`; `UserController.php:354-369`; `admin/qr_santri.blade.php:4-17` |
| USR15 | Klik ikon printer → pratinjau cetak QR | Ikon printer membuka halaman QR yang sama di tab baru; cetak baru terjadi setelah klik tombol "Cetak QR" (`window.print()`) | **Beda** | `resources/views/admin/user.blade.php:509-511`; `admin/qr_santri.blade.php:15-17` |

## d. KELOLA MATA PELAJARAN (ADMIN)

| ID | Hasil yang Diharapkan | Perilaku di Kode Saat Ini | Status | File:baris |
|---|---|---|---|---|
| MPL01 | Daftar mapel: nama, deskripsi, status, tombol aksi | Sesuai | Sama | `app/Http/Controllers/MataPelajaranController.php:13-17`; `admin/mata_pelajaran.blade.php:291-329` |
| MPL02 | Tambah mapel (nama, deskripsi, status) tersimpan | Sesuai; validasi nama unik | Sama | `MataPelajaranController.php:19-37`; `mata_pelajaran.blade.php:335-368` |
| MPL03 | Nama kosong → tidak tersimpan + pesan wajib | Sesuai | Sama | `MataPelajaranController.php:21-32` |
| MPL04 | Ubah deskripsi/status tersimpan | Sesuai untuk deskripsi/status. Ganti **nama** ditolak bila masih dipakai jadwal/guru | Sama | `MataPelajaranController.php:47-84`; `admin/edit_mata_pelajaran.blade.php:11-35` |
| MPL05 | Hapus mapel → terhapus dari daftar | Hapus berhasil jika tidak dipakai; **ditolak** jika masih dipakai jadwal atau guru | **Beda** | `MataPelajaranController.php:86-107` |
| MPL06 | Cari mapel → daftar terfilter | Input pencarian ada dan submit `?q=`, tetapi `index()` mengabaikan `q` dan selalu mengembalikan semua mapel | **Beda** | `admin/mata_pelajaran.blade.php:270-275`; `MataPelajaranController.php:13-17` |

## e. KELOLA KELAS DAN RUANGAN (ADMIN)

| ID | Hasil yang Diharapkan | Perilaku di Kode Saat Ini | Status | File:baris |
|---|---|---|---|---|
| KLS01 | Tabel kelas: nama, ruangan, kapasitas, jumlah santri, status | Sesuai: jumlah santri dihitung per kelas | Sama | `app/Http/Controllers/KelasController.php:15-31`; `admin/kelas.blade.php:444-453, 516-573` |
| KLS02 | Tambah kelas (nama, ruangan, kapasitas) tersimpan | Sesuai; nama unik, ruangan harus ada | Sama | `KelasController.php:33-56`; `kelas.blade.php:600-713` |
| KLS03 | Kapasitas 0/negatif/huruf → ditolak + pesan | Sesuai: `required|integer|min:1` + pesan error | Sama | `KelasController.php:38, 46-48` |
| KLS04 | Ubah kapasitas tersimpan di tabel | Tersimpan; ditolak jika kapasitas baru < jumlah santri saat ini | Sama (catatan batas bawah) | `KelasController.php:66-116` (guard `87-95`) |
| KLS05 | Tambah santri ke kelas penuh → ditolak/peringatan | Sesuai: cek kapasitas dalam transaksi `lockForUpdate` saat tambah/pindah santri | Sama | `app/Http/Controllers/UserController.php:78-86, 169-181, 291-301` |
| KLS06 | Hapus kelas → terhapus dari tabel | Sesuai (terhapus). Efek samping: semua jadwal kelas ikut dihapus dan santri dikosongkan kelasnya (`''`) | Sama (catatan efek samping) | `KelasController.php:118-132` |
| KLS07 | Cari kelas → tabel terfilter | Sesuai: filter client-side berdasarkan teks baris | Sama | `admin/kelas.blade.php:411-419, 794-823` |
| KLS08 | Tab Ruangan: nomor, nama, keterangan, status | Sesuai (tersedia di tab Ruangan pada `/admin/kelas?tab=ruangan` dan juga route `/admin/ruangan`) | Sama | `kelas.blade.php:400-408, 436-507`; `admin/ruangan.blade.php:50-85` |
| KLS09 | Tambah ruangan tersimpan dan tampil | Sesuai | Sama | `app/Http/Controllers/RuanganController.php:18-37`; `kelas.blade.php:715-792`; `ruangan.blade.php:88-121` |
| KLS10 | Ubah status ruangan jadi Tidak Tersedia | Sesuai via halaman edit ruangan | Sama | `RuanganController.php:45-79`; `admin/edit_ruangan.blade.php:24-30` |
| KLS11 | Hapus ruangan → terhapus dari tabel | Hapus berhasil jika tidak dipakai; **ditolak** jika masih digunakan kelas | **Beda** | `RuanganController.php:81-98` |

## f. KELOLA JADWAL (ADMIN)

| ID | Hasil yang Diharapkan | Perilaku di Kode Saat Ini | Status | File:baris |
|---|---|---|---|---|
| JDW01 | Kartu kelas: nama, kapasitas, jumlah santri, lokasi, **status pengaturan jadwal**, tombol Atur Jadwal | Nama, kapasitas, ruangan, tombol Atur tampil. **Jumlah santri selalu 0** (controller tidak menghitungnya); mapel/guru selalu `-` (kolom tidak ada di `kelas`); tidak ada status pengaturan (hanya badge jumlah pertemuan). Pencarian & filter mapel juga mati (`$mapelList` tidak dikirim, `index()` abaikan `q`/`mapel`) | **Beda** | `app/Http/Controllers/JadwalController.php:24-34`; `admin/jadwal.blade.php:347-421`; `app/Models/Kelas.php:10` |
| JDW02 | Halaman pengaturan: pilihan **guru**, tanggal mulai, tanggal selesai, jumlah pertemuan | Tanggal mulai/selesai, jam, jumlah pertemuan ada. **Tidak ada pilihan guru** di halaman pengaturan; guru dipilih di modal Tambah Jadwal | **Beda** | `admin/atur_jadwal.blade.php:375-411`; `JadwalController.php:36-46` |
| JDW03 | Pilih guru + periode + jumlah → Generate membentuk tabel jadwal (hari, waktu, mapel, guru) | Generate hanya membuat baris `pertemuan` (tanggal) untuk jadwal yang **sudah ada**. Jika belum ada jadwal → error "Belum ada jadwal untuk kelas ini". Tidak membentuk baris jadwal | **Beda** | `JadwalController.php:276-381` (cek `286-290`, buat pertemuan `354-373`) |
| JDW04 | Field wajib kosong → jadwal tidak dibuat + pesan wajib | Validasi server/HTML untuk `tgl_mulai`, `tgl_selesai`, `jumlah_pertemuan` berjalan; **tidak ada field/validasi guru** di form generate | **Beda** (parsial) | `JadwalController.php:278-282`; `atur_jadwal.blade.php:381-402` |
| JDW05 | Tanggal selesai lebih awal → ditolak + pesan | Sesuai: `after_or_equal:tgl_mulai` | Sama | `JadwalController.php:280` |
| JDW06 | Tambah jadwal manual → baru tampil di tabel | Jalur halaman Atur Jadwal bekerja (modal → `POST /admin/jadwal` → tampil). **Catatan:** tombol "Tambah Jadwal baru" di `/admin/jadwal` rusak: mengirim `kelas_id` padahal validasi minta `kelas`, dan dropdown mapel kosong (`$mapelList` tidak dikirim) | Sama (catatan bug di halaman indeks) | `atur_jadwal.blade.php:467-525`; `JadwalController.php:48-58, 115-170`; `jadwal.blade.php:425-483` |
| JDW07 | Ubah jadwal (hari/waktu/guru) tersimpan | Modal edit + `PUT /admin/jadwal/{id}` menyimpan. **Ditolak** jika jadwal sudah punya absensi/nilai/absensi guru dan yang diubah hari/mapel/guru; perubahan waktu tetap boleh | **Beda** (bersyarat riwayat) | `atur_jadwal.blade.php:527-607`; `JadwalController.php:67-110` |
| JDW08 | Hapus jadwal → terhapus dari tabel | Dihapus via `DELETE /admin/jadwal/{id}`; **ditolak** jika sudah ada absensi santri, nilai, absensi guru, atau subbab | **Beda** (bersyarat riwayat) | `atur_jadwal.blade.php:450-455`; `JadwalController.php:257-274` |
| JDW09 | Simpan pengaturan jadwal → status kelas berubah jadi "sudah diatur" | Tombol "Simpan" `disabled` dan markup HTML-nya rusak; tidak ada route/method simpan periode; tidak ada kolom/status "pengaturan jadwal" pada kelas. Generate hanya membuat pertemuan | **Tidak ada** | `admin/atur_jadwal.blade.php:403-405`; `JadwalController.php:276-381`; `database/migrations/2026_11_09_153907_create_kelas_table.php:11-16` |
| JDW10 | Daftar Pertemuan: periode, total, sisa, tabel No/Tanggal/Hari/Waktu/Mapel/Guru/Submateri | Sesuai (plus pagination client 10 baris/halaman) | Sama | `JadwalController.php:469-495`; `admin/daftar_pertemuan.blade.php:296-375, 382-465` |
| JDW11 | Tombol Detail menampilkan informasi lengkap pertemuan | Sesuai: tombol Detail membuka `<dialog>` berisi ringkasan kolom baris | Sama | `admin/daftar_pertemuan.blade.php:363, 467-499` |
| JDW12 | Jadwal buatan Admin tampil di akun Guru yang ditugaskan | Sesuai: `jadwalIndex` memfilter `Jadwal::where('guru', $user->name)` | Sama | `app/Http/Controllers/GuruController.php:56-59, 110` |

## Ringkasan perbedaan utama

- **Tidak ada fitur**: JDW09 (simpan pengaturan/status jadwal) — tombol Simpan dinonaktifkan dan backend tidak ada.
- **Beda perilaku terbesar**: JDW01 (jumlah santri selalu 0, status pengaturan tidak ada, filter mati), JDW02/JDW03/JDW04 (guru tidak ada di form pengaturan/generate; generate hanya membuat pertemuan untuk jadwal yang sudah ada), USR12 (role Super Admin tidak ada), MPL06 (pencarian mapel tidak memfilter).
- **Beda karena guard riwayat**: USR06, USR11, MPL05, KLS11, JDW07, JDW08 — operasi normal berhasil, tetapi ditolak bila data masih direferensikan/berriwayat.
- **Beda minor**: USR02 (tanpa jenis kelamin santri), USR03 (QR dibuat lazy), USR15 (printer tidak langsung membuka pratinjau cetak), USR14 (ikon QR bukan ikon mata).
