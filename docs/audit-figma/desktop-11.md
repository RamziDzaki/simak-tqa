# Audit Desain Figma — Halaman Jadwal Kelas Mutawassit A (`Desktop - 11`)

> Audit dilakukan **read-only** menggunakan FigCraft pada channel **`design-1`**.
> File: **TQA Darussalam (Copy)** · Page: **Page 1** · Frame: **Desktop - 11** (`71:1606`) · Tanggal audit: 2026-12-20.
> Tidak ada perubahan pada desain Figma, source code aplikasi, database, maupun Git.
> Pembacaan dilakukan menggunakan `nodes(method: "get")` per node, `ping`, `get_mode`, dan `get_document_info`; laporan disusun dari metadata FigCraft. Screenshot/render visual belum diperiksa.
> Pemetaan bagian laporan: **A** = §1–2, **B** = §3, **C** = §4, **D** = §5, **E** = §6, **F** = §7, **G** = §8, **H** = §9, **I** = §10.

## 1. Identitas Frame dan Status Koneksi FigCraft (A)

| Pemeriksaan | Hasil |
|---|---|
| Channel | `design-1` |
| `ping` | `connected: true`; latensi tercatat 68 ms lalu 10 ms; server/plugin `0.1.0` |
| `get_mode` | Percobaan pertama sempat gagal (`Another MCP instance took over this connection`), percobaan ulang berhasil: `connected: true`, latensi ±8 ms, `pageContext.childCount: 43` |
| Dokumen | `TQA Darussalam (Copy)` |
| Page aktif | `Page 1` (ID `0:1`, 43 child pada page) |
| Page lain terdeteksi | `Wireframe Hitam-Putih` (`900:122`, 3 child) — tidak diaudit |
| Node root | `71:1606`, nama `Desktop - 11`, tipe `FRAME` |
| Posisi root di page | x = `8180`, y = `1282` |
| Ukuran root | `1440 × 1024 px` |
| Fill root | `#f9fafc`, visible, opacity 1 |
| Corner radius root | `0` |
| `clipsContent` root | `true` |
| `strokeWeight` root | `1`, tetapi tidak ada `strokes` yang dikembalikan |
| Effects root | Tidak ada |
| `visible: false` | **0 node** — seluruh 145 node `visible: true` |
| Hidden fill | **20 node**: 18 `FRAME` + 2 `INSTANCE`, fill `#ffffff` dengan `visible: false` pada fill (bukan node tersembunyi) |
| Jumlah child langsung | **68 node** |
| Total node unik | **145 node** = 1 root + 68 child langsung + 76 node internal |
| Kedalaman maksimum | Level 3 di bawah root |
| Distribusi kedalaman | depth 0 = 1; depth 1 = 68; depth 2 = 60; depth 3 = 16 |
| Node gagal diperoleh | **0 node unik** — seluruh 145 node berhasil dibaca |

Distribusi tipe seluruh 145 node:

| Tipe | Total | Root | Langsung | Internal |
|---|---:|---:|---:|---:|
| `FRAME` | 22 | 1 | 18 | 3 |
| `RECTANGLE` | 30 | 0 | 17 | 13 |
| `INSTANCE` | 2 | 0 | 2 | 0 |
| `VECTOR` | 42 | 0 | 3 | 39 |
| `TEXT` | 44 | 0 | 27 | 17 |
| `GROUP` | 5 | 0 | 1 | 4 |
| **Total** | **145** | **1** | **68** | **76** |

---

## 2. Fungsi dan Isi Halaman (A)

Berdasarkan isi yang benar-benar ditemukan, `Desktop - 11` adalah halaman admin **Jadwal Kelas Mutawassit A** untuk pengelolaan jadwal kelas di TQA Darussalam.

- **Judul halaman**: `Jadwal Kelas Mutawassit A` dengan subjudul `Kelola data Jadwal TQA Darussalam` (`73:1823`).
- **Peran pengguna**: admin — akun `Admin\nwellyzahra@gmail.com` muncul di sidebar (`71:1612`) dan topbar (`71:1642`).
- **Sidebar**: logo/`image 6`, brand `TQA Darussalam`, akun admin, hamburger, menu Dashboard, Kelola User, Mata Pelajaran, **Kelola kelas**, **Kelola Jadwal** (highlight aktif `77:2056` `#2dd4c0`), Laporan, Logout.
- **Topbar**: tanggal `Kamis, 15 Oktober  2026` (dua spasi), lonceng, ikon user, akun admin, panah profil, garis pemisah.
- **Konten utama**:
  - Ikon halaman bulat `71:1651` diikuti judul dan subjudul.
  - Tab `Pengaturan Jadwal` (aktif, `74:1910` hijau `#0c6b53`) dan `Daftar Pertemuan (16)` (nonaktif, `74:1916`).
  - Kartu ringkasan kelas `74:1920`: judul `\nMUTAWASSIT A\nR1 (Dalam Masjid)`, `Kapasitas ` = `23`, `Jumlah Santri` = `20`, ikon ruang dan ikon user.
  - Kartu **Periode Pembelajaran** `73:1827`: label `*Tanggal Mulai`, `Tanggal Selesai`, `Jam Mulai`, `Jam Selesai`, `Jumlah Pertemuan`; lima kotak input; nilai `16` pada field Jumlah Pertemuan; catatan `*Sistem akan membuat \npertemuan otomatis.`; tombol `Simpan` (`630:129`) dan `Generate Jadwal` (`76:1972`).
  - Kartu jadwal di dalam `77:2058` (`Frame 1`): judul `Jadwal Pembelajaran`, tombol `+ Tambah Jadwal`, header tabel `Hari`, `Waktu`, `Mata Pelajaran`, `Guru Pengajar`, `Aksi`, dan dua baris data.
- **Data tabel yang terlihat**:

| Hari | Waktu | Mata Pelajaran | Guru Pengajar | Aksi |
|---|---|---|---|---|
| `SENIN` | `14.00 - 16.00` | `Tahsin` | `Ustzh. Welly` | edit, hapus |
| `SENIN` | `14.00 - 16.00` | `Tahsin` | `Ustzh. Welly` | edit, hapus |

Catatan fungsi:

- Tidak ditemukan pagination, footer, modal, empty state, dropdown terbuka, search, atau filter pada frame ini.
- Tab menyebut `Daftar Pertemuan (16)` dan field `Jumlah Pertemuan` bernilai `16`, tetapi frame hanya menampilkan dua baris data identik. Status apakah ini data contoh/dummy perlu konfirmasi konten (lihat §9.2).
- Hubungan ke halaman lain hanya dapat dibuktikan dari label navigasi sidebar; tidak ada bukti interaksi/prototype yang dikembalikan metadata.

---

## 3. Struktur Layout dan Hierarki Node (B)

### 3.1 Fakta struktur

- Root `71:1606` memiliki **68 child langsung** yang mayoritas datar tanpa wrapper per section.
- **`77:2058` Frame 1** (`(379,680)`, `1045×327`, tanpa fill, `clipsContent:false`) membungkus kartu tabel dan isinya: **30 child langsung + 2 frame aksi turunan yang masing-masing berisi 1 vector = 32 node turunan**.
- **`139:1288` Group 14** (`(416,265)`, `528×57`) membungkus bar tab: 2 background + 2 teks = **4 child**.
- Kartu ringkasan `74:1920` dan kartu periode `73:1827` bertipe `RECTANGLE`, **bukan container**; seluruh label, input, tombol, ikon, dan teks di area keduanya tetap child langsung root.
- Tombol `Simpan` (`630:129`) dan `Generate Jadwal` (`76:1972`) juga `RECTANGLE`; teks label dan frame ikonnya adalah child langsung root.
- Rantai container internal:
  - `71:1651` FRAME (ikon heading) → `73:1825` FRAME → `73:1826` VECTOR.
  - `71:1608` INSTANCE → 2 VECTOR; `71:1645` INSTANCE → 2 VECTOR.
  - `71:1613`, `71:1618`, `71:1630`, `71:1632`, `71:1634`, `71:1636`, `71:1638` masing-masing FRAME → vector turunan.
  - `71:1643` FRAME → 1 VECTOR; `71:1646` FRAME → `71:1647` GROUP → 2 VECTOR.
  - `74:1930` FRAME → `74:1931` VECTOR; `73:1833` FRAME → `73:1834` VECTOR.
  - `76:1947`/`76:1961` FRAME → GROUP (`76:1948`/`76:1962`) → 4 VECTOR.
  - `630:131` FRAME → `630:132` GROUP → 3 VECTOR; `76:1980` FRAME → 3 VECTOR.
  - `77:2026`/`77:2049` FRAME di dalam `Frame 1` → 1 VECTOR (`77:2027`/`77:2050`).
- **`71:1609`** adalah `FRAME` kosong `69×69` di `(24,111)` tanpa child.
- Hidden fill 20 node (`#ffffff`, `visible:false` pada fill): 18 `FRAME` (`71:1609`, `71:1613`, `71:1618`, `71:1630`, `71:1632`, `71:1634`, `71:1636`, `71:1638`, `71:1643`, `71:1646`, `73:1825`, `73:1833`, `76:1947`, `76:1961`, `76:1980`, `77:2026`, `77:2049`, `630:131`) + 2 `INSTANCE` (`71:1608`, `71:1645`).
- **Tidak ada** `layoutMode`, `itemSpacing`, padding Auto Layout, `constraints`, `reactions`, `boundVariables`, atau referensi style yang dikembalikan untuk node mana pun.
- Elemen keluar batas root `1440×1024`:
  - Sidebar `71:1607` di `(-22,-20)` ukuran `380×1110`: keluar kiri 22 px, atas 20 px, bawah 66 px.
  - Highlight menu `77:2056` di `(-9,614)` ukuran `345×71`: keluar kiri 9 px.
  - Frame panah topbar `71:1643` di `(1425,48)` ukuran `23×46`: keluar kanan root 8 px.
  - Dua divider tabel `76:2002` dan `77:2029` berakhir di `x=2393`: keluar kanan `Frame 1` 969 px, root 953 px, kartu tabel 979 px.

### 3.2 Pengelompokan konseptual child langsung

| Kelompok | Jumlah child langsung |
|---|---:|
| Sidebar (latar, logo/image/vector, brand, akun, hamburger, highlight, menu, ikon menu, frame kosong) | 23 |
| Topbar (tanggal, akun, panah, user, lonceng, garis) | 6 |
| Heading (ikon bulat + teks judul) | 2 |
| Tab `139:1288` | 1 |
| Area kartu ringkasan `74:1920` (kartu, ikon box/frame/vector, judul, metrik, label, garis hitam) | 12 |
| Area kartu periode `73:1827` (kartu, judul, label, field, nilai, ikon, catatan, tombol, frame ikon) | 23 |
| `Frame 1` `77:2058` | 1 |
| **Total** | **68** |

Rincian 68 child langsung tersebut seluruhnya diinventarisasi pada §4.1.

### 3.3 Pohon hierarki ringkas

```text
Desktop - 11 (71:1606, FRAME 1440×1024, 68 child langsung)
├─ Sidebar (23 child): 71:1607, 71:1608 (2 vector), 71:1609 (FRAME kosong),
│  71:1610, 71:1611, 71:1612, 71:1613 (1 vector), 71:1615, 77:2056,
│  71:1617, 71:1618 (4 vector), 71:1623, 71:1624–71:1629,
│  71:1630/1632/1634/1636/1638 (ikon menu + vector turunan)
├─ Topbar (6 child): 71:1641, 71:1642, 71:1643 (1 vector),
│  71:1645 (2 vector), 71:1646 (GROUP → 2 vector), 71:1650
├─ Heading (2 child): 71:1651 (FRAME → 73:1825 → 73:1826), 73:1823
├─ 139:1288 GROUP Group 14 (4 child: 74:1910, 74:1916, 74:1912, 74:1918)
├─ Area kartu ringkasan: 74:1920, 74:1926, 74:1928, 74:1930 (1 vector),
│  74:1933, 74:1935, 73:1829, 73:1838, 73:1836, 73:1840, 73:1831, 73:1833 (1 vector)
├─ Area kartu periode: 73:1827, 74:1937, 74:1943, 76:1957, 435:132, 435:134,
│  76:1974, 76:1976, 74:1939, 76:1955, 435:128, 435:130, 76:1970, 76:1978,
│  76:1947/76:1961 (masing-masing GROUP → 4 vector), 76:1968, 76:1972,
│  630:129, 71:1656, 142:1660, 76:1980 (3 vector), 630:131 (GROUP → 3 vector)
└─ 77:2058 FRAME Frame 1 (30 child langsung + 2 FRAME aksi → 2 vector = 32 node turunan)
```

