# Audit Desain Figma — Kelola Mata Pelajaran (`Desktop - 4`)

> Dokumentasi hasil audit read-only menggunakan FigCraft (channel `design-1`).
> File Figma: **TQA Darussalam (Copy)** · Page: **Page 1** · Frame: **Desktop - 4** (`22:10`) · Tanggal audit: 2026-12-20.
> Tidak ada perubahan yang dilakukan pada desain Figma maupun file proyek.
> Pembacaan dilakukan per kelompok layer dengan `nodes(method: "get")` dan `nodes(method: "get_batch")`.

## 1. Identitas Frame

| Atribut | Nilai |
|---|---|
| Nama | `Desktop - 4` |
| Node ID | `22:10` |
| Tipe | `FRAME` |
| Posisi di page | x = 4991, y = 173 |
| Ukuran | 1440 × 1024 px |
| Fill | `#f9fafc` |
| Corner radius | 0 |
| Clips content | `true` |
| Jumlah child langsung | **73 node** |
| Distribusi child langsung | 2 `VECTOR`, 20 `RECTANGLE`, 2 `INSTANCE`, 18 `FRAME`, 31 `TEXT`, **0 `GROUP`** |
| Grup utama | Tidak ada — seluruh 73 node merupakan child langsung root frame (struktur datar) |
| Jumlah node teks | 31 |

## 2. Fungsi Halaman

Berdasarkan elemen yang ditemukan, frame `Desktop - 4` adalah halaman **Kelola Mata Pelajaran** pada dashboard admin TQA Darussalam:

- Judul halaman: **“Kelola Mata Pelajaran”** dengan subjudul **“Kelola data mata pelajaran TQA Darussalam.”**
- Tombol utama: **+ Tambah Mata Pelajaran**.
- Toolbar pencarian: **Cari Mata Pelajaran...**.
- Tabel data mata pelajaran dengan kolom **NO, Nama Mata Pelajaran, Deskripsi, Status, Aksi**.
- Tiga baris data contoh:
  1. **Tahsin** — Baca Tulis Al Quran — Aktif
  2. **Tafsir** — Baca Tulis Al Quran — Aktif
  3. **Tahfiz** — Baca Tulis Al Quran — Aktif
- Sidebar kiri dengan menu aktif **Mata Pelajaran** (highlight `#2dd4c0`).
- Tidak ditemukan tab, dropdown filter, QR barcode, maupun pagination pada frame ini.

## 3. Struktur Layout dan Hierarki Parent-Child

### 3.1 Fakta Struktur Layer (Figma)

- Root `Desktop - 4` (`22:10`) memiliki **73 child langsung**.
- **Tidak ada `GROUP`** di dalam frame; seluruh elemen sidebar, topbar, header, kontrol, dan tabel berada langsung di bawah root.
- Semua child berstatus `visible: true`, tanpa node tersembunyi.
- Seluruh elemen diposisikan secara absolut; tidak terlihat adanya auto-layout pada struktur frame.
- Panel tabel `55:1377` bertipe **`VECTOR`** (bernama `Rectangle 132`), bukan `RECTANGLE` seperti panel pada frame lain. Ini merupakan perbedaan struktur layer, bukan otomatis bug.
- Seluruh **31 node teks** berada di root.
- Seluruh frame ikon memiliki child (tidak ditemukan frame ikon kosong seperti `24:135` pada Desktop - 3).

### 3.2 Pengelompokan Konseptual (hasil analisis, bukan struktur layer)

1. **Sidebar** x -22 s/d 358, y -20 s/d 1090.
2. **Topbar** area x 358–1440, dipisahkan garis `55:1296` di y=115.
3. **Header konten** x 393–980: ikon bulat + judul “Kelola Mata Pelajaran”.
4. **Baris kontrol** y 259–316: search box + tombol `+ Tambah Mata Pelajaran`.
5. **Panel tabel** x 417–1380, y 365–671: header + 3 baris data, tanpa pagination.

### 3.3 Pohon Hierarki

