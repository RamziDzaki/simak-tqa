# Audit Desain Figma — Halaman Absensi Guru (Guru) (`Desktop - 28`)

> Audit dilakukan **read-only** menggunakan FigCraft pada channel **`design-1`**.
> File: **TQA Darussalam (Copy)** · Page: **Page 1** · Frame: **Desktop - 28** (`132:115`) · Tanggal audit: 2026-12-21 s.d. 2026-12-22.
> Tidak ada perubahan pada desain Figma, source code aplikasi, database, maupun Git.
> Pembacaan menggunakan `ping` dan `nodes(method: "get")`/`nodes(method: "get_batch")`. Screenshot/render visual belum diperiksa.
> Pemetaan bagian laporan: **A** = §1–2, **B** = §3, **C** = §4–5, **D** = §5, **E** = §6, **F** = §7, **G** = §8, **H** = §9.1, **I** = §10, **J** = §9.2.
> Konvensi koordinat: **root-local** (0..1440 × 0..1024) memakai `x`/`y` FigCraft apa adanya; anak GROUP **tidak** menambah offset GROUP, anak FRAME menambah posisi frame induknya.
> Rujukan halaman: `Desktop - 28` adalah halaman peran **Guru** (lima entri sidebar; menu aktif **Absensi Guru**) berupa **halaman penuh baru**: judul, heading, search, dan 3 kartu kelas dengan chip status. Pasangan kembar yang tercatat tetap hanya **Desktop - 16 & Desktop - 17**.

## 0. Langkah 0 — Rekonsiliasi Daftar Frame Page 1

Koneksi FigCraft channel **`design-1`** aktif (`connected: true`, latensi **3 ms** pada ping terakhir; 26 ms pada Tahap 1). Dokumen **TQA Darussalam (Copy)**, `Page 1` memiliki **32 frame top-level** bernama `Desktop - *`; seluruhnya berukuran **1440 × 1024**. Daftar frame mengacu pada `point.md` (Daftar 32 Frame Page 1); audit ini membaca hanya node target `132:115`.

| No | Nama Frame | Node ID | Ukuran | Status sebelum/setelah audit Desktop - 28 |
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
| 24 | Desktop - 28 | `132:115` | 1440×1024 | Diaudit di dokumen ini |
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
- Sudah diaudit sebelum dokumen ini: **23**.
- Setelah audit Desktop - 28: progres **24 dari 32 frame**.
- Frame berikutnya sesuai urutan Page 1: **Desktop - 29 (`132:242`)**.
- **Desktop - 8, Desktop - 12, Desktop - 20, dan Desktop - 26 tidak ditemukan** di Page 1.

## 1. Identitas Frame dan Status Koneksi FigCraft (A)

| Pemeriksaan | Hasil |
|---|---|
| Channel | `design-1` (`connected: true`) |
| Koneksi | Ping FigCraft `connected: true`, latensi **3 ms** (terakhir; 26 ms pada Tahap 1) |
| Dokumen | `TQA Darussalam (Copy)` |
| Page | `Page 1` |
| Node root | `132:115`, nama `Desktop - 28`, tipe `FRAME` |
| Posisi root di page | `x=9832`, `y=4615` |
| Ukuran root | `1440 × 1024 px` |
| Fill root | `#f9fafc`, visible, opacity 1 |
| Corner radius root | `0` |
| `clipsContent` root | `true` |
| Effects root | Tidak ada |
| `visible: false` | **0 node** |
| Hidden fill | **33 node** (`#ffffff`, `visible:false` pada 31 FRAME + 2 INSTANCE; root `132:115` tidak termasuk karena fill-nya `#f9fafc`) |
| Jumlah child langsung | **14 node** (5 `TEXT` + 9 non-teks) |
| Total node unik | **124 node** = 1 root + 14 child langsung + **109 internal** |
| Kedalaman maksimum | Level **4** di bawah root |
| Distribusi kedalaman | depth 0 = 1; depth 1 = 14; depth 2 = 59; depth 3 = 36; depth 4 = 14 |
| Node gagal diperoleh | **0 node** — seluruh 124 node berhasil dibaca |

Distribusi tipe seluruh 124 node:

| Tipe | Total | Root | Langsung root | Internal |
|---|---:|---:|---:|---:|
| `FRAME` | 32 | 1 | 4 | 27 |
| `VECTOR` | 52 | 0 | 0 | 52 |
| `TEXT` | 21 | 0 | 5 | 16 |
| `RECTANGLE` | 11 | 0 | 2 | 9 |
| `GROUP` | 6 | 0 | 2 | 4 |
| `INSTANCE` | 2 | 0 | 1 | 1 |
| **Total** | **124** | **1** | **14** | **109** |

- **0 node** `visible:false`; seluruh node visible true.
- Respons root **tidak** terdegradasi (`_degraded: false`); 0 subtree ter-truncate.
- Tidak ada `layoutMode`, `constraints`, `reactions`, `boundVariables`, atau referensi style yang dikembalikan untuk node mana pun.

## 2. Fungsi dan Isi Halaman (A)

`Desktop - 28` adalah halaman **Absensi Guru versi Guru**. Ini frame top-level penuh `1440×1024` dengan sidebar, topbar, divider, judul, heading, search, dan tiga kartu kelas. Berdasarkan data:

- **Peran pengguna**: Guru — `Guru` / `wellyzahra@gmail.com` di topbar (`132:152`) dan sidebar (`143:965`).
- **Lima entri sidebar**: `Dashboard` (`143:974`), `Jadwal Mengajar` (`143:980`), `Absensi Guru` (`143:981`), `Kelola Nilai` (`143:982`), `Logout` (`143:983`). Menu aktif: **Absensi Guru**, ditandai highlight `143:971` (345×71 di `(-9,492)`).
- **Judul halaman** `132:121`: `Kelas yang diampu`.
- **Heading** `132:165`: `Absensi Guru` / `Isi Absensi anda disini...`.
- **Search** `132:166` (963×57) + ikon `132:168` + placeholder `Cari Kelas...` (`132:167`).
- **Tiga kartu kelas** dalam `Group 18` (`140:1473`): `MUTAWASSIT A` (`140:1477`), `MUTAWASSIT B` (`140:1478`), `MUBTAD’I` (`140:1479`), masing-masing dengan jam `14.00 - 15.00` (`140:1498`-`140:1500`) dan chip status - `Sedang Berlangsung` (`140:1542`), `Selesai` (`140:1504`), `Belum Dimulai` (`140:1505`).
- **Tanpa modal, dropdown terbuka, empty/error/loading state, pagination, atau footer.** State UI statis default.
- **Bukan modal/state overlay**: seluruh 124 node dienumerasi; tidak ada scrim/backdrop atau container dialog. Ini halaman penuh baru dengan shell sidebar/topbar yang sama.

