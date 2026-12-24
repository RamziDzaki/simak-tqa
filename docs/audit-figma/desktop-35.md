# Audit Desain Figma — Halaman Nilai Santri (Admin) (`Desktop - 35`)

> Audit dilakukan **read-only** menggunakan FigCraft pada channel **`design-1`**.
> File: **TQA Darussalam (Copy)** · Page: **Page 1** · Frame: **Desktop - 35** (`329:441`) · Tanggal audit: 2026-12-21 s.d. 2026-12-22.
> Tidak ada perubahan pada desain Figma, source code aplikasi, database, maupun Git.
> Pembacaan menggunakan `ping` dan `nodes(method: "get")`/`nodes(method: "get_batch")`. Screenshot/render visual belum diperiksa.
> Pemetaan bagian laporan: **A** = §1–2, **B** = §3, **C** = §4–5, **D** = §5, **E** = §6, **F** = §7, **G** = §8, **H** = §9.1, **I** = §10, **J** = §9.2.
> Konvensi koordinat: **root-local** (0..1440 × 0..1024) memakai `x`/`y` FigCraft apa adanya; anak GROUP **tidak** menambah offset GROUP, anak FRAME menambah posisi frame induknya.
> Rujukan halaman: `Desktop - 35` adalah halaman peran **Admin** (tujuh entri sidebar; menu aktif **Laporan**) berupa **halaman penuh baru**: heading, search, kartu info, dua kartu baris kelas, tombol Tampilkan, dan 6 panah. Pasangan kembar yang tercatat tetap hanya **Desktop - 16 & Desktop - 17**.

## 0. Langkah 0 — Rekonsiliasi Daftar Frame Page 1

Koneksi FigCraft channel **`design-1`** aktif (`connected: true`, latensi **5 ms**). Dokumen **TQA Darussalam (Copy)**, `Page 1` memiliki **32 frame top-level** bernama `Desktop - *`; seluruhnya **1440 × 1024**. Daftar frame mengacu pada `point.md`; audit ini membaca hanya node target `329:441`.

| No | Nama Frame | Node ID | Ukuran | Status sebelum/setelah audit Desktop - 35 |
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
| 18 | Desktop - 21 | `111:369` | 1440×1024 | Sudah diaudit |
| 19 | Desktop - 22 | `118:246` | 1440×1024 | Sudah diaudit |
| 20 | Desktop - 23 | `119:686` | 1440×1024 | Sudah diaudit |
| 21 | Desktop - 24 | `123:88` | 1440×1024 | Sudah diaudit |
| 22 | Desktop - 25 | `125:447` | 1440×1024 | Sudah diaudit |
| 23 | Desktop - 27 | `127:853` | 1440×1024 | Sudah diaudit |
| 24 | Desktop - 28 | `132:115` | 1440×1024 | Sudah diaudit |
| 25 | Desktop - 29 | `132:242` | 1440×1024 | Sudah diaudit |
| 26 | Desktop - 30 | `137:714` | 1440×1024 | Sudah diaudit |
| 27 | Desktop - 31 | `139:1055` | 1440×1024 | Sudah diaudit |
| 28 | Desktop - 32 | `139:1297` | 1440×1024 | Sudah diaudit |
| 29 | Desktop - 33 | `143:1259` | 1440×1024 | Sudah diaudit |
| 30 | Desktop - 34 | `329:286` | 1440×1024 | Sudah diaudit |
| 31 | Desktop - 35 | `329:441` | 1440×1024 | Diaudit di dokumen ini |
| 32 | Desktop - 36 | `359:134` | 1440×1024 | Belum diaudit |

**Rekap Langkah 0:**
- Total frame top-level di Page 1: **32**, semuanya `1440×1024`.
- Sudah diaudit sebelum dokumen ini: **30**.
- Setelah audit Desktop - 35: progres **31 dari 32 frame**.
- Frame berikutnya: **Desktop - 36 (`359:134`)** - frame terakhir.
- **Desktop - 8, Desktop - 12, Desktop - 20, dan Desktop - 26 tidak ditemukan** di Page 1 (32 nama `Desktop - *` tetap karena ada nomor lain yang sudah diaudit).

## 1. Identitas Frame dan Status Koneksi FigCraft (A)

| Pemeriksaan | Hasil |
|---|---|
| Channel | `design-1` (`connected: true`) |
| Koneksi | Ping FigCraft `connected: true`, latensi **5 ms** |
| Dokumen | `TQA Darussalam (Copy)` |
| Page | `Page 1` |
| Node root | `329:441`, nama `Desktop - 35`, tipe `FRAME` |
| Posisi root di page | `x=14483`, `y=1423` |
| Ukuran root | `1440 × 1024 px` |
| Fill root | `#f9fafc`, visible, opacity 1 |
| Corner radius root | `0` |
| `clipsContent` root | `true` |
| Effects root | Tidak ada |
| `visible: false` | **0 node** |
| Hidden fill | **31 node** (`#ffffff`, `visible:false` pada 29 FRAME + 2 INSTANCE) |
| Jumlah child langsung | **41 node** (14 `TEXT` + 27 non-teks) |
| Total node unik | **121 node** = 1 root + 41 child langsung + **79 internal** |
| Kedalaman maksimum | Level **4** |
| Distribusi kedalaman | depth 0 = 1; depth 1 = 41; depth 2 = 48; depth 3 = 17; depth 4 = 14 |
| Node gagal diperoleh | **0 node** — seluruh 121 node berhasil dibaca |

Distribusi tipe seluruh 121 node:

| Tipe | Total | Root | Langsung root | Internal |
|---|---:|---:|---:|---:|
| `FRAME` | 30 | 1 | 14 | 15 |
| `VECTOR` | 47 | 0 | 2 | 45 |
| `TEXT` | 22 | 0 | 14 | 8 |
| `RECTANGLE` | 12 | 0 | 6 | 6 |
| `GROUP` | 8 | 0 | 3 | 5 |
| `INSTANCE` | 2 | 0 | 2 | 0 |
| **Total** | **121** | **1** | **41** | **79** |