```text
Desktop - 4 (22:10, FRAME 1440×1024, 73 child langsung)
│
├─ [Sidebar — child langsung root]
│  ├─ Rectangle 104 (22:11) — bg sidebar 380×1110 #0c6b53
│  ├─ lucide:text-align-justify (22:17) — ikon hamburger, child Vector (22:18)
│  ├─ icon-park-solid:round (22:13) — ikon bulat logo, child Vector (22:14)
│  ├─ image 6 (22:19) — logo gambar
│  ├─ TQA Darussalam (22:15)
│  ├─ qlementine-icons:user-16 (22:12, INSTANCE) — 2 vector
│  ├─ Admin\nwellyzahra@gmail.com (22:16)
│  ├─ Rectangle 106 (54:1238) — highlight menu aktif #2dd4c0
│  ├─ boxicons:dashboard-alt-filled (22:22) + Dashboard (22:21)
│  ├─ Vector (22:27) + Kelola User (22:28)
│  ├─ eos-icons:storage-class (22:34) + Mata Pelajaran (22:29)
│  ├─ fluent:conference-room-24-filled (22:36) + Kelola kelas (22:30)
│  ├─ ant-design:schedule-filled (22:38) + Kelola Jadwal (22:31)
│  ├─ fluent-mdl2:c-r-m-report (22:40) + Laporan (22:32)
│  └─ basil:logout-solid (22:42) + Logout (22:33)
│
├─ [Topbar]
│  ├─ Kamis, 15 Oktober  2026 (55:1280)
│  ├─ akar-icons:bell (55:1291) → Group (55:1292) → Vector (55:1293, 55:1294)
│  ├─ qlementine-icons:user-16 (55:1287, INSTANCE)
│  ├─ Admin\nwellyzahra@gmail.com (55:1282)
│  ├─ weui:arrow-outlined (55:1284) → Vector (55:1285)
│  └─ Rectangle 128 (55:1296) — garis pemisah topbar
│
├─ [Header konten]
│  ├─ icon-park-solid:round (55:1298) — lingkaran #e5f4f1 + glyph #0c6b53
│  │  ├─ Vector (55:1299) — lingkaran 82.5×82.5
│  │  └─ eos-icons:storage-class (55:1367) → Vector (55:1368)
│  └─ Kelola Mata Pelajaran\nKelola data mata pelajaran TQA Darussalam. (55:1302)
│
├─ [Kontrol]
│  ├─ Rectangle 102 (55:1308) + basil:search-outline (55:1370) + Cari Mata Pelajaran... (55:1373)
│  └─ Rectangle 155 (55:1304) + + Tambah Mata Pelajaran (55:1306)
│
└─ [Tabel]
   ├─ Rectangle 132 (55:1377) — panel tabel 963×306
   ├─ Rectangle 148 (55:1375) — header bg 963×77
   ├─ Header: NO (55:1379), Nama \nMata Pelajaran (55:1381), Deskripsi (55:1383),
   │          Status (55:1395), Aksi (55:1397)
   ├─ Divider: 55:1406, 55:1410, 55:1412
   ├─ Badge status bg: 55:1400, 55:1430, 55:1432 + teks Aktif: 55:1402, 55:1434, 55:1436
   ├─ Tombol edit bg: 55:1388, 55:1440 (duplikat baris 1), 55:1438, 55:1442
   │  + ikon edit: 55:1385, 55:1444, 55:1447
   ├─ Tombol hapus bg: 55:1393, 55:1450, 55:1452
   │  + ikon hapus: 55:1390, 55:1454, 55:1457
   └─ Isi baris: nomor 55:1404, 55:1414, 55:1416; nama 55:1418, 55:1420, 55:1422;
      deskripsi 993:246, 993:248, 993:250
```

## 4. Identitas Visual dan Tipografi

### 4.1 Tipografi

Semua teks yang mengembalikan data font memakai **Poppins**, `lineHeight: AUTO`, `letterSpacing: 0%`, `textAutoResize: NONE`, `textTruncation: DISABLED`.

| Penggunaan | Node | Style | Ukuran |
|---|---|---|---|
| Nama sistem sidebar | `22:15` | Poppins SemiBold | 25 |
| Menu sidebar | `22:21`, `22:28`, `22:29`, `22:30`, `22:31`, `22:32`, `22:33` | Poppins SemiBold | 21 |
| Admin sidebar | `22:16` | Poppins SemiBold | tidak dikembalikan |
| Tanggal topbar | `55:1280` | Poppins SemiBold | 24 |
| Admin topbar | `55:1282` | Poppins SemiBold | tidak dikembalikan |
| Judul halaman | `55:1302` | tidak dikembalikan | tidak dikembalikan |
| Tombol tambah | `55:1306` | Poppins SemiBold | 19 |
| Placeholder pencarian | `55:1373` | Poppins Medium | 16 |
| Header tabel | `55:1379`, `55:1381`, `55:1383`, `55:1395`, `55:1397` | Poppins Bold | 19 |
| Nomor, nama, deskripsi | `55:1404`, `55:1414`, `55:1416`, `55:1418`, `55:1420`, `55:1422`, `993:246`, `993:248`, `993:250` | Poppins SemiBold | 16 |
| Status | `55:1402`, `55:1434`, `55:1436` | Poppins SemiBold | 18 |

### 4.2 Palet Warna

