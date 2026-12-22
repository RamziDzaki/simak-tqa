# Audit Desain Figma — Halaman Kelola Jadwal (`Desktop - 9`)

> Audit dilakukan **read-only** menggunakan FigCraft pada channel **`design-1`**.
> File: **TQA Darussalam (Copy)** · Page: **Page 1** · Frame: **Desktop - 9** (`55:1310`) · Tanggal audit: 2026-12-20.
> Tidak ada perubahan pada desain Figma maupun source code aplikasi.
> Pembacaan dilakukan menggunakan `nodes(method: "get")` dan `nodes(method: "get_batch")`; laporan disusun dari metadata FigCraft.

## 1. Identitas Frame dan Status Koneksi FigCraft

- **Channel**: `design-1`, mode read-only.
- **Ping**: `connected: true`, latency ±23 ms.
- **`get_mode`**: `connected: true`, latency ±17 ms.
- **Dokumen**: `TQA Darussalam (Copy)` · **Page aktif**: `Page 1` (page ID `0:1`, 43 child pada page).
- **Node root**: `55:1310` terverifikasi bernama `Desktop - 9`, bertipe `FRAME`.

| Atribut | Nilai |
|---|---|
| Nama frame | `Desktop - 9` |
| Node ID | `55:1310` |
| Tipe | `FRAME` |
| Posisi di page | x = 8180, y = 173 |
| Ukuran | 1440 × 1024 px |
| Fill | `#f9fafc` (visible, opacity 1) |
| Corner radius | 0 |
| Clips content | `true` |
| StrokeWeight | 1 (tidak ada `strokes` yang dikembalikan) |
| Efek/shadow | Tidak ada `effects` di root |
| Jumlah child langsung | **44 node** |
| Distribusi child langsung | 2 `INSTANCE`, 13 `FRAME`, 8 `RECTANGLE`, 19 `TEXT`, 1 `VECTOR`, 1 `GROUP` |
| Total node unik diperiksa | **102 node** (1 root + 44 child langsung + 57 node internal) |
| Kedalaman maksimum | 3 level di bawah root |
| Distribusi kedalaman | depth 0 = 1; depth 1 = 44; depth 2 = 44; depth 3 = 13 |
| Node tersembunyi (`visible: false`) | 0 — seluruh node `visible: true` |
| Hidden fill | **25 node** memiliki fill `#ffffff` dengan `visible: false` (23 `FRAME` + 2 `INSTANCE`) |
| Node gagal dibaca | **0** — seluruh 102 node berhasil dibaca |

Distribusi total 102 node: **24 `FRAME`** (1 root + 13 langsung + 10 internal), **13 `RECTANGLE`** (8 langsung + 5 internal), **2 `INSTANCE`** (langsung), **25 `TEXT`** (19 langsung + 6 internal), **36 `VECTOR`** (1 langsung + 35 internal), **2 `GROUP`** (1 langsung + 1 internal).

Rincian node internal (57): 22 node turunan frame/instance di luar Group 31 + 1 `GROUP` + 2 `VECTOR` turunan group + 1 frame + 1 vector turunan frame = **25 node** di luar Group 31, ditambah **32 node** di dalam `Group 31` (`435:157`). Berdasarkan kedalaman: 44 node depth 2 + 13 node depth 3.

## 2. Fungsi Halaman

`Desktop - 9` adalah halaman **Kelola Jadwal / Daftar Kelas** pada panel admin Sistem Informasi Akademik TQA Darussalam.

- **Peran pengguna**: admin — akun sidebar dan topbar `Admin\nwellyzahra@gmail.com`.
- **Judul halaman**: `Kelola Jadwal` dengan subjudul `Kelola data Jadwal TQA Darussalam` (`55:1358`).
- **Sidebar kiri** (`#0c6b53`): logo/vektor + `image 6` (`55:1319`), judul `TQA Darussalam`, akun admin dengan ikon user, hamburger, navigasi Dashboard, Kelola User, Mata Pelajaran, Kelola kelas, **Kelola Jadwal (aktif)**, Laporan, Logout.
- **Topbar**: tanggal `Kamis, 15 Oktober  2026`, lonceng, ikon user, akun admin, panah profil, garis pemisah.
- **Heading konten**: ikon halaman bulat `icon-park-solid:round`, judul `Kelola Jadwal`, subjudul `Kelola data Jadwal TQA Darussalam`.
- **Area konten**:
  - Judul bagian `Daftar Kelas` (`71:1733`).
  - Toolbar: pencarian `Cari Kelas...` (`71:1737`), dropdown `Semua Mapel` (`649:183`), tombol `Cari` (`649:190`), tombol `+ Tambah Jadwal baru` (`649:179`).
  - Satu kartu kelas `MUTAWASSIT A` di dalam `Group 31` (`435:157`): judul, ring ikon halaman, ikon ruang kelas, detail `Kapasitas : 23`, `R1 (Dalam Masjid)`, `Jumlah Santri : 20`, mata pelajaran `Tahsin`, pengajar `Ustzh. Welly`, badge `16  Pertemuan`, tombol `Atur Jadwal` dengan ikon panah, tombol edit, dan tombol hapus.
- Tidak ditemukan pagination, baris tabel kedua, atau kartu kelas lain pada frame ini. Apakah hanya satu kelas yang ditampilkan atau data contoh tidak dapat dipastikan dari metadata.

## 3. Struktur Layout dan Hierarki Parent-Child

### 3.1 Fakta Struktur Layer

- Root `55:1310` memiliki **44 child langsung** yang diletakkan datar tanpa wrapper/container per section dan tanpa `layoutMode`/Auto Layout yang dikembalikan.
- **Satu-satunya `GROUP` langsung** adalah `435:157` (`Group 31`) berisi **22 child** — panel kartu jadwal. `GROUP` kedua adalah `55:1351` di dalam frame lonceng `55:1350`.
- **2 `INSTANCE`**:
  - `55:1312` (sidebar) dan `55:1349` (topbar), keduanya `qlementine-icons:user-16`, masing-masing memiliki 2 vector turunan `I…;14:14` dan `I…;14:15`. Referensi `componentId`/`mainComponent` tidak dikembalikan.
- **Frame bersarang**: `55:1355` (ikon heading) → `71:1669` → `71:1670`; `435:157` → 9 frame ikon (`71:1750`, `71:1748`, `71:1759`, `71:1771`, `73:1811`, `435:143`, `435:145`, `435:152`, `435:147`) → vector masing-masing (depth 3).
- **Dua node teks berada di luar GROUP kartu**: `996:187` (`Ustzh. Welly`) dan `996:189` (`Tahsin`) adalah child langsung root, meskipun koordinatnya berada di dalam area panel `71:1744` (x 550, y 517 dan 494; panel x 420–1383, y 389–570).
- Semua 44 child langsung terlihat (`visible: true`). **25 node** memiliki fill `#ffffff` tersembunyi (`visible: false`) pada fill, bukan node tersembunyi.
- Root `clipsContent: true`; elemen yang keluar batas root: sidebar `55:1311` (kiri 22, atas 20, bawah 66 px), highlight `71:1665` (kiri 9 px), frame panah topbar `55:1347` (kanan 8 px).
- **Tidak ditemukan** Auto Layout (`layoutMode`), `reactions`, binding variabel/style, constraint, atau komponen referensi pada respons metadata.

### 3.2 Pengelompokan Konseptual

1. **Sidebar** — 22 child langsung.
2. **Topbar** — 6 child langsung.
3. **Heading** — 2 child langsung.
4. **Judul bagian & toolbar** — 11 child langsung.
5. **Kartu jadwal (`Group 31`)** — 1 child langsung berisi 22 child + 10 vector keturunan.
6. **Teks di luar group** — 2 child langsung (`996:187`, `996:189`).

Jumlah: 22 + 6 + 2 + 11 + 1 + 2 = **44 child langsung**.

### 3.3 Pohon Hierarki Aktual (ringkas)