- **0 node** `visible:false`; respons root terdegradasi ke `standard`, 14 node subtree ter-truncate diresolusi ulang.
- Tidak ada `layoutMode`, `constraints`, `reactions`, `boundVariables`, atau referensi style yang dikembalikan.

## 2. Fungsi dan Isi Halaman (A)

`Desktop - 35` adalah halaman **Nilai Santri versi Admin**. Berdasarkan data:

- **Peran**: Admin — `Admin` / `wellyzahra@gmail.com` (`329:447`, `329:477`); tujuh entri sidebar: Dashboard (329:452), Kelola User (329:459), Mata Pelajaran (329:460), Kelola kelas (329:461), Kelola Jadwal (329:462), Laporan (329:463), Logout (329:464). Menu aktif: **Laporan** (highlight `329:451` y 685..756).
- **Sidebar flat** - 22 elemen sidebar adalah child langsung root tanpa wrapper GROUP.
- **Heading** `329:490`: `Nilai Santri` / `Kelola dan Lihat Data Nilai Santri`.
- **Search** `329:491` + `329:492` (`Cari Kelas...`) + `329:493` ikon; **tombol** `Tampilkan` (`329:556`/`329:557`/`329:558`).
- **Kartu info** `Group 4` (`329:535`): `Kelas Mutawassit A`, `Tahun 2026`, `Semester Ganjil`.
- **Dua kartu baris**: `Group 1` (`329:495`) dan `Group 5` (`330:566`), teks `MUTAWASSIT A   / 2026 / Ganjil` dan `MUTAWASSIT B   / 2026 / Ganjil`.
- **Perbandingan judul yang sama (via FigCraft)**: pencarian `Nilai Santri` menemukan heading `88:2850` di **Desktop - 16 (`88:2801`)**. Shell identik, tetapi konten berbeda - Desktop - 16 memiliki **157 node / 71 teks**, Desktop - 35 **121 node / 22 teks**; heading-nya `Kelola Nilai Santri TQA Darussalam` vs `Kelola dan Lihat Data Nilai Santri`. **Bukan kembaran.**
- **Halaman penuh baru**, bukan variasi state/modal: tidak ada scrim/backdrop/container dialog.

## 3. Struktur Layout dan Hierarki Node (B)

### 3.1 Fakta struktur

- Root `329:441` memiliki **41 child langsung**: 22 elemen sidebar flat, 5 topbar (`329:476`, `329:477`, `329:478`, `329:480`, `329:481`), 1 divider (`329:485`), 3 heading (`329:486`, `992:122`, `329:490`), 2 search (`329:492`, `329:493`) + 1 box (`329:491`), 3 filter/tombol (`329:556`, `329:558`, `329:557`), 3 GROUP (`329:535` 13 child, `329:495` 6 child, `330:566` 6 child), 1 ikon kalender (`329:533`, FRAME 18×18 **0 child**).
- **22 node `TEXT`**: 14 child langsung root + 8 internal.
- **`Group 4` (`329:535`)**: GROUP 998×140; **13 child langsung**.
- **`Group 1` (`329:495`)** dan **`Group 5` (`330:566`)**: GROUP 996×131 dengan 6 child.
- **2 INSTANCE** (`329:443`, `329:480`), keduanya `qlementine-icons:user-16`.
- **8 GROUP**: `329:535` (Group 4), `329:495` (Group 1), `330:566` (Group 5) di depth 1; `329:482` (Group), `329:505` (Group), `329:511` (Group), `330:576` (Group), `330:582` (Group) di kedalaman lebih dalam.
- **39 node yang memiliki child** (dari 121 node).
- **31 hidden fill** `#ffffff` (29 FRAME + 2 INSTANCE).
- Dua ikon heading identik: `329:486` dan `992:122`, keduanya 99×99 di `(393,130)`.
- Tidak ada Auto Layout, constraints, reactions, atau boundVariables yang dikembalikan.

### 3.2 Pengelompokan konseptual node

| Kelompok | Child langsung root |
|---|---:|
| Root frame | - |
| Sidebar flat | 22 |
| Topbar | 5 |
| Divider | 1 |
| Heading | 3 |
| Search (box, teks, ikon) | 3 |
| Kartu info `Group 4` | 1 |
| Kartu baris `Group 1`/`Group 5` | 2 |
| Ikon kalender 329:533 | 1 |
| Tombol Tampilkan (latar, teks, vector) | 3 |
| **Total** | **41** |

### 3.3 Pohon hierarki ringkas

```text
Desktop - 35 (329:441, FRAME 1440×1024, clipsContent:true, 41 child langsung)
├─ Sidebar flat (22 child langsung root): 329:442 RECT latar 380×1110 di -22,-20;
│  329:443 INSTANCE user; 329:444 FRAME logo (→329:445); 329:450 RECT image;
│  329:446 brand TEXT; 329:447 akun TEXT; 329:448 FRAME hamburger (→329:449);
│  329:451 RECT highlight; 7 TEXT menu; 6 FRAME ikon; 329:458 VECTOR
├─ Topbar: 329:476 TEXT tanggal; 329:477 TEXT akun; 329:478 FRAME panah (→329:479);
│  329:480 INSTANCE user (+2); 329:481 FRAME bell (→329:482 GROUP →2)
├─ Divider: 329:485 RECT 1082×2
├─ Heading: 329:486 FRAME 99×99 (→329:487 VECTOR, 329:488 FRAME);
│  992:122 FRAME 99×99 duplikat (→992:123 VECTOR, 992:124 FRAME); 329:490 TEXT
├─ Search: 329:491 RECT box; 329:493 FRAME ikon; 329:492 TEXT
├─ Group 4 (329:535, GROUP 998×140; 13 child): label 329:537/538/541;
│  kotak nilai 329:542/543/545; nilai 329:546/547/549; panah 329:550/552/554
├─ Group 1 (329:495, GROUP 996×131; 6 child): teks 329:497, panah 329:502, dst.
├─ Group 5 (330:566, GROUP 996×131; 6 child): teks 330:568, panah 330:573, dst.
├─ 329:533 FRAME 18×18 (0 child, hanya hidden fill #ffffff)
└─ Tombol: 329:556 RECT 159×57 #0c6b53; 329:557 TEXT Tampilkan; 329:558 VECTOR
```