---

## 4. Inventaris Seluruh Komponen (145 Node) (C)

**Konvensi koordinat**: posisi child langsung root dan child `GROUP` langsung root (`139:1288`) ditulis dalam koordinat root sesuai respons metadata; posisi child di dalam `FRAME`/`INSTANCE`/`GROUP` internal ditulis lokal terhadap parent. Root `71:1606` sudah diinventarisasi di §1.

### 4.1 Child Langsung Root (68 node)

| No | Node ID | Nama | Tipe | Posisi | Ukuran | Properti / Style |
|---:|---|---|---|---|---|---|
| 1 | `71:1607` | Rectangle 104 | RECTANGLE | (-22,-20) | 380×1110 | fill `#0c6b53`, r5 |
| 2 | `71:1608` | qlementine-icons:user-16 | INSTANCE | (27,250) | 61×55 | hidden fill `#ffffff`; clip false; 2 vector |
| 3 | `71:1609` | icon-park-solid:round | FRAME | (24,111) | 69×69 | hidden fill `#ffffff`; clip true; **0 child** |
| 4 | `71:1610` | Vector | VECTOR | (132,117) | 57.5×57.5 | fill + stroke `#ffffff`, sw2 |
| 5 | `71:1611` | TQA Darussalam | TEXT | (79,189) | 246×52 | Poppins SemiBold 25 `#ffffff` |
| 6 | `71:1612` | Admin wellyzahra@gmail.com | TEXT | (106,250) | 218×79 | Poppins SemiBold, fontSize tidak dikembalikan, `#ffffff`; teks `Admin\nwellyzahra@gmail.com` |
| 7 | `71:1613` | lucide:text-align-justify | FRAME | (20,26) | 54×54 | hidden fill `#ffffff`; clip true; 1 vector |
| 8 | `71:1615` | image 6 | RECTANGLE | (112,107) | 98×63 | fill `IMAGE` (isi tidak terbaca) |
| 9 | `77:2056` | Rectangle 202 | RECTANGLE | (-9,614) | 345×71 | fill `#2dd4c0`, r5 — highlight aktif |
| 10 | `71:1617` | Dashboard | TEXT | (108,346) | 246×52 | Poppins SemiBold 21 `#ffffff` |
| 11 | `71:1618` | boxicons:dashboard-alt-filled | FRAME | (34,339) | 46×46 | hidden fill `#ffffff`; clip true; 4 vector |
| 12 | `71:1623` | Vector | VECTOR | (37,417) | 46×35 | fill `#ffffff`, `strokeWeight 0.03125`, tanpa stroke; bebas tanpa frame |
| 13 | `71:1624` | Kelola User | TEXT | (110,422) | 246×52 | Poppins SemiBold 21 `#ffffff` |
| 14 | `71:1625` | Mata Pelajaran | TEXT | (112,491) | 246×52 | Poppins SemiBold 21 `#ffffff` |
| 15 | `71:1626` | Kelola kelas | TEXT | (108,562) | 246×52 | Poppins SemiBold 21 `#ffffff` |
| 16 | `71:1627` | Kelola Jadwal | TEXT | (108,638) | 246×52 | Poppins SemiBold 21 `#ffffff`; menu dekat highlight aktif |
| 17 | `71:1628` | Laporan | TEXT | (108,704) | 246×52 | Poppins SemiBold 21 `#ffffff` |
| 18 | `71:1629` | Logout | TEXT | (110,773) | 246×52 | Poppins SemiBold 21 `#ffffff` |
| 19 | `71:1630` | eos-icons:storage-class | FRAME | (39,483) | 41×41 | hidden fill `#ffffff`; clip true; 1 vector |
| 20 | `71:1632` | fluent:conference-room-24-filled | FRAME | (42,558) | 36×36 | hidden fill `#ffffff`; clip true; 1 vector |
| 21 | `71:1634` | ant-design:schedule-filled | FRAME | (43,635) | 36×36 | hidden fill `#ffffff`; clip true; 1 vector |
| 22 | `71:1636` | fluent-mdl2:c-r-m-report | FRAME | (51,706) | 29×29 | hidden fill `#ffffff`; clip true; 1 vector |
| 23 | `71:1638` | basil:logout-solid | FRAME | (43,771) | 37×37 | hidden fill `#ffffff`; clip true; 2 vector |
| 24 | `71:1641` | Kamis, 15 Oktober  2026 | TEXT | (393,47) | 297×38 | Poppins SemiBold 24 `#182433`; dua spasi setelah `Oktober` |
| 25 | `71:1642` | Admin wellyzahra@gmail.com | TEXT | (1152,26) | 218×79 | Poppins SemiBold, fontSize tidak dikembalikan, `#182433`; teks `Admin\nwellyzahra@gmail.com` |
| 26 | `71:1643` | weui:arrow-outlined | FRAME | (1425,48) | 23×46 | hidden fill `#ffffff`; clip true; 1 vector; keluar kanan root 8 px |
| 27 | `71:1645` | qlementine-icons:user-16 | INSTANCE | (1084,33) | 49×48 | hidden fill `#ffffff`; clip false; 2 vector |
| 28 | `71:1646` | akar-icons:bell | FRAME | (1010,38) | 40×40 | hidden fill `#ffffff`; clip true; 1 GROUP (`71:1647`) → 2 vector |
| 29 | `71:1650` | Rectangle 128 | RECTANGLE | (358,115) | 1082×2 | fill `#dce2e7`, r0 |
| 30 | `71:1651` | icon-park-solid:round | FRAME | (403,130) | 99×99 | fill `#e5f4f1`, r60, clip true; child `73:1825` → `73:1826` |
| 31 | `73:1823` | Jadwal Kelas Mutawassit A Kelola data Jadwal TQA Darussalam | TEXT | (524,144) | 557×71 | fill `#182433`; fontName Poppins SemiBold; fontSize tidak dikembalikan; `textAutoResize:HEIGHT`; teks `Jadwal Kelas Mutawassit A\nKelola data Jadwal TQA Darussalam` |
| 32 | `73:1827` | Rectangle 181 | RECTANGLE | (416,471) | 998×190 | fill `#ffffff`, stroke `#dce2e7` sw1, r10, DROP_SHADOW `#61b55c80` r4 offset (0,4) opacity 0.5 |
| 33 | `74:1920` | Rectangle 184 | RECTANGLE | (416,335) | 998×117 | fill `#ffffff`, stroke `#dce2e7` sw1, r10, DROP_SHADOW sama |
| 34 | `73:1829` | Kapasitas  | TEXT | (1094,365) | 80×16 | Poppins SemiBold 14 `#182433`; trailing space |
| 35 | `73:1838` | Jumlah Santri | TEXT | (1287,364) | 104×16 | Poppins SemiBold 14 `#182433` |
| 36 | `73:1836` | 23 | TEXT | (1118,388) | 31×26 | Poppins ExtraBold 20 `#182433` |
| 37 | `73:1840` | 20 | TEXT | (1323,388) | 68×20 | Poppins ExtraBold 20 `#182433` |
| 38 | `73:1831` | Vector | VECTOR | (1039,386) | 30×23 | fill `#000000`, `strokeWeight 0.03125`, tanpa stroke |
| 39 | `73:1833` | boxicons:user-filled | FRAME | (1234,379) | 29×29 | hidden fill `#ffffff`; clip true; 1 vector |
| 40 | `139:1288` | Group 14 | GROUP | (416,265) | 528×57 | 4 child; bar tab |
| 41 | `74:1937` | Periode Pembelajaran | TEXT | (440,485) | 204×29 | Poppins SemiBold 18 `#182433` |
| 42 | `74:1943` | *Tanggal Mulai | TEXT | (440,535) | 204×29 | Poppins SemiBold 13 `#182433` |
| 43 | `76:1957` | Tanggal Selesai | TEXT | (576,535) | 204×29 | Poppins SemiBold 13 `#182433` |
| 44 | `435:132` | Jam Mulai | TEXT | (701,534) | 204×29 | Poppins SemiBold 13 `#182433` |
| 45 | `435:134` | Jam Selesai | TEXT | (822,535) | 204×29 | Poppins SemiBold 13 `#182433` |
| 46 | `76:1974` | Jumlah Pertemuan | TEXT | (952,535) | 204×29 | Poppins SemiBold 13 `#182433` |
| 47 | `76:1976` | *Sistem akan membuat pertemuan otomatis. | TEXT | (952,615) | 204×29 | Poppins SemiBold 11 `#182433`; teks `*Sistem akan membuat \npertemuan otomatis.`; spasi sebelum newline |
| 48 | `74:1926` | Rectangle 185 | RECTANGLE | (449,358) | 78×71 | fill `#e5f4f1`, r20 |
| 49 | `74:1928` | MUTAWASSIT A R1 (Dalam Masjid) | TEXT | (547,336) | 189×85 | fill `#182433`; fontName & fontSize tidak dikembalikan; `lineHeight:PIXELS 28`; `textAutoResize:HEIGHT`; teks `\nMUTAWASSIT A\nR1 (Dalam Masjid)` |
| 50 | `74:1930` | fluent:conference-room-16-filled | FRAME | (460,366) | 55×55 | fill `#e5f4f1`, r0, clip true; 1 vector |
| 51 | `74:1933` | Rectangle 186 | RECTANGLE | (1206,354) | 78×2 | fill `#000000`, r5 |
| 52 | `74:1935` | Rectangle 187 | RECTANGLE | (1009,354) | 78×2 | fill `#000000`, r5 |
| 53 | `76:1968` | Rectangle 191 | RECTANGLE | (941,482) | 168×2 | fill `#000000`, r5 |
| 54 | `74:1939` | Rectangle 188 | RECTANGLE | (440,559) | 123×51 | fill `#ffffff`, stroke `#dce2e7` sw1, r10 |
| 55 | `76:1955` | Rectangle 190 | RECTANGLE | (569,559) | 123×51 | fill `#ffffff`, stroke `#dce2e7` sw1, r10 |
| 56 | `435:128` | Rectangle 206 | RECTANGLE | (699,559) | 113×51 | fill `#ffffff`, stroke `#dce2e7` sw1, r10 |
| 57 | `435:130` | Rectangle 207 | RECTANGLE | (816,559) | 114×51 | fill `#ffffff`, stroke `#dce2e7` sw1, r10 |
| 58 | `76:1970` | Rectangle 192 | RECTANGLE | (963,559) | 88×51 | fill `#ffffff`, stroke `#dce2e7` sw1, r10 |
| 59 | `76:1978` | 16 | TEXT | (995,570) | 204×29 | Poppins SemiBold 20 `#182433`; isi Jumlah Pertemuan |
| 60 | `76:1947` | healthicons:i-schedule-school-date-time-outline | FRAME | (528,568) | 37×37 | hidden fill `#ffffff`; clip true; 1 GROUP → 4 vector |
| 61 | `76:1961` | healthicons:i-schedule-school-date-time-outline | FRAME | (653,568) | 42×42 | hidden fill `#ffffff`; clip true; 1 GROUP → 4 vector |
| 62 | `76:1972` | Rectangle 193 | RECTANGLE | (1210,558) | 186×57 | fill `#0c6b53`, r7 — tombol Generate Jadwal |
| 63 | `630:129` | Rectangle 208 | RECTANGLE | (1057,559) | 142×51 | fill `#eef1f4`, stroke `#dce2e7` sw1, r7 — tombol Simpan |
| 64 | `71:1656` | Generate Jadwal | TEXT | (1259,577) | 176×52 | Poppins SemiBold 14 `#ffffff` |
| 65 | `142:1660` | Simpan | TEXT | (1118,573) | 176×52 | Poppins SemiBold 16 `#465362` |
| 66 | `76:1980` | uim:process | FRAME | (1222,572) | 27×27 | hidden fill `#ffffff`; clip true; 3 vector |
| 67 | `77:2058` | Frame 1 | FRAME | (379,680) | 1045×327 | tanpa fill, r0, clip false; 30 child langsung + 2 FRAME aksi → 2 vector |
| 68 | `630:131` | akar-icons:save | FRAME | (1075,566) | 37×37 | hidden fill `#ffffff`; clip true; 1 GROUP → 3 vector |