| Peran | Warna |
|---|---|
| Background frame | `#f9fafc` |
| Sidebar | `#0c6b53` |
| Highlight menu aktif | `#2dd4c0` |
| Teks sidebar | `#ffffff` |
| Teks utama | `#182433` |
| Ikon/teks sekunder | `#465362` |
| Placeholder pencarian | `#647182` |
| Border search box | `#dce2e7` |
| Garis topbar | fill `#dce2e7`, stroke `#e9edf0` |
| Divider tabel | `#e9edf0` |
| Header tabel | `#f1f7f5` |
| Teks header tabel | `#0c6b53` |
| Lingkaran ikon header | `#e5f4f1` |
| Glyph ikon header & ikon sidebar | `#ffffff` (sidebar), `#0c6b53` (glyph header) |
| Tombol tambah | fill/stroke `#0c6b53`, teks `#ffffff` |
| Status Aktif | bg `#e6f8ec`, teks `#096147` |
| Tombol edit | bg `#fef3c7`, ikon `#fbbc05` |
| Tombol hapus | bg `#fee2e2`, ikon `#a51f23` |
| Shadow panel tabel | `#61b55c80`, opacity 0.5 |
| Stroke tersembunyi | `#f6e9e9` (`visible: false`) pada banyak node |

### 4.3 Radius, Border, Efek

- Sidebar background `22:11`: radius **5 px**, fill dan stroke `#0c6b53`.
- Highlight menu aktif `54:1238`: radius **5 px**, fill/stroke `#2dd4c0`.
- Tombol `+ Tambah Mata Pelajaran` `55:1304`: radius **7 px**, fill/stroke `#0c6b53`.
- Search box `55:1308`: radius **10 px**, fill putih, stroke `#dce2e7` 1 px.
- Panel tabel `55:1377`: radius **10 px**, fill putih, **DROP_SHADOW** radius 4, warna `#61b55c80`, opacity 0.5, offset (0, 4); stroke `#f6e9e9` tersembunyi.
- Header tabel `55:1375`: radius **10 px**, fill/stroke `#f1f7f5`.
- Badge status `55:1400`, `55:1430`, `55:1432`: radius **7 px**, fill/stroke `#e6f8ec`.
- Tombol aksi edit/hapus: radius **5 px**, fill dan stroke sewarna.
- Divider `55:1406`, `55:1410`, `55:1412`: tinggi 2 px, radius **5 px**, fill/stroke `#e9edf0`.
- Garis topbar `55:1296`: tinggi 2 px, radius 0, fill `#dce2e7`, stroke `#e9edf0`.
- Tidak ada stroke terlihat pada panel tabel; stroke `#f6e9e9` berstatus tersembunyi.

## 5. Inventaris Komponen

### 5.1 Sidebar dan Topbar

| Node ID | Nama | Tipe | Ukuran | Warna/Keterangan |
|---|---|---|---|---|
| `22:11` | Rectangle 104 | RECTANGLE | 380×1110 | bg sidebar `#0c6b53`, radius 5, stroke `#0c6b53` |
| `22:17` | lucide:text-align-justify | FRAME | 54×54 | Hamburger; child `22:18` stroke `#ffffff` weight 5 |
| `22:13` | icon-park-solid:round | FRAME | 69×69 | Lingkaran logo; child `22:14` 57.5×57.5 fill/stroke `#ffffff` weight 2 |
| `22:19` | image 6 | RECTANGLE | 98×63 | Fill `IMAGE` (isi tidak terbaca) |
| `22:12` | qlementine-icons:user-16 | INSTANCE | 61×55 | 2 vector `#ffffff` (`I22:12;14:14`, `I22:12;14:15`) |
| `54:1238` | Rectangle 106 | RECTANGLE | 345×71 | Highlight menu aktif `#2dd4c0`, radius 5 |
| `22:22` | boxicons:dashboard-alt-filled | FRAME | 46×46 | 4 vector `#ffffff` |
| `22:27` | Vector | VECTOR | 46×35 | Ikon Kelola User, fill `#ffffff` |
| `22:34` | eos-icons:storage-class | FRAME | 41×41 | Vektor `#ffffff` (ikon Mata Pelajaran) |
| `22:36` | fluent:conference-room-24-filled | FRAME | 36×36 | Vektor `#ffffff` |
| `22:38` | ant-design:schedule-filled | FRAME | 36×36 | Vektor `#ffffff` |
| `22:40` | fluent-mdl2:c-r-m-report | FRAME | 29×29 | Vektor `#ffffff` |
| `22:42` | basil:logout-solid | FRAME | 37×37 | 2 vector `#ffffff` |
| `55:1291` | akar-icons:bell | FRAME | 40×40 | Group `55:1292`; vector `55:1293`, `55:1294` stroke `#465362` weight 2 |
| `55:1287` | qlementine-icons:user-16 | INSTANCE | 49×48 | 2 vector `#0c6b53` (`I55:1287;14:14`, `I55:1287;14:15`) |
| `55:1284` | weui:arrow-outlined | FRAME | 23×46 | Child `55:1285` vector `#465362` |
| `55:1296` | Rectangle 128 | RECTANGLE | 1082×2 | Garis topbar; fill `#dce2e7`, stroke `#e9edf0` |

