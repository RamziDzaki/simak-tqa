# Audit Desain Figma — Halaman Dashboard Guru (`Desktop - 19`)

> Audit dilakukan **read-only** menggunakan FigCraft pada channel **`design-1`**.
> File: **TQA Darussalam (Copy)** · Page: **Page 1** · Frame: **Desktop - 19** (`107:71`) · Tanggal audit: 2026-12-21.
> Tidak ada perubahan pada desain Figma, source code aplikasi, database, maupun Git.
> Pembacaan menggunakan `get_mode`, `nodes(method: "get")`, `nodes(method: "get_batch")`, dan `nodes(method: "list")`; laporan disusun dari metadata FigCraft. Screenshot/render visual belum diperiksa.
> Pemetaan bagian laporan: **A** = §1–2, **B** = §3, **C** = §4–5, **D** = §5, **E** = §6, **F** = §7, **G** = §8, **H** = §9.1, **I** = §10, **J** = §9.2.
> Rujukan silang: `Desktop - 19` adalah **dashboard peran Guru** (lima menu sidebar) dan **pasangan peran Admin-nya adalah `Desktop - 2`** (Dashboard Admin). Ini **layar penuh yang berdiri sendiri**, bukan modal/state overlay dan bukan kembaran struktur. Satu-satunya pasangan kembar yang tercatat adalah **Desktop - 16 & Desktop - 17**.

## 0. Langkah 0 — Rekonsiliasi Daftar Frame Page 1

Koneksi FigCraft channel **`design-1`** aktif (`connected: true`, latensi **71 ms** pada `get_mode`). Dokumen **TQA Darussalam (Copy)**, `Page 1` memiliki **32 frame top-level** bernama `Desktop - *`; seluruhnya berukuran **1440 × 1024**.

| No | Nama Frame | Node ID | Ukuran | Status sebelum/setelah audit Desktop - 19 |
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
| 17 | Desktop - 19 | `107:71` | 1440×1024 | Diaudit di dokumen ini |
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
- Sudah diaudit sebelum dokumen ini: **16**.
- Setelah audit Desktop - 19: progres **17 dari 32 frame**.
- Frame berikutnya sesuai urutan Page 1: **Desktop - 21 (`111:369`)**.
- **Desktop - 8 dan Desktop - 12 tidak ditemukan**; **Desktop - 20** dan **Desktop - 26** juga tidak ditemukan.

## 1. Identitas Frame dan Status Koneksi FigCraft (A)

| Pemeriksaan | Hasil |
|---|---|
| Channel | `design-1` (`connected: true`) |
| Koneksi | Ping FigCraft `connected: true`, latensi **71 ms** |
| Dokumen | `TQA Darussalam (Copy)` |
| Page | `Page 1` |
| Node root | `107:71`, nama `Desktop - 19`, tipe `FRAME` |
| Posisi root di page | `x=1874`, `y=4615` |
| Ukuran root | `1440 × 1024 px` |
| Fill root | `#f9fafc`, visible, opacity 1 |
| Corner radius root | `0` |
| `clipsContent` root | `true` |
| Effects root | Tidak ada |
| `visible: false` | **0 node** |
| Hidden fill | **22 node** (`#ffffff`, `visible:false` pada 20 FRAME + 2 INSTANCE) |
| Jumlah child langsung | **22 node** (9 `TEXT` + 13 non-teks) |
| Total node unik | **130 node** = 1 root + 22 child langsung + **107 internal** |
| Kedalaman maksimum | Level 3 di bawah root |
| Distribusi kedalaman | depth 0 = 1; depth 1 = 22; depth 2 = 80; depth 3 = 27 |
| Node gagal diperoleh | **0 node** — seluruh 130 node berhasil dibaca |

Distribusi tipe seluruh 130 node:

| Tipe | Total | Root | Langsung root | Internal |
|---|---:|---:|---:|---:|
| `FRAME` | 24 | 1 | 8 | 15 |
| `TEXT` | 48 | 0 | 9 | 39 |
| `VECTOR` | 34 | 0 | 0 | 34 |
| `RECTANGLE` | 19 | 0 | 3 | 16 |
| `INSTANCE` | 2 | 0 | 1 | 1 |
| `GROUP` | 3 | 0 | 1 | 2 |
| **Total** | **130** | **1** | **22** | **107** |

- **0 node** `visible:false`; seluruh node visible true.
- **22 hidden fill** `#ffffff` (`visible:false` pada fill): 20 FRAME + 2 INSTANCE. ID lengkap: `107:74`, `107:114`, `107:118`, `107:122`, `107:124`, `336:722`, `108:210`, `108:212`, `107:126`, `107:128`, `107:133`, `107:135`, `107:149`, `107:148`, `336:727`, `107:73`, `107:75`, `107:80`, `107:86`, `142:2098`, `142:2108`, `111:402`.
- Tidak ada `layoutMode`, `constraints`, `reactions`, `boundVariables`, atau referensi style yang dikembalikan untuk node mana pun.

## 2. Fungsi dan Isi Halaman (A)

`Desktop - 19` adalah **dashboard Guru** pada panel aplikasi. Ini frame top-level penuh `1440×1024` dengan sidebar, topbar, area heading, tiga kartu statistik, dan tabel jadwal. Berdasarkan data:

- **Peran pengguna**: Guru — akun `Guru` / `wellyzahra@gmail.com` muncul di sidebar (`107:78`) dan topbar (`107:79`). Email yang sama juga dipakai `Admin` pada `Desktop - 2` (`15:408` "Admin wellyzahra@gmail.com").
- **Lima menu sidebar** (sesuai jumlah label menu): `Dashboard` (`107:85`), `Jadwal Mengajar` (`107:92`), `Absensi Guru` (`107:93`), `Kelola Nilai` (`107:95`), `Logout` (`107:96`). Menu aktif: **Dashboard**, ditandai highlight `107:83` `#2dd4c0` (345×71 di `(-9,330)`) di belakang label `107:85`.
- **Identitas halaman**: brand `TQA Darussalam` (`107:77`), heading `Dashboard Guru` / `Selamat datang, Guru...` (`107:153`), tanggal `Kamis, 15 Oktober  2026` (`107:174` di topbar; `107:173` di header tabel).
- **Tiga kartu statistik**:
  - `Jadwal Hari ini` (`107:154`) dengan nilai `2` (`107:176`) di atas `107:109`.
  - `Total Mata Pelajran` (`107:171`) dengan nilai `4` (`107:178`) di atas `108:206`.
  - `Jadwal yang sudah selesai` (`107:172`) dengan nilai `1` (`107:177`) di atas `108:208`.
  - Pasangan nilai ditentukan dari containment posisi, bukan urutan ID: `107:178` berada di kartu 2 dan `107:177` di kartu 3.
- **Tabel jadwal** `Frame 5` (`123:205`, 1102×542, global `389,417`): kartu putih `107:110`, baris header `107:188`, kolom `No`, `Waktu`, `Kelas`, `Ruangan`, `Mata Pelajaran`, `Status`, empat baris data, dan chip status `107:187`/`107:189`/`107:190`/`107:191`.
- **Tanpa modal, dropdown terbuka, empty/error/loading state, pagination, atau footer.** State UI statis default.
- **Bukan modal/state overlay**: ukurannya sama dengan lima frame Desktop lain (`Desktop - 1`, `2`, `3`, `6`, `36` = 1440×1024); memiliki sidebar, topbar, dan konten sendiri; tidak ada scrim penuh layar. Ia berbagi pola template dashboard dengan `Desktop - 2` (Admin): instance `qlementine-icons:user-16`, `akar-icons:bell`, `weui:arrow-outlined`, frame `icon-park-solid:round`, teks tanggal yang sama, kartu statistik, dan tabel jadwal.

**Verifikasi pengamatan manual di Figma (mencocokkan metadata):** root `1440×1024`; `107:171` teks "Total Mata Pelajran" Left **843**, Top **273**, 246×52; `107:79` Left **1152**, Top **26**, 218×79; seluruh isi tabel; dan 5 menu sidebar.

## 3. Struktur Layout dan Hierarki Node (B)

### 3.1 Fakta struktur

