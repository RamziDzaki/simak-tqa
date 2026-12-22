# Audit Desain Figma — Halaman Kelola Nilai (Guru) (`Desktop - 30`)

> Audit dilakukan **read-only** menggunakan FigCraft pada channel **`design-1`**.
> File: **TQA Darussalam (Copy)** · Page: **Page 1** · Frame: **Desktop - 30** (`137:714`) · Tanggal audit: 2026-12-21 s.d. 2026-12-22.
> Tidak ada perubahan pada desain Figma, source code aplikasi, database, maupun Git.
> Pembacaan menggunakan `ping` dan `nodes(method: "get")`/`nodes(method: "get_batch")`. Screenshot/render visual belum diperiksa.
> Pemetaan bagian laporan: **A** = §1–2, **B** = §3, **C** = §4–5, **D** = §5, **E** = §6, **F** = §7, **G** = §8, **H** = §9.1, **I** = §10, **J** = §9.2.
> Konvensi koordinat: **root-local** (0..1440 × 0..1024) memakai `x`/`y` FigCraft apa adanya; anak GROUP **tidak** menambah offset GROUP, anak FRAME menambah posisi frame induknya.
> Rujukan halaman: `Desktop - 30` adalah halaman peran **Guru** (lima entri sidebar; menu aktif **Kelola Nilai**) berupa **halaman penuh baru**: judul, heading, search, 3 kartu kelas tanpa chip status, dan 3 panah 41.92×83.84. Pasangan kembar yang tercatat tetap hanya **Desktop - 16 & Desktop - 17**.

## 0. Langkah 0 — Rekonsiliasi Daftar Frame Page 1

Koneksi FigCraft channel **`design-1`** aktif (`connected: true`, latensi **4 ms** pada ping terakhir; 4 ms pada Tahap 1). Dokumen **TQA Darussalam (Copy)**, `Page 1` memiliki **32 frame top-level** bernama `Desktop - *`; seluruhnya berukuran **1440 × 1024**. Daftar frame mengacu pada `point.md` (Daftar 32 Frame Page 1); audit ini membaca hanya node target `137:714`.

| No | Nama Frame | Node ID | Ukuran | Status sebelum/setelah audit Desktop - 30 |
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
| 26 | Desktop - 30 | `137:714` | 1440×1024 | Diaudit di dokumen ini |
| 27 | Desktop - 31 | `139:1055` | 1440×1024 | Belum diaudit |
| 28 | Desktop - 32 | `139:1297` | 1440×1024 | Belum diaudit |
| 29 | Desktop - 33 | `143:1259` | 1440×1024 | Belum diaudit |
| 30 | Desktop - 34 | `329:286` | 1440×1024 | Belum diaudit |
| 31 | Desktop - 35 | `329:441` | 1440×1024 | Belum diaudit |
| 32 | Desktop - 36 | `359:134` | 1440×1024 | Belum diaudit |

**Rekap Langkah 0:**
- Total frame top-level di Page 1: **32**, semuanya `1440×1024`.
- Sudah diaudit sebelum dokumen ini: **25**.
- Setelah audit Desktop - 30: progres **26 dari 32 frame**.
- Frame berikutnya sesuai urutan Page 1: **Desktop - 31 (`139:1055`)**.
- **Desktop - 8, Desktop - 12, Desktop - 20, dan Desktop - 26 tidak ditemukan** di Page 1.

## 1. Identitas Frame dan Status Koneksi FigCraft (A)

| Pemeriksaan | Hasil |
|---|---|
| Channel | `design-1` (`connected: true`) |
| Koneksi | Ping FigCraft `connected: true`, latensi **4 ms** |
| Dokumen | `TQA Darussalam (Copy)` |
| Page | `Page 1` |
| Node root | `137:714`, nama `Desktop - 30`, tipe `FRAME` |
| Posisi root di page | `x=12831`, `y=4615` |
| Ukuran root | `1440 × 1024 px` |
| Fill root | `#f9fafc`, visible, opacity 1 |
| Corner radius root | `0` |
| `clipsContent` root | `true` |
| Effects root | Tidak ada |
| `visible: false` | **0 node** |
| Hidden fill | **30 node** (`#ffffff`, `visible:false` pada 28 FRAME + 2 INSTANCE; root `137:714` tidak termasuk karena fill-nya `#f9fafc`) |
| Jumlah child langsung | **17 node** (5 `TEXT` + 12 non-teks) |
| Total node unik | **109 node** = 1 root + 17 child langsung + **91 internal** |
| Kedalaman maksimum | Level **4** di bawah root |
| Distribusi kedalaman | depth 0 = 1; depth 1 = 17; depth 2 = 47; depth 3 = 30; depth 4 = 14 |
| Node gagal diperoleh | **0 node** — seluruh 109 node berhasil dibaca |

Distribusi tipe seluruh 109 node:

| Tipe | Total | Root | Langsung root | Internal |
|---|---:|---:|---:|---:|
| `FRAME` | 29 | 1 | 7 | 21 |
| `VECTOR` | 49 | 0 | 0 | 49 |
| `TEXT` | 15 | 0 | 5 | 10 |
| `RECTANGLE` | 8 | 0 | 2 | 6 |
| `GROUP` | 6 | 0 | 2 | 4 |
| `INSTANCE` | 2 | 0 | 1 | 1 |
| **Total** | **109** | **1** | **17** | **91** |

- **0 node** `visible:false`; seluruh node visible true.
- Respons root **tidak** terdegradasi (`_degraded: false`); 0 subtree ter-truncate.
- Tidak ada `layoutMode`, `constraints`, `reactions`, `boundVariables`, atau referensi style yang dikembalikan.

## 2. Fungsi dan Isi Halaman (A)