```text
Desktop - 9 (55:1310, FRAME 1440×1024, 44 child langsung)
│
├─ [SIDEBAR 22]
│  ├─ 55:1311 RECTANGLE Rectangle 104 (-22,-20) 380×1110 #0c6b53 r5
│  ├─ 55:1312 INSTANCE qlementine-icons:user-16 (24,264) 61×55
│  │  ├─ I55:1312;14:14 VECTOR
│  │  └─ I55:1312;14:15 VECTOR
│  ├─ 55:1313 FRAME icon-park-solid:round (133,117) 69×69
│  │  └─ 55:1314 VECTOR
│  ├─ 55:1315 TEXT TQA Darussalam (80,187) 246×52
│  ├─ 55:1316 TEXT Admin\nwellyzahra@gmail.com (108,255) 218×79
│  ├─ 55:1317 FRAME lucide:text-align-justify (20,26) 54×54
│  │  └─ 55:1318 VECTOR
│  ├─ 55:1319 RECTANGLE image 6 (119,108) 98×63 [IMAGE]
│  ├─ 71:1665 RECTANGLE Rectangle 157 (-9,614) 345×71 #2dd4c0 r5
│  ├─ 55:1321 TEXT Dashboard (108,346) 246×52
│  ├─ 55:1322 FRAME boxicons:dashboard-alt-filled (34,339) 46×46
│  │  ├─ 55:1323 VECTOR
│  │  ├─ 55:1324 VECTOR
│  │  ├─ 55:1325 VECTOR
│  │  └─ 55:1326 VECTOR
│  ├─ 55:1327 VECTOR (37,417) 46×35 #ffffff [bebas tanpa frame]
│  ├─ 55:1328 TEXT Kelola User (110,422) 246×52
│  ├─ 55:1329 TEXT Mata Pelajaran (112,491) 246×52
│  ├─ 55:1330 TEXT Kelola kelas (108,562) 246×52
│  ├─ 55:1331 TEXT Kelola Jadwal (108,638) 246×52
│  ├─ 55:1332 TEXT Laporan (108,704) 246×52
│  ├─ 55:1333 TEXT Logout (110,773) 246×52
│  ├─ 55:1334 FRAME eos-icons:storage-class (39,483) 41×41
│  │  └─ 55:1335 VECTOR
│  ├─ 55:1336 FRAME fluent:conference-room-24-filled (42,558) 36×36
│  │  └─ 55:1337 VECTOR
│  ├─ 55:1338 FRAME ant-design:schedule-filled (43,635) 36×36
│  │  └─ 55:1339 VECTOR
│  ├─ 55:1340 FRAME fluent-mdl2:c-r-m-report (51,706) 29×29
│  │  └─ 55:1341 VECTOR
│  └─ 55:1342 FRAME basil:logout-solid (43,771) 37×37
│     ├─ 55:1343 VECTOR
│     └─ 55:1344 VECTOR
│
├─ [TOPBAR 6]
│  ├─ 55:1345 TEXT Kamis, 15 Oktober  2026 (393,47) 297×38
│  ├─ 55:1346 TEXT Admin\nwellyzahra@gmail.com (1152,26) 218×79
│  ├─ 55:1347 FRAME weui:arrow-outlined (1425,48) 23×46
│  │  └─ 55:1348 VECTOR
│  ├─ 55:1349 INSTANCE qlementine-icons:user-16 (1084,33) 49×48
│  │  ├─ I55:1349;14:14 VECTOR
│  │  └─ I55:1349;14:15 VECTOR
│  ├─ 55:1350 FRAME akar-icons:bell (1010,38) 40×40
│  │  └─ 55:1351 GROUP (6.667,3.333) 26.667×33.333
│  │     ├─ 55:1352 VECTOR
│  │     └─ 55:1353 VECTOR
│  └─ 55:1354 RECTANGLE Rectangle 128 (358,115) 1082×2 #dce2e7
│
├─ [HEADING 2]
│  ├─ 55:1355 FRAME icon-park-solid:round (393,130) 99×99
│  │  ├─ 55:1356 VECTOR
│  │  └─ 71:1669 FRAME ant-design:schedule-filled (24,24) 52×52
│  │     └─ 71:1670 VECTOR
│  └─ 55:1358 TEXT Kelola Jadwal\nKelola data Jadwal TQA Darussalam (493,137) 487×78
│
├─ [JUDUL & TOOLBAR 11]
│  ├─ 71:1733 TEXT Daftar Kelas (420,247) 246×52
│  ├─ 71:1735 RECTANGLE Rectangle 102 (416,299) 383×57 #fff stroke #dce2e7 r10
│  ├─ 71:1737 TEXT Cari Kelas... (508,314) 181×23
│  ├─ 71:1739 FRAME basil:search-outline (435,305) 41×41
│  │  └─ 71:1740 VECTOR
│  ├─ 649:181 RECTANGLE Rectangle 158 (808,299) 191×57 #fff stroke #dce2e7 r10
│  ├─ 649:183 TEXT Semua Mapel (828,317) 181×23
│  ├─ 649:185 FRAME weui:arrow-outlined (996,319) 21×42
│  │  └─ 649:186 VECTOR
│  ├─ 649:177 RECTANGLE Rectangle 155 (1148,299) 228×57 #0c6b53 r7
│  ├─ 649:179 TEXT + Tambah Jadwal baru (1161,316) 209×52
│  ├─ 649:188 RECTANGLE Rectangle 159 (1007,297) 62×57 #0c6b53 r7
│  └─ 649:190 TEXT Cari (1018,311) 209×52
│
├─ [KARTU JADWAL — Group 31, 1 child langsung]
│  └─ 435:157 GROUP Group 31 (420,389) 963×181 [22 child]
│     ├─ 71:1744 RECTANGLE Rectangle 132 (420,389) 963×181 #ffffff stroke #dce2e7 r10 DROP_SHADOW
│     ├─ 71:1746 TEXT MUTAWASSIT A (522,417) 286×30
│     ├─ 71:1750 FRAME icon-park-solid:round (428,439) 85×85 → 71:1751 VECTOR
│     ├─ 71:1748 FRAME fluent:conference-room-16-filled (443,454) 55×55 → 71:1749 VECTOR
│     ├─ 139:1432 VECTOR (524,475) 13×14 #000000 [bebas tanpa frame]
│     ├─ 72:1788 TEXT Kapasitas : 23 (550,450) 89×16
│     ├─ 139:1444 TEXT R1 (Dalam Masjid) (550,474) 110×16
│     ├─ 71:1761 TEXT Jumlah Santri : 20 (685,450) 122×16
│     ├─ 71:1757 VECTOR (522,452) 17×12 #000000 [bebas tanpa frame]
│     ├─ 71:1759 FRAME boxicons:user-filled (660,450) 14×14 → 71:1760 VECTOR
│     ├─ 71:1763 RECTANGLE Rectangle 158 (1179,474) 156×40 #e5f4f1 stroke #0c6b53 r10
│     ├─ 71:1765 TEXT Atur Jadwal (1196,482) 122×17
│     ├─ 71:1767 RECTANGLE Rectangle 177 (1196,439) 122×30 #e5f4f1 r20
│     ├─ 71:1771 FRAME bi:arrow-up-right (1304.391,476) 24.011×24.011 → 71:1772 VECTOR
│     ├─ 71:1776 TEXT 16  Pertemuan (1226,446) 85×17
│     ├─ 73:1811 FRAME basil:timer-solid (1205,446) 15×15 → 73:1812 VECTOR, 73:1813 VECTOR
│     ├─ 435:143 FRAME at-icons:book-open (522,496) 16×16 → 435:144 VECTOR
│     ├─ 435:145 FRAME iconamoon:profile-fill (522,517) 17×17 → 435:146 VECTOR
│     ├─ 435:150 RECTANGLE Rectangle 180 (1059,473) 55×44 #fef3c7 stroke #fef3c7 r5
│     ├─ 435:155 RECTANGLE Rectangle 156 (1119,473) 55×44 #fee2e2 stroke #fee2e2 r5
│     ├─ 435:152 FRAME fluent:delete-32-filled (1130,478) 33×33 → 435:153 VECTOR
│     └─ 435:147 FRAME fe:edit (1069,478) 34×34 → 435:148 VECTOR
│
└─ [TEKS DI LUAR GROUP 2]
   ├─ 996:187 TEXT Ustzh. Welly (550,517) 106×31
   └─ 996:189 TEXT Tahsin (550,494) 128×34
```

## 4. Inventaris Seluruh Komponen (102 Node)

### 4.1 Child Langsung Root (44 node)

Koordinat relatif terhadap root `55:1310` (1440×1024).

| Node ID | Nama | Tipe | Posisi | Ukuran | Style/Keterangan |
|---|---|---|---|---|---|
| `55:1311` | Rectangle 104 | RECTANGLE | (-22, -20) | 380×1110 | fill `#0c6b53`, r5; keluar root kiri 22/atas 20/bawah 66 |
| `55:1312` | qlementine-icons:user-16 | INSTANCE | (24, 264) | 61×55 | hidden fill `#ffffff`; 2 vector turunan |
| `55:1313` | icon-park-solid:round | FRAME | (133, 117) | 69×69 | hidden fill `#ffffff`, clip true, child `55:1314` |
| `55:1315` | TQA Darussalam | TEXT | (80, 187) | 246×52 | Poppins SemiBold 25 `#ffffff` |
| `55:1316` | Admin wellyzahra@gmail.com | TEXT | (108, 255) | 218×79 | Poppins SemiBold, fontSize tidak dikembalikan, `#ffffff`; teks `Admin\nwellyzahra@gmail.com` |
| `55:1317` | lucide:text-align-justify | FRAME | (20, 26) | 54×54 | hidden fill `#ffffff`, clip true, child `55:1318` |
| `55:1319` | image 6 | RECTANGLE | (119, 108) | 98×63 | fill `IMAGE` (isi tidak terbaca) |
| `71:1665` | Rectangle 157 | RECTANGLE | (-9, 614) | 345×71 | fill `#2dd4c0`, r5; keluar root kiri 9 px |
| `55:1321` | Dashboard | TEXT | (108, 346) | 246×52 | Poppins SemiBold 21 `#ffffff` |
| `55:1322` | boxicons:dashboard-alt-filled | FRAME | (34, 339) | 46×46 | hidden fill `#ffffff`, clip true, 4 vector (`55:1323`–`55:1326`) |
| `55:1327` | Vector | VECTOR | (37, 417) | 46×35 | fill `#ffffff`, sw 0.03125; vector bebas tanpa frame |
| `55:1328` | Kelola User | TEXT | (110, 422) | 246×52 | Poppins SemiBold 21 `#ffffff` |
| `55:1329` | Mata Pelajaran | TEXT | (112, 491) | 246×52 | Poppins SemiBold 21 `#ffffff` |
| `55:1330` | Kelola kelas | TEXT | (108, 562) | 246×52 | Poppins SemiBold 21 `#ffffff` |
| `55:1331` | Kelola Jadwal | TEXT | (108, 638) | 246×52 | Poppins SemiBold 21 `#ffffff`; menu aktif |
| `55:1332` | Laporan | TEXT | (108, 704) | 246×52 | Poppins SemiBold 21 `#ffffff` |
| `55:1333` | Logout | TEXT | (110, 773) | 246×52 | Poppins SemiBold 21 `#ffffff` |
| `55:1334` | eos-icons:storage-class | FRAME | (39, 483) | 41×41 | hidden fill `#ffffff`, clip true, child `55:1335` |
| `55:1336` | fluent:conference-room-24-filled | FRAME | (42, 558) | 36×36 | hidden fill `#ffffff`, clip true, child `55:1337` |
| `55:1338` | ant-design:schedule-filled | FRAME | (43, 635) | 36×36 | hidden fill `#ffffff`, clip true, child `55:1339` |
| `55:1340` | fluent-mdl2:c-r-m-report | FRAME | (51, 706) | 29×29 | hidden fill `#ffffff`, clip true, child `55:1341` |
| `55:1342` | basil:logout-solid | FRAME | (43, 771) | 37×37 | hidden fill `#ffffff`, clip true, children `55:1343`, `55:1344` |
| `55:1345` | Kamis, 15 Oktober  2026 | TEXT | (393, 47) | 297×38 | Poppins SemiBold 24 `#182433`; dua spasi antara `Oktober` dan `2026` |
| `55:1346` | Admin wellyzahra@gmail.com | TEXT | (1152, 26) | 218×79 | Poppins SemiBold, fontSize tidak dikembalikan, `#182433`; teks `Admin\nwellyzahra@gmail.com` |
| `55:1347` | weui:arrow-outlined | FRAME | (1425, 48) | 23×46 | hidden fill `#ffffff`, clip true, child `55:1348`; kanan 1448 > root 1440 (keluar 8 px) |
| `55:1349` | qlementine-icons:user-16 | INSTANCE | (1084, 33) | 49×48 | hidden fill `#ffffff`; 2 vector turunan |
| `55:1350` | akar-icons:bell | FRAME | (1010, 38) | 40×40 | hidden fill `#ffffff`, clip true, child `55:1351` (GROUP) |
| `55:1354` | Rectangle 128 | RECTANGLE | (358, 115) | 1082×2 | fill `#dce2e7`, tanpa radius |
| `55:1355` | icon-park-solid:round | FRAME | (393, 130) | 99×99 | hidden fill `#ffffff`, clip true, child `55:1356` dan `71:1669` |
| `55:1358` | Kelola Jadwal Kelola data Jadwal TQA Darussalam | TEXT | (493, 137) | 487×78 | fill `#182433`; fontName & fontSize tidak dikembalikan; teks `Kelola Jadwal\nKelola data Jadwal TQA Darussalam`; auto resize HEIGHT |
| `71:1733` | Daftar Kelas | TEXT | (420, 247) | 246×52 | Poppins SemiBold 25 `#182433` |
| `71:1735` | Rectangle 102 | RECTANGLE | (416, 299) | 383×57 | fill `#ffffff`, stroke `#dce2e7` sw1, r10 — search box |
| `71:1737` | Cari Kelas... | TEXT | (508, 314) | 181×23 | Poppins Medium 16 `#647182` |
| `71:1739` | basil:search-outline | FRAME | (435, 305) | 41×41 | hidden fill `#ffffff`, clip true, child `71:1740` |
| `649:181` | Rectangle 158 | RECTANGLE | (808, 299) | 191×57 | fill `#ffffff`, stroke `#dce2e7` sw1, r10 — select mapel |
| `649:183` | Semua Mapel | TEXT | (828, 317) | 181×23 | Poppins Medium 16 `#647182` |
| `649:185` | weui:arrow-outlined | FRAME | (996, 319) | 21×42 | hidden fill `#ffffff`, clip true, child `649:186`; keluar kanan box 18 px/bawah 5 px |
| `649:177` | Rectangle 155 | RECTANGLE | (1148, 299) | 228×57 | fill `#0c6b53`, r7, tanpa stroke — tombol tambah |
| `649:179` | + Tambah Jadwal baru | TEXT | (1161, 316) | 209×52 | Poppins SemiBold 17 `#ffffff` |
| `649:188` | Rectangle 159 | RECTANGLE | (1007, 297) | 62×57 | fill `#0c6b53`, r7, tanpa stroke — tombol Cari |
| `649:190` | Cari | TEXT | (1018, 311) | 209×52 | Poppins SemiBold 17 `#ffffff` |
| `435:157` | Group 31 | GROUP | (420, 389) | 963×181 | 22 child; panel kartu jadwal |
| `996:187` | Ustzh. Welly | TEXT | (550, 517) | 106×31 | Poppins SemiBold 12 `#182433`; parent root, berada di area panel |
| `996:189` | Tahsin | TEXT | (550, 494) | 128×34 | Poppins SemiBold 12 `#182433`; parent root, berada di area panel |