- Root `107:71` memiliki **22 child langsung**: 1 GROUP sidebar+garis, 5 elemen header/topbar, 14 elemen kartu statistik, 1 teks heading, dan 1 frame tabel.
- **Tidak ada wrapper halaman**; struktur mayoritas datar dan posisi diatur manual. Container utama adalah `Group 23` (`143:883`) dan `Frame 5` (`123:205`).
- **48 node `TEXT`**: 9 child langsung root + 39 internal.
- **`Group 23` (`143:883`)**: GROUP, global `(-22,-20)`, 1462×1110; total **33 node termasuk dirinya** (19 child langsung + 13 descendant). Direct child: 4 RECTANGLE, 6 FRAME, 7 TEXT, 1 INSTANCE, 1 VECTOR.
- **`Frame 5` (`123:205`)**: FRAME, global `(389,417)`, 1102×542, `clipsContent` tidak dikembalikan; total **47 node termasuk dirinya** (46 child langsung, seluruhnya leaf pada subsidi ini). Distribusi subtree: `FRAME` 3 (termasuk dirinya), `TEXT` 32, `RECTANGLE` 12.
- **2 INSTANCE**: `107:74` (ikon user topbar, 49×48, 2 child) dan `107:73` (ikon user sidebar, 61×55, 2 child), keduanya `qlementine-icons:user-16`.
- **3 GROUP**: `107:115` (26.67×33.33 di dalam bell `107:114`), `336:728` (46.28×47.95 di dalam ikon `107:149`), `143:883` (`Group 23`, 1462×1110).
- **22 hidden fill** `#ffffff` (20 FRAME + 2 INSTANCE).
- **Rantai terdalam** (depth 3), contoh: `107:71 → 107:122 → 336:722 → 359:128` (`andrsrxn:calendar-clock`).
- Tidak ada Auto Layout, constraints, reactions, atau boundVariables yang dikembalikan.

### 3.2 Pengelompokan konseptual node

| Kelompok | Child langsung root | Internal | Total node |
|---|---:|---:|---:|
| Root frame | 1 | 0 | 1 |
| Sidebar/nav termasuk `Group 23` | 1 | 32 | 33 |
| Topbar/header (user, akun, bell, panah, tanggal) | 5 | 6 | 11 |
| Kartu statistik (3 kartu + 5 ikon + 6 teks) | 14 | 23 | 37 |
| Teks heading | 1 | 0 | 1 |
| Tabel (`Frame 5` + turunan) | 1 | 46 | 47 |
| **Total** | **22** | **107** | **130** |

### 3.3 Pohon hierarki ringkas

```text
Desktop - 19 (107:71, FRAME 1440×1024, clipsContent:true, 22 child langsung)
├─ Group 23 (143:883, GROUP 1462×1110 at -22,-20; 19 child + 13 descendant):
│  107:72 RECT bg sidebar; 107:83 RECT highlight; 107:84 RECT garis 1082×2;
│  107:75 FRAME logo (→107:76 VECTOR); 107:82 RECT image; 107:73 INSTANCE user (+2);
│  107:80 FRAME hamburger; 7 TEXT menu/brand/akun;
│  107:86, 142:2098, 142:2108, 111:402 FRAME ikon; 142:2159 VECTOR ikon
├─ Topbar: 107:74 INSTANCE user (+2); 107:79 TEXT akun; 107:114 FRAME bell (→107:115 GROUP →2);
│  107:118 FRAME panah (→107:119 VECTOR); 107:174 TEXT tanggal
├─ Kartu statistik: 107:109 / 108:206 / 108:208 RECTANGLE;
│  107:122 / 108:210 / 107:126 / 107:133 / 107:149 FRAME ikon;
│  107:154 / 107:171 / 107:172 TEXT label; 107:176 / 107:177 / 107:178 TEXT nilai
├─ Heading: 107:153 TEXT
└─ Frame 5 (123:205, FRAME 1102×542):
   107:110 kartu putih; 107:188 header row; 6 header TEXT; 6 divider RECTANGLE;
   4 baris data (No/Waktu/Kelas/Ruangan/Mata Pelajaran/Status);
   4 chip status RECTANGLE + 4 teks status; 107:148 & 336:727 FRAME ikon
```

## 4. Inventaris Komponen Non-Teks (82 Node) (C)

> Seluruh **48 node `TEXT`** dirinci pada §5. Bagian ini memuat **82 node non-teks** = root 1 + 13 child langsung non-teks + 68 internal. Koordinat child langsung root dalam koordinat root; child `Frame 5` memakai rumus §7.

### 4.1 Sidebar/nav di dalam `Group 23` (bukan child langsung root)

| Node ID | Nama / Peran | Tipe | Posisi global | Ukuran | Properti / peran |
|---|---|---|---|---|---|
| `107:72` | Rectangle 104 | RECTANGLE | `(-22,-20)` | 380×1110 | background sidebar; keluar root 22/20/66 |
| `107:83` | Rectangle 18 | RECTANGLE | `(-9,330)` | 345×71 | fill `#2dd4c0`, highlight menu aktif |
| `107:84` | Rectangle 128 | RECTANGLE | `(358,115)` | 1082×2 | garis pembatas; berakhir tepat `x=1440` |
| `107:75` | icon-park-solid:round | FRAME | `(133,117)` | 69×69 | 1 child VECTOR `107:76` |
| `107:82` | image 6 | RECTANGLE | `(120,109)` | 98×63 | fill `IMAGE` |
| `107:73` | qlementine-icons:user-16 | INSTANCE | `(27,250)` | 61×55 | 2 child VECTOR |
| `107:80` | lucide:text-align-justify | FRAME | `(20,26)` | 54×54 | 1 child |
| `107:86` | boxicons:dashboard-alt-filled | FRAME | `(34,345)` | 46×46 | 4 child |
| `142:2098` | fluent:calendar-agenda-clock-16-regular | FRAME | `(33,410)` | 47×47 | 1 child |
| `142:2159` | Vector | VECTOR | `(41,485)` | 40×40 | ikon Absensi Guru |
| `142:2108` | carbon:report | FRAME | `(36,558)` | 45×45 | 2 child |
| `111:402` | basil:logout-solid | FRAME | `(39,626)` | 37×37 | 2 child |

Tujuh teks sidebar (`107:77`, `107:78`, `107:85`, `107:92`, `107:93`, `107:95`, `107:96`) dirinci di §5.

### 4.2 Child langsung root non-teks lainnya (13 total; sidebar `143:883` dihitung di §4.1)

| Node ID | Nama / Peran | Tipe | Posisi | Ukuran | Properti |
|---|---|---|---|---|---|
| `107:74` | Instance ikon user topbar | INSTANCE | `(1084,33)` | 49×48 | 2 child VECTOR; hidden fill |
| `107:114` | akar-icons:bell | FRAME | `(1010,38)` | 40×40 | 1 child `107:115` GROUP (26.67×33.33) |
| `107:118` | weui:arrow-outlined | FRAME | `(1425,48)` | 23×46 | 1 child VECTOR `107:119` |
| `107:109` | Kartu statistik 1 | RECTANGLE | `(398,247)` | 313×151 | DROP_SHADOW `#61b55c80` |
| `108:206` | Kartu statistik 2 | RECTANGLE | `(731,244)` | 313×151 | DROP_SHADOW `#61b55c80` |
| `108:208` | Kartu statistik 3 | RECTANGLE | `(1064,244)` | 313×151 | DROP_SHADOW `#61b55c80` |
| `107:122` | icon-park-solid:round | FRAME | `(398,273)` | 99×99 | 3 child |
| `108:210` | icon-park-solid:round | FRAME | `(742,278)` | 99×99 | 2 child |
| `107:126` | icon-park-solid:round | FRAME | `(388,125)` | 99×99 | 2 child; identik `107:133` |
| `107:133` | icon-park-solid:round | FRAME | `(388,125)` | 99×99 | 2 child; identik `107:126` |
| `107:149` | icon-park-solid:round | FRAME | `(1087,273)` | 99×99 | 2 child |
| `123:205` | Frame 5 | FRAME | `(389,417)` | 1102×542 | 46 child; fill array kosong |

### 4.3 Node internal non-teks utama

- **Ikon kartu statistik**: `107:122` berisi `107:124` FRAME 54.87×54.87 + `336:722` FRAME 70×70 (berisi `359:128` VECTOR 51×51); `108:210` berisi `108:212` FRAME 54.87×54.87 (berisi `107:151` VECTOR 48×48); `107:126` berisi `107:127` VECTOR + `107:128` FRAME 57×57 (4 child); `107:133` berisi `107:135` FRAME 57×57 (4 child); `107:149` berisi `336:728` GROUP 46.28×47.95.
- **`Frame 5` internal non-teks (14)**: 12 RECTANGLE (`107:110` kartu putih 1011×501; `107:180`–`107:185` divider 2 px; `107:187`/`107:189`/`107:190`/`107:191` chip) + 2 FRAME (`107:148` 36×36, `336:727` 24×24).
- **Rekap**: root 1 + child langsung non-teks 13 + internal non-teks 68 = **82 node non-teks**; ditambah 48 `TEXT` = **130 node**.

