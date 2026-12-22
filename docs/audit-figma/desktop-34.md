# Audit Desain Figma — Halaman Absensi Santri Admin (`Desktop - 34`)

> Audit dilakukan **read-only** menggunakan FigCraft pada channel **`design-1`**.
> File: **TQA Darussalam (Copy)** · Page: **Page 1** · Frame: **Desktop - 34** (`329:286`) · Tanggal audit: 2026-12-21 s.d. 2026-12-22.
> Tidak ada perubahan pada desain Figma, source code aplikasi, database, maupun Git.
> Pembacaan menggunakan `ping` dan `nodes(method: "get")`/`nodes(method: "get_batch")`. Screenshot/render visual belum diperiksa.
> Pemetaan bagian laporan: **A** = §1–2, **B** = §3, **C** = §4–5, **D** = §5, **E** = §6, **F** = §7, **G** = §8, **H** = §9.1, **I** = §10, **J** = §9.2.
> Konvensi koordinat: **root-local** (0..1440 × 0..1024) memakai `x`/`y` FigCraft apa adanya; anak GROUP **tidak** menambah offset GROUP, anak FRAME menambah posisi frame induknya.
> Rujukan halaman: `Desktop - 34` adalah halaman peran **Admin** (tujuh entri sidebar; menu aktif **Laporan**) berupa **halaman penuh baru**: heading, search, kartu info, dua kartu baris kelas, tombol Tampilkan, dan 7 panah dropdown. Pasangan kembar yang tercatat tetap hanya **Desktop - 16 & Desktop - 17**.

## 0. Langkah 0 — Rekonsiliasi Daftar Frame Page 1

Koneksi FigCraft channel **`design-1`** aktif (`connected: true`, latensi **4 ms**). Dokumen **TQA Darussalam (Copy)**, `Page 1` memiliki **32 frame top-level** bernama `Desktop - *`; seluruhnya **1440 × 1024**. Daftar frame mengacu pada `point.md`; audit ini membaca hanya node target `329:286`.

| No | Nama Frame | Node ID | Ukuran | Status sebelum/setelah audit Desktop - 34 |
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
| 30 | Desktop - 34 | `329:286` | 1440×1024 | Diaudit di dokumen ini |
| 31 | Desktop - 35 | `329:441` | 1440×1024 | Belum diaudit |
| 32 | Desktop - 36 | `359:134` | 1440×1024 | Belum diaudit |

**Rekap Langkah 0:**
- Total frame top-level di Page 1: **32**, semuanya `1440×1024`.
- Sudah diaudit sebelum dokumen ini: **29**.
- Setelah audit Desktop - 34: progres **30 dari 32 frame**.
- Frame berikutnya sesuai urutan Page 1: **Desktop - 35 (`329:441`)**, lalu **Desktop - 36 (`359:134`)**.
- **Desktop - 8, Desktop - 12, Desktop - 20, dan Desktop - 26 tidak ditemukan** di Page 1.

## 1. Identitas Frame dan Status Koneksi FigCraft (A)

| Pemeriksaan | Hasil |
|---|---|
| Channel | `design-1` (`connected: true`) |
| Koneksi | Ping FigCraft `connected: true`, latensi **4 ms** |
| Dokumen | `TQA Darussalam (Copy)` |
| Page | `Page 1` |
| Node root | `329:286`, nama `Desktop - 34`, tipe `FRAME` |
| Posisi root di page | `x=11350`, `y=1362` |
| Ukuran root | `1440 × 1024 px` |
| Fill root | `#f9fafc`, visible, opacity 1 |
| Corner radius root | `0` |
| `clipsContent` root | `true` |
| Effects root | Tidak ada |
| `visible: false` | **0 node** |
| Hidden fill | **32 node** (`#ffffff`, `visible:false` pada 30 FRAME + 2 INSTANCE) |
| Jumlah child langsung | **42 node** (14 `TEXT` + 28 non-teks) |
| Total node unik | **128 node** = 1 root + 42 child langsung + **85 internal** |
| Kedalaman maksimum | Level **4** |
| Distribusi kedalaman | depth 0 = 1; depth 1 = 42; depth 2 = 54; depth 3 = 17; depth 4 = 14 |
| Node gagal diperoleh | **0 node** — seluruh 128 node berhasil dibaca |

Distribusi tipe seluruh 128 node:

| Tipe | Total | Root | Langsung root | Internal |
|---|---:|---:|---:|---:|
| `FRAME` | 31 | 1 | 15 | 15 |
| `VECTOR` | 49 | 0 | 2 | 47 |
| `TEXT` | 25 | 0 | 14 | 11 |
| `RECTANGLE` | 13 | 0 | 6 | 7 |
| `GROUP` | 8 | 0 | 3 | 5 |
| `INSTANCE` | 2 | 0 | 2 | 0 |
| **Total** | **128** | **1** | **42** | **85** |

- **0 node** `visible:false`; respons root terdegradasi ke `standard`, 14 node subtree ter-truncate diresolusi ulang.
- Tidak ada `layoutMode`, `constraints`, `reactions`, `boundVariables`, atau referensi style yang dikembalikan.

## 2. Fungsi dan Isi Halaman (A)

`Desktop - 34` adalah halaman **Absensi Santri versi Admin** (frame terpisah dari `Desktop - 17` yang juga Absensi Santri). Berdasarkan data:

- **Peran**: Admin — `Admin` / `wellyzahra@gmail.com` (`329:292`, `329:322`); tujuh entri sidebar: Dashboard (329:297), Kelola User (329:304), Mata Pelajaran (329:305), Kelola kelas (329:306), Kelola Jadwal (329:307), Laporan (329:308), Logout (329:309). Menu aktif: **Laporan** (highlight `329:296` y 685..756).
- **Sidebar flat** - 22 elemen sidebar adalah child langsung root tanpa wrapper GROUP.
- **Heading** `329:335`: `Absensi Santri` / `Kelola dan Lihat Data Kehadiran Santri`.
- **Search** `329:336` + placeholder `Cari Kelas...` (`329:337`) + tombol `Tampilkan` (`329:406`/`329:407`).
- **Kartu info** `Group 4` (`329:386`): `Kelas Mutawassit A`, `Mata Pelajran Tahsin`, `Hari Senin`, `Semester Ganjil`.
- **Dua kartu baris**: `Group 1` (`329:340`) dan `Group 5` (`329:419`), teks `MUTAWASSIT A  - TAHSIN / Senin / 14.00 - 15.00 / Welly Zahra` dan `MUTAWASSIT B  - TAHSIN / Senin / 14.00 - 15.00 / Welly Zahra`.
- **Perbandingan dengan Desktop - 17 (`95:140`)**: shell sama (sidebar/topbar identik teks), tetapi konten berbeda - Desktop - 17 memiliki tabel `Daftar Absensi Santri` (78 teks) sedangkan Desktop - 34 hanya 25 teks dengan 2 kartu baris. **Bukan kembaran**; keduanya versi berbeda dari halaman Absensi Santri admin.
- **Bukan modal/state overlay**: seluruh 128 node dienumerasi; tidak ada scrim/backdrop atau container dialog.

