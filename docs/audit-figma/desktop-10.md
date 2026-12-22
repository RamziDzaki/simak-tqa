# Audit Desain Figma — Halaman Kelola Kelas (`Desktop - 10`)

> Audit dilakukan **read-only** menggunakan FigCraft pada channel **`design-1`**.
> File: **TQA Darussalam (Copy)** · Page: **Page 1** · Frame: **Desktop - 10** (`56:1460`) · Tanggal audit: 2026-12-20.
> Tidak ada perubahan pada desain Figma maupun source code aplikasi.
> Pembacaan dilakukan menggunakan `nodes(method: "get")`, `nodes(method: "get_batch")`, `ping`, `get_mode`, dan `get_document_info`; laporan disusun dari metadata FigCraft. Screenshot/render visual belum diperiksa.

## 1. Identitas Frame dan Status Koneksi FigCraft

| Pemeriksaan | Hasil |
|---|---|
| Channel | `design-1` |
| `get_mode` | `connected: true`, latensi tercatat ±8 ms, `pageContext.childCount: 43` |
| `ping` | `connected: true`, latensi tercatat ±10 ms, server/plugin `0.1.0` |
| Dokumen | `TQA Darussalam (Copy)` |
| Page aktif | `Page 1` (ID `0:1`, 43 child pada page) |
| Page lain terdeteksi | `Wireframe Hitam-Putih` (`900:122`, 3 child) — tidak diaudit |
| Node root | `56:1460`, nama `Desktop - 10`, tipe `FRAME` |
| Posisi root di page | x = `6603`, y = `173` |
| Ukuran root | `1440 × 1024 px` |
| Fill root | `#f9fafc`, visible, opacity 1 |
| Corner radius root | `0` |
| `clipsContent` root | `true` |
| `strokeWeight` root | `1`, tetapi tidak ada `strokes` yang dikembalikan |
| Effects root | Tidak ada |
| `visible: false` | **0 node** — seluruh 133 node `visible: true` |
| Hidden fill | **23 node**: 21 `FRAME` + 2 `INSTANCE`, fill `#ffffff` dengan `visible: false` pada fill (bukan node tersembunyi) |
| Jumlah child langsung | **49 node** |
| Total node unik | **133 node** = 1 root + 49 child langsung + 83 node internal |
| Kedalaman maksimum | Level 3 di bawah root |
| Distribusi kedalaman | depth 0 = 1; depth 1 = 49; depth 2 = 71; depth 3 = 12 |
| Node gagal diperoleh | **0 node unik**; ada 4 pembacaan individual vector turunan instance yang gagal koneksi, tetapi datanya tersedia di respons induk (lihat bagian 10) |

Distribusi tipe seluruh 133 node:

| Tipe | Total | Root | Langsung | Internal |
|---|---:|---:|---:|---:|
| `FRAME` | 22 | 1 | 11 | 10 |
| `RECTANGLE` | 26 | 0 | 4 | 22 |
| `INSTANCE` | 2 | 0 | 2 | 0 |
| `VECTOR` | 32 | 0 | 1 | 31 |
| `TEXT` | 47 | 0 | 28 | 19 |
| `GROUP` | 4 | 0 | 3 | 1 |
| **Total** | **133** | **1** | **49** | **83** |

---

## 2. Fungsi dan Isi Halaman

Berdasarkan isi yang benar-benar ditemukan, `Desktop - 10` adalah halaman **Kelola Kelas** untuk pengguna admin TQA Darussalam.

- **Judul halaman**: `Kelola Kelas` dengan subjudul `Kelola kelas pelajaran TQA Darussalam.` (`56:1510`).
- **Peran pengguna**: admin — akun `Admin\nwellyzahra@gmail.com` muncul di sidebar (`56:1467`) dan topbar (`56:1497`).
- **Sidebar**: logo/`image 6`, brand `TQA Darussalam`, akun admin, hamburger, menu Dashboard, Kelola User, Mata Pelajaran, **Kelola kelas** (bertepatan dengan highlight aktif `56:1565`), Kelola Jadwal, Laporan, Logout.
- **Topbar**: tanggal `Kamis, 15 Oktober  2026`, lonceng, ikon user, akun admin, panah profil, garis pemisah.
- **Konten utama**:
  - Tab `Kelas` (aktif, `139:1290` hijau `#0c6b53`) dan `Ruangan` (nonaktif, `139:1291`).
  - Toolbar: search box `Cari Kelas...` dengan ikon kaca pembesar, dan tombol `+ Tambah kelas`.
  - Tabel panel `56:1461` dengan kolom `NO`, `Nama kelas`, `Ruangan`, `Kapasitas`, `Jumlah Santri`, `Status`, `Aksi`.
  - Data 4 baris:

| No | Nama kelas | Ruangan | Kapasitas | Jumlah Santri | Status | Aksi |
|---:|---|---|---:|---:|---|---|
| 1 | `MUTAWASSIT A` | `R1 (Dalam Masjid)` | 23 | 20 | `Tersedia` | edit, hapus |
| 2 | `MUBTADI’` | `R1 (Dalam Masjid)` | 23 | 20 | `Tersedia` | edit, hapus |
| 3 | `MUTQIN` | `R1 (Dalam Masjid)` | 23 | 20 | `Tidak Tersedia` | edit, hapus |
| 4 | `MUTAWASSIT B` | `R1 (Dalam Masjid)` | 23 | 20 | `Tersedia` | edit, hapus |

Catatan fungsi:

- Pada teks ruangan, antara `R1` dan `(Dalam Masjid)` terdapat karakter **U+2028 LINE SEPARATOR**, bukan spasi biasa.
- Tidak ditemukan pagination, footer, modal, empty state, dropdown terbuka, atau kontrol pencarian tambahan pada frame ini.
- Hubungan ke halaman lain hanya dapat dibuktikan dari label navigasi sidebar; tidak ada bukti interaksi/prototype yang dikembalikan metadata.
- Status data (apakah data contoh/dummy) tidak dapat dipastikan dari metadata.

---

## 3. Struktur Layout dan Hierarki Node

### 3.1 Fakta struktur

- Root `56:1460` memiliki **49 child langsung** yang mayoritas datar tanpa wrapper per section.
- Tiga `GROUP` langsung:
  - `139:1289` **Group 15** — bar tab `Kelas`/`Ruangan`, 4 child.
  - `139:1296` **Group 17** — toolbar search + tombol tambah, 5 child langsung + 1 vector turunan frame = 6 node turunan.
  - `139:1295` **Group 16** — panel tabel, 42 child langsung + 8 vector turunan frame aksi = 50 node turunan.
- **16 node teks data tabel** (Nama kelas, Ruangan, Kapasitas, Jumlah Santri untuk 4 baris) adalah **child langsung root**, bukan child `Group 16`.
- Dua `INSTANCE`: `56:1463` (ikon user sidebar) dan `56:1500` (ikon user topbar), keduanya `qlementine-icons:user-16`, masing-masing memiliki 2 vector turunan; `clipsContent: false`. Referensi `componentId`/`mainComponent` tidak dikembalikan.
- Hidden fill 23 node: 2 instance (`56:1463`, `56:1500`) + 21 `FRAME` (`56:1464`, `56:1468`, `56:1473`, `56:1485`, `56:1487`, `56:1489`, `56:1491`, `56:1493`, `56:1498`, `56:1501`, `56:1506`, `56:1514`, `56:1533`, `56:1535`, `56:1537`, `71:1598`, `56:1539`, `56:1541`, `56:1543`, `71:1603`, `435:122`).
- Elemen keluar batas root `1440×1024`:
  - Sidebar `56:1462` di `(-22,-20)` ukuran `380×1110`: keluar kiri 22 px, atas 20 px, bawah 66 px.
  - Highlight menu `56:1565` di `(-9,543)` ukuran `345×71`: keluar kiri 9 px.
  - Frame panah topbar `56:1498` di `(1425,48)` ukuran `23×46`: kanan 1448, keluar kanan root 8 px.
  - Vector panah `56:1499` di dalam frame `56:1498`: posisi lokal `(18.373, 35.439)` ukuran `13.673×24.859`, melewati bounds frame kanan `+9.046 px` dan bawah `+14.298 px`; frame `56:1498` memiliki `clipsContent: true`.
- **Tidak ada** `layoutMode`, `itemSpacing`, padding, Auto Layout, `reactions`, `constraints`, atau wrapper section yang dikembalikan untuk node mana pun.
- Hanya **1 node** yang mengembalikan `boundVariables`: `139:1291` (Rectangle 183, tab nonaktif), dengan fill variable ID `VariableID:878b77a67b096c32faaefcd82ac0fc2d412890ab/13297:134`.

### 3.2 Pengelompokan konseptual child langsung

| Kelompok | Jumlah child langsung |
|---|---:|
| Sidebar (latar, ikon, brand, akun, hamburger, highlight, menu) | 22 |
| Topbar (tanggal, akun, panah, user, lonceng, garis) | 6 |
| Heading (ikon bulat + teks judul) | 2 |
| Group tab `139:1289` | 1 |
| Group toolbar `139:1296` | 1 |
| Group tabel `139:1295` | 1 |
| Teks data tabel di root | 16 |
| **Total** | **49** |

Rincian 49 child langsung tersebut seluruhnya diinventarisasi pada bagian 4.1.

### 3.3 Pohon hierarki ringkas

```text
Desktop - 10 (56:1460, FRAME 1440×1024, 49 child langsung)
├─ Sidebar: 56:1462 … 56:1493 (22 child langsung)
│  ├─ 56:1463 INSTANCE (2 vector)
│  ├─ 56:1464 FRAME (1 vector)
│  ├─ 56:1468 FRAME (1 vector)
│  ├─ 56:1473 FRAME (4 vector)
│  ├─ 56:1485 FRAME (1 vector)
│  ├─ 56:1487 FRAME (1 vector)
│  ├─ 56:1489 FRAME (1 vector)
│  ├─ 56:1491 FRAME (1 vector)
│  └─ 56:1493 FRAME (2 vector)
├─ Topbar: 56:1496, 56:1497, 56:1498 (1 vector), 56:1500 (2 vector),
│  56:1501 (1 GROUP → 2 vector), 56:1505 (6 child langsung)
├─ Heading: 56:1506 (1 vector + FRAME 435:122 → 1 vector), 56:1510
├─ 139:1289 GROUP Group 15 (4 RECTANGLE/TEXT)
├─ 139:1296 GROUP Group 17 (5 child langsung; 56:1514 → 1 vector)
├─ 139:1295 GROUP Group 16 (42 child langsung; 8 FRAME aksi → 8 vector)
└─ 16 TEXT data tabel langsung root:
   996:141, 996:143, 996:145, 996:147,
   996:149, 996:155, 996:157, 996:159,
   996:163, 996:165, 996:167, 996:169,
   996:171, 996:173, 996:175, 996:177
```

