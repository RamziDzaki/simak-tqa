# Audit Desain Figma — Halaman Kelola Laporan / Hub Modul Laporan dengan Dialog Konfirmasi Logout (`Desktop - 15`)

> Audit dilakukan **read-only** menggunakan FigCraft pada channel **`design-1`**.
> File: **TQA Darussalam (Copy)** · Page: **Page 1** · Frame: **Desktop - 15** (`87:2551`) · Tanggal audit: 2026-12-20.
> Tidak ada perubahan pada desain Figma, source code aplikasi, database, maupun Git.
> Pembacaan dilakukan menggunakan `ping`, `get_mode`, `get_channel`, dan `nodes(method: "get")` per node; laporan disusun dari metadata FigCraft. Screenshot/render visual belum diperiksa.
> Pemetaan bagian laporan: **A** = §1–2, **B** = §3, **C** = §4–5, **D** = §5, **E** = §6, **F** = §7, **G** = §8, **H** = §9.1, **I** = §10, **J** = §9.2.

## 0. Langkah 0 — Rekonsiliasi Daftar Frame Page 1

Koneksi FigCraft channel **`design-1`** aktif (`connected: true`, latensi **13 ms**). Dokumen **TQA Darussalam (Copy)**, `Page 1` memiliki **32 frame top-level** bernama `Desktop - *`; seluruhnya berukuran **1440 × 1024**.

| No | Nama Frame | Node ID | Ukuran | Status sebelum audit Desktop - 15 |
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
| 13 | Desktop - 15 | `87:2551` | 1440×1024 | Belum diaudit (diaudit di dokumen ini) |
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
- Sudah diaudit sebelum dokumen ini: **12** (Desktop - 1–7, 9, 10, 11, 13, 14).
- Belum diaudit sebelum dokumen ini: **20** (Desktop - 15–19, 21–25, 27–36).
- **Desktop - 8: tidak ditemukan.**
- **Desktop - 12: tidak ditemukan.**
- Nomor lain yang juga tidak ditemukan di Page 1: **Desktop - 20** dan **Desktop - 26**.
- Setelah audit Desktop - 15: progres **13 dari 32 frame**; frame berikutnya sesuai urutan Page 1 adalah **Desktop - 16 (`88:2801`)**.

## 1. Identitas Frame dan Status Koneksi FigCraft (A)

| Pemeriksaan | Hasil |
|---|---|
| Channel | `design-1` (`connected: true`) |
| Koneksi | Ping FigCraft `connected: true`, latensi **13 ms**; ping lanjutan setelah timeout sementara **9 ms** |
| Dokumen | `TQA Darussalam (Copy)` |
| Page | `Page 1` |
| Node root | `87:2551`, nama `Desktop - 15`, tipe `FRAME` |
| Posisi root di page | `(16088, 203)` |
| Ukuran root | `1440 × 1024 px` |
| Fill root | `#f9fafc`, visible, opacity 1 |
| Corner radius root | `0` |
| `clipsContent` root | `true` |
| Effects root | Tidak ada |
| `visible: false` | **0 node** |
| Hidden fill | **22 node** (`#ffffff`, `visible:false`) pada 20 FRAME non-root + 2 INSTANCE |
| Jumlah child langsung | **55 node** |
| Total node unik | **91 node** = 1 root + 55 child langsung + 35 node internal |
| Kedalaman maksimum | Level 3 di bawah root |
| Distribusi kedalaman | depth 0 = 1; depth 1 = 55; depth 2 = 29; depth 3 = 6 |
| Node gagal diperoleh | **0 node unik** — seluruh 91 node berhasil dibaca; 4 pembacaan vector instance sempat timeout lalu dipulihkan via parent |

Distribusi tipe seluruh 91 node:

| Tipe | Total | Root | Langsung root | Internal |
|---|---:|---:|---:|---:|
| `FRAME` | 21 | 1 | 16 | 4 |
| `RECTANGLE` | 13 | 0 | 13 | 0 |
| `INSTANCE` | 2 | 0 | 2 | 0 |
| `VECTOR` | 33 | 0 | 3 | 30 |
| `TEXT` | 21 | 0 | 21 | 0 |
| `GROUP` | 1 | 0 | 0 | 1 |
| **Total** | **91** | **1** | **55** | **35** |

- **0 node** `visible:false`; seluruh node visible true.
- **22 hidden fill** `#ffffff` (`visible:false` pada fill): 20 FRAME non-root + 2 INSTANCE.
- Tidak ada `layoutMode`, padding Auto Layout, `itemSpacing`, `constraints`, `reactions`, `boundVariables`, atau referensi style yang dikembalikan untuk node mana pun.

## 2. Fungsi dan Isi Halaman (A)

Berdasarkan metadata yang ditemukan, `Desktop - 15` adalah halaman admin **Kelola Laporan** yang berfungsi sebagai **hub modul Laporan**, dengan **dialog konfirmasi logout dalam keadaan tampil** di atas seluruh halaman. Halaman menampilkan sidebar navigasi, topbar, heading, tiga kartu pintasan, serta overlay gelap + blur dan modal konfirmasi logout.

- **Judul halaman**: `Kelola Laporan` dengan subjudul `Kelola Semua laporan TQA Darussalam` (`87:2600`, mixed run).
- **Peran pengguna**: admin — akun `Admin` / `wellyzahra@gmail.com` muncul di sidebar (`87:2557`) dan topbar (`87:2587`).
- **Sidebar**:
  - Background `87:2552` hijau `#0c6b53`; instance ikon user `87:2553`; frame logo `87:2554` (+ vector `87:2555`); image `87:2560` (`image 6`); brand `TQA Darussalam` (`87:2556`); akun admin `87:2557`; hamburger `87:2558` (+ `87:2559`).
  - Highlight `87:2782` `#2dd4c0` berada di belakang menu **Logout** (`87:2574`). Menu lain: Dashboard `87:2562`, Kelola User `87:2569`, Mata Pelajaran `87:2570`, Kelola kelas `87:2571`, Kelola Jadwal `87:2572`, Laporan `87:2573`; ikon menu `87:2563` (+4 vector), `87:2568` (vector langsung), `87:2575`→`87:2576`, `87:2577`→`87:2578`, `87:2579`→`87:2580`, `87:2581`→`87:2582`, `87:2583`→`87:2584`/`87:2585`.
- **Topbar**: tanggal `Kamis, 15 Oktober  2026` (`87:2586`, dua spasi sebelum `2026`), lonceng `87:2591`→group `87:2592`→vector `87:2593`/`87:2594`, instance user `87:2590`, akun admin `87:2587`, frame panah `87:2588`→vector `87:2589`, dan garis pemisah `87:2595`.
- **Heading**: frame ikon `87:2596` (anak `87:2597`; frame `87:2598`→vector `87:2599`) dan teks `87:2600`.
- **Kartu pintasan**:
  - `ABSENSI SANTRI` (`87:2604`) — `Kelola dan Lihat Data Kehadiran Santri` (`87:2619`); background `87:2601`; kotak ikon `87:2622`; glyph `87:2625`; tombol panah `87:2607`.
  - `ABSENSI GURU` (`87:2605`) — `Kelola dan Lihat Data Kehadiran Guru` (`87:2620`); background `87:2602`; kotak ikon `87:2623`; frame glyph `87:2626`→`87:2627`; tombol panah `87:2611`.
  - `NILAI` (`87:2606`) — `Kelola dan Lihat Data Nilai ` (`87:2621`, trailing space); background `87:2603`; kotak ikon `87:2624`; frame glyph `87:2628`→`87:2629`/`87:2630`; tombol panah `87:2615`.
- **Modal konfirmasi logout** (elemen root paling akhir dalam urutan layer, di atas konten halaman):
  - Overlay `87:2778` (`VECTOR`) ukuran `1516×1055` di `(-34,-20)`, fill `#000000` dengan fill opacity `0.4`, effect `BACKGROUND_BLUR` radius `10`.
  - Panel `87:2786` `(633,323)` `502×232`, fill `#ffffff`, stroke `5 px #0c6b53`, radius `25`, drop shadow.
  - Judul `87:2788` `Apakah Anda Yakin ingin Keluar ?`.
  - Tombol `Tidak` `87:2790` `(744,443)` `111×62` fill `#facc16` radius `10`, label `87:2792`.
  - Tombol `Ya` `87:2794` `(902,443)` `111×62` fill `#1d4ed7` radius `10`, label `87:2796` putih.
- Tidak ditemukan tabel, filter, form, pagination, dropdown terbuka, empty state, atau footer; satu-satunya overlay/modal adalah konfirmasi logout di atas.

## 3. Struktur Layout dan Hierarki Node (B)

### 3.1 Fakta struktur

