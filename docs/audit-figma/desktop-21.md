# Audit Desain Figma — Halaman Kelas dan Jadwal Mengajar Guru (`Desktop - 21`)

> Audit dilakukan **read-only** menggunakan FigCraft pada channel **`design-1`**.
> File: **TQA Darussalam (Copy)** · Page: **Page 1** · Frame: **Desktop - 21** (`111:369`) · Tanggal audit: 2026-12-21 (Tahap 1–3) s.d. 2026-12-22 (Tahap 4).
> Tidak ada perubahan pada desain Figma, source code aplikasi, database, maupun Git.
> Pembacaan menggunakan `ping`, `get_channel`, dan `nodes(method: "get")`; laporan disusun dari metadata FigCraft. `get_current_page` tidak dipakai karena respons melebihi batas ukuran. Screenshot/render visual belum diperiksa.
> Pemetaan bagian laporan: **A** = §1–2, **B** = §3, **C** = §4–5, **D** = §5, **E** = §6, **F** = §7, **G** = §8, **H** = §9.1, **I** = §10, **J** = §9.2.
> Konvensi koordinat: **root-local** (0..1440 × 0..1024) memakai nilai `x`/`y` FigCraft apa adanya; anak GROUP **tidak** menambah offset. Rujukan halaman: `Desktop - 21` adalah halaman peran **Guru** dengan lima menu sidebar (menu aktif **Jadwal Mengajar**), layar penuh yang berdiri sendiri — bukan modal/state overlay. Pasangan kembar yang tercatat tetap hanya **Desktop - 16 & Desktop - 17**.

## 0. Langkah 0 — Rekonsiliasi Daftar Frame Page 1

Koneksi FigCraft channel **`design-1`** aktif (`connected: true`, latensi **56 ms** pada ping Langkah 0; **46 ms** pada ping pemulihan setelah satu panggilan gagal "Bridge not connected"). Dokumen **TQA Darussalam (Copy)**, `Page 1` memiliki **32 frame top-level** bernama `Desktop - *`; seluruhnya berukuran **1440 × 1024**. Daftar frame di bawah mengacu pada `point.md` (Daftar 32 Frame Page 1) karena enumerasi ulang `get_current_page` di sesi ini gagal: respons **430 KB** melebihi batas **49 KB**.

| No | Nama Frame | Node ID | Ukuran | Status sebelum/setelah audit Desktop - 21 |
|---:|---|---|---|---|
| 1 | Desktop - 1 | `3:2` | 1440×1024 | Sudah diaudit |
| 2 | Desktop - 2 | `13:110` | 1440×1024 | Sudah diaudit |
| 3 | Desktop - 3 | `15:278` | 1440×1024 | Sudah diaudit |
| 4 | Desktop - 4 | `22:10` | 1440×1024 | Sudah diaudit |
| 5 | Desktop - 5 | `51:78` | 1440×1024 | Sudah diaudit |
| 6 | Desktop - 6 | `51:345` | 1440×1024 | Sudah diaudit |
| 7 | Desktop - 7 | `54:995` | 1440×1024 | Sudah diaudit |
| 8 | Desktop - 9 | `55:1310` | 1440×1024 | Sudah diaudit |
| 9 | Desktop - 10 | `56:1460` | 1440×1024 | Sudah diaudit |
| 10 | Desktop - 11 | `71:1606` | 1440×1024 | Sudah diaudit |
| 11 | Desktop - 13 | `80:2062` | 1440×1024 | Sudah diaudit |
| 12 | Desktop - 14 | `87:2407` | 1440×1024 | Sudah diaudit |
| 13 | Desktop - 15 | `87:2551` | 1440×1024 | Sudah diaudit |
| 14 | Desktop - 16 | `88:2801` | 1440×1024 | Sudah diaudit |
| 15 | Desktop - 17 | `95:140` | 1440×1024 | Sudah diaudit |
| 16 | Desktop - 18 | `96:512` | 1440×1024 | Sudah diaudit |
| 17 | Desktop - 19 | `107:71` | 1440×1024 | Sudah diaudit |
| 18 | Desktop - 21 | `111:369` | 1440×1024 | Diaudit di dokumen ini |
| 19 | Desktop - 22 | `118:246` | 1440×1024 | Belum diaudit |
| 20 | Desktop - 23 | `119:686` | 1440×1024 | Belum diaudit |
| 21 | Desktop - 24 | `123:88` | 1440×1024 | Belum diaudit |
| 22 | Desktop - 25 | `125:447` | 1440×1024 | Belum diaudit |
| 23 | Desktop - 27 | `127:853` | 1440×1024 | Belum diaudit |
| 24 | Desktop - 28 | `132:115` | 1440×1024 | Belum diaudit |
| 25 | Desktop - 29 | `132:242` | 1440×1024 | Belum diaudit |
| 26 | Desktop - 30 | `137:714` | 1440×1024 | Belum diaudit |
| 27 | Desktop - 31 | `139:1055` | 1440×1024 | Belum diaudit |
| 28 | Desktop - 32 | `139:1297` | 1440×1024 | Belum diaudit |
| 29 | Desktop - 33 | `143:1259` | 1440×1024 | Belum diaudit |
| 30 | Desktop - 34 | `329:286` | 1440×1024 | Belum diaudit |
| 31 | Desktop - 35 | `329:441` | 1440×1024 | Belum diaudit |
| 32 | Desktop - 36 | `359:134` | 1440×1024 | Belum diaudit |

**Rekap Langkah 0:**
- Total frame top-level di Page 1: **32**, semuanya `1440×1024`.
- Sudah diaudit sebelum dokumen ini: **17**.
- Setelah audit Desktop - 21: progres **18 dari 32 frame**.
- Frame berikutnya sesuai urutan Page 1: **Desktop - 22 (`118:246`)**.
- **Desktop - 8, Desktop - 12, Desktop - 20, dan Desktop - 26 tidak ditemukan** di Page 1.

## 1. Identitas Frame dan Status Koneksi FigCraft (A)

| Pemeriksaan | Hasil |
|---|---|
| Channel | `design-1` (`connected: true`) |
| Koneksi | Ping FigCraft `connected: true`, latensi **56 ms** (Langkah 0) / **46 ms** (pemulihan) |
| Dokumen | `TQA Darussalam (Copy)` |
| Page | `Page 1` |
| Node root | `111:369`, nama `Desktop - 21`, tipe `FRAME` |
| Posisi root di page | `x=3501`, `y=4615` |
| Ukuran root | `1440 × 1024 px` |
| Fill root | `#f9fafc`, visible, opacity 1 |
| Corner radius root | `0` |
| `clipsContent` root | `true` |
| Effects root | Tidak ada |
| `visible: false` | **0 node** |
| Hidden fill | **34 node** (`#ffffff`, `visible:false` pada 32 FRAME + 2 INSTANCE) |
| Jumlah child langsung | **14 node** (5 `TEXT` + 9 non-teks) |
| Total node unik | **125 node** = 1 root + 14 child langsung + **110 internal** |
| Kedalaman maksimum | Level **4** di bawah root |
| Distribusi kedalaman | depth 0 = 1; depth 1 = 14; depth 2 = 59; depth 3 = 37; depth 4 = 14 |
| Node gagal diperoleh | **0 node** — seluruh 125 node berhasil dibaca |

Distribusi tipe seluruh 125 node:

| Tipe | Total | Root | Langsung root | Internal |
|---|---:|---:|---:|---:|
| `FRAME` | 33 | 1 | 4 | 28 |
| `TEXT` | 21 | 0 | 5 | 16 |
| `VECTOR` | 52 | 0 | 0 | 52 |
| `INSTANCE` | 2 | 0 | 1 | 1 |
| `GROUP` | 6 | 0 | 2 | 4 |
| `RECTANGLE` | 11 | 0 | 2 | 9 |
| **Total** | **125** | **1** | **14** | **110** |

- **0 node** `visible:false`; seluruh node visible true.
- **34 hidden fill** `#ffffff` (`visible:false` pada fill): 32 FRAME + 2 INSTANCE. ID lengkap: `111:407`, `111:409`, `111:410`, `111:415`, `143:1502`, `111:422`, `111:428`, `140:1460`, `111:430`, `111:432`, `140:1463`, `140:1466`, `118:90`, `118:92`, `111:434`, `116:82`, `118:85`, `118:108`, `116:85`, `118:80`, `118:103`, `118:502`, `118:511`, `118:518`, `118:508`, `118:525`, `118:528`, `143:924`, `143:925`, `143:929`, `143:938`, `143:947`, `143:949`, `143:952`.
- Tidak ada `layoutMode`, `constraints`, `reactions`, `boundVariables`, atau referensi style yang dikembalikan untuk node mana pun.

