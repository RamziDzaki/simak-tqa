# Audit Desain Figma — Halaman Absensi Manual Guru (`Desktop - 25`)

> Audit dilakukan **read-only** menggunakan FigCraft pada channel **`design-1`**.
> File: **TQA Darussalam (Copy)** · Page: **Page 1** · Frame: **Desktop - 25** (`125:447`) · Tanggal audit: 2026-12-21 s.d. 2026-12-22.
> Tidak ada perubahan pada desain Figma, source code aplikasi, database, maupun Git.
> Pembacaan menggunakan `ping` dan `nodes(method: "get")`/`nodes(method: "get_batch")`. Screenshot/render visual belum diperiksa.
> Pemetaan bagian laporan: **A** = §1–2, **B** = §3, **C** = §4–5, **D** = §5, **E** = §6, **F** = §7, **G** = §8, **H** = §9.1, **I** = §10, **J** = §9.2.
> Konvensi koordinat: **root-local** (0..1440 × 0..1024) memakai `x`/`y` FigCraft apa adanya; anak GROUP **tidak** menambah offset GROUP, anak FRAME menambah posisi frame induknya.
> Rujukan halaman: `Desktop - 25` adalah halaman peran **Guru** (lima menu sidebar; menu aktif **Jadwal Mengajar**) berupa **halaman penuh baru** berisi Absensi Manual: heading, search, tabel 5 baris, dan tombol Simpan/Export. Pasangan kembar yang tercatat tetap hanya **Desktop - 16 & Desktop - 17**.

## 0. Langkah 0 — Rekonsiliasi Daftar Frame Page 1

Koneksi FigCraft channel **`design-1`** aktif (`connected: true`, latensi **4 ms** pada ping terakhir; 15 ms pada Langkah 0 Tahap 1). Dokumen **TQA Darussalam (Copy)**, `Page 1` memiliki **32 frame top-level** bernama `Desktop - *`; seluruhnya berukuran **1440 × 1024**. Daftar frame mengacu pada `point.md` (Daftar 32 Frame Page 1); audit ini membaca hanya node target `125:447`.

| No | Nama Frame | Node ID | Ukuran | Status sebelum/setelah audit Desktop - 25 |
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
| 22 | Desktop - 25 | `125:447` | 1440×1024 | Diaudit di dokumen ini |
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
- Sudah diaudit sebelum dokumen ini: **21**.
- Setelah audit Desktop - 25: progres **22 dari 32 frame**.
- Frame berikutnya sesuai urutan Page 1: **Desktop - 27 (`127:853`)**.
- **Desktop - 8, Desktop - 12, Desktop - 20, dan Desktop - 26 tidak ditemukan** di Page 1.

## 1. Identitas Frame dan Status Koneksi FigCraft (A)

| Pemeriksaan | Hasil |
|---|---|
| Channel | `design-1` (`connected: true`) |
| Koneksi | Ping FigCraft `connected: true`, latensi **4 ms** (terakhir; 15 ms pada Tahap 1) |
| Dokumen | `TQA Darussalam (Copy)` |
| Page | `Page 1` |
| Node root | `125:447`, nama `Desktop - 25`, tipe `FRAME` |
| Posisi root di page | `x=8160`, `y=5750` |
| Ukuran root | `1440 × 1024 px` |
| Fill root | `#f9fafc`, visible, opacity 1 |
| Corner radius root | `0` |
| `clipsContent` root | `true` |
| Effects root | Tidak ada |
| `visible: false` | **0 node** |
| Hidden fill | **51 node** (`#ffffff`, `visible:false` pada 49 FRAME + 2 INSTANCE; root `125:447` tidak termasuk karena fill-nya `#f9fafc`) |
| Jumlah child langsung | **41 node** (12 `TEXT` + 29 non-teks) |
| Total node unik | **189 node** = 1 root + 41 child langsung + **147 internal** |
| Kedalaman maksimum | Level **5** di bawah root |
| Distribusi kedalaman | depth 0 = 1; depth 1 = 41; depth 2 = 88; depth 3 = 44; depth 4 = 10; depth 5 = 5 |
| Node gagal diperoleh | **0 node** — seluruh 189 node berhasil dibaca |

Distribusi tipe seluruh 189 node:

| Tipe | Total | Root | Langsung root | Internal |
|---|---:|---:|---:|---:|
| `FRAME` | 51 | 1 | 16 | 34 |
| `VECTOR` | 64 | 0 | 0 | 64 |
| `TEXT` | 43 | 0 | 12 | 31 |
| `RECTANGLE` | 24 | 0 | 10 | 14 |
| `GROUP` | 5 | 0 | 2 | 3 |
| `INSTANCE` | 2 | 0 | 1 | 1 |
| **Total** | **189** | **1** | **41** | **147** |

- **0 node** `visible:false`; seluruh node visible true.
- Respons root terdegradasi otomatis ke `standard` karena 41 child langsung, dan 15 node subtree ter-truncate; seluruhnya dibaca ulang langsung tanpa kegagalan.
- Tidak ada `layoutMode`, `constraints`, `reactions`, `boundVariables`, atau referensi style yang dikembalikan untuk node mana pun.

## 2. Fungsi dan Isi Halaman (A)

`Desktop - 25` adalah halaman **Absensi Manual** untuk peran **Guru**. Ini frame top-level penuh `1440×1024` dengan sidebar, topbar, divider, heading, search/filter bar, tabel absensi, dan aksi simpan/export. Berdasarkan data:

- **Peran pengguna**: Guru — akun `Guru` / `wellyzahra@gmail.com` di topbar (`125:484`) dan sidebar (`143:1117`).
- **Lima entri sidebar**: `Dashboard` (`143:1126`), `Jadwal Mengajar` (`143:1132`), `Absensi Guru` (`143:1133`), `Kelola Nilai` (`143:1134`), `Logout` (`143:1135`). Menu aktif: **Jadwal Mengajar**, ditandai highlight `143:1122` (345×71 di `(-9,421)`).
- **Heading** `125:496`: `Absensi Manual` / `Kelola Absensi Santri TQA Darussalam`.
- **Search/filter bar**: `125:585` box 667×51, ikon `125:606`, placeholder `Cari Nama Santri...` (`125:608`), tombol/filter `125:498` 297×57.
- **Ringkasan pertemuan**: `Mutawassit A` / `Tafsir` / `6 Okt 2026` (`137:680`, `137:681`, `137:682`) dengan label `Kelas`/`Mata Pelajaran`/`Tanggal` dan 6 ikon pendukung.
- **Tabel absensi** `Frame 3` (`125:504`): judul `Daftar Absensi Santri` (`125:509`), tombol `Tandai Hadir Semua` (`126:851`), kolom `No`, `Nama Santri`, `Hadir`, `Izin`, `Sakit`, `Alpha`, `Aksi` (`125:537`, `125:538`, `125:511`, `125:512`, `125:542`, `125:543`, `125:513`), 5 baris `Welly Zahra` bernomor 1–5, chip `Detail` ×5, divider baris, serta 9 ikon 24×24 di luar frame.
- **Aksi**: `Simpan Absensi` (`125:498`/`137:653`/`137:655`) dan `Export` (`142:2090`/`142:2092`/`142:2096`), keduanya **di atas tabel** (bukan di bawah seperti Desktop - 24).
- **Tanpa modal, dropdown terbuka, empty/error/loading state, pagination, atau footer.** State UI statis default.
- **Bukan modal/state overlay**: seluruh 189 node dienumerasi; tidak ada scrim/backdrop atau container dialog. Kontennya halaman Absensi Manual bertabel - halaman baru dengan shell sidebar/topbar yang sama.

## 3. Struktur Layout dan Hierarki Node (B)

### 3.1 Fakta struktur