- Root `87:2551` memiliki **55 child langsung**: 22 node sidebar, 5 topbar, 1 divider, 2 heading, 18 kartu, dan 7 modal.
- **Struktur datar**: seluruh **21 node `TEXT`** adalah child langsung root, bukan child kartu/modal. Tidak ada wrapper/group per kartu, sidebar, atau modal.
- **4 FRAME internal**: `87:2598` (ikon heading), `87:2609` (tombol panah kartu 1), serta `87:2613`/`87:2617` (tombol panah kartu 2/3).
- **1 GROUP internal**: `87:2592` (isi lonceng topbar) dengan dua vector `87:2593`/`87:2594`.
- **2 INSTANCE**: `87:2553` (ikon user sidebar, `61×55`, putih, hidden fill) dan `87:2590` (ikon user topbar, `49×48`, hijau `#0c6b53`, hidden fill).
- **3 VECTOR langsung root**: `87:2568` (ikon Kelola User berupa raw vector), `87:2625` (glyph kartu 1), `87:2778` (overlay modal); **30 VECTOR internal** lainnya.
- **22 hidden fill** `#ffffff` pada seluruh 20 FRAME non-root dan 2 INSTANCE.
- **Rantai terdalam (depth 3)**:
  - `87:2553` → `I87:2553;14:14` / `I87:2553;14:15`
  - `87:2590` → `I87:2590;14:14` / `I87:2590;14:15`
  - `87:2591` → `87:2592` → `87:2593` / `87:2594`
  - `87:2596` → `87:2598` → `87:2599`
  - `87:2607` → `87:2609` → `87:2610`
  - `87:2611` → `87:2613` → `87:2614`
  - `87:2615` → `87:2617` → `87:2618`
- Tidak ada Auto Layout, constraints, reactions, atau boundVariables yang dikembalikan.

### 3.2 Pengelompokan konseptual child langsung root (55)

| Kelompok | Jumlah child langsung |
|---|---:|
| Sidebar (latar, instance user, logo frame, image, brand, akun, hamburger, highlight, 7 teks menu, 7 ikon menu) | 22 |
| Topbar (tanggal, akun, panah frame, user instance, lonceng frame) | 5 |
| Divider | 1 |
| Heading (frame ikon + teks) | 2 |
| Kartu (3 background, 3 judul, 3 deskripsi, 3 kotak ikon, 3 glyph, 3 tombol panah) | 18 |
| Modal logout (overlay, panel, 2 tombol, 3 teks) | 7 |
| **Total** | **55** |

### 3.3 Pohon hierarki ringkas

```text
Desktop - 15 (87:2551, FRAME 1440×1024, clipsContent:true, 55 child langsung)
├─ Sidebar (22 child): 87:2552 bg; 87:2553 INSTANCE user (+2 vector);
│  87:2554 FRAME logo (+87:2555 vector); 87:2560 image 6; 87:2556 brand;
│  87:2557 akun; 87:2558 FRAME hamburger (+87:2559 vector); 87:2782 highlight;
│  7 teks menu; 7 ikon menu (6 FRAME + 87:2568 raw vector)
├─ Topbar (5 child): 87:2586 tanggal; 87:2587 akun;
│  87:2588 FRAME panah (+87:2589 vector); 87:2590 INSTANCE user (+2 vector);
│  87:2591 FRAME lonceng (87:2592 GROUP → 87:2593/87:2594)
├─ Divider (1): 87:2595
├─ Heading (2): 87:2596 FRAME (87:2597 vector; 87:2598 FRAME → 87:2599 vector); 87:2600 teks
├─ Kartu (18): 3 rect; 3 judul; 3 deskripsi; 3 kotak ikon; 3 glyph; 3 tombol panah
└─ Modal logout (7): 87:2778 overlay; 87:2786 panel; 87:2790/87:2794 tombol;
   87:2788/87:2792/87:2796 teks
```

## 4. Inventaris Komponen Non-Teks (70 Node) (C)

> Seluruh **21 node `TEXT`** dirinci pada §5. Bagian ini memuat **70 node non-teks** = root 1 + 34 child langsung non-teks + 35 internal. Koordinat ditulis dalam koordinat root untuk child langsung root; koordinat lokal untuk node di dalam FRAME/INSTANCE/GROUP internal.

### 4.1 Child Langsung Root Non-Teks (34 node)

| Kelompok | Jumlah | Node ID | Properti / peran |
|---|---:|---|---|
| Background sidebar | 1 | `87:2552` | RECTANGLE `(-22,-20)` 380×1110, fill `#0c6b53`, r5; keluar root 22/20/66 |
| Instance ikon user sidebar | 1 | `87:2553` | INSTANCE `qlementine-icons:user-16` `(27,211)` 61×55, hidden fill `#ffffff`; 2 vector internal |
| Frame logo | 1 | `87:2554` | FRAME `(24,111)` 69×69, hidden fill `#ffffff`; child `87:2555` |
| Image logo | 1 | `87:2560` | RECTANGLE `(10,105)` 98×63, fill `IMAGE` (`image 6`); isi tidak tersedia; overlap frame logo 69×57 |
| Hamburger | 1 | `87:2558` | FRAME `(20,26)` 54×54, hidden fill `#ffffff`; child `87:2559` |
| Highlight menu aktif | 1 | `87:2782` | RECTANGLE `(-9,756)` 345×71, fill `#2dd4c0`, r5; keluar root kiri 9 |
| Ikon menu sidebar | 7 | `87:2563`, `87:2568`, `87:2575`, `87:2577`, `87:2579`, `87:2581`, `87:2583` | 6 FRAME (hidden fill `#ffffff`) + 1 VECTOR langsung root `87:2568`; lihat §4.2 |
| **Total** | **13** | | |

### 4.2 Topbar, Divider, dan Heading (5 node non-teks)

| Node ID | Nama / Peran | Tipe | Posisi | Ukuran | Properti |
|---|---|---|---|---|---|
| `87:2588` | Frame panah topbar | FRAME | `(1425,48)` | 23×46 | hidden fill `#ffffff`; clip true; child `87:2589` VECTOR `(18.37307,35.43917)` 13.6734×24.8592 `#465362` |
| `87:2590` | `qlementine-icons:user-16` — ikon user topbar | INSTANCE | `(1084,33)` | 49×48 | hidden fill `#ffffff`; anak `I87:2590;14:14` V `(15.3125,12)` 18.375×18 `#0c6b53`; `I87:2590;14:15` V `(0,0)` 49×48 `#0c6b53` |
| `87:2591` | Frame lonceng topbar | FRAME | `(1010,38)` | 40×40 | hidden fill `#ffffff`; clip true; child `87:2592` GROUP → `87:2593` V `(6.66608,8.3333)` 26.6671×28.3334 stroke `#465362` sw2 dan `87:2594` V `(16.6667,3.33333)` 6.6667×5 stroke `#465362` sw2 |
| `87:2595` | Garis pemisah topbar | RECTANGLE | `(358,115)` | 1082×2 | fill `#dce2e7`, r0 |
| `87:2596` | Frame ikon heading | FRAME | `(393,130)` | 99×99 | hidden fill `#ffffff`; clip true; anak `87:2597` V `(8.25,8.25)` 82.5×82.5 `#e5f4f1`; `87:2598` FRAME `(28,31)` 44×44 hidden fill → `87:2599` V `(0,0)` 41.25×41.25 fill+stroke `#0c6b53` sw7 |
| **Total** | **5** | | | | |

Teks topbar `87:2586`/`87:2587` dan teks heading `87:2600` dirinci di §5.

### 4.3 Ikon Menu Sidebar (7 node)

| Menu | Node ID | Tipe | Posisi | Ukuran / bbox | Anak / properti |
|---|---|---|---|---|---|
| Dashboard | `87:2563` | FRAME | `(34,339)` | 46×46 | hidden fill `#ffffff`; 4 VECTOR `87:2564`–`87:2567` putih `#ffffff` |
| Kelola User | `87:2568` | VECTOR | `(37,417)` | 46×35 | vector langsung root, fill `#ffffff` |
| Mata Pelajaran | `87:2575` | FRAME | `(39,483)` | 41×41 | hidden fill `#ffffff`; `87:2576` V `(3.4167,6.8333)` 35.875×30.7539 |
| Kelola kelas | `87:2577` | FRAME | `(42,558)` | 36×36 | hidden fill `#ffffff`; `87:2578` V `(6,3.00045)` 24×29.9991 |
| Kelola Jadwal | `87:2579` | FRAME | `(43,635)` | 36×36 | hidden fill `#ffffff`; `87:2580` V `(2.25,5.625)` 31.5×24.75 |
| Laporan | `87:2581` | FRAME | `(51,706)` | 29×29 | hidden fill `#ffffff`; `87:2582` V `(0,0)` 27.1875×27.1875 |
| Logout | `87:2583` | FRAME | `(43,771)` | 37×37 | hidden fill `#ffffff`; `87:2584` V `(17.34375,6.55208)` 13.104×23.8958 dan `87:2585` V `(5.39435,12.11049)` 18.674×12.764 |

### 4.4 Kartu Pintasan (12 child langsung non-teks + internal)