## 3. Struktur Layout dan Hierarki Node (B)

### 3.1 Fakta struktur

- Root `132:115` memiliki **14 child langsung**: `Group 25` sidebar (`143:959`), 5 elemen topbar (`132:151`, `132:152`, `132:153`, `132:155`, `132:156`), divider (`132:160`), 2 elemen heading (`132:161`, `132:165`), 3 elemen search (`132:166`, `132:167`, `132:168`), `Group 18` (`140:1473`), dan judul (`132:121`).
- **Tidak ada wrapper halaman**; posisi diatur manual. Sidebar berada di dalam GROUP `Group 25` (`143:959`, 380×1110 di `(-22,0)`).
- **21 node `TEXT`**: 5 child langsung root + 16 internal.
- **`Group 25` (`143:959`)**: GROUP 380×1110; total **32 node termasuk dirinya** (18 child langsung + 13 descendant).
- **`Group 18` (`140:1473`)**: GROUP 963×406; total **69 node termasuk dirinya** (34 child langsung + 34 descendant).
- **2 INSTANCE**: `132:155` (49×48) dan `143:961` (61×55), keduanya `qlementine-icons:user-16`.
- **6 GROUP**: `143:959` (Group 25), `140:1473` (Group 18), `132:157` (26.67×33.33), `140:1519`/`140:1525`/`140:1531` (13.49×14.76).
- **40 node yang memiliki child** (dari 124 node).
- **33 hidden fill** `#ffffff` (31 FRAME + 2 INSTANCE).
- Tidak ada Auto Layout, constraints, reactions, atau boundVariables yang dikembalikan.

### 3.2 Pengelompokan konseptual node

| Kelompok | Child langsung root | Internal | Total node |
|---|---:|---:|---:|
| Root frame | - | 0 | 1 |
| Sidebar `Group 25` | 1 | 31 | 32 |
| Topbar/header | 5 | 6 | 11 |
| Divider | 1 | 0 | 1 |
| Heading (ikon + teks) | 2 | 3 | 5 |
| Search (box, teks, ikon) | 3 | 1 | 4 |
| Kartu kelas `Group 18` | 1 | 68 | 69 |
| Judul | 1 | 0 | 1 |
| **Total** | **14** | **109** | **124** |

### 3.3 Pohon hierarki ringkas

```text
Desktop - 28 (132:115, FRAME 1440×1024, clipsContent:true, 14 child langsung)
├─ Group 25 (143:959, GROUP 380×1110 at -22,0; 18 child + 13 descendant):
│  143:960 RECT bg sidebar; 143:971 RECT highlight; 143:962 FRAME logo (→143:963);
│  143:968 RECT image; 143:961 INSTANCE user (+2); 143:966 FRAME hamburger (→143:967);
│  7 TEXT brand/akun/menu; 143:975, 143:984, 143:986, 143:989 FRAME ikon; 143:992 VECTOR Absensi
├─ Topbar: 132:151 TEXT tanggal; 132:152 TEXT akun; 132:155 INSTANCE user (+2);
│  132:156 FRAME bell (→132:157 GROUP →2); 132:153 FRAME panah (→132:154 VECTOR)
├─ Divider: 132:160 RECT 1082×2
├─ Heading: 132:161 FRAME ikon 99×99 (→132:162 FRAME 82.5, 132:163); 132:165 TEXT
├─ Search: 132:166 RECT box; 132:168 FRAME ikon; 132:167 TEXT
├─ Group 18 (140:1473, GROUP 963×406; 34 child):
│  3 kartu putih 140:1474/140:1475/140:1476 963×130; 3 TEXT kartu; 3 lingkaran 85×85;
│  3 conference 55×55 (140:1496 langsung; 140:1486 di 140:1484; 140:1494 di 140:1492);
│  3 conference 18×18; 3 panah 23×46 (→vector); 3 titik 9×9; 3 kalender 18×18;
│  3 storage 16×16; 3 chip 180×30; 3 teks status; 3 teks jam
└─ Judul: 132:121 TEXT 376×52
```

## 4. Inventaris Komponen Non-Teks (103 Node) (C)

> Seluruh **21 node `TEXT`** dirinci pada §5. Bagian ini memuat **103 node non-teks** = root 1 + 9 child langsung non-teks + 93 internal.

### 4.1 INSTANCE (2)

| Node ID | Nama komponen | Ukuran | Induk | Child |
|---|---|---|---|---|
| `132:155` | qlementine-icons:user-16 | 49×48 | `132:115` | 2 |
| `143:961` | qlementine-icons:user-16 | 61×55 | `143:959` | 2 |

### 4.2 FRAME (32 - termasuk root)

| Node ID | Nama | Ukuran | Induk | Child |
|---|---|---|---|---|
| `132:115` | Desktop - 28 | 1440×1024 | - | 14 |
| `132:153` | weui:arrow-outlined | 23×46 | `132:115` | 1 |
| `132:156` | akar-icons:bell | 40×40 | `132:115` | 1 |
| `132:161` | icon-park-solid:round | 99×99 | `132:115` | 2 |
| `132:168` | basil:search-outline | 41×41 | `132:115` | 1 |
| `140:1480` | icon-park-solid:round | 85×85 | `140:1473` | 1 |
| `140:1482` | fluent:conference-room-16-filled | 18×18 | `140:1473` | 1 |
| `140:1484` | icon-park-solid:round | 85×85 | `140:1473` | 2 |
| `140:1486` | fluent:conference-room-16-filled | 55×55 | `140:1484` | 1 |
| `140:1488` | fluent:conference-room-16-filled | 18×18 | `140:1473` | 1 |
| `140:1490` | fluent:conference-room-16-filled | 18×18 | `140:1473` | 1 |
| `140:1492` | icon-park-solid:round | 85×85 | `140:1473` | 2 |
| `140:1494` | fluent:conference-room-16-filled | 55×55 | `140:1492` | 1 |
| `140:1496` | fluent:conference-room-16-filled | 55×55 | `140:1473` | 1 |
| `140:1506` | weui:arrow-outlined | 23×46 | `140:1473` | 1 |
| `140:1508` | weui:arrow-outlined | 23×46 | `140:1473` | 1 |
| `140:1510` | weui:arrow-outlined | 23×46 | `140:1473` | 1 |
| `140:1512` | icon-park-solid:round | 9×9 | `140:1473` | 1 |
| `140:1514` | icon-park-solid:round | 9×9 | `140:1473` | 1 |
| `140:1516` | icon-park-solid:round | 9×9 | `140:1473` | 1 |
| `140:1518` | andrsrxn:calendar-days | 18×18 | `140:1473` | 1 |
| `140:1524` | andrsrxn:calendar-days | 18×18 | `140:1473` | 1 |
| `140:1530` | andrsrxn:calendar-days | 18×18 | `140:1473` | 1 |
| `140:1536` | eos-icons:storage-class | 16×16 | `140:1473` | 1 |
| `140:1538` | eos-icons:storage-class | 16×16 | `140:1473` | 1 |
| `140:1540` | eos-icons:storage-class | 16×16 | `140:1473` | 1 |
| `143:962` | icon-park-solid:round | 69×69 | `143:959` | 1 |
| `143:966` | lucide:text-align-justify | 54×54 | `143:959` | 1 |
| `143:975` | boxicons:dashboard-alt-filled | 46×46 | `143:959` | 4 |
| `143:984` | fluent:calendar-agenda-clock-16-regular | 47×47 | `143:959` | 1 |
| `143:986` | carbon:report | 45×45 | `143:959` | 2 |
| `143:989` | basil:logout-solid | 37×37 | `143:959` | 2 |

