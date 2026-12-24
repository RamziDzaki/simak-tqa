# Audit Desain Figma — Halaman Absensi Guru (Admin) (`Desktop - 27`)

> Audit dilakukan **read-only** menggunakan FigCraft pada channel **`design-1`**.
> File: **TQA Darussalam (Copy)** · Page: **Page 1** · Frame: **Desktop - 27** (`127:853`) · Tanggal audit: 2026-12-21 s.d. 2026-12-22.
> Tidak ada perubahan pada desain Figma, source code aplikasi, database, maupun Git.
> Pembacaan menggunakan `ping` dan `nodes(method: "get")`/`nodes(method: "get_batch")`. Screenshot/render visual belum diperiksa.
> Pemetaan bagian laporan: **A** = §1–2, **B** = §3, **C** = §4–5, **D** = §5, **E** = §6, **F** = §7, **G** = §8, **H** = §9.1, **I** = §10, **J** = §9.2.
> Konvensi koordinat: **root-local** (0..1440 × 0..1024) memakai `x`/`y` FigCraft apa adanya; anak GROUP **tidak** menambah offset GROUP, anak FRAME menambah posisi frame induknya.
> Rujukan halaman: `Desktop - 27` adalah halaman peran **Admin** (tujuh entri sidebar; menu aktif **Laporan**) berupa **halaman penuh baru** berisi Absensi Guru versi admin: heading, search, kartu info, dua baris data guru, dan tombol Tampilkan. Pasangan kembar yang tercatat tetap hanya **Desktop - 16 & Desktop - 17**.

## 0. Langkah 0 — Rekonsiliasi Daftar Frame Page 1

Koneksi FigCraft channel **`design-1`** aktif (`connected: true`, latensi **5 ms** pada ping terakhir; 5 ms pada Tahap 1). Dokumen **TQA Darussalam (Copy)**, `Page 1` memiliki **32 frame top-level** bernama `Desktop - *`; seluruhnya berukuran **1440 × 1024**. Daftar frame mengacu pada `point.md` (Daftar 32 Frame Page 1); audit ini membaca hanya node target `127:853`.

| No | Nama Frame | Node ID | Ukuran | Status sebelum/setelah audit Desktop - 27 |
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
| 23 | Desktop - 27 | `127:853` | 1440×1024 | Diaudit di dokumen ini |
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
- Sudah diaudit sebelum dokumen ini: **22**.
- Setelah audit Desktop - 27: progres **23 dari 32 frame**.
- Frame berikutnya sesuai urutan Page 1: **Desktop - 28 (`132:115`)**.
- **Desktop - 8, Desktop - 12, Desktop - 20, dan Desktop - 26 tidak ditemukan** di Page 1.

## 1. Identitas Frame dan Status Koneksi FigCraft (A)

| Pemeriksaan | Hasil |
|---|---|
| Channel | `design-1` (`connected: true`) |
| Koneksi | Ping FigCraft `connected: true`, latensi **5 ms** |
| Dokumen | `TQA Darussalam (Copy)` |
| Page | `Page 1` |
| Node root | `127:853`, nama `Desktop - 27`, tipe `FRAME` |
| Posisi root di page | `x=12961`, `y=173` |
| Ukuran root | `1440 × 1024 px` |
| Fill root | `#f9fafc`, visible, opacity 1 |
| Corner radius root | `0` |
| `clipsContent` root | `true` |
| Effects root | Tidak ada |
| `visible: false` | **0 node** |
| Hidden fill | **33 node** (`#ffffff`, `visible:false` pada 31 FRAME + 2 INSTANCE; root `127:853` tidak termasuk karena fill-nya `#f9fafc`) |
| Jumlah child langsung | **41 node** (14 `TEXT` + 27 non-teks) |
| Total node unik | **129 node** = 1 root + 41 child langsung + **87 internal** |
| Kedalaman maksimum | Level **4** di bawah root |
| Distribusi kedalaman | depth 0 = 1; depth 1 = 41; depth 2 = 53; depth 3 = 20; depth 4 = 14 |
| Node gagal diperoleh | **0 node** — seluruh 129 node berhasil dibaca |

Distribusi tipe seluruh 129 node:

| Tipe | Total | Root | Langsung root | Internal |
|---|---:|---:|---:|---:|
| `FRAME` | 32 | 1 | 13 | 18 |
| `VECTOR` | 50 | 0 | 3 | 47 |
| `TEXT` | 24 | 0 | 14 | 10 |
| `RECTANGLE` | 13 | 0 | 6 | 7 |
| `GROUP` | 8 | 0 | 3 | 5 |
| `INSTANCE` | 2 | 0 | 2 | 0 |
| **Total** | **129** | **1** | **41** | **87** |

- **0 node** `visible:false`; seluruh node visible true.
- Respons root terdegradasi otomatis ke `standard` karena 41 child langsung, dan 14 node subtree ter-truncate; seluruhnya dibaca ulang langsung tanpa kegagalan.
- Tidak ada `layoutMode`, `constraints`, `reactions`, `boundVariables`, atau referensi style yang dikembalikan untuk node mana pun.

## 2. Fungsi dan Isi Halaman (A)

`Desktop - 27` adalah halaman **Absensi Guru versi Admin**. Ini frame top-level penuh `1440×1024` dengan sidebar flat, topbar, divider, heading, search, kartu info, dua baris data guru, dan tombol Tampilkan. Berdasarkan data:

- **Peran pengguna**: Admin — `Admin` / `wellyzahra@gmail.com` di topbar (`127:890`) dan sidebar (`127:860`).
- **Tujuh entri sidebar**: `Dashboard` (`127:865`), `Kelola User` (`127:872`), `Mata Pelajaran` (`127:873`), `Kelola kelas` (`127:874`), `Kelola Jadwal` (`127:875`), `Laporan` (`127:876`), `Logout` (`127:877`). Menu aktif: **Laporan**, ditandai highlight `136:604` (345×71 di `(-9,685)`; y 685..756 memuat label Laporan y 704..756).
- **Heading** `127:903`: `Absensi Guru` / `Kelola dan Lihat Data Kehadiran Guru`.
- **Search** `127:904` (695×57) + ikon `127:906` + placeholder `Cari Nama Guru...` (`127:905`) - hanya 3 child, tanpa filter/tombol (bandingkan Desktop - 25 yang 4 child).
- **Kartu info** `Group 4` (`135:347`, 998×140): `Kelas Mutawassit A`, `Mata Pelajran Tahsin`, `Hari Senin`, `Semester Ganjil` (`135:349`-`135:360`) dengan 4 kotak nilai ber-stroke dan 3 panah 23×46.
- **Dua baris data guru**: `Group 1` (`135:321`) `Welly Zahra M, Kom` dan `Group 2` (`135:322`) `Welly Cantik M, Kom` - masing-masing satu teks 5 baris `Senin / Mutawassit A / Tafsir / 14.00 - 15.00` (`127:911`, `135:324`).
- **Tombol** `Tampilkan` (`135:374`/`135:376`/`135:378`).
- **Tanpa modal, dropdown terbuka, empty/error/loading state, pagination, atau footer.** State UI statis default.
- **Bukan modal/state overlay**: seluruh 129 node dienumerasi; tidak ada scrim/backdrop atau container dialog. Ini halaman penuh baru dengan shell sidebar/topbar yang sama.