### 4.2 Node Internal (57 node)

#### A. Turunan Frame/Instance di Luar Group 31 (25 node)

Koordinat child di bawah ini adalah koordinat lokal terhadap parent masing-masing.

| Parent | Child Node ID | Tipe | Posisi lokal | Ukuran | Style |
|---|---|---|---|---|---|
| `55:1312` | `I55:1312;14:14` | VECTOR | (19.0625, 13.75) | 22.875×20.625 | fill `#ffffff` |
| `55:1312` | `I55:1312;14:15` | VECTOR | (0, 0) | 61×55 | fill `#ffffff` |
| `55:1313` | `55:1314` | VECTOR | (5.75, 5.75) | 57.5×57.5 | fill + stroke `#ffffff`, sw2 |
| `55:1317` | `55:1318` | VECTOR | (6.75, 11.25) | 40.5×31.5 | stroke `#ffffff`, sw5, tanpa fill |
| `55:1322` | `55:1323` | VECTOR | (24.917, 5.75) | 15.333×19.167 | fill `#ffffff`, sw1 |
| `55:1322` | `55:1324` | VECTOR | (5.75, 5.75) | 15.333×11.5 | fill `#ffffff`, sw1 |
| `55:1322` | `55:1325` | VECTOR | (24.917, 28.75) | 15.333×11.5 | fill `#ffffff`, sw1 |
| `55:1322` | `55:1326` | VECTOR | (5.75, 21.083) | 15.333×19.167 | fill `#ffffff`, sw1 |
| `55:1334` | `55:1335` | VECTOR | (3.417, 6.833) | 35.875×30.754 | fill `#ffffff`, sw1 |
| `55:1336` | `55:1337` | VECTOR | (6, 3.0005) | 24×30 | fill `#ffffff`, sw1 |
| `55:1338` | `55:1339` | VECTOR | (2.25, 5.625) | 31.5×24.75 | fill `#ffffff`, sw0.015625 |
| `55:1340` | `55:1341` | VECTOR | (0, 0) | 27.188×27.188 | fill `#ffffff`, sw0.0078125 |
| `55:1342` | `55:1343` | VECTOR | (17.344, 6.552) | 13.104×23.896 | fill `#ffffff`, sw1 |
| `55:1342` | `55:1344` | VECTOR | (5.394, 12.11) | 18.674×12.764 | fill `#ffffff`, sw1 |
| `55:1347` | `55:1348` | VECTOR | (18.373, 35.439) | 13.673×24.859 | fill `#465362`, sw1; melewati bounds frame 23×46 (kanan lokal 32.046 > 23; bawah 60.298 > 46) |
| `55:1349` | `I55:1349;14:14` | VECTOR | (15.3125, 12) | 18.375×18 | fill `#0c6b53` |
| `55:1349` | `I55:1349;14:15` | VECTOR | (0, 0) | 49×48 | fill `#0c6b53` |
| `55:1350` | `55:1351` | GROUP | (6.667, 3.333) | 26.667×33.333 | children `55:1352`, `55:1353` |
| `55:1351` | `55:1352` | VECTOR | (6.667, 8.333) | 26.667×28.333 | stroke `#465362`, sw2, tanpa fill |
| `55:1351` | `55:1353` | VECTOR | (16.667, 3.333) | 6.667×5 | stroke `#465362`, sw2, tanpa fill |
| `55:1355` | `55:1356` | VECTOR | (8.25, 8.25) | 82.5×82.5 | fill `#e5f4f1`, sw2 |
| `55:1355` | `71:1669` | FRAME | (24, 24) | 52×52 | hidden fill `#ffffff`, clip true; child `71:1670` |
| `71:1669` | `71:1670` | VECTOR | (3.25, 8.125) | 45.5×35.75 | fill `#0c6b53`, sw0.015625 |
| `71:1739` | `71:1740` | VECTOR | (5.845, 5.847) | 29.756×29.754 | fill `#465362`, sw1 |
| `649:185` | `649:186` | VECTOR | (16.775, 32.358) | 12.484×22.697 | fill `#465362`, sw1; melewati bounds frame 21×42 (kanan lokal 29.259 > 21; bawah 55.055 > 42) |

Jumlah node bagian A: **25 node** (22 depth-2 + 2 depth-3 di bawah `55:1351` + 1 depth-3 di bawah `71:1669`).

#### B. Child `435:157` Group 31 dan Turunannya (32 node)

Node `435:157` sendiri adalah child langsung root. Tabel berikut memuat 22 child langsung GROUP dan 10 vector keturunannya. Koordinat child GROUP dan turunan frame di dalam GROUP ditulis dalam koordinat absolut root sesuai respons metadata; vector di dalam frame ditulis lokal terhadap frame induk.