## 4. Inventaris Komponen Non-Teks (99 Node) (C)

> Seluruh **22 node `TEXT`** dirinci pada §5. Bagian ini memuat **99 node non-teks** = root 1 + 27 child langsung non-teks + 71 internal.

### 4.1 INSTANCE (2)

| Node ID | Nama komponen | Ukuran | Induk | Child |
|---|---|---|---|---|
| `329:443` | qlementine-icons:user-16 | 61×55 | `329:441` | 2 |
| `329:480` | qlementine-icons:user-16 | 49×48 | `329:441` | 2 |

### 4.2 FRAME (30 - termasuk root)

| Node ID | Nama | Ukuran | Induk | Child |
|---|---|---|---|---|
| `329:441` | Desktop - 35 | 1440×1024 | - | 41 |
| `329:444` | icon-park-solid:round | 69×69 | `329:441` | 1 |
| `329:448` | lucide:text-align-justify | 54×54 | `329:441` | 1 |
| `329:453` | boxicons:dashboard-alt-filled | 46×46 | `329:441` | 4 |
| `329:465` | eos-icons:storage-class | 41×41 | `329:441` | 1 |
| `329:467` | fluent:conference-room-24-filled | 36×36 | `329:441` | 1 |
| `329:469` | ant-design:schedule-filled | 36×36 | `329:441` | 1 |
| `329:471` | fluent-mdl2:c-r-m-report | 29×29 | `329:441` | 1 |
| `329:473` | basil:logout-solid | 37×37 | `329:441` | 2 |
| `329:478` | weui:arrow-outlined | 23×46 | `329:441` | 1 |
| `329:481` | akar-icons:bell | 40×40 | `329:441` | 1 |
| `329:486` | icon-park-solid:round | 99×99 | `329:441` | 2 |
| `329:488` | akar-icons:arrow-right | 48×48 | `329:486` | 1 |
| `992:122` | icon-park-solid:round | 99×99 | `329:441` | 2 |
| `992:124` | akar-icons:arrow-right | 48×48 | `992:122` | 1 |
| `329:498` | icon-park-solid:round | 94.63×94.63 | `329:495` | 2 |
| `329:500` | fa-solid:chalkboard-teacher | 44.92×35.94 | `329:498` | 1 |
| `329:502` | weui:arrow-outlined | 31.54×63.08 | `329:495` | 1 |
| `329:504` | andrsrxn:calendar-days | 17.20×17.20 | `329:495` | 1 |
| `329:510` | akar-icons:clock | 16.25×16.25 | `329:495` | 1 |
| `330:569` | icon-park-solid:round | 94.63×94.63 | `330:566` | 2 |
| `330:571` | fa-solid:chalkboard-teacher | 44.92×35.94 | `330:569` | 1 |
| `330:573` | weui:arrow-outlined | 31.54×63.08 | `330:566` | 1 |
| `330:575` | andrsrxn:calendar-days | 17.20×17.20 | `330:566` | 1 |
| `330:581` | akar-icons:clock | 16.25×16.25 | `330:566` | 1 |
| **`329:533`** | boxicons:user-filled | 18×18 | `329:441` | **0 (tanpa child)** |
| `329:550` | weui:arrow-outlined | 18×36 | `329:535` | 1 |
| `329:552` | weui:arrow-outlined | 18×36 | `329:535` | 1 |
| `329:554` | weui:arrow-outlined | 18×37 | `329:535` | 1 |
| `329:493` | basil:search-outline | 41×41 | `329:441` | 1 |

### 4.3 GROUP (8) - nama sesuai node

| Node ID | Nama | Ukuran | Induk | Child |
|---|---|---|---|---|
| `329:482` | Group | 26.67×33.33 | `329:481` | 2 |
| `329:495` | Group 1 | 996×131 | `329:441` | 6 |
| `329:505` | Group | 12.89×14.11 | `329:504` | 4 |
| `329:511` | Group | 13.54×13.54 | `329:510` | 2 |
| `330:566` | Group 5 | 996×131 | `329:441` | 6 |
| `330:576` | Group | 12.89×14.11 | `330:575` | 4 |
| `330:582` | Group | 13.54×13.54 | `330:581` | 2 |
| `329:535` | Group 4 | 998×140 | `329:441` | 13 |

### 4.4 FRAME 329:533 (0 child)

- Nama **`boxicons:user-filled`**, FRAME 18×18 di `(572,595)`, `visible: true`.
- Satu-satunya fill: `#ffffff` dengan `visible:false` (hidden fill).
- Tanpa child - ikon kosong yang terlihat tetapi tidak menggambar isi.

### 4.5 Hidden fill #ffffff: 31 node (29 FRAME + 2 INSTANCE)

- INSTANCE (2): `329:443, 329:480`
- FRAME (29): `329:444, 329:448, 329:453, 329:465, 329:467, 329:469, 329:471, 329:473, 329:478, 329:481, 329:486, 329:488, 992:122, 992:124, 329:498, 329:500, 329:502, 329:504, 329:510, 330:569, 330:571, 330:573, 330:575, 330:581, 329:533, 329:550, 329:552, 329:554, 329:493`
- Root `329:441` tidak termasuk (fill `#f9fafc`).

## 5. Tipografi dan Seluruh Teks (22 Node `TEXT`) (D)

### 5.1 Aturan global

- **Font family**: Poppins untuk 19 teks - **SemiBold 18**, **Medium 1**; **3 teks tanpa `fontName`** (`329:490`, `329:497`, `330:568`).
- **Font size**: 16 (2), 18 (6), 21 (7), 24 (1), 25 (1); **tidak dikembalikan (5)**: `329:447`, `329:477`, `329:490`, `329:497`, `330:568`.
- **Line height**: AUTO 16; PIXELS 6 (`329:537`, `329:538`, `329:541`, `329:546`, `329:547`, `329:549`).
- **Letter spacing**: PERCENT 0 untuk 22.
- **Text auto resize**: NONE 16; HEIGHT 6 (`329:490`, `329:537`, `329:538`, `329:546`, `329:547`, `329:549`).
- **Alignment**: `textAlign` tidak dikembalikan untuk 22/22.
- **Fill teks**: `#182433` (11), `#ffffff` (10), `#647182` (1).
- Total karakter: **326**.