## 3. Struktur Layout dan Hierarki Node (B)

### 3.1 Fakta struktur

- Root `329:286` memiliki **42 child langsung**: 22 elemen sidebar flat, 5 topbar (`329:321`, `329:322`, `329:323`, `329:325`, `329:326`), 1 divider (`329:330`), 2 ikon heading (`329:331`, `963:134` - keduanya 99×99 di (393,130)), 1 teks heading (`329:335`), 3 search (`329:336`, `329:337`, `329:338`), 3 group (`329:386` 17 child, `329:340` 6 child, `329:419` 6 child - bernama **Group 5**), 1 ikon user (`329:416`), 1 tombol latar (`329:406`), 1 teks tombol (`329:407`), 1 vector tombol (`329:408`), 1 panah (`329:409`).
- **25 node `TEXT`**: 14 child langsung root + 11 internal.
- **`Group 4` (`329:386`)**: GROUP 998×140; **17 child langsung**.
- **`Group 1` (`329:340`)** dan **`Group 5` (`329:419`)**: masing-masing GROUP 996×159 dengan **6 child langsung**.
- **2 INSTANCE** (`329:288` 61×55, `329:325` 49×48).
- **8 GROUP**: `329:386`, `329:340`, `329:419` di depth 1; `329:352`, `329:360`, `329:429`, `329:435` di kedalaman lebih dalam; `329:327` di dalam bell.
- **41 node yang memiliki child** (dari 128 node).
- **32 hidden fill** `#ffffff` (30 FRAME + 2 INSTANCE).
- Tidak ada Auto Layout, constraints, reactions, atau boundVariables yang dikembalikan.

### 3.2 Pengelompokan konseptual node

| Kelompok | Child langsung root |
|---|---:|
| Root frame | - |
| Sidebar flat | 22 |
| Topbar | 5 |
| Divider | 1 |
| Heading | 3 |
| Search | 3 |
| Kartu info `Group 4` | 1 |
| Kartu baris `Group 1`/`Group 5` | 2 |
| Ikon user 329:416 | 1 |
| Tombol Tampilkan | 3 |
| Panah 329:409 | 1 |
| **Total** | **42** |

### 3.3 Pohon hierarki ringkas

```text
Desktop - 34 (329:286, FRAME 1440×1024, clipsContent:true, 42 child langsung)
├─ Sidebar flat (22 child langsung root): 329:287 RECT latar 380×1110 di -22,-20;
│  329:288 INSTANCE user; 329:289 FRAME logo (→329:290); 329:295 RECT image;
│  329:291 brand TEXT; 329:292 akun TEXT; 329:293 FRAME hamburger (→329:294);
│  329:296 RECT highlight; 7 TEXT menu; 6 FRAME ikon + 329:303 VECTOR
├─ Topbar: 329:321 TEXT tanggal; 329:322 TEXT akun; 329:323 FRAME panah (→329:324);
│  329:325 INSTANCE user (+2); 329:326 FRAME bell (→329:327 GROUP →2)
├─ Divider: 329:330 RECT 1082×2
├─ Heading: 329:331 FRAME 99×99 (→329:332 VECTOR #e5f4f1, 329:333);
│  963:134 FRAME 99×99 duplikat (→963:135 VECTOR #e5f4f1, 963:136); 329:335 TEXT
├─ Search: 329:336 RECT box; 329:338 FRAME ikon; 329:337 TEXT
├─ Group 4 (329:386, GROUP 998×140; 17 child): 329:387 latar putih;
│  5 label (Kelas, Mata Pelajran, Hari ×2, Semester); 4 kotak nilai 329:392-329:395;
│  4 nilai; 3 panah 23×46 di dalam + 329:409 panah 23×46 di root
├─ Group 1 (329:340, GROUP 996×159; 6 child): latar, teks 329:342, ikon, panah 329:349, kalender, jam
├─ Group 5 (329:419, GROUP 996×159; 6 child): latar, teks 329:421, ikon, panah 329:426, kalender, jam
├─ 329:416 FRAME ikon user 18×18 (→329:417 VECTOR #000000)
├─ Tombol: 329:406 RECT 282×57 #0c6b53; 329:407 TEXT Tampilkan; 329:408 VECTOR
└─ Panah: 329:409 FRAME 23×46 (→329:410 VECTOR)
```

## 4. Inventaris Komponen Non-Teks (103 Node) (C)

> Seluruh **25 node `TEXT`** dirinci pada §5. Bagian ini memuat **103 node non-teks** = root 1 + 28 child langsung non-teks + 74 internal.

### 4.1 INSTANCE (2)

| Node ID | Nama komponen | Ukuran | Induk | Child |
|---|---|---|---|---|
| `329:288` | qlementine-icons:user-16 | 61×55 | `329:286` | 2 |
| `329:325` | qlementine-icons:user-16 | 49×48 | `329:286` | 2 |

### 4.2 FRAME (31 - termasuk root)

