# Audit Desain Figma — Halaman Kelola Laporan / Hub Modul Laporan (`Desktop - 14`)

> Audit dilakukan **read-only** menggunakan FigCraft pada channel **`design-1`**.
> File: **TQA Darussalam (Copy)** · Page: **Page 1** · Frame: **Desktop - 14** (`87:2407`) · Tanggal audit: 2026-12-20.
> Tidak ada perubahan pada desain Figma, source code aplikasi, database, maupun Git.
> Pembacaan dilakukan menggunakan `ping`, `get_mode`, `get_document_info`, dan `nodes(method: "get")` per node; laporan disusun dari metadata FigCraft. Screenshot/render visual belum diperiksa.
> Pemetaan bagian laporan: **A** = §1–2, **B** = §3, **C** = §4, **D** = §5, **E** = §6, **F** = §7, **G** = §8, **H** = §9.1, **I** = §10, **J** = §9.2.

## 0. Langkah 0 — Rekonsiliasi Daftar Frame Page 1

Koneksi FigCraft channel **`design-1`** aktif (`connected: true`, latensi **31 ms**). Dokumen **TQA Darussalam (Copy)**, `Page 1` memiliki **32 frame top-level** bernama `Desktop - *`; seluruhnya berukuran **1440 × 1024**.

| No | Nama Frame | Node ID | Ukuran | Status sebelum audit Desktop - 14 |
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
| 12 | Desktop - 14 | `87:2407` | 1440×1024 | Belum diaudit (diaudit di dokumen ini) |
| 13 | Desktop - 15 | `87:2551` | 1440×1024 | Belum diaudit |
| 14 | Desktop - 16 | `88:2801` | 1440×1024 | Belum diaudit |
| 15 | Desktop - 17 | `95:140` | 1440×1024 | Belum diaudit |
| 16 | Desktop - 18 | `96:512` | 1440×1024 | Belum diaudit |
| 17 | Desktop - 19 | `107:71` | 1440×1024 | Belum diaudit |
| 18 | Desktop - 21 | `111:369` | 1440×1024 | Belum diaudit |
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
- Sudah diaudit sebelum dokumen ini: **11** (Desktop - 1–7, 9, 10, 11, 13).
- Belum diaudit sebelum dokumen ini: **21** (Desktop - 14–19, 21–25, 27–36).
- **Desktop - 8: tidak ditemukan.**
- **Desktop - 12: tidak ditemukan.**
- Nomor lain yang juga tidak ditemukan di Page 1: **Desktop - 20** dan **Desktop - 26**.
- Setelah audit Desktop - 14: progres **12 dari 32 frame**; frame berikutnya sesuai urutan Page 1 adalah **Desktop - 15 (`87:2551`)**.

## 1. Identitas Frame dan Status Koneksi FigCraft (A)

| Pemeriksaan | Hasil |
|---|---|
| Channel | `design-1` |
| Koneksi | `connected: true`, latensi **31 ms** |
| Dokumen | `TQA Darussalam (Copy)` |
| Page | `Page 1` |
| Node root | `87:2407`, nama `Desktop - 14`, tipe `FRAME` |
| Posisi root di page | `(9809, 173)` |
| Ukuran root | `1440 × 1024 px` |
| Fill root | `#f9fafc`, visible, opacity 1 |
| Corner radius root | `0` |
| `clipsContent` root | `true` |
| Effects root | Tidak ada |
| `visible: false` | **0 node** |
| Hidden fill | **20 node** (`#ffffff`, `visible:false`) pada wrapper/instance ikon |
| Jumlah child langsung | **48 node** |
| Total node unik | **84 node** = 1 root + 48 child langsung + 35 node internal |
| Kedalaman maksimum | Level 3 di bawah root |
| Distribusi kedalaman | depth 0 = 1; depth 1 = 48; depth 2 = 29; depth 3 = 6 |
| Node gagal diperoleh | **0 node unik** — seluruh 84 node berhasil dibaca |

Distribusi tipe seluruh 84 node:

| Tipe | Total | Langsung root | Internal |
|---|---:|---:|---:|
| `FRAME` | 21 | 16 | 4 |
| `RECTANGLE` | 10 | 10 | 0 |
| `INSTANCE` | 2 | 2 | 0 |
| `VECTOR` | 32 | 2 | 30 |
| `TEXT` | 18 | 18 | 0 |
| `GROUP` | 1 | 0 | 1 |
| **Total** | **84** | **48** | **35** |

- **0 node** `visible:false`; seluruh node visible true.
- **20 hidden fill** `#ffffff` (`visible:false` pada fill), seluruhnya pada wrapper/instance ikon.
- Tidak ada `layoutMode`, padding Auto Layout, `itemSpacing`, `constraints`, `reactions`, `boundVariables`, atau referensi style yang dikembalikan untuk node mana pun.

## 2. Fungsi dan Isi Halaman (A)

Berdasarkan metadata yang ditemukan, `Desktop - 14` adalah halaman admin **Kelola Laporan** yang berfungsi sebagai **hub modul Laporan**. Halaman menampilkan sidebar navigasi, topbar tanggal/admin, heading halaman, dan tiga kartu pintasan menuju modul laporan.

- **Judul halaman**: `Kelola Laporan` dengan subjudul `Kelola Semua laporan TQA Darussalam` (`87:2457`).
- **Peran pengguna**: admin — akun `Admin\nwellyzahra@gmail.com` muncul di sidebar (`87:2414`) dan topbar (`87:2444`).
- **Sidebar**: background hijau `#0c6b53`; instance ikon user `87:2409`; frame logo `87:2410` + image `87:2417`; brand `TQA Darussalam` (`87:2412`); akun admin; hamburger; highlight menu `87:2418` `#2dd4c0`; menu Dashboard, Kelola User, Mata Pelajaran, **Kelola kelas**, Kelola Jadwal, **Laporan** (aktif), Logout; ikon menu.
- **Topbar**: tanggal `Kamis, 15 Oktober  2026` (`87:2443`, dua spasi), lonceng `87:2448`, instance user `87:2447`, akun admin `87:2444`, panah profil `87:2445`, garis pemisah `87:2452`.
- **Heading**: frame ikon `87:2453` (`87:2508` → `87:2509`) dan teks `87:2457`.
- **Kartu pintasan**:
  - `ABSENSI SANTRI` (`87:2464`) — `Kelola dan Lihat Data Kehadiran Santri` (`87:2511`).
  - `ABSENSI GURU` (`87:2523`) — `Kelola dan Lihat Data Kehadiran Guru` (`87:2525`).
  - `NILAI` (`87:2536`) — `Kelola dan Lihat Data Nilai ` (`87:2538`, trailing space).