---

## 4. Inventaris Seluruh Komponen (133 Node)

**Konvensi koordinat**: posisi child langsung root dan child `GROUP` ditulis dalam koordinat root sesuai respons metadata; posisi child di dalam `FRAME`/`INSTANCE` ditulis lokal terhadap parent. Root `56:1460` sudah diinventarisasi di bagian 1.

### 4.1 Child Langsung Root (49 node)

| No | Node ID | Nama | Tipe | Posisi | Ukuran | Properti / Style |
|---:|---|---|---|---|---|---|
| 1 | `56:1462` | Rectangle 104 | RECTANGLE | (-22,-20) | 380×1110 | fill `#0c6b53`, r5 |
| 2 | `56:1463` | qlementine-icons:user-16 | INSTANCE | (26,259) | 61×55 | hidden fill `#ffffff`; clip false; 2 vector |
| 3 | `56:1464` | icon-park-solid:round | FRAME | (129,117) | 69×69 | hidden fill `#ffffff`; clip true; 1 vector |
| 4 | `56:1466` | TQA Darussalam | TEXT | (74,183) | 246×52 | Poppins SemiBold 25 `#ffffff` |
| 5 | `56:1467` | Admin wellyzahra@gmail.com | TEXT | (108,253) | 218×79 | Poppins SemiBold, fontSize tidak dikembalikan, `#ffffff`; teks `Admin\nwellyzahra@gmail.com` |
| 6 | `56:1468` | lucide:text-align-justify | FRAME | (20,26) | 54×54 | hidden fill `#ffffff`; clip true; 1 vector |
| 7 | `56:1470` | image 6 | RECTANGLE | (115,110) | 98×63 | fill `IMAGE` (isi tidak terbaca) |
| 8 | `56:1565` | Rectangle 184 | RECTANGLE | (-9,543) | 345×71 | fill `#2dd4c0`, r5 |
| 9 | `56:1472` | Dashboard | TEXT | (108,346) | 246×52 | Poppins SemiBold 21 `#ffffff` |
| 10 | `56:1473` | boxicons:dashboard-alt-filled | FRAME | (34,339) | 46×46 | hidden fill `#ffffff`; clip true; 4 vector |
| 11 | `56:1478` | Vector | VECTOR | (37,417) | 46×35 | fill `#ffffff`, `strokeWeight 0.03125`, tanpa stroke; bebas tanpa frame |
| 12 | `56:1479` | Kelola User | TEXT | (110,422) | 246×52 | Poppins SemiBold 21 `#ffffff` |
| 13 | `56:1480` | Mata Pelajaran | TEXT | (112,491) | 246×52 | Poppins SemiBold 21 `#ffffff` |
| 14 | `56:1481` | Kelola kelas | TEXT | (108,562) | 246×52 | Poppins SemiBold 21 `#ffffff` |
| 15 | `56:1482` | Kelola Jadwal | TEXT | (108,638) | 246×52 | Poppins SemiBold 21 `#ffffff` |
| 16 | `56:1483` | Laporan | TEXT | (108,704) | 246×52 | Poppins SemiBold 21 `#ffffff` |
| 17 | `56:1484` | Logout | TEXT | (110,773) | 246×52 | Poppins SemiBold 21 `#ffffff` |
| 18 | `56:1485` | eos-icons:storage-class | FRAME | (39,483) | 41×41 | hidden fill `#ffffff`; clip true; 1 vector |
| 19 | `56:1487` | fluent:conference-room-24-filled | FRAME | (42,558) | 36×36 | hidden fill `#ffffff`; clip true; 1 vector |
| 20 | `56:1489` | ant-design:schedule-filled | FRAME | (43,635) | 36×36 | hidden fill `#ffffff`; clip true; 1 vector |
| 21 | `56:1491` | fluent-mdl2:c-r-m-report | FRAME | (51,706) | 29×29 | hidden fill `#ffffff`; clip true; 1 vector |
| 22 | `56:1493` | basil:logout-solid | FRAME | (43,771) | 37×37 | hidden fill `#ffffff`; clip true; 2 vector |
| 23 | `56:1496` | Kamis, 15 Oktober  2026 | TEXT | (393,47) | 297×38 | Poppins SemiBold 24 `#182433`; dua spasi setelah `Oktober` |
| 24 | `56:1497` | Admin wellyzahra@gmail.com | TEXT | (1152,26) | 218×79 | Poppins SemiBold, fontSize tidak dikembalikan, `#182433`; teks `Admin\nwellyzahra@gmail.com` |
| 25 | `56:1498` | weui:arrow-outlined | FRAME | (1425,48) | 23×46 | hidden fill `#ffffff`; clip true; 1 vector; keluar kanan root 8 px |
| 26 | `56:1500` | qlementine-icons:user-16 | INSTANCE | (1084,33) | 49×48 | hidden fill `#ffffff`; clip false; 2 vector |
| 27 | `56:1501` | akar-icons:bell | FRAME | (1010,38) | 40×40 | hidden fill `#ffffff`; clip true; 1 GROUP (2 vector) |
| 28 | `56:1505` | Rectangle 128 | RECTANGLE | (358,115) | 1082×2 | fill `#dce2e7`, r0 |
| 29 | `56:1506` | icon-park-solid:round | FRAME | (393,130) | 99×99 | hidden fill `#ffffff`; clip true; 1 vector + 1 frame turunan |
| 30 | `56:1510` | Kelola Kelas Kelola kelas pelajaran TQA Darussalam. | TEXT | (493,137) | 487×64 | fill `#182433`; fontName & fontSize tidak dikembalikan; teks `Kelola Kelas\nKelola kelas pelajaran TQA Darussalam.` |
| 31 | `139:1296` | Group 17 | GROUP | (419,346) | 961×64 | 5 child langsung + 1 vector turunan; toolbar |
| 32 | `139:1295` | Group 16 | GROUP | (417,425) | 973×374 | 42 child langsung + 8 vector turunan; tabel |
| 33 | `139:1289` | Group 15 | GROUP | (421,259) | 410×57 | 4 child; tab |
| 34 | `996:141` | MUTAWASSIT A | TEXT | (530,521) | 246×52 | Poppins SemiBold 16 `#182433`; parent root |
| 35 | `996:145` | MUTQIN | TEXT | (530,647) | 246×52 | Poppins SemiBold 16 `#182433`; parent root |
| 36 | `996:147` | MUTAWASSIT B | TEXT | (530,717) | 246×52 | Poppins SemiBold 16 `#182433`; parent root |
| 37 | `996:149` | R1 (Dalam Masjid) | TEXT | (627,509) | 246×48 | Poppins SemiBold 16 `#182433`; teks `R1\u2028(Dalam Masjid)`; parent root |
| 38 | `996:163` | 23 | TEXT | (764,517) | 246×48 | Poppins SemiBold 16 `#182433`; parent root |
| 39 | `996:171` | 20 | TEXT | (886,519) | 246×48 | Poppins SemiBold 16 `#182433`; parent root |
| 40 | `996:173` | 20 | TEXT | (887,586) | 246×48 | Poppins SemiBold 16 `#182433`; parent root |
| 41 | `996:175` | 20 | TEXT | (890,655) | 246×48 | Poppins SemiBold 16 `#182433`; parent root |
| 42 | `996:177` | 20 | TEXT | (891,719) | 246×48 | Poppins SemiBold 16 `#182433`; parent root |
| 43 | `996:165` | 23 | TEXT | (767,592) | 246×48 | Poppins SemiBold 16 `#182433`; parent root |
| 44 | `996:167` | 23 | TEXT | (767,656) | 246×48 | Poppins SemiBold 16 `#182433`; parent root |
| 45 | `996:169` | 23 | TEXT | (767,725) | 246×48 | Poppins SemiBold 16 `#182433`; parent root |
| 46 | `996:155` | R1 (Dalam Masjid) | TEXT | (627,566) | 246×48 | Poppins SemiBold 16 `#182433`; teks `R1\u2028(Dalam Masjid)`; parent root |
| 47 | `996:157` | R1 (Dalam Masjid) | TEXT | (627,637) | 246×48 | Poppins SemiBold 16 `#182433`; teks `R1\u2028(Dalam Masjid)`; parent root |
| 48 | `996:159` | R1 (Dalam Masjid) | TEXT | (627,708) | 246×48 | Poppins SemiBold 16 `#182433`; teks `R1\u2028(Dalam Masjid)`; parent root |
| 49 | `996:143` | MUBTADI’ | TEXT | (530,588) | 246×52 | Poppins SemiBold 16 `#182433`; apostrof U+2019; parent root |

### 4.2 Node Internal (83 node)

#### A. Keturunan Langsung Frame/Instance di Luar Group (23 node; koordinat lokal terhadap parent)

| Parent | Node ID | Tipe / Nama | Posisi lokal | Ukuran | Style |
|---|---|---|---|---|---|
| `56:1463` | `I56:1463;14:14` | VECTOR | (19.0625,13.75) | 22.875×20.625 | fill `#ffffff` |
| `56:1463` | `I56:1463;14:15` | VECTOR | (0,0) | 61×55 | fill `#ffffff` |
| `56:1464` | `56:1465` | VECTOR | (5.75,5.75) | 57.5×57.5 | fill + stroke `#ffffff` sw2 |
| `56:1468` | `56:1469` | VECTOR | (6.75,11.25) | 40.5×31.5 | stroke `#ffffff` sw5, tanpa fill |
| `56:1473` | `56:1474` | VECTOR | (24.917,5.75) | 15.333×19.167 | fill `#ffffff` |
| `56:1473` | `56:1475` | VECTOR | (5.75,5.75) | 15.333×11.5 | fill `#ffffff` |
| `56:1473` | `56:1476` | VECTOR | (24.917,28.75) | 15.333×11.5 | fill `#ffffff` |
| `56:1473` | `56:1477` | VECTOR | (5.75,21.083) | 15.333×19.167 | fill `#ffffff` |
| `56:1485` | `56:1486` | VECTOR | (3.417,6.833) | 35.875×30.754 | fill `#ffffff` |
| `56:1487` | `56:1488` | VECTOR | (6,3.0005) | 24×30 | fill `#ffffff` |
| `56:1489` | `56:1490` | VECTOR | (2.25,5.625) | 31.5×24.75 | fill `#ffffff` |
| `56:1491` | `56:1492` | VECTOR | (0,0) | 27.188×27.188 | fill `#ffffff` |
| `56:1493` | `56:1494` | VECTOR | (17.344,6.552) | 13.104×23.896 | fill `#ffffff` |
| `56:1493` | `56:1495` | VECTOR | (5.394,12.11) | 18.674×12.764 | fill `#ffffff` |
| `56:1498` | `56:1499` | VECTOR | (18.373,35.439) | 13.673×24.859 | fill `#465362`; melewati bounds frame +9.046 kanan, +14.298 bawah |
| `56:1500` | `I56:1500;14:14` | VECTOR | (15.3125,12) | 18.375×18 | fill `#0c6b53` |
| `56:1500` | `I56:1500;14:15` | VECTOR | (0,0) | 49×48 | fill `#0c6b53` |
| `56:1501` | `56:1502` | GROUP / Group | (6.666,3.333) | 26.667×33.333 | 2 vector turunan |
| `56:1502` | `56:1503` | VECTOR | (6.666,8.333) | 26.667×28.333 | stroke `#465362` sw2, tanpa fill |
| `56:1502` | `56:1504` | VECTOR | (16.667,3.333) | 6.667×5 | stroke `#465362` sw2, tanpa fill |
| `56:1506` | `56:1507` | VECTOR | (8.25,8.25) | 82.5×82.5 | fill `#e5f4f1` |
| `56:1506` | `435:122` | FRAME / fluent:conference-room-24-filled | (20,20) | 59×59 | hidden fill `#ffffff`; clip true; child `435:123` |
| `435:122` | `435:123` | VECTOR | (9.833,4.917) | 39.333×49.165 | fill `#0c6b53` |

