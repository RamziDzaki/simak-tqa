# Audit Desain Figma — Halaman Absensi Guru dengan Scan QR (`Desktop - 24`)

> Audit dilakukan **read-only** menggunakan FigCraft pada channel **`design-1`**.
> File: **TQA Darussalam (Copy)** · Page: **Page 1** · Frame: **Desktop - 24** (`123:88`) · Tanggal audit: 2026-12-21 s.d. 2026-12-22.
> Tidak ada perubahan pada desain Figma, source code aplikasi, database, maupun Git.
> Pembacaan menggunakan `ping`, `nodes(method: "get")`, dan `nodes(method: "get_batch")`. Screenshot/render visual belum diperiksa.
> Pemetaan bagian laporan: **A** = §1–2, **B** = §3, **C** = §4–5, **D** = §5, **E** = §6, **F** = §7, **G** = §8, **H** = §9.1, **I** = §10, **J** = §9.2.
> Konvensi koordinat: **root-local** (0..1440 × 0..1024) memakai `x`/`y` FigCraft apa adanya; anak GROUP **tidak** menambah offset GROUP, anak FRAME menambah posisi frame induknya.
> Rujukan halaman: `Desktop - 24` adalah halaman peran **Guru** (lima menu sidebar; menu aktif **Jadwal Mengajar**) berupa **halaman penuh baru** berisi Absensi scan QR, dua daftar kehadiran, serta tombol Simpan/Export. Pasangan kembar yang tercatat tetap hanya **Desktop - 16 & Desktop - 17**.

## 0. Langkah 0 — Rekonsiliasi Daftar Frame Page 1

Koneksi FigCraft channel **`design-1`** aktif (`connected: true`, latensi **7 ms** pada ping terakhir; 32 ms pada Langkah 0 Tahap 1). Dokumen **TQA Darussalam (Copy)**, `Page 1` memiliki **32 frame top-level** bernama `Desktop - *`; seluruhnya berukuran **1440 × 1024**. Daftar frame mengacu pada `point.md` (Daftar 32 Frame Page 1); audit ini membaca hanya node target `123:88`.

| No | Nama Frame | Node ID | Ukuran | Status sebelum/setelah audit Desktop - 24 |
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
| 21 | Desktop - 24 | `123:88` | 1440×1024 | Diaudit di dokumen ini |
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
- Sudah diaudit sebelum dokumen ini: **20**.
- Setelah audit Desktop - 24: progres **21 dari 32 frame**.
- Frame berikutnya sesuai urutan Page 1: **Desktop - 25 (`125:447`)**.
- **Desktop - 8, Desktop - 12, Desktop - 20, dan Desktop - 26 tidak ditemukan** di Page 1.

## 1. Identitas Frame dan Status Koneksi FigCraft (A)

| Pemeriksaan | Hasil |
|---|---|
| Channel | `design-1` (`connected: true`) |
| Koneksi | Ping FigCraft `connected: true`, latensi **7 ms** (terakhir; 32 ms pada pemeriksaan Tahap 1) |
| Dokumen | `TQA Darussalam (Copy)` |
| Page | `Page 1` |
| Node root | `123:88`, nama `Desktop - 24`, tipe `FRAME` |
| Posisi root di page | `x=8160`, `y=4615` |
| Ukuran root | `1440 × 1024 px` |
| Fill root | `#f9fafc`, visible, opacity 1 |
| Corner radius root | `0` |
| `clipsContent` root | `true` |
| Effects root | Tidak ada |
| `visible: false` | **0 node** |
| Hidden fill | **36 node** (`#ffffff`, `visible:false` pada 34 FRAME + 2 INSTANCE; root `123:88` tidak termasuk karena fill-nya `#f9fafc`) |
| Jumlah child langsung | **36 node** (11 `TEXT` + 25 non-teks) |
| Total node unik | **181 node** = 1 root + 36 child langsung + **144 internal** |
| Kedalaman maksimum | Level **3** di bawah root |
| Distribusi kedalaman | depth 0 = 1; depth 1 = 36; depth 2 = 110; depth 3 = 34 |
| Node gagal diperoleh | **0 node** — seluruh 181 node berhasil dibaca |

Distribusi tipe seluruh 181 node:

| Tipe | Total | Root | Langsung root | Internal |
|---|---:|---:|---:|---:|
| `FRAME` | 35 | 1 | 14 | 20 |
| `TEXT` | 53 | 0 | 11 | 42 |
| `VECTOR` | 50 | 0 | 0 | 50 |
| `RECTANGLE` | 35 | 0 | 7 | 28 |
| `GROUP` | 6 | 0 | 3 | 3 |
| `INSTANCE` | 2 | 0 | 1 | 1 |
| **Total** | **181** | **1** | **36** | **144** |

- **0 node** `visible:false`; seluruh node visible true.
- Respons root terdegradasi otomatis ke `standard` karena 36 child langsung; tidak ada subtree ter-truncate.
- Tidak ada `layoutMode`, `constraints`, `reactions`, `boundVariables`, atau referensi style yang dikembalikan untuk node mana pun.

## 2. Fungsi dan Isi Halaman (A)

`Desktop - 24` adalah halaman **Absensi** untuk peran **Guru**. Ini frame top-level penuh `1440×1024` dengan sidebar, topbar, divider, kartu info kelas, panel scan QR, dua daftar kehadiran, dan tombol aksi. Berdasarkan data:

- **Peran pengguna**: Guru — akun `Guru` / `wellyzahra@gmail.com` di topbar (`123:128`) dan sidebar (`143:1080`).
- **Lima entri sidebar**: `Dashboard` (`143:1089`), `Jadwal Mengajar` (`143:1095`), `Absensi Guru` (`143:1096`), `Kelola Nilai` (`143:1097`), `Logout` (`143:1098`). Menu aktif: **Jadwal Mengajar**, ditandai highlight `143:1085` (345×71 di `(-9,421)`).
- **Kartu info kelas** `123:134`: `Kelas` `Mutawassit A` (`123:142`, `123:143`), `Mata Pelajaran` `Tafsir` (`123:146`, `123:144`), `Tanggal` `6 Okt 2026` (`123:147`, `123:145`).
- **Panel scan QR** `123:135` (363×569): QR `974:122` 291×291, kamera `123:198`, teks `Scan QR Code / Arahkan kamera ke Barcode Santri / untuk melakukan Absensi` (`123:136`), `123:153` frame kosong.
- **Daftar hadir** `Group 6` (`136:639`): judul `Teridentifikasi Hadir` (`131:104`), kolom No/Nama/Status, 6 baris dengan chip hijau.
- **Daftar tidak hadir** `Group 7` (`136:640`): judul `Tidak Hadir Hari ini` (`131:106`), kolom No/Nama/Status, 3 baris (`Alfa`, `Izin`, `Sakit`).
- **Aksi**: tombol `Simpan Absensi` (`124:438`/`124:440`/`124:442`) dan `Export` (`142:2082`/`142:2084`/`142:2088`); panah `137:645`, `137:648`, `123:415`, `123:435`.
- **Tanpa modal, dropdown terbuka, empty/error/loading state, atau footer.** State UI statis default.
- **Bukan modal/state overlay**: seluruh 181 node dienumerasi; tidak ada scrim/backdrop atau container dialog. Ini halaman penuh baru dengan shell sidebar/topbar yang sama dengan frame lain.

## 3. Struktur Layout dan Hierarki Node (B)

### 3.1 Fakta struktur

