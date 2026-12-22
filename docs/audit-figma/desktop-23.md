# Audit Desain Figma — Halaman Absensi Guru (`Desktop - 23`)

> Audit dilakukan **read-only** menggunakan FigCraft pada channel **`design-1`**.
> File: **TQA Darussalam (Copy)** · Page: **Page 1** · Frame: **Desktop - 23** (`119:686`) · Tanggal audit: 2026-12-21 s.d. 2026-12-22.
> Tidak ada perubahan pada desain Figma, source code aplikasi, database, maupun Git.
> Pembacaan menggunakan `ping`, `get_channel`, `nodes(method: "get")`, dan `nodes(method: "get_batch")`. Screenshot/render visual belum diperiksa.
> Pemetaan bagian laporan: **A** = §1–2, **B** = §3, **C** = §4–5, **D** = §5, **E** = §6, **F** = §7, **G** = §8, **H** = §9.1, **I** = §10, **J** = §9.2.
> Konvensi koordinat: **root-local** (0..1440 × 0..1024) memakai `x`/`y` FigCraft apa adanya; anak GROUP **tidak** menambah offset GROUP, anak FRAME menambah posisi frame induknya.
> Rujukan halaman: `Desktop - 23` adalah halaman peran **Guru** (lima menu sidebar; menu aktif **Jadwal Mengajar**) berupa **halaman penuh baru** berisi Absensi QR + Absensi Manual. Pasangan kembar yang tercatat tetap hanya **Desktop - 16 & Desktop - 17**.

## 0. Langkah 0 — Rekonsiliasi Daftar Frame Page 1

Koneksi FigCraft channel **`design-1`** aktif (`connected: true`, latensi **4 ms** pada ping terakhir; 14 ms pada Langkah 0 Tahap 1). Dokumen **TQA Darussalam (Copy)**, `Page 1` memiliki **32 frame top-level** bernama `Desktop - *`; seluruhnya berukuran **1440 × 1024**. Daftar frame mengacu pada `point.md` (Daftar 32 Frame Page 1); audit ini membaca hanya node target `119:686`.

| No | Nama Frame | Node ID | Ukuran | Status sebelum/setelah audit Desktop - 23 |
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
| 20 | Desktop - 23 | `119:686` | 1440×1024 | Diaudit di dokumen ini |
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
- Sudah diaudit sebelum dokumen ini: **19**.
- Setelah audit Desktop - 23: progres **20 dari 32 frame**.
- Frame berikutnya sesuai urutan Page 1: **Desktop - 24 (`123:88`)**.
- **Desktop - 8, Desktop - 12, Desktop - 20, dan Desktop - 26 tidak ditemukan** di Page 1.

## 1. Identitas Frame dan Status Koneksi FigCraft (A)

| Pemeriksaan | Hasil |
|---|---|
| Channel | `design-1` (`connected: true`) |
| Koneksi | Ping FigCraft `connected: true`, latensi **4 ms** (terakhir; 14 ms pada pemeriksaan Tahap 1) |
| Dokumen | `TQA Darussalam (Copy)` |
| Page | `Page 1` |
| Node root | `119:686`, nama `Desktop - 23`, tipe `FRAME` |
| Posisi root di page | `x=6603`, `y=4615` |
| Ukuran root | `1440 × 1024 px` |
| Fill root | `#f9fafc`, visible, opacity 1 |
| Corner radius root | `0` |
| `clipsContent` root | `true` |
| Effects root | Tidak ada |
| `visible: false` | **0 node** |
| Hidden fill | **26 node** (`#ffffff`, `visible:false` pada 24 FRAME + 2 INSTANCE; root `119:686` tidak termasuk karena fill-nya `#f9fafc`) |
| Jumlah child langsung | **21 node** (8 `TEXT` + 13 non-teks) |
| Total node unik | **102 node** = 1 root + 21 child langsung + **80 internal** |
| Kedalaman maksimum | Level **5** di bawah root |
| Distribusi kedalaman | depth 0 = 1; depth 1 = 21; depth 2 = 41; depth 3 = 29; depth 4 = 6; depth 5 = 4 |
| Node gagal diperoleh | **0 node** — seluruh 102 node berhasil dibaca |

Distribusi tipe seluruh 102 node:

| Tipe | Total | Root | Langsung root | Internal |
|---|---:|---:|---:|---:|
| `FRAME` | 25 | 1 | 5 | 19 |
| `VECTOR` | 39 | 0 | 0 | 39 |
| `TEXT` | 21 | 0 | 8 | 13 |
| `RECTANGLE` | 11 | 0 | 5 | 6 |
| `GROUP` | 4 | 0 | 2 | 2 |
| `INSTANCE` | 2 | 0 | 1 | 1 |
| **Total** | **102** | **1** | **21** | **80** |

- **0 node** `visible:false`; seluruh node visible true.
- Respons root terdegradasi otomatis ke `standard` karena 21 child langsung, dan 10 node subtree ter-truncate; seluruhnya dibaca ulang langsung tanpa kegagalan.
- Tidak ada `layoutMode`, `constraints`, `reactions`, `boundVariables`, atau referensi style yang dikembalikan untuk node mana pun.

## 2. Fungsi dan Isi Halaman (A)

`Desktop - 23` adalah halaman **Absensi** untuk peran **Guru**. Ini frame top-level penuh `1440×1024` dengan sidebar, topbar, divider, kartu info kelas, dan dua panel absensi. Berdasarkan data:

- **Peran pengguna**: Guru — akun `Guru` / `wellyzahra@gmail.com` di topbar (`119:726`) dan sidebar (`143:1043`).
- **Lima entri sidebar**: `Dashboard` (`143:1052`), `Jadwal Mengajar` (`143:1058`), `Absensi Guru` (`143:1059`), `Kelola Nilai` (`143:1060`), `Logout` (`143:1061`). Menu aktif: **Jadwal Mengajar**, ditandai highlight `143:1048` (345×71 di `(-9,421)`).
- **Kartu info kelas** `Group 8` (`137:672`): `Kelas` `Mutawassit A` (`119:859`, `119:905`), `Mata Pelajaran` `Tafsir` (`119:899`, `119:907`), `Tanggal` `6 Okt 2026` (`119:901`, `119:909`).
- **Panel QR Code** (`119:941` 447×552): judul `Absensi QR CODE` (`119:985`), hint `scan QR Code Santri\nuntuk melakukan Absensi` (`119:983`), ikon `119:945` 575×575 + `119:914`, tombol `Mulai Scan` (`118:350`/`118:354`).
- **Panel Manual** (`119:943` 447×552): judul `Absensi Manual` (`119:989`), hint `scan QR Code Santri\nuntuk melakukan Absensi` (`119:987`), ikon `119:969` 575×575, tombol `Input Manual` (`119:979`/`119:981`).
- **Tanpa modal, dropdown terbuka, empty/error/loading state, pagination, atau footer.** State UI statis default.
- **Bukan modal/state overlay**: seluruh 102 node dienumerasi; tidak ada scrim/backdrop atau container dialog. Ini halaman penuh baru dengan shell sidebar/topbar yang sama dengan frame lain, bukan state/modal dari frame lain.