| Node ID | Nama / Peran | Tipe | Posisi | Ukuran | Properti |
|---|---|---|---|---|---|
| `87:2601` | Background kartu 1 | RECTANGLE | `(401,269)` | 907×129 | `#ffffff`, r10, stroke 1 `#dce2e7`, drop shadow `#61b55c80` r4 op0.5 offset `(0,4)` |
| `87:2602` | Background kartu 2 | RECTANGLE | `(401,414)` | 907×129 | sama dengan kartu 1 |
| `87:2603` | Background kartu 3 | RECTANGLE | `(401,559)` | 907×129 | sama dengan kartu 1 |
| `87:2622` | Kotak ikon kartu 1 | RECTANGLE | `(435,290)` | 87×79 | `#e5f4f1`, r20 |
| `87:2623` | Kotak ikon kartu 2 | RECTANGLE | `(436,439)` | 87×79 | `#e5f4f1`, r20 |
| `87:2624` | Kotak ikon kartu 3 | RECTANGLE | `(436,584)` | 87×79 | `#e5f4f1`, r20 |
| `87:2625` | Glyph ikon kartu 1 | VECTOR | `(452,309)` | 55×42 | vector langsung root, fill `#0c6b53` |
| `87:2626` | Frame glyph kartu 2 | FRAME | `(450,456)` | 57×46 | hidden fill `#ffffff`; anak `87:2627` V `(-0.0000505,0)` 57.00014×46 `#0c6b53` sw0.03125 |
| `87:2628` | Frame glyph kartu 3 | FRAME | `(452,594)` | 56×56 | hidden fill `#ffffff`; anak `87:2629` V `(9.3333,4.69)` 37.3333×46.6667 `#0c6b53` dan `87:2630` V `(18.6667,23.3333)` 18.6667×18.6667 `#0c6b53` |
| `87:2607` | Tombol panah kartu 1 | FRAME | `(1176,293)` | 85×85 | hidden fill `#ffffff`; clip true; anak `87:2608` V lingkaran 70.8333×70.8333 `#e5f4f1`, `87:2609` FRAME 41×41 hidden fill → `87:2610` V panah 27.3333×23.9167 stroke `#0c6b53` sw3 |
| `87:2611` | Tombol panah kartu 2 | FRAME | `(1176,436)` | 85×85 | struktur identik; `87:2612` V lingkaran, `87:2613` FRAME → `87:2614` V panah |
| `87:2615` | Tombol panah kartu 3 | FRAME | `(1176,583)` | 85×85 | struktur identik; `87:2616` V lingkaran, `87:2617` FRAME → `87:2618` V panah |
| **Total** | **12** | | | | |

Teks judul `87:2604`–`87:2606` dan deskripsi `87:2619`–`87:2621` dirinci di §5.

### 4.5 Modal Logout (4 child langsung non-teks)

| Node ID | Nama / Peran | Tipe | Posisi | Ukuran | Properti |
|---|---|---|---|---|---|
| `87:2778` | Overlay / backdrop modal | VECTOR | `(-34,-20)` | 1516×1055 | fill `#000000` dengan fill opacity `0.4`; effect `BACKGROUND_BLUR` radius `10` visible; keluar root kiri 34, atas 20, kanan 42, bawah 11; menutupi seluruh root |
| `87:2786` | Panel modal | RECTANGLE | `(633,323)` | 502×232 | `#ffffff`, r25, stroke `5 #0c6b53`, drop shadow `#61b55c80` r4 op0.5 offset `(0,4)` |
| `87:2790` | Tombol `Tidak` | RECTANGLE | `(744,443)` | 111×62 | fill `#facc16`, r10 |
| `87:2794` | Tombol `Ya` | RECTANGLE | `(902,443)` | 111×62 | fill `#1d4ed7`, r10 |
| **Total** | **4** | | | | |

Teks modal `87:2788` (judul), `87:2792` (`Tidak`), `87:2796` (`Ya`) dirinci di §5.

### 4.6 Node Internal (35 node)

| Tipe | Jumlah | Node ID |
|---|---:|---|
| `FRAME` | 4 | `87:2598` (ikon heading), `87:2609`, `87:2613`, `87:2617` (frame panah dalam tombol kartu 1/2/3) |
| `GROUP` | 1 | `87:2592` (isi lonceng) |
| `VECTOR` | 30 | `I87:2553;14:14`/`14:15`; `87:2555`; `87:2559`; `87:2564`–`2567` (4); `87:2576`; `87:2578`; `87:2580`; `87:2582`; `87:2584`/`2585`; `87:2589`; `I87:2590;14:14`/`14:15`; `87:2593`/`2594`; `87:2597`; `87:2599`; `87:2608`; `87:2610`; `87:2612`; `87:2614`; `87:2616`; `87:2618`; `87:2627`; `87:2629`/`2630` |
| **Total** | **35** | |

**Rekap inventaris non-teks**: root 1 + child langsung non-teks 34 + internal 35 = **70 node**; ditambah 21 `TEXT` = **91 node**.

## 5. Tipografi dan Seluruh Teks (21 Node `TEXT`) (D)

### 5.1 Aturan global seluruh 21 teks

- **Font family**: **Poppins** pada 20 teks; `fontName` tidak dikembalikan untuk `87:2600` (mixed run).
- **Weight/style**: **17 SemiBold**, **3 Bold** (`87:2604`–`2606`), **1 mixed/tidak tersedia** (`87:2600`).
- **Font size**: 25 (1), 24 (4), 21 (10), 14 (3); **tidak dikembalikan (3)**: `87:2557`, `87:2587`, `87:2600`.
- **Line height**: `AUTO` untuk seluruh 21 teks.
- **Letter spacing**: `0%` untuk seluruh 21 teks.
- **Text auto resize**: `NONE` untuk 17 teks; `HEIGHT` untuk 4 teks (`87:2600`, `87:2604`, `87:2605`, `87:2606`).
- **Text truncation**: `DISABLED`; `maxLines: null` untuk seluruh 21 teks.
- **Alignment**: `textAlignHorizontal` dan `textAlignVertical` tidak dikembalikan untuk seluruh 21 teks.
- **Fill**: seluruh teks visible, opacity 1.
- **Bounding box** di bawah adalah text box/line box dari metadata, **bukan** batas glyph aktual.

### 5.2 Seluruh teks (koordinat absolut root)

| No | Node ID | Teks persis | Font / Weight | Size | Warna | Bounding box (x,y; W×H) | Catatan |
|---:|---|---|---|---:|---|---|---|
| 1 | `87:2556` | `TQA Darussalam` | Poppins SemiBold | 25 | `#ffffff` | (112,128); 246×52 | brand sidebar |
| 2 | `87:2557` | `Admin`<br>`wellyzahra@gmail.com` | Poppins SemiBold; ukuran mixed | tidak dikembalikan | `#ffffff` | (98,207); 218×79 | akun sidebar; lihat J.5 |
| 3 | `87:2562` | `Dashboard` | Poppins SemiBold | 21 | `#ffffff` | (108,346); 246×52 | menu |
| 4 | `87:2569` | `Kelola User` | Poppins SemiBold | 21 | `#ffffff` | (110,422); 246×52 | menu |
| 5 | `87:2570` | `Mata Pelajaran` | Poppins SemiBold | 21 | `#ffffff` | (112,491); 246×52 | menu |
| 6 | `87:2571` | `Kelola kelas` | Poppins SemiBold | 21 | `#ffffff` | (108,562); 246×52 | menu; lihat J.3 |
| 7 | `87:2572` | `Kelola Jadwal` | Poppins SemiBold | 21 | `#ffffff` | (108,638); 246×52 | menu |
| 8 | `87:2573` | `Laporan` | Poppins SemiBold | 21 | `#ffffff` | (108,704); 246×52 | menu |
| 9 | `87:2574` | `Logout` | Poppins SemiBold | 21 | `#ffffff` | (110,773); 246×52 | menu aktif/highlight; lihat T-02, T-10, J.3 |
| 10 | `87:2586` | `Kamis, 15 Oktober  2026` | Poppins SemiBold | 24 | `#182433` | (393,47); 297×38 | dua spasi sebelum `2026`; lihat J.1 |
| 11 | `87:2587` | `Admin`<br>`wellyzahra@gmail.com` | Poppins SemiBold; ukuran mixed | tidak dikembalikan | `#182433` | (1152,26); 218×79 | akun topbar; lihat J.5 |
| 12 | `87:2600` | `Kelola Laporan`<br>`Kelola Semua laporan TQA Darussalam` | mixed; family/ukuran tidak tersedia | tidak dikembalikan | `#182433` | (493,137); 487×78 | `HEIGHT`; lihat J.2 |
| 13 | `87:2604` | `ABSENSI SANTRI` | Poppins Bold | 24 | `#182433` | (555,298); 286×36 | `HEIGHT` |
| 14 | `87:2605` | `ABSENSI GURU` | Poppins Bold | 24 | `#182433` | (555,449); 286×36 | `HEIGHT` |
| 15 | `87:2606` | `NILAI` | Poppins Bold | 24 | `#182433` | (555,588); 286×36 | `HEIGHT` |
| 16 | `87:2619` | `Kelola dan Lihat Data Kehadiran Santri` | Poppins SemiBold | 14 | `#182433` | (555,336); 347×52 | |
| 17 | `87:2620` | `Kelola dan Lihat Data Kehadiran Guru` | Poppins SemiBold | 14 | `#182433` | (555,485); 347×52 | |
| 18 | `87:2621` | `Kelola dan Lihat Data Nilai ` | Poppins SemiBold | 14 | `#182433` | (555,626); 347×52 | trailing space; lihat J.4 |
| 19 | `87:2788` | `Apakah Anda Yakin ingin Keluar ?` | Poppins SemiBold | 21 | `#182433` | (706,372); 372×52 | judul modal; lihat J.6 |
| 20 | `87:2792` | `Tidak` | Poppins SemiBold | 21 | `#182433` | (771,459); 91×52 | label tombol kuning `87:2790` |
| 21 | `87:2796` | `Ya` | Poppins SemiBold | 21 | `#ffffff` | (943,459); 91×52 | label tombol biru `87:2794` |