- Root `123:88` memiliki **36 child langsung**: `Group 26` sidebar (`143:1074`), 5 elemen topbar (`123:123`, `123:128`, `123:129`, `123:131`, `123:124`), divider (`123:132`), 14 elemen kartu info, 5 elemen panel QR, 2 GROUP daftar (`136:639`, `136:640`), 2 panah (`137:645`, `137:648`), dan 6 elemen tombol.
- **Tidak ada wrapper halaman**; struktur datar dan posisi diatur manual.
- **53 node `TEXT`**: 11 child langsung root + 42 internal.
- **`Group 26` (`143:1074`)**: GROUP, root-local `(-22,0)`, 380×1110; total **32 node termasuk dirinya** (18 child langsung + 13 descendant).
- **`Group 6` (`136:639`)**: GROUP 366×566; subtree **49 node** (42 child langsung: 22 TEXT + 6 FRAME + 14 RECTANGLE).
- **`Group 7` (`136:640`)**: GROUP 358×566; subtree **28 node** (26 child langsung: 13 TEXT + 2 FRAME + 11 RECTANGLE).
- **2 INSTANCE**: `123:131` (ikon user topbar, 49×48, 2 child) dan `143:1076` (ikon user sidebar, 61×55, 2 child), keduanya `qlementine-icons:user-16`.
- **6 GROUP**: `123:125` (26.67×33.33, di bell `123:124`), `123:199` (38.33×38.33, di kamera `123:198`), `136:639`, `136:640`, `124:443` (27.75×27.75, di ikon simpan), `143:1074`.
- **41 node yang memiliki child** (dari 181 node).
- **36 hidden fill** `#ffffff` (34 FRAME + 2 INSTANCE).
- Tidak ada Auto Layout, constraints, reactions, atau boundVariables yang dikembalikan.

### 3.2 Pengelompokan konseptual node

| Kelompok | Child langsung root | Internal | Total node |
|---|---:|---:|---:|
| Root frame | - | 0 | 1 |
| Sidebar/nav termasuk `Group 26` | 1 | 31 | 32 |
| Topbar/header | 5 | 6 | 11 |
| Divider | 1 | 0 | 1 |
| Kartu info kelas | 14 | 16 | 30 |
| Panel scan QR | 5 | 8 | 13 |
| Daftar hadir (`Group 6`) | 1 | 48 | 49 |
| Daftar tidak hadir (`Group 7`) | 1 | 27 | 28 |
| Panah `137:645`, `137:648` | 2 | 2 | 4 |
| Tombol simpan & export | 6 | 6 | 12 |
| **Total** | **36** | **144** | **181** |

### 3.3 Pohon hierarki ringkas

```text
Desktop - 24 (123:88, FRAME 1440×1024, clipsContent:true, 36 child langsung)
├─ Group 26 (143:1074, GROUP 380×1110 at -22,0; 18 child + 13 descendant):
│  143:1075 RECT bg sidebar; 143:1085 RECT highlight; 143:1077 FRAME logo (→143:1078);
│  143:1083 RECT image; 143:1076 INSTANCE user (+2); 143:1081 FRAME hamburger (→143:1082);
│  7 TEXT brand/akun/menu; 143:1090, 143:1099, 143:1101, 143:1104 FRAME ikon; 143:1107 VECTOR Absensi
├─ Topbar: 123:123 TEXT tanggal; 123:128 TEXT akun; 123:131 INSTANCE user (+2);
│  123:124 FRAME bell (→123:125 GROUP →2); 123:129 FRAME panah (→123:130 VECTOR)
├─ Divider: 123:132 RECT 1082×2
├─ Kartu info: 123:134 RECT kartu; 123:138 / 123:148 / 123:153 / 123:154 / 123:174 / 123:178 FRAME ikon;
│  123:142-123:147 TEXT; 123:182 / 123:183 RECT divider
├─ Panel QR: 123:135 RECT kartu; 974:122 FRAME vaadin:qrcode (+4); 123:198 FRAME kamera (→123:199 GROUP →3);
│  123:136 TEXT; 123:153 FRAME kosong
├─ Group 6 (136:639, GROUP 366×566; 42 child): kartu putih 123:250; header 123:252 + No/Nama/Status;
│  judul 131:104; 6 baris (nomor, nama, chip, status, dashicons:yes, divider #e9edf0)
├─ Group 7 (136:640, GROUP 358×566; 26 child): kartu putih 123:293; header 123:295 + No/Nama/Status;
│  judul 131:106; 3 baris (nomor, nama, chip, status, divider) + panah 123:415/123:435
├─ Panah: 137:645 (→137:646); 137:648 (→137:649)
└─ Tombol: 124:438 RECT + 124:440 TEXT + 124:442 FRAME (→124:443 GROUP →3);
   142:2082 RECT + 142:2088 TEXT + 142:2084 FRAME (→2)
```

## 4. Inventaris Komponen Non-Teks (128 Node) (C)

> Seluruh **53 node `TEXT`** dirinci pada §5. Bagian ini memuat **128 node non-teks** = root 1 + 25 child langsung non-teks + 102 internal. Semua koordinat root-local.

### 4.1 INSTANCE (2)

| Node ID | Nama komponen | Ukuran | Induk | Child |
|---|---|---|---|---|
| `123:131` | qlementine-icons:user-16 | 49×48 | `123:88` | 2 |
| `143:1076` | qlementine-icons:user-16 | 61×55 | `143:1074` | 2 |

### 4.2 FRAME (35 - termasuk root)

| Node ID | Nama | Ukuran | Induk | Child |
|---|---|---|---|---|
| `123:88` | Desktop - 24 | 1440×1024 | - | 36 |
| `123:124` | akar-icons:bell | 40×40 | `123:88` | 1 |
| `123:129` | weui:arrow-outlined | 23×46 | `123:88` | 1 |
| `974:122` | vaadin:qrcode | 291×291 | `123:88` | 4 |
| `123:138` | icon-park-solid:round | 99×99 | `123:88` | 2 |
| `123:140` | fluent:conference-room-16-filled | 36×36 | `123:138` | 1 |
| `123:148` | icon-park-solid:round | 99×99 | `123:88` | 2 |
| `123:149` | icon-park-solid:round | 99×99 | `123:148` | 1 |
| `123:151` | akar-icons:arrow-right | 48×48 | `123:148` | 1 |
| **`123:153`** | icon-park-solid:round | 99×99 | `123:88` | **0 (tanpa child)** |
| `123:154` | icon-park-solid:round | 99×99 | `123:88` | 2 |
| `123:156` | fluent:conference-room-16-filled | 36×36 | `123:154` | 1 |
| `123:174` | icon-park-solid:round | 99×99 | `123:88` | 2 |
| `123:176` | fluent:conference-room-16-filled | 36×36 | `123:174` | 1 |
| `123:178` | icon-park-solid:round | 99×99 | `123:88` | 2 |
| `123:180` | fluent:conference-room-16-filled | 36×36 | `123:178` | 1 |
| `123:198` | akar-icons:camera | 46×46 | `123:88` | 1 |
| `123:284` | dashicons:yes | 23×23 | `136:639` | 1 |
| `123:347` | dashicons:yes | 23×23 | `136:639` | 1 |
| `123:352` | dashicons:yes | 23×23 | `136:639` | 1 |
| `123:357` | dashicons:yes | 23×23 | `136:639` | 1 |
| `123:362` | dashicons:yes | 23×23 | `136:639` | 1 |
| `123:367` | dashicons:yes | 23×23 | `136:639` | 1 |
| `123:415` | weui:arrow-outlined | 14×29 | `136:640` | 1 |
| **`123:435`** | weui:arrow-outlined | 11.28×22.56 | `136:640` | **0 (tanpa child)** |
| `137:645` | weui:arrow-outlined | 14×29 | `123:88` | 1 |
| `137:648` | weui:arrow-outlined | 14×29 | `123:88` | 1 |
| `124:442` | akar-icons:save | 37×37 | `123:88` | 1 |
| `142:2084` | basil:download-solid | 45×45 | `123:88` | 2 |
| `143:1077` | icon-park-solid:round | 69×69 | `143:1074` | 1 |
| `143:1081` | lucide:text-align-justify | 54×54 | `143:1074` | 1 |
| `143:1090` | boxicons:dashboard-alt-filled | 46×46 | `143:1074` | 4 |
| `143:1099` | fluent:calendar-agenda-clock-16-regular | 47×47 | `143:1074` | 1 |
| `143:1101` | carbon:report | 45×45 | `143:1074` | 2 |
| `143:1104` | basil:logout-solid | 37×37 | `143:1074` | 2 |

### 4.3 GROUP (6)

