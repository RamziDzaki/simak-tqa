# Audit Desain Figma — Halaman Kelola Kelas (Admin) (`Desktop - 32`)

> Audit dilakukan **read-only** menggunakan FigCraft pada channel **`design-1`**.
> File: **TQA Darussalam (Copy)** · Page: **Page 1** · Frame: **Desktop - 32** (`139:1297`) · Tanggal audit: 2026-12-21 s.d. 2026-12-22.
> Tidak ada perubahan pada desain Figma, source code aplikasi, database, maupun Git.
> Pembacaan menggunakan `ping` dan `nodes(method: "get")`/`nodes(method: "get_batch")`. Screenshot/render visual belum diperiksa.
> Pemetaan bagian laporan: **A** = §1–2, **B** = §3, **C** = §4–5, **D** = §5, **E** = §6, **F** = §7, **G** = §8, **H** = §9.1, **I** = §10, **J** = §9.2.
> Konvensi koordinat: **root-local** (0..1440 × 0..1024) memakai `x`/`y` FigCraft apa adanya; anak GROUP **tidak** menambah offset GROUP, anak FRAME menambah posisi frame induknya.
> Rujukan halaman: `Desktop - 32` adalah halaman peran **Admin** (tujuh entri sidebar; menu aktif **Kelola kelas**) berupa **halaman penuh baru**: heading, search, tombol `+ Tambah Ruangan`, tabel 4 baris ruangan dengan status, dan tab `Kelas`/`Ruangan`. Pasangan kembar yang tercatat tetap hanya **Desktop - 16 & Desktop - 17**.

## 0. Langkah 0 — Rekonsiliasi Daftar Frame Page 1

Koneksi FigCraft channel **`design-1`** aktif (`connected: true`, latensi **4 ms**). Dokumen **TQA Darussalam (Copy)**, `Page 1` memiliki **32 frame top-level** bernama `Desktop - *`; seluruhnya berukuran **1440 × 1024**. Daftar frame mengacu pada `point.md` (Daftar 32 Frame Page 1); audit ini membaca hanya node target `139:1297`.

| No | Nama Frame | Node ID | Ukuran | Status sebelum/setelah audit Desktop - 32 |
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
| 28 | Desktop - 32 | `139:1297` | 1440×1024 | Diaudit di dokumen ini |
| 29 | Desktop - 33 | `143:1259` | 1440×1024 | Belum diaudit |
| 30 | Desktop - 34 | `329:286` | 1440×1024 | Belum diaudit |
| 31 | Desktop - 35 | `329:441` | 1440×1024 | Belum diaudit |
| 32 | Desktop - 36 | `359:134` | 1440×1024 | Belum diaudit |

**Rekap Langkah 0:**
- Total frame top-level di Page 1: **32**, semuanya `1440×1024`.
- Sudah diaudit sebelum dokumen ini: **27**.
- Setelah audit Desktop - 32: progres **28 dari 32 frame**.
- Frame berikutnya sesuai urutan Page 1: **Desktop - 33 (`143:1259`)**.
- **Desktop - 8, Desktop - 12, Desktop - 20, dan Desktop - 26 tidak ditemukan** di Page 1.

## 1. Identitas Frame dan Status Koneksi FigCraft (A)

| Pemeriksaan | Hasil |
|---|---|
| Channel | `design-1` (`connected: true`) |
| Koneksi | Ping FigCraft `connected: true`, latensi **4 ms** |
| Dokumen | `TQA Darussalam (Copy)` |
| Page | `Page 1` |
| Node root | `139:1297`, nama `Desktop - 32`, tipe `FRAME` |
| Posisi root di page | `x=6603`, `y=1311` |
| Ukuran root | `1440 × 1024 px` |
| Fill root | `#f9fafc`, visible, opacity 1 |
| Corner radius root | `0` |
| `clipsContent` root | `true` |
| Effects root | Tidak ada |
| `visible: false` | **0 node** |
| Hidden fill | **23 node** (`#ffffff`, `visible:false` pada 21 FRAME + 2 INSTANCE; root `139:1297` tidak termasuk karena fill-nya `#f9fafc`) |
| Jumlah child langsung | **33 node** (12 `TEXT` + 21 non-teks) |
| Total node unik | **123 node** = 1 root + 33 child langsung + **89 internal** |
| Kedalaman maksimum | Level **3** di bawah root |
| Distribusi kedalaman | depth 0 = 1; depth 1 = 33; depth 2 = 77; depth 3 = 12 |
| Node gagal diperoleh | **0 node** — seluruh 123 node berhasil dibaca |

Distribusi tipe seluruh 123 node:

| Tipe | Total | Root | Langsung root | Internal |
|---|---:|---:|---:|---:|
| `FRAME` | 22 | 1 | 11 | 10 |
| `VECTOR` | 32 | 0 | 1 | 31 |
| `TEXT` | 37 | 0 | 12 | 25 |
| `RECTANGLE` | 26 | 0 | 4 | 22 |
| `GROUP` | 4 | 0 | 3 | 1 |
| `INSTANCE` | 2 | 0 | 2 | 0 |
| **Total** | **123** | **1** | **33** | **89** |

- **0 node** `visible:false`; seluruh node visible true.
- Respons root terdegradasi ke `standard`; 0 subtree ter-truncate.
- Tidak ada `layoutMode`, `constraints`, `reactions`, `boundVariables`, atau referensi style yang dikembalikan.

## 2. Fungsi dan Isi Halaman (A)

`Desktop - 32` adalah halaman **Kelola Kelas versi Admin**. Frame top-level penuh `1440×1024` dengan sidebar flat, topbar, divider, heading, search, tombol tambah, tabel ruangan, dan tab Kelas/Ruangan. Berdasarkan data:

- **Peran pengguna**: Admin — `Admin` / `wellyzahra@gmail.com` di topbar (`139:1333`) dan sidebar (`139:1303`).
- **Tujuh entri sidebar**: `Dashboard` (`139:1308`), `Kelola User` (`139:1315`), `Mata Pelajaran` (`139:1316`), `Kelola kelas` (`139:1317`), `Kelola Jadwal` (`139:1318`), `Laporan` (`139:1319`), `Logout` (`139:1320`). Menu aktif: **Kelola kelas**, ditandai highlight `139:1307` (345×71 di `(-9,543)`).
- **Sidebar flat** - 22 elemen sidebar adalah child langsung root tanpa wrapper GROUP.
- **Heading** `139:1346`: `Kelola Kelas` / `Kelola kelas pelajaran TQA Darussalam.`.
- **Search + tombol** (`Group 17`): search `139:1350` 573×57, ikon `139:1351`, placeholder `Cari Kelas...` (`139:1353`); tombol `139:1348` 343×57 `#0c6b53` dengan teks `+ Tambah Ruangan` (`139:1349`).
- **Tabel** (`Group 16` `139:1354`): kartu `139:1355` 963×374, band header `139:1360` 963×77, kolom `NO`/`Nama Ruangan`/`Keterangan`/`Status`/`Aksi` (`139:1361`-`139:1371`), 4 baris ruangan `R1`-`R4` dengan keterangan (`Dalam Masjid`, `Ruang TQA Luar`, `Ruang TQA Dalam`, `Aula TQA`), status `Tersedia` ×3 (`139:1392`-`139:1394`) dan `Tidak Tersedia` ×1 (`139:1395`), ikon edit ×4 dan hapus ×4, 4 divider.
- **Tab switcher** (`Group 15` `139:1416`): tab `Kelas` (putih) dan `Ruangan` (hijau, aktif).
- **Tanpa modal, dropdown terbuka, empty/error/loading state, pagination, atau footer.** State UI statis default.
- **Bukan modal/state overlay**: seluruh 123 node dienumerasi; tidak ada scrim/backdrop atau container dialog.

## 3. Struktur Layout dan Hierarki Node (B)

### 3.1 Fakta struktur

- Root `139:1297` memiliki **33 child langsung**: 22 elemen sidebar flat (`139:1298`-`139:1329`), 5 elemen topbar (`139:1332`, `139:1333`, `139:1334`, `139:1336`, `139:1337`), divider (`139:1341`), heading (`139:1342`, `139:1346`), `Group 17` (`139:1347`), `Group 16` (`139:1354`), dan `Group 15` (`139:1416`).
- **Tidak ada wrapper halaman**; posisi diatur manual. **Sidebar flat** - tanpa GROUP wrapper.
- **37 node `TEXT`**: 12 child langsung root + 25 internal.
- **`Group 17` (`139:1347`)**: GROUP 961×64; **5 child langsung** (search + tombol).
- **`Group 16` (`139:1354`)**: GROUP 973×374; **48 child langsung** (tabel ruangan).
- **`Group 15` (`139:1416`)**: GROUP 410×57; **4 child langsung** (2 tab + 2 teks).
- **2 INSTANCE**: `139:1299` (61×55) dan `139:1336` (49×48), keduanya `qlementine-icons:user-16`.
- **4 GROUP**: `139:1338` (26.67×33.33), `139:1347`, `139:1354`, `139:1416`.
- **28 node yang memiliki child** (dari 123 node).
- **23 hidden fill** `#ffffff` (21 FRAME + 2 INSTANCE).
- Tidak ada Auto Layout, constraints, reactions, atau boundVariables yang dikembalikan.

### 3.2 Pengelompokan konseptual node

| Kelompok | Child langsung root | Internal | Total node |
|---|---:|---:|---:|
| Root frame | - | 0 | 1 |
| Sidebar flat | 22 | 14 | 36 |
| Topbar/header | 5 | 6 | 11 |
| Divider | 1 | 0 | 1 |
| Heading (ikon + teks) | 2 | 3 | 5 |
| `Group 17` search + tombol | 1 | 6 | 7 |
| `Group 16` tabel | 1 | 56 | 57 |
| `Group 15` tab | 1 | 4 | 5 |
| **Total** | **33** | **89** | **123** |

### 3.3 Pohon hierarki ringkas

```text
Desktop - 32 (139:1297, FRAME 1440×1024, clipsContent:true, 33 child langsung)
├─ Sidebar flat (22 child langsung root): 139:1298 RECT latar 380×1110 di -22,-20;
│  139:1299 INSTANCE user; 139:1300 FRAME logo (→139:1301); 139:1306 RECT image;
│  139:1302 brand TEXT; 139:1303 akun TEXT; 139:1304 FRAME hamburger (→139:1305);
│  139:1307 RECT highlight; 7 TEXT menu; 6 FRAME ikon; 139:1314 VECTOR ikon absensi
├─ Topbar: 139:1332 TEXT tanggal; 139:1333 TEXT akun; 139:1334 FRAME panah (→139:1335);
│  139:1336 INSTANCE user (+2); 139:1337 FRAME bell (→139:1338 GROUP →2)
├─ Divider: 139:1341 RECT 1082×2
├─ Heading: 139:1342 FRAME ikon 99×99 (→435:125 59×59, vector); 139:1346 TEXT 487×64
├─ Group 17 (139:1347, GROUP 961×64; 5 child): 139:1350 search bg 573×57;
│  139:1351 FRAME ikon; 139:1353 TEXT; 139:1348 RECT tombol 343×57 #0c6b53; 139:1349 TEXT
├─ Group 16 (139:1354, GROUP 973×374; 48 child):
│  139:1355 VECTOR kartu putih 963×374 (shadow); 139:1360 band header 963×77;
│  5 header; 4 divider #e9edf0; 4 chip status 115×42; 4 TEXT status;
│  5 chip edit #fef3c7 55×44 (1 duplikat); 4 FRAME fe:edit; 4 chip hapus #fee2e2 55×44; 4 FRAME delete;
│  4 nomor; 4 nama ruangan; 4 keterangan
└─ Group 15 (139:1416, GROUP 410×57; 4 child): 139:1417 RECT putih 162×57;
   139:1418 RECT #0c6b53 162×57; 139:1419 TEXT Kelas; 139:1420 TEXT Ruangan
```

## 4. Inventaris Komponen Non-Teks (86 Node) (C)

> Seluruh **37 node `TEXT`** dirinci pada §5. Bagian ini memuat **86 node non-teks** = root 1 + 21 child langsung non-teks + 64 internal.

### 4.1 INSTANCE (2)

| Node ID | Nama komponen | Ukuran | Induk | Child |
|---|---|---|---|---|
| `139:1299` | qlementine-icons:user-16 | 61×55 | `139:1297` | 2 |
| `139:1336` | qlementine-icons:user-16 | 49×48 | `139:1297` | 2 |

### 4.2 FRAME (22 - termasuk root)

