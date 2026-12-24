# Audit Desain Figma — Halaman Pendaftaran (`Desktop - 6`)

> Audit dilakukan **read-only** menggunakan FigCraft pada channel **`design-1`**.
> File: **TQA Darussalam (Copy)** · Page: **Page 1** · Frame: **Desktop - 6** (`51:345`) · Tanggal audit: 2026-12-20.
> Tidak ada perubahan pada desain Figma maupun source code aplikasi.
> Pembacaan dilakukan menggunakan `nodes(method: "get")` dan `nodes(method: "get_batch")`.

## 1. Identitas Frame

| Atribut | Nilai |
|---|---|
| Nama frame | `Desktop - 6` |
| Node ID | `51:345` |
| Tipe | `FRAME` |
| Posisi di page | x = 370, y = 1458 |
| Ukuran | 1440 × 1024 px |
| Fill | `#ffffff` |
| Corner radius | 0 |
| Clips content | `true` |
| StrokeWeight | 1 (tidak ada `strokes` yang dikembalikan) |
| Efek/shadow | Tidak ada `effects` yang dikembalikan |
| Jumlah child langsung | **30 node** |
| Distribusi child langsung | 16 `TEXT`, 8 `RECTANGLE`, 4 `FRAME`, 2 `INSTANCE` |
| Total node diperiksa | **39 node unik** (1 root + 30 child langsung + 8 node internal) |
| Kedalaman maksimum | 2 level di bawah root |
| Node tersembunyi | 0 — seluruh node `visible: true` |
| Hidden fill | 6 node memiliki fill `#ffffff` dengan `visible: false` (4 frame ikon + 2 instance) |

## 2. Fungsi Halaman

Berdasarkan elemen yang ditemukan, `Desktop - 6` adalah halaman **Pendaftaran Akun / Sign Up** untuk Sistem Informasi Akademik TQA Darussalam. Halaman menggunakan layout split-screen:

- **Area kiri — Branding**:
  - Background image `image 5` (`51:350`).
  - Logo `image 3` (`51:351`).
  - Tagline **“Ilmu Akhlak Prestasi”** (`51:352`) dengan dua node titik terpisah (`51:353`, `51:354`).
- **Area kanan — Form Pendaftaran**:
  - Judul **“Selamat Datang”** (`51:349`).
  - Subjudul **“Silahkan Daftar unuk mengakses Sistem Informasi Akademik TQA Darussalam”** (`51:346`, 2 baris).
  - Field **Nama Lengkap** (`51:347`, box `51:355`, placeholder `51:362`, ikon `51:404`).
  - Field **Email** (`51:348`, box `51:356`, placeholder `51:363`, ikon `51:360`).
  - Field **Password** (`51:393`, box `51:389`, placeholder `51:410`, ikon `51:357`, toggle mata `51:366`).
  - Field **Konfirmasi Password** (`51:395`, box `51:391`, placeholder `51:412`, ikon `51:407`, toggle mata `51:414`).
  - Checkbox persetujuan (`51:397`) dengan teks **“Saya setuju dengan Syarat & Ketentuan dan Kebijakan Privasi”** (`51:399`).
  - Tombol **Daftar** (`51:359`, teks `51:365`).
  - Tautan **“Sudah punya Akun? Login disini”** (`51:401`).

Tidak ditemukan sidebar, navbar, tombol login Google, divider “atau”, tautan lupa password, maupun footer keamanan seperti pada frame Login (`Desktop - 1`).

## 3. Struktur Layout dan Hierarki Parent-Child

### 3.1 Fakta Struktur Layer

- Root `51:345` memiliki **30 child langsung**.
- Seluruh elemen utama berada langsung di root sebagai sibling tanpa wrapper/container/group/auto-layout.
- Tidak ada node bertipe `GROUP` di dalam frame.
- **4 frame ikon** masing-masing memiliki 1 vector anak:
  - `51:357` → `51:358`
  - `51:407` → `51:408`
  - `51:360` → `51:361`
  - `51:404` → `51:405`
- **2 instance** masing-masing memiliki 2 vector anak:
  - `51:366` → `I51:366;7:100`, `I51:366;7:101`
  - `51:414` → `I51:414;7:100`, `I51:414;7:101`
- Jumlah total vector internal: 8 node.
- Tidak ada komponen lokal di dalam frame; 2 instance merujuk komponen `basil:eye-closed-solid` (`7:102`) yang berada di luar frame.
- Root `clipsContent: true`. Terdapat elemen yang melampaui batas frame:
  - `image 5` (`51:350`) mulai x = -1099, y = -15.
  - Logo `image 3` (`51:351`) mulai y = -24.
- Semua node terlihat (`visible: true`), tetapi 6 node memiliki **hidden fill** `#ffffff` (`visible: false` pada fill, bukan node).

### 3.2 Pengelompokan Konseptual

1. **Branding kiri** — background image, logo, tagline, dan dua titik dekoratif; area x -1099 sampai 720.
2. **Header form** — judul dan subjudul; area x 790–1279, y 89–237.
3. **Field Nama Lengkap** — label, box input, ikon person, placeholder.
4. **Field Email** — label, box input, ikon email, placeholder.
5. **Field Password** — label, box input, ikon key, placeholder, toggle mata.
6. **Field Konfirmasi Password** — label, box input, ikon key, placeholder, toggle mata.
7. **Persetujuan** — checkbox dan teks syarat & ketentuan.
8. **Aksi utama** — tombol Daftar.
9. **Footer tautan** — tautan menuju halaman Login.