### 5.2 Seluruh teks (root-local)

**Sidebar (9 teks)**

| Node ID | Teks | Kar. | Font | Ukuran | Warna | Box (x,y; W×H) |
|---|---|---:|---|---:|---|---|
| 329:446 | `TQA Darussalam` | 14 | SemiBold | 25 | #ffffff | (74,188); 246×52 |
| 329:447 | `Admin\nwellyzahra@gmail.com` | 26 | SemiBold | — | #ffffff | (108,248); 218×79 |
| 329:452 | `Dashboard` | 9 | SemiBold | 21 | #ffffff | (108,346); 246×52 |
| 329:459 | `Kelola User` | 11 | SemiBold | 21 | #ffffff | (110,422); 246×52 |
| 329:460 | `Mata Pelajaran` | 14 | SemiBold | 21 | #ffffff | (112,491); 246×52 |
| 329:461 | `Kelola kelas` | 12 | SemiBold | 21 | #ffffff | (108,562); 246×52 |
| 329:462 | `Kelola Jadwal` | 13 | SemiBold | 21 | #ffffff | (108,638); 246×52 |
| 329:463 | `Laporan` | 7 | SemiBold | 21 | #ffffff | (108,704); 246×52 |
| 329:464 | `Logout` | 6 | SemiBold | 21 | #ffffff | (110,773); 246×52 |

**Topbar, heading, search, tombol (5 teks)**

| Node ID | Teks | Kar. | Font | Ukuran | Warna | Box |
|---|---|---:|---|---:|---|---|
| 329:476 | `Kamis, 15 Oktober  2026` | 23 | SemiBold | 24 | #182433 | (393,47); 297×38 |
| 329:477 | `Admin\nwellyzahra@gmail.com` | 26 | SemiBold | — | #182433 | (1152,26); 218×79 |
| 329:490 | `Nilai Santri\nKelola dan Lihat Data Nilai Santri` | 47 | — | — | #182433 | (493,137); 487×78 |
| 329:492 | `Cari Kelas...` | 13 | Medium | 16 | #647182 | (1001,323); 181×23 |
| 329:557 | `Tampilkan` | 9 | SemiBold | 16 | #ffffff | (1293,323); 95×30 |

**Baris data (2 teks)**

| Node ID | Teks | Kar. | Font | Ukuran | Warna | Box |
|---|---|---:|---|---:|---|---|
| 329:497 | `MUTAWASSIT A   \n2026\nGanjil\n` | 28 | — | — | #182433 | (606.58,442.62); 295.80×89.22 |
| 330:568 | `MUTAWASSIT B   \n2026\nGanjil\n` | 28 | — | — | #182433 | (606.58,595.62); 295.80×89.22 |

**Kartu info (6 teks)**

| Node ID | Teks | Kar. | Font | Ukuran | Warna | Box |
|---|---|---:|---|---:|---|---|
| 329:537 | `Kelas` | 5 | SemiBold | 18 | #182433 | (429,276); 316×28 |
| 329:538 | `Tahun` | 5 | SemiBold | 18 | #182433 | (650,276); 162×28 |
| 329:541 | `Semester` | 8 | SemiBold | 18 | #182433 | (790,276); 162×30 |
| 329:546 | `Mutawassit A` | 12 | SemiBold | 18 | #182433 | (438,322); 196×28 |
| 329:547 | `2026` | 4 | SemiBold | 18 | #182433 | (657,322); 90×28 |
| 329:549 | `Ganjil` | 6 | SemiBold | 18 | #182433 | (794,322); 94×28 |

### 5.3 Ringkasan teks

| Font | Jumlah | Ukuran | Jumlah | Warna | Jumlah |
|---|---|---|---|---|---|
| Poppins SemiBold | 18 | 16 | 2 | #182433 | 11 |
| Poppins Medium | 1 | 18 | 6 | #ffffff | 10 |
| Tidak tersedia | 3 | 21 | 7 | #647182 | 1 |
| | | 24 | 1 | | |
| | | 25 | 1 | | |
| | | Tidak tersedia | 5 | | |

### Verifikasi konsistensi

- 9 + 5 + 2 + 6 = **22 teks** = 22 node TEXT (14 langsung root + 8 internal).
- Total karakter = **326** = totalChars.
- 1 root + 41 child langsung + 79 internal = **121** = jumlah kolom Total distribusi tipe = jumlah seluruh bucket kedalaman (1+41+48+17+14).

## 6. Warna dan Seluruh Properti Visual (E)

### 6.1 Fill per warna

| Warna | Total | Visible | Hidden | Node (untuk yang dipakai 1-2 node) |
|---|---:|---:|---:|---|
| #ffffff | 63 | 32 | 31 | - |
| #182433 | 11 | 11 | 0 | - |
| #465362 | 6 | 6 | 0 | - |
| #0c6b53 | 6 | 6 | 0 | - |
| #e5f4f1 | 2 | 2 | 0 | `329:487` (induk `329:486`), `992:123` (induk `992:122`) |
| #647182 | 1 | 1 | 0 | `329:492` (induk `329:441`) |
| #2dd4c0 | 1 | 1 | 0 | `329:451` (induk `329:441`) |
| #dce2e7 | 1 | 1 | 0 | `329:485` (induk `329:441`) |
| #f9fafc | 1 | 1 | 0 | `329:441` (root) |
| **Total SOLID** | **92** | | | |
| IMAGE (`329:450`) | **1** | 1 | 0 | `329:450` image 6 |
| **Total fill** | **93** | | | |

### 6.2 Stroke (20 entri)