Total karakter seluruh teks: **383** (termasuk 3 line break dan spasi).

### 5.3 Catatan tipografi dan copy (fakta metadata)

- Empat teks memakai `textAutoResize:HEIGHT`: `87:2600`, `87:2604`, `87:2605`, `87:2606`; 17 teks lain `NONE`.
- `87:2557` dan `87:2587` memakai dua baris/gaya campuran; ukuran per baris tidak tersedia.
- `87:2600` menggabungkan judul dan subjudul dalam satu node; family/ukuran per run tidak tersedia.
- Anomali copy:
  - `87:2586`: `Kamis, 15 Oktober  2026` — dua spasi sebelum `2026` (J.1).
  - `87:2621`: `Kelola dan Lihat Data Nilai ` — trailing space (J.4).
  - `87:2571`: `Kelola kelas` — huruf `k` kecil (J.3).
  - `87:2574`: `Logout` — berbahasa Inggris di antara label Indonesia, tidak sama dengan istilah `Keluar` pada judul modal `87:2788` (J.3).
  - `87:2600`: judul dan subjudul sama-sama memakai kata `Kelola`, kapitalisasi `Semua`/`laporan` tidak konsisten (J.2).
  - `87:2557` dan `87:2587`: identitas admin yang sama muncul dua kali (J.5).
  - `87:2788`: `Apakah Anda Yakin ingin Keluar ?` — spasi sebelum `?` dan kapitalisasi `Yakin`/`Keluar` (J.6).
- Karena seluruh `textAlign*` tidak dikembalikan, kecukupan ruang dan posisi glyph aktual belum dapat dipastikan tanpa render.

## 6. Warna dan Seluruh Properti Visual (E)

### 6.1 Fill dan palet warna

| Warna / tipe fill | Penggunaan utama |
|---|---|
| `#f9fafc` | background root |
| `#0c6b53` | sidebar `87:2552`, ikon user topbar `87:2590` (anak `I87:2590;14:14`/`14:15`), glyph heading `87:2599`, glyph/ikon kartu `87:2625`/`2627`/`2629`/`2630`, stroke panah kartu `87:2610`/`2614`/`2618`, border modal `87:2786` |
| `#2dd4c0` | highlight menu aktif `87:2782` |
| `#ffffff` **visible** | kartu `87:2601`–`2603`, panel modal `87:2786`, teks sidebar/brand/menu, label `Ya` `87:2796`, stroke/fill ikon putih sidebar |
| `#ffffff` **hidden** | **22 node** hidden fill pada 20 FRAME non-root + 2 INSTANCE (lihat §4.1–4.5) |
| `#182433` | teks topbar, heading, kartu, judul modal `87:2788`, label `Tidak` `87:2792` |
| `#dce2e7` | border kartu `87:2601`–`2603`, divider `87:2595` |
| `#e5f4f1` | kotak ikon `87:2622`–`2624`, lingkaran heading `87:2597`, lingkaran tombol panah `87:2608`/`2612`/`2616` |
| `#465362` | vector panah topbar `87:2589`, stroke lonceng `87:2593`/`2594` |
| `#facc16` | tombol `Tidak` `87:2790` |
| `#1d4ed7` | tombol `Ya` `87:2794` |
| `#000000` opacity `0.4` | overlay modal `87:2778` |
| `IMAGE` | `87:2560` `image 6`; isi tidak tersedia |
| `#61b55c80` | warna `DROP_SHADOW` (opacity `0.5`) |

Catatan:
- Palet utama dokumen pada frame ini: `#f9fafc`, `#0c6b53`, `#2dd4c0`, `#ffffff`, `#182433`, `#dce2e7`, `#e5f4f1`, `#465362`.
- **`#1d4ed7` dan `#facc16` berada di luar palet utama** dan hanya muncul pada dua tombol modal (`87:2794` dan `87:2790`) — ketidakkonsistenan palet jika dibandingkan warna aksi/aksen yang sudah ada di frame.
- **22 hidden fill** seluruhnya `#ffffff`; ini status properti fill, bukan node `visible:false`.
- Tidak ada node `visible:false`; tidak ada fill terlihat `#e9edf0` pada frame ini.
- Isi/hash `IMAGE` `87:2560` tidak tersedia.

### 6.2 Stroke, radius, shadow, dan effects

- **Border kartu**: 1 px `#dce2e7` pada `87:2601`, `87:2602`, `87:2603`.
- **Border panel modal**: 5 px `#0c6b53` pada `87:2786`.
- **Divider**: 2 px `#dce2e7` pada `87:2595`.
- **Stroke lain**:
  - Lonceng `87:2593`/`2594`: `#465362`, weight `2`.
  - Panah kartu `87:2610`/`2614`/`2618`: `#0c6b53`, weight `3`.
  - Glyph heading `87:2599`: fill + stroke `#0c6b53`, weight `7`.
  - Glyph kartu 2 `87:2627`: stroke `#0c6b53`, weight `0.03125`.
  - Hamburger `87:2559`: stroke `#ffffff`, weight `5`.
  - Vector logo `87:2555`: fill + stroke `#ffffff`, weight `2`.
- **Radius**:
  - `5` pada sidebar `87:2552` dan highlight `87:2782`.
  - `10` pada tiga kartu `87:2601`–`2603` dan dua tombol modal `87:2790`/`2794`.
  - `20` pada tiga kotak ikon `87:2622`–`2624`.
  - `25` pada panel modal `87:2786`.
  - `0` pada root, frame, instance, vector, divider, dan image.
- **Shadow**: `DROP_SHADOW`, radius `4`, warna `#61b55c80`, opacity `0.5`, offset `(0,4)` pada **4 node**: kartu `87:2601`–`2603` dan panel modal `87:2786`.
- **Effects lain**: `BACKGROUND_BLUR` radius `10`, visible `true` pada overlay `87:2778`.
- `strokeAlign`, node-level `opacity`/`blendMode` tidak dikembalikan (kecuali opacity fill overlay `0.4`).

### 6.3 Kontras terhitung dari HEX metadata

Kontras dihitung dari nilai HEX metadata, **bukan** hasil pengamatan render:

| Pasangan | Rasio | Konteks |
|---|---:|---|
| `#ffffff` / `#0c6b53` | **6.47:1** | teks/ikon putih di sidebar |
| `#ffffff` / `#2dd4c0` | **1.86:1** | teks `87:2574` dan ikon `87:2584`/`2585` (`Logout`) di highlight `87:2782` |
| `#182433` / `#ffffff` | **15.68:1** | teks konten di kartu/panel putih |
| `#182433` / `#f9fafc` | **15.02:1** | teks utama di root |
| `#0c6b53` / `#e5f4f1` | **5.72:1** | ikon hijau di kotak/circle mint |
| `#465362` / `#f9fafc` | **7.52:1** | lonceng/panah di root |
| `#dce2e7` / `#ffffff` | **1.31:1** | border kartu (dekoratif) |
| `#2dd4c0` / `#0c6b53` | **3.48:1** | highlight di sidebar |
| `#ffffff` / `#f9fafc` | **1.04:1** | pembanding area terang |
| `#2dd4c0` / `#f9fafc` | **1.78:1** | highlight di root |
| `#182433` / `#facc16` | **10.24:1** | label `Tidak` `87:2792` pada tombol `87:2790` |
| `#ffffff` / `#1d4ed7` | **6.72:1** | label `Ya` `87:2796` pada tombol `87:2794` |
| `#0c6b53` / `#ffffff` | **6.47:1** | border/glyph hijau pada putih |

Kontras putih pada highlight aktif **gagal** ambang 3:1 untuk teks besar/non-teks dan 4.5:1 untuk teks normal. Teks tombol modal (`Tidak` dan `Ya`) **memenuhi** ambang kontras AA. Border kartu dan divider bersifat dekoratif; kartu juga dibantu shadow.

