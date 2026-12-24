# Audit Desain Figma — Halaman Absensi Santri dengan Modal Logout (`Desktop - 33`)

> Audit dilakukan **read-only** menggunakan FigCraft pada channel **`design-1`**.
> File: **TQA Darussalam (Copy)** · Page: **Page 1** · Frame: **Desktop - 33** (`143:1259`) · Tanggal audit: 2026-12-21 s.d. 2026-12-22.
> Tidak ada perubahan pada desain Figma, source code aplikasi, database, maupun Git.
> Pembacaan menggunakan `ping` dan `nodes(method: "get")`/`nodes(method: "get_batch")`. Screenshot/render visual belum diperiksa.
> Pemetaan bagian laporan: **A** = §1–2, **B** = §3, **C** = §4–5, **D** = §5, **E** = §6, **F** = §7, **G** = §8, **H** = §9.1, **I** = §10, **J** = §9.2.
> Konvensi koordinat: **root-local** (0..1440 × 0..1024) memakai `x`/`y` FigCraft apa adanya; anak GROUP **tidak** menambah offset GROUP, anak FRAME menambah posisi frame induknya.
> Rujukan halaman: `Desktop - 33` adalah **variasi state/modal** dari halaman absensi santri untuk peran **Guru** (lima entri sidebar; menu aktif **Logout**): modal konfirmasi Logout terbuka di atas halaman (overlay + kartu 502×232 + tombol Tidak/Ya). Pasangan kembar yang tercatat tetap hanya **Desktop - 16 & Desktop - 17**.

## 0. Langkah 0 — Rekonsiliasi Daftar Frame Page 1

Koneksi FigCraft channel **`design-1`** aktif (`connected: true`, latensi **5 ms**). Dokumen **TQA Darussalam (Copy)**, `Page 1` memiliki **32 frame top-level** bernama `Desktop - *`; seluruhnya berukuran **1440 × 1024**. Daftar frame mengacu pada `point.md`; audit ini membaca hanya node target `143:1259`.

| No | Nama Frame | Node ID | Ukuran | Status sebelum/setelah audit Desktop - 33 |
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
| 29 | Desktop - 33 | `143:1259` | 1440×1024 | Diaudit di dokumen ini |
| 30 | Desktop - 34 | `329:286` | 1440×1024 | Belum diaudit |
| 31 | Desktop - 35 | `329:441` | 1440×1024 | Belum diaudit |
| 32 | Desktop - 36 | `359:134` | 1440×1024 | Belum diaudit |

**Rekap Langkah 0:**
- Total frame top-level di Page 1: **32**, semuanya `1440×1024`.
- Sudah diaudit sebelum dokumen ini: **28**.
- Setelah audit Desktop - 33: progres **29 dari 32 frame**.
- Frame berikutnya sesuai urutan Page 1: **Desktop - 34 (`329:286`)**.
- **Desktop - 8, Desktop - 12, Desktop - 20, dan Desktop - 26 tidak ditemukan** di Page 1.

## 1. Identitas Frame dan Status Koneksi FigCraft (A)

| Pemeriksaan | Hasil |
|---|---|
| Channel | `design-1` (`connected: true`) |
| Koneksi | Ping FigCraft `connected: true`, latensi **5 ms** |
| Dokumen | `TQA Darussalam (Copy)` |
| Page | `Page 1` |
| Node root | `143:1259`, nama `Desktop - 33`, tipe `FRAME` |
| Posisi root di page | `x=15923`, `y=4615` |
| Ukuran root | `1440 × 1024 px` |
| Fill root | `#f9fafc`, visible, opacity 1 |
| Corner radius root | `0` |
| `clipsContent` root | `true` |
| Effects root | Tidak ada |
| `visible: false` | **0 node** |
| Hidden fill | **52 node** (`#ffffff`, `visible:false` pada 50 FRAME + 2 INSTANCE; root tidak termasuk) |
| Jumlah child langsung | **60 node** (19 `TEXT` + 41 non-teks) |
| Total node unik | **231 node** = 1 root + 60 child langsung + **170 internal** |
| Kedalaman maksimum | Level **6** di bawah root |
| Distribusi kedalaman | depth 0 = 1; depth 1 = 60; depth 2 = 102; depth 3 = 53; depth 4 = 6; depth 5 = 6; depth 6 = 3 |
| Node gagal diperoleh | **0 node** — seluruh 231 node berhasil dibaca |

Distribusi tipe seluruh 231 node:

| Tipe | Total | Root | Langsung root | Internal |
|---|---:|---:|---:|---:|
| `FRAME` | 51 | 1 | 25 | 25 |
| `VECTOR` | 78 | 0 | 1 | 77 |
| `TEXT` | 46 | 0 | 19 | 27 |
| `RECTANGLE` | 42 | 0 | 11 | 31 |
| `GROUP` | 12 | 0 | 3 | 9 |
| `INSTANCE` | 2 | 0 | 1 | 1 |
| **Total** | **231** | **1** | **60** | **170** |

- **0 node** `visible:false`.
- Respons root terdegradasi ke `standard`; 68 node subtree ter-truncate diresolusi ulang tanpa kegagalan.
- Tidak ada `layoutMode`, `constraints`, `reactions`, `boundVariables`, atau referensi style yang dikembalikan.

## 2. Fungsi dan Isi Halaman (A)

`Desktop - 33` adalah **halaman absensi santri dengan modal konfirmasi Logout terbuka**. Frame top-level penuh `1440×1024`. Berdasarkan data:

- **Peran**: Guru — `Guru` / `wellyzahra@gmail.com` di topbar (`143:1265`) dan sidebar (`143:1455`).
- **Lima entri sidebar**: `Dashboard` (`143:1464`), `Jadwal Mengajar` (`143:1470`), `Absensi Guru` (`143:1471`), `Kelola Nilai` (`143:1472`), `Logout` (`143:1473`). Menu aktif: **Logout** (highlight `143:1463`), konsisten dengan modal logout terbuka.
- **Modal Logout**: overlay `143:1488` 1504×1055 `#000000` opacity 0.4 + BACKGROUND_BLUR 10; kartu `143:1490` 502×232; teks `Apakah Anda Yakin ingin Keluar ?` (`143:1492`); tombol `Tidak` (`143:1494`/`143:1496`) dan `Ya` (`143:1498`/`143:1500`).
- **Konten di belakang modal**: kartu info `Mutawassit  A / Tafsir / 14.00 - 16.00 / Welly Zahra M, Kom` (`143:1271`), tabel `NO`/`Nama Santri`/`Nilai`/`Aksi` dengan 6 baris nilai `90`, 6 tombol `Simpan` per baris + `Simpan Semua Nilai`, 6 kotak input + 12 panah spinner, pagination `1 2 ... 7`.
- **Jenis halaman: variasi state/modal** - bukti: overlay 1504×1055 menutupi hampir seluruh frame, kartu dialog 502×232 dengan pertanyaan konfirmasi dan dua tombol, dan menu aktif `Logout`. Bukan halaman berdiri sendiri.
- **Tanpa dropdown terbuka, empty/error/loading state tabel, atau footer.** State UI statis default selain modal.