## 5. Tipografi dan Seluruh Teks (48 Node `TEXT`) (D)

### 5.1 Aturan global seluruh 48 teks

- **Font family**: **Poppins** pada 43 teks; **5 teks tidak mengembalikan `fontName`** (`107:153`, `140:1452`, `140:1454`, `140:1456`, `140:1458`).
- **Weight/style**: **33 SemiBold**, **10 Bold**, **5 tidak dikembalikan**.
- **Font size**: 18 (23), 19 (6), 20 (1), 21 (5), 24 (1), 25 (2), 32 (3); **tidak dikembalikan (7)**: `107:79`, `107:153`, `140:1452`, `140:1454`, `140:1456`, `140:1458`, `107:78`.
- **Line height**: `AUTO` untuk **48 teks**; `PIXELS` **0**.
- **Letter spacing**: `PERCENT 0` untuk **48 teks**.
- **Text auto resize**: `NONE` untuk **48 teks**.
- **Text truncation**: `DISABLED` dan `maxLines: null` pada node yang mengembalikan atribut ini (tidak ada nilai lain).
- **Alignment**: `textAlignHorizontal` dan `textAlignVertical` **tidak dikembalikan untuk seluruh 48 teks**.
- **Fill teks**: `#182433` (31), `#0c6b53` (8), `#ffffff` (7), `#465362` (1), `#ea4335` (1); seluruh teks visible, opacity 1.
- Bounding box adalah text box/line box metadata, **bukan** batas glyph aktual.
- Total karakter seluruh teks: **540**.

### 5.2 Seluruh teks (koordinat global root)