### 5.2 Header, Tombol Tambah, dan Search

| Node ID | Nama | Tipe | Ukuran | Warna/Keterangan |
|---|---|---|---|---|
| `55:1298` | icon-park-solid:round | FRAME | 99×99 | Lingkaran `#e5f4f1` (`55:1299`, 82.5×82.5) + glyph `eos-icons:storage-class` `55:1367` (52×52) dengan vector `55:1368` 45.5×39.0 fill `#0c6b53` |
| `55:1304` | Rectangle 155 | RECTANGLE | 343×57 | Tombol `+ Tambah Mata Pelajaran`; fill/stroke `#0c6b53`, radius 7 |
| `55:1308` | Rectangle 102 | RECTANGLE | 573×57 | Search box; fill `#ffffff`, stroke `#dce2e7`, radius 10 |
| `55:1370` | basil:search-outline | FRAME | 41×41 | Vector `55:1371` fill `#465362` |
| `55:1368` | Vector | VECTOR | 45.5×39.0 | Glyph ikon header, fill `#0c6b53` |

### 5.3 Panel Tabel

| Node ID | Nama | Tipe | Ukuran | Keterangan |
|---|---|---|---|---|
| `55:1377` | Rectangle 132 | VECTOR | 963×306 | Panel putih radius 10 + drop shadow `#61b55c80`; stroke `#f6e9e9` tersembunyi |
| `55:1375` | Rectangle 148 | RECTANGLE | 963×77 | Header bg `#f1f7f5`, radius 10 |
| `55:1406`, `55:1410`, `55:1412` | Rectangle 135 / 175 / 176 | RECTANGLE | 953×2 | Divider `#e9edf0`, radius 5 |
| `55:1400`, `55:1430`, `55:1432` | Rectangle 173 / 177 / 178 | RECTANGLE | 115×42 | Badge status bg `#e6f8ec`, radius 7 |
| `55:1388`, `55:1438`, `55:1442` | Rectangle 58 / 179 / 181 | RECTANGLE | 55×44 | Tombol edit bg `#fef3c7`, radius 5 |
| `55:1440` | Rectangle 180 | RECTANGLE | 55×44 | **Duplikat** background edit baris 1, `#fef3c7`, radius 5 |
| `55:1393`, `55:1450`, `55:1452` | Rectangle 156 / 182 / 183 | RECTANGLE | 55×44 | Tombol hapus bg `#fee2e2`, radius 5 |
| `55:1385`, `55:1444`, `55:1447` | fe:edit | FRAME | 34×34 | Ikon edit; vector child fill `#fbbc05` |
| `55:1390`, `55:1454`, `55:1457` | fluent:delete-32-filled | FRAME | 33×33 | Ikon hapus; vector child fill `#a51f23` |

## 6. Seluruh Teks

### 6.1 Sidebar, Topbar, Header, dan Kontrol

| Node ID | Teks | Font | Ukuran | Warna |
|---|---|---|---|---|
| `22:15` | TQA Darussalam | Poppins SemiBold | 25 | `#ffffff` |
| `22:16` | `Admin`<br>`wellyzahra@gmail.com` | Poppins SemiBold | tidak dikembalikan | `#ffffff` |
| `22:21` | Dashboard | Poppins SemiBold | 21 | `#ffffff` |
| `22:28` | Kelola User | Poppins SemiBold | 21 | `#ffffff` |
| `22:29` | Mata Pelajaran | Poppins SemiBold | 21 | `#ffffff` |
| `22:30` | Kelola kelas | Poppins SemiBold | 21 | `#ffffff` |
| `22:31` | Kelola Jadwal | Poppins SemiBold | 21 | `#ffffff` |
| `22:32` | Laporan | Poppins SemiBold | 21 | `#ffffff` |
| `22:33` | Logout | Poppins SemiBold | 21 | `#ffffff` |
| `55:1280` | `Kamis, 15 Oktober  2026` (dua spasi) | Poppins SemiBold | 24 | `#182433` |
| `55:1282` | `Admin`<br>`wellyzahra@gmail.com` | Poppins SemiBold | tidak dikembalikan | `#182433` |
| `55:1302` | `Kelola Mata Pelajaran`<br>`Kelola data mata pelajaran TQA Darussalam.` | tidak dikembalikan | tidak dikembalikan | `#182433` |
| `55:1306` | + Tambah Mata Pelajaran | Poppins SemiBold | 19 | `#ffffff` |
| `55:1373` | Cari Mata Pelajaran... | Poppins Medium | 16 | `#647182` |