| Node ID | Parent | Tipe/Nama | Posisi | Ukuran | Style |
|---|---|---|---|---|---|
| `71:1744` | `435:157` | RECTANGLE Rectangle 132 | (420, 389) | 963×181 | fill `#ffffff`, stroke `#dce2e7` sw1, r10, DROP_SHADOW `#61b55c80` r4 offset (0,4) opacity 0.5 |
| `71:1746` | `435:157` | TEXT MUTAWASSIT A | (522, 417) | 286×30 | Poppins Bold 20 `#182433`, auto resize HEIGHT |
| `71:1750` | `435:157` | FRAME icon-park-solid:round | (428, 439) | 85×85 | hidden fill `#ffffff`, clip true; child `71:1751` |
| `71:1751` | `71:1750` | VECTOR | lokal (7.083, 7.083) | 70.833×70.833 | fill `#e5f4f1`, sw2 |
| `71:1748` | `435:157` | FRAME fluent:conference-room-16-filled | (443, 454) | 55×55 | hidden fill `#ffffff`, clip true; child `71:1749` |
| `71:1749` | `71:1748` | VECTOR | lokal (10.3125, 6.876) | 34.375×41.238 | fill `#0c6b53`, sw1 |
| `139:1432` | `435:157` | VECTOR | (524, 475) | 13×14 | fill `#000000`, sw1; vector bebas tanpa frame |
| `72:1788` | `435:157` | TEXT Kapasitas : 23 | (550, 450) | 89×16 | Poppins SemiBold 11 `#182433` |
| `139:1444` | `435:157` | TEXT R1 (Dalam Masjid) | (550, 474) | 110×16 | Poppins SemiBold 11 `#182433` |
| `71:1761` | `435:157` | TEXT Jumlah Santri : 20 | (685, 450) | 122×16 | Poppins SemiBold 11 `#182433` |
| `71:1757` | `435:157` | VECTOR | (522, 452) | 17×12 | fill `#000000`, sw0.03125; vector bebas tanpa frame |
| `71:1759` | `435:157` | FRAME boxicons:user-filled | (660, 450) | 14×14 | hidden fill `#ffffff`, clip true; child `71:1760` |
| `71:1760` | `71:1759` | VECTOR | lokal (1.75, 1.167) | 10.5×11.667 | fill `#000000`, sw1 |
| `71:1763` | `435:157` | RECTANGLE Rectangle 158 | (1179, 474) | 156×40 | fill `#e5f4f1`, stroke `#0c6b53` sw2, r10 — tombol Atur Jadwal |
| `71:1765` | `435:157` | TEXT Atur Jadwal | (1196, 482) | 122×17 | Poppins SemiBold 13 `#0c6b53` |
| `71:1767` | `435:157` | RECTANGLE Rectangle 177 | (1196, 439) | 122×30 | fill `#e5f4f1`, r20 — badge `16  Pertemuan` |
| `71:1771` | `435:157` | FRAME bi:arrow-up-right | (1304.391, 476) | 24.011×24.011 | hidden fill `#ffffff`, clip true; child `71:1772`; menumpuk text box `71:1765` |
| `71:1772` | `71:1771` | VECTOR | lokal (3.0005, 3.0014) | 18.01×18.01 | fill `#0c6b53`, sw1 |
| `71:1776` | `435:157` | TEXT 16  Pertemuan | (1226, 446) | 85×17 | Poppins SemiBold 11 `#0c6b53`; dua spasi antara `16` dan `Pertemuan` |
| `73:1811` | `435:157` | FRAME basil:timer-solid | (1205, 446) | 15×15 | hidden fill `#ffffff`, clip true; children `73:1812`, `73:1813` |
| `73:1812` | `73:1811` | VECTOR | lokal (1.7304, 1.2988) | 7.198×3.571 | fill `#0c6b53`, sw1 |
| `73:1813` | `73:1811` | VECTOR | lokal (2.1875, 3.1625) | 10.625×10.625 | fill `#0c6b53`, sw1 |
| `435:143` | `435:157` | FRAME at-icons:book-open | (522, 496) | 16×16 | hidden fill `#ffffff`, clip true; child `435:144` |
| `435:144` | `435:143` | VECTOR | lokal (1, 3.0698) | 14×9.93 | fill `#000000`, sw1 |
| `435:145` | `435:157` | FRAME iconamoon:profile-fill | (522, 517) | 17×17 | hidden fill `#ffffff`, clip true; child `435:146` |
| `435:146` | `435:145` | VECTOR | lokal (2.125, 2.125) | 12.75×12.75 | fill `#000000`, sw1 |
| `435:150` | `435:157` | RECTANGLE Rectangle 180 | (1059, 473) | 55×44 | fill `#fef3c7`, stroke `#fef3c7` sw1, r5 — bg tombol edit |
| `435:155` | `435:157` | RECTANGLE Rectangle 156 | (1119, 473) | 55×44 | fill `#fee2e2`, stroke `#fee2e2` sw1, r5 — bg tombol hapus |
| `435:152` | `435:157` | FRAME fluent:delete-32-filled | (1130, 478) | 33×33 | hidden fill `#ffffff`, clip true; child `435:153` |
| `435:153` | `435:152` | VECTOR | lokal (3.09375, 2.0625) | 26.813×28.875 | fill `#a51f23`, sw0.5 |
| `435:147` | `435:157` | FRAME fe:edit | (1069, 478) | 34×34 | hidden fill `#ffffff`, clip true; child `435:148` |
| `435:148` | `435:147` | VECTOR | lokal (5.6667, 2.8333) | 22.667×28.333 | fill `#fbbc05`, sw1 |

Total internal: 25 node (A) + 32 node (B) = **57 node**. Total keseluruhan: 1 root + 44 child langsung + 57 internal = **102 node**.

## 5. Tipografi dan Seluruh Teks (25 Node TEXT)

### 5.1 Ringkasan Tipografi

Seluruh teks yang mengembalikan font memakai **Poppins**. Semua **25 node TEXT** memakai `lineHeight: AUTO`, `letterSpacing: 0%`, `textTruncation: DISABLED`; **`textAlignHorizontal`/`textAlignVertical` tidak dikembalikan untuk seluruh node**. `textAutoResize: NONE` untuk 23 teks; `textAutoResize: HEIGHT` hanya untuk `55:1358` (heading) dan `71:1746` (judul kartu). `maxLines: null` pada respons yang memuatnya.

| Peran | Node ID | Font | Size | Warna |
|---|---|---|---|---|
| Brand sidebar | `55:1315` | Poppins SemiBold | 25 | `#ffffff` |
| Akun sidebar | `55:1316` | Poppins SemiBold | tidak dikembalikan | `#ffffff` |
| Menu sidebar | `55:1321`, `55:1328`–`55:1333` | Poppins SemiBold | 21 | `#ffffff` |
| Tanggal topbar | `55:1345` | Poppins SemiBold | 24 | `#182433` |
| Akun topbar | `55:1346` | Poppins SemiBold | tidak dikembalikan | `#182433` |
| Heading halaman | `55:1358` | tidak dikembalikan | tidak dikembalikan | `#182433` |
| Judul Daftar Kelas | `71:1733` | Poppins SemiBold | 25 | `#182433` |
| Placeholder/filter | `71:1737`, `649:183` | Poppins Medium | 16 | `#647182` |
| Tombol Cari / Tambah | `649:179`, `649:190` | Poppins SemiBold | 17 | `#ffffff` |
| Judul kartu | `71:1746` | Poppins Bold | 20 | `#182433` |
| Detail kartu | `72:1788`, `139:1444`, `71:1761`, `71:1776` | Poppins SemiBold | 11 | `#182433` (`71:1776` `#0c6b53`) |
| Mapel & pengajar | `996:187`, `996:189` | Poppins SemiBold | 12 | `#182433` |
| Tombol Atur Jadwal | `71:1765` | Poppins SemiBold | 13 | `#0c6b53` |

### 5.2 Seluruh Teks per Node

| Node ID | Parent | Teks | Font | Size | Warna | Posisi | Ukuran | Auto Resize |
|---|---|---|---|---|---|---|---|---|
| `55:1315` | root | TQA Darussalam | Poppins SemiBold | 25 | `#ffffff` | (80, 187) | 246×52 | NONE |
| `55:1316` | root | `Admin\nwellyzahra@gmail.com` | Poppins SemiBold | tidak dikembalikan | `#ffffff` | (108, 255) | 218×79 | NONE |
| `55:1321` | root | Dashboard | Poppins SemiBold | 21 | `#ffffff` | (108, 346) | 246×52 | NONE |
| `55:1328` | root | Kelola User | Poppins SemiBold | 21 | `#ffffff` | (110, 422) | 246×52 | NONE |
| `55:1329` | root | Mata Pelajaran | Poppins SemiBold | 21 | `#ffffff` | (112, 491) | 246×52 | NONE |
| `55:1330` | root | Kelola kelas | Poppins SemiBold | 21 | `#ffffff` | (108, 562) | 246×52 | NONE |
| `55:1331` | root | Kelola Jadwal | Poppins SemiBold | 21 | `#ffffff` | (108, 638) | 246×52 | NONE |
| `55:1332` | root | Laporan | Poppins SemiBold | 21 | `#ffffff` | (108, 704) | 246×52 | NONE |
| `55:1333` | root | Logout | Poppins SemiBold | 21 | `#ffffff` | (110, 773) | 246×52 | NONE |
| `55:1345` | root | Kamis, 15 Oktober  2026 | Poppins SemiBold | 24 | `#182433` | (393, 47) | 297×38 | NONE |
| `55:1346` | root | `Admin\nwellyzahra@gmail.com` | Poppins SemiBold | tidak dikembalikan | `#182433` | (1152, 26) | 218×79 | NONE |
| `55:1358` | root | `Kelola Jadwal\nKelola data Jadwal TQA Darussalam` | tidak dikembalikan | tidak dikembalikan | `#182433` | (493, 137) | 487×78 | HEIGHT |
| `71:1733` | root | Daftar Kelas | Poppins SemiBold | 25 | `#182433` | (420, 247) | 246×52 | NONE |
| `71:1737` | root | Cari Kelas... | Poppins Medium | 16 | `#647182` | (508, 314) | 181×23 | NONE |
| `649:183` | root | Semua Mapel | Poppins Medium | 16 | `#647182` | (828, 317) | 181×23 | NONE |
| `649:179` | root | + Tambah Jadwal baru | Poppins SemiBold | 17 | `#ffffff` | (1161, 316) | 209×52 | NONE |
| `649:190` | root | Cari | Poppins SemiBold | 17 | `#ffffff` | (1018, 311) | 209×52 | NONE |
| `71:1746` | `435:157` | MUTAWASSIT A | Poppins Bold | 20 | `#182433` | (522, 417) | 286×30 | HEIGHT |
| `72:1788` | `435:157` | Kapasitas : 23 | Poppins SemiBold | 11 | `#182433` | (550, 450) | 89×16 | NONE |
| `139:1444` | `435:157` | R1 (Dalam Masjid) | Poppins SemiBold | 11 | `#182433` | (550, 474) | 110×16 | NONE |
| `71:1761` | `435:157` | Jumlah Santri : 20 | Poppins SemiBold | 11 | `#182433` | (685, 450) | 122×16 | NONE |
| `71:1765` | `435:157` | Atur Jadwal | Poppins SemiBold | 13 | `#0c6b53` | (1196, 482) | 122×17 | NONE |
| `71:1776` | `435:157` | 16  Pertemuan | Poppins SemiBold | 11 | `#0c6b53` | (1226, 446) | 85×17 | NONE |
| `996:187` | root | Ustzh. Welly | Poppins SemiBold | 12 | `#182433` | (550, 517) | 106×31 | NONE |
| `996:189` | root | Tahsin | Poppins SemiBold | 12 | `#182433` | (550, 494) | 128×34 | NONE |

**Catatan teks:**