## 3. Struktur Layout dan Hierarki Node (B)

### 3.1 Fakta struktur

- Root `119:686` memiliki **21 child langsung**: `Group 26` sidebar (`143:1037`), 5 elemen topbar (`119:721`, `119:722`, `119:726`, `119:727`, `119:729`), divider (`119:730`), 7 elemen panel QR, 6 elemen panel manual, dan `Group 8` (`137:672`).
- **Tidak ada wrapper halaman**; struktur datar dan posisi diatur manual.
- **21 node `TEXT`**: 8 child langsung root + 13 internal.
- **`Group 26` (`143:1037`)**: GROUP, root-local `(-22,0)`, 380×1110; total **32 node termasuk dirinya** (18 child langsung + 13 descendant).
- **`Group 8` (`137:672`)**: GROUP, `(411,144)`, 971×158; total **39 node termasuk dirinya** (14 child langsung + 24 descendant).
- **2 INSTANCE**: `119:729` (ikon user topbar, 49×48, 2 child) dan `143:1039` (ikon user sidebar, 61×55, 2 child), keduanya `qlementine-icons:user-16`.
- **4 GROUP**: `119:723` (26.67×33.33, di bell `119:722`), `137:672` (`Group 8`), `143:1037` (`Group 26`), `137:665` (23.97×26.24, di kalender `137:664`).
- **29 node yang memiliki child** (dari 102 node).
- **26 hidden fill** `#ffffff` (24 FRAME + 2 INSTANCE).
- Tidak ada Auto Layout, constraints, reactions, atau boundVariables yang dikembalikan.

### 3.2 Pengelompokan konseptual node

| Kelompok | Child langsung root | Internal | Total node |
|---|---:|---:|---:|
| Root frame | - | 0 | 1 |
| Sidebar/nav termasuk `Group 26` | 1 | 31 | 32 |
| Topbar/header | 5 | 6 | 11 |
| Divider | 1 | 0 | 1 |
| Panel QR Code | 7 | 2 | 9 |
| Panel Manual | 6 | 3 | 9 |
| Kartu info kelas (`Group 8`) | 1 | 38 | 39 |
| **Total** | **21** | **80** | **102** |

### 3.3 Pohon hierarki ringkas

```text
Desktop - 23 (119:686, FRAME 1440×1024, clipsContent:true, 21 child langsung)
├─ Group 26 (143:1037, GROUP 380×1110 at -22,0; 18 child + 13 descendant):
│  143:1038 RECT bg sidebar; 143:1048 RECT highlight; 143:1040 FRAME logo (→143:1041);
│  143:1046 RECT image; 143:1039 INSTANCE user (+2); 143:1044 FRAME hamburger (→143:1045);
│  7 TEXT brand/akun/menu; 143:1053, 143:1062, 143:1064, 143:1067 FRAME ikon; 143:1070 VECTOR Absensi
├─ Topbar: 119:721 TEXT tanggal; 119:726 TEXT akun; 119:729 INSTANCE user (+2);
│  119:722 FRAME bell (→119:723 GROUP →2); 119:727 FRAME panah (→119:728 VECTOR)
├─ Divider: 119:730 RECT 1082×2
├─ Panel QR: 119:941 RECT kartu; 119:945 FRAME 575×575 (→119:962 vaadin:qrcode 201×201 + vector);
│  119:914 FRAME 99×99 tanpa child; 119:985 / 119:983 TEXT; 118:350 RECT tombol; 118:354 TEXT
├─ Panel Manual: 119:943 RECT kartu; 119:969 FRAME 575×575 (→119:970 vector, 119:971 FRAME kosong, …);
│  119:989 / 119:987 TEXT; 119:979 RECT tombol; 119:981 TEXT
└─ Group 8 (137:672, GROUP 971×158 at 411,144; 14 child + 24 descendant):
   119:857 kartu putih 963×158; 5 FRAME ikon 99×99 (119:870, 119:915, 119:924, 119:936, 119:931);
   6 TEXT (Kelas, Mutawassit A, Mata Pelajaran, Tafsir, Tanggal, 6 Okt 2026);
   2 RECTANGLE divider 130×2 (119:903, 119:929); di dalamnya kalender 137:664 (32×32 → GROUP 137:665 4 vector)
```

## 4. Inventaris Komponen Non-Teks (81 Node) (C)

> Seluruh **21 node `TEXT`** dirinci pada §5. Bagian ini memuat **81 node non-teks** = root 1 + 13 child langsung non-teks + 67 internal. Semua koordinat root-local.

### 4.1 INSTANCE (2)

| Node ID | Nama komponen | Ukuran | Induk | Child |
|---|---|---|---|---|
| `119:729` | qlementine-icons:user-16 | 49×48 | `119:686` | 2 |
| `143:1039` | qlementine-icons:user-16 | 61×55 | `143:1037` | 2 |

### 4.2 FRAME (25 - termasuk root)