#### B. Child `139:1289` Group 15 — Tab (4 node; koordinat absolut root)

| Node ID | Nama | Tipe | Posisi | Ukuran | Style |
|---|---|---|---|---|---|
| `139:1290` | Rectangle 143 | RECTANGLE | (421,259) | 162×57 | fill `#0c6b53`, r7 — tab aktif |
| `139:1291` | Rectangle 183 | RECTANGLE | (583,259) | 162×57 | fill `#747480` opacity **0.08**, stroke `#dce2e7` sw1, r7; fill terikat variable; tab nonaktif |
| `139:1292` | Kelas | TEXT | (470,273) | 204×29 | Poppins SemiBold 17 `#ffffff` |
| `139:1293` | Ruangan | TEXT | (627,273) | 204×29 | Poppins SemiBold 17 `#465362` |

#### C. Child `139:1296` Group 17 — Toolbar (6 node)

| Node ID | Parent | Nama | Tipe | Posisi | Ukuran | Style |
|---|---|---|---|---|---|---|
| `56:1511` | `139:1296` | Rectangle 155 | RECTANGLE | (1024,346) | 343×57 | fill `#0c6b53`, r7 — tombol tambah |
| `56:1512` | `139:1296` | + Tambah kelas | TEXT | (1115,358) | 265×52 | Poppins SemiBold 19 `#ffffff` |
| `56:1513` | `139:1296` | Rectangle 102 | RECTANGLE | (419,346) | 573×57 | fill `#ffffff`, stroke `#dce2e7` sw1, r10 — search box |
| `56:1514` | `139:1296` | basil:search-outline | FRAME | (425,355) | 41×41 | hidden fill `#ffffff`; clip true; child `56:1515` |
| `56:1515` | `56:1514` | Vector | VECTOR | lokal (5.845,5.846) | 29.756×29.754 | fill `#465362` |
| `56:1516` | `139:1296` | Cari Kelas... | TEXT | (484,364) | 181×23 | Poppins Medium 16 `#647182` |

#### D1. Child Langsung `139:1295` Group 16 — Tabel (42 node; koordinat absolut root)

| No | Node ID | Nama | Tipe | Posisi | Ukuran | Style |
|---:|---|---|---|---|---|---|
| 1 | `56:1461` | Rectangle 132 | VECTOR | (417,425) | 963×374 | fill `#ffffff`, r10, DROP_SHADOW `#61b55c80` r4 offset (0,4) opacity 0.5 — panel tabel |
| 2 | `56:1517` | Rectangle 173 | RECTANGLE | (1105,512) | 115×42 | fill `#e6f8ec`, r7 |
| 3 | `56:1518` | Rectangle 177 | RECTANGLE | (1105,580) | 115×42 | fill `#e6f8ec`, r7 |
| 4 | `71:1592` | Rectangle 186 | RECTANGLE | (1105,708) | 115×42 | fill `#e6f8ec`, r7 |
| 5 | `56:1519` | Rectangle 178 | RECTANGLE | (1105,646) | 115×42 | fill `#fee2e2`, r7 |
| 6 | `56:1520` | Rectangle 148 | RECTANGLE | (417,425) | 963×77 | fill `#f1f7f5`, r10 — latar header |
| 7 | `56:1521` | NO | TEXT | (449,450) | 120×52 | Poppins Bold 17 `#0c6b53` |
| 8 | `56:1526` | Nama kelas | TEXT | (473,449) | 218×52 | Poppins Bold 17 `#0c6b53` |
| 9 | `56:1527` | Kapasitas | TEXT | (835,450) | 120×52 | Poppins Bold 17 `#0c6b53` |
| 10 | `139:1434` | Ruangan | TEXT | (705,450) | 120×52 | Poppins Bold 17 `#0c6b53` |
| 11 | `56:1528` | Jumlah Santri | TEXT | (945,450) | 155×52 | Poppins Bold 17 `#0c6b53` |
| 12 | `56:1570` | Status | TEXT | (1132,451) | 155×52 | Poppins Bold 17 `#0c6b53` |
| 13 | `56:1529` | Aksi | TEXT | (1270,450) | 120×52 | Poppins Bold 17 `#0c6b53` |
| 14 | `56:1522` | Rectangle 58 | RECTANGLE | (1232,512) | 55×44 | fill `#fef3c7`, stroke `#fef3c7` sw1, r5 — bg edit baris 1 |
| 15 | `56:1523` | Rectangle 179 | RECTANGLE | (1232,579) | 55×44 | fill `#fef3c7`, stroke `#fef3c7` sw1, r5 |
| 16 | `56:1524` | Rectangle 181 | RECTANGLE | (1232,645) | 55×44 | fill `#fef3c7`, stroke `#fef3c7` sw1, r5 |
| 17 | `71:1596` | Rectangle 187 | RECTANGLE | (1232,712) | 55×44 | fill `#fef3c7`, stroke `#fef3c7` sw1, r5 |
| 18 | `56:1525` | Rectangle 180 | RECTANGLE | (1232,512) | 55×44 | **identik/duplikat dengan `56:1522`**; fill + stroke `#fef3c7` sw1, r5 |
| 19 | `56:1530` | Rectangle 156 | RECTANGLE | (1293,512) | 55×44 | fill `#fee2e2`, stroke `#fee2e2` sw1, r5 — bg hapus baris 1 |
| 20 | `56:1531` | Rectangle 182 | RECTANGLE | (1293,579) | 55×44 | fill `#fee2e2`, stroke `#fee2e2` sw1, r5 |
| 21 | `56:1532` | Rectangle 183 | RECTANGLE | (1293,645) | 55×44 | fill `#fee2e2`, stroke `#fee2e2` sw1, r5 |
| 22 | `71:1601` | Rectangle 188 | RECTANGLE | (1293,711) | 55×44 | fill `#fee2e2`, stroke `#fee2e2` sw1, r5 |
| 23 | `56:1533` | fe:edit | FRAME | (1243,517) | 34×34 | hidden fill `#ffffff`; clip true; child `56:1534` |
| 24 | `56:1535` | fe:edit | FRAME | (1243,583) | 34×34 | hidden fill `#ffffff`; clip true; child `56:1536` |
| 25 | `56:1537` | fe:edit | FRAME | (1243,649) | 34×34 | hidden fill `#ffffff`; clip true; child `56:1538` |
| 26 | `71:1598` | fe:edit | FRAME | (1243,716) | 34×34 | hidden fill `#ffffff`; clip true; child `71:1599` |
| 27 | `56:1539` | fluent:delete-32-filled | FRAME | (1304,518) | 33×33 | hidden fill `#ffffff`; clip true; child `56:1540` |
| 28 | `56:1541` | fluent:delete-32-filled | FRAME | (1304,585) | 33×33 | hidden fill `#ffffff`; clip true; child `56:1542` |
| 29 | `56:1543` | fluent:delete-32-filled | FRAME | (1304,650) | 33×33 | hidden fill `#ffffff`; clip true; child `56:1544` |
| 30 | `71:1603` | fluent:delete-32-filled | FRAME | (1304,716) | 33×33 | hidden fill `#ffffff`; clip true; child `71:1604` |
| 31 | `56:1545` | Tersedia | TEXT | (1123,519) | 84×29 | Poppins SemiBold 18 `#096147` |
| 32 | `56:1546` | Tersedia | TEXT | (1123,588) | 99×29 | Poppins SemiBold 18 `#096147` |
| 33 | `71:1594` | Tersedia | TEXT | (1127,716) | 99×29 | Poppins SemiBold 18 `#096147` |
| 34 | `56:1547` | Tidak Tersedia | TEXT | (1123,653) | 80×29 | Poppins SemiBold 15 `#a51f23`; `lineHeight: PIXELS 15` |
| 35 | `56:1548` | 1 | TEXT | (458,526) | 24×34 | Poppins SemiBold 16 `#182433` |
| 36 | `56:1555` | 2 | TEXT | (458,590) | 24×34 | Poppins SemiBold 16 `#182433` |
| 37 | `56:1556` | 3 | TEXT | (458,652) | 24×34 | Poppins SemiBold 16 `#182433` |
| 38 | `70:1578` | 4 | TEXT | (458,720) | 24×34 | Poppins SemiBold 16 `#182433` |
| 39 | `56:1557` | Rectangle 135 | RECTANGLE | (422,566) | 953×2 | fill `#e9edf0`, r5 |
| 40 | `56:1558` | Rectangle 175 | RECTANGLE | (422,632) | 953×2 | fill `#e9edf0`, r5 |
| 41 | `56:1559` | Rectangle 176 | RECTANGLE | (422,698) | 953×2 | fill `#e9edf0`, r5 |
| 42 | `70:1576` | Rectangle 185 | RECTANGLE | (426,764) | 953×2 | fill `#e9edf0`, r5 |

#### D2. Vector Turunan Frame Aksi di Group 16 (8 node; koordinat lokal terhadap parent)

