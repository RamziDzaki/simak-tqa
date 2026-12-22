# Audit Desain Figma — Halaman Kelola Nilai Santri (Guru) (`Desktop - 31`)

> Audit dilakukan **read-only** menggunakan FigCraft pada channel **`design-1`**.
> File: **TQA Darussalam (Copy)** · Page: **Page 1** · Frame: **Desktop - 31** (`139:1055`) · Tanggal audit: 2026-12-21 s.d. 2026-12-22.
> Tidak ada perubahan pada desain Figma, source code aplikasi, database, maupun Git.
> Pembacaan menggunakan `ping` dan `nodes(method: "get")`/`nodes(method: "get_batch")`. Screenshot/render visual belum diperiksa.
> Pemetaan bagian laporan: **A** = §1–2, **B** = §3, **C** = §4–5, **D** = §5, **E** = §6, **F** = §7, **G** = §8, **H** = §9.1, **I** = §10, **J** = §9.2.
> Konvensi koordinat: **root-local** (0..1440 × 0..1024) memakai `x`/`y` FigCraft apa adanya; anak GROUP **tidak** menambah offset GROUP, anak FRAME menambah posisi frame induknya.
> Rujukan halaman: `Desktop - 31` adalah halaman peran **Guru** (lima entri sidebar; menu aktif **Kelola Nilai**) berupa **halaman penuh baru**: kartu info, tabel 6 baris santri + nilai, pagination, tombol Simpan Semua Nilai, dan 12 panah spinner. Pasangan kembar yang tercatat tetap hanya **Desktop - 16 & Desktop - 17**.

## 0. Langkah 0 — Rekonsiliasi Daftar Frame Page 1

Koneksi FigCraft channel **`design-1`** aktif (`connected: true`, latensi **4 ms** pada ping terakhir; 3 ms pada Tahap 1). Dokumen **TQA Darussalam (Copy)**, `Page 1` memiliki **32 frame top-level** bernama `Desktop - *`; seluruhnya berukuran **1440 × 1024**. Daftar frame mengacu pada `point.md` (Daftar 32 Frame Page 1); audit ini membaca hanya node target `139:1055`.

| No | Nama Frame | Node ID | Ukuran | Status sebelum/setelah audit Desktop - 31 |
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
| 27 | Desktop - 31 | `139:1055` | 1440×1024 | Diaudit di dokumen ini |
| 28 | Desktop - 32 | `139:1297` | 1440×1024 | Belum diaudit |
| 29 | Desktop - 33 | `143:1259` | 1440×1024 | Belum diaudit |
| 30 | Desktop - 34 | `329:286` | 1440×1024 | Belum diaudit |
| 31 | Desktop - 35 | `329:441` | 1440×1024 | Belum diaudit |
| 32 | Desktop - 36 | `359:134` | 1440×1024 | Belum diaudit |

**Rekap Langkah 0:**
- Total frame top-level di Page 1: **32**, semuanya `1440×1024`.
- Sudah diaudit sebelum dokumen ini: **26**.
- Setelah audit Desktop - 31: progres **27 dari 32 frame**.
- Frame berikutnya sesuai urutan Page 1: **Desktop - 32 (`139:1297`)**.
- **Desktop - 8, Desktop - 12, Desktop - 20, dan Desktop - 26 tidak ditemukan** di Page 1.

## 1. Identitas Frame dan Status Koneksi FigCraft (A)

| Pemeriksaan | Hasil |
|---|---|
| Channel | `design-1` (`connected: true`) |
| Koneksi | Ping FigCraft `connected: true`, latensi **4 ms** |
| Dokumen | `TQA Darussalam (Copy)` |
| Page | `Page 1` |
| Node root | `139:1055`, nama `Desktop - 31`, tipe `FRAME` |
| Posisi root di page | `x=14431`, `y=4615` |
| Ukuran root | `1440 × 1024 px` |
| Fill root | `#f9fafc`, visible, opacity 1 |
| Corner radius root | `0` |
| `clipsContent` root | `true` |
| Effects root | Tidak ada |
| `visible: false` | **0 node** |
| Hidden fill | **31 node** (`#ffffff`, `visible:false` pada 29 FRAME + 2 INSTANCE; root `139:1055` tidak termasuk karena fill-nya `#f9fafc`) |
| Jumlah child langsung | **18 node** (4 `TEXT` + 14 non-teks) |
| Total node unik | **146 node** = 1 root + 18 child langsung + **127 internal** |
| Kedalaman maksimum | Level **3** di bawah root |
| Distribusi kedalaman | depth 0 = 1; depth 1 = 18; depth 2 = 89; depth 3 = 38 |
| Node gagal diperoleh | **0 node** — seluruh 146 node berhasil dibaca |

Distribusi tipe seluruh 146 node:

| Tipe | Total | Root | Langsung root | Internal |
|---|---:|---:|---:|---:|
| `FRAME` | 30 | 1 | 7 | 22 |
| `VECTOR` | 44 | 0 | 0 | 44 |
| `TEXT` | 36 | 0 | 4 | 32 |
| `RECTANGLE` | 27 | 0 | 2 | 25 |
| `GROUP` | 7 | 0 | 4 | 3 |
| `INSTANCE` | 2 | 0 | 1 | 1 |
| **Total** | **146** | **1** | **18** | **127** |

- **0 node** `visible:false`; seluruh node visible true.
- Respons root **tidak** terdegradasi (`_degraded: false`); 0 subtree ter-truncate.
- Tidak ada `layoutMode`, `constraints`, `reactions`, `boundVariables`, atau referensi style yang dikembalikan.

## 2. Fungsi dan Isi Halaman (A)

`Desktop - 31` adalah halaman **daftar santri + nilai** untuk peran **Guru**. Frame top-level penuh `1440×1024` dengan sidebar, topbar, divider, kartu info, tabel santri, pagination, dan aksi simpan. Berdasarkan data:

- **Peran pengguna**: Guru — `Guru` / `wellyzahra@gmail.com` di topbar (`139:1095`) dan sidebar (`143:1228`).
- **Lima entri sidebar**: `Dashboard` (`143:1237`), `Jadwal Mengajar` (`143:1243`), `Absensi Guru` (`143:1244`), `Kelola Nilai` (`143:1245`), `Logout` (`143:1246`). Menu aktif: **Kelola Nilai**, ditandai highlight `143:1235` (345×71 di `(-9,563)`).
- **Kartu info** `139:1226` (963×202): `Mutawassit  A / Tafsir / 14.00 - 16.00 / Welly Zahra M, Kom` (`139:1228`), ikon `139:1229`/`139:1231`/`139:1237` dan badge `139:1239` 99×99.
- **Tabel** (`Group 12` `139:885`): header `NO`, `Nama Santri`, `Nilai` (`139:941`-`139:943`), 6 baris santri (`139:953`-`139:964`) dengan nilai `90` ×6 (`142:2011`, `142:2035`, `142:2033`, `142:2043`, `142:2041`, `142:2059`), 6 divider, tombol `Simpan Semua Nilai` (`142:2070`/`142:2078`/`142:2072`).
- **Pagination** (`Group 13` `139:1270`): 6 kotak, label `1 2 ... 7`, 2 panah.
- **Kolom input nilai** (`Group 29` `371:123`): 6 kotak input 224×48, 6 teks `90`, dan 12 panah spinner.
- **Tanpa modal, dropdown terbuka, empty/error/loading state, atau footer.** State UI statis default.
- **Bukan modal/state overlay**: seluruh 146 node dienumerasi; tidak ada scrim/backdrop atau container dialog.

## 3. Struktur Layout dan Hierarki Node (B)

### 3.1 Fakta struktur

- Root `139:1055` memiliki **18 child langsung**: `Group 28` sidebar (`143:1222`), 5 elemen topbar (`139:1090`, `139:1091`, `139:1095`, `139:1096`, `139:1098`), divider (`139:1099`), kartu info (`139:1226`, `139:1228`, `139:1229`, `139:1231`, `139:1237`, `139:1239`), `Group 12` (`139:885`), `Group 13` (`139:1270`), `Group 29` (`371:123`), teks tombol (`142:2078`), dan frame ikon (`142:2072`).
- **Tidak ada wrapper halaman**; posisi diatur manual. Sidebar berada di GROUP `Group 28` (`143:1222`, 380×1110 di `(-22,0)`).
- **36 node `TEXT`**: 4 child langsung root + 32 internal.
- **`Group 28` (`143:1222`)**: GROUP 380×1110; total **32 node termasuk dirinya**.
- **`Group 12` (`139:885`)**: GROUP 963×643; **25 child langsung** (kartu, header band, 3 header, 6 divider, 6 nomor, 6 nama, tombol dan ikonnya).
- **`Group 13` (`139:1270`)**: GROUP 245×36; **12 child langsung** (6 kotak pagination, 4 label, 2 panah).
- **`Group 29` (`371:123`)**: GROUP 227×368; **24 child langsung** (6 kotak input, 6 teks `90`, 12 panah spinner).
- **2 INSTANCE**: `139:1098` (49×48) dan `143:1224` (61×55), keduanya `qlementine-icons:user-16`.
- **7 GROUP**: `139:1092`, `139:1232`, `139:885`, `139:1270`, `142:2073`, `371:123`, `143:1222`.
- **39 node yang memiliki child** (dari 146 node).
- **31 hidden fill** `#ffffff` (29 FRAME + 2 INSTANCE).
- Tidak ada Auto Layout, constraints, reactions, atau boundVariables yang dikembalikan.

### 3.2 Pengelompokan konseptual node

| Kelompok | Child langsung root | Total node |
|---|---:|---:|
| Root frame | - | 1 |
| Sidebar `Group 28` | 1 | 32 |
| Topbar/header | 5 | 11 |
| Divider | 1 | 1 |
| Kartu info (6 elemen) | 6 | 9 |
| `Group 12` tabel + tombol | 1 | 52 |
| `Group 13` pagination | 1 | 13 |
| `Group 29` input nilai | 1 | 25 |
| Teks tombol + ikon | 2 | 2 |
| **Total** | **18** | **146** |

### 3.3 Pohon hierarki ringkas

```text
Desktop - 31 (139:1055, FRAME 1440×1024, clipsContent:true, 18 child langsung)
├─ Group 28 (143:1222, GROUP 380×1110 at -22,0; 18 child + 13 descendant):
│  143:1223 RECT bg sidebar; 143:1235 RECT highlight; 143:1225 FRAME logo;
│  143:1231 RECT image; 143:1224 INSTANCE user (+2); 143:1229 FRAME hamburger;
│  7 TEXT brand/akun/menu; 143:1238, 143:1247, 143:1249, 143:1252 FRAME ikon; 143:1255 VECTOR
├─ Topbar: 139:1090 TEXT tanggal; 139:1095 TEXT akun; 139:1098 INSTANCE user (+2);
│  139:1091 FRAME bell (→139:1092 GROUP →2); 139:1096 FRAME panah (→139:1097 VECTOR)
├─ Divider: 139:1099 RECT 1082×2
├─ Kartu info: 139:1226 RECT 963×202; 139:1228 TEXT; 139:1229/139:1231/139:1237 FRAME ikon;
│  139:1239 FRAME 99×99 (→139:1240 FRAME, 139:1242 FRAME →139:1243 VECTOR #0c6b53 w4)
├─ Group 12 (139:885, GROUP 963×643):
│  139:886 kartu putih 963×532; 139:939 band header + 139:940 strip; 3 header;
│  6 divider #e9edf0; 6 nomor; 6 nama; 142:2070 tombol #0c6b53
├─ Group 13 (139:1270, GROUP 245×36):
│  6 kotak pagination 35×33; 4 label; 2 panah 18×36
├─ Group 29 (371:123, GROUP 227×368):
│  6 kotak input 224×48; 6 TEKS 90; 12 panah spinner 18×36
└─ 142:2078 TEXT Simpan Semua Nilai; 142:2072 FRAME ikon 33×33 (→142:2073 GROUP)
```

## 4. Inventaris Komponen Non-Teks (110 Node) (C)

> Seluruh **36 node `TEXT`** dirinci pada §5. Bagian ini memuat **110 node non-teks** = root 1 + 14 child langsung non-teks + 95 internal.

### 4.1 INSTANCE (2)

| Node ID | Nama komponen | Ukuran | Induk | Child |
|---|---|---|---|---|
| `139:1098` | qlementine-icons:user-16 | 49×48 | `139:1055` | 2 |
| `143:1224` | qlementine-icons:user-16 | 61×55 | `143:1222` | 2 |

### 4.2 FRAME (30 - termasuk root)