`Desktop - 30` adalah halaman **Kelola Nilai versi Guru**. Frame top-level penuh `1440×1024` dengan sidebar, topbar, divider, judul, heading, search, tiga kartu kelas, dan tiga panah navigasi. Berdasarkan data:

- **Peran pengguna**: Guru — `Guru` / `wellyzahra@gmail.com` di topbar (`137:751`) dan sidebar (`143:1191`).
- **Lima entri sidebar**: `Dashboard` (`143:1200`), `Jadwal Mengajar` (`143:1206`), `Absensi Guru` (`143:1207`), `Kelola Nilai` (`143:1208`), `Logout` (`143:1209`). Menu aktif: **Kelola Nilai**, ditandai highlight `143:1198` (345×71 di `(-9,563)`).
- **Judul** `137:720`: `Kelas yang diampu`.
- **Heading** `137:763`: `kelola Nilai` / `Input Nilai Santri disini...`.
- **Search** `137:764` (963×57) + ikon `137:766` + placeholder `Cari Kelas...` (`137:765`).
- **Tiga kartu kelas** dalam `Group 18` (`140:1547`): `MUTAWASSIT A` (`140:1551`), `MUTAWASSIT B` (`140:1552`), `MUBTAD’I` (`140:1553`), masing-masing dengan `14.00 - 16.00`, `Tafsir`, `R1 (Dalam Masjid)` - **tanpa tanggal, hari, atau chip status**.
- **Tiga panah** 41.92×83.84 (`140:1618`, `140:1621`, `140:1624`).
- **Tanpa modal, dropdown terbuka, empty/error/loading state, pagination, atau footer.** State UI statis default.
- **Bukan modal/state overlay**: seluruh 109 node dienumerasi; tidak ada scrim/backdrop atau container dialog.

## 3. Struktur Layout dan Hierarki Node (B)

### 3.1 Fakta struktur

- Root `137:714` memiliki **17 child langsung**: `Group 27` sidebar (`143:1185`), 5 elemen topbar (`137:750`, `137:751`, `137:752`, `137:754`, `137:755`), divider (`137:759`), heading (`137:760`, `137:763`), search (`137:764`, `137:765`, `137:766`), judul (`137:720`), `Group 18` (`140:1547`), dan 3 panah (`140:1618`, `140:1621`, `140:1624`).
- **Tidak ada wrapper halaman**; posisi diatur manual. Sidebar berada di GROUP `Group 27` (`143:1185`, 380×1110 di `(-22,0)`).
- **15 node `TEXT`**: 5 child langsung root + 10 internal.
- **`Group 27` (`143:1185`)**: GROUP 380×1110; total **32 node termasuk dirinya**.
- **`Group 18` (`140:1547`)**: GROUP 963×406; total **49 node termasuk dirinya** (19 child langsung + 29 descendant).
- **2 INSTANCE**: `137:754` (49×48) dan `143:1187` (61×55), keduanya `qlementine-icons:user-16`.
- **6 GROUP**: `143:1185`, `140:1547`, `137:756` (26.67×33.33), `140:1593`/`140:1599`/`140:1605` (13.49×14.76 - grup ikon kalender, 4 child).
- **37 node yang memiliki child** (dari 109 node).
- **30 hidden fill** `#ffffff` (28 FRAME + 2 INSTANCE).
- Tidak ada Auto Layout, constraints, reactions, atau boundVariables yang dikembalikan.

### 3.2 Pengelompokan konseptual node

| Kelompok | Child langsung root | Internal | Total node |
|---|---:|---:|---:|
| Root frame | - | 0 | 1 |
| Sidebar `Group 27` | 1 | 31 | 32 |
| Topbar/header | 5 | 6 | 11 |
| Divider | 1 | 0 | 1 |
| Heading (ikon + teks) | 2 | 2 | 4 |
| Search (box, teks, ikon) | 3 | 1 | 4 |
| Judul | 1 | 0 | 1 |
| Kartu kelas `Group 18` | 1 | 48 | 49 |
| Panah 41.92×83.84 | 3 | 3 | 6 |
| **Total** | **17** | **91** | **109** |

### 3.3 Pohon hierarki ringkas

```text
Desktop - 30 (137:714, FRAME 1440×1024, clipsContent:true, 17 child langsung)
├─ Group 27 (143:1185, GROUP 380×1110 at -22,0; 18 child + 13 descendant):
│  143:1186 RECT bg sidebar; 143:1198 RECT highlight; 143:1188 FRAME logo (→1189);
│  143:1194 RECT image; 143:1187 INSTANCE user (+2); 143:1192 FRAME hamburger (→1193);
│  7 TEXT brand/akun/menu; 143:1201, 143:1210, 143:1212, 143:1215 FRAME ikon; 143:1218 VECTOR Absensi
├─ Topbar: 137:750 TEXT tanggal; 137:751 TEXT akun; 137:754 INSTANCE user (+2);
│  137:755 FRAME bell (→137:756 GROUP →2); 137:752 FRAME panah (→137:753 VECTOR)
├─ Divider: 137:759 RECT 1082×2
├─ Heading: 137:760 FRAME ikon 99×99 (→137:761 FRAME, 137:762); 137:763 TEXT
├─ Search: 137:764 RECT box; 137:766 FRAME ikon; 137:765 TEXT
├─ Judul: 137:720 TEXT 376×52
├─ Group 18 (140:1547, GROUP 963×406; 19 child):
│  3 kartu putih 140:1548/140:1549/140:1550 963×130; 3 TEXT kartu; 3 lingkaran 85×85;
│  3 conference 55×55 (140:1570 langsung; 140:1560 di 140:1558; 140:1568 di 140:1566);
│  3 conference 18×18; 3 kalender 18×18; 3 storage 16×16
└─ Panah: 140:1618, 140:1621, 140:1624 (masing-masing 41.92×83.84 → vector)
```