| Node ID | Nama | Ukuran | Induk | Child |
|---|---|---|---|---|
| `123:125` | Group | 26.67×33.33 | `123:124` | 2 |
| `123:199` | Group | 38.33×38.33 | `123:198` | 3 |
| `136:639` | Group 6 | 366×566 | `123:88` | 42 |
| `136:640` | Group 7 | 358×566 | `123:88` | 26 |
| `124:443` | Group | 27.75×27.75 | `124:442` | 3 |
| `143:1074` | Group 26 | 380×1110 | `123:88` | 18 |

`Group 6` = 6 baris (49 node total), `Group 7` = 3 baris (28 node total) - asimetris.

### 4.4 Hidden fill #ffffff: 36 node (34 FRAME + 2 INSTANCE)

- FRAME (34): `123:124, 123:129, 974:122, 123:138, 123:140, 123:148, 123:149, 123:151, 123:153, 123:154, 123:156, 123:174, 123:176, 123:178, 123:180, 123:198, 123:284, 123:347, 123:352, 123:357, 123:362, 123:367, 123:415, 123:435, 137:645, 137:648, 124:442, 142:2084, 143:1077, 143:1081, 143:1090, 143:1099, 143:1101, 143:1104`
- INSTANCE (2): `123:131, 143:1076`

### 4.5 Tombol dan panah

- Tombol `Simpan Absensi` = 3 node: `124:438` RECTANGLE latar, `124:440` TEXT, `124:442` FRAME ikon. Tombol `Export` = 3 node: `142:2082` RECTANGLE latar, `142:2084` FRAME ikon, `142:2088` TEXT.
- Panah: `123:129` 23×46 (topbar); `137:645`, `137:648`, `123:415` = **14×29**; `123:435` = **11.28×22.56** tanpa child.

## 5. Tipografi dan Seluruh Teks (53 Node `TEXT`) (D)

### 5.1 Aturan global seluruh 53 teks

- **Font family**: Poppins untuk 52 teks - **SemiBold 43**, **Bold 9**; **1 teks tidak mengembalikan `fontName`** (`123:136`).
- **Font size**: 14 (29), 16 (7), 20 (7), 21 (5), 24 (1), 25 (1); **tidak dikembalikan (3)**: `123:128`, `123:136`, `143:1080`.
- **Line height**: `AUTO` untuk **47 teks**; `PIXELS` untuk **6 teks** (`123:142`, `123:143`, `123:144`, `123:146`, `123:147`, `142:2088`); tidak tersedia **0**.
- **Letter spacing**: `PERCENT 0` untuk **53 teks**.
- **Text auto resize**: `NONE` untuk **46 teks**; `HEIGHT` untuk **7 teks** (`123:142`, `123:143`, `123:144`, `123:145`, `123:146`, `123:147`, `142:2088`).
- **Alignment**: `textAlign` **tidak dikembalikan untuk 53/53 teks**.
- **Fill teks**: `#182433` (29), `#ffffff` (8), `#0c6b53` (7), `#096147` (6), `#a51f23` (1), `#1d4ed8` (1), `#875006` (1); seluruh teks visible, opacity 1.
- Bounding box adalah text box/line box metadata, **bukan** batas glyph aktual.
- Total karakter seluruh teks: **509**.

### 5.2 Seluruh teks (koordinat root-local)