### 3.3 Pohon Hierarki Aktual

```text
Desktop - 6 (51:345, FRAME 1440×1024, 30 child langsung)
│
├─ 51:346 TEXT — Silahkan Daftar unuk mengakses \nSistem Informasi Akademik TQA Darussalam
├─ 51:347 TEXT — Nama Lengkap
├─ 51:348 TEXT — Email
├─ 51:393 TEXT — Password
├─ 51:395 TEXT — Konfirmasi Password
├─ 51:349 TEXT — Selamat Datang
├─ 51:350 RECTANGLE — image 5 (1819×1024, IMAGE)
├─ 51:351 RECTANGLE — image 3 (323×323, IMAGE)
├─ 51:352 TEXT — Ilmu       Akhlak       Prestasi\n
├─ 51:353 TEXT — .
├─ 51:354 TEXT — .
├─ 51:355 RECTANGLE — Rectangle 102 (box Nama Lengkap)
├─ 51:356 RECTANGLE — Rectangle 103 (box Email)
├─ 51:391 RECTANGLE — Rectangle 105 (box Konfirmasi Password)
├─ 51:389 RECTANGLE — Rectangle 104 (box Password)
├─ 51:357 FRAME — majesticons:key (Password)
│  └─ 51:358 VECTOR
├─ 51:407 FRAME — majesticons:key (Konfirmasi Password)
│  └─ 51:408 VECTOR
├─ 51:359 RECTANGLE — Rectangle 18 (tombol Daftar)
├─ 51:360 FRAME — ic:baseline-email
│  └─ 51:361 VECTOR
├─ 51:362 TEXT — Masukkan Nama Lengkap...
├─ 51:363 TEXT — Masukkan Email...
├─ 51:410 TEXT — Masukkan Password...
├─ 51:412 TEXT — Masukkan Password...
├─ 51:365 TEXT — Daftar
├─ 51:366 INSTANCE — basil:eye-closed-solid (Password)
│  ├─ I51:366;7:100 VECTOR
│  └─ I51:366;7:101 VECTOR
├─ 51:414 INSTANCE — basil:eye-closed-solid (Konfirmasi Password)
│  ├─ I51:414;7:100 VECTOR
│  └─ I51:414;7:101 VECTOR
├─ 51:397 RECTANGLE — Rectangle 106 (checkbox)
├─ 51:399 TEXT — Saya setuju dengan Syarat & Ketentuan dan Kebijakan Privasi
├─ 51:401 TEXT — Sudah punya Akun? Login disini
└─ 51:404 FRAME — material-symbols:person
   └─ 51:405 VECTOR
```

## 4. Identitas Visual dan Tipografi

### 4.1 Tipografi

Seluruh 16 node teks memakai **Poppins**. Semua teks memakai `lineHeight: AUTO`, `letterSpacing: 0%`, `textAutoResize: NONE`, dan `textTruncation: DISABLED`.

| Penggunaan | Node ID | Font | Size | Warna |
|---|---|---|---|---|
| Judul halaman | `51:349` | Poppins Bold | 50 | `#0c6b53` |
| Subjudul | `51:346` | Poppins SemiBold | 20 | `#0c6b53` |
| Label field (Nama, Email, Password, Konfirmasi Password) | `51:347`, `51:348`, `51:393`, `51:395` | Poppins Medium | 20 | `#0c6b53` |
| Placeholder input | `51:362`, `51:363`, `51:410`, `51:412` | Poppins Medium | 16 | `#647182` |
| Teks tombol Daftar | `51:365` | Poppins Medium | 25 | `#ffffff` |
| Tagline branding | `51:352` | Poppins SemiBold | 20 | `#ffffff` |
| Titik dekoratif tagline | `51:353`, `51:354` | Poppins ExtraBold | 24 | `#ffffff` |
| Teks persetujuan | `51:399` | Poppins Medium | 11 | `#182433` |
| Tautan Login | `51:401` | Poppins Medium | 15 | tidak dikembalikan |

### 4.2 Palet Warna

| Peran | Warna |
|---|---|
| Background root | `#ffffff` |
| Judul, subjudul, label | `#0c6b53` |
| Tombol Daftar | fill `#0c6b53`, teks `#ffffff` |
| Input box | fill `#ffffff`, stroke `#dce2e7` |
| Placeholder | `#647182` |
| Checkbox | fill `#ffffff`, stroke `#000000` |
| Teks persetujuan | `#182433` |
| Tagline dan titik dekoratif | `#ffffff` |
| Vector ikon (person, email, key) | `#505050` |
| Vector ikon mata (sumber komponen `7:102`) | `#505050` |
| Hidden fill frame ikon/instance | `#ffffff` (`visible: false`) |
| Tautan Login `51:401` | tidak ada fill eksplisit yang dikembalikan |

### 4.3 Radius, Border, dan Efek