## 4. Inventaris Komponen Non-Teks (94 Node) (C)

> Seluruh **15 node `TEXT`** dirinci pada §5. Bagian ini memuat **94 node non-teks** = root 1 + 12 child langsung non-teks + 81 internal.

### 4.1 INSTANCE (2)

| Node ID | Nama komponen | Ukuran | Induk | Child |
|---|---|---|---|---|
| `137:754` | qlementine-icons:user-16 | 49×48 | `137:714` | 2 |
| `143:1187` | qlementine-icons:user-16 | 61×55 | `143:1185` | 2 |

### 4.2 FRAME (29 - termasuk root)

| Node ID | Nama | Ukuran | Induk | Child |
|---|---|---|---|---|
| `137:714` | Desktop - 30 | 1440×1024 | - | 17 |
| `137:752` | weui:arrow-outlined | 23×46 | `137:714` | 1 |
| `137:755` | akar-icons:bell | 40×40 | `137:714` | 1 |
| `137:760` | icon-park-solid:round | 99×99 | `137:714` | 2 |
| `137:766` | basil:search-outline | 41×41 | `137:714` | 1 |
| `140:1554` | icon-park-solid:round | 85×85 | `140:1547` | 1 |
| `140:1556` | fluent:conference-room-16-filled | 18×18 | `140:1547` | 1 |
| `140:1558` | icon-park-solid:round | 85×85 | `140:1547` | 2 |
| `140:1560` | fluent:conference-room-16-filled | 55×55 | `140:1558` | 1 |
| `140:1562` | fluent:conference-room-16-filled | 18×18 | `140:1547` | 1 |
| `140:1564` | fluent:conference-room-16-filled | 18×18 | `140:1547` | 1 |
| `140:1566` | icon-park-solid:round | 85×85 | `140:1547` | 2 |
| `140:1568` | fluent:conference-room-16-filled | 55×55 | `140:1566` | 1 |
| `140:1570` | fluent:conference-room-16-filled | 55×55 | `140:1547` | 1 |
| `140:1592` | andrsrxn:calendar-days | 18×18 | `140:1547` | 1 |
| `140:1598` | andrsrxn:calendar-days | 18×18 | `140:1547` | 1 |
| `140:1604` | andrsrxn:calendar-days | 18×18 | `140:1547` | 1 |
| `140:1610` | eos-icons:storage-class | 16×16 | `140:1547` | 1 |
| `140:1612` | eos-icons:storage-class | 16×16 | `140:1547` | 1 |
| `140:1614` | eos-icons:storage-class | 16×16 | `140:1547` | 1 |
| `140:1618` | weui:arrow-outlined | 41.92×83.84 | `137:714` | 1 |
| `140:1621` | weui:arrow-outlined | 41.92×83.84 | `137:714` | 1 |
| `140:1624` | weui:arrow-outlined | 41.92×83.84 | `137:714` | 1 |
| `143:1188` | icon-park-solid:round | 69×69 | `143:1185` | 1 |
| `143:1192` | lucide:text-align-justify | 54×54 | `143:1185` | 1 |
| `143:1201` | boxicons:dashboard-alt-filled | 46×46 | `143:1185` | 4 |
| `143:1210` | fluent:calendar-agenda-clock-16-regular | 47×47 | `143:1185` | 1 |
| `143:1212` | carbon:report | 45×45 | `143:1185` | 2 |
| `143:1215` | basil:logout-solid | 37×37 | `143:1185` | 2 |

**Tidak ada FRAME tanpa child** di frame ini.

### 4.3 GROUP (6)

| Node ID | Nama | Ukuran | Induk | Child |
|---|---|---|---|---|
| `137:756` | Group | 26.67×33.33 | `137:755` | 2 |
| `140:1547` | Group 18 | 963×406 | `137:714` | 19 |
| `140:1593` | Group | 13.49×14.76 | `140:1592` | 4 |
| `140:1599` | Group | 13.49×14.76 | `140:1598` | 4 |
| `140:1605` | Group | 13.49×14.76 | `140:1604` | 4 |
| `143:1185` | Group 27 | 380×1110 | `137:714` | 18 |

### 4.4 Hidden fill #ffffff: 30 node (28 FRAME + 2 INSTANCE)

- FRAME (28): `137:752, 137:755, 137:760, 137:766, 140:1554, 140:1556, 140:1558, 140:1560, 140:1562, 140:1564, 140:1566, 140:1568, 140:1570, 140:1592, 140:1598, 140:1604, 140:1610, 140:1612, 140:1614, 140:1618, 140:1621, 140:1624, 143:1188, 143:1192, 143:1201, 143:1210, 143:1212, 143:1215`
- INSTANCE (2): `137:754, 143:1187`
- Root `137:714` tidak termasuk (fill `#f9fafc`).

### 4.5 Khusus `Group 18` (140:1547) - 19 anak langsung

3 kartu putih 963×130 (`140:1548`/`140:1549`/`140:1550` di y 379/517/655, shadow) · 3 teks kartu 286×101 (`140:1551`/`140:1552`/`140:1553`) · 3 lingkaran 85×85 (`140:1554`/`140:1558`/`140:1566`) · 3 conference 55×55 (1 langsung `140:1570`, 2 bersarang `140:1560` di `140:1558` dan `140:1568` di `140:1566`) · 3 conference 18×18 (`140:1556`/`140:1562`/`140:1564`) · 3 kalender 18×18 · 3 storage 16×16.

Isi 3 kartu: `MUTAWASSIT A` / `MUTAWASSIT B` / `MUBTAD’I` dengan `14.00 - 16.00`, `Tafsir`, `R1 (Dalam Masjid)` - **tanpa tanggal dan tanpa chip status** (beda dari Desktop - 28).