**Tidak ada FRAME tanpa child** di frame ini.

### 4.3 GROUP (6)

| Node ID | Nama | Ukuran | Induk | Child |
|---|---|---|---|---|
| `132:157` | Group | 26.67×33.33 | `132:156` | 2 |
| `140:1473` | Group 18 | 963×406 | `132:115` | 34 |
| `140:1519` | Group | 13.49×14.76 | `140:1518` | 4 |
| `140:1525` | Group | 13.49×14.76 | `140:1524` | 4 |
| `140:1531` | Group | 13.49×14.76 | `140:1530` | 4 |
| `143:959` | Group 25 | 380×1110 | `132:115` | 18 |

### 4.4 Hidden fill #ffffff: 33 node (31 FRAME + 2 INSTANCE)

- FRAME (31): `132:153, 132:156, 132:161, 132:168, 140:1480, 140:1482, 140:1484, 140:1486, 140:1488, 140:1490, 140:1492, 140:1494, 140:1496, 140:1506, 140:1508, 140:1510, 140:1512, 140:1514, 140:1516, 140:1518, 140:1524, 140:1530, 140:1536, 140:1538, 140:1540, 143:962, 143:966, 143:975, 143:984, 143:986, 143:989`
- INSTANCE (2): `132:155, 143:961`
- Root `132:115` tidak termasuk (fill `#f9fafc`).

### 4.5 Khusus `Group 18` (140:1473) - 34 anak langsung

3 kartu putih 963×130 (`140:1474`, `140:1475`, `140:1476` di y 376/514/652) · 3 teks kartu 286×101 · 3 lingkaran 85×85 · 3 conference 55×55 (1 langsung `140:1496`, 2 bersarang `140:1486` di `140:1484` dan `140:1494` di `140:1492`) · 3 conference 18×18 · 3 panah 23×46 · 3 titik 9×9 · 3 kalender 18×18 · 3 storage 16×16 · 3 chip 180×30 · 3 teks status · 3 teks jam.

## 5. Tipografi dan Seluruh Teks (21 Node `TEXT`) (D)

### 5.1 Aturan global seluruh 21 teks

- **Font family**: Poppins untuk 17 teks - **SemiBold 16**, **Medium 1**; **4 teks tidak mengembalikan `fontName`** (`132:165`, `140:1477`, `140:1478`, `140:1479`).
- **Font size**: 11 (3), 15 (3), 16 (1), 21 (5), 24 (1), 25 (2); **tidak dikembalikan (6)**: `132:152`, `132:165`, `140:1477`, `140:1478`, `140:1479`, `143:965`.
- **Line height**: `AUTO` untuk **21 teks** (tidak ada PIXELS); tidak tersedia **0**.
- **Letter spacing**: `PERCENT 0` untuk **21 teks**.
- **Text auto resize**: `NONE` untuk **17 teks**; `HEIGHT` untuk **4 teks** (`132:165`, `140:1477`, `140:1478`, `140:1479`).
- **Alignment**: `textAlign` **tidak dikembalikan untuk 21/21 teks**.
- **Fill teks**: `#182433` (10), `#ffffff` (7), `#647182` (1), `#465362` (1), `#fbbc05` (1), `#1d4ed8` (1); seluruh teks visible, opacity 1.
- Bounding box adalah text box/line box metadata, **bukan** batas glyph aktual.
- Total karakter seluruh teks: **520**.

### 5.2 Seluruh teks (koordinat root-local)