- Setiap kartu memiliki kotak ikon dan tombol panah sendiri.
- Tidak ditemukan tabel, filter, form, pagination, modal, dropdown terbuka, empty state, atau footer pada frame ini.

## 3. Struktur Layout dan Hierarki Node (B)

### 3.1 Fakta struktur

- Root `87:2407` memiliki **48 child langsung**: 22 node sidebar, 5 topbar, 1 divider, 2 heading, dan 18 kartu.
- **Struktur datar**: seluruh **18 node `TEXT`** adalah child langsung root, bukan child kartu. Tidak ada wrapper/group per kartu; asosiasi teks dengan kartu hanya dapat disimpulkan dari posisi.
- **4 FRAME internal**: `87:2508` (ikon heading), `87:2515` (tombol panah kartu 1), dan dua frame dalam tombol panah kartu 2/3.
- **1 GROUP internal**: `87:2449` (isi lonceng topbar) dengan dua vector `87:2450`/`87:2451`.
- **2 INSTANCE**: `87:2409` (ikon user sidebar, 61×55, putih) dan `87:2447` (ikon user topbar, 49×48, hijau).
- **30 VECTOR internal** dan **2 VECTOR langsung** (`87:2425` ikon Dashboard, `87:2479` glyph kartu 1).
- **20 hidden fill** `#ffffff` pada wrapper/instance ikon.
- **Rantai terdalam**:
  - `87:2453` → `87:2508` → `87:2509`
  - `87:2466` → `87:2515` → `87:2516`
  - `87:2448` → `87:2449` → `87:2450`/`87:2451`
- Tidak ada Auto Layout, constraints, reactions, atau boundVariables yang dikembalikan.

### 3.2 Pengelompokan konseptual child langsung root (48)

| Kelompok | Jumlah child langsung |
|---|---:|
| Sidebar (latar, instance user, hamburger, logo frame, image, brand, akun, highlight, 7 teks menu, 7 ikon menu) | 22 |
| Topbar (tanggal, akun, panah frame, user instance, lonceng frame) | 5 |
| Divider | 1 |
| Heading (frame ikon + teks) | 2 |
| Kartu (3 background, 3 judul, 3 deskripsi, 3 kotak ikon, 3 glyph, 3 tombol panah) | 18 |
| **Total** | **48** |

### 3.3 Pohon hierarki ringkas

```text
Desktop - 14 (87:2407, FRAME 1440×1024, clipsContent:true, 48 child langsung)
├─ Sidebar (22 child): 87:2408 bg; 87:2409 INSTANCE user (+2 vector);
│  87:2410 FRAME logo (+1 vector); 87:2417 image 6; 87:2412 brand;
│  87:2414 akun; hamburger; 87:2418 highlight; 7 teks menu; 7 ikon menu
├─ Topbar (5 child): 87:2443 tanggal; 87:2444 akun;
│  87:2445 FRAME panah (+87:2446 vector); 87:2447 INSTANCE user (+2 vector);
│  87:2448 FRAME lonceng (87:2449 GROUP → 87:2450/87:2451)
├─ Divider (1): 87:2452
├─ Heading (2): 87:2453 FRAME (87:2508 → 87:2509); 87:2457 teks
└─ Kartu (18): 3 rect; 3 judul; 3 deskripsi; 3 kotak ikon; 3 glyph; 3 tombol panah
```

## 4. Inventaris Komponen Non-Teks (66 Node) (C)

> Seluruh **18 node `TEXT`** dirinci pada §5. Bagian ini memuat **66 node non-teks** = root 1 + 30 child langsung non-teks + 35 internal. Node yang ID-nya tidak dipertahankan dalam ringkasan audit ditulis sebagai kelompok; jumlahnya tetap dihitung. Koordinat ditulis dalam koordinat root untuk child langsung root; koordinat lokal untuk node di dalam FRAME/INSTANCE/GROUP internal.

### 4.1 Child Langsung Root Non-Teks (30 node)

| Kelompok | Jumlah | Node ID diketahui | Properti / peran |
|---|---:|---|---|
| Background sidebar | 1 | `87:2408` | RECTANGLE `(-22,-20)` 380×1110, fill `#0c6b53`, r5; keluar root 22/20/66 |
| Instance ikon user sidebar | 1 | `87:2409` | INSTANCE `qlementine-icons:user-16` 61×55, fill putih; 2 vector internal |
| Hamburger | 1 | — | FRAME, 1 vector; hidden fill putih |
| Frame logo | 1 | `87:2410` | FRAME `(134,111)` 69×69, hidden fill putih, clip true; 1 vector |
| Image logo | 1 | `87:2417` | RECTANGLE `(120,105)` 98×63, fill `IMAGE` (`image 6`); isi tidak tersedia |
| Highlight menu aktif | 1 | `87:2418` | RECTANGLE `(-5,688)` 345×71, fill `#2dd4c0`, r5; keluar root kiri 5 |
| Ikon menu | 7 | `87:2425` (Dashboard, VECTOR), `87:2438` (Laporan, FRAME; child `87:2439`) | 5 frame ikon menu lain tanpa ID rinci; seluruhnya hidden fill putih |
| **Total** | **13** | | |

### 4.2 Topbar dan Divider (6 node)

| Node ID | Nama / Peran | Tipe | Posisi | Ukuran | Properti |
|---|---|---|---|---|---|
| `87:2443` | Tanggal topbar | TEXT | `(393,47)` | 297×38 | lihat §5 |
| `87:2444` | Akun topbar | TEXT | `(1152,26)` | 218×79 | lihat §5 |
| `87:2445` | `weui:arrow-outlined` — panah topbar | FRAME | `(1425,48)` | 23×46 | hidden fill putih; clip true; child `87:2446` |
| `87:2447` | `qlementine-icons:user-16` — ikon user topbar | INSTANCE | `(1084,33)` | 49×48 | fill `#0c6b53`; 2 vector internal |
| `87:2448` | `akar-icons:bell` — lonceng | FRAME | `(1010,38)` | 40×40 | hidden fill putih; clip true; child `87:2449` |
| `87:2452` | Garis pemisah topbar | RECTANGLE | `(358,115)` | 1082×2 | fill `#dce2e7`, r0 |

Keturunan lonceng dan panah:

| Parent | Node ID | Tipe / Peran | Posisi lokal | Ukuran | Style |
|---|---|---|---|---|---|
| `87:2448` | `87:2449` | GROUP — isi lonceng | — | — | 2 vector |
| `87:2449` | `87:2450` | VECTOR — badan lonceng | — | — | `#465362` |
| `87:2449` | `87:2451` | VECTOR — bagian lonceng | — | — | `#465362` |
| `87:2445` | `87:2446` | VECTOR — glyph panah | `(18.373,35.439)` | 13.673×24.859 | fill `#465362`; keluar frame kanan 9.046/bawah 14.298 |

### 4.3 Heading (4 node)

| Node ID | Nama / Peran | Tipe | Posisi | Ukuran | Properti |
|---|---|---|---|---|---|
| `87:2453` | `icon-park-solid:round` — frame ikon heading | FRAME | `(393,130)` | 99×99 | hidden fill putih; clip true; child `87:2508` |
| `87:2508` | Frame dalam ikon heading | FRAME | — | — | child `87:2509` |
| `87:2509` | Vector glyph heading | VECTOR | — | — | `#0c6b53` |
| `87:2457` | Teks heading + subjudul | TEXT | `(493,137)` | 487×78 | lihat §5; mixed font |

### 4.4 Kartu Pintasan (18 child langsung + internal)

| Node ID | Nama / Peran | Tipe | Posisi | Ukuran | Properti |
|---|---|---|---|---|---|
| `87:2462` | Background kartu 1 | RECTANGLE | `(401,269)` | 907×129 | `#ffffff`, r10, stroke `#dce2e7`, drop shadow |
| `87:2517` | Background kartu 2 | RECTANGLE | `(401,414)` | 907×129 | `#ffffff`, r10, stroke `#dce2e7`, drop shadow |
| `87:2532` | Background kartu 3 | RECTANGLE | `(401,559)` | 907×129 | `#ffffff`, r10, stroke `#dce2e7`, drop shadow |
| `87:2513` | Kotak ikon kartu 1 | RECTANGLE | `(435,290)` | 87×79 | `#e5f4f1`, r20 |
| `87:2519` | Kotak ikon kartu 2 | RECTANGLE | `(436,439)` | 87×79 | `#e5f4f1`, r20 |
| `87:2534` | Kotak ikon kartu 3 | RECTANGLE | `(436,584)` | 87×79 | `#e5f4f1`, r20 |
| `87:2479` | Glyph ikon kartu 1 | VECTOR | — | — | vector langsung |
| `87:2545` | Frame glyph kartu 2 | FRAME | — | 57×46 | fill `#e9edf0`, clip true; child `87:2546` |
| `87:2546` | Glyph ikon kartu 2 | VECTOR | — | 57×46 | fill `#0c6b53` |
| `87:2548` | Frame glyph kartu 3 | FRAME | — | — | fill `#e5f4f1`; 1 vector |
| `87:2466` | Tombol panah kartu 1 | FRAME | `(1176,293)` | 85×85 | clip true; `87:2515` → `87:2516` |
| `87:2527` | Tombol panah kartu 2 | FRAME | `(1176,436)` | 85×85 | clip true; 1 frame → 1 vector |
| `87:2540` | Tombol panah kartu 3 | FRAME | `(1176,583)` | 85×85 | clip true; 1 frame → 1 vector |

### 4.5 Node Internal (35 node)

- **4 FRAME**: `87:2508` (ikon heading), `87:2515` (dalam tombol panah kartu 1), dan dua frame dalam tombol panah kartu 2/3.
- **1 GROUP**: `87:2449` (isi lonceng).
- **30 VECTOR**: antara lain `87:2509` (heading), `87:2516` (panah kartu 1), `87:2546` (glyph kartu 2), `87:2450`/`87:2451` (lonceng), `87:2439` (ikon Laporan), 4 vector turunan dua instance user, serta vector di dalam frame logo, hamburger, 5 frame ikon menu lain, frame glyph kartu 3, dan dua tombol panah kartu 2/3.

**Rekap inventaris non-teks**: root 1 + child langsung non-teks 30 + internal 35 = **66 node**; ditambah 18 `TEXT` = **84 node**.

## 5. Tipografi dan Seluruh Teks (18 Node `TEXT`) (D)

### 5.1 Aturan global seluruh 18 teks

- **Font family**: **Poppins** pada seluruh teks; `fontName` tidak dikembalikan untuk `87:2457`.
- **Weight/style**: **14 SemiBold**, **3 Bold**, **1 mixed/tidak tersedia** (`87:2457`).
- **Font size**: 25 (1), 24 (4), 21 (7), 14 (3); **tidak dikembalikan (3)**: `87:2414`, `87:2444`, `87:2457`.
- **Line height**: `AUTO` untuk seluruh 18 teks.
- **Letter spacing**: `0%` untuk seluruh 18 teks.
- **Text auto resize**: `NONE` untuk 14 teks; `HEIGHT` untuk 4 teks (`87:2457`, `87:2464`, `87:2523`, `87:2536`).
- **Text truncation**: `DISABLED`; `maxLines: null` untuk seluruh 18 teks.
- **Alignment**: `textAlignHorizontal` dan `textAlignVertical` tidak dikembalikan untuk seluruh 18 teks.
- **Fill**: seluruh teks visible, opacity 1.
- **Bounding box** di bawah adalah text box/line box dari metadata, **bukan** batas glyph aktual.

### 5.2 Seluruh teks (koordinat absolut root)