| Parent | Node ID | Tipe | Posisi lokal | Ukuran | Style |
|---|---|---|---|---|---|
| `56:1533` | `56:1534` | VECTOR | (5.667,2.833) | 22.667×28.333 | fill `#fbbc05` — ikon edit |
| `56:1535` | `56:1536` | VECTOR | (5.667,2.833) | 22.667×28.333 | fill `#fbbc05` |
| `56:1537` | `56:1538` | VECTOR | (5.667,2.833) | 22.667×28.333 | fill `#fbbc05` |
| `71:1598` | `71:1599` | VECTOR | (5.667,2.833) | 22.667×28.333 | fill `#fbbc05` |
| `56:1539` | `56:1540` | VECTOR | (3.094,2.063) | 26.813×28.875 | fill `#a51f23` — ikon hapus |
| `56:1541` | `56:1542` | VECTOR | (3.094,2.063) | 26.813×28.875 | fill `#a51f23` |
| `56:1543` | `56:1544` | VECTOR | (3.094,2.063) | 26.813×28.875 | fill `#a51f23` |
| `71:1603` | `71:1604` | VECTOR | (3.094,2.063) | 26.813×28.875 | fill `#a51f23` |

**Rekap inventaris**: root 1 + child langsung 49 + internal (A 23 + B 4 + C 6 + D1 42 + D2 8 = 83) = **133 node**.

---

## 5. Tipografi dan Seluruh Teks (47 Node `TEXT`)

### 5.1 Aturan global seluruh 47 teks

- **Font**: 46 node memakai **Poppins** — 38 `SemiBold`, 7 `Bold`, 1 `Medium`; 1 node (`56:1510`) tidak mengembalikan `fontName`.
- **Font size tidak dikembalikan**: `56:1467`, `56:1497`, `56:1510` (`56:1510` juga tanpa `fontName`).
- **Line height**: `AUTO` untuk 46 node; `56:1547` memakai `PIXELS: 15`.
- **Letter spacing**: `PERCENT: 0` untuk seluruh 47 node.
- **Text auto resize**: `NONE` untuk seluruh 47 node.
- **Text truncation**: `DISABLED`; `maxLines: null` untuk seluruh 47 node.
- **Alignment**: `textAlignHorizontal` dan `textAlignVertical` tidak dikembalikan untuk seluruh 47 node.
- **Fill**: seluruh teks visible, opacity 1; warna dirinci di tabel.
- **Bounding box** di bawah adalah text box/line box dari metadata, **bukan** batas glyph aktual.

### 5.2 Rincian per node

| Node ID | Parent | Teks | Font / Weight | Size | Warna | Bounding box (x,y; W×H) | Catatan |
|---|---|---|---|---:|---|---|---|
| `56:1466` | root | `TQA Darussalam` | Poppins SemiBold | 25 | `#ffffff` | (74,183); 246×52 | brand sidebar |
| `56:1467` | root | `Admin\nwellyzahra@gmail.com` | Poppins SemiBold | tidak dikembalikan | `#ffffff` | (108,253); 218×79 | akun sidebar |
| `56:1472` | root | `Dashboard` | Poppins SemiBold | 21 | `#ffffff` | (108,346); 246×52 | menu |
| `56:1479` | root | `Kelola User` | Poppins SemiBold | 21 | `#ffffff` | (110,422); 246×52 | menu |
| `56:1480` | root | `Mata Pelajaran` | Poppins SemiBold | 21 | `#ffffff` | (112,491); 246×52 | menu |
| `56:1481` | root | `Kelola kelas` | Poppins SemiBold | 21 | `#ffffff` | (108,562); 246×52 | menu dekat highlight aktif |
| `56:1482` | root | `Kelola Jadwal` | Poppins SemiBold | 21 | `#ffffff` | (108,638); 246×52 | menu |
| `56:1483` | root | `Laporan` | Poppins SemiBold | 21 | `#ffffff` | (108,704); 246×52 | menu |
| `56:1484` | root | `Logout` | Poppins SemiBold | 21 | `#ffffff` | (110,773); 246×52 | menu |
| `56:1496` | root | `Kamis, 15 Oktober  2026` | Poppins SemiBold | 24 | `#182433` | (393,47); 297×38 | dua spasi setelah `Oktober` |
| `56:1497` | root | `Admin\nwellyzahra@gmail.com` | Poppins SemiBold | tidak dikembalikan | `#182433` | (1152,26); 218×79 | akun topbar |
| `56:1510` | root | `Kelola Kelas\nKelola kelas pelajaran TQA Darussalam.` | tidak dikembalikan | tidak dikembalikan | `#182433` | (493,137); 487×64 | heading halaman; diakhiri titik |
| `139:1292` | `139:1289` | `Kelas` | Poppins SemiBold | 17 | `#ffffff` | (470,273); 204×29 | tab aktif |
| `139:1293` | `139:1289` | `Ruangan` | Poppins SemiBold | 17 | `#465362` | (627,273); 204×29 | tab nonaktif |
| `56:1512` | `139:1296` | `+ Tambah kelas` | Poppins SemiBold | 19 | `#ffffff` | (1115,358); 265×52 | tombol tambah |
| `56:1516` | `139:1296` | `Cari Kelas...` | Poppins Medium | 16 | `#647182` | (484,364); 181×23 | placeholder |
| `56:1521` | `139:1295` | `NO` | Poppins Bold | 17 | `#0c6b53` | (449,450); 120×52 | header tabel |
| `56:1526` | `139:1295` | `Nama kelas` | Poppins Bold | 17 | `#0c6b53` | (473,449); 218×52 | header tabel |
| `56:1527` | `139:1295` | `Kapasitas` | Poppins Bold | 17 | `#0c6b53` | (835,450); 120×52 | header tabel |
| `139:1434` | `139:1295` | `Ruangan` | Poppins Bold | 17 | `#0c6b53` | (705,450); 120×52 | header tabel |
| `56:1528` | `139:1295` | `Jumlah Santri` | Poppins Bold | 17 | `#0c6b53` | (945,450); 155×52 | header tabel |
| `56:1570` | `139:1295` | `Status` | Poppins Bold | 17 | `#0c6b53` | (1132,451); 155×52 | header tabel |
| `56:1529` | `139:1295` | `Aksi` | Poppins Bold | 17 | `#0c6b53` | (1270,450); 120×52 | header tabel |
| `56:1545` | `139:1295` | `Tersedia` | Poppins SemiBold | 18 | `#096147` | (1123,519); 84×29 | status baris 1 |
| `56:1546` | `139:1295` | `Tersedia` | Poppins SemiBold | 18 | `#096147` | (1123,588); 99×29 | status baris 2 |
| `71:1594` | `139:1295` | `Tersedia` | Poppins SemiBold | 18 | `#096147` | (1127,716); 99×29 | status baris 4 |
| `56:1547` | `139:1295` | `Tidak Tersedia` | Poppins SemiBold | 15 | `#a51f23` | (1123,653); 80×29 | `lineHeight: PIXELS 15`; status baris 3 |
| `56:1548` | `139:1295` | `1` | Poppins SemiBold | 16 | `#182433` | (458,526); 24×34 | nomor baris |
| `56:1555` | `139:1295` | `2` | Poppins SemiBold | 16 | `#182433` | (458,590); 24×34 | nomor baris |
| `56:1556` | `139:1295` | `3` | Poppins SemiBold | 16 | `#182433` | (458,652); 24×34 | nomor baris |
| `70:1578` | `139:1295` | `4` | Poppins SemiBold | 16 | `#182433` | (458,720); 24×34 | nomor baris |
| `996:141` | root | `MUTAWASSIT A` | Poppins SemiBold | 16 | `#182433` | (530,521); 246×52 | data di luar `Group 16` |
| `996:143` | root | `MUBTADI’` | Poppins SemiBold | 16 | `#182433` | (530,588); 246×52 | apostrof U+2019 |
| `996:145` | root | `MUTQIN` | Poppins SemiBold | 16 | `#182433` | (530,647); 246×52 | data di luar `Group 16` |
| `996:147` | root | `MUTAWASSIT B` | Poppins SemiBold | 16 | `#182433` | (530,717); 246×52 | data di luar `Group 16` |
| `996:149` | root | `R1\u2028(Dalam Masjid)` | Poppins SemiBold | 16 | `#182433` | (627,509); 246×48 | U+2028 LINE SEPARATOR |
| `996:155` | root | `R1\u2028(Dalam Masjid)` | Poppins SemiBold | 16 | `#182433` | (627,566); 246×48 | U+2028 LINE SEPARATOR |
| `996:157` | root | `R1\u2028(Dalam Masjid)` | Poppins SemiBold | 16 | `#182433` | (627,637); 246×48 | U+2028 LINE SEPARATOR |
| `996:159` | root | `R1\u2028(Dalam Masjid)` | Poppins SemiBold | 16 | `#182433` | (627,708); 246×48 | U+2028 LINE SEPARATOR |
| `996:163` | root | `23` | Poppins SemiBold | 16 | `#182433` | (764,517); 246×48 | kapasitas baris 1 |
| `996:165` | root | `23` | Poppins SemiBold | 16 | `#182433` | (767,592); 246×48 | kapasitas baris 2 |
| `996:167` | root | `23` | Poppins SemiBold | 16 | `#182433` | (767,656); 246×48 | kapasitas baris 3 |
| `996:169` | root | `23` | Poppins SemiBold | 16 | `#182433` | (767,725); 246×48 | kapasitas baris 4 |
| `996:171` | root | `20` | Poppins SemiBold | 16 | `#182433` | (886,519); 246×48 | jumlah santri baris 1 |
| `996:173` | root | `20` | Poppins SemiBold | 16 | `#182433` | (887,586); 246×48 | jumlah santri baris 2 |
| `996:175` | root | `20` | Poppins SemiBold | 16 | `#182433` | (890,655); 246×48 | jumlah santri baris 3 |
| `996:177` | root | `20` | Poppins SemiBold | 16 | `#182433` | (891,719); 246×48 | jumlah santri baris 4 |

### 5.3 Catatan tipografi dan copy (fakta metadata)

- **U+2028 LINE SEPARATOR** muncul pada 4 teks ruangan (`996:149`, `996:155`, `996:157`, `996:159`) di antara `R1` dan `(Dalam Masjid)`.
- **U+2019 RIGHT SINGLE QUOTATION MARK** dipakai pada `MUBTADI’` (`996:143`).
- Dua spasi pada `Kamis, 15 Oktober  2026` (`56:1496`).
- Inkonsistensi kapitalisasi/istilah: `Kelola Kelas` (heading) vs `Kelola kelas` (sidebar); `+ Tambah kelas` huruf kecil; `Cari Kelas...` kapital dengan tiga titik; header `NO` kapital penuh; subjudul diakhiri titik.
- Ukuran font bervariasi 15–25 px: status normal 18 px vs `Tidak Tersedia` 15 px; data tabel 16 px; header 17 px; tombol tambah 19 px.
- Karena seluruh teks `textAutoResize: NONE`, `textTruncation: DISABLED`, dan `textAlign*` tidak dikembalikan, kecukupan ruang dan posisi glyph aktual belum dapat dipastikan tanpa render.