- Dua spasi: `55:1345` (`Oktober  2026`) dan `71:1776` (`16  Pertemuan`).
- Spasi sebelum titik dua: `72:1788` (`Kapasitas : 23`) dan `71:1761` (`Jumlah Santri : 20`).
- Kapitalisasi: `55:1330` (`Kelola kelas` huruf kecil) dan `649:179` (`Tambah Jadwal baru` huruf kecil).
- Istilah campuran: judul halaman `Kelola Jadwal` / bagian `Daftar Kelas` / placeholder `Cari Kelas...` / dropdown `Semua Mapel`.
- `55:1316` dan `55:1346` berisi konten identik `Admin\nwellyzahra@gmail.com`, keduanya tanpa `fontSize`; `55:1358` tanpa `fontName`/`fontSize`.
- Data dapat berupa contoh/dummy; belum dapat dipastikan apakah pengulangan/istilah tersebut keliru.
- Bounding box di atas adalah text box/line box, bukan batas glyph aktual.

## 6. Palet Warna dan Properti Visual

### 6.1 Palet Warna

| Peran | Warna |
|---|---|
| Background root | `#f9fafc` |
| Sidebar, tombol tambah/Cari, ikon/teks utama hijau | `#0c6b53` |
| Highlight sidebar aktif | `#2dd4c0` |
| Teks putih, ikon putih, background panel/input | `#ffffff` |
| Teks utama | `#182433` |
| Teks placeholder/secondary | `#647182` |
| Ikon topbar/filter/panah | `#465362` |
| Ikon detail kartu | `#000000` |
| Border input/select/panel, garis topbar | `#dce2e7` |
| Background badge & tombol Atur Jadwal | `#e5f4f1` |
| Tombol edit / ikon | `#fef3c7` / `#fbbc05` |
| Tombol hapus / ikon | `#fee2e2` / `#a51f23` |
| Shadow kartu | `#61b55c80` (radius 4, offset (0,4), opacity 0.5) |

Distribusi fill yang terbaca dari metadata (termasuk hidden fill): `#f9fafc` 1; `#0c6b53` 12; `#ffffff` 28; `#ffffff` hidden 25; `#182433` 10; `IMAGE` 1; `#2dd4c0` 1; `#465362` 3; `#dce2e7` 1; `#e5f4f1` 4; `#647182` 2; `#000000` 5; `#fef3c7` 1; `#fee2e2` 1; `#a51f23` 1; `#fbbc05` 1.

### 6.2 Radius, Border, dan Efek

- Root: radius 0, fill `#f9fafc`, `clipsContent: true`, tanpa efek.
- Radius **10**: search box `71:1735`, select box `649:181`, panel kartu `71:1744`, tombol `Atur Jadwal` `71:1763`.
- Radius **7**: tombol `Cari` `649:188`, tombol `+ Tambah Jadwal baru` `649:177`.
- Radius **5**: sidebar `55:1311`, highlight `71:1665`, tombol edit `435:150`, tombol hapus `435:155`.
- Radius **20**: badge `16 Pertemuan` `71:1767`.
- Border/stroke:
  - Input/select/panel: `#dce2e7` 1 px (`71:1735`, `649:181`, `71:1744`).
  - Tombol `Atur Jadwal`: stroke `#0c6b53` 2 px.
  - Tombol edit: stroke `#fef3c7` 1 px; tombol hapus: stroke `#fee2e2` 1 px.
  - Garis topbar `55:1354`: fill `#dce2e7` 1082×2 tanpa radius.
  - Ikon vektor tertentu memakai stroke `#ffffff` (`55:1314` sw2, `55:1318` sw5) atau `#465362` (`55:1352`, `55:1353` sw2, `649:186` sw1).
- **Satu-satunya efek**: `DROP_SHADOW` pada `71:1744` (`Rectangle 132`) warna `#61b55c80`, radius 4, offset (0,4), opacity 0.5, visible true. Node lain tidak mengembalikan `effects`.
- **Hidden fill**: 25 node memiliki fill `#ffffff` dengan `visible: false` (23 `FRAME` + 2 `INSTANCE`); ini metadata fill, bukan node tersembunyi.
- **Vector melewati bounds frame**: `55:1348` di `55:1347`; `649:186` di `649:185`.

## 7. Ukuran dan Posisi Komponen

Koordinat relatif terhadap root `Desktop - 9` (`55:1310`) kecuali dinyatakan lokal.

### 7.1 Sidebar

| Node ID | Elemen | Posisi | Ukuran | Batas / Catatan |
|---|---|---|---|---|
| `55:1311` | Latar sidebar | (-22, -20) | 380×1110 | Kanan 358, bawah 1090; keluar root kiri 22, atas 20, bawah 66 |
| `55:1312` | Ikon user sidebar | (24, 264) | 61×55 | Kanan 85, bawah 319; pusat y 291.5 |
| `55:1313` | Frame logo | (133, 117) | 69×69 | Kanan 202, bawah 186; pusat (167.5, 151.5) |
| `55:1319` | image 6 | (119, 108) | 98×63 | Kanan 217, bawah 171; pusat (168, 139.5); beririsan dengan `55:1313` |
| `55:1315` | Brand TQA Darussalam | (80, 187) | 246×52 | Kanan 326, bawah 239; pusat x 203; mulai 1 px di bawah frame logo dan 16 px di bawah image |
| `55:1316` | Akun sidebar | (108, 255) | 218×79 | Kanan 326, bawah 334; pusat y 294.5; gap horizontal 23 px dari ikon |
| `55:1317` | Hamburger | (20, 26) | 54×54 | Kanan 74, bawah 80 |
| `71:1665` | Highlight menu aktif | (-9, 614) | 345×71 | Kanan 336, bawah 685; keluar root kiri 9 px; pusat y 649.5 |
| `55:1321` | Teks Dashboard | (108, 346) | 246×52 | Kanan 354, bawah 398; pusat y 372 |
| `55:1322` | Ikon Dashboard | (34, 339) | 46×46 | Kanan 80, bawah 385; pusat (57, 362) |
| `55:1327` | Ikon Kelola User (vector bebas) | (37, 417) | 46×35 | Kanan 83, bawah 452; pusat (60, 434.5) |
| `55:1328` | Teks Kelola User | (110, 422) | 246×52 | Kanan 356, bawah 474; pusat y 448 |
| `55:1329` | Teks Mata Pelajaran | (112, 491) | 246×52 | Kanan 358, bawah 543; pusat y 517 |
| `55:1334` | Ikon Mata Pelajaran | (39, 483) | 41×41 | Kanan 80, bawah 524; pusat (59.5, 503.5) |
| `55:1330` | Teks Kelola kelas | (108, 562) | 246×52 | Kanan 354, bawah 614; pusat y 588 |
| `55:1336` | Ikon Kelola kelas | (42, 558) | 36×36 | Kanan 78, bawah 594; pusat (60, 576) |
| `55:1331` | Teks Kelola Jadwal | (108, 638) | 246×52 | Kanan 354, bawah 690; pusat y 664; melewati highlight kanan 18 px dan bawah 5 px |
| `55:1338` | Ikon Kelola Jadwal | (43, 635) | 36×36 | Kanan 79, bawah 671; pusat (61, 653) |
| `55:1332` | Teks Laporan | (108, 704) | 246×52 | Kanan 354, bawah 756; pusat y 730 |
| `55:1340` | Ikon Laporan | (51, 706) | 29×29 | Kanan 80, bawah 735; pusat (65.5, 720.5) |
| `55:1333` | Teks Logout | (110, 773) | 246×52 | Kanan 356, bawah 825; pusat y 799 |
| `55:1342` | Ikon Logout | (43, 771) | 37×37 | Kanan 80, bawah 808; pusat (61.5, 789.5) |

### 7.2 Topbar

| Node ID | Elemen | Posisi | Ukuran | Batas / Catatan |
|---|---|---|---|---|
| `55:1345` | Tanggal | (393, 47) | 297×38 | Kanan 690, bawah 85; pusat y 66 |
| `55:1350` | Lonceng | (1010, 38) | 40×40 | Kanan 1050, bawah 78; pusat (1030, 58) |
| `55:1351` | Group isi lonceng | lokal (6.667, 3.333) | 26.667×33.333 | Di dalam `55:1350`; children `55:1352` 26.667×28.333 di lokal (6.667, 8.333), `55:1353` 6.667×5 di lokal (16.667, 3.333); stroke `#465362` sw2 |
| `55:1349` | Ikon user topbar | (1084, 33) | 49×48 | Kanan 1133, bawah 81; pusat (1108.5, 57) |
| `55:1346` | Akun topbar | (1152, 26) | 218×79 | Kanan 1370, bawah 105; pusat y 65.5 |
| `55:1347` | Frame panah profil | (1425, 48) | 23×46 | Kanan 1448 > root 1440 (**keluar 8 px**); bawah 94; pusat y 71 |
| `55:1354` | Garis topbar | (358, 115) | 1082×2 | Kanan 1440, bawah 117; mulai tepat di tepi kanan sidebar 358 |

### 7.3 Heading, Judul Bagian, dan Toolbar