## 3. Struktur Layout dan Hierarki Node (B)

### 3.1 Fakta struktur

- Root `143:1259` memiliki **60 child langsung**: 1 GROUP sidebar (`143:1449`), 5 topbar (`143:1260`, `143:1265`, `143:1266`, `143:1268`, `143:1261`), 1 divider (`143:1269`), 6 kartu info (`143:1270`, `143:1271`, `143:1272`, `143:1274`, `143:1280`, `143:1282`), 1 tabel GROUP (`143:1287`), 1 pagination GROUP (`143:1356`), 38 elemen baris/aksi, dan 7 elemen modal (`143:1488`, `143:1490`, `143:1492`, `143:1494`, `143:1496`, `143:1498`, `143:1500`).
- **Tidak ada wrapper halaman**; posisi diatur manual. Sidebar di GROUP `Group 28` (`143:1449`, 380×1110 di `(-22,0)`).
- **46 node `TEXT`**: 19 child langsung root + 27 internal.
- **`Group 28` (`143:1449`)**: GROUP 380×1110; total **32 node termasuk dirinya**.
- **`Group 12` (`143:1287`)**: GROUP 963×532; **44 child langsung** (tabel).
- **`Group 13` (`143:1356`)**: GROUP 245×36; **12 child langsung** (pagination).
- **2 INSTANCE** (`143:1268`, `143:1451`), keduanya `qlementine-icons:user-16`.
- **12 GROUP**: `Group 28`, `Group 12`, `Group 13` + 9 grup ikon/tombol.
- **65 node yang memiliki child** (dari 231 node).
- **52 hidden fill** (50 FRAME + 2 INSTANCE).
- Tidak ada Auto Layout, constraints, reactions, atau boundVariables yang dikembalikan.

### 3.2 Pengelompokan konseptual node

| Kelompok | Child langsung root |
|---|---:|
| Root frame | - |
| Sidebar `Group 28` | 1 |
| Topbar | 5 |
| Divider | 1 |
| Kartu info | 6 |
| Tabel `Group 12` | 1 |
| Pagination `Group 13` | 1 |
| Elemen baris/aksi di luar tabel | 38 |
| Modal Logout | 7 |
| **Total** | **60** |

### 3.3 Pohon hierarki ringkas

```text
Desktop - 33 (143:1259, FRAME 1440×1024, clipsContent:true, 60 child langsung)
├─ Group 28 (143:1449, GROUP 380×1110 at -22,0): sidebar flat 18 child (latar, highlight 143:1463,
│  logo 143:1452 + image 143:1458, user 143:1451, hamburger 143:1456, 5 menu TEXT, ikon menu)
├─ Topbar: 143:1260 TEXT; 143:1265 TEXT; 143:1266 FRAME panah; 143:1268 INSTANCE; 143:1261 FRAME bell
├─ Divider: 143:1269 RECT 1082×2 #dce2e7
├─ Kartu info: 143:1270 RECT 963×202; 143:1271 TEXT; 143:1272/143:1274/143:1280 FRAME ikon; 143:1282 FRAME 99×99
├─ Group 12 (143:1287, GROUP 963×532): kartu 143:1288; band 143:1310; 4 header; 6 divider 143:1316-143:1321;
│  6 nomor; 6 nama; 6 nilai; 6 chip edit; 6 eye; 2 panah 18×36; kotak input + spinner di luar grup (lihat di bawah)
├─ Group 13 (143:1356, GROUP 245×36): 6 kotak pagination 143:1357-143:1368; 4 label; 2 panah 18×36
├─ Elemen baris di luar tabel (38): 6 TEXT Simpan; 7 FRAME save 33×33; 6 RECT input 224×48;
│  12 FRAME panah spinner 18×36; 6 TEXT nilai; 1 TEXT Simpan Semua Nilai
└─ Modal Logout: 143:1488 VECTOR overlay 1504×1055; 143:1490 RECT kartu 502×232;
   143:1492 TEXT; 143:1494 RECT tombol #facc16; 143:1496 TEXT;
   143:1498 RECT tombol #1d4ed7; 143:1500 TEXT
```

## 4. Inventaris Komponen Non-Teks (185 Node) (C)

> Seluruh **46 node `TEXT`** dirinci pada §5. Bagian ini memuat **185 node non-teks** = root 1 + 41 child langsung non-teks + 143 internal.

### 4.1 INSTANCE (2)

| Node ID | Nama komponen | Ukuran | Induk | Child |
|---|---|---|---|---|
| `143:1268` | qlementine-icons:user-16 | 49×48 | `143:1259` | 2 |
| `143:1451` | qlementine-icons:user-16 | 61×55 | `143:1449` | 2 |

### 4.2 FRAME (51 - termasuk root)

