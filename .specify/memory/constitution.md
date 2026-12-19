<!--
Sync Impact Report
==================
Version change: unversioned scaffold → 1.0.0
Bump rationale: Adopsi pertama constitution dengan enam prinsip proyek yang konkret
  (sebelumnya file masih berupa template dengan placeholder).

Modified principles:
  - PRINCIPLE_1_NAME → I. Charter dan Figma sebagai Acuan
  - PRINCIPLE_2_NAME → II. Hanya Dua Peran: Admin dan Guru
  - PRINCIPLE_3_NAME → III. Absensi QR Statis Dipindai Guru
  - PRINCIPLE_4_NAME → IV. Laporan Sesuai Hak Akses
  - PRINCIPLE_5_NAME → V. Perubahan Kecil, Tes Tidak Dilemahkan, Commit per Langkah
  - PRINCIPLE_5_NAME (slot tambahan) → VI. Tanpa Fitur di Luar Charter

Added sections:
  - Batasan Arsitektur & Akses
  - Alur Kerja Perubahan & Gerbang Kualitas

Removed sections: none

Follow-up TODOs: none
-->

# SIMAK TQA Darussalam Constitution

## Core Principles

### I. Charter dan Figma sebagai Acuan

`PROJECT_CHARTER.md` adalah acuan utama untuk fitur dan alur sistem. Desain Figma adalah
acuan utama untuk tampilan antarmuka. Implementasi MUST mengikuti keduanya dan tidak boleh
menciptakan perilaku atau tampilan yang menyimpang tanpa persetujuan eksplisit.

- Setiap fitur, alur, dan skenario uji MUST dapat ditelusuri ke `PROJECT_CHARTER.md`.
- Setiap halaman dan komponen UI MUST mengikuti desain Figma yang relevan.
- Bila charter dan Figma tampak bertentangan, charter menjadi acuan perilaku/fitur dan
  Figma menjadi acuan visual; konflik yang tidak dapat diselesaikan MUST dieskalasi
  sebelum implementasi.
- Penyimpangan yang disetujui MUST dicatat, termasuk alasan dan dampaknya.

**Rationale**: Charter dan Figma adalah kontrak proyek dengan pembimbing/pemangku
kepentingan; tanpa acuan tunggal, fitur dan tampilan mudah melenceng dari kesepakatan.

### II. Hanya Dua Peran: Admin dan Guru

Sistem MUST hanya memiliki dua peran terautentikasi: Admin dan Guru.

- Santri MUST NOT memiliki akun dan MUST NOT berinteraksi dengan sistem (tidak ada login,
  pendaftaran mandiri, scan mandiri, atau layar khusus santri).
- Setiap fitur yang secara implisit membutuhkan akun atau interaksi santri MUST ditolak
  atau ditunda, bukan diimplementasikan sebagian.
- Otorisasi MUST ditegakkan di server (middleware peran dan pemeriksaan kepemilikan data);
  menyembunyikan elemen UI bukan bentuk otorisasi.

**Rationale**: Model peran yang sempit menjaga keamanan, mengurangi permukaan serangan,
dan sesuai dengan operasional pesantren yang menempatkan Guru sebagai operator.

### III. Absensi QR Statis Dipindai Guru

Absensi santri MUST direkam melalui pemindaian QR statis milik santri oleh Guru
menggunakan kamera perangkat.

- QR bersifat statis per santri; absensi dikaitkan dengan pertemuan yang sedang berjalan.
- Absensi manual MUST tetap tersedia sebagai cadangan ketika QR tidak dapat dipindai.
- Alur scan mandiri oleh santri dan QR per sesi/pertemuan MUST NOT diperkenalkan kembali.
- Status kehadiran MUST konsisten antara jalur QR dan jalur manual.

**Rationale**: Guru memegang kendali pencatatan kehadiran; QR statis lebih sederhana,
tahan terhadap kendala perangkat santri, dan sudah teruji di lapangan.

### IV. Laporan Sesuai Hak Akses

Laporan absensi dan nilai MUST dapat dilihat dan diekspor sesuai hak akses peran.

- Admin MUST dapat mengakses laporan lintas kelas/guru sesuai kewenangannya.
- Guru MUST hanya dapat mengakses laporan untuk jadwal/kelas yang menjadi tanggung jawabnya.
- Ekspor MUST menerapkan filter dan otorisasi yang sama dengan tampilan laporan; data
  yang tidak boleh dilihat MUST NOT muncul di berkas ekspor.
- Perubahan pada laporan MUST mempertahankan perilaku otorisasi yang sudah berlaku.

**Rationale**: Laporan memuat data pribadi santri; kebocoran lintas peran adalah risiko
keamanan dan pelanggaran kepercayaan.