- Root `51:345`: radius **0**, fill `#ffffff`, `clipsContent: true`, tanpa efek yang dikembalikan.
- Background `51:350` dan logo `51:351`: radius **0**, fill `IMAGE`, tanpa stroke.
- Input box `51:355`, `51:356`, `51:389`, `51:391`: radius **10**, fill `#ffffff`, stroke `#dce2e7` 1 px, tinggi 79 px.
- Tombol Daftar `51:359`: radius **5**, fill `#0c6b53`, tanpa stroke, 568 × 65 px.
- Checkbox `51:397`: radius **2**, fill `#ffffff`, stroke `#000000` 1 px, 23 × 21 px.
- Frame ikon `51:357`, `51:407`, `51:360`, `51:404`: radius 0, hidden fill `#ffffff`, `clipsContent: true`.
- Instance mata `51:366`, `51:414`: radius 0, hidden fill `#ffffff`, `clipsContent: false`, 41 × 41 px.
- Tidak ada `DROP_SHADOW` atau `effects` lain yang dikembalikan untuk node mana pun di frame ini.

## 5. Inventaris Komponen

### 5.1 Branding Kiri

| Node ID | Nama | Tipe | Posisi | Ukuran | Keterangan |
|---|---|---|---|---|---|
| `51:350` | image 5 | RECTANGLE | (-1099, -15) | 1819×1024 | Fill `IMAGE`; isi gambar tidak terbaca dari metadata |
| `51:351` | image 3 | RECTANGLE | (200, -24) | 323×323 | Fill `IMAGE`; logo, isi gambar tidak terbaca |
| `51:352` | Ilmu Akhlak Prestasi | TEXT | (238, 271) | 275×33 | Poppins SemiBold 20 `#ffffff`, teks berisi spasi berlebih + newline |
| `51:353` | . | TEXT | (298, 264) | 14×32 | Poppins ExtraBold 24 `#ffffff` |
| `51:354` | . | TEXT | (399, 264) | 14×32 | Poppins ExtraBold 24 `#ffffff` |

### 5.2 Header dan Field Form

| Node ID | Nama | Tipe | Posisi | Ukuran | Keterangan |
|---|---|---|---|---|---|
| `51:349` | Selamat Datang | TEXT | (790, 89) | 463×99 | Poppins Bold 50 `#0c6b53` |
| `51:346` | Subjudul | TEXT | (792, 173) | 487×64 | Poppins SemiBold 20 `#0c6b53`, 2 baris |
| `51:347` | Nama Lengkap | TEXT | (792, 292) | 164×20 | Poppins Medium 20 `#0c6b53` |
| `51:355` | Rectangle 102 | RECTANGLE | (790, 333) | 559×79 | Box Nama Lengkap, radius 10, stroke `#dce2e7` |
| `51:404` | material-symbols:person | FRAME | (800, 347) | 51×51 | Hidden fill `#ffffff`; child `51:405` |
| `51:362` | Masukkan Nama Lengkap... | TEXT | (888, 367) | 247×23 | Poppins Medium 16 `#647182` |
| `51:348` | Email | TEXT | (792, 433) | 119×22 | Poppins Medium 20 `#0c6b53` |
| `51:356` | Rectangle 103 | RECTANGLE | (790, 469) | 561×79 | Box Email, radius 10, stroke `#dce2e7` |
| `51:360` | ic:baseline-email | FRAME | (806, 486) | 48×48 | Hidden fill `#ffffff`; child `51:361` |
| `51:363` | Masukkan Email... | TEXT | (888, 497) | 200×23 | Poppins Medium 16 `#647182` |
| `51:393` | Password | TEXT | (792, 579) | 119×22 | Poppins Medium 20 `#0c6b53` |
| `51:389` | Rectangle 104 | RECTANGLE | (792, 613) | 559×79 | Box Password, radius 10, stroke `#dce2e7` |
| `51:357` | majesticons:key | FRAME | (811, 635) | 43×43 | Hidden fill `#ffffff`; child `51:358` |
| `51:410` | Masukkan Password... | TEXT | (888, 641) | 200×23 | Poppins Medium 16 `#647182` |
| `51:366` | basil:eye-closed-solid | INSTANCE | (1287, 635) | 41×41 | Toggle Password, 2 vector anak |
| `51:395` | Konfirmasi Password | TEXT | (800, 706) | 231×22 | Poppins Medium 20 `#0c6b53` |
| `51:391` | Rectangle 105 | RECTANGLE | (792, 747) | 559×79 | Box Konfirmasi Password, radius 10, stroke `#dce2e7` |
| `51:407` | majesticons:key | FRAME | (809, 765) | 43×43 | Hidden fill `#ffffff`; child `51:408` |
| `51:412` | Masukkan Password... | TEXT | (888, 775) | 200×23 | Poppins Medium 16 `#647182`; teks sama dengan placeholder password |
| `51:414` | basil:eye-closed-solid | INSTANCE | (1287, 769) | 41×41 | Toggle Konfirmasi Password, 2 vector anak |

### 5.3 Persetujuan, Tombol, dan Footer