| No | Node ID | Teks persis | Font / Weight | Size | Warna | Bounding box (x,y; W×H) | Catatan |
|---:|---|---|---|---:|---|---|---|
| 1 | `87:2412` | `TQA Darussalam` | Poppins SemiBold | 25 | `#ffffff` | (80,186); 246×52 | brand sidebar |
| 2 | `87:2414` | `Admin`<br>`wellyzahra@gmail.com` | Poppins SemiBold; ukuran mixed | tidak dikembalikan | `#ffffff` | (108,258); 218×79 | akun sidebar; lihat J.5 |
| 3 | `87:2419` | `Dashboard` | Poppins SemiBold | 21 | `#ffffff` | (108,346); 246×52 | menu |
| 4 | `87:2426` | `Kelola User` | Poppins SemiBold | 21 | `#ffffff` | (110,422); 246×52 | menu |
| 5 | `87:2427` | `Mata Pelajaran` | Poppins SemiBold | 21 | `#ffffff` | (112,491); 246×52 | menu |
| 6 | `87:2428` | `Kelola kelas` | Poppins SemiBold | 21 | `#ffffff` | (108,562); 246×52 | menu; lihat J.3 |
| 7 | `87:2429` | `Kelola Jadwal` | Poppins SemiBold | 21 | `#ffffff` | (108,638); 246×52 | menu |
| 8 | `87:2430` | `Laporan` | Poppins SemiBold | 21 | `#ffffff` | (108,704); 246×52 | menu aktif; lihat T-01 |
| 9 | `87:2431` | `Logout` | Poppins SemiBold | 21 | `#ffffff` | (110,773); 246×52 | menu; lihat J.3 |
| 10 | `87:2443` | `Kamis, 15 Oktober  2026` | Poppins SemiBold | 24 | `#182433` | (393,47); 297×38 | dua spasi sebelum `2026`; lihat J.1 |
| 11 | `87:2444` | `Admin`<br>`wellyzahra@gmail.com` | Poppins SemiBold; ukuran mixed | tidak dikembalikan | `#182433` | (1152,26); 218×79 | akun topbar; lihat J.5 |
| 12 | `87:2457` | `Kelola Laporan`<br>`Kelola Semua laporan TQA Darussalam` | mixed; family/ukuran tidak tersedia | tidak dikembalikan | `#182433` | (493,137); 487×78 | `HEIGHT`; lihat J.2 |
| 13 | `87:2464` | `ABSENSI SANTRI` | Poppins Bold | 24 | `#182433` | (555,298); 286×36 | `HEIGHT` |
| 14 | `87:2523` | `ABSENSI GURU` | Poppins Bold | 24 | `#182433` | (555,449); 286×36 | `HEIGHT` |
| 15 | `87:2536` | `NILAI` | Poppins Bold | 24 | `#182433` | (555,588); 286×36 | `HEIGHT` |
| 16 | `87:2511` | `Kelola dan Lihat Data Kehadiran Santri` | Poppins SemiBold | 14 | `#182433` | (555,336); 347×52 | |
| 17 | `87:2525` | `Kelola dan Lihat Data Kehadiran Guru` | Poppins SemiBold | 14 | `#182433` | (555,485); 347×52 | |
| 18 | `87:2538` | `Kelola dan Lihat Data Nilai ` | Poppins SemiBold | 14 | `#182433` | (555,626); 347×52 | trailing space; lihat J.4 |

### 5.3 Catatan tipografi dan copy (fakta metadata)

- Empat teks memakai `textAutoResize:HEIGHT`: `87:2457`, `87:2464`, `87:2523`, `87:2536`; 14 teks lain `NONE`.
- `87:2414` dan `87:2444` memakai dua gaya/ukuran campuran; ukuran per baris tidak tersedia.
- `87:2457` menggabungkan judul dan subjudul dalam satu node; family/ukuran per run tidak tersedia.
- Anomali copy:
  - `87:2443`: `Kamis, 15 Oktober  2026` — dua spasi sebelum `2026` (J.1).
  - `87:2538`: `Kelola dan Lihat Data Nilai ` — trailing space (J.4).
  - `87:2428`: `Kelola kelas` — huruf `k` kecil (J.3).
  - `87:2431`: `Logout` — berbahasa Inggris di antara label Indonesia (J.3).
  - `87:2457`: judul dan subjudul sama-sama memakai kata `Kelola`, kapitalisasi `Semua`/`laporan` tidak konsisten (J.2).
  - `87:2414` dan `87:2444`: identitas admin yang sama muncul dua kali (J.5).
- Karena seluruh `textAlign*` tidak dikembalikan, kecukupan ruang dan posisi glyph aktual belum dapat dipastikan tanpa render.

## 6. Warna dan Seluruh Properti Visual (E)

### 6.1 Fill dan palet warna

| Warna / tipe fill | Penggunaan utama |
|---|---|
| `#f9fafc` | background root |
| `#0c6b53` | sidebar `87:2408`, glyph/ikon hijau |
| `#2dd4c0` | highlight menu aktif `87:2418` |
| `#ffffff` **visible** | kartu, teks sidebar, ikon putih |
| `#ffffff` **hidden** | 20 hidden fill pada wrapper/instance ikon |
| `#182433` | teks konten/topbar |
| `#dce2e7` | border kartu dan divider `87:2452` |
| `#e5f4f1` | kotak ikon `87:2513`/`87:2519`/`87:2534`, frame glyph `87:2548` |
| `#e9edf0` | fill terlihat pada frame glyph `87:2545` |
| `#465362` | lonceng dan panah topbar |
| `IMAGE` | `87:2417` `image 6` |

Catatan:
- 20 hidden fill seluruhnya `#ffffff`; ini status properti fill, bukan node `visible:false`.
- Tidak ada node `visible:false`.
- Isi/hash `IMAGE` `87:2417` tidak tersedia.

### 6.2 Stroke, radius, shadow, dan effects

- **Border kartu**: 1 px `#dce2e7` pada `87:2462`, `87:2517`, `87:2532`.
- **Divider**: 2 px `#dce2e7` pada `87:2452`.
- **Lonceng/panah**: `#465362`.
- **Radius**:
  - `5` pada sidebar `87:2408` dan highlight `87:2418`.
  - `10` pada tiga kartu.
  - `20` pada tiga kotak ikon.
  - `0` pada root, frame, vector, dan divider.
- **Shadow**: hanya tiga kartu, `DROP_SHADOW`, radius `4`, warna `#61b55c80`, opacity `0.5`, offset `(0,4)`.
- **Effects lain**: tidak ada.
- **Opacity/blendMode/strokeAlign**: tidak dikembalikan.

### 6.3 Kontras terhitung dari HEX metadata

Kontras dihitung dari nilai HEX metadata, **bukan** hasil pengamatan render:

| Pasangan | Rasio | Konteks |
|---|---:|---|
| `#ffffff` / `#0c6b53` | **6.47:1** | teks/ikon putih di sidebar |
| `#ffffff` / `#2dd4c0` | **1.86:1** | teks `87:2430` dan ikon `87:2439` di highlight `87:2418` |
| `#182433` / `#ffffff` | **15.68:1** | teks konten di kartu putih |
| `#182433` / `#f9fafc` | **15.02:1** | teks utama di root |
| `#0c6b53` / `#e5f4f1` | **5.72:1** | ikon hijau di kotak mint |
| `#465362` / `#f9fafc` | **7.52:1** | lonceng/panah di root |
| `#dce2e7` / `#ffffff` | **1.31:1** | border kartu (dekoratif) |
| `#e9edf0` / `#e5f4f1` | **1.04:1** | frame glyph `87:2545` di kotak ikon `87:2519` |
| `#2dd4c0` / `#0c6b53` | **3.48:1** | highlight di sidebar |
| `#ffffff` / `#f9fafc` | **1.04:1** | pembanding area terang |
| `#2dd4c0` / `#f9fafc` | **1.78:1** | highlight di root |