### 4.2 Node Internal (76 node)

#### A. Keturunan Sidebar, Topbar, dan Heading (21 node; koordinat lokal terhadap parent)

| Parent | Node ID | Tipe / Nama | Posisi lokal | Ukuran | Style |
|---|---|---|---|---|---|
| `71:1608` | `I71:1608;14:14` | VECTOR | (19.0625,13.75) | 22.875×20.625 | fill `#ffffff` |
| `71:1608` | `I71:1608;14:15` | VECTOR | (0,0) | 61×55 | fill `#ffffff` |
| `71:1613` | `71:1614` | VECTOR | (6.75,11.25) | 40.5×31.5 | stroke `#ffffff` sw5, tanpa fill |
| `71:1618` | `71:1619` | VECTOR | (24.917,5.75) | 15.333×19.167 | fill `#ffffff` |
| `71:1618` | `71:1620` | VECTOR | (5.75,5.75) | 15.333×11.5 | fill `#ffffff` |
| `71:1618` | `71:1621` | VECTOR | (24.917,28.75) | 15.333×11.5 | fill `#ffffff` |
| `71:1618` | `71:1622` | VECTOR | (5.75,21.083) | 15.333×19.167 | fill `#ffffff` |
| `71:1630` | `71:1631` | VECTOR | (3.417,6.833) | 35.875×30.754 | fill `#ffffff` |
| `71:1632` | `71:1633` | VECTOR | (6,3.0005) | 24×30 | fill `#ffffff` |
| `71:1634` | `71:1635` | VECTOR | (2.25,5.625) | 31.5×24.75 | fill `#ffffff`, `strokeWeight 0.015625` |
| `71:1636` | `71:1637` | VECTOR | (0,0) | 27.188×27.188 | fill `#ffffff`, `strokeWeight 0.0078125` |
| `71:1638` | `71:1639` | VECTOR | (17.344,6.552) | 13.104×23.896 | fill `#ffffff` |
| `71:1638` | `71:1640` | VECTOR | (5.394,12.11) | 18.674×12.764 | fill `#ffffff` |
| `71:1643` | `71:1644` | VECTOR | (18.373,35.439) | 13.673×24.859 | fill `#465362`; melewati bounds frame +9.046 kanan, +14.298 bawah |
| `71:1645` | `I71:1645;14:14` | VECTOR | (15.3125,12) | 18.375×18 | fill `#0c6b53` |
| `71:1645` | `I71:1645;14:15` | VECTOR | (0,0) | 49×48 | fill `#0c6b53` |
| `71:1646` | `71:1647` | GROUP / Group | (6.666,3.333) | 26.667×33.333 | 2 vector turunan |
| `71:1647` | `71:1648` | VECTOR | (6.666,8.333) | 26.667×28.333 | stroke `#465362` sw2, tanpa fill |
| `71:1647` | `71:1649` | VECTOR | (16.667,3.333) | 6.667×5 | stroke `#465362` sw2, tanpa fill |
| `71:1651` | `73:1825` | FRAME | (74,26) | 48×48 | hidden fill `#ffffff`; clip true; 1 vector |
| `73:1825` | `73:1826` | VECTOR | (8,10) | 32×28 | stroke `#0c6b53` sw4, tanpa fill |

#### B. Child `139:1288` Group 14 — Tab (4 node; koordinat absolut root)

| Node ID | Nama | Tipe | Posisi | Ukuran | Style |
|---|---|---|---|---|---|
| `74:1910` | Rectangle 143 | RECTANGLE | (416,265) | 264×57 | fill `#0c6b53`, r7 — tab aktif |
| `74:1916` | Rectangle 183 | RECTANGLE | (680,265) | 264×57 | fill `#ffffff`, stroke `#dce2e7` sw1, r7 — tab nonaktif |
| `74:1912` | Pengaturan Jadwal | TEXT | (460,280) | 204×29 | Poppins SemiBold 17 `#ffffff` |
| `74:1918` | Daftar Pertemuan (16) | TEXT | (710,279) | 204×29 | Poppins SemiBold 17 `#465362` |

#### C. Ikon Kartu Ringkasan (2 node; koordinat lokal terhadap parent)

| Parent | Node ID | Tipe | Posisi lokal | Ukuran | Style |
|---|---|---|---|---|---|
| `74:1930` | `74:1931` | VECTOR | (10.3125,6.876) | 34.375×41.238 | fill `#0c6b53` |
| `73:1833` | `73:1834` | VECTOR | (3.625,2.417) | 21.75×24.167 | fill `#000000` |

#### D. Frame Ikon Kalender (10 node; koordinat lokal terhadap parent)

| Parent | Node ID | Tipe | Posisi lokal | Ukuran | Style |
|---|---|---|---|---|---|
| `76:1947` | `76:1948` | GROUP | (4.625,4.625) | 27.75×27.75 | 4 vector turunan |
| `76:1948` | `76:1949` | VECTOR | (7.708,16.188) | 16.958×10.792 | fill `#000000`, sw0.5 |
| `76:1948` | `76:1950` | VECTOR | (26.208,24.281) | 2.303×4.23 | fill `#000000`, sw0.5 |
| `76:1948` | `76:1951` | VECTOR | (4.625,4.625) | 27.75×27.75 | fill `#000000`, sw0.5 |
| `76:1948` | `76:1952` | VECTOR | (12.333,4.625) | 9.25×5.396 | fill `#000000`, sw0.5 |
| `76:1961` | `76:1962` | GROUP | (6,2) | 30.5×29.5 | 4 vector turunan |
| `76:1962` | `76:1963` | VECTOR | (9.389,14.292) | 18.639×11.472 | fill `#000000`, sw0.5 |
| `76:1962` | `76:1964` | VECTOR | (29.722,22.896) | 2.531×4.497 | fill `#000000`, sw0.5 |
| `76:1962` | `76:1965` | VECTOR | (6,2) | 30.5×29.5 | fill `#000000`, sw0.5 |
| `76:1962` | `76:1966` | VECTOR | (14.472,2) | 10.167×5.736 | fill `#000000`, sw0.5 |

#### E. Frame Ikon Tombol (7 node; koordinat lokal terhadap parent)

| Parent | Node ID | Tipe | Posisi lokal | Ukuran | Style |
|---|---|---|---|---|---|
| `76:1980` | `76:1981` | VECTOR | (3.516,2.25) | 7.313×7.313 | fill `#ffffff` |
| `76:1980` | `76:1982` | VECTOR | (3.616,2.252) | 21.134×22.498 | fill `#ffffff` |
| `76:1980` | `76:1983` | VECTOR | (2.25,12.375) | 21.134×12.375 | fill `#ffffff` |
| `630:131` | `630:132` | GROUP | (4.625,4.625) | 27.75×27.75 | 3 vector turunan |
| `630:132` | `630:133` | VECTOR | (4.625,4.625) | 27.75×27.75 | stroke `#465362` sw2, tanpa fill |
| `630:132` | `630:134` | VECTOR | (10.792,4.625) | 15.417×27.75 | stroke `#465362` sw2, tanpa fill |
| `630:132` | `630:135` | VECTOR | (16.958,26.208) | 3.083×0 | stroke `#465362` sw2, tanpa fill; tinggi 0 |

#### F. `77:2058` Frame 1 — Isi Kartu Jadwal (32 node; koordinat lokal terhadap Frame 1)

| No | Node ID | Nama | Tipe | Posisi lokal | Ukuran | Style |
|---:|---|---|---|---|---|---|
| 1 | `76:1984` | Rectangle 194 | RECTANGLE | (37,0) | 998×327 | fill `#ffffff`, stroke `#dce2e7` sw1, r10, DROP_SHADOW `#61b55c80` r4 offset (0,4) opacity 0.5 — kartu tabel |
| 2 | `76:2002` | Rectangle 196 | RECTANGLE | (1028,220) | 986×2 | fill `#e9edf0`, r5 — divider |
| 3 | `77:2029` | Rectangle 197 | RECTANGLE | (1028,286) | 986×2 | fill `#e9edf0`, r5 — divider |
| 4 | `76:1990` | Rectangle 195 | RECTANGLE | (38,77) | 998×77 | fill `#f1f7f5`, r10 — latar header |
| 5 | `76:1988` | Jadwal Pembelajaran | TEXT | (37,25) | 248×52 | Poppins Bold 20 `#182433` |
| 6 | `76:1992` | Hari | TEXT | (0,100) | 218×52 | Poppins Bold 20 `#0c6b53` |
| 7 | `76:1994` | Waktu | TEXT | (170,100) | 218×52 | Poppins Bold 20 `#0c6b53` |
| 8 | `76:1996` | Mata Pelajaran | TEXT | (373,100) | 218×52 | Poppins Bold 20 `#0c6b53` |
| 9 | `76:1998` | Guru Pengajar | TEXT | (602,102) | 218×52 | Poppins Bold 20 `#0c6b53` |
| 10 | `76:2000` | Aksi | TEXT | (827,100) | 218×52 | Poppins Bold 20 `#0c6b53` |
| 11 | `71:1655` | Rectangle 155 | RECTANGLE | (786,10) | 228×57 | fill `#0c6b53`, r7 — tombol `+ Tambah Jadwal` |
| 12 | `76:2008` | 14.00 - 16.00 | TEXT | (228,176) | 128×34 | Poppins SemiBold 16 `#182433`; baris 1 |
| 13 | `996:179` | Tahsin | TEXT | (446,172) | 128×34 | Poppins SemiBold 16 `#182433`; baris 1 |
| 14 | `996:181` | Tahsin | TEXT | (446,243) | 128×34 | Poppins SemiBold 16 `#182433`; baris 2 |
| 15 | `996:183` | Ustzh. Welly | TEXT | (664,166) | 128×25 | Poppins SemiBold 16 `#182433`; baris 1 |
| 16 | `996:185` | Ustzh. Welly | TEXT | (664,239) | 128×25 | Poppins SemiBold 16 `#182433`; baris 2 |
| 17 | `77:2035` | 14.00 - 16.00 | TEXT | (228,242) | 128×34 | Poppins SemiBold 16 `#182433`; baris 2 |
| 18 | `77:2014` | Rectangle 181 | RECTANGLE | (46,171) | 122×35 | fill `#fee2e2`, r20 — pill hari baris 1 |
| 19 | `77:2031` | Rectangle 198 | RECTANGLE | (46,237) | 122×35 | fill `#dce2e7`, r20 — pill hari baris 2 |
| 20 | `76:2004` | SENIN | TEXT | (82,177) | 128×34 | Poppins SemiBold 16 `#000000`; baris 1 |
| 21 | `77:2033` | SENIN | TEXT | (77,242) | 128×34 | Poppins SemiBold 16 `#000000`; baris 2 |
| 22 | `77:2018` | Rectangle 182 | RECTANGLE | (878,162) | 55×44 | fill `#fef3c7`, r5, tanpa stroke; bg edit baris 1 |
| 23 | `77:2022` | Vector | VECTOR | (895,169) | 22.667×28.333 | fill `#facc16`; ikon edit baris 1 |
| 24 | `77:2043` | Rectangle 199 | RECTANGLE | (878,230) | 55×44 | fill + stroke `#fef3c7` sw1, r5; bg edit baris 2 |
| 25 | `77:2045` | Vector | VECTOR | (895,238) | 22.667×28.333 | fill `#fbbc05`; ikon edit baris 2 |
| 26 | `77:2024` | Rectangle 189 | RECTANGLE | (943,164) | 55×44 | fill + stroke `#fee2e2` sw1, r5; bg hapus baris 1 |
| 27 | `77:2047` | Rectangle 200 | RECTANGLE | (943,230) | 55×44 | fill + stroke `#fee2e2` sw1, r5; bg hapus baris 2 |
| 28 | `77:2026` | fluent:delete-32-filled | FRAME | (954,169) | 33×33 | hidden fill `#ffffff`; clip true; 1 vector |
| 29 | `77:2027` | Vector | VECTOR | (3.094,2.063) lokal frame | 26.813×28.875 | fill `#a51f23`, sw0.5 |
| 30 | `77:2049` | fluent:delete-32-filled | FRAME | (954,235) | 33×33 | hidden fill `#ffffff`; clip true; 1 vector |
| 31 | `77:2050` | Vector | VECTOR | (3.094,2.063) lokal frame | 26.813×28.875 | fill `#a51f23`, sw0.5 |
| 32 | `77:2052` | + Tambah Jadwal | TEXT | (820,25) | 176×52 | Poppins SemiBold 17 `#ffffff` |