| Node ID | Nama | Ukuran | Induk | Child |
|---|---|---|---|---|
| `329:286` | Desktop - 34 | 1440×1024 | - | 42 |
| `329:289` | icon-park-solid:round | 69×69 | `329:286` | 1 |
| `329:293` | lucide:text-align-justify | 54×54 | `329:286` | 1 |
| `329:298` | boxicons:dashboard-alt-filled | 46×46 | `329:286` | 4 |
| `329:310` | eos-icons:storage-class | 41×41 | `329:286` | 1 |
| `329:312` | fluent:conference-room-24-filled | 36×36 | `329:286` | 1 |
| `329:314` | ant-design:schedule-filled | 36×36 | `329:286` | 1 |
| `329:316` | fluent-mdl2:c-r-m-report | 29×29 | `329:286` | 1 |
| `329:318` | basil:logout-solid | 37×37 | `329:286` | 2 |
| `329:323` | weui:arrow-outlined | 23×46 | `329:286` | 1 |
| `329:326` | akar-icons:bell | 40×40 | `329:286` | 1 |
| `329:331` | icon-park-solid:round | 99×99 | `329:286` | 2 |
| `329:333` | akar-icons:arrow-right | 48×48 | `329:331` | 1 |
| `963:134` | icon-park-solid:round | 99×99 | `329:286` | 2 |
| `963:136` | akar-icons:arrow-right | 48×48 | `963:134` | 1 |
| `329:338` | basil:search-outline | 41×41 | `329:286` | 1 |
| `329:343` | icon-park-solid:round | 94.63×94.63 | `329:340` | 2 |
| `329:345` | fa-solid:chalkboard-teacher | 44.92×35.94 | `329:343` | 1 |
| `329:349` | weui:arrow-outlined | 31.54×63.08 | `329:340` | 1 |
| `329:351` | andrsrxn:calendar-days | 17.20×17.20 | `329:340` | 1 |
| `329:359` | akar-icons:clock | 16.25×16.25 | `329:340` | 1 |
| `329:422` | icon-park-solid:round | 94.63×94.63 | `329:419` | 2 |
| `329:424` | fa-solid:chalkboard-teacher | 44.92×35.94 | `329:422` | 1 |
| `329:426` | weui:arrow-outlined | 31.54×63.08 | `329:419` | 1 |
| `329:428` | andrsrxn:calendar-days | 17.20×17.20 | `329:419` | 1 |
| `329:434` | akar-icons:clock | 16.25×16.25 | `329:419` | 1 |
| `329:416` | boxicons:user-filled | 18×18 | `329:286` | 1 |
| `329:400` | weui:arrow-outlined | 23×46 | `329:386` | 1 |
| `329:402` | weui:arrow-outlined | 23×46 | `329:386` | 1 |
| `329:404` | weui:arrow-outlined | 23×46 | `329:386` | 1 |
| `329:409` | weui:arrow-outlined | 23×46 | `329:286` | 1 |

**Tidak ada FRAME tanpa child** di frame ini.

### 4.3 GROUP (8)

| Node ID | Nama | Ukuran | Induk | Child |
|---|---|---|---|---|
| `329:327` | Group | 26.67×33.33 | `329:326` | 2 |
| `329:340` | Group 1 | 996×159 | `329:286` | 6 |
| `329:352` | Group | 12.89×14.11 | `329:351` | 4 |
| `329:360` | Group | 13.54×13.54 | `329:359` | 2 |
| `329:419` | Group 5 | 996×159 | `329:286` | 6 |
| `329:429` | Group | 12.89×14.11 | `329:428` | 4 |
| `329:435` | Group | 13.54×13.54 | `329:434` | 2 |
| `329:386` | Group 4 | 998×140 | `329:286` | 17 |

### 4.4 Hidden fill #ffffff: 32 node (30 FRAME + 2 INSTANCE)

- INSTANCE (2): `329:288, 329:325`
- FRAME (30): `329:289, 329:293, 329:298, 329:310, 329:312, 329:314, 329:316, 329:318, 329:323, 329:326, 329:331, 329:333, 963:134, 963:136, 329:338, 329:343, 329:345, 329:349, 329:351, 329:359, 329:422, 329:424, 329:426, 329:428, 329:434, 329:416, 329:400, 329:402, 329:404, 329:409`
- Root `329:286` tidak termasuk (fill `#f9fafc`).
- Hidden fill **tidak dirender di Figma**; ini hanya risiko ekspor/implementasi yang belum terverifikasi.

## 5. Tipografi dan Seluruh Teks (25 Node `TEXT`) (D)

### 5.1 Aturan global seluruh 25 teks

- **Font family**: Poppins untuk 22 teks - **SemiBold 21**, **Medium 1**; **3 teks tanpa `fontName`** (`329:335`, `329:342`, `329:421`).
- **Font size**: 16 (1), 18 (6), 20 (4), 21 (7), 24 (1), 25 (1); **tidak dikembalikan (5)**: `329:292`, `329:322`, `329:335`, `329:342`, `329:421`.
- **Line height**: `AUTO` 16; `PIXELS` 9 (`329:388`, `329:389`, `329:390`, `329:439`, `329:391`, `329:396`, `329:397`, `329:398`, `329:399`).
- **Letter spacing**: `PERCENT 0` untuk 25.
- **Text auto resize**: `NONE` 16; `HEIGHT` 9 (`329:335`, `329:388`, `329:389`, `329:390`, `329:439`, `329:396`, `329:397`, `329:398`, `329:399`; `329:391` = NONE).
- **Alignment**: `textAlign` tidak dikembalikan untuk 25/25.
- **Fill teks**: `#182433` (14), `#ffffff` (10), `#647182` (1).
- Total karakter: **409**.

### 5.2 Seluruh teks (root-local)

**Sidebar (9 teks)**

| Node ID | Teks | Kar. | Font | Ukuran | Warna | Box (x,y; W×H) |
|---|---|---:|---|---:|---|---|
| 329:291 | `TQA Darussalam` | 14 | SemiBold | 25 | #ffffff | (84,201); 246×52 |
| 329:292 | `Admin\nwellyzahra@gmail.com` | 26 | SemiBold | — | #ffffff | (108,254); 218×79 |
| 329:297 | `Dashboard` | 9 | SemiBold | 21 | #ffffff | (108,346); 246×52 |
| 329:304 | `Kelola User` | 11 | SemiBold | 21 | #ffffff | (110,422); 246×52 |
| 329:305 | `Mata Pelajaran` | 14 | SemiBold | 21 | #ffffff | (112,491); 246×52 |
| 329:306 | `Kelola kelas` | 12 | SemiBold | 21 | #ffffff | (108,562); 246×52 |
| 329:307 | `Kelola Jadwal` | 13 | SemiBold | 21 | #ffffff | (108,638); 246×52 |
| 329:308 | `Laporan` | 7 | SemiBold | 21 | #ffffff | (108,704); 246×52 |
| 329:309 | `Logout` | 6 | SemiBold | 21 | #ffffff | (110,773); 246×52 |