---

## 6. Warna dan Seluruh Properti Visual

### 6.1 Fill dan palet warna

Distribusi fill dari seluruh 133 node:

| Warna / tipe fill | Jumlah | Penggunaan utama |
|---|---:|---|
| `#f9fafc` | 1 | background root |
| `#0c6b53` | 13 | sidebar, tab aktif, tombol tambah, teks header tabel, ikon/teks |
| `#ffffff` visible | 27 | teks putih, panel tabel, search box, ikon |
| `#ffffff` hidden (`visible:false`) | 23 | hidden fill pada 21 FRAME + 2 INSTANCE |
| `IMAGE` | 1 | `56:1470` image 6 |
| `#2dd4c0` | 1 | highlight menu `56:1565` |
| `#182433` | 23 | teks utama, data tabel, nomor baris |
| `#465362` | 3 | ikon topbar/filter |
| `#dce2e7` | 1 | garis topbar `56:1505` |
| `#e5f4f1` | 1 | lingkaran ikon heading `56:1507` |
| `#647182` | 1 | placeholder `Cari Kelas...` |
| `#e6f8ec` | 3 | latar status `Tersedia` |
| `#fee2e2` | 5 | latar hapus 4 baris + latar status `Tidak Tersedia` |
| `#f1f7f5` | 1 | latar header tabel `56:1520` |
| `#fef3c7` | 5 | latar edit 4 baris + satu duplikat |
| `#fbbc05` | 4 | ikon edit |
| `#a51f23` | 5 | ikon hapus 4 + teks `Tidak Tersedia` |
| `#096147` | 3 | teks status `Tersedia` |
| `#e9edf0` | 4 | garis pemisah baris |
| `#747480` opacity **0.08** | 1 | latar tab nonaktif `139:1291` |

Catatan:

- `139:1291` satu-satunya fill dengan opacity bukan 1: `#747480` pada opacity **0.08**, dengan stroke `#dce2e7` opacity 1.
- 23 hidden fill seluruhnya `#ffffff`; ini status pada properti fill, bukan node `visible:false`.
- Hanya `139:1291` yang mengembalikan `boundVariables` (fill variable `VariableID:878b77a67b096c32faaefcd82ac0fc2d412890ab/13297:134`).
- Tidak ada node `visible:false`.

### 6.2 Warna per area

| Area | Warna yang ditemukan |
|---|---|
| Sidebar | background `#0c6b53`; highlight `#2dd4c0`; teks/ikon menu `#ffffff`; ikon user instance `#ffffff` |
| Topbar | teks `#182433`; garis `#dce2e7`; ikon user `#0c6b53`; lonceng/panah `#465362` |
| Tab | aktif `#0c6b53` + teks `#ffffff`; nonaktif fill `#747480` opacity 0.08 + teks `#465362`; stroke `#dce2e7` |
| Toolbar | search box `#ffffff` + stroke `#dce2e7`; placeholder `#647182`; ikon search `#465362`; tombol tambah `#0c6b53` + teks `#ffffff` |
| Tabel | panel `#ffffff`; header `#f1f7f5`; header teks `#0c6b53`; nomor/data `#182433`; divider `#e9edf0` |
| Status | `Tersedia`: bg `#e6f8ec`, teks `#096147`; `Tidak Tersedia`: bg `#fee2e2`, teks `#a51f23` |
| Tombol aksi | edit bg/stroke `#fef3c7`, ikon `#fbbc05`; hapus bg/stroke `#fee2e2`, ikon `#a51f23` |
| Heading | lingkaran `#e5f4f1`, ikon ruang `#0c6b53`, teks `#182433` |

### 6.3 Stroke

Terdapat 15 node dengan stroke:

| Node ID | Stroke | StrokeWeight |
|---|---|---:|
| `56:1465` | `#ffffff` | 2 |
| `56:1469` | `#ffffff` | 5 |
| `56:1503`, `56:1504` | `#465362` | 2 |
| `56:1513` (search box) | `#dce2e7` | 1 |
| `139:1291` (tab nonaktif) | `#dce2e7` | 1 |
| `56:1522`, `56:1523`, `56:1524`, `71:1596`, `56:1525` | `#fef3c7` | 1 |
| `56:1530`, `56:1531`, `56:1532`, `71:1601` | `#fee2e2` | 1 |

Panel tabel `56:1461` tidak memiliki stroke; batas visualnya berasal dari fill putih + shadow. Search box memakai border `#dce2e7`, sedangkan panel tabel tidak.

### 6.4 Radius

| Radius | Jumlah node | Node |
|---|---:|---|
| `10` | 3 | `56:1513`, `56:1461`, `56:1520` |
| `7` | 7 | `56:1511`, `139:1290`, `139:1291`, `56:1517`, `56:1518`, `56:1519`, `71:1592` |
| `5` | 15 | `56:1462`, `56:1565`, 5 bg edit, 4 bg hapus, 4 divider |
| `0` | 57 | node non-teks/non-group lainnya |
| Tidak ada properti radius | 51 | seluruh 47 TEXT + 4 GROUP |

### 6.5 Shadow dan effects

- Hanya **satu node** memiliki `effects`: `56:1461` (`Rectangle 132`, bertipe VECTOR).
  - `DROP_SHADOW`, visible `true`, radius `4`, warna `#61b55c80`, opacity `0.5`, offset `(0,4)`.
- Root dan seluruh node lain tidak mengembalikan effects.

### 6.6 Konsistensi dan kontras terhitung

Kontras dihitung dari nilai HEX metadata, **bukan** hasil pengamatan render:

| Pasangan | Rasio | Konteks |
|---|---:|---|
| `#ffffff` / `#0c6b53` | **6.47:1** | teks putih sidebar, tab aktif, tombol tambah |
| `#ffffff` / `#2dd4c0` | **1.86:1** | jika glyph teks aktif berada di atas highlight |
| `#096147` / `#e6f8ec` | **6.76:1** | status `Tersedia` |
| `#a51f23` / `#fee2e2` | **6.10:1** | status `Tidak Tersedia` dan ikon hapus |
| `#fbbc05` / `#fef3c7` | **1.53:1** | ikon edit di latar edit |
| `#0c6b53` / `#f1f7f5` | **5.97:1** | header tabel |
| `#647182` / `#ffffff` | **4.97:1** | placeholder search |
| `#182433` / `#f9fafc` | **15.02:1** | teks utama di root |
| `#182433` / `#ffffff` | **15.68:1** | teks di panel |
| `#465362` / `#ffffff` | **7.85:1** | ikon search |
| `#465362` / `#eeeff2` | **6.83:1** | tab nonaktif dengan fill `#747480` 8% di atas root, hasil blend terhitung |
| `#465362` / `#747480` | **1.70:1** | pembanding jika opacity 0.08 diabaikan; bukan hasil render final |

Konsistensi warna:

- Hijau utama `#0c6b53` konsisten untuk sidebar, tab aktif, tombol tambah, header tabel, dan ikon ruang.
- Terdapat beberapa hijau turunan berbeda: `#096147` (status), `#e6f8ec` (status bg), `#e5f4f1` (lingkaran heading), `#f1f7f5` (header tabel). Tidak ada metadata yang menyatakan ini design token yang sama.
- Abu-abu terbagi menjadi `#dce2e7` (border/garis topbar), `#e9edf0` (divider tabel), `#647182` (placeholder), `#465362` (ikon), dan `#747480` (tab nonaktif).
- Pasangan edit/hapus konsisten secara internal, tetapi ikon edit memiliki kontras terhitung rendah terhadap latarnya.

---

## 7. Posisi, Ukuran, Alignment, dan Overflow

### 7.1 Anchor utama

- Root: `1440×1024`, posisi page `(6603,173)`.
- Sidebar berakhir di `x=358`; garis topbar `56:1505` mulai tepat di `x=358` dan berakhir di `x=1440`, pada `y=115–117`.
- Elemen dengan tepi kiri `x=393`: tanggal topbar `56:1496` dan frame ikon heading `56:1506`.
- Anchor konten lain: heading text `x=493`; tab bg `x=421`; toolbar/search `x=419`; panel tabel `x=417`.
- Anchor kanan: panel tabel `x=1380`; toolbar group `x=1380`; teks tombol tambah `x=1380`; teks header Aksi justru sampai `x=1390`.
- Anchor vertikal: heading `y=130–229`; tab `y=259–316`; toolbar `y=346–410`; panel tabel `y=425–799`.
- Jarak vertikal: heading text bawah `201` → tab atas `259` = **58 px**; tab bawah `316` → toolbar atas `346` = **30 px**; toolbar bawah `410` → panel atas `425` = **15 px**.

### 7.2 Sidebar

| Elemen | Bounds | Catatan |
|---|---|---|
| Background `56:1462` | `-22..358 × -20..1090` | keluar root kiri 22, atas 20, bawah 66 |
| Frame logo `56:1464` | `129..198 × 117..186` | 69×69 |
| Image `56:1470` | `115..213 × 110..173` | 98×63; beririsan dengan frame logo 69×56 |
| Brand `56:1466` | `74..320 × 183..235` | beririsan dengan frame logo 69×3; pusat x 197 vs logo 163.5 (+33.5) dan image 164 (+33) |
| Akun ikon `56:1463` | `26..87 × 259..314` | pusat y 286.5 |
| Akun teks `56:1467` | `108..326 × 253..332` | pusat y 292.5; selisih +6 dari ikon |
| Highlight `56:1565` | `-9..336 × 543..614` | keluar root kiri 9 |
| Menu aktif `56:1481` | `108..354 × 562..614` | melewati highlight kanan 18; pusat y 588 vs highlight 578.5 (+9.5); bawah sama 614 |

Posisi menu sidebar:

| Menu | Teks bounds | Ikon bounds / ukuran | Pusat y teks − ikon |
|---|---|---|---:|
| Dashboard | `108..354 × 346..398` | `34..80 × 339..385`; 46×46 | +10 |
| Kelola User | `110..356 × 422..474` | `37..83 × 417..452`; 46×35, vector bebas | +13.5 |
| Mata Pelajaran | `112..358 × 491..543` | `39..80 × 483..524`; 41×41 | +13.5 |
| Kelola kelas | `108..354 × 562..614` | `42..78 × 558..594`; 36×36 | +12 |
| Kelola Jadwal | `108..354 × 638..690` | `43..79 × 635..671`; 36×36 | +11 |
| Laporan | `108..354 × 704..756` | `51..80 × 706..735`; 29×29 | +9.5 |
| Logout | `110..356 × 773..825` | `43..80 × 771..808`; 37×37 | +9.5 |