### 6.2 Header Tabel dan Isi Baris

| Node ID | Teks | Font | Ukuran | Warna |
|---|---|---|---|---|
| `55:1379` | NO | Poppins Bold | 19 | `#0c6b53` |
| `55:1381` | `Nama ` <br>`Mata Pelajaran` (ada spasi setelah “Nama” sebelum newline) | Poppins Bold | 19 | `#0c6b53` |
| `55:1383` | Deskripsi | Poppins Bold | 19 | `#0c6b53` |
| `55:1395` | Status | Poppins Bold | 19 | `#0c6b53` |
| `55:1397` | Aksi | Poppins Bold | 19 | `#0c6b53` |
| `55:1404` | 1 | Poppins SemiBold | 16 | `#182433` |
| `55:1414` | 2 | Poppins SemiBold | 16 | `#182433` |
| `55:1416` | 3 | Poppins SemiBold | 16 | `#182433` |
| `55:1418` | Tahsin | Poppins SemiBold | 16 | `#182433` |
| `55:1420` | Tafsir | Poppins SemiBold | 16 | `#182433` |
| `55:1422` | Tahfiz | Poppins SemiBold | 16 | `#182433` |
| `993:246` | Baca Tulis Al Quran | Poppins SemiBold | 16 | `#182433` |
| `993:248` | Baca Tulis Al Quran | Poppins SemiBold | 16 | `#182433` |
| `993:250` | Baca Tulis Al Quran | Poppins SemiBold | 16 | `#182433` |
| `55:1402` | Aktif | Poppins SemiBold | 18 | `#096147` |
| `55:1434` | Aktif | Poppins SemiBold | 18 | `#096147` |
| `55:1436` | Aktif | Poppins SemiBold | 18 | `#096147` |

## 7. Ukuran dan Posisi Elemen Penting

Koordinat relatif root frame `Desktop - 4`.

### 7.1 Sidebar dan Topbar

| Node | Elemen | Posisi | Ukuran |
|---|---|---|---|
| `22:11` | Background sidebar | (-22, -20) | 380×1110 |
| `22:17` | Hamburger | (20, 26) | 54×54 |
| `22:13` | Ikon bulat logo | (142, 105) | 69×69 |
| `22:19` | Logo gambar | (128, 99) | 98×63 |
| `22:15` | TQA Darussalam | (74, 176) | 246×52 |
| `22:12` | Ikon user sidebar | (24, 246) | 61×55 |
| `22:16` | Admin sidebar | (102, 242) | 218×79 |
| `22:22` | Ikon Dashboard | (34, 339) | 46×46 |
| `22:21` | Teks Dashboard | (108, 346) | 246×52 |
| `54:1238` | Highlight menu aktif | (-9, 472) | 345×71 |
| `22:27` | Ikon Kelola User | (37, 417) | 46×35 |
| `22:28` | Teks Kelola User | (110, 422) | 246×52 |
| `22:34` | Ikon Mata Pelajaran | (39, 483) | 41×41 |
| `22:29` | Teks Mata Pelajaran | (108, 491) | 246×52 |
| `22:36` | Ikon Kelola kelas | (42, 558) | 36×36 |
| `22:30` | Teks Kelola kelas | (108, 562) | 246×52 |
| `22:38` | Ikon Kelola Jadwal | (43, 635) | 36×36 |
| `22:31` | Teks Kelola Jadwal | (108, 638) | 246×52 |
| `22:40` | Ikon Laporan | (51, 706) | 29×29 |
| `22:32` | Teks Laporan | (108, 704) | 246×52 |
| `22:42` | Ikon Logout | (43, 771) | 37×37 |
| `22:33` | Teks Logout | (110, 773) | 246×52 |
| `55:1280` | Tanggal | (393, 47) | 297×38 |
| `55:1291` | Lonceng | (1010, 38) | 40×40 |
| `55:1287` | Avatar topbar | (1084, 33) | 49×48 |
| `55:1282` | Admin topbar | (1152, 26) | 218×79 |
| `55:1284` | Panah profil | (1425, 48) | 23×46 |
| `55:1296` | Garis topbar | (358, 115) | 1082×2 |

### 7.2 Header, Tombol Tambah, dan Search