**Topbar, heading, search, tombol (5 teks)**

| Node ID | Teks | Kar. | Font | Ukuran | Warna | Box |
|---|---|---:|---|---:|---|---|
| 329:321 | `Kamis, 15 Oktober  2026` | 23 | SemiBold | 24 | #182433 | (393,47); 297×38 |
| 329:322 | `Admin\nwellyzahra@gmail.com` | 26 | SemiBold | — | #182433 | (1152,26); 218×79 |
| 329:335 | `Absensi Santri\nKelola dan Lihat Data Kehadiran Santri` | 53 | — | — | #182433 | (493,137); 487×78 |
| 329:337 | `Cari Kelas...` | 13 | Medium | 16 | #647182 | (498,427); 181×23 |
| 329:407 | `Tampilkan` | 9 | SemiBold | 18 | #ffffff | (1234,423); 100×29 |

**Baris data (2 teks)**

| Node ID | Teks | Kar. | Font | Ukuran | Warna | Box |
|---|---|---:|---|---:|---|---|
| 329:342 | `MUTAWASSIT A  - TAHSIN \nSenin\n14.00 - 15.00\nWelly Zahra` | 55 | — | — | #182433 | (599.58,514.62); 295.80×89.22 |
| 329:421 | `MUTAWASSIT B  - TAHSIN \nSenin\n14.00 - 15.00\nWelly Zahra` | 55 | — | — | #182433 | (602.58,695.62); 295.80×89.22 |

**Kartu info (9 teks)**

| Node ID | Teks | Kar. | Font | Ukuran | Warna | Box |
|---|---|---:|---|---:|---|---|
| 329:388 | `Kelas` | 5 | SemiBold | 18 | #182433 | (463,276); 316×28 |
| 329:389 | `Mata Pelajran` | 13 | SemiBold | 18 | #182433 | (756,276); 162×28 |
| 329:390 | `Hari` | 4 | SemiBold | 18 | #182433 | (979,276); 162×28 |
| 329:439 | `Hari` | 4 | SemiBold | 18 | #182433 | (979,276); 162×28 |
| 329:391 | `Semester` | 8 | SemiBold | 18 | #182433 | (1203,276); 162×30 |
| 329:396 | `Mutawassit A` | 12 | SemiBold | 20 | #182433 | (474,322); 196×28 |
| 329:397 | `Tahsin` | 6 | SemiBold | 20 | #182433 | (769,322); 90×28 |
| 329:398 | `Senin` | 5 | SemiBold | 20 | #182433 | (992,322); 126×28 |
| 329:399 | `Ganjil` | 6 | SemiBold | 20 | #182433 | (1214,322); 94×28 |

### 5.3 Ringkasan teks

| Font | Jumlah | Ukuran | Jumlah | Warna | Jumlah |
|---|---|---|---|---|---|
| Poppins SemiBold | 21 | 16 | 1 | #182433 | 14 |
| Poppins Medium | 1 | 18 | 6 | #ffffff | 10 |
| Tidak tersedia | 3 | 20 | 4 | #647182 | 1 |
| | | 21 | 7 | | |
| | | 24 | 1 | | |
| | | 25 | 1 | | |
| | | Tidak tersedia | 5 | | |

### Verifikasi konsistensi

- 9 + 5 + 2 + 9 = **25 teks** = 25 node TEXT (14 langsung root + 11 internal).
- Total karakter = **409** = totalChars.
- 1 root + 42 child langsung + 85 internal = **128** = jumlah kolom Total distribusi tipe = jumlah seluruh bucket kedalaman (1+42+54+17+14).

## 6. Warna dan Seluruh Properti Visual (E)

### 6.1 Fill per warna

| Warna | Total | Visible | Hidden |
|---|---:|---:|---:|
| `#ffffff` | 65 | 33 | 32 |
| `#182433` | 14 | 14 | 0 |
| `#465362` | 7 | 7 | 0 |
| `#0c6b53` | 6 | 6 | 0 |
| `#e5f4f1` | 2 | 2 | 0 |
| `#f9fafc` | 1 | 1 | 0 |
| `#2dd4c0` | 1 | 1 | 0 |
| `#dce2e7` | 1 | 1 | 0 |
| `#647182` | 1 | 1 | 0 |
| `#000000` | 1 | 1 | 0 |
| **Total SOLID** | **99** | | |
| IMAGE (`329:295`) | **1** | 1 | 0 |
| **Total fill** | **100** | | |

- `#000000` (1): `329:417` VECTOR, induk `329:416` (`boxicons:user-filled` 18×18), box `(574.25,596.5)` 13.5×15 - **warna di luar palet brand** (hitam murni), ikon user.
- `#e5f4f1` (2): `329:332` VECTOR (induk `329:331`) dan `963:135` VECTOR (induk `963:134`), keduanya 82.5×82.5 di `(401.25,138.25)`.
- `#2dd4c0` = palet utama (highlight `329:296`).

### 6.2 Stroke, radius, shadow

- **Stroke (21 entri)**: `#ffffff` w2 `329:290`; `#ffffff` w5 `329:294`; `#dce2e7` w1 `329:336`, `329:341`, `329:420`, `329:387`, `329:392`-`329:395`; `#0c6b53` w1 `329:406`; `#465362` w1.5 `329:354`, `329:355`, `329:356`, `329:431`, `329:432`, `329:433`; `#465362` w2 `329:361`, `329:362`, `329:436`, `329:437`.
- **Radius**: **128 node** = `0` (73) + `5` (2) + `7` (1) + `10` (6) + `30` (2) + **tanpa atribut** (44).
- **Shadow**: `#61b55c80` r4 opacity 0.5 offset (0,4) pada **3 node**: `329:341`, `329:420`, `329:387`.
- **Opacity non-1**: `329:353`, `329:430` = **0.2** (vector ikon kalender); paint opacity: tidak ada.

### 6.3 Kontras terhitung