- Root `125:447` memiliki **41 child langsung**: `Group 26` sidebar (`143:1111`), 5 elemen topbar (`125:483`, `125:484`, `125:485`, `125:487`, `125:488`), divider (`125:492`), heading (`125:496`), 4 elemen search/filter (`125:585`, `125:606`, `125:608`, `125:498`), `Frame 3` tabel (`125:504`), 21 elemen baris/aksi di luar `Frame 3`, 5 elemen tombol (`137:653`, `137:655`, `142:2090`, `142:2092`, `142:2096`), dan 2 elemen kartu info (`137:673`, `132:426`).
- **Tidak ada wrapper halaman**; struktur datar dan posisi diatur manual.
- **43 node `TEXT`**: 12 child langsung root + 31 internal.
- **`Group 26` (`143:1111`)**: GROUP root-local `(-22,0)`, 380×1110; total **32 node termasuk dirinya** (18 child langsung + 13 descendant).
- **`Frame 3` (`125:504`)**: FRAME `(380,472)` 1045×327; total **57 node termasuk dirinya** (37 child langsung + 19 descendant).
- **`Group 9` (`137:673`)**: GROUP `(417,233)` 1010×158; total **35 node termasuk dirinya** (14 child langsung + 20 descendant).
- **2 INSTANCE**: `125:487` (ikon user topbar, 49×48, 2 child) dan `143:1113` (ikon user sidebar, 61×55, 2 child), keduanya `qlementine-icons:user-16`.
- **5 GROUP**: `125:489` (26.67×33.33, di bell), `137:656` (27.75×27.75, di ikon simpan), `137:673` (`Group 9`), `143:1111` (`Group 26`), `137:701` (24.30×26.60, di kalender).
- **58 node yang memiliki child** (dari 189 node).
- **51 hidden fill** `#ffffff` (49 FRAME + 2 INSTANCE).
- Tidak ada Auto Layout, constraints, reactions, atau boundVariables yang dikembalikan.

### 3.2 Pengelompokan konseptual node

| Kelompok | Child langsung root | Internal | Total node |
|---|---:|---:|---:|
| Root frame | - | 0 | 1 |
| Sidebar/nav termasuk `Group 26` | 1 | 31 | 32 |
| Topbar/header | 5 | 6 | 11 |
| Divider | 1 | 0 | 1 |
| Heading | 1 | 0 | 1 |
| Search/filter bar | 4 | 1 | 5 |
| Tabel `Frame 3` | 1 | 56 | 57 |
| Elemen baris/aksi di luar `Frame 3` | 21 | 9 | 30 |
| Tombol | 5 | 6 | 11 |
| Kartu info (`Group 9` + `132:426`) | 2 | 38 | 40 |
| **Total** | **41** | **147** | **189** |

### 3.3 Pohon hierarki ringkas

```text
Desktop - 25 (125:447, FRAME 1440×1024, clipsContent:true, 41 child langsung)
├─ Group 26 (143:1111, GROUP 380×1110 at -22,0; 18 child + 13 descendant):
│  143:1112 RECT bg sidebar; 143:1122 RECT highlight; 143:1114 FRAME logo (→143:1115);
│  143:1120 RECT image; 143:1113 INSTANCE user (+2); 143:1118 FRAME hamburger (→143:1119);
│  7 TEXT brand/akun/menu; 143:1127, 143:1136, 143:1138, 143:1141 FRAME ikon; 143:1144 VECTOR Absensi
├─ Topbar: 125:483 TEXT tanggal; 125:484 TEXT akun; 125:487 INSTANCE user (+2);
│  125:488 FRAME bell (→125:489 GROUP →2); 125:485 FRAME panah (→125:486 VECTOR)
├─ Divider: 125:492 RECT 1082×2
├─ Heading: 125:496 TEXT; ikon 132:426 FRAME 99×99
├─ Search/filter: 125:585 RECT box (stroke #dce2e7); 125:606 FRAME ikon; 125:608 TEXT; 125:498 RECT 297×57
├─ Frame 3 (125:504, FRAME 1045×327 at 380,472; 37 child):
│  125:505 kartu putih 998×513; 125:508 header band; 125:509 judul; 126:851 Tandai Hadir Semua;
│  7 header kolom; baris 1-3 (nama 125:517/519/518, nomor 125:520/521/522, Detail 125:533/535/536, chip 125:514/515/516);
│  11 FRAME ikon 24×24 (→ vector); 125:506/507 divider
├─ Elemen baris 4-5 di luar Frame 3: nama 125:556/557; nomor 125:575/576; Detail 125:580/581;
│  chip 125:573/142:1929/125:574; divider 125:577/578/579; ikon 125:788-125:794
├─ Tombol: 125:498 RECT + 137:653 TEXT + 137:655 FRAME (→137:656 GROUP →3);
│  142:2090 RECT + 142:2096 TEXT + 142:2092 FRAME (→2)
└─ Group 9 (137:673, GROUP 1010×158; 14 child + 20 descendant):
   137:674 latar putih 989.78×158; 5 FRAME ikon 100.37×100.37 (137:675/685/690/694/698 → vector 32-49 px);
   6 TEXT (Kelas, Mutawassit A, Mata Pelajaran, Tafsir, Tanggal, 6 Okt 2026); 2 RECT divider
```

## 4. Inventaris Komponen Non-Teks (146 Node) (C)

> Seluruh **43 node `TEXT`** dirinci pada §5. Bagian ini memuat **146 node non-teks** = root 1 + 29 child langsung non-teks + 116 internal. Semua koordinat root-local.

### 4.1 INSTANCE (2)

| Node ID | Nama komponen | Ukuran | Induk | Child |
|---|---|---|---|---|
| `125:487` | qlementine-icons:user-16 | 49×48 | `125:447` | 2 |
| `143:1113` | qlementine-icons:user-16 | 61×55 | `143:1111` | 2 |

### 4.2 FRAME (51 - termasuk root)