| Warna | Weight | Jumlah | ID |
|---|---:|---|---|
| #ffffff | 2 | 1 | 329:445 |
| #ffffff | 5 | 1 | 329:449 |
| #dce2e7 | 1 | 7 | 329:496, 330:567, 329:536, 329:542, 329:543, 329:545, 329:491 |
| #0c6b53 | 1 | 1 | 329:556 |
| #465362 | 1.5 | 6 | 329:507, 329:508, 329:509, 330:578, 330:579, 330:580 |
| #465362 | 2 | 4 | 329:512, 329:513, 330:583, 330:584 |

### 6.3 Radius, shadow, opacity

- **Radius**: **121 node** = `0` (70) + `5` (2) + `7` (1) + `10` (5) + `30` (2) + **tanpa atribut** (41).
- **Shadow**: `#61b55c80` r4 opacity 0.5 offset (0,4) pada **3 node**: `329:496`, `330:567`, `329:536`.
- **Opacity non-1**: `329:506`, `330:577` = **0.2** (vector ikon kalender); paint opacity: tidak ada.

### 6.4 Kontras terhitung

| Pasangan | Rasio | Konteks |
|---|---:|---|
| #ffffff / #2dd4c0 | **1.86:1** | highlight `329:451`, label `329:463` - **gagal** 3:1/4.5:1 |
| #ffffff / #0c6b53 | 6.47:1 | `Tampilkan` `329:557` di tombol `329:556` (padding teks **56/16/8/11**) |
| #182433 / #ffffff | 15.68:1 | label `329:537` di latar `329:536` |
| #647182 / #ffffff | 4.97:1 | search `329:492` di box `329:491` |

### 6.5 Perbandingan palet status

**Tidak ada chip status** di frame ini: tidak ada fill `#e6f8ec` atau `#fee2e2` (juga tidak ada `#fef3c7`/`#e4efff`). Palet admin `#e6f8ec`/`#096147` dan `#fee2e2`/`#a51f23` **tidak muncul**; palet frame brand/neutral saja (`#0c6b53`, `#2dd4c0`, `#e5f4f1`, `#465362`, `#647182`, `#dce2e7`, `#ffffff`, `#182433`, `#f9fafc`) + shadow.

### Verifikasi konsistensi

- Fill: 9 warna = **92 solid** + 1 IMAGE = 93.
- Radius: 70+2+1+5+2+41 = **121** = jumlah node.
- INSTANCE 2, GROUP 8, FRAME 30 = distribusi tipe Tahap 1.
- Hidden fill 31 = 29 FRAME + 2 INSTANCE.
- Teks: 16 AUTO + 6 PIXELS = 22; 16 NONE + 6 HEIGHT = 22.
- Stroke: 1+1+7+1+6+4 = 20.

## 7. Posisi, Ukuran, Alignment, dan Overflow (F)

**Rumus konversi (satu kalimat):** root-local(n) = x/y FigCraft apa adanya + offset ancestor FRAME/INSTANCE saja (GROUP dilewati) - sidebar flat (`Rectangle 104` `329:442` di `(-22,-20)` child langsung root); halaman = (14483 + x, 1423 + y).

### 7.1 Sidebar flat
- Latar `329:442`: `(-22,-20)` 380×1110 → keluar **kiri 22, atas 20, bawah 66** (tepi bawah 1090 vs 1024).
- Highlight `329:451`: `(-9,685)` 345×71 → keluar kiri **9**.
- Label `Laporan` `329:463`: `(108,704)` 246×52 → kanan **354** vs **336** = overflow **18 px**; bawah **756** = **756** → **0**; pusat **dx 67.5, dy 9.5**.
- Pitch 7 label menu: **76/69/71/76/66/69**.
- Ikon per menu: Dashboard 46×46 (cx 57) · Kelola User 46×35 vector (60) · Mata Pelajaran 41×41 (59.5) · Kelola kelas 36×36 (60) · Kelola Jadwal 36×36 (61) · Laporan 29×29 (65.5) · Logout 37×37 (61.5) → **pusat x 57..65.5, rentang 8.5**; dCy 9.5-13.5.

### 7.2 Logo
- Frame `329:444`: `(133,111)` 69×69; image `329:450`: `(119,103)` 98×63 → overlap **69×55**.

### 7.3 Topbar
- Pusat y: user `329:480` 57 · bell `329:481` 58 · akun `329:477` 65.5 · tanggal `329:476` 66 · panah `329:478` 71 → rentang **14 px**.
- Panah `329:478`: `(1425,48)` 23×46 → kanan 1448, keluar root **8 px**; vector `329:479`: keluar frame **9.0465/14.2983**, root **17.046**.

### 7.4 Divider
- `329:485`: `(358,115)` 1082×2 → tepi kanan **1440** (tepat).

### 7.5 Heading
- `329:486` dan `992:122`: keduanya 99×99 di `(393,130)` → **overlap 9801 px²**; vector `#e5f4f1` 82.5×82.5 di posisi sama.
- Teks `329:490`: `(493,137)` 487×78 → gap x **1 px**.

### 7.6 Search dan tombol Tampilkan
- Search box `329:491`: `(920,310)` 296×51; ikon `329:493`: `(931,315)` 41×41 (padding kiri **11**); teks `329:492`: `(1001,323)` 181×23 (padding kiri **81**).
- Tombol `329:556`: `(1237,307)` 159×57 → **21 px** di kanan search; teks `329:557`: `(1293,323)` 95×30 → padding **kiri 56 / atas 16 / kanan 8 / bawah 11**; vector `329:558`: `(1252,323)` 22×25 → padding kiri **15**.

### 7.7 Kartu info (`Group 4`)
- Label `Kelas` (429,276) 316×28 · `Tahun` (650,276) 162×28 · `Semester` (790,276) 162×30 → **overlap label**: `329:537`×`329:538` = **95×28**; `329:538`×`329:541` = **22×28**.
- Kotak nilai: `329:542` (427,310) 210×51 · `329:543` (645,310) 126×51 · `329:545` (782,310) 124×51; nilai di dalam kotaknya.
- **Panah vs kotak nilai**:

| Panah | Kotak | Overlap x | Sisa di luar kanan | Mulai vs tepi kanan kotak | Overflow bawah (y 361) |
|---|---|---:|---:|---:|---:|
| 329:550 | 329:542 | **3** | **15** | **-3** | **2** |
| 329:552 | 329:543 | **6** | **12** | **-6** | **2** |
| 329:554 | 329:545 | **0** | **18** | **0** (tepat di tepi 906) | **3** |