| Node ID | Nama | Ukuran | Induk | Child |
|---|---|---|---|---|
| `139:1055` | Desktop - 31 | 1440×1024 | - | 18 |
| `139:1091` | akar-icons:bell | 40×40 | `139:1055` | 1 |
| `139:1096` | weui:arrow-outlined | 23×46 | `139:1055` | 1 |
| `139:1229` | eos-icons:storage-class | 24×24 | `139:1055` | 1 |
| `139:1231` | andrsrxn:calendar-days | 24×24 | `139:1055` | 1 |
| `139:1237` | icon-park-solid:people | 20×20 | `139:1055` | 1 |
| `139:1239` | icon-park-solid:round | 99×99 | `139:1055` | 2 |
| `139:1240` | icon-park-solid:round | 99×99 | `139:1239` | 1 |
| `139:1242` | akar-icons:arrow-right | 48×48 | `139:1239` | 1 |
| `139:1272` | weui:arrow-outlined | 18×36 | `139:1270` | 1 |
| `139:1283` | weui:arrow-outlined | 18×36 | `139:1270` | 1 |
| `142:2072` | akar-icons:save | 33×33 | `139:1055` | 1 |
| `141:1629` | weui:arrow-outlined | 18×36 | `371:123` | 1 |
| `142:2021` | weui:arrow-outlined | 18×36 | `371:123` | 1 |
| `142:2045` | weui:arrow-outlined | 18×36 | `371:123` | 1 |
| `142:2061` | weui:arrow-outlined | 18×36 | `371:123` | 1 |
| `142:2048` | weui:arrow-outlined | 18×36 | `371:123` | 1 |
| `142:2024` | weui:arrow-outlined | 18×36 | `371:123` | 1 |
| `142:2004` | weui:arrow-outlined | 18×36 | `371:123` | 1 |
| `142:2027` | weui:arrow-outlined | 18×36 | `371:123` | 1 |
| `142:2051` | weui:arrow-outlined | 18×36 | `371:123` | 1 |
| `142:2054` | weui:arrow-outlined | 18×36 | `371:123` | 1 |
| `142:2064` | weui:arrow-outlined | 18×36 | `371:123` | 1 |
| `142:2030` | weui:arrow-outlined | 18×36 | `371:123` | 1 |
| `143:1225` | icon-park-solid:round | 69×69 | `143:1222` | 1 |
| `143:1229` | lucide:text-align-justify | 54×54 | `143:1222` | 1 |
| `143:1238` | boxicons:dashboard-alt-filled | 46×46 | `143:1222` | 4 |
| `143:1247` | fluent:calendar-agenda-clock-16-regular | 47×47 | `143:1222` | 1 |
| `143:1249` | carbon:report | 45×45 | `143:1222` | 2 |
| `143:1252` | basil:logout-solid | 37×37 | `143:1222` | 2 |

**Tidak ada FRAME tanpa child** di frame ini.

### 4.3 GROUP (7)

| Node ID | Nama | Ukuran | Induk | Child |
|---|---|---|---|---|
| `139:1092` | Group | 26.67×33.33 | `139:1091` | 2 |
| `139:1232` | Group | 17.98×19.68 | `139:1231` | 4 |
| `139:885` | Group 12 | **963×643** | `139:1055` | **25** |
| `139:1270` | Group 13 | **245×36** | `139:1055` | **12** |
| `142:2073` | Group | 24.75×24.75 | `142:2072` | 3 |
| `371:123` | Group 29 | **227×368** | `139:1055` | **24** |
| `143:1222` | Group 28 | 380×1110 | `139:1055` | 18 |

### 4.4 Isi tiga group besar

- **`139:885` Group 12** - wadah tabel: `139:886` kartu putih 963×532 di (417,373); band header `139:939` 963×77 + strip `139:940` 963×21; header `NO`/`Nama Santri`/`Nilai`; 6 divider `#e9edf0` 953×2; 6 nomor; 6 nama; tombol `142:2070` 239×52 `#0c6b53` di (1093,262) dengan teks `142:2078` dan ikon `142:2072`.
- **`139:1270` Group 13** - pagination: 6 kotak 35×33 putih ber-stroke `#000000` w1 (x 761/803/845/887/929/971, y 854), 4 label (`1 2 ... 7`), 2 panah 18×36 (`139:1272` di (981,853), `139:1283` di (786,889)).
- **`371:123` Group 29** - kolom input nilai: 6 kotak input 224×48 (y 456/521/585/650/714/776), 6 teks `90`, 12 panah 18×36 berpasangan kiri/kanan (x 1221 & 1229).

### 4.5 Pagination dan tombol

- Pagination **punya kotak**: 6 RECTANGLE 35×33 (`139:1282`, `139:1280`, `139:1278`, `139:1276`, `139:1274`, `139:1271`), 4 label di kotak 2-5, kotak 1 & 6 kosong.
- Tombol `Simpan Semua Nilai` **punya latar**: `142:2070` RECTANGLE 239×52 `#0c6b53` di dalam `Group 12`.

### 4.6 Hidden fill #ffffff: 31 node (29 FRAME + 2 INSTANCE)

- INSTANCE (2): `139:1098, 143:1224`
- FRAME (29): `139:1091, 139:1096, 139:1229, 139:1231, 139:1237, 139:1239, 139:1240, 139:1242, 139:1272, 139:1283, 142:2072, 141:1629, 142:2021, 142:2045, 142:2061, 142:2048, 142:2024, 142:2004, 142:2027, 142:2051, 142:2054, 142:2064, 142:2030, 143:1225, 143:1229, 143:1238, 143:1247, 143:1249, 143:1252`
- Root `139:1055` tidak termasuk (fill `#f9fafc`).

## 5. Tipografi dan Seluruh Teks (36 Node `TEXT`) (D)

### 5.1 Aturan global seluruh 36 teks

- **Font family**: Poppins untuk 35 teks - **SemiBold 28**, **Bold 3**, **Medium 4**; **1 teks tidak mengembalikan `fontName`** (`139:1228`).
- **Font size**: 15 (1), 16 (18), 18 (4), 19 (3), 21 (5), 24 (1), 25 (1); **tidak dikembalikan (3)**: `139:1095`, `139:1228`, `143:1228`.
- **Line height**: `AUTO` untuk **35 teks**; **tidak tersedia (1)**: `139:1228`.
- **Letter spacing**: `PERCENT 0` untuk **36 teks**.
- **Text auto resize**: `NONE` untuk **35 teks**; `HEIGHT` untuk **1 teks** (`139:1228`).
- **Alignment**: `textAlign` **tidak dikembalikan untuk 36/36 teks**.
- **Fill teks**: `#182433` (25), `#ffffff` (8), `#0c6b53` (3).
- Bounding box adalah text box/line box metadata, **bukan** batas glyph aktual.
- Total karakter seluruh teks: **355**.