| Node | Elemen | Posisi | Ukuran |
|---|---|---|---|
| `55:1298` | Ikon header | (393, 130) | 99×99 |
| `55:1299` | Lingkaran ikon header (relatif `55:1298`) | (8.25, 8.25) | 82.5×82.5 |
| `55:1367` | Glyph frame (relatif `55:1298`) | (24, 24) | 52×52 |
| `55:1368` | Vector glyph (relatif `55:1367`) | (4.333, 8.667) | 45.5×39.005 |
| `55:1302` | Judul halaman | (493, 137) | 487×64 |
| `55:1304` | Tombol + Tambah | (1027, 259) | 343×57 |
| `55:1306` | Teks + Tambah | (1075, 274) | 265×52 |
| `55:1308` | Search box | (422, 259) | 573×57 |
| `55:1370` | Ikon search | (428, 268) | 41×41 |
| `55:1373` | Placeholder search | (487, 277) | 181×23 |

### 7.3 Panel Tabel

| Node | Elemen | Posisi | Ukuran |
|---|---|---|---|
| `55:1377` | Panel tabel | (417, 365) | 963×306 |
| `55:1375` | Header bg | (417, 365) | 963×77 |
| `55:1379` | Header NO | (449, 390) | 120×52 |
| `55:1381` | Header Nama Mata Pelajaran | (501, 372) | 218×52 |
| `55:1383` | Header Deskripsi | (797, 390) | 120×52 |
| `55:1395` | Header Status | (1088, 390) | 120×52 |
| `55:1397` | Header Aksi | (1270, 390) | 120×52 |
| `55:1406` | Divider 1 | (422, 506) | 953×2 |
| `55:1410` | Divider 2 | (422, 572) | 953×2 |
| `55:1412` | Divider 3 | (422, 638) | 953×2 |

### 7.4 Baris Data

| Baris | No | Nama | Deskripsi | Badge Status | Edit bg/icon | Delete bg/icon |
|---|---|---|---|---|---|---|
| 1 | `55:1404` (458,466) 24×34 | `55:1418` (574,465) 73×34 | `993:246` (770,462) 189×34 | bg `55:1400` (1065,453) 115×42; teks `55:1402` (1096,459) 53×29 | bg `55:1388` **dan** `55:1440` (1232,452) 55×44; ikon `55:1385` (1243,457) 34×34 | bg `55:1393` (1293,452) 55×44; ikon `55:1390` (1304,458) 33×33 |
| 2 | `55:1414` (458,530) 24×34 | `55:1420` (574,530) 73×34 | `993:248` (770,530) 189×34 | bg `55:1430` (1065,519) 115×42; teks `55:1434` (1096,525) 53×29 | bg `55:1438` (1232,519) 55×44; ikon `55:1444` (1243,523) 34×34 | bg `55:1450` (1293,519) 55×44; ikon `55:1454` (1304,525) 33×33 |
| 3 | `55:1416` (458,592) 24×34 | `55:1422` (574,591) 73×34 | `993:250` (770,592) 189×34 | bg `55:1432` (1065,586) 115×42; teks `55:1436` (1100,593) 53×29 | bg `55:1442` (1232,585) 55×44; ikon `55:1447` (1243,589) 34×34 | bg `55:1452` (1293,585) 55×44; ikon `55:1457` (1304,590) 33×33 |

## 8. Hubungan Antarkomponen

- **Sidebar aktif = Mata Pelajaran**: highlight `Rectangle 106` (`54:1238`, y=472–543) berada di area menu **Mata Pelajaran** (`22:29`, y=491–543) dan ikonnya `22:34` (y=483–524). Ini konsisten dengan judul halaman “Kelola Mata Pelajaran”.
- **Topbar** dipisahkan garis `55:1296` di y=115; tanggal (`55:1280`) sejajar x=393 dengan ikon header (`55:1298`).
- **Header konten** memakai ikon bulat `55:1298` dengan glyph `eos-icons:storage-class` (`55:1367`/`55:1368`) berwarna `#0c6b53` di atas lingkaran `#e5f4f1`, lalu judul `55:1302` di x=493.
- **Toolbar**: search box `55:1308` (x=422–995) dan tombol tambah `55:1304` (x=1027–1370), tinggi sama 57 px di y=259, jarak horizontal 32 px.
- **Panel tabel**: `55:1377` di x=417–1380, y=365–671; header bg `55:1375` menempati y=365–442. Divider berada di y=506, 572, 638 dengan lebar 953 px (x=422–1375).
- **Baris tabel** seluruhnya tersusun dari sibling manual langsung di root: nomor, nama, deskripsi, badge bg+teks, edit bg+ikon, hapus bg+ikon.
- **Badge status** seluruh baris memakai komponen identik `#e6f8ec` dengan teks `Aktif` `#096147`.
- **Tombol aksi** berpasangan: edit bg di x=1232–1287, hapus bg di x=1293–1348 (jarak 6 px). Latar tombol konsisten x=1232/1293 di ketiga baris.
- **Tidak ada pagination** atau kontrol halaman lain; setelah divider terakhir (`55:1412`, y=638) masih ada ruang kosong di dalam panel hingga y=671.
- **Tidak ada tab atau dropdown**; navigasi kategori dilakukan melalui sidebar.