| Node ID | Nama | Ukuran | Induk | Child |
|---|---|---|---|---|
| `139:1297` | Desktop - 32 | 1440×1024 | - | 33 |
| `139:1300` | icon-park-solid:round | 69×69 | `139:1297` | 1 |
| `139:1304` | lucide:text-align-justify | 54×54 | `139:1297` | 1 |
| `139:1309` | boxicons:dashboard-alt-filled | 46×46 | `139:1297` | 4 |
| `139:1321` | eos-icons:storage-class | 41×41 | `139:1297` | 1 |
| `139:1323` | fluent:conference-room-24-filled | 36×36 | `139:1297` | 1 |
| `139:1325` | ant-design:schedule-filled | 36×36 | `139:1297` | 1 |
| `139:1327` | fluent-mdl2:c-r-m-report | 29×29 | `139:1297` | 1 |
| `139:1329` | basil:logout-solid | 37×37 | `139:1297` | 2 |
| `139:1334` | weui:arrow-outlined | 23×46 | `139:1297` | 1 |
| `139:1337` | akar-icons:bell | 40×40 | `139:1297` | 1 |
| `139:1342` | icon-park-solid:round | 99×99 | `139:1297` | 2 |
| `435:125` | fluent:conference-room-24-filled | 59×59 | `139:1342` | 1 |
| `139:1351` | basil:search-outline | 41×41 | `139:1347` | 1 |
| `139:1376` | fe:edit | 34×34 | `139:1354` | 1 |
| `139:1378` | fe:edit | 34×34 | `139:1354` | 1 |
| `139:1380` | fe:edit | 34×34 | `139:1354` | 1 |
| `139:1382` | fe:edit | 34×34 | `139:1354` | 1 |
| `139:1384` | fluent:delete-32-filled | 33×33 | `139:1354` | 1 |
| `139:1386` | fluent:delete-32-filled | 33×33 | `139:1354` | 1 |
| `139:1388` | fluent:delete-32-filled | 33×33 | `139:1354` | 1 |
| `139:1390` | fluent:delete-32-filled | 33×33 | `139:1354` | 1 |

**Tidak ada FRAME tanpa child** di frame ini.

### 4.3 GROUP (4)

| Node ID | Nama | Ukuran | Induk | Child |
|---|---|---|---|---|
| `139:1338` | Group | 26.67×33.33 | `139:1337` | 2 |
| `139:1347` | Group 17 | 961×64 | `139:1297` | 5 |
| `139:1354` | Group 16 | 973×374 | `139:1297` | 48 |
| `139:1416` | Group 15 | 410×57 | `139:1297` | 4 |

### 4.4 Hidden fill #ffffff: 23 node (21 FRAME + 2 INSTANCE)

- INSTANCE (2): `139:1299, 139:1336`
- FRAME (21): `139:1300, 139:1304, 139:1309, 139:1321, 139:1323, 139:1325, 139:1327, 139:1329, 139:1334, 139:1337, 139:1342, 435:125, 139:1351, 139:1376, 139:1378, 139:1380, 139:1382, 139:1384, 139:1386, 139:1388, 139:1390`
- Root `139:1297` tidak termasuk (fill `#f9fafc`).

### 4.5 Isi `Group 16` (139:1354) - 48 anak langsung

- **1 VECTOR kartu** `139:1355` 963×374 `#ffffff` (bukan RECTANGLE) dengan shadow.
- **1 band header** `139:1360` 963×77 `#f1f7f5` (satu band, bukan dua seperti Desktop - 22/29/31).
- **5 header teks**: `139:1361` `NO` · `139:1367` `Nama Ruangan` · `139:1368` `Keterangan` · `139:1370` `Status` · `139:1371` `Aksi`.
- **4 divider** `#e9edf0` 953×2: `139:1412` (422,566), `139:1413` (422,632), `139:1414` (422,698), `139:1415` (426,764) - `139:1415` **4 px lebih kanan** dari tiga lainnya (426 vs 422), tetap di dalam kartu (kanan 1379 ≤ 1380).
- **4 chip status 115×42**: `#e6f8ec` `139:1356` (1065,513), `139:1357` (1065,579), `139:1358` (1065,712); `#fee2e2` `139:1359` (1065,646).
- **4 teks status**: `139:1392` `Tersedia` (1084,519), `139:1393` `Tersedia` (1083,586), `139:1394` `Tersedia` (1084,720), `139:1395` `Tidak Tersedia` (1083,652).
- **5 chip edit** `#fef3c7` 55×44: `139:1362` (1232,512), `139:1363` (1232,579), `139:1364` (1232,645), `139:1365` (1232,712), `139:1366` (1232,512) - **`139:1366` identik dengan `139:1362`** (overlap 55×44 = 2420 px²).
- **4 FRAME `fe:edit`** 34×34: `139:1376` (1243,517), `139:1378` (1243,583), `139:1380` (1243,649), `139:1382` (1243,716).
- **4 chip hapus** `#fee2e2` 55×44: `139:1372` (1293,512), `139:1373` (1293,579), `139:1374` (1293,645), `139:1375` (1293,711).
- **4 FRAME delete** 33×33: `139:1384` (1304,518), `139:1386` (1304,585), `139:1388` (1304,650), `139:1390` (1304,716).
- **4 nomor**: `139:1396` (458,526), `139:1409` (458,590), `139:1410` (458,652), `139:1411` (458,720).
- **4 nama ruangan**: `139:1397` `R1` (609,522), `139:1407` `R2` (609,588), `139:1408` `R3` (609,654), `139:1398` `R4` (609,721).
- **4 keterangan**: `139:1399` `Dalam Masjid` (804,525), `139:1426` `Ruang TQA Luar` (804,581), `139:1428` `Ruang TQA Dalam` (804,651), `139:1430` `Aula TQA` (804,716).

### 4.6 Isi `Group 17` (139:1347) - 5 anak langsung

`139:1348` RECTANGLE tombol 343×57 `#0c6b53` di (1024,346) · `139:1349` TEXT `+ Tambah Ruangan` (1115,358) 265×52 · `139:1350` RECTANGLE search 573×57 `#ffffff` di (419,346) · `139:1351` FRAME ikon search 41×41 (425,355) · `139:1353` TEXT `Cari Kelas...` (484,364) 181×23.

### 4.7 Isi `Group 15` (139:1416) - 4 anak langsung

`139:1417` RECTANGLE 162×57 `#ffffff` (421,259) · `139:1418` RECTANGLE 162×57 `#0c6b53` (583,259) · `139:1419` TEXT `Kelas` (470,273) `#465362` · `139:1420` TEXT `Ruangan` (627,273) `#ffffff`.

## 5. Tipografi dan Seluruh Teks (37 Node `TEXT`) (D)

### 5.1 Aturan global seluruh 37 teks