| Node ID | Nama | Tipe | Posisi | Ukuran | Keterangan |
|---|---|---|---|---|---|
| `51:397` | Rectangle 106 | RECTANGLE | (807, 833) | 23×21 | Checkbox, radius 2, fill `#ffffff`, stroke `#000000` 1 px |
| `51:399` | Saya setuju dengan Syarat & Ketentuan dan Kebijakan Privasi | TEXT | (836, 836) | 352×15 | Poppins Medium 11 `#182433` |
| `51:359` | Rectangle 18 | RECTANGLE | (792, 882) | 568×65 | Tombol Daftar, radius 5, fill `#0c6b53` |
| `51:365` | Daftar | TEXT | (1041, 897) | 98×36 | Poppins Medium 25 `#ffffff` |
| `51:401` | Sudah punya Akun? Login disini | TEXT | (967, 957) | 273×15 | Poppins Medium 15; fill tidak dikembalikan |

### 5.4 Node Internal dan Komponen Referensi

| Node ID | Parent | Tipe | Posisi lokal | Ukuran | Fill |
|---|---|---|---|---|---|
| `51:358` | `51:357` | VECTOR | (3.583, 3.586) | 35.833×35.831 | `#505050` |
| `51:408` | `51:407` | VECTOR | (3.583, 3.586) | 35.833×35.831 | `#505050` |
| `51:361` | `51:360` | VECTOR | (4, 8) | 40×32 | `#505050` |
| `51:405` | `51:404` | VECTOR | (8.5, 8.5) | 34×34 | `#505050` |
| `I51:366;7:100` | `51:366` | VECTOR | (5.520, 5.584) | 31.209×29.896 | Terkonfirmasi pada master `7:100` `#505050` |
| `I51:366;7:101` | `51:366` | VECTOR | (4.271, 9.396) | 21.222×17.788 | Terkonfirmasi pada master `7:101` `#505050` |
| `I51:414;7:100` | `51:414` | VECTOR | (5.520, 5.584) | 31.209×29.896 | Terkonfirmasi pada master `7:100` `#505050` |
| `I51:414;7:101` | `51:414` | VECTOR | (4.271, 9.396) | 21.222×17.788 | Terkonfirmasi pada master `7:101` `#505050` |

Komponen sumber yang dirujuk (di luar frame): `basil:eye-closed-solid` **`7:102`** (`COMPONENT`, posisi page 1296, 535, 41×41) dengan dua vector `7:100` dan `7:101` ber-fill `#505050`.

## 6. Seluruh Teks

Total **16 node teks**.

| Node ID | Teks | Font | Size | Warna |
|---|---|---|---|---|
| `51:349` | `Selamat Datang` | Poppins Bold | 50 | `#0c6b53` |
| `51:346` | `Silahkan Daftar unuk mengakses \nSistem Informasi Akademik TQA Darussalam` | Poppins SemiBold | 20 | `#0c6b53` |
| `51:347` | `Nama Lengkap` | Poppins Medium | 20 | `#0c6b53` |
| `51:348` | `Email` | Poppins Medium | 20 | `#0c6b53` |
| `51:393` | `Password` | Poppins Medium | 20 | `#0c6b53` |
| `51:395` | `Konfirmasi Password` | Poppins Medium | 20 | `#0c6b53` |
| `51:362` | `Masukkan Nama Lengkap...` | Poppins Medium | 16 | `#647182` |
| `51:363` | `Masukkan Email...` | Poppins Medium | 16 | `#647182` |
| `51:410` | `Masukkan Password...` | Poppins Medium | 16 | `#647182` |
| `51:412` | `Masukkan Password...` | Poppins Medium | 16 | `#647182` |
| `51:365` | `Daftar` | Poppins Medium | 25 | `#ffffff` |
| `51:399` | `Saya setuju dengan Syarat & Ketentuan dan Kebijakan Privasi` | Poppins Medium | 11 | `#182433` |
| `51:401` | `Sudah punya Akun? Login disini` | Poppins Medium | 15 | tidak dikembalikan |
| `51:352` | `Ilmu       Akhlak       Prestasi\n` | Poppins SemiBold | 20 | `#ffffff` |
| `51:353` | `.` | Poppins ExtraBold | 24 | `#ffffff` |
| `51:354` | `.` | Poppins ExtraBold | 24 | `#ffffff` |

Catatan teks:
- `51:346`: ada spasi sebelum newline setelah kata `mengakses`; kata `unuk` salah ketik dari `untuk`; `Silahkan` adalah varian tidak baku dari `Silakan`.
- `51:352`: memakai 7 spasi antara `Ilmu`–`Akhlak` dan antara `Akhlak`–`Prestasi`, serta newline di akhir teks.
- `51:410` dan `51:412`: teks placeholder identik, termasuk untuk field Konfirmasi Password.
- `51:401`: `disini` seharusnya ditulis terpisah `di sini`; node tidak mengembalikan fill eksplisit.

## 7. Ukuran dan Posisi Elemen Penting

Koordinat relatif terhadap root frame `Desktop - 6` (`51:345`).

### 7.1 Branding Kiri