**Rekap inventaris**: root 1 + child langsung 68 + internal (A 21 + B 4 + C 2 + D 10 + E 7 + F 32 = 76) = **145 node**.

---

## 5. Tipografi dan Seluruh Teks (44 Node `TEXT`) (D)

### 5.1 Aturan global seluruh 44 teks

- **Font family**: 43 teks memakai **Poppins**; 1 teks (`74:1928`) tidak mengembalikan `fontName`.
- **Weight/style**: **35 SemiBold**, **6 Bold**, **2 ExtraBold**, **1 tidak dikembalikan** (`74:1928`).
- **Font size**: 25 (1), 24 (1), 21 (7), 20 (9), 18 (1), 17 (3), 16 (9), 14 (3), 13 (5), 11 (1); **tidak dikembalikan (4)**: `71:1612`, `71:1642`, `73:1823`, `74:1928`.
- **Line height**: `AUTO` untuk 43 teks; `74:1928` memakai `PIXELS: 28`.
- **Letter spacing**: `PERCENT: 0` untuk seluruh 44 teks.
- **Text auto resize**: `NONE` untuk 42 teks; `HEIGHT` untuk `73:1823` dan `74:1928`.
- **Text truncation**: `DISABLED`; `maxLines: null` untuk seluruh 44 teks.
- **Alignment**: `textAlignHorizontal` dan `textAlignVertical` tidak dikembalikan untuk seluruh 44 teks.
- **Fill**: seluruh teks visible, opacity 1; warna dirinci di tabel.
- **Bounding box** di bawah adalah text box/line box dari metadata, **bukan** batas glyph aktual.

### 5.2 Rincian per node

| No | Node ID | Parent | Teks persis | Font / Weight | Size | Warna | Bounding box (x,y; W×H) | Catatan |
|---:|---|---|---|---|---:|---|---|---|
| 1 | `71:1611` | root | `TQA Darussalam` | Poppins SemiBold | 25 | `#ffffff` | (79,189); 246×52 | brand sidebar |
| 2 | `71:1612` | root | `Admin\nwellyzahra@gmail.com` | Poppins SemiBold | tidak dikembalikan | `#ffffff` | (106,250); 218×79 | akun sidebar |
| 3 | `71:1617` | root | `Dashboard` | Poppins SemiBold | 21 | `#ffffff` | (108,346); 246×52 | menu |
| 4 | `71:1624` | root | `Kelola User` | Poppins SemiBold | 21 | `#ffffff` | (110,422); 246×52 | menu |
| 5 | `71:1625` | root | `Mata Pelajaran` | Poppins SemiBold | 21 | `#ffffff` | (112,491); 246×52 | menu |
| 6 | `71:1626` | root | `Kelola kelas` | Poppins SemiBold | 21 | `#ffffff` | (108,562); 246×52 | menu |
| 7 | `71:1627` | root | `Kelola Jadwal` | Poppins SemiBold | 21 | `#ffffff` | (108,638); 246×52 | menu aktif |
| 8 | `71:1628` | root | `Laporan` | Poppins SemiBold | 21 | `#ffffff` | (108,704); 246×52 | menu |
| 9 | `71:1629` | root | `Logout` | Poppins SemiBold | 21 | `#ffffff` | (110,773); 246×52 | menu |
| 10 | `71:1641` | root | `Kamis, 15 Oktober  2026` | Poppins SemiBold | 24 | `#182433` | (393,47); 297×38 | dua spasi setelah `Oktober` |
| 11 | `71:1642` | root | `Admin\nwellyzahra@gmail.com` | Poppins SemiBold | tidak dikembalikan | `#182433` | (1152,26); 218×79 | akun topbar |
| 12 | `73:1823` | root | `Jadwal Kelas Mutawassit A\nKelola data Jadwal TQA Darussalam` | Poppins SemiBold | tidak dikembalikan | `#182433` | (524,144); 557×71 | `HEIGHT` |
| 13 | `73:1829` | root | `Kapasitas ` | Poppins SemiBold | 14 | `#182433` | (1094,365); 80×16 | trailing space |
| 14 | `73:1838` | root | `Jumlah Santri` | Poppins SemiBold | 14 | `#182433` | (1287,364); 104×16 | label metrik |
| 15 | `73:1836` | root | `23` | Poppins ExtraBold | 20 | `#182433` | (1118,388); 31×26 | nilai kapasitas |
| 16 | `73:1840` | root | `20` | Poppins ExtraBold | 20 | `#182433` | (1323,388); 68×20 | nilai jumlah santri |
| 17 | `74:1937` | root | `Periode Pembelajaran` | Poppins SemiBold | 18 | `#182433` | (440,485); 204×29 | judul kartu |
| 18 | `74:1943` | root | `*Tanggal Mulai` | Poppins SemiBold | 13 | `#182433` | (440,535); 204×29 | label |
| 19 | `76:1957` | root | `Tanggal Selesai` | Poppins SemiBold | 13 | `#182433` | (576,535); 204×29 | label |
| 20 | `435:132` | root | `Jam Mulai` | Poppins SemiBold | 13 | `#182433` | (701,534); 204×29 | label |
| 21 | `435:134` | root | `Jam Selesai` | Poppins SemiBold | 13 | `#182433` | (822,535); 204×29 | label |
| 22 | `76:1974` | root | `Jumlah Pertemuan` | Poppins SemiBold | 13 | `#182433` | (952,535); 204×29 | label |
| 23 | `76:1976` | root | `*Sistem akan membuat \npertemuan otomatis.` | Poppins SemiBold | 11 | `#182433` | (952,615); 204×29 | spasi sebelum newline |
| 24 | `74:1928` | root | `\nMUTAWASSIT A\nR1 (Dalam Masjid)` | tidak dikembalikan | tidak dikembalikan | `#182433` | (547,336); 189×85 | `HEIGHT`; `lineHeight:PIXELS 28` |
| 25 | `76:1978` | root | `16` | Poppins SemiBold | 20 | `#182433` | (995,570); 204×29 | isi Jumlah Pertemuan |
| 26 | `71:1656` | root | `Generate Jadwal` | Poppins SemiBold | 14 | `#ffffff` | (1259,577); 176×52 | label tombol |
| 27 | `142:1660` | root | `Simpan` | Poppins SemiBold | 16 | `#465362` | (1118,573); 176×52 | label tombol |
| 28 | `74:1912` | `139:1288` | `Pengaturan Jadwal` | Poppins SemiBold | 17 | `#ffffff` | (460,280); 204×29 | tab aktif |
| 29 | `74:1918` | `139:1288` | `Daftar Pertemuan (16)` | Poppins SemiBold | 17 | `#465362` | (710,279); 204×29 | tab nonaktif |
| 30 | `76:1988` | `77:2058` | `Jadwal Pembelajaran` | Poppins Bold | 20 | `#182433` | lokal (37,25); 248×52 | judul tabel |
| 31 | `76:1992` | `77:2058` | `Hari` | Poppins Bold | 20 | `#0c6b53` | lokal (0,100); 218×52 | header |
| 32 | `76:1994` | `77:2058` | `Waktu` | Poppins Bold | 20 | `#0c6b53` | lokal (170,100); 218×52 | header |
| 33 | `76:1996` | `77:2058` | `Mata Pelajaran` | Poppins Bold | 20 | `#0c6b53` | lokal (373,100); 218×52 | header |
| 34 | `76:1998` | `77:2058` | `Guru Pengajar` | Poppins Bold | 20 | `#0c6b53` | lokal (602,102); 218×52 | header |
| 35 | `76:2000` | `77:2058` | `Aksi` | Poppins Bold | 20 | `#0c6b53` | lokal (827,100); 218×52 | header |
| 36 | `76:2008` | `77:2058` | `14.00 - 16.00` | Poppins SemiBold | 16 | `#182433` | lokal (228,176); 128×34 | baris 1 |
| 37 | `996:179` | `77:2058` | `Tahsin` | Poppins SemiBold | 16 | `#182433` | lokal (446,172); 128×34 | baris 1 |
| 38 | `996:181` | `77:2058` | `Tahsin` | Poppins SemiBold | 16 | `#182433` | lokal (446,243); 128×34 | baris 2 |
| 39 | `996:183` | `77:2058` | `Ustzh. Welly` | Poppins SemiBold | 16 | `#182433` | lokal (664,166); 128×25 | baris 1 |
| 40 | `996:185` | `77:2058` | `Ustzh. Welly` | Poppins SemiBold | 16 | `#182433` | lokal (664,239); 128×25 | baris 2 |
| 41 | `77:2035` | `77:2058` | `14.00 - 16.00` | Poppins SemiBold | 16 | `#182433` | lokal (228,242); 128×34 | baris 2 |
| 42 | `76:2004` | `77:2058` | `SENIN` | Poppins SemiBold | 16 | `#000000` | lokal (82,177); 128×34 | baris 1 |
| 43 | `77:2033` | `77:2058` | `SENIN` | Poppins SemiBold | 16 | `#000000` | lokal (77,242); 128×34 | baris 2 |
| 44 | `77:2052` | `77:2058` | `+ Tambah Jadwal` | Poppins SemiBold | 17 | `#ffffff` | lokal (820,25); 176×52 | label tombol |

### 5.3 Catatan tipografi dan copy (fakta metadata)

- Dua teks memakai `textAutoResize:HEIGHT`: heading `73:1823` dan judul kelas `74:1928`; 42 teks lain `NONE`.
- `74:1928` memakai `lineHeight:PIXELS 28`; 43 teks lain `AUTO`.
- Anomali copy:
  - `71:1641`: `Kamis, 15 Oktober  2026` — dua spasi sebelum `2026`.
  - `73:1829`: `Kapasitas ` — trailing space.
  - `74:1928`: diawali newline `\nMUTAWASSIT A\nR1 (Dalam Masjid)`.
  - `76:1976`: `*Sistem akan membuat \npertemuan otomatis.` — leading `*` dan spasi sebelum newline.
  - `74:1943`: `*Tanggal Mulai` — leading `*`, label lain tanpa `*`.
  - `71:1626`: `Kelola kelas` (huruf kecil) vs menu lain berjudul kapital.
  - `76:2008`/`77:2035`: format waktu `14.00 - 16.00` dengan titik.
  - `76:2004`/`77:2033`: `SENIN` kapital penuh.
  - Kedua baris tabel menampilkan teks identik (`SENIN`, `14.00 - 16.00`, `Tahsin`, `Ustzh. Welly`).
- Karena seluruh teks `textAutoResize:NONE`/`HEIGHT` terbatas dan `textAlign*` tidak dikembalikan, kecukupan ruang dan posisi glyph aktual belum dapat dipastikan tanpa render.