## 9. Temuan Masalah dan Ketidakkonsistenan

1. **Background tombol edit baris 1 duplikat**: `55:1388` (`Rectangle 58`) dan `55:1440` (`Rectangle 180`) sama-sama berada di (1232, 452), 55×44, fill/stroke `#fef3c7`, radius 5. Kedua node `visible: true` dan menumpuk persis. Kemungkinan layer duplikat/tertinggal.
2. **Header “Nama Mata Pelajaran” dipaksa dua baris dengan spasi ekstra**: `55:1381` berisi `"Nama \nMata Pelajaran"` (ada spasi setelah “Nama” sebelum newline). Text box hanya 218×52 untuk 2 baris Poppins Bold 19 px, sehingga perlu verifikasi visual apakah teks meluap/terpotong.
3. **Posisi vertikal header tidak seragam**: `55:1381` berada di y=372 (dua baris), sedangkan header lain di y=390. Header bg berakhir di y=442; text box header lain berakhir tepat di y=442, sedangkan `55:1381` berakhir di y=424.
4. **Alignment kolom header vs isi tabel tidak konsisten** (berdasarkan posisi text box; alignment horizontal tidak dikembalikan tool):
   - NO: header x=449 vs nomor x=458 (selisih 9 px).
   - Nama Mata Pelajaran: header x=501 vs nama x=574 (selisih 73 px).
   - Deskripsi: header x=797 vs isi x=770 (isi 27 px lebih kiri).
   - Status: header x=1088 vs badge bg x=1065 dan teks status x=1096–1100.
   - Aksi: header x=1270 (selebar 120) vs rentang tombol aksi x=1232–1348.
5. **Potensi overflow (belum terverifikasi secara visual): text box header “Aksi” melewati batas panel** — `55:1397` berada di x=1270–1390, 10 px melewati tepi kanan panel/header bg (`x=1380`) dan 15 px melewati tepi kanan divider (`x=1375`). Perlu verifikasi visual apakah glyph benar-benar keluar dari panel.
6. **Posisi vertikal isi baris bergeser antar baris**:
   - Baris 1: nomor y=466, nama y=465, deskripsi y=462, badge bg y=453, tombol y=452.
   - Baris 2: nomor/nama/deskripsi y=530, badge bg y=519, tombol y=519.
   - Baris 3: nomor/deskripsi y=592, nama y=591, badge bg y=586, tombol y=585.
   - Jarak divider 66 px (y=506→572→638), tetapi offset vertikal elemen di dalam baris tidak seragam (mis. nomor bergeser 24→22→18 px dari batas atas baris).