- Ukuran ikon bervariasi `29×29` sampai `46×46`; `56:1478` adalah vector bebas tanpa frame dengan `strokeWeight 0.03125`.
- Jarak vertikal antar teks menu: `76, 69, 71, 76, 66, 69 px`.
- Jarak horizontal ikon ke teks: `27–32 px`.
- Tepi kanan text box menu: `354/356/358`; `Mata Pelajaran` mencapai tepi sidebar `358`.

### 7.3 Topbar

| Elemen | Bounds | Catatan |
|---|---|---|
| Tanggal `56:1496` | `393..690 × 47..85` | pusat y 66 |
| Lonceng `56:1501` | `1010..1050 × 38..78` | pusat y 58 |
| User `56:1500` | `1084..1133 × 33..81` | pusat y 57 |
| Akun `56:1497` | `1152..1370 × 26..105` | pusat y 65.5 |
| Panah `56:1498` | `1425..1448 × 48..94` | pusat y 71; keluar root kanan 8 |
| Garis `56:1505` | `358..1440 × 115..117` | tepat mulai di tepi sidebar |

- Jarak horizontal: tanggal→lonceng `320`; lonceng→user `34`; user→akun `19`; akun→panah `55`.
- Pusat vertikal elemen topbar berkisar `57–71 px` (selisih 14 px).
- Vector `56:1499` di dalam frame panah melewati bounds parent: kanan `+9.046`, bawah `+14.298`; frame memiliki `clipsContent: true`.

### 7.4 Tab dan toolbar

**Group 15 — tab**

- Bounding box group: `421..831 × 259..316` (410×57), tetapi dua background tab hanya menempati `421..745`.
- Tab aktif `139:1290`: `421..583 × 259..316` (162×57).
- Tab nonaktif `139:1291`: `583..745 × 259..316` (162×57); kedua tab bersentuhan di x=583.
- Teks `Kelas` `139:1292`: `470..674 × 273..302` → melewati kanan tab aktif **91 px**.
- Teks `Ruangan` `139:1293`: `627..831 × 273..302` → melewati kanan tab nonaktif **86 px**.
- Kedua text box saling beririsan `47×29 px` pada `627..674 × 273..302`.
- Pusat vertikal teks dan background sama di `y=287.5`; overflow horizontal text box tidak otomatis membuktikan glyph keluar tab.

**Group 17 — toolbar**

- Bounding box: `419..1380 × 346..410` (961×64).
- Search box `56:1513`: `419..992 × 346..403` (573×57).
- Tombol tambah `56:1511`: `1024..1367 × 346..403` (343×57).
- Jarak search→tombol: `992→1024` = **32 px**.
- Ikon search frame `56:1514`: `425..466 × 355..396` (41×41); vector `56:1515` di dalamnya.
- Placeholder `56:1516`: `484..665 × 364..387`; inset kiri 65 dari search box; pusat y 375.5 vs box 374.5 (+1).
- Teks tombol tambah `56:1512`: `1115..1380 × 358..410`; melewati kanan tombol **13 px** dan bawah tombol **7 px**; pusat teks +52 horizontal dan +9.5 vertikal dari tombol.
- Sisi kiri toolbar `419` berjarak 2 px dari panel tabel `417`; sisi kanan panel/toolbar sama di `1380`.

### 7.5 Tabel dan isi baris

**Group 16 dan header**

- Group bounds: `417..1390 × 425..799` (973×374) — melebar 10 px dibanding panel karena text box `Aksi` sampai `1390`.
- Panel `56:1461`: `417..1380 × 425..799` (963×374).
- Header background `56:1520`: `417..1380 × 425..502` (963×77).
- Header text box:

| Header | Bounds | Catatan |
|---|---|---|
| `NO` | `449..569 × 450..502` | beririsan dengan `Nama kelas` 96×51 |
| `Nama kelas` | `473..691 × 449..501` | |
| `Ruangan` | `705..825 × 450..502` | |
| `Kapasitas` | `835..955 × 450..502` | |
| `Jumlah Santri` | `945..1100 × 450..502` | beririsan dengan `Kapasitas` 10×52 |
| `Status` | `1132..1287 × 451..503` | bawah melewati header bg 1 px |
| `Aksi` | `1270..1390 × 450..502` | beririsan dengan `Status` 17×51; melewati panel kanan 10 px |

- Header text box mulai pada y `449`, `450`, dan `451` — tidak seragam.
- Data baris dimulai setelah header `y=502`; divider pertama `y=566`, sehingga jarak header ke divider pertama **64 px**.

**Baris data**

| Baris | Action bg (y) | Nama kelas | Ruangan | Kapasitas | Jumlah Santri | Status text | Status bg |
|---|---:|---|---|---|---|---|---|
| 1 | `512..556` | `530..776 × 521..573` | `627..873 × 509..557` | `764..1010 × 517..565` | `886..1132 × 519..567` | `1123..1207 × 519..548` | `1105..1220 × 512..554` |
| 2 | `579..623` | `530..776 × 588..640` | `627..873 × 566..614` | `767..1013 × 592..640` | `887..1133 × 586..634` | `1123..1222 × 588..617` | `1105..1220 × 580..622` |
| 3 | `645..689` | `530..776 × 647..699` | `627..873 × 637..685` | `767..1013 × 656..704` | `890..1136 × 655..703` | `1123..1203 × 653..682` | `1105..1220 × 646..688` |
| 4 | edit `712..756`; hapus `711..755` | `530..776 × 717..769` | `627..873 × 708..756` | `767..1013 × 725..773` | `891..1137 × 719..767` | `1127..1226 × 716..745` | `1105..1220 × 708..750` |

- Semua teks nama/ruangan/kapasitas/jumlah memakai text box lebar **246 px**, meskipun isinya pendek. Ini menyebabkan text box saling beririsan:
  - Nama kelas ↔ Ruangan: lebar 149 px; tinggi irisan 36/26/38/39 px untuk baris 1–4.
  - Ruangan ↔ Kapasitas: lebar 106–109 px; tinggi 40/22/29/31 px.
  - Kapasitas ↔ Jumlah Santri: lebar 122–126 px; tinggi 46/42/47/42 px.
  - Jumlah Santri ↔ Status text: lebar 9–13 px; tinggi 26–29 px.
- Text box data juga melewati divider:
  - Baris 1: `Nama kelas` melewati divider `566..568` sebanyak 7 px.
  - Baris 2: `Ruangan` mulai tepat di divider `566..568`; `Nama kelas` dan `Kapasitas` melewati divider `632..634` sebanyak 8 px.
  - Baris 3: `Nama kelas` 1 px, `Kapasitas` 6 px, `Jumlah Santri` 5 px melewati divider `698..700`.
  - Baris 4: `Nama kelas` 5 px, `Kapasitas` 9 px, `Jumlah Santri` 3 px melewati divider `764..766`.
- Divider: `56:1557`, `56:1558`, `56:1559` berada di `x=422..1375`; `70:1576` berada di `x=426..1379` — bergeser **4 px** ke kanan.
- Jarak antar divider: `566→632`, `632→698`, `698→764` = **66 px** konsisten.
- Sisa panel di bawah divider terakhir: `799−766` = **33 px**.

**Konsistensi vertikal isi baris**

Pusat vertikal relatif terhadap pusat background aksi (`534`, `601`, `667`, `734`):

| Kolom | Baris 1 | Baris 2 | Baris 3 | Baris 4 | Rentang offset |
|---|---:|---:|---:|---:|---:|
| Nomor | +9 | +6 | +2 | +3 | +2..+9 |
| Nama kelas | +13 | +13 | +6 | +9 | +6..+13 |
| Ruangan | −1 | −11 | −6 | −2 | −11..−1 |
| Kapasitas | +7 | +15 | +13 | +15 | +7..+15 |
| Jumlah Santri | +9 | +9 | +12 | +9 | +9..+12 |
| Status | −0.5 | +1.5 | +0.5 | −3.5 | −3.5..+1.5 |

**Tombol aksi**

- Edit bg: `1232..1287`; hapus bg: `1293..1348`; jarak horizontal **6 px**.
- Edit bg baris 1–4: y `512`, `579`, `645`, `712`; tinggi 44.
- Hapus bg baris 1–4: y `512`, `579`, `645`, `711`; tinggi 44.
- Baris 1 memiliki **dua** edit bg identik: `56:1522` dan `56:1525`, keduanya `(1232,512) 55×44`.
- Baris 4: hapus bg 1 px lebih tinggi dari edit bg.
- Ikon edit 34×34 di x `1243..1277`; ikon hapus 33×33 di x `1304..1337`.
- Pusat ikon terhadap bg berbeda maksimal ±1.5 px; baris 4 ikon edit/hapus berada di y `716` sementara bg di `712/711`.

**Overflow elemen lain**

- Teks tombol tambah melewati container 13 px kanan dan 7 px bawah.
- Teks status baris 2 melewati kanan status bg **2 px**; baris 4 melewati **6 px**.
- Header `Aksi` melewati panel kanan 10 px.
- Frame panah topbar keluar root 8 px; vector panah keluar frame 9.046/14.298 px.
- Sidebar keluar root kiri 22/atas 20/bawah 66 px; highlight keluar kiri 9 px.

---

## 8. Temuan Terkonfirmasi dari Metadata (18 temuan)

Seluruh overlap/overflow di bawah adalah **geometri bounding box dari metadata**, bukan bukti glyph bertabrakan atau tampilan terpotong. Verifikasi render diperlukan sebelum menyatakan dampak visual.