---

## 6. Warna dan Seluruh Properti Visual (E)

### 6.1 Fill dan palet warna

Distribusi fill dari seluruh 145 node:

| Warna / tipe fill | Jumlah | Penggunaan utama |
|---|---:|---|
| `#f9fafc` | 1 | background root |
| `#0c6b53` | 12 | sidebar, tab aktif, tombol Generate, header tabel, ikon |
| `#ffffff` visible | 38 | teks putih, kartu, field input, ikon |
| `#ffffff` hidden (`visible:false`) | 20 | hidden fill pada 18 FRAME + 2 INSTANCE |
| `IMAGE` | 1 | `71:1615` image 6 |
| `#2dd4c0` | 1 | highlight menu `77:2056` |
| `#182433` | 23 | teks utama, data, metrik |
| `#465362` | 3 | teks tab nonaktif, teks Simpan, ikon panah |
| `#dce2e7` | 2 | garis topbar `71:1650`, pill baris 2 `77:2031` |
| `#e5f4f1` | 3 | lingkaran heading `71:1651`, kotak ikon `74:1926`, frame ikon `74:1930` |
| `#000000` | 15 | teks SENIN, vector ikon, 3 garis tipis |
| `#eef1f4` | 1 | latar tombol Simpan `630:129` |
| `#e9edf0` | 2 | divider tabel `76:2002`, `77:2029` |
| `#f1f7f5` | 1 | latar header tabel `76:1990` |
| `#fee2e2` | 3 | pill SENIN baris 1 `77:2014`, bg hapus `77:2024`, `77:2047` |
| `#fef3c7` | 2 | bg edit `77:2018`, `77:2043` |
| `#facc16` | 1 | ikon edit baris 1 `77:2022` |
| `#fbbc05` | 1 | ikon edit baris 2 `77:2045` |
| `#a51f23` | 2 | ikon hapus `77:2027`, `77:2050` |

Catatan:

- 20 hidden fill seluruhnya `#ffffff`; ini status properti fill, bukan node `visible:false`.
- 13 node tidak memiliki fill: 5 `GROUP`, 1 `FRAME` (`77:2058`), dan 7 `VECTOR` stroke-only.
- Tidak ada node `visible:false`.

### 6.2 Warna per area

| Area | Warna yang ditemukan |
|---|---|
| Sidebar | background `#0c6b53`; highlight `#2dd4c0`; teks/ikon menu `#ffffff`; ikon user instance `#ffffff` |
| Topbar | teks `#182433`; garis `#dce2e7`; ikon user `#0c6b53`; lonceng/panah `#465362` |
| Heading | lingkaran `#e5f4f1`; ikon `#0c6b53`; teks `#182433` |
| Tab | aktif `#0c6b53` + teks `#ffffff`; nonaktif `#ffffff` + teks `#465362`; stroke `#dce2e7` |
| Kartu ringkasan | kartu `#ffffff` + stroke `#dce2e7`; kotak ikon `#e5f4f1`; ikon `#0c6b53`; ikon user `#000000`; teks `#182433`; garis hitam `#000000` |
| Kartu periode | kartu `#ffffff` + stroke `#dce2e7`; field `#ffffff` + stroke `#dce2e7`; label/teks `#182433`; ikon kalender `#000000`; tombol Simpan `#eef1f4` + teks `#465362`; tombol Generate `#0c6b53` + teks `#ffffff` |
| Tabel | kartu `#ffffff` + stroke `#dce2e7`; header `#f1f7f5`; header teks `#0c6b53`; judul `#182433`; data `#182433`/`#000000`; divider `#e9edf0`; tombol tambah `#0c6b53` + teks `#ffffff` |
| Aksi baris | pill hari `#fee2e2` (baris 1) / `#dce2e7` (baris 2); edit bg `#fef3c7` + ikon `#facc16`/`#fbbc05`; hapus bg `#fee2e2` + ikon `#a51f23` |

### 6.3 Stroke

Terdapat **21 node** dengan stroke:

| Warna / strokeWeight | Jumlah | Node |
|---|---:|---|
| `#ffffff` sw2 | 1 | `71:1610` |
| `#ffffff` sw5 | 1 | `71:1614` |
| `#465362` sw2 | 5 | `71:1648`, `71:1649`, `630:133`, `630:134`, `630:135` |
| `#0c6b53` sw4 | 1 | `73:1826` |
| `#dce2e7` sw1 | 10 | `73:1827`, `74:1920`, `76:1984`, `74:1939`, `76:1955`, `435:128`, `435:130`, `76:1970`, `74:1916`, `630:129` |
| `#fef3c7` sw1 | 1 | `77:2043` |
| `#fee2e2` sw1 | 2 | `77:2024`, `77:2047` |

Catatan: `77:2018` (bg edit baris 1) tidak memiliki stroke, sedangkan `77:2043` (baris 2) memiliki stroke `#fef3c7`.

### 6.4 Radius

| Radius | Jumlah node | Node utama |
|---|---:|---|
| `0` | 67 | termasuk root, frame ikon, sebagian vector |
| `5` | 11 | sidebar `71:1607`, highlight `77:2056`, divider, bg edit/hapus, garis hitam |
| `7` | 5 | `71:1655`, `74:1910`, `74:1916`, `76:1972`, `630:129` |
| `10` | 9 | kartu `73:1827`, `74:1920`, `76:1984`; field `74:1939`, `76:1955`, `435:128`, `435:130`, `76:1970`; header `76:1990` |
| `20` | 3 | `74:1926`, `77:2014`, `77:2031` |
| `60` | 1 | `71:1651` |
| Tidak ada properti radius | 49 | seluruh 44 `TEXT` + 5 `GROUP` |

### 6.5 Shadow dan effects

- Hanya **3 node** memiliki effects, semuanya identik:
  - `73:1827`, `74:1920`, `76:1984`.
  - `DROP_SHADOW`, visible `true`, radius `4`, warna `#61b55c80`, opacity `0.5`, offset `(0,4)`.
- Root dan node lain tidak mengembalikan effects.

### 6.6 Konsistensi dan kontras terhitung

Kontras dihitung dari nilai HEX metadata, **bukan** hasil pengamatan render:

| Pasangan | Rasio | Konteks |
|---|---:|---|
| `#ffffff` / `#0c6b53` | **6.47:1** | teks putih sidebar, tab aktif, tombol Generate |
| `#ffffff` / `#2dd4c0` | **1.86:1** | teks menu putih di atas highlight aktif |
| `#182433` / `#f9fafc` | **15.02:1** | teks utama di root |
| `#182433` / `#ffffff` | **15.68:1** | teks di kartu putih |
| `#182433` / `#e5f4f1` | **13.85:1** | teks di area hijau muda |
| `#0c6b53` / `#f1f7f5` | **5.97:1** | header tabel |
| `#465362` / `#ffffff` | **7.85:1** | tab nonaktif |
| `#465362` / `#eef1f4` | **6.93:1** | teks Simpan |
| `#000000` / `#fee2e2` | **17.19:1** | teks SENIN di pill baris 1 |
| `#000000` / `#dce2e7` | **16.08:1** | teks SENIN di pill baris 2 |
| `#facc16` / `#fef3c7` | **1.38:1** | ikon edit baris 1 |
| `#fbbc05` / `#fef3c7` | **1.53:1** | ikon edit baris 2 |
| `#a51f23` / `#fee2e2` | **6.10:1** | ikon hapus di latar hapus |

Konsistensi warna:

- Hijau utama `#0c6b53` dipakai konsisten untuk sidebar, tab aktif, tombol Generate, header tabel, dan ikon.
- Terdapat variasi hijau turunan `#e5f4f1`, `#f1f7f5`, `#2dd4c0`; tidak ada metadata yang menyatakan semuanya design token yang sama.
- Warna edit dan pill hari berbeda antar baris: edit icon `#facc16` vs `#fbbc05`, pill `#fee2e2` vs `#dce2e7`.

---

## 7. Posisi, Ukuran, Alignment, dan Overflow (F)

### 7.1 Anchor utama

- Root: `1440×1024`, posisi page `(8180,1282)`.
- Sidebar berakhir di `x=358`; garis topbar `71:1650` mulai di `x=358` sampai `x=1440`, pada `y=115..117`.
- Heading circle `71:1651`: `x403..502 × y130..229`; teks heading `73:1823`: `x524..1081 × y144..215`.
- Tab `139:1288`: `x416..944 × y265..322`.
- Kartu ringkasan `74:1920`: `x416..1414 × y335..452`.
- Kartu periode `73:1827`: `x416..1414 × y471..661`.
- Frame tabel `77:2058`: `x379..1424 × y680..1007`; kartu tabel `76:1984`: `x416..1414 × y680..1007`.
- Jarak vertikal: heading bawah `229` → tab atas `265` = **36 px**; tab bawah `322` → kartu ringkasan `335` = **13 px**; kartu ringkasan bawah `452` → kartu periode `471` = **19 px**; kartu periode bawah `661` → frame tabel `680` = **19 px**; kartu tabel bawah `1007` → root `1024` = **17 px**.

### 7.2 Sidebar

| Elemen | Bounds | Catatan |
|---|---|---|
| Background `71:1607` | `-22..358 × -20..1090` | keluar root kiri 22, atas 20, bawah 66 |
| Frame kosong `71:1609` | `24..93 × 111..180` | 69×69, 0 child |
| Image `71:1615` | `112..210 × 107..170` | 98×63 |
| Vector `71:1610` | `132..189.5 × 117..174.5` | overlap image 57.5×53; turun 4.5 px di bawah image |
| Brand `71:1611` | `79..325 × 189..241` | pusat x 202 vs image x 161 (+41) |
| User ikon `71:1608` | `27..88 × 250..305` | instance |
| Akun `71:1612` | `106..324 × 250..329` | pusat y 289.5 vs ikon 277.5 (+12) |
| Highlight `77:2056` | `-9..336 × 614..685` | keluar root kiri 9 |
| Menu aktif `71:1627` | `108..354 × 638..690` | kanan +18 dari highlight; bawah +5; pusat y +14.5 |

- Menu lain: teks `x=108/110/112`, lebar 246; ikon berukuran `29×29` s.d. `46×46`; `71:1623` vector bebas `46×35`; jarak puncak teks antar menu `76, 69, 71, 76, 66, 69 px`; offset pusat y teks terhadap ikon `+9.5` s.d. `+13.5 px`; jarak kiri ikon ke teks `27–32 px`.

### 7.3 Topbar

| Elemen | Bounds | Catatan |
|---|---|---|
| Tanggal `71:1641` | `393..690 × 47..85` | pusat y 66 |
| Lonceng `71:1646` | `1010..1050 × 38..78` | pusat y 58 |
| User `71:1645` | `1084..1133 × 33..81` | pusat y 57 |
| Akun `71:1642` | `1152..1370 × 26..105` | pusat y 65.5 |
| Panah `71:1643` | `1425..1448 × 48..94` | keluar root kanan 8 |
| Garis `71:1650` | `358..1440 × 115..117` | mulai di tepi sidebar |

- Pusat vertikal elemen topbar berkisar `57–71 px` (selisih **14 px**).
- Jarak horizontal: tanggal→lonceng `320`, lonceng→user `34`, user→akun `19`, akun→panah `55`.
- Vector `71:1644` di dalam frame panah `23×46`: lokal `(18.373,35.439) 13.673×24.859`, melewati kanan frame `+9.046 px` dan bawah `+14.298 px`; frame `clipsContent:true`.

### 7.4 Heading dan tab

- Circle `71:1651` `403..502 × 130..229`; `clipsContent:true`, r60.
- Child frame `73:1825` `477..525 × 156..204`: melewati kanan circle **23 px** (`525 > 502`), beririsan dengan box judul `73:1823` sebesar **1×48 px**.
- Vector `73:1826` `485..517 × 166..194`: melewati kanan circle **15 px** (`517 > 502`).
- Pusat vertikal judul `179.5` sama dengan pusat circle `179.5`.
- Tab aktif `74:1910` `416..680 × 265..322`; teks `74:1912` `460..664 × 280..309`: margin kiri 44, kanan 16; pusat x teks `562` vs bg `548` (**+14 px**).
- Tab nonaktif `74:1916` `680..944`; teks `74:1918` `710..914 × 279..308`: margin kiri/kanan 30; pusat x `812` sama.