**Sidebar (7 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Bounding box (x,y; W×H) | Catatan |
|---:|---|---|---|---|---|
| 1 | `107:77` | `TQA Darussalam` | SemiBold 25; `#ffffff` | (88,192); 246×52 | brand |
| 2 | `107:78` | `Guru`<br>`wellyzahra@gmail.com` | SemiBold; size —; `#ffffff` | (108,244); 218×79 | akun sidebar |
| 3 | `107:85` | `Dashboard` | SemiBold 21; `#ffffff` | (120,351); 246×52 | menu aktif |
| 4 | `107:92` | `Jadwal Mengajar` | SemiBold 21; `#ffffff` | (110,422); 246×52 | menu |
| 5 | `107:93` | `Absensi Guru` | SemiBold 21; `#ffffff` | (112,491); 246×52 | menu |
| 6 | `107:95` | `Kelola Nilai` | SemiBold 21; `#ffffff` | (110,564); 246×52 | menu |
| 7 | `107:96` | `Logout` | SemiBold 21; `#ffffff` | (110,630); 246×52 | menu |

**Topbar dan heading (3 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Bounding box (x,y; W×H) | Catatan |
|---:|---|---|---|---|---|
| 8 | `107:79` | `Guru`<br>`wellyzahra@gmail.com` | SemiBold; size —; `#182433` | (1152,26); 218×79 | akun topbar |
| 9 | `107:174` | `Kamis, 15 Oktober  2026` | SemiBold 24; `#182433` | (393,47); 297×38 | dua spasi |
| 10 | `107:153` | `Dashboard Guru`<br>`Selamat datang, Guru...` | font/size —; `#182433` | (497,135); 487×64 | elipsis literal |

**Kartu statistik (6 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Bounding box (x,y; W×H) | Catatan |
|---:|---|---|---|---|---|
| 11 | `107:154` | `Jadwal Hari ini` | SemiBold 18; `#182433` | (520,278); 246×52 | label kartu 1 |
| 12 | `107:171` | `Total Mata Pelajran` | SemiBold 18; `#182433` | (843,273); 246×52 | typo; kartu 2 |
| 13 | `107:172` | `Jadwal yang sudah selesai` + newline | SemiBold 18; `#182433` | (1145,264); 246×52 | kartu 3 |
| 14 | `107:176` | `2` | Bold 32; `#182433` | (569,310); 69×46 | nilai kartu 1 |
| 15 | `107:177` | `1` | Bold 32; `#182433` | (1257,322); 69×46 | nilai kartu 3 |
| 16 | `107:178` | `4` + newline | Bold 32; `#182433` | (915,316); 69×46 | nilai kartu 2 |

**Tabel `Frame 5` (32 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Bounding box (x,y; W×H) | Catatan |
|---:|---|---|---|---|---|
| 17 | `107:186` | `Jadwal Hari ini` | Bold 25; `#182433` | (418,485); 246×52 | judul tabel |
| 18 | `107:173` | `Kamis, 15 Oktober  2026` | SemiBold 20; `#182433` | (1137,485); 307×52 | dua spasi |
| 19 | `107:199` | `No` | Bold 19; `#0c6b53` | (427,557); 152×52 | header |
| 20 | `107:196` | `Waktu` | Bold 19; `#0c6b53` | (519,558); 120×52 | header |
| 21 | `107:197` | `Kelas` | Bold 19; `#0c6b53` | (664,557); 120×52 | header |
| 22 | `140:1450` | `Ruangan` | Bold 19; `#0c6b53` | (847,557); 120×52 | header |
| 23 | `107:198` | `Mata Pelajaran` | Bold 19; `#0c6b53` | (1011,558); 152×52 | header |
| 24 | `107:200` | `Status` | Bold 19; `#0c6b53` | (1234,562); 152×52 | header |
| 25 | `108:215` | `1` | SemiBold 18; `#182433` | (439,643); 28×52 | baris 1 |
| 26 | `107:155` | `14.00 - 16.00` | SemiBold 18; `#182433` | (501,646); 246×52 | baris 1 |
| 27 | `107:156` | `MUBTADI’` | SemiBold 18; `#182433` | (651,643); 246×52 | baris 1; U+2019 |
| 28 | `140:1452` | `R1`<br>`(Dalam Masjid)` | font/size —; `#182433` | (835,634); 128×34 | baris 1; U+000A |
| 29 | `107:157` | `Tafsir` | SemiBold 18; `#182433` | (1028,646); 246×52 | baris 1 |
| 30 | `107:192` | `Berlangsung` | SemiBold 18; `#0c6b53` | (1221,639); 246×52 | baris 1 |
| 31 | `108:217` | `2` | SemiBold 18; `#182433` | (439,721); 28×52 | baris 2 |
| 32 | `107:168` | `13.00 - 16.00` | SemiBold 18; `#182433` | (501,724); 246×52 | baris 2 |
| 33 | `107:165` | `MUTAWASSIT A` | SemiBold 18; `#182433` | (651,722); 246×52 | baris 2 |
| 34 | `140:1454` | `R1`<br>`(Dalam Masjid)` | font/size —; `#182433` | (836,709); 128×34 | baris 2; U+000A |
| 35 | `107:162` | `Tahsin` | SemiBold 18; `#182433` | (1028,727); 246×52 | baris 2 |
| 36 | `107:193` | `Berlangsung` | SemiBold 18; `#0c6b53` | (1224,724); 246×52 | baris 2 |
| 37 | `108:219` | `3` | SemiBold 18; `#182433` | (439,802); 28×52 | baris 3 |
| 38 | `107:169` | `13.00 - 16.00` | SemiBold 18; `#182433` | (501,803); 246×52 | baris 3 |
| 39 | `107:167` | `MUTQIN` | SemiBold 18; `#182433` | (651,803); 246×52 | baris 3 |
| 40 | `140:1456` | `R1`<br>`(Dalam Masjid)` | font/size —; `#182433` | (838,790); 128×34 | baris 3; U+000A |
| 41 | `107:163` | `Tahfiz` | SemiBold 18; `#182433` | (1030,804); 246×52 | baris 3 |
| 42 | `107:194` | `Belum` | SemiBold 18; `#ea4335` | (1245,801); 246×52 | baris 3 |
| 43 | `108:221` | `4` | SemiBold 18; `#182433` | (439,878); 28×52 | baris 4 |
| 44 | `107:170` | `13.00 - 16.00` | SemiBold 18; `#182433` | (501,885); 246×52 | baris 4 |
| 45 | `107:166` | `MUTAWASSIT B` | SemiBold 18; `#182433` | (651,885); 246×52 | baris 4 |
| 46 | `140:1458` | `R1`<br>`(Dalam Masjid)` | font/size —; `#182433` | (844,869); 128×34 | baris 4; U+000A |
| 47 | `107:164` | `Tahfiz` | SemiBold 18; `#182433` | (1033,879); 132×52 | baris 4; lebar 132 |
| 48 | `107:195` | `Selesai` | SemiBold 18; `#465362` | (1245,880); 246×52 | baris 4 |

### 5.3 Catatan tipografi dan copy (fakta metadata)

- Dua teks `Bold 25/20` di tabel (`107:186`, `107:173`); header kolom `Bold 19`; nilai kartu `Bold 32`.
- Lima teks tanpa `fontName`: heading `107:153` dan empat `R1 (Dalam Masjid)` (`140:1452`–`140:1458`).
- Tujuh teks tanpa `fontSize`: `107:79`, `107:78`, `107:153`, dan empat `R1`.
- `textAutoResize: NONE` untuk seluruh 48 teks; tidak ada teks yang tumbuh otomatis.
- Anomali copy: `Total Mata Pelajran` (`107:171`), dua spasi pada `107:173`/`107:174`, newline akhir pada `107:172` dan `107:178`, U+2019 pada `107:156`, U+000A (bukan U+2028) pada keempat `R1`.
- Karena seluruh `textAlign*` tidak dikembalikan, kecukupan ruang dan posisi glyph aktual belum dapat dipastikan tanpa render.

## 6. Warna dan Seluruh Properti Visual (E)

### 6.1 Fill dan palet warna

| Warna / tipe fill | Jumlah entri fill | Penggunaan utama |
|---|---:|---|
| `#ffffff` **visible** | 12 | kartu tabel, chip, teks sidebar, elemen putih lain |
| `#ffffff` **hidden** | 22 | 20 FRAME + 2 INSTANCE dengan fill `visible:false` |
| `#182433` | 31 | teks utama |
| `#0c6b53` | 11 | header tabel, status Berlangsung, teks hijau |
| `#e9edf0` | 6 | 6 divider tabel |
| `#e5f4f1` | 5 | elemen hijau muda |
| `#465362` | 2 | teks Selesai dan satu elemen lain |
| `#ecfff2` | 2 | chip Berlangsung |
| `#f9fafc` | 1 | background root |
| `#f1f7f5` | 1 | baris header tabel |
| `#fee2e2` | 1 | chip Belum |
| `#eef1f4` | 1 | chip Selesai |
| `#ea4335` | 1 | teks Belum |
| `#2dd4c0` | 1 | highlight menu aktif (`107:83`) |
| `#dce2e7` | 1 | stroke/elemen abu |
| `IMAGE` | 1 | `107:82` (logo image); isi tidak tersedia |
| **Total** | **99** | **98 fill solid + 1 IMAGE** |

Catatan:
- **22 hidden fill** seluruhnya `#ffffff`; ini status properti fill, bukan node `visible:false`.
- Tidak ada node `visible:false`.
- `#2dd4c0` adalah bagian palet utama (highlight menu aktif), bukan warna di luar palet.
- Warna di luar palet utama yang tetap perlu ditandai: `#ea4335` (Belum) dan `#465362` (Selesai), ditambah tint netral `#e5f4f1`, `#e9edf0`, `#ecfff2`, `#f1f7f5`, `#fee2e2`, `#eef1f4`, `#dce2e7` dan shadow `#61b55c80`.

### 6.2 Stroke, radius, shadow, dan effects

- **Stroke**: **0 node** memiliki `strokes`; tidak ada warna/weight stroke yang dapat dilaporkan. `107:71` dan node teks membawa `strokeWeight: 1` tanpa warna stroke.
- **Radius**: **130 node** = `0` (38) + `5` (10) + `10` (4) + **tanpa atribut** (78). Tidak ada `rectangleCornerRadii`.
- **Shadow**: `DROP_SHADOW`, radius `4`, warna `#61b55c80`, opacity `0.5`, offset `(0,4)` pada **4 node**: `107:109`, `108:206`, `108:208`, `107:110`.
- **Opacity non-1**: **0 node**. Satu-satunya nilai `0.5` adalah opacity effect drop shadow.
- **Effects lain**: tidak ada `BACKGROUND_BLUR`.
- Tidak ada `layoutMode`/Auto Layout, `constraints`, `reactions`, `boundVariables`, atau referensi style yang dikembalikan.

### 6.3 Kontras terhitung dari HEX metadata

Kontras dihitung dari HEX metadata, **bukan** hasil pengamatan render. Ambang: AA normal 4.5:1; AA large 3:1; AAA normal 7:1.

| Pasangan | Rasio | Konteks |
|---|---:|---|
| `#ea4335` / `#fee2e2` | **3.21:1** | teks `Belum` `107:194` di chip `107:190` — **GAGAL AA** untuk 18px SemiBold (bukan teks besar WCAG) |
| `#ffffff` / `#2dd4c0` | **1.86:1** | teks/menu aktif `107:85` di highlight `107:83` — **GAGAL** 3:1/4.5:1 |
| `#0c6b53` / `#ecfff2` | 6.21:1 | `Berlangsung` `107:192`/`107:193` di chip `107:187`/`107:189` |
| `#0c6b53` / `#f1f7f5` | 5.97:1 | header tabel `107:196`–`107:200`, `140:1450` di baris `107:188` |
| `#465362` / `#eef1f4` | 6.93:1 | `Selesai` `107:195` di chip `107:191` |
| `#ffffff` / `#0c6b53` | 6.47:1 | pasangan teks putih / hijau |
| `#182433` / `#ffffff` | 15.68:1 | teks body tabel di kartu putih `107:110` |

Dua pasangan yang gagal: highlight menu aktif (P1) dan teks Belum (P2).

## 7. Posisi, Ukuran, Alignment, dan Overflow (F)

Semua koordinat adalah koordinat global relatif root `1440×1024` (`0,0` = pojok kiri atas `107:71`). Child GROUP dihitung terhadap frame ancestor terdekat; child `Frame 5` memakai rumus konversi:

> **Posisi global `Frame 5` `123:205` = (389, 417).**
> **Rumus child Frame 5: `global = (389 + child.x, 417 + child.y)`.**

### 7.1 Anchor utama dan jarak

| Elemen | Bounds |
|---|---|
| Root | `0..1440 × 0..1024` |
| Sidebar `107:72` | `-22..358 × -20..1090` |
| Highlight `107:83` | `-9..336 × 330..401` |
| Label Dashboard `107:85` | `120..366 × 351..403` |
| Garis `107:84` | `358..1440 × 115..117` |
| Frame logo `107:75` | `133..202 × 117..186` |
| Image logo `107:82` | `120..218 × 109..172` |
| Vector logo `107:76` | `138.75..196.25 × 122.75..180.25` |
| Tanggal `107:174` | `393..690 × 47..85` |
| Akun topbar `107:79` | `1152..1370 × 26..105` |
| Instance user topbar `107:74` | `1084..1133 × 33..81` |
| Bell `107:114` | `1010..1050 × 38..78` |
| Arrow topbar frame `107:118` | `1425..1448 × 48..94` |
| Arrow topbar vector `107:119` | `1443.37..1457.05 × 83.44..108.3` |
| Heading text `107:153` | `497..984 × 135..199` |
| Frame `107:126`/`107:133` | `388..487 × 125..224` |
| Kartu 1 `107:109` | `398..711 × 247..398` |
| Kartu 2 `108:206` | `731..1044 × 244..395` |
| Kartu 3 `108:208` | `1064..1377 × 244..395` |
| `Frame 5` `123:205` | `389..1491 × 417..959` |
| Kartu putih `107:110` | `389..1400 × 458..959` |
| Baris header `107:188` | `389..1400 × 539..616` |
| Divider `107:180`–`107:185` | `389..1400 × 537..933` |

### 7.2 Sidebar dan topbar

- **Sidebar**: `107:72` (`-22..358 × -20..1090`) keluar root kiri **22 px**, atas **20 px**, bawah **66 px**. Highlight `107:83` keluar kiri **9 px**.
- **Label aktif `Dashboard` `107:85`**: `120..366 × 351..403`; melewati kanan highlight (`336`) **30 px** dan bawah highlight (`401`) **2 px**; pusat label `(243,377)` vs pusat highlight `(163.5,365.5)` → **dx 79.5, dy 11.5**.
- **Pitch 5 label menu**: y `351/422/491/564/630` → **71/69/73/66 px** (rentang 66–73).
- **Ikon menu**: ukuran `46/47/40/45/37 px`; pusat x `57/56.5/61/58.5/57.5` (rentang **4.5 px**); ikon berada `9–14.5 px` di atas pusat teks.
- **Topbar**: pusat y `57` (user) / `65.5` (akun) / `58` (bell) / `71` (panah) / `66` (tanggal) → rentang **14 px**.
- **Panah topbar**: frame `23×46` di `(1425,48)` → kanan `1448` (keluar root **8 px**); vector `13.67×24.86` di `(1443.37,83.44)` → kanan `1457.05`, bawah `108.3`; overflow frame **9.05 px kanan / 14.3 px bawah**, keluar root kanan **17.05 px**.

### 7.3 Heading, logo, dan kartu statistik

- **Heading `107:153`**: `497..984 × 135..199`.
- **Frame `107:126` dan `107:133`**: keduanya `388..487 × 125..224` (99×99), visible, identik; irisan **99×99 = 9801 px²**; selisih pusat `(0,0)`. Child `107:128`/`107:135` juga identik `409..466 × 146..203` (57×57, irisan 57×57). Frame tidak beririsan x dengan heading (kanan frame `487`, kiri heading `497`, jarak **10 px**); irisan y **64 px**.
- **Logo**: frame `69×69` `133..202 × 117..186`; image `98×63` `120..218 × 109..172`; irisan image–frame **69×55 px**. Image melebihi frame kiri **13**, atas **8**, kanan **16**; frame melebihi bawah image **14 px**. Vector `57.5×57.5` `138.75..196.25 × 122.75..180.25`: di dalam frame (sisa 5.75 tiap sisi), irisan image **57.5×49.25**, melewati bawah image **8.25 px**.
- **Kartu**: bounds di §7.1; jarak antarkartu **20 px** dan **20 px**; kartu 1 `y=247` vs kartu 2/3 `y=244` (selisih **3 px**).
- **Ikon kartu 99×99**: offset `(0,26)` (`107:122`), `(11,34)` (`108:210`), `(23,29)` (`107:149`).
- **Label kartu overflow kanan**: `107:154` **55 px**, `107:171` **45 px**, `107:172` **14 px**.
- **Label–nilai (pasangan posisional)**: `107:154`↔`107:176` selisih pusat `(39.5,-29)`, overlap **69×20**; `107:171`↔`107:178` `(16.5,-40)`, overlap **69×9**; `107:172`↔`107:177` `(-23.5,-55)`, overlap **0×0**.

### 7.4 Tabel

- **Container**: `Frame 5` `389..1491 × 417..959`; kartu `107:110` `389..1400 × 458..959`. `Frame 5` melebihi kartu **91 px kanan** dan **41 px atas**; melebihi root **51 px kanan**. `Frame 5` fill kosong.
- **Header row `107:188`**: `389..1400 × 539..616` (1011×77).
- **6 header kolom**: seluruhnya di dalam header row. Bbox overlap: `107:199`×`107:196` = **60×51 px**; pasangan lain `0`.
- **Divider**: 6 node (`107:180`–`107:185`), y `537..933`, lebar **1011** (`107:180`,`107:181`) vs **1000** (`107:182`–`107:185`); semuanya di dalam kartu dan root.
- **Pitch baris** dari divider: **79/79/79/79/78 px**.
- **Pusat x header vs data** (selisih header − baris 1–4):
  - `No`: 503 vs 453 → **+50** semua.
  - `Waktu`: 579 vs 624 → **-45** semua.
  - `Kelas`: 724 vs 774 → **-50** semua.
  - `Ruangan`: 907 vs `899/900/902/908` → **+8/+7/+5/-1**.
  - `Mata Pelajaran`: 1087 vs `1151/1151/1153/1099` → **-64/-64/-66/-12**.
  - `Status`: 1310 vs `1344/1347/1368/1368` → **-34/-37/-58/-58**.
- **Chip vs teks status**:

| Chip | Teks | Overflow teks (kanan, bawah) | Selisih pusat (dx, dy) |
|---|---|---|---|
| `107:187` | `107:192` | 83, 7 | 70.5, 10 |
| `107:189` | `107:193` | 84, 11 | 71.5, 14 |
| `107:190` | `107:194` | 105, 9 | 92.5, 12 |
| `107:191` | `107:195` | 105, 10 | 92.5, 13 |

- **Lebar box teks**: `Ruangan` **128** (semua baris) vs body lain **246**; `Mata Pelajaran` header **152**, body **246** kecuali `107:164` `Tahfiz` baris 4 = **132**; `No` = **28**.

### 7.5 Overlap, overflow, dan clipping

| Node | Fakta geometri |
|---|---|
| `107:72`, `107:83` | Sidebar keluar root 22/20/66; highlight keluar kiri 9; root clip true |
| `107:85` vs `107:83` | Label lewat kanan highlight 30 px, bawah 2 px; pusat dx 79.5, dy 11.5 |
| `107:118`, `107:119` | Frame keluar root 8 px; vector keluar frame 9.05/14.3 px dan root 17.05 px |
| `107:82`, `107:75`, `107:76` | Image–frame overlap 69×55; vector–image overlap 57.5×49.25 |
| `107:126` vs `107:133` | Identik dan bertumpuk 99×99 = 9801 px² |
| `107:154`/`107:171`/`107:172` vs kartu | Label keluar kartu 55/45/14 px ke kanan |
| `123:205` vs `107:110` | Frame 5 lebih lebar 91 px dan lebih tinggi 41 px di atas kartu |
| `107:199` vs `107:196` | Overlap bbox header 60×51 px |
| Teks status vs chip | Overflow kanan 83/84/105/105 px; bawah 7/11/9/10 px |

Overlap/overflow di atas adalah **geometri bounding box metadata**, bukan bukti glyph sudah bertabrakan/terpotong. Verifikasi render diperlukan.

### 7.6 Alignment yang relatif baik

- Tiga kartu statistik berjarak tetap **20 px** secara horizontal.
- Seluruh 6 header kolom berada di dalam baris header (overflow 0).
- Enam divider seluruhnya berada di dalam kartu putih dan root.
- `Frame 5` dan kartu putih `107:110` sama-sama mulai di `x=389`.
- Tepi kanan sidebar `358`; tanggal dimulai `393` → jarak **35 px**.
- Konten tabel berakhir `y=959`; root `1024` → **65 px** ruang bawah.
- Kartu putih berakhir `x=1400`; root `1440` → **40 px** ruang kanan.
- Root `clipsContent:true`.

## 8. Temuan Terkonfirmasi dari Metadata (21 Temuan) (G)

Seluruh overlap/overflow di bawah adalah **geometri bounding box metadata**, bukan bukti glyph bertabrakan atau tampilan terpotong. Total temuan metadata **Desktop - 19 = 21** (`T-01`–`T-21`; **P1 = 1, P2 = 8, P3 = 12**); setiap temuan memiliki padanan potensi visual `V-01`–`V-21` di §9.1.

**Konfirmasi 10 pola sistemik** (pola yang tidak ada ditulis tanpa ID):

| Pola | Ada? | Node ID / angka | Prioritas |
|---|---|---|---|
| 1. Panah topbar ter-clip | **ADA** (T-01) | `107:118`/`107:119`; frame keluar root 8 px, vector keluar frame 9.05/14.3 px | P2 |
| 2. Highlight menu aktif 1.86:1 | **ADA** (T-02) | `107:83`/`107:85`; #2DD4C0, rasio 1.86:1 | P1 |
| 3. Sidebar/highlight keluar root | **ADA** (T-03) | `107:72` kiri 22/atas 20/bawah 66; `107:83` kiri 9 | P2 |
| 4. Ikon sidebar tidak seragam | **ADA** (T-04) | ukuran 46/47/40/45/37; pusat x rentang 4.5; pitch 66–73 | P3 |
| 5. Hidden fill putih | **ADA** (T-05) | 22 node | P3 |
| 6. Logo image + frame overlap | **ADA** (T-06) | `107:75`/`107:82`/`107:76`; overlap 69×55 | P3 |
| 7. Topbar tidak sejajar vertikal | **ADA** (T-07) | pusat y 57–71, rentang 14 | P3 |
| 8. Vector panah melewati frame induk | **ADA** (T-08) | `107:119`; 9.05 kanan / 14.3 bawah | P2 |
| 9. Divider tabel keluar kartu | **TIDAK** | 6 divider `107:180`–`107:185` semua di dalam kartu `107:110` dan root | — |
| 10. Pagination kotak duplikat/kosong | **TIDAK** | 0 node pagination dari 130 node | — |

| ID | Prioritas | Temuan terkonfirmasi | Bukti Node ID dan angka | Dampak / alasan prioritas |
|---|---|---|---|---|
| **T-01** | **P2** | Panah topbar keluar frame dan root. *(pola sistemik)* | `107:118` 23×46 di `(1425,48)` → kanan 1448, keluar root **8 px**; `107:119` 13.67×24.86 di `(1443.37,83.44)` → keluar frame **9.05 px kanan / 14.3 px bawah**, keluar root **17.05 px kanan**. | Panah berpotensi terpotong; P2 karena offset kecil namun mengenai clipping ganda. |
| **T-02** | **P1** | Highlight menu aktif 1.86:1. *(pola sistemik)* | `107:83` #2DD4C0 345×71; `107:85` putih 246×52; rasio **1.86:1**; pusat dx 79.5/dy 11.5. | Navigasi utama berpotensi sulit dibaca; gagal ambang kontras. |
| **T-03** | **P2** | Sidebar dan highlight keluar root. *(pola sistemik)* | `107:72` `-22..358 × -20..1090` → kiri **22**, atas **20**, bawah **66**; `107:83` `-9..336` → kiri **9**; root clip true. | Bleed berpotensi ter-clip; P2 karena dekoratif dan belum tentu mengurangi informasi. |
| **T-04** | **P3** | Ikon/label sidebar tidak seragam. *(pola sistemik)* | Ukuran `46/47/40/45/37`; pusat x `57/56.5/61/58.5/57.5` (rentang **4.5**); pitch label **71/69/73/66**; dy ikon-teks `-9/-14.5/-12/-9.5/-11.5`. | Kosmetik; tidak mengubah isi. |
| **T-05** | **P3** | 22 hidden fill `#ffffff`. *(pola sistemik)* | 20 FRAME + 2 INSTANCE (ID di §1). | Berpotensi menjadi kotak putih saat render/ekspor; P3. |
| **T-06** | **P3** | Logo image dan frame/vector beririsan. *(pola sistemik)* | Frame `107:75` 69×69; image `107:82` 98×63; overlap **69×55**; vector `107:76` 57.5×57.5 overlap image **57.5×49.25**; image melebihi frame 13/8/16, frame melebihi bawah image 14. | Area logo dekoratif; P3. |
| **T-07** | **P3** | Topbar tidak sejajar vertikal. *(pola sistemik)* | Pusat y `57/65.5/58/71/66` untuk `107:74/107:79/107:114/107:118/107:174`; rentang **14**. | Selisih optis; P3. |
| **T-08** | **P2** | Vector panah melewati frame induk. *(pola sistemik)* | `107:119` vs `107:118`: **9.05 px kanan / 14.3 px bawah**. | Berpotensi ter-clip; P2. |
| **T-09** | **P2** | Isi kartu statistik tidak konsisten dengan tabel. | `107:176` "2" (Jadwal Hari ini) vs **4** baris; `107:178` "4" (Total Mata Pelajran) vs **3** mapel unik (`107:157`, `107:162`, `107:163`/`107:164`); `107:177` "1" vs **1** Selesai. Rujuk J.3. | Informasi dashboard berpotensi menyesatkan; P2. |
| **T-10** | **P3** | Palet status berbeda dari halaman admin. | Frame ini: `107:187` #ECFFF2 + `107:192` #0C6B53; `107:190` #FEE2E2 + `107:194` #EA4335; `107:191` #EEF1F4 + `107:195` #465362. Admin (Desktop - 10/16/18): #E6F8EC/#096147 dan #FEE2E2/#A51F23. | Inkonsistensi token lintas layar; P3. |
| **T-11** | **P2** | Kontras teks `Belum` 3.21:1. | `107:194` #EA4335 di chip `107:190` #FEE2E2 = **3.21:1**; 18px SemiBold **bukan** teks besar WCAG → **gagal AA**. | Keterbacaan status; P2. |
| **T-12** | **P3** | Frame `107:126` dan `107:133` identik dan bertumpuk. | Keduanya 99×99 di `(388,125)`, visible; child bernama sama; overlap **9801 px²**; child `107:128`/`107:135` juga identik 57×57 di `(409,146)`. | Duplikasi node; P3. |
| **T-13** | **P2** | Label kartu melewati kartu. | `107:154` +55, `107:171` +45, `107:172` +14 px kanan vs `107:109`/`108:206`/`108:208`. Pengamatan manual: label tampak di dalam kartu → overflow kemungkinan tidak terlihat; perlu render. | Layout kartu berisiko; P2. |
| **T-14** | **P3** | Posisi ikon kartu tidak seragam. | Offset `(0,26)`, `(11,34)`, `(23,29)`; kartu y `247/244/244`. | Kosmetik; P3. |
| **T-15** | **P3** | `Frame 5` melebihi kartu dan root. | `123:205` `389..1491 × 417..959` vs root 1440 → **51 px kanan**; vs `107:110` `389..1400 × 458..959` → **91 px kanan, 41 px atas**; `Frame 5` fills kosong. | Area kosong tanpa latar di kanan; seluruh isi tetap di dalam root; P3. |
| **T-16** | **P3** | Pusat bbox header kolom beda dari data. | `No +50`, `Waktu -45`, `Kelas -50`, `Ruangan +8…-1`, `Mata Pelajaran -64…-12`, `Status -34…-58`. `textAlign` tidak tersedia; murni geometri. | Belum tentu tampak tidak sejajar; P3. |
| **T-17** | **P2** | Text box status melewati chip. | Overflow kanan **83/84/105/105**, bawah **7/11/9/10**; pusat dx `70.5/71.5/92.5/92.5`. Pengamatan manual: status tampak di dalam chip → perlu render. | Berulang di 4 baris; P2. |
| **T-18** | **P3** | Overlap bbox header `No` dan `Waktu`. | `107:199` × `107:196` = **60×51 px**. | Kemungkinan glyph tidak bertabrakan; P3. |
| **T-19** | **P3** | Lebar box teks tidak konsisten. | Ruangan **128** vs body lain **246**; Mapel header **152**; `107:164` **132**; `No` **28**. | Layout metadata; P3. |
| **T-20** | **P3** | Divider tidak konsisten. | `107:180`/`107:181` lebar **1011** di x=389; `107:182`–`107:185` lebar **1000** di x=394/397. | Selisih kecil; P3. |
| **T-21** | **P2** | Label menu aktif melewati highlight. | `107:85` `120..366 × 351..403` vs `107:83` `-9..336 × 330..401` → kanan **30 px**, bawah **2 px**; pusat dx **79.5**, dy **11.5**. | Highlight berpotensi tidak melingkupi label; P2. |

## 9. Potensi Masalah Visual dan Konfirmasi Konten (H, J)

### 9.1 Potensi Masalah Visual yang Belum Diverifikasi (21 Potensi) (H)

> Seluruh butir adalah potensi dari metadata/geometri bounding box, **bukan** hasil inspeksi render. Bounding box teks adalah line box, bukan batas glyph. Pengamatan manual di Figma: teks status tampak berada di dalam chip dan label kartu tampak di dalam kartu; overflow bbox pada T-17 dan T-13 **kemungkinan tidak terlihat** dan tetap perlu render.

| ID | Padanan | Prioritas | Potensi masalah visual | Bukti/rujukan | Belum terverifikasi karena |
|---|---|---|---|---|---|
| **V-01** | T-01 | **P2** | Panah topbar tampak terpotong/hilang. | Frame keluar root 8 px; vector keluar frame 9.05/14.3 px, root 17.05 px. | Clipping piksel dan render belum diperiksa. |
| **V-02** | T-02 | **P1** | Label `Dashboard` pada highlight teal tampak pudar. | Putih/#2DD4C0 = **1.86:1**; `107:83`/`107:85`. | Render aktual dan posisi glyph belum diperiksa. |
| **V-03** | T-03 | **P2** | Tepi kiri/atas/bawah sidebar dan kiri highlight tampak terpotong. | Sidebar keluar 22/20/66 px; highlight 9 px; root clip true. | Bleed mungkin disengaja; render belum dilihat. |
| **V-04** | T-04 | **P3** | Ikon/label sidebar tampak tidak membentuk kolom/ritme seragam. | Ukuran 46/47/40/45/37; pusat x rentang 4.5; pitch 66–73. | Kesejajaran optis dan glyph aktual belum diperiksa. |
| **V-05** | T-05 | **P3** | 22 hidden fill putih berpotensi muncul sebagai kotak putih saat render atau ekspor; belum terverifikasi. | 22 node fill `#ffffff` `visible:false` (20 FRAME + 2 INSTANCE). | Perilaku renderer terhadap fill `visible:false` belum diuji. |
| **V-06** | T-06 | **P3** | Logo tampak ganda/bergeser. | Image–frame overlap 69×55; vector–image 57.5×49.25; image melebihi frame 13/8/16. | Isi `IMAGE` dan komposisi logo belum dapat dipastikan. |
| **V-07** | T-07 | **P3** | Item topbar tampak tidak sejajar vertikal; panah paling rendah. | Pusat y 57–71, rentang 14. | Persepsi optis dan render belum diperiksa. |
| **V-08** | T-08 | **P2** | Vector panah tampak keluar/terpotong. | Overshoot 9.05/14.3 px pada frame 23×46. | Clipping vector belum diperiksa. |
| **V-09** | T-09 | **P2** | Angka kartu statistik tampak tidak konsisten dengan tabel. | 2 vs 4 baris; 4 vs 3 mapel unik; rujuk J.3. | Ini inkonsistensi data, bukan visual murni; konteks desain belum dikonfirmasi. |
| **V-10** | T-10 | **P3** | Palet status tampak berbeda dari halaman admin. | #ECFFF2/#0C6B53 vs #E6F8EC/#096147; #FEE2E2/#EA4335 vs #FEE2E2/#A51F23. | Perbandingan render lintas layar belum dilakukan. |
| **V-11** | T-11 | **P2** | Teks `Belum` tampak sulit dibaca. | #EA4335/#FEE2E2 = **3.21:1**. | Persepsi keterbacaan butuh render. |
| **V-12** | T-12 | **P3** | Dua frame identik bertumpuk; secara visual mungkin tidak terlihat. | 99×99 overlap 9801 px²; child identik. | Perlu render untuk memastikan tidak ada perbedaan. |
| **V-13** | T-13 | **P2** | Label kartu tampak keluar kartu. | Overflow kanan 55/45/14 px. | Pengamatan manual: label tampak di dalam; `textAlign`/glyph extents tidak tersedia. |
| **V-14** | T-14 | **P3** | Ikon kartu tampak tidak seragam posisinya. | Offset (0,26)/(11,34)/(23,29). | Render belum diperiksa. |
| **V-15** | T-15 | **P3** | Area kanan `Frame 5` tampak kosong/berlebih. | Frame 5 melebihi kartu 91 px kanan/41 px atas dan root 51 px kanan; fills kosong. | Seluruh isi tetap di dalam root; render belum diperiksa. |
| **V-16** | T-16 | **P3** | Header kolom tampak tidak sejajar dengan data. | Selisih pusat x +50/-45/-50/+8…-1/-64…-12/-34…-58. | `textAlign` tidak tersedia; header mungkin sengaja left-aligned. |
| **V-17** | T-17 | **P2** | Teks status tampak keluar chip. | Overflow kanan 83–105 px, bawah 7–11 px. | Pengamatan manual: teks tampak di dalam chip; bbox overflow kemungkinan tidak terlihat → perlu render. |
| **V-18** | T-18 | **P3** | Header `No` dan `Waktu` bbox bertumpuk. | 60×51 px. | Bukan bukti glyph bertabrakan; perlu render. |
| **V-19** | T-19 | **P3** | Lebar box teks berbeda memengaruhi alignment. | Ruangan 128; Mapel 152/132; body lain 246; No 28. | `textAlign` tidak tersedia. |
| **V-20** | T-20 | **P3** | Divider tampak tidak rata. | Lebar 1011 vs 1000; x 389 vs 394/397. | Render belum diperiksa. |
| **V-21** | T-21 | **P2** | Label `Dashboard` tampak keluar highlight kanan/bawah. | Kanan 30 px, bawah 2 px; pusat dx 79.5/dy 11.5. | Bbox overflow; render belum diperiksa. |

**Rekap prioritas V: P1 = 1 (`V-02`); P2 = 8 (`V-01`, `V-03`, `V-08`, `V-09`, `V-11`, `V-13`, `V-17`, `V-21`); P3 = 12 (`V-04`, `V-05`, `V-06`, `V-07`, `V-10`, `V-12`, `V-14`, `V-15`, `V-16`, `V-18`, `V-19`, `V-20`). Total 21.**

### 9.2 Perlu Konfirmasi Konten (10 Butir: J.1–J.10) (J)

#### J.1 Tanggal dan hari

- `107:174` (topbar) dan `107:173` (header tabel) sama-sama `Kamis, 15 Oktober  2026` dengan **dua spasi** antara `Oktober` dan `2026`.
- Tanggal **2026-10-15** jatuh pada hari **Kamis** — nama hari cocok dengan tanggal.
- Konfirmasi: apakah spasi ganda disengaja dan apakah tanggal statis atau mengikuti tanggal aktual.

#### J.2 Duplikasi isi

- Teks duplikat: `R1 (Dalam Masjid)` ×4 (`140:1452`, `140:1454`, `140:1456`, `140:1458`); `13.00 - 16.00` ×3 (`107:168`, `107:169`, `107:170`); `Tahfiz` ×2 (`107:163`, `107:164`); `Berlangsung` ×2 (`107:192`, `107:193`); `Jadwal Hari ini` ×2 (`107:154`, `107:186`); `Kamis, 15 Oktober  2026` ×2 (`107:173`, `107:174`); akun `Guru wellyzahra@gmail.com` ×2 (`107:78` putih di sidebar, `107:79` gelap di topbar).
- Angka duplikat: `1` ×2 (`107:177`, `108:215`), `2` ×2 (`107:176`, `108:217`), `4` ×2 (`107:178`, `108:221`), `3` ×1 (`108:219`).
- Duplikat struktural: `107:126`/`107:133` identik; 22 hidden fill putih.
- Konfirmasi apakah data ini dummy dan duplikasi disengaja.

#### J.3 Kartu statistik vs tabel

- `Jadwal Hari ini` = **2** (`107:176`) vs **4** baris data tabel.
- `Total Mata Pelajran` = **4** (`107:178`) vs **3** mata pelajaran unik: Tafsir, Tahsin, Tahfiz.
- `Jadwal yang sudah selesai` = **1** (`107:177`) vs **1** status Selesai (`107:195`) — cocok.
- Konfirmasi arti angka 2: apakah "jadwal hari ini" atau "yang berlangsung" (status Berlangsung juga 2).

#### J.4 Jadwal bentrok

- Keempat baris memakai ruangan **R1 (Dalam Masjid)**.
- Semua baris beririsan pada **14.00–16.00**: baris 1 `14.00 - 16.00` (`107:155`), baris 2–4 `13.00 - 16.00` (`107:168`, `107:169`, `107:170`).
- Konfirmasi apakah bentrok ruang dan waktu ini disengaja pada data contoh.

#### J.5 Status vs jam

- Tiga baris dengan jam **13.00–16.00** memiliki status berbeda: `Berlangsung` (`107:193`), `Belum` (`107:194`), `Selesai` (`107:195`).
- Baris `14.00–16.00` berstatus `Berlangsung` (`107:192`).
- Konfirmasi aturan status terhadap jam.

#### J.6 Typo dan karakter khusus

- `Total Mata Pelajran` (`107:171`) — ejaan.
- Newline akhir **U+000A** pada `107:172` dan `107:178`.
- **U+2019** pada `107:156` `MUBTADI’`.
- **U+2028 tidak ditemukan**: keempat `R1` (`140:1452`–`140:1458`) memakai **U+000A** (LF), bukan U+2028.
- **Dua spasi** pada `107:173` dan `107:174`.
- Konfirmasi apakah typo/karakter ini disengaja.

#### J.7 `Selamat datang, Guru...`

- `107:153` berisi `Dashboard Guru` + newline + `Selamat datang, Guru...`.
- Elipsis adalah **karakter literal** di string; `textAutoResize: NONE`, `textTruncation: DISABLED`, `maxLines: null` → bukan pemotongan otomatis.
- Konfirmasi apakah elipsis disengaja atau teks akan dipanjangkan.

#### J.8 Akun yang sama untuk Admin dan Guru

- `Desktop - 19`: `Guru wellyzahra@gmail.com` (`107:79`, `107:78`).
- `Desktop - 2`: `Admin wellyzahra@gmail.com` (`15:408`).
- Konfirmasi apakah email yang sama untuk dua peran disengaja (data dummy) atau seharusnya berbeda.

#### J.9 State UI yang tampil

- State statis default: highlight sidebar pada menu **Dashboard**, topbar lengkap, 3 kartu statistik, tabel 4 baris dengan status 2 Berlangsung, 1 Belum, 1 Selesai.
- Tidak ada pagination, modal, dropdown terbuka, empty/error/loading state, atau node `visible:false`.
- Konfirmasi state lain yang perlu dirancang (hover/focus/disabled, pagination, empty state).

#### J.10 Ruang kosong

- Tabel berakhir `y=959` → **65 px** ke bawah root (`1024`).
- Kartu putih berakhir `x=1400` → **40 px** ke kanan root (`1440`).
- Di dalam `Frame 5` ada **91 px** area kanan tanpa kartu putih.
- `Frame 5` melewati root **51 px** ke kanan (`1491` vs `1440`).
- Sidebar berakhir `x=358`; tanggal dimulai `x=393` → jarak **35 px**.
- Konfirmasi apakah ruang kosong ini disengaja.

## 10. Keterbatasan Pemeriksaan dan Informasi yang Tidak Diperoleh (I)

### 10.1 Kendala pembacaan FigCraft

- **0 node gagal dibaca**: seluruh **130 node** berhasil dihitung.
- **Tidak ada timeout**: `get_batch` dipecah 12 node per kelompok dan seluruh item mengembalikan `ok:true`.
- Root `107:71` terdegradasi otomatis ke `standard` karena 22 child langsung; data anak dibaca langsung per node.
- `get_current_page` mengembalikan teks terkompresi (bukan JSON) sehingga tidak diparse; konteks halaman diambil dari `get_mode`/`get_document_info`.
- Tidak ada screenshot, PNG, SVG render, atau pemeriksaan piksel; seluruh kesimpulan visual masih potensi dari metadata.

### 10.2 Informasi/atribut yang tidak tersedia

1. **Screenshot/render visual**: tampilan aktual, clipping piksel, posisi glyph, dan hasil blend opacity belum diperiksa.
2. **Text alignment dan glyph**: `textAlignHorizontal`/`textAlignVertical` tidak dikembalikan untuk seluruh **48 TEXT** (himpunan T di §5.2); batas glyph, font metrics, dan line-break aktual tidak tersedia.
3. **Metadata font tidak lengkap**: `fontName` tidak dikembalikan untuk 5 node (`107:153`, `140:1452`, `140:1454`, `140:1456`, `140:1458`); `fontSize` tidak dikembalikan untuk 7 node (`107:79`, `107:153`, `140:1452`, `140:1454`, `140:1456`, `140:1458`, `107:78`).
4. **`textAutoResize`**: `NONE` untuk seluruh 48 teks (himpunan T); tidak ada `HEIGHT`/`WIDTH_AND_HEIGHT`.
5. **Prototype/interaksi**: `reactions` tidak dikembalikan untuk seluruh 130 node; tujuan navigasi, hover/focus/disabled/loading, dan perilaku elemen tidak diketahui.
6. **Auto Layout dan constraints**: `layoutMode` tidak dikembalikan (root `null`, frame lain tidak ada field); `constraints` tidak dikembalikan untuk seluruh node.
7. **Komponen**: `componentId`/`mainComponent` tidak dikembalikan untuk `107:74` dan `107:73`; override dan properti instance tidak dirinci.
8. **Design token/style**: `boundVariables` dan referensi `styles` tidak dikembalikan untuk seluruh node.
9. **Isi aset gambar**: `107:82` hanya memiliki fill `IMAGE` tanpa konten/URL/alt.
10. **`absoluteBoundingBox`**: tidak tersedia; semua koordinat memakai x/y relatif parent yang dikonversi ke global.
11. **Stroke**: tidak ada node dengan `strokes`; `strokeAlign`/`dashPattern` tidak tersedia.
12. **Perilaku fill hidden**: 22 fill `#ffffff` `visible:false` diketahui dari metadata, tetapi apakah benar-benar tidak tampil di semua renderer/ekspor belum diuji.
13. **Batas visual**: clipping, tabrakan glyph, perataan teks, persepsi kontras, urutan z visual, isi image/vector, dan status data dummy tidak dapat dipastikan tanpa render.

---

## 11. Rekap, Matriks Prioritas, Rekomendasi, dan Kesimpulan

### 11.1 Rekap jumlah temuan

- **Node unik**: **130 node** (1 root + 22 child langsung + 107 internal); **48 node `TEXT`**; **0 node gagal dibaca**.
- **Temuan terkonfirmasi dari metadata**: **21** (`T-01`–`T-21`; P1 = 1, P2 = 8, P3 = 12).
- **Potensi masalah visual belum diverifikasi**: **21** (`V-01`–`V-21`; P1 = 1, P2 = 8, P3 = 12).
- **Total temuan + potensi visual**: **42**.
- **Perlu konfirmasi konten**: **10 butir** (`J.1`–`J.10`, §9.2).
- **Total butir audit**: **52** (21 temuan metadata + 21 potensi visual + 10 konfirmasi konten).

### 11.2 Matriks prioritas

| Prioritas | Temuan terkonfirmasi | Potensi visual | Total | Fokus |
|---|---:|---:|---:|---|
| **P0** | 0 | 0 | 0 | Tidak ada temuan yang terbukti kritis/blocking. |
| **P1** | 1 (`T-02`) | 1 (`V-02`) | 2 | Kontras menu aktif 1.86:1. |
| **P2** | 8 (`T-01`, `T-03`, `T-08`, `T-09`, `T-11`, `T-13`, `T-17`, `T-21`) | 8 (`V-01`, `V-03`, `V-08`, `V-09`, `V-11`, `V-13`, `V-17`, `V-21`) | 16 | Panah topbar, sidebar/highlight keluar root, vector overshoot, data kartu vs tabel, kontras Belum, label kartu, status vs chip, label menu aktif. |
| **P3** | 12 (`T-04`, `T-05`, `T-06`, `T-07`, `T-10`, `T-12`, `T-14`, `T-15`, `T-16`, `T-18`, `T-19`, `T-20`) | 12 (`V-04`, `V-05`, `V-06`, `V-07`, `V-10`, `V-12`, `V-14`, `V-15`, `V-16`, `V-18`, `V-19`, `V-20`) | 24 | Ikon sidebar, hidden fill, logo, topbar, palet status, duplikat frame, ikon kartu, Frame 5, kolom header, overlap header, lebar box, divider. |
| **Total** | **21** | **21** | **42** | |

### 11.3 Urutan rekomendasi verifikasi/perbaikan

1. **Render visual lebih dulu (P1)** — periksa keterbacaan menu aktif `Dashboard` (`T-02`/`V-02`).
2. **Perbaiki kontras menu aktif (P1)** — ubah warna teks/ikon `107:85` atau highlight `107:83`; selaraskan label dengan highlight (`T-21`).
3. **Rapikan geometri P2** — panah topbar dan vector (`T-01`, `T-08`), bleed sidebar/highlight (`T-03`), konsistensi angka kartu vs tabel (`T-09`), kontras `Belum` (`T-11`), label kartu (`T-13`), teks status vs chip (`T-17`).
4. **Periksa bbox label/status dengan render (P2)** — T-13 dan T-17 kemungkinan tidak terlihat menurut pengamatan manual; butuh screenshot sebelum diubah.
5. **Rapikan struktur tabel (P3)** — `Frame 5` vs kartu/root (`T-15`), kolom header (`T-16`), overlap header (`T-18`), lebar box (`T-19`), divider (`T-20`).
6. **Rapikan sidebar, logo, topbar, dan palet (P3)** — ikon sidebar (`T-04`), hidden fill (`T-05`), logo (`T-06`), topbar (`T-07`), palet status (`T-10`), duplikat frame (`T-12`), ikon kartu (`T-14`).
7. **Konfirmasi konten (J.1–J.10)** sebelum desain dijadikan acuan final.

### 11.4 Kesimpulan status audit

- **Audit metadata: lengkap** — seluruh **130 node** (1 root + 22 child langsung + 107 internal) berhasil dibaca; identitas frame, fungsi halaman, hierarki, **48 teks**, warna, properti visual, geometri, dan kontras telah didokumentasikan. Total temuan metadata **21** (P1 = 1, P2 = 8, P3 = 12).
- **Audit visual: belum lengkap** — belum ada pemeriksaan screenshot/render, sehingga **21 potensi visual** (`V-01`–`V-21`) tetap berstatus potensi.
- **Konten**: **10 butir** perlu konfirmasi (`J.1`–`J.10`).
- **Hubungan halaman**: `Desktop - 19` adalah dashboard peran **Guru** (lima menu sidebar); pasangan peran Admin-nya adalah **Desktop - 2** (Dashboard Admin). Ia layar penuh tersendiri, bukan modal/state overlay, dan bukan kembaran struktur; satu-satunya pasangan kembar yang tercatat adalah **Desktop - 16 & Desktop - 17**.
- **Read-only**: tidak ada perubahan pada desain Figma, source code aplikasi, database, maupun commit Git. Dokumentasi audit disimpan di `docs/audit-figma/desktop-19.md`.