## 3. Struktur Layout dan Hierarki Node (B)

### 3.1 Fakta struktur

- Root `127:853` memiliki **41 child langsung**: **23 elemen sidebar flat** (tanpa wrapper GROUP), 5 elemen topbar (`127:889`, `127:890`, `127:891`, `127:893`, `127:894`), divider (`127:898`), 2 elemen heading (`127:899`, `127:903`), 3 elemen search (`127:904`, `127:905`, `127:906`), `Group 4` kartu info (`135:347`), 2 group baris data (`135:321`, `135:322`), 3 elemen tombol Tampilkan (`135:374`, `135:376`, `135:378`), dan panah (`142:1951`).
- **Tidak ada wrapper halaman**; posisi diatur manual. Sidebar **flat**: `Rectangle 104` `127:854` adalah child langsung root, berbeda dari frame Guru yang memakai wrapper `Group 26`.
- **24 node `TEXT`**: 14 child langsung root + 10 internal.
- **2 INSTANCE**: `127:855` (61×55) dan `127:893` (49×48), keduanya `qlementine-icons:user-16`.
- **8 GROUP**: `135:321` (`Group 1`, 996×180), `135:322` (`Group 2`, 996×180), `135:347` (`Group 4`, 998×140) di depth 1; `127:895`, `127:947`, `135:140`, `135:334`, `135:342` di kedalaman lebih dalam.
- **41 node yang memiliki child** (dari 129 node).
- **33 hidden fill** `#ffffff` (31 FRAME + 2 INSTANCE).
- Rantai terdalam (depth 4) berada di subtree ikon/group bersarang.
- Tidak ada Auto Layout, constraints, reactions, atau boundVariables yang dikembalikan.

### 3.2 Pengelompokan konseptual node

| Kelompok | Child langsung root | Internal | Total node |
|---|---:|---:|---:|
| Root frame | - | 0 | 1 |
| Sidebar flat | 23 | 13 | 36 |
| Topbar/header | 5 | 6 | 11 |
| Divider | 1 | 0 | 1 |
| Heading (ikon + teks) | 2 | 3 | 5 |
| Search | 3 | 1 | 4 |
| Kartu info `Group 4` | 1 | 19 | 20 |
| Baris data `Group 1`/`Group 2` | 2 | 30 | 32 |
| Tombol Tampilkan | 3 | 0 | 3 |
| Panah `142:1951` | 1 | 1 | 2 |
| **Total** | **41** | **87** | **129** |

### 3.3 Pohon hierarki ringkas

```text
Desktop - 27 (127:853, FRAME 1440×1024, clipsContent:true, 41 child langsung)
├─ Sidebar flat (23 child langsung root): 127:854 RECT latar; 127:855 INSTANCE user; 127:856 FRAME logo (0 child);
│  127:857 VECTOR logo; 127:863 RECT image; 127:858 brand TEXT; 127:860 akun TEXT; 127:861 FRAME hamburger (→127:862);
│  136:604 RECT highlight; 7 TEXT menu (127:865-127:877); 6 FRAME ikon + 127:871 VECTOR absensi
├─ Topbar: 127:889 TEXT tanggal; 127:890 TEXT akun; 127:891 FRAME panah (→127:892);
│  127:893 INSTANCE user (+2); 127:894 FRAME bell (→127:895 GROUP →2)
├─ Divider: 127:898 RECT 1082×2
├─ Heading: 127:899 FRAME ikon 99×99 (→127:900 FRAME 82.5, 136:606); 127:903 TEXT
├─ Search: 127:904 RECT box; 127:906 FRAME ikon; 127:905 TEXT
├─ Group 4 (135:347, GROUP 998×140; 16 child): 135:348 latar; 4 label; 4 kotak nilai (135:353-356);
│  4 nilai (135:357-360); 3 panah 23×46 (135:361/363/365 → vector)
├─ Group 1 (135:321, GROUP 996×180; 8 child): 127:908 latar; 127:911 TEXT 5 baris; 127:914 FRAME 100.68;
│  135:136 FRAME 20.34; 127:934 FRAME panah 33.56×67.12 (→vector); 127:946 kalender; 127:964 storage; 135:139 clock
├─ Group 2 (135:322, GROUP 996×180; 8 child): 135:323 latar; 135:324 TEXT 5 baris; 135:325 FRAME 100.68;
│  135:329 FRAME 20.34; 135:331 FRAME panah (→vector); 135:333 kalender; 135:339 storage; 135:341 clock
├─ Tombol: 135:374 RECT; 135:376 TEXT; 135:378 VECTOR
└─ Panah: 142:1951 FRAME (→142:1952 VECTOR)
```

## 4. Inventaris Komponen Non-Teks (105 Node) (C)

> Seluruh **24 node `TEXT`** dirinci pada §5. Bagian ini memuat **105 node non-teks** = root 1 + 27 child langsung non-teks + 77 internal.

### 4.1 INSTANCE (2)

| Node ID | Nama komponen | Ukuran | Induk | Child |
|---|---|---|---|---|
| `127:855` | qlementine-icons:user-16 | 61×55 | `127:853` | 2 |
| `127:893` | qlementine-icons:user-16 | 49×48 | `127:853` | 2 |

### 4.2 FRAME (32 - termasuk root)