| Node ID | Elemen | Posisi | Ukuran | Batas / Catatan |
|---|---|---|---|---|
| `55:1355` | Ikon heading | (393, 130) | 99×99 | Kanan 492, bawah 229; pusat (442.5, 179.5) |
| `55:1358` | Judul + subjudul | (493, 137) | 487×78 | Kanan 980, bawah 215; pusat y 176; gap 1 px dari ikon |
| `71:1733` | Judul bagian Daftar Kelas | (420, 247) | 246×52 | Kanan 666, bawah 299; pusat y 273 |
| `71:1735` | Search box | (416, 299) | 383×57 | Kanan 799, bawah 356; r10; stroke `#dce2e7` sw1 |
| `71:1739` | Frame ikon search | (435, 305) | 41×41 | Kanan 476, bawah 346; inset kiri 19, atas 6; pusat y 325.5 |
| `71:1737` | Placeholder Cari Kelas... | (508, 314) | 181×23 | Kanan 689, bawah 337; inset kiri 92; pusat y 325.5 |
| `649:181` | Select Semua Mapel | (808, 299) | 191×57 | Kanan 999, bawah 356; r10; gap 9 px dari search |
| `649:183` | Teks Semua Mapel | (828, 317) | 181×23 | Kanan 1009 > box 999 (**keluar kanan 10 px**); bawah 340 |
| `649:185` | Frame panah select | (996, 319) | 21×42 | Kanan 1017 > box 999 (**keluar 18 px**); bawah 361 > box 356 (**keluar 5 px**); menumpuk tombol Cari |
| `649:188` | Tombol Cari | (1007, 297) | 62×57 | Kanan 1069, bawah 354; r7; 2 px lebih tinggi dari box lain; gap 8 px dari select |
| `649:190` | Teks Cari | (1018, 311) | 209×52 | Kanan 1227 > tombol 1069 (**keluar 158 px**); bawah 363 > tombol 354 (**keluar 9 px**); menumpuk area tombol tambah |
| `649:177` | Tombol + Tambah Jadwal baru | (1148, 299) | 228×57 | Kanan 1376, bawah 356; r7; gap 79 px dari tombol Cari; inset kanan 7 px dari panel 1383 |
| `649:179` | Teks + Tambah Jadwal baru | (1161, 316) | 209×52 | Kanan 1370, bawah 368 > tombol 356 (**keluar bawah 12 px**); inset kiri 13, kanan 6 |

### 7.4 Kartu Jadwal (`435:157` Group 31)

- Group bounds: `420..1383 × 389..570` (963×181).

| Node ID | Elemen | Posisi | Ukuran | Batas / Catatan |
|---|---|---|---|---|
| `71:1744` | Panel kartu | (420, 389) | 963×181 | Kanan 1383, bawah 570; fill `#ffffff`, stroke `#dce2e7` sw1, r10, DROP_SHADOW `#61b55c80` r4 (0,4) opacity 0.5 |
| `71:1746` | Judul MUTAWASSIT A | (522, 417) | 286×30 | Kanan 808, bawah 447; auto resize HEIGHT |
| `71:1750` | Frame ring ikon | (428, 439) | 85×85 | Kanan 513, bawah 524; vector `71:1751` lokal (7.083, 7.083) 70.833×70.833 `#e5f4f1` |
| `71:1748` | Frame ikon ruang | (443, 454) | 55×55 | Kanan 498, bawah 509; vector `71:1749` lokal (10.3125, 6.876) 34.375×41.238 `#0c6b53` |
| `71:1757` | Vector ikon kapasitas | (522, 452) | 17×12 | Kanan 539, bawah 464; `#000000`, sw0.03125; bebas tanpa frame |
| `72:1788` | Teks Kapasitas : 23 | (550, 450) | 89×16 | Kanan 639, bawah 466 |
| `71:1759` | Frame ikon jumlah santri | (660, 450) | 14×14 | Kanan 674, bawah 464; vector `71:1760` lokal (1.75, 1.167) 10.5×11.667 `#000000` |
| `71:1761` | Teks Jumlah Santri : 20 | (685, 450) | 122×16 | Kanan 807, bawah 466; gap 11 px dari ikon |
| `139:1432` | Vector ikon lokasi | (524, 475) | 13×14 | Kanan 537, bawah 489; `#000000`; bebas tanpa frame |
| `139:1444` | Teks R1 (Dalam Masjid) | (550, 474) | 110×16 | Kanan 660, bawah 490; gap 13 px dari ikon |
| `435:143` | Frame ikon mapel | (522, 496) | 16×16 | Kanan 538, bawah 512; vector `435:144` lokal (1, 3.0698) 14×9.93 `#000000` |
| `996:189` | Teks Tahsin (parent root) | (550, 494) | 128×34 | Kanan 678, bawah 528; beririsan dengan text box `996:187` |
| `435:145` | Frame ikon pengajar | (522, 517) | 17×17 | Kanan 539, bawah 534; vector `435:146` lokal (2.125, 2.125) 12.75×12.75 `#000000` |
| `996:187` | Teks Ustzh. Welly (parent root) | (550, 517) | 106×31 | Kanan 656, bawah 548; beririsan dengan text box `996:189` |
| `71:1767` | Badge 16 Pertemuan | (1196, 439) | 122×30 | Kanan 1318, bawah 469; r20; `#e5f4f1`; pusat x 1257 |
| `73:1811` | Frame ikon timer | (1205, 446) | 15×15 | Kanan 1220, bawah 461; vectors `73:1812` lokal (1.7304, 1.2988) 7.198×3.571 dan `73:1813` lokal (2.1875, 3.1625) 10.625×10.625 |
| `71:1776` | Teks 16  Pertemuan | (1226, 446) | 85×17 | Kanan 1311, bawah 463 |
| `71:1763` | Tombol Atur Jadwal | (1179, 474) | 156×40 | Kanan 1335, bawah 514; r10; fill `#e5f4f1`, stroke `#0c6b53` sw2; pusat x 1257 |
| `71:1765` | Teks Atur Jadwal | (1196, 482) | 122×17 | Kanan 1318, bawah 499; pusat x 1257 |
| `71:1771` | Frame panah Atur Jadwal | (1304.391, 476) | 24.011×24.011 | Kanan 1328.402, bawah 500.011; vector `71:1772` lokal (3.0005, 3.0014) 18.01×18.01; menumpuk text box `71:1765` 13.61×17 px |
| `435:150` | Bg tombol edit | (1059, 473) | 55×44 | Kanan 1114, bawah 517; r5; `#fef3c7` |
| `435:147` | Frame ikon edit | (1069, 478) | 34×34 | Kanan 1103, bawah 512; vector `435:148` lokal (5.6667, 2.8333) 22.667×28.333 `#fbbc05` sw1; pusat (1086, 495) |
| `435:155` | Bg tombol hapus | (1119, 473) | 55×44 | Kanan 1174, bawah 517; r5; `#fee2e2`; gap 5 px dari bg edit |
| `435:152` | Frame ikon hapus | (1130, 478) | 33×33 | Kanan 1163, bawah 511; vector `435:153` lokal (3.09375, 2.0625) 26.813×28.875 `#a51f23` sw0.5; pusat (1146.5, 494.5) |

Ruang kosong: area panel bawah 570 − konten terendah `996:187` (548) = 22 px; area konten di bawah kartu (y570–1024) kosong.

## 8. Hubungan dan Alignment Antarkomponen

- **Struktur datar**: 44 child langsung berada di bawah root tanpa wrapper/container per section; hanya panel kartu yang dibungkus `Group 31` (`435:157`). Tidak ada `layoutMode`/Auto Layout yang dikembalikan.
- **Sidebar**:
  - Logo: frame `55:1313` (133–202 × 117–186) dan image `55:1319` (119–217 × 108–171) beririsan pada area x 133–202, y 117–171 (69×54 px). Pusat logo frame 167.5 vs image 168 (selisih 0.5 px); tepi kiri berbeda 14 px, kanan 15 px, atas 9 px, bawah 15 px.
  - Brand `55:1315` 80–326 × 187–239 berpusat x 203: +35.5 px dari pusat logo frame, +35 px dari pusat image; mulai 1 px di bawah frame logo (186) dan 16 px di bawah image (171).
  - Akun: ikon `55:1312` 24–85 × 264–319; teks `55:1316` 108–326 × 255–334; gap horizontal 23 px; tinggi teks 79 vs ikon 55.
  - Hamburger `55:1317` 20–74 × 26–80.
  - Highlight aktif `71:1665`: -9–336 × 614–685; keluar root kiri 9 px. Teks aktif `55:1331` 108–354 × 638–690 melewati highlight kanan **18 px** (336→354) dan bawah **5 px** (685→690); pusat y teks 664 vs highlight 649.5 (**+14.5 px**).
  - Posisi teks menu x 108/110/112; y 346/422/491/562/638/704/773; jarak vertikal antar teks 76/69/71/76/66/69 px.
  - Ukuran ikon menu: 46×46, 46×35, 41×41, 36×36, 36×36, 29×29, 37×37; ikon `55:1327` berupa vector bebas tanpa frame.
  - Pusat y teks menu − pusat y ikon: +10 / +13.5 / +13.5 / +12 / +11 / +9.5 / +9.5 px.
  - Tepi kanan text box menu: 354/356/358/354/354/354/356; `55:1329` menyentuh tepi kanan sidebar 358.
- **Topbar**:
  - Tanggal `55:1345` 393–690 × 47–85; lonceng `55:1350` 1010–1050 × 38–78 (gap 320 px); ikon user `55:1349` 1084–1133 × 33–81 (gap 34); akun `55:1346` 1152–1370 × 26–105 (gap 19); panah `55:1347` 1425–1448 × 48–94 (gap 55; keluar root kanan 8 px).
  - Pusat y elemen topbar 57–71 px (rentang 14 px); lingkar tanggal 66, lonceng 58, ikon user 57, akun 65.5, panah 71.
  - Garis `55:1354` 358–1440 × 115–117 sejajar tepi kanan sidebar 358 dan tepi kanan root 1440.
- **Heading dan toolbar**:
  - Ikon heading `55:1355` 393–492 × 130–229; teks `55:1358` 493–980 × 137–215; **gap hanya 1 px** (492→493); pusat y teks 176 vs ikon 179.5 (teks 3.5 px lebih atas).
  - `Daftar Kelas` `71:1733` 420–666 × 247–299; gap 32 px dari bawah heading (215→247); bottom text box 299 tepat bertemu top toolbar 299.
  - Search `71:1735` 416–799 × 299–356; ikon `71:1739` 435–476 × 305–346 (inset kiri 19, atas 6); placeholder `71:1737` 508–689 × 314–337 (inset kiri 92); pusat y ikon/placeholder 325.5 vs pusat box 327.5 (−2 px).
  - Select `649:181` 808–999 × 299–356; teks `649:183` 828–1009 × 317–340 melewati kanan box 10 px; panah frame `649:185` 996–1017 × 319–361 melewati kanan box 18 px, bawah box 5 px, dan menumpuk tombol Cari `649:188` x1007–1017 (10 px), y319–354 (35 px); vector `649:186` melewati bounds frame 21×42 (kanan +8.259, bawah +13.055).
  - Tombol Cari `649:188` 1007–1069 × 297–354 (h57, 2 px lebih tinggi dari search/select/tambah y299–356); teks `649:190` 1018–1227 × 311–363 melewati kanan tombol **158 px**, bawah **9 px**, dan masuk area tombol tambah `649:177` pada x1148–1227 (79 px), y311–356 (45 px).
  - Gap horizontal toolbar: search→select 9 px (799→808); select→Cari 8 px (999→1007); Cari→tambah 79 px (1069→1148). Tinggi search/select/tambah 57 px; tombol Cari juga 57 px tetapi 2 px lebih tinggi posisinya.
  - Tombol tambah `649:177` 1148–1376 × 299–356; teks `649:179` 1161–1370 × 316–368 (inset kiri 13, kanan 6; melewati bawah tombol 12 px). Tepi kanan tombol 1376 = inset 7 px dari panel/title kanan 1383; search kiri 416 = 4 px kiri dari panel/title 420.