### 4.6 Panah 41.92×83.84 (induk root)

`140:1618` (1256,403) · `140:1621` (1265,540) · `140:1624` (1265,677) - ukuran 41.92×83.84, induk `137:714`. Ketiganya berada di dalam bbox `Group 18` (416..1379 × 379..785) tetapi bukan bagian grup - struktur tidak konsisten seperti Desktop - 27 T-12.

## 5. Tipografi dan Seluruh Teks (15 Node `TEXT`) (D)

### 5.1 Aturan global seluruh 15 teks

- **Font family**: Poppins untuk 11 teks - **SemiBold 10**, **Medium 1**; **4 teks tidak mengembalikan `fontName`** (`137:763`, `140:1551`, `140:1552`, `140:1553`).
- **Font size**: 16 (1), 21 (5), 24 (1), 25 (2); **tidak dikembalikan (6)**: `137:751`, `137:763`, `140:1551`, `140:1552`, `140:1553`, `143:1191`.
- **Line height**: `AUTO` untuk **15 teks** (tidak ada PIXELS, tidak ada yang tidak tersedia).
- **Letter spacing**: `PERCENT 0` untuk **15 teks**.
- **Text auto resize**: `NONE` untuk **11 teks**; `HEIGHT` untuk **4 teks** (`137:763`, `140:1551`, `140:1552`, `140:1553`).
- **Alignment**: `textAlign` **tidak dikembalikan untuk 15/15 teks**.
- **Fill teks**: `#182433` (7), `#ffffff` (7), `#647182` (1); seluruh teks visible, opacity 1.
- Bounding box adalah text box/line box metadata, **bukan** batas glyph aktual.
- Total karakter seluruh teks: **433**.

### 5.2 Seluruh teks (koordinat root-local)