| Node ID | Nama | Ukuran | Induk | Child |
|---|---|---|---|---|
| `143:1259` | Desktop - 33 | 1440×1024 | - | 60 |
| `143:1261` | akar-icons:bell | 40×40 | `143:1259` | 1 |
| `143:1266` | weui:arrow-outlined | 23×46 | `143:1259` | 1 |
| `143:1272` | eos-icons:storage-class | 24×24 | `143:1259` | 1 |
| `143:1274` | andrsrxn:calendar-days | 24×24 | `143:1259` | 1 |
| `143:1280` | icon-park-solid:people | 20×20 | `143:1259` | 1 |
| `143:1282` | icon-park-solid:round | 99×99 | `143:1259` | 2 |
| `143:1283` | icon-park-solid:round | 99×99 | `143:1282` | 1 |
| `143:1285` | akar-icons:arrow-right | 48×48 | `143:1282` | 1 |
| `143:1290` | fe:edit | 34×34 | `143:1287` | 1 |
| `143:1293` | fe:edit | 34×34 | `143:1287` | 2 |
| `143:1302` | fe:edit | 34×34 | `143:1287` | 2 |
| `143:1343` | fe:edit | 34×34 | `143:1287` | 1 |
| `143:1345` | fe:edit | 34×34 | `143:1287` | 1 |
| `143:1348` | fe:edit | 34×34 | `143:1287` | 2 |
| `143:1358` | weui:arrow-outlined | 18×36 | `143:1356` | 1 |
| `143:1369` | weui:arrow-outlined | 18×36 | `143:1356` | 1 |
| `143:1378` | akar-icons:save | 33×33 | `143:1259` | 1 |
| `143:1383` | akar-icons:save | 33×33 | `143:1259` | 1 |
| `143:1388` | akar-icons:save | 33×33 | `143:1259` | 1 |
| `143:1393` | akar-icons:save | 33×33 | `143:1259` | 1 |
| `143:1398` | akar-icons:save | 33×33 | `143:1259` | 1 |
| `143:1403` | akar-icons:save | 33×33 | `143:1259` | 1 |
| `143:1408` | akar-icons:save | 33×33 | `143:1259` | 1 |
| `143:1419` | weui:arrow-outlined | 18×36 | `143:1259` | 1 |
| `143:1421` | weui:arrow-outlined | 18×36 | `143:1259` | 1 |
| `143:1423` | weui:arrow-outlined | 18×36 | `143:1259` | 1 |
| `143:1425` | weui:arrow-outlined | 18×36 | `143:1259` | 1 |
| `143:1427` | weui:arrow-outlined | 18×36 | `143:1259` | 1 |
| `143:1429` | weui:arrow-outlined | 18×36 | `143:1259` | 1 |
| `143:1431` | weui:arrow-outlined | 18×36 | `143:1259` | 1 |
| `143:1433` | weui:arrow-outlined | 18×36 | `143:1259` | 1 |
| `143:1435` | weui:arrow-outlined | 18×36 | `143:1259` | 1 |
| `143:1437` | weui:arrow-outlined | 18×36 | `143:1259` | 1 |
| `143:1439` | weui:arrow-outlined | 18×36 | `143:1259` | 1 |
| `143:1441` | weui:arrow-outlined | 18×36 | `143:1259` | 1 |
| `143:1452` | icon-park-solid:round | 69×69 | `143:1449` | 1 |
| `143:1456` | lucide:text-align-justify | 54×54 | `143:1449` | 1 |
| `143:1465` | boxicons:dashboard-alt-filled | 46×46 | `143:1449` | 4 |
| `143:1474` | fluent:calendar-agenda-clock-16-regular | 47×47 | `143:1449` | 1 |
| `143:1476` | carbon:report | 45×45 | `143:1449` | 2 |
| `143:1479` | basil:logout-solid | 37×37 | `143:1449` | 2 |
| `143:1295` | fe:edit | 34×34 | `143:1293` | 2 |
| `143:1297` | fe:edit | 34×34 | `143:1295` | 2 |
| `143:1299` | fe:edit | 34×34 | `143:1297` | 1 |
| `143:1304` | fe:edit | 34×34 | `143:1302` | 2 |
| `143:1306` | fe:edit | 34×34 | `143:1304` | 2 |
| `143:1308` | fe:edit | 34×34 | `143:1306` | 1 |
| `143:1350` | fe:edit | 34×34 | `143:1348` | 2 |
| `143:1352` | fe:edit | 34×34 | `143:1350` | 2 |
| `143:1354` | fe:edit | 34×34 | `143:1352` | 1 |

**Tidak ada FRAME tanpa child** di frame ini.

### 4.3 GROUP (12)

`143:1262` 26.67×33.33 (2), `143:1275` 17.98×19.68 (4), `143:1287` Group 12 963×532 (44), `143:1356` Group 13 245×36 (12), `143:1379`/`143:1384`/`143:1389`/`143:1394`/`143:1399`/`143:1404`/`143:1409` 24.75×24.75 (3 masing-masing, di dalam frame save 33×33), `143:1449` Group 28 380×1110 (18).

### 4.4 Hidden fill #ffffff: 52 node (50 FRAME + 2 INSTANCE)

INSTANCE: `143:1268, 143:1451`. FRAME (50): `143:1261, 143:1266, 143:1272, 143:1274, 143:1280, 143:1282, 143:1283, 143:1285, 143:1290, 143:1293, 143:1302, 143:1343, 143:1345, 143:1348, 143:1358, 143:1369, 143:1378, 143:1383, 143:1388, 143:1393, 143:1398, 143:1403, 143:1408, 143:1419, 143:1421, 143:1423, 143:1425, 143:1427, 143:1429, 143:1431, 143:1433, 143:1435, 143:1437, 143:1439, 143:1441, 143:1452, 143:1456, 143:1465, 143:1474, 143:1476, 143:1479, 143:1295, 143:1297, 143:1299, 143:1304, 143:1306, 143:1308, 143:1350, 143:1352, 143:1354`. Root tidak termasuk.

### 4.5 Isi `Group 12` (143:1287) - 44 anak langsung

Kartu putih `143:1288` 963×532; band header `#f1f7f5` `143:1310`; 4 header (`NO`, `Nama Santri`, `Nilai`, `Aksi`); 6 divider tipis `143:1316`-`143:1321` (953×2); 6 nomor; 6 nama; 6 chip edit `#fef3c7` (masing-masing berisi rantai `fe:edit` bersarang); 6 ikon `ant-design:eye-filled`; 2 panah `weui:arrow-outlined` 18×36.

### 4.6 Pagination dan modal

- `Group 13` (`143:1356`) 245×36 - **6 kotak** 35×33 (`143:1368, 143:1366, 143:1364, 143:1362, 143:1360, 143:1357` di x 761/803/845/887/929/971, y 854), 4 label, 2 panah 18×36 (`143:1358` (981,853), `143:1369` (786,889)).
- Modal: kartu `143:1490` 502×232 memiliki **shadow** `DROP_SHADOW` r4 `#61b55c80` opacity 0.5 (0,4); overlay `143:1488` fill `#000000` opacity **0.4** + **BACKGROUND_BLUR radius 10**.

## 5. Tipografi dan Seluruh Teks (46 Node `TEXT`) (D)

### 5.1 Aturan global seluruh 46 teks

- **Font family**: Poppins untuk 45 teks - **SemiBold 37**, **Bold 4**, **Medium 4**; **1 teks tanpa `fontName`** (`143:1271`).
- **Font size**: 15 (7), 16 (18), 18 (4), 19 (4), 21 (8), 24 (1), 25 (1); **tidak dikembalikan (3)**: `143:1265`, `143:1271`, `143:1455`.
- **Line height**: `AUTO` 45; **tidak tersedia (1)**: `143:1271`.
- **Letter spacing**: `PERCENT 0` untuk 46.
- **Text auto resize**: `NONE` 45; `HEIGHT` 1 (`143:1271`).
- **Alignment**: `textAlign` **tidak dikembalikan untuk 46/46 teks**.
- **Fill teks**: `#182433` (27), `#ffffff` (15), `#0c6b53` (4).
- Total karakter seluruh teks: **434**.

### 5.2 Seluruh teks (koordinat root-local)