### 7.5 Kartu ringkasan `74:1920`

- Kartu `416..1414 × 335..452` (998×117).
- Judul `74:1928`: `547..736 × 336..421`; hanya 1 px di bawah tepi atas kartu; pusat y `378.5` vs kartu `393.5` (**−15 px**).
- Kotak ikon `74:1926`: `449..527 × 358..429`; frame `74:1930`: `460..515 × 366..421`; vector `74:1931`: `470.3125..504.6875 × 372.8756..414.1136`.
- Metrik:
  - Kapasitas: label `73:1829` `1094..1174 × 365..381`; nilai `73:1836` `1118..1149 × 388..414`; ikon vector `73:1831` `1039..1069 × 386..409`.
  - Jumlah Santri: label `73:1838` `1287..1391 × 364..380`; nilai `73:1840` `1323..1391 × 388..408`; frame ikon `73:1833` `1234..1263 × 379..408`, vector `73:1834` `1237.625..1259.375 × 381.417..405.584`.
- Garis hitam `74:1935` `1009..1087 × 354..356`; `74:1933` `1206..1284 × 354..356`; `76:1968` `941..1109 × 482..484`.

### 7.6 Kartu periode `73:1827` dan kontrol

- Kartu `416..1414 × 471..661` (998×190).
- Judul `74:1937` `440..644 × 485..514`.
- Label form: semua lebar **204**, tinggi **29**:
  - `74:1943` `*Tanggal Mulai`: `x440..644`, `y535..564`
  - `76:1957` `Tanggal Selesai`: `x576..780`, `y535..564`
  - `435:132` `Jam Mulai`: `x701..905`, `y534..563`
  - `435:134` `Jam Selesai`: `x822..1026`, `y535..564`
  - `76:1974` `Jumlah Pertemuan`: `x952..1156`, `y535..564`
- Overlap label-label (bounding box):
  - `74:1943` ↔ `76:1957`: **68×29 px** (y535..564)
  - `76:1957` ↔ `435:132`: **79×28 px** (y535..563)
  - `435:132` ↔ `435:134`: **83×28 px** (y535..563)
  - `435:134` ↔ `76:1974`: **74×29 px** (y535..564)
- Field input: y `559..610` (51 px):
  - `74:1939` `440..563` (123)
  - `76:1955` `569..692` (123)
  - `435:128` `699..812` (113)
  - `435:130` `816..930` (114)
  - `76:1970` `963..1051` (88)
  - Gap antarbox: **6, 7, 4, 33 px**.
- Label bawah `563/564` vs field atas `559` → overlap vertikal **4–5 px**; label lebar 204 juga melintasi field berikutnya (mis. `74:1943` ↔ `76:1955` = 75×5 px).
- Offset x label terhadap field: `0, +7, +2, +6, −11 px`.
- Nilai `16` `76:1978`: `995..1199 × 570..599` → overflow kanan dari field `76:1970` (`963..1051`) sebesar **148 px**.
- Ikon kalender:
  - `76:1947` `528..565 × 568..605` vs field1 `440..563 × 559..610`: melewati kanan field **2 px**.
  - `76:1961` `653..695 × 568..610` vs field2 `569..692 × 559..610`: melewati kanan field **3 px**.
  - Ukuran frame berbeda: `37×37` vs `42×42`.
- Catatan `76:1976`: `952..1156 × 615..644`.

### 7.7 Tombol aksi kartu periode

- Tombol **Simpan** `630:129`: `1057..1199 × 559..610` (142×51), r7 `#eef1f4` stroke `#dce2e7`.
  - Ikon `630:131`: `1075..1112 × 566..603`.
  - Teks `142:1660`: `1118..1294 × 573..625` → overflow kanan **95 px**, bawah **15 px**; pusat teks +78 px x, +14.5 px y dari pusat tombol; beririsan dengan tombol Generate `84×42 px` dan catatan `76:1976` `38×10 px`.
- Tombol **Generate Jadwal** `76:1972`: `1210..1396 × 558..615` (186×57), r7 `#0c6b53`.
  - Ikon `76:1980`: `1222..1249 × 572..599`.
  - Teks `71:1656`: `1259..1435 × 577..629` → overflow kanan **39 px**, bawah **14 px**; pusat teks +44 px x, +16.5 px y; melewati tepi kanan kartu `1414` sebesar **21 px**; masih 5 px di dalam root `1440`.
- Gap horizontal antar tombol: `1199→1210` = **11 px**; top `559` vs `558`; tinggi `51` vs `57`.

### 7.8 `Frame 1` dan tabel

- `77:2058`: `379..1424 × 680..1007` (1045×327); kartu `76:1984`: `416..1414 × 680..1007` (998×327). Frame melebar 37 px kiri dan 10 px kanan dari kartu.
- Header bg `76:1990`: `417..1415 × 757..834` → bergeser **+1 px** dari kartu `416..1414`, overflow kanan **1 px**.
- Divider `76:2002`: lokal `(1028,220) 986×2` → absolut `x1407..2393`, `y900..902`; melewati kanan `Frame 1` `1424` sebesar **969 px**, root `1440` sebesar **953 px**, kartu `1414` sebesar **979 px**.
- Divider `77:2029`: lokal `(1028,286) 986×2` → absolut `x1407..2393`, `y966..968`; overflow sama.
- Judul `76:1988`: absolut `416..664 × 705..757`.
- Tombol tambah `71:1655`: absolut `1165..1393 × 690..747`; teks `77:2052`: `1199..1375 × 705..757` → overflow bawah **10 px** dari tombol; pusat teks +8 px x, +12.5 px y.
- Header kolom absolut:
  - `76:1992` Hari: `379..597 × 780..832`
  - `76:1994` Waktu: `549..767 × 780..832`
  - `76:1996` Mata Pelajaran: `752..970 × 780..832`
  - `76:1998` Guru Pengajar: `981..1199 × 782..834`
  - `76:2000` Aksi: `1206..1424 × 780..832`
  - Overlap: Hari↔Waktu **48×52**; Waktu↔Mata Pelajaran **15×52**; Aksi melewati kartu **10 px**, header bg **9 px**, dan berakhir tepat di batas kanan `Frame 1` `1424`.
- Data baris 1 (absolut):
  - Pill `77:2014`: `425..547 × 851..886` (`#fee2e2`, r20)
  - Teks SENIN `76:2004`: `461..589 × 857..891` → overflow kanan **42 px**, bawah **5 px**; pusat +39 px x, +5.5 px y
  - Waktu `76:2008`: `607..735 × 856..890`
  - Mapel `996:179`: `825..953 × 852..886`
  - Guru `996:183`: `1043..1171 × 846..871`
  - Edit bg `77:2018`: `1257..1312 × 842..886`; ikon `77:2022`: `1274..1296.667 × 849..877.333`
  - Hapus bg `77:2024`: `1322..1377 × 844..888`; frame `77:2026`: `1333..1366 × 849..882`; vector `77:2027`: `1336.094..1362.906 × 851.063..879.938`
- Data baris 2 (absolut):
  - Pill `77:2031`: `425..547 × 917..952` (`#dce2e7`, r20)
  - Teks SENIN `77:2033`: `456..584 × 922..956` → overflow kanan **37 px**, bawah **4 px**; pusat +33 px x, +4.5 px y
  - Waktu `77:2035`: `607..735 × 922..956`
  - Mapel `996:181`: `825..953 × 923..957`
  - Guru `996:185`: `1043..1171 × 919..944`
  - Edit bg `77:2043`: `1257..1312 × 910..954`; ikon `77:2045`: `1274..1296.667 × 918..946.333`
  - Hapus bg `77:2047`: `1322..1377 × 910..954`; frame `77:2049`: `1333..1366 × 915..948`; vector `77:2050`: `1336.094..1362.906 × 917.063..945.938`
- Jarak antar divider absolut: `y900` dan `y966` = **66 px**; baris 1 berada di atas divider 1, baris 2 di antara divider 1 dan 2. Tidak ada teks data yang beririsan dengan divider secara vertikal.
- Pergeseran posisi baris 1→2: SENIN `+65`, waktu `+66`, mapel `+71`, guru `+73`, bg edit `+68`, bg hapus `+66 px`.

### 7.9 Ringkasan elemen keluar root/frame

| Node | Bounds / extents | Overflow |
|---|---|---|
| `71:1607` sidebar | `-22..358 × -20..1090` | kiri 22, atas 20, bawah 66 |
| `77:2056` highlight | `-9..336 × 614..685` | kiri 9 |
| `71:1643` frame panah | `1425..1448 × 48..94` | kanan root 8 |
| `71:1644` vector panah | lokal dalam frame 23×46 | kanan frame 9.046, bawah 14.298 |
| `76:2002`, `77:2029` divider | `1407..2393 × 900..968` | kanan `Frame 1` 969, root 953, kartu 979 |
| `73:1825` child heading | `477..525 × 156..204` | kanan parent circle `71:1651` 23 |
| `73:1826` vector heading | `485..517 × 166..194` | kanan parent circle 15 |
| `76:1990` header bg | `417..1415 × 757..834` | kanan kartu `76:1984` 1 |
| `76:2000` header Aksi | `1206..1424 × 780..832` | kanan kartu 10; kanan header bg 9 |
| `76:1947` frame kalender | `528..565 × 568..605` | kanan field1 2 |
| `76:1961` frame kalender | `653..695 × 568..610` | kanan field2 3 |
| `142:1660` teks Simpan | `1118..1294 × 573..625` | kanan tombol 95, bawah 15 |
| `71:1656` teks Generate | `1259..1435 × 577..629` | kanan tombol 39, bawah 14, kanan kartu periode 21 |
| `76:2004`, `77:2033` teks SENIN | `461..589` / `456..584` | kanan pill 42 / 37; bawah 5 / 4 |
| `77:2052` teks Tambah Jadwal | `1199..1375 × 705..757` | bawah tombol 10 |
| `76:1978` teks nilai `16` | `995..1199 × 570..599` | kanan field5 148 |

---

## 8. Temuan Terkonfirmasi dari Metadata (19 Temuan) (G)

Seluruh overlap/overflow di bawah adalah **geometri bounding box dari metadata**, bukan bukti glyph bertabrakan atau tampilan terpotong. Verifikasi render diperlukan sebelum menyatakan dampak visual. Total temuan metadata **Desktop - 11 = 19** (`T-01`–`T-19`).