**Judul, heading, search, topbar (5 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Box (x,y; W×H) | Kar. |
|---:|---|---|---|---|---:|
| 1 | `137:720` | `Kelas yang diampu` | SemiBold 25; `#182433` | (422,247); 376×52 | 17 |
| 2 | `137:750` | `Kamis, 15 Oktober  2026` | SemiBold 24; `#182433` | (393,47); 297×38 | 23 |
| 3 | `137:751` | `Guru`<br>`wellyzahra@gmail.com` | SemiBold; size —; `#182433` | (1152,26); 218×79 | 25 |
| 4 | `137:763` | `kelola Nilai`<br>`Input Nilai Santri disini...` | font/size —; `#182433` | (493,137); 487×78 | 41 |
| 5 | `137:765` | `Cari Kelas...` | Medium 16; `#647182` | (508,314); 181×23 | 13 |

**Kartu kelas (3 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Box | Kar. |
|---:|---|---|---|---|---:|
| 6 | `140:1551` | `MUTAWASSIT A`<br>`        14.00 - 16.00`<br>`        Tafsir`<br>`        R1 (Dalam Masjid)` | font/size —; `#182433` | (545,394); 286×101 | 75 |
| 7 | `140:1552` | `MUTAWASSIT B`<br>`        14.00 - 16.00`<br>`        Tafsir`<br>`        R1 (Dalam Masjid)` | font/size —; `#182433` | (548,532); 286×101 | 75 |
| 8 | `140:1553` | `MUBTAD’I`<br>`        14.00 - 16.00`<br>`        Tafsir`<br>`        R1 (Dalam Masjid)` | font/size —; `#182433` | (552,672); 286×101 | 71 |

**Sidebar (7 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Box | Kar. |
|---:|---|---|---|---|---:|
| 9 | `143:1190` | `TQA Darussalam` | SemiBold 25; `#ffffff` | (87,200); 246×52 | 14 |
| 10 | `143:1191` | `Guru`<br>`wellyzahra@gmail.com` | SemiBold; size —; `#ffffff` | (110,258); 218×79 | 25 |
| 11 | `143:1200` | `Dashboard` | SemiBold 21; `#ffffff` | (108,366); 246×52 | 9 |
| 12 | `143:1206` | `Jadwal Mengajar` | SemiBold 21; `#ffffff` | (110,442); 246×52 | 15 |
| 13 | `143:1207` | `Absensi Guru` | SemiBold 21; `#ffffff` | (112,511); 246×52 | 12 |
| 14 | `143:1208` | `Kelola Nilai` | SemiBold 21; `#ffffff` | (110,584); 246×52 | 12 |
| 15 | `143:1209` | `Logout` | SemiBold 21; `#ffffff` | (110,650); 246×52 | 6 |

### 5.3 Ringkasan teks

| Font | Jumlah | Ukuran | Jumlah | Warna | Jumlah |
|---|---|---|---|---|---|
| Poppins SemiBold | 10 | 16 | 1 | #182433 | 7 |
| Poppins Medium | 1 | 21 | 5 | #ffffff | 7 |
| Tidak tersedia | 4 | 24 | 1 | #647182 | 1 |
| | | 25 | 2 | | |
| | | Tidak tersedia | 6 | | |

### Verifikasi konsistensi

- 8 + 7 = **15 teks** = 15 node TEXT (5 langsung root + 10 internal).
- Total karakter = **433** = totalChars.
- 1 root + 17 child langsung + 91 internal = **109** = jumlah kolom Total distribusi tipe = jumlah seluruh bucket kedalaman (1+17+47+30+14).

## 6. Warna dan Seluruh Properti Visual (E)

### 6.1 Fill dan palet warna

| Warna / tipe fill | Total | Visible | Hidden |
|---|---:|---:|---:|
| `#ffffff` | 54 | 24 | 30 |
| `#465362` | 11 | 11 | 0 |
| `#182433` | 7 | 7 | 0 |
| `#0c6b53` | 7 | 7 | 0 |
| `#e5f4f1` | 4 | 4 | 0 |
| `#000000` | 6 | 6 | 0 |
| `#f9fafc` | 1 | 1 | 0 |
| `#dce2e7` | 1 | 1 | 0 |
| `#647182` | 1 | 1 | 0 |
| `#2dd4c0` | 1 | 1 | 0 |
| **Total SOLID** | **93** | | |
| IMAGE (`143:1194`) | **1** | 1 | 0 |
| **Total fill** | **94** | | |

- `#2dd4c0` bagian palet utama (highlight 143:1198).
- **Tidak ada chip status**: tidak ada fill `#e6f8ec`, `#fee2e2`, `#fef3c7`, `#e4efff` - palet status tidak muncul di frame ini. Palet yang tampil brand/neutral saja.

### 6.2 Stroke, radius, shadow, dan effects

- **Stroke (17 entri)**: `#465362` w2 `137:757`, `137:758` (di bell); `#dce2e7` w1 `137:764`, `140:1548`, `140:1549`, `140:1550`; `#465362` w1.5 `140:1595`, `140:1596`, `140:1597`, `140:1601`, `140:1602`, `140:1603`, `140:1607`, `140:1608`, `140:1609`; `#ffffff` w2 `143:1189` (vector logo); `#ffffff` w5 `143:1193` (vector hamburger).
- **Radius**: **109 node** = `0` (82) + `5` (2) + `10` (1) + `30` (3) + **tanpa atribut** (21).
- **Shadow**: `DROP_SHADOW` r4 `#61b55c80` opacity 0.5 offset (0,4) pada **3 node**: `140:1548`, `140:1549`, `140:1550`.
- **Opacity non-1**: node `140:1594`, `140:1600`, `140:1606` = **0.2** (vector di grup ikon kalender); paint opacity non-1: tidak ada.
- Tidak ada `layoutMode`, `constraints`, `reactions`, `boundVariables`, atau referensi style yang dikembalikan.

### 6.3 Kontras terhitung dari HEX metadata

| Pasangan | Rasio | Konteks |
|---|---:|---|
| `#ffffff` / `#2dd4c0` | **1.86:1** | highlight `143:1198`, label `143:1208` - **gagal** |
| `#647182` / `#ffffff` | 4.97:1 | search `137:765` di box `137:764` |
| `#182433` / `#ffffff` | 15.68:1 | teks kartu `140:1551` di kartu `140:1548` |
| `#182433` / `#f9fafc` | 15.02:1 | judul `137:720` (latar root) |

### 6.4 Perbandingan palet status

Tidak ada chip status di frame ini; palet status (Desktop - 22/24/28/29, 19/21, admin) tidak dapat dibandingkan dan tidak muncul. Yang tampak hanya palet brand/neutral yang sama dengan sidebar frame lain (`#0c6b53`, `#2dd4c0`, `#e5f4f1`).

### Verifikasi konsistensi

- Fill: 10 warna = **93 solid** + 1 IMAGE = 94.
- Radius: 82+2+1+3+21 = **109** = jumlah node.
- INSTANCE 2, GROUP 6, FRAME 29 = distribusi tipe Tahap 1.
- Hidden fill 30 = 28 FRAME + 2 INSTANCE.
- Teks: 15 AUTO; 11 NONE + 4 HEIGHT = 15.
- Stroke: 2+4+9+1+1 = 17.

## 7. Posisi, Ukuran, Alignment, dan Overflow (F)

**Rumus konversi (satu kalimat):** root-local(n) = x/y FigCraft apa adanya + offset ancestor FRAME/INSTANCE saja (GROUP dilewati) - terbukti `Group 27` `143:1185` di `(-22,0)` sama dengan anak pertamanya `143:1186` di `(-22,0)`; tidak ada container FRAME di jalur teks yang diaudit; halaman = (12831 + x, 4615 + y).

### 7.1 Sidebar (`Group 27`)
- Latar `143:1186`: `(-22,0)` 380×1110 → keluar root **kiri 22, bawah 86**.
- Highlight `143:1198`: `(-9,563)` 345×71 → keluar kiri **9**.
- Label `Kelola Nilai` `143:1208`: `(110,584)` 246×52 → kanan **356** vs highlight **336** = overflow **kanan 20 px**; bawah **636** vs **634** = overflow **bawah 2 px**; pusat **dx 69.5, dy 11.5**.
- Pitch 5 label: **76/69/73/66**.
- Ikon 46/47/40/45/37; pusat x 57/56.5/61/58.5/57.5; dCy **-10/-14.5/-12/-9.5/-11.5**.

### 7.2 Logo
- Frame `143:1188`: `(129,121)` 69×69; image `143:1194`: `(115,115)` 98×63 → overlap **69×57** (x 129-198, y 121-178).
- Hamburger `143:1192`: `(20,46)` 54×54; vector `143:1193` 40.5×31.5 stroke `#ffffff` w5; vector logo `143:1189` stroke `#ffffff` w2.

### 7.3 Topbar
- Pusat y: user `137:754` 57 · bell `137:755` 58 · akun `137:751` 65.5 · tanggal `137:750` 66 · panah `137:752` 71 → rentang **14 px**.
- Panah `137:752`: `(1425,48)` 23×46 → kanan 1448, **keluar root 8 px**; vector `137:753`: melewati frame **9.0465/14.2983**, keluar root **17.046**.

### 7.4 Divider, judul, heading, search
- Divider `137:759`: `(358,115)` 1082×2 → tepi kanan **1440** (tepat).
- Judul `137:720`: `(422,247)` 376×52 → **2 px lebih kanan** dari Desktop - 28 `132:121` `(420,247)`, y sama.
- Heading: ikon `137:760` `(393,130)` 99×99; teks `137:763` `(493,137)` 487×78 → gap x **1 px**, y-overlap **78**, x-overlap **0**.
- Search: box `137:764` `(416,299)` 963×57; ikon `137:766` `(435,305)` 41×41 → padding kiri **19**, pusat y **-2**; teks `137:765` `(508,314)` 181×23 → padding kiri **92**, pusat y **-2**.

### 7.5 Group 18 (140:1547)
- `(416,379)` 963×406; 3 kartu putih 963×130 di y **379/517/655** → gap **8/8**; tidak keluar root (kanan 1379, bawah 785).
- Teks kartu 286×101: margin atas **15/15/17**, bawah **14/14/12**, kanan **548/545/541**.

### 7.6 Tiga panah 41.92×83.84
| Node | Induk | Posisi | Vector | Overflow frame | Di bbox Group 18? |
|---|---|---|---|---:|---|
| 140:1618 | root | (1256,403) | 140:1619 24.92×45.31 | **16.49 / 26.07** | Ya |
| 140:1621 | root | (1265,540) | 140:1622 24.92×45.31 | **16.49 / 26.07** | Ya |
| 140:1624 | root | (1265,677) | 140:1625 24.92×45.31 | **16.49 / 26.07** | Ya |

Pitch **137/137**; x `1256/1265/1265` (9 px pada panah pertama). Ketiganya di dalam bbox Group 18 (416..1379 × 379..785) tetapi **induknya root**.

### 7.7 Jarak dan batas root
- Divider → heading **13**; heading bawah 229 → search 299 **70**; search bawah 356 → Group 18 379 **23**; Group 18 bawah 785 → root **239**; Group 18 kanan 1379 → root **61**.
- Keluar root: sidebar kiri 22/bawah 86; highlight kiri 9; panah topbar kanan 8 (vector 17.046). Panah 41.92×83.84 tidak keluar root (kanan maks 1306.92). Logo tidak keluar root.

## 8. Temuan Terkonfirmasi dari Metadata (10 Temuan) (G)

Total temuan **Desktop - 30 = 10** (`T-01`–`T-10`; **P1 = 1, P2 = 3, P3 = 6**).

**Konfirmasi 11 pola sistemik:**

| Pola | Ada? | Node ID / angka | Prio |
|---|---|---|---|
| 1. Panah topbar ter-clip | **ADA** (T-02) | `137:752`/`137:753`; frame keluar root 8; vector 9.0465/14.2983 |
| 2. Highlight menu aktif 1.86:1 | **ADA** (T-01) | `143:1198`/`143:1208`; 1.86:1; kanan 20/bawah 2 |
| 3. Sidebar/highlight keluar root | **ADA** (T-04) | `143:1186` kiri 22/bawah 86; `143:1198` kiri 9 |
| 4. Ikon sidebar tidak seragam | **ADA** (T-05) | 37-47 px; pusat x 56.5-61; pitch 66-76 |
| 5. Hidden fill putih | **ADA** (T-06) | 30 node (28 FRAME + 2 INSTANCE) |
| 6. Logo image + frame overlap | **ADA** (T-07) | 69×57 (`143:1188`/`143:1194`) |
| 7. Topbar tidak sejajar vertikal | **ADA** (T-08) | pusat y 57-71, rentang 14 |
| 8. Vector panah melewati frame induk | **ADA** (T-03) | 23×46 `137:753`: 9.0465/14.2983; **varian baru 41.92×83.84** `140:1619`/`140:1622`/`140:1625`: **16.49/26.07** (~1.82× dari 23×46) |
| 9. Divider tabel keluar kartu | **-** | 6 divider `#e9edf0` di dalam kartu daftar dan root |
| 10. Pagination kotak duplikat/kosong | **-** | tidak ada node pagination di 109 node |
| 11. Palet status tidak konsisten | **-** | tidak ada chip status berwarna (tanpa fill #e6f8ec/#fee2e2/#fef3c7/#e4efff) - tidak dapat dinilai |

| ID | Prio | Temuan | Bukti Node ID dan angka |
|---|---|---|---|
| T-01 | **P1** | Highlight menu aktif 1.86:1; label melewati highlight 20/2 px. *(pola 2)* | `143:1198` #2dd4c0 345×71; `143:1208` putih 246×52; **1.86:1**; kanan **20**, bawah **2**; dx 69.5/dy 11.5. |
| T-02 | **P2** | Panah topbar keluar root. *(pola 1)* | `137:752` kanan 1448 (**8**); `137:753` root 17.046; frame clips true. |
| T-03 | **P2** | Vector panah melewati frame induk. *(pola 8)* | 23×46 `137:753`: **9.0465/14.2983**; **41.92×83.84** `140:1619`, `140:1622`, `140:1625`: **16.49/26.07** (varian baru, skala ~1.82×). |
| T-04 | **P2** | Sidebar/highlight keluar root. *(pola 3)* | `143:1186` 380×1110 di (-22,0) → kiri **22**, bawah **86**; `143:1198` kiri **9**; root clip true. |
| T-05 | **P3** | Ikon/label sidebar tidak seragam. *(pola 4)* | 46/47/40/45/37; pusat x rentang 4.5; pitch 76/69/73/66; dCy 9.5-14.5. |
| T-06 | **P3** | 30 hidden fill #ffffff. *(pola 5)* | 28 FRAME + 2 INSTANCE (ID §4.4); root tidak termasuk. |
| T-07 | **P3** | Logo image dan frame beririsan. *(pola 6)* | overlap **69×57** (`143:1188` vs `143:1194`). |
| T-08 | **P3** | Topbar tidak sejajar vertikal. *(pola 7)* | pusat y 57/58/65.5/66/71; rentang **14**. |
| T-09 | **P3** | *(baru)* Panah 41.92×83.84 di root meskipun berada di bbox Group 18. | `140:1618` (1256,403), `140:1621` (1265,540), `140:1624` (1265,677) - induk `137:714`, tetapi seluruhnya di dalam bbox `Group 18` (416..1379 × 379..785); pitch **137/137**. |
| T-10 | **P3** | *(baru)* Struktur conference 55×55 tidak konsisten. | `140:1570` induk **GROUP 140:1547** langsung; `140:1560` induk **FRAME 140:1558**; `140:1568` induk **FRAME 140:1566** - 2 bersarang vs 1 langsung. |

**Rekap prioritas T: P1 = 1 (T-01); P2 = 3 (T-02, T-03, T-04); P3 = 6 (T-05-T-10). Total 10.**

## 9. Potensi Masalah Visual dan Konfirmasi Konten (H, J)

### 9.1 Potensi Masalah Visual yang Belum Diverifikasi (10 Potensi) (H)

| ID | T | Prio | Potensi masalah visual | Belum terverifikasi karena |
|---|---|---|---|---|
| V-01 | T-01 | **P1** | Label `Kelola Nilai` pudar di highlight teal (1.86:1) dan melewati highlight 20 px kanan / 2 px bawah | Tidak ada render; overlap bbox bukan bukti glyph bertabrakan |
| V-02 | T-02 | **P2** | Panah topbar tampak terpotong: **frame** `137:752` berakhir 8 px di luar root | Clipping piksel belum diperiksa; butir ini hanya posisi frame terhadap root |
| V-03 | T-03 | **P2** | Ujung vector panah tampak ter-clip: `137:753` 9.0465/14.2983; `140:1619/1622/1625` 16.49/26.07 pada frame 41.92×83.84 | Clipping vector belum diperiksa; butir ini soal vector terhadap frame induknya |
| V-04 | T-04 | **P2** | Tepi kiri/bawah sidebar (22/86) dan kiri highlight (9) tampak terpotong | Hasil potongan butuh render |
| V-05 | T-05 | **P3** | Ikon menu sidebar tampak tidak membentuk kolom seragam | Kesejajaran optis belum diperiksa |
| V-06 | T-06 | **P3** | 30 hidden fill putih berpotensi muncul sebagai kotak putih saat render atau ekspor; belum terverifikasi | Perilaku renderer terhadap fill `visible:false` belum diuji |
| V-07 | T-07 | **P3** | Logo tampak ganda/bergeser (overlap 69×57) | Isi IMAGE `143:1194` tidak tersedia; render belum diperiksa |
| V-08 | T-08 | **P3** | Item topbar tampak tidak sejajar vertikal (pusat y 57-71) | Persepsi optis butuh render |
| V-09 | T-09 | **P3** | Tiga panah 41.92×83.84 tampak sebagai bagian kartu padahal bukan anak `Group 18` - potensi perbedaan clipping/ekspor | `clipsContent` frame induk tidak dikembalikan; tanpa render tidak dapat dipastikan |
| V-10 | T-10 | **P3** | Conference 55×55 bersarang vs langsung berpotensi tampil berbeda (z-order/ekspor) | Struktur induk terverifikasi, tetapi hasil tampilan belum diperiksa |

**Rekap prioritas V: P1 = 1 (V-01); P2 = 3 (V-02-V-04); P3 = 6 (V-05-V-10). Total 10.**

### 9.2 Perlu Konfirmasi Konten (7 Butir: J.1–J.7) (J)

#### J.1 Hari vs tanggal
- Topbar `Kamis, 15 Oktober  2026` (`137:750`): 15 Okt 2026 = **Kamis** - konsisten.
- Kartu kelas tidak memuat tanggal/hari; tidak ada tanggal lain di 15 teks.

#### J.2 Duplikat
- Tiga teks kartu semuanya memuat `14.00 - 16.00`, `Tafsir`, `R1 (Dalam Masjid)` (`140:1551/1552/1553`).
- Tiga panah 41.92×83.84 pitch **137/137** (x `1256/1265/1265`).
- Konfirmasi: data dummy atau duplikasi tak disengaja.

#### J.3 Bentrok jadwal
- Tiga kelas (`MUTAWASSIT A`, `MUTAWASSIT B`, `MUBTAD’I`) semuanya `14.00 - 16.00`, `Tafsir`, `R1 (Dalam Masjid)` - potensi bentrok ruang dan waktu. Kartu tidak menyebut hari/tanggal.

#### J.4 Typo/karakter khusus
- `kelola Nilai` - huruf kecil `k` di heading (`137:763`) vs `Kelola Nilai` di sidebar (`143:1208`).
- `MUBTAD’I` memakai **U+2019** (`140:1553`).
- Indentasi **9 spasi** pada baris 2-4 teks kartu.
- `Kamis, 15 Oktober  2026` - spasi ganda (`137:750`).
- `Cari Kelas...` - titik tiga literal (`137:765`).
- `Input Nilai Santri disini...` - huruf kecil `disini` (`137:763`).

#### J.5 Akun
- `Guru\nwellyzahra@gmail.com` di topbar `137:751` dan sidebar `143:1191` - **konsisten** (teks identik 25 karakter; warna #182433 vs #ffffff).

#### J.6 State UI
- Tidak ada chip status (dikonfirmasi; tidak ada fill #e6f8ec/#fee2e2/#fef3c7/#e4efff dan tidak ada teks status).
- Panah 41.92×83.84: satu state statis - tidak ada hover/disabled/pressed, tidak ada `visible:false`.
- 3 kartu terisi - tidak ada state kosong.

#### J.7 Ruang kosong
- Sidebar kiri **22**, bawah **86**; highlight kiri **9**; panah topbar kanan **8**; `Group 18` bawah **239 px** dari root, kanan **61 px**; judul `137:720` **2 px lebih kanan** dari Desktop - 28 `132:121`.

**Verifikasi konsistensi:** 10 T (P1=1, P2=3, P3=6) ↔ 10 V (P1=1, P2=3, P3=6) ↔ 7 butir J (`J.1`-`J.7`).

## 10. Keterbatasan Pemeriksaan dan Informasi yang Tidak Diperoleh (I)

- **Node gagal: 0** dari **109 node** (1 root + 17 child langsung + 91 internal). Tidak ada timeout.
- **textAlign**: tidak dikembalikan untuk **15/15** teks: `137:720, 137:750, 137:751, 137:763, 137:765, 140:1551, 140:1552, 140:1553, 143:1190, 143:1191, 143:1200, 143:1206, 143:1207, 143:1208, 143:1209`.
- **fontSize**: tidak tersedia untuk 6 node - `137:751`, `137:763`, `140:1551`, `140:1552`, `140:1553`, `143:1191`.
- **fontName**: tidak tersedia untuk 4 node - `137:763`, `140:1551`, `140:1552`, `140:1553`.
- **lineHeight**: AUTO 15; **textAutoResize**: NONE 11 / HEIGHT 4 (`137:763`, `140:1551`, `140:1552`, `140:1553`).
- **reactions/prototype**, **componentId** (2 INSTANCE: `137:754`, `143:1187`), dan **layoutMode/constraints** tidak dikembalikan.
- **Isi IMAGE** `143:1194`: fill hanya `{type, visible, opacity}`.
- **Konteks**: `140:1594`, `140:1600`, `140:1606` = opacity node **0.2** (vector di grup ikon kalender); `137:757`/`137:758` stroke `#465362` w2 di bell; `143:1189` stroke `#ffffff` w2 (vector logo); `143:1193` stroke `#ffffff` w5 (vector hamburger); `clipsContent` frame induk panah 41.92×83.84 tidak dikembalikan (relevan V-09).
- **Butuh render**: clipping visual, tabrakan glyph, keterbacaan, urutan z, hasil shadow, perilaku hidden fill, isi image.
- Tanpa shell, tanpa file lokal, tanpa perubahan Figma/source/database/Git.

## 11. Rekap, Matriks Prioritas, Rekomendasi, dan Kesimpulan

### 11.1 Rekap jumlah temuan

- **Node unik**: **109 node** (1 root + 17 child langsung + 91 internal); **15 node `TEXT`** (433 karakter); **37 node berchild**; **0 node gagal dibaca**.
- **Temuan terkonfirmasi dari metadata**: **10** (`T-01`–`T-10`; P1 = 1, P2 = 3, P3 = 6).
- **Potensi masalah visual belum diverifikasi**: **10** (`V-01`–`V-10`; P1 = 1, P2 = 3, P3 = 6).
- **Total temuan + potensi visual**: **20**.
- **Perlu konfirmasi konten**: **7 butir** (`J.1`–`J.7`).
- **Total butir audit**: **27** (10 temuan metadata + 10 potensi visual + 7 konfirmasi konten).

### 11.2 Matriks prioritas

| Prioritas | Temuan terkonfirmasi | Potensi visual | Total | Fokus |
|---|---:|---:|---:|---|
| **P0** | 0 | 0 | 0 | Tidak ada temuan yang terbukti kritis/blocking. |
| **P1** | 1 (`T-01`) | 1 (`V-01`) | 2 | Kontras menu aktif 1.86:1 dan label keluar highlight. |
| **P2** | 3 (`T-02`–`T-04`) | 3 (`V-02`–`V-04`) | 6 | Panah topbar/vector, sidebar/highlight. |
| **P3** | 6 (`T-05`–`T-10`) | 6 (`V-05`–`V-10`) | 12 | Ikon sidebar, hidden fill, logo, topbar, panah di root, conference. |
| **Total** | **10** | **10** | **20** | |

### 11.3 Urutan rekomendasi verifikasi/perbaikan

1. **Render visual lebih dulu (P1)** - periksa menu aktif `Kelola Nilai` (`T-01`).
2. **Perbaiki kontras menu aktif (P1)** - ubah teks `143:1208`/highlight `143:1198`; selaraskan label (kanan 20 px, bawah 2 px).
3. **Rapikan P2** - panah topbar (`T-02`), vector overshoot termasuk varian 41.92×83.84 (`T-03`), sidebar/highlight (`T-04`).
4. **Rapikan P3** - ikon sidebar (`T-05`), hidden fill (`T-06`), logo (`T-07`), topbar (`T-08`), panah di root (`T-09`), conference (`T-10`).
5. **Konfirmasi konten (J.1–J.7)** sebelum desain dijadikan acuan final.

### 11.4 Kesimpulan status audit

- **Audit metadata: lengkap** - seluruh **109 node** berhasil dibaca; identitas frame, fungsi halaman, hierarki, **15 teks**, warna, properti visual, geometri, dan kontras telah didokumentasikan. Total temuan metadata **10** (P1 = 1, P2 = 3, P3 = 6).
- **Audit visual: belum lengkap** - belum ada pemeriksaan screenshot/render; **10 potensi visual** tetap berstatus potensi.
- **Konten**: **7 butir** perlu konfirmasi (`J.1`–`J.7`).
- **Hubungan halaman**: `Desktop - 30` adalah halaman peran **Guru** (lima entri sidebar, aktif Kelola Nilai) berisi Kelola Nilai dengan 3 kartu kelas; halaman penuh tersendiri, bukan modal/state overlay. Pasangan kembar yang tercatat tetap hanya **Desktop - 16 & Desktop - 17**.
- **Read-only**: tidak ada perubahan pada desain Figma, source code aplikasi, database, maupun commit Git. Dokumentasi audit disimpan di `docs/audit-figma/desktop-30.md`.
