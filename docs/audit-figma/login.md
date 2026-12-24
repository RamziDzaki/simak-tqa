# Audit Desain Figma — Halaman Login (`Desktop - 1`)

> Dokumentasi hasil audit read-only menggunakan FigCraft.
> File Figma: **TQA Darussalam (Copy)** · Page: **Page 1** · Frame: **Desktop - 1** (`3:2`) · Tanggal audit: 2026-12-20.
> Tidak ada perubahan yang dilakukan pada file Figma.

## 1. Identitas Frame

| Atribut | Nilai |
|---|---|
| Nama frame | `Desktop - 1` |
| Node ID | `3:2` |
| Tipe | `FRAME` |
| Posisi di page | x = 281, y = 71 |
| Ukuran | 1440 × 1024 px |
| Fill | `#ffffff` |
| Jumlah child langsung | 28 node |

## 2. Fungsi / Tujuan Halaman

Halaman **Login Sistem Informasi Akademik TQA Darussalam**.

Berdasarkan elemen yang ditemukan, halaman berfungsi untuk:

- Menampilkan branding lembaga di sisi kiri (gambar latar, logo, tagline).
- Menyediakan form autentikasi di sisi kanan: input Email, input Password, tautan Lupa Password, tombol Login, alternatif Login dengan Google, tautan pendaftaran akun, dan pesan keamanan akun.

## 3. Struktur Layout Split-Screen

Perbedaan antara **fakta struktur layer** dan **pengelompokan konseptual**:

### 3.1 Fakta Struktur Layer (Figma)

- Frame `Desktop - 1` (`3:2`) memiliki **28 child langsung** yang seluruhnya berada pada satu level datar di dalam root frame.
- **Tidak ada** node parent/container perantara (section, group, auto-layout wrapper, sidebar, navbar, atau header) yang membungkus area branding, form, atau footer.
- Semua teks, rectangle, ikon, dan komponen adalah sibling langsung di bawah `3:2`.

### 3.2 Pengelompokan Konseptual (hasil analisis, bukan struktur layer)

- **Area kiri — Branding (perkiraan x 0–720 px):**
  - Background image `image 5` (`4:70`) membentang dari x = -1099 sampai x = 720, setinggi frame (1024 px), sehingga bagian yang terlihat menutupi setengah kiri frame.
  - Logo `image 3` (`4:20`) di area kiri atas.
  - Tagline "Ilmu Akhlak Prestasi" (`4:11`) di bawah logo, dengan dua node teks titik/spasi (`4:72`, `4:74`).
- **Area kanan — Panel Login (perkiraan x 720–1440 px, latar putih):**
  - Blok judul: "Selamat Datang" (`4:13`) dan subjudul (`4:15`).
  - Blok field Email.
  - Blok field Password.
  - Blok aksi: tautan "Lupa Password?" dan tombol Login.
  - Divider "atau" dengan dua garis horizontal.
  - Tombol Login dengan Google.
  - Tautan "Belum punya Akun? Daftar sekarang".
  - Footer keamanan dengan ikon perisai.

**Tidak tersedia:** sidebar, navbar, dan header aplikasi pada frame ini.

## 4. Identitas Visual

### 4.1 Tipografi

Font family yang **terverifikasi dari data node** adalah **Poppins** pada node berikut:

| Node | Teks | Family | Style | Font size |
|---|---|---|---|---|
| `4:13` | Selamat Datang | Poppins | Bold | 50 px |
| `4:15` | Silahkan Login ... | Poppins | SemiBold | 20 px |
| `4:11` | Ilmu Akhlak Prestasi | Poppins | SemiBold | 20 px |
| `4:76` | Email | Poppins | Medium | 20 px |
| `7:94` | Login | Poppins | Medium | 25 px |