| ID | Prioritas | Temuan terkonfirmasi | Bukti Node ID dan angka | Dampak / alasan prioritas |
|---|---|---|---|---|
| **T-01** | P1 | Dua divider di dalam `Frame 1` memiliki x yang jauh melewati parent, kartu, dan root. | `76:2002` dan `77:2029`: lokal `(1028,220)` dan `(1028,286)`, `986×2`; absolut `x1407..2393`. Frame `77:2058` `379..1424`; root `1440`; kartu `76:1984` `416..1414`. Overflow kanan: 969 px (frame), 953 px (root), 979 px (kartu). | Garis berpotensi terpotong oleh root atau memicu overflow horizontal; P1 karena selisih ekstrem dan `Frame 1` `clipsContent:false`. |
| **T-02** | P1 | Text box header tabel saling beririsan; `Aksi` keluar kartu dan header bg; y header tidak seragam. | `76:1992` Hari `379..597 × 780..832` ↔ `76:1994` Waktu `549..767 × 780..832`: overlap **48×52 px**. `76:1994` ↔ `76:1996` Mata Pelajaran `752..970 × 780..832`: overlap **15×52 px**. `76:2000` Aksi `1206..1424 × 780..832`: +10 px dari kartu `1414`, +9 px dari header bg `1415`. `76:1998` Guru Pengajar y782 vs header lain y780. | Berpotensi tabrakan glyph atau label kolom tidak rapi; P1 karena overlap besar di header utama. |
| **T-03** | P1 | Child frame dan vector ikon heading keluar dari parent lingkaran yang `clipsContent:true`. | Parent `71:1651` `403..502 × 130..229` (r60, clip true). Child `73:1825` `477..525 × 156..204`: overflow kanan **23 px**; overlap `25×48 px` dengan parent. Vector `73:1826` `485..517 × 166..194`: overflow kanan **15 px**. Child frame beririsan `1×48 px` dengan box judul `73:1823` `524..1081`. | Berpotensi ikon terpotong atau tampak menempel judul; P1 karena rantai clipping ganda dan overflow >20 px. |
| **T-04** | P1 | Label tombol `Simpan` keluar dari tombol dan beririsan dengan tombol Generate serta catatan. | Teks `142:1660` `1118..1294 × 573..625` vs bg `630:129` `1057..1199 × 559..610`: overflow kanan **95 px**, bawah **15 px**; pusat teks +78 px x, +14.5 px y. Overlap dengan tombol Generate `76:1972` `1210..1396 × 558..615`: **84×42 px**. Overlap dengan catatan `76:1976` `952..1156 × 615..644`: **38×10 px**. | Berpotensi label tampak keluar tombol, bertabrakan dengan label Generate/catatan; P1 karena overflow besar. |
| **T-05** | P1 | Label `Generate Jadwal` keluar dari tombol, tidak berpusat, dan melewati tepi kanan kartu periode. | Teks `71:1656` `1259..1435 × 577..629` vs bg `76:1972` `1210..1396 × 558..615`: overflow kanan **39 px**, bawah **14 px**; pusat teks +44 px x, +16.5 px y. Melewati kartu `73:1827` kanan `1414` sebesar **21 px**; masih 5 px dari root `1440`. | Berpotensi label keluar tombol/kartu; P1 karena overflow ke area luar kartu. |
| **T-06** | P1 | Text box `SENIN` melewati pill dan tidak berpusat; pill baris 1 dan 2 berbeda warna dan posisi teks. | Baris 1: teks `76:2004` `461..589 × 857..891` vs pill `77:2014` `425..547 × 851..886`: overflow kanan **42 px**, bawah **5 px**, pusat +39 px x/+5.5 px y. Baris 2: `77:2033` `456..584 × 922..956` vs `77:2031` `425..547 × 917..952`: overflow kanan **37 px**, bawah **4 px**, pusat +33 px x/+4.5 px y. Warna pill `#fee2e2` vs `#dce2e7`; x teks 461 vs 456 (selisih 5 px). | Berpotensi teks keluar pill dan tampilan baris tidak konsisten; P1 karena overflow >35 px. |
| **T-07** | P1 | Label form saling beririsan dan melintasi tepi atas field input. | Label: `74:1943` `*Tanggal Mulai` `x440..644 y535..564`; `76:1957` `Tanggal Selesai` `x576..780 y535..564`; `435:132` `Jam Mulai` `x701..905 y534..563`; `435:134` `Jam Selesai` `x822..1026 y535..564`; `76:1974` `Jumlah Pertemuan` `x952..1156 y535..564`; semua `204×29`. Overlap: `74:1943`↔`76:1957` **68×29**; `76:1957`↔`435:132` **79×28**; `435:132`↔`435:134` **83×28**; `435:134`↔`76:1974` **74×29 px**. Field y=`559..610` vs label bawah `563/564` → overlap vertikal **4–5 px**. Field widths `123/123/113/114/88`. | Berpotensi label bertabrakan dan menempel border input; P1 karena overlap lebar dan berulang di seluruh form. |
| **T-08** | P1 | Text box nilai `16` jauh melewati field dan beririsan dengan tombol Simpan. | `76:1978` `(995,570) 204×29` → `x995..1199`. Field `76:1970` `x963..1051` → overflow kanan text box **148 px**. Beririsan dengan bg `630:129` `x1057..1199 y559..610` sebesar **142×29 px**. | Berpotensi nilai tampak di luar field atau menumpuk tombol; P1 karena overflow 148 px. |
| **T-09** | P2 | Tiga garis hitam tipis berada di dalam kartu ringkasan dan kartu periode. | `74:1935` `x1009..1087 y354..356`; `74:1933` `x1206..1284 y354..356`; `76:1968` `x941..1109 y482..484`. Semua tinggi `2 px`, `#000000`, `r5`. | Berpotensi tampak sebagai garis nyasar/placeholder; P2 karena perlu kepastian desain. |
| **T-10** | P2 | Dua ikon kalender berbeda ukuran dan melewati kanan field. | `76:1947` `37×37` di `x528..565 y568..605` vs field `74:1939` `x440..563` → overflow **2 px**. `76:1961` `42×42` di `x653..695 y568..610` vs field `76:1955` `x569..692` → overflow **3 px**. | Berpotensi ikon tampak tidak konsisten/kurang pas di dalam field; P2 karena selisih kecil tetapi berulang. |
| **T-11** | P1 | Frame panah topbar keluar root; vector panah keluar dari frame yang `clipsContent:true`. | `71:1643` `x1425..1448` → overflow kanan root **8 px**. Vector `71:1644` lokal `(18.373,35.439) 13.673×24.859` dalam frame `23×46` → overflow kanan frame **9.046 px**, bawah **14.298 px**; frame clip true. | Berpotensi panah terpotong; P1 karena clipping terjadi pada frame dan root. |
| **T-12** | P1 | Sidebar/highlight keluar root; teks menu aktif tidak terpusat pada highlight. | `71:1607` `-22..358 × -20..1090`: keluar root kiri 22, atas 20, bawah 66. `77:2056` `-9..336 × 614..685`: keluar kiri 9. Teks `71:1627` `x108..354 y638..690`: kanan **+18 px** dan bawah **+5 px** dari highlight; pusat y `664` vs `649.5` → geser **+14.5 px**. | Berpotensi highlight tampak tidak pas dan sidebar terpotong root; P1 karena teks aktif dan clipping root terlibat. |
| **T-13** | P2 | Area logo memiliki frame kosong dan vector yang beririsan dengan gambar. | `71:1609` `69×69` di `x24..93 y111..180`, **0 child**. Image `71:1615` `x112..210 y107..170`; vector `71:1610` `x132..189.5 y117..174.5` → overlap **57.5×53 px**; vector turun **4.5 px** di bawah image. | Berpotensi tampil logo ganda/tidak rapi atau frame kosong tak terpakai; P2 karena isi image tidak diketahui dan bisa jadi komposisi disengaja. |
| **T-14** | P2 | Judul kartu ringkasan menempel atas dan metrik tidak sejajar. | `74:1928` `x547..736 y336..421`: hanya **1 px** dari atas kartu `335`; pusat y `378.5` vs kartu `393.5` → **−15 px**. Label `73:1829` `x1094..1174` vs nilai `73:1836` `x1118..1149`; label `73:1838` `x1287..1391` vs nilai `73:1840` `x1323..1391`. | Berpotensi judul tampak menempel tepi atas dan metrik tidak sejajar; P2 karena alignment glyph belum diverifikasi. |
| **T-15** | P1 | Geometri tabel, posisi baris, dan label tombol tambah tidak konsisten. | `77:2058` `x379..1424` vs kartu `76:1984` `x416..1414` → melebar **37 px** kiri, **10 px** kanan. Header `76:1990` `x417..1415` → **+1 px** dari kartu. Teks tombol `77:2052` `y705..757` vs bg `71:1655` `y690..747` → overflow bawah **10 px**. Pergeseran baris 1→2: SENIN `+65`, waktu `+66`, mapel `+71`, guru `+73`, bg edit `+68`, bg hapus `+66 px`. | Berpotensi baris tabel tampak tidak sejajar dan label tombol keluar; P1 karena beberapa geometri menyimpang pada area tabel utama. |
| **T-16** | P2 | Inkonsistensi styling komponen antar baris dan tombol. | Edit bg `77:2018` **tanpa stroke**; `77:2043` ber-stroke `#fef3c7`. Ikon edit `#facc16` vs `#fbbc05`; pill hari `#fee2e2` vs `#dce2e7`. Tombol Simpan `630:129` `142×51` top `559` vs Generate `76:1972` `186×57` top `558`. Teks tab aktif `74:1912` pusat x `562` vs bg `74:1910` pusat `548` → **+14 px**; tab nonaktif terpusat. | Berpotensi tampilan komponen tidak seragam dan tab aktif tidak di tengah; P2 karena dampak visual terbatas. |
| **T-17** | P1 | Kontras rendah terhitung dari HEX metadata. | `#ffffff` pada `#2dd4c0` = **1.86:1** (teks menu `71:1627` di area highlight `77:2056`); `#facc16` pada `#fef3c7` = **1.38:1** (`77:2022`/`77:2018`); `#fbbc05` pada `#fef3c7` = **1.53:1** (`77:2045`/`77:2043`). Pasangan utama lain ≥ 5.97:1. | Risiko keterbacaan teks aktif dan ikon edit; P1 untuk verifikasi visual. Bukan klaim kegagalan kontras final karena render belum diperiksa. |
| **T-18** | P2 | Anomali copy/data pada teks. | `71:1641` dua spasi sebelum `2026`; `73:1829` trailing space; `74:1928` diawali newline; `76:1976` spasi sebelum newline; `71:1626` `Kelola kelas`; `74:1943` `*Tanggal Mulai`; kedua baris tabel identik padahal tab menyebut `Daftar Pertemuan (16)` dan field bernilai `16`. | Berpotensi line break tak terduga, spasi tidak konsisten, dan ketidaksesuaian konten; P2. |
| **T-19** | P2 | Properti tipografi tidak seragam/tidak lengkap. | `74:1928` tanpa `fontName`; `71:1612`, `71:1642`, `73:1823`, `74:1928` tanpa `fontSize`. `73:1823` dan `74:1928` `textAutoResize:HEIGHT` vs 42 teks lain `NONE`. `74:1928` `lineHeight` `28 px` vs 43 teks lain `AUTO`. `textAlignHorizontal`/`textAlignVertical` tidak dikembalikan untuk seluruh 44 teks. | Menghambat verifikasi paritas tipografi dan alignment; P2, bukan temuan visual langsung. |

---

## 9. Potensi Masalah Visual yang Belum Diverifikasi (14 Potensi) (H)

> Seluruh butir di bawah ini adalah potensi berdasarkan metadata/geometri bounding box, **bukan** hasil inspeksi render visual. Bounding box teks adalah line box, bukan batas glyph; overflow geometri tidak otomatis membuktikan teks/glyph terpotong atau bertabrakan.