## 2. Fungsi dan Isi Halaman (A)

`Desktop - 21` adalah halaman **Kelas dan Jadwal Mengajar** untuk peran **Guru**. Ini frame top-level penuh `1440×1024` dengan sidebar, topbar, banner judul, kotak pencarian, dan tiga kartu jadwal kelas. Berdasarkan data:

- **Peran pengguna**: Guru — akun `Guru` / `wellyzahra@gmail.com` muncul di topbar (`111:406`) dan sidebar (`143:928`). Tidak ada teks "Admin" di frame ini.
- **Lima menu sidebar** (empat menu navigasi + Logout): `Dashboard` (`143:937`), `Jadwal Mengajar` (`143:943`), `Absensi Guru` (`143:944`), `Kelola Nilai` (`143:945`), `Logout` (`143:946`). Menu aktif: **Jadwal Mengajar**, ditandai highlight `143:933` `#2dd4c0` (345×71 di `(-8,421)`) yang bbox-nya mencakup label `143:943` (lihat §7).
- **Identitas halaman**: brand `TQA Darussalam` (`143:927`), judul `Kelas dan Jadwal Mengajar` (`111:375`), banner `Jadwal Mengajar` / `Kelola Jadwal  mengajar anda di TQA Darussalam....` (`111:419`), tanggal topbar `Kamis, 15 Oktober  2026` (`111:405`).
- **Pencarian**: kotak `Cari Kelas...` (`111:420` box 963×57, `111:421` placeholder, `111:422` ikon kaca pembesar 41×41).
- **Tiga kartu jadwal** (`111:424`, `111:425`, `118:88`; masing-masing 963×130, radius 30) berisi:
  - Kartu 1: `MUTAWASSIT A` / `Senin, 6 Okt 2026` / `Tafsir` / `R1 (Dalam Masjid)` (`111:426`), jam `14.00 - 15.00` (`111:470`), status `Sedang Berlangsung` (`118:586`).
  - Kartu 2: `MUTAWASSIT B` / `Selasa, 6 Okt 2026` / `Tafsir` / `R1 (Dalam Masjid)` (`111:427`), jam `14.00 - 15.00` (`118:83`), status `Selesai` (`111:457`).
  - Kartu 3: `MUBTAD’I` / `Rabu, 6 Okt 2026` / `Tafsir` / `R1 (Dalam Masjid)` (`118:95`), jam `14.00 - 15.00` (`118:106`), status `Belum Dimulai` (`118:101`).
- **Tanpa modal, dropdown terbuka, empty/error/loading state, pagination, atau footer.** State UI statis default.
- **Bukan modal/state overlay**: seluruh 125 node telah dienumerasi dan tidak ada scrim/backdrop atau container dialog; struktur memuat sidebar dan topbar persisten layaknya halaman penuh.

## 3. Struktur Layout dan Hierarki Node (B)

### 3.1 Fakta struktur

- Root `111:369` memiliki **14 child langsung**: 1 GROUP sidebar (`143:922`), 5 elemen topbar (`111:405`, `111:406`, `111:407`, `111:409`, `111:410`), 1 teks judul (`111:375`), 1 RECTANGLE pembatas (`142:2240`), 2 elemen banner (`111:415` ikon + `111:419` teks), 3 elemen pencarian (`111:420` box, `111:422` ikon, `111:421` placeholder), dan 1 GROUP kartu (`140:1472`).
- **Tidak ada wrapper halaman**; struktur datar dan posisi diatur manual. Container utama adalah `Group 25` (`143:922`) dan `Group 18` (`140:1472`).
- **21 node `TEXT`**: 5 child langsung root + 16 internal.
- **`Group 25` (`143:922`)**: GROUP, root-local `(-21,0)`, 380×1110; total **32 node termasuk dirinya** (18 child langsung + 13 descendant). Direct child: 3 RECTANGLE, 6 FRAME, 7 TEXT, 1 INSTANCE, 1 VECTOR.
- **`Group 18` (`140:1472`)**: GROUP, root-local `(416,385)`, 963×406; total **70 node termasuk dirinya** (34 child langsung + 35 descendant). Direct child: 19 FRAME, 6 RECTANGLE, 9 TEXT.
- **2 INSTANCE**: `111:409` (ikon user topbar, 49×48, 2 child) dan `143:924` (ikon user sidebar, 61×55, 2 child), keduanya `qlementine-icons:user-16`.
- **6 GROUP**: `111:411` (26.67×33.33 di dalam bell `111:410`), `140:1472` (`Group 18`, 963×406), `118:503`/`118:512`/`118:519` (13.49×14.76 di dalam tiga ikon kalender), `143:922` (`Group 25`, 380×1110).
- **41 node yang memiliki child** (dari 125 node).
- **34 hidden fill** `#ffffff` (32 FRAME + 2 INSTANCE).
- **Rantai terdalam** (depth 4), contoh: `111:369 → 140:1472 → 118:502 → 118:503 → 118:504`.
- Tidak ada Auto Layout, constraints, reactions, atau boundVariables yang dikembalikan.

### 3.2 Pengelompokan konseptual node

| Kelompok | Child langsung root | Internal | Total node |
|---|---:|---:|---:|
| Root frame | 1 | 0 | 1 |
| Sidebar/nav termasuk `Group 25` | 1 | 31 | 32 |
| Topbar/header (tanggal, akun, user, bell, panah) | 5 | 6 | 11 |
| Judul halaman | 1 | 0 | 1 |
| Banner (ikon 99×99 + teks) | 2 | 3 | 5 |
| Pencarian (box, ikon, placeholder) | 3 | 1 | 4 |
| Divider | 1 | 0 | 1 |
| Kartu (`Group 18` + turunan) | 1 | 69 | 70 |
| **Total** | **14** | **110** | **125** |

### 3.3 Pohon hierarki ringkas

```text
Desktop - 21 (111:369, FRAME 1440×1024, clipsContent:true, 14 child langsung)
├─ Group 25 (143:922, GROUP 380×1110 at -21,0; 18 child + 13 descendant):
│  143:923 RECT bg sidebar; 143:933 RECT highlight; 143:925 FRAME logo (→143:926 VECTOR);
│  143:931 RECT image; 143:924 INSTANCE user (+2); 143:929 FRAME hamburger (→143:930);
│  7 TEXT brand/akun/menu; 143:938, 143:947, 143:949, 143:952 FRAME ikon; 143:955 VECTOR ikon Absensi
├─ Topbar: 111:405 TEXT tanggal; 111:406 TEXT akun; 111:409 INSTANCE user (+2);
│  111:410 FRAME bell (→111:411 GROUP →2); 111:407 FRAME panah (→111:408 VECTOR)
├─ Heading: 111:375 TEXT judul; 111:415 FRAME ikon (→111:416 VECTOR + 143:1502 FRAME →143:1503);
│  111:419 TEXT banner; 142:2240 RECT divider
├─ Search: 111:420 RECT box; 111:422 FRAME ikon (→111:423 VECTOR); 111:421 TEXT placeholder
└─ Group 18 (140:1472, GROUP 963×406; 34 child + 35 descendant):
   111:424 / 111:425 / 118:88 RECT kartu 963×130;
   111:428 FRAME lingkaran 85×85 (→111:429); 111:430 FRAME lingkaran (→111:431 + 111:432 FRAME →111:433);
   118:90 FRAME lingkaran (→118:91 + 118:92 FRAME →118:93); 111:434 FRAME ikon besar 55×55;
   111:426 / 111:427 / 118:95 TEXT kartu 286×101;
   118:502 / 118:518 / 118:511 FRAME kalender (→GROUP 4 vector);
   118:508 / 118:528 / 118:525 FRAME storage; 140:1460 / 140:1466 / 140:1463 FRAME conference;
   111:470 / 118:83 / 118:106 TEXT jam 106×15;
   111:450 / 116:88 / 118:99 RECT chip 180×30;
   118:586 / 111:457 / 118:101 TEXT status;
   116:85 / 118:80 / 118:103 FRAME titik 9×9;
   116:82 / 118:85 / 118:108 FRAME panah 23×46 (→vector)
```

## 4. Inventaris Komponen Non-Teks (104 Node) (C)