| Node ID | Nama | Ukuran | Induk | Child |
|---|---|---|---|---|
| `125:447` | Desktop - 25 | 1440×1024 | - | 41 |
| `125:485` | weui:arrow-outlined | 23×46 | `125:447` | 1 |
| `125:488` | akar-icons:bell | 40×40 | `125:447` | 1 |
| `125:504` | Frame 3 | 1045×327 | `125:447` | 37 |
| `125:781` | icon-park-outline:round | 24×24 | `125:504` | 1 |
| `125:809` | icon-park-outline:round | 24×24 | `125:504` | 1 |
| `125:812` | icon-park-outline:round | 24×24 | `125:504` | 1 |
| `125:797` | icon-park-outline:round | 24×24 | `125:504` | 1 |
| `125:815` | icon-park-outline:round | 24×24 | `125:504` | 1 |
| `125:818` | icon-park-outline:round | 24×24 | `125:504` | 1 |
| `125:800` | icon-park-outline:round | 24×24 | `125:504` | 1 |
| `125:821` | icon-park-outline:round | 24×24 | `125:504` | 2 |
| `125:824` | icon-park-outline:round | 24×24 | `125:821` | 1 |
| `125:827` | icon-park-outline:round | 24×24 | `125:504` | 3 |
| `125:829` | icon-park-outline:round | 24×24 | `125:827` | 1 |
| `125:832` | icon-park-outline:round | 24×24 | `125:827` | 2 |
| `125:834` | icon-park-outline:round | 24×24 | `125:832` | 1 |
| `125:783` | icon-park-solid:round | 24×24 | `125:504` | 1 |
| `125:785` | icon-park-solid:round | 24×24 | `125:504` | 1 |
| `125:788` | icon-park-solid:round | 24×24 | `125:447` | 1 |
| `125:803` | icon-park-outline:round | 24×24 | `125:447` | 1 |
| `125:837` | icon-park-outline:round | 24×24 | `125:447` | 1 |
| `125:840` | icon-park-outline:round | 24×24 | `125:447` | 1 |
| `125:806` | icon-park-outline:round | 24×24 | `125:447` | 1 |
| `125:843` | icon-park-outline:round | 24×24 | `125:447` | 1 |
| `125:846` | icon-park-outline:round | 24×24 | `125:447` | 1 |
| `125:791` | icon-park-solid:round | 24×24 | `125:447` | 1 |
| `125:794` | icon-park-solid:round | 24×24 | `125:447` | 1 |
| `125:606` | basil:search-outline | 41×41 | `125:447` | 1 |
| `137:655` | akar-icons:save | 37×37 | `125:447` | 1 |
| `137:675` | icon-park-solid:round | 100.37×100.37 | `137:673` | 2 |
| `137:677` | fluent:conference-room-16-filled | 36.5×36.5 | `137:675` | 1 |
| `137:685` | icon-park-solid:round | 100.37×100.37 | `137:673` | 2 |
| `137:686` | icon-park-solid:round | 99×99 | `137:685` | 1 |
| `137:688` | akar-icons:arrow-right | 48.66×48.66 | `137:685` | 1 |
| `137:690` | icon-park-solid:round | 100.37×100.37 | `137:673` | 2 |
| `137:692` | fluent:conference-room-16-filled | 36.5×36.5 | `137:690` | 1 |
| `137:694` | icon-park-solid:round | 100.37×100.37 | `137:673` | 2 |
| `137:696` | eos-icons:storage-class | 34.47×34.47 | `137:694` | 1 |
| `137:698` | icon-park-solid:round | 100.37×100.37 | `137:673` | 2 |
| `137:700` | andrsrxn:calendar-days | 32.44×32.44 | `137:698` | 1 |
| `142:2092` | basil:download-solid | 45×45 | `125:447` | 2 |
| `143:1114` | icon-park-solid:round | 69×69 | `143:1111` | 1 |
| `143:1118` | lucide:text-align-justify | 54×54 | `143:1111` | 1 |
| `143:1127` | boxicons:dashboard-alt-filled | 46×46 | `143:1111` | 4 |
| `143:1136` | fluent:calendar-agenda-clock-16-regular | 47×47 | `143:1111` | 1 |
| `143:1138` | carbon:report | 45×45 | `143:1111` | 2 |
| `143:1141` | basil:logout-solid | 37×37 | `143:1111` | 2 |
| `132:426` | icon-park-solid:round | 99×99 | `125:447` | 2 |
| `132:427` | icon-park-solid:round | 99×99 | `132:426` | 1 |
| `132:429` | akar-icons:arrow-right | 48×48 | `132:426` | 1 |

**Tidak ada FRAME tanpa child** di frame ini.

### 4.3 GROUP (5)

| Node ID | Nama | Ukuran | Induk | Child |
|---|---|---|---|---|
| `125:489` | Group | 26.67×33.33 | `125:488` | 2 |
| `137:656` | Group | 27.75×27.75 | `137:655` | 3 |
| `137:673` | Group 9 | **1010×158** | `125:447` | 14 |
| `143:1111` | Group 26 | 380×1110 | `125:447` | 18 |
| `137:701` | Group | 24.30×26.60 | `137:700` | 4 |

### 4.4 Hidden fill #ffffff: 51 node (49 FRAME + 2 INSTANCE)

- FRAME (49): `125:485, 125:488, 125:781, 125:809, 125:812, 125:797, 125:815, 125:818, 125:800, 125:821, 125:824, 125:827, 125:829, 125:832, 125:783, 125:785, 125:788, 125:803, 125:837, 125:840, 125:806, 125:843, 125:846, 125:791, 125:794, 125:606, 137:655, 137:675, 137:677, 137:685, 137:686, 137:688, 137:690, 137:692, 137:694, 137:696, 137:698, 137:700, 142:2092, 143:1114, 143:1118, 143:1127, 143:1136, 143:1138, 143:1141, 132:426, 132:427, 132:429, 125:834`
- INSTANCE (2): `125:487, 143:1113`
- Root `125:447` tidak termasuk (fill `#f9fafc`).

### 4.5 Isi `Frame 3` (125:504)
- FRAME `(380,472)` 1045×327; subtree **57 node**: 1 dirinya + 37 anak langsung + 19 descendant.
- 37 anak langsung: **18 TEXT**, **11 FRAME ikon** 24×24 (termasuk rantai bersarang `125:827` → `125:829`/`125:832` → `125:834`), **8 RECTANGLE** (`125:505` kartu putih, `125:506`/`125:507` divider, `125:508` header band, `125:514`/`125:515`/`125:516` chip, `126:849` kotak aksi).
- Di luar `Frame 3`: nama baris 4-5 (`125:556`, `125:557`), nomor 4-5 (`125:575`, `125:576`), Detail baris 4-5 (`125:580`, `125:581`), chip `125:573`/`142:1929`/`125:574`, divider `125:577`-`125:579`, dan 9 ikon 24×24 (`125:788`, `125:791`, `125:794`, `125:803`, `125:806`, `125:837`, `125:840`, `125:843`, `125:846`).
- **Kunci struktur**: dari 5 nama dan 5 nomor, **3 nama + 3 nomor di dalam Frame 3** (`125:517/519/518`, `125:520/521/522`) dan **2 nama + 2 nomor di luar** (`125:556/557`, `125:575/576`) - `Frame 3` hanya membungkus baris 1-3 beserta header dan chip-nya; baris 4-5 dibuat terpisah sebagai child root.

### 4.6 Ikon kartu info
- `Group 9` `137:673` `(417,233)` **1010×158** dengan latar putih `137:674` **989.78×158** → Group 9 **20.22 px lebih lebar** dari latarnya (dan 47 px lebih lebar dari kartu 963 di Desktop - 23/24).
- **5 ikon di dalam Group 9** (`137:675`, `137:685`, `137:690`, `137:694`, `137:698`, masing-masing 100.37×100.37) + **1 ikon di luar** (`132:426` 99×99 di `(405,117)`, subtree 5) yang berperan sebagai badge heading.

## 5. Tipografi dan Seluruh Teks (43 Node `TEXT`) (D)

### 5.1 Aturan global seluruh 43 teks

- **Font family**: Poppins untuk seluruh 43 teks - **SemiBold 31**, **Bold 11**, **Medium 1**.
- **Font size**: 15 (5), 16 (12), 18 (8), 20 (8), 21 (5), 24 (1), 25 (1); **tidak dikembalikan (3)**: `125:484`, `125:496`, `143:1117`.
- **Line height**: `AUTO` untuk **37 teks**; `PIXELS` untuk **6 teks** (`137:679`, `137:680`, `137:681`, `137:683`, `137:684`, `142:2096`); tidak tersedia **0**.
- **Letter spacing**: `PERCENT 0` untuk **43 teks**.
- **Text auto resize**: `NONE` untuk **36 teks**; `HEIGHT` untuk **7 teks** (`125:496`, `137:679`, `137:680`, `137:681`, `137:682`, `137:683`, `142:2096`).
- **Alignment**: `textAlign` **tidak dikembalikan untuk 43/43 teks**.
- **Fill teks**: `#182433` (21), `#0c6b53` (13), `#ffffff` (8), `#647182` (1); seluruh teks visible, opacity 1.
- Bounding box adalah text box/line box metadata, **bukan** batas glyph aktual.
- Total karakter seluruh teks: **450**.

### 5.2 Seluruh teks (koordinat root-local)