| Node ID | Nama | Ukuran | Induk | Child |
|---|---|---|---|---|
| `127:853` | Desktop - 27 | 1440×1024 | - | 41 |
| **`127:856`** | icon-park-solid:round | 69×69 | `127:853` | **0 (tanpa child)** |
| `127:861` | lucide:text-align-justify | 54×54 | `127:853` | 1 |
| `127:866` | boxicons:dashboard-alt-filled | 46×46 | `127:853` | 4 |
| `127:878` | eos-icons:storage-class | 41×41 | `127:853` | 1 |
| `127:880` | fluent:conference-room-24-filled | 36×36 | `127:853` | 1 |
| `127:882` | ant-design:schedule-filled | 36×36 | `127:853` | 1 |
| `127:884` | fluent-mdl2:c-r-m-report | 29×29 | `127:853` | 1 |
| `127:886` | basil:logout-solid | 37×37 | `127:853` | 2 |
| `127:891` | weui:arrow-outlined | 23×46 | `127:853` | 1 |
| `127:894` | akar-icons:bell | 40×40 | `127:853` | 1 |
| `127:899` | icon-park-solid:round | 99×99 | `127:853` | 2 |
| `136:606` | akar-icons:arrow-right | 48×48 | `127:899` | 1 |
| `127:906` | basil:search-outline | 41×41 | `127:853` | 1 |
| `127:914` | icon-park-solid:round | 100.68×100.68 | `135:321` | 2 |
| `135:143` | fa-solid:chalkboard-teacher | 47.80×38.24 | `127:914` | 1 |
| `135:136` | fluent:conference-room-16-filled | 20.34×20.34 | `135:321` | 1 |
| `127:934` | weui:arrow-outlined | 33.56×67.12 | `135:321` | 1 |
| `127:946` | andrsrxn:calendar-days | 18.31×18.31 | `135:321` | 1 |
| `127:964` | eos-icons:storage-class | 16.27×16.27 | `135:321` | 1 |
| `135:139` | akar-icons:clock | 17.29×17.29 | `135:321` | 1 |
| `135:325` | icon-park-solid:round | 100.68×100.68 | `135:322` | 2 |
| `135:327` | fa-solid:chalkboard-teacher | 47.80×38.24 | `135:325` | 1 |
| `135:329` | fluent:conference-room-16-filled | 20.34×20.34 | `135:322` | 1 |
| `135:331` | weui:arrow-outlined | 33.56×67.12 | `135:322` | 1 |
| `135:333` | andrsrxn:calendar-days | 18.31×18.31 | `135:322` | 1 |
| `135:339` | eos-icons:storage-class | 16.27×16.27 | `135:322` | 1 |
| `135:341` | akar-icons:clock | 17.29×17.29 | `135:322` | 1 |
| `135:361` | weui:arrow-outlined | 23×46 | `135:347` | 1 |
| `135:363` | weui:arrow-outlined | 23×46 | `135:347` | 1 |
| `135:365` | weui:arrow-outlined | 23×46 | `135:347` | 1 |
| `142:1951` | weui:arrow-outlined | 23×46 | `127:853` | 1 |

### 4.3 GROUP (8)

| Node ID | Nama | Ukuran | Induk | Child |
|---|---|---|---|---|
| `127:895` | Group | 26.67×33.33 | `127:894` | 2 |
| `135:321` | Group 1 | 996×180 | `127:853` | 8 |
| `127:947` | Group | 13.71×15.01 | `127:946` | 4 |
| `135:140` | Group | 14.41×14.41 | `135:139` | 2 |
| `135:322` | Group 2 | 996×180 | `127:853` | 8 |
| `135:334` | Group | 13.71×15.01 | `135:333` | 4 |
| `135:342` | Group | 14.41×14.41 | `135:341` | 2 |
| `135:347` | Group 4 | 998×140 | `127:853` | 16 |

### 4.4 Hidden fill #ffffff: 33 node (31 FRAME + 2 INSTANCE)

- INSTANCE (2): `127:855, 127:893`
- FRAME (31): `127:856, 127:861, 127:866, 127:878, 127:880, 127:882, 127:884, 127:886, 127:891, 127:894, 127:899, 136:606, 127:906, 127:914, 135:143, 135:136, 127:934, 127:946, 127:964, 135:139, 135:325, 135:327, 135:329, 135:331, 135:333, 135:339, 135:341, 135:361, 135:363, 135:365, 142:1951`
- Root `127:853` tidak termasuk (fill `#f9fafc`).

### 4.5 Khusus `Group 1` (135:321) dan `Group 2` (135:322)

- `Group 1` 996×180, 8 anak langsung: `127:908` RECTANGLE 996×180 `#ffffff` · `127:911` TEXT 295.80×125 (satu teks 5 baris, 58 karakter) · `127:914` FRAME 100.68×100.68 · `135:136` FRAME 20.34×20.34 · `127:934` FRAME panah 33.56×67.12 · `127:946` FRAME kalender 18.31×18.31 · `127:964` FRAME storage 16.27×16.27 · `135:139` FRAME clock 17.29×17.29.
- `Group 2` 996×180, 8 anak langsung: `135:323` RECTANGLE 996×180 `#ffffff` · `135:324` TEXT 295.80×125 (satu teks 5 baris, 59 karakter) · `135:325` FRAME 100.68×100.68 · `135:329` FRAME 20.34×20.34 · `135:331` FRAME panah 33.56×67.12 · `135:333` FRAME kalender 18.31×18.31 · `135:339` FRAME storage 16.27×16.27 · `135:341` FRAME clock 17.29×17.29.

## 5. Tipografi dan Seluruh Teks (24 Node `TEXT`) (D)

### 5.1 Aturan global seluruh 24 teks

- **Font family**: Poppins untuk 21 teks - **SemiBold 20**, **Medium 1**; **3 teks tidak mengembalikan `fontName`** (`127:903`, `127:911`, `135:324`).
- **Font size**: 16 (1), 18 (5), 20 (4), 21 (7), 24 (1), 25 (1); **tidak dikembalikan (5)**: `127:860`, `127:890`, `127:903`, `127:911`, `135:324`.
- **Line height**: `AUTO` untuk **16 teks**; `PIXELS` untuk **8 teks** (`135:349`-`135:352`, `135:357`-`135:360`); tidak tersedia **0**.
- **Letter spacing**: `PERCENT 0` untuk **24 teks**.
- **Text auto resize**: `NONE` untuk **14 teks**; `HEIGHT` untuk **10 teks** (`127:903`, `127:911`, `135:324`, `135:349`-`135:352`, `135:357`-`135:360`).
- **Alignment**: `textAlign` **tidak dikembalikan untuk 24/24 teks**.
- **Fill teks**: `#182433` (13), `#ffffff` (10), `#647182` (1); seluruh teks visible, opacity 1.
- Bounding box adalah text box/line box metadata, **bukan** batas glyph aktual.
- Total karakter seluruh teks: **412**.

### 5.2 Seluruh teks (koordinat root-local)