**Sidebar (7 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Box (x,y; W×H) | Kar. |
|---:|---|---|---|---|---:|
| 1 | `143:1079` | `TQA Darussalam` | SemiBold 25; `#ffffff` | (80,200); 246×52 | 14 |
| 2 | `143:1080` | `Guru`<br>`wellyzahra@gmail.com` | SemiBold; size —; `#ffffff` | (108,261); 218×79 | 25 |
| 3 | `143:1089` | `Dashboard` | SemiBold 21; `#ffffff` | (108,366); 246×52 | 9 |
| 4 | `143:1095` | `Jadwal Mengajar` | SemiBold 21; `#ffffff` | (110,442); 246×52 | 15 |
| 5 | `143:1096` | `Absensi Guru` | SemiBold 21; `#ffffff` | (112,511); 246×52 | 12 |
| 6 | `143:1097` | `Kelola Nilai` | SemiBold 21; `#ffffff` | (110,584); 246×52 | 12 |
| 7 | `143:1098` | `Logout` | SemiBold 21; `#ffffff` | (110,650); 246×52 | 6 |

**Topbar (2 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Box | Kar. |
|---:|---|---|---|---|---:|
| 8 | `123:123` | `Kamis, 15 Oktober  2026` | SemiBold 24; `#182433` | (393,47); 297×38 | 23 |
| 9 | `123:128` | `Guru`<br>`wellyzahra@gmail.com` | SemiBold; size —; `#182433` | (1152,26); 218×79 | 25 |

**Kartu info kelas (6 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Box | Kar. |
|---:|---|---|---|---|---:|
| 10 | `123:142` | `Kelas` | SemiBold 20; `#182433` | (642,187); 174×35 | 5 |
| 11 | `123:143` | `Mutawassit A` | Bold 20; `#182433` | (617,222); 174×35 | 12 |
| 12 | `123:146` | `Mata Pelajaran` | SemiBold 20; `#182433` | (892,187); 174×35 | 14 |
| 13 | `123:144` | `Tafsir` | Bold 20; `#182433` | (935,217); 174×35 | 6 |
| 14 | `123:147` | `Tanggal` | SemiBold 20; `#182433` | (1208,187); 174×35 | 7 |
| 15 | `123:145` | `6 Okt 2026` | Bold 20; `#182433` | (1200,223); 174×30 | 10 |

**Panel scan QR (1 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Box | Kar. |
|---:|---|---|---|---|---:|
| 16 | `123:136` | `Scan QR Code\nArahkan kamera ke Barcode Santri\nuntuk melakukan Absensi` | font/size —; `#182433` | (407,796); 290×34 | 69 |

**Daftar hadir `Group 6` (22 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Box | Kar. |
|---:|---|---|---|---|---:|
| 17 | `131:104` | `Teridentifikasi Hadir` | SemiBold 14; `#182433` | (771,358); 157×34 | 21 |
| 18 | `123:272` | `No` | Bold 16; `#0c6b53` | (771,431); 120×52 | 2 |
| 19 | `123:276` | `Nama` | Bold 16; `#0c6b53` | (815,431); 120×52 | 4 |
| 20 | `123:278` | `Status` | Bold 16; `#0c6b53` | (983,428); 60×33 | 6 |
| 21 | `123:274` | `1` | SemiBold 14; `#182433` | (774,500); 19×34 | 1 |
| 22 | `123:311` | `2` | SemiBold 14; `#182433` | (774,559); 19×34 | 1 |
| 23 | `123:313` | `3` | SemiBold 14; `#182433` | (774,630); 19×34 | 1 |
| 24 | `123:315` | `4` | SemiBold 14; `#182433` | (774,698); 19×34 | 1 |
| 25 | `123:317` | `5` | SemiBold 14; `#182433` | (774,765); 19×34 | 1 |
| 26 | `123:319` | `6` | SemiBold 14; `#182433` | (774,832); 19×34 | 1 |
| 27 | `123:280` | `Welly zahra` | SemiBold 14; `#182433` | (815,502); 113×34 | 11 |
| 28 | `123:323` | `Maysa suwandi \nPutri` | SemiBold 14; `#182433` | (818,553); 113×34 | 20 |
| 29 | `123:325` | `Welly zahra` | SemiBold 14; `#182433` | (815,629); 113×34 | 11 |
| 30 | `123:327` | `Welly zahra` | SemiBold 14; `#182433` | (815,698); 113×34 | 11 |
| 31 | `123:329` | `Welly zahra` | SemiBold 14; `#182433` | (815,765); 113×34 | 11 |
| 32 | `123:331` | `Welly zahra` | SemiBold 14; `#182433` | (818,832); 113×34 | 11 |
| 33 | `123:282` | `Hadir` | SemiBold 14; `#096147` | (997,497); 113×34 | 5 |
| 34 | `123:350` | `Hadir` | SemiBold 14; `#096147` | (999,568); 113×34 | 5 |
| 35 | `123:355` | `Hadir` | SemiBold 14; `#096147` | (999,632); 113×34 | 5 |
| 36 | `123:360` | `Hadir` | SemiBold 14; `#096147` | (999,698); 113×34 | 5 |
| 37 | `123:365` | `Hadir` | SemiBold 14; `#096147` | (1003,765); 113×34 | 5 |
| 38 | `123:370` | `Hadir` | SemiBold 14; `#096147` | (1001,831); 113×34 | 5 |

**Daftar tidak hadir `Group 7` (13 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Box | Kar. |
|---:|---|---|---|---|---:|
| 39 | `131:106` | `Tidak Hadir Hari ini` | SemiBold 14; `#182433` | (1124,358); 157×34.18 | 20 |
| 40 | `123:377` | `No` | Bold 16; `#0c6b53` | (1116,427); 120×52.28 | 2 |
| 41 | `123:379` | `Nama` | Bold 16; `#0c6b53` | (1161,426); 120×52.28 | 4 |
| 42 | `123:381` | `Status` | Bold 16; `#0c6b53` | (1341,426); 60×33.18 | 6 |
| 43 | `123:383` | `1` | SemiBold 14; `#182433` | (1132,501); 19×34.18 | 1 |
| 44 | `123:385` | `2` | SemiBold 14; `#182433` | (1132,564); 19×34.18 | 1 |
| 45 | `123:387` | `3` | SemiBold 14; `#182433` | (1132,628); 19×34.18 | 1 |
| 46 | `123:397` | `Welly zahra` | SemiBold 14; `#182433` | (1161,500); 113×34.18 | 11 |
| 47 | `123:403` | `Welly zahra` | SemiBold 14; `#182433` | (1161,564); 113×34.18 | 11 |
| 48 | `123:401` | `Welly zahra` | SemiBold 14; `#182433` | (1161,623); 113×34.18 | 11 |
| 49 | `123:413` | `Alfa` | SemiBold 14; `#a51f23` | (1342,498); 45×19 | 4 |
| 50 | `123:422` | `Izin` | SemiBold 14; `#1d4ed8` | (1344,569); 113×34.18 | 4 |
| 51 | `123:431` | `Sakit` | SemiBold 14; `#875006` | (1342,632); 113×34.18 | 5 |

**Tombol (2 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Box | Kar. |
|---:|---|---|---|---|---:|
| 52 | `124:440` | `Simpan Absensi` | SemiBold 16; `#ffffff` | (926,944); 150×34 | 14 |
| 53 | `142:2088` | `Export` | SemiBold 20; `#0c6b53` | (1201,944); 94×28 | 6 |

### 5.3 Ringkasan teks

| Font | Jumlah | Ukuran | Jumlah | Warna | Jumlah |
|---|---|---|---|---|---|
| Poppins SemiBold | 43 | 14 | 29 | #182433 | 29 |
| Poppins Bold | 9 | 16 | 7 | #ffffff | 8 |
| Tidak tersedia | 1 (123:136) | 20 | 7 | #0c6b53 | 7 |
| | | 21 | 5 | #096147 | 6 |
| | | 24 | 1 | #a51f23 | 1 |
| | | 25 | 1 | #1d4ed8 | 1 |
| | | Tidak tersedia | 3 (123:128, 123:136, 143:1080) | #875006 | 1 |

### Verifikasi konsistensi

- 22 + 2 + 6 + 1 + 22 + 13 + 2 = **53 teks** = 53 node TEXT pada distribusi tipe (11 langsung root + 42 internal).
- Total karakter seluruh baris = **509** = totalChars.
- 1 root + 36 child langsung + 144 internal = **181** = jumlah kolom Total distribusi tipe = jumlah seluruh bucket kedalaman (1+36+110+34).

## 6. Warna dan Seluruh Properti Visual (E)

### 6.1 Fill dan palet warna

| Warna / tipe fill | Total | Visible | Hidden |
|---|---:|---:|---:|
| `#ffffff` | 49 | 13 | 36 |
| `#182433` | 29 | 29 | 0 |
| `#0c6b53` | 17 | 17 | 0 |
| `#e9edf0` | 12 | 12 | 0 |
| `#096147` | 6 | 6 | 0 |
| `#e6f8ec` | 6 | 6 | 0 |
| `#e5f4f1` | 5 | 5 | 0 |
| `#465362` | 3 | 3 | 0 |
| `#dce2e7` | 3 | 3 | 0 |
| `#f1f7f5` | 2 | 2 | 0 |
| `#f9fafc` | 1 | 1 | 0 |
| `#fee2e2` | 1 | 1 | 0 |
| `#e4efff` | 1 | 1 | 0 |
| `#fef3c7` | 1 | 1 | 0 |
| `#a51f23` | 1 | 1 | 0 |
| `#1d4ed8` | 1 | 1 | 0 |
| `#875006` | 1 | 1 | 0 |
| `#2dd4c0` | 1 | 1 | 0 |
| **Total SOLID** | **140** | | |
| IMAGE (`143:1083`) | **1** | 1 | 0 |
| **Total fill** | **141** | | |

- Tidak ada node `visible:false`; **36 hidden fill** seluruhnya `#ffffff` (status properti fill, bukan node tersembunyi).
- `#2dd4c0` adalah bagian palet utama (highlight menu aktif).
- Warna di luar palet utama yang tetap perlu ditandai: `#ea4335` tidak ada di frame ini; yang ada `#a51f23` (Alfa), `#1d4ed8` (Izin), `#875006` (Sakit), `#096147` (Hadir), tint `#e6f8ec`, `#fee2e2`, `#e4efff`, `#fef3c7`, `#e9edf0`, `#f1f7f5`, `#000000` tidak ada; shadow `#61b55c80`.

### 6.2 Stroke, radius, shadow, dan effects

- **Stroke (5 entri)**: `#dce2e7` w1 pada `123:134`, `123:135`; `#ffffff` w1 pada `123:250`, `123:293`; `#0c6b53` w2 pada `142:2082`.
- **Radius**: **181 node** = `0` (53) + `5` (16) + `7` (2) + `10` (4) + `25` (9) + `30` (2) + `60` (2) + **tanpa atribut** (93).
- **Shadow**: `DROP_SHADOW` radius 4, warna `#61b55c80`, opacity 0.5, offset (0,4) pada **4 node**: `123:134`, `123:135`, `123:250`, `123:293`.
- **Opacity non-1**: node **0**; **paint** `123:182` (RECTANGLE divider 130×2 di (783,288)) = **0.08**.
- Tidak ada `layoutMode`, `constraints`, `reactions`, `boundVariables`, atau referensi style yang dikembalikan.

### 6.3 Kontras terhitung dari HEX metadata

| Pasangan | Rasio | Konteks |
|---|---:|---|
| `#ffffff` / `#2dd4c0` | **1.86:1** | highlight menu aktif `143:1085`, teks `143:1095` - **gagal** 3:1/4.5:1 |
| `#096147` / `#e6f8ec` | 6.76:1 | teks `Hadir` bila chip `#e6f8ec` adalah latarnya (belum terkonfirmasi containment) |
| `#096147` / `#ffffff` | 7.47:1 | latar putih `123:250` terdeteksi memuat pusat teks `Hadir` |
| `#a51f23` / `#fee2e2` | 6.10:1 | `Alfa` `123:413` di chip `123:411` (containment terbukti) |
| `#1d4ed8` / `#e4efff` | 5.77:1 | `Izin` `123:422` bila chip `123:420` adalah latarnya |
| `#1d4ed8` / `#ffffff` | 6.70:1 | latar putih `123:293` memuat pusat teks `Izin` |
| `#875006` / `#fef3c7` | 5.93:1 | `Sakit` `123:431` bila chip `123:429` adalah latarnya |
| `#875006` / `#ffffff` | 6.60:1 | latar putih `123:293` |
| `#ffffff` / `#0c6b53` | 6.47:1 | teks sidebar `143:1075`; `Simpan Absensi` `124:440` di `124:438` |
| `#0c6b53` / `#e5f4f1` | 5.72:1 | `Export` `142:2088` di `142:2082` |
| `#182433` / `#ffffff` | 15.68:1 | teks daftar di kartu putih |

Tidak ada pasangan status yang gagal AA: seluruh kombinasi status ≥ 5.93:1. Satu-satunya kegagalan adalah highlight menu aktif 1.86:1.

### 6.4 Perbandingan palet status dengan frame sebelumnya

| Status | Frame ini | Pembanding |
|---|---|---|
| Hadir | **#096147** teks, chip `#e6f8ec` 83×34 (tidak memuat pusat teks) | admin (10/16/18) #e6f8ec/#096147 - **konsisten dengan admin** |
| Alfa | **#a51f23** di `#fee2e2` 69×34 | admin #fee2e2/#a51f23 - **konsisten dengan admin** |
| Izin | **#1d4ed8** di `#e4efff` 69×34 (tidak memuat pusat teks) | Desktop - 22 Berlangsung #e4efff/#1d4ed8 - **sama dengan Desktop - 22** |
| Sakit | **#875006** di `#fef3c7` 69×34 | tidak ada di daftar pembanding - **warna baru** |
| Tidak dipakai | - | #fbbc05, #ea4335, #ecfff2, #0c6b53 (sebagai status), #a51f23 sebagai chip admin tetap dipakai via Alfa |

### Verifikasi konsistensi

- Fill: 18 warna = **140 solid** + 1 IMAGE = 141.
- Radius: 53+16+2+4+9+2+2+93 = **181** = jumlah node.
- INSTANCE 2, GROUP 6, FRAME 35 = distribusi tipe Tahap 1.
- Hidden fill 36 = 34 FRAME + 2 INSTANCE.
- Teks: 47 AUTO + 6 PIXELS = 53; 46 NONE + 7 HEIGHT = 53.

## 7. Posisi, Ukuran, Alignment, dan Overflow (F)

**Rumus konversi (satu kalimat):** root-local(n) = x/y FigCraft apa adanya + offset ancestor FRAME/INSTANCE saja (GROUP dilewati) - pada frame ini semua jalur elemen hanya melewati GROUP (`136:639`, `136:640`, `143:1074`, `123:125`, `123:199`, `124:443`), sehingga x/y dipakai langsung; halaman = (8160 + x, 4615 + y).

### 7.1 Sidebar (`Group 26` 143:1074)
- Latar `143:1075`: `(-22,0)` 380×1110 → keluar root **kiri 22 px, bawah 86 px** (atas 0).
- Highlight `143:1085`: `(-9,421)` 345×71 → keluar kiri **9 px**; label `143:1095` `(110,442)` 246×52 → overflow highlight **kanan 20, bawah 2**; pusat **dx 69.5, dy 11.5**.
- Pitch label (y 366/442/511/584/650): **76/69/73/66**.
- Ikon menu: `143:1090` 46×46 pusat (57,382) · `143:1099` 47×47 (56.5,453.5) · `143:1107` 40×40 (61,525) · `143:1101` 45×45 (58.5,600.5) · `143:1104` 37×37 (57.5,664.5); dCy terhadap label **-10/-14.5/-12/-9.5/-11.5**.

### 7.2 Logo
- Frame `143:1077`: `(134,128)` 69×69; image `143:1083`: `(120,122)` 98×63 → overlap **69×57** (x 134-203, y 128-185).
- Hamburger `143:1081`: `(20,46)` 54×54; jarak ke frame logo **x 60, y 82**.

### 7.3 Topbar
- Pusat y: user `123:131` 57 · bell `123:124` 58 · akun `123:128` 65.5 · tanggal `123:123` 66 · panah `123:129` 71 → rentang **14 px**.
- Panah `123:129`: `(1425,48)` 23×46 → kanan 1448, **keluar root 8 px**; vector `123:130`: `(1443.37,83.44)` 13.673×24.859 → melewati frame **9.0465/14.2983**, keluar root kanan **17.046**.

### 7.4 Heading / kartu info kelas
- Tidak ada judul halaman. Kartu info `123:134`: `(411,144)` 963×158 (stroke `#dce2e7` w1, shadow `#61b55c80`), berisi 6 teks dan 2 divider.
- Ikon 99×99: `123:148` (416,168) · `123:154` (538,160) · `123:138` (810,160) · `123:174` (810,160) · `123:178` (1116,160).
- `123:138` dan `123:174` identik 99×99 di (810,160) → overlap **9801 px²**.
- Teks: `Kelas` (642,187) · `Mutawassit A` (617,222) · `Mata Pelajaran` (892,187) · `Tafsir` (935,217) · `Tanggal` (1208,187) · `6 Okt 2026` (1200,223).
- Overlap bbox ikon-teks: `123:154`×`123:143` **20×35**; `123:178`×`123:147` **7×35**; `Tanggal` kanan **1382** vs kartu 1374 → **8 px keluar kartu**.
- Divider `123:182` (783,288) 130×2 · `123:183` (1101,288) 130×2.

### 7.5 Panel scan QR
- Kartu `123:135`: `(372,332)` 363×569, stroke `#dce2e7` w1, shadow `#61b55c80`.
- QR `974:122`: `(402,382)` 291×291 → margin **kiri 30, atas 50, kanan 42, bawah 228** di dalam kartu.
- Kamera `123:198`: `(533,723)` 46×46 → margin kanan **156**, bawah **132**; grup `123:199` 38.33×38.33 (3 child).
- Teks `123:136`: `(407,796)` 290×34 → di dalam kartu.
- `123:153`: `(576,338)` 99×99 - FRAME tanpa child, di dalam kartu.

### 7.6 Dua daftar kehadiran
- Kartu putih: `123:250` `(750,332)` 332×566 dan `123:293` `(1099,332)` 332×566 (keduanya stroke `#ffffff` w1, shadow).
- Header band `#f1f7f5`: `123:252` `(751,401)` 330×77 dan `123:295` `(1100,401)` 330×77.41.
- Judul: `Teridentifikasi Hadir` `131:104` (771,358); `Tidak Hadir Hari ini` `131:106` (1124,358).
- Kolom header: No `123:272` (771,431) · Nama `123:276` (815,431) · Status `123:278` (983,428) 60×33 || No `123:377` (1116,427) · Nama `123:379` (1161,426) · Status `123:381` (1341,426) 60×33.18.
- Baris: nomor y `500/559/630/698/765/832` (x 774) pitch **59/71/68/67/67**; Group 7 nomor y `501/564/628` (x 1132) pitch **63/64**.
- Nama: x 815-818 (113×34) ×6; x 1161 (113×34.18) ×3.
- Divider baris `#e9edf0`: 298×2 di x 754/755, y `542/608/674/740/806/872` (`Group 6`); 309×2 di x 1110, y `542/607/673/740/806/872` (`Group 7`) - semua di dalam kartu dan root.
- `dashicons:yes` 23×23 ×6 di x 976-978, y `495/568/632/698/764/830` (pitch 73/64/66/66/66).
- Komposisi: `Group 6` **42 child langsung** = 22 TEXT + 6 FRAME + 14 RECTANGLE (subtree 49); `Group 7` **26 child langsung** = 13 TEXT + 2 FRAME + 11 RECTANGLE (subtree 28) - **asimetris 6 baris vs 3 baris**.

### 7.7 Klarifikasi chip vs teks status
| Status | Chip | Teks | Chip memuat pusat teks? | Overlap bbox | Δ pusat (dx, dy) | Kontras |
|---|---|---|---:|---|---|---|
| Hadir ×6 | `#e6f8ec` 83×34 (x 969; y 493/561/627/691/757/823) | `#096147` 113×34 (x 997+) | **Tidak** | 49-55 × 26-30 | **43-49**, 4-8 | bila chip = latar: **6.76**; latar putih: 7.47 (bukan final) |
| Alfa | `#fee2e2` 69×34 (1322,491) | `#a51f23` 45×19 | **Ya** | 45×19 | 8, -0.5 | **6.10 (final, containment terbukti)** |
| Izin | `#e4efff` 69×34 (1322,562) | `#1d4ed8` 113×34.18 | **Tidak** | 47×27 | **44**, 7.09 | bila chip = latar: 5.77; putih: 6.70 |
| Sakit | `#fef3c7` 69×34 (1322,625) | `#875006` 113×34.18 | **Tidak** | 49×27 | **42**, 7.09 | bila chip = latar: 5.93; putih: 6.60 |

Teks status lebih lebar dari chip (113 vs 69/83) dan bergeser ~42-49 px ke kanan; chip hanya menutupi sebagian kiri teks.

### 7.8 Panah
| Node | Ukuran | Posisi | Vector turunan | Overflow frame (kanan/bawah) |
|---|---|---|---|---|
| 123:129 | 23×46 | (1425,48) | 123:130 13.673×24.859 | 9.0465 / 14.2983 |
| 137:645 | **14×29** | (1420,572) | 137:646 8.32×15.67 | **5.51 / 9.01** |
| 137:648 | **14×29** | (1420,635) | 137:649 8.32×15.67 | **5.51 / 9.01** |
| 123:415 | **14×29** | (1421,503) | 123:416 8.32×15.67 | **5.51 / 9.01** |
| 123:435 | **11.28×22.56** | (1421.03,661.76) | **tidak ada (0 child)** | tidak ada |

Semua frame panah masih di dalam root (kanan maks 1435). Varian **14×29** adalah pola 8 varian baru; tiga panah 14×29 memiliki overshoot identik **5.51/9.01**.

### 7.9 Tombol
| Tombol | Latar | Teks | Padding teks (kiri/atas/kanan/bawah) | Δ pusat teks | Ikon |
|---|---|---|---|---|---|
| Simpan Absensi | `124:438` (854,929) 228×57 | `124:440` (926,944) 150×34 | **72 / 15 / 6 / 8** | 33, 3.5 | `124:442` (875,939) 37×37 → padding kiri 21, atas 10 |
| Export | `142:2082` (1099,931) 245×54, stroke `#0c6b53` w2 | `142:2088` (1201,944) 94×28 | **102 / 13 / 49 / 13** | 26.5, 0 | `142:2084` (1132,935) 45×45 → padding kiri 33, atas 4 |

Tombol tidak konsisten: lebar **228 vs 245**, tinggi **57 vs 54**, y **929 vs 931**.

### 7.10 Divider dan jarak
- Divider `123:132`: `(358,115)` 1082×2 → tepi kanan **1440** (tepat).
- Divider → kartu info **27 px**; kartu info → panel QR **30 px**; panel QR bawah 901 → root **123 px**; kartu daftar bawah 898 → root **126 px**; kartu daftar kanan 1431 → root **9 px**.

## 8. Temuan Terkonfirmasi dari Metadata (15 Temuan) (G)

Seluruh overlap/overflow di bawah adalah **geometri bounding box metadata**, bukan bukti glyph bertabrakan atau tampilan terpotong. Total temuan **Desktop - 24 = 15** (`T-01`–`T-15`; **P1 = 1, P2 = 6, P3 = 8**); padanan potensi visual di §9.1.

**Konfirmasi 11 pola sistemik:**

| Pola | Ada? | Node ID / angka | Prio |
|---|---|---|---|
| 1. Panah topbar ter-clip | **ADA** (T-02) | `123:129`/`123:130`; frame keluar root 8 px; vector keluar frame 9.0465/14.2983, root 17.046 | P2 |
| 2. Highlight menu aktif 1.86:1 | **ADA** (T-01) | `143:1085`/`143:1095`; 1.86:1; +20/+2; dx 69.5/dy 11.5 | P1 |
| 3. Sidebar/highlight keluar root | **ADA** (T-04) | `143:1075` kiri 22/bawah 86; `143:1085` kiri 9 | P2 |
| 4. Ikon sidebar tidak seragam | **ADA** (T-06) | 46/47/40/45/37; pusat x rentang 4.5; pitch 76/69/73/66; dCy 9.5-14.5 | P3 |
| 5. Hidden fill putih | **ADA** (T-07) | 36 node (34 FRAME + 2 INSTANCE) | P3 |
| 6. Logo image + frame overlap | **ADA** (T-08) | `143:1077`/`143:1083`; overlap **69×57** | P3 |
| 7. Topbar tidak sejajar vertikal | **ADA** (T-09) | pusat y 57-71, rentang 14 | P3 |
| 8. Vector panah melewati frame induk | **ADA** (T-03) | 23×46 `123:130` 9.0465/14.2983; **varian baru 14×29** `137:646`, `137:649`, `123:416` 5.51/9.01; 18×36 tidak ada | P2 |
| 9. Divider tabel keluar kartu | **-** | 12 divider `#e9edf0` di dalam kartu (x 754..1052 di 750..1082; 1110..1419 di 1099..1431) dan root | - |
| 10. Pagination kotak duplikat/kosong | **ADA** (T-05) | varian baru: 4 frame panah, `123:435` kosong (0 child, 11.28×22.56 vs 14×29), `137:645`/`137:648` di luar kartu (x 1420..1434) | P2 |
| 11. Palet status tidak konsisten | **ADA** (T-10) | #096147 & #a51f23 konsisten admin; #1d4ed8 sama dengan Desktop - 22; **#875006 warna baru** | P3 |

| ID | Prio | Temuan | Bukti Node ID dan angka |
|---|---|---|---|
| T-01 | **P1** | Highlight menu aktif 1.86:1; label melewati highlight. *(pola 2)* | `143:1085` #2dd4c0 345×71; `143:1095` putih 246×52; **1.86:1**; +20/+2; dx 69.5/dy 11.5. |
| T-02 | **P2** | Panah topbar keluar frame dan root. *(pola 1)* | `123:129` kanan 1448 (**8**); `123:130` keluar root 17.046; frame clipsContent true. |
| T-03 | **P2** | Vector panah melewati frame induk. *(pola 8)* | 23×46 `123:130`: **9.0465/14.2983**. 14×29 `137:646`/`137:649`/`123:416`: **5.51/9.01** identik. |
| T-04 | **P2** | Sidebar/highlight keluar root. *(pola 3)* | `143:1075` 380×1110 di (-22,0) → kiri **22**, bawah **86**; `143:1085` kiri **9**; root clip true. |
| T-05 | **P2** | Panah navigasi tidak seragam dan satu kosong. *(pola 10, varian baru)* | `123:435` 11.28×22.56 **0 child** vs `123:415`/`137:645`/`137:648` 14×29 (1 child); `137:645`/`137:648` di x 1420..1434 **di luar kartu** daftar (750..1082 dan 1099..1431). |
| T-06 | **P3** | Ikon/label sidebar tidak seragam. *(pola 4)* | 46/47/40/45/37; pusat x rentang 4.5; pitch 66-76; dCy 9.5-14.5. |
| T-07 | **P3** | 36 hidden fill #ffffff. *(pola 5)* | 34 FRAME + 2 INSTANCE (ID §4.4). |
| T-08 | **P3** | Logo image dan frame beririsan. *(pola 6)* | overlap **69×57** (`143:1077` vs `143:1083`). |
| T-09 | **P3** | Topbar tidak sejajar vertikal. *(pola 7)* | pusat y 57/58/65.5/66/71; rentang **14**. |
| T-10 | **P3** | Palet status tidak konsisten antar frame. *(pola 11)* | Hadir #096147 (sama admin), Alfa #a51f23 (sama admin), Izin #1d4ed8 (sama Desktop - 22), Sakit #875006 (**baru**). |
| T-11 | **P2** | Chip status tidak memuat teksnya. *(baru)* | Chip `#e6f8ec` 83×34 vs teks Hadir 113×34: dx **43-49**, overlap 49-55×26-30, tidak mengandung pusat; `#e4efff` vs Izin dx **44**; `#fef3c7` vs Sakit dx **42**. Hanya `#fee2e2` vs Alfa yang mengandung (45×19). |
| T-12 | **P3** | Dua FRAME ikon duplikat identik. *(baru)* | `123:138` dan `123:174`, keduanya 99×99 di (810,160) → overlap **9801 px²**. |
| T-13 | **P2** | Teks `Tanggal` keluar kartu info. *(baru)* | `123:147` (1208,187) 174×35 → kanan 1382 vs kartu `123:134` 1374 = **8 px**. |
| T-14 | **P3** | FRAME ikon tanpa child. *(baru)* | `123:153` 99×99 (induk root); `123:435` 11.28×22.56 (induk 136:640). |
| T-15 | **P3** | Tombol Simpan vs Export tidak konsisten. *(baru)* | Lebar **228 vs 245**, tinggi **57 vs 54**, y **929 vs 931**; padding teks **72/15/6/8** vs **102/13/49/13**. |

**Rekap prioritas T: P1 = 1 (T-01); P2 = 6 (T-02, T-03, T-04, T-05, T-11, T-13); P3 = 8 (T-06, T-07, T-08, T-09, T-10, T-12, T-14, T-15). Total 15.**

## 9. Potensi Masalah Visual dan Konfirmasi Konten (H, J)

### 9.1 Potensi Masalah Visual yang Belum Diverifikasi (14 Potensi) (H)

> Seluruh butir adalah potensi dari metadata/geometri bounding box, **bukan** hasil inspeksi render.

| ID | T | Prio | Potensi masalah visual | Belum terverifikasi karena |
|---|---|---|---|---|
| V-01 | T-01 | **P1** | Label `Jadwal Mengajar` pudar di highlight teal (1.86:1) dan keluar highlight 20/2 px | Tidak ada render; overlap bbox bukan bukti glyph bertabrakan |
| V-02 | T-02 | **P2** | Panah topbar tampak terpotong: frame `123:129` berakhir 8 px di luar root | Clipping piksel belum diperiksa |
| V-03 | T-03 | **P2** | Ujung vector panah tampak ter-clip: `123:130` 9.0465/14.2983; `137:646`, `137:649`, `123:416` 5.51/9.01 pada frame 14×29 | Clipping vector belum diperiksa; butir ini soal vector terhadap frame induknya |
| V-04 | T-04 | **P2** | Tepi kiri/bawah sidebar (22/86) dan kiri highlight (9) tampak terpotong | Hasil potongan butuh render |
| V-05 | T-05 | **P2** | Panah navigasi tampak tidak konsisten: `137:645`/`137:648` di luar kartu, `123:435` kosong tanpa vector | Maksud penempatan panah belum dikonfirmasi; butir ini soal posisi frame dan panah kosong, bukan overshoot vector (V-03) |
| V-06 | T-06 | **P3** | Ikon menu sidebar tampak tidak membentuk kolom seragam | Kesejajaran optis belum diperiksa |
| V-07 | T-07 | **P3** | 36 hidden fill putih berpotensi muncul sebagai kotak putih saat render atau ekspor; belum terverifikasi | Perilaku renderer terhadap fill `visible:false` belum diuji |
| V-08 | T-08 | **P3** | Logo tampak ganda/bergeser (overlap 69×57) | Isi IMAGE `143:1083` tidak tersedia; render belum diperiksa |
| V-09 | T-09 | **P3** | Item topbar tampak tidak sejajar vertikal (pusat y 57-71) | Persepsi optis butuh render |
| V-10 | T-10 | **P3** | Palet status tampak berbeda antar layar (#875006 warna baru; #1d4ed8 dipakai lintas status) | Perbandingan render lintas layar belum dilakukan |
| V-11 | T-11 | **P2** | Teks status tampak keluar chip (42-49 px ke kanan, overlap 47-55 × 26-30) | `textAlign` tidak tersedia dan bbox bukan bukti glyph; chip mungkin bukan latar yang dimaksud |
| V-12 | T-12 | **P3** | Dua frame ikon identik bertumpuk di (810,160) - potensi ikon saling menutupi (overlap 9801 px²) | Tanpa render tidak bisa dipastikan mana yang tampak di atas |
| V-13 | T-13 | **P2** | `Tanggal` `123:147` kanan 1382 vs kartu 1374 → potensi teks keluar kartu/terpotong 8 px | Bbox bukan bukti glyph terpotong |
| V-15 | T-15 | **P3** | Tombol Simpan (228×57, y 929) dan Export (245×54, y 931) tampak tidak konsisten ukuran/posisi | Render belum diperiksa |

**V-14 tidak dibuat** karena T-14 (FRAME tanpa child `123:153`, `123:435`) tidak merender apa pun - murni metadata struktural tanpa dampak visual terpisah; dampak visual hidden fill yang terkait tercakup di V-07.

**Rekap prioritas V: P1 = 1 (V-01); P2 = 6 (V-02-V-05, V-11, V-13); P3 = 7 (V-06-V-10, V-12, V-15). Total 14.**

### 9.2 Perlu Konfirmasi Konten (7 Butir: J.1–J.7) (J)

#### J.1 Hari vs tanggal
- Topbar `Kamis, 15 Oktober  2026` (`123:123`): 15 Okt 2026 = **Kamis** - konsisten.
- Kartu `6 Okt 2026` (`123:145`): 6 Okt 2026 = **Selasa** - tanggal valid; tidak ada nama hari pada teks ini.
- Konfirmasi: apakah tanggal kartu info dan tanggal topbar memang berbeda (15 Okt vs 6 Okt).

#### J.2 Duplikat
- `123:138` dan `123:174`: identik 99×99 di `(810,160)` → overlap **9801 px²**.
- `123:153` (99×99, induk root) dan `123:435` (11.28×22.56, induk 136:640): FRAME tanpa child.
- `Group 6` = **6 baris** (42 child langsung, subtree 49) vs `Group 7` = **3 baris** (26 child langsung, subtree 28) - asimetris.
- Konfirmasi: disengaja atau sisa kerja.

#### J.3 Bentrok jadwal
- Kartu info: `Mutawassit A` / `Tafsir` / `6 Okt 2026` (`123:143`, `123:144`, `123:145`). **Jam dan ruang tidak ada di 53 teks** - bentrok jam/ruang tidak dapat dinilai dari frame ini.
- Daftar hadir (6 nama): `Welly zahra` ×5 (`123:280`, `123:325`, `123:327`, `123:329`, `123:331`) + `Maysa suwandi \nPutri` (`123:323`).
- Daftar tidak hadir (3 nama): `Welly zahra` ×3 (`123:397`, `123:403`, `123:401`).
- **`Welly zahra` muncul di kedua daftar** (5× hadir, 3× tidak hadir) - konfirmasi apakah data dummy atau kesalahan data.

#### J.4 Typo/karakter khusus
- `Kamis, 15 Oktober  2026` - spasi ganda sebelum `2026` (`123:123`).
- `Maysa suwandi \nPutri` - spasi sebelum newline (`123:323`).
- `Welly zahra` - huruf kecil `z` pada `zahra` (13 teks nama, contoh `123:280`, `123:397`).
- `Scan QR Code\nArahkan kamera ke Barcode Santri\nuntuk melakukan Absensi` - huruf kecil di awal baris 1 dan 3 (`123:136`).
- Konfirmasi: disengaja atau typo.

#### J.5 Akun
- `Guru\nwellyzahra@gmail.com` di topbar `123:128` dan sidebar `143:1080` - **konsisten** (teks identik 25 karakter; warna #182433 vs #ffffff).

#### J.6 State UI
- Status yang tampil: **Hadir, Alfa, Izin, Sakit** (4 status; `123:282/350/355/360/365/370`, `123:413`, `123:422`, `123:431`). Status lain (mis. Terlambat) **tidak ada** di 53 teks.
- Tombol `Simpan Absensi` (`124:438`) dan `Export` (`142:2082`): hanya satu state statis - **tidak ada node hover/disabled/pressed**, tidak ada node `visible:false`.
- Konfirmasi: status dan state mana yang perlu dirancang.

#### J.7 Ruang kosong
- Sidebar bawah **86 px**; highlight kiri **9 px**; panah topbar kanan **8 px**; panel QR bawah **123 px**; kartu daftar bawah **126 px**; kartu daftar kanan **9 px**; `Tanggal` keluar kartu **8 px** (`123:147` kanan 1382 vs 1374).

**Verifikasi konsistensi:** 15 T (P1=1, P2=6, P3=8) ↔ 14 V (P1=1, P2=6, P3=7; T-14 tanpa V dengan alasan eksplisit) ↔ 7 butir J (`J.1`-`J.7`).

## 10. Keterbatasan Pemeriksaan dan Informasi yang Tidak Diperoleh (I)

### 10.1 Kendala pembacaan FigCraft

- **0 node gagal dibaca**: seluruh **181 node** berhasil dihitung.
- **Tidak ada timeout.** Respons root terdegradasi ke `standard` karena 36 child langsung; tidak ada subtree ter-truncate.
- Satu panggilan sempat gagal karena bridge FigCraft terputus; ping `design-1` berikutnya `connected: true` (14 ms) dan pembacaan diulang berhasil. Tidak ada REST fallback.
- Tidak ada screenshot, PNG, SVG render, atau pemeriksaan piksel; seluruh kesimpulan visual masih potensi dari metadata.

### 10.2 Informasi/atribut yang tidak tersedia

1. **Screenshot/render visual**: tampilan aktual, clipping piksel, posisi glyph, hasil shadow, urutan z tampilan belum diperiksa.
2. **Text alignment dan glyph**: `textAlign` tidak dikembalikan untuk **53/53** teks: `123:123, 123:128, 123:136, 123:142, 123:143, 123:144, 123:145, 123:146, 123:147, 123:274, 123:311, 123:313, 123:315, 123:317, 123:319, 123:280, 131:104, 123:323, 123:325, 123:327, 123:329, 123:331, 123:282, 123:350, 123:355, 123:360, 123:365, 123:370, 123:272, 123:276, 123:278, 123:383, 123:385, 123:387, 131:106, 123:397, 123:401, 123:403, 123:413, 123:422, 123:431, 123:377, 123:379, 123:381, 124:440, 142:2088, 143:1079, 143:1080, 143:1089, 143:1095, 143:1096, 143:1097, 143:1098`.
3. **Metadata font tidak lengkap**: `fontSize` tidak tersedia untuk **3** node (`123:128`, `123:136`, `143:1080`); `fontName` tidak tersedia untuk **1** node (`123:136` - teks `Scan QR Code...`, 69 karakter).
4. **`textAutoResize`**: `HEIGHT` 7 (`123:142, 123:143, 123:144, 123:145, 123:146, 123:147, 142:2088`); `NONE` 46; `lineHeight` AUTO 47 / PIXELS 6.
5. **Prototype/interaksi**: `reactions` tidak dikembalikan untuk seluruh 181 node.
6. **Auto Layout dan constraints**: `layoutMode` tidak dikembalikan untuk node mana pun.
7. **Komponen**: `componentId` tidak dikembalikan untuk 2 INSTANCE (`123:131`, `143:1076`).
8. **Design token/style**: `boundVariables` dan referensi `styles` tidak dikembalikan.
9. **Isi aset gambar**: `143:1083` hanya fill `IMAGE` tanpa imageHash/konten.
10. **`absoluteBoundingBox`**: tidak tersedia; koordinat memakai x/y relatif parent dengan konvensi root-local.
11. **Stroke**: `strokeAlign`/`dashPattern` tidak tersedia untuk 5 entri stroke.
12. **Konteks opacity**: `123:182` RECTANGLE divider 130×2 di (783,288) memiliki opacity paint **0.08** (satu-satunya paint opacity non-1; tidak ada node dengan opacity non-1).
13. **Perilaku fill hidden**: 36 fill `#ffffff` `visible:false` diketahui dari metadata, tetapi tampilan render/ekspornya belum diuji.
14. **Batas visual**: clipping, tabrakan glyph, perataan teks, persepsi kontras, urutan z visual (termasuk tumpukan `123:138`/`123:174`), isi image/vector, dan status data dummy tidak dapat dipastikan tanpa render.

## 11. Rekap, Matriks Prioritas, Rekomendasi, dan Kesimpulan

### 11.1 Rekap jumlah temuan

- **Node unik**: **181 node** (1 root + 36 child langsung + 144 internal); **53 node `TEXT`** (509 karakter); **41 node berchild**; **0 node gagal dibaca**.
- **Temuan terkonfirmasi dari metadata**: **15** (`T-01`–`T-15`; P1 = 1, P2 = 6, P3 = 8).
- **Potensi masalah visual belum diverifikasi**: **14** (`V-01`–`V-13`, `V-15`; P1 = 1, P2 = 6, P3 = 7).
- **Total temuan + potensi visual**: **29**.
- **Perlu konfirmasi konten**: **7 butir** (`J.1`–`J.7`, §9.2).
- **Total butir audit**: **36** (15 temuan metadata + 14 potensi visual + 7 konfirmasi konten).

### 11.2 Matriks prioritas

| Prioritas | Temuan terkonfirmasi | Potensi visual | Total | Fokus |
|---|---:|---:|---:|---|
| **P0** | 0 | 0 | 0 | Tidak ada temuan yang terbukti kritis/blocking. |
| **P1** | 1 (`T-01`) | 1 (`V-01`) | 2 | Kontras menu aktif 1.86:1 dan label keluar highlight. |
| **P2** | 6 (`T-02`–`T-05`, `T-11`, `T-13`) | 6 (`V-02`–`V-05`, `V-11`, `V-13`) | 12 | Panah topbar/vector, sidebar/highlight, panah navigasi, teks status keluar chip, `Tanggal` keluar kartu. |
| **P3** | 8 (`T-06`–`T-10`, `T-12`, `T-14`, `T-15`) | 7 (`V-06`–`V-10`, `V-12`, `V-15`) | 15 | Ikon sidebar, hidden fill, logo, topbar, palet status, frame duplikat, frame kosong, tombol. |
| **Total** | **15** | **14** | **29** | |

### 11.3 Urutan rekomendasi verifikasi/perbaikan

1. **Render visual lebih dulu (P1)** - periksa menu aktif `Jadwal Mengajar` (`T-01`).
2. **Perbaiki kontras menu aktif (P1)** - ubah teks `143:1095`/highlight `143:1085`; selaraskan label (kanan 20, bawah 2).
3. **Rapikan P2** - panah topbar (`T-02`), vector overshoot termasuk varian 14×29 (`T-03`), sidebar/highlight (`T-04`), panah navigasi (`T-05`), chip vs teks status (`T-11`), `Tanggal` keluar kartu (`T-13`).
4. **Rapikan P3** - ikon sidebar (`T-06`), hidden fill (`T-07`), logo (`T-08`), topbar (`T-09`), palet status (`T-10`), frame duplikat (`T-12`), frame kosong (`T-14`), tombol (`T-15`).
5. **Konfirmasi konten (J.1–J.7)** sebelum desain dijadikan acuan final.

### 11.4 Kesimpulan status audit

- **Audit metadata: lengkap** - seluruh **181 node** berhasil dibaca; identitas frame, fungsi halaman, hierarki, **53 teks**, warna, properti visual, geometri, dan kontras telah didokumentasikan. Total temuan metadata **15** (P1 = 1, P2 = 6, P3 = 8).
- **Audit visual: belum lengkap** - belum ada pemeriksaan screenshot/render; **14 potensi visual** tetap berstatus potensi.
- **Konten**: **7 butir** perlu konfirmasi (`J.1`–`J.7`).
- **Hubungan halaman**: `Desktop - 24` adalah halaman peran **Guru** (lima menu sidebar, aktif Jadwal Mengajar) berisi Absensi scan QR + dua daftar kehadiran + Simpan/Export; halaman penuh tersendiri, bukan modal/state overlay. Pasangan kembar yang tercatat tetap hanya **Desktop - 16 & Desktop - 17**.
- **Read-only**: tidak ada perubahan pada desain Figma, source code aplikasi, database, maupun commit Git. Dokumentasi audit disimpan di `docs/audit-figma/desktop-24.md`.