| Node ID | Elemen | Posisi | Ukuran | Catatan batas |
|---|---|---|---|---|
| `51:350` | image 5 | (-1099, -15) | 1819×1024 | X berakhir 720, Y berakhir 1009; keluar frame atas 15 px dan menyisakan 15 px bawah pada area kiri |
| `51:351` | image 3 | (200, -24) | 323×323 | Berakhir di (523, 299); terpotong 24 px di tepi atas frame |
| `51:352` | Tagline | (238, 271) | 275×33 | Berakhir di (513, 304); bertumpuk dengan area logo sampai y=299 |
| `51:353` | Titik 1 | (298, 264) | 14×32 | Berada di dalam rentang horizontal tagline; y 264–296 |
| `51:354` | Titik 2 | (399, 264) | 14×32 | Berada di dalam rentang horizontal tagline; y 264–296 |

### 7.2 Form Kanan

| Node ID | Elemen | Posisi | Ukuran | Batas / offset |
|---|---|---|---|---|
| `51:346` | Subjudul | (792, 173) | 487×64 | X 792–1279, Y 173–237 |
| `51:349` | Judul | (790, 89) | 463×99 | X 790–1253, Y 89–188; overlap dengan subjudul 15 px |
| `51:347` | Label Nama Lengkap | (792, 292) | 164×20 | Y 292–312 |
| `51:355` | Box Nama Lengkap | (790, 333) | 559×79 | X 790–1349, Y 333–412 |
| `51:404` | Ikon person | (800, 347) | 51×51 | Inset kiri 10 px dari box, top 14 px; pusat y sama dengan box |
| `51:362` | Placeholder Nama | (888, 367) | 247×23 | Pusat y 378.5 vs pusat box 372.5 (+6 px) |
| `51:348` | Label Email | (792, 433) | 119×22 | Y 433–455 |
| `51:356` | Box Email | (790, 469) | 561×79 | X 790–1351, Y 469–548 |
| `51:360` | Ikon email | (806, 486) | 48×48 | Inset kiri 16 px, top 17 px; pusat y 510 vs box 508.5 (+1.5 px) |
| `51:363` | Placeholder Email | (888, 497) | 200×23 | Pusat y 508.5, sejajar pusat box |
| `51:393` | Label Password | (792, 579) | 119×22 | Y 579–601 |
| `51:389` | Box Password | (792, 613) | 559×79 | X 792–1351, Y 613–692 |
| `51:357` | Ikon key Password | (811, 635) | 43×43 | Inset kiri 19 px, top 22 px; pusat y 656.5 vs box 652.5 (+4 px) |
| `51:410` | Placeholder Password | (888, 641) | 200×23 | Pusat y 652.5, sejajar pusat box |
| `51:366` | Toggle mata Password | (1287, 635) | 41×41 | Inset kanan 23 px dari box; pusat y 655.5 vs box 652.5 (+3 px) |
| `51:395` | Label Konfirmasi Password | (800, 706) | 231×22 | Y 706–728; x 8 px lebih kanan dari label lain |
| `51:391` | Box Konfirmasi Password | (792, 747) | 559×79 | X 792–1351, Y 747–826 |
| `51:407` | Ikon key Konfirmasi | (809, 765) | 43×43 | Inset kiri 17 px, top 18 px; pusat y 786.5 sejajar box |
| `51:412` | Placeholder Konfirmasi | (888, 775) | 200×23 | Pusat y 786.5, sejajar pusat box |
| `51:414` | Toggle mata Konfirmasi | (1287, 769) | 41×41 | Inset kanan 23 px; pusat y 789.5 vs box 786.5 (+3 px) |

### 7.3 Persetujuan, Tombol, dan Footer

| Node ID | Elemen | Posisi | Ukuran | Batas / offset |
|---|---|---|---|---|
| `51:397` | Checkbox | (807, 833) | 23×21 | X 807–830, Y 833–854; pusat (818.5, 843.5) |
| `51:399` | Teks persetujuan | (836, 836) | 352×15 | X 836–1188, Y 836–851; pusat y 843.5; jarak dari checkbox 6 px |
| `51:359` | Tombol Daftar | (792, 882) | 568×65 | X 792–1360, Y 882–947; lebih lebar 9–11 px dari input |
| `51:365` | Teks Daftar | (1041, 897) | 98×36 | Pusat (1090, 915) vs pusat tombol (1076, 914.5); offset x +14 px |
| `51:401` | Tautan Login | (967, 957) | 273×15 | X 967–1240, Y 957–972; pusat x 1103.5 |

### 7.4 Ringkasan Jarak dan Offset

- Jarak label ke box input: **21 px / 14 px / 12 px / 19 px** (tidak seragam).
- Jarak antar box input: box 1→2 **57 px**, box 2→3 **65 px**, box 3→4 **55 px**.
- Box 4 berakhir y=826; checkbox mulai y=833 → jarak **7 px**.
- Checkbox berakhir y=854; tombol mulai y=882 → jarak **28 px**.
- Tombol berakhir y=947; tautan footer mulai y=957 → jarak **10 px**.
- Tepi kanan input: `1349` (box Nama) vs `1351` (box Email, Password, Konfirmasi Password).
- Tepi kanan tombol: `1360`; lebih lebar 9–11 px dari input.
- Pusat horizontal input: x = `1069.5`, `1070.5`, `1071.5`, `1071.5`; pusat tombol x = `1076`; pusat footer x = `1103.5`.
- Pusat horizontal logo: x = `361.5`; pusat horizontal tagline: x = `375.5` (selisih +14 px).