- Panah `329:554` (906..924 × 327..364) **overlap search box** `329:491` (920..1216 × 310..361) = **4×34**.

### 7.8 Dua kartu baris
- `Group 1` `329:495`: `(408,417)` 996×131; `Group 5` `330:566`: `(408,570)` 996×131 → **dx 0, dy 153**; teks `329:497` vs `330:568` juga **dx 0, dy 153** (sejajar satu sama lain).
- Kesejajaran dengan elemen lain: group x **408** vs kartu info x **404** → **+4 px**; kanan **1404** vs **1402** → **+2**; vs tombol Tampilkan kanan **1396** → group **8 px** lebih kanan.
- Teks `329:497`/`330:568` = `MUTAWASSIT A   ` (tiga spasi akhir sebelum newline) + newline akhir.

### 7.9 Semua panah weui

| Panah | Ukuran | Induk | Overflow vector |
|---|---|---|---|
| 329:478 | 23×46 | root | 9.0465 / 14.2983 |
| 329:502 | 31.54×63.08 | 329:495 | 12.41 / 19.61 |
| 330:573 | 31.54×63.08 | 330:566 | 12.41 / 19.61 |
| 329:550 | 18×36 | 329:535 | 7.08 / 11.19 |
| 329:552 | 18×36 | 329:535 | 7.08 / 11.19 |
| 329:554 | 18×37 | 329:535 | 7.08 / 11.5 |

Varian ukuran: **23×46, 31.54×63.08, 18×36, 18×37**.

## 8. Temuan Terkonfirmasi dari Metadata (14 Temuan) (G)

Total temuan **Desktop - 35 = 14** (`T-01`–`T-14`; **P1 = 1, P2 = 3, P3 = 10**).

**Konfirmasi 11 pola sistemik:**

| Pola | Ada? | Node ID / angka | Prio |
|---|---|---|---|
| 1. Panah topbar ter-clip | **ADA** (T-02) | `329:478`/`329:479`; frame keluar root 8; vector 9.0465/14.2983, root 17.046 | P2 |
| 2. Highlight menu aktif 1.86:1 | **ADA** (T-01) | `329:451`/`329:463`; 1.86:1; kanan 18/bawah 0; dx 67.5/dy 9.5 | P1 |
| 3. Sidebar/highlight keluar root | **ADA** (T-04) | `329:442` kiri 22/atas 20/bawah 66; `329:451` kiri 9 | P2 |
| 4. Ikon sidebar tidak seragam | **ADA** (T-05) | ukuran 29-46 + vector 46×35; pusat x 57..65.5 (rentang 8.5); pitch 66-76; dCy 9.5-13.5 | P3 |
| 5. Hidden fill putih | **ADA** (T-06) | 31 node (29 FRAME + 2 INSTANCE) | P3 |
| 6. Logo image + frame overlap | **ADA** (T-07) | `329:444`/`329:450`; overlap **69×55** | P3 |
| 7. Topbar tidak sejajar vertikal | **ADA** (T-08) | pusat y 57-71, rentang 14 | P3 |
| 8. Vector panah melewati frame induk | **ADA** (T-03) | 23×46 `329:479`: 9.05/14.3; 31.54×63.08 `329:503`/`330:574`: 12.41/19.61; 18×36 `329:551`/`329:553`: 7.08/11.19; 18×37 `329:555`: 7.08/11.5 | P2 |
| 9. Divider tabel keluar kartu | **-** | tidak ada tabel dengan divider; hanya divider header `329:485` yang berakhir tepat 1440 | - |
| 10. Pagination kotak duplikat/kosong | **-** | tidak ada node pagination di 121 node | - |
| 11. Palet status tidak konsisten | **-** | tidak ada chip status berwarna | - |

| ID | Prio | Temuan | Bukti Node ID dan angka |
|---|---|---|---|
| T-01 | **P1** | Highlight menu aktif 1.86:1; label melewati highlight 18 px. *(pola 2)* | `329:451` #2dd4c0 345×71; `329:463` putih 246×52; **1.86:1**; kanan **18**, bawah 0; dx 67.5/dy 9.5. |
| T-02 | **P2** | Panah topbar keluar root. *(pola 1)* | `329:478` kanan 1448 (**8**); `329:479` root 17.046. |
| T-03 | **P2** | Vector panah melewati frame induk. *(pola 8)* | 23×46: 9.05/14.3; 31.54×63.08 ×2: **12.41/19.61**; 18×36 ×2: 7.08/11.19; 18×37: **7.08/11.5**. |
| T-04 | **P2** | Sidebar/highlight keluar root. *(pola 3)* | `329:442` 380×1110 di (-22,-20) → kiri **22**, atas **20**, bawah **66**; `329:451` kiri **9**. |
| T-05 | **P3** | Ikon/label sidebar tidak seragam. *(pola 4)* | 46/41/36/36/29/37 + vector 46×35; pusat x rentang **8.5**; pitch 66-76; dCy 9.5-13.5. |
| T-06 | **P3** | 31 hidden fill #ffffff. *(pola 5)* | 29 FRAME + 2 INSTANCE; root tidak termasuk. |
| T-07 | **P3** | Logo image dan frame beririsan. *(pola 6)* | overlap **69×55** (`329:444` vs `329:450`). |
| T-08 | **P3** | Topbar tidak sejajar vertikal. *(pola 7)* | pusat y 57/58/65.5/66/71; rentang **14**. |
| T-09 | **P3** | *(baru)* Ikon tanpa isi. | `329:533` FRAME `boxicons:user-filled` 18×18 di (572,595): `visible: true`, **0 child**, satu-satunya fill `#ffffff` `visible:false`. |
| T-10 | **P3** | *(baru)* Dua FRAME ikon heading identik bertumpuk. | `329:486` dan `992:122`, keduanya 99×99 di (393,130) → overlap **9801 px²**. |
| T-11 | **P3** | *(baru)* Label kartu info bertumpuk. | `329:537` (429..745) × `329:538` (650..812) = **95×28**; `329:538` × `329:541` (790..952) = **22×28**. |
| T-12 | **P3** | *(baru)* Panah tidak konsisten terhadap kotak nilai. | `329:550`×`329:542`: overlap **3**, luar kanan **15**, mulai **-3**, bawah **2**; `329:552`×`329:543`: **6/12/-6/2**; `329:554`×`329:545`: **0/18/0/3**. |
| T-13 | **P3** | *(baru)* Kartu baris tidak sejajar dengan kartu info. | `Group 1` x **408** vs kartu info x **404** → **+4 px**; kanan **1404** vs **1402** → **+2**; vs tombol Tampilkan kanan **1396** → **8 px** lebih kanan. |
| T-14 | **P3** | *(baru)* Panah menimpa search box. | `329:554` (906..924 × 327..364) overlap `329:491` (920..1216 × 310..361) = **4×34**. |