> Seluruh **21 node `TEXT`** dirinci pada §5. Bagian ini memuat **104 node non-teks** = root 1 + 9 child langsung non-teks + 94 internal. Semua koordinat root-local.

### 4.1 Sidebar/nav di dalam `Group 25` (bukan child langsung root)

| Node ID | Nama / Peran | Tipe | Posisi | Ukuran | Properti / peran |
|---|---|---|---|---|---|
| `143:923` | Rectangle 104 | RECTANGLE | `(-21,0)` | 380×1110 | background sidebar; keluar root kiri 21 / bawah 86 |
| `143:933` | Rectangle 146 | RECTANGLE | `(-8,421)` | 345×71 | fill `#2dd4c0`, highlight menu aktif |
| `143:925` | icon-park-solid:round | FRAME | `(134,142)` | 69×69 | 1 child VECTOR `143:926` |
| `143:931` | image 6 | RECTANGLE | `(120,137)` | 98×63 | fill `IMAGE` |
| `143:924` | qlementine-icons:user-16 | INSTANCE | `(28,274)` | 61×55 | 2 child VECTOR |
| `143:929` | lucide:text-align-justify | FRAME | `(21,46)` | 54×54 | 1 child `143:930` VECTOR 40.5×31.5 |
| `143:938` | boxicons:dashboard-alt-filled | FRAME | `(35,359)` | 46×46 | 4 child VECTOR |
| `143:947` | fluent:calendar-agenda-clock-16-regular | FRAME | `(34,430)` | 47×47 | 1 child VECTOR |
| `143:955` | Vector | VECTOR | `(42,505)` | 40×40 | ikon Absensi Guru (vector telanjang, tanpa frame) |
| `143:949` | carbon:report | FRAME | `(37,578)` | 45×45 | 2 child VECTOR |
| `143:952` | basil:logout-solid | FRAME | `(40,646)` | 37×37 | 2 child VECTOR |

Tujuh teks sidebar (`143:927`, `143:928`, `143:937`, `143:943`, `143:944`, `143:945`, `143:946`) dirinci di §5.

### 4.2 Child langsung root non-teks lainnya (9 total; sidebar `143:922` dihitung di §4.1)

| Node ID | Nama / Peran | Tipe | Posisi | Ukuran | Properti |
|---|---|---|---|---|---|
| `111:407` | weui:arrow-outlined | FRAME | `(1425,48)` | 23×46 | 1 child VECTOR `111:408`; hidden fill |
| `111:409` | Instance ikon user topbar | INSTANCE | `(1084,33)` | 49×48 | 2 child VECTOR; hidden fill |
| `111:410` | akar-icons:bell | FRAME | `(1010,38)` | 40×40 | 1 child `111:411` GROUP |
| `111:415` | icon-park-solid:round | FRAME | `(393,130)` | 99×99 | 2 child (`111:416` VECTOR + `143:1502` FRAME) |
| `111:420` | Rectangle 102 | RECTANGLE | `(416,299)` | 963×57 | fill `#ffffff`, stroke `#dce2e7` w1, radius 10 |
| `111:422` | basil:search-outline | FRAME | `(435,305)` | 41×41 | 1 child VECTOR |
| `142:2240` | Rectangle 128 | RECTANGLE | `(359,115)` | 1082×2 | fill `#dce2e7` |
| `140:1472` | Group 18 | GROUP | `(416,385)` | 963×406 | 34 child |
| `143:922` | Group 25 | GROUP | `(-21,0)` | 380×1110 | 18 child |

### 4.3 Node internal non-teks utama

- **32 FRAME ikon** (seluruh FRAME selain root dan `Group 25`/`Group 18` tidak relevan): `111:407` 23×46, `111:410` 40×40, `111:415` 99×99, `143:1502` 53×53 (induk `111:415`), `111:422` 41×41, `111:428` 85×85, `140:1460` 18×18, `111:430` 85×85, `111:432` 55×55 (induk `111:430`), `140:1463` 18×18, `140:1466` 18×18, `118:90` 85×85, `118:92` 55×55 (induk `118:90`), `111:434` 55×55, `116:82` 23×46, `118:85` 23×46, `118:108` 23×46, `116:85` 9×9, `118:80` 9×9, `118:103` 9×9, `118:502` 18×18, `118:511` 18×18, `118:518` 18×18, `118:508` 16×16, `118:525` 16×16, `118:528` 16×16, `143:925` 69×69, `143:929` 54×54, `143:938` 46×46, `143:947` 47×47, `143:949` 45×45, `143:952` 37×37. Ukuran berkisar **9×9 sampai 99×99**.
- **`Group 18` internal non-teks (35 descendant)**: 3 GROUP kalender (masing-masing 4 VECTOR), 12 VECTOR, dan FRAME ikon bersarang (`111:432`, `118:92`).
- **`Group 25` internal non-teks (13 descendant)**: 2 VECTOR instance user, 1 VECTOR logo, 1 VECTOR hamburger, 4 VECTOR dashboard, 4 VECTOR kalender, 2 VECTOR report, 2 VECTOR logout, 1 VECTOR absensi.
- **Rekap**: root 1 + child langsung non-teks 9 + internal non-teks 94 = **104 node non-teks**; ditambah 21 `TEXT` = **125 node**.

## 5. Tipografi dan Seluruh Teks (21 Node `TEXT`) (D)

### 5.1 Aturan global seluruh 21 teks

- **Font family**: **Poppins** pada 17 teks; **4 teks tidak mengembalikan `fontName`** (`111:419`, `111:426`, `111:427`, `118:95`).
- **Weight/style**: **16 SemiBold**, **1 Medium** (`111:421`), **4 tidak dikembalikan**.
- **Font size**: 11 (3), 15 (3), 16 (1), 21 (5), 24 (1), 25 (2); **tidak dikembalikan (6)**: `111:406`, `111:419`, `111:426`, `111:427`, `118:95`, `143:928`.
- **Line height**: `AUTO` untuk **21 teks**; `PIXELS` **0**.
- **Letter spacing**: `PERCENT 0` untuk **21 teks**.
- **Text auto resize**: `NONE` untuk **17 teks**; `HEIGHT` untuk **4 teks** (`111:419`, `111:426`, `111:427`, `118:95`).
- **Alignment**: `textAlign` **tidak dikembalikan untuk seluruh 21 teks**.
- **Fill teks**: `#182433` (10), `#ffffff` (7), `#647182` (1), `#465362` (1), `#ea4335` (1), `#096147` (1); seluruh teks visible, opacity 1.
- Bounding box adalah text box/line box metadata, **bukan** batas glyph aktual.
- Total karakter seluruh teks: **555**.

### 5.2 Seluruh teks (koordinat root-local)