| ID | Prioritas | Temuan terkonfirmasi | Bukti Node ID dan angka | Dampak / alasan prioritas |
|---|---|---|---|---|
| **T-01** | P2 | 16 teks data tabel adalah child langsung root, bukan bagian `Group 16` (`139:1295`), dan tidak ada group per baris. | Nama: `996:141`, `996:143`, `996:145`, `996:147`; Ruangan: `996:149`, `996:155`, `996:157`, `996:159`; Kapasitas: `996:163`, `996:165`, `996:167`, `996:169`; Jumlah Santri: `996:171`, `996:173`, `996:175`, `996:177`. `Group 16` hanya memuat 42 child. | Struktur layer tidak mengikuti tampilan tabel; berisiko saat handoff, ekspor, atau binding data. Tidak ada bukti gangguan visual langsung. |
| **T-02** | P1 | Text box data tabel saling beririsan dan beberapa melewati divider baris. | Nama↔Ruangan lebar 149 px, tinggi 36/26/38/39 px (baris 1–4); Ruangan↔Kapasitas 106–109×22–40 px; Kapasitas↔Jumlah Santri 122–126×42–47 px; Jumlah Santri↔Status 9–13×26–29 px. Contoh: `996:141` (`530..776 × 521..573`) ↔ `996:149` (`627..873 × 509..557`). Divider: `56:1557` y566–568, `56:1558` y632–634, `56:1559` y698–700, `70:1576` y764–766. | Bounding box besar berpotensi menimbulkan tabrakan glyph, wrap, atau teks tampak menabrak garis; perlu render sebelum diperbaiki. Prioritas P1 karena luas overlap besar dan berdampak langsung pada keterbacaan tabel. |
| **T-03** | P1 | Text box label tab melewati background tab dan saling beririsan. | `139:1292` `Kelas` (`470..674 × 273..302`) melewati tab aktif `139:1290` (`421..583`) **91 px**. `139:1293` `Ruangan` (`627..831 × 273..302`) melewati tab nonaktif `139:1291` (`583..745`) **86 px**. Kedua text box beririsan `47×29 px`; group melebar ke `x=831` sedangkan bar tab berakhir `x=745`. | Tata letak tab berpotensi tampak tidak sejajar atau teks keluar area tab. P1 karena selisih overflow besar dan `textAlign*` tidak tersedia sehingga posisi glyph belum pasti. |
| **T-04** | P1 | Dua pasangan warna memiliki rasio kontras terhitung rendah. | `#ffffff` di atas `#2dd4c0` = **1.86:1** (teks menu putih `56:1481` vs highlight `56:1565`); `#fbbc05` di atas `#fef3c7` = **1.53:1** (ikon edit `56:1534` dkk vs bg edit `56:1522` dkk). | Hitungan metadata menunjukkan risiko keterbacaan; P1 untuk verifikasi visual segera. Bukan klaim kegagalan kontras hasil render karena glyph/blending belum diperiksa. |
| **T-05** | P2 | Dua background tombol edit identik menumpuk 100% pada baris 1. | `56:1522` dan `56:1525`: sama-sama `(1232,512) 55×44`, fill `#fef3c7`, stroke `#fef3c7` sw1, r5. | Duplikasi layer dan pemborosan struktur; berisiko salah edit layer. Dampak visual belum tentu ada karena warna sama; P2. |
| **T-06** | P1 | Text box header tabel saling beririsan; satu melewati panel dan satu melewati background header. | `56:1521` NO (`449..569 × 450..502`) ↔ `56:1526` Nama kelas (`473..691 × 449..501`) overlap 96×51; `56:1527` Kapasitas (`835..955`) ↔ `56:1528` Jumlah Santri (`945..1100`) overlap 10×52; `56:1570` Status (`1132..1287 × 451..503`) ↔ `56:1529` Aksi (`1270..1390 × 450..502`) overlap 17×51. `Aksi` melewati panel `x=1380` sebanyak 10 px; Status melewati header bg `y=502` sebanyak 1 px. | Berpotensi menimbulkan tabrakan glyph atau label kolom tampak tidak rapi. P1 karena beberapa overlap besar dan letaknya di header utama tabel. |
| **T-07** | P2 | Status `Tidak Tersedia` berbeda gaya dari `Tersedia`; beberapa text box status keluar dari pill. | `56:1547`: Poppins SemiBold 15, `lineHeight: PIXELS 15`, lebar 80; `56:1545`/`56:1546`/`71:1594`: Poppins SemiBold 18, `lineHeight: AUTO`, lebar 84/99/99. Text box `56:1546` kanan `1222` > bg `56:1518` kanan `1220` (+2 px); `71:1594` kanan `1226` > bg `71:1592` kanan `1220` (+6 px). | Inkonsistensi tipografi status dan potensi teks tidak simetris di dalam pill; P2 karena tidak terbukti menyebabkan clipping glyph. |
| **T-08** | P2 | Posisi/ukuran text box data tabel tidak konsisten antar baris dan pusat vertikalnya bergeser terhadap tombol aksi. | Kapasitas `996:163` x=764 vs `996:165`/`167`/`169` x=767 (+3); Jumlah Santri x=886/887/890/891 (+5 dari baris 1 ke 4). Tinggi text box nama 52 vs kolom lain 48. Terhadap pusat bg aksi (`534/601/667/734`): nama +6..+13; ruangan −11..−1; kapasitas +7..+15; jumlah santri +9..+12; nomor +2..+9; status −3.5..+1.5. Jarak vertikal y nama 67/59/70; ruangan 57/71/71. | Berpotensi membuat kolom/baris tampak tidak sejajar secara optis. Berdasarkan metadata text box; alignment glyph belum diketahui. P2. |
| **T-09** | P2 | Text box label tombol tambah melewati tombol dan tidak berpusat pada tombol. | `56:1512` `1115..1380 × 358..410` vs tombol `56:1511` `1024..1367 × 346..403`: overflow kanan **13 px**, bawah **7 px**; pusat teks +52 px horizontal dan +9.5 px vertikal dari pusat tombol. | Berpotensi label terlihat bergeser/terlalu kanan-bawah. P2 karena text align tidak tersedia sehingga posisi glyph aktual belum pasti. |
| **T-10** | P3 | Baris 4 memiliki penyimpangan geometri kecil dibanding baris lain. | Divider `70:1576` x=`426..1379` vs tiga divider lain `422..1375` (bergeser 4 px). Delete bg `71:1601` y=`711` vs edit bg `71:1596` y=`712` (baris 1–3 sejajar). Pusat ikon aksi berbeda hingga ±1.5 px dari pusat bg-nya. | Perbedaan halus; P3 karena kecil dan dampak visual belum terverifikasi. |
| **T-11** | P2 | Heading hanya berjarak 1 px dari ikon dan pusat vertikalnya berbeda. | Ikon `56:1506` `393..492 × 130..229` (pusat y 179.5) vs teks `56:1510` `493..980 × 137..201` (pusat y 169): gap **1 px**, selisih pusat y **10.5 px**, teks lebih tinggi. | Berpotensi tampak terlalu rapat/tidak sejajar secara optis. P2; tidak ada overlap geometri. |
| **T-12** | P2 | Frame logo beririsan dengan `image 6`; teks brand tidak berpusat pada logo. | `56:1464` `129..198 × 117..186` (69×69) vs `56:1470` `115..213 × 110..173` (98×63): overlap **69×56**. Brand `56:1466` `74..320 × 183..235` overlap 3 px dengan frame logo; pusat x brand 197 vs logo 163.5 (+33.5) dan image 164 (+33). | Berpotensi tampil logo ganda/tumpang tindih dan brand tidak simetris. P2; isi `image 6` tidak diketahui sehingga apakah overlap disengaja belum pasti. |
| **T-13** | P2 | Highlight menu aktif tidak sejajar dengan text box menu serta keluar batas root. | Highlight `56:1565` `-9..336 × 543..614`; teks `56:1481` `108..354 × 562..614`: text box melewati kanan highlight **18 px**, pusat y teks +9.5 px, bawah sama. Highlight keluar root kiri 9 px; sidebar `56:1462` keluar root kiri 22/atas 20/bawah 66 px. | Berpotensi highlight tampak tidak pas dengan menu aktif dan berisiko terpotong root `clipsContent:true`. P2. |
| **T-14** | P3 | Ikon menu sidebar tidak seragam ukuran/penempatannya; satu ikon berupa vector bebas. | Ukuran ikon `56:1473` 46×46; `56:1478` 46×35 (vector bebas, `strokeWeight 0.03125`); `56:1485` 41×41; `56:1487` 36×36; `56:1489` 36×36; `56:1491` 29×29; `56:1493` 37×37. Teks menu x=108/110/112; gap kiri ikon–teks 27–32 px; offset pusat y teks terhadap ikon +9.5 hingga +13.5 px. | Berpotensi tampak tidak konsisten secara optis, tetapi kecil dan belum tentu mengganggu. P3. |
| **T-15** | P2 | Frame/vector panah topbar keluar bounds; pusat vertikal elemen topbar bervariasi. | `56:1498` `1425..1448 × 48..94`: keluar root kanan 8 px. Vector `56:1499` lokal `(18.373,35.439) 13.673×24.859` dalam frame `23×46`: melewati kanan +9.046, bawah +14.298; frame `clipsContent:true`. Pusat y topbar: user 57, lonceng 58, akun 65.5, tanggal 66, panah 71 (rentang 14 px). | Berpotensi panah terpotong dan topbar tampak tidak sejajar. P2. |
| **T-16** | P3 | 23 node memiliki hidden fill `#ffffff` (`visible:false` pada fill); tidak ada node `visible:false`. | 21 FRAME + 2 INSTANCE (`56:1463`, `56:1500`); seluruh node `visible:true`. | Metadata fill perlu dipahami saat ekspor/implementasi; P3 karena secara semantik fill disembunyikan dan belum terbukti tampil. |
| **T-17** | P2 | Metadata tipografi tidak lengkap untuk verifikasi paritas. | `56:1510` tanpa `fontName` dan `fontSize`; `56:1467` dan `56:1497` tanpa `fontSize`; seluruh 47 TEXT tanpa `textAlignHorizontal`/`textAlignVertical`. Semua teks `textAutoResize:NONE`, `textTruncation:DISABLED`, `maxLines:null`. | Menghambat pencocokan tipografi/alignment dengan implementasi. P2; bukan temuan visual. |
| **T-18** | P3 | Karakter dan copy memiliki beberapa anomali/ketidakkonsistenan. | Empat teks ruangan memakai **U+2028 LINE SEPARATOR**: `996:149`, `996:155`, `996:157`, `996:159`; `996:143` memakai U+2019; `56:1496` dua spasi (`Oktober  2026`); `Kelola Kelas` (`56:1510`) vs `Kelola kelas` (`56:1481`); `+ Tambah kelas` lowercase; subjudul diakhiri titik. | Berpotensi line break tak terduga atau ketidakkonsistenan copy. P3; apakah disengaja belum dapat dipastikan. |

---

## 9. Potensi Masalah Visual yang Belum Diverifikasi (14 potensi)

> Seluruh butir di bawah ini adalah potensi berdasarkan metadata/geometri bounding box, **bukan** hasil inspeksi render visual. Bounding box teks adalah line box, bukan batas glyph; overflow geometri tidak otomatis membuktikan teks/glyph terpotong atau bertabrakan.