**Rekap prioritas T: P1 = 1 (T-01); P2 = 3 (T-02-T-04); P3 = 10 (T-05-T-14). Total 14.**

## 9. Potensi Masalah Visual dan Konfirmasi Konten (H, J)

### 9.1 Potensi Masalah Visual yang Belum Diverifikasi (14 Potensi) (H)

| ID | T | Prio | Potensi masalah visual | Belum terverifikasi karena |
|---|---|---|---|---|
| V-01 | T-01 | **P1** | Label `Laporan` pudar di highlight teal (1.86:1) dan melewati highlight 18 px kanan | Tidak ada render; overlap bbox bukan bukti glyph bertabrakan |
| V-02 | T-02 | **P2** | Panah topbar tampak terpotong: frame `329:478` berakhir 8 px di luar root | Clipping piksel belum diperiksa |
| V-03 | T-03 | **P2** | Ujung vector panah tampak ter-clip (empat ukuran varian) | Clipping vector belum diperiksa |
| V-04 | T-04 | **P2** | Tepi sidebar (kiri 22/atas 20/bawah 66) dan kiri highlight (9) tampak terpotong | Hasil potongan butuh render |
| V-05 | T-05 | **P3** | Ikon menu sidebar tampak tidak membentuk kolom seragam (pusat x rentang 8.5) | Kesejajaran optis belum diperiksa |
| V-06 | T-06 | **P3** | 31 hidden fill putih - **tidak dirender di Figma**; hanya risiko ekspor/implementasi | Hidden fill tidak tampil di render Figma; perilaku ekspor/implementasi belum diuji |
| V-07 | T-07 | **P3** | Logo tampak ganda/bergeser (overlap 69×55) | Isi IMAGE `329:450` tidak tersedia; render belum diperiksa |
| V-08 | T-08 | **P3** | Item topbar tampak tidak sejajar vertikal (57-71) | Persepsi optis butuh render |
| V-09 | T-09 | **P3** | Ikon `329:533` tampak sebagai slot kosong - potensi area ikon tanpa isi | Fill hidden sehingga di Figma tidak menggambar apa pun; render belum diperiksa |
| V-10 | T-10 | **P3** | Dua frame ikon heading identik bertumpuk di (393,130) - potensi ikon saling menutupi (9801 px²) | Tanpa render tidak bisa dipastikan mana yang tampak di atas |
| V-11 | T-11 | **P3** | Label kartu info berpotensi menabrak area (95×28 dan 22×28) | Bbox teks adalah line box, bukan batas glyph; `textAlign` tidak tersedia |
| V-12 | T-12 | **P3** | Panah nilai berpotensi tidak sejajar dengan kotak nilainya (overlap 3/6/0; sisa 15/12/18; bawah 2/2/3) | Posisi bbox terverifikasi; tampilan panah-vs-kotak belum diperiksa lewat render |
| V-13 | T-13 | **P3** | Kartu baris berpotensi tampak tidak sejajar dengan kartu info (dx 4, kanan +2) dan melewati tombol Tampilkan 8 px | Selisih kecil; render belum diperiksa |
| V-14 | T-14 | **P3** | Panah `329:554` berpotensi menimpa search box (overlap 4×34) | Bbox terverifikasi; tampilan belum diperiksa lewat render |

**Rekap prioritas V: P1 = 1 (V-01); P2 = 3 (V-02-V-04); P3 = 10 (V-05-V-14). Total 14.**

### 9.2 Perlu Konfirmasi Konten (7 Butir: J.1–J.7) (J)

#### J.1 Hari vs tanggal
- Topbar `Kamis, 15 Oktober  2026` (`329:476`): 15 Okt 2026 = **Kamis** - konsisten.
- Tidak ada tanggal lain di 22 teks (baris hanya memuat tahun `2026` dan semester `Ganjil`).

#### J.2 Duplikat
- Dua ikon heading identik (`329:486`, `992:122`) - overlap penuh 99×99.
- Dua baris kartu identik kecuali nama kelas (`329:497` `MUTAWASSIT A`, `330:568` `MUTAWASSIT B`; keduanya `2026 / Ganjil`).

#### J.3 Data
- Kartu info hanya menyebut `Mutawassit A` (`329:546`), tetapi baris data juga memuat `MUTAWASSIT B` (`330:568`).
- Kolom `Tahun` (`2026`) dan `Semester` (`Ganjil`) muncul di kartu info dan di kedua baris.

#### J.4 Typo/spasi ganda/spasi akhir/kapitalisasi
- `Kamis, 15 Oktober  2026` - spasi ganda (`329:476`).
- `MUTAWASSIT A   ` - **tiga spasi akhir** sebelum newline + newline akhir (`329:497`, `330:568`).
- `Kelola kelas` (`329:461`) - huruf kecil.
- `Cari Kelas...` - titik tiga literal (`329:492`).