## 7. Posisi, Ukuran, Alignment, dan Overflow (F)

Semua koordinat adalah koordinat root `1440×1024`; bounding box teks adalah line box metadata, bukan batas glyph.

### 7.1 Anchor utama dan jarak

| Elemen | Bounds |
|---|---|
| Root | `0..1440 × 0..1024` |
| Sidebar `87:2552` | `-22..358 × -20..1090` |
| Highlight `87:2782` | `-9..336 × 756..827` |
| Divider `87:2595` | `358..1440 × 115..117` |
| Heading icon `87:2596` | `393..492 × 130..229` |
| Heading text `87:2600` | `493..980 × 137..215` |
| Kartu `87:2601`/`2602`/`2603` | `401..1308 × 269..398 / 414..543 / 559..688` |
| Tanggal `87:2586` | `393..690 × 47..85` |
| Lonceng `87:2591` | `1010..1050 × 38..78` |
| User topbar `87:2590` | `1084..1133 × 33..81` |
| Profil `87:2587` | `1152..1370 × 26..105` |
| Arrow frame `87:2588` | `1425..1448 × 48..94` |
| Arrow vector `87:2589` | `1443.373..1457.046 × 83.439..108.298` |
| Overlay modal `87:2778` | `-34..1482 × -20..1035` |
| Panel modal `87:2786` | `633..1135 × 323..555` |
| Judul modal `87:2788` | `706..1078 × 372..424` |
| Tombol `Tidak` `87:2790` | `744..855 × 443..505` |
| Tombol `Ya` `87:2794` | `902..1013 × 443..505` |
| Label `Tidak` `87:2792` | `771..862 × 459..511` |
| Label `Ya` `87:2796` | `943..1034 × 459..511` |

### 7.2 Sidebar dan topbar

- **Sidebar**:
  - Background `87:2552` keluar root kiri 22, atas 20, bawah 66.
  - Highlight `87:2782` keluar root kiri 9.
  - Teks aktif `87:2574` `110..356 × 773..825` melewati kanan highlight (`336`) **20 px**; jarak atas **17 px**, bawah **2 px**; pusat y label **+7.5 px** (`799` vs `791.5`).
  - Tujuh teks menu memakai x berbeda: Dashboard `108`, Kelola User `110`, Mata Pelajaran `112`, Kelola kelas `108`, Kelola Jadwal `108`, Laporan `108`, Logout `110`.
  - y menu: `346`, `422`, `491`, `562`, `638`, `704`, `773`; langkah vertikal `76`, `69`, `71`, `76`, `66`, `69`.
  - Pusat kotak ikon menu: `57`, `60`, `59.5`, `60`, `61`, `65.5`, `61.5` (rentang **8.5 px**); lebar kotak 29–46 px.
  - Logo: image `87:2560` `10..108 × 105..168`; frame `87:2554` `24..93 × 111..180`; overlap **69×57 px**; image berada di atas frame dalam urutan layer.
  - Akun sidebar `87:2557` `98..316 × 207..286`; instance ikon user `87:2553` `27..88 × 211..266`.
- **Topbar**:
  - Pusat y: tanggal `66`, lonceng `58`, user `57`, profil `65.5`, panah `71` → rentang **14 px**.
  - Frame panah `87:2588` keluar root kanan **8 px**.
  - Vector `87:2589` keluar frame kanan **9.046 px**, bawah **14.298 px**; keluar root kanan **17.046 px**; seluruh bbox berada di kanan `x=1440`.
  - Divider `87:2595` mulai di tepi sidebar dan berakhir di tepi kanan root.
  - Lonceng internal: GROUP `87:2592` bounds `1016.666..1043.333 × 41.333..74.667`; child `87:2593` `1023.332..1049.999 × 49.667..78.000` melebihi bbox GROUP **6.666 px kanan / 3.333 px bawah**, tetapi masih di dalam frame lonceng `87:2591` `1010..1050 × 38..78`.

### 7.3 Heading

- Frame ikon `87:2596` `393..492 × 130..229`, `clipsContent:true`.
- Child `87:2597` lingkaran `401.25..483.75 × 138.25..220.75`; frame dalam `87:2598` `421..465 × 161..205`; vector `87:2599` `421..462.25 × 161..202.25`.
- Teks `87:2600` mulai `x=493`, jarak **1 px** dari frame ikon; berakhir `x=980`.
- Lingkaran terlihat pada heading mulai `x=401.25`, hampir sama dengan tepi kartu `x=401`.

### 7.4 Kartu

| Kartu | Rect | Top | Judul | Offset judul | Deskripsi | Offset desc | Gap judul–desc | Sisa bawah |
|---|---|---:|---|---:|---|---:|---:|---:|
| 1 | `87:2601` | 269 | `87:2604` `298..334` | +29 | `87:2619` `336..388` | +67 | 2 | 10 |
| 2 | `87:2602` | 414 | `87:2605` `449..485` | +35 | `87:2620` `485..537` | +71 | **0** | 6 |
| 3 | `87:2603` | 559 | `87:2606` `588..624` | +29 | `87:2621` `626..678` | +67 | 2 | 10 |

- Kotak ikon: `87:2622` `(435,290)`; `87:2623` `(436,439)`; `87:2624` `(436,584)` — semuanya 87×79, r20.
- Pusat kotak ikon kartu 1 **−4 px** dari pusat kartu (`329.5` vs `333.5`); kartu 2/3 tepat (`478.5`/`623.5`); kotak 1 juga **1 px** lebih kiri (`x=435` vs `436`).
- Tombol panah: `87:2607` `(1176,293)`, `87:2611` `(1176,436)`, `87:2615` `(1176,583)` — semuanya 85×85.
- Pusat tombol panah kartu 1 dan 3 **+2 px** dari pusat kartu (`335.5`/`625.5`); kartu 2 tepat (`478.5`).
- Teks kartu rata kiri di `x=555`; judul 286×36, deskripsi 347×52; seluruh teks berada di dalam bounds kartu.
- Margin kartu: kiri **43 px** dari sidebar, kanan **132 px**, bawah **336 px** sampai root; jarak vertikal antarkartu **16 px**.
- Jarak tepi kanan tombol panah (`1261`) ke tepi kanan kartu (`1308`): **47 px**.

### 7.5 Modal logout

| Elemen | Node ID | Bounds | Ukuran | Catatan |
|---|---|---|---|---|
| Overlay | `87:2778` | `-34..1482 × -20..1035` | `1516×1055` | `#000000` opacity `0.4`, `BACKGROUND_BLUR` radius `10`; keluar root kiri 34, atas 20, kanan 42, bawah 11; tetap menutupi seluruh root |
| Panel | `87:2786` | `633..1135 × 323..555` | `502×232` | pusat `(884,439)` = **+164 x / −73 y** dari pusat root `(720,512)`; border 5 `#0c6b53`, radius 25 |
| Judul | `87:2788` | `706..1078 × 372..424` | `372×52` | pusat x `892` = **+8 px** dari pusat panel `884`; margin kiri `73`, kanan `57` (beda 16); top panel `49`; gap ke tombol `19` |
| Tombol `Tidak` | `87:2790` | `744..855 × 443..505` | `111×62` | pusat `(799.5,474)`; radius 10 |
| Tombol `Ya` | `87:2794` | `902..1013 × 443..505` | `111×62` | pusat `(957.5,474)`; radius 10 |
| Label `Tidak` | `87:2792` | `771..862 × 459..511` | `91×52` | pusat `(816.5,485)` = **+17 x / +11 y** dari pusat tombol; melewati kanan tombol **7 px**, bawah **6 px** |
| Label `Ya` | `87:2796` | `943..1034 × 459..511` | `91×52` | pusat `(988.5,485)` = **+31 x / +11 y** dari pusat tombol; melewati kanan tombol **21 px**, bawah **6 px** |

- Gabungan tombol `744..1013` (lebar 269), pusat x `878.5` = **−5.5 px** dari pusat panel; margin kiri `111`, kanan `122` (beda 11); jarak bawah tombol ke panel `50`; gap antartombol `47`.

### 7.6 Overlap, overflow, dan clipping