**Sidebar (7 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Bounding box (x,y; W×H) | Kar. |
|---:|---|---|---|---|---:|
| 1 | `143:927` | `TQA Darussalam` | SemiBold 25; `#ffffff` | (89,215); 246×52 | 14 |
| 2 | `143:928` | `Guru`<br>`wellyzahra@gmail.com` | SemiBold; size —; `#ffffff` | (109,270); 218×79 | 25 |
| 3 | `143:937` | `Dashboard` | SemiBold 21; `#ffffff` | (109,366); 246×52 | 9 |
| 4 | `143:943` | `Jadwal Mengajar` | SemiBold 21; `#ffffff` | (111,442); 246×52 | 15 |
| 5 | `143:944` | `Absensi Guru` | SemiBold 21; `#ffffff` | (113,511); 246×52 | 12 |
| 6 | `143:945` | `Kelola Nilai` | SemiBold 21; `#ffffff` | (111,584); 246×52 | 12 |
| 7 | `143:946` | `Logout` | SemiBold 21; `#ffffff` | (111,650); 246×52 | 6 |

**Topbar, heading, dan pencarian (5 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Bounding box (x,y; W×H) | Kar. |
|---:|---|---|---|---|---:|
| 8 | `111:405` | `Kamis, 15 Oktober  2026` | SemiBold 24; `#182433` | (393,47); 297×38 | 23 |
| 9 | `111:406` | `Guru`<br>`wellyzahra@gmail.com` | SemiBold; size —; `#182433` | (1152,26); 218×79 | 25 |
| 10 | `111:375` | `Kelas dan Jadwal Mengajar` | SemiBold 25; `#182433` | (420,247); 376×52 | 25 |
| 11 | `111:419` | `Jadwal Mengajar`<br>`Kelola Jadwal  mengajar anda di TQA Darussalam....` | font/size —; `#182433` | (493,137); 557×78 | 66 |
| 12 | `111:421` | `Cari Kelas...` | Medium 16; `#647182` | (508,314); 181×23 | 13 |

**Kartu jadwal (9 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Bounding box (x,y; W×H) | Kar. |
|---:|---|---|---|---|---:|
| 13 | `111:426` | `MUTAWASSIT A`<br>`        Senin, 6 Okt 2026`<br>`        Tafsir`<br>`        R1 (Dalam Masjid)` | font/size —; `#182433` | (545,400); 286×101 | 79 |
| 14 | `111:427` | `MUTAWASSIT B`<br>`        Selasa, 6 Okt 2026`<br>`        Tafsir`<br>`        R1 (Dalam Masjid)` | font/size —; `#182433` | (548,538); 286×101 | 80 |
| 15 | `118:95` | `MUBTAD’I`<br>`        Rabu, 6 Okt 2026`<br>`        Tafsir`<br>`        R1 (Dalam Masjid)` | font/size —; `#182433` | (552,678); 286×101 | 74 |
| 16 | `111:470` | `14.00 - 15.00` | SemiBold 15; `#182433` | (1162,416); 106×15 | 13 |
| 17 | `118:83` | `14.00 - 15.00` | SemiBold 15; `#182433` | (1162,551); 106×15 | 13 |
| 18 | `118:106` | `14.00 - 15.00` | SemiBold 15; `#182433` | (1166,693); 106×15 | 13 |
| 19 | `118:586` | `Sedang Berlangsung` | SemiBold 11; `#096147` | (1162,451); 123×17 | 18 |
| 20 | `111:457` | `Selesai` | SemiBold 11; `#465362` | (1196,590); 85×17 | 7 |
| 21 | `118:101` | `Belum Dimulai` | SemiBold 11; `#ea4335` | (1183,731); 85×17 | 13 |

### 5.3 Catatan tipografi dan copy (fakta metadata)

- Font: Poppins SemiBold (16), Poppins Medium (1 pada placeholder), tidak tersedia (4).
- Enam teks tanpa `fontSize`: `111:406`, `111:419`, `111:426`, `111:427`, `118:95`, `143:928`.
- Empat teks tanpa `fontName`: `111:419`, `111:426`, `111:427`, `118:95`.
- `textAutoResize: HEIGHT` pada 4 teks panjang (`111:419`, `111:426`, `111:427`, `118:95`); `NONE` pada 17 lainnya.
- Anomali copy: dua spasi pada `111:405` (offset 17, panjang 2) dan `111:419` (offset 29, panjang 2); `....` (empat titik) di akhir `111:419`; U+2019 pada `118:95` (`MUBTAD’I`); indentasi 8 spasi pada baris 2–4 teks kartu.
- Karena seluruh `textAlign` tidak dikembalikan, kecukupan ruang dan posisi glyph aktual belum dapat dipastikan tanpa render.

## 6. Warna dan Seluruh Properti Visual (E)

### 6.1 Fill dan palet warna

| Warna / tipe fill | Jumlah entri fill | Penggunaan utama |
|---|---:|---|
| `#ffffff` **visible** | 24 | kartu, kotak search, teks sidebar, vector ikon putih |
| `#ffffff` **hidden** | 34 | 32 FRAME + 2 INSTANCE dengan fill `visible:false` |
| `#465362` | 13 | vector panah/kalender, teks `Selesai` |
| `#182433` | 10 | teks utama |
| `#0c6b53` | 8 | background sidebar `143:923`, ikon hijau |
| `#000000` | 6 | vector ikon storage-class |
| `#e5f4f1` | 4 | lingkaran latar ikon kartu |
| `#ea4335` | 2 | teks `Belum Dimulai`, vector titik |
| `#f9fafc` | 1 | background root |
| `#647182` | 1 | placeholder search |
| `#e6f8ec` | 1 | chip `Sedang Berlangsung` (`111:450`) |
| `#eef1f4` | 1 | chip `Selesai` (`116:88`) |
| `#fee2e2` | 1 | chip `Belum Dimulai` (`118:99`) |
| `#096147` | 1 | teks `Sedang Berlangsung` (`118:586`) |
| `#dce2e7` | 1 | divider `142:2240` |
| `#2dd4c0` | 1 | highlight menu aktif (`143:933`) |
| `IMAGE` | 1 | `143:931` (logo image); isi tidak tersedia |
| **Total** | **110** | **109 fill solid + 1 IMAGE** |

Catatan:
- **34 hidden fill** seluruhnya `#ffffff`; ini status properti fill, bukan node `visible:false`.
- Tidak ada node `visible:false`.
- `#2dd4c0` adalah bagian palet utama (highlight menu aktif), bukan warna di luar palet.
- Warna di luar palet utama yang tetap perlu ditandai: `#ea4335` (Belum), `#096147` (Berlangsung), tint status `#e6f8ec`, `#eef1f4`, `#fee2e2`, `#000000` (ikon storage), dan shadow `#61b55c80`.

### 6.2 Stroke, radius, shadow, dan effects

- **Stroke (17 entri)**: `#465362` weight 2 pada `111:412`, `111:413`; `#465362` weight 1.5 pada `118:505`, `118:506`, `118:507`, `118:514`, `118:515`, `118:516`, `118:521`, `118:522`, `118:523`; `#dce2e7` weight 1 pada `111:420`, `111:424`, `111:425`, `118:88`; `#ffffff` weight 2 pada `143:926` dan weight 5 pada `143:930`.
- **Radius**: **125 node** = `0` (89) + `5` (2: `143:923`, `143:933`) + `10` (1: `111:420`) + `20` (3: `111:450`, `116:88`, `118:99`) + `30` (3: `111:424`, `111:425`, `118:88`) + **tanpa atribut** (27: 21 TEXT + 6 GROUP). Tidak ada `rectangleCornerRadii`.
- **Shadow**: `DROP_SHADOW`, radius `4`, warna `#61b55c80`, opacity `0.5`, offset `(0,4)` pada **3 node**: `111:424`, `111:425`, `118:88`.
- **Opacity non-1**: **3 node** `0.2` (`118:504`, `118:513`, `118:520`). Opacity paint (fill/stroke) seluruhnya 1.
- **Effects lain**: tidak ada `BACKGROUND_BLUR`.
- Tidak ada `layoutMode`/Auto Layout, `constraints`, `reactions`, `boundVariables`, atau referensi style yang dikembalikan.

### 6.3 Kontras terhitung dari HEX metadata

Kontras dihitung dari HEX metadata, **bukan** hasil pengamatan render. Ambang: AA normal 4.5:1; AA large 3:1; AAA normal 7:1.

| Pasangan | Rasio | Konteks |
|---|---:|---|
| `#ffffff` / `#2dd4c0` | **1.86:1** | teks menu aktif `143:943` di highlight `143:933` — **GAGAL** 3:1/4.5:1 |
| `#ea4335` / `#fee2e2` | **3.21:1** | teks `Belum Dimulai` `118:101` di chip `118:99` — **GAGAL AA** untuk 11px SemiBold (teks normal, bukan teks besar WCAG) |
| `#ffffff` / `#0c6b53` | 6.47:1 | teks putih di sidebar `143:923` |
| `#096147` / `#e6f8ec` | 6.76:1 | `Sedang Berlangsung` `118:586` di chip `111:450` |
| `#465362` / `#eef1f4` | 6.93:1 | `Selesai` `111:457` di chip `116:88` |
| `#647182` / `#ffffff` | 4.97:1 | placeholder `111:421` di kotak search `111:420` |
| `#182433` / `#ffffff` | 15.68:1 | teks kartu di kartu putih `111:424`/`111:425`/`118:88` |

Dua pasangan yang gagal: highlight menu aktif (P1) dan teks `Belum Dimulai` (P2).

## 7. Posisi, Ukuran, Alignment, dan Overflow (F)

**Konvensi dan rumus (sekali):** seluruh koordinat adalah **root-local** relatif `111:369` (`0,0` = pojok kiri atas root):

> **`root-local(n) = (x, y)` seperti dikembalikan FigCraft; koordinat halaman = `(3501 + x, 4615 + y)`.**
> **Anak GROUP tidak menambah offset GROUP** karena x/y anak GROUP sudah berada dalam ruang koordinat frame ancestor terdekat (root).

**Koreksi Tahap 2:** pada Tahap 1 sempat ditambahkan offset GROUP `(416,385)` (`140:1472`) dan `(-21,0)` (`143:922`) ke koordinat anaknya sehingga 7 dari 9 teks `Group 18` keluar batas root. Tahap 2 membuktikan offset itu keliru: `143:922` di `(-21,0)` dengan anak `143:923` di `(-21,0)`; `140:1472` di `(416,385)` dengan kartu `111:424` di `(416,385)`. Nilai yang dipakai di dokumen ini adalah nilai root-local apa adanya.

### 7.1 Anchor utama dan jarak

| Elemen | Bounds root-local |
|---|---|
| Root | `0..1440 × 0..1024` |
| Sidebar `143:923` | `-21..359 × 0..1110` |
| Highlight `143:933` | `-8..337 × 421..492` |
| Label aktif `143:943` | `111..357 × 442..494` |
| Garis `142:2240` | `359..1441 × 115..117` |
| Frame logo `143:925` | `134..203 × 142..211` |
| Image logo `143:931` | `120..218 × 137..200` |
| Hamburger `143:929` | `21..75 × 46..100` |
| Tanggal `111:405` | `393..690 × 47..85` |
| Akun topbar `111:406` | `1152..1370 × 26..105` |
| Instance user topbar `111:409` | `1084..1133 × 33..81` |
| Bell `111:410` | `1010..1050 × 38..78` |
| Frame panah `111:407` | `1425..1448 × 48..94` |
| Vector panah `111:408` | `1443.373..1457.046 × 83.439..108.298` |
| Heading ikon `111:415` | `393..492 × 130..229` |
| Anak ikon `143:1502` | `416..469 × 153..206` |
| Banner `111:419` | `493..1050 × 137..215` |
| Judul `111:375` | `420..796 × 247..299` |
| Search box `111:420` | `416..1379 × 299..356` |
| Ikon search `111:422` | `435..476 × 305..346` |
| Placeholder `111:421` | `508..689 × 314..337` |
| Kartu 1 `111:424` | `416..1379 × 385..515` |
| Kartu 2 `111:425` | `416..1379 × 523..653` |
| Kartu 3 `118:88` | `416..1379 × 661..791` |

### 7.2 Sidebar dan topbar

- **Sidebar**: `143:923` (`-21..359 × 0..1110`) keluar root kiri **21 px**, atas **0 px**, bawah **86 px**. Highlight `143:933` keluar kiri **8 px**.
- **Label aktif `Jadwal Mengajar` `143:943`**: `111..357 × 442..494`; melewati kanan highlight (`337`) **20 px** dan bawah highlight (`492`) **2 px**; pusat label `(234,468)` vs pusat highlight `(164.5,456.5)` → **dx 69.5, dy 11.5**.
- **Pitch 5 label menu**: y `366/442/511/584/650` → **76/69/73/66 px** (rentang 66–76).
- **Ikon menu**: ukuran `46/47/40/45/37 px`; pusat x `58/57.5/62/59.5/58.5` (rentang **4.5 px**); pusat y ikon `382/453.5/525/600.5/664.5` vs pusat y label `392/468/537/610/676` → ikon berada **9.5–14.5 px** di atas pusat teks.
- **Topbar**: pusat y `57` (user) / `65.5` (akun) / `58` (bell) / `71` (panah) / `66` (tanggal) → rentang **14 px**.
- **Panah topbar**: frame `23×46` di `(1425,48)` → kanan `1448` (keluar root **8 px**, `clipsContent` frame & root true); vector `13.673×24.859` di rel `(18.373,35.439)` → root-local `(1443.373,83.439)..(1457.046,108.298)`; overflow frame **9.0465 px kanan / 14.2983 px bawah** (nilai mentah 14.298332), keluar root kanan **17.046 px**.

### 7.3 Heading, logo, dan pencarian

- **Ikon heading `111:415`** 99×99; child `143:1502` 53×53 rel `(23,23)` → margin **23/23/23/23**.
- **Jarak heading**: ikon kanan `492` → banner `493` = **1 px**; banner bawah `215` → judul `247` = **32 px**; judul bawah `299` = atas search `299` = **0 px**.
- **Logo**: frame `69×69` `134..203 × 142..211`; image `98×63` `120..218 × 137..200`; irisan image–frame **69×58 px**. Vector `57.5×57.5` root-local `(139.75,147.75)` → margin **5.75** tiap sisi di dalam frame.
- **Hamburger**: frame `54×54` `21..75 × 46..100`; vector `40.5×31.5` root-local `(27.75,57.25)`; sisa di frame kanan **6.75**, bawah **11.25**; jarak hamburger → frame logo **x 59, y 42**; hamburger → image **x 45, y 37**.
- **Search**: box `963×57` di `(416,299)`; ikon `41×41` di `(435,305)` → padding kiri **19**; placeholder di `(508,314)` → padding kiri **92**, jarak dari ikon kanan (`476`) **32 px**. Pusat y box `327.5`; ikon dan placeholder `325.5` → **2 px di atas pusat box**.

### 7.4 Kartu

- Tiga kartu `963×130` radius 30 di `(416,385)`, `(416,523)`, `(416,661)`; jarak antar kartu **8 px** dan **8 px**; tepi kanan `1379` (margin **61 px** ke root); tidak ada overflow root.
- Posisi relatif elemen di dalam kartunya (`x, y` relatif kartu):

| Elemen | Kartu 1 | Kartu 2 | Kartu 3 | Δ maks |
|---|---|---|---|---|
| Lingkaran 85×85 | `111:428` (26, 24) | `111:430` (25, 28) | `118:90` (26, 26) | 1 / 4 |
| Ikon besar 55×55 | `111:434` (42, 38) | `111:432` (40, 46) | `118:92` (41, 44) | 2 / 8 |
| Teks kartu 286×101 | `111:426` (129, 15) | `111:427` (132, 15) | `118:95` (136, 17) | 7 / 2 |
| Kalender 18×18 | `118:502` (127, 47) | `118:518` (132, 45) | `118:511` (136, 47) | 9 / 2 |
| Storage 16×16 | `118:508` (129, 71) | `118:528` (134, 73) | `118:525` (138, 71) | 9 / 2 |
| Conference 18×18 | `140:1460` (129, 93) | `140:1466` (134, 93) | `140:1463` (137, 95) | 8 / 2 |
| Jam 106×15 | `111:470` (746, 31) | `118:83` (746, 28) | `118:106` (750, 32) | 4 / 4 |
| Chip status | `111:450` (705, 60) | `116:88` (705, 60) | `118:99` (705, 63) | 0 / 3 |
| Teks status | `118:586` (746, 66) | `111:457` (780, 67) | `118:101` (767, 70) | **34 / 4** |
| Titik 9×9 | `116:85` (725, 70) | `118:80` (758, 72) | `118:103` (742, 74) | 33 / 4 |
| Panah 23×46 | `116:82` (912, 36) | `118:85` (907, 35) | `118:108` (907, 39) | 5 / 4 |

- **Chip status vs teks statusnya**:

| Kartu | Chip | Teks | Overflow kanan/bawah | Δ pusat dx / dy |
|---|---|---|---|---|
| 1 | `111:450` | `118:586` | 0 / 0 | 12.5 / -0.5 |
| 2 | `116:88` | `111:457` | 0 / 0 | 27.5 / 0.5 |
| 3 | `118:99` | `118:101` | 0 / 0 | 14.5 / 0.5 |

- **Ikon besar di dalam lingkaran** (kiri/atas/kanan/bawah): kartu 1 `111:434` dalam `111:428` = **16/14/14/16**; kartu 2 `111:432` dalam `111:430` = **15/18/15/12**; kartu 3 `118:92` dalam `118:90` = **15/18/15/12**.
- **Teks kartu terhadap kartu** (atas/bawah): 15/14, 15/14, **17/12**.
- **Panah kartu**: frame `23×46`; vector keluar frame **9.0465/14.2983** pada ketiga panah (`116:83`, `118:86`, `118:109`); jarak frame panah ke tepi kanan kartu **28 px** (`963 − (912 + 23)`).

### 7.5 Overlap, overflow, dan clipping

| Node | Fakta geometri |
|---|---|
| `143:923`, `143:933` | Sidebar keluar root kiri 21 / bawah 86; highlight keluar kiri 8; root clip true |
| `143:943` vs `143:933` | Label lewat kanan highlight 20 px, bawah 2 px; pusat dx 69.5, dy 11.5 |
| `111:407`, `111:408` | Frame keluar root 8 px; vector keluar frame 9.0465/14.2983 px dan root 17.046 px |
| `116:82`/`116:83`, `118:85`/`118:86`, `118:108`/`118:109` | Vector keluar frame 9.0465/14.2983 px |
| `143:931` vs `143:925` | Overlap bbox 69×58 px |
| `142:2240` | Tepi kanan 1441 → 1 px keluar root |
| `111:432` vs `111:430`; `118:92` vs `118:90` | Ikon 55×55 di dalam lingkaran 85×85 dengan margin 15/18/15/12 |
| `111:434` vs `111:428` | Ikon 55×55 di dalam lingkaran 85×85 dengan margin 16/14/14/16 |
| Teks status vs chip | Tidak ada overflow (0/0) di ketiga kartu |
| Teks kartu vs kartu | Tidak ada overflow |

Overlap/overflow di atas adalah **geometri bounding box metadata**, bukan bukti glyph sudah bertabrakan/terpotong. Verifikasi render diperlukan.

### 7.6 Alignment yang relatif baik

- Tiga kartu identik lebar (963) dan x (416), berjarak tetap **8 px**.
- Kotak search dan kartu sama-sama mulai `x=416`.
- Divider `142:2240` mulai tepat di tepi kanan sidebar (`359`).
- Tanggal mulai `x=393` → **34 px** dari tepi sidebar.
- Konten berakhir `y=791`; root `1024` → **233 px** ruang bawah.
- Kartu berakhir `x=1379`; root `1440` → **61 px** ruang kanan.
- Chip status sepenuhnya memuat teks statusnya (overflow 0/0 pada ketiga kartu).
- Root `clipsContent:true`.

## 8. Temuan Terkonfirmasi dari Metadata (13 Temuan) (G)

Seluruh overlap/overflow di bawah adalah **geometri bounding box metadata**, bukan bukti glyph bertabrakan atau tampilan terpotong. Total temuan metadata **Desktop - 21 = 13** (`T-01`–`T-13`; **P1 = 1, P2 = 4, P3 = 8**); setiap temuan memiliki padanan potensi visual `V-01`–`V-13` di §9.1.

**Konfirmasi 10 pola sistemik** (pola yang tidak ada ditulis tanpa ID):

| Pola | Ada? | Node ID / angka | Prioritas |
|---|---|---|---|
| 1. Panah topbar ter-clip | **ADA** (T-03) | `111:407`/`111:408`; frame keluar root 8 px, vector keluar frame 9.0465/14.2983 px, root 17.046 px | P2 |
| 2. Highlight menu aktif 1.86:1 | **ADA** (T-01) | `143:933`/`143:943`; #2dd4c0, rasio 1.86:1 | P1 |
| 3. Sidebar/highlight keluar root | **ADA** (T-02) | `143:923` kiri 21/bawah 86; `143:933` kiri 8 | P2 |
| 4. Ikon sidebar tidak seragam | **ADA** (T-06) | ukuran 46/47/40/45/37; pusat x rentang 4.5; pitch 66–76; dy 9.5–14.5 | P3 |
| 5. Hidden fill putih | **ADA** (T-07) | 34 node (32 FRAME + 2 INSTANCE) | P3 |
| 6. Logo image + frame overlap | **ADA** (T-08) | `143:925`/`143:931`; overlap **69×58** (pola lama 69×57; angka frame ini 69×58) | P3 |
| 7. Topbar tidak sejajar vertikal | **ADA** (T-09) | pusat y 57–71, rentang 14 | P3 |
| 8. Vector panah melewati frame induk | **ADA** (T-04) | `111:408`, `116:83`, `118:86`, `118:109`; 9.0465 kanan / 14.2983 bawah identik; pola 18×36 (7.08/11.19) tidak ada | P2 |
| 9. Divider tabel keluar kartu | **TIDAK** | tidak ada tabel di frame ini; divider header `142:2240` hanya 1 px keluar root (T-12) | — |
| 10. Pagination kotak duplikat/kosong | **TIDAK** | 0 node pagination dari 125 node | — |

| ID | Prioritas | Temuan terkonfirmasi | Bukti Node ID dan angka | Dampak / alasan prioritas |
|---|---|---|---|---|
| **T-01** | **P1** | Highlight menu aktif 1.86:1; label melewati highlight. *(pola sistemik 2 + temuan baru)* | `143:933` #2dd4c0 345×71; `143:943` putih 246×52; rasio **1.86:1**; label lewat kanan **20 px**, bawah **2 px**; pusat dx 69.5/dy 11.5. | Navigasi utama berpotensi sulit dibaca; gagal ambang kontras. |
| **T-02** | **P2** | Sidebar dan highlight keluar root. *(pola sistemik 3)* | `143:923` `-21..359 × 0..1110` → kiri **21**, bawah **86**; `143:933` `-8..337` → kiri **8**; root clip true. | Bleed dekoratif berpotensi ter-clip; bukan konten utama. |
| **T-03** | **P2** | Panah topbar keluar frame dan root. *(pola sistemik 1)* | `111:407` 23×46 di `(1425,48)` → kanan 1448, keluar root **8 px**; `111:408` keluar root **17.046 px** kanan; frame clipsContent true. | Panah berpotensi terpotong; P2 karena offset kecil namun clipping ganda. |
| **T-04** | **P2** | Vector panah melewati frame induk. *(pola sistemik 8)* | `111:408`, `116:83`, `118:86`, `118:109` vs frame 23×46: **9.0465 kanan / 14.2983 bawah** identik. | Berpotensi ter-clip; P2. |
| **T-05** | **P2** | Kontras teks `Belum Dimulai` 3.21:1. | `118:101` #ea4335 di chip `118:99` #fee2e2 = **3.21:1**; 11px SemiBold **bukan** teks besar WCAG → **gagal AA**. | Keterbacaan status; P2. |
| **T-06** | **P3** | Ikon/label sidebar tidak seragam. *(pola sistemik 4)* | Ukuran `46/47/40/45/37`; pusat x `58/57.5/62/59.5/58.5` (rentang **4.5**); pitch label **76/69/73/66**; dy ikon-teks `-10/-14.5/-12/-9.5/-11.5`. | Kosmetik; tidak mengubah isi. |
| **T-07** | **P3** | 34 hidden fill `#ffffff`. *(pola sistemik 5)* | 32 FRAME + 2 INSTANCE (ID di §1). | Berpotensi menjadi kotak putih saat render/ekspor; P3. |
| **T-08** | **P3** | Logo image dan frame beririsan. *(pola sistemik 6)* | Frame `143:925` 69×69 `(134,142)`; image `143:931` 98×63 `(120,137)`; overlap **69×58**; vector `143:926` 57.5×57.5 margin 5.75. | Area logo dekoratif; P3. |
| **T-09** | **P3** | Topbar tidak sejajar vertikal. *(pola sistemik 7)* | Pusat y `57/65.5/58/71/66` untuk `111:409/111:406/111:410/111:407/111:405`; rentang **14**. | Selisih optis; P3. |
| **T-10** | **P3** | Tiga kartu tidak identik. *(baru)* | Selisih maks posisi relatif: teks status **34/4**, titik **33/4**, teks kartu **7/2**, kalender **9/2**, storage **9/2**, conference **8/2**, ikon besar **2/8**, panah **5/4**, jam **4/4**, chip **0/3**. | Kosmetik; kartu seharusnya identik; P3. |
| **T-11** | **P3** | Ikon baris tidak konsisten terhadap teks kartu. *(baru)* | Offset x ikon vs teks kartu per kartu: kalender **-2/0/0**, storage **0/+2/+2**, conference **0/+2/+1**; pitch vertikal ikon `24/22`, `28/20`, `24/24`. | Kesejajaran dengan baris teks tak dapat diverifikasi (metrik font tidak tersedia); P3. |
| **T-12** | **P3** | Divider header 1 px keluar root. *(baru)* | `142:2240` `(359,115)` 1082×2 → tepi kanan **1441** vs root 1440. | 1 px; P3 kosmetik. |
| **T-13** | **P3** | Palet status campuran antar frame. *(baru)* | Berlangsung: `111:450` #e6f8ec + `118:586` #096147 (pola admin) vs Desktop - 19 #ecfff2/#0c6b53; Belum: `118:99` #fee2e2 + `118:101` #ea4335 (sama Desktop - 19); Selesai: `116:88` #eef1f4 + `111:457` #465362 (sama Desktop - 19); #a51f23 tidak dipakai. | Inkonsistensi token lintas layar; P3. |

## 9. Potensi Masalah Visual dan Konfirmasi Konten (H, J)

### 9.1 Potensi Masalah Visual yang Belum Diverifikasi (13 Potensi) (H)

> Seluruh butir adalah potensi dari metadata/geometri bounding box, **bukan** hasil inspeksi render. Bounding box teks adalah line box, bukan batas glyph.

| ID | Padanan | Prioritas | Potensi masalah visual | Bukti/rujukan | Belum terverifikasi karena |
|---|---|---|---|---|---|
| **V-01** | T-01 | **P1** | Label `Jadwal Mengajar` pada highlight teal tampak pudar dan keluar dari highlight. | Putih/#2dd4c0 = **1.86:1**; lewat kanan 20 px, bawah 2 px. | Render aktual dan posisi glyph belum diperiksa; overlap bbox bukan bukti glyph bertabrakan. |
| **V-02** | T-02 | **P2** | Tepi kiri/bawah sidebar dan kiri highlight tampak terpotong. | Sidebar keluar 21/86 px; highlight 8 px; root clip true. | Bleed mungkin disengaja; render belum dilihat. |
| **V-03** | T-03 | **P2** | Panah topbar tampak terpotong/hilang. | Frame keluar root 8 px; vector keluar root 17.046 px. | Clipping piksel dan render belum diperiksa. |
| **V-04** | T-04 | **P2** | Vector panah tampak keluar/terpotong di empat panah. | Overshoot 9.0465/14.2983 px pada frame 23×46. | Clipping vector belum diperiksa. |
| **V-05** | T-05 | **P2** | Teks `Belum Dimulai` tampak sulit dibaca. | #ea4335/#fee2e2 = **3.21:1**. | Persepsi keterbacaan butuh render. |
| **V-06** | T-06 | **P3** | Ikon/label sidebar tampak tidak membentuk kolom/ritme seragam. | Ukuran 37–47 px; pusat x rentang 4.5; pitch 66–76. | Kesejajaran optis dan glyph aktual belum diperiksa. |
| **V-07** | T-07 | **P3** | 34 hidden fill putih berpotensi muncul sebagai kotak putih saat render atau ekspor; belum terverifikasi. | 34 node fill #ffffff visible:false (32 FRAME + 2 INSTANCE). | Perilaku renderer terhadap fill visible:false belum diuji. |
| **V-08** | T-08 | **P3** | Logo tampak ganda/bergeser. | Image–frame overlap 69×58. | Isi IMAGE dan komposisi logo belum dapat dipastikan. |
| **V-09** | T-09 | **P3** | Item topbar tampak tidak sejajar vertikal; panah paling rendah. | Pusat y 57–71, rentang 14. | Persepsi optis dan render belum diperiksa. |
| **V-10** | T-10 | **P3** | Tiga kartu tampak tidak identik. | Selisih posisi relatif hingga 34 px (teks status) / 8 px (ikon besar). | Render belum diperiksa. |
| **V-11** | T-11 | **P3** | Ikon baris tampak tidak sejajar dengan teks kartu. | Offset x -2..+2; pitch vertikal 20–28. | Metrik font (fontSize/fontName) teks kartu tidak tersedia sehingga baseline tidak bisa dihitung. |
| **V-12** | T-12 | **P3** | Divider tampak terpotong 1 px di kanan. | Tepi kanan 1441 vs root 1440. | Render belum diperiksa. |
| **V-13** | T-13 | **P3** | Palet status tampak berbeda antar layar. | Berlangsung #e6f8ec/#096147 vs Desktop - 19 #ecfff2/#0c6b53. | Frame pembanding tidak dibaca dalam sesi ini; hanya ringkasan audit sebelumnya. |

**Rekap prioritas V: P1 = 1 (`V-01`); P2 = 4 (`V-02`–`V-05`); P3 = 8 (`V-06`–`V-13`). Total 13.**

### 9.2 Perlu Konfirmasi Konten (11 Butir: J.1–J.11) (J)

#### J.1 Hari vs tanggal
- Ketiga kartu memakai tanggal yang sama, **6 Okt 2026**, dengan tiga hari berbeda: `Senin` (`111:426`), `Selasa` (`111:427`), `Rabu` (`118:95`).
- Kalender: 2026-10-06 = **Selasa**; hanya kartu 2 konsisten. `111:426` dan `118:95` tidak cocok dengan tanggalnya.
- Konfirmasi: apakah tanggal/hari kartu 1 dan 3 salah tulis atau tanggalnya memang berbeda.

#### J.2 Tanggal topbar vs kartu
- Topbar `Kamis, 15 Oktober  2026` (`111:405`) vs kartu `6 Okt 2026` (`111:426`/`111:427`/`118:95`) — selisih 9 hari.
- 2026-10-15 = **Kamis** (konsisten dengan kalender), tetapi berbeda dari tanggal kartu.
- Konfirmasi: tanggal mana yang menjadi acuan halaman.

#### J.3 Tiga kartu bentrok
- Jam identik `14.00 - 15.00` pada ketiga kartu (`111:470`, `118:83`, `118:106`).
- Ruang identik `R1 (Dalam Masjid)` pada ketiga teks (`111:426`, `111:427`, `118:95`).
- Mapel identik `Tafsir` pada ketiga teks.
- Konfirmasi: apakah tiga kelas berbeda (MUTAWASSIT A/B, MUBTAD’I) memang dijadwalkan bersamaan di ruang & mapel yang sama, atau ini data dummy.

#### J.4 Status vs urutan
- Status per kartu, dipetakan dari kedekatan posisi: `Sedang Berlangsung` (`118:586`), `Selesai` (`111:457`), `Belum Dimulai` (`118:101`).
- **Asumsi geometris, bukan fakta**: pemetaan ke kartu memakai selisih y teks status terhadap teks utama kartu = **51/52/53 px** (`451−400`, `590−538`, `731−678`); chip dan teks status juga berdekatan (Δ pusat y ≤ 0.5 px).
- Urutan tampil: Berlangsung → Selesai → Belum Dimulai; tiga status berbeda padahal jam ketiganya identik.
- Konfirmasi: aturan status terhadap jam dan urutan kartu yang diharapkan.

#### J.5 Spasi ganda dan titik empat
- `111:405`: spasi ganda di offset 17 (panjang 2) — `Oktober  2026`.
- `111:419`: spasi ganda di offset 29 (panjang 2) — `Jadwal  mengajar`; dan `....` (empat titik) di akhir teks.
- Konfirmasi: disengaja atau typo.

#### J.6 Indentasi 8 spasi
- Baris 2–4 pada `111:426`, `111:427`, `118:95` diawali **8 spasi** (3 kemunculan per node).
- Konfirmasi: indentasi manual atau dari salinan teks.

#### J.7 U+2019 pada MUBTAD’I
- `118:95` memuat `MUBTAD’I` dengan **1 karakter U+2019** (right single quotation mark), bukan apostrof ASCII.

#### J.8 Email sama untuk Admin dan Guru
- `wellyzahra@gmail.com` muncul **2×**: `111:406` (topbar) dan `143:928` (sidebar); keduanya berlabel **Guru**.
- Di frame ini tidak ada teks `Admin`; perbandingan dengan peran Admin tidak dapat dilakukan tanpa frame lain.

#### J.9 Judul vs banner
- Judul `Kelas dan Jadwal Mengajar` (`111:375`, 25px) vs banner `Jadwal Mengajar` / `Kelola Jadwal  mengajar anda di TQA Darussalam....` (`111:419`).
- Substring `Jadwal Mengajar` muncul **3×**: `111:375`, baris 1 `111:419`, dan menu aktif `143:943`.
- Konfirmasi: apakah judul halaman dan label menu sengaja berbeda (`Kelas dan Jadwal` vs `Jadwal`).

#### J.10 State UI yang tampil
- Search **kosong** (hanya placeholder `111:421`); menu aktif **Jadwal Mengajar** (`143:933`); tiga kartu dengan status berbeda (chip `111:450`, `116:88`, `118:99`).
- Tidak ada pagination, toast, modal, dropdown terbuka, loading, empty state, atau node `visible:false` di 125 node.
- Konfirmasi: state lain yang perlu dirancang (hover/focus/disabled, hasil pencarian kosong, pagination).

#### J.11 Ruang kosong
- Kartu terakhir berakhir `y=791` → **233 px** ke bawah root (`1024`).
- Menu `Logout` berakhir `y=702` → **322 px** ke bawah root (`1024 − 702`); angka **408 px** berlaku terhadap tinggi sidebar `1110` (`1110 − 702`) yang melewati root 86 px.
- Panah kartu: frame 23 px di x relatif `912` pada kartu 963 px → **28 px** ke tepi kanan kartu (`963 − (912 + 23)`; hanya frame, vector melewati frame 9.0465 px).
- Margin kanan kartu **61 px**; jarak search → kartu **29 px** (356→385); divider → banner **20 px** (117→137); banner → judul **32 px**; judul → search **0 px**.
- Di dalam kartu, teks kartu berakhir `x=831` dan jam mulai `x=1162` → **331 px** kosong.
- Konfirmasi: apakah ruang kosong ini disengaja.

## 10. Keterbatasan Pemeriksaan dan Informasi yang Tidak Diperoleh (I)

### 10.1 Kendala pembacaan FigCraft

- **0 node gagal dibaca**: seluruh **125 node** berhasil dihitung.
- **Tidak ada timeout**: pembacaan root `111:369` dengan `nodes(method:"get")` detail `full` selesai dalam satu panggilan.
- Satu panggilan sempat gagal dengan pesan `Bridge not connected` (bukan kegagalan node); ping `design-1` setelahnya `connected: true` 46 ms dan pembacaan diulang berhasil. Tidak ada REST fallback.
- `get_current_page` gagal karena respons **430 KB** melebihi batas **49 KB**, sehingga Page 1 tidak dienumerasi ulang di sesi ini; daftar frame mengacu `point.md`.
- Tidak ada screenshot, PNG, SVG render, atau pemeriksaan piksel; seluruh kesimpulan visual masih potensi dari metadata.

### 10.2 Informasi/atribut yang tidak tersedia

1. **Screenshot/render visual**: tampilan aktual, clipping piksel, posisi glyph, dan hasil blend opacity belum diperiksa.
2. **Text alignment dan glyph**: `textAlign` tidak dikembalikan untuk seluruh **21 TEXT**: `111:375`, `111:405`, `111:406`, `111:419`, `111:421`, `111:426`, `111:427`, `118:95`, `111:470`, `118:83`, `118:106`, `111:457`, `118:101`, `118:586`, `143:927`, `143:928`, `143:937`, `143:943`, `143:944`, `143:945`, `143:946`; batas glyph, font metrics, dan line-break aktual tidak tersedia.
3. **Metadata font tidak lengkap**: `fontName` tidak dikembalikan untuk 4 node (`111:419`, `111:426`, `111:427`, `118:95`); `fontSize` tidak dikembalikan untuk 6 node (`111:406`, `111:419`, `111:426`, `111:427`, `118:95`, `143:928`).
4. **`textAutoResize`**: `NONE` untuk 17 teks, `HEIGHT` untuk 4 teks; tidak ada `WIDTH_AND_HEIGHT`.
5. **Prototype/interaksi**: `reactions` tidak dikembalikan untuk seluruh 125 node; tujuan navigasi, hover/focus/disabled/loading, dan perilaku elemen tidak diketahui.
6. **Auto Layout dan constraints**: `layoutMode`/`layoutAlign` tidak dikembalikan untuk node mana pun; `constraints` juga tidak ada.
7. **Komponen**: `componentId`/`componentSetId` tidak dikembalikan untuk 2 INSTANCE (`111:409`, `143:924`); override dan properti instance tidak dirinci.
8. **Design token/style**: `boundVariables` dan referensi `styles` tidak dikembalikan untuk seluruh node.
9. **Isi aset gambar**: `143:931` hanya memiliki fill `IMAGE` (`{type, visible, opacity}`) tanpa imageHash/konten/URL/alt.
10. **`absoluteBoundingBox`**: tidak tersedia; semua koordinat memakai x/y relatif parent (root-local) dan konversi halaman `(3501 + x, 4615 + y)`.
11. **Stroke**: `strokeAlign`/`dashPattern` tidak tersedia untuk 17 entri stroke.
12. **Perilaku fill hidden**: 34 fill `#ffffff` `visible:false` diketahui dari metadata, tetapi apakah benar-benar tidak tampil di semua renderer/ekspor belum diuji.
13. **Batas visual**: clipping, tabrakan glyph, perataan teks, persepsi kontras, urutan z visual, isi image/vector, dan status data dummy tidak dapat dipastikan tanpa render.

## 11. Rekap, Matriks Prioritas, Rekomendasi, dan Kesimpulan

### 11.1 Rekap jumlah temuan

- **Node unik**: **125 node** (1 root + 14 child langsung + 110 internal); **21 node `TEXT`**; **0 node gagal dibaca**.
- **Temuan terkonfirmasi dari metadata**: **13** (`T-01`–`T-13`; P1 = 1, P2 = 4, P3 = 8).
- **Potensi masalah visual belum diverifikasi**: **13** (`V-01`–`V-13`; P1 = 1, P2 = 4, P3 = 8).
- **Total temuan + potensi visual**: **26**.
- **Perlu konfirmasi konten**: **11 butir** (`J.1`–`J.11`, §9.2).
- **Total butir audit**: **37** (13 temuan metadata + 13 potensi visual + 11 konfirmasi konten).

### 11.2 Matriks prioritas

| Prioritas | Temuan terkonfirmasi | Potensi visual | Total | Fokus |
|---|---:|---:|---:|---|
| **P0** | 0 | 0 | 0 | Tidak ada temuan yang terbukti kritis/blocking. |
| **P1** | 1 (`T-01`) | 1 (`V-01`) | 2 | Kontras menu aktif 1.86:1 dan label keluar highlight. |
| **P2** | 4 (`T-02`, `T-03`, `T-04`, `T-05`) | 4 (`V-02`, `V-03`, `V-04`, `V-05`) | 8 | Sidebar/highlight keluar root, panah topbar, vector overshoot, kontras Belum 3.21:1. |
| **P3** | 8 (`T-06`–`T-13`) | 8 (`V-06`–`V-13`) | 16 | Ikon sidebar, hidden fill, logo, topbar, kartu tidak identik, ikon baris, divider 1 px, palet status. |
| **Total** | **13** | **13** | **26** | |

### 11.3 Urutan rekomendasi verifikasi/perbaikan

1. **Render visual lebih dulu (P1)** — periksa keterbacaan menu aktif `Jadwal Mengajar` (`T-01`/`V-01`).
2. **Perbaiki kontras menu aktif (P1)** — ubah warna teks/ikon `143:943` atau highlight `143:933`; selaraskan label dengan highlight (kanan 20 px, bawah 2 px).
3. **Rapikan geometri P2** — sidebar/highlight keluar root (`T-02`), panah topbar dan vector (`T-03`, `T-04`), kontras `Belum Dimulai` (`T-05`).
4. **Rapikan konsistensi kartu (P3)** — posisi elemen antar kartu (`T-10`), ikon baris vs teks (`T-11`).
5. **Rapikan sidebar, logo, topbar, divider, palet (P3)** — ikon sidebar (`T-06`), hidden fill (`T-07`), logo (`T-08`), topbar (`T-09`), divider 1 px (`T-12`), palet status (`T-13`).
6. **Konfirmasi konten (J.1–J.11)** sebelum desain dijadikan acuan final.

### 11.4 Kesimpulan status audit

- **Audit metadata: lengkap** — seluruh **125 node** (1 root + 14 child langsung + 110 internal) berhasil dibaca; identitas frame, fungsi halaman, hierarki, **21 teks**, warna, properti visual, geometri, dan kontras telah didokumentasikan. Total temuan metadata **13** (P1 = 1, P2 = 4, P3 = 8).
- **Audit visual: belum lengkap** — belum ada pemeriksaan screenshot/render, sehingga **13 potensi visual** (`V-01`–`V-13`) tetap berstatus potensi.
- **Konten**: **11 butir** perlu konfirmasi (`J.1`–`J.11`).
- **Hubungan halaman**: `Desktop - 21` adalah halaman peran **Guru** (lima menu sidebar, menu aktif Jadwal Mengajar) berisi halaman Kelas dan Jadwal Mengajar; layar penuh tersendiri, bukan modal/state overlay. Pasangan kembar yang tercatat tetap hanya **Desktop - 16 & Desktop - 17**.
- **Read-only**: tidak ada perubahan pada desain Figma, source code aplikasi, database, maupun commit Git. Dokumentasi audit disimpan di `docs/audit-figma/desktop-21.md`.