#### J.5 Akun
- `Admin\nwellyzahra@gmail.com` di topbar `329:477` dan sidebar `329:447` - **konsisten** (teks identik 26 karakter; warna #182433 vs #ffffff).

#### J.6 State UI
- Panah: 6 frame weui (1 × 23×46 topbar, 2 × 31.54×63.08 di baris, 2 × 18×36 + 1 × 18×37 di kartu info) - satu state statis, tidak ada hover/disabled/pressed, tidak ada `visible:false`.
- Search `329:491` + placeholder; tombol `Tampilkan` `329:556` satu state.
- **Ikon kosong `329:533`**: FRAME 18×18 `visible: true` tetapi 0 child dan hanya hidden fill - di Figma tidak menggambar apa pun.

#### J.7 Ruang kosong terhadap batas root (1440×1024)
- Sidebar: kiri **22**, atas **20**, bawah **66**; highlight kiri **9**; panah topbar kanan **8**.
- Tepi kanan elemen: kartu baris **1404** (36 dari root), kartu info **1402** (38), tombol Tampilkan **1396** (44), search **1216** (224).
- Bawah: `Group 5` berakhir **701** → **323 px** ke bawah root.

**Verifikasi konsistensi:** 14 T (P1=1, P2=3, P3=10) ↔ 14 V (P1=1, P2=3, P3=10) ↔ 7 butir J (`J.1`-`J.7`).

## 10. Keterbatasan Pemeriksaan dan Informasi yang Tidak Diperoleh (I)

- **Node gagal: 0** dari **121 node**. Tidak ada timeout.
- **textAlign**: tidak dikembalikan untuk **22/22** teks: `329:446, 329:447, 329:452, 329:459, 329:460, 329:461, 329:462, 329:463, 329:464, 329:476, 329:477, 329:490, 329:492, 329:557, 329:497, 330:568, 329:537, 329:538, 329:541, 329:546, 329:547, 329:549`.
- **fontSize**: tidak tersedia untuk 5 node - `329:447`, `329:477`, `329:490`, `329:497`, `330:568`.
- **fontName**: tidak tersedia untuk 3 node - `329:490`, `329:497`, `330:568`.
- **lineHeight** AUTO 16 / PIXELS 6; **textAutoResize** NONE 16 / HEIGHT 6.
- **reactions/prototype**, **componentId** (2 INSTANCE: `329:443`, `329:480`), **layoutMode/constraints**, dan **rotation panah** tidak dikembalikan.
- **Isi IMAGE** `329:450`: fill hanya `{type, visible, opacity}`.
- **Alur dengan Desktop - 16** (`88:2801`): perbandingan hanya struktur/teks (121 vs 157 node; 22 vs 71 teks) - alur/prototype antar halaman tidak tersedia.
- **Butuh render**: clipping visual, tabrakan glyph, keterbacaan, urutan z (termasuk duplikat), hasil shadow, perilaku hidden fill, isi image.

## 11. Rekap, Matriks Prioritas, Rekomendasi, dan Kesimpulan

### 11.1 Rekap jumlah temuan

- **Node unik**: **121 node** (1 root + 41 child langsung + 79 internal); **22 node `TEXT`** (326 karakter); **39 node berchild**; **0 node gagal dibaca**.
- **Temuan terkonfirmasi dari metadata**: **14** (`T-01`–`T-14`; P1 = 1, P2 = 3, P3 = 10).
- **Potensi masalah visual belum diverifikasi**: **14** (`V-01`–`V-14`; P1 = 1, P2 = 3, P3 = 10).
- **Total temuan + potensi visual**: **28**.
- **Perlu konfirmasi konten**: **7 butir** (`J.1`–`J.7`).
- **Total butir audit**: **35** (14 temuan metadata + 14 potensi visual + 7 konfirmasi konten).

### 11.2 Matriks prioritas

| Prioritas | Temuan terkonfirmasi | Potensi visual | Total | Fokus |
|---|---:|---:|---:|---|
| **P0** | 0 | 0 | 0 | Tidak ada temuan yang terbukti kritis/blocking. |
| **P1** | 1 (`T-01`) | 1 (`V-01`) | 2 | Kontras menu aktif 1.86:1 dan label keluar highlight. |
| **P2** | 3 (`T-02`–`T-04`) | 3 (`V-02`–`V-04`) | 6 | Panah topbar/vector, sidebar/highlight. |
| **P3** | 10 (`T-05`–`T-14`) | 10 (`V-05`–`V-14`) | 20 | Ikon sidebar, hidden fill, logo, topbar, ikon kosong, heading duplikat, label overlap, panah vs kotak nilai, kesejajaran baris, panah vs search. |
| **Total** | **14** | **14** | **28** | |

### 11.3 Urutan rekomendasi verifikasi/perbaikan

1. **Render visual lebih dulu (P1)** - menu aktif `Laporan` (`T-01`).
2. **Perbaiki kontras menu aktif (P1)** - teks `329:463`/highlight `329:451`; selaraskan label (kanan 18 px).
3. **Rapikan P2** - panah topbar (`T-02`), vector overshoot empat varian (`T-03`), sidebar/highlight (`T-04`).
4. **Rapikan P3** - ikon sidebar (`T-05`), hidden fill (`T-06`), logo (`T-07`), topbar (`T-08`), ikon kosong (`T-09`), heading duplikat (`T-10`), label overlap (`T-11`), panah vs kotak nilai (`T-12`), kesejajaran baris (`T-13`), panah vs search (`T-14`).
5. **Konfirmasi konten (J.1–J.7)** sebelum desain dijadikan acuan final.

### 11.4 Kesimpulan status audit

- **Audit metadata: lengkap** - seluruh **121 node** berhasil dibaca. Total temuan metadata **14** (P1 = 1, P2 = 3, P3 = 10).
- **Audit visual: belum lengkap** - belum ada pemeriksaan screenshot/render; **14 potensi visual** tetap berstatus potensi.
- **Konten**: **7 butir** perlu konfirmasi.
- **Hubungan halaman**: `Desktop - 35` adalah halaman peran **Admin** (tujuh entri sidebar, aktif Laporan) berisi Nilai Santri; berbeda dari `Desktop - 16` (judul serupa, 157 node/71 teks). Bukan modal/state overlay, bukan kembaran.
- **Read-only**: tidak ada perubahan pada desain Figma, source code aplikasi, database, maupun commit Git. Dokumentasi audit disimpan di `docs/audit-figma/desktop-35.md`.