- **Kartu jadwal**:
  - Panel `71:1744` 420–1383 × 389–570.
  - Judul `71:1746` 522–808 × 417–447; ikon ring `71:1750` 428–513 × 439–524 (85×85); ikon ruang `71:1748` 443–498 × 454–509; judul mulai x 522, gap 9 px dari frame ring; judul dan frame ring beririsan y 439–447 tetapi tidak beririsan x.
  - Baris kapasitas: ikon `71:1757` 522–539 × 452–464; teks `72:1788` 550–639 × 450–466.
  - Baris jumlah santri: ikon `71:1759` 660–674 × 450–464; teks `71:1761` 685–807 × 450–466; gap 11 px dari ikon; gap 21 px dari akhir teks Kapasitas (639→660).
  - Baris ruang: ikon `139:1432` 524–537 × 475–489; teks `139:1444` 550–660 × 474–490; gap 13 px.
  - Baris mapel: ikon `435:143` 522–538 × 496–512; teks `996:189` 550–678 × 494–528.
  - Baris pengajar: ikon `435:145` 522–539 × 517–534; teks `996:187` 550–656 × 517–548.
  - Text box `996:189` dan `996:187` beririsan y 517–528 (11 px) dan sama-sama mulai x 550; keduanya child root, bukan child `Group 31`.
  - Badge `71:1767` 1196–1318 × 439–469 (r20); timer `73:1811` 1205–1220 × 446–461; teks `71:1776` 1226–1311 × 446–463.
  - Tombol `Atur Jadwal` `71:1763` 1179–1335 × 474–514 (r10, stroke `#0c6b53` sw2); teks `71:1765` 1196–1318 × 482–499 (pusat x 1257); arrow `71:1771` 1304.391–1328.402 × 476–500.011 menumpuk text box teks pada **13.61×17 px**.
  - Edit bg `435:150` 1059–1114 × 473–517 (r5); ikon `435:147` 1069–1103 × 478–512; pusat bg (1086.5, 495) vs ikon (1086, 495).
  - Hapus bg `435:155` 1119–1174 × 473–517 (r5); ikon `435:152` 1130–1163 × 478–511; pusat bg (1146.5, 495) vs ikon (1146.5, 494.5).
  - Gap edit→hapus 5 px (1114→1119); hapus→Atur 5 px (1174→1179); Atur→panel kanan 48 px (1335→1383). Tombol edit/hapus setinggi 44 px di y473–517; tombol Atur setinggi 40 px di y474–514 (selisih atas 1 px, bawah 3 px).

---

## 9. Temuan Masalah Terkonfirmasi dari Metadata (23 butir)

1. **Hanya ada satu kartu kelas** (`435:157`) dan tidak ada pagination/daftar kelas lain di frame; apakah memang hanya satu kelas atau data contoh belum dapat dipastikan.
2. **Dua teks kartu berada di luar GROUP panel**: `996:187` (`Ustzh. Welly`) dan `996:189` (`Tahsin`) parent-nya root, bukan `435:157`, meski koordinatnya berada di dalam batas panel `71:1744` (x 550; y 517 dan 494).
3. **Text box `Tahsin` dan `Ustzh. Welly` beririsan** secara vertikal 11 px (y 517–528) dan sama-sama mulai x 550.
4. **Text box tombol Cari melewati tombolnya**: `649:190` (1018–1227 × 311–363) vs tombol `649:188` (1007–1069 × 297–354) — keluar kanan 158 px dan bawah 9 px; menumpuk area tombol tambah pada x 1148–1227 (79 px) × y 311–356 (45 px).
5. **Teks select melewati box**: `649:183` kanan 1009 > box `649:181` kanan 999 (10 px).
6. **Panah select melewati box dan menumpuk tombol Cari**: frame `649:185` (996–1017 × 319–361) keluar kanan 18 px/bawah 5 px dari box select 808–999 × 299–356; menumpuk `649:188` (1007–1069 × 297–354) pada 10×35 px; vector `649:186` (lokal (16.775, 32.358) 12.484×22.697) melewati bounds frame 21×42 (kanan +8.259, bawah +13.055).
7. **Panah topbar keluar root dan vektornya melewati frame**: frame `55:1347` kanan 1448 > root 1440 (8 px); vector `55:1348` lokal (18.373, 35.439) 13.673×24.859 melewati frame 23×46 (kanan +9.046, bawah +14.298).
8. **Tombol Cari tidak sejajar vertikal**: `649:188` y 297–354 (h57) vs search/select/tambah y 299–356 (h57): 2 px lebih tinggi; text box Cari bottom 363 melewati tombol 9 px.
9. **Heading icon–text hanya terpisah 1 px**: icon `55:1355` kanan 492, text `55:1358` kiri 493; pusat y 179.5 vs 176 (selisih 3.5 px).
10. **Judul `Daftar Kelas` dan toolbar bersentuhan**: bottom text box `71:1733` 299 = top search `71:1735` 299.
11. **Offset horizontal tidak seragam**: search `71:1735` kiri 416 vs panel/title kiri 420 (4 px); tombol tambah kanan 1376 vs panel kanan 1383 (7 px inset).
12. **Panah Atur Jadwal menumpuk teks**: `71:1771` (1304.391–1328.402 × 476–500.011) beririsan dengan text box `71:1765` (1196–1318 × 482–499) pada 13.61×17 px.
13. **Tombol aksi kartu tidak sejajar tinggi**: edit/hapus bg y 473–517 (h44), tombol Atur y 474–514 (h40), selisih atas 1 px dan bawah 3 px.
14. **Sidebar logo/image beririsan dan brand tidak sepusat**: `55:1313` 133–202 × 117–186 vs `55:1319` 119–217 × 108–171 (irisan 69×54 px); pusat x brand 203 vs logo 167.5/image 168.
15. **Highlight aktif tidak selaras dengan teks Kelola Jadwal**: highlight `71:1665` -9–336 × 614–685; teks `55:1331` 108–354 × 638–690 → keluar kanan 18 px/bawah 5 px; pusat y teks +14.5 px; highlight keluar root kiri 9 px.
16. **Ikon menu sidebar tidak seragam**: ukuran 46×46, 46×35, 41×41, 36×36, 36×36, 29×29, 37×37; teks x 108/110/112; jarak vertikal menu 66–76 px; satu ikon (`55:1327`) berupa vector bebas tanpa frame.
17. **Ikon detail kartu memakai `#000000`** pada `139:1432`, `71:1757`, `71:1760`, `435:144`, `435:146`, berbeda dari ikon UI lain (`#0c6b53`, `#465362`, `#ffffff`); `139:1432` dan `71:1757` berupa vector bebas tanpa frame, dan `71:1757` memakai strokeWeight 0.03125 vs ikon lain 1.
18. **Metadata tipografi tidak lengkap**: `55:1316` dan `55:1346` tanpa `fontSize`; `55:1358` tanpa `fontName` dan `fontSize`; `textAlignHorizontal`/`textAlignVertical` tidak dikembalikan untuk seluruh 25 teks.
19. **Ukuran font di dalam kartu bervariasi**: 11 (4 detail: `72:1788`, `139:1444`, `71:1761`, `71:1776`), 12 (mapel & pengajar), 13 (`Atur Jadwal`), 20 (judul); tinggi line box mapel/pengajar 34/31 px vs detail lain 16–17 px.
20. **Ketidakkonsistenan copy**: dua spasi pada `55:1345` (`Oktober  2026`) dan `71:1776` (`16  Pertemuan`); spasi sebelum titik dua pada `72:1788`/`71:1761`; `Kelola kelas` dan `Tambah Jadwal baru` huruf kecil; istilah `Cari Kelas...` vs `Semua Mapel` vs `Kelola Jadwal`/`Daftar Kelas`.
21. **Hidden fill dan batas root**: 25 node memiliki fill `#ffffff` `visible: false` (23 FRAME + 2 INSTANCE); root `clipsContent: true`; sidebar `55:1311` keluar batas root kiri 22/atas 20/bawah 66 px.
22. **Efek hanya pada panel**: `DROP_SHADOW #61b55c80` radius 4 offset (0,4) opacity 0.5 pada `71:1744`; node lain tidak mengembalikan `effects`.
23. **Kontras terhitung dari metadata (bukan hasil uji render)**: `#ffffff` di atas `#2dd4c0` ≈ **1.86:1**; `#fbbc05` di atas `#fef3c7` ≈ **1.53:1**. Pembanding terhitung: `#ffffff` di `#0c6b53` ≈ 6.47:1; `#0c6b53` di `#e5f4f1` ≈ 5.71:1; `#647182` di `#ffffff` ≈ 4.97:1; `#a51f23` di `#fee2e2` ≈ 6.09:1.

---

## 10. Potensi Masalah Visual yang Belum Diverifikasi (13 butir)

> Seluruh butir di bawah ini adalah potensi berdasarkan metadata/geometri bounding box, **bukan** hasil inspeksi render visual. Bounding box teks adalah line box, bukan batas glyph; overflow geometri tidak otomatis membuktikan teks/glyph terpotong atau bertabrakan.