| ID | Prioritas verifikasi | Potensi masalah visual | Bukti/rujukan | Belum terverifikasi karena |
|---|---|---|---|---|
| **V-01** | P1 | Glyph header tabel, data, atau divider bertabrakan/wrap. | T-01, T-02, T-06, T-15; overlap header 48×52 dan 15×52, teks SENIN overflow 42/37 px, divider keluar 953 px. | Text alignment dan glyph bounds tidak tersedia; render belum diperiksa. |
| **V-02** | P1 | Glyph label form, field, tombol Simpan/Generate, atau catatan bertabrakan/tumpang tindih. | T-04, T-05, T-07, T-08; overlap label hingga 83×28, teks nilai `16` overflow 148 px, label Simpan overlap tombol 84×42. | Posisi glyph aktual dan alignment tidak diketahui. |
| **V-03** | P1 | Teks putih menu aktif sulit dibaca di atas highlight `#2dd4c0`. | T-12, T-17; kontras terhitung 1.86:1. | Posisi glyph dan render aktual belum diperiksa. |
| **V-04** | P1 | Ikon edit kuning sulit terlihat di atas latar krem. | T-16, T-17; `#facc16`/`#fef3c7` = 1.38:1 dan `#fbbc05`/`#fef3c7` = 1.53:1. | Render, ketebalan ikon, dan anti-aliasing belum diperiksa. |
| **V-05** | P1 | Elemen terpotong oleh clipping root/frame: divider, child ikon heading, panah topbar. | T-01, T-03, T-11; divider keluar root 953 px, child heading keluar circle 23 px, panah keluar frame 9.046/14.298 px; `clipsContent:true` pada root/circle/frame panah. | Render clipping aktual belum dilihat. |
| **V-06** | P2 | Highlight menu aktif tampak tidak sejajar dengan teks dan sisi sidebar berpotensi terpotong. | T-12; teks aktif melewati kanan highlight 18 px dan pusat y +14.5 px; sidebar keluar kiri 22/atas 20/bawah 66. | Persepsi posisi dan clipping aktual perlu render. |
| **V-07** | P2 | Label tombol dan tab tampak bergeser dari pusat/keluar container. | T-04, T-05, T-06, T-16; tab aktif +14 px, Simpan +78 px, Generate +44 px, Tambah Jadwal +8 px. | Alignment teks/glyph aktual belum diketahui. |
| **V-08** | P2 | Ikon kalender tampak tidak konsisten dan melewati tepi field. | T-10; frame 37×37 vs 42×42; overflow kanan 2 px dan 3 px. | Render dan posisi ikon aktual belum diperiksa. |
| **V-09** | P2 | Logo/image tampak ganda atau bertumpuk dan area frame kosong tampak tidak terpakai. | T-13; overlap image-vector 57.5×53 px, vector turun 4.5 px, frame `71:1609` 0 child di area logo. | Isi `image 6` tidak diketahui dan render belum diperiksa. |
| **V-10** | P2 | Judul kartu ringkasan tampak menempel tepi atas dan metrik kapasitas/jumlah santri tidak sejajar. | T-14; jarak judul ke atas kartu 1 px, pusat y −15 px, label vs nilai selisih x 24/36 px. | Posisi glyph dan alignment aktual belum diperiksa. |
| **V-11** | P2 | Tiga garis hitam tipis tampak sebagai garis nyasar/placeholder. | T-09; `74:1933`, `74:1935`, `76:1968`, tebal 2 px, `#000000`. | Apakah garis disengaja belum diketahui; render belum diperiksa. |
| **V-12** | P2 | Copy dengan newline/spasi berlebih memicu line break tak terduga atau perubahan tinggi kartu. | T-18, T-19; `74:1928` diawali newline, `76:1976` spasi sebelum newline, `73:1823`/`74:1928` `textAutoResize:HEIGHT`. | Font rendering dan line breaking aktual belum diperiksa. |
| **V-13** | P2 | Tidak ada Auto Layout; text box lebih lebar dari container berisiko wrap/overlap saat konten dinamis dirender. | Struktur datar 68 child langsung; field 88–123 px vs text box 204 px; tombol 142/186 px vs text box 176 px; `textTruncation:DISABLED`. | Perilaku renderer/implementasi dengan teks aktual belum diuji. |
| **V-14** | P3 | Pergeseran halus posisi baris tabel dan perbedaan warna/stroke aksi tampak tidak konsisten. | T-15, T-16; pergeseran baris 65–73 px, pill/edit icon berbeda warna, edit bg baris 1 tanpa stroke. | Perbedaan kecil dan persepsi optis perlu render. |

### 9.2 Perlu konfirmasi konten

- **Data tabel duplikat / hanya 2 baris vs 16 pertemuan**: frame hanya menampilkan 2 baris identik (`SENIN`, `14.00 - 16.00`, `Tahsin`, `Ustzh. Welly`), sementara tab berlabel `Daftar Pertemuan (16)` dan field `Jumlah Pertemuan` bernilai `16`. Perlu konfirmasi apakah dua baris ini data contoh/dummy, data ganda, atau apakah 14 baris lainnya belum ditampilkan pada desain. Butir ini adalah kebutuhan konfirmasi konten, bukan potensi masalah visual yang dihitung dalam 14 `V-*`.

---

## 10. Keterbatasan Pemeriksaan dan Informasi yang Tidak Diperoleh (I)

### 10.1 Kendala pembacaan FigCraft

- **0 node unik gagal diperoleh**: seluruh 145 node berhasil dibaca dan dihitung.
- `get_mode` sempat gagal dengan pesan `Another MCP instance took over this connection`, lalu berhasil pada percobaan berikutnya; `ping({channel:"design-1"})` dan pembacaan node tetap berjalan.
- Ringkasan awal root sempat melaporkan `truncatedChildCount: 1`, tetapi fetch ulang root dan pembacaan `71:1609` berulang mengonfirmasi bahwa `71:1609` adalah `FRAME` kosong tanpa child dan root tidak lagi ditandai truncated.
- Pembacaan dilakukan per node dengan `nodes(method:"get")` (bukan `get_batch` besar) untuk menghindari timeout.
- Tidak ada screenshot, PNG, SVG render, atau pemeriksaan piksel yang dilakukan.

### 10.2 Informasi/atribut yang tidak tersedia

1. **Screenshot/render visual**: tampilan aktual, anti-aliasing, clipping piksel, posisi glyph, ketebalan shadow, dan hasil blend opacity belum diperiksa.
2. **Text alignment dan glyph**: `textAlignHorizontal`/`textAlignVertical` tidak dikembalikan untuk seluruh 44 TEXT; batas glyph, font metrics, actual text width, dan line-break aktual tidak tersedia.
3. **Metadata font tidak lengkap**: `74:1928` tanpa `fontName`/`fontSize`; `71:1612`, `71:1642`, `73:1823` tanpa `fontSize`.
4. **Prototype/interaksi**: `reactions`, tujuan navigasi, link, keyboard focus, state hover/focus/disabled/loading/error, perilaku tab, tombol Simpan/Generate/tambah/edit/hapus, modal, dan dropdown tidak dikembalikan.
5. **Auto Layout dan constraints**: `layoutMode`, padding, `itemSpacing`, alignment sumbu, responsive constraints/breakpoints tidak dikembalikan untuk node mana pun; tidak dapat disimpulkan secara pasti apakah properti tersebut tidak ada di Figma atau hanya tidak diekspos.
6. **Komponen**: `componentId`/`mainComponent`, nama komponen sumber, overrides, dan properti instance untuk `71:1608`/`71:1645` tidak dikembalikan.
7. **Design token/style**: tidak ada `boundVariables` atau referensi style yang dikembalikan; kepatuhan design system tidak dapat diverifikasi menyeluruh.
8. **Isi aset gambar**: konten/piksel `71:1615` (`image 6`, fill `IMAGE`) tidak dapat dibaca; bentuk logo sebenarnya tidak diketahui.
9. **Batas visual fill tersembunyi**: status 20 hidden fill `#ffffff` diketahui dari metadata, tetapi apakah benar-benar tidak tampil di semua renderer/ekspor belum diuji.
10. **Makna data dan status desain**: apakah dua baris data merupakan data contoh/dummy, apakah 16 pertemuan seharusnya tampil, apakah newline/spasi berlebih disengaja, dan apakah susunan/hierarki saat ini masih draft atau final tidak dapat dipastikan.
11. **Halaman/frame lain**: hanya `Desktop - 11` (`71:1606`) yang diaudit; relasi ke frame lain pada `Page 1` maupun page `Wireframe Hitam-Putih` tidak diverifikasi.

---

## 11. Rekap, Matriks Prioritas, Rekomendasi, dan Kesimpulan

### 11.1 Rekap jumlah temuan

- **Node unik**: **145 node** (1 root + 68 child langsung + 76 internal); **0 node gagal dibaca**.
- **Temuan terkonfirmasi dari metadata**: **19** (`T-01`–`T-19`).
- **Potensi masalah visual belum diverifikasi**: **14** (`V-01`–`V-14`).
- **Total butir audit**: **33**.
- **Perlu konfirmasi konten**: 1 butir (data tabel duplikat/2 baris vs 16 pertemuan; lihat §9.2, tidak termasuk 14 potensi visual).

### 11.2 Matriks prioritas

| Prioritas | Temuan terkonfirmasi | Potensi visual | Total | Fokus |
|---|---:|---:|---:|---|
| **P0** | 0 | 0 | 0 | Tidak ada temuan metadata yang terbukti kritis/blocking. |
| **P1** | 12 (`T-01`–`T-08`, `T-11`, `T-12`, `T-15`, `T-17`) | 5 (`V-01`–`V-05`) | 17 | Verifikasi render tabel, form, tombol, clipping, dan kontras. |
| **P2** | 7 (`T-09`, `T-10`, `T-13`, `T-14`, `T-16`, `T-18`, `T-19`) | 8 (`V-06`–`V-13`) | 15 | Perbaikan ikon kalender, logo, kartu ringkasan, styling, copy, metadata, dan risiko render. |
| **P3** | 0 | 1 (`V-14`) | 1 | Konsistensi optis minor baris tabel. |
| **Total** | **19** | **14** | **33** | |

### 11.3 Urutan rekomendasi verifikasi/perbaikan

1. **Render visual lebih dulu (P1)** — ambil screenshot/ekspor `Desktop - 11` untuk memeriksa glyph header/tabel (`T-02`, `T-06`, `T-15`, `V-01`), label form dan tombol (`T-04`, `T-05`, `T-07`, `T-08`, `V-02`), clipping divider/heading/panah (`T-01`, `T-03`, `T-11`, `V-05`), serta kontras highlight dan ikon edit (`T-17`, `V-03`, `V-04`).
2. **Perbaiki overflow ekstrem (P1)** — tinjau posisi divider `76:2002`/`77:2029` (`T-01`) dan posisi/ukuran text box besar (`76:1978`, `142:1660`, `71:1656`, `76:2004`/`77:2033`) setelah memastikan alignment glyph.
3. **Rapikan form periode (P1)** — setelah render: label (`T-07`), field dan ikon kalender (`T-10`, `V-08`), tombol Simpan/Generate dan catatan (`T-04`, `T-05`), garis hitam (`T-09`).
4. **Rapikan tabel (P1/P2)** — header (`T-02`), pill/teks SENIN (`T-06`), pergeseran baris dan label tambah (`T-15`), konsistensi warna/stroke aksi (`T-16`, `V-14`), serta konfirmasi konten 2 baris vs 16 pertemuan (§9.2).
5. **Selaraskan sidebar/heading/topbar/kartu ringkasan (P1/P2)** — highlight dan teks menu (`T-12`, `V-06`), logo/frame kosong (`T-13`, `V-09`), judul/metrik kartu ringkasan (`T-14`, `V-10`), serta tab aktif (`T-16`, `V-07`).
6. **Lengkapi metadata tipografi (P2)** — cek `fontName`/`fontSize` `74:1928`, `fontSize` `71:1612`/`71:1642`/`73:1823`, dan alignment 44 teks (`T-19`, `V-12`, `V-13`) di Figma.
7. **Rapikan copy/karakter (P2)** — verifikasi apakah newline awal, trailing space, dua spasi tanggal, dan leading `*` disengaja (`T-18`, `V-12`); uji hidden fill `#ffffff` pada target ekspor/implementasi.

### 11.4 Kesimpulan status audit

- **Audit metadata: lengkap** — seluruh **145 node** (1 root + 68 child langsung + 76 internal) berhasil dibaca; identitas frame, fungsi halaman, hierarki, 44 teks, warna, properti visual, geometri, dan kontras terhitung telah didokumentasikan. Total temuan metadata **19**.
- **Audit visual: belum lengkap** — belum ada pemeriksaan screenshot/render, sehingga **14 potensi visual** (`V-01`–`V-14`) serta dampak tampilan dari temuan `T-*` tetap berstatus potensi. Diperlukan verifikasi visual, terutama kelompok P1, sebelum desain dijadikan acuan final penyelarasan website.
- **Read-only**: tidak ada perubahan pada desain Figma, source code aplikasi, database, maupun commit Git. Dokumentasi audit disimpan di `docs/audit-figma/desktop-11.md`.