Kontras putih pada highlight aktif **gagal** ambang 3:1 untuk teks besar/non-teks dan 4.5:1 untuk teks normal. Border kartu dan divider bersifat dekoratif; kartu juga dibantu shadow.

## 7. Posisi, Ukuran, Alignment, dan Overflow (F)

Semua koordinat adalah koordinat root `1440×1024`; bounding box teks adalah line box metadata, bukan batas glyph.

### 7.1 Anchor utama dan jarak

| Elemen | Bounds |
|---|---|
| Root | `0..1440 × 0..1024` |
| Sidebar `87:2408` | `-22..358 × -20..1090` |
| Divider `87:2452` | `358..1440 × 115..117` |
| Heading icon `87:2453` | `393..492 × 130..229` |
| Heading text `87:2457` | `493..980 × 137..215` |
| Kartu `87:2462`/`87:2517`/`87:2532` | `401..1308 × 269..688` |
| Tanggal `87:2443` | `393..690 × 47..85` |
| Lonceng `87:2448` | `1010..1050 × 38..78` |
| User topbar `87:2447` | `1084..1133 × 33..81` |
| Profil `87:2444` | `1152..1370 × 26..105` |
| Arrow frame `87:2445` | `1425..1448 × 48..94` |
| Arrow vector `87:2446` | `1443.373..1457.046 × 83.439..108.298` |
| Highlight `87:2418` | `-5..340 × 688..759` |

### 7.2 Sidebar dan topbar

- **Sidebar**:
  - Background `87:2408` keluar root kiri 22, atas 20, bawah 66.
  - Highlight `87:2418` keluar root kiri 5.
  - Teks aktif `87:2430` `108..354 × 704..756` melewati kanan highlight (`340`) **14 px**; secara vertikal masih di dalam highlight.
  - Tujuh teks menu memakai x berbeda: Dashboard `108`, Kelola User `110`, Mata Pelajaran `112`, Kelola kelas `108`, Kelola Jadwal `108`, Laporan `108`, Logout `110`.
  - y menu: `346`, `422`, `491`, `562`, `638`, `704`, `773`; langkah vertikal `76`, `69`, `71`, `76`, `66`, `69`.
  - Pusat kotak ikon menu: `57`, `60`, `59.5`, `60`, `61`, `65.5`, `61.5` (rentang **8.5 px**); lebar kotak 29–46 px.
  - Logo: image `87:2417` `120..218 × 105..168`; frame `87:2410` `134..203 × 111..180`; overlap **69×57 px**; image berada di atas frame dalam urutan layer.
- **Topbar**:
  - Pusat y: tanggal `66`, lonceng `58`, user `57`, profil `65.5`, panah `71` → rentang **14 px**.
  - Frame panah `87:2445` keluar root kanan **8 px**.
  - Vector `87:2446` keluar frame kanan **9.046 px**, bawah **14.298 px**; keluar root kanan **17.046 px**; seluruh bbox berada di kanan `x=1440`.
  - Divider `87:2452` mulai di tepi sidebar dan berakhir di tepi kanan root.

### 7.3 Heading

- Frame ikon `87:2453` `393..492 × 130..229`, `clipsContent:true`.
- Child `87:2508` → vector `87:2509`; tidak ada overflow yang dilaporkan.
- Teks `87:2457` mulai `x=493`, jarak **1 px** dari frame ikon; berakhir `x=980`.
- Lingkaran terlihat pada heading mulai `x=401.25`, hampir sama dengan tepi kartu `x=401`.

### 7.4 Kartu

| Kartu | Rect | Top | Judul | Offset judul | Deskripsi | Offset desc | Gap judul–desc | Sisa bawah |
|---|---|---:|---|---:|---|---:|---:|---:|
| 1 | `87:2462` | 269 | `87:2464` `298..334` | +29 | `87:2511` `336..388` | +67 | 2 | 10 |
| 2 | `87:2517` | 414 | `87:2523` `449..485` | +35 | `87:2525` `485..537` | +71 | **0** | 6 |
| 3 | `87:2532` | 559 | `87:2536` `588..624` | +29 | `87:2538` `626..678` | +67 | 2 | 10 |

- Kotak ikon: `87:2513` `(435,290)`; `87:2519` `(436,439)`; `87:2534` `(436,584)` — semuanya 87×79, r20.
- Pusat kotak ikon kartu 1 **−4 px** dari pusat kartu; kartu 2/3 tepat.
- Tombol panah: `87:2466` `(1176,293)`, `87:2527` `(1176,436)`, `87:2540` `(1176,583)` — semuanya 85×85.
- Pusat tombol panah kartu 1 dan 3 **+2 px** dari pusat kartu; kartu 2 tepat.
- Teks kartu rata kiri di `x=555`; judul 286×36, deskripsi 347×52.
- Margin kartu: kiri **43 px** dari sidebar, kanan **132 px**, bawah **336 px** sampai root.

### 7.5 Overlap, overflow, dan clipping

| Node | Fakta geometri |
|---|---|
| `87:2408` | keluar root 22 px kiri, 20 px atas, 66 px bawah; root clip `true` |
| `87:2418` | keluar root 5 px kiri; ter-clip root |
| `87:2430` | melewati kanan highlight **14 px** |
| `87:2445` | keluar root **8 px** kanan; frame clip `true` |
| `87:2446` | keluar frame **9.046 px** kanan dan **14.298 px** bawah; keluar root **17.046 px** kanan |
| `87:2417` + `87:2410` | overlap **69×57 px**; image di atas frame |
| `87:2523` + `87:2525` | bbox judul dan deskripsi kartu 2 bertemu tepat di `y=485`; gap **0 px** |
| Teks kartu vs kartu | seluruh teks masih di dalam kartu; tidak ada overflow bbox |

Overlap/overflow di atas adalah **geometri bounding box dan clipping metadata**, bukan bukti glyph atau aset sudah tampak bertabrakan/terpotong. Verifikasi render tetap diperlukan.