## 8. Hubungan dan Alignment Antarkomponen

- **Struktur datar**: seluruh elemen utama adalah child langsung root; tidak ada container per section, sehingga posisi bergantung pada koordinat absolut masing-masing node.
- **Judul vs subjudul**:
  - Judul `51:349`: x 790–1253, y 89–188.
  - Subjudul `51:346`: x 792–1279, y 173–237.
  - Text box keduanya **overlap vertikal 15 px**. Perlu verifikasi visual apakah glyph sebenarnya bertabrakan atau hanya box yang overlap.
  - Sisi kiri berbeda 2 px (790 vs 792); pusat horizontal berbeda 14 px karena lebar box berbeda (463 vs 487).
- **Label vs input box**:
  - Tiga label dimulai x=792; label `Konfirmasi Password` dimulai x=800 (+8 px).
  - Box Nama dan Email dimulai x=790, sedangkan label keduanya x=792 (label 2 px lebih kanan).
  - Box Password dan Konfirmasi dimulai x=792, sejajar dengan label Password; label Konfirmasi tetap 8 px lebih kanan.
  - Lebar box: 559, 561, 559, 559 → box Email 2 px lebih lebar.
- **Ikon dalam input**:
  - Ukuran frame ikon: 51×51 (person), 48×48 (email), 43×43 (key), 43×43 (key).
  - Inset kiri: 10, 16, 19, 17 px.
  - Offset atas dari box: 14, 17, 22, 18 px.
  - Offset pusat vertikal ikon terhadap pusat box: 0, +1.5, +4, 0 px.
  - Semua vector ikon ber-fill `#505050`, bukan `#0c6b53` atau `#465362`.
  - Toggle mata berada di x=1287, inset kanan 23 px; pusat vertikalnya +3 px di bawah pusat box pada kedua field password.
- **Placeholder**:
  - Semua placeholder dimulai x=888.
  - Offset atas dari box: +34 px (Nama) vs +28 px (Email, Password, Konfirmasi).
  - Placeholder Nama berada +6 px lebih rendah relatif terhadap pusat box; tiga placeholder lain sejajar pusat vertikal box.
  - Lebar text box: 247 px (Nama) vs 200 px (lainnya).
- **Checkbox dan teks persetujuan**:
  - Checkbox 23×21 (tidak persegi), pusat (818.5, 843.5); teks 352×15 dimulai x=836, pusat y 843.5 — sejajar vertikal.
  - Teks persetujuan adalah satu node `TEXT` tanpa pemisahan style/link untuk “Syarat & Ketentuan” dan “Kebijakan Privasi”.
- **Tombol Daftar**:
  - Posisi x=792, lebar 568; lebih lebar 9 px dari input 559 px dan 11 px dari input 561 px.
  - Radius tombol 5 px, berbeda dari radius input 10 px.
  - Pusat text box `Daftar` 14 px lebih kanan dari pusat tombol; properti alignment teks tidak dikembalikan sehingga perlu verifikasi visual.
- **Footer tautan**:
  - Berada 10 px di bawah tombol.
  - Pusat horizontal `1103.5`, yaitu +27.5 px dari pusat tombol (`1076`) dan +32–34 px dari pusat input (`1069.5–1071.5`).
  - Fill teks tidak dikembalikan.
- **Branding kiri**:
  - Background `51:350` menutup x -1099..720 dan y -15..1009; area frame x 0..720, y 1009..1024 (15 px bawah) tidak tertutup image.
  - Logo `51:351` menutup x 200..523, y -24..299; 24 px terpotong di atas frame.
  - Tagline `51:352` x 238..513, y 271..304 beririsan dengan area logo y 271..299 (28 px).
  - Dua titik `51:353` dan `51:354` berada di x 298–312 dan 399–413, y 264–296, yaitu di dalam rentang horizontal tagline dan beririsan vertikal dengan tagline (y 271–296).
- **Root clipping**:
  - Root `51:345` memiliki `clipsContent: true`, sehingga bagian negatif dari `image 5` dan `image 3` terpotong di tepi frame.

## 9. Temuan Masalah dan Ketidakkonsistenan

### 9.1 Temuan Terkonfirmasi dari Metadata