**Sidebar (7 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Box (x,y; W×H) | Kar. |
|---:|---|---|---|---|---:|
| 1 | `143:1116` | `TQA Darussalam` | SemiBold 25; `#ffffff` | (74,196); 246×52 | 14 |
| 2 | `143:1117` | `Guru`<br>`wellyzahra@gmail.com` | SemiBold; size —; `#ffffff` | (108,264); 218×79 | 25 |
| 3 | `143:1126` | `Dashboard` | SemiBold 21; `#ffffff` | (108,366); 246×52 | 9 |
| 4 | `143:1132` | `Jadwal Mengajar` | SemiBold 21; `#ffffff` | (110,442); 246×52 | 15 |
| 5 | `143:1133` | `Absensi Guru` | SemiBold 21; `#ffffff` | (112,511); 246×52 | 12 |
| 6 | `143:1134` | `Kelola Nilai` | SemiBold 21; `#ffffff` | (110,584); 246×52 | 12 |
| 7 | `143:1135` | `Logout` | SemiBold 21; `#ffffff` | (110,650); 246×52 | 6 |

**Topbar, heading, search (4 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Box | Kar. |
|---:|---|---|---|---|---:|
| 8 | `125:483` | `Kamis, 15 Oktober  2026` | SemiBold 24; `#182433` | (393,47); 297×38 | 23 |
| 9 | `125:484` | `Guru`<br>`wellyzahra@gmail.com` | SemiBold; size —; `#182433` | (1152,26); 218×79 | 25 |
| 10 | `125:496` | `Absensi Manual`<br>`Kelola Absensi Santri TQA Darussalam` | SemiBold; size —; `#182433` | (524,144); 557×71 | 51 |
| 11 | `125:608` | `Cari Nama Santri...` | Medium 16; `#647182` | (495,419); 181×23 | 19 |

**Kartu info kelas (6 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Box | Kar. |
|---:|---|---|---|---|---:|
| 12 | `137:679` | `Kelas` | SemiBold 20; `#182433` | (654.42,276); 178.84×35 | 5 |
| 13 | `137:680` | `Mutawassit A` | Bold 20; `#182433` | (628.73,311); 178.84×35 | 12 |
| 14 | `137:683` | `Mata Pelajaran` | SemiBold 20; `#182433` | (917,276); 178.84×35 | 14 |
| 15 | `137:681` | `Tafsir` | Bold 20; `#182433` | (963,313); 178.84×35 | 6 |
| 16 | `137:684` | `Tanggal` | SemiBold 20; `#182433` | (1248,274); 179×35 | 7 |
| 17 | `137:682` | `6 Okt 2026` | Bold 20; `#182433` | (1245,315); 178.84×30 | 10 |

**Tabel absensi (24 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Box | Kar. |
|---:|---|---|---|---|---:|
| 18 | `125:509` | `Daftar Absensi Santri` | Bold 20; `#182433` | (426,497); 248×52 | 21 |
| 19 | `126:851` | `Tandai Hadir Semua` | SemiBold 16; `#182433` | (1190,497); 173×34 | 18 |
| 20 | `125:537` | `No` | Bold 18; `#0c6b53` | (341,572); 218×52 | 2 |
| 21 | `125:538` | `Nama Santri` | Bold 18; `#0c6b53` | (436,572); 218×52 | 11 |
| 22 | `125:511` | `Hadir` | Bold 18; `#0c6b53` | (688,572); 218×52 | 5 |
| 23 | `125:512` | `Izin` | Bold 18; `#0c6b53` | (827,572); 218×52 | 4 |
| 24 | `125:542` | `Sakit` | Bold 18; `#0c6b53` | (981,572); 218×52 | 5 |
| 25 | `125:543` | `Alpha` | Bold 18; `#0c6b53` | (1127,572); 218×52 | 5 |
| 26 | `125:513` | `Aksi` | Bold 18; `#0c6b53` | (1246,572); 218×52 | 4 |
| 27 | `125:520` | `1` | SemiBold 16; `#182433` | (444,644); 33×34 | 1 |
| 28 | `125:521` | `2` | SemiBold 16; `#182433` | (444,715); 33×34 | 1 |
| 29 | `125:522` | `3` | SemiBold 16; `#182433` | (444,778); 33×34 | 1 |
| 30 | `125:575` | `4` | SemiBold 16; `#182433` | (444,846); 33×34 | 1 |
| 31 | `125:576` | `5` | SemiBold 16; `#182433` | (444,911); 33×34 | 1 |
| 32 | `125:517` | `Welly Zahra` | SemiBold 16; `#182433` | (487,645); 128×34 | 11 |
| 33 | `125:519` | `Welly Zahra` | SemiBold 16; `#182433` | (487,714); 128×34 | 11 |
| 34 | `125:518` | `Welly Zahra` | SemiBold 16; `#182433` | (487,777); 128×34 | 11 |
| 35 | `125:556` | `Welly Zahra` | SemiBold 16; `#182433` | (487,843); 128×34 | 11 |
| 36 | `125:557` | `Welly Zahra` | SemiBold 16; `#182433` | (486,912); 128×34 | 11 |
| 37 | `125:533` | `Detail` | SemiBold 15; `#0c6b53` | (1335,646); 56×25 | 6 |
| 38 | `125:535` | `Detail` | SemiBold 15; `#0c6b53` | (1335,711); 56×25 | 6 |
| 39 | `125:536` | `Detail` | SemiBold 15; `#0c6b53` | (1335,777); 56×25 | 6 |
| 40 | `125:580` | `Detail` | SemiBold 15; `#0c6b53` | (1335,846); 56×25 | 6 |
| 41 | `125:581` | `Detail` | SemiBold 15; `#0c6b53` | (1335,913); 56×25 | 6 |

**Tombol (2 teks)**

| No | Node ID | Teks persis | Gaya / Warna | Box | Kar. |
|---:|---|---|---|---|---:|
| 42 | `137:653` | `Simpan Absensi` | SemiBold 18; `#ffffff` | (1218,418); 150×34 | 14 |
| 43 | `142:2096` | `Export` | SemiBold 20; `#0c6b53` | (1243,172); 94×28 | 6 |

### 5.3 Ringkasan teks

| Font | Jumlah | Ukuran | Jumlah | Warna | Jumlah |
|---|---|---|---|---|---|
| Poppins SemiBold | 31 | 15 | 5 | #182433 | 21 |
| Poppins Bold | 11 | 16 | 12 | #0c6b53 | 13 |
| Poppins Medium | 1 | 18 | 8 | #ffffff | 8 |
| | | 20 | 8 | #647182 | 1 |
| | | 21 | 5 | | |
| | | 24 | 1 | | |
| | | 25 | 1 | | |
| | | Tidak tersedia | 3 (125:484, 125:496, 143:1117) | | |

### Verifikasi konsistensi

- 7 + 4 + 6 + 24 + 2 = **43 teks** = 43 node TEXT (12 langsung root + 31 internal).
- Total karakter seluruh baris = **450** = totalChars.
- 1 root + 41 child langsung + 147 internal = **189** = jumlah kolom Total distribusi tipe = jumlah seluruh bucket kedalaman (1+41+88+44+10+5).

## 6. Warna dan Seluruh Properti Visual (E)

### 6.1 Fill dan palet warna

| Warna / tipe fill | Total | Visible | Hidden |
|---|---:|---:|---:|
| `#ffffff` | 64 | 13 | 51 |
| `#0c6b53` | 27 | 27 | 0 |
| `#182433` | 21 | 21 | 0 |
| `#e5f4f1` | 8 | 8 | 0 |
| `#e9edf0` | 5 | 5 | 0 |
| `#465362` | 2 | 2 | 0 |
| `#000000` | 2 | 2 | 0 |
| `#f9fafc` | 1 | 1 | 0 |
| `#dce2e7` | 1 | 1 | 0 |
| `#f1f7f5` | 1 | 1 | 0 |
| `#647182` | 1 | 1 | 0 |
| `#2dd4c0` | 1 | 1 | 0 |
| **Total SOLID** | **134** | | |
| IMAGE (`143:1120`) | **1** | 1 | 0 |
| **Total fill** | **135** | | |

- `#2dd4c0` bagian palet utama (highlight 143:1122).
- Warna di luar palet dominan: `#647182` (search), `#f1f7f5` (header band), `#e9edf0` (divider), `#000000` (stroke ikon), shadow `#61b55c80`.
- `#465362` (2 fill visible): vector panah topbar `125:486` `(1443.37,83.44)` dan vector ikon search `125:607` `(438.85,415.85)` 29.76×29.75 - keduanya ikon, bukan teks.

### 6.2 Stroke, radius, shadow, dan effects

- **Stroke (23 entri)**: `#0c6b53` w1 `125:498`; `#dce2e7` w1 `125:505`, `125:585`, `137:674`; `#000000` w2 `126:849`, `125:804`, `125:838`, `125:841`, `125:807`, `125:844`, `125:847`, `125:825`, `125:830`, `125:833`, `125:835` (11 vector ikon 24×24); `#0c6b53` w2 `125:789`, `125:792`, `125:795`, `142:2090`; `#0c6b53` w4 `137:689`; `#0c6b53` w3 `137:703`, `137:704`, `137:705`.
- **Radius**: **189 node** = `0` (82) + `2` (1) + `5` (9) + `7` (8) + `10` (3) + `30` (1) + `60` (2) + **tanpa atribut** (83).
- **Shadow**: `DROP_SHADOW` r4 `#61b55c80` opacity 0.5 offset (0,4) pada **2 node**: `125:505`, `137:674`.
- **Opacity node non-1**: `137:702` = **0.2** (VECTOR 24.30×7.10 di `(1166.64,300.99)`, induk `137:701` GROUP 24.30×26.60). Paint opacity non-1: tidak ada.
- Tidak ada `layoutMode`, `constraints`, `reactions`, `boundVariables`, atau referensi style yang dikembalikan.

### 6.3 Kontras terhitung dari HEX metadata

| Pasangan | Rasio | Konteks |
|---|---:|---|
| `#ffffff` / `#2dd4c0` | **1.86:1** | highlight menu aktif `143:1122`, teks `143:1132` - **gagal** 3:1/4.5:1 |
| `#647182` / `#ffffff` | 4.97:1 | search `125:608` di box `125:585` |
| `#647182` / `#f9fafc` | 4.76:1 | bila dianggap di atas root |
| `#0c6b53` / `#f1f7f5` | 5.97:1 | header kolom `125:537`, `125:543` di band `125:508` |
| `#0c6b53` / `#e5f4f1` | 5.72:1 | `Detail` `125:533` di chip `125:514`; `Export` `142:2096` di `142:2090` |
| `#ffffff` / `#0c6b53` | 6.47:1 | `Simpan Absensi` `137:653` di `125:498` |
| `#182433` / `#ffffff` | 15.68:1 | judul tabel `125:509` di kartu `125:505` |
| `#182433` / `#f9fafc` | 15.02:1 | heading `125:496` (latar root) |

Satu-satunya kegagalan kontras: highlight menu aktif 1.86:1. Search dan seluruh teks status/header lulus ≥ 4.5:1.

### 6.4 Perbandingan palet status

| Elemen | Frame ini | Pembanding |
|---|---|---|
| Chip status berwarna | **tidak ada** | Desktop - 24: #096147/#e6f8ec, #a51f23/#fee2e2, #1d4ed8/#e4efff, #875006/#fef3c7; Desktop - 22: #e4efff/#1d4ed8, #fef3c7/#fbbc05, #eef1f4/#465362; Desktop - 23: tidak ada; Desktop - 19/21: #ecfff2/#0c6b53 atau #e6f8ec/#096147, #fee2e2/#ea4335; admin 10/16/18: #e6f8ec/#096147, #fee2e2/#a51f23 |
| Warna status | `#0c6b53` sebagai teks header kolom di `#f1f7f5` | Di Desktop - 19/21 `#0c6b53` adalah teks "Berlangsung" di chip `#ecfff2` |

### Verifikasi konsistensi

- Fill: 12 warna = **134 solid** + 1 IMAGE = 135.
- Radius: 82+1+9+8+3+1+2+83 = **189** = jumlah node.
- INSTANCE 2, GROUP 5, FRAME 51 = distribusi tipe Tahap 1.
- Hidden fill 51 = 49 FRAME + 2 INSTANCE.
- Teks: 37 AUTO + 6 PIXELS = 43; 36 NONE + 7 HEIGHT = 43.

## 7. Posisi, Ukuran, Alignment, dan Overflow (F)

**Rumus konversi (satu kalimat):** root-local(n) = x/y FigCraft apa adanya + offset ancestor FRAME/INSTANCE saja (GROUP dilewati) - terbukti `Group 26` `143:1111` di `(-22,0)` sama dengan anak pertamanya `143:1112` di `(-22,0)`, dan anak `Frame 3` `125:504` di `(380,472)` memakai koordinat relatif frame itu (`125:520` rel (64,172) → root-local (444,644)); halaman = (8160 + x, 5750 + y).

### 7.1 Anchor utama

| Elemen | Bounds root-local |
|---|---|
| Root | `0..1440 × 0..1024` |
| Sidebar `143:1112` | `-22..358 × 0..1110` |
| Highlight `143:1122` | `-9..336 × 421..492` |
| Label aktif `143:1132` | `110..356 × 442..494` |
| Garis `125:492` | `358..1440 × 115..117` |
| Logo frame `143:1114` | `133..202 × 127..196` |
| Image logo `143:1120` | `119..217 × 121..184` |
| Heading `125:496` | `524..1081 × 144..215` |
| Ikon heading `132:426` | `405..504 × 117..216` |
| Search box `125:585` | `417..1084 × 405..456` |
| Filter `125:498` | `1115..1412 × 402..459` |
| Kartu info `137:673` | `417..1427 × 233..391` |
| Frame 3 `125:504` | `380..1425 × 472..799` |
| Kartu tabel `125:505` | `417..1415 × 472..985` |
| Header band `125:508` | `418..1416 × 549..626` |
| Divider `#e9edf0` | `1408..2394 × 692..958` |

### 7.2 Sidebar
- Latar `143:1112`: keluar root **kiri 22, bawah 86**; highlight `143:1122`: kiri **9**; label `143:1132`: overflow highlight **20/2**, pusat **dx 69.5/dy 11.5**; pitch **76/69/73/66**; ikon 46/47/40/45/37 pusat x rentang **4.5**, dCy **-10/-14.5/-12/-9.5/-11.5**.

### 7.3 Logo dan topbar
- Logo: frame `69×69` `(133,127)`; image `98×63` `(119,121)` → overlap **69×57**; hamburger `54×54` `(20,46)`, jarak ke frame **x 59, y 27**.
- Topbar pusat y `57/58/65.5/66/71` (rentang **14**); panah frame kanan 1448 (**8** keluar root), vector keluar frame **9.0465/14.2983**, root **17.046**.

### 7.4 Heading dan search
- Heading `125:496` `(524,144)` 557×71; ikon `132:426` `(405,117)` 99×99 → jarak x **20 px**; y-overlap `min(216,215) − 144 = **71 px**`, tetapi x tidak beririsan → bbox overlap **0×71**.
- Search: box `(417,405)` 667×51; ikon `(433,410)` 41×41 padding kiri **16**; placeholder `(495,419)` padding kiri **78**; pusat y ikon/teks = pusat box (0); filter `125:498` `(1115,402)` 297×57 → **31 px** di kanan box, pusat y sama 430.5.

### 7.5 Kartu info
- `Group 9` 1010×158, latar `137:674` 989.78×158 → Group 9 **20.22 px** lebih lebar (kanan 1427 vs 1406.78; root 13).
- Elemen nyata yang mencapai x > 1406.78: `137:684` `Tanggal` (1248..1427, 179×35) dan `137:682` `6 Okt 2026` (1245..1423.84, 178.84×30).
- 5 ikon di dalam Group 9 (100.37×100.37) + 1 di luar `132:426` 99×99 di `(405,117)`.

### 7.6 Tabel
- `Frame 3` `(380,472)` 1045×327; kartu `125:505` `(417,472)` 998×513 → frame 10 px lebih lebar; kartu **186 px keluar bawah** (985 vs 799) - wrapper tak terlihat, metadata struktural.
- Header band `(418,549)` 998×77.
- Nomor x 444, y `644/715/778/846/911` → pitch **71/63/68/65**; nama x 486-487; `Detail` x 1335; chip 74×34 di `(1320, 642/707/773/839/839/907)`.
- `125:573` dan `142:1929` identik 74×34 di `(1320,839)` → overlap **2516 px²**; urutan children `125:573` lalu `142:1929`.
- Divider `#e9edf0` 986×2 di x **1408..2394** (y 692/758/824/890/956) → **954 px keluar root**, **979 px keluar kartu**; diverifikasi ulang: `get_batch` mengembalikan `125:506`/`125:507` x mentah **1028** (relatif Frame 3 di 380 → root-local 1408) dan `125:577`-`125:579` x **1408** di root.
- 9 ikon 24×24 di root: `125:788` (921,787), `125:803` (922,847), `125:837` (785,849), `125:840` (1078,845), `125:806` (922,913), `125:843` (1222,910), `125:846` (784,913), `125:791` (1222,847), `125:794` (1078,913).

### 7.7 Tombol
| Tombol | Latar | Teks | Padding teks | Δ pusat | Ikon |
|---|---|---|---|---|---|
| Simpan Absensi | `125:498` (1115,402) 297×57 | `137:653` (1218,418) 150×34 | **103/16/44/7** | 29.5, 4.5 | `137:655` (1167,413) 37×37 |
| Export | `142:2090` (1141,161) 245×54 | `142:2096` (1243,172) 94×28 | **102/11/49/15** | 26.5, -2 | `142:2092` (1178,165) 45×45 |

### 7.8 Overlap, overflow, dan clipping

| Node | Fakta geometri |
|---|---|
| `143:1112`, `143:1122` | Sidebar keluar 22/86; highlight kiri 9; root clip true |
| `143:1132` vs `143:1122` | Label lewat kanan 20, bawah 2 |
| `125:485`, `125:486` | Frame keluar root 8; vector keluar frame 9.0465/14.2983, root 17.046 |
| `143:1120` vs `143:1114` | Overlap 69×57 |
| `125:496` vs `132:426` | y-overlap 71, x-gap 20 → bbox overlap 0×71 |
| `137:673` vs `137:674` | Group 20.22 px lebih lebar |
| `125:505` vs `125:504` | Kartu 186 px keluar bawah; frame 10 px lebih lebar |
| `125:573` vs `142:1929` | Identik bertumpuk 74×34, overlap 2516 px² |
| Divider `#e9edf0` | 954 px keluar root, 979 px keluar kartu |

Overlap/overflow di atas adalah **geometri bounding box metadata**, bukan bukti glyph sudah bertabrakan/terpotong.

## 8. Temuan Terkonfirmasi dari Metadata (14 Temuan) (G)

Seluruh overlap/overflow di bawah adalah **geometri bounding box metadata**. Total temuan **Desktop - 25 = 14** (`T-01`–`T-14`; **P1 = 2, P2 = 4, P3 = 8**); padanan potensi visual di §9.1.

**Konfirmasi 11 pola sistemik:**

| Pola | Ada? | Node ID / angka | Prio |
|---|---|---|---|
| 1. Panah topbar ter-clip | **ADA** (T-02) | `125:485`/`125:486`; frame keluar root 8 px; vector keluar frame 9.0465/14.2983, root 17.046 | P2 |
| 2. Highlight menu aktif 1.86:1 | **ADA** (T-01) | `143:1122`/`143:1132`; 1.86:1; +20/+2; dx 69.5/dy 11.5 | P1 |
| 3. Sidebar/highlight keluar root | **ADA** (T-04) | `143:1112` kiri 22/bawah 86; `143:1122` kiri 9 | P2 |
| 4. Ikon sidebar tidak seragam | **ADA** (T-06) | 46/47/40/45/37; pusat x rentang 4.5; pitch 76/69/73/66; dCy 9.5-14.5 | P3 |
| 5. Hidden fill putih | **ADA** (T-07) | 51 node (49 FRAME + 2 INSTANCE) | P3 |
| 6. Logo image + frame overlap | **ADA** (T-08) | `143:1114`/`143:1120`; overlap **69×57** | P3 |
| 7. Topbar tidak sejajar vertikal | **ADA** (T-09) | pusat y 57-71, rentang 14 | P3 |
| 8. Vector panah melewati frame induk | **ADA** (T-03) | `125:486` 23×46: 9.0465/14.2983; varian 18×36 tidak ada | P2 |
| 9. Divider tabel keluar kartu | **ADA** (T-05) | `125:506`, `125:507`, `125:577`-`125:579`; x 1408..2394; 954 root / 979 kartu | P1 |
| 10. Pagination kotak duplikat/kosong | **-** | tidak ada node pagination di 189 node | - |
| 11. Palet status tidak konsisten | **-** | tidak ada chip status berwarna (header kolom #0c6b53) | - |

| ID | Prio | Temuan | Bukti Node ID dan angka |
|---|---|---|---|
| T-01 | **P1** | Highlight menu aktif 1.86:1; label melewati highlight. *(pola 2)* | `143:1122` #2dd4c0 345×71; `143:1132` putih 246×52; **1.86:1**; +20/+2; dx 69.5/dy 11.5. |
| T-02 | **P2** | Panah topbar keluar frame dan root. *(pola 1)* | `125:485` kanan 1448 (**8**); `125:486` keluar root 17.046; frame clipsContent true. |
| T-03 | **P2** | Vector panah melewati frame induk. *(pola 8)* | `125:486` vs `125:485` 23×46: **9.0465/14.2983**. |
| T-04 | **P2** | Sidebar/highlight keluar root. *(pola 3)* | `143:1112` 380×1110 di (-22,0) → kiri **22**, bawah **86**; `143:1122` kiri **9**; root clip true. |
| T-05 | **P1** | Divider tabel keluar kartu dan root. *(pola 9)* | `125:506`, `125:507` (di Frame 3) dan `125:577`, `125:578`, `125:579` (di root): x **1408..2394**, lebar 986 → **954 px** keluar root, **979 px** keluar kartu `125:505` (kanan 1415). |
| T-06 | **P3** | Ikon/label sidebar tidak seragam. *(pola 4)* | 46/47/40/45/37; pusat x rentang 4.5; pitch 66-76; dCy 9.5-14.5. |
| T-07 | **P3** | 51 hidden fill #ffffff. *(pola 5)* | 49 FRAME + 2 INSTANCE (ID §4.4); root tidak termasuk. |
| T-08 | **P3** | Logo image dan frame beririsan. *(pola 6)* | overlap **69×57** (`143:1114` vs `143:1120`). |
| T-09 | **P3** | Topbar tidak sejajar vertikal. *(pola 7)* | pusat y 57/58/65.5/66/71; rentang **14**. |
| T-10 | **P3** | Dua RECTANGLE duplikat identik. *(baru)* | `125:573` dan `142:1929`, keduanya 74×34 di (1320,839) → overlap **74×34 = 2516 px²**; `125:573` lebih dulu di urutan children. |
| T-11 | **P3** | Struktur tabel terbelah: `Frame 3` hanya membungkus baris 1-3. *(baru)* | Di dalam `125:504`: 3 nama (`125:517/519/518`), 3 nomor (`125:520/521/522`), 3 Detail (`125:533/535/536`), 3 chip (`125:514/515/516`). Di luar (child root): 2 nama (`125:556/557`), 2 nomor (`125:575/576`), 2 Detail (`125:580/581`), 3 chip (`125:573/142:1929/125:574`). |
| T-12 | **P3** | Kartu tabel keluar dari `Frame 3` 186 px ke bawah - **metadata struktural, bukan visual** (wrapper tak terlihat). *(baru)* | `125:505` `(417,472)` 998×513 → bawah **985** vs Frame 3 bawah **799** = **186 px**; Frame 3 1045 lebar vs kartu 998 → frame **10 px** lebih lebar. |
| T-13 | **P2** | Isi kartu info keluar latar kartu. *(baru)* | `Group 9` `137:673` 1010×158 vs latar putih `137:674` 989.78×158 (posisi sama 417,233) → **20.22 px** kanan (1427 vs 1406.78); elemen nyata: `137:684` Tanggal 1248..1427 dan `137:682` 1245..1423.84. |
| T-14 | **P3** | Padding tombol tidak konsisten. *(baru)* | Simpan `125:498` 297×57, teks `137:653` pad **103/16/44/7**; Export `142:2090` 245×54, teks `142:2096` pad **102/11/49/15**; tinggi tombol 57 vs 54. |

**Rekap prioritas T: P1 = 2 (T-01, T-05); P2 = 4 (T-02, T-03, T-04, T-13); P3 = 8 (T-06, T-07, T-08, T-09, T-10, T-11, T-12, T-14). Total 14.**

## 9. Potensi Masalah Visual dan Konfirmasi Konten (H, J)

### 9.1 Potensi Masalah Visual yang Belum Diverifikasi (13 Potensi) (H)

> Seluruh butir adalah potensi dari metadata/geometri bounding box, **bukan** hasil inspeksi render.

| ID | T | Prio | Potensi masalah visual | Belum terverifikasi karena |
|---|---|---|---|---|
| V-01 | T-01 | **P1** | Label `Jadwal Mengajar` pudar di highlight teal (1.86:1) dan keluar highlight 20/2 px | Tidak ada render; overlap bbox bukan bukti glyph bertabrakan |
| V-02 | T-02 | **P2** | Panah topbar tampak terpotong: frame `125:485` berakhir 8 px di luar root | Clipping piksel belum diperiksa |
| V-03 | T-03 | **P2** | Ujung vector panah `125:486` tampak ter-clip (9.0465/14.2983) | Clipping vector belum diperiksa; butir ini soal vector terhadap frame induknya (beda dari V-02 yang soal frame terhadap root) |
| V-04 | T-04 | **P2** | Tepi kiri/bawah sidebar (22/86) dan kiri highlight (9) tampak terpotong | Hasil potongan butuh render |
| V-05 | T-05 | **P1** | Divider terlihat `#e9edf0` tampak terpotong: x 1408..2394 - hanya 32 px tersisa di dalam root 1440 dan hampir seluruhnya di luar kartu | Koordinat terverifikasi dari FigCraft, tetapi bagian yang tampak setelah clipping belum diperiksa lewat render |
| V-06 | T-06 | **P3** | Ikon menu sidebar tampak tidak membentuk kolom seragam | Kesejajaran optis belum diperiksa |
| V-07 | T-07 | **P3** | 51 hidden fill putih berpotensi muncul sebagai kotak putih saat render atau ekspor; belum terverifikasi | Perilaku renderer terhadap fill `visible:false` belum diuji |
| V-08 | T-08 | **P3** | Logo tampak ganda/bergeser (overlap 69×57) | Isi IMAGE `143:1120` tidak tersedia; render belum diperiksa |
| V-09 | T-09 | **P3** | Item topbar tampak tidak sejajar vertikal (pusat y 57-71) | Persepsi optis butuh render |
| V-10 | T-10 | **P3** | Chip duplikat `125:573`/`142:1929` bertumpuk - potensi tepi/isi dobel | Tanpa render tidak bisa dipastikan mana yang tampak di atas |
| V-11 | T-11 | **P3** | Baris 4-5 di luar `Frame 3` - potensi perbedaan clipping/ekspor antar baris jika frame melakukan clip | `clipsContent` Frame 3 tidak dikembalikan; tanpa render tidak dapat dipastikan |
| V-13 | T-13 | **P2** | `Tanggal` dan `6 Okt 2026` berpotensi keluar latar kartu info 20.22 px | Bbox teks adalah line box, bukan batas glyph; render belum diperiksa |
| V-14 | T-14 | **P3** | Tombol Simpan/Export tampak tidak konsisten (padding 103/44 vs 102/49; tinggi 57 vs 54) | Render belum diperiksa |

**V-12 tidak dibuat** karena T-12 adalah metadata struktural (wrapper `Frame 3` tak terlihat; tidak ada elemen terlihat yang keluar - kartu tampil utuh 998×513) sehingga tidak ada dampak visual terpisah. **V-15 tidak dibuat** karena ikon `132:426` dan heading `125:496` tidak beririsan x (gap 20 px; bbox overlap 0×71) sehingga tidak ada potensi tabrakan bbox; y-overlap 71 px tetap dicatat di §7.4.

**Rekap prioritas V: P1 = 2 (V-01, V-05); P2 = 4 (V-02, V-03, V-04, V-13); P3 = 7 (V-06-V-11, V-14). Total 13.**

### 9.2 Perlu Konfirmasi Konten (7 Butir: J.1–J.7) (J)

#### J.1 Hari vs tanggal
- Topbar `Kamis, 15 Oktober  2026` (`125:483`): 15 Okt 2026 = **Kamis** - konsisten.
- Kartu `6 Okt 2026` (`137:682`): 6 Okt 2026 = **Selasa** - tanggal valid; tanpa nama hari sehingga tidak ada pertentangan.

#### J.2 Duplikat
- `125:573` dan `142:1929`: identik 74×34 di `(1320,839)` → overlap **2516 px²**.
- 5 nama baris **semua** `Welly Zahra` (`125:517/519/518/556/557`); 5 nomor `1-5` (`125:520/521/522/575/576`).
- **6 chip** (`125:514/515/516/573/142:1929/125:574`) untuk **5 baris** - 1 duplikat.
- Konfirmasi: data dummy atau kesalahan.

#### J.3 Bentrok jadwal
- Kartu info: `Mutawassit A` / `Tafsir` / `6 Okt 2026` (`137:680`, `137:681`, `137:682`). **Jam dan ruang tidak ada di 43 teks.**
- Tabel 5 baris semuanya bernama `Welly Zahra` - konfirmasi apakah data dummy.

#### J.4 Typo/karakter khusus
- `Alpha` (`125:543`) vs `Alfa` (Desktop - 24 `123:413`) - ejaan tidak konsisten antar frame.
- `Welly Zahra` (Z besar, 5 teks di sini) vs `Welly zahra` (z kecil, Desktop - 24).
- `Kamis, 15 Oktober  2026` - spasi ganda sebelum `2026` (`125:483`).
- `Cari Nama Santri...` - titik tiga literal (`125:608`), bukan elipsis U+2026.
- Konfirmasi: disengaja atau typo.

#### J.5 Akun
- `Guru\nwellyzahra@gmail.com` di topbar `125:484` dan sidebar `143:1117` - **konsisten** (teks identik 25 karakter; warna #182433 vs #ffffff).

#### J.6 State UI
- Tidak ada chip status berwarna: `Hadir/Izin/Sakit/Alpha` hanya header kolom `#0c6b53` (`125:511/512/542/543`).
- Tombol `Simpan Absensi` (`125:498`) dan `Export` (`142:2090`): satu state statis - tidak ada node hover/disabled/pressed, tidak ada `visible:false`.
- 5 baris semuanya terisi nama yang sama - **tidak ada state kosong** di data.
- Konfirmasi: state mana yang perlu dirancang.

#### J.7 Ruang kosong
- Sidebar bawah **86 px**; highlight kiri **9 px**; panah topbar kanan **8 px**; divider tabel kanan **954 px** (terverifikasi ulang); `Group 9` kanan **13 px**; kartu bawah **39 px** dari root (`985` vs `1024`).

**Verifikasi konsistensi:** 14 T (P1=2, P2=4, P3=8) ↔ 13 V (P1=2, P2=4, P3=7; V-12 dan V-15 tidak dibuat dengan alasan eksplisit) ↔ 7 butir J (`J.1`-`J.7`).

## 10. Keterbatasan Pemeriksaan dan Informasi yang Tidak Diperoleh (I)

### 10.1 Kendala pembacaan FigCraft

- **0 node gagal dibaca**: seluruh **189 node** berhasil dihitung.
- **Tidak ada timeout.** Respons root terdegradasi ke `standard` karena 41 child langsung; 15 node subtree ter-truncate dibaca ulang langsung (semua berhasil).
- Tidak ada screenshot, PNG, SVG render, atau pemeriksaan piksel; seluruh kesimpulan visual masih potensi dari metadata.

### 10.2 Informasi/atribut yang tidak tersedia

1. **Screenshot/render visual**: tampilan aktual, clipping piksel, posisi glyph, hasil shadow, urutan z tampilan belum diperiksa.
2. **Text alignment dan glyph**: `textAlign` tidak dikembalikan untuk **43/43** teks: `125:483, 125:484, 125:496, 125:509, 125:511, 125:512, 125:513, 125:517, 126:851, 125:518, 125:519, 125:520, 125:521, 125:522, 125:533, 125:535, 125:536, 125:537, 125:538, 125:542, 125:543, 125:556, 125:557, 125:575, 125:576, 125:580, 125:581, 125:608, 137:653, 137:679, 137:680, 137:681, 137:682, 137:683, 137:684, 142:2096, 143:1116, 143:1117, 143:1126, 143:1132, 143:1133, 143:1134, 143:1135`.
3. **Metadata font tidak lengkap**: `fontSize` tidak tersedia untuk **3** node (`125:484`, `125:496`, `143:1117`); `fontName` tidak tersedia untuk **0** node; `lineHeight` AUTO 37 / PIXELS 6 (`137:679, 137:680, 137:681, 137:683, 137:684, 142:2096`).
4. **`textAutoResize`**: `HEIGHT` 7 (`125:496, 137:679, 137:680, 137:681, 137:682, 137:683, 142:2096`); `NONE` 36.
5. **Prototype/interaksi**: `reactions` tidak dikembalikan untuk seluruh 189 node.
6. **Auto Layout dan constraints**: `layoutMode` tidak dikembalikan untuk node mana pun.
7. **Komponen**: `componentId` tidak dikembalikan untuk 2 INSTANCE (`125:487`, `143:1113`).
8. **Design token/style**: `boundVariables` dan referensi `styles` tidak dikembalikan.
9. **Isi aset gambar**: `143:1120` hanya fill `IMAGE` tanpa imageHash/konten.
10. **`absoluteBoundingBox`**: tidak tersedia; koordinat memakai x/y relatif parent dengan konvensi root-local.
11. **Stroke**: `strokeAlign`/`dashPattern` tidak tersedia untuk 23 entri stroke; stroke `#000000` w2 pada 11 vector ikon 24×24 adalah konteks properti ikon, bukan temuan.
12. **Konteks opacity**: `137:702` VECTOR 24.30×7.10 di `(1166.64,300.99)`, induk `137:701` GROUP 24.30×26.60, opacity node **0.2** (paint opacity non-1: tidak ada).
13. **Perilaku fill hidden**: 51 fill `#ffffff` `visible:false` diketahui dari metadata, tetapi tampilan render/ekspornya belum diuji.
14. **Batas visual**: clipping, tabrakan glyph, perataan teks, persepsi kontras, urutan z visual (termasuk chip duplikat `125:573`/`142:1929`), isi image/vector, dan status data dummy tidak dapat dipastikan tanpa render.

## 11. Rekap, Matriks Prioritas, Rekomendasi, dan Kesimpulan

### 11.1 Rekap jumlah temuan

- **Node unik**: **189 node** (1 root + 41 child langsung + 147 internal); **43 node `TEXT`** (450 karakter); **58 node berchild**; **0 node gagal dibaca**.
- **Temuan terkonfirmasi dari metadata**: **14** (`T-01`–`T-14`; P1 = 2, P2 = 4, P3 = 8).
- **Potensi masalah visual belum diverifikasi**: **13** (`V-01`–`V-11`, `V-13`, `V-14`; P1 = 2, P2 = 4, P3 = 7).
- **Total temuan + potensi visual**: **27**.
- **Perlu konfirmasi konten**: **7 butir** (`J.1`–`J.7`).
- **Total butir audit**: **34** (14 temuan metadata + 13 potensi visual + 7 konfirmasi konten).

### 11.2 Matriks prioritas

| Prioritas | Temuan terkonfirmasi | Potensi visual | Total | Fokus |
|---|---:|---:|---:|---|
| **P0** | 0 | 0 | 0 | Tidak ada temuan yang terbukti kritis/blocking. |
| **P1** | 2 (`T-01`, `T-05`) | 2 (`V-01`, `V-05`) | 4 | Kontras menu aktif; divider keluar root/kartu. |
| **P2** | 4 (`T-02`, `T-03`, `T-04`, `T-13`) | 4 (`V-02`, `V-03`, `V-04`, `V-13`) | 8 | Panah topbar/vector, sidebar/highlight, isi kartu info keluar latar. |
| **P3** | 8 (`T-06`–`T-12`, `T-14`) | 7 (`V-06`–`V-11`, `V-14`) | 15 | Ikon sidebar, hidden fill, logo, topbar, duplikat chip, struktur Frame 3, wrapper, padding tombol. |
| **Total** | **14** | **13** | **27** | |

### 11.3 Urutan rekomendasi verifikasi/perbaikan

1. **Render visual lebih dulu (P1)** - periksa menu aktif `Jadwal Mengajar` (`T-01`) dan divider `#e9edf0` (`T-05`).
2. **Perbaiki kontras menu aktif (P1)** - ubah teks `143:1132`/highlight `143:1122`; selaraskan label (kanan 20, bawah 2).
3. **Perbaiki divider tabel (P1)** - x 1408..2394 hampir seluruhnya di luar root; geser ke dalam kartu (`417..1415`).
4. **Rapikan P2** - panah topbar (`T-02`), vector overshoot (`T-03`), sidebar/highlight (`T-04`), dan latar kartu info (`T-13`; latar 989.78 vs isi 1010).
5. **Rapikan P3** - ikon sidebar (`T-06`), hidden fill (`T-07`), logo (`T-08`), topbar (`T-09`), chip duplikat (`T-10`), struktur Frame 3 (`T-11`), wrapper (`T-12`), padding tombol (`T-14`).
6. **Konfirmasi konten (J.1–J.7)** sebelum desain dijadikan acuan final.

### 11.4 Kesimpulan status audit

- **Audit metadata: lengkap** - seluruh **189 node** berhasil dibaca; identitas frame, fungsi halaman, hierarki, **43 teks**, warna, properti visual, geometri, dan kontras telah didokumentasikan. Total temuan metadata **14** (P1 = 2, P2 = 4, P3 = 8).
- **Audit visual: belum lengkap** - belum ada pemeriksaan screenshot/render; **13 potensi visual** tetap berstatus potensi.
- **Konten**: **7 butir** perlu konfirmasi (`J.1`–`J.7`).
- **Hubungan halaman**: `Desktop - 25` adalah halaman peran **Guru** (lima menu sidebar, aktif Jadwal Mengajar) berisi Absensi Manual dengan tabel 5 baris; halaman penuh tersendiri, bukan modal/state overlay. Pasangan kembar yang tercatat tetap hanya **Desktop - 16 & Desktop - 17**.
- **Read-only**: tidak ada perubahan pada desain Figma, source code aplikasi, database, maupun commit Git. Dokumentasi audit disimpan di `docs/audit-figma/desktop-25.md`.