### 7.6 Alignment yang relatif baik

- Tanggal dan frame heading sama-sama mulai `x=393`.
- Lingkaran terlihat pada heading mulai `x=401.25`, hampir sama dengan tepi kartu `x=401`.
- Divider rata dengan tepi sidebar dan tepi kanan root.
- Ketiga kartu memakai lebar, tinggi, dan jarak vertikal yang sama.
- Teks kartu memakai `x=555` yang konsisten.

## 8. Temuan Terkonfirmasi dari Metadata (10 Temuan) (G)

Seluruh overlap/overflow di bawah adalah **geometri bounding box dari metadata**, bukan bukti glyph bertabrakan atau tampilan terpotong. Verifikasi render diperlukan sebelum menyatakan dampak visual. Total temuan metadata **Desktop - 14 = 10** (`T-01`–`T-10`); setiap temuan memiliki padanan potensi visual `V-01`–`V-10` di §9.1.

| ID | Prioritas | Temuan terkonfirmasi | Bukti Node ID dan angka | Dampak / alasan prioritas |
|---|---|---|---|---|
| **T-01** | **P1** | Teks dan ikon menu aktif `Laporan` memakai putih di atas highlight teal. | `87:2418` fill `#2dd4c0`, bbox `-5..340 × 688..759`; `87:2430` fill `#ffffff`, bbox `108..354 × 704..756`; ikon `87:2439` putih di dalam `87:2438`. Kontras putih/`#2dd4c0` = **1.86:1**; highlight/sidebar = **3.48:1**. | Teks dan ikon aktif berpotensi sulit dibaca; gagal ambang kontras 3:1/4.5:1. |
| **T-02** | **P1** | Arrow topbar keluar dari frame dan root, sehingga ter-clip. | Frame `87:2445` `1425..1448 × 48..94`, `clipsContent:true`; vector `87:2446` lokal `18.373..32.046 × 35.439..60.298`, absolut `1443.373..1457.046 × 83.439..108.298`. Keluar frame **9.046 px** kanan dan **14.298 px** bawah; keluar root **17.046 px** kanan. Seluruh bbox vector berada di kanan `x=1440`. | Arrow berpotensi tidak terlihat sama sekali; kontrol navigasi hilang secara visual. |
| **T-03** | **P2** | Ritme vertikal teks kartu 2 berbeda dari kartu 1 dan 3. | Kartu `87:2517`; judul `87:2523` `y=449..485` (top +35), deskripsi `87:2525` `y=485..537` (top +71); gap judul–deskripsi **0 px**; bottom desc 6 px. Kartu `87:2462`/`87:2532`: top judul +29, top desc +67, gap **2 px**, bottom desc 10 px. | Kartu 2 terlihat lebih rendah dan lebih rapat; ritme tiga kartu tidak konsisten. |
| **T-04** | **P3** | Kotak ikon dan tombol panah kartu tidak konsisten posisinya. | Kotak ikon kartu 1 `87:2513` `x=435`, `y=290` (relatif +34/+21); kartu 2 `87:2519` dan kartu 3 `87:2534` `x=436`, relatif +35/+25. Pusat kotak ikon kartu 1 **−4 px** dari pusat kartu; kartu 2/3 tepat. Pusat tombol panah: kartu 1 `87:2466` **+2 px**, kartu 2 `87:2527` **0**, kartu 3 `87:2540` **+2 px** dari pusat kartu. | Ikon dan tombol panah tampak tidak sejajar antarkartu; perbedaan kecil tetapi berulang. |
| **T-05** | **P3** | Label dan ikon menu sidebar tidak membentuk satu kolom/ritme yang seragam. | Label `87:2419`/`87:2426`/`87:2427`/`87:2428`/`87:2429`/`87:2430`/`87:2431` memakai `x=108/110/112` (selisih **4 px**); jarak vertikal **76/69/71/76/66/69 px**. Pusat kotak ikon `57`, `60`, `59.5`, `60`, `61`, `65.5`, `61.5` (rentang **8.5 px**; ikon Laporan `87:2438`); lebar kotak 29–46 px. | Label dan ikon bergeser sedikit; menu terlihat kurang rapi. |
| **T-06** | **P3** | Frame glyph kartu 2 memiliki fill terlihat yang berbeda dari kartu lain. | `87:2545` 57×46, fill `#e9edf0`, `clipsContent:true`; child `87:2546` 57×46 `#0c6b53`. Pembanding: `87:2548` fill `#e5f4f1`; kotak ikon `87:2519` juga `#e5f4f1`. Kontras `#e9edf0`/`#e5f4f1` = **1.04:1**. | Berpotensi muncul panel persegi pucat di belakang glyph ikon kartu 2; sangat halus dan perlu render. |
| **T-07** | **P3** | 20 hidden fill `#ffffff` pada wrapper/instance ikon. | **20 node** memiliki fill `#ffffff` dengan `visible:false`; antara lain `87:2409`, `87:2410`, `87:2438`, `87:2445`, `87:2447`, `87:2448`, `87:2453`, `87:2466`, `87:2527`, `87:2540`, `87:2545`, `87:2548`. Tidak ada node `visible:false`. Fill tersembunyi tidak dirender pada metadata. | Berpotensi menjadi kotak putih saat render/ekspor; kebersihan metadata perlu diverifikasi. |
| **T-08** | **P3** | Sebaran vertikal topbar tidak seragam. | Pusat y: tanggal `87:2443` **66**; lonceng `87:2448` **58**; user `87:2447` **57**; profil `87:2444` **65.5**; panah `87:2445` **71**. Rentang **14 px**. | Topbar tampak tidak sejajar secara vertikal; kontrol kanan lebih rendah. |
| **T-09** | **P3** | Sidebar dan highlight keluar dari root. | Background `87:2408` `-22..358 × -20..1090` → keluar kiri **22 px**, atas **20 px**, bawah **66 px**. Highlight `87:2418` `-5..340 × 688..759` → keluar kiri **5 px**. Root `clipsContent:true`. | Tepi sidebar/highlight ter-clip; apakah bleed disengaja belum dapat dipastikan. |
| **T-10** | **P3** | Image logo dan frame ikon logo overlap. | `87:2417` `(120,105)` 98×63 fill `IMAGE`; `87:2410` `(134,111)` 69×69 frame. Overlap **69×57 px**; image berada setelah frame dalam urutan layer. | Berpotensi logo tampak ganda/bergeser; isi image belum dapat dipastikan. |