1. **Typo dan copy subjudul**: `51:346` berisi `"Silahkan Daftar unuk mengakses \nSistem Informasi Akademik TQA Darussalam"`. Kata **`unuk`** salah ketik dari **`untuk`**; **`Silahkan`** tidak baku (baku: **`Silakan`**). Terdapat pula spasi sebelum newline setelah `mengakses`.
2. **Placeholder Konfirmasi Password tidak berbeda**: `51:412` berisi `"Masukkan Password..."`, sama persis dengan placeholder field Password `51:410`. Tidak ada penanda “konfirmasi”/“ulangi” pada placeholder.
3. **Copy tautan Login**: `51:401` berisi `"Sudah punya Akun? Login disini"`; `disini` seharusnya `di sini`. Node juga tidak mengembalikan fill eksplisit.
4. **Tagline branding tidak rapi**: `51:352` berisi 7 spasi berlebih di antara kata dan newline di akhir; dua titik dekoratif `51:353` dan `51:354` merupakan node `TEXT` terpisah yang beririsan dengan text box tagline.
5. **Text box judul dan subjudul overlap 15 px**: `51:349` y 89–188 dan `51:346` y 173–237; sisi kiri berbeda 2 px (790 vs 792). Dampak visual perlu verifikasi.
6. **Input box tidak seragam**: `51:355` x=790 lebar 559; `51:356` x=790 lebar 561; `51:389` dan `51:391` x=792 lebar 559. Tepi kanan menjadi 1349 vs 1351 (selisih 2 px).
7. **Penempatan label tidak konsisten**: label `51:395` (“Konfirmasi Password”) x=800, sedangkan tiga label lain x=792 (+8 px). Label Nama (`51:347`) dan Email (`51:348`) juga 2 px lebih kanan dari box masing-masing.
8. **Ritme vertikal form tidak seragam**:
   - Jarak box ke box: 57, 65, 55 px.
   - Jarak label ke box: 21, 14, 12, 19 px.
   - Placeholder Nama berada +6 px lebih rendah relatif terhadap pusat box dibanding tiga placeholder lain.
9. **Ukuran dan posisi ikon input bervariasi**:
   - Ukuran: 51×51, 48×48, 43×43, 43×43.
   - Inset kiri: 10, 16, 19, 17 px.
   - Offset vertikal pusat: 0, +1.5, +4, 0 px.
   - Ikon mata selalu +3 px di bawah pusat box.
10. **Tombol Daftar tidak selaras dengan input**: lebar tombol 568 px (x 792–1360) vs input 559/561 px (tepi kanan 1349/1351); radius tombol 5 px vs radius input 10 px. Text box `Daftar` (`51:365`) berpusat 14 px lebih kanan dari pusat tombol (perlu verifikasi alignment glyph).
11. **Checkbox tidak konsisten dengan kontrol lain**: `51:397` berukuran 23×21 (tidak persegi), radius 2, stroke `#000000`, sedangkan input radius 10 dan stroke `#dce2e7`. Teks persetujuan `51:399` memakai font size 11 dan satu node tanpa pemisahan warna/link untuk “Syarat & Ketentuan” dan “Kebijakan Privasi”.
12. **Tautan footer tidak memiliki fill eksplisit**: `51:401` hanya mengembalikan geometri dan tipografi; warna teks tidak dapat dipastikan dari metadata. Posisi horizontalnya juga tidak segaris pusat dengan tombol atau input.
13. **Background image berpotensi menyisakan area kosong**: `51:350` berada di y=-15 dengan tinggi 1024, sehingga berakhir di y=1009; area frame x 0–720, y 1009–1024 (15 px) tidak tertutup image tersebut (root tetap putih).
14. **Logo terpotong dan beririsan dengan tagline**: `51:351` dimulai y=-24 (terpotong 24 px oleh root) dan berakhir y=299; text box tagline `51:352` mulai y=271, sehingga beririsan 28 px secara bounds.
15. **Struktur layer datar tanpa container/auto-layout**: 30 child langsung di root, 0 `GROUP`, tidak ada wrapper per field/section; hal ini memudahkan drift posisi dan menyulitkan pemeliharaan/responsivitas.
16. **Hidden fill pada elemen ikon**: 4 frame ikon dan 2 instance memiliki fill `#ffffff` dengan `visible: false`. Ini bukan node tersembunyi, tetapi perlu dipahami sebagai bawaan struktur ikon.

### 9.2 Potensi Masalah Visual yang Belum Diverifikasi

1. **Tabrakan glyph judul–subjudul**: text box overlap 15 px (`51:349` vs `51:346`); perlu screenshot untuk memastikan apakah glyph benar-benar bertumpuk atau hanya box-nya.
2. **Tampilan tagline dan titik dekoratif**: 7 spasi berlebih, newline di akhir, serta dua node `.` terpisah (`51:353`, `51:354`) berpotensi membuat posisi titik tidak rapi atau tidak sejajar dengan teks.
3. **Overlap logo–tagline–titik**: area logo `51:351` beririsan dengan tagline `51:352` dan titik `51:353`/`51:354`; karena isi gambar logo tidak terbaca, belum dapat dipastikan apakah visualnya disengaja.
4. **Clipping logo dan background**: logo terpotong 24 px di atas; background `image 5` terpotong 15 px di atas dan menyisakan 15 px di bawah area kiri. Perlu cek render/export.
5. **Warna tautan Login**: `51:401` tanpa fill eksplisit; warna aktual dan keterbandingannya dengan latar putih belum terverifikasi.
6. **Alignment teks aktual**: properti `textAlignHorizontal`/`textAlignVertical` tidak dikembalikan; offset pusat text box `Daftar` (+14 px), judul/subjudul, dan footer belum membuktikan posisi glyph sebenarnya.
7. **Keterbacaan dan aksesibilitas checkbox**: teks persetujuan 11 px dalam box tinggi 15 px, checkbox 23×21 px, stroke hitam default-like, dan tidak ada layer centang/state checked pada frame; perlu verifikasi tampilan dan kebutuhan aksesibilitas.
8. **Konsistensi visual ikon**: seluruh ikon memakai `#505050`, bukan warna tema `#0c6b53`/`#465362`; ukuran dan insetnya bervariasi. Mungkin mengikuti pola halaman Login, tetapi perlu keputusan desain.
9. **State interaksi tidak tersedia di layer**: belum terlihat state fokus input, error validasi, password terisi/tersembunyi, checkbox tercentang, tombol disabled/loading, atau status setelah submit.
10. **Toggle mata pada field kosong**: kedua field password menampilkan ikon `basil:eye-closed-solid`; belum ada informasi apakah ikon berubah saat password terisi atau diklik.
11. **Overflow teks input**: text box placeholder berukuran tetap (`textAutoResize: NONE`); teks input pengguna yang lebih panjang dari placeholder belum dapat diuji dari metadata.
12. **Konsistensi copy akhir**: apakah “Silahkan” vs “Silakan”, “Login disini”, dan “Masukkan Password...” untuk konfirmasi adalah konten final atau placeholder desain.