| Pasangan | Rasio | Konteks |
|---|---:|---|
| `#ffffff` / `#2dd4c0` | **1.86:1** | highlight `329:296`, label `329:308` - **gagal** |
| `#ffffff` / `#0c6b53` | 6.47:1 | `Tampilkan` `329:407` di `329:406` |
| `#182433` / `#ffffff` | 15.68:1 | label kartu `329:388` di `329:387`; teks baris `329:342` di `329:341` |
| `#647182` / `#ffffff` | 4.97:1 | search `329:337` di `329:336` |

### 6.4 Perbandingan palet status

**Tidak ada chip status** di frame ini. Palet status admin (`#e6f8ec`/`#096147`, `#fee2e2`/`#a51f23`) tidak muncul; palet frame brand/neutral saja (`#0c6b53`, `#2dd4c0`, `#e5f4f1`, `#465362`, `#ffffff`, `#182433`, `#647182`, `#dce2e7`) + shadow `#61b55c80` + `#000000` ikon user.

### Verifikasi konsistensi

- Fill: 10 warna = **99 solid** + 1 IMAGE = 100.
- Radius: 73+2+1+6+2+44 = **128** = jumlah node.
- INSTANCE 2, GROUP 8, FRAME 31 = distribusi tipe Tahap 1.
- Hidden fill 32 = 30 FRAME + 2 INSTANCE.
- Teks: 16 AUTO + 9 PIXELS = 25; 16 NONE + 9 HEIGHT = 25.
- Stroke: 1+1+8+1+6+4 = 21.

## 7. Posisi, Ukuran, Alignment, dan Overflow (F)

**Rumus konversi (satu kalimat):** root-local(n) = x/y FigCraft apa adanya + offset ancestor FRAME/INSTANCE saja (GROUP dilewati) - sidebar flat (`Rectangle 104` `329:287` di `(-22,-20)` child langsung root); halaman = (11350 + x, 1362 + y).

### 7.1 Sidebar flat
- Latar `329:287`: `(-22,-20)` 380×1110 → keluar **kiri 22, atas 20, bawah 66** (tepi bawah 1090 vs 1024).
- Highlight `329:296`: `(-9,685)` 345×71 → keluar kiri **9**.
- Label `Laporan` `329:308`: `(108,704)` 246×52 → kanan **354** vs **336** = overflow **18 px**; bawah **756** = **756** → **0**; pusat **dx 67.5, dy 9.5**.
- Pitch 7 label menu (y 346/422/491/562/638/704/773): **76/69/71/76/66/69**.
- Ikon menu 46/41/36/36/29/37 px; pusat x `57/59.5/60/61/65.5/61.5` (rentang **8.5**); `329:303` VECTOR 46×35 di (37,417) sejajar menu **Kelola User** (label y 422..474, pusat 448 vs ikon 434.5 → dCy -13.5).

### 7.2 Logo
- Frame `329:289`: `(129,136)` 69×69; vector `329:290` di dalam (margin **5.75** tiap sisi); image `329:295`: `(115,129)` 98×63 → overlap frame **69×56**.
- Hamburger `329:293`: `(20,26)` 54×54; vector `329:294` stroke `#ffffff` w5.

### 7.3 Topbar
- Pusat y: user `329:325` 57 · bell `329:326` 58 · akun `329:322` 65.5 · tanggal `329:321` 66 · panah `329:323` 71 → rentang **14 px**.
- Panah `329:323`: `(1425,48)` 23×46 → kanan 1448, **keluar root 8 px**; vector `329:324`: keluar frame **9.0465/14.2983**, root **17.046**.

### 7.4 Heading
- `329:331` dan `963:134`: keduanya 99×99 di `(393,130)` → **overlap 99×99 = 9801 px²**; vector `#e5f4f1` 82.5×82.5 di posisi sama (`329:332`, `963:135`).
- Teks `329:335`: `(493,137)` 487×78 → gap x **1 px** dari ikon kanan 492.

### 7.5 Search dan tombol Tampilkan
- Search box `329:336`: `(404,411)` 695×57; ikon `329:338`: `(422,419)` 41×41 (padding kiri **18**); teks `329:337`: `(498,427)` (padding kiri **94**).
- Tombol `329:406`: `(1118,411)` 282×57 `#0c6b53` stroke w1; teks `329:407`: `(1234,423)` 100×29 → padding **116/12/66/16**; ikon `329:408`: `(1178,423)` 30×34.

### 7.6 Kartu info (`Group 4` 329:386)
- Latar `329:387`: 998×140 putih (shadow), stroke `#dce2e7`.
- Label: `Kelas` (463,276) 316×28 · `Mata Pelajran` (756,276) 162×28 · `Hari` (979,276) ×2 · `Semester` (1203,276) 162×30.
- Kotak nilai: `329:392` (459,310) 262×51 · `329:393` (755,310) 186×51 · `329:394` (975,310) 194×51 · `329:395` (1198,310) 179×51.
- Nilai: `Mutawassit A` (474,322) · `Tahsin` (769,322) · `Senin` (992,322) · `Ganjil` (1214,322).
- 4 panah 23×46: `329:400` (716,327) · `329:402` (941,326) · `329:404` (1374,323) di dalam grup; `329:409` (1156,326) di root tetapi di dalam bbox kartu info.

### 7.7 Dua kartu baris
- `Group 1` `329:340`: `(401,489)` 996×159; `Group 5` `329:419`: `(404,670)` 996×159 → **dx 3, dy 181**.
- Teks `329:342`: `(599.58,514.62)`; `329:421`: `(602.58,695.62)` → **dx 3, dy 181**.

### 7.8 Overflow vector panah (semua frame weui)

| Panah | Ukuran | Induk | Vector | Overflow kanan/bawah |
|---|---|---|---|---|
| 329:323 | 23×46 | root | 329:324 | 9.0465 / 14.2983 |
| 329:400 | 23×46 | 329:386 | 329:401 | 9.0465 / 14.2983 |
| 329:402 | 23×46 | 329:386 | 329:403 | 9.0465 / 14.2983 |
| 329:404 | 23×46 | 329:386 | 329:405 | 9.0465 / 14.2983 |
| 329:409 | 23×46 | root | 329:410 | 9.0465 / 14.2983 |
| 329:349 | **31.54×63.08** | 329:340 | 329:350 | **12.41 / 19.61** |
| 329:426 | **31.54×63.08** | 329:419 | 329:427 | **12.41 / 19.61** |