## 9. Potensi Masalah Visual dan Konfirmasi Konten (H, J)

### 9.1 Potensi Masalah Visual yang Belum Diverifikasi (10 Potensi) (H)

> Seluruh butir di bawah ini adalah potensi berdasarkan metadata/geometri bounding box, **bukan** hasil inspeksi render visual. Bounding box teks adalah line box, bukan batas glyph; overflow geometri tidak otomatis membuktikan teks/glyph terpotong atau bertabrakan.

| ID | Padanan | Prioritas | Potensi masalah visual | Bukti/rujukan | Belum terverifikasi karena |
|---|---|---|---|---|---|
| **V-01** | T-01 | **P1** | Label dan ikon `Laporan` pada highlight teal tampak pudar/tidak terbaca. | `87:2430` putih di `87:2418` `#2dd4c0` = 1.86:1; ikon `87:2439` putih. | Posisi glyph dan render aktual belum diperiksa. |
| **V-02** | T-02 | **P1** | Arrow topbar tidak muncul karena seluruh bbox-nya berada di luar root; kontrol panah tampak hilang. | `87:2446` absolut `1443.373..1457.046`; root kanan `1440`; frame clip true. | Render clipping/piksel belum diperiksa. |
| **V-03** | T-03 | **P2** | Kartu 2 tampak lebih turun dan judul–deskripsi lebih rapat dibanding kartu 1/3. | `87:2523`/`87:2525` gap 0, top +35/+71; kartu lain gap 2, top +29/+67. | Persepsi optis dan posisi glyph aktual perlu render. |
| **V-04** | T-04 | **P3** | Kotak ikon kartu 1 dan tombol panah kartu 1/3 tampak sedikit tidak sepusat. | `87:2513` −4 px; `87:2466`/`87:2540` +2 px. | Selisih kecil; render diperlukan untuk menilai apakah terlihat. |
| **V-05** | T-05 | **P3** | Label menu bergeser 2–4 px dan jarak antarmenu tidak seragam; pusat ikon bergeser hingga 8.5 px. | x `108/110/112`; pitch `76/69/71/76/66/69`; pusat ikon `57..65.5`. | Kesejajaran optis dan glyph aktual belum diperiksa. |
| **V-06** | T-06 | **P3** | Panel `#e9edf0` di belakang ikon kartu 2 dapat terlihat sebagai kotak pucat di atas mint. | `87:2545` `#e9edf0` vs `87:2519` `#e5f4f1`; kontras 1.04:1. | Selisih warna sangat halus; render diperlukan. |
| **V-07** | T-07 | **P3** | 20 hidden fill putih berpotensi menjadi kotak putih saat render/ekspor. | 20 node fill `#ffffff` `visible:false`. | Perilaku renderer terhadap fill `visible:false` belum diuji. |
| **V-08** | T-08 | **P3** | Item topbar tampak tidak sejajar vertikal; panah paling rendah. | Pusat y `57..71`, rentang 14 px. | Persepsi optis dan render aktual belum diperiksa. |
| **V-09** | T-09 | **P3** | Tepi kiri sidebar dan highlight terpotong oleh root. | `87:2408` keluar 22/20/66; `87:2418` keluar 5; root clip true. | Render clipping aktual belum dilihat; bleed mungkin disengaja. |
| **V-10** | T-10 | **P3** | Logo dapat tampak ganda/bergeser karena image dan frame ikon overlap. | `87:2417` overlap `87:2410` 69×57; image di atas frame. | Isi `image 6` dan komposisi logo aktual belum dapat dipastikan. |

### 9.2 Perlu Konfirmasi Konten (7 Butir) (J)

1. **Tanggal topbar** — `87:2443` berisi `Kamis, 15 Oktober  2026` dengan **dua spasi** sebelum `2026`. Kalender 2026: 15 Oktober 2026 memang **Kamis**, jadi nama hari cocok. Konfirmasi apakah spasi ganda disengaja dan apakah tanggal harus statis atau mengikuti tanggal aktual (saat ini 20 Desember 2026).
2. **Copy heading** — `87:2457` berisi `Kelola Laporan` / `Kelola Semua laporan TQA Darussalam`: mengulang kata `Kelola` dan memakai kapitalisasi campuran (`Semua` kapital, `laporan` lowercase). Konfirmasi kalimat yang dimaksud.
3. **Label sidebar** — `87:2428` memakai `Kelola kelas` (huruf `k` kecil), sedangkan label lain memakai Title Case; `87:2431` memakai `Logout` berbahasa Inggris di antara label Indonesia. Konfirmasi apakah akan diseragamkan menjadi `Kelola Kelas` dan/atau `Keluar`.
4. **Spasi akhir** — `87:2538` berisi `Kelola dan Lihat Data Nilai ` dengan **trailing space**. Konfirmasi agar di-trim.
5. **Identitas admin duplikat** — `Admin` / `wellyzahra@gmail.com` muncul dua kali: sidebar `87:2414` dan topbar `87:2444`. Konfirmasi apakah duplikasi ini memang diinginkan.
6. **Aset logo** — `87:2417` (`image 6`) dan frame logo `87:2410` overlap **69×57 px**. Konfirmasi apakah keduanya memang bagian dari satu logo atau salah satunya sisa aset.
7. **Ruang kosong** — margin kanan kartu **132 px** dan ruang bawah **336 px**. Konfirmasi apakah ada konten/footer yang belum dimasukkan atau komposisi ini memang disengaja.

## 10. Keterbatasan Pemeriksaan dan Informasi yang Tidak Diperoleh (I)

### 10.1 Kendala pembacaan FigCraft

- **0 node unik gagal diperoleh**: seluruh **84 node** berhasil dibaca dan dihitung.
- Root `87:2407` dengan `detail:"full"` otomatis terdegradasi karena memiliki **48 child langsung**; data internal dilengkapi dengan pembacaan node individual.
- Satu pemanggilan `text_scan` gagal dengan `POST_MESSAGE_FAILED: in postMessage: Cannot unwrap symbol`; data tidak diambil dari pemanggilan tersebut dan tidak memengaruhi pembacaan node.
- Pemanggilan `nodes` dengan array `nodeIds` gagal `Cannot read properties of undefined (reading 'includes')`; pembacaan satu node per panggilan berhasil.
- Tidak ada screenshot, PNG, SVG render, atau pemeriksaan piksel yang dilakukan.

### 10.2 Informasi/atribut yang tidak tersedia