7. **Teks status baris 3 bergeser**: `55:1436` di x=1100 (baris 1–2 x=1096) dan y=593 (baris 1–2 y=459/525 terhadap bg masing-masing +6 px; baris 3 +7 px).
8. **Ketidakkonsistenan kecil posisi ikon aksi**: semua bg edit/hapus konsisten di x=1232/1293, tetapi offset ikon edit terhadap bg 5 px (baris 1), 4 px (baris 2–3); ikon hapus 6 px (baris 1–2), 5 px (baris 3). Jarak vertikal bg baris 1→2 = 67 px, baris 2→3 = 66 px.
9. **Seluruh struktur datar tanpa group/container**: 73 child langsung di root, tidak ada `GROUP`; baris tabel tidak dibungkus grup/komponen reusable. Semua penyusunan manual sehingga rawan drift seperti pada posisi teks dan tombol di atas.
10. **Perbedaan struktur: panel tabel bertipe `VECTOR`** — `55:1377` bernama `Rectangle 132` tetapi bertipe `VECTOR`, berbeda dari komponen panel lain yang bertipe `RECTANGLE`. Ini dicatat sebagai perbedaan struktur layer, bukan otomatis sebagai bug.
11. **Inset elemen terhadap panel tidak seragam**: panel tabel di x=417–1380; search box dan divider dimulai di x=422 (+5 px dari kiri panel), divider berakhir di x=1375 (-5 px dari kanan panel), tombol tambah berakhir di x=1370 (10 px lebih kiri dari kanan panel). Search box dan tombol tambah y=259–316, panel mulai y=365 (jarak 49 px).
12. **Ruang kosong bawah panel**: panel berakhir di y=671, divider terakhir berakhir di y=640; tersisa 31 px area kosong tanpa elemen/pagination.
13. **Potensi clipping panah topbar (belum terverifikasi visual)**: `55:1284` di x=1425 dengan lebar 23 → sisi kanan x=1448, 8 px melewati lebar frame 1440 (`clipsContent: true`). Vector internal `55:1285` juga memiliki koordinat lokal yang melampaui frame induknya (x=18.373+13.673=32.046 > 23; y=35.439+24.859=60.298 > 46). Perlu verifikasi visual apakah ikon terpotong.
14. **Posisi vertikal topbar tidak seragam**: tanggal y=47 (h=38), lonceng y=38 (h=40), avatar y=33 (h=48), admin y=26 (h=79), panah y=48 (h=46).
15. **Ikon sidebar tidak seragam ukuran/posisinya**: 46×46, 46×35, 41×41, 36×36, 36×36, 29×29, 37×37 dengan x 34–51; jarak vertikal text box menu 66–76 px. Highlight `54:1238` y=472–543 beririsan 2 px dengan text box “Kelola User” `22:28` (y=422–474) dan berakhir tepat di batas bawah text box “Mata Pelajaran” `22:29` (y=491–543).
16. **Area logo bertumpuk**: ikon bulat `22:13` (x=142–211, y=105–174) dan `image 6` `22:19` (x=128–226, y=99–162) saling menimpa area. Perlu konfirmasi apakah komposisi logo memang disengaja.
17. **Kontras tombol edit berpotensi rendah**: ikon `#fbbc05` di atas background `#fef3c7`, rasio indikatif ±1.5:1 (di bawah WCAG AA 4.5:1 untuk ikon/teks normal). Perlu verifikasi visual/kontras.
18. **Ketidakkonsistenan copy/data**:
    - `55:1280`: dua spasi sebelum “2026” (`Kamis, 15 Oktober  2026`).
    - `22:30`: “Kelola kelas” memakai huruf k kecil, sedangkan “Kelola User” dan “Kelola Jadwal” kapital.
    - Semua baris memakai deskripsi sama **“Baca Tulis Al Quran”** meskipun nama mata pelajaran berbeda (Tahsin, Tafsir, Tahfiz) — kemungkinan data dummy.
    - Semua baris berstatus **Aktif**; tidak ada contoh status Nonaktif.
    - Ejaan **“Tahfiz”** dan penulisan **“Al Quran”** perlu konfirmasi konsistensi copy final.
    - Placeholder `55:1373` diakhiri ellipsis “...”.

## 10. Informasi yang Belum Dapat Diverifikasi

- **Font family & size `55:1302`** (judul halaman) tidak dikembalikan tool; hanya lineHeight/letterSpacing yang tersedia.
- **Font size `22:16` dan `55:1282`** (teks Admin sidebar/topbar) tidak dikembalikan tool; font family/style Poppins SemiBold tersedia.
- **Isi gambar `image 6` (`22:19`)** tidak dapat dibaca dari metadata (hanya fill `IMAGE`).
- **Properti alignment teks** (horizontal/vertical) tidak dikembalikan tool; perbandingan alignment kolom pada temuan 4–5 perlu pengecekan visual/render.
- **Tampilan render visual** belum diperiksa melalui export/screenshot; hal berikut perlu dicek: overflow teks `55:1381` (2 baris dalam 52 px), luapan text box `55:1397`, clipping panah `55:1284`, tampilan highlight vs teks sidebar, komposisi logo `22:13`/`22:19`, kontras tombol edit, dan alignment glyph sebenarnya.
- **Interaksi/prototype** (search, tombol tambah, edit, hapus, menu sidebar/topbar) tidak terlihat pada data layer yang diperiksa.
- **Binding variabel/style, komentar, anotasi Figma, dan pengaturan constraint/auto-layout** belum diperiksa.
- **Status data** (dummy vs final), maksud duplikat `55:1440`, kebutuhan pagination, serta kepastian penulisan “Tahfiz”/“Al Quran” belum dapat dipastikan.
- `text_scan` sempat gagal dengan `POST_MESSAGE_FAILED: Cannot unwrap symbol`; tipografi kemudian dibaca per node dengan `get_batch` sehingga seluruh 31 node teks tetap tercakup.

## 11. Status Audit

- Audit Desktop - 4 (`22:10`) selesai dilakukan secara **read-only** melalui FigCraft channel `design-1`.
- Pembacaan menyeluruh telah dilakukan terhadap root `Desktop - 4` (`22:10`) dan seluruh **73 child langsung** (31 teks, 20 rectangle, 18 frame, 2 instance, 2 vector), termasuk child internal frame ikon utama.
- Ping koneksi FigCraft berhasil.
- Tidak ada perubahan pada desain Figma maupun source code proyek.
- Audit selesai 4 dari 32 frame. Frame berikutnya: **Desktop - 5** (`51:78`).