Varian baru **31.54×63.08** (12.41/19.61) muncul 2×; varian 18×36 tidak ada.

### 7.9 Divider dan batas root
- Divider `329:330`: `(358,115)` 1082×2 → tepi kanan **1440** (tepat).
- Kartu info kanan **1402** (38 dari root); baris kanan **1400** (40); baris 2 bawah 829 → root **195**.
- Keluar root: sidebar kiri 22/atas 20/bawah 66; highlight kiri 9; panah topbar kanan 8 (vector 17.046).

## 8. Temuan Terkonfirmasi dari Metadata (15 Temuan) (G)

Total temuan **Desktop - 34 = 15** (`T-01`–`T-15`; **P1 = 1, P2 = 3, P3 = 11**).

**Konfirmasi 11 pola sistemik:**

| Pola | Ada? | Node ID / angka | Prio |
|---|---|---|---|
| 1. Panah topbar ter-clip | **ADA** (T-02) | `329:323`/`329:324`; frame keluar root 8; vector 9.0465/14.2983, root 17.046 | P2 |
| 2. Highlight menu aktif 1.86:1 | **ADA** (T-01) | `329:296`/`329:308`; 1.86:1; kanan 18/bawah 0; dx 67.5/dy 9.5 | P1 |
| 3. Sidebar/highlight keluar root | **ADA** (T-04) | `329:287` kiri 22/atas 20/bawah 66; `329:296` kiri 9 | P2 |
| 4. Ikon sidebar tidak seragam | **ADA** (T-05) | 29-46 px + vector 46×35; pusat x rentang 8.5; pitch 66-76 | P3 |
| 5. Hidden fill putih | **ADA** (T-06) | 32 node (30 FRAME + 2 INSTANCE) | P3 |
| 6. Logo image + frame overlap | **ADA** (T-07) | `329:289`/`329:295`; overlap **69×56** | P3 |
| 7. Topbar tidak sejajar vertikal | **ADA** (T-08) | pusat y 57-71, rentang 14 | P3 |
| 8. Vector panah melewati frame induk | **ADA** (T-03) | 23×46 ×5: 9.0465/14.2983; **31.54×63.08** ×2: **12.41/19.61** (varian baru); 18×36 tidak ada | P2 |
| 9. Divider tabel keluar kartu | **-** | `329:392`-`329:395` adalah **kotak nilai** (bukan divider); tidak ada divider `#e9edf0` yang dikembalikan | - |
| 10. Pagination kotak duplikat/kosong | **-** | tidak ada node pagination di 128 node | - |
| 11. Palet status tidak konsisten | **-** | tidak ada chip status berwarna | - |

| ID | Prio | Temuan | Bukti Node ID dan angka |
|---|---|---|---|
| T-01 | **P1** | Highlight menu aktif 1.86:1; label melewati highlight 18 px. *(pola 2)* | `329:296` #2dd4c0 345×71; `329:308` putih 246×52; **1.86:1**; kanan **18**, bawah 0; dx 67.5/dy 9.5. |
| T-02 | **P2** | Panah topbar keluar root. *(pola 1)* | `329:323` kanan 1448 (**8**); `329:324` root 17.046. |
| T-03 | **P2** | Vector panah melewati frame induk. *(pola 8)* | 23×46 ×5: **9.0465/14.2983**; 31.54×63.08 `329:350`/`329:427`: **12.41/19.61**. |
| T-04 | **P2** | Sidebar/highlight keluar root. *(pola 3)* | `329:287` 380×1110 di (-22,-20) → kiri **22**, atas **20**, bawah **66**; `329:296` kiri **9**. |
| T-05 | **P3** | Ikon/label sidebar tidak seragam. *(pola 4)* | 46/41/36/36/29/37 + vector 46×35; pusat x rentang 8.5; pitch 66-76. |
| T-06 | **P3** | 32 hidden fill #ffffff. *(pola 5)* | 30 FRAME + 2 INSTANCE; root tidak termasuk. |
| T-07 | **P3** | Logo image dan frame beririsan. *(pola 6)* | overlap **69×56** (`329:289` vs `329:295`). |
| T-08 | **P3** | Topbar tidak sejajar vertikal. *(pola 7)* | pusat y 57/58/65.5/66/71; rentang **14**. |
| T-09 | **P3** | Dua FRAME ikon heading identik bertumpuk. | `329:331` dan `963:134`, keduanya 99×99 di (393,130) → overlap **9801 px²**; vector `#e5f4f1` 82.5×82.5 di posisi sama (`329:332`, `963:135`). |
| T-10 | **P3** | Teks `Hari` duplikat di posisi sama. | `329:390` dan `329:439`, keduanya (979,276) 162×28 → overlap penuh **162×28 = 4536 px²**. |
| T-11 | **P3** | Typo ejaan `Mata Pelajran`. | `329:389` (756,276) 162×28 - seharusnya `Mata Pelajaran`; typo sama di Desktop - 17 `95:194`. |
| T-12 | **P3** | Panah ke-4 di kartu info berada di root. | `329:409` (1156,326) 23×46 di dalam bbox `Group 4` (404..1402 × 251..391) tetapi induk `329:286`; `329:400/402/404` di dalam grup. |
| T-13 | **P3** | Panah tidak konsisten terhadap kotak nilai. | `329:400` vs `329:392`: overlap x **5** (716..721), sisa di luar kanan **18** (739 vs 721), panah mulai **5 px di kiri** tepi kanan kotak, overflow bawah **12** (373 vs 361). `329:402` vs `329:393`: overlap **0**, sisa **23**, mulai tepat di tepi (941 = 941), bawah **11**. `329:409` vs `329:394`: overlap **13**, sisa **10**, bawah **11**. `329:404` vs `329:395`: overlap **3**, sisa **20**, bawah **8**. |
| T-14 | **P3** | `Group 1` dan `Group 5` bergeser. | `329:340` x **401** vs `329:419` x **404** → **3 px**; teks `329:342` vs `329:421` juga dx **3**. |
| T-15 | **P3** | Label kartu info bertumpuk. | `329:388` (463..779) overlap `329:389` (756..918) = **23×28**. |