### V. Perubahan Kecil, Tes Tidak Dilemahkan, Commit per Langkah

Perubahan MUST kecil, terfokus, dan terbatas pada permintaan.

- Dilarang melakukan refactor oportunistik, perbaikan kosmetik, atau perubahan file yang
  tidak terkait permintaan.
- Tes MUST NOT dilemahkan, dilewati, dihapus, atau diubah assertion-nya hanya agar lolos.
  Perbaiki implementasi, bukan tes. Bila tes terbukti salah terhadap charter/Figma, perubahan
  tes MUST disertai justifikasi tertulis dan catatan dampaknya.
- Setiap langkah kerja yang selesai MUST di-commit dengan pesan yang deskriptif.
- Tes yang sudah lolos MUST tetap lolos setelah perubahan.

**Rationale**: Perubahan kecil mudah ditinjau dan dikembalikan; tes yang jujur adalah
satu-satunya bukti bahwa perilaku benar; commit per langkah menjaga jejak audit.

### VI. Tanpa Fitur di Luar Charter

Fitur di luar `PROJECT_CHARTER.md` MUST NOT ditambahkan.

- Ide, permintaan, atau peningkatan di luar charter MUST dicatat sebagai usulan dan
  ditunda, bukan diimplementasikan diam-diam.
- Penyesuaian teknis hanya diperbolehkan sejauh diperlukan oleh permintaan yang sedang
  dikerjakan.
- Menambah dependensi, halaman, route, atau skema data baru di luar charter dianggap
  pelanggaran governance.

**Rationale**: Ruang lingkup yang terkendali melindungi jadwal, kualitas, dan kesesuaian
dengan kontrak proyek.

## Batasan Arsitektur & Akses

- Aplikasi berjalan di Laravel dengan PHP 8.3; implementasi MUST mengikuti konvensi
  framework dan struktur direktori yang sudah ada.
- Otorisasi berbasis peran MUST konsisten di route, controller, dan query; setiap akses
  data lintas peran MUST diverifikasi di server.
- Perubahan skema database MUST melalui migrasi dan tidak boleh merusak data yang ada.
- Kredensial, token, dan data pribadi MUST NOT ditulis ke log atau berkas yang dapat diakses
  publik.
- Variasi struktur data yang sudah berjalan dan terdokumentasi di `docs/audit-fitur.md`
  MUST NOT diubah tanpa persetujuan eksplisit.

## Alur Kerja Perubahan & Gerbang Kualitas

1. Sebelum menulis kode, baca `PROJECT_CHARTER.md`, desain Figma terkait, dan
   `docs/audit-fitur.md` untuk memahami ruang lingkup dan status fitur.
2. Terapkan perubahan terkecil yang memenuhi permintaan; jangan menyentuh file lain.
3. Jalankan tes paling sempit yang mencakup perubahan, lalu perluas bila memungkinkan.
4. Untuk perubahan PHP, jalankan formatter proyek (Pint) sebelum finalisasi.
5. Perbarui dokumentasi status fitur bila perilaku yang diaudit berubah.
6. Commit setiap langkah yang selesai; jangan menggabungkan langkah yang tidak terkait.

Gerbang kualitas: perubahan dinyatakan selesai hanya jika tes relevan lolos tanpa
pelemahan assertion, tidak ada regresi pada tes yang sebelumnya lolos, dan perubahan
sesuai charter serta Figma.

## Governance

Constitution ini mengesampingkan praktik lain yang bertentangan. Semua perubahan,
ulasan, dan keputusan teknis MUST diverifikasi terhadap prinsip di atas.

- **Amandemen**: usulan perubahan MUST ditulis, disertai Sync Impact Report, alasan, dan
  dampaknya; amandemen berlaku setelah disetujui pemilik proyek/pembimbing dan di-commit.
- **Versioning**: constitution menggunakan semantic versioning. MAJOR untuk penghapusan
  atau redefinisi prinsip yang tidak kompatibel; MINOR untuk prinsip atau bagian baru
  serta perluasan panduan; PATCH untuk klarifikasi dan perbaikan redaksional.
- **Kepatuhan**: setiap perubahan MUST diperiksa terhadap prinsip; pelanggaran MUST
  dijustifikasi dan dicatat, atau ditolak. Pelemahan tes untuk meloloskan perubahan
  dianggap pelanggaran governance.
- **Tinjauan**: constitution ditinjau ulang saat ada amandemen, perubahan charter, atau
  minimal sekali per siklus proyek.

**Version**: 1.0.0 | **Ratified**: 2026-12-20 | **Last Amended**: 2026-12-20