1. **Screenshot/render visual**: tampilan aktual, anti-aliasing, clipping piksel, posisi glyph, ketebalan shadow, dan hasil blend opacity belum diperiksa.
2. **Text alignment dan glyph**: `textAlignHorizontal`/`textAlignVertical` tidak dikembalikan untuk seluruh **18 TEXT**; batas glyph, font metrics, actual text width, dan line-break aktual tidak tersedia.
3. **Metadata font tidak lengkap**: `87:2414` dan `87:2444` tanpa `fontSize`; `87:2457` tanpa `fontName`/`fontSize` (mixed run).
4. **Prototype/interaksi**: `reactions`, tujuan navigasi, link, keyboard focus, state hover/focus/disabled/loading/error, dan perilaku tombol panah tidak dikembalikan.
5. **Auto Layout dan constraints**: `layoutMode`, padding, `itemSpacing`, alignment sumbu, dan responsive constraints/breakpoints tidak dikembalikan untuk node mana pun.
6. **Komponen**: `componentId`/`mainComponent`, nama komponen sumber, overrides, dan properti instance untuk `87:2409`/`87:2447` tidak dikembalikan.
7. **Design token/style**: tidak ada `boundVariables` atau referensi style yang dikembalikan; kepatuhan design system tidak dapat diverifikasi menyeluruh.
8. **Isi aset gambar**: konten/piksel `87:2417` (`image 6`, fill `IMAGE`) tidak dapat dibaca; bentuk logo sebenarnya tidak diketahui.
9. **Batas visual fill tersembunyi**: status 20 hidden fill `#ffffff` diketahui dari metadata, tetapi apakah benar-benar tidak tampil di semua renderer/ekspor belum diuji.
10. **Opacity/blendMode/strokeAlign**: tidak dikembalikan; dampak visual opacity dan blend tidak dapat dihitung.
11. **Makna data dan status desain**: apakah tiga kartu merupakan data final, apakah spasi ganda/trailing space disengaja, dan apakah susunan/hierarki saat ini masih draft atau final tidak dapat dipastikan.
12. **Halaman/frame lain**: hanya `Desktop - 14` (`87:2407`) yang diaudit; relasi ke frame lain pada `Page 1` maupun page `Wireframe Hitam-Putih` tidak diverifikasi.

---

## 11. Rekap, Matriks Prioritas, Rekomendasi, dan Kesimpulan

### 11.1 Rekap jumlah temuan

- **Node unik**: **84 node** (1 root + 48 child langsung + 35 internal); **18 node `TEXT`**; **0 node gagal dibaca**.
- **Temuan terkonfirmasi dari metadata**: **10** (`T-01`–`T-10`; P1 = 2, P2 = 1, P3 = 7).
- **Potensi masalah visual belum diverifikasi**: **10** (`V-01`–`V-10`; P1 = 2, P2 = 1, P3 = 7).
- **Total temuan + potensi visual**: **20**.
- **Perlu konfirmasi konten**: **7 butir** (lihat §9.2, tidak termasuk 10 potensi visual).
- **Total butir audit**: **27** (10 temuan metadata + 10 potensi visual + 7 konfirmasi konten).

### 11.2 Matriks prioritas

| Prioritas | Temuan terkonfirmasi | Potensi visual | Total | Fokus |
|---|---:|---:|---:|---|
| **P0** | 0 | 0 | 0 | Tidak ada temuan metadata yang terbukti kritis/blocking. |
| **P1** | 2 (`T-01`, `T-02`) | 2 (`V-01`, `V-02`) | 4 | Kontras menu aktif dan clipping panah topbar. |
| **P2** | 1 (`T-03`) | 1 (`V-03`) | 2 | Ritme vertikal kartu 2. |
| **P3** | 7 (`T-04`–`T-10`) | 7 (`V-04`–`V-10`) | 14 | Penyelarasan ikon/tombol, menu sidebar, fill glyph, hidden fill, topbar, overflow sidebar, dan logo. |
| **Total** | **10** | **10** | **20** | |

### 11.3 Urutan rekomendasi verifikasi/perbaikan

1. **Render visual lebih dulu (P1)** — ambil screenshot/ekspor `Desktop - 14` untuk memeriksa keterbacaan menu aktif (`T-01`, `V-01`) dan keberadaan panah topbar (`T-02`, `V-02`).
2. **Perbaiki kontras menu aktif (P1)** — ganti warna teks/ikon `87:2430`/`87:2439` atau warna highlight `87:2418` agar mencapai ambang kontras yang layak.
3. **Perbaiki geometri panah topbar (P1)** — pindahkan frame `87:2445`/vector `87:2446` ke dalam root dan frame induk, lalu verifikasi clipping.
4. **Rapikan kartu (P2/P3)** — samakan offset judul/deskripsi kartu 2 (`T-03`), pusat kotak ikon (`T-04`), dan fill glyph `87:2545` (`T-06`).
5. **Rapikan sidebar (P3)** — seragamkan x label, pitch vertikal, dan pusat ikon (`T-05`); verifikasi bleed sidebar/highlight (`T-09`) dan overlap logo (`T-10`).
6. **Cek topbar dan hidden fill (P3)** — sejajarkan pusat vertikal topbar (`T-08`); uji perilaku 20 hidden fill `#ffffff` pada renderer target (`T-07`).
7. **Konfirmasi konten (7 butir)** — selesaikan pertanyaan §9.2 sebelum desain dijadikan acuan final implementasi.

### 11.4 Kesimpulan status audit

- **Audit metadata: lengkap** — seluruh **84 node** (1 root + 48 child langsung + 35 internal) berhasil dibaca; identitas frame, fungsi halaman, hierarki, **18 teks**, warna, properti visual, geometri, dan kontras terhitung telah didokumentasikan. Total temuan metadata **10** (`T-01`–`T-10`).
- **Audit visual: belum lengkap** — belum ada pemeriksaan screenshot/render, sehingga **10 potensi visual** (`V-01`–`V-10`) serta dampak tampilan dari temuan `T-*` tetap berstatus potensi. Diperlukan verifikasi visual, terutama kelompok P1, sebelum desain dijadikan acuan final penyelarasan website.
- **Konten**: terdapat **7 butir** yang perlu konfirmasi konten (§9.2).
- **Read-only**: tidak ada perubahan pada desain Figma, source code aplikasi, database, maupun commit Git. Dokumentasi audit disimpan di `docs/audit-figma/desktop-14.md`.