| ID | Prioritas verifikasi | Potensi masalah visual | Bukti/rujukan | Belum terverifikasi karena |
|---|---|---|---|---|
| **V-01** | P1 | Glyph header/isi tabel bertabrakan, wrap, atau tampak menabrak divider. | T-02, T-06; text box overlap hingga 149×39 dan 96×51. | Text align dan glyph bounds tidak tersedia; render belum diperiksa. |
| **V-02** | P1 | Label tab tampak keluar dari background atau tidak di tengah. | T-03; overflow 91/86 px dan box overlap 47×29. | Posisi glyph aktual dan alignment tidak diketahui. |
| **V-03** | P2 | Label `+ Tambah kelas` tampak bergeser kanan/bawah atau keluar tombol. | T-09; overflow 13/7 px. | Alignment teks dan render belum diperiksa. |
| **V-04** | P2 | Status `Tidak Tersedia` tampak lebih kecil/tidak simetris atau keluar dari pill. | T-07; ukuran 15 vs 18; overflow 2/6 px. | Glyph bounds dan alignment belum diperiksa. |
| **V-05** | P1 | Teks putih menu aktif sulit dibaca di atas highlight `#2dd4c0`. | T-04, T-13; kontras terhitung 1.86:1. | Posisi glyph dan render aktual belum diperiksa. |
| **V-06** | P1 | Ikon edit kuning sulit terlihat di atas latar kuning muda. | T-04; `#fbbc05`/`#fef3c7` = 1.53:1. | Render, ketebalan ikon, dan anti-aliasing belum diperiksa. |
| **V-07** | P2 | Panah topbar terpotong oleh clipping root/frame. | T-15; keluar root 8 px; vector keluar frame 9.046/14.298 px; `clipsContent:true`. | Render clipping aktual belum dilihat. |
| **V-08** | P2 | Logo tampak ganda/tumpang tindih dan brand tidak sepusat. | T-12; overlap logo-image 69×56; selisih pusat 33 px. | Isi `image 6` tidak diketahui dan render belum diperiksa. |
| **V-09** | P3 | Ikon menu sidebar tampak tidak seragam/berat sebelah. | T-14; ukuran 29–46 px; offset vertikal 9.5–13.5 px. | Persepsi optis hanya dapat dinilai lewat render. |
| **V-10** | P2 | Hidden fill `#ffffff` muncul sebagai kotak putih bila renderer/ekspor mengabaikan `visible:false` pada fill. | T-16; 23 node. | Perilaku renderer/ekspor belum diuji. |
| **V-11** | P3 | Pergeseran halus divider baris 4, tombol hapus 1 px, atau tumpukan edit bg terlihat. | T-05, T-10. | Perbedaan kecil dan warna identik; perlu render. |
| **V-12** | P2 | U+2028 menimbulkan line break tak terduga; teks panjang overflow karena `textAutoResize:NONE` dan truncation disabled. | T-17, T-18; `996:149` dkk, `56:1510`, `56:1512`. | Font rendering, line breaking, dan glyph bounds belum diperiksa. |
| **V-13** | P2 | Tab nonaktif tampak gelap/low-contrast jika opacity fill 0.08 tidak diterapkan; blended bg menghasilkan `#eeeff2` (kontras 6.83:1) sedangkan raw `#747480` hanya 1.70:1. | `139:1291`, `139:1293`, fill `#747480` opacity 0.08. | Efek opacity gabungan dan render aktual belum diperiksa. |
| **V-14** | P3 | Heading terlalu rapat/berat sebelah dan pusat vertikal topbar tidak seragam. | T-11, T-15; gap 1 px, selisih pusat 10.5 px, rentang pusat topbar 14 px. | Penilaian optis memerlukan render. |

---

## 10. Keterbatasan Pemeriksaan dan Informasi yang Tidak Diperoleh

### 10.1 Kendala pembacaan FigCraft

- **0 node unik gagal diperoleh**: seluruh 133 node berhasil dibaca dan dihitung.
- Empat pembacaan individual vector turunan instance gagal koneksi (timeout koneksi Figma 10 detik): `I56:1463;14:14`, `I56:1463;14:15`, `I56:1500;14:14`, `I56:1500;14:15`. Data keempatnya tersedia lengkap di respons induk `56:1463` dan `56:1500`, sehingga tetap dihitung.
- `get_current_page` mengembalikan `response_too_large` (528 KB, batas 49 KB). Data page `Page 1` (ID `0:1`, 43 child) diverifikasi melalui `get_document_info` dan `ping`; daftar seluruh child page tidak diambil.
- Tidak ada screenshot, PNG, SVG render, atau pemeriksaan piksel yang dilakukan.

### 10.2 Informasi/atribut yang tidak tersedia

1. **Screenshot/render visual**: tampilan aktual, anti-aliasing, clipping piksel, posisi glyph, ketebalan shadow, dan hasil blend opacity belum diperiksa.
2. **Text alignment dan glyph**: `textAlignHorizontal`/`textAlignVertical` tidak dikembalikan untuk 47 TEXT; batas glyph, font metrics, actual text width, dan line-break aktual tidak tersedia.
3. **Metadata font tidak lengkap**: `56:1510` tanpa `fontName`/`fontSize`; `56:1467`, `56:1497` tanpa `fontSize`.
4. **Prototype/interaksi**: `reactions`, tujuan navigasi, link, keyboard focus, state hover/focus/disabled/loading/error, perilaku pencarian, tab, tombol tambah/edit/hapus, modal, dan dropdown tidak dikembalikan.
5. **Auto Layout dan constraints**: `layoutMode`, padding, `itemSpacing`, alignment sumbu, responsive constraints/breakpoints tidak dikembalikan untuk node mana pun; tidak dapat disimpulkan secara pasti apakah properti tersebut tidak ada di Figma atau hanya tidak diekspos.
6. **Komponen**: `componentId`/`mainComponent`, nama komponen sumber, overrides, dan properti instance untuk `56:1463`/`56:1500` tidak dikembalikan.
7. **Design token/style**: hanya `139:1291` yang mengembalikan `boundVariables`; field `styles`/referensi style lain tidak dikembalikan sehingga kepatuhan design system tidak dapat diverifikasi menyeluruh.
8. **Isi aset gambar**: konten/piksel `56:1470` (`image 6`, fill `IMAGE`) tidak dapat dibaca; bentuk logo sebenarnya tidak diketahui.
9. **Batas visual fill tersembunyi**: status 23 hidden fill `#ffffff` diketahui dari metadata, tetapi apakah benar-benar tidak tampil di semua renderer/ekspor belum diuji.
10. **Makna data dan status desain**: apakah 4 baris data merupakan data contoh/dummy, apakah U+2028/U+2019 disengaja, dan apakah susunan/hierarki saat ini masih draft atau final tidak dapat dipastikan.
11. **Halaman/frame lain**: hanya `Desktop - 10` (`56:1460`) yang diaudit; relasi ke frame lain pada `Page 1` maupun page `Wireframe Hitam-Putih` tidak diverifikasi.

---

## 11. Rekap, Matriks Prioritas, Rekomendasi, dan Kesimpulan

### 11.1 Rekap jumlah temuan

- **Temuan terkonfirmasi dari metadata: 18** (`T-01`–`T-18`).
- **Potensi masalah visual belum diverifikasi: 14** (`V-01`–`V-14`).
- **Total butir audit: 32**.
- **Node tidak terbaca/gagal diperoleh: 0** dari 133 node unik.

### 11.2 Matriks prioritas

| Prioritas | Temuan terkonfirmasi | Potensi visual | Total | Fokus |
|---|---:|---:|---:|---|
| **P0** | 0 | 0 | 0 | Tidak ada temuan metadata yang terbukti kritis/blocking. |
| **P1** | 4 (`T-02`, `T-03`, `T-04`, `T-06`) | 4 (`V-01`, `V-02`, `V-05`, `V-06`) | 8 | Verifikasi render tabel, tab, dan kontras. |
| **P2** | 10 (`T-01`, `T-05`, `T-07`, `T-08`, `T-09`, `T-11`, `T-12`, `T-13`, `T-15`, `T-17`) | 7 (`V-03`, `V-04`, `V-07`, `V-08`, `V-10`, `V-12`, `V-13`) | 17 | Perbaikan struktur, alignment, status, toolbar, logo, topbar, metadata. |
| **P3** | 4 (`T-10`, `T-14`, `T-16`, `T-18`) | 3 (`V-09`, `V-11`, `V-14`) | 7 | Kerapian minor, copy/karakter, konsistensi optis. |
| **Total** | **18** | **14** | **32** | |

### 11.3 Urutan rekomendasi verifikasi/perbaikan

1. **Render visual lebih dulu (P1)** — ambil screenshot/ekspor `Desktop - 10` untuk memeriksa glyph tabel (`T-02`, `T-06`, `V-01`), label tab (`T-03`, `V-02`), kontras highlight `#2dd4c0` (`T-04`, `V-05`), dan ikon edit (`T-04`, `V-06`). Jangan mengubah geometri sebelum alignment glyph diketahui.
2. **Lengkapi metadata tipografi (P2)** — cek `fontName`/`fontSize` pada `56:1510`, `56:1467`, `56:1497`, dan alignment 47 teks (`T-17`) di Figma.
3. **Rapikan struktur tabel (P2)** — pindahkan 16 teks data ke group/row yang sesuai (`T-01`) dan hapus duplikat edit bg `56:1525` atau `56:1522` (`T-05`).
4. **Selaraskan tabel (P1/P2)** — setelah render: header (`T-06`), status `Tidak Tersedia` (`T-07`), posisi/tinggi box data (`T-08`), tombol tambah (`T-09`), serta divider/tombol aksi baris 4 (`T-10`).
5. **Selaraskan komponen lain (P2)** — heading (`T-11`), logo/brand (`T-12`), highlight sidebar (`T-13`), ikon menu (`T-14`), panah topbar (`T-15`), dan kebijakan hidden fill (`T-16`).
6. **Rapikan copy/karakter (P3)** — verifikasi apakah U+2028 pada 4 ruangan disengaja, U+2019, spasi ganda tanggal, dan kapitalisasi (`T-18`, `V-12`).
7. **Uji perilaku opacity/renderer** — pastikan tab nonaktif `139:1291` dan 23 hidden fill dirender konsisten di target ekspor/implementasi (`V-10`, `V-13`).

### 11.4 Kesimpulan status audit

- **Audit metadata: lengkap** — seluruh 133 node (1 root + 49 child langsung + 83 internal) berhasil dibaca; identitas frame, hierarki, tipografi yang tersedia, warna, properti visual, geometri, dan kontras terhitung telah didokumentasikan.
- **Audit visual: belum lengkap** — belum ada pemeriksaan screenshot/render, sehingga `V-01`–`V-14` serta dampak tampilan dari temuan `T-*` tetap berstatus potensi. Diperlukan verifikasi visual, terutama untuk kelompok P1, sebelum desain dijadikan acuan final penyelarasan website.
- **Read-only**: tidak ada perubahan pada desain Figma, source code aplikasi, database, maupun file aplikasi lain. Dokumentasi audit disimpan di `docs/audit-figma/desktop-10.md`.