- **Font family**: Poppins untuk 36 teks - **SemiBold 30**, **Bold 5**, **Medium 1**; **1 teks tidak mengembalikan `fontName`** (`139:1346`).
- **Font size**: 15 (1), 16 (13), 17 (2), 18 (3), 19 (6), 21 (7), 24 (1), 25 (1); **tidak dikembalikan (3)**: `139:1303`, `139:1333`, `139:1346`.
- **Line height**: `AUTO` untuk **36 teks**; `PIXELS` untuk **1 teks** (`139:1395`).
- **Letter spacing**: `PERCENT 0` untuk **37 teks**.
- **Text auto resize**: `NONE` untuk **37 teks**.
- **Alignment**: `textAlign` **tidak dikembalikan untuk 37/37 teks**.
- **Fill teks**: `#182433` (15), `#ffffff` (11), `#0c6b53` (5), `#096147` (3), `#a51f23` (1), `#465362` (1), `#647182` (1).
- Bounding box adalah text box/line box metadata, **bukan** batas glyph aktual.
- Total karakter seluruh teks: **386**.

### 5.2 Seluruh teks (koordinat root-local)

**Sidebar (9 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Box (x,y; W×H) | Kar. |
|---:|---|---|---|---|---:|
| 1 | `139:1302` | `TQA Darussalam` | SemiBold 25; `#ffffff` | (83,169); 246×52 | 14 |
| 2 | `139:1303` | `Admin`<br>`wellyzahra@gmail.com` | SemiBold; size —; `#ffffff` | (104,248); 218×79 | 26 |
| 3 | `139:1308` | `Dashboard` | SemiBold 21; `#ffffff` | (108,346); 246×52 | 9 |
| 4 | `139:1315` | `Kelola User` | SemiBold 21; `#ffffff` | (110,422); 246×52 | 11 |
| 5 | `139:1316` | `Mata Pelajaran` | SemiBold 21; `#ffffff` | (112,491); 246×52 | 14 |
| 6 | `139:1317` | `Kelola kelas` | SemiBold 21; `#ffffff` | (108,562); 246×52 | 12 |
| 7 | `139:1318` | `Kelola Jadwal` | SemiBold 21; `#ffffff` | (108,638); 246×52 | 13 |
| 8 | `139:1319` | `Laporan` | SemiBold 21; `#ffffff` | (108,704); 246×52 | 7 |
| 9 | `139:1320` | `Logout` | SemiBold 21; `#ffffff` | (110,773); 246×52 | 6 |

**Topbar, heading, search, tombol (5 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Box | Kar. |
|---:|---|---|---|---|---:|
| 10 | `139:1332` | `Kamis, 15 Oktober  2026` | SemiBold 24; `#182433` | (393,47); 297×38 | 23 |
| 11 | `139:1333` | `Admin`<br>`wellyzahra@gmail.com` | SemiBold; size —; `#182433` | (1152,26); 218×79 | 26 |
| 12 | `139:1346` | `Kelola Kelas`<br>`Kelola kelas pelajaran TQA Darussalam.` | font/size —; `#182433` | (493,137); 487×64 | 51 |
| 13 | `139:1353` | `Cari Kelas...` | Medium 16; `#647182` | (484,364); 181×23 | 13 |
| 14 | `139:1349` | `+ Tambah Ruangan` | SemiBold 19; `#ffffff` | (1115,358); 265×52 | 16 |

**Tabel (21 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Box | Kar. |
|---:|---|---|---|---|---:|
| 15 | `139:1361` | `NO` | Bold 19; `#0c6b53` | (449,450); 120×52 | 2 |
| 16 | `139:1367` | `Nama Ruangan` | Bold 19; `#0c6b53` | (513,448); 218×52 | 12 |
| 17 | `139:1368` | `Keterangan` | Bold 19; `#0c6b53` | (804,448); 120×52 | 10 |
| 18 | `139:1370` | `Status` | Bold 19; `#0c6b53` | (1088,449); 155×52 | 6 |
| 19 | `139:1371` | `Aksi` | Bold 19; `#0c6b53` | (1270,450); 120×52 | 4 |
| 20 | `139:1392` | `Tersedia` | SemiBold 18; `#096147` | (1084,519); 84×29 | 8 |
| 21 | `139:1393` | `Tersedia` | SemiBold 18; `#096147` | (1083,586); 99×29 | 8 |
| 22 | `139:1394` | `Tersedia` | SemiBold 18; `#096147` | (1084,720); 99×29 | 8 |
| 23 | `139:1395` | `Tidak Tersedia` | SemiBold 15; `#a51f23` | (1083,652); 80×29 | 14 |
| 24 | `139:1396` | `1` | SemiBold 16; `#182433` | (458,526); 24×34 | 1 |
| 25 | `139:1409` | `2` | SemiBold 16; `#182433` | (458,590); 24×34 | 1 |
| 26 | `139:1410` | `3` | SemiBold 16; `#182433` | (458,652); 24×34 | 1 |
| 27 | `139:1411` | `4` | SemiBold 16; `#182433` | (458,720); 24×34 | 1 |
| 28 | `139:1397` | `R1` | SemiBold 16; `#182433` | (609,522); 128×34 | 2 |
| 29 | `139:1407` | `R2` | SemiBold 16; `#182433` | (609,588); 94×34 | 2 |
| 30 | `139:1408` | `R3` | SemiBold 16; `#182433` | (609,654); 73×34 | 2 |
| 31 | `139:1398` | `R4` | SemiBold 16; `#182433` | (609,721); 128×34 | 2 |
| 32 | `139:1399` | `Dalam Masjid` | SemiBold 16; `#182433` | (804,525); 152×34 | 12 |
| 33 | `139:1426` | `Ruang TQA Luar` | SemiBold 16; `#182433` | (804,581); 152×34 | 14 |
| 34 | `139:1428` | `Ruang TQA Dalam` | SemiBold 16; `#182433` | (804,651); 152×34 | 15 |
| 35 | `139:1430` | `Aula TQA` | SemiBold 16; `#182433` | (804,716); 152×34 | 8 |

**Info tab (2 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Box | Kar. |
|---:|---|---|---|---|---:|
| 36 | `139:1419` | `Kelas` | SemiBold 17; `#465362` | (470,273); 204×29 | 5 |
| 37 | `139:1420` | `Ruangan` | SemiBold 17; `#ffffff` | (627,273); 204×29 | 7 |

### 5.3 Ringkasan teks

| Font | Jumlah | Ukuran | Jumlah | Warna | Jumlah |
|---|---|---|---|---|---|
| Poppins SemiBold | 30 | 15 | 1 | #182433 | 15 |
| Poppins Bold | 5 | 16 | 13 | #ffffff | 11 |
| Poppins Medium | 1 | 17 | 2 | #0c6b53 | 5 |
| Tidak tersedia | 1 (139:1346) | 18 | 3 | #096147 | 3 |
| | | 19 | 6 | #a51f23 | 1 |
| | | 21 | 7 | #465362 | 1 |
| | | 24 | 1 | #647182 | 1 |
| | | 25 | 1 | | |
| | | Tidak tersedia | 3 (139:1303, 139:1333, 139:1346) | | |

### Verifikasi konsistensi

- 9 + 5 + 21 + 2 = **37 teks** = 37 node TEXT (12 langsung root + 25 internal).
- Total karakter = **386** = totalChars.
- 1 root + 33 child langsung + 89 internal = **123** = jumlah kolom Total distribusi tipe = jumlah seluruh bucket kedalaman (1+33+77+12).

## 6. Warna dan Seluruh Properti Visual (E)

### 6.1 Fill dan palet warna

| Warna / tipe fill | Total | Visible | Hidden |
|---|---:|---:|---:|
| `#ffffff` | 51 | 28 | 23 |
| `#182433` | 15 | 15 | 0 |
| `#0c6b53` | 10 | 10 | 0 |
| `#fee2e2` | 5 | 5 | 0 |
| `#fef3c7` | 5 | 5 | 0 |
| `#e9edf0` | 4 | 4 | 0 |
| `#096147` | 3 | 3 | 0 |
| `#e6f8ec` | 3 | 3 | 0 |
| `#465362` | 2 | 2 | 0 |
| `#f9fafc` | 1 | 1 | 0 |
| `#dce2e7` | 1 | 1 | 0 |
| `#e5f4f1` | 1 | 1 | 0 |
| `#647182` | 1 | 1 | 0 |
| `#f1f7f5` | 1 | 1 | 0 |
| `#2dd4c0` | 1 | 1 | 0 |
| **Total SOLID** | **105** | | |
| IMAGE (`139:1306`) | **1** | 1 | 0 |
| **Total fill** | **106** | | |

### 6.2 Stroke, radius, shadow, dan effects

- **Stroke (13 entri)**: `#ffffff` w2 `139:1301`; `#ffffff` w5 `139:1305`; `#dce2e7` w1 `139:1350`; `#fef3c7` w1 `139:1362`-`139:1366`; `#fee2e2` w1 `139:1372`-`139:1375`; `#0c6b53` w1 `139:1418`.
- **Radius**: **123 node** = `0` (45) + `5` (15) + `7` (7) + `10` (3) + **tanpa atribut** (53).
- **Shadow**: `DROP_SHADOW` r4 `#61b55c80` opacity 0.5 offset (0,4) pada **1 node**: `139:1355`.
- **Opacity non-1**: tidak ada (node maupun paint).
- Tidak ada `layoutMode`, `constraints`, `reactions`, `boundVariables`, atau referensi style yang dikembalikan.

### 6.3 Kontras terhitung dari HEX metadata

| Pasangan | Rasio | Konteks |
|---|---:|---|
| `#ffffff` / `#2dd4c0` | **1.86:1** | highlight `139:1307`, label `139:1317` - **gagal** |
| `#096147` / `#e6f8ec` | 6.76:1 | `Tersedia` ×3 di chip `139:1356`/`1357`/`1358` |
| `#a51f23` / `#fee2e2` | 6.10:1 | `Tidak Tersedia` `139:1395` di chip `139:1359` |
| `#465362` / `#ffffff` | 7.85:1 | tab `Kelas` `139:1419` di `139:1417` |
| `#ffffff` / `#0c6b53` | 6.47:1 | tab `Ruangan` `139:1420` di `139:1418`; `+ Tambah Ruangan` `139:1349` di `139:1348` |
| `#647182` / `#ffffff` | 4.97:1 | search `139:1353` di `139:1350` |

### 6.4 Perbandingan palet status

| Elemen | Frame ini | Pembanding |
|---|---|---|
| Tersedia | **#e6f8ec / #096147** | Desktop - 24 Hadir - **sama**; admin 10/16/18 - **sama**; Desktop - 22/28 Berlangsung #e4efff/#1d4ed8 - beda latar |
| Tidak Tersedia | **#fee2e2 / #a51f23** | Desktop - 24 Alfa - **sama**; admin - **sama**; Desktop - 19/21 Belum #fee2e2/#ea4335 - teks beda |
| Chip edit | #fef3c7 | Desktop - 22/28 Belum #fef3c7/#fbbc05 - latar sama |
| Chip hapus | #fee2e2 | - |

### Verifikasi konsistensi

- Fill: 15 warna = **105 solid** + 1 IMAGE = 106.
- Radius: 45+15+7+3+53 = **123** = jumlah node.
- INSTANCE 2, GROUP 4, FRAME 22 = distribusi tipe Tahap 1.
- Hidden fill 23 = 21 FRAME + 2 INSTANCE.
- Teks: 36 AUTO + 1 PIXELS = 37; 37 NONE.
- Stroke: 1+1+1+5+4+1 = 13.

## 7. Posisi, Ukuran, Alignment, dan Overflow (F)

**Rumus konversi (satu kalimat):** root-local(n) = x/y FigCraft apa adanya + offset ancestor FRAME/INSTANCE saja (GROUP dilewati) - sidebar flat (`Rectangle 104` `139:1298` di `(-22,-20)` child langsung root); halaman = (6603 + x, 1311 + y).

### 7.1 Sidebar flat (22 child langsung)
- Latar `139:1298`: `(-22,-20)` 380×1110 → keluar root **kiri 22, atas 20, bawah 66** (tepi bawah 1090 vs 1024; tinggi 1110 melebihi root 86, tetapi karena mulai -20 hanya 66 yang keluar di bawah).
- Highlight `139:1307`: `(-9,543)` 345×71 → keluar kiri **9**.
- Label `Kelola kelas` `139:1317`: `(108,562)` 246×52 → kanan **354** vs **336** = overflow **kanan 18 px**; bawah **614** = **614** → **0**; pusat **dx 67.5, dy 9.5**.
- 7 label y `346/422/491/562/638/704/773` → pitch **76/69/71/76/66/69**.
- 6 ikon menu 46/41/36/36/29/37; pusat x `57/59.5/60/61/65.5/61.5` (rentang **8.5**); vector ikon absensi `139:1314` 46×35.
- Logo: frame `139:1300` `(148,95)` 69×69 dengan vector `139:1301` di dalam (margin 5.75); image `139:1306` `(134,87)` 98×63 → overlap frame **69×55**; hamburger `139:1304` `(20,26)` 54×54.

### 7.2 Topbar
- Pusat y: user `139:1336` 57 · bell `139:1337` 58 · akun `139:1333` 65.5 · tanggal `139:1332` 66 · panah `139:1334` 71 → rentang **14 px**.
- Panah `139:1334`: `(1425,48)` 23×46 → kanan 1448, **keluar root 8 px**; vector `139:1335`: melewati frame **9.0465/14.2983**, keluar root **17.046**.

### 7.3 Divider dan heading
- Divider `139:1341`: `(358,115)` 1082×2 → tepi kanan **1440** (tepat).
- Heading ikon `139:1342`: `(393,130)` 99×99; teks `139:1346`: `(493,137)` 487×64 → gap x **1 px**, overlap y **64** (x tidak beririsan).

### 7.4 Group 17 (139:1347) - search + tombol
- Group `(419,346)` 961×64.
- Search bg `139:1350` `(419,346)` 573×57; ikon `139:1351` `(425,355)` 41×41 (padding kiri 6); teks `139:1353` `(484,364)` (padding kiri 65).
- Tombol bg `139:1348` `(1024,346)` 343×57 `#0c6b53`; teks `139:1349` `(1115,358)` 265×52 → **keluar tombol kanan 13 px** (1380 vs 1367), **bawah 7 px** (410 vs 403); padding kiri **91**, atas **12**.

### 7.5 Group 16 (139:1354) - tabel
- Group `(417,425)` 973×374; kartu `139:1355` `(417,425)` 963×374 → **group 10 px lebih lebar** (1390 vs 1380).
- Band header `139:1360` `(417,425)` 963×77 `#f1f7f5` (1 band).
- 4 divider x `422..1375` (139:1415: `426..1379`, 4 px lebih kanan), y `566/632/698/764` - di dalam kartu.
- 4 chip status 115×42 di x 1065; 5 chip edit 55×44 di x 1232 (1 duplikat); 4 chip hapus 55×44 di x 1293.
- Baris: nomor x 458, nama x 609, keterangan x 804.

### 7.6 Group 15 (139:1416) - tab
- `(421,259)` 410×57; tab `139:1417` putih `(421,259)` 162×57; tab `139:1418` `#0c6b53` `(583,259)` 162×57 (bersebelahan, 0 overlap); teks `Kelas` `(470,273)` 204×29 `#465362`; `Ruangan` `(627,273)` 204×29 `#ffffff` - tab aktif Ruangan.

### 7.7 Jarak dan batas root
- Divider bawah 117 → heading 130: **13**; heading bawah 229 → Group 15 259: **30**; Group 15 bawah 316 → Group 17 346: **30**; Group 17 bawah 410 → Group 16 425: **15**; Group 16 bawah 799 → root: **225**; kanan 1390 → root: **50**.
- Keluar root: sidebar kiri 22/atas 20/bawah 66; highlight kiri 9; panah topbar kanan 8 (vector 17.046).

### 7.8 Overlap, overflow, dan clipping

| Node | Fakta geometri |
|---|---|
| `139:1298`, `139:1307` | Sidebar keluar kiri 22/atas 20/bawah 66; highlight kiri 9; root clip true |
| `139:1317` vs `139:1307` | Label lewat kanan 18; bawah 0 |
| `139:1334`, `139:1335` | Frame keluar root 8; vector keluar frame 9.0465/14.2983, root 17.046 |
| `139:1306` vs `139:1300` | Overlap 69×55 |
| `139:1349` vs `139:1348` | Keluar kanan 13, bawah 7 |
| `139:1354` vs `139:1355` | Group lebih lebar 10 px |
| `139:1362` vs `139:1366` | Identik 55×44 di (1232,512), overlap 2420 px² |

Overlap/overflow di atas adalah **geometri bounding box metadata**, bukan bukti glyph sudah bertabrakan/terpotong.

## 8. Temuan Terkonfirmasi dari Metadata (11 Temuan) (G)

Total temuan **Desktop - 32 = 11** (`T-01`–`T-11`; **P1 = 1, P2 = 4, P3 = 6**).

**Konfirmasi 11 pola sistemik:**

| Pola | Ada? | Node ID / angka | Prio |
|---|---|---|---|
| 1. Panah topbar ter-clip | **ADA** (T-02) | `139:1334`/`139:1335`; frame keluar root 8; vector 9.0465/14.2983, root 17.046 | P2 |
| 2. Highlight menu aktif 1.86:1 | **ADA** (T-01) | `139:1307`/`139:1317`; 1.86:1; kanan 18/bawah 0; dx 67.5/dy 9.5 | P1 |
| 3. Sidebar/highlight keluar root | **ADA** (T-04) | `139:1298` kiri 22/atas 20/bawah 66; `139:1307` kiri 9 | P2 |
| 4. Ikon sidebar tidak seragam | **ADA** (T-05) | 29-46 px + vector 46×35; pusat x rentang 8.5; pitch 66-76 | P3 |
| 5. Hidden fill putih | **ADA** (T-06) | 23 node (21 FRAME + 2 INSTANCE) | P3 |
| 6. Logo image + frame overlap | **ADA** (T-07) | `139:1300`/`139:1306`; overlap **69×55** | P3 |
| 7. Topbar tidak sejajar vertikal | **ADA** (T-08) | pusat y 57-71, rentang 14 | P3 |
| 8. Vector panah melewati frame induk | **ADA** (T-03) | `139:1335` 23×46: 9.0465/14.2983; 18×36 tidak ada | P2 |
| 9. Divider tabel keluar kartu | **-** | 4 divider `139:1412`-`139:1415` x 422..1379 di dalam kartu 417..1380 dan root | - |
| 10. Pagination kotak duplikat/kosong | **-** | tidak ada node pagination di 123 node | - |
| 11. Palet status tidak konsisten | **ADA** (T-10) | chip status `#e6f8ec`/`#096147` (Tersedia) dan `#fee2e2`/`#a51f23` (Tidak Tersedia) - sama dengan admin/Desktop - 24, beda dari Desktop - 22/28 (`#e4efff`/`#1d4ed8`, `#fef3c7`/`#fbbc05`, `#eef1f4`/`#465362`) | P3 |

| ID | Prio | Temuan | Bukti Node ID dan angka |
|---|---|---|---|
| T-01 | **P1** | Highlight menu aktif 1.86:1; label melewati highlight 18 px. *(pola 2)* | `139:1307` #2dd4c0 345×71; `139:1317` putih 246×52; **1.86:1**; kanan **18**, bawah 0; dx 67.5/dy 9.5. |
| T-02 | **P2** | Panah topbar keluar root. *(pola 1)* | `139:1334` kanan 1448 (**8**); `139:1335` root 17.046. |
| T-03 | **P2** | Vector panah melewati frame induk. *(pola 8)* | `139:1335` vs `139:1334` 23×46: **9.0465/14.2983**. |
| T-04 | **P2** | Sidebar/highlight keluar root. *(pola 3)* | `139:1298` 380×1110 di (-22,-20) → kiri **22**, atas **20**, bawah **66**; `139:1307` kiri **9**. |
| T-05 | **P3** | Ikon/label sidebar tidak seragam. *(pola 4)* | 46/41/36/36/29/37 + vector 46×35; pusat x rentang 8.5; pitch 66-76. |
| T-06 | **P3** | 23 hidden fill #ffffff. *(pola 5)* | 21 FRAME + 2 INSTANCE; root tidak termasuk. |
| T-07 | **P3** | Logo image dan frame beririsan. *(pola 6)* | overlap **69×55** (`139:1300` vs `139:1306`); vector di dalam frame (margin 5.75). |
| T-08 | **P3** | Topbar tidak sejajar vertikal. *(pola 7)* | pusat y 57/58/65.5/66/71; rentang **14**. |
| T-09 | **P3** | *(baru)* Chip edit duplikat di posisi sama. | `139:1362` dan `139:1366`, keduanya 55×44 di (1232,512) → overlap **2420 px²**; 5 chip untuk 4 baris. |
| T-10 | **P2** | *(baru)* Teks tombol keluar dari latar tombol. | `139:1349` (1115,358) 265×52 vs `139:1348` (1024,346) 343×57 → kanan **13 px** (1380 vs 1367), bawah **7 px** (410 vs 403) - bandingkan Desktop - 23 T-06 (bawah 8 px). |
| T-11 | **P3** | *(baru)* `Group 16` 10 px lebih lebar dari kartu tabelnya. | `139:1354` 973 (417..1390) vs `139:1355` 963 (417..1380). |

**Rekap prioritas T: P1 = 1 (T-01); P2 = 4 (T-02, T-03, T-04, T-10); P3 = 6 (T-05-T-09, T-11). Total 11.**

## 9. Potensi Masalah Visual dan Konfirmasi Konten (H, J)

### 9.1 Potensi Masalah Visual yang Belum Diverifikasi (11 Potensi) (H)

| ID | T | Prio | Potensi masalah visual | Belum terverifikasi karena |
|---|---|---|---|---|
| V-01 | T-01 | **P1** | Label `Kelola kelas` pudar di highlight teal (1.86:1) dan melewati highlight 18 px kanan | Tidak ada render; overlap bbox bukan bukti glyph bertabrakan |
| V-02 | T-02 | **P2** | Panah topbar tampak terpotong: **frame** `139:1334` berakhir 8 px di luar root | Clipping piksel belum diperiksa; butir ini hanya posisi frame terhadap root |
| V-03 | T-03 | **P2** | Ujung vector panah tampak ter-clip: `139:1335` 9.0465/14.2983 - node sama dengan V-02 tetapi aspek berbeda (vector vs frame) | Clipping vector belum diperiksa |
| V-04 | T-04 | **P2** | Tepi sidebar (kiri 22/atas 20/bawah 66) dan kiri highlight (9) tampak terpotong | Hasil potongan butuh render |
| V-05 | T-05 | **P3** | Ikon menu sidebar tampak tidak membentuk kolom seragam (pusat x rentang 8.5) | Kesejajaran optis belum diperiksa |
| V-06 | T-06 | **P3** | 23 hidden fill putih berpotensi muncul sebagai kotak putih saat render atau ekspor; belum terverifikasi | Perilaku renderer terhadap fill `visible:false` belum diuji |
| V-07 | T-07 | **P3** | Logo tampak ganda/bergeser (overlap 69×55) | Isi IMAGE `139:1306` tidak tersedia; render belum diperiksa |
| V-08 | T-08 | **P3** | Item topbar tampak tidak sejajar vertikal (57-71) | Persepsi optis butuh render |
| V-09 | T-09 | **P3** | Chip edit duplikat `139:1362`/`139:1366` bertumpuk di (1232,512) - potensi tepi/isi dobel | Tanpa render tidak bisa dipastikan mana yang tampak di atas |
| V-10 | T-10 | **P2** | Teks `+ Tambah Ruangan` berpotensi keluar dari latar tombol 13 px kanan / 7 px bawah | Bbox teks adalah line box, bukan batas glyph; render belum diperiksa |
| V-11 | T-11 | **P3** | `Group 16` berpotensi 10 px lebih lebar dari kartu tabel - area group tanpa isi tampak di kanan | Wrapper group tidak terlihat; render belum diperiksa |

**Rekap prioritas V: P1 = 1 (V-01); P2 = 4 (V-02-V-04, V-10); P3 = 6 (V-05-V-09, V-11). Total 11.**

### 9.2 Perlu Konfirmasi Konten (7 Butir: J.1–J.7) (J)

#### J.1 Hari vs tanggal
- Topbar `Kamis, 15 Oktober  2026` (`139:1332`): 15 Okt 2026 = **Kamis** - konsisten.
- Tabel 4 baris tanpa tanggal - tidak ada yang bisa dibandingkan dengan kalender.

#### J.2 Duplikat
- **5 chip edit untuk 4 baris** - `139:1362` dan `139:1366` identik 55×44 di (1232,512).
- Status `Tersedia` ×3 (`139:1392/1393/1394`) + `Tidak Tersedia` ×1 (`139:1395`).
- 4 divider (`139:1412`-`139:1415`); 4 baris `R1`-`R4` (`139:1397/1407/1408/1398`).

#### J.3 Bentrok jadwal
- Tidak ada jam/tanggal di tabel; heading `Kelola Kelas` - tidak ada jadwal.
- Konfirmasi: tabel ini daftar **ruangan** (`Nama Ruangan`, `Keterangan`, `Status`), bukan jadwal - bentrok jadwal tidak berlaku.

#### J.4 Typo/karakter khusus
- Heading `Kelola Kelas` (K besar, `139:1346`) vs sidebar `Kelola kelas` (k kecil, `139:1317`); baris 2 heading `Kelola kelas pelajaran TQA Darussalam.` (kecil).
- `Kamis, 15 Oktober  2026` - spasi ganda (`139:1332`).
- `Cari Kelas...` - titik tiga literal (`139:1353`).
- `NO` huruf besar (`139:1361`).

#### J.5 Akun
- `Admin\nwellyzahra@gmail.com` di topbar `139:1333` dan sidebar `139:1303` - **konsisten** (teks identik 26 karakter; warna #182433 vs #ffffff).

#### J.6 State UI
- Status: `Tersedia` ×3 `#096147`/`#e6f8ec`, `Tidak Tersedia` ×1 `#a51f23`/`#fee2e2`.
- Chip edit `#fef3c7` ×5, chip hapus `#fee2e2` ×4.
- Tab `Kelas` (putih) / `Ruangan` (hijau) - state tab aktif/non-aktif.
- Tombol `+ Tambah Ruangan`: satu state statis - tidak ada hover/disabled, tidak ada `visible:false`.
- 4 baris terisi - tidak ada state kosong di data. Konfirmasi state yang perlu dirancang.

#### J.7 Ruang kosong
- Sidebar kiri **22**, atas **20**, bawah **66**; highlight kiri **9**; panah topbar kanan **8**.
- `Group 16` kanan **50 px**, bawah **225 px** dari root.

**Verifikasi konsistensi:** 11 T (P1=1, P2=4, P3=6) ↔ 11 V (P1=1, P2=4, P3=6) ↔ 7 butir J (`J.1`-`J.7`).

## 10. Keterbatasan Pemeriksaan dan Informasi yang Tidak Diperoleh (I)

- **Node gagal: 0** dari **123 node** (1 root + 33 child langsung + 89 internal). Tidak ada timeout.
- **textAlign**: tidak dikembalikan untuk **37/37** teks: `139:1302, 139:1303, 139:1308, 139:1315, 139:1316, 139:1317, 139:1318, 139:1319, 139:1320, 139:1332, 139:1333, 139:1346, 139:1349, 139:1353, 139:1361, 139:1367, 139:1368, 139:1370, 139:1371, 139:1392, 139:1393, 139:1394, 139:1395, 139:1396, 139:1397, 139:1398, 139:1399, 139:1426, 139:1428, 139:1430, 139:1407, 139:1408, 139:1409, 139:1410, 139:1411, 139:1419, 139:1420`.
- **fontSize**: tidak tersedia untuk 3 node - `139:1303`, `139:1333`, `139:1346`.
- **fontName**: tidak tersedia untuk 1 node - `139:1346`.
- **lineHeight**: AUTO 36 / PIXELS 1 (`139:1395`); **textAutoResize**: NONE 37.
- **reactions/prototype**, **componentId** (2 INSTANCE: `139:1299`, `139:1336`), dan **layoutMode/constraints** tidak dikembalikan.
- **Isi IMAGE** `139:1306`: fill hanya `{type, visible, opacity}`.
- **Konteks**: `139:1415` divider 4 px lebih kanan (426..1379 vs 422..1375) tetapi tetap di dalam kartu; band header **1** (`139:1360`); kartu tabel `139:1355` **VECTOR**; shadow **1 node** (`139:1355`); radius tanpa nilai **30/60** (hanya 0/5/7/10 + tanpa atribut).
- **Butuh render**: clipping visual, tabrakan glyph, keterbacaan, urutan z (termasuk chip duplikat), hasil shadow, perilaku hidden fill, isi image.
- Tanpa shell, tanpa file lokal, tanpa perubahan Figma/source/database/Git.

## 11. Rekap, Matriks Prioritas, Rekomendasi, dan Kesimpulan

### 11.1 Rekap jumlah temuan

- **Node unik**: **123 node** (1 root + 33 child langsung + 89 internal); **37 node `TEXT`** (386 karakter); **28 node berchild**; **0 node gagal dibaca**.
- **Temuan terkonfirmasi dari metadata**: **11** (`T-01`–`T-11`; P1 = 1, P2 = 4, P3 = 6).
- **Potensi masalah visual belum diverifikasi**: **11** (`V-01`–`V-11`; P1 = 1, P2 = 4, P3 = 6).
- **Total temuan + potensi visual**: **22**.
- **Perlu konfirmasi konten**: **7 butir** (`J.1`–`J.7`).
- **Total butir audit**: **29** (11 temuan metadata + 11 potensi visual + 7 konfirmasi konten).

### 11.2 Matriks prioritas

| Prioritas | Temuan terkonfirmasi | Potensi visual | Total | Fokus |
|---|---:|---:|---:|---|
| **P0** | 0 | 0 | 0 | Tidak ada temuan yang terbukti kritis/blocking. |
| **P1** | 1 (`T-01`) | 1 (`V-01`) | 2 | Kontras menu aktif 1.86:1 dan label keluar highlight. |
| **P2** | 4 (`T-02`–`T-04`, `T-10`) | 4 (`V-02`–`V-04`, `V-10`) | 8 | Panah topbar/vector, sidebar/highlight, teks tombol keluar latar. |
| **P3** | 6 (`T-05`–`T-09`, `T-11`) | 6 (`V-05`–`V-09`, `V-11`) | 12 | Ikon sidebar, hidden fill, logo, topbar, chip duplikat, group vs kartu. |
| **Total** | **11** | **11** | **22** | |

### 11.3 Urutan rekomendasi verifikasi/perbaikan

1. **Render visual lebih dulu (P1)** - menu aktif `Kelola kelas` (`T-01`).
2. **Perbaiki kontras menu aktif (P1)** - teks `139:1317`/highlight `139:1307`; selaraskan label (kanan 18).
3. **Rapikan P2** - panah topbar (`T-02`), vector overshoot (`T-03`), sidebar/highlight (`T-04`), teks tombol `+ Tambah Ruangan` (`T-10`; padding teks 91/12 vs tombol 343×57).
4. **Rapikan P3** - ikon sidebar (`T-05`), hidden fill (`T-06`), logo (`T-07`), topbar (`T-08`), chip duplikat (`T-09`), group vs kartu (`T-11`).
5. **Konfirmasi konten (J.1–J.7)** sebelum desain dijadikan acuan final.

### 11.4 Kesimpulan status audit

- **Audit metadata: lengkap** - seluruh **123 node** berhasil dibaca; identitas frame, fungsi halaman, hierarki, **37 teks**, warna, properti visual, geometri, dan kontras telah didokumentasikan. Total temuan metadata **11** (P1 = 1, P2 = 4, P3 = 6).
- **Audit visual: belum lengkap** - belum ada pemeriksaan screenshot/render; **11 potensi visual** tetap berstatus potensi.
- **Konten**: **7 butir** perlu konfirmasi (`J.1`–`J.7`).
- **Hubungan halaman**: `Desktop - 32` adalah halaman peran **Admin** (tujuh entri sidebar, aktif Kelola kelas) berisi Kelola Kelas dengan tabel ruangan dan tab Kelas/Ruangan; halaman penuh tersendiri, bukan modal/state overlay. Sidebar berbentuk **flat** tanpa wrapper GROUP. Pasangan kembar yang tercatat tetap hanya **Desktop - 16 & Desktop - 17**.
- **Read-only**: tidak ada perubahan pada desain Figma, source code aplikasi, database, maupun commit Git. Dokumentasi audit disimpan di `docs/audit-figma/desktop-32.md`.