| Node | Fakta geometri |
|---|---|
| `87:2552` | keluar root 22 px kiri, 20 px atas, 66 px bawah; root clip `true` |
| `87:2782` | keluar root 9 px kiri; ter-clip root |
| `87:2574` vs `87:2782` | bbox label melewati kanan highlight **20 px**; jarak atas 17 px, bawah 2 px; selisih pusat y 7.5 px |
| `87:2588` | keluar root **8 px** kanan; frame clip `true` |
| `87:2589` | keluar frame **9.046 px** kanan dan **14.298 px** bawah; keluar root **17.046 px** kanan; seluruh bbox di `x>1440` |
| `87:2593` vs `87:2592` | bbox vector melebihi GROUP **6.666 px** kanan / **3.333 px** bawah; masih di dalam frame lonceng `87:2591` |
| `87:2560` + `87:2554` | overlap **69×57 px**; image di atas frame |
| `87:2605` + `87:2620` | bbox judul dan deskripsi kartu 2 bertemu tepat di `y=485`; gap **0 px** |
| `87:2792` vs `87:2790` | bbox label melewati kanan tombol **7 px**, bawah **6 px** |
| `87:2796` vs `87:2794` | bbox label melewati kanan tombol **21 px**, bawah **6 px** |
| `87:2778` | overlay keluar root pada keempat sisi, tetapi menutupi seluruh area root |
| Teks kartu vs kartu | seluruh teks masih di dalam kartu; tidak ada overflow bbox |

Overlap/overflow di atas adalah **geometri bounding box dan clipping metadata**, bukan bukti glyph atau aset sudah tampak bertabrakan/terpotong. Verifikasi render tetap diperlukan.

### 7.7 Alignment yang relatif baik

- Tanggal `87:2586` dan frame heading `87:2596` sama-sama mulai `x=393`.
- Lingkaran terlihat pada heading mulai `x=401.25`, hampir sama dengan tepi kartu `x=401`.
- Divider rata dengan tepi sidebar (`358`) dan tepi kanan root (`1440`).
- Ketiga kartu memakai lebar, tinggi, dan jarak vertikal yang sama (`907×129`, jarak `16 px`).
- Teks kartu memakai `x=555` yang konsisten; seluruhnya di dalam kartu.
- Ketiga tombol panah berada satu kolom di `x=1176`; lingkaran dan frame panah identik.
- Tombol modal `Tidak`/`Ya` berukuran sama, satu baris `y=443..505`, gap `47 px`.
- Root `clipsContent:true`; 20 frame non-root `clipsContent:true`; 2 instance `clipsContent:false`.

## 8. Temuan Terkonfirmasi dari Metadata (12 Temuan) (G)

Seluruh overlap/overflow di bawah adalah **geometri bounding box dari metadata**, bukan bukti glyph bertabrakan atau tampilan terpotong. Verifikasi render diperlukan sebelum menyatakan dampak visual. Total temuan metadata **Desktop - 15 = 12** (`T-01`–`T-12`); setiap temuan memiliki padanan potensi visual `V-01`–`V-12` di §9.1.

- `T-01`–`T-07`: **pola sistemik** yang sudah tercatat di `point.md` — dikonfirmasi ada pada frame ini dengan angka berikut.
- `T-08` dan `T-09`: **identik dengan `Desktop - 14` `T-03` dan `T-04`** — ditandai sebagai **pola hub Laporan** (dua frame hub Laporan menunjukkan anomali kartu yang sama).
- `T-10`–`T-12`: temuan khusus frame `Desktop - 15` (highlight Logout, label tombol modal, dan asimetri modal logout).

| ID | Prioritas | Temuan terkonfirmasi | Bukti Node ID dan angka | Dampak / alasan prioritas |
|---|---|---|---|---|
| **T-01** | **P1** | Panah topbar keluar dari frame dan root, sehingga ter-clip. *(pola sistemik)* | Frame `87:2588` `1425..1448 × 48..94`, `clipsContent:true`; vector `87:2589` lokal `(18.37307,35.43917)` 13.6734×24.8592, absolut `1443.373..1457.046 × 83.439..108.298`. Keluar frame **9.046 px** kanan dan **14.298 px** bawah; keluar root **17.046 px** kanan. Seluruh bbox vector berada di kanan `x=1440`. | Arrow berpotensi tidak terlihat sama sekali; kontrol navigasi hilang secara visual. |
| **T-02** | **P1** | Teks dan ikon menu aktif `Logout` memakai putih di atas highlight teal. *(pola sistemik)* | Highlight `87:2782` fill `#2dd4c0`, bbox `-9..336 × 756..827`; label `87:2574` fill `#ffffff`, bbox `110..356 × 773..825`; ikon `87:2584`/`87:2585` putih di dalam `87:2583`. Kontras putih/`#2dd4c0` = **1.86:1**; highlight/sidebar = **3.48:1**. | Teks dan ikon aktif berpotensi sulit dibaca; gagal ambang kontras 3:1/4.5:1. |
| **T-03** | **P3** | Sidebar dan highlight keluar dari root. *(pola sistemik)* | Background `87:2552` `-22..358 × -20..1090` → keluar kiri **22 px**, atas **20 px**, bawah **66 px**. Highlight `87:2782` `-9..336 × 756..827` → keluar kiri **9 px**. Root `clipsContent:true`. | Tepi sidebar/highlight ter-clip; apakah bleed disengaja belum dapat dipastikan. |
| **T-04** | **P3** | Ikon dan label menu sidebar tidak membentuk satu kolom/ritme yang seragam. *(pola sistemik)* | Label `87:2562`/`2569`/`2570`/`2571`/`2572`/`2573`/`2574` memakai `x=108/110/112` (selisih **4 px**); jarak vertikal **76/69/71/76/66/69 px**. Pusat x ikon `57`, `60`, `59.5`, `60`, `61`, `65.5`, `61.5` (rentang **8.5 px**); ukuran ikon 29–46 px. | Label dan ikon bergeser sedikit; menu terlihat kurang rapi. |
| **T-05** | **P3** | 22 hidden fill `#ffffff` pada wrapper/instance ikon. *(pola sistemik)* | **22 node** memiliki fill `#ffffff` dengan `visible:false`: 20 FRAME non-root (`87:2554`, `2558`, `2563`, `2575`, `2577`, `2579`, `2581`, `2583`, `2588`, `2591`, `2596`, `2598`, `2607`, `2609`, `2611`, `2613`, `2615`, `2617`, `2626`, `2628`) + 2 INSTANCE (`87:2553`, `2590`). Tidak ada node `visible:false`. | Berpotensi menjadi kotak putih saat render/ekspor; kebersihan metadata perlu diverifikasi. |
| **T-06** | **P3** | Image logo dan frame ikon logo overlap. *(pola sistemik)* | `87:2560` `(10,105)` 98×63 fill `IMAGE` (`image 6`); `87:2554` `(24,111)` 69×69 frame. Overlap **69×57 px**; image berada setelah frame dalam urutan layer. | Berpotensi logo tampak ganda/bergeser; isi image belum dapat dipastikan. |
| **T-07** | **P3** | Sebaran vertikal topbar tidak seragam. *(pola sistemik)* | Pusat y: tanggal `87:2586` **66**; lonceng `87:2591` **58**; user `87:2590` **57**; profil `87:2587` **65.5**; panah `87:2588` **71**. Rentang **14 px**. | Topbar tampak tidak sejajar secara vertikal; kontrol kanan lebih rendah. |
| **T-08** | **P2** | Ritme vertikal teks kartu 2 berbeda dari kartu 1 dan 3. *(identik `Desktop - 14` `T-03`; pola hub Laporan)* | Kartu `87:2602`; judul `87:2605` `y=449..485` (top +35), deskripsi `87:2620` `y=485..537` (top +71); gap judul–deskripsi **0 px**; sisa bawah 6 px. Kartu `87:2601`/`87:2603`: top judul +29, top desc +67, gap **2 px**, sisa bawah 10 px. | Kartu 2 terlihat lebih rendah dan lebih rapat; ritme tiga kartu tidak konsisten (pola kartu hub Laporan). |
| **T-09** | **P3** | Kotak ikon dan tombol panah kartu tidak konsisten posisinya. *(identik `Desktop - 14` `T-04`; pola hub Laporan)* | Kotak ikon kartu 1 `87:2622` `x=435`, `y=290` (relatif +34/+21); kartu 2 `87:2623` dan kartu 3 `87:2624` `x=436`, relatif +35/+25. Pusat y kotak ikon kartu 1 **−4 px** dari pusat kartu (`329.5` vs `333.5`); kartu 2/3 tepat. Pusat y tombol panah: kartu 1 `87:2607` **+2 px**, kartu 2 `87:2611` **0**, kartu 3 `87:2615` **+2 px** dari pusat kartu. | Ikon dan tombol panah tampak tidak sejajar antarkartu; perbedaan kecil tetapi berulang (pola kartu hub Laporan). |
| **T-10** | **P3** | Bbox label `Logout` tidak simetris terhadap highlight menu aktif. | Highlight `87:2782` `-9..336 × 756..827` (345×71); label `87:2574` `110..356 × 773..825`. Bbox label melewati kanan highlight **20 px**; jarak atas **17 px**, bawah **2 px**; pusat y label **+7.5 px** dari pusat highlight (`799` vs `791.5`). | Highlight tampak kurang melingkupi/terlalu ke atas terhadap label; letak teks tidak berada di tengah highlight. |
| **T-11** | **P2** | Bbox label tombol modal melewati batas tombolnya. | `Tidak`: label `87:2792` `771..862 × 459..511` vs tombol `87:2790` `744..855 × 443..505` → lewat kanan **7 px**, bawah **6 px**; pusat `(816.5,485)` vs `(799.5,474)` = **+17 / +11 px**. `Ya`: label `87:2796` `943..1034 × 459..511` vs tombol `87:2794` `902..1013 × 443..505` → lewat kanan **21 px**, bawah **6 px**; pusat `(988.5,485)` vs `(957.5,474)` = **+31 / +11 px**. | Label tombol berpotensi tampak tidak di tengah dan keluar area tombol. |
| **T-12** | **P3** | Penempatan isi modal logout tidak simetris terhadap panel. | Panel `87:2786` `633..1135 × 323..555`, pusat x `884`. Judul `87:2788` `706..1078` pusat x `892` (**+8 px**), margin kiri/kanan **73/57** (beda **16 px**). Gabungan tombol `744..1013` pusat x `878.5` (**−5.5 px**), margin kiri/kanan **111/122** (beda **11 px**); jarak bawah tombol ke panel **50 px**. | Judul dan deretan tombol tampak sedikit bergeser dari pusat panel. |