1. **Tampilan tombol Cari**: text box 209×52 (`649:190`) melewati tombol 62×57 (`649:188`) dan masuk area tombol tambah; berpotensi membuat glyph/alignment tampak aneh, meluber, atau bertabrakan. Posisi glyph aktual belum dilihat.
2. **Clipping panah select dan topbar**: vector `649:186` dan `55:1348` berada di luar bounds frame `clipsContent: true`; frame panah juga keluar dari box/root. Apakah panah tampak terpotong/sebagian hilang perlu render visual.
3. **Panah select menumpuk tombol Cari**: frame `649:185` keluar dari box select dan beririsan dengan area tombol `649:188`; berpotensi tampak tidak rapi.
4. **Overlap text box `Tahsin` dan `Ustzh. Welly`**: kedua text box beririsan 11 px; apakah glyph benar-benar bertabrakan atau hanya kotak teks besar yang tidak menampilkan tumpang tindih belum terverifikasi.
5. **Overlap panah Atur Jadwal dengan teks**: frame `71:1771` beririsan dengan text box `71:1765`; kemungkinan ikon panah menimpa teks perlu dirender.
6. **Alignment optis heading**: gap ikon–teks hanya 1 px dan pusat y berbeda 3.5 px; apakah tampak terlalu rapat/tidak sejajar secara optis belum diverifikasi.
7. **Highlight sidebar vs teks putih**: jika glyph teks aktif masuk area `#2dd4c0`, kontras putih (±1.86:1 hasil hitung metadata) berpotensi rendah; perlu render aktual.
8. **Kontras ikon edit**: `#fbbc05` di atas `#fef3c7` (±1.53:1 hasil hitung metadata) berpotensi rendah; perlu dirender untuk memastikan ikon tetap terbaca.
9. **Hidden fill `#ffffff` pada 25 node** (23 FRAME + 2 INSTANCE): jika properti `visible: false` tidak dihormati saat render/ekspor, berpotensi muncul kotak putih pada ikon/instance; harus dicatat sebagai metadata fill tersembunyi, bukan langsung dianggap terlihat.
10. **Clipping elemen yang keluar batas**: root `clipsContent: true`; sidebar keluar kiri 22/atas 20/bawah 66 px, highlight keluar kiri 9 px, panah topbar keluar kanan 8 px, frame/vector panah select keluar dari box select. Bagian yang keluar berpotensi terpotong/terlihat patah saat dirender.
11. **Logo ganda/tumpang tindih di sidebar**: `55:1313` (frame ikon) beririsan dengan `55:1319` (`image 6`) pada 69×54 px; mungkin dua aset logo yang saling menimpa atau placeholder gambar. Logo bertumpuk belum tentu kesalahan tanpa konfirmasi visual.
12. **Area bawah kartu kosong dan hanya satu kartu**: ruang y 570–1024 kosong tanpa pagination/kartu kedua; bisa jadi desain memang untuk satu kelas, tetapi perlu konfirmasi apakah ada state/data lain.
13. **Vector yatim tanpa frame**: `55:1327` (46×35, `#ffffff`, sw 0.03125), `139:1432` (13×14, `#000000`, sw1), `71:1757` (17×12, `#000000`, sw 0.03125); tidak dibungkus frame/komponen seperti ikon lain sehingga berpotensi aset sisa atau ikon yang belum dirapikan.

---

## 11. Informasi yang Tidak Dikembalikan atau Gagal Diperoleh

**Gagal baca node: 0.** Seluruh 102 node berhasil diambil melalui `nodes get` root `55:1310` (`maxDepth: 1`) dan `nodes get_batch` per kelompok kecil (≤7 child langsung); seluruh `truncated` tuntas dan tidak ada node yang gagal dibaca. Namun sebagian atribut tidak dikembalikan oleh respons metadata (**10 kategori**):

| No | Informasi tidak tersedia | Cakupan | Dampak pada audit |
|---|---|---|---|
| 1 | `textAlignHorizontal` / `textAlignVertical` | seluruh 25 node `TEXT` | Alignment teks (kiri/tengah/kanan) tidak dapat dipastikan dari metadata; hanya posisi text box yang tersedia |
| 2 | `fontSize` | `55:1316`, `55:1346` (akun sidebar & topbar) | Ukuran font akun tidak diketahui |
| 3 | `fontName` dan `fontSize` | `55:1358` (heading `Kelola Jadwal\nKelola data Jadwal TQA Darussalam`) | Jenis dan ukuran font heading tidak terkonfirmasi |
| 4 | Nilai numerik `lineHeight` | seluruh teks (`unit: AUTO`) | Line height aktual hanya bisa diperkirakan dari tinggi text box |
| 5 | `layoutMode`, `itemSpacing`, padding, alignment sumbu | semua node | Tidak dapat dipastikan apakah ada Auto Layout; terindikasi tidak ada |
| 6 | `constraints`, `reactions` (prototype), binding variabel/style, `componentId`/`mainComponent` | semua node | Relasi komponen, prototipe, dan design token tidak terverifikasi |
| 7 | Konten/pixel `IMAGE` fill | `55:1319` | Isi gambar logo tidak dapat dilihat tanpa render |
| 8 | `maxLines` bernilai `null` | seluruh teks | Tidak ada batas baris yang terpasang (konsisten dengan `textTruncation: DISABLED`) |
| 9 | Batas glyph aktual, blend mode, opacity level node, rotasi | semua node | Overlap/kontras/rotasi hanya bisa disimpulkan dari bounding box + warna metadata |
| 10 | Inspeksi render/screenshot | seluruh frame | Semua temuan visual di bagian 10 berstatus potensi, belum diverifikasi |

Catatan tambahan:

- **Render visual belum dilakukan**: tidak ada screenshot/export yang diambil dalam audit ini; posisi glyph aktual, clipping oleh frame/root, ketebalan efek, dan penampakan aset gambar belum dapat dipastikan.
- **State UI dan perilaku interaksi** (hover, focus, disabled, loading, error, empty state, dropdown terbuka, modal tambah/edit/hapus) tidak dikembalikan/tidak ditemukan pada metadata.
- **Responsivitas** di luar 1440×1024 tidak tersedia.
- **Status data dummy**: apakah satu kartu, nama pengajar `Ustzh. Welly`, kapasitas 23, jumlah santri 20, dan `16  Pertemuan` merupakan data contoh belum dapat dipastikan.
- **Tidak ada error tool yang tercatat** pada audit Desktop - 9: pembacaan per batch kecil berhasil dan tidak ada node yang perlu diulang karena timeout/kegagalan koneksi.

---

## 12. Prioritas Verifikasi

1. **Render visual toolbar** — tombol `Cari` (`649:188`/`649:190`), panah select (`649:185`/`649:186`), dan perpotongannya dengan tombol tambah; ini temuan geometri terbesar (overflow text box Cari 158 px ke kanan dan 9 px ke bawah).
2. **Render kartu jadwal** — overlap text box `996:187`/`996:189`, overlap panah `71:1771` dengan teks `71:1765`, serta alignment badge `71:1767`, tombol `Atur Jadwal`, dan tombol aksi edit/hapus.
3. **Render topbar & sidebar** — clipping panah `55:1347` di tepi kanan root, logo ganda `55:1313` + `55:1319`, highlight aktif `71:1665` vs teks `55:1331`, dan kontras `#ffffff` di `#2dd4c0` (±1.86:1 hasil hitung).
4. **Render ikon kartu** — kontras `#fbbc05` di `#fef3c7` (±1.53:1 hasil hitung) dan warna ikon `#000000` yang berbeda dari ikon UI lain.
5. **Konfirmasi konten** — apakah halaman memang hanya menampilkan satu kelas, apakah `55:1319` adalah logo final, dan apakah dua spasi (`Kamis, 15 Oktober  2026`, `16  Pertemuan`), spasi sebelum titik dua, serta kapitalisasi (`Kelola kelas`, `Tambah Jadwal baru`) disengaja.
6. **Lengkapi metadata** — verifikasi di Figma untuk 3 teks tanpa font/size (`55:1316`, `55:1346`, `55:1358`) dan seluruh teks tanpa alignment, karena 25 text box tidak memiliki `textAlign*`.

---

## 13. Status Audit dan Kesimpulan

- **Koneksi & identitas**: FigCraft `design-1` terhubung (`connected: true`); file `TQA Darussalam (Copy)`, page `Page 1`, root `55:1310` (`Desktop - 9`), 1440×1024, fill `#f9fafc`, `clipsContent: true`, tanpa efek di root.
- **Cakupan**: **102 node unik** — 1 root + **44 child langsung** + **57 node internal**; kedalaman maks 3; distribusi 24 `FRAME`, 13 `RECTANGLE`, 2 `INSTANCE`, 25 `TEXT`, 36 `VECTOR`, 2 `GROUP`; 25 node dengan hidden fill `#ffffff`; 0 node `visible: false`.
- **Terverifikasi dari metadata**: identitas/ukuran root; seluruh child langsung dan node internal beserta tipe, posisi, ukuran, fill/stroke, radius, border, efek; seluruh 25 teks dan gaya font yang tersedia; palet warna; hierarki parent-child; geometri overflow/overlap jarak dan offset; perhitungan kontras dari nilai HEX.
- **Belum terverifikasi**: render visual/glyph, clipping aktual, alignment teks, font family/size yang tidak dikembalikan, isi `image 6`, interaksi/state/prototype, binding variabel/style/komponen, komentar/anotasi, dan status data contoh.
- **Ringkasan temuan**: **23 temuan terkonfirmasi dari metadata** (bagian 9) dan **13 potensi masalah visual yang belum diverifikasi** (bagian 10), dengan **10 kategori informasi yang tidak dikembalikan** (bagian 11); **0 node gagal dibaca**.
- **Perubahan**: audit dilakukan **read-only**; tidak ada perubahan pada desain Figma, source code Laravel/Blade/CSS/JavaScript, database, maupun commit Git.
- **Dokumentasi & progres**: hasil audit disimpan di `docs/audit-figma/desktop-9.md`; `point.md` diperbarui mencatat **8 dari 32 frame** telah diaudit. Frame berikutnya: **Desktop - 10** dengan Node ID **`56:1460`** — belum diaudit dan tidak ada asumsi mengenai isi frame tersebut.