| Node ID | Nama | Ukuran | Induk | Child |
|---|---|---|---|---|
| `119:686` | Desktop - 23 | 1440×1024 | - | 21 |
| `119:722` | akar-icons:bell | 40×40 | `119:686` | 1 |
| `119:727` | weui:arrow-outlined | 23×46 | `119:686` | 1 |
| **`119:914`** | icon-park-solid:round | 99×99 | `119:686` | **0 (tanpa child)** |
| `119:945` | icon-park-solid:round | 575×575 | `119:686` | 2 |
| `119:962` | vaadin:qrcode | 201×201 | `119:945` | 4 |
| `119:969` | icon-park-solid:round | 575×575 | `119:686` | 3 |
| **`119:971`** | fluent:conference-room-16-filled | 209.09×209.09 | `119:969` | **0 (tanpa child)** |
| `119:936` | icon-park-solid:round | 99×99 | `137:672` | 2 |
| `119:938` | fluent:conference-room-16-filled | 36×36 | `119:936` | 1 |
| `119:870` | icon-park-solid:round | 99×99 | `137:672` | 2 |
| `119:871` | icon-park-solid:round | 99×99 | `119:870` | 1 |
| `119:873` | akar-icons:arrow-right | 48×48 | `119:870` | 1 |
| `119:915` | icon-park-solid:round | 99×99 | `137:672` | 2 |
| `119:911` | fluent:conference-room-16-filled | 36×36 | `119:915` | 1 |
| `119:924` | icon-park-solid:round | 99×99 | `137:672` | 2 |
| `137:661` | eos-icons:storage-class | 34×34 | `119:924` | 1 |
| `119:931` | icon-park-solid:round | 99×99 | `137:672` | 2 |
| `137:664` | andrsrxn:calendar-days | 32×32 | `119:931` | 1 |
| `143:1040` | icon-park-solid:round | 69×69 | `143:1037` | 1 |
| `143:1044` | lucide:text-align-justify | 54×54 | `143:1037` | 1 |
| `143:1053` | boxicons:dashboard-alt-filled | 46×46 | `143:1037` | 4 |
| `143:1062` | fluent:calendar-agenda-clock-16-regular | 47×47 | `143:1037` | 1 |
| `143:1064` | carbon:report | 45×45 | `143:1037` | 2 |
| `143:1067` | basil:logout-solid | 37×37 | `143:1037` | 2 |

### 4.3 GROUP (4)

| Node ID | Nama | Ukuran | Induk | Child |
|---|---|---|---|---|
| `119:723` | Group | 26.67×33.33 | `119:722` | 2 |
| `137:672` | Group 8 | 971×158 | `119:686` | 14 |
| `143:1037` | Group 26 | 380×1110 | `119:686` | 18 |
| `137:665` | Group | 23.97×26.24 | `137:664` | 4 |

### 4.4 Hidden fill #ffffff: 26 node (24 FRAME + 2 INSTANCE)

- FRAME (24): `119:722, 119:727, 119:914, 119:945, 119:962, 119:969, 119:971, 119:936, 119:938, 119:870, 119:871, 119:873, 119:915, 119:911, 119:924, 137:661, 119:931, 137:664, 143:1040, 143:1044, 143:1053, 143:1062, 143:1064, 143:1067`
- INSTANCE (2): `119:729, 143:1039`

## 5. Tipografi dan Seluruh Teks (21 Node `TEXT`) (D)

### 5.1 Aturan global seluruh 21 teks

- **Font family**: Poppins untuk seluruh 21 teks - **SemiBold 16**, **Bold 3**, **ExtraBold 2**.
- **Font size**: 13 (2), 19 (4), 20 (6), 21 (5), 24 (1), 25 (1); **tidak dikembalikan (2)**: `119:726`, `143:1043`.
- **Line height**: `AUTO` untuk **16 teks**; `PIXELS` untuk **5 teks** (`119:859`, `119:905`, `119:907`, `119:899`, `119:901`); tidak tersedia **0**.
- **Letter spacing**: `PERCENT 0` untuk **21 teks**.
- **Text auto resize**: `NONE` untuk **15 teks**; `HEIGHT` untuk **6 teks** (`119:859`, `119:905`, `119:907`, `119:909`, `119:899`, `119:901`).
- **Alignment**: `textAlign` **tidak dikembalikan untuk 21/21 teks**.
- **Fill teks**: `#182433` (12), `#ffffff` (9); seluruh teks visible, opacity 1.
- Bounding box adalah text box/line box metadata, **bukan** batas glyph aktual.
- Total karakter seluruh teks: **332**.

**Catatan tipografi (bukan T):** `119:909` (`6 Okt 2026`) adalah satu-satunya teks kartu info dengan `textAutoResize: HEIGHT` tetapi lineHeight **AUTO**, sedangkan `119:859/905/907/899/901` memakai **PIXELS** - angka pendukung belum ada, perlu konfirmasi desainer.

### 5.2 Seluruh teks (koordinat root-local)