**Judul, heading, search, topbar (5 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Box (x,y; W×H) | Kar. |
|---:|---|---|---|---|---:|
| 1 | `132:121` | `Kelas yang diampu` | SemiBold 25; `#182433` | (420,247); 376×52 | 17 |
| 2 | `132:151` | `Kamis, 15 Oktober  2026` | SemiBold 24; `#182433` | (393,47); 297×38 | 23 |
| 3 | `132:152` | `Guru`<br>`wellyzahra@gmail.com` | SemiBold; size —; `#182433` | (1152,26); 218×79 | 25 |
| 4 | `132:165` | `Absensi Guru`<br>`Isi Absensi anda disini...` | font/size —; `#182433` | (493,137); 487×78 | 39 |
| 5 | `132:167` | `Cari Kelas...` | Medium 16; `#647182` | (508,314); 181×23 | 13 |

**Kartu kelas (9 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Box | Kar. |
|---:|---|---|---|---|---:|
| 6 | `140:1477` | `MUTAWASSIT A`<br>`        Senin, 6 Okt 2026`<br>`        Tafsir`<br>`        R1 (Dalam Masjid)` | font/size —; `#182433` | (545,391); 286×101 | 79 |
| 7 | `140:1478` | `MUTAWASSIT B`<br>`        Selasa, 6 Okt 2026`<br>`        Tafsir`<br>`        R1 (Dalam Masjid)` | font/size —; `#182433` | (548,529); 286×101 | 80 |
| 8 | `140:1479` | `MUBTAD’I`<br>`        Rabu, 6 Okt 2026`<br>`        Tafsir`<br>`        R1 (Dalam Masjid)` | font/size —; `#182433` | (552,669); 286×101 | 74 |
| 9 | `140:1498` | `14.00 - 15.00` | SemiBold 15; `#182433` | (1162,407); 106×15 | 13 |
| 10 | `140:1499` | `14.00 - 15.00` | SemiBold 15; `#182433` | (1162,542); 106×15 | 13 |
| 11 | `140:1500` | `14.00 - 15.00` | SemiBold 15; `#182433` | (1166,684); 106×15 | 13 |
| 12 | `140:1542` | `Sedang Berlangsung` | SemiBold 11; `#1d4ed8` | (1162,442); 123×17 | 18 |
| 13 | `140:1504` | `Selesai` | SemiBold 11; `#465362` | (1196,581); 85×17 | 7 |
| 14 | `140:1505` | `Belum Dimulai` | SemiBold 11; `#fbbc05` | (1183,724); 85×17 | 13 |

**Sidebar (7 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Box | Kar. |
|---:|---|---|---|---|---:|
| 15 | `143:964` | `TQA Darussalam` | SemiBold 25; `#ffffff` | (84,209); 246×52 | 14 |
| 16 | `143:965` | `Guru`<br>`wellyzahra@gmail.com` | SemiBold; size —; `#ffffff` | (112,264); 218×79 | 25 |
| 17 | `143:974` | `Dashboard` | SemiBold 21; `#ffffff` | (108,366); 246×52 | 9 |
| 18 | `143:980` | `Jadwal Mengajar` | SemiBold 21; `#ffffff` | (110,442); 246×52 | 15 |
| 19 | `143:981` | `Absensi Guru` | SemiBold 21; `#ffffff` | (112,511); 246×52 | 12 |
| 20 | `143:982` | `Kelola Nilai` | SemiBold 21; `#ffffff` | (110,584); 246×52 | 12 |
| 21 | `143:983` | `Logout` | SemiBold 21; `#ffffff` | (110,650); 246×52 | 6 |

### 5.3 Ringkasan teks

| Font | Jumlah | Ukuran | Jumlah | Warna | Jumlah |
|---|---|---|---|---|---|
| Poppins SemiBold | 16 | 11 | 3 | #182433 | 10 |
| Poppins Medium | 1 | 15 | 3 | #ffffff | 7 |
| Tidak tersedia | 4 (132:165, 140:1477, 140:1478, 140:1479) | 16 | 1 | #647182 | 1 |
| | | 21 | 5 | #465362 | 1 |
| | | 24 | 1 | #fbbc05 | 1 |
| | | 25 | 2 | #1d4ed8 | 1 |
| | | Tidak tersedia | 6 (132:152, 132:165, 140:1477, 140:1478, 140:1479, 143:965) | | |

### Verifikasi konsistensi

- 5 + 9 + 7 = **21 teks** = 21 node TEXT (5 langsung root + 16 internal).
- Total karakter = **520** = totalChars.
- 1 root + 14 child langsung + 109 internal = **124** = jumlah kolom Total distribusi tipe = jumlah seluruh bucket kedalaman (1+14+59+36+14).

## 6. Warna dan Seluruh Properti Visual (E)

### 6.1 Fill dan palet warna

| Warna / tipe fill | Total | Visible | Hidden |
|---|---:|---:|---:|
| `#ffffff` | 57 | 24 | 33 |
| `#465362` | 13 | 13 | 0 |
| `#182433` | 10 | 10 | 0 |
| `#0c6b53` | 7 | 7 | 0 |
| `#000000` | 6 | 6 | 0 |
| `#e5f4f1` | 4 | 4 | 0 |
| `#fbbc05` | 2 | 2 | 0 |
| `#1d4ed8` | 2 | 2 | 0 |
| `#f9fafc` | 1 | 1 | 0 |
| `#dce2e7` | 1 | 1 | 0 |
| `#647182` | 1 | 1 | 0 |
| `#e4efff` | 1 | 1 | 0 |
| `#eef1f4` | 1 | 1 | 0 |
| `#fef3c7` | 1 | 1 | 0 |
| `#2dd4c0` | 1 | 1 | 0 |
| **Total SOLID** | **108** | | |
| IMAGE (`143:968`) | **1** | 1 | 0 |
| **Total fill** | **109** | | |

- `#2dd4c0` termasuk palet utama (highlight `143:971`).
- Warna di luar palet dominan: chip status (`#e4efff`, `#eef1f4`, `#fef3c7`, `#1d4ed8`, `#fbbc05`), `#e5f4f1`, `#647182`, `#000000`, shadow `#61b55c80`.

### 6.2 Stroke, radius, shadow, dan effects

- **Stroke (17 entri)**: `#465362` w2 `132:158`, `132:159`; `#dce2e7` w1 `132:166`, `140:1474`-`140:1476`; `#465362` w1.5 `140:1521`-`140:1523`, `140:1527`-`140:1529`, `140:1533`-`140:1535`; `#ffffff` w2 `143:963`; `#ffffff` w5 `143:967`.
- **Radius**: **124 node** = `0` (88) + `5` (2) + `10` (1) + `20` (3) + `30` (3) + **tanpa atribut** (27).
- **Shadow**: `DROP_SHADOW` r4 `#61b55c80` opacity 0.5 offset (0,4) pada **3 node**: `140:1474`, `140:1475`, `140:1476`.
- **Opacity non-1**: node `140:1520`, `140:1526`, `140:1532` = **0.2** (vector di grup ikon kalender); paint opacity non-1: tidak ada.
- Tidak ada `layoutMode`, `constraints`, `reactions`, `boundVariables`, atau referensi style yang dikembalikan.

### 6.3 Kontras terhitung dari HEX metadata

| Pasangan | Rasio | Konteks |
|---|---:|---|
| `#ffffff` / `#2dd4c0` | **1.86:1** | highlight menu aktif `143:971`, label `143:981` - **gagal** 3:1/4.5:1 |
| `#1d4ed8` / `#e4efff` | 5.77:1 | `Sedang Berlangsung` `140:1542` di chip `140:1501` |
| `#465362` / `#eef1f4` | 6.93:1 | `Selesai` `140:1504` di chip `140:1502` |
| `#fbbc05` / `#fef3c7` | **1.53:1** | `Belum Dimulai` `140:1505` di chip `140:1503` - **gagal AA** untuk 11px SemiBold |
| `#647182` / `#ffffff` | 4.97:1 | search `132:167` di box `132:166` |

### 6.4 Perbandingan palet status dengan frame sebelumnya

| Status | Frame ini | Pembanding |
|---|---|---|
| Berlangsung | **#e4efff / #1d4ed8** (`140:1501`/`140:1542`) | Desktop - 22 #e4efff/#1d4ed8 - **sama**; Desktop - 19/21 #ecfff2/#0c6b53 atau #e6f8ec/#096147; admin 10/16/18 #e6f8ec/#096147 |
| Belum Dimulai | **#fef3c7 / #fbbc05** (`140:1503`/`140:1505`) | Desktop - 22 #fef3c7/#fbbc05 - **sama**; Desktop - 19/21 #fee2e2/#ea4335 |
| Selesai | **#eef1f4 / #465362** (`140:1502`/`140:1504`) | Desktop - 22 dan Desktop - 24 - **sama** |

Kesimpulan data: kombinasi chip frame ini **identik dengan Desktop - 22**, berbeda dari Desktop - 19/21 (Berlangsung hijau) dan Desktop - 24 (Hadir #096147/#e6f8ec).

### Verifikasi konsistensi

- Fill: 15 warna = **108 solid** + 1 IMAGE = 109.
- Radius: 88+2+1+3+3+27 = **124** = jumlah node.
- INSTANCE 2, GROUP 6, FRAME 32 = distribusi tipe Tahap 1.
- Hidden fill 33 = 31 FRAME + 2 INSTANCE.
- Teks: 21 AUTO; 17 NONE + 4 HEIGHT = 21.
- Stroke: 2+4+9+1+1 = 17.

## 7. Posisi, Ukuran, Alignment, dan Overflow (F)

**Rumus konversi (satu kalimat):** root-local(n) = x/y FigCraft apa adanya + offset ancestor FRAME/INSTANCE saja (GROUP dilewati) - terbukti `Group 25` `143:959` di `(-22,0)` sama dengan anak pertamanya `143:960` di `(-22,0)`; tidak ada container FRAME di jalur teks yang diaudit; halaman = (9832 + x, 4615 + y).

### 7.1 Sidebar (`Group 25` 143:959)
- Latar `143:960`: `(-22,0)` 380×1110 → keluar root **kiri 22, bawah 86**.
- Highlight `143:971`: `(-9,492)` 345×71 → keluar kiri **9**.
- Label aktif `Absensi Guru` `143:981`: `(112,511)` 246×52 → kanan **358** vs highlight kanan **336** = overflow **22 px**; bawah 563 = 563 → **0**; pusat **dx 71.5, dy 9.5**.
- Pitch 5 label (y 366/442/511/584/650): **76/69/73/66**.
- Ikon menu: `143:975` 46×46 pusat (57,382) dCy **-10** · `143:984` 47×47 (56.5,453.5) **-14.5** · `143:992` 40×40 (61,525) **-12** · `143:986` 45×45 (58.5,600.5) **-9.5** · `143:989` 37×37 (57.5,664.5) **-11.5**.

### 7.2 Logo
- Frame `143:962`: `(133,138)` 69×69; image `143:968`: `(119,131)` 98×63 → overlap **69×56** (x 133-202, y 138-194).
- Hamburger `143:966`: `(20,46)` 54×54; vector `143:967`: `(26.75,57.25)` 40.5×31.5.

### 7.3 Topbar
- Pusat y: user `132:155` 57 · bell `132:156` 58 · akun `132:152` 65.5 · tanggal `132:151` 66 · panah `132:153` 71 → rentang **14 px**.
- Panah `132:153`: `(1425,48)` 23×46 → kanan 1448, **keluar root 8 px**; vector `132:154`: melewati frame **9.0465/14.2983**, keluar root **17.046**.

### 7.4 Divider, judul, heading, search
- Divider `132:160`: `(358,115)` 1082×2 → tepi kanan **1440** (tepat).
- Judul `132:121`: `(420,247)` 376×52.
- Heading: ikon `132:161` `(393,130)` 99×99 (inner `132:162` 82.5×82.5 di (401.25,138.25)); teks `132:165` `(493,137)` 487×78 → gap x **1 px**, overlap y **78** (x tidak beririsan → bbox overlap 0×78).
- Search: box `132:166` `(416,299)` 963×57; ikon `132:168` `(435,305)` 41×41 (padding kiri **19**); teks `132:167` `(508,314)` 181×23 (padding kiri **92**).

### 7.5 Group 18 (140:1473, 963×406)
- Posisi `(416,376)`; 3 kartu putih 963×130 di y **376/514/652** → gap **8/8**; `3×130 + 2×8 = 406` (bukan 16).
- Teks kartu 286×101: margin atas **15/15/17**, bawah **14/14/12**, kanan **548/545/541**.
- Lingkaran 85×85: `140:1480` (442,400) · `140:1484` (441,542) · `140:1492` (442,678).
- Conference 55×55: `140:1496` (458,414) **induk GROUP 140:1473 langsung**; `140:1486` (456,560) induk FRAME `140:1484`; `140:1494` (457,696) induk FRAME `140:1492` → **2 bersarang, 1 langsung**.
- Conference 18×18: `140:1482` (545,469) · `140:1490` (550,607) · `140:1488` (553,747).
- Panah 23×46: `140:1506` `(1328,412)` · `140:1508` `(1323,549)` · `140:1510` `(1323,691)` → pitch **137/142**, x **1328 vs 1323 (5 px)**.
- Titik 9×9: `140:1512` (1141,446) · `140:1514` (1174,586) · `140:1516` (1158,728).
- Kalender 18×18: `140:1518` (543,423) · `140:1530` (548,559) · `140:1524` (552,699).
- Storage 16×16: `140:1536` (545,447) · `140:1540` (550,587) · `140:1538` (554,723).
- Chip 180×30: `140:1501` `(1121,436)` · `140:1502` `(1121,574)` · `140:1503` `(1121,715)` → pitch **138/141** (chip 3 bergeser 3 px).
- Teks status di dalam chip: `140:1542` (1162,442) · `140:1504` (1196,581) · `140:1505` (1183,724) → containment **true**, overflow kanan/bawah **0/0**, Δ pusat **dx 12.5/27.5/14.5, dy -0.5/0.5/2.5**.
- Jam 106×15: `140:1498` (1162,407) · `140:1499` (1162,542) · `140:1500` (1166,684) → **35/39/40 px** di atas teks status.
- Kartu tidak keluar root (kanan 1379, bawah 782).

### 7.6 Cek overflow panah 23×46

| Panah | Posisi | Vector | Overflow frame (kanan/bawah) |
|---|---|---|---|
| 132:153 (topbar) | (1425,48) | 132:154 | 9.0465 / 14.2983 |
| 140:1506 | (1328,412) | 140:1507 | 9.0465 / 14.2983 |
| 140:1508 | (1323,549) | 140:1509 | 9.0465 / 14.2983 |
| 140:1510 | (1323,691) | 140:1511 | 9.0465 / 14.2983 |

Varian 18×36 tidak ada di frame ini.

### 7.7 Konteks stroke `#465362` w2
- `132:158`: VECTOR 26.67×28.33 di `(1016.67,46.33)`, induk `132:157` GROUP 26.67×33.33 (di dalam bell `132:156`).
- `132:159`: VECTOR 6.67×5 di `(1026.67,41.33)`, induk sama.

### 7.8 Jarak dan batas root
- Divider 117 → heading 130: **13**; heading bawah 229 → search 299: **70**; search bawah 356 → Group 18 376: **20**; Group 18 bawah 782 → root: **242**.
- Margin kanan: Group 18 **61 px** (1379), search **61 px** (1379).
- Keluar root: sidebar kiri 22/bawah 86; highlight kiri 9; panah topbar kanan 8 (vector 17.046).

## 8. Temuan Terkonfirmasi dari Metadata (13 Temuan) (G)

Seluruh overlap/overflow di bawah adalah **geometri bounding box metadata**. Total temuan **Desktop - 28 = 13** (`T-01`–`T-13`; **P1 = 1, P2 = 4, P3 = 8**); padanan potensi visual di §9.1.

**Konfirmasi 11 pola sistemik:**

| Pola | Ada? | Node ID / angka | Prio |
|---|---|---|---|
| 1. Panah topbar ter-clip | **ADA** (T-02) | `132:153`/`132:154`; frame keluar root 8; vector 9.0465/14.2983, root 17.046 | P2 |
| 2. Highlight menu aktif 1.86:1 | **ADA** (T-01) | `143:971`/`143:981`; 1.86:1; kanan 22/bawah 0; dx 71.5/dy 9.5 | P1 |
| 3. Sidebar/highlight keluar root | **ADA** (T-04) | `143:960` kiri 22/bawah 86; `143:971` kiri 9 | P2 |
| 4. Ikon sidebar tidak seragam | **ADA** (T-06) | ukuran 37-47; pusat x 56.5-61 (rentang 4.5); pitch 66-76; dCy 9.5-14.5 | P3 |
| 5. Hidden fill putih | **ADA** (T-07) | 33 node (31 FRAME + 2 INSTANCE) | P3 |
| 6. Logo image + frame overlap | **ADA** (T-08) | `143:962`/`143:968`; overlap **69×56** | P3 |
| 7. Topbar tidak sejajar vertikal | **ADA** (T-09) | pusat y 57-71, rentang 14 | P3 |
| 8. Vector panah melewati frame induk | **ADA** (T-03) | 23×46 ×4 (`132:154`, `140:1507`, `140:1509`, `140:1511`): 9.0465/14.2983; 18×36 tidak ada | P2 |
| 9. Divider tabel keluar kartu | **-** | tidak ada divider tabel; divider header `132:160` berakhir tepat 1440 | - |
| 10. Pagination kotak duplikat/kosong | **-** | tidak ada node pagination di 124 node | - |
| 11. Palet status tidak konsisten | **ADA** (T-10) | chip identik Desktop - 22 (`#e4efff`/`#1d4ed8`, `#fef3c7`/`#fbbc05`, `#eef1f4`/`#465362`) tetapi berbeda dari Desktop - 19/21 (`#ecfff2`/`#0c6b53`) dan Desktop - 24 (`#096147`/`#e6f8ec`) | P3 |

| ID | Prio | Temuan | Bukti Node ID dan angka |
|---|---|---|---|
| T-01 | **P1** | Highlight menu aktif 1.86:1; label melewati highlight 22 px. *(pola 2)* | `143:971` #2dd4c0 345×71; `143:981` putih 246×52; **1.86:1**; kanan **22**, bawah 0; dx 71.5/dy 9.5. |
| T-02 | **P2** | Panah topbar keluar root. *(pola 1)* | `132:153` kanan 1448 (**8**); `132:154` root 17.046; frame clips true. |
| T-03 | **P2** | Vector panah melewati frame induk. *(pola 8)* | `132:154`, `140:1507`, `140:1509`, `140:1511` vs frame 23×46: **9.0465/14.2983**. |
| T-04 | **P2** | Sidebar/highlight keluar root. *(pola 3)* | `143:960` 380×1110 di (-22,0) → kiri **22**, bawah **86**; `143:971` kiri **9**; root clip true. |
| T-05 | **P2** | Kontras `Belum Dimulai` 1.53:1. *(baru)* | `140:1505` #fbbc05 di chip `140:1503` #fef3c7; 11px SemiBold → **gagal AA** (4.5:1). |
| T-06 | **P3** | Ikon/label sidebar tidak seragam. *(pola 4)* | 46/47/40/45/37; pusat x rentang 4.5; pitch 76/69/73/66; dCy 9.5-14.5. |
| T-07 | **P3** | 33 hidden fill #ffffff. *(pola 5)* | 31 FRAME + 2 INSTANCE (ID Tahap 2); root tidak termasuk. |
| T-08 | **P3** | Logo image dan frame beririsan. *(pola 6)* | overlap **69×56** (`143:962` vs `143:968`). |
| T-09 | **P3** | Topbar tidak sejajar vertikal. *(pola 7)* | pusat y 57/58/65.5/66/71; rentang **14**. |
| T-10 | **P3** | Palet status tidak konsisten antar frame. *(pola 11)* | `#e4efff`/`#1d4ed8` (140:1501/140:1542), `#fef3c7`/`#fbbc05` (140:1503/140:1505), `#eef1f4`/`#465362` (140:1502/140:1504) - identik Desktop - 22, beda dari Desktop - 19/21 dan Desktop - 24. |
| T-11 | **P3** | Struktur conference 55×55 tidak konsisten. *(baru)* | `140:1496` (458,414) induk **GROUP 140:1473**; `140:1486` (456,560) induk **FRAME 140:1484**; `140:1494` (457,696) induk **FRAME 140:1492** - 2 bersarang vs 1 langsung. |
| T-12 | **P3** | Chip status kartu 3 bergeser. *(baru)* | Chip y `436/574/715` → pitch **138/141** (selisih **3 px**); chip 180×30 di x 1121 seragam. |
| T-13 | **P3** | Posisi elemen antar 3 kartu tidak identik. *(baru)* | Teks x **545/548/552** (7 px); jam x **1162/1162/1166**; panah x **1328/1323/1323** (5 px) pitch **137/142**; margin bawah teks **14/14/12**. |

**Rekap prioritas T: P1 = 1 (T-01); P2 = 4 (T-02-T-05); P3 = 8 (T-06-T-13). Total 13.**

### Verifikasi konsistensi
- Pola: 9 ADA + 2 "-" = 11.
- T: 1 + 4 + 8 = 13 = jumlah baris tabel T.
- Panah 23×46: 4 frame, 4 vector, semua overflow 9.0465/14.2983.
- Kartu: 3×130 + 2×8 = 406 = tinggi Group 18.

## 9. Potensi Masalah Visual dan Konfirmasi Konten (H, J)

### 9.1 Potensi Masalah Visual yang Belum Diverifikasi (13 Potensi) (H)

> Seluruh butir adalah potensi dari metadata/geometri bounding box, **bukan** hasil inspeksi render.

| ID | T | Prio | Potensi masalah visual | Belum terverifikasi karena |
|---|---|---|---|---|
| V-01 | T-01 | **P1** | Label `Absensi Guru` pudar di highlight teal (1.86:1) dan keluar highlight 22 px kanan | Tidak ada render; overlap bbox bukan bukti glyph bertabrakan |
| V-02 | T-02 | **P2** | Panah topbar tampak terpotong: **frame** `132:153` berakhir 8 px di luar root | Clipping piksel belum diperiksa; butir ini hanya posisi frame terhadap root |
| V-03 | T-03 | **P2** | Ujung vector panah tampak ter-clip: `132:154` (dan `140:1507/1509/1511`) 9.0465/14.2983 - node 132:154 sama dengan V-02 tetapi aspek berbeda (vector vs frame) | Clipping vector belum diperiksa |
| V-04 | T-04 | **P2** | Tepi kiri/bawah sidebar (22/86) dan kiri highlight (9) tampak terpotong | Hasil potongan butuh render |
| V-05 | T-05 | **P2** | `Belum Dimulai` kuning di chip krem tampak hampir tak terbaca (1.53:1) | Persepsi keterbacaan butuh render; rasio dihitung dari hex solid |
| V-06 | T-06 | **P3** | Ikon menu sidebar tampak tidak membentuk kolom seragam | Kesejajaran optis belum diperiksa |
| V-07 | T-07 | **P3** | 33 hidden fill putih berpotensi muncul sebagai kotak putih saat render atau ekspor; belum terverifikasi | Perilaku renderer terhadap fill `visible:false` belum diuji |
| V-08 | T-08 | **P3** | Logo tampak ganda/bergeser (overlap 69×56) | Isi IMAGE `143:968` tidak tersedia; render belum diperiksa |
| V-09 | T-09 | **P3** | Item topbar tampak tidak sejajar vertikal (pusat y 57-71) | Persepsi optis butuh render |
| V-10 | T-10 | **P3** | Palet status tampak berbeda antar layar (chip identik Desktop - 22, beda dari Desktop - 19/21 dan Desktop - 24) | Perbandingan render lintas layar belum dilakukan |
| V-11 | T-11 | **P3** | Conference 55×55 yang bersarang vs langsung berpotensi tampil berbeda (z-order/ekspor) | Struktur induk terverifikasi, tetapi hasil tampilan belum diperiksa |
| V-12 | T-12 | **P3** | Chip status kartu 3 berpotensi tampak 3 px lebih rendah | Selisih kecil; render belum diperiksa |
| V-13 | T-13 | **P3** | Tiga kartu berpotensi tampak tidak sejajar secara optis (teks x 545/548/552; panah x 1328/1323/1323 pitch 137/142) | Selisih 3-7 px kecil; render belum diperiksa |

**Rekap prioritas V: P1 = 1 (V-01); P2 = 4 (V-02-V-05); P3 = 8 (V-06-V-13). Total 13.**

### 9.2 Perlu Konfirmasi Konten (7 Butir: J.1–J.7) (J)

#### J.1 Hari vs tanggal
- Topbar `Kamis, 15 Oktober  2026` (`132:151`): 15 Okt 2026 = **Kamis** - konsisten.
- Tiga kartu: `Senin, 6 Okt 2026` (`140:1477`), `Selasa, 6 Okt 2026` (`140:1478`), `Rabu, 6 Okt 2026` (`140:1479`). Kalender: **6 Okt 2026 = Selasa** → hanya kartu 2 cocok; kartu 1 dan 3 **kontradiksi konten**.
- Konfirmasi: hari mana yang benar per kartu.

#### J.2 Duplikat
- Tiga kartu semua bertanggal **6 Okt 2026**; tiga teks jam identik `14.00 - 15.00` (`140:1498/1499/1500`); tiga teks `Tafsir` dan tiga `R1 (Dalam Masjid)` (di dalam `140:1477/1478/1479`).
- Konfirmasi: data dummy atau kesalahan.

#### J.3 Bentrok jadwal
- Tiga kelas berbeda (`MUTAWASSIT A`, `MUTAWASSIT B`, `MUBTAD’I`) semuanya **6 Okt 2026, 14.00-15.00, Tafsir, R1 (Dalam Masjid)** - potensi bentrok ruang dan waktu. Konfirmasi apakah disengaja pada data contoh.

#### J.4 Typo/karakter khusus
- `MUBTAD’I` memakai apostrof tipografis **U+2019** (`140:1479`).
- Indentasi **8 spasi** pada baris 2-4 teks kartu (`140:1477/1478/1479`).
- `Kamis, 15 Oktober  2026` - spasi ganda (`132:151`).
- `Cari Kelas...` - titik tiga literal (`132:167`).
- `Isi Absensi anda disini...` - huruf kecil `anda` dan `disini` (`132:165`).

#### J.5 Akun
- `Guru\nwellyzahra@gmail.com` di topbar `132:152` dan sidebar `143:965` - **konsisten** (teks identik 25 karakter; warna #182433 vs #ffffff).

#### J.6 State UI
- Status: **Sedang Berlangsung** (`140:1542`), **Selesai** (`140:1504`), **Belum Dimulai** (`140:1505`) - 3 status.
- Panah di kartu (`140:1506/1508/1510`): satu state statis - tidak ada hover/disabled/pressed, tidak ada `visible:false`; tidak ada state kosong di data.

#### J.7 Ruang kosong
- Sidebar kiri **22**, bawah **86**; highlight kiri **9**; panah topbar kanan **8**; margin kanan `Group 18` **61** (1379) dan search **61** (1379); `Group 18` bawah 782 → root **242 px**.

**Verifikasi konsistensi:** 13 T (P1=1, P2=4, P3=8) ↔ 13 V (P1=1, P2=4, P3=8) ↔ 7 butir J (`J.1`-`J.7`).

## 10. Keterbatasan Pemeriksaan dan Informasi yang Tidak Diperoleh (I)

### 10.1 Kendala pembacaan FigCraft

- **0 node gagal dibaca**: seluruh **124 node** berhasil dihitung.
- **Tidak ada timeout**; respons root tidak terdegradasi dan tidak ada subtree ter-truncate.
- Tidak ada screenshot, PNG, SVG render, atau pemeriksaan piksel; seluruh kesimpulan visual masih potensi dari metadata.

### 10.2 Informasi/atribut yang tidak tersedia

1. **Screenshot/render visual**: tampilan aktual, clipping piksel, posisi glyph, hasil shadow, urutan z tampilan belum diperiksa.
2. **Text alignment dan glyph**: `textAlign` tidak dikembalikan untuk **21/21** teks: `132:121, 132:151, 132:152, 132:165, 132:167, 140:1477, 140:1478, 140:1479, 140:1498, 140:1499, 140:1500, 140:1504, 140:1505, 140:1542, 143:964, 143:965, 143:974, 143:980, 143:981, 143:982, 143:983`.
3. **Metadata font tidak lengkap**: `fontSize` tidak tersedia untuk **6** node (`132:152`, `132:165`, `140:1477`, `140:1478`, `140:1479`, `143:965`); `fontName` tidak tersedia untuk **4** node (`132:165`, `140:1477`, `140:1478`, `140:1479`).
4. **`lineHeight`**: AUTO 21 (tidak ada PIXELS); **`textAutoResize`**: NONE 17 / HEIGHT 4 (`132:165`, `140:1477`, `140:1478`, `140:1479`).
5. **Prototype/interaksi**: `reactions` tidak dikembalikan untuk seluruh 124 node.
6. **Auto Layout dan constraints**: `layoutMode` tidak dikembalikan untuk node mana pun.
7. **Komponen**: `componentId` tidak dikembalikan untuk 2 INSTANCE (`132:155`, `143:961`).
8. **Design token/style**: `boundVariables` dan referensi `styles` tidak dikembalikan.
9. **Isi aset gambar**: `143:968` hanya fill `IMAGE` tanpa imageHash/konten.
10. **`absoluteBoundingBox`**: tidak tersedia; koordinat memakai x/y relatif parent dengan konvensi root-local.
11. **Stroke**: `strokeAlign`/`dashPattern` tidak tersedia untuk 17 entri stroke.
12. **Konteks opacity**: `140:1520`, `140:1526`, `140:1532` = 0.2 (vector di grup ikon kalender); paint opacity non-1: tidak ada.
13. **Konteks stroke**: `#465362` w2 pada `132:158` (VECTOR 26.67×28.33 di (1016.67,46.33)) dan `132:159` (VECTOR 6.67×5 di (1026.67,41.33)), induk `132:157` GROUP 26.67×33.33.
14. **`clipsContent` frame lingkaran**: tidak dikembalikan untuk `140:1484`/`140:1492` - relevan untuk V-11 (conference bersarang vs langsung).
15. **Batas visual**: clipping, tabrakan glyph, perataan teks, persepsi kontras, urutan z visual, isi image/vector, dan status data dummy tidak dapat dipastikan tanpa render.

## 11. Rekap, Matriks Prioritas, Rekomendasi, dan Kesimpulan

### 11.1 Rekap jumlah temuan

- **Node unik**: **124 node** (1 root + 14 child langsung + 109 internal); **21 node `TEXT`** (520 karakter); **40 node berchild**; **0 node gagal dibaca**.
- **Temuan terkonfirmasi dari metadata**: **13** (`T-01`–`T-13`; P1 = 1, P2 = 4, P3 = 8).
- **Potensi masalah visual belum diverifikasi**: **13** (`V-01`–`V-13`; P1 = 1, P2 = 4, P3 = 8).
- **Total temuan + potensi visual**: **26**.
- **Perlu konfirmasi konten**: **7 butir** (`J.1`–`J.7`).
- **Total butir audit**: **33** (13 temuan metadata + 13 potensi visual + 7 konfirmasi konten).

### 11.2 Matriks prioritas

| Prioritas | Temuan terkonfirmasi | Potensi visual | Total | Fokus |
|---|---:|---:|---:|---|
| **P0** | 0 | 0 | 0 | Tidak ada temuan yang terbukti kritis/blocking. |
| **P1** | 1 (`T-01`) | 1 (`V-01`) | 2 | Kontras menu aktif 1.86:1 dan label keluar highlight. |
| **P2** | 4 (`T-02`–`T-05`) | 4 (`V-02`–`V-05`) | 8 | Panah topbar/vector, sidebar/highlight, kontras Belum 1.53:1. |
| **P3** | 8 (`T-06`–`T-13`) | 8 (`V-06`–`V-13`) | 16 | Ikon sidebar, hidden fill, logo, topbar, palet, conference, chip, posisi kartu. |
| **Total** | **13** | **13** | **26** | |

### 11.3 Urutan rekomendasi verifikasi/perbaikan

1. **Render visual lebih dulu (P1)** - periksa menu aktif `Absensi Guru` (`T-01`).
2. **Perbaiki kontras menu aktif (P1)** - ubah teks `143:981`/highlight `143:971`; selaraskan label (kanan 22 px).
3. **Perbaiki kontras `Belum Dimulai` (P2)** - `140:1505` #fbbc05 di `140:1503` #fef3c7 = 1.53:1.
4. **Rapikan geometri P2** - panah topbar (`T-02`), vector overshoot (`T-03`), sidebar/highlight (`T-04`).
5. **Rapikan P3** - ikon sidebar (`T-06`), hidden fill (`T-07`), logo (`T-08`), topbar (`T-09`), token palet (`T-10`), conference (`T-11`), chip (`T-12`), posisi kartu (`T-13`).
6. **Konfirmasi konten (J.1–J.7)** sebelum desain dijadikan acuan final.

### 11.4 Kesimpulan status audit

- **Audit metadata: lengkap** - seluruh **124 node** berhasil dibaca; identitas frame, fungsi halaman, hierarki, **21 teks**, warna, properti visual, geometri, dan kontras telah didokumentasikan. Total temuan metadata **13** (P1 = 1, P2 = 4, P3 = 8).
- **Audit visual: belum lengkap** - belum ada pemeriksaan screenshot/render; **13 potensi visual** tetap berstatus potensi.
- **Konten**: **7 butir** perlu konfirmasi (`J.1`–`J.7`).
- **Hubungan halaman**: `Desktop - 28` adalah halaman peran **Guru** (lima entri sidebar, aktif Absensi Guru) berisi Absensi Guru dengan 3 kartu kelas; halaman penuh tersendiri, bukan modal/state overlay. Pasangan kembar yang tercatat tetap hanya **Desktop - 16 & Desktop - 17**.
- **Read-only**: tidak ada perubahan pada desain Figma, source code aplikasi, database, maupun commit Git. Dokumentasi audit disimpan di `docs/audit-figma/desktop-28.md`.