## 10. Informasi yang Belum Dapat Diverifikasi

- **Render visual sebenarnya** belum diperiksa melalui screenshot/export: tabrakan glyph, overlap logo/tagline, clipping background/logo, posisi titik dekoratif, tampilan checkbox, alignment tombol, dan warna tautan Login.
- **Isi gambar** `51:350` (`image 5`) dan `51:351` (`image 3`) tidak dapat dibaca dari metadata; hanya mengembalikan `fills: [{type: "IMAGE", visible: true, opacity: 1}]` tanpa hash/preview.
- **Properti alignment teks** (`textAlignHorizontal`, `textAlignVertical`) tidak dikembalikan untuk node teks; analisis alignment di bagian 8 berbasis bounds text box.
- **Fill `51:401`** tidak dikembalikan, sehingga warna teks tautan Login belum dapat dipastikan.
- **Interaksi/prototype** tidak terlihat pada data layer: pengisian form, submit Daftar, toggle password, checkbox, tautan Syarat & Ketentuan/Kebijakan Privasi, dan tautan Login.
- **State validasi/error/loading/disabled** tidak ditemukan pada frame ini.
- **Binding variabel/style, komponen reusable di dalam frame, komentar/anotasi, constraint, dan auto-layout** belum diperiksa mendalam; tidak ada `reactions`/`boundVariables` yang dikembalikan pada node yang dicek.
- **Pengukuran glyph dan font fallback** tidak dapat dipastikan dari metadata; ukuran text box belum tentu sama dengan lebar glyph aktual.
- **Catatan tool**:
  - Ping FigCraft berhasil (`connected: true`, latency 4 ms; pengecekan ulang 3 ms) pada channel `design-1`.
  - Pembacaan `get_batch` untuk 8 node internal sempat timeout 25 detik (`HANDLER_ERROR`).
  - Pembacaan langsung vector turunan instance (`I51:366;7:100`, `I51:366;7:101`, `I51:414;7:100`, `I51:414;7:101`) gagal dengan pesan plugin tidak dapat terhubung ke Figma setelah 10 detik.
  - Data vector instance dikonfirmasi melalui komponen sumber `7:102` (`7:100`, `7:101`) yang memiliki geometri dan fill `#505050` sesuai; seluruh node lain berhasil dibaca.

## 11. Status Audit

- **Koneksi**: FigCraft terhubung pada channel **`design-1`**, ping berhasil (`connected: true`), file **TQA Darussalam (Copy)**, page **Page 1**.
- **Jumlah node diperiksa**: **39 node unik** — 1 root + 30 child langsung + 8 node internal.
  - Distribusi: 5 `FRAME` (termasuk root), 16 `TEXT`, 8 `RECTANGLE`, 2 `INSTANCE`, 8 `VECTOR`.
  - Tidak ada `GROUP`, `COMPONENT`, atau node dengan `visible: false` di dalam pohon frame.
  - Terdapat 6 node dengan hidden fill `#ffffff`.
- **Sudah diverifikasi**:
  - Identitas root, posisi, ukuran, fill, radius, clipsContent, dan jumlah child.
  - Seluruh 30 child langsung beserta tipe, nama layer, posisi, ukuran, style, teks, dan visibilitas.
  - Seluruh 8 node vector internal dan relasi parent-child hingga kedalaman 2.
  - Tipografi seluruh 16 node teks (font family, style, size, warna, lineHeight, letterSpacing, textAutoResize).
  - Palet warna, radius, border, stroke, dan ketiadaan efek/shadow dari metadata.
  - Perhitungan bounds, overlap, jarak, dan offset antar elemen.
  - Komponen sumber `7:102` untuk memverifikasi fill vector turunan instance.
- **Belum diverifikasi**:
  - Render visual, clipping/overflow aktual, tabrakan glyph, overlap visual, isi gambar, alignment glyph, warna tautan Login, interaksi/prototype, state validasi, binding variabel/style, dan komentar/anotasi.
- **Perubahan**: tidak ada perubahan pada desain Figma maupun file aplikasi Laravel, Blade, CSS, JavaScript, atau database.
- **Status dokumentasi**: **tersimpan** di `docs/audit-figma/desktop-6.md`; `point.md` diperbarui. Audit selesai **6 dari 32 frame**. Frame berikutnya: **Desktop - 7** (`54:995`).