**Sidebar (7 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Box (x,y; W×H) | Kar. |
|---:|---|---|---|---|---:|
| 1 | `143:1042` | `TQA Darussalam` | SemiBold 25; `#ffffff` | (76,209); 246×52 | 14 |
| 2 | `143:1043` | `Guru`<br>`wellyzahra@gmail.com` | SemiBold; size —; `#ffffff` | (110,267); 218×79 | 25 |
| 3 | `143:1052` | `Dashboard` | SemiBold 21; `#ffffff` | (108,366); 246×52 | 9 |
| 4 | `143:1058` | `Jadwal Mengajar` | SemiBold 21; `#ffffff` | (110,442); 246×52 | 15 |
| 5 | `143:1059` | `Absensi Guru` | SemiBold 21; `#ffffff` | (112,511); 246×52 | 12 |
| 6 | `143:1060` | `Kelola Nilai` | SemiBold 21; `#ffffff` | (110,584); 246×52 | 12 |
| 7 | `143:1061` | `Logout` | SemiBold 21; `#ffffff` | (110,650); 246×52 | 6 |

**Topbar (2 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Box | Kar. |
|---:|---|---|---|---|---:|
| 8 | `119:721` | `Kamis, 15 Oktober  2026` | SemiBold 24; `#182433` | (393,47); 297×38 | 23 |
| 9 | `119:726` | `Guru`<br>`wellyzahra@gmail.com` | SemiBold; size —; `#182433` | (1152,26); 218×79 | 25 |

**Kartu info kelas (6 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Box | Kar. |
|---:|---|---|---|---|---:|
| 10 | `119:859` | `Kelas` | SemiBold 20; `#182433` | (642,187); 174×35 | 5 |
| 11 | `119:905` | `Mutawassit A` | Bold 20; `#182433` | (617,222); 174×35 | 12 |
| 12 | `119:899` | `Mata Pelajaran` | SemiBold 20; `#182433` | (892,187); 174×35 | 14 |
| 13 | `119:907` | `Tafsir` | Bold 20; `#182433` | (935,217); 174×35 | 6 |
| 14 | `119:901` | `Tanggal` | SemiBold 20; `#182433` | (1208,187); 174×35 | 7 |
| 15 | `119:909` | `6 Okt 2026` | Bold 20; `#182433` | (1200,223); 174×30 | 10 |

**Panel QR dan Manual (6 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Box | Kar. |
|---:|---|---|---|---|---:|
| 16 | `119:985` | `Absensi QR CODE` | ExtraBold 19; `#182433` | (569,722); 194×52 | 15 |
| 17 | `119:983` | `scan QR Code Santri\nuntuk melakukan Absensi` | SemiBold 13; `#182433` | (510,758); 290×34 | 43 |
| 18 | `118:354` | `Mulai Scan` | SemiBold 19; `#ffffff` | (605,831); 139×52 | 10 |
| 19 | `119:989` | `Absensi Manual` | ExtraBold 19; `#182433` | (1056,722); 194×52 | 14 |
| 20 | `119:987` | `scan QR Code Santri\nuntuk melakukan Absensi` | SemiBold 13; `#182433` | (988,757); 290×34 | 43 |
| 21 | `119:981` | `Input Manual` | SemiBold 19; `#ffffff` | (1076,826); 139×52 | 12 |

### 5.3 Ringkasan teks

| Font | Jumlah | Ukuran | Jumlah | Warna | Jumlah |
|---|---|---|---|---|---|
| Poppins SemiBold | 16 | 13 | 2 | #182433 | 12 |
| Poppins Bold | 3 | 19 | 4 | #ffffff | 9 |
| Poppins ExtraBold | 2 | 20 | 6 | | |
| | | 21 | 5 | | |
| | | 24 | 1 | | |
| | | 25 | 1 | | |
| | | Tidak tersedia | 2 | | |

### Verifikasi konsistensi

- 7 + 2 + 6 + 6 = **21 teks** = 21 node TEXT pada distribusi tipe.
- Total karakter 14+25+9+15+12+12+6 + 23+25 + 5+12+14+6+7+10 + 15+43+10+14+43+12 = **332**.
- 1 root + 21 child langsung + 80 internal = **102** = jumlah kolom Total distribusi tipe = jumlah seluruh bucket kedalaman (1+21+41+29+6+4).

## 6. Warna dan Seluruh Properti Visual (E)

### 6.1 Fill dan palet warna

| Warna / tipe fill | Total | Visible | Hidden |
|---|---:|---:|---:|
| `#ffffff` | 39 | 13 | 26 |
| `#182433` | 12 | 12 | 0 |
| `#0c6b53` | 11 | 11 | 0 |
| `#e5f4f1` | 3 | 3 | 0 |
| `#dce2e7` | 3 | 3 | 0 |
| `#f9fafc` | 1 | 1 | 0 |
| `#465362` | 1 | 1 | 0 |
| `#2dd4c0` | 1 | 1 | 0 |
| **Total SOLID** | **71** | | |
| IMAGE (`143:1046`) | **1** | 1 | 0 |
| **Total fill** | **72** | | |

- Palet brand konsisten: hijau `#0c6b53`, highlight `#2dd4c0`, tint `#e5f4f1`, netral `#ffffff`/`#f9fafc`/`#182433`/`#465362`/`#dce2e7`, shadow `#61b55c80`. **Tidak ada warna status merah/kuning/biru** dan **tidak ada chip status** di frame ini.
- `#2dd4c0` adalah bagian palet utama (highlight menu aktif), bukan warna di luar palet.

### 6.2 Stroke, radius, shadow, dan effects

- **Stroke (7 entri)**: `#dce2e7` w1 pada `119:941`, `119:943`, `119:857`; `#0c6b53` w4 pada `119:874`; `#0c6b53` w3 pada `137:667`, `137:668`, `137:669`.
- **Radius**: **102 node** = `0` (43) + `5` (4) + `7` (2) + `30` (3) + `60` (2) + **tanpa atribut** (48).
- **Shadow**: `DROP_SHADOW` radius 4, warna `#61b55c80`, opacity 0.5, offset (0,4) pada **3 node**: `119:941`, `119:943`, `119:857`.
- **Opacity non-1**: `137:666` = **0.2** (VECTOR 23.97×7 di (1140.01,212.61), induk `137:665` GROUP 23.97×26.24 di dalam kalender `137:664` 32×32; tiga sibling vector lain di grup yang sama tidak transparan).
- **Opacity paint non-1**: tidak ada.
- Tidak ada `layoutMode`, `constraints`, `reactions`, `boundVariables`, atau referensi style yang dikembalikan.

### 6.3 Kontras terhitung dari HEX metadata

Kontras dihitung dari HEX metadata, **bukan** hasil render. Ambang: AA normal 4.5:1; AA large 3:1.

| Pasangan | Rasio | Konteks |
|---|---:|---|
| `#ffffff` / `#2dd4c0` | **1.86:1** | highlight menu aktif `143:1048`, teks `143:1058` - **gagal** 3:1/4.5:1 |
| `#ffffff` / `#0c6b53` | 6.47:1 | sidebar `143:1038`; tombol `118:350` dan `119:979` (#0c6b53) dengan label putih |
| `#182433` / `#ffffff` | 15.68:1 | teks di kartu putih `119:941`/`119:943` |
| `#182433` / `#f9fafc` | 15.02:1 | teks di latar root |

Chip status: **tidak ada** di frame ini (0 chip, 0 teks status), sehingga tidak ada pasangan kontras chip yang dihitung.

### 6.4 Perbandingan palet status dengan frame sebelumnya

| Elemen | Frame ini | Pembanding |
|---|---|---|
| Chip status | **tidak ada** | Desktop - 22: Berlangsung #e4efff/#1d4ed8, Belum #fef3c7/#fbbc05, Selesai #eef1f4/#465362; Desktop - 19/21: Berlangsung #ecfff2/#0c6b53 atau #e6f8ec/#096147, Belum #fee2e2/#ea4335 |
| Warna yang muncul | #0c6b53/#ffffff, #2dd4c0, #e5f4f1, #182433 | - |
| Tidak muncul | - | #e4efff, #1d4ed8, #fef3c7, #fbbc05, #eef1f4, #fee2e2, #ea4335, #096147, #ecfff2, #e6f8ec |

## 7. Posisi, Ukuran, Alignment, dan Overflow (F)

**Rumus konversi (satu kalimat):** root-local(n) = x/y FigCraft apa adanya + offset ancestor FRAME/INSTANCE saja (GROUP dilewati); pada frame ini tidak ada container FRAME di jalur elemen yang diaudit sehingga seluruh x/y dipakai langsung, dan halaman = (6603 + x, 4615 + y).

### 7.1 Anchor utama

| Elemen | Bounds root-local |
|---|---|
| Root | `0..1440 × 0..1024` |
| Sidebar latar `143:1038` | `-22..358 × 0..1110` |
| Highlight `143:1048` | `-9..336 × 421..492` |
| Label aktif `143:1058` | `110..356 × 442..494` |
| Divider `119:730` | `358..1440 × 115..117` |
| Kartu info `137:672` | `411..1382 × 144..302` |
| Panel QR `119:941` | `430..877 × 346..898` |
| Panel Manual `119:943` | `909..1356 × 346..898` |
| Tombol QR `118:350` | `540..768 × 818..875` |
| Tombol Manual `119:979` | `1027..1255 × 813..870` |

### 7.2 Sidebar
- Latar `143:1038`: `(-22,0)` 380×1110 → keluar root **kiri 22 px, bawah 86 px**.
- Highlight `143:1048`: `(-9,421)` 345×71 → keluar root **kiri 9 px**.
- Label aktif `143:1058`: overflow highlight **kanan 20 px, bawah 2 px**; pusat dx **69.5**, dy **11.5**.
- Pitch label (y 366/442/511/584/650): **76/69/73/66**.
- Ikon menu: 46×46 pusat (57,382) · 47×47 (56.5,453.5) · 40×40 (61,525) · 45×45 (58.5,600.5) · 37×37 (57.5,664.5); dCy terhadap label **-10/-14.5/-12/-9.5/-11.5**.

### 7.3 Logo
- Frame `143:1040`: `(135,142)` 69×69; vector `143:1041`: `(140.75,147.75)` 57.5×57.5 (margin 5.75).
- Image `143:1046`: `(121,136)` 98×63 → overlap frame **69×57**.
- Hamburger `143:1044`: `(20,46)` 54×54; vector `143:1045`: `(26.75,57.25)` 40.5×31.5.
- Jarak hamburger → frame logo **x 61, y 42**; → image **x 47, y 36**.

### 7.4 Topbar
- Pusat y: user `119:729` 57 · bell `119:722` 58 · akun `119:726` 65.5 · tanggal `119:721` 66 · panah `119:727` 71 → rentang **14 px**.
- Panah `119:727`: `(1425,48)` 23×46 → kanan 1448, **keluar root 8 px**. Vector `119:728`: `(1443.37,83.44)` 13.673×24.859 → melewati frame **9.0465 kanan / 14.2983 bawah**, keluar root kanan **17.046 px**.

### 7.5 Kartu info kelas
- `Group 8` `137:672`: `(411,144)` 971×158; latar `119:857` 963×158 di posisi sama → Group **8 px lebih lebar** (kanan 1382 vs 1374).
- Ikon 99×99: `119:870` (416,168) · `119:915` (538,160) · `119:924` (810,160) · `119:936` (810,160) · `119:931` (1116,160).
- `119:924` dan `119:936` identik 99×99 di (810,160) → overlap **9801 px²**; child berbeda (`137:661` 34×34 vs `119:938` 36×36).
- Teks: `Kelas` (642,187) · `Mutawassit A` (617,222) · `Mata Pelajaran` (892,187) · `Tafsir` (935,217) · `Tanggal` (1208,187) · `6 Okt 2026` (1200,223).
- Overlap bbox ikon-teks: `119:915`×`119:905` **20×35**; `119:931`×`119:901` **7×35**.
- `119:901` kanan 1382 → **8 px di luar latar kartu** (1374).
- Kalender `137:664` (32×32) berisi `137:665` GROUP 23.97×26.24; `137:666` VECTOR 23.97×7 opacity 0.2.

### 7.6 Panel QR dan Manual
- Kartu QR `119:941`: `(430,346)` 447×552; kartu Manual `119:943`: `(909,346)` 447×552 → y sama, gap antar panel **32 px**, kanan 1356 → **84 px** dari root, bawah 898 → **126 px** dari root.
- Ikon QR `119:945`: `(448,155)` 575×575 → overflow kartu **atas 191, kanan 146**.
- Ikon Manual `119:969`: `(927,160)` 575×575 → overflow kartu **atas 186, kanan 146**.
- `119:914`: `(576,338)` 99×99 - FRAME tanpa child. `119:971`: `(1031.55,206)` 209.09×209.09 - FRAME tanpa child.
- Judul QR `119:985` (569,722) 194×52; hint `119:983` (510,758) 290×34; judul Manual `119:989` (1056,722) 194×52; hint `119:987` (988,757) 290×34.
- Tombol QR `118:350`: `(540,818)` 228×57; label `118:354`: `(605,831)` 139×52 → overflow bawah **8 px**; pusat **dx 20.5, dy 10.5**; padding teks **kiri 65 / atas 13 / kanan 24 / bawah -8**.
- Tombol Manual `119:979`: `(1027,813)` 228×57; label `119:981`: `(1076,826)` 139×52 → overflow bawah **8 px**; pusat **dx 4.5, dy 10.5**; padding **kiri 49 / atas 13 / kanan 40 / bawah -8**.
- Jarak divider (117) → kartu info (144) **27 px**; kartu info bawah (302) → panel (346) **44 px**; tombol Manual 5 px lebih tinggi dan 487 px lebih kanan dari tombol QR.

### 7.7 Overlap, overflow, dan clipping

| Node | Fakta geometri |
|---|---|
| `143:1038`, `143:1048` | Sidebar keluar root 22/0/86; highlight kiri 9; root clip true |
| `143:1058` vs `143:1048` | Label lewat kanan 20, bawah 2 |
| `119:727`, `119:728` | Frame keluar root 8; vector keluar frame 9.0465/14.2983, root 17.046 |
| `143:1046` vs `143:1040` | Overlap 69×57 |
| `119:945` vs `119:941`; `119:969` vs `119:943` | Overflow atas 191/186, kanan 146/146 |
| `119:924` vs `119:936` | Bertumpuk identik 99×99, overlap 9801 px² |
| `119:901` vs `119:857` | Overflow kanan 8 |
| `118:354` vs `118:350`; `119:981` vs `119:979` | Overflow bawah 8; 8 |
| `119:915`×`119:905`; `119:931`×`119:901` | Overlap bbox 20×35; 7×35 |

Overlap/overflow di atas adalah **geometri bounding box metadata**, bukan bukti glyph sudah bertabrakan/terpotong.

### 7.8 Alignment yang relatif baik
- Divider `119:730` mulai tepat di tepi kanan sidebar (358) dan berakhir tepat di root (1440).
- Kedua panel kartu identik ukuran (447×552) dan sejajar y (346), gap tetap 32 px.
- Kartu info dan panel berada di dalam root; tombol QR dan Manual sama-sama 228×57.

## 8. Temuan Terkonfirmasi dari Metadata (14 Temuan) (G)

Seluruh overlap/overflow di bawah adalah **geometri bounding box metadata**. Total temuan **Desktop - 23 = 14** (`T-01`–`T-14`; **P1 = 1, P2 = 6, P3 = 7**); padanan potensi visual di §9.1.

**Konfirmasi 11 pola sistemik**:

| Pola | Ada? | Node ID / angka | Prioritas |
|---|---|---|---|
| 1. Panah topbar ter-clip | **ADA** (T-02) | `119:727`/`119:728`; frame keluar root 8 px; vector keluar frame 9.0465/14.2983, root 17.046 | P2 |
| 2. Highlight menu aktif 1.86:1 | **ADA** (T-01) | `143:1048`/`143:1058`; 1.86:1; +20/+2; dx 69.5/dy 11.5 | P1 |
| 3. Sidebar/highlight keluar root | **ADA** (T-04) | `143:1038` kiri 22/bawah 86; `143:1048` kiri 9 | P2 |
| 4. Ikon sidebar tidak seragam | **ADA** (T-08) | 46/47/40/45/37; pusat x rentang 4.5; pitch 66-76; dCy 9.5-14.5 | P3 |
| 5. Hidden fill putih | **ADA** (T-09) | 26 node (24 FRAME + 2 INSTANCE) | P3 |
| 6. Logo image + frame overlap | **ADA** (T-10) | `143:1040`/`143:1046`; overlap **69×57** | P3 |
| 7. Topbar tidak sejajar vertikal | **ADA** (T-11) | pusat y 57-71, rentang 14 | P3 |
| 8. Vector panah melewati frame induk | **ADA** (T-03) | `119:728` 23×46: 9.0465/14.2983; varian 18×36 tidak ada | P2 |
| 9. Divider tabel keluar kartu | **-** | tidak ada tabel; divider `119:730` berakhir tepat 1440 | - |
| 10. Pagination kotak duplikat/kosong | **-** | tidak ada node pagination di 102 node | - |
| 11. Palet status tidak konsisten | **-** | tidak ada chip/status berwarna; palet brand (#0c6b53, #2dd4c0) konsisten | - |

| ID | Prio | Temuan | Bukti Node ID dan angka |
|---|---|---|---|
| T-01 | **P1** | Highlight menu aktif 1.86:1; label melewati highlight. *(pola 2)* | `143:1048` #2dd4c0 345×71; `143:1058` putih 246×52; **1.86:1**; +20/+2; dx 69.5/dy 11.5. |
| T-02 | **P2** | Panah topbar keluar frame dan root. *(pola 1)* | `119:727` kanan 1448 (**8**); `119:728` keluar root 17.046; frame clipsContent true. |
| T-03 | **P2** | Vector panah melewati frame induk. *(pola 8)* | `119:728` vs `119:727` 23×46: **9.0465/14.2983**. |
| T-04 | **P2** | Sidebar/highlight keluar root. *(pola 3)* | `143:1038` 380×1110 di (-22,0) → kiri **22**, bawah **86**; `143:1048` kiri **9**; root clipsContent true. |
| T-05 | **P2** | *(baru)* Ikon besar panel overflow kartu. | `119:945` 575×575 di (448,155) vs kartu `119:941` (430,346,447×552): **atas 191, kanan 146**. `119:969` (927,160) vs `119:943` (909,346): **atas 186, kanan 146**. |
| T-06 | **P2** | *(baru)* Label tombol overflow bawah; padding tidak seimbang. | `118:354` (605,831) 139×52 vs `118:350` (540,818) 228×57 → bawah **8**; padding kiri **65**/atas 13/kanan **24**/bawah -8. `119:981` (1076,826) vs `119:979` (1027,813) → bawah **8**; padding kiri **49**/atas 13/kanan **40**/bawah -8. |
| T-07 | **P2** | *(baru)* Teks `Tanggal` keluar kartu info. | `119:901` (1208,187) 174×35 → kanan 1382 vs latar `119:857` kanan 1374 = **8 px** (Group `137:672` 971 vs 963 = +8). |
| T-08 | **P3** | Ikon/label sidebar tidak seragam. *(pola 4)* | 46/47/40/45/37; pusat x rentang 4.5; pitch 66-76; dCy 9.5-14.5. |
| T-09 | **P3** | 26 hidden fill #ffffff. *(pola 5)* | 24 FRAME + 2 INSTANCE (ID di §4.4); root tidak termasuk. |
| T-10 | **P3** | Logo image dan frame beririsan. *(pola 6)* | overlap **69×57**; vector `143:1041` margin 5.75. |
| T-11 | **P3** | Topbar tidak sejajar vertikal. *(pola 7)* | pusat y 57/58/65.5/66/71; rentang **14**. |
| T-12 | **P3** | *(baru)* FRAME ikon tanpa child. | `119:914` 99×99 (induk root); `119:971` 209.09×209.09 (induk `119:969`); keduanya childCount 0. |
| T-13 | **P3** | *(baru)* Dua FRAME duplikat identik bertumpuk. | `119:936` dan `119:924` 99×99 di (810,160) → overlap **9801 px²**; child `119:938` 36×36 vs `137:661` 34×34. |
| T-14 | **P3** | *(baru)* Overlap bbox ikon-teks di kartu info. | `119:915`×`119:905` **20×35**; `119:931`×`119:901` **7×35**. |

**Rekap prioritas T: P1 = 1 (T-01); P2 = 6 (T-02–T-07); P3 = 7 (T-08–T-14). Total 14.**

## 9. Potensi Masalah Visual dan Konfirmasi Konten (H, J)

### 9.1 Potensi Masalah Visual yang Belum Diverifikasi (13 Potensi) (H)

> Seluruh butir adalah potensi dari metadata/geometri bounding box, **bukan** hasil inspeksi render.

| ID | T | Prio | Potensi masalah visual | Belum terverifikasi karena |
|---|---|---|---|---|
| V-01 | T-01 | **P1** | Label `Jadwal Mengajar` pudar di highlight teal (1.86:1) dan keluar highlight 20/2 px | Tidak ada render; overlap bbox bukan bukti glyph bertabrakan |
| V-02 | T-02 | **P2** | Panah topbar tampak terpotong: frame `119:727` berakhir 8 px di luar root | Clipping piksel belum diperiksa; butir ini hanya posisi frame terhadap root |
| V-03 | T-03 | **P2** | Ujung panah tampak ter-clip: vector `119:728` melewati frame 9.0465/14.2983 (node sama dengan V-02, aspek berbeda: vector vs frame) | Clipping vector belum diperiksa |
| V-04 | T-04 | **P2** | Tepi kiri/bawah sidebar (22/86) dan kiri highlight (9) tampak terpotong | Hasil potongan butuh render |
| V-05 | T-05 | **P2** | Ikon 575×575 menonjol dari kartu (191/146 dan 186/146) - potensi menutupi konten/keluar kartu | Tidak ada render; apakah dekoratif disengaja ditanyakan di J.3 |
| V-06 | T-06 | **P2** | Label tombol keluar 8 px di bawah tombol; padding QR 65/24 vs manual 49/40 tidak seimbang | Bbox teks = line box; posisi glyph butuh render |
| V-07 | T-07 | **P2** | `Tanggal` `119:901` kanan 1382 vs kartu 1374 → potensi teks keluar kartu/terpotong | Bbox bukan bukti glyph terpotong |
| V-08 | T-08 | **P3** | Ikon menu sidebar tampak tidak membentuk kolom seragam | Kesejajaran optis belum diperiksa |
| V-09 | T-09 | **P3** | 26 hidden fill putih berpotensi muncul sebagai kotak putih saat render atau ekspor; belum terverifikasi | Perilaku renderer terhadap fill `visible:false` belum diuji |
| V-10 | T-10 | **P3** | Logo tampak ganda/bergeser (overlap 69×57) | Isi IMAGE `143:1046` tidak tersedia; render belum diperiksa |
| V-11 | T-11 | **P3** | Item topbar tampak tidak sejajar vertikal (pusat y 57-71) | Persepsi optis butuh render |
| V-13 | T-13 | **P3** | Dua FRAME 99×99 identik di (810,160) - potensi ikon saling menutupi (child 137:661 34×34 vs 119:938 36×36) | Tanpa render tidak bisa dipastikan mana yang tampak di atas dan apa yang tertutup |
| V-14 | T-14 | **P3** | Ikon dan teks kartu info bbox bertumpuk (20×35 dan 7×35) | Hanya bounding box; `textAlign` tidak tersedia sehingga glyph belum bisa dipastikan bertabrakan |

**V-12 tidak dibuat** karena T-12 (FRAME tanpa child `119:914`, `119:971`) tidak punya dampak visual terpisah - tidak ada yang dirender oleh frame kosong; dampak visual hidden fill yang terkait sudah tercakup di V-09.

**Rekap prioritas V: P1 = 1 (V-01); P2 = 6 (V-02–V-07); P3 = 6 (V-08–V-11, V-13, V-14). Total 13.**

### 9.2 Perlu Konfirmasi Konten (7 Butir: J.1–J.7) (J)

#### J.1 Hari vs tanggal
- Topbar `Kamis, 15 Oktober  2026` (`119:721`): kalender → **15 Okt 2026 = Kamis** (konsisten).
- Kartu `6 Okt 2026` (`119:909`): kalender → **6 Okt 2026 = Selasa**; teks tidak memuat nama hari sehingga tidak ada pertentangan. Konfirmasi apakah tanggal itu yang dimaksud.

#### J.2 Duplikat
- `119:924` dan `119:936`: identik 99×99 di `(810,160)` → overlap **9801 px²**; child `137:661` 34×34 vs `119:938` 36×36.
- `119:914` (99×99, induk root) dan `119:971` (209.09×209.09, induk `119:969`): FRAME tanpa child.
- Konfirmasi: apakah duplikat dan frame kosong disengaja.

#### J.3 Bentrok jadwal
- Kartu info menyebut `Mutawassit A / Tafsir / 6 Okt 2026` (`119:905`, `119:907`, `119:909`).
- **Jam dan ruang tidak ada di 21 teks mana pun** - bentrok jam/ruang tidak dapat dinilai dari frame ini.
- Ikon panel (V-05) menonjol 191/146 px (QR) dan 186/146 px (manual) dari kartunya: **konfirmasi apakah ini dekoratif yang disengaja atau salah ukuran**.

#### J.4 Typo/karakter khusus
- `Kamis, 15 Oktober  2026` - spasi ganda sebelum `2026` (`119:721`, 23 karakter).
- `scan QR Code Santri\nuntuk melakukan Absensi` - huruf kecil di awal (`119:983`, `119:987`).
- `Absensi QR CODE` (`119:985`) vs `QR Code` di hint - penulisan **tidak konsisten**.
- Konfirmasi: disengaja atau typo.

#### J.5 Akun
- `Guru\nwellyzahra@gmail.com` di topbar `119:726` dan sidebar `143:1043` - **konsisten** (teks identik 25 karakter; warna beda #182433 vs #ffffff).

#### J.6 State UI
- Tidak ada chip status di frame ini.
- Tombol `Mulai Scan` (`118:350`) dan `Input Manual` (`119:979`): hanya satu state statis - **tidak ada node hover/disabled/pressed**, tidak ada node `visible:false`, tidak ada variant state di data. Konfirmasi state mana yang perlu dirancang.

#### J.7 Ruang kosong
- Sidebar bawah **86 px**; highlight kiri **9 px**; panah topbar kanan **8 px**; panel bawah **126 px**; panel kanan **84 px**; teks `Tanggal` kartu info keluar **8 px** (`119:901` kanan 1382 vs kartu 1374).

**Verifikasi konsistensi:** 14 T (P1=1, P2=6, P3=7) ↔ 13 V (P1=1, P2=6, P3=6; T-12 tanpa V dengan alasan eksplisit) ↔ 7 butir J (`J.1`–`J.7`).

## 10. Keterbatasan Pemeriksaan dan Informasi yang Tidak Diperoleh (I)

### 10.1 Kendala pembacaan FigCraft

- **0 node gagal dibaca**: seluruh **102 node** berhasil dihitung.
- **Tidak ada timeout.** Respons root terdegradasi ke `standard` karena 21 child langsung; 10 node subtree ter-truncate dibaca ulang langsung (semua berhasil).
- Tidak ada screenshot, PNG, SVG render, atau pemeriksaan piksel; seluruh kesimpulan visual masih potensi dari metadata.

### 10.2 Informasi/atribut yang tidak tersedia

1. **Screenshot/render visual**: tampilan aktual, clipping piksel, posisi glyph, hasil shadow, urutan z tampilan belum diperiksa.
2. **Text alignment dan glyph**: `textAlign` tidak dikembalikan untuk **21/21** teks: `119:721, 119:726, 119:983, 119:985, 119:989, 119:859, 119:905, 119:907, 119:909, 119:899, 119:901, 118:354, 119:981, 119:987, 143:1042, 143:1043, 143:1052, 143:1058, 143:1059, 143:1060, 143:1061`.
3. **Metadata font tidak lengkap**: `fontSize` tidak tersedia untuk **2** node (`119:726`, `143:1043`); `lineHeight` tidak tersedia **0** (AUTO 16 / PIXELS 5).
4. **`textAutoResize`**: `NONE` 15 / `HEIGHT` 6 (`119:859, 119:905, 119:907, 119:909, 119:899, 119:901`).
5. **Prototype/interaksi**: `reactions` tidak dikembalikan untuk seluruh 102 node.
6. **Auto Layout dan constraints**: `layoutMode` tidak dikembalikan untuk node mana pun.
7. **Komponen**: `componentId` tidak dikembalikan untuk 2 INSTANCE (`119:729`, `143:1039`).
8. **Design token/style**: `boundVariables` dan referensi `styles` tidak dikembalikan.
9. **Isi aset gambar**: `143:1046` hanya fill `IMAGE` tanpa imageHash/konten.
10. **`absoluteBoundingBox`**: tidak tersedia; koordinat memakai x/y relatif parent dengan konvensi root-local.
11. **Stroke**: `strokeAlign`/`dashPattern` tidak tersedia untuk 7 entri stroke.
12. **Konteks opacity**: `137:666` VECTOR 23.97×7 di (1140.01,212.61), induk `137:665` GROUP 23.97×26.24 di dalam kalender `137:664` 32×32, opacity 0.2 - tanpa render tidak dapat dipastikan maksudnya.
13. **Perilaku fill hidden**: 26 fill `#ffffff` `visible:false` diketahui dari metadata, tetapi tampilan render/ekspornya belum diuji.
14. **Batas visual**: clipping, tabrakan glyph, perataan teks, persepsi kontras, urutan z visual, isi image/vector, dan status data dummy tidak dapat dipastikan tanpa render.

## 11. Rekap, Matriks Prioritas, Rekomendasi, dan Kesimpulan

### 11.1 Rekap jumlah temuan

- **Node unik**: **102 node** (1 root + 21 child langsung + 80 internal); **21 node `TEXT`** (332 karakter); **29 node berchild**; **0 node gagal dibaca**.
- **Temuan terkonfirmasi dari metadata**: **14** (`T-01`–`T-14`; P1 = 1, P2 = 6, P3 = 7).
- **Potensi masalah visual belum diverifikasi**: **13** (`V-01`–`V-11`, `V-13`, `V-14`; P1 = 1, P2 = 6, P3 = 6).
- **Total temuan + potensi visual**: **27**.
- **Perlu konfirmasi konten**: **7 butir** (`J.1`–`J.7`, §9.2).
- **Total butir audit**: **34** (14 temuan metadata + 13 potensi visual + 7 konfirmasi konten).

### 11.2 Matriks prioritas

| Prioritas | Temuan terkonfirmasi | Potensi visual | Total | Fokus |
|---|---:|---:|---:|---|
| **P0** | 0 | 0 | 0 | Tidak ada temuan yang terbukti kritis/blocking. |
| **P1** | 1 (`T-01`) | 1 (`V-01`) | 2 | Kontras menu aktif 1.86:1 dan label keluar highlight. |
| **P2** | 6 (`T-02`–`T-07`) | 6 (`V-02`–`V-07`) | 12 | Panah topbar/vector, sidebar/highlight, ikon panel overflow, label tombol, `Tanggal` keluar kartu. |
| **P3** | 7 (`T-08`–`T-14`) | 6 (`V-08`–`V-11`, `V-13`, `V-14`) | 13 | Ikon sidebar, hidden fill, logo, topbar, frame kosong, frame duplikat, overlap ikon-teks. |
| **Total** | **14** | **13** | **27** | |

### 11.3 Urutan rekomendasi verifikasi/perbaikan

1. **Render visual lebih dulu (P1)** - periksa menu aktif `Jadwal Mengajar` (`T-01`).
2. **Perbaiki kontras menu aktif (P1)** - ubah teks `143:1058`/highlight `143:1048`; selaraskan label (kanan 20, bawah 2).
3. **Rapikan panel dan tombol (P2)** - ukuran/posisi ikon 575×575 (`T-05`), padding tombol dan label 8 px (`T-06`), `Tanggal` keluar kartu (`T-07`).
4. **Rapikan geometri P2** - panah topbar (`T-02`), vector overshoot (`T-03`), sidebar/highlight (`T-04`).
5. **Rapikan P3** - ikon sidebar (`T-08`), hidden fill (`T-09`), logo (`T-10`), topbar (`T-11`), frame kosong (`T-12`), frame duplikat (`T-13`), overlap ikon-teks (`T-14`).
6. **Konfirmasi konten (J.1–J.7)** sebelum desain dijadikan acuan final.

### 11.4 Kesimpulan status audit

- **Audit metadata: lengkap** - seluruh **102 node** berhasil dibaca; identitas frame, fungsi halaman, hierarki, **21 teks**, warna, properti visual, geometri, dan kontras telah didokumentasikan. Total temuan metadata **14** (P1 = 1, P2 = 6, P3 = 7).
- **Audit visual: belum lengkap** - belum ada pemeriksaan screenshot/render; **13 potensi visual** tetap berstatus potensi.
- **Konten**: **7 butir** perlu konfirmasi (`J.1`–`J.7`).
- **Hubungan halaman**: `Desktop - 23` adalah halaman peran **Guru** (lima menu sidebar, aktif Jadwal Mengajar) berisi Absensi QR + Manual; halaman penuh tersendiri, bukan modal/state overlay. Pasangan kembar yang tercatat tetap hanya **Desktop - 16 & Desktop - 17**.
- **Read-only**: tidak ada perubahan pada desain Figma, source code aplikasi, database, maupun commit Git. Dokumentasi audit disimpan di `docs/audit-figma/desktop-23.md`.