**Rekap prioritas T: P1 = 1 (T-01); P2 = 3 (T-02-T-04); P3 = 11 (T-05-T-15). Total 15.**

## 9. Potensi Masalah Visual dan Konfirmasi Konten (H, J)

### 9.1 Potensi Masalah Visual yang Belum Diverifikasi (15 Potensi) (H)

| ID | T | Prio | Potensi masalah visual | Belum terverifikasi karena |
|---|---|---|---|---|
| V-01 | T-01 | **P1** | Label `Laporan` pudar di highlight teal (1.86:1) dan melewati highlight 18 px kanan | Tidak ada render; overlap bbox bukan bukti glyph bertabrakan |
| V-02 | T-02 | **P2** | Panah topbar tampak terpotong: frame `329:323` berakhir 8 px di luar root | Clipping piksel belum diperiksa |
| V-03 | T-03 | **P2** | Ujung vector panah tampak ter-clip: 23×46 9.0465/14.2983; `329:350`/`329:427` 12.41/19.61 | Clipping vector belum diperiksa |
| V-04 | T-04 | **P2** | Tepi sidebar (kiri 22/atas 20/bawah 66) dan kiri highlight (9) tampak terpotong | Hasil potongan butuh render |
| V-05 | T-05 | **P3** | Ikon menu sidebar tampak tidak membentuk kolom seragam (pusat x rentang 8.5) | Kesejajaran optis belum diperiksa |
| V-06 | T-06 | **P3** | 32 hidden fill putih - **tidak dirender di Figma**, sehingga ini hanya risiko ekspor/implementasi yang belum terverifikasi | Perilaku renderer/ekspor terhadap fill `visible:false` belum diuji |
| V-07 | T-07 | **P3** | Logo tampak ganda/bergeser (overlap 69×56) | Isi IMAGE `329:295` tidak tersedia; render belum diperiksa |
| V-08 | T-08 | **P3** | Item topbar tampak tidak sejajar vertikal (57-71) | Persepsi optis butuh render |
| V-09 | T-09 | **P3** | Dua frame ikon heading identik bertumpuk di (393,130) - potensi ikon saling menutupi (overlap 9801 px²) | Tanpa render tidak bisa dipastikan mana yang tampak di atas |
| V-10 | T-10 | **P3** | Dua teks `Hari` identik di (979,276) - potensi tampilan dobel/tebal | Perilaku anti-aliasing tumpukan identik belum diuji |
| V-11 | T-11 | **P3** | `Mata Pelajran` berpotensi terbaca salah (typo ejaan) | Teks aktual terverifikasi dari data; persepsi visual belum diperiksa |
| V-12 | T-12 | **P3** | Panah ke-4 tampak milik kartu info padahal induknya root - potensi perbedaan clipping/ekspor | `clipsContent` frame induk tidak dikembalikan |
| V-13 | T-13 | **P3** | Panah nilai berpotensi tidak sejajar dengan kotak nilainya: overlap x **5/0/13/3**, sisa di luar kotak **18/23/10/20**, overflow bawah **12/11/11/8** terhadap y 361 | Posisi bbox terverifikasi, tetapi tampilan panah-vs-kotak belum diperiksa lewat render |
| V-14 | T-14 | **P3** | `Group 1` (x 401) dan `Group 5` (x 404) berpotensi tampak bergeser 3 px | Selisih kecil; render belum diperiksa |
| V-15 | T-15 | **P3** | Label `Kelas` (463..779) dan `Mata Pelajran` (756..918) berpotensi menabrak area (overlap bbox 23×28) | Bbox teks adalah line box, bukan batas glyph; `textAlign` tidak tersedia |

**Rekap prioritas V: P1 = 1 (V-01); P2 = 3 (V-02-V-04); P3 = 11 (V-05-V-15). Total 15.**

### 9.2 Perlu Konfirmasi Konten (7 Butir: J.1–J.7) (J)

#### J.1 Hari vs tanggal
- Topbar `Kamis, 15 Oktober  2026` (`329:321`): 15 Okt 2026 = **Kamis** - konsisten.
- `Senin` di kartu info (`329:398`) dan kedua baris (`329:342`, `329:421`) - konsisten satu sama lain; tanpa tanggal per baris tidak bisa dicocokkan ke kalender.

#### J.2 Duplikat
- `Hari` ×2 di posisi sama (`329:390`, `329:439`); dua ikon heading identik (`329:331`, `963:134`); dua baris teks identik kecuali nama kelas (`329:342`, `329:421`).
- Konfirmasi: data dummy atau duplikasi tak disengaja.

#### J.3 Bentrok jadwal
- Dua baris: kelas berbeda (`MUTAWASSIT A`, `MUTAWASSIT B`), keduanya **Senin 14.00-15.00**, guru sama `Welly Zahra` → potensi bentrok jadwal guru.
- Kartu info hanya menyebut `Mutawassit A`/`Tahsin` (`329:396`, `329:397`), padahal baris juga memuat `MUTAWASSIT B` - kartu tidak mewakili kedua baris.

#### J.4 Typo/karakter/spasi/kapitalisasi
- `Mata Pelajran` (`329:389`).
- `Kelola kelas` (`329:306`) - huruf kecil.
- `Kamis, 15 Oktober  2026` - spasi ganda (`329:321`).
- `Cari Kelas...` - titik tiga literal (`329:337`).
- Teks baris: `MUTAWASSIT A  - TAHSIN ` - spasi ganda dan **spasi akhir** sebelum newline (`329:342`, `329:421`).