### 5.2 Seluruh teks (koordinat root-local)

**Sidebar (7 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Box (x,y; W×H) | Kar. |
|---:|---|---|---|---|---:|
| 1 | `143:1227` | `TQA Darussalam` | SemiBold 25; `#ffffff` | (74,203); 246×52 | 14 |
| 2 | `143:1228` | `Guru`<br>`wellyzahra@gmail.com` | SemiBold; size —; `#ffffff` | (103,265); 218×79 | 25 |
| 3 | `143:1237` | `Dashboard` | SemiBold 21; `#ffffff` | (108,366); 246×52 | 9 |
| 4 | `143:1243` | `Jadwal Mengajar` | SemiBold 21; `#ffffff` | (110,442); 246×52 | 15 |
| 5 | `143:1244` | `Absensi Guru` | SemiBold 21; `#ffffff` | (112,511); 246×52 | 12 |
| 6 | `143:1245` | `Kelola Nilai` | SemiBold 21; `#ffffff` | (110,584); 246×52 | 12 |
| 7 | `143:1246` | `Logout` | SemiBold 21; `#ffffff` | (110,650); 246×52 | 6 |

**Topbar (2 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Box | Kar. |
|---:|---|---|---|---|---:|
| 8 | `139:1090` | `Kamis, 15 Oktober  2026` | SemiBold 24; `#182433` | (393,47); 297×38 | 23 |
| 9 | `139:1095` | `Guru`<br>`wellyzahra@gmail.com` | SemiBold; size —; `#182433` | (1152,26); 218×79 | 25 |

**Kartu info (1 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Box | Kar. |
|---:|---|---|---|---|---:|
| 10 | `139:1228` | `Mutawassit  A`<br>`         Tafsir`<br>`         14.00 - 16.00`<br>`         Welly Zahra M, Kom` | font/size/lineHeight —; `#182433` | (560,170); 435×147 | 80 |

**Tabel (27 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Box | Kar. |
|---:|---|---|---|---|---:|
| 11 | `139:941` | `NO` | Bold 19; `#0c6b53` | (458,401); 120×52 | 2 |
| 12 | `139:942` | `Nama Santri` | Bold 19; `#0c6b53` | (530,401); 145×52 | 11 |
| 13 | `139:943` | `Nilai` | Bold 19; `#0c6b53` | (1101,398); 120×52 | 5 |
| 14 | `139:953` | `1` | SemiBold 16; `#182433` | (466,469); 24×34 | 1 |
| 15 | `139:954` | `2` | SemiBold 16; `#182433` | (465,537); 24×34 | 1 |
| 16 | `139:955` | `3` | SemiBold 16; `#182433` | (465,595); 24×34 | 1 |
| 17 | `139:956` | `4` | SemiBold 16; `#182433` | (465,659); 24×34 | 1 |
| 18 | `139:957` | `5` | SemiBold 16; `#182433` | (465,721); 24×34 | 1 |
| 19 | `139:958` | `6` | SemiBold 16; `#182433` | (466,788); 24×34 | 1 |
| 20 | `139:959` | `Maysa Suwandi Putri` | SemiBold 16; `#182433` | (530,469); 179×34 | 19 |
| 21 | `139:960` | `Ramzi Dzaki` | SemiBold 16; `#182433` | (530,533); 158×34 | 11 |
| 22 | `139:961` | `Ramzi Dzaki` | SemiBold 16; `#182433` | (530,597); 158×34 | 11 |
| 23 | `139:962` | `Ramzi Dzaki` | SemiBold 16; `#182433` | (530,658); 158×34 | 11 |
| 24 | `139:963` | `Ramzi Dzaki` | SemiBold 16; `#182433` | (530,724); 158×34 | 11 |
| 25 | `139:964` | `Ramzi Dzaki` | SemiBold 16; `#182433` | (530,787); 158×34 | 11 |
| 26 | `142:2011` | `90` | SemiBold 16; `#182433` | (1064,468); 179×34 | 2 |
| 27 | `142:2035` | `90` | SemiBold 16; `#182433` | (1064,533); 179×34 | 2 |
| 28 | `142:2033` | `90` | SemiBold 16; `#182433` | (1064,598); 179×34 | 2 |
| 29 | `142:2043` | `90` | SemiBold 16; `#182433` | (1064,663); 179×34 | 2 |
| 30 | `142:2041` | `90` | SemiBold 16; `#182433` | (1064,727); 179×34 | 2 |
| 31 | `142:2059` | `90` | SemiBold 16; `#182433` | (1064,788); 179×34 | 2 |
| 32 | `142:2078` | `Simpan Semua Nilai` | SemiBold 15; `#ffffff` | (1153,280); 165×25 | 18 |
| 33 | `139:1281` | `1` | Medium 18; `#182433` | (807,859); 28×23 | 1 |
| 34 | `139:1279` | `2` | Medium 18; `#182433` | (849,859); 28×23 | 1 |
| 35 | `139:1277` | `...` | Medium 18; `#182433` | (891,854); 28×23 | 3 |
| 36 | `139:1275` | `7` | Medium 18; `#182433` | (931,858); 28×23 | 1 |

### 5.3 Ringkasan teks

| Font | Jumlah | Ukuran | Jumlah | Warna | Jumlah |
|---|---|---|---|---|---|
| Poppins SemiBold | 28 | 15 | 1 | #182433 | 25 |
| Poppins Bold | 3 | 16 | 18 | #ffffff | 8 |
| Poppins Medium | 4 | 18 | 4 | #0c6b53 | 3 |
| Tidak tersedia | 1 (139:1228) | 19 | 3 | | |
| | | 21 | 5 | | |
| | | 24 | 1 | | |
| | | 25 | 1 | | |
| | | Tidak tersedia | 3 (139:1095, 139:1228, 143:1228) | | |

### Verifikasi konsistensi

- 7 + 2 + 1 + 27 = **36 teks** = 36 node TEXT (4 langsung root + 32 internal).
- Total karakter = **355** = totalChars.
- 1 root + 18 child langsung + 127 internal = **146** = jumlah kolom Total distribusi tipe = jumlah seluruh bucket kedalaman (1+18+89+38).

## 6. Warna dan Seluruh Properti Visual (E)

### 6.1 Fill dan palet warna

| Warna / tipe fill | Total | Visible | Hidden |
|---|---:|---:|---:|
| `#ffffff` | 66 | 35 | 31 |
| `#182433` | 25 | 25 | 0 |
| `#465362` | 17 | 17 | 0 |
| `#0c6b53` | 7 | 7 | 0 |
| `#e9edf0` | 6 | 6 | 0 |
| `#f1f7f5` | 2 | 2 | 0 |
| `#000000` | 2 | 2 | 0 |
| `#e5f4f1` | 1 | 1 | 0 |
| `#f9fafc` | 1 | 1 | 0 |
| `#dce2e7` | 1 | 1 | 0 |
| `#2dd4c0` | 1 | 1 | 0 |
| **Total SOLID** | **129** | | |
| IMAGE (`143:1231`) | **1** | 1 | 0 |
| **Total fill** | **130** | | |

- `#2dd4c0` bagian palet utama (highlight 143:1235).
- **Tidak ada chip status berwarna**: tidak ada fill `#e6f8ec`, `#fee2e2`, `#fef3c7`, `#e4efff` - palet status tidak muncul; palet brand/neutral saja.
- Warna di luar palet dominan: `#647182` tidak ada di frame ini; yang ada `#e5f4f1`, `#f1f7f5`, `#e9edf0`, `#000000`, shadow `#61b55c80`.

### 6.2 Stroke, radius, shadow, dan effects

- **Stroke (26 entri)**: `#465362` w2 `139:1093`, `139:1094`; `#dce2e7` w1 `139:1226`, `142:2009`, `142:2017`, `142:2019`, `142:2037`, `142:2057`, `142:2039`; `#465362` w1.5 `139:1234`, `139:1235`, `139:1236`; `#000000` w2 `139:1238`; `#0c6b53` w4 `139:1243`; `#0c6b53` w1 `142:2070`; `#000000` w1 `139:1271`, `139:1274`, `139:1276`, `139:1278`, `139:1280`, `139:1282`; `#ffffff` w2 `142:2074`, `142:2075`, `142:2076`, `143:1226`; `#ffffff` w5 `143:1230`.
- **Radius**: **146 node** = `0` (78) + `2` (6) + `5` (9) + `10` (8) + `30` (1) + `60` (1) + **tanpa atribut** (43).
- **Shadow**: `DROP_SHADOW` r4 `#61b55c80` opacity 0.5 offset (0,4) pada **2 node**: `139:1226`, `139:886`.
- **Opacity non-1**: node `139:1233` = **0.2** (vector di grup ikon kalender); paint opacity non-1: tidak ada.
- Tidak ada `layoutMode`, `constraints`, `reactions`, `boundVariables`, atau referensi style yang dikembalikan.

### 6.3 Kontras terhitung dari HEX metadata

| Pasangan | Rasio | Konteks |
|---|---:|---|
| `#ffffff` / `#2dd4c0` | **1.86:1** | highlight `143:1235`, label `143:1245` - **gagal** |
| `#0c6b53` / `#f1f7f5` | 5.97:1 | header `139:941`/`139:942`/`139:943` di band `139:939` |
| `#182433` / `#ffffff` | 15.68:1 | teks kartu `139:1228` di `139:1226` |
| `#ffffff` / `#0c6b53` | 6.47:1 | `Simpan Semua Nilai` `142:2078` di `142:2070` |

### 6.4 Perbandingan palet status

**Tidak ada chip status** di frame ini - dikonfirmasi. Palet status Desktop - 22/24/28/29/30, 19/21, dan admin tidak muncul; hanya palet brand/neutral.

### Verifikasi konsistensi

- Fill: 11 warna = **129 solid** + 1 IMAGE = 130.
- Radius: 78+6+9+8+1+1+43 = **146** = jumlah node.
- INSTANCE 2, GROUP 7, FRAME 30 = distribusi tipe Tahap 1.
- Hidden fill 31 = 29 FRAME + 2 INSTANCE.
- Teks: 35 AUTO + 1 tidak tersedia = 36; 35 NONE + 1 HEIGHT = 36.
- Stroke: 2+7+3+1+1+1+6+4+1 = 26.

## 7. Posisi, Ukuran, Alignment, dan Overflow (F)

**Rumus konversi (satu kalimat):** root-local(n) = x/y FigCraft apa adanya + offset ancestor FRAME/INSTANCE saja (GROUP dilewati) - terbukti `Group 28` `143:1222` di `(-22,0)` sama dengan anak pertamanya `143:1223` di `(-22,0)`; halaman = (14431 + x, 4615 + y).

### 7.1 Sidebar (`Group 28`)
- Latar `143:1223`: `(-22,0)` 380×1110 → keluar root **kiri 22, bawah 86**.
- Highlight `143:1235`: `(-9,563)` 345×71 → keluar kiri **9**.
- Label `Kelola Nilai` `143:1245`: `(110,584)` 246×52 → kanan **356** vs **336** = overflow **kanan 20**; bawah **636** vs **634** = overflow **bawah 2**; pusat **dx 69.5, dy 11.5**.
- Pitch 5 label: **76/69/73/66**.
- Ikon 46/47/40/45/37; pusat x 57/56.5/61/58.5/57.5; dCy **-10/-14.5/-12/-9.5/-11.5**.

### 7.2 Logo
- Frame `143:1225`: `(143,134)` 69×69; image `143:1231`: `(129,126)` 98×63 → overlap **69×55**.
- Hamburger `143:1229`: `(20,46)` 54×54.

### 7.3 Topbar
- Pusat y: user `139:1098` 57 · bell `139:1091` 58 · akun `139:1095` 65.5 · tanggal `139:1090` 66 · panah `139:1096` 71 → rentang **14 px**.
- Panah `139:1096`: `(1425,48)` 23×46 → kanan 1448, **keluar root 8 px**; vector `139:1097`: melewati frame **9.0465/14.2983**, keluar root **17.046**.

### 7.4 Divider
- `139:1099`: `(358,115)` 1082×2 → tepi kanan **1440** (tepat); jarak ke kartu info **27 px**.

### 7.5 Kartu info (139:1226)
- `(411,144)` 963×202; teks `139:1228` `(560,170)` 435×147.
- Ikon `139:1229` (559,217) 24×24 · `139:1231` (558,251) 24×24 · `139:1237` (563,285) 20×20 · `139:1239` (424,191) **99×99** → seluruhnya **di dalam kartu** (99×99: kanan 523 ≤ 1374, bawah 290 ≤ 346) - **tidak ada overflow**.
- `139:1243`: VECTOR 32×28 di `(512,227)`, induk `139:1242`, stroke `#0c6b53` **w4**.

### 7.6 Group 12 (139:885)
- Group `(417,262)` 963×643 → **atas = tombol (262)**, **bawah = kartu tabel (905)**: mencakup tombol + kartu = 643.
- Kartu `139:886` `(417,373)` 963×532 (shadow).
- Band header `139:939` 963×77 + strip `139:940` 963×21 → overlap **963×21**.
- 6 divider `139:947`-`139:952`: x **422..1375** (953) - di dalam kartu.
- Header: `NO` (458,401) · `Nama Santri` (530,401) · `Nilai` (1101,398).
- Nomor y `469/537/595/659/721/788` → pitch **68/58/64/62/67**.
- Tombol `142:2070` `(1093,262)` 239×52 `#0c6b53` → **di dalam bbox kartu info** (overlap 239×52) tetapi induk `Group 12`; 59 px di atas kartu tabel (373 - 314). Teks `142:2078` (1153,280) 165×25 di dalam tombol; ikon `142:2072` (1107,274) 33×33.

### 7.7 Group 13 (139:1270) - pagination
- `(761,853)` 245×36 → di dalam kartu tabel (373..905).
- 6 kotak 35×33 y 854, x `761/803/845/887/929/971`; label di kotak 2-5; **kotak 1 & 6 kosong**.
- Panah `139:1272` `(981,853)` 18×36 → **overlap kotak 6 18×33**; vector `139:1273` keluar **7.08/11.19**.
- Panah `139:1283` `(786,889)` 18×36 → 2 px di bawah kotak (887), bawah 925 = **20 px di bawah kartu tabel** (Desktop - 22/29: 18 px); vector `139:1284` keluar **7.08/11.19**.

### 7.8 Group 29 (371:123) - input nilai
- `(1039,456)` 227×368 → kanan **174 px** dari root, bawah **200 px** dari root.
- 6 kotak input 224×48 (`142:2009`, `142:2017`, `142:2019`, `142:2039`, `142:2037`, `142:2057`).
- 6 teks `90` semuanya di dalam kotak input (margin ~25/12/20/2).
- 12 panah 18×36 dalam 6 pasang (x 1221 & 1229): pasangan **overlap 10×36** (pasangan 6: 12×36); panah overlap kotak input **18×5..8** dan **18×13..15**; semua vector **7.08/11.19**.

### 7.9 Jarak dan batas root
- Divider → kartu info **27**; kartu info bawah 346 → kartu tabel 373 **27**.
- `Group 12` kanan 1380 → root **60**; `Group 13` bawah 889 → root **135**; `Group 29` kanan **174**, bawah **200**.
- Keluar root: sidebar kiri 22/bawah 86; highlight kiri 9; panah topbar kanan 8 (vector 17.046). Logo tidak keluar root.

### 7.10 Cek overflow seluruh panah

| Panah | Ukuran | Vector overflow |
|---|---|---|
| 139:1096 (topbar) | 23×46 | 9.0465 / 14.2983 |
| 139:1272, 139:1283 (pagination) | 18×36 | 7.08 / 11.19 |
| 12 panah di 371:123 | 18×36 | 7.08 / 11.19 (semua) |

## 8. Temuan Terkonfirmasi dari Metadata (11 Temuan) (G)

Total temuan **Desktop - 31 = 11** (`T-01`–`T-11`; **P1 = 2, P2 = 3, P3 = 6**).

**Konfirmasi 11 pola sistemik:**

| Pola | Ada? | Node ID / angka | Prio |
|---|---|---|---|
| 1. Panah topbar ter-clip | **ADA** (T-02) | `139:1096`/`139:1097`; frame keluar root 8; vector 9.0465/14.2983, root 17.046 | P2 |
| 2. Highlight menu aktif 1.86:1 | **ADA** (T-01) | `143:1235`/`143:1245`; 1.86:1; kanan 20/bawah 2; dx 69.5/dy 11.5 | P1 |
| 3. Sidebar/highlight keluar root | **ADA** (T-04) | `143:1223` kiri 22/bawah 86; `143:1235` kiri 9 | P2 |
| 4. Ikon sidebar tidak seragam | **ADA** (T-05) | ukuran 37-47; pusat x 56.5-61; pitch 66-76; dCy 9.5-14.5 | P3 |
| 5. Hidden fill putih | **ADA** (T-06) | 31 node (29 FRAME + 2 INSTANCE) | P3 |
| 6. Logo image + frame overlap | **ADA** (T-07) | `143:1225`/`143:1231`; overlap **69×55** | P3 |
| 7. Topbar tidak sejajar vertikal | **ADA** (T-08) | pusat y 57-71, rentang 14 | P3 |
| 8. Vector panah melewati frame induk | **ADA** (T-03) | 23×46 `139:1097`: 9.05/14.3; 18×36 ×14 (2 pagination + 12 spinner): **7.08/11.19** | P2 |
| 9. Divider tabel keluar kartu | **-** | 6 divider `139:947`-`139:952` x 422..1375 di dalam kartu 417..1380 dan root | - |
| 10. Pagination kotak duplikat/kosong | **ADA** (T-09) | 6 kotak; 4 label; kotak 1 & 6 kosong; panah kanan overlap kotak 6 18×33; panah kiri 20 px di bawah kartu | P1 |
| 11. Palet status tidak konsisten | **-** | tidak ada chip status berwarna | - |

| ID | Prio | Temuan | Bukti Node ID dan angka |
|---|---|---|---|
| T-01 | **P1** | Highlight menu aktif 1.86:1; label melewati highlight 20/2 px. *(pola 2)* | `143:1235` #2dd4c0 345×71; `143:1245` putih 246×52; **1.86:1**; kanan **20**, bawah **2**; dx 69.5/dy 11.5. |
| T-02 | **P2** | Panah topbar keluar root. *(pola 1)* | `139:1096` kanan 1448 (**8**); `139:1097` root 17.046. |
| T-03 | **P2** | Vector panah melewati frame induk. *(pola 8)* | 23×46 `139:1097`: **9.0465/14.2983**; 18×36 ×14: **7.08/11.19**. |
| T-04 | **P2** | Sidebar/highlight keluar root. *(pola 3)* | `143:1223` 380×1110 di (-22,0) → kiri **22**, bawah **86**; `143:1235` kiri **9**. |
| T-05 | **P3** | Ikon/label sidebar tidak seragam. *(pola 4)* | 46/47/40/45/37; pusat x rentang 4.5; pitch 76/69/73/66; dCy 9.5-14.5. |
| T-06 | **P3** | 31 hidden fill #ffffff. *(pola 5)* | 29 FRAME + 2 INSTANCE (ID §4.6); root tidak termasuk. |
| T-07 | **P3** | Logo image dan frame beririsan. *(pola 6)* | overlap **69×55** (`143:1225` vs `143:1231`). |
| T-08 | **P3** | Topbar tidak sejajar vertikal. *(pola 7)* | pusat y 57/58/65.5/66/71; rentang **14**. |
| T-09 | **P1** | Pagination kotak kosong + panah menumpuk/keluar kartu. *(pola 10)* | 6 kotak vs 4 label; kotak 1 & 6 kosong; `139:1272` overlap kotak 6 **18×33**; `139:1283` **20 px** di bawah kartu; vector 7.08/11.19. |
| T-10 | **P3** | *(baru)* Panah spinner berpasangan saling menumpuk. | 6 pasang 18×36 (x 1221 & 1229): overlap pasangan **10×36** (pasangan 6: 12×36); panah overlap kotak input **18×6..8** dan **18×13..15**. |
| T-11 | **P3** | *(baru)* Tombol `Simpan Semua Nilai` berada di bbox kartu info tetapi bukan anaknya. | `142:2070` (1093,262) 239×52 di dalam bbox `139:1226` (411..1374 × 144..346) - overlap **239×52** - induk `Group 12` (`139:885`), bukan kartu info. |

**Rekap prioritas T: P1 = 2 (T-01, T-09); P2 = 3 (T-02, T-03, T-04); P3 = 6 (T-05-T-08, T-10, T-11). Total 11.**

## 9. Potensi Masalah Visual dan Konfirmasi Konten (H, J)

### 9.1 Potensi Masalah Visual yang Belum Diverifikasi (11 Potensi) (H)

| ID | T | Prio | Potensi masalah visual | Belum terverifikasi karena |
|---|---|---|---|---|
| V-01 | T-01 | **P1** | Label `Kelola Nilai` pudar di highlight teal (1.86:1) dan melewati highlight 20/2 px | Tidak ada render; overlap bbox bukan bukti glyph bertabrakan |
| V-02 | T-02 | **P2** | Panah topbar tampak terpotong: **frame** `139:1096` berakhir 8 px di luar root | Clipping piksel belum diperiksa; butir ini hanya posisi frame terhadap root |
| V-03 | T-03 | **P2** | Ujung vector panah tampak ter-clip: `139:1097` 9.0465/14.2983; 14 panah 18×36 7.08/11.19 | Clipping vector belum diperiksa; butir ini soal vector terhadap frame induknya |
| V-04 | T-04 | **P2** | Tepi kiri/bawah sidebar (22/86) dan kiri highlight (9) tampak terpotong | Hasil potongan butuh render |
| V-05 | T-05 | **P3** | Ikon menu sidebar tampak tidak membentuk kolom seragam | Kesejajaran optis belum diperiksa |
| V-06 | T-06 | **P3** | 31 hidden fill putih berpotensi muncul sebagai kotak putih saat render atau ekspor; belum terverifikasi | Perilaku renderer terhadap fill `visible:false` belum diuji |
| V-07 | T-07 | **P3** | Logo tampak ganda/bergeser (overlap 69×55) | Isi IMAGE `143:1231` tidak tersedia; render belum diperiksa |
| V-08 | T-08 | **P3** | Item topbar tampak tidak sejajar vertikal (pusat y 57-71) | Persepsi optis butuh render |
| V-09 | T-09 | **P1** | Pagination tampak membingungkan: 6 kotak hanya 4 berlabel, kotak 1 & 6 kosong, panah kanan menimpa kotak 6 (18×33), panah kiri menggantung 20 px di bawah kartu | Render belum diperiksa; maksud kotak kosong belum dikonfirmasi |
| V-10 | T-10 | **P3** | Pasangan panah spinner tampak saling menumpuk (10×36) dan menembus kotak input (18×6-15) | Render belum diperiksa; apakah tumpukan disengaja tidak diketahui |
| V-11 | T-11 | **P3** | Tombol `Simpan Semua Nilai` tampak sebagai bagian kartu info padahal anak `Group 12` - potensi perbedaan clipping/ekspor | `clipsContent` frame induk tidak dikembalikan; tanpa render tidak dapat dipastikan |

**Rekap prioritas V: P1 = 2 (V-01, V-09); P2 = 3 (V-02-V-04); P3 = 6 (V-05-V-08, V-10, V-11). Total 11.**

### 9.2 Perlu Konfirmasi Konten (7 Butir: J.1–J.7) (J)

#### J.1 Hari vs tanggal
- Topbar `Kamis, 15 Oktober  2026` (`139:1090`): 15 Okt 2026 = **Kamis** - konsisten.
- Kartu info `Mutawassit  A` (`139:1228`) tidak memuat hari; tabel 6 baris tanpa tanggal.

#### J.2 Duplikat
- Nilai `90` ×6 semua sama; nama `Ramzi Dzaki` ×5 + `Maysa Suwandi Putri` ×1.
- 6 kotak pagination vs 4 label; 12 panah spinner dalam 6 pasang.
- Tombol `Simpan Semua Nilai` di bbox kartu info tetapi induk `Group 12`.

#### J.3 Bentrok jadwal
- Kartu info `Mutawassit A / Tafsir / 14.00 - 16.00 / Welly Zahra M, Kom` - jam dan mapel ada.
- Tabel 6 baris tanpa jam/tanggal - bentrok per baris tidak dapat dinilai. Konfirmasi apakah tabel memakai jadwal yang sama.

#### J.4 Typo/karakter khusus
- `Mutawassit  A` - spasi ganda (`139:1228`); indentasi **9 spasi** pada baris 2-4.
- `NO` huruf besar (`139:941`) vs `No` huruf kecil di Desktop - 25 (`125:537`).
- `Kamis, 15 Oktober  2026` - spasi ganda (`139:1090`).
- Pagination `...` - titik tiga literal (`139:1277`).

#### J.5 Akun
- `Guru\nwellyzahra@gmail.com` di topbar `139:1095` dan sidebar `143:1228` - **konsisten** (teks identik 25 karakter; warna #182433 vs #ffffff).
- Kartu menyebut `Welly Zahra M, Kom` - apakah orang yang sama tidak dapat dipastikan dari teks.

#### J.6 State UI
- Tidak ada chip status di frame ini (dikonfirmasi).
- Tombol `Simpan Semua Nilai` (`142:2070`): satu state statis - tidak ada hover/disabled/pressed, tidak ada `visible:false`.
- 6 baris terisi - tidak ada state kosong di data.

#### J.7 Ruang kosong
- Sidebar kiri **22**, bawah **86**; highlight kiri **9**; panah topbar kanan **8**.
- `Group 12` kanan **60**; `Group 13` bawah **135**; `Group 29` kanan **174**, bawah **200**.
- Kartu info bawah **346**; kartu tabel atas **373** (jarak 27).

**Verifikasi konsistensi:** 11 T (P1=2, P2=3, P3=6) ↔ 11 V (P1=2, P2=3, P3=6) ↔ 7 butir J (`J.1`-`J.7`).

## 10. Keterbatasan Pemeriksaan dan Informasi yang Tidak Diperoleh (I)

- **Node gagal: 0** dari **146 node** (1 root + 18 child langsung + 127 internal). Tidak ada timeout.
- **textAlign**: tidak dikembalikan untuk **36/36** teks: `139:1090, 139:1095, 139:1228, 139:941, 139:942, 139:943, 139:953-139:958, 139:959-139:964, 139:1275, 139:1277, 139:1279, 139:1281, 142:2078, 142:2011, 142:2035, 142:2033, 142:2043, 142:2041, 142:2059, 143:1227, 143:1228, 143:1237, 143:1243, 143:1244, 143:1245, 143:1246`.
- **fontSize**: tidak tersedia untuk 3 node - `139:1095`, `139:1228`, `143:1228`.
- **fontName**: tidak tersedia untuk 1 node - `139:1228`.
- **lineHeight**: AUTO 35 / tidak tersedia 1 (`139:1228`); **textAutoResize**: NONE 35 / HEIGHT 1 (`139:1228`).
- **reactions/prototype**, **componentId** (2 INSTANCE: `139:1098`, `143:1224`), dan **layoutMode/constraints** tidak dikembalikan.
- **Isi IMAGE** `143:1231`: fill hanya `{type, visible, opacity}`.
- **Konteks**: `139:1233` = opacity node **0.2** (vector di grup ikon kalender); `139:1234/1235/1236` stroke `#465362` w1.5 (3 node); `139:1243` VECTOR 32×28, induk `139:1242`, stroke `#0c6b53` **w4**.
- **Butuh render**: clipping visual, tabrakan glyph, keterbacaan, urutan z, hasil shadow, perilaku hidden fill, isi image.

## 11. Rekap, Matriks Prioritas, Rekomendasi, dan Kesimpulan

### 11.1 Rekap jumlah temuan

- **Node unik**: **146 node** (1 root + 18 child langsung + 127 internal); **36 node `TEXT`** (355 karakter); **39 node berchild**; **0 node gagal dibaca**.
- **Temuan terkonfirmasi dari metadata**: **11** (`T-01`–`T-11`; P1 = 2, P2 = 3, P3 = 6).
- **Potensi masalah visual belum diverifikasi**: **11** (`V-01`–`V-11`; P1 = 2, P2 = 3, P3 = 6).
- **Total temuan + potensi visual**: **22**.
- **Perlu konfirmasi konten**: **7 butir** (`J.1`–`J.7`).
- **Total butir audit**: **29** (11 temuan metadata + 11 potensi visual + 7 konfirmasi konten).

### 11.2 Matriks prioritas

| Prioritas | Temuan terkonfirmasi | Potensi visual | Total | Fokus |
|---|---:|---:|---:|---|
| **P0** | 0 | 0 | 0 | Tidak ada temuan yang terbukti kritis/blocking. |
| **P1** | 2 (`T-01`, `T-09`) | 2 (`V-01`, `V-09`) | 4 | Kontras menu aktif; pagination kosong/overlap. |
| **P2** | 3 (`T-02`–`T-04`) | 3 (`V-02`–`V-04`) | 6 | Panah topbar/vector, sidebar/highlight. |
| **P3** | 6 (`T-05`–`T-08`, `T-10`, `T-11`) | 6 (`V-05`–`V-08`, `V-10`, `V-11`) | 12 | Ikon sidebar, hidden fill, logo, topbar, spinner, tombol di bbox kartu. |
| **Total** | **11** | **11** | **22** | |

### 11.3 Urutan rekomendasi verifikasi/perbaikan

1. **Render visual lebih dulu (P1)** - menu aktif `Kelola Nilai` (`T-01`) dan pagination (`T-09`).
2. **Perbaiki kontras menu aktif (P1)** - teks `143:1245`/highlight `143:1235`; selaraskan label (kanan 20, bawah 2).
3. **Rapikan pagination (P1)** - isi/kurangi kotak kosong 1 & 6; sejajarkan `139:1277`/`139:1275`; geser panah kiri masuk kartu (20 px); hindari panah kanan menimpa kotak 6.
4. **Rapikan P2** - panah topbar (`T-02`), vector overshoot (`T-03`), sidebar/highlight (`T-04`).
5. **Rapikan P3** - ikon sidebar (`T-05`), hidden fill (`T-06`), logo (`T-07`), topbar (`T-08`), spinner (`T-10`), tombol/bbox kartu (`T-11`).
6. **Konfirmasi konten (J.1–J.7)** sebelum desain dijadikan acuan final.

### 11.4 Kesimpulan status audit

- **Audit metadata: lengkap** - seluruh **146 node** berhasil dibaca; identitas frame, fungsi halaman, hierarki, **36 teks**, warna, properti visual, geometri, dan kontras telah didokumentasikan. Total temuan metadata **11** (P1 = 2, P2 = 3, P3 = 6).
- **Audit visual: belum lengkap** - belum ada pemeriksaan screenshot/render; **11 potensi visual** tetap berstatus potensi.
- **Konten**: **7 butir** perlu konfirmasi (`J.1`–`J.7`).
- **Hubungan halaman**: `Desktop - 31` adalah halaman peran **Guru** (lima entri sidebar, aktif Kelola Nilai) berisi daftar santri + nilai; halaman penuh tersendiri, bukan modal/state overlay. Pasangan kembar yang tercatat tetap hanya **Desktop - 16 & Desktop - 17**.
- **Read-only**: tidak ada perubahan pada desain Figma, source code aplikasi, database, maupun commit Git. Dokumentasi audit disimpan di `docs/audit-figma/desktop-31.md`.