**Sidebar (9 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Box (x,y; W×H) | Kar. |
|---:|---|---|---|---|---:|
| 1 | `127:858` | `TQA Darussalam` | SemiBold 25; `#ffffff` | (61,198); 246×52 | 14 |
| 2 | `127:860` | `Admin`<br>`wellyzahra@gmail.com` | SemiBold; size —; `#ffffff` | (107,259); 218×79 | 26 |
| 3 | `127:865` | `Dashboard` | SemiBold 21; `#ffffff` | (108,346); 246×52 | 9 |
| 4 | `127:872` | `Kelola User` | SemiBold 21; `#ffffff` | (110,422); 246×52 | 11 |
| 5 | `127:873` | `Mata Pelajaran` | SemiBold 21; `#ffffff` | (112,491); 246×52 | 14 |
| 6 | `127:874` | `Kelola kelas` | SemiBold 21; `#ffffff` | (108,562); 246×52 | 12 |
| 7 | `127:875` | `Kelola Jadwal` | SemiBold 21; `#ffffff` | (108,638); 246×52 | 13 |
| 8 | `127:876` | `Laporan` | SemiBold 21; `#ffffff` | (108,704); 246×52 | 7 |
| 9 | `127:877` | `Logout` | SemiBold 21; `#ffffff` | (110,773); 246×52 | 6 |

**Topbar (2 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Box | Kar. |
|---:|---|---|---|---|---:|
| 10 | `127:889` | `Kamis, 15 Oktober  2026` | SemiBold 24; `#182433` | (393,47); 297×38 | 23 |
| 11 | `127:890` | `Admin`<br>`wellyzahra@gmail.com` | SemiBold; size —; `#182433` | (1152,26); 218×79 | 26 |

**Heading dan search (2 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Box | Kar. |
|---:|---|---|---|---|---:|
| 12 | `127:903` | `Absensi Guru`<br>`Kelola dan Lihat Data Kehadiran Guru` | font/size —; `#182433` | (493,137); 487×78 | 49 |
| 13 | `127:905` | `Cari Nama Guru...` | Medium 16; `#647182` | (498,427); 181×23 | 17 |

**Kartu info (8 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Box | Kar. |
|---:|---|---|---|---|---:|
| 14 | `135:349` | `Kelas` | SemiBold 18; `#182433` | (463,276); 316×28 | 5 |
| 15 | `135:350` | `Mata Pelajran` | SemiBold 18; `#182433` | (756,276); 162×28 | 13 |
| 16 | `135:351` | `Hari` | SemiBold 18; `#182433` | (979,276); 162×28 | 4 |
| 17 | `135:352` | `Semester` | SemiBold 18; `#182433` | (1203,276); 162×30 | 8 |
| 18 | `135:357` | `Mutawassit A` | SemiBold 20; `#182433` | (474,322); 196×28 | 12 |
| 19 | `135:358` | `Tahsin` | SemiBold 20; `#182433` | (769,322); 90×28 | 6 |
| 20 | `135:359` | `Senin` | SemiBold 20; `#182433` | (992,322); 126×28 | 5 |
| 21 | `135:360` | `Ganjil` | SemiBold 20; `#182433` | (1214,322); 94×28 | 6 |

**Baris data dan tombol (3 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Box | Kar. |
|---:|---|---|---|---|---:|
| 22 | `127:911` | `Welly Zahra M, Kom`<br>`Senin`<br>`Mutawassit A`<br>`Tafsir`<br>`14.00 - 15.00` | font/size —; `#182433` | (599.58,518); 295.80×125 | 58 |
| 23 | `135:324` | `Welly Cantik M, Kom`<br>`Senin`<br>`Mutawassit A`<br>`Tafsir`<br>`14.00 - 15.00` | font/size —; `#182433` | (599.58,714); 295.80×125 | 59 |
| 24 | `135:376` | `Tampilkan` | SemiBold 18; `#ffffff` | (1234,423); 100×29 | 9 |

### 5.3 Ringkasan teks

| Font | Jumlah | Ukuran | Jumlah | Warna | Jumlah |
|---|---|---|---|---|---|
| Poppins SemiBold | 20 | 16 | 1 | #182433 | 13 |
| Poppins Medium | 1 | 18 | 5 | #ffffff | 10 |
| Tidak tersedia | 3 (127:903, 127:911, 135:324) | 20 | 4 | #647182 | 1 |
| | | 21 | 7 | | |
| | | 24 | 1 | | |
| | | 25 | 1 | | |
| | | Tidak tersedia | 5 (127:860, 127:890, 127:903, 127:911, 135:324) | | |

### Verifikasi konsistensi

- 9 + 2 + 2 + 8 + 3 = **24 teks** = 24 node TEXT (14 langsung root + 10 internal).
- Total karakter = **412** = totalChars.
- 1 root + 41 child langsung + 87 internal = **129** = jumlah kolom Total distribusi tipe = jumlah seluruh bucket kedalaman (1+41+53+20+14).

## 6. Warna dan Seluruh Properti Visual (E)

### 6.1 Fill dan palet warna

| Warna / tipe fill | Total | Visible | Hidden |
|---|---:|---:|---:|
| `#ffffff` | 66 | 33 | 33 |
| `#182433` | 13 | 13 | 0 |
| `#465362` | 7 | 7 | 0 |
| `#0c6b53` | 6 | 6 | 0 |
| `#f9fafc` | 1 | 1 | 0 |
| `#2dd4c0` | 1 | 1 | 0 |
| `#dce2e7` | 1 | 1 | 0 |
| `#e5f4f1` | 1 | 1 | 0 |
| `#647182` | 1 | 1 | 0 |
| **Total SOLID** | **97** | | |
| IMAGE (`127:863`) | **1** | 1 | 0 |
| **Total fill** | **98** | | |

- `#2dd4c0` termasuk palet utama (highlight `136:604`).
- Warna di luar palet utama: `#647182` (search), `#e5f4f1` (`127:900`), shadow `#61b55c80`.

### 6.2 Stroke, radius, shadow, dan effects

- **Stroke (21 entri)**: `#ffffff` w2 `127:857`; `#ffffff` w5 `127:862`; `#dce2e7` w1 `127:904`, `127:908`, `135:323`, `135:348`, `135:353`-`135:356`; `#0c6b53` w1 `135:374`; `#465362` w1.5 `127:949`, `127:950`, `127:951`, `135:336`, `135:337`, `135:338`; `#465362` w2 `135:141`, `135:142`, `135:343`, `135:344`.
- **Radius**: **129 node** = `0` (72) + `5` (2) + `7` (1) + `10` (6) + `30` (2) + **tanpa atribut** (46).
- **Shadow**: `DROP_SHADOW` r4 `#61b55c80` opacity 0.5 offset (0,4) pada **3 node**: `127:908`, `135:323`, `135:348`.
- **Opacity node non-1**: `127:948` = 0.2 dan `135:335` = 0.2 (vector di dalam grup ikon kalender, anak `127:946` dan `135:333`). Paint opacity non-1: tidak ada.
- Tidak ada `layoutMode`, `constraints`, `reactions`, `boundVariables`, atau referensi style yang dikembalikan.

### 6.3 Kontras terhitung dari HEX metadata

| Pasangan | Rasio | Konteks |
|---|---:|---|
| `#ffffff` / `#2dd4c0` | **1.86:1** | highlight menu aktif `136:604`, label `127:876` - **gagal** 3:1/4.5:1 |
| `#ffffff` / `#0c6b53` | 6.47:1 | sidebar `127:854` (teks `127:858`); `Tampilkan` `135:376` di `135:374` |
| `#647182` / `#ffffff` | 4.97:1 | search `127:905` di box `127:904` |
| `#182433` / `#ffffff` | 15.68:1 | `135:349` di latar kartu info `135:348`; `135:357` di `135:353` |

Tidak ada chip status di frame ini - dikonfirmasi (0 chip, 0 teks status berwarna). Satu-satunya kegagalan kontras: highlight menu aktif.

### 6.4 Perbandingan palet status

| Elemen | Frame ini | Pembanding |
|---|---|---|
| Chip status berwarna | **tidak ada** | Desktop - 22: #e4efff/#1d4ed8, #fef3c7/#fbbc05, #eef1f4/#465362; Desktop - 24: #096147/#e6f8ec, #a51f23/#fee2e2, #1d4ed8/#e4efff, #875006/#fef3c7; Desktop - 25: tidak ada; Desktop - 19/21: #ecfff2/#0c6b53 atau #e6f8ec/#096147, #fee2e2/#ea4335; admin 10/16/18: #e6f8ec/#096147, #fee2e2/#a51f23 |
| Warna yang muncul | brand/neutral saja | - |

### Verifikasi konsistensi

- Fill: 9 warna = **97 solid** + 1 IMAGE = 98.
- Radius: 72+2+1+6+2+46 = **129** = jumlah node.
- INSTANCE 2, GROUP 8, FRAME 32 = distribusi tipe Tahap 1.
- Hidden fill 33 = 31 FRAME + 2 INSTANCE.
- Teks: 16 AUTO + 8 PIXELS = 24; 14 NONE + 10 HEIGHT = 24.
- Stroke: 1+1+8+1+6+4 = 21.

## 7. Posisi, Ukuran, Alignment, dan Overflow (F)

**Rumus konversi (satu kalimat):** root-local(n) = x/y FigCraft apa adanya + offset ancestor FRAME/INSTANCE saja (GROUP dilewati) - sidebar flat (`127:854` child langsung root) dan tidak ada container FRAME di jalur teks yang diaudit; halaman = (12961 + x, 173 + y).

### 7.1 Sidebar flat (23 child langsung)
- Latar `127:854`: `(-22,-20)` 380×1110 → keluar root **kiri 22, atas 20, bawah 66** (tepi bawah 1090 vs 1024; tinggi 1110 melebihi root 86 px, tetapi karena mulai di -20 hanya 66 px keluar di bawah).
- Highlight `136:604`: `(-9,685)` 345×71 → keluar kiri **9**.
- Label `Laporan` `127:876`: `(108,704)` 246×52 → kanan **354** vs highlight kanan **336** = overflow **18 px**; bawah 756 = highlight bawah 756 → **0**; pusat dx **67.5**, dy **9.5**.
- 7 label y `346/422/491/562/638/704/773` → pitch **76/69/71/76/66/69**.
- Ikon: `127:866` 46×46 (pusat x 57, dCy -10) · `127:871` VECTOR 46×35 (60, -13.5) · `127:878` 41×41 (59.5, -13.5) · `127:880` 36×36 (60, -12) · `127:882` 36×36 (61, -11) · `127:884` 29×29 (65.5, -9.5) · `127:886` 37×37 (61.5, -9.5). Pusat x rentang **57..65.5 = 8.5 px**.

### 7.2 Logo
- Frame `127:856`: `(24,111)` 69×69 - **0 child**.
- Vector `127:857`: `(113,136)` 57.5×57.5 → **20 px di kanan** frame, overlap bbox 0×44.
- Image `127:863`: `(93,124)` 98×63 → overlap frame **0×56** (bersebelahan tepat di x=93); overlap dengan vector **57.5×51**.
- Hamburger `127:861`: `(20,26)` 54×54; anak `127:862`: VECTOR 40.5×31.5 di `(26.75,37.25)`, stroke `#ffffff` **w5**.

### 7.3 Topbar
- Pusat y: user `127:893` 57 · bell `127:894` 58 · akun `127:890` 65.5 · tanggal `127:889` 66 · panah `127:891` 71 → rentang **14 px**.
- `127:891`: `(1425,48)` 23×46 → kanan 1448, keluar root **8**; vector `127:892`: `(1443.37,83.44)` 13.673×24.859 → melewati frame **9.0465/14.2983**, keluar root **17.046**.

### 7.4 Divider
- `127:898`: `(358,115)` 1082×2 → tepi kanan **1440** (tepat).

### 7.5 Heading
- Ikon `127:899`: `(393,130)` 99×99; di dalamnya `127:900` FRAME 82.5×82.5 `(401.25,138.25)` fill `#e5f4f1` (margin 8.25).
- Teks `127:903`: `(493,137)` 487×78 → gap x **1 px**; overlap y **78** (x tidak beririsan - bukan potensi tabrakan bbox).

### 7.6 Search
- Box `127:904`: `(404,411)` 695×57; ikon `127:906`: `(422,419)` 41×41 (padding kiri **18**, pusat y = box); teks `127:905`: `(498,427)` 181×23 (padding kiri **94**, pusat y **-1**); gap ikon→teks **35**.
- Hanya 3 child - tanpa filter/tombol.

### 7.7 Kartu info `Group 4` (135:347)
- Group: `(404,251)` 998×140 (2 px lebih lebar dari group baris 996).
- Latar `135:348`: RECTANGLE 998×140, stroke `#dce2e7` w1, shadow.
- Label: `135:349` Kelas `(463,276)` **316×28** (kanan **779** vs `135:350` mulai **756** → overlap bbox **23×28**) · `135:350` Mata Pelajran `(756,276)` 162×28 · `135:351` Hari `(979,276)` 162×28 · `135:352` Semester `(1203,276)` 162×30.
- Kotak nilai: `135:353` `(459,310)` 262×51 · `135:354` `(755,310)` 186×51 · `135:355` `(975,310)` 194×51 · `135:356` `(1198,310)` 179×51 (semua RECTANGLE stroke `#dce2e7` w1).
- Nilai: `135:357` Mutawassit A `(474,322)` 196×28 · `135:358` Tahsin `(769,322)` 90×28 · `135:359` Senin `(992,322)` 126×28 · `135:360` Ganjil `(1214,322)` 94×28.
- 3 panah 23×46: `135:361` `(716,327)` · `135:363` `(941,326)` · `135:365` `(1374,323)`; vector keluar frame **9.0465/14.2983**. Overlap panah-kotak nilai: `135:361`×`135:353` **5×34**; `135:365`×`135:356` **3×38**; `135:363` 0.
- Panah ke-4 `142:1951`: `(1156,326)` 23×46 berada **di dalam bbox kartu info** (404..1402 × 251..391), tetapi **induknya root, bukan Group 4** - struktur tidak konsisten. Vector `142:1952` keluar frame 9.0465/14.2983.

### 7.8 Baris data
- `Group 1` `135:321`: `(401,489)` 996×180 (latar `127:908`); `Group 2` `135:322`: `(401,685)` 996×180 (latar `135:323`); gap **16 px**.
- Tiap group 8 child: teks 5 baris `295.80×125` (`127:911`/`135:324`), ikon `100.68×100.68` (`127:914`/`135:325` - bukan 99), panah `33.56×67.12` (`127:934` di (1300,546) · `135:331` di (1295.72,740.95); vector keluar frame **13.2/20.86**), kalender 18.31, storage 16.27, clock 17.29, conference 20.34.

### 7.9 Tombol Tampilkan
- Latar `135:374`: `(1118,411)` 282×57, stroke `#0c6b53` **w1**, fill `#0c6b53`.
- Teks `135:376`: `(1234,423)` 100×29 → padding **116/12/66/16**; pusat **dx 25, dy -2**.
- Ikon `135:378`: `(1178,423)` 30×34 → padding kiri **60**, gap ikon→teks **26**.

### 7.10 Jarak dan batas root
- Divider → heading **13**; heading → kartu info **22**; kartu info → search **20**; search → baris 1 **21**; baris 1 → baris 2 **16**; baris 2 bawah 865 → root **159**.
- Margin kanan: kartu info **38**, group baris **43**, tombol Tampilkan **40**.
- Keluar root: sidebar kiri 22/atas 20/bawah 66; highlight kiri 9; panah topbar kanan 8 (vector 17.046).

### 7.11 Cek overflow seluruh panah

| Panah | Ukuran | Vector overflow kanan/bawah |
|---|---|---|
| 127:891 | 23×46 | 9.0465 / 14.2983 |
| 142:1951 | 23×46 | 9.0465 / 14.2983 |
| 135:361, 135:363, 135:365 | 23×46 | 9.0465 / 14.2983 |
| 127:934 | 33.56×67.12 | **13.2 / 20.86** |
| 135:331 | 33.56×67.12 | **13.2 / 20.86** |

Varian 18×36 tidak ada di frame ini.

## 8. Temuan Terkonfirmasi dari Metadata (12 Temuan) (G)

Seluruh overlap/overflow di bawah adalah **geometri bounding box metadata**. Total temuan **Desktop - 27 = 12** (`T-01`–`T-12`; **P1 = 1, P2 = 3, P3 = 8**); padanan potensi visual di §9.1.

**Konfirmasi 11 pola sistemik:**

| Pola | Ada? | Node ID / angka | Prio |
|---|---|---|---|
| 1. Panah topbar ter-clip | **ADA** (T-02) | `127:891`/`127:892`; frame keluar root 8; vector 9.0465/14.2983, root 17.046 | P2 |
| 2. Highlight menu aktif 1.86:1 | **ADA** (T-01) | `136:604`/`127:876`; 1.86:1; kanan 18/bawah 0; dx 67.5/dy 9.5 | P1 |
| 3. Sidebar/highlight keluar root | **ADA** (T-04) | `127:854` kiri 22/atas 20/bawah 66; `136:604` kiri 9 | P2 |
| 4. Ikon sidebar tidak seragam | **ADA** (T-06) | ukuran 29-46 + vector 46×35; pusat x rentang 8.5; pitch 66-76; dCy 9.5-13.5 | P3 |
| 5. Hidden fill putih | **ADA** (T-07) | 33 node (31 FRAME + 2 INSTANCE) | P3 |
| 6. Logo image + frame overlap | **-** | `127:856` (69×69, 0 child) vs `127:863` (93,124) 98×63: overlap 0×56 (bersebelahan); vector `127:857` 20 px di kanan frame | - |
| 7. Topbar tidak sejajar vertikal | **ADA** (T-08) | pusat y 57-71, rentang 14 | P3 |
| 8. Vector panah melewati frame induk | **ADA** (T-03) | 23×46 ×5: 9.0465/14.2983; 33.56×67.12 ×2: **13.2/20.86**; 18×36 tidak ada | P2 |
| 9. Divider tabel keluar kartu | **-** | tidak ada tabel; divider `127:898` berakhir tepat 1440 | - |
| 10. Pagination kotak duplikat/kosong | **-** | tidak ada node pagination di 129 node | - |
| 11. Palet status tidak konsisten | **-** | tidak ada chip status berwarna | - |

| ID | Prio | Temuan | Bukti Node ID dan angka |
|---|---|---|---|
| T-01 | **P1** | Highlight menu aktif 1.86:1; label melewati highlight 18 px. *(pola 2)* | `136:604` #2dd4c0 345×71; `127:876` putih 246×52; **1.86:1**; kanan **18**, bawah 0; dx 67.5/dy 9.5. |
| T-02 | **P2** | Panah topbar keluar root. *(pola 1)* | `127:891` kanan 1448 (**8**); `127:892` root 17.046; frame clips true. |
| T-03 | **P2** | Vector panah melewati frame induk. *(pola 8)* | `127:892`, `142:1952`, `135:362`, `135:364`, `135:366`: **9.0465/14.2983**; `127:935`, `135:332`: **13.2/20.86** (frame 33.56×67.12). |
| T-04 | **P2** | Sidebar/highlight keluar root. *(pola 3)* | `127:854` 380×1110 di (-22,-20) → kiri **22**, atas **20**, bawah **66**; `136:604` kiri **9**; root clip true. |
| T-05 | **P3** | *(baru)* FRAME logo tanpa child; vector logo terpisah. | `127:856` 69×69 di (24,111) childCount **0**; vector `127:857` (113,136) 57.5×57.5 → **20 px** di kanan frame; image `127:863` (93,124) bersebelahan (overlap 0×56). |
| T-06 | **P3** | Ikon/label sidebar tidak seragam. *(pola 4)* | 29-46 px + vector 46×35; pusat x rentang **8.5**; pitch 76/69/71/76/66/69; dCy 9.5-13.5. |
| T-07 | **P3** | 33 hidden fill #ffffff. *(pola 5)* | 31 FRAME + 2 INSTANCE (ID §4.4); root tidak termasuk. |
| T-08 | **P3** | Topbar tidak sejajar vertikal. *(pola 7)* | pusat y 57/58/65.5/66/71; rentang **14**. |
| T-09 | **P3** | *(baru)* Frame ikon besar 100.68, bukan 99. | `127:914` dan `135:325` 100.68×100.68 - di frame lain ikon serupa 99×99 (mis. Desktop - 22 `111:415`); selisih **1.68 px**. |
| T-10 | **P3** | *(baru)* Label `Kelas` 316 px melewati kolom kedua. | `135:349` (463,276) 316×28 kanan **779** vs `135:350` mulai **756** → overlap bbox **23×28**; label lain 162×28. |
| T-11 | **P3** | *(baru)* Tombol Tampilkan tidak konsisten dengan tombol frame lain. | `135:374` stroke `#0c6b53` **w1** (bandingkan `142:2082` Desktop - 24/25: w2); padding teks **116/12/66/16**, pusat dx 25/dy -2. |
| T-12 | **P3** | *(baru)* Panah ke-4 di kartu info berada di root, bukan di dalam `Group 4` (struktur tidak konsisten). | `142:1951` (1156,326) 23×46 berada dalam bbox `Group 4` (404..1402 × 251..391), induk `127:853`. |

**Rekap prioritas T: P1 = 1 (T-01); P2 = 3 (T-02, T-03, T-04); P3 = 8 (T-05-T-12). Total 12.**

## 9. Potensi Masalah Visual dan Konfirmasi Konten (H, J)

### 9.1 Potensi Masalah Visual yang Belum Diverifikasi (12 Potensi) (H)

> Seluruh butir adalah potensi dari metadata/geometri bounding box, **bukan** hasil inspeksi render.

| ID | T | Prio | Potensi masalah visual | Belum terverifikasi karena |
|---|---|---|---|---|
| V-01 | T-01 | **P1** | Label `Laporan` pudar di highlight teal (1.86:1) dan keluar highlight 18 px kanan | Tidak ada render; overlap bbox bukan bukti glyph bertabrakan |
| V-02 | T-02 | **P2** | Panah topbar tampak terpotong: **frame** `127:891` berakhir 8 px di luar root | Clipping piksel belum diperiksa; butir ini hanya posisi frame terhadap root |
| V-03 | T-03 | **P2** | Ujung vector panah tampak ter-clip: `127:892`/`142:1952`/`135:362`/`135:364`/`135:366` 9.0465/14.2983; `127:935`/`135:332` 13.2/20.86 (node 127:892 sama dengan V-02, aspek berbeda: vector vs frame) | Clipping vector belum diperiksa |
| V-04 | T-04 | **P2** | Tepi sidebar (22/20/66) dan highlight kiri (9) tampak terpotong | Hasil potongan butuh render |
| V-05 | T-05 | **P3** | Logo berpotensi tampak terpecah: frame 69×69 kosong, vector 20 px di kanannya, image bersebelahan | Isi IMAGE `127:863` tidak tersedia; render belum diperiksa |
| V-06 | T-06 | **P3** | Ikon menu sidebar tampak tidak membentuk kolom (pusat x rentang 8.5; ukuran 29-46) | Kesejajaran optis belum diperiksa |
| V-07 | T-07 | **P3** | 33 hidden fill putih berpotensi muncul sebagai kotak putih saat render atau ekspor; belum terverifikasi | Perilaku renderer terhadap fill `visible:false` belum diuji |
| V-08 | T-08 | **P3** | Item topbar tampak tidak sejajar vertikal (57-71) | Persepsi optis butuh render |
| V-09 | T-09 | **P3** | Dua frame ikon 100.68 tampak sedikit lebih besar dari standar 99 - **selisih 1.68 px, dampak visual sangat kecil; kemungkinan tidak terlihat** | Render belum diperiksa |
| V-10 | T-10 | **P3** | Label `Kelas` 316 px berpotensi menabrak area label kedua (overlap bbox 23×28) | Bbox teks adalah line box, bukan batas glyph; `textAlign` tidak tersedia |
| V-11 | T-11 | **P3** | Tombol `Tampilkan` tampak berbeda dari tombol frame lain (stroke w1 vs w2; padding 116/66) | Render belum diperiksa |
| V-12 | T-12 | **P3** | Panah ke-4 tampak berada di kartu info padahal bukan bagian `Group 4` (induk root) | Struktur vs tampilan belum dipastikan tanpa render |

**Rekap prioritas V: P1 = 1 (V-01); P2 = 3 (V-02-V-04); P3 = 8 (V-05-V-12). Total 12.**

### 9.2 Perlu Konfirmasi Konten (7 Butir: J.1–J.7) (J)

#### J.1 Hari vs tanggal
- Topbar `Kamis, 15 Oktober  2026` (`127:889`): 15 Okt 2026 = **Kamis** - konsisten.
- Kartu info `Hari` `Senin` (`135:351`, `135:359`); baris data juga `Senin` (`127:911`, `135:324`) - konsisten satu sama lain.
- Konfirmasi: tanggal topbar (15 Okt 2026) berbeda konteks dari hari kelas (Senin) - apakah memang dua acuan berbeda.

#### J.2 Duplikat
- `127:911` dan `135:324`: sama-sama 5 baris `Senin / Mutawassit A / Tafsir / 14.00 - 15.00`; hanya nama berbeda (58 vs 59 karakter).
- `135:349` overlaps `135:350` **23×28**.
- **4 panah 23×46**: 3 di `Group 4` (`135:361`, `135:363`, `135:365`) + 1 di root (`142:1951`).
- Konfirmasi: data dummy atau duplikasi tak disengaja.

#### J.3 Bentrok jadwal
- Dua baris data: `Senin`, `Mutawassit A`, `Tafsir`, `14.00 - 15.00` untuk dua guru berbeda - jadwal sama di kelas dan jam yang sama. Konfirmasi apakah bentrok atau memang dua guru dalam satu pertemuan.
- Tidak ada ruang di teks mana pun.

#### J.4 Typo/karakter khusus
- `Mata Pelajran` (`135:350`) - ejaan asli, seharusnya `Mata Pelajaran`.
- `Kelola kelas` (`127:874`) - huruf kecil, tidak konsisten dengan `Kelola User`/`Kelola Jadwal`.
- `Kamis, 15 Oktober  2026` - spasi ganda (`127:889`).
- `Cari Nama Guru...` - titik tiga literal (`127:905`).
- Konfirmasi: disengaja atau typo.

#### J.5 Akun
- `Admin\nwellyzahra@gmail.com` di topbar `127:890` dan sidebar `127:860` - **konsisten** (teks identik 26 karakter; warna #182433 vs #ffffff).
- Nama guru `Welly Zahra M, Kom` (`127:911`) dan `Welly Cantik M, Kom` (`135:324`) - konfirmasi apakah data dummy.

#### J.6 State UI
- Tidak ada chip status berwarna.
- Tombol `Tampilkan` (`135:374`): satu state statis - tidak ada node hover/disabled/pressed, tidak ada `visible:false`.
- 2 baris data terisi - tidak ada state kosong di data. Konfirmasi state yang perlu dirancang.

#### J.7 Ruang kosong
- Sidebar kiri **22**, atas **20**, bawah **66**; highlight kiri **9**; panah topbar kanan **8**.
- Margin kanan: kartu info **38**, baris data **43**, tombol Tampilkan **40**.
- Baris 2 bawah 865 → root **159 px**.

**Verifikasi konsistensi:** 12 T (P1=1, P2=3, P3=8) ↔ 12 V (P1=1, P2=3, P3=8) ↔ 7 butir J (`J.1`-`J.7`).

## 10. Keterbatasan Pemeriksaan dan Informasi yang Tidak Diperoleh (I)

### 10.1 Kendala pembacaan FigCraft

- **0 node gagal dibaca**: seluruh **129 node** berhasil dihitung.
- **Tidak ada timeout.** Respons root terdegradasi ke `standard` karena 41 child langsung; 14 node subtree ter-truncate dibaca ulang langsung (semua berhasil).
- Tidak ada screenshot, PNG, SVG render, atau pemeriksaan piksel; seluruh kesimpulan visual masih potensi dari metadata.

### 10.2 Informasi/atribut yang tidak tersedia

1. **Screenshot/render visual**: tampilan aktual, clipping piksel, posisi glyph, hasil shadow, urutan z tampilan belum diperiksa.
2. **Text alignment dan glyph**: `textAlign` tidak dikembalikan untuk **24/24** teks: `127:858, 127:860, 127:865, 127:872, 127:873, 127:874, 127:875, 127:876, 127:877, 127:889, 127:890, 127:903, 127:905, 127:911, 135:324, 135:349, 135:350, 135:351, 135:352, 135:357, 135:358, 135:359, 135:360, 135:376`.
3. **Metadata font tidak lengkap**: `fontSize` tidak tersedia untuk **5** node (`127:860`, `127:890`, `127:903`, `127:911`, `135:324`); `fontName` tidak tersedia untuk **3** node (`127:903`, `127:911`, `135:324`).
4. **`textAutoResize`**: `HEIGHT` 10 (`127:903`, `127:911`, `135:324`, `135:349`-`135:352`, `135:357`-`135:360`); `NONE` 14; `lineHeight` AUTO 16 / PIXELS 8.
5. **Prototype/interaksi**: `reactions` tidak dikembalikan untuk seluruh 129 node.
6. **Auto Layout dan constraints**: `layoutMode` tidak dikembalikan untuk node mana pun.
7. **Komponen**: `componentId` tidak dikembalikan untuk 2 INSTANCE (`127:855`, `127:893`).
8. **Design token/style**: `boundVariables` dan referensi `styles` tidak dikembalikan.
9. **Isi aset gambar**: `127:863` hanya fill `IMAGE` tanpa imageHash/konten.
10. **`absoluteBoundingBox`**: tidak tersedia; koordinat memakai x/y relatif parent dengan konvensi root-local.
11. **Stroke**: `strokeAlign`/`dashPattern` tidak tersedia untuk 21 entri stroke.
12. **Konteks opacity**: `127:948` dan `135:335` = 0.2 (vector di dalam grup ikon kalender, anak `127:946` dan `135:333`); paint opacity non-1: tidak ada.
13. **Konteks stroke**: `127:862` VECTOR 40.5×31.5 (anak hamburger `127:861`) dengan stroke `#ffffff` w5.
14. **Batas visual**: clipping, tabrakan glyph, perataan teks, persepsi kontras, urutan z visual, isi image/vector, dan status data dummy tidak dapat dipastikan tanpa render.

## 11. Rekap, Matriks Prioritas, Rekomendasi, dan Kesimpulan

### 11.1 Rekap jumlah temuan

- **Node unik**: **129 node** (1 root + 41 child langsung + 87 internal); **24 node `TEXT`** (412 karakter); **41 node berchild**; **0 node gagal dibaca**.
- **Temuan terkonfirmasi dari metadata**: **12** (`T-01`–`T-12`; P1 = 1, P2 = 3, P3 = 8).
- **Potensi masalah visual belum diverifikasi**: **12** (`V-01`–`V-12`; P1 = 1, P2 = 3, P3 = 8).
- **Total temuan + potensi visual**: **24**.
- **Perlu konfirmasi konten**: **7 butir** (`J.1`–`J.7`).
- **Total butir audit**: **31** (12 temuan metadata + 12 potensi visual + 7 konfirmasi konten).

### 11.2 Matriks prioritas

| Prioritas | Temuan terkonfirmasi | Potensi visual | Total | Fokus |
|---|---:|---:|---:|---|
| **P0** | 0 | 0 | 0 | Tidak ada temuan yang terbukti kritis/blocking. |
| **P1** | 1 (`T-01`) | 1 (`V-01`) | 2 | Kontras menu aktif 1.86:1 dan label keluar highlight. |
| **P2** | 3 (`T-02`–`T-04`) | 3 (`V-02`–`V-04`) | 6 | Panah topbar/vector, sidebar/highlight. |
| **P3** | 8 (`T-05`–`T-12`) | 8 (`V-05`–`V-12`) | 16 | Logo, ikon sidebar, hidden fill, topbar, ukuran ikon, label Kelas, tombol, panah root. |
| **Total** | **12** | **12** | **24** | |

### 11.3 Urutan rekomendasi verifikasi/perbaikan

1. **Render visual lebih dulu (P1)** - periksa menu aktif `Laporan` (`T-01`).
2. **Perbaiki kontras menu aktif (P1)** - ubah teks `127:876`/highlight `136:604`; selaraskan label (kanan 18 px).
3. **Rapikan P2** - panah topbar (`T-02`), vector overshoot termasuk varian 33.56×67.12 (`T-03`), sidebar/highlight (`T-04`).
4. **Rapikan P3** - logo (`T-05`), ikon sidebar (`T-06`), hidden fill (`T-07`), topbar (`T-08`), ukuran ikon 100.68 (`T-09`), label Kelas (`T-10`), tombol Tampilkan (`T-11`), panah root (`T-12`).
5. **Konfirmasi konten (J.1–J.7)** sebelum desain dijadikan acuan final.

### 11.4 Kesimpulan status audit

- **Audit metadata: lengkap** - seluruh **129 node** berhasil dibaca; identitas frame, fungsi halaman, hierarki, **24 teks**, warna, properti visual, geometri, dan kontras telah didokumentasikan. Total temuan metadata **12** (P1 = 1, P2 = 3, P3 = 8).
- **Audit visual: belum lengkap** - belum ada pemeriksaan screenshot/render; **12 potensi visual** tetap berstatus potensi.
- **Konten**: **7 butir** perlu konfirmasi (`J.1`–`J.7`).
- **Hubungan halaman**: `Desktop - 27` adalah halaman peran **Admin** (tujuh entri sidebar, menu aktif Laporan) berisi Absensi Guru versi admin; halaman penuh tersendiri, bukan modal/state overlay. Sidebar berbentuk **flat** tanpa wrapper GROUP - berbeda dari frame Guru. Pasangan kembar yang tercatat tetap hanya **Desktop - 16 & Desktop - 17**.
- **Read-only**: tidak ada perubahan pada desain Figma, source code aplikasi, database, maupun commit Git. Dokumentasi audit disimpan di `docs/audit-figma/desktop-27.md`.