**Topbar, kartu info, modal (6 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Box (x,y; W×H) | Kar. |
|---:|---|---|---|---|---:|
| 1 | `143:1260` | `Kamis, 15 Oktober  2026` | SemiBold 24; `#182433` | (393,47); 297×38 | 23 |
| 2 | `143:1265` | `Guru`<br>`wellyzahra@gmail.com` | SemiBold; size —; `#182433` | (1152,26); 218×79 | 25 |
| 3 | `143:1271` | `Mutawassit  A`<br>`         Tafsir`<br>`         14.00 - 16.00`<br>`         Welly Zahra M, Kom` | font/size/lineHeight —; `#182433` | (560,170); 435×147 | 80 |
| 4 | `143:1492` | `Apakah Anda Yakin ingin Keluar ?` | SemiBold 21; `#182433` | (706,372); 372×52 | 32 |
| 5 | `143:1496` | `Tidak` | SemiBold 21; `#182433` | (771,459); 91×52 | 5 |
| 6 | `143:1500` | `Ya` | SemiBold 21; `#ffffff` | (943,459); 91×52 | 2 |

**Tabel (22 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Box | Kar. |
|---:|---|---|---|---|---:|
| 7 | `143:1312` | `NO` | Bold 19; `#0c6b53` | (456,404); 120×52 | 2 |
| 8 | `143:1313` | `Nama Santri` | Bold 19; `#0c6b53` | (528,404); 145×52 | 11 |
| 9 | `143:1314` | `Nilai` | Bold 19; `#0c6b53` | (840,404); 120×52 | 5 |
| 10 | `143:1315` | `Aksi` | Bold 19; `#0c6b53` | (1212,403); 120×52 | 4 |
| 11 | `143:1322` | `1` | SemiBold 16; `#182433` | (464,472); 24×34 | 1 |
| 12 | `143:1323` | `2` | SemiBold 16; `#182433` | (463,540); 24×34 | 1 |
| 13 | `143:1324` | `3` | SemiBold 16; `#182433` | (463,598); 24×34 | 1 |
| 14 | `143:1325` | `4` | SemiBold 16; `#182433` | (463,662); 24×34 | 1 |
| 15 | `143:1326` | `5` | SemiBold 16; `#182433` | (463,724); 24×34 | 1 |
| 16 | `143:1327` | `6` | SemiBold 16; `#182433` | (464,791); 24×34 | 1 |
| 17 | `143:1328` | `Maysa Suwandi Putri` | SemiBold 16; `#182433` | (528,472); 179×34 | 19 |
| 18 | `143:1329` | `Ramzi Dzaki` | SemiBold 16; `#182433` | (528,536); 158×34 | 11 |
| 19 | `143:1330` | `Ramzi Dzaki` | SemiBold 16; `#182433` | (528,600); 158×34 | 11 |
| 20 | `143:1331` | `Ramzi Dzaki` | SemiBold 16; `#182433` | (528,661); 158×34 | 11 |
| 21 | `143:1332` | `Ramzi Dzaki` | SemiBold 16; `#182433` | (528,727); 158×34 | 11 |
| 22 | `143:1333` | `Ramzi Dzaki` | SemiBold 16; `#182433` | (528,790); 158×34 | 11 |
| 23 | `143:1443` | `90` | SemiBold 16; `#182433` | (804,469); 179×34 | 2 |
| 24 | `143:1448` | `90` | SemiBold 16; `#182433` | (804,534); 179×34 | 2 |
| 25 | `143:1444` | `90` | SemiBold 16; `#182433` | (804,599); 179×34 | 2 |
| 26 | `143:1447` | `90` | SemiBold 16; `#182433` | (804,664); 179×34 | 2 |
| 27 | `143:1445` | `90` | SemiBold 16; `#182433` | (804,728); 179×34 | 2 |
| 28 | `143:1446` | `90` | SemiBold 16; `#182433` | (804,789); 179×34 | 2 |

**Aksi dan pagination (11 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Box | Kar. |
|---:|---|---|---|---|---:|
| 29 | `143:1371` | `Simpan` | SemiBold 15; `#ffffff` | (1249,470); 67×25 | 6 |
| 30 | `143:1372` | `Simpan` | SemiBold 15; `#ffffff` | (1251,533); 67×25 | 6 |
| 31 | `143:1373` | `Simpan` | SemiBold 15; `#ffffff` | (1251,598); 67×25 | 6 |
| 32 | `143:1374` | `Simpan` | SemiBold 15; `#ffffff` | (1251,660); 67×25 | 6 |
| 33 | `143:1375` | `Simpan` | SemiBold 15; `#ffffff` | (1251,722); 67×25 | 6 |
| 34 | `143:1376` | `Simpan` | SemiBold 15; `#ffffff` | (1251,788); 67×25 | 6 |
| 35 | `143:1377` | `Simpan Semua Nilai` | SemiBold 15; `#ffffff` | (1192,853); 165×25 | 18 |
| 36 | `143:1367` | `1` | Medium 18; `#182433` | (807,859); 28×23 | 1 |
| 37 | `143:1365` | `2` | Medium 18; `#182433` | (849,859); 28×23 | 1 |
| 38 | `143:1363` | `...` | Medium 18; `#182433` | (891,854); 28×23 | 3 |
| 39 | `143:1361` | `7` | Medium 18; `#182433` | (931,858); 28×23 | 1 |

**Sidebar (7 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Box | Kar. |
|---:|---|---|---|---|---:|
| 40 | `143:1454` | `TQA Darussalam` | SemiBold 25; `#ffffff` | (112,148); 246×52 | 14 |
| 41 | `143:1455` | `Guru`<br>`wellyzahra@gmail.com` | SemiBold; size —; `#ffffff` | (98,227); 218×79 | 25 |
| 42 | `143:1464` | `Dashboard` | SemiBold 21; `#ffffff` | (108,366); 246×52 | 9 |
| 43 | `143:1470` | `Jadwal Mengajar` | SemiBold 21; `#ffffff` | (110,442); 246×52 | 15 |
| 44 | `143:1471` | `Absensi Guru` | SemiBold 21; `#ffffff` | (112,511); 246×52 | 12 |
| 45 | `143:1472` | `Kelola Nilai` | SemiBold 21; `#ffffff` | (110,584); 246×52 | 12 |
| 46 | `143:1473` | `Logout` | SemiBold 21; `#ffffff` | (110,650); 246×52 | 6 |

### 5.3 Ringkasan teks

| Font | Jumlah | Ukuran | Jumlah | Warna | Jumlah |
|---|---|---|---|---|---|
| Poppins SemiBold | 37 | 15 | 7 | #182433 | 27 |
| Poppins Bold | 4 | 16 | 18 | #ffffff | 15 |
| Poppins Medium | 4 | 18 | 4 | #0c6b53 | 4 |
| Tidak tersedia | 1 (143:1271) | 19 | 4 | | |
| | | 21 | 8 | | |
| | | 24 | 1 | | |
| | | 25 | 1 | | |
| | | Tidak tersedia | 3 | | |

### Verifikasi konsistensi

- 6 + 22 + 11 + 7 = **46 teks** = 46 node TEXT (19 langsung root + 27 internal).
- Total karakter = **434** = totalChars.
- 1 root + 60 child langsung + 170 internal = **231** = jumlah kolom Total distribusi tipe = jumlah seluruh bucket kedalaman (1+60+102+53+6+6+3).

## 6. Warna dan Seluruh Properti Visual (E)

### 6.1 Fill dan palet warna

| Warna / tipe fill | Total | Visible | Hidden |
|---|---:|---:|---:|
| `#ffffff` | 80 | 28 | 52 |
| `#875006` | 15 | 15 | 0 |
| `#182433` | 11 | 11 | 0 |
| `#465362` | 4 | 4 | 0 |
| `#facc16` | 1 | 1 | 0 |
| `#1d4ed7` | 1 | 1 | 0 |
| `#dce2e7` | 1 | 1 | 0 |
| `#000000` | 1 | 1 | 0 |
| `#e5f4f1` | 1 | 1 | 0 |
| `#f9fafc` | 1 | 1 | 0 |
| **Total SOLID** | **116** | | |
| IMAGE | **0** | - | - |
| **Total fill** | **116** | | |

- Tidak ada fill `IMAGE` yang dikembalikan (0); `143:1458` (`image 6`) tidak menyumbang entri warna dan isinya tidak tersedia.
- `#875006` 15 fill = vector pensil di rantai `fe:edit` (`143:1291, 1294, 1296, 1298, 1300, 1303, 1305, 1307, 1309, 1344, 1346, 1349, 1351, 1353, 1355`).
- `#465362` 4 fill = `143:1276`, `143:1279` (vector ikon info) + `143:1359`, `143:1370` (vector panah pagination).
- `#dce2e7` 1 fill = divider `143:1269`.
- `#2dd4c0` highlight `143:1463` tidak muncul di pembacaan tree root tetapi terbaca `#2dd4c0` pada pembacaan langsung sidebar.

### 6.2 Stroke, radius, shadow, dan effects

- **Stroke (37 entri)**: `#dce2e7` w1 ×7 (`143:1270`, `143:1413`-`143:1418`); `#0c6b53` w5 ×1 (`143:1490`); `#465362` w2 ×2 (`143:1263`, `143:1264`); `#465362` w1.5 ×3 (`143:1277`-`143:1279`); `#0c6b53` w4 ×1 (`143:1286`); `#ffffff` w2 ×21 (`143:1380`-`143:1382`, `143:1385`-`143:1387`, `143:1390`-`143:1392`, `143:1395`-`143:1397`, `143:1400`-`143:1402`, `143:1405`-`143:1407`, `143:1410`-`143:1412`); `#ffffff` w5 ×1 (`143:1457`).
- **Radius**: **231 node** = `0` (113) + `10` (8) + `25` (1) + `30` (1) + `60` (1) + **tanpa atribut** (107).
- **Effects**: `143:1270` dan `143:1490` DROP_SHADOW r4 `#61b55c80` 0.5 (0,4); `143:1488` **BACKGROUND_BLUR radius 10**.
- **Opacity non-1**: node `143:1276` = **0.2**; paint `143:1488` fill opacity **0.4**.

### 6.3 Kontras terhitung dari HEX metadata

| Pasangan | Rasio | Konteks |
|---|---:|---|
| `#ffffff` / `#2dd4c0` | **1.86:1** | highlight `143:1463`, label `143:1473` - **gagal** |
| `#182433` / `#facc16` | 10.24:1 | teks modal `Tidak` `143:1496` di tombol `143:1494` |
| `#ffffff` / `#1d4ed7` | 6.72:1 | teks modal `Ya` `143:1500` di tombol `143:1498` |
| `#182433` / `#ffffff` | 15.68:1 | teks kartu info `143:1271` di `143:1270`; teks modal `143:1492` di kartu `143:1490` |

Tidak dapat dihitung (latar tidak dikembalikan): header tabel `#0c6b53` di `143:1310`, teks `Simpan` di `143:1335`, `Simpan Semua Nilai` di `143:1341`.

### 6.4 Perbandingan palet status

Tidak ada chip status berwarna di frame ini (termasuk di belakang modal). Yang ada: tombol modal `Ya` **#1d4ed7** dan `Tidak` **#facc16** - **sama persis Desktop - 15**. Ini menyelesaikan pertanyaan token: **#1d4ed7 = tombol modal**, **#1d4ed8 = chip status Berlangsung** (Desktop - 22/28/29).

### Verifikasi konsistensi

- Fill: 10 warna = **116 solid** + 0 IMAGE.
- Radius: 113+8+1+1+1+107 = **231** = jumlah node.
- INSTANCE 2, GROUP 12, FRAME 51 = distribusi tipe Tahap 1.
- Hidden fill 52 = 50 FRAME + 2 INSTANCE.
- Teks: 45 AUTO + 1 tidak tersedia = 46; 45 NONE + 1 HEIGHT = 46.
- Stroke: 7+1+2+3+1+21+1 = 37.

## 7. Posisi, Ukuran, Alignment, dan Overflow (F)

**Rumus konversi (satu kalimat):** root-local(n) = x/y FigCraft apa adanya + offset ancestor FRAME/INSTANCE saja (GROUP dilewati) - terbukti `Group 26` `143:1449` di `(-22,0)` sama dengan anak pertamanya `143:1450` di `(-22,0)`; halaman = (15923 + x, 4615 + y).

### 7.1 Sidebar (`Group 28`)
- Latar `143:1450`: `(-22,0)` 380×1110 → keluar root **kiri 22, bawah 86**.
- Highlight `143:1463`: `(-9,634)` 345×71 → keluar kiri **9**.
- Label `Logout` `143:1473`: `(110,650)` 246×52 → kanan **356** vs highlight **336** = overflow **kanan 20 px**; bawah **702** vs **705** → **0**; pusat **dx 69.5, dy 6.5**.
- 5 label y 366/442/511/584/650 → pitch **76/69/73/66**.
- Ikon menu 46/47/40/45/37 pusat x 57/56.5/61/58.5/57.5, dCy **-10/-14.5/-12/-9.5/-11.5**.

### 7.2 Logo
- Frame `143:1452`: `(24,131)` 69×69; image `143:1458`: `(10,125)` 98×63 → overlap **69×57**; hamburger `143:1456`: `(20,46)` 54×54.

### 7.3 Topbar
- Pusat y: user `143:1268` 57 · bell `143:1261` 58 · akun `143:1265` 65.5 · tanggal `143:1260` 66 · panah `143:1266` 71 → rentang **14 px**.
- Panah `143:1266`: `(1425,48)` 23×46 → kanan 1448, **keluar root 8 px**; vector `143:1267`: melewati frame **9.0465/14.2983**, keluar root **17.046**.

### 7.4 Divider
- `143:1269`: `(358,115)` 1082×2 (`#dce2e7`) → tepi kanan **1440** (tepat).

### 7.5 Kartu info
- `143:1270`: `(411,144)` 963×202; teks `143:1271`: `(560,170)` 435×147 → margin **kiri 149, atas 26, kanan 379, bawah 29**.
- Ikon `143:1272` (559,217) 24×24 · `143:1274` (558,251) 24×24 · `143:1280` (563,285) 20×20; badge `143:1282` (424,191) 99×99 → di dalam kartu.

### 7.6 Group 12 (tabel)
- `(415,376)` 963×532; kartu `143:1288` identik 963×532 (selisih 0) - **sama ukuran** dengan Desktop - 31 `139:886`.
- 6 divider `143:1316`-`143:1321`: x **420..1373** (953) - semua di dalam kartu (415..1378) dan root.
- Header `NO` (456,404) · `Nama Santri` (528,404) · `Nilai` (840,404) · `Aksi` (1212,403).
- Nomor y `472/540/598/662/724/791` → pitch **68/58/64/62/67**; nama x 528; nilai `90` x 804.

### 7.7 Group 13 (pagination)
- `(761,853)` 245×36 - **sama ukuran** dengan Desktop - 31 `139:1270`.
- 6 kotak 35×33 x 761/803/845/887/929/971 y 854; 4 label di kotak 2-5; kotak 1 & 6 kosong.
- Panah `143:1358` (981,853) 18×36 → **overlap kotak 6 18×33**; vector `143:1359` keluar **7.08/11.19**.
- Panah `143:1369` (786,889) 18×36 → **20 px di bawah kartu** (925 vs 908); vector `143:1370` keluar **7.08/11.19**.

### 7.8 Input dan spinner
- 6 kotak input 224×48 di (779, 457/522/586/651/715) dan (782,777).
- 12 panah spinner 18×36 dalam 6 pasang (x 961 & 969): pasangan **overlap 10×36**; panah overlap kotak input **y 6 px**; semua vector keluar **7.08/11.19**.

### 7.9 Modal
- Overlay `143:1488`: `(-66,-16)` 1504×1055 → keluar root **kiri 66, atas 16, bawah 15**; **kanan 1438 → celah 2 px** dari root 1440.
- Kartu `143:1490`: `(633,323)` 502×232 → pusat `(884,439)` vs root `(720,512)` = **dx 164, dy -73**.
- Teks `143:1492`: `(706,372)` 372×52 → di dalam kartu.
- Tombol `Tidak` `143:1494`: `(744,443)` 111×62; teks `143:1496`: `(771,459)` 91×52 → overflow kanan **7**, bawah **6**; pusat dx 17/dy 11.
- Tombol `Ya` `143:1498`: `(902,443)` 111×62; teks `143:1500`: `(943,459)` 91×52 → overflow kanan **21**, bawah **6**; pusat dx 31/dy 11.
- Jarak antar tombol **47 px**.

### 7.10 Batas root
- Keluar root: sidebar kiri 22/bawah 86; highlight kiri 9; panah topbar kanan 8 (vector 17.046); overlay kiri 66/atas 16/bawah 15.
- Di dalam root: kartu info kanan 1374, tabel kanan 1378, modal kanan 1135/bawah 555.

## 8. Temuan Terkonfirmasi dari Metadata (13 Temuan) (G)

Total temuan **Desktop - 33 = 13** (`T-01`–`T-13`; **P1 = 2, P2 = 4, P3 = 7**).

**Konfirmasi 11 pola sistemik:**

| Pola | Ada? | Node ID / angka | Prio |
|---|---|---|---|
| 1. Panah topbar ter-clip | **ADA** (T-02) | `143:1266`/`143:1267`; frame keluar root 8; vector 9.0465/14.2983, root 17.046 | P2 |
| 2. Highlight menu aktif 1.86:1 | **ADA** (T-01) | `143:1463`/`143:1473`; 1.86:1; kanan 20/bawah 0; dx 69.5/dy 6.5 | P1 |
| 3. Sidebar/highlight keluar root | **ADA** (T-04) | `143:1450` kiri 22/bawah 86; `143:1463` kiri 9 | P2 |
| 4. Ikon sidebar tidak seragam | **ADA** (T-05) | ukuran 37-47; pusat x 56.5-61; pitch 66-76; dCy 9.5-14.5 | P3 |
| 5. Hidden fill putih | **ADA** (T-06) | 52 node (50 FRAME + 2 INSTANCE) | P3 |
| 6. Logo image + frame overlap | **ADA** (T-07) | `143:1452`/`143:1458`; overlap **69×57** | P3 |
| 7. Topbar tidak sejajar vertikal | **ADA** (T-08) | pusat y 57-71, rentang 14 | P3 |
| 8. Vector panah melewati frame induk | **ADA** (T-03) | 23×46 `143:1267`: 9.0465/14.2983; 18×36 ×14: **7.08/11.19** | P2 |
| 9. Divider tabel keluar kartu | **-** | 6 divider `143:1316`-`143:1321` x 420..1373 di dalam kartu 415..1378 dan root | - |
| 10. Pagination kotak duplikat/kosong | **ADA** (T-09) | 6 kotak, 4 label, kotak 1 & 6 kosong, panah kanan overlap kotak 6 18×33, panah kiri 20 px di bawah kartu | P1 |
| 11. Palet status tidak konsisten | **-** | tidak ada chip status berwarna (termasuk di belakang modal) | - |

| ID | Prio | Temuan | Bukti Node ID dan angka |
|---|---|---|---|
| T-01 | **P1** | Highlight menu aktif 1.86:1; label melewati highlight 20 px. *(pola 2)* | `143:1463` #2dd4c0 345×71; `143:1473` putih 246×52; **1.86:1**; kanan **20**, bawah 0; dx 69.5/dy 6.5. |
| T-02 | **P2** | Panah topbar keluar root. *(pola 1)* | `143:1266` kanan 1448 (**8**); `143:1267` root 17.046. |
| T-03 | **P2** | Vector panah melewati frame induk. *(pola 8)* | 23×46 `143:1267`: **9.0465/14.2983**; 18×36 ×14: **7.08/11.19**. |
| T-04 | **P2** | Sidebar/highlight keluar root. *(pola 3)* | `143:1450` 380×1110 di (-22,0) → kiri **22**, bawah **86**; `143:1463` kiri **9**. |
| T-05 | **P3** | Ikon/label sidebar tidak seragam. *(pola 4)* | 46/47/40/45/37; pusat x rentang 4.5; pitch 76/69/73/66; dCy 9.5-14.5. |
| T-06 | **P3** | 52 hidden fill #ffffff. *(pola 5)* | 50 FRAME + 2 INSTANCE; root tidak termasuk. |
| T-07 | **P3** | Logo image dan frame beririsan. *(pola 6)* | overlap **69×57** (`143:1452` vs `143:1458`). |
| T-08 | **P3** | Topbar tidak sejajar vertikal. *(pola 7)* | pusat y 57/58/65.5/66/71; rentang **14**. |
| T-09 | **P1** | Pagination kotak kosong + panah menumpuk/keluar kartu. *(pola 10)* | 6 kotak vs 4 label; kotak 1 & 6 kosong; `143:1358` overlap kotak 6 **18×33**; `143:1369` **20 px** di bawah kartu; vector 7.08/11.19. |
| T-10 | **P3** | *(baru)* Overlay tidak menutupi seluruh root. | `143:1488` 1504×1055 di (-66,-16): kiri **66**, atas **16**, bawah **15** keluar; kanan **1438** → **celah 2 px** dari 1440. |
| T-11 | **P3** | *(baru)* Kartu modal tidak di tengah. | `143:1490` pusat (884,439) vs root (720,512) → **dx 164, dy -73**. Apakah Desktop - 15 juga tidak di tengah tidak dapat diverifikasi tanpa membaca dokumen lain (keterbatasan). |
| T-12 | **P3** | *(baru)* Panah spinner berpasangan menumpuk dan menembus kotak input. | 6 pasang 18×36 (x 961 & 969): overlap pasangan **10×36**; panah overlap kotak input y **6 px**; vector 7.08/11.19. |
| T-13 | **P2** | *(baru)* Teks tombol modal keluar dari tombol. | `Ya` `143:1500` (943,459) 91×52 vs `143:1498` (902,443) 111×62 → kanan **21**, bawah **6**; `Tidak` `143:1496` vs `143:1494` → kanan **7**, bawah **6**. |

**Rekap prioritas T: P1 = 2 (T-01, T-09); P2 = 4 (T-02, T-03, T-04, T-13); P3 = 7 (T-05-T-08, T-10-T-12). Total 13.**

## 9. Potensi Masalah Visual dan Konfirmasi Konten (H, J)

### 9.1 Potensi Masalah Visual yang Belum Diverifikasi (13 Potensi) (H)

| ID | T | Prio | Potensi masalah visual | Belum terverifikasi karena |
|---|---|---|---|---|
| V-01 | T-01 | **P1** | Label `Logout` pudar di highlight teal (1.86:1) dan melewati highlight 20 px kanan | Tidak ada render; overlap bbox bukan bukti glyph bertabrakan |
| V-02 | T-02 | **P2** | Panah topbar tampak terpotong: frame `143:1266` berakhir 8 px di luar root | Clipping piksel belum diperiksa; butir ini hanya posisi frame terhadap root |
| V-03 | T-03 | **P2** | Ujung vector panah tampak ter-clip: `143:1267` 9.0465/14.2983; 14 panah 18×36 7.08/11.19 (aspek vector terhadap frame; node sama dengan V-09 dan V-12, dinyatakan di sini sekali) | Clipping vector belum diperiksa |
| V-04 | T-04 | **P2** | Tepi kiri/bawah sidebar (22/86) dan kiri highlight (9) tampak terpotong | Hasil potongan butuh render |
| V-05 | T-05 | **P3** | Ikon menu sidebar tampak tidak membentuk kolom seragam | Kesejajaran optis belum diperiksa |
| V-06 | T-06 | **P3** | 52 hidden fill putih berpotensi muncul sebagai kotak putih saat render atau ekspor; belum terverifikasi | Perilaku renderer terhadap fill `visible:false` belum diuji |
| V-07 | T-07 | **P3** | Logo tampak ganda/bergeser (overlap 69×57) | Isi IMAGE `143:1458` tidak tersedia; render belum diperiksa |
| V-08 | T-08 | **P3** | Item topbar tampak tidak sejajar vertikal (57-71) | Persepsi optis butuh render |
| V-09 | T-09 | **P1** | Pagination tampak membingungkan: 6 kotak hanya 4 berlabel, kotak 1 & 6 kosong, panah kanan menimpa kotak 6 (18×33), panah kiri menggantung 20 px di bawah kartu | Render belum diperiksa; maksud kotak kosong belum dikonfirmasi |
| V-10 | T-10 | **P3** | Overlay berpotensi tidak menutupi seluruh root: celah 2 px di kanan, keluar 66/16/15 di kiri/atas/bawah | Hasil clipping overlay dan tampilan dim belum diperiksa |
| V-11 | T-11 | **P3** | Kartu modal berpotensi tampak tidak di tengah (dx 164, dy -73 dari pusat root) | Belum ada render; apakah disengaja tidak diketahui |
| V-12 | T-12 | **P3** | Panah spinner berpotensi saling menumpuk (10×36) dan menembus kotak input (y 6 px) | Render belum diperiksa; apakah tumpukan disengaja tidak diketahui |
| V-13 | T-13 | **P2** | Teks tombol modal berpotensi keluar tombol: `Ya` 21 px kanan/6 bawah; `Tidak` 7/6 | Bbox teks adalah line box, bukan batas glyph; render belum diperiksa |

**Rekap prioritas V: P1 = 2 (V-01, V-09); P2 = 4 (V-02-V-04, V-13); P3 = 7 (V-05-V-08, V-10-V-12). Total 13.**

### 9.2 Perlu Konfirmasi Konten (7 Butir: J.1–J.7) (J)

#### J.1 Hari vs tanggal
- Topbar `Kamis, 15 Oktober  2026` (`143:1260`): 15 Okt 2026 = **Kamis** - konsisten.
- Tabel 6 baris tanpa tanggal; kartu info tanpa tanggal.

#### J.2 Duplikat
- Nilai `90` ×6 sama; `Ramzi Dzaki` ×5 + `Maysa Suwandi Putri` ×1.
- 6 `Simpan` per baris + 1 `Simpan Semua Nilai`; 7 ikon save 33×33.
- 12 panah spinner dalam 6 pasang; 6 kotak pagination vs 4 label.

#### J.3 Bentrok jadwal
- Kartu info `Mutawassit A / Tafsir / 14.00 - 16.00 / Welly Zahra M, Kom` - jam dan mapel ada; tabel 6 baris tanpa jam/tanggal - bentrok per baris tidak dapat dinilai.

#### J.4 Typo/karakter khusus
- `Mutawassit  A` - spasi ganda (`143:1271`); indentasi **9 spasi**.
- `Kamis, 15 Oktober  2026` - spasi ganda (`143:1260`).
- Pagination `...` - titik tiga literal (`143:1363`).
- `Apakah Anda Yakin ingin Keluar ?` - **spasi sebelum `?`** (`143:1492`).
- `NO` huruf besar (`143:1312`).

#### J.5 Akun
- `Guru\nwellyzahra@gmail.com` di topbar `143:1265` dan sidebar `143:1455` - **konsisten** (teks identik 25 karakter; warna #182433 vs #ffffff).
- Kartu `Welly Zahra M, Kom` - apakah orang yang sama tidak dapat dipastikan dari teks.

#### J.6 State UI
- Tidak ada chip status (termasuk di belakang modal).
- **Modal Logout terbuka** - state modal terdokumentasi; tombol `Tidak` `#facc16`, `Ya` `#1d4ed7`.
- 6 baris terisi; `Simpan` per baris + `Simpan Semua Nilai` - tidak ada node hover/disabled/pressed, tidak ada `visible:false` di data.

#### J.7 Ruang kosong
- Sidebar kiri **22**, bawah **86**; highlight kiri **9**; panah topbar kanan **8**.
- Overlay kiri **66**/atas **16**/bawah **15**, **celah kanan 2 px**.
- Kartu info kanan **1374**; tabel kanan **1378**; modal kanan **1135**/bawah **555**.

**Verifikasi konsistensi:** 13 T (P1=2, P2=4, P3=7) ↔ 13 V (P1=2, P2=4, P3=7) ↔ 7 butir J (`J.1`-`J.7`).

## 10. Keterbatasan Pemeriksaan dan Informasi yang Tidak Diperoleh (I)

- **Node gagal: 0** dari **231 node**. Tidak ada timeout; 68 node subtree ter-truncate diresolusi ulang.
- **textAlign**: tidak dikembalikan untuk **46/46** teks.
- **fontSize**: tidak tersedia untuk 3 node - `143:1265`, `143:1271`, `143:1455`.
- **fontName**: tidak tersedia untuk 1 node - `143:1271`.
- **lineHeight**: AUTO 45 / tidak tersedia 1 (`143:1271`); **textAutoResize**: NONE 45 / HEIGHT 1 (`143:1271`).
- **reactions/prototype**, **componentId** (2 INSTANCE: `143:1268`, `143:1451`), dan **layoutMode/constraints** tidak dikembalikan.
- **Isi IMAGE** `143:1458` (`image 6`) tidak tersedia; fill `IMAGE` tidak dikembalikan pada pembacaan ini (0 IMAGE).
- **Konteks**: overlay `143:1488` fill `#000000` opacity **0.4** + **BACKGROUND_BLUR 10**; `143:1276` opacity **0.2**; `#875006` 15 vector pensil; `#465362` 4 fill; `#dce2e7` 1 fill.
- **Keterbatasan pembacaan**: `#2dd4c0` highlight `143:1463` tidak muncul di tree root tetapi terbaca di pembacaan langsung sidebar - bukan data hilang.
- **Kontras tidak dapat dihitung** (latar tidak dikembalikan): header tabel `#0c6b53` di `143:1310`, teks `Simpan` di `143:1335`, `Simpan Semua Nilai` di `143:1341`.
- **Butuh render**: clipping visual, tabrakan glyph, keterbacaan, urutan z, hasil shadow/blur, perilaku hidden fill, isi image.

## 11. Rekap, Matriks Prioritas, Rekomendasi, dan Kesimpulan

### 11.1 Rekap jumlah temuan

- **Node unik**: **231 node** (1 root + 60 child langsung + 170 internal); **46 node `TEXT`** (434 karakter); **65 node berchild**; **0 node gagal dibaca**.
- **Temuan terkonfirmasi dari metadata**: **13** (`T-01`–`T-13`; P1 = 2, P2 = 4, P3 = 7).
- **Potensi masalah visual belum diverifikasi**: **13** (`V-01`–`V-13`; P1 = 2, P2 = 4, P3 = 7).
- **Total temuan + potensi visual**: **26**.
- **Perlu konfirmasi konten**: **7 butir** (`J.1`–`J.7`).
- **Total butir audit**: **33** (13 temuan metadata + 13 potensi visual + 7 konfirmasi konten).

### 11.2 Matriks prioritas

| Prioritas | Temuan terkonfirmasi | Potensi visual | Total | Fokus |
|---|---:|---:|---:|---|
| **P0** | 0 | 0 | 0 | Tidak ada temuan yang terbukti kritis/blocking. |
| **P1** | 2 (`T-01`, `T-09`) | 2 (`V-01`, `V-09`) | 4 | Kontras menu aktif; pagination kosong/overlap. |
| **P2** | 4 (`T-02`–`T-04`, `T-13`) | 4 (`V-02`–`V-04`, `V-13`) | 8 | Panah topbar/vector, sidebar/highlight, teks tombol modal. |
| **P3** | 7 (`T-05`–`T-08`, `T-10`–`T-12`) | 7 (`V-05`–`V-08`, `V-10`–`V-12`) | 14 | Ikon sidebar, hidden fill, logo, topbar, overlay, modal, spinner. |
| **Total** | **13** | **13** | **26** | |

### 11.3 Urutan rekomendasi verifikasi/perbaikan

1. **Render visual lebih dulu (P1)** - menu aktif `Logout` (`T-01`) dan pagination (`T-09`).
2. **Perbaiki kontras menu aktif (P1)** - teks `143:1473`/highlight `143:1463`; selaraskan label (kanan 20 px).
3. **Rapikan pagination (P1)** - isi/kurangi kotak kosong 1 & 6; sejajarkan label; geser panah kiri masuk kartu (20 px); hindari panah kanan menimpa kotak 6.
4. **Rapikan P2** - panah topbar (`T-02`), vector overshoot (`T-03`), sidebar/highlight (`T-04`), teks tombol modal (`T-13`; `Ya` overflow 21/6, `Tidak` 7/6).
5. **Rapikan P3** - ikon sidebar (`T-05`), hidden fill (`T-06`), logo (`T-07`), topbar (`T-08`), overlay (`T-10`), modal center (`T-11`), spinner (`T-12`).
6. **Konfirmasi konten (J.1–J.7)** sebelum desain dijadikan acuan final.

### 11.4 Kesimpulan status audit

- **Audit metadata: lengkap** - seluruh **231 node** berhasil dibaca; identitas frame, fungsi halaman, hierarki, **46 teks**, warna, properti visual, geometri, dan kontras telah didokumentasikan. Total temuan metadata **13** (P1 = 2, P2 = 4, P3 = 7).
- **Audit visual: belum lengkap** - belum ada pemeriksaan screenshot/render; **13 potensi visual** tetap berstatus potensi.
- **Konten**: **7 butir** perlu konfirmasi (`J.1`–`J.7`).
- **Hubungan halaman**: `Desktop - 33` adalah **variasi state/modal** (modal Logout terbuka) dari halaman absensi santri peran **Guru**; pasangan kembar yang tercatat tetap hanya **Desktop - 16 & Desktop - 17**.
- **Read-only**: tidak ada perubahan pada desain Figma, source code aplikasi, database, maupun commit Git. Dokumentasi audit disimpan di `docs/audit-figma/desktop-33.md`.