### 8.1 Data overlay modal `87:2778` (sesuai yang tersedia)

| Atribut | Nilai |
|---|---|
| Node ID / tipe | `87:2778` / `VECTOR` (child langsung root, urutan layer bagian modal di atas konten halaman) |
| Posisi / ukuran | `(-34,-20)` / **`1516×1055`** |
| Bounds absolut root | `-34..1482 × -20..1035` |
| Fill | `#000000`, fill opacity **`0.4`** |
| Effect | `BACKGROUND_BLUR`, radius **`10`**, visible `true` |
| Posisi terhadap root | keluar root **34 px kiri, 20 px atas, 42 px kanan, 11 px bawah**; tetap menutupi seluruh area root `1440×1024` |
| Clip | root `clipsContent:true`; overlay berupa vector tanpa `clipsContent` |
| Tidak tersedia | node-level `opacity`/`blendMode`, radius/behavior sampling blur selain angka `10`, dan hasil blend piksel aktual (perlu render) |

## 9. Potensi Masalah Visual dan Konfirmasi Konten (H, J)

### 9.1 Potensi Masalah Visual yang Belum Diverifikasi (12 Potensi) (H)

> Seluruh butir di bawah ini adalah potensi berdasarkan metadata/geometri bounding box, **bukan** hasil inspeksi render visual. Bounding box teks adalah line box, bukan batas glyph; overflow geometri tidak otomatis membuktikan teks/glyph terpotong atau bertabrakan.

| ID | Padanan | Prioritas | Potensi masalah visual | Bukti/rujukan | Belum terverifikasi karena |
|---|---|---|---|---|---|
| **V-01** | T-01 | **P1** | Panah topbar tidak muncul karena seluruh bbox-nya berada di luar root; kontrol panah tampak hilang. | `87:2589` absolut `1443.373..1457.046`; root kanan `1440`; frame/root clip true. | Render clipping/piksel belum diperiksa. |
| **V-02** | T-02 | **P1** | Label dan ikon `Logout` pada highlight teal tampak pudar/tidak terbaca. | `87:2574` putih di `87:2782` `#2dd4c0` = 1.86:1; ikon `87:2584`/`2585` putih. | Posisi glyph dan render aktual belum diperiksa. |
| **V-03** | T-03 | **P3** | Tepi kiri sidebar dan highlight terpotong oleh root. | `87:2552` keluar 22/20/66; `87:2782` keluar 9; root clip true. | Render clipping aktual belum dilihat; bleed mungkin disengaja. |
| **V-04** | T-04 | **P3** | Label menu bergeser 2–4 px dan jarak antarmenu tidak seragam; pusat ikon bergeser hingga 8.5 px. | x `108/110/112`; pitch `76/69/71/76/66/69`; pusat ikon `57..65.5`; ukuran ikon 29–46 px. | Kesejajaran optis dan glyph aktual belum diperiksa. |
| **V-05** | T-05 | **P3** | 22 hidden fill putih berpotensi menjadi kotak putih saat render/ekspor. | 22 node fill `#ffffff` `visible:false` (20 FRAME + 2 INSTANCE). | Perilaku renderer terhadap fill `visible:false` belum diuji. |
| **V-06** | T-06 | **P3** | Logo dapat tampak ganda/bergeser karena image dan frame ikon overlap. | `87:2560` overlap `87:2554` 69×57; image di atas frame. | Isi `image 6` dan komposisi logo aktual belum dapat dipastikan. |
| **V-07** | T-07 | **P3** | Item topbar tampak tidak sejajar vertikal; panah paling rendah. | Pusat y `57..71`, rentang 14 px. | Persepsi optis dan render aktual belum diperiksa. |
| **V-08** | T-08 | **P2** | Kartu 2 tampak lebih turun dan judul–deskripsi lebih rapat dibanding kartu 1/3. *(pola hub Laporan; rujuk `Desktop - 14` `V-03`)* | `87:2605`/`87:2620` gap 0, top +35/+71; kartu lain gap 2, top +29/+67. | Persepsi optis dan posisi glyph aktual perlu render. |
| **V-09** | T-09 | **P3** | Kotak ikon kartu 1 dan tombol panah kartu 1/3 tampak sedikit tidak sepusat. *(pola hub Laporan; rujuk `Desktop - 14` `V-04`)* | `87:2622` −4 px; `87:2607`/`87:2615` +2 px. | Selisih kecil; render diperlukan untuk menilai apakah terlihat. |
| **V-10** | T-10 | **P3** | Highlight `Logout` tampak kurang melingkupi/terlalu ke atas terhadap label. | Label `87:2574` melewati kanan highlight 20 px; jarak atas 17/bawah 2; pusat y +7.5 px. | Bbox label 246 px bukan lebar glyph; perlu render. |
| **V-11** | T-11 | **P2** | Label `Tidak`/`Ya` dapat tampak terlalu ke kanan/bawah dan keluar dari tombol. | `87:2792` lewat kanan 7/bawah 6 px; `87:2796` lewat kanan 21/bawah 6 px. | `textAlign` & lebar glyph aktual tidak tersedia. |
| **V-12** | T-12 | **P3** | Judul dan deretan tombol modal tampak sedikit bergeser dari pusat panel. | Judul +8 px, margin 73/57; tombol −5.5 px, margin 111/122. | Persepsi optis dan render diperlukan. |

### 9.2 Perlu Konfirmasi Konten (8 Butir) (J)

1. **Tanggal topbar** — `87:2586` berisi `Kamis, 15 Oktober  2026` dengan **dua spasi** sebelum `2026`. Kalender 2026: 15 Oktober 2026 memang **Kamis**, jadi nama hari cocok. Konfirmasi apakah spasi ganda disengaja dan apakah tanggal harus statis atau mengikuti tanggal aktual (saat ini 20 Desember 2026).
2. **Copy heading** — `87:2600` berisi `Kelola Laporan` / `Kelola Semua laporan TQA Darussalam`: mengulang kata `Kelola` dan memakai kapitalisasi campuran (`Semua` kapital, `laporan` lowercase). Konfirmasi kalimat yang dimaksud.
3. **Label sidebar** — `87:2571` memakai `Kelola kelas` (huruf `k` kecil); `87:2574` memakai `Logout` berbahasa Inggris di antara label Indonesia dan **tidak konsisten dengan istilah `Keluar` pada judul modal logout `87:2788`** (`Apakah Anda Yakin ingin Keluar ?`). Konfirmasi apakah akan diseragamkan menjadi `Kelola Kelas` dan/atau `Keluar` (termasuk keselarasan label sidebar vs modal).
4. **Spasi akhir** — `87:2621` berisi `Kelola dan Lihat Data Nilai ` dengan **trailing space** (28 karakter termasuk spasi). Konfirmasi agar di-trim.
5. **Identitas admin duplikat** — `Admin` / `wellyzahra@gmail.com` muncul dua kali: sidebar `87:2557` dan topbar `87:2587`, keduanya `218×79`. Konfirmasi apakah duplikasi ini memang diinginkan.
6. **Copy & warna tombol modal** — `87:2788` berisi `Apakah Anda Yakin ingin Keluar ?` (spasi sebelum `?`, kapitalisasi `Yakin`/`Keluar`). Konfirmasi copy yang dimaksud; sekaligus konfirmasi pemetaan warna tombol `Tidak` = kuning `#facc16` dan `Ya` = biru `#1d4ed7` (keduanya di luar palet utama, lihat §6.1).
7. **Aset logo** — `87:2560` (`image 6`) dan frame logo `87:2554` overlap **69×57 px**. Konfirmasi apakah keduanya memang bagian dari satu logo atau salah satunya sisa aset.
8. **Ruang kosong & state modal** — margin kanan kartu **132 px** dan ruang bawah **336 px**; modal konfirmasi logout (`87:2778`, `2786`, `2790`, `2794`, `2788`, `2792`, `2796`) sedang tampil di atas halaman. Konfirmasi apakah ruang kosong dan state modal ini memang disengaja (termasuk apakah overlay `87:2778` dengan `BACKGROUND_BLUR` radius `10` merupakan tampilan default frame).