Node teks lainnya memiliki ukuran yang tercatat di bagian [Teks yang Ditemukan](#6-teks-yang-ditemukan); nama font family-nya tidak diambil individual pada sesi ini sehingga tidak diklaim di sini.

### 4.2 Palet Warna

| Peran | Warna |
|---|---|
| Hijau primer (judul, label, tombol Login) | `#0c6b53` |
| Latar frame / input / teks putih | `#ffffff` |
| Border input & tombol Google | `#dce2e7` (stroke 1 px) |
| Placeholder input | `#647182` |
| Tautan Lupa Password | `#1d4ed8` |
| Teks gelap ("atau", footer keamanan) | `#182433` |
| Teks ikon / teks tombol Google | `#505050` |
| Garis divider | `#e9edf0` (opacity 0.75) |

### 4.3 Radius, Border, dan Styling

- Input Email (`4:82`) dan input Password (`7:92`): radius **10 px**, fill `#ffffff`, stroke `#dce2e7` 1 px.
- Tombol Login (`4:39`): radius **5 px**, fill `#0c6b53`.
- Tombol Google (`50:63`): radius **5 px**, fill `#ffffff`, stroke `#dce2e7` 1 px.
- Garis divider (`51:74`, `51:76`): tinggi 2 px, fill `#e9edf0`, opacity 0.75.
- Ikon-ikon berupa FRAME/COMPONENT dengan fill tidak terlihat (`visible: false`) dan vector di dalamnya berwarna `#505050`.
- Letter spacing seluruh teks yang diperiksa: 0%, line height AUTO.

## 5. Inventaris Komponen

| Node ID | Nama Layer | Tipe | Keterangan | Jumlah child |
|---|---|---|---|---|
| `3:2` | Desktop - 1 | FRAME | Root frame 1440 × 1024 | 28 |
| `4:70` | image 5 | RECTANGLE | Background image (fill IMAGE) | — |
| `4:20` | image 3 | RECTANGLE | Logo (fill IMAGE) | — |
| `4:82` | Rectangle 102 | RECTANGLE | Box input Email | — |
| `7:92` | Rectangle 103 | RECTANGLE | Box input Password | — |
| `4:39` | Rectangle 18 | RECTANGLE | Tombol Login | — |
| `50:63` | Rectangle 103 | RECTANGLE | Tombol Login dengan Google | — |
| `51:74` | Rectangle 96 | RECTANGLE | Garis divider kiri | — |
| `51:76` | Rectangle 104 | RECTANGLE | Garis divider kanan | — |
| `4:59` | ic:baseline-email | FRAME | Ikon email | 1 Vector |
| `4:63` | majesticons:key | FRAME | Ikon password | 1 Vector (`4:64`) |
| `7:102` | basil:eye-closed-solid | COMPONENT | Toggle tampilkan/sembunyikan password | 2 Vector (`7:100`, `7:101`) |
| `50:65` | devicon:google | FRAME | Ikon Google | 5 |
| `51:337` | iconamoon:shield-yes-duotone | FRAME | Ikon perisai keamanan | 1 |

Total node teks: 14 node `TEXT`.

## 6. Teks yang Ditemukan

| Node ID | Teks | Font size | Warna |
|---|---|---|---|
| `4:13` | Selamat Datang | 50 | `#0c6b53` |
| `4:15` | `Silahkan Login unuk mengakses`<br>`Sistem Informasi Akademik TQA Darussalam` (2 baris) | 20 | `#0c6b53` |
| `4:11` | `Ilmu       Akhlak       Prestasi` (disertai newline di akhir) | 20 | `#ffffff` |
| `4:72` | `.` | 32 | `#ffffff` |
| `4:74` | `.` | 32 | `#ffffff` |
| `4:76` | Email | 20 | `#0c6b53` |
| `4:80` | Password | 20 | `#0c6b53` |
| `4:65` | Masukkan Email... | 16 | `#647182` |
| `4:84` | Masukkan Password... | 16 | `#647182` |
| `4:88` | ` Lupa Password?` (ada spasi di awal) | 16 | `#1d4ed8` |
| `7:94` | Login | 25 | `#ffffff` |
| `51:72` | atau | 14 | `#182433` |
| `50:61` | Login dengan Google | 20 | `#505050` |
| `51:297` | Belum punya Akun? Daftar sekarang | 16 | tidak ada fill eksplisit |
| `51:343` | Akun Anda aman bersama Kami | 10 | `#182433` |

## 7. Ukuran dan Posisi Elemen Penting

Koordinat relatif terhadap root frame `Desktop - 1` (`3:2`).

| Node ID | Elemen | Posisi (x, y) | Ukuran (w × h) |
|---|---|---|---|
| `4:70` | Background image 5 | (-1099, 0) | 1819 × 1024 |
| `4:20` | Logo image 3 | (200, -24) | 323 × 323 |
| `4:11` | Tagline "Ilmu Akhlak Prestasi" | (238, 271) | 275 × 33 |
| `4:13` | Judul "Selamat Datang" | (790, 118) | 463 × 99 |
| `4:15` | Subjudul | (795, 216) | 487 × 64 |
| `4:76` | Label Email | (795, 323) | 74 × 20 |
| `4:82` | Input Email (box) | (790, 368) | 559 × 79 |
| `4:59` | Ikon email | (808, 386) | 48 × 48 |
| `4:65` | Placeholder email | (883, 394) | 181 × 23 |
| `4:80` | Label Password | (795, 475) | 119 × 22 |
| `7:92` | Input Password (box) | (795, 519) | 559 × 79 |
| `4:63` | Ikon key | (826, 540) | 43 × 43 |
| `4:84` | Placeholder password | (888, 544) | 200 × 23 |
| `7:102` | Toggle mata (component) | (1296, 535) | 41 × 41 |
| `4:88` | Tautan Lupa Password? | (1224, 619) | 143 × 23 |
| `4:39` | Tombol Login | (855, 676) | 461 × 66 |
| `7:94` | Teks tombol Login | (1064, 691) | 78 × 36 |
| `51:74` | Garis divider kiri | (744, 772) | 296 × 2 |
| `51:72` | Teks "atau" | (1064, 759) | 39 × 15 |
| `51:76` | Garis divider kanan | (1127, 772) | 290 × 2 |
| `50:63` | Tombol Login dengan Google | (855, 801) | 461 × 64 |
| `50:65` | Ikon Google | (945, 811) | 43 × 43 |
| `50:61` | Teks Login dengan Google | (1024, 817) | 248 × 21 |
| `51:297` | Teks "Belum punya Akun? Daftar sekarang" | (955, 886) | 310 × 15 |
| `51:337` | Ikon perisai | (996, 986) | 22 × 22 |
| `51:343` | Teks "Akun Anda aman bersama Kami" | (1032, 989) | 170 × 15 |

## 8. Hubungan Parent-Child

```text
Desktop - 1 (3:2, FRAME 1440×1024, 28 child langsung)
├─ image 5 (4:70, RECTANGLE)
├─ image 3 (4:20, RECTANGLE)
├─ Ilmu Akhlak Prestasi (4:11, TEXT)
├─ "." (4:72, TEXT)
├─ "." (4:74, TEXT)
├─ Selamat Datang (4:13, TEXT)
├─ Subjudul (4:15, TEXT)
├─ Email (4:76, TEXT)
├─ Rectangle 102 (4:82, RECTANGLE)
├─ ic:baseline-email (4:59, FRAME)
│  └─ Vector
├─ Masukkan Email... (4:65, TEXT)
├─ Password (4:80, TEXT)
├─ Rectangle 103 (7:92, RECTANGLE)
├─ majesticons:key (4:63, FRAME)
│  └─ Vector (4:64)
├─ Masukkan Password... (4:84, TEXT)
├─ basil:eye-closed-solid (7:102, COMPONENT)
│  ├─ Vector (7:100)
│  └─ Vector (7:101)
├─ Lupa Password? (4:88, TEXT)
├─ Rectangle 18 (4:39, RECTANGLE)
├─ Login (7:94, TEXT)
├─ Rectangle 96 (51:74, RECTANGLE)
├─ atau (51:72, TEXT)
├─ Rectangle 104 (51:76, RECTANGLE)
├─ Rectangle 103 (50:63, RECTANGLE)
├─ devicon:google (50:65, FRAME, 5 child)
├─ Login dengan Google (50:61, TEXT)
├─ Belum punya Akun? Daftar sekarang (51:297, TEXT)
├─ iconamoon:shield-yes-duotone (51:337, FRAME)
│  └─ 1 child
└─ Akun Anda aman bersama Kami (51:343, TEXT)
```

## 9. Temuan Perbaikan

### 9.1 Typo
- **`4:15`** — Subjudul bertuliskan **"Silahkan Login unuk mengakses"**; seharusnya **"Silakan Login untuk mengakses"** (kata "unuk" → "untuk"). Sekaligus catat varian baku "Silakan" vs "Silahkan" bila ingin konsisten dengan pedoman bahasa.

### 9.2 Masalah Spasi dan Titik
- **`4:11`, `4:72`, `4:74`** — Tagline menggunakan spasi berlebih (`"Ilmu       Akhlak       Prestasi\n"`) dan dua node `TEXT` terpisah berisi `.` (`4:72`, `4:74`) di sekitar tagline. Sebaiknya digabung menjadi satu teks rapi dengan jarak normal.
- **`4:88`** — Teks " Lupa Password?" memiliki spasi di awal; sebaiknya dihapus.
- **`4:15`** — Teks dipecah dengan newline manual di tengah kalimat; sebaiknya biarkan wrapping otomatis atau pecah secara semantik.

### 9.3 Catatan Kualitas Lain
- Semua child berada langsung di root frame tanpa container/auto-layout; menyulitkan pemeliharaan dan responsivitas. Pengelompokan konseptual (branding, form, footer) dapat dipertimbangkan saat implementasi.
- Background image `4:70` mulai dari x = -1099 sehingga sebagian besar area gambar berada di luar frame dan andalkan clipping; perlu diverifikasi perilaku saat ekspor/implementasi.
- Logo `4:20` memiliki y = -24 (terpotong di tepi atas frame).
- Lebar input 559 px (x 790–1349) sedangkan tombol aksi 461 px (x 855–1316); ketidakselarasan lebar ini perlu ditinjau bila diinginkan konsisten.
- Teks **`51:297`** ("Belum punya Akun? Daftar sekarang") tidak memiliki fill eksplisit; warna tampilannya perlu diverifikasi di Figma.
- Font family hanya terverifikasi pada sebagian node; node teks lain belum dicek family-nya.

## 10. Batasan Audit
- Audit dilakukan **read-only** melalui FigCraft pada channel `design-1`.
- Pembacaan struktur memakai `nodes(method: "get")` dan `nodes(method: "get_batch")`; tidak ada elemen Figma yang dibuat, diubah, atau dihapus.
- Data yang tidak terekam pada respons tool (mis. font family node teks tertentu, detail isi gambar logo/background) tidak diklaim dalam dokumen ini.