#### J.5 Akun
- `Admin\nwellyzahra@gmail.com` di topbar `329:322` dan sidebar `329:292` - **konsisten** (teks identik 26 karakter; warna #182433 vs #ffffff).

#### J.6 State UI
- Panah dropdown: 7 frame weui (5 × 23×46, 2 × 31.54×63.08) - satu state statis, tidak ada hover/disabled/pressed, tidak ada `visible:false`.
- Search `329:336` + placeholder; tombol `Tampilkan` `329:406` satu state.
- Konfirmasi: state mana yang perlu dirancang (dropdown terbuka, hasil pencarian kosong, tombol disabled).

#### J.7 Ruang kosong
- Sidebar kiri **22**, atas **20**, bawah **66**; highlight kiri **9**; panah topbar kanan **8**.
- Kartu info kanan **1402** (38 dari root); baris kanan **1400** (40); baris 2 bawah 829 → root **195**.

**Verifikasi konsistensi:** 15 T (P1=1, P2=3, P3=11) ↔ 15 V (P1=1, P2=3, P3=11) ↔ 7 butir J.

## 10. Keterbatasan Pemeriksaan dan Informasi yang Tidak Diperoleh (I)

- **Node gagal: 0** dari **128 node**. Tidak ada timeout.
- **textAlign**: tidak dikembalikan untuk **25/25** teks: `329:291, 329:292, 329:297, 329:304, 329:305, 329:306, 329:307, 329:308, 329:309, 329:321, 329:322, 329:335, 329:337, 329:342, 329:421, 329:388, 329:389, 329:390, 329:439, 329:391, 329:396, 329:397, 329:398, 329:399, 329:407`.
- **fontSize**: tidak tersedia untuk 5 node - `329:292`, `329:322`, `329:335`, `329:342`, `329:421`.
- **fontName**: tidak tersedia untuk 3 node - `329:335`, `329:342`, `329:421`.
- **lineHeight**: AUTO 16 / PIXELS 9 (`329:388, 329:389, 329:390, 329:439, 329:391, 329:396, 329:397, 329:398, 329:399`); **textAutoResize**: NONE 16 / HEIGHT 9 (ID sama; `329:391` = NONE).
- **reactions/prototype**, **componentId** (2 INSTANCE: `329:288`, `329:325`), dan **layoutMode/constraints** tidak dikembalikan.
- **Rotation panah**: tidak dikembalikan untuk frame/vector panah mana pun.
- **Isi IMAGE** `329:295`: fill hanya `{type, visible, opacity}`.
- **Hubungan dengan Desktop - 17** (`95:140`): perbandingan hanya struktur dan teks (128 vs 162 node; 25 vs 78 teks) - alur/prototype antar kedua halaman tidak tersedia.
- **Konteks**: `#000000` 1 fill = `329:417` VECTOR (ikon user, `boxicons:user-filled`) - di luar palet brand; `#e5f4f1` 2 fill = `329:332` dan `963:135`.
- **Butuh render**: clipping visual, tabrakan glyph, keterbacaan, urutan z (termasuk duplikat), hasil shadow, perilaku hidden fill, isi image.
- Tanpa shell, tanpa file lokal, tanpa perubahan Figma/source/database/Git.

## 11. Rekap, Matriks Prioritas, Rekomendasi, dan Kesimpulan

### 11.1 Rekap jumlah temuan

- **Node unik**: **128 node** (1 root + 42 child langsung + 85 internal); **25 node `TEXT`** (409 karakter); **41 node berchild**; **0 node gagal dibaca**.
- **Temuan terkonfirmasi dari metadata**: **15** (`T-01`–`T-15`; P1 = 1, P2 = 3, P3 = 11).
- **Potensi masalah visual belum diverifikasi**: **15** (`V-01`–`V-15`; P1 = 1, P2 = 3, P3 = 11).
- **Total temuan + potensi visual**: **30**.
- **Perlu konfirmasi konten**: **7 butir** (`J.1`–`J.7`).
- **Total butir audit**: **37** (15 temuan metadata + 15 potensi visual + 7 konfirmasi konten).

### 11.2 Matriks prioritas

| Prioritas | Temuan terkonfirmasi | Potensi visual | Total | Fokus |
|---|---:|---:|---:|---|
| **P0** | 0 | 0 | 0 | Tidak ada temuan yang terbukti kritis/blocking. |
| **P1** | 1 (`T-01`) | 1 (`V-01`) | 2 | Kontras menu aktif 1.86:1 dan label keluar highlight. |
| **P2** | 3 (`T-02`–`T-04`) | 3 (`V-02`–`V-04`) | 6 | Panah topbar/vector, sidebar/highlight. |
| **P3** | 11 (`T-05`–`T-15`) | 11 (`V-05`–`V-15`) | 22 | Ikon sidebar, hidden fill, logo, topbar, duplikat heading/Hari, typo, panah root, panah vs kotak nilai, group shift, label overlap. |
| **Total** | **15** | **15** | **30** | |

### 11.3 Urutan rekomendasi verifikasi/perbaikan

1. **Render visual lebih dulu (P1)** - menu aktif `Laporan` (`T-01`).
2. **Perbaiki kontras menu aktif (P1)** - teks `329:308`/highlight `329:296`; selaraskan label (kanan 18 px).
3. **Rapikan P2** - panah topbar (`T-02`), vector overshoot termasuk varian 31.54×63.08 (`T-03`), sidebar/highlight (`T-04`).
4. **Rapikan P3** - ikon sidebar (`T-05`), hidden fill (`T-06`), logo (`T-07`), topbar (`T-08`), duplikat heading (`T-09`), duplikat `Hari` (`T-10`), typo (`T-11`), panah root (`T-12`), panah vs kotak nilai (`T-13`), group shift (`T-14`), label overlap (`T-15`).
5. **Konfirmasi konten (J.1–J.7)** sebelum desain dijadikan acuan final.

### 11.4 Kesimpulan status audit

- **Audit metadata: lengkap** - seluruh **128 node** berhasil dibaca; identitas frame, fungsi halaman, hierarki, **25 teks**, warna, properti visual, geometri, dan kontras telah didokumentasikan. Total temuan metadata **15** (P1 = 1, P2 = 3, P3 = 11).
- **Audit visual: belum lengkap** - belum ada pemeriksaan screenshot/render; **15 potensi visual** tetap berstatus potensi.
- **Konten**: **7 butir** perlu konfirmasi (`J.1`–`J.7`).
- **Hubungan halaman**: `Desktop - 34` adalah halaman peran **Admin** (tujuh entri sidebar, aktif Laporan) berisi Absensi Santri versi ringkas dengan 2 kartu baris; halaman penuh tersendiri, bukan modal/state overlay, dan **bukan kembaran** `Desktop - 17` (78 teks vs 25). Pasangan kembar yang tercatat tetap hanya **Desktop - 16 & Desktop - 17**.
- **Read-only**: tidak ada perubahan pada desain Figma, source code aplikasi, database, maupun commit Git. Dokumentasi audit disimpan di `docs/audit-figma/desktop-34.md`.