## 10. Keterbatasan Pemeriksaan dan Informasi yang Tidak Diperoleh (I)

### 10.1 Kendala pembacaan FigCraft

- **0 node unik gagal diperoleh**: seluruh **91 node** berhasil dibaca dan dihitung.
- Root `87:2551` dengan 55 child langsung otomatis terdegradasi (`detail` root tidak penuh); data internal dilengkapi dengan pembacaan node individual per node.
- Empat pembacaan langsung child vector instance sempat timeout `Unable to establish connection to Figma after 10 seconds`: `I87:2553;14:14`, `I87:2553;14:15`, `I87:2590;14:14`, `I87:2590;14:15`. Data berhasil dipulihkan lewat parent INSTANCE `87:2553`/`87:2590`; ping berikutnya normal (`9 ms`).
- Tidak ada screenshot, PNG, SVG render, atau pemeriksaan piksel yang dilakukan.
- `text_scan` tidak diperlukan/tidak dipanggil; seluruh teks dibaca per node via `nodes(method: "get")`.

### 10.2 Informasi/atribut yang tidak tersedia

1. **Screenshot/render visual**: tampilan aktual, anti-aliasing, clipping piksel, posisi glyph, ketebalan shadow, dan hasil blend opacity belum diperiksa.
2. **Text alignment dan glyph**: `textAlignHorizontal`/`textAlignVertical` tidak dikembalikan untuk seluruh **21 TEXT**; batas glyph, font metrics, actual text width, dan line-break aktual tidak tersedia.
3. **Metadata font tidak lengkap**: `87:2557` dan `87:2587` tanpa `fontSize`; `87:2600` tanpa `fontName`/`fontSize` (mixed run).
4. **Prototype/interaksi**: `reactions`, tujuan navigasi, link, keyboard focus, state hover/focus/disabled/loading/error, dan perilaku tombol panah/tombol modal tidak dikembalikan.
5. **Auto Layout dan constraints**: `layoutMode`, padding, `itemSpacing`, alignment sumbu, dan responsive constraints/breakpoints tidak dikembalikan untuk node mana pun.
6. **Komponen**: `componentId`/`mainComponent`, nama komponen sumber, overrides, dan properti instance untuk `87:2553`/`87:2590` tidak dikembalikan.
7. **Design token/style**: tidak ada `boundVariables` atau referensi style yang dikembalikan; kepatuhan design system tidak dapat diverifikasi menyeluruh.
8. **Isi aset gambar**: konten/piksel `87:2560` (`image 6`, fill `IMAGE`) tidak dapat dibaca; bentuk logo sebenarnya tidak diketahui.
9. **Batas visual fill tersembunyi**: status **22 hidden fill** `#ffffff` diketahui dari metadata, tetapi apakah benar-benar tidak tampil di semua renderer/ekspor belum diuji.
10. **Opacity/blendMode/strokeAlign**: tidak dikembalikan; dampak visual opacity dan blend tidak dapat dihitung (kecuali opacity fill overlay `87:2778` = `0.4`).
11. **Overlay modal `87:2778`**: ukuran `1516×1055`, posisi `(-34,-20)`, fill `#000000` opacity `0.4`, dan effect `BACKGROUND_BLUR` radius `10` tersedia dari metadata; namun hasil blur/backdrop aktual, radius sampling, dan node-level opacity/blendMode tidak tersedia dan belum diverifikasi render.
12. **Makna data dan status desain**: apakah tiga kartu merupakan data final, apakah spasi ganda/trailing space disengaja, apakah modal logout adalah state default yang diinginkan, dan apakah susunan saat ini draft atau final tidak dapat dipastikan.
13. **Halaman/frame lain**: hanya `Desktop - 15` (`87:2551`) yang diaudit; relasi ke 31 frame lain pada `Page 1` tidak diverifikasi.

---

## 11. Rekap, Matriks Prioritas, Rekomendasi, dan Kesimpulan

### 11.1 Rekap jumlah temuan

- **Node unik**: **91 node** (1 root + 55 child langsung + 35 internal); **21 node `TEXT`**; **0 node gagal dibaca**.
- **Temuan terkonfirmasi dari metadata**: **12** (`T-01`–`T-12`; P1 = 2, P2 = 2, P3 = 8).
- **Potensi masalah visual belum diverifikasi**: **12** (`V-01`–`V-12`; P1 = 2, P2 = 2, P3 = 8).
- **Total temuan + potensi visual**: **24**.
- **Perlu konfirmasi konten**: **8 butir** (lihat §9.2, tidak termasuk 12 potensi visual).
- **Total butir audit**: **32** (12 temuan metadata + 12 potensi visual + 8 konfirmasi konten).

### 11.2 Matriks prioritas

| Prioritas | Temuan terkonfirmasi | Potensi visual | Total | Fokus |
|---|---:|---:|---:|---|
| **P0** | 0 | 0 | 0 | Tidak ada temuan metadata yang terbukti kritis/blocking. |
| **P1** | 2 (`T-01`, `T-02`) | 2 (`V-01`, `V-02`) | 4 | Kontras menu aktif `Logout` dan clipping panah topbar. |
| **P2** | 2 (`T-08`, `T-11`) | 2 (`V-08`, `V-11`) | 4 | Ritme vertikal kartu 2 (pola hub Laporan) dan label tombol modal. |
| **P3** | 8 (`T-03`–`T-07`, `T-09`, `T-10`, `T-12`) | 8 (`V-03`–`V-07`, `V-09`, `V-10`, `V-12`) | 16 | Penyelarasan ikon/tombol, menu sidebar, fill glyph/hidden fill, topbar, overflow sidebar, logo, highlight Logout, dan asimetri modal. |
| **Total** | **12** | **12** | **24** | |

### 11.3 Urutan rekomendasi verifikasi/perbaikan

1. **Render visual lebih dulu (P1)** — ambil screenshot/ekspor `Desktop - 15` untuk memeriksa keterbacaan menu aktif `Logout` (`T-02`, `V-02`) dan keberadaan panah topbar (`T-01`, `V-01`).
2. **Perbaiki kontras menu aktif (P1)** — ganti warna teks/ikon `87:2574`/`87:2584`/`87:2585` atau warna highlight `87:2782` agar mencapai ambang kontras yang layak.
3. **Perbaiki geometri panah topbar (P1)** — pindahkan frame `87:2588`/vector `87:2589` ke dalam root dan frame induk, lalu verifikasi clipping.
4. **Rapikan kartu (P2/P3)** — samakan offset judul/deskripsi kartu 2 (`T-08`, pola hub Laporan; rujuk `Desktop - 14` `T-03`) serta pusat kotak ikon dan tombol panah (`T-09`; rujuk `Desktop - 14` `T-04`).
5. **Perbaiki modal logout (P2/P3)** — posisikan label `Tidak`/`Ya` di dalam dan di tengah tombol (`T-11`), selaraskan judul dan grup tombol ke pusat panel (`T-12`), dan evaluasi penggunaan `#facc16`/`#1d4ed7` di luar palet utama (§6.1).
6. **Rapikan sidebar dan topbar (P3)** — seragamkan x label, pitch vertikal, dan pusat ikon (`T-04`); sejajarkan highlight `Logout` terhadap label (`T-10`); verifikasi bleed sidebar/highlight (`T-03`), overlap logo (`T-06`), dan keselarasan topbar (`T-07`).
7. **Uji hidden fill dan overlay (P3)** — uji perilaku 22 hidden fill `#ffffff` (`T-05`) dan overlay `87:2778` dengan `BACKGROUND_BLUR` radius `10` pada renderer target.
8. **Konfirmasi konten (8 butir)** — selesaikan pertanyaan §9.2 sebelum desain dijadikan acuan final implementasi.

### 11.4 Kesimpulan status audit

- **Audit metadata: lengkap** — seluruh **91 node** (1 root + 55 child langsung + 35 internal) berhasil dibaca; identitas frame, fungsi halaman, hierarki, **21 teks**, warna, properti visual, overlay modal, geometri, dan kontras terhitung telah didokumentasikan. Total temuan metadata **12** (`T-01`–`T-12`).
- **Audit visual: belum lengkap** — belum ada pemeriksaan screenshot/render, sehingga **12 potensi visual** (`V-01`–`V-12`) serta dampak tampilan dari temuan `T-*` tetap berstatus potensi. Diperlukan verifikasi visual, terutama kelompok P1, sebelum desain dijadikan acuan final penyelarasan website.
- **Konten**: terdapat **8 butir** yang perlu konfirmasi konten (§9.2).
- **Read-only**: tidak ada perubahan pada desain Figma, source code aplikasi, database, maupun commit Git. Dokumentasi audit disimpan di `docs/audit-figma/desktop-15.md`.
